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
 * Tests of the comparison of projects by the structure of their code.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assignsubmission_codelab\local\similarity
 */
final class similarity_test extends \basic_testcase {
    /** @var string A function with a docstring. */
    const MEAN = "def mean(xs):\n    \"\"\"Average of a list.\"\"\"\n    total = 0\n    for x in xs:\n        total += x\n"
        . "    return total / len(xs)\n";

    /** @var string Another function. */
    const BIGGEST = "def biggest(xs):\n    best = xs[0]\n    for x in xs:\n        if x > best:\n            best = x\n"
        . "    return best\n";

    /**
     * The pairs of projects in one language.
     *
     * @param array $projects name => (file name => text)
     * @param string $lang
     * @param float $threshold
     * @param array $starter file name => text
     * @return array
     */
    private function pairs(array $projects, string $lang, float $threshold = 0.75, array $starter = []): array {
        $list = fn(array $files) => array_map(
            fn($name) => ['name' => $name, 'text' => $files[$name]],
            array_keys($files)
        );
        $exclude = similarity::starter_hashes($list($starter), $lang);
        return similarity::find_pairs(
            array_map(fn($files) => similarity::prints($list($files), $lang, $exclude), $projects),
            $threshold
        );
    }

    /**
     * Other names, spaces, comments, order and files of the functions do not hide a copy; another solution is not one.
     */
    public function test_copy_in_other_files(): void {
        $copy = str_replace(['xs', 'total', 'best'], ['nums', 's', 'm'], self::BIGGEST);
        $pairs = $this->pairs([
            'A' => ['main.py' => self::MEAN . "\n" . self::BIGGEST . "\nprint(mean([1, 2, 3]), biggest([4, 5]))\n"],
            'B' => [
                'main.py' => "from tools import *\n\n# mine\nprint(mean([1, 2, 3]), biggest([4, 5]))\n",
                'tools.py' => "# tools\n" . $copy . "\n" . str_replace('total', 'acc', self::MEAN),
            ],
            'C' => ['main.py' => "def mean(xs):\n    if not xs:\n        return 0\n    return sum(xs) / len(xs)\n\n"
                . "def biggest(xs):\n    return sorted(xs)[-1] if xs else None\n\nprint(mean([1, 2, 3]), biggest([4, 5]))\n"],
        ], 'python');
        $this->assertCount(1, $pairs, json_encode($pairs));
        $this->assertSame(['A', 'B'], [$pairs[0]['a'], $pairs[0]['b']]);
        $places = array_map(fn($p) => array_values($p['a']) + [3 => $p['b']['file'], 4 => $p['b']['from']], $pairs[0]['parts']);
        $this->assertContains(['main.py', 1, 6, 'tools.py', 9], $places, json_encode($places));
        $this->assertContains(['main.py', 8, 13, 'tools.py', 2], $places, json_encode($places));
    }

    /**
     * The same data files, the starting files and short changes of them do not make projects similar.
     */
    public function test_what_does_not_count(): void {
        $starter = "#include <stdio.h>\nint main(void) {\n    int n;\n    scanf(\"%d\", &n);\n    return 0;\n}\n";
        $data = str_repeat("1, 2, 3, 4, 5\n", 40);
        $helper = "\nint helper(int x) { return x * 2 + 1 - x / 3; }\n";
        $show = "\nvoid show(int k) { while (k > 0) { printf(\"%d\", k); k--; } }\n";
        $this->assertSame([], $this->pairs([
            'A' => ['main.c' => $starter . $helper, 'data.csv' => $data],
            'B' => ['main.c' => $starter . $show, 'data.csv' => $data],
        ], 'c', 0.5, ['main.c' => $starter]));

        // Two students who only finished one line of the starting files the same way.
        $given = self::MEAN . "\ndef add(a, b):\n    pass\n";
        $done = str_replace('pass', 'return a + b', $given);
        $this->assertSame([], $this->pairs([['main.py' => $done], ['main.py' => $done]], 'python', 0.5, ['main.py' => $given]));
        // Without the starting files the same two are equal.
        $this->assertSame(100, $this->pairs([['main.py' => $done], ['main.py' => $done]], 'python', 0.5)[0]['percent']);
        $this->assertSame([], $this->pairs([['main.py' => 'print(1)'], ['main.py' => 'print(1)']], 'python', 0.5));
    }

    /**
     * The most similar pair comes first and a lower threshold gives more pairs.
     */
    public function test_order_and_threshold(): void {
        $projects = [
            'A' => ['main.py' => self::MEAN . self::BIGGEST],
            'B' => ['main.py' => self::MEAN . "\ndef last(xs):\n    while len(xs) > 1:\n        xs = xs[1:]\n    return xs[0]\n"],
            'C' => ['main.py' => self::BIGGEST . self::MEAN],
        ];
        $this->assertCount(1, $this->pairs($projects, 'python', 0.9));
        $all = $this->pairs($projects, 'python', 0.2);
        $this->assertCount(3, $all);
        $this->assertSame(['A', 'C'], [$all[0]['a'], $all[0]['b']]);
        $this->assertSame(100, $all[0]['percent']);
        $this->assertLessThan(90, $all[1]['percent']);
    }

    /**
     * Comments and strings are those of the language, and the lines stay after a string of more lines.
     */
    public function test_tokens(): void {
        $python = "def f():\n    \"\"\"Doc # not a comment\n    more\"\"\"\n    return '#x'  # comment\n";
        $this->assertSame(['def', 'ID', '(', ')', ':', 'STR', 'return', 'STR'], similarity::tokenize($python, 'python'));
        $this->assertSame(
            ['select', 'ID', 'from', 'ID', ';'],
            similarity::tokenize("SELECT a -- the column\nFROM t; # the table\n/* note */", 'mysql')
        );
        $this->assertSame(4, similarity::tokens("x = '''a\nb\nc'''\ny = 1", 'python')[3][1]);
    }
}
