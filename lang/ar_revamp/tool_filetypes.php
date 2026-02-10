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

$string['addfiletypes'] = 'إضافة نوع ملف جديد';
$string['corestring'] = 'سلسلة لغة بديلة';
$string['corestring_help'] = 'هذا الإعداد يمكن استخدامها لتحديد سلسلة لغة مختلفة من ملف اللغة mimetypes.php الأساسية. عموما يجب أن تترك فارغة. بالنسبة للأنواع المخصصة ، استخدم حقل الوصف.';
$string['defaulticon'] = 'رمز افتراضي لنوع MIME';
$string['defaulticon_help'] = 'إذا كان هناك ملحقات ملفات متعددة بنفس نوع MIME ، حدد هذا الخيار لأحد الإضافات بحيث يتم استخدام الرمز الخاص به عند تحديد رمز من نوع MIME.';
$string['deletea'] = 'حذف {$a}';
$string['delete_confirmation'] = 'هل أنت متأكد تماما من أنك تريد إزالة <strong>.{$a}</strong>؟';
$string['deletefiletypes'] = 'حذف نوع ملف';
$string['description'] = 'وصف مخصص';
$string['description_help'] = 'وصف بسيط لنوع الملف ، على سبيل المثال \'Kindle ebook\'. إذا كان موقعك يدعم لغات متعددة ويستخدم عامل تصفية متعدد اللغات ، يمكنك إدخال علامات متعددة اللغات في هذا الحقل لتوفير وصف بلغات مختلفة.';
$string['descriptiontype'] = 'نوع الوصف';
$string['descriptiontype_custom'] = 'وصف مخصص محدد في هذا النموذج';
$string['descriptiontype_default'] = 'الافتراضي (نوع MIME أو سلسلة اللغة المقابلة إذا كان متوفرا)';
$string['descriptiontype_help'] = 'هناك ثلاث طرق ممكنة لتحديد وصف. * يستخدم السلوك الافتراضي نوع MIME. إذا كان هناك سلسلة لغة في mimetypes.php المقابلة لنوع MIME ، فسيتم استخدامها ؛ وإلا سيتم عرض نوع MIME نفسه للمستخدمين. * يمكنك تحديد وصف مخصص في هذا النموذج. * يمكنك تحديد اسم سلسلة لغة في mimetypes.php لاستخدامها بدلاً من نوع MIME.';
$string['descriptiontype_lang'] = 'سلسلة لغة بديلة (من mimetypes.php)';
$string['displaydescription'] = 'وصف';
$string['editfiletypes'] = 'تحرير نوع ملف موجود';
$string['emptylist'] = 'لا توجد أنواع ملفات محددة.';
$string['error_addentry'] = 'يجب ألا يحتوي ملحق نوع الملف والوصف ونوع MIME والرمز على تغذية السطر وأحرف فاصلة منقوطة.';
$string['error_defaulticon'] = 'تم بالفعل وضع علامة على ملحق ملف آخر بنفس نوع MIME كرمز افتراضي.';
$string['error_extension'] = 'ملحق نوع الملف <strong>{$a}</strong> موجود بالفعل أو غير صالح. يجب أن تكون ملحقات الملفات فريدة ويجب ألا تحتوي على أحرف خاصة.';
$string['error_notfound'] = 'لا يمكن العثور على نوع الملف مع ملحق {$a}.';
$string['extension'] = 'تمديد';
$string['extension_help'] = 'ملحق اسم الملف بدون النقطة ، على سبيل المثال \'mobiRPHTQ @testthistranslatequote .com';
$string['groups'] = 'نوع المجموعات';
$string['groups_help'] = 'قائمة اختيارية بمجموعات نوع الملف التي ينتمي إليها هذا النوع. هذه فئات عامة مثل \'documentRPHTQ @testthistranslatequote .com و \'imageRPHTQ @testthistranslatequote .com.';
$string['icon'] = 'رمز الملف';
$string['icon_help'] = 'اسم ملف الأيقونة. يتم أخذ قائمة الرموز من الدليل/pix/f داخل تثبيت Moodle الخاص بك. يمكنك إضافة رموز مخصصة لهذا المجلد إذا لزم الأمر.';
$string['mimetype'] = 'نوع MIME';
$string['mimetype_help'] = 'نوع MIME المرتبط بنوع الملف هذا ، على سبيل المثال \'application / x-mobipocket-ebook\'';
$string['pluginname'] = 'أنواع الملفات';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لأنواع الملفات بتخزين أي بيانات شخصية.';
$string['revert'] = 'استعادة {$a} إلى الإعدادات الافتراضية موودل';
$string['revert_confirmation'] = 'هل تريد بالتأكيد استعادة <strong>.{$a}</strong> إلى الإعدادات الافتراضية لـ Moodle ، مع تجاهل التغييرات التي أجريتها ؟';
$string['revertfiletype'] = 'استعادة نوع ملف';
$string['source'] = 'نوع';
$string['source_custom'] = 'عرف';
$string['source_deleted'] = 'المحذوفة';
$string['source_modified'] = 'تم التعديل';
$string['source_standard'] = 'معيار';

// Text not changed
