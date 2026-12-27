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
 * Tests of the files as the debugger sees them (amd/src/stepper.js); they need no Moodle: node --test "tests/*.test.mjs"
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';

// The modules of tiny_codelab need Moodle: small ones in their place.
const source = readFileSync(new URL('../amd/src/stepper.js', import.meta.url), 'utf8').replace(/^import .*;$/gm, '');
const stubs = `
    const pythonAvailable = () => globalThis.wasm;
    const stepsInteractively = (languages, lang) => (languages || []).includes(lang) && lang !== 'mysql';
    class PythonSession { constructor(options) { this.options = options; } }
    class RemoteSession extends PythonSession {}
`;
const {stepMode, trackFiles, createStepper} =
    await import(`data:text/javascript;base64,${Buffer.from(stubs + source).toString('base64')}`);

/**
 * An editor with breakpoints and a project of three files in it.
 *
 * @returns {Object}
 */
const project = () => {
    const files = ['main.c', 'a.c', 'b.c'].map((name) => ({name, text: `// ${name}`}));
    let points = [];
    let changed = () => null;
    const state = {active: 0, marked: null, files, told: []};
    const editor = {
        getBreakpoints: () => points,
        setBreakpoints: (list) => {
            points = list;
        },
        onBreakpointsChange: (fn) => {
            changed = fn;
        },
        highlightLine: (line) => {
            state.marked = line;
        },
    };
    const show = (index) => {
        tracker.leave();
        // Another text in the editor drops its breakpoints.
        points = [];
        changed();
        state.active = index;
        tracker.enter();
    };
    const tracker = trackFiles(editor, files, () => state.active, show);
    tracker.editor.onBreakpointsChange((list) => state.told.push(list));
    const click = (list) => {
        points = list;
        changed();
    };
    return {...state, state, tracker: tracker.editor, show, click, points: () => points};
};

test('stepMode() says where the program goes step by step', () => {
    globalThis.wasm = true;
    const site = {run: true, pyodide: 'https://x/', interactive: ['c', 'mysql']};
    assert.equal(stepMode({...site, lang: 'python'}), 'browser');
    assert.equal(stepMode({...site, lang: 'c'}), 'server');
    assert.equal(stepMode({...site, lang: 'java'}), '');
    assert.equal(stepMode({...site, lang: 'mysql'}), '');
    assert.equal(stepMode({...site, lang: 'python', pyodide: ''}), '');
    assert.equal(stepMode({...site, lang: 'c', run: false}), '');
    globalThis.wasm = false;
    assert.equal(stepMode({...site, lang: 'python'}), '');
});

test('each file keeps its breakpoints, and the debugger gets all of them', () => {
    const p = project();
    p.click([3]);
    p.show(1);
    assert.deepEqual(p.points(), []);
    p.click([5, {line: 7, condition: 'i == 2'}]);
    const all = [3, {line: 5, file: 'a.c'}, {line: 7, condition: 'i == 2', file: 'a.c'}];
    assert.deepEqual(p.tracker.getBreakpoints(), all);
    // The change of the tab is not a change of the breakpoints.
    assert.deepEqual(p.state.told, [[3], all]);
    p.show(0);
    assert.deepEqual(p.points(), [3]);
    // Another file becomes the main one, and the first one is removed later.
    p.files.unshift(...p.files.splice(1, 1));
    p.show(0);
    assert.deepEqual(p.tracker.getBreakpoints(), [5, {line: 7, condition: 'i == 2'}, {line: 3, file: 'main.c'}]);
    p.files.splice(1, 1);
    assert.deepEqual(p.tracker.getBreakpoints(), [5, {line: 7, condition: 'i == 2'}]);
});

test('a stop in another file opens its tab', () => {
    const p = project();
    p.tracker.highlightLine(4, 'b.c');
    assert.deepEqual([p.state.active, p.state.marked], [2, 4]);
    p.tracker.highlightLine(null);
    assert.deepEqual([p.state.active, p.state.marked], [2, null]);
    p.tracker.highlightLine(1);
    assert.equal(p.state.active, 0);
    assert.equal(p.tracker.hasFile('b.c'), true);
    assert.equal(p.tracker.hasFile('main.c'), false);
    p.show(1);
    assert.equal(p.tracker.getMainValue(), '// main.c');
});

test('Python gets only the breakpoints of the main program', () => {
    const p = project();
    p.click([2]);
    p.show(1);
    p.click([9]);
    const make = (mode) => createStepper({mode, config: {lang: 'x'}, editor: p.tracker, files: p.files}).options;
    assert.deepEqual(make('browser').editor.getBreakpoints(), [2]);
    assert.deepEqual(make('server').editor.getBreakpoints(), [2, {line: 9, file: 'a.c'}]);
    assert.equal(make('server').program(), '// main.c');
    assert.deepEqual(make('server').files().map((f) => f.name), ['a.c', 'b.c']);
});
