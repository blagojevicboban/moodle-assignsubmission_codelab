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

namespace assignsubmission_codelab\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use mod_assign\privacy\assign_plugin_request_data;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/assign/locallib.php');

/**
 * Privacy provider of the CodeLab assignment submission: the files of a project and one record per submission.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \mod_assign\privacy\assignsubmission_provider,
    \mod_assign\privacy\assignsubmission_user_provider {
    /** @var string The file area of the files of a project. */
    const FILEAREA = 'submission_files';

    /**
     * What the plugin stores.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('assignsubmission_codelab', [
            'assignment' => 'privacy:metadata:assignmentid',
            'submission' => 'privacy:metadata:submissionpurpose',
            'lang' => 'privacy:metadata:langpurpose',
            'filecount' => 'privacy:metadata:countpurpose',
            'testpassed' => 'privacy:metadata:testpurpose',
            'testtotal' => 'privacy:metadata:testpurpose',
        ], 'privacy:metadata:tablepurpose');
        $collection->add_database_table('assignsubmission_codelab_comment', [
            'submission' => 'privacy:metadata:submissionpurpose',
            'filename' => 'privacy:metadata:commentfile',
            'line' => 'privacy:metadata:commentline',
            'comment' => 'privacy:metadata:commenttext',
            'userid' => 'privacy:metadata:commentuser',
            'timecreated' => 'privacy:metadata:commenttime',
        ], 'privacy:metadata:commentpurpose');
        $collection->link_subsystem('core_files', 'privacy:metadata:filepurpose');
        return $collection;
    }

    /**
     * Contexts of a user: already fetched by mod_assign.
     *
     * @param int $userid
     * @param contextlist $contextlist
     * @return void
     */
    public static function get_context_for_userid_within_submission(int $userid, contextlist $contextlist) {
        // This is already fetched from mod_assign.
        return;
    }

    /**
     * Users of a submission: nothing more than mod_assign knows.
     *
     * @param \mod_assign\privacy\useridlist $useridlist
     * @return void
     */
    public static function get_student_user_ids(\mod_assign\privacy\useridlist $useridlist) {
        return;
    }

    /**
     * Users of a context: nothing more than mod_assign knows.
     *
     * @param userlist $userlist
     * @return void
     */
    public static function get_userids_from_context(userlist $userlist) {
        return;
    }

    /**
     * Export the files of a project of a user.
     *
     * @param assign_plugin_request_data $exportdata
     * @return void
     */
    public static function export_submission_user_data(assign_plugin_request_data $exportdata) {
        // Teachers' own exports do not include the submissions they see.
        if ($exportdata->get_user() != null) {
            return;
        }
        $submission = $exportdata->get_pluginobject();
        $path = $exportdata->get_subcontext();
        $path[] = get_string('privacy:path', 'assignsubmission_codelab');
        writer::with_context($exportdata->get_context())
            ->export_area_files($path, 'assignsubmission_codelab', self::FILEAREA, $submission->id);
        $list = \assignsubmission_codelab\local\comments::get_list($submission->id);
        if ($list) {
            $items = array_map(fn($c) => [
                'file' => $c['filename'],
                'line' => $c['line'],
                'comment' => $c['comment'],
                'time' => \core_privacy\local\request\transform::datetime($c['timecreated']),
            ], $list);
            writer::with_context($exportdata->get_context())->export_data(
                array_merge($path, [get_string('privacy:comments', 'assignsubmission_codelab')]),
                (object) ['comments' => $items]
            );
        }
    }

    /**
     * Delete every project of an assignment.
     *
     * @param assign_plugin_request_data $requestdata
     * @return void
     */
    public static function delete_submission_for_context(assign_plugin_request_data $requestdata) {
        global $DB;
        get_file_storage()->delete_area_files($requestdata->get_context()->id, 'assignsubmission_codelab', self::FILEAREA);
        $DB->delete_records('assignsubmission_codelab', ['assignment' => $requestdata->get_assignid()]);
        \assignsubmission_codelab\local\comments::delete_for_assignment($requestdata->get_assignid());
    }

    /**
     * Delete the project of one submission.
     *
     * @param assign_plugin_request_data $deletedata
     * @return void
     */
    public static function delete_submission_for_userid(assign_plugin_request_data $deletedata) {
        global $DB;
        $submissionid = $deletedata->get_pluginobject()->id;
        get_file_storage()->delete_area_files(
            $deletedata->get_context()->id,
            'assignsubmission_codelab',
            self::FILEAREA,
            $submissionid
        );
        $DB->delete_records('assignsubmission_codelab', [
            'assignment' => $deletedata->get_assignid(),
            'submission' => $submissionid,
        ]);
        \assignsubmission_codelab\local\comments::delete_for_submission($submissionid);
    }

    /**
     * Delete the projects of several submissions.
     *
     * @param assign_plugin_request_data $deletedata
     * @return void
     */
    public static function delete_submissions(assign_plugin_request_data $deletedata) {
        global $DB;
        if (empty($deletedata->get_submissionids())) {
            return;
        }
        [$sql, $params] = $DB->get_in_or_equal($deletedata->get_submissionids(), SQL_PARAMS_NAMED);
        get_file_storage()->delete_area_files_select(
            $deletedata->get_context()->id,
            'assignsubmission_codelab',
            self::FILEAREA,
            $sql,
            $params
        );
        $params['assignid'] = $deletedata->get_assignid();
        $DB->delete_records_select('assignsubmission_codelab', "assignment = :assignid AND submission $sql", $params);
        $DB->delete_records_select('assignsubmission_codelab_comment', "assignment = :assignid AND submission $sql", $params);
    }
}
