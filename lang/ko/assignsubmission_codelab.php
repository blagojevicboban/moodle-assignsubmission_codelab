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
 * Strings for component 'assignsubmission_codelab', language 'ko' (Korean).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = '파일 추가';
$string['allowrun'] = '학생이 프로그램을 실행할 수 있음';
$string['autograde'] = '테스트에 따른 성적';
$string['autograde_help'] = '선택하면 성적은 프로젝트가 통과한 테스트의 비율에 최고 점수를 곱한 값이 됩니다. 학생이 프로젝트를 제출하면 서버가 테스트를 실행합니다(초안은 채점하지 않습니다). 교사가 준 성적은 절대 바뀌지 않습니다. 테스트와 점수 유형의 성적이 필요합니다.';
$string['changefiles'] = '프로젝트 파일 변경';
$string['checktests'] = '테스트 확인';
$string['commentadd'] = '댓글 추가';
$string['commentdelete'] = '댓글 삭제';
$string['commentdeleteconfirm'] = '이 댓글을 삭제할까요?';
$string['commentlabel'] = '{$a}번 줄에 대한 댓글';
$string['commentline'] = '이 줄에 댓글 달기';
$string['commentoldline'] = '이 줄은 더 이상 파일에 없습니다.';
$string['commentpick'] = '줄 번호 왼쪽을 클릭하거나 코드에서 Alt+M을 눌러 줄을 선택한 다음 댓글을 쓰세요.';
$string['commentscount'] = '코드에 대한 교사의 댓글: {$a}개';
$string['commentsnone'] = '아직 댓글이 없습니다.';
$string['commentstitle'] = '코드에 대한 댓글';
$string['commentwhere'] = '{$a->file}, {$a->line}번 줄';
$string['confirmdelete'] = '{$a} 파일을 삭제할까요? 다른 파일은 그대로 남습니다.';
$string['default'] = '기본으로 사용';
$string['default_help'] = '설정하면 모든 새 과제에서 이 제출 방법이 기본으로 켜집니다.';
$string['deletefile'] = '파일 삭제';
$string['editorlabel'] = '파일의 코드';
$string['enabled'] = 'CodeLab 프로젝트';
$string['enabled_help'] = '사용하면 학생이 CodeLab 코드 편집기에서 프로그래밍 언어로 최대 15개 파일의 프로젝트를 작성하여 제출합니다.';
$string['errorbinary'] = '텍스트 파일만 제출할 수 있습니다.';
$string['errorcommentempty'] = '댓글이 비어 있습니다.';
$string['errorcommentline'] = '댓글에는 프로젝트의 파일과 그 파일의 줄이 필요합니다.';
$string['errorcommenttoolong'] = '댓글은 최대 {$a}자입니다.';
$string['errorcommenttoomany'] = '제출물 하나에는 댓글을 최대 {$a}개까지 달 수 있습니다.';
$string['errorfolders'] = '이 과제에는 폴더가 없습니다. 파일 이름만 쓰세요.';
$string['errorinvalid'] = '프로젝트 파일을 읽을 수 없습니다.';
$string['errormainfolder'] = '주 프로그램은 폴더 안에 있을 수 없습니다.';
$string['errorname'] = '허용되지 않는 파일 이름이 있거나 같은 이름이 두 번 쓰였습니다. 영문자, 숫자, 밑줄과 확장자 하나를 사용하세요. 예: main.py';
$string['errornametaken'] = '같은 이름의 파일이 이미 있습니다.';
$string['errornosubmission'] = '이 학생의 제출물이 없습니다.';
$string['errorpath'] = '허용되지 않는 이름입니다. 영문자, 숫자, 밑줄과 확장자 하나를 사용하고, 앞에는 폴더를 세 개까지 쓸 수 있습니다. 예: models/Shape.java 폴더 이름은 prog이거나 파일 이름과 같을 수 없습니다.';
$string['errorsqlargs'] = 'SQL 과제의 테스트에는 인수가 없습니다. args: 줄을 삭제하세요.';
$string['errortestfilelarge'] = '테스트 파일이 너무 큽니다. 최대 48 KB입니다.';
$string['errortestfilemany'] = '테스트 파일에 테스트가 20개보다 많습니다.';
$string['errortestfilenone'] = '테스트 파일에서 테스트를 찾지 못했습니다. 이 언어로 테스트를 쓰는 방법은 도움말에 있습니다. Java와 C#에서는 클래스로 감싸지 말고 메서드만 쓰세요.';
$string['errortestfilesame'] = '테스트 파일에 이름이 같은 테스트가 두 개 있습니다.';
$string['errortests'] = '테스트가 올바르게 작성되지 않았습니다. 각 테스트에는 입력, === 줄, 예상 출력이 필요하고 테스트 사이에는 --- 줄을 넣습니다. 입력과 출력은 각각 최대 4 KB입니다.';
$string['errortoolarge'] = '64 KB보다 큰 파일이 있습니다.';
$string['errortoomany'] = '프로젝트의 파일이 이 과제에서 허용하는 수보다 많습니다.';
$string['errortoomanytests'] = '테스트가 10개보다 많습니다.';
$string['errortotal'] = '모든 파일의 합계가 384 KB보다 큽니다.';
$string['errorziplarge'] = '압축 파일이 20 MB보다 큽니다. IDE가 만드는 폴더는 빼세요.';
$string['errorzipnofiles'] = '압축 파일에 프로젝트에 쓸 수 있는 텍스트 파일이 없습니다.';
$string['errorzippassword'] = '압축 파일이 비밀번호로 보호되어 있습니다. 비밀번호 없이 다시 만드세요.';
$string['errorzipread'] = '압축 파일을 읽을 수 없습니다. ZIP 파일을 선택하세요.';
$string['errorzipsamename'] = '압축 파일에 이름이 {$a}인 파일이 여러 개 있습니다. 파일을 폴더에 넣지 않으므로 같은 이름은 한 번만 쓸 수 있습니다.';
$string['errorzipsamepath'] = '압축 파일에 프로젝트에서 {$a}이(가) 되는 파일이 여러 개 있습니다.';
$string['errorziptoomany'] = '압축 파일에 파일이 {$a->count}개 있지만 이 과제는 {$a->max}개까지 허용합니다. 바뀐 것은 없습니다.';
$string['filename'] = '파일 이름';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = '프로젝트 파일';
$string['folders'] = '폴더 허용';
$string['folders_help'] = '선택하면 프로젝트 파일을 최대 세 단계 깊이의 폴더에 넣을 수 있습니다. Java의 패키지, C#의 Models/와 Services/, Python과 JavaScript의 모듈, C와 C++의 헤더가 그 예입니다. 학생은 models/Shape.java처럼 파일 이름에 폴더를 쓰며, 업로드한 ZIP 파일의 폴더도 유지됩니다. 주 프로그램은 폴더에 들어가지 않습니다. 폴더에는 CodeLab runner 0.46이 필요하며 Jobe에서는 작동하지 않습니다.';
$string['input'] = '프로그램 입력';
$string['lang'] = '프로그래밍 언어';
$string['lang_help'] = '이 과제의 프로젝트 언어입니다. 여기에서 바꾸어도 이미 제출된 프로젝트의 언어는 바뀌지 않습니다.';
$string['mainfile'] = '주 프로그램';
$string['maxfiles'] = '최대 파일 수';
$string['maxfiles_help'] = '프로젝트의 최대 파일 수이며 1에서 15까지입니다. 이전 버전의 CodeLab runner는 6개까지 허용합니다. 파일의 합계는 최대 384 KB입니다. 첫 번째 파일이 주 프로그램입니다. 파일 이름에는 영문자, 숫자, 밑줄과 확장자 하나를 씁니다. 서버가 지원하면 폴더에는 별도의 설정이 있습니다.';
$string['noassist'] = '입력 보조 끄기';
$string['noassist_help'] = '시험처럼 편집기의 자동 완성, 힌트, 빠른 수정을 끕니다.';
$string['pluginname'] = 'CodeLab 프로젝트';
$string['privacy:comments'] = '교사의 댓글';
$string['privacy:metadata:assignmentid'] = '과제 ID';
$string['privacy:metadata:commentfile'] = '댓글이 달린 프로젝트 파일입니다.';
$string['privacy:metadata:commentline'] = '댓글이 달린 파일의 줄입니다.';
$string['privacy:metadata:commentpurpose'] = '프로젝트의 줄에 대한 교사의 댓글을 저장합니다.';
$string['privacy:metadata:commenttext'] = '댓글의 내용입니다.';
$string['privacy:metadata:commenttime'] = '댓글을 쓴 시간입니다.';
$string['privacy:metadata:commentuser'] = '댓글을 쓴 교사입니다.';
$string['privacy:metadata:countpurpose'] = '프로젝트의 파일 수입니다.';
$string['privacy:metadata:filepurpose'] = '학생의 프로젝트 파일입니다.';
$string['privacy:metadata:langpurpose'] = '프로젝트의 프로그래밍 언어입니다.';
$string['privacy:metadata:submissionpurpose'] = '프로젝트를 학생의 제출물과 연결하는 제출 ID입니다.';
$string['privacy:metadata:tablepurpose'] = '각 제출물의 프로젝트 정보를 저장합니다.';
$string['privacy:metadata:testpurpose'] = '프로젝트의 테스트를 마지막으로 확인한 결과입니다.';
$string['privacy:path'] = '프로젝트';
$string['renamefile'] = '이름 바꾸기';
$string['rerunnone'] = '실행할 것이 없습니다. 과제에 테스트가 없거나 학생이 저장한 파일이 없습니다.';
$string['reruntests'] = '테스트 다시 실행';
$string['reruntoomany'] = '프로젝트에 파일이 15개 있습니다. 테스트 파일이 있으면 최대 14개까지만 가능하므로 테스트를 실행할 수 없습니다.';
$string['run'] = '실행';
$string['setmain'] = '주 프로그램으로 지정';
$string['setup'] = '데이터베이스 준비 (SQL)';
$string['setup_help'] = 'MySQL 언어용: 학생의 쿼리가 사용할 테이블과 행을 만드는 문입니다. 예: CREATE TABLE, INSERT. 매번 새 데이터베이스에서 쿼리보다 먼저 실행됩니다. 학생의 실행 버튼도 같은 준비를 사용하므로 내용이 학생의 브라우저로 전송됩니다. 비밀 정보를 넣지 마세요. 이때 테스트에는 학생의 쿼리 다음에 실행할 SQL(예: 테이블을 확인하는 SELECT)과 전체 실행의 예상 출력을 씁니다. 쿼리의 출력만 확인하려면 테스트의 입력을 비워 두세요. 행은 쿼리가 주는 순서대로 나옵니다.';
$string['showresults'] = '학생에게 테스트 결과 표시';
$string['showresults_help'] = '선택하면 테스트를 확인하는 학생에게 통과한 개수가 표시됩니다. 테스트 자체는 절대 표시되지 않습니다. 교사는 저장된 파일의 결과를 항상 볼 수 있습니다.';
$string['similarity'] = '비슷한 프로젝트';
$string['similarityback'] = '비슷한 프로젝트로 돌아가기';
$string['similaritycolumn'] = '유사도';
$string['similaritycompare'] = '비교';
$string['similaritycompared'] = '비교한 프로젝트: {$a}개';
$string['similarityfirst'] = '첫 번째 프로젝트';
$string['similaritylevel'] = '최소 유사도';
$string['similaritylimited'] = '{$a->found}쌍 중 가장 비슷한 {$a->shown}쌍을 표시합니다. 더 적은 쌍을 보려면 유사도를 높이세요.';
$string['similaritymarked'] = '일치하는 부분은 표시되어 있으며 양쪽에서 번호가 같습니다.';
$string['similaritynone'] = '유사도가 {$a}% 이상인 프로젝트 쌍이 없습니다.';
$string['similaritynoparts'] = '전체가 일치하는 함수나 클래스가 없습니다.';
$string['similaritynote'] = '프로젝트는 코드 구조로 비교합니다. 공백, 주석, 변수와 함수의 이름, 함수의 순서, 시작 파일은 고려하지 않습니다. 이 사이트 밖으로 아무것도 전송되지 않습니다. 비슷한 코드는, 특히 짧은 과제에서는, 베꼈다는 증거가 아닙니다. 판단하기 전에 두 프로젝트를 모두 살펴보고 학생과 이야기하세요.';
$string['similaritypart'] = '부분 {$a->number} ({$a->percent}%)';
$string['similarityparts'] = '일치하는 부분';
$string['similarityscore'] = '유사도: {$a}%';
$string['similaritysecond'] = '두 번째 프로젝트';
$string['similarityshort'] = '자체 코드가 너무 적어 비교할 수 없는 프로젝트: {$a}';
$string['similaritywhere'] = '{$a->file}, {$a->from}-{$a->to}번 줄';
$string['starter'] = '시작 파일';
$string['starter_help'] = '모든 새 프로젝트가 시작할 때 들어 있는 파일입니다. 예를 들어 학생이 완성해야 할 부분이 있는 프로그램입니다. 아무것도 바꾸지 않은 학생은 제출한 것이 아닙니다. 빈 주 프로그램으로 시작하려면 비워 두세요.';
$string['starterchanges'] = '시작 파일의 변경 사항';
$string['starterchangesnote'] = '현재 과제 설정에 있는 시작 파일과 비교한 것입니다. -는 학생이 삭제한 줄, +는 학생이 추가한 줄입니다.';
$string['starterstatechanged'] = '변경됨';
$string['starterstatedeleted'] = '삭제됨';
$string['starterstatenew'] = '새 파일';
$string['starterstatesame'] = '변경 없음';
$string['stepmain'] = '단계 실행과 중단점은 주 프로그램에서만 멈춥니다. 다른 파일은 멈추지 않고 실행됩니다.';
$string['summary'] = '파일 {$a->files}개, {$a->size}, {$a->lang}';
$string['testendmemory'] = '메모리가 부족합니다';
$string['testendoutput'] = '프로그램의 출력이 너무 많습니다';
$string['testendstop'] = '테스트가 끝나기 전에 프로그램이 멈췄습니다';
$string['testendtime'] = '시간이 초과되었습니다';
$string['testerrorn'] = '테스트 {$a}: 프로그램이 끝나지 않았습니다(오류, 시간 또는 메모리)';
$string['testfailedn'] = '테스트 {$a}: 출력이 틀렸습니다';
$string['testfile'] = '테스트 파일';
$string['testfile_help'] = '프로젝트의 함수와 클래스를 호출하는 단위 테스트입니다. 서버가 학생의 파일과 함께 실행하며, 각 테스트의 비중은 위의 테스트와 같습니다. Python, JavaScript, Java, C#, C, C++에서 최대 20개까지 쓸 수 있습니다.

* Python: 이름이 test_ 로 시작하는 함수. 예: <code>def test_add(): assert_eq(add(2, 3), 5)</code>. 그 앞에 <code>from main import add</code> 줄을 씁니다. 일반 assert도 됩니다.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>. 그 앞에 <code>const {add} = require("./main.js");</code> 줄을 씁니다. 학생은 module.exports 로 함수를 내보내야 합니다.
* Java: 클래스 없이 메서드와 import만 씁니다. 예: <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: 클래스 없이 메서드와 using 줄만 씁니다. 예: <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C와 C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>. 그 앞에 학생의 헤더를 넣는 #include 또는 선언을 씁니다.

다른 확인 함수: assert_true, assert_false, assert_ne, assert_near(다른 언어에서는 assertTrue, AssertTrue, ASSERT_TRUE). 먼저 프로그램의 값, 그다음 예상 값을 씁니다.

테스트 파일이 있으면 프로젝트의 파일은 최대 14개입니다(이전 버전의 CodeLab runner에서는 5개). 파일, 클래스, 함수의 정확한 이름을 학생에게 알려 주세요. 테스트 파일은 학생의 브라우저로 전송되지 않지만 학생의 코드가 테스트와 함께 실행되므로, 테스트에 따른 성적은 고의적인 부정행위를 막지 못합니다. 코드도 살펴보세요.';
$string['testfileproblem'] = '교사의 테스트를 이 프로젝트로 시작할 수 없습니다. 오류가 없는지, 파일, 클래스, 함수, 매개변수의 이름이 과제와 같은지 확인하세요.';
$string['testnotrun'] = '앞의 테스트가 프로그램을 멈추어 실행되지 않음';
$string['testpassedn'] = '테스트 {$a}: 통과';
$string['tests'] = '테스트';
$string['tests_help'] = '서버가 학생의 프로젝트에서 실행하는 테스트입니다. 프로그램의 입력, 등호 세 개로 된 줄 ===, 예상 출력을 쓰세요. 테스트 사이에는 하이픈 세 개로 된 줄 --- 을 넣으며, 테스트는 최대 10개입니다. 테스트는 args: 다음에 명령줄 인수를 공백으로 구분하여 쓴 줄로 시작할 수 있습니다(큰따옴표는 한 인수 안의 공백을 유지합니다). 예: args: 3 "hello world" 인수는 최대 16개입니다. 입력과 예상 출력은 서버에만 있습니다. 줄 끝의 공백과 마지막의 빈 줄은 무시합니다.';
$string['testsbusy'] = '서버가 지금 테스트를 실행할 수 없습니다. 1분 후에 다시 시도하세요.';
$string['testsdone'] = '내 파일로 테스트를 실행했습니다. 프로젝트를 저장하고 제출하세요.';
$string['testsnofolders'] = '서버가 폴더 안의 파일을 받지 않으므로 테스트를 실행할 수 없습니다.';
$string['testsnone'] = '이 과제에는 테스트가 없습니다.';
$string['testsof'] = '테스트: {$a->total}개 중 {$a->passed}개 통과';
$string['testsshown'] = '테스트 {$a->total}개 중 {$a->passed}개를 통과했습니다.';
$string['testunitfailedn'] = '테스트 {$a}: 실패';
$string['zipconfirm'] = '압축 파일의 파일이 편집기의 모든 파일을 대체합니다. 계속할까요?';
$string['zipdownload'] = 'ZIP 다운로드';
$string['zipfolders'] = '파일을 폴더에 넣지 않으므로 압축 파일의 폴더는 제외되었습니다. import와 패키지 이름을 확인하세요.';
$string['ziploaded'] = '압축 파일에서 불러옴: {$a}. 파일을 유지하려면 변경 사항을 저장하세요.';
$string['zipmainmoved'] = '주 프로그램이 폴더({$a})에 있었으나 지금은 폴더 밖에 있습니다. import를 확인하세요.';
$string['zipproject'] = 'ZIP 파일로 된 프로젝트';
$string['zipreplace'] = '파일 바꾸기';
$string['zipskipped'] = '불러오지 않음(IDE의 프로젝트 파일, 허용되지 않는 이름, 바이너리 파일 또는 64 KB보다 큰 파일): {$a}';
$string['zipupload'] = 'ZIP 업로드';
