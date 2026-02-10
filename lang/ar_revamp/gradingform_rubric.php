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

$string['addcriterion'] = 'إضافة معيار';
$string['alwaysshowdefinition'] = 'السماح للمستخدمين لمعاينة المعيار القياسي (وإلا سيتم عرضه فقط بعد الدرجات)';
$string['backtoediting'] = 'العودة إلى التحرير';
$string['confirmdeletecriterion'] = 'هل تريد بالتأكيد حذف هذا المعيار ؟';
$string['confirmdeletelevel'] = 'هل تريد بالتأكيد حذف هذا المستوى ؟';
$string['criterion'] = 'معيار {$a}';
$string['criterionaddlevel'] = 'إضافة مستوى';
$string['criteriondelete'] = 'حذف المعيار';
$string['criterionduplicate'] = 'المعيار المكرر';
$string['criterionempty'] = 'انقر لتحرير المعيار';
$string['criterionmovedown'] = 'تحركوا للأسفل';
$string['criterionmoveup'] = 'تحركوا للأعلى';
$string['criterionremark'] = 'ملاحظة بشأن المعيار {$a->description}: {$a->remark}';
$string['definerubric'] = 'تعريف المعيار القياسي';
$string['description'] = 'وصف';
$string['enableremarks'] = 'السماح للصف بإضافة ملاحظات نصية لكل معيار';
$string['err_mintwolevels'] = 'يجب أن يكون لكل معيار مستويين على الأقل';
$string['err_nocriteria'] = 'يجب أن يحتوي المعيار الروبريك على معيار واحد على الأقل';
$string['err_nodefinition'] = 'لا يمكن أن يكون تعريف المستوى فارغًا';
$string['err_nodescription'] = 'وصف المعيار لا يمكن أن تكون فارغة';
$string['err_novariations'] = 'مستويات المعايير لا يمكن أن تكون كلها تستحق نفس العدد من النقاط';
$string['err_scoreformat'] = 'يجب أن يكون عدد النقاط لكل مستوى رقمًا صالحًا';
$string['err_totalscore'] = 'يجب أن يكون الحد الأقصى لعدد النقاط الممكنة عند تصنيفه حسب المعيار أكثر من الصفر';
$string['gradingof'] = '{$a} الدرجات';
$string['level'] = 'الطابق {$a->definition} ، {$a->score} نقطة.';
$string['leveldefinition'] = 'تعريف المستوى {$a}';
$string['leveldelete'] = 'حذف المستوى {$a}';
$string['levelempty'] = 'انقر لتحرير المستوى';
$string['levelsgroup'] = 'مجموعة المستويات';
$string['lockzeropoints'] = 'حساب الصف على أساس المعيار الذي يحتوي على درجة لا تقل عن 0';
$string['lockzeropoints_help'] = 'ينطبق هذا الإعداد فقط إذا كان مجموع الحد الأدنى لعدد النقاط لكل معيار أكبر من 0. إذا تم وضع علامة ، فإن الحد الأدنى الممكن تحقيقه للمعيار القياسي سيكون أكبر من 0. إذا تم إلغاء تحديد الحد الأدنى للدرجة الممكنة للمعيار القياسي سيتم تعيينها إلى الحد الأدنى للدرجة المتاحة للنشاط (وهو 0 ما لم يتم استخدام مقياس).';
$string['name'] = 'اسم';
$string['needregrademessage'] = 'تم تغيير تعريف المعيار بعد أن تم تصنيف هذا الطالب. لا يمكن للطالب رؤية هذا المعيار حتى تقوم بالتحقق من المعيار القياسي وتحديث الصف.';
$string['pluginname'] = 'سلم تقييم';
$string['previewrubric'] = 'معيار المعاينة';
$string['privacy:metadata:criterionid'] = 'معرف لمعيار معين يجري تصنيفه.';
$string['privacy:metadata:fillingssummary'] = 'يخزن معلومات حول الصف user\'s الذي تم إنشاؤه بواسطة المعيار القياسي.';
$string['privacy:metadata:instanceid'] = 'معرف يتعلق درجة في نشاط ما.';
$string['privacy:metadata:levelid'] = 'المستوى الذي تم الحصول عليه في المعيار.';
$string['privacy:metadata:remark'] = 'ملاحظات تتعلق بمعيار العنوان الذي يجري تقييمه.';
$string['regrademessage1'] = 'أنت على وشك حفظ التغييرات على معيار قياسي تم استخدامه بالفعل للتصنيف. يرجى بيان ما إذا كانت الدرجات الحالية بحاجة إلى مراجعة. إذا قمت بتعيين هذا ، فسيتم إخفاء المعيار من الطلاب حتى يتم إعادة تصنيف العنصر الخاص بهم.';
$string['regrademessage5'] = 'أنت على وشك حفظ تغييرات كبيرة على معيار قياسي تم استخدامه بالفعل للتصنيف. ستكون قيمة gradebook دون تغيير ، ولكن سيتم إخفاء المعيار من الطلاب حتى يتم إعادة تصنيف البند الخاص بهم.';
$string['regradeoption0'] = 'لا تضع علامة لإعادة التصنيف';
$string['regradeoption1'] = 'وضع علامة لإعادة التصنيف';
$string['restoredfromdraft'] = 'ملاحظة: لم يتم حفظ المحاولة الأخيرة لصنف هذا الشخص بشكل صحيح لذلك تمت استعادة الدرجات المسودة. إذا كنت ترغب في إلغاء هذه التغييرات ، استخدم الزر \'CancelRPHTQ @testthistranslatequote .com أدناه.';
$string['rubric'] = 'سلم تقييم';
$string['rubricmapping'] = 'نقاط إلى قواعد تعيين الدرجات';
$string['rubricmappingexplained'] = 'الحد الأدنى من النقاط الممكنة لهذا المعيار هو <b>{$a->minscore} نقطة</b>. سيتم تحويلها إلى الحد الأدنى للدرجة المتاحة للنشاط (وهو 0 ما لم يتم استخدام مقياس). سيتم تحويل الحد الأقصى <b>لنقاط {$a->maxscore}</b> إلى الحد الأقصى للدرجة. سيتم تحويل الدرجات المتوسطة على التوالي. إذا تم استخدام مقياس للتصنيف ، سيتم تقريب النتيجة وتحويلها إلى عناصر المقياس كما لو كانت أعداد صحيحة متتالية. قد يتم تغيير حساب هذا الصف عن طريق تحرير النموذج ووضع علامة على المربع \'Calculate الصف استنادا إلى معيار قياسي وجود الحد الأدنى من درجة 0\'.';
$string['rubricnotcompleted'] = 'يرجى اختيار شيء لكل معيار';
$string['rubricoptions'] = 'خيارات المعيار القياسي';
$string['rubricstatus'] = 'حالة المعيار القياسي الحالي';
$string['save'] = 'أنقذ';
$string['saverubric'] = 'حفظ معيار قياسي وجعلها جاهزة';
$string['saverubricdraft'] = 'الحفظ كمسودة';
$string['scoreinputforlevel'] = 'تسجيل المدخلات لمستوى {$a}';
$string['scorepostfix'] = '{$a}points';
$string['showdescriptionstudent'] = 'عرض وصف المعيار القياسي لتلك التي يجري تصنيفها';
$string['showdescriptionteacher'] = 'عرض وصف المعيار القياسي أثناء التقييم';
$string['showremarksstudent'] = 'إظهار الملاحظات لتلك التي يجري تصنيفها';
$string['showscorestudent'] = 'عرض النقاط لكل مستوى لتلك التي يجري تصنيفها';
$string['showscoreteacher'] = 'عرض النقاط لكل مستوى أثناء التقييم';
$string['sortlevelsasc'] = 'ترتيب ترتيب المستويات:';
$string['sortlevelsasc0'] = 'تنازلي حسب عدد النقاط';
$string['sortlevelsasc1'] = 'تصاعدي حسب عدد النقاط';
$string['zerolevelsabsent'] = 'تحذير: الحد الأدنى من النتيجة الممكنة لهذا المعيار ليس 0 ؛ وهذا يمكن أن يؤدي إلى درجات غير متوقعة للنشاط. لتجنب ذلك ، يجب أن يكون لكل معيار مستوى مع 0 نقطة. <br> قد يتم تجاهل هذا التحذير إذا تم استخدام مقياس للتصنيف ، والمستويات الدنيا في المعيار القياسي تتوافق مع القيمة الدنيا للمقياس.';

// Text not changed
