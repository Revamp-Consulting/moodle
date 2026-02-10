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

$string['adminrepository'] = 'مستودع المشرف';
$string['backtocourse'] = 'العودة إلى الدورة';
$string['clinonexistingcontext'] = 'خطأ: سياق غير موجود';
$string['clinonexistingpath'] = 'خطأ: المسار غير موجود';
$string['configdefaulttaxonomypurposeonimport'] = 'الغرض من التصنيف يقول لماذا يتم استخدام التصنيف ل. بعض مخطط البيانات الوصفية يسمح تصنيفات متعددة لاستخدامها في وقت واحد لأغراض متميزة.';
$string['confignotfound'] = 'لم يتم العثور على ملف التكوين';
$string['config_private_catalog'] = 'إذا تم التحقق من ذلك ، لا يمكن الوصول إلى مكتبة تشاردسورس للمستخدمين غير المسجلين. لن تكون فهارس تشاردسورس هارفيستابل من قبل نقطة نهاية أويي';
$string['confirm'] = 'أكد';
$string['deducetaxonomyfrompath'] = 'تخمين التصنيف من المسار';
$string['deducetaxonomyfrompath_help'] = 'إذا تم تمكينه ، فإن المسار النسبي للمورد يشير إلى التصنيف. سيتم ملء تصنيف الانضباط تلقائيا مع إدخالات التصنيف.';
$string['defaulttaxonomypurposeonimport'] = 'الغرض من التصنيف للاستيراد';
$string['doresetvolume'] = 'إعادة تعيين';
$string['errorinvalidresource'] = 'مورد غير صالح';
$string['errorinvalidresourceid'] = 'معرف مورد غير صالح';
$string['errormnetpeer'] = 'خطأ تهيئة عميل MNET';
$string['errornotadir'] = 'دليل الاستيراد غير موجود أو لا يمكن الوصول إليه';
$string['exclusionpattern'] = 'نمط الاستبعاد';
$string['exclusionpattern_help'] = 'لن يتم فهرسة أسماء الملفات المطابقة لهذا النمط. يعترف النمط بحرف البدل (على سبيل المثال ، سيتجاهل “* .jpg” جميع صور JPEG)';
$string['filestoimport'] = 'الملفات التي سيتم استيرادها من {$a}';
$string['forcedelete'] = 'فرض حذف (حتى إذا استخدمت)';
$string['importpath'] = 'مسار استيراد';
$string['importpath_help'] = 'يمكن أن يشير هذا المسار إلى أي موقع في نظام ملفات server\'s المحلي. يجب أن يكون قد تم تحميل الملفات من قبل مسؤول في هذا الموقع ، ويجب أن يكون الموقع قابلاً للقراءة من قبل خادم الويب. سيتم مسح الدليل بأكمله وسيتم فهرسة جميع الملفات الفعلية. قد تتم تهيئة MEtadata من “metadata.csv” اختياري في كل دليل. بالطبع لن يتم فهرسة هذا الملف نفسه.';
$string['installltitool'] = 'تثبيت أداة LTI';
$string['keywords'] = 'Mots clefs';
$string['liked'] = 'أحب: {$a}';
$string['markliked'] = 'أنا أحب ذلك!';
$string['massimport'] = 'استيراد الكتلة';
$string['newresource'] = 'إضافة مورد جديد';
$string['noresources'] = 'لا يحتوي هذا المستودع على موارد محلية';
$string['pluginname'] = 'مركز الموارد المشتركة';
$string['private_catalog'] = 'كتالوج خاص';
$string['publish_sharedresource'] = 'نشر الموارد شاردورد';
$string['reinitialized'] = '{$a} الملفات التي لم يتم وضع علامة عليها';
$string['resetvolume'] = 'إعادة تعيين وحدة التخزين';
$string['resetvolume_help'] = 'عند المعالجة ، يتم وضع علامة على الملفات ببادئة “__” للسماح بإعادة تعيين الاستيراد إذا كانت الذاكرة أو معالجة حدود الفشل. يمكنك إعادة تعيين الحالة الأولية للملفات باستخدام هذا الخيار.';
$string['resourceimport'] = 'استيراد الموارد';
$string['resources'] = 'الموارد';
$string['resourcesadministration'] = 'إدارة الموارد';
$string['resourcespushout'] = 'التصدير إلى مكتبة موفر';
$string['rpcsharedresourceerror'] = 'نموذج RPC / الموارد المتقاسمة/get_list:<br/>{$a}';
$string['sharedresources_library'] = 'مكتبة الموارد المشتركة';
$string['topkeywords'] = 'أفضل الكلمات المفتاحية';
$string['updateresourcespageoff'] = 'إنهاء وضع التحرير';
$string['updateresourcespageon'] = 'تحرير هذه الصفحة';
$string['used'] = 'المستخدم: {$a}';
$string['viewed'] = 'المشاهدة: {$a}';
