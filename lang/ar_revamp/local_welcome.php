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

$string['auth_plugins'] = 'الإضافات المصادقة';
$string['auth_plugins_desc'] = 'اختر الإضافات المصادقة التي يجب إرسال رسالة ترحيب لها';
$string['configure'] = 'تكوين هذا المكون الإضافي';
$string['customprofilefields'] = 'حقول ملف تعريف مخصص';
$string['default_moderator_email'] = '<html> <body> <table cellspacing="0" cellpadding="8"> <tr><td colspan="2"><h3>مستخدم موقع جديد [[الاسم الكامل]]</h3> تم إنشاء حساب جديد مع التفاصيل التالية: الاسم:</td></tr> <tr><td>[[الاسم</td><td>الكامل]] اسم</td></tr> <tr><td>المستخدم: [[اسم</td><td>المستخدم]]</td></tr> <tr><td>البريد الإلكتروني:</td><td>[[البريد الإلكتروني]</td>< / آر > </table> </body> </html>';
$string['default_moderator_email_subject'] = 'قام مستخدم جديد بالتسجيل في [[sitename]]: [[الاسم الكامل]]';
$string['defaultprofilefields'] = 'حقول التشكيل الجانبي الافتراضية';
$string['default_user_email'] = '<html> <body> <table cellspacing="0" cellpadding="8"> <tr><td colspan="2"><h3>مرحبا بكم [[fullname]]</h3> تم إنشاء حساب موودل الخاص بك وyou\'re على استعداد للذهاب! تم إنشاء حسابك على [[[sitelink]] مع التفاصيل التالية:</td></tr> <tr><td>الاسم:</td><td>[[[fullname]]]</td></tr> <tr><td>اسم المستخدم:</td><td>[[اسم المستخدم]]</td></tr> <tr><td>البريد الإلكتروني:</td><td>[[البريد الإلكتروني]]</td></tr> <tr><td colspan="2">إذا فقدت كلمة المرور الخاصة بك ، فمن السهل:<br>[[[ إعادة تعيين كلمة المرور]]</tr> </table> </body> </html>';
$string['default_user_email_subject'] = 'مرحبا [[الاسم الكامل]] مرحبا بكم في [[sitename]]';
$string['fieldname'] = 'اسم الحقول';
$string['globalhelp'] = 'هذا البرنامج المساعد لموودل يرسل رسالة ترحيب شكلي للمستخدمين الجدد. <br><br>يستخدم البرنامج المساعد نظام الحدث في Moodle وسيتم triggerd عند إنشاء مستخدم جديد ، بغض النظر عما إذا كان هذا حساب تم إنشاؤه يدويا أو حساب تم إنشاؤه باستخدام التسجيل الذاتي. <br> <br> تعرض الجداول الموجودة في هذه الصفحة حقول التشكيل الجانبي المتوفرة التي يمكن استخدامها في قالب الرسالة على صفحة التكوين plugin\'s هذه. القيم الموضحة في هذا الجدول هي قيم حقل ملف التعريف الخاص بك ، سيتم استبدالها بقيم المستلمين عند إرسال البريد الإلكتروني الترحيبي.';
$string['message_moderator'] = 'رسالة المشرف';
$string['message_moderator_desc'] = 'إرسال الرسالة إلى المشرفين';
$string['message_moderator_enabled'] = 'تمكين رسائل المشرف';
$string['message_moderator_enabled_desc'] = 'يتيح مربع الاختيار هذا إرسال رسائل الإعلام إلى المشرفين';
$string['message_moderator_subject'] = 'موضوع مدير المناقشة';
$string['message_moderator_subject_desc'] = 'سيكون هذا موضوع البريد الإلكتروني الذي يتم إرساله إلى المشرف. استخدم [[الاسم الكامل]] كعلامة ، يتم استبدال هذا ويل مع المستخدمين الاسم الأول اسم العائلة.';
$string['message_user'] = 'رسالة المستخدم';
$string['message_user_desc'] = 'إرسال الرسالة إلى المستخدمين الجدد';
$string['message_user_enabled'] = 'تمكين رسائل المستخدم';
$string['message_user_enabled_desc'] = 'يتيح مربع الاختيار هذا إرسال رسائل الترحيب للمستخدمين الجدد<br><br>زيارة <a href="{$a}">هذه الصفحة للاطلاع على قائمة الحقول المتاحة</a>';
$string['message_user_subject'] = 'موضوع المستخدم';
$string['message_user_subject_desc'] = 'سيكون هذا موضوع البريد الإلكتروني الذي يتم إرساله إلى المستخدم. استخدم [[الاسم الكامل]] كعلامة ، سيتم استبدال هذا مع المستخدمين الاسم الأول اسم العائلة.';
$string['moderator_email'] = 'البريد الإلكتروني للمشرف';
$string['moderator_email_desc'] = 'يتم إرسال إشعارات المستخدم الجديدة إلى عنوان البريد الإلكتروني هذا';
$string['pluginname'] = 'مودل ترحيب';
$string['resetpass'] = 'إعادة تعيين كلمة المرور هنا';
$string['sender_email'] = 'عنوان البريد الإلكتروني للمرسل';
$string['sender_email_desc'] = 'عندما يقوم المستخدمون الجدد بتسجيل الدخول إلى عنوان البريد الإلكتروني هذا لإرسال رسالة إعلام ، سيتمكن المستخدمون من رؤية عنوان البريد الإلكتروني هذا';
$string['sender_firstname'] = 'اسم المرسل الأول للرسالة';
$string['sender_firstname_desc'] = 'الاسم الأول المستخدم عند إرسال البريد للمستخدمين.';
$string['sender_lastname'] = 'اسم العائلة';
$string['sender_lastname_desc'] = 'الاسم الأخير المستخدم عند إرسال البريد إلى المستخدمين.';
$string['type'] = 'نوع';
$string['welcomefields'] = 'حقول قالب إضافية';
$string['yourvalue'] = 'القيمة الخاصة بك';
