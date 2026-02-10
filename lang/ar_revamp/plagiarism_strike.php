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

$string['addrefauto'] = 'إضافة مراجع المستند تلقائيًا بعد التحقق من';
$string['addrefmanual'] = 'إضافة مراجع المستند يدويًا بعد التحقق من';
$string['allowallsupportedfiles'] = 'السماح بجميع أنواع الملفات المدعومة';
$string['allowallsupportedfiles_help'] = 'يسمح هذا للمعلم بتقييد أنواع الملفات التي سيتم إرسالها إلى StrikePlagiarism.com للمعالجة. لا يمنع الطلاب من تحميل أنواع ملفات مختلفة إلى المهمة.';
$string['analysis:auto'] = 'آلي';
$string['analysis:awaitchoice'] = 'في انتظار الاختيار';
$string['analysis:manual'] = 'كتيب';
$string['apidebuggingemail'] = 'تمكين تصحيح أخطاء البريد الإلكتروني ؟';
$string['apidebuggingemailaddress'] = 'مستلم تصحيح أخطاء البريد الإلكتروني.';
$string['apidebuggingemail_help'] = 'قم بتمكين هذا الخيار إذا كنت تريد تلقي إخراج تصحيح أخطاء واجهة برمجة التطبيقات في بريدك الإلكتروني. <br/> إذا قمت بتمكين هذا ، سيتم إرسال إخراج التتبع إلى عنوان البريد الإلكتروني المحدد. <br/> ملاحظة: هذا يمكن أن يسبب الكثير من رسائل البريد الإلكتروني ليتم إرسالها. <br/> ملاحظة 2: يجعل هذا الأسلوب استخدام الدالة البريد () الافتراضية ، ولن تكون متاحة على الإطلاق. يعمل خارج وظائف البريد الموودل.';
$string['apidebuggingerrorlog'] = 'تمكين تصحيح الأخطاء_log ؟';
$string['apidebuggingerrorlog_help'] = 'قم بتمكين هذا الخيار إذا كنت تريد رؤية إخراج تصحيح أخطاء واجهة برمجة التطبيقات كمخرج error_log. <br/> إذا قمت بتمكين هذا ، فسيكون إخراج التتبع مرئيًا في خادم الويب/php error_log. <br/> ملاحظة: لن يكون هذا مرئيًا دائمًا اعتمادًا على كيفية تكوين خادم الويب أو PHP.';
$string['apidebuggingmtrace'] = 'تمكين تصحيح الأخطاء متريس ؟';
$string['apidebuggingmtrace_help'] = 'قم بتمكين هذا الخيار إذا كنت تريد رؤية إخراج تصحيح أخطاء واجهة برمجة التطبيقات كمخرج mtrace (). <br/> إذا قمت بتمكين هذا ، فسيكون إخراج التتبع مرئيًا في إخراج مهمة الخلفية (CRON).';
$string['api_status_1'] = 'اتصال موافق';
$string['api_status_2'] = 'المفتاح غير صالح';
$string['api_status_3'] = 'مهلة الاتصال';
$string['api_status_4'] = 'اتصال موافق ، الملقم لا يستجيب';
$string['api_status_5'] = 'رمز خطأ الاتصال: {$a->error}';
$string['awaitanalysischoice'] = 'في انتظار اختيار لتقديم إلى StrikePlagiarism.com للتحليل';
$string['cmoverview'] = 'حالة تقديم نموذج الدورة التدريبية';
$string['config:defaults'] = 'الإعدادات الافتراضية لتكوين وحدة الانتحال StrikePlagiarism.com';
$string['config:plagiarism'] = 'قيم تكوين الانتحال العالمي';
$string['deletereportkeep'] = 'الاحتفاظ بتقارير التشابه القديمة للإرسال المحذف/المحدثة';
$string['deletereportremove'] = 'إزالة تقارير التشابه القديمة للتقديمات المحذوفة/المحدثة';
$string['deletestrikefile'] = 'حذف مرجع ملف StrikePlagiarism.com المحلي';
$string['docsendingall'] = 'إرسال جميع الوثائق للتحليل';
$string['docsendingchoose'] = 'اختر المستندات المراد إرسالها للتحليل';
$string['docsendmode'] = 'إرسال المستند';
$string['docsendmode_help'] = 'اختر طريقة إرسال الوثيقة للتحليل. يمكن أن يكون ذلك إما عن طريق الاختيار (بمعنى أن المعلم يختار الوثائق لإرسالها للتحليل) أو الكل (بمعنى أن جميع الوثائق يتم إرسالها للتحليل بشكل افتراضي)';
$string['enableapidebugging'] = 'تمكين تصحيح أخطاء واجهة برمجة التطبيقات';
$string['enableapidebugging_help'] = 'قم بتشغيل هذا الخيار إذا كنت تريد التصحيح الموسع الذي توفره واجهة برمجة تطبيقات StrikePlagiarism.com. تتوفر طرق تصحيح<br/> متعددة. لاحظ أن التصحيح سوف تتكون <i>فقط</i> من معلومات الاتصالات/حركة المرور على API StrikePlagiarism.com.';
$string['err:strike_selectfiletypes-empty'] = 'يرجى إجراء مجموعة مختارة من أنواع المستندات التي سيتم إرسالها. <br/> نظرًا لعدم اختيار أي أنواع مستندات الآن ، فلن يتم تقديم أي مستندات إلى واجهة برمجة تطبيقات الانتحال.';
$string['filereset'] = 'تمت إعادة تعيين ملف لإعادة تقديمه إلى StrikePlagiarism.com';
$string['fileresetfailed'] = 'خطأ: لم يتم إعادة تعيين الملف لإعادة تقديمه إلى StrikePlagiarism.com';
$string['form:desc:defaults'] = 'أدناه يمكنك إدخال كافة الإعدادات الافتراضية التي سيتم استخدامها عند إنشاء وحدة نشاط جديدة ويجب تكوينها. القيم التي تم إدخالها هنا ستكون بمثابة قيم افتراضية لتكوين StrikePlagiarism لوحدة النشاط هذه .<br/>';
$string['indexdocument'] = 'تضمين الإرسال إلى قاعدة بيانات StrikePlagiarism.com';
$string['label:actions'] = 'الإجراء (الإجراءات)';
$string['label:analysisstatus'] = 'حالة التحليل';
$string['label:author'] = 'مؤلف';
$string['label:filename'] = 'اسم الملف';
$string['label:modname'] = 'الوحدة النمطية';
$string['label:reportstatus'] = 'حالة التقرير';
$string['label:status'] = 'منزلة';
$string['label:timesubmitted'] = 'قُدم في';
$string['label:user'] = 'مستخدم';
$string['messageprovider:strikenotification'] = 'إخطارات خطأ ستريكيبلاجيارسماس.كوم';
$string['notification:errormessage'] = '<p>عزيزي {$a->fullname}<p><p>حدث خطأ في البرنامج المساعد StrikePlagiarism.com السرقة الأدبية في \'RPHT ، @testthistranslatequote .com في الدورة. <br/> الخطأ الذي أثير هو: {$a->errormessage}. </p> <p>وفيما يلي تفاصيل الملف:<br/> المؤلف: {$a->strikefileauthor}<br/> المنسق: {$a->strikefilecoordinator}<br/> العنوان:<br/> اسم الملف:<br/> GUID:<br/> الوقت الذي تم إنشاؤه: {$a->strikefiletimecreated}</p> <p>يرجى الذهاب إلى </p> <a href="{$a->contexturl}">{$a->contexturlname}</a> لمزيد من التفاصيل <p>تحياتي,<br/>{$a->signoff}</p>';
$string['notification:subject'] = 'StrikePlagiarism.com رسالة الانتحال [{$a}]';
$string['notifyteachers'] = 'إعلام المعلم (المعلمين)';
$string['pending'] = 'الملف قيد التقديم إلى StrikePlagiarism.com';
$string['pluginname'] = 'StrikePlagiarismcom';
$string['previouslysubmitted'] = 'سبق تقديمه بوصفه';
$string['privacy:metadata:author'] = 'مؤلف الملف المقدم أو اسم المؤلف المشارك.';
$string['privacy:metadata:coordinator'] = 'مقدم ملف مروج.';
$string['privacy:metadata:core_files'] = 'يقوم StrikePlagiarism.com بتخزين الملفات التي تم تحميلها إلى موودل لتشكيل إرسال StrikePlagiarism.com.';
$string['privacy:metadata:factor1'] = 'الرقم العامل الأول/المعامل.';
$string['privacy:metadata:factor2'] = 'الرقم العامل الثاني/المعامل.';
$string['privacy:metadata:factor3'] = 'الرقم العامل الثالث/المعامل.';
$string['privacy:metadata:factor4'] = 'الرقم العامل الرابع/المعامل.';
$string['privacy:metadata:factor5'] = 'الرقم العامل الخامس/المعامل.';
$string['privacy:metadata:filename'] = 'اسم الملف المقدم من قبل المستخدم.';
$string['privacy:metadata:ftimecreated'] = 'وقت إنشاء سجل ملف StrikePlagiarism.com.';
$string['privacy:metadata:ftimemodified'] = 'StrikePlagiarism.com وقت التعديل.';
$string['privacy:metadata:ftimesubmitted'] = 'وقت تقديم ملف StrikePlagiarism.com.';
$string['privacy:metadata:guid'] = 'StrikePlagiarism.com يخلق guid الذي هو ملف العلاقة إلى تقديم إلى StrikePlagiarism.com API.';
$string['privacy:metadata:indexed'] = 'منطقية صحيح إذا تم فهرسة المستند.';
$string['privacy:metadata:md5sum'] = 'MD5 مجموع الوثيقة الثنائية المرسلة للتحليل.';
$string['privacy:metadata:plagiarism_strike:data'] = 'البيانات الشخصية مرت من خلال النظام الفرعي الانتحال.';
$string['privacy:metadata:plagiarism_strike:externalpurpose'] = 'يرسل هذا البرنامج المساعد البيانات خارجيا باستخدام API StrikePlagiarism.com.';
$string['privacy:metadata:plagiarism_strike_files'] = 'الجدول الذي يخزن معلومات حول الملفات المقدمة لفحص السرقة الأدبية.';
$string['privacy:metadata:plagiarism_strike_reports'] = 'يقوم StrikePlagiarism.com بإنشاء تقرير لكل تقديم ملف. يتم تخزين هذا السجل في قاعدة بيانات Moodle. يرتبط كل تقرير بتقديم ملف المستخدم.';
$string['privacy:metadata:relateduserid'] = 'معلومات حول ذات الصلة التي يتم إرسال ملف لفحص الانتحال.';
$string['privacy:metadata:report'] = 'بيانات تقرير تقديم StrikePlagiarism.com.';
$string['privacy:metadata:reportready'] = 'منطقية صحيح إذا كان التقرير جاهزا للتحميل, كاذبة خلاف ذلك.';
$string['privacy:metadata:strikefileid'] = '(سترايكبلاجيارس.كوم) ملف التقديم.';
$string['privacy:metadata:timecreated'] = 'وقت إنشاء تقرير تقديم StrikePlagiarism.com.';
$string['privacy:metadata:timemodified'] = 'StrikePlagiarism.com تقديم تقرير وقت التعديل.';
$string['privacy:metadata:title'] = 'عنوان المستند الذي تم إنشاؤه بواسطة المستخدم.';
$string['privacy:metadata:userid'] = 'معلومات حول المستخدم الذي يقوم بإرسال ملف للتحقق من السرقة الأدبية.';
$string['processing'] = 'تم تقديم الملف إلى StrikePlagiarism.com وينتظر التحليل لإكمال';
$string['report'] = 'تقرير سترايك-بلاجياريسم';
$string['report:available'] = 'متاح';
$string['reportclick'] = 'رابط لتقرير StrikePlagiarism';
$string['report:na'] = 'غير ناص/أ';
$string['report:ready'] = 'مستعد';
$string['restrictcontent'] = 'إرسال الملفات المرفقة والنص في السطر';
$string['restrictcontentfiles'] = 'إرسال الملفات المرفقة فقط';
$string['restrictcontent_help'] = 'StrikePlagiarism.com يمكن معالجة الملفات التي تم تحميلها ولكن يمكن أيضا معالجة النص في خط من مشاركات المنتدى والنص من نوع إرسال النص عبر الإنترنت. يمكنك تحديد المكونات التي تريد إرسالها إلى StrikePlagiarism.com.';
$string['restrictcontentno'] = 'إرسال كل شيء';
$string['restrictcontenttext'] = 'إرسال النص في السطر فقط';
$string['restrictfiles'] = 'أنواع الملفات التي يجب إرسالها';
$string['sendforanalysis'] = 'إضافة تقديم إلى StrikePlagiarism.com للتحليل';
$string['showwhenclosed'] = 'عند إغلاق النشاط';
$string['similarity1'] = 'معامل التشابه 1';
$string['similarity2'] = 'معامل التشابه 2';
$string['similarity3'] = 'معامل التشابه 3';
$string['similarity4'] = 'معامل التشابه 4';
$string['similarity5'] = 'معامل التشابه 5';
$string['str:debug'] = 'تصحيح الإضراب';
$string['str:defaults'] = 'اضراب افتراضيات';
$string['str:dump'] = 'تفريغ الإضراب';
$string['strike'] = 'البرنامج المساعد StrikePlagiarism.com';
$string['strike_addref_method'] = 'إضافة طريقة مرجعية.';
$string['strike_addref_method_help'] = 'هذا يحدد الطريقة التي يتم بها إضافة المستندات التي يتم فحصها بواسطة StrikePlagiarism.com إلى قاعدة البيانات المرجعية. <br/> ومن النصائح العالية لتعيين هذا إلى AUTOMATIC ، لذلك يتم إضافة المستندات التي تم فحصها تلقائيًا إلى قاعدة البيانات المرجعية.';
$string['strike_defaultlang'] = 'لغة المستند الافتراضية';
$string['strike_defaultlang_help'] = 'هذه هي اللغة الافتراضية المستخدمة لإرسال المستندات إلى StrikePlagiarism.com. إنها معلمة إلزامية لواجهة برمجة التطبيقات الخاصة بهم ، ومع ذلك لا يعرف Moodle هذا النوع من المعلومات';
$string['strike_deletereport_method'] = 'حذف تقرير التشابه.';
$string['strike_deletereport_method_help'] = 'وهذا يحدد الطريقة التي يتم حذف تقارير التشابه كلما تم حذف أو تحديث تقديم. الطرق<br/> الممكنة هي: <ul> <li>إبقاء: يحافظ على إزالة تقارير التشابه القديمة</li> <li>: يزيل تقارير التشابه القديمة</li> </ul>';
$string['strike_draft_submit'] = 'متى يجب تقديم الملف';
$string['strike_enableplugin'] = 'تمكين StrikePlagiarism.com من أجل {$a}';
$string['strikeexplain'] = 'لمزيد من المعلومات حول هذا النظام المضاد للسلاج الأدبي وكيف يعمل انظر: <a href="http://www.strikeplagiarism.com">www.StrikePlagiarism.com</a>';
$string['strikekey'] = 'مفتاح واجهة برمجة التطبيقات سترايك';
$string['strikekey_help'] = 'مفتاح API لاستخدامها مع الإضراب<br/>تحتاج إلى الحصول على مفتاح معرف StrikePlagiarism.com لاستخدام هذا البرنامج المساعد. لمزيد من المعلومات يرجى الاتصال بنا عبر الموقع نموذج الاتصال على <a href="http://www.strikeplagiarism.com">www.StrikePlagiarism.com</a>';
$string['strikeplagiarism'] = 'ضرب الانتحال الأدبي';
$string['strikeserver'] = 'مضيف واجهة برمجة التطبيقات (API)';
$string['strikeserver_help'] = 'اسم مضيف الخادم أو عنوان IP أدخل عنوان IP StrikePlagiarism.com مع http أو https';
$string['strike_show_student_report'] = 'إظهار تقرير التشابه للطالب';
$string['strike_show_student_report_help'] = 'يقدم تقرير التشابه تفصيلاً حول الأجزاء التي تم انحراقها من الطلب والمكان الذي شاهد StrikePlagiarism.com هذا المحتوى لأول مرة';
$string['strike_show_student_score'] = 'إظهار درجة التشابه للطالب';
$string['strike_show_student_score_help'] = 'درجة التشابه هي النسبة المئوية للإرسال التي تمت مطابقتها مع محتوى آخر.';
$string['strike_show_student_status'] = 'إظهار حالة StrikePlagiarism.com للطالب';
$string['strike_show_student_status_help'] = 'تتيح الحالة للطلاب الاطلاع على حالة الطلبات المقدمة إلى StrikePlagiarism.com.';
$string['strikestudentdisclosure'] = 'أوافق على أن جميع الملفات التي قمت بتحميلها قد يتم إرسالها إلى نظام مكافحة الانتحال على الإنترنت StrikePlagiarism.com من أجل التحقق من oryginality من النص';
$string['strike_studentemail'] = 'إرسال بريد إلكتروني للطالب';
$string['strike_studentemail_help'] = 'سيؤدي ذلك إلى إرسال رسالة بريد إلكتروني إلى الطالب عند معالجة ملف لإعلامه بوجود تقرير ، ويتضمن البريد الإلكتروني أيضًا رابط إلغاء الاشتراك.';
$string['str:settings'] = 'إعدادات الإضراب';
$string['studentdisclosure'] = 'إفصاح الطالب';
$string['studentdisclosuredefault'] = 'أوافق على أن جميع الملفات التي قمت بتحميلها قد يتم إرسالها إلى نظام مكافحة الانتحال على الإنترنت StrikePlagiarism.com من أجل التحقق من oryginality من النص';
$string['studentdisclosure_help'] = 'سيتم عرض هذا النص لجميع الطلاب على صفحة تحميل الملف. ولا بد من الاتفاق عليه من أجل المضي قدما في تقديمه.';
$string['studentemailcontent'] = '<p>عزيزي {$a->firstname} {$a->lastname} ،</p> تم الآن معالجة الملف الذي قمت بتقديمه إلى شركة StrikePlagiarism.com. <br/> {$a->modulelink}<br/> التحيات ، {$a->admin}';
$string['studentemailsubject'] = 'عملية التقديم التي تمت معالجتها بواسطة StrikePlagiarism.com السرقة الأدبية';
$string['submitondraft'] = 'إرسال الملف عند تحميله لأول مرة';
$string['submitonfinal'] = 'إرسال الملف عندما يرسل الطالب لوضع العلامات';
$string['task:getreports'] = 'مزامنة تقارير الانتحال StrikePlagiarism.com';
$string['task:sendfiles'] = 'إرسال الملفات إلى StrikePlagiarism.com الانتحال أبي';
$string['task:syncreport'] = 'مزامنة تقرير StrikePlagiarism.com عن وثيقة الانتحال';
$string['test_api_connection'] = 'اختبار اتصال API';
$string['test_api_connection_help'] = 'يمكنك التحقق من أن واجهة برمجة تطبيقات المضيف الحالية التي تم إدخالها ومفتاح واجهة برمجة التطبيقات تعمل بشكل صحيح.';
$string['test_api_connection_status'] = 'حالة اتصال واجهة برمجة التطبيقات';
$string['toolarge'] = 'الملف كبير جدا ليتم تقديمه إلى StrikePlagiarism.com';
$string['unknownwarning'] = 'حدث خطأ في إرسال هذا الملف إلى StrikePlagiarism.com';
$string['unsupported'] = 'نوع الملف غير معتمد من قبل StrikePlagiarism.com';
$string['unsupportedfiletype'] = 'نوع الملف غير معتمد من قبل StrikePlagiarism.com';
$string['useadminnotifications'] = 'إعلام المشرف عن الأخطاء ؟';
$string['useadminnotifications_help'] = 'يخطر المشرف حول الأخطاء عند حدوث أخطاء مختلفة (على سبيل المثال عند التواصل مع API StrikePlagiarism.com)';
$string['usestrike'] = 'استخدام الإضراب الانتحال المساعد';
$string['useteachernotifications'] = 'إعلام المعلم (المعلمين) عن الأخطاء ؟';
$string['useteachernotifications_help'] = 'يخطر المعلم (المعلمين) حول الأخطاء عند حدوث أخطاء مختلفة (على سبيل المثال عند التواصل مع API StrikePlagiarism.com)';
$string['warn:strike_selectfiletypes-empty'] = 'يرجى إجراء مجموعة مختارة من أنواع المستندات التي سيتم تقديمها أدناه. <br/> إذا لم يتم اختيار أنواع المستندات ، فلن يتم تقديم أي مستندات إلى واجهة برمجة تطبيقات الانتحال.';
$string['wordcount'] = 'الحد الأدنى لعدد الكلمات';
$string['wordcount_help'] = 'هذا يحدد الحد الأدنى لعدد الكلمات المطلوبة للنص في الخط (مشاركات المنتدى ونوع المهمة عبر الإنترنت) قبل أن يتم إرسال المحتوى إلى StrikePlagiarism.com.';
