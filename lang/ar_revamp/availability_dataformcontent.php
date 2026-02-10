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

$string['cmid'] = 'سم معرف';
$string['configactivityref'] = 'مرجع النشاط بواسطة';
$string['configactivityref_desc'] = 'يحدد هذا الإعداد خاصية النشاط المستخدمة للإشارة من محتوى Dataform. بشكل افتراضي ، يتم استخدام اسم النشاط لأنه من السهل الرجوع من حقول Dataform statnard مثل التحديد والنص. قد تحتاج إلى استخدام المعرف أو cmid إذا كان لديك على سبيل المثال أنشطة متعددة بنفس الاسم التي تحتاج إلى الرجوع إليها من نفس الهدف Dataform.';
$string['configreservedfield'] = 'اسم الحقل المحجوز';
$string['configreservedfield_desc'] = 'تحدد هذه الإعدادات اسم محجوز لحقل Dataform في Dataform الهدف الذي سيتم استخدامه لتخزين مرجع إلى النشاط المقيد. يجب أن يكون الحقل المعين قادرًا على تخزين العنصر المرجعي للنشاط (اسم النشاط أو المعرف أو cmid) كمحتوى له.';
$string['configreservedfilter'] = 'اسم المرشح المحجوز';
$string['configreservedfilter_desc'] = 'تحدد هذه الإعدادات اسمًا محجوزًا لفلتر Dataform في Dataform الهدف الذي سيتم تطبيقه بواسطة الشرط إذا كان موجودًا. يمكن استخدام مثل هذا الفلتر لإضافة المزيد من القيود استنادًا إلى محتوى Dataform (مثل وقت البدء والنهاية).';
$string['description'] = 'تتطلب من الطلاب أن يكون (أو لا يكون) إدخالات مع الإشارة إلى هذا النشاط في شكل البيانات المحدد.';
$string['error_selectdataform'] = 'يجب تحديد نموذج بيانات للحالة.';
$string['id'] = 'هو';
$string['missing'] = '(نشاط مفقود)';
$string['pluginname'] = 'التقييد حسب محتوى نموذج البيانات';
$string['requires_dataformcontent'] = 'يتم سرد هذا النشاط في <strong>{$a}</strong>';
$string['requires_notdataformcontent'] = 'هذا النشاط غير مدرج في <strong>{$a}</strong>';
$string['reservedfieldname'] = 'النشاط الشرطي';
$string['reservedfiltername'] = 'التوفر';
$string['title'] = 'محتوى نموذج البيانات';
