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

$string['assignrole'] = 'تعيين';
$string['defaultperiod'] = 'فترة التسجيل الافتراضية';
$string['defaultperiod_desc'] = 'الطول الافتراضي لإعداد فترة التسجيل الافتراضية (بالثواني).';
$string['enrolledincourserole'] = 'تم التسجيل في عنوان “{$a->course}” باسم “{$a->role}”';
$string['enrolusers'] = 'تسجيل المستخدمين';
$string['error_instance_creation'] = 'وجود مثيل غير نشط من هذا البرنامج المساعد SAML لهذه الدورة "{$a} “، وتنشيطه بدلا من ذلك إنشاء واحدة جديدة';
$string['pluginname'] = 'التسجيل في SAML';
$string['pluginname_desc'] = 'يسمح البرنامج المساعد تسجيل saml للمستخدمين بالتسجيل التلقائي في الدورات عند تسجيل الدخول باستخدام البرنامج المساعد auth/saml استنادا إلى البيانات المقدمة من قبل مزود الهوية. (تأكد من توفير رسم الخرائط للدورة وتعيين الأدوار على إعدادات البرنامج المساعد auth/saml';
$string['saml:config'] = 'تكوين مثيلات تسجيل saml';
$string['saml:enrol'] = 'تسجيل المستخدمين';
$string['saml:manage'] = 'إدارة عمليات تسجيل المستخدمين';
$string['saml:unenrol'] = 'إلغاء تسجيل المستخدمين من الدورة';
$string['saml:unenrolself'] = 'إلغاء التسجيل الذاتي من الدورة';
$string['status'] = 'تمكين تسجيل saml';
$string['status_desc'] = 'السماح بالوصول إلى الدورة التدريبية للمستخدمين المسجلين داخليا.وينبغي الحفاظ على تمكين ذلك في معظم الحالات.';
$string['statusdisabled'] = 'معطل';
$string['statusenabled'] = 'ممكّن';
$string['status_help'] = 'يحدد هذا الإعداد ما إذا كان يمكن تسجيل المستخدمين تلقائيًا عبر تسجيل الدخول saml.';
$string['unenrolselfconfirm'] = 'هل تريد حقا إلغاء التسجيل نفسك من بالطبع "{$a} “?';
$string['unenroluser'] = 'هل تريد حقا إلغاء التسجيل “{$a->user}” من بالطبع "{$a->course} “؟';
$string['unenrolusers'] = 'إلغاء تسجيل المستخدمين';
$string['wscannotenrol'] = 'لا يمكن لمثيل المساعد SAML تسجيل مستخدم في معرف الدورة = {$a->courseid}';
$string['wsnoinstance'] = 'SAML التسجيل المساعد المثال doesn\'t موجود أو معطل للدورة (معرف = {$a->courseid})';
$string['wsusercannotassign'] = 'لديك don\'t الإذن لتعيين هذا الدور ({$a->roleid}) لهذا المستخدم (و) في هذه الدورة (و).';
