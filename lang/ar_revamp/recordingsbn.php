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

$string['config_general'] = 'التكوين العام';
$string['config_general_description'] = 'يتم استخدام هذه الإعدادات <b>دائمًا</b>';
$string['config_include_deleted_activities_default'] = 'تضمين التسجيلات من الأنشطة المحذوفة بشكل افتراضي';
$string['config_include_deleted_activities_default_description'] = 'إذا تم تمكين جدول التسجيل سيتضمن التسجيلات التي تنتمي إلى الأنشطة المحذوفة إذا كان هناك أي.';
$string['config_include_deleted_activities_editable'] = 'تضمين التسجيلات من الأنشطة المحذوفة ميزة يمكن تحريرها';
$string['config_include_deleted_activities_editable_description'] = 'تضمين التسجيلات من الأنشطة المحذوفة افتراضيا يمكن تحريرها عند إضافة recordingbn أو تحديثها.';
$string['config_ui_html_default'] = 'واجهة المستخدم كما يتم تمكين هتمل افتراضيا';
$string['config_ui_html_default_description'] = 'إذا تم تمكين جدول التسجيل يظهر في HTML عادي افتراضيا.';
$string['config_ui_html_editable'] = 'واجهة المستخدم كميزة HTML يمكن تحريرها';
$string['config_ui_html_editable_description'] = 'يمكن تحرير واجهة المستخدم كقيمة html افتراضيًا عند إضافة المثيل أو تحديثه.';
$string['event_recording_deleted'] = 'تم حذف التسجيل';
$string['event_recording_published'] = 'نشر التسجيل';
$string['event_recording_unpublished'] = 'تسجيل غير منشور';
$string['event_resource_page_viewed'] = 'صفحة التسجيلات BN التي تمت مشاهدتها';
$string['migration_data_migration'] = 'ترحيل البيانات';
$string['migration_error_dependency'] = 'تعمل عمليات الترحيل فقط مع بيغبلوبوتونبن 2.2 والإصدارات الأحدث';
$string['migration_status_completed'] = 'اكتملت عملية الترحيل';
$string['migration_status_found'] = 'وجدت';
$string['migration_status_inprocess'] = 'عملية الهجرة قيد التنفيذ';
$string['migration_status_migrated'] = 'هاجر';
$string['migration_status_notfound'] = 'غير موجود';
$string['migration_status_skipped'] = 'تخطي';
$string['mod_form_field_include_deleted_activities'] = 'تضمين التسجيلات من الأنشطة المحذوفة';
$string['mod_form_field_ui_html'] = 'إظهار الجدول في هتمل عادي';
$string['modulename'] = 'التسجيلات BN';
$string['modulename_help'] = 'استخدام وحدة RecordingsBN كمورد لتوفير الوصول إلى تسجيلات BigBlueButton المتعلقة بهذه الدورة.';
$string['modulename_link'] = 'التسجيلات BN/عرض';
$string['modulenameplural'] = 'التسجيلات BN';
$string['norecordingsbns'] = 'لا توجد مثيلات من تسجيلات BN';
$string['pluginadministration'] = 'إدارة السجلات';
$string['pluginname'] = 'التسجيلات BN';
$string['privacy:metadata:recordingsbn'] = 'الوظيفة الوحيدة لهذا البرنامج المساعد هو تقديم عرض للتسجيلات التي تم إنشاؤها وإدارتها من قبل BigBlueButtonBN. لا يخزن أي بيانات شخصية.';
$string['recordingsbn'] = 'التسجيلات BN';
$string['recordingsbn:addinstance'] = 'إضافة مورد جديد مع تسجيلات التشغيل';
$string['recordingsbnname'] = 'اسم التسجيلات';
$string['recordingsbnname_help'] = 'يوفر RecordingsBN قائمة تسجيلات التشغيل في خادم BigBlueButton توفير الوصول المباشر إليها.';
$string['recordingsbn:view'] = 'عرض التسجيلات';
$string['view_delete_confirmation'] = 'هل أنت متأكد من حذف هذا التسجيل ؟';
$string['view_dependency_error'] = 'يجب أن يكون لديك وحدة النشاط بيغبلوبوتونبن مثبتة';
$string['view_deprecated_call_to_action'] = 'ترحيل كافة المثيلات';
$string['view_deprecated_info_admin'] = 'منذ الإصدار 2.2 ، من الممكن استخدام مثيلات BigBlueButtonBN للحصول على وظيفة RecordingsBN عن طريق تكوينها كـ “تسجيلات فقط”.';
$string['view_deprecated_info_user'] = 'قد تجد في هذه الدورة نفسها مثيل من BigBlueButtonBN الذي يحل محل هذا المورد.';
$string['view_deprecated_migrate'] = 'يمكن ترحيل المثيلات الحالية من RecordingsBN عن طريق إنشاء في نفس الدورة وقسم مثيل المقابلة من BigBlueButtonBN في وضع “التسجيلات فقط”. <br><br>كن على علم أن كل منهم يتم ترحيلهم في وقت واحد ولا يمكن إعادة العملية.';
$string['view_deprecated_msg_admin'] = 'تم إهمال RecordingsBN ويمكن استخدامه فقط مع بيغبلوبوتونبن 2.1.x.';
$string['view_deprecated_msg_user'] = 'تم إيقاف هذا البرنامج المساعد. الرجاء الاتصال بالدعم الفني.';
$string['view_duration_min'] = 'دقيقة';
$string['view_head_actionbar'] = 'شريط الأدوات';
$string['view_head_activity'] = 'نشاط';
$string['view_head_course'] = 'دورة';
$string['view_head_date'] = 'تاريخ';
$string['view_head_description'] = 'وصف';
$string['view_head_duration'] = 'مدة';
$string['view_head_length'] = 'طول';
$string['view_head_recording'] = 'تسجيل';
$string['view_noguests'] = 'وحدة RecordingsBN ليست مفتوحة للضيوف';
$string['view_no_recordings'] = 'لا توجد تسجيلات لإظهارها';
