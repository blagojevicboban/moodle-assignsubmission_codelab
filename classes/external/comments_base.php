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

use core_external\external_api;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/assign/locallib.php');

/**
 * What the three web services of the comments share: the checks of the teacher and the shape of a comment.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class comments_base extends external_api {
    /**
     * Check the teacher and find the submission of a student.
     *
     * @param int $cmid the course module of the assignment
     * @param int $userid the student
     * @return array the assign object, the plugin and the submission
     * @throws \moodle_exception when the plugin is off or the student has no submission
     */
    protected static function teacher_submission(int $cmid, int $userid): array {
        $cm = get_coursemodule_from_id('assign', $cmid, 0, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);
        self::validate_context($context);
        require_capability('mod/assign:grade', $context);
        $assign = new \assign($context, $cm, null);
        $plugin = $assign->get_submission_plugin_by_type('codelab');
        if (!$plugin || !$plugin->is_enabled()) {
            throw new \moodle_exception('nopermissions', 'error', '', 'comments');
        }
        $submission = $assign->get_user_submission($userid, false);
        if (!$submission) {
            throw new \moodle_exception('errornosubmission', 'assignsubmission_codelab');
        }
        return [$assign, $plugin, $submission];
    }

    /**
     * The comments of a submission as the services return them.
     *
     * @param \assign_submission_codelab $plugin
     * @param \stdClass $submission
     * @return array
     */
    protected static function comment_list(\assign_submission_codelab $plugin, \stdClass $submission): array {
        return $plugin->comments_for_view($submission->id);
    }

    /**
     * The shape of one comment.
     *
     * @return external_single_structure
     */
    protected static function comment_structure(): external_single_structure {
        return new external_single_structure([
            'id' => new external_value(PARAM_INT, 'The comment'),
            'filename' => new external_value(PARAM_TEXT, 'The file'),
            'line' => new external_value(PARAM_INT, 'The line, from 1'),
            'comment' => new external_value(PARAM_TEXT, 'The text'),
            'teacher' => new external_value(PARAM_TEXT, 'Who wrote it'),
            'time' => new external_value(PARAM_TEXT, 'When it was written'),
        ]);
    }

    /**
     * The shape of the list of comments.
     *
     * @return external_multiple_structure
     */
    protected static function comments_structure(): external_multiple_structure {
        return new external_multiple_structure(self::comment_structure(), 'The comments of the submission');
    }
}
