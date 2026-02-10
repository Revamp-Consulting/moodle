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

$string['bulkenrol:enrolusers'] = 'استخدام تسجيل المستخدم بالجملة';
$string['bulkenrol_form_intro'] = 'هنا ، يمكنك تسجيل عدد كبير من المستخدمين في الدورة الدراسية الخاصة بك. يتم تحديد المستخدم الذي سيتم تسجيله من خلال عنوان البريد الإلكتروني الخاص به المخزنة في حسابه الموودل.';
$string['enrolplugin'] = 'البرنامج المساعد للتسجيل';
$string['enrolplugin_desc'] = 'طريقة التسجيل المستخدمة في التسجيل بالجملة للمستخدمين. إذا لم تكن طريقة التسجيل التي تم تكوينها نشطة/تضاف في الدورة عندما يكون عدد المستخدمين المسجلين بالجملة ، يتم إضافة/تفعيلها تلقائيا.';
$string['enrol_users'] = 'تسجيل المستخدمين';
$string['enrol_users_successful'] = 'نجاح تسجيل المستخدم بالجملة';
$string['error_check_is_already_member'] = 'خطأ في التحقق مما إذا كان المستخدم (<em>{$a->email}</em>) عضوًا بالفعل في المجموعة (<em>{$a->groupname}</em>). {$a->error}';
$string['error_enrol_user'] = 'حدثت مشكلة عند تسجيل المستخدم بالبريد الإلكتروني <em>{$a->email}</em> إلى الدورة.';
$string['error_enrol_users'] = 'حدثت مشكلة عند تسجيل المستخدمين في الدورة.';
$string['error_exception_info'] = 'معلومات الاستثناء';
$string['error_getting_user_for_email'] = 'حدثت مشكلة عند الحصول على سجل المستخدم عنوان البريد الإلكتروني <em>{$a}</em> من قاعدة البيانات.';
$string['error_group_add_member'] = 'حدثت مشكلة عند إضافة المستخدم بالبريد الإلكتروني <em>{$a->email}</em> إلى مجموعة الدورات <em>{$a->group}</em> .';
$string['error_group_add_members'] = 'حدثت مشكلة عند إضافة المستخدمين إلى مجموعة (مجموعات) الدورة.';
$string['error_invalid_email'] = 'تم العثور على عنوان بريد إلكتروني غير صالح في السطر {$a->row} (<em>{$a->email}</em>). سيتم تجاهل هذا الخط.';
$string['error_more_than_one_record_for_email'] = 'أكثر من حساب مستخدم Moodle موجود مع عنوان البريد الإلكتروني <em>{$a}</em>م > وجدت. سيتم تجاهل<br /> هذا الخط ، لن يتم تسجيل أي من مستخدمي Moodle الحاليين.';
$string['error_no_email'] = 'لم يتم العثور على عنوان بريد إلكتروني في السطر {$a->line} (<em>{$a->content}</em>). سيتم تجاهل هذا الخط.';
$string['error_no_record_found_for_email'] = 'لا يوجد حساب مستخدم Moodle موجود مع عنوان البريد الإلكتروني <em>{$a}</em>. سيتم تجاهل<br />هذا الخط ، هناك won\'t يكون حساب مستخدم مودل تم إنشاؤه على ذبابة.';
$string['error_usermails_empty'] = 'قائمة عناوين البريد الإلكتروني فارغة. الرجاء إضافة عنوان بريد إلكتروني واحد على الأقل.';
$string['hints'] = 'تلميحات';
$string['parameter_empty'] = 'المعلمة فارغة';
$string['pluginname'] = 'تسجيل المستخدم بالجملة';
$string['privacy:metadata'] = 'يعمل البرنامج المساعد لتسجيل المستخدم بالجملة كأداة لتسجيل المستخدمين في الدورات ، ولكن لا يخزن أي بيانات شخصية.';
$string['row'] = 'صف';
$string['user_enroled'] = 'تسجيل المستخدم';
$string['user_enroled_already'] = 'المستخدم مسجل بالفعل';
$string['user_enroled_yes'] = 'سيتم تسجيل المستخدم';
$string['user_groups'] = 'عضوية المجموعة';
$string['user_groups_already'] = 'مستخدم عضو بالفعل';
$string['user_groups_yes'] = 'تمت إضافة المستخدم إلى المجموعة';
$string['usermails'] = 'قائمة عناوين البريد الإلكتروني';
$string['usermails_help'] = 'لتسجيل مستخدم Moodle موجود في هذه الدورة ، إضافة عنوان البريد الإلكتروني الخاص به إلى هذا النموذج ، مستخدم واحد/عنوان البريد الإلكتروني لكل سطر. <br /><br />مثال:<br />alice@example.com<br />bob@example.com<br /><br />اختياريًا ، يمكنك إنشاء مجموعات وإضافة المستخدمين المسجلين إلى المجموعات. كل ما عليك القيام به هو إضافة سطر عنوان مع علامة التجزئة واسم group\'s ، وفصل قائمة المستخدمين. <br /><br />مثال:<br /># المجموعة 1<br />alice@example.com<br />bob@example.com<br />#<br />المجموعة<br />2';
$string['users_to_enrol_in_course'] = 'المستخدمون الذين سيتم تسجيلهم في الدورة';
