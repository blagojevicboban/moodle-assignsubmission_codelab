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
 * The editor of a project of up to six files: tabs, add, rename, delete and "make main", over one Monaco editor
 * of tiny_codelab. The files go to a hidden field as JSON, which the submission plugin reads when the form is sent.
 *
 * @module     assignsubmission_codelab/projecteditor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {createEditor} from 'tiny_codelab/monaco';
import {mainFileName, languageForFile} from 'tiny_codelab/filetabs';
import {run as runProgram} from 'tiny_codelab/runner';
import {showRunning, showResult, showError} from 'tiny_codelab/console';
import Templates from 'core/templates';
import Notification from 'core/notification';
import Ajax from 'core/ajax';
import {getString, getStrings} from 'core/str';
import {setup as setupComments} from 'assignsubmission_codelab/linecomments';
import {createStepper, stepMode, trackFiles} from 'assignsubmission_codelab/stepper';

/** The most files and the rule of a name: the same as the run service of tiny_codelab (and the PHP side of this plugin). */
const MAX_FILES = 15;
const NAME_RULE = /^[A-Za-z0-9_]+(\.[A-Za-z0-9_]+)?$/;
const MAX_NAME = 40;
const PATH_RULE = /^(?!prog\/)(?:[A-Za-z0-9_]{1,40}\/){1,3}[^/]+$/;
const MAX_PATH = 100;

const COMPONENT = 'assignsubmission_codelab';

/**
 * The files in a JSON list; nothing that is not a list of files.
 *
 * @param {string} json
 * @returns {Array<{name: string, text: string}>}
 */
export const parseFiles = (json) => {
    let list = [];
    try {
        list = JSON.parse(json || '[]');
    } catch (e) {
        list = [];
    }
    return Array.isArray(list) ?
        list.filter((f) => f && typeof f.name === 'string' && typeof f.text === 'string')
            .map((f) => ({name: f.name, text: f.text})) : [];
};

/**
 * Read the files of a project from JSON; a project with no file has an empty main program.
 *
 * @param {string} json
 * @param {string} lang
 * @returns {Array<{name: string, text: string}>}
 */
export const readFiles = (json, lang) => {
    const files = parseFiles(json);
    return files.length ? files : [{name: mainFileName(lang), text: ''}];
};

/**
 * The folder of a file with a slash at the end, or an empty text.
 *
 * @param {string} path
 * @returns {string}
 */
const folderOf = (path) => path.slice(0, path.lastIndexOf('/') + 1);

/**
 * Why a name is not allowed, as the identifier of a string, or '' when it is allowed.
 *
 * @param {string} name the new name, with folders: models/Shape.java
 * @param {Array<{name: string}>} files the files, with the one being renamed left out
 * @param {Object} [options]
 * @param {boolean} [options.folders] the assignment allows folders
 * @param {boolean} [options.main] the file is the main program, which is in no folder
 * @returns {string}
 */
export const nameProblem = (name, files, {folders = false, main = false} = {}) => {
    const folder = folderOf(name);
    if (folder && !folders) {
        return 'errorfolders';
    }
    const base = name.slice(folder.length);
    if (base.length > MAX_NAME || !NAME_RULE.test(base) || name.length > MAX_PATH || (folder && !PATH_RULE.test(name))) {
        return folders ? 'errorpath' : 'errorname';
    }
    if (folder && main) {
        return 'errormainfolder';
    }
    // The same name, or one that is a file here and a folder there.
    const lower = name.toLowerCase();
    const taken = (other) => other === lower || other.startsWith(`${lower}/`) || lower.startsWith(`${other}/`);
    return files.some((f) => taken(f.name.toLowerCase())) ? 'errornametaken' : '';
};

/**
 * What the tabs of the files say: the name without folders, and the whole path where two files have the same name.
 *
 * @param {Array<{name: string}>} files
 * @returns {string[]}
 */
export const tabNames = (files) => {
    const names = files.map((f) => f.name.slice(folderOf(f.name).length));
    return names.map((name, i) => (names.filter((n) => n.toLowerCase() === name.toLowerCase()).length > 1 ? files[i].name : name));
};

/**
 * The language of the editor for a file: the language of the assignment for the main program, else by the extension.
 *
 * @param {string} name
 * @param {number} index
 * @param {string} lang
 * @returns {string}
 */
const languageOf = (name, index, lang) => {
    const found = languageForFile(name, lang);
    return found === 'plaintext' && index === 0 ? lang : found;
};

/**
 * What the check of the tests says to the student.
 *
 * @param {Object} answer the answer of the web service
 * @param {Object<string, string>} strings
 * @returns {string}
 */
export const testsMessage = (answer, strings) => {
    if (answer.status === 'done') {
        const shown = strings.testsshown.replace('{$a->passed}', answer.passed).replace('{$a->total}', answer.total);
        return answer.show ? `${shown} ${answer.message}`.trim() : strings.testsdone;
    }
    if (answer.status === 'notests') {
        return strings.testsnone;
    }
    return answer.message || strings.testsbusy;
};

/**
 * Step and Stop: the program line by line, with the call stack, the variables and the memory view under the console.
 *
 * @param {HTMLElement} root the box
 * @param {Object} config see mount
 * @param {Array<{name: string, text: string}>} files the files of the project
 * @param {Object} editor the editor of trackFiles
 * @param {function(boolean): void} onBusy called when a program starts and ends
 * @returns {function(): boolean} for Run: goes on with a paused program, or starts one that stops at the breakpoints;
 *     false when there is nothing of that
 */
const setupStep = (root, config, files, editor, onBusy) => {
    const part = (region) => root.querySelector(`[data-region="${region}"]`);
    const [runButton, stepButton, stopButton] = ['run', 'step', 'stop'].map(part);
    const panel = part('console');
    const stepper = createStepper({
        mode: config.step, config, editor, files, panel, vars: part('vars'),
        onState: (state) => {
            runButton.disabled = stepButton.disabled = state === 'running';
            stopButton.hidden = state === 'idle';
            onBusy(state !== 'idle');
        },
    });
    const start = async(step) => {
        panel.hidden = false;
        part('vars').hidden = true;
        try {
            await stepper.start(step, part('stdin').value);
        } catch (e) {
            await showError(panel, e);
        }
    };
    stepButton.addEventListener('click', () => {
        if (stepper.state === 'paused') {
            stepper.step();
        } else if (stepper.state === 'idle') {
            start(true);
        }
    });
    stopButton.addEventListener('click', () => stepper.stop());
    return () => {
        if (stepper.state === 'paused') {
            stepper.resume();
            return true;
        }
        const stops = config.step === 'server' ? editor.getBreakpoints() : editor.getBreakpoints().filter((bp) => !bp.file);
        if (stops.length) {
            start(false);
            return true;
        }
        part('vars').hidden = true;
        return false;
    };
};

/**
 * Run the program and check the tests: the buttons, the input and the console of the box.
 *
 * @param {HTMLElement} root the box
 * @param {Object} config see mount
 * @param {Object<string, string>} strings
 * @param {Array<{name: string, text: string}>} files the files of the project, read when a button is pressed
 * @param {function(): boolean} debugRun true when Run was taken by the debugger, see setupStep
 */
const setupRun = (root, config, strings, files, debugRun) => {
    const part = (region) => root.querySelector(`[data-region="${region}"]`);
    const panel = part('console');
    const runButton = part('run');
    const sql = config.lang === 'mysql';
    if (sql) {
        // SQL has no input: the query runs on the tables of the assignment.
        const stdin = part('stdin');
        stdin.hidden = true;
        stdin.previousElementSibling?.setAttribute('hidden', '');
    }
    const stepButton = part('step');
    runButton.addEventListener('click', async() => {
        if (debugRun()) {
            return;
        }
        panel.hidden = false;
        runButton.disabled = true;
        if (stepButton) {
            stepButton.disabled = true;
        }
        try {
            await showRunning(panel);
            const result = sql ?
                await Ajax.call([{
                    methodname: 'tiny_codelab_run',
                    args: {contextid: config.contextid, lang: 'mysql', code: files[0].text, setup: config.setup || ''},
                }])[0] :
                await runProgram(config.lang, files[0].text, part('stdin').value, config.contextid,
                    files.slice(1).map((f) => ({name: f.name, text: f.text})));
            await showResult(panel, result, {lang: config.lang, errorHints: !config.noassist});
        } catch (e) {
            await showError(panel, e);
        } finally {
            runButton.disabled = false;
            if (stepButton) {
                stepButton.disabled = false;
            }
        }
    });
    const checkButton = part('checktests');
    if (!checkButton) {
        return;
    }
    checkButton.addEventListener('click', async() => {
        const result = part('testresult');
        checkButton.disabled = true;
        result.textContent = '';
        try {
            const [answer] = Ajax.call([{
                methodname: 'assignsubmission_codelab_run_tests',
                args: {cmid: config.cmid, files: JSON.stringify(files.map((f) => ({name: f.name, text: f.text})))},
            }]);
            result.textContent = testsMessage(await answer, strings);
        } catch (e) {
            Notification.exception(e);
        } finally {
            checkButton.disabled = false;
        }
    });
};

/**
 * The button "Download ZIP": the files as they are in the editor now, also those not saved.
 *
 * @param {HTMLElement} root the box
 * @param {Array<{name: string, text: string}>} files the files of the project, read when the button is pressed
 */
const setupDownload = (root, files) => {
    root.querySelector('[data-region="zipdownload"]').addEventListener('click', async() => {
        try {
            const {downloadZip} = await import('tiny_codelab/zip-lazy');
            downloadZip(files, 'codelab-project.zip');
        } catch (e) {
            Notification.exception(e);
        }
    });
};

/**
 * What the student is told after a project was loaded from an archive.
 *
 * @param {{files: Array, skipped: string[], folders: boolean, moved: string}} project see readProject
 * @returns {Promise<string>}
 */
const importMessage = async(project) => {
    const parts = [await getString('ziploaded', COMPONENT, project.files.map((f) => f.name).join(', '))];
    if (project.folders) {
        parts.push(await getString('zipfolders', COMPONENT));
    }
    if (project.moved) {
        parts.push(await getString('zipmainmoved', COMPONENT, project.moved));
    }
    if (project.skipped.length) {
        const shown = project.skipped.slice(0, 10).join(', ') + (project.skipped.length > 10 ? ', ...' : '');
        parts.push(await getString('zipskipped', COMPONENT, shown));
    }
    return parts.join(' ');
};

/**
 * The button "Upload ZIP": the files of an archive in place of the files of the project.
 *
 * @param {HTMLElement} root the box
 * @param {Object} config see mount
 * @param {Array<{name: string, text: string}>} files the files of the project now
 * @param {function(string): void} showError
 * @param {function(Array): void} replace takes the new files
 */
const setupUpload = (root, config, files, showError, replace) => {
    const input = root.querySelector('[data-region="zipfile"]');
    const button = root.querySelector('[data-region="zipupload"]');
    const status = root.querySelector('[data-region="zipstatus"]');
    const load = async(archive) => {
        const {readProject, ZipError, MAX_ARCHIVE} = await import('assignsubmission_codelab/zipimport-lazy');
        try {
            if (archive.size > MAX_ARCHIVE) {
                throw new ZipError('errorziplarge');
            }
            const project = await readProject(await archive.arrayBuffer(), {
                lang: config.lang,
                maxfiles: config.maxfiles,
                mainnames: [files[0].name, mainFileName(config.lang)],
                folders: config.folders(),
                validname: (name) => nameProblem(name, [], {folders: config.folders()}) === '',
            });
            if (files.some((f) => f.text.trim() !== '')) {
                try {
                    await Notification.saveCancelPromise(await getString('zipupload', COMPONENT),
                        await getString('zipconfirm', COMPONENT), await getString('zipreplace', COMPONENT));
                } catch (e) {
                    return;
                }
            }
            replace(project.files);
            status.textContent = await importMessage(project);
        } catch (e) {
            if (!(e instanceof ZipError)) {
                throw e;
            }
            showError(await getString(e.id, COMPONENT, e.param));
        }
    };
    button.addEventListener('click', () => input.click());
    // The file input is a part of the form of Moodle: its changes are not changes of the form.
    input.addEventListener('change', async(event) => {
        event.stopPropagation();
        const archive = input.files[0];
        if (!archive) {
            return;
        }
        showError('');
        status.textContent = '';
        button.disabled = true;
        try {
            await load(archive);
        } catch (e) {
            Notification.exception(e);
        } finally {
            // The same archive can be chosen again.
            input.value = '';
            button.disabled = false;
        }
    });
};

/**
 * The project in a box: state, tabs and buttons.
 *
 * @param {HTMLElement} root the box made from the template
 * @param {Object} config
 * @param {string} config.lang
 * @param {number} config.maxfiles
 * @param {function(): boolean} config.folders whether files may be in folders now
 * @param {boolean} config.noassist
 * @param {boolean} config.readonly
 * @param {Array<{name: string, text: string}>} config.files
 * @param {boolean} config.run the program can be run (a console and the input are shown)
 * @param {string} config.step how the program goes step by step, see stepMode: browser, server or ''
 * @param {number} config.contextid the context the program is run in
 * @param {number} config.cmid the course module of the assignment, for the tests
 * @param {boolean} config.hastests the student can check the tests
 * @param {boolean} config.showresults the student sees the result of the tests
 * @param {string} config.setup SQL only: the statements that make the tables the query runs on
 * @param {?Array<Object>} config.comments the comments of the teacher the viewer may see (null: none are shown)
 * @param {boolean} config.canedit the viewer writes the comments (the teacher)
 * @param {number} config.commentsof the student whose project this is
 * @param {?function(Array): void} config.onChange called with the files after each change
 * @param {?function(): void} config.refresh set here: draws the shown file again (after a change of config.lang)
 * @param {Object<string, string>} strings
 * @returns {Promise<void>}
 */
const mount = async(root, config, strings) => {
    const files = config.files;
    const part = (region) => root.querySelector(`[data-region="${region}"]`);
    const tabs = part('tabs');
    const errorBox = part('error');
    let active = 0;
    let switching = false;
    let editor = null;
    let notes = null;
    // The breakpoints of the files, when the program can go step by step; no file changes its place while it runs.
    let tracker = null;
    let busy = false;

    const showError = (text) => {
        errorBox.textContent = text;
        errorBox.hidden = text === '';
    };

    const changed = () => {
        if (config.onChange) {
            config.onChange(files.map((f) => ({name: f.name, text: f.text})));
        }
    };

    const buttons = () => Array.from(tabs.querySelectorAll('button'));

    // The file that becomes the main program when the first one is deleted, or -1.
    const nextMain = () => files.findIndex((f, i) => i > 0 && !f.name.includes('/'));

    // Which buttons make sense now: no adding past the limit, no deleting the last file, no moving the main one.
    const updateButtons = () => {
        const note = part('stepnote');
        if (note) {
            note.hidden = files.length < 2;
        }
        if (config.readonly) {
            return;
        }
        part('add').disabled = busy || files.length >= config.maxfiles;
        // The main program is in no folder, so another file without one must take its place.
        const next = nextMain();
        part('delete').disabled = busy || files.length <= 1 || (active === 0 && next < 0);
        part('setmain').disabled = busy || active === 0 || files[active].name.includes('/');
        part('rename').disabled = part('zipupload').disabled = busy;
    };

    const select = (index) => {
        active = Math.max(0, Math.min(files.length - 1, index));
        buttons().forEach((btn, i) => {
            btn.classList.toggle('active', i === active);
            btn.setAttribute('aria-selected', i === active ? 'true' : 'false');
            btn.tabIndex = i === active ? 0 : -1;
        });
        // On a phone the tabs are one line that scrolls.
        const tab = buttons()[active];
        if (tab && tabs.scrollWidth > tabs.clientWidth) {
            tabs.scrollLeft = tab.offsetLeft - tabs.offsetLeft - (tabs.clientWidth - tab.offsetWidth) / 2;
        }
        if (editor) {
            switching = true;
            tracker?.leave();
            try {
                editor.setValue(files[active].text);
                editor.setLanguage(languageOf(files[active].name, active, config.lang));
            } finally {
                tracker?.enter();
                switching = false;
            }
            if (notes) {
                editor.setMarkedLine(null);
                notes.refresh();
            }
        }
        updateButtons();
    };

    const drawTabs = () => {
        tabs.replaceChildren();
        const names = tabNames(files);
        files.forEach((file, i) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'assignsubmission_codelab-tab';
            btn.setAttribute('role', 'tab');
            btn.textContent = names[i];
            if (i === 0) {
                btn.dataset.main = '1';
                btn.title = strings.mainfile;
            } else if (names[i] !== file.name) {
                btn.title = file.name;
            }
            btn.addEventListener('click', () => select(i));
            btn.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                    e.preventDefault();
                    const next = (i + (e.key === 'ArrowRight' ? 1 : -1) + files.length) % files.length;
                    select(next);
                    buttons()[next].focus();
                }
            });
            tabs.append(btn);
        });
        select(active);
    };

    editor = await createEditor(part('editor'), {
        value: files[0].text,
        lang: languageOf(files[0].name, 0, config.lang),
        readOnly: config.readonly,
        noassist: config.noassist,
        minLines: config.readonly ? 3 : 12,
        maxLines: 40,
        label: strings.editorlabel,
        // The margin left of the lines is for the comments of the teacher, or else for breakpoints.
        markLine: config.canedit,
        breakpoints: !!config.step && !config.canedit,
        markLabel: strings.commentline,
    });
    editor.onChange((value) => {
        if (switching) {
            return;
        }
        files[active].text = value;
        changed();
    });
    // The language services know the other files too, so a header or a function of another file is not marked as an error.
    editor.setCompanions?.(() => files.filter((file, i) => i !== active).map(({name, text}) => ({name, code: text})),
        () => folderOf(files[active].name));
    if (config.step) {
        tracker = trackFiles(editor, files, () => active, select);
    }
    drawTabs();
    // The language of the assignment can change in its settings form: draw the shown file again.
    config.refresh = () => select(active);
    if (config.comments) {
        notes = await setupComments({
            root, editor, files, active: () => active, show: select, comments: config.comments, canedit: config.canedit,
            cmid: config.cmid, userid: config.commentsof,
        });
    }
    if (config.run) {
        const debugRun = tracker ? setupStep(root, config, files, tracker.editor, (value) => {
            busy = value;
            if (busy && !config.readonly) {
                part('namecancel').click();
            }
            updateButtons();
        }) : () => false;
        setupRun(root, config, strings, files, debugRun);
    }
    setupDownload(root, files);
    if (config.readonly) {
        return;
    }

    // The row where a name is typed, for a new file and for renaming.
    const nameRow = part('namerow');
    const nameInput = part('nameinput');
    let naming = null;
    const closeName = () => {
        nameRow.hidden = true;
        naming = null;
        showError('');
    };
    const openName = (mode, value) => {
        naming = mode;
        nameInput.value = value;
        nameInput.placeholder = config.folders() ? strings.filenamefolders : '';
        nameRow.hidden = false;
        nameInput.focus();
        nameInput.select();
    };
    const acceptName = () => {
        const name = nameInput.value.trim();
        const others = naming === 'rename' ? files.filter((f, i) => i !== active) : files;
        const problem = nameProblem(name, others, {folders: config.folders(), main: naming === 'rename' && active === 0});
        if (problem) {
            showError(strings[problem]);
            return;
        }
        if (naming === 'add') {
            files.push({name, text: ''});
            active = files.length - 1;
        } else {
            files[active].name = name;
        }
        closeName();
        drawTabs();
        changed();
    };
    setupUpload(root, config, files, showError, (loaded) => {
        closeName();
        files.splice(0, files.length, ...loaded);
        active = 0;
        drawTabs();
        changed();
    });
    part('nameok').addEventListener('click', acceptName);
    part('namecancel').addEventListener('click', closeName);
    nameInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            acceptName();
        } else if (e.key === 'Escape') {
            closeName();
        }
    });
    part('add').addEventListener('click', () => openName('add', ''));
    part('rename').addEventListener('click', () => openName('rename', files[active].name));
    part('setmain').addEventListener('click', () => {
        const [moved] = files.splice(active, 1);
        files.unshift(moved);
        active = 0;
        drawTabs();
        changed();
    });
    part('delete').addEventListener('click', async() => {
        try {
            await Notification.deleteCancelPromise(strings.deletefile, strings.confirmdelete.replace('{$a}', files[active].name),
                strings.deletefile);
        } catch (e) {
            return;
        }
        if (active === 0) {
            const next = nextMain();
            files.splice(1, 0, ...files.splice(next, 1));
        }
        files.splice(active, 1);
        active = Math.min(active, files.length - 1);
        drawTabs();
        changed();
    });
};

/**
 * Build the editor into a place of the page.
 *
 * @param {HTMLElement} place the element the box is added to
 * @param {Object} config see mount
 * @returns {Promise<void>}
 */
const build = async(place, config) => {
    const keys = ['mainfile', 'editorlabel', 'errorname', 'errornametaken', 'deletefile', 'confirmdelete', 'testsshown',
        'testsdone', 'testsnone', 'testsbusy', 'commentline', 'errorpath', 'errorfolders', 'errormainfolder', 'filenamefolders'];
    const values = await getStrings(keys.map((key) => ({key, component: COMPONENT})));
    const strings = Object.fromEntries(keys.map((key, i) => [key, values[i]]));
    config.step = stepMode(config);
    const {html, js} = await Templates.renderForPromise('assignsubmission_codelab/editor', {
        readonly: config.readonly,
        run: config.run,
        step: config.step !== '',
        stepmain: config.step === 'browser',
        hastests: config.hastests && !config.readonly,
        hascomments: !!config.comments && (config.canedit || config.comments.length > 0),
        canedit: config.canedit,
    });
    Templates.appendNodeContents(place, html, js);
    await mount(place.querySelector('[data-region="project"]'), config, strings);
};

/**
 * The form of the student, or the settings of the assignment: the editor replaces the field with the files.
 *
 * @param {Object} options
 * @param {string} options.fieldid id of the field that holds the files as JSON
 * @param {string} options.lang CodeLab language of the project
 * @param {number} options.maxfiles
 * @param {boolean} options.noassist
 * @param {Array<{name: string, text: string}>} [options.starter] files for a project that is still empty
 * @param {boolean} [options.folders] files may be in folders
 * @param {string} [options.foldersfieldid] id of a checkbox that allows folders (the settings form): it decides
 * @param {string} [options.langfieldid] id of a select with the language (the settings form): it decides the language
 * @param {boolean} [options.run] the program can be run
 * @param {number} [options.contextid] the context the program is run in
 * @param {number} [options.cmid] the course module of the assignment
 * @param {boolean} [options.hastests] the assignment has tests
 * @param {boolean} [options.showresults] the student sees the result of the tests
 * @param {string} [options.setup] SQL: the statements that make the tables
 * @param {string} [options.pyodide] address of Pyodide, for Step in Python
 * @param {string[]} [options.interactive] languages of the interactive server, for Step in the other languages
 * @returns {Promise<void>}
 */
export const init = async({
    fieldid, lang, maxfiles, noassist, starter = [], langfieldid = '', run = false, contextid = 0, cmid = 0,
    hastests = false, showresults = false, setup = '', pyodide = '', interactive = [], folders = false, foldersfieldid = '',
}) => {
    const field = document.getElementById(fieldid);
    if (!field) {
        return;
    }
    const langField = langfieldid ? document.getElementById(langfieldid) : null;
    if (langField && langField.value) {
        lang = langField.value;
    }
    let files = readFiles(field.value, lang);
    // A new project starts from the files of the teacher, when there are some.
    if (!parseFiles(field.value).length && starter.length) {
        files = starter.map((f) => ({name: f.name, text: f.text}));
    }
    const place = document.createElement('div');
    field.after(place);
    field.hidden = true;
    const write = (list) => {
        field.value = JSON.stringify(list);
        field.dispatchEvent(new Event('change', {bubbles: true}));
    };
    const config = {
        lang,
        maxfiles: Math.max(1, Math.min(MAX_FILES, maxfiles)),
        folders: () => (foldersfieldid ? !!document.getElementById(foldersfieldid)?.checked : folders),
        noassist,
        readonly: false,
        files,
        onChange: write,
        refresh: null,
        run,
        contextid,
        cmid,
        hastests,
        showresults,
        setup,
        pyodide,
        interactive,
        comments: null,
        canedit: false,
        commentsof: 0,
    };
    langField?.addEventListener('change', () => {
        config.lang = langField.value;
        config.refresh?.();
    });
    try {
        await build(place, config);
        // The starter files are the content now, also when the student changes nothing.
        field.value = JSON.stringify(files);
    } catch (e) {
        // The plain field stays: the files can still be typed as JSON.
        field.hidden = false;
        place.remove();
        Notification.exception(e);
    }
};

/**
 * Show the files of a submitted project for reading, in place of the text of the files.
 *
 * @param {Object} options
 * @param {string} options.containerid id of the element that holds the text of the files
 * @param {string} options.lang CodeLab language of the project
 * @param {Array<{name: string, text: string}>} options.files
 * @param {boolean} [options.run] the program can be run (by the teacher)
 * @param {number} [options.contextid] the context the program is run in
 * @param {number} [options.cmid] the course module of the assignment
 * @param {string} [options.setup] SQL: the statements that make the tables
 * @param {Array<Object>} [options.comments] the comments of the teacher the viewer may see
 * @param {boolean} [options.canedit] the viewer is the teacher and writes the comments
 * @param {number} [options.commentsof] the student whose project this is
 * @param {string} [options.pyodide] see init
 * @param {string[]} [options.interactive] see init
 * @returns {Promise<void>}
 */
export const view = async({
    containerid, lang, files, run = false, contextid = 0, cmid = 0, comments = [], canedit = false, commentsof = 0,
    setup = '', pyodide = '', interactive = [],
}) => {
    const container = document.getElementById(containerid);
    if (!container || !files.length) {
        return;
    }
    const place = document.createElement('div');
    container.after(place);
    try {
        await build(place, {
            lang, maxfiles: MAX_FILES, folders: () => false,
            noassist: true, readonly: true, files, onChange: null, run, contextid, cmid,
            hastests: false, showresults: false, comments, canedit, commentsof, setup,
            pyodide, interactive,
        });
        container.hidden = true;
    } catch (e) {
        place.remove();
    }
};
