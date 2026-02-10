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

$string['pluginname'] = 'نافبار بلس';
$string['privacy:metadata'] = 'يوفر المكون الإضافي Navbar Plus وظائف موسعة لمستخدمي Moodle ، ولكنه لا يخزن أي بيانات شخصية.';
$string['resetusertours_hint'] = '(يمكن أن يستغرق وقتا قصيرا)';
$string['setting_inserticonswithlinks'] = 'الأيقونات ذات الروابط';
$string['setting_inserticonswithlinks_desc'] = 'مع هذا الإعداد يمكنك إضافة رموز الارتباط إلى شريط التنقل رأس اليسار إلى الرموز “الرسائل” و “الإخطارات”. يتكون<br/> كل سطر من صورة رمز ، عنوان URL رابط ، نص ، لغة (لغات) معتمدة (اختياري) وإعداد نافذة جديدة (اختياري) - مفصولة بأحرف الأنابيب. يجب كتابة كل رمز في سطر جديد. على<br/> سبيل المثال:<br/> fa-السؤال | http://moodle.org|Moodle|en,de|true|d-none d-sm<br/> -block fa-تسجيل الخروج | / login/logout .php | الخروج | | false<br/> <br/> مزيد من المعلومات للمعلمات <ul> <li><b>: صورة:</b> يمكنك إضافة معرفات رمز الخط رهيبة (<a href="http://fontawesome.io/icons/">انظر قائمة الرموز على fontawesome.io</a>). يتم تضمين الخط رهيبة في Moodle\'s الأساسية نظيفة وتعزيز المواضيع منذ الإصدار 3.3. </li> <li><b>الرابط:</b> يمكن تعريف هدف الارتباط بواسطة عنوان URL كامل على الويب (على سبيل المثال https://moodle.org) أو مسار نسبي داخل مثيل Moodle الخاص بك (على سبيل المثال /login/logout.php). </li> <li><b>العنوان:</b> سيتم كتابة هذا النص في العنوان والسمات البديلة للرمز. </li> <li><b>اللغة (اللغات) المدعومة (اختيارية):</b> يمكن استخدام هذا الإعداد لعرض الرابط لمستخدمي اللغة المحددة فقط. فصل أكثر من لغة معتمدة مع الفواصل. إذا كان يجب عرض الرابط بجميع اللغات ، فاترك هذا الحقل فارغًا. </li> <li><b>نافذة جديدة (اختياري)</b>: افتراضيا سيتم فتح الرابط في نفس النافذة ويتم تعيين قيمة هذا الإعداد إلى false. إذا كنت ترغب في فتح الرابط في نافذة جديدة ، قم بتعيين القيمة إلى true. </li> <li><b>فئات إضافية (اختياري)</b>: يمكنك إضافة فئات فردية باستخدام هذه المعلمة الاختيارية. قد تكون حالة الاستخدام الشائعة هي إضافة فئات متجاوبة Bootstrap\'s لإخفاء رمز لأحجام عرض محددة. <br/> يمكنك البحث عن تعريفات لفئات عرض Bootstrap المتجاوبة لإصدار <a href="https://getbootstrap.com/docs/4.0/utilities/display/">Bootstrap 4</a> لجميع السمات المستندة إلى Boost. قد تكون<br/> أهم فئات السمات المستندة إلى Boost “d-none d-sm-block” لإخفاء رمز على الأجهزة الصغيرة أو “d-sm-none” لعرض الرمز على الشاشات الصغيرة فقط. <li><b>ID (اختياري)</b>: يمكنك إضافة معرف فردي إلى عنصر الرمز الخاص بك. هذا يجعل من الممكن معالجة هذا الرمز المحدد بسهولة مع CSS (على سبيل المثال لجولات المستخدم Moodle). دائمًا ما تكون السلسلة التي تدخلها هنا مسبوقة بـ “localnavbarplus-”. يرجى ملاحظة :</li> </ul> <ul> <li> هناك حاجة دائمًا إلى تقسيم الأنابيب للمعلمات الاختيارية إذا كانت موجودة بين خيارات أخرى. هذا يعني أنه يجب عليك فصل المعلمات بحرف الأنبوب على الرغم من أنها فارغة. انظر أيضًا المثال الخاص برمز Font Awesome أعلاه. </li> <li> إذا لم يظهر الرمز في شريط التنقل ، فيرجى التحقق مما إذا كانت جميع المعلمات الإلزامية مضبوطة بشكل صحيح وإذا كان إعداد اللغة الاختيارية يناسب لغة مستخدم Moodle الحالية. </li> </ul>';
$string['setting_resetusertours'] = 'إعادة تعيين ارتباط جولة المستخدم';
$string['setting_resetusertours_desc'] = 'مع هذا الإعداد يمكنك وضع رمز خريطة الخط ممتاز في شريط التنقل الذي المستخدم قادر على إعادة تشغيل جولة المستخدم للصفحة الحالية. بشكل افتراضي ، يضع Boost الرابط لإعادة تعيين جولة المستخدم داخل التذييل. قد لا يكون هذا ملفت للأنظار. باستخدام هذا الإعداد ، يمكنك وضع الرابط إلى شريط التنقل الأكثر وضوحًا. <br/> إذا كنت ترغب في تغيير هذا الرمز ، يرجى إلقاء نظرة على الملف README.md.';

// Text not changed
