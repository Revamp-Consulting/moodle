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

$string['insertimage'] = 'إدراج صورة';
$string['insertlink'] = 'إدراج ملف';
$string['pluginname'] = 'ماركلار';
$string['preferences'] = 'تفضيلات محرر Marklar';
$string['preferencesformat'] = 'تنسيقات نص إضافية ليتم تحريرها أيضا مع Marklar';
$string['preferencesformat_help'] = 'Marklar يدعم أصلا النصوص المنسقة Markdown. ويمكن استخدامه أيضا لتحرير النصوص في أشكال أخرى. حدد جميع تنسيقات النص الإضافية التي تريد تحريرها باستخدام Marklar أيضًا. افتراضيا ، يتم استخدام Marklar لصيغة مودل لصناعة السيارات والنص عادي تنسيق الحقول. لتحرير HTML ، سيتم استخدام محرر نص غني آخر (مثل أتو أو تينيمس).';
$string['previewloading'] = 'جاري تحميل المعاينة...';
$string['previewoff'] = 'تعديل';
$string['previewon'] = 'معاينة';
$string['privacy:export:preferences:format'] = 'ما إذا كنت تفضل استخدام Marklar لتحرير النصوص مع بناء الجملة {$a->format}.';
$string['syntax-format0'] = '<p>يسمح تنسيق Moodle التلقائي بكتابة النص بشكل طبيعي ، كما لو كنت ترسل رسالة بريد إلكتروني نص عادي. سيتم الاحتفاظ بفواصل الأسطر. لا يزال بإمكانك تضمين رمز HTML إذا كنت تريد ذلك وسيتم تطبيقه. </p>';
$string['syntax-format1'] = '< / a > </code></dd> <dl> <dt>الروابط</dt> <dd><code>< a href =” https://example.com">Link النص <dt>التوكيد و الأهمية</dt> <dd><code>< em > النص المحدد < / em > </code></dd> <dd><code>< strong > النص شديد الأهمية < / strong > </code></dd> <dt>العناوين</dt> <dd><code>< h2 > المستوى 2 < /h2 ></code></dd> < / h2 > </code></dd> </dl><dd><code>المستوى 3</code></dd> < h3 > <dt>الفقرات وفواصل الأس <dd><code>< p >طر الفقرة < / p > </code></dd> فاصل سطر</dt> <dd><code>< br >';
$string['syntax-format2'] = 'يكون<p>هذا التنسيق مفيدًا عندما تحتاج إلى تضمين الكثير من التعليمات البرمجية أو HTML التي تريد عرضها تمامًا كما كتبتها. لا يزال يترجم المسافات وخطوط جديدة ، ولكن بخلاف ذلك النص الخاص بك isn\'t لمست. </p>';
$string['syntax-format4'] = '<dl> <dt>الوصلات</dt> <dd><code>[نص الوصلة] (https://example.com)</code></dd> <dd><code>[نص الوصلة] (https://example.com “عنوان الوصلة”)</code></dd> <dt>التأكيد والأهمية</dt> <dd><code>النص المحدَّد_</code></dd> <dd><code>* النص المحدَّد *</code></dd> <dd><code>__ النص البالغ الأهمية__</code></dd> <dd>< رمز > * * نص مهم للغاية * *</code></dd> <dt>العناوين</dt> <dd><code># # # # المستوى 2 #</code></dd> <dd><code># # # المستوى 3 # # #</code></dd> <dt>الفقرات وفواصل الأسطر</dt> <dd>مفصولة بخط فارغ. بالنسبة إلى فاصل الأسطر ، ضع نهاية السطر بمسافتين أو أكثر. </dd> <dt>Blockquotes</dt> <dd><code>> على غرار البريد الإلكتروني لق <dt>وائم</dt> الاقتباس</code></dd> <dd><code>* البند قائمة النقطية</code></dd> <dd><code>1. عنصر القائمة المرقمة</code></dd> <dt>تنسيق مسبق</dt> <dd><code>`function_name () `</code>(مضمنة)</dd> <dd><code>code_block ()</code>(مسافة بادئة مع أربعة مسافات)</dd> <dt>القاعدة الأفقية</dt> <dd><code>-</code></dd> <dd><code>* * *</code></dd> <dt>HTML</dt> <dd>لأي ترميز لا تغطيها بناء الجملة Markdown ، ببساطة استخدام HTML الخام. </dd> <dd><code>< span class = “label label-info” >لاحظ < / span > </code></dd> <dd><code>< img class = “img-responsive” src = “...” alt = “...” / > </code></dd> </dl> <hr> <p><a target="_blank" href="https://daringfireball.net/projects/markdown/syntax">وثائق بناء الجملة Markdown كاملة</a></p>';
$string['syntaxloading'] = 'جاري تحميل تعليمات بناء الجملة...';
$string['syntaxoff'] = 'إخفاء بناء الجملة';
$string['syntaxon'] = 'إظهار بناء الجملة';
