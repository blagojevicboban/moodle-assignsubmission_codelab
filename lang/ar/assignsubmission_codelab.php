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
 * Strings for component 'assignsubmission_codelab', language 'ar' (Arabic).
 *
 * @package    assignsubmission_codelab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addfile'] = 'إضافة ملف';
$string['allowrun'] = 'يمكن للطلاب تشغيل البرنامج';
$string['autograde'] = 'الدرجة من الاختبارات';
$string['autograde_help'] = 'عند التحديد تكون الدرجة نسبة الاختبارات التي يجتازها المشروع مضروبة في الدرجة القصوى. يشغّل الخادم الاختبارات عندما يسلّم الطالب المشروع (المسودة لا تُقيَّم). الدرجة التي منحها معلم لا تتغير أبداً. يلزم وجود اختبارات ودرجة من نوع «نقطة».';
$string['changefiles'] = 'تغيير ملفات المشروع';
$string['checktests'] = 'فحص الاختبارات';
$string['commentadd'] = 'إضافة تعليق';
$string['commentdelete'] = 'حذف التعليق';
$string['commentdeleteconfirm'] = 'هل تريد حذف هذا التعليق؟';
$string['commentlabel'] = 'تعليق على السطر {$a}';
$string['commentline'] = 'علّق على هذا السطر';
$string['commentoldline'] = 'لم يعد هذا السطر موجوداً في الملف.';
$string['commentpick'] = 'انقر على يسار أرقام الأسطر (أو اضغط Alt+M داخل الشيفرة) لاختيار السطر، ثم اكتب التعليق.';
$string['commentscount'] = 'تعليقات المعلم على الشيفرة: {$a}';
$string['commentsnone'] = 'لا توجد تعليقات بعد.';
$string['commentstitle'] = 'التعليقات على الشيفرة';
$string['commentwhere'] = '{$a->file}، السطر {$a->line}';
$string['confirmdelete'] = 'هل تريد حذف الملف {$a}؟ ستبقى الملفات الأخرى.';
$string['default'] = 'مفعّل افتراضياً';
$string['default_help'] = 'عند التعيين تكون طريقة التسليم هذه مفعّلة افتراضياً في كل الواجبات الجديدة.';
$string['deletefile'] = 'حذف الملف';
$string['editorlabel'] = 'شيفرة الملف';
$string['enabled'] = 'مشروع CodeLab';
$string['enabled_help'] = 'عند التفعيل يكتب الطلاب ويسلّمون مشروعاً من 15 ملفاً على الأكثر بإحدى لغات البرمجة، في محرر الشيفرة CodeLab.';
$string['errorbinary'] = 'يمكن تسليم الملفات النصية فقط.';
$string['errorcommentempty'] = 'التعليق فارغ.';
$string['errorcommentline'] = 'يحتاج التعليق إلى ملف من المشروع وسطر منه.';
$string['errorcommenttoolong'] = 'يتكوّن التعليق من {$a} محرفاً على الأكثر.';
$string['errorcommenttoomany'] = 'الحد الأقصى لعدد التعليقات في التسليم الواحد هو {$a}.';
$string['errorfolders'] = 'لا توجد مجلدات في هذا الواجب: اكتب اسم الملف فقط.';
$string['errorinvalid'] = 'تعذّرت قراءة ملفات المشروع.';
$string['errormainfolder'] = 'لا يمكن أن يكون البرنامج الرئيسي داخل مجلد.';
$string['errorname'] = 'اسم أحد الملفات غير مسموح به أو مستخدم مرتين. استخدم الحروف والأرقام والشرطة السفلية مع امتداد واحد، مثل main.py.';
$string['errornametaken'] = 'يوجد ملف بهذا الاسم من قبل.';
$string['errornosubmission'] = 'لا يوجد تسليم لهذا الطالب.';
$string['errorpath'] = 'الاسم غير مسموح به. استخدم الحروف اللاتينية والأرقام والشرطة السفلية مع امتداد واحد، وقبلها ثلاثة مجلدات على الأكثر، مثل models/Shape.java. لا يجوز أن يكون اسم المجلد prog أو مطابقاً لاسم ملف.';
$string['errorsqlargs'] = 'لا وسائط لاختبارات واجب SQL: احذف الأسطر args:.';
$string['errortestfilelarge'] = 'ملف الاختبارات كبير جداً: الحد الأقصى 48 كيلوبايت.';
$string['errortestfilemany'] = 'يحتوي ملف الاختبارات على أكثر من 20 اختباراً.';
$string['errortestfilenone'] = 'لم يُعثر على أي اختبار في ملف الاختبارات. توضح المساعدة كيف يُكتب الاختبار بهذه اللغة؛ في Java وC# اكتب التوابع فقط، من دون صنف يحيط بها.';
$string['errortestfilesame'] = 'يحمل اختباران في ملف الاختبارات الاسم نفسه.';
$string['errortests'] = 'الاختبارات غير مكتوبة بشكل صحيح: يحتاج كل اختبار إلى مدخلات وسطر === والمخرجات المتوقعة، مع سطر --- بين الاختبارات؛ الحد الأقصى للمدخلات وللمخرجات 4 كيلوبايت.';
$string['errortoolarge'] = 'أحد الملفات أكبر من 64 كيلوبايت.';
$string['errortoomany'] = 'يحتوي المشروع على ملفات أكثر مما يسمح به هذا الواجب.';
$string['errortoomanytests'] = 'يوجد أكثر من 10 اختبارات.';
$string['errortotal'] = 'حجم الملفات كلها معاً أكبر من 384 كيلوبايت.';
$string['errorziplarge'] = 'الأرشيف أكبر من 20 ميغابايت. استبعد المجلدات التي تنشئها بيئة التطوير.';
$string['errorzipnofiles'] = 'لا يحتوي الأرشيف على ملفات نصية يمكن أن تكون جزءاً من المشروع.';
$string['errorzippassword'] = 'الأرشيف محمي بكلمة مرور. أنشئ أرشيفاً من دون كلمة مرور.';
$string['errorzipread'] = 'تعذّرت قراءة الأرشيف. اختر ملف ZIP.';
$string['errorzipsamename'] = 'يحتوي الأرشيف على أكثر من ملف باسم {$a}. لا توضع الملفات في مجلدات، لذلك يمكن استخدام كل اسم مرة واحدة فقط.';
$string['errorzipsamepath'] = 'يحتوي الأرشيف على أكثر من ملف سيكون اسمه {$a} في المشروع.';
$string['errorziptoomany'] = 'عدد الملفات في الأرشيف: {$a->count}، لكن هذا الواجب يسمح بعدد {$a->max}. لم يتغير شيء.';
$string['filename'] = 'اسم الملف';
$string['filenamefolders'] = 'models/Shape.java';
$string['filesoftheproject'] = 'ملفات المشروع';
$string['folders'] = 'السماح بالمجلدات';
$string['folders_help'] = 'عند التحديد يمكن أن تكون ملفات المشروع في مجلدات، بعمق ثلاثة مستويات على الأكثر: الحزم في Java، وModels/ وServices/ في C#، والوحدات في Python وJavaScript، وملفات الترويسة في C وC++. يكتب الطالب المجلد في اسم الملف، مثل models/Shape.java، ويحتفظ أرشيف ZIP المرفوع بمجلداته. لا يكون البرنامج الرئيسي داخل مجلد أبداً. تتطلب المجلدات CodeLab runner 0.46 ولا تعمل مع Jobe.';
$string['input'] = 'مدخلات البرنامج';
$string['lang'] = 'لغة البرمجة';
$string['lang_help'] = 'لغة مشاريع هذا الواجب. لا تتغير لغة مشروع سُلّم من قبل عندما تغيّرها هنا.';
$string['mainfile'] = 'البرنامج الرئيسي';
$string['maxfiles'] = 'الحد الأقصى لعدد الملفات';
$string['maxfiles_help'] = 'أكبر عدد من الملفات يمكن أن يحتويه المشروع، من 1 إلى 15؛ يسمح إصدار أقدم من CodeLab runner بعدد 6. حجم الملفات معاً 384 كيلوبايت على الأكثر. الملف الأول هو البرنامج الرئيسي. تتكون أسماء الملفات من حروف وأرقام وشرطات سفلية مع امتداد واحد. للمجلدات إعداد خاص بها عندما يدعمها الخادم.';
$string['noassist'] = 'من دون مساعدة الكتابة';
$string['noassist_help'] = 'يوقف الإكمال والتلميحات والإصلاحات السريعة في المحرر، كما في الامتحان.';
$string['pluginname'] = 'مشروع CodeLab';
$string['privacy:comments'] = 'تعليقات المعلم';
$string['privacy:metadata:assignmentid'] = 'معرّف الواجب';
$string['privacy:metadata:commentfile'] = 'ملف المشروع الذي يخصه التعليق.';
$string['privacy:metadata:commentline'] = 'سطر الملف الذي يخصه التعليق.';
$string['privacy:metadata:commentpurpose'] = 'يخزّن تعليقات المعلم على أسطر المشروع.';
$string['privacy:metadata:commenttext'] = 'نص التعليق.';
$string['privacy:metadata:commenttime'] = 'وقت كتابة التعليق.';
$string['privacy:metadata:commentuser'] = 'المعلم الذي كتب التعليق.';
$string['privacy:metadata:countpurpose'] = 'عدد ملفات المشروع.';
$string['privacy:metadata:filepurpose'] = 'ملفات مشروع الطالب.';
$string['privacy:metadata:langpurpose'] = 'لغة برمجة المشروع.';
$string['privacy:metadata:submissionpurpose'] = 'معرّف التسليم الذي يربط المشروع بتسليم الطالب.';
$string['privacy:metadata:tablepurpose'] = 'يخزّن وصف المشروع لكل تسليم.';
$string['privacy:metadata:testpurpose'] = 'نتيجة آخر فحص لاختبارات المشروع.';
$string['privacy:path'] = 'المشروع';
$string['renamefile'] = 'إعادة التسمية';
$string['rerunnone'] = 'لا يوجد ما يمكن تشغيله: ليس في الواجب اختبارات أو ليست لدى الطالب ملفات محفوظة.';
$string['reruntests'] = 'تشغيل الاختبارات من جديد';
$string['reruntoomany'] = 'يحتوي المشروع على 15 ملفاً. مع ملف اختبارات يمكن أن يحتوي المشروع على 14 ملفاً على الأكثر، لذلك لا يمكن تشغيل الاختبارات عليه.';
$string['run'] = 'تشغيل';
$string['setmain'] = 'جعله رئيسياً';
$string['setup'] = 'إعداد قاعدة البيانات (SQL)';
$string['setup_help'] = 'للغة MySQL: التعليمات التي تنشئ الجداول والصفوف التي يعمل عليها استعلام الطالب، مثل CREATE TABLE وINSERT. تُنفَّذ قبل الاستعلام، في قاعدة بيانات جديدة كل مرة. يستخدم زر «تشغيل» لدى الطلاب الإعداد نفسه، لذلك يُرسل إلى متصفحاتهم: لا تضع فيه أسراراً. يحتوي الاختبار عندئذ على SQL يُنفَّذ بعد استعلام الطالب (مثل SELECT يفحص جدولاً) والمخرجات المتوقعة من التشغيل كله؛ اترك مدخلات الاختبار فارغة لفحص مخرجات الاستعلام فقط. تأتي الصفوف بالترتيب الذي يعطيه الاستعلام.';
$string['showresults'] = 'يرى الطلاب نتيجة الاختبارات';
$string['showresults_help'] = 'عند التحديد يرى الطالب الذي يفحص الاختبارات عدد الاختبارات الناجحة. لا تُعرض الاختبارات نفسها أبداً. يرى المعلم دائماً نتيجة الملفات المحفوظة.';
$string['similarity'] = 'مشاريع متشابهة';
$string['similarityback'] = 'العودة إلى المشاريع المتشابهة';
$string['similaritycolumn'] = 'التشابه';
$string['similaritycompare'] = 'مقارنة';
$string['similaritycompared'] = 'المشاريع التي قورنت: {$a}.';
$string['similarityfirst'] = 'المشروع الأول';
$string['similaritylevel'] = 'أدنى تشابه';
$string['similaritylimited'] = 'تُعرض الأزواج الأكثر تشابهاً: {$a->shown} من {$a->found}. اختر تشابهاً أعلى لرؤية أزواج أقل.';
$string['similaritymarked'] = 'الأجزاء المتطابقة مميزة ولها الرقم نفسه في الجانبين.';
$string['similaritynone'] = 'لا يوجد مشروعان متشابهان بنسبة {$a}% على الأقل.';
$string['similaritynoparts'] = 'لا توجد دالة أو صنف متطابق بالكامل.';
$string['similaritynote'] = 'تُقارن المشاريع بحسب بنية الشيفرة: لا تُحسب المسافات والتعليقات وأسماء المتغيرات والدوال وترتيب الدوال وملفات البداية. لا يُرسل شيء خارج هذا الموقع. الشيفرة المتشابهة ليست دليلاً على النسخ، خصوصاً في المهام القصيرة: انظر إلى المشروعين وتحدث مع الطلاب قبل أن تقرر.';
$string['similaritypart'] = 'الجزء {$a->number} ({$a->percent}%)';
$string['similarityparts'] = 'الأجزاء المتطابقة';
$string['similarityscore'] = 'التشابه: {$a}%';
$string['similaritysecond'] = 'المشروع الثاني';
$string['similarityshort'] = 'مشاريع فيها شيفرة خاصة أقل من أن تُقارن: {$a}.';
$string['similaritywhere'] = '{$a->file}، الأسطر {$a->from}-{$a->to}';
$string['starter'] = 'ملفات البداية';
$string['starter_help'] = 'الملفات التي يبدأ بها كل مشروع جديد، مثل برنامج فيه أجزاء على الطالب إكمالها. الطالب الذي لا يغيّر شيئاً لم يسلّم شيئاً. اتركه فارغاً ليكون البرنامج الرئيسي فارغاً.';
$string['starterchanges'] = 'التغييرات في ملفات البداية';
$string['starterchangesnote'] = 'مقارنة بملفات البداية كما هي الآن في إعدادات الواجب: - سطر حذفه الطالب، + سطر أضافه الطالب.';
$string['starterstatechanged'] = 'تغيّر';
$string['starterstatedeleted'] = 'محذوف';
$string['starterstatenew'] = 'جديد';
$string['starterstatesame'] = 'لم يتغير';
$string['stepmain'] = 'تتوقف «خطوة» ونقاط التوقف في البرنامج الرئيسي فقط؛ تعمل الملفات الأخرى من دون توقف.';
$string['summary'] = 'الملفات: {$a->files}، {$a->size}، {$a->lang}';
$string['testendmemory'] = 'نفدت الذاكرة';
$string['testendoutput'] = 'طبع البرنامج أكثر من اللازم';
$string['testendstop'] = 'توقف البرنامج قبل انتهاء الاختبار';
$string['testendtime'] = 'انتهى الوقت';
$string['testerrorn'] = 'الاختبار {$a}: لم يكتمل البرنامج (خطأ أو وقت أو ذاكرة)';
$string['testfailedn'] = 'الاختبار {$a}: مخرجات خاطئة';
$string['testfile'] = 'ملف الاختبارات';
$string['testfile_help'] = 'اختبارات وحدة تستدعي دوال المشروع وأصنافه. يشغّلها الخادم مع ملفات الطالب؛ ولكل اختبار قيمة اختبار من الاختبارات أعلاه. حتى 20 اختباراً، للغات Python وJavaScript وJava وC# وC وC++.

* Python: دوال يبدأ اسمها بـ test_، مثل <code>def test_add(): assert_eq(add(2, 3), 5)</code>، بعد <code>from main import add</code>. يعمل assert العادي أيضاً.
* JavaScript: <code>test("adds", () => { assertEq(add(2, 3), 5); });</code>، بعد <code>const {add} = require("./main.js");</code>. على الطالب تصدير الدوال باستخدام module.exports.
* Java: توابع وأسطر import فقط، من دون صنف، مثل <code>void testAdd() { assertEq(Calc.add(2, 3), 5); }</code>
* C#: توابع وأسطر using فقط، من دون صنف، مثل <code>void TestAdd() { AssertEq(Calc.Add(2, 3), 5); }</code>
* C وC++: <code>TEST(adds) { ASSERT_EQ(add(2, 3), 5); }</code>، بعد #include لملف ترويسة من الطالب أو تصريح.

فحوص أخرى: assert_true وassert_false وassert_ne وassert_near (assertTrue وAssertTrue وASSERT_TRUE في اللغات الأخرى). تأتي قيمة البرنامج أولاً ثم القيمة المتوقعة.

مع ملف اختبارات يحتوي المشروع على 14 ملفاً على الأكثر (5 مع إصدار أقدم من CodeLab runner). أخبر الطلاب بالأسماء الدقيقة للملفات والأصناف والدوال. لا يُرسل ملف الاختبارات أبداً إلى متصفح الطالب، لكن شيفرة الطالب تعمل مع الاختبارات، لذلك لا تحمي الدرجة من الاختبارات من الغش المتعمد: انظر إلى الشيفرة أيضاً.';
$string['testfileproblem'] = 'تعذّر بدء اختبارات المعلم مع مشروعك. تأكد من خلوّه من الأخطاء ومن أن أسماء الملفات والأصناف والدوال والمعاملات هي المطلوبة في الواجب.';
$string['testnotrun'] = 'لم يُشغَّل، لأن اختبارات سابقة أوقفت البرنامج';
$string['testpassedn'] = 'الاختبار {$a}: ناجح';
$string['tests'] = 'الاختبارات';
$string['tests_help'] = 'اختبارات يشغّلها الخادم على مشروع الطالب. اكتب مدخلات البرنامج، ثم سطراً من ثلاث علامات يساوي ===، ثم المخرجات المتوقعة. ضع سطراً من ثلاث شرطات --- بين الاختبارات، حتى 10 اختبارات. يمكن أن يبدأ الاختبار بسطر args: ووسائط سطر الأوامر مفصولة بمسافات (علامات الاقتباس المزدوجة تحفظ المسافات داخل الوسيط الواحد)، مثل args: 3 "hello world"؛ الحد الأقصى 16 وسيطاً. تبقى المدخلات والمخرجات المتوقعة على الخادم. لا تُحسب المسافات في نهايات الأسطر ولا الأسطر الفارغة في النهاية.';
$string['testsbusy'] = 'لا يستطيع الخادم تشغيل الاختبارات الآن. حاول مرة أخرى بعد دقيقة.';
$string['testsdone'] = 'شُغّلت الاختبارات على ملفاتك. احفظ المشروع وسلّمه.';
$string['testsnofolders'] = 'لا يستطيع الخادم تشغيل الاختبارات، لأنه لا يقبل ملفات داخل مجلدات.';
$string['testsnone'] = 'ليس في هذا الواجب اختبارات.';
$string['testsof'] = 'الاختبارات: نجح {$a->passed} من {$a->total}';
$string['testsshown'] = 'نجح {$a->passed} من {$a->total} من الاختبارات.';
$string['testunitfailedn'] = 'الاختبار {$a}: فاشل';
$string['zipconfirm'] = 'تحل ملفات الأرشيف محل كل الملفات في المحرر. هل تريد المتابعة؟';
$string['zipdownload'] = 'تنزيل ZIP';
$string['zipfolders'] = 'لا توضع الملفات في مجلدات، لذلك أُهملت مجلدات الأرشيف: راجع الاستيرادات وأسماء الحزم.';
$string['ziploaded'] = 'حُمّل من الأرشيف: {$a}. احفظ التغييرات لتبقى الملفات.';
$string['zipmainmoved'] = 'كان البرنامج الرئيسي داخل مجلد ({$a}) وهو الآن خارجه: راجع ما يستورده.';
$string['zipproject'] = 'المشروع كأرشيف ZIP';
$string['zipreplace'] = 'استبدال الملفات';
$string['zipskipped'] = 'لم تُحمَّل (ملفات مشروع بيئة تطوير، أو أسماء غير مسموح بها، أو ملفات ثنائية، أو ملفات أكبر من 64 كيلوبايت): {$a}.';
$string['zipupload'] = 'رفع ZIP';
