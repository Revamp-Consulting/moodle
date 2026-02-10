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
$string['allpredictions'] = 'جميع التنبؤات';
$string['analysingsitedata'] = 'تحليل الموقع';
$string['analyticmodels'] = 'نماذج التحليلات';
$string['bettercli'] = 'وقد ينطوي تقييم النماذج وتوليد التنبؤات على معالجة مكثفة. من المستحسن تشغيل هذه الإجراءات من سطر الأوامر.';
$string['cantguessenddate'] = 'Can\'t تخمين تاريخ الانتهاء';
$string['cantguessstartdate'] = 'Can\'t تخمين تاريخ البدء';
$string['clearmodelpredictions'] = 'هل أنت متأكد من أنك تريد مسح جميع التنبؤات “{$a}” ؟';
$string['clearpredictions'] = 'مسح التنبؤات';
$string['clienablemodel'] = 'يمكنك تمكين النموذج عن طريق تحديد طريقة تقسيم الوقت بواسطة معرفه. لاحظ أنه يمكنك أيضًا تمكينه لاحقًا باستخدام واجهة الويب (\'noneRPHTQ @testthistranslatequote .com للخروج).';
$string['clievaluationandpredictions'] = 'وتكرار المهمة المجدولة من خلال النماذج الممكّنة وتحصل على التنبؤات. يتم تعطيل تقييم النماذج عبر واجهة الويب. يمكنك السماح بتنفيذ هذه العمليات يدويًا عبر واجهة الويب عن طريق تعطيل إعداد تحليلات <a href="{$a}">\'onlycliRPHTQ @testthistranslatequote .com</a> .';
$string['clievaluationandpredictionsnoadmin'] = 'وتكرار المهمة المجدولة من خلال النماذج الممكّنة وتحصل على التنبؤات. يتم تعطيل تقييم النماذج عبر واجهة الويب. قد يتم تمكينه من قبل مسؤول الموقع.';
$string['disabled'] = 'معطل';
$string['editmodel'] = 'تعديل نموذج “{$a}”';
$string['edittrainedwarning'] = 'وقد تم تدريب هذا النموذج بالفعل. لاحظ أن تغيير مؤشراته أو طريقة تقسيم الوقت الخاصة به سيؤدي إلى حذف توقعاته السابقة والبدء في توليد تنبؤات جديدة.';
$string['enabled'] = 'ممكّن';
$string['errorcantenablenotimesplitting'] = 'تحتاج إلى تحديد طريقة تقسيم الوقت قبل تمكين النموذج';
$string['errornoenabledandtrainedmodels'] = 'لا توجد نماذج ممكنة ومدربة للتنبؤ بها.';
$string['errornoenabledmodels'] = 'لا توجد نماذج ممكّنة للتدريب.';
$string['errornoexport'] = 'يمكن تصدير النماذج المدربة فقط';
$string['errornostaticedit'] = 'لا يمكن تحرير النماذج المستندة إلى الافتراضات.';
$string['errornostaticevaluated'] = 'ولا يمكن تقييم النماذج القائمة على الافتراضات. فهي دائما صحيحة 100 ٪ وفقا لكيفية تعريفها.';
$string['errornostaticlog'] = 'لا يمكن تقييم النماذج المستندة إلى الافتراضات بسبب عدم وجود سجل أداء.';
$string['erroronlycli'] = 'التنفيذ مسموح به فقط عبر سطر الأوامر';
$string['errortrainingdataexport'] = 'تعذر تصدير بيانات التدريب النموذجية';
$string['evaluate'] = 'تقييم';
$string['evaluatemodel'] = 'نموذج التقييم';
$string['evaluationinbatches'] = 'يتم حساب محتويات الموقع وتخزينها على دفعات. ويمكن إيقاف عملية التقييم في أي وقت. في المرة التالية التي يتم تشغيلها ، وسوف تستمر من النقطة عندما تم إيقافه.';
$string['export'] = 'تصدير';
$string['exporttrainingdata'] = 'بيانات التدريب على التصدير';
$string['extrainfo'] = 'معلومات';
$string['generalerror'] = 'خطأ في التقييم رمز الحالة {$a}';
$string['getpredictions'] = 'الحصول على التنبؤات';
$string['getpredictionsresults'] = 'النتائج باستخدام {$a->name} تقسيم مدة الدورة';
$string['getpredictionsresultscli'] = 'النتائج باستخدام {$a->name} (معرف: {$a->id}) تقسيم مدة الدورة';
$string['goodmodel'] = 'هذا نموذج جيد لاستخدامه للحصول على التنبؤات ، وتمكينه من البدء في الحصول على التنبؤات.';
$string['indicators'] = 'المؤشرات';
$string['info'] = 'معلومات';
$string['insights'] = 'رؤى';
$string['invalidanalysables'] = 'عناصر موقع غير صالحة';
$string['invalidanalysablesinfo'] = 'تسرد هذه الصفحات عناصر هذا الموقع القابلة للتحليل التي لا يمكن استخدامها من قبل نموذج التنبؤ هذا. لا يمكن استخدام العناصر المدرجة لا لتدريب نموذج التنبؤ ولا يمكن لنموذج التنبؤ الحصول على تنبؤات بالنسبة لهم.';
$string['invalidanalysablestable'] = 'جدول العناصر القابلة لتحليل الموقع غير صالح';
$string['invalidprediction'] = 'غير صالح للحصول على التنبؤات';
$string['invalidtraining'] = 'غير صالح لتدريب النموذج';
$string['loginfo'] = 'تسجيل معلومات إضافية';
$string['modelid'] = 'معرف الطراز';
$string['modelinvalidanalysables'] = 'عناصر قابلة للتحليل غير صالحة لنموذج “{$a}”';
$string['modelresults'] = 'نتائج {$a}';
$string['modeltimesplitting'] = 'تقسيم الوقت';
$string['nextpage'] = 'الصفحة التالية';
$string['nodatatoevaluate'] = 'لا توجد بيانات لتقييم النموذج';
$string['nodatatopredict'] = 'لا توجد عناصر جديدة للحصول على توقعات';
$string['nodatatotrain'] = 'لا توجد بيانات جديدة يمكن استخدامها للتدريب';
$string['notdefined'] = 'لم يتم تعريفه بعد';
$string['pluginname'] = 'النماذج التحليلية';
$string['predictionprocessfinished'] = 'انتهت عملية التنبؤ';
$string['predictionresults'] = 'نتائج التنبؤ';
$string['predictmodels'] = 'توقع النماذج';
$string['predictorresultsin'] = 'تسجيل معلومات التنبؤ في دليل {$a}';
$string['previouspage'] = 'الصفحة السابقة';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي للنماذج التحليلية بتخزين أي بيانات شخصية.';
$string['sameenddate'] = 'تاريخ النهاية الحالي جيد';
$string['samestartdate'] = 'تاريخ البدء الحالي جيد';
$string['target'] = 'هدف';
$string['timesplittingnotdefined'] = 'لم يتم تعريف تقسيم الوقت.';
$string['timesplittingnotdefined_help'] = 'تحتاج إلى تحديد طريقة تقسيم الوقت قبل تمكين النموذج.';
$string['trainandpredictmodel'] = 'نموذج التدريب وحساب التنبؤات';
$string['trainingprocessfinished'] = 'انتهت عملية التدريب';
$string['trainingresults'] = 'نتائج التدريب';
$string['trainmodels'] = 'طرازات القطار';
$string['viewlog'] = 'خشبة';
$string['weeksenddateautomaticallyset'] = 'يتم تعيين تاريخ النهاية تلقائيًا استنادًا إلى تاريخ البدء وعدد الأقسام';
$string['weeksenddatedefault'] = 'يتم احتساب تاريخ الانتهاء تلقائيًا من تاريخ بدء الدورة.';
