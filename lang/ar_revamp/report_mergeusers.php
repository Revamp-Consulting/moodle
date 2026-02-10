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

$string['dbko'] = '<h1 style="color:#f00;">فشل الدمج! </h1><p>إذا كان محرك قاعدة البيانات يدعم المعاملات ، فقد تم التراجع عن المعاملة الحالية بأكملها ولم يتم إجراء أي تعديل على سجلات قاعدة البيانات الخاصة بك. </p>';
$string['dbok'] = '<h1 style="color:#0c0;">دمج ناجح</h1>';
$string['dbqueries'] = '<h2>فيما يلي الاستعلامات التي تم إرسالها إلى DB</h2><p style="color: #f00;">الرجاء حفظ هذه الصفحة لمزيد من الرجوع إليها. </p>';
$string['description'] = '<h1>دمج اثنين من المستخدمين في حساب واحد. </h1> <p>بالنظر إلى معرف المستخدم المراد حذفه ومعرف المستخدم للاحتفاظ به ، سيؤدي ذلك إلى دمج بيانات المستخدم المرتبطة بمعرف المستخدم السابق في معرف المستخدم الأخير. لاحظ أنه يجب أن يكون كلا معرفات المستخدم موجودًا بالفعل ولن يتم حذف أي حسابات فعليًا. يتم ترك هذه العملية للمسؤول للقيام يدويا. </p> <p>تتضمن هذه العملية بعض الوظائف المعتمدة على قاعدة البيانات وقد لا يكون قد تم اختبارها بالكامل على اختيارك الخاص لقاعدة البيانات. <strong>افعل هذا فقط إذا كنت تعرف ما تفعله لأنه غير قابل للانعكاس! </strong></p>';
$string['errordatabase'] = 'نوع قاعدة البيانات غير معتمد: {$a}';
$string['errornouserid'] = 'لا يمكن استرداد معرف المستخدم';
$string['into'] = 'إلى';
$string['mergeusers'] = 'دمج حسابات المستخدمين';
$string['mergeusers:view'] = 'دمج حسابات المستخدمين';
$string['merging'] = 'دمج';
$string['newuserid'] = 'معرف المستخدم ليتم الاحتفاظ به';
$string['olduserid'] = 'معرف المستخدم المراد إزالته';
$string['pluginname'] = 'دمج حسابات المستخدمين';
$string['tableko'] = 'الجدول {$a}: تحديث لا بأس!';
$string['tableok'] = 'الجدول {$a}: تحديث موافق';
$string['tableskipped'] = 'لأسباب تسجيل أو أمنية نحن تخطي <strong>{$a}</strong>. <br />لإزالة هذه الإدخالات ، احذف المستخدم القديم بمجرد تشغيل هذا البرنامج النصي بنجاح.';
$string['useridnotexist'] = 'معرف المستخدم غير موجود';

// Text not changed
