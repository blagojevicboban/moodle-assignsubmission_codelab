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
 * Strings for component 'assignsubmission_codelab', language 'ru' (Russian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Добавить файл';
$string['allowrun'] = 'Студенты могут запускать программу';
$string['autograde'] = 'Оценка по тестам';
$string['autograde_help'] = 'Если отмечено, оценка равна доле пройденных проектом тестов, умноженной на максимальную оценку. Сервер запускает тесты, когда студент отправляет проект (черновик не оценивается). Оценка, поставленная преподавателем, никогда не меняется. Нужны тесты и оценка типа «Баллы».';
$string['changefiles'] = 'Изменить файлы проекта';
$string['checktests'] = 'Проверить тесты';
$string['commentadd'] = 'Добавить комментарий';
$string['commentdelete'] = 'Удалить комментарий';
$string['commentdeleteconfirm'] = 'Удалить этот комментарий?';
$string['commentlabel'] = 'Комментарий к строке {$a}';
$string['commentline'] = 'Прокомментировать эту строку';
$string['commentoldline'] = 'Этой строки больше нет в файле.';
$string['commentpick'] = 'Щёлкните слева от номеров строк (или нажмите Alt+M в коде), чтобы выбрать строку, затем напишите комментарий.';
$string['commentscount'] = 'Комментарии преподавателя к коду: {$a}';
$string['commentsnone'] = 'Комментариев пока нет.';
$string['commentstitle'] = 'Комментарии к коду';
$string['commentwhere'] = '{$a->file}, строка {$a->line}';
$string['confirmdelete'] = 'Удалить файл {$a}? Остальные файлы останутся.';
$string['default'] = 'Включено по умолчанию';
$string['default_help'] = 'Если задано, этот способ ответа будет включён по умолчанию во всех новых заданиях.';
$string['deletefile'] = 'Удалить файл';
$string['editorlabel'] = 'Код файла';
$string['enabled'] = 'Проект CodeLab';
$string['enabled_help'] = 'Если включено, студенты пишут и отправляют проект из не более чем 15 файлов на языке программирования в редакторе кода CodeLab.';
$string['errorbinary'] = 'Можно отправить только текстовые файлы.';
$string['errorcommentempty'] = 'Комментарий пуст.';
$string['errorcommentline'] = 'Для комментария нужны файл проекта и строка в нём.';
$string['errorcommenttoolong'] = 'В комментарии может быть не более {$a} символов.';
$string['errorcommenttoomany'] = 'В одном ответе может быть не более {$a} комментариев.';
$string['errorfolders'] = 'В этом задании нет папок: напишите только имя файла.';
$string['errorinvalid'] = 'Не удалось прочитать файлы проекта.';
$string['errormainfolder'] = 'Главная программа не может находиться в папке.';
$string['errorname'] = 'Имя файла недопустимо или используется дважды. Используйте буквы, цифры и подчёркивания с одним расширением, например main.py.';
$string['errornametaken'] = 'Файл с таким именем уже есть.';
$string['errornosubmission'] = 'Студент ничего не отправил.';
$string['errorpath'] = 'Имя недопустимо. Используйте латинские буквы, цифры и подчёркивания с одним расширением, а перед ними не более трёх папок, например models/Shape.java. Папка не может называться prog или так же, как файл.';
$string['errorsqlargs'] = 'У тестов задания по SQL нет аргументов: удалите строки args:.';
$string['errortestfilelarge'] = 'Файл с тестами слишком большой: не более 48 КБ.';
$string['errortestfilemany'] = 'В файле с тестами больше 20 тестов.';
$string['errortestfilenone'] = 'В файле с тестами не найдено ни одного теста. В справке описано, как писать тест на этом языке; в Java и C# пишите только методы, без класса вокруг них.';
$string['errortestfilesame'] = 'Два теста в файле с тестами имеют одинаковое имя.';
$string['errortests'] = 'Тесты записаны неправильно: каждому тесту нужны ввод, строка === и ожидаемый вывод, а между тестами строка ---; ввод и вывод не больше 4 КБ каждый.';
$string['errortoolarge'] = 'Файл больше 64 КБ.';
$string['errortoomany'] = 'В проекте больше файлов, чем разрешает это задание.';
$string['errortoomanytests'] = 'Тестов больше 10.';
$string['errortotal'] = 'Все файлы вместе больше 384 КБ.';
$string['errorziplarge'] = 'Архив больше 20 МБ. Не включайте папки, которые создаёт IDE.';
$string['errorzipnofiles'] = 'В архиве нет текстовых файлов, которые могут быть частью проекта.';
$string['errorzippassword'] = 'Архив защищён паролем. Создайте архив без пароля.';
$string['errorzipread'] = 'Не удалось прочитать архив. Выберите файл ZIP.';
$string['errorzipsamename'] = 'В архиве несколько файлов с именем {$a}. Файлы не помещаются в папки, поэтому каждое имя можно использовать только один раз.';
$string['errorzipsamepath'] = 'В архиве несколько файлов, которые в проекте назывались бы {$a}.';
$string['errorziptoomany'] = 'Файлов в архиве: {$a->count}, а это задание разрешает {$a->max}. Ничего не изменено.';
$string['filename'] = 'Имя файла';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Файлы проекта';
$string['folders'] = 'Разрешить папки';
$string['folders_help'] = 'Если отмечено, файлы проекта могут лежать в папках, не более трёх уровней: пакеты в Java, Models/ и Services/ в C#, модули в Python и JavaScript, заголовочные файлы в C и C++. Студент пишет папку в имени файла, например models/Shape.java, а загруженный архив ZIP сохраняет свои папки. Главная программа никогда не находится в папке. Для папок нужен CodeLab runner 0.46, с Jobe они не работают.';
$string['input'] = 'Ввод программы';
$string['lang'] = 'Язык программирования';
$string['lang_help'] = 'Язык проектов этого задания. Язык уже отправленного проекта не меняется, если изменить его здесь.';
$string['mainfile'] = 'Главная программа';
$string['maxfiles'] = 'Максимальное число файлов';
$string['maxfiles_help'] = 'Наибольшее число файлов проекта, от 1 до 15; более старый CodeLab runner разрешает 6. Все файлы вместе занимают не более 384 КБ. Первый файл — главная программа. Имена файлов состоят из букв, цифр и подчёркиваний, с одним расширением. Для папок есть отдельная настройка, если сервер их поддерживает.';
$string['noassist'] = 'Без подсказок при наборе';
$string['noassist_help'] = 'Отключает автодополнение, подсказки и быстрые исправления в редакторе, как на экзамене.';
$string['pluginname'] = 'Проект CodeLab';
$string['privacy:comments'] = 'Комментарии преподавателя';
$string['privacy:metadata:assignmentid'] = 'ID задания';
$string['privacy:metadata:commentfile'] = 'Файл проекта, к которому относится комментарий.';
$string['privacy:metadata:commentline'] = 'Строка файла, к которой относится комментарий.';
$string['privacy:metadata:commentpurpose'] = 'Хранит комментарии преподавателя к строкам проекта.';
$string['privacy:metadata:commenttext'] = 'Текст комментария.';
$string['privacy:metadata:commenttime'] = 'Когда написан комментарий.';
$string['privacy:metadata:commentuser'] = 'Преподаватель, написавший комментарий.';
$string['privacy:metadata:countpurpose'] = 'Число файлов проекта.';
$string['privacy:metadata:filepurpose'] = 'Файлы проекта студента.';
$string['privacy:metadata:langpurpose'] = 'Язык программирования проекта.';
$string['privacy:metadata:submissionpurpose'] = 'ID ответа, который связывает проект с ответом студента.';
$string['privacy:metadata:tablepurpose'] = 'Хранит описание проекта каждого ответа.';
$string['privacy:metadata:testpurpose'] = 'Результат последней проверки тестов проекта.';
$string['privacy:path'] = 'Проект';
$string['renamefile'] = 'Переименовать';
$string['rerunnone'] = 'Запускать нечего: в задании нет тестов или у студента нет сохранённых файлов.';
$string['reruntests'] = 'Запустить тесты снова';
$string['reruntoomany'] = 'В проекте 15 файлов. С файлом тестов в проекте может быть не более 14, поэтому запустить тесты нельзя.';
$string['run'] = 'Запустить';
$string['setmain'] = 'Сделать главным';
$string['setup'] = 'Подготовка базы данных (SQL)';
$string['setup_help'] = 'Для языка MySQL: команды, которые создают таблицы и строки для запроса студента, например CREATE TABLE и INSERT. Они выполняются перед запросом, каждый раз в новой базе данных. Кнопка «Запустить» у студентов использует ту же подготовку, поэтому она отправляется в их браузер: не пишите в ней ничего секретного. Тогда тест содержит SQL, который выполняется после запроса студента (например, SELECT, проверяющий таблицу), и ожидаемый вывод всего запуска; оставьте ввод теста пустым, чтобы проверить только вывод запроса. Строки идут в том порядке, который даёт запрос.';
$string['showresults'] = 'Студенты видят результат тестов';
$string['showresults_help'] = 'Если отмечено, студент, проверяющий тесты, видит, сколько из них пройдено. Сами тесты никогда не показываются. Преподаватель всегда видит результат для сохранённых файлов.';
$string['similarity'] = 'Похожие проекты';
$string['similarityback'] = 'Назад к похожим проектам';
$string['similaritycolumn'] = 'Сходство';
$string['similaritycompare'] = 'Сравнить';
$string['similaritycompared'] = 'Сравнено проектов: {$a}.';
$string['similarityfirst'] = 'Первый проект';
$string['similaritylevel'] = 'Наименьшее сходство';
$string['similaritylimited'] = 'Показаны самые похожие пары: {$a->shown} из {$a->found}. Выберите большее сходство, чтобы видеть меньше пар.';
$string['similaritymarked'] = 'Совпадающие части отмечены и имеют одинаковый номер с обеих сторон.';
$string['similaritynone'] = 'Нет двух проектов, похожих хотя бы на {$a}%.';
$string['similaritynoparts'] = 'Ни одна функция и ни один класс не совпадают целиком.';
$string['similaritynote'] = 'Проекты сравниваются по структуре кода: пробелы, комментарии, имена переменных и функций, порядок функций и начальные файлы не учитываются. Ничего не отправляется за пределы этого сайта. Похожий код не доказывает списывание, особенно в коротких заданиях: прежде чем решать, посмотрите оба проекта и поговорите со студентами.';
$string['similaritypart'] = 'Часть {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Совпадающие части';
$string['similarityscore'] = 'Сходство: {$a}%';
$string['similaritysecond'] = 'Второй проект';
$string['similarityshort'] = 'Проекты, в которых слишком мало собственного кода для сравнения: {$a}.';
$string['similaritywhere'] = '{$a->file}, строки {$a->from}-{$a->to}';
$string['starter'] = 'Начальные файлы';
$string['starter_help'] = 'Файлы, с которых начинается каждый новый проект, например программа с частями, которые студент должен дописать. Студент, который ничего не изменил, ничего не отправил. Оставьте пустым, чтобы главная программа была пустой.';
$string['starterchanges'] = 'Изменения в начальных файлах';
$string['starterchangesnote'] = 'По сравнению с начальными файлами, как они сейчас заданы в настройках задания: - строка, которую студент удалил, + строка, которую студент добавил.';
$string['starterstatechanged'] = 'изменён';
$string['starterstatedeleted'] = 'удалён';
$string['starterstatenew'] = 'новый';
$string['starterstatesame'] = 'без изменений';
$string['stepmain'] = '«Шаг» и точки останова останавливают только главную программу; остальные файлы выполняются без остановки.';
$string['summary'] = 'Файлов: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'закончилась память';
$string['testendoutput'] = 'программа вывела слишком много';
$string['testendstop'] = 'программа остановилась до конца теста';
$string['testendtime'] = 'время истекло';
$string['testerrorn'] = 'Тест {$a}: программа не завершилась (ошибка, время или память)';
$string['testfailedn'] = 'Тест {$a}: неверный вывод';
$string['testfile'] = 'Файл с тестами';
$string['testfile_help'] = 'Модульные тесты, которые вызывают функции и классы проекта. Сервер запускает их с файлами студента; каждый тест учитывается так же, как тест выше. До 20 тестов, для Python, JavaScript, Java, C#, C и C++.

* Python: функции, имя которых начинается с test_, например <code>def test_add(): assert_eq(add(2, 3), 5)</code>, после <code>from main import add</code>. Обычный assert тоже работает.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, после <code>const {add} = require("./main.js");</code>. Студент должен экспортировать функции через module.exports.
* Java: только методы и импорты, без класса, например <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: только методы и строки using, без класса, например <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C и C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, после #include заголовочного файла студента или объявления.

Другие проверки: assert_true, assert_false, assert_ne и assert_near (assertTrue, AssertTrue, ASSERT_TRUE в других языках). Сначала идёт значение из программы, затем ожидаемое.

С файлом тестов в проекте может быть не более 14 файлов (5 с более старым CodeLab runner). Сообщите студентам точные имена файлов, классов и функций. Файл с тестами никогда не отправляется в браузер студента, но код студента выполняется вместе с тестами, поэтому оценка по тестам не защищает от намеренного обмана: посмотрите и сам код.';
$string['testfileproblem'] = 'Тесты преподавателя не смогли начаться с вашим проектом. Проверьте, что в нём нет ошибок и что имена файлов, классов, функций и параметров такие, как в задании.';
$string['testnotrun'] = 'не запускался, потому что предыдущие тесты остановили программу';
$string['testpassedn'] = 'Тест {$a}: пройден';
$string['tests'] = 'Тесты';
$string['tests_help'] = 'Тесты, которые сервер запускает на проекте студента. Напишите ввод программы, строку с тремя знаками равенства === и ожидаемый вывод. Между тестами поставьте строку с тремя дефисами ---, до 10 тестов. Тест может начинаться со строки args: с аргументами командной строки через пробел (двойные кавычки сохраняют пробелы внутри одного аргумента), например args: 3 "hello world"; не более 16 аргументов. Ввод и ожидаемый вывод остаются на сервере. Пробелы в конце строк и пустые строки в конце не учитываются.';
$string['testsbusy'] = 'Сервер сейчас не может запустить тесты. Попробуйте ещё раз через минуту.';
$string['testsdone'] = 'Тесты выполнены на ваших файлах. Сохраните и отправьте проект.';
$string['testsnofolders'] = 'Сервер не может запустить тесты, потому что не принимает файлы в папках.';
$string['testsnone'] = 'В этом задании нет тестов.';
$string['testsof'] = 'Тесты: пройдено {$a->passed} из {$a->total}';
$string['testsshown'] = 'Пройдено тестов: {$a->passed} из {$a->total}.';
$string['testunitfailedn'] = 'Тест {$a}: не пройден';
$string['zipconfirm'] = 'Файлы из архива заменят все файлы в редакторе. Продолжить?';
$string['zipdownload'] = 'Скачать ZIP';
$string['zipfolders'] = 'Файлы не помещаются в папки, поэтому папки архива пропущены: проверьте импорты и имена пакетов.';
$string['ziploaded'] = 'Загружено из архива: {$a}. Сохраните изменения, чтобы файлы остались.';
$string['zipmainmoved'] = 'Главная программа была в папке ({$a}), а теперь находится вне её: проверьте её импорты.';
$string['zipproject'] = 'Проект в виде архива ZIP';
$string['zipreplace'] = 'Заменить файлы';
$string['zipskipped'] = 'Не загружено (файлы проекта IDE, недопустимые имена, двоичные файлы или файлы больше 64 КБ): {$a}.';
$string['zipupload'] = 'Загрузить ZIP';
