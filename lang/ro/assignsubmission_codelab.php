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
 * Strings for component 'assignsubmission_codelab', language 'ro' (Romanian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Adaugă fișier';
$string['allowrun'] = 'Studenții pot rula programul';
$string['autograde'] = 'Notă din teste';
$string['autograde_help'] = 'Dacă este bifat, nota este partea de teste pe care le trece proiectul, înmulțită cu nota maximă. Serverul rulează testele când studentul trimite proiectul (o ciornă nu primește notă). O notă dată de un profesor nu se schimbă niciodată. Sunt necesare teste și o notă de tip Punctaj.';
$string['changefiles'] = 'Modifică fișierele proiectului';
$string['checktests'] = 'Verifică testele';
$string['commentadd'] = 'Adaugă comentariu';
$string['commentdelete'] = 'Șterge comentariul';
$string['commentdeleteconfirm'] = 'Ștergeți acest comentariu?';
$string['commentlabel'] = 'Comentariu la linia {$a}';
$string['commentline'] = 'Comentează această linie';
$string['commentoldline'] = 'Această linie nu mai este în fișier.';
$string['commentpick'] = 'Faceți clic în stânga numerelor de linie (sau apăsați Alt+M în cod) pentru a alege linia, apoi scrieți comentariul.';
$string['commentscount'] = 'Comentarii ale profesorului la cod: {$a}';
$string['commentsnone'] = 'Nu există încă niciun comentariu.';
$string['commentstitle'] = 'Comentarii la cod';
$string['commentwhere'] = '{$a->file}, linia {$a->line}';
$string['confirmdelete'] = 'Ștergeți fișierul {$a}? Celelalte fișiere rămân.';
$string['default'] = 'Activat implicit';
$string['default_help'] = 'Dacă este setat, această metodă de trimitere va fi activată implicit pentru toate temele noi.';
$string['deletefile'] = 'Șterge fișierul';
$string['editorlabel'] = 'Codul fișierului';
$string['enabled'] = 'Proiect CodeLab';
$string['enabled_help'] = 'Dacă este activat, studenții scriu și trimit un proiect cu cel mult 15 fișiere într-un limbaj de programare, în editorul de cod CodeLab.';
$string['errorbinary'] = 'Se pot trimite doar fișiere text.';
$string['errorcommentempty'] = 'Comentariul este gol.';
$string['errorcommentline'] = 'Comentariul are nevoie de un fișier al proiectului și de o linie din el.';
$string['errorcommenttoolong'] = 'Un comentariu are cel mult {$a} caractere.';
$string['errorcommenttoomany'] = 'O trimitere are cel mult {$a} comentarii.';
$string['errorfolders'] = 'Această temă nu are dosare: scrieți doar numele fișierului.';
$string['errorinvalid'] = 'Fișierele proiectului nu au putut fi citite.';
$string['errormainfolder'] = 'Programul principal nu poate fi într-un dosar.';
$string['errorname'] = 'Un nume de fișier nu este permis sau este folosit de două ori. Folosiți litere, cifre și liniuțe de subliniere cu o singură extensie, de exemplu main.py.';
$string['errornametaken'] = 'Există deja un fișier cu acest nume.';
$string['errornosubmission'] = 'Studentul nu a trimis nimic.';
$string['errorpath'] = 'Numele nu este permis. Folosiți litere fără diacritice, cifre și liniuțe de subliniere cu o singură extensie, iar înainte cel mult trei dosare, de exemplu models/Shape.java. Un dosar nu se poate numi prog și nici nu poate avea numele unui fișier.';
$string['errorsqlargs'] = 'Testele unei teme SQL nu au argumente: eliminați liniile args:.';
$string['errortestfilelarge'] = 'Fișierul cu teste este prea mare: cel mult 48 KB.';
$string['errortestfilemany'] = 'Fișierul cu teste are mai mult de 20 de teste.';
$string['errortestfilenone'] = 'Nu s-a găsit niciun test în fișierul cu teste. Ajutorul explică cum se scrie un test în acest limbaj; în Java și C# scrieți doar metodele, fără o clasă în jurul lor.';
$string['errortestfilesame'] = 'Două teste din fișierul cu teste au același nume.';
$string['errortests'] = 'Testele nu sunt scrise corect: fiecare test are nevoie de o intrare, o linie === și ieșirea așteptată, cu o linie --- între teste; intrarea și ieșirea au fiecare cel mult 4 KB.';
$string['errortoolarge'] = 'Un fișier depășește 64 KB.';
$string['errortoomany'] = 'Proiectul are mai multe fișiere decât permite această temă.';
$string['errortoomanytests'] = 'Sunt mai mult de 10 teste.';
$string['errortotal'] = 'Toate fișierele împreună depășesc 384 KB.';
$string['errorziplarge'] = 'Arhiva depășește 20 MB. Lăsați deoparte dosarele create de IDE.';
$string['errorzipnofiles'] = 'Arhiva nu are fișiere text care pot face parte din proiect.';
$string['errorzippassword'] = 'Arhiva este protejată cu parolă. Creați una fără parolă.';
$string['errorzipread'] = 'Arhiva nu a putut fi citită. Alegeți un fișier ZIP.';
$string['errorzipsamename'] = 'Arhiva are mai multe fișiere cu numele {$a}. Fișierele nu se pun în dosare, așa că fiecare nume poate fi folosit o singură dată.';
$string['errorzipsamepath'] = 'Arhiva are mai multe fișiere care în proiect s-ar numi {$a}.';
$string['errorziptoomany'] = 'Fișiere în arhivă: {$a->count}, dar această temă permite {$a->max}. Nu s-a schimbat nimic.';
$string['filename'] = 'Numele fișierului';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Fișierele proiectului';
$string['folders'] = 'Permite dosare';
$string['folders_help'] = 'Dacă este bifat, fișierele unui proiect pot fi în dosare, pe cel mult trei niveluri: pachete în Java, Models/ și Services/ în C#, module în Python și JavaScript, fișiere antet în C și C++. Studentul scrie dosarul în numele fișierului, de exemplu models/Shape.java, iar o arhivă ZIP încărcată își păstrează dosarele. Programul principal nu este niciodată într-un dosar. Dosarele au nevoie de CodeLab runner 0.46 și nu funcționează cu Jobe.';
$string['input'] = 'Intrarea programului';
$string['lang'] = 'Limbaj de programare';
$string['lang_help'] = 'Limbajul proiectelor din această temă. Limbajul unui proiect deja trimis nu se schimbă când îl modificați aici.';
$string['mainfile'] = 'Program principal';
$string['maxfiles'] = 'Numărul maxim de fișiere';
$string['maxfiles_help'] = 'Numărul maxim de fișiere ale unui proiect, de la 1 la 15; un CodeLab runner mai vechi permite 6. Fișierele au împreună cel mult 384 KB. Primul fișier este programul principal. Numele fișierelor au litere, cifre și liniuțe de subliniere, cu o singură extensie. Dosarele au o setare proprie, dacă serverul le acceptă.';
$string['noassist'] = 'Fără asistență la tastare';
$string['noassist_help'] = 'Dezactivează completările, indiciile și corecțiile rapide din editor, ca la un examen.';
$string['pluginname'] = 'Proiect CodeLab';
$string['privacy:comments'] = 'Comentariile profesorului';
$string['privacy:metadata:assignmentid'] = 'ID-ul temei';
$string['privacy:metadata:commentfile'] = 'Fișierul proiectului la care se referă comentariul.';
$string['privacy:metadata:commentline'] = 'Linia fișierului la care se referă comentariul.';
$string['privacy:metadata:commentpurpose'] = 'Stochează comentariile unui profesor la liniile unui proiect.';
$string['privacy:metadata:commenttext'] = 'Textul comentariului.';
$string['privacy:metadata:commenttime'] = 'Când a fost scris comentariul.';
$string['privacy:metadata:commentuser'] = 'Profesorul care a scris comentariul.';
$string['privacy:metadata:countpurpose'] = 'Numărul de fișiere ale proiectului.';
$string['privacy:metadata:filepurpose'] = 'Fișierele proiectului studentului.';
$string['privacy:metadata:langpurpose'] = 'Limbajul de programare al proiectului.';
$string['privacy:metadata:submissionpurpose'] = 'ID-ul trimiterii care leagă proiectul de trimiterea studentului.';
$string['privacy:metadata:tablepurpose'] = 'Stochează descrierea proiectului din fiecare trimitere.';
$string['privacy:metadata:testpurpose'] = 'Rezultatul ultimei verificări a testelor proiectului.';
$string['privacy:path'] = 'Proiect';
$string['renamefile'] = 'Redenumește';
$string['rerunnone'] = 'Nu este nimic de rulat: tema nu are teste sau studentul nu are fișiere salvate.';
$string['reruntests'] = 'Rulează din nou testele';
$string['reruntoomany'] = 'Proiectul are 15 fișiere. Cu un fișier de teste, un proiect poate avea cel mult 14, așa că testele nu pot rula.';
$string['run'] = 'Rulează';
$string['setmain'] = 'Fă-l principal';
$string['setup'] = 'Pregătirea bazei de date (SQL)';
$string['setup_help'] = 'Pentru limbajul MySQL: instrucțiunile care creează tabelele și rândurile pentru interogarea studentului, de exemplu CREATE TABLE și INSERT. Ele rulează înaintea interogării, de fiecare dată într-o bază de date nouă. Butonul Rulează al studenților folosește aceeași pregătire, deci ea este trimisă în browserul lor: nu puneți nimic secret în ea. Un test conține atunci SQL care rulează după interogarea studentului (de exemplu un SELECT care verifică un tabel) și ieșirea așteptată a întregii rulări; lăsați goală intrarea testului pentru a verifica doar ieșirea interogării. Rândurile vin în ordinea dată de interogare.';
$string['showresults'] = 'Studenții văd rezultatul testelor';
$string['showresults_help'] = 'Dacă este bifat, studentul care verifică testele vede câte au trecut. Testele în sine nu sunt arătate niciodată. Profesorul vede întotdeauna rezultatul pentru fișierele salvate.';
$string['similarity'] = 'Proiecte asemănătoare';
$string['similarityback'] = 'Înapoi la proiectele asemănătoare';
$string['similaritycolumn'] = 'Asemănare';
$string['similaritycompare'] = 'Compară';
$string['similaritycompared'] = 'Proiecte comparate: {$a}.';
$string['similarityfirst'] = 'Primul proiect';
$string['similaritylevel'] = 'Asemănarea minimă';
$string['similaritylimited'] = 'Sunt afișate cele mai asemănătoare perechi: {$a->shown} din {$a->found}. Alegeți o asemănare mai mare pentru a vedea mai puține perechi.';
$string['similaritymarked'] = 'Părțile care se potrivesc sunt marcate și au același număr pe ambele părți.';
$string['similaritynone'] = 'Nu există două proiecte asemănătoare în proporție de cel puțin {$a}%.';
$string['similaritynoparts'] = 'Nicio funcție sau clasă nu se potrivește în întregime.';
$string['similaritynote'] = 'Proiectele sunt comparate după structura codului: spațiile, comentariile, numele variabilelor și ale funcțiilor, ordinea funcțiilor și fișierele de pornire nu contează. Nimic nu este trimis în afara acestui site. Codul asemănător nu dovedește copierea, mai ales la sarcinile scurte: priviți ambele proiecte și vorbiți cu studenții înainte de a decide.';
$string['similaritypart'] = 'Partea {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Părți care se potrivesc';
$string['similarityscore'] = 'Asemănare: {$a}%';
$string['similaritysecond'] = 'Al doilea proiect';
$string['similarityshort'] = 'Proiecte cu prea puțin cod propriu pentru comparare: {$a}.';
$string['similaritywhere'] = '{$a->file}, liniile {$a->from}-{$a->to}';
$string['starter'] = 'Fișiere de pornire';
$string['starter_help'] = 'Fișierele cu care începe fiecare proiect nou, de exemplu un program cu părți pe care studentul trebuie să le completeze. Un student care nu schimbă nimic nu a trimis nimic. Lăsați gol pentru un program principal gol.';
$string['starterchanges'] = 'Modificări în fișierele de pornire';
$string['starterchangesnote'] = 'În comparație cu fișierele de pornire așa cum sunt acum în setările temei: - este o linie eliminată de student, + este o linie adăugată de student.';
$string['starterstatechanged'] = 'modificat';
$string['starterstatedeleted'] = 'șters';
$string['starterstatenew'] = 'nou';
$string['starterstatesame'] = 'nemodificat';
$string['stepmain'] = 'Pas și punctele de întrerupere se opresc doar în programul principal; celelalte fișiere rulează fără oprire.';
$string['summary'] = 'Fișiere: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'memoria s-a terminat';
$string['testendoutput'] = 'programul a afișat prea mult';
$string['testendstop'] = 'programul s-a oprit înainte de sfârșitul testului';
$string['testendtime'] = 'timpul s-a terminat';
$string['testerrorn'] = 'Testul {$a}: programul nu s-a încheiat (eroare, timp sau memorie)';
$string['testfailedn'] = 'Testul {$a}: ieșire greșită';
$string['testfile'] = 'Fișier cu teste';
$string['testfile_help'] = 'Teste unitare care apelează funcțiile și clasele proiectului. Serverul le rulează cu fișierele studentului; fiecare test contează la fel ca un test de mai sus. Cel mult 20 de teste, pentru Python, JavaScript, Java, C#, C și C++.

* Python: funcții al căror nume începe cu test_, de exemplu <code>def test_add(): assert_eq(add(2, 3), 5)</code>, după <code>from main import add</code>. Merge și un assert simplu.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, după <code>const {add} = require("./main.js");</code>. Studentul trebuie să exporte funcțiile cu module.exports.
* Java: doar metode și importuri, fără clasă, de exemplu <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: doar metode și linii using, fără clasă, de exemplu <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C și C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, după un #include al unui fișier antet al studentului sau o declarație.

Alte verificări: assert_true, assert_false, assert_ne și assert_near (assertTrue, AssertTrue, ASSERT_TRUE în celelalte limbaje). Întâi vine valoarea din program, apoi cea așteptată.

Cu un fișier de teste, un proiect are cel mult 14 fișiere (5 cu un CodeLab runner mai vechi). Spuneți studenților numele exacte ale fișierelor, claselor și funcțiilor. Fișierul cu teste nu este trimis niciodată în browserul unui student, dar codul studentului rulează împreună cu testele, așa că nota din teste nu protejează de o fraudă intenționată: priviți și codul.';
$string['testfileproblem'] = 'Testele profesorului nu au putut porni cu proiectul dumneavoastră. Verificați că nu are erori și că numele fișierelor, claselor, funcțiilor și parametrilor sunt cele din temă.';
$string['testnotrun'] = 'nerulat, pentru că testele anterioare au oprit programul';
$string['testpassedn'] = 'Testul {$a}: trecut';
$string['tests'] = 'Teste';
$string['tests_help'] = 'Testele pe care serverul le rulează pe proiectul unui student. Scrieți intrarea programului, o linie cu trei semne egal === și ieșirea așteptată. Între teste puneți o linie cu trei cratime ---, cel mult 10 teste. Un test poate începe cu o linie args: și argumentele liniei de comandă separate prin spații (ghilimelele duble păstrează spațiile din interiorul unui argument), de exemplu args: 3 "hello world"; cel mult 16 argumente. Intrarea și ieșirea așteptată rămân pe server. Spațiile de la sfârșitul liniilor și liniile goale de la final nu contează.';
$string['testsbusy'] = 'Serverul nu poate rula testele acum. Încercați din nou peste un minut.';
$string['testsdone'] = 'Testele au rulat pe fișierele dumneavoastră. Salvați și trimiteți proiectul.';
$string['testsnofolders'] = 'Serverul nu poate rula testele, pentru că nu acceptă fișiere în dosare.';
$string['testsnone'] = 'Această temă nu are teste.';
$string['testsof'] = 'Teste: {$a->passed} din {$a->total} trecute';
$string['testsshown'] = 'Teste trecute: {$a->passed} din {$a->total}.';
$string['testunitfailedn'] = 'Testul {$a}: picat';
$string['zipconfirm'] = 'Fișierele din arhivă înlocuiesc toate fișierele din editor. Continuați?';
$string['zipdownload'] = 'Descarcă ZIP';
$string['zipfolders'] = 'Fișierele nu se pun în dosare, așa că dosarele arhivei au fost lăsate deoparte: verificați importurile și numele pachetelor.';
$string['ziploaded'] = 'Încărcat din arhivă: {$a}. Salvați modificările pentru a păstra fișierele.';
$string['zipmainmoved'] = 'Programul principal era într-un dosar ({$a}) și acum este în afara lui: verificați-i importurile.';
$string['zipproject'] = 'Proiect ca arhivă ZIP';
$string['zipreplace'] = 'Înlocuiește fișierele';
$string['zipskipped'] = 'Neîncărcate (fișiere de proiect ale unui IDE, nume nepermise, fișiere binare sau fișiere peste 64 KB): {$a}.';
$string['zipupload'] = 'Încarcă ZIP';
