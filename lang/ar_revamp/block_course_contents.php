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

$string['config_autotitle'] = 'اللقب التلقائي';
$string['config_autotitle_desc'] = 'إذا كان المقطع لا يحتوي على عنوان صريح محدد ، يمكن للكتلة محاولة استخراج العنوان من نص ملخص القسم. يحدد هذا الإعداد السلوك الافتراضي لهذه الميزة في مثيلات الحظر.';
$string['config_autotitle_forced_off'] = 'معطل في جميع الكتل';
$string['config_autotitle_forced_on'] = 'ممكّن في جميع الكتل';
$string['config_autotitle_help'] = 'إذا كان المقطع لا يحتوي على عنوان صريح محدد ، يمكن للكتلة محاولة استخراج العنوان من نص ملخص القسم. إذا بدأ الملخص بعنوان ، فسيستخدم نص العنوان هذا. إذا بدأ الملخص بنص غامق ، فسيتم استخدامه كعنوان للقسم. إذا كان الملخص يتكون من عدة فقرات ، فسيتم استخدام الجزء الأول.';
$string['config_autotitle_label'] = 'استخراج العنوان تلقائيا من نص ملخص القسم';
$string['config_autotitle_optional_off'] = 'اختياري ، تعطيل افتراضيا';
$string['config_autotitle_optional_on'] = 'اختياري ، ممكّن افتراضيًا';
$string['config_blocktitle'] = 'عنوان الحظر';
$string['config_blocktitle_default'] = 'جدول المحتويات';
$string['config_blocktitle_help'] = 'اترك هذا الحقل فارغًا لاستخدام عنوان الكتلة الافتراضي. إذا قمت بتعريف عنوان هنا ، فسيتم استخدامه بدلاً من العنوان الافتراضي.';
$string['config_display_course_link'] = 'رابط صفحة الدورة';
$string['config_display_course_link_desc'] = 'عرض رابط الصفحة الرئيسية بالطبع في الجزء العلوي من جميع الأقسام.';
$string['config_display_course_link_forced_off'] = 'معطل في جميع الكتل';
$string['config_display_course_link_forced_on'] = 'ممكّن في جميع الكتل';
$string['config_display_course_link_help'] = 'سيؤدي ذلك إلى عرض رابط إلى الصفحة الرئيسية للدورة فوق كل روابط قسم الدورة.';
$string['config_display_course_link_optional_off'] = 'اختياري ، تعطيل افتراضيا';
$string['config_display_course_link_optional_on'] = 'اختياري ، ممكّن افتراضيًا';
$string['config_display_course_link_text'] = 'نص رابط صفحة دورة مخصصة';
$string['config_display_course_link_text_desc'] = 'القيمة الافتراضية لرابط الصفحة الرئيسية بالطبع نص مرساة. إذا تركت فارغة ، سيتم استخدام الاسم القصير للدورة.';
$string['config_display_course_link_text_help'] = 'بالطبع الصفحة الرئيسية رابط النص مرساة. إذا تركت فارغة ، سيتم استخدام القيمة الافتراضية على مستوى الموقع ، إلا إذا كانت فارغة أيضًا. في هذه الحالة ، سيتم استخدام الاسم القصير للدورة.';
$string['config_enumerate'] = 'تعداد عناوين الأقسام';
$string['config_enumerate_desc'] = 'يمكن عرض رقم القسم قبل عنوان القسم. يحدد هذا الإعداد القيمة الافتراضية لوضع التعداد في كل مثيل كتلة وما إذا كان يمكن تغييره أم لا.';
$string['config_enumerate_forced_off'] = 'معطل في جميع الكتل';
$string['config_enumerate_forced_on'] = 'ممكّن في جميع الكتل';
$string['config_enumerate_label'] = 'إذا تم تمكين ، يتم عرض رقم المقطع قبل عنوان المقطع';
$string['config_enumerate_optional_off'] = 'اختياري ، تعطيل افتراضيا';
$string['config_enumerate_optional_on'] = 'اختياري ، ممكّن افتراضيًا';
$string['config_enumerate_section_0'] = 'تعداد المقطع العام';
$string['config_enumerate_section_0_desc'] = 'يتحكم هذا الإعداد في وضع التعداد للقسم العام ، والمعروف أيضًا باسم القسم 0.';
$string['config_enumerate_section_0_help'] = 'سيتم تعداد هذا الخيار من القسم الأول ، المعروف عادة باسم القسم 0 أو القسم العام.';
$string['config_enumerate_section_0_label'] = 'ابدأ التعداد من القسم العام.';
$string['course_contents:addinstance'] = 'إضافة كتلة محتويات دورة تدريبية جديدة';
$string['notusingsections'] = 'لا يستخدم تنسيق الدورة هذا الأقسام.';
$string['pluginname'] = 'محتويات الدورة';
