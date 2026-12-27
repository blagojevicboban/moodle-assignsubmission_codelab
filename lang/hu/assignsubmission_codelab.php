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
 * Strings for component 'assignsubmission_codelab', language 'hu' (Hungarian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Fájl hozzáadása';
$string['allowrun'] = 'A hallgatók futtathatják a programot';
$string['autograde'] = 'Értékelés a tesztek alapján';
$string['autograde_help'] = 'Ha be van jelölve, az értékelés a projekt által teljesített tesztek aránya szorozva a legmagasabb pontszámmal. A szerver akkor futtatja a teszteket, amikor a hallgató leadja a projektet (a piszkozat nem kap értékelést). A tanár által adott értékelés soha nem változik. Tesztek és Pont típusú értékelés kell hozzá.';
$string['changefiles'] = 'A projekt fájljainak módosítása';
$string['checktests'] = 'Tesztek ellenőrzése';
$string['commentadd'] = 'Megjegyzés hozzáadása';
$string['commentdelete'] = 'Megjegyzés törlése';
$string['commentdeleteconfirm'] = 'Törli ezt a megjegyzést?';
$string['commentlabel'] = 'Megjegyzés a sorhoz: {$a}';
$string['commentline'] = 'Megjegyzés ehhez a sorhoz';
$string['commentoldline'] = 'Ez a sor már nincs a fájlban.';
$string['commentpick'] = 'Kattintson a sorszámoktól balra (vagy nyomja meg az Alt+M billentyűket a kódban) a sor kiválasztásához, majd írja meg a megjegyzést.';
$string['commentscount'] = 'A tanár megjegyzései a kódhoz: {$a}';
$string['commentsnone'] = 'Még nincsenek megjegyzések.';
$string['commentstitle'] = 'Megjegyzések a kódhoz';
$string['commentwhere'] = '{$a->file}, {$a->line}. sor';
$string['confirmdelete'] = 'Törli ezt a fájlt: {$a}? A többi fájl megmarad.';
$string['default'] = 'Alapértelmezetten bekapcsolva';
$string['default_help'] = 'Ha be van állítva, ez a leadási mód minden új feladatban alapértelmezetten be lesz kapcsolva.';
$string['deletefile'] = 'Fájl törlése';
$string['editorlabel'] = 'A fájl kódja';
$string['enabled'] = 'CodeLab projekt';
$string['enabled_help'] = 'Ha be van kapcsolva, a hallgatók egy legfeljebb 15 fájlból álló projektet írnak és adnak le egy programozási nyelven, a CodeLab kódszerkesztőjében.';
$string['errorbinary'] = 'Csak szövegfájlok adhatók le.';
$string['errorcommentempty'] = 'A megjegyzés üres.';
$string['errorcommentline'] = 'A megjegyzéshez a projekt egy fájlja és annak egy sora kell.';
$string['errorcommenttoolong'] = 'Egy megjegyzés legfeljebb {$a} karakter lehet.';
$string['errorcommenttoomany'] = 'Egy leadáshoz legfeljebb {$a} megjegyzés tartozhat.';
$string['errorfolders'] = 'Ebben a feladatban nincsenek mappák: csak a fájl nevét írja be.';
$string['errorinvalid'] = 'A projekt fájljait nem sikerült beolvasni.';
$string['errormainfolder'] = 'A főprogram nem lehet mappában.';
$string['errorname'] = 'Egy fájlnév nem megengedett, vagy kétszer szerepel. Betűket, számjegyeket és aláhúzásjelet használjon egy kiterjesztéssel, például main.py.';
$string['errornametaken'] = 'Már van ilyen nevű fájl.';
$string['errornosubmission'] = 'A hallgatónak nincs leadása.';
$string['errorpath'] = 'A név nem megengedett. Ékezet nélküli betűket, számjegyeket és aláhúzásjelet használjon egy kiterjesztéssel, előtte legfeljebb három mappával, például models/Shape.java. Egy mappa neve nem lehet prog, és nem egyezhet egy fájl nevével.';
$string['errorsqlargs'] = 'Az SQL-feladat tesztjeinek nincsenek argumentumai: törölje az args: sorokat.';
$string['errortestfilelarge'] = 'A tesztfájl túl nagy: legfeljebb 48 KB lehet.';
$string['errortestfilemany'] = 'A tesztfájlban több mint 20 teszt van.';
$string['errortestfilenone'] = 'A tesztfájlban nem található teszt. A súgó leírja, hogyan kell tesztet írni ezen a nyelven; Java és C# esetén csak a metódusokat írja be, osztály nélkül.';
$string['errortestfilesame'] = 'A tesztfájl két tesztjének azonos a neve.';
$string['errortests'] = 'A tesztek nincsenek helyesen megírva: minden teszthez kell bemenet, egy === sor és a várt kimenet, a tesztek között pedig egy --- sor; a bemenet és a kimenet legfeljebb 4 KB lehet.';
$string['errortoolarge'] = 'Egy fájl nagyobb, mint 64 KB.';
$string['errortoomany'] = 'A projektben több fájl van, mint amennyit ez a feladat megenged.';
$string['errortoomanytests'] = 'Több mint 10 teszt van.';
$string['errortotal'] = 'A fájlok együtt nagyobbak, mint 384 KB.';
$string['errorziplarge'] = 'Az archívum nagyobb, mint 20 MB. Hagyja ki a fejlesztőkörnyezet által létrehozott mappákat.';
$string['errorzipnofiles'] = 'Az archívumban nincs olyan szövegfájl, amely a projekt része lehet.';
$string['errorzippassword'] = 'Az archívum jelszóval védett. Készítsen egyet jelszó nélkül.';
$string['errorzipread'] = 'Az archívumot nem sikerült beolvasni. Válasszon egy ZIP-fájlt.';
$string['errorzipsamename'] = 'Az archívumban több {$a} nevű fájl van. A fájlok nem kerülnek mappákba, ezért minden név csak egyszer használható.';
$string['errorzipsamepath'] = 'Az archívumban több olyan fájl van, amelynek a neve a projektben {$a} lenne.';
$string['errorziptoomany'] = 'Az archívumban {$a->count} fájl van, de ez a feladat {$a->max} fájlt enged meg. Semmi sem változott.';
$string['filename'] = 'Fájlnév';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'A projekt fájljai';
$string['folders'] = 'Mappák engedélyezése';
$string['folders_help'] = 'Ha be van jelölve, a projekt fájljai mappákban is lehetnek, legfeljebb három szinten: csomagok Javában, Models/ és Services/ C#-ban, modulok Pythonban és JavaScriptben, fejlécfájlok C-ben és C++-ban. A hallgató a fájl nevébe írja a mappát, például models/Shape.java, a feltöltött ZIP-archívum pedig megtartja a mappáit. A főprogram soha nincs mappában. A mappákhoz CodeLab runner 0.46 kell, és Jobe szerveren nem működnek.';
$string['input'] = 'A program bemenete';
$string['lang'] = 'Programozási nyelv';
$string['lang_help'] = 'A feladat projektjeinek nyelve. A már leadott projekt nyelve nem változik, ha itt módosítja.';
$string['mainfile'] = 'Főprogram';
$string['maxfiles'] = 'Fájlok maximális száma';
$string['maxfiles_help'] = 'Egy projekt fájljainak legnagyobb száma 1 és 15 között; egy régebbi CodeLab runner 6 fájlt enged meg. A fájlok együtt legfeljebb 384 KB méretűek. Az első fájl a főprogram. A fájlnevekben betűk, számjegyek és aláhúzásjelek lehetnek, egy kiterjesztéssel. A mappáknak külön beállításuk van, ha a szerver támogatja őket.';
$string['noassist'] = 'Gépelési segítség nélkül';
$string['noassist_help'] = 'Kikapcsolja a kiegészítést, a tippeket és a gyorsjavításokat a szerkesztőben, mint egy vizsgán.';
$string['pluginname'] = 'CodeLab projekt';
$string['privacy:comments'] = 'A tanár megjegyzései';
$string['privacy:metadata:assignmentid'] = 'A feladat azonosítója';
$string['privacy:metadata:commentfile'] = 'A projekt azon fájlja, amelyre a megjegyzés vonatkozik.';
$string['privacy:metadata:commentline'] = 'A fájl azon sora, amelyre a megjegyzés vonatkozik.';
$string['privacy:metadata:commentpurpose'] = 'A tanár projektsorokhoz írt megjegyzéseit tárolja.';
$string['privacy:metadata:commenttext'] = 'A megjegyzés szövege.';
$string['privacy:metadata:commenttime'] = 'Mikor írták a megjegyzést.';
$string['privacy:metadata:commentuser'] = 'A tanár, aki a megjegyzést írta.';
$string['privacy:metadata:countpurpose'] = 'A projekt fájljainak száma.';
$string['privacy:metadata:filepurpose'] = 'A hallgató projektjének fájljai.';
$string['privacy:metadata:langpurpose'] = 'A projekt programozási nyelve.';
$string['privacy:metadata:submissionpurpose'] = 'A leadás azonosítója, amely a projektet a hallgató leadásához köti.';
$string['privacy:metadata:tablepurpose'] = 'Minden leadás projektjének leírását tárolja.';
$string['privacy:metadata:testpurpose'] = 'A projekt tesztjeinek utolsó ellenőrzési eredménye.';
$string['privacy:path'] = 'Projekt';
$string['renamefile'] = 'Átnevezés';
$string['rerunnone'] = 'Nincs mit futtatni: a feladatnak nincsenek tesztjei, vagy a hallgatónak nincsenek mentett fájljai.';
$string['reruntests'] = 'Tesztek újrafuttatása';
$string['reruntoomany'] = 'A projektben 15 fájl van. Tesztfájllal egy projektben legfeljebb 14 fájl lehet, ezért a tesztek nem futtathatók.';
$string['run'] = 'Futtatás';
$string['setmain'] = 'Legyen főprogram';
$string['setup'] = 'Az adatbázis előkészítése (SQL)';
$string['setup_help'] = 'A MySQL nyelvhez: azok az utasítások, amelyek létrehozzák a táblákat és sorokat a hallgató lekérdezéséhez, például CREATE TABLE és INSERT. A lekérdezés előtt futnak, minden alkalommal új adatbázisban. A hallgatók Futtatás gombja ugyanezt az előkészítést használja, ezért az a böngészőjükbe kerül: ne írjon bele titkos adatot. Egy teszt ekkor olyan SQL-t tartalmaz, amely a hallgató lekérdezése után fut (például egy táblát ellenőrző SELECT), és a teljes futás várt kimenetét; hagyja üresen a teszt bemenetét, ha csak a lekérdezés kimenetét szeretné ellenőrizni. A sorok a lekérdezés által adott sorrendben jönnek.';
$string['showresults'] = 'A hallgatók látják a tesztek eredményét';
$string['showresults_help'] = 'Ha be van jelölve, a teszteket ellenőrző hallgató látja, hány teszt sikerült. Maguk a tesztek soha nem jelennek meg. A tanár mindig látja a mentett fájlok eredményét.';
$string['similarity'] = 'Hasonló projektek';
$string['similarityback'] = 'Vissza a hasonló projektekhez';
$string['similaritycolumn'] = 'Hasonlóság';
$string['similaritycompare'] = 'Összehasonlítás';
$string['similaritycompared'] = 'Összehasonlított projektek: {$a}.';
$string['similarityfirst'] = 'Első projekt';
$string['similaritylevel'] = 'Legkisebb hasonlóság';
$string['similaritylimited'] = 'A leghasonlóbb párok láthatók: {$a->shown} / {$a->found}. Válasszon nagyobb hasonlóságot, ha kevesebb párt szeretne látni.';
$string['similaritymarked'] = 'Az egyező részek meg vannak jelölve, és mindkét oldalon ugyanaz a számuk.';
$string['similaritynone'] = 'Nincs két olyan projekt, amely legalább {$a}%-ban hasonló.';
$string['similaritynoparts'] = 'Egyetlen függvény vagy osztály sem egyezik teljes egészében.';
$string['similaritynote'] = 'A projektek összehasonlítása a kód szerkezete alapján történik: a szóközök, a megjegyzések, a változók és függvények nevei, a függvények sorrendje és a kezdőfájlok nem számítanak. Semmi sem kerül ki erről a webhelyről. A hasonló kód nem bizonyítja a másolást, különösen rövid feladatoknál: döntés előtt nézze meg mindkét projektet, és beszéljen a hallgatókkal.';
$string['similaritypart'] = '{$a->number}. rész ({$a->percent}%)';
$string['similarityparts'] = 'Egyező részek';
$string['similarityscore'] = 'Hasonlóság: {$a}%';
$string['similaritysecond'] = 'Második projekt';
$string['similarityshort'] = 'Projektek, amelyekben túl kevés a saját kód az összehasonlításhoz: {$a}.';
$string['similaritywhere'] = '{$a->file}, sorok: {$a->from}-{$a->to}';
$string['starter'] = 'Kezdőfájlok';
$string['starter_help'] = 'Azok a fájlok, amelyekkel minden új projekt indul, például egy program, amelynek egyes részeit a hallgatónak kell befejeznie. Aki semmit sem módosít, az nem adott le semmit. Hagyja üresen, ha a főprogram legyen üres.';
$string['starterchanges'] = 'Változások a kezdőfájlokban';
$string['starterchangesnote'] = 'A feladat beállításaiban most szereplő kezdőfájlokhoz képest: - a hallgató által törölt sor, + a hallgató által hozzáadott sor.';
$string['starterstatechanged'] = 'módosítva';
$string['starterstatedeleted'] = 'törölve';
$string['starterstatenew'] = 'új';
$string['starterstatesame'] = 'változatlan';
$string['stepmain'] = 'A Léptetés és a töréspontok csak a főprogramban állnak meg; a többi fájl megállás nélkül fut.';
$string['summary'] = 'Fájlok: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'elfogyott a memória';
$string['testendoutput'] = 'a program túl sokat írt ki';
$string['testendstop'] = 'a program a teszt vége előtt leállt';
$string['testendtime'] = 'lejárt az idő';
$string['testerrorn'] = '{$a}. teszt: a program nem fejeződött be (hiba, idő vagy memória)';
$string['testfailedn'] = '{$a}. teszt: hibás kimenet';
$string['testfile'] = 'Tesztfájl';
$string['testfile_help'] = 'Egységtesztek, amelyek a projekt függvényeit és osztályait hívják. A szerver a hallgató fájljaival futtatja őket; minden teszt ugyanannyit ér, mint egy fenti teszt. Legfeljebb 20 teszt lehet, Python, JavaScript, Java, C#, C és C++ nyelven.

* Python: olyan függvények, amelyek neve így kezdődik: test_, például <code>def test_add(): assert_eq(add(2, 3), 5)</code>, ez után: <code>from main import add</code>. Az egyszerű assert is működik.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, ez után: <code>const {add} = require("./main.js");</code>. A hallgatónak a module.exports segítségével kell exportálnia a függvényeket.
* Java: csak metódusok és importok, osztály nélkül, például <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: csak metódusok és using sorok, osztály nélkül, például <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C és C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, a hallgató fejlécfájljának #include sora vagy egy deklaráció után.

További ellenőrzések: assert_true, assert_false, assert_ne és assert_near (a többi nyelvben assertTrue, AssertTrue, ASSERT_TRUE). Először a program értéke áll, utána a várt érték.

Tesztfájllal egy projektben legfeljebb 14 fájl lehet (régebbi CodeLab runner esetén 5). Közölje a hallgatókkal a fájlok, osztályok és függvények pontos nevét. A tesztfájl soha nem kerül a hallgató böngészőjébe, de a hallgató kódja a tesztekkel együtt fut, ezért a tesztek alapján adott értékelés nem véd a szándékos csalás ellen: nézze meg a kódot is.';
$string['testfileproblem'] = 'A tanár tesztjei nem tudtak elindulni a projekttel. Ellenőrizze, hogy nincs-e benne hiba, és hogy a fájlok, osztályok, függvények és paraméterek neve megegyezik-e a feladatban megadottakkal.';
$string['testnotrun'] = 'nem futott le, mert a korábbi tesztek leállították a programot';
$string['testpassedn'] = '{$a}. teszt: sikeres';
$string['tests'] = 'Tesztek';
$string['tests_help'] = 'Tesztek, amelyeket a szerver a hallgató projektjén futtat. Írja be a program bemenetét, egy sort három egyenlőségjellel === és a várt kimenetet. A tesztek közé tegyen egy sort három kötőjellel ---, legfeljebb 10 teszt lehet. Egy teszt kezdődhet egy args: sorral, amelyben a parancssori argumentumok szóközzel vannak elválasztva (a dupla idézőjel megtartja a szóközöket egy argumentumon belül), például args: 3 "hello world"; legfeljebb 16 argumentum lehet. A bemenet és a várt kimenet a szerveren marad. A sorvégi szóközök és a végén lévő üres sorok nem számítanak.';
$string['testsbusy'] = 'A szerver most nem tudja futtatni a teszteket. Próbálja újra egy perc múlva.';
$string['testsdone'] = 'A tesztek lefutottak a fájljain. Mentse és adja le a projektet.';
$string['testsnofolders'] = 'A szerver nem tudja futtatni a teszteket, mert nem fogad mappákban lévő fájlokat.';
$string['testsnone'] = 'Ennek a feladatnak nincsenek tesztjei.';
$string['testsof'] = 'Sikeres tesztek: {$a->passed} / {$a->total}';
$string['testsshown'] = 'Sikeres tesztek: {$a->passed} / {$a->total}.';
$string['testunitfailedn'] = '{$a}. teszt: sikertelen';
$string['zipconfirm'] = 'Az archívum fájljai lecserélik a szerkesztő összes fájlját. Folytatja?';
$string['zipdownload'] = 'ZIP letöltése';
$string['zipfolders'] = 'A fájlok nem kerülnek mappákba, ezért az archívum mappái kimaradtak: ellenőrizze az importokat és a csomagok nevét.';
$string['ziploaded'] = 'Betöltve az archívumból: {$a}. Mentse a módosításokat, hogy a fájlok megmaradjanak.';
$string['zipmainmoved'] = 'A főprogram egy mappában volt ({$a}), most pedig azon kívül van: ellenőrizze az importjait.';
$string['zipproject'] = 'Projekt ZIP-archívumként';
$string['zipreplace'] = 'Fájlok lecserélése';
$string['zipskipped'] = 'Nem lett betöltve (fejlesztőkörnyezet projektfájljai, nem megengedett nevek, bináris fájlok vagy 64 KB-nál nagyobb fájlok): {$a}.';
$string['zipupload'] = 'ZIP feltöltése';
