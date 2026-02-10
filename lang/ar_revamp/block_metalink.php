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
$string['childisparent'] = '{$a->child} هو أحد الوالدين لـ {$a->parent} ، لذلك لا يمكن إضافته كطفل له.';
$string['childnotfound'] = 'الخط {$a->line}: لم يتم العثور على دورة الأطفال';
$string['cronfile'] = 'موقع الملف للمعالجة التلقائية';
$string['cronfiledesc'] = 'إذا قمت بإدخال موقع ملف هنا ، فسيتم فحصه دوريًا حتى يتم معالجة الملف تلقائيًا.';
$string['cronmoved'] = 'تم نقل {$a->old} إلى {$a->new}';
$string['cronnotmoved'] = '{$a->old} couldn\'t أن يتم نقلها إلى الرجاء التحقق من أذونات المجلد.';
$string['cronprocessed'] = 'موقع الملف المعالج';
$string['csv'] = 'ملف CSV';
$string['csvfile'] = 'تحديد ملف CSV';
$string['csv_help'] = 'يجب أن يكون الملف بتنسيق CSV (قيمة فصل الفصيل). يجب أن يكون كل مهمة على صف واحد ، مع 3 أعمدة: العملية (إضافة أو ديل) ، رقم رقم الدورة الأم ، رقم دورة الطفل). على سبيل المثال ، لإضافة دورة الطفل مع رقم IDnumber 1234 إلى دورة الوالدين مع رقم idnumber 4321 ، يصبح السطر كما يلي: إضافة ، 4321 ، 1234';
$string['invalidop'] = 'السطر {$a->line}: عملية غير صالحة {$a->op}';
$string['keepprocessed'] = 'الاحتفاظ بالملفات المعالجة';
$string['keepprocessedfor'] = 'أيام للاحتفاظ بالملفات المعالجة لـ';
$string['keepprocessedlong'] = 'إذا تم التحقق منها ، سيتم تخزين الملفات المعالجة في الموقع أدناه.';
$string['metadisabled'] = 'تم تعطيل البرنامج المساعد للتسجيل Metacourse. قم بتمكينه من استخدام هذه الكتلة.';
$string['metalink:addinstance'] = 'إضافة كتلة MetaLink جديدة';
$string['metalink_log'] = 'سجل ملف ملف الملف المتوائم';
$string['metalink:myaddinstance'] = 'إضافة كتلة MetaLink جديدة إلى صفحتي الرئيسية';
$string['metalink:use'] = 'استخدام كتلة الارتباط الوصفي';
$string['musthavefile'] = 'يجب تحديد ملف';
$string['nocronfile'] = 'ملف كرون doesn\'t موجود.';
$string['nodir'] = '{$a} غير موجود أو غير قابل للكتابة. الرجاء التحقق من أذونات المجلد.';
$string['nopermission'] = 'ليس لديك إذن لتحميل علاقات المعلم.';
$string['parentnotfound'] = 'الخط {$a->line}: لم يتم العثور على دورة الوالدين';
$string['pluginname'] = 'تحميل روابط ميتاكورس';
$string['pluginnameplural'] = 'تحميل روابط ميتاكورس';
$string['reladded'] = '{$a->child} مرتبطة بنجاح إلى {$a->parent}';
$string['reladderror'] = 'خطأ في ربط {$a->child} بـ {$a->parent}';
$string['relalreadyexists'] = '{$a->child} مرتبط بالفعل بـ {$a->parent}';
$string['reldeleted'] = '{$a->child} غير مرتبط من {$a->parent}';
$string['reldoesntexist'] = '{$a->child} غير مرتبط بـ {$a->parent} ، لذلك تتم إزالة';
$string['removedold'] = 'إزالة {$a} ملفات كرون القديمة';
$string['toofewcols'] = 'يحتوي ملف CSV على عدد قليل جدًا من الأعمدة على {$a} ، ويتوقع 3.';
$string['toomanycols'] = 'يحتوي ملف CSV على العديد من الأعمدة على {$a} الخط ، ويتوقع 3.';

// Text not changed
