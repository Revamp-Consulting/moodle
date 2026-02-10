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

$string['abserror'] = 'خطأ مطلق';
$string['addmorepartsblanks'] = 'الفراغات لأجزاء أخرى {no}';
$string['algebraic_formula'] = 'صيغة جبرية';
$string['answer'] = 'الإجابة *';
$string['answercombinedunitmulti'] = 'الإجابة والوحدة لجزء {$a->part}';
$string['answercombinedunitsingle'] = 'الإجابة والوحدة';
$string['answercoordinatemulti'] = 'الإجابة عن جزء {$a->part} وتنسيق {$a->numanswer}';
$string['answercoordinatesingle'] = 'الإجابة عن الإحداثيات {$a->numanswer}';
$string['answer_help'] = '* * مطلوب * *. يجب أن تكون قائمة من الأرقام ، أو قائمة من السلاسل اعتمادا على نوع الإجابة المختار. عندما يكون هناك إجابة واحدة فقط ، يمكن إدخال رقم أو سلسلة مباشرة. يرجى ملاحظة أن عدد العناصر في القائمة يحدد عدد حقول الإجابة لهذا الجزء. </pre><pre class="prettyprint">123<br>[1 ، 0 ، 0 ، 1]<br>أ<br>[1 ، أ ، ب]<br>“إكسب (-أ ر)”<br>[“فس ر” ، "في ر - 0.5 أ ر ^ 2"]';
$string['answermark'] = 'علامة Part\'s *';
$string['answermark_help'] = '* * مطلوب * *. علامة الإجابة على هذا الجزء ، والتي يجب أن تكون رقمًا أكبر من 0. العلامة الافتراضية للسؤال بأكمله هي مجموع جميع علامات أجزائه. ملاحظة: إذا ترك حقل علامة part\'s هذا فارغًا ، فسيتم حذف الجزء عند حفظ السؤال.';
$string['answermulti'] = 'الإجابة عن جزء {$a->part}';
$string['answerno'] = 'الجزء {$a}';
$string['answersingle'] = 'إجابة';
$string['answertype'] = 'نوع الإجابة';
$string['answertype_help'] = 'هناك أربعة أنواع من الإجابات. عدد ، عدد الإجابات الرقمية والعددية صيغة يتطلب عددا أو قائمة من الأرقام كإجابة. تتطلب إجابات الصيغة الجبرية سلسلة أو قائمة من السلاسل كإجابة. ستفرض أنواع الإجابات المختلفة قيودًا مختلفة أثناء إدخال الإجابات ، لذا سيحتاج الطلاب إلى معرفة كيفية إدخالها. سيخبرهم التحقق من التنسيق في رمز السؤال أيضًا عند كتابتهم إذا كان هناك خطأ ما. يرجى قراءة الوثائق للحصول على التفاصيل.';
$string['answertype_link'] = 'https://docs.moodle.org/33/en/Formulas_question_page#Answer_type';
$string['answerunitmulti'] = 'الوحدة جزئيا {$a->part}';
$string['answerunitsingle'] = 'وحدة';
$string['checkvarshdr'] = 'التحقق من إنشاء مثيل للمتغيرات';
$string['choiceno'] = 'لا';
$string['choiceyes'] = 'نعم';
$string['commonsiunit'] = 'وحدة SI المشتركة';
$string['correctansweris'] = 'إجابة صحيحة محتملة هي: {$a}';
$string['correctfeedback'] = 'للحصول على أي استجابة صحيحة';
$string['correctfeedback_help'] = 'سيتم عرض هذه التعليقات للطلاب الذين يحصلون على الحد الأقصى للعلامة في هذا الجزء. ويمكن أن تشمل المتغيرات العالمية والمحلية التي سيتم استبدالها بقيمها';
$string['correctness'] = 'معيار التصنيف *';
$string['correctnessexpert'] = 'متخصص';
$string['correctness_help'] = '* * مطلوب * *. يمكنك اختيار إما خطأ نسبي أو خطأ مطلق مع نطاق الخطأ. لا يمكن استخدام الخطأ النسبي لنوع الإجابة الجبرية. للحصول على تعريف دقيق للخطأ النسبي والخطأ المطلق عندما يكون هناك أكثر من حقل إجابة واحد ، راجع الوثائق.';
$string['correctness_link'] = 'https://docs.moodle.org/33/en/Formulas:_Answers_and_marking#Manual_grading_criteria';
$string['correctnesssimple'] = 'بسيط';
$string['defaultanswermark'] = 'علامة part\'s الافتراضية';
$string['defaultanswermark_desc'] = 'علامة part\'s الافتراضية للأجزاء question\'s الجديدة';
$string['defaultanswertype'] = 'نوع الإجابة الافتراضي';
$string['defaultanswertype_desc'] = 'نوع الإجابة الافتراضي لأجزاء question\'s الجديدة';
$string['defaultcorrectness'] = 'معايير التصنيف الافتراضية';
$string['defaultcorrectness_desc'] = 'معايير التصنيف الافتراضية للأجزاء الجديدة question\'s';
$string['defaultunitpenalty'] = 'عقوبة الوحدة الافتراضية';
$string['defaultunitpenalty_desc'] = 'عقوبة افتراضية للوحدة الخاطئة (0-1)';
$string['error_algebraic_var'] = 'خطأ في بناء الجملة لتعريف المتغير الجبري.';
$string['error_answerbox_duplicate'] = 'يمكن استخدام كل عنصر نائب حقل الإجابة مرة واحدة فقط في جزء.';
$string['error_answer_missing'] = 'لم يتم تعريف أي إجابة.';
$string['error_answertype_mistmatch'] = 'عدم تطابق نوع الإجابة: يتطلب نوع الإجابة العددية رقمًا ونوع الإجابة الجبرية يتطلب سلسلة';
$string['error_criterion'] = 'يجب تقييم معيار الدرجات إلى رقم واحد.';
$string['error_eval_numerical'] = 'لا يمكن تقييم بعض التعبيرات عدديا.';
$string['error_fixed_range'] = 'خطأ في بناء الجملة من نطاق ثابت.';
$string['error_forbid_char'] = 'الصيغة أو التعبير يحتوي على أحرف محظورة أو المشغلين.';
$string['error_forloop'] = 'خطأ في بناء الجملة للحلقة.';
$string['error_forloop_expression'] = 'يجب أن يكون التعبير عن حلقة for قائمة.';
$string['error_forloop_var'] = 'يحتوي متغير الحلقة على بعض الأخطاء.';
$string['error_func_param'] = 'رقم خاطئ أو نوع خاطئ من المعلمات لوظيفة {$a} ()';
$string['error_mark'] = 'يجب أن تأخذ علامة الإجابة قيمة أكبر من 0.';
$string['error_no_answer'] = 'مطلوب إجابة واحدة على الأقل.';
$string['error_placeholder_format'] = 'تنسيق placeholder\'s خاطئ أو الأحرف المحظورة.';
$string['error_placeholder_main_duplicate'] = 'عنصر نائب مكرر في نص السؤال الرئيسي.';
$string['error_placeholder_missing'] = 'هذا العنصر النائب مفقود من نص السؤال الرئيسي.';
$string['error_placeholder_sub_duplicate'] = 'تم تعريف هذا العنصر النائب بالفعل في جزء آخر.';
$string['error_placeholder_too_long'] = 'يقتصر طول placeholder\'s على 40 حرفا.';
$string['error_randvars_set_size'] = 'يجب أن يكون عدد العناصر القابلة للتعميم في المجموعة أكبر من 1.';
$string['error_randvars_type'] = 'يجب أن يكون لجميع العناصر في المجموعة نفس النوع والحجم بالضبط.';
$string['error_rule'] = 'خطأ في تحليل القاعدة!';
$string['error_ruleid'] = 'لا توجد قاعدة من هذا القبيل في الملف مع المعترف/الاسم.';
$string['error_subexpression_empty'] = 'الضغط الفرعي فارغ.';
$string['error_syntax'] = 'خطأ في بناء الجملة.';
$string['error_unit'] = 'خطأ في تحليل الوحدة!';
$string['error_unitpenalty'] = 'يجب أن تكون العقوبة رقم بين 0 و 1.';
$string['error_validation_eval'] = 'حاول خطأ التقييم!';
$string['error_vars_array_index_nonnumeric'] = 'لا يمكن استخدام القيمة غير الرقمية كفهرس قائمة.';
$string['error_vars_array_index_out_of_range'] = 'قائمة فهرس خارج النطاق!!!';
$string['error_vars_array_size'] = 'يجب أن يكون حجم القائمة ضمن 1 إلى 1000.';
$string['error_vars_array_type'] = 'يجب أن يكون العنصر في نفس القائمة من نفس النوع ، إما الرقم أو السلسلة.';
$string['error_vars_array_unsubscriptable'] = 'المتغير غير قابل للاشتراك.';
$string['error_vars_bracket_mismatch'] = 'عدم تطابق القوس.';
$string['error_vars_end_separator'] = 'مفقود فاصل مهمة في النهاية.';
$string['error_vars_name'] = 'بناء جملة اسم المتغير غير صحيح.';
$string['error_vars_reserved'] = 'وظيفة {$a} () محجوزة ولا يمكن استخدامها كمتغير.';
$string['error_vars_string'] = 'خطأ! إما سلسلة بدون إغلاق اقتباس مزدوج ، أو استخدام حرف غير مقبول مثل \'.';
$string['error_vars_undefined'] = 'لم يتم تعريف المتغير \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com.';
$string['feedback'] = 'تعليقات عامة على الجزء';
$string['feedback_help'] = 'سيتم عرض هذا الجزء ردود الفعل لجميع الطلاب. ويمكن أن تشمل المتغيرات العالمية والمحلية التي سيتم استبدالها بقيمها';
$string['functiontakesatleasttwo'] = 'يجب أن تحتوي الدالة {$a} على وسيطتين على الأقل';
$string['functiontakesnoargs'] = 'وظيفة {$a} لا تأخذ أي حجج';
$string['functiontakesonearg'] = 'يجب أن تحتوي الدالة {$a} على وسيطة واحدة بالضبط';
$string['functiontakesoneortwoargs'] = 'وظيفة {$a} يجب أن يكون إما واحد أو اثنين من الحجج';
$string['functiontakestwoargs'] = 'وظيفة {$a} يجب أن يكون بالضبط اثنين من الحجج';
$string['globaloptions'] = '[عالمي] -';
$string['globalvarshdr'] = 'المتغيرات';
$string['illegalformulasyntax'] = 'صيغة غير قانونية تبدأ من \'RPHT 1@testthistranslate.com \\';
$string['incorrectfeedback'] = 'لأي استجابة غير صحيحة';
$string['incorrectfeedback_help'] = 'سيتم عرض هذه التعليقات للطلاب أن don\'t الحصول على أي علامة في هذا الجزء. ويمكن أن تشمل المتغيرات العالمية والمحلية التي سيتم استبدالها بقيمها';
$string['instantiate'] = 'انستانتيات';
$string['mainq'] = 'السؤال الرئيسي';
$string['modelanswer'] = 'الإجابة النموذجية';
$string['none'] = 'لا شيء';
$string['number'] = 'عدد';
$string['number_unit'] = 'العدد والوحدة';
$string['numdataset'] = 'عدد مجموعة البيانات';
$string['numeric'] = 'رقمي';
$string['numerical_formula'] = 'الصيغة العددية';
$string['numerical_formula_unit'] = 'الصيغة والوحدة العددية';
$string['numeric_unit'] = 'الأرقام والوحدة';
$string['otherrule'] = 'قواعد أخرى';
$string['otherrule_help'] = 'هنا يمكن للمؤلف question\' تحديد قواعد تحويل إضافية للوحدات الأساسية المقبولة الأخرى. راجع وثائق الاستخدامات المتقدمة.';
$string['partiallycorrectfeedback'] = 'لأي استجابة صحيحة جزئيًا';
$string['partiallycorrectfeedback_help'] = 'سيتم عرض هذه التعليقات للطلاب أن don\'t الحصول على الحد الأقصى للعلامة في هذا الجزء. ويمكن أن تشمل المتغيرات العالمية والمحلية التي سيتم استبدالها بقيمها';
$string['placeholder'] = 'اسم العنصر النائب';
$string['placeholder_help'] = 'العنصر النائب هو المستخدم لتحديد الموقع في النص السؤال الرئيسي الذي سيتم استبداله بمحتوى الجزء. وهو عبارة عن سلسلة من الأحرف الأبجدية الرقمية مسبوقة بـ \' * * # * * \' ، مثل #1 ، #2a ، و 2 ، و 2 ، و 2 ، و 2 ، و 2 ، و 2.';
$string['pleaseputananswer'] = 'يرجى وضع إجابة في كل حقل إدخال.';
$string['pluginname'] = 'الصيغ';
$string['pluginnameadding'] = 'إضافة سؤال صيغ';
$string['pluginnameediting'] = 'تحرير سؤال صيغ';
$string['pluginname_help'] = 'للبدء في استخدام هذا السؤال ، يرجى قراءة البرنامج <a href="https://docs.moodle.org/33/en/Formulas_question_tutorial">التعليمي سؤال الفورمولا</a>. للحصول على الأسئلة المحتملة ، يرجى الاطلاع <a href="https://docs.moodle.org/33/en/Formulas_question_type#Examples">على أمثلة</a>. للحصول على الخيارات في نموذج التحرير أدناه ، يرجى قراءة <a href="https://docs.moodle.org/33/en/Formulas:_Question_page">صفحة الأسئلة الصيغة</a> للحصول على الوثائق الكاملة ، يرجى قراءة <a href="https://docs.moodle.org/33/en/Formulas_question_type">الوثائق</a>';
$string['pluginname_link'] = 'سؤال/نوع/صيغ';
$string['pluginnamesummary'] = 'نوع السؤال مع قيم عشوائية وإجابات متعددة يمكن وضع حقول الإجابة في أي مكان حتى نتمكن من إنشاء أسئلة تنطوي على هياكل مختلفة مثل المتجهات ومتعدد الحدود والمصفوفة. ميزات أخرى مثل فحص الوحدة والأسئلة أجزاء متعددة هي أيضا متكاملة بإحكام وسهلة الاستخدام.';
$string['postunit'] = 'وحدة';
$string['postunit_help'] = 'يمكنك تحديد الوحدة هنا. تم تصميم هذا النوع من الأسئلة خصيصا لوحدة SI ، لذلك تمثل مساحة فارغة \'productRPHTQ @testthistranslatequote .com من \'base و <tt> ^ </tt> يستخدم للأس. أيضا ، <tt> / </tt> يمكن استخدامها لمعكوس الأس. يتم التعامل مع أي التقليب للوحدة الأساسية نفسها. يطلب من الطلاب استخدام نفس صيغة الإدخال. على سبيل المثال ،</pre><pre class="prettyprint">1 م<br>0.1 م ^ 2<br>20 م ثانية ^ (-1)<br>400 كجم م/ث<br>100 كيلوواط';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد نوع السؤال Formulas بتخزين أي بيانات شخصية.';
$string['qtextpreview'] = 'المعاينة باستخدام مجموعة البيانات';
$string['questiontext'] = 'نص السؤال';
$string['questiontext_help'] = 'بالإضافة إلى نص السؤال العادي ، يمكنك أيضًا استخدام المتغيرات العامة والمواضع النائبة هنا. سيتم استبدال المتغيرات العالمية بقيمها وسيتم استبدال العناصر النائبة بأجزاء. مثال بسيط مع المتغيرات <tt> A و B و C </tt> و العناصر النائبة <tt> #1 و #2 </tt> و: <pre class="prettyprint">ما هي نتيجة RPHT1@testthistranslate.com + RPHT2@testthistranslate.com ؟ <br>{ #1}<br>ما هي نتيجة {A} - RPHT4@testthistranslate.com ؟ <br>{ #2}<br>ما هي نتيجة {C} / {B} ؟ </pre><br>{ #3}';
$string['relerror'] = 'خطأ نسبي';
$string['renew'] = 'تحديث';
$string['ruleid'] = 'قواعد التحويل الأساسية';
$string['ruleid_help'] = 'يحتوي نوع السؤال هذا على نظام تحويل وحدة مدمجة وله قواعد تحويل أساسية. القاعدة الأساسية هي قواعد “وحدة SI المشتركة” التي ستحول الوحدات القياسية مثل وحدة الطول ، على سبيل المثال ، كم ، م ، سم و مم. هذا الخيار ليس له أي تأثير إذا لم يتم استخدام وحدة.';
$string['settingusepopup'] = 'استخدام تلميحات الأدوات';
$string['settingusepopup_desc'] = 'عرض الإجابة الصحيحة وردود الفعل في تلميح الأدوات';
$string['subqoptions'] = 'خيارات إضافية';
$string['subqtext'] = 'Part\'s النص';
$string['subqtext_help'] = 'يمكن تحديد حقول نص الجزء والإجابة هنا. العناصر النائبة التي يمكن استخدامها لتحديد أماكن حقول الإجابة هي: <pre class="prettyprint">{_0}<br>{_1}<br>{_2}<br>... </pre> <br>{_u} <tt> {_0} ، {_1} ، {_2} </tt> هي حقول الإدخال للإحداثيات و <tt> {_u} </tt> هو حقل الإدخال للوحدة. يتم إلحاق كافة الحقول المفقودة تلقائيًا في نهاية النص part\'s. الحالة الخاصة هي أنه إذا تم تحديد <tt> {_0} ، {_u} </tt> على التوالي ، وهناك تنسيق ووحدة واحدة فقط ، أي <tt> {_0} {_u} </tt> ، فسيتم دمجها في حقل إجابة إدخال طويل واحد لكل من الإجابة والوحدة.';
$string['unit'] = 'وحدة';
$string['unitpenalty'] = 'خصم للوحدة الخاطئة (0-1) *';
$string['unitpenalty_help'] = 'يحدد هذا الخيار العلامة التي تريد معاقبة الطالب على وحدة خاطئة. يأخذ قيمة بين 0 إلى 1. إذا استغرق الأمر قيمة 1 ، يجب أن تكون الوحدة والإجابة صحيحة في نفس الوقت من أجل الحصول على علامة. هذه هي الوحدة ويتم التعامل مع الإجابة ككيان واحد. من ناحية أخرى ، إذا استغرق الأمر قيمة 0 ، يمكن للطلاب الحصول على علامة كاملة للإجابة الصحيحة فقط ، فلن يكون لكل سلسلة عشوائية أي تأثير في نهاية الإجابة. لذلك ، يوصى باستخدام القيمة 1 عندما لا تحتوي الإجابة على وحدة مرتبطة.';
$string['unsupportedformulafunction'] = 'وظيفة {$a} غير معتمدة';
$string['vars1'] = 'المتغيرات المحلية';
$string['vars1_help'] = 'يمكنك تحديد المتغيرات هنا بنفس الطريقة التي يتم بها تعريف المتغيرات العالمية على مستوى السؤال. يمكن استخدام المتغيرات المحددة هنا في الإجابة أو التعليقات part\'s ويقتصر نطاق رؤيتها على الجزء.';
$string['vars2'] = 'متغيرات الدرجات';
$string['vars2_help'] = 'جميع المتغيرات المحلية وردود student\'s يمكن استخدامها هنا. انظر الوثائق للاستخدامات المتقدمة.';
$string['vars2_link'] = 'https://docs.moodle.org/33/en/Formulas:_Answers_and_marking#Grading_variables';
$string['varsdata'] = 'مجموعة بيانات محوَّدة';
$string['varsglobal'] = 'المتغيرات العالمية';
$string['varsglobal_help'] = 'يمكن تحديد الصيغ هنا لمعالجة المتغيرات العشوائية التي تم إنشاؤها (جميع المتغيرات العشوائية متوفرة هنا). وترد قائمة كاملة من الوظائف الرياضية والمشغلين في الوثائق. </pre><pre class="prettyprint">أ = 1.11111 ؛<br>ب = إكسب (3) ؛<br>ج = أ + ب ؛<br>د = الخطيئة (1.5 * بي ()) + ج ؛<br>ه = الجولة (أ ، 0) ؛<br>و = [0<br>، 1 ، 2 ، 3] ؛ ز = [“صفر” ، “واحد” ، “اثنان” ، “ثلاثة”] ؛<br>المسافة = مربع (أ * أ + ب) ؛';
$string['varsglobal_link'] = 'https://docs.moodle.org/33/en/Formulas_question_page#Global_variables';
$string['varsrandom'] = 'متغيرات عشوائية';
$string['varsrandom_help'] = 'يتم إنشاء قيم عشوائية جديدة لهذه المتغيرات في بداية كل محاولة. ويمكن القيام به عن طريق تحديد مجموعة من العناصر للاختيار من بينها:</pre> <pre class="prettyprint">A = {1 ، 2 ، 3} ؛<br>C = {[1 ، -1] ، [2 ، -2] ، [3 ، -3]} ؛<br>E = {10:100:10 ، 100 ، 1000} ؛ يمكن أن تكون العناصر أرقام أو سلاسل أو قوائم منها. في بداية محاولة جديدة ، سيتم رسم عنصر واحد من المجموعة وتعيين للمتغير على اليسار. أيضا ، لمجموعة من الأرقام ، يمكنك استخدام تدوين النطاق مثل 10:100:10 (انظر المثال E أعلاه.). </p>';
$string['varsrandom_link'] = 'https://docs.moodle.org/33/en/Formulas_question_page#Random_variables';
$string['varsstatistics'] = 'إحصائيات';
$string['yougotnright'] = 'لقد أجبت بشكل صحيح على {$a->num} جزء (أجزاء) من هذا السؤال.';

// Text not changed
