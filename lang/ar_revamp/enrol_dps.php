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
$string['cost'] = 'التكلفة';
$string['coursenotfound'] = 'لم يتم العثور على الدورة التدريبية';
$string['currency'] = 'عملة';
$string['defaultrole'] = 'تعيين الدور الافتراضي';
$string['defaultrole_desc'] = 'حدد الدور الذي يجب تعيينه للمستخدمين أثناء تسجيل DPS';
$string['dps:config'] = 'تكوين مثيلات تسجيل DPS';
$string['dps:manage'] = 'إدارة المستخدمين المسجلين';
$string['dps:unenrol'] = 'إلغاء تسجيل المستخدمين من الدورة';
$string['dps:unenrolself'] = 'إلغاء التسجيل الذاتي من الدورة';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل حتى هذا التاريخ فقط.';
$string['enrolperiod'] = 'مدة التسجيل';
$string['enrolperiod_desc'] = 'طول المدة الافتراضية التي يكون فيها التسجيل صالحًا (بالثواني). إذا تم تعيينها إلى الصفر ، فإن مدة التسجيل ستكون غير محدودة بشكل افتراضي.';
$string['enrolperiod_help'] = 'مدة التسجيل صالحة ، بدءا من لحظة تسجيل المستخدم. في حالة الإعاقة ، تكون مدة التسجيل غير محدودة.';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل المستخدمين من هذا التاريخ فصاعدا فقط.';
$string['error_curlrequired'] = 'مطلوب تمديد PHP حليقة للبرنامج المساعد التسجيل DPS.';
$string['error_dpscurrency'] = 'رسوم الدورة ليست بعملة معترف بها من قبل DPS.';
$string['error_dpsinitiate'] = 'تعذر بدء معاملة مع خادم الدفع DPS - يرجى المحاولة مرة أخرى لاحقًا.';
$string['error_enrolmentkey'] = 'مفتاح التسجيل هذا غير صحيح ، يرجى المحاولة مرة أخرى.';
$string['error_paymentfailure'] = 'لم يتم الدفع بنجاح. أرجع DPS Payment Express الخطأ التالي: $a';
$string['error_paymentunsucessful'] = 'لم يتم الدفع بنجاح ، يرجى المحاولة مرة أخرى في وقت لاحق.';
$string['error_txalreadyprocessed'] = 'DPS الدفع السريع: تمت معالجة هذه المعاملة بالفعل.';
$string['error_txdatabase'] = 'فادح: تعذر إنشاء المعاملة DPS في قاعدة بيانات Moodle.';
$string['error_txinvalid'] = 'DPS الدفع السريع: معاملة غير صالحة ، يرجى المحاولة مرة أخرى.';
$string['error_txnotfound'] = 'DPS الدفع السريع: لم يتم العثور على سجل المعاملات الموودل المقابلة.';
$string['error_usercourseempty'] = 'مستخدم أو دورة فارغة';
$string['key'] = 'مفتاح DPS';
$string['key_desc'] = 'هذا هو المفتاح الخاص DPS الذي تم إصداره مع معرف المستخدم.';
$string['nocost'] = 'لا توجد تكلفة مرتبطة بالتسجيل في هذه الدورة!';
$string['pluginname'] = 'بوابة الدفع DPS';
$string['pluginname_desc'] = 'هذا البرنامج المساعد يتيح لك تكوين الدورات التي سيتم دفعها لاستخدام بوابة الدفع ببطاقة الائتمان DPS.';
$string['status'] = 'السماح بتسجيل DPS';
$string['status_desc'] = 'السماح للمستخدمين باستخدام DPS للتسجيل في دورة بشكل افتراضي.';
$string['unavailabletoguest'] = 'تتطلب هذه الدورة الدفع وهي غير متاحة للمستخدم الضيف.';
$string['userid'] = 'معرف مستخدم DPS';
$string['userid_desc'] = 'معرف مستخدم DPS لاستخدامه في تفويض بطاقة الائتمان.';
