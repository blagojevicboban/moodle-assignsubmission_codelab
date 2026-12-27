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
$string['autograde'] = 'Оцена из тестова';
$string['autograde_help'] = 'Ако је укључено, оцена је удео тестова које пројекат пролази, помножен највећом оценом. Сервер покреће тестове када ученик преда пројекат (нацрт се не оцењује). Оцена коју је дао наставник се никад не мења. Потребни су тестови и оцена типа Поени.';
$string['changefiles'] = 'Измена фајлова пројекта';
$string['checktests'] = 'Провери тестове';
$string['commentadd'] = 'Додај коментар';
$string['commentdelete'] = 'Обриши коментар';
$string['commentdeleteconfirm'] = 'Обрисати овај коментар?';
$string['commentlabel'] = 'Коментар на линију {$a}';
$string['commentline'] = 'Коментариши ову линију';
$string['commentoldline'] = 'Ове линије више нема у фајлу.';
$string['commentpick'] = 'Кликните лево од бројева линија (или притисните Alt+M у коду) да изаберете линију, па напишите коментар.';
$string['commentscount'] = 'Коментара наставника на коду: {$a}';
$string['commentsnone'] = 'Још нема коментара.';
$string['commentstitle'] = 'Коментари на код';
$string['commentwhere'] = '{$a->file}, линија {$a->line}';
$string['confirmdelete'] = 'Обрисати фајл {$a}? Остали фајлови остају.';
$string['default'] = 'Подразумевано укључено';
$string['default_help'] = 'Ако је постављено, овај начин предаје биће подразумевано укључен у свим новим задацима.';
$string['deletefile'] = 'Обриши фајл';
$string['editorlabel'] = 'Код фајла';
$string['enabled'] = 'CodeLab пројекат';
$string['enabled_help'] = 'Када је укључено, ученици у CodeLab едитору кода пишу и предају пројекат од највише 15 фајлова у програмском језику.';
$string['errorbinary'] = 'Могу да се предају само текстуални фајлови.';
$string['errorcommentempty'] = 'Коментар је празан.';
$string['errorcommentline'] = 'Коментар тражи фајл пројекта и његову линију.';
$string['errorcommenttoolong'] = 'Коментар има највише {$a} знакова.';
$string['errorcommenttoomany'] = 'Предаја има највише {$a} коментара.';
$string['errorfolders'] = 'У овом задатку нема фолдера: упишите само име фајла.';
$string['errorinvalid'] = 'Фајлови пројекта нису могли да се прочитају.';
$string['errormainfolder'] = 'Главни програм не може да буде у фолдеру.';
$string['errorname'] = 'Име фајла није дозвољено или се користи двапут. Користите слова, цифре и доње црте са једном екстензијом, на пример main.py.';
$string['errornametaken'] = 'Фајл са овим именом већ постоји.';
$string['errornosubmission'] = 'Ученик нема предају.';
$string['errorpath'] = 'Име није дозвољено. Користите слова енглеске абецеде, цифре и доњу црту, са једном екстензијом, и највише три фолдера испред, на пример models/Shape.java. Фолдер не може да се зове prog нити исто као неки фајл.';
$string['errorsqlargs'] = 'Тестови SQL задатка немају аргументе: уклоните редове args:.';
$string['errortestfilelarge'] = 'Тест фајл је превелик: највише 48 KB.';
$string['errortestfilemany'] = 'Тест фајл има више од 20 тестова.';
$string['errortestfilenone'] = 'У тест фајлу није нађен ниједан тест. У помоћи пише како се тест пише у овом језику; за Java и C# пишу се само методе, без класе око њих.';
$string['errortestfilesame'] = 'Два теста у тест фајлу имају исто име.';
$string['errortests'] = 'Тестови нису исправно написани: сваки тест тражи улаз, ред ===, па очекивани излаз, а између тестова је ред ---; улаз и излаз имају највише 4 KB.';
$string['errortoolarge'] = 'Неки фајл је већи од 64 KB.';
$string['errortoomany'] = 'Пројекат има више фајлова него што овај задатак дозвољава.';
$string['errortoomanytests'] = 'Тестова има више од 10.';
$string['errortotal'] = 'Сви фајлови заједно су већи од 384 KB.';
$string['errorziplarge'] = 'Архива је већа од 20 MB. Изоставите фолдере које прави развојно окружење.';
$string['errorzipnofiles'] = 'У архиви нема текстуалних фајлова који могу да буду део пројекта.';
$string['errorzippassword'] = 'Архива је заштићена лозинком. Направите архиву без лозинке.';
$string['errorzipread'] = 'Архива није могла да се прочита. Изаберите ZIP фајл.';
$string['errorzipsamename'] = 'У архиви има више фајлова са именом {$a}. Фајлови се не стављају у фолдере, па свако име може да се користи само једном.';
$string['errorzipsamepath'] = 'У архиви има више фајлова који би у пројекту били {$a}.';
$string['errorziptoomany'] = 'Архива има {$a->count} фајлова, а овај задатак дозвољава {$a->max}. Ништа није промењено.';
$string['filename'] = 'Име фајла';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Фајлови пројекта';
$string['folders'] = 'Дозволи фолдере';
$string['folders_help'] = 'Ако је укључено, фајлови пројекта могу да буду у фолдерима, највише три у дубину: пакети у Јави, Models/ и Services/ у језику C#, модули у Pythonu и JavaScriptu, заглавља у C и C++. Ученик уписује фолдер у име фајла, на пример models/Shape.java, а ZIP архива задржава своје фолдере. Главни програм никад није у фолдеру. За фолдере је потребан CodeLab runner 0.46, а на Jobe серверу не раде.';
$string['input'] = 'Улаз програма';
$string['lang'] = 'Програмски језик';
$string['lang_help'] = 'Језик пројеката у овом задатку. Језик већ предатог пројекта се не мења када га овде промените.';
$string['mainfile'] = 'Главни програм';
$string['maxfiles'] = 'Највећи број фајлова';
$string['maxfiles_help'] = 'Највише фајлова које пројекат може да има, од 1 до 15; старији CodeLab runner дозвољава 6. Сви фајлови заједно имају највише 384 KB. Први фајл је главни програм. Имена фајлова имају слова, цифре и доње црте, са једном екстензијом. Фолдери се дозвољавају посебним подешавањем, ако их сервер подржава.';
$string['noassist'] = 'Без помоћи при куцању';
$string['noassist_help'] = 'Искључује допуњавање, савете и брзе поправке у едитору, као на контролном.';
$string['pluginname'] = 'CodeLab пројекат';
$string['privacy:comments'] = 'Коментари наставника';
$string['privacy:metadata:assignmentid'] = 'ID задатка';
$string['privacy:metadata:commentfile'] = 'Фајл пројекта на који се коментар односи.';
$string['privacy:metadata:commentline'] = 'Линија фајла на коју се коментар односи.';
$string['privacy:metadata:commentpurpose'] = 'Чува коментаре наставника на линије пројекта.';
$string['privacy:metadata:commenttext'] = 'Текст коментара.';
$string['privacy:metadata:commenttime'] = 'Када је коментар написан.';
$string['privacy:metadata:commentuser'] = 'Наставник који је написао коментар.';
$string['privacy:metadata:countpurpose'] = 'Број фајлова пројекта.';
$string['privacy:metadata:filepurpose'] = 'Фајлови пројекта ученика.';
$string['privacy:metadata:langpurpose'] = 'Програмски језик пројекта.';
$string['privacy:metadata:submissionpurpose'] = 'ID предаје који повезује пројекат са предајом ученика.';
$string['privacy:metadata:tablepurpose'] = 'Чува опис пројекта сваке предаје.';
$string['privacy:metadata:testpurpose'] = 'Резултат последње провере тестова пројекта.';
$string['privacy:path'] = 'Пројекат';
$string['renamefile'] = 'Преименуј';
$string['rerunnone'] = 'Нема шта да се покрене: задатак нема тестове или ученик нема сачуване фајлове.';
$string['reruntests'] = 'Поново покрени тестове';
$string['reruntoomany'] = 'Пројекат има 15 фајлова. Уз тест фајл пројекат може да има највише 14, па тестови не могу да се покрену.';
$string['run'] = 'Покрени';
$string['setmain'] = 'Постави за главни';
$string['setup'] = 'Припрема базе (SQL)';
$string['setup_help'] = 'За језик MySQL: наредбе које праве табеле и редове над којима ради упит ученика, на пример CREATE TABLE и INSERT. Извршавају се пре упита, сваки пут над свежом базом. Дугме Run ученика користи исту припрему, па се она шаље у његов прегледач: не стављајте тајне у њу. Тест тада садржи SQL који се извршава после упита ученика (на пример SELECT који проверава табелу) и очекивани излаз целог извршавања; оставите улаз теста празан да се проверава само излаз упита. Редови стижу редом којим их упит даје.';
$string['showresults'] = 'Ученици виде резултат тестова';
$string['showresults_help'] = 'Ако је укључено, ученик који провери тестове види колико их је прошло. Сами тестови се никад не приказују. Наставник увек види резултат за сачуване фајлове.';
$string['similarity'] = 'Слични пројекти';
$string['similarityback'] = 'Назад на сличне пројекте';
$string['similaritycolumn'] = 'Сличност';
$string['similaritycompare'] = 'Упореди';
$string['similaritycompared'] = 'Упоређено пројеката: {$a}.';
$string['similarityfirst'] = 'Први пројекат';
$string['similaritylevel'] = 'Најмања сличност';
$string['similaritylimited'] = 'Приказано је {$a->shown} најсличнијих парова од {$a->found}. Изаберите већу сличност да бисте видели мање парова.';
$string['similaritymarked'] = 'Делови који се поклапају су означени и имају исти број на обе стране.';
$string['similaritynone'] = 'Нема два пројекта која су слична бар {$a}%.';
$string['similaritynoparts'] = 'Ниједна функција или класа се не поклапа као целина.';
$string['similaritynote'] = 'Пројекти се пореде по структури кода: размаци, коментари, имена променљивих и функција, редослед функција и почетни фајлови се не рачунају. Ништа се не шаље ван овог сајта. Сличан код није доказ преписивања, поготово у кратким задацима: погледајте оба пројекта и разговарајте са ученицима пре него што одлучите.';
$string['similaritypart'] = 'Део {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Делови који се поклапају';
$string['similarityscore'] = 'Сличност: {$a}%';
$string['similaritysecond'] = 'Други пројекат';
$string['similarityshort'] = 'Пројеката са премало сопственог кода за поређење: {$a}.';
$string['similaritywhere'] = '{$a->file}, линије {$a->from}-{$a->to}';
$string['starter'] = 'Почетни фајлови';
$string['starter_help'] = 'Фајлови са којима почиње сваки нови пројекат, на пример програм са деловима које ученик треба да доврши. Ученик који ништа не промени није ништа предао. Оставите празно за празан главни програм.';
$string['starterchanges'] = 'Измене у почетним фајловима';
$string['starterchangesnote'] = 'Поређење са почетним фајловима какви су сада у подешавањима задатка: - је линија коју је ученик уклонио, + је линија коју је ученик додао.';
$string['starterstatechanged'] = 'измењен';
$string['starterstatedeleted'] = 'обрисан';
$string['starterstatenew'] = 'нов';
$string['starterstatesame'] = 'није мењан';
$string['stepmain'] = 'Корак и тачке прекида заустављају само главни програм; остали фајлови се извршавају без заустављања.';
$string['summary'] = 'Фајлова: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'понестало је меморије';
$string['testendoutput'] = 'програм је исписао превише';
$string['testendstop'] = 'програм се зауставио пре краја теста';
$string['testendtime'] = 'истекло је време';
$string['testerrorn'] = 'Тест {$a}: програм се није завршио (грешка, време или меморија)';
$string['testfailedn'] = 'Тест {$a}: погрешан излаз';
$string['testfile'] = 'Тест фајл';
$string['testfile_help'] = 'Јединични тестови који позивају функције и класе пројекта. Сервер их покреће заједно са фајловима ученика, а сваки тест вреди исто као тест изнад. Највише 20 тестова, за Python, JavaScript, Java, C#, C и C++.

* Python: функције чије име почиње са test_, на пример <code>def test_add(): assert_eq(add(2, 3), 5)</code>, после <code>from main import add</code>. Ради и обичан assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, после <code>const {add} = require("./main.js");</code>. Ученик мора да извезе функције помоћу module.exports.
* Java: само методе и import линије, без класе, на пример <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: само методе и using линије, без класе, на пример <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C и C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, после #include заглавља ученика или декларације.

Остале провере: assert_true, assert_false, assert_ne и assert_near (assertTrue, AssertTrue, ASSERT_TRUE у осталим језицима). Прво иде вредност из програма, па очекивана.

Уз тест фајл пројекат има највише 14 фајлова (5 ако је CodeLab runner старији). Ученицима напишите тачна имена фајлова, класа и функција. Тест фајл се никад не шаље у прегледач ученика, али код ученика ради заједно са тестовима, па оцена из тестова није доказ против намерног варања: погледајте и код.';
$string['testfileproblem'] = 'Тестови наставника нису могли да се покрену са вашим пројектом. Проверите да ли пројекат ради без грешака и да ли су имена фајлова, класа, функција и параметара иста као у задатку.';
$string['testnotrun'] = 'није покренут, јер су тестови пре њега зауставили програм';
$string['testpassedn'] = 'Тест {$a}: прошао';
$string['tests'] = 'Тестови';
$string['tests_help'] = 'Тестови које сервер покреће над пројектом ученика. Напишите улаз програма, ред са три знака једнакости ===, па очекивани излаз. Између тестова ставите ред са три цртице ---, највише 10 тестова. Тест може да почне редом args: и аргументима командне линије раздвојеним размацима (наводници чувају размаке унутар једног аргумента), на пример args: 3 "hello world"; највише 16 аргумената. Улаз и очекивани излаз остају на серверу. Размаци на крају редова и празни редови на крају се не рачунају.';
$string['testsbusy'] = 'Сервер сада не може да покрене тестове. Покушајте за минут.';
$string['testsdone'] = 'Тестови су покренути над вашим фајловима. Сачувајте и предајте пројекат.';
$string['testsnofolders'] = 'Сервер не може да покрене тестове, јер не прима фајлове у фолдерима.';
$string['testsnone'] = 'Овај задатак нема тестове.';
$string['testsof'] = 'Тестови: прошло {$a->passed} од {$a->total}';
$string['testsshown'] = 'Прошло је {$a->passed} од {$a->total} тестова.';
$string['testunitfailedn'] = 'Тест {$a}: није прошао';
$string['zipconfirm'] = 'Фајлови из архиве замењују све фајлове у едитору. Наставити?';
$string['zipdownload'] = 'Преузми ZIP';
$string['zipfolders'] = 'Фајлови се не стављају у фолдере, па су фолдери из архиве изостављени: проверите увозе и имена пакета.';
$string['ziploaded'] = 'Учитано из архиве: {$a}. Сачувајте измене да би фајлови остали.';
$string['zipmainmoved'] = 'Главни програм је био у фолдеру ({$a}), а сада је ван њега: проверите шта увози.';
$string['zipproject'] = 'Пројекат као ZIP архива';
$string['zipreplace'] = 'Замени фајлове';
$string['zipskipped'] = 'Није учитано (пројектни фајлови развојног окружења, недозвољена имена, бинарни фајлови или фајлови већи од 64 KB): {$a}.';
$string['zipupload'] = 'Отпреми ZIP';
