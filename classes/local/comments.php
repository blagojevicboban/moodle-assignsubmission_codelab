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

use tiny_codelab\local\languages;

/**
 * The comments of a teacher on the lines of a project: add, delete, list and count. The rights are checked by the
 * callers (web services and the view of the submission).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class comments {
    /** The most comments of one submission. */
    const MAX_COMMENTS = 50;

    /** The most characters of a comment. */
    const MAX_LENGTH = 1000;

    /** The table of the comments. */
    const TABLE = 'assignsubmission_codelab_comment';

    /**
     * Add a comment.
     *
     * @param int $assignmentid
     * @param int $submissionid
     * @param string $filename a file of the project
     * @param int $line the line, from 1
     * @param string $text plain text
     * @param int $userid the teacher
     * @return int the id of the comment
     * @throws \moodle_exception when the text is empty or too long, the line is not a line, or there are too many comments
     */
    public static function add(
        int $assignmentid,
        int $submissionid,
        string $filename,
        int $line,
        string $text,
        int $userid
    ): int {
        global $DB;
        $text = trim(clean_param($text, PARAM_TEXT));
        if ($text === '') {
            throw new \moodle_exception('errorcommentempty', 'assignsubmission_codelab');
        }
        if (\core_text::strlen($text) > self::MAX_LENGTH) {
            throw new \moodle_exception('errorcommenttoolong', 'assignsubmission_codelab', '', self::MAX_LENGTH);
        }
        if ($line < 1 || $line > 99999 || $filename === '' || \core_text::strlen($filename) > languages::MAX_PATH) {
            throw new \moodle_exception('errorcommentline', 'assignsubmission_codelab');
        }
        if (self::count($submissionid) >= self::MAX_COMMENTS) {
            throw new \moodle_exception('errorcommenttoomany', 'assignsubmission_codelab', '', self::MAX_COMMENTS);
        }
        return (int) $DB->insert_record(self::TABLE, (object) [
            'assignment' => $assignmentid,
            'submission' => $submissionid,
            'filename' => $filename,
            'line' => $line,
            'comment' => $text,
            'userid' => $userid,
            'timecreated' => time(),
        ]);
    }

    /**
     * Delete a comment of a submission.
     *
     * @param int $submissionid
     * @param int $commentid
     * @return bool whether a comment was deleted
     */
    public static function delete(int $submissionid, int $commentid): bool {
        global $DB;
        return $DB->delete_records(self::TABLE, ['id' => $commentid, 'submission' => $submissionid]);
    }

    /**
     * The comments of a submission, by file, line and time.
     *
     * @param int $submissionid
     * @return array list of ['id', 'filename', 'line', 'comment', 'userid', 'timecreated']
     */
    public static function get_list(int $submissionid): array {
        global $DB;
        $records = $DB->get_records(self::TABLE, ['submission' => $submissionid], 'filename, line, id');
        $list = [];
        foreach ($records as $record) {
            $list[] = [
                'id' => (int) $record->id,
                'filename' => (string) $record->filename,
                'line' => (int) $record->line,
                'comment' => (string) $record->comment,
                'userid' => (int) $record->userid,
                'timecreated' => (int) $record->timecreated,
            ];
        }
        return $list;
    }

    /**
     * The number of comments of a submission.
     *
     * @param int $submissionid
     * @return int
     */
    public static function count(int $submissionid): int {
        global $DB;
        return $DB->count_records(self::TABLE, ['submission' => $submissionid]);
    }

    /**
     * Delete the comments of one submission.
     *
     * @param int $submissionid
     * @return void
     */
    public static function delete_for_submission(int $submissionid): void {
        global $DB;
        $DB->delete_records(self::TABLE, ['submission' => $submissionid]);
    }

    /**
     * Delete the comments of every submission of an assignment.
     *
     * @param int $assignmentid
     * @return void
     */
    public static function delete_for_assignment(int $assignmentid): void {
        global $DB;
        $DB->delete_records(self::TABLE, ['assignment' => $assignmentid]);
    }

    /**
     * Whether a student may read the comments: only after a teacher graded the submission (and, with a marking
     * workflow, after the grade is released).
     *
     * @param bool $graded a teacher gave a grade
     * @param bool $workflow the assignment has a marking workflow
     * @param string $state the marking workflow state of the student ('' when none)
     * @return bool
     */
    public static function visible_to_student(bool $graded, bool $workflow, string $state): bool {
        if (!$graded) {
            return false;
        }
        return !$workflow || $state === 'released';
    }
}
