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

$string['both'] = 'داخلي وخارجي';
$string['cannotconnect'] = 'تعذر مصادقة المستخدم ، الرجاء تسجيل الدخول ثم تحميل الملف.';
$string['chooseissuer'] = 'المصدر';
$string['chooseissuer_help'] = 'لإضافة مصدر جديد ، قم بزيارة صفحة خدمات OAuth 2 المشرف. <br> للحصول على مساعدة إضافية في واجهة برمجة تطبيقات OAuth 2 ، يرجى الرجوع إلى وثائق Moodle.';
$string['configplugin'] = 'تكوين ownCloud';
$string['configuration_exception'] = 'حدث خطأ في تكوين عميل OAuth 2: {$a}';
$string['confirmmigration'] = 'هل تريد بالتأكيد ترحيل كافة التهيئة والملفات إلى مستودع Nextcloud ؟ يجب تثبيت مستودع Nextcloud للملفات لمواصلة العمل كما كان من قبل. تحذير: لا يمكن التراجع عن هذا الإجراء!';
$string['contactadminwith'] = 'تعذر تنفيذ الإجراء المطلوب. في حالة حدوث ذلك بشكل متكرر ، يرجى الاتصال بمسؤول الموقع مع المعلومات الإضافية التالية:<br>“<i>{$a}</i>”';
$string['couldnotmove'] = 'تعذر نقل الملف المطلوب في المجلد {$a}.';
$string['defaultreturntype'] = 'نوع الإرجاع الافتراضي';
$string['external'] = 'الخارجية (الروابط المخزنة فقط في الموودل)';
$string['filenotaccessed'] = 'تعذر الوصول إلى الملف المطلوب. يرجى التحقق مما إذا كنت قد اخترت ملف صالح ويتم مصادقتك مع الحساب الصحيح.';
$string['fileoptions'] = 'الأنواع والافتراضات للملفات التي تم إرجاعها قابلة للتكوين هنا. لاحظ أنه سيتم تحديث جميع الملفات المرتبطة خارجياً بحيث يكون المالك هو حساب نظام Moodle.';
$string['foldername'] = 'اسم المجلد الذي تم إنشاؤه في ownCloud users\' الفضاء الخاص الذي يحمل جميع الروابط التي تسيطر عليها الوصول';
$string['foldername_help'] = 'لضمان العثور على المستخدمين الملفات المشتركة معهم ، يتم حفظ المشاركات في مجلد معين. <br> يحدد هذا الإعداد اسم المجلد. من المستحسن اختيار اسم مقترن بمثيل Moodle الخاص بك.';
$string['internal'] = 'داخلي (الملفات المخزنة في Moodle)';
$string['issuervalidation_invalid'] = 'حاليا مصدر {$a} نشط ، ومع ذلك فإنه لا ينفذ جميع نقاط النهاية اللازمة. لن يعمل المستودع.';
$string['issuervalidation_valid'] = 'حاليا مصدر {$a} نشط.';
$string['issuervalidation_without'] = 'لم تقم بتحديد خادم ownCloud كمصدر OAuth 2 حتى الآن.';
$string['migration'] = 'ترحيل المستودع';
$string['migrationexplanation'] = 'بدءًا من Moodle 3.6 ، يتم دمج مستودع ownCloud في Moodle ويسمى الآن مستودع Nextcloud. يلبي كل من ownCloud و Nextcloud. ونتيجة لذلك ، لا يتم الحفاظ على هذا البرنامج المساعد بعد الآن. الرجاء ترحيل الملفات والتكوين إلى المكون الإضافي الجديد للمستودع باستخدام الخيار التالي.';
$string['migrationlink'] = 'بدء الترحيل';
$string['no_right_issuers'] = 'لا يقوم أي من المصدرين الحاليين بتنفيذ جميع نقاط النهاية المطلوبة. يرجى تسجيل جهة إصدار مناسبة.';
$string['notauthorized'] = 'أنت غير مخول لتنفيذ الطلب المطلوب. يرجى التأكد من مصادقتك بالحساب الصحيح.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Link to OAuth 2 services configuration">تكوين خدمات OAuth 2</a>';
$string['owncloud'] = 'ownCloud';
$string['owncloudfilesmigrated'] = 'تم ترحيل كافة التكوين والملفات إلى مستودع Nextcloud. يمكن حذف المكون الإضافي مستودع ownCloud بأمان.';
$string['owncloudfilesnotmigrated'] = 'حدث خطأ عند محاولة ترحيل كافة التكوين والملفات إلى مستودع Nextcloud.';
$string['owncloud:view'] = 'عرض ownCloud';
$string['pluginname'] = 'ownCloud';
$string['pluginname_help'] = 'مستودع ownCloud';
$string['privacy:metadata'] = 'البرنامج المساعد مستودع ownCloud لا يخزن أي بيانات شخصية ولا ينقل بيانات المستخدم إلى النظام البعيد.';
$string['request_exception'] = 'فشل طلب إلى {$a->instance}. {$a->errormessage}';
$string['requestnotexecuted'] = 'تعذر تنفيذ الطلب. إذا كان هذا يحدث بشكل متكرر يرجى الاتصال بالمسؤول عن الدورة أو الموقع.';
$string['right_issuers'] = 'تقوم الجهات المصدرة التالية بتنفيذ نقاط النهاية المطلوبة: <br> {$a}';
$string['supportedreturntypes'] = 'الملفات المدعومة';
