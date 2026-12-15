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
 * Backup of the CodeLab assignment submissions.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Backup of the project of a submission: the record and the files.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class backup_assignsubmission_codelab_subplugin extends backup_subplugin {
    /**
     * Returns the subplugin information to attach to the submission element.
     *
     * @return backup_subplugin_element
     */
    protected function define_submission_subplugin_structure() {
        $subplugin = $this->get_subplugin_element();
        $wrapper = new backup_nested_element($this->get_recommended_name());
        $element = new backup_nested_element(
            'submission_codelab',
            null,
            [
                'lang', 'mainfile', 'filecount', 'totalsize', 'testhash', 'testpassed', 'testtotal', 'testdetail', 'testrun',
                'submission',
            ]
        );
        $comments = new backup_nested_element('codelab_comments');
        $comment = new backup_nested_element(
            'codelab_comment',
            ['id'],
            ['assignment', 'submission', 'filename', 'line', 'comment', 'userid', 'timecreated']
        );
        $subplugin->add_child($wrapper);
        $wrapper->add_child($element);
        $wrapper->add_child($comments);
        $comments->add_child($comment);
        $element->set_source_table('assignsubmission_codelab', ['submission' => backup::VAR_PARENTID]);
        $comment->set_source_table('assignsubmission_codelab_comment', ['submission' => backup::VAR_PARENTID]);
        $comment->annotate_ids('user', 'userid');
        $element->annotate_files('assignsubmission_codelab', 'submission_files', 'submission');
        return $subplugin;
    }
}
