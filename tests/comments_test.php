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

use assignsubmission_codelab\local\comments;
use mod_assign_test_generator;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');

/**
 * Tests of the comments of a teacher on the lines of a project: the rules, the web services and what a student sees.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assignsubmission_codelab\local\comments
 * @covers     \assignsubmission_codelab\external\add_comment
 * @covers     \assignsubmission_codelab\external\delete_comment
 * @covers     \assignsubmission_codelab\external\list_comments
 */
final class comments_test extends \advanced_testcase {
    use mod_assign_test_generator;

    /**
     * An assignment with a submitted project of two files.
     *
     * @param array $settings more settings of the assignment
     * @return array the assign object, the student, the teacher, the plugin and the submission
     */
    private function setup_project(array $settings = []): array {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $assign = $this->create_instance($course, $settings + [
            'assignsubmission_codelab_enabled' => 1,
            'assignsubmission_codelab_lang' => 'python',
            'assignsubmission_codelab_maxfiles' => 3,
            'grade' => 100,
        ]);
        $this->setUser($student->id);
        $submission = $assign->get_user_submission($student->id, true);
        $plugin = $assign->get_submission_plugin_by_type('codelab');
        $plugin->save($submission, (object) [
            \assign_submission_codelab::FIELD => json_encode([
                ['name' => 'main.py', 'text' => "a = 1\nb = 2\n"],
                ['name' => 'util.py', 'text' => 'x = 1'],
            ]),
        ]);
        return [$assign, $student, $teacher, $plugin, $submission];
    }

    /**
     * A comment is added, listed by file and line, and deleted.
     */
    public function test_add_list_delete(): void {
        [$assign, , $teacher, , $submission] = $this->setup_project();
        $id2 = comments::add($assign->get_instance()->id, $submission->id, 'main.py', 2, 'Second', $teacher->id);
        $id1 = comments::add($assign->get_instance()->id, $submission->id, 'main.py', 1, '  First  ', $teacher->id);

        $list = comments::get_list($submission->id);
        $this->assertSame([$id1, $id2], array_column($list, 'id'));
        $this->assertSame('First', $list[0]['comment']);
        $this->assertSame(2, comments::count($submission->id));

        $this->assertTrue(comments::delete($submission->id, $id1));
        $this->assertSame(1, comments::count($submission->id));
        // A comment of another submission is not deleted.
        comments::delete($submission->id + 100, $id2);
        $this->assertSame(1, comments::count($submission->id));
    }

    /**
     * The text, the line and the number of comments are limited.
     */
    public function test_limits(): void {
        [$assign, , $teacher, , $submission] = $this->setup_project();
        $assignid = $assign->get_instance()->id;
        foreach (
            [
                ['main.py', 1, '   '],
                ['main.py', 1, str_repeat('x', comments::MAX_LENGTH + 1)],
                ['main.py', 0, 'Zero'],
                ['', 1, 'No file'],
            ] as [$file, $line, $text]
        ) {
            try {
                comments::add($assignid, $submission->id, $file, $line, $text, $teacher->id);
                $this->fail('A comment that is not allowed was added.');
            } catch (\moodle_exception $e) {
                $this->assertStringStartsWith('error', $e->errorcode);
            }
        }
        $this->assertSame(0, comments::count($submission->id));

        for ($i = 1; $i <= comments::MAX_COMMENTS; $i++) {
            comments::add($assignid, $submission->id, 'main.py', $i, 'c' . $i, $teacher->id);
        }
        $this->expectException(\moodle_exception::class);
        comments::add($assignid, $submission->id, 'main.py', 1, 'One too many', $teacher->id);
    }

    /**
     * A comment is plain text: tags are removed.
     */
    public function test_text_is_cleaned(): void {
        [$assign, , $teacher, , $submission] = $this->setup_project();
        $text = '<b>Bold</b><script>alert(1)</script>';
        comments::add($assign->get_instance()->id, $submission->id, 'main.py', 1, $text, $teacher->id);
        $text = comments::get_list($submission->id)[0]['comment'];
        $this->assertStringNotContainsString('<', $text);
    }

    /**
     * A student reads the comments only after a teacher graded, and, with a marking workflow, after the release.
     *
     * @dataProvider visibility_provider
     * @param bool $graded
     * @param bool $workflow
     * @param string $state
     * @param bool $expected
     */
    public function test_visible_to_student(bool $graded, bool $workflow, string $state, bool $expected): void {
        $this->assertSame($expected, comments::visible_to_student($graded, $workflow, $state));
    }

    /**
     * Cases of visibility.
     *
     * @return array
     */
    public static function visibility_provider(): array {
        return [
            'not graded' => [false, false, '', false],
            'graded' => [true, false, '', true],
            'graded, workflow, not released' => [true, true, 'readyforrelease', false],
            'graded, workflow, released' => [true, true, 'released', true],
            'not graded, workflow released' => [false, true, 'released', false],
        ];
    }

    /**
     * The web services work for a teacher with the right to grade and for nobody else.
     */
    public function test_services(): void {
        [$assign, $student, $teacher, $plugin] = $this->setup_project();
        $cmid = $assign->get_course_module()->id;

        $this->setUser($teacher->id);
        $result = external\add_comment::execute($cmid, $student->id, 'main.py', 2, 'Name it better');
        $this->assertCount(1, $result['comments']);
        $this->assertSame('main.py', $result['comments'][0]['filename']);
        $this->assertSame(fullname($teacher), $result['comments'][0]['teacher']);
        $commentid = $result['comments'][0]['id'];

        // The file must be one of the project.
        try {
            external\add_comment::execute($cmid, $student->id, 'other.py', 1, 'No such file');
            $this->fail('A comment on a file that is not in the project was added.');
        } catch (\moodle_exception $e) {
            $this->assertSame('errorcommentline', $e->errorcode);
        }

        $this->assertCount(1, external\list_comments::execute($cmid, $student->id)['comments']);

        // A student may not write, list or delete.
        $this->setUser($student->id);
        foreach (
            [
                fn() => external\add_comment::execute($cmid, $student->id, 'main.py', 1, 'Mine'),
                fn() => external\list_comments::execute($cmid, $student->id),
                fn() => external\delete_comment::execute($cmid, $student->id, $commentid),
            ] as $call
        ) {
            try {
                $call();
                $this->fail('A student used a service of the teacher.');
            } catch (\required_capability_exception $e) {
                $this->assertSame('nopermissions', $e->errorcode);
            }
        }

        $this->setUser($teacher->id);
        $this->assertSame([], external\delete_comment::execute($cmid, $student->id, $commentid)['comments']);
    }

    /**
     * The view gives the editor the comments to the teacher always, and to the student only after a grade of a teacher
     * (the grade from the tests does not count).
     */
    public function test_view_shows_comments_by_role(): void {
        global $PAGE;
        [$assign, $student, $teacher, $plugin, $submission] = $this->setup_project();
        comments::add($assign->get_instance()->id, $submission->id, 'main.py', 1, 'Good start', $teacher->id);
        $method = new \ReflectionMethod($plugin, 'comments_of_viewer');
        $method->setAccessible(true);

        $this->setUser($teacher->id);
        $seen = $method->invoke($plugin, $submission);
        $this->assertTrue($seen['canedit']);
        $this->assertCount(1, $seen['comments']);

        $this->setUser($student->id);
        $seen = $method->invoke($plugin, $submission);
        $this->assertFalse($seen['canedit']);
        $this->assertSame([], $seen['comments']);

        // The grade from the tests (no teacher) does not show the comments.
        $grade = $assign->get_user_grade($student->id, true);
        $grade->grade = 50;
        $grade->grader = -1;
        $assign->update_grade($grade);
        $this->assertSame([], $method->invoke($plugin, $submission)['comments']);

        // A teacher graded.
        $grade->grader = $teacher->id;
        $assign->update_grade($grade);
        $this->assertCount(1, $method->invoke($plugin, $submission)['comments']);

        // Another student never sees them.
        $other = $this->getDataGenerator()->create_and_enrol($assign->get_course(), 'student');
        $this->setUser($other->id);
        $this->assertSame([], $method->invoke($plugin, $submission)['comments']);
    }

    /**
     * In the view of a submission the teacher always runs the program, the student only when the assignment allows it.
     */
    public function test_view_runs_by_role(): void {
        [, $student, $teacher, $plugin] = $this->setup_project();
        $method = new \ReflectionMethod($plugin, 'viewer_runs');
        $method->setAccessible(true);
        foreach ([0, 1] as $allowed) {
            $plugin->set_config('allowrun', $allowed);
            $this->setUser($teacher->id);
            $this->assertTrue($method->invoke($plugin));
            $this->setUser($student->id);
            $this->assertSame((bool) $allowed, $method->invoke($plugin));
        }
    }

    /**
     * The summary of the submission lists the comments to a student after the grade, and only counts them for a teacher.
     */
    public function test_summary_lists_comments(): void {
        [$assign, $student, $teacher, $plugin, $submission] = $this->setup_project();
        comments::add($assign->get_instance()->id, $submission->id, 'main.py', 2, 'Check this & that', $teacher->id);
        $grade = $assign->get_user_grade($student->id, true);
        $grade->grade = 80;
        $grade->grader = $teacher->id;
        $assign->update_grade($grade);
        $showlink = false;

        $this->setUser($student->id);
        $summary = $plugin->view_summary($submission, $showlink);
        $this->assertStringContainsString('main.py, line 2', $summary);
        $this->assertStringContainsString('Check this &amp; that', $summary);

        $this->setUser($teacher->id);
        $summary = $plugin->view_summary($submission, $showlink);
        $this->assertStringContainsString('1 comment(s)', $summary);
        $this->assertStringNotContainsString('Check', $summary);
    }

    /**
     * With a marking workflow the student reads the comments only after the grade is released.
     */
    public function test_marking_workflow(): void {
        [$assign, $student, $teacher, $plugin, $submission] = $this->setup_project(['markingworkflow' => 1]);
        comments::add($assign->get_instance()->id, $submission->id, 'main.py', 1, 'Workflow', $teacher->id);
        $grade = $assign->get_user_grade($student->id, true);
        $grade->grade = 60;
        $grade->grader = $teacher->id;
        $assign->update_grade($grade);
        $method = new \ReflectionMethod($plugin, 'comments_of_viewer');
        $method->setAccessible(true);
        $this->setUser($student->id);

        foreach (['inmarking', 'readyforrelease', 'released'] as $state) {
            $flags = $assign->get_user_flags($student->id, true);
            $flags->workflowstate = $state;
            $assign->update_user_flags($flags);
            $count = count($method->invoke($plugin, $submission)['comments']);
            $this->assertSame($state === 'released' ? 1 : 0, $count, $state);
        }
    }

    /**
     * A new attempt copies the files but not the comments, and the student does not see the comments of the old
     * attempt on the new one.
     */
    public function test_new_attempt_starts_without_comments(): void {
        [$assign, $student, $teacher, $plugin, $submission] = $this->setup_project([
            'attemptreopenmethod' => ASSIGN_ATTEMPT_REOPEN_METHOD_MANUAL,
            'maxattempts' => -1,
        ]);
        comments::add($assign->get_instance()->id, $submission->id, 'main.py', 1, 'First attempt', $teacher->id);
        $grade = $assign->get_user_grade($student->id, true);
        $grade->grade = 50;
        $grade->grader = $teacher->id;
        $assign->update_grade($grade);

        $this->setUser($student->id);
        $second = $assign->get_user_submission($student->id, true, 1);
        $this->assertNotEquals($submission->id, $second->id);
        $this->assertTrue($plugin->copy_submission($submission, $second));
        $this->assertCount(2, $plugin->get_project_files($second->id));
        $this->assertSame(0, comments::count($second->id));

        $method = new \ReflectionMethod($plugin, 'comments_of_viewer');
        $method->setAccessible(true);
        $this->assertSame([], $method->invoke($plugin, $second)['comments']);
        // The comments of the first attempt are still there for the teacher.
        $this->assertSame(1, comments::count($submission->id));
    }

    /**
     * Removing the submission or the assignment removes the comments.
     */
    public function test_removed_with_the_submission(): void {
        [$assign, , $teacher, $plugin, $submission] = $this->setup_project();
        comments::add($assign->get_instance()->id, $submission->id, 'main.py', 1, 'Gone soon', $teacher->id);
        $plugin->remove($submission);
        $this->assertSame(0, comments::count($submission->id));
    }
}
