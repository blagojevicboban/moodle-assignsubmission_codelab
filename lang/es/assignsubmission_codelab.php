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
 * Strings for component 'assignsubmission_codelab', language 'es' (Spanish).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Añadir archivo';
$string['allowrun'] = 'Los estudiantes pueden ejecutar el programa';
$string['autograde'] = 'Calificación según las pruebas';
$string['autograde_help'] = 'Si se marca, la calificación es la parte de las pruebas que supera el proyecto, multiplicada por la calificación máxima. El servidor ejecuta las pruebas cuando el estudiante entrega el proyecto (un borrador no se califica). Una calificación puesta por un profesor nunca se cambia. Necesita pruebas y una calificación de tipo Puntuación.';
$string['changefiles'] = 'Cambiar los archivos del proyecto';
$string['checktests'] = 'Comprobar las pruebas';
$string['commentadd'] = 'Añadir comentario';
$string['commentdelete'] = 'Eliminar comentario';
$string['commentdeleteconfirm'] = '¿Eliminar este comentario?';
$string['commentlabel'] = 'Comentario sobre la línea {$a}';
$string['commentline'] = 'Comentar esta línea';
$string['commentoldline'] = 'Esta línea ya no está en el archivo.';
$string['commentpick'] = 'Haga clic a la izquierda de los números de línea (o pulse Alt+M en el código) para elegir la línea y luego escriba el comentario.';
$string['commentscount'] = '{$a} comentario(s) del profesor sobre el código';
$string['commentsnone'] = 'Todavía no hay comentarios.';
$string['commentstitle'] = 'Comentarios sobre el código';
$string['commentwhere'] = '{$a->file}, línea {$a->line}';
$string['confirmdelete'] = '¿Eliminar el archivo {$a}? Los demás archivos se quedan.';
$string['default'] = 'Activado por defecto';
$string['default_help'] = 'Si se activa, este método de entrega estará activado por defecto en todas las tareas nuevas.';
$string['deletefile'] = 'Eliminar archivo';
$string['editorlabel'] = 'Código del archivo';
$string['enabled'] = 'Proyecto CodeLab';
$string['enabled_help'] = 'Si se activa, los estudiantes escriben y entregan un proyecto de hasta 15 archivos en un lenguaje de programación, en el editor de código de CodeLab.';
$string['errorbinary'] = 'Solo se pueden entregar archivos de texto.';
$string['errorcommentempty'] = 'El comentario está vacío.';
$string['errorcommentline'] = 'El comentario necesita un archivo del proyecto y una de sus líneas.';
$string['errorcommenttoolong'] = 'Un comentario tiene como máximo {$a} caracteres.';
$string['errorcommenttoomany'] = 'Una entrega tiene como máximo {$a} comentarios.';
$string['errorfolders'] = 'Esta tarea no tiene carpetas: escriba solo el nombre del archivo.';
$string['errorinvalid'] = 'No se pudieron leer los archivos del proyecto.';
$string['errormainfolder'] = 'El programa principal no puede estar en una carpeta.';
$string['errorname'] = 'Un nombre de archivo no está permitido o se usa dos veces. Use letras, cifras y guiones bajos con una extensión, por ejemplo main.py.';
$string['errornametaken'] = 'Ya existe un archivo con este nombre.';
$string['errornosubmission'] = 'El estudiante no tiene ninguna entrega.';
$string['errorpath'] = 'El nombre no está permitido. Use letras sin acentos, cifras y guiones bajos con una extensión, y hasta tres carpetas delante, por ejemplo models/Shape.java. Una carpeta no puede llamarse prog ni tener el nombre de un archivo.';
$string['errorsqlargs'] = 'Las pruebas de una tarea de SQL no tienen argumentos: quite las líneas args:.';
$string['errortestfilelarge'] = 'El archivo de pruebas es demasiado grande: como máximo 48 KB.';
$string['errortestfilemany'] = 'El archivo de pruebas tiene más de 20 pruebas.';
$string['errortestfilenone'] = 'No se encontró ninguna prueba en el archivo de pruebas. La ayuda explica cómo se escribe una prueba en este lenguaje; en Java y C# escriba solo los métodos, sin una clase alrededor.';
$string['errortestfilesame'] = 'Dos pruebas del archivo de pruebas tienen el mismo nombre.';
$string['errortests'] = 'Las pruebas no están bien escritas: cada prueba necesita una entrada, una línea === y la salida esperada, con una línea --- entre las pruebas; la entrada y la salida tienen como máximo 4 KB.';
$string['errortoolarge'] = 'Un archivo supera los 64 KB.';
$string['errortoomany'] = 'El proyecto tiene más archivos de los que permite esta tarea.';
$string['errortoomanytests'] = 'Hay más de 10 pruebas.';
$string['errortotal'] = 'Todos los archivos juntos superan los 384 KB.';
$string['errorziplarge'] = 'El archivo comprimido supera los 20 MB. No incluya las carpetas que crea el IDE.';
$string['errorzipnofiles'] = 'El archivo comprimido no tiene archivos de texto que puedan formar parte del proyecto.';
$string['errorzippassword'] = 'El archivo comprimido está protegido con una contraseña. Cree uno sin contraseña.';
$string['errorzipread'] = 'No se pudo leer el archivo comprimido. Elija un archivo ZIP.';
$string['errorzipsamename'] = 'El archivo comprimido tiene más de un archivo llamado {$a}. Los archivos no se colocan en carpetas, así que cada nombre solo se puede usar una vez.';
$string['errorzipsamepath'] = 'El archivo comprimido tiene más de un archivo que en el proyecto sería {$a}.';
$string['errorziptoomany'] = 'El archivo comprimido tiene {$a->count} archivos, pero esta tarea permite {$a->max}. No se ha cambiado nada.';
$string['filename'] = 'Nombre del archivo';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Archivos del proyecto';
$string['folders'] = 'Permitir carpetas';
$string['folders_help'] = 'Si se marca, los archivos de un proyecto pueden estar en carpetas, hasta tres niveles: paquetes en Java, Models/ y Services/ en C#, módulos en Python y JavaScript, cabeceras en C y C++. El estudiante escribe la carpeta en el nombre del archivo, por ejemplo models/Shape.java, y un ZIP subido conserva sus carpetas. El programa principal nunca está en una carpeta. Las carpetas necesitan CodeLab runner 0.46 y no funcionan con Jobe.';
$string['input'] = 'Entrada del programa';
$string['lang'] = 'Lenguaje de programación';
$string['lang_help'] = 'El lenguaje de los proyectos de esta tarea. El lenguaje de un proyecto ya entregado no cambia cuando lo cambia aquí.';
$string['mainfile'] = 'Programa principal';
$string['maxfiles'] = 'Número máximo de archivos';
$string['maxfiles_help'] = 'El máximo de archivos que puede tener un proyecto, de 1 a 15; un CodeLab runner más antiguo permite 6. Los archivos juntos tienen como máximo 384 KB. El primer archivo es el programa principal. Los nombres de los archivos tienen letras, cifras y guiones bajos, con una extensión. Las carpetas tienen su propio ajuste, si el servidor las admite.';
$string['noassist'] = 'Sin ayuda de escritura';
$string['noassist_help'] = 'Desactiva el autocompletado, las pistas y las correcciones rápidas en el editor, como en un examen.';
$string['pluginname'] = 'Proyecto CodeLab';
$string['privacy:comments'] = 'Comentarios del profesor';
$string['privacy:metadata:assignmentid'] = 'ID de la tarea';
$string['privacy:metadata:commentfile'] = 'El archivo del proyecto al que se refiere el comentario.';
$string['privacy:metadata:commentline'] = 'La línea del archivo a la que se refiere el comentario.';
$string['privacy:metadata:commentpurpose'] = 'Guarda los comentarios de un profesor sobre las líneas de un proyecto.';
$string['privacy:metadata:commenttext'] = 'El texto del comentario.';
$string['privacy:metadata:commenttime'] = 'Cuándo se escribió el comentario.';
$string['privacy:metadata:commentuser'] = 'El profesor que escribió el comentario.';
$string['privacy:metadata:countpurpose'] = 'El número de archivos del proyecto.';
$string['privacy:metadata:filepurpose'] = 'Los archivos del proyecto del estudiante.';
$string['privacy:metadata:langpurpose'] = 'El lenguaje de programación del proyecto.';
$string['privacy:metadata:submissionpurpose'] = 'El ID de la entrega que une el proyecto con la entrega del estudiante.';
$string['privacy:metadata:tablepurpose'] = 'Guarda la descripción del proyecto de cada entrega.';
$string['privacy:metadata:testpurpose'] = 'El resultado de la última comprobación de las pruebas del proyecto.';
$string['privacy:path'] = 'Proyecto';
$string['renamefile'] = 'Cambiar nombre';
$string['rerunnone'] = 'No hay nada que ejecutar: la tarea no tiene pruebas o el estudiante no tiene archivos guardados.';
$string['reruntests'] = 'Ejecutar las pruebas otra vez';
$string['reruntoomany'] = 'El proyecto tiene 15 archivos. Con un archivo de pruebas un proyecto puede tener como máximo 14, así que las pruebas no se pueden ejecutar.';
$string['run'] = 'Ejecutar';
$string['setmain'] = 'Hacer principal';
$string['setup'] = 'Preparación de la base de datos (SQL)';
$string['setup_help'] = 'Para el lenguaje MySQL: las instrucciones que crean las tablas y las filas sobre las que se ejecuta la consulta del estudiante, por ejemplo CREATE TABLE e INSERT. Se ejecutan antes de la consulta, cada vez en una base de datos nueva. El botón Ejecutar de los estudiantes usa la misma preparación, así que se envía a su navegador: no ponga secretos en ella. Una prueba contiene entonces SQL que se ejecuta después de la consulta del estudiante (por ejemplo un SELECT que comprueba una tabla) y la salida esperada de toda la ejecución; deje vacía la entrada de la prueba para comprobar solo la salida de la consulta. Las filas salen en el orden que da la consulta.';
$string['showresults'] = 'Los estudiantes ven el resultado de las pruebas';
$string['showresults_help'] = 'Si se marca, el estudiante que comprueba las pruebas ve cuántas se superaron. Las pruebas en sí nunca se muestran. El profesor siempre ve el resultado de los archivos guardados.';
$string['similarity'] = 'Proyectos similares';
$string['similarityback'] = 'Volver a los proyectos similares';
$string['similaritycolumn'] = 'Similitud';
$string['similaritycompare'] = 'Comparar';
$string['similaritycompared'] = 'Proyectos comparados: {$a}.';
$string['similarityfirst'] = 'Primer proyecto';
$string['similaritylevel'] = 'Similitud mínima';
$string['similaritylimited'] = 'Se muestran los {$a->shown} pares más similares de {$a->found}. Elija una similitud mayor para ver menos pares.';
$string['similaritymarked'] = 'Las partes que coinciden están marcadas y tienen el mismo número en ambos lados.';
$string['similaritynone'] = 'No hay dos proyectos con una similitud de al menos {$a}%.';
$string['similaritynoparts'] = 'Ninguna función ni clase coincide por completo.';
$string['similaritynote'] = 'Los proyectos se comparan por la estructura del código: los espacios, los comentarios, los nombres de variables y funciones, el orden de las funciones y los archivos iniciales no cuentan. No se envía nada fuera de este sitio. Un código similar no prueba que se haya copiado, menos aún en tareas cortas: mire los dos proyectos y hable con los estudiantes antes de decidir.';
$string['similaritypart'] = 'Parte {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Partes que coinciden';
$string['similarityscore'] = 'Similitud: {$a}%';
$string['similaritysecond'] = 'Segundo proyecto';
$string['similarityshort'] = 'Proyectos con muy poco código propio para compararlos: {$a}.';
$string['similaritywhere'] = '{$a->file}, líneas {$a->from}-{$a->to}';
$string['starter'] = 'Archivos iniciales';
$string['starter_help'] = 'Los archivos con los que empieza cada proyecto nuevo, por ejemplo un programa con partes que el estudiante debe completar. Un estudiante que no cambia nada no ha entregado nada. Déjelo vacío para un programa principal vacío.';
$string['starterchanges'] = 'Cambios en los archivos iniciales';
$string['starterchangesnote'] = 'En comparación con los archivos iniciales tal como están ahora en los ajustes de la tarea: - es una línea que el estudiante quitó, + es una línea que el estudiante añadió.';
$string['starterstatechanged'] = 'cambiado';
$string['starterstatedeleted'] = 'eliminado';
$string['starterstatenew'] = 'nuevo';
$string['starterstatesame'] = 'sin cambios';
$string['stepmain'] = 'Paso y los puntos de interrupción se detienen solo en el programa principal; los demás archivos se ejecutan sin parar.';
$string['summary'] = '{$a->files} archivo(s), {$a->size}, {$a->lang}';
$string['testendmemory'] = 'se agotó la memoria';
$string['testendoutput'] = 'el programa imprimió demasiado';
$string['testendstop'] = 'el programa se detuvo antes de que terminara la prueba';
$string['testendtime'] = 'se agotó el tiempo';
$string['testerrorn'] = 'Prueba {$a}: el programa no terminó (error, tiempo o memoria)';
$string['testfailedn'] = 'Prueba {$a}: salida incorrecta';
$string['testfile'] = 'Archivo de pruebas';
$string['testfile_help'] = 'Pruebas unitarias que llaman a las funciones y clases del proyecto. El servidor las ejecuta con los archivos del estudiante; cada prueba cuenta igual que una prueba de arriba. Hasta 20 pruebas, para Python, JavaScript, Java, C#, C y C++.

* Python: funciones cuyo nombre empieza por test_, por ejemplo <code>def test_add(): assert_eq(add(2, 3), 5)</code>, después de <code>from main import add</code>. Un assert sencillo también sirve.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, después de <code>const {add} = require("./main.js");</code>. El estudiante debe exportar las funciones con module.exports.
* Java: solo métodos e importaciones, sin clase, por ejemplo <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: solo métodos y líneas using, sin clase, por ejemplo <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C y C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, después de un #include de una cabecera del estudiante o de una declaración.

Otras comprobaciones: assert_true, assert_false, assert_ne y assert_near (assertTrue, AssertTrue, ASSERT_TRUE en los otros lenguajes). Primero va el valor del programa y después el esperado.

Con un archivo de pruebas, un proyecto tiene como máximo 14 archivos (5 con un CodeLab runner más antiguo). Diga a los estudiantes los nombres exactos de los archivos, las clases y las funciones. El archivo de pruebas nunca se envía al navegador de un estudiante, pero el código del estudiante se ejecuta junto con las pruebas, así que la calificación según las pruebas no protege de un engaño deliberado: mire también el código.';
$string['testfileproblem'] = 'Las pruebas del profesor no pudieron empezar con su proyecto. Compruebe que no tiene errores y que los nombres de los archivos, clases, funciones y parámetros son los de la tarea.';
$string['testnotrun'] = 'no se ejecutó, porque pruebas anteriores detuvieron el programa';
$string['testpassedn'] = 'Prueba {$a}: superada';
$string['tests'] = 'Pruebas';
$string['tests_help'] = 'Pruebas que el servidor ejecuta sobre el proyecto de un estudiante. Escriba la entrada del programa, una línea con tres signos igual === y la salida esperada. Ponga una línea con tres guiones --- entre las pruebas, hasta 10 pruebas. Una prueba puede empezar con una línea args: y los argumentos de la línea de órdenes separados por espacios (las comillas dobles conservan los espacios dentro de un argumento), por ejemplo args: 3 "hello world"; como máximo 16 argumentos. La entrada y la salida esperada se quedan en el servidor. Los espacios al final de las líneas y las líneas vacías al final no cuentan.';
$string['testsbusy'] = 'El servidor no puede ejecutar las pruebas ahora. Inténtelo de nuevo en un minuto.';
$string['testsdone'] = 'Las pruebas se ejecutaron con sus archivos. Guarde y entregue el proyecto.';
$string['testsnofolders'] = 'El servidor no puede ejecutar las pruebas, porque no admite archivos en carpetas.';
$string['testsnone'] = 'Esta tarea no tiene pruebas.';
$string['testsof'] = 'Pruebas: {$a->passed} de {$a->total} superadas';
$string['testsshown'] = 'Superadas {$a->passed} de {$a->total} pruebas.';
$string['testunitfailedn'] = 'Prueba {$a}: no superada';
$string['zipconfirm'] = 'Los archivos del ZIP sustituyen todos los archivos del editor. ¿Continuar?';
$string['zipdownload'] = 'Descargar ZIP';
$string['zipfolders'] = 'Los archivos no se colocan en carpetas, así que se omitieron las carpetas del ZIP: compruebe las importaciones y los nombres de los paquetes.';
$string['ziploaded'] = 'Cargado del ZIP: {$a}. Guarde los cambios para conservar los archivos.';
$string['zipmainmoved'] = 'El programa principal estaba en una carpeta ({$a}) y ahora está fuera de ella: compruebe sus importaciones.';
$string['zipproject'] = 'Proyecto como archivo ZIP';
$string['zipreplace'] = 'Sustituir archivos';
$string['zipskipped'] = 'No cargados (archivos de proyecto de un IDE, nombres no permitidos, archivos binarios o de más de 64 KB): {$a}.';
$string['zipupload'] = 'Subir ZIP';
