# Changelog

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
