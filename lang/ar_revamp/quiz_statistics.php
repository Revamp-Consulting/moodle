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

$string['actualresponse'] = 'الإجابة الفعلية';
$string['allattempts'] = 'كل المحاولات';
$string['allattemptsavg'] = 'العلامة المتوسطة لكل المحاولات';
$string['allattemptscount'] = 'العدد الكلي للمحاولات';
$string['analysisnameonly'] = '"{$a->name}"';
$string['analysisno'] = '({$a->number}) "{$a->name}"';
$string['analysisnovariant'] = '({$a->number}) "{$a->name}" تباين  {$a->variant}';
$string['analysisofresponses'] = 'تحليل الأجوبة';
$string['analysisofresponsesfor'] = 'تحليل الأجوبة من أجل {$a}.';
$string['analysisvariant'] = '"{$a->name}" تباين {$a->variant}';
$string['attempts'] = 'المحاولات';
$string['attemptsall'] = 'كل المحاولات';
$string['attemptsfirst'] = 'المحاولة الأولى';
$string['backtoquizreport'] = 'العودة إلى صفحة تقرير الإحصاءات الرئيسية';
$string['calculatefrom'] = 'حساب الإحصاءات من';
$string['calculatingallstats'] = 'حساب الإحصاءات الخاصة بالاختبار والأسئلة وتحليل بيانات الردود';
$string['cic'] = 'معامل الاتساق الداخلي (على العنوان {$a})';
$string['completestatsfilename'] = 'كومبليستاتس';
$string['count'] = 'عدد';
$string['counttryno'] = 'عد حاول {$a}';
$string['coursename'] = 'اسم المقرر';
$string['detailedanalysis'] = 'تحليل أكثر تفصيلاً للأجوبة على هذا السؤال';
$string['detailedanalysisforvariant'] = 'تحليل أكثر تفصيلا للردود على البديل {$a} من هذا السؤال';
$string['discrimination_index'] = 'مؤشر التمييز';
$string['discriminative_efficiency'] = 'الكفاءة التمييزية';
$string['downloadeverything'] = 'تحميل التقرير بالكامل بصيغة';
$string['duration'] = 'مفتوحة لـ';
$string['effective_weight'] = 'الوزن الفعال';
$string['errordeleting'] = 'خطأ في حذف سجلات {$a} القديمة.';
$string['errormedian'] = 'خطأ في جلب الوسيط';
$string['errorpowerquestions'] = 'خطأ في جلب البيانات لحساب التباين لدرجات الأسئلة';
$string['errorpowers'] = 'خطأ في جلب البيانات لحساب التباين لدرجات الاختبار';
$string['errorrandom'] = 'خطأ في الحصول على بيانات العنصر الفرعي';
$string['errorratio'] = 'معدل الأخطاء (من أجل {$a})';
$string['errorstatisticsquestions'] = 'خطأ في جلب البيانات لحساب إحصائيات درجات السؤال';
$string['facility'] = 'مؤشر المرفق';
$string['firstattempts'] = 'أول المحاولات';
$string['firstattemptsavg'] = 'متوسط الدرجات للمحاولة الأولى';
$string['firstattemptscount'] = 'عدد المحاولات الأولى الكاملة والمُصحَّحة';
$string['frequency'] = 'التكرار';
$string['highestattempts'] = 'أعلى محاولة تم تصحيحها';
$string['highestattemptsavg'] = 'متوسط درجة المحاولات ذات الدرجات الأعلى';
$string['intended_weight'] = 'الوزن المقصود';
$string['kurtosis'] = 'نتيجة تفكران توزيع (ل {$a})';
$string['lastattempts'] = 'المحاولة الأخيرة';
$string['lastattemptsavg'] = 'متوسط درجة المحاولات الأخيرة';
$string['lastcalculated'] = 'آخر حساب {$a->lastcalculated} قبل كانت هناك محاولات {$a->count} منذ ذلك الحين.';
$string['maximumfacility'] = 'الحد الأقصى للتسهيلات';
$string['median'] = 'الرتبة المتوسطة ({$a})';
$string['medianfacility'] = 'المرفق المتوسط';
$string['minimumfacility'] = 'الحد الأدنى للتسهيلات';
$string['modelresponse'] = 'استجابة النموذج';
$string['nameforvariant'] = 'البديل {$a->variant} من {$a->name}';
$string['negcovar'] = 'التباين السلبي للدرجة مع مجموع درجة المحاولة';
$string['negcovar_help'] = 'يختلف هذا الصف question\'s لهذه المجموعة من المحاولات على الاختبار بطريقة عكسية إلى درجة المحاولة الإجمالية. وهذا يعني أن درجة المحاولة الإجمالية تميل إلى أن تكون أقل من المتوسط عندما تكون درجة هذا السؤال أعلى من المتوسط والعكس بالعكس. لا يمكن حساب معادلتنا لوزن السؤال الفعال في هذه الحالة. حسابات وزن السؤال الفعال للأسئلة الأخرى في هذا الاختبار هي وزن السؤال الفعال لهذه الأسئلة إذا تم إعطاء الأسئلة المميزة ذات التباين السالب درجة قصوى من الصفر. إذا قمت بتحرير اختبار وإعطاء هذه الأسئلة (الأسئلة) مع التغاير السلبي درجة قصوى من الصفر ثم وزن السؤال الفعال لهذه الأسئلة سيكون صفرا ووزن السؤال الفعال الحقيقي للأسئلة الأخرى سيكون كما هو محسوب الآن.';
$string['nogradedattempts'] = 'لم يتم إجراء أية محاولات للإجابة على هذا الاختبار، أو أن  جميع المحاولات تحتوي على أسئلة التي تحتاج إلى التصحيح اليدوي.';
$string['nostudentsingroup'] = 'لا يوجد طلاب في هذه المجموعة حتى الآن';
$string['optiongrade'] = 'الائتمان الجزئي';
$string['partofquestion'] = 'جزء من السؤال';
$string['pluginname'] = 'إحصائيات';
$string['position'] = 'موقف';
$string['positions'] = 'الوظيفة (الوظائف)';
$string['privacy:metadata'] = 'على الرغم من أن البرنامج المساعد إحصائيات الاختبار يحتوي على جداول قاعدة البيانات ، والبيانات هي البيانات المجمعة ولا تصف indidi، al فريدة من نوعها.';
$string['questioninformation'] = 'معلومات السؤال';
$string['questionname'] = 'اسم السؤال';
$string['questionnumber'] = 'رقم السؤال';
$string['questionstatistics'] = 'إحصاءات السؤال';
$string['questionstatsfilename'] = 'احصائيات السؤال';
$string['questiontype'] = 'نوع السؤال';
$string['quizinformation'] = 'معلومات الاختبار';
$string['quizname'] = 'اسم الاختبار';
$string['quizoverallstatistics'] = 'الإحصائيات الشاملة للمسابقة';
$string['quizstructureanalysis'] = 'تحليل بنية الاختبار';
$string['random_guess_score'] = 'عشوائي تخمين النتيجة';
$string['rangebetween'] = '{$a->min} - {$a->max}';
$string['rangeofvalues'] = 'مجموعة من الإحصاءات لهذه الأسئلة';
$string['recalculatenow'] = 'إعادة حساب الدرجات الآن';
$string['reportsettings'] = 'إعدادات حساب الإحصائيات';
$string['response'] = 'الجواب';
$string['skewness'] = 'نقاط الانحراف التوزيع (ل {$a})';
$string['slotstructureanalysis'] = 'التحليل الهيكلي للسؤال رقم {$a}';
$string['standarddeviation'] = 'الانحراف المعياري (ل {$a})';
$string['standarddeviationq'] = 'الانحراف المعياري';
$string['standarderror'] = 'الخطأ المعياري ( ل {$a} )';
$string['statistics'] = 'الإحصاءات';
$string['statistics:componentname'] = 'تقرير إحصاءات الاختبار';
$string['statisticsreport'] = 'تقرير الإحصاءات';
$string['statisticsreportgraph'] = 'الإحصاءات المتعلقة بمواقع الأسئلة';
$string['statistics:view'] = 'عرض تقرير الإحصاءات';
$string['statsfor'] = 'إحصاءات الاختبار  (لـ{$a})';
$string['variant'] = 'تباين';
$string['viewanalysis'] = 'عرض التفاصيل';
$string['whichtries'] = 'تحليل الإجابات ل';
