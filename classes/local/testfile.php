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
 * The test file of a teacher: unit tests that call the functions and classes of a project. The test file with a harness
 * (folder harness) is the main program of the run and the files of the student go along as extra files. The harness
 * writes one line per test, marked with a secret word that it reads from its input, and the result is taken from these
 * lines only: a program can end early with the status ok, so the status of the run says nothing about the tests.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class testfile {
    /** Languages with a harness. */
    const LANGUAGES = ['python', 'javascript', 'java', 'csharp', 'c', 'cpp'];

    /** The most tests of a test file. */
    const MAX_TESTS = 20;

    /** The most bytes of a test file. */
    const MAX_BYTES = 49152;

    /** The most files of a project with a test file: a run has six files, and one is the test file. */
    const MAX_PROJECT_FILES = 14;

    /** The most runs of one check: after a crash or an endless loop the tests go on from the next one. */
    const MAX_RUNS = 3;

    /** How the tests of a language are found; the name is in the group "name". */
    const PATTERNS = [
        'python' => '/^def[ \t]+(?<name>test\w*)[ \t]*\(/m',
        'javascript' => '/^[ \t]*test[ \t]*\(\s*([\'"\x60])(?<name>(?:(?!\1)[^\\\\\n])+)\1/m',
        'java' => '/\bvoid\s+(?<name>test\w*)\s*\(\s*\)/',
        'csharp' => '/\bvoid\s+(?<name>Test\w*)\s*\(\s*\)/',
        'c' => '/^[ \t]*TEST[ \t]*\(\s*(?<name>[A-Za-z_]\w*)\s*\)/m',
        'cpp' => '/^[ \t]*TEST[ \t]*\(\s*(?<name>[A-Za-z_]\w*)\s*\)/m',
    ];

    /** Comments and literals of Java and C#, where braces and names do not count. */
    const LITERALS = '~//[^\n]*|/\*.*?\*/|"{3}.*?"{3}|@"(?:[^"]|"")*"|"(?:\\\\.|[^"\\\\\n])*"|\'(?:\\\\.|[^\'\\\\\n])*\'~s';

    /** A line with an import of Java, or a using directive of C#. */
    const IMPORTS = [
        'java' => '/^[ \t]*import\s+(?:static\s+)?[\w.]+(?:\.\*)?\s*;[ \t]*$/m',
        'csharp' => '/^[ \t]*using\s+(?:static\s+)?[\w.]+(?:\s*=\s*[\w.<>\[\], ]+)?\s*;[ \t]*$/m',
    ];

    /**
     * Whether projects of a language can have a test file.
     *
     * @param string $lang
     * @return bool
     */
    public static function supports(string $lang): bool {
        return in_array($lang, self::LANGUAGES, true);
    }

    /**
     * The names of the tests of a test file, in their order. Tests inside a class or a block do not count.
     *
     * @param string $lang
     * @param string $text
     * @return string[]
     */
    public static function names(string $lang, string $text): array {
        if (!self::supports($lang)) {
            return [];
        }
        $text = str_replace("\r\n", "\n", $text);
        $blank = fn(array $m): string => preg_replace('/[^\n]/', ' ', $m[0]);
        if ($lang === 'java' || $lang === 'csharp') {
            $text = (string) preg_replace_callback(self::LITERALS, $blank, $text);
        } else if ($lang !== 'python') {
            $text = (string) preg_replace_callback('~^[ \t]*/\*.*?\*/~sm', $blank, $text);
        }
        preg_match_all(self::PATTERNS[$lang], $text, $found, PREG_OFFSET_CAPTURE);
        $names = [];
        foreach ($found['name'] as [$name, $at]) {
            $before = substr($text, 0, $at);
            if (($lang === 'java' || $lang === 'csharp') && substr_count($before, '{') !== substr_count($before, '}')) {
                continue;
            }
            $names[] = $name;
        }
        return $names;
    }

    /**
     * Why a test file cannot be used.
     *
     * @param string $lang
     * @param string $text
     * @return string string identifier of this plugin, or '' when the test file is good (an empty one is)
     */
    public static function problem(string $lang, string $text): string {
        if (trim($text) === '') {
            return '';
        }
        if (str_contains($text, "\0") || !mb_check_encoding($text, 'UTF-8')) {
            return 'errorbinary';
        }
        $names = self::names($lang, $text);
        if (!$names) {
            return 'errortestfilenone';
        }
        if (count($names) > self::MAX_TESTS) {
            return 'errortestfilemany';
        }
        if (count(array_unique($names)) !== count($names)) {
            return 'errortestfilesame';
        }
        // The program that is sent has the harness too and is limited by the run service.
        if (strlen($text) > self::MAX_BYTES || strlen(self::program($lang, $text)) > project::MAX_FILE_BYTES) {
            return 'errortestfilelarge';
        }
        return '';
    }

    /**
     * The main program of the run: the harness with the test file. The lines of the test file keep their numbers in the
     * messages of the compiler.
     *
     * @param string $lang
     * @param string $text
     * @return string
     */
    public static function program(string $lang, string $text): string {
        $text = str_replace("\r\n", "\n", $text);
        $names = self::names($lang, $text);
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        $imports = '';
        if ($lang === 'python' || $lang === 'javascript') {
            // A string of JSON is also a string of these languages.
            $list = json_encode($names, $flags);
            $text = json_encode($text, $flags);
        } else if ($lang === 'java' || $lang === 'csharp') {
            $list = implode(', ', array_map(fn($name) => '"' . $name . '"', $names));
            preg_match_all(self::IMPORTS[$lang], $text, $found);
            $usual = $lang === 'java' ? ['import java.util.*;']
                : ['using System;', 'using System.Collections.Generic;', 'using System.Linq;'];
            $lines = array_map(fn($line) => preg_replace('/\s+/', ' ', trim($line)), $found[0]);
            $imports = implode(' ', array_unique(array_merge($usual, $lines)));
            $text = preg_replace(self::IMPORTS[$lang], '', $text);
        } else {
            $list = implode(', ', array_map(fn($name) => '_cl_test_' . $name, $names));
        }
        $harness = str_replace("\r\n", "\n", file_get_contents(__DIR__ . '/../../harness/' . $lang . '.txt'));
        return strtr($harness, ['@@TESTS@@' => $text, '@@NAMES@@' => $list, '@@IMPORTS@@' => $imports]);
    }

    /**
     * The files of the student for a run with the test file: a main program of C, C++ or C# loses the name main, since
     * the harness has one, and the main program of Java gets the name of its public class, as when it runs alone.
     *
     * @param string $lang
     * @param array $files list of name and text, the first file is the main program
     * @return array
     */
    public static function project_files(string $lang, array $files): array {
        foreach ($files as $i => $file) {
            $text = $file['text'];
            if (($lang === 'c' || $lang === 'cpp') && preg_match('/\bmain\s*\(/', $text)) {
                $text = "#define main codelab_student_main\n#line 1 \"" . $file['name'] . "\"\n" . $text;
            } else if ($lang === 'csharp') {
                $main = '/(\bstatic\s+(?:(?:public|private|internal|protected|async|unsafe)\s+)*(?:void|int|Task(?:<int>)?)\s+)'
                    . 'Main(?=\s*\()/';
                $text = preg_replace($main, '${1}CodelabStudentMain', $text);
            } else if (
                $lang === 'java' && $i === 0
                    && preg_match('/public\s+(?:final\s+|abstract\s+)*class\s+([A-Za-z_]\w*)/', $text, $found)
            ) {
                $files[$i]['name'] = $found[1] . '.java';
            }
            $files[$i]['text'] = $text;
        }
        return $files;
    }

    /**
     * C# files put after a program, in one text: Jobe compiles one file of C#. The using directives go to the top.
     *
     * @param string $program
     * @param array $files list of name and text
     * @return string
     */
    public static function join_csharp(string $program, array $files): string {
        $usings = [];
        foreach ($files as $file) {
            preg_match_all(self::IMPORTS['csharp'], $file['text'], $found);
            foreach ($found[0] as $line) {
                $line = preg_replace('/\s+/', ' ', trim($line));
                if (!str_contains($program, $line)) {
                    $usings[$line] = $line;
                }
            }
            $program .= "\n#line 1 \"" . $file['name'] . "\"\n" . preg_replace(self::IMPORTS['csharp'], '', $file['text']);
        }
        return ($usings ? implode(' ', $usings) . ' ' : '') . $program . "\n";
    }

    /**
     * The lines of the harness in the output of a run.
     *
     * @param string $stdout
     * @param string $mark the secret word of this run
     * @return array ready (the tests began), end (all were run), load (why the test file could not start, or null) and
     *     results: number of the test => [letter, message]
     */
    public static function read(string $stdout, string $mark): array {
        $read = ['ready' => false, 'end' => false, 'load' => null, 'results' => []];
        $pattern = '/^##' . preg_quote($mark, '/') . ':(?:(ready|end)|load:(.*)|(\d{1,3}):([pfe]):(.*))\r?$/m';
        preg_match_all($pattern, $stdout, $lines, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL);
        foreach ($lines as $line) {
            if ($line[1] !== null) {
                $read[$line[1]] = true;
            } else if ($line[2] !== null) {
                $read['load'] = self::message($line[2]);
            } else {
                $read['results'][(int) $line[3]] = [$line[4], self::message((string) $line[5])];
            }
        }
        return $read;
    }

    /**
     * A message of the harness as clean text: a program can write anything.
     *
     * @param string $text
     * @return string
     */
    private static function message(string $text): string {
        return \core_text::substr(trim(fix_utf8($text)), 0, 300);
    }

    /**
     * Run the test file on a project.
     *
     * @param string $lang
     * @param array $files list of name and text, the first file is the main program
     * @param string $text the test file
     * @param callable $run function(string $program, string $stdin, array $extra): array with status, stdout and cmpinfo
     * @param bool $onefile C# only: the server compiles one file, so the files of the student are put into the program
     * @return array status ('done', 'toomany', or the status of the run that failed), detail (one letter per test: p passed, f
     *     failed, e error), messages (by number of the test) and problem (why no test could start, for the teacher)
     */
    public static function run(string $lang, array $files, string $text, callable $run, bool $onefile = false): array {
        $nothing = ['detail' => '', 'messages' => [], 'problem' => ''];
        if (count($files) > self::MAX_PROJECT_FILES) {
            return ['status' => 'toomany'] + $nothing;
        }
        $count = count(self::names($lang, $text));
        $program = self::program($lang, $text);
        $extra = self::project_files($lang, $files);
        if ($onefile && $lang === 'csharp') {
            $program = self::join_csharp($program, $extra);
            $extra = [];
        }
        $results = [];
        $problem = '';
        $start = 0;
        for ($i = 0; $i < self::MAX_RUNS && $start < $count; $i++) {
            $mark = bin2hex(random_bytes(12));
            $answer = $run($program, $mark . ' ' . $start . "\n", $extra);
            if (!in_array($answer['status'], test_runner::RAN, true)) {
                return ['status' => $answer['status']] + $nothing;
            }
            if ($answer['status'] === 'compile') {
                $problem = \core_text::substr(trim(fix_utf8((string) ($answer['cmpinfo'] ?? ''))), 0, 4000) ?: 'compile';
                break;
            }
            $read = self::read((string) $answer['stdout'], $mark);
            if (!$read['ready']) {
                $problem = $read['load'] ?? get_string(self::why($answer['status']), 'assignsubmission_codelab');
                break;
            }
            while (isset($read['results'][$start]) && $start < $count) {
                $results[$start] = $read['results'][$start];
                $start++;
            }
            if ($start < $count) {
                // The program ended in this test: go on from the next one.
                $results[$start] = ['e', get_string(self::why($answer['status']), 'assignsubmission_codelab')];
                $start++;
            }
        }
        $detail = '';
        $messages = [];
        for ($i = 0; $i < $count; $i++) {
            $detail .= $results[$i][0] ?? 'e';
            if (isset($results[$i])) {
                $messages[$i] = $results[$i][1];
            } else {
                $messages[$i] = $problem === '' ? get_string('testnotrun', 'assignsubmission_codelab') : '';
            }
        }
        return ['status' => 'done', 'detail' => $detail, 'messages' => array_filter($messages, 'strlen'), 'problem' => $problem];
    }

    /**
     * What ended a program in the middle of a test.
     *
     * @param string $status
     * @return string string identifier of this plugin
     */
    private static function why(string $status): string {
        return ['time' => 'testendtime', 'memory' => 'testendmemory', 'toolong' => 'testendoutput'][$status] ?? 'testendstop';
    }
}
