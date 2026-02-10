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

$string['addquicklist'] = 'إضافة إلى التعليق السريع';
$string['allowpdffeedback'] = 'ممكّن';
$string['annotatesubmission'] = 'تقديم شرح';
$string['annotationhelp'] = 'تعليمات التعليق التوضيحي';
$string['annotationhelp_text'] = '<table> <thead><tr><th>التحكم</th>في<th>اختصار لوحة المفاتيح</th><th>الوصف</th></tr></thead> <tr><td>{$a->save}<td></td></td><td>إغلاق التعليق التوضيحي دون إنشاء استجابة PDF (لاحظ أن جميع التعليقات التوضيحية يتم حفظها على الفور كما يتم حفظها</td></tr><tr><td>{$a->generate} </td><td></td><td>إنشاء PDF مشروح للطالب لتحميل</td></tr> <tr><td>البحث عن التعليقات<td></td></td><td>الانتقال مباشرة إلى تعليق تم إدخاله سابقا (على هذا التقديم) وتسليط الضوء عليه. </td></tr> <tr><td><td></td>إظهار التعليقات السابقة</td><td>لهذا الطالب من مهمة أخرى في هذه الدورة (في إطار جانبي)</td></tr> <tr><td>< - السابقة p عرض الصفحة السابقة التالي - > n عرض</td><td>الصفحة</td><td>التالية الخلفية</td></tr> اللون</td><td>[و]</td><td>تغيير لون التعبئة لمربع التعليق (متوفر أيضًا بالنقر بزر الماوس الأيمن على تعليق)</td></tr> <tr><td>لون الخط</td><td>{و}</td><td>تغيير لون التعليقات التوضيحية</td></tr> <tr><td>اختر الطابع<td></td></td><td>اختر الختم المراد استخدامه لأداة الختم (جديد يمكن إضافة الطوابع إلى مجلد “بكسل/الطوابع” على الخادم)</td></tr> <tr><td>{$a->comment}</td><td>ج</td><td>انقر على الصفحة لإضافة مربع تعليق ، اكتب في التعليق ، ثم انقر على الصفحة مرة أخرى للحفظ. انقر على تعليق لتحرير ، اسحب للتحرك. انقر بزر الماوس الأيمن لتغيير اللون ، أو الحفظ في القائمة السريعة أو الحذف (أو حذف النص للحذف). </td></tr> <tr><td>{$a->line}</td><td>l</td><td>انقر + سحب (أو انقر فوق ، نقل ، انقر) لرسم خط على الصفحة</td></tr> <tr><td><tr><td>{$a->rectangle}</td><td>r</td><td>انقر + سحب (أو انقر ، نقل ، انقر) لرسم مستطيل على الصفحة</td></tr> ><td>o</td><td>انقر + اسحب (أو انقر ، نقل ، انقر) لرسم بيضاوي على الصفحة</td></tr> <tr><td>{$a->freehand}</td><td>و</td><td>انقر + اسحب لرسم خطوط اليد الحرة على الصفحة</td></tr> <tr><td>{$a->highlight}</td><td>h</td><td>انقر + السحب (أو انقر فوق ، نقل ، انقر) لرسم نصف - تمييز شفاف عبر محتوى الصفحة الموجود</td></tr> <tr><td>{$a->stamp}</td><td>s</td><td>انقر لإدراج الطابع المحدد بالحجم الافتراضي. انقر فوق + اسحب لإدراج في حجم مختلف</td></tr> <tr><td>{$a->erase}</td><td>e</td><td>انقر في أو على تعليق توضيحي (وليس تعليق) لمحوها</td></tr> <tr><td>Quicklist<td></td></td><td>انقر بزر الماوس الأيمن على الصفحة لإدراج تعليق تم حفظه سابقًا في “القائمة السريعة”. استخدم \'x\' لحذف عناصر القائمة السريعة غير المرغوب فيها. </td></tr> </table>';
$string['backtocommentlist'] = 'العودة إلى قائمة التعليقات';
$string['badaction'] = 'إجراء غير صالح \'{$a}';
$string['badannotationid'] = 'معرف التعليق التوضيحي هو لتقديم أو صفحة مختلفة';
$string['badcommentid'] = 'معرف التعليق هو لتقديم أو صفحة مختلفة';
$string['badcoordinate'] = 'عدد غريب من الإحداثيات في الخط - يجب أن يكون 2 إحداثيات لكل نقطة';
$string['badpath'] = 'نقطة المسار غير صالحة';
$string['badtype'] = 'نوع غير صالح {$a}';
$string['cancel'] = 'ألغى';
$string['clearimagecache'] = 'مسح ذاكرة التخزين المؤقت لصورة الصفحة';
$string['colourblack'] = 'أسود';
$string['colourblue'] = 'زرقاء';
$string['colourclear'] = 'واضح';
$string['colourgreen'] = 'خضراء';
$string['colourred'] = 'حمراء';
$string['colourwhite'] = 'بيضاء';
$string['colouryellow'] = 'صفراء';
$string['comment'] = 'تعليق';
$string['commentcolour'] = '[،] - لون خلفية التعليق';
$string['commenticon'] = 'ج - إضافة تعليقهولهولد كترل لرسم خط';
$string['deletecomment'] = 'حذف تعليق';
$string['deleteresponse'] = 'حذف الرد';
$string['deleteresponseconfirm'] = 'هل تريد بالتأكيد حذف الاستجابة لـ {$a->username} في المهمة \'{$a->assignmentname}\' ؟';
$string['downloadoriginal'] = 'تحميل النسخة الأصلية من ملف PDF';
$string['downloadresponse'] = 'رد التحميل';
$string['draftsaved'] = 'تم حفظ المسودة';
$string['emptyquicklist'] = 'لا توجد عناصر في القائمة السريعة';
$string['emptyquicklist_instructions'] = 'انقر بزر الماوس الأيمن على تعليق لنسخه إلى Quicklist';
$string['emptysubmission'] = 'تقديم فارغ';
$string['enabled'] = 'ردود فعل PDF';
$string['enabled_help'] = 'يسمح ذلك بالتعليق التوضيحي على الإنترنت لـ PDFs (المقدم عبر نوع إرسال PDF) وإرجاع العمل المشروح للطلاب.';
$string['eraseicon'] = 'ه - محو الخطوط والأشكال';
$string['errorgenerateimage'] = 'غير قادر على إنشاء صورة - التفاصيل: {$a}';
$string['errormessage'] = 'رسالة خطأ:';
$string['errornosubmission'] = 'محاولة إنشاء صورة لتقديم غير موجود';
$string['errornosubmission2'] = 'تعذر العثور على ملف PDF للإرسال';
$string['errortempfolder'] = 'غير قادر على إنشاء مجلد مؤقت';
$string['findcomments'] = 'البحث عن التعليقات';
$string['findcommentsempty'] = 'لا توجد تعليقات';
$string['freehandicon'] = 'f - خطوط اليد الحرة';
$string['generateresponse'] = 'إنشاء ملف استجابة';
$string['gspath'] = 'مسار غوستسكريبت';
$string['gspath2'] = 'في معظم عمليات تثبيت Linux ، يمكن ترك هذا كـ “/ usr/bin/gs”. على ويندوز سيكون شيئا مثل \'c: gsbingswin32c.exe\' (تأكد من عدم وجود مسافات في المسار - إذا لزم الأمر نسخ الملفات \'gswin32c.exe\' و \'gsdll32.dll\' إلى مجلد جديد دون مسافة في المسار)';
$string['highlighticon'] = 'ح - تسليط الضوء على النص';
$string['imagefor'] = 'ملفات الصور لـ {$a}';
$string['jsrequired'] = 'يجب تمكين جافا سكريبت في متصفحك لكي يعمل التعليق التوضيحي لـ PDF';
$string['keyboardnext'] = 'ن - الصفحة التالية';
$string['keyboardprev'] = 'p - الصفحة السابقة';
$string['linecolour'] = '{،} - لون الخط';
$string['lineicon'] = 'l - خطوط';
$string['missingannotationdata'] = 'بيانات التعليق التوضيحي المفقودة';
$string['missingcommentdata'] = 'بيانات التعليقات المفقودة';
$string['missingquicklistdata'] = 'بيانات القائمة السريعة مفقودة';
$string['next'] = 'التالي';
$string['nocomments'] = 'لا توجد تعليقات';
$string['nogroup'] = 'لا توجد مجموعة';
$string['okagain'] = 'انقر فوق موافق للمحاولة مرة أخرى';
$string['openlinknewwindow'] = 'فتح الروابط في نافذة جديدة';
$string['opennewwindow'] = 'افتح هذه الصفحة في نافذة جديدة';
$string['ovalicon'] = 'س - بيضاوية';
$string['pagenumber'] = 'رقم الصفحة';
$string['pagenumbertoobig'] = 'رقم الصفحة المطلوب أكبر من عدد الصفحات ({$a->pageno} > {$a->pagecount})';
$string['pagenumbertoosmall'] = 'رقم الصفحة المطلوب صغير جداً (< 1)';
$string['pdf'] = 'ردود فعل PDF';
$string['pluginname'] = 'ردود فعل PDF';
$string['previous'] = 'السابق';
$string['previousnone'] = 'لا شيء';
$string['quicklist'] = 'تعليق القائمة السريعة';
$string['rectangleicon'] = 'ص - المستطيلات';
$string['resend'] = 'إعادة إرسال';
$string['responsefor'] = 'ملف الرد على {$a}';
$string['responseok'] = 'تم إنشاء ملف الاستجابة';
$string['responseproblem'] = 'كانت هناك مشكلة أثناء إنشاء ملف الاستجابة';
$string['savedraft'] = 'حفظ مسودات الشروح';
$string['servercommfailed'] = 'فشل اتصال الملقم - هل تريد إعادة إرسال الرسالة ؟';
$string['showpreviousassignment'] = 'إظهار المهمة السابقة';
$string['stamp'] = 'اختيار ختم';
$string['stampicon'] = 'ق - ختم';
$string['test_doesnotexist'] = 'يشير مسار غوستسكريبت إلى ملف غير موجود';
$string['test_empty'] = 'مسار ghostscript فارغ - يرجى إدخال المسار الصحيح';
$string['testgs'] = 'اختبار مسار غوستسكريبت';
$string['test_isdir'] = 'يشير مسار ghostscript إلى مجلد ، يرجى تضمين برنامج ghostscript في المسار الذي تحدده';
$string['test_notestfile'] = 'اختبار PDF مفقود';
$string['test_notexecutable'] = 'يشير غوستسكريبت إلى ملف غير قابل للتنفيذ';
$string['test_ok'] = 'يبدو مسار ghostscript على ما يرام - يرجى التحقق من أنك يمكن أن ترى الرسالة في الصورة أدناه';
$string['viewresponse'] = 'عرض الاستجابة عبر الإنترنت';
