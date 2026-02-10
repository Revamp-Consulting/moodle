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

$string['additionaldelimiters'] = 'محددات معادلة إضافية';
$string['additionaldelimiters_help'] = 'يوزع عامل تصفية MathJax النص للمعادلات الموجودة داخل أحرف المحدد. يمكن إضافة قائمة أحرف المحدد المعترف بها إلى هنا (على سبيل المثال AsciiMath يستخدم `). يمكن أن تحتوي المحددات على أحرف متعددة ويمكن فصل المحددات المتعددة بفواصل.';
$string['filtername'] = 'ماثجاكسس';
$string['httpsurl'] = 'عنوان URL لماثاجاكسس';
$string['httpsurl_help'] = 'عنوان URL الكامل لمكتبة MathJax.';
$string['localinstall'] = 'تثبيت MathJax المحلي';
$string['localinstall_help'] = 'يستخدم تكوين MathJax الافتراضي إصدار CDN من MathJax ، ولكن يمكن تثبيت MathJax محليًا إذا لزم الأمر. يمكن أن يكون ذلك مفيدًا للحفظ على النطاق الترددي أو بسبب قيود الوكيل المحلية. لاستخدام تثبيت محلي من MathJax ، قم أولاً بتنزيل مكتبة MathJax الكاملة من http://www.mathjax.org/. ثم تثبيته على خادم ويب. وأخيرًا ، قم بتحديث إعدادات تصفية MathJax httpurl و/أو httpsurl للإشارة إلى عنوان URL MathJax.js المحلي.';
$string['mathjaxsettings'] = 'تكوين ماثاجاكسس';
$string['mathjaxsettings_desc'] = 'يجب أن يكون تكوين MathJax الافتراضي مناسبًا لمعظم المستخدمين ، ولكن MathJax قابل للتكوين بشكل كبير ويمكن إضافة أي من خيارات تكوين MathJax القياسية هنا.';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد MathJax بتخزين أي بيانات شخصية.';
$string['texfiltercompatibility'] = 'توافق مرشح TeX';
$string['texfiltercompatibility_help'] = 'يمكن استخدام عامل تصفية MathJax كبديل لفلتر تدوين TeX. لدعم جميع المحددات التي يدعمها عامل تصفية تدوين TeX ، سيتم تكوين MathJax لعرض جميع المعادلات “المضمنة” مع النص.';
