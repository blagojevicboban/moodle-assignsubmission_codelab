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

namespace assignsubmission_codelab;

use mod_assign_test_generator;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');

/**
 * Tests of the CodeLab submission plugin in an assignment.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assign_submission_codelab
 */
final class locallib_test extends \advanced_testcase {
    use mod_assign_test_generator;

    /**
     * Make an assignment with the plugin and a student who is logged in.
     *
     * @param array $settings more settings of the assignment
     * @return array the assign object, the student and the plugin
     */
    private function setup_assignment(array $settings = []): array {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $assign = $this->create_instance($course, $settings + [
            'assignsubmission_codelab_enabled' => 1,
            'assignsubmission_codelab_lang' => 'python',
            'assignsubmission_codelab_maxfiles' => 3,
        ]);
        $this->setUser($student->id);
        return [$assign, $student, $assign->get_submission_plugin_by_type('codelab')];
    }

    /**
     * The data of the form with a project.
     *
     * @param array $files list of ['name', 'text']
     * @return \stdClass
     */
    private function form_data(array $files): \stdClass {
        return (object) [\assign_submission_codelab::FIELD => json_encode($files)];
    }

    /**
     * Saving writes the files and the record, and the plugin reads them back.
     */
    public function test_save_and_read(): void {
        global $DB;
        [$assign, $student, $plugin] = $this->setup_assignment();
        $submission = $assign->get_user_submission($student->id, true);
        $files = [['name' => 'main.py', 'text' => "print('hi')\n"], ['name' => 'util.py', 'text' => 'x = 1']];

        $this->assertTrue($plugin->save($submission, $this->form_data($files)));

        $record = $DB->get_record('assignsubmission_codelab', ['submission' => $submission->id], '*', MUST_EXIST);
        $this->assertSame('python', $record->lang);
        $this->assertSame('main.py', $record->mainfile);
        $this->assertEquals(2, $record->filecount);
        $this->assertEquals(strlen("print('hi')\n") + 5, $record->totalsize);
        $this->assertEquals($files, $plugin->get_project_files($submission->id));
        $this->assertFalse($plugin->is_empty($submission));
        $this->assertSame(['main.py', 'util.py'], array_keys($plugin->get_files($submission, $student)));

        // Saving again replaces the files.
        $this->assertTrue($plugin->save($submission, $this->form_data([['name' => 'only.py', 'text' => 'y = 2']])));
        $this->assertEquals([['name' => 'only.py', 'text' => 'y = 2']], $plugin->get_project_files($submission->id));
        $this->assertEquals(1, $DB->count_records('assignsubmission_codelab', ['submission' => $submission->id]));
    }

    /**
     * With "Grade from tests" the grade is the share of the passed tests, made on the files that are saved.
     */
    public function test_autograde(): void {
        $settings = [
            'grade' => 100,
            'assignsubmission_codelab_tests' => "1\n===\n1\n---\n2\n===\n2\n---\n3\n===\n3",
            'assignsubmission_codelab_autograde' => 1,
        ];
        [$assign, $student, $plugin] = $this->setup_assignment($settings);
        $submission = $assign->get_user_submission($student->id, true);
        $submission->status = ASSIGN_SUBMISSION_STATUS_SUBMITTED;
        $files = [['name' => 'main.py', 'text' => "print(1)\n"]];
        // The result of a check on these very files (the server run is not made in a unit test).
        $plugin->save_test_result($submission->id, $plugin->test_hash($files), 2, 3);

        $this->assertTrue($plugin->save($submission, $this->form_data($files)));

        $grade = $assign->get_user_grade($student->id, false);
        $this->assertNotFalse($grade);
        $this->assertEquals(66.67, $grade->grade);
        $this->assertEquals(-1, $grade->grader);
    }

    /**
     * A grade that a teacher gave is never changed by the grade from tests.
     */
    public function test_autograde_keeps_teacher_grade(): void {
        $settings = [
            'grade' => 100,
            'assignsubmission_codelab_tests' => "1\n===\n1",
            'assignsubmission_codelab_autograde' => 1,
        ];
        [$assign, $student, $plugin] = $this->setup_assignment($settings);
        $teacher = $this->getDataGenerator()->create_and_enrol($assign->get_course(), 'editingteacher');
        $submission = $assign->get_user_submission($student->id, true);
        $grade = $assign->get_user_grade($student->id, true);
        $grade->grade = 40;
        $grade->grader = $teacher->id;
        $assign->update_grade($grade);
        $submission->status = ASSIGN_SUBMISSION_STATUS_SUBMITTED;
        $files = [['name' => 'main.py', 'text' => "print(1)\n"]];
        $plugin->save_test_result($submission->id, $plugin->test_hash($files), 1, 1);

        $this->assertTrue($plugin->save($submission, $this->form_data($files)));

        $this->assertEquals(40, $assign->get_user_grade($student->id, false)->grade);
    }

    /**
     * A draft is not graded when it is saved; the grade comes when the student submits it.
     */
    public function test_autograde_waits_for_submit(): void {
        $settings = [
            'grade' => 100,
            'assignsubmission_codelab_tests' => "1\n===\n1\n---\n2\n===\n2",
            'assignsubmission_codelab_autograde' => 1,
        ];
        [$assign, $student, $plugin] = $this->setup_assignment($settings);
        $submission = $assign->get_user_submission($student->id, true);
        $submission->status = ASSIGN_SUBMISSION_STATUS_DRAFT;
        $files = [['name' => 'main.py', 'text' => "print(1)\n"]];
        $plugin->save_test_result($submission->id, $plugin->test_hash($files), 1, 2);

        $this->assertTrue($plugin->save($submission, $this->form_data($files)));
        $grade = $assign->get_user_grade($student->id, false);
        $this->assertTrue($grade === false || $grade->grade === null || (float) $grade->grade < 0);

        // Submitting the draft gives the grade.
        $plugin->submit_for_grading($submission);
        $this->assertEquals(50, $assign->get_user_grade($student->id, false)->grade);
    }

    /**
     * Without "Grade from tests" nothing is graded.
     */
    public function test_no_autograde_by_default(): void {
        [$assign, $student, $plugin] = $this->setup_assignment([
            'grade' => 100,
            'assignsubmission_codelab_tests' => "1\n===\n1",
        ]);
        $submission = $assign->get_user_submission($student->id, true);
        $files = [['name' => 'main.py', 'text' => "print(1)\n"]];
        $plugin->save_test_result($submission->id, $plugin->test_hash($files), 1, 1);

        $this->assertTrue($plugin->save($submission, $this->form_data($files)));

        $grade = $assign->get_user_grade($student->id, false);
        $this->assertTrue($grade === false || $grade->grade === null || (float) $grade->grade < 0);
    }

    /**
     * The result of the tests as text: a summary and a line for every test.
     */
    public function test_describe_result(): void {
        [, , $plugin] = $this->setup_assignment();
        $this->assertSame(['summary' => '', 'lines' => []], $plugin->describe_result(null));
        $description = $plugin->describe_result(['passed' => 1, 'total' => 3, 'detail' => 'pfe']);
        $this->assertStringContainsString('1', $description['summary']);
        $this->assertCount(3, $description['lines']);
        $this->assertNotSame($description['lines'][0], $description['lines'][1]);
        $this->assertNotSame($description['lines'][1], $description['lines'][2]);
    }

    /**
     * The result of every test is kept with the result and read back.
     */
    public function test_detail_is_kept(): void {
        [$assign, $student, $plugin] = $this->setup_assignment(['assignsubmission_codelab_tests' => "1\n===\n1"]);
        $submission = $assign->get_user_submission($student->id, true);
        $files = [['name' => 'main.py', 'text' => 'print(1)']];
        $this->assertTrue($plugin->save($submission, $this->form_data($files)));
        $plugin->save_test_result($submission->id, $plugin->test_hash($files), 1, 3, 'pfx');
        $result = $plugin->current_test_result($submission->id);
        $this->assertSame('pf', $result['detail']);
        $this->assertSame(1, $result['passed']);
    }

    /**
     * A project over the limit of the assignment is refused and nothing is changed.
     */
    public function test_save_refuses_bad_project(): void {
        [$assign, $student, $plugin] = $this->setup_assignment();
        $submission = $assign->get_user_submission($student->id, true);
        $many = [];
        for ($i = 1; $i <= 4; $i++) {
            $many[] = ['name' => "f$i.py", 'text' => 'x'];
        }
        $this->assertFalse($plugin->save($submission, $this->form_data($many)));
        $this->assertNotEmpty($plugin->get_error());
        $this->assertTrue($plugin->is_empty($submission));
    }

    /**
     * Empty means no file or only blank files.
     */
    public function test_empty(): void {
        [$assign, $student, $plugin] = $this->setup_assignment();
        $this->assertTrue($plugin->submission_is_empty($this->form_data([])));
        $this->assertTrue($plugin->submission_is_empty($this->form_data([['name' => 'a.py', 'text' => "\n"]])));
        $this->assertFalse($plugin->submission_is_empty($this->form_data([['name' => 'a.py', 'text' => 'x = 1']])));
        $submission = $assign->get_user_submission($student->id, true);
        $this->assertTrue($plugin->is_empty($submission));
    }

    /**
     * The starting files of the teacher: unchanged is not a submission, changed is.
     */
    public function test_starter_unchanged_is_empty(): void {
        $starter = [['name' => 'main.py', 'text' => "# TODO\n"], ['name' => 'util.py', 'text' => 'x = 1']];
        [$assign, $student, $plugin] = $this->setup_assignment(['assignsubmission_codelab_starter' => json_encode($starter)]);
        $this->assertTrue($plugin->submission_is_empty($this->form_data($starter)));
        $changed = $starter;
        $changed[0]['text'] = "print('done')\n";
        $this->assertFalse($plugin->submission_is_empty($this->form_data($changed)));

        $submission = $assign->get_user_submission($student->id, true);
        $plugin->save($submission, $this->form_data($starter));
        $this->assertTrue($plugin->is_empty($submission));
        $plugin->save($submission, $this->form_data($changed));
        $this->assertFalse($plugin->is_empty($submission));
    }

    /**
     * Copy to a new attempt, then remove.
     */
    public function test_copy_and_remove(): void {
        global $DB;
        [$assign, $student, $plugin] = $this->setup_assignment();
        $submission = $assign->get_user_submission($student->id, true);
        $plugin->save($submission, $this->form_data([['name' => 'main.py', 'text' => 'a = 1']]));

        $other = clone $submission;
        $other->id = $submission->id + 1000;
        $this->assertTrue($plugin->copy_submission($submission, $other));
        $this->assertEquals([['name' => 'main.py', 'text' => 'a = 1']], $plugin->get_project_files($other->id));

        $this->assertTrue($plugin->remove($submission));
        $this->assertSame([], $plugin->get_project_files($submission->id));
        $this->assertFalse($DB->record_exists('assignsubmission_codelab', ['submission' => $submission->id]));
        $this->assertTrue($DB->record_exists('assignsubmission_codelab', ['submission' => $other->id]));
    }

    /**
     * The summary line of the table of submissions.
     */
    public function test_summary(): void {
        [$assign, $student, $plugin] = $this->setup_assignment();
        $submission = $assign->get_user_submission($student->id, true);
        $showlink = false;
        $this->assertSame('', $plugin->view_summary($submission, $showlink));
        $plugin->save($submission, $this->form_data([['name' => 'main.py', 'text' => 'a = 1']]));
        $summary = $plugin->view_summary($submission, $showlink);
        $this->assertTrue($showlink);
        $this->assertStringContainsString('1', $summary);
        $this->assertStringContainsString('main.py', $plugin->view($submission));
    }

    /**
     * A test file: its tests are counted and named for the teacher, it takes the place of one file, and a result is not
     * good any more when the tests change.
     */
    public function test_test_file(): void {
        [$assign, $student, $plugin] = $this->setup_assignment([
            'assignsubmission_codelab_maxfiles' => 15,
            'assignsubmission_codelab_tests' => "1\n===\n1",
            'assignsubmission_codelab_testfile' => "def test_one():\r\n    pass\r\ndef test_two():\r\n    pass\r\n",
        ]);
        $this->assertSame(3, $plugin->count_tests());
        $this->assertSame(14, $plugin->max_files());

        $submission = $assign->get_user_submission($student->id, true);
        $files = [['name' => 'main.py', 'text' => 'print(1)']];
        $plugin->save($submission, $this->form_data($files));
        $plugin->save_test_result($submission->id, $plugin->test_hash($files), 1, 3, 'pfe');
        $lines = $plugin->describe_result($plugin->current_test_result($submission->id), [1 => 'expected 1, got 2'])['lines'];
        $this->assertSame('Test 1: passed', $lines[0]);
        $this->assertSame('Test 2 (test_one): failed: expected 1, got 2', $lines[1]);
        $this->assertStringStartsWith('Test 3 (test_two): ', $lines[2]);

        $plugin->set_config('testfile', "def test_one():\n    pass\ndef test_other():\n    pass\n");
        $this->assertNull($plugin->current_test_result($submission->id));
        // Another language has no test file.
        $plugin->set_config('lang', 'mysql');
        $this->assertSame(1, $plugin->count_tests());
        $this->assertSame(14, $plugin->max_files());
    }

    /**
     * An older runner takes 6 files, one of them the test file; a number chosen before stays while the runner is away.
     */
    public function test_max_files_of_server(): void {
        [, , $plugin] = $this->setup_assignment(['assignsubmission_codelab_maxfiles' => 15]);
        $this->assertSame(15, $plugin->max_files());
        set_config('runnerurl', 'wss://runner.example.org', 'tiny_codelab');
        set_config('runnersecret', 'my-secret-0123456789', 'tiny_codelab');
        $server = function (array $info): void {
            \cache::make('tiny_codelab', 'languages')->set(
                (new \tiny_codelab\local\runner_client())->cache_key(),
                $info + ['versions' => ['python' => ''], 'error' => '', 'time' => time()]
            );
        };
        $save = function (int $max, string $testfile = '') use ($plugin): int {
            $plugin->save_settings((object) [
                'assignsubmission_codelab_lang' => 'python',
                'assignsubmission_codelab_maxfiles' => $max,
                'assignsubmission_codelab_testfile' => $testfile,
            ]);
            return $plugin->max_files();
        };
        $server(['ok' => false]);
        $this->assertSame(15, $save(15));
        $server(['ok' => true]);
        $this->assertSame(4, $save(4));
        $this->assertSame(6, $save(15));
        $this->assertSame(5, $save(6, "def test_one():\n    pass\n"));
        $server(['ok' => true, 'maxfiles' => 14]);
        $this->assertSame(15, $save(15));
        $this->assertSame(14, $save(15, "def test_one():\n    pass\n"));
    }

    /**
     * The setting for folders needs a server that takes them, and stays when that server does not answer.
     */
    public function test_folders_of_server(): void {
        [, , $plugin] = $this->setup_assignment(['assignsubmission_codelab_folders' => 1]);
        $this->assertFalse($plugin->allows_folders());
        set_config('runnerurl', 'wss://runner.example.org', 'tiny_codelab');
        set_config('runnersecret', 'my-secret-0123456789', 'tiny_codelab');
        $server = function (array $info): void {
            \cache::make('tiny_codelab', 'languages')->set(
                (new \tiny_codelab\local\runner_client())->cache_key(),
                $info + ['versions' => ['python' => '', 'java' => '', 'mysql' => ''], 'error' => '', 'time' => time()]
            );
        };
        $save = function (string $lang, int $folders = 1) use ($plugin): bool {
            $plugin->save_settings((object) [
                'assignsubmission_codelab_lang' => $lang,
                'assignsubmission_codelab_maxfiles' => 6,
                'assignsubmission_codelab_folders' => $folders,
            ]);
            return $plugin->allows_folders();
        };
        $server(['ok' => true]);
        $this->assertFalse($save('python'));
        $server(['ok' => true, 'folders' => 3]);
        $this->assertTrue($save('python'));
        $this->assertFalse($save('mysql'));
        $this->assertTrue($save('java'));
        $server(['ok' => false]);
        $this->assertTrue($save('java'));
        $this->assertFalse($save('python'));
        $server(['ok' => true, 'folders' => 3]);
        $this->assertFalse($save('java', 0));
    }

    /**
     * A project with folders: saved, read back in order, copied, and downloaded without losing a file.
     */
    public function test_save_with_folders(): void {
        [$assign, $student, $plugin] = $this->setup_assignment(['assignsubmission_codelab_maxfiles' => 4]);
        $submission = $assign->get_user_submission($student->id, true);
        $files = [
            ['name' => 'main.py', 'text' => 'import models.shape'],
            ['name' => 'models/shape.py', 'text' => 'a = 1'],
            ['name' => 'models/round/shape.py', 'text' => 'b = 2'],
            ['name' => 'util.py', 'text' => 'c = 3'],
        ];
        $this->assertFalse($plugin->save($submission, $this->form_data($files)));
        $plugin->set_config('folders', 1);
        $this->assertTrue($plugin->save($submission, $this->form_data($files)));
        $this->assertEquals($files, $plugin->get_project_files($submission->id));
        $this->assertSame(
            ['main.py', 'models-shape.py', 'models-round-shape.py', 'util.py'],
            array_keys($plugin->get_files($submission, $student))
        );
        $other = clone $submission;
        $other->id = $submission->id + 1000;
        $this->assertTrue($plugin->copy_submission($submission, $other));
        $this->assertEquals($files, $plugin->get_project_files($other->id));
        $this->assertStringContainsString('models/round/shape.py', $plugin->view($submission));
        $long = str_repeat('a', 40) . '/' . str_repeat('b', 40) . '/shape.py';
        $files[1]['name'] = $long;
        $this->assertTrue($plugin->save($submission, $this->form_data($files)));
        $this->assertSame($long, $plugin->get_project_files($submission->id)[1]['name']);
    }

    /**
     * A copy of the assignment (backup and restore) keeps the test file.
     */
    public function test_copy_of_assignment_keeps_test_file(): void {
        global $CFG;
        require_once($CFG->dirroot . '/course/lib.php');
        $testfile = "def test_one():\n    assert 1 < 2 and '<b>'\n";
        [$assign] = $this->setup_assignment(['assignsubmission_codelab_testfile' => $testfile]);
        $this->setAdminUser();
        $cm = get_fast_modinfo($assign->get_course())->get_cm($assign->get_course_module()->id);
        $copy = duplicate_module($assign->get_course(), $cm);
        // Moodle 5.2 has another function for this, Moodle 4.5 has only this one.
        $this->resetDebugging();
        $context = \context_module::instance($copy->id);
        $plugin = (new \assign($context, null, null))->get_submission_plugin_by_type('codelab');
        $this->assertSame($testfile, $plugin->get_test_file());
        $this->assertSame(1, $plugin->count_tests());
    }

    /**
     * The settings form refuses a test file without tests.
     */
    public function test_test_file_validation(): void {
        [, , $plugin] = $this->setup_assignment();
        $data = [
            'assignsubmission_codelab_enabled' => 1,
            'assignsubmission_codelab_lang' => 'python',
            'assignsubmission_codelab_testfile' => 'print(1)',
        ];
        $this->assertArrayHasKey('assignsubmission_codelab_testfile', $plugin->settings_validation($data, []));
        $data['assignsubmission_codelab_lang'] = 'mysql';
        $this->assertSame([], $plugin->settings_validation($data, []));
    }
}
