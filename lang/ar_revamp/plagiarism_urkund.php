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

$string['allowallsupportedfiles'] = 'السماح بجميع أنواع الملفات المدعومة';
$string['allowallsupportedfiles_help'] = 'يسمح هذا للمعلم بتقييد أنواع الملفات التي سيتم إرسالها إلى URKUND للمعالجة. لا يمنع الطلاب من تحميل أنواع ملفات مختلفة إلى المهمة.';
$string['assessmentresubmitted'] = 'التقييم الذي أعيد تقديمه';
$string['attempts'] = 'المحاولات التي تم اكمالها';
$string['cannotupgradeunprocesseddata'] = '<h1>لا يمكن الترقية إلى هذا الإصدار من البرنامج المساعد بسبب البيانات غير المعالجة الموجودة ، يرجى الرجوع إلى إصدار سابق من هذا البرنامج المساعد ومسح المهام القديمة. </h1><p>يعتمد هذا الإصدار من البرنامج المساعد على واجهة برمجة تطبيقات المهام الجديدة في Moodle ولكن التثبيت الخاص بك يحتوي على مهام غير معالجة تتعلق API القديمة. يجب أن تعود إلى إصدار قديم من المكوّن الإضافي URKUND ، وضع الموقع في وضع الصيانة ، تشغيل عملية Moodle Cron وتأكد من مسح جميع المهام القديمة .</p> ثم حاول الترقية إلى هذا الإصدار من المكوّن الإضافي URKUND مرة أخرى. </p> <p>لمزيد من المعلومات ، راجع: <a href="https://docs.moodle.org/en/Plagiarism_Prevention_URKUND_Settings#Installation_failed_due_to_unprocessed_data">فشل تثبيت URKUND بسبب البيانات غير المعالجة</a></p>';
$string['confirmresetall'] = 'سيؤدي هذا إلى إعادة تعيين جميع الملفات في الحالة: {$a}';
$string['cronwarning'] = 'و < a href = ".. /.. /admin/cron.php “> لم يتم تشغيل البرنامج النصي صيانة cron.php</a> لمدة 30 دقيقة على الأقل - يجب تكوين كرون للسماح URKUND للعمل بشكل صحيح.';
$string['debugfilter'] = 'تصفية الملفات حسب';
$string['defaultsdesc'] = 'الإعدادات التالية هي الإعدادات الافتراضية التي تم تعيينها عند تمكين URKUND داخل وحدة النشاط';
$string['defaultupdated'] = 'تم تحديث القيم الافتراضية';
$string['deletedwarning'] = 'تعذر العثور على هذا الملف - ربما تم حذفه من قبل المستخدم';
$string['explainerrors'] = 'تسرد هذه الصفحة أية ملفات موجودة حالياً في حالة خطأ. <br/>عندما يتم حذف الملفات في هذه الصفحة لن تكون قادرة على إعادة تقديمها ولن يتم عرض الأخطاء على المعلمين أو الطلاب';
$string['file'] = 'ملف';
$string['filedeleted'] = 'تم حذف الملف من قائمة الانتظار';
$string['filereset'] = 'تمت إعادة تعيين ملف لإعادة تقديمه إلى URKUND';
$string['fileresubmitted'] = 'ملف في قائمة انتظار لإعادة تقديم';
$string['filesresubmitted'] = '{$a} الملفات التي أعيد تقديمها';
$string['filter30'] = 'استثناء أقدم من 30 يوما';
$string['filter7'] = 'استثناء أقدم من 7 أيام';
$string['filter90'] = 'استثناء أقدم من 90 يوما';
$string['getallscores'] = 'الحصول على جميع الدرجات';
$string['getscore'] = 'الحصول على النتيجة';
$string['getscores'] = 'الحصول على عشرات';
$string['heldevents'] = 'المهام التي عقدت';
$string['heldeventsdescription'] = 'و هذه مهام لم تنته في المحاولة الأولى و كانت في قائمة الانتظار لإعادة التقديم - و هذه المهام تحول دون استكمال المهام اللاحقة وقد تحتاج إلى مزيد من التحقيق. قد لا تكون بعض هذه المهام ذات صلة بـ URKUND.';
$string['id'] = 'هو';
$string['identifier'] = 'المعرف';
$string['module'] = 'الوحدة النمطية';
$string['modulenotfound'] = 'تعذر العثور على الوحدة النمطية لـ {$a->module} مع معرف {$a->modid}.';
$string['name'] = 'اسم';
$string['nofilter'] = 'لا يوجد مرشح';
$string['noreceiver'] = 'لم يتم تحديد عنوان المستلم';
$string['optout'] = 'إلغاء الاشتراك';
$string['pending'] = 'هذا الملف في انتظار تقديمه إلى URKUND';
$string['pluginname'] = 'أوركند الانتحال المساعد';
$string['previouslysubmitted'] = 'سبق تقديمه بوصفه';
$string['processing'] = 'تم إرسال هذا الملف إلى URKUND ، في انتظار أن يكون التحليل متاحًا';
$string['receivernotvalid'] = 'هذا عنوان استقبال غير صالح.';
$string['regenerationrequested'] = 'تم وضع علامة على جميع التقارير من أجل التجديد ، وقد يستغرق الأمر بعض الوقت قبل أن تتوفر التقارير المحدثة.';
$string['report'] = 'تقرير';
$string['restrictcontent'] = 'إرسال الملفات المرفقة والنص في السطر';
$string['restrictcontentfiles'] = 'إرسال الملفات المرفقة فقط';
$string['restrictcontent_help'] = 'يمكن لـ URKUND معالجة الملفات التي تم تحميلها ولكن يمكنه أيضًا معالجة النص المضمن من مشاركات المنتدى والنص من نوع إرسال النص عبر الإنترنت. يمكنك تحديد المكونات التي تريد إرسالها إلى URKUND.';
$string['restrictcontentno'] = 'إرسال كل شيء';
$string['restrictcontenttext'] = 'إرسال النص في السطر فقط';
$string['restrictfiles'] = 'أنواع الملفات التي يجب إرسالها';
$string['resubmit'] = 'إعادة الإرسال';
$string['resubmitall'] = 'إعادة إرسال الكل مع الحالة: {$a}';
$string['resubmitclose'] = 'إعادة التقديم بعد تاريخ الإغلاق';
$string['resubmitdue'] = 'إعادة التقديم بعد تاريخ الاستحقاق';
$string['resubmittourkund'] = 'إعادة إنشاء كافة تقارير URKUND';
$string['savedconfigfailed'] = 'تم إدخال تركيبة اسم المستخدم/كلمة المرور غير صحيحة ، تم تعطيل URKUND ، الرجاء المحاولة مرة أخرى.';
$string['savedconfigsuccess'] = 'حفظ إعدادات السرقة الأدبية';
$string['scoreavailable'] = 'تمت معالجة هذا الملف بواسطة URKUND ويتوفر الآن تقرير.';
$string['scorenotavailableyet'] = 'لم تتم معالجة هذا الملف بواسطة URKUND حتى الآن.';
$string['sendfiles'] = 'إرسال الملفات في قائمة الانتظار';
$string['showall'] = 'إظهار جميع الأخطاء';
$string['showwhencutoff'] = 'بعد تاريخ قطع النشاط';
$string['showwhendue'] = 'بعد تاريخ استحقاق النشاط';
$string['similarity'] = 'أوركند';
$string['status'] = 'منزلة';
$string['studentdisclosure'] = 'إفصاح الطالب';
$string['studentdisclosuredefault'] = 'سيتم إرسال جميع الملفات التي تم تحميلها إلى خدمة الكشف عن السرقة الأدبية URKUND ، إذا كنت ترغب في منع استخدام المستند الخاص بك كمصدر للتحليل خارج هذا الموقع من قبل منظمات أخرى يمكنك استخدام رابط الانسحاب المقدم بعد إنشاء التقرير.';
$string['studentdisclosure_help'] = 'سيتم عرض هذا النص لجميع الطلاب على صفحة تحميل الملف.';
$string['studentemailcontent'] = 'الملف الذي أرسلته إلى {$a->modulename} في {$a->coursename} تمت معالجته الآن بواسطة أداة الانتحال URKUND. {$a->modulelink} إذا كنت ترغب في منع استخدام المستند كمصدر للتحليل خارج هذا الموقع من قبل منظمات أخرى ، يمكنك استخدام هذا الرابط لإلغاء الاشتراك:. {$a->optoutlink}';
$string['studentemailcontentnoopt'] = 'الملف الذي أرسلته إلى {$a->modulename} في {$a->coursename} تمت معالجته الآن بواسطة أداة الانتحال URKUND. {$a->modulelink}';
$string['studentemailsubject'] = 'الملف الذي تمت معالجته بواسطة URKUND';
$string['submitondraft'] = 'إرسال الملف عند تحميله لأول مرة';
$string['submitonfinal'] = 'إرسال الملف عندما يرسل الطالب لوضع العلامات';
$string['timesubmitted'] = 'الوقت الذي قُدم فيه';
$string['toolarge'] = 'هذا الملف كبير جداً بالنسبة لـ URKUND لمعالجة';
$string['unknownwarning'] = 'حدث خطأ أثناء محاولة إرسال هذا الملف إلى URKUND';
$string['unsupportedfiletype'] = 'هذا النوع من الملفات غير معتمد من قبل URKUND';
$string['updateallowedfiletypes'] = 'تحديث أنواع الملفات المسموح بها وحذف سجلات urkund المرتبطة بالأنشطة المحذوفة.';
$string['urkund'] = 'أوركند الانتحال المساعد';
$string['urkund_advanceditems'] = 'مجموعة من الإعدادات للنظر في المتقدمة';
$string['urkund_advanceditems_help'] = 'سيتم عرض قائمة الإعدادات التي تم تعيينها على النحو المتقدم هنا ، كما هو متقدم في إعدادات الوحدة النمطية. وإذا كان الأمر كذلك ، فإنها سوف تكون مخفية أيضا عن المعلمين إذا لم يكن لديهم القدرة على \'urkund: advancedsettings\'.';
$string['urkund:advancedsettings'] = 'السماح للمعلم بعرض إعدادات الوحدة المتقدمة من URKUND';
$string['urkund_api'] = 'عنوان تكامل URKUND';
$string['urkund_api_help'] = 'هذا هو عنوان واجهة برمجة تطبيقات URKUND';
$string['urkunddebug'] = 'تصحيح الأخطاء';
$string['urkunddefaults'] = 'الإعدادات الافتراضية لـ URKUND';
$string['urkunddefaults_assign'] = 'إعدادات التعيين الافتراضية';
$string['urkunddefaults_forum'] = 'إعدادات المنتدى الافتراضية';
$string['urkunddefaults_hsuforum'] = 'إعدادات hsuforum الافتراضية';
$string['urkunddefaults_workshop'] = 'إعدادات ورشة العمل الافتراضية';
$string['urkund_draft_submit'] = 'متى يجب تقديم الملف';
$string['urkund:enable'] = 'السماح للمعلم لتمكين/تعطيل URKUND داخل نشاط';
$string['urkund_enableoptout'] = 'إظهار ارتباط إلغاء الاشتراك';
$string['urkund_enableoptoutdesc'] = 'سيؤدي تعطيل هذا إلى إزالة خيار كشف أو إخفاء محتوى نصوصهم (حسب الإعداد الافتراضي) إذا تم العثور عليه كمطابقة في أوراق طلاب العملاء الآخرين (“opt-out” و “opt-out”). من خلال إلغاء تنشيط هذه الميزة ، فإنك تقر بأنك ستتحمل المسؤولية عن إدارة حقوق الطبع والنشر لطلابك ، وأن ذلك لا يتعارض مع القوانين المعمول بها في بلدك.';
$string['urkund_enableplugin'] = 'تمكين أوركند ل {$a}';
$string['urkundexplain'] = 'لمزيد من المعلومات حول هذا البرنامج المساعد انظر: <a href="http://www.urkund.com/en" target="_blank">http://www.urkund.com/int/en/</a>';
$string['urkundfiles'] = 'ملفات أوركند';
$string['urkund_hidefilename'] = 'إخفاء اسم ملف الإرسال';
$string['urkund_hidefilenamedesc'] = 'سيؤدي تمكين هذا إلى تمرير اسم ملف عام إلى URKUND حتى لا يتمكن الطلاب من رؤية اسم الملف لأي مصادر تطابق إرسال موجود.';
$string['urkund_lang'] = 'لغة';
$string['urkund_lang_help'] = 'رمز اللغة المقدم من URKUND';
$string['urkund_password'] = 'كلمة السر';
$string['urkund_password_help'] = 'كلمة المرور التي يوفرها URKUND للوصول إلى واجهة برمجة التطبيقات';
$string['urkund_receiver'] = 'عنوان المستلم';
$string['urkund_receiver_help'] = 'هذا هو العنوان الفريد المقدم من URKUND للمعلم';
$string['urkund:resetfile'] = 'السماح للمعلم بإعادة إرسال الملف إلى URKUND بعد حدوث خطأ';
$string['urkund:resubmitallfiles'] = 'السماح للمعلم بإعادة إرسال جميع الملفات إلى URKUND';
$string['urkund_resubmit_on_close'] = 'إعادة التقديم عند الإغلاق';
$string['urkund_resubmit_on_close_desc'] = 'إعادة تقديم العمل إلى URKUND عند إغلاق فترة التقديم.';
$string['urkund_resubmit_on_close_help'] = 'سيؤدي تمكين هذا الخيار إلى إرسال الطلبات إلى URKUND عند إغلاق فترة تقديم المهمة.';
$string['urkund_show_student_report'] = 'إظهار تقرير التشابه للطالب';
$string['urkund_show_student_report_help'] = 'و يقدم تقرير التشابه توزيعا لل أجزاء التي تم انحرابها من الطلب و الموقع الذي رأت فيه URKUND لأول مرة هذا المحتوى';
$string['urkund_show_student_score'] = 'إظهار درجة التشابه للطالب';
$string['urkund_show_student_score_help'] = 'درجة التشابه هي النسبة المئوية للإرسال التي تمت مطابقتها مع محتوى آخر.';
$string['urkund_studentemail'] = 'إرسال بريد إلكتروني للطالب';
$string['urkund_studentemail_help'] = 'سيؤدي ذلك إلى إرسال رسالة بريد إلكتروني إلى الطالب عند معالجة ملف لإعلامه بوجود تقرير ، ويتضمن البريد الإلكتروني أيضًا رابط إلغاء الاشتراك.';
$string['urkund_username'] = 'اسم المستخدم';
$string['urkund_username_help'] = 'اسم المستخدم الذي يقدمه URKUND للوصول إلى واجهة برمجة التطبيقات';
$string['urkund:viewreport'] = 'السماح للمعلم بعرض التقرير الكامل من URKUND';
$string['useurkund'] = 'تمكين URKUND';
$string['waitingevents'] = 'هناك مهام {$a->countallevents} تنتظر cron و {$a->countheld} تقام مهام لإعادة تقديم';
$string['wordcount'] = 'الحد الأدنى لعدد الكلمات';
$string['wordcount_help'] = 'يحدد هذا الحد الأدنى لعدد الكلمات المطلوبة للنص المضمن (مشاركات المنتدى ونوع المهمة عبر الإنترنت) قبل إرسال المحتوى إلى URKUND.';
