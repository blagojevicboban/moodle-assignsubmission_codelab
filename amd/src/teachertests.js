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
 * The tests of a submission for the teacher: the button that runs the tests again on the saved files of a student.
 *
 * @module     assignsubmission_codelab/teachertests
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Ajax from 'core/ajax';
import Notification from 'core/notification';
import {getStrings} from 'core/str';

const COMPONENT = 'assignsubmission_codelab';

/**
 * Show the result of a run: the summary and a line for every test, or a message when the tests could not run.
 *
 * @param {HTMLElement} box the box of the tests
 * @param {Object} answer status, summary, lines and problem of the external function
 * @param {Object<string, string>} strings
 */
const show = (box, answer, strings) => {
    const summary = box.querySelector('[data-region="summary"]');
    const list = box.querySelector('[data-region="lines"]');
    const problem = box.querySelector('[data-region="problem"]');
    list.textContent = '';
    problem.textContent = answer.problem || '';
    problem.hidden = !answer.problem;
    if (answer.status !== 'done') {
        const nothing = answer.status === 'notests' || answer.status === 'nosubmission';
        const failed = {toomany: strings.reruntoomany, nofolders: strings.testsnofolders}[answer.status] || strings.testsbusy;
        summary.textContent = nothing ? strings.rerunnone : failed;
        return;
    }
    summary.textContent = answer.summary;
    answer.lines.forEach((line) => {
        const item = document.createElement('li');
        item.textContent = line;
        list.appendChild(item);
    });
};

/**
 * Bind the button of a box of tests.
 *
 * @param {Object} config
 * @param {string} config.containerid id of the box
 * @param {number} config.cmid the course module of the assignment
 * @param {number} config.userid the student
 * @returns {Promise<void>}
 */
export const init = async({containerid, cmid, userid}) => {
    const box = document.getElementById(containerid);
    const button = box ? box.querySelector('[data-region="rerun"]') : null;
    if (!button) {
        return;
    }
    const keys = ['rerunnone', 'reruntoomany', 'testsbusy', 'testsnofolders'];
    const values = await getStrings(keys.map((key) => ({key, component: COMPONENT})));
    const strings = Object.fromEntries(keys.map((key, i) => [key, values[i]]));
    button.addEventListener('click', async() => {
        button.disabled = true;
        try {
            const [answer] = Ajax.call([{methodname: 'assignsubmission_codelab_rerun_tests', args: {cmid, userid}}]);
            show(box, await answer, strings);
        } catch (e) {
            Notification.exception(e);
        } finally {
            button.disabled = false;
        }
    });
};
