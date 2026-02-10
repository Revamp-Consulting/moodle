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

$string['allowedcourses'] = 'الدورات المسموح بها';
$string['allowedcourses_help'] = 'اختيار الدورات التي سيتم ترحيلها إلى الإطار الجديد. إذا لم يتم تحديد أي دورة ، فسيتم ترحيل جميع الدورات الدراسية.';
$string['continuetoframeworks'] = 'مواصلة العمل بالأطر';
$string['coursecompetencymigrations'] = 'عمليات ترحيل كفاءة الدورة التدريبية';
$string['coursemodulecompetencymigrations'] = 'نشاط الدورة التدريبية وهجرات الكفاءة في الموارد';
$string['coursemodulesfound'] = 'أنشطة الدورة أو الموارد التي تم العثور عليها';
$string['coursesfound'] = 'تم العثور على الدورات التدريبية';
$string['coursestartdate'] = 'تاريخ بدء الدورات';
$string['coursestartdate_help'] = 'إذا تم تمكينها ، لن يتم ترحيل الدورات التي لها تاريخ البدء قبل التاريخ المحدد.';
$string['disallowedcourses'] = 'الدورات غير المسموح بها';
$string['disallowedcourses_help'] = 'حدد أي دورات لا ينبغي نقلها إلى الإطار الجديد.';
$string['errorcannotmigratetosameframework'] = 'لا يمكن الترحيل من وإلى نفس الإطار.';
$string['errorcouldnotmapcompetenciesinframework'] = 'تعذر تعيين أي كفاءة في هذا الإطار.';
$string['errors'] = 'أخطاء';
$string['errorwhilemigratingcoursecompetencywithexception'] = 'خطأ أثناء ترحيل كفاءة الدورة: {$a}';
$string['errorwhilemigratingmodulecompetencywithexception'] = 'خطأ أثناء ترحيل النشاط أو كفاءة الموارد: {$a}';
$string['excludethese'] = 'استبعاد هذه';
$string['explanation'] = 'يمكن استخدام هذه الأداة لتحديث إطار الكفاءة إلى إصدار أحدث. وهو يبحث عن الكفاءات في الدورات والأنشطة باستخدام الإطار القديم ، ويقوم بتحديث الروابط للإشارة إلى الإطار الجديد. ولا يوصى بتحرير المجموعة القديمة من الكفاءات مباشرة ، لأن ذلك سيغير جميع الكفاءات التي سبق منحها في خطط التعليم users\'. عادةً ما تقوم باستيراد الإصدار الجديد من إطار العمل ، وإخفاء الإطار القديم ، ثم استخدام هذه الأداة لترحيل دورات جديدة إلى الإطار الجديد.';
$string['findingcoursecompetencies'] = 'إيجاد كفاءات الدورة';
$string['findingmodulecompetencies'] = 'إيجاد النشاط والكفاءات من الموارد';
$string['frameworks'] = 'الأطر';
$string['limittothese'] = 'الحد من هذه';
$string['lpmigrate:frameworksmigrate'] = 'أطر الترحيل';
$string['migrateframeworks'] = 'أطر الترحيل';
$string['migratefrom'] = 'ترحيل من';
$string['migratefrom_help'] = 'حدد الإطار القديم قيد الاستخدام حاليًا.';
$string['migratemore'] = 'ترحيل المزيد';
$string['migrateto'] = 'الانتقال إلى';
$string['migrateto_help'] = 'حدد الإصدار الأحدث من الإطار. من الممكن فقط تحديد إطار عمل غير مخفي.';
$string['migratingcourses'] = 'دورات الهجرة';
$string['missingmappings'] = 'تعيينات مفقودة';
$string['performmigration'] = 'إجراء الترحيل';
$string['pluginname'] = 'أداة ترحيل الكفاءات';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لأداة ترحيل الكفاءات بتخزين أي بيانات شخصية.';
$string['results'] = 'النتائج';
$string['startdatefrom'] = 'تاريخ البدء من';
$string['unmappedin'] = 'لم يتم تعيينها في {$a}';
$string['warningcouldnotremovecoursecompetency'] = 'تعذر إزالة كفاءة الدورة.';
$string['warningcouldnotremovemodulecompetency'] = 'تعذر إزالة النشاط أو كفاءة الموارد.';
$string['warningdestinationcoursecompetencyalreadyexists'] = 'كفاءة دورة الوجهة موجودة بالفعل.';
$string['warningdestinationmodulecompetencyalreadyexists'] = 'نشاط الوجهة أو كفاءة الموارد موجودة بالفعل.';
$string['warnings'] = 'تحذيرات';
