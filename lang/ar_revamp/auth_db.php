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

$string['auth_dbcannotconnect'] = 'لا يمكن الاتصال بقاعدة بيانات خارجية.';
$string['auth_dbcannotreadtable'] = 'لا يمكن قراءة الجدول الخارجي.';
$string['auth_dbcantconnect'] = 'تعذر الاتصال بقاعدة بيانات المصادقة المحددة...';
$string['auth_dbchangepasswordurl_key'] = 'عنوان تغير كلمة المرور';
$string['auth_dbcolumnlist'] = 'يحتوي الجدول الخارجي على الأعمدة التالية:<br />{$a}';
$string['auth_dbdebugauthdb'] = 'ADOdb التصحيح';
$string['auth_dbdebugauthdbhelp'] = 'تصحيح اتصال ADOdb إلى قاعدة بيانات خارجية - استخدام عند الحصول على صفحة فارغة أثناء تسجيل الدخول. غير مناسبة لمواقع الإنتاج.';
$string['auth_dbdeleteuser'] = 'المستخدم المحذوف {$a->name} معرف {$a->id}';
$string['auth_dbdeleteusererror'] = 'خطأ في حذف المستخدم {$a}';
$string['auth_dbdescription'] = 'يستخدم هذا الأسلوب جدول بيانات خارجي للتحقق من صحة اسم المستخدم وكلمة المرور. وفي حالة الحسابات الجديدة فقد يتم نسخ المعلومات من الحقول الأخرى أيضا ونقلها إلى نظام Moodle.';
$string['auth_dbextencoding'] = 'ترميز قاعدة بيانات خارجية';
$string['auth_dbextencodinghelp'] = 'الترميز المستخدم في قاعدة بيانات خارجية';
$string['auth_dbextrafields'] = 'هذه الحقول اختيارية، ويمكنك ملء بعض حقول المستخدم في نظام Moodle  مسبقا بالمعلومات من <b>حقول البيانات الخارجية</b> التي تقوم بتحديدها هنا. <br />إذا تركت هذه الأماكن فارغة فسوف يتم اختيار الأوضاع الافتراضية.<br />وفي كل الأحوال، فسوف يتمكن المستخدم من تعديل كل تلك الحقول بعد الدخول.';
$string['auth_dbfieldpass'] = 'اسم الحقل المشتمل على كلمات المرور';
$string['auth_dbfieldpass_key'] = 'حقل كلمة المرور';
$string['auth_dbfielduser'] = 'اسم الحقل المشتمل على أسماء المستخدمين';
$string['auth_dbfielduser_key'] = 'حقل أسم المستخدم';
$string['auth_dbhost'] = 'هذا الحاسب يستضيف مزود قاعدة البيانات.';
$string['auth_dbhost_key'] = 'مستضيف';
$string['auth_dbinsertuser'] = 'مستخدم مضمن {$a->name} معرف {$a->id}';
$string['auth_dbinsertuserduplicate'] = 'خطأ في إدخال المستخدم {$a->username} - تم إنشاء المستخدم مع اسم المستخدم هذا بالفعل من خلال البرنامج المساعد \'RPHT ، @testthistranslatequote .com.';
$string['auth_dbinsertusererror'] = 'خطأ في إدخال المستخدم {$a}';
$string['auth_dbname'] = 'اسم قاعدة البيانات ذاتها';
$string['auth_dbname_key'] = 'اسم قاعدة البيانات';
$string['auth_dbnoexttable'] = 'الجدول الخارجي غير محدد.';
$string['auth_dbnouserfield'] = 'حقل المستخدم الخارجي غير محدد.';
$string['auth_dbpass'] = 'كلمة المرور المطابقة لاسم المستخدم المذكور';
$string['auth_dbpass_key'] = 'كلمة مرور';
$string['auth_dbpasstype'] = 'حدّد الشّكل الذي يستخدمه حقل كلمة السّر. تشفير MD5 مفيد للتّوصيل تطبيقات الويب الشّائعة الأخرى مثل PostNuke';
$string['auth_dbpasstype_key'] = 'تنسيق كلمة المرور';
$string['auth_dbreviveduser'] = 'تم تحديث المستخدم {$a->name} معرف {$a->id}';
$string['auth_dbrevivedusererror'] = 'خطأ في إحياء المستخدم {$a}';
$string['auth_dbsaltedcrypt'] = 'تجزئة سلسلة في اتجاه واحد';
$string['auth_dbsetupsql'] = 'أمر إعداد SQL';
$string['auth_dbsetupsqlhelp'] = 'أمر سكل لإعداد قاعدة بيانات خاصة ، وغالبا ما تستخدم لإعداد ترميز الاتصالات - مثال لميسكل و بوستغريزل: <em>تعيين أسماء \'utf 8\'</em>';
$string['auth_dbsuspenduser'] = 'مستخدم موقوف {$a->name} معرف {$a->id}';
$string['auth_dbsuspendusererror'] = 'خطأ عند تعليق المستخدم: {$a}';
$string['auth_dbsybasequoting'] = 'استخدام علامات اقتباس sybase';
$string['auth_dbsybasequotinghelp'] = 'نمط سيباس اقتباس واحد الهروب - مطلوب لأوراكل ، مس سكل وبعض قواعد البيانات الأخرى. لا تستخدم ل MySQL!';
$string['auth_dbsyncuserstask'] = 'مزامنة مهمة المستخدمين';
$string['auth_dbtable'] = 'اسم الجدول في قاعدة البيانات';
$string['auth_dbtableempty'] = 'الجدول الخارجي فارغ.';
$string['auth_dbtable_key'] = 'جدول';
$string['auth_dbtype'] = 'نوع قاعدة البيانات (أنظر <a href="../lib/adodb/readme.htm#drivers">ADOdb documentation</a> للمزيد من التفاصيل';
$string['auth_dbtype_key'] = 'قاعدة بيانات';
$string['auth_dbupdateusers'] = 'تحديث المستخدمين';
$string['auth_dbupdateusers_description'] = 'بالإضافة إلى إدخال مستخدمين جدد ، قم بتحديث المستخدمين الحاليين.';
$string['auth_dbupdatinguser'] = 'تحديث المستخدم {$a->name} معرف {$a->id}';
$string['auth_dbuser'] = 'اسم المستخدم مع حق الدخول على قاعدة البيانات للقراءة فقط';
$string['auth_dbuser_key'] = 'مستخدم قاعدة بيانات';
$string['auth_dbuserstoadd'] = 'تم أضافة بيانات المستخدم:{$a}';
$string['auth_dbuserstoremove'] = 'تم إزالت بيانات  المستخدم:{$a}';
$string['pluginname'] = 'استخدم قاعدة بيانات خارجية';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لمصادقة قاعدة البيانات الخارجية بتخزين أي بيانات شخصية.';
