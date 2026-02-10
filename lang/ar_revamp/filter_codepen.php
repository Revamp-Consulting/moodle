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

$string['filtername'] = 'كود القلم';
$string['preview_desc'] = 'احفظ إعداداتك لمشاهدة النتيجة.';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي CodePen بتخزين أي بيانات شخصية.';
$string['settingdefaulttab'] = 'علامات التبويب الافتراضية';
$string['settingdefaulttab_css'] = 'المغلق';
$string['settingdefaulttab_desc'] = 'علامات التبويب الافتراضية للعرض. <br> الحد الأقصى 2 في الوقت المناسب ، واحد فقط إذا قمت بتعيين “تضمين الإصدار” إلى “1". <br> يتم عرض علامة التبويب “النتيجة” إذا لم يتم تحديد أي شيء.';
$string['settingdefaulttab_html'] = 'أتش تي أم أل';
$string['settingdefaulttab_js'] = 'جافا سكريبت';
$string['settingdefaulttab_result'] = 'نتيجة';
$string['settingembedactivelinkcolor'] = 'لون الارتباط النشط';
$string['settingembedactivelinkcolor_desc'] = 'لون نص علامة التبويب النشط.';
$string['settingembedactivetabcolor'] = 'لون علامة التبويب النشط';
$string['settingembedactivetabcolor_desc'] = 'لون خلفية علامة التبويب النشط.';
$string['settingembedborder'] = 'حدود';
$string['settingembedbordercolor'] = 'لون الحدود';
$string['settingembedbordercolor_desc'] = 'تضمين لون حد القلم. تم تجاهل إذا تم تعيين “الحدود” على “لا شيء”.';
$string['settingembedborder_desc'] = 'نمط الحدود.';
$string['settingembedborder_thick'] = 'سميك';
$string['settingembedborder_thin'] = 'رقيق';
$string['settingembedlinklogocolor'] = 'لون شعار الارتباط';
$string['settingembedlinklogocolor_desc'] = 'CodePen تحرير لون الشعار.';
$string['settingembedtabbarcolor'] = 'لون شريط الجدولة';
$string['settingembedtabbarcolor_desc'] = 'لون خلفية شريط الجدولة.';
$string['settingembedtablinkcolor'] = 'لون ارتباط الجدولة';
$string['settingembedtablinkcolor_desc'] = 'لون نص شريط الجدولة.';
$string['settingembedtheme'] = 'تضمين الموضوع';
$string['settingembedtheme_dark'] = 'مظلم';
$string['settingembedtheme_desc'] = 'تضمين موضوع القلم.';
$string['settingembedtheme_light'] = 'ضوء';
$string['settingembedversion'] = 'تضمين نسخة';
$string['settingembedversion_desc'] = 'تضمين نسخة القلم.';
$string['settingformats'] = 'تطبيق على التنسيقات';
$string['settingformats_desc'] = 'سيتم تطبيق الفلتر فقط إذا تم إدراج النص الأصلي في أحد التنسيقات المحددة.';
$string['settingheading'] = 'معلومات';
$string['settingheading_info'] = '<p>هذا هو عامل تصفية النص لتضمين CodePen من <a href="http://codepen.io">codepen.io</a> إلى منطقة نص في Moodle. ببساطة تمكين البرنامج المساعد ولصق عنوان URL المباشر إلى القلم في المحتوى الخاص بك (أو العنوان إذا تم تمكين). يبدو عنوان URL القياسي كما يلي: <pre>http://codepen.io/[username]/pen/[Pen ID]</pre> على سبيل المثال: <pre>http://codepen.io/thedannywahl/pen/Gbdaj</pre> </p><h4>Notes</h4><ul><li>CodePen ليس لديها واجهة برمجة تطبيقات لذلك لا يمكننا التعامل مع مظهر التضمين على أساس كل القلم ، لذلك الإعدادات هنا عالمية. </li><li>إذا لم يكن لدى المستخدم جافا سكريبت تمكين ، يتم توفير نسخة احتياطية النص مع رابط إلى القلم. </li><li>يتم الهروب من الروابط إلى الأقلام إذا كنت لا تريد تضمين. على سبيل المثال:<br/><code>< a href =” http://codepen.io/thedannywahl/pen/Gbdaj">http://codepen.io/thedannywahl/pen/Gbdaj</a> ؛</code></li><li>تأكد من أنه إذا كان لديك عامل تصفية “urltolink” تمكين أن يتم سرد عامل تصفية CodePen أولاً بسبب هرب الارتباطات. </li><li>لا تستخدم شبكة الاتصالات العالمية. أو cdpn.io رابط قصير ، هذه ليست عناوين URL القلم صالحة. تقوم زيارتها في متصفح بإعادة التوجيه دائمًا إلى مسار URL للقلم الكامل (كما هو موضح أعلاه). </li><li>يعمل عامل التصفية هذا فقط مع /قلم/URL. لن يتم تضمينه من وجهات النظر الأخرى مثل /full//live/ الخ... </li></ul>';
$string['settingheight'] = 'ارتفاع القلم';
$string['settingheight_desc'] = 'تعيين ارتفاع جميع الأقلام جزءا لا يتجزأ.';
$string['theme_override'] = 'تجاوز السمة';
$string['theme_override_desc'] = 'يمكن استخدام الإعدادات التالية لتجاوز الموضوع.';
