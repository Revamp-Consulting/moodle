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

$string['activefiltershiddencourses'] = 'دورات خفية';
$string['activefiltershintnotshowdisabled'] = 'تعرض قائمة الدورات الدراسية هذه جميع الدورات التي قمت بالتسجيل فيها. لا يتم تطبيق المرشحات والدورات المخفية.';
$string['activefiltershintnotshowenabledactivefilters'] = 'مرشحات الدورة النشطة:';
$string['activefiltershintnotshowenabledchangelink'] = 'تغيير الفلاتر أو إعادة عرض الدورات المخفية';
$string['activefiltershintnotshowenablednoactivefilters'] = 'لا توجد عوامل تصفية نشطة للدورات التدريبية';
$string['pluginname'] = 'تعزيز نظرة عامة على الدورة التدريبية في الحرم الجامعي';
$string['privacy:metadata'] = 'توفر نظرة عامة على دورة Boost في الحرم الجامعي وظائف موسعة لمستخدمي Moodle ، ولكنها لا تخزن أي بيانات شخصية بحد ذاتها. فإنه يستهلك البيانات الشخصية المخزنة من قبل نظرة عامة على البرنامج المساعد الحرم الجامعي (block_course_overview_campus).';
$string['setting_addactivefiltershint'] = 'إضافة تلميح عوامل التصفية النشطة';
$string['setting_addactivefiltershint_desc'] = 'سيؤدي تمكين هذا الإعداد إلى إضافة عقدة إلى نهاية قائمة myكورس في درج التنقل Boost\'s لإخبار المستخدم لماذا تبدو قائمة myكورس كما هي (على سبيل المثال ، أي المرشحات وإذا كانت الدورات المخفية تنتج قائمة myكورس الحالية).';
$string['setting_addchangefilterslink'] = 'إضافة رابط عوامل التصفية للتغيير';
$string['setting_addchangefilterslink_desc'] = 'سيؤدي تمكين هذا الإعداد إلى إضافة عقدة إلى نهاية قائمة myكورس في درج التنقل Boost\'s لإخبار المستخدم بمكان تغيير الفلاتر الحالية والدورات المخفية.';
$string['setting_changefilterslinktarget'] = 'تغيير هدف ارتباط عوامل التصفية';
$string['setting_changefilterslinktarget_desc'] = 'باستخدام هذا الإعداد ، يمكنك التحكم في تصفية التغيير link\'s الهدف. يمكنك تعيينه على الصفحة الرئيسية للموقع أو على لوحة المعلومات user\'s. وهذا يطابق الموقعين حيث يمكن وضع block_course_overview_campus. <br />يرجى ملاحظة: لتجنب ارتباك المستخدم ، يرجى التأكد من أن block_course_overview_campus يتم وضعها دائما على الصفحة المستهدفة عن طريق وضعها هناك ككتلة لزجة. <em>تتم معالجة<br />هذا الإعداد فقط عند تنشيط “إضافة رابط مرشحات التغيير”. </em>';
$string['setting_disableinprogressfilter'] = 'تعطيل مرشح Moodle المدمج في التقدم';
$string['setting_disableinprogressfilter_desc'] = 'Moodle\'s السلوك القياسي هو عرض الدورات قيد التقدم فقط في قائمة myكورس في درج Boost\'s التنقل. تعرض قائمة الدورات في block_course_overview_campus جميع الدورات بغض النظر عن حالتها قيد التقدم. في تركيبة ، قد يؤدي ذلك إلى نتائج مربكة ، على سبيل المثال الدورات المرئية في block_course_overview_campus ولكن ليس في درج التنقل Boost\'s. يؤدي تمكين هذا الإعداد إلى تعطيل عامل التصفية القياسي قيد التقدم Moodle\'s.';
$string['setting_disableinprogressfilterperformancehint'] = 'يرجى ملاحظة: إذا قمت بتمكين هذا الإعداد وأيضا تمكين الإعداد < a href = "/ admin/search .php ؟ query = navshowmycoursecategories "> navshowmycoursecategories</a>، عرض جميع عقد الدورة يستغرق المزيد من الوقت ويجب عليك التفكير في تعطيل إعداد navshowmycoursecategories.';
$string['setting_enablenotshown'] = 'Don\'t إظهار الدورات التي تمت تصفيتها أو خفية';
$string['setting_enablenotshown_desc'] = 'سيؤدي تمكين هذا الإعداد إلى تعديل قائمة mycourse في درج التنقل Boost\'s لعرض الدورات التي يتم عرضها حاليًا في block_course_overview_campus وفقًا لإعدادات التصفية الحالية user\'s والدورات التي قام المستخدم بتمييزها كما مخفية.';
$string['setting_enablenotshownperformancehint'] = 'يرجى ملاحظة: إذا قمت بتمكين هذا الإعداد وأيضا تمكين الإعداد < a href = "/ admin/search .php ؟ query = navshowmycoursecategories "> navshowmycoursecategories</a>، وإزالة عقد الدورة يستغرق المزيد من الوقت ويجب عليك التفكير في تعطيل إعداد navshowmycoursecategories.';
$string['setting_enablenotshowntechnicalhint'] = 'من الناحية الفنية ، يتم ذلك عن طريق تعيين سمة showinflatnavigation node\'s بالطبع إلى false. وبالتالي ، سيتم إخفاء عقدة الدورة فقط من درج الملاحة ، لكنها ستبقى في شجرة الملاحة ويمكن الوصول إليها من قبل أجزاء أخرى من مودل.';
$string['setting_filterstatusheading'] = 'حالة التصفية';
$string['setting_generalfunctionalityheading'] = 'الوظائف العامة';
