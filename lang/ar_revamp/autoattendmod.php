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

$string['autoattendmod:addinstance'] = 'إضافة وحدة حضور السيارات الجديدة';
$string['autoattendmod_options'] = 'خيارات وحدة الحضور التلقائي';
$string['autoattendmod:receivemail'] = 'تلقي إشعار بالبريد الإلكتروني';
$string['autoattendmod:view'] = 'عرض الوحدة النمطية';
$string['autoattendmod:viewreports'] = 'عرض التقارير';
$string['backup_block'] = 'عندما يتم نسخ هذه الدورة احتياطيًا ، يتم نسخ بيانات الحضور إلى نسخة احتياطية من كتلة الحضور التلقائي التي تم الإشراف عليها.';
$string['backup_block_help'] = 'في هذا الإصدار ، تقوم كتلة الحضور التلقائي بإدارة بيانات الحضور. حتى إذا قمت بحذف autoattendmod ، تبقى بيانات الحضور للدورة على قاعدة البيانات.';
$string['backup_block_title'] = 'نسخ احتياطي لبيانات الحضور';
$string['description'] = 'وصف';
$string['email_allrep'] = 'إرسال جميع التقارير إلى المعلمين عن طريق البريد الإلكتروني';
$string['email_allrep_help'] = 'إذا تم تمكين البريد الإلكتروني وتحقق من هذا, يتم إرسال جميع تقارير الحضور أيام عن طريق البريد الإلكتروني. وتتحقق من هذا ، يتم إرسال تقرير حضور واحد فقط';
$string['email_allrep_title'] = 'إرسال جميع التقارير';
$string['email_enable'] = 'تمكين إشعار البريد الإلكتروني لبيانات الاهتمام للمعلمين';
$string['email_enable_help'] = 'إذا قمت بالتحقق من ذلك ، عند انتهاء الجلسة ، يتم إرسال بيانات الحضور إلى المعلمين باستخدام البريد الإلكتروني. ومع ذلك ، يجب إضافة “المعلم” إلى أوتوتيندمود: إمكانية بريفيميل.';
$string['email_enable_title'] = 'إشعار بالبريد الإلكتروني للمعلمين (نتيجة)';
$string['email_key'] = 'تمكين إشعار البريد الإلكتروني للكلمة الرئيسية الحضور للمعلمين';
$string['email_key_help'] = 'إذا قمت بالتحقق من ذلك ، عند بدء جلسة ، يتم إرسال الكلمة الرئيسية للحضور إلى المعلمين باستخدام البريد الإلكتروني. ومع ذلك ، يجب إضافة “المعلم” إلى أوتوتيندمود: إمكانية بريفيميل.';
$string['email_key_title'] = 'إشعار بالبريد الإلكتروني للمعلمين (الكلمة الرئيسية)';
$string['email_user'] = 'تمكين إشعار الحضور عبر البريد الإلكتروني للطلاب';
$string['email_user_help'] = 'إذا قمت بالتحقق من هذا, عند حضور التغييرات الطالب, يتم إرسال إخطار إلى الطالب باستخدام البريد الإلكتروني. ومع ذلك ، يجب إضافة “طالب” إلى أوتوتيندمود: إمكانية بريفيميل.';
$string['email_user_title'] = 'إشعار بالبريد الإلكتروني للطلاب';
$string['feedback_disp'] = 'عرض رابط التعليقات';
$string['feedback_disp_help'] = 'إذا قمت بفحص هذا ، لا يتم عرض الروابط إلى الملاحظات';
$string['feedback_title'] = 'رابط التعليقات';
$string['misconfigured'] = 'تم تكوين الدورة بشكل خاطئ';
$string['modidincorrect'] = 'معرف الوحدة النمطية للدورة غير صحيح';
$string['modincorrect'] = 'وحدة الدورة غير صحيحة<br />فمن الممكن أن كتلة الحضور التلقائي غير مثبت';
$string['modulename'] = 'الحضور التلقائي';
$string['modulename_help'] = 'يمكنك إضافة وحدة واحدة فقط AutoAttendance لكل دورة. إذا قمت بإزالة هذه الوحدة النمطية don\'t تؤثر على الحضور! <br /> يمكنك استخدام هذه الوحدة فقط جنبا إلى جنب مع كتلة AutoAttendance. يرجى إضافة كتلة autoattendو قبل إضافة هذه الوحدة. <br /> هذه الوحدة تحتاج إلى الحضور شبه التلقائي وتشمل درجات الحضور إلى الدرجات الرئيسية course\'s.';
$string['modulenameplural'] = 'الحضور التلقائي';
$string['modulenamesimple'] = 'الحضور التلقائي';
$string['name'] = 'اسم';
$string['permit_homeroom'] = 'تصريح الدخول من وحدة هومرووم';
$string['permit_homeroom_help'] = 'إذا قمت بالتحقق من هذا ، وحدة Homeroom لا تصل إلى هذه وحدة/كتلة تلقائية';
$string['permit_homeroom_title'] = 'تصريح لهوم روم';
$string['pluginadministration'] = 'مسؤول وحدة الحضور التلقائي';
$string['pluginname'] = 'وحدة الحضور التلقائي';
$string['session_num'] = 'عدد الجلسات';
$string['use_item'] = 'استخدام {$a}';
$string['username_manage'] = 'إدارة اسم المستخدم';
$string['username_manage_help'] = 'يمكنك تحديد نمط اسم displied في هذه الوحدة النمطية.';
