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

$string['auth_ldap_syncplusdescription'] = 'يوفر هذا الأسلوب المصادقة ضد ملقم LDAP خارجي. إذا كان اسم المستخدم وكلمة المرور المعطاة صالحين ، يقوم Moodle بإنشاء إدخال مستخدم جديد في قاعدة البيانات الخاصة به. يمكن لهذه الوحدة قراءة سمات المستخدم من LDAP والحقول المطلوبة في Moodle. لتسجيل الدخول التالية فقط يتم التحقق من اسم المستخدم وكلمة المرور.';
$string['auth_remove_deletewithgraceperiod'] = 'تعليق داخلي وحذف داخلي بالكامل بعد فترة السماح';
$string['nouserentriestosuspend'] = 'لا توجد إدخالات مستخدم ليتم تعليقها';
$string['pluginname'] = 'خادم LDAP (مزامنة زائد)';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لمصادقة خادم LDAP (Sync Plus) بتخزين أي بيانات شخصية.';
$string['removeuser_graceperiod'] = 'حذف فترة السماح بالكامل';
$string['removeuser_graceperiod_desc'] = 'بعد تعليق مستخدم داخليًا ، سينتظر البرنامج النصي للمزامنة هذا العدد من الأيام حتى يتم حذف المستخدم بالكامل داخليًا. إذا عاد المستخدم إلى الظهور في LDAP خلال فترة السماح هذه ، سيتم إعادة تنشيط المستخدم. ملاحظة: يتم استخدام هذا الإعداد فقط إذا تم تعيين “إزالة ext user” إلى “تعليق داخلي وحذف داخلي بالكامل بعد فترة سماح”';
$string['syncroles'] = 'وظيفة مزامنة أدوار LDAP (مزامنة زائد)';
$string['sync_script_createuser_enabled'] = 'إذا تم تمكين (افتراضي) ، سيقوم البرنامج النصي التزامن بإنشاء حسابات Moodle لجميع مستخدمي LDAP إذا لم يقوموا بتسجيل الدخول إلى Moodle من قبل. إذا تم تعطيله ، لن يقوم البرنامج النصي للمزامنة بإنشاء حسابات Moodle لجميع مستخدمي LDAP.';
$string['sync_script_createuser_enabled_key'] = 'إضافة مستخدمين جدد';
$string['synctask'] = 'المستخدمين لداب مزامنة وظيفة (مزامنة زائد)';
$string['userentriestosuspend'] = 'إدخالات المستخدمين التي سيتم تعليقها: {$a}';
$string['waitinginremovalqueue'] = 'الانتظار في قائمة انتظار الإزالة لفترة سماح يوم {$a->days}: {$a->name} ID';
