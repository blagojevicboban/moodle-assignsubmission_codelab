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

use mod_assign_test_generator;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/assign/tests/generator.php');

/**
 * Tests of the report of similar projects: which projects a teacher sees in it.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assignsubmission_codelab\local\similarity_report
 * @covers     \assign_submission_codelab
 */
final class similarity_report_test extends \advanced_testcase {
    use mod_assign_test_generator;

    /** @var string A program that is long enough to compare. */
    const CODE = "def mean(xs):\n    total = 0\n    for x in xs:\n        total += x\n"
        . "    return total / len(xs)\n\nprint(mean([1, 2]))\n";

    /**
     * An assignment in Python with three students, and a teacher who is logged in.
     *
     * @param array $settings more settings of the assignment
     * @param string $role role of the teacher
     * @return array the assign object, the plugin, the three students and the teacher
     */
    private function setup_class(array $settings = [], string $role = 'editingteacher'): array {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $students = [];
        foreach (['Ana', 'Marko', 'Jovan'] as $name) {
            $students[] = $generator->create_and_enrol($course, 'student', ['firstname' => $name, 'lastname' => 'Test']);
        }
        $teacher = $generator->create_and_enrol($course, $role);
        $assign = $this->create_instance($course, $settings + [
            'assignsubmission_codelab_enabled' => 1,
            'assignsubmission_codelab_lang' => 'python',
            'assignsubmission_codelab_maxfiles' => 3,
        ]);
        $this->setUser($teacher);
        return [$assign, $assign->get_submission_plugin_by_type('codelab'), $students, $teacher];
    }

    /**
     * Save a project as the last submission of a student.
     *
     * @param \assign $assign
     * @param \stdClass $submission
     * @param string $code
     * @return int the submission
     */
    private function save(\assign $assign, \stdClass $submission, string $code): int {
        global $DB;
        $DB->set_field('assign_submission', 'status', ASSIGN_SUBMISSION_STATUS_SUBMITTED, ['id' => $submission->id]);
        $assign->get_submission_plugin_by_type('codelab')->save($submission, (object) [
            \assign_submission_codelab::FIELD => json_encode([['name' => 'main.py', 'text' => $code]]),
        ]);
        return (int) $submission->id;
    }

    /**
     * Two copies make a pair, a short program is left out, and the page of the pair marks the lines.
     */
    public function test_pairs_and_pair(): void {
        [$assign, $plugin, $students] = $this->setup_class();
        $first = $this->save($assign, $assign->get_user_submission($students[0]->id, true), self::CODE);
        $second = $this->save(
            $assign,
            $assign->get_user_submission($students[1]->id, true),
            "# <b>mine</b>\n" . str_replace('total', 'sum', self::CODE)
        );
        $this->save($assign, $assign->get_user_submission($students[2]->id, true), 'print(1)');
        $report = new similarity_report($assign, $plugin);

        $context = $report->pairs_context(75);
        $this->assertCount(1, $context['pairs']);
        $this->assertSame(100, $context['pairs'][0]['percent']);
        $names = [$context['pairs'][0]['first']['name'], $context['pairs'][0]['second']['name']];
        $this->assertEqualsCanonicalizing(['Ana Test', 'Marko Test'], $names);
        $this->assertSame('Projects compared: 2.', $context['compared']);
        $this->assertStringContainsString('1', $context['short']);

        $pair = $report->pair_context($first, $second, 75);
        $lines = $pair['sides'][1]['files'][0]['lines'];
        $this->assertFalse($lines[0]['match']);
        $this->assertTrue($lines[1]['match']);
        $this->assertStringContainsString('100%', $lines[1]['label']);

        global $OUTPUT;
        $html = $OUTPUT->render_from_template('assignsubmission_codelab/similarity_pair', $pair);
        $this->assertStringContainsString('&lt;b&gt;mine', $html);
        $this->assertStringNotContainsString('<b>mine', $html);
    }

    /**
     * With blind marking neither the names nor the ids of the users are in the report.
     */
    public function test_blind_marking(): void {
        [$assign, $plugin, $students] = $this->setup_class(['blindmarking' => 1], 'teacher');
        foreach ([0, 1] as $i) {
            $this->save($assign, $assign->get_user_submission($students[$i]->id, true), self::CODE);
        }
        $pairs = (new similarity_report($assign, $plugin))->pairs_context(75)['pairs'];
        $this->assertCount(1, $pairs);
        foreach (['first', 'second'] as $side) {
            $this->assertStringStartsWith('Participant ', $pairs[0][$side]['name']);
            $this->assertStringNotContainsString('Test', $pairs[0][$side]['name']);
            $this->assertStringContainsString('blindid=', $pairs[0][$side]['url']);
            $this->assertStringNotContainsString('userid=', $pairs[0][$side]['url']);
        }
    }

    /**
     * With separate groups a teacher sees the projects of the own group only, also when the address names another one.
     */
    public function test_separate_groups(): void {
        [$assign, $plugin, $students, $teacher] = $this->setup_class(['groupmode' => SEPARATEGROUPS], 'teacher');
        $courseid = $assign->get_course()->id;
        $group = $this->getDataGenerator()->create_group(['courseid' => $courseid]);
        $other = $this->getDataGenerator()->create_group(['courseid' => $courseid]);
        foreach ([[$group, $students[0]], [$group, $students[1]], [$other, $students[2]], [$group, $teacher]] as [$in, $user]) {
            groups_add_member($in, $user);
        }
        $ids = [];
        foreach ($students as $student) {
            $ids[] = $this->save($assign, $assign->get_user_submission($student->id, true), self::CODE);
        }
        $report = new similarity_report($assign, $plugin, $group->id);
        $this->assertEqualsCanonicalizing([$ids[0], $ids[1]], array_keys($report->projects()));
        $this->assertSame([], (new similarity_report($assign, $plugin, $other->id))->projects());
        $this->assertSame([], (new similarity_report($assign, $plugin, 0))->projects());

        $this->expectException(\moodle_exception::class);
        $report->pair_context($ids[0], $ids[2], 75);
    }

    /**
     * A team has one project, with the name of the team.
     */
    public function test_teams(): void {
        [$assign, $plugin, $students] = $this->setup_class(['teamsubmission' => 1]);
        $courseid = $assign->get_course()->id;
        $red = $this->getDataGenerator()->create_group(['courseid' => $courseid, 'name' => 'Red']);
        $blue = $this->getDataGenerator()->create_group(['courseid' => $courseid, 'name' => 'Blue']);
        groups_add_member($red, $students[0]);
        groups_add_member($red, $students[1]);
        groups_add_member($blue, $students[2]);
        $this->save($assign, $assign->get_group_submission($students[0]->id, $red->id, true), self::CODE);
        $this->save($assign, $assign->get_group_submission($students[2]->id, $blue->id, true), self::CODE);
        $projects = (new similarity_report($assign, $plugin))->projects();
        $this->assertEqualsCanonicalizing(['Red', 'Blue'], array_column($projects, 'name'));
    }

    /**
     * A student cannot open the report and gets no link to it.
     */
    public function test_student_has_no_report(): void {
        [$assign, $plugin, $students] = $this->setup_class();
        $this->assertStringContainsString('pluginaction=similarity', $plugin->view_header());
        $this->setUser($students[0]);
        $this->assertSame('', $plugin->view_header());
        $this->expectException(\required_capability_exception::class);
        $plugin->view_page('similarity');
    }

    /**
     * The page of the report as the teacher opens it, with the link to the pair and the chosen level.
     */
    public function test_page(): void {
        global $PAGE;
        [$assign, $plugin, $students] = $this->setup_class();
        $first = $this->save($assign, $assign->get_user_submission($students[0]->id, true), self::CODE);
        $second = $this->save($assign, $assign->get_user_submission($students[1]->id, true), self::CODE);
        $PAGE->set_url(similarity_report::url($assign));
        $this->assertSame('', $plugin->view_page('other'));
        $_GET['level'] = 90;
        $html = $plugin->view_page('similarity');
        $this->assertStringContainsString('data-region="similarity-report"', $html);
        $this->assertMatchesRegularExpression('/(first|second)=' . $first . '\D/', $html);
        $this->assertMatchesRegularExpression('/(first|second)=' . $second . '\D/', $html);
        $this->assertStringContainsString('level=90', $html);
        unset($_GET['level']);
    }

    /**
     * The teacher sees what changed in the starting files, the student does not get that box.
     */
    public function test_starter_changes(): void {
        $starter = [
            ['name' => 'main.py', 'text' => "x = 1\n"],
            ['name' => 'old.py', 'text' => 'y'],
            ['name' => 'same.py', 'text' => 'z'],
        ];
        $after = [['name' => 'main.py', 'text' => 'x = 2'], ['name' => 'same.py', 'text' => "z\n"], ['name' => '7', 'text' => 'n']];
        $this->assertSame(
            ['main.py' => 'changed', 'old.py' => 'deleted', 'same.py' => 'same', '7' => 'new'],
            array_column(project::changes($starter, $after), 'state', 'name')
        );
        $signs = fn(array $before, array $after) => array_map(
            fn($line) => $line['sign'] . $line['before'] . ':' . $line['after'] . $line['text'],
            project::line_changes($before, $after)
        );
        $this->assertSame(
            ['1:1a', '-2:b', '+:2x', '3:3c', '+:4y', '4:5d'],
            $signs(['a', 'b', 'c', 'd'], ['a', 'x', 'c', 'y', 'd'])
        );
        $this->assertSame(['1:1a', '-2:a'], $signs(['a', 'a'], ['a']));
        $this->assertSame(['+:1a'], $signs([], ['a']));
        $this->assertSame([], $signs([], []));
        // Too large to compare: all old lines, then all new lines, none is lost.
        $large = $signs(array_map(fn($i) => "a$i", range(1, 1100)), array_map(fn($i) => "b$i", range(1, 1000)));
        $this->assertCount(2100, $large);
        $this->assertSame(['-1100:a1100', '+:1b1'], array_slice($large, 1099, 2));

        [$assign, $plugin, $students] = $this->setup_class(['assignsubmission_codelab_starter' => json_encode($starter)]);
        $submission = $assign->get_user_submission($students[0]->id, true);
        $this->save($assign, $submission, self::CODE);
        $this->assertStringContainsString('data-state="deleted"', $plugin->view($submission));
        $this->setUser($students[0]);
        $this->assertStringNotContainsString('data-state=', $plugin->view($submission));
    }

    /**
     * The student sees the result of the tests only when the assignment says so; the teacher always does.
     */
    public function test_result_hidden_from_student(): void {
        [$assign, $plugin, $students] = $this->setup_class([
            'assignsubmission_codelab_tests' => "1\n===\n1",
            'assignsubmission_codelab_showresults' => 0,
        ]);
        $submission = $assign->get_user_submission($students[0]->id, true);
        $this->save($assign, $submission, self::CODE);
        $files = $plugin->get_project_files($submission->id);
        $plugin->save_test_result($submission->id, $plugin->test_hash($files), 1, 1);
        $more = false;
        $this->assertStringContainsString('Tests: 1 of 1 passed', $plugin->view_summary($submission, $more));
        $this->setUser($students[0]);
        $this->assertStringNotContainsString('Tests:', $plugin->view_summary($submission, $more));
        $this->assertStringNotContainsString('Tests:', $plugin->view($submission));
        $plugin->set_config('showresults', 1);
        $this->assertStringContainsString('Tests: 1 of 1 passed', $plugin->view_summary($submission, $more));
    }
}
