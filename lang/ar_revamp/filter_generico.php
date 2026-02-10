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

$string['bundle'] = 'حزمة';
$string['cleartemplate'] = 'مسح القالب';
$string['commonpageheading'] = 'الإعدادات العامة';
$string['cpapi_heading'] = 'إعدادات واجهة برمجة التطبيقات السحابية Poodll';
$string['cpapi_heading_desc'] = 'سحابة بودل يسمح لك لتضمين مسجلات مباشرة من cloud.poodll.com في الحاجيات. هذا اختياري ولا تحتاج إلى ملء هذا.';
$string['cpapisecret'] = 'سحابة بودل أبي سر';
$string['cpapisecret_details'] = 'هذا هو مفتاح سري خاص يمكن إنشاؤه من < a href = \' https://support.poodll.com/support/solutions/articles/19000083076-cloud-poodll-api-secret\'> علامة التبويب API في</a> منطقة الأعضاء الخاصة بك على Poodll.com.';
$string['cpapiuser'] = 'سحابة بودل اسم المستخدم';
$string['cpapiuser_details'] = 'هذا هو نفس اسم المستخدم الخاص بك في Poodll.com.';
$string['dataset'] = 'مجموعة البيانات';
$string['dataset_desc'] = 'Generico يسمح لك بسحب مجموعة بيانات من قاعدة البيانات لاستخدامها في القالب الخاص بك. هذه ميزة متقدمة. أدخل جزء SQL من مكالمة $DB- > get_السجلات_sql هنا.';
$string['datasetvars'] = 'متغيرات مجموعة البيانات';
$string['datasetvars_desc'] = 'ضع قائمة مفصولة بفواصل للمتغيرات التي تشكل vars لـ SQL. يمكنك وربما تريد استخدام المتغيرات هنا.';
$string['filterdescription'] = 'تحويل سلاسل التصفية إلى قوالب مدمجة مع البيانات';
$string['filtername'] = 'جينيريكو';
$string['genericotemplatesadmin'] = 'مسؤول قوالب Generico';
$string['jumpcat_explanation'] = 'يمكن العثور على مجموعة كاملة من إعدادات مرشح Generico <a href="{$a}">هنا</a>.';
$string['jumpcat_heading'] = 'إعدادات عامل التصفية Generico';
$string['pluginname'] = 'جينيريكو';
$string['presets'] = 'قالب الملء التلقائي مع إعداد مسبق';
$string['presets_desc'] = 'Generico يأتي مع بعض الإعدادات المسبقة الافتراضية التي يمكنك استخدامها من خارج منطقة الجزاء ، أو لمساعدتك على البدء مع القالب الخاص بك. اختيار واحد من تلك هنا ، أو مجرد إنشاء القالب الخاص بك من الصفر. يمكنك تصدير قالب كحزمة عن طريق النقر على المربع الأخضر أعلاه. يمكنك استيراد حزمة بسحبها إلى المربع الأخضر.';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد مرشح Generico بتخزين أي بيانات شخصية.';
$string['template'] = 'الجسم من القالب {$a}';
$string['templatealternate'] = 'محتوى بديل';
$string['templatealternate_desc'] = 'المحتوى الذي يمكن استخدامه عندما مخصص ومحتوى CSS وجافا سكريبت تحميلها غير متوفر. يستخدم هذا حاليًا عند معالجة القالب بواسطة خدمة ويب ، ربما للمحتوى على تطبيق الجوال';
$string['templatealternate_end'] = 'نهاية المحتوى البديل (قالب {$a})';
$string['templatealternate_end_desc'] = 'إغلاق علامات المحتوى البديلة للقوالب التي ترفق محتوى المستخدم مع بداية ونهاية علامات Generico';
$string['templatecount'] = 'عدد القوالب';
$string['templatecount_desc'] = 'عدد القوالب التي يمكن أن يكون لديك. الافتراضي هو 20.';
$string['templatedefaults'] = 'الافتراضات المتغيرة (القالب {$a})';
$string['templatedefaults_desc'] = 'تحديد الإعدادات الافتراضية في مجموعات محددة بفواصل من الاسم = أزواج القيمة. على سبيل المثال العرض = 800 ، الارتفاع = 900 ، الشعور = الفرح';
$string['template_desc'] = 'ضع القالب هنا ، حدد المتغيرات من خلال محيطها بعلامات @ على أي سبيل المثال @ @variable @ @';
$string['templateend'] = 'علامات النهاية (قالب {$a})';
$string['templateend_desc'] = 'إذا كان القالب الخاص بك يرفق محتوى المستخدم ، على سبيل المثال مربع معلومات ، ضع علامات الإغلاق هنا. سيقوم المستخدم بإدخال شيء مثل {GENERICO: mytag_end} لإغلاق الفلتر.';
$string['templateheading'] = 'إعدادات قالب جينيريكو {$a}';
$string['templateheadingcss'] = 'إعدادات CSS/نمط.';
$string['templateheadingjs'] = 'إعدادات جافا سكريبت.';
$string['templateinstructions'] = 'التعليمات (النموذج {$a})';
$string['templateinstructions_desc'] = 'سيتم عرض أي تعليمات تم إدخالها هنا على نموذج عام في هذا القالب. احتفظ بها قصيرة أو أنها سوف تبدو سيئة.';
$string['templatekey'] = 'المفتاح الذي يحدد قالب {$a}';
$string['templatekey_desc'] = 'يجب أن يكون المفتاح كلمة واحدة ويحتوي فقط على الأرقام والحروف والشرطات السفلية والواصلات والنقاط.';
$string['templatename'] = 'اسم القالب';
$string['templatename_desc'] = 'اسم هذا القالب.';
$string['templatepageheading'] = 'القالب: {$a}';
$string['templaterequire_amd'] = 'التحميل عبر AMD';
$string['templaterequire_amd_desc'] = 'أمد هو آلية تحميل جافا سكريبت. إذا قمت بتحميل أو ربط مكتبات جافا سكريبت في القالب الخاص بك ، قد تضطر إلى إلغاء تحديد هذا. ينطبق فقط إذا كان على الموودل 2.9 أو أكبر';
$string['templaterequire_css'] = 'يتطلب CSS (قالب {$a})';
$string['templaterequire_css_desc'] = 'رابط (1 فقط) إلى ملف CSS خارجي يتطلب هذا القالب. اختياري.';
$string['templaterequire_js'] = 'يتطلب JS (قالب {$a})';
$string['templaterequire_js_desc'] = 'رابط (1 فقط) إلى ملف JS خارجي يتطلب هذا القالب. اختياري.';
$string['templaterequirejsshim'] = 'تتطلب تصدير شيمه';
$string['templaterequirejsshim_desc'] = 'اترك فارغًا إلا إذا كنت تعرف ما هو الشتم';
$string['templates'] = 'قوالب';
$string['templatescript'] = 'جس مخصص (قالب {$a})';
$string['templatescript_desc'] = 'إذا كان القالب يحتاج إلى تشغيل جافا سكريبت مخصص ، فأدخل ذلك هنا. سيتم تشغيله بمجرد تحميل جميع العناصر على الصفحة.';
$string['templatestyle'] = 'CSS مخصص (قالب {$a})';
$string['templatestyle_desc'] = 'أدخل أي CSS مخصص يستخدمه القالب هنا. لن تعمل متغيرات القالب هنا. مجرد المغلق القديم عادي.';
$string['templateupdated'] = '{$a} قوالب بودل تحديث.';
$string['templateuploadjsshim'] = 'تحميل تصدير شيم';
$string['templateuploadjsshim_desc'] = 'اترك فارغًا إلا إذا كنت تعرف ما هو الشتم';
$string['templateversion'] = 'إصدار هذا القالب {$a}';
$string['templateversion_desc'] = 'عند مشاركة القوالب ، من الأفضل الحفاظ على إصدار واضح لكل إصدار. تنسيق الإصدار متروك لك.';
$string['updateall'] = 'تحديث الكل';
$string['updatetoversion'] = 'التحديث إلى الإصدار: {$a}';
$string['uploadcss'] = 'تحميل CSS (قالب {$a})';
$string['uploadcss_desc'] = 'يمكنك تحميل ملف CSS واحد الذي سيتم تحميله للقالب الخاص بك.';
$string['uploadjs'] = 'تحميل JS (قالب {$a})';
$string['uploadjs_desc'] = 'يمكنك تحميل ملف مكتبة js واحد الذي سيتم تحميله للقالب الخاص بك.';
