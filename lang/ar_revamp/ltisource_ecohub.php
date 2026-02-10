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

$string['abb_not_avaiable'] = 'غير ناص/أ';
$string['cachedef_mod_ltisource_ecohub_configfile'] = 'ذاكرة التخزين المؤقت لموقع ملف تكوين مصدر EcoHub LTI';
$string['cachedef_mod_ltisource_ecohub_configsettings'] = 'ذاكرة التخزين المؤقت إعدادات تكوين مصدر إيكوهب LTI ، باستثناء خريطة LTI';
$string['cachedef_mod_ltisource_ecohub_ltimap'] = 'ذاكرة التخزين المؤقت خريطة المعلمة LTI المصدر EcoHub LTI';
$string['config_error_asdomain_invalid'] = 'ملف التكوين {$a} حقل إلزامي as_domain ليس عنوان ورل صالح';
$string['config_error_config_not_found'] = 'لم يتم العثور على ملف التكوين config.json';
$string['config_error_file_newer'] = 'ملف التكوين {$a->filename} هو أحدث ({$a->newversion}) من معتمد (';
$string['config_error_file_not_found'] = 'لم يتم العثور على ملف التكوين {$a}';
$string['config_error_file_not_json'] = 'ملف التكوين {$a} ليس ملف JSON صالح';
$string['config_error_missing_fields'] = 'ملف التكوين {$a} مفقود الحقول الإلزامية (الإصدار ، as_domain)';
$string['config_error_title'] = 'تهيئة EcoHub';
$string['ecohubltiinvalid'] = 'حدث خطأ أثناء إطلاق LTI. {$a}';
$string['ecohubltilaunch'] = 'حدث خطأ أثناء تشغيل LTI. تعذر حل معلمات EcoHub.';
$string['launch_enabled'] = 'ممكّن';
$string['launch_enabled_desc'] = 'يجب تمكين لإطلاق LTI على Laerdal EcoHub.';
$string['lti_param_invalid_empty_error'] = 'يجب أن تحتوي المعلمة {$a} على قيمة.';
$string['lti_param_invalid_error'] = 'المعلمة {$a->param} مع القيمة {a->value} غير صالحة.';
$string['lti_param_invalid_not_guid_error'] = 'المعلمة {$a->param} هي {$a->value} يتوقع GUID.';
$string['lti_param_invalid_not_in_range_error'] = 'المعلمة {$a->param} هي {$a->value} وهي خارج النطاق. المدى هو {$a->range}.';
$string['lti_param_not_allowed_error'] = 'يجب عدم تعديل المعلمة {$a->param}.';
$string['pluginhelp'] = 'البرنامج المساعد EcoHub LTI Source يشبه المكون الإضافي للأداة الخارجية. فإنه يجعل من الممكن إضافة دورة طبية ليردال كنشاط.';
$string['pluginname'] = 'مصدر إيكوهب LTI';
$string['settings_as_domain'] = 'نقطة النهاية للتكوين التكميلي';
$string['settings_developer_file_info'] = 'معلومات ملف التكوين';
$string['settings_developer_file_modified'] = 'آخر تعديل: {$a}';
$string['settings_developer_file_name'] = 'اسم الملف الكامل: {$a}';
$string['settings_developer_heading'] = 'وضع المطور';
$string['settings_file_version'] = 'إصدار التكوين الذي تم الحصول عليه من ملف التكوين';
$string['settings_general_heading'] = 'الإعدادات العامة';
$string['settings_general_readonly'] = 'يحدد ملف التكوين تكوين للقراءة فقط لا يمكن تحريره.';
$string['settings_param_map_description'] = 'يتم تقييم التعبير * * {$a->mapping} * * وإدراجه في المعلمة LTI * * {$a->param} * * قبل بدء الدورة. بالنسبة لهذا المستخدم ، يكون التعيين: * * {$a->expression} * *';
$string['settings_param_map_description_error'] = 'خطأ: لا يمكن تقييم التعبير * * {$a->mapping} * *!';
$string['settings_param_map_description_static'] = 'يتم إدخال الثابت * * {$a->mapping} * * في معلمة LTI * * {$a->param} * * قبل بدء الدورة.';
$string['settings_param_map_heading'] = 'تعيين المعلمة';
$string['settings_param_map_title'] = 'إدخال خريطة LTI';
$string['settings_param_map_title_warning'] = 'خطأ في التقييم!';
$string['settings_param_map_with'] = '=';
