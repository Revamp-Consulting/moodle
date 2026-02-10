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

$string['alwaysshowlog'] = 'إظهار سجل الاتصالات دائمًا مع خادم البريد ، حتى إذا لم تكن هناك أخطاء.';
$string['credit'] = 'مايكل ميليت - <a href="http://www.tngconsulting.ca/">TNG استشارات شركة</a>';
$string['errorcommunications'] = 'تعذر على Moodle التواصل مع خادم البريد الخاص بك. </p><p><strong>توصية:</strong></p><p>ابدأ بالتحقق من <a href="{$a}" target="_blank">إعدادات البريد Moodle SMTP الخاصة بك</a>. </p><p>إذا كانت تبدو صحيحة ، تحقق من إعدادات خادم SMTP و/أو جدار الحماية للتأكد من أنها تم تكوينها لقبول اتصالات SMTP من خادم الويب Moodle ومن عنوان البريد الإلكتروني الخاص بك بدون رد. لمزيد من المساعدة ، راجع قسم الأسئلة الشائعة في الوثائق.';
$string['errorsend'] = 'تعذر تسليم رسالة البريد الإلكتروني للاختبار إلى ملقم البريد. </p><p><strong>توصية:</strong></p><p>تحقق من <a href="{$a}" target="blank">إعدادات البريد الإلكتروني</a>الخاص بك Moodle. لمزيد من المساعدة ، راجع قسم الأسئلة الشائعة في الوثائق.';
$string['from'] = '{$a->type}: <strong>{$a->email}</strong> (<a href="{$a->url}">1</a>)';
$string['fromemail'] = 'من عنوان البريد الإلكتروني';
$string['heading'] = 'اختبار تكوين البريد الإلكتروني';
$string['message'] = '<p>هذه رسالة اختبار. من فضلك تجاهل. </p> <p>إذا تلقيت هذا البريد الإلكتروني ، فهذا يعني أنك نجحت في تكوين إعدادات البريد الإلكتروني Moodle site\'s. </p> <hr><p><strong>معلومات إضافية عن المستخدم</strong></p> <ul> <li><strong>حالة التسجيل:</strong>{$a->regstatus}</li> <li><strong>اللغة المفضلة:</strong>{$a->lang}</li> <li><strong>، متصفح الويب:</strong>RPHT3 @testthistranslate. com</li> </ul><li><strong>رسالة مقدمة من:</strong> {$a->referer}</li> <li><strong>نسخة الموودل</strong> <li><strong>:</strong> {$a->release}</li> </li>';
$string['notregistered'] = 'غير مسجل أو لم يتم تسجيل الدخول.';
$string['phpmethod'] = 'طريقة PHP الافتراضية';
$string['pluginname'] = 'اختبار البريد الإلكتروني';
$string['pluginname_help'] = 'سيتحقق اختبار البريد الإلكتروني من إعدادات البريد الإلكتروني لموقع Moodle هذا عن طريق إرسال رسالة بريد إلكتروني اختبار إلى العنوان الذي تحدده. لمسؤولي الموقع فقط.';
$string['primaryadminemail'] = 'البريد الإلكتروني الأساسي للمسؤول';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد اختبار البريد الإلكتروني بتخزين أي بيانات شخصية عن أي مستخدم.';
$string['recipientisrequired'] = 'يجب تحديد عنوان البريد الإلكتروني recipient\'s.';
$string['registered'] = 'مستخدم مسجل ({$a}).';
$string['sendmethod'] = 'طريقة إرسال البريد الإلكتروني';
$string['sendtest'] = 'إرسال رسالة اختبار';
$string['sentmail'] = 'تم تسليم Moodle بنجاح رسالة الاختبار إلى خادم البريد SMTP.';
$string['sentmailphp'] = 'تم قبول رسالة اختبار موودل بنجاح من قبل فب ميل.';
$string['smtpmethod'] = 'المضيفين SMTP: {$a}';
$string['toemail'] = 'إلى عنوان البريد الإلكتروني';
$string['youremail'] = 'عنوان بريدك الإلكتروني';
