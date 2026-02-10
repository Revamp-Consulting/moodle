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
$string['cannotsendmoreinvitationfortoday'] = 'لم يتبق دعوات لهذا اليوم حاول لاحقاً';
$string['defaultrole'] = 'تعيين الدور الافتراضي';
$string['defaultrole_desc'] = 'حدد الدور الذي يجب تعيينه للمستخدمين أثناء تسجيل الدعوات';
$string['editenrolment'] = 'تعديل التسجيل';
$string['emailaddressnumber'] = 'البريد الإلكتروني {$a}';
$string['emailmessageinvitation'] = '{$a->managername} دعوتك للانضمام {$a->fullname}. للانضمام ، انقر على الرابط التالي: {$a->enrolurl} سوف تحتاج إلى إنشاء حساب إذا كان لديك don\'t حساب حتى الآن. {$a->sitename} — {$a->siteurl}';
$string['emailmessageuserenrolled'] = 'وقد التحق {$a->userfullname} في {$a->coursefullname}. انقر على الرابط التالي للتحقق من التسجيل الجديد: {$a->courseenrolledusersurl} {$a->sitename} —';
$string['emailssent'] = 'تم إرسال البريد الإلكتروني (البريد الإلكتروني).';
$string['emailtitleinvitation'] = 'تمت دعوتك للانضمام إلى {$a->fullname}.';
$string['emailtitleuserenrolled'] = 'وقد التحق {$a->userfullname} في {$a->coursefullname}.';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل حتى هذا التاريخ فقط.';
$string['enrolenddaterror'] = 'لا يمكن أن يكون تاريخ انتهاء التسجيل قبل تاريخ البدء';
$string['enrolperiod'] = 'مدة التسجيل';
$string['enrolperiod_desc'] = 'مدة صلاحية التسجيل الافتراضية (بالثواني). إذا تم تعيينها إلى الصفر ، فإن مدة صلاحية التسجيل ستكون غير محدودة بشكل افتراضي.';
$string['enrolperiod_help'] = 'مدة التسجيل صالحة ، بدءا من لحظة تسجيل المستخدم. في حالة الإعاقة ، تكون مدة التسجيل غير محدودة.';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل المستخدمين من هذا التاريخ فصاعدا فقط.';
$string['expiredtoken'] = 'رمز مميز غير صالح - توقفت عملية التسجيل.';
$string['invitationpagehelp'] = '<ul><li>لديك دعوة (دعوات) {$a} متبقية لهذا اليوم. </li><li>كل دعوة فريدة من نوعها وتنتهي صلاحيتها بمجرد استخدامها. </li></ul>';
$string['inviteusers'] = 'دعوة المستخدمين';
$string['maxinviteerror'] = 'يجب أن يكون رقم.';
$string['maxinviteperday'] = 'الحد الأقصى لعدد الدعوات في اليوم';
$string['maxinviteperday_help'] = 'الحد الأقصى لعدد الدعوات التي يمكن إرسالها يوميا لهذه الدورة.';
$string['noinvitationinstanceset'] = 'لم يتم العثور على مثيل تسجيل للدعوة. يرجى إضافة مثيل تسجيل دعوة إلى الدورة الدراسية الخاصة بك أولا.';
$string['nopermissiontosendinvitation'] = 'لا يوجد إذن لإرسال الدعوات';
$string['pluginname'] = 'دعوة';
$string['pluginname_desc'] = 'تسمح وحدة الدعوة بإرسال الدعوات عن طريق البريد الإلكتروني. يمكن استخدام هذه الدعوات مرة واحدة فقط. يتم تسجيل المستخدمين الذين ينقرون على رابط البريد الإلكتروني تلقائيا.';
$string['status'] = 'السماح بتسجيل الدعوات';
$string['status_desc'] = 'السماح للمستخدمين بدعوة أشخاص للتسجيل في دورة بشكل افتراضي.';
$string['unenrol'] = 'إلغاء تسجيل المستخدم';
$string['unenrolselfconfirm'] = 'هل تريد حقا إلغاء التسجيل نفسك من بالطبع "{$a} “?';
$string['unenroluser'] = 'هل تريد حقا إلغاء التسجيل “{$a->user}” من بالطبع "{$a->course} “؟';
