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
 * Strings for component 'assignsubmission_codelab', language 'nl' (Dutch).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Bestand toevoegen';
$string['allowrun'] = 'Studenten kunnen het programma uitvoeren';
$string['autograde'] = 'Cijfer op basis van tests';
$string['autograde_help'] = 'Als dit is aangevinkt, is het cijfer het deel van de tests waarvoor het project slaagt, maal het hoogste cijfer. De server voert de tests uit wanneer de student het project inlevert (een concept krijgt geen cijfer). Een cijfer dat een docent heeft gegeven, wordt nooit gewijzigd. Hiervoor zijn tests en een cijfer van het type Punt nodig.';
$string['changefiles'] = 'De bestanden van het project wijzigen';
$string['checktests'] = 'Tests controleren';
$string['commentadd'] = 'Opmerking toevoegen';
$string['commentdelete'] = 'Opmerking verwijderen';
$string['commentdeleteconfirm'] = 'Deze opmerking verwijderen?';
$string['commentlabel'] = 'Opmerking bij regel {$a}';
$string['commentline'] = 'Opmerking bij deze regel';
$string['commentoldline'] = 'Deze regel staat niet meer in het bestand.';
$string['commentpick'] = 'Klik links van de regelnummers (of druk op Alt+M in de code) om de regel te kiezen en schrijf dan de opmerking.';
$string['commentscount'] = '{$a} opmerking(en) van de docent bij de code';
$string['commentsnone'] = 'Er zijn nog geen opmerkingen.';
$string['commentstitle'] = 'Opmerkingen bij de code';
$string['commentwhere'] = '{$a->file}, regel {$a->line}';
$string['confirmdelete'] = 'Het bestand {$a} verwijderen? De andere bestanden blijven.';
$string['default'] = 'Standaard ingeschakeld';
$string['default_help'] = 'Als dit is ingesteld, is deze inlevermethode standaard ingeschakeld voor alle nieuwe opdrachten.';
$string['deletefile'] = 'Bestand verwijderen';
$string['editorlabel'] = 'Code van het bestand';
$string['enabled'] = 'CodeLab-project';
$string['enabled_help'] = 'Als dit is ingeschakeld, schrijven studenten in de code-editor van CodeLab een project van maximaal 15 bestanden in een programmeertaal en leveren het in.';
$string['errorbinary'] = 'Alleen tekstbestanden kunnen worden ingeleverd.';
$string['errorcommentempty'] = 'De opmerking is leeg.';
$string['errorcommentline'] = 'De opmerking heeft een bestand van het project en een regel daarvan nodig.';
$string['errorcommenttoolong'] = 'Een opmerking heeft maximaal {$a} tekens.';
$string['errorcommenttoomany'] = 'Een inzending heeft maximaal {$a} opmerkingen.';
$string['errorfolders'] = 'Deze opdracht heeft geen mappen: schrijf alleen de naam van het bestand.';
$string['errorinvalid'] = 'De bestanden van het project konden niet worden gelezen.';
$string['errormainfolder'] = 'Het hoofdprogramma kan niet in een map staan.';
$string['errorname'] = 'Een bestandsnaam is niet toegestaan of wordt twee keer gebruikt. Gebruik letters, cijfers en onderstrepingstekens met één extensie, bijvoorbeeld main.py.';
$string['errornametaken'] = 'Er bestaat al een bestand met deze naam.';
$string['errornosubmission'] = 'De student heeft niets ingeleverd.';
$string['errorpath'] = 'De naam is niet toegestaan. Gebruik letters zonder accenten, cijfers en onderstrepingstekens met één extensie, en maximaal drie mappen ervoor, bijvoorbeeld models/Shape.java. Een map mag niet prog heten en niet de naam van een bestand hebben.';
$string['errorsqlargs'] = 'Tests van een SQL-opdracht hebben geen argumenten: verwijder de regels args:.';
$string['errortestfilelarge'] = 'Het testbestand is te groot: maximaal 48 KB.';
$string['errortestfilemany'] = 'Het testbestand heeft meer dan 20 tests.';
$string['errortestfilenone'] = 'Er is geen test gevonden in het testbestand. In de help staat hoe een test in deze taal wordt geschreven; schrijf in Java en C# alleen de methoden, zonder een klasse eromheen.';
$string['errortestfilesame'] = 'Twee tests in het testbestand hebben dezelfde naam.';
$string['errortests'] = 'De tests zijn niet goed geschreven: elke test heeft een invoer, een regel === en de verwachte uitvoer nodig, met een regel --- tussen de tests; de invoer en de uitvoer zijn elk maximaal 4 KB.';
$string['errortoolarge'] = 'Een bestand is groter dan 64 KB.';
$string['errortoomany'] = 'Het project heeft meer bestanden dan deze opdracht toestaat.';
$string['errortoomanytests'] = 'Er zijn meer dan 10 tests.';
$string['errortotal'] = 'Alle bestanden samen zijn groter dan 384 KB.';
$string['errorziplarge'] = 'Het archief is groter dan 20 MB. Laat de mappen weg die de IDE maakt.';
$string['errorzipnofiles'] = 'Het archief heeft geen tekstbestanden die deel van het project kunnen zijn.';
$string['errorzippassword'] = 'Het archief is beveiligd met een wachtwoord. Maak er een zonder wachtwoord.';
$string['errorzipread'] = 'Het archief kon niet worden gelezen. Kies een ZIP-bestand.';
$string['errorzipsamename'] = 'Het archief heeft meer dan één bestand met de naam {$a}. Bestanden worden niet in mappen geplaatst, dus elke naam kan maar één keer worden gebruikt.';
$string['errorzipsamepath'] = 'Het archief heeft meer dan één bestand dat in het project {$a} zou heten.';
$string['errorziptoomany'] = 'Het archief heeft {$a->count} bestanden, maar deze opdracht staat er {$a->max} toe. Er is niets gewijzigd.';
$string['filename'] = 'Bestandsnaam';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Bestanden van het project';
$string['folders'] = 'Mappen toestaan';
$string['folders_help'] = 'Als dit is aangevinkt, kunnen de bestanden van een project in mappen staan, tot drie niveaus diep: packages in Java, Models/ en Services/ in C#, modules in Python en JavaScript, headers in C en C++. De student schrijft de map in de naam van het bestand, bijvoorbeeld models/Shape.java, en een geüpload ZIP-archief behoudt zijn mappen. Het hoofdprogramma staat nooit in een map. Mappen hebben CodeLab runner 0.46 nodig en werken niet met Jobe.';
$string['input'] = 'Invoer van het programma';
$string['lang'] = 'Programmeertaal';
$string['lang_help'] = 'De taal van de projecten van deze opdracht. De taal van een al ingeleverd project verandert niet als u die hier wijzigt.';
$string['mainfile'] = 'Hoofdprogramma';
$string['maxfiles'] = 'Maximaal aantal bestanden';
$string['maxfiles_help'] = 'Het maximale aantal bestanden van een project, van 1 tot 15; een oudere CodeLab runner staat er 6 toe. De bestanden zijn samen maximaal 384 KB. Het eerste bestand is het hoofdprogramma. Bestandsnamen hebben letters, cijfers en onderstrepingstekens, met één extensie. Mappen hebben een eigen instelling, als de server ze ondersteunt.';
$string['noassist'] = 'Geen typhulp';
$string['noassist_help'] = 'Schakelt aanvullingen, hints en snelle correcties in de editor uit, zoals voor een toets.';
$string['pluginname'] = 'CodeLab-project';
$string['privacy:comments'] = 'Opmerkingen van de docent';
$string['privacy:metadata:assignmentid'] = 'ID van de opdracht';
$string['privacy:metadata:commentfile'] = 'Het bestand van het project waar de opmerking bij hoort.';
$string['privacy:metadata:commentline'] = 'De regel van het bestand waar de opmerking bij hoort.';
$string['privacy:metadata:commentpurpose'] = 'Slaat de opmerkingen van een docent bij de regels van een project op.';
$string['privacy:metadata:commenttext'] = 'De tekst van de opmerking.';
$string['privacy:metadata:commenttime'] = 'Wanneer de opmerking is geschreven.';
$string['privacy:metadata:commentuser'] = 'De docent die de opmerking heeft geschreven.';
$string['privacy:metadata:countpurpose'] = 'Het aantal bestanden van het project.';
$string['privacy:metadata:filepurpose'] = 'De bestanden van het project van de student.';
$string['privacy:metadata:langpurpose'] = 'De programmeertaal van het project.';
$string['privacy:metadata:submissionpurpose'] = 'De ID van de inzending die het project aan de inzending van de student koppelt.';
$string['privacy:metadata:tablepurpose'] = 'Slaat de beschrijving van het project van elke inzending op.';
$string['privacy:metadata:testpurpose'] = 'Het resultaat van de laatste controle van de tests van het project.';
$string['privacy:path'] = 'Project';
$string['renamefile'] = 'Naam wijzigen';
$string['rerunnone'] = 'Er is niets om uit te voeren: de opdracht heeft geen tests of de student heeft geen opgeslagen bestanden.';
$string['reruntests'] = 'Tests opnieuw uitvoeren';
$string['reruntoomany'] = 'Het project heeft 15 bestanden. Met een testbestand mag een project er maximaal 14 hebben, dus de tests kunnen niet worden uitgevoerd.';
$string['run'] = 'Uitvoeren';
$string['setmain'] = 'Hoofdprogramma maken';
$string['setup'] = 'Voorbereiding van de database (SQL)';
$string['setup_help'] = 'Voor de taal MySQL: de opdrachten die de tabellen en rijen maken waarop de query van de student wordt uitgevoerd, bijvoorbeeld CREATE TABLE en INSERT. Ze worden vóór de query uitgevoerd, elke keer op een nieuwe database. Uitvoeren bij de studenten gebruikt dezelfde voorbereiding, dus die wordt naar hun browser gestuurd: zet er niets geheims in. Een test bevat dan SQL die na de query van de student wordt uitgevoerd (bijvoorbeeld een SELECT die een tabel controleert) en de verwachte uitvoer van het geheel; laat de invoer van de test leeg om alleen de uitvoer van de query te controleren. De rijen staan in de volgorde die de query geeft.';
$string['showresults'] = 'Studenten zien het resultaat van de tests';
$string['showresults_help'] = 'Als dit is aangevinkt, ziet een student die de tests controleert hoeveel er geslaagd zijn. De tests zelf worden nooit getoond. De docent ziet altijd het resultaat voor de opgeslagen bestanden.';
$string['similarity'] = 'Vergelijkbare projecten';
$string['similarityback'] = 'Terug naar de vergelijkbare projecten';
$string['similaritycolumn'] = 'Overeenkomst';
$string['similaritycompare'] = 'Vergelijken';
$string['similaritycompared'] = 'Vergeleken projecten: {$a}.';
$string['similarityfirst'] = 'Eerste project';
$string['similaritylevel'] = 'Minimale overeenkomst';
$string['similaritylimited'] = 'Getoond worden de {$a->shown} paren met de grootste overeenkomst van {$a->found}. Kies een hogere overeenkomst om minder paren te zien.';
$string['similaritymarked'] = 'Overeenkomende delen zijn gemarkeerd en hebben aan beide kanten hetzelfde nummer.';
$string['similaritynone'] = 'Geen twee projecten komen voor minstens {$a}% overeen.';
$string['similaritynoparts'] = 'Geen enkele functie of klasse komt in haar geheel overeen.';
$string['similaritynote'] = 'De projecten worden vergeleken op de structuur van de code: spaties, opmerkingen, de namen van variabelen en functies, de volgorde van de functies en de startbestanden tellen niet mee. Er wordt niets buiten deze site verstuurd. Vergelijkbare code is geen bewijs van overschrijven, zeker niet bij korte opdrachten: bekijk beide projecten en praat met de studenten voordat u beslist.';
$string['similaritypart'] = 'Deel {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Overeenkomende delen';
$string['similarityscore'] = 'Overeenkomst: {$a}%';
$string['similaritysecond'] = 'Tweede project';
$string['similarityshort'] = 'Projecten met te weinig eigen code om te vergelijken: {$a}.';
$string['similaritywhere'] = '{$a->file}, regels {$a->from}-{$a->to}';
$string['starter'] = 'Startbestanden';
$string['starter_help'] = 'De bestanden waarmee elk nieuw project begint, bijvoorbeeld een programma met delen die de student moet afmaken. Een student die niets wijzigt, heeft niets ingeleverd. Laat dit leeg voor een leeg hoofdprogramma.';
$string['starterchanges'] = 'Wijzigingen in de startbestanden';
$string['starterchangesnote'] = 'Vergeleken met de startbestanden zoals ze nu in de instellingen van de opdracht staan: - is een regel die de student heeft verwijderd, + is een regel die de student heeft toegevoegd.';
$string['starterstatechanged'] = 'gewijzigd';
$string['starterstatedeleted'] = 'verwijderd';
$string['starterstatenew'] = 'nieuw';
$string['starterstatesame'] = 'niet gewijzigd';
$string['stepmain'] = 'Stappen en breekpunten stoppen alleen in het hoofdprogramma; de andere bestanden lopen door zonder te stoppen.';
$string['summary'] = '{$a->files} bestand(en), {$a->size}, {$a->lang}';
$string['testendmemory'] = 'het geheugen was op';
$string['testendoutput'] = 'het programma heeft te veel afgedrukt';
$string['testendstop'] = 'het programma stopte voordat de test klaar was';
$string['testendtime'] = 'de tijd was om';
$string['testerrorn'] = 'Test {$a}: het programma is niet voltooid (fout, tijd of geheugen)';
$string['testfailedn'] = 'Test {$a}: verkeerde uitvoer';
$string['testfile'] = 'Testbestand';
$string['testfile_help'] = 'Unittests die de functies en klassen van het project aanroepen. De server voert ze uit met de bestanden van de student; elke test telt even zwaar als een test hierboven. Maximaal 20 tests, voor Python, JavaScript, Java, C#, C en C++.

* Python: functies waarvan de naam begint met test_, bijvoorbeeld <code>def test_add(): assert_eq(add(2, 3), 5)</code>, na <code>from main import add</code>. Een gewone assert werkt ook.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, na <code>const {add} = require("./main.js");</code>. De student moet de functies exporteren met module.exports.
* Java: alleen methoden en imports, zonder klasse, bijvoorbeeld <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: alleen methoden en using-regels, zonder klasse, bijvoorbeeld <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C en C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, na een #include van een header van de student of een declaratie.

Andere controles: assert_true, assert_false, assert_ne en assert_near (assertTrue, AssertTrue, ASSERT_TRUE in de andere talen). Eerst komt de waarde van het programma, dan de verwachte.

Met een testbestand heeft een project maximaal 14 bestanden (5 met een oudere CodeLab runner). Geef de studenten de exacte namen van bestanden, klassen en functies. Het testbestand wordt nooit naar de browser van een student gestuurd, maar de code van de student wordt samen met de tests uitgevoerd, dus het cijfer op basis van tests beschermt niet tegen opzettelijk bedrog: bekijk ook de code.';
$string['testfileproblem'] = 'De tests van de docent konden niet starten met je project. Controleer of het geen fouten heeft en of de namen van bestanden, klassen, functies en parameters die van de opdracht zijn.';
$string['testnotrun'] = 'niet uitgevoerd, omdat eerdere tests het programma hebben gestopt';
$string['testpassedn'] = 'Test {$a}: geslaagd';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Tests die de server uitvoert op het project van een student. Schrijf de invoer van het programma, een regel met drie gelijktekens === en de verwachte uitvoer. Zet een regel met drie streepjes --- tussen de tests, maximaal 10 tests. Een test kan beginnen met een regel args: en de opdrachtregelargumenten, gescheiden door spaties (dubbele aanhalingstekens houden spaties binnen één argument), bijvoorbeeld args: 3 "hello world"; maximaal 16 argumenten. De invoer en de verwachte uitvoer blijven op de server. Spaties aan het einde van regels en lege regels aan het slot tellen niet mee.';
$string['testsbusy'] = 'De server kan de tests nu niet uitvoeren. Probeer het over een minuut opnieuw.';
$string['testsdone'] = 'De tests zijn op je bestanden uitgevoerd. Sla het project op en lever het in.';
$string['testsnofolders'] = 'De server kan de tests niet uitvoeren, omdat hij geen bestanden in mappen accepteert.';
$string['testsnone'] = 'Deze opdracht heeft geen tests.';
$string['testsof'] = 'Tests: {$a->passed} van {$a->total} geslaagd';
$string['testsshown'] = '{$a->passed} van {$a->total} tests geslaagd.';
$string['testunitfailedn'] = 'Test {$a}: mislukt';
$string['zipconfirm'] = 'De bestanden van het archief vervangen alle bestanden in de editor. Doorgaan?';
$string['zipdownload'] = 'ZIP downloaden';
$string['zipfolders'] = 'Bestanden worden niet in mappen geplaatst, dus de mappen van het archief zijn weggelaten: controleer de imports en de namen van packages.';
$string['ziploaded'] = 'Geladen uit het archief: {$a}. Sla de wijzigingen op om de bestanden te bewaren.';
$string['zipmainmoved'] = 'Het hoofdprogramma stond in een map ({$a}) en staat er nu buiten: controleer de imports.';
$string['zipproject'] = 'Project als ZIP-archief';
$string['zipreplace'] = 'Bestanden vervangen';
$string['zipskipped'] = 'Niet geladen (projectbestanden van een IDE, niet-toegestane namen, binaire bestanden of bestanden groter dan 64 KB): {$a}.';
$string['zipupload'] = 'ZIP uploaden';
