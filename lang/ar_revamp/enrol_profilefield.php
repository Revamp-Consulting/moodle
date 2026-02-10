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

$string['assignrole'] = 'تعيين دور';
$string['badprofile'] = 'قد تكون مخيب ، ولكن معلومات ملفك الشخصي تمنعك من التسجيل في هذه الدورة. ومع ذلك ، إذا كان لديك سبب وجيه لتواجدك هنا ، يرجى الاتصال بالمسؤول الذي سيقوم بتغيير ملفك الشخصي بناء على ذلك.';
$string['course'] = 'الدورة: $أ';
$string['defaultnotification'] = 'عزيزي < %%TEACHER%% > ، < %%USERNAME%% > لقد سجل المستخدم الجديد نفسه (تم الاتفاق على الملف الشخصي) في الدورة التدريبية الخاصة بك < %%COURSE%% >. يمكنك التحقق من ملفه الشخصي ، a href=""></a> <%%URL%%>هنا بعد تسجيل الدخول.';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل حتى هذا التاريخ فقط.';
$string['enrolenddaterror'] = 'لا يمكن أن يكون تاريخ انتهاء التسجيل قبل تاريخ البدء';
$string['enrolme'] = 'تسجيلي في الدورة';
$string['enrolmentconfirmation'] = 'كن على الرحب والسعة. معلومات ملفك الشخصي تسمح لك بالتسجيل في هذه الدورة.';
$string['enrolname'] = 'التسجيل الميداني في ملف التعريف';
$string['enrolperiod'] = 'مدة التسجيل';
$string['enrolperiod_desc'] = 'طول المدة الافتراضية التي يكون فيها التسجيل صالحًا (بالثواني). إذا تم تعيينها إلى الصفر ، فإن مدة التسجيل ستكون غير محدودة بشكل افتراضي.';
$string['enrolperiod_help'] = 'مدة التسجيل صالحة ، بدءا من لحظة تسجيل المستخدم. في حالة الإعاقة ، تكون مدة التسجيل غير محدودة.';
$string['enrol/profilefield:unenrolself'] = 'يمكن إلغاء تسجيل النفس من الدورة';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل المستخدمين من هذا التاريخ فصاعدا فقط.';
$string['grouppassword'] = 'كلمة المرور للدخول إلى مجموعة ، إذا كان معروفا.';
$string['newcourseenrol'] = 'شارك مشارك جديد في الدورة {$a}';
$string['nonexistantprofilefielderror'] = 'لم يتم تعريف هذا الحقل في ملحقات ملف تعريف المستخدم';
$string['notificationtext'] = 'قالب الإعلام';
$string['notificationtext_help'] = 'يمكن كتابة محتوى البريد هنا ، باستخدام ، < %%USERNAME%% > < %%COURSE%% > ، < %%URL%% > و < %%TEACHER%% > العناصر النائبة. لاحظ أنه سيتم معالجة أي علامة امتداد متعددة اللغات استنادًا إلى اللغة الفعلية للمستلم.';
$string['notifymanagers'] = 'إعلام المديرين ؟';
$string['pluginname'] = 'التسجيل الميداني في ملف التعريف';
$string['pluginname_desc'] = 'تسمح هذه الطريقة بالتسجيل المباشر في الدورة إذا كان المستخدم لديه حقل ملف تعريف تعيين إلى القيمة المتوقعة';
$string['profilefield'] = 'حقل ملف تعريف المستخدم';
$string['profilefield:config'] = 'يمكن تكوين مثيل التسجيل';
$string['profilefield_desc'] = 'مؤشر إلى حقل مستخدم مخصص';
$string['profilefield:enrol'] = 'يمكن التسجيل باستخدام طريقة حقل الملف الشخصي';
$string['profilefield:manage'] = 'يمكن إدارة عمليات التسجيل في حقول الملف الشخصي';
$string['profilefield:unenrol'] = 'هل يمكن إلغاء تسجيل الأشخاص المسجلين في حقول الملف الشخصي';
$string['profilefield:unenrolself'] = 'يمكن إلغاء التسجيل الذاتي عند التسجيل في حقول الملف الشخصي';
$string['profilevalue'] = 'القيمة المتوقعة';
$string['profilevalue_desc'] = '';
$string['status'] = 'السماح باستخدام ملف التعريف للتسجيل';
$string['unenrolself'] = 'إلغاء التسجيل من الدورة "{$a} “؟';
$string['unenrolselfconfirm'] = 'هل تريد حقا إلغاء التسجيل نفسك من بالطبع "{$a} “?';
