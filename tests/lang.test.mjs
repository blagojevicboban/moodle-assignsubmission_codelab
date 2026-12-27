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
 * Tests of the translations: every language has the strings and the placeholders of English; they need no Moodle:
 * node --test "tests/*.test.mjs"
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {readdirSync, readFileSync} from 'node:fs';

const folder = new URL('../lang/', import.meta.url);

/**
 * The strings of a language.
 *
 * @param {string} lang
 * @returns {Map<string, string>}
 */
const strings = (lang) => {
    const source = readFileSync(new URL(`${lang}/assignsubmission_codelab.php`, folder), 'utf8');
    const found = [...source.matchAll(/^\$string\['([^']+)'\] = '((?:[^'\\]|\\.)*)';$/gms)];
    assert.equal(found.length, source.match(/^\$string\[/gm).length, `${lang}: a string that cannot be read`);
    return new Map(found.map(([, key, text]) => [key, text]));
};

const placeholders = (text) => [...new Set(text.match(/\{\$a(->\w+)?\}/g) || [])].sort();
const codes = (text) => (text.match(/<code>/g) || []).length;
const english = strings('en');

for (const lang of readdirSync(folder).filter((name) => name !== 'en')) {
    test(`the strings of ${lang}`, () => {
        const translated = strings(lang);
        assert.deepEqual([...translated.keys()], [...english.keys()]);
        for (const [key, text] of english) {
            const own = translated.get(key);
            assert.ok(own.trim(), `${key} is empty`);
            assert.deepEqual(placeholders(own), placeholders(text), key);
            assert.equal(codes(own), codes(text), `${key}: code examples`);
        }
    });
}
