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

use moodle_url;

/**
 * The report of similar projects of an assignment, for the teacher: which projects are compared and what the page shows.
 *
 * Only the projects the teacher may see are compared: the participants of the chosen group, or those allocated to the
 * marker. With blind marking the students have no names here either.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class similarity_report {
    /** The choices of the least similarity, in percents. */
    const LEVELS = [50, 60, 75, 90];

    /** The least similarity when the teacher has not chosen. */
    const LEVEL = 75;

    /** The most matching parts of a pair in the table; the page of the pair shows all. */
    const TABLE_PARTS = 5;

    /** @var array|null submission id => ['name', 'status', 'userid', 'lang', 'files'] */
    private ?array $projects = null;

    /** @var array language => hashes of the starting files */
    private array $starterhashes = [];

    /**
     * The report of an assignment.
     *
     * @param \assign $assign
     * @param \assign_submission_codelab $plugin
     * @param int $groupid the chosen group, 0 for all participants
     */
    public function __construct(
        /** @var \assign the assignment */
        private \assign $assign,
        /** @var \assign_submission_codelab the plugin in the assignment */
        private \assign_submission_codelab $plugin,
        /** @var int the chosen group */
        private int $groupid = 0
    ) {
    }

    /**
     * The address of the report or of a pair.
     *
     * @param \assign $assign
     * @param array $params more parameters
     * @return moodle_url
     */
    public static function url(\assign $assign, array $params = []): moodle_url {
        return new moodle_url('/mod/assign/view.php', [
            'id' => $assign->get_course_module()->id,
            'action' => 'viewpluginpage',
            'pluginsubtype' => 'assignsubmission',
            'plugin' => 'codelab',
            'pluginaction' => 'similarity',
        ] + $params);
    }

    /**
     * The last submissions with a project, of the participants the teacher may see; of a team there is one.
     *
     * @return array submission id => ['name', 'status', 'userid', 'lang', 'files']
     */
    public function projects(): array {
        global $DB;
        if ($this->projects !== null) {
            return $this->projects;
        }
        $this->projects = [];
        $cm = $this->assign->get_course_module();
        if (!groups_group_visible($this->groupid, $this->assign->get_course(), $cm)) {
            return $this->projects;
        }
        $team = !empty($this->assign->get_instance()->teamsubmission);
        $records = $DB->get_records_sql(
            "SELECT s.id, s.userid, s.groupid, s.status, c.lang
               FROM {assign_submission} s
               JOIN {assignsubmission_codelab} c ON c.submission = s.id
              WHERE s.assignment = :assignment AND s.latest = 1 AND c.filecount > 0",
            ['assignment' => $this->assign->get_instance()->id]
        );
        $byowner = [];
        foreach ($records as $record) {
            // A team has a submission with no user, a student has one with no team.
            if ($team === empty($record->userid)) {
                $byowner[$team ? $record->groupid : $record->userid] = $record;
            }
        }
        foreach ($this->assign->list_participants($this->groupid, false) as $user) {
            $group = $team ? $this->assign->get_submission_group($user->id) : false;
            $owner = $team ? ($group ? $group->id : 0) : $user->id;
            $record = $byowner[$owner] ?? null;
            if (!$record || isset($this->projects[$record->id])) {
                continue;
            }
            $name = $this->assign->fullname($user);
            if ($team) {
                $name = $group ? format_string($group->name, true, ['context' => $this->assign->get_context()])
                    : get_string('defaultteam', 'assign');
            }
            $this->projects[$record->id] = [
                'name' => $name,
                'status' => $record->status,
                'userid' => (int) $user->id,
                'lang' => $record->lang,
                'files' => $this->plugin->get_project_files($record->id),
            ];
        }
        return $this->projects;
    }

    /**
     * The fingerprints of a project, without the starting files.
     *
     * @param array $project
     * @return array see similarity::prints
     */
    private function prints(array $project): array {
        $lang = $project['lang'];
        $this->starterhashes[$lang] ??= similarity::starter_hashes($this->plugin->get_starter_files(), $lang);
        return similarity::prints($project['files'], $lang, $this->starterhashes[$lang]);
    }

    /**
     * What the page shows of a project: the name, a link to its grading page and the state when it is not submitted.
     *
     * @param array $project
     * @return array ['name', 'url', 'state']
     */
    private function describe(array $project): array {
        // The number of a user would tell who it is, so with blind marking the link has the number of the participant.
        $who = $this->assign->is_blind_marking()
            ? ['blindid' => $this->assign->get_uniqueid_for_user($project['userid'])] : ['userid' => $project['userid']];
        $cmid = $this->assign->get_course_module()->id;
        $url = new moodle_url('/mod/assign/view.php', ['id' => $cmid, 'action' => 'grader'] + $who);
        return [
            'name' => $project['name'],
            'url' => $url->out(false),
            'state' => $project['status'] === ASSIGN_SUBMISSION_STATUS_SUBMITTED ? ''
                : get_string('submissionstatus_' . $project['status'], 'assign'),
        ];
    }

    /**
     * Where a matching part is, as text.
     *
     * @param array $place ['file', 'from', 'to']
     * @return string
     */
    private static function where(array $place): string {
        if ($place['from'] === $place['to']) {
            $a = (object) ['file' => $place['file'], 'line' => $place['from']];
            return get_string('commentwhere', 'assignsubmission_codelab', $a);
        }
        return get_string('similaritywhere', 'assignsubmission_codelab', (object) $place);
    }

    /**
     * The table of similar pairs.
     *
     * @param int $level the least similarity in percents
     * @return array the context of the template similarity_report
     */
    public function pairs_context(int $level): array {
        $projects = $this->projects();
        $bylang = [];
        $short = 0;
        foreach ($projects as $id => $project) {
            $prints = $this->prints($project);
            if ($prints['fp']) {
                $bylang[$project['lang']][$id] = $prints;
            } else {
                $short++;
            }
        }
        // Projects in different languages are not compared (the teacher changed the language of the assignment).
        $pairs = [];
        foreach ($bylang as $prints) {
            $pairs = array_merge($pairs, similarity::find_pairs($prints, $level / 100));
        }
        usort($pairs, fn($x, $y) => $y['percent'] <=> $x['percent']);
        $found = count($pairs);
        $rows = [];
        foreach (array_slice($pairs, 0, similarity::MAX_PAIRS) as $pair) {
            $parts = [];
            foreach (array_slice($pair['parts'], 0, self::TABLE_PARTS) as $part) {
                $parts[] = ['a' => self::where($part['a']), 'b' => self::where($part['b']), 'percent' => $part['percent']];
            }
            $rows[] = [
                'percent' => $pair['percent'],
                'first' => $this->describe($projects[$pair['a']]),
                'second' => $this->describe($projects[$pair['b']]),
                'parts' => $parts,
                'compareurl' => self::url($this->assign, [
                    'first' => $pair['a'], 'second' => $pair['b'], 'group' => $this->groupid, 'level' => $level,
                ])->out(false),
            ];
        }
        return [
            'compared' => get_string('similaritycompared', 'assignsubmission_codelab', count($projects) - $short),
            'short' => $short ? get_string('similarityshort', 'assignsubmission_codelab', $short) : '',
            'haspairs' => (bool) $rows,
            'none' => get_string('similaritynone', 'assignsubmission_codelab', $level),
            'pairs' => $rows,
            'limited' => $found > count($rows)
                ? get_string('similaritylimited', 'assignsubmission_codelab', (object) ['shown' => count($rows), 'found' => $found])
                : '',
        ];
    }

    /**
     * Two projects side by side, with their matching parts marked.
     *
     * @param int $first submission id
     * @param int $second submission id
     * @param int $level the level of the report to go back to
     * @return array the context of the template similarity_pair
     * @throws \moodle_exception when the teacher may not see one of them
     */
    public function pair_context(int $first, int $second, int $level): array {
        $projects = $this->projects();
        if (!isset($projects[$first], $projects[$second]) || $first === $second) {
            throw new \moodle_exception('errornosubmission', 'assignsubmission_codelab');
        }
        $pair = similarity::compare($this->prints($projects[$first]), $this->prints($projects[$second]))
            ?? ['percent' => 0, 'parts' => []];
        $side = fn(int $id, string $key) => $this->describe($projects[$id])
            + ['files' => self::marked_files($projects[$id]['files'], $pair['parts'], $key)];
        return [
            'backurl' => self::url($this->assign, ['group' => $this->groupid, 'level' => $level])->out(false),
            'score' => get_string('similarityscore', 'assignsubmission_codelab', $pair['percent']),
            'hasparts' => (bool) $pair['parts'],
            'sides' => [$side($first, 'a'), $side($second, 'b')],
        ];
    }

    /**
     * The files of a project as lines, those of matching parts with the numbers of the parts.
     *
     * @param array $files list of ['name', 'text']
     * @param array $parts the parts of similarity::compare
     * @param string $side a or b
     * @return array list of ['name', 'lines' => list of ['number', 'text', 'match', 'colour', 'label']]
     */
    public static function marked_files(array $files, array $parts, string $side): array {
        $out = [];
        foreach ($files as $file) {
            $labels = [];
            $colours = [];
            foreach ($parts as $i => $part) {
                $place = $part[$side];
                if ($place['file'] !== $file['name']) {
                    continue;
                }
                $labels[$place['from']][] = get_string('similaritypart', 'assignsubmission_codelab', (object) [
                    'number' => $i + 1, 'percent' => $part['percent'],
                ]);
                for ($line = $place['from']; $line <= $place['to']; $line++) {
                    // The larger part comes first and keeps the line.
                    $colours[$line] ??= $i % 4 + 1;
                }
            }
            $lines = [];
            foreach (explode("\n", rtrim(str_replace("\r\n", "\n", $file['text']))) as $i => $text) {
                $lines[] = [
                    'number' => $i + 1,
                    'text' => $text,
                    'match' => isset($colours[$i + 1]),
                    'colour' => $colours[$i + 1] ?? 0,
                    'label' => implode(', ', $labels[$i + 1] ?? []),
                ];
            }
            $out[] = ['name' => $file['name'], 'lines' => $lines];
        }
        return $out;
    }
}
