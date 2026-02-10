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

$string['accessdenied'] = 'تم رفض الوصول';
$string['alwaysopen'] = 'مفتوح دائماً';
$string['blankentry'] = 'إدخال فارغ';
$string['daysavailable'] = 'الأيام المتاحة';
$string['dmelearn'] = 'DM التعلم الإلكتروني';
$string['dmelearn:addentries'] = 'إضافة إدخالات التعلم الإلكتروني للوسائط الرقمية';
$string['dmelearn:addinstance'] = 'إضافة مثيلات التعلم الإلكتروني للوسائط الرقمية';
$string['dmelearncoursepath'] = 'دورة التعلم الإلكتروني لوسائل الإعلام الرقمية';
$string['dmelearncoursepath_help'] = 'يرجى اختيار دورة من القائمة المنسدلة. <br><br><em>هذه القائمة سوف تعرض جميع الدورات التي هذا الموودل المساعد لديه حق الوصول إلى. إذا كانت الدورة التي تحتاجها غير مدرجة ، يرجى الاتصال بوسائط الإعلام الرقمية. </em>';
$string['dmelearnmail'] = 'قام {$a->teacher} بنشر بعض الملاحظات على إدخال التعلم الإلكتروني الخاص بك في الوسائط الرقمية لـ \'RPHT ، @testthistranslatequote .com يمكنك أن ترى أنها ملحقة بمدخل التعلم الإلكتروني الخاص بك:';
$string['dmelearnmailhtml'] = 'قام {$a->teacher} بنشر بعض الملاحظات على إدخال التعلم الإلكتروني لوسائل الإعلام الرقمية الخاص بك<i>من</i>أجل \' ،<br /><br />يمكنك أن ترى أنها ملحقة <a href="{$a->url}">بإدخال التعلم الإلكتروني الوسائط الرقمية</a>.';
$string['dmelearn:manageentries'] = 'إدارة إدخالات التعلم الإلكتروني للوسائط الرقمية';
$string['dmelearnname'] = 'DM التعلم الإلكتروني موودل اسم النشاط';
$string['dmelearnname_help'] = 'يرجى إدخال اسم لدورة التعلم الإلكتروني الوسائط الرقمية ، وهذا سيكون عنوان نشاط الموودل.';
$string['dmelearnpreventearlierthanyear'] = 'إعادة تعيين القوة إذا تم الانتهاء من الدورة قبل هذا العام!';
$string['dmelearnpreventearlierthanyear_help'] = 'على سبيل المثال ، إذا اخترت 2016 ، فلن تتم مزامنة أي دورة تم إكمالها في عام 2015 أو قبل ذلك مع هذا النشاط. سيطلب من المستخدم إجراء إعادة تعيين قبل بدء الدورة ضمن هذا النشاط. <br>ملاحظة: إذا تم تعيين “فرض إعادة تعيين بعد X أشهر منذ” يتم تجاهل.';
$string['dmelearnquestion'] = 'سؤال التعلم الإلكتروني لوسائل الإعلام الرقمية';
$string['dmelearnsetting'] = 'إعدادات التعلم الإلكتروني للوسائط الرقمية';
$string['dmelearnsetting_appname'] = 'اسم تطبيق ELMO';
$string['dmelearnsetting_appname_help'] = 'اسم التطبيق الذي تم إنشاؤه خصيصا لهذا الموودل';
$string['dmelearnsetting_desc'] = 'يرجى ملء النموذج التالي ببيانات الاعتماد المقدمة لك من قبل مسؤولي مزود التعلم الإلكتروني للوسائط الرقمية (ELMO API) الذي ترغب في التواصل معه.';
$string['dmelearnsetting_public_key'] = 'مفتاح علني ELMO';
$string['dmelearnsetting_public_key_help'] = 'المفتاح العلني الذي تم توفيره لك';
$string['dmelearnsetting_secret_key'] = 'مفتاح ELMO السري';
$string['dmelearnsetting_secret_key_help'] = 'المفتاح السري الذي تم توفيره لك';
$string['dmelearnsetting_URL'] = 'إلمو API رابط';
$string['dmelearnsetting_URL_help'] = 'عنوان URL لنقطة النهاية ELMO مع نهاية “/” على سبيل المثال http://example.com.au/';
$string['dmelearntimeframemonths'] = 'إعادة تعيين القوة بعد X أشهر منذ <br>(0 = لا حدود انتهاء الدورة)';
$string['dmelearntimeframemonths_help'] = 'توجد هذه الخيارات لمنع المستخدمين الذين أكملوا دورة التعلم الإلكتروني DM منذ أكثر من فترة معينة من الأشهر (ربما عبر موقع ويب آخر أو Moodle) من مزامنة نسبة إكمالهم مع هذه الأنشطة Moodle Grade. <br><br>إذا كان تاريخ إكمال المستخدمين أكبر من فترة الأشهر المحددة هنا ، فسيتعين عليهم إعادة تعيين مساراتهم وإكمال تقييم الدورة من البداية. <br><br>إذا لم تكن بحاجة إلى هذه الميزة ، قم بتعيين هذا الحقل إلى 0.';
$string['editingended'] = 'انتهت فترة التحرير';
$string['editingends'] = 'تنتهي فترة التحرير';
$string['elmo'] = 'إلمو';
$string['entries'] = 'إدخالات';
$string['feedbackupdated'] = 'تحديث التعليقات لإدخالات {$a}';
$string['mailsubject'] = 'تعليقات التعلم الإلكتروني لوسائل الإعلام الرقمية';
$string['mfinstructions'] = '<style>.mf-instruct {color: #2ca02c ؛ وزن الخط: غامق ؛}</style><div><span class="mf-instruct">تعليمات:</span> سيسمح لك النموذج بإضافة دورة DM للتعلم الإلكتروني إلى نشاط ضمن دورة Moodle الخاصة بك. <ol><li>اختر دورة التعلم الإلكتروني DM من القائمة المنسدلة أدناه. </li><li>اختياري: أدخل عدد الأشهر التي سوف تسمح بالوصول إلى دورة بعد الانتهاء من 100 ٪ على التعلم الإلكتروني DM. إذا انتهت صلاحيتها ، سيحتاج المستخدمون إلى إعادة تعيين الدورة الدراسية و Moodle Grade قبل الوصول إليها. (الافتراضي: 0 = لا حدود لانتهاء الدورة). </li> <li>قم بتوفير اسم لنشاط الموودل. </li><li>احفظ اختيارك. </li></ol></div>';
$string['mfnocourse'] = 'يجب عليك الاختيار من بين إحدى الدورات في القائمة المنسدلة.';
$string['mfnocourses'] = '<style>.mf-info {color: #e32f0b; وزن الخط: غامق;}</style><div><span class="mf-info">معلومات:</span> لم يقم خادم التعلم الإلكتروني DM بإرجاع أي دورات متاحة. يرجى الاتصال بوسائط الإعلام الرقمية للحصول على المساعدة. </div><br>';
$string['mfselectcourse'] = 'يرجى اختيار دورة...';
$string['mftfwrong'] = 'يجب عليك إدخال إما 0 أو عدد من الأشهر التي يمكن الوصول إليها قبل الحاجة إلى إعادة التعيين.';
$string['modulename'] = 'DM التعلم الإلكتروني';
$string['modulename_help'] = 'تتيح هذه الوحدة النمطية لأنشطة التعلم الإلكتروني في الوسائط الرقمية تحميل دورات التعلم الإلكتروني من موقع التعلم الإلكتروني في الوسائط الرقمية إلى نظام الموودل. <br><br>لتحميل دورة من هذا الموقع سوف تحتاج وحدة النشاط لتكون متصلا من خلال واجهة برمجة تطبيقات المواقع باستخدام مفتاح المقدمة من قبل المسؤولين it\'s';
$string['modulenameplural'] = 'وحدات التعلم الإلكتروني في إدارة الشؤون الإدارية';
$string['newdmelearnentries'] = 'إدخالات جديدة للتعليم الإلكتروني في الوسائط الرقمية';
$string['noentriesmanagers'] = 'لا يوجد معلمون';
$string['noentry'] = 'لا يوجد إدخال';
$string['noratinggiven'] = 'لا يوجد تقييم معين';
$string['notopenuntil'] = 'هذا التعليم الإلكتروني وسائل الإعلام الرقمية won\'t تكون مفتوحة حتى';
$string['notstarted'] = 'لم تبدأ هذا التعليم الإلكتروني الوسائط الرقمية بعد';
$string['overallrating'] = 'التقييم العام';
$string['pluginadministration'] = 'إدارة التعلم الإلكتروني';
$string['pluginname'] = 'التعليم الإلكتروني لوسائل الإعلام الرقمية';
$string['rate'] = 'معدل';
$string['removeentries'] = 'إزالة كافة الإدخالات';
$string['saveallfeedback'] = 'حفظ كل ملاحظاتي';
$string['showoverview'] = 'عرض نظرة عامة على التعلم الإلكتروني لوسائل الإعلام الرقمية على بلدي موودل';
$string['showrecentactivity'] = 'إظهار النشاط الأخير';
$string['startoredit'] = 'بدء أو تعديل إدخال التعلم الإلكتروني الخاص بي في الوسائط الرقمية';
$string['viewallentries'] = 'شاهد إدخالات التعلم الإلكتروني عبر الوسائط الرقمية {$a}';
$string['viewentries'] = 'عرض الإدخالات';
