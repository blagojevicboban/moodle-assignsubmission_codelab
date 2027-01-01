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

use assignsubmission_codelab\local\comments;
use assignsubmission_codelab\local\project;
use assignsubmission_codelab\local\similarity_report;
use assignsubmission_codelab\local\test_runner;
use assignsubmission_codelab\local\testfile;
use mod_assign\output\assign_header;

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
     * The most files of a project in this assignment: a test file takes the place of one.
     *
     * @return int
     */
    public function max_files(): int {
        $max = (int) $this->get_config('maxfiles');
        $limit = $this->get_test_file() === '' ? project::MAX_FILES : testfile::MAX_PROJECT_FILES;
        return min($max > 0 ? $max : project::DEFAULT_FILES, $limit);
    }

    /**
     * The most files the teacher can choose: what the server of this site can run, and never less than was chosen before, so
     * that a server that does not answer now changes nothing.
     *
     * @param bool $testfile the assignment has a test file
     * @return int
     */
    private function most_files(bool $testfile): int {
        $extra = max(\tiny_codelab\local\languages::max_files(), (int) $this->get_config('maxfiles') - 1);
        return $testfile ? min($extra, testfile::MAX_PROJECT_FILES) : min($extra + 1, project::MAX_FILES);
    }

    /**
     * Whether the files of a project may be in folders.
     *
     * @return bool
     */
    public function allows_folders(): bool {
        return (bool) $this->get_config('folders');
    }

    /**
     * The languages with folders the teacher can choose: those of the server, and the one chosen before, so that a server
     * that does not answer now changes nothing.
     *
     * @return string[]
     */
    private function folder_languages(): array {
        $langs = \tiny_codelab\local\languages::folder_languages();
        if ($this->allows_folders()) {
            $langs[] = (string) $this->get_config('lang');
        }
        return array_values(array_unique($langs));
    }

    /**
     * The files of a project as stored files, the main program first.
     *
     * @param int $submissionid
     * @return stored_file[] by the path in the project, as models/Shape.java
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
            $files[ltrim($file->get_filepath(), '/') . $file->get_filename()] = $file;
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
            $langs[$lang] = get_string('lang_' . $lang, 'tiny_codelab');
        }
        $mform->addElement('select', 'assignsubmission_codelab_lang', get_string('lang', 'assignsubmission_codelab'), $langs);
        $mform->addHelpButton('assignsubmission_codelab_lang', 'lang', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_lang', $this->get_config('lang') ?: 'python');
        $mform->hideIf('assignsubmission_codelab_lang', 'assignsubmission_codelab_enabled', 'notchecked');

        $counts = [];
        for ($i = 1, $most = $this->most_files(false); $i <= $most; $i++) {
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

        // Folders need the CodeLab runner 0.46.0: a site without it has no such setting.
        $folderlangs = $this->folder_languages();
        if (array_intersect(array_keys($langs), $folderlangs)) {
            $label = get_string('folders', 'assignsubmission_codelab');
            $mform->addElement('advcheckbox', 'assignsubmission_codelab_folders', $label);
            $mform->addHelpButton('assignsubmission_codelab_folders', 'folders', 'assignsubmission_codelab');
            $mform->setDefault('assignsubmission_codelab_folders', (int) $this->allows_folders());
            $mform->hideIf('assignsubmission_codelab_folders', 'assignsubmission_codelab_enabled', 'notchecked');
            $without = array_diff(array_keys($langs), $folderlangs);
            if ($without) {
                $mform->hideIf('assignsubmission_codelab_folders', 'assignsubmission_codelab_lang', 'in', implode('|', $without));
            }
        }

        $mform->addElement('advcheckbox', 'assignsubmission_codelab_allowrun', get_string('allowrun', 'assignsubmission_codelab'));
        $allowrun = $this->get_config('allowrun');
        $mform->setDefault('assignsubmission_codelab_allowrun', $allowrun === false ? 1 : (int) $allowrun);
        $mform->hideIf('assignsubmission_codelab_allowrun', 'assignsubmission_codelab_enabled', 'notchecked');

        $mform->addElement('advcheckbox', 'assignsubmission_codelab_noassist', get_string('noassist', 'assignsubmission_codelab'));
        $mform->addHelpButton('assignsubmission_codelab_noassist', 'noassist', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_noassist', (int) $this->get_config('noassist'));
        $mform->hideIf('assignsubmission_codelab_noassist', 'assignsubmission_codelab_enabled', 'notchecked');

        // The files a new project starts with: written in the same editor as a project.
        $mform->addElement(
            'textarea',
            'assignsubmission_codelab_starter',
            get_string('starter', 'assignsubmission_codelab'),
            ['rows' => 6, 'cols' => 60]
        );
        $mform->setType('assignsubmission_codelab_starter', PARAM_RAW);
        $mform->addHelpButton('assignsubmission_codelab_starter', 'starter', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_starter', (string) $this->get_config('starter'));
        $mform->hideIf('assignsubmission_codelab_starter', 'assignsubmission_codelab_enabled', 'notchecked');
        $this->start_editor($mform, 'assignsubmission_codelab_starter', [
            'lang' => $this->get_config('lang') ?: 'python',
            'langfieldid' => 'id_assignsubmission_codelab_lang',
            'foldersfieldid' => 'id_assignsubmission_codelab_folders',
            'noassist' => false,
            'run' => false,
        ]);

        // SQL: the statements that make the tables, run before the query of the student (hidden from the settings of
        // other languages).
        $mform->addElement(
            'textarea',
            'assignsubmission_codelab_setup',
            get_string('setup', 'assignsubmission_codelab'),
            ['rows' => 6, 'cols' => 60, 'class' => 'font-monospace']
        );
        $mform->setType('assignsubmission_codelab_setup', PARAM_RAW);
        $mform->addHelpButton('assignsubmission_codelab_setup', 'setup', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_setup', (string) $this->get_config('setup'));
        $mform->hideIf('assignsubmission_codelab_setup', 'assignsubmission_codelab_enabled', 'notchecked');
        $mform->hideIf('assignsubmission_codelab_setup', 'assignsubmission_codelab_lang', 'neq', 'mysql');

        // Tests the server runs on the project: an input, a line ===, the expected output, and --- between tests.
        $mform->addElement(
            'textarea',
            'assignsubmission_codelab_tests',
            get_string('tests', 'assignsubmission_codelab'),
            ['rows' => 8, 'cols' => 60, 'class' => 'font-monospace']
        );
        $mform->setType('assignsubmission_codelab_tests', PARAM_RAW);
        $mform->addHelpButton('assignsubmission_codelab_tests', 'tests', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_tests', (string) $this->get_config('tests'));
        $mform->hideIf('assignsubmission_codelab_tests', 'assignsubmission_codelab_enabled', 'notchecked');

        // The test file: unit tests that call the functions and classes of the project.
        $mform->addElement(
            'textarea',
            'assignsubmission_codelab_testfile',
            get_string('testfile', 'assignsubmission_codelab'),
            ['rows' => 12, 'cols' => 60, 'class' => 'font-monospace', 'spellcheck' => 'false']
        );
        $mform->setType('assignsubmission_codelab_testfile', PARAM_RAW);
        $mform->addHelpButton('assignsubmission_codelab_testfile', 'testfile', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_testfile', (string) $this->get_config('testfile'));
        $mform->hideIf('assignsubmission_codelab_testfile', 'assignsubmission_codelab_enabled', 'notchecked');
        $without = array_filter(array_keys($langs), fn($lang) => !testfile::supports($lang));
        if ($without) {
            $mform->hideIf('assignsubmission_codelab_testfile', 'assignsubmission_codelab_lang', 'in', implode('|', $without));
        }

        $mform->addElement(
            'advcheckbox',
            'assignsubmission_codelab_showresults',
            get_string('showresults', 'assignsubmission_codelab')
        );
        $mform->addHelpButton('assignsubmission_codelab_showresults', 'showresults', 'assignsubmission_codelab');
        $showresults = $this->get_config('showresults');
        $mform->setDefault('assignsubmission_codelab_showresults', $showresults === false ? 1 : (int) $showresults);
        $mform->hideIf('assignsubmission_codelab_showresults', 'assignsubmission_codelab_enabled', 'notchecked');

        $mform->addElement(
            'advcheckbox',
            'assignsubmission_codelab_autograde',
            get_string('autograde', 'assignsubmission_codelab')
        );
        $mform->addHelpButton('assignsubmission_codelab_autograde', 'autograde', 'assignsubmission_codelab');
        $mform->setDefault('assignsubmission_codelab_autograde', (int) $this->get_config('autograde'));
        $mform->hideIf('assignsubmission_codelab_autograde', 'assignsubmission_codelab_enabled', 'notchecked');
    }

    /**
     * Check the starter files of the settings form.
     *
     * @param array $data
     * @param array $files
     * @return array errors by field
     */
    public function settings_validation(array $data, array $files): array {
        if (empty($data['assignsubmission_codelab_enabled'])) {
            return [];
        }
        $errors = [];
        $parsed = project::parse(
            (string) ($data['assignsubmission_codelab_starter'] ?? ''),
            $this->max_files_of($data),
            $this->folders_of($data)
        );
        if ($parsed['error'] !== '') {
            $errors['assignsubmission_codelab_starter'] = get_string($parsed['error'], 'assignsubmission_codelab');
        }
        $tests = project::parse_tests((string) ($data['assignsubmission_codelab_tests'] ?? ''));
        if ($tests['error'] !== '') {
            $errors['assignsubmission_codelab_tests'] = get_string($tests['error'], 'assignsubmission_codelab');
        } else if (
            ($data['assignsubmission_codelab_lang'] ?? '') === 'mysql' &&
            array_filter(array_column($tests['tests'], 'args'))
        ) {
            $errors['assignsubmission_codelab_tests'] = get_string('errorsqlargs', 'assignsubmission_codelab');
        }
        $lang = (string) ($data['assignsubmission_codelab_lang'] ?? '');
        if (testfile::supports($lang)) {
            $problem = testfile::problem($lang, (string) ($data['assignsubmission_codelab_testfile'] ?? ''));
            if ($problem !== '') {
                $errors['assignsubmission_codelab_testfile'] = get_string($problem, 'assignsubmission_codelab');
            }
        }
        if (strlen((string) ($data['assignsubmission_codelab_setup'] ?? '')) > project::MAX_FILE_BYTES) {
            $errors['assignsubmission_codelab_setup'] = get_string('errortoolarge', 'assignsubmission_codelab');
        }
        return $errors;
    }

    /**
     * The most files in the settings form being checked.
     *
     * @param array $data
     * @return int
     */
    private function max_files_of(array $data): int {
        $max = (int) ($data['assignsubmission_codelab_maxfiles'] ?? project::DEFAULT_FILES);
        $testfile = testfile::supports((string) ($data['assignsubmission_codelab_lang'] ?? ''))
            && trim((string) ($data['assignsubmission_codelab_testfile'] ?? '')) !== '';
        return max(1, min($this->most_files($testfile), $max));
    }

    /**
     * Whether the settings form allows folders, in a language that can have them.
     *
     * @param array $data
     * @return bool
     */
    private function folders_of(array $data): bool {
        return !empty($data['assignsubmission_codelab_folders'])
            && in_array((string) ($data['assignsubmission_codelab_lang'] ?? ''), $this->folder_languages(), true);
    }

    /**
     * Start the editor of the files over a field of the page.
     *
     * @param MoodleQuickForm $mform
     * @param string $name name of the field with the files as JSON
     * @param array $options lang, maxfiles, folders, noassist, starter, langfieldid, foldersfieldid
     * @return void
     */
    private function start_editor(MoodleQuickForm $mform, string $name, array $options): void {
        global $PAGE;
        // The options can be large (the starter files): they go on the field, js_call_amd takes only its id.
        $settings = [
            'maxfiles' => $this->max_files(),
            'folders' => $this->allows_folders(),
        ] + $options + $this->run_options();
        $mform->getElement($name)->updateAttributes(['data-codelab' => json_encode($settings)]);
        $PAGE->requires->js_call_amd('assignsubmission_codelab/projecteditor', 'init', ['id_' . $name]);
    }

    /**
     * What the editor needs to run the program, also step by step, and to check the tests: where to run, whether the
     * student may, and whether there are tests.
     *
     * @return array
     */
    private function run_options(): array {
        return [
            'run' => (bool) $this->get_config('allowrun'),
            'contextid' => $this->assignment->get_context()->id,
            'cmid' => $this->assignment->get_course_module()->id,
            'hastests' => $this->count_tests() > 0,
            'setup' => $this->get_setup(),
            'showresults' => (bool) $this->get_config('showresults'),
        ] + array_intersect_key(\tiny_codelab\local\runtime::config(), ['pyodide' => 1, 'interactive' => 1]);
    }

    /**
     * The SQL that makes the tables of the assignment (SQL assignments only).
     *
     * @return string
     */
    public function get_setup(): string {
        return $this->get_config('lang') === 'mysql' ? (string) $this->get_config('setup') : '';
    }

    /**
     * The tests of the assignment.
     *
     * @return array list of ['stdin', 'expected']
     */
    public function get_tests(): array {
        return project::parse_tests((string) $this->get_config('tests'))['tests'];
    }

    /**
     * The test file of the teacher.
     *
     * @return string empty when there is none, or the language of the assignment has no test files
     */
    public function get_test_file(): string {
        return testfile::supports((string) ($this->get_config('lang') ?: 'python')) ? (string) $this->get_config('testfile') : '';
    }

    /**
     * How many tests the assignment has: those with an input and an output, and those of the test file.
     *
     * @return int
     */
    public function count_tests(): int {
        $lang = (string) ($this->get_config('lang') ?: 'python');
        return count($this->get_tests()) + count(testfile::names($lang, $this->get_test_file()));
    }

    /**
     * Run all tests of the assignment on a project.
     *
     * @param array $files list of name and text
     * @return array see test_runner::run
     */
    public function run_all_tests(array $files): array {
        return test_runner::run(
            $this->assignment->get_context()->id,
            (string) ($this->get_config('lang') ?: 'python'),
            $files,
            $this->get_tests(),
            null,
            $this->get_setup(),
            $this->get_test_file()
        );
    }

    /**
     * A fingerprint of the files and of the tests: a result of the tests is good only while neither changes.
     *
     * @param array $files list of name and text
     * @return string
     */
    public function test_hash(array $files): string {
        return project::test_hash(
            project::hash($files),
            (string) $this->get_config('lang'),
            (string) $this->get_config('tests'),
            (string) $this->get_config('setup'),
            (string) $this->get_config('testfile')
        );
    }

    /**
     * Keep the result of a check of the tests: it belongs to the files it ran on.
     *
     * @param int $submissionid
     * @param string $hash fingerprint of the files and the tests (test_hash)
     * @param int $passed
     * @param int $total
     * @param string $detail one letter per test: p passed, f wrong output, e error
     * @return void
     */
    public function save_test_result(int $submissionid, string $hash, int $passed, int $total, string $detail = ''): void {
        global $DB;
        $fields = [
            'testhash' => $hash,
            'testpassed' => $passed,
            'testtotal' => $total,
            'testdetail' => substr(preg_replace('/[^pfe]/', '', $detail), 0, 40),
            'testrun' => time(),
        ];
        $record = $this->get_project_record($submissionid);
        if ($record) {
            $DB->update_record('assignsubmission_codelab', (object) ($fields + ['id' => $record->id]));
            return;
        }
        $DB->insert_record('assignsubmission_codelab', (object) ($fields + [
            'assignment' => $this->assignment->get_instance()->id,
            'submission' => $submissionid,
            'lang' => (string) ($this->get_config('lang') ?: 'python'),
            'mainfile' => 'main',
            'filecount' => 0,
            'totalsize' => 0,
        ]));
    }

    /**
     * The result of the last check, when it was made on the files that are saved now and with the tests of now.
     *
     * @param int $submissionid
     * @return array|null ['passed', 'total'] or null
     */
    public function current_test_result(int $submissionid): ?array {
        $record = $this->get_project_record($submissionid);
        if (!$record || empty($record->testhash) || (int) $record->testtotal === 0) {
            return null;
        }
        if ($record->testhash !== $this->test_hash($this->get_project_files($submissionid))) {
            return null;
        }
        return [
            'passed' => (int) $record->testpassed,
            'total' => (int) $record->testtotal,
            'detail' => (string) $record->testdetail,
        ];
    }

    /**
     * Save the settings of the plugin.
     *
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        $lang = $data->assignsubmission_codelab_lang ?? 'python';
        // Before the language: the one chosen before counts.
        $folders = $this->folders_of((array) $data);
        $this->set_config('folders', $folders ? 1 : 0);
        $this->set_config('lang', clean_param($lang, PARAM_ALPHANUMEXT));
        $this->set_config('allowrun', empty($data->assignsubmission_codelab_allowrun) ? 0 : 1);
        $this->set_config('noassist', empty($data->assignsubmission_codelab_noassist) ? 0 : 1);
        $starter = project::parse((string) ($data->assignsubmission_codelab_starter ?? ''), project::MAX_FILES, $folders);
        $this->set_config('starter', $starter['error'] === '' && $starter['files'] ? json_encode($starter['files']) : '');
        $tests = (string) ($data->assignsubmission_codelab_tests ?? '');
        $this->set_config('tests', project::parse_tests($tests)['error'] === '' ? trim($tests) : '');
        $lang = (string) $this->get_config('lang');
        $testfile = str_replace("\r\n", "\n", (string) ($data->assignsubmission_codelab_testfile ?? ''));
        $good = testfile::supports($lang) && trim($testfile) !== '' && testfile::problem($lang, $testfile) === '';
        $this->set_config('testfile', $good ? $testfile : '');
        $max = (int) ($data->assignsubmission_codelab_maxfiles ?? project::DEFAULT_FILES);
        $this->set_config('maxfiles', max(1, min($this->most_files($good), $max)));
        $setup = (string) ($data->assignsubmission_codelab_setup ?? '');
        $this->set_config('setup', $lang === 'mysql' && strlen($setup) <= project::MAX_FILE_BYTES ? trim($setup) : '');
        $this->set_config('showresults', empty($data->assignsubmission_codelab_showresults) ? 0 : 1);
        $this->set_config('autograde', empty($data->assignsubmission_codelab_autograde) ? 0 : 1);
        return true;
    }

    /**
     * The form of the student: the editor of the files over a field that holds them as JSON (the field stays when
     * JavaScript does not run).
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
        $starter = json_decode((string) $this->get_config('starter'), true);
        $this->start_editor($mform, self::FIELD, [
            'lang' => (string) ($this->get_config('lang') ?: 'python'),
            'noassist' => (bool) $this->get_config('noassist'),
            'starter' => is_array($starter) ? $starter : [],
        ]);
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
        $parsed = project::parse((string) ($data->{self::FIELD} ?? ''), $this->max_files(), $this->allows_folders());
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
            $folder = dirname($file['name']);
            $fs->create_file_from_string([
                'contextid' => $contextid,
                'component' => 'assignsubmission_codelab',
                'filearea' => ASSIGNSUBMISSION_CODELAB_FILEAREA,
                'itemid' => $submission->id,
                'filepath' => $folder === '.' ? '/' : '/' . $folder . '/',
                'filename' => basename($file['name']),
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
            $saved = $DB->update_record('assignsubmission_codelab', $fields);
        } else {
            $fields->assignment = $this->assignment->get_instance()->id;
            $fields->submission = $submission->id;
            $saved = $DB->insert_record('assignsubmission_codelab', $fields) > 0;
        }
        if ($saved && $files) {
            $this->apply_autograde($submission, $files);
        }
        return $saved;
    }

    /**
     * The result of the tests as text for the teacher: how many passed and the result of every test.
     *
     * @param array|null $result passed, total and detail as current_test_result gives them
     * @param array $messages what the tests of the test file said, by number of the test (only after a run now)
     * @return array summary and lines (both empty when there is no result)
     */
    public function describe_result(?array $result, array $messages = []): array {
        if (!$result) {
            return ['summary' => '', 'lines' => []];
        }
        $lines = [];
        $keys = ['p' => 'testpassedn', 'f' => 'testfailedn', 'e' => 'testerrorn'];
        $first = count($this->get_tests());
        $names = testfile::names((string) ($this->get_config('lang') ?: 'python'), $this->get_test_file());
        foreach (str_split($result['detail']) as $i => $letter) {
            $name = $names[$i - $first] ?? null;
            $key = $name !== null && $letter === 'f' ? 'testunitfailedn' : ($keys[$letter] ?? 'testerrorn');
            $line = get_string($key, 'assignsubmission_codelab', ($i + 1) . ($name === null ? '' : ' (' . $name . ')'));
            $lines[] = $line . (isset($messages[$i]) ? ': ' . $messages[$i] : '');
        }
        return ['summary' => get_string('testsof', 'assignsubmission_codelab', (object) $result), 'lines' => $lines];
    }

    /**
     * The tests for the teacher in the view of a submission: the result of every test and a button that runs the
     * tests again on the saved files.
     *
     * @param stdClass $submission
     * @return string html, empty when the user may not grade or there are no tests
     */
    private function teacher_tests(stdClass $submission): string {
        global $PAGE;
        if (!$this->count_tests() || !has_capability('mod/assign:grade', $this->assignment->get_context())) {
            return '';
        }
        $description = $this->describe_result($this->current_test_result($submission->id));
        $id = html_writer::random_id('assignsubmission_codelab_tests');
        $list = '';
        foreach ($description['lines'] as $line) {
            $list .= html_writer::tag('li', s($line));
        }
        $html = html_writer::div(s($description['summary']), 'font-weight-bold fw-bold', ['data-region' => 'summary']);
        $html .= html_writer::tag('ul', $list, ['data-region' => 'lines', 'class' => 'mb-2']);
        $html .= html_writer::tag('pre', '', [
            'data-region' => 'problem',
            'class' => 'border rounded p-2 mb-2',
            'hidden' => 'hidden',
        ]);
        $html .= html_writer::tag('button', get_string('reruntests', 'assignsubmission_codelab'), [
            'type' => 'button',
            'class' => 'btn btn-secondary btn-sm',
            'data-region' => 'rerun',
        ]);
        $PAGE->requires->js_call_amd('assignsubmission_codelab/teachertests', 'init', [[
            'containerid' => $id,
            'cmid' => $this->assignment->get_course_module()->id,
            'userid' => (int) $submission->userid,
        ]]);
        return html_writer::div($html, 'mt-2', ['id' => $id, 'role' => 'status', 'aria-live' => 'polite']);
    }

    /**
     * Give the grade from the tests, when the teacher asked for it. The result is the one made on these files (a check
     * of the student) or, when there is none, the server runs the tests now. A grade a teacher has given stays.
     *
     * Only a submitted project is graded: a draft is not graded until the student submits it.
     *
     * @param stdClass $submission
     * @param array $files list of name and text
     * @param bool $submitting the student is submitting the draft now (its status is still draft)
     */
    public function apply_autograde(stdClass $submission, array $files, bool $submitting = false): void {
        $instance = $this->assignment->get_instance();
        if (!$this->get_config('autograde') || !$this->count_tests() || $instance->grade <= 0 || empty($submission->userid)) {
            return;
        }
        if (!$submitting && $submission->status !== ASSIGN_SUBMISSION_STATUS_SUBMITTED) {
            return;
        }
        $result = $this->current_test_result($submission->id);
        if (!$result) {
            $outcome = $this->run_all_tests($files);
            if ($outcome['status'] !== 'done') {
                return;
            }
            $result = ['passed' => $outcome['passed'], 'total' => $this->count_tests(), 'detail' => $outcome['detail']];
            $hash = $this->test_hash($files);
            $this->save_test_result($submission->id, $hash, $result['passed'], $result['total'], $outcome['detail']);
        }
        $grade = $this->assignment->get_user_grade($submission->userid, true, $submission->attemptnumber);
        if ($grade->grader > 0 && $grade->grade !== null && $grade->grade >= 0) {
            return;
        }
        $grade->grade = project::grade_from_tests($result['passed'], $result['total'], (float) $instance->grade);
        $grade->grader = -1;
        $this->assignment->update_grade($grade);
    }

    /**
     * The student submits the draft: the grade from the tests is given now.
     *
     * @param stdClass $submission
     * @return void
     */
    public function submit_for_grading($submission) {
        $files = $this->get_project_files($submission->id);
        if ($files) {
            $this->apply_autograde($submission, $files, true);
        }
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
        comments::delete_for_submission($submission->id);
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
        comments::delete_for_assignment($this->assignment->get_instance()->id);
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
        if (!$record || (int) $record->filecount === 0) {
            return true;
        }
        $files = $this->get_project_files($submission->id);
        return project::is_blank($files) || $this->is_starter($files);
    }

    /**
     * The files every new project starts with.
     *
     * @return array list of ['name', 'text']
     */
    public function get_starter_files(): array {
        return project::parse((string) $this->get_config('starter'), project::MAX_FILES, true)['files'];
    }

    /**
     * Whether the files are those the teacher gave, unchanged: a student who changed nothing has submitted nothing.
     *
     * @param array $files list of ['name', 'text']
     * @return bool
     */
    private function is_starter(array $files): bool {
        $starter = $this->get_starter_files();
        if (!$starter) {
            return false;
        }
        $normal = fn(array $list) => array_map(
            fn($f) => [(string) $f['name'], rtrim(str_replace("\r\n", "\n", (string) $f['text']))],
            $list
        );
        return $normal($starter) === $normal($files);
    }

    /**
     * Whether the data of the form has no code.
     *
     * @param stdClass $data
     * @return bool
     */
    public function submission_is_empty(stdClass $data) {
        $parsed = project::parse((string) ($data->{self::FIELD} ?? ''), project::MAX_FILES, true);
        return $parsed['error'] === '' && (project::is_blank($parsed['files']) || $this->is_starter($parsed['files']));
    }

    /**
     * Whether the viewer may see how many tests a project passed: a teacher always, a student when the assignment says so.
     *
     * @return bool
     */
    private function viewer_sees_result(): bool {
        return $this->get_config('showresults') || has_capability('mod/assign:grade', $this->assignment->get_context());
    }

    /**
     * What the student changed in the starting files, for the teacher.
     *
     * @param array $files list of ['name', 'text']
     * @return string html, empty when the user may not grade or there are no starting files
     */
    private function starter_changes(array $files): string {
        global $OUTPUT;
        $starter = $this->get_starter_files();
        if (!$starter || !has_capability('mod/assign:grade', $this->assignment->get_context())) {
            return '';
        }
        return $OUTPUT->render_from_template('assignsubmission_codelab/starter_changes', [
            'files' => array_map(fn($file) => [
                'name' => $file['name'],
                'state' => $file['state'],
                'statetext' => get_string('starterstate' . $file['state'], 'assignsubmission_codelab'),
                'haslines' => (bool) $file['lines'],
                'lines' => array_map(fn($line) => $line + [
                    'removed' => $line['sign'] === '-',
                    'added' => $line['sign'] === '+',
                ], $file['lines']),
            ], project::changes($starter, $files)),
        ]);
    }

    /**
     * On the page of the assignment, for the teacher: the link to the report of similar projects.
     *
     * @return string html
     */
    public function view_header() {
        if (!has_capability('mod/assign:grade', $this->assignment->get_context())) {
            return '';
        }
        $link = html_writer::link(
            similarity_report::url($this->assignment),
            get_string('similarity', 'assignsubmission_codelab')
        );
        return html_writer::div($link, 'mb-3', ['data-region' => 'assignsubmission_codelab-similarity']);
    }

    /**
     * A page of the plugin: the report of similar projects, or two of them side by side.
     *
     * @param string $action
     * @return string html
     */
    public function view_page($action) {
        global $OUTPUT;
        if ($action !== 'similarity' || !$this->is_enabled()) {
            return '';
        }
        require_capability('mod/assign:grade', $this->assignment->get_context());
        $cm = $this->assignment->get_course_module();
        $first = optional_param('first', 0, PARAM_INT);
        $second = optional_param('second', 0, PARAM_INT);
        $level = optional_param('level', similarity_report::LEVEL, PARAM_INT);
        if (!in_array($level, similarity_report::LEVELS, true)) {
            $level = similarity_report::LEVEL;
        }
        core_php_time_limit::raise(300);
        $report = new similarity_report($this->assignment, $this, (int) groups_get_activity_group($cm, true));
        $title = get_string('similarity', 'assignsubmission_codelab');
        if ($first || $second) {
            $body = $OUTPUT->render_from_template(
                'assignsubmission_codelab/similarity_pair',
                $report->pair_context($first, $second, $level)
            );
        } else {
            $levels = [];
            foreach (similarity_report::LEVELS as $value) {
                $levels[$value] = get_string('percents', 'core', $value);
            }
            $select = new single_select(similarity_report::url($this->assignment), 'level', $levels, $level, null);
            $select->set_label(get_string('similaritylevel', 'assignsubmission_codelab'));
            $body = groups_print_activity_menu($cm, similarity_report::url($this->assignment, ['level' => $level]), true)
                . $OUTPUT->render($select)
                . $OUTPUT->render_from_template('assignsubmission_codelab/similarity_report', $report->pairs_context($level));
        }
        $renderer = $this->assignment->get_renderer();
        return $renderer->render(new assign_header(
            $this->assignment->get_instance(),
            $this->assignment->get_context(),
            false,
            $cm->id,
            $title
        )) . $OUTPUT->heading($title, 3) . $body . $renderer->render_footer();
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
        $summary = get_string('summary', 'assignsubmission_codelab', [
            'files' => (int) $record->filecount,
            'size' => display_size((int) $record->totalsize),
            'lang' => s(get_string('lang_' . $record->lang, 'tiny_codelab')),
        ]);
        $result = $this->viewer_sees_result() ? $this->current_test_result($submission->id) : null;
        if ($result) {
            $summary .= '. ' . get_string('testsof', 'assignsubmission_codelab', (object) $result);
        }
        $seen = $this->comments_of_viewer($submission);
        $count = count($seen['comments']);
        if (!$count) {
            return $summary;
        }
        $summary .= '. ' . get_string('commentscount', 'assignsubmission_codelab', $count);
        if ($seen['canedit']) {
            return $summary;
        }
        // The student reads the comments here: the status page of a student shows no editor.
        $items = '';
        foreach ($seen['comments'] as $comment) {
            $where = get_string('commentwhere', 'assignsubmission_codelab', (object) [
                'file' => $comment['filename'],
                'line' => $comment['line'],
            ]);
            $items .= html_writer::tag('li', html_writer::tag('strong', s($where)) . ': ' . s($comment['comment']));
        }
        return html_writer::div($summary, '') . html_writer::tag('ul', $items, ['class' => 'mt-2 mb-0']);
    }

    /**
     * The comments of a submission for the page: with the name of the teacher and the time as text.
     *
     * @param int $submissionid
     * @return array list of id, filename, line, comment, teacher and time
     */
    public function comments_for_view(int $submissionid): array {
        $list = comments::get_list($submissionid);
        $names = [];
        $out = [];
        foreach ($list as $item) {
            if (!isset($names[$item['userid']])) {
                $user = core_user::get_user($item['userid']);
                $names[$item['userid']] = $user ? fullname($user) : '';
            }
            $out[] = [
                'id' => $item['id'],
                'filename' => $item['filename'],
                'line' => $item['line'],
                'comment' => $item['comment'],
                'teacher' => $names[$item['userid']],
                'time' => userdate($item['timecreated'], get_string('strftimedatetimeshort', 'langconfig')),
            ];
        }
        return $out;
    }

    /**
     * Whether the student of a submission may read the comments now: a teacher graded the submission and, with a
     * marking workflow, the grade is released. The grade from the tests (no teacher) does not count.
     *
     * @param stdClass $submission
     * @return bool
     */
    private function student_sees_comments(stdClass $submission): bool {
        if (empty($submission->userid)) {
            return false;
        }
        $grade = $this->assignment->get_user_grade($submission->userid, false, $submission->attemptnumber);
        $graded = $grade && $grade->grader > 0 && $grade->grade !== null && $grade->grade >= 0;
        $instance = $this->assignment->get_instance();
        $state = '';
        if (!empty($instance->markingworkflow)) {
            $flags = $this->assignment->get_user_flags($submission->userid, false);
            $state = $flags && !empty($flags->workflowstate) ? (string) $flags->workflowstate : '';
        }
        return comments::visible_to_student($graded, !empty($instance->markingworkflow), $state);
    }

    /**
     * Whether the viewer of a submission can run the program: a teacher always, a student when the assignment allows it.
     *
     * @return bool
     */
    private function viewer_runs(): bool {
        return (bool) $this->get_config('allowrun')
            || has_any_capability(['mod/assign:grade', 'mod/assign:viewgrades'], $this->assignment->get_context());
    }

    /**
     * The comments the viewer of a submission may see, and whether the viewer may write them.
     *
     * @param stdClass $submission
     * @return array ['comments' => list, 'canedit' => bool, 'userid' => int]
     */
    private function comments_of_viewer(stdClass $submission): array {
        global $USER;
        $context = $this->assignment->get_context();
        if (has_capability('mod/assign:grade', $context)) {
            return ['comments' => $this->comments_for_view($submission->id), 'canedit' => true];
        }
        $own = (int) $submission->userid === (int) $USER->id;
        if ($own && $this->student_sees_comments($submission)) {
            return ['comments' => $this->comments_for_view($submission->id), 'canedit' => false];
        }
        return ['comments' => [], 'canedit' => false];
    }

    /**
     * The whole project, for reading: an editor with tabs (the plain text of the files when JavaScript does not run).
     *
     * @param stdClass $submission
     * @return string HTML
     */
    public function view(stdClass $submission) {
        global $PAGE;
        $files = $this->get_project_files($submission->id);
        if (!$files) {
            return '';
        }
        $out = '';
        foreach ($files as $file) {
            $out .= html_writer::tag('h5', s($file['name']), ['class' => 'mt-3']);
            $out .= html_writer::tag('pre', s($file['text']), ['class' => 'border rounded p-2 bg-light']);
        }
        // The editor for reading replaces the plain text when JavaScript runs.
        $id = html_writer::random_id('assignsubmission_codelab_view');
        $record = $this->get_project_record($submission->id);
        // The files of the project are too long for js_call_amd: they go on the element around the text of the files.
        $settings = [
            'lang' => $record ? $record->lang : (string) $this->get_config('lang'),
            'files' => $files,
            'commentsof' => (int) $submission->userid,
        ] + $this->comments_of_viewer($submission) + ['run' => $this->viewer_runs()] + $this->run_options();
        $holder = ['id' => $id, 'data-codelab' => json_encode($settings)];
        $PAGE->requires->js_call_amd('assignsubmission_codelab/projecteditor', 'view', [$id]);
        $changes = $this->starter_changes($files);
        $teacher = $this->teacher_tests($submission);
        if ($teacher !== '') {
            return html_writer::div($out, '', $holder) . $teacher . $changes;
        }
        $result = $this->viewer_sees_result() ? $this->current_test_result($submission->id) : null;
        $note = $result ? html_writer::div(get_string('testsof', 'assignsubmission_codelab', (object) $result), 'mt-2') : '';
        return html_writer::div($out, '', $holder) . $note . $changes;
    }

    /**
     * The files for downloading all submissions: the stored files of the project. The archive of Moodle has no folders inside
     * a project and would keep only one of two files of the same name, so models/Shape.java is there as models-Shape.java
     * (no name of a file has a hyphen).
     *
     * @param stdClass $submission
     * @param stdClass $user
     * @return array file name => stored_file
     */
    public function get_files(stdClass $submission, stdClass $user) {
        $files = [];
        foreach ($this->stored_files($submission->id) as $path => $file) {
            $files[str_replace('/', '-', $path)] = $file;
        }
        return $files;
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
