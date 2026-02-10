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

$string['backup'] = 'نسخ إلى عربة المشاركة';
$string['bulkdelete'] = 'حذف بالجملة';
$string['clipboard'] = 'نسخ هذا العنصر المشترك';
$string['confirm_backup'] = 'هل تريد بالتأكيد نسخ هذا النشاط/المورد إلى عربة المشاركة ؟';
$string['confirm_backup_section'] = 'هل تريد نسخ قسم الدورة التدريبية هذا وأنشطته/مصادرها إلى عربة المشاركة ؟';
$string['confirm_delete'] = 'هل أنت متأكد من رغبتك في الحذف ؟';
$string['confirm_delete_selected'] = 'هل تريد بالتأكيد حذف كافة العناصر المحددة ؟';
$string['confirm_restore'] = 'هل أنت متأكد من أنك تريد نسخ هذا العنصر إلى الدورة التدريبية ؟';
$string['confirm_userdata'] = 'هل تريد تضمين بيانات المستخدم في نسخة من هذا النشاط/المورد ؟ OK - نسخ * مع * بيانات المستخدم إلغاء - نسخ * بدون * بيانات المستخدم';
$string['confirm_userdata_section'] = 'هل تريد تضمين بيانات المستخدم في نسخة من هذه الأنشطة/الموارد ؟ OK - نسخ * مع * بيانات المستخدم إلغاء - نسخ * بدون * بيانات المستخدم';
$string['conflict_description'] = 'هل تريد الكتابة فوق عنوان القسم بالطبع ؟';
$string['conflict_description_note'] = '* ستظهر تنسيقات ملخص القسم (لون الخط والصور وما إلى ذلك) بعد نسخها إلى الدورة.';
$string['conflict_no_overwrite'] = 'احتفظ بعنوان القسم الحالي <strong>“{$a}”</strong>';
$string['conflict_overwrite_title'] = 'تغيير عنوان القسم إلى <strong>“{$a}”</strong>';
$string['conflict_submit'] = 'استمر';
$string['copyhere'] = 'نسخ هنا';
$string['forbidden'] = 'لديك don\'t أي أذونات للوصول إلى هذا العنصر المشترك';
$string['inprogess_pleasewait'] = 'الرجاء الانتظار...';
$string['invalidoperation'] = 'تم الكشف عن عملية غير صالحة';
$string['movedir'] = 'الانتقال إلى مجلد';
$string['notarget'] = 'لم يتم العثور على الهدف';
$string['pluginname'] = 'عربة المشاركة';
$string['recordnotfound'] = 'لم يتم العثور على العنصر المشترك';
$string['requireajax'] = 'تتطلب عربة مشاركة AJAX';
$string['requirejs'] = 'تتطلب مشاركة العربة تفعيل جافا سكريبت في متصفحك';
$string['restore'] = 'نسخ إلى الدورة التدريبية';
$string['section_name_conflict'] = 'تعارض عنوان القسم';
$string['settings:userdata_copyable_modtypes'] = 'أنواع وحدات قابلة للنسخ لبيانات المستخدم';
$string['settings:userdata_copyable_modtypes_desc'] = 'أثناء نسخ نشاط في عربة المشاركة ، يعرض مربع حوار خيارًا ما إذا كانت نسخة من النشاط تتضمن بيانات المستخدم الخاصة به أم لا ، إذا تم تحديد نوع الوحدة النمطية الخاصة به في ما سبق وكان لدى المشغل <strong>مزاج/نسخ احتياطي: userinfo</strong>، <strong>moodle/backup: anonymise</strong>و <strong>moodle/restore: إمكانات userinfo</strong> . (افتراضيا ، دور المدير الوحيد لديه تلك القدرات.)';
$string['settings:workaround_qtypes'] = 'الحل البديل لأنواع الأسئلة';
$string['settings:workaround_qtypes_desc'] = 'سيتم تنفيذ الحل البديل لمشكلة استعادة السؤال إذا تم تحديد نوع السؤال الخاص به. عندما تكون الأسئلة المراد استعادتها موجودة بالفعل ، ومع ذلك ، تبدو هذه البيانات غير متناسقة ، سيحاول هذا الحل إنشاء نسخ مكررة أخرى بدلاً من إعادة استخدام البيانات الموجودة. قد يكون من المفيد تجنب بعض أخطاء الاستعادة ، مثل <i>error_item_match_sub_في_db</i>.';
$string['sharing_cart'] = 'عربة المشاركة';
$string['sharing_cart:addinstance'] = 'إضافة كتلة عربة مشاركة جديدة';
$string['sharing_cart_help'] = '<h2 class="helpheading">عملية</h2> <dl style="margin-left:0.5em;"> <dt>النسخ من الدورة إلى عربة المشاركة</dt> <dd>ستلاحظ رمز صغير “نسخ إلى عربة المشاركة” يظهر بعد كل مورد أو نشاط في الدورة. انقر على هذا الرمز لإرسال نسخة من هذا الموارد/النشاط إلى عربة المشاركة. سيتم استنساخ النشاط نفسه فقط ، بدون بيانات المستخدم. </dd> <dt>النسخ من عربة المشاركة إلى الدورة</dt> <dd>انقر على أيقونة “نسخ إلى مسار” في عربة المشاركة وحدد واحدة من علامات الهدف في كل قسم. أو انقر فوق أيقونة “إلغاء” الموجودة فوق تلك. </dd> <dt>جعل المجلدات داخل عربة المشاركة</dt> <dd>انقر على أيقونة “الانتقال إلى مجلد” في عنصر عربة المشاركة. سيظهر مربع إدخال لاسم مجلد جديد إذا there\'s أي مجلد. أو يمكنك تحديد مجلد موجود في القائمة المنسدلة. والتي سيتم استبدالها بمربع إدخال إذا قمت بالنقر فوق رمز “تحرير”. </dd> </dl>';
$string['unexpectederror'] = 'حدث خطأ غير متوقع';
$string['variouscourse'] = 'من مختلف الدورات';
