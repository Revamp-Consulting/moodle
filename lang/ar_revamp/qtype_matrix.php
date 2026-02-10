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

$string['all'] = 'نقاط فرعية';
$string['allow_dnd_ui'] = 'السماح باستخدام واجهة المستخدم السحب والإسقاط';
$string['allow_dnd_ui_descr'] = 'إذا سمح بذلك ، سيكون للمدرسين إمكانية تمكين ميزة السحب والإفلات من أي أسئلة مصفوفة';
$string['cols_description'] = 'وصف';
$string['colsheader'] = 'أعمدة المصفوفة';
$string['colsheader_desc'] = '<p>سيتم استخدام النص القصير عندما it\'s الحاضر ، مع النص الأطول كتلميح الأدوات. ضع في<br />اعتبارك كيفية عرض هذا. </p> <p>يمكن للطلاب اختيار أعمدة متعددة أو مفردة لكل صف ، اعتمادًا على كيفية تكوين السؤال ، ويحصل كل صف على درجة ، محددة بواسطة إحدى طرق الدرجات. </p> <p>الصف النهائي للسؤال هو متوسط درجاتهم لكل صف من الصفوف مع استثناء نوع Kprime حيث يجب أن تكون جميع الإجابات صحيحة. </p>';
$string['cols_shorttext'] = 'الرد';
$string['false'] = 'خطأ';
$string['grademethod'] = 'طريقة تحديد النقاط';
$string['grademethod_help'] = '<ul> <li><b>Kprime</b>: يتلقى الطالب نقطة واحدة ، إذا كانت جميع الردود صحيحة ، نصف نقطة إذا كانت استجابة واحدة خاطئة وبقية الردود صحيحة ، ونقاط الصفر خلاف ذلك. <li><b>Kprime1/0</b>: يتلقى الطالب نقطة واحدة ، إذا كانت جميع الردود صحيحة ، ونقاط الصفر خلاف ذلك. <li><b>النقاط الفرعية</b>: يتم منح الطالب نقاط فرعية لكل استجابة صحيحة. </ul>';
$string['kany'] = 'Kprime (واحد على الأقل صحيح ، لا إجابة خاطئة)';
$string['kprime'] = 'كبريم1/0';
$string['matrixheader'] = 'مصفوفة الاستجابة';
$string['multipleallowed'] = 'السماح باستجابات متعددة لكل بيان الإجابة ؟';
$string['mustaddupto100'] = 'يجب أن يكون مجموع جميع الأوزان غير السالبة في كل صف 100 ٪';
$string['mustdefine1by1'] = 'يجب عليك تحديد مصفوفة 1 × 1 على الأقل ؛ مع إجابة قصيرة أو طويلة محددة لكل صف وعمود';
$string['oneanswerperrow'] = 'يجب عليك تقديم إجابة لكل صف';
$string['pluginname'] = 'كابرايم';
$string['pluginnameadding'] = 'إضافة سؤال Kprime';
$string['pluginnameediting'] = 'تحرير سؤال Kprime';
$string['pluginname_help'] = '<p>تتكون أسئلة Kprime من جذع البند وأربعة بيانات الإجابة المقابلة. لكل بيان إجابة يجب على الطلاب أن يقرروا ما إذا كان صحيحًا أم خاطئًا. </p>';
$string['pluginname_link'] = 'سؤال/نوع/مصفوفة';
$string['pluginnamesummary'] = 'وفي أسئلة Kprime, يتعين تصنيف أربعة بيانات من هذا القبيل بشكل صحيح على أنها “صحيحة” أو “خاطئة”.';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد Kprime/Matrix نوع السؤال بتخزين أي بيانات شخصية.';
$string['refresh_matrix'] = 'تحديث مصفوفة الاستجابة';
$string['rows_description'] = 'وصف';
$string['rows_feedback'] = 'تقييم';
$string['rowsheader'] = 'صفوف المصفوفة';
$string['rowsheader_desc'] = '<p>سيتم استخدام النص القصير عندما it\'s الحاضر ، مع النص الأطول كتلميح الأدوات. ضع في<br />اعتبارك كيف سيتم عرض هذا</p> <p>يمكن للطلاب اختيار أعمدة متعددة أو مفردة لكل صف ، اعتمادًا على كيفية تكوين السؤال ، ويتلقى كل صف درجة ، محددة بواسطة إحدى طرق الدرجات. </p> <p>الصف النهائي للسؤال هو متوسط درجاتهم لكل صف من الصفوف مع استثناء نوع Kprime حيث يجب أن تكون جميع الإجابات صحيحة. </p>';
$string['rows_shorttext'] = 'بيان الإجابة';
$string['show_non_kprime_gui'] = 'عرض واجهة المستخدم الرسومية للخيارات التي ليست بدقة kprime خيارات مصفوفة (أكثر من أربعة صفوف ، أكثر من اثنين من الأعمدة ، خيارات متعددة).';
$string['shuffleanswers'] = 'المراوغة بيانات الإجابة ؟';
$string['shuffleanswers_help'] = 'إذا تم تمكين ، يتم تغيير ترتيب عبارات الإجابة عشوائيا لكل محاولة ، شريطة تمكين “المراوغة داخل الأسئلة” في إعدادات النشاط أيضًا.';
$string['true'] = 'صحيح';
$string['use_dnd_ui'] = 'استخدام السحب والإسقاط ؟';
$string['weightednomultiple'] = 'من المنطقي أن تختار الدرجات المرجحة مع إجابات متعددة غير مسموح بها';

// Text not changed
