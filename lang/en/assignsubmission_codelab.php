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
$string['autograde'] = 'Grade from tests';
$string['autograde_help'] = 'If checked, the grade is the share of the tests that the project passes, times the maximum grade. The server runs the tests when the student submits the project (a draft is not graded). A grade that a teacher has given is never changed. Needs tests and a grade of the type Point.';
$string['changefiles'] = 'Change the files of the project';
$string['checktests'] = 'Check tests';
$string['commentadd'] = 'Add comment';
$string['commentdelete'] = 'Delete comment';
$string['commentdeleteconfirm'] = 'Delete this comment?';
$string['commentlabel'] = 'Comment on the line {$a}';
$string['commentline'] = 'Comment on this line';
$string['commentoldline'] = 'This line is not in the file any more.';
$string['commentpick'] = 'Click left of the line numbers (or press Alt+M in the code) to choose the line, then write the comment.';
$string['commentscount'] = '{$a} comment(s) of the teacher on the code';
$string['commentsnone'] = 'There are no comments yet.';
$string['commentstitle'] = 'Comments on the code';
$string['commentwhere'] = '{$a->file}, line {$a->line}';
$string['confirmdelete'] = 'Delete the file {$a}? The other files stay.';
$string['default'] = 'Enabled by default';
$string['default_help'] = 'If set, this submission method will be enabled by default for all new assignments.';
$string['deletefile'] = 'Delete file';
$string['editorlabel'] = 'Code of the file';
$string['enabled'] = 'CodeLab project';
$string['enabled_help'] = 'If enabled, students write and submit a project of up to 15 files in a programming language, in the CodeLab code editor.';
$string['errorbinary'] = 'Only text files can be submitted.';
$string['errorcommentempty'] = 'The comment is empty.';
$string['errorcommentline'] = 'The comment needs a file of the project and a line of it.';
$string['errorcommenttoolong'] = 'A comment has at most {$a} characters.';
$string['errorcommenttoomany'] = 'A submission has at most {$a} comments.';
$string['errorfolders'] = 'This assignment has no folders: write only the name of the file.';
$string['errorinvalid'] = 'The files of the project could not be read.';
$string['errormainfolder'] = 'The main program cannot be in a folder.';
$string['errorname'] = 'A file name is not allowed or is used twice. Use letters, digits and underscores with one extension, for example main.py.';
$string['errornametaken'] = 'A file with this name already exists.';
$string['errornosubmission'] = 'The student has no submission.';
$string['errorpath'] = 'The name is not allowed. Use letters, digits and underscores with one extension, and up to three folders before it, for example models/Shape.java. A folder may not be named prog or have the name of a file.';
$string['errorsqlargs'] = 'Tests of an SQL assignment have no arguments: remove the lines args:.';
$string['errortestfilelarge'] = 'The test file is too large: at most 48 KB.';
$string['errortestfilemany'] = 'The test file has more than 20 tests.';
$string['errortestfilenone'] = 'No test was found in the test file. See the help for how a test is written in this language; in Java and C# write only the methods, without a class around them.';
$string['errortestfilesame'] = 'Two tests of the test file have the same name.';
$string['errortests'] = 'The tests are not written correctly: each test needs an input, a line ===, and the expected output, with a line --- between tests; the input and the output are at most 4 KB.';
$string['errortoolarge'] = 'A file is larger than 64 KB.';
$string['errortoomany'] = 'The project has more files than this assignment allows.';
$string['errortoomanytests'] = 'There are more than 10 tests.';
$string['errortotal'] = 'All files together are larger than 384 KB.';
$string['errorziplarge'] = 'The archive is larger than 20 MB. Leave out the folders that the IDE makes.';
$string['errorzipnofiles'] = 'The archive has no text files that can be a part of the project.';
$string['errorzippassword'] = 'The archive is protected by a password. Make one without a password.';
$string['errorzipread'] = 'The archive could not be read. Choose a ZIP file.';
$string['errorzipsamename'] = 'The archive has more than one file named {$a}. Files are not placed in folders, so every name can be used once.';
$string['errorzipsamepath'] = 'The archive has more than one file that would be {$a} in the project.';
$string['errorziptoomany'] = 'The archive has {$a->count} files, but this assignment allows {$a->max}. Nothing was changed.';
$string['filename'] = 'File name';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Files of the project';
$string['folders'] = 'Allow folders';
$string['folders_help'] = 'If checked, the files of a project can be in folders, up to three deep: packages in Java, Models/ and Services/ in C#, modules in Python and JavaScript, headers in C and C++. A student writes the folder in the name of the file, for example models/Shape.java, and an uploaded ZIP archive keeps its folders. The main program is never in a folder. Folders need the CodeLab runner 0.46 and do not work on Jobe.';
$string['input'] = 'Input of the program';
$string['lang'] = 'Programming language';
$string['lang_help'] = 'The language of the projects of this assignment. The language of a project already submitted does not change when you change it here.';
$string['mainfile'] = 'Main program';
$string['maxfiles'] = 'Maximum number of files';
$string['maxfiles_help'] = 'The most files a project may have, from 1 to 15; an older CodeLab runner allows 6. The files together have at most 384 KB. The first file is the main program. File names have letters, digits and underscores, with one extension. Folders have a setting of their own, when the server supports them.';
$string['noassist'] = 'No typing help';
$string['noassist_help'] = 'Turns off completions, hints and quick fixes in the editor, as for an exam.';
$string['pluginname'] = 'CodeLab project';
$string['privacy:comments'] = 'Comments of the teacher';
$string['privacy:metadata:assignmentid'] = 'Assignment ID';
$string['privacy:metadata:commentfile'] = 'The file of the project the comment is on.';
$string['privacy:metadata:commentline'] = 'The line of the file the comment is on.';
$string['privacy:metadata:commentpurpose'] = 'Stores the comments of a teacher on the lines of a project.';
$string['privacy:metadata:commenttext'] = 'The text of the comment.';
$string['privacy:metadata:commenttime'] = 'When the comment was written.';
$string['privacy:metadata:commentuser'] = 'The teacher who wrote the comment.';
$string['privacy:metadata:countpurpose'] = 'The number of files of the project.';
$string['privacy:metadata:filepurpose'] = 'The files of the project of the student.';
$string['privacy:metadata:langpurpose'] = 'The programming language of the project.';
$string['privacy:metadata:submissionpurpose'] = 'The submission ID that links the project to the submission of the student.';
$string['privacy:metadata:tablepurpose'] = 'Stores the description of the project of each submission.';
$string['privacy:metadata:testpurpose'] = 'The result of the last check of the tests of the project.';
$string['privacy:path'] = 'Project';
$string['renamefile'] = 'Rename';
$string['rerunnone'] = 'There is nothing to run: the assignment has no tests or the student has no saved files.';
$string['reruntests'] = 'Run tests again';
$string['reruntoomany'] = 'The project has 15 files. With a test file a project may have at most 14, so the tests cannot run on it.';
$string['run'] = 'Run';
$string['setmain'] = 'Make main';
$string['setup'] = 'Database setup (SQL)';
$string['setup_help'] = 'For the language MySQL: the statements that create the tables and rows the query of the student runs on, for example CREATE TABLE and INSERT. They run before the query, on a fresh database each time. The students\' Run uses the same setup, so it is sent to their browser: do not put secrets in it. A test then holds SQL that runs after the query of the student (for example a SELECT that checks a table) and the expected output of the whole run; leave the test input empty to check only the output of the query. Rows come in the order the query gives them.';
$string['showresults'] = 'Students see the result of the tests';
$string['showresults_help'] = 'If checked, a student who checks the tests sees how many passed. The tests themselves are never shown. The teacher always sees the result for the saved files.';
$string['similarity'] = 'Similar projects';
$string['similarityback'] = 'Back to the similar projects';
$string['similaritycolumn'] = 'Similarity';
$string['similaritycompare'] = 'Compare';
$string['similaritycompared'] = 'Projects compared: {$a}.';
$string['similarityfirst'] = 'First project';
$string['similaritylevel'] = 'Least similarity';
$string['similaritylimited'] = 'Shown are the {$a->shown} most similar pairs of {$a->found}. Choose a higher similarity to see fewer pairs.';
$string['similaritymarked'] = 'Matching parts are marked and have the same number on both sides.';
$string['similaritynone'] = 'No two projects are at least {$a}% similar.';
$string['similaritynoparts'] = 'No function or class as a whole matches.';
$string['similaritynote'] = 'The projects are compared by the structure of the code: spaces, comments, the names of variables and functions, the order of the functions and the starting files do not count. Nothing is sent outside this site. Similar code is not a proof of copying, least of all in short tasks: look at both projects and talk to the students before you decide.';
$string['similaritypart'] = 'Part {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Matching parts';
$string['similarityscore'] = 'Similarity: {$a}%';
$string['similaritysecond'] = 'Second project';
$string['similarityshort'] = 'Projects with too little code of their own to compare: {$a}.';
$string['similaritywhere'] = '{$a->file}, lines {$a->from}-{$a->to}';
$string['starter'] = 'Starting files';
$string['starter_help'] = 'The files every new project starts with, for example a program with the parts the student must finish. A student who changes nothing has not submitted anything. Leave it empty for an empty main program.';
$string['starterchanges'] = 'Changes in the starting files';
$string['starterchangesnote'] = 'Compared with the starting files as they are in the settings of the assignment now: - is a line the student removed, + is a line the student added.';
$string['starterstatechanged'] = 'changed';
$string['starterstatedeleted'] = 'deleted';
$string['starterstatenew'] = 'new';
$string['starterstatesame'] = 'not changed';
$string['stepmain'] = 'Step and breakpoints stop only in the main program; the other files run without a stop.';
$string['summary'] = '{$a->files} file(s), {$a->size}, {$a->lang}';
$string['testendmemory'] = 'the memory ran out';
$string['testendoutput'] = 'the program printed too much';
$string['testendstop'] = 'the program stopped before the test ended';
$string['testendtime'] = 'the time ran out';
$string['testerrorn'] = 'Test {$a}: the program did not finish (error, time or memory)';
$string['testfailedn'] = 'Test {$a}: wrong output';
$string['testfile'] = 'Test file';
$string['testfile_help'] = 'Unit tests that call the functions and classes of the project. The server runs them with the files of the student; every test counts the same as a test above. Up to 20 tests, for Python, JavaScript, Java, C#, C and C++.

* Python: functions whose name begins with test_, for example <code>def test_add(): assert_eq(add(2, 3), 5)</code>, after <code>from main import add</code>. A plain assert works too.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, after <code>const {add} = require("./main.js");</code>. The student must export the functions with module.exports.
* Java: only methods and imports, without a class, for example <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: only methods and using lines, without a class, for example <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C and C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, after an #include of a header of the student or a declaration.

Other checks: assert_true, assert_false, assert_ne and assert_near (assertTrue, AssertTrue, ASSERT_TRUE in the other languages). First comes the value of the program, then the expected one.

With a test file a project has at most 14 files (5 with an older CodeLab runner). Tell the students the exact names of files, classes and functions. The test file is never sent to the browser of a student, but the code of the student runs together with the tests, so the grade from tests is no proof against deliberate cheating: look at the code too.';
$string['testfileproblem'] = 'The tests of the teacher could not start with your project. Check that it has no errors and that the names of files, classes, functions and parameters are those of the assignment.';
$string['testnotrun'] = 'not run, because tests before it stopped the program';
$string['testpassedn'] = 'Test {$a}: passed';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Tests the server runs on the project of a student. Write the input of the program, a line with three equal signs ===, and the expected output. Put a line with three hyphens --- between tests, up to 10 tests. A test may begin with a line args: and the command line arguments separated by spaces (double quotes keep spaces inside one argument), for example args: 3 "hello world"; at most 16 arguments. The input and the expected output stay on the server. Spaces at the ends of lines and empty lines at the end do not count.';
$string['testsbusy'] = 'The server cannot run the tests now. Try again in a minute.';
$string['testsdone'] = 'The tests ran on your files. Save and submit the project.';
$string['testsnofolders'] = 'The server cannot run the tests, because it does not take files in folders.';
$string['testsnone'] = 'This assignment has no tests.';
$string['testsof'] = 'Tests: {$a->passed} of {$a->total} passed';
$string['testsshown'] = 'Passed {$a->passed} of {$a->total} tests.';
$string['testunitfailedn'] = 'Test {$a}: failed';
$string['zipconfirm'] = 'The files of the archive replace all the files in the editor. Continue?';
$string['zipdownload'] = 'Download ZIP';
$string['zipfolders'] = 'Files are not placed in folders, so the folders of the archive were left out: check the imports and the names of packages.';
$string['ziploaded'] = 'Loaded from the archive: {$a}. Save the changes to keep the files.';
$string['zipmainmoved'] = 'The main program was in a folder ({$a}) and is now outside it: check its imports.';
$string['zipproject'] = 'Project as a ZIP archive';
$string['zipreplace'] = 'Replace files';
$string['zipskipped'] = 'Not loaded (project files of an IDE, names that are not allowed, binary files or files over 64 KB): {$a}.';
$string['zipupload'] = 'Upload ZIP';
