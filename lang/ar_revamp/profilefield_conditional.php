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

$string['apply'] = 'طيب';
$string['conditionalhelp'] = 'كيفية إدخال الخيارات ؟';
$string['conditionalhelp_help'] = 'يرجى تحديد خيارات القائمة عن طريق إدخال خيار واحد في كل سطر. يمكنك بعد ذلك تحديد الحقول التي يجب أن تكون مخفية أو مطلوبة عند تحديد كل خيار.';
$string['configurecondition'] = 'تكوين الشروط';
$string['emptycondition'] = 'تحتاج إلى تكوين شروط الخيار.';
$string['extradata'] = 'تحتوي البيانات المقدمة على قيم للحقول التي يجب تركها فارغة استنادًا إلى الخيار المحدد هنا.';
$string['hidden'] = 'مخفي';
$string['hiddeninitially'] = 'إخفاء في البداية';
$string['hiddeninitially_help'] = '* نعم - لا يتم عرض أي من الحقول التي قد تخفي في بعض الحالات في البداية. قد تظهر بعض الحقول الجديدة بعد أن يقوم المستخدمون باختيار. * لا - سيتم عرض جميع الحقول للمستخدمين في البداية. عند تحديد قيمة للحقل الشرطي ، تخفي بعض الحقول الموجودة';
$string['hiddenrequired'] = 'هناك حقل واحد على الأقل تم تعيينه إلى مخفي بينما مطلوب أيضًا!';
$string['menuoption'] = 'خيار القائمة';
$string['notaprofilefield'] = 'بعض الحقول المشار إليها في تكوين الشرط غير موجودة. يرجى التحقق من الشروط. تذكر أن تضغط على “موافق” إذا كان التكوين يبدو على ما يرام بالنسبة لك.';
$string['notice'] = 'تحذير ، قد تتسبب حقول شرطية متعددة في تعارضات. الحقول المطلوبة المخفية قد تمنع النموذج من الإرسال. لمنع هذا يرجى التحقق من أن المستخدمين don\'t تقع في موقف حيث حقل مطلوب من قبل حقل شرطي ومخبأة من قبل حقل شرطي آخر في نفس الوقت.';
$string['optionconditionmismatch'] = 'لقد قمت بإجراء بعض التعديلات على خيارات القائمة بعد آخر مرة قمت فيها بتكوين شروط الخيار. يرجى التحقق من أن الشروط الخاصة بك محدثة.';
$string['pluginname'] = 'حقل شرطي';
$string['required'] = 'مطلوب';
$string['requiredbycondition1'] = 'لا يمكن ترك هذا الحقل فارغًا عندما يكون {$a->field1} {$a->value1}';
$string['requiredbycondition2'] = 'يرجى ملء حقل {$a->field2}. لا يمكن تركها فارغة استنادًا إلى القيمة التي حددتها هنا.';
