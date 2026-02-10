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

$string['addlinklabel'] = 'إضافة خيار نشاط مرتبط آخر';
$string['addlinktitle'] = 'انقر لإضافة خيار نشاط مرتبط آخر';
$string['apikey'] = 'مفتاح واجهة برمجة تطبيقات MyEducationPath.com';
$string['areaintro'] = 'مقدمة MyEducationPath.com';
$string['category'] = 'الفئة';
$string['category_help'] = 'الفئة حيث سيتم إضافة الدورة على موقع MyEducationPath.com';
$string['choosecategory'] = '— اختر الفئة —';
$string['configapikey'] = 'تعيين هناك مفتاح API الخاص بك من ملف التعريف MyEducationPath.com الخاص بك. بدون هذا المفتاح ، لن يعمل المكون الإضافي.';
$string['configenableintegration'] = 'إذا كان هذا لا ، فسيتم تعطيل أي تفاعل مع MyEducationPath.com. لن يتم نقل أي بيانات من موقع Moodle هذا إلى الدليل.';
$string['enableintegration'] = 'تمكين التكامل مع <a href="http://MyEducationPath.com/" target="_blank">http://MyEducationPath.com</a>';
$string['imageurl'] = 'معرف مواقع الصور';
$string['imageurl_help'] = 'هذا هو الرابط لصورة بالطبع. هذا اختياري. يمكنك توفير الرابط لصورة مرتبطة بالدورة. سيتم عرض هذه الصورة في وصف الدورة على دليل MyEducationPath.com.';
$string['intro'] = 'مقدمة';
$string['intro_help'] = 'أضف بعض النصوص لتطلب من طلابك ترك تعليقاتهم حول الدورة ، وهذا أمر اختياري.';
$string['modulename'] = 'مساري التعليمي';
$string['modulename_help'] = 'وحدة النشاط MyEducationPath تمكن التكامل مع الدليل <a href="http://myeducationpath.com/courses" target="_blank">http://MyEducationPath.com/courses</a> .';
$string['modulenameplural'] = 'myeducationpath';
$string['myeducationpath:manage'] = 'MyEducationPath.com';
$string['myeducationpath:printteacher'] = 'MyEducationPath.com';
$string['myeducationpath:student'] = 'MyEducationPath.com';
$string['myeducationpath:view'] = 'MyEducationPath.com';
$string['name'] = 'نشر مسار التعليم الخاص بي وردود الفعل';
$string['name_help'] = 'هذا هو اسم النشاط في الدورة. إذا كنت تخطط لجعل هذا مرئية للطلاب ثم إعطاء اسم مثل “تعليقات كورس” أو “إعطاء تعليقاتك”';
$string['pluginadministration'] = 'إدارة مسار التعليم الخاص بي';
$string['pluginname'] = 'مساري التعليمي';
$string['settingsdescription'] = 'تكوين التكامل MyEducationPath.com. <br>يستخدم هذا البرنامج المساعد لإضافة الدورات الخاصة بك إلى دليل الدورات عبر الإنترنت <a href="http://MyEducationPath.com/courses" target="_blank">http://MyEducationPath.com/courses</a> والحصول على ردود الفعل من طلابك (في شكل تعليقات للدورة الخاصة بك في الدليل). <br>إذا قررت إضافة دورة دراسية إلى الدليل ، فانتقل إلى الدورة وأضف نشاطًا جديدًا “MyEducationPath” إلى أي قسم (تمت الموافقة عليه في القسم الأخير). بمجرد إضافة نشاط ، عليك أن تقرر ما إذا كنت تريد أن يترك طلابك تعليقاتهم حول الدورة الدراسية. إذا كان <b>الجواب نعم</b> ، فاجعل النشاط مرئيًا للطلاب. إذا كان <b>لا</b> ثم إخفاء النشاط والطلاب لن نرى ذلك (ولكن بالطبع لا يزال يمكن إضافة إلى MyEducationPath.com)<br><br>التكامل يمكن أن تعمل في وضعين - <b>نشط</b> و <b>السلبي</b> . <br>الوضع<b>النشط</b> يعني لكل دورة تحتاج إلى فتح النشاط كمشرف/معلم وتأكيد “إضافة الدورة إلى الدليل”. فقط بعد هذا سيتم إضافة الدورة. <br>في الوضع <b>السلبي</b> تحتاج إلى الحصول على URI استيراد ، انتقل إلى إعدادات الملف الشخصي MyEducationPath.com وحفظ URI. بعد هذا سيقوم MyEducationPath.com بالتحقق من دورات الموودل الخاصة بك بانتظام واستيراد جميع الدورات الجديدة/المحدثة (الدورات فقط حيث يتم إضافة هذه الوحدة كنشاط). يتم<br>تمكين عنوان URI الخاص بالاستيراد الخاص بك هو <b>http://youmoodlesite.com/pathtomoodle/mod/myeducationpath/import.php</b>“Active” دائمًا. لن يعمل “السلبي” إلا إذا قمت بحفظ عنوان URI الخاص بالاستيراد في صفحة إعدادات ملف التعريف MyEducationPath.com. <br>للبدء في استخدام التكامل الخاص بك تحتاج إلى <a href="http://myeducationpath.com/page/register.htm?acctype=v" target="_blank">التسجيل</a> في MyEducationPath.com كمورد دورات عبر الإنترنت والحصول على مفتاح API (في صفحة الملف الشخصي). <br><br>ملاحظة. سيتم إضافة القسائم فقط حيث يتم إضافة هذا النشاط إلى دليل MyEducationPath.com. يتم نشر بيانات متابعة لكل دورة على الدليل: اسم الدورة ، الوصف ، أسماء المدربين (المعلمين) ، السعر ، تاريخ البدء (إذا تم تعيينها). لا يتم نشر أي معلومات حساسة.';
$string['tags'] = 'العلامات';
$string['tags_help'] = 'قائمة علامات مفصولة بفواصل';
$string['visible'] = 'الرؤية';
$string['visible_help'] = 'إذا كان النشاط غير مرئي ، فلا يزال من الممكن إضافة الدورة إلى دليل MyEducationPath.com ولكن الطلاب لن يروا النشاط ولن يتركوا التعليقات';
