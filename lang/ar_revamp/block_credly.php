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

$string['addnewbadge'] = 'إضافة شارة جديدة';
$string['apikey'] = 'مفتاح واجهة برمجة التطبيقات';
$string['apikeydesc'] = 'مفتاح واجهة برمجة التطبيقات كما هو منصوص عليه في';
$string['apipassword'] = 'كلمة السر';
$string['apipassworddesc'] = 'كلمة المرور بشكل موثوق للمستخدم المصادقة لاستخدامها لمكالمات API التي تحتاج إلى رموز الوصول';
$string['apisecret'] = 'API سر';
$string['apisecretdesc'] = 'سر واجهة برمجة التطبيقات كما هو منصوص عليه في';
$string['apiuser'] = 'اسم المستخدم';
$string['apiuserdesc'] = 'اسم المستخدم بشكل موثوق للمستخدم المصادقة لاستخدامه لمكالمات API التي تحتاج إلى رموز الوصول';
$string['badgeimage'] = 'صورة شارة';
$string['badgeimage_help'] = 'ملف الصورة الذي تريد استخدامه كصورة شارة. من الأفضل استخدام صورة ذات أبعاد مربعة. الحد الأقصى لحجم الملف هو 1 ميب.';
$string['created_at'] = 'تاريخ الإنشاء';
$string['createnewbadge'] = 'إنشاء شارة جديدة';
$string['credly:addinstance'] = 'إضافة كتلة جديدة بشكل محبوب';
$string['credlybadges'] = 'درجات تميز مخلقة';
$string['credlyerrorresponse'] = 'رد الخادم بشكل مخلوق بالخطأ التالي: {$a}';
$string['credly:grantbadge'] = 'منح شارة بشع لمستخدم';
$string['criteria'] = 'المعايير';
$string['criteria_help'] = 'معايير الشارة الجديدة (حتى 500 حرف)';
$string['description'] = 'وصف';
$string['description_help'] = 'وصف طويل للشارة الجديدة (حتى 500 حرف)';
$string['editbadge'] = 'تحرير شارة';
$string['errorexpiresin'] = 'يجب أن تكون قيمة انتهاء الصلاحية قيمة عدد صحيح من 0 إلى {$a}.';
$string['errorfetchingbadgeinfo'] = 'واجه النظام خطأ في محاولة لجلب معلومات الشارة من Credly.';
$string['expires_in'] = 'ينتهي بعد كم ثانية';
$string['expires_in_help'] = 'عدد الثواني حتى تنتهي صلاحية الشارة من لحظة صدورها.';
$string['fetcherror'] = 'واجه النظام خطأ أثناء محاولة استرداد معلومات الشارة.';
$string['grantbadge'] = 'منح شارة';
$string['grantbadgerequired'] = 'مطلوب منك اختيار شارة لمنحها.';
$string['grantedtouser'] = 'تم إصدار الشارة وتم إخطار المستخدم عبر البريد الإلكتروني Credly. قد لا يزال المستخدم بحاجة إلى قبول الشارة اعتمادا على إعدادات حساب Credly للمستخدم.';
$string['granterror'] = 'واجه النظام خطأ أثناء محاولة منح الشارة.';
$string['granttocandidates'] = 'جميع الطلاب';
$string['granttocandidatesmatching'] = 'الطلاب مطابقة “{$a}”';
$string['grantuserrequired'] = 'مطلوب منك تحديد مستخدم لإصدار شارة إليه.';
$string['id'] = 'هو';
$string['image_preview'] = 'معاينة الصورة';
$string['image_preview_current'] = 'معاينة الصورة الحالية';
$string['image_url'] = 'عنوان URL للصورة';
$string['is_claimable'] = 'يمكن المطالبة بها';
$string['is_giveable'] = 'هل يمكن للآخرين إعطاء هذه الشارة ؟';
$string['is_giveable_help'] = 'ما إذا كان يمكن إعطاء الشارة الجديدة من قبل أعضاء Credly بخلاف منشئ المحتوى';
$string['issuebadge'] = 'إصدار شارة';
$string['managebadges'] = 'إدارة درجات التميز';
$string['missingbadgeimage'] = 'صورة شارة مطلوبة';
$string['missingtitle'] = 'اللقب مطلوب';
$string['mybadges'] = 'درجات تميز بلدي';
$string['noearnedbadges'] = 'أنت لم تحصل حتى الآن على أي درجات تميز.';
$string['notconfigured'] = 'لم يتم تكوين المكون الإضافي كتلة بشكل صحيح. بيانات اعتماد API ومصادقة معلومات حساب المستخدم مطلوبة. اضبط المعلمات <a href="{$a->configureurl}">هنا</a>.';
$string['orgid'] = 'معرف المؤسسة';
$string['orgiddesc'] = 'إذا كنت تدير وتمنح شارات نيابة عن مؤسسة ، قم بتعيين هذا إلى المعرف العددي لحساب المؤسسة على Credly. يمكنك العثور على هذه المعلومات عن طريق الوصول إلى حساب المؤسسة والنقر على “عرض الملف الشخصي”. سيتم نقلك إلى عنوان URL مثل http://credly.com/u/< ؛<i>معرف رقمي</i>> ويمكنك استخدام المعرف المعروض في عنوان url. ملاحظة: إذا كنت تستخدم مؤسسة ، يجب عليك التأكد من أن الحساب الذي تستخدمه لاسم المستخدم/كلمة المرور إما مالك أو مدير المؤسسة.';
$string['pluginname'] = 'كريدريد';
$string['selectbadgeaward'] = 'حدد شارة لمنحها';
$string['short_description'] = 'وصف مختصر';
$string['short_description_help'] = 'وصف مختصر للشارة الجديدة (حتى 128 حرفًا)';
$string['showinglatest'] = 'أحدث درجات تميز {$a} الخاصة بك.';
$string['shownumlabel'] = 'كم عدد درجات التميز لإظهارها';
$string['thumbnail'] = 'مصغر';
$string['title'] = 'عنوان';
$string['title_help'] = 'عنوان الشارة الجديدة (حتى 128 حرفا)';
$string['usecache'] = 'استخدام ذاكرة التخزين المؤقت';
$string['usecachedesc'] = 'ما إذا كان سيتم تمكين التخزين المؤقت (24 ساعة) من نتائج أبي في قاعدة البيانات. لا يكون هذا مطلوبًا عادةً لأن Credly يوفر حدودًا كافية. هذا هنا في الغالب كجزء من التعليمات البرمجية القديمة.';
$string['viewallmy'] = 'عرض جميع درجات التميز الخاصة بي';
$string['viewbadge'] = 'عرض الشارة';
$string['viewincredly'] = 'عرض في Credly';
