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

$string['archive'] = 'بدء الأرشفة';
$string['configure_description'] = 'هنا يمكنك تكوين عملية الأرشفة. الأرشفة تعني أن الدورة ستكون غير مرئية ، ونقلها إلى فئة الأرشيف المؤكدة وسيتم إلغاء تسجيل جميع مستخدمي الطلاب. سيتم فحص جميع الدورات التي تقع مباشرة في فئات المصدر مقابل الطابع الزمني المختار. اعتمادا على إعداد الطابع الزمني سيكون هناك تدفق follwoing. تاريخ بدء<br /> الدورة:<br /> إذا كان التاريخ ضمن الفترة الزمنية الحالية والأيام المختارة في الماضي ، سيتم أرشفة الدورة. في الخطوة الثانية يتم فحص جميع الدورات في فئة الأرشيف. إذا كان أكثر من عدد الأيام المختارة في الماضي سيتم حذف الدورة. <br /> <br /> نشاط الدورة الأخيرة:<br /> إذا كان التاريخ أكثر من أيام الاختيار في الماضي ، سيتم أرشفة الدورات. في الخطوة الثانية يتم فحص جميع الدورات في فئة الأرشيف. إذا كانت الدورات هناك غير نشطة لأكثر من عدد مزدوج من الأيام في الإعداد سيتم حذف coruses أخيرا. يمكن بدء العملية من خلال نموذج مرتبط في الكتلة .<br /> <br /> يمكن إضافة الكتلة إلى الصفحة الرئيسية فقط. كبديل يمكنك تعيين العملية لتشغيل كمهمة كرون.';
$string['confirm_archiving'] = 'سيتم حفظ دورات الفولولولوفينغ:<br /> <br /> {$a->archived}<br /> <br /> سيتم حذف دورات الفولولولولولوفينغ:<br /> <br /> {$a->deleted}';
$string['confirm_header'] = 'تأكيد الأرشفة';
$string['course_archiving_task'] = 'دورات الأرشفة';
$string['days'] = 'عدد الأيام التي يتعين أرشفها';
$string['eledia_course_archiving:addinstance'] = 'إضافة كتلة أرشفة الدورة';
$string['eledia_course_archiving:use'] = 'استخدام كتلة أرشفة الدورة';
$string['include_subcategories'] = 'تضمين جميع الفئات الفرعية';
$string['last_activity'] = 'نشاط الدورة الأخيرة';
$string['nothing_to_archive'] = 'لا توجد دورات للأرشفة أو لحذف';
$string['notice'] = 'تم حفظ دورات التوليف:<br /> <br /> {$a->archived} دورات<br /> <br /> التولوفينغ حيث تم حذفها:<br /> <br /> {$a->deleted}';
$string['pluginname'] = 'أرشفة الدورة';
$string['remove_error'] = '- أخطاء أثناء إزالة';
$string['remove_success'] = '- تمت إزالة ناجحة';
$string['run_cron'] = 'تفعيل مهمة كرون للأرشفة';
$string['sourcecat'] = 'الفئات التي يجب أرشفتها';
$string['targetcat'] = 'فئة الأرشيف';
$string['targettimestamp'] = 'الطابع الزمني للتحقق';
$string['title'] = 'أرشفة الدورة';
