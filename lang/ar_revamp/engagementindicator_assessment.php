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

$string['dayslate'] = 'أيام متأخرة';
$string['dayslate_help'] = 'عدد الأيام المتأخرة عن تقديم المهمة. وهذا يأخذ في الاعتبار أي تجاوزات في المكان والتي تؤثر على تاريخ الاستحقاق user\'s.';
$string['localrisk'] = 'المخاطر المحلية';
$string['localrisk_help'] = 'نسبة المخاطر من هذا التقييم وحدها ، من أصل 100. يتم ضرب المخاطر المحلية في ترجيح التقييم لتشكيل المساهمة في المخاطر.';
$string['logic'] = 'منطق';
$string['logic_help'] = 'يوفر هذا الحقل بعض التبصر في المنطق المستخدم للوصول إلى قيمة المخاطر المحلية.';
$string['overduegracedays'] = 'أيام النعمة المتأخرة';
$string['overduemaximumdays'] = 'الحد الأقصى للأيام المتأخرة';
$string['overduenotsubmittedweighting'] = 'لم يتم تقديم الترجيح المتأخرة';
$string['overduesubmittedweighting'] = 'تأخر تقديم الترجيح';
$string['override'] = 'تجاوز';
$string['override_help'] = 'تحتوي بعض أنشطة التقييم (أي: مسابقة) على ميزة لتكوين تواريخ استحقاق بديلة للمستخدمين الفرديين أو مجموعات المستخدمين. يشير هذا الحقل إلى أن تاريخ الاستحقاق user\'s تم تنفيذه بالتجاوز.';
$string['pluginname'] = 'نشاط التقييم';
$string['riskcontribution'] = 'المساهمة في المخاطر';
$string['riskcontribution_help'] = 'مقدار الخطر الذي يسهم به هذا التقييم بالذات في مجمل المخاطر التي تم إرجاعها بالنسبة لمؤشر التقييم. يتم تشكيل ذلك عن طريق ضرب المخاطر المحلية مع تقييم الوزن. يتم تجميع مساهمات المخاطر لكل تقييم معا لتشكيل المخاطر الإجمالية للمؤشر.';
$string['status'] = 'منزلة';
$string['status_help'] = 'تشير الحالة إلى ما إذا كان المستخدم قد قدم هذا التقييم أم لا.';
$string['weighting'] = 'الترجيح';
$string['weighting_help'] = 'ويبين هذا الرقم الدرجة القصوى لهذا التقييم كنسبة مئوية من مجموع الدرجات القصوى لجميع التقييمات التي يتبعها مؤشر التقييم. سيتم ضرب الترجيح المحلي في هذا لتشكيل المساهمة في المخاطر.';
