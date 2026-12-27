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
 * Strings for component 'assignsubmission_codelab', language 'cs' (Czech).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Přidat soubor';
$string['allowrun'] = 'Studenti mohou program spustit';
$string['autograde'] = 'Známka podle testů';
$string['autograde_help'] = 'Pokud je zaškrtnuto, známka je podíl testů, kterými projekt projde, krát nejvyšší známka. Server spustí testy, když student projekt odevzdá (koncept se nehodnotí). Známka, kterou dal učitel, se nikdy nezmění. Vyžaduje testy a známku typu Body.';
$string['changefiles'] = 'Změnit soubory projektu';
$string['checktests'] = 'Zkontrolovat testy';
$string['commentadd'] = 'Přidat komentář';
$string['commentdelete'] = 'Smazat komentář';
$string['commentdeleteconfirm'] = 'Smazat tento komentář?';
$string['commentlabel'] = 'Komentář k řádku {$a}';
$string['commentline'] = 'Komentovat tento řádek';
$string['commentoldline'] = 'Tento řádek už v souboru není.';
$string['commentpick'] = 'Klikněte vlevo od čísel řádků (nebo v kódu stiskněte Alt+M), vyberte tak řádek a pak napište komentář.';
$string['commentscount'] = 'Komentáře učitele ke kódu: {$a}';
$string['commentsnone'] = 'Zatím tu nejsou žádné komentáře.';
$string['commentstitle'] = 'Komentáře ke kódu';
$string['commentwhere'] = '{$a->file}, řádek {$a->line}';
$string['confirmdelete'] = 'Smazat soubor {$a}? Ostatní soubory zůstanou.';
$string['default'] = 'Ve výchozím stavu zapnuto';
$string['default_help'] = 'Pokud je nastaveno, bude tento způsob odevzdání ve výchozím stavu zapnutý u všech nových úkolů.';
$string['deletefile'] = 'Smazat soubor';
$string['editorlabel'] = 'Kód souboru';
$string['enabled'] = 'Projekt CodeLab';
$string['enabled_help'] = 'Pokud je zapnuto, studenti píší a odevzdávají projekt s nejvýše 15 soubory v programovacím jazyce, v editoru kódu CodeLab.';
$string['errorbinary'] = 'Odevzdat lze jen textové soubory.';
$string['errorcommentempty'] = 'Komentář je prázdný.';
$string['errorcommentline'] = 'Komentář potřebuje soubor projektu a jeho řádek.';
$string['errorcommenttoolong'] = 'Komentář má nejvýše {$a} znaků.';
$string['errorcommenttoomany'] = 'Odevzdaný úkol má nejvýše {$a} komentářů.';
$string['errorfolders'] = 'Tento úkol nemá složky: napište jen název souboru.';
$string['errorinvalid'] = 'Soubory projektu se nepodařilo přečíst.';
$string['errormainfolder'] = 'Hlavní program nemůže být ve složce.';
$string['errorname'] = 'Název souboru není povolený nebo je použitý dvakrát. Použijte písmena, číslice a podtržítka s jednou příponou, například main.py.';
$string['errornametaken'] = 'Soubor s tímto názvem už existuje.';
$string['errornosubmission'] = 'Student nic neodevzdal.';
$string['errorpath'] = 'Název není povolený. Použijte písmena bez diakritiky, číslice a podtržítka s jednou příponou a před nimi nejvýše tři složky, například models/Shape.java. Složka se nesmí jmenovat prog ani stejně jako soubor.';
$string['errorsqlargs'] = 'Testy úkolu v SQL nemají argumenty: odstraňte řádky args:.';
$string['errortestfilelarge'] = 'Soubor s testy je příliš velký: nejvýše 48 KB.';
$string['errortestfilemany'] = 'Soubor s testy má více než 20 testů.';
$string['errortestfilenone'] = 'V souboru s testy se nenašel žádný test. Nápověda vysvětluje, jak se test v tomto jazyce píše; v Javě a C# pište jen metody, bez třídy kolem nich.';
$string['errortestfilesame'] = 'Dva testy v souboru s testy mají stejný název.';
$string['errortests'] = 'Testy nejsou napsány správně: každý test potřebuje vstup, řádek === a očekávaný výstup, mezi testy je řádek ---; vstup i výstup mají nejvýše 4 KB.';
$string['errortoolarge'] = 'Soubor je větší než 64 KB.';
$string['errortoomany'] = 'Projekt má více souborů, než tento úkol dovoluje.';
$string['errortoomanytests'] = 'Testů je více než 10.';
$string['errortotal'] = 'Všechny soubory dohromady jsou větší než 384 KB.';
$string['errorziplarge'] = 'Archiv je větší než 20 MB. Vynechte složky, které vytváří IDE.';
$string['errorzipnofiles'] = 'Archiv nemá žádné textové soubory, které mohou být součástí projektu.';
$string['errorzippassword'] = 'Archiv je chráněný heslem. Vytvořte archiv bez hesla.';
$string['errorzipread'] = 'Archiv se nepodařilo přečíst. Vyberte soubor ZIP.';
$string['errorzipsamename'] = 'Archiv má více než jeden soubor s názvem {$a}. Soubory se neukládají do složek, takže každý název lze použít jen jednou.';
$string['errorzipsamepath'] = 'Archiv má více než jeden soubor, který by se v projektu jmenoval {$a}.';
$string['errorziptoomany'] = 'Počet souborů v archivu: {$a->count}, ale tento úkol dovoluje {$a->max}. Nic se nezměnilo.';
$string['filename'] = 'Název souboru';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Soubory projektu';
$string['folders'] = 'Povolit složky';
$string['folders_help'] = 'Pokud je zaškrtnuto, soubory projektu mohou být ve složkách, nejvýše ve třech úrovních: balíčky v Javě, Models/ a Services/ v C#, moduly v Pythonu a JavaScriptu, hlavičkové soubory v C a C++. Student napíše složku do názvu souboru, například models/Shape.java, a nahraný archiv ZIP si své složky ponechá. Hlavní program nikdy není ve složce. Složky vyžadují CodeLab runner 0.46 a s Jobe nefungují.';
$string['input'] = 'Vstup programu';
$string['lang'] = 'Programovací jazyk';
$string['lang_help'] = 'Jazyk projektů tohoto úkolu. Jazyk už odevzdaného projektu se nezmění, když ho zde změníte.';
$string['mainfile'] = 'Hlavní program';
$string['maxfiles'] = 'Nejvyšší počet souborů';
$string['maxfiles_help'] = 'Nejvyšší počet souborů projektu, od 1 do 15; starší CodeLab runner dovoluje 6. Soubory mají dohromady nejvýše 384 KB. První soubor je hlavní program. Názvy souborů mají písmena, číslice a podtržítka s jednou příponou. Složky mají vlastní nastavení, pokud je server podporuje.';
$string['noassist'] = 'Bez nápovědy při psaní';
$string['noassist_help'] = 'Vypne doplňování, rady a rychlé opravy v editoru, jako u zkoušky.';
$string['pluginname'] = 'Projekt CodeLab';
$string['privacy:comments'] = 'Komentáře učitele';
$string['privacy:metadata:assignmentid'] = 'ID úkolu';
$string['privacy:metadata:commentfile'] = 'Soubor projektu, ke kterému komentář patří.';
$string['privacy:metadata:commentline'] = 'Řádek souboru, ke kterému komentář patří.';
$string['privacy:metadata:commentpurpose'] = 'Ukládá komentáře učitele k řádkům projektu.';
$string['privacy:metadata:commenttext'] = 'Text komentáře.';
$string['privacy:metadata:commenttime'] = 'Kdy byl komentář napsán.';
$string['privacy:metadata:commentuser'] = 'Učitel, který komentář napsal.';
$string['privacy:metadata:countpurpose'] = 'Počet souborů projektu.';
$string['privacy:metadata:filepurpose'] = 'Soubory projektu studenta.';
$string['privacy:metadata:langpurpose'] = 'Programovací jazyk projektu.';
$string['privacy:metadata:submissionpurpose'] = 'ID odevzdaného úkolu, které spojuje projekt s tím, co student odevzdal.';
$string['privacy:metadata:tablepurpose'] = 'Ukládá popis projektu z každého odevzdaného úkolu.';
$string['privacy:metadata:testpurpose'] = 'Výsledek poslední kontroly testů projektu.';
$string['privacy:path'] = 'Projekt';
$string['renamefile'] = 'Přejmenovat';
$string['rerunnone'] = 'Není co spustit: úkol nemá testy nebo student nemá uložené soubory.';
$string['reruntests'] = 'Spustit testy znovu';
$string['reruntoomany'] = 'Projekt má 15 souborů. Se souborem s testy jich projekt může mít nejvýše 14, takže testy nelze spustit.';
$string['run'] = 'Spustit';
$string['setmain'] = 'Nastavit jako hlavní';
$string['setup'] = 'Příprava databáze (SQL)';
$string['setup_help'] = 'Pro jazyk MySQL: příkazy, které vytvoří tabulky a řádky pro dotaz studenta, například CREATE TABLE a INSERT. Spustí se před dotazem, pokaždé v nové databázi. Tlačítko Spustit u studentů používá stejnou přípravu, takže se posílá do jejich prohlížeče: nedávejte do ní nic tajného. Test pak obsahuje SQL, které se spustí po dotazu studenta (například SELECT, který zkontroluje tabulku), a očekávaný výstup celého spuštění; nechte vstup testu prázdný, chcete-li kontrolovat jen výstup dotazu. Řádky jsou v pořadí, které dá dotaz.';
$string['showresults'] = 'Studenti vidí výsledek testů';
$string['showresults_help'] = 'Pokud je zaškrtnuto, student, který kontroluje testy, vidí, kolik jich prošlo. Samotné testy se nikdy nezobrazí. Učitel vždy vidí výsledek pro uložené soubory.';
$string['similarity'] = 'Podobné projekty';
$string['similarityback'] = 'Zpět na podobné projekty';
$string['similaritycolumn'] = 'Podobnost';
$string['similaritycompare'] = 'Porovnat';
$string['similaritycompared'] = 'Porovnané projekty: {$a}.';
$string['similarityfirst'] = 'První projekt';
$string['similaritylevel'] = 'Nejmenší podobnost';
$string['similaritylimited'] = 'Zobrazeny jsou nejpodobnější dvojice: {$a->shown} z {$a->found}. Zvolte vyšší podobnost, chcete-li vidět méně dvojic.';
$string['similaritymarked'] = 'Shodné části jsou označené a mají na obou stranách stejné číslo.';
$string['similaritynone'] = 'Žádné dva projekty si nejsou podobné alespoň na {$a}%.';
$string['similaritynoparts'] = 'Žádná funkce ani třída se neshoduje celá.';
$string['similaritynote'] = 'Projekty se porovnávají podle struktury kódu: mezery, komentáře, názvy proměnných a funkcí, pořadí funkcí a výchozí soubory se nepočítají. Nic se neposílá mimo tento web. Podobný kód není důkazem opisování, zvláště u krátkých úkolů: než se rozhodnete, prohlédněte si oba projekty a promluvte si se studenty.';
$string['similaritypart'] = 'Část {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Shodné části';
$string['similarityscore'] = 'Podobnost: {$a}%';
$string['similaritysecond'] = 'Druhý projekt';
$string['similarityshort'] = 'Projekty s příliš malým množstvím vlastního kódu pro porovnání: {$a}.';
$string['similaritywhere'] = '{$a->file}, řádky {$a->from}-{$a->to}';
$string['starter'] = 'Výchozí soubory';
$string['starter_help'] = 'Soubory, se kterými začíná každý nový projekt, například program s částmi, které má student doplnit. Student, který nic nezmění, nic neodevzdal. Nechte prázdné, má-li být hlavní program prázdný.';
$string['starterchanges'] = 'Změny ve výchozích souborech';
$string['starterchangesnote'] = 'V porovnání s výchozími soubory, jak jsou teď v nastavení úkolu: - je řádek, který student odstranil, + je řádek, který student přidal.';
$string['starterstatechanged'] = 'změněný';
$string['starterstatedeleted'] = 'smazaný';
$string['starterstatenew'] = 'nový';
$string['starterstatesame'] = 'beze změny';
$string['stepmain'] = 'Krok a body přerušení se zastaví jen v hlavním programu; ostatní soubory běží bez zastavení.';
$string['summary'] = 'Soubory: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'došla paměť';
$string['testendoutput'] = 'program vypsal příliš mnoho';
$string['testendstop'] = 'program skončil dřív než test';
$string['testendtime'] = 'vypršel čas';
$string['testerrorn'] = 'Test {$a}: program neskončil (chyba, čas nebo paměť)';
$string['testfailedn'] = 'Test {$a}: chybný výstup';
$string['testfile'] = 'Soubor s testy';
$string['testfile_help'] = 'Jednotkové testy, které volají funkce a třídy projektu. Server je spustí se soubory studenta; každý test se počítá stejně jako test výše. Nejvýše 20 testů, pro Python, JavaScript, Javu, C#, C a C++.

* Python: funkce, jejichž název začíná test_, například <code>def test_add(): assert_eq(add(2, 3), 5)</code>, po <code>from main import add</code>. Funguje i obyčejný assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, po <code>const {add} = require("./main.js");</code>. Student musí funkce exportovat pomocí module.exports.
* Java: jen metody a importy, bez třídy, například <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: jen metody a řádky using, bez třídy, například <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C a C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, po #include hlavičkového souboru studenta nebo po deklaraci.

Další kontroly: assert_true, assert_false, assert_ne a assert_near (assertTrue, AssertTrue, ASSERT_TRUE v ostatních jazycích). Nejdřív je hodnota z programu, potom očekávaná.

Se souborem s testy má projekt nejvýše 14 souborů (5 se starším CodeLab runner). Sdělte studentům přesné názvy souborů, tříd a funkcí. Soubor s testy se nikdy neposílá do prohlížeče studenta, ale kód studenta běží společně s testy, takže známka podle testů nechrání před úmyslným podvodem: prohlédněte si i kód.';
$string['testfileproblem'] = 'Testy učitele se s vaším projektem nepodařilo spustit. Zkontrolujte, že je bez chyb a že názvy souborů, tříd, funkcí a parametrů odpovídají zadání.';
$string['testnotrun'] = 'nespuštěn, protože předchozí testy program zastavily';
$string['testpassedn'] = 'Test {$a}: prošel';
$string['tests'] = 'Testy';
$string['tests_help'] = 'Testy, které server spustí na projektu studenta. Napište vstup programu, řádek se třemi rovnítky === a očekávaný výstup. Mezi testy dejte řádek se třemi spojovníky ---, nejvýše 10 testů. Test může začínat řádkem args: s argumenty příkazového řádku oddělenými mezerami (dvojité uvozovky zachovají mezery uvnitř jednoho argumentu), například args: 3 "hello world"; nejvýše 16 argumentů. Vstup a očekávaný výstup zůstávají na serveru. Mezery na konci řádků a prázdné řádky na konci se nepočítají.';
$string['testsbusy'] = 'Server teď nemůže testy spustit. Zkuste to znovu za minutu.';
$string['testsdone'] = 'Testy proběhly na vašich souborech. Uložte a odevzdejte projekt.';
$string['testsnofolders'] = 'Server nemůže testy spustit, protože nepřijímá soubory ve složkách.';
$string['testsnone'] = 'Tento úkol nemá testy.';
$string['testsof'] = 'Testy: prošlo {$a->passed} z {$a->total}';
$string['testsshown'] = 'Prošlo {$a->passed} z {$a->total} testů.';
$string['testunitfailedn'] = 'Test {$a}: neprošel';
$string['zipconfirm'] = 'Soubory z archivu nahradí všechny soubory v editoru. Pokračovat?';
$string['zipdownload'] = 'Stáhnout ZIP';
$string['zipfolders'] = 'Soubory se neukládají do složek, takže složky archivu byly vynechány: zkontrolujte importy a názvy balíčků.';
$string['ziploaded'] = 'Načteno z archivu: {$a}. Uložte změny, aby soubory zůstaly.';
$string['zipmainmoved'] = 'Hlavní program byl ve složce ({$a}) a teď je mimo ni: zkontrolujte jeho importy.';
$string['zipproject'] = 'Projekt jako archiv ZIP';
$string['zipreplace'] = 'Nahradit soubory';
$string['zipskipped'] = 'Nenačteno (soubory projektu IDE, nepovolené názvy, binární soubory nebo soubory nad 64 KB): {$a}.';
$string['zipupload'] = 'Nahrát ZIP';
