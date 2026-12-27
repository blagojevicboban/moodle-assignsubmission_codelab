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
 * Strings for component 'assignsubmission_codelab', language 'pt_br' (Portuguese - Brazil).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Adicionar arquivo';
$string['allowrun'] = 'Os alunos podem executar o programa';
$string['autograde'] = 'Nota pelos testes';
$string['autograde_help'] = 'Se marcado, a nota é a parcela dos testes em que o projeto passa, vezes a nota máxima. O servidor executa os testes quando o aluno envia o projeto (um rascunho não recebe nota). Uma nota dada por um professor nunca é alterada. Requer testes e uma nota do tipo Ponto.';
$string['changefiles'] = 'Alterar os arquivos do projeto';
$string['checktests'] = 'Verificar os testes';
$string['commentadd'] = 'Adicionar comentário';
$string['commentdelete'] = 'Excluir comentário';
$string['commentdeleteconfirm'] = 'Excluir este comentário?';
$string['commentlabel'] = 'Comentário na linha {$a}';
$string['commentline'] = 'Comentar esta linha';
$string['commentoldline'] = 'Esta linha não está mais no arquivo.';
$string['commentpick'] = 'Clique à esquerda dos números das linhas (ou pressione Alt+M no código) para escolher a linha e depois escreva o comentário.';
$string['commentscount'] = '{$a} comentário(s) do professor sobre o código';
$string['commentsnone'] = 'Ainda não há comentários.';
$string['commentstitle'] = 'Comentários sobre o código';
$string['commentwhere'] = '{$a->file}, linha {$a->line}';
$string['confirmdelete'] = 'Excluir o arquivo {$a}? Os outros arquivos ficam.';
$string['default'] = 'Ativado por padrão';
$string['default_help'] = 'Se definido, este método de envio será ativado por padrão em todas as novas tarefas.';
$string['deletefile'] = 'Excluir arquivo';
$string['editorlabel'] = 'Código do arquivo';
$string['enabled'] = 'Projeto CodeLab';
$string['enabled_help'] = 'Se ativado, os alunos escrevem e enviam um projeto com até 15 arquivos em uma linguagem de programação, no editor de código do CodeLab.';
$string['errorbinary'] = 'Só é possível enviar arquivos de texto.';
$string['errorcommentempty'] = 'O comentário está vazio.';
$string['errorcommentline'] = 'O comentário precisa de um arquivo do projeto e de uma linha dele.';
$string['errorcommenttoolong'] = 'Um comentário tem no máximo {$a} caracteres.';
$string['errorcommenttoomany'] = 'Um envio tem no máximo {$a} comentários.';
$string['errorfolders'] = 'Esta tarefa não tem pastas: escreva só o nome do arquivo.';
$string['errorinvalid'] = 'Não foi possível ler os arquivos do projeto.';
$string['errormainfolder'] = 'O programa principal não pode ficar em uma pasta.';
$string['errorname'] = 'Um nome de arquivo não é permitido ou foi usado duas vezes. Use letras, dígitos e sublinhados com uma extensão, por exemplo main.py.';
$string['errornametaken'] = 'Já existe um arquivo com este nome.';
$string['errornosubmission'] = 'O aluno não tem nenhum envio.';
$string['errorpath'] = 'O nome não é permitido. Use letras sem acento, dígitos e sublinhados com uma extensão, e até três pastas antes, por exemplo models/Shape.java. Uma pasta não pode se chamar prog nem ter o nome de um arquivo.';
$string['errorsqlargs'] = 'Os testes de uma tarefa de SQL não têm argumentos: remova as linhas args:.';
$string['errortestfilelarge'] = 'O arquivo de testes é grande demais: no máximo 48 KB.';
$string['errortestfilemany'] = 'O arquivo de testes tem mais de 20 testes.';
$string['errortestfilenone'] = 'Nenhum teste foi encontrado no arquivo de testes. A ajuda explica como se escreve um teste nesta linguagem; em Java e C#, escreva só os métodos, sem uma classe em volta.';
$string['errortestfilesame'] = 'Dois testes do arquivo de testes têm o mesmo nome.';
$string['errortests'] = 'Os testes não estão escritos corretamente: cada teste precisa de uma entrada, de uma linha === e da saída esperada, com uma linha --- entre os testes; a entrada e a saída têm no máximo 4 KB.';
$string['errortoolarge'] = 'Um arquivo tem mais de 64 KB.';
$string['errortoomany'] = 'O projeto tem mais arquivos do que esta tarefa permite.';
$string['errortoomanytests'] = 'Há mais de 10 testes.';
$string['errortotal'] = 'Todos os arquivos juntos têm mais de 384 KB.';
$string['errorziplarge'] = 'O arquivo ZIP tem mais de 20 MB. Deixe de fora as pastas criadas pela IDE.';
$string['errorzipnofiles'] = 'O ZIP não tem arquivos de texto que possam fazer parte do projeto.';
$string['errorzippassword'] = 'O ZIP está protegido por senha. Crie um sem senha.';
$string['errorzipread'] = 'Não foi possível ler o arquivo. Escolha um arquivo ZIP.';
$string['errorzipsamename'] = 'O ZIP tem mais de um arquivo chamado {$a}. Os arquivos não são colocados em pastas, por isso cada nome só pode ser usado uma vez.';
$string['errorzipsamepath'] = 'O ZIP tem mais de um arquivo que no projeto seria {$a}.';
$string['errorziptoomany'] = 'O ZIP tem {$a->count} arquivos, mas esta tarefa permite {$a->max}. Nada foi alterado.';
$string['filename'] = 'Nome do arquivo';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Arquivos do projeto';
$string['folders'] = 'Permitir pastas';
$string['folders_help'] = 'Se marcado, os arquivos de um projeto podem ficar em pastas, em até três níveis: pacotes em Java, Models/ e Services/ em C#, módulos em Python e JavaScript, cabeçalhos em C e C++. O aluno escreve a pasta no nome do arquivo, por exemplo models/Shape.java, e um ZIP enviado mantém suas pastas. O programa principal nunca fica em uma pasta. As pastas precisam do CodeLab runner 0.46 e não funcionam no Jobe.';
$string['input'] = 'Entrada do programa';
$string['lang'] = 'Linguagem de programação';
$string['lang_help'] = 'A linguagem dos projetos desta tarefa. A linguagem de um projeto já enviado não muda quando você a altera aqui.';
$string['mainfile'] = 'Programa principal';
$string['maxfiles'] = 'Número máximo de arquivos';
$string['maxfiles_help'] = 'O máximo de arquivos que um projeto pode ter, de 1 a 15; um CodeLab runner mais antigo permite 6. Os arquivos juntos têm no máximo 384 KB. O primeiro arquivo é o programa principal. Os nomes dos arquivos têm letras, dígitos e sublinhados, com uma extensão. As pastas têm uma configuração própria, quando o servidor as aceita.';
$string['noassist'] = 'Sem ajuda de digitação';
$string['noassist_help'] = 'Desativa o preenchimento automático, as dicas e as correções rápidas no editor, como em uma prova.';
$string['pluginname'] = 'Projeto CodeLab';
$string['privacy:comments'] = 'Comentários do professor';
$string['privacy:metadata:assignmentid'] = 'ID da tarefa';
$string['privacy:metadata:commentfile'] = 'O arquivo do projeto a que o comentário se refere.';
$string['privacy:metadata:commentline'] = 'A linha do arquivo a que o comentário se refere.';
$string['privacy:metadata:commentpurpose'] = 'Armazena os comentários de um professor nas linhas de um projeto.';
$string['privacy:metadata:commenttext'] = 'O texto do comentário.';
$string['privacy:metadata:commenttime'] = 'Quando o comentário foi escrito.';
$string['privacy:metadata:commentuser'] = 'O professor que escreveu o comentário.';
$string['privacy:metadata:countpurpose'] = 'O número de arquivos do projeto.';
$string['privacy:metadata:filepurpose'] = 'Os arquivos do projeto do aluno.';
$string['privacy:metadata:langpurpose'] = 'A linguagem de programação do projeto.';
$string['privacy:metadata:submissionpurpose'] = 'O ID do envio que liga o projeto ao envio do aluno.';
$string['privacy:metadata:tablepurpose'] = 'Armazena a descrição do projeto de cada envio.';
$string['privacy:metadata:testpurpose'] = 'O resultado da última verificação dos testes do projeto.';
$string['privacy:path'] = 'Projeto';
$string['renamefile'] = 'Renomear';
$string['rerunnone'] = 'Não há nada para executar: a tarefa não tem testes ou o aluno não tem arquivos salvos.';
$string['reruntests'] = 'Executar os testes de novo';
$string['reruntoomany'] = 'O projeto tem 15 arquivos. Com um arquivo de testes, um projeto pode ter no máximo 14, por isso os testes não podem ser executados.';
$string['run'] = 'Executar';
$string['setmain'] = 'Tornar principal';
$string['setup'] = 'Preparação do banco de dados (SQL)';
$string['setup_help'] = 'Para a linguagem MySQL: os comandos que criam as tabelas e as linhas sobre as quais a consulta do aluno é executada, por exemplo CREATE TABLE e INSERT. Eles são executados antes da consulta, sempre em um banco de dados novo. O botão Executar dos alunos usa a mesma preparação, então ela é enviada ao navegador deles: não coloque segredos nela. Um teste contém então SQL executado depois da consulta do aluno (por exemplo um SELECT que verifica uma tabela) e a saída esperada de toda a execução; deixe a entrada do teste vazia para verificar só a saída da consulta. As linhas vêm na ordem que a consulta dá.';
$string['showresults'] = 'Os alunos veem o resultado dos testes';
$string['showresults_help'] = 'Se marcado, o aluno que verifica os testes vê em quantos passou. Os testes em si nunca são mostrados. O professor sempre vê o resultado dos arquivos salvos.';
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
$string['similaritynote'] = 'Os projetos são comparados pela estrutura do código: espaços, comentários, nomes de variáveis e funções, a ordem das funções e os arquivos iniciais não contam. Nada é enviado para fora deste site. Código semelhante não é prova de cópia, principalmente em tarefas curtas: olhe os dois projetos e converse com os alunos antes de decidir.';
$string['similaritypart'] = 'Parte {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'Partes que coincidem';
$string['similarityscore'] = 'Semelhança: {$a}%';
$string['similaritysecond'] = 'Segundo projeto';
$string['similarityshort'] = 'Projetos com muito pouco código próprio para comparar: {$a}.';
$string['similaritywhere'] = '{$a->file}, linhas {$a->from}-{$a->to}';
$string['starter'] = 'Arquivos iniciais';
$string['starter_help'] = 'Os arquivos com que cada projeto novo começa, por exemplo um programa com partes que o aluno deve completar. Um aluno que não altera nada não enviou nada. Deixe vazio para um programa principal vazio.';
$string['starterchanges'] = 'Alterações nos arquivos iniciais';
$string['starterchangesnote'] = 'Em comparação com os arquivos iniciais como estão agora nas configurações da tarefa: - é uma linha que o aluno removeu, + é uma linha que o aluno adicionou.';
$string['starterstatechanged'] = 'alterado';
$string['starterstatedeleted'] = 'excluído';
$string['starterstatenew'] = 'novo';
$string['starterstatesame'] = 'sem alterações';
$string['stepmain'] = 'Passo e os pontos de interrupção param só no programa principal; os outros arquivos são executados sem parar.';
$string['summary'] = '{$a->files} arquivo(s), {$a->size}, {$a->lang}';
$string['testendmemory'] = 'a memória acabou';
$string['testendoutput'] = 'o programa imprimiu demais';
$string['testendstop'] = 'o programa parou antes do fim do teste';
$string['testendtime'] = 'o tempo acabou';
$string['testerrorn'] = 'Teste {$a}: o programa não terminou (erro, tempo ou memória)';
$string['testfailedn'] = 'Teste {$a}: saída errada';
$string['testfile'] = 'Arquivo de testes';
$string['testfile_help'] = 'Testes unitários que chamam as funções e classes do projeto. O servidor os executa com os arquivos do aluno; cada teste vale o mesmo que um teste acima. Até 20 testes, para Python, JavaScript, Java, C#, C e C++.

* Python: funções cujo nome começa com test_, por exemplo <code>def test_add(): assert_eq(add(2, 3), 5)</code>, depois de <code>from main import add</code>. Um assert simples também funciona.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, depois de <code>const {add} = require("./main.js");</code>. O aluno deve exportar as funções com module.exports.
* Java: só métodos e imports, sem classe, por exemplo <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: só métodos e linhas using, sem classe, por exemplo <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C e C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, depois de um #include de um cabeçalho do aluno ou de uma declaração.

Outras verificações: assert_true, assert_false, assert_ne e assert_near (assertTrue, AssertTrue, ASSERT_TRUE nas outras linguagens). Primeiro vem o valor do programa, depois o esperado.

Com um arquivo de testes, um projeto tem no máximo 14 arquivos (5 com um CodeLab runner mais antigo). Informe aos alunos os nomes exatos de arquivos, classes e funções. O arquivo de testes nunca é enviado ao navegador de um aluno, mas o código do aluno é executado junto com os testes, então a nota pelos testes não protege contra fraude deliberada: olhe também o código.';
$string['testfileproblem'] = 'Os testes do professor não puderam começar com o seu projeto. Verifique se ele não tem erros e se os nomes de arquivos, classes, funções e parâmetros são os da tarefa.';
$string['testnotrun'] = 'não executado, porque testes anteriores pararam o programa';
$string['testpassedn'] = 'Teste {$a}: passou';
$string['tests'] = 'Testes';
$string['tests_help'] = 'Testes que o servidor executa no projeto de um aluno. Escreva a entrada do programa, uma linha com três sinais de igual === e a saída esperada. Coloque uma linha com três hifens --- entre os testes, até 10 testes. Um teste pode começar com uma linha args: e os argumentos da linha de comando separados por espaços (aspas duplas mantêm os espaços dentro de um argumento), por exemplo args: 3 "hello world"; no máximo 16 argumentos. A entrada e a saída esperada ficam no servidor. Espaços no fim das linhas e linhas vazias no final não contam.';
$string['testsbusy'] = 'O servidor não pode executar os testes agora. Tente de novo em um minuto.';
$string['testsdone'] = 'Os testes foram executados com os seus arquivos. Salve e envie o projeto.';
$string['testsnofolders'] = 'O servidor não pode executar os testes, porque não aceita arquivos em pastas.';
$string['testsnone'] = 'Esta tarefa não tem testes.';
$string['testsof'] = 'Testes: passou em {$a->passed} de {$a->total}';
$string['testsshown'] = 'Passou em {$a->passed} de {$a->total} testes.';
$string['testunitfailedn'] = 'Teste {$a}: falhou';
$string['zipconfirm'] = 'Os arquivos do ZIP substituem todos os arquivos no editor. Continuar?';
$string['zipdownload'] = 'Baixar ZIP';
$string['zipfolders'] = 'Os arquivos não são colocados em pastas, por isso as pastas do ZIP foram deixadas de fora: verifique os imports e os nomes dos pacotes.';
$string['ziploaded'] = 'Carregado do ZIP: {$a}. Salve as alterações para manter os arquivos.';
$string['zipmainmoved'] = 'O programa principal estava em uma pasta ({$a}) e agora está fora dela: verifique seus imports.';
$string['zipproject'] = 'Projeto como arquivo ZIP';
$string['zipreplace'] = 'Substituir arquivos';
$string['zipskipped'] = 'Não carregados (arquivos de projeto de uma IDE, nomes não permitidos, arquivos binários ou com mais de 64 KB): {$a}.';
$string['zipupload'] = 'Enviar ZIP';
