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

$string['cachedef_courses'] = 'ذاكرة التخزين المؤقت للدورة';
$string['cachedef_schema'] = 'ذاكرة التخزين المؤقت للمخطط';
$string['cascadedeletesettings'] = 'إعدادات الحذف المتتالية';
$string['cleaning'] = 'تنظيف';
$string['disable'] = 'تعطيل';
$string['enable'] = 'تمكين';
$string['enabledisable'] = 'ممكّن';
$string['errordeletingdir'] = '- خطأ - حدث خطأ أثناء حذف الدليل: {$a}';
$string['error:explicitconfigphp'] = 'الرجاء تعيين local_datacleaner_allow_execution في config.php';
$string['info'] = '<p>يمكنك تكوين ما وكيف سيتم تنظيف البيانات بعد استنساخها من الإنتاج. </p><p>بعد استنساخ قاعدة البيانات و sitedata في بيئة أخرى يتم تشغيل CLI التي ستقوم بالتنظيف. يتم إجراء العديد من الفحوصات للتأكد من أنه لا يمكن تشغيل ذلك على بيئة الإنتاج. </p>';
$string['manage'] = 'إدارة مهام التنظيف';
$string['mismatch_threshold'] = 'عتبة عدم التطابق';
$string['mismatch_thresholddesc'] = 'يستخدم منظف البيانات مجريات إرشادي لإنشاء قواعد حذف تتالي في قاعدة البيانات التي aren\'t عادة هناك. قبل إنشاء قاعدة ، فإنه يتحقق من عدد السجلات التي تنتهك العلاقة المحتملة. يتحكم هذا الإعداد في العتبة التي لن يتم إنشاء العلاقة أعلاه (مما يعني أيضًا أنه لن يتم حذف السجلات في الجدول المستهدف). و يعبر عن العتبة كنسبة مئوية من العدد الإجمالي لل سجلات المعنية. إذا كان العدد الإجمالي للسجلات في جدول أقل من 100 ، يتم تجاهل هذه القيمة وأي تعارضات تتسبب في عدم إنشاء القاعدة.';
$string['noplugins'] = 'لم يتم العثور على أية مكونات إضافية لتطهير البيانات.';
$string['notes'] = 'ملاحظات';
$string['pluginname'] = 'منظف البيانات';
$string['progress'] = 'تقدم';
$string['sortorder'] = 'ترتيب الترتيب';
