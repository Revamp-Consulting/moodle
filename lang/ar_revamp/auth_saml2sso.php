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

$string['auth_saml2ssodescription'] = 'يمكن للمستخدمين تسجيل الدخول باستخدام مزود الهوية SAML2';
$string['error_create_user'] = 'حدث خطأ عند إنشاء حساب مستخدم. الرجاء الاتصال بالمسؤول.';
$string['error_entityid'] = 'يجب إعطاء اسم مصدر SP';
$string['error_field_idp_firstname'] = 'حقل الاسم الأول من IdP إلزامي';
$string['error_field_idp_lastname'] = 'حقل اسم العائلة من IdP إلزامي';
$string['error_idpattr'] = 'يجب إعطاء سمة تعيين اسم المستخدم';
$string['error_lockconfig_field_map_email'] = 'عنوان البريد الإلكتروني في حقول تعيين البيانات إلزامي';
$string['error_lockconfig_field_map_firstname'] = 'الاسم الأول في حقول تعيين البيانات إلزامي';
$string['error_lockconfig_field_map_lastname'] = 'اسم العائلة في حقول تعيين البيانات إلزامي';
$string['error_sp_path'] = 'يجب إعطاء مسار موفر خدمة SAML2 (SP) في التكوين';
$string['help_autocreate'] = 'السماح بإنشاء مستخدمين جدد ؟';
$string['help_dual_login'] = 'حدد ما إذا كان يمكن للمستخدمين تسجيل الدخول مباشرة إلى Moodle. لتجاوز IdP يجب إضافة saml = off المعلمة. مثال: /تسجيل الدخول/index.php ؟ saml = إيقاف';
$string['help_edit_profile'] = 'إذا لم يتمكن المستخدمون من تحرير الملف الشخصي ، فسيشاهدون won\'t الرابط إلى الملف الشخصي';
$string['help_entityid'] = 'اسم مصدر سب متاح في/config/authsources.php';
$string['help_field_idp_firstname'] = 'حقل من IdP يحتوي على الاسم الأول للمستخدم';
$string['help_field_idp_fullname'] = 'اسم المستخدم من IdP هو حقل واحد ؟ إذا كانت الإجابة بنعم ، املأ بنفس القيمة في الحقول الاسم الأول واسم العائلة أدناه';
$string['help_field_idp_lastname'] = 'حقل من IdP يحتوي على اسم العائلة للمستخدم';
$string['help_idpattr'] = 'ما السمة من IdP يجب استخدامها لاسم المستخدم ؟';
$string['help_logout_url_redir'] = 'URL لإعادة توجيه المستخدمين عند تسجيل الخروج. إذا كان عنوان URL غير صالح أو فارغ ، فسيتم إعادة التوجيه إلى الصفحة الرئيسية Moodle. (مثال: https://go.to/another/url)';
$string['help_moodle_mapping'] = 'أين تتحقق من وجود اسم المستخدم ؟ إذا كنت تستخدم رقم التعريفي ، تذكر تعيين في تعيين البيانات أدناه';
$string['help_single_signoff'] = 'واحد تسجيل الخروج المستخدمين من مودل و إدب ؟';
$string['help_sp_path'] = 'المسار المطلق لتثبيت SP.: /var/www/simplesamlphp/';
$string['label_autocreate'] = 'إنشاء تلقائي للمستخدمين';
$string['label_dual_login'] = 'تسجيل الدخول المزدوج';
$string['label_edit_profile'] = 'هل يمكن للمستخدم تعديل الملف الشخصي ؟';
$string['label_entityid'] = 'اسم مصدر SP';
$string['label_field_idp_firstname'] = 'حقل الاسم الأول من IdP';
$string['label_field_idp_fullname'] = 'الاسم الكامل من IdP';
$string['label_field_idp_lastname'] = 'حقل اسم العائلة من IdP';
$string['label_idpattr'] = 'تعيين اسم المستخدم';
$string['label_instructions_p1'] = '<p>يجب ملء حقول تعيين البيانات التالية على النحو التالي:</p><ul><li>Firstname = > givenName اسم</li><li>العائلة = > اسم</li>العائلة<li>عنوان البريد الإلكتروني: = > البريد الإلكتروني</li></ul><p>يمكنك تغيير هذا في <code>$stringMapping</code> صفيف في <code>auth.php</code> </p>';
$string['label_instructions_title'] = 'تعليمات';
$string['label_logout'] = 'انقر هنا لتسجيل الخروج';
$string['label_logout_url_redir'] = 'URL لتسجيل الخروج';
$string['label_moodle_mapping'] = 'التحقق من اسم المستخدم';
$string['label_single_signoff'] = 'تسجيل خروج واحد';
$string['label_sp_path'] = 'مزود خدمة SAML2 (SP)';
$string['nouser'] = 'There\'s لا يسمح لأي مستخدم مع معرف المقدمة والاشتراك التلقائي. معرف المقدمة هو:';
$string['pluginname'] = 'SAML2 مصادقة SSO';
$string['settings_saml2sso'] = '';
$string['success_config'] = 'تم حفظ كافة حقول التكوين بنجاح';
