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

$string['addinstance'] = 'إضافة مورد درس مسح جديد';
$string['apikey'] = 'مفتاح API';
$string['apikeydesc'] = 'مفتاح API الخاص بك من منصة الدرس مسح.';
$string['chooseavariable'] = 'اختر متغيرًا...';
$string['clearlesson:addinstance'] = 'إضافة مورد درس مسح جديد';
$string['clearlessonurl'] = 'مسح URL لمنصة الدرس';
$string['clearlessonurldesc'] = 'رابط لمنصة الدرس الواضحة بدون شرطة مائلة زائدة.';
$string['clearlesson:view'] = 'عرض فيديو درس واضح';
$string['clicktoopen'] = 'انقر على رابط {$a} لفتح الفيديو.';
$string['configdisplayoptions'] = 'حدد جميع الخيارات التي يجب أن تكون متاحة ، لا يتم تعديل الإعدادات الموجودة. اضغط مع الاستمرار على مفتاح CTRL لتحديد حقول متعددة.';
$string['configframesize'] = 'عندما يتم عرض صفحة ويب أو ملف تم تحميله داخل إطار ، تكون هذه القيمة هي الارتفاع (بالبكسل) للإطار العلوي (الذي يحتوي على التنقل).';
$string['configrolesinparams'] = 'تمكين إذا كنت تريد تضمين أسماء الأدوار المترجمة في قائمة متغيرات المعلمات المتاحة.';
$string['configsecretphrase'] = 'يتم استخدام هذه العبارة السرية لإنتاج قيمة التعليمات البرمجية المشفرة التي يمكن إرسالها إلى بعض الخوادم كمعلمة. يتم إنتاج التعليمات البرمجية المشفرة بواسطة قيمة md5 لعنوان IP المستخدم الحالي متسلسلة مع العبارة السرية الخاصة بك. أي رمز = md5 (IP.secretphrase). يرجى ملاحظة أن هذا غير موثوق به لأن عنوان IP قد يتغير وغالبا ما يتم مشاركته من قبل أجهزة كمبيوتر مختلفة.';
$string['contentheader'] = 'محتوى';
$string['createurl'] = 'إنشاء عنوان URL';
$string['displayoptions'] = 'خيارات العرض المتاحة';
$string['displayselect'] = 'شاشة العرض';
$string['displayselectexplain'] = 'اختر نوع العرض ، للأسف ليست جميع الأنواع مناسبة لجميع عناوين URL.';
$string['displayselect_help'] = 'يحدد هذا الإعداد ، بالإضافة إلى نوع ملف URL وما إذا كان المتصفح يسمح بالتضمين ، كيفية عرض عنوان URL. قد تشمل الخيارات: * تلقائي - يتم تحديد أفضل خيار عرض لعنوان URL تلقائيًا * تضمين - يتم عرض عنوان URL داخل الصفحة أسفل شريط التنقل مع وصف عنوان URL وأي كتل * فتح - يتم عرض عنوان URL فقط في نافذة المتصفح * في المنبثقة - يتم عرض عنوان URL في نافذة متصفح جديدة بدون قوائم أو شريط عناوين * في إطار - يتم عرض عنوان URL ضمن إطار أسفل شريط التنقل ووصف عنوان URL * نافذة جديدة - يتم عرض عنوان URL في نافذة متصفح جديدة مع القوائم وشريط العناوين';
$string['externalref'] = 'المرجع الخارجي على سبيل المثال ABC123';
$string['externalurl'] = 'عنوان URL خارجي';
$string['framesize'] = 'ارتفاع الإطار';
$string['invalidresponse'] = 'استجابة غير صالحة من مسح النظام الأساسي للدرس.';
$string['invalidstoredurl'] = 'لا يمكن عرض هذا المورد ، URL غير صالح.';
$string['invalidurl'] = 'عنوان URL الذي تم إدخاله غير صالح';
$string['modulename'] = 'مسح فيديو الدرس';
$string['modulename_help'] = 'توفر وحدة مسح الدرس فيديو درس واضح كمورد مقرر. هناك عدد من خيارات العرض للفيديو ، مثل تضمين أو فتح في نافذة جديدة وخيارات متقدمة لتمرير المعلومات ، مثل اسم student\'s ، إلى عنوان URL إذا لزم الأمر. لاحظ أنه يمكن أيضًا إضافة عناوين URL إلى أي مورد أو نوع نشاط آخر من خلال محرر النصوص.';
$string['modulename_link'] = 'تعديل/توضوح/عرض';
$string['modulenameplural'] = 'مسح مقاطع فيديو الدرس';
$string['page-mod-url-x'] = 'أي صفحة وحدة URL';
$string['parameterinfo'] = '¶ متر = متغير';
$string['parametersheader'] = 'مسح متغيرات الدرس';
$string['parametersheader_help'] = 'قد يتم إلحاق بعض متغيرات مودل الداخلية تلقائيا إلى عنوان ورل. اكتب اسمك للمعلمة في كل مربع (مربع) نص ثم حدد متغير المطابقة المطلوب.';
$string['pluginadministration'] = 'مسح إدارة وحدة فيديو الدرس';
$string['pluginname'] = 'مسح فيديو الدرس';
$string['popupheight'] = 'الارتفاع المنبثق (بالبكسل)';
$string['popupheightexplain'] = 'يحدد الارتفاع الافتراضي للنوافذ المنبثقة.';
$string['popupwidth'] = 'عرض منبثق (بالبكسل)';
$string['popupwidthexplain'] = 'يحدد العرض الافتراضي للنوافذ المنبثقة.';
$string['printintro'] = 'عرض وصف URL';
$string['printintroexplain'] = 'عرض وصف عنوان URL أدناه المحتوى ؟ قد لا تعرض بعض أنواع العرض الوصف حتى إذا تم تمكينها.';
$string['rolesinparams'] = 'تضمين أسماء الأدوار في المعلمات';
$string['search:activity'] = 'رابط';
$string['secretkey'] = 'المفتاح السري';
$string['secretkeydesc'] = 'مفتاحك السري من منصة الدرس الواضحة';
$string['serverurl'] = 'URL للملقم';
$string['type'] = 'نوع';
$string['view'] = 'عرض فيديو درس واضح';
