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
 * The CodeLab submission of an assignment: a project of up to six text files in one programming language.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use assignsubmission_codelab\local\project;

/** File area of the files of a project, the item id is the submission id. */
define('ASSIGNSUBMISSION_CODELAB_FILEAREA', 'submission_files');

/**
 * Library class for the CodeLab submission plugin, extends the submission plugin base class.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign_submission_codelab extends assign_submission_plugin {
    /** @var string Name of the form field with the files of the project as JSON. */
    const FIELD = 'assignsubmission_codelab_files';

    /**
     * The name of the plugin.
     *
     * @return string
     */
    public function get_name() {
        return get_string('pluginname', 'assignsubmission_codelab');
    }

    /**
     * The record of this plugin for a submission.
     *
     * @param int $submissionid
     * @return stdClass|false
     */
    private function get_project_record($submissionid) {
        global $DB;
        return $DB->get_record('assignsubmission_codelab', ['submission' => $submissionid]);
    }

    /**
     * The most files of a project in this assignment.
     *
     * @return int
     */
    private function max_files(): int {
        $max = (int) $this->get_config('maxfiles');
        return $max > 0 ? min($max, project::MAX_FILES) : project::MAX_FILES;
    }

    /**
     * The files of a project as stored files, the main program first.
     *
     * @param int $submissionid
     * @return stored_file[] by file name
     */
    private function stored_files($submissionid): array {
        $fs = get_file_storage();
        $stored = $fs->get_area_files(
            $this->assignment->get_context()->id,
            'assignsubmission_codelab',
            ASSIGNSUBMISSION_CODELAB_FILEAREA,
            $submissionid,
            'id',
            false
        );
        $files = [];
        foreach ($stored as $file) {
            $files[$file->get_filename()] = $file;
        }
        return $files;
    }

    /**
     * The files of a project as a list of name and text, in the order of saving.
     *
     * @param int $submissionid
     * @return array
     */
    public function get_project_files($submissionid): array {
        $list = [];
        foreach ($this->stored_files($submissionid) as $name => $file) {
            $list[] = ['name' => $name, 'text' => $file->get_content()];
        }
        return $list;
    }

    /**
     * Settings of the plugin in the form of the assignment: language, number of files and what the student may do.
     *
     * @param MoodleQuickForm $mform
     * @return void
     */
    public function get_settings(MoodleQuickForm $mform) {
        $langs = [];
        foreach (\tiny_codelab\local\languages::offered($this->get_config('lang') ?: null) as $lang) {
            if ($lang !== 'mysql') {
                $langs[$lang] = get_string('lang_' . $lang, 'tiny_codelab');
            }
        }
        $mform->addElement('select', 'assignsubmission_codelab_lang', get_string('lang', 'assignsubmission_codelab'), $langs);
        $mform->addHelpButton('assignsubmission_codelab_lang', 'lang', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_lang', $this->get_config('lang') ?: 'python');
        $mform->hideIf('assignsubmission_codelab_lang', 'assignsubmission_codelab_enabled', 'notchecked');

        $counts = [];
        for ($i = 1; $i <= project::MAX_FILES; $i++) {
            $counts[$i] = $i;
        }
        $mform->addElement(
            'select',
            'assignsubmission_codelab_maxfiles',
            get_string('maxfiles', 'assignsubmission_codelab'),
            $counts
        );
        $mform->addHelpButton('assignsubmission_codelab_maxfiles', 'maxfiles', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_maxfiles', $this->max_files());
        $mform->hideIf('assignsubmission_codelab_maxfiles', 'assignsubmission_codelab_enabled', 'notchecked');

        $mform->addElement('advcheckbox', 'assignsubmission_codelab_allowrun', get_string('allowrun', 'assignsubmission_codelab'));
        $allowrun = $this->get_config('allowrun');
        $mform->setDefault('assignsubmission_codelab_allowrun', $allowrun === false ? 1 : (int) $allowrun);
        $mform->hideIf('assignsubmission_codelab_allowrun', 'assignsubmission_codelab_enabled', 'notchecked');

        $mform->addElement('advcheckbox', 'assignsubmission_codelab_noassist', get_string('noassist', 'assignsubmission_codelab'));
        $mform->addHelpButton('assignsubmission_codelab_noassist', 'noassist', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_noassist', (int) $this->get_config('noassist'));
        $mform->hideIf('assignsubmission_codelab_noassist', 'assignsubmission_codelab_enabled', 'notchecked');
    }

    /**
     * Save the settings of the plugin.
     *
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        $lang = $data->assignsubmission_codelab_lang ?? 'python';
        $this->set_config('lang', clean_param($lang, PARAM_ALPHANUMEXT));
        $max = (int) ($data->assignsubmission_codelab_maxfiles ?? project::MAX_FILES);
        $this->set_config('maxfiles', max(1, min(project::MAX_FILES, $max)));
        $this->set_config('allowrun', empty($data->assignsubmission_codelab_allowrun) ? 0 : 1);
        $this->set_config('noassist', empty($data->assignsubmission_codelab_noassist) ? 0 : 1);
        return true;
    }

    /**
     * The form of the student. Version 0.1.0 has a plain field with the files as JSON; the editor with tabs comes next.
     *
     * @param mixed $submission stdClass|null
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @return bool true when elements were added
     */
    public function get_form_elements($submission, MoodleQuickForm $mform, stdClass $data) {
        if ($submission && !isset($data->{self::FIELD})) {
            $data->{self::FIELD} = json_encode($this->get_project_files($submission->id));
        }
        $mform->addElement('textarea', self::FIELD, $this->get_name(), ['rows' => 12, 'cols' => 80]);
        $mform->setType(self::FIELD, PARAM_RAW);
        return true;
    }

    /**
     * Save the project of a submission: the files into the file area and a record with the counts.
     *
     * @param stdClass $submission
     * @param stdClass $data
     * @return bool
     */
    public function save(stdClass $submission, stdClass $data) {
        global $DB;
        $parsed = project::parse((string) ($data->{self::FIELD} ?? ''), $this->max_files());
        if ($parsed['error'] !== '') {
            $this->set_error(get_string($parsed['error'], 'assignsubmission_codelab'));
            return false;
        }
        $files = $parsed['files'];
        $contextid = $this->assignment->get_context()->id;
        $fs = get_file_storage();
        $fs->delete_area_files($contextid, 'assignsubmission_codelab', ASSIGNSUBMISSION_CODELAB_FILEAREA, $submission->id);
        $total = 0;
        foreach ($files as $file) {
            $fs->create_file_from_string([
                'contextid' => $contextid,
                'component' => 'assignsubmission_codelab',
                'filearea' => ASSIGNSUBMISSION_CODELAB_FILEAREA,
                'itemid' => $submission->id,
                'filepath' => '/',
                'filename' => $file['name'],
            ], $file['text']);
            $total += strlen($file['text']);
        }
        $record = $this->get_project_record($submission->id);
        $fields = (object) [
            'lang' => (string) ($this->get_config('lang') ?: 'python'),
            'mainfile' => $files ? $files[0]['name'] : 'main',
            'filecount' => count($files),
            'totalsize' => $total,
        ];
        if ($record) {
            $fields->id = $record->id;
            return $DB->update_record('assignsubmission_codelab', $fields);
        }
        $fields->assignment = $this->assignment->get_instance()->id;
        $fields->submission = $submission->id;
        return $DB->insert_record('assignsubmission_codelab', $fields) > 0;
    }

    /**
     * Remove the project of a submission (the submission is reverted).
     *
     * @param stdClass $submission
     * @return bool
     */
    public function remove(stdClass $submission) {
        global $DB;
        get_file_storage()->delete_area_files(
            $this->assignment->get_context()->id,
            'assignsubmission_codelab',
            ASSIGNSUBMISSION_CODELAB_FILEAREA,
            $submission->id
        );
        $DB->delete_records('assignsubmission_codelab', ['submission' => $submission->id]);
        return true;
    }

    /**
     * Delete everything of this plugin when the assignment is deleted.
     *
     * @return bool
     */
    public function delete_instance() {
        global $DB;
        $DB->delete_records('assignsubmission_codelab', ['assignment' => $this->assignment->get_instance()->id]);
        get_file_storage()->delete_area_files(
            $this->assignment->get_context()->id,
            'assignsubmission_codelab',
            ASSIGNSUBMISSION_CODELAB_FILEAREA
        );
        return true;
    }

    /**
     * Whether a saved submission has no code.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function is_empty(stdClass $submission) {
        $record = $this->get_project_record($submission->id);
        return !$record || (int) $record->filecount === 0 || project::is_blank($this->get_project_files($submission->id));
    }

    /**
     * Whether the data of the form has no code.
     *
     * @param stdClass $data
     * @return bool
     */
    public function submission_is_empty(stdClass $data) {
        $parsed = project::parse((string) ($data->{self::FIELD} ?? ''));
        return $parsed['error'] === '' && project::is_blank($parsed['files']);
    }

    /**
     * One line for the table of submissions: the count of files and their size.
     *
     * @param stdClass $submission
     * @param bool $showviewlink set to true when there is more to see
     * @return string
     */
    public function view_summary(stdClass $submission, &$showviewlink) {
        $record = $this->get_project_record($submission->id);
        if (!$record || (int) $record->filecount === 0) {
            return '';
        }
        $showviewlink = true;
        return get_string('summary', 'assignsubmission_codelab', [
            'files' => (int) $record->filecount,
            'size' => display_size((int) $record->totalsize),
            'lang' => s(get_string('lang_' . $record->lang, 'tiny_codelab')),
        ]);
    }

    /**
     * The whole project, for reading: each file under its name. The editor with Run comes in a later version.
     *
     * @param stdClass $submission
     * @return string HTML
     */
    public function view(stdClass $submission) {
        $out = '';
        foreach ($this->get_project_files($submission->id) as $file) {
            $out .= html_writer::tag('h5', s($file['name']), ['class' => 'mt-3']);
            $out .= html_writer::tag('pre', s($file['text']), ['class' => 'border rounded p-2 bg-light']);
        }
        return $out;
    }

    /**
     * The files for downloading all submissions: the stored files of the project.
     *
     * @param stdClass $submission
     * @param stdClass $user
     * @return array file name => stored_file
     */
    public function get_files(stdClass $submission, stdClass $user) {
        return $this->stored_files($submission->id);
    }

    /**
     * The file areas of the plugin, for the backup and the files of the assignment.
     *
     * @return array
     */
    public function get_file_areas() {
        return [ASSIGNSUBMISSION_CODELAB_FILEAREA => $this->get_name()];
    }

    /**
     * Copy the project to a new attempt of the student.
     *
     * @param stdClass $sourcesubmission
     * @param stdClass $destsubmission
     * @return bool
     */
    public function copy_submission(stdClass $sourcesubmission, stdClass $destsubmission) {
        global $DB;
        $fs = get_file_storage();
        $files = $fs->get_area_files(
            $this->assignment->get_context()->id,
            'assignsubmission_codelab',
            ASSIGNSUBMISSION_CODELAB_FILEAREA,
            $sourcesubmission->id,
            'id',
            false
        );
        foreach ($files as $file) {
            $fs->create_file_from_storedfile(['itemid' => $destsubmission->id], $file);
        }
        $record = $this->get_project_record($sourcesubmission->id);
        if ($record) {
            unset($record->id);
            $record->submission = $destsubmission->id;
            $DB->insert_record('assignsubmission_codelab', $record);
        }
        return true;
    }
}
