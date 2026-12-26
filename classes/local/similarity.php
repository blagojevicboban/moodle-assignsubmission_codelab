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
 * Finds projects with similar code, by their structure (winnowing of token k-grams, as MOSS): spaces, comments, strings,
 * the names of variables and functions, the order of the functions, the file a function is in and the starting files of the
 * assignment do not count. Runs inside Moodle, nothing is sent out. The question type of CodeLab has the same method for
 * programs of one file.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class similarity {
    /** Token k-gram size. */
    const K = 5;

    /** Winnowing window size. */
    const WINDOW = 4;

    /**
     * The fewest k-grams of its own (not of the starting files) of a project that is compared, about 12 tokens: two
     * programs of a line or two, or two short changes of the same starting files, are always alike.
     */
    const MIN_OWN = 8;

    /** Parts (functions, classes) at least this similar (0..1) are shown as matching parts of a pair. */
    const PART_THRESHOLD = 0.5;

    /** The most pairs of a report. */
    const MAX_PAIRS = 50;

    /** Files that hold data or text, not code: they are not compared. */
    const DATA_FILES = ['txt', 'csv', 'tsv', 'json', 'xml', 'md', 'dat', 'log', 'ini', 'in', 'out'];

    /** Language keywords by family, kept as distinct tokens (all other identifiers become ID). */
    const KEYWORDS = [
        'python' => ['and', 'as', 'assert', 'async', 'await', 'break', 'class', 'continue', 'def', 'del', 'elif', 'else',
            'except', 'false', 'finally', 'for', 'from', 'global', 'if', 'import', 'in', 'is', 'lambda', 'none',
            'nonlocal', 'not', 'or', 'pass', 'raise', 'return', 'true', 'try', 'while', 'with', 'yield', 'range', 'len',
            'print', 'input'],
        'c' => ['auto', 'bool', 'break', 'case', 'catch', 'char', 'class', 'const', 'continue', 'default', 'delete', 'do',
            'double', 'else', 'enum', 'extends', 'extern', 'false', 'final', 'finally', 'float', 'for', 'foreach', 'func',
            'function', 'goto', 'if', 'implements', 'import', 'in', 'inline', 'int', 'interface', 'let', 'long', 'namespace',
            'new', 'null', 'nullptr', 'package', 'private', 'protected', 'public', 'register', 'return', 'short', 'signed',
            'sizeof', 'static', 'struct', 'super', 'switch', 'template', 'this', 'throw', 'throws', 'true', 'try', 'typedef',
            'typename', 'union', 'unsigned', 'using', 'var', 'val', 'virtual', 'void', 'volatile', 'while', 'fn', 'mut',
            'match', 'loop', 'boolean', 'byte', 'string', 'const', 'echo', 'printf', 'scanf', 'cout', 'cin'],
        'sql' => ['select', 'from', 'where', 'join', 'inner', 'left', 'right', 'outer', 'on', 'group', 'by', 'order',
            'having', 'insert', 'into', 'values', 'update', 'set', 'delete', 'create', 'table', 'view', 'as', 'and', 'or',
            'not', 'null', 'is', 'in', 'like', 'between', 'distinct', 'count', 'sum', 'avg', 'min', 'max', 'limit',
            'union', 'all', 'exists', 'case', 'when', 'then', 'else', 'end', 'asc', 'desc', 'primary', 'key', 'foreign',
            'references', 'alter', 'add', 'drop', 'index'],
        'pascal' => ['and', 'array', 'begin', 'case', 'const', 'div', 'do', 'downto', 'else', 'end', 'for', 'function',
            'if', 'integer', 'mod', 'not', 'of', 'or', 'procedure', 'program', 'real', 'record', 'repeat', 'string', 'then',
            'to', 'type', 'until', 'var', 'while', 'writeln', 'readln'],
        'other' => ['break', 'case', 'class', 'def', 'do', 'else', 'elif', 'elsif', 'end', 'false', 'for', 'function',
            'if', 'in', 'let', 'local', 'module', 'nil', 'not', 'null', 'or', 'and', 'return', 'then', 'true', 'unless',
            'until', 'when', 'while', 'where', 'fn', 'defmodule', 'lambda', 'define'],
    ];

    /** Languages whose blocks are in braces (their top-level functions are found by the braces). */
    const BRACES = ['c', 'cpp', 'java', 'csharp', 'javascript', 'typescript', 'php', 'go', 'rust', 'kotlin', 'scala',
        'swift', 'dart', 'web'];

    /**
     * The family of a language for its keywords.
     *
     * @param string $lang
     * @return string python, c, sql, pascal or other
     */
    public static function family(string $lang): string {
        if ($lang === 'python') {
            return 'python';
        }
        if ($lang === 'mysql') {
            return 'sql';
        }
        if ($lang === 'pascal') {
            return 'pascal';
        }
        return in_array($lang, self::BRACES, true) ? 'c' : 'other';
    }

    /**
     * The pattern of the strings and comments of a language (strings first, so a comment sign in a string is text).
     *
     * @param string $lang
     * @return array [regex, comment prefixes] a match that starts with a comment prefix is a comment
     */
    protected static function literals(string $lang): array {
        $quoted = '"(?:\\\\.|[^"\\\\\\n])*"|\'(?:\\\\.|[^\'\\\\\\n])*\'';
        $block = '\\/\\*.*?\\*\\/';
        switch ($lang) {
            case 'python':
                // Docstrings and triple-quoted strings, then strings, then comments.
                return ['/"""[\\s\\S]*?"""|\'\'\'[\\s\\S]*?\'\'\'|[rbfuRBFU]{0,2}(?:' . $quoted . ')|#[^\\n]*/', ['#']];
            case 'mysql':
                // Comments with #, and with -- only at the start of a line or after a space (as the mariadb client).
                return ['/' . $quoted . '|\\x60[^\\x60]*\\x60|#[^\\n]*|(?<![^\\s])--[^\\n]*|' . $block . '/s', ['#', '--', '/*']];
            case 'java':
            case 'csharp':
            case 'kotlin':
            case 'scala':
            case 'swift':
                // Text blocks and raw strings, verbatim strings of C#.
                return ['/"""[\\s\\S]*?"""|@"(?:""|[^"])*"|' . $quoted . '|\\/\\/[^\\n]*|' . $block . '/s', ['//', '/*']];
            case 'bash':
            case 'ruby':
            case 'perl':
            case 'r':
            case 'elixir':
            case 'julia':
                return ['/' . $quoted . '|#[^\\n]*/', ['#']];
            case 'lua':
                return ['/' . $quoted . '|--\\[\\[[\\s\\S]*?\\]\\]|--[^\\n]*/', ['--']];
            case 'haskell':
                return ['/' . $quoted . '|\\{-[\\s\\S]*?-\\}|--[^\\n]*/', ['{-', '--']];
            case 'pascal':
                return ['/' . $quoted . '|\\{[^}]*\\}|\\(\\*[\\s\\S]*?\\*\\)|\\/\\/[^\\n]*/', ['{', '(*', '//']];
            case 'octave':
                return ['/' . $quoted . '|[%#][^\\n]*/', ['%', '#']];
            case 'scheme':
                return ['/"(?:\\\\.|[^"\\\\])*"|;[^\\n]*/', [';']];
            default:
                $template = '\\x60(?:\\\\.|[^\\x60\\\\])*\\x60';
                return ['/' . $template . '|' . $quoted . '|\\/\\/[^\\n]*|#(?!include|define|import)[^\\n]*|' . $block . '/s',
                    ['//', '/*', '#']];
        }
    }

    /**
     * Tokens of a program with their lines: comments are left out, strings become STR, numbers NUM, identifiers that
     * are not keywords of the language ID.
     *
     * @param string $code
     * @param string $lang
     * @return array list of [token, line from 1]
     */
    public static function tokens(string $code, string $lang = 'c'): array {
        $text = str_replace(["\r\n", "\r"], "\n", $code);
        [$regex, $comments] = self::literals($lang);
        // Strings and comments are replaced with text of the same lines, so the lines of the tokens stay.
        $text = preg_replace_callback($regex, function ($m) use ($comments) {
            $lines = str_repeat("\n", substr_count($m[0], "\n"));
            foreach ($comments as $prefix) {
                if (strncmp($m[0], $prefix, strlen($prefix)) === 0) {
                    return ' ' . $lines;
                }
            }
            return ' STR ' . $lines;
        }, $text) ?? $text;
        $pattern = '/[A-Za-z_]\w*|\d+(?:\.\d+)?|==|!=|<=|>=|&&|\|\||<<|>>|\+\+|--|->|::|[+\-*\/%<>=!&|^~]=|[^\s]/';
        if (!preg_match_all($pattern, $text, $m, PREG_OFFSET_CAPTURE)) {
            return [];
        }
        $keywords = array_flip(self::KEYWORDS[self::family($lang)]);
        $tokens = [];
        $line = 1;
        $at = 0;
        foreach ($m[0] as [$tok, $offset]) {
            $line += substr_count($text, "\n", $at, $offset - $at);
            $at = $offset;
            if ($tok === 'STR') {
                $tokens[] = ['STR', $line];
            } else if (ctype_digit($tok[0])) {
                $tokens[] = ['NUM', $line];
            } else if (ctype_alpha($tok[0]) || $tok[0] === '_') {
                $lower = strtolower($tok);
                $tokens[] = [isset($keywords[$lower]) ? $lower : 'ID', $line];
            } else {
                $tokens[] = [$tok, $line];
            }
        }
        return $tokens;
    }

    /**
     * Strip comments and tokenize code into a normalized sequence of structural tokens.
     *
     * @param string $code
     * @param string $lang
     * @return string[]
     */
    public static function tokenize(string $code, string $lang = 'c'): array {
        return array_column(self::tokens($code, $lang), 0);
    }

    /**
     * The top-level parts of a program (functions, classes, and the code between them), as lists of tokens: in
     * Python a part starts at def, class or decorator at the start of a line; in languages with braces a part ends
     * where a block at the top level closes.
     *
     * @param array $tokens of tokens()
     * @param string $code
     * @param string $lang
     * @return array list of lists of [token, line]
     */
    public static function segments(array $tokens, string $code, string $lang): array {
        $segments = [];
        $current = [];
        if ($lang === 'python') {
            // A part starts at def, class or a decorator at the start of a line, and where the code at the top level
            // goes on after an indented block (the main program after the last function).
            $starts = [];
            $indented = false;
            foreach (explode("\n", str_replace(["\r\n", "\r"], "\n", $code)) as $i => $text) {
                if (trim($text) === '' || preg_match('/^\s*#/', $text)) {
                    continue;
                }
                $top = !preg_match('/^\s/', $text);
                if ($top && (preg_match('/^(def|class|async\s+def)\b|^@/', $text) || $indented)) {
                    $starts[$i + 1] = true;
                }
                $indented = !$top;
            }
            $previous = 0;
            foreach ($tokens as $token) {
                if ($token[1] !== $previous && isset($starts[$token[1]]) && $current) {
                    $segments[] = $current;
                    $current = [];
                }
                $previous = $token[1];
                $current[] = $token;
            }
        } else if (in_array($lang, self::BRACES, true)) {
            $depth = 0;
            foreach ($tokens as $token) {
                $current[] = $token;
                if ($token[0] === '{') {
                    $depth++;
                } else if ($token[0] === '}' && --$depth <= 0) {
                    $depth = 0;
                    $segments[] = $current;
                    $current = [];
                }
            }
        } else {
            return [$tokens];
        }
        if ($current) {
            $segments[] = $current;
        }
        return $segments;
    }

    /**
     * Compute k-gram hashes of a token sequence.
     *
     * @param string[] $tokens
     * @return int[]
     */
    public static function kgram_hashes(array $tokens): array {
        $n = count($tokens);
        if ($n < self::K) {
            return [];
        }
        $hashes = [];
        for ($i = 0; $i <= $n - self::K; $i++) {
            $gram = implode(' ', array_slice($tokens, $i, self::K));
            $hashes[] = crc32($gram);
        }
        return $hashes;
    }

    /**
     * Apply MOSS winnowing to k-gram hashes to obtain a compact fingerprint set (hash => true).
     *
     * @param int[] $hashes
     * @param array $exclude template hashes (hash => true) to ignore
     * @return array<int, bool>
     */
    public static function winnow(array $hashes, array $exclude = []): array {
        $n = count($hashes);
        if ($n === 0) {
            return [];
        }
        $fp = [];
        if ($n <= self::WINDOW) {
            $min = min($hashes);
            if (!isset($exclude[$min])) {
                $fp[$min] = true;
            }
            return $fp;
        }
        for ($i = 0; $i <= $n - self::WINDOW; $i++) {
            $best = $hashes[$i];
            for ($j = 1; $j < self::WINDOW; $j++) {
                $v = $hashes[$i + $j];
                if ($v <= $best) {
                    $best = $v;
                }
            }
            if (!isset($exclude[$best])) {
                $fp[$best] = true;
            }
        }
        return $fp;
    }

    /**
     * Jaccard similarity of two fingerprint sets.
     *
     * @param array $a hash => true
     * @param array $b hash => true
     * @return float
     */
    protected static function jaccard(array $a, array $b): float {
        $shared = count(array_intersect_key($a, $b));
        $union = count($a) + count($b) - $shared;
        return $union > 0 ? $shared / $union : 0.0;
    }

    /**
     * The files of a project that hold code.
     *
     * @param array $files list of ['name', 'text']
     * @return array
     */
    protected static function code_files(array $files): array {
        return array_filter($files, fn($f) => !in_array(strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)), self::DATA_FILES));
    }

    /**
     * The hashes of the starting files, which are left out of the comparison.
     *
     * @param array $starter list of ['name', 'text']
     * @param string $lang
     * @return array hash => true
     */
    public static function starter_hashes(array $starter, string $lang): array {
        $exclude = [];
        foreach (self::code_files($starter) as $file) {
            foreach (self::kgram_hashes(self::tokenize($file['text'], $lang)) as $hash) {
                $exclude[$hash] = true;
            }
        }
        return $exclude;
    }

    /**
     * Fingerprints of a project: of all its code and of each top-level part of its files, with the lines of the part.
     *
     * @param array $files list of ['name', 'text']
     * @param string $lang
     * @param array $exclude hashes that do not count (see starter_hashes)
     * @return array ['fp' => hash => true, 'segs' => list of ['fp', 'size', 'file', 'from', 'to'], 'inparts' => the hashes
     *     of all parts], all empty when the project has too little code of the student
     */
    public static function prints(array $files, string $lang, array $exclude = []): array {
        $own = 0;
        $inparts = [];
        $all = [];
        $segs = [];
        foreach (self::code_files($files) as $file) {
            $tokens = self::tokens($file['text'], $lang);
            $hashes = self::kgram_hashes(array_column($tokens, 0));
            $own += count(array_filter($hashes, fn($hash) => !isset($exclude[$hash])));
            $all += self::winnow($hashes, $exclude);
            foreach (self::segments($tokens, $file['text'], $lang) as $seg) {
                $fp = self::winnow(self::kgram_hashes(array_column($seg, 0)), $exclude);
                if ($fp) {
                    $inparts += $fp;
                    $segs[] = ['fp' => $fp, 'size' => count($fp), 'file' => $file['name'], 'from' => $seg[0][1],
                        'to' => end($seg)[1]];
                }
            }
        }
        return $own < self::MIN_OWN || !$all ? ['fp' => [], 'segs' => [], 'inparts' => []]
            : ['fp' => $all, 'segs' => $segs, 'inparts' => $inparts];
    }

    /**
     * The most that covered() can give: a part of A is never more similar to a part of B than its share of hashes that B has.
     *
     * @param array $a segs of prints()
     * @param array $b hash => true, the hashes of all parts of B
     * @return float
     */
    protected static function most(array $a, array $b): float {
        $total = 0;
        $shared = 0;
        foreach ($a as $seg) {
            $total += $seg['size'];
            $shared += count(array_intersect_key($seg['fp'], $b));
        }
        return $total > 0 ? $shared / $total : 0.0;
    }

    /**
     * How much of the parts of A are in B: each part of A with the best part of B, weighted by its size.
     *
     * @param array $a segs of prints()
     * @param array $b segs of prints()
     * @return array [score 0..1, list of [part of A, best part of B, similarity]]
     */
    protected static function covered(array $a, array $b): array {
        $total = 0;
        $sum = 0.0;
        $matches = [];
        foreach ($a as $sa) {
            $best = 0.0;
            $with = null;
            foreach ($b as $sb) {
                $score = self::jaccard($sa['fp'], $sb['fp']);
                if ($score > $best) {
                    [$best, $with] = [$score, $sb];
                }
            }
            $total += $sa['size'];
            $sum += $sa['size'] * $best;
            $matches[] = [$sa, $with, $best];
        }
        return [$total > 0 ? $sum / $total : 0.0, $matches];
    }

    /**
     * Compare two projects. The score is the larger of the similarity of all their code and of their parts (in any order:
     * the smaller of how much of A is in B and how much of B is in A).
     *
     * @param array $a prints() of a project
     * @param array $b prints() of the other project
     * @param float $threshold minimum similarity (0..1)
     * @return array|null null below the threshold, or ['percent' => int, 'parts' => list of ['a', 'b', 'percent']], the
     *     largest part first, where a and b are ['file', 'from', 'to']
     */
    public static function compare(array $a, array $b, float $threshold = 0.0): ?array {
        // Quick bound: programs of very different sizes cannot reach the threshold (with room for the parts).
        $min = min(count($a['fp']), count($b['fp']));
        $max = max(count($a['fp']), count($b['fp']));
        if ($max === 0 || ($min / $max) < $threshold * 0.8) {
            return null;
        }
        $whole = self::jaccard($a['fp'], $b['fp']);
        // The parts take the time: they are compared only when they could reach the threshold.
        if ($whole < $threshold && min(self::most($a['segs'], $b['inparts']), self::most($b['segs'], $a['inparts'])) < $threshold) {
            return null;
        }
        [$ab, $matches] = self::covered($a['segs'], $b['segs']);
        [$ba] = self::covered($b['segs'], $a['segs']);
        $score = max($whole, min($ab, $ba));
        if ($score < $threshold) {
            return null;
        }
        usort($matches, fn($x, $y) => $y[0]['size'] <=> $x[0]['size']);
        $place = fn(array $seg) => ['file' => $seg['file'], 'from' => $seg['from'], 'to' => $seg['to']];
        $parts = [];
        foreach ($matches as [$sa, $sb, $similar]) {
            if ($sb !== null && $similar >= self::PART_THRESHOLD) {
                $parts[] = ['a' => $place($sa), 'b' => $place($sb), 'percent' => (int) round($similar * 100)];
            }
        }
        return ['percent' => (int) round($score * 100), 'parts' => $parts];
    }

    /**
     * The pairs of similar projects, the most similar first.
     *
     * @param array $prints key => prints() of a project
     * @param float $threshold minimum similarity (0..1)
     * @return array list of ['a' => key, 'b' => key, 'percent', 'parts'] (see compare)
     */
    public static function find_pairs(array $prints, float $threshold): array {
        $keys = array_keys($prints);
        $pairs = [];
        foreach ($keys as $i => $a) {
            foreach (array_slice($keys, $i + 1) as $b) {
                $pair = self::compare($prints[$a], $prints[$b], $threshold);
                if ($pair) {
                    $pairs[] = ['a' => $a, 'b' => $b] + $pair;
                }
            }
        }
        usort($pairs, fn($x, $y) => $y['percent'] <=> $x['percent']);
        return $pairs;
    }
}
