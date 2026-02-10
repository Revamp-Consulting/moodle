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

$string['addmoreitems'] = 'الفراغات ل {no} المزيد من العلامات';
$string['alttext'] = 'نص البديل';
$string['answer'] = 'إجابة';
$string['bgimage'] = 'صورة خلفية';
$string['clearwrongparts'] = 'نقل علامات وضعت بشكل غير صحيح مرة أخرى إلى موضع البداية الافتراضي أسفل الصورة';
$string['coords'] = 'الإحداثيات';
$string['correctansweris'] = 'الإجابة الصحيحة هي: {$a}';
$string['draggableimage'] = 'صورة قابلة للسحب';
$string['draggableitem'] = 'عنصر قابل للسحب';
$string['draggableitemheader'] = 'البند القابل للسحب {$a}';
$string['draggableitemtype'] = 'نوع';
$string['draggableword'] = 'نص قابل للسحب';
$string['dropbackground'] = 'صورة خلفية لسحب علامات على';
$string['dropzone'] = 'منطقة الإسقاط {$a}';
$string['dropzoneheader'] = 'مناطق الإسقاط';
$string['dropzones'] = 'مناطق الإسقاط';
$string['dropzones_help'] = 'يمكن تعريف مناطق السقوط بالإحداثيات ، أو سحبها إلى الموضع في المعاينة أعلاه. أولا اختيار شكل (دائرة ، مستطيل أو مضلع) سيضيف شكل منطقة إسقاط جديدة إلى أعلى يسار المعاينة. قد يكون من المفيد تقليل قسم العلامات حتى تتمكن من رؤية المعاينة أثناء تحرير المناطق المسقطة. يبدأ تحرير الشكل بنقرة على الشكل في المعاينة لإظهار مقابض التحرير. يمكنك تحريك الشكل باستخدام مقبض المركز ، أو ضبط أبعاد shape\'s باستخدام مقابض قمة الرأس. بالنسبة للمضلعات فقط ، سيؤدي الضغط على زر التحكم (زر الأوامر على جهاز Mac) أثناء النقر على مقبض قمة الرأس إلى إضافة قمة جديدة إلى المضلع. يرجى الحفاظ على شكل مضلع بسيط قدر الإمكان ، دون عبور خطوط. للحصول على معلومات ، تستخدم الأشكال الثلاثة الإحداثيات بهذه الطريقة:<br /> * الدائرة: centre_x ، centre_y ؛ دائرة نصف قطرها على<br /> سبيل المثال: <code>80,100 ؛ 50<br /> </code>* المستطيل: top_اليسار_x ، top_اليسار_y ؛ العرض ، الارتفاع على<br /> سبيل المثال: <code>20,60 ؛ 80,40<br /> </code>* المضلع: x1 ، y1 ؛ x2 ، y2 ؛... ؛ xn ، yn على<br /> سبيل المثال: < code > 20,60 ؛ 100,60 ؛ 20,100</code> سيؤدي تحديد نص علامة إلى إضافة هذا النص إلى الشكل في المعاينة.';
$string['followingarewrong'] = 'تم وضع العلامات التالية في المنطقة الخطأ: {$a}.';
$string['followingarewrongandhighlighted'] = 'تم وضع العلامات التالية بشكل غير صحيح: {$a}. يتم عرض العلامة (العلامات) البارزة الآن مع الموضع الصحيح (المواقع). <br /> انقر على علامة لتسليط الضوء على المنطقة المسموح بها.';
$string['formerror_nobgimage'] = 'تحتاج إلى تحديد صورة لاستخدامها كخلفية لمنطقة السحب والإفلات.';
$string['formerror_noitemselected'] = 'لقد قمت بتحديد منطقة إسقاط ولكن لم تختر علامة يجب سحبها إلى المنطقة.';
$string['formerror_nosemicolons'] = 'لا توجد فاصلة منقوطة في سلسلة الإحداثيات الخاصة بك. يجب التعبير عن الإحداثيات الخاصة بك ل {$a->shape} كما - {$a->coordsstring}.';
$string['formerror_onlysometagsallowed'] = 'يُسمح فقط بعلامات “{$a}” في الملصق الخاص بعلامة.';
$string['formerror_onlyusewholepositivenumbers'] = 'يرجى استخدام أرقام موجبة كاملة فقط لتحديد إحداثيات x ، y و/أو عرض وارتفاع الأشكال. يجب التعبير عن الإحداثيات الخاصة بك ل {$a->shape} كما - {$a->coordsstring}.';
$string['formerror_polygonmusthaveatleastthreepoints'] = 'للحصول على شكل مضلع تحتاج إلى تحديد 3 نقاط على الأقل. يجب التعبير عن الإحداثيات الخاصة بك ل {$a->shape} كما - {$a->coordsstring}.';
$string['formerror_repeatedpoint'] = 'لقد أدخلت نفس الإحداثيات مرتين. يجب أن تكون كل نقطة فريدة من نوعها. يجب التعبير عن الإحداثيات الخاصة بك ل {$a->shape} كما - {$a->coordsstring}.';
$string['formerror_shapeoutsideboundsofbgimage'] = 'الشكل الذي قمت بتعريفه يخرج من حدود صورة الخلفية.';
$string['formerror_toomanysemicolons'] = 'هناك الكثير من الأجزاء المفصولة بفاصلة منقوطة للإحداثيات التي حددتها. يجب التعبير عن الإحداثيات الخاصة بك ل {$a->shape} كما - {$a->coordsstring}.';
$string['formerror_unrecognisedwidthheightpart'] = 'لا يمكن التعرف على العرض والارتفاع الذي حددته. يجب التعبير عن الإحداثيات الخاصة بك ل {$a->shape} كما - {$a->coordsstring}.';
$string['formerror_unrecognisedxypart'] = 'لا يمكن التعرف على الإحداثيات x ، y التي حددتها. يجب التعبير عن الإحداثيات الخاصة بك ل {$a->shape} كما - {$a->coordsstring}.';
$string['infinite'] = 'لانهائي';
$string['marker'] = 'علامة';
$string['marker_n'] = 'علامة {no}';
$string['markers'] = 'علامات';
$string['nolabel'] = 'لا يوجد نص تسمية';
$string['noofdrags'] = 'عدد';
$string['pleasedragatleastonemarker'] = 'إجابتك غير كاملة ؛ يجب وضع علامة واحدة على الأقل على الصورة.';
$string['pluginname'] = 'علامات السحب والإفلات';
$string['pluginnameadding'] = 'إضافة علامات السحب والإسقاط';
$string['pluginnameediting'] = 'تحرير علامات السحب والإفلات';
$string['pluginname_help'] = 'تتطلب علامات السحب والإفلات من المستجيب سحب تسميات نصية وإفلاتها في مناطق إسقاط محددة على صورة خلفية.';
$string['pluginname_link'] = 'سؤال/نوع/ddmarker';
$string['pluginnamesummary'] = 'يتم سحب علامات وإسقاط على صورة الخلفية.';
$string['previewareaheader'] = 'معاينة';
$string['previewareamessage'] = 'حدد ملف صورة خلفية ، أدخل تسميات نصية للعلامات وحدد مناطق الإسقاط على صورة الخلفية التي يجب سحبها إليها.';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي نوع السؤال بالسحب والإفلات بتخزين أي بيانات شخصية.';
$string['refresh'] = 'تحديث المعاينة';
$string['shape'] = 'شكل';
$string['shape_circle'] = 'دائرة';
$string['shape_circle_coords'] = 'x ، y ؛ r (حيث x ، y هي إحداثيات مركز الدائرة و r هو نصف القطر)';
$string['shape_circle_lowercase'] = 'دائرة';
$string['shape_polygon'] = 'مضلع';
$string['shape_polygon_coords'] = 'X1, Y1; X2, Y2; X3, Y3; X4, Y4... (حيث X1 ، y1 هي إحداثيات قمة الرأس الأولى ، X2 ، y2 هي إحداثيات الثانية الخ ليست هناك حاجة لتكرار الإحداثيات للقمة الأولى لإغلاق المضلع.)';
$string['shape_polygon_lowercase'] = 'مضلع';
$string['shape_rectangle'] = 'مستطيل';
$string['shape_rectangle_coords'] = 'x ، y ؛ w ، h (حيث x ، y هي إحداثيات الزاوية اليسرى العليا للمستطيل و w و h هي عرض وارتفاع المستطيل)';
$string['shape_rectangle_lowercase'] = 'مستطيل';
$string['showmisplaced'] = 'تسليط الضوء على مناطق الهبوط التي لم يتم إسقاط علامة الصحيح عليها';
$string['shuffleimages'] = 'المراوغة سحب العناصر في كل مرة يتم محاولة السؤال';
$string['stateincorrectlyplaced'] = 'الدولة التي يتم وضع علامات بشكل غير صحيح';
$string['summariseplace'] = '{$a->no} - {$a->text}';
$string['summariseplaceno'] = 'منطقة الإسقاط {$a}';
$string['ytop'] = 'قمة';
