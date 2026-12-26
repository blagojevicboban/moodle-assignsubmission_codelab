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
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/assign/locallib.php');

/**
 * Run the tests of the assignment again on the saved files of a student, for the teacher. The result is kept with the
 * submission and the grade from the tests is given again when the teacher asked for it (a grade a teacher gave stays).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class rerun_tests extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'The course module of the assignment'),
            'userid' => new external_value(PARAM_INT, 'The student'),
        ]);
    }

    /**
     * Run the tests again.
     *
     * @param int $cmid
     * @param int $userid
     * @return array status (done, notests, nosubmission, toomany, or the status of the run that failed), summary,
     *     lines and problem
     */
    public static function execute(int $cmid, int $userid): array {
        $params = self::validate_parameters(self::execute_parameters(), ['cmid' => $cmid, 'userid' => $userid]);
        $cm = get_coursemodule_from_id('assign', $params['cmid'], 0, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);
        self::validate_context($context);
        require_capability('mod/assign:grade', $context);

        $assign = new \assign($context, $cm, null);
        $plugin = $assign->get_submission_plugin_by_type('codelab');
        if (!$plugin || !$plugin->is_enabled()) {
            throw new \moodle_exception('nopermissions', 'error', '', 'tests');
        }
        $total = $plugin->count_tests();
        if (!$total) {
            return self::result('notests');
        }
        $submission = $assign->get_user_submission($params['userid'], false);
        $files = $submission ? $plugin->get_project_files($submission->id) : [];
        if (!$files) {
            return self::result('nosubmission');
        }
        $outcome = $plugin->run_all_tests($files);
        if ($outcome['status'] !== 'done') {
            return self::result($outcome['status']);
        }
        $plugin->save_test_result($submission->id, $plugin->test_hash($files), $outcome['passed'], $total, $outcome['detail']);
        $plugin->apply_autograde($submission, $files);
        $result = $plugin->current_test_result($submission->id);
        return self::result(
            'done',
            $plugin->describe_result($result, $outcome['messages']) + ['problem' => $outcome['problem']]
        );
    }

    /**
     * A result with every field.
     *
     * @param string $status
     * @param array $description summary, lines and problem of the result, empty when there is none
     * @return array
     */
    private static function result(string $status, array $description = []): array {
        return [
            'status' => $status,
            'summary' => $description['summary'] ?? '',
            'lines' => $description['lines'] ?? [],
            'problem' => $description['problem'] ?? '',
        ];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'status' => new external_value(PARAM_ALPHA, 'done, notests, nosubmission, toomany, or the status of a run that failed'),
            'summary' => new external_value(PARAM_TEXT, 'Tests passed of all, or empty'),
            'lines' => new external_multiple_structure(
                new external_value(PARAM_RAW, 'The result of one test, plain text'),
                'The result of every test',
                VALUE_DEFAULT,
                []
            ),
            'problem' => new external_value(
                PARAM_RAW,
                'Why the test file could not start, plain text, or empty',
                VALUE_DEFAULT,
                ''
            ),
        ]);
    }
}
