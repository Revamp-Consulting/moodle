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

$string['encoding'] = 'ترميز الملفات';
$string['expiredaction'] = 'إجراءات انتهاء مدة التسجيل';
$string['expiredaction_help'] = 'حدد الإجراء الذي يجب تنفيذه عند انتهاء مدة تسجيل المستخدم. يرجى ملاحظة أن بعض بيانات المستخدم والإعدادات يتم تطهيرها من الدورة أثناء عدم التسجيل في الدورة.';
$string['filelockedmail'] = 'لا يمكن حذف الملف النصي الذي تستخدمه للالتحاق المستندة إلى ملف ({$a}) بواسطة عملية كرون. هذا يعني عادة أن الأذونات خاطئة على ذلك. الرجاء إصلاح الأذونات بحيث Moodle يمكن حذف الملف ، وإلا فإنه قد تتم معالجتها بشكل متكرر.';
$string['filelockedmailsubject'] = 'خطأ هام: ملف التسجيل';
$string['flatfileenrolments'] = 'ملفات الملفات المسطحة (CSV)';
$string['flatfile:manage'] = 'إدارة عمليات تسجيل المستخدمين يدويًا';
$string['flatfilesync'] = 'مزامنة تسجيل الملفات المسطحة';
$string['flatfile:unenrol'] = 'إلغاء تسجيل المستخدمين من الدورة يدويا';
$string['location'] = 'موقع الملف';
$string['location_desc'] = 'حدد المسار الكامل لملف التسجيل. يتم حذف الملف تلقائياً بعد المعالجة.';
$string['mapping'] = 'تعيين دور الملف المسطح';
$string['messageprovider:flatfile_enrolment'] = 'رسائل تسجيل الملفات المسطحة';
$string['notifyadmin'] = 'إعلام المسؤول';
$string['notifyenrolled'] = 'إعلام المستخدمين المسجلين';
$string['notifyenroller'] = 'إعلام المستخدم المسؤول عن التسجيل';
$string['pluginname'] = 'ملف مسطح (CSV)';
$string['pluginname_desc'] = 'ستقوم هذه الطريقة بالتحقق من ملف نصي منسق بشكل خاص ومعالجتها في الموقع الذي تحدده. الملف عبارة عن ملف مفصولة بفواصل يفترض أن يحتوي على أربعة أو ستة حقول لكل سطر: العملية ، الدور ، رقم تعريف المستخدم ، رقم تعريف الدورة [، بدء الوقت [، وقت النهاية]]] حيث: * العملية - إضافة | ديل * دور - طالب | المعلم | teacheredit * معرف المستخدم - رقم تعريف في جدول المستخدم NB غير معرف * معرف بالطبع - رقم معرف في الجدول بالطبع NB لا معرف * starttime - وقت البدء (بالثواني منذ الحقبة) - اختياري * نهاية الوقت - نهاية الوقت (بالثواني منذ الحقبة) - اختياري يمكن أن تبدو شيئا من هذا القبيل: <pre class="informationbox"> إضافة, طالب, 5, CF101 إضافة, المعلم, 6, CF101 إضافة, teacheredit, 7, CF101 ديل, طالب, 8, CF101 del, طالب, 17, CF101 إضافة, طالب, 21, CF101, 1091115000, 1091215000 </pre>';
$string['privacy:metadata:enrol_flatfile'] = 'قد يقوم البرنامج المساعد لتسجيل الملفات المسطحة (CSV) بتخزين البيانات الشخصية المتعلقة بعمليات التسجيل المستقبلية في جدول enrol_flatfile.';
$string['privacy:metadata:enrol_flatfile:action'] = 'إجراءات التسجيل المتوقعة في التاريخ المحدد';
$string['privacy:metadata:enrol_flatfile:courseid'] = 'رقم الدورة الذي يتعلق به التسجيل';
$string['privacy:metadata:enrol_flatfile:roleid'] = 'معرف الدور الذي سيتم تعيينه أو غير تعيينه';
$string['privacy:metadata:enrol_flatfile:timeend'] = 'الوقت الذي ينتهي فيه التسجيل';
$string['privacy:metadata:enrol_flatfile:timemodified'] = 'الوقت الذي يتم فيه تعديل التسجيل';
$string['privacy:metadata:enrol_flatfile:timestart'] = 'الوقت الذي يبدأ فيه التسجيل';
$string['privacy:metadata:enrol_flatfile:userid'] = 'معرف المستخدم الذي يتعلق تعيين الدور';
