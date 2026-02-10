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

$string['accountexists'] = 'مستخدم موجود بالفعل على هذا الموقع مع اسم المستخدم هذا. إذا كان هذا هو حسابك ، قم بتسجيل الدخول عن طريق إدخال اسم المستخدم وكلمة المرور الخاصة بك وإضافته كتسجيل دخول مرتبط عبر صفحة تفضيلاتك.';
$string['alreadylinked'] = 'هذا الحساب الخارجي مرتبط بالفعل بحساب على هذا الموقع';
$string['auth_oauth2description'] = 'المصادقة المستندة إلى معايير OAuth 2';
$string['auth_oauth2settings'] = 'إعدادات مصادقة OAuth 2.';
$string['confirmaccountemail'] = 'مرحبا {$a->fullname} ، تم طلب حساب جديد على \'RPHT ، @testthistranslatequote .com باستخدام عنوان البريد الإلكتروني الخاص بك. لتأكيد حسابك الجديد ، يرجى الانتقال إلى عنوان الويب هذا: {$a->link} في معظم برامج البريد ، يجب أن يظهر هذا كرابط أزرق يمكنك النقر عليه فقط. إذا كان هذا doesn\'t يعمل ، ثم قطع ولصق العنوان في سطر العنوان في الجزء العلوي من نافذة متصفح الويب الخاص بك. إذا كنت بحاجة إلى مساعدة ، يرجى الاتصال بمسؤول الموقع ، {$a->admin}';
$string['confirmaccountemailsubject'] = '{$a}: تأكيد الحساب';
$string['confirmationinvalid'] = 'ارتباط التأكيد إما غير صالح أو انتهت صلاحيته. يرجى بدء عملية تسجيل الدخول مرة أخرى لإنشاء بريد إلكتروني جديد للتأكيد.';
$string['confirmationpending'] = 'هذا الحساب في انتظار تأكيد البريد الإلكتروني.';
$string['confirmlinkedloginemail'] = 'مرحبا {$a->fullname} ، تم تقديم طلب لربط {$a->issuername} تسجيل الدخول إلى حسابك على الموقع الإلكتروني الخاص بك عبر البريد الإلكتروني الخاص بك. لتأكيد هذا الطلب وربط تسجيلات الدخول هذه ، يرجى الانتقال إلى عنوان الويب هذا: {$a->link} في معظم برامج البريد ، يجب أن يظهر هذا كرابط أزرق يمكنك النقر عليه فقط. إذا كان هذا doesn\'t يعمل ، ثم قطع ولصق العنوان في سطر العنوان في الجزء العلوي من نافذة متصفح الويب الخاص بك. إذا كنت بحاجة إلى مساعدة ، يرجى الاتصال بمسؤول الموقع ، {$a->admin}';
$string['confirmlinkedloginemailsubject'] = '{$a}: تأكيد تسجيل الدخول المرتبط';
$string['createaccountswarning'] = 'هذا البرنامج المساعد المصادقة يسمح للمستخدمين لإنشاء حسابات على موقع الويب الخاص بك. قد ترغب في تمكين الإعداد “authpreventaccountإنشاء” إذا كنت تستخدم هذا البرنامج المساعد.';
$string['createnewlinkedlogin'] = 'ربط حساب جديد ({$a})';
$string['emailconfirmlink'] = 'ربط حساباتك';
$string['emailconfirmlinksent'] = '<p>تم العثور على حساب موجود مع عنوان البريد الإلكتروني هذا ولكن لم يتم ربطه بعد. </p> <p>يجب ربط الحسابات قبل أن تتمكن من تسجيل الدخول. </p> <p>يجب إرسال بريد إلكتروني إلى عنوانك على <b>{$a}</b>. </p> <p>يحتوي على تعليمات سهلة لربط حساباتك. </p> <p>إذا كان لديك أي صعوبة ، اتصل بمسؤول الموقع. </p>';
$string['info'] = 'حساب خارجي';
$string['issuer'] = 'خدمة OAuth 2';
$string['issuernologin'] = 'لا يمكن استخدام هذا المصدر لتسجيل الدخول';
$string['linkedlogins'] = 'تسجيلات الدخول المرتبطة';
$string['linkedloginshelp'] = 'مساعدة في عمليات تسجيل الدخول المرتبطة';
$string['loginerror_authenticationfailed'] = 'فشلت عملية المصادقة.';
$string['loginerror_cannotcreateaccounts'] = 'تعذر العثور على حساب يحتوي على عنوان بريدك الإلكتروني.';
$string['loginerror_invaliddomain'] = 'عنوان البريد الإلكتروني غير مسموح به في هذا الموقع.';
$string['loginerror_nouserinfo'] = 'لم يتم إرجاع معلومات المستخدم. قد يتم تكوين خدمة OAuth 2 بشكل غير صحيح.';
$string['loginerror_userincomplete'] = 'لم تتضمن معلومات المستخدم التي تم إرجاعها اسم مستخدم وعنوان بريد إلكتروني. قد يتم تكوين خدمة OAuth 2 بشكل غير صحيح.';
$string['noissuersavailable'] = 'لا يسمح لك أي من خدمات OAuth2 التي تم تكوينها بربط حسابات تسجيل الدخول';
$string['notenabled'] = 'عذرًا ، لم يتم تمكين المكون الإضافي للمصادقة OAuth 2';
$string['notloggedindebug'] = 'فشلت محاولة تسجيل الدخول. السبب: {$a}';
$string['notwhileloggedinas'] = 'لا يمكن إدارة عمليات تسجيل الدخول المرتبطة أثناء تسجيل الدخول كمستخدم آخر.';
$string['oauth2:managelinkedlogins'] = 'إدارة حسابات تسجيل الدخول المرتبطة الخاصة';
$string['plugindescription'] = 'يعرض هذا المكون الإضافي للمصادقة قائمة بموفري الهوية الذين تم تكوينهم على صفحة تسجيل الدخول. يتيح تحديد موفر هوية للمستخدمين تسجيل الدخول باستخدام بيانات الاعتماد الخاصة بهم من موفر OAuth 2.';
$string['pluginname'] = 'OAuth 2';
$string['privacy:metadata:auth_oauth2'] = 'مصادقة OAuth 2';
$string['privacy:metadata:auth_oauth2:authsubsystem'] = 'يتم توصيل هذا البرنامج المساعد إلى النظام الفرعي المصادقة.';
$string['privacy:metadata:auth_oauth2:confirmtoken'] = 'رمز التأكيد.';
$string['privacy:metadata:auth_oauth2:confirmtokenexpires'] = 'الطابع الزمني عند انتهاء صلاحية الرمز المميز للتأكيد.';
$string['privacy:metadata:auth_oauth2:email'] = 'البريد الإلكتروني الخارجي الذي يقوم بتعيين هذا الحساب.';
$string['privacy:metadata:auth_oauth2:issuerid'] = 'معرف مصدر OAuth 2 لتسجيل الدخول لـ OAuth 2 هذا';
$string['privacy:metadata:auth_oauth2:tableexplanation'] = 'حسابات OAuth 2 المرتبطة بحساب Moodle user\'s.';
$string['privacy:metadata:auth_oauth2:timecreated'] = 'الطابع الزمني عندما تم ربط حساب المستخدم بتسجيل الدخول OAuth 2.';
$string['privacy:metadata:auth_oauth2:timemodified'] = 'الطابع الزمني عند تعديل هذا السجل.';
$string['privacy:metadata:auth_oauth2:userid'] = 'معرف حساب المستخدم الذي يرتبط تسجيل الدخول OAuth 2 به.';
$string['privacy:metadata:auth_oauth2:usermodified'] = 'معرف المستخدم الذي عدل هذا الحساب.';
$string['privacy:metadata:auth_oauth2:username'] = 'اسم المستخدم الخارجي الذي يقوم بتعيين هذا الحساب.';
