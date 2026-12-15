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

/**
 * Restore of the CodeLab assignment submissions.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Restore of the project of a submission: the record and the files.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_assignsubmission_codelab_subplugin extends restore_subplugin {
    /**
     * Returns the paths of the subplugin in the backup of a submission.
     *
     * @return restore_path_element[]
     */
    protected function define_submission_subplugin_structure() {
        $elename = $this->get_namefor('submission');
        $elepath = $this->get_pathfor('/submission_codelab');
        return [
            new restore_path_element($elename, $elepath),
            new restore_path_element($this->get_namefor('comment'), $this->get_pathfor('/codelab_comments/codelab_comment')),
        ];
    }

    /**
     * Restore the record of a project and its files.
     *
     * @param array|stdClass $data
     * @return void
     */
    public function process_assignsubmission_codelab_submission($data) {
        global $DB;
        $data = (object) $data;
        $data->assignment = $this->get_new_parentid('assign');
        $oldsubmissionid = $data->submission;
        $data->submission = $this->get_mappingid('submission', $data->submission);
        $DB->insert_record('assignsubmission_codelab', $data);
        $this->add_related_files('assignsubmission_codelab', 'submission_files', 'submission', null, $oldsubmissionid);
    }

    /**
     * Restore a comment of a teacher on a line of the project.
     *
     * @param array|stdClass $data
     * @return void
     */
    public function process_assignsubmission_codelab_comment($data) {
        global $DB;
        $data = (object) $data;
        unset($data->id);
        $data->assignment = $this->get_new_parentid('assign');
        $data->submission = $this->get_mappingid('submission', $data->submission);
        $data->userid = $this->get_mappingid('user', $data->userid, 0);
        $DB->insert_record('assignsubmission_codelab_comment', $data);
    }
}
