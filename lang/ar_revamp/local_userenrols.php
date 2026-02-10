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

$string['ERR_CREATE_GROUP'] = 'السطر% u: غير قادر على إنشاء مجموعة \'%s\' \\ n';
$string['ERR_ENROLL_FAILED'] = 'السطر% u: غير قادر على إنشاء تعيين دور لمعرف المستخدم \'%s\' \\ n';
$string['ERR_ENROLL_META'] = 'السطر% u: لا يوجد تسجيل موجود في metacourse لمعرف المستخدم \'%s\' \\ n';
$string['ERR_GROUP_MEMBER'] = 'السطر% u: غير قادر على إضافة مستخدم \'%s\' إلى المجموعة';
$string['ERR_INVALID_GROUP_ID'] = 'معرف المجموعة% u غير صالح لهذه الدورة. \\ n';
$string['ERR_NO_MANUAL_ENROL'] = 'يجب أن يكون البرنامج المساعد التسجيل اليدوي تمكين.';
$string['ERR_NO_META_ENROL'] = 'يجب أن يكون \'Course ميتا link\' التسجيل المساعد تمكين.';
$string['ERR_PATTERN_MATCH'] = 'السطر% u: غير قادر على تحليل محتويات السطر \'%s\' \\ n';
$string['ERR_USERID_INVALID'] = 'السطر% u: قيمة معرف المستخدم غير صالحة \'%s\' \\ n';
$string['ERR_USER_MULTIPLE_RECS'] = 'السطر% u: قيمة معرف المستخدم \'%s\' ليست فريدة. تم العثور على سجلات متعددة \\ n';
$string['HELP_PAGE_IMPORT'] = 'استيراد عمليات التسجيل ومهام المجموعة';
$string['HELP_PAGE_IMPORT_help'] = '<p> استخدم هذا البرنامج المساعد استيراد المقرر لاستيراد التسجيل المستخدم من ملف نصي محدد في الدورة. لن يتم إنشاء حسابات مستخدمين جديدة ، لذلك يجب أن يكون لكل مستخدم مدرج في ملف الإدخال حساب تم إعداده بالفعل في الموقع. <br /> <br /> إذا تم تضمين اسم مجموعة مع أي سجل مستخدم (خط) ، فسيتم إضافة هذا المستخدم إلى تلك المجموعة إذا كان موجودًا. يمكنك اختياريًا إنشاء مجموعات جديدة إذا لزم الأمر. </p> <ul> <li>يمثل كل سطر من ملف الاستيراد سجل إشارة</li> <li>يجب أن يحتوي كل سجل على حقل واحد على الأقل بقيمة معرف المستخدم ، سواء كان اسم مستخدم أو عنوان بريد إلكتروني أو رقم تعريف داخلي. </li> <li>قد يحتوي كل سجل على حقل اسم مجموعة إضافي ، مفصولة بفاصلة أو فاصلة منقوطة أو حرف علامة تبويب. </li> <li>يمكن تحديد الدور الذي تم تعيين هؤلاء المستخدمين إليه ، ولكن يجب أن يكون افتراضيًا إلى الدور الافتراضي course\'s. </li> <li>أي ، أو لا شيء ، من الحقول يمكن اقتباس ، وسوف يكون حقل اسم المجموعة إذا كان يحتوي على فاصلة أو فاصلة</li> <li>خطوط فارغة في ملف الاستيراد سيتم تخطي</li> <li>ملاحظة: إذا كان المستخدم مسجلا بالفعل في الدورة ، لن يتم إجراء أي تغييرات على ذلك userRPHTQ @testthistranslatequote. تسجيل coms (أي لا تغيير في الدور). </li> </ul> <p> ملاحظة حول metacourses: هذا البرنامج المساعد لن استيراد تسجيل المستخدم في metacourse ، كما ينبغي أن يتم التسجيل في واحدة من دورات الطفل. ومع ذلك ، فإنه سيتم تعيين مجموعات ، وإنشاء مجموعات إذا لزم الأمر ، عندما المستخدم المحدد يرتبط بالفعل مع ميتاكورس عن طريق تسجيل دورة الطفل. <h3>أمثلة</h3> القيمة الشخصية الداخلية والمجموعة <pre> 2144323548 ؛ الثلاثاء مختبر 2144323623 2144323647 ؛ الأربعاء مختبر 2144323638 ؛ الأربعاء عنوان البريد الإلكتروني للم </pre> ختبر <pre> smith-john@university.edu janedoe@university.edu ، “الشرف” ، “HonorsPlus” </pre> أسماء المستخدمين (</p> مفصولة عن حقل المجموعة مع حرف علامة التبويب) <pre> johnsonf “العرض التقديمي ، المجموعة الأولى” samsel عشرة O\'Clock اختبار </pre>';
$string['IMPORT_MENU_LONG'] = 'إدراج ملفات';
$string['IMPORT_MENU_SHORT'] = 'استيراد';
$string['INF_IMPORT_SUCCESS'] = 'نجاح استيراد قيد المستخدم';
$string['INF_METACOURSE_WARN'] = '<b>تحذير</b>: لا يمكنك استيراد التسجيل مباشرة في ميتاكورس. بدلا من ذلك ، جعل التسجيل في واحدة من دورات الأطفال. <br /><br />';
$string['LBL_ENROLL_OPTIONS'] = 'خيارات التسجيل';
$string['LBL_FILE_OPTIONS'] = 'استيراد ملف';
$string['LBL_FILE_OPTIONS_help'] = 'تحميل أو اختيار من مستودع ملف بيانات محدد مع معلومات المستخدم والمجموعة الاختيارية. يجب أن يكون الملف امتداد.txt أو .csv.';
$string['LBL_GROUP'] = 'تعيين للمجموعات:';
$string['LBL_GROUP_CREATE'] = 'إنشاء مجموعات:';
$string['LBL_GROUP_CREATE_help'] = 'إذا كانت المجموعات في ملف الاستيراد غير موجودة ، قم بإنشاء مجموعات جديدة حسب الحاجة ، وإلا قم بتعيين المستخدمين فقط لمجموعات إذا كان اسم المجموعة المحدد موجودًا بالفعل.';
$string['LBL_GROUP_help'] = 'قم بعمل تعيينات المجموعات ، إما استنادًا إلى إدخال الملف ، أو مجموعة محددة.';
$string['LBL_GROUP_ID'] = 'استخدام المجموعة:';
$string['LBL_GROUP_ID_help'] = 'اختر استخدام اسم المجموعة في ملف الإدخال ، إذا تم توفيره ، أو حدد مجموعة موجودة وتجاهل بيانات الإدخال.';
$string['LBL_GROUP_OPTIONS'] = 'خيارات المجموعة';
$string['LBL_IDENTITY_OPTIONS'] = 'هوية المستخدم';
$string['LBL_IMPORT'] = 'استيراد';
$string['LBL_IMPORT_TITLE'] = 'استيراد ملف تسجيل CSV';
$string['LBL_NO_GROUP_ID'] = 'استخدام بيانات الملف';
$string['LBL_NO_ROLE_ID'] = 'لا يوجد عدد من التسجيل';
$string['LBL_ROLE_ID'] = 'الدور:';
$string['LBL_ROLE_ID_help'] = 'ما هو الدور الذي تريد أن يكون للمستخدمين المستوردين في الدورة التدريبية. إذا \'No Enrollment\' ثم سيتم فقط تعيين مجموعة.';
$string['LBL_USER_ID_FIELD'] = 'حقل المستخدم:';
$string['LBL_USER_ID_FIELD_help'] = 'حدد الحقل الموجود في سجل المستخدم الذي يتم تمثيله في العمود الأول من ملف الاستيراد.';
$string['pluginname'] = 'استيراد عمليات التسجيل والمجموعات';
$string['privacy:no_data_reason'] = 'استيراد التسجيل والمجموعات المساعد doesn\'t تخزين أي بيانات شخصية.';
$string['VAL_INVALID_FORM_DATA'] = 'إرسال بيانات النموذج غير صالح.';
$string['VAL_INVALID_SELECTION'] = 'تحديد غير صالح';
$string['VAL_NO_FILES'] = 'لم يتم تحديد أي ملف للاستيراد';

// Text not changed
