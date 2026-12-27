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
 * Strings for component 'assignsubmission_codelab', language 'uk' (Ukrainian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Додати файл';
$string['allowrun'] = 'Студенти можуть запускати програму';
$string['autograde'] = 'Оцінка за тестами';
$string['autograde_help'] = 'Якщо позначено, оцінка дорівнює частці тестів, які проходить проєкт, помноженій на максимальну оцінку. Сервер запускає тести, коли студент надсилає проєкт (чернетка не оцінюється). Оцінка, яку поставив викладач, ніколи не змінюється. Потрібні тести й оцінка типу «Бали».';
$string['changefiles'] = 'Змінити файли проєкту';
$string['checktests'] = 'Перевірити тести';
$string['commentadd'] = 'Додати коментар';
$string['commentdelete'] = 'Видалити коментар';
$string['commentdeleteconfirm'] = 'Видалити цей коментар?';
$string['commentlabel'] = 'Коментар до рядка {$a}';
$string['commentline'] = 'Прокоментувати цей рядок';
$string['commentoldline'] = 'Цього рядка більше немає у файлі.';
$string['commentpick'] = 'Клацніть ліворуч від номерів рядків (або натисніть Alt+M у коді), щоб вибрати рядок, а потім напишіть коментар.';
$string['commentscount'] = 'Коментарі викладача до коду: {$a}';
$string['commentsnone'] = 'Коментарів ще немає.';
$string['commentstitle'] = 'Коментарі до коду';
$string['commentwhere'] = '{$a->file}, рядок {$a->line}';
$string['confirmdelete'] = 'Видалити файл {$a}? Інші файли залишаться.';
$string['default'] = 'Увімкнено за замовчуванням';
$string['default_help'] = 'Якщо задано, цей спосіб відповіді буде ввімкнено за замовчуванням у всіх нових завданнях.';
$string['deletefile'] = 'Видалити файл';
$string['editorlabel'] = 'Код файлу';
$string['enabled'] = 'Проєкт CodeLab';
$string['enabled_help'] = 'Якщо ввімкнено, студенти пишуть і надсилають проєкт із щонайбільше 15 файлів мовою програмування в редакторі коду CodeLab.';
$string['errorbinary'] = 'Можна надіслати лише текстові файли.';
$string['errorcommentempty'] = 'Коментар порожній.';
$string['errorcommentline'] = 'Для коментаря потрібні файл проєкту та рядок у ньому.';
$string['errorcommenttoolong'] = 'У коментарі може бути щонайбільше {$a} символів.';
$string['errorcommenttoomany'] = 'В одній відповіді може бути щонайбільше {$a} коментарів.';
$string['errorfolders'] = 'У цьому завданні немає папок: напишіть лише ім\'я файлу.';
$string['errorinvalid'] = 'Не вдалося прочитати файли проєкту.';
$string['errormainfolder'] = 'Головна програма не може бути в папці.';
$string['errorname'] = 'Ім\'я файлу недозволене або використане двічі. Використовуйте літери, цифри та підкреслення з одним розширенням, наприклад main.py.';
$string['errornametaken'] = 'Файл із таким ім\'ям уже є.';
$string['errornosubmission'] = 'Студент нічого не надіслав.';
$string['errorpath'] = 'Ім\'я недозволене. Використовуйте латинські літери, цифри та підкреслення з одним розширенням, а перед ними щонайбільше три папки, наприклад models/Shape.java. Папка не може називатися prog або так само, як файл.';
$string['errorsqlargs'] = 'Тести завдання з SQL не мають аргументів: видаліть рядки args:.';
$string['errortestfilelarge'] = 'Файл із тестами завеликий: щонайбільше 48 КБ.';
$string['errortestfilemany'] = 'У файлі з тестами понад 20 тестів.';
$string['errortestfilenone'] = 'У файлі з тестами не знайдено жодного тесту. У довідці описано, як писати тест цією мовою; у Java та C# пишіть лише методи, без класу навколо них.';
$string['errortestfilesame'] = 'Два тести у файлі з тестами мають однакове ім\'я.';
$string['errortests'] = 'Тести записано неправильно: кожному тесту потрібні ввід, рядок === і очікуваний вивід, а між тестами рядок ---; ввід і вивід мають щонайбільше по 4 КБ.';
$string['errortoolarge'] = 'Файл більший за 64 КБ.';
$string['errortoomany'] = 'У проєкті більше файлів, ніж дозволяє це завдання.';
$string['errortoomanytests'] = 'Тестів більше ніж 10.';
$string['errortotal'] = 'Усі файли разом більші за 384 КБ.';
$string['errorziplarge'] = 'Архів більший за 20 МБ. Не додавайте папки, які створює IDE.';
$string['errorzipnofiles'] = 'В архіві немає текстових файлів, які можуть бути частиною проєкту.';
$string['errorzippassword'] = 'Архів захищено паролем. Створіть архів без пароля.';
$string['errorzipread'] = 'Не вдалося прочитати архів. Виберіть файл ZIP.';
$string['errorzipsamename'] = 'В архіві кілька файлів з ім\'ям {$a}. Файли не розміщуються в папках, тому кожне ім\'я можна використати лише раз.';
$string['errorzipsamepath'] = 'В архіві кілька файлів, які в проєкті мали б ім\'я {$a}.';
$string['errorziptoomany'] = 'Файлів в архіві: {$a->count}, а це завдання дозволяє {$a->max}. Нічого не змінено.';
$string['filename'] = 'Ім\'я файлу';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Файли проєкту';
$string['folders'] = 'Дозволити папки';
$string['folders_help'] = 'Якщо позначено, файли проєкту можуть бути в папках, щонайбільше три рівні: пакети в Java, Models/ і Services/ у C#, модулі в Python і JavaScript, заголовкові файли в C і C++. Студент пише папку в імені файлу, наприклад models/Shape.java, а завантажений архів ZIP зберігає свої папки. Головна програма ніколи не буває в папці. Для папок потрібен CodeLab runner 0.46, з Jobe вони не працюють.';
$string['input'] = 'Ввід програми';
$string['lang'] = 'Мова програмування';
$string['lang_help'] = 'Мова проєктів цього завдання. Мова вже надісланого проєкту не змінюється, якщо змінити її тут.';
$string['mainfile'] = 'Головна програма';
$string['maxfiles'] = 'Максимальна кількість файлів';
$string['maxfiles_help'] = 'Найбільша кількість файлів проєкту, від 1 до 15; старіший CodeLab runner дозволяє 6. Усі файли разом мають щонайбільше 384 КБ. Перший файл — головна програма. Імена файлів складаються з літер, цифр і підкреслень, з одним розширенням. Для папок є окреме налаштування, якщо сервер їх підтримує.';
$string['noassist'] = 'Без підказок під час введення';
$string['noassist_help'] = 'Вимикає автодоповнення, підказки та швидкі виправлення в редакторі, як на іспиті.';
$string['pluginname'] = 'Проєкт CodeLab';
$string['privacy:comments'] = 'Коментарі викладача';
$string['privacy:metadata:assignmentid'] = 'ID завдання';
$string['privacy:metadata:commentfile'] = 'Файл проєкту, якого стосується коментар.';
$string['privacy:metadata:commentline'] = 'Рядок файлу, якого стосується коментар.';
$string['privacy:metadata:commentpurpose'] = 'Зберігає коментарі викладача до рядків проєкту.';
$string['privacy:metadata:commenttext'] = 'Текст коментаря.';
$string['privacy:metadata:commenttime'] = 'Коли написано коментар.';
$string['privacy:metadata:commentuser'] = 'Викладач, який написав коментар.';
$string['privacy:metadata:countpurpose'] = 'Кількість файлів проєкту.';
$string['privacy:metadata:filepurpose'] = 'Файли проєкту студента.';
$string['privacy:metadata:langpurpose'] = 'Мова програмування проєкту.';
$string['privacy:metadata:submissionpurpose'] = 'ID відповіді, який пов\'язує проєкт із відповіддю студента.';
$string['privacy:metadata:tablepurpose'] = 'Зберігає опис проєкту кожної відповіді.';
$string['privacy:metadata:testpurpose'] = 'Результат останньої перевірки тестів проєкту.';
$string['privacy:path'] = 'Проєкт';
$string['renamefile'] = 'Перейменувати';
$string['rerunnone'] = 'Немає чого запускати: у завданні немає тестів або студент не має збережених файлів.';
$string['reruntests'] = 'Запустити тести знову';
$string['reruntoomany'] = 'У проєкті 15 файлів. З файлом тестів у проєкті може бути щонайбільше 14, тому запустити тести не можна.';
$string['run'] = 'Запустити';
$string['setmain'] = 'Зробити головним';
$string['setup'] = 'Підготовка бази даних (SQL)';
$string['setup_help'] = 'Для мови MySQL: команди, які створюють таблиці та рядки для запиту студента, наприклад CREATE TABLE і INSERT. Вони виконуються перед запитом, щоразу в новій базі даних. Кнопка «Запустити» у студентів використовує ту саму підготовку, тому вона надсилається в їхній браузер: не пишіть у ній нічого таємного. Тоді тест містить SQL, який виконується після запиту студента (наприклад, SELECT, що перевіряє таблицю), і очікуваний вивід усього запуску; залиште ввід тесту порожнім, щоб перевірити лише вивід запиту. Рядки йдуть у тому порядку, який дає запит.';
$string['showresults'] = 'Студенти бачать результат тестів';
$string['showresults_help'] = 'Якщо позначено, студент, який перевіряє тести, бачить, скільки з них пройдено. Самі тести ніколи не показуються. Викладач завжди бачить результат для збережених файлів.';
$string['similarity'] = 'Схожі проєкти';
$string['similarityback'] = 'Назад до схожих проєктів';
$string['similaritycolumn'] = 'Схожість';
$string['similaritycompare'] = 'Порівняти';
$string['similaritycompared'] = 'Порівняно проєктів: {$a}.';
$string['similarityfirst'] = 'Перший проєкт';
$string['similaritylevel'] = 'Найменша схожість';
$string['similaritylimited'] = 'Показано найбільш схожі пари: {$a->shown} з {$a->found}. Виберіть більшу схожість, щоб бачити менше пар.';
$string['similaritymarked'] = 'Частини, що збігаються, позначено, і вони мають однаковий номер з обох боків.';
$string['similaritynone'] = 'Немає двох проєктів, схожих принаймні на {$a}%.';
$string['similaritynoparts'] = 'Жодна функція чи клас не збігаються повністю.';
$string['similaritynote'] = 'Проєкти порівнюються за структурою коду: пробіли, коментарі, імена змінних і функцій, порядок функцій та початкові файли не враховуються. Нічого не надсилається за межі цього сайту. Схожий код не доводить списування, особливо в коротких завданнях: перш ніж вирішувати, перегляньте обидва проєкти та поговоріть зі студентами.';
$string['similaritypart'] = 'Частина {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Частини, що збігаються';
$string['similarityscore'] = 'Схожість: {$a}%';
$string['similaritysecond'] = 'Другий проєкт';
$string['similarityshort'] = 'Проєкти, у яких замало власного коду для порівняння: {$a}.';
$string['similaritywhere'] = '{$a->file}, рядки {$a->from}-{$a->to}';
$string['starter'] = 'Початкові файли';
$string['starter_help'] = 'Файли, з яких починається кожен новий проєкт, наприклад програма з частинами, які студент має дописати. Студент, який нічого не змінив, нічого не надіслав. Залиште порожнім, щоб головна програма була порожньою.';
$string['starterchanges'] = 'Зміни в початкових файлах';
$string['starterchangesnote'] = 'Порівняно з початковими файлами, які зараз є в налаштуваннях завдання: - рядок, який студент видалив, + рядок, який студент додав.';
$string['starterstatechanged'] = 'змінений';
$string['starterstatedeleted'] = 'видалений';
$string['starterstatenew'] = 'новий';
$string['starterstatesame'] = 'без змін';
$string['stepmain'] = '«Крок» і точки зупину зупиняються лише в головній програмі; інші файли виконуються без зупинки.';
$string['summary'] = 'Файлів: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'закінчилася пам\'ять';
$string['testendoutput'] = 'програма вивела забагато';
$string['testendstop'] = 'програма зупинилася до кінця тесту';
$string['testendtime'] = 'час вичерпано';
$string['testerrorn'] = 'Тест {$a}: програма не завершилася (помилка, час або пам\'ять)';
$string['testfailedn'] = 'Тест {$a}: неправильний вивід';
$string['testfile'] = 'Файл із тестами';
$string['testfile_help'] = 'Модульні тести, які викликають функції та класи проєкту. Сервер запускає їх із файлами студента; кожен тест важить стільки ж, скільки тест вище. До 20 тестів, для Python, JavaScript, Java, C#, C і C++.

* Python: функції, ім\'я яких починається з test_, наприклад <code>def test_add(): assert_eq(add(2, 3), 5)</code>, після <code>from main import add</code>. Звичайний assert теж працює.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, після <code>const {add} = require("./main.js");</code>. Студент має експортувати функції через module.exports.
* Java: лише методи та імпорти, без класу, наприклад <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: лише методи та рядки using, без класу, наприклад <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C і C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, після #include заголовкового файлу студента або оголошення.

Інші перевірки: assert_true, assert_false, assert_ne і assert_near (assertTrue, AssertTrue, ASSERT_TRUE в інших мовах). Спочатку йде значення з програми, потім очікуване.

З файлом тестів у проєкті може бути щонайбільше 14 файлів (5 зі старішим CodeLab runner). Повідомте студентам точні імена файлів, класів і функцій. Файл із тестами ніколи не надсилається в браузер студента, але код студента виконується разом із тестами, тому оцінка за тестами не захищає від навмисного обману: перегляньте й сам код.';
$string['testfileproblem'] = 'Тести викладача не змогли розпочатися з вашим проєктом. Перевірте, чи немає в ньому помилок і чи імена файлів, класів, функцій і параметрів такі, як у завданні.';
$string['testnotrun'] = 'не запускався, бо попередні тести зупинили програму';
$string['testpassedn'] = 'Тест {$a}: пройдено';
$string['tests'] = 'Тести';
$string['tests_help'] = 'Тести, які сервер запускає на проєкті студента. Напишіть ввід програми, рядок із трьома знаками рівності === і очікуваний вивід. Між тестами поставте рядок із трьома дефісами ---, до 10 тестів. Тест може починатися з рядка args: з аргументами командного рядка через пробіл (подвійні лапки зберігають пробіли всередині одного аргументу), наприклад args: 3 "hello world"; щонайбільше 16 аргументів. Ввід і очікуваний вивід залишаються на сервері. Пробіли в кінці рядків і порожні рядки в кінці не враховуються.';
$string['testsbusy'] = 'Сервер зараз не може запустити тести. Спробуйте ще раз за хвилину.';
$string['testsdone'] = 'Тести виконано на ваших файлах. Збережіть і надішліть проєкт.';
$string['testsnofolders'] = 'Сервер не може запустити тести, бо не приймає файли в папках.';
$string['testsnone'] = 'У цьому завданні немає тестів.';
$string['testsof'] = 'Тести: пройдено {$a->passed} з {$a->total}';
$string['testsshown'] = 'Пройдено тестів: {$a->passed} з {$a->total}.';
$string['testunitfailedn'] = 'Тест {$a}: не пройдено';
$string['zipconfirm'] = 'Файли з архіву замінять усі файли в редакторі. Продовжити?';
$string['zipdownload'] = 'Завантажити ZIP на комп\'ютер';
$string['zipfolders'] = 'Файли не розміщуються в папках, тому папки архіву пропущено: перевірте імпорти та імена пакетів.';
$string['ziploaded'] = 'Завантажено з архіву: {$a}. Збережіть зміни, щоб файли залишилися.';
$string['zipmainmoved'] = 'Головна програма була в папці ({$a}), а тепер вона поза нею: перевірте її імпорти.';
$string['zipproject'] = 'Проєкт як архів ZIP';
$string['zipreplace'] = 'Замінити файли';
$string['zipskipped'] = 'Не завантажено (файли проєкту IDE, недозволені імена, двійкові файли або файли понад 64 КБ): {$a}.';
$string['zipupload'] = 'Завантажити ZIP у редактор';
