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
 * Strings of the CodeLab assignment submission, language en.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Add file';
$string['allowrun'] = 'Students can run the program';
$string['changefiles'] = 'Change the files of the project';
$string['confirmdelete'] = 'Delete the file {$a}? The other files stay.';
$string['default'] = 'Enabled by default';
$string['default_help'] = 'If set, this submission method will be enabled by default for all new assignments.';
$string['deletefile'] = 'Delete file';
$string['editorlabel'] = 'Code of the file';
$string['enabled'] = 'CodeLab project';
$string['enabled_help'] = 'If enabled, students write and submit a project of up to six files in a programming language, in the CodeLab code editor.';
$string['errorbinary'] = 'Only text files can be submitted.';
$string['errorinvalid'] = 'The files of the project could not be read.';
$string['errorname'] = 'A file name is not allowed or is used twice. Use letters, digits and underscores with one extension, for example main.py.';
$string['errornametaken'] = 'A file with this name already exists.';
$string['errortoolarge'] = 'A file is larger than 64 KB.';
$string['errortoomany'] = 'The project has more files than this assignment allows.';
$string['filename'] = 'File name';
$string['filesoftheproject'] = 'Files of the project';
$string['lang'] = 'Programming language';
$string['lang_help'] = 'The language of the projects of this assignment. The language of a project already submitted does not change when you change it here.';
$string['mainfile'] = 'Main program';
$string['maxfiles'] = 'Maximum number of files';
$string['maxfiles_help'] = 'The most files a project may have, from 1 to 6. The first file is the main program. File names have letters, digits and underscores, with one extension, and files are not placed in folders.';
$string['noassist'] = 'No typing help';
$string['noassist_help'] = 'Turns off completions, hints and quick fixes in the editor, as for an exam.';
$string['pluginname'] = 'CodeLab project';
$string['privacy:metadata:assignmentid'] = 'Assignment ID';
$string['privacy:metadata:countpurpose'] = 'The number of files of the project.';
$string['privacy:metadata:filepurpose'] = 'The files of the project of the student.';
$string['privacy:metadata:langpurpose'] = 'The programming language of the project.';
$string['privacy:metadata:submissionpurpose'] = 'The submission ID that links the project to the submission of the student.';
$string['privacy:metadata:tablepurpose'] = 'Stores the description of the project of each submission.';
$string['privacy:path'] = 'Project';
$string['renamefile'] = 'Rename';
$string['setmain'] = 'Make main';
$string['starter'] = 'Starting files';
$string['starter_help'] = 'The files every new project starts with, for example a program with the parts the student must finish. A student who changes nothing has not submitted anything. Leave it empty for an empty main program.';
$string['summary'] = '{$a->files} file(s), {$a->size}, {$a->lang}';
