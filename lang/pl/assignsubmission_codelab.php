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
 * Strings for component 'assignsubmission_codelab', language 'pl' (Polish).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Dodaj plik';
$string['allowrun'] = 'Studenci mogą uruchamiać program';
$string['autograde'] = 'Ocena z testów';
$string['autograde_help'] = 'Jeśli zaznaczone, ocena to część testów, które projekt zalicza, pomnożona przez najwyższą ocenę. Serwer uruchamia testy, gdy student przesyła projekt (wersja robocza nie jest oceniana). Ocena wystawiona przez nauczyciela nigdy nie jest zmieniana. Wymaga testów i oceny typu Punkty.';
$string['changefiles'] = 'Zmień pliki projektu';
$string['checktests'] = 'Sprawdź testy';
$string['commentadd'] = 'Dodaj komentarz';
$string['commentdelete'] = 'Usuń komentarz';
$string['commentdeleteconfirm'] = 'Usunąć ten komentarz?';
$string['commentlabel'] = 'Komentarz do wiersza {$a}';
$string['commentline'] = 'Skomentuj ten wiersz';
$string['commentoldline'] = 'Tego wiersza nie ma już w pliku.';
$string['commentpick'] = 'Kliknij po lewej stronie numerów wierszy (lub naciśnij Alt+M w kodzie), aby wybrać wiersz, a potem napisz komentarz.';
$string['commentscount'] = 'Komentarze nauczyciela do kodu: {$a}';
$string['commentsnone'] = 'Nie ma jeszcze komentarzy.';
$string['commentstitle'] = 'Komentarze do kodu';
$string['commentwhere'] = '{$a->file}, wiersz {$a->line}';
$string['confirmdelete'] = 'Usunąć plik {$a}? Pozostałe pliki zostaną.';
$string['default'] = 'Domyślnie włączone';
$string['default_help'] = 'Jeśli ustawione, ten sposób przesyłania będzie domyślnie włączony we wszystkich nowych zadaniach.';
$string['deletefile'] = 'Usuń plik';
$string['editorlabel'] = 'Kod pliku';
$string['enabled'] = 'Projekt CodeLab';
$string['enabled_help'] = 'Jeśli włączone, studenci piszą i przesyłają projekt złożony z najwyżej 15 plików w języku programowania, w edytorze kodu CodeLab.';
$string['errorbinary'] = 'Można przesłać tylko pliki tekstowe.';
$string['errorcommentempty'] = 'Komentarz jest pusty.';
$string['errorcommentline'] = 'Komentarz wymaga pliku projektu i wiersza tego pliku.';
$string['errorcommenttoolong'] = 'Komentarz może mieć najwyżej {$a} znaków.';
$string['errorcommenttoomany'] = 'Przesłane zadanie może mieć najwyżej {$a} komentarzy.';
$string['errorfolders'] = 'W tym zadaniu nie ma folderów: wpisz samą nazwę pliku.';
$string['errorinvalid'] = 'Nie udało się odczytać plików projektu.';
$string['errormainfolder'] = 'Program główny nie może być w folderze.';
$string['errorname'] = 'Nazwa pliku jest niedozwolona lub użyta dwa razy. Użyj liter, cyfr i podkreśleń z jednym rozszerzeniem, na przykład main.py.';
$string['errornametaken'] = 'Plik o tej nazwie już istnieje.';
$string['errornosubmission'] = 'Student niczego nie przesłał.';
$string['errorpath'] = 'Nazwa jest niedozwolona. Użyj liter bez znaków diakrytycznych, cyfr i podkreśleń z jednym rozszerzeniem, a przed nimi najwyżej trzech folderów, na przykład models/Shape.java. Folder nie może nazywać się prog ani tak jak plik.';
$string['errorsqlargs'] = 'Testy zadania SQL nie mają argumentów: usuń wiersze args:.';
$string['errortestfilelarge'] = 'Plik testów jest za duży: najwyżej 48 KB.';
$string['errortestfilemany'] = 'Plik testów ma więcej niż 20 testów.';
$string['errortestfilenone'] = 'W pliku testów nie znaleziono żadnego testu. Pomoc wyjaśnia, jak pisze się test w tym języku; w Javie i C# pisz same metody, bez klasy wokół nich.';
$string['errortestfilesame'] = 'Dwa testy w pliku testów mają tę samą nazwę.';
$string['errortests'] = 'Testy nie są zapisane poprawnie: każdy test wymaga danych wejściowych, wiersza === i oczekiwanego wyniku, z wierszem --- między testami; dane wejściowe i wynik mają najwyżej po 4 KB.';
$string['errortoolarge'] = 'Plik jest większy niż 64 KB.';
$string['errortoomany'] = 'Projekt ma więcej plików, niż pozwala to zadanie.';
$string['errortoomanytests'] = 'Jest więcej niż 10 testów.';
$string['errortotal'] = 'Wszystkie pliki razem są większe niż 384 KB.';
$string['errorziplarge'] = 'Archiwum jest większe niż 20 MB. Pomiń foldery tworzone przez IDE.';
$string['errorzipnofiles'] = 'Archiwum nie ma plików tekstowych, które mogą być częścią projektu.';
$string['errorzippassword'] = 'Archiwum jest chronione hasłem. Utwórz archiwum bez hasła.';
$string['errorzipread'] = 'Nie udało się odczytać archiwum. Wybierz plik ZIP.';
$string['errorzipsamename'] = 'Archiwum ma więcej niż jeden plik o nazwie {$a}. Pliki nie są umieszczane w folderach, więc każdej nazwy można użyć tylko raz.';
$string['errorzipsamepath'] = 'Archiwum ma więcej niż jeden plik, który w projekcie nazywałby się {$a}.';
$string['errorziptoomany'] = 'Liczba plików w archiwum: {$a->count}, a to zadanie pozwala na {$a->max}. Niczego nie zmieniono.';
$string['filename'] = 'Nazwa pliku';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Pliki projektu';
$string['folders'] = 'Zezwalaj na foldery';
$string['folders_help'] = 'Jeśli zaznaczone, pliki projektu mogą być w folderach, najwyżej na trzech poziomach: pakiety w Javie, Models/ i Services/ w C#, moduły w Pythonie i JavaScripcie, nagłówki w C i C++. Student wpisuje folder w nazwie pliku, na przykład models/Shape.java, a przesłane archiwum ZIP zachowuje swoje foldery. Program główny nigdy nie jest w folderze. Foldery wymagają CodeLab runner 0.46 i nie działają z Jobe.';
$string['input'] = 'Dane wejściowe programu';
$string['lang'] = 'Język programowania';
$string['lang_help'] = 'Język projektów w tym zadaniu. Język już przesłanego projektu nie zmienia się, gdy zmienisz go tutaj.';
$string['mainfile'] = 'Program główny';
$string['maxfiles'] = 'Maksymalna liczba plików';
$string['maxfiles_help'] = 'Największa liczba plików projektu, od 1 do 15; starszy CodeLab runner pozwala na 6. Pliki mają razem najwyżej 384 KB. Pierwszy plik to program główny. Nazwy plików składają się z liter, cyfr i podkreśleń, z jednym rozszerzeniem. Foldery mają osobne ustawienie, jeśli serwer je obsługuje.';
$string['noassist'] = 'Bez pomocy przy pisaniu';
$string['noassist_help'] = 'Wyłącza uzupełnianie, podpowiedzi i szybkie poprawki w edytorze, jak na sprawdzianie.';
$string['pluginname'] = 'Projekt CodeLab';
$string['privacy:comments'] = 'Komentarze nauczyciela';
$string['privacy:metadata:assignmentid'] = 'Identyfikator zadania';
$string['privacy:metadata:commentfile'] = 'Plik projektu, którego dotyczy komentarz.';
$string['privacy:metadata:commentline'] = 'Wiersz pliku, którego dotyczy komentarz.';
$string['privacy:metadata:commentpurpose'] = 'Przechowuje komentarze nauczyciela do wierszy projektu.';
$string['privacy:metadata:commenttext'] = 'Treść komentarza.';
$string['privacy:metadata:commenttime'] = 'Kiedy napisano komentarz.';
$string['privacy:metadata:commentuser'] = 'Nauczyciel, który napisał komentarz.';
$string['privacy:metadata:countpurpose'] = 'Liczba plików projektu.';
$string['privacy:metadata:filepurpose'] = 'Pliki projektu studenta.';
$string['privacy:metadata:langpurpose'] = 'Język programowania projektu.';
$string['privacy:metadata:submissionpurpose'] = 'Identyfikator przesłanego zadania, który łączy projekt z tym, co przesłał student.';
$string['privacy:metadata:tablepurpose'] = 'Przechowuje opis projektu z każdego przesłanego zadania.';
$string['privacy:metadata:testpurpose'] = 'Wynik ostatniego sprawdzenia testów projektu.';
$string['privacy:path'] = 'Projekt';
$string['renamefile'] = 'Zmień nazwę';
$string['rerunnone'] = 'Nie ma czego uruchomić: zadanie nie ma testów albo student nie ma zapisanych plików.';
$string['reruntests'] = 'Uruchom testy ponownie';
$string['reruntoomany'] = 'Projekt ma 15 plików. Z plikiem testów projekt może mieć najwyżej 14, więc testów nie można uruchomić.';
$string['run'] = 'Uruchom';
$string['setmain'] = 'Ustaw jako główny';
$string['setup'] = 'Przygotowanie bazy danych (SQL)';
$string['setup_help'] = 'Dla języka MySQL: instrukcje, które tworzą tabele i wiersze dla zapytania studenta, na przykład CREATE TABLE i INSERT. Są wykonywane przed zapytaniem, za każdym razem na nowej bazie danych. Przycisk Uruchom u studentów używa tego samego przygotowania, więc trafia ono do ich przeglądarki: nie umieszczaj w nim niczego tajnego. Test zawiera wtedy SQL wykonywany po zapytaniu studenta (na przykład SELECT, który sprawdza tabelę) i oczekiwany wynik całego uruchomienia; zostaw dane wejściowe testu puste, aby sprawdzić tylko wynik zapytania. Wiersze są w kolejności, którą daje zapytanie.';
$string['showresults'] = 'Studenci widzą wynik testów';
$string['showresults_help'] = 'Jeśli zaznaczone, student, który sprawdza testy, widzi, ile z nich zaliczono. Same testy nigdy nie są pokazywane. Nauczyciel zawsze widzi wynik dla zapisanych plików.';
$string['similarity'] = 'Podobne projekty';
$string['similarityback'] = 'Wróć do podobnych projektów';
$string['similaritycolumn'] = 'Podobieństwo';
$string['similaritycompare'] = 'Porównaj';
$string['similaritycompared'] = 'Porównane projekty: {$a}.';
$string['similarityfirst'] = 'Pierwszy projekt';
$string['similaritylevel'] = 'Najmniejsze podobieństwo';
$string['similaritylimited'] = 'Pokazano najbardziej podobne pary: {$a->shown} z {$a->found}. Wybierz większe podobieństwo, aby zobaczyć mniej par.';
$string['similaritymarked'] = 'Pasujące części są zaznaczone i mają ten sam numer po obu stronach.';
$string['similaritynone'] = 'Żadne dwa projekty nie są podobne w co najmniej {$a}%.';
$string['similaritynoparts'] = 'Żadna funkcja ani klasa nie pasuje w całości.';
$string['similaritynote'] = 'Projekty są porównywane według struktury kodu: spacje, komentarze, nazwy zmiennych i funkcji, kolejność funkcji oraz pliki początkowe się nie liczą. Nic nie jest wysyłane poza tę stronę. Podobny kod nie jest dowodem przepisania, zwłaszcza w krótkich zadaniach: obejrzyj oba projekty i porozmawiaj ze studentami, zanim podejmiesz decyzję.';
$string['similaritypart'] = 'Część {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Pasujące części';
$string['similarityscore'] = 'Podobieństwo: {$a}%';
$string['similaritysecond'] = 'Drugi projekt';
$string['similarityshort'] = 'Projekty ze zbyt małą ilością własnego kodu do porównania: {$a}.';
$string['similaritywhere'] = '{$a->file}, wiersze {$a->from}-{$a->to}';
$string['starter'] = 'Pliki początkowe';
$string['starter_help'] = 'Pliki, od których zaczyna się każdy nowy projekt, na przykład program z częściami do uzupełnienia przez studenta. Student, który niczego nie zmieni, niczego nie przesłał. Zostaw puste, aby zacząć od pustego programu głównego.';
$string['starterchanges'] = 'Zmiany w plikach początkowych';
$string['starterchangesnote'] = 'W porównaniu z plikami początkowymi, które są teraz w ustawieniach zadania: - to wiersz usunięty przez studenta, + to wiersz dodany przez studenta.';
$string['starterstatechanged'] = 'zmieniony';
$string['starterstatedeleted'] = 'usunięty';
$string['starterstatenew'] = 'nowy';
$string['starterstatesame'] = 'bez zmian';
$string['stepmain'] = 'Krok i punkty przerwania zatrzymują się tylko w programie głównym; pozostałe pliki działają bez zatrzymania.';
$string['summary'] = 'Pliki: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'zabrakło pamięci';
$string['testendoutput'] = 'program wypisał za dużo';
$string['testendstop'] = 'program zatrzymał się przed końcem testu';
$string['testendtime'] = 'upłynął czas';
$string['testerrorn'] = 'Test {$a}: program się nie zakończył (błąd, czas lub pamięć)';
$string['testfailedn'] = 'Test {$a}: zły wynik';
$string['testfile'] = 'Plik testów';
$string['testfile_help'] = 'Testy jednostkowe, które wywołują funkcje i klasy projektu. Serwer uruchamia je z plikami studenta; każdy test liczy się tak samo jak test powyżej. Najwyżej 20 testów, dla języków Python, JavaScript, Java, C#, C i C++.

* Python: funkcje, których nazwa zaczyna się od test_, na przykład <code>def test_add(): assert_eq(add(2, 3), 5)</code>, po <code>from main import add</code>. Zwykły assert też działa.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, po <code>const {add} = require("./main.js");</code>. Student musi wyeksportować funkcje przez module.exports.
* Java: tylko metody i importy, bez klasy, na przykład <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: tylko metody i wiersze using, bez klasy, na przykład <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C i C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, po #include nagłówka studenta albo po deklaracji.

Inne sprawdzenia: assert_true, assert_false, assert_ne i assert_near (assertTrue, AssertTrue, ASSERT_TRUE w pozostałych językach). Najpierw podaje się wartość z programu, potem oczekiwaną.

Z plikiem testów projekt ma najwyżej 14 plików (5 przy starszym CodeLab runner). Podaj studentom dokładne nazwy plików, klas i funkcji. Plik testów nigdy nie jest wysyłany do przeglądarki studenta, ale kod studenta działa razem z testami, więc ocena z testów nie chroni przed celowym oszustwem: obejrzyj też kod.';
$string['testfileproblem'] = 'Testy nauczyciela nie mogły się rozpocząć z twoim projektem. Sprawdź, czy nie ma w nim błędów i czy nazwy plików, klas, funkcji i parametrów są takie jak w zadaniu.';
$string['testnotrun'] = 'nie uruchomiono, bo wcześniejsze testy zatrzymały program';
$string['testpassedn'] = 'Test {$a}: zaliczony';
$string['tests'] = 'Testy';
$string['tests_help'] = 'Testy, które serwer uruchamia na projekcie studenta. Wpisz dane wejściowe programu, wiersz z trzema znakami równości === i oczekiwany wynik. Między testami wstaw wiersz z trzema łącznikami ---, najwyżej 10 testów. Test może zaczynać się od wiersza args: z argumentami wiersza poleceń oddzielonymi spacjami (podwójny cudzysłów zachowuje spacje wewnątrz jednego argumentu), na przykład args: 3 "hello world"; najwyżej 16 argumentów. Dane wejściowe i oczekiwany wynik pozostają na serwerze. Spacje na końcach wierszy i puste wiersze na końcu się nie liczą.';
$string['testsbusy'] = 'Serwer nie może teraz uruchomić testów. Spróbuj ponownie za minutę.';
$string['testsdone'] = 'Testy uruchomiono na twoich plikach. Zapisz i prześlij projekt.';
$string['testsnofolders'] = 'Serwer nie może uruchomić testów, ponieważ nie przyjmuje plików w folderach.';
$string['testsnone'] = 'To zadanie nie ma testów.';
$string['testsof'] = 'Testy: zaliczone {$a->passed} z {$a->total}';
$string['testsshown'] = 'Zaliczone testy: {$a->passed} z {$a->total}.';
$string['testunitfailedn'] = 'Test {$a}: niezaliczony';
$string['zipconfirm'] = 'Pliki z archiwum zastąpią wszystkie pliki w edytorze. Kontynuować?';
$string['zipdownload'] = 'Pobierz ZIP';
$string['zipfolders'] = 'Pliki nie są umieszczane w folderach, więc foldery archiwum pominięto: sprawdź importy i nazwy pakietów.';
$string['ziploaded'] = 'Wczytano z archiwum: {$a}. Zapisz zmiany, aby zachować pliki.';
$string['zipmainmoved'] = 'Program główny był w folderze ({$a}), a teraz jest poza nim: sprawdź jego importy.';
$string['zipproject'] = 'Projekt jako archiwum ZIP';
$string['zipreplace'] = 'Zastąp pliki';
$string['zipskipped'] = 'Nie wczytano (pliki projektu IDE, niedozwolone nazwy, pliki binarne lub większe niż 64 KB): {$a}.';
$string['zipupload'] = 'Prześlij ZIP';
