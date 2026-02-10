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

$string['action'] = 'عمل';
$string['areyousuretodeleteallrecords'] = 'هل أنت متأكد من حذف كافة سجلات تقارير CSP ؟';
$string['areyousuretodeleteonerecord'] = 'هل أنت متأكد من حذف سجل تقرير CSP هذا ؟';
$string['blockeduri'] = 'URI محظور';
$string['configurecspheader'] = 'تكوين رأس CSP';
$string['cspdirectives'] = 'توجيهات CSP';
$string['cspdirectivesinfo'] = '<p>مثال على توجيهات CSP (يرجى الرجوع إلى الرابط أعلاه للحصول على بناء الجملة الدقيق):<br /><span style="color:#00acdf">script-src https: ؛ style-src cdn.example.com ؛ default-src \'selfRPHTQ @testthistranslatequote .com ؛</span></p>';
$string['cspheaderdefault'] = 'افتراضي-src https: ؛ \\ nscript-src \'selfRPHTQ @testthistranslatequote .com * .catalyst-analytics.nz \'unsafe ، \'unsafe: \\ nfont-src https: البيانات: ؛ \\ nstyle-src https: \'unsafe -inline\' ؛ \\ nimg-src https: البيانات: ؛';
$string['cspheaderenable'] = 'تمكين رأس CSP';
$string['cspheaderenabledescription'] = 'ضع علامة على مربع الاختيار هذا لتمكين رؤوس CSP';
$string['cspheaderenforce'] = 'سياسة أمان المحتوى';
$string['cspheaderenforcing'] = 'سياسة أمان المحتوى';
$string['cspheaderenforcinghelp'] = 'فرض المتصفحات على اتباع توجيهات CSP ، على سبيل المثال حظر تحميل المحتوى غير الآمن';
$string['cspheaderreporting'] = 'المحتوى - سياسة الأمن - تقرير فقط';
$string['cspheaderreportinghelp'] = 'رصد انتهاكات CSP والإبلاغ عنها';
$string['csphttpresponseheader'] = 'رأس استجابة HTTP لـ CSP';
$string['cspreports'] = 'تقارير انتهاك CSP';
$string['cspsettings'] = 'إعدادات نهج أمان المحتوى';
$string['cspsettingsinfo'] = '<p>يعمل CSP من خلال إضافة رأس استجابة HTTP خاص إلى كل صفحة Moodle. المتصفحات الحديثة ، عندما ترى هذا العنوان ، قادرة على تنفيذ إجراءات معينة مثل حظر المحتوى غير الآمن على هذه الصفحات. يرجى قراءة المزيد عن CSP <a target="_blank" href="https://developer.mozilla.org/en-US/docs/Web/HTTP/CSP">هنا</a>. </p><p>إذا تركت أي من هذه الإعدادات لن يتم استخدام رؤوس CSP الفارغة. </p>';
$string['documenturi'] = 'انتهاك في';
$string['failcounter'] = 'عد';
$string['loadingmixedcontentdescription'] = 'عند الوصول إلى موقع moodle عبر متصفح HTTPS يحظر عرض الموارد أدناه لأنها أصل من HTTP. <br />يجب أن تكون قادرًا على رؤيته في وحدة تحكم جافا سكريبت browser\'s.';
$string['loadinsecurecss'] = 'تحميل المغلق غير آمن من {$a}';
$string['loadinsecureiframe'] = 'تحميل iframe غير آمن من {$a}';
$string['loadinsecureimage'] = 'تحميل صورة غير آمنة من {$a}';
$string['loadinsecurejavascript'] = 'تحميل جافا سكريبت غير آمنة من {$a}';
$string['localcspheadingdirectives'] = 'تكوين توجيهات CSP';
$string['localcspheadinghttpresponseheader'] = 'اختر رأس استجابة HTTP لـ CSP';
$string['mixedcontentexamples'] = 'أمثلة المحتوى المختلط';
$string['pluginname'] = 'سياسة أمان المحتوى';
$string['reset'] = 'إعادة تعيين';
$string['resetallcspstatistics'] = 'إعادة تعيين جميع الإحصائيات';
$string['scspheadernone'] = 'غير مستخدم';
$string['timecreated'] = 'تم التسجيل';
$string['timeupdated'] = 'آخر';
$string['violateddirective'] = 'سياسة';
