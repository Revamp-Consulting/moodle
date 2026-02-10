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

$string['accuracy'] = 'دقة';
$string['allindicators'] = 'جميع المؤشرات';
$string['analysablenotused'] = '{$a->analysableid} قابل للتحليل غير مستخدم: {$a->errors}';
$string['analysablenotvalidfortarget'] = '{$a->analysableid} قابل للتحليل غير صالح لهذا الهدف: {$a->result}';
$string['analysingsitedata'] = 'تحليل الموقع';
$string['bettercli'] = 'Models\' التقييم والتنفيذ هي عمليات ثقيلة ، فمن الأفضل لتشغيلها من خلال واجهة سطر الأوامر';
$string['cantguessenddate'] = 'Can\'t تخمين تاريخ الانتهاء';
$string['cantguessstartdate'] = 'Can\'t تخمين تاريخ البدء';
$string['clienablemodel'] = 'يمكنك تمكين النموذج من خلال تحديد طريقة تقسيم الوقت حسب معرفه ، لاحظ أنه يمكنك أيضًا تمكينه لاحقًا باستخدام واجهة الويب (\'noneRPHTQ @testthistranslatequote .com للخروج)';
$string['coursenotyetfinished'] = 'لم يتم الانتهاء من الدورة بعد';
$string['coursenotyetstarted'] = 'لم تبدأ الدورة بعد';
$string['coursetoolong'] = 'مدة أكثر من 1 سنة';
$string['disabledmodel'] = 'عذرا ، تم تعطيل هذا النموذج من قبل المسؤول';
$string['editmodel'] = 'تعديل النموذج {$a}';
$string['edittrainedwarning'] = 'وقد تم تدريب هذا النموذج بالفعل ، لاحظ أن تغيير مؤشراته أو طريقة تقسيم الوقت الخاص به سيؤدي إلى حذف توقعاته السابقة والبدء في توليد مؤشرات جديدة';
$string['enabled'] = 'ممكّن';
$string['enabledtimesplittings'] = 'طرق تقسيم الوقت';
$string['enabledtimesplittings_help'] = 'طريقة تقسيم الوقت يقسم مدة الدورة في أجزاء ، سيتم تشغيل محرك التنبؤات في نهاية هذه الأجزاء. من المستحسن أن تقوم فقط بتمكين طرق تقسيم الوقت التي قد تكون مهتمة باستخدامها ؛ سوف تتكرر عملية التقييم من خلال كل منهم ، وبالتالي فإن طرق تقسيم الوقت أكثر للذهاب من خلال أبطأ عملية التقييم ستكون.';
$string['erroralreadypredict'] = 'تم استخدام ملف {$a} بالفعل للتنبؤ';
$string['errorcantenablenotimesplitting'] = 'تحتاج إلى تحديد طريقة تقسيم الوقت قبل تمكين النموذج';
$string['errordisabledmodel'] = 'تم تعطيل نموذج {$a} ولا يمكن استخدامها للتنبؤ';
$string['errorinvalidindicator'] = 'مؤشر {$a} غير صالح';
$string['errorinvalidtimesplitting'] = 'تقسيم الوقت غير صالح ، يرجى التأكد من إضافة فئة مؤهلة تماما اسم الفئة';
$string['errornoenabledandtrainedmodels'] = 'لا توجد نماذج ممكنة ومدربة للتنبؤ';
$string['errornoenabledmodels'] = 'لا توجد نماذج ممكّنة للتدريب';
$string['errornoindicators'] = 'هذا النموذج ليس لديه أي مؤشر';
$string['errornopredictresults'] = 'لم يتم إرجاع أي نتائج من معالج التوقعات ، تحقق من محتويات دليل الإخراج لمزيد من المعلومات';
$string['errornoroles'] = 'لم يتم تعريف أدوار الطالب أو المعلم ، قم بتعريفها في صفحة إعدادات البرنامج المساعد الإلهام.';
$string['errornorunrecord'] = 'Couldn\'t حدد موقع سجل التشغيل الحالي في قاعدة البيانات';
$string['errornotarget'] = 'هذا النموذج ليس لديه أي هدف';
$string['errornotimesplittings'] = 'هذا النموذج ليس لديه أي طريقة تقسيم الوقت';
$string['errornottrainedmodel'] = 'لم يتم تدريب نموذج {$a} بعد';
$string['errorpredictionformat'] = 'تنسيق حسابات التنبؤ الخاطئ';
$string['errorpredictionnotfound'] = 'لم يتم العثور على التنبؤ';
$string['errorpredictionsprocessor'] = 'خطأ في معالج التوقعات: {$a}';
$string['errorpredictwrongformat'] = 'لا يمكن فك تشفير عودة المعالج التنبؤات: “{$a}”';
$string['errorprocessornotready'] = 'معالج التنبؤات المحددة غير جاهز: {$a}';
$string['errorsamplenotavailable'] = 'العينة المتوقعة غير متوفرة بعد الآن';
$string['errorunexistingtimesplitting'] = 'طريقة تقسيم الوقت المحدد غير متوفرة';
$string['errorunknownaction'] = 'إجراء غير معروف';
$string['evaluate'] = 'تقييم';
$string['evaluatemodel'] = 'نموذج التقييم';
$string['evaluationinbatches'] = 'يتم حساب محتويات الموقع وتخزينها على دفعات ، أثناء التقييم يمكنك إيقاف العملية في أي لحظة ، في المرة التالية التي تقوم بتشغيلها سوف تستمر من النقطة التي أوقفتها.';
$string['eventactionclicked'] = 'تم النقر فوق إجراء التنبؤ';
$string['executemodel'] = 'ينفذ';
$string['executingmodel'] = 'نموذج التدريب وحساب التنبؤات';
$string['executionresults'] = 'النتائج باستخدام {$a->name} تقسيم مدة الدورة';
$string['executionresultscli'] = 'النتائج باستخدام {$a->name} (معرف: {$a->id}) تقسيم مدة الدورة';
$string['extrainfo'] = 'معلومات';
$string['generalerror'] = 'خطأ في التقييم رمز الحالة {$a}';
$string['goodmodel'] = 'هذا نموذج جيد ويمكن استخدامه للتنبؤ وتمكينه وتنفيذه لبدء الحصول على التنبؤات.';
$string['indicator:accessesafterend'] = 'الوصول بعد تاريخ الانتهاء';
$string['indicator:accessesbeforestart'] = 'الوصول قبل تاريخ البدء';
$string['indicator:anywrite'] = 'أي إجراء للكتابة';
$string['indicator:cognitivedepthassign'] = 'التعيين المعرفي';
$string['indicator:cognitivedepthbook'] = 'الكتاب المعرفي';
$string['indicator:cognitivedepthchat'] = 'الدردشة المعرفية';
$string['indicator:cognitivedepthchoice'] = 'الاختيار المعرفي';
$string['indicator:cognitivedepthdata'] = 'قاعدة البيانات المعرفية';
$string['indicator:cognitivedepthfeedback'] = 'ردود الفعل المعرفية';
$string['indicator:cognitivedepthfolder'] = 'المجلد المعرفي';
$string['indicator:cognitivedepthforum'] = 'المنتدى المعرفي';
$string['indicator:cognitivedepthglossary'] = 'معجم المعرفي';
$string['indicator:cognitivedepthimscp'] = 'المحتوى IMS packages\' المعرفي';
$string['indicator:cognitivedepthlabel'] = 'التسمية المعرفية';
$string['indicator:cognitivedepthlesson'] = 'الدرس المعرفي';
$string['indicator:cognitivedepthlti'] = 'LTI المعرفية';
$string['indicator:cognitivedepthpage'] = 'الصفحة المعرفية';
$string['indicator:cognitivedepthquiz'] = 'اختبار المعرفي';
$string['indicator:cognitivedepthresource'] = 'الملف المعرفي';
$string['indicator:cognitivedepthscorm'] = 'SCORM المعرفية';
$string['indicator:cognitivedepthsurvey'] = 'المسح المعرفي';
$string['indicator:cognitivedepthurl'] = 'URL المعرفي';
$string['indicator:cognitivedepthwiki'] = 'ويكي المعرفي';
$string['indicator:cognitivedepthworkshop'] = 'ورشة عمل المعرفية';
$string['indicator:completeduserprofile'] = 'اكتمل ملف تعريف المستخدم';
$string['indicator:readactions'] = 'قيمة الإجراءات للقراءة';
$string['indicators'] = 'المؤشرات';
$string['indicator:socialbreadthassign'] = 'الانتداب الاجتماعي';
$string['indicator:socialbreadthbook'] = 'كتاب اجتماعي';
$string['indicator:socialbreadthchat'] = 'الدردشة الاجتماعية';
$string['indicator:socialbreadthchoice'] = 'الاختيار الاجتماعي';
$string['indicator:socialbreadthdata'] = 'قاعدة البيانات الاجتماعية';
$string['indicator:socialbreadthfeedback'] = 'ردود الفعل الاجتماعية';
$string['indicator:socialbreadthfolder'] = 'مجلد اجتماعي';
$string['indicator:socialbreadthforum'] = 'المنتدى الاجتماعي';
$string['indicator:socialbreadthglossary'] = 'مسرد اجتماعي';
$string['indicator:socialbreadthimscp'] = 'IMS المحتوى الاجتماعي packages\'';
$string['indicator:socialbreadthlabel'] = 'التسمية الاجتماعية';
$string['indicator:socialbreadthlesson'] = 'الدرس الاجتماعي';
$string['indicator:socialbreadthlti'] = 'LTI الاجتماعية';
$string['indicator:socialbreadthpage'] = 'الصفحة الاجتماعية';
$string['indicator:socialbreadthquiz'] = 'مسابقة اجتماعية';
$string['indicator:socialbreadthresource'] = 'ملف اجتماعي';
$string['indicator:socialbreadthscorm'] = 'SCORM الاجتماعية';
$string['indicator:socialbreadthsurvey'] = 'المسح الاجتماعي';
$string['indicator:socialbreadthurl'] = 'عنوان URL الاجتماعي';
$string['indicator:socialbreadthwiki'] = 'ويكي الاجتماعية';
$string['indicator:socialbreadthworkshop'] = 'ورشة عمل اجتماعية';
$string['indicator:userforumstracking'] = 'المستخدم يتتبع المنتديات';
$string['info'] = 'معلومات';
$string['insightinfo'] = '{$a->insightname} - {$a->contextname}';
$string['insightinfomessage'] = 'هناك بعض الأفكار التي قد تجدها مفيدة ، تحقق من {$a}';
$string['insightmessagesubject'] = 'نظرة جديدة ل "{$a->contextname} “: {$a->insightname}';
$string['insights'] = 'رؤى';
$string['inspire:listinsights'] = 'قائمة رؤى';
$string['inspire:managemodels'] = 'إدارة الطرازات';
$string['inspiremodels'] = 'نماذج ملهمة';
$string['invalidanalysablefortimesplitting'] = 'لا يمكن تحليلها باستخدام طريقة تقسيم الوقت {$a}';
$string['invalidtimesplitting'] = 'نموذج مع معرف {$a} يحتاج إلى طريقة تقسيم الوقت قبل أن يمكن استخدامها لتدريب';
$string['labelstudentdropoutno'] = 'غير معرضين للخطر';
$string['labelstudentdropoutyes'] = 'طالب معرض لخطر الانقطاع عن الدراسة';
$string['loginfo'] = 'تسجيل معلومات إضافية';
$string['lowaccuracy'] = 'دقة النموذج منخفضة';
$string['messageprovider:insights'] = 'الرؤى الناتجة عن نماذج التنبؤ';
$string['modeloutputdir'] = 'دليل مخرجات النماذج';
$string['modeloutputdirinfo'] = 'الدليل حيث تقوم معالجات التنبؤ بتخزين كافة معلومات التقييم.';
$string['modelresults'] = 'نتائج {$a}';
$string['modelslist'] = 'قائمة النماذج';
$string['modeltimesplitting'] = 'تقسيم الوقت';
$string['nocompletiondetection'] = 'لا توجد طريقة متاحة للكشف عن إتمام الدورة (لا إكمال ولا كفاءات ولا اجتياز درجة الدورة)';
$string['nocourseactivity'] = 'لا يكفي نشاط الدورة بين بداية الدورة ونهايتها';
$string['nocourseendtime'] = 'الدورة ليس لديها وقت نهاية';
$string['nocourses'] = 'لا توجد دورات لتحليل';
$string['nocoursesections'] = 'لا توجد أقسام للدورات';
$string['nocoursestudents'] = 'لا يوجد طلاب';
$string['nodata'] = 'لا توجد بيانات متاحة';
$string['nodatatoevaluate'] = 'لا توجد بيانات لتقييم النموذج';
$string['nodatatopredict'] = 'لا توجد بيانات لاستخدامها للتنبؤات';
$string['nodatatotrain'] = 'لا توجد بيانات لاستخدامها كبيانات تدريب';
$string['nonewdata'] = 'لا توجد بيانات جديدة متاحة';
$string['nonewtimeranges'] = 'لا نطاقات زمنية جديدة ، لا شيء للتنبؤ به';
$string['nopredictionsyet'] = 'لا توجد توقعات متوفرة حتى الآن';
$string['notdefined'] = 'لم يتم تعريفه بعد';
$string['novaliddata'] = 'لا تتوفر بيانات صالحة';
$string['pluginname'] = 'إلهام';
$string['prediction'] = 'تنبؤ';
$string['predictiondetails'] = 'تفاصيل التنبؤ';
$string['predictionprocessfinished'] = 'انتهت عملية التنبؤ';
$string['predictionresults'] = 'نتائج التنبؤ';
$string['predictions'] = 'التنبؤات';
$string['predictionsprocessor'] = 'معالج التوقعات';
$string['predictionsprocessor_help'] = 'معالجات التنبؤ هي الخلفية التعلم الآلي التي تعالج مجموعات البيانات التي تم إنشاؤها عن طريق حساب مؤشرات وأهداف models\'.';
$string['predictmodels'] = 'توقع النماذج';
$string['predictorresultsin'] = 'تسجيل معلومات التنبؤ في دليل {$a}';
$string['processingsitecontents'] = 'معالجة محتويات الموقع';
$string['sameenddate'] = 'تاريخ النهاية الحالي جيد';
$string['samestartdate'] = 'تاريخ البدء الحالي جيد';
$string['selectotherinsights'] = 'حدد رؤى أخرى...';
$string['skippingcourse'] = 'تخطي الدورة: {$a}';
$string['studentroles'] = 'الأدوار الطلابية';
$string['subplugintype_predict'] = 'معالج التوقعات';
$string['subplugintype_predict_plural'] = 'معالجات التوقعات';
$string['successfullyanalysed'] = 'تحليل ناجح';
$string['target'] = 'هدف';
$string['target:coursedropout'] = 'الطلاب المعرضون لخطر الانقطاع عن الدراسة';
$string['target:coursedropoutinfo'] = 'هنا يمكنك العثور على قائمة الطلاب المعرضين لخطر التسرب.';
$string['teacherroles'] = 'أدوار المعلمين';
$string['timemodified'] = 'التعديل الأخير';
$string['timesplitting:deciles'] = 'العشرية';
$string['timesplitting:decilesaccum'] = 'الأعداد العشرية التراكمية';
$string['timesplittingmethod'] = 'طريقة تقسيم الوقت';
$string['timesplittingmethod_help'] = 'طريقة تقسيم الوقت يقسم مدة الدورة في أجزاء ، سيتم تشغيل محرك التنبؤات في نهاية هذه الأجزاء. من المستحسن أن تقوم فقط بتمكين طرق تقسيم الوقت التي قد تكون مهتمة باستخدامها ؛ سوف تتكرر عملية التقييم من خلال كل منهم ، وبالتالي فإن طرق تقسيم الوقت أكثر للذهاب من خلال أبطأ عملية التقييم ستكون.';
$string['timesplitting:nosplitting'] = 'لا وقت لتقسيم';
$string['timesplitting:quarters'] = 'أرباع';
$string['timesplitting:quartersaccum'] = 'ربع سنوية متراكمة';
$string['timesplitting:singlerange'] = 'مجموعة واحدة';
$string['timesplitting:weekly'] = 'اسبوعيا';
$string['timesplitting:weeklyaccum'] = 'تراكمي أسبوعي';
$string['trainingprocessfinished'] = 'انتهت عملية التدريب';
$string['trainingresults'] = 'نتائج التدريب';
$string['trainmodels'] = 'طرازات القطار';
$string['viewlog'] = 'خشبة';
$string['viewprediction'] = 'عرض تفاصيل التنبؤ';
$string['viewpredictions'] = 'عرض تنبؤات النموذج';
$string['weeksenddateautomaticallyset'] = 'يتم تعيين تاريخ النهاية تلقائيًا استنادًا إلى تاريخ البدء وعدد الأقسام';
$string['weeksenddatedefault'] = 'يتم احتساب تاريخ الانتهاء تلقائيا من تاريخ بدء الدورة';
