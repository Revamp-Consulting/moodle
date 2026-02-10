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

$string['blockstring'] = 'تذكير إتمام الدورة';
$string['criteria_all'] = 'جميع';
$string['criteria_completion'] = 'إكمال الدورة';
$string['criteria_enrolment'] = 'الاشتراك في الدورة';
$string['criteria_error'] = 'لا يمكن الجمع بين الموعد النهائي ومعايير الاشتراك.';
$string['criteria_error2'] = 'لا يمكن الجمع بين الموعد النهائي وجميع المعايير';
$string['daterelative_error'] = 'القيم السلبية مسموح بها!';
$string['email_teacher_notification'] = '{$a->amount} الطلاب في الدورة {$a->course} تم تذكيرهم للتو:';
$string['form_criteria'] = 'معايير التذكير';
$string['form_criteria_help'] = 'تتوفر معايير تذكير مختلفة. للحصول على أوصاف إضافية يرجى البحث عن وثائق كتلة';
$string['form_dateabsolute'] = 'الموعد النهائي';
$string['form_dateabsolute_help'] = 'سيتم إرسال رسائل التذكير في الموعد النهائي';
$string['form_daterelative'] = 'وقت';
$string['form_daterelative_completion'] = 'إرسال تذكير بعد الانتهاء من الدورة';
$string['form_daterelative_help'] = 'يحدد الوقت بعد أي مقدار من الوقت سيتم إرسال التذكير بعد ملء المعايير المختارة';
$string['form_delete'] = 'هل أنت متأكد ؟';
$string['form_header_criteria'] = 'المعايير';
$string['form_header_general'] = 'عام';
$string['form_header_groups'] = 'تصفية المجموعة';
$string['form_header_report'] = 'إعدادات';
$string['form_header_time'] = 'وقت';
$string['form_mailssent'] = 'رسائل تذكيرية تم إرسالها بالفعل';
$string['form_placeholder'] = 'عنصر نائب';
$string['form_subject'] = 'عنوان البريد الإلكتروني';
$string['form_subject_help'] = 'موضوع البريد الإلكتروني للتذكير';
$string['form_text'] = 'البريد الإلكتروني للطالب';
$string['form_text_help'] = 'هنا يمكنك تحديد النص الذي سيحصل عليه الطلاب. يمكن استخدام العناصر النائبة التالية: سيتم استبدال # # #username # # بالطالب ، و # # #usermail # # # مع بريده و # # # # # باسم الدورة الحالية.';
$string['form_text_teacher'] = 'البريد الإلكتروني للمعلمين';
$string['form_text_teacher_help'] = 'هنا يمكنك تحديد النص الذي سيحصل عليه المعلمون بالطبع.. يمكن استخدام العناصر النائبة التالية: # # #coursename # # # لاسم الدورة الحالية. # # # #users # # هي قائمة المستخدمين الذين تم تذكيرهم ، و # # #usercount # # # هو عدد الطلاب الذين تم تذكيرهم';
$string['form_title'] = 'الوصف الداخلي';
$string['form_to_groups'] = 'أجهزة استقبال';
$string['form_to_mail'] = 'الإبلاغ إلى مستخدمين إضافيين';
$string['form_to_mail_help'] = 'هنا يمكنك إضافة مستخدمين إضافيين سيتلقون التقرير. إدراج عناوين البريد الإلكتروني الخاصة بهم, منفصلة مع;';
$string['form_to_reportsuperior'] = 'تقديم التقارير إلى الرؤساء';
$string['form_to_reporttrainer'] = 'تقديم تقرير إلى معلمي الدورات';
$string['form_to_reporttrainer_help'] = 'إذا تم وضع علامة ، سيتم إرسال تقرير إلى معلمي الدورة';
$string['form_to_status'] = 'حالة إتمام الدورة';
$string['form_to_status_all'] = 'جميع';
$string['form_to_status_completed'] = 'مع الانتهاء من الدورة';
$string['form_to_status_notcompleted'] = 'بدون إكمال الدورة';
$string['newblock:addinstance'] = 'إضافة كتلة';
$string['newblock:myaddinstance'] = 'إضافة كتلة إلى بلدي الموودل';
$string['pluginname'] = 'تذكير إتمام الدورة';
$string['tab_course_reminders'] = 'تذكيرات الدورة';
$string['tab_new_reminder'] = 'تذكير جديد';
$string['to_mail_error'] = 'بريد إلكتروني غير صالح! يجب فصل عناوين البريد بواسطة ؛';
