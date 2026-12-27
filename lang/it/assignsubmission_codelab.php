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
 * Strings for component 'assignsubmission_codelab', language 'it' (Italian).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Aggiungi file';
$string['allowrun'] = 'Gli studenti possono eseguire il programma';
$string['autograde'] = 'Valutazione dai test';
$string['autograde_help'] = 'Se selezionato, la valutazione è la quota di test superati dal progetto, moltiplicata per la valutazione massima. Il server esegue i test quando lo studente consegna il progetto (una bozza non viene valutata). Una valutazione data da un docente non viene mai modificata. Servono dei test e una valutazione di tipo Punteggio.';
$string['changefiles'] = 'Modifica i file del progetto';
$string['checktests'] = 'Controlla i test';
$string['commentadd'] = 'Aggiungi commento';
$string['commentdelete'] = 'Elimina commento';
$string['commentdeleteconfirm'] = 'Eliminare questo commento?';
$string['commentlabel'] = 'Commento alla riga {$a}';
$string['commentline'] = 'Commenta questa riga';
$string['commentoldline'] = 'Questa riga non è più nel file.';
$string['commentpick'] = 'Fai clic a sinistra dei numeri di riga (o premi Alt+M nel codice) per scegliere la riga, poi scrivi il commento.';
$string['commentscount'] = '{$a} commento/i del docente sul codice';
$string['commentsnone'] = 'Non ci sono ancora commenti.';
$string['commentstitle'] = 'Commenti sul codice';
$string['commentwhere'] = '{$a->file}, riga {$a->line}';
$string['confirmdelete'] = 'Eliminare il file {$a}? Gli altri file restano.';
$string['default'] = 'Abilitato per impostazione predefinita';
$string['default_help'] = 'Se impostato, questo metodo di consegna sarà abilitato per impostazione predefinita in tutti i nuovi compiti.';
$string['deletefile'] = 'Elimina file';
$string['editorlabel'] = 'Codice del file';
$string['enabled'] = 'Progetto CodeLab';
$string['enabled_help'] = 'Se abilitato, gli studenti scrivono e consegnano un progetto di massimo 15 file in un linguaggio di programmazione, nell\'editor di codice CodeLab.';
$string['errorbinary'] = 'Si possono consegnare solo file di testo.';
$string['errorcommentempty'] = 'Il commento è vuoto.';
$string['errorcommentline'] = 'Il commento ha bisogno di un file del progetto e di una sua riga.';
$string['errorcommenttoolong'] = 'Un commento ha al massimo {$a} caratteri.';
$string['errorcommenttoomany'] = 'Una consegna ha al massimo {$a} commenti.';
$string['errorfolders'] = 'Questo compito non ha cartelle: scrivi solo il nome del file.';
$string['errorinvalid'] = 'Non è stato possibile leggere i file del progetto.';
$string['errormainfolder'] = 'Il programma principale non può stare in una cartella.';
$string['errorname'] = 'Un nome di file non è ammesso o è usato due volte. Usa lettere, cifre e trattini bassi con un\'estensione, per esempio main.py.';
$string['errornametaken'] = 'Esiste già un file con questo nome.';
$string['errornosubmission'] = 'Lo studente non ha nessuna consegna.';
$string['errorpath'] = 'Il nome non è ammesso. Usa lettere senza accenti, cifre e trattini bassi con un\'estensione, preceduti da un massimo di tre cartelle, per esempio models/Shape.java. Una cartella non può chiamarsi prog né avere il nome di un file.';
$string['errorsqlargs'] = 'I test di un compito SQL non hanno argomenti: togli le righe args:.';
$string['errortestfilelarge'] = 'Il file dei test è troppo grande: al massimo 48 KB.';
$string['errortestfilemany'] = 'Il file dei test contiene più di 20 test.';
$string['errortestfilenone'] = 'Nel file dei test non è stato trovato nessun test. L\'aiuto spiega come si scrive un test in questo linguaggio; in Java e C# scrivi solo i metodi, senza una classe intorno.';
$string['errortestfilesame'] = 'Due test del file dei test hanno lo stesso nome.';
$string['errortests'] = 'I test non sono scritti correttamente: ogni test ha bisogno di un input, di una riga === e dell\'output atteso, con una riga --- tra i test; l\'input e l\'output sono al massimo di 4 KB.';
$string['errortoolarge'] = 'Un file supera i 64 KB.';
$string['errortoomany'] = 'Il progetto ha più file di quanti ne permetta questo compito.';
$string['errortoomanytests'] = 'Ci sono più di 10 test.';
$string['errortotal'] = 'Tutti i file insieme superano i 384 KB.';
$string['errorziplarge'] = 'L\'archivio supera i 20 MB. Lascia fuori le cartelle create dall\'IDE.';
$string['errorzipnofiles'] = 'L\'archivio non contiene file di testo che possano far parte del progetto.';
$string['errorzippassword'] = 'L\'archivio è protetto da una password. Creane uno senza password.';
$string['errorzipread'] = 'Non è stato possibile leggere l\'archivio. Scegli un file ZIP.';
$string['errorzipsamename'] = 'L\'archivio contiene più di un file di nome {$a}. I file non vengono messi in cartelle, quindi ogni nome si può usare una sola volta.';
$string['errorzipsamepath'] = 'L\'archivio contiene più di un file che nel progetto sarebbe {$a}.';
$string['errorziptoomany'] = 'L\'archivio contiene {$a->count} file, ma questo compito ne permette {$a->max}. Non è stato modificato nulla.';
$string['filename'] = 'Nome del file';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'File del progetto';
$string['folders'] = 'Permetti cartelle';
$string['folders_help'] = 'Se selezionato, i file di un progetto possono stare in cartelle, fino a tre livelli: package in Java, Models/ e Services/ in C#, moduli in Python e JavaScript, header in C e C++. Lo studente scrive la cartella nel nome del file, per esempio models/Shape.java, e un archivio ZIP caricato mantiene le sue cartelle. Il programma principale non sta mai in una cartella. Le cartelle richiedono CodeLab runner 0.46 e non funzionano con Jobe.';
$string['input'] = 'Input del programma';
$string['lang'] = 'Linguaggio di programmazione';
$string['lang_help'] = 'Il linguaggio dei progetti di questo compito. Il linguaggio di un progetto già consegnato non cambia se lo modifichi qui.';
$string['mainfile'] = 'Programma principale';
$string['maxfiles'] = 'Numero massimo di file';
$string['maxfiles_help'] = 'Il numero massimo di file di un progetto, da 1 a 15; un CodeLab runner più vecchio ne permette 6. I file insieme hanno al massimo 384 KB. Il primo file è il programma principale. I nomi dei file hanno lettere, cifre e trattini bassi, con un\'estensione. Le cartelle hanno un\'impostazione propria, se il server le supporta.';
$string['noassist'] = 'Senza aiuto alla scrittura';
$string['noassist_help'] = 'Disattiva il completamento, i suggerimenti e le correzioni rapide nell\'editor, come per una verifica.';
$string['pluginname'] = 'Progetto CodeLab';
$string['privacy:comments'] = 'Commenti del docente';
$string['privacy:metadata:assignmentid'] = 'ID del compito';
$string['privacy:metadata:commentfile'] = 'Il file del progetto a cui si riferisce il commento.';
$string['privacy:metadata:commentline'] = 'La riga del file a cui si riferisce il commento.';
$string['privacy:metadata:commentpurpose'] = 'Memorizza i commenti di un docente sulle righe di un progetto.';
$string['privacy:metadata:commenttext'] = 'Il testo del commento.';
$string['privacy:metadata:commenttime'] = 'Quando è stato scritto il commento.';
$string['privacy:metadata:commentuser'] = 'Il docente che ha scritto il commento.';
$string['privacy:metadata:countpurpose'] = 'Il numero di file del progetto.';
$string['privacy:metadata:filepurpose'] = 'I file del progetto dello studente.';
$string['privacy:metadata:langpurpose'] = 'Il linguaggio di programmazione del progetto.';
$string['privacy:metadata:submissionpurpose'] = 'L\'ID della consegna che collega il progetto alla consegna dello studente.';
$string['privacy:metadata:tablepurpose'] = 'Memorizza la descrizione del progetto di ogni consegna.';
$string['privacy:metadata:testpurpose'] = 'Il risultato dell\'ultimo controllo dei test del progetto.';
$string['privacy:path'] = 'Progetto';
$string['renamefile'] = 'Rinomina';
$string['rerunnone'] = 'Non c\'è nulla da eseguire: il compito non ha test o lo studente non ha file salvati.';
$string['reruntests'] = 'Esegui di nuovo i test';
$string['reruntoomany'] = 'Il progetto ha 15 file. Con un file dei test un progetto può averne al massimo 14, quindi i test non possono essere eseguiti.';
$string['run'] = 'Esegui';
$string['setmain'] = 'Rendi principale';
$string['setup'] = 'Preparazione del database (SQL)';
$string['setup_help'] = 'Per il linguaggio MySQL: le istruzioni che creano le tabelle e le righe su cui viene eseguita la query dello studente, per esempio CREATE TABLE e INSERT. Vengono eseguite prima della query, ogni volta su un database nuovo. Il pulsante Esegui degli studenti usa la stessa preparazione, che quindi viene inviata al loro browser: non metterci nulla di segreto. Un test contiene allora SQL eseguito dopo la query dello studente (per esempio un SELECT che controlla una tabella) e l\'output atteso dell\'intera esecuzione; lascia vuoto l\'input del test per controllare solo l\'output della query. Le righe sono nell\'ordine dato dalla query.';
$string['showresults'] = 'Gli studenti vedono il risultato dei test';
$string['showresults_help'] = 'Se selezionato, lo studente che controlla i test vede quanti sono stati superati. I test stessi non vengono mai mostrati. Il docente vede sempre il risultato per i file salvati.';
$string['similarity'] = 'Progetti simili';
$string['similarityback'] = 'Torna ai progetti simili';
$string['similaritycolumn'] = 'Somiglianza';
$string['similaritycompare'] = 'Confronta';
$string['similaritycompared'] = 'Progetti confrontati: {$a}.';
$string['similarityfirst'] = 'Primo progetto';
$string['similaritylevel'] = 'Somiglianza minima';
$string['similaritylimited'] = 'Sono mostrate le {$a->shown} coppie più simili su {$a->found}. Scegli una somiglianza più alta per vedere meno coppie.';
$string['similaritymarked'] = 'Le parti corrispondenti sono evidenziate e hanno lo stesso numero su entrambi i lati.';
$string['similaritynone'] = 'Nessuna coppia di progetti è simile almeno al {$a}%.';
$string['similaritynoparts'] = 'Nessuna funzione o classe corrisponde per intero.';
$string['similaritynote'] = 'I progetti vengono confrontati in base alla struttura del codice: gli spazi, i commenti, i nomi di variabili e funzioni, l\'ordine delle funzioni e i file iniziali non contano. Nulla viene inviato fuori da questo sito. Un codice simile non è una prova di copiatura, soprattutto nei compiti brevi: guarda entrambi i progetti e parla con gli studenti prima di decidere.';
$string['similaritypart'] = 'Parte {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Parti corrispondenti';
$string['similarityscore'] = 'Somiglianza: {$a}%';
$string['similaritysecond'] = 'Secondo progetto';
$string['similarityshort'] = 'Progetti con troppo poco codice proprio per il confronto: {$a}.';
$string['similaritywhere'] = '{$a->file}, righe {$a->from}-{$a->to}';
$string['starter'] = 'File iniziali';
$string['starter_help'] = 'I file con cui inizia ogni nuovo progetto, per esempio un programma con parti che lo studente deve completare. Uno studente che non cambia nulla non ha consegnato nulla. Lascia vuoto per un programma principale vuoto.';
$string['starterchanges'] = 'Modifiche nei file iniziali';
$string['starterchangesnote'] = 'Rispetto ai file iniziali così come sono ora nelle impostazioni del compito: - è una riga tolta dallo studente, + è una riga aggiunta dallo studente.';
$string['starterstatechanged'] = 'modificato';
$string['starterstatedeleted'] = 'eliminato';
$string['starterstatenew'] = 'nuovo';
$string['starterstatesame'] = 'non modificato';
$string['stepmain'] = 'Passo e i punti di interruzione si fermano solo nel programma principale; gli altri file vengono eseguiti senza fermarsi.';
$string['summary'] = '{$a->files} file, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'la memoria è finita';
$string['testendoutput'] = 'il programma ha stampato troppo';
$string['testendstop'] = 'il programma si è fermato prima della fine del test';
$string['testendtime'] = 'il tempo è scaduto';
$string['testerrorn'] = 'Test {$a}: il programma non è terminato (errore, tempo o memoria)';
$string['testfailedn'] = 'Test {$a}: output sbagliato';
$string['testfile'] = 'File dei test';
$string['testfile_help'] = 'Unit test che chiamano le funzioni e le classi del progetto. Il server li esegue con i file dello studente; ogni test conta quanto un test qui sopra. Fino a 20 test, per Python, JavaScript, Java, C#, C e C++.

* Python: funzioni il cui nome inizia con test_, per esempio <code>def test_add(): assert_eq(add(2, 3), 5)</code>, dopo <code>from main import add</code>. Va bene anche un semplice assert.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, dopo <code>const {add} = require("./main.js");</code>. Lo studente deve esportare le funzioni con module.exports.
* Java: solo metodi e import, senza classe, per esempio <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: solo metodi e righe using, senza classe, per esempio <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C e C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, dopo un #include di un header dello studente o una dichiarazione.

Altri controlli: assert_true, assert_false, assert_ne e assert_near (assertTrue, AssertTrue, ASSERT_TRUE negli altri linguaggi). Prima va il valore del programma, poi quello atteso.

Con un file dei test un progetto ha al massimo 14 file (5 con un CodeLab runner più vecchio). Comunica agli studenti i nomi esatti di file, classi e funzioni. Il file dei test non viene mai inviato al browser di uno studente, ma il codice dello studente viene eseguito insieme ai test, quindi la valutazione dai test non protegge da un imbroglio deliberato: guarda anche il codice.';
$string['testfileproblem'] = 'I test del docente non sono potuti partire con il tuo progetto. Controlla che non abbia errori e che i nomi di file, classi, funzioni e parametri siano quelli del compito.';
$string['testnotrun'] = 'non eseguito, perché test precedenti hanno fermato il programma';
$string['testpassedn'] = 'Test {$a}: superato';
$string['tests'] = 'Test';
$string['tests_help'] = 'I test che il server esegue sul progetto di uno studente. Scrivi l\'input del programma, una riga con tre segni di uguale === e l\'output atteso. Metti una riga con tre trattini --- tra i test, fino a 10 test. Un test può iniziare con una riga args: e gli argomenti della riga di comando separati da spazi (le virgolette doppie mantengono gli spazi dentro un argomento), per esempio args: 3 "hello world"; al massimo 16 argomenti. L\'input e l\'output atteso restano sul server. Gli spazi alla fine delle righe e le righe vuote alla fine non contano.';
$string['testsbusy'] = 'Il server ora non può eseguire i test. Riprova tra un minuto.';
$string['testsdone'] = 'I test sono stati eseguiti sui tuoi file. Salva e consegna il progetto.';
$string['testsnofolders'] = 'Il server non può eseguire i test, perché non accetta file in cartelle.';
$string['testsnone'] = 'Questo compito non ha test.';
$string['testsof'] = 'Test: {$a->passed} su {$a->total} superati';
$string['testsshown'] = 'Superati {$a->passed} test su {$a->total}.';
$string['testunitfailedn'] = 'Test {$a}: non superato';
$string['zipconfirm'] = 'I file dell\'archivio sostituiscono tutti i file nell\'editor. Continuare?';
$string['zipdownload'] = 'Scarica ZIP';
$string['zipfolders'] = 'I file non vengono messi in cartelle, quindi le cartelle dell\'archivio sono state tralasciate: controlla gli import e i nomi dei package.';
$string['ziploaded'] = 'Caricato dall\'archivio: {$a}. Salva le modifiche per conservare i file.';
$string['zipmainmoved'] = 'Il programma principale era in una cartella ({$a}) e ora ne è fuori: controlla i suoi import.';
$string['zipproject'] = 'Progetto come archivio ZIP';
$string['zipreplace'] = 'Sostituisci i file';
$string['zipskipped'] = 'Non caricati (file di progetto di un IDE, nomi non ammessi, file binari o file oltre 64 KB): {$a}.';
$string['zipupload'] = 'Carica ZIP';
