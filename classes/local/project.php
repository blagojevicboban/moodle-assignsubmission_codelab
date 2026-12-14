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
 * every saved project can be run (at most 6 flat files, names of letters, digits and _ with one extension, 64 KB each).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class project {
    /** The most files of a project: the main program and five more (the limit of the run service). */
    const MAX_FILES = 6;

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
        return strlen($name) <= self::MAX_NAME && preg_match('/^[A-Za-z0-9_]+(\.[A-Za-z0-9_]+)?$/', $name) === 1;
    }

    /**
     * Read the files of a project sent by the form (a JSON list of {name, text}) and check them.
     *
     * @param string $json the list as JSON ('' is an empty project)
     * @param int $maxfiles the most files the assignment allows
     * @return array ['files' => list of ['name', 'text'], 'error' => '' or a string identifier of this plugin]
     */
    public static function parse(string $json, int $maxfiles = self::MAX_FILES): array {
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
        $seen = [];
        foreach ($list as $item) {
            if (!is_array($item) || !isset($item['name']) || !is_string($item['name'])
                    || !isset($item['text']) || !is_string($item['text'])) {
                return ['files' => [], 'error' => 'errorinvalid'];
            }
            $name = $item['name'];
            $key = strtolower($name);
            if (!self::valid_name($name) || isset($seen[$key])) {
                return ['files' => [], 'error' => 'errorname'];
            }
            if (strlen($item['text']) > self::MAX_FILE_BYTES) {
                return ['files' => [], 'error' => 'errortoolarge'];
            }
            // Text only: a file with a NUL byte, or one that is not UTF-8, is a binary file.
            if (str_contains($item['text'], "\0") || !mb_check_encoding($item['text'], 'UTF-8')) {
                return ['files' => [], 'error' => 'errorbinary'];
            }
            $seen[$key] = true;
            $files[] = ['name' => $name, 'text' => str_replace("\r\n", "\n", $item['text'])];
        }
        return ['files' => $files, 'error' => ''];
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
}
