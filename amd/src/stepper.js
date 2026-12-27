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
 * Step by step through a project: the debugger of tiny_codelab over the one editor that shows the files in turn. Python
 * runs in the browser; C, C++, C#, Java and JavaScript on the interactive server of the site.
 *
 * @module     assignsubmission_codelab/stepper
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {available as pythonAvailable} from 'tiny_codelab/python';
import {PythonSession} from 'tiny_codelab/session';
import {RemoteSession, stepsInteractively} from 'tiny_codelab/remote';

/**
 * How the project goes step by step on this site and in this browser.
 *
 * @param {Object} config
 * @param {boolean} config.run the program can be run
 * @param {string} config.lang
 * @param {string} [config.pyodide] address of Pyodide, or ''
 * @param {string[]} [config.interactive] languages of the interactive server
 * @returns {string} browser, server or '' (no Step)
 */
export const stepMode = (config) => {
    if (!config.run) {
        return '';
    }
    if (config.lang === 'python') {
        return config.pyodide && pythonAvailable() ? 'browser' : '';
    }
    return stepsInteractively(config.interactive, config.lang) ? 'server' : '';
};

/**
 * The files of a project as the debugger sees them: the breakpoints of each file, also of those not shown, and the tab
 * that opens when the program stops in its file.
 *
 * @param {Object} editor the editor of tiny_codelab
 * @param {Array<{name: string, text: string}>} files the files of the project (changed in place, the first is the main one)
 * @param {function(): number} active index of the shown file
 * @param {function(number): void} show opens the tab of a file
 * @returns {{leave: function(): void, enter: function(): void, editor: Object}} leave and enter are called before and
 *     after another file is put in the editor; editor is given to the debugger
 */
export const trackFiles = (editor, files, active, show) => {
    // By the file, not by its place: files are added, removed and renamed.
    const kept = new WeakMap();
    const listeners = [];
    let shown = files[active()];
    let changing = false;

    const all = () => files.flatMap((file, i) => (file === shown ? editor.getBreakpoints() : kept.get(file) || [])
        .map((bp) => {
            if (i === 0) {
                return bp;
            }
            return typeof bp === 'number' ? {line: bp, file: file.name} : {...bp, file: file.name};
        }));

    editor.onBreakpointsChange(() => {
        if (!changing) {
            const list = all();
            listeners.forEach((fn) => fn(list));
        }
    });

    return {
        leave: () => {
            kept.set(shown, editor.getBreakpoints());
            changing = true;
        },
        enter: () => {
            shown = files[active()];
            editor.setBreakpoints(kept.get(shown) || [], false);
            changing = false;
        },
        editor: {
            getValue: () => files[0].text,
            getMainValue: () => files[0].text,
            hasFile: (name) => files.findIndex((file) => file.name === name) > 0,
            getBreakpoints: all,
            onBreakpointsChange: (fn) => listeners.push(fn),
            setValues: (values) => editor.setValues(values),
            addLineNote: (...args) => editor.addLineNote(...args),
            clearLineNotes: () => editor.clearLineNotes(),
            focus: () => editor.focus(),
            highlightLine: (line, name = null) => {
                const index = name ? files.findIndex((file) => file.name === name) : 0;
                if (line && index >= 0 && index !== active()) {
                    show(index);
                }
                editor.highlightLine(line);
            },
        },
    };
};

/**
 * The debugger of a project.
 *
 * @param {Object} options
 * @param {string} options.mode browser or server, see stepMode
 * @param {Object} options.config see stepMode; also contextid and noassist
 * @param {Object} options.editor the editor of trackFiles
 * @param {Array<{name: string, text: string}>} options.files
 * @param {HTMLElement} options.panel the console
 * @param {HTMLElement} options.vars the box of the call stack, the variables and the memory view
 * @param {function(string): void} options.onState idle, running or paused
 * @returns {Object} a session of tiny_codelab: start(step, stdin), resume(), step(), stop() and state
 */
export const createStepper = ({mode, config, editor, files, panel, vars, onState}) => {
    const options = {
        editor,
        panel,
        vars,
        onState,
        program: () => files[0].text,
        files: () => files.slice(1).map((file) => ({name: file.name, text: file.text})),
        errorHints: !config.noassist,
    };
    if (mode === 'server') {
        return new RemoteSession({lang: config.lang, contextid: config.contextid, ...options});
    }
    // Python in the browser stops only in the main program: it does not know the lines of the other files.
    const own = (list) => list.filter((bp) => !bp.file);
    return new PythonSession({base: config.pyodide, ...options, editor: {
        ...editor,
        getBreakpoints: () => own(editor.getBreakpoints()),
        onBreakpointsChange: (fn) => editor.onBreakpointsChange((list) => fn(own(list))),
    }});
};
