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
 * Strings for component 'assignsubmission_codelab', language 'sq' (Albanian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Shto skedar';
$string['allowrun'] = 'Studentët mund ta ekzekutojnë programin';
$string['autograde'] = 'Nota nga testet';
$string['autograde_help'] = 'Nëse zgjidhet, nota është pjesa e testeve që kalon projekti, shumëzuar me notën më të lartë. Serveri i ekzekuton testet kur studenti e dorëzon projektin (një draft nuk vlerësohet). Nota që ka dhënë një mësues nuk ndryshohet kurrë. Duhen teste dhe një notë e llojit Pikë.';
$string['changefiles'] = 'Ndrysho skedarët e projektit';
$string['checktests'] = 'Kontrollo testet';
$string['commentadd'] = 'Shto koment';
$string['commentdelete'] = 'Fshi komentin';
$string['commentdeleteconfirm'] = 'Të fshihet ky koment?';
$string['commentlabel'] = 'Koment për rreshtin {$a}';
$string['commentline'] = 'Komento këtë rresht';
$string['commentoldline'] = 'Ky rresht nuk është më në skedar.';
$string['commentpick'] = 'Klikoni majtas numrave të rreshtave (ose shtypni Alt+M në kod) për të zgjedhur rreshtin, pastaj shkruani komentin.';
$string['commentscount'] = 'Komente të mësuesit për kodin: {$a}';
$string['commentsnone'] = 'Nuk ka ende komente.';
$string['commentstitle'] = 'Komente për kodin';
$string['commentwhere'] = '{$a->file}, rreshti {$a->line}';
$string['confirmdelete'] = 'Të fshihet skedari {$a}? Skedarët e tjerë mbeten.';
$string['default'] = 'Aktivizuar si parazgjedhje';
$string['default_help'] = 'Nëse vendoset, kjo mënyrë dorëzimi do të jetë e aktivizuar si parazgjedhje për të gjitha detyrat e reja.';
$string['deletefile'] = 'Fshi skedarin';
$string['editorlabel'] = 'Kodi i skedarit';
$string['enabled'] = 'Projekt CodeLab';
$string['enabled_help'] = 'Nëse aktivizohet, studentët shkruajnë dhe dorëzojnë një projekt me deri në 15 skedarë në një gjuhë programimi, në redaktorin e kodit CodeLab.';
$string['errorbinary'] = 'Mund të dorëzohen vetëm skedarë teksti.';
$string['errorcommentempty'] = 'Komenti është bosh.';
$string['errorcommentline'] = 'Komentit i duhet një skedar i projektit dhe një rresht i tij.';
$string['errorcommenttoolong'] = 'Një koment ka të shumtën {$a} karaktere.';
$string['errorcommenttoomany'] = 'Një dorëzim ka të shumtën {$a} komente.';
$string['errorfolders'] = 'Kjo detyrë nuk ka dosje: shkruani vetëm emrin e skedarit.';
$string['errorinvalid'] = 'Skedarët e projektit nuk mund të lexoheshin.';
$string['errormainfolder'] = 'Programi kryesor nuk mund të jetë në një dosje.';
$string['errorname'] = 'Një emër skedari nuk lejohet ose përdoret dy herë. Përdorni shkronja, shifra dhe nënvija me një prapashtesë, për shembull main.py.';
$string['errornametaken'] = 'Ekziston tashmë një skedar me këtë emër.';
$string['errornosubmission'] = 'Studenti nuk ka dorëzim.';
$string['errorpath'] = 'Emri nuk lejohet. Përdorni shkronja pa shenja diakritike, shifra dhe nënvija me një prapashtesë, dhe para tyre deri në tri dosje, për shembull models/Shape.java. Një dosje nuk mund të quhet prog dhe as të ketë emrin e një skedari.';
$string['errorsqlargs'] = 'Testet e një detyre SQL nuk kanë argumente: hiqni rreshtat args:.';
$string['errortestfilelarge'] = 'Skedari i testeve është shumë i madh: të shumtën 48 KB.';
$string['errortestfilemany'] = 'Skedari i testeve ka më shumë se 20 teste.';
$string['errortestfilenone'] = 'Nuk u gjet asnjë test në skedarin e testeve. Ndihma shpjegon si shkruhet një test në këtë gjuhë; në Java dhe C# shkruani vetëm metodat, pa një klasë rreth tyre.';
$string['errortestfilesame'] = 'Dy teste të skedarit të testeve kanë të njëjtin emër.';
$string['errortests'] = 'Testet nuk janë shkruar saktë: çdo testi i duhet një hyrje, një rresht === dhe dalja e pritur, me një rresht --- midis testeve; hyrja dhe dalja kanë të shumtën nga 4 KB.';
$string['errortoolarge'] = 'Një skedar është më i madh se 64 KB.';
$string['errortoomany'] = 'Projekti ka më shumë skedarë nga sa lejon kjo detyrë.';
$string['errortoomanytests'] = 'Ka më shumë se 10 teste.';
$string['errortotal'] = 'Të gjithë skedarët së bashku janë më të mëdhenj se 384 KB.';
$string['errorziplarge'] = 'Arkivi është më i madh se 20 MB. Lini jashtë dosjet që krijon IDE-ja.';
$string['errorzipnofiles'] = 'Arkivi nuk ka skedarë teksti që mund të jenë pjesë e projektit.';
$string['errorzippassword'] = 'Arkivi është i mbrojtur me fjalëkalim. Krijoni një pa fjalëkalim.';
$string['errorzipread'] = 'Arkivi nuk mund të lexohej. Zgjidhni një skedar ZIP.';
$string['errorzipsamename'] = 'Arkivi ka më shumë se një skedar me emrin {$a}. Skedarët nuk vendosen në dosje, prandaj çdo emër mund të përdoret vetëm një herë.';
$string['errorzipsamepath'] = 'Arkivi ka më shumë se një skedar që në projekt do të quhej {$a}.';
$string['errorziptoomany'] = 'Skedarë në arkiv: {$a->count}, por kjo detyrë lejon {$a->max}. Asgjë nuk u ndryshua.';
$string['filename'] = 'Emri i skedarit';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Skedarët e projektit';
$string['folders'] = 'Lejo dosjet';
$string['folders_help'] = 'Nëse zgjidhet, skedarët e një projekti mund të jenë në dosje, deri në tri nivele: paketa në Java, Models/ dhe Services/ në C#, module në Python dhe JavaScript, skedarë header në C dhe C++. Studenti e shkruan dosjen në emrin e skedarit, për shembull models/Shape.java, dhe një arkiv ZIP i ngarkuar i ruan dosjet e veta. Programi kryesor nuk është kurrë në një dosje. Dosjet kërkojnë CodeLab runner 0.46 dhe nuk funksionojnë me Jobe.';
$string['input'] = 'Hyrja e programit';
$string['lang'] = 'Gjuha e programimit';
$string['lang_help'] = 'Gjuha e projekteve të kësaj detyre. Gjuha e një projekti të dorëzuar tashmë nuk ndryshon kur e ndryshoni këtu.';
$string['mainfile'] = 'Programi kryesor';
$string['maxfiles'] = 'Numri maksimal i skedarëve';
$string['maxfiles_help'] = 'Numri më i madh i skedarëve të një projekti, nga 1 deri në 15; një CodeLab runner më i vjetër lejon 6. Skedarët së bashku kanë të shumtën 384 KB. Skedari i parë është programi kryesor. Emrat e skedarëve kanë shkronja, shifra dhe nënvija, me një prapashtesë. Dosjet kanë cilësimin e tyre, kur serveri i mbështet.';
$string['noassist'] = 'Pa ndihmë gjatë shkrimit';
$string['noassist_help'] = 'Çaktivizon plotësimin, ndihmësit dhe ndreqjet e shpejta në redaktor, si për një provim.';
$string['pluginname'] = 'Projekt CodeLab';
$string['privacy:comments'] = 'Komentet e mësuesit';
$string['privacy:metadata:assignmentid'] = 'ID e detyrës';
$string['privacy:metadata:commentfile'] = 'Skedari i projektit për të cilin është komenti.';
$string['privacy:metadata:commentline'] = 'Rreshti i skedarit për të cilin është komenti.';
$string['privacy:metadata:commentpurpose'] = 'Ruan komentet e një mësuesi për rreshtat e një projekti.';
$string['privacy:metadata:commenttext'] = 'Teksti i komentit.';
$string['privacy:metadata:commenttime'] = 'Kur u shkrua komenti.';
$string['privacy:metadata:commentuser'] = 'Mësuesi që shkroi komentin.';
$string['privacy:metadata:countpurpose'] = 'Numri i skedarëve të projektit.';
$string['privacy:metadata:filepurpose'] = 'Skedarët e projektit të studentit.';
$string['privacy:metadata:langpurpose'] = 'Gjuha e programimit e projektit.';
$string['privacy:metadata:submissionpurpose'] = 'ID e dorëzimit që e lidh projektin me dorëzimin e studentit.';
$string['privacy:metadata:tablepurpose'] = 'Ruan përshkrimin e projektit të çdo dorëzimi.';
$string['privacy:metadata:testpurpose'] = 'Rezultati i kontrollit të fundit të testeve të projektit.';
$string['privacy:path'] = 'Projekt';
$string['renamefile'] = 'Riemërto';
$string['rerunnone'] = 'Nuk ka çfarë të ekzekutohet: detyra nuk ka teste ose studenti nuk ka skedarë të ruajtur.';
$string['reruntests'] = 'Ekzekuto testet përsëri';
$string['reruntoomany'] = 'Projekti ka 15 skedarë. Me një skedar testesh një projekt mund të ketë të shumtën 14, prandaj testet nuk mund të ekzekutohen.';
$string['run'] = 'Ekzekuto';
$string['setmain'] = 'Bëje kryesor';
$string['setup'] = 'Përgatitja e bazës së të dhënave (SQL)';
$string['setup_help'] = 'Për gjuhën MySQL: urdhrat që krijojnë tabelat dhe rreshtat për pyetësorin e studentit, për shembull CREATE TABLE dhe INSERT. Ato ekzekutohen para pyetësorit, çdo herë në një bazë të re të dhënash. Butoni Ekzekuto i studentëve përdor të njëjtën përgatitje, prandaj ajo dërgohet në shfletuesin e tyre: mos vendosni sekrete në të. Një test përmban atëherë SQL që ekzekutohet pas pyetësorit të studentit (për shembull një SELECT që kontrollon një tabelë) dhe daljen e pritur të gjithë ekzekutimit; lëreni bosh hyrjen e testit për të kontrolluar vetëm daljen e pyetësorit. Rreshtat vijnë në renditjen që jep pyetësori.';
$string['showresults'] = 'Studentët e shohin rezultatin e testeve';
$string['showresults_help'] = 'Nëse zgjidhet, studenti që kontrollon testet sheh sa kanë kaluar. Vetë testet nuk shfaqen kurrë. Mësuesi e sheh gjithmonë rezultatin për skedarët e ruajtur.';
$string['similarity'] = 'Projekte të ngjashme';
$string['similarityback'] = 'Kthehu te projektet e ngjashme';
$string['similaritycolumn'] = 'Ngjashmëria';
$string['similaritycompare'] = 'Krahaso';
$string['similaritycompared'] = 'Projekte të krahasuara: {$a}.';
$string['similarityfirst'] = 'Projekti i parë';
$string['similaritylevel'] = 'Ngjashmëria më e vogël';
$string['similaritylimited'] = 'Shfaqen çiftet më të ngjashme: {$a->shown} nga {$a->found}. Zgjidhni një ngjashmëri më të lartë për të parë më pak çifte.';
$string['similaritymarked'] = 'Pjesët që përputhen janë të shënuara dhe kanë të njëjtin numër në të dyja anët.';
$string['similaritynone'] = 'Nuk ka dy projekte të ngjashme të paktën {$a}%.';
$string['similaritynoparts'] = 'Asnjë funksion ose klasë nuk përputhet e tëra.';
$string['similaritynote'] = 'Projektet krahasohen sipas strukturës së kodit: hapësirat, komentet, emrat e variablave dhe funksioneve, renditja e funksioneve dhe skedarët fillestarë nuk llogariten. Asgjë nuk dërgohet jashtë kësaj faqeje. Kodi i ngjashëm nuk është provë kopjimi, sidomos në detyra të shkurtra: para se të vendosni, shihni të dy projektet dhe flisni me studentët.';
$string['similaritypart'] = 'Pjesa {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Pjesë që përputhen';
$string['similarityscore'] = 'Ngjashmëria: {$a}%';
$string['similaritysecond'] = 'Projekti i dytë';
$string['similarityshort'] = 'Projekte me shumë pak kod të vetin për krahasim: {$a}.';
$string['similaritywhere'] = '{$a->file}, rreshtat {$a->from}-{$a->to}';
$string['starter'] = 'Skedarët fillestarë';
$string['starter_help'] = 'Skedarët me të cilët fillon çdo projekt i ri, për shembull një program me pjesë që studenti duhet t\'i plotësojë. Studenti që nuk ndryshon asgjë nuk ka dorëzuar asgjë. Lëreni bosh për një program kryesor bosh.';
$string['starterchanges'] = 'Ndryshimet në skedarët fillestarë';
$string['starterchangesnote'] = 'Krahasuar me skedarët fillestarë siç janë tani në cilësimet e detyrës: - është një rresht që studenti e hoqi, + është një rresht që studenti e shtoi.';
$string['starterstatechanged'] = 'ndryshuar';
$string['starterstatedeleted'] = 'fshirë';
$string['starterstatenew'] = 'i ri';
$string['starterstatesame'] = 'pa ndryshime';
$string['stepmain'] = 'Hap dhe pikat e ndërprerjes ndalojnë vetëm në programin kryesor; skedarët e tjerë ekzekutohen pa ndalesë.';
$string['summary'] = 'Skedarë: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'kujtesa mbaroi';
$string['testendoutput'] = 'programi shtypi shumë';
$string['testendstop'] = 'programi u ndal para se të mbaronte testi';
$string['testendtime'] = 'koha mbaroi';
$string['testerrorn'] = 'Testi {$a}: programi nuk përfundoi (gabim, kohë ose kujtesë)';
$string['testfailedn'] = 'Testi {$a}: dalje e gabuar';
$string['testfile'] = 'Skedari i testeve';
$string['testfile_help'] = 'Teste njësie që thërrasin funksionet dhe klasat e projektit. Serveri i ekzekuton me skedarët e studentit; çdo test vlen njësoj si një test më lart. Deri në 20 teste, për Python, JavaScript, Java, C#, C dhe C++.

* Python: funksione emri i të cilave fillon me test_, për shembull <code>def test_add(): assert_eq(add(2, 3), 5)</code>, pas <code>from main import add</code>. Funksionon edhe një assert i thjeshtë.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, pas <code>const {add} = require("./main.js");</code>. Studenti duhet t\'i eksportojë funksionet me module.exports.
* Java: vetëm metoda dhe importe, pa klasë, për shembull <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: vetëm metoda dhe rreshta using, pa klasë, për shembull <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C dhe C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, pas një #include të një skedari header të studentit ose një deklarimi.

Kontrolle të tjera: assert_true, assert_false, assert_ne dhe assert_near (assertTrue, AssertTrue, ASSERT_TRUE në gjuhët e tjera). Së pari vjen vlera e programit, pastaj ajo e pritur.

Me një skedar testesh një projekt ka të shumtën 14 skedarë (5 me një CodeLab runner më të vjetër). Tregojuni studentëve emrat e saktë të skedarëve, klasave dhe funksioneve. Skedari i testeve nuk dërgohet kurrë në shfletuesin e një studenti, por kodi i studentit ekzekutohet bashkë me testet, prandaj nota nga testet nuk mbron nga mashtrimi i qëllimshëm: shihni edhe kodin.';
$string['testfileproblem'] = 'Testet e mësuesit nuk mundën të fillonin me projektin tuaj. Kontrolloni që nuk ka gabime dhe që emrat e skedarëve, klasave, funksioneve dhe parametrave janë ata të detyrës.';
$string['testnotrun'] = 'nuk u ekzekutua, sepse testet e mëparshme e ndalën programin';
$string['testpassedn'] = 'Testi {$a}: kaloi';
$string['tests'] = 'Testet';
$string['tests_help'] = 'Testet që serveri ekzekuton mbi projektin e një studenti. Shkruani hyrjen e programit, një rresht me tri shenja barazimi === dhe daljen e pritur. Midis testeve vendosni një rresht me tri viza ---, deri në 10 teste. Një test mund të fillojë me një rresht args: dhe argumentet e rreshtit të komandës të ndara me hapësira (thonjëzat dyshe i ruajnë hapësirat brenda një argumenti), për shembull args: 3 "hello world"; të shumtën 16 argumente. Hyrja dhe dalja e pritur mbeten në server. Hapësirat në fund të rreshtave dhe rreshtat bosh në fund nuk llogariten.';
$string['testsbusy'] = 'Serveri nuk mund t\'i ekzekutojë testet tani. Provoni përsëri pas një minute.';
$string['testsdone'] = 'Testet u ekzekutuan mbi skedarët tuaj. Ruajeni dhe dorëzojeni projektin.';
$string['testsnofolders'] = 'Serveri nuk mund t\'i ekzekutojë testet, sepse nuk pranon skedarë në dosje.';
$string['testsnone'] = 'Kjo detyrë nuk ka teste.';
$string['testsof'] = 'Testet: kaluan {$a->passed} nga {$a->total}';
$string['testsshown'] = 'Kaluan {$a->passed} nga {$a->total} teste.';
$string['testunitfailedn'] = 'Testi {$a}: dështoi';
$string['zipconfirm'] = 'Skedarët e arkivit zëvendësojnë të gjithë skedarët në redaktor. Të vazhdohet?';
$string['zipdownload'] = 'Shkarko ZIP';
$string['zipfolders'] = 'Skedarët nuk vendosen në dosje, prandaj dosjet e arkivit u lanë jashtë: kontrolloni importet dhe emrat e paketave.';
$string['ziploaded'] = 'U ngarkuan nga arkivi: {$a}. Ruani ndryshimet që skedarët të mbeten.';
$string['zipmainmoved'] = 'Programi kryesor ishte në një dosje ({$a}) dhe tani është jashtë saj: kontrolloni importet e tij.';
$string['zipproject'] = 'Projekti si arkiv ZIP';
$string['zipreplace'] = 'Zëvendëso skedarët';
$string['zipskipped'] = 'Nuk u ngarkuan (skedarë projekti të një IDE-je, emra që nuk lejohen, skedarë binarë ose skedarë mbi 64 KB): {$a}.';
$string['zipupload'] = 'Ngarko ZIP';
