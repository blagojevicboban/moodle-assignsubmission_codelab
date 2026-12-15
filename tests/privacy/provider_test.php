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

use mod_assign\privacy\assign_plugin_request_data;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/tests/privacy/provider_test.php');

/**
 * Tests of the privacy provider of the CodeLab submission.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assignsubmission_codelab\privacy\provider
 */
final class provider_test extends \mod_assign\tests\provider_testcase {
    /**
     * Make an assignment with a submitted project.
     *
     * @return array the assign object, the student and the submission
     */
    private function submit_project(): array {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $assign = $this->create_instance(['course' => $course, 'assignsubmission_codelab_enabled' => 1]);
        $this->setUser($student->id);
        $submission = $assign->get_user_submission($student->id, true);
        $plugin = $assign->get_submission_plugin_by_type('codelab');
        $plugin->save($submission, (object) [
            \assign_submission_codelab::FIELD => json_encode([['name' => 'main.py', 'text' => 'a = 1']]),
        ]);
        return [$assign, $student, $submission];
    }

    /**
     * The metadata lists the table and the files.
     */
    public function test_get_metadata(): void {
        $collection = new \core_privacy\local\metadata\collection('assignsubmission_codelab');
        $this->assertNotEmpty(provider::get_metadata($collection));
    }

    /**
     * The files of a project are exported.
     */
    public function test_export(): void {
        [$assign, $student, $submission] = $this->submit_project();
        $context = $assign->get_context();
        $exportdata = new assign_plugin_request_data($context, $assign, $submission, [], null);
        provider::export_submission_user_data($exportdata);
        $writer = \core_privacy\local\request\writer::with_context($context);
        $this->assertTrue($writer->has_any_data());
    }

    /**
     * Deleting for a user removes the files and the record.
     */
    public function test_delete_for_user(): void {
        global $DB;
        [$assign, $student, $submission] = $this->submit_project();
        $context = $assign->get_context();
        $requestdata = new assign_plugin_request_data($context, $assign, $submission, [], $student);
        provider::delete_submission_for_userid($requestdata);
        $this->assertFalse($DB->record_exists('assignsubmission_codelab', ['submission' => $submission->id]));
        $this->assertEmpty(get_file_storage()->get_area_files($context->id, 'assignsubmission_codelab', 'submission_files'));
    }

    /**
     * Deleting for a user removes the comments of a teacher on the project, and the export lists them.
     */
    public function test_comments_exported_and_deleted(): void {
        global $DB;
        [$assign, $student, $submission] = $this->submit_project();
        $teacher = $this->getDataGenerator()->create_and_enrol($assign->get_course(), 'editingteacher');
        $assignid = $assign->get_instance()->id;
        \assignsubmission_codelab\local\comments::add($assignid, $submission->id, 'main.py', 1, 'Fine', $teacher->id);
        $context = $assign->get_context();

        $exportdata = new assign_plugin_request_data($context, $assign, $submission, [], null);
        provider::export_submission_user_data($exportdata);
        $path = [
            get_string('privacy:path', 'assignsubmission_codelab'),
            get_string('privacy:comments', 'assignsubmission_codelab'),
        ];
        $data = \core_privacy\local\request\writer::with_context($context)->get_data($path);
        $this->assertCount(1, $data->comments);

        $requestdata = new assign_plugin_request_data($context, $assign, $submission, [], $student);
        provider::delete_submission_for_userid($requestdata);
        $this->assertFalse($DB->record_exists('assignsubmission_codelab_comment', ['submission' => $submission->id]));
    }
}
