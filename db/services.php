<?php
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
 * Web services of the CodeLab assignment submission.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'assignsubmission_codelab_run_tests' => [
        'classname' => 'assignsubmission_codelab\external\run_tests',
        'description' => 'Run the tests of the assignment on the files of the student and keep the result.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
        'capabilities' => 'mod/assign:submit',
    ],
    'assignsubmission_codelab_rerun_tests' => [
        'classname' => 'assignsubmission_codelab\external\rerun_tests',
        'description' => 'Run the tests of the assignment again on the saved files of a student (for the teacher).',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
        'capabilities' => 'mod/assign:grade',
    ],
    'assignsubmission_codelab_add_comment' => [
        'classname' => 'assignsubmission_codelab\external\add_comment',
        'description' => 'Add a comment of the teacher on a line of a file of the project of a student.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
        'capabilities' => 'mod/assign:grade',
    ],
    'assignsubmission_codelab_delete_comment' => [
        'classname' => 'assignsubmission_codelab\external\delete_comment',
        'description' => 'Delete a comment of the teacher on the project of a student.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
        'capabilities' => 'mod/assign:grade',
    ],
    'assignsubmission_codelab_list_comments' => [
        'classname' => 'assignsubmission_codelab\external\list_comments',
        'description' => 'The comments of the teacher on the project of a student.',
        'type' => 'read',
        'ajax' => true,
        'loginrequired' => true,
        'capabilities' => 'mod/assign:grade',
    ],
];
