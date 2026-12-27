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
 * Read a project from a ZIP archive made in an IDE or by "Download ZIP": the text files of the archive that fit the
 * rules of a project, in their folders when the assignment allows them. The archive is read in the browser and is
 * never sent to the server. No library: the browser unpacks the data (DecompressionStream).
 *
 * @module     assignsubmission_codelab/zipimport-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** The largest archive in bytes, and the largest file of a project (the limit of the run service). */
export const MAX_ARCHIVE = 20 * 1024 * 1024;
const MAX_FILE = 65536;

/** The most bytes of all files of a project. */
const MAX_TOTAL = 393216;

/** Folders that IDEs, build tools and version control make: nothing in them is work of the student. */
const JUNK_FOLDERS = new Set(['node_modules', '__pycache__', '__macosx', 'bin', 'obj', 'out', 'target', 'venv', 'env',
    'cmake-build-debug', 'cmake-build-release']);

/** Files of an IDE or of a build: not a part of the program. */
const JUNK_FILES = /\.(sln|slnx|suo|user|csproj|vcxproj|filters|iml|cbp|layout|depend|class|jar|pyc|exe|dll|pdb|o|obj)$/i;

/** How the main program of a language can be recognised in its text. */
const MAIN_CODE = {
    java: /\bstatic\s+(?:final\s+)?void\s+main\s*\(/,
    csharp: /\bstatic\s+(?:async\s+)?(?:void|int|Task(?:<int>)?)\s+Main\s*\(/,
    c: /\b(?:int|void)\s+main\s*\(/,
    cpp: /\b(?:int|void)\s+main\s*\(/,
    python: /^if\s+__name__\s*==\s*['"]__main__['"]/m,
    go: /^func\s+main\s*\(/m,
    rust: /\bfn\s+main\s*\(/,
    kotlin: /\bfun\s+main\s*\(/,
};

/** An archive that cannot be used; the message is the identifier of a string of this plugin. */
export class ZipError extends Error {
    /**
     * @param {string} id identifier of the string
     * @param {Object|string|null} [param] the parameter of the string
     */
    constructor(id, param = null) {
        super(id);
        this.id = id;
        this.param = param;
    }
}

/**
 * The entries of the central directory of an archive (folders left out).
 *
 * @param {Uint8Array} bytes
 * @returns {Array<{path: string, method: number, encrypted: boolean, packed: number, size: number, offset: number}>}
 */
export const listEntries = (bytes) => {
    const view = new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength);
    // The end record is the last thing of the archive, before a comment of at most 65535 bytes.
    let end = bytes.length - 22;
    const lowest = Math.max(0, end - 65535);
    while (end >= lowest && view.getUint32(end, true) !== 0x06054b50) {
        end--;
    }
    if (end < lowest) {
        throw new ZipError('errorzipread');
    }
    const count = view.getUint16(end + 10, true);
    let at = view.getUint32(end + 16, true);
    const decoder = new TextDecoder();
    const entries = [];
    for (let i = 0; i < count; i++) {
        if (at + 46 > end || view.getUint32(at, true) !== 0x02014b50) {
            throw new ZipError('errorzipread');
        }
        const nameLength = view.getUint16(at + 28, true);
        // Some Windows programs write folders with a backslash.
        const path = decoder.decode(bytes.subarray(at + 46, at + 46 + nameLength)).replace(/\\/g, '/');
        if (!path.endsWith('/')) {
            entries.push({
                path,
                encrypted: view.getUint16(at + 8, true) % 2 === 1,
                method: view.getUint16(at + 10, true),
                packed: view.getUint32(at + 20, true),
                size: view.getUint32(at + 24, true),
                offset: view.getUint32(at + 42, true),
            });
        }
        at += 46 + nameLength + view.getUint16(at + 30, true) + view.getUint16(at + 32, true);
    }
    return entries;
};

/**
 * Unpack deflated data, but never more than the given size (an archive can lie about the size of a file).
 *
 * @param {Uint8Array} data
 * @param {number} size
 * @returns {Promise<Uint8Array>}
 */
const inflate = async(data, size) => {
    const out = new Uint8Array(size);
    let length = 0;
    const reader = new Blob([data]).stream().pipeThrough(new DecompressionStream('deflate-raw')).getReader();
    for (let part = await reader.read(); !part.done; part = await reader.read()) {
        if (length + part.value.length > size) {
            await reader.cancel();
            throw new ZipError('errorzipread');
        }
        out.set(part.value, length);
        length += part.value.length;
    }
    return out.subarray(0, length);
};

/**
 * The text of one entry, or null when it is not text (UTF-8 without NUL characters).
 *
 * @param {Uint8Array} bytes the archive
 * @param {Object} entry see listEntries
 * @returns {Promise<?string>}
 */
const readText = async(bytes, entry) => {
    const view = new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength);
    if (entry.encrypted) {
        throw new ZipError('errorzippassword');
    }
    if (entry.offset + 30 > bytes.length || view.getUint32(entry.offset, true) !== 0x04034b50 ||
            (entry.method !== 0 && entry.method !== 8)) {
        throw new ZipError('errorzipread');
    }
    const start = entry.offset + 30 + view.getUint16(entry.offset + 26, true) + view.getUint16(entry.offset + 28, true);
    const packed = bytes.subarray(start, start + entry.packed);
    let data = packed;
    if (entry.method === 8) {
        try {
            data = await inflate(packed, entry.size);
        } catch (e) {
            throw new ZipError('errorzipread');
        }
    }
    if (data.length !== entry.size) {
        throw new ZipError('errorzipread');
    }
    try {
        // The decoder leaves out the byte order mark that Visual Studio writes.
        const text = new TextDecoder('utf-8', {fatal: true}).decode(data);
        return text.includes('\0') ? null : text.replace(/\r\n/g, '\n');
    } catch (e) {
        return null;
    }
};

/**
 * Whether a path is in a folder of an IDE or a build, or is a hidden file.
 *
 * @param {string} path
 * @returns {boolean}
 */
const isJunk = (path) => {
    const parts = path.split('/');
    const name = parts.pop();
    return name.startsWith('.') || parts.some((p) => p.startsWith('.') || JUNK_FOLDERS.has(p.toLowerCase()));
};

/**
 * Whether files came from different folders, so that something was lost by leaving the folders out.
 *
 * @param {string[]} paths
 * @returns {boolean}
 */
const hadFolders = (paths) => new Set(paths.map((p) => p.slice(0, p.lastIndexOf('/') + 1))).size > 1;

/**
 * The folder all paths are in, with a slash at the end, or an empty text.
 *
 * @param {string[]} paths
 * @returns {string}
 */
const commonFolder = (paths) => {
    const has = (folder) => paths.every((p) => p.startsWith(folder));
    let folder = paths[0].slice(0, paths[0].lastIndexOf('/') + 1);
    while (!has(folder)) {
        folder = folder.slice(0, folder.lastIndexOf('/', folder.length - 2) + 1);
    }
    return folder;
};

/**
 * The names of the files of an archive in a project with folders. The main program is in no folder, so its folder is the
 * root when the whole code is in it (MyProject/src/); else the main program leaves its folder.
 *
 * @param {Array<{path: string}>} found the files, the main program first
 * @returns {{names: string[], moved: string}} moved: the path the main program had, when it left its folder
 */
const placeInFolders = (found) => {
    const paths = found.map((f) => f.path);
    const common = commonFolder(paths);
    const folder = paths[0].slice(0, paths[0].lastIndexOf('/') + 1);
    const extension = paths[0].slice(paths[0].lastIndexOf('.')).toLowerCase();
    const whole = paths.every((p) => p.startsWith(folder) || !p.toLowerCase().endsWith(extension));
    const root = whole ? folder : common;
    const names = paths.map((p) => p.slice((p.startsWith(root) ? root : common).length));
    const moved = names[0].includes('/') ? names[0] : '';
    names[0] = names[0].slice(names[0].lastIndexOf('/') + 1);
    return {names, moved};
};

/**
 * The place of the main program: the main file of the project now, the usual name of the language, a file with a main
 * function, else the first file of the language.
 *
 * @param {Array<{name: string, text: string}>} files
 * @param {string} lang
 * @param {string[]} names names of a main program, the best one first
 * @returns {number}
 */
export const findMain = (files, lang, names) => {
    for (const name of names) {
        const found = files.findIndex((f) => f.name.toLowerCase() === name.toLowerCase());
        if (found >= 0) {
            return found;
        }
    }
    const usual = names[names.length - 1] || '';
    const extension = usual.slice(usual.lastIndexOf('.')).toLowerCase();
    const own = (f) => f.name.toLowerCase().endsWith(extension);
    const code = MAIN_CODE[lang];
    const byCode = code ? files.findIndex((f) => own(f) && code.test(f.text)) : -1;
    return Math.max(0, byCode >= 0 ? byCode : files.findIndex(own));
};

/**
 * The project in an archive, with the main program first.
 *
 * @param {ArrayBuffer} buffer
 * @param {Object} options
 * @param {string} options.lang
 * @param {number} options.maxfiles
 * @param {string[]} options.mainnames names of a main program, the best one first, the usual one of the language last
 * @param {boolean} [options.folders] files may be in folders
 * @param {function(string): boolean} options.validname the rule of a file name, with its folders
 * @returns {Promise<{files: Array<{name: string, text: string}>, skipped: string[], folders: boolean, moved: string}>} folders:
 *     the folders were left out; moved: see placeInFolders
 * @throws {ZipError}
 */
export const readProject = async(buffer, {lang, maxfiles, mainnames, validname, folders = false}) => {
    if (buffer.byteLength > MAX_ARCHIVE) {
        throw new ZipError('errorziplarge');
    }
    const bytes = new Uint8Array(buffer);
    if (bytes.length < 22) {
        throw new ZipError('errorzipread');
    }
    const found = [];
    const skipped = [];
    for (const entry of listEntries(bytes)) {
        if (isJunk(entry.path)) {
            continue;
        }
        const name = entry.path.slice(entry.path.lastIndexOf('/') + 1);
        const usable = !JUNK_FILES.test(name) && validname(name) && entry.size <= MAX_FILE;
        const text = usable ? await readText(bytes, entry) : null;
        if (text === null) {
            skipped.push(entry.path);
            continue;
        }
        found.push({name, text, path: entry.path});
    }
    if (!found.length) {
        throw new ZipError('errorzipnofiles');
    }
    found.unshift(...found.splice(findMain(found, lang, mainnames), 1));
    const {names, moved} = folders ? placeInFolders(found) : {names: found.map((f) => f.name), moved: ''};
    const files = [];
    const seen = new Set();
    found.forEach(({text, path}, i) => {
        if (!validname(names[i])) {
            skipped.push(path);
            return;
        }
        if (seen.has(names[i].toLowerCase())) {
            throw new ZipError(folders ? 'errorzipsamepath' : 'errorzipsamename', names[i]);
        }
        seen.add(names[i].toLowerCase());
        files.push({name: names[i], text});
    });
    if (files.length > maxfiles) {
        throw new ZipError('errorziptoomany', {count: files.length, max: maxfiles});
    }
    if (files.reduce((sum, file) => sum + new TextEncoder().encode(file.text).length, 0) > MAX_TOTAL) {
        throw new ZipError('errortotal');
    }
    return {files, skipped, folders: !folders && hadFolders(found.map((f) => f.path)), moved};
};
