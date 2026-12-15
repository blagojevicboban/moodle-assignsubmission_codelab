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
/**
 * Comments of a teacher on the lines of a project: the notes under the lines of the shown file, the list of all comments
 * of the project, and, for the teacher, the form that adds a comment to the marked line and the delete buttons.
 *
 * @module     assignsubmission_codelab/linecomments
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Ajax from 'core/ajax';
import Notification from 'core/notification';
import Templates from 'core/templates';
import {getStrings} from 'core/str';

const COMPONENT = 'assignsubmission_codelab';

/** The most characters of a comment: the same as the PHP side. */
const MAX_LENGTH = 1000;

/**
 * The comments of the shown file by line, for the notes under the lines.
 *
 * @param {Array<{filename: string, line: number, comment: string, teacher: string}>} comments
 * @param {string} filename
 * @param {number} lineCount the lines the file has now
 * @returns {Array<{line: number, text: string}>}
 */
export const notesOf = (comments, filename, lineCount) => comments
    .filter((c) => c.filename === filename && c.line >= 1 && c.line <= lineCount)
    .map((c) => ({line: c.line, text: c.teacher ? `${c.teacher}: ${c.comment}` : c.comment}));

/**
 * The comments for the template of the list: where each one is, and whether its line still is in the file.
 *
 * @param {Array<Object>} comments
 * @param {Array<{name: string, text: string}>} files
 * @param {boolean} canedit the viewer may delete
 * @param {string} where the string 'commentwhere' with {$a->file} and {$a->line}
 * @returns {Array<Object>}
 */
export const listContext = (comments, files, canedit, where) => comments.map((c) => {
    const file = files.find((f) => f.name === c.filename);
    const old = !file || c.line > file.text.split('\n').length;
    return {
        id: c.id,
        where: where.replace('{$a->file}', c.filename).replace('{$a->line}', c.line),
        filename: c.filename,
        line: c.line,
        text: c.comment,
        teacher: c.teacher,
        time: c.time,
        old,
        canedit,
    };
});

/**
 * Start the comments of a project box.
 *
 * @param {Object} options
 * @param {HTMLElement} options.root the box of the project
 * @param {Object} options.editor the code editor (tiny_codelab/monaco)
 * @param {Array<{name: string, text: string}>} options.files the files of the project (read when drawn)
 * @param {function(): number} options.active the index of the shown file
 * @param {function(number): void} options.show shows a file by its index
 * @param {Array<Object>} options.comments the comments the viewer may see
 * @param {boolean} options.canedit the viewer is the teacher
 * @param {number} options.cmid the course module
 * @param {number} options.userid the student
 * @returns {Promise<{refresh: function(): void}>} refresh draws the notes of the shown file again (after another file was shown)
 */
export const setup = async({root, editor, files, active, show, comments, canedit, cmid, userid}) => {
    const part = (region) => root.querySelector(`[data-region="${region}"]`);
    const keys = ['commentwhere', 'commentpick', 'commentdeleteconfirm', 'commentdelete', 'commentlabel'];
    const values = await getStrings(keys.map((key) => ({key, component: COMPONENT})));
    const strings = Object.fromEntries(keys.map((key, i) => [key, values[i]]));
    const list = part('commentlist');
    const text = part('commenttext');
    const error = part('commenterror');
    let current = comments;

    const showError = (message) => {
        if (error) {
            error.textContent = message;
            error.hidden = message === '';
        }
    };

    const drawNotes = () => {
        editor.clearLineNotes();
        const file = files[active()];
        notesOf(current, file.name, file.text.split('\n').length)
            .forEach((note) => editor.addLineNote(note.line, note.text, 'teacher'));
    };

    const drawList = async() => {
        const {html, js} = await Templates.renderForPromise('assignsubmission_codelab/comment_list', {
            comments: listContext(current, files, canedit, strings.commentwhere),
            none: current.length === 0,
        });
        Templates.replaceNodeContents(list, html, js);
    };

    const update = async(answer) => {
        current = answer.comments;
        drawNotes();
        await drawList();
    };

    list.addEventListener('click', async(e) => {
        const button = e.target.closest('button[data-action]');
        if (!button) {
            return;
        }
        const item = current.find((c) => c.id === Number(button.dataset.id));
        if (!item) {
            return;
        }
        if (button.dataset.action === 'go') {
            const index = files.findIndex((f) => f.name === item.filename);
            if (index >= 0) {
                show(index);
                editor.highlightLine(item.line);
            }
            return;
        }
        try {
            await Notification.deleteCancelPromise(strings.commentdelete, strings.commentdeleteconfirm, strings.commentdelete);
        } catch (cancelled) {
            return;
        }
        try {
            const [answer] = Ajax.call([{
                methodname: 'assignsubmission_codelab_delete_comment',
                args: {cmid, userid, commentid: item.id},
            }]);
            await update(await answer);
        } catch (failure) {
            Notification.exception(failure);
        }
    });

    const add = part('commentadd');
    if (canedit && add && text) {
        text.maxLength = MAX_LENGTH;
        add.addEventListener('click', async() => {
            showError('');
            const line = editor.getMarkedLine();
            const body = text.value.trim();
            if (!line) {
                showError(strings.commentpick);
                return;
            }
            if (body === '') {
                text.focus();
                return;
            }
            add.disabled = true;
            try {
                const [answer] = Ajax.call([{
                    methodname: 'assignsubmission_codelab_add_comment',
                    args: {cmid, userid, filename: files[active()].name, line, comment: body},
                }]);
                await update(await answer);
                text.value = '';
                editor.setMarkedLine(null);
            } catch (failure) {
                showError(failure.message || String(failure));
            } finally {
                add.disabled = false;
            }
        });
    }

    drawNotes();
    await drawList();
    return {refresh: drawNotes};
};
