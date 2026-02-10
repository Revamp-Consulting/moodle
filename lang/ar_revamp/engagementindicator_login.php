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

$string['eavgsessionlength'] = 'متوسط طول الجلسة المتوقع (بالثواني)';
$string['eloginspastweek'] = 'تسجيل الدخول المتوقع في الأسبوع الماضي';
$string['eloginsperweek'] = 'تسجيل الدخول المتوقع في الأسبوع';
$string['etimesincelast'] = 'الوقت المتوقع منذ آخر تسجيل دخول (ثواني)';
$string['localrisk'] = 'المخاطر المحلية';
$string['localrisk_help'] = 'نسبة المخاطر من هذا تسجيل الدخول وحدها ، من أصل 100. يتم ضرب المخاطر المحلية في ترجيح تسجيل الدخول لتشكيل مساهمة المخاطر.';
$string['logic'] = 'منطق';
$string['logic_help'] = 'يوفر هذا الحقل بعض التبصر في المنطق المستخدم للوصول إلى قيمة المخاطر المحلية.';
$string['maxrisktitle'] = 'لم تقم بتسجيل الدخول';
$string['pluginname'] = 'نشاط تسجيل الدخول';
$string['reasonavgsessionlen'] = '0 ٪ المخاطر لمتوسط طول الجلسة أقل من {$a} ثانية. 100 ٪ لمدة الجلسة 0.';
$string['reasonloginspastweek'] = '0 ٪ المخاطر لأكثر من {$a} تسجيل الدخول في الأسبوع. 100 ٪ ل 0 تسجيل الدخول في الأسبوع الماضي.';
$string['reasonloginsperweek'] = '0 ٪ خطر لتسجيل الدخول إلى الدورة > = {$a} مرات في الأسبوع. 100 ٪ خطر 0 تسجيل الدخول في الأسبوع.';
$string['reasonnologin'] = 'هذا المستخدم لم يقم بتسجيل الدخول إلى الدورة وبالتالي هو في أقصى خطر 100 ٪.';
$string['reasontimesincelogin'] = '0 ٪ خطر لتسجيل الدخول الماضي إلى الدورة بعد أن حدث للتو. التوسع إلى الحد الأقصى للمخاطر 100 ٪ بعد {$a} أيام.';
$string['riskcontribution'] = 'المساهمة في المخاطر';
$string['riskcontribution_help'] = 'مقدار المخاطرة هذا تسجيل الدخول الخاص يساهم في المخاطر الإجمالية التي تم إرجاعها لمؤشر تسجيل الدخول. يتم تشكيل ذلك عن طريق ضرب المخاطر المحلية مع تسجيل الدخول الترجيح. يتم جمع مساهمات المخاطر لكل تسجيل دخول معا لتشكيل المخاطر الإجمالية للمؤشر.';
$string['sessionlength'] = 'طول الجلسة (بالثواني)';
$string['weighting'] = 'الترجيح';
$string['weighting_help'] = 'يوضح هذا الرقم المبلغ الذي يساهم به هذا البند في المخاطر الإجمالية لمؤشر تسجيل الدخول. وسيتم مضاعفة المخاطر المحلية في ذلك لتشكيل المساهمة في المخاطر.';
