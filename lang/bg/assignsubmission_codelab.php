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
 * Strings for component 'assignsubmission_codelab', language 'bg' (Bulgarian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Добавяне на файл';
$string['allowrun'] = 'Студентите могат да изпълняват програмата';
$string['autograde'] = 'Оценка от тестовете';
$string['autograde_help'] = 'Ако е отметнато, оценката е делът на тестовете, които проектът преминава, умножен по максималната оценка. Сървърът изпълнява тестовете, когато студентът предаде проекта (чернова не се оценява). Оценка, дадена от преподавател, никога не се променя. Необходими са тестове и оценка от тип Точки.';
$string['changefiles'] = 'Промяна на файловете на проекта';
$string['checktests'] = 'Проверка на тестовете';
$string['commentadd'] = 'Добавяне на коментар';
$string['commentdelete'] = 'Изтриване на коментар';
$string['commentdeleteconfirm'] = 'Да се изтрие ли този коментар?';
$string['commentlabel'] = 'Коментар към ред {$a}';
$string['commentline'] = 'Коментирайте този ред';
$string['commentoldline'] = 'Този ред вече не е във файла.';
$string['commentpick'] = 'Щракнете вляво от номерата на редовете (или натиснете Alt+M в кода), за да изберете реда, след което напишете коментара.';
$string['commentscount'] = 'Коментари на преподавателя към кода: {$a}';
$string['commentsnone'] = 'Все още няма коментари.';
$string['commentstitle'] = 'Коментари към кода';
$string['commentwhere'] = '{$a->file}, ред {$a->line}';
$string['confirmdelete'] = 'Да се изтрие ли файлът {$a}? Другите файлове остават.';
$string['default'] = 'Включено по подразбиране';
$string['default_help'] = 'Ако е зададено, този начин на предаване ще бъде включен по подразбиране за всички нови задания.';
$string['deletefile'] = 'Изтриване на файл';
$string['editorlabel'] = 'Код на файла';
$string['enabled'] = 'Проект CodeLab';
$string['enabled_help'] = 'Ако е включено, студентите пишат и предават проект с най-много 15 файла на език за програмиране в редактора на код CodeLab.';
$string['errorbinary'] = 'Могат да се предават само текстови файлове.';
$string['errorcommentempty'] = 'Коментарът е празен.';
$string['errorcommentline'] = 'За коментара са нужни файл от проекта и ред от него.';
$string['errorcommenttoolong'] = 'Един коментар има най-много {$a} знака.';
$string['errorcommenttoomany'] = 'Едно предаване има най-много {$a} коментара.';
$string['errorfolders'] = 'В това задание няма папки: напишете само името на файла.';
$string['errorinvalid'] = 'Файловете на проекта не можаха да бъдат прочетени.';
$string['errormainfolder'] = 'Главната програма не може да е в папка.';
$string['errorname'] = 'Име на файл не е позволено или се използва два пъти. Използвайте букви, цифри и долни черти с едно разширение, например main.py.';
$string['errornametaken'] = 'Вече има файл с това име.';
$string['errornosubmission'] = 'Студентът няма предадена работа.';
$string['errorpath'] = 'Името не е позволено. Използвайте латински букви, цифри и долни черти с едно разширение, а пред тях най-много три папки, например models/Shape.java. Папка не може да се казва prog, нито да носи името на файл.';
$string['errorsqlargs'] = 'Тестовете на задание по SQL нямат аргументи: премахнете редовете args:.';
$string['errortestfilelarge'] = 'Файлът с тестове е твърде голям: най-много 48 KB.';
$string['errortestfilemany'] = 'Файлът с тестове съдържа повече от 20 теста.';
$string['errortestfilenone'] = 'Във файла с тестове не е намерен нито един тест. В помощта е описано как се пише тест на този език; за Java и C# пишете само методите, без клас около тях.';
$string['errortestfilesame'] = 'Два теста във файла с тестове имат едно и също име.';
$string['errortests'] = 'Тестовете не са написани правилно: всеки тест се нуждае от вход, ред === и очакван изход, с ред --- между тестовете; входът и изходът са най-много по 4 KB.';
$string['errortoolarge'] = 'Файл е по-голям от 64 KB.';
$string['errortoomany'] = 'Проектът има повече файлове, отколкото позволява това задание.';
$string['errortoomanytests'] = 'Има повече от 10 теста.';
$string['errortotal'] = 'Всички файлове заедно са по-големи от 384 KB.';
$string['errorziplarge'] = 'Архивът е по-голям от 20 MB. Пропуснете папките, които създава средата за разработка.';
$string['errorzipnofiles'] = 'В архива няма текстови файлове, които могат да бъдат част от проекта.';
$string['errorzippassword'] = 'Архивът е защитен с парола. Създайте архив без парола.';
$string['errorzipread'] = 'Архивът не можа да бъде прочетен. Изберете ZIP файл.';
$string['errorzipsamename'] = 'В архива има повече от един файл с име {$a}. Файловете не се поставят в папки, затова всяко име може да се използва само веднъж.';
$string['errorzipsamepath'] = 'В архива има повече от един файл, който в проекта би се казвал {$a}.';
$string['errorziptoomany'] = 'Брой файлове в архива: {$a->count}, а това задание позволява {$a->max}. Нищо не е променено.';
$string['filename'] = 'Име на файла';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Файлове на проекта';
$string['folders'] = 'Разрешаване на папки';
$string['folders_help'] = 'Ако е отметнато, файловете на проекта могат да са в папки, най-много на три нива: пакети в Java, Models/ и Services/ в C#, модули в Python и JavaScript, заглавни файлове в C и C++. Студентът пише папката в името на файла, например models/Shape.java, а каченият ZIP архив запазва папките си. Главната програма никога не е в папка. За папките е нужен CodeLab runner 0.46, а с Jobe те не работят.';
$string['input'] = 'Вход на програмата';
$string['lang'] = 'Език за програмиране';
$string['lang_help'] = 'Езикът на проектите в това задание. Езикът на вече предаден проект не се променя, когато го промените тук.';
$string['mainfile'] = 'Главна програма';
$string['maxfiles'] = 'Максимален брой файлове';
$string['maxfiles_help'] = 'Най-големият брой файлове на проекта, от 1 до 15; по-стар CodeLab runner позволява 6. Файловете заедно са най-много 384 KB. Първият файл е главната програма. Имената на файловете се състоят от букви, цифри и долни черти, с едно разширение. Папките имат отделна настройка, ако сървърът ги поддържа.';
$string['noassist'] = 'Без помощ при писане';
$string['noassist_help'] = 'Изключва довършването, подсказките и бързите поправки в редактора, като на изпит.';
$string['pluginname'] = 'Проект CodeLab';
$string['privacy:comments'] = 'Коментари на преподавателя';
$string['privacy:metadata:assignmentid'] = 'Идентификатор на заданието';
$string['privacy:metadata:commentfile'] = 'Файлът от проекта, за който се отнася коментарът.';
$string['privacy:metadata:commentline'] = 'Редът от файла, за който се отнася коментарът.';
$string['privacy:metadata:commentpurpose'] = 'Съхранява коментарите на преподавател към редовете на проект.';
$string['privacy:metadata:commenttext'] = 'Текстът на коментара.';
$string['privacy:metadata:commenttime'] = 'Кога е написан коментарът.';
$string['privacy:metadata:commentuser'] = 'Преподавателят, който е написал коментара.';
$string['privacy:metadata:countpurpose'] = 'Броят на файловете в проекта.';
$string['privacy:metadata:filepurpose'] = 'Файловете от проекта на студента.';
$string['privacy:metadata:langpurpose'] = 'Езикът за програмиране на проекта.';
$string['privacy:metadata:submissionpurpose'] = 'Идентификаторът на предаването, който свързва проекта с предаденото от студента.';
$string['privacy:metadata:tablepurpose'] = 'Съхранява описанието на проекта от всяко предаване.';
$string['privacy:metadata:testpurpose'] = 'Резултатът от последната проверка на тестовете на проекта.';
$string['privacy:path'] = 'Проект';
$string['renamefile'] = 'Преименуване';
$string['rerunnone'] = 'Няма какво да се изпълни: заданието няма тестове или студентът няма запазени файлове.';
$string['reruntests'] = 'Повторно изпълнение на тестовете';
$string['reruntoomany'] = 'Проектът има 15 файла. С файл с тестове проектът може да има най-много 14, затова тестовете не могат да се изпълнят.';
$string['run'] = 'Изпълни';
$string['setmain'] = 'Направи главна';
$string['setup'] = 'Подготовка на базата данни (SQL)';
$string['setup_help'] = 'За езика MySQL: командите, които създават таблиците и редовете за заявката на студента, например CREATE TABLE и INSERT. Те се изпълняват преди заявката, всеки път в нова база данни. Бутонът „Изпълни“ при студентите използва същата подготовка, затова тя се изпраща до техния браузър: не поставяйте нищо тайно в нея. Тогава тестът съдържа SQL, който се изпълнява след заявката на студента (например SELECT, който проверява таблица), и очаквания изход от цялото изпълнение; оставете входа на теста празен, за да се провери само изходът от заявката. Редовете са в реда, който дава заявката.';
$string['showresults'] = 'Студентите виждат резултата от тестовете';
$string['showresults_help'] = 'Ако е отметнато, студентът, който проверява тестовете, вижда колко са преминати. Самите тестове никога не се показват. Преподавателят винаги вижда резултата за запазените файлове.';
$string['similarity'] = 'Сходни проекти';
$string['similarityback'] = 'Обратно към сходните проекти';
$string['similaritycolumn'] = 'Сходство';
$string['similaritycompare'] = 'Сравняване';
$string['similaritycompared'] = 'Сравнени проекти: {$a}.';
$string['similarityfirst'] = 'Първи проект';
$string['similaritylevel'] = 'Минимално сходство';
$string['similaritylimited'] = 'Показани са най-сходните двойки: {$a->shown} от {$a->found}. Изберете по-голямо сходство, за да видите по-малко двойки.';
$string['similaritymarked'] = 'Съвпадащите части са маркирани и имат един и същ номер от двете страни.';
$string['similaritynone'] = 'Няма два проекта със сходство поне {$a}%.';
$string['similaritynoparts'] = 'Нито една функция или клас не съвпада изцяло.';
$string['similaritynote'] = 'Проектите се сравняват по структурата на кода: интервалите, коментарите, имената на променливи и функции, редът на функциите и началните файлове не се броят. Нищо не се изпраща извън този сайт. Сходният код не е доказателство за преписване, особено при кратки задачи: разгледайте и двата проекта и говорете със студентите, преди да решите.';
$string['similaritypart'] = 'Част {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Съвпадащи части';
$string['similarityscore'] = 'Сходство: {$a}%';
$string['similaritysecond'] = 'Втори проект';
$string['similarityshort'] = 'Проекти с твърде малко собствен код за сравнение: {$a}.';
$string['similaritywhere'] = '{$a->file}, редове {$a->from}-{$a->to}';
$string['starter'] = 'Начални файлове';
$string['starter_help'] = 'Файловете, с които започва всеки нов проект, например програма с части, които студентът трябва да довърши. Студент, който не промени нищо, не е предал нищо. Оставете празно за празна главна програма.';
$string['starterchanges'] = 'Промени в началните файлове';
$string['starterchangesnote'] = 'В сравнение с началните файлове, каквито са сега в настройките на заданието: - е ред, който студентът е премахнал, + е ред, който студентът е добавил.';
$string['starterstatechanged'] = 'променен';
$string['starterstatedeleted'] = 'изтрит';
$string['starterstatenew'] = 'нов';
$string['starterstatesame'] = 'без промяна';
$string['stepmain'] = '„Стъпка“ и точките на прекъсване спират само в главната програма; другите файлове се изпълняват без спиране.';
$string['summary'] = 'Файлове: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'паметта свърши';
$string['testendoutput'] = 'програмата изведе твърде много';
$string['testendstop'] = 'програмата спря преди края на теста';
$string['testendtime'] = 'времето изтече';
$string['testerrorn'] = 'Тест {$a}: програмата не завърши (грешка, време или памет)';
$string['testfailedn'] = 'Тест {$a}: грешен изход';
$string['testfile'] = 'Файл с тестове';
$string['testfile_help'] = 'Модулни тестове, които извикват функциите и класовете на проекта. Сървърът ги изпълнява с файловете на студента; всеки тест се брои колкото тест по-горе. Най-много 20 теста, за Python, JavaScript, Java, C#, C и C++.

* Python: функции, чието име започва с test_, например <code>def test_add(): assert_eq(add(2, 3), 5)</code>, след <code>from main import add</code>. Работи и обикновен assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, след <code>const {add} = require("./main.js");</code>. Студентът трябва да експортира функциите с module.exports.
* Java: само методи и импорти, без клас, например <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: само методи и редове using, без клас, например <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C и C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, след #include на заглавен файл на студента или декларация.

Други проверки: assert_true, assert_false, assert_ne и assert_near (assertTrue, AssertTrue, ASSERT_TRUE в другите езици). Първо е стойността от програмата, после очакваната.

С файл с тестове проектът има най-много 14 файла (5 с по-стар CodeLab runner). Кажете на студентите точните имена на файловете, класовете и функциите. Файлът с тестове никога не се изпраща до браузъра на студент, но кодът на студента се изпълнява заедно с тестовете, затова оценката от тестовете не предпазва от умишлена измама: прегледайте и кода.';
$string['testfileproblem'] = 'Тестовете на преподавателя не можаха да започнат с вашия проект. Проверете дали няма грешки и дали имената на файловете, класовете, функциите и параметрите са тези от заданието.';
$string['testnotrun'] = 'не е изпълнен, защото предишни тестове спряха програмата';
$string['testpassedn'] = 'Тест {$a}: преминат';
$string['tests'] = 'Тестове';
$string['tests_help'] = 'Тестове, които сървърът изпълнява върху проекта на студент. Напишете входа на програмата, ред с три знака за равенство === и очаквания изход. Между тестовете поставете ред с три тирета ---, най-много 10 теста. Тестът може да започва с ред args: и аргументите от командния ред, разделени с интервали (двойните кавички запазват интервалите в един аргумент), например args: 3 "hello world"; най-много 16 аргумента. Входът и очакваният изход остават на сървъра. Интервалите в края на редовете и празните редове накрая не се броят.';
$string['testsbusy'] = 'Сървърът не може да изпълни тестовете сега. Опитайте отново след минута.';
$string['testsdone'] = 'Тестовете се изпълниха с вашите файлове. Запазете и предайте проекта.';
$string['testsnofolders'] = 'Сървърът не може да изпълни тестовете, защото не приема файлове в папки.';
$string['testsnone'] = 'Това задание няма тестове.';
$string['testsof'] = 'Тестове: преминати {$a->passed} от {$a->total}';
$string['testsshown'] = 'Преминати са {$a->passed} от {$a->total} теста.';
$string['testunitfailedn'] = 'Тест {$a}: непреминат';
$string['zipconfirm'] = 'Файловете от архива заменят всички файлове в редактора. Да се продължи ли?';
$string['zipdownload'] = 'Изтегляне на ZIP';
$string['zipfolders'] = 'Файловете не се поставят в папки, затова папките от архива са пропуснати: проверете импортите и имената на пакетите.';
$string['ziploaded'] = 'Заредено от архива: {$a}. Запазете промените, за да останат файловете.';
$string['zipmainmoved'] = 'Главната програма беше в папка ({$a}), а сега е извън нея: проверете какво импортира.';
$string['zipproject'] = 'Проект като ZIP архив';
$string['zipreplace'] = 'Замяна на файловете';
$string['zipskipped'] = 'Не са заредени (файлове на проект от среда за разработка, непозволени имена, двоични файлове или файлове над 64 KB): {$a}.';
$string['zipupload'] = 'Качване на ZIP';
