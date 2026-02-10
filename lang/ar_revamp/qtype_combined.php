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

$string['controlnamegapselect'] = 'مربع منسدل';
$string['controlnamegapselectplural'] = 'مربعات منسدلة';
$string['correct_choice_embed_code'] = '[[{$a->qid}: {$a->qtype}: {الاختيار الصحيح}]]';
$string['embeddedquestionremovedfromform'] = 'تمت إزالة سؤال واحد أو أكثر من الأسئلة المضمنة من نص السؤال. لا يزال يتم عرض بيانات الأسئلة لهذه الأسئلة أدناه ، ولكن سيتم إزالتها بشكل دائم عند الضغط على \'Verify نص السؤال ..\' أو ضع رموز التضمين مرة أخرى في نص السؤال مرة أخرى.';
$string['err_accepts_vertical_or_horizontal_layout_param'] = '<p>يسمح لك نوع السؤال \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com بتحديد تخطيط نوع سؤالك على النحو التالي:<ul> <li>[[{معرّف السؤال}: [[[معرّف السؤال}: [v]]] عمودي أو</li> <li>[[{معرّف السؤال}: RPHT3 @testthistranslate. com: h]] أفقي. </li></ul> <p>يجب أن لا تدخل أي شيء آخر بعد القولون الثاني. </p>';
$string['err_duplicateids'] = 'يجب أن يكون لكل مثيل أسئلة مضمن معرف مختلف. لقد استخدمت المعرّفات التالية لأكثر من سؤال \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com.';
$string['err_fillinthedetailsforsubq'] = 'تحتاج إلى ملء التفاصيل لوصف السؤال الفرعي \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com.';
$string['err_fillinthedetailshere'] = 'تحتاج إلى ملء التفاصيل لهذا السؤال الفرعي.';
$string['err_insufficientnoofcodeparts'] = 'خطأ ، التعليمات البرمجية الخاصة بك لتضمين عنصر تحكم السؤال \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com يحتوي على عدد قليل جدا من الأجزاء المفصولة النقطتين. يجب أن يكون لديك على الأقل معرف المسافة البادئة للسؤال ، متبوعًا بمعرّف نوع السؤال.';
$string['err_invalid_number'] = 'يتوقع نوع السؤال \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com رقمًا بعد معرف نوع السؤال ، يجب أن يكون رمز التضمين الخاص بك [[{معرف سؤالك}: [a number here}]]';
$string['err_invalidquestionidentifier'] = 'يتكون رمز معرف السؤال الخاص بك من واحد أو أكثر من الأحرف الأبجدية الرقمية.';
$string['err_invalid_width_specifier_postfix'] = '<p>يسمح لك نوع السؤال \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com بتحديد عرض نوع سؤالك على النحو التالي:<ul> <li>[[{معرف السؤال}::: :____]] حيث يعتمد عرض مربع الإدخال على عدد أو</li> <li>[[{معرف السؤال}: {$a} :__ 10__]] حيث يعتمد عرض مربع الإدخال على الرقم. </li></ul> <p>يجب أن لا تدخل أي شيء آخر بعد القولون الثاني. </p>';
$string['err_questionidentifiertoolong'] = 'اسم السؤال الفرعي \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com طويل جدا. يمكنك استخدام ما يصل إلى 10 أحرف أبجدية رقمية.';
$string['err_subq_not_included_in_question_text'] = 'يبدو أنك أزلت هذا السؤال من نص السؤال. تضمين هذا السؤال في النموذج مع الرمز {$a} أو سيتم إزالته عند إرسال هذا النموذج مرة أخرى.';
$string['err_thisqtypecannothavemorethanonecontrol'] = 'لقد حاولت تضمين أكثر من عنصر تحكم واحد لنوع السؤال \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com مع اسم مثيل السؤال. يسمح لك نوع السؤال هذا بتضمين عنصر تحكم واحد لكل مثيل سؤال فقط.';
$string['err_thisqtypedoesnotacceptextrainfo'] = 'يتم تضمين نوع السؤال هذا مع الرمز [[{معرف سؤالك}: {$a}]]. يجب عدم تضمين أي شيء بعد معرف qtype ، حتى النقطتين الثانية.';
$string['err_unrecognisedqtype'] = 'معرف نوع السؤال \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com الذي أدخلته في التعليمات البرمجية المضمنة.';
$string['err_weightingsdonotaddup'] = 'الأوزان للأسئلة الفرعية لا تضيف ما يصل إلى 1.';
$string['err_you_must_provide_third_param'] = 'يجب توفير معلمة ثالثة لنوع السؤال {$a}.';
$string['err_youneedmorechoices'] = 'تحتاج إلى إدخال خيارين أو أكثر.';
$string['incorrectfeedback'] = 'تغذية راجعة لأي إجابة غير صحيحة';
$string['noembeddedquestions'] = 'لقد حذفت جميع عناصر الأسئلة الفرعية المضمنة من نص السؤال!';
$string['nosubquestiontypesinstalled'] = 'يسمح نوع السؤال هذا بمزيج وظائف أنواع الأسئلة الأخرى. تحتاج إلى تثبيت واحد على الأقل من أنواع الأسئلة الأخرى التي سيتم استخدامها كأسئلة فرعية. راجع <a href="https://moodle.org/plugins/view.php?plugin=qtype_combined">الإدخال في المكونات في ديسيبل</a> لمزيد من التفاصيل وقائمة أنواع الأسئلة التي يمكن استخدامها كأسئلة فرعية.';
$string['pluginname'] = 'جنبا إلى جنب';
$string['pluginnameadding'] = 'إضافة سؤال مشترك';
$string['pluginnameediting'] = 'تحرير سؤال مشترك';
$string['pluginname_help'] = 'قم بإنشاء سؤال يحتوي على حقول استجابة مضمنة في نص سؤالك. اعتمادا على أنواع الأسئلة الفرعية المثبتة في مودل الخاص بك قد تطلب من الطالب إدخال قيمة رقمية أو نصية أو تحديد قيمة من عدد من الخيارات. سيتم استبدال رموز تضمين في نص السؤال إما خانات الاختيار ، مربعات الاختيار أو حقل إدخال النص حتى يتمكن الطالب من إدخال إجابته. عند إنشاء سؤال جديد ، يتم إضافة جميع الرموز لتضمين أنواع الأسئلة الفرعية المتاحة تلقائيًا إلى نص السؤال كأمثلة للرموز التي يمكنك استخدامها. وفي الوقت نفسه ، تظهر أجزاء النموذج المناسبة لتحديد الخيارات لكل سؤال أسفل حقل إدخال نص السؤال. قم بتحرير نص السؤال وتغيير الرموز الموجودة في نص السؤال لتغيير أنواع الأسئلة الفرعية التي سيتم تضمينها في نص السؤال ثم اضغط على زر “التحقق من نص السؤال وتحديث النموذج” لعرض الأجزاء الصحيحة من النموذج لتعديل إعدادات الأسئلة الفرعية.';
$string['pluginname_link'] = 'سؤال/نوع/مجتمعة';
$string['pluginnamesummary'] = 'نوع سؤال مشترك يسمح بتضمين حقول الرد لمختلف الأسئلة الفرعية المتاحة في نص السؤال. اعتمادا على أنواع الأسئلة التي قمت بتثبيتها ، يمكن للطالب إدخال إجابة نصية رقمية أو قصيرة أو اختيار إجابة أو إجابات باستخدام خانة اختيار أو خانات اختيار.';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي المشترك بتخزين أي بيانات شخصية.';
$string['subqheader'] = '\'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com إدخال:';
$string['subqheader_not_in_question_text'] = '\'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com إدخال 4x@testthistranslatequote .com (غير مضمّن في نص السؤال).';
$string['subquestiontypenotinstalled'] = 'أنت تحاول استخدام سؤال مشترك مع نوع سؤال فرعي \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com غير مثبت.';
$string['updateform'] = 'التحقق من نص السؤال وتحديث النموذج';
$string['validationerror'] = 'جزء من إجابتك يتطلب الاهتمام: {$a}';
$string['validationerror_multiplecontrols'] = 'المدخلات {$a->controlnos} ({$a->controlname}) -';
$string['validationerrors'] = 'أجزاء من إجابتك تتطلب الاهتمام: {$a}';
$string['validationerror_singlecontrol'] = 'المدخلات {$a->controlno} ({$a->controlname}) -';
$string['vertical_or_horizontal_embed_code'] = '[[RPHT1@testthistranslate.com: RPHT2@testthistranslate.com: v]] أو [[[[: 1]] اعتمادا على ما إذا كنت تريد وضع الخيارات عموديا أو أفقيا.';
$string['weighting'] = 'الترجيح';
$string['widthspecifier_embed_code'] = '[[RPHT1@testthistranslate.com: RPHT2@testthistranslate.com: {محدد العرض}]] أو فقط [[[';
$string['yougot1right'] = '1 من إجاباتك صحيحة.';
$string['yougotnright'] = '{$a->num} من إجاباتك صحيحة.';
