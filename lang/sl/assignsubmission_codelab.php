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
 * Strings for component 'assignsubmission_codelab', language 'sl' (Slovenian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Dodaj datoteko';
$string['allowrun'] = 'Študenti lahko zaženejo program';
$string['autograde'] = 'Ocena iz preizkusov';
$string['autograde_help'] = 'Če je označeno, je ocena delež preizkusov, ki jih projekt opravi, pomnožen z najvišjo oceno. Strežnik zažene preizkuse, ko študent odda projekt (osnutek se ne oceni). Ocena, ki jo je dal učitelj, se nikoli ne spremeni. Potrebni so preizkusi in ocena vrste Točke.';
$string['changefiles'] = 'Spremeni datoteke projekta';
$string['checktests'] = 'Preveri preizkuse';
$string['commentadd'] = 'Dodaj komentar';
$string['commentdelete'] = 'Izbriši komentar';
$string['commentdeleteconfirm'] = 'Želite izbrisati ta komentar?';
$string['commentlabel'] = 'Komentar k vrstici {$a}';
$string['commentline'] = 'Komentiraj to vrstico';
$string['commentoldline'] = 'Te vrstice ni več v datoteki.';
$string['commentpick'] = 'Kliknite levo od številk vrstic (ali v kodi pritisnite Alt+M), da izberete vrstico, nato napišite komentar.';
$string['commentscount'] = 'Učiteljevi komentarji h kodi: {$a}';
$string['commentsnone'] = 'Komentarjev še ni.';
$string['commentstitle'] = 'Komentarji h kodi';
$string['commentwhere'] = '{$a->file}, vrstica {$a->line}';
$string['confirmdelete'] = 'Želite izbrisati datoteko {$a}? Druge datoteke ostanejo.';
$string['default'] = 'Privzeto omogočeno';
$string['default_help'] = 'Če je nastavljeno, bo ta način oddaje privzeto omogočen za vse nove naloge.';
$string['deletefile'] = 'Izbriši datoteko';
$string['editorlabel'] = 'Koda datoteke';
$string['enabled'] = 'Projekt CodeLab';
$string['enabled_help'] = 'Če je omogočeno, študenti v urejevalniku kode CodeLab napišejo in oddajo projekt z največ 15 datotekami v programskem jeziku.';
$string['errorbinary'] = 'Oddati je mogoče samo besedilne datoteke.';
$string['errorcommentempty'] = 'Komentar je prazen.';
$string['errorcommentline'] = 'Komentar potrebuje datoteko projekta in njeno vrstico.';
$string['errorcommenttoolong'] = 'Komentar ima največ {$a} znakov.';
$string['errorcommenttoomany'] = 'Oddaja ima največ {$a} komentarjev.';
$string['errorfolders'] = 'Ta naloga nima map: napišite samo ime datoteke.';
$string['errorinvalid'] = 'Datotek projekta ni bilo mogoče prebrati.';
$string['errormainfolder'] = 'Glavni program ne more biti v mapi.';
$string['errorname'] = 'Ime datoteke ni dovoljeno ali je uporabljeno dvakrat. Uporabite črke, števke in podčrtaje z eno končnico, na primer main.py.';
$string['errornametaken'] = 'Datoteka s tem imenom že obstaja.';
$string['errornosubmission'] = 'Študent nima oddaje.';
$string['errorpath'] = 'Ime ni dovoljeno. Uporabite črke brez šumnikov, števke in podčrtaje z eno končnico ter pred njimi največ tri mape, na primer models/Shape.java. Mapa se ne sme imenovati prog ali enako kot datoteka.';
$string['errorsqlargs'] = 'Preizkusi naloge SQL nimajo argumentov: odstranite vrstice args:.';
$string['errortestfilelarge'] = 'Datoteka s preizkusi je prevelika: največ 48 KB.';
$string['errortestfilemany'] = 'Datoteka s preizkusi ima več kot 20 preizkusov.';
$string['errortestfilenone'] = 'V datoteki s preizkusi ni bilo najdenega preizkusa. Pomoč pojasni, kako se preizkus napiše v tem jeziku; v Javi in C# napišite samo metode, brez razreda okoli njih.';
$string['errortestfilesame'] = 'Dva preizkusa v datoteki s preizkusi imata enako ime.';
$string['errortests'] = 'Preizkusi niso pravilno napisani: vsak preizkus potrebuje vhod, vrstico === in pričakovani izhod, med preizkusi pa vrstico ---; vhod in izhod imata največ po 4 KB.';
$string['errortoolarge'] = 'Datoteka je večja od 64 KB.';
$string['errortoomany'] = 'Projekt ima več datotek, kot jih dovoljuje ta naloga.';
$string['errortoomanytests'] = 'Preizkusov je več kot 10.';
$string['errortotal'] = 'Vse datoteke skupaj so večje od 384 KB.';
$string['errorziplarge'] = 'Arhiv je večji od 20 MB. Izpustite mape, ki jih naredi IDE.';
$string['errorzipnofiles'] = 'Arhiv nima besedilnih datotek, ki bi lahko bile del projekta.';
$string['errorzippassword'] = 'Arhiv je zaščiten z geslom. Naredite arhiv brez gesla.';
$string['errorzipread'] = 'Arhiva ni bilo mogoče prebrati. Izberite datoteko ZIP.';
$string['errorzipsamename'] = 'Arhiv ima več kot eno datoteko z imenom {$a}. Datoteke se ne shranijo v mape, zato je vsako ime mogoče uporabiti samo enkrat.';
$string['errorzipsamepath'] = 'Arhiv ima več kot eno datoteko, ki bi se v projektu imenovala {$a}.';
$string['errorziptoomany'] = 'Število datotek v arhivu: {$a->count}, ta naloga pa jih dovoljuje {$a->max}. Nič ni bilo spremenjeno.';
$string['filename'] = 'Ime datoteke';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Datoteke projekta';
$string['folders'] = 'Dovoli mape';
$string['folders_help'] = 'Če je označeno, so datoteke projekta lahko v mapah, največ na treh ravneh: paketi v Javi, Models/ in Services/ v C#, moduli v Pythonu in JavaScriptu, zaglavja v C in C++. Študent napiše mapo v ime datoteke, na primer models/Shape.java, naloženi arhiv ZIP pa ohrani svoje mape. Glavni program ni nikoli v mapi. Mape potrebujejo CodeLab runner 0.46 in ne delujejo z Jobe.';
$string['input'] = 'Vhod programa';
$string['lang'] = 'Programski jezik';
$string['lang_help'] = 'Jezik projektov te naloge. Jezik že oddanega projekta se ne spremeni, če ga spremenite tukaj.';
$string['mainfile'] = 'Glavni program';
$string['maxfiles'] = 'Največje število datotek';
$string['maxfiles_help'] = 'Največje število datotek projekta, od 1 do 15; starejši CodeLab runner jih dovoljuje 6. Datoteke imajo skupaj največ 384 KB. Prva datoteka je glavni program. Imena datotek imajo črke, števke in podčrtaje z eno končnico. Mape imajo svojo nastavitev, če jih strežnik podpira.';
$string['noassist'] = 'Brez pomoči pri pisanju';
$string['noassist_help'] = 'V urejevalniku izklopi dokončevanje, namige in hitre popravke, kot na izpitu.';
$string['pluginname'] = 'Projekt CodeLab';
$string['privacy:comments'] = 'Komentarji učitelja';
$string['privacy:metadata:assignmentid'] = 'ID naloge';
$string['privacy:metadata:commentfile'] = 'Datoteka projekta, na katero se nanaša komentar.';
$string['privacy:metadata:commentline'] = 'Vrstica datoteke, na katero se nanaša komentar.';
$string['privacy:metadata:commentpurpose'] = 'Shrani komentarje učitelja k vrsticam projekta.';
$string['privacy:metadata:commenttext'] = 'Besedilo komentarja.';
$string['privacy:metadata:commenttime'] = 'Kdaj je bil komentar napisan.';
$string['privacy:metadata:commentuser'] = 'Učitelj, ki je napisal komentar.';
$string['privacy:metadata:countpurpose'] = 'Število datotek projekta.';
$string['privacy:metadata:filepurpose'] = 'Datoteke študentovega projekta.';
$string['privacy:metadata:langpurpose'] = 'Programski jezik projekta.';
$string['privacy:metadata:submissionpurpose'] = 'ID oddaje, ki povezuje projekt s študentovo oddajo.';
$string['privacy:metadata:tablepurpose'] = 'Shrani opis projekta vsake oddaje.';
$string['privacy:metadata:testpurpose'] = 'Rezultat zadnjega preverjanja preizkusov projekta.';
$string['privacy:path'] = 'Projekt';
$string['renamefile'] = 'Preimenuj';
$string['rerunnone'] = 'Ni česa zagnati: naloga nima preizkusov ali študent nima shranjenih datotek.';
$string['reruntests'] = 'Znova zaženi preizkuse';
$string['reruntoomany'] = 'Projekt ima 15 datotek. Z datoteko s preizkusi jih ima projekt lahko največ 14, zato preizkusov ni mogoče zagnati.';
$string['run'] = 'Zaženi';
$string['setmain'] = 'Nastavi kot glavni';
$string['setup'] = 'Priprava podatkovne baze (SQL)';
$string['setup_help'] = 'Za jezik MySQL: stavki, ki ustvarijo tabele in vrstice za študentovo poizvedbo, na primer CREATE TABLE in INSERT. Izvedejo se pred poizvedbo, vsakič v novi podatkovni bazi. Gumb Zaženi pri študentih uporablja isto pripravo, zato se pošlje v njihov brskalnik: vanjo ne pišite skrivnosti. Preizkus potem vsebuje SQL, ki se izvede po študentovi poizvedbi (na primer SELECT, ki preveri tabelo), in pričakovani izhod celotnega izvajanja; vhod preizkusa pustite prazen, če želite preveriti samo izhod poizvedbe. Vrstice so v vrstnem redu, ki ga da poizvedba.';
$string['showresults'] = 'Študenti vidijo rezultat preizkusov';
$string['showresults_help'] = 'Če je označeno, študent, ki preveri preizkuse, vidi, koliko jih je uspelo. Sami preizkusi se nikoli ne prikažejo. Učitelj vedno vidi rezultat za shranjene datoteke.';
$string['similarity'] = 'Podobni projekti';
$string['similarityback'] = 'Nazaj na podobne projekte';
$string['similaritycolumn'] = 'Podobnost';
$string['similaritycompare'] = 'Primerjaj';
$string['similaritycompared'] = 'Primerjani projekti: {$a}.';
$string['similarityfirst'] = 'Prvi projekt';
$string['similaritylevel'] = 'Najmanjša podobnost';
$string['similaritylimited'] = 'Prikazani so najbolj podobni pari: {$a->shown} od {$a->found}. Izberite večjo podobnost, če želite videti manj parov.';
$string['similaritymarked'] = 'Ujemajoči se deli so označeni in imajo na obeh straneh isto številko.';
$string['similaritynone'] = 'Nobena projekta si nista podobna vsaj {$a}%.';
$string['similaritynoparts'] = 'Nobena funkcija ali razred se ne ujema v celoti.';
$string['similaritynote'] = 'Projekti se primerjajo po zgradbi kode: presledki, komentarji, imena spremenljivk in funkcij, vrstni red funkcij in začetne datoteke se ne upoštevajo. Nič se ne pošlje zunaj tega spletnega mesta. Podobna koda ni dokaz prepisovanja, še posebej pri kratkih nalogah: preden se odločite, si oglejte oba projekta in se pogovorite s študenti.';
$string['similaritypart'] = 'Del {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Ujemajoči se deli';
$string['similarityscore'] = 'Podobnost: {$a}%';
$string['similaritysecond'] = 'Drugi projekt';
$string['similarityshort'] = 'Projekti s premalo lastne kode za primerjavo: {$a}.';
$string['similaritywhere'] = '{$a->file}, vrstice {$a->from}-{$a->to}';
$string['starter'] = 'Začetne datoteke';
$string['starter_help'] = 'Datoteke, s katerimi se začne vsak nov projekt, na primer program z deli, ki jih mora študent dokončati. Študent, ki ničesar ne spremeni, ni ničesar oddal. Pustite prazno za prazen glavni program.';
$string['starterchanges'] = 'Spremembe v začetnih datotekah';
$string['starterchangesnote'] = 'V primerjavi z začetnimi datotekami, kot so zdaj v nastavitvah naloge: - je vrstica, ki jo je študent odstranil, + je vrstica, ki jo je študent dodal.';
$string['starterstatechanged'] = 'spremenjena';
$string['starterstatedeleted'] = 'izbrisana';
$string['starterstatenew'] = 'nova';
$string['starterstatesame'] = 'brez sprememb';
$string['stepmain'] = 'Korak in prekinitvene točke se ustavijo samo v glavnem programu; druge datoteke tečejo brez ustavljanja.';
$string['summary'] = 'Datoteke: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'zmanjkalo je pomnilnika';
$string['testendoutput'] = 'program je izpisal preveč';
$string['testendstop'] = 'program se je ustavil pred koncem preizkusa';
$string['testendtime'] = 'čas je potekel';
$string['testerrorn'] = 'Preizkus {$a}: program se ni končal (napaka, čas ali pomnilnik)';
$string['testfailedn'] = 'Preizkus {$a}: napačen izhod';
$string['testfile'] = 'Datoteka s preizkusi';
$string['testfile_help'] = 'Preizkusi enot, ki kličejo funkcije in razrede projekta. Strežnik jih zažene s študentovimi datotekami; vsak preizkus šteje enako kot preizkus zgoraj. Največ 20 preizkusov, za Python, JavaScript, Javo, C#, C in C++.

* Python: funkcije, katerih ime se začne s test_, na primer <code>def test_add(): assert_eq(add(2, 3), 5)</code>, po <code>from main import add</code>. Deluje tudi navaden assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, po <code>const {add} = require("./main.js");</code>. Študent mora funkcije izvoziti z module.exports.
* Java: samo metode in uvozi, brez razreda, na primer <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: samo metode in vrstice using, brez razreda, na primer <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C in C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, po #include študentovega zaglavja ali po deklaraciji.

Druga preverjanja: assert_true, assert_false, assert_ne in assert_near (assertTrue, AssertTrue, ASSERT_TRUE v drugih jezikih). Najprej je vrednost iz programa, nato pričakovana.

Z datoteko s preizkusi ima projekt največ 14 datotek (5 s starejšim CodeLab runner). Študentom povejte natančna imena datotek, razredov in funkcij. Datoteka s preizkusi se nikoli ne pošlje v študentov brskalnik, vendar študentova koda teče skupaj s preizkusi, zato ocena iz preizkusov ne varuje pred namernim goljufanjem: oglejte si tudi kodo.';
$string['testfileproblem'] = 'Učiteljevih preizkusov z vašim projektom ni bilo mogoče začeti. Preverite, da nima napak in da so imena datotek, razredov, funkcij in parametrov taka kot v nalogi.';
$string['testnotrun'] = 'ni zagnan, ker so prejšnji preizkusi ustavili program';
$string['testpassedn'] = 'Preizkus {$a}: uspešen';
$string['tests'] = 'Preizkusi';
$string['tests_help'] = 'Preizkusi, ki jih strežnik zažene na študentovem projektu. Napišite vhod programa, vrstico s tremi enačaji === in pričakovani izhod. Med preizkuse dajte vrstico s tremi vezaji ---, največ 10 preizkusov. Preizkus se lahko začne z vrstico args: in argumenti ukazne vrstice, ločenimi s presledki (dvojni narekovaji ohranijo presledke znotraj enega argumenta), na primer args: 3 "hello world"; največ 16 argumentov. Vhod in pričakovani izhod ostaneta na strežniku. Presledki na koncu vrstic in prazne vrstice na koncu se ne upoštevajo.';
$string['testsbusy'] = 'Strežnik zdaj ne more zagnati preizkusov. Poskusite znova čez minuto.';
$string['testsdone'] = 'Preizkusi so se izvedli na vaših datotekah. Shranite in oddajte projekt.';
$string['testsnofolders'] = 'Strežnik ne more zagnati preizkusov, ker ne sprejema datotek v mapah.';
$string['testsnone'] = 'Ta naloga nima preizkusov.';
$string['testsof'] = 'Preizkusi: uspešnih {$a->passed} od {$a->total}';
$string['testsshown'] = 'Uspešnih preizkusov: {$a->passed} od {$a->total}.';
$string['testunitfailedn'] = 'Preizkus {$a}: neuspešen';
$string['zipconfirm'] = 'Datoteke iz arhiva zamenjajo vse datoteke v urejevalniku. Želite nadaljevati?';
$string['zipdownload'] = 'Prenesi ZIP';
$string['zipfolders'] = 'Datoteke se ne shranijo v mape, zato so bile mape arhiva izpuščene: preverite uvoze in imena paketov.';
$string['ziploaded'] = 'Naloženo iz arhiva: {$a}. Shranite spremembe, da datoteke ostanejo.';
$string['zipmainmoved'] = 'Glavni program je bil v mapi ({$a}), zdaj pa je zunaj nje: preverite njegove uvoze.';
$string['zipproject'] = 'Projekt kot arhiv ZIP';
$string['zipreplace'] = 'Zamenjaj datoteke';
$string['zipskipped'] = 'Ni naloženo (projektne datoteke IDE, nedovoljena imena, binarne datoteke ali datoteke nad 64 KB): {$a}.';
$string['zipupload'] = 'Naloži ZIP';
