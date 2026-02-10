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
$string['addnew'] = 'إضافة (+)';
$string['alwaysshowdefinition'] = 'السماح للمستخدمين لمعاينة المعيار القياسي (وإلا سيتم عرضه فقط بعد الدرجات)';
$string['backtoediting'] = 'العودة إلى التحرير';
$string['benchmarkfinal'] = 'النتيجة النهائية للطالب';
$string['benchmarkinfo'] = 'نتائج تحليلات التعلم';
$string['benchmarkinfonull'] = 'لا توجد نتائج من تحليلات التعلم';
$string['collaborationempty'] = 'نوع التعاون';
$string['collaborationochoice'] = 'يجب عليك اختيار نوع التعاون قبل إضافة وحدات!';
$string['collaborationtype'] = 'نوع:';
$string['collaborationtypeentries'] = 'المشاركات والمحادثات';
$string['collaborationtypefileadds'] = 'إرسال الملفات';
$string['collaborationtypeinteractions'] = 'تفاعل الناس';
$string['collaborationtypereplies'] = 'ردود المنتدى';
$string['confirmchangecriteriontype'] = 'هل أنت متأكد من أنك تريد تغيير نوع المعيار ؟ سيتم إعادة تعيين وحدات دورة المعيار الحالي.';
$string['confirmdeleteactivity'] = 'هل تريد بالتأكيد حذف هذا النشاط ؟';
$string['confirmdeleteassignment'] = 'هل تريد بالتأكيد حذف هذه المهمة ؟';
$string['confirmdeletecriterion'] = 'هل تريد بالتأكيد حذف هذا المعيار ؟';
$string['confirmdeletelevel'] = 'هل تريد بالتأكيد حذف هذا المستوى ؟';
$string['confirmdeleteresource'] = 'هل تريد بالتأكيد حذف هذا المورد ؟';
$string['coursemoduleempty'] = 'إضافة وحدة المقررات الدراسية';
$string['coursemoduleis'] = 'في:';
$string['criterion'] = 'معيار {$a}';
$string['criterionaddlevel'] = 'إضافة مستوى';
$string['criteriondelete'] = 'حذف المعيار';
$string['criterionduplicate'] = 'المعيار المكرر';
$string['criterionempty'] = 'انقر لتحرير المعيار';
$string['criterionmovedown'] = 'تحركوا للأسفل';
$string['criterionmoveup'] = 'تحركوا للأعلى';
$string['criterionoperatorequals'] = 'متساوي (=)';
$string['criterionoperatormorethan'] = 'أكثر من (> =)';
$string['criterionremark'] = 'ملاحظة بشأن المعيار {$a->description}: {$a->remark}';
$string['defineenrichedrubric'] = 'تعريف LA عنوان البريد';
$string['deleteactivity'] = 'حذف النشاط';
$string['deleteassignment'] = 'حذف التعيين';
$string['deleteresource'] = 'حذف المورد';
$string['description'] = 'وصف';
$string['enableremarks'] = 'السماح للصف بإضافة ملاحظات نصية لكل معيار';
$string['enrichedrubricinfo'] = 'قواعد الإثراء للمعايير الروبريك';
$string['enrichedrubricinfoexplained'] = 'سيتم حساب جميع المعايير المخصبة تلقائيا وسيتم اختيار المستوى من قبل النظام. عندما يحدث ذلك ، لا يمكن للمقيم تغيير التحديد. <br /> وفي حالة وجود خطأ منطقي في معايير التخصيب ، لن يختار النظام أي مستوى ، وبالتالي لن تدرج درجة معياري محددة في الرتبة ، وفقط في حالة تمكين التجاوز ، يمكن للمقيم أن يختار بنفسه. <br />';
$string['enrichedvalueempty'] = 'إضافة قيمة';
$string['enrichedvaluesuffixfiles'] = 'ملفات';
$string['enrichedvaluesuffixnothing'] = '<font color="red"><b>!!!</b></font>';
$string['enrichedvaluesuffixpercent'] = 'بالمائة';
$string['enrichedvaluesuffixpoints'] = '% نقطة';
$string['enrichedvaluesuffixstudents'] = 'شعب';
$string['enrichedvaluesuffixtimes'] = 'في';
$string['enrichment'] = 'إثراء';
$string['enrichment_help'] = 'شاهد البرنامج التعليمي التالي حول كيفية إنشاء معايير في التعلم تحليلات روبريك: <br /><br /><a target="_blank" href="https://www.youtube.com/watch?v=jCuNm463yTU">إنشاء معايير في التعلم تحليلات روبريك <br /><br /></a>';
$string['enrichmentoptions'] = 'خيارات المعايير المخصب';
$string['enrichshareconfirm'] = '<p style="text-align:center;color:red;font-weight:bold">تحذير! <b>التعلم تحليلات المخصب روبريك</b> المساعد يمكن استخدامها كقالب نموذج الدرجات المتقدمة ، فقط للدورة الحالية !</p> إذا المستخدمين الآخرين في موقع الويب الخاص بك استخدام هذا النموذج في أي دورة أخرى ، <b>فإنه لن يعمل كما هو</b>! سيبقى الهيكل الرئيسي rubric\'s سليما ، ولكن سيكون عليك استبدال جميع وحدات الدورات المضمنة بوحدات مماثلة من دورة الوجهة.';
$string['err_attention'] = '<p style="text-align:center;color:red;font-weight:bold">انتباه!</p>';
$string['err_collaborationhoice'] = 'لا يمكن اختيار وحدات الدردشة للتحقق من الملفات المقدمة أو ردود المنتدى.';
$string['err_collaborationtypeneedless'] = 'يجب تحديد حقل الكتابة فقط للتحقق من التعاون.';
$string['err_criterionmethod'] = 'يجب عليك اختيار المرجع العددي للمعيار المخصب.';
$string['err_criteriontypeid'] = 'يجب عليك اختيار مشغل للمعيار المخصب.';
$string['err_enrichedcriterionmissing'] = 'ويجب اختيار جميع معايير التخصيب ، أو عدم اختيارها.';
$string['err_enrichedmoduleselection'] = 'يجب أن تكون الوحدات المختارة من نفس نوع المعيار المخصب.';
$string['err_enrichedvalueformat'] = 'يجب أن يكون عدد قيم الاختيار لكل مستوى مخصب رقم صحيح غير سالب صالح.';
$string['err_enrichedvaluemissing'] = 'معايير المخصب ، يجب أن يكون القيم الاختيار على جميع المستويات.';
$string['err_mintwolevels'] = 'يجب أن يكون لكل معيار مستويين على الأقل.';
$string['err_missingcoursemodule'] = 'وحدة مفقودة!';
$string['err_missingcoursemodules'] = '<p style="text-align:center;color:red;font-weight:bold">تحذير! وحدة دورة واحدة على الأقل مفقودة من المعايير !</p> ربما تم حذف وحدة الدورة أو تم استيراد نموذج الدرجات هذا من دورة أخرى أو نسخة احتياطية أو نموذج مشترك. تحرير النموذج الحالي من أجل إعادة إثراء (أو لا) هذه المعايير. وإلا فإن <b>تقييم الطالب قد لا يكون ممكنا</b>!';
$string['err_missingcoursemodulesedit'] = '<p style="text-align:center;color:red;font-weight:bold">تحذير! وحدة دورة واحدة على الأقل مفقودة من المعايير !</p> يمكنك حذف هذه المعايير أو جعلها \'simpleRPHTQ @testthistranslatequote .com عن طريق إعادة تعيين حقول التخصيب أو إثرائها مرة أخرى. <b>إذا قمت don\'t بتحديث هذا النموذج وترك الأمر كما هو ، قد لا يكون تقييم الطالب ممكنا! </b>';
$string['err_missinglogstores'] = '<p><font color="red"><b>خطأ في نظام التسجيل! يمكن أن تعمل هذه الأداة فقط إذا تم تمكين السجلات <b>القياسية</b>و/أو <b>القديمة</b>.</b></font></p> لا يبدو أن أحدهم كذلك. يرجى الاتصال بمسؤول الموقع الخاص بك من أجل تفعيل أي من مخازن السجل السابقة ، إذا كنت ترغب في استخدام هذه الأداة. لمزيد من المعلومات راجع <a target="_blank" href="https://docs.moodle.org/35/en/Learning_Analytics_Enriched_Rubric">وثائق plugin\'s</a>.';
$string['err_nocriteria'] = 'يجب أن يحتوي Rubric على معيار واحد على الأقل.';
$string['err_nodefinition'] = 'لا يمكن أن يكون تعريف المستوى فارغًا.';
$string['err_nodescription'] = 'وصف المعيار لا يمكن أن يكون فارغًا.';
$string['err_novariations'] = 'لا يمكن أن يكون إجمالي الحد الأدنى للدرجة هو نفسه مع إجمالي الحد الأقصى للدرجة.';
$string['err_novariationspoints'] = 'مستويات المعيار لا يمكن أن يكون لها نفس عدد النقاط ، في نفس المعيار.';
$string['err_novariationsvalues'] = 'المعايير المخصبة ، يجب أن يكون قيم فحص مختلفة على جميع المستويات ، في نفس المعيار.';
$string['err_scoreformat'] = 'يجب أن يكون عدد النقاط لكل مستوى رقمًا صالحًا (إيجابي أو سلبي).';
$string['err_totalscore'] = 'يجب أن يكون الحد الأقصى لعدد النقاط الممكنة عند تصنيفها حسب المعيار أكثر من الصفر.';
$string['erubric'] = 'تحليل التعلم الإلكتروني';
$string['gradingof'] = '{$a} الدرجات';
$string['intercactionempty'] = 'نوع المعيار';
$string['level'] = 'الطابق {$a->definition} ، {$a->score} نقطة.';
$string['leveldefinition'] = 'تعريف المستوى {$a}';
$string['leveldelete'] = 'حذف المستوى {$a}';
$string['levelempty'] = 'انقر لتحرير المستوى';
$string['levelsgroup'] = 'مجموعة المستويات';
$string['lockzeropoints'] = 'حساب درجة على أساس معيار قياسي وجود درجة الحد الأدنى من 0 ، حتى لو كان doesn\'t';
$string['lockzeropoints_help'] = 'ينطبق هذا الإعداد فقط إذا كان مجموع الحد الأدنى لعدد النقاط من كل معيار أكبر من 0. إذا تم وضع علامة ، فإن الحد الأدنى الممكن تحقيقه للمعيار القياسي سيكون أكبر من 0. إذا تم إلغاء تحديد الحد الأدنى للدرجة الممكنة للمعيار القياسي سيتم تعيينها إلى الحد الأدنى للدرجة المتاحة للنشاط (وهو 0 ما لم يتم استخدام مقياس). <br /> لمزيد من المعلومات ، راجع وثائق plugin\'s حول <a target="_blank" href="https://docs.moodle.org/35/en/Learning_Analytics_Enriched_Rubric#Grade_calculation">حساب الصف</a>.';
$string['name'] = 'اسم';
$string['needregrademessage'] = 'تم تغيير تعريف روبريك المخصب بعد أن تم تصنيف هذا الطالب. لا يمكن للطالب رؤية هذا المعيار المخصب حتى تقوم بتحديث الصف الحالي.';
$string['operatorempty'] = 'اختر المشغل';
$string['overideenrichmentevaluation'] = 'تجاوز التقييم التلقائي للمعايير في حالة الخطأ المنطقي للتخصيب<br> <i>(إذا كان هناك خطأ منطقي للتخصيب ، فإن التقييم غير ممكن دون تجاوزه!) </i>';
$string['participationin'] = 'التحقق من:';
$string['participationis'] = 'هو:';
$string['participationon'] = 'ذات صلة ب:';
$string['pluginname'] = 'تحليل التعلم إثراء المعيار القياسي';
$string['previewerubric'] = 'معاينة LA الإلكترونية روبريك';
$string['privacy:metadata:fillings'] = 'جدول قاعدة البيانات الذي يخزن معلومات الدرجات والنتائج من تحليلات التعلم واستخراج البيانات.';
$string['privacy:metadata:fillings:criterionid'] = 'معرف المعيار من عنوان البريد الإلكتروني الذي تم استخدامه للتصنيف.';
$string['privacy:metadata:fillings:enrichedbenchmark'] = 'القيمة المرجعية للمعيار المخصب ، التي تم إنشاؤها من استخراج البيانات وتحليلات التعلم.';
$string['privacy:metadata:fillings:enrichedbenchmarkstudent'] = 'القيمة المرجعية للطالب ، التي تم إنشاؤها من تعدين البيانات وتحليلات التعلم.';
$string['privacy:metadata:fillings:enrichedbenchmarkstudents'] = 'القيمة المرجعية لجميع الطلاب المشاركين ، التي تم إنشاؤها من استخراج البيانات وتحليلات التعلم.';
$string['privacy:metadata:fillings:instanceid'] = 'معرف مثيل الدرجات لمحاولة الصف من صف معين باستخدام عنوان إلكتروني محدد.';
$string['privacy:metadata:fillings:levelid'] = 'معرف المستوى المحدد لمعيار البريد الإلكتروني.';
$string['privacy:metadata:fillings:remark'] = 'النص الملاحظة المقدمة من قبل الصف أثناء تقييم معيار البريد الإلكتروني.';
$string['referencetypeempty'] = 'واحد أو الكل';
$string['referencetypenumber'] = 'طالب';
$string['referencetypepercentage'] = 'الطلاب';
$string['regrademessage1'] = '<p style="text-align:center;color:red;font-weight:bold">تحذير! أنت على وشك حفظ التغييرات على معيار معزز تم استخدامه بالفعل للتصنيف .</p> يرجى بيان ما إذا كانت الدرجات الحالية بحاجة إلى مراجعة. إذا قمت بتعيين هذا ، فسيتم إخفاء المعيار المخصب من الطلاب حتى يتم إعادة تصنيف البند الخاص بهم.';
$string['regrademessage2'] = '<p style="text-align:center;color:red;font-weight:bold">تحذير! أنت على وشك حفظ تغييرات كبيرة على معيار معزز تم استخدامه بالفعل للتصنيف .</p> ستكون قيمة gradebook دون تغيير ، ولكن سيتم إخفاء المعيار المخصب من الطلاب حتى يتم إعادة تصنيف البند الخاص بهم.';
$string['regradeoption0'] = 'لا تضع علامة لإعادة التصنيف';
$string['regradeoption1'] = 'وضع علامة لإعادة التصنيف';
$string['restoredfromdraft'] = 'ملاحظة: لم يتم حفظ المحاولة الأخيرة لصنف هذا الشخص بشكل صحيح لذلك تمت استعادة الدرجات المسودة. إذا كنت ترغب في إلغاء هذه التغييرات ، استخدم الزر \'CancelRPHTQ @testthistranslatequote .com أدناه.';
$string['rubricmapping'] = 'نقاط إلى قواعد تعيين الدرجات';
$string['rubricmappingexplained'] = 'الحد الأدنى الممكن للدرجة لهذا المعيار المخصب هو <b>{$a->minscore} نقطة</b> وسيتم تحويلها إلى الحد الأدنى للدرجة المتاحة في نشاط الدرجات هذا (وهو صفر ما لم يتم استخدام المقياس). سيتم تحويل الحد الأقصى <b>للنقاط {$a->maxscore}</b> إلى الحد الأقصى للدرجة. سيتم تحويل الدرجات<br /> المتوسطة على التوالي وتقريب إلى أقرب درجة متاحة. <br /> إذا تم استخدام مقياس بدلاً من درجة ، سيتم تحويل النتيجة إلى عناصر المقياس كما لو كانت أعداد صحيحة متتالية. قد يتم تغيير حساب<br /><br />هذا الصف عن طريق تحرير النموذج ووضع علامة على المربع \'Calculate الصف استنادا إلى معيار قياسي وجود الحد الأدنى من درجة 0\'.';
$string['rubricnotcompleted'] = 'و ينبغي اختيار مستوى مناسب لكل معيار.';
$string['rubricoptions'] = 'خيارات المعيار القياسي';
$string['rubricstatus'] = 'الحالة الحالية لمعيار LA الإلكتروني';
$string['save'] = 'أنقذ';
$string['saverubric'] = 'حفظ معيار قياسي المخصب وجعلها جاهزة';
$string['saverubricdraft'] = 'حفظ كمسودة';
$string['scoreinputforlevel'] = 'تسجيل المدخلات لمستوى {$a}';
$string['scorepostfix'] = '{$a}points';
$string['selectcollaboration'] = 'التعاون';
$string['selectgrade'] = 'درجة';
$string['selectstudy'] = 'دراسة';
$string['showdescriptionstudent'] = 'عرض وصف المعيار القياسي لتلك التي يجري تصنيفها';
$string['showdescriptionteacher'] = 'عرض وصف المعيار القياسي أثناء التقييم';
$string['showenrichedbenchmarkstudent'] = 'عرض معيار الإثراء المحسوب على تلك التي يجري تصنيفها';
$string['showenrichedbenchmarkteacher'] = 'عرض معيار الإثراء المحسوب أثناء التقييم';
$string['showenrichedcriteriastudent'] = 'إظهار إثراء المعايير لتلك التي يجري تصنيفها';
$string['showenrichedcriteriateacher'] = 'إظهار إثراء المعايير أثناء التقييم';
$string['showenrichedvaluestudent'] = 'عرض نقاط فحص التخصيب لكل مستوى إلى تلك التي يتم تصنيفها';
$string['showenrichedvalueteacher'] = 'عرض نقاط فحص التخصيب لكل مستوى خلال التقييم';
$string['showremarksstudent'] = 'إظهار الملاحظات لتلك التي يجري تصنيفها';
$string['showscorestudent'] = 'عرض النقاط لكل مستوى لتلك التي يجري تصنيفها';
$string['showscoreteacher'] = 'عرض النقاط لكل مستوى أثناء التقييم';
$string['sortlevelsasc'] = 'ترتيب ترتيب المستويات:';
$string['sortlevelsasc0'] = 'تنازلي حسب عدد النقاط';
$string['sortlevelsasc1'] = 'تصاعدي حسب عدد النقاط';
$string['studentbenchmarkinfo'] = 'معيار الطالب';
$string['studentsbenchmarkinfo'] = 'معيار الطلاب';
$string['timestampenrichmentend'] = 'يتم إجراء حسابات التخصيب حتى تاريخ التقديم (إذا تم تمكين ذلك)';
$string['timestampenrichmentstart'] = 'يتم إجراء حسابات التخصيب من التاريخ المتاح للمهمة (إذا تم تمكينها)';
$string['zerolevelsabsent'] = 'تحذير: الحد الأدنى من النتيجة الممكنة لهذا المعيار ليس صفرًا (0). وهذا يمكن أن يؤدي إلى درجات غير متوقعة للنشاط. لتجنب ذلك ، يجب أن يكون لكل معيار مستوى مع صفر (0) نقطة. <br> قد يتم تجاهل هذا التحذير إذا تم استخدام مقياس للتصنيف ، والمستويات الدنيا في المعيار القياسي تتوافق مع القيمة الدنيا للمقياس.';
