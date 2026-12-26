# CodeLab project submission (assignsubmission_codelab)

**Website:** [CodeLab on CodeLab Edu](https://codelabedu.com/) · [playground](https://play.codelabedu.com) · [free question packs](https://codelabedu.com/packs)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-assignsubmission_codelab/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-assignsubmission_codelab/actions/workflows/ci.yml)

A submission type for the Moodle **Assignment** activity: the student submits a **project of up to six files** in one
programming language, written in the CodeLab code editor (Monaco), and the teacher reads, runs and grades it.

> Status: **alpha (0.6.0)**. The editor with file tabs, the starting files, Run, the server-side tests, the grade from
> the tests, the results of every test for the teacher and the comments of the teacher on lines are done.

Requires Moodle 4.5 to 5.3 and the plugin `tiny_codelab` (the editor and the run service). Programs run on the CodeLab
runner or Jobe, never on the Moodle server.

## Files of a project

- At most 6 files, in one flat folder; the first file is the main program.
- File names: letters, digits and `_`, with at most one extension, up to 40 characters (the rule of the run service).
- Each file is text, up to 64 KB.
- Files are stored as Moodle files, so **Download all submissions**, backup and restore and the privacy export work as
  for any assignment.

## ZIP archives

**Upload ZIP** loads a project made in an IDE into the editor, in place of the files there; the student then saves the
submission as usual. The archive is read in the browser (Chrome or Edge 103, Firefox 113, Safari 16.4 or newer).

- Folders are not kept: the files of all folders go to one flat folder, so two files may not have the same name.
- Hidden files, folders of an IDE or a build (`bin`, `obj`, `out`, `target`, `node_modules`, `__pycache__`), project files
  such as `.csproj`, binary files, files over 64 KB and names that are not allowed are left out.
- An archive with more files than the assignment allows is refused.

**Download ZIP** saves the files as they are in the editor, also for the teacher who reads a submission.

## Comments on lines

The teacher reads the project in the grader (the editor is read-only), chooses a line (click left of the line numbers,
or Alt+M in the code), writes a comment (up to 1000 characters, plain text, up to 50 per submission) and adds it. The
comment shows as a note under the line and in a list under the editor; a click on an item in the list opens the file
and the line, and a comment can be deleted. The student reads the comments in the summary of the submission after a
teacher has graded it (the grade from the tests does not count; with a marking workflow, after the grade is released).
Comments are kept in backup and restore and in the privacy export of the student, and are deleted with the submission.
A comment on a line that is not in the file any more stays in the list, marked as an old line.

## Install

Copy the folder to `mod/assign/submission/codelab` and run the Moodle upgrade; install `tiny_codelab` first.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later.
