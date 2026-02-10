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

$string['allcourses'] = 'مدير يرى جميع الدورات';
$string['blockname'] = 'قائمة الدورات التي تم تصفيتها';
$string['catrubrictpl'] = 'قالب التصنيف القياسي للفئة';
$string['catseparator'] = 'فاصل الفئة';
$string['completedcourses'] = 'الدورات الدراسية المنجزة';
$string['configcatrubrictpl'] = 'استخدم هذا الإعداد لتحديد نمط لعرض القوالب النمطية عند التصفية حسب الفئة. تتوفر الرموز البديلة التالية: الاسم ، IDNUMBER ، الوالدين ، ANCESTRY. يمكنك اقتطاع إخراج أي رمز مميز عن طريق إلحاق طول حرف في الأقواس المتعرجة. (على سبيل المثال: NAME{20}). سيتم إضافة علامة القطع. التفاصيل<br /><br />الكاملة في <a href="https://github.com/CLAMP-IT/moodle-blocks_filtered_course_list/wiki">الموقع https://github.com/CLAMP-IT/moodle-blocks_filtered_course_list/wiki</a>.';
$string['configcatseparator'] = 'سلسلة فاصل لاستخدامها بين أسماء الفئات عند استخدام فئة ANCESTRY في قالب فئة rubric.';
$string['configcoursenametpl'] = 'استخدم هذا الإعداد لتحديد نمط لعرض اسم الدورة. تتوفر الرموز البديلة التالية: الاسم الكامل ، SHORTNAME ، IDNUMBER و الفئة. يمكنك اقتطاع إخراج أي رمز مميز عن طريق إلحاق طول حرف في الأقواس المتعرجة. (على سبيل المثال: NAME{20}). سيتم إضافة علامة القطع. التفاصيل<br /><br />الكاملة في <a href="https://github.com/CLAMP-IT/moodle-blocks_filtered_course_list/wiki">الموقع https://github.com/CLAMP-IT/moodle-blocks_filtered_course_list/wiki</a>.';
$string['configexternalfilters'] = 'استخدم المعرف الموجود بين قوسين للإشارة إلى الفلتر داخل تكستاريا تهيئة الفلتر. للحصول على التعدي على التكوين المتاح لفلتر خارجي ، راجع المكون الإضافي الذي يوفر ذلك.';
$string['configfilters'] = 'أدخل مرشح واحد لكل سطر باستخدام أشرطة عمودية لفصل عناصر التصفية. أنواع التصفية هي: <i>الفئة</i>، <i>الاسم القصير</i>، <i>التعبير العادي</i>، <i>الانتهاء</i>، <i>البطولة</i>، <i>التسجيل</i>و <i>العام</i>. التفاصيل<br /><br />الكاملة في <a href="https://github.com/CLAMP-IT/moodle-blocks_filtered_course_list/wiki/Filter-syntax">الموقع https://github.com/CLAMP-IT/moodle-blocks_filtered_course_list/wiki/Filter-syntax</a>.';
$string['confighideallcourseslink'] = 'إخفاء رابط “جميع الدورات” في الجزء السفلي من الكتلة. <br>لا يؤثر إخفاء الارتباط على طريقة عرض manager\'s';
$string['confighidefromguests'] = 'إخفاء كتلة من الضيوف والزوار المجهولين.';
$string['confighideothercourses'] = 'إخفاء “الدورات الأخرى” جمع جميع rubric في الكتلة.';
$string['configmanagerview'] = 'ما الذي يجب أن يراه المدير في كتلة قائمة الدورات ؟ لاحظ أن المديرين غير المسجلين في أي دورات سوف لا تزال ترى القائمة العامة.';
$string['configmaxallcourse'] = 'على موقع مع فئة واحدة فقط ، والمديرون والضيوف سوف نرى جميع الدورات ، <br />ولكن فوق هذا الرقم سوف نرى رابط فئة بدلا من ذلك. <br />[ اختر عددًا صحيحًا بين 0 و 999.]';
$string['configprimarysort'] = 'ضمن دورات روبريك سيتم فرزها حسب هذا المجال. اختر “ترتيب الترتيب” لعرض الدورات بنفس الترتيب كما هو موضح في واجهة إدارة الدورة.';
$string['configsecondarysort'] = 'ضمن دورات روبريك سيتم فرزها بشكل ثانوي حسب هذا الحقل.';
$string['configtitle'] = 'عنوان الحظر';
$string['coursenametpl'] = 'قالب اسم الدورة';
$string['courses'] = 'الدورات التدريبية';
$string['courseswithxenrolment'] = 'دورات مع التسجيل {$a}';
$string['defaultfilters'] = 'الفئة | منهار | 0 (المستوى الأعلى) | 0 (كل الأحفاد)';
$string['externalfilters'] = 'مرشحات خارجية';
$string['filtered_course_list:addinstance'] = 'إضافة كتلة قائمة الدورات التي تم تصفيتها';
$string['filtered_course_list:myaddinstance'] = 'إضافة كتلة قائمة الدورات التي تم تصفيتها إلى بيتي';
$string['filters'] = 'تكوين عامل التصفية';
$string['filters_help'] = 'أدخل مرشح واحد لكل سطر باستخدام أشرطة عمودية لفصل عناصر التصفية. أنواع التصفية هي: <i>الفئة</i>، <i>الاسم القصير</i>، <i>التعبير العادي</i>، <i>الانتهاء</i>، <i>البطولة</i>، <i>التسجيل</i>و <i>العام</i>. التفاصيل<br /><br />الكاملة في <a href="https://github.com/CLAMP-IT/moodle-blocks_filtered_course_list/wiki/Filter-syntax">الموقع https://github.com/CLAMP-IT/moodle-blocks_filtered_course_list/wiki/Filter-syntax</a>.';
$string['hideallcourseslink'] = 'إخفاء رابط “جميع الدورات”';
$string['hidefromguests'] = 'اختبئ من الضيوف';
$string['hideothercourses'] = 'إخفاء الدورات الأخرى';
$string['managerview'] = 'طريقة عرض المدير';
$string['maxallcourse'] = 'الحد الأقصى لفئة واحدة';
$string['othercourses'] = 'دورات أخرى';
$string['owncourses'] = 'مدير يرى الدورات الخاصة';
$string['pluginname'] = 'قائمة الدورات التي تم تصفيتها';
$string['primarysort'] = 'الفرز الأساسي';
$string['primaryvector'] = 'متجه الفرز الأساسي';
$string['privacy:metadata'] = 'تعرض كتلة قائمة المقررات الدراسية التي تم تصفيتها معلومات حول التسجيل في الدورة ، ولكنها لا تؤثر على أي بيانات أو تخزنها في حد ذاتها. تتم إدارة جميع عمليات التسجيل بواسطة أنظمة موودل الأخرى.';
$string['secondarysort'] = 'فرز ثانوي';
$string['secondaryvector'] = 'متجه الفرز الثانوي';
$string['starredcourses'] = 'الدورات التدريبية ذات النجوم';
$string['top'] = 'قمة';
