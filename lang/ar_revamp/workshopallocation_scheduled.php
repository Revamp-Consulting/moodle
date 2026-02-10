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

$string['currentstatus'] = 'الوضع الحالي';
$string['currentstatusexecution'] = 'منزلة';
$string['currentstatusexecution1'] = 'أُعدمت على العنوان التالي: {$a->datetime}';
$string['currentstatusexecution2'] = 'ليتم تنفيذها مرة أخرى على {$a->datetime}';
$string['currentstatusexecution3'] = 'يُنفذ على {$a->datetime}';
$string['currentstatusexecution4'] = 'في انتظار التنفيذ';
$string['currentstatusnext'] = 'التنفيذ التالي';
$string['currentstatusnext_help'] = 'في بعض الحالات ، من المقرر أن يتم تنفيذ التخصيص تلقائيًا مرة أخرى حتى إذا تم تنفيذه بالفعل. وقد يحدث هذا إذا تم تمديد الموعد النهائي لتقديم الطلبات ، على سبيل المثال.';
$string['currentstatusreset'] = 'إعادة تعيين';
$string['currentstatusreset_help'] = 'سيؤدي حفظ النموذج مع وضع علامة على مربع الاختيار هذا إلى إعادة تعيين الحالة الحالية. ستتم إزالة جميع المعلومات حول التنفيذ السابق بحيث يمكن تنفيذ التخصيص مرة أخرى (إذا تم تمكينه أعلاه).';
$string['currentstatusresetinfo'] = 'حدد المربع واحفظ النموذج لإعادة تعيين نتيجة التنفيذ';
$string['currentstatusresult'] = 'نتيجة التنفيذ الأخيرة';
$string['enablescheduled'] = 'تمكين التخصيص المجدول';
$string['enablescheduledinfo'] = 'تخصيص الطلبات تلقائياً في نهاية مرحلة التقديم';
$string['pluginname'] = 'التخصيص المقرر';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي المخصص المجدول بتخزين أي بيانات شخصية. البيانات الشخصية الفعلية عن من سيقوم بتقييم من يتم تخزينها في وحدة حلقة العمل نفسها ، وتشكل أساسا لتصدير تفاصيل التقييمات.';
$string['randomallocationsettings'] = 'إعدادات التخصيص';
$string['randomallocationsettings_help'] = 'يتم تعريف معلمات طريقة التخصيص العشوائي هنا. سيتم استخدامها من قبل البرنامج المساعد تخصيص عشوائي لتخصيص الفعلي من التقديمات.';
$string['resultdisabled'] = 'تم تعطيل التخصيص المجدول';
$string['resultenabled'] = 'تم تمكين التخصيص المجدول';
$string['resultexecuted'] = 'نجاح';
$string['resultfailed'] = 'غير قادر على تخصيص عمليات الإرسال تلقائياً';
$string['resultfailedconfig'] = 'تم تكوين التخصيص المجدول بشكل خاطئ';
$string['resultfaileddeadline'] = 'لم يتم تحديد الموعد النهائي لتقديم الطلبات في ورشة العمل';
$string['resultfailedphase'] = 'حلقة العمل ليست في مرحلة التقديم';
$string['resultvoid'] = 'لم تُخصص أي طلبات';
$string['resultvoiddeadline'] = 'ليس بعد الموعد النهائي لتقديم الطلبات بعد';
$string['resultvoidexecuted'] = 'تم تنفيذ التخصيص بالفعل';
$string['scheduledallocationsettings'] = 'إعدادات التخصيص المجدولة';
$string['scheduledallocationsettings_help'] = 'وفي حالة التمكين ، ستخصص طريقة التخصيص المجدولة طلبات التقييم تلقائيًا في نهاية مرحلة التقديم. ويمكن تحديد نهاية المرحلة في إطار حلقة العمل \'Submissions deadline\'. داخليًا ، يتم تنفيذ طريقة التخصيص العشوائي مع المعلمات المحددة مسبقًا في هذا النموذج. وهذا يعني أن التخصيص المجدول يعمل كما لو أن المعلم نفذ التخصيص العشوائي نفسه في نهاية مرحلة التقديم باستخدام إعدادات التخصيص أدناه. لاحظ أن التخصيص المجدول * لا يتم تنفيذه إذا قمت بتحويل ورشة العمل يدوياً إلى مرحلة التقييم قبل الموعد النهائي لتقديم الطلبات. يجب عليك تخصيص الطلبات بنفسك في هذه الحالة. طريقة التخصيص المجدولة مفيدة بشكل خاص عند استخدامها جنبا إلى جنب مع ميزة التبديل الطور التلقائي.';
$string['setup'] = 'إعداد التخصيص المجدول';

// Text not changed
