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
$string['analyticmodels'] = 'النماذج التحليلية';
$string['bettercli'] = 'وقد ينطوي تقييم النماذج وتوليد التنبؤات على معالجة مكثفة. ينصح بتشغيل هذه الإجراءات عبر واجهة سطر الأوامر';
$string['cantguessenddate'] = 'Can\'t تخمين تاريخ الانتهاء';
$string['cantguessstartdate'] = 'Can\'t تخمين تاريخ البدء';
$string['clienablemodel'] = 'يمكنك تمكين النموذج من خلال تحديد طريقة تقسيم الوقت حسب معرفه ، لاحظ أنه يمكنك أيضًا تمكينه لاحقًا باستخدام واجهة الويب (\'noneRPHTQ @testthistranslatequote .com للخروج)';
$string['editmodel'] = 'تعديل نموذج “{$a}”';
$string['edittrainedwarning'] = 'وقد تم تدريب هذا النموذج بالفعل ، لاحظ أن تغيير مؤشراته أو طريقة تقسيم الوقت الخاص به سيؤدي إلى حذف توقعاته السابقة والبدء في توليد مؤشرات جديدة';
$string['enabled'] = 'ممكّن';
$string['errorcantenablenotimesplitting'] = 'تحتاج إلى تحديد طريقة تقسيم الوقت قبل تمكين النموذج';
$string['errornoenabledandtrainedmodels'] = 'لا توجد نماذج ممكنة ومدربة للتنبؤ';
$string['errornoenabledmodels'] = 'لا توجد نماذج ممكّنة للتدريب';
$string['errornostaticedit'] = 'نماذج على أساس الافتراضات لا يمكن تحريرها';
$string['errornostaticevaluated'] = 'لا يمكن تقييم النماذج القائمة على الافتراضات ، فهي دائما صحيحة 100 ٪ وفقا لكيفية تعريفها';
$string['errornostaticlog'] = 'لا يمكن تقييم النماذج القائمة على الافتراضات ، لا يوجد سجل بريفورمانس';
$string['evaluate'] = 'تقييم';
$string['evaluatemodel'] = 'نموذج التقييم';
$string['evaluationinbatches'] = 'يتم حساب محتويات الموقع وتخزينها على دفعات ، أثناء التقييم يمكنك إيقاف العملية في أي لحظة ، في المرة التالية التي تقوم بتشغيلها سوف تستمر من النقطة التي أوقفتها.';
$string['extrainfo'] = 'معلومات';
$string['generalerror'] = 'خطأ في التقييم رمز الحالة {$a}';
$string['getpredictions'] = 'الحصول على التنبؤات';
$string['getpredictionsresults'] = 'النتائج باستخدام {$a->name} تقسيم مدة الدورة';
$string['getpredictionsresultscli'] = 'النتائج باستخدام {$a->name} (معرف: {$a->id}) تقسيم مدة الدورة';
$string['goodmodel'] = 'هذا نموذج جيد ويمكن استخدامه للتنبؤ ، وتمكينه من البدء في الحصول على التنبؤات.';
$string['indicators'] = 'المؤشرات';
$string['info'] = 'معلومات';
$string['insights'] = 'رؤى';
$string['loginfo'] = 'تسجيل معلومات إضافية';
$string['modelresults'] = 'نتائج {$a}';
$string['modelslist'] = 'قائمة النماذج';
$string['modeltimesplitting'] = 'تقسيم الوقت';
$string['nodatatoevaluate'] = 'لا توجد بيانات لتقييم النموذج';
$string['nodatatopredict'] = 'لا توجد عناصر جديدة للحصول على توقعات';
$string['nodatatotrain'] = 'لا توجد بيانات جديدة يمكن استخدامها للتدريب';
$string['notdefined'] = 'لم يتم تعريفه بعد';
$string['pluginname'] = 'النماذج التحليلية';
$string['predictionprocessfinished'] = 'انتهت عملية التنبؤ';
$string['predictionresults'] = 'نتائج التنبؤ';
$string['predictmodels'] = 'توقع النماذج';
$string['predictorresultsin'] = 'تسجيل معلومات التنبؤ في دليل {$a}';
$string['sameenddate'] = 'تاريخ النهاية الحالي جيد';
$string['samestartdate'] = 'تاريخ البدء الحالي جيد';
$string['target'] = 'هدف';
$string['trainandpredictmodel'] = 'نموذج التدريب وحساب التنبؤات';
$string['trainingprocessfinished'] = 'انتهت عملية التدريب';
$string['trainingresults'] = 'نتائج التدريب';
$string['trainmodels'] = 'طرازات القطار';
$string['viewlog'] = 'خشبة';
$string['weeksenddateautomaticallyset'] = 'يتم تعيين تاريخ النهاية تلقائيًا استنادًا إلى تاريخ البدء وعدد الأقسام';
$string['weeksenddatedefault'] = 'يتم احتساب تاريخ الانتهاء تلقائيا من تاريخ بدء الدورة';

// Text not changed
