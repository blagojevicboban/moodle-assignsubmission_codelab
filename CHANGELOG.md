# Changelog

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
