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
 * Strings for component 'assignsubmission_codelab', language 'de' (German).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Datei hinzufügen';
$string['allowrun'] = 'Teilnehmer/innen können das Programm ausführen';
$string['autograde'] = 'Bewertung aus Tests';
$string['autograde_help'] = 'Wenn aktiviert, ist die Bewertung der Anteil der Tests, die das Projekt besteht, mal der Höchstbewertung. Der Server führt die Tests aus, wenn das Projekt abgegeben wird (ein Entwurf wird nicht bewertet). Eine Bewertung, die eine Lehrkraft vergeben hat, wird nie geändert. Benötigt Tests und eine Bewertung vom Typ Punkt.';
$string['changefiles'] = 'Dateien des Projekts ändern';
$string['checktests'] = 'Tests prüfen';
$string['commentadd'] = 'Kommentar hinzufügen';
$string['commentdelete'] = 'Kommentar löschen';
$string['commentdeleteconfirm'] = 'Diesen Kommentar löschen?';
$string['commentlabel'] = 'Kommentar zur Zeile {$a}';
$string['commentline'] = 'Diese Zeile kommentieren';
$string['commentoldline'] = 'Diese Zeile ist nicht mehr in der Datei.';
$string['commentpick'] = 'Klicken Sie links neben die Zeilennummern (oder drücken Sie Alt+M im Code), um die Zeile zu wählen, und schreiben Sie dann den Kommentar.';
$string['commentscount'] = '{$a} Kommentar(e) der Lehrkraft zum Code';
$string['commentsnone'] = 'Es gibt noch keine Kommentare.';
$string['commentstitle'] = 'Kommentare zum Code';
$string['commentwhere'] = '{$a->file}, Zeile {$a->line}';
$string['confirmdelete'] = 'Die Datei {$a} löschen? Die anderen Dateien bleiben.';
$string['default'] = 'Standardmäßig aktiviert';
$string['default_help'] = 'Wenn gesetzt, ist diese Abgabemethode für alle neuen Aufgaben standardmäßig aktiviert.';
$string['deletefile'] = 'Datei löschen';
$string['editorlabel'] = 'Code der Datei';
$string['enabled'] = 'CodeLab-Projekt';
$string['enabled_help'] = 'Wenn aktiviert, schreiben die Teilnehmer/innen ein Projekt mit bis zu 15 Dateien in einer Programmiersprache im Code-Editor von CodeLab und geben es ab.';
$string['errorbinary'] = 'Nur Textdateien können abgegeben werden.';
$string['errorcommentempty'] = 'Der Kommentar ist leer.';
$string['errorcommentline'] = 'Der Kommentar braucht eine Datei des Projekts und eine Zeile darin.';
$string['errorcommenttoolong'] = 'Ein Kommentar hat höchstens {$a} Zeichen.';
$string['errorcommenttoomany'] = 'Eine Abgabe hat höchstens {$a} Kommentare.';
$string['errorfolders'] = 'In dieser Aufgabe gibt es keine Ordner: Schreiben Sie nur den Namen der Datei.';
$string['errorinvalid'] = 'Die Dateien des Projekts konnten nicht gelesen werden.';
$string['errormainfolder'] = 'Das Hauptprogramm kann nicht in einem Ordner sein.';
$string['errorname'] = 'Ein Dateiname ist nicht erlaubt oder wird zweimal verwendet. Verwenden Sie Buchstaben, Ziffern und Unterstriche mit einer Endung, zum Beispiel main.py.';
$string['errornametaken'] = 'Eine Datei mit diesem Namen gibt es schon.';
$string['errornosubmission'] = 'Es gibt keine Abgabe dieser Person.';
$string['errorpath'] = 'Der Name ist nicht erlaubt. Verwenden Sie Buchstaben ohne Umlaute, Ziffern und Unterstriche mit einer Endung und davor bis zu drei Ordner, zum Beispiel models/Shape.java. Ein Ordner darf nicht prog heißen und nicht den Namen einer Datei haben.';
$string['errorsqlargs'] = 'Tests einer SQL-Aufgabe haben keine Argumente: Entfernen Sie die Zeilen args:.';
$string['errortestfilelarge'] = 'Die Testdatei ist zu groß: höchstens 48 KB.';
$string['errortestfilemany'] = 'Die Testdatei hat mehr als 20 Tests.';
$string['errortestfilenone'] = 'In der Testdatei wurde kein Test gefunden. In der Hilfe steht, wie ein Test in dieser Sprache geschrieben wird; schreiben Sie in Java und C# nur die Methoden, ohne eine Klasse darum.';
$string['errortestfilesame'] = 'Zwei Tests der Testdatei haben denselben Namen.';
$string['errortests'] = 'Die Tests sind nicht richtig geschrieben: Jeder Test braucht eine Eingabe, eine Zeile === und die erwartete Ausgabe, mit einer Zeile --- zwischen den Tests; Eingabe und Ausgabe haben je höchstens 4 KB.';
$string['errortoolarge'] = 'Eine Datei ist größer als 64 KB.';
$string['errortoomany'] = 'Das Projekt hat mehr Dateien, als diese Aufgabe erlaubt.';
$string['errortoomanytests'] = 'Es gibt mehr als 10 Tests.';
$string['errortotal'] = 'Alle Dateien zusammen sind größer als 384 KB.';
$string['errorziplarge'] = 'Das Archiv ist größer als 20 MB. Lassen Sie die Ordner weg, die die IDE anlegt.';
$string['errorzipnofiles'] = 'Das Archiv enthält keine Textdateien, die Teil des Projekts sein können.';
$string['errorzippassword'] = 'Das Archiv ist mit einem Kennwort geschützt. Erstellen Sie eines ohne Kennwort.';
$string['errorzipread'] = 'Das Archiv konnte nicht gelesen werden. Wählen Sie eine ZIP-Datei.';
$string['errorzipsamename'] = 'Das Archiv enthält mehr als eine Datei mit dem Namen {$a}. Dateien kommen nicht in Ordner, deshalb kann jeder Name nur einmal verwendet werden.';
$string['errorzipsamepath'] = 'Das Archiv enthält mehr als eine Datei, die im Projekt {$a} heißen würde.';
$string['errorziptoomany'] = 'Das Archiv enthält {$a->count} Dateien, diese Aufgabe erlaubt aber {$a->max}. Es wurde nichts geändert.';
$string['filename'] = 'Dateiname';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Dateien des Projekts';
$string['folders'] = 'Ordner erlauben';
$string['folders_help'] = 'Wenn aktiviert, können die Dateien eines Projekts in Ordnern liegen, bis zu drei Ebenen tief: Pakete in Java, Models/ und Services/ in C#, Module in Python und JavaScript, Header in C und C++. Der Ordner wird in den Namen der Datei geschrieben, zum Beispiel models/Shape.java, und ein hochgeladenes ZIP-Archiv behält seine Ordner. Das Hauptprogramm ist nie in einem Ordner. Ordner brauchen den CodeLab runner 0.46 und funktionieren nicht mit Jobe.';
$string['input'] = 'Eingabe des Programms';
$string['lang'] = 'Programmiersprache';
$string['lang_help'] = 'Die Sprache der Projekte dieser Aufgabe. Die Sprache eines schon abgegebenen Projekts ändert sich nicht, wenn Sie sie hier ändern.';
$string['mainfile'] = 'Hauptprogramm';
$string['maxfiles'] = 'Höchstzahl der Dateien';
$string['maxfiles_help'] = 'Die Höchstzahl der Dateien eines Projekts, von 1 bis 15; ein älterer CodeLab runner erlaubt 6. Die Dateien haben zusammen höchstens 384 KB. Die erste Datei ist das Hauptprogramm. Dateinamen haben Buchstaben, Ziffern und Unterstriche mit einer Endung. Für Ordner gibt es eine eigene Einstellung, wenn der Server sie unterstützt.';
$string['noassist'] = 'Ohne Eingabehilfe';
$string['noassist_help'] = 'Schaltet Vervollständigung, Hinweise und schnelle Korrekturen im Editor aus, wie für eine Prüfung.';
$string['pluginname'] = 'CodeLab-Projekt';
$string['privacy:comments'] = 'Kommentare der Lehrkraft';
$string['privacy:metadata:assignmentid'] = 'ID der Aufgabe';
$string['privacy:metadata:commentfile'] = 'Die Datei des Projekts, zu der der Kommentar gehört.';
$string['privacy:metadata:commentline'] = 'Die Zeile der Datei, zu der der Kommentar gehört.';
$string['privacy:metadata:commentpurpose'] = 'Speichert die Kommentare einer Lehrkraft zu den Zeilen eines Projekts.';
$string['privacy:metadata:commenttext'] = 'Der Text des Kommentars.';
$string['privacy:metadata:commenttime'] = 'Wann der Kommentar geschrieben wurde.';
$string['privacy:metadata:commentuser'] = 'Die Lehrkraft, die den Kommentar geschrieben hat.';
$string['privacy:metadata:countpurpose'] = 'Die Anzahl der Dateien des Projekts.';
$string['privacy:metadata:filepurpose'] = 'Die Dateien des abgegebenen Projekts.';
$string['privacy:metadata:langpurpose'] = 'Die Programmiersprache des Projekts.';
$string['privacy:metadata:submissionpurpose'] = 'Die ID der Abgabe, die das Projekt mit der Abgabe der Person verbindet.';
$string['privacy:metadata:tablepurpose'] = 'Speichert die Beschreibung des Projekts jeder Abgabe.';
$string['privacy:metadata:testpurpose'] = 'Das Ergebnis der letzten Prüfung der Tests des Projekts.';
$string['privacy:path'] = 'Projekt';
$string['renamefile'] = 'Umbenennen';
$string['rerunnone'] = 'Es gibt nichts auszuführen: Die Aufgabe hat keine Tests oder es sind keine Dateien gespeichert.';
$string['reruntests'] = 'Tests erneut ausführen';
$string['reruntoomany'] = 'Das Projekt hat 15 Dateien. Mit einer Testdatei darf ein Projekt höchstens 14 haben, deshalb können die Tests nicht laufen.';
$string['run'] = 'Ausführen';
$string['setmain'] = 'Als Hauptprogramm';
$string['setup'] = 'Einrichtung der Datenbank (SQL)';
$string['setup_help'] = 'Für die Sprache MySQL: die Anweisungen, die die Tabellen und Zeilen für die Abfrage der Teilnehmer/innen anlegen, zum Beispiel CREATE TABLE und INSERT. Sie laufen vor der Abfrage, jedes Mal auf einer neuen Datenbank. Auch „Ausführen“ verwendet diese Einrichtung, sie wird also an den Browser der Teilnehmer/innen gesendet: Schreiben Sie nichts Geheimes hinein. Ein Test enthält dann SQL, das nach der Abfrage läuft (zum Beispiel ein SELECT, das eine Tabelle prüft), und die erwartete Ausgabe des ganzen Laufs; lassen Sie die Eingabe des Tests leer, um nur die Ausgabe der Abfrage zu prüfen. Die Zeilen stehen in der Reihenfolge, in der die Abfrage sie liefert.';
$string['showresults'] = 'Teilnehmer/innen sehen das Ergebnis der Tests';
$string['showresults_help'] = 'Wenn aktiviert, wird beim Prüfen der Tests angezeigt, wie viele bestanden wurden. Die Tests selbst werden nie gezeigt. Die Lehrkraft sieht immer das Ergebnis für die gespeicherten Dateien.';
$string['similarity'] = 'Ähnliche Projekte';
$string['similarityback'] = 'Zurück zu den ähnlichen Projekten';
$string['similaritycolumn'] = 'Ähnlichkeit';
$string['similaritycompare'] = 'Vergleichen';
$string['similaritycompared'] = 'Verglichene Projekte: {$a}.';
$string['similarityfirst'] = 'Erstes Projekt';
$string['similaritylevel'] = 'Mindestähnlichkeit';
$string['similaritylimited'] = 'Gezeigt werden die {$a->shown} ähnlichsten Paare von {$a->found}. Wählen Sie eine höhere Ähnlichkeit, um weniger Paare zu sehen.';
$string['similaritymarked'] = 'Übereinstimmende Teile sind markiert und haben auf beiden Seiten dieselbe Nummer.';
$string['similaritynone'] = 'Keine zwei Projekte sind sich zu mindestens {$a}% ähnlich.';
$string['similaritynoparts'] = 'Keine Funktion oder Klasse stimmt als Ganzes überein.';
$string['similaritynote'] = 'Verglichen wird die Struktur des Codes: Leerzeichen, Kommentare, die Namen von Variablen und Funktionen, die Reihenfolge der Funktionen und die Startdateien zählen nicht. Es wird nichts nach außen gesendet. Ähnlicher Code ist kein Beweis für Abschreiben, am wenigsten bei kurzen Aufgaben: Sehen Sie sich beide Projekte an und sprechen Sie mit den Teilnehmer/innen, bevor Sie entscheiden.';
$string['similaritypart'] = 'Teil {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Übereinstimmende Teile';
$string['similarityscore'] = 'Ähnlichkeit: {$a}%';
$string['similaritysecond'] = 'Zweites Projekt';
$string['similarityshort'] = 'Projekte mit zu wenig eigenem Code für einen Vergleich: {$a}.';
$string['similaritywhere'] = '{$a->file}, Zeilen {$a->from}-{$a->to}';
$string['starter'] = 'Startdateien';
$string['starter_help'] = 'Die Dateien, mit denen jedes neue Projekt beginnt, zum Beispiel ein Programm mit Teilen, die zu ergänzen sind. Wer nichts ändert, hat nichts abgegeben. Lassen Sie das Feld leer für ein leeres Hauptprogramm.';
$string['starterchanges'] = 'Änderungen in den Startdateien';
$string['starterchangesnote'] = 'Verglichen mit den Startdateien, wie sie jetzt in den Einstellungen der Aufgabe stehen: - ist eine entfernte Zeile, + ist eine hinzugefügte Zeile.';
$string['starterstatechanged'] = 'geändert';
$string['starterstatedeleted'] = 'gelöscht';
$string['starterstatenew'] = 'neu';
$string['starterstatesame'] = 'unverändert';
$string['stepmain'] = '„Schritt“ und Haltepunkte halten nur im Hauptprogramm an; die anderen Dateien laufen ohne Halt.';
$string['summary'] = '{$a->files} Datei(en), {$a->size}, {$a->lang}';
$string['testendmemory'] = 'der Speicher reichte nicht';
$string['testendoutput'] = 'das Programm hat zu viel ausgegeben';
$string['testendstop'] = 'das Programm endete vor dem Ende des Tests';
$string['testendtime'] = 'die Zeit ist abgelaufen';
$string['testerrorn'] = 'Test {$a}: Das Programm wurde nicht beendet (Fehler, Zeit oder Speicher)';
$string['testfailedn'] = 'Test {$a}: falsche Ausgabe';
$string['testfile'] = 'Testdatei';
$string['testfile_help'] = 'Unit-Tests, die die Funktionen und Klassen des Projekts aufrufen. Der Server führt sie mit den abgegebenen Dateien aus; jeder Test zählt so viel wie ein Test oben. Bis zu 20 Tests, für Python, JavaScript, Java, C#, C und C++.

* Python: Funktionen, deren Name mit test_ beginnt, zum Beispiel <code>def test_add(): assert_eq(add(2, 3), 5)</code>, nach <code>from main import add</code>. Ein einfaches assert geht auch.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, nach <code>const {add} = require("./main.js");</code>. Die Funktionen müssen mit module.exports exportiert werden.
* Java: nur Methoden und Importe, ohne Klasse, zum Beispiel <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: nur Methoden und using-Zeilen, ohne Klasse, zum Beispiel <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C und C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, nach einem #include eines abgegebenen Headers oder einer Deklaration.

Weitere Prüfungen: assert_true, assert_false, assert_ne und assert_near (assertTrue, AssertTrue, ASSERT_TRUE in den anderen Sprachen). Zuerst kommt der Wert des Programms, dann der erwartete.

Mit einer Testdatei hat ein Projekt höchstens 14 Dateien (5 mit einem älteren CodeLab runner). Nennen Sie den Teilnehmer/innen die genauen Namen der Dateien, Klassen und Funktionen. Die Testdatei wird nie an den Browser der Teilnehmer/innen gesendet, aber ihr Code läuft zusammen mit den Tests; die Bewertung aus Tests schützt also nicht vor absichtlichem Betrug: Sehen Sie sich auch den Code an.';
$string['testfileproblem'] = 'Die Tests der Lehrkraft konnten mit Ihrem Projekt nicht starten. Prüfen Sie, ob es fehlerfrei ist und ob die Namen der Dateien, Klassen, Funktionen und Parameter denen der Aufgabe entsprechen.';
$string['testnotrun'] = 'nicht ausgeführt, weil frühere Tests das Programm beendet haben';
$string['testpassedn'] = 'Test {$a}: bestanden';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Tests, die der Server mit dem abgegebenen Projekt ausführt. Schreiben Sie die Eingabe des Programms, eine Zeile mit drei Gleichheitszeichen === und die erwartete Ausgabe. Setzen Sie zwischen die Tests eine Zeile mit drei Bindestrichen ---, bis zu 10 Tests. Ein Test kann mit einer Zeile args: und den durch Leerzeichen getrennten Befehlszeilenargumenten beginnen (doppelte Anführungszeichen halten Leerzeichen in einem Argument), zum Beispiel args: 3 "hello world"; höchstens 16 Argumente. Eingabe und erwartete Ausgabe bleiben auf dem Server. Leerzeichen am Zeilenende und leere Zeilen am Schluss zählen nicht.';
$string['testsbusy'] = 'Der Server kann die Tests gerade nicht ausführen. Versuchen Sie es in einer Minute noch einmal.';
$string['testsdone'] = 'Die Tests liefen mit Ihren Dateien. Speichern Sie das Projekt und geben Sie es ab.';
$string['testsnofolders'] = 'Der Server kann die Tests nicht ausführen, weil er keine Dateien in Ordnern annimmt.';
$string['testsnone'] = 'Diese Aufgabe hat keine Tests.';
$string['testsof'] = 'Tests: {$a->passed} von {$a->total} bestanden';
$string['testsshown'] = '{$a->passed} von {$a->total} Tests bestanden.';
$string['testunitfailedn'] = 'Test {$a}: nicht bestanden';
$string['zipconfirm'] = 'Die Dateien des Archivs ersetzen alle Dateien im Editor. Fortfahren?';
$string['zipdownload'] = 'ZIP herunterladen';
$string['zipfolders'] = 'Dateien kommen nicht in Ordner, deshalb wurden die Ordner des Archivs weggelassen: Prüfen Sie die Importe und die Namen der Pakete.';
$string['ziploaded'] = 'Aus dem Archiv geladen: {$a}. Speichern Sie die Änderungen, um die Dateien zu behalten.';
$string['zipmainmoved'] = 'Das Hauptprogramm war in einem Ordner ({$a}) und liegt jetzt außerhalb: Prüfen Sie seine Importe.';
$string['zipproject'] = 'Projekt als ZIP-Archiv';
$string['zipreplace'] = 'Dateien ersetzen';
$string['zipskipped'] = 'Nicht geladen (Projektdateien einer IDE, nicht erlaubte Namen, Binärdateien oder Dateien über 64 KB): {$a}.';
$string['zipupload'] = 'ZIP hochladen';
