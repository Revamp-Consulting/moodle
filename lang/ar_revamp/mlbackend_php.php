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

$string['datasetsizelimited'] = 'تم تقييم جزء فقط من مجموعة البيانات بسبب حجمها. تعيين $CFG- > mlbackend_php_no_memory_limit إذا كنت واثقا من أن النظام الخاص بك يمكن التعامل مع مجموعة بيانات {$a}.';
$string['errorcantloadmodel'] = 'ملف نموذج {$a} غير موجود. يجب تدريب النموذج قبل استخدامه للتنبؤ.';
$string['errorlowscore'] = 'دقة التنبؤ بالنموذج الذي تم تقييمه ليست عالية جدا ، لذلك قد لا تكون بعض التنبؤات دقيقة. درجة الموديل = {$a->score} ، الحد الأدنى للدرجة = {$a->minscore}';
$string['errornotenoughdata'] = 'لا توجد بيانات كافية لتقييم هذا النموذج باستخدام طريقة تقسيم الوقت.';
$string['errornotenoughdatadev'] = 'وقد تباينت نتائج التقييم تفاوتا كبيرا. يوصى بجمع المزيد من البيانات للتأكد من أن النموذج صالح. الانحراف المعياري لنتائج التقييم = {$a->deviation} ، الحد الأقصى للانحراف المعياري الموصى به = {$a->accepteddeviation}';
$string['errorphp7required'] = 'PHP آلة التعلم الخلفية يتطلب PHP 7';
$string['pluginname'] = 'PHP آلة التعلم الخلفية';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد PHP تعلم الخلفية بتخزين أي بيانات شخصية.';
