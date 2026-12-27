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
 * Strings for component 'assignsubmission_codelab', language 'fr' (French).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Ajouter un fichier';
$string['allowrun'] = 'Les étudiants peuvent exécuter le programme';
$string['autograde'] = 'Note d\'après les tests';
$string['autograde_help'] = 'Si cette option est cochée, la note est la part des tests réussis par le projet, multipliée par la note maximale. Le serveur exécute les tests quand l\'étudiant remet le projet (un brouillon n\'est pas noté). Une note donnée par un enseignant n\'est jamais modifiée. Il faut des tests et une note de type Point.';
$string['changefiles'] = 'Modifier les fichiers du projet';
$string['checktests'] = 'Vérifier les tests';
$string['commentadd'] = 'Ajouter un commentaire';
$string['commentdelete'] = 'Supprimer le commentaire';
$string['commentdeleteconfirm'] = 'Supprimer ce commentaire ?';
$string['commentlabel'] = 'Commentaire sur la ligne {$a}';
$string['commentline'] = 'Commenter cette ligne';
$string['commentoldline'] = 'Cette ligne n\'est plus dans le fichier.';
$string['commentpick'] = 'Cliquez à gauche des numéros de ligne (ou appuyez sur Alt+M dans le code) pour choisir la ligne, puis écrivez le commentaire.';
$string['commentscount'] = '{$a} commentaire(s) de l\'enseignant sur le code';
$string['commentsnone'] = 'Il n\'y a pas encore de commentaires.';
$string['commentstitle'] = 'Commentaires sur le code';
$string['commentwhere'] = '{$a->file}, ligne {$a->line}';
$string['confirmdelete'] = 'Supprimer le fichier {$a} ? Les autres fichiers restent.';
$string['default'] = 'Activé par défaut';
$string['default_help'] = 'Si cette option est activée, ce mode de remise sera activé par défaut pour tous les nouveaux devoirs.';
$string['deletefile'] = 'Supprimer le fichier';
$string['editorlabel'] = 'Code du fichier';
$string['enabled'] = 'Projet CodeLab';
$string['enabled_help'] = 'Si cette option est activée, les étudiants écrivent et remettent un projet de 15 fichiers au plus dans un langage de programmation, dans l\'éditeur de code CodeLab.';
$string['errorbinary'] = 'Seuls des fichiers texte peuvent être remis.';
$string['errorcommentempty'] = 'Le commentaire est vide.';
$string['errorcommentline'] = 'Le commentaire a besoin d\'un fichier du projet et d\'une de ses lignes.';
$string['errorcommenttoolong'] = 'Un commentaire a au plus {$a} caractères.';
$string['errorcommenttoomany'] = 'Une remise a au plus {$a} commentaires.';
$string['errorfolders'] = 'Ce devoir n\'a pas de dossiers : écrivez seulement le nom du fichier.';
$string['errorinvalid'] = 'Les fichiers du projet n\'ont pas pu être lus.';
$string['errormainfolder'] = 'Le programme principal ne peut pas être dans un dossier.';
$string['errorname'] = 'Un nom de fichier n\'est pas autorisé ou est utilisé deux fois. Utilisez des lettres, des chiffres et des tirets bas avec une extension, par exemple main.py.';
$string['errornametaken'] = 'Un fichier de ce nom existe déjà.';
$string['errornosubmission'] = 'L\'étudiant n\'a rien remis.';
$string['errorpath'] = 'Le nom n\'est pas autorisé. Utilisez des lettres sans accent, des chiffres et des tirets bas avec une extension, précédés de trois dossiers au plus, par exemple models/Shape.java. Un dossier ne peut pas s\'appeler prog ni porter le nom d\'un fichier.';
$string['errorsqlargs'] = 'Les tests d\'un devoir SQL n\'ont pas d\'arguments : supprimez les lignes args:.';
$string['errortestfilelarge'] = 'Le fichier de tests est trop grand : 48 Ko au plus.';
$string['errortestfilemany'] = 'Le fichier de tests contient plus de 20 tests.';
$string['errortestfilenone'] = 'Aucun test n\'a été trouvé dans le fichier de tests. L\'aide explique comment écrire un test dans ce langage ; en Java et en C#, écrivez seulement les méthodes, sans classe autour.';
$string['errortestfilesame'] = 'Deux tests du fichier de tests ont le même nom.';
$string['errortests'] = 'Les tests ne sont pas écrits correctement : chaque test a besoin d\'une entrée, d\'une ligne === et de la sortie attendue, avec une ligne --- entre les tests ; l\'entrée et la sortie font 4 Ko au plus.';
$string['errortoolarge'] = 'Un fichier dépasse 64 Ko.';
$string['errortoomany'] = 'Le projet a plus de fichiers que ce devoir n\'en autorise.';
$string['errortoomanytests'] = 'Il y a plus de 10 tests.';
$string['errortotal'] = 'Tous les fichiers ensemble dépassent 384 Ko.';
$string['errorziplarge'] = 'L\'archive dépasse 20 Mo. Laissez de côté les dossiers créés par l\'IDE.';
$string['errorzipnofiles'] = 'L\'archive ne contient aucun fichier texte qui puisse faire partie du projet.';
$string['errorzippassword'] = 'L\'archive est protégée par un mot de passe. Créez-en une sans mot de passe.';
$string['errorzipread'] = 'L\'archive n\'a pas pu être lue. Choisissez un fichier ZIP.';
$string['errorzipsamename'] = 'L\'archive contient plusieurs fichiers nommés {$a}. Les fichiers ne sont pas placés dans des dossiers, donc chaque nom ne peut servir qu\'une fois.';
$string['errorzipsamepath'] = 'L\'archive contient plusieurs fichiers qui deviendraient {$a} dans le projet.';
$string['errorziptoomany'] = 'L\'archive contient {$a->count} fichiers, mais ce devoir en autorise {$a->max}. Rien n\'a été modifié.';
$string['filename'] = 'Nom du fichier';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Fichiers du projet';
$string['folders'] = 'Autoriser les dossiers';
$string['folders_help'] = 'Si cette option est cochée, les fichiers d\'un projet peuvent être dans des dossiers, sur trois niveaux au plus : paquets en Java, Models/ et Services/ en C#, modules en Python et JavaScript, en-têtes en C et C++. L\'étudiant écrit le dossier dans le nom du fichier, par exemple models/Shape.java, et une archive ZIP déposée garde ses dossiers. Le programme principal n\'est jamais dans un dossier. Les dossiers demandent le CodeLab runner 0.46 et ne fonctionnent pas avec Jobe.';
$string['input'] = 'Entrée du programme';
$string['lang'] = 'Langage de programmation';
$string['lang_help'] = 'Le langage des projets de ce devoir. Le langage d\'un projet déjà remis ne change pas si vous le modifiez ici.';
$string['mainfile'] = 'Programme principal';
$string['maxfiles'] = 'Nombre maximal de fichiers';
$string['maxfiles_help'] = 'Le nombre maximal de fichiers d\'un projet, de 1 à 15 ; un CodeLab runner plus ancien en autorise 6. Les fichiers font ensemble 384 Ko au plus. Le premier fichier est le programme principal. Les noms de fichiers ont des lettres, des chiffres et des tirets bas, avec une extension. Les dossiers ont leur propre réglage, si le serveur les prend en charge.';
$string['noassist'] = 'Sans aide à la saisie';
$string['noassist_help'] = 'Désactive l\'autocomplétion, les indications et les corrections rapides dans l\'éditeur, comme pour un examen.';
$string['pluginname'] = 'Projet CodeLab';
$string['privacy:comments'] = 'Commentaires de l\'enseignant';
$string['privacy:metadata:assignmentid'] = 'Identifiant du devoir';
$string['privacy:metadata:commentfile'] = 'Le fichier du projet sur lequel porte le commentaire.';
$string['privacy:metadata:commentline'] = 'La ligne du fichier sur laquelle porte le commentaire.';
$string['privacy:metadata:commentpurpose'] = 'Enregistre les commentaires d\'un enseignant sur les lignes d\'un projet.';
$string['privacy:metadata:commenttext'] = 'Le texte du commentaire.';
$string['privacy:metadata:commenttime'] = 'La date d\'écriture du commentaire.';
$string['privacy:metadata:commentuser'] = 'L\'enseignant qui a écrit le commentaire.';
$string['privacy:metadata:countpurpose'] = 'Le nombre de fichiers du projet.';
$string['privacy:metadata:filepurpose'] = 'Les fichiers du projet de l\'étudiant.';
$string['privacy:metadata:langpurpose'] = 'Le langage de programmation du projet.';
$string['privacy:metadata:submissionpurpose'] = 'L\'identifiant de la remise qui relie le projet à la remise de l\'étudiant.';
$string['privacy:metadata:tablepurpose'] = 'Enregistre la description du projet de chaque remise.';
$string['privacy:metadata:testpurpose'] = 'Le résultat de la dernière vérification des tests du projet.';
$string['privacy:path'] = 'Projet';
$string['renamefile'] = 'Renommer';
$string['rerunnone'] = 'Il n\'y a rien à exécuter : le devoir n\'a pas de tests ou l\'étudiant n\'a pas de fichiers enregistrés.';
$string['reruntests'] = 'Relancer les tests';
$string['reruntoomany'] = 'Le projet a 15 fichiers. Avec un fichier de tests, un projet peut en avoir 14 au plus, donc les tests ne peuvent pas être exécutés.';
$string['run'] = 'Exécuter';
$string['setmain'] = 'Définir comme principal';
$string['setup'] = 'Préparation de la base de données (SQL)';
$string['setup_help'] = 'Pour le langage MySQL : les instructions qui créent les tables et les lignes sur lesquelles s\'exécute la requête de l\'étudiant, par exemple CREATE TABLE et INSERT. Elles s\'exécutent avant la requête, chaque fois sur une base neuve. Le bouton Exécuter des étudiants utilise la même préparation, elle est donc envoyée à leur navigateur : n\'y mettez rien de secret. Un test contient alors du SQL qui s\'exécute après la requête de l\'étudiant (par exemple un SELECT qui vérifie une table) et la sortie attendue de toute l\'exécution ; laissez l\'entrée du test vide pour vérifier seulement la sortie de la requête. Les lignes viennent dans l\'ordre donné par la requête.';
$string['showresults'] = 'Les étudiants voient le résultat des tests';
$string['showresults_help'] = 'Si cette option est cochée, l\'étudiant qui vérifie les tests voit combien ont réussi. Les tests eux-mêmes ne sont jamais montrés. L\'enseignant voit toujours le résultat pour les fichiers enregistrés.';
$string['similarity'] = 'Projets similaires';
$string['similarityback'] = 'Retour aux projets similaires';
$string['similaritycolumn'] = 'Similarité';
$string['similaritycompare'] = 'Comparer';
$string['similaritycompared'] = 'Projets comparés : {$a}.';
$string['similarityfirst'] = 'Premier projet';
$string['similaritylevel'] = 'Similarité minimale';
$string['similaritylimited'] = 'Voici les {$a->shown} paires les plus similaires sur {$a->found}. Choisissez une similarité plus élevée pour voir moins de paires.';
$string['similaritymarked'] = 'Les parties qui correspondent sont marquées et portent le même numéro des deux côtés.';
$string['similaritynone'] = 'Aucun couple de projets n\'est similaire à au moins {$a}%.';
$string['similaritynoparts'] = 'Aucune fonction ni classe ne correspond en entier.';
$string['similaritynote'] = 'Les projets sont comparés d\'après la structure du code : les espaces, les commentaires, les noms des variables et des fonctions, l\'ordre des fonctions et les fichiers de départ ne comptent pas. Rien n\'est envoyé hors de ce site. Un code similaire n\'est pas une preuve de copie, surtout pour des exercices courts : regardez les deux projets et parlez aux étudiants avant de décider.';
$string['similaritypart'] = 'Partie {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Parties qui correspondent';
$string['similarityscore'] = 'Similarité : {$a}%';
$string['similaritysecond'] = 'Second projet';
$string['similarityshort'] = 'Projets avec trop peu de code propre pour être comparés : {$a}.';
$string['similaritywhere'] = '{$a->file}, lignes {$a->from}-{$a->to}';
$string['starter'] = 'Fichiers de départ';
$string['starter_help'] = 'Les fichiers avec lesquels commence chaque nouveau projet, par exemple un programme avec des parties à compléter. Un étudiant qui ne change rien n\'a rien remis. Laissez vide pour un programme principal vide.';
$string['starterchanges'] = 'Changements dans les fichiers de départ';
$string['starterchangesnote'] = 'Par rapport aux fichiers de départ tels qu\'ils sont maintenant dans les réglages du devoir : - est une ligne supprimée par l\'étudiant, + est une ligne ajoutée par l\'étudiant.';
$string['starterstatechanged'] = 'modifié';
$string['starterstatedeleted'] = 'supprimé';
$string['starterstatenew'] = 'nouveau';
$string['starterstatesame'] = 'inchangé';
$string['stepmain'] = 'Pas à pas et les points d\'arrêt ne s\'arrêtent que dans le programme principal ; les autres fichiers s\'exécutent sans arrêt.';
$string['summary'] = '{$a->files} fichier(s), {$a->size}, {$a->lang}';
$string['testendmemory'] = 'la mémoire a manqué';
$string['testendoutput'] = 'le programme a trop affiché';
$string['testendstop'] = 'le programme s\'est arrêté avant la fin du test';
$string['testendtime'] = 'le temps est écoulé';
$string['testerrorn'] = 'Test {$a} : le programme ne s\'est pas terminé (erreur, temps ou mémoire)';
$string['testfailedn'] = 'Test {$a} : sortie incorrecte';
$string['testfile'] = 'Fichier de tests';
$string['testfile_help'] = 'Des tests unitaires qui appellent les fonctions et les classes du projet. Le serveur les exécute avec les fichiers de l\'étudiant ; chaque test compte autant qu\'un test ci-dessus. Jusqu\'à 20 tests, pour Python, JavaScript, Java, C#, C et C++.

* Python : des fonctions dont le nom commence par test_, par exemple <code>def test_add(): assert_eq(add(2, 3), 5)</code>, après <code>from main import add</code>. Un simple assert fonctionne aussi.
* JavaScript : <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, après <code>const {add} = require("./main.js");</code>. L\'étudiant doit exporter les fonctions avec module.exports.
* Java : seulement des méthodes et des imports, sans classe, par exemple <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C# : seulement des méthodes et des lignes using, sans classe, par exemple <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C et C++ : <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, après un #include d\'un en-tête de l\'étudiant ou une déclaration.

Autres vérifications : assert_true, assert_false, assert_ne et assert_near (assertTrue, AssertTrue, ASSERT_TRUE dans les autres langages). La valeur du programme vient d\'abord, puis la valeur attendue.

Avec un fichier de tests, un projet a au plus 14 fichiers (5 avec un CodeLab runner plus ancien). Donnez aux étudiants les noms exacts des fichiers, des classes et des fonctions. Le fichier de tests n\'est jamais envoyé au navigateur d\'un étudiant, mais le code de l\'étudiant s\'exécute avec les tests ; la note d\'après les tests ne protège donc pas d\'une fraude délibérée : regardez aussi le code.';
$string['testfileproblem'] = 'Les tests de l\'enseignant n\'ont pas pu démarrer avec votre projet. Vérifiez qu\'il n\'a pas d\'erreurs et que les noms des fichiers, des classes, des fonctions et des paramètres sont ceux du devoir.';
$string['testnotrun'] = 'non exécuté, car des tests précédents ont arrêté le programme';
$string['testpassedn'] = 'Test {$a} : réussi';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Les tests que le serveur exécute sur le projet d\'un étudiant. Écrivez l\'entrée du programme, une ligne avec trois signes égal === et la sortie attendue. Mettez une ligne avec trois tirets --- entre les tests, 10 tests au plus. Un test peut commencer par une ligne args: suivie des arguments de la ligne de commande séparés par des espaces (les guillemets doubles gardent les espaces dans un argument), par exemple args: 3 "hello world" ; 16 arguments au plus. L\'entrée et la sortie attendue restent sur le serveur. Les espaces en fin de ligne et les lignes vides à la fin ne comptent pas.';
$string['testsbusy'] = 'Le serveur ne peut pas exécuter les tests pour le moment. Réessayez dans une minute.';
$string['testsdone'] = 'Les tests ont été exécutés sur vos fichiers. Enregistrez et remettez le projet.';
$string['testsnofolders'] = 'Le serveur ne peut pas exécuter les tests, car il n\'accepte pas les fichiers dans des dossiers.';
$string['testsnone'] = 'Ce devoir n\'a pas de tests.';
$string['testsof'] = 'Tests : {$a->passed} réussis sur {$a->total}';
$string['testsshown'] = '{$a->passed} tests réussis sur {$a->total}.';
$string['testunitfailedn'] = 'Test {$a} : échoué';
$string['zipconfirm'] = 'Les fichiers de l\'archive remplacent tous les fichiers de l\'éditeur. Continuer ?';
$string['zipdownload'] = 'Télécharger le ZIP';
$string['zipfolders'] = 'Les fichiers ne sont pas placés dans des dossiers, donc les dossiers de l\'archive ont été laissés de côté : vérifiez les imports et les noms des paquets.';
$string['ziploaded'] = 'Chargé depuis l\'archive : {$a}. Enregistrez les modifications pour garder les fichiers.';
$string['zipmainmoved'] = 'Le programme principal était dans un dossier ({$a}) et se trouve maintenant en dehors : vérifiez ses imports.';
$string['zipproject'] = 'Projet en archive ZIP';
$string['zipreplace'] = 'Remplacer les fichiers';
$string['zipskipped'] = 'Non chargés (fichiers de projet d\'un IDE, noms non autorisés, fichiers binaires ou de plus de 64 Ko) : {$a}.';
$string['zipupload'] = 'Déposer un ZIP';
