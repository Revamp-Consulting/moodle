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

$string['childcategorypermissions'] = 'ليس لديك إذن لنقل الدورات إلى تلك الفئة';
$string['course_merge:categorize_course'] = 'إعادة تصنيف دورات المصدر';
$string['course_merge:create_course'] = 'إنشاء قذيفة دورة مدمجة';
$string['course_merge:override_format'] = 'السماح بتجاوز تنسيق القالب';
$string['coursemergesamecategory'] = 'دورات في نفس الفئة';
$string['coursemergesameparent'] = 'دورات مع نفس الفئة الأم';
$string['coursemergeunlimited'] = 'لا توجد قيود';
$string['coursenameformat'] = 'تنسيق اسم الدورة';
$string['coursenameformat_desc'] = 'تعبير منتظم يصف الاسم الكامل للدورة القياسية. اترك فارغًا لتعطيل ما قبل التعداد بالاسم الكامل.';
$string['coursestomerge'] = 'الدورات التي يتعين دمجها';
$string['coursestoodeep'] = 'لا يمكن دمج المقررات التالية مع هذه الدورة: {$a}';
$string['create'] = 'إنشاء قذيفة دورة مدمجة';
$string['defaultcategory'] = 'فئة دورة الأطفال الافتراضية';
$string['defaultcategory_desc'] = 'اختياريًا نقل دورات الأطفال إلى هذه الفئة بشكل افتراضي';
$string['defaultcategorytop'] = 'عدم نقل الدورات بشكل افتراضي';
$string['extractname'] = 'اسم المستخرج';
$string['extractnamedept'] = 'قسم';
$string['extractnamedept_desc'] = 'رمز القسم. يستخدم لملء [DEPT].';
$string['extractnameinfo'] = 'استخدم هذه الإعدادات لتعريف التعبيرات العادية لاستخراج معلومات اسم الدورة من الدورة التدريبية';
$string['extractnamenum'] = 'عدد';
$string['extractnamenum_desc'] = 'رقم الدورة. يستخدم لملء [NUM].';
$string['extractnamesection'] = 'رقم القسم';
$string['extractnamesection_desc'] = 'رقم القسم. يستخدم لتعبئة [القسم].';
$string['extractnameterm'] = 'اصطلاح';
$string['extractnameterm_desc'] = 'اسم المصطلح. يستخدم لملء [TERM].';
$string['extractnametitle'] = 'عنوان الدورة';
$string['extractnametitle_desc'] = 'العنوان الكامل للدورة ، يستخدم لملء [العنوان].';
$string['extracttermcode'] = 'رمز المصطلح';
$string['extracttermcode_desc'] = 'رمز المصطلح. يستخدم لملء [TERMCODE]. مشتق من idnumber بالطبع.';
$string['generalsettings'] = 'الإعدادات العامة';
$string['hidecourses'] = 'إخفاء المقررات الأصلية من الطلاب';
$string['idnumberexists'] = 'تعذر إنشاء shell مسار مدمج: توجد بالفعل دورة مع رقم IDnumber {$a}.';
$string['maxcategorydepth'] = 'أقصى عمق للفئة';
$string['maxcategorydepth_desc'] = 'تقييد الدورات التي يمكن دمجها معا حسب عمق الفئة.';
$string['mergedcourseidnumberformat'] = 'تنسيق الرقم المعرفي للدورة';
$string['mergedcourseidnumberformat_desc'] = 'الشكل الذي سيتم اقتراحه لرقم دورة مدمج.';
$string['mergedcoursenameformat'] = 'تنسيق اسم الدورة الدراسية المُدمج';
$string['mergedcoursenameformat_desc'] = 'التنسيق الذي سيتم اقتراحه لاسم مقرر مدمج.';
$string['mergedcourseshortnameformat'] = 'تنسيق اسم قصير للدورة';
$string['mergedcourseshortnameformat_desc'] = 'شكل لاقتراح اسم قصير للدورة المدمجة.';
$string['metalinknotenabled'] = 'تتطلب هذه الأداة تمكين طريقة التسجيل الوصفية للدورة.';
$string['newchildcategory'] = 'نقل دورات الأطفال إلى هذه الفئة';
$string['pluginname'] = 'مساعد دمج الدورة التدريبية';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لمساعد دمج الدورات بتخزين أي بيانات شخصية.';
$string['respectpermissions'] = 'احترام الأذونات القياسية';
$string['respectpermissions_desc'] = 'افتراضيا هذا البرنامج المساعد يستخدم قدراته الخاصة ويتجاهل ما إذا كان يسمح للمعلمين لإنشاء دورات. تحقق من هذا الإعداد لإجبار المكون الإضافي على احترام تلك الأذونات.';
$string['shortnameexists'] = 'تعذر إنشاء دورة دراسية مدمجة: دورة دراسية بالاسم القصير {$a} موجودة بالفعل.';
$string['usenametemplates'] = 'استخدام قوالب الأسماء';
$string['usenametemplates_desc'] = 'استخدم إعدادات استخراج الاسم المحددة أدناه.';

// Text not changed
$string['generalsettingsinfo'] = '';  // Not Translated
