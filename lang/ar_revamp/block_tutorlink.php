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

$string['blocksettings'] = 'إعدادات الحظر';
$string['cantreadcsv'] = 'تعذر قراءة ملف CSV';
$string['cantremoveold'] = 'ملف cron القديم $a couldn\'t يمكن إزالتها. الرجاء التحقق من أذونات الملف.';
$string['cronfile'] = 'موقع الملف للمعالجة التلقائية';
$string['cronfiledesc'] = 'إذا قمت بإدخال موقع ملف هنا ، فسيتم فحصه دوريًا حتى يتم معالجة الملف تلقائيًا.';
$string['cronmoved'] = 'تم نقل {$a->old} إلى {$a->new}';
$string['cronnotmoved'] = '{$a->old} couldn\'t أن يتم نقلها إلى الرجاء التحقق من أذونات المجلد.';
$string['cronprocessed'] = 'موقع الملف المعالج';
$string['csv'] = 'ملف CSV';
$string['csvfile'] = 'تحديد ملف CSV';
$string['csv_help'] = 'يجب أن يكون الملف بتنسيق CSV (قيمة فصل الفصيل). يجب أن يكون كل مهمة على صف واحد ، مع 3 أعمدة: العملية (إضافة أو ديل) ، رقم تعريف المستخدم ، رقم تعريف سياق المستخدم). على سبيل المثال ، لإضافة مستخدم مع رقم تعريف 1234 إلى سياق المستخدم للمستخدم مع رقم تعريف 4321 ، سيكون نص السطر كما يلي: إضافة ، 1234 ، 4321';
$string['invalidop'] = 'السطر {$a->line}: عملية غير صالحة {$a->op}';
$string['keepprocessed'] = 'الاحتفاظ بالملفات المعالجة';
$string['keepprocessedfor'] = 'أيام للاحتفاظ بالملفات المعالجة لـ';
$string['keepprocessedlong'] = 'إذا تم التحقق منها ، سيتم تخزين الملفات المعالجة في الموقع أدناه.';
$string['musthavefile'] = 'يجب تحديد ملف';
$string['nocronfile'] = 'ملف كرون doesn\'t موجود.';
$string['nodir'] = '{$a} غير موجود أو غير قابل للكتابة. الرجاء التحقق من أذونات المجلد.';
$string['nopermission'] = 'ليس لديك إذن لتحميل علاقات المعلم.';
$string['norelforwildstudent'] = 'المعلم {$a->student} ليس لديه أي tutees لإزالة';
$string['norelforwildtutor'] = 'الطالب {$a->student} ليس لديه معلمين لإزالة';
$string['noroles'] = 'لا توجد حاليًا أدوار قابلة للتعيين في سياقات المستخدم. يجب إنشاء مثل هذا الدور قبل أن يمكن تكوين هذه الكتلة بالكامل ، وإلا فلن تتمكن من استخدامه!';
$string['notutorrole'] = 'قبل استخدام هذه الكتلة ، يجب تحديد دور المعلم في';
$string['pluginname'] = 'تحميل علاقات المعلم';
$string['pluginnameplural'] = 'تحميل علاقات المعلم';
$string['reladded'] = '{$a->tutor} كلفت بنجاح إلى {$a->student}';
$string['reladderror'] = 'خطأ في تعيين {$a->tutor} إلى {$a->student}';
$string['relalreadyexists'] = '{$a->tutor} تم تعيينه بالفعل إلى {$a->student}';
$string['reldeleted'] = '{$a->tutor} غير منتدب من {$a->student}';
$string['reldoesntexist'] = '{$a->tutor} لم يتم تعيينه إلى {$a->student} ، لذلك يتم إزالة';
$string['removedold'] = 'إزالة {$a} ملفات كرون القديمة';
$string['toofewcols'] = 'يحتوي ملف CSV على عدد قليل جدًا من الأعمدة على {$a} ، ويتوقع 3.';
$string['toomanycols'] = 'يحتوي ملف CSV على العديد من الأعمدة على {$a} الخط ، ويتوقع 3.';
$string['tuteenotfound'] = 'الخط {$a->line}: لم يتم العثور على Tutee';
$string['tutorlink:addinstance'] = 'يمكن إضافة كتلة tutorlink جديدة';
$string['tutorlink_log'] = 'سجل ارتباط معلم الملف المتوائم';
$string['tutorlink:myaddinstance'] = 'يمكن إضافة كتلة tutorlink جديدة إلى بلدي الموودل';
$string['tutorlink:use'] = 'يمكن تحميل الملفات إلى كتلة tutorlink';
$string['tutornotfound'] = 'الخط {$a->line}: لم يتم العثور على المعلم';
$string['tutorrole'] = 'دور المعلم';
$string['tutorrole_explain'] = 'هذا هو الدور الذي سيتم تعيين المعلمين في سياق المستخدم students\'';
$string['wildcarddeletion'] = 'السماح بحذف أحرف البدل ؟';
$string['wildcarddeletiondesc'] = 'إذا تم تمكين الملف الذي يحتوي على * بدلاً من رقم معرف سيطابق جميع المستخدمين لعمليات ديل ، على سبيل المثال `del ، 1234 ، * `سيزيل جميع tutees من المستخدم 1234 بينما \'del ، * ، 4321` سيزيل كافة المعلمين من المستخدم 4321.';
$string['wildcarddisabled'] = 'السطر {$a->line}: تم العثور على حذف حرف البدل ولكن يتم تعطيل أحرف البدل.';
