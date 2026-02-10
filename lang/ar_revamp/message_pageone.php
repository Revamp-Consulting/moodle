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

$string['assign_deadline_text'] = 'المهام المستحقة خلال {$a} يوم (أيام):';
$string['config_assign_deadline'] = 'إخطارات الموعد النهائي للمهمة';
$string['config_assign_deadline_help'] = 'يرسل رسالة نصية موحدة تحتوي على جميع المواعيد النهائية للمهمة القادمة.';
$string['config_assign_deadline_user'] = 'الافتراضي المستخدم إعلام الموعد النهائي للتعيين';
$string['config_assign_deadline_user_help'] = 'تعيين الافتراضي المستخدم لخيار إشعار الموعد النهائي لتحديد المستخدم. إذا تم تعطيل إشعارات الموعد النهائي للتعيين ، سيتم إخفاء خيار المستخدم.';
$string['config_cron_time'] = 'وقت معالجة الإشعارات';
$string['config_cron_time_help'] = 'الوقت الذي يجب فيه معالجة الموعد النهائي للمهمة والإخطارات. اختيار ساعة في 24 ساعة على مدار الساعة.';
$string['config_deadline_days'] = 'عتبة الإخطار بالموعد النهائي (بالأيام)';
$string['config_deadline_days_help'] = 'تضمين مهمة في إشعار الموعد النهائي عندما يكون تاريخ الاستحقاق أقل من عدد الأيام المحددة هنا.';
$string['config_forum'] = 'إشعارات نشر المنتدى';
$string['config_forum_help'] = 'يرسل رسالة نصية لإعلام المستخدم إذا تم نشر رسالة جديدة إلى منتدى كانوا مشتركين فيه ، لن يتم إرسال إشعارات أخرى من المشاركات الجديدة حتى يعود المستخدم إلى النموذج ويجعل متابعة نشر. يختلف هذا عن إعداد إشعار نشر المنتدى القياسي الذي سيرسل رسالة لكل مشاركة. يتيح استخدام هذا الخيار تقييد عدد الرسائل النصية التي تستهلكها إشعارات المنتدى.';
$string['config_forum_user'] = 'المنتدى نشر إعلام المستخدم الافتراضي.';
$string['config_forum_user_help'] = 'تعيين الافتراضي المستخدم لخيار إعلام نشر المنتدى لكل مستخدم. إذا تم تعطيل إشعارات نشر المنتدى ، فسيتم إخفاء خيار المستخدم.';
$string['config_log'] = 'تسجيل الرسائل';
$string['config_log_help'] = 'يؤدي إلى تضمين كافة الرسائل التي تم إنشاؤها تلقائيًا في سجل رسائل PageOne. إذا كنت بحاجة إلى تحليل سجلات الرسائل لأغراض المحاسبة ، قم بتشغيل هذا.';
$string['forum_reply'] = 'مشاركتك “{$a->sub}” في المنتدى “{$a->fname}” ، بالطبع "" "لديه رد';
$string['pluginname'] = 'رسائل نصية MoodleMobile';
$string['user_assign_deadline'] = 'إرسال إشعارات الموعد النهائي للمهمة عن طريق رسالة نصية.';
$string['user_forum'] = 'إرسال إشعارات الرسائل النصية بالردود على مشاركات المنتدى الخاصة بي.';

// Text not changed
