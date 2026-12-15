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
 * Tests of the runner of the tests (the run service is replaced by a function).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assignsubmission_codelab\local\test_runner
 */
final class test_runner_test extends \basic_testcase {
    /**
     * One letter per test: passed, wrong output, a program that did not finish.
     */
    public function test_detail(): void {
        $tests = [
            ['stdin' => "1\n", 'expected' => '1'],
            ['stdin' => "2\n", 'expected' => '3'],
            ['stdin' => "3\n", 'expected' => '3'],
        ];
        $runner = function (string $lang, string $text, string $stdin, array $extra): array {
            if (trim($stdin) === '3') {
                return ['status' => 'runtime', 'stdout' => ''];
            }
            return ['status' => 'ok', 'stdout' => trim($stdin) . "\n"];
        };
        $result = test_runner::run(1, 'python', [['name' => 'main.py', 'text' => 'x']], $tests, $runner);
        $this->assertSame('done', $result['status']);
        $this->assertSame(1, $result['passed']);
        $this->assertSame('pfe', $result['detail']);
    }

    /**
     * A server that cannot run the program keeps nothing: the status is returned and no test counts.
     */
    public function test_busy(): void {
        $runner = fn(string $lang, string $text, string $stdin, array $extra): array => ['status' => 'busy', 'stdout' => ''];
        $files = [['name' => 'main.py', 'text' => 'x']];
        $result = test_runner::run(1, 'python', $files, [['stdin' => '', 'expected' => 'a']], $runner);
        $this->assertSame('busy', $result['status']);
        $this->assertSame(0, $result['passed']);
        $this->assertSame('', $result['detail']);
    }

    /**
     * The arguments of a test reach the run service.
     */
    public function test_args_are_passed(): void {
        $tests = [['stdin' => '', 'expected' => 'a b', 'args' => ['a', 'b']], ['stdin' => '', 'expected' => '']];
        $seen = [];
        $runner = function (string $lang, string $text, string $stdin, array $extra, array $args) use (&$seen): array {
            $seen[] = $args;
            return ['status' => 'ok', 'stdout' => implode(' ', $args)];
        };
        $result = test_runner::run(1, 'python', [['name' => 'main.py', 'text' => 'x']], $tests, $runner);
        $this->assertSame([['a', 'b'], []], $seen);
        $this->assertSame('pp', $result['detail']);
    }

    /**
     * SQL: the text of a test runs after the query of the student, and there is no input or argument.
     */
    public function test_sql_test_follows_the_query(): void {
        $tests = [
            ['stdin' => '', 'expected' => 'q', 'args' => ['ignored']],
            ['stdin' => 'SELECT 2;', 'expected' => 'q|SELECT 2;', 'args' => []],
        ];
        $seen = [];
        $runner = function (string $lang, string $text, string $stdin, array $extra, array $args) use (&$seen): array {
            $seen[] = [$stdin, $args];
            return ['status' => 'ok', 'stdout' => str_replace("\n", '|', $text)];
        };
        $files = [['name' => 'query.sql', 'text' => "q\n\n"]];
        $result = test_runner::run(1, 'mysql', $files, $tests, $runner, 'CREATE TABLE t (a INT);');
        $this->assertSame('pp', $result['detail']);
        $this->assertSame([['', []], ['', []]], $seen);
    }
}
