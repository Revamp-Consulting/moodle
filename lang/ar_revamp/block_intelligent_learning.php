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

$string['addcutoff'] = 'إضافة قطع';
$string['addedactivity'] = 'أضيفت {$a->modname} بواسطة {$a->fullname}';
$string['attendancedaily'] = 'الحضور اليومي';
$string['attendancepid'] = 'معرف عملية الحضور';
$string['attendancepiddesc'] = 'معرف عملية الحضور';
$string['attendancetab'] = 'الحضور';
$string['backtodatatel'] = 'العودة إلى البوابة';
$string['categorycutoff'] = 'الفئة قطع الصف';
$string['categorycutoffdesc'] = 'يمكنك تحديد تاريخ قطع واحد أو أكثر ، وبعد ذلك لن تكون درجات منتصف المدة والدرجات النهائية مرئية إما في كتلة تكامل ILP أو نموذج الدرجات. يرتبط تاريخ القطع بفئة المقررات الدراسية ، وينطبق على جميع الدورات في تلك الفئة وفئاتها الفرعية ، ما لم تحدد تاريخ قطع منفصل لفئة فرعية.';
$string['categorycutoff_help'] = '<p>يمكنك تحديد تاريخ قطع واحد أو أكثر ، وبعد ذلك لن تكون درجات منتصف المدة والدرجات النهائية مرئية إما في كتلة تكامل ILP أو نموذج الدرجات. يرتبط تاريخ القطع بفئة المقررات الدراسية ، وينطبق على جميع الدورات في تلك الفئة وفئاتها الفرعية ، ما لم تحدد تاريخ قطع منفصل لفئة فرعية. </p> <p>مثال: تم تعريف فئة لكل فصل ، مع فئات فرعية لكل إدارة. توجد مواقع الدورات تحت فئات SP2010/اللغة الإنجليزية ، SP2010/الرياضيات ، SP2010/التاريخ. وسيطبق تاريخ قطع محدد لفئة SP2010 على جميع الدورات في تلك الفئات. ومع ذلك ، يمكن تحديد تاريخ منفصل للقطع لفئة SP2010/الرياضيات ، وسيطبق على جميع الدورات في تلك الفئة. </p> <p>لإضافة قطع جديد: اختر فئة الدورة التدريبية ، وأدخل تاريخ ، وانقر إضافة قطع. </p> <p>لحذف قطع موجود: حدد خانة الاختيار حذف بجوار هذا القطع وانقر حفظ التغييرات في أسفل النموذج. </p>';
$string['checkatleastone'] = 'يرجى التحقق من خانة الاختيار بجوار اسم user\'s لتحديث درجاتهم';
$string['configure'] = 'تكوين';
$string['confirmunsaveddata'] = 'أنت على وشك تغيير المجموعة وستفقد البيانات غير المحفوظة. هل أنت متأكد من أنك تريد المتابعة بدون حفظ ؟';
$string['couldnotsave'] = 'تعذر حفظ سجل';
$string['currentgrade'] = 'الصف الحالي';
$string['dailyattendancelink'] = 'رابط الحضور اليومي';
$string['dailyattendancelinkdesc'] = 'عرض رابط الحضور اليومي ؟';
$string['datatelwebserviceendpoints'] = 'نقاط نهاية خدمة ويب Ellucian';
$string['dateformat'] = 'تنسيق التاريخ';
$string['dateformatdesc'] = 'يحدد هذا تنسيق تاريخ مربعات إدخال التاريخ. السنة السنوية تمثل السنة المكونة من أربعة أرقام ، MM تمثل الشهر المكون من رقمين و DD يمثل اليوم المكون من رقمين.';
$string['deletedactivity'] = 'حذفت {$a->modname} بحلول {$a->fullname}';
$string['expiredate'] = 'تاريخ انتهاء الصلاحية';
$string['extraletters'] = 'حروف تصنيف إضافية';
$string['extralettersdesc'] = 'أدخل درجات حروف إضافية ، مفصولة بفواصل ، يمكن تقديمها للدرجات النصفية أو النهائية.';
$string['failedtoconvert'] = 'فشل تحويل التاريخ الذي تم إدخاله إلى الطابع الزمني لـ UNIX لـ {$a->date}. تنسيق صالح: {$a->format}';
$string['finalgrade'] = 'الصف النهائي';
$string['finalgrades'] = 'الدرجات النهائية';
$string['finalgrades_help'] = '<p>يسمح نموذج الدرجات النهائية للمستخدم بتحرير الدرجات النهائية students\' والتاريخ الأخير للحضور أو العلم الذي لم يحضر. يتم عرض كل student\'s الصف الحالي (عشري وحرف) بعد اسمها. </p>';
$string['finalgradestab'] = 'الدرجات النهائية';
$string['gotogrades'] = 'تقرير الصف';
$string['gradebookapp'] = 'تطبيق تصنيف الدرجات';
$string['gradebookappdesc'] = 'تطبيق التعامل مع التقارير الصف';
$string['gradebookapperror'] = 'لم يتم تعيين تطبيق Gradebook إلى Moodle.';
$string['gradelock'] = 'تأمين الدرجات';
$string['gradelockdesc'] = 'السماح لأعضاء هيئة التدريس بتعديل الدرجات النهائية بعد التقديم ؟';
$string['gradematrixtab'] = 'الدرجات النصفية/النهائية';
$string['gradessubmitted'] = 'الرتب المقدمة';
$string['helptextfinalgrades'] = '';
$string['helptextlastattendance'] = '';
$string['helptextmidtermgrades'] = '';
$string['helptextretentionalert'] = '';
$string['ilpgradebook'] = 'ST Gradebook';
$string['ilpst'] = 'شارع ايلب';
$string['ilpurl'] = 'رابط ILP';
$string['ilpurldesc'] = 'URL لموقع مدخل ILP';
$string['intelligent_learning:addinstance'] = 'إضافة كتلة تكامل ILP جديدة';
$string['intelligent_learning:edit'] = 'تعديل';
$string['invalidday'] = 'التاريخ الذي تم إدخاله له يوم غير صالح: {$a->date}. تنسيق صالح: {$a->format}';
$string['invalidmonth'] = 'التاريخ الذي تم إدخاله له شهر غير صالح: {$a->date}. تنسيق صالح: {$a->format}';
$string['invalidyear'] = 'التاريخ الذي تم إدخاله له سنة غير صالحة: {$a->date}. تنسيق صالح: {$a->format}';
$string['lastattendance'] = 'آخر موعد للحضور';
$string['lastattendance_help'] = '<p>يسمح نموذج آخر تاريخ للحضور للمستخدم بتحرير آخر تاريخ للحضور students\'. </p>';
$string['lastattendancetab'] = 'آخر موعد للحضور';
$string['lastattendancetableheader'] = 'آخر موعد للحضور';
$string['ldasubmitted'] = 'LDA المقدمة';
$string['lettergradetoolong'] = 'يجب أن يكون طول حرف الصف \\” {$a} \\” أقل من ثلاثة أحرف.';
$string['midterm'] = 'نصف المدة: {$a}';
$string['midtermgradecolumns'] = 'الدرجات المتوسطة';
$string['midtermgradecolumnsdesc'] = 'عدد درجات منتصف المدة المراد عرضها';
$string['midtermgrades'] = 'الدرجات المتوسطة';
$string['midtermgrades_help'] = '<p>يتيح نموذج الدرجات المتوسطة للمستخدم تعديل الدرجات النصفية students\' وآخر تاريخ للحضور. يتم عرض كل student\'s الصف الحالي (عشري وحرف) بعد اسمها. </p>';
$string['midtermgradestab'] = 'الدرجات المتوسطة';
$string['missingmonthdayoryear'] = 'التاريخ الذي تم إدخاله مفقود إما اليوم أو الشهر أو السنة: {$a->date}. تنسيق صالح: {$a->format}';
$string['moodle'] = 'مودل';
$string['needsadminsetup'] = 'يجب تكوين كتلة تكامل ILP بواسطة مسؤول';
$string['neverattended'] = 'لم يحضر أبداً';
$string['neverattenderror'] = 'لا يمكن تحديد التاريخ الأخير للحضور ولا حضور العلم في نفس الوقت';
$string['nocheckboxwarning'] = 'لم يتم تحديد أي مربعات اختيار. الرجاء تحديد خانة الاختيار في الصفوف التي يجب حفظها.';
$string['nogradebookusers'] = 'لا يوجد مستخدمين في هذه الدورة مع أدوار gradebook';
$string['nogradebookusersandgroups'] = 'لا يوجد مستخدمين في هذه الدورة مع أدوار gradebook وهذا التعيين الجماعي';
$string['notavailable'] = 'انتهت فترة الدرجات.';
$string['notvalidgrade'] = '{$a} ليست درجة صالحة';
$string['outsideoflimits'] = 'فشل تحويل التاريخ الذي تم إدخاله لـ {$a->date}. تنسيق صالح: {$a->format}';
$string['pluginname'] = 'تكامل ILP';
$string['populatefinalgrade'] = 'ملء مع الصف الدراسي...';
$string['populatemidterm'] = 'ملء منتصف المدة مع الصف الدراسي...';
$string['retentionalert'] = 'تنبيه الاستبقاء';
$string['retentionalert_help'] = '<p>انقر فوق ارتباط تنبيه الاستبقاء بجوار اسم student\'s لإدخال معلومات الاستبقاء لذلك الطالب في WebAdvisor. سيؤدي النقر على الرابط إلى فتح نافذة متصفح جديدة مع صفحة تنبيه الاستبقاء المناسبة المعروضة في WebAdvisor في بوابة زميل. </p>';
$string['retentionalertlink'] = 'ارتباط تنبيه الاستبقاء';
$string['retentionalertlinkdesc'] = 'هل تريد عرض ارتباطات تنبيه الاستبقاء ؟';
$string['retentionalertlinkerror'] = 'لم يتم تمكين تنبيه الاستبقاء';
$string['retentionalertpid'] = 'معرف عملية تنبيه الاستبقاء';
$string['retentionalertpiddesc'] = 'معرف عملية تنبيه الاستبقاء';
$string['retentionalerttab'] = 'تنبيه الاستبقاء';
$string['showlastattendance'] = 'عرض آخر حضور';
$string['showlastattendancedesc'] = 'عرض آخر تاريخ للحضور روابط';
$string['stgradebookpid'] = 'معرّف عملية رقم التعريف ST';
$string['stgradebookpiddesc'] = 'معرّف عملية رقم التعريف ST';
$string['submitgrades'] = 'إرسال الدرجات';
$string['submitlda'] = 'إرسال LDA';
$string['updatedactivity'] = 'تحديث {$a->modname} بواسطة {$a->fullname}';
$string['webserviceendpoints'] = 'نقاط نهاية خدمة ويب';
$string['webservices_ipaddresses'] = 'عناوين IP';
$string['webservices_ipaddressesdesc'] = 'يمكن أن تكون عناوين IP قائمة مفصولة بفواصل من تعريفات الشبكة الفرعية. يمكن أن تكون تعريفات الشبكة الفرعية بأحد الأشكال الثلاثة التالية:<ol><li>xxx.xxx.xxx.xxx.</li>xxx.<li>xxx</li><li>.xxx.xxx.xxx.xxx-xxx (نطاق)</li></ol>';
$string['webservices_token'] = 'الرمز المميز';
$string['webservices_tokendesc'] = 'الرمز المميز الذي يجب تمريره مع طلبات خدمة الويب';
