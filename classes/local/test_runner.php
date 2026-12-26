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

namespace assignsubmission_codelab\local;

/**
 * Runs the tests of an assignment on the files of a project through the run service of tiny_codelab. The server runs
 * the program itself, so the student cannot change what is checked.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class test_runner {
    /** The statuses of the run service that mean the program ran (and the answer may be wrong). */
    const RAN = ['ok', 'compile', 'runtime', 'time', 'memory', 'illegal', 'toolong'];

    /**
     * Run every test on the files.
     *
     * @param int $contextid context of the assignment (the run service checks the right to run there)
     * @param string $lang language of the project
     * @param array $files list of name and text; the first file is the main program
     * @param array $tests list of stdin and expected, as parse_tests gives it
     * @param callable|null $runner replacement of the run service, for tests: function(lang, text, stdin, extra, args): array
     * @param string $setup SQL only: the statements that make the tables before the query of the student
     * @param string $testfile the test file of the teacher, its tests come after the others (see testfile)
     * @return array status ('done', 'toomany' files for a test file, or the status of the run that failed: busy,
     *     ratelimit...), the passed tests, the detail: one letter per test, p passed, f wrong output, e the program did not
     *     finish (error, time, memory), and for the teacher messages (by number of the test) and problem (why the test file
     *     could not start)
     */
    public static function run(
        int $contextid,
        string $lang,
        array $files,
        array $tests,
        ?callable $runner = null,
        string $setup = '',
        string $testfile = ''
    ): array {
        $runner = $runner ?? fn(string $lang, string $text, string $stdin, array $extra, array $args): array =>
            \tiny_codelab\external\run::execute(
                $contextid,
                $lang,
                $text,
                $stdin,
                $extra,
                '',
                '',
                $lang === 'mysql' ? $setup : '',
                '',
                $args
            );
        $nothing = ['passed' => 0, 'detail' => '', 'messages' => [], 'problem' => ''];
        $passed = 0;
        $detail = '';
        foreach ($tests as $test) {
            $extra = array_slice($files, 1);
            $args = $test['args'] ?? [];
            $text = $files[0]['text'];
            $stdin = $test['stdin'];
            if ($lang === 'mysql') {
                // SQL: the text of the test is more SQL that runs after the query of the student (a check of the
                // tables), there is no input and no arguments.
                $text = rtrim($text) . ($stdin === '' ? '' : "\n" . $stdin);
                $stdin = '';
                $args = [];
            }
            $run = $runner($lang, $text, $stdin, $extra, $args);
            if (!in_array($run['status'], self::RAN, true)) {
                // The server could not run it (busy, a limit of runs, no runner): nothing is kept.
                return ['status' => $run['status']] + $nothing;
            }
            if ($run['status'] !== 'ok') {
                $detail .= 'e';
            } else if (project::same_output($test['expected'], $run['stdout'])) {
                $passed++;
                $detail .= 'p';
            } else {
                $detail .= 'f';
            }
        }
        $messages = [];
        $problem = '';
        if ($testfile !== '') {
            $run = fn(string $program, string $stdin, array $extra): array => $runner($lang, $program, $stdin, $extra, []);
            $onefile = $lang === 'csharp' && !\tiny_codelab\local\backend::on_runner($lang);
            $units = testfile::run($lang, $files, $testfile, $run, $onefile);
            if ($units['status'] !== 'done') {
                return ['status' => $units['status']] + $nothing;
            }
            foreach ($units['messages'] as $i => $message) {
                $messages[count($tests) + $i] = $message;
            }
            $problem = $units['problem'];
            $detail .= $units['detail'];
            $passed += substr_count($units['detail'], 'p');
        }
        return ['status' => 'done', 'passed' => $passed, 'detail' => $detail, 'messages' => $messages, 'problem' => $problem];
    }
}
