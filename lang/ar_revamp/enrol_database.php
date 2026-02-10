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

$string['database:config'] = 'تكوين مثيلات تسجيل قاعدة البيانات';
$string['database:unenrol'] = 'إلغاء تسجيل المستخدمين الموقوفين';
$string['dbencoding'] = 'ترميز قاعدة البيانات';
$string['dbhost'] = 'مضيف قاعدة البيانات';
$string['dbhost_desc'] = 'اكتب عنوان IP لملقم قاعدة البيانات أو اسم المضيف. استخدام اسم نظام DSN في حالة استخدام ODBC. استخدم PDO DSN إذا كنت تستخدم PDO.';
$string['dbname'] = 'اسم قاعادة البيانات';
$string['dbname_desc'] = 'ترك فارغة في حالة استخدام اسم DSN في مضيف قاعدة البيانات.';
$string['dbpass'] = 'كلمة مرور الخادم';
$string['dbsetupsql'] = 'أمر إعداد قاعدة البيانات';
$string['dbsetupsql_desc'] = 'أمر سكل لإعداد قاعدة بيانات خاصة ، وغالبا ما تستخدم لإعداد ترميز الاتصالات - مثال لميسكل و بوستغريزل: <em>تعيين أسماء \'utf 8\'</em>';
$string['dbsybasequoting'] = 'استخدام علامات اقتباس sybase';
$string['dbsybasequoting_desc'] = 'نمط سيباس اقتباس واحد الهروب - مطلوب لأوراكل ، مس سكل وبعض قواعد البيانات الأخرى. لا تستخدم ل MySQL!';
$string['dbtype'] = 'نوع قاعدة البيانات';
$string['dbtype_desc'] = 'ADOdb اسم برنامج تشغيل قاعدة البيانات ، نوع محرك قاعدة البيانات الخارجية.';
$string['dbuser'] = 'مستخدم الخادم';
$string['debugdb'] = 'ADOdb التصحيح';
$string['debugdb_desc'] = 'تصحيح اتصال ADOdb إلى قاعدة بيانات خارجية - استخدام عند الحصول على صفحة فارغة أثناء تسجيل الدخول. غير مناسبة لمواقع الإنتاج!';
$string['defaultcategory'] = 'فئة الدورة التدريبية الجديدة الافتراضية';
$string['defaultcategory_desc'] = 'الفئة الافتراضية للدورات التي تم إنشاؤها تلقائيًا. تستخدم عند عدم تحديد معرف فئة جديد أو عدم العثور عليه.';
$string['defaultrole'] = 'الدور الافتراضي';
$string['defaultrole_desc'] = 'الدور الذي سيتم تعيينه بشكل افتراضي إذا لم يتم تحديد أي دور آخر في الجدول الخارجي.';
$string['ignorehiddencourses'] = 'تجاهل الدورات المخفية';
$string['ignorehiddencourses_desc'] = 'إذا تم تمكين المستخدمين لن يتم تسجيلهم في الدورات التي تم تعيينها لتكون غير متوفرة للطلاب.';
$string['localcategoryfield'] = 'حقل الفئة المحلية';
$string['localcoursefield'] = 'مجال الدورات الدراسية المحلية';
$string['localrolefield'] = 'ميدان الدور المحلي';
$string['localuserfield'] = 'حقل المستخدم المحلي';
$string['newcoursecategory'] = 'حقل فئة دورة جديدة';
$string['newcoursefullname'] = 'حقل الاسم الكامل للدورة الجديدة';
$string['newcourseidnumber'] = 'حقل رقم معرف الدورة الجديد';
$string['newcourseshortname'] = 'حقل اسم قصير للدورة الجديدة';
$string['newcoursetable'] = 'جدول الدورات الجديدة عن بعد';
$string['newcoursetable_desc'] = 'حدد اسم الجدول الذي يحتوي على قائمة الدورات التي يجب إنشاؤها تلقائيًا. فارغة يعني أنه لا يتم إنشاء دورات.';
$string['pluginname'] = 'قاعدة بيانات خارجية';
$string['pluginname_desc'] = 'يمكنك استخدام قاعدة بيانات خارجية (من أي نوع تقريبًا) للتحكم في عمليات التسجيل الخاصة بك. يفترض أن قاعدة البيانات الخارجية الخاصة بك تحتوي على حقل يحتوي على معرف الدورة ، وحقل يحتوي على معرف المستخدم. تتم مقارنة هذه مع الحقول التي تختارها في الدورة المحلية وجداول المستخدم.';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد لتسجيل قاعدة البيانات الخارجية بتخزين أي بيانات شخصية.';
$string['remotecoursefield'] = 'حقل الدورة عن بعد';
$string['remotecoursefield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول الدورة.';
$string['remoteenroltable'] = 'جدول تسجيل المستخدم البعيد';
$string['remoteenroltable_desc'] = 'حدد اسم الجدول الذي يحتوي على قائمة بتسجيلات المستخدمين. فارغة تعني عدم مزامنة تسجيل المستخدم.';
$string['remoteotheruserfield'] = 'حقل مستخدم آخر بعيد';
$string['remoteotheruserfield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه للإشارة إلى تعيينات دور “مستخدم آخر”.';
$string['remoterolefield'] = 'حقل الدور البعيد';
$string['remoterolefield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول الأدوار.';
$string['remoteuserfield'] = 'حقل المستخدم البعيد';
$string['remoteuserfield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول المستخدم.';
$string['settingsheaderdb'] = 'اتصال قاعدة بيانات خارجية';
$string['settingsheaderlocal'] = 'رسم الخرائط الميدانية المحلية';
$string['settingsheadernewcourses'] = 'إنشاء دورات جديدة';
$string['settingsheaderremote'] = 'مزامنة التسجيل عن بعد';
$string['templatecourse'] = 'قالب مقرر جديد';
$string['templatecourse_desc'] = 'اختياري: يمكن للدورات التي تم إنشاؤها تلقائيًا نسخ إعداداتها من دورة تدريبية نموذجية. اكتب هنا الاسم القصير للدورة قالب.';
