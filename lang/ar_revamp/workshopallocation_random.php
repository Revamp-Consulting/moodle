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

$string['addselfassessment'] = 'إضافة تقييمات ذاتية';
$string['allocationaddeddetail'] = 'تقييم جديد يتعين القيام به: <strong>{$a->reviewername}</strong> هو مراجع <strong>{$a->authorname}</strong>';
$string['allocationdeallocategraded'] = 'غير قادر على إلغاء تخصيص التقييم المتدرج بالفعل: مراجع <strong>{$a->reviewername}</strong>، مقدم البلاغ: <strong>{$a->authorname}</strong>';
$string['allocationreuseddetail'] = 'التقييم الذي أعيد استخدامه: الإبقاء على <strong>{$a->reviewername}</strong> كمستعرض لـ <strong>{$a->authorname}</strong>';
$string['allocationsettings'] = 'إعدادات التخصيص';
$string['assessmentdeleteddetail'] = 'إلغاء تخصيص التقييم: <strong>{$a->reviewername}</strong> لم يعد مراجع <strong>{$a->authorname}</strong>';
$string['assesswosubmission'] = 'يمكن للمشاركين تقييم دون تقديم أي شيء';
$string['confignumofreviews'] = 'العدد الافتراضي للطلبات التي سيتم تخصيصها عشوائياً';
$string['excludesamegroup'] = 'منع المراجعات من قبل الأقران من نفس المجموعة';
$string['noallocationtoadd'] = 'لا توجد عمليات تخصيص لإضافة';
$string['nogroupusers'] = '<p>تحذير: إذا كانت ورشة العمل في وضع \'visible groups\' أو وضع ، فيجب أن يكون المستخدمون جزءًا من مجموعة واحدة على الأقل للحصول على تقييمات الأقران المخصصة لهم بواسطة هذه الأداة. ولا يزال من الممكن إعطاء المستخدمين غير المجمعين تقييمات ذاتية جديدة أو إزالة التقييمات الحالية. </p> <p>هؤلاء المستخدمين ليسوا حاليا ضمن مجموعة: {$a}</p>';
$string['numofdeallocatedassessment'] = 'إلغاء تخصيص الأنصبة المقررة (التقييمات) {$a}';
$string['numofrandomlyallocatedsubmissions'] = 'تعيين توزيعات {$a} عشوائياً';
$string['numofreviews'] = 'عدد المراجعات';
$string['numofselfallocatedsubmissions'] = 'تقديم (طلبات) التوزيع الذاتي إلى {$a}';
$string['numperauthor'] = 'لكل طلب';
$string['numperreviewer'] = 'لكل مراجع';
$string['pluginname'] = 'تخصيص عشوائي';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد تخصيص عشوائي بتخزين أي بيانات شخصية. البيانات الشخصية الفعلية عن من سيقوم بتقييم من يتم تخزينها في وحدة حلقة العمل نفسها ، وتشكل أساسا لتصدير تفاصيل التقييمات.';
$string['randomallocationdone'] = 'تم تخصيص عشوائي';
$string['removecurrentallocations'] = 'إزالة عمليات التخصيص الحالية';
$string['resultnomorepeers'] = 'لا يتوفر المزيد من الأقران';
$string['resultnomorepeersingroup'] = 'لا يتوفر المزيد من الأقران في هذه المجموعة المنفصلة';
$string['resultnotenoughpeers'] = 'لا يتوفر عدد كاف من أقرانهم';
$string['resultnumperauthor'] = 'محاولة تخصيص {$a} مراجعة (مراجعة) لكل مؤلف';
$string['resultnumperreviewer'] = 'محاولة تخصيص {$a} مراجعة (مراجعات) لكل مراجع';
$string['stats'] = 'إحصاءات المخصصات الحالية';
