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
 * Tests of the rules for the files of a project.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assignsubmission_codelab\local\project
 */
final class project_test extends \basic_testcase {
    /**
     * File names: the same rule as the run service.
     *
     * @param string $name
     * @param bool $expected
     * @dataProvider names
     */
    public function test_valid_name(string $name, bool $expected): void {
        $this->assertSame($expected, project::valid_name($name));
    }

    /**
     * Names and whether they are allowed.
     *
     * @return array
     */
    public static function names(): array {
        return [
            'main.py' => ['main.py', true],
            'no extension' => ['Makefile', true],
            'underscore' => ['my_util.h', true],
            'hyphen' => ['my-util.h', false],
            'folder' => ['src/main.c', false],
            'parent' => ['../main.c', false],
            'two dots' => ['a.b.c', false],
            'empty' => ['', false],
            'space' => ['my file.c', false],
            'too long' => [str_repeat('a', 41), false],
            'longest' => [str_repeat('a', 40), true],
        ];
    }

    /**
     * An empty form is an empty project, a good list is read as it is.
     */
    public function test_parse_good(): void {
        $this->assertSame(['files' => [], 'error' => ''], project::parse(''));
        $result = project::parse(json_encode([
            ['name' => 'main.c', 'text' => "int main(){}\r\n"],
            ['name' => 'util.h', 'text' => ''],
        ]));
        $this->assertSame('', $result['error']);
        $this->assertSame([['name' => 'main.c', 'text' => "int main(){}\n"], ['name' => 'util.h', 'text' => '']], $result['files']);
    }

    /**
     * Bad lists give the identifier of the message, and no files.
     *
     * @param string $json
     * @param string $error
     * @param int $maxfiles
     * @dataProvider bad
     */
    public function test_parse_bad(string $json, string $error, int $maxfiles = 3): void {
        $result = project::parse($json, $maxfiles);
        $this->assertSame($error, $result['error']);
        $this->assertSame([], $result['files']);
    }

    /**
     * Wrong projects and the message of each.
     *
     * @return array
     */
    public static function bad(): array {
        $one = fn($name, $text = 'x') => ['name' => $name, 'text' => $text];
        return [
            'not json' => ['{nope', 'errorinvalid'],
            'object' => ['{"name":"a","text":"b"}', 'errorinvalid'],
            'item without text' => [json_encode([['name' => 'a.py']]), 'errorinvalid'],
            'number as text' => [json_encode([['name' => 'a.py', 'text' => 5]]), 'errorinvalid'],
            'too many' => [json_encode([$one('a'), $one('b'), $one('c'), $one('d')]), 'errortoomany'],
            'folder' => [json_encode([$one('src/a.py')]), 'errorfolders'],
            'twice' => [json_encode([$one('a.py'), $one('A.PY')]), 'errorname'],
            'too large' => [json_encode([$one('a.py', str_repeat('x', 65537))]), 'errortoolarge'],
            'too large together' => [json_encode(array_map(fn($i) => $one("f$i.py", str_repeat('x', 65536)), range(1, 7))),
                'errortotal', 15],
            'nul byte' => [json_encode([$one('a.bin', "ab\0cd")]), 'errorbinary'],
        ];
    }

    /**
     * The tests of the teacher: blocks with an input, ===, the expected output, and --- between them.
     */
    public function test_parse_tests(): void {
        $this->assertSame(['tests' => [], 'error' => ''], project::parse_tests(" \n"));
        $result = project::parse_tests("2\n3\n===\n5\n---\n===\nhello\n");
        $this->assertSame('', $result['error']);
        $expected = [
            ['stdin' => "2\n3\n", 'expected' => '5', 'args' => []],
            ['stdin' => '', 'expected' => 'hello', 'args' => []],
        ];
        $this->assertSame($expected, $result['tests']);
        $this->assertSame('errortests', project::parse_tests("no separator")['error']);
        $this->assertSame('errortests', project::parse_tests("a\n===\nb\n===\nc")['error']);
        $this->assertSame('errortests', project::parse_tests("a\n===\n" . str_repeat('x', 5000))['error']);
        $many = implode("\n---\n", array_fill(0, 11, "1\n===\n1"));
        $this->assertSame('errortoomanytests', project::parse_tests($many)['error']);
    }

    /**
     * A test may begin with a line of command line arguments.
     */
    public function test_parse_tests_with_args(): void {
        $parsed = project::parse_tests("args: 3 \"hello world\" x\n5\n===\nok\n---\n===\nnone");
        $this->assertSame('', $parsed['error']);
        $this->assertSame(['3', 'hello world', 'x'], $parsed['tests'][0]['args']);
        $this->assertSame("5\n", $parsed['tests'][0]['stdin']);
        $this->assertSame('ok', $parsed['tests'][0]['expected']);
        $this->assertSame([], $parsed['tests'][1]['args']);

        // Only the very first line of a block is a line of arguments.
        $later = project::parse_tests("5\nargs: 1\n===\nok");
        $this->assertSame([], $later['tests'][0]['args']);
        $this->assertSame("5\nargs: 1\n", $later['tests'][0]['stdin']);
    }

    /**
     * Arguments: quotes, limits and an open quote.
     */
    public function test_parse_args(): void {
        $this->assertSame([], project::parse_args('   '));
        $this->assertSame(['a', 'b c', 'd'], project::parse_args('a "b c" d'));
        $this->assertSame([''], project::parse_args('""'));
        $this->assertNull(project::parse_args('a "b'));
        $this->assertNull(project::parse_args(str_repeat('x ', 17)));
        $this->assertNull(project::parse_args(str_repeat('x', 257)));
        $this->assertCount(16, project::parse_args(str_repeat('x ', 16)));
        $this->assertSame('errortests', project::parse_tests("args: \"x\n===\nok")['error']);
    }

    /**
     * Output is compared without spaces at the ends of lines and empty lines at the end.
     */
    public function test_same_output(): void {
        $this->assertTrue(project::same_output("8\n", "8"));
        $this->assertTrue(project::same_output("a  \nb", "a\r\nb\n\n"));
        $this->assertFalse(project::same_output("8", "9"));
        $this->assertFalse(project::same_output("a b", "a  b"));
        $this->assertFalse(project::same_output("a\nb", "a\n\nb"));
    }

    /**
     * The grade is the share of passed tests of the highest grade, kept between 0 and the highest grade.
     */
    public function test_grade_from_tests(): void {
        $this->assertSame(0.0, project::grade_from_tests(0, 3, 100.0));
        $this->assertSame(66.67, project::grade_from_tests(2, 3, 100.0));
        $this->assertSame(10.0, project::grade_from_tests(5, 5, 10.0));
        $this->assertSame(10.0, project::grade_from_tests(9, 5, 10.0));
        $this->assertSame(0.0, project::grade_from_tests(1, 0, 10.0));
        $this->assertSame(0.0, project::grade_from_tests(1, 2, 0.0));
    }

    /**
     * The fingerprint changes with a name, a text or the order of the files.
     */
    public function test_hash(): void {
        $a = [['name' => 'a.py', 'text' => "x\r\n"], ['name' => 'b.py', 'text' => 'y']];
        $same = [['name' => 'a.py', 'text' => "x\n"], ['name' => 'b.py', 'text' => 'y']];
        $this->assertSame(project::hash($a), project::hash($same));
        $this->assertNotSame(project::hash($a), project::hash(array_reverse($a)));
        $other = [['name' => 'a.py', 'text' => 'x'], ['name' => 'b.py', 'text' => 'y']];
        $this->assertNotSame(project::hash($a), project::hash($other));
    }

    /**
     * Blank projects.
     */
    public function test_is_blank(): void {
        $this->assertTrue(project::is_blank([]));
        $this->assertTrue(project::is_blank([['name' => 'a.py', 'text' => " \n"]]));
        $this->assertFalse(project::is_blank([['name' => 'a.py', 'text' => ''], ['name' => 'b.py', 'text' => 'x = 1']]));
    }

    /**
     * Folders: only when the assignment allows them, never for the main program, and by the rules of the run service.
     */
    public function test_folders(): void {
        $parse = function (array $names, bool $folders = true): string {
            $files = array_map(fn($name) => ['name' => $name, 'text' => 'x'], $names);
            $parsed = project::parse(json_encode($files), project::MAX_FILES, $folders);
            $this->assertSame($parsed['error'] === '' ? $names : [], array_column($parsed['files'], 'name'));
            return $parsed['error'];
        };
        $this->assertSame('', $parse(['Main.java', 'models/Shape.java', 'models/shapes/Shape.java', 'a/b/c/D.java']));
        $this->assertSame('errorfolders', $parse(['Main.java', 'models/Shape.java'], false));
        $this->assertSame('errormainfolder', $parse(['app/Main.java', 'models/Shape.java']));
        $this->assertSame('errorname', $parse(['Main.java', 'models/Shape.java', 'Models/shape.java']));
        $this->assertSame('errorpath', $parse(['Main.java', 'models', 'models/Shape.java']));
        $bad = [
            '/A.java', '../A.java', 'a//A.java', 'a/', 'a.b/A.java', 'a/../A.java', 'a/b/c/d/A.java', 'prog/A.java',
            "a/A.java\n", 'a\\A.java/x', str_repeat('a', 41) . '/A.java',
        ];
        foreach ($bad as $name) {
            $this->assertSame('errorpath', $parse(['Main.java', $name]), $name);
        }
    }
}
