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

$string['blockstring'] = 'كتلة سلسلة';
$string['checkaccess'] = 'الاستعلام والتحقق من موفر البيانات';
$string['desc_allowed_ip'] = '<p>قائمة جميع الشبكات المسموح بها لharversters. يمكنك استخدام أي تنسيق شبكة لتحديد الشبكة المسموح بها. </p> <p>على سبيل المثال. 10.168.1.0-10.168.1.100 10.168. *. * 10.168.0.0/16</p> <p>يجب تحديد كل شبكة في سطر منفصل. </p> <p>إذا كان الحقل فارغًا ، فيُسمح للحصادات من الإنترنت بأكمله بحصاد هدف Moodle OAI-PMH. </p>';
$string['desc_allowed_ip_refresh'] = 'قائمة العملاء والخوادم المسموح بها لتحديث البيانات. سيتم تحديث البيانات تلقائيًا بعد محاولة أحد العملاء/الملقمات المدرجة الوصول إلى البيانات بعد وقت انتهاء الصلاحية. إذا لم يكن هناك عملاء/خوادم في القائمة ، فإن أي عميل/خادم يصل إلى البيانات المنتهية الصلاحية من خلال هدف OAI-PMH الخاص بـ Moodle سيؤدي إلى تجديد ذاكرة التخزين المؤقت.';
$string['desc_default_is_shared'] = 'ما هي القيمة الافتراضية للحصاد إذا كانت الدورة hasn\'t محددة الحصاد';
$string['desc_default_language'] = 'اللغة الافتراضية إذا لم يكن لدى الدورة “لغة” محددة';
$string['descfoo'] = 'وصف التكوين';
$string['desc_force_license'] = 'إذا تم تمكين مسؤولي الدورة لن تكون قادرة على اختيار الترخيص الخاص بهم للمواد الخاصة بهم. سيتم استخدام تلك الخادم بدلاً من ذلك.';
$string['desc_license_en'] = 'معلومات الترخيص المخصصة (باللغة الإنجليزية)';
$string['desc_license_local'] = 'معلومات الترخيص المخصصة (بلغة الدورة)';
$string['desc_license_type'] = 'نوع الترخيص الافتراضي للدورة. إذا تم تحديد “مخصص” ثم سيتم استخدام القيم في الترخيص (الإنجليزية) والرخصة (لغة الدورة).';
$string['desc_limited_share'] = 'إذا تم تعيين الافتراضي إلى \'NoRPHTQ @testthistranslatequote .com ، سيتم حصاد البيانات الوصفية لجميع الوحدات النمطية. إذا تم تعيين الافتراضي إلى \'YesRPHTQ @testthistranslatequote .com ، سيتم حصاد البيانات الوصفية فقط من الوحدات المحددة أدناه باستخدام بروتوكول OAI-PMH. يمكن للمدرسين تجاوز هذا الخيار لدوراتهم الدراسية.';
$string['desc_limit_records'] = 'عدد سجلات البيانات الوصفية التي يجب الحد منها لكل طلب. سيتم إرسال السجلات إلى الحصاد في قطع من الرقم المختار حتى يتم إرجاع كافة السجلات بنجاح.';
$string['desc_max_seconds_refresh'] = 'وقت انتهاء الصلاحية الافتراضي لبيانات OAI-PMH المخزنة مؤقتًا. يعني “0" - لا يوجد تخزين مؤقت ، سيؤدي كل طلب إلى إنشاء طلب لقاعدة البيانات. في معظم الحالات ، لن يلاحظ المستخدمون التباطؤ ، لأنه ليس ذلك يتطلب الموارد. فمن المستحسن لخوادم مودل مع متوسط وفوق المتوسط أداء الخادم/هارواري.';
$string['desc_server_admin'] = 'مدير Moodle\'s';
$string['desc_server_id'] = 'معرف خادم OAI-PMH (اسم المضيف)';
$string['desc_server_name'] = 'اسم موودل كمستودع للمواد المستنفدة للأوزون (هدف OAI-PMH)';
$string['desc_server_url'] = 'عنوان URL الهدف OAI-PMH';
$string['desc_shared_modules'] = 'يتم استخدام هذا الخيار فقط إذا تم تمكين جمع البيانات الوصفية من بعض الوحدات النمطية (كمعارضة للجميع). سيتم جمع البيانات الوصفية فقط من وحدات مختارة.';
$string['details'] = 'عرض التفاصيل';
$string['english'] = 'اللغة الإنجليزية:';
$string['info_access'] = 'إعدادات الوصول';
$string['info_license'] = 'إعدادات الترخيص';
$string['info_server'] = 'إعدادات النظام';
$string['info_share'] = 'مشاركة الإعدادات';
$string['label_allowed_ip'] = 'الشبكات المسموح بها (أجهزة الربط)';
$string['label_allowed_ip_refresh'] = 'IP المسموح به للتحديث';
$string['label_default_is_shared'] = 'جمع المعلومات';
$string['label_default_language'] = 'اللغة الافتراضية';
$string['labelfoo'] = 'تسمية التكوين';
$string['label_force_license'] = 'فرض ترخيص الملقم';
$string['label_license_en'] = 'رخصة مخصصة (الإنجليزية)';
$string['label_license_local'] = 'رخصة مخصصة (لغة الدورة)';
$string['label_license_type'] = 'نوع الترخيص الافتراضي';
$string['label_limited_share'] = 'حصاد فقط بعض الوحدات';
$string['label_limit_records'] = 'الحد من السجلات لكل طلب';
$string['label_max_seconds_refresh'] = 'مدة التخزين المؤقت';
$string['label_server_admin'] = 'مدير Moodle\'s';
$string['label_server_id'] = 'معرف خادم OAI-PMH';
$string['label_server_name'] = 'Moodle\'s اسم المضيف';
$string['label_server_url'] = 'عنوان URL الهدف OAI-PMH';
$string['label_shared_modules'] = 'الوحدات المقتنادة';
$string['lic_1'] = 'المجال العام';
$string['lic_2_1_1'] = 'الإسناد وحده من قبل';
$string['lic_2_1_2'] = 'الإحالة + المشتقات غير المشتقة BY-ND';
$string['lic_2_2_1'] = 'نسب + شبيبة BY-SA';
$string['lic_2_2_2'] = 'إسناد + غير تجاري BY-NC';
$string['lic_2_3_1'] = 'إسناد + غير تجاري + غير مشتقات BY-NC-ND';
$string['lic_2_3_2'] = 'إسناد + غير تجاري + شبيه بـ Y-NC-SA';
$string['lic_3'] = 'عمل محمي بحقوق الطبع والنشر';
$string['lic_4'] = 'ترخيص مخصص';
$string['lic_5'] = 'نفس النظام';
$string['license_type'] = 'نوع الترخيص';
$string['local'] = 'الدورة التدريبية:';
$string['odsoaipmh:addinstance'] = 'إضافة كتلة OAI-PMH ODS';
$string['odsoaipmh:myaddinstance'] = 'إضافة أوس أوأي-م كتلة إلى دورة بلدي';
$string['pluginname'] = 'OAI-PMH';
$string['server_license'] = 'نوع ترخيص النظام الافتراضي';
$string['server_sharing'] = 'الوحدات النمطية المفهرسة الافتراضية للنظام';
$string['server_sharing_allow'] = 'حصاد الدورة الافتراضية للنظام';
$string['share_course_allow'] = 'جمع محتوى الدورة';
$string['share_course_allow_1'] = 'استخدام الإعدادات الافتراضية للنظام';
$string['share_course_allow_2'] = 'السماح بجمع محتوى الدورة';
$string['share_course_allow_3'] = 'منع حصاد محتوى الدورة';
$string['share_type'] = 'الوحدات المقتنادة:';
$string['share_type_1'] = 'كما هو الحال في تكوين النظام';
$string['share_type_2'] = 'جميع الوحدات';
$string['share_type_3'] = 'بعض الوحدات';
$string['url_lic_2_1_1'] = 'بواسطة';
$string['url_lic_2_1_2'] = 'من قبل';
$string['url_lic_2_2_1'] = 'من قبل سا';
$string['url_lic_2_2_2'] = 'قبل نورث كارولاينا';
$string['url_lic_2_3_1'] = 'من قبل nc-nd';
$string['url_lic_2_3_2'] = 'من قبل NC-sa';
$string['url_lic_2_base'] = 'http://creativecommons.org/licenses/__LICENSE__/4.0/';
