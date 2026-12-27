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
 * Rules for the files of a project: the same limits as the run service of tiny_codelab and the CodeLab runner, so that
 * every saved project can be run (at most 15 files, names of letters, digits and _ with one extension, up to three folders when
 * the assignment allows them, 64 KB each and 384 KB together).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class project {
    /** The most files of a project: the main program and 14 more (the limit of the run service). */
    const MAX_FILES = 15;

    /** The files of an assignment whose teacher chose no other number. */
    const DEFAULT_FILES = 6;

    /** The most bytes of all files of a project. */
    const MAX_TOTAL_BYTES = 393216;

    /** The most bytes of one file (jobe::MAX_SIZE of tiny_codelab). */
    const MAX_FILE_BYTES = 65536;

    /** The longest file name. */
    const MAX_NAME = 40;

    /**
     * Whether a file name is allowed: letters, digits and _, at most one dot, at most 40 characters, no folders.
     *
     * @param string $name
     * @return bool
     */
    public static function valid_name(string $name): bool {
        return strlen($name) <= self::MAX_NAME && preg_match('/^[A-Za-z0-9_]+(\.[A-Za-z0-9_]+)?$/D', $name) === 1;
    }

    /**
     * The folders of a path, the outer one first: models and models/shapes for models/shapes/Circle.java.
     *
     * @param string $path
     * @return string[]
     */
    private static function folders_of(string $path): array {
        $folders = [];
        for ($at = strpos($path, '/'); $at !== false; $at = strpos($path, '/', $at + 1)) {
            $folders[] = substr($path, 0, $at);
        }
        return $folders;
    }

    /**
     * Why the names of the files of a project are not allowed.
     *
     * @param string[] $names the main program first
     * @param bool $folders the assignment allows folders
     * @return string '' or a string identifier of this plugin
     */
    private static function names_problem(array $names, bool $folders): string {
        $keys = array_map('strtolower', $names);
        if (count(array_unique($keys)) !== count($keys)) {
            return 'errorname';
        }
        foreach ($names as $i => $name) {
            if (!str_contains($name, '/')) {
                if (!self::valid_name($name)) {
                    return 'errorname';
                }
                continue;
            }
            if (!$folders) {
                return 'errorfolders';
            }
            // A folder and a file of one name cannot be in the same place.
            $taken = array_intersect(self::folders_of(strtolower($name)), $keys);
            if ($taken || !\tiny_codelab\local\languages::valid_file($name)) {
                return 'errorpath';
            }
            if ($i === 0) {
                return 'errormainfolder';
            }
        }
        return '';
    }

    /**
     * Read the files of a project sent by the form (a JSON list of {name, text}) and check them.
     *
     * @param string $json the list as JSON ('' is an empty project)
     * @param int $maxfiles the most files the assignment allows
     * @param bool $folders files may be in folders (models/Shape.java); the main program never is
     * @return array ['files' => list of ['name', 'text'], 'error' => '' or a string identifier of this plugin]
     */
    public static function parse(string $json, int $maxfiles = self::MAX_FILES, bool $folders = false): array {
        $json = trim($json);
        if ($json === '') {
            return ['files' => [], 'error' => ''];
        }
        $list = json_decode($json, true);
        if (!is_array($list) || !array_is_list($list)) {
            return ['files' => [], 'error' => 'errorinvalid'];
        }
        $maxfiles = max(1, min(self::MAX_FILES, $maxfiles));
        if (count($list) > $maxfiles) {
            return ['files' => [], 'error' => 'errortoomany'];
        }
        $files = [];
        $total = 0;
        foreach ($list as $item) {
            if (
                !is_array($item) || !isset($item['name']) || !is_string($item['name'])
                    || !isset($item['text']) || !is_string($item['text'])
            ) {
                return ['files' => [], 'error' => 'errorinvalid'];
            }
            if (strlen($item['text']) > self::MAX_FILE_BYTES) {
                return ['files' => [], 'error' => 'errortoolarge'];
            }
            $total += strlen($item['text']);
            if ($total > self::MAX_TOTAL_BYTES) {
                return ['files' => [], 'error' => 'errortotal'];
            }
            // Text only: a file with a NUL byte, or one that is not UTF-8, is a binary file.
            if (str_contains($item['text'], "\0") || !mb_check_encoding($item['text'], 'UTF-8')) {
                return ['files' => [], 'error' => 'errorbinary'];
            }
            $files[] = ['name' => $item['name'], 'text' => str_replace("\r\n", "\n", $item['text'])];
        }
        $problem = self::names_problem(array_column($files, 'name'), $folders);
        return ['files' => $problem === '' ? $files : [], 'error' => $problem];
    }

    /** The most tests of an assignment. */
    const MAX_TESTS = 10;

    /** The most bytes of the input or of the expected output of one test. */
    const MAX_TEST_BYTES = 4096;

    /**
     * Read the tests the teacher wrote: blocks separated by a line of three hyphens, in each block the input, a line
     * of three equal signs, and the expected output. A block may begin with a line `args: ...` that gives the command
     * line arguments of the program, separated by spaces (an argument with spaces goes in double quotes).
     *
     * @param string $text
     * @return array ['tests' => list of ['stdin', 'expected', 'args'], 'error' => '' or a string identifier of this plugin]
     */
    public static function parse_tests(string $text): array {
        $text = trim(str_replace("\r\n", "\n", $text));
        if ($text === '') {
            return ['tests' => [], 'error' => ''];
        }
        $tests = [];
        foreach (preg_split('/^---[ \t]*$/m', $text) as $block) {
            $parts = preg_split('/^===[ \t]*$/m', $block);
            if (count($parts) !== 2) {
                return ['tests' => [], 'error' => 'errortests'];
            }
            $stdin = trim($parts[0], "\n");
            $args = [];
            if (preg_match('/^args:[ \t]*(.*)$/m', $stdin, $found, PREG_OFFSET_CAPTURE) && $found[0][1] === 0) {
                $args = self::parse_args($found[1][0]);
                if ($args === null) {
                    return ['tests' => [], 'error' => 'errortests'];
                }
                $stdin = trim(substr($stdin, strlen($found[0][0])), "\n");
            }
            $expected = trim($parts[1], "\n");
            if (strlen($stdin) > self::MAX_TEST_BYTES || strlen($expected) > self::MAX_TEST_BYTES) {
                return ['tests' => [], 'error' => 'errortests'];
            }
            $tests[] = ['stdin' => $stdin === '' ? '' : $stdin . "\n", 'expected' => $expected, 'args' => $args];
        }
        if (count($tests) > self::MAX_TESTS) {
            return ['tests' => [], 'error' => 'errortoomanytests'];
        }
        return ['tests' => $tests, 'error' => ''];
    }

    /** The most command line arguments of a test and the most characters of one (the limits of the run service). */
    const MAX_ARGS = 16;

    /** The most characters of one argument. */
    const MAX_ARG_LENGTH = 256;

    /**
     * Split a line of arguments at spaces; double quotes keep spaces inside one argument.
     *
     * @param string $line
     * @return array|null the arguments, null when there are too many, one is too long or a quote is not closed
     */
    public static function parse_args(string $line): ?array {
        $line = trim($line);
        if ($line === '') {
            return [];
        }
        if (!preg_match_all('/"([^"]*)"|(\S+)/', $line, $matches, PREG_SET_ORDER) || substr_count($line, '"') % 2 !== 0) {
            return null;
        }
        $args = [];
        foreach ($matches as $match) {
            $args[] = isset($match[2]) && $match[2] !== '' ? $match[2] : $match[1];
        }
        foreach ($args as $arg) {
            if (strlen($arg) > self::MAX_ARG_LENGTH) {
                return null;
            }
        }
        return count($args) > self::MAX_ARGS ? null : $args;
    }

    /**
     * Whether the output of a program is the expected one: spaces at the end of lines and empty lines at the end
     * do not count.
     *
     * @param string $expected
     * @param string $actual
     * @return bool
     */
    public static function same_output(string $expected, string $actual): bool {
        $normal = fn(string $text) => rtrim(preg_replace('/[ \t]+(?=\n|$)/', '', str_replace("\r\n", "\n", $text)));
        return $normal($expected) === $normal($actual);
    }

    /**
     * A fingerprint of the files of a project, to know that a result of the tests belongs to the saved files.
     *
     * @param array $files list of ['name', 'text']
     * @return string
     */
    public static function hash(array $files): string {
        return sha1(json_encode(array_map(fn($f) => [$f['name'], str_replace("\r\n", "\n", $f['text'])], $files)));
    }

    /**
     * A fingerprint of the files and of everything that decides the result of the tests.
     *
     * @param string $hash fingerprint of the files (see hash)
     * @param string $lang
     * @param string $tests
     * @param string $setup
     * @param string $testfile
     * @return string
     */
    public static function test_hash(string $hash, string $lang, string $tests, string $setup, string $testfile): string {
        return sha1(json_encode([$hash, $lang, $tests, $setup, $testfile]));
    }

    /**
     * What a student did with the starting files: every file of the two lists with its state, the starting files first.
     *
     * Spaces at the end of a file do not count.
     *
     * @param array $starter list of ['name', 'text']
     * @param array $files list of ['name', 'text']
     * @return array list of ['name', 'state' => same, changed, new or deleted, 'lines' => of a changed or deleted file, see
     *     line_changes]
     */
    public static function changes(array $starter, array $files): array {
        $before = array_column($starter, 'text', 'name');
        $after = array_column($files, 'text', 'name');
        $lines = function (string $text): array {
            $text = rtrim(str_replace("\r\n", "\n", $text));
            return $text === '' ? [] : explode("\n", $text);
        };
        $list = [];
        foreach (array_keys($before + $after) as $name) {
            $name = (string) $name;
            if (!isset($before[$name])) {
                $state = 'new';
            } else if (!isset($after[$name])) {
                $state = 'deleted';
            } else {
                $state = $lines($before[$name]) === $lines($after[$name]) ? 'same' : 'changed';
            }
            $shown = $state === 'changed' || $state === 'deleted';
            $list[] = ['name' => $name, 'state' => $state,
                'lines' => $shown ? self::line_changes($lines($before[$name]), $lines($after[$name] ?? '')) : []];
        }
        return $list;
    }

    /** The most comparisons of lines; larger changes are shown as all old lines and then all new lines. */
    const MAX_COMPARISONS = 1000000;

    /**
     * The changes between two texts, line by line (the longest common subsequence of the lines).
     *
     * @param array $before lines
     * @param array $after lines
     * @return array list of ['sign' => '-', '+' or '', 'before' => number of the line or '', 'after' => the same, 'text']
     */
    public static function line_changes(array $before, array $after): array {
        // The lines both have at the start and at the end need no comparison.
        $start = 0;
        $n = count($before);
        $m = count($after);
        while ($start < $n && $start < $m && $before[$start] === $after[$start]) {
            $start++;
        }
        while ($n > $start && $m > $start && $before[$n - 1] === $after[$m - 1]) {
            $n--;
            $m--;
        }
        // The cell common[i][j] is how many lines the rests of the two texts from the lines i and j have in common.
        $common = [];
        $compare = ($n - $start) * ($m - $start) <= self::MAX_COMPARISONS;
        if ($compare) {
            $common[$n] = array_fill($start, $m - $start + 1, 0);
            for ($i = $n - 1; $i >= $start; $i--) {
                $row = [$m => 0];
                for ($j = $m - 1; $j >= $start; $j--) {
                    $row[$j] = $before[$i] === $after[$j] ? $common[$i + 1][$j + 1] + 1 : max($common[$i + 1][$j], $row[$j + 1]);
                }
                $common[$i] = $row;
            }
        }
        $list = [];
        $i = 0;
        $j = 0;
        while ($i < count($before) || $j < count($after)) {
            $middle = $i >= $start && $j >= $start && ($i < $n || $j < $m);
            if (!$middle || ($compare && $i < $n && $j < $m && $before[$i] === $after[$j])) {
                $list[] = ['sign' => '', 'before' => $i + 1, 'after' => $j + 1, 'text' => $before[$i]];
                $i++;
                $j++;
            } else if ($i < $n && ($j >= $m || !$compare || $common[$i + 1][$j] >= $common[$i][$j + 1])) {
                $list[] = ['sign' => '-', 'before' => $i + 1, 'after' => '', 'text' => $before[$i]];
                $i++;
            } else {
                $list[] = ['sign' => '+', 'before' => '', 'after' => $j + 1, 'text' => $after[$j]];
                $j++;
            }
        }
        return $list;
    }

    /**
     * Whether a project has no code: no file, or only blank files.
     *
     * @param array $files list of ['name', 'text']
     * @return bool
     */
    public static function is_blank(array $files): bool {
        foreach ($files as $file) {
            if (trim($file['text']) !== '') {
                return false;
            }
        }
        return true;
    }

    /**
     * The grade for the tests a project passes: the share of passed tests of the highest grade, rounded to two decimals.
     *
     * @param int $passed
     * @param int $total
     * @param float $maxgrade
     * @return float
     */
    public static function grade_from_tests(int $passed, int $total, float $maxgrade): float {
        if ($total <= 0 || $maxgrade <= 0) {
            return 0.0;
        }
        return round(max(0, min($passed, $total)) / $total * $maxgrade, 2);
    }
}
