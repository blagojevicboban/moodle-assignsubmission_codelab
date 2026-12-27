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
 * Strings for component 'assignsubmission_codelab', language 'tr' (Turkish).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'Dosya ekle';
$string['allowrun'] = 'Öğrenciler programı çalıştırabilir';
$string['autograde'] = 'Testlerden not';
$string['autograde_help'] = 'İşaretlenirse not, projenin geçtiği testlerin oranı ile en yüksek notun çarpımıdır. Sunucu testleri öğrenci projeyi gönderdiğinde çalıştırır (taslağa not verilmez). Öğretmenin verdiği not hiçbir zaman değiştirilmez. Testler ve Puan türünde bir not gerekir.';
$string['changefiles'] = 'Projenin dosyalarını değiştir';
$string['checktests'] = 'Testleri kontrol et';
$string['commentadd'] = 'Yorum ekle';
$string['commentdelete'] = 'Yorumu sil';
$string['commentdeleteconfirm'] = 'Bu yorum silinsin mi?';
$string['commentlabel'] = '{$a} satırına yorum';
$string['commentline'] = 'Bu satıra yorum yap';
$string['commentoldline'] = 'Bu satır artık dosyada yok.';
$string['commentpick'] = 'Satırı seçmek için satır numaralarının soluna tıklayın (veya kodda Alt+M tuşlarına basın), sonra yorumu yazın.';
$string['commentscount'] = 'Öğretmenin koda yorumları: {$a}';
$string['commentsnone'] = 'Henüz yorum yok.';
$string['commentstitle'] = 'Koda yapılan yorumlar';
$string['commentwhere'] = '{$a->file}, satır {$a->line}';
$string['confirmdelete'] = '{$a} dosyası silinsin mi? Diğer dosyalar kalır.';
$string['default'] = 'Varsayılan olarak etkin';
$string['default_help'] = 'Ayarlanırsa bu gönderim yöntemi tüm yeni ödevlerde varsayılan olarak etkin olur.';
$string['deletefile'] = 'Dosyayı sil';
$string['editorlabel'] = 'Dosyanın kodu';
$string['enabled'] = 'CodeLab projesi';
$string['enabled_help'] = 'Etkinleştirilirse öğrenciler CodeLab kod düzenleyicisinde bir programlama dilinde en fazla 15 dosyalık bir proje yazıp gönderir.';
$string['errorbinary'] = 'Yalnızca metin dosyaları gönderilebilir.';
$string['errorcommentempty'] = 'Yorum boş.';
$string['errorcommentline'] = 'Yorum için projenin bir dosyası ve o dosyanın bir satırı gerekir.';
$string['errorcommenttoolong'] = 'Bir yorumda en fazla {$a} karakter olabilir.';
$string['errorcommenttoomany'] = 'Bir gönderimde en fazla {$a} yorum olabilir.';
$string['errorfolders'] = 'Bu ödevde klasör yok: yalnızca dosyanın adını yazın.';
$string['errorinvalid'] = 'Projenin dosyaları okunamadı.';
$string['errormainfolder'] = 'Ana program bir klasörde olamaz.';
$string['errorname'] = 'Bir dosya adına izin verilmiyor veya ad iki kez kullanılmış. Tek uzantıyla harf, rakam ve alt çizgi kullanın, örneğin main.py.';
$string['errornametaken'] = 'Bu adda bir dosya zaten var.';
$string['errornosubmission'] = 'Öğrencinin gönderimi yok.';
$string['errorpath'] = 'Bu ada izin verilmiyor. Tek uzantıyla İngiliz alfabesinin harflerini, rakam ve alt çizgi kullanın; önünde en fazla üç klasör olabilir, örneğin models/Shape.java. Bir klasörün adı prog olamaz ve bir dosyanın adıyla aynı olamaz.';
$string['errorsqlargs'] = 'SQL ödevinin testlerinde argüman olmaz: args: satırlarını kaldırın.';
$string['errortestfilelarge'] = 'Test dosyası çok büyük: en fazla 48 KB.';
$string['errortestfilemany'] = 'Test dosyasında 20 testten fazlası var.';
$string['errortestfilenone'] = 'Test dosyasında hiç test bulunamadı. Bu dilde testin nasıl yazıldığı yardımda açıklanır; Java ve C# için yalnızca metotları yazın, çevrelerinde sınıf olmasın.';
$string['errortestfilesame'] = 'Test dosyasındaki iki testin adı aynı.';
$string['errortests'] = 'Testler doğru yazılmamış: her test için bir girdi, bir === satırı ve beklenen çıktı, testlerin arasında da bir --- satırı gerekir; girdi ve çıktı en fazla 4 KB olabilir.';
$string['errortoolarge'] = 'Bir dosya 64 KB\'tan büyük.';
$string['errortoomany'] = 'Projede bu ödevin izin verdiğinden fazla dosya var.';
$string['errortoomanytests'] = '10 testten fazlası var.';
$string['errortotal'] = 'Tüm dosyalar birlikte 384 KB\'tan büyük.';
$string['errorziplarge'] = 'Arşiv 20 MB\'tan büyük. IDE\'nin oluşturduğu klasörleri dışarıda bırakın.';
$string['errorzipnofiles'] = 'Arşivde projenin parçası olabilecek metin dosyası yok.';
$string['errorzippassword'] = 'Arşiv parola korumalı. Parolasız bir arşiv oluşturun.';
$string['errorzipread'] = 'Arşiv okunamadı. Bir ZIP dosyası seçin.';
$string['errorzipsamename'] = 'Arşivde {$a} adlı birden fazla dosya var. Dosyalar klasörlere konmaz, bu yüzden her ad yalnızca bir kez kullanılabilir.';
$string['errorzipsamepath'] = 'Arşivde projede adı {$a} olacak birden fazla dosya var.';
$string['errorziptoomany'] = 'Arşivde {$a->count} dosya var, ama bu ödev {$a->max} dosyaya izin veriyor. Hiçbir şey değiştirilmedi.';
$string['filename'] = 'Dosya adı';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'Projenin dosyaları';
$string['folders'] = 'Klasörlere izin ver';
$string['folders_help'] = 'İşaretlenirse projenin dosyaları en fazla üç düzey derinlikte klasörlerde olabilir: Java paketleri, C# için Models/ ve Services/, Python ve JavaScript modülleri, C ve C++ başlık dosyaları. Öğrenci klasörü dosyanın adına yazar, örneğin models/Shape.java; yüklenen ZIP arşivi de klasörlerini korur. Ana program hiçbir zaman klasörde olmaz. Klasörler için CodeLab runner 0.46 gerekir ve Jobe ile çalışmaz.';
$string['input'] = 'Programın girdisi';
$string['lang'] = 'Programlama dili';
$string['lang_help'] = 'Bu ödevdeki projelerin dili. Dili burada değiştirdiğinizde önceden gönderilmiş bir projenin dili değişmez.';
$string['mainfile'] = 'Ana program';
$string['maxfiles'] = 'En fazla dosya sayısı';
$string['maxfiles_help'] = 'Bir projede olabilecek en fazla dosya sayısı, 1 ile 15 arasında; eski bir CodeLab runner 6 dosyaya izin verir. Dosyalar birlikte en fazla 384 KB olabilir. İlk dosya ana programdır. Dosya adlarında tek uzantıyla harf, rakam ve alt çizgi olur. Sunucu destekliyorsa klasörlerin ayrı bir ayarı vardır.';
$string['noassist'] = 'Yazma yardımı yok';
$string['noassist_help'] = 'Düzenleyicide tamamlamaları, ipuçlarını ve hızlı düzeltmeleri kapatır, sınavda olduğu gibi.';
$string['pluginname'] = 'CodeLab projesi';
$string['privacy:comments'] = 'Öğretmenin yorumları';
$string['privacy:metadata:assignmentid'] = 'Ödev kimliği';
$string['privacy:metadata:commentfile'] = 'Yorumun ait olduğu proje dosyası.';
$string['privacy:metadata:commentline'] = 'Yorumun ait olduğu dosya satırı.';
$string['privacy:metadata:commentpurpose'] = 'Bir öğretmenin proje satırlarına yaptığı yorumları saklar.';
$string['privacy:metadata:commenttext'] = 'Yorumun metni.';
$string['privacy:metadata:commenttime'] = 'Yorumun yazıldığı zaman.';
$string['privacy:metadata:commentuser'] = 'Yorumu yazan öğretmen.';
$string['privacy:metadata:countpurpose'] = 'Projedeki dosya sayısı.';
$string['privacy:metadata:filepurpose'] = 'Öğrencinin projesinin dosyaları.';
$string['privacy:metadata:langpurpose'] = 'Projenin programlama dili.';
$string['privacy:metadata:submissionpurpose'] = 'Projeyi öğrencinin gönderimine bağlayan gönderim kimliği.';
$string['privacy:metadata:tablepurpose'] = 'Her gönderimin projesinin açıklamasını saklar.';
$string['privacy:metadata:testpurpose'] = 'Projenin testlerinin son kontrolünün sonucu.';
$string['privacy:path'] = 'Proje';
$string['renamefile'] = 'Yeniden adlandır';
$string['rerunnone'] = 'Çalıştırılacak bir şey yok: ödevde test yok veya öğrencinin kayıtlı dosyası yok.';
$string['reruntests'] = 'Testleri yeniden çalıştır';
$string['reruntoomany'] = 'Projede 15 dosya var. Test dosyası olduğunda bir projede en fazla 14 dosya olabilir, bu yüzden testler çalıştırılamaz.';
$string['run'] = 'Çalıştır';
$string['setmain'] = 'Ana program yap';
$string['setup'] = 'Veritabanı hazırlığı (SQL)';
$string['setup_help'] = 'MySQL dili için: öğrencinin sorgusunun kullanacağı tabloları ve satırları oluşturan komutlar, örneğin CREATE TABLE ve INSERT. Sorgudan önce, her seferinde yeni bir veritabanında çalışırlar. Öğrencilerin Çalıştır düğmesi de aynı hazırlığı kullanır, bu yüzden hazırlık tarayıcılarına gönderilir: içine gizli bir şey yazmayın. Bu durumda test, öğrencinin sorgusundan sonra çalışan SQL\'i (örneğin bir tabloyu kontrol eden SELECT) ve tüm çalıştırmanın beklenen çıktısını içerir; yalnızca sorgunun çıktısını kontrol etmek için testin girdisini boş bırakın. Satırlar sorgunun verdiği sırayla gelir.';
$string['showresults'] = 'Öğrenciler testlerin sonucunu görür';
$string['showresults_help'] = 'İşaretlenirse testleri kontrol eden öğrenci kaçının geçtiğini görür. Testlerin kendisi hiçbir zaman gösterilmez. Öğretmen kayıtlı dosyaların sonucunu her zaman görür.';
$string['similarity'] = 'Benzer projeler';
$string['similarityback'] = 'Benzer projelere dön';
$string['similaritycolumn'] = 'Benzerlik';
$string['similaritycompare'] = 'Karşılaştır';
$string['similaritycompared'] = 'Karşılaştırılan projeler: {$a}.';
$string['similarityfirst'] = 'Birinci proje';
$string['similaritylevel'] = 'En düşük benzerlik';
$string['similaritylimited'] = 'En benzer çiftler gösteriliyor: {$a->shown} / {$a->found}. Daha az çift görmek için daha yüksek bir benzerlik seçin.';
$string['similaritymarked'] = 'Eşleşen bölümler işaretlidir ve iki tarafta aynı numarayı taşır.';
$string['similaritynone'] = 'En az %{$a} benzer iki proje yok.';
$string['similaritynoparts'] = 'Bütün olarak eşleşen işlev veya sınıf yok.';
$string['similaritynote'] = 'Projeler kodun yapısına göre karşılaştırılır: boşluklar, yorumlar, değişken ve işlev adları, işlevlerin sırası ve başlangıç dosyaları sayılmaz. Bu sitenin dışına hiçbir şey gönderilmez. Benzer kod, özellikle kısa ödevlerde, kopya kanıtı değildir: karar vermeden önce iki projeye de bakın ve öğrencilerle konuşun.';
$string['similaritypart'] = 'Bölüm {$a->number} (%{$a->percent})';
$string['similarityparts'] = 'Eşleşen bölümler';
$string['similarityscore'] = 'Benzerlik: %{$a}';
$string['similaritysecond'] = 'İkinci proje';
$string['similarityshort'] = 'Karşılaştırmak için kendi kodu çok az olan projeler: {$a}.';
$string['similaritywhere'] = '{$a->file}, satırlar {$a->from}-{$a->to}';
$string['starter'] = 'Başlangıç dosyaları';
$string['starter_help'] = 'Her yeni projenin başladığı dosyalar, örneğin öğrencinin tamamlaması gereken bölümleri olan bir program. Hiçbir şeyi değiştirmeyen öğrenci bir şey göndermiş sayılmaz. Boş bir ana program için boş bırakın.';
$string['starterchanges'] = 'Başlangıç dosyalarındaki değişiklikler';
$string['starterchangesnote'] = 'Ödev ayarlarındaki şu anki başlangıç dosyalarına göre: - öğrencinin kaldırdığı satır, + öğrencinin eklediği satırdır.';
$string['starterstatechanged'] = 'değişti';
$string['starterstatedeleted'] = 'silindi';
$string['starterstatenew'] = 'yeni';
$string['starterstatesame'] = 'değişmedi';
$string['stepmain'] = 'Adım adım ve kesme noktaları yalnızca ana programda durur; diğer dosyalar durmadan çalışır.';
$string['summary'] = 'Dosya sayısı: {$a->files}, {$a->size}, {$a->lang}';
$string['testendmemory'] = 'bellek yetmedi';
$string['testendoutput'] = 'program çok fazla çıktı yazdırdı';
$string['testendstop'] = 'program test bitmeden durdu';
$string['testendtime'] = 'süre doldu';
$string['testerrorn'] = 'Test {$a}: program tamamlanmadı (hata, süre veya bellek)';
$string['testfailedn'] = 'Test {$a}: yanlış çıktı';
$string['testfile'] = 'Test dosyası';
$string['testfile_help'] = 'Projenin işlevlerini ve sınıflarını çağıran birim testleri. Sunucu bunları öğrencinin dosyalarıyla çalıştırır; her test yukarıdaki bir testle aynı değerdedir. Python, JavaScript, Java, C#, C ve C++ için en fazla 20 test.

* Python: adı test_ ile başlayan işlevler, örneğin <code>def test_add(): assert_eq(add(2, 3), 5)</code>, şundan sonra: <code>from main import add</code>. Sade bir assert de çalışır.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>, şundan sonra: <code>const {add} = require("./main.js");</code>. Öğrenci işlevleri module.exports ile dışa aktarmalıdır.
* Java: yalnızca metotlar ve import satırları, sınıf olmadan, örneğin <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: yalnızca metotlar ve using satırları, sınıf olmadan, örneğin <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C ve C++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>, öğrencinin bir başlık dosyasının #include satırından veya bir bildirimden sonra.

Diğer kontroller: assert_true, assert_false, assert_ne ve assert_near (diğer dillerde assertTrue, AssertTrue, ASSERT_TRUE). Önce programın değeri, sonra beklenen değer gelir.

Test dosyası olan bir projede en fazla 14 dosya olabilir (eski bir CodeLab runner ile 5). Öğrencilere dosya, sınıf ve işlevlerin tam adlarını söyleyin. Test dosyası hiçbir zaman öğrencinin tarayıcısına gönderilmez, ama öğrencinin kodu testlerle birlikte çalışır; bu yüzden testlerden alınan not kasıtlı hileye karşı koruma sağlamaz: koda da bakın.';
$string['testfileproblem'] = 'Öğretmenin testleri projenizle başlayamadı. Projede hata olmadığını ve dosya, sınıf, işlev ve parametre adlarının ödevdekilerle aynı olduğunu kontrol edin.';
$string['testnotrun'] = 'çalıştırılmadı, çünkü önceki testler programı durdurdu';
$string['testpassedn'] = 'Test {$a}: geçti';
$string['tests'] = 'Testler';
$string['tests_help'] = 'Sunucunun öğrencinin projesinde çalıştırdığı testler. Programın girdisini, üç eşittir işaretinden oluşan bir satırı === ve beklenen çıktıyı yazın. Testlerin arasına üç kısa çizgiden oluşan bir satır --- koyun, en fazla 10 test. Bir test, komut satırı argümanlarının boşlukla ayrıldığı bir args: satırıyla başlayabilir (çift tırnak bir argümanın içindeki boşlukları korur), örneğin args: 3 "hello world"; en fazla 16 argüman. Girdi ve beklenen çıktı sunucuda kalır. Satır sonlarındaki boşluklar ve sondaki boş satırlar sayılmaz.';
$string['testsbusy'] = 'Sunucu şu anda testleri çalıştıramıyor. Bir dakika sonra yeniden deneyin.';
$string['testsdone'] = 'Testler dosyalarınızda çalıştı. Projeyi kaydedip gönderin.';
$string['testsnofolders'] = 'Sunucu klasörlerdeki dosyaları kabul etmediği için testleri çalıştıramıyor.';
$string['testsnone'] = 'Bu ödevde test yok.';
$string['testsof'] = 'Geçen testler: {$a->passed} / {$a->total}';
$string['testsshown'] = 'Geçen testler: {$a->passed} / {$a->total}.';
$string['testunitfailedn'] = 'Test {$a}: kaldı';
$string['zipconfirm'] = 'Arşivdeki dosyalar düzenleyicideki tüm dosyaların yerine geçer. Devam edilsin mi?';
$string['zipdownload'] = 'ZIP indir';
$string['zipfolders'] = 'Dosyalar klasörlere konmadığı için arşivdeki klasörler atlandı: import satırlarını ve paket adlarını kontrol edin.';
$string['ziploaded'] = 'Arşivden yüklendi: {$a}. Dosyaların kalması için değişiklikleri kaydedin.';
$string['zipmainmoved'] = 'Ana program bir klasördeydi ({$a}), şimdi onun dışında: import satırlarını kontrol edin.';
$string['zipproject'] = 'ZIP arşivi olarak proje';
$string['zipreplace'] = 'Dosyaları değiştir';
$string['zipskipped'] = 'Yüklenmedi (IDE proje dosyaları, izin verilmeyen adlar, ikili dosyalar veya 64 KB\'tan büyük dosyalar): {$a}.';
$string['zipupload'] = 'ZIP yükle';
