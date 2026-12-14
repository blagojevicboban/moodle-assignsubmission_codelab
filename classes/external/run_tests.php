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

use assignsubmission_codelab\local\project;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/assign/locallib.php');

/**
 * Run the tests of an assignment on the files a student sends. The server runs the program itself and keeps the result
 * with a fingerprint of the files, so a result belongs only to the files it was made on.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class run_tests extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'The course module of the assignment'),
            'files' => new external_value(PARAM_RAW, 'The files of the project as JSON: a list of name and text'),
        ]);
    }

    /**
     * Run the tests.
     *
     * @param int $cmid
     * @param string $files
     * @return array status (done, notests, invalid, or the status of the run that failed), passed, total, show, message
     */
    public static function execute(int $cmid, string $files): array {
        global $USER;
        $params = self::validate_parameters(self::execute_parameters(), ['cmid' => $cmid, 'files' => $files]);
        $cm = get_coursemodule_from_id('assign', $params['cmid'], 0, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);
        self::validate_context($context);
        require_capability('mod/assign:submit', $context);

        $assign = new \assign($context, $cm, null);
        $plugin = $assign->get_submission_plugin_by_type('codelab');
        if (!$plugin || !$plugin->is_enabled()) {
            throw new \moodle_exception('nopermissions', 'error', '', 'tests');
        }
        if (!$assign->submissions_open($USER->id)) {
            throw new \moodle_exception('submissionsclosed', 'assign');
        }
        $show = (bool) $plugin->get_config('showresults');
        $tests = $plugin->get_tests();
        if (!$tests) {
            return self::result('notests', 0, 0, $show);
        }
        $max = (int) $plugin->get_config('maxfiles');
        $parsed = project::parse($params['files'], $max > 0 ? $max : project::MAX_FILES);
        if ($parsed['error'] !== '' || !$parsed['files']) {
            return self::result('invalid', 0, count($tests), $show, $parsed['error']);
        }
        $list = $parsed['files'];
        $lang = (string) ($plugin->get_config('lang') ?: 'python');
        $passed = 0;
        foreach ($tests as $test) {
            $run = \tiny_codelab\external\run::execute(
                $context->id,
                $lang,
                $list[0]['text'],
                $test['stdin'],
                array_slice($list, 1)
            );
            if (!in_array($run['status'], ['ok', 'compile', 'runtime', 'time', 'memory', 'illegal'], true)) {
                // The server could not run it (busy, a limit of runs, no runner): nothing is kept.
                return self::result($run['status'], 0, count($tests), $show);
            }
            if ($run['status'] === 'ok' && project::same_output($test['expected'], $run['stdout'])) {
                $passed++;
            }
        }
        $submission = $assign->get_user_submission($USER->id, true);
        $plugin->save_test_result($submission->id, project::hash($list), $passed, count($tests));
        return self::result('done', $passed, count($tests), $show);
    }

    /**
     * A result with every field; the numbers are given to the student only when the teacher allows it.
     *
     * @param string $status
     * @param int $passed
     * @param int $total
     * @param bool $show
     * @param string $message string identifier of this plugin, when there is something to say
     * @return array
     */
    private static function result(string $status, int $passed, int $total, bool $show, string $message = ''): array {
        return [
            'status' => $status,
            'passed' => $show ? $passed : 0,
            'total' => $show ? $total : 0,
            'show' => $show,
            'message' => $message === '' ? '' : get_string($message, 'assignsubmission_codelab'),
        ];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'status' => new external_value(
                PARAM_ALPHA,
                'done, notests, invalid, or the status of a run that failed (busy, ratelimit...)'
            ),
            'passed' => new external_value(PARAM_INT, 'Tests passed, 0 when the teacher does not show the result'),
            'total' => new external_value(PARAM_INT, 'Tests, 0 when the teacher does not show the result'),
            'show' => new external_value(PARAM_BOOL, 'Whether the result may be shown to the student'),
            'message' => new external_value(PARAM_TEXT, 'A message for the student, or empty'),
        ]);
    }
}
