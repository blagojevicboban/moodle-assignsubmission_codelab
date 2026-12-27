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
 * Tests of the test file of a teacher (the run service is replaced by a function).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assignsubmission_codelab\local\testfile
 */
final class testfile_test extends \basic_testcase {
    /** @var string A test file with four tests. */
    const FOUR = "def test_a():\n    pass\ndef test_b():\n    pass\ndef test_c():\n    pass\ndef test_d():\n    pass\n";

    /**
     * The names of the tests are found in every language, without comments, literals and nested classes.
     *
     * @dataProvider names_provider
     * @param string $lang
     * @param string $text
     * @param array $expected
     */
    public function test_names(string $lang, string $text, array $expected): void {
        $this->assertSame($expected, testfile::names($lang, $text));
    }

    /**
     * Test files and the names of their tests.
     *
     * @return array
     */
    public static function names_provider(): array {
        return [
            [
                'python',
                "def test_a():\r\n    pass\n# def test_no():\ndef helper():\n    def test_in(): pass\ndef testB(): pass",
                ['test_a', 'testB'],
            ],
            [
                'javascript',
                "test('adds two', () => {});\n// test('no', 1)\n/* \ntest('old', 1)\n*/\n"
                    . "test(\"it's\", async () => {});\ntest(\x60c\x60, 1);",
                ['adds two', "it's", 'c'],
            ],
            [
                'java',
                "import a.b;\n/* void testNo() {} */\nvoid testA() { String s = \"{ void testS() {\"; }\n"
                    . "public void testB() throws X {}\nclass In { void testIn() {} }",
                ['testA', 'testB'],
            ],
            ['csharp', "void TestA() { }\nvoid Helper() { }\nstatic void TestB() { }", ['TestA', 'TestB']],
            ['c', "#include \"a.h\"\nTEST(one) { }\n// TEST(no) { }\n  TEST( two ) { }", ['one', 'two']],
            ['cpp', "TEST(one) { }", ['one']],
            ['mysql', 'test_a', []],
        ];
    }

    /**
     * What makes a test file bad.
     */
    public function test_problem(): void {
        $this->assertSame('', testfile::problem('python', " \n"));
        $this->assertSame('', testfile::problem('python', self::FOUR));
        $this->assertSame('errortestfilenone', testfile::problem('python', 'print(1)'));
        $this->assertSame('errortestfilenone', testfile::problem('java', 'class T { void testA() {} }'));
        $this->assertSame('errortestfilesame', testfile::problem('python', "def test_a(): pass\ndef test_a(): pass"));
        $this->assertSame('errorbinary', testfile::problem('python', "def test_a(): pass\0"));
        $many = implode("\n", array_map(fn($i) => "def test_$i(): pass", range(1, 21)));
        $this->assertSame('errortestfilemany', testfile::problem('python', $many));
        $large = "def test_a(): pass\n#" . str_repeat('a', testfile::MAX_BYTES);
        $this->assertSame('errortestfilelarge', testfile::problem('python', $large));
    }

    /**
     * Every language has a harness that takes the tests, and no placeholder is left.
     */
    public function test_program(): void {
        $texts = [
            'python' => 'def test_a(): pass', 'javascript' => "test('a', () => {});", 'java' => 'void testA() {}',
            'csharp' => 'void TestA() {}', 'c' => 'TEST(a) {}', 'cpp' => 'TEST(a) {}',
        ];
        foreach (testfile::LANGUAGES as $lang) {
            $this->assertSame('', testfile::problem($lang, $texts[$lang]), $lang);
            $this->assertStringNotContainsString('@@', testfile::program($lang, $texts[$lang]), $lang);
        }
        // Imports go to the first line, so the lines of the test file keep their numbers.
        $lines = explode("\n", testfile::program('java', "import java.io.*;\n\nvoid testA() {}"));
        $this->assertStringStartsWith('import java.util.*; import java.io.*; public class CodelabTest', $lines[0]);
        $this->assertSame('void testA() {}', $lines[2]);
    }

    /**
     * The main program of the student gives way to the one of the harness.
     */
    public function test_project_files(): void {
        $files = [['name' => 'main.c', 'text' => 'int main(void) {}'], ['name' => 'a.h', 'text' => 'int a;']];
        $this->assertSame([
            ['name' => 'main.c', 'text' => "#define main codelab_student_main\n#line 1 \"main.c\"\nint main(void) {}"],
            ['name' => 'a.h', 'text' => 'int a;'],
        ], testfile::project_files('c', $files));
        $files = [['name' => 'P.cs', 'text' => 'class P { public static async Task Main(string[] a) {} void Mainly() {} }']];
        $this->assertSame(
            'class P { public static async Task CodelabStudentMain(string[] a) {} void Mainly() {} }',
            testfile::project_files('csharp', $files)[0]['text']
        );
        $files = [
            ['name' => 'main.java', 'text' => 'public final class App { }'],
            ['name' => 'B.java', 'text' => 'public class B {}'],
        ];
        $this->assertSame(['App.java', 'B.java'], array_column(testfile::project_files('java', $files), 'name'));
    }

    /**
     * C# for a server that compiles one file: the using directives of the files go to the top, once.
     */
    public function test_join_csharp(): void {
        $files = [['name' => 'A.cs', 'text' => "using System;\nusing System.Text;\nclass A {}"]];
        $this->assertSame(
            "using System.Text; using System; class T {}\n#line 1 \"A.cs\"\n\n\nclass A {}\n",
            testfile::join_csharp('using System; class T {}', $files)
        );
    }

    /**
     * Run a test file with four tests; every answer is made from the lines of the harness.
     *
     * @param array $answers list of [status, lines without the mark]
     * @param array $starts the numbers of the test each run began with
     * @return array
     */
    private function run_four(array $answers, array &$starts = []): array {
        $run = function (string $program, string $stdin, array $extra) use (&$answers, &$starts): array {
            [$mark, $start] = explode(' ', trim($stdin));
            $starts[] = (int) $start;
            [$status, $lines] = array_shift($answers);
            return ['status' => $status, 'cmpinfo' => 'secret', 'stdout' => implode("\n", array_map(
                fn($line) => str_starts_with($line, '!') ? substr($line, 1) : "##$mark:$line",
                $lines
            ))];
        };
        return testfile::run('python', [['name' => 'main.py', 'text' => 'x']], self::FOUR, $run);
    }

    /**
     * The result comes from the marked lines only, whatever the program prints and however it ends.
     */
    public function test_run(): void {
        $result = $this->run_four([['runtime', ['ready', '0:p:', '!##0:1:p:', '1:f:expected 1, got 2', '2:e:x', '3:p:', 'end']]]);
        $this->assertSame('done', $result['status']);
        $this->assertSame('pfep', $result['detail']);
        $this->assertSame([1 => 'expected 1, got 2', 2 => 'x'], $result['messages']);
        $this->assertSame('', $result['problem']);
    }

    /**
     * After a crash the tests go on from the next one, in at most three runs.
     */
    public function test_run_goes_on(): void {
        $starts = [];
        $result = $this->run_four([['time', ['ready', '0:p:']], ['ok', ['ready', '2:p:', '3:p:', 'end']]], $starts);
        $this->assertSame('pepp', $result['detail']);
        $this->assertSame([0, 2], $starts);

        $starts = [];
        $result = $this->run_four([['time', ['ready']], ['time', ['ready']], ['time', ['ready']]], $starts);
        $this->assertSame('eeee', $result['detail']);
        $this->assertSame([0, 1, 2], $starts);
        $this->assertCount(4, $result['messages']);
    }

    /**
     * A project the tests cannot start with: every test is an error, there is one run and the teacher gets the reason.
     */
    public function test_run_cannot_start(): void {
        $starts = [];
        $result = $this->run_four([['compile', []]], $starts);
        $this->assertSame(['eeee', 'secret', [0]], [$result['detail'], $result['problem'], $starts]);
        $result = $this->run_four([['ok', ['load:no module shapes']]]);
        $this->assertSame(['eeee', 'no module shapes'], [$result['detail'], $result['problem']]);
        $result = $this->run_four([['ok', ['!ready', '!##:0:p:']]]);
        $this->assertSame('eeee', $result['detail']);
        $this->assertNotSame('', $result['problem']);
    }

    /**
     * A busy server and a project with too many files give no result.
     */
    public function test_run_without_result(): void {
        $this->assertSame('busy', $this->run_four([['busy', []]])['status']);
        $files = array_fill(0, 15, ['name' => 'a.py', 'text' => '']);
        $this->assertSame('toomany', testfile::run('python', $files, self::FOUR, fn() => [])['status']);
    }

    /**
     * The tests of the test file come after those with an input and an output.
     */
    public function test_together_with_other_tests(): void {
        $runner = function (string $lang, string $text, string $stdin, array $extra, array $args): array {
            if (!$extra) {
                return ['status' => 'ok', 'stdout' => 'hi'];
            }
            $mark = '##' . explode(' ', $stdin)[0];
            return ['status' => 'ok', 'stdout' => "$mark:ready\n$mark:0:p:\n$mark:1:f:no\n$mark:2:p:\n$mark:3:p:\n$mark:end"];
        };
        $files = [['name' => 'main.py', 'text' => 'x']];
        $tests = [['stdin' => '', 'expected' => 'hi'], ['stdin' => '', 'expected' => 'ho']];
        $result = test_runner::run(1, 'python', $files, $tests, $runner, '', self::FOUR);
        $this->assertSame('pfpfpp', $result['detail']);
        $this->assertSame(4, $result['passed']);
        $this->assertSame([3 => 'no'], $result['messages']);
    }
}
