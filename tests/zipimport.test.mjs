// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Tests of the reading of a ZIP archive (amd/src/zipimport-lazy.js); they need no Moodle: node --test "tests/*.test.mjs"
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {deflateRawSync} from 'node:zlib';

// The module has the extension .js without a package.json: loaded as a data URL, so that Node takes it as a module.
const source = readFileSync(new URL('../amd/src/zipimport-lazy.js', import.meta.url), 'utf8');
const {readProject} = await import(`data:text/javascript;base64,${Buffer.from(source).toString('base64')}`);

/**
 * An archive of some files.
 *
 * @param {Object<string, string|Buffer>} files
 * @param {Object} [options] deflate, encrypted, size (a false size of every file)
 * @returns {ArrayBuffer}
 */
const zip = (files, {deflate = true, encrypted = false, size = null} = {}) => {
    const locals = [];
    const centrals = [];
    let offset = 0;
    for (const [path, content] of Object.entries(files)) {
        const data = Buffer.from(content);
        const packed = deflate ? deflateRawSync(data) : data;
        const name = Buffer.from(path);
        const local = Buffer.alloc(30);
        local.writeUInt32LE(0x04034b50, 0);
        local.writeUInt16LE(name.length, 26);
        const central = Buffer.alloc(46);
        central.writeUInt32LE(0x02014b50, 0);
        central.writeUInt16LE(encrypted ? 1 : 0, 8);
        central.writeUInt16LE(deflate ? 8 : 0, 10);
        central.writeUInt32LE(packed.length, 20);
        central.writeUInt32LE(size ?? data.length, 24);
        central.writeUInt16LE(name.length, 28);
        central.writeUInt32LE(offset, 42);
        locals.push(local, name, packed);
        centrals.push(central, name);
        offset += 30 + name.length + packed.length;
    }
    const directory = Buffer.concat(centrals);
    const end = Buffer.alloc(22);
    end.writeUInt32LE(0x06054b50, 0);
    end.writeUInt16LE(Object.keys(files).length, 10);
    end.writeUInt32LE(directory.length, 12);
    end.writeUInt32LE(offset, 16);
    return new Uint8Array(Buffer.concat([...locals, directory, end])).buffer;
};

const read = (buffer, options = {}) => readProject(buffer, {
    lang: 'python', maxfiles: 6, mainnames: ['main.py'],
    validname: (name) => name.length <= 40 && /^[A-Za-z0-9_]+(\.[A-Za-z0-9_]+)?$/.test(name), ...options,
});
const names = (project) => project.files.map((f) => f.name);
const fails = (buffer, id, options) => assert.rejects(read(buffer, options), (e) => e.id === id);

test('stored and deflated files, the main program first', async() => {
    for (const deflate of [true, false]) {
        const project = await read(zip({'util.py': 'x = 1\r\n', 'main.py': 'print("č")\n'}, {deflate}));
        assert.deepEqual(project.files, [{name: 'main.py', text: 'print("č")\n'}, {name: 'util.py', text: 'x = 1\n'}]);
        assert.deepEqual(project.skipped, []);
        assert.equal(project.folders, false);
    }
});

test('a project of an IDE: one folder, build folders and project files left out, no byte order mark', async() => {
    const project = await read(zip({
        'App/': '', 'App/App.csproj': '<Project/>', 'App/.vs/x.json': '{}', 'App/obj/a.cs': 'x', 'App/bin/Debug/App.exe': 'MZ',
        'App/Shape.cs': 'class Shape {}', 'App/Start.cs': '\uFEFFclass P { static void Main(string[] a) {} }',
    }), {lang: 'csharp', mainnames: ['Program.cs']});
    assert.deepEqual(names(project), ['Start.cs', 'Shape.cs']);
    assert.ok(project.files[0].text.startsWith('class P'));
    assert.deepEqual(project.skipped, ['App/App.csproj']);
    assert.equal(project.folders, false);
});

test('folders are left out and reported', async() => {
    const project = await read(zip({'p/main.py': '1', 'p/models/shape.py': '2'}));
    assert.deepEqual(names(project), ['main.py', 'shape.py']);
    assert.equal(project.folders, true);
});

// The rule of a path in an assignment with folders.
const withFolders = {
    folders: true, validname: (name) => /^(?:[A-Za-z0-9_]{1,40}\/){0,3}[A-Za-z0-9_]+(\.[A-Za-z0-9_]+)?$/.test(name),
};

test('with folders: the folder of the main program is the root, other files keep their folders', async() => {
    const project = await read(zip({
        'App/README.txt': 'r', 'App/src/models/Shape.java': 's', 'App/src/models/shapes/Circle.java': 'c',
        'App/src/util/Shape.java': 'u', 'App/src/Main.java': 'm', 'App/src/a/b/c/d/Deep.java': 'd',
    }), {...withFolders, lang: 'java', mainnames: ['Main.java']});
    assert.deepEqual(names(project), [
        'Main.java', 'README.txt', 'models/Shape.java', 'models/shapes/Circle.java', 'util/Shape.java',
    ]);
    assert.deepEqual(project.skipped, ['App/src/a/b/c/d/Deep.java']);
    assert.equal(project.folders, false);
    assert.equal(project.moved, '');
});

test('with folders: a main program beside other folders with code leaves its folder', async() => {
    const project = await read(zip({'p/app/main.py': '1', 'p/app/view.py': '2', 'p/lib/util.py': '3'}), withFolders);
    assert.deepEqual(names(project), ['main.py', 'app/view.py', 'lib/util.py']);
    assert.equal(project.moved, 'app/main.py');
    await fails(zip({'app/main.py': '1', 'main.PY': '2', 'x/y.py': '3'}), 'errorzipsamepath', withFolders);
});

test('the main file of the project now wins over the usual name', async() => {
    const project = await read(zip({'main.py': '1', 'app.py': '2'}), {mainnames: ['app.py', 'main.py']});
    assert.deepEqual(names(project), ['app.py', 'main.py']);
});

test('without a known main program the first file of the language is it', async() => {
    assert.deepEqual(names(await read(zip({'data.txt': '1', 'a.py': '2'}))), ['a.py', 'data.txt']);
});

test('bad names, binary and large files are skipped and named', async() => {
    const project = await read(zip({
        'main.py': '1', 'my-file.py': '2', 'logo.dat': Buffer.from([0, 255, 254]), 'big.txt': 'a'.repeat(65537),
        'limit.txt': 'a'.repeat(65536),
    }));
    assert.deepEqual(names(project), ['main.py', 'limit.txt']);
    assert.deepEqual(project.skipped, ['my-file.py', 'logo.dat', 'big.txt']);
});

test('archives that cannot be used', async() => {
    await fails(new Uint8Array(100).buffer, 'errorzipread');
    await fails(new ArrayBuffer(3), 'errorzipread');
    await fails(zip({'main.py': 'a'.repeat(5000)}, {size: 10}), 'errorzipread');
    await fails(zip({'main.py': 'abc'}, {size: 10}), 'errorzipread');
    await fails(zip({'main.py': '1'}, {encrypted: true}), 'errorzippassword');
    await fails(zip({'a/x.py': '1', 'b/X.py': '2'}), 'errorzipsamename');
    await fails(zip({'node_modules/a.js': '1'}), 'errorzipnofiles');
    await fails(zip({'a.py': '1', 'b.py': '2', 'c.py': '3'}), 'errorziptoomany', {maxfiles: 2});
    await fails(new ArrayBuffer(20 * 1024 * 1024 + 1), 'errorziplarge');
    const large = Object.fromEntries(Array.from({length: 7}, (_, i) => [`f${i}.py`, 'a'.repeat(65536)]));
    await fails(zip(large), 'errortotal', {maxfiles: 15});
});
