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
 * Strings for component 'assignsubmission_codelab', language 'ja' (Japanese).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'ファイルを追加';
$string['allowrun'] = '学生がプログラムを実行できる';
$string['autograde'] = 'テストによる評定';
$string['autograde_help'] = 'チェックすると、評定はプロジェクトが合格したテストの割合に最大評点を掛けた値になります。学生がプロジェクトを提出するとサーバーがテストを実行します（下書きは評定されません）。教師が付けた評定が変更されることはありません。テストと「評点」タイプの評定が必要です。';
$string['changefiles'] = 'プロジェクトのファイルを変更する';
$string['checktests'] = 'テストを確認';
$string['commentadd'] = 'コメントを追加';
$string['commentdelete'] = 'コメントを削除';
$string['commentdeleteconfirm'] = 'このコメントを削除しますか？';
$string['commentlabel'] = '{$a} 行目へのコメント';
$string['commentline'] = 'この行にコメントする';
$string['commentoldline'] = 'この行はもうファイルにありません。';
$string['commentpick'] = '行番号の左をクリック（またはコード内で Alt+M を押す）して行を選び、コメントを書いてください。';
$string['commentscount'] = 'コードへの教師のコメント: {$a} 件';
$string['commentsnone'] = 'コメントはまだありません。';
$string['commentstitle'] = 'コードへのコメント';
$string['commentwhere'] = '{$a->file}、{$a->line} 行目';
$string['confirmdelete'] = 'ファイル {$a} を削除しますか？ほかのファイルは残ります。';
$string['default'] = 'デフォルトで有効';
$string['default_help'] = '設定すると、新しいすべての課題でこの提出方法がデフォルトで有効になります。';
$string['deletefile'] = 'ファイルを削除';
$string['editorlabel'] = 'ファイルのコード';
$string['enabled'] = 'CodeLab プロジェクト';
$string['enabled_help'] = '有効にすると、学生は CodeLab のコードエディタで、プログラミング言語による最大 15 ファイルのプロジェクトを書いて提出します。';
$string['errorbinary'] = '提出できるのはテキストファイルだけです。';
$string['errorcommentempty'] = 'コメントが空です。';
$string['errorcommentline'] = 'コメントには、プロジェクトのファイルとその行が必要です。';
$string['errorcommenttoolong'] = 'コメントは最大 {$a} 文字です。';
$string['errorcommenttoomany'] = '1 つの提出物に付けられるコメントは最大 {$a} 件です。';
$string['errorfolders'] = 'この課題ではフォルダを使えません。ファイル名だけを書いてください。';
$string['errorinvalid'] = 'プロジェクトのファイルを読み込めませんでした。';
$string['errormainfolder'] = 'メインプログラムをフォルダに入れることはできません。';
$string['errorname'] = '使用できないファイル名があるか、同じ名前が 2 回使われています。英字、数字、アンダースコアと拡張子 1 つを使ってください。例: main.py';
$string['errornametaken'] = 'この名前のファイルはすでにあります。';
$string['errornosubmission'] = 'この学生の提出物はありません。';
$string['errorpath'] = 'この名前は使用できません。英字、数字、アンダースコアと拡張子 1 つを使ってください。その前にフォルダを 3 つまで付けられます。例: models/Shape.java フォルダ名を prog にすることや、ファイルと同じ名前にすることはできません。';
$string['errorsqlargs'] = 'SQL 課題のテストには引数がありません。args: の行を削除してください。';
$string['errortestfilelarge'] = 'テストファイルが大きすぎます。最大 48 KB です。';
$string['errortestfilemany'] = 'テストファイルのテストが 20 個を超えています。';
$string['errortestfilenone'] = 'テストファイルにテストが見つかりません。この言語でのテストの書き方はヘルプを参照してください。Java と C# では、クラスで囲まずにメソッドだけを書きます。';
$string['errortestfilesame'] = 'テストファイルに同じ名前のテストが 2 つあります。';
$string['errortests'] = 'テストの書き方が正しくありません。各テストには入力、=== の行、期待される出力が必要で、テストの間には --- の行を入れます。入力と出力はそれぞれ最大 4 KB です。';
$string['errortoolarge'] = '64 KB を超えるファイルがあります。';
$string['errortoomany'] = 'プロジェクトのファイル数が、この課題で許可された数を超えています。';
$string['errortoomanytests'] = 'テストが 10 個を超えています。';
$string['errortotal'] = '全ファイルの合計が 384 KB を超えています。';
$string['errorziplarge'] = 'アーカイブが 20 MB を超えています。IDE が作るフォルダを除いてください。';
$string['errorzipnofiles'] = 'アーカイブに、プロジェクトに使えるテキストファイルがありません。';
$string['errorzippassword'] = 'アーカイブはパスワードで保護されています。パスワードなしで作成してください。';
$string['errorzipread'] = 'アーカイブを読み込めませんでした。ZIP ファイルを選んでください。';
$string['errorzipsamename'] = 'アーカイブに {$a} という名前のファイルが複数あります。ファイルはフォルダに入らないため、同じ名前は 1 回しか使えません。';
$string['errorzipsamepath'] = 'アーカイブに、プロジェクト内で {$a} になるファイルが複数あります。';
$string['errorziptoomany'] = 'アーカイブには {$a->count} 個のファイルがありますが、この課題で使えるのは {$a->max} 個までです。何も変更されていません。';
$string['filename'] = 'ファイル名';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'プロジェクトのファイル';
$string['folders'] = 'フォルダを許可する';
$string['folders_help'] = 'チェックすると、プロジェクトのファイルを 3 階層までのフォルダに入れられます。Java のパッケージ、C# の Models/ や Services/、Python と JavaScript のモジュール、C と C++ のヘッダーなどです。学生は models/Shape.java のように、ファイル名にフォルダを書きます。アップロードした ZIP アーカイブのフォルダも保たれます。メインプログラムがフォルダに入ることはありません。フォルダには CodeLab runner 0.46 が必要で、Jobe では使えません。';
$string['input'] = 'プログラムの入力';
$string['lang'] = 'プログラミング言語';
$string['lang_help'] = 'この課題のプロジェクトの言語です。ここで変更しても、提出済みのプロジェクトの言語は変わりません。';
$string['mainfile'] = 'メインプログラム';
$string['maxfiles'] = '最大ファイル数';
$string['maxfiles_help'] = 'プロジェクトの最大ファイル数で、1 から 15 までです。古い CodeLab runner では 6 までです。ファイルの合計は最大 384 KB です。最初のファイルがメインプログラムです。ファイル名には英字、数字、アンダースコアと拡張子 1 つを使います。サーバーが対応していれば、フォルダには別の設定があります。';
$string['noassist'] = '入力支援なし';
$string['noassist_help'] = '試験のときのように、エディタの補完、ヒント、クイック修正をオフにします。';
$string['pluginname'] = 'CodeLab プロジェクト';
$string['privacy:comments'] = '教師のコメント';
$string['privacy:metadata:assignmentid'] = '課題 ID';
$string['privacy:metadata:commentfile'] = 'コメントの対象となるプロジェクトのファイル。';
$string['privacy:metadata:commentline'] = 'コメントの対象となるファイルの行。';
$string['privacy:metadata:commentpurpose'] = 'プロジェクトの行に対する教師のコメントを保存します。';
$string['privacy:metadata:commenttext'] = 'コメントの本文。';
$string['privacy:metadata:commenttime'] = 'コメントが書かれた日時。';
$string['privacy:metadata:commentuser'] = 'コメントを書いた教師。';
$string['privacy:metadata:countpurpose'] = 'プロジェクトのファイル数。';
$string['privacy:metadata:filepurpose'] = '学生のプロジェクトのファイル。';
$string['privacy:metadata:langpurpose'] = 'プロジェクトのプログラミング言語。';
$string['privacy:metadata:submissionpurpose'] = 'プロジェクトと学生の提出物を結び付ける提出 ID。';
$string['privacy:metadata:tablepurpose'] = '各提出物のプロジェクトの情報を保存します。';
$string['privacy:metadata:testpurpose'] = 'プロジェクトのテストを最後に確認した結果。';
$string['privacy:path'] = 'プロジェクト';
$string['renamefile'] = '名前を変更';
$string['rerunnone'] = '実行するものがありません。課題にテストがないか、学生の保存済みファイルがありません。';
$string['reruntests'] = 'テストを再実行';
$string['reruntoomany'] = 'プロジェクトには 15 個のファイルがあります。テストファイルがある場合は最大 14 個なので、テストを実行できません。';
$string['run'] = '実行';
$string['setmain'] = 'メインにする';
$string['setup'] = 'データベースの準備 (SQL)';
$string['setup_help'] = 'MySQL 用: 学生のクエリが使うテーブルと行を作る文です。例: CREATE TABLE、INSERT。毎回新しいデータベースで、クエリの前に実行されます。学生の「実行」も同じ準備を使うため、内容は学生のブラウザに送られます。秘密の情報を書かないでください。この場合、テストには学生のクエリの後に実行する SQL（テーブルを確認する SELECT など）と、実行全体の期待される出力を書きます。クエリの出力だけを確認するには、テストの入力を空にします。行の順序はクエリが返すとおりです。';
$string['showresults'] = '学生にテストの結果を表示する';
$string['showresults_help'] = 'チェックすると、テストを確認した学生に合格数が表示されます。テストそのものが表示されることはありません。教師には、保存済みファイルの結果が常に表示されます。';
$string['similarity'] = '類似したプロジェクト';
$string['similarityback'] = '類似したプロジェクトに戻る';
$string['similaritycolumn'] = '類似度';
$string['similaritycompare'] = '比較';
$string['similaritycompared'] = '比較したプロジェクト: {$a} 件';
$string['similarityfirst'] = '1 つ目のプロジェクト';
$string['similaritylevel'] = '最小の類似度';
$string['similaritylimited'] = '{$a->found} 組のうち、類似度の高い {$a->shown} 組を表示しています。組を減らすには、類似度を高くしてください。';
$string['similaritymarked'] = '一致する部分には印が付き、両側で同じ番号になっています。';
$string['similaritynone'] = '類似度が {$a}% 以上のプロジェクトの組はありません。';
$string['similaritynoparts'] = '全体が一致する関数やクラスはありません。';
$string['similaritynote'] = 'プロジェクトはコードの構造で比較されます。空白、コメント、変数や関数の名前、関数の順序、開始ファイルは考慮されません。このサイトの外には何も送信されません。コードが似ていても、特に短い課題では、写した証拠にはなりません。判断する前に両方のプロジェクトを見て、学生と話してください。';
$string['similaritypart'] = '部分 {$a->number} ({$a->percent}%)';
$string['similarityparts'] = '一致する部分';
$string['similarityscore'] = '類似度: {$a}%';
$string['similaritysecond'] = '2 つ目のプロジェクト';
$string['similarityshort'] = '独自のコードが少なすぎて比較できないプロジェクト: {$a}';
$string['similaritywhere'] = '{$a->file}、{$a->from}-{$a->to} 行目';
$string['starter'] = '開始ファイル';
$string['starter_help'] = '新しいプロジェクトの最初から入っているファイルです。たとえば、学生が完成させる部分のあるプログラムです。何も変更しなければ、提出したことになりません。空のメインプログラムで始めるには、空にしておきます。';
$string['starterchanges'] = '開始ファイルの変更点';
$string['starterchangesnote'] = '現在の課題設定にある開始ファイルとの比較です。- は学生が削除した行、+ は学生が追加した行です。';
$string['starterstatechanged'] = '変更あり';
$string['starterstatedeleted'] = '削除';
$string['starterstatenew'] = '新規';
$string['starterstatesame'] = '変更なし';
$string['stepmain'] = 'ステップ実行とブレークポイントが止まるのはメインプログラムだけです。ほかのファイルは止まらずに実行されます。';
$string['summary'] = '{$a->files} ファイル、{$a->size}、{$a->lang}';
$string['testendmemory'] = 'メモリが不足しました';
$string['testendoutput'] = 'プログラムの出力が多すぎます';
$string['testendstop'] = 'テストが終わる前にプログラムが停止しました';
$string['testendtime'] = '時間切れです';
$string['testerrorn'] = 'テスト {$a}: プログラムが終了しませんでした（エラー、時間、メモリ）';
$string['testfailedn'] = 'テスト {$a}: 出力が違います';
$string['testfile'] = 'テストファイル';
$string['testfile_help'] = 'プロジェクトの関数やクラスを呼び出す単体テストです。サーバーが学生のファイルと一緒に実行し、各テストは上のテストと同じ重みで数えられます。Python、JavaScript、Java、C#、C、C++ で最大 20 個です。

* Python: 名前が test_ で始まる関数。例: <code>def test_add(): assert_eq(add(2, 3), 5)</code>。その前に <code>from main import add</code> を書きます。通常の assert も使えます。
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>。その前に <code>const {add} = require("./main.js");</code> を書きます。学生は module.exports で関数をエクスポートする必要があります。
* Java: クラスなしで、メソッドと import だけを書きます。例: <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: クラスなしで、メソッドと using の行だけを書きます。例: <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C と C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>。その前に、学生のヘッダーの #include または宣言を書きます。

ほかの確認: assert_true、assert_false、assert_ne、assert_near（ほかの言語では assertTrue、AssertTrue、ASSERT_TRUE）。最初にプログラムの値、次に期待される値を書きます。

テストファイルがある場合、プロジェクトは最大 14 ファイルです（古い CodeLab runner では 5）。ファイル、クラス、関数の正確な名前を学生に伝えてください。テストファイルが学生のブラウザに送られることはありませんが、学生のコードはテストと一緒に実行されるため、テストによる評定では意図的な不正を防げません。コードも確認してください。';
$string['testfileproblem'] = '教師のテストをあなたのプロジェクトで開始できませんでした。エラーがないこと、ファイル、クラス、関数、引数の名前が課題のとおりであることを確認してください。';
$string['testnotrun'] = '前のテストでプログラムが停止したため、実行されていません';
$string['testpassedn'] = 'テスト {$a}: 合格';
$string['tests'] = 'テスト';
$string['tests_help'] = 'サーバーが学生のプロジェクトに対して実行するテストです。プログラムの入力、等号 3 つの行 ===、期待される出力を書きます。テストの間にはハイフン 3 つの行 --- を入れます。テストは最大 10 個です。テストの先頭には、args: に続けてコマンドライン引数を空白区切りで書いた行を置けます（二重引用符で囲むと、1 つの引数の中に空白を入れられます）。例: args: 3 "hello world" 引数は最大 16 個です。入力と期待される出力はサーバーに残ります。行末の空白と最後の空行は無視されます。';
$string['testsbusy'] = 'サーバーは現在テストを実行できません。1 分後にもう一度お試しください。';
$string['testsdone'] = 'あなたのファイルでテストを実行しました。プロジェクトを保存して提出してください。';
$string['testsnofolders'] = 'サーバーがフォルダ内のファイルに対応していないため、テストを実行できません。';
$string['testsnone'] = 'この課題にはテストがありません。';
$string['testsof'] = 'テスト: {$a->total} 個中 {$a->passed} 個合格';
$string['testsshown'] = '{$a->total} 個のテスト中 {$a->passed} 個に合格しました。';
$string['testunitfailedn'] = 'テスト {$a}: 不合格';
$string['zipconfirm'] = 'エディタのすべてのファイルがアーカイブのファイルに置き換えられます。続けますか？';
$string['zipdownload'] = 'ZIP をダウンロード';
$string['zipfolders'] = 'ファイルはフォルダに入らないため、アーカイブのフォルダは省かれました。import とパッケージ名を確認してください。';
$string['ziploaded'] = 'アーカイブから読み込みました: {$a}。ファイルを残すには変更を保存してください。';
$string['zipmainmoved'] = 'メインプログラムはフォルダ（{$a}）にありましたが、フォルダの外に移されました。import を確認してください。';
$string['zipproject'] = 'ZIP アーカイブとしてのプロジェクト';
$string['zipreplace'] = 'ファイルを置き換える';
$string['zipskipped'] = '読み込まれなかったファイル（IDE のプロジェクトファイル、使用できない名前、バイナリファイル、64 KB を超えるファイル）: {$a}';
$string['zipupload'] = 'ZIP をアップロード';
