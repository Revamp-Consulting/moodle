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

$string['addgroup'] = 'إضافة مجموعة';
$string['alwaysshowdefinition'] = 'السماح للمستخدمين لمعاينة قائمة الاختيار المستخدمة في الوحدة النمطية (وإلا لن تصبح قائمة التحقق مرئية إلا بعد الدرجات)';
$string['backtoediting'] = 'العودة إلى التحرير';
$string['checked'] = 'تم التحقق';
$string['checkitem'] = 'وضع علامة على الرصيد الكامل لـ “{$a}”';
$string['checklist'] = 'القائمة المرجعية';
$string['checklistmapping'] = 'نقاط إلى قواعد تعيين الدرجات';
$string['checklistmappingexplained'] = 'الحد الأدنى من <b>النقاط الممكنة لهذه القائمة المرجعية هو {$a->minscore} نقطة</b> وسيتم تحويلها إلى الحد الأدنى للدرجة المتاحة في هذه الوحدة (وهو صفر ما لم يتم استخدام المقياس). سيتم تحويل الحد الأقصى <b>للنقاط {$a->maxscore}</b> إلى الحد الأقصى للدرجة. سيتم تحويل الدرجات<br /> المتوسطة على التوالي وتقريب إلى أقرب درجة متاحة. <br /> إذا تم استخدام مقياس بدلاً من درجة ، سيتم تحويل النتيجة إلى عناصر المقياس كما لو كانت أعداد صحيحة متتالية.';
$string['checklistoptions'] = 'خيارات القائمة المرجعية';
$string['checkliststatus'] = 'حالة القائمة المرجعية الحالية';
$string['confirmdeletegroup'] = 'هل تريد بالتأكيد حذف هذه المجموعة ؟';
$string['confirmdeleteitem'] = 'هل تريد بالتأكيد حذف هذا العنصر ؟';
$string['definechecklist'] = 'تعريف القائمة المرجعية';
$string['description'] = 'وصف';
$string['enablegroupremarks'] = 'السماح للصف بإضافة ملاحظات نصية لكل مجموعة قائمة مرجعية';
$string['enableitemremarks'] = 'السماح للصف بإضافة ملاحظات نصية لكل عنصر من عناصر قائمة التحقق';
$string['err_definitionmax'] = 'لا يمكن أن يكون تعريف العنصر أكثر من 255 حرفًا';
$string['err_descriptionmax'] = 'وصف المجموعة لا يمكن أن يكون أكثر من 255 حرفا';
$string['err_nodefinition'] = 'تعريف العنصر لا يمكن أن يكون فارغًا';
$string['err_nodescription'] = 'وصف المجموعة لا يمكن أن يكون فارغًا';
$string['err_nogroups'] = 'يجب أن تحتوي القائمة المرجعية على مجموعة واحدة على الأقل';
$string['err_scoreformat'] = 'عدد النقاط لكل عنصر يجب أن يكون رقمًا صالحًا غير سالب';
$string['err_scoremax'] = 'يجب ألا يكون عدد النقاط لكل عنصر أكبر من 1000';
$string['err_totalscore'] = 'يجب أن يكون الحد الأقصى لعدد النقاط الممكنة عند تصنيفها حسب القائمة المرجعية أكثر من الصفر';
$string['gradingof'] = '{$a} الدرجات';
$string['groupadditem'] = 'إضافة عنصر';
$string['groupdelete'] = 'حذف مجموعة';
$string['groupdescription'] = 'وصف المجموعة';
$string['groupempty'] = 'انقر لتحرير المجموعة';
$string['groupfeedback'] = 'تعليقات المجموعة ل “{$a}”';
$string['groupmovedown'] = 'تحركوا للأسفل';
$string['groupmoveup'] = 'تحركوا للأعلى';
$string['grouppoints'] = 'نقاط المجموعة';
$string['groupremark'] = 'ملاحظة المجموعة ل “{$a}”';
$string['itemdefinition'] = 'تعريف البند';
$string['itemdelete'] = 'حذف العنصر';
$string['itemempty'] = 'انقر لتحرير العنصر';
$string['itemfeedback'] = 'ردود الفعل ل “{$a}”';
$string['itemremark'] = 'ملاحظة البند ل “{$a}”';
$string['itemscore'] = 'نقاط البند';
$string['name'] = 'اسم';
$string['needregrademessage'] = 'تم تغيير تعريف القائمة المرجعية بعد أن تم تصنيف هذا الطالب. لا يمكن للطالب رؤية هذه القائمة حتى تقوم بمراجعة القائمة وتحديث الصف.';
$string['overallpoints'] = 'النقاط الإجمالية';
$string['pluginname'] = 'القائمة المرجعية';
$string['previewchecklist'] = 'معاينة القائمة المرجعية';
$string['regrademessage1'] = 'أنت على وشك حفظ التغييرات على قائمة مرجعية تم استخدامها بالفعل للتصنيف. يرجى بيان ما إذا كانت الدرجات الحالية بحاجة إلى مراجعة. إذا قمت بتعيين هذا ، فسيتم إخفاء قائمة التحقق من الطلاب حتى يتم إعادة تصنيف عناصرهم.';
$string['regrademessage5'] = 'أنت على وشك حفظ تغييرات كبيرة على قائمة مرجعية تم استخدامها بالفعل للتصنيف. ستكون قيمة gradebook دون تغيير ، ولكن سيتم إخفاء قائمة الاختيار من الطلاب حتى يتم إعادة تصنيف البنود الخاصة بهم.';
$string['regradeoption0'] = 'لا تضع علامة لإعادة التصنيف';
$string['regradeoption1'] = 'وضع علامة لإعادة التصنيف';
$string['restoredfromdraft'] = 'ملاحظة: لم يتم حفظ المحاولة الأخيرة لصنف هذا الشخص بشكل صحيح لذلك تمت استعادة الدرجات المسودة. إذا كنت ترغب في إلغاء هذه التغييرات ، استخدم الزر \'CancelRPHTQ @testthistranslatequote .com أدناه.';
$string['save'] = 'أنقذ';
$string['savechecklist'] = 'حفظ قائمة الاختيار وجعلها جاهزة';
$string['savechecklistdraft'] = 'حفظ كمسودة';
$string['scorepostfix'] = '{$a} نقطة';
$string['showitempointseval'] = 'عرض النقاط لكل عنصر أثناء التقييم';
$string['showitempointstudent'] = 'عرض النقاط لكل عنصر إلى تلك التي يجري تصنيفها';
$string['showremarksstudent'] = 'إظهار كل الملاحظات لتلك التي يجري تصنيفها';
$string['unchecked'] = 'غير محدد';
