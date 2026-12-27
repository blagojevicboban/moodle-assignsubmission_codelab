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
 * Upgrade steps of the CodeLab assignment submission.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the plugin.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_assignsubmission_codelab_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026121402) {
        // The result of the last check of the tests of a project.
        $table = new xmldb_table('assignsubmission_codelab');
        $fields = [
            new xmldb_field('testhash', XMLDB_TYPE_CHAR, '40', null, null, null, null, 'totalsize'),
            new xmldb_field('testpassed', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0', 'testhash'),
            new xmldb_field('testtotal', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0', 'testpassed'),
            new xmldb_field('testrun', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'testtotal'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026121402, 'assignsubmission', 'codelab');
    }
    if ($oldversion < 2026121501) {
        // The result of every test of the last check, one letter per test.
        $table = new xmldb_table('assignsubmission_codelab');
        $field = new xmldb_field('testdetail', XMLDB_TYPE_CHAR, '20', null, null, null, null, 'testtotal');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026121501, 'assignsubmission', 'codelab');
    }
    if ($oldversion < 2026121502) {
        // Comments of a teacher on the lines of a project.
        $table = new xmldb_table('assignsubmission_codelab_comment');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('assignment', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('submission', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('filename', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, null);
            $table->add_field('line', XMLDB_TYPE_INTEGER, '6', null, XMLDB_NOTNULL, null, '1');
            $table->add_field('comment', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('assignment', XMLDB_KEY_FOREIGN, ['assignment'], 'assign', ['id']);
            $table->add_key('submission', XMLDB_KEY_FOREIGN, ['submission'], 'assign_submission', ['id']);
            $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
            $table->add_index('submission_file', XMLDB_INDEX_NOTUNIQUE, ['submission', 'filename', 'line']);
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026121502, 'assignsubmission', 'codelab');
    }
    if ($oldversion < 2026122601) {
        // Up to 30 tests: 10 with an input and an output, 20 of a test file.
        $table = new xmldb_table('assignsubmission_codelab');
        $field = new xmldb_field('testdetail', XMLDB_TYPE_CHAR, '40', null, null, null, null, 'testtotal');
        $dbman->change_field_precision($table, $field);

        // A result of the tests now belongs to the files and to the tests: the old ones are kept with the tests of now.
        $configs = [];
        $fields = 'id, assignment, testhash';
        $records = $DB->get_recordset_select('assignsubmission_codelab', 'testhash IS NOT NULL', null, '', $fields);
        foreach ($records as $record) {
            $config = $configs[$record->assignment] ??= $DB->get_records_menu('assign_plugin_config', [
                'assignment' => $record->assignment,
                'subtype' => 'assignsubmission',
                'plugin' => 'codelab',
            ], '', 'name, value');
            $hash = sha1(json_encode([
                $record->testhash,
                (string) ($config['lang'] ?? ''),
                (string) ($config['tests'] ?? ''),
                (string) ($config['setup'] ?? ''),
                '',
            ]));
            $DB->set_field('assignsubmission_codelab', 'testhash', $hash, ['id' => $record->id]);
        }
        $records->close();
        upgrade_plugin_savepoint(true, 2026122601, 'assignsubmission', 'codelab');
    }
    if ($oldversion < 2026122702) {
        // With a test file a project had one file less than was chosen; now the number is saved as it counts.
        $where = "subtype = 'assignsubmission' AND plugin = 'codelab' AND name = 'maxfiles' AND "
            . $DB->sql_compare_text('value') . " = '6'";
        foreach ($DB->get_records_select('assign_plugin_config', $where, null, '', 'id, assignment') as $config) {
            $testfile = $DB->get_field('assign_plugin_config', 'value', [
                'assignment' => $config->assignment,
                'subtype' => 'assignsubmission',
                'plugin' => 'codelab',
                'name' => 'testfile',
            ]);
            if (trim((string) $testfile) !== '') {
                $DB->set_field('assign_plugin_config', 'value', '5', ['id' => $config->id]);
            }
        }
        upgrade_plugin_savepoint(true, 2026122702, 'assignsubmission', 'codelab');
    }
    if ($oldversion < 2026122703) {
        // A comment can be on a file in a folder. The column is in an index, which is made again.
        $table = new xmldb_table('assignsubmission_codelab_comment');
        $index = new xmldb_index('submission_file', XMLDB_INDEX_NOTUNIQUE, ['submission', 'filename', 'line']);
        if ($dbman->index_exists($table, $index)) {
            $dbman->drop_index($table, $index);
        }
        $field = new xmldb_field('filename', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null, 'submission');
        $dbman->change_field_precision($table, $field);
        $dbman->add_index($table, $index);
        upgrade_plugin_savepoint(true, 2026122703, 'assignsubmission', 'codelab');
    }
    return true;
}
