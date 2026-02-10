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

$string['actualresponse'] = 'الرد الفعلي';
$string['allattempts'] = 'كل المحاولات';
$string['allattemptsavg'] = 'متوسط درجة جميع النتائج';
$string['allattemptscount'] = 'العدد الإجمالي للنتائج المصنَّفة الكاملة';
$string['allgroups'] = 'إحصائيات لجميع مجموعات مسابقة دون اتصال';
$string['analysisofresponses'] = 'تحليل الردود';
$string['analysisofresponsesfor'] = 'تحليل الردود على العنوان التالي: {$a}.';
$string['attempts'] = 'محاولات';
$string['attemptsall'] = 'كل المحاولات';
$string['attemptsfirst'] = 'المحاولة الأولى';
$string['backtoquestionsandanswers'] = 'العودة إلى صفحة تقرير الإحصاءات الرئيسية.';
$string['bestgrade'] = 'أعلى درجة تم تحقيقها';
$string['calculatefrom'] = 'حساب الإحصاءات من';
$string['cic'] = 'معامل الاتساق الداخلي';
$string['completestatsfilename'] = 'كومبليستاتس';
$string['correct'] = 'تم الإجابة بشكل صحيح';
$string['count'] = 'عد';
$string['coursename'] = 'اسم الدورة';
$string['detailedanalysis'] = 'تحليل أكثر تفصيلا للردود على هذا السؤال';
$string['differentquestions'] = 'تحتوي مجموعات اختبار غير متصل بالإنترنت على مجموعات مختلفة من الأسئلة.';
$string['differentsumgrades'] = 'لديك مجموعات اختبار حاليا مبالغ مختلفة من الدرجات ({$a}). ولذلك ، لا يمكن حساب متوسط الدرجة والوسط والانحراف المعياري.';
$string['discrimination_index'] = 'مؤشر التمييز';
$string['discriminative_efficiency'] = 'الكفاءة التمييزية';
$string['downloadeverything'] = 'تحميل التقرير الكامل باسم';
$string['duration'] = 'مفتوح لـ';
$string['effective_weight'] = 'الوزن الفعال';
$string['errordeleting'] = 'حدث خطأ في حذف سجلات {$a} القديمة.';
$string['erroritemappearsmorethanoncewithdifferentweight'] = 'السؤال ({$a}) يظهر أكثر من مرة مع أوزان مختلفة في مواضع مختلفة من الاختبار. ولا يدعم التقرير الإحصائي هذا في الوقت الراهن وقد يجعل الإحصاءات المتعلقة بهذه المسألة غير موثوقة.';
$string['errormedian'] = 'خطأ في جلب الوسيط';
$string['errorpowerquestions'] = 'خطأ في جلب البيانات لحساب التباين لدرجات الأسئلة';
$string['errorpowers'] = 'خطأ في جلب البيانات لحساب التباين لدرجات الاختبار دون اتصال';
$string['errorrandom'] = 'خطأ في الحصول على بيانات العنصر الفرعي';
$string['errorratio'] = 'نسبة الخطأ';
$string['errorstatisticsquestions'] = 'خطأ في جلب البيانات لحساب الإحصاءات لدرجات الأسئلة';
$string['facility'] = 'مؤشر المرفق';
$string['firstattempts'] = 'المحاولات الأولى';
$string['firstattemptsavg'] = 'متوسط درجة المحاولات الأولى';
$string['firstattemptscount'] = 'عدد المحاولات الأولى الكاملة المصنفة';
$string['frequency'] = 'تردد';
$string['intended_weight'] = 'الوزن المقصود';
$string['kurtosis'] = 'نتيجة تفكران التوزيع';
$string['lastcalculated'] = 'آخر حساب {$a->lastcalculated} قبل كانت هناك محاولات {$a->count} منذ ذلك الحين.';
$string['maxgrade'] = 'الحد الأقصى للدرجة التي يمكن تحقيقها';
$string['median'] = 'الدرجة المتوسطة';
$string['modelresponse'] = 'استجابة النموذج';
$string['negcovar'] = 'التباين السلبي للدرجة مع مجموع درجة المحاولة';
$string['negcovar_help'] = 'يختلف هذا الصف question\'s لهذه المجموعة من المحاولات على اختبار دون اتصال بطريقة عكسية إلى درجة المحاولة الشاملة. وهذا يعني أن درجة المحاولة الإجمالية تميل إلى أن تكون أقل من المتوسط عندما تكون درجة هذا السؤال أعلى من المتوسط والعكس بالعكس. لا يمكن حساب معادلتنا لوزن السؤال الفعال في هذه الحالة. حسابات وزن السؤال الفعال للأسئلة الأخرى في هذا الاختبار غير المتصل هي وزن السؤال الفعال لهذه الأسئلة إذا تم إعطاء الأسئلة المميزة ذات التباين السالب درجة قصوى من الصفر. إذا قمت بتحرير اختبار دون اتصال وإعطاء هذه الأسئلة (الأسئلة) مع التغاير السلبي درجة قصوى من الصفر ، ثم وزن السؤال الفعال لهذه الأسئلة سيكون صفرًا وسيكون وزن السؤال الفعلي الحقيقي للأسئلة الأخرى كما هو محسوب الآن.';
$string['nostudentsingroup'] = 'لا يوجد طلاب في هذه المجموعة حتى الآن';
$string['offlinequizinformation'] = 'معلومات الاختبار دون اتصال';
$string['offlinequizname'] = 'اسم اختبار دون اتصال';
$string['offlinequizoverallstatistics'] = 'إحصائيات شاملة اختبار غير متصل';
$string['offlinequizstructureanalysis'] = 'تحليل بنية اختبار غير متصل';
$string['optiongrade'] = 'الائتمان الجزئي';
$string['partially'] = 'تم الإجابة بشكل صحيح بشكل جزئي';
$string['partofquestion'] = '#Answer';
$string['pluginname'] = 'إحصائيات الاختبار دون اتصال';
$string['position'] = 'موقف';
$string['positions'] = 'الوظيفة (الوظائف)';
$string['preferencespage'] = 'تفضيلات فقط لهذه الصفحة';
$string['preferencessave'] = 'عرض التقرير';
$string['privacy:metadata'] = 'لا يقوم هذا البرنامج المساعد بتخزين أي بيانات ذات صلة بالمستخدم.';
$string['questionandanswerstats'] = 'أسئلة + أجوبة';
$string['questionandanswerstatsheader'] = 'احصائيات - سؤال- وتحليل الاجوبة';
$string['questioninformation'] = 'معلومات عن الأسئلة';
$string['questionname'] = 'اسم السؤال';
$string['questionnumber'] = 'Q #';
$string['questionstatistics'] = 'إحصاءات الأسئلة';
$string['questionstats'] = 'تحليل الأسئلة';
$string['questionstatsfilename'] = 'أسئلة';
$string['questionstatsheader'] = 'الإحصائيات - تحليل الأسئلة';
$string['questiontype'] = 'نوع السؤال';
$string['random_guess_score'] = 'عشوائي تخمين النتيجة';
$string['recalculatenow'] = 'إعادة الحساب الآن';
$string['remarks'] = 'مذكرة';
$string['response'] = 'الرد';
$string['skewness'] = 'نقاط الانحراف التوزيع';
$string['standarddeviation'] = 'الانحراف المعياري';
$string['standarddeviationq'] = 'الانحراف المعياري';
$string['standarderror'] = 'خطأ قياسي';
$string['statistics'] = 'إحصائيات';
$string['statistics:componentname'] = 'تقرير إحصائيات الاختبار دون اتصال';
$string['statisticsforgroup'] = 'الإحصاءات الخاصة بالمجموعة';
$string['statisticshelp'] = 'مساعدة لإحصائيات الاختبار دون اتصال';
$string['statisticsreport'] = 'تقرير احصائيات';
$string['statisticsreportgraph'] = 'الإحصاءات المتعلقة بمواقع الأسئلة';
$string['statistics:view'] = 'عرض تقرير الإحصائيات';
$string['statsfor'] = 'إحصاءات اختبار غير متصل (ل {$a})';
$string['statsoverview'] = 'لمحة عامة';
$string['statsoverviewheader'] = 'لمحة عامة';
$string['worstgrade'] = 'أدنى درجة تم تحقيقها';
$string['wrong'] = 'تم الإجابة عليها بشكل خاطئ';
