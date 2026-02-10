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

$string['allfileschecked'] = 'تحقق من حالة جميع المستندات على خادم PlagScan';
$string['allowgroups'] = 'السماح بفئات';
$string['allowgroups_help'] = 'اكتب اسم الفئة الذي يسمح لك باستخدام PlagScan (مثال: category1 ، category2 ،...). اترك الحقل فارغًا للسماح لجميع الفئات';
$string['always'] = 'دائما';
$string['analyze'] = 'حلل';
$string['api_language'] = 'لغة التقرير';
$string['api_language_help'] = 'سيتم تنزيل جميع تقارير PlagScan بهذه اللغة.';
$string['assignments'] = 'المهام';
$string['autodel'] = 'الحفظ التلقائي للمستند';
$string['autodescription'] = 'تحليل الوثائق تلقائيا عند اقتراب الموعد النهائي';
$string['autodescriptionsubmitted'] = 'تم تحميل الملفات تلقائيًا إلى Plagscan على {$a} - قم بالتبديل إلى وضع \'manualRPHTQ @testthistranslatequote .com لإعادة إرسال المستندات الفردية';
$string['autostart'] = 'الشيكات الانتحال التلقائي';
$string['badcredentials'] = 'لم يتعرف PlagScan على تفاصيل الحساب - يرجى التحقق مما إذا كان عنوان URL للخادم واسم المستخدم ({$a->user}) ومفتاح API ورقم الإصدار ({$a->version}) صحيحًا';
$string['callback_check'] = 'تحقق من تكوين رد الاتصال';
$string['callback_help'] = 'يعد تكوين رد الاتصال مهمًا للحصول على نتائج التقارير عند إنشائها ومزامنتها مع قاعدة بيانات Moodle';
$string['callback_notchecked'] = 'لم يتم التحقق من تكوين رد الاتصال';
$string['callback_setup'] = 'تم إعداد رد الاتصال';
$string['callback_working'] = 'يتم قبول تكوين رد الاتصال';
$string['checkallfilestatus'] = 'تحديث حالة كافة الملفات المقدمة';
$string['checkalltextstatus'] = 'تحديث حالة جميع محتويات النص المقدمة';
$string['checkstatus'] = 'التحقق من الحالة';
$string['checkthis'] = 'إرسال المحتوى (النص عبر الإنترنت) إلى Plagscan';
$string['checkthis2'] = 'إعادة إرسال المحتوى (النص عبر الإنترنت) إلى Plagscan';
$string['checkthis3'] = 'التحقق من حالة المحتوى عبر الإنترنت';
$string['compareinternet'] = 'سياسة البيانات';
$string['connectionfailed'] = 'فشل الاتصال بملقم PlagScan';
$string['cron_help'] = 'إذا قمت بإعادة تعيين ملفات مكررة مهمة كرون يمكن إرسالها إلى PlagScan';
$string['cron_normal'] = 'يتم قبول تكوين cronjob';
$string['cron_reset'] = 'تمت إعادة تعيين مهمة كرون';
$string['cron_reset_link'] = 'إعادة تعيين كرون';
$string['cron_running1'] = 'يتم تشغيل وظيفة كرون منذ';
$string['cron_running2'] = 'لإعادة تعيين انقر فوق';
$string['data_policy'] = 'سياسة البيانات';
$string['datapolicyhelp'] = 'مشاركة مستنداتي للتحليل مع (مقارنة مع)';
$string['datapolicyhelp_help'] = 'مشاركة مستنداتي للتحليل مع (مقارنة مع)';
$string['docxemail'] = 'إنشاء تقرير docx والبريد الإلكتروني';
$string['docxgenerate'] = 'إنشاء تقرير.docx فقط';
$string['docxnone'] = 'لا تقم بإنشاء تقرير.docx';
$string['donotgenerate'] = 'لا تولد';
$string['downloadreport'] = 'تنزيل تقرير.docx';
$string['email_policy'] = 'سياسة البريد الإلكتروني';
$string['email_policy_always'] = 'إرسال جميع التقارير بالبريد الإلكتروني';
$string['email_policy_ifred'] = 'البريد الإلكتروني فقط في حالة الإشارة إلى مستوى أحمر';
$string['email_policy_never'] = 'عدم إرسال التقارير بالبريد الإلكتروني';
$string['email_policy_notification_account'] = 'إعلام عن بيانات اعتماد جديدة';
$string['email_policy_notification_account_help'] = 'من <b>خلال تفعيل مربع الاختيار</b>، سيتم إرسال جميع <b>بيانات اعتماد الحساب</b>الجديد لك على الفور.';
$string['english'] = 'إنجليزي';
$string['error_involving_assistant'] = 'خطأ في محاولة إشراك المساعد في تقديم';
$string['filechecked'] = 'تم التحقق من حالة المستند على خادم Plagscan';
$string['filesassociated'] = 'سيتم تحميل المستند إلى الحساب \'RPHT 1@testthistranslate.com \\';
$string['filesubmitted'] = 'يتم تقديم الوثيقة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com إلى Plagscan';
$string['filetypeunsupported'] = 'نوع المستند \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com هو ملف غير معتمد من قبل خادم PlagScan';
$string['french'] = 'فرنسية';
$string['generaldatabase'] = 'مقارنة مع قاعدة البيانات العامة';
$string['generateemail'] = 'إنشاء وإرسال بريد إلكتروني';
$string['generateonly'] = 'إنشاء فقط';
$string['german'] = 'ألمانية';
$string['handledocx'] = 'خيار Docx';
$string['if_plagiarism_level'] = 'بلاجليفيل الأحمر فقط';
$string['individualaccounts'] = 'حسابات المعلمين الفردية';
$string['invalidupload'] = 'لم يقبل خادم Plagscan الملف {$a->filename}. وكان الرد: {$a->content}';
$string['maxfilesize'] = 'الحد الأقصى لحجم الملف';
$string['max_file_size'] = 'الحد الأقصى لحجم الملف';
$string['maxfilesize_help'] = 'حجم الملف كبير جداً ولا يمكن تحميله. القيمة الموصى بها هي 1000000.';
$string['months'] = 'بعد ستة أشهر';
$string['myinstitution'] = 'مقارنة بقاعدة بيانات المؤسسة';
$string['never'] = 'أبدا';
$string['neverdelete'] = 'عدم حذف';
$string['newexplain'] = 'لمزيد من المعلومات حول هذا البرنامج المساعد ، انظر:';
$string['newrp_redirect'] = 'ستقوم بإعادة توجيه تلقائي';
$string['newrp_wait'] = 'الرجاء الانتظار ، نحن نقوم بإنشاء الرابط';
$string['nodeadlinewarning'] = 'تحذير: تم تحديد إرسال تلقائي إلى Plagscan دون الإشارة إلى موعد نهائي لهذا الواجب';
$string['nomultipleaccounts'] = 'استخدام حسابات المعلم الفردية ل PlagScan غير ممكن على هذا الخادم';
$string['nondisclosure_notice_desc'] = 'وستقدم جميع وثائق عدم الإفصاح في العنوان التالي: {$a} “.<br /><br />';
$string['noone'] = 'مقارنة بمصادر الويب فقط';
$string['noonedocs'] = 'مقارنة مع الويب ومستنداتي';
$string['notprocessed'] = 'لم يحلل Plagscan هذا الملف حتى الآن';
$string['notprocessedcontent'] = 'Plagscan لم يحلل هذا النص حتى الآن';
$string['notsubmitted'] = 'لم تقدم إلى Plagscan';
$string['online_submission'] = 'تمكين PlagScan لتقديم النص عبر الإنترنت';
$string['online_submission_help'] = 'تمكين Plagscan للمهام التي يقدمها الطلاب في نص عادي';
$string['online_text_no'] = 'لا';
$string['online_text_yes'] = 'نعم';
$string['onlyassignmentwarning'] = 'تحذير: تقديم تلقائي إلى Plagscan وظائف فقط أثناء استخدام أنشطة التعيين';
$string['optin'] = 'الانتحال اختيار في';
$string['optin_explanation'] = 'اخترت أن تختار في الكشف عن السرقة الأدبية. من الآن فصاعدا ، سيتم تحميل أي مهام تقوم بتقديمها إلى خادم PlagScan لمقارنتها مع المستندات الأخرى';
$string['optout'] = 'الانسحاب من السرقة الأدبية';
$string['optout_explanation'] = 'اخترت عدم الكشف عن السرقة الأدبية. <b>لن</b> تتم مقارنة المهام المقدمة مع المستندات الأخرى المقدمة إلى خادم PlagScan';
$string['plagscan'] = 'بلاجسكان';
$string['plagscan_admin_email'] = 'البريد الإلكتروني الخاص بالمشرف';
$string['plagscan_admin_email_help'] = 'حساب المشرف الخاص بك Plagscan مسجل البريد الإلكتروني. هذا ضروري إذا قمت بربط الملفات التي تم تحميلها بحساب PlagScan الرئيسي';
$string['plagscan_API_key'] = 'مفتاح API';
$string['plagscan_API_key_help'] = 'يمكنك رؤية مفتاح API الخاص بك على <a href="https://www.plagscan.com/apisetup" target="_blank">https://www.plagscan.com/apisetup</a>';
$string['plagscan_API_method'] = 'طريقة';
$string['plagscan_API_version'] = 'إصدار واجهة برمجة التطبيقات';
$string['plagscan_API_version_help'] = 'أحدث إصدار API الخاص بك هو <b>3.0</b>';
$string['plagscan_call_back_script'] = 'إعادة الاتصال بـ URL للنص البرمجي';
$string['plagscan_client_id'] = 'معرف العميل';
$string['plagscan_client_username'] = 'اسم مستخدم العميل';
$string['plagscan_client_username_help'] = 'اسم حسابك في Plagscan / معرف البريد الإلكتروني المسجل';
$string['plagscan:control'] = 'إرسال/إعادة إرسال بيانات PlagScan';
$string['plagscan:enable'] = 'تمكين/تعطيل PlagScan داخل acivity';
$string['plagscanerror'] = 'خطأ خادم بلاغسكان: {$a}';
$string['plagscanexplain'] = 'بلاغسكان هو مدقق الانتحال. يقارن<br />البرنامج المستندات داخل مؤسستك ومصادر الويب الخارجية. <br/>للاستفادة من هذا البرنامج المساعد ، سوف تحتاج إلى إنشاء <a href="https://www.plagscan.com" target="_blank">حساب المؤسسة</a>. <br /><br />يمكنك العثور على دليل في <a href="https://www.plagscan.com/system-integration-moodle" target="_blank">www.plagscan.com/system -integration-moodle</a>. <br />اطلب منا نسخة تجريبية مجانية <a href="mailto:pro@plagscan.com">pro@plagscan.com</a> واقرأ آخر أخبارنا على <a href="https://twitter.com/plagscan" target="_blank">تويتر</a> . يمكن الاطلاع على المعلومات<br /><br />العامة في <a href="https://www.plagscan.com" target="_blank">الموقع www.PlagScan.com<hr /></a>';
$string['plagscanmethod'] = 'إرسال';
$string['plagscan_multipleaccounts'] = 'ربط الملفات التي تم تحميلها مع';
$string['plagscan_nondisclosure_notice_email'] = 'وثائق عدم الكشف';
$string['plagscan_nondisclosure_notice_email_desc'] = 'name@example.com';
$string['plagscan_nondisclosure_notice_email_help'] = 'سيتم تسليم جميع المستندات التي تحتوي على إشعار بالحظر إلى حساب PlagScan منفصل. <b>لن تتم مشاركة</b> جميع المستندات الموجودة في الحساب مع مستخدمي المؤسسة الآخرين. <b>لا يمكن أن يكون البريد الإلكتروني الذي تم إدخاله جزءًا من حساب PlagScan آخر</b>.';
$string['plagscan_orga_repository_policy'] = 'تحقق من مستودع المؤسسة الخاص بي';
$string['plagscan_own_repository_policy'] = 'تحقق من مستنداتي في المستودع';
$string['plagscan_own_workspace_policy'] = 'تحقق من مستنداتي';
$string['plagscan_ppp_policy'] = 'تحقق من أداة منع السرقة الأدبية';
$string['plagscanserver'] = 'خادم PlagScan';
$string['plagscanserver_help'] = 'التكوين القياسي هو “<b>ssl: // api.plagscan.com/v3/</b>” أو “<b>https://api.plagscan.com/v3/</b>” إذا كان مودل يستخدم خادم وكيل.';
$string['plagscan_studentpermission'] = 'يمكن للطلاب رفض الإذن للتحميل إلى Plagscan';
$string['plagscanversion'] = '2.3';
$string['plagscan:viewfullreport'] = 'عرض/تحميل تقارير PlagScan';
$string['plagscan_web_policy'] = 'مقارنة مع مصادر ويب';
$string['pluginname'] = 'بلاغسكان';
$string['process_checking'] = 'يتم تحليل الملف...';
$string['psreport'] = 'تقرير PS';
$string['red'] = 'يبدأ بلاجيليفيل الأحمر في';
$string['report'] = 'تقرير';
$string['report_retrieve_error'] = 'حدث خطأ أثناء استرداد التقرير. قد لا يكون لدى المستخدم حق الوصول إلى هذا التقرير';
$string['report_type'] = 'نوع التقرير:';
$string['resubmit'] = 'إعادة الإرسال إلى Plagscan';
$string['runalways'] = 'ابدأ فورًا';
$string['runautomatic'] = 'تبدأ مباشرة بعد تاريخ الاستحقاق الأول';
$string['runduedate'] = 'تبدأ مباشرة بعد كل تواريخ الاستحقاق';
$string['runmanual'] = 'بدء التشغيل يدويًا';
$string['save'] = 'أنقذ';
$string['savedapiconfigerror'] = 'حدث خطأ أثناء تحديث إعدادات PlagScan';
$string['savedconfigsuccess'] = 'تم حفظ إعدادات Plagscan بنجاح';
$string['sendqueuedsubmissions'] = 'إرسال الملفات في قائمة الانتظار إلى Plagscan لفحص السرقة الأدبية';
$string['serverconnectionproblem'] = 'مشكلة في الاتصال بخادم PlagScan';
$string['serverrejected'] = 'رفض خادم PlagScan هذا الملف - الملف مكسور أو محمي.';
$string['settings_cancelled'] = 'تم إلغاء إعدادات مكافحة الانتحال الأدبي';
$string['settingsfor'] = 'تحديث إعدادات الحساب \'RPHT 1@testthistranslate.com \\';
$string['settingsreset'] = 'لوشن شكلي';
$string['settings_saved'] = 'تم حفظ إعدادات مكافحة الانتحال بنجاح';
$string['show_to_students'] = 'مشاركة النتائج مع الطلاب';
$string['show_to_students_actclosed'] = 'بعد تاريخ الاستحقاق';
$string['show_to_students_always'] = 'دائما';
$string['show_to_students_help'] = 'يمكن لجميع المشاركين الاطلاع على نتائج تحليل PlagScan.';
$string['show_to_students_links'] = 'المستوى الأعلى والتقارير';
$string['show_to_students_never'] = 'أبدا';
$string['show_to_students_opt2'] = 'مشاركة هذه النتائج';
$string['show_to_students_opt2_help'] = 'يسمح هذا للطالب برؤية PlagLevel فقط أو التقارير الكاملة';
$string['show_to_students_plvl'] = 'بلاجليفيل';
$string['singleaccount'] = 'حساب PlagScan الرئيسي';
$string['source_percentage_default'] = '20';
$string['source_percentage_display'] = 'إخفاء مصادر الانتحال أدناه (٪)';
$string['source_percentage_display_help'] = 'يخفي المحتوى المنقوش أقل من النسبة المئوية المذكورة!';
$string['spanish'] = 'إسباني';
$string['ssty'] = 'حساسية';
$string['sstyhigh'] = 'عال';
$string['sstylow'] = 'منخفض';
$string['sstymedium'] = 'متوسطة الحجم';
$string['studentdisclosure'] = 'إفصاح الطالب';
$string['studentdisclosuredefault'] = 'سيتم إرسال جميع الملفات التي تم تحميلها إلى خدمة الكشف عن السرقة الأدبية';
$string['studentdisclosure_help'] = 'سيتم عرض هذا النص لجميع الطلاب على صفحة تحميل الملف.';
$string['studentdisclosureoptedout'] = 'لقد اخترت عدم الكشف عن الانتحال';
$string['studentdisclosureoptin'] = 'انقر هنا لاختيار في الكشف عن الانتحال';
$string['studentdisclosureoptout'] = 'انقر هنا لإلغاء الاشتراك من الكشف عن الانتحال';
$string['submit'] = 'إرسال الملف إلى Plagscan';
$string['submituseroptedout'] = 'لم يتم إرسال الملف \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com - وقد اختار المستخدم الخروج من الكشف عن الانتحال';
$string['testconnection'] = 'اختبار الاتصال';
$string['testconnection_fail'] = 'فشل الاتصال!';
$string['testconnection_success'] = 'الاتصال كان ناجحا!';
$string['textsubmitted'] = 'تم إرسال النص بنجاح!';
$string['textunsupported'] = 'خطأ غير معروف في إرسال النص';
$string['unsupportedfiletype'] = 'هذا النوع من الملفات غير معتمد من قبل PlagScan';
$string['updateyoursettings'] = 'إلى إعدادات PlagScan';
$string['useplagscan'] = 'تمكين Plagscan';
$string['useplagscan_help'] = '';
$string['useroptedout'] = 'اختيار عدم الكشف عن الانتحال';
$string['viewmatches'] = 'عرض المباريات';
$string['viewreport'] = 'عرض التقرير';
$string['wasoptedout'] = 'وقد اختار المستخدم عدم الكشف عن الانتحال';
$string['webonly'] = 'ابحث في الويب';
$string['week'] = 'بعد أسبوع واحد';
$string['weeks'] = 'بعد ثلاثة أشهر';
$string['windowsize'] = 'حجم النافذة';
$string['windowsize_help'] = 'يمثل حجم النافذة مدى دقة البحث التقني. القيمة الموصى بها هي 60.';
$string['yellow'] = 'يبدأ PlagLevel الأصفر في';
