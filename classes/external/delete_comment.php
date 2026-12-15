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
 * Delete a comment of the teacher on the project of a student.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class delete_comment extends comments_base {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'The course module of the assignment'),
            'userid' => new external_value(PARAM_INT, 'The student'),
            'commentid' => new external_value(PARAM_INT, 'The comment'),
        ]);
    }

    /**
     * Delete the comment.
     *
     * @param int $cmid
     * @param int $userid
     * @param int $commentid
     * @return array the comments of the submission that are left
     */
    public static function execute(int $cmid, int $userid, int $commentid): array {
        $params = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid, 'userid' => $userid, 'commentid' => $commentid,
        ]);
        [, $plugin, $submission] = self::teacher_submission($params['cmid'], $params['userid']);
        comments::delete((int) $submission->id, $params['commentid']);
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
