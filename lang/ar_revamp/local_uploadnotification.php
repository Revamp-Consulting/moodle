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

$string['actioncreated'] = 'تم إنشاؤه';
$string['actionupdated'] = 'تحديث';
$string['heading'] = 'تحميل إعدادات الإشعارات';
$string['long_diff'] = 'في هذا الملف تم تغيير صفحات {$a}.';
$string['long_diff_many'] = 'في هذا الملف تم تغيير العديد من الصفحات.';
$string['messageprovider:digest'] = 'إخطار ملخص تعديل الدورة';
$string['pluginname'] = 'تحميل إعلام';
$string['printed_changelog_prefix'] = 'هذا الملف هو تحديث {$a->filename} من {$a->date}.';
$string['printed_diff_prefix'] = 'تم تغيير الصفحات التالية من هذا الملف:';
$string['settings_allow_changelog'] = 'السماح لتوليد التغيير التلقائي في الدورات';
$string['settings_allow_changelog_help'] = 'السماح للمعلمين لتمكين الكشف عن التغيير التلقائي لدورتهم. إذا تم تعطيله ، فلن يرى المعلمون هذه الإعدادات ولا يمكنهم تمكين الوظيفة.';
$string['settings_allow_mail'] = 'السماح بتسليم بريد الإشعار';
$string['settings_allow_mail_help'] = 'إذا تم تمكينها ، يمكن إرسال رسائل تحتوي على إشعارات حول مواد جديدة';
$string['settings_course_allow_attachment'] = 'السماح بمرفقات البريد الإلكتروني';
$string['settings_course_allow_attachment_help'] = 'إذا تم تعيين ، يمكن للطلاب الحصول على مواد جديدة مباشرة عن طريق البريد الإلكتروني. تفعيل هذا الخيار لن يرسل تلقائيا مرفق في كل مرة ، ولكن الطلاب لديهم إمكانية لتمكين هذه الوظيفة بالنسبة لهم.';
$string['settings_course_disable'] = 'تعطيل';
$string['settings_course_enable'] = 'تمكين';
$string['settings_course_enable_changelog'] = 'عرض تغيير للحصول على التحديثات.';
$string['settings_course_enable_changelog_help'] = 'إذا تم تعيينها ، سيتم الكشف عن تحديثات المواد المقدمة وسيتم عرض تغيير تحت الملف الحالي. يمكن أن يساعد ذلك طلابك على التعامل مع التغييرات في المستندات.';
$string['settings_course_enable_diff'] = 'اكتشاف الاختلافات في التحديثات';
$string['settings_course_enable_diff_help'] = 'في حالة الضبط ، سيكشف التحليل التلقائي الصفحات التي تم تغييرها إذا قمت بتحديث المواد المقدمة. سيتم عرض رقم الصفحة تحت الملف الحالي.';
$string['settings_course_enable_mail'] = 'تمكين تسليم البريد الإشعارات لتحميلات المواد';
$string['settings_course_enable_mail_help'] = 'لا تفضيل: يمكن لطلابك أن يقرروا بأنفسهم ما إذا كانوا يرغبون في تلقي رسائل البريد الإلكتروني أم<br>لا تعطيل: لن يتم تسليم رسائل للتغييرات المادية في الدورة<br>تمكين: سوف يتلقى الطلاب رسائل للتغييرات المادية ، نتوقع أنها قد منعت التسليم شرح';
$string['settings_course_error_diff_no_changelog'] = 'يتطلب الكشف عن الفرق وظيفة التغيير. الرجاء تمكين التغيير أو تعطيل الكشف عن فرق.';
$string['settings_course_headline'] = 'إعدادات الدورة لتحميل الإخطارات والتغيير جيل.';
$string['settings_course_link'] = 'إعلام التحميل';
$string['settings_course_no_preferences'] = 'لا تفضيلات';
$string['settings_course_require_valid_course_admin'] = 'هذه الميزة متاحة فقط لمدراء الدورة.';
$string['settings_course_require_valid_course_id'] = 'تتوفر هذه الميزة فقط لمعرفات الدورات الصالحة.';
$string['settings_diff_not_available'] = '<p>الكشف عن التغييرات في ملفات PDF غير متوفر لأنه تعذر العثور على <code>فرق</code> الأداة على النظام الخاص بك. إذا قمت بتمكين الإعداد أعلاه ، ألق نظرة في إعدادات المشرف من البرنامج المساعد المحلي ChangelogLib لتحديد المسار الصحيح. تختفي هذه الرسالة إذا أمكن العثور على الأداة. </p>';
$string['settings_digest'] = 'وقت تسليم الخلاصة';
$string['settings_digest_help'] = 'الوقت في كل يوم عندما يجب إرسال ملخصات الإخطار.';
$string['settings_enable_changelog_by_default'] = 'تمكين التغيير بشكل افتراضي';
$string['settings_enable_changelog_by_default_help'] = 'إذا تم تعيين ، سيتم تنشيط التغيير في الدورات التي ليس لديها إعدادات مخصصة. إذا كان المعلم لا يريد هذا ، لديه لتعطيله يدويا.';
$string['settings_enable_diff_by_default'] = 'تمكين الكشف عن الفرق بشكل افتراضي';
$string['settings_enable_diff_by_default_help'] = 'إذا تم تعيينها ، سيتم تنشيط الكشف عن الفرق في الدورات التي لا تحتوي على إعدادات مخصصة. إذا كان المعلم لا يريد هذا ، لديه لتعطيله يدويا.';
$string['settings_max_diff_filesize'] = 'الحجم المسموح به للملفات المحللة للكشف عن الفرق<br>(بالميجابايت)';
$string['settings_max_diff_filesize_help'] = 'إذا كان ملف المواد أكبر من هذه القيمة ، لن يتم حساب أي اختلافات لذلك. تعيين هذه القيمة إلى الصفر لتعطيل الكشف عن الفرق. <br>يتطلب الكشف عن الفرق تغيير تمكين.';
$string['settings_max_mail_amount'] = 'الحد الأقصى لحجم الدورة للإشعارات';
$string['settings_max_mail_amount_help'] = 'ضبط هذه القيمة لتجنب تحميل الكثير في وقت واحد. يحدد حجم الدورة التي يتم تسليم الرسائل إليها.';
$string['settings_max_mail_filesize'] = 'الحد الأقصى لملفات مرفقات البريد<br>(بالكيلوبايت)';
$string['settings_max_mail_filesize_help'] = 'الحد الأقصى لملف المواد المسموح أن ترسل في مرفقات البريد<br>تعيين إلى صفر لتعطيل المرفقات.';
$string['settings_max_mails_for_resource'] = 'الحد الأقصى لرسائل البريد مع نفس المرفق';
$string['settings_max_mails_for_resource_help'] = 'ضبط هذه القيمة لتجنب تحميل الكثير في وقت واحد. يحدد كمية الرسائل مع المرفق التي يسمح ليتم إرسالها على أساس وحدة دورة واحدة.';
$string['settings_pdftotext_not_available'] = '<p>الكشف عن التغييرات في ملفات PDF غير متوفر لأنه تعذر العثور على الأداة <code>pdftotext</code> على النظام الخاص بك. إذا قمت بتمكين الإعداد أعلاه ، ألق نظرة في إعدادات المشرف من البرنامج المساعد المحلي ChangelogLib لتحديد المسار الصحيح. تختفي هذه الرسالة إذا أمكن العثور على الأداة. </p>';
$string['settings_required_mail_suffix'] = 'لاحقة مطلوبة لعناوين البريد الإلكتروني.';
$string['settings_required_mail_suffix_help'] = 'أدخل اسم النطاق المؤسسي للسماح فقط بالعناوين التي تنتهي به. اتركه فارغًا للسماح لجميع الموفر.';
$string['settings_saved_successfully'] = 'تم حفظ إعداداتك.';
$string['settings_user_disable'] = 'تعطيل';
$string['settings_user_enable'] = 'تمكين';
$string['settings_user_enable_digest'] = 'إرسال خلاصة اليوم فقط';
$string['settings_user_enable_digest_help'] = 'ممكن: سوف تتلقى بريد واحد فقط في المساء مع جميع التغييرات في هذا اليوم<br>معطل: سوف تتلقى البريد في أقرب وقت ممكن بعد تحميل';
$string['settings_user_enable_mail'] = 'تمكين تسليم البريد الإشعارات لتحميلات المواد';
$string['settings_user_enable_mail_help'] = 'لا تفضيل: سوف تتلقى رسائل البريد الإلكتروني فقط إذا تمكن المعلم من ذلك صراحة لدورته<br>معطل: لن يتم تسليم رسائل للتغييرات المادية<br>تمكين: سوف تتلقى رسائل لتغييرات جوهرية ، نتوقع أن المعلم قد حظر تسليم صريح';
$string['settings_user_headline'] = 'هل ترغب في تلقي إشعارات عند تحميل مواد جديدة إلى دورة دراسية ؟';
$string['settings_user_link'] = 'إعلام التحميل';
$string['settings_user_max_mail_filesize'] = 'الحد الأقصى لملفات مرفقات البريد<br>(بالكيلوبايت)';
$string['settings_user_max_mail_filesize_help'] = 'يمكنك الحصول على مواد جديدة أو محدثة مباشرة عبر البريد الإلكتروني. وهذا يحدد الحد الأقصى لملف المواد التي يسمح ليتم إرسالها في مرفقات البريد<br>تعيين إلى صفر لتعطيل المرفقات.';
$string['settings_user_max_mail_filesize_not_more_than_admin'] = 'المشرف الموودل يسمح فقط المرفقات تصل إلى {$a}KB';
$string['settings_user_no_preferences'] = 'لا تفضيلات';
$string['settings_user_not_negative'] = 'القيم السلبية غير مسموح بها';
$string['settings_user_require_valid_users'] = 'تتوفر هذه الميزة فقط للمستخدمين صالحين.';
$string['templatemessage'] = 'مرحبا {$a->firstname} ، تغيرت الموارد الأنشطة التالية في الدورات you\'re المسجلين في. {$a->notifications} {$a->signoff} أنت تتلقى هذا البريد لأنك أو أحد المعلمين قد طلبت هذه المعلومات. يمكنك تعديل تفضيلاتك تحت {$a- > user_settings}';
$string['templatemessage_html'] = 'مرحبا {$a->firstname} ،<br><br>تغيرت الموارد الأنشطة التالية في الدورات you\'re المسجلين في. <ul> {$a->notifications} </ul> {$a->signoff}<br><br>أنت تتلقى هذا البريد لأنك أو أحد المعلمين قد طلبت هذه المعلومات. يمكنك تعديل تفضيلاتك تحت التفضيلات الخاصة بك > التفضيلات</a>.';
$string['templateresource'] = '* “{$a->filename}” في “{$a->coursefullname}” ({$a- > url_course}): {$a- > url_file}';
$string['templateresource_html'] = '</a> </a> </li><li>= = = = = = = = = = = = = = = =';
$string['templatesubject_plural'] = 'تحديثات الموارد في دوراتك {$a}';
$string['templatesubject_singular'] = 'تحديثات الموارد في الدورة التدريبية {$a}';
$string['uploadnotification:receivedigest'] = 'تلقي إشعار ملخص تعديل الدورة';
$string['warning'] = 'تحذير';
