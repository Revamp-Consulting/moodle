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

$string['actions'] = 'الإجراءات';
$string['addguide'] = 'إضافة دليل';
$string['addguidehelp'] = 'لإضافة دليل ، استخدم كتلة دليل المشرف من أي صفحة رئيسية للدورة.';
$string['addtemplate'] = 'إضافة قالب';
$string['author'] = 'المؤلف الأصلي';
$string['cancel'] = 'ألغى';
$string['cancomplete'] = 'السماح لمحرري الدليل بوضع علامة على الدليل على أنه مكتمل.';
$string['canreview'] = 'السماح لمراجعي الدليل بوضع علامة على الدليل على أنه تم مراجعته وترك تعليق';
$string['completed'] = 'اكتمل';
$string['configmoderation'] = 'الاعتدال';
$string['configmoderationdesc'] = 'السماح للمعلمين بوضع علامة على دليلهم على أنه مكتمل ، وأشخاص آخرين لمراجعة محتوى الدليل.';
$string['configtitle'] = 'عنوان';
$string['confirmdeleteguide'] = 'تأكيد حذف الدليل';
$string['confirmdeleteguidetext'] = 'هل تريد حقا حذف هذا الدليل: {$a->name}?';
$string['confirmdeletetemplate'] = 'تأكيد حذف القالب';
$string['confirmdeletetemplatetext'] = 'هل تريد حقا حذف هذا القالب: {$a->name}?';
$string['course'] = 'دورة';
$string['defaultguidename'] = 'اسم الدليل الافتراضي';
$string['delete'] = 'حذف';
$string['description'] = 'وصف';
$string['editguide'] = 'تحرير الدليل';
$string['edittemplate'] = 'تحرير القالب';
$string['guide'] = 'دليل';
$string['guides'] = 'دليل';
$string['hide'] = 'يخفي';
$string['manageguides'] = 'إدارة الأدلة';
$string['managetemplates'] = 'إدارة القوالب';
$string['managetemplatesdesc'] = '<strong>إخفاء</strong>: لن يكون القالب متاحًا بعد الآن لإنشاء الأدلة. ومع ذلك ، لا تزال الأدلة الموجودة متاحة. <br/> <strong>حذف</strong>: فإنه سيتم حذف القالب والأدلة باستخدام هذا القالب. <br/> <strong>تحرير</strong>: لن يكون الاسم والمؤسسة والوصف إلا قابلاً للتحرير عند إنشاء دليل باستخدام هذا القالب. <br/> <strong>الأدلة</strong>: تتوفر فقط عند إنشاء دليل باستخدام هذا القالب.';
$string['moderation'] = 'قسم الإشراف';
$string['moderatorcomment'] = 'تعليق المشرف';
$string['moderator_guide:addinstance'] = 'يمكن إضافة مثيل كتلة دليل المشرف';
$string['moderator_guide:cancomplete'] = 'يمكن وضع علامة على دليل كاملة';
$string['moderator_guide:canreview'] = 'يمكن مراجعة دليل';
$string['moderator_guide:canviewcomplete'] = 'يمكن عرض حالة الإكمال';
$string['moderator_guide:canviewreview'] = 'يمكن عرض تعليقات المراجعة (أي حالة: مراجعة/كاملة/لا شيء)';
$string['moderator_guide:editguide'] = 'يمكن تحرير دليل مشرف';
$string['moderator_guide:edittemplate'] = 'يمكن تحرير قالب دليل المشرف';
$string['moderator_guide:myaddinstance'] = 'يمكن إضافة مثيل كتلة دليل المشرف على لوحة المعلومات الخاصة بهم';
$string['moderator_guide:viewguide'] = 'يمكن عرض دليل المشرف';
$string['moderator_guide:viewguidestatus'] = 'يمكن الاطلاع على جميع إحصائيات دليل الدورات';
$string['moderator_guide:viewtemplate'] = 'يمكن عرض قالب دليل المشرف';
$string['name'] = 'اسم';
$string['noguidesforthiscourse'] = 'لا توجد أدلة لهذه الدورة.';
$string['notemplate'] = 'لا توجد قوالب - يجب على المسؤول إنشاء قالب واحد على الأقل وإظهاره أولاً.';
$string['organization'] = 'تنظيم';
$string['organizations'] = 'المنظمات';
$string['pluginname'] = 'دليل المشرف';
$string['previewguide'] = 'معاينة';
$string['profilerestriction'] = 'تقييد بواسطة حقل ملف تعريف مخصص';
$string['profilerestrictiondesc'] = 'تقييد القوالب المرئية للمعلمين بناءً على هذا الحقل. أدخل على سبيل المثال ، “المؤسسة” وهو الاسم القصير لحقل ملف تعريف مخصص. إذا كانت قيمة هذا الحقل فارغة ، فسيرى المعلمون جميع القوالب. إذا تم تعبئتها ، أي أننا ندخل “المؤسسة” في هذا الحقل ، فسيتم تقييد القوالب بقيمة المؤسسة (في كل قالب)';
$string['reviewcomment'] = 'مراجعة التعليق';
$string['reviewed'] = 'تمت مراجعته';
$string['sectionx'] = 'الباب {$a->id}';
$string['show'] = 'اظهار';
$string['template'] = 'قالب';
$string['templateexample'] = '<pre><i>هذا مثال ، لا تتردد في تحرير كما تريد. </i></pre> <h3>نصائح الدرجات لطلاب الصف الخارجي</h3> <p>إذا كنت في الصف الخارجي هذه الوثيقة سوف تساعدك على معرفة كيفية تصنيف هذه الدورة. </p> <pre><i>السطر التالي هو عنصر نائب محرر. سيتم استبداله محرر HTML Moodle في الصفحة “إضافة/تحرير دليل”:</i></pre> <p>[1: html]</p> <p>يجب <br/> عليك التحقق من هذه المتطلبات:</p> <pre><i>الأسطر التالية هي أيضا عنصر نائب محرر ، ولكن هذا العنصر النائب أكثر تعقيدا يحتوي على بعض HTML الافتراضي (هنا متطلبات) التي سيتم عرضها داخل المحرر. يساعدك على إعطاء بعض الأمثلة للمعلم. </i></pre> <p>[ 2: html: BEGIN]</p> <ul> <li>متطلبات</li> <li>متطلبات متطلبات B</li> <li>C</li> </ul> <p>[2: html: END] <br/> </p> <p>نوصي بقراءة هذه الملفات التالية:</p> <pre><i>السطر التالي هو عنصر نائب مدير الملفات. سيتم استبداله بمدير ملفات Moodle في صفحة “إضافة/تحرير دليل”:</i></pre> <p>[3: files] <br/> </p> <p>المملكة المتحدة مراجع الحكومة:</p> <pre><i>السطر التالي هو عنصر نائب رابط. سيتم استبداله بحقلين نصين (عنوان ورل واسم الرابط) في صفحة “إضافة/تحرير دليل”</i> </pre> <p>: [4: رابط] <br/> </p> <pre><i>السطر التالي هو عنصر نائب رابط مع اسم ارتباط مملوء مسبقًا (سيتم عرض النص فقط ، سيتم تجاهل html):</i> </pre> <p>[5: رابط: BEGIN] <br/> انقر هنا للوصول إلى موقع القسم<br/>[5: الرابط: END]</p> </p> <br/><p>شكرا لكم ،<br>جامعة العلوم';
$string['warningdeletetemplate'] = 'تحذير: ستقوم أيضًا بحذف الأدلة التالية:';
