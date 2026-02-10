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

$string['auto:config'] = 'تكوين مثيلات التسجيل التلقائي';
$string['auto:manage'] = 'إدارة المستخدمين المسجلين';
$string['auto:unenrol'] = 'إلغاء تسجيل المستخدمين من الدورة';
$string['auto:unenrolself'] = 'إلغاء التسجيل الذاتي من الدورة';
$string['courseview'] = 'عرض الدورة';
$string['customwelcomemessage'] = 'رسالة ترحيب مخصصة';
$string['customwelcomemessage_help'] = 'يمكن إضافة رسالة ترحيب مخصصة كنص عادي أو تنسيق مودل-تلقائي ، بما في ذلك علامات HTML والعلامات متعددة لانج. يمكن تضمين العناصر النائبة التالية في الرسالة: * اسم الدورة: {$a->coursename} * رابط إلى user\'s صفحة الملف الشخصي';
$string['defaultrole'] = 'تعيين الدور الافتراضي';
$string['defaultrole_desc'] = 'حدد الدور الذي يجب تعيينه للمستخدمين أثناء التسجيل التلقائي.';
$string['editenrolment'] = 'تعديل التسجيل';
$string['enrolon'] = 'التسجيل في';
$string['enrolon_desc'] = 'الحدث الذي سيؤدي إلى التسجيل التلقائي.';
$string['enrolon_help'] = 'اختر الحدث الذي يجب أن يؤدي إلى التسجيل التلقائي. * * عرض الدورة * * - تسجيل مستخدم عند عرض الدورة. <br> * * تسجيل دخول المستخدم * * - تسجيل المستخدمين بمجرد تسجيل الدخول. <br> * * نشاط الدورة التدريبية / عرض الموارد * * - تسجيل مستخدم عند عرض أحد الأنشطة/الموارد المحددة. <br> * ملاحظة: * يتطلب هذا الخيار مثيل تسجيل دخول الضيف.';
$string['modview'] = 'نشاط الدورة التدريبية / عرض الموارد';
$string['modviewmods'] = 'الأنشطة/الموارد';
$string['modviewmods_desc'] = 'سيؤدي عرض أي من الموارد/الأنشطة المحددة إلى تسجيل تلقائي.';
$string['pluginname'] = 'التسجيل الآلي';
$string['pluginname_desc'] = 'البرنامج المساعد تسجيل السيارات تلقائيا تسجيل المستخدمين على الدورة الدراسية/النشاط/عرض الموارد.';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد للتسجيل التلقائي بتخزين أي بيانات شخصية.';
$string['requirepassword'] = 'طلب مفتاح التسجيل';
$string['requirepassword_desc'] = 'طلب مفتاح التسجيل في الدورات الجديدة ومنع إزالة مفتاح التسجيل من الدورات الحالية.';
$string['role'] = 'الدور المحدد الافتراضي';
$string['sendcoursewelcomemessage'] = 'إرسال رسالة ترحيب بالطبع';
$string['sendcoursewelcomemessage_help'] = 'إذا تم تمكين المستخدمين ، يتلقى رسالة ترحيب عبر البريد الإلكتروني عندما يحصلون على التسجيل التلقائي.';
$string['status'] = 'السماح بالتسجيل التلقائي';
$string['status_desc'] = 'السماح للالتحاق التلقائي للمستخدمين في المسار بشكل افتراضي.';
$string['status_help'] = 'يحدد هذا الإعداد ما إذا كان هذا البرنامج المساعد للتسجيل التلقائي مُمكّناً لهذه الدورة.';
$string['unenrol'] = 'إلغاء تسجيل المستخدم';
$string['unenrolselfconfirm'] = 'هل تريد حقا إلغاء التسجيل نفسك من بالطبع "{$a} “?';
$string['unenroluser'] = 'هل تريد حقا إلغاء التسجيل “{$a->user}” من بالطبع "{$a->course} “؟';
$string['userlogin'] = 'تسجيل دخول المستخدم';
$string['welcometocourse'] = 'مرحبا بكم في {$a}';
$string['welcometocoursetext'] = 'مرحبا بكم في {$a->coursename}! إذا لم تكن قد فعلت ذلك بالفعل ، يجب عليك تعديل صفحة ملفك الشخصي حتى نتمكن من معرفة المزيد عنك: {$a->profileurl}';
