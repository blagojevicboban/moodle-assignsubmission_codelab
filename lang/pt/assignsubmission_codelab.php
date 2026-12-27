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
 * Strings for component 'assignsubmission_codelab', language 'pt' (Portuguese).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Adicionar ficheiro';
$string['allowrun'] = 'Os alunos podem executar o programa';
$string['autograde'] = 'Avaliação pelos testes';
$string['autograde_help'] = 'Se estiver ativo, a nota é a parte dos testes em que o projeto passa, vezes a nota máxima. O servidor executa os testes quando o aluno submete o projeto (um rascunho não é avaliado). Uma nota dada por um professor nunca é alterada. Precisa de testes e de uma nota do tipo Pontuação.';
$string['changefiles'] = 'Alterar os ficheiros do projeto';
$string['checktests'] = 'Verificar os testes';
$string['commentadd'] = 'Adicionar comentário';
$string['commentdelete'] = 'Apagar comentário';
$string['commentdeleteconfirm'] = 'Apagar este comentário?';
$string['commentlabel'] = 'Comentário à linha {$a}';
$string['commentline'] = 'Comentar esta linha';
$string['commentoldline'] = 'Esta linha já não está no ficheiro.';
$string['commentpick'] = 'Clique à esquerda dos números das linhas (ou prima Alt+M no código) para escolher a linha e depois escreva o comentário.';
$string['commentscount'] = '{$a} comentário(s) do professor sobre o código';
$string['commentsnone'] = 'Ainda não há comentários.';
$string['commentstitle'] = 'Comentários sobre o código';
$string['commentwhere'] = '{$a->file}, linha {$a->line}';
$string['confirmdelete'] = 'Apagar o ficheiro {$a}? Os outros ficheiros ficam.';
$string['default'] = 'Ativo por predefinição';
$string['default_help'] = 'Se estiver definido, este método de submissão fica ativo por predefinição em todos os trabalhos novos.';
$string['deletefile'] = 'Apagar ficheiro';
$string['editorlabel'] = 'Código do ficheiro';
$string['enabled'] = 'Projeto CodeLab';
$string['enabled_help'] = 'Se estiver ativo, os alunos escrevem e submetem um projeto com até 15 ficheiros numa linguagem de programação, no editor de código CodeLab.';
$string['errorbinary'] = 'Só é possível submeter ficheiros de texto.';
$string['errorcommentempty'] = 'O comentário está vazio.';
$string['errorcommentline'] = 'O comentário precisa de um ficheiro do projeto e de uma linha dele.';
$string['errorcommenttoolong'] = 'Um comentário tem no máximo {$a} caracteres.';
$string['errorcommenttoomany'] = 'Uma submissão tem no máximo {$a} comentários.';
$string['errorfolders'] = 'Este trabalho não tem pastas: escreva só o nome do ficheiro.';
$string['errorinvalid'] = 'Não foi possível ler os ficheiros do projeto.';
$string['errormainfolder'] = 'O programa principal não pode estar numa pasta.';
$string['errorname'] = 'Um nome de ficheiro não é permitido ou é usado duas vezes. Use letras, algarismos e traços baixos com uma extensão, por exemplo main.py.';
$string['errornametaken'] = 'Já existe um ficheiro com este nome.';
$string['errornosubmission'] = 'O aluno não tem nenhuma submissão.';
$string['errorpath'] = 'O nome não é permitido. Use letras sem acentos, algarismos e traços baixos com uma extensão, e até três pastas antes, por exemplo models/Shape.java. Uma pasta não pode chamar-se prog nem ter o nome de um ficheiro.';
$string['errorsqlargs'] = 'Os testes de um trabalho de SQL não têm argumentos: retire as linhas args:.';
$string['errortestfilelarge'] = 'O ficheiro de testes é demasiado grande: no máximo 48 KB.';
$string['errortestfilemany'] = 'O ficheiro de testes tem mais de 20 testes.';
$string['errortestfilenone'] = 'Não foi encontrado nenhum teste no ficheiro de testes. A ajuda explica como se escreve um teste nesta linguagem; em Java e C# escreva só os métodos, sem uma classe à volta.';
$string['errortestfilesame'] = 'Dois testes do ficheiro de testes têm o mesmo nome.';
$string['errortests'] = 'Os testes não estão bem escritos: cada teste precisa de uma entrada, de uma linha === e da saída esperada, com uma linha --- entre os testes; a entrada e a saída têm no máximo 4 KB.';
$string['errortoolarge'] = 'Um ficheiro tem mais de 64 KB.';
$string['errortoomany'] = 'O projeto tem mais ficheiros do que este trabalho permite.';
$string['errortoomanytests'] = 'Há mais de 10 testes.';
$string['errortotal'] = 'Todos os ficheiros juntos têm mais de 384 KB.';
$string['errorziplarge'] = 'O arquivo tem mais de 20 MB. Deixe de fora as pastas criadas pelo IDE.';
$string['errorzipnofiles'] = 'O arquivo não tem ficheiros de texto que possam fazer parte do projeto.';
$string['errorzippassword'] = 'O arquivo está protegido por uma palavra-passe. Crie um sem palavra-passe.';
$string['errorzipread'] = 'Não foi possível ler o arquivo. Escolha um ficheiro ZIP.';
$string['errorzipsamename'] = 'O arquivo tem mais de um ficheiro chamado {$a}. Os ficheiros não são colocados em pastas, por isso cada nome só pode ser usado uma vez.';
$string['errorzipsamepath'] = 'O arquivo tem mais de um ficheiro que no projeto seria {$a}.';
$string['errorziptoomany'] = 'O arquivo tem {$a->count} ficheiros, mas este trabalho permite {$a->max}. Nada foi alterado.';
$string['filename'] = 'Nome do ficheiro';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Ficheiros do projeto';
$string['folders'] = 'Permitir pastas';
$string['folders_help'] = 'Se estiver ativo, os ficheiros de um projeto podem estar em pastas, até três níveis: pacotes em Java, Models/ e Services/ em C#, módulos em Python e JavaScript, cabeçalhos em C e C++. O aluno escreve a pasta no nome do ficheiro, por exemplo models/Shape.java, e um arquivo ZIP carregado mantém as suas pastas. O programa principal nunca está numa pasta. As pastas precisam do CodeLab runner 0.46 e não funcionam com o Jobe.';
$string['input'] = 'Entrada do programa';
$string['lang'] = 'Linguagem de programação';
$string['lang_help'] = 'A linguagem dos projetos deste trabalho. A linguagem de um projeto já submetido não muda quando a altera aqui.';
$string['mainfile'] = 'Programa principal';
$string['maxfiles'] = 'Número máximo de ficheiros';
$string['maxfiles_help'] = 'O máximo de ficheiros que um projeto pode ter, de 1 a 15; um CodeLab runner mais antigo permite 6. Os ficheiros juntos têm no máximo 384 KB. O primeiro ficheiro é o programa principal. Os nomes dos ficheiros têm letras, algarismos e traços baixos, com uma extensão. As pastas têm uma definição própria, quando o servidor as aceita.';
$string['noassist'] = 'Sem ajuda à escrita';
$string['noassist_help'] = 'Desativa o preenchimento automático, as sugestões e as correções rápidas no editor, como num exame.';
$string['pluginname'] = 'Projeto CodeLab';
$string['privacy:comments'] = 'Comentários do professor';
$string['privacy:metadata:assignmentid'] = 'ID do trabalho';
$string['privacy:metadata:commentfile'] = 'O ficheiro do projeto a que o comentário se refere.';
$string['privacy:metadata:commentline'] = 'A linha do ficheiro a que o comentário se refere.';
$string['privacy:metadata:commentpurpose'] = 'Guarda os comentários de um professor sobre as linhas de um projeto.';
$string['privacy:metadata:commenttext'] = 'O texto do comentário.';
$string['privacy:metadata:commenttime'] = 'Quando o comentário foi escrito.';
$string['privacy:metadata:commentuser'] = 'O professor que escreveu o comentário.';
$string['privacy:metadata:countpurpose'] = 'O número de ficheiros do projeto.';
$string['privacy:metadata:filepurpose'] = 'Os ficheiros do projeto do aluno.';
$string['privacy:metadata:langpurpose'] = 'A linguagem de programação do projeto.';
$string['privacy:metadata:submissionpurpose'] = 'O ID da submissão que liga o projeto à submissão do aluno.';
$string['privacy:metadata:tablepurpose'] = 'Guarda a descrição do projeto de cada submissão.';
$string['privacy:metadata:testpurpose'] = 'O resultado da última verificação dos testes do projeto.';
$string['privacy:path'] = 'Projeto';
$string['renamefile'] = 'Mudar o nome';
$string['rerunnone'] = 'Não há nada para executar: o trabalho não tem testes ou o aluno não tem ficheiros guardados.';
$string['reruntests'] = 'Executar os testes de novo';
$string['reruntoomany'] = 'O projeto tem 15 ficheiros. Com um ficheiro de testes, um projeto pode ter no máximo 14, por isso os testes não podem ser executados.';
$string['run'] = 'Executar';
$string['setmain'] = 'Tornar principal';
$string['setup'] = 'Preparação da base de dados (SQL)';
$string['setup_help'] = 'Para a linguagem MySQL: as instruções que criam as tabelas e as linhas sobre as quais a consulta do aluno é executada, por exemplo CREATE TABLE e INSERT. São executadas antes da consulta, sempre numa base de dados nova. O botão Executar dos alunos usa a mesma preparação, por isso ela é enviada para o navegador deles: não ponha lá segredos. Um teste contém então SQL que é executado depois da consulta do aluno (por exemplo um SELECT que verifica uma tabela) e a saída esperada de toda a execução; deixe a entrada do teste vazia para verificar só a saída da consulta. As linhas vêm pela ordem que a consulta dá.';
$string['showresults'] = 'Os alunos veem o resultado dos testes';
$string['showresults_help'] = 'Se estiver ativo, o aluno que verifica os testes vê em quantos passou. Os testes em si nunca são mostrados. O professor vê sempre o resultado dos ficheiros guardados.';
$string['similarity'] = 'Projetos semelhantes';
$string['similarityback'] = 'Voltar aos projetos semelhantes';
$string['similaritycolumn'] = 'Semelhança';
$string['similaritycompare'] = 'Comparar';
$string['similaritycompared'] = 'Projetos comparados: {$a}.';
$string['similarityfirst'] = 'Primeiro projeto';
$string['similaritylevel'] = 'Semelhança mínima';
$string['similaritylimited'] = 'São mostrados os {$a->shown} pares mais semelhantes de {$a->found}. Escolha uma semelhança maior para ver menos pares.';
$string['similaritymarked'] = 'As partes que coincidem estão marcadas e têm o mesmo número dos dois lados.';
$string['similaritynone'] = 'Não há dois projetos com semelhança de pelo menos {$a}%.';
$string['similaritynoparts'] = 'Nenhuma função ou classe coincide por inteiro.';
$string['similaritynote'] = 'Os projetos são comparados pela estrutura do código: os espaços, os comentários, os nomes de variáveis e funções, a ordem das funções e os ficheiros iniciais não contam. Nada é enviado para fora deste site. Código semelhante não prova que houve cópia, sobretudo em tarefas curtas: veja os dois projetos e fale com os alunos antes de decidir.';
$string['similaritypart'] = 'Parte {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Partes que coincidem';
$string['similarityscore'] = 'Semelhança: {$a}%';
$string['similaritysecond'] = 'Segundo projeto';
$string['similarityshort'] = 'Projetos com muito pouco código próprio para comparar: {$a}.';
$string['similaritywhere'] = '{$a->file}, linhas {$a->from}-{$a->to}';
$string['starter'] = 'Ficheiros iniciais';
$string['starter_help'] = 'Os ficheiros com que cada projeto novo começa, por exemplo um programa com partes que o aluno tem de completar. Um aluno que não altera nada não submeteu nada. Deixe vazio para um programa principal vazio.';
$string['starterchanges'] = 'Alterações nos ficheiros iniciais';
$string['starterchangesnote'] = 'Em comparação com os ficheiros iniciais como estão agora nas definições do trabalho: - é uma linha que o aluno retirou, + é uma linha que o aluno acrescentou.';
$string['starterstatechanged'] = 'alterado';
$string['starterstatedeleted'] = 'apagado';
$string['starterstatenew'] = 'novo';
$string['starterstatesame'] = 'sem alterações';
$string['stepmain'] = 'Passo e os pontos de paragem só param no programa principal; os outros ficheiros são executados sem parar.';
$string['summary'] = '{$a->files} ficheiro(s), {$a->size}, {$a->lang}';
$string['testendmemory'] = 'a memória esgotou-se';
$string['testendoutput'] = 'o programa escreveu demasiado';
$string['testendstop'] = 'o programa parou antes do fim do teste';
$string['testendtime'] = 'o tempo esgotou-se';
$string['testerrorn'] = 'Teste {$a}: o programa não terminou (erro, tempo ou memória)';
$string['testfailedn'] = 'Teste {$a}: saída errada';
$string['testfile'] = 'Ficheiro de testes';
$string['testfile_help'] = 'Testes unitários que chamam as funções e as classes do projeto. O servidor executa-os com os ficheiros do aluno; cada teste conta o mesmo que um teste acima. Até 20 testes, para Python, JavaScript, Java, C#, C e C++.

* Python: funções cujo nome começa por test_, por exemplo <code>def test_add(): assert_eq(add(2, 3), 5)</code>, depois de <code>from main import add</code>. Um assert simples também serve.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, depois de <code>const {add} = require("./main.js");</code>. O aluno tem de exportar as funções com module.exports.
* Java: só métodos e importações, sem classe, por exemplo <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: só métodos e linhas using, sem classe, por exemplo <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C e C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, depois de um #include de um cabeçalho do aluno ou de uma declaração.

Outras verificações: assert_true, assert_false, assert_ne e assert_near (assertTrue, AssertTrue, ASSERT_TRUE nas outras linguagens). Primeiro vem o valor do programa, depois o esperado.

Com um ficheiro de testes, um projeto tem no máximo 14 ficheiros (5 com um CodeLab runner mais antigo). Diga aos alunos os nomes exatos dos ficheiros, das classes e das funções. O ficheiro de testes nunca é enviado para o navegador de um aluno, mas o código do aluno é executado junto com os testes, por isso a avaliação pelos testes não protege de uma fraude deliberada: veja também o código.';
$string['testfileproblem'] = 'Os testes do professor não puderam começar com o seu projeto. Verifique que não tem erros e que os nomes dos ficheiros, classes, funções e parâmetros são os do trabalho.';
$string['testnotrun'] = 'não executado, porque testes anteriores pararam o programa';
$string['testpassedn'] = 'Teste {$a}: passou';
$string['tests'] = 'Testes';
$string['tests_help'] = 'Testes que o servidor executa no projeto de um aluno. Escreva a entrada do programa, uma linha com três sinais de igual === e a saída esperada. Ponha uma linha com três hífenes --- entre os testes, até 10 testes. Um teste pode começar com uma linha args: e os argumentos da linha de comandos separados por espaços (as aspas duplas mantêm os espaços dentro de um argumento), por exemplo args: 3 "hello world"; no máximo 16 argumentos. A entrada e a saída esperada ficam no servidor. Os espaços no fim das linhas e as linhas vazias no fim não contam.';
$string['testsbusy'] = 'O servidor não pode executar os testes agora. Tente de novo daqui a um minuto.';
$string['testsdone'] = 'Os testes foram executados com os seus ficheiros. Guarde e submeta o projeto.';
$string['testsnofolders'] = 'O servidor não pode executar os testes, porque não aceita ficheiros em pastas.';
$string['testsnone'] = 'Este trabalho não tem testes.';
$string['testsof'] = 'Testes: passou em {$a->passed} de {$a->total}';
$string['testsshown'] = 'Passou em {$a->passed} de {$a->total} testes.';
$string['testunitfailedn'] = 'Teste {$a}: falhou';
$string['zipconfirm'] = 'Os ficheiros do arquivo substituem todos os ficheiros no editor. Continuar?';
$string['zipdownload'] = 'Descarregar ZIP';
$string['zipfolders'] = 'Os ficheiros não são colocados em pastas, por isso as pastas do arquivo ficaram de fora: verifique as importações e os nomes dos pacotes.';
$string['ziploaded'] = 'Carregado do arquivo: {$a}. Guarde as alterações para manter os ficheiros.';
$string['zipmainmoved'] = 'O programa principal estava numa pasta ({$a}) e agora está fora dela: verifique as suas importações.';
$string['zipproject'] = 'Projeto como arquivo ZIP';
$string['zipreplace'] = 'Substituir ficheiros';
$string['zipskipped'] = 'Não carregados (ficheiros de projeto de um IDE, nomes não permitidos, ficheiros binários ou com mais de 64 KB): {$a}.';
$string['zipupload'] = 'Carregar ZIP';
