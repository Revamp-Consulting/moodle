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

$string['answer'] = 'إجابتك: {$a}';
$string['badfeedbackperconditionsyntax'] = 'يجب أن يكون كل سطر من النموذج: “ردود الفعل إذا كان الشرط صحيحا | ردود الفعل إذا كان الشرط كاذبة”.';
$string['badnumfeedbackperconditions'] = 'لا يمكن أن يكون عدد كل ردود الفعل القيد أعلى من عدد القيود';
$string['binarygrade'] = 'حساب الرتب';
$string['conditionnotverified'] = 'قيد لم يتم التحقق منه';
$string['conditions'] = 'القيود';
$string['conditionverified'] = 'قيد تم التحقق منه';
$string['displaycalc'] = 'عرض نتيجة الحساب';
$string['feedbackperconditions'] = 'ردود فعل لكل قيد';
$string['gradebinary'] = 'كل شيء أو لا شيء';
$string['gradefractional'] = 'كسور';
$string['helponquestionoptions'] = 'لمزيد من المعلومات حول نوع السؤال هذا وسلوك الخيارات التالية ، يرجى النقر على زر التعليمات في أعلى هذا النموذج.';
$string['noncomputable'] = '(الإجابات الصحيحة غير قابلة للحساب تلقائيًا)';
$string['onlyforcalculations'] = 'فقط للحسابات';
$string['parameters'] = 'المعلمات';
$string['pleaseenterananswer'] = 'الرجاء إدخال إجابة';
$string['pluginname'] = 'متعدد الحرومات';
$string['pluginnameadding'] = 'إضافة سؤال متعدد الجنسيات';
$string['pluginnameediting'] = 'تحرير سؤال متعدد الجنسيات';
$string['pluginname_help'] = '<h2>كيف يعمل هذا</h2> <p>السؤال متعدد الجنسيات يسمح أن يطلب من الطلاب إجابة مصنوعة من عدة معلمات (رقمية). </p> <p><strong>مثال:</strong> العثور على <span style="font-family:monospace">X</span> و <span style="font-family:monospace">Y</span> بحيث</p> <ul><li>X + Y < 20 X * Y > 35</li><li>هناك ربما العديد من الإجابات</li></ul> <p>الصحيحة <em>لهذا</em> السؤال ، وأي إجابة تلبي هذه وينبغي اعتبار الظروف الصحيحة. </p> <p>يسمح نوع السؤال هذا بعد ذلك بتعريف المعلمات we\'re تبحث عن (هنا ، <span style="font-family:monospace">X</span> و <span style="font-family:monospace">Y</span> ) والقيود المحددة. </p> <h2>الاستخدام</h2> <ul> <li>أدخل قائمة من المعلمات مفصولة بفواصل (في مثالنا "<span style="font-family:monospace">X ، Y</span>"). <br /> <strong>ملاحظة:</strong> يمكن إدخال الوحدات بعد كل معلمة: "<span style="font-family:monospace">X [m] ، Y [h]</span>" (يجب أن توجد مساحة فارغة بين المعلمة وحدتها). </li> </pre><li>أدخل القيود ، واحدة لكل سطر ؛ في مثالنا: <pre>X + Y < 20 X * Y > 35 (سيتم تجاهل الخطوط الفارغة) <p>المشغلين المتاحين هم: <ul> <li>"<span style="font-family:monospace">=</span>“(المساواة)</li> <li>”<span style="font-family:monospace"><</span>"(أقل من)</li> <li>"<span style="font-family:monospace">< = “(أقل أو يساوي)” > “</span>(أكبر من)” ></li> <li>=<span style="font-family:monospace">"</span>(أكبر أو متساوية)</li> <li>الف<span style="font-family:monospace">واصل الزمنية</span>: < نمط الامتداد =</li> <li>" عائلة الخط : monospace "> X = [1; 5]</span></pre> (مغلق) </li> </ul></p></li> <pre><span style="font-family:monospace">X =] 1; 5 [</span></pre> (مفتوح) <li>أدخل إذا رغبت في الحصول على ردود فعل لكل قيد. في مثالنا ، يمكن للمرء أن يدخل: <pre>موافق: X + Y < 20 | No, X + Y > = 20! حسنا: X * Y > 35 | لا ، X + Y < = 35! </pre> </li> <li>إذا تم التحقق من “عرض نتيجة الحساب” ، فإن ردود الفعل تعرض تقييما عدديا لكل من القيود. يتم عرض هذا فقط إذا كانت ردود الفعل لهذا القيد غير فارغة. <br /> إذا تم التحقق من “فقط للحسابات” ، فلن يتم عرض هذا للقيود غير المحسوبة (مثل <span style="font-family:monospace">X > 5</span>) ، من أجل عدم إعطاء الجواب للمتعلم. </li> <li>يحدد خيار “حساب الصف” ما إذا كانت الإجابة الصحيحة جزئيًا تنتج جزءًا من الصف ، أو الصف الفارغ. </li> </ul>';
$string['pluginname_link'] = 'سؤال/نوع/متعدد الجنسيات';
$string['pluginnamesummary'] = 'يسمح بإنشاء سؤال قد تكون إجاباته الصحيحة كثيرة ، تحكمها المعادلات أو التفاوتات.';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي متعدد الجنسيات بتخزين أي بيانات شخصية.';
$string['qtypeoptions'] = 'خيارات محددة لنوع السؤال متعدد الجنسيات';
$string['usecolorforfeedback'] = 'استخدام اللون لكل ردود فعل القيد';
