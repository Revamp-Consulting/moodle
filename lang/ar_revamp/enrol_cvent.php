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

$string['account_number'] = 'معرف حساب Cvent';
$string['account_number_desc'] = 'معرف حساب Cvent الخاص بك. (يجب أن تتلقى هذه القيمة من Cvent.)';
$string['apicallsremaining'] = 'مكالمات API المتبقية اليوم حتى منتصف الليل ، التوقيت الشرقي: {\\ $a} \\ n';
$string['attemptinginit'] = 'محاولة المصادقة على Cvent... \\ n';
$string['autocreate_category'] = 'فئة دورة الإنشاء التلقائي';
$string['autocreate_category_desc'] = 'فئة الدورات التي تم إنشاؤها تلقائيًا.';
$string['autocreate_courses'] = 'دورات الإنشاء التلقائي';
$string['autocreate_courses_desc'] = 'يمكن إنشاء الدورات تلقائيا (مع أرقام الهوية الصحيحة) إذا كان هناك تسجيل في دورة التي doesn\'t حتى الآن موجودة في موودل.';
$string['clicktoseelogafter'] = 'انقر هنا لرؤية سجل مكالمات API بعد الانتهاء من تحميل هذه الصفحة.';
$string['couldnotinit'] = 'تعذر تهيئة Cvent ؛ عدد مكالمات API المتبقية اليوم غير معروف.';
$string['count'] = 'عدد: {\\ $a}<br />\\ n';
$string['cron_frequency'] = 'تأخير كرون';
$string['cron_frequency_desc'] = 'الحد الأدنى لعدد الدقائق للانتظار قبل المزامنة مع Cvent. يجب تكوين كرون مودل لهذا العمل. أدخل \' 0\' أو اترك فارغًا لتعطيل المزامنة عبر Moodle cron.';
$string['defaultrole_desc'] = 'هذا البرنامج المساعد يعالج حاليا فقط المسجلين Cvent والضيوف. المعلمين لا تزال بحاجة إلى التسجيل بشكل منفصل في Moodle.';
$string['enrol_cvent_autocreate_header'] = 'إنشاء دورات جديدة لصناعة السيارات';
$string['enrol_cvent_cron_header'] = 'المزامنة عبر موودل كرون';
$string['enrol_cvent_cron_now'] = 'تسجيل Cvent: مزامنة الآن. \\ n';
$string['enrol_cvent_mustbeadmin'] = 'يجب أن يكون المشرف أو يجب تشغيله من CLI!<br />\\ n';
$string['enrol_cvent_nocron'] = 'تسجيل Cvent: لم يتم تكوينه للمزامنة أثناء Moodle cron. \\ n';
$string['enrol_cvent_nocron_now'] = 'تسجيل Cvent: من المبكر جدا للمزامنة القادمة خلال Moodle كرون. سيتم مزامنة مرة أخرى في {\\ $a} دقيقة (ق). \\ n';
$string['enrol_daysafter'] = 'الوصول إلى الدورة الدراسية الموسعة';
$string['enrol_daysafter_desc'] = 'إبقاء الطلاب في دوراتهم هذا بعد أيام عديدة من المقرر أن ينتهي الحدث Cvent. (أدخل -1 لتعطيل — الطلاب سوف يكون الوصول إلى الدورة إلى أجل غير مسمى.)';
$string['enrol_daysbefore'] = 'الوصول المبكر إلى الدورة';
$string['enrol_daysbefore_desc'] = 'قم بتسجيل الطلاب في دوراتهم قبل أيام عديدة من موعد بدء فعاليات Cvent.';
$string['headingcallsmade'] = 'مكالمات API التي أجريت (بواسطة هذا البرنامج المساعد)';
$string['headingcallsremaining'] = 'مكالمات API المتبقية (في الاختيار الأخير)';
$string['initerrorunknown'] = 'خطأ غير معروف في المصادقة إلى Cvent. ربما تريد تشغيل تصحيح أخطاء Moodle والمحاولة مرة أخرى. \\ n';
$string['initsuccess'] = 'تمت المصادقة بنجاح إلى Cvent! \\ n';
$string['INVALID_LOGIN'] = 'عاد سيفنت \'INVALID _LOGIN\'. يرجى التحقق من رقم حساب Cvent واسم المستخدم وكلمة المرور التي تم تكوينها. \\ n';
$string['manualsync'] = 'مزامنة الآن';
$string['password'] = 'كلمة مرور Cvent';
$string['password_desc'] = 'كلمة مرور حساب Cvent الخاص بك.';
$string['pluginname'] = 'كفينت';
$string['pluginname_desc'] = 'يمكنك استخدام Cvent (cvent.com) لإدارة التسجيل الخاص بك. يجب أن تكون عميلا من Cvent ويكون الوصول API من أجل استخدام هذا البرنامج المساعد.';
$string['search_location'] = 'بادئة موقع البحث';
$string['search_location_desc'] = 'بداية اسم الموقع (المواقع) التي ترغب في تضمينها. <br />\\ nعلى سبيل المثال: إذا كان لديك ثلاثة مواقع في Cvent (المدينة ، البلدية ، المحكمة) وتريد هذا المزاج للحصول على تسجيل للمهام في المدينة والبلدية ، أدخل \'TownRPHTQ @testthistranslatequote .com هنا.';
$string['server_settings'] = 'إعدادات التنفيس';
$string['set_up_enrolments'] = 'إعداد التسجيل ل {\\ $a}...<br />\\ n';
$string['username'] = 'اسم مستخدم Cvent';
$string['username_desc'] = 'اسم مستخدم حساب Cvent الخاص بك. (يجب أن تتلقى هذه القيمة من Cvent.)';
$string['verbose'] = 'فيربوس';
$string['verbose_desc'] = 'تمكين الإسهاب يزيد من كمية الإخراج ينظر من البرامج النصية كلي/كرون.';
$string['viewlog'] = 'عرض السجل';
$string['view_stats'] = '<a href="{$a}">عرض إحصائيات واجهة برمجة التطبيقات</a>';
$string['youmustsetdatetimezone'] = 'خطأ: لم يتم تعيين date.timezone في php.ini الخاص بك. يجب تعيين هذه المعلمة قبل أن يعمل البرنامج المساعد لتسجيل Cvent.';
