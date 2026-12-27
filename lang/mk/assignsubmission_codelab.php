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
 * Strings for component 'assignsubmission_codelab', language 'mk' (Macedonian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Додај датотека';
$string['allowrun'] = 'Студентите можат да ја извршат програмата';
$string['autograde'] = 'Оценка од тестовите';
$string['autograde_help'] = 'Ако е означено, оценката е делот од тестовите што проектот ги поминува, помножен со највисоката оценка. Серверот ги извршува тестовите кога студентот го предава проектот (нацрт не се оценува). Оценка што ја дал наставник никогаш не се менува. Потребни се тестови и оценка од типот Поени.';
$string['changefiles'] = 'Промени ги датотеките на проектот';
$string['checktests'] = 'Провери ги тестовите';
$string['commentadd'] = 'Додај коментар';
$string['commentdelete'] = 'Избриши коментар';
$string['commentdeleteconfirm'] = 'Да се избрише овој коментар?';
$string['commentlabel'] = 'Коментар за редот {$a}';
$string['commentline'] = 'Коментирај го овој ред';
$string['commentoldline'] = 'Овој ред веќе го нема во датотеката.';
$string['commentpick'] = 'Кликнете лево од броевите на редовите (или притиснете Alt+M во кодот) за да го изберете редот, па напишете го коментарот.';
$string['commentscount'] = 'Коментари на наставникот за кодот: {$a}';
$string['commentsnone'] = 'Сè уште нема коментари.';
$string['commentstitle'] = 'Коментари за кодот';
$string['commentwhere'] = '{$a->file}, ред {$a->line}';
$string['confirmdelete'] = 'Да се избрише датотеката {$a}? Другите датотеки остануваат.';
$string['default'] = 'Стандардно овозможено';
$string['default_help'] = 'Ако е поставено, овој начин на предавање ќе биде стандардно овозможен за сите нови задачи.';
$string['deletefile'] = 'Избриши датотека';
$string['editorlabel'] = 'Код на датотеката';
$string['enabled'] = 'CodeLab проект';
$string['enabled_help'] = 'Ако е овозможено, студентите пишуваат и предаваат проект од најмногу 15 датотеки на програмски јазик, во уредувачот на код CodeLab.';
$string['errorbinary'] = 'Може да се предадат само текстуални датотеки.';
$string['errorcommentempty'] = 'Коментарот е празен.';
$string['errorcommentline'] = 'На коментарот му треба датотека од проектот и ред од неа.';
$string['errorcommenttoolong'] = 'Коментарот има најмногу {$a} знаци.';
$string['errorcommenttoomany'] = 'Предавањето има најмногу {$a} коментари.';
$string['errorfolders'] = 'Во оваа задача нема папки: напишете го само името на датотеката.';
$string['errorinvalid'] = 'Датотеките на проектот не можеа да се прочитаат.';
$string['errormainfolder'] = 'Главната програма не може да биде во папка.';
$string['errorname'] = 'Името на датотеката не е дозволено или се користи двапати. Користете букви, цифри и долни црти со една наставка, на пример main.py.';
$string['errornametaken'] = 'Веќе постои датотека со ова име.';
$string['errornosubmission'] = 'Студентот нема предавање.';
$string['errorpath'] = 'Името не е дозволено. Користете букви од англиската азбука, цифри и долни црти со една наставка, а пред нив најмногу три папки, на пример models/Shape.java. Папката не смее да се вика prog ниту исто како некоја датотека.';
$string['errorsqlargs'] = 'Тестовите на SQL задача немаат аргументи: отстранете ги редовите args:.';
$string['errortestfilelarge'] = 'Датотеката со тестови е преголема: најмногу 48 KB.';
$string['errortestfilemany'] = 'Датотеката со тестови има повеќе од 20 тестови.';
$string['errortestfilenone'] = 'Во датотеката со тестови не е најден ниту еден тест. Во помошта пишува како се пишува тест на овој јазик; во Java и C# пишувајте само методи, без класа околу нив.';
$string['errortestfilesame'] = 'Два теста во датотеката со тестови имаат исто име.';
$string['errortests'] = 'Тестовите не се правилно напишани: на секој тест му треба влез, ред === и очекуван излез, со ред --- меѓу тестовите; влезот и излезот имаат најмногу по 4 KB.';
$string['errortoolarge'] = 'Датотека е поголема од 64 KB.';
$string['errortoomany'] = 'Проектот има повеќе датотеки отколку што дозволува оваа задача.';
$string['errortoomanytests'] = 'Има повеќе од 10 тестови.';
$string['errortotal'] = 'Сите датотеки заедно се поголеми од 384 KB.';
$string['errorziplarge'] = 'Архивата е поголема од 20 MB. Изоставете ги папките што ги прави IDE.';
$string['errorzipnofiles'] = 'Архивата нема текстуални датотеки што можат да бидат дел од проектот.';
$string['errorzippassword'] = 'Архивата е заштитена со лозинка. Направете архива без лозинка.';
$string['errorzipread'] = 'Архивата не можеше да се прочита. Изберете ZIP датотека.';
$string['errorzipsamename'] = 'Архивата има повеќе од една датотека со име {$a}. Датотеките не се ставаат во папки, па секое име може да се користи само еднаш.';
$string['errorzipsamepath'] = 'Архивата има повеќе од една датотека што во проектот би се викала {$a}.';
$string['errorziptoomany'] = 'Број на датотеки во архивата: {$a->count}, а оваа задача дозволува {$a->max}. Ништо не е променето.';
$string['filename'] = 'Име на датотеката';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Датотеки на проектот';
$string['folders'] = 'Дозволи папки';
$string['folders_help'] = 'Ако е означено, датотеките на проектот можат да бидат во папки, најмногу три нивоа: пакети во Java, Models/ и Services/ во C#, модули во Python и JavaScript, заглавија во C и C++. Студентот ја пишува папката во името на датотеката, на пример models/Shape.java, а прикачената ZIP архива ги задржува своите папки. Главната програма никогаш не е во папка. За папките е потребен CodeLab runner 0.46, а на Jobe не работат.';
$string['input'] = 'Влез на програмата';
$string['lang'] = 'Програмски јазик';
$string['lang_help'] = 'Јазикот на проектите во оваа задача. Јазикот на веќе предаден проект не се менува кога ќе го промените тука.';
$string['mainfile'] = 'Главна програма';
$string['maxfiles'] = 'Најголем број датотеки';
$string['maxfiles_help'] = 'Најголемиот број датотеки на проектот, од 1 до 15; постар CodeLab runner дозволува 6. Датотеките заедно имаат најмногу 384 KB. Првата датотека е главната програма. Имињата на датотеките имаат букви, цифри и долни црти, со една наставка. Папките имаат своја поставка, ако серверот ги поддржува.';
$string['noassist'] = 'Без помош при пишување';
$string['noassist_help'] = 'Го исклучува дополнувањето, советите и брзите поправки во уредувачот, како на испит.';
$string['pluginname'] = 'CodeLab проект';
$string['privacy:comments'] = 'Коментари на наставникот';
$string['privacy:metadata:assignmentid'] = 'ID на задачата';
$string['privacy:metadata:commentfile'] = 'Датотеката на проектот на која се однесува коментарот.';
$string['privacy:metadata:commentline'] = 'Редот од датотеката на кој се однесува коментарот.';
$string['privacy:metadata:commentpurpose'] = 'Ги чува коментарите на наставникот за редовите на проектот.';
$string['privacy:metadata:commenttext'] = 'Текстот на коментарот.';
$string['privacy:metadata:commenttime'] = 'Кога е напишан коментарот.';
$string['privacy:metadata:commentuser'] = 'Наставникот што го напишал коментарот.';
$string['privacy:metadata:countpurpose'] = 'Бројот на датотеки на проектот.';
$string['privacy:metadata:filepurpose'] = 'Датотеките на проектот на студентот.';
$string['privacy:metadata:langpurpose'] = 'Програмскиот јазик на проектот.';
$string['privacy:metadata:submissionpurpose'] = 'ID на предавањето што го поврзува проектот со предавањето на студентот.';
$string['privacy:metadata:tablepurpose'] = 'Го чува описот на проектот од секое предавање.';
$string['privacy:metadata:testpurpose'] = 'Резултатот од последната проверка на тестовите на проектот.';
$string['privacy:path'] = 'Проект';
$string['renamefile'] = 'Преименувај';
$string['rerunnone'] = 'Нема што да се изврши: задачата нема тестови или студентот нема зачувани датотеки.';
$string['reruntests'] = 'Изврши ги тестовите повторно';
$string['reruntoomany'] = 'Проектот има 15 датотеки. Со датотека со тестови проектот може да има најмногу 14, па тестовите не можат да се извршат.';
$string['run'] = 'Изврши';
$string['setmain'] = 'Постави како главна';
$string['setup'] = 'Подготовка на базата на податоци (SQL)';
$string['setup_help'] = 'За јазикот MySQL: наредбите што ги создаваат табелите и редовите за барањето на студентот, на пример CREATE TABLE и INSERT. Се извршуваат пред барањето, секогаш во нова база. Копчето Изврши кај студентите ја користи истата подготовка, па таа се испраќа во нивниот прелистувач: не ставајте ништо тајно во неа. Тестот тогаш содржи SQL што се извршува по барањето на студентот (на пример SELECT што проверува табела) и очекуваниот излез од целото извршување; оставете го влезот на тестот празен за да се провери само излезот од барањето. Редовите се по редоследот што го дава барањето.';
$string['showresults'] = 'Студентите го гледаат резултатот од тестовите';
$string['showresults_help'] = 'Ако е означено, студентот што ги проверува тестовите гледа колку се поминати. Самите тестови никогаш не се прикажуваат. Наставникот секогаш го гледа резултатот за зачуваните датотеки.';
$string['similarity'] = 'Слични проекти';
$string['similarityback'] = 'Назад кон сличните проекти';
$string['similaritycolumn'] = 'Сличност';
$string['similaritycompare'] = 'Спореди';
$string['similaritycompared'] = 'Споредени проекти: {$a}.';
$string['similarityfirst'] = 'Прв проект';
$string['similaritylevel'] = 'Најмала сличност';
$string['similaritylimited'] = 'Прикажани се најсличните парови: {$a->shown} од {$a->found}. Изберете поголема сличност за да видите помалку парови.';
$string['similaritymarked'] = 'Деловите што се совпаѓаат се означени и имаат ист број од двете страни.';
$string['similaritynone'] = 'Нема два проекта што се слични најмалку {$a}%.';
$string['similaritynoparts'] = 'Ниту една функција или класа не се совпаѓа во целост.';
$string['similaritynote'] = 'Проектите се споредуваат според структурата на кодот: празните места, коментарите, имињата на променливите и функциите, редоследот на функциите и почетните датотеки не се сметаат. Ништо не се испраќа надвор од оваа страница. Сличен код не е доказ за препишување, особено кај кратки задачи: пред да одлучите, погледнете ги двата проекта и разговарајте со студентите.';
$string['similaritypart'] = 'Дел {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Делови што се совпаѓаат';
$string['similarityscore'] = 'Сличност: {$a}%';
$string['similaritysecond'] = 'Втор проект';
$string['similarityshort'] = 'Проекти со премалку сопствен код за споредба: {$a}.';
$string['similaritywhere'] = '{$a->file}, редови {$a->from}-{$a->to}';
$string['starter'] = 'Почетни датотеки';
$string['starter_help'] = 'Датотеките со кои почнува секој нов проект, на пример програма со делови што студентот треба да ги доврши. Студент што ништо не менува не предал ништо. Оставете празно за празна главна програма.';
$string['starterchanges'] = 'Промени во почетните датотеки';
$string['starterchangesnote'] = 'Споредено со почетните датотеки какви што се сега во поставките на задачата: - е ред што студентот го отстранил, + е ред што студентот го додал.';
$string['starterstatechanged'] = 'променета';
$string['starterstatedeleted'] = 'избришана';
$string['starterstatenew'] = 'нова';
$string['starterstatesame'] = 'без промени';
$string['stepmain'] = 'Чекор и точките на прекин запираат само во главната програма; другите датотеки се извршуваат без запирање.';
$string['summary'] = 'Датотеки: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'снема меморија';
$string['testendoutput'] = 'програмата испечати премногу';
$string['testendstop'] = 'програмата запре пред крајот на тестот';
$string['testendtime'] = 'времето истече';
$string['testerrorn'] = 'Тест {$a}: програмата не заврши (грешка, време или меморија)';
$string['testfailedn'] = 'Тест {$a}: погрешен излез';
$string['testfile'] = 'Датотека со тестови';
$string['testfile_help'] = 'Единечни тестови што ги повикуваат функциите и класите на проектот. Серверот ги извршува со датотеките на студентот; секој тест вреди исто како тест погоре. Најмногу 20 тестови, за Python, JavaScript, Java, C#, C и C++.

* Python: функции чие име почнува со test_, на пример <code>def test_add(): assert_eq(add(2, 3), 5)</code>, по <code>from main import add</code>. Работи и обичен assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, по <code>const {add} = require("./main.js");</code>. Студентот мора да ги извезе функциите со module.exports.
* Java: само методи и увози, без класа, на пример <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: само методи и редови using, без класа, на пример <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C и C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, по #include на заглавие од студентот или декларација.

Други проверки: assert_true, assert_false, assert_ne и assert_near (assertTrue, AssertTrue, ASSERT_TRUE во другите јазици). Прво доаѓа вредноста од програмата, потоа очекуваната.

Со датотека со тестови проектот има најмногу 14 датотеки (5 со постар CodeLab runner). Кажете им на студентите ги точните имиња на датотеките, класите и функциите. Датотеката со тестови никогаш не се испраќа во прелистувачот на студентот, но кодот на студентот се извршува заедно со тестовите, па оценката од тестовите не штити од намерно мамење: погледнете го и кодот.';
$string['testfileproblem'] = 'Тестовите на наставникот не можеа да почнат со вашиот проект. Проверете дали нема грешки и дали имињата на датотеките, класите, функциите и параметрите се оние од задачата.';
$string['testnotrun'] = 'не е извршен, бидејќи претходните тестови ја запреа програмата';
$string['testpassedn'] = 'Тест {$a}: поминат';
$string['tests'] = 'Тестови';
$string['tests_help'] = 'Тестови што серверот ги извршува на проектот на студентот. Напишете го влезот на програмата, ред со три знаци за еднаквост === и очекуваниот излез. Меѓу тестовите ставете ред со три цртички ---, најмногу 10 тестови. Тестот може да почне со ред args: и аргументите од командната линија одделени со празни места (двојните наводници ги задржуваат празните места во еден аргумент), на пример args: 3 "hello world"; најмногу 16 аргументи. Влезот и очекуваниот излез остануваат на серверот. Празните места на краевите од редовите и празните редови на крајот не се сметаат.';
$string['testsbusy'] = 'Серверот сега не може да ги изврши тестовите. Обидете се повторно за една минута.';
$string['testsdone'] = 'Тестовите се извршија на вашите датотеки. Зачувајте го и предајте го проектот.';
$string['testsnofolders'] = 'Серверот не може да ги изврши тестовите, бидејќи не прима датотеки во папки.';
$string['testsnone'] = 'Оваа задача нема тестови.';
$string['testsof'] = 'Тестови: поминати {$a->passed} од {$a->total}';
$string['testsshown'] = 'Поминати се {$a->passed} од {$a->total} тестови.';
$string['testunitfailedn'] = 'Тест {$a}: не е поминат';
$string['zipconfirm'] = 'Датотеките од архивата ги заменуваат сите датотеки во уредувачот. Да се продолжи?';
$string['zipdownload'] = 'Преземи ZIP';
$string['zipfolders'] = 'Датотеките не се ставаат во папки, па папките од архивата се изоставени: проверете ги увозите и имињата на пакетите.';
$string['ziploaded'] = 'Вчитано од архивата: {$a}. Зачувајте ги промените за датотеките да останат.';
$string['zipmainmoved'] = 'Главната програма беше во папка ({$a}), а сега е надвор од неа: проверете што увезува.';
$string['zipproject'] = 'Проект како ZIP архива';
$string['zipreplace'] = 'Замени ги датотеките';
$string['zipskipped'] = 'Не е вчитано (проектни датотеки на IDE, недозволени имиња, бинарни датотеки или датотеки над 64 KB): {$a}.';
$string['zipupload'] = 'Прикачи ZIP';
