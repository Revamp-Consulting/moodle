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

$string['archivedirmaxday'] = 'أرشيف أيام الاحتفاظ Dir';
$string['archivedirmaxday_help'] = 'الحد الأقصى لأيام الاحتفاظ بالأرشيف';
$string['archivedirmaxsize'] = 'الحد الأقصى لحجم الاحتفاظ بالأرشفة';
$string['archivedirmaxsize_help'] = 'الحد الأقصى لحجم الاحتفاظ بالأرشيف دير ، بالميجابايت';
$string['configdirmissing'] = 'تعذر العثور على dir المطلوبة: {$a}';
$string['configdirnotwritable'] = 'Dir غير قابل للكتابة. يرجى التحقق من أذونات dir: {$a}';
$string['configerror'] = '{$a} خطأ التكوين ، can\'t بدء التنفيذ';
$string['csvdelimiter'] = 'محدد CSV';
$string['csvdelimiter_help'] = 'تحدد المعلمة المحدد محدد الحقل (حرف واحد فقط).';
$string['csvenclosure'] = 'ضميمة CSV';
$string['csvenclosure_help'] = 'تقوم معلمة الضميمة بتعيين حرف حاوية الحقل (حرف واحد فقط).';
$string['csvescape'] = 'CSV الهروب';
$string['csvescape_help'] = 'تحدد معلمة الهروب حرف الهروب (حرف واحد فقط).';
$string['dbfiletablemaxday'] = 'أيام الاحتفاظ بجدول الملفات';
$string['dbfiletablemaxday_help'] = 'الحد الأقصى لأيام الاحتفاظ بجدول الملفات ، أي الجدول الذي نخزن فيه حالة الملف';
$string['defaultauth'] = 'نوع المصادقة الافتراضية للمستخدم';
$string['defaultauth_help'] = 'تستخدم إذا لم يتم العثور على حقل المصادقة في ملف الاستيراد';
$string['defpassowrd'] = 'كلمة مرور المستخدم الافتراضية';
$string['defpassowrd_help'] = 'المستخدم الافتراضي باسوورد (عادي) ، إذا لم يتم العثور عليه في ملف الاستيراد';
$string['discardlevel'] = 'مستوى تجاهل الملف';
$string['discardlevel_help'] = 'قم بتعيين نهج الملف الذي تم تجاهله. USER_ERROR: مستخدم واحد على الأقل غير صحيح ، FILE_ERROR: الملف غير صحيح ، أبدا: لا تجاهل الملف';
$string['exportdir'] = 'دليل التصدير (غير متوفر بعد)';
$string['exportdir_help'] = 'تستخدم فقط إذا كان exportdir صحيحًا. المسار الكامل لدليل تصدير العمل. يحتاج الموودل إلى الوصول للقراءة/الكتابة إلى هذا المجلد ، وإلا فإن البرنامج المساعد won\'t العمل';
$string['filemovedlog'] = 'انتقل إلى الحالة {$a}';
$string['filepermissionserror'] = 'خطأ في أذونات الملف';
$string['genericdberror'] = 'خطأ دب في الجدول: {$a}';
$string['importdir'] = 'دليل الاستيراد';
$string['importdir_help'] = 'المسار الكامل لدليل استيراد العمل. يجب أن تكون موجودة على FileSystem ، و Moodle يحتاج إلى قراءة/كتابة الوصول إلى هذا المجلد ، وإلا فإن البرنامج المساعد won\'t العمل';
$string['isexport'] = 'تصدير بيانات المستخدم (غير متوفرة بعد)';
$string['isexport_help'] = 'إذا تم تحديده ، سيتم تصدير بيانات المستخدم بشكل متزايد إلى ملف CSV في الدليل الذي تم تعيينه بواسطة exportdir.';
$string['loglevel'] = 'مستوى السجل';
$string['loglevel_help'] = 'قم بتعيين مستوى السجل. LOG_FATALERROR: خطأ فادح فقط ، LOG_FILEERROR: أخطاء فادحة/ملفات/مستخدم ، LOG_INFO: معلومات حول الملف معالجتها والأخطاء الفادة/الملفات/المستخدم';
$string['maineventname'] = 'مزامنة المستخدم CSV';
$string['malformedfilefoundunknownfield'] = 'تم العثور على حقل غير معروف: {$a}';
$string['malformedfilegenericerror'] = 'رقم الخط {$a}';
$string['malformedfilemalformedline'] = 'رقم السطر {$a} ، numeber من العناصر تختلف عن عدد رأس العناصر';
$string['malformedfilemissingrequiredfield'] = 'حقل مطلوب مفقود: {$a}';
$string['modulename_help'] = 'مزامنة المستخدمين مع النظام الخارجي عن طريق ملفات CSV';
$string['modulenameplural'] = 'مزامنة المستخدم CSV';
$string['pluginadministration'] = 'إدارة CSV مزامنة المستخدم';
$string['pluginname'] = 'مزامنة المستخدم CSV';
$string['requiredconfigsetting'] = 'إعداد التكوين المطلوب لم يتم تعيينه بشكل صحيح: {$a}';
$string['requiredfields'] = 'قائمة الحقول المطلوبة';
$string['requiredfields_help'] = 'CSV قائمة الحقول المطلوبة. إذا لم يتم العثور على واحد من theese في رأس ملف الاستيراد ، سيتم تجاهل ملف الاستيراد بأكمله. الافتراضي فارغ ، وهذا يعني أنه لا يتم توفير أي حقول مطلوبة ، إلى جانب حقول المستخدم المطلوبة Moodle: اسم المستخدم ، الاسم الأول ، اسم العائلة ، البريد الإلكتروني ، وبالطبع مفتاح الاستيراد';
$string['synccsvconf_error-event'] = 'خطأ في التكوين';
$string['synccsv_dofile-event'] = 'تمت معالجة ملف CSV مزامنة';
$string['synccsveeventconferrdescription'] = 'خطأ في كونف.';
$string['synccsveeventdescription'] = 'الملف مع معرف';
$string['synccsv_error-event'] = 'خطأ في ملف CSV مزامنة';
$string['userkey'] = 'مفتاح المستخدم';
$string['userkey_help'] = 'الحقل المستخدم لتعريف المستخدم بشكل فريد. افتراضيا it\'s الرقم ، ولكن يمكن أيضا أن يكون البريد الإلكتروني.';
