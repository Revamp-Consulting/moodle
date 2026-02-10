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

$string['backgroundmode'] = 'إرسال البيانات حسب المهمة المجدولة ؟';
$string['backgroundmode_desc'] = 'سيؤدي ذلك إلى إجبار Moodle على إرسال البيانات إلى LRS في الخلفية ، عبر مهمة cron لتجنب حظر استجابات الصفحة. سيؤدي ذلك إلى جعل العملية أقل قربًا من الوقت الحقيقي ، ولكنه سيساعد على منع أداء الموودل غير القابل للتنبؤ المرتبط بأداء LRS.';
$string['endpoint'] = 'نقطة النهاية';
$string['filters'] = 'سجلات التصفية';
$string['filters_help'] = 'تمكين عوامل التصفية التي تتضمن بعض الإجراءات التي سيتم تسجيلها.';
$string['logguests'] = 'تسجيل إجراءات الضيف';
$string['maxbatchsize'] = 'الحد الأقصى لحجم الدفعة';
$string['maxbatchsize_desc'] = 'و ترسل البيانات إلى نظام LRS على دفعات. يتحكم هذا الإعداد في الحد الأقصى لعدد العبارات التي سيتم إرسالها في عملية واحدة. سيؤدي تعيين هذا إلى الصفر إلى إرسال جميع العبارات المتاحة في وقت واحد ، على الرغم من أن هذا غير مستحسن.';
$string['mbox'] = 'التعرف على المستخدمين عن طريق البريد الإلكتروني';
$string['mbox_desc'] = 'سوف البيانات تحديد المستخدمين مع البريد الإلكتروني الخاص بهم (mbox) عند وضع علامة على هذا المربع.';
$string['password'] = 'كلمة السر';
$string['pluginadministration'] = 'إدارة xAPI لوغستور';
$string['pluginname'] = 'لوجستور xAPI';
$string['routes'] = 'تضمين الإجراءات مع هذه المسارات';
$string['sendidnumber'] = 'إرسال رقم معرف الدورة والنشاط';
$string['sendidnumber_desc'] = 'وتشمل البيانات رقم الهوية (المشرف المحدد) للدورات والأنشطة في ملحقات الكائن';
$string['send_response_choices'] = 'إرسال خيارات الاستجابة';
$string['send_response_choices_desc'] = 'سيتم إرسال بيانات لإجابات الأسئلة متعددة الخيارات إلى LRS مع الرد الصحيح والخيارات المحتملة';
$string['send_username'] = 'تحديد المستخدمين حسب المعرف';
$string['send_username_desc'] = 'سوف تحدد البيانات المستخدمين باستخدام اسم المستخدم الخاص بهم عندما يتم وضع علامة على هذا المربع ، ولكن فقط إذا تم تعطيل تحديد المستخدمين عن طريق البريد الإلكتروني.';
$string['settings'] = 'الإعدادات العامة';
$string['shortcourseid'] = 'إرسال اسم الدورة القصيرة';
$string['shortcourseid_desc'] = 'سوف تحتوي البيانات على الاسم القصير لدورة كملحق معرف دورة قصيرة';
$string['submit'] = 'إرسال';
$string['taskemit'] = 'إرسال السجلات إلى LRS';
$string['username'] = 'اسم المستخدم';
$string['xapi'] = 'xAPI';
$string['xapifieldset'] = 'مجموعة حقول المثال المخصصة';
$string['xapisettingstitle'] = 'إعدادات xAPI لوغستور';
