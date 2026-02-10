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

$string['apacherewrite'] = 'قوة أباتشي mod_rewrite';
$string['apacherewrite_desc'] = 'خدمة صفحات ثابتة فقط مع عنوان URL نظيفة ، إعادة كتابتها بواسطة Apache mod_rewrite. انظر ملف README للحصول على التفاصيل.';
$string['available'] = 'متاح';
$string['cleanhtml'] = 'رمز HTML نظيفة';
$string['cleanhtml_desc'] = 'قم بتكوين ما إذا كان يجب تنظيف شفرة HTML page\'s الثابتة (وبالتالي علامات خاصة مثل < iframe > إزالتها). انظر README للحصول على التفاصيل.';
$string['cleanhtmlno'] = 'لا ، don\'t رمز HTML نظيفة';
$string['cleanhtmlyes'] = 'نعم ، رمز HTML نظيفة';
$string['documentheadingsource'] = 'مصدر بيانات عنوان المستند';
$string['documentheadingsource_desc'] = 'مصدر البيانات من عنوان المستند page\'s ثابت';
$string['documentnavbarsource'] = 'مصدر بيانات عنوان عنصر breadcrumb';
$string['documentnavbarsource_desc'] = 'مصدر البيانات من عنوان عنصر breadcrumb ثابت page\'s (المستخدمة في مودل “نافبار”)';
$string['documents'] = 'الوثائق';
$string['documents_desc'] = 'ملفات.html مع رمز HTML pages\' ثابت. انظر ملف README للحصول على التفاصيل.';
$string['documenttitlesource'] = 'مصدر بيانات عنوان المستند';
$string['documenttitlesource_desc'] = 'مصدر البيانات من عنوان المستند page\'s ثابت (المستخدمة في شريط عنوان المتصفح)';
$string['documenttitlesourceh1'] = 'أول علامة h1 في رمز HTML (عادة ما تقع بعد فترة وجيزة من فتح علامة الجسم)';
$string['documenttitlesourcehead'] = 'علامة العنوان الأولى في رمز HTML (عادة ما تكون داخل علامة الرأس)';
$string['forcelogin'] = 'فرض تسجيل الدخول';
$string['forcelogin_desc'] = 'خدمة صفحات ثابتة فقط لتسجيل الدخول للمستخدمين أو أيضا لغير تسجيل الدخول الزوار. يمكن تعيين هذا السلوك خصيصًا للصفحات الثابتة أو يمكن تعيينه لاحترام إعداد forcelogin العالمي Moodle\'s. انظر README للحصول على التفاصيل.';
$string['forceloginglobal'] = 'احترام الإعداد العالمي $CFG- > forcelogin';
$string['notavailable'] = 'غير متوفر';
$string['pagenotfound'] = 'الصفحة غير موجودة';
$string['pluginname'] = 'الصفحات الثابتة';
$string['privacy:metadata'] = 'يوفر البرنامج المساعد صفحات ثابتة وظائف موسعة للمشرفين مودل ، ولكن لا يخزن أي بيانات شخصية.';
$string['processcontent'] = 'محتوى العملية';
$string['processfilters'] = 'عوامل تصفية المعالجة';
$string['processfilters_desc'] = 'تكوين إذا كان يجب معالجة مرشحات Moodle (خاصة مرشح متعدد اللغات) عند عرض محتوى page\'s ثابت. انظر README للحصول على التفاصيل.';
$string['processfiltersno'] = 'لا ، فلاتر معالجة don\'t';
$string['processfiltersyes'] = 'نعم ، مرشحات العملية';
$string['settingspagelist'] = 'قائمة الصفحات الثابتة';
$string['settingspagelistentryfilename'] = 'تم العثور على ملف المستند التالي:<br /><strong>{$a}</strong>';
$string['settingspagelistentrypagename'] = 'من اسم الملف file\'s المستند ، اشتق Moodle اسم الصفحة التالي:<br /><strong>{$a}</strong>';
$string['settingspagelistentryrewritefail'] = 'يجب أن تكون الصفحة الثابتة متاحة على عنوان URL النظيف التالي ، ولكن في الواقع متصفح won\'t تكون قادرة على تنزيله وعرضه (ربما هناك شيء خاطئ في تكوين خادم الويب أو mod_rewrite - انظر ملف README للحصول على التفاصيل):<br /><strong>{$a} </strong>';
$string['settingspagelistentryrewritesuccess'] = 'الصفحة الثابتة متاحة ويمكن ربطها على عنوان URL النظيف التالي:<br /><strong>{$a}</strong>';
$string['settingspagelistentrystandardfail'] = 'يجب أن تكون الصفحة الثابتة متاحة على عنوان URL القياسي التالي ، ولكن في الواقع متصفح won\'t تكون قادرة على تنزيلها وعرضها (ربما هناك شيء خاطئ في تكوين خادم الويب الخاص بك - انظر ملف README للحصول على التفاصيل):<br /><strong>{$a}</strong>';
$string['settingspagelistentrystandardsuccess'] = 'الصفحة الثابتة متاحة ويمكن ربطها على عنوان URL القياسي التالي:<br /><strong>{$a}</strong>';
$string['settingspagelistinstruction'] = 'تعرض هذه القائمة جميع الصفحات الثابتة التي تم تحميلها في <a href="{$a}">منطقة وثيقة الصفحات الثابتة</a> وعناوين URL الخاصة بها';
$string['settingspagelistnofiles'] = 'لا توجد ملفات.html في <a href="{$a}">منطقة وثيقة الصفحات الثابتة</a>، وبالتالي لا توجد صفحات ثابتة ليتم تسليمها. انظر ملف README للحصول على التفاصيل.';
$string['upgrade_notice_2016020307'] = '<strong>ملاحظة ترقية:</strong> تم نقل ملفات مستند الصفحة الثابتة إلى منطقة الملف الجديدة داخل Moodle. يمكنك حذف دليل المستندات القديمة {$a} الآن. لمزيد من تعليمات الترقية ، وخاصة إذا كنت قد تم استخدام ميزات متعددة اللغات من هذا البرنامج المساعد ، راجع ملف README.';
