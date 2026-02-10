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

$string['accountscreated'] = 'عدد الحسابات التي تم إنشاؤها: {$a}';
$string['awardall'] = 'منح لجميع المستخدمين ، إنشاء مستخدمين غير موجودين';
$string['awardbadges'] = 'درجات تميز الجائزة';
$string['awarderrors'] = 'أخطاء الجائزة: {$a}';
$string['awardexisting'] = 'الجائزة للمستخدمين الحاليين فقط';
$string['awardnew'] = 'الجائزة للمستخدمين الجدد فقط';
$string['awardresult'] = 'نتيجة';
$string['awardtotal'] = 'مجموع المنح الممنوحة: {$a}';
$string['badge'] = 'شارة';
$string['badgeawarder:addinstance'] = 'إضافة كتلة وكيل شارة';
$string['badgeawarder:myaddinstance'] = 'إضافة كتلة وكيل شارة';
$string['badgeawarder:uploadcsv'] = 'تحميل ملف CSV إلى كتلة وكيل شارة';
$string['badgecsv'] = 'شارة CSV تحميل';
$string['badgecsvpreview'] = 'معاينة منح الشارة على وشك الانتهاء';
$string['blockname'] = 'شارة اواردر';
$string['completion'] = 'الانتهاء';
$string['csv'] = 'ملف CSV شارة';
$string['csvdelimiter'] = 'محدد CSV';
$string['csvfileerror'] = 'حدث خطأ في ملف تحميل CSV';
$string['csvformaterror'] = '<br>فشل مدير CSV في العثور على جميع الحقول المطلوبة ، يتطلب BadgeAwarder الحقول الاسم الأول واسم العائلة والشارة والبريد الإلكتروني في الصف الأول. <br>إذا تلقيت هذه الرسالة ، فقد أحد هذه الحقول أو لم تختر محدد الحقل الصحيح.';
$string['csvline'] = 'خط CSV';
$string['defaultdelimiter'] = 'محدد افتراضي';
$string['defaultencoding'] = 'الترميز الافتراضي';
$string['defaultpreviewrows'] = 'العدد الافتراضي لصفوف المعاينة';
$string['defaultuploadtype'] = 'نوع التحميل الافتراضي';
$string['emailawardsubject'] = 'لقد تلقيت شارة';
$string['emailawardtextexisting'] = 'تهانينا كنت قد تلقيت شارة {$a->badgename}. <br> <br> للوصول إلى شارتك ، تفضل بزيارة {$a->siteurl}';
$string['emailawardtextnew'] = 'تهانينا كنت قد تلقيت شارة {$a->badgename}. <br> <br> <br> للوصول إلى موودل ، وصلت إلى: {$a->siteurl}<br> معلومات تسجيل الدخول الحالية الخاصة بك هي الآن:<br> اسم المستخدم: {$a->username}<br> كلمة المرور:';
$string['emailsend'] = 'إرسال البريد الإلكتروني';
$string['encoding'] = 'ترميز';
$string['enrolment'] = 'التسجيل';
$string['importoptions'] = 'خيارات الإدراج';
$string['line'] = 'خط';
$string['missingbadge'] = 'لم يتم العثور على شارة';
$string['mode'] = 'وضع التحميل';
$string['mode_help'] = 'يسمح لك هذا بتحديد ما إذا كان يمكن إنشاء درجات التميز و/أو تحديثها.';
$string['nothingtodo'] = 'لا يوجد مستخدمين في ملف CSV يمكن منحهم شارة';
$string['nothingtodobutton'] = 'ارجع للخلف';
$string['pluginname'] = 'شارة اواردر';
$string['preview'] = 'معاينة:';
$string['previewcreatenew'] = 'إنشاء مستخدم جديد';
$string['previewskipexisting'] = 'تخطي المستخدم الحالي';
$string['previewskipnonexisting'] = 'تخطي مستخدم غير موجود';
$string['previewupdateexisting'] = 'تحديث المستخدم الحالي';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي Block Badgeawarder بتخزين أي بيانات شخصية. ومع ذلك ، فإنه يستخدم واجهات برمجة تطبيقات Moodle القياسية لإنشاء حسابات مستخدمين جديدة ، وتسجيلهم في دورات محددة ومنحهم درجات تميز محددة استنادًا إلى تحميل CSV للحقول: الاسم الأول ، واسم العائلة ، والبريد الإلكتروني ، والشارة.';
$string['result'] = 'نتيجة';
$string['returntocourse'] = 'العودة إلى الدورة';
$string['rowpreviewnum'] = 'معاينة الصفوف';
$string['rowpreviewnum_help'] = 'عدد الصفوف من ملف CSV التي سيتم معاينتها في الصفحة التالية. هذا الخيار موجود من أجل تحديد حجم الصفحة التالية.';
$string['samplecsv'] = 'تنزيل نموذج ملف csv';
$string['selectcountry'] = 'تحديد الدولة الافتراضية';
$string['showextendedoption'] = 'إظهار الخيارات الموسعة';
$string['statusbadgealreadyawarded'] = 'شارة تم منحها بالفعل';
$string['statusbadgecriteriaerror'] = 'شارة لا تمنح يدويا أو لديها معايير إضافية';
$string['statusbadgenotactive'] = 'شارة غير نشطة';
$string['statusbadgenotexist'] = 'شارة غير موجودة';
$string['statuscoursebadgeonly'] = 'ليست شارة دورة';
$string['statusemailfailed'] = 'تعذر إرسال بريد إلكتروني';
$string['statusemailinvited'] = 'مستخدم جديد عبر البريد الإلكتروني';
$string['statusemailnotified'] = 'تم إعلام المستخدم الحالي';
$string['statusgetuserfailed'] = 'إنشاء أو فشل المستخدم';
$string['statusmissingfields'] = 'الحقول المطلوبة مفقودة';
$string['statusok'] = 'طيب';
$string['statusskipexistinguser'] = 'تخطي المستخدم الحالي';
$string['statusskipinvalidemail'] = 'عنوان بريد إلكتروني غير صالح';
$string['statusskipnewuser'] = 'تخطي مستخدم جديد';
$string['uploadbadgecsv'] = 'تحميل درجات تميز CSV';
$string['uploadbadgecsv_help'] = 'يحتوي كل سطر من الملف على سجل واحد كل سجل عبارة عن سلسلة من البيانات مفصولة بفواصل (أو محددات أخرى) يحتوي السجل الأول على قائمة بأسماء الحقول التي تحدد تنسيق بقية الملف أسماء الحقول المطلوبة هي الاسم الأول ، اسم العائلة ، البريد الإلكتروني ، شارة';
$string['uploadbadgespreview'] = 'تحميل المعاينة درجات تميز';
$string['uploadcsv'] = 'تحميل CSV';
$string['usersawarded'] = 'المستخدمون الذين حصلوا على جائزة';
$string['usersenrolled'] = 'المستخدمون المقيمون: {$a}';
$string['usersettings'] = 'إعدادات المستخدم الجديدة الافتراضية';
