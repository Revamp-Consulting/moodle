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

$string['createusers_auth'] = 'المصادقة';
$string['createusers_auth_desc'] = 'نوع المصادقة المراد تعيينه لهؤلاء المستخدمين.';
$string['createusers_email'] = 'البريد الإلكتروني عن بعد';
$string['createusers_email_desc'] = 'اسم الحقل الموجود في الجدول البعيد الذي يحتوي على البريد الإلكتروني';
$string['createusers_firstname'] = 'الاسم الأول عن بعد';
$string['createusers_firstname_desc'] = 'اسم الحقل في الجدول البعيد الذي يحتوي على الاسم الأول';
$string['createusers_idnumber'] = 'رقم المعوفية عن بُعد';
$string['createusers_idnumber_desc'] = 'اسم الحقل في الجدول البعيد الذي يحتوي على رقم المعد';
$string['createusers_lastname'] = 'اسم العائلة البعيد';
$string['createusers_lastname_desc'] = 'اسم الحقل في الجدول البعيد الذي يحتوي على اسم العائلة';
$string['createusers_username'] = 'اسم المستخدم عن بعد';
$string['createusers_username_desc'] = 'اسم الحقل في الجدول البعيد الذي يحتوي على اسم المستخدم';
$string['dbencoding'] = 'ترميز قاعدة البيانات';
$string['dbhost'] = 'مضيف قاعدة البيانات';
$string['dbhost_desc'] = 'اكتب عنوان IP لملقم قاعدة البيانات أو اسم مضيف. استخدم اسم DSN للنظام في حالة استخدام ODBC.';
$string['dbname'] = 'اسم قاعدة البيانات';
$string['dbname_desc'] = 'ترك فارغة في حالة استخدام اسم DSN في مضيف قاعدة البيانات.';
$string['dbpass'] = 'كلمة مرور قاعدة البيانات';
$string['dbsetupsql'] = 'أمر إعداد قاعدة البيانات';
$string['dbsetupsql_desc'] = 'أمر سكل لإعداد قاعدة بيانات خاصة ، وغالبا ما تستخدم لإعداد ترميز الاتصالات - مثال لميسكل و بوستغريزل: <em>تعيين أسماء \'utf 8\'</em>';
$string['dbsybasequoting'] = 'استخدام علامات اقتباس sybase';
$string['dbsybasequoting_desc'] = 'نمط سيباس اقتباس واحد الهروب - مطلوب لأوراكل ، مس سكل وبعض قواعد البيانات الأخرى. لا تستخدم ل MySQL!';
$string['dbtype'] = 'برنامج تشغيل قاعدة البيانات';
$string['dbtype_desc'] = 'ADOdb اسم برنامج تشغيل قاعدة البيانات ، نوع محرك قاعدة البيانات الخارجية.';
$string['dbuser'] = 'مستخدم قاعدة البيانات';
$string['debugdb'] = 'ADOdb التصحيح';
$string['debugdb_desc'] = 'تصحيح اتصال ADOdb إلى قاعدة بيانات خارجية - استخدام عند الحصول على صفحة فارغة أثناء تسجيل الدخول. غير مناسبة لمواقع الإنتاج!';
$string['keepincohort'] = 'أبقِ في الأتراب';
$string['localuserfield'] = 'حقل المستخدم المحلي';
$string['minrecords'] = 'الحد الأدنى للسجلات';
$string['minrecords_desc'] = 'منع المزامنة من التشغيل إذا كان عدد السجلات التي تم إرجاعها في الجدول الخارجي أقل من هذا الرقم (يساعد على منع إزالة المستخدمين عندما يكون الجدول الخارجي فارغًا).';
$string['pluginname'] = 'قاعدة بيانات خارجية للفوج';
$string['pluginname_desc'] = 'يمكنك استخدام قاعدة بيانات خارجية (من أي نوع تقريبا) للتحكم في مجموعات الخاص بك.';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لقاعدة بيانات Cohort بتخزين أي بيانات شخصية.';
$string['remotecohortdescfield'] = 'حقل وصف الأتراب البعيد';
$string['remotecohortdescfield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول الأتراب.';
$string['remotecohortidfield'] = 'حقل معرف الأتراب البعيد';
$string['remotecohortidfield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول الأتراب.';
$string['remotecohortnamefield'] = 'حقل اسم الأتراب البعيد';
$string['remotecohortnamefield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول الأتراب.';
$string['remotecohorttable'] = 'جدول أتراب المستخدم البعيد';
$string['remotecohorttable_desc'] = 'حدد اسم الجدول الذي يحتوي على قائمة من مجموعات المستخدمين.';
$string['remoteuserfield'] = 'حقل المستخدم البعيد';
$string['remoteuserfield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول المستخدم.';
$string['removedaction'] = 'إجراء إزالة خارجي';
$string['removedaction_desc'] = 'حدد إجراء لتنفيذ عندما يختفي المستخدم من مصدر الأتراب الخارجي. يرجى ملاحظة أن بعض بيانات المستخدم والإعدادات يتم تطهيرها من الدورة إذا تمت مزامنتها مع عدم التسجيل في الدورة.';
$string['removefromcohort'] = 'إزالة من الأتراب';
$string['settingscreateusers'] = 'إنشاء مستخدمين';
$string['settingscreateusers_desc'] = 'إنشاء مستخدمين إذا لم يكونوا موجودين.';
$string['settingsheaderdb'] = 'اتصال قاعدة بيانات خارجية';
$string['settingsheaderlocal'] = 'رسم الخرائط الميدانية المحلية';
$string['settingsheaderremote'] = 'مزامنة أترابية عن بعد';
$string['sync'] = 'مزامنة مجموعات مع قاعدة بيانات خارجية';

// Text not changed
