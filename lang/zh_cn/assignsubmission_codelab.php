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
 * Strings for component 'assignsubmission_codelab', language 'zh_cn' (Chinese - simplified).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = '添加文件';
$string['allowrun'] = '学生可以运行程序';
$string['autograde'] = '根据测试评分';
$string['autograde_help'] = '勾选后，成绩为项目通过的测试所占比例乘以最高分。学生提交项目时，服务器会运行测试（草稿不评分）。教师给出的成绩永远不会被更改。需要有测试，并且评分类型为“分数”。';
$string['changefiles'] = '更改项目文件';
$string['checktests'] = '检查测试';
$string['commentadd'] = '添加评论';
$string['commentdelete'] = '删除评论';
$string['commentdeleteconfirm'] = '删除这条评论？';
$string['commentlabel'] = '对第 {$a} 行的评论';
$string['commentline'] = '评论此行';
$string['commentoldline'] = '文件中已没有这一行。';
$string['commentpick'] = '点击行号左侧（或在代码中按 Alt+M）选择一行，然后写评论。';
$string['commentscount'] = '教师对代码的评论：{$a} 条';
$string['commentsnone'] = '还没有评论。';
$string['commentstitle'] = '代码评论';
$string['commentwhere'] = '{$a->file}，第 {$a->line} 行';
$string['confirmdelete'] = '删除文件 {$a}？其他文件会保留。';
$string['default'] = '默认启用';
$string['default_help'] = '设置后，所有新作业都会默认启用此提交方式。';
$string['deletefile'] = '删除文件';
$string['editorlabel'] = '文件的代码';
$string['enabled'] = 'CodeLab 项目';
$string['enabled_help'] = '启用后，学生在 CodeLab 代码编辑器中用一种编程语言编写并提交最多 15 个文件的项目。';
$string['errorbinary'] = '只能提交文本文件。';
$string['errorcommentempty'] = '评论为空。';
$string['errorcommentline'] = '评论需要对应项目中的一个文件和其中的一行。';
$string['errorcommenttoolong'] = '一条评论最多 {$a} 个字符。';
$string['errorcommenttoomany'] = '一次提交最多有 {$a} 条评论。';
$string['errorfolders'] = '此作业没有文件夹：只写文件名。';
$string['errorinvalid'] = '无法读取项目文件。';
$string['errormainfolder'] = '主程序不能放在文件夹中。';
$string['errorname'] = '有文件名不被允许或重复使用。请使用字母、数字和下划线，并带一个扩展名，例如 main.py。';
$string['errornametaken'] = '已有同名文件。';
$string['errornosubmission'] = '该学生没有提交。';
$string['errorpath'] = '不允许使用此名称。请使用字母、数字和下划线，并带一个扩展名，前面最多可有三层文件夹，例如 models/Shape.java。文件夹不能命名为 prog，也不能与文件同名。';
$string['errorsqlargs'] = 'SQL 作业的测试没有参数：请删除 args: 行。';
$string['errortestfilelarge'] = '测试文件太大：最多 48 KB。';
$string['errortestfilemany'] = '测试文件中的测试超过 20 个。';
$string['errortestfilenone'] = '在测试文件中没有找到测试。帮助中说明了如何用此语言编写测试；在 Java 和 C# 中只写方法，外面不要加类。';
$string['errortestfilesame'] = '测试文件中有两个测试同名。';
$string['errortests'] = '测试的写法不正确：每个测试需要输入、一行 === 和预期输出，测试之间用一行 --- 分隔；输入和输出各不超过 4 KB。';
$string['errortoolarge'] = '有文件超过 64 KB。';
$string['errortoomany'] = '项目的文件数超过了此作业允许的数量。';
$string['errortoomanytests'] = '测试超过 10 个。';
$string['errortotal'] = '所有文件合计超过 384 KB。';
$string['errorziplarge'] = '压缩包超过 20 MB。请去掉 IDE 生成的文件夹。';
$string['errorzipnofiles'] = '压缩包中没有可以作为项目一部分的文本文件。';
$string['errorzippassword'] = '压缩包受密码保护。请制作一个没有密码的压缩包。';
$string['errorzipread'] = '无法读取压缩包。请选择一个 ZIP 文件。';
$string['errorzipsamename'] = '压缩包中有多个名为 {$a} 的文件。文件不放入文件夹，因此每个名称只能使用一次。';
$string['errorzipsamepath'] = '压缩包中有多个文件在项目中都会成为 {$a}。';
$string['errorziptoomany'] = '压缩包中有 {$a->count} 个文件，但此作业允许 {$a->max} 个。没有做任何更改。';
$string['filename'] = '文件名';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = '项目文件';
$string['folders'] = '允许文件夹';
$string['folders_help'] = '勾选后，项目文件可以放在文件夹中，最多三层：Java 的包、C# 的 Models/ 和 Services/、Python 和 JavaScript 的模块、C 和 C++ 的头文件。学生在文件名中写出文件夹，例如 models/Shape.java；上传的 ZIP 压缩包会保留其文件夹。主程序始终不在文件夹中。文件夹需要 CodeLab runner 0.46，在 Jobe 上无法使用。';
$string['input'] = '程序输入';
$string['lang'] = '编程语言';
$string['lang_help'] = '此作业中项目的语言。在这里更改语言时，已提交项目的语言不会改变。';
$string['mainfile'] = '主程序';
$string['maxfiles'] = '最大文件数';
$string['maxfiles_help'] = '一个项目最多可有的文件数，从 1 到 15；较旧的 CodeLab runner 允许 6 个。所有文件合计最多 384 KB。第一个文件是主程序。文件名由字母、数字和下划线组成，并带一个扩展名。如果服务器支持文件夹，则有单独的设置。';
$string['noassist'] = '关闭输入辅助';
$string['noassist_help'] = '关闭编辑器中的补全、提示和快速修复，如同考试。';
$string['pluginname'] = 'CodeLab 项目';
$string['privacy:comments'] = '教师的评论';
$string['privacy:metadata:assignmentid'] = '作业 ID';
$string['privacy:metadata:commentfile'] = '评论所针对的项目文件。';
$string['privacy:metadata:commentline'] = '评论所针对的文件行。';
$string['privacy:metadata:commentpurpose'] = '存储教师对项目各行的评论。';
$string['privacy:metadata:commenttext'] = '评论的内容。';
$string['privacy:metadata:commenttime'] = '评论的编写时间。';
$string['privacy:metadata:commentuser'] = '编写评论的教师。';
$string['privacy:metadata:countpurpose'] = '项目的文件数。';
$string['privacy:metadata:filepurpose'] = '学生项目的文件。';
$string['privacy:metadata:langpurpose'] = '项目的编程语言。';
$string['privacy:metadata:submissionpurpose'] = '将项目与学生的提交关联起来的提交 ID。';
$string['privacy:metadata:tablepurpose'] = '存储每次提交的项目说明。';
$string['privacy:metadata:testpurpose'] = '最近一次检查项目测试的结果。';
$string['privacy:path'] = '项目';
$string['renamefile'] = '重命名';
$string['rerunnone'] = '没有可运行的内容：作业没有测试，或学生没有已保存的文件。';
$string['reruntests'] = '重新运行测试';
$string['reruntoomany'] = '项目有 15 个文件。有测试文件时，项目最多可有 14 个文件，因此无法运行测试。';
$string['run'] = '运行';
$string['setmain'] = '设为主程序';
$string['setup'] = '数据库准备 (SQL)';
$string['setup_help'] = '用于 MySQL 语言：创建学生查询所用的表和行的语句，例如 CREATE TABLE 和 INSERT。它们在查询之前执行，每次都使用全新的数据库。学生的“运行”使用同样的准备语句，因此这些语句会发送到学生的浏览器：不要在其中写入机密内容。此时，测试包含在学生查询之后执行的 SQL（例如检查某个表的 SELECT）以及整个运行的预期输出；如果只想检查查询的输出，请将测试输入留空。行的顺序由查询决定。';
$string['showresults'] = '学生可以看到测试结果';
$string['showresults_help'] = '勾选后，检查测试的学生可以看到通过了多少个。测试本身永远不会显示。教师始终可以看到已保存文件的结果。';
$string['similarity'] = '相似项目';
$string['similarityback'] = '返回相似项目';
$string['similaritycolumn'] = '相似度';
$string['similaritycompare'] = '比较';
$string['similaritycompared'] = '已比较的项目：{$a} 个。';
$string['similarityfirst'] = '第一个项目';
$string['similaritylevel'] = '最低相似度';
$string['similaritylimited'] = '显示 {$a->found} 对中最相似的 {$a->shown} 对。选择更高的相似度可以减少显示的对数。';
$string['similaritymarked'] = '匹配的部分已标出，两侧编号相同。';
$string['similaritynone'] = '没有相似度至少为 {$a}% 的两个项目。';
$string['similaritynoparts'] = '没有整体匹配的函数或类。';
$string['similaritynote'] = '项目按代码结构进行比较：空格、注释、变量名和函数名、函数的顺序以及初始文件都不计入。不会向本站之外发送任何内容。代码相似并不能证明抄袭，短作业尤其如此：在做决定之前，请查看两个项目并与学生沟通。';
$string['similaritypart'] = '部分 {$a->number}（{$a->percent}%）';
$string['similarityparts'] = '匹配的部分';
$string['similarityscore'] = '相似度：{$a}%';
$string['similaritysecond'] = '第二个项目';
$string['similarityshort'] = '自有代码太少而无法比较的项目：{$a} 个。';
$string['similaritywhere'] = '{$a->file}，第 {$a->from}-{$a->to} 行';
$string['starter'] = '初始文件';
$string['starter_help'] = '每个新项目开始时包含的文件，例如一个留有部分内容让学生完成的程序。没有做任何更改的学生不算提交。留空则主程序为空。';
$string['starterchanges'] = '初始文件的更改';
$string['starterchangesnote'] = '与作业设置中当前的初始文件相比：- 表示学生删除的行，+ 表示学生添加的行。';
$string['starterstatechanged'] = '已更改';
$string['starterstatedeleted'] = '已删除';
$string['starterstatenew'] = '新文件';
$string['starterstatesame'] = '未更改';
$string['stepmain'] = '单步和断点只在主程序中停下；其他文件运行时不会停下。';
$string['summary'] = '{$a->files} 个文件，{$a->size}，{$a->lang}';
$string['testendmemory'] = '内存不足';
$string['testendoutput'] = '程序输出过多';
$string['testendstop'] = '程序在测试结束前停止';
$string['testendtime'] = '超时';
$string['testerrorn'] = '测试 {$a}：程序没有完成（错误、超时或内存不足）';
$string['testfailedn'] = '测试 {$a}：输出错误';
$string['testfile'] = '测试文件';
$string['testfile_help'] = '调用项目中函数和类的单元测试。服务器会将它们与学生的文件一起运行；每个测试与上面的测试分值相同。最多 20 个测试，适用于 Python、JavaScript、Java、C#、C 和 C++。

* Python：名称以 test_ 开头的函数，例如 <code>def test_add(): assert_eq(add(2, 3), 5)</code>，写在 <code>from main import add</code> 之后。也可以使用普通的 assert。
* JavaScript：<code>test("adds", () => { assertEq(add(2, 3), 5); });</code>，写在 <code>const {add} = require("./main.js");</code> 之后。学生必须用 module.exports 导出函数。
* Java：只写方法和 import，不写类，例如 <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#：只写方法和 using 行，不写类，例如 <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C 和 C++：<code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>，写在学生头文件的 #include 或声明之后。

其他检查：assert_true、assert_false、assert_ne 和 assert_near（在其他语言中为 assertTrue、AssertTrue、ASSERT_TRUE）。先写程序的值，再写预期值。

有测试文件时，项目最多有 14 个文件（使用较旧的 CodeLab runner 时为 5 个）。请把文件、类和函数的准确名称告诉学生。测试文件永远不会发送到学生的浏览器，但学生的代码与测试一起运行，因此根据测试评分不能防止蓄意作弊：请同时查看代码。';
$string['testfileproblem'] = '教师的测试无法在你的项目上启动。请检查项目是否没有错误，以及文件、类、函数和参数的名称是否与作业要求一致。';
$string['testnotrun'] = '未运行，因为之前的测试使程序停止';
$string['testpassedn'] = '测试 {$a}：通过';
$string['tests'] = '测试';
$string['tests_help'] = '服务器在学生项目上运行的测试。先写程序的输入，再写一行三个等号 ===，然后写预期输出。测试之间放一行三个连字符 ---，最多 10 个测试。测试可以以 args: 行开头，后面是用空格分隔的命令行参数（双引号可保留一个参数内的空格），例如 args: 3 "hello world"；最多 16 个参数。输入和预期输出保留在服务器上。行尾的空格和末尾的空行不计入。';
$string['testsbusy'] = '服务器现在无法运行测试。请一分钟后重试。';
$string['testsdone'] = '测试已在你的文件上运行。请保存并提交项目。';
$string['testsnofolders'] = '服务器无法运行测试，因为它不接受文件夹中的文件。';
$string['testsnone'] = '此作业没有测试。';
$string['testsof'] = '测试：通过 {$a->passed} / {$a->total}';
$string['testsshown'] = '通过 {$a->passed} / {$a->total} 个测试。';
$string['testunitfailedn'] = '测试 {$a}：未通过';
$string['zipconfirm'] = '压缩包中的文件将替换编辑器中的所有文件。继续吗？';
$string['zipdownload'] = '下载 ZIP';
$string['zipfolders'] = '文件不放入文件夹，因此压缩包中的文件夹已被忽略：请检查导入语句和包名。';
$string['ziploaded'] = '已从压缩包载入：{$a}。请保存更改以保留文件。';
$string['zipmainmoved'] = '主程序原来在文件夹中（{$a}），现在已移到文件夹外：请检查它的导入语句。';
$string['zipproject'] = 'ZIP 压缩包形式的项目';
$string['zipreplace'] = '替换文件';
$string['zipskipped'] = '未载入（IDE 的项目文件、不允许的名称、二进制文件或超过 64 KB 的文件）：{$a}。';
$string['zipupload'] = '上传 ZIP';
