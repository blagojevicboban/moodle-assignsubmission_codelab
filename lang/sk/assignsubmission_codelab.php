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
 * Strings for component 'assignsubmission_codelab', language 'sk' (Slovak).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Pridať súbor';
$string['allowrun'] = 'Študenti môžu program spustiť';
$string['autograde'] = 'Známka podľa testov';
$string['autograde_help'] = 'Ak je zaškrtnuté, známka je podiel testov, ktorými projekt prejde, krát najvyššia známka. Server spustí testy, keď študent projekt odovzdá (koncept sa nehodnotí). Známka, ktorú dal učiteľ, sa nikdy nezmení. Vyžaduje testy a známku typu Body.';
$string['changefiles'] = 'Zmeniť súbory projektu';
$string['checktests'] = 'Skontrolovať testy';
$string['commentadd'] = 'Pridať komentár';
$string['commentdelete'] = 'Odstrániť komentár';
$string['commentdeleteconfirm'] = 'Odstrániť tento komentár?';
$string['commentlabel'] = 'Komentár k riadku {$a}';
$string['commentline'] = 'Komentovať tento riadok';
$string['commentoldline'] = 'Tento riadok už v súbore nie je.';
$string['commentpick'] = 'Kliknite vľavo od čísel riadkov (alebo v kóde stlačte Alt+M), vyberte tak riadok a potom napíšte komentár.';
$string['commentscount'] = 'Komentáre učiteľa ku kódu: {$a}';
$string['commentsnone'] = 'Zatiaľ tu nie sú žiadne komentáre.';
$string['commentstitle'] = 'Komentáre ku kódu';
$string['commentwhere'] = '{$a->file}, riadok {$a->line}';
$string['confirmdelete'] = 'Odstrániť súbor {$a}? Ostatné súbory zostanú.';
$string['default'] = 'Predvolene zapnuté';
$string['default_help'] = 'Ak je nastavené, tento spôsob odovzdania bude predvolene zapnutý vo všetkých nových zadaniach.';
$string['deletefile'] = 'Odstrániť súbor';
$string['editorlabel'] = 'Kód súboru';
$string['enabled'] = 'Projekt CodeLab';
$string['enabled_help'] = 'Ak je zapnuté, študenti píšu a odovzdávajú projekt s najviac 15 súbormi v programovacom jazyku, v editore kódu CodeLab.';
$string['errorbinary'] = 'Odovzdať možno len textové súbory.';
$string['errorcommentempty'] = 'Komentár je prázdny.';
$string['errorcommentline'] = 'Komentár potrebuje súbor projektu a jeho riadok.';
$string['errorcommenttoolong'] = 'Komentár má najviac {$a} znakov.';
$string['errorcommenttoomany'] = 'Odovzdané zadanie má najviac {$a} komentárov.';
$string['errorfolders'] = 'Toto zadanie nemá priečinky: napíšte len názov súboru.';
$string['errorinvalid'] = 'Súbory projektu sa nepodarilo prečítať.';
$string['errormainfolder'] = 'Hlavný program nemôže byť v priečinku.';
$string['errorname'] = 'Názov súboru nie je povolený alebo je použitý dvakrát. Použite písmená, číslice a podčiarkovníky s jednou príponou, napríklad main.py.';
$string['errornametaken'] = 'Súbor s týmto názvom už existuje.';
$string['errornosubmission'] = 'Študent nič neodovzdal.';
$string['errorpath'] = 'Názov nie je povolený. Použite písmená bez diakritiky, číslice a podčiarkovníky s jednou príponou a pred nimi najviac tri priečinky, napríklad models/Shape.java. Priečinok sa nesmie volať prog ani rovnako ako súbor.';
$string['errorsqlargs'] = 'Testy zadania v SQL nemajú argumenty: odstráňte riadky args:.';
$string['errortestfilelarge'] = 'Súbor s testami je príliš veľký: najviac 48 KB.';
$string['errortestfilemany'] = 'Súbor s testami má viac ako 20 testov.';
$string['errortestfilenone'] = 'V súbore s testami sa nenašiel žiadny test. Pomocník vysvetľuje, ako sa test v tomto jazyku píše; v Jave a C# píšte len metódy, bez triedy okolo nich.';
$string['errortestfilesame'] = 'Dva testy v súbore s testami majú rovnaký názov.';
$string['errortests'] = 'Testy nie sú napísané správne: každý test potrebuje vstup, riadok === a očakávaný výstup, medzi testami je riadok ---; vstup aj výstup majú najviac 4 KB.';
$string['errortoolarge'] = 'Súbor je väčší ako 64 KB.';
$string['errortoomany'] = 'Projekt má viac súborov, než toto zadanie dovoľuje.';
$string['errortoomanytests'] = 'Testov je viac ako 10.';
$string['errortotal'] = 'Všetky súbory spolu sú väčšie ako 384 KB.';
$string['errorziplarge'] = 'Archív je väčší ako 20 MB. Vynechajte priečinky, ktoré vytvára IDE.';
$string['errorzipnofiles'] = 'Archív nemá žiadne textové súbory, ktoré môžu byť súčasťou projektu.';
$string['errorzippassword'] = 'Archív je chránený heslom. Vytvorte archív bez hesla.';
$string['errorzipread'] = 'Archív sa nepodarilo prečítať. Vyberte súbor ZIP.';
$string['errorzipsamename'] = 'Archív má viac ako jeden súbor s názvom {$a}. Súbory sa neukladajú do priečinkov, takže každý názov možno použiť len raz.';
$string['errorzipsamepath'] = 'Archív má viac ako jeden súbor, ktorý by sa v projekte volal {$a}.';
$string['errorziptoomany'] = 'Počet súborov v archíve: {$a->count}, ale toto zadanie dovoľuje {$a->max}. Nič sa nezmenilo.';
$string['filename'] = 'Názov súboru';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Súbory projektu';
$string['folders'] = 'Povoliť priečinky';
$string['folders_help'] = 'Ak je zaškrtnuté, súbory projektu môžu byť v priečinkoch, najviac v troch úrovniach: balíky v Jave, Models/ a Services/ v C#, moduly v Pythone a JavaScripte, hlavičkové súbory v C a C++. Študent napíše priečinok do názvu súboru, napríklad models/Shape.java, a nahraný archív ZIP si svoje priečinky ponechá. Hlavný program nikdy nie je v priečinku. Priečinky vyžadujú CodeLab runner 0.46 a s Jobe nefungujú.';
$string['input'] = 'Vstup programu';
$string['lang'] = 'Programovací jazyk';
$string['lang_help'] = 'Jazyk projektov tohto zadania. Jazyk už odovzdaného projektu sa nezmení, keď ho tu zmeníte.';
$string['mainfile'] = 'Hlavný program';
$string['maxfiles'] = 'Najvyšší počet súborov';
$string['maxfiles_help'] = 'Najvyšší počet súborov projektu, od 1 do 15; starší CodeLab runner dovoľuje 6. Súbory majú spolu najviac 384 KB. Prvý súbor je hlavný program. Názvy súborov majú písmená, číslice a podčiarkovníky s jednou príponou. Priečinky majú vlastné nastavenie, ak ich server podporuje.';
$string['noassist'] = 'Bez pomoci pri písaní';
$string['noassist_help'] = 'Vypne dopĺňanie, rady a rýchle opravy v editore, ako na skúške.';
$string['pluginname'] = 'Projekt CodeLab';
$string['privacy:comments'] = 'Komentáre učiteľa';
$string['privacy:metadata:assignmentid'] = 'ID zadania';
$string['privacy:metadata:commentfile'] = 'Súbor projektu, ku ktorému komentár patrí.';
$string['privacy:metadata:commentline'] = 'Riadok súboru, ku ktorému komentár patrí.';
$string['privacy:metadata:commentpurpose'] = 'Ukladá komentáre učiteľa k riadkom projektu.';
$string['privacy:metadata:commenttext'] = 'Text komentára.';
$string['privacy:metadata:commenttime'] = 'Kedy bol komentár napísaný.';
$string['privacy:metadata:commentuser'] = 'Učiteľ, ktorý komentár napísal.';
$string['privacy:metadata:countpurpose'] = 'Počet súborov projektu.';
$string['privacy:metadata:filepurpose'] = 'Súbory projektu študenta.';
$string['privacy:metadata:langpurpose'] = 'Programovací jazyk projektu.';
$string['privacy:metadata:submissionpurpose'] = 'ID odovzdaného zadania, ktoré spája projekt s tým, čo študent odovzdal.';
$string['privacy:metadata:tablepurpose'] = 'Ukladá opis projektu z každého odovzdaného zadania.';
$string['privacy:metadata:testpurpose'] = 'Výsledok poslednej kontroly testov projektu.';
$string['privacy:path'] = 'Projekt';
$string['renamefile'] = 'Premenovať';
$string['rerunnone'] = 'Nie je čo spustiť: zadanie nemá testy alebo študent nemá uložené súbory.';
$string['reruntests'] = 'Spustiť testy znova';
$string['reruntoomany'] = 'Projekt má 15 súborov. So súborom s testami ich projekt môže mať najviac 14, takže testy nemožno spustiť.';
$string['run'] = 'Spustiť';
$string['setmain'] = 'Nastaviť ako hlavný';
$string['setup'] = 'Príprava databázy (SQL)';
$string['setup_help'] = 'Pre jazyk MySQL: príkazy, ktoré vytvoria tabuľky a riadky pre dopyt študenta, napríklad CREATE TABLE a INSERT. Spustia sa pred dopytom, zakaždým v novej databáze. Tlačidlo Spustiť u študentov používa rovnakú prípravu, takže sa posiela do ich prehliadača: nedávajte do nej nič tajné. Test potom obsahuje SQL, ktoré sa spustí po dopyte študenta (napríklad SELECT, ktorý skontroluje tabuľku), a očakávaný výstup celého spustenia; nechajte vstup testu prázdny, ak chcete kontrolovať len výstup dopytu. Riadky sú v poradí, ktoré dá dopyt.';
$string['showresults'] = 'Študenti vidia výsledok testov';
$string['showresults_help'] = 'Ak je zaškrtnuté, študent, ktorý kontroluje testy, vidí, koľko ich prešlo. Samotné testy sa nikdy nezobrazia. Učiteľ vždy vidí výsledok pre uložené súbory.';
$string['similarity'] = 'Podobné projekty';
$string['similarityback'] = 'Späť na podobné projekty';
$string['similaritycolumn'] = 'Podobnosť';
$string['similaritycompare'] = 'Porovnať';
$string['similaritycompared'] = 'Porovnané projekty: {$a}.';
$string['similarityfirst'] = 'Prvý projekt';
$string['similaritylevel'] = 'Najmenšia podobnosť';
$string['similaritylimited'] = 'Zobrazené sú najpodobnejšie dvojice: {$a->shown} z {$a->found}. Zvoľte vyššiu podobnosť, ak chcete vidieť menej dvojíc.';
$string['similaritymarked'] = 'Zhodné časti sú označené a majú na oboch stranách rovnaké číslo.';
$string['similaritynone'] = 'Žiadne dva projekty si nie sú podobné aspoň na {$a}%.';
$string['similaritynoparts'] = 'Žiadna funkcia ani trieda sa nezhoduje celá.';
$string['similaritynote'] = 'Projekty sa porovnávajú podľa štruktúry kódu: medzery, komentáre, názvy premenných a funkcií, poradie funkcií a východiskové súbory sa nepočítajú. Nič sa neposiela mimo tejto stránky. Podobný kód nie je dôkazom odpisovania, najmä pri krátkych úlohách: skôr než sa rozhodnete, pozrite si oba projekty a porozprávajte sa so študentmi.';
$string['similaritypart'] = 'Časť {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Zhodné časti';
$string['similarityscore'] = 'Podobnosť: {$a}%';
$string['similaritysecond'] = 'Druhý projekt';
$string['similarityshort'] = 'Projekty s príliš malým množstvom vlastného kódu na porovnanie: {$a}.';
$string['similaritywhere'] = '{$a->file}, riadky {$a->from}-{$a->to}';
$string['starter'] = 'Východiskové súbory';
$string['starter_help'] = 'Súbory, s ktorými sa začína každý nový projekt, napríklad program s časťami, ktoré má študent doplniť. Študent, ktorý nič nezmení, nič neodovzdal. Nechajte prázdne, ak má byť hlavný program prázdny.';
$string['starterchanges'] = 'Zmeny vo východiskových súboroch';
$string['starterchangesnote'] = 'V porovnaní s východiskovými súbormi, ako sú teraz v nastaveniach zadania: - je riadok, ktorý študent odstránil, + je riadok, ktorý študent pridal.';
$string['starterstatechanged'] = 'zmenený';
$string['starterstatedeleted'] = 'odstránený';
$string['starterstatenew'] = 'nový';
$string['starterstatesame'] = 'bez zmeny';
$string['stepmain'] = 'Krok a body prerušenia sa zastavia len v hlavnom programe; ostatné súbory bežia bez zastavenia.';
$string['summary'] = 'Súbory: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'došla pamäť';
$string['testendoutput'] = 'program vypísal príliš veľa';
$string['testendstop'] = 'program sa skončil skôr ako test';
$string['testendtime'] = 'vypršal čas';
$string['testerrorn'] = 'Test {$a}: program sa neskončil (chyba, čas alebo pamäť)';
$string['testfailedn'] = 'Test {$a}: nesprávny výstup';
$string['testfile'] = 'Súbor s testami';
$string['testfile_help'] = 'Jednotkové testy, ktoré volajú funkcie a triedy projektu. Server ich spustí so súbormi študenta; každý test sa počíta rovnako ako test vyššie. Najviac 20 testov, pre Python, JavaScript, Javu, C#, C a C++.

* Python: funkcie, ktorých názov sa začína na test_, napríklad <code>def test_add(): assert_eq(add(2, 3), 5)</code>, po <code>from main import add</code>. Funguje aj obyčajný assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, po <code>const {add} = require("./main.js");</code>. Študent musí funkcie exportovať pomocou module.exports.
* Java: len metódy a importy, bez triedy, napríklad <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: len metódy a riadky using, bez triedy, napríklad <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C a C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, po #include hlavičkového súboru študenta alebo po deklarácii.

Ďalšie kontroly: assert_true, assert_false, assert_ne a assert_near (assertTrue, AssertTrue, ASSERT_TRUE v ostatných jazykoch). Najprv je hodnota z programu, potom očakávaná.

So súborom s testami má projekt najviac 14 súborov (5 so starším CodeLab runner). Oznámte študentom presné názvy súborov, tried a funkcií. Súbor s testami sa nikdy neposiela do prehliadača študenta, ale kód študenta beží spolu s testami, takže známka podľa testov nechráni pred úmyselným podvodom: pozrite si aj kód.';
$string['testfileproblem'] = 'Testy učiteľa sa s vaším projektom nepodarilo spustiť. Skontrolujte, či je bez chýb a či názvy súborov, tried, funkcií a parametrov zodpovedajú zadaniu.';
$string['testnotrun'] = 'nespustený, lebo predchádzajúce testy program zastavili';
$string['testpassedn'] = 'Test {$a}: prešiel';
$string['tests'] = 'Testy';
$string['tests_help'] = 'Testy, ktoré server spustí na projekte študenta. Napíšte vstup programu, riadok s tromi znamienkami rovnosti === a očakávaný výstup. Medzi testy dajte riadok s tromi spojovníkmi ---, najviac 10 testov. Test sa môže začínať riadkom args: s argumentmi príkazového riadka oddelenými medzerami (dvojité úvodzovky zachovajú medzery v jednom argumente), napríklad args: 3 "hello world"; najviac 16 argumentov. Vstup a očakávaný výstup zostávajú na serveri. Medzery na konci riadkov a prázdne riadky na konci sa nepočítajú.';
$string['testsbusy'] = 'Server teraz nemôže testy spustiť. Skúste to znova o minútu.';
$string['testsdone'] = 'Testy prebehli na vašich súboroch. Uložte a odovzdajte projekt.';
$string['testsnofolders'] = 'Server nemôže testy spustiť, lebo neprijíma súbory v priečinkoch.';
$string['testsnone'] = 'Toto zadanie nemá testy.';
$string['testsof'] = 'Testy: prešlo {$a->passed} z {$a->total}';
$string['testsshown'] = 'Prešlo {$a->passed} z {$a->total} testov.';
$string['testunitfailedn'] = 'Test {$a}: neprešiel';
$string['zipconfirm'] = 'Súbory z archívu nahradia všetky súbory v editore. Pokračovať?';
$string['zipdownload'] = 'Stiahnuť ZIP';
$string['zipfolders'] = 'Súbory sa neukladajú do priečinkov, takže priečinky archívu boli vynechané: skontrolujte importy a názvy balíkov.';
$string['ziploaded'] = 'Načítané z archívu: {$a}. Uložte zmeny, aby súbory zostali.';
$string['zipmainmoved'] = 'Hlavný program bol v priečinku ({$a}) a teraz je mimo neho: skontrolujte jeho importy.';
$string['zipproject'] = 'Projekt ako archív ZIP';
$string['zipreplace'] = 'Nahradiť súbory';
$string['zipskipped'] = 'Nenačítané (súbory projektu IDE, nepovolené názvy, binárne súbory alebo súbory nad 64 KB): {$a}.';
$string['zipupload'] = 'Nahrať ZIP';
