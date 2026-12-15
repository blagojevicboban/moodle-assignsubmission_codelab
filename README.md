# CodeLab project submission (assignsubmission_codelab)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-assignsubmission_codelab/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-assignsubmission_codelab/actions/workflows/ci.yml)

A submission type for the Moodle **Assignment** activity: the student submits a **project of up to six files** in one
programming language, written in the CodeLab code editor (Monaco), and the teacher reads, runs and grades it.

> Status: **alpha (0.4.0)**. The editor with file tabs, the starting files, Run, the server-side tests, the grade from
> the tests and the results of every test for the teacher are done. Next: comments on lines (0.5.0).

Requires Moodle 4.5 to 5.3 and the plugin `tiny_codelab` (the editor and the run service). Programs run on the CodeLab
runner or Jobe, never on the Moodle server.

## Files of a project

- At most 6 files, in one flat folder; the first file is the main program.
- File names: letters, digits and `_`, with at most one extension, up to 40 characters (the rule of the run service).
- Each file is text, up to 64 KB.
- Files are stored as Moodle files, so **Download all submissions**, backup and restore and the privacy export work as
  for any assignment.

## Install

Copy the folder to `mod/assign/submission/codelab` and run the Moodle upgrade; install `tiny_codelab` first.

## License

GNU GPL v3 or later.
