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

$string['absenthintpenaltyfactor'] = 'عامل جزاء لتلميحات خطأ رمزية غائبة';
$string['absenthintpenaltyfactor_help'] = 'للحصول على التلميحات ، والكشف عن نص رمزي ، الخطأ الرمزي الغائب هو حالة خاصة. أخطاء أخرى تعني أن الطالب حاول على الأقل كتابة أي شيء قريب من هذا الرمز في أي مكان ردا على ذلك ، ولكن الرمز المميز الغائب يعني أنه لا يكتبه على الإطلاق. لذلك لهذه تلميحات خطأ معينة سوف تكشف عن مزيد من المعلومات. العامل يسمح لك لزيادة عقوبة لمثل هذه التلميحات. إذا تجاوزت العقوبة الناتجة 1 ، سيتم تعطيل التلميح.';
$string['absentmistakemessage'] = '{$a} مفقود';
$string['absentmistakeweight'] = 'عقوبة لرمز مفقود';
$string['absentmistakeweight_help'] = 'عقوبة لكل رمز مفقود في استجابة student\'s ، إذا كان عدد الأخطاء لا يتجاوز الحد الأقصى لنسبة الخطأ.';
$string['addedmistakemessage'] = 'هناك اضافية “{$a}”';
$string['addedmistakemessage_notexist'] = '{$a} لا ينبغي أن يكون ردا';
$string['addedmistakeweight'] = 'عقوبة لرمز إضافي';
$string['addedmistakeweight_help'] = 'عقوبة لكل رمز إضافي في استجابة student\'s ، إذا كان عدد الأخطاء لا يتجاوز الحد الأقصى للنسبة الخطأ.';
$string['allowinvalidsyntaxanswers'] = 'ما إذا كان بناء الجملة غير صالح مسموح به في الإجابات';
$string['allowinvalidsyntaxanswers_help'] = 'الشيكات والتقارير إذا كان لديك بناء جملة غير صالح في إجاباتك. يطبق فقط إذا تم استخدام تحليل تغطية الشجرة.';
$string['analyzersaredisabled'] = 'يجب تمكين تحليل تسلسل الرمز المميز أو التحليل المطبعي ، أو كليهما';
$string['analyzersrequirevalidsyntaxtree'] = 'تحليل التعدادات يتطلب أن تكون الإجابة صحيحة من الناحية التركيبية. لديك خطأ في إجابتك بالقرب من: <br /> {$a}';
$string['and'] = 'وـ';
$string['answersinstruct'] = 'أدخل إجابة صحيحة أو أكثر. عند محاولة حفظ الأسئلة ، سيتم ترميز الإجابات باستخدام قواعد اللغة المختارة وسيتم منحك خيار لإدخال أوصاف لكل رمز مميز. يتم استخدام وصف الرمز المميز بدلاً من النص المميز في رسائل الخطأ وتلميحات لعدم الكشف عن القيمة الفعلية للطالب للرمز المميز. إذا تركت الوصف فارغًا ، فسيتم استخدام قيمة الرمز المميز بدلاً من ذلك. ولكن يجب عليك إدخال العدد الصحيح من السلاسل الفارغة كأوصاف للتأكد من don\'t فقط نسيان إدخال الأوصاف عند إضافة إجابة جديدة.';
$string['caseno'] = 'لا ، القضية غير مهمة';
$string['casesensitive'] = 'حساسية الحالة';
$string['caseyes'] = 'نعم ، القضية مهمة';
$string['clanguagemulticharliteral'] = 'هناك عدة أحرف في الحرف الحرفي في {$a->linestart}: {$a->colstart}';
$string['correctwriting'] = 'الكتابة الصحيحة';
$string['enterlexemedescriptions'] = 'الرجاء إدخال أوصاف الرمز المميز';
$string['enum_analyzer'] = 'تحليل التعدادات';
$string['enum_analyzer_help'] = 'تحليل التعدادات يسمح بنقل بعض أجزاء الإجابة teacher\'s من أجل جعلها أكثر مرونة ، عند الاختبار ضد أوامر الطلاب. سيتم نقل الأجزاء ، فقط إذا سمح ذلك. في الوقت الحالي ، يتم دعم الأجزاء المتحركة فقط للغة C + +.';
$string['enumanalyzerisincompatiblewithlang'] = 'تحليل التعداد غير متوافق مع هذه اللغة. الرجاء استخدام لغة C + +';
$string['enumanalyzerrequiresequenceanalyzer'] = 'يتطلب تحليل التعداد تحليل تسلسل الرمز المميز ليتم تمكينه';
$string['enumeditoraddenumeration'] = 'إضافة تعداد';
$string['enumeditoranswer'] = 'الإجابة:';
$string['enumeditordetermineenumerations'] = 'تحديد التعدادات تلقائياً';
$string['enumeditorelements'] = 'العناصر:';
$string['enumeditorenumerations'] = 'التعدادات:';
$string['enumeditorremoveenumeration'] = 'إزالة التعداد';
$string['foundlexicalerrors'] = 'هناك أخطاء معجمية في إجابتك ، يرجى التفكير في إصلاح الأخطاء التالية:';
$string['foundmistake'] = 'هناك خطأ في ردكم:';
$string['foundmistakes'] = 'هناك أخطاء في ردكم:';
$string['foundsyntaxerrors'] = 'هناك أخطاء في بناء الجملة في إجابتك. يرجى النظر في إصلاح الأخطاء التالية:';
$string['hintgradeborder'] = 'الحد الأدنى للدرجة للإجابة على عرض الأخطاء';
$string['hintgradeborder_help'] = 'سيتم اعتبار الإجابات فقط مع درجة أكبر أو متساوية هذا الصف صحيحة وعرض الأخطاء والتلميحات. سيتم استخدام الإجابات مع الدرجات الدنيا فقط عند مطابقتها بالضبط. يمكنك استخدام إجابات مع الدرجة الدنيا لإعطاء ردود فعل خاصة لبعض الأخطاء.';
$string['hinting'] = 'خيارات التنميح';
$string['hinting_help'] = 'تتيح لك خيارات التلميح تعيين التوفر والعقوبات لمختلف التلميحات. لتعطيل أي نوع تلميح ، ما عليك سوى تعيين العقوبة فوق 1.';
$string['howtofixpic'] = 'كيفية إصلاح {$a} (صورة)';
$string['howtofixpichintpenalty'] = 'عقوبة ل “كيفية إصلاح” تلميح الصورة';
$string['howtofixpichintpenalty_help'] = 'يوضح تلميح الصورة “كيفية إصلاح” الطالب صورة تصور تصحيح الأخطاء المطبعية داخل الرمز المميز أو فاصل مفقود بين اثنين من الرموز المميزة. سيؤدي وضع عقوبة فوق 1 إلى تعطيل التلميح.';
$string['imageanswer'] = 'الإجابة الصحيحة:';
$string['imageresponse'] = 'ردكم:';
$string['langid'] = 'لغة الإجابة';
$string['langid_help'] = 'سيتم استخدام هذه اللغة لترميز الإجابات والردود على السؤال.';
$string['lexemedescriptions'] = 'أوصاف الرموز المميزة';
$string['lexical_analyzer'] = 'تحليل الخطأ المطبعي';
$string['lexical_analyzer_help'] = 'يفترض التحليل المطبعي, أن الطالب يمكن أن يكون أخطاء داخل الرموز. إيقاف تشغيله إذا كان أي أخطاء داخل lexemes يجب أن تعامل lexemes أخرى';
$string['lexicalanalyzerlistsettingdescription'] = 'يجب معالجة بعض lexemes بقواعد خاصة ، عند إجراء تصحيح الأخطاء المعجمية. قم بتعيين هذه القائمة ، إذا كانت بعض الرموز تتطلب ذلك.';
$string['lexicalanalyzerlistsettingname'] = 'قوائم الرموز لتحديد الأخطاء الخاصة ، عند تصحيح الأخطاء المعجمية يتم تنفيذها';
$string['lexical_analyzer_required_for_howtofixpic'] = 'مطلوب تحليل الخطأ المطبعي ل “كيفية إصلاح” تلميح الصورة';
$string['lexicalerrorthreshold'] = 'عتبة الخطأ المعجمي';
$string['lexicalerrorthreshold_help'] = 'A maximumDamerau-Levenshtein < a href = "http://en.wikipedia.org/wiki/Damerau%E2%80%93Levenshtein_distance"> المسافة بين</a> الكلمات الصحيحة وغير الصحيحة لكلمة غير صحيحة أن تعتبر خطأ مطبعي. أدخله كجزء من طول الكلمة الصحيحة.';
$string['lexicalerrorweight'] = 'عقوبة الخطأ المعجمي';
$string['lexicalerrorweight_help'] = 'عقوبة لكل خطأ معجمي في استجابة student\'s: خطأ مطبعي ، فاصل إضافي أو غائب الخ.';
$string['maxmistakepercentage'] = 'النسبة القصوى للأخطاء';
$string['maxmistakepercentage_help'] = 'الحد الأقصى المسموح به لعدد الأخطاء في استجابة student\'s كنسبة مئوية من عدد الرموز المميزة في الإجابة. إذا تجاوز عدد الأخطاء ذلك ، فسيتم اعتبار الإجابة غير متطابقة على الإطلاق.';
$string['maxorderscount'] = 'الحد الأقصى لعدد أوامر التعدادات لتحليل';
$string['maxorderscountlabel'] = 'الحد الأقصى لعدد أوامر التحليل';
$string['maxtemplcssettingdescription'] = 'عند البحث عن الأخطاء في ترتيب رمزي ، يستخدم البرنامج المساعد خوارزمية متكررة لتحديد جميع أطول لاحقة مشتركة. هذه الخوارزمية يمكن أن تولد الكثير من لاحقة مشتركة مؤقتة ، والتي يمكن أن تستهلك الوقت والذاكرة. في مثل هذه الحالات ، تقليل قيمة هذا الإعداد. لاحظ أنه إذا كانت القيمة منخفضة جدًا ، فيمكن إنشاء أخطاء غريبة.';
$string['maxtemplcssettingname'] = 'الحد الأقصى لعدد التسلسلات المشتركة المؤقتة';
$string['mistakentokens'] = 'الرموز الخاطئة';
$string['movedmistakemessage'] = '{$a} في غير محله';
$string['movedmistakemessagenodescription'] = '“{$a->value}” في {$a->line}: في غير محله';
$string['movedmistakeweight'] = 'عقوبة لرمز في غير محله';
$string['movedmistakeweight_help'] = 'عقوبة لكل رمز في غير محله في استجابة student\'s ، إذا كان عدد الأخطاء لا يتجاوز الحد الأقصى لنسبة الخطأ.';
$string['objectname'] = 'مسألة';
$string['parseerror'] = 'كل ما في الأمر هو أنه لا يمكن أن يكون هناك أي شيء في هذا الوقت.';
$string['pleaseenterananswer'] = 'الرجاء إدخال إجابة.';
$string['pluginname'] = 'الكتابة الصحيحة';
$string['pluginnameadding'] = 'إضافة سؤال كتابة صحيح';
$string['pluginnameediting'] = 'تحرير سؤال كتابة صحيح';
$string['pluginname_help'] = 'أدخل السؤال والإجابة الصحيحة (الإجابات). عند محاولة حفظ السؤال ، سيتم تقسيم الإجابة إلى أصغر أجزاء ذات مغزى من لغات selectet - <b>الرموز</b>. تحتاج إلى كتابة الدور النحوي لهذه الرموز ليتم عرضها في رسالة الخطأ. إذا تركت سلسلة الوصف فارغة ، فسيتم استخدام نص الرمز المميز في رسالة خطأ بدلاً من ذلك.';
$string['pluginname_link'] = 'سؤال/نوع/تصحيح';
$string['pluginnamesummary'] = 'نوع السؤال الذي يمكن أن يجد الأخطاء تلقائيًا في استجابة السلسلة ويدرجه بالعقوبات. وهو يدعم حاليا أخطاء تسلسل رمزية: العثور على الرموز في غير محلها ، غائبة وإضافية.';
$string['questioneditingheading'] = 'إعدادات تحرير الأسئلة';
$string['sequence_analyzer'] = 'تحليل تسلسل الرموز المميزة';
$string['sequence_analyzer_help'] = 'يفترض تحليل تسلسل الرموز المميزة أن ترتيب الرموز المميزة في الإجابة مهم. فإنه يمكن العثور على والإبلاغ عن الرموز في غير محلها للطالب. قم بإيقاف تشغيله إذا كان يمكن إعطاء الرموز المميزة من الإجابة الصحيحة من قبل الطالب بأي ترتيب.';
$string['syntax_analyzer'] = 'تحليل تغطية الشجرة';
$string['syntax_analyzer_help'] = 'يمكن استخدام تحليل تغطية الشجرة إذا كانت اللغة تدعم التحليل للحد من كمية الأخطاء ، كما هو موضح للطالب. لاحظ أنه لن يتم تشغيله ، إذا كانت اللغة لا تدعم التحليل';
$string['syntaxanalyzerisdisabled'] = 'تحليل تغطية الشجرة غير متوفر في الوقت الحالي. الرجاء تعيين هذا الإعداد ليتم تعطيله';
$string['syntaxanalyzerisincompatiblewithlang'] = 'يتطلب تحليل تغطية الشجرة لغة يمكن تحليلها. الرجاء محاولة لغة أخرى';
$string['syntaxanalyzerrequiresequenceanalyzer'] = 'يتطلب تحليل تغطية الشجرة تحليل تسلسل الرمز المميز ليتم تمكينه';
$string['tokens'] = 'الرموز المميزة';
$string['toobigfloatvalue'] = 'يجب ألا تكون هذه القيمة أكثر من {$a}';
$string['toosmallfloatvalue'] = 'يجب ألا تقل هذه القيمة عن {$a}';
$string['usesomething'] = 'استخدم {$a}';
$string['whatis'] = 'ما هو {$a}';
$string['whatishint'] = '{$a->tokendescr} هو “{$a->tokenvalue}”';
$string['whatishintpenalty'] = 'عقوبة ل “ما هو” تلميح';
$string['whatishintpenalty_help'] = 'يسمح تلميح “ما هو” للطالب برؤية قيمة رمزية بدلاً من الوصف في رسالة خطأ في السلوك التكيفي. سيؤدي وضع عقوبة فوق 1 إلى تعطيل التلميح.';
$string['wherepichint'] = 'حيث يجب أن يكون {$a} (صورة)';
$string['wherepichintpenalty'] = 'عقوبة “أين” صورة تلميح';
$string['wherepichintpenalty_help'] = '“أين” يظهر تلميح الصورة الطالب صورة عن مكان (بين ما الرموز ؟) رمزًا مفقودًا أو غير محله. يتم استخدام أوصاف الرموز عندما يكون ذلك ممكنا ، قيمة رمزية خلاف ذلك. سيؤدي وضع عقوبة فوق 1 إلى تعطيل التلميح.';
$string['wheretxtafter'] = 'يمكن وضع {$a->token} بعد {$a->after}';
$string['wheretxtbefore'] = 'يمكن وضع {$a->token} قبل {$a->before}';
$string['wheretxtbetween'] = 'يمكن وضع {$a->token} بين {$a->after} و';
$string['wheretxthint'] = 'حيث يجب أن يكون {$a}';
$string['wheretxthintpenalty'] = 'عقوبة لتلميح النص “حيث”';
$string['wheretxthintpenalty_help'] = 'يظهر تلميح النص “أين” الطالب رسالة نصية حول مكان (بين ما الرموز ؟) رمزًا مفقودًا أو غير محله. يتم استخدام أوصاف الرموز عندما يكون ذلك ممكنا ، قيمة رمزية خلاف ذلك. سيؤدي وضع عقوبة فوق 1 إلى تعطيل التلميح.';
$string['writelessdescriptions'] = 'كمية الموردة من الأوصاف هي أكثر من كمية الرموز';
$string['writemoredescriptions'] = 'الكمية الموردة من الأوصاف أقل من كمية الرموز المميزة';

// Text not changed
$string['err_expose_validator'] = '';  // Not Translated
$string['inthiscase'] = '';  // Not Translated
$string['inyouranswer'] = '';  // Not Translated
