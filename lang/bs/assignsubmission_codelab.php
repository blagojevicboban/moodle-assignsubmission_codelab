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
 * Strings for component 'assignsubmission_codelab', language 'bs' (Bosnian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Dodaj fajl';
$string['allowrun'] = 'Studenti mogu pokrenuti program';
$string['autograde'] = 'Ocjena iz testova';
$string['autograde_help'] = 'Ako je označeno, ocjena je udio testova koje projekat prođe, pomnožen s najvišom ocjenom. Server pokreće testove kada student preda projekat (nacrt se ne ocjenjuje). Ocjena koju je dao nastavnik nikada se ne mijenja. Potrebni su testovi i ocjena vrste Bodovi.';
$string['changefiles'] = 'Promijeni fajlove projekta';
$string['checktests'] = 'Provjeri testove';
$string['commentadd'] = 'Dodaj komentar';
$string['commentdelete'] = 'Obriši komentar';
$string['commentdeleteconfirm'] = 'Obrisati ovaj komentar?';
$string['commentlabel'] = 'Komentar na liniju {$a}';
$string['commentline'] = 'Komentariši ovu liniju';
$string['commentoldline'] = 'Ove linije više nema u fajlu.';
$string['commentpick'] = 'Kliknite lijevo od brojeva linija (ili pritisnite Alt+M u kodu) da odaberete liniju, pa napišite komentar.';
$string['commentscount'] = 'Komentari nastavnika na kod: {$a}';
$string['commentsnone'] = 'Još nema komentara.';
$string['commentstitle'] = 'Komentari na kod';
$string['commentwhere'] = '{$a->file}, linija {$a->line}';
$string['confirmdelete'] = 'Obrisati fajl {$a}? Ostali fajlovi ostaju.';
$string['default'] = 'Podrazumijevano omogućeno';
$string['default_help'] = 'Ako je postavljeno, ovaj način predaje bit će podrazumijevano omogućen u svim novim zadacima.';
$string['deletefile'] = 'Obriši fajl';
$string['editorlabel'] = 'Kod fajla';
$string['enabled'] = 'CodeLab projekat';
$string['enabled_help'] = 'Ako je omogućeno, studenti pišu i predaju projekat od najviše 15 fajlova u programskom jeziku, u uređivaču koda CodeLab.';
$string['errorbinary'] = 'Mogu se predati samo tekstualni fajlovi.';
$string['errorcommentempty'] = 'Komentar je prazan.';
$string['errorcommentline'] = 'Komentar treba fajl projekta i njegovu liniju.';
$string['errorcommenttoolong'] = 'Komentar ima najviše {$a} znakova.';
$string['errorcommenttoomany'] = 'Predaja ima najviše {$a} komentara.';
$string['errorfolders'] = 'U ovom zadatku nema foldera: upišite samo naziv fajla.';
$string['errorinvalid'] = 'Fajlovi projekta nisu se mogli pročitati.';
$string['errormainfolder'] = 'Glavni program ne može biti u folderu.';
$string['errorname'] = 'Naziv fajla nije dozvoljen ili se koristi dvaput. Koristite slova, cifre i donje crte s jednom ekstenzijom, na primjer main.py.';
$string['errornametaken'] = 'Fajl s tim nazivom već postoji.';
$string['errornosubmission'] = 'Student nema predaju.';
$string['errorpath'] = 'Naziv nije dozvoljen. Koristite slova engleske abecede, cifre i donje crte s jednom ekstenzijom, a ispred najviše tri foldera, na primjer models/Shape.java. Folder se ne smije zvati prog niti isto kao neki fajl.';
$string['errorsqlargs'] = 'Testovi SQL zadatka nemaju argumente: uklonite linije args:.';
$string['errortestfilelarge'] = 'Fajl s testovima je prevelik: najviše 48 KB.';
$string['errortestfilemany'] = 'Fajl s testovima ima više od 20 testova.';
$string['errortestfilenone'] = 'U fajlu s testovima nije pronađen nijedan test. U pomoći piše kako se test piše u ovom jeziku; u Javi i jeziku C# pišite samo metode, bez klase oko njih.';
$string['errortestfilesame'] = 'Dva testa u fajlu s testovima imaju isti naziv.';
$string['errortests'] = 'Testovi nisu ispravno napisani: svaki test treba ulaz, liniju === i očekivani izlaz, s linijom --- između testova; ulaz i izlaz imaju najviše po 4 KB.';
$string['errortoolarge'] = 'Fajl je veći od 64 KB.';
$string['errortoomany'] = 'Projekat ima više fajlova nego što ovaj zadatak dozvoljava.';
$string['errortoomanytests'] = 'Ima više od 10 testova.';
$string['errortotal'] = 'Svi fajlovi zajedno veći su od 384 KB.';
$string['errorziplarge'] = 'Arhiva je veća od 20 MB. Izostavite foldere koje pravi IDE.';
$string['errorzipnofiles'] = 'Arhiva nema tekstualnih fajlova koji mogu biti dio projekta.';
$string['errorzippassword'] = 'Arhiva je zaštićena lozinkom. Napravite arhivu bez lozinke.';
$string['errorzipread'] = 'Arhiva se nije mogla pročitati. Odaberite ZIP fajl.';
$string['errorzipsamename'] = 'Arhiva ima više od jednog fajla s nazivom {$a}. Fajlovi se ne stavljaju u foldere, pa se svaki naziv može koristiti samo jednom.';
$string['errorzipsamepath'] = 'Arhiva ima više od jednog fajla koji bi se u projektu zvao {$a}.';
$string['errorziptoomany'] = 'Broj fajlova u arhivi: {$a->count}, a ovaj zadatak dozvoljava {$a->max}. Ništa nije promijenjeno.';
$string['filename'] = 'Naziv fajla';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Fajlovi projekta';
$string['folders'] = 'Dozvoli foldere';
$string['folders_help'] = 'Ako je označeno, fajlovi projekta mogu biti u folderima, najviše tri nivoa: paketi u Javi, Models/ i Services/ u jeziku C#, moduli u Pythonu i JavaScriptu, zaglavlja u C i C++. Student upisuje folder u naziv fajla, na primjer models/Shape.java, a učitana ZIP arhiva zadržava svoje foldere. Glavni program nikada nije u folderu. Za foldere je potreban CodeLab runner 0.46, a na Jobeu ne rade.';
$string['input'] = 'Ulaz programa';
$string['lang'] = 'Programski jezik';
$string['lang_help'] = 'Jezik projekata u ovom zadatku. Jezik već predanog projekta ne mijenja se kada ga ovdje promijenite.';
$string['mainfile'] = 'Glavni program';
$string['maxfiles'] = 'Najveći broj fajlova';
$string['maxfiles_help'] = 'Najveći broj fajlova projekta, od 1 do 15; stariji CodeLab runner dozvoljava 6. Fajlovi zajedno imaju najviše 384 KB. Prvi fajl je glavni program. Nazivi fajlova imaju slova, cifre i donje crte, s jednom ekstenzijom. Folderi imaju zasebnu postavku, ako ih server podržava.';
$string['noassist'] = 'Bez pomoći pri pisanju';
$string['noassist_help'] = 'Isključuje dovršavanje, savjete i brze ispravke u uređivaču, kao na ispitu.';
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
$string['privacy:metadata:filepurpose'] = 'Fajlovi projekta studenta.';
$string['privacy:metadata:langpurpose'] = 'Programski jezik projekta.';
$string['privacy:metadata:submissionpurpose'] = 'ID predaje koji povezuje projekat s predajom studenta.';
$string['privacy:metadata:tablepurpose'] = 'Čuva opis projekta svake predaje.';
$string['privacy:metadata:testpurpose'] = 'Rezultat posljednje provjere testova projekta.';
$string['privacy:path'] = 'Projekat';
$string['renamefile'] = 'Preimenuj';
$string['rerunnone'] = 'Nema se šta pokrenuti: zadatak nema testova ili student nema sačuvanih fajlova.';
$string['reruntests'] = 'Ponovo pokreni testove';
$string['reruntoomany'] = 'Projekat ima 15 fajlova. S fajlom s testovima projekat ih smije imati najviše 14, pa se testovi ne mogu pokrenuti.';
$string['run'] = 'Pokreni';
$string['setmain'] = 'Postavi kao glavni';
$string['setup'] = 'Priprema baze podataka (SQL)';
$string['setup_help'] = 'Za jezik MySQL: naredbe koje prave tabele i redove za upit studenta, na primjer CREATE TABLE i INSERT. Izvršavaju se prije upita, svaki put u novoj bazi podataka. Dugme Pokreni kod studenata koristi istu pripremu, pa se ona šalje u njihov preglednik: ne stavljajte u nju ništa tajno. Test tada sadrži SQL koji se izvršava nakon upita studenta (na primjer SELECT koji provjerava tabelu) i očekivani izlaz cijelog izvršavanja; ostavite ulaz testa prazan ako želite provjeriti samo izlaz upita. Redovi su u redoslijedu koji daje upit.';
$string['showresults'] = 'Studenti vide rezultat testova';
$string['showresults_help'] = 'Ako je označeno, student koji provjerava testove vidi koliko ih je prošlo. Sami testovi nikada se ne prikazuju. Nastavnik uvijek vidi rezultat za sačuvane fajlove.';
$string['similarity'] = 'Slični projekti';
$string['similarityback'] = 'Nazad na slične projekte';
$string['similaritycolumn'] = 'Sličnost';
$string['similaritycompare'] = 'Uporedi';
$string['similaritycompared'] = 'Upoređeni projekti: {$a}.';
$string['similarityfirst'] = 'Prvi projekat';
$string['similaritylevel'] = 'Najmanja sličnost';
$string['similaritylimited'] = 'Prikazani su najsličniji parovi: {$a->shown} od {$a->found}. Odaberite veću sličnost da vidite manje parova.';
$string['similaritymarked'] = 'Dijelovi koji se podudaraju označeni su i imaju isti broj na obje strane.';
$string['similaritynone'] = 'Nijedna dva projekta nisu slična barem {$a}%.';
$string['similaritynoparts'] = 'Nijedna funkcija ni klasa ne podudara se u cijelosti.';
$string['similaritynote'] = 'Projekti se upoređuju prema strukturi koda: razmaci, komentari, nazivi varijabli i funkcija, redoslijed funkcija i početni fajlovi ne računaju se. Ništa se ne šalje izvan ove stranice. Sličan kod nije dokaz prepisivanja, posebno u kratkim zadacima: prije odluke pogledajte oba projekta i razgovarajte sa studentima.';
$string['similaritypart'] = 'Dio {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Dijelovi koji se podudaraju';
$string['similarityscore'] = 'Sličnost: {$a}%';
$string['similaritysecond'] = 'Drugi projekat';
$string['similarityshort'] = 'Projekti s premalo vlastitog koda za poređenje: {$a}.';
$string['similaritywhere'] = '{$a->file}, linije {$a->from}-{$a->to}';
$string['starter'] = 'Početni fajlovi';
$string['starter_help'] = 'Fajlovi s kojima počinje svaki novi projekat, na primjer program s dijelovima koje student treba dovršiti. Student koji ništa ne promijeni nije ništa predao. Ostavite prazno za prazan glavni program.';
$string['starterchanges'] = 'Promjene u početnim fajlovima';
$string['starterchangesnote'] = 'U poređenju s početnim fajlovima kakvi su sada u postavkama zadatka: - je linija koju je student uklonio, + je linija koju je student dodao.';
$string['starterstatechanged'] = 'promijenjen';
$string['starterstatedeleted'] = 'obrisan';
$string['starterstatenew'] = 'nov';
$string['starterstatesame'] = 'bez promjena';
$string['stepmain'] = 'Korak i prekidne tačke zaustavljaju se samo u glavnom programu; ostali fajlovi izvršavaju se bez zaustavljanja.';
$string['summary'] = 'Fajlovi: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'ponestalo je memorije';
$string['testendoutput'] = 'program je ispisao previše';
$string['testendstop'] = 'program se zaustavio prije kraja testa';
$string['testendtime'] = 'vrijeme je isteklo';
$string['testerrorn'] = 'Test {$a}: program nije završio (greška, vrijeme ili memorija)';
$string['testfailedn'] = 'Test {$a}: pogrešan izlaz';
$string['testfile'] = 'Fajl s testovima';
$string['testfile_help'] = 'Jedinični testovi koji pozivaju funkcije i klase projekta. Server ih pokreće s fajlovima studenta; svaki test vrijedi jednako kao test iznad. Najviše 20 testova, za Python, JavaScript, Javu, C#, C i C++.

* Python: funkcije čiji naziv počinje s test_, na primjer <code>def test_add(): assert_eq(add(2, 3), 5)</code>, nakon <code>from main import add</code>. Radi i običan assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, nakon <code>const {add} = require("./main.js");</code>. Student mora izvesti funkcije pomoću module.exports.
* Java: samo metode i uvozi, bez klase, na primjer <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: samo metode i linije using, bez klase, na primjer <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C i C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, nakon #include zaglavlja studenta ili deklaracije.

Ostale provjere: assert_true, assert_false, assert_ne i assert_near (assertTrue, AssertTrue, ASSERT_TRUE u ostalim jezicima). Prvo ide vrijednost iz programa, zatim očekivana.

S fajlom s testovima projekat ima najviše 14 fajlova (5 sa starijim CodeLab runnerom). Recite studentima tačne nazive fajlova, klasa i funkcija. Fajl s testovima nikada se ne šalje u preglednik studenta, ali se kod studenta izvršava zajedno s testovima, pa ocjena iz testova ne štiti od namjernog varanja: pogledajte i kod.';
$string['testfileproblem'] = 'Testovi nastavnika nisu mogli početi s vašim projektom. Provjerite ima li grešaka i jesu li nazivi fajlova, klasa, funkcija i parametara onakvi kakvi su u zadatku.';
$string['testnotrun'] = 'nije pokrenut jer su prethodni testovi zaustavili program';
$string['testpassedn'] = 'Test {$a}: prošao';
$string['tests'] = 'Testovi';
$string['tests_help'] = 'Testovi koje server pokreće na projektu studenta. Upišite ulaz programa, liniju s tri znaka jednakosti === i očekivani izlaz. Između testova stavite liniju s tri crtice ---, najviše 10 testova. Test može početi linijom args: s argumentima komandne linije odvojenim razmacima (dvostruki navodnici čuvaju razmake unutar jednog argumenta), na primjer args: 3 "hello world"; najviše 16 argumenata. Ulaz i očekivani izlaz ostaju na serveru. Razmaci na krajevima linija i prazne linije na kraju ne računaju se.';
$string['testsbusy'] = 'Server sada ne može pokrenuti testove. Pokušajte ponovo za minutu.';
$string['testsdone'] = 'Testovi su pokrenuti na vašim fajlovima. Sačuvajte i predajte projekat.';
$string['testsnofolders'] = 'Server ne može pokrenuti testove jer ne prima fajlove u folderima.';
$string['testsnone'] = 'Ovaj zadatak nema testova.';
$string['testsof'] = 'Testovi: prošlo {$a->passed} od {$a->total}';
$string['testsshown'] = 'Prošlo je {$a->passed} od {$a->total} testova.';
$string['testunitfailedn'] = 'Test {$a}: nije prošao';
$string['zipconfirm'] = 'Fajlovi iz arhive zamjenjuju sve fajlove u uređivaču. Nastaviti?';
$string['zipdownload'] = 'Preuzmi ZIP';
$string['zipfolders'] = 'Fajlovi se ne stavljaju u foldere, pa su folderi iz arhive izostavljeni: provjerite uvoze i nazive paketa.';
$string['ziploaded'] = 'Učitano iz arhive: {$a}. Sačuvajte promjene da fajlovi ostanu.';
$string['zipmainmoved'] = 'Glavni program bio je u folderu ({$a}), a sada je izvan njega: provjerite šta uvozi.';
$string['zipproject'] = 'Projekat kao ZIP arhiva';
$string['zipreplace'] = 'Zamijeni fajlove';
$string['zipskipped'] = 'Nije učitano (projektni fajlovi IDE-a, nedozvoljeni nazivi, binarni fajlovi ili fajlovi veći od 64 KB): {$a}.';
$string['zipupload'] = 'Učitaj ZIP';
