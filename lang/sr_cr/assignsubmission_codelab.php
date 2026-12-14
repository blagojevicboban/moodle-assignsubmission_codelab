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
 * Strings of the CodeLab assignment submission, language sr_cr.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Додај фајл';
$string['allowrun'] = 'Ученици могу да покрену програм';
$string['changefiles'] = 'Измена фајлова пројекта';
$string['confirmdelete'] = 'Обрисати фајл {$a}? Остали фајлови остају.';
$string['default'] = 'Подразумевано укључено';
$string['default_help'] = 'Ако је постављено, овај начин предаје биће подразумевано укључен у свим новим задацима.';
$string['deletefile'] = 'Обриши фајл';
$string['editorlabel'] = 'Код фајла';
$string['enabled'] = 'CodeLab пројекат';
$string['enabled_help'] = 'Када је укључено, ученици у CodeLab едитору кода пишу и предају пројекат од највише шест фајлова у програмском језику.';
$string['errorbinary'] = 'Могу да се предају само текстуални фајлови.';
$string['errorinvalid'] = 'Фајлови пројекта нису могли да се прочитају.';
$string['errorname'] = 'Име фајла није дозвољено или се користи двапут. Користите слова, цифре и доње црте са једном екстензијом, на пример маин.пy.';
$string['errornametaken'] = 'Фајл са овим именом већ постоји.';
$string['errortoolarge'] = 'Неки фајл је већи од 64 KB.';
$string['errortoomany'] = 'Пројекат има више фајлова него што овај задатак дозвољава.';
$string['filename'] = 'Име фајла';
$string['filesoftheproject'] = 'Фајлови пројекта';
$string['lang'] = 'Програмски језик';
$string['lang_help'] = 'Језик пројеката у овом задатку. Језик већ предатог пројекта се не мења када га овде промените.';
$string['mainfile'] = 'Главни програм';
$string['maxfiles'] = 'Највећи број фајлова';
$string['maxfiles_help'] = 'Највише фајлова које пројекат може да има, од 1 до 6. Први фајл је главни програм. Имена фајлова имају слова, цифре и доње црте, са једном екстензијом, а фајлови се не стављају у фолдере.';
$string['noassist'] = 'Без помоћи при куцању';
$string['noassist_help'] = 'Искључује допуњавање, савете и брзе поправке у едитору, као на контролном.';
$string['pluginname'] = 'CodeLab пројекат';
$string['privacy:metadata:assignmentid'] = 'ID задатка';
$string['privacy:metadata:countpurpose'] = 'Број фајлова пројекта.';
$string['privacy:metadata:filepurpose'] = 'Фајлови пројекта ученика.';
$string['privacy:metadata:langpurpose'] = 'Програмски језик пројекта.';
$string['privacy:metadata:submissionpurpose'] = 'ID предаје који повезује пројекат са предајом ученика.';
$string['privacy:metadata:tablepurpose'] = 'Чува опис пројекта сваке предаје.';
$string['privacy:path'] = 'Пројекат';
$string['renamefile'] = 'Преименуј';
$string['setmain'] = 'Постави за главни';
$string['starter'] = 'Почетни фајлови';
$string['starter_help'] = 'Фајлови са којима почиње сваки нови пројекат, на пример програм са деловима које ученик треба да доврши. Ученик који ништа не промени није ништа предао. Оставите празно за празан главни програм.';
$string['summary'] = 'Фајлова: {$a->files}, {$a->size}, {$a->lang}';
