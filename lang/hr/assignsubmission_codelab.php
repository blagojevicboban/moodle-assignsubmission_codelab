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
 * Strings for component 'assignsubmission_codelab', language 'hr' (Croatian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Dodaj datoteku';
$string['allowrun'] = 'Studenti mogu pokrenuti program';
$string['autograde'] = 'Ocjena iz testova';
$string['autograde_help'] = 'Ako je označeno, ocjena je udio testova koje projekt prođe, pomnožen s najvišom ocjenom. Poslužitelj pokreće testove kada student preda projekt (skica se ne ocjenjuje). Ocjena koju je dao nastavnik nikada se ne mijenja. Potrebni su testovi i ocjena vrste Bodovi.';
$string['changefiles'] = 'Promijeni datoteke projekta';
$string['checktests'] = 'Provjeri testove';
$string['commentadd'] = 'Dodaj komentar';
$string['commentdelete'] = 'Izbriši komentar';
$string['commentdeleteconfirm'] = 'Izbrisati ovaj komentar?';
$string['commentlabel'] = 'Komentar na redak {$a}';
$string['commentline'] = 'Komentiraj ovaj redak';
$string['commentoldline'] = 'Ovog retka više nema u datoteci.';
$string['commentpick'] = 'Kliknite lijevo od brojeva redaka (ili pritisnite Alt+M u kodu) da odaberete redak, pa napišite komentar.';
$string['commentscount'] = 'Komentari nastavnika na kod: {$a}';
$string['commentsnone'] = 'Još nema komentara.';
$string['commentstitle'] = 'Komentari na kod';
$string['commentwhere'] = '{$a->file}, redak {$a->line}';
$string['confirmdelete'] = 'Izbrisati datoteku {$a}? Ostale datoteke ostaju.';
$string['default'] = 'Zadano omogućeno';
$string['default_help'] = 'Ako je postavljeno, ovaj način predaje bit će zadano omogućen u svim novim zadaćama.';
$string['deletefile'] = 'Izbriši datoteku';
$string['editorlabel'] = 'Kod datoteke';
$string['enabled'] = 'CodeLab projekt';
$string['enabled_help'] = 'Ako je omogućeno, studenti pišu i predaju projekt od najviše 15 datoteka u programskom jeziku, u uređivaču koda CodeLab.';
$string['errorbinary'] = 'Mogu se predati samo tekstne datoteke.';
$string['errorcommentempty'] = 'Komentar je prazan.';
$string['errorcommentline'] = 'Komentar treba datoteku projekta i njezin redak.';
$string['errorcommenttoolong'] = 'Komentar ima najviše {$a} znakova.';
$string['errorcommenttoomany'] = 'Predaja ima najviše {$a} komentara.';
$string['errorfolders'] = 'U ovoj zadaći nema mapa: upišite samo naziv datoteke.';
$string['errorinvalid'] = 'Datoteke projekta nije bilo moguće pročitati.';
$string['errormainfolder'] = 'Glavni program ne može biti u mapi.';
$string['errorname'] = 'Naziv datoteke nije dopušten ili se koristi dvaput. Koristite slova, znamenke i podvlake s jednim nastavkom, na primjer main.py.';
$string['errornametaken'] = 'Datoteka s tim nazivom već postoji.';
$string['errornosubmission'] = 'Student nema predaju.';
$string['errorpath'] = 'Naziv nije dopušten. Koristite slova engleske abecede, znamenke i podvlake s jednim nastavkom, a ispred najviše tri mape, na primjer models/Shape.java. Mapa se ne smije zvati prog ni isto kao neka datoteka.';
$string['errorsqlargs'] = 'Testovi SQL zadaće nemaju argumente: uklonite retke args:.';
$string['errortestfilelarge'] = 'Datoteka s testovima je prevelika: najviše 48 KB.';
$string['errortestfilemany'] = 'Datoteka s testovima ima više od 20 testova.';
$string['errortestfilenone'] = 'U datoteci s testovima nije pronađen nijedan test. U pomoći piše kako se test piše u ovom jeziku; u Javi i jeziku C# pišite samo metode, bez klase oko njih.';
$string['errortestfilesame'] = 'Dva testa u datoteci s testovima imaju isti naziv.';
$string['errortests'] = 'Testovi nisu ispravno napisani: svaki test treba ulaz, redak === i očekivani izlaz, s retkom --- između testova; ulaz i izlaz imaju najviše po 4 KB.';
$string['errortoolarge'] = 'Datoteka je veća od 64 KB.';
$string['errortoomany'] = 'Projekt ima više datoteka nego što ova zadaća dopušta.';
$string['errortoomanytests'] = 'Ima više od 10 testova.';
$string['errortotal'] = 'Sve datoteke zajedno veće su od 384 KB.';
$string['errorziplarge'] = 'Arhiva je veća od 20 MB. Izostavite mape koje stvara IDE.';
$string['errorzipnofiles'] = 'Arhiva nema tekstnih datoteka koje mogu biti dio projekta.';
$string['errorzippassword'] = 'Arhiva je zaštićena lozinkom. Napravite arhivu bez lozinke.';
$string['errorzipread'] = 'Arhivu nije bilo moguće pročitati. Odaberite ZIP datoteku.';
$string['errorzipsamename'] = 'Arhiva ima više od jedne datoteke s nazivom {$a}. Datoteke se ne stavljaju u mape, pa se svaki naziv može koristiti samo jednom.';
$string['errorzipsamepath'] = 'Arhiva ima više od jedne datoteke koja bi se u projektu zvala {$a}.';
$string['errorziptoomany'] = 'Broj datoteka u arhivi: {$a->count}, a ova zadaća dopušta {$a->max}. Ništa nije promijenjeno.';
$string['filename'] = 'Naziv datoteke';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Datoteke projekta';
$string['folders'] = 'Dopusti mape';
$string['folders_help'] = 'Ako je označeno, datoteke projekta mogu biti u mapama, najviše tri razine: paketi u Javi, Models/ i Services/ u jeziku C#, moduli u Pythonu i JavaScriptu, zaglavlja u C i C++. Student upisuje mapu u naziv datoteke, na primjer models/Shape.java, a učitana ZIP arhiva zadržava svoje mape. Glavni program nikada nije u mapi. Za mape je potreban CodeLab runner 0.46, a na Jobeu ne rade.';
$string['input'] = 'Ulaz programa';
$string['lang'] = 'Programski jezik';
$string['lang_help'] = 'Jezik projekata u ovoj zadaći. Jezik već predanog projekta ne mijenja se kada ga ovdje promijenite.';
$string['mainfile'] = 'Glavni program';
$string['maxfiles'] = 'Najveći broj datoteka';
$string['maxfiles_help'] = 'Najveći broj datoteka projekta, od 1 do 15; stariji CodeLab runner dopušta 6. Datoteke zajedno imaju najviše 384 KB. Prva datoteka je glavni program. Nazivi datoteka imaju slova, znamenke i podvlake, s jednim nastavkom. Mape imaju zasebnu postavku, ako ih poslužitelj podržava.';
$string['noassist'] = 'Bez pomoći pri pisanju';
$string['noassist_help'] = 'Isključuje dovršavanje, savjete i brze ispravke u uređivaču, kao na ispitu.';
$string['pluginname'] = 'CodeLab projekt';
$string['privacy:comments'] = 'Komentari nastavnika';
$string['privacy:metadata:assignmentid'] = 'ID zadaće';
$string['privacy:metadata:commentfile'] = 'Datoteka projekta na koju se komentar odnosi.';
$string['privacy:metadata:commentline'] = 'Redak datoteke na koji se komentar odnosi.';
$string['privacy:metadata:commentpurpose'] = 'Pohranjuje komentare nastavnika na retke projekta.';
$string['privacy:metadata:commenttext'] = 'Tekst komentara.';
$string['privacy:metadata:commenttime'] = 'Kada je komentar napisan.';
$string['privacy:metadata:commentuser'] = 'Nastavnik koji je napisao komentar.';
$string['privacy:metadata:countpurpose'] = 'Broj datoteka projekta.';
$string['privacy:metadata:filepurpose'] = 'Datoteke projekta studenta.';
$string['privacy:metadata:langpurpose'] = 'Programski jezik projekta.';
$string['privacy:metadata:submissionpurpose'] = 'ID predaje koji povezuje projekt s predajom studenta.';
$string['privacy:metadata:tablepurpose'] = 'Pohranjuje opis projekta svake predaje.';
$string['privacy:metadata:testpurpose'] = 'Rezultat posljednje provjere testova projekta.';
$string['privacy:path'] = 'Projekt';
$string['renamefile'] = 'Preimenuj';
$string['rerunnone'] = 'Nema se što pokrenuti: zadaća nema testova ili student nema spremljenih datoteka.';
$string['reruntests'] = 'Ponovno pokreni testove';
$string['reruntoomany'] = 'Projekt ima 15 datoteka. S datotekom s testovima projekt ih smije imati najviše 14, pa se testovi ne mogu pokrenuti.';
$string['run'] = 'Pokreni';
$string['setmain'] = 'Postavi kao glavni';
$string['setup'] = 'Priprema baze podataka (SQL)';
$string['setup_help'] = 'Za jezik MySQL: naredbe koje stvaraju tablice i retke za upit studenta, na primjer CREATE TABLE i INSERT. Izvršavaju se prije upita, svaki put u novoj bazi podataka. Gumb Pokreni kod studenata koristi istu pripremu, pa se ona šalje u njihov preglednik: ne stavljajte u nju ništa tajno. Test tada sadrži SQL koji se izvršava nakon upita studenta (na primjer SELECT koji provjerava tablicu) i očekivani izlaz cijelog izvršavanja; ostavite ulaz testa prazan ako želite provjeriti samo izlaz upita. Retci su u redoslijedu koji daje upit.';
$string['showresults'] = 'Studenti vide rezultat testova';
$string['showresults_help'] = 'Ako je označeno, student koji provjerava testove vidi koliko ih je prošlo. Sami testovi nikada se ne prikazuju. Nastavnik uvijek vidi rezultat za spremljene datoteke.';
$string['similarity'] = 'Slični projekti';
$string['similarityback'] = 'Natrag na slične projekte';
$string['similaritycolumn'] = 'Sličnost';
$string['similaritycompare'] = 'Usporedi';
$string['similaritycompared'] = 'Uspoređeni projekti: {$a}.';
$string['similarityfirst'] = 'Prvi projekt';
$string['similaritylevel'] = 'Najmanja sličnost';
$string['similaritylimited'] = 'Prikazani su najsličniji parovi: {$a->shown} od {$a->found}. Odaberite veću sličnost da vidite manje parova.';
$string['similaritymarked'] = 'Dijelovi koji se podudaraju označeni su i imaju isti broj na obje strane.';
$string['similaritynone'] = 'Nijedna dva projekta nisu slična barem {$a}%.';
$string['similaritynoparts'] = 'Nijedna funkcija ni klasa ne podudara se u cijelosti.';
$string['similaritynote'] = 'Projekti se uspoređuju prema strukturi koda: razmaci, komentari, nazivi varijabli i funkcija, redoslijed funkcija i početne datoteke ne računaju se. Ništa se ne šalje izvan ove stranice. Sličan kod nije dokaz prepisivanja, osobito u kratkim zadacima: prije odluke pogledajte oba projekta i razgovarajte sa studentima.';
$string['similaritypart'] = 'Dio {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Dijelovi koji se podudaraju';
$string['similarityscore'] = 'Sličnost: {$a}%';
$string['similaritysecond'] = 'Drugi projekt';
$string['similarityshort'] = 'Projekti s premalo vlastitog koda za usporedbu: {$a}.';
$string['similaritywhere'] = '{$a->file}, retci {$a->from}-{$a->to}';
$string['starter'] = 'Početne datoteke';
$string['starter_help'] = 'Datoteke s kojima počinje svaki novi projekt, na primjer program s dijelovima koje student treba dovršiti. Student koji ništa ne promijeni nije ništa predao. Ostavite prazno za prazan glavni program.';
$string['starterchanges'] = 'Promjene u početnim datotekama';
$string['starterchangesnote'] = 'U usporedbi s početnim datotekama kakve su sada u postavkama zadaće: - je redak koji je student uklonio, + je redak koji je student dodao.';
$string['starterstatechanged'] = 'promijenjena';
$string['starterstatedeleted'] = 'izbrisana';
$string['starterstatenew'] = 'nova';
$string['starterstatesame'] = 'bez promjena';
$string['stepmain'] = 'Korak i prekidne točke zaustavljaju se samo u glavnom programu; ostale datoteke izvršavaju se bez zaustavljanja.';
$string['summary'] = 'Datoteke: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'ponestalo je memorije';
$string['testendoutput'] = 'program je ispisao previše';
$string['testendstop'] = 'program se zaustavio prije kraja testa';
$string['testendtime'] = 'vrijeme je isteklo';
$string['testerrorn'] = 'Test {$a}: program nije završio (pogreška, vrijeme ili memorija)';
$string['testfailedn'] = 'Test {$a}: pogrešan izlaz';
$string['testfile'] = 'Datoteka s testovima';
$string['testfile_help'] = 'Jedinični testovi koji pozivaju funkcije i klase projekta. Poslužitelj ih pokreće s datotekama studenta; svaki test vrijedi jednako kao test iznad. Najviše 20 testova, za Python, JavaScript, Javu, C#, C i C++.

* Python: funkcije čiji naziv počinje s test_, na primjer <code>def test_add(): assert_eq(add(2, 3), 5)</code>, nakon <code>from main import add</code>. Radi i običan assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, nakon <code>const {add} = require("./main.js");</code>. Student mora izvesti funkcije pomoću module.exports.
* Java: samo metode i uvozi, bez klase, na primjer <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: samo metode i retci using, bez klase, na primjer <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C i C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, nakon #include zaglavlja studenta ili deklaracije.

Ostale provjere: assert_true, assert_false, assert_ne i assert_near (assertTrue, AssertTrue, ASSERT_TRUE u ostalim jezicima). Prvo ide vrijednost iz programa, zatim očekivana.

S datotekom s testovima projekt ima najviše 14 datoteka (5 sa starijim CodeLab runnerom). Recite studentima točne nazive datoteka, klasa i funkcija. Datoteka s testovima nikada se ne šalje u preglednik studenta, ali se kod studenta izvršava zajedno s testovima, pa ocjena iz testova ne štiti od namjernog varanja: pogledajte i kod.';
$string['testfileproblem'] = 'Testovi nastavnika nisu mogli započeti s vašim projektom. Provjerite nema li pogrešaka i jesu li nazivi datoteka, klasa, funkcija i parametara onakvi kakvi su u zadaći.';
$string['testnotrun'] = 'nije pokrenut jer su prethodni testovi zaustavili program';
$string['testpassedn'] = 'Test {$a}: prošao';
$string['tests'] = 'Testovi';
$string['tests_help'] = 'Testovi koje poslužitelj pokreće na projektu studenta. Upišite ulaz programa, redak s tri znaka jednakosti === i očekivani izlaz. Između testova stavite redak s tri crtice ---, najviše 10 testova. Test može početi retkom args: s argumentima naredbenog retka odvojenima razmacima (dvostruki navodnici čuvaju razmake unutar jednog argumenta), na primjer args: 3 "hello world"; najviše 16 argumenata. Ulaz i očekivani izlaz ostaju na poslužitelju. Razmaci na krajevima redaka i prazni retci na kraju ne računaju se.';
$string['testsbusy'] = 'Poslužitelj sada ne može pokrenuti testove. Pokušajte ponovno za minutu.';
$string['testsdone'] = 'Testovi su pokrenuti na vašim datotekama. Spremite i predajte projekt.';
$string['testsnofolders'] = 'Poslužitelj ne može pokrenuti testove jer ne prima datoteke u mapama.';
$string['testsnone'] = 'Ova zadaća nema testova.';
$string['testsof'] = 'Testovi: prošlo {$a->passed} od {$a->total}';
$string['testsshown'] = 'Prošlo je {$a->passed} od {$a->total} testova.';
$string['testunitfailedn'] = 'Test {$a}: nije prošao';
$string['zipconfirm'] = 'Datoteke iz arhive zamjenjuju sve datoteke u uređivaču. Nastaviti?';
$string['zipdownload'] = 'Preuzmi ZIP';
$string['zipfolders'] = 'Datoteke se ne stavljaju u mape, pa su mape iz arhive izostavljene: provjerite uvoze i nazive paketa.';
$string['ziploaded'] = 'Učitano iz arhive: {$a}. Spremite promjene da datoteke ostanu.';
$string['zipmainmoved'] = 'Glavni program bio je u mapi ({$a}), a sada je izvan nje: provjerite što uvozi.';
$string['zipproject'] = 'Projekt kao ZIP arhiva';
$string['zipreplace'] = 'Zamijeni datoteke';
$string['zipskipped'] = 'Nije učitano (projektne datoteke IDE-a, nedopušteni nazivi, binarne datoteke ili datoteke veće od 64 KB): {$a}.';
$string['zipupload'] = 'Učitaj ZIP';
