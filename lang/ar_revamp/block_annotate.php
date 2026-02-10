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

$string['access_default_msg'] = 'فردي (افتراضي). يمكن تغيير هذا في التهيئة.';
$string['access_set_to_msg'] = 'تعيين الوصول إلى المستند في Annotate إلى:';
$string['access_shareuser_msg'] = 'مالك المستند:';
$string['access_shareuser_msg_dft'] = 'لم يتم تعيينها بعد. استخدم التهيئة.';
$string['annotate:accessannotate'] = 'الوصول إلى Annotate';
$string['annotate:addinstance'] = 'إضافة كتلة Annotate';
$string['annotate_api_key_default'] = '';
$string['annotate_api_key_lbl'] = 'مفتاح API للمستخدم';
$string['annotate_api_key_msg'] = 'يمكن العثور على مفتاح API في أسفل صفحة الإعدادات عند تسجيل الدخول إلى Annotate كمستخدم مع وصول API.';
$string['annotate_api_user_default'] = '';
$string['annotate_api_user_lbl'] = 'البريد الإلكتروني لمستخدم واجهة برمجة التطبيقات';
$string['annotate_api_user_msg'] = 'البريد الإلكتروني للمستخدم Annotate مع الوصول إلى API ، وهذا غالبا ما يكون المستخدم الذي تم إصدار الترخيص له.';
$string['annotate_header_config'] = 'قم بتضويب إعدادات الملقم';
$string['annotate_header_description'] = 'هنا يمكنك إدخال المعلمات اللازمة للاتصال بخادم Annotate الخاص بك.';
$string['annotate_moodleId_lbl'] = 'معرف تثبيت مودل';
$string['annotate_moodleId_msg'] = 'لفصل مساحات العمل استنادًا إلى موقع تثبيت Moodle.';
$string['annotate:myaddinstance'] = 'إضافة كتلة Annotate إلى صفحتي الرئيسية';
$string['annotate_server_uri_default'] = 'http://localhost/annotate';
$string['annotate_server_uri_lbl'] = 'عنوان URI لخادم الإيضاح';
$string['annotate_server_uri_msg'] = 'اضبط هذا على خادم Annotate الخاص بك. للاختبار ، إذا كان لديك تثبيت Annotate الافتراضي على نفس الخادم مثل Moodle حاول "http://localhost/annotate “. إذا كان كلا الخوادم على نفس الشبكة الفرعية المحلية ، فيمكنك استخدام عناوين IP المحلية هنا أيضًا ، طالما تم تكوين كل منها لمعرفة عنوانه الخاص.';
$string['annotate_wsuser_token_default'] = '';
$string['annotate_wsuser_token_lbl'] = 'الرمز المميز لمستخدم خدمات ويب';
$string['annotate_wsuser_token_msg'] = 'يجب إنشاء مستخدم Moodle Web Services محدد للسماح لـ Annotate بجلب الملفات من خادم Moodle. يمكن العثور على تعليمات حول هذا في https://moodle.org/plugins/block_annotate';
$string['config_access_label'] = 'دخول';
$string['config_access_label_help'] = 'مع الوصول “الفردي” سيحصل كل مستخدم على مثيل مستقل لكل مورد يصلون إليه وستكون الملاحظات خاصة ما لم يشاركوا المستند صراحة في Annotate. مع وصول “المجموعة” هناك نسخة واحدة للمجموعة التي يملكها المستخدم المحدد أدناه. لا يزال بإمكان الطلاب تقديم ملاحظات خاصة ولكن يمكنهم أيضًا جعل الملاحظات المشتركة مرئية للمستخدمين الآخرين.';
$string['config_group_access'] = 'مجموعة';
$string['config_header_label'] = 'خيارات مشاركة الوثيقة';
$string['config_individual_access'] = 'فرد';
$string['config_shareuser_label'] = 'مالك المستند (مجموعة فقط)';
$string['config_shareuser_label_help'] = 'للوصول إلى “المجموعة” ، يجب توفير البريد الإلكتروني للمستخدم الذي سيمتلك المستند في Annotate. يتم تعيين هذا في كثير من الأحيان إلى مدرب الدورة.';
$string['enter_email_msg'] = 'أدخل البريد الإلكتروني';
$string['invalid_email_msg'] = 'بريد إلكتروني غير صالح';
$string['pluginname'] = 'نوتات';
$string['transfer_error'] = 'خطأ';
$string['transfer_error_msg'] = 'حدثت مشكلة في النقل إلى Annotate لعرض المستند. الرجاء الاتصال بمسؤول الخادم الخاص بك.';
