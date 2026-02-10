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

$string['configure'] = 'تكوين هذا المكون الإضافي';
$string['confirmationemail'] = '<p>عزيزي [منالاسم] ،</p> <p>شكرا لك على الاتصال بنا. إذا لزم الأمر ، سنكون على اتصال بك قريبا جدا. </p> </p> <p>التحيات ،</p> <p>[سوبورتنام]<br> [سيتيفلاسم]<br> <a href="[siteurl]">[سيتيورل]</a>';
$string['confirmationmessage'] = 'شكرا لك على الاتصال بنا ، إذا لزم الأمر ، سوف نكون على اتصال بك قريبا جدا.';
$string['confirmationsent'] = 'تم إرسال بريد إلكتروني إلى عنوانك على {$a}.';
$string['defaultsubject'] = 'رسالة جديدة';
$string['errorsending'] = 'حدث خطأ أثناء إرسال الرسالة. الرجاء المحاولة مرة أخرى لاحقاً.';
$string['errorsendingtitle'] = 'فشل إرسال البريد الإلكتروني';
$string['extrainfo'] = '<hr> <p><strong>معلومات المستخدم إضافية</strong></p> <ul> <li><strong>مستخدم الموقع:</strong>[userstatus]</li> <li><strong>اللغة المفضلة:</strong>[lang]</li> <li><strong>من عنوان IP:</strong>[userip]</li> <li><strong>متصفح الويب:</strong>[http_user_agent]</li> <li><strong>نموذج الويب:</strong>< a href =” [http_referer] "> [http_referer]</a></li> </ul>';
$string['field-email'] = 'إيميل';
$string['field-message'] = 'رسالة';
$string['field-name'] = 'اسم';
$string['field-subject'] = 'موضوع';
$string['forbidden'] = 'ممنوع';
$string['globalhelp'] = 'نموذج الاتصال هو البرنامج المساعد لالموودل الذي يسمح لموقع الويب الخاص بك لمعالجة المعلومات المقدمة من خلال نماذج الويب HTML إلى عنوان البريد الإلكتروني دعم site\'s.';
$string['lockedout'] = 'مقفل';
$string['loginrequired'] = 'تسجيل الدخول مطلوب';
$string['loginrequired_description'] = 'يسمح فقط للمستخدمين الذين قاموا بتسجيل الدخول بإرسال نماذج الاتصال ، ولا يعتبر الضيوف الذين قاموا بتسجيل الدخول.';
$string['norecaptcha'] = 'لا يوجد ريكابتشا';
$string['norecaptcha_description'] = 'Don\'t استخدام ReCAPTCHA مع النماذج التي تم التعامل معها بواسطة نموذج الاتصال.';
$string['nosubjectsitename'] = 'اسم الموقع في حقل موضوع البريد الإلكتروني';
$string['nosubjectsitename_description'] = 'لا تقم بتضمين اسم الموقع في حقل موضوع البريد الإلكتروني.';
$string['notconfirmed'] = 'غير مؤكد';
$string['pluginname'] = 'نموذج الاتصال';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي نموذج الاتصال بتخزين أي بيانات شخصية حول أي مستخدم.';
$string['recapchainfo'] = 'استخدام ريكابتشا';
$string['recapchainfo_description'] = 'ReCAPTCHA ممكّن حاليًا في Moodle. <strong>يجب</strong>عليك:<br> <ul> <li>تأكد من تضمين علامة {recaptcha} في جميع النماذج التي تتم معالجتها بواسطة نموذج الاتصال لموودل. </li> <li>تأكد من تثبيت <a href="https://moodle.org/plugins/filter_filtercodes">البرنامج المساعد FilterCodes</a> وتمكينه. </li> </ul>';
$string['recipient_list'] = 'قائمة المستلمين المتاحين';
$string['recipient_list_description'] = 'يمكنك تكوين قائمة بالمستلمين المحتملين هنا ، أي منها يمكن استخدامه في نموذج جهة اتصال لتحديد مستلم البريد الإلكتروني باستخدام حقل نص مخفي ، أو في قائمة منسدلة محددة للسماح للمستخدمين بتحديد المستلم دون الكشف عن عنوان البريد الإلكتروني الفعلي recipient\'s. إذا كانت القائمة فارغة ، سيتم إرسال رسائل البريد الإلكتروني إلى عنوان البريد الإلكتروني Moodle ، إما عنوان البريد الإلكتروني للدعم أو مسؤول Moodle الأساسي. يجب أن يتكون كل سطر من اسم مستعار نص/تسمية فريدة ، وعنوان بريد إلكتروني واحد واسم ، كل منها مفصولة بأحرف الأنابيب. على سبيل المثال: <pre> الدعم الفني | support@example.com | جو فيكسيت مسؤول الموقع | admin@example.com | السيد. مودل الكهربائية | nikola.tesla@example.com | نيكولا التاريخ | charles.darwin@example.com | السيد. داروين القانون | issac.newton@example.com | إسحاق نيوتن الرياضيات | galileo.galilei@example.com | غاليليو الإنجليزية | | مارك توين الفيزياء | | ألبرت العلوم | | السيد. فلسفة اديسون | aristotle@example.com | أرسط </pre>و';
