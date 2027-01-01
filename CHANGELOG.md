# Changelog

## 0.12.1 (2027-01-01)

- Fixed: the saved work and the settings of the exercise reach JavaScript as data attributes of the element, not as js_call_amd arguments, which Moodle limits to 1024 characters. A developer debugging notice on the submission pages is gone.

## 0.12.0 (2026-12-27)

- The plugin is now in 29 languages, the same as the other CodeLab plugins: Arabic, Bosnian, Brazilian Portuguese,
  Bulgarian, Chinese (simplified), Croatian, Czech, Dutch, French, German, Greek, Hungarian, Italian, Japanese, Korean,
  Macedonian, Polish, Portuguese, Romanian, Russian, Slovak, Slovenian, Spanish, Albanian, Turkish and Ukrainian are new,
  besides English and Serbian (Latin and Cyrillic).
- Native speakers have not read the new translations yet; corrections are welcome in the issues on GitHub.

## 0.11.0 (2026-12-27)

- Folders: with the new setting *Allow folders* the files of a project can be in folders up to three deep, as packages in
  Java or modules in Python (`models/Shape.java`). The main program is never in a folder. Run, the tests, Step with
  breakpoints, the comments on lines and the report of similar projects work with them.
- An uploaded ZIP archive keeps its folders when the assignment allows them, and a downloaded one has them.
- *Download all submissions* names a file in a folder `models-Shape.java`, because the archive of Moodle has no folders
  inside a project.
- Folders need the CodeLab runner 0.46.0. Without it the settings do not offer them, and nothing changes in the
  assignments there are now.
- Needs tiny_codelab 1.61.0.

## 0.10.0 (2026-12-27)

- A project can have up to 15 files instead of 6, 14 with a test file of the teacher. The teacher chooses the number in the
  settings; the assignments there are now keep theirs, and a new one starts with 6. More than 6 need the CodeLab runner
  0.44.0 or Jobe: with an older runner the settings offer up to 6.
- All files of a project together have at most 384 KB, as much as six full files had before.
- On a phone the tabs of the files are one line that scrolls.
- Needs tiny_codelab 1.60.0.

## 0.9.0 (2026-12-27)

- Step: the student, and the teacher in the view of the submission, go through the program line by line with the debugger
  of CodeLab: the call stack, the variables, watched expressions, the trace table and the memory view. Python runs in the
  browser; C, C++, C#, Java and JavaScript on the interactive server of the CodeLab runner. Without them there is no Step.
- The program stops also in the other files of the project, and their tab opens. In Python Step stops only in the main
  program; the page says so.
- Breakpoints: a click left of a line number. Run then stops at them, and goes on after a stop. Each file keeps its own.
  In the view of the teacher that margin stays for the comments on lines.
- While a program runs, files cannot be added, renamed, moved or deleted.
- Fixed: a student could run the program in the view of the submission also when the assignment does not allow it.
- Fixed: in projects with several files the editor marked headers and functions of the other files as errors.
- Strings in English, Serbian Latin and Serbian Cyrillic.

## 0.8.0 (2026-12-27)

- Similar projects: a report for the teacher, linked from the page of the assignment. It compares the projects of all
  students (or teams) by the structure of their code: spaces, comments, names, the order of the functions, the file a
  function is in and the starting files do not count. The teacher chooses the least similarity (50, 60, 75 or 90%).
- Two similar projects open side by side, with the matching functions and classes marked and numbered on both sides.
- The report runs inside Moodle and sends nothing out. It follows the groups, the allocated markers and blind marking.
  Projects with too little code of their own are left out, and the page says how many.
- Changes in the starting files: in the view of a submission the teacher sees, line by line, what the student added and
  removed.
- Fixed: a student saw how many tests passed in the summary and in the view of the submission also when the assignment
  hides the result of the tests.
- Strings in English, Serbian Latin and Serbian Cyrillic, PHPUnit tests.

## 0.7.0 (2026-12-27)

- Test file: the teacher writes unit tests that call the functions and classes of the project, next to or in place of the
  tests with an input and an expected output. For Python, JavaScript, Java, C#, C and C++, up to 20 tests; every test
  counts the same in the grade from tests. The helpers have the names of the unit tests of the CodeLab question type
  (`assert_eq`, `assertEq`, `AssertEq`, `ASSERT_EQ`); no test library is needed on the server.
- The tests run in one go. A crash, an exit or an endless loop costs only its own test: the tests go on from the next one,
  in at most three runs.
- The teacher sees the name of every test and, after "Run tests again", what each one expected and got, or why the test
  file could not start. The student sees only how many passed; the test file is never sent to the browser.
- With a test file a project has at most five files.
- Fixed: a kept result of the tests was still used after the teacher changed the tests.
- Fixed: a program that prints too much fails its test; before, the check said that the server was busy.
- Database upgrade (field `testdetail`), strings in English, Serbian Latin and Serbian Cyrillic, PHPUnit tests.

## 0.6.0 (2026-12-26)

- Upload ZIP: a student who works in an IDE (VS Code, IntelliJ, Visual Studio) loads a project from a ZIP archive into
  the editor. Folders are left out, and so are the folders and hidden files that an IDE or a build makes (`bin`, `obj`,
  `target`, `node_modules`, `.vs`). The main program is found by its name or by its main function. The editor says which
  files were loaded and which were not, and asks before it replaces files with text in them.
- An archive with more files than the assignment allows, with two files of one name, with a password or over 20 MB is
  refused and nothing changes. The archive is read in the browser; only the files of the project are saved.
- Download ZIP: the files as they are in the editor, for the student and for the teacher who reads a submission.
- The starting files of an assignment can be loaded and downloaded in the same way.
- Needs tiny_codelab 1.52.2. Strings in English, Serbian Latin and Serbian Cyrillic, tests of the ZIP reader (Node).

## 0.5.1 (2026-12-15)

- Grade from tests now waits for the submission: a project that is still a draft is not graded when it is saved; the grade
  is given when the student submits it (or at once when the assignment has no draft step). A grade a teacher gave is
  still never changed, and "Run tests again" of the teacher works as before.
- PHPUnit test for the draft (56 tests); the browser test checks that a draft is not graded and that submitting grades.

## 0.5.0 (2026-12-15)

- Comments of the teacher on lines: in the view of a submission the teacher chooses a line (click left of the line
  numbers or Alt+M), writes a comment and adds it. Comments show as notes under their lines and in a list under the
  editor (a click opens the file and the line; a comment can be deleted). Needs the right to grade.
- Rules: plain text up to 1000 characters, up to 50 comments per submission, the file must be one of the project. A
  comment stays when the student saves new files; if its line is gone it stays in the list as an old line.
- The student reads the comments in the summary of the submission once a teacher has graded it (the grade from the tests
  does not count; with a marking workflow, after the grade is released).
- New table `assignsubmission_codelab_comment`, web services `assignsubmission_codelab_add_comment`,
  `assignsubmission_codelab_delete_comment` and `assignsubmission_codelab_list_comments`, database upgrade. Comments are
  in backup and restore, in the privacy export, and are deleted with the submission and the assignment.
- Backup and restore now keep the result of every test (`testdetail`), which 0.4.0 left out.
- Strings in English, Serbian Latin and Serbian Cyrillic, PHPUnit tests (55 tests). Checked in a browser on Moodle 5.3
  (31 checks: the teacher adds and deletes comments, the student sees them only after the grade) and with a backup and
  restore of a course.

## 0.4.0 (2026-12-15)

- Grade from tests: a new setting of the assignment. When it is on, the grade is the share of the tests that the project
  passes times the highest grade, given when the student saves the project. If the student has checked the tests on
  these very files the result is used, otherwise the server runs the tests. A grade a teacher has given is never
  changed. Works with a grade of the type Point and needs tests.
- The tests for the teacher: the view of a submission shows how many tests passed and the result of every test (passed,
  wrong output, the program did not finish), and the button "Run tests again" runs the tests on the saved files of the
  student, keeps the result and gives the grade again when "Grade from tests" is on. Needs the right to grade.
- The result of every test is kept with the submission (one letter per test; the expected outputs stay on the server).
- One class runs the tests for the check of the student, for the grade and for the teacher (`test_runner`).
- New web service `assignsubmission_codelab_rerun_tests`, database upgrade (field `testdetail`), strings in English,
  Serbian Latin and Serbian Cyrillic, PHPUnit tests (42 tests). Checked in a browser on Moodle 5.3: the grade from tests
  and the run again by the teacher.

## 0.3.0 (2026-12-15)

- Run and Check tests in the form of the student: Run shows the output of the first file; Check tests runs the tests of
  the assignment on the server (through the run service of tiny_codelab), so the student cannot change what is checked.
- Tests in the settings of the assignment: up to 10, each with an input, a line `===` and the expected output, with a line
  `---` between tests. The tests and the expected outputs never reach the browser of the student. Spaces at the ends of
  lines and empty lines at the end do not count.
- The result (passed, total, fingerprint of the files, time) is kept with the submission and counts only for the files it
  was made on; the student sees the number only when the teacher allows it, the teacher always sees it.
- New external function for the check, database upgrade for the result fields, strings in English, Serbian Latin and
  Serbian Cyrillic, PHPUnit tests (34 tests).
- Coding style fixes (privacy provider, project class). Checked in a browser on Moodle 5.3 (editor, Run, Check tests,
  saved page, the teacher's view).

## 0.2.0 (2026-12-14)

- The form of the student is the CodeLab editor with tabs for the files: add, rename, delete and make main, at most as
  many files as the assignment allows (up to 6, the limits of the run service). The files go to a hidden field as JSON
  and are saved with the form; the plain field stays when JavaScript does not run.
- Starting files in the settings of the assignment, written in the same editor: a new project starts from them, and a
  student who changes nothing has not submitted anything. The language of the settings decides the language of the
  editor at once.
- The teacher reads a submitted project in the same editor, read only, with the tabs of the files (the plain text of the
  files when JavaScript does not run).
- Fixed: the signature of settings_validation did not match the base class (a fatal error in the settings form).

## 0.1.0 (2026-12-14)

- First skeleton (alpha): the submission plugin of an assignment for a CodeLab project of up to six text files in one
  programming language. Settings: language, most files, students can run, no typing help.
- The files of a project are Moodle files (file area `submission_files`), so "Download all submissions", backup and
  restore, and the privacy export work as for any submission; one record per submission keeps the language, the main
  file and the counts.
- Rules of the files are those of the run service of tiny_codelab and of the CodeLab runner (up to 6 flat files, names of
  letters, digits and underscores with one extension, 64 KB each, text only).
- The form is a plain field with the files as JSON; the editor with file tabs, Run and tests come in the next versions.
- Privacy provider, backup and restore, strings in English, Serbian Latin and Serbian Cyrillic, PHPUnit tests.
