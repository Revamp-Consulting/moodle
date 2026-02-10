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

$string['apikey'] = 'مفتاح API';
$string['apikey_desc'] = 'مفتاح أبي ألما الخاص بك (انظر <a href="https://developers.exlibrisgroup.com/alma/apis#defining" target="_blank">https://developers.exlibrisgroup.com/alma/apis#defining</a> للحصول على واحد).';
$string['apinotconfigured'] = 'لم يتم تكوين إعدادات API Alma بشكل كامل. الرجاء الاتصال بمسؤول Moodle ، نقلا عن رسالة (رسائل) الخطأ أعلاه.';
$string['apisettings'] = 'إعدادات واجهة برمجة التطبيقات';
$string['apiurl'] = 'رابط واجهة برمجة التطبيقات';
$string['apiurl_default'] = 'https://api-xx.hosted.exlibrisgroup.com';
$string['apiurl_desc'] = 'عنوان URL لواجهة برمجة تطبيقات Alma الإقليمية وفقًا لـ <a href="https://developers.exlibrisgroup.com/alma/apis#calling" target="_blank">https://developers.exlibrisgroup.com/alma/apis#calling</a>.';
$string['authorsinconfig'] = 'تضمين المؤلفين في نموذج التكوين';
$string['authorsinconfig_desc'] = 'هل يجب أن تتضمن أوصاف الاستشهاد في نماذج تكوين الوحدة أسماء المؤلفين ؟ افتراضيا يتم تضمين عنوان الاقتباس فقط ، لتوفير مساحة على النموذج.';
$string['cachedef_listdata'] = 'ذاكرة التخزين المؤقت Leganto قراءة قائمة/بيانات الاستشهاد جلبت من ألما أبي';
$string['citationbookauthor'] = 'مؤلف الكتاب: {$a}';
$string['citationbooktitle'] = 'عنوان الكتاب: {$a}';
$string['citationchapter'] = 'الفصل: {$a}';
$string['citationcount'] = '{$a} الاستشهاد';
$string['citationcountplural'] = 'إقتباس {$a}';
$string['citationnote'] = 'ملاحظة: {$a}';
$string['codecolumn'] = 'عمود رمز دورة ألما';
$string['codecolumn_desc'] = 'اختياري اسم العمود في الجدول المخصص الذي يحتوي على رموز دورة ألما الخاصة بك';
$string['coderegex'] = 'ألما رمز بالطبع regex';
$string['coderegex_desc'] = 'اختياري. إذا كنت تستخدم رقم معرف مسار Moodle أو الاسم القصير كمصدر للشفرة ، فهذا تعبير عادي (بما في ذلك المحددات) يتطابق مع جزء رمز دورة Alma منه. إذا لم يتم توفير تعبير عادي هنا ، فسيفترض أن الحقل يحتوي على رمز دورة Alma فقط.';
$string['codesettings'] = 'إعدادات التعليمات البرمجية للدورة';
$string['codesource'] = 'مصدر التعليمات البرمجية بالطبع ألما';
$string['codesource_desc'] = 'حدد مصدر رموز دورة ألما الخاصة بك. إذا اخترت استخدام جدول قاعدة بيانات مخصص ، يجب عليك أيضًا تحديد الجدول والأعمدة وتفاصيل سمة الدورة في الحقول أدناه. إذا لم يتم العثور على رمز في الجدول المخصص لدورة معينة ، سيتم التحقق من رقم معرف الدورة كاحتياطي.';
$string['codetable'] = 'جدول قاعدة بيانات مخصص';
$string['codetable_desc'] = 'اختياري. اسم جدول مخصص في قاعدة بيانات Moodle التي تحتوي على رموز دورة Alma تم تعيينها مقابل سمة دورة Moodle.';
$string['contentheader'] = 'اختيار قائمة القراءة';
$string['courseattribute'] = 'سمة الدورة';
$string['courseattribute_desc'] = 'اختياري. سمة بالطبع فريدة من نوعها التي يتم تعيينها ضد رموز دورة ألما الخاصة بك في الجدول المخصص (عادة معرف ، رقم تعريف أو اسم قصير).';
$string['coursecolumn'] = 'عمود الدورة';
$string['coursecolumn_desc'] = 'اختياري. اسم العمود في الجدول المخصص الذي يحتوي على سمة الدورة التي تم تعيينها مقابل رموز دورة Alma الخاصة بك.';
$string['defaultdisplay'] = 'وضع العرض الافتراضي';
$string['defaultdisplay_desc'] = 'بشكل افتراضي ، هل يجب عرض قوائم قراءة جديدة على صفحة منفصلة عبر رابط ، أو مضمنة على صفحة الدورة (انهارت أو تم توسيعها في البداية) ؟';
$string['display'] = 'عرض محتويات قائمة القراءة';
$string['display_help'] = 'إذا اخترت عرض محتويات قائمة القراءة على صفحة الدورة ، فلن يكون هناك رابط لصفحة منفصلة. سيتم عرض الوصف فقط إذا تم التحقق من “وصف العرض في صفحة الدورة”. <br>بالإضافة إلى ذلك ، إذا تم عرض مضمنة وتوسيعها تلقائيًا ، فلن يتم تسجيل إجراءات عرض participants\' (ما لم يتم طي القائمة وإعادة توسيعها). ونتيجة لذلك ، لا ينصح باستخدام وضع العرض هذا بالتزامن مع اكتمال النشاط التلقائي.';
$string['displayinlinecollapsed'] = 'مضمنة على صفحة الدورة (انهار في البداية)';
$string['displayinlineexpanded'] = 'مضمنة على صفحة الدورة (يتم توسيعها تلقائيًا)';
$string['displaypage'] = 'على صفحة منفصلة';
$string['displaypublicnotes'] = 'عرض الملاحظات العامة';
$string['displaypublicnotes_help'] = 'عرض أي ملاحظات عامة مرتبطة بالاستشهادات المحددة.';
$string['errorcodecolumn'] = 'يجب تحديد عمود التعليمات البرمجية إذا كنت تريد استخدام جدول قاعدة بيانات مخصص كمصدر التعليمات البرمجية بالطبع Alma الخاص بك.';
$string['errorcodesource'] = 'يجب توفير كافة تفاصيل الجدول والعمود أدناه إذا كنت ترغب في استخدام جدول قاعدة بيانات مخصص كمصدر التعليمات البرمجية دورة Alma الخاصة بك.';
$string['errorcodetable'] = 'يجب تحديد اسم الجدول إذا كنت تريد استخدام جدول قاعدة بيانات مخصص كمصدر التعليمات البرمجية بالطبع Alma الخاص بك.';
$string['errorcourseattribute'] = 'يجب تحديد سمة بالطبع إذا كنت تريد استخدام جدول قاعدة بيانات مخصص كمصدر التعليمات البرمجية بالطبع Alma الخاص بك.';
$string['errorcoursecolumn'] = 'يجب تحديد عمود الدورة التدريبية إذا كنت تريد استخدام جدول قاعدة بيانات مخصص كمصدر التعليمات البرمجية للدورة Alma.';
$string['generalsettings'] = 'الإعدادات العامة';
$string['includechildcodes'] = 'تضمين رموز فرعية التعريف';
$string['includechildcodes_desc'] = 'تحقق من الروابط الوصفية بالطبع وتشمل رموز دورة ألما المرتبطة بأي دورات الطفل وجدت.';
$string['insufficientapidata'] = 'بيانات غير كافية لاستدعاء طريقة API "{$a->method} “. معلمات مفقودة: {$a->params}.';
$string['invalidapimethod'] = 'طريقة API غير صالحة "{$a} “.';
$string['leganto'] = 'قائمة القراءة: {$a}';
$string['leganto:addinstance'] = 'إضافة قائمة قراءة جديدة';
$string['leganto:view'] = 'عرض محتوى قائمة القراءة';
$string['listname'] = 'اسم قائمة القراءة';
$string['modulename'] = 'ليغانتو قائمة القراءة';
$string['modulename_help'] = '<p>تمكن وحدة قائمة القراءة ليغانتو المعلم من تضمين مجموعة مختارة من الاستشهادات من قوائم القراءة المرتبطة ليغانتو مباشرة ضمن محتوى الدورة. </p><p>يمكن عرض قائمة القراءة إما في صفحة منفصلة ، مرتبطة ، أو مضمنة في صفحة الدورة نفسها (مخفية في البداية ، مع رابط لتبديل الرؤية). </p>';
$string['modulename_link'] = 'شكل/ليغانتو/عرض';
$string['modulenameplural'] = 'قوائم القراءة ليغانتو';
$string['nolists'] = 'عذرا ، لا توجد قوائم قراءة مقترنة بهذا {$a}.';
$string['page-mod-leganto-view'] = 'الصفحة الرئيسية لوحدة قائمة القراءة';
$string['page-mod-leganto-x'] = 'أي صفحة وحدة قائمة القراءة';
$string['pluginadministration'] = 'ليغانتو قراءة قائمة الإدارة';
$string['pluginname'] = 'ليغانتو قائمة القراءة';
$string['privacy:metadata'] = 'لا تقوم وحدة قائمة القراءة Leganon بتخزين أي بيانات شخصية';
$string['requiremodintro'] = 'تتطلب قراءة وصف القائمة';
$string['requiremodintro_desc'] = 'تمكين هذا الخيار إذا كنت تريد إجبار المستخدمين على إدخال وصف لكل قائمة قراءة.';
$string['sectionheading'] = '{$a->name} {$a->count}';
$string['selectcitations'] = 'اختر الاقتباسات من “{$a}”';
$string['settingnotconfigured'] = 'خطأ: إعداد المشرف وحدة Leganto “{$a}” فارغة أو غير مهيأة بشكل خاطئ.';
$string['showhide'] = 'إظهار/إخفاء قائمة القراءة';
$string['viewcitation'] = 'عرض سجل الاقتباس في ليغانتو';
$string['viewonline'] = 'عرض على الإنترنت';
$string['yearregex'] = 'رمز السنة regex';
$string['yearregex_desc'] = 'اختياري. هذا تعبير عادي (بما في ذلك المحددات) يطابق جزء رمز السنة من أرقام معرف الدورة أو الأسماء القصيرة (سيتم التحقق من كلاهما) ، ويمكن استخدامه بغض النظر عن مصدر رموز دورة ألما. إذا لم يتم توفير تعبير عادي هنا ، فسيفترض أنه لا يوجد رمز عام ، وسيتم استخدام أحدث إصدار من كل قائمة.';

// Text not changed
