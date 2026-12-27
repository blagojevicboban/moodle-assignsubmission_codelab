# CodeLab project submission (assignsubmission_codelab)

**Website:** [CodeLab on CodeLab Edu](https://codelabedu.com/) · [playground](https://play.codelabedu.com) · [free question packs](https://codelabedu.com/packs)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-assignsubmission_codelab/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-assignsubmission_codelab/actions/workflows/ci.yml)

A submission type for the Moodle **Assignment** activity: the student submits a **project of up to 15 files** in one
programming language, written in the CodeLab code editor (Monaco), and the teacher reads, runs and grades it.

> Status: **alpha (0.11.0)**. The editor with file tabs, the starting files, Run, the server-side tests, the grade from
> the tests, the results of every test for the teacher and the comments of the teacher on lines are done.

Requires Moodle 4.5 to 5.3 and the plugin `tiny_codelab` (the editor and the run service). Programs run on the CodeLab
runner or Jobe, never on the Moodle server.

## Files of a project

- At most 15 files; the first file is the main program. The teacher chooses the number (6 unless changed).
  More than 6 need the CodeLab runner 0.44.0 or Jobe.
- **Folders**, when the teacher allows them: the student writes the folder in the name of the file, `models/Shape.java`. Up
  to three folders deep, folder names without a dot, the whole path up to 100 characters. The main program is never in a
  folder. This needs the CodeLab runner 0.46.0 (not Jobe) and works in Python, C, C++, C#, Java, JavaScript and TypeScript;
  without such a server the settings do not offer it.
- File names: letters, digits and `_`, with at most one extension, up to 40 characters (the rule of the run service).
- Each file is text, up to 64 KB, and all files together up to 384 KB.
- Files are stored as Moodle files, so **Download all submissions**, backup and restore and the privacy export work as
  for any assignment. In *Download all submissions* `models/Shape.java` is named `models-Shape.java`.

## Step

*Step* goes through the program line by line, with the call stack, the variables and the memory view; the teacher has it in
the view of the submission. A click left of a line number sets a breakpoint, and *Run* then stops there (press *Run* again to
go on). Python runs in the browser (Pyodide); C, C++, C#, Java and JavaScript need the interactive server of the CodeLab
runner, and there the program stops in every file of the project. In Python it stops only in the main program. With Jobe
alone, only Python has *Step*. *Step* never changes the grade.

## Test file

Besides tests with an input and an expected output, the teacher can write a **test file**: up to 20 unit tests that call
the functions and classes of the project. It works for Python, JavaScript, Java, C#, C and C++ and needs no test library.

```python
from shapes import Square

def test_square_area():
    assert_eq(Square(3).area(), 9)
```

- Python: functions `test_...`; JavaScript: `test('name', () => { ... })`; Java and C#: only the methods `void testName()`
  or `void TestName()`, without a class; C and C++: `TEST(name) { ... }`.
- Checks: `assert_eq`, `assert_ne`, `assert_true`, `assert_false`, `assert_near` (`assertEq`, `AssertEq`, `ASSERT_EQ` in the
  other languages). First the value of the program, then the expected one.
- With a test file a project has at most 14 files, since the test file is one of the 15 files of a run.
- The student sees how many tests passed, never their names or text. The teacher sees both.
- The code of the student runs in the same process as the tests, as with any unit tests. A student who tries can fake a
  result, so read the code before you trust the grade.

## ZIP archives

**Upload ZIP** loads a project made in an IDE into the editor, in place of the files there; the student then saves the
submission as usual. The archive is read in the browser (Chrome or Edge 103, Firefox 113, Safari 16.4 or newer).

- When the assignment allows folders, they are kept. The folder of the main program (for example `App/src/`) becomes the
  root of the project; a main program that has code of the project beside its folder is moved to the root, and the page
  says so.
- Else the files of all folders go together without them, so two files may not have the same name.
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

## Similar projects

The teacher finds the link **Similar projects** on the page of the assignment. The report lists the pairs of projects whose
code has a similar structure, the most similar first, and opens a pair side by side with the matching functions marked.

- Spaces, comments, the names of variables and functions, the order of the functions, the file a function is in and the
  starting files of the assignment do not count. Data files (`txt`, `csv`, `json` and the like) are not compared.
- Projects with only a line or two of their own code are left out: short solutions of one task are always alike.
- Everything runs inside Moodle, nothing is sent out. Teachers see only the groups and the students they may grade, and
  with blind marking no names.
- Similar code is not a proof of copying. Look at both projects and talk to the students.

In the view of a submission, **Changes in the starting files** shows line by line what the student added and removed.

## Install

Copy the folder to `mod/assign/submission/codelab` and run the Moodle upgrade; install `tiny_codelab` first.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later.
