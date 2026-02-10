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
 * Strings for component 'admin', language 'en', branch 'MOODLE_36_STABLE'
 *
 * @package   admin
 * @copyright 1999 onwards Martin Dougiamas  {@link http://moodle.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addahint'] = 'إضافة تلميح';
$string['addingregexp'] = 'إضافة سؤال تعبير عادي';
$string['addmoreanswers'] = 'إضافة {no} المزيد من الإجابة';
$string['answer'] = 'الإجابة:';
$string['answer1mustbegiven'] = 'لا يمكن أن تكون الإجابة 1 فارغة.';
$string['answermustbegiven'] = 'يجب إدخال إجابة إذا كان هناك درجة أو ردود فعل.';
$string['answerno'] = 'الإجابة: {$a}';
$string['bestcorrectansweris'] = '<strong>أفضل إجابة صحيحة هي:<br /></strong>{$a}';
$string['calculatealternate'] = '(إعادة) حساب إجابات بديلة';
$string['caseno'] = 'لا ، القضية غير مهمة';
$string['casesensitive'] = 'حساسية الحالة';
$string['caseyes'] = 'نعم ، يجب أن تتطابق الحالة';
$string['clicktosubmit'] = 'انقر على زر <strong>التحقق</strong> لإرسال هذه الإجابة <strong>الكاملة</strong> .';
$string['correctansweris'] = '<strong>الجواب الصحيح هو:<br /></strong>{$a}';
$string['correctanswersare'] = '<strong>الإجابات المقبولة الأخرى هي:</strong>';
$string['editingregexp'] = 'تحرير سؤال التعبير العادي';
$string['filloutoneanswer'] = 'يجب أن تكون<strong>الإجابة 1</strong> إجابة صحيحة (الصف = 100 ٪) ولن يتم تحليلها كتعبير عادي.';
$string['hidealternate'] = 'إخفاء الإجابات البديلة';
$string['illegalcharacters'] = '<strong>خطأ! في الإجابات مع درجة > 0 لا يسمح لهذه المعا@@</strong> <em>يدات غير</em> المردود: <strong>{$a}</strong>';
$string['letter'] = 'رسالة';
$string['notenoughanswers'] = 'هذا النوع من الأسئلة يتطلب إجابة واحدة على الأقل';
$string['penaltyforeachincorrecttry'] = 'عقوبة على محاولات غير صحيحة وشراء خطاب أو كلمة';
$string['penaltyforeachincorrecttry_help'] = 'عند تشغيل أسئلتك باستخدام \'Interactive مع سلوك tries\' أو من قبل متعددة ، بحيث يكون للطالب عدة محاولات للحصول على السؤال الصحيح ، ثم هذا الخيار يتحكم في مقدار ما يعاقبون لكل محاولة غير صحيحة. العقوبة هي نسبة من مجموع درجة السؤال ، فإذا كان السؤال يساوي ثلاث علامات ، والعقوبة 0.3333333 ، فإن الطالب يسجل 3 إذا حصل على السؤال في المرة الأولى ، 2 إذا حصل عليه الحق في المحاولة الثانية ، و 1 إذا حصل عليه الحق في المحاولة الثالثة. إذا قمت بتعيين وضع <strong>زر المساعدة</strong> على <strong>رسالة</strong> أو <strong>كلمة</strong> لهذا السؤال ، تنطبق <strong><em>نفس العقوبة</em></strong> في كل مرة ينقر فيها الطالب على زر <strong>شراء حرف/كلمة</strong> .';
$string['pleaseenterananswer'] = 'الرجاء إدخال إجابة.';
$string['pluginname'] = 'التعبير العادي إجابة قصيرة';
$string['pluginnameadding'] = 'إضافة سؤال تعبير عادي';
$string['pluginnameediting'] = 'تحرير سؤال التعبير العادي';
$string['pluginname_help'] = 'انقر بزر الماوس الأيمن على رابط <em>المزيد من التعليمات</em> أدناه لفتح صفحة التعليمات في علامة تبويب/نافذة جديدة.';
$string['pluginname_link'] = 'سؤال/نوع/regexp';
$string['pluginnamesummary'] = 'مثل الإجابة القصيرة ولكن تحليل استجابات student\'s يستند إلى التعبيرات العادية';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي RegExp Type بتخزين أي بيانات شخصية.';
$string['regexp'] = 'التعبير العادي إجابة قصيرة';
$string['regexperror'] = 'خطأ في التعبير العادي:<strong>{$a}</strong>';
$string['regexperrorclose'] = 'مغلق: <strong>{$a}</strong>';
$string['regexperrornopermutations'] = '<strong>خطأ</strong> ، لا توجد كلمات معوّرة داخل أقواس مربعة مزدوجة!';
$string['regexperroroddunderscores'] = '<strong>خطأ</strong> هناك عدد ODD من الشرطات السفلية داخل أقواس مربعة مزدوجة!';
$string['regexperroropen'] = 'فتح: <strong>{$a}</strong>';
$string['regexperrorparen'] = '<strong>خطأ!</strong> تحقق من الأقواس أو الأقواس المربعة!';
$string['regexperrorsqbrack'] = 'أقواس مربعة';
$string['regexperrortoomanypermutations'] = '<strong>خطأ! لا يزيد عن مجموعتين من التقليب المسموح بها لكل إجابة (أقواس مربعة مزدوجة) !</strong>';
$string['regexp_help'] = 'انقر بزر الماوس الأيمن على رابط <em>المزيد من التعليمات</em> أدناه لفتح صفحة التعليمات في علامة تبويب/نافذة جديدة.';
$string['regexp_link'] = 'سؤال/نوع/regexp';
$string['regexpsensitive'] = 'استخدم التعبيرات العادية للتحقق من الإجابات';
$string['regexpsummary'] = 'مثل الإجابة القصيرة ولكن تحليل استجابات student\'s يستند إلى التعبيرات العادية';
$string['settingsformultipletries'] = 'إعدادات للمحاولات المتعددة وشراء الحروف أو الكلمات';
$string['showhidealternate'] = 'إظهار/إخفاء الإجابات البديلة';
$string['showhidealternate_help'] = 'حساب وعرض جميع الإجابات الصحيحة في هذا النموذج ؟ قد يستغرق هذا بعض الوقت على الخادم الخاص بك ، اعتمادًا على عدد وتعقيد التعبيرات العادية التي أدخلتها في حقول الإجابة! من ناحية أخرى ، هي الطريقة الموصى بها للتحقق من أن تعبيرات “الإجابات الصحيحة” مكتوبة بشكل صحيح.';
$string['studentshowalternate'] = 'إظهار البديل';
$string['studentshowalternate_help'] = 'إظهار <strong>جميع</strong> الإجابات البديلة الصحيحة للطالب عند صفحة المراجعة ؟ إذا كان هناك الكثير من الإجابات البديلة الصحيحة التي تم إنشاؤها تلقائيًا ، فإن عرضها جميعًا يمكن أن يجعل صفحة المراجعة طويلة جدًا.';
$string['usehint'] = 'وضع زر التعليمات';
$string['usehint_help'] = 'تحديد وضع آخر غير <strong>بلا</strong> سيؤدي إلى عرض زر للسماح للطالب بالحصول على الحرف أو الكلمة التالية. في الوضع <strong>التكي</strong> في ، سيقول الزر المعروض “ <strong>اشتر الحرف التالي</strong> ” أو “ <strong>اشتر الكلمة التالية</strong> ” وفقًا للوضع الذي اختاره المعلم. لتحديد “تكلفة” شراء حرف أو كلمة ، راجع <strong>عقوبة محاولات غير صحيحة وشراء حرف أو كلمة</strong> إعدادات مزيد من أسفل هذه الصفحة. في وضع <strong>التكيف لا عقوبة</strong> الزر المعروض سوف يقول “ <strong>الحصول على الحرف التالي</strong> ” أو “ <strong>الحصول على الكلمة التالية</strong> ” افتراضيا يتم تعيين قيمة وضع زر التعليمات في <b>لا شيء</b>';
$string['word'] = 'كلمة';
