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
 * Strings of the CodeLab assignment submission, language sr_lt.
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Dodaj fajl';
$string['allowrun'] = 'Učenici mogu da pokrenu program';
$string['autograde'] = 'Ocena iz testova';
$string['autograde_help'] = 'Ako je uključeno, ocena je udeo testova koje projekat prolazi, pomnožen najvećom ocenom. Server pokreće testove kada učenik preda projekat (nacrt se ne ocenjuje). Ocena koju je dao nastavnik se nikad ne menja. Potrebni su testovi i ocena tipa Poeni.';
$string['changefiles'] = 'Izmena fajlova projekta';
$string['checktests'] = 'Proveri testove';
$string['commentadd'] = 'Dodaj komentar';
$string['commentdelete'] = 'Obriši komentar';
$string['commentdeleteconfirm'] = 'Obrisati ovaj komentar?';
$string['commentlabel'] = 'Komentar na liniju {$a}';
$string['commentline'] = 'Komentariši ovu liniju';
$string['commentoldline'] = 'Ove linije više nema u fajlu.';
$string['commentpick'] = 'Kliknite levo od brojeva linija (ili pritisnite Alt+M u kodu) da izaberete liniju, pa napišite komentar.';
$string['commentscount'] = 'Komentara nastavnika na kodu: {$a}';
$string['commentsnone'] = 'Još nema komentara.';
$string['commentstitle'] = 'Komentari na kod';
$string['commentwhere'] = '{$a->file}, linija {$a->line}';
$string['confirmdelete'] = 'Obrisati fajl {$a}? Ostali fajlovi ostaju.';
$string['default'] = 'Podrazumevano uključeno';
$string['default_help'] = 'Ako je postavljeno, ovaj način predaje biće podrazumevano uključen u svim novim zadacima.';
$string['deletefile'] = 'Obriši fajl';
$string['editorlabel'] = 'Kod fajla';
$string['enabled'] = 'CodeLab projekat';
$string['enabled_help'] = 'Kada je uključeno, učenici u CodeLab editoru koda pišu i predaju projekat od najviše 15 fajlova u programskom jeziku.';
$string['errorbinary'] = 'Mogu da se predaju samo tekstualni fajlovi.';
$string['errorcommentempty'] = 'Komentar je prazan.';
$string['errorcommentline'] = 'Komentar traži fajl projekta i njegovu liniju.';
$string['errorcommenttoolong'] = 'Komentar ima najviše {$a} znakova.';
$string['errorcommenttoomany'] = 'Predaja ima najviše {$a} komentara.';
$string['errorfolders'] = 'U ovom zadatku nema foldera: upišite samo ime fajla.';
$string['errorinvalid'] = 'Fajlovi projekta nisu mogli da se pročitaju.';
$string['errormainfolder'] = 'Glavni program ne može da bude u folderu.';
$string['errorname'] = 'Ime fajla nije dozvoljeno ili se koristi dvaput. Koristite slova, cifre i donje crte sa jednom ekstenzijom, na primer main.py.';
$string['errornametaken'] = 'Fajl sa ovim imenom već postoji.';
$string['errornosubmission'] = 'Učenik nema predaju.';
$string['errorpath'] = 'Ime nije dozvoljeno. Koristite slova engleske abecede, cifre i donju crtu, sa jednom ekstenzijom, i najviše tri foldera ispred, na primer models/Shape.java. Folder ne može da se zove prog niti isto kao neki fajl.';
$string['errorsqlargs'] = 'Testovi SQL zadatka nemaju argumente: uklonite redove args:.';
$string['errortestfilelarge'] = 'Test fajl je prevelik: najviše 48 KB.';
$string['errortestfilemany'] = 'Test fajl ima više od 20 testova.';
$string['errortestfilenone'] = 'U test fajlu nije nađen nijedan test. U pomoći piše kako se test piše u ovom jeziku; za Java i C# pišu se samo metode, bez klase oko njih.';
$string['errortestfilesame'] = 'Dva testa u test fajlu imaju isto ime.';
$string['errortests'] = 'Testovi nisu ispravno napisani: svaki test traži ulaz, red ===, pa očekivani izlaz, a između testova je red ---; ulaz i izlaz imaju najviše 4 KB.';
$string['errortoolarge'] = 'Neki fajl je veći od 64 KB.';
$string['errortoomany'] = 'Projekat ima više fajlova nego što ovaj zadatak dozvoljava.';
$string['errortoomanytests'] = 'Testova ima više od 10.';
$string['errortotal'] = 'Svi fajlovi zajedno su veći od 384 KB.';
$string['errorziplarge'] = 'Arhiva je veća od 20 MB. Izostavite foldere koje pravi razvojno okruženje.';
$string['errorzipnofiles'] = 'U arhivi nema tekstualnih fajlova koji mogu da budu deo projekta.';
$string['errorzippassword'] = 'Arhiva je zaštićena lozinkom. Napravite arhivu bez lozinke.';
$string['errorzipread'] = 'Arhiva nije mogla da se pročita. Izaberite ZIP fajl.';
$string['errorzipsamename'] = 'U arhivi ima više fajlova sa imenom {$a}. Fajlovi se ne stavljaju u foldere, pa svako ime može da se koristi samo jednom.';
$string['errorzipsamepath'] = 'U arhivi ima više fajlova koji bi u projektu bili {$a}.';
$string['errorziptoomany'] = 'Arhiva ima {$a->count} fajlova, a ovaj zadatak dozvoljava {$a->max}. Ništa nije promenjeno.';
$string['filename'] = 'Ime fajla';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Fajlovi projekta';
$string['folders'] = 'Dozvoli foldere';
$string['folders_help'] = 'Ako je uključeno, fajlovi projekta mogu da budu u folderima, najviše tri u dubinu: paketi u Javi, Models/ i Services/ u jeziku C#, moduli u Pythonu i JavaScriptu, zaglavlja u C i C++. Učenik upisuje folder u ime fajla, na primer models/Shape.java, a ZIP arhiva zadržava svoje foldere. Glavni program nikad nije u folderu. Za foldere je potreban CodeLab runner 0.46, a na Jobe serveru ne rade.';
$string['input'] = 'Ulaz programa';
$string['lang'] = 'Programski jezik';
$string['lang_help'] = 'Jezik projekata u ovom zadatku. Jezik već predatog projekta se ne menja kada ga ovde promenite.';
$string['mainfile'] = 'Glavni program';
$string['maxfiles'] = 'Najveći broj fajlova';
$string['maxfiles_help'] = 'Najviše fajlova koje projekat može da ima, od 1 do 15; stariji CodeLab runner dozvoljava 6. Svi fajlovi zajedno imaju najviše 384 KB. Prvi fajl je glavni program. Imena fajlova imaju slova, cifre i donje crte, sa jednom ekstenzijom. Folderi se dozvoljavaju posebnim podešavanjem, ako ih server podržava.';
$string['noassist'] = 'Bez pomoći pri kucanju';
$string['noassist_help'] = 'Isključuje dopunjavanje, savete i brze popravke u editoru, kao na kontrolnom.';
$string['pluginname'] = 'CodeLab projekat';
$string['privacy:comments'] = 'Komentari nastavnika';
$string['privacy:metadata:assignmentid'] = 'ID zadatka';
$string['privacy:metadata:commentfile'] = 'Fajl projekta na koji se komentar odnosi.';
$string['privacy:metadata:commentline'] = 'Linija fajla na koju se komentar odnosi.';
$string['privacy:metadata:commentpurpose'] = 'Čuva komentare nastavnika na linije projekta.';
$string['privacy:metadata:commenttext'] = 'Tekst komentara.';
$string['privacy:metadata:commenttime'] = 'Kada je komentar napisan.';
$string['privacy:metadata:commentuser'] = 'Nastavnik koji je napisao komentar.';
$string['privacy:metadata:countpurpose'] = 'Broj fajlova projekta.';
$string['privacy:metadata:filepurpose'] = 'Fajlovi projekta učenika.';
$string['privacy:metadata:langpurpose'] = 'Programski jezik projekta.';
$string['privacy:metadata:submissionpurpose'] = 'ID predaje koji povezuje projekat sa predajom učenika.';
$string['privacy:metadata:tablepurpose'] = 'Čuva opis projekta svake predaje.';
$string['privacy:metadata:testpurpose'] = 'Rezultat poslednje provere testova projekta.';
$string['privacy:path'] = 'Projekat';
$string['renamefile'] = 'Preimenuj';
$string['rerunnone'] = 'Nema šta da se pokrene: zadatak nema testove ili učenik nema sačuvane fajlove.';
$string['reruntests'] = 'Ponovo pokreni testove';
$string['reruntoomany'] = 'Projekat ima 15 fajlova. Uz test fajl projekat može da ima najviše 14, pa testovi ne mogu da se pokrenu.';
$string['run'] = 'Pokreni';
$string['setmain'] = 'Postavi za glavni';
$string['setup'] = 'Priprema baze (SQL)';
$string['setup_help'] = 'Za jezik MySQL: naredbe koje prave tabele i redove nad kojima radi upit učenika, na primer CREATE TABLE i INSERT. Izvršavaju se pre upita, svaki put nad svežom bazom. Dugme Run učenika koristi istu pripremu, pa se ona šalje u njegov pregledač: ne stavljajte tajne u nju. Test tada sadrži SQL koji se izvršava posle upita učenika (na primer SELECT koji proverava tabelu) i očekivani izlaz celog izvršavanja; ostavite ulaz testa prazan da se proverava samo izlaz upita. Redovi stižu redom kojim ih upit daje.';
$string['showresults'] = 'Učenici vide rezultat testova';
$string['showresults_help'] = 'Ako je uključeno, učenik koji proveri testove vidi koliko ih je prošlo. Sami testovi se nikad ne prikazuju. Nastavnik uvek vidi rezultat za sačuvane fajlove.';
$string['similarity'] = 'Slični projekti';
$string['similarityback'] = 'Nazad na slične projekte';
$string['similaritycolumn'] = 'Sličnost';
$string['similaritycompare'] = 'Uporedi';
$string['similaritycompared'] = 'Upoređeno projekata: {$a}.';
$string['similarityfirst'] = 'Prvi projekat';
$string['similaritylevel'] = 'Najmanja sličnost';
$string['similaritylimited'] = 'Prikazano je {$a->shown} najsličnijih parova od {$a->found}. Izaberite veću sličnost da biste videli manje parova.';
$string['similaritymarked'] = 'Delovi koji se poklapaju su označeni i imaju isti broj na obe strane.';
$string['similaritynone'] = 'Nema dva projekta koja su slična bar {$a}%.';
$string['similaritynoparts'] = 'Nijedna funkcija ili klasa se ne poklapa kao celina.';
$string['similaritynote'] = 'Projekti se porede po strukturi koda: razmaci, komentari, imena promenljivih i funkcija, redosled funkcija i početni fajlovi se ne računaju. Ništa se ne šalje van ovog sajta. Sličan kod nije dokaz prepisivanja, pogotovo u kratkim zadacima: pogledajte oba projekta i razgovarajte sa učenicima pre nego što odlučite.';
$string['similaritypart'] = 'Deo {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Delovi koji se poklapaju';
$string['similarityscore'] = 'Sličnost: {$a}%';
$string['similaritysecond'] = 'Drugi projekat';
$string['similarityshort'] = 'Projekata sa premalo sopstvenog koda za poređenje: {$a}.';
$string['similaritywhere'] = '{$a->file}, linije {$a->from}-{$a->to}';
$string['starter'] = 'Početni fajlovi';
$string['starter_help'] = 'Fajlovi sa kojima počinje svaki novi projekat, na primer program sa delovima koje učenik treba da dovrši. Učenik koji ništa ne promeni nije ništa predao. Ostavite prazno za prazan glavni program.';
$string['starterchanges'] = 'Izmene u početnim fajlovima';
$string['starterchangesnote'] = 'Poređenje sa početnim fajlovima kakvi su sada u podešavanjima zadatka: - je linija koju je učenik uklonio, + je linija koju je učenik dodao.';
$string['starterstatechanged'] = 'izmenjen';
$string['starterstatedeleted'] = 'obrisan';
$string['starterstatenew'] = 'nov';
$string['starterstatesame'] = 'nije menjan';
$string['stepmain'] = 'Korak i tačke prekida zaustavljaju samo glavni program; ostali fajlovi se izvršavaju bez zaustavljanja.';
$string['summary'] = 'Fajlova: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'ponestalo je memorije';
$string['testendoutput'] = 'program je ispisao previše';
$string['testendstop'] = 'program se zaustavio pre kraja testa';
$string['testendtime'] = 'isteklo je vreme';
$string['testerrorn'] = 'Test {$a}: program se nije završio (greška, vreme ili memorija)';
$string['testfailedn'] = 'Test {$a}: pogrešan izlaz';
$string['testfile'] = 'Test fajl';
$string['testfile_help'] = 'Jedinični testovi koji pozivaju funkcije i klase projekta. Server ih pokreće zajedno sa fajlovima učenika, a svaki test vredi isto kao test iznad. Najviše 20 testova, za Python, JavaScript, Java, C#, C i C++.

* Python: funkcije čije ime počinje sa test_, na primer <code>def test_add(): assert_eq(add(2, 3), 5)</code>, posle <code>from main import add</code>. Radi i običan assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, posle <code>const {add} = require("./main.js");</code>. Učenik mora da izveze funkcije pomoću module.exports.
* Java: samo metode i import linije, bez klase, na primer <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: samo metode i using linije, bez klase, na primer <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C i C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, posle #include zaglavlja učenika ili deklaracije.

Ostale provere: assert_true, assert_false, assert_ne i assert_near (assertTrue, AssertTrue, ASSERT_TRUE u ostalim jezicima). Prvo ide vrednost iz programa, pa očekivana.

Uz test fajl projekat ima najviše 14 fajlova (5 ako je CodeLab runner stariji). Učenicima napišite tačna imena fajlova, klasa i funkcija. Test fajl se nikad ne šalje u pregledač učenika, ali kod učenika radi zajedno sa testovima, pa ocena iz testova nije dokaz protiv namernog varanja: pogledajte i kod.';
$string['testfileproblem'] = 'Testovi nastavnika nisu mogli da se pokrenu sa vašim projektom. Proverite da li projekat radi bez grešaka i da li su imena fajlova, klasa, funkcija i parametara ista kao u zadatku.';
$string['testnotrun'] = 'nije pokrenut, jer su testovi pre njega zaustavili program';
$string['testpassedn'] = 'Test {$a}: prošao';
$string['tests'] = 'Testovi';
$string['tests_help'] = 'Testovi koje server pokreće nad projektom učenika. Napišite ulaz programa, red sa tri znaka jednakosti ===, pa očekivani izlaz. Između testova stavite red sa tri crtice ---, najviše 10 testova. Test može da počne redom args: i argumentima komandne linije razdvojenim razmacima (navodnici čuvaju razmake unutar jednog argumenta), na primer args: 3 "hello world"; najviše 16 argumenata. Ulaz i očekivani izlaz ostaju na serveru. Razmaci na kraju redova i prazni redovi na kraju se ne računaju.';
$string['testsbusy'] = 'Server sada ne može da pokrene testove. Pokušajte za minut.';
$string['testsdone'] = 'Testovi su pokrenuti nad vašim fajlovima. Sačuvajte i predajte projekat.';
$string['testsnofolders'] = 'Server ne može da pokrene testove, jer ne prima fajlove u folderima.';
$string['testsnone'] = 'Ovaj zadatak nema testove.';
$string['testsof'] = 'Testovi: prošlo {$a->passed} od {$a->total}';
$string['testsshown'] = 'Prošlo je {$a->passed} od {$a->total} testova.';
$string['testunitfailedn'] = 'Test {$a}: nije prošao';
$string['zipconfirm'] = 'Fajlovi iz arhive zamenjuju sve fajlove u editoru. Nastaviti?';
$string['zipdownload'] = 'Preuzmi ZIP';
$string['zipfolders'] = 'Fajlovi se ne stavljaju u foldere, pa su folderi iz arhive izostavljeni: proverite uvoze i imena paketa.';
$string['ziploaded'] = 'Učitano iz arhive: {$a}. Sačuvajte izmene da bi fajlovi ostali.';
$string['zipmainmoved'] = 'Glavni program je bio u folderu ({$a}), a sada je van njega: proverite šta uvozi.';
$string['zipproject'] = 'Projekat kao ZIP arhiva';
$string['zipreplace'] = 'Zameni fajlove';
$string['zipskipped'] = 'Nije učitano (projektni fajlovi razvojnog okruženja, nedozvoljena imena, binarni fajlovi ili fajlovi veći od 64 KB): {$a}.';
$string['zipupload'] = 'Otpremi ZIP';
