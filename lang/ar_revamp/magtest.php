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

$string['addcategories'] = 'إضافة فئات';
$string['addcategory'] = 'إضافة فئة';
$string['addone'] = 'إضافة فئة واحدة';
$string['addquestion'] = 'إضافة سؤال';
$string['addthree'] = 'إضافة ثلاث فئات';
$string['allowreplay'] = 'السماح بإعادة الاختبار';
$string['allowreplay_help'] = '# # # اختبار متعدد المسارات # # # السماح باعادة الاختبار هذا الإعداد يسمح بتعطيل أو تمكين القدرة على إجراء محاولات متعددة للاختبار على الصعيد العالمي. سيحتاج المشاركون إلى تمكين القدرة على “إجراء محاولات متعددة” في ملفهم الشخصي للوصول إلى زر إعادة التشغيل.';
$string['answer'] = 'إجابة';
$string['answercount'] = 'عدد الإجابات';
$string['answerquestions'] = 'اختبار:';
$string['answers'] = 'أجوبة';
$string['answertext'] = 'الإجابة عن الفئة: {$a}';
$string['answerweights'] = 'الإجابة على الأوزان';
$string['backtocourse'] = 'العودة إلى الدورة';
$string['categories'] = 'تصنيفات';
$string['category'] = 'الفئة';
$string['categoryresult'] = 'اختبار الاستنتاج للفئة';
$string['categoryshortname'] = 'الاسم المختصر للفئة';
$string['choosecategoryforanswer'] = 'اختر فئة لهذه الإجابة';
$string['clearalladvice'] = 'سيؤدي مسح جميع البيانات أيضًا إلى مسح جميع نتائج المستخدم';
$string['clearalldata'] = 'مسح كافة البيانات السابقة';
$string['cleardata'] = 'مسح كافة البيانات';
$string['closed'] = 'الإختبار مغلق والإجابة غير مسموح بها بعد الآن';
$string['closedtestadvice'] = 'تم إغلاق هذا الاختبار. لا يمكنك إعادة تشغيله مرة أخرى.';
$string['commands'] = 'الأوامر';
$string['configshowmymoodle'] = 'إظهار ماجيست للقيام على \'My Moodle\' الصفحة';
$string['configshowmymoodledesc'] = 'إذا لم يتم تحديد ذلك ، فلن تظهر أنشطة magtest على صفحة \'My Moodle\'';
$string['configusesetprofile'] = 'استخدام تعيين التشكيل الجانبي';
$string['configusesetprofile_desc'] = 'إذا تم تمكين المعلمين ، سوف تكون قادرة على دفع تغييرات قيمة الملف الشخصي من magtest.';
$string['confirmdeletemessage'] = 'يؤدي حذف هذا السؤال إلى إزالة جميع الإجابات المرتبطة وجميع خيارات المستخدم التي تم إجراؤها مسبقًا. أستمر ؟';
$string['default'] = 'اختبار المجلة الافتراضي';
$string['delcategory'] = 'حذف الفئة';
$string['delquestion'] = 'حذف السؤال';
$string['descresult'] = 'النتائج';
$string['description'] = 'وصف';
$string['doit'] = 'إجراء الاختبار';
$string['editquestions'] = 'تحرير الأسئلة';
$string['endtime'] = 'وقت الانتهاء';
$string['erroraddcategory'] = 'حدث خطأ أثناء إضافة فئة.';
$string['erroranswerinsert'] = 'فشل إدخال إجابة جديدة للسؤال: {$a}';
$string['erroremptyanswers'] = 'بعض الإجابات لا تحتوي على محتوى ، قد يعطل الاختبار.<br/>';
$string['errorinvalidcategory'] = 'فئة غير صالحة.';
$string['errornotallowed'] = 'لا يسمح لك بإجراء هذا الاختبار';
$string['errorquestionupdate'] = 'خطأ في تحديث السؤال {$a}';
$string['errorupdatecategory'] = 'تعذر تحديث فئة magtest {$a}';
$string['eventanswersubmitted'] = 'الرد المقدم';
$string['guestcannotuse'] = 'لا يمكن للضيوف استخدام هذا الاختبار';
$string['helper'] = 'قراءة التلميح';
$string['helpertext'] = 'نص مساعد';
$string['helpnavigationquestion'] = 'مساعدة';
$string['import'] = 'استيراد';
$string['importfile'] = 'استيراد ملف';
$string['importformat'] = 'تنسيق استيراد';
$string['importformat_help'] = '# # # # تنسيق استيراد السؤال يجب أن يكون ملف الاستيراد ترميز UTF8 ، مفصولة بـ “؛” ، سؤال واحد لكل سطر ولها عمود أول لنص السؤال. إذا كانت خيارات singlechoice قائمة ، فإن الأعمدة التالية هي الأوزان (عدد صحيح) لكل فئة في ترتيب الفئة. إذا كان singlechoice خارج ، يجب تغذية الأعمدة التالية بالترتيب: نص الإجابة ، والوزن (1 إذا كان غير مرجح) ، ونص المساعدة لكل فئة بالترتيب.';
$string['importquestions'] = 'استيراد الأسئلة في magtest';
$string['intro'] = 'مقدمة';
$string['magtestaccesses'] = 'الوصول: {$a} مرة';
$string['magtest:addinstance'] = 'إضافة مثيل';
$string['magtestattempted'] = 'تم محاولة على';
$string['magtest:doit'] = 'اجري الاختبار';
$string['magtest_help'] = 'Magtest تنفذ مثل هذه الاختبارات مجلة جمع الإجابات “حسب الفئة” من الإجابات. الاختبار يسمح لك لتحديد بعض الفئات ونشر مجموعة من الأسئلة التي سيكون لديها العديد من المقترحات لكل فئة. عندما يلعب المشاركون الاختبار ، سيكون عليه اختيار أحد المقترحات المحتملة ، بعد ما سيتم زيادة درجة الفئة. في نهاية الاختبار ، جمعت الفئة الفائزة النتيجة الأعلى. ويمكن عرض استنتاج للمستخدمين تسليط الضوء على الجملة الفائزة ، تليها في نهاية المطاف استنتاج overal. المجموعات الناتجة من المشاركين ، مرتبة حسب الفئة الفائزة يمكن في نهاية المطاف تحويلها إلى مجموعات موودل. وبالتالي يمكن استخدام هذه الوحدة كمشغل ذاتي التمييع عند بدء جلسة الدورة ، أو عندما يصبح تقسيم مجموعة الدورات إلى مجموعات ضروريًا.';
$string['magtest:manage'] = 'تكوين الاختبار';
$string['magtest:multipleattempts'] = 'إجراء محاولات متعددة';
$string['magtest:viewgeneralstat'] = 'عرض الإحصائيات العامة';
$string['magtest:viewotherresults'] = 'انظر نتائج المشاركين الآخرين';
$string['makegroups'] = 'توليد مجموعات موودل من النتائج';
$string['modulename'] = 'اختبار متعدد المسارات';
$string['modulename_help'] = 'يوفر نشاط Magtest تقييماً متعدد المعايير يلخص درجة على عدة مقاييس لكل إجابة. في نهاية الاختبار ، سيتم تصنيف الطالب في فئته المهيمنة. يمكن للمعلم استخدام النتائج لإنشاء مجموعات المقررات الدراسية.';
$string['modulenameplural'] = 'اختبارات متعددة المسارات';
$string['noanswerusers'] = 'بدون إجابة';
$string['nocategories'] = 'لا توجد فئات في الاختبار.';
$string['nogroupcreationadvice'] = 'لا تحتاج إلى وجود مجموعات في الدورة حتى تعمل ميزة إنشاء المجموعة.';
$string['noquestions'] = 'لا أسئلة بعد.';
$string['notopened'] = 'لم يتم فتح هذا الاختبار بعد.';
$string['notsubmittedyet'] = 'لم يتم إخضاعه بعد';
$string['nouseranswer'] = 'لم يرد أي مستخدم';
$string['nousersinthisgroup'] = 'لا يوجد مستخدمين في هذه الفئة';
$string['outputfieldname'] = 'حقل الملف الشخصي لتعيين';
$string['outputfieldvalue'] = 'قيمة الملف الشخصي لتعيين';
$string['outputgroupdesc'] = 'وصف المجموعة التي تم إنشاؤها';
$string['outputgroupname'] = 'اسم المجموعة التي تم إنشاؤها';
$string['pagenotcomplete'] = 'ولم يتم الرد على جميع الأسئلة.';
$string['pagesize'] = 'أسئلة لكل صفحة';
$string['pagesize_help'] = '# # # اختبار متعدد المسارات # # # حجم الصفحة تسمح هذه المعلمة باختيار عدد الأسئلة التي سيتم عرضها في كل صفحة. سيؤدي تعيين هذه القيمة إلى 1 إلى عرض صفحة سؤال واحدة.';
$string['pluginadministration'] = 'إعدادات ماجست';
$string['pluginname'] = 'اختبار متعدد المسارات';
$string['preview'] = 'المعاينة';
$string['privacy:metadata:magtest_useranswer'] = 'يخزن إجابات المستخدم على الأسئلة الأكثر جاذبية';
$string['privacy:metadata:magtest_useranswer:answerid'] = 'تم اختيار معرف الإجابة للسؤال';
$string['privacy:metadata:magtest_useranswer:magtestid'] = 'معرف مثيل ماجيست';
$string['privacy:metadata:magtest_useranswer:questionid'] = 'معرف السؤال الذي أجاب عليه المستخدم';
$string['privacy:metadata:magtest_useranswer:timeanswered'] = 'الوقت الذي أعطى المستخدم الجواب';
$string['privacy:metadata:magtest_useranswer:userid'] = 'معرف المستخدم';
$string['question'] = 'مسألة';
$string['questions'] = 'أسئلة';
$string['questiontext'] = 'نص السؤال';
$string['question_text'] = 'نص السؤال';
$string['reset'] = 'إعادة الاختبار';
$string['resetting_data'] = 'إعادة تعيين الردود ماجيست';
$string['resetting_magtests'] = 'إعادة ضبط اختبارات المجلات';
$string['result'] = 'نتيجة';
$string['resultformattexttypehelp'] = 'تنسيق التحرير مطابق للوصف';
$string['results'] = 'النتائج';
$string['resultsbycats'] = 'النتائج حسب الفئة';
$string['resultsbyusers'] = 'النتائج لكل مستخدم';
$string['resulttext'] = 'نص الاستنتاج العالمي';
$string['save'] = 'أنقذ';
$string['score'] = 'نقاط';
$string['selections'] = 'مختارات';
$string['singlechoice'] = 'خيار واحد';
$string['singlechoice_help'] = 'إذا تم التحقق من كل سؤال مطلوب إجابة بسيطة واحدة فقط (محددة أم لا). تنطبق الأوزان على جميع فئات العلامات للأسئلة التي يتم فحصها. يتم ترجيح Magtest بالضرورة في هذه الحالة.';
$string['singlechoicemode'] = 'السحر هو في وضع singlechoice. لا يمكنك كتابة نصوص الإجابة في هذا الوضع. سوف يجيب sudent فقط “نعم” أو “لا” على السؤال ، ويوزع الأوزان في الفئات.';
$string['sortorder'] = 'أمر';
$string['starttime'] = 'وقت البدء';
$string['stat'] = 'إحصائيات';
$string['submitted'] = 'تم تخميله.';
$string['symbol'] = 'رمز';
$string['testfinish'] = 'لقد أنهيت الاختبار';
$string['testnotallok'] = 'تكوين هذا الاختبار غير كامل: لا يمكنك تنفيذه.';
$string['unanswered'] = 'هؤلاء المستخدمين لم يجيبوا';
$string['updatecategories'] = 'تحديث الفئة';
$string['updatecategory'] = 'تحديث فئة';
$string['updatequestion'] = 'تحديث السؤال';
$string['usemakegroups'] = 'استخدام هذا الاختبار لإنشاء مجموعات الدورات التدريبية';
$string['usemakegroups_help'] = '# # # توليد مجموعات مودل من النتائج باستخدام اختبار متعدد المسارات سيؤدي إلى تقسيم المشاركين بين الفئات المقدمة. يسمح هذا الإعداد بتفعيل ميزة توليد المجموعة التي ستحول نتيجة الاختبار إلى مجموعات موودل داخل الدورة. جيل يمكن أن يحدث حتى لو لم يجيب جميع المشاركين على الاختبار. بالمناسبة ، لن يكون هناك أي جيل ممكن إذا تم تعيين مجموعات بالفعل داخل الدورة. سيكون لديك لحذف المجموعات الموجودة إذا كنت تريد إنشاء مجموعات مرة أخرى من محاولة لاحقة.';
$string['userchoices'] = 'خيارات المستخدم';
$string['userstosubmit'] = 'ترك المستخدم للإرسال';
$string['usesetprofile'] = 'استخدم هذا الاختبار لتغيير قيم ملف تعريف المستخدمين';
$string['usesetprofile_help'] = 'إذا تم تمكين كل فئة ، يمكن أن تقود التغييرات في ملف تعريف user\'s.';
$string['weight'] = 'وزن';
$string['weighted'] = 'الإجابات المرجحة';
$string['weighted_help'] = '# # # اختبار متعدد المسارات # # # الوضع المرجّح إذا قمت بتمكين هذا الوضع ، فسيتم ربط كل إجابة بوزن سيتم إضافته إلى الفئة ذات الصلة إذا تم اختيارها. وهذا يسمح بإنشاء اختبارات قد لا يكون لكل سؤال نفس التأثير على النتيجة النهائية. عند تشغيل الوضع المرجح ، يكون الوزن الافتراضي 1.0 ، وهو ما يعادل عدم استخدام الترجيح.';
$string['weightfor'] = 'الوزن ل “{$a}”';
$string['you_have_to_create_categories'] = 'يجب عليك إنشاء فئة واحدة على الأقل قبل أن تتمكن من إنشاء أي أسئلة.';
$string['youneedcreatingcategories'] = 'قبل إنشاء الأسئلة ، يجب عليك إنشاء فئتين على الأقل.';

// Text not changed
