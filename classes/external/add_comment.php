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

namespace assignsubmission_codelab\external;

use assignsubmission_codelab\local\comments;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * Add a comment of the teacher on a line of a file of the project of a student.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class add_comment extends comments_base {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'The course module of the assignment'),
            'userid' => new external_value(PARAM_INT, 'The student'),
            'filename' => new external_value(PARAM_TEXT, 'A file of the project'),
            'line' => new external_value(PARAM_INT, 'The line, from 1'),
            'comment' => new external_value(PARAM_TEXT, 'The text of the comment'),
        ]);
    }

    /**
     * Add the comment.
     *
     * @param int $cmid
     * @param int $userid
     * @param string $filename
     * @param int $line
     * @param string $comment
     * @return array the comments of the submission after the new one
     */
    public static function execute(int $cmid, int $userid, string $filename, int $line, string $comment): array {
        global $USER;
        $params = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid, 'userid' => $userid, 'filename' => $filename, 'line' => $line, 'comment' => $comment,
        ]);
        [$assign, $plugin, $submission] = self::teacher_submission($params['cmid'], $params['userid']);
        $names = array_column($plugin->get_project_files($submission->id), 'name');
        if (!in_array($params['filename'], $names, true)) {
            throw new \moodle_exception('errorcommentline', 'assignsubmission_codelab');
        }
        comments::add(
            (int) $assign->get_instance()->id,
            (int) $submission->id,
            $params['filename'],
            $params['line'],
            $params['comment'],
            (int) $USER->id
        );
        return ['comments' => self::comment_list($plugin, $submission)];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure(['comments' => self::comments_structure()]);
    }
}
