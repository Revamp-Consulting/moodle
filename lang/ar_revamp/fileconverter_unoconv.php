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

$string['pathtounoconv'] = 'المسار إلى تحويل مستند unoconv';
$string['pathtounoconv_help'] = 'المسار إلى تحويل مستند unoconv. هذا قابل للتنفيذ قادر على التحويل بين تنسيقات المستندات المدعومة من قبل ليبروفيس. هذا اختياري ، ولكن إذا تم تحديده ، سيستخدمه Moodle للتحويل تلقائيًا بين تنسيقات المستندات. يستخدم هذا لدعم نطاق أوسع من ملفات الإدخال لميزة PDF التعليق التوضيحي للمهمة.';
$string['pluginname'] = 'أونوكونف';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لمحول مستندات Unoconv بتخزين أي بيانات شخصية.';
$string['test_unoconv'] = 'اختبار مسار unoconv';
$string['test_unoconvdoesnotexist'] = 'لا يشير مسار unoconv إلى برنامج unoconv. الرجاء مراجعة إعدادات المسار.';
$string['test_unoconvdownload'] = 'قم بتنزيل ملف اختبار pdf المحول.';
$string['test_unoconvempty'] = 'لم يتم تعيين مسار unoconv. الرجاء مراجعة إعدادات المسار.';
$string['test_unoconvisdir'] = 'يشير مسار unoconv إلى مجلد ، يرجى تضمين برنامج unoconv في المسار الذي تحدده';
$string['test_unoconvnotestfile'] = 'وثيقة الاختبار المراد تحويلها إلى PDF مفقودة.';
$string['test_unoconvnotexecutable'] = 'يشير مسار unoconv إلى ملف غير قابل للتنفيذ';
$string['test_unoconvok'] = 'يبدو أن مسار unoconv قد تم تكوينه بشكل صحيح.';
$string['test_unoconvversionnotsupported'] = 'إصدار unoconv الذي قمت بتثبيته غير معتمد.';
