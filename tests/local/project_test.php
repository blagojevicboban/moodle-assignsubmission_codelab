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
 */
#[\PHPUnit\Framework\Attributes\CoversClass(project::class)]
final class project_test extends \basic_testcase {
    /**
     * File names: the same rule as the run service.
     *
     * @param string $name
     * @param bool $expected
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('names')]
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
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('bad')]
    public function test_parse_bad(string $json, string $error): void {
        $result = project::parse($json, 3);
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
            'folder' => [json_encode([$one('src/a.py')]), 'errorname'],
            'twice' => [json_encode([$one('a.py'), $one('A.PY')]), 'errorname'],
            'too large' => [json_encode([$one('a.py', str_repeat('x', 65537))]), 'errortoolarge'],
            'nul byte' => [json_encode([$one('a.bin', "ab\0cd")]), 'errorbinary'],
        ];
    }

    /**
     * Blank projects.
     */
    public function test_is_blank(): void {
        $this->assertTrue(project::is_blank([]));
        $this->assertTrue(project::is_blank([['name' => 'a.py', 'text' => " \n"]]));
        $this->assertFalse(project::is_blank([['name' => 'a.py', 'text' => ''], ['name' => 'b.py', 'text' => 'x = 1']]));
    }
}
