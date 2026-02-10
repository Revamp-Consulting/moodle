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

$string['aggregateavg'] = 'متوسط التقييمات';
$string['aggregatecount'] = 'عدد التقييمات';
$string['aggregatemax'] = 'الحد الأقصى للتقييمات';
$string['aggregatemin'] = 'الحد الأدنى للتقييمات';
$string['aggregatenone'] = 'لا توجد تقييمات';
$string['aggregatesum'] = 'مجموع التقييمات';
$string['aggregatetype'] = 'إجمالي نوع';
$string['aggregatetype_help'] = 'يحدد النوع الإجمالي كيف يتم الجمع بين التقييمات لتشكيل الصف النهائي في gradebook. * متوسط التقييمات - متوسط جميع التقييمات * عدد التقييمات - عدد العناصر المصنفة يصبح الصف النهائي. لاحظ أن المجموع لا يمكن أن يتجاوز الحد الأقصى للدرجة للنشاط. * الحد الأقصى - أعلى تصنيف يصبح الصف النهائي * الحد الأدنى - أصغر تصنيف يصبح الصف النهائي * مجموع - تضاف جميع التقييمات معا. لاحظ أن المجموع لا يمكن أن يتجاوز الحد الأقصى للدرجة للنشاط. إذا تم تحديد “لا تقييمات” ، فلن يظهر النشاط في gradebook.';
$string['allowratings'] = 'هل سيسمح بتقييم العناصر';
$string['allratingsforitem'] = 'جميع التقييمات المسلمة';
$string['capabilitychecknotavailable'] = 'التحقق من الإمكانات غير متوفر حتى يتم حفظ هذا النشاط';
$string['couldnotdeleteratings'] = 'عذرًا ، لا يمكن حذف ذلك لأن الأشخاص قد صنفه بالفعل';
$string['norate'] = 'تصنيف العناصر غير مسموح بها!';
$string['noratings'] = 'لم يتم تسليم أي تقييمات';
$string['noviewanyrate'] = 'يمكن فقط معاينة نتائج عناصر التي قمت بها';
$string['noviewrate'] = 'ليس لديك القدرة على عرض تصنيفات العنصر';
$string['privacy:metadata:rating'] = 'يتم تخزين تصنيف المستخدم الذي تم إدخاله جنبا إلى جنب مع تعيين العنصر الذي تم تصنيفه.';
$string['privacy:metadata:rating:rating'] = 'التقييم الرقمي الذي أدخله المستخدم.';
$string['privacy:metadata:rating:timecreated'] = 'الوقت الذي تم فيه إجراء التقييم لأول مرة.';
$string['privacy:metadata:rating:timemodified'] = 'الوقت الذي تم فيه آخر تحديث للتصنيف.';
$string['privacy:metadata:rating:userid'] = 'المستخدم الذي جعل التقييم.';
$string['rate'] = 'قييم';
$string['ratepermissiondenied'] = 'ليس لديك الصلاحية لتقييم هذا العنصر';
$string['rating'] = 'تقييم';
$string['ratinginvalid'] = 'التقييم غير صالح';
$string['ratings'] = 'تقييمات';
$string['ratingtime'] = 'حصر التقييم بالعناصر ضمن المجال الزمني هذا:';
$string['rolewarning'] = 'الادور المصرح لها للقيام بتقييم';
$string['rolewarning_help'] = 'لتقديم تقييمات المستخدمين تتطلب المزاج/تصنيف: القدرة على معدل وأي قدرات وحدة محددة. يجب أن يتمكن المستخدمون المعيّنون للأدوار التالية من تقييم العناصر. يمكن تعديل قائمة الأدوار عبر رابط الأذونات في كتلة الإدارة.';
$string['scaleselectionrequired'] = 'عند تحديد نوع تجميعي تصنيفات ، يجب عليك أيضًا تحديد استخدام مقياس أو تعيين الحد الأقصى للنقاط.';
