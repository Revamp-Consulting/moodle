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

$string['api_secret'] = 'سر واجهة برمجة التطبيقات';
$string['api_secret_help'] = 'API سر المقدمة من Unicheck لتنشيط البرنامج المساعد موودل. يمكنك العثور عليه على <a href="https://corp.unicheck.com/profile/apisettings">https://corp.unicheck.com/profile/apisettings</a>';
$string['archive:limitreachedfulldescription'] = 'هناك المزيد من المستندات في الملف “{$a->filename}” ولكن لم يتم تحليلها لأن الحد الأقصى للمستندات التي سيتم تحليلها داخل ملف مضغوط هو {$a- > max_المدعومة_count}. يمكنك التحقق من ذلك مع مسؤول تثبيت Moodle هذا لتعديل هذه القيمة';
$string['archive:limitreachedshortdescripton'] = 'لم يتم تحليل جميع الوثائق';
$string['attempts'] = 'المحاولات التي بُذلت';
$string['check_all_submitted_assignments'] = 'التحقق من طلبات التعيين التي تم تسليمها بالفعل';
$string['check_all_submitted_assignments_help'] = 'في حالة تعطيل Unicheck أو إذا كنت تريد إنشاء تقارير عن عمليات الإرسال السابقة ، قم بتمكين هذا الخيار وحفظ إعدادات المهمة. سيؤدي ذلك إلى إجراء فحص إجمالي لجميع الأعمال (الملفات و/أو النص) المقدمة للتصنيف. سيبدأ الفحص بعد بضع دقائق بعد تمكين الخيار.';
$string['check_confirm'] = 'هل أنت متأكد من أنك تريد البدء في التحقق من قبل Unicheck الانتحال المساعد ؟';
$string['check_file'] = 'بدء المسح الضوئي';
$string['check_start'] = 'أصالة unicheck الدرجات في التقدم';
$string['check_type'] = 'مصادر للمقارنة';
$string['check_type_help'] = 'أ) الإنترنت - جمع الإنترنت المباشر من المليارات من الموارد على الإنترنت (المقالات ، صفحات الويب ، مشاركات المدونة ، الأخبار ، الملفات وما إلى ذلك). ويشمل هذا المصدر منشورات الوصول المفتوح في المستودعات والمجلات والمنشورات على المواقع الشخصية authors\'. <br>ب) مكتبة Unicheck المؤسسية - مجموعة من الطلبات الطلابية التي تحتفظ بها هذه المؤسسة. تتم إضافة الملفات إلى المجموعة فقط عند تمكين الخيار “إضافة إلى مكتبة مؤسسية Unicheck”. <br>ج) قاعدة بيانات خارجية - مصادر بيانات نصية إضافية تحتفظ بها هذه المؤسسة (أي بيانات الطلاب التاريخية).';
$string['client_id'] = 'معرف العميل';
$string['client_id_help'] = 'معرف العميل المقدم من قبل Unicheck لتحديد حساب Unicheck. يمكنك العثور عليه على <a href="https://corp.unicheck.com/profile/apisettings">https://corp.unicheck.com/profile/apisettings</a>';
$string['cronwarning'] = 'و < a href = ".. /.. /admin/cron.php “> لم يتم تشغيل البرنامج النصي صيانة cron.php</a> لمدة 30 دقيقة على الأقل - يجب تكوين كرون للسماح Unicheck بالعمل بشكل صحيح.';
$string['defaultsdesc'] = 'الإعدادات الافتراضية للمهام الجديدة: اختر من الخيارات المجاورة للعناصر التالية لتكوين الإعدادات الافتراضية للتعيينات الجديدة. يمكن للمدرسين ضبط الإعدادات المتاحة في المهام';
$string['defaultupdated'] = 'تم تحديث القيم الافتراضية';
$string['delete'] = 'حذف';
$string['deletedwarning'] = 'تعذر العثور على هذا الملف - ربما تم حذفه من قبل المستخدم';
$string['draft_submit'] = 'متى يجب إرسال الملف إلى Unicheck';
$string['enable_api_logging'] = 'تمكين تسجيل واجهة برمجة التطبيقات';
$string['enable_api_logging_help'] = 'حدد هذا المربع لتمكين تسجيل واجهة برمجة التطبيقات Unicheck في مثيل Moodle هذا. يعرض هذا الخيار البيانات الأولية للطلب/الاستجابة إلى Unicheck API';
$string['enable_mod_assign'] = 'تمكين Unicheck في نشاط التعيين';
$string['enable_mod_assign_help'] = 'تمكين خدمة Unicheck السرقة الأدبية لنشاط المهمة (دعم عمليات إرسال النصوص والملفات عبر الإنترنت)';
$string['enable_mod_forum'] = 'تمكين Unicheck في نشاط المنتدى';
$string['enable_mod_forum_help'] = 'تمكين خدمة Unicheck الانتحال لنشاط المنتدى (الردود النصية وتقديم الملفات المدعومة)';
$string['enable_mod_workshop'] = 'تمكين Unicheck في نشاط ورشة العمل';
$string['enable_mod_workshop_help'] = 'تمكين خدمة السرقة الأدبية Unicheck لنشاط ورشة العمل (دعم إرسال النصوص والملفات)';
$string['enable_plugin'] = 'تمكين خدمة السرقة الأدبية Unicheck';
$string['enable_plugin_help'] = 'حدد هذا المربع لتمكين خدمة السرقة الأدبية Unicheck في مثيل Moodle هذا.';
$string['event:api_called'] = 'طلب واجهة برمجة التطبيقات';
$string['event:api_user_created'] = 'المستخدم الذي تم إنشاؤه';
$string['event:archive_files_checked'] = 'ملفات الأرشيف تم التحقق منها';
$string['event:archive_files_unpacked'] = 'ملفات الأرشيف غير معبأة وجاهزة لفحص التشابه';
$string['event:archive_files_uploaded'] = 'أرشيف الملفات التي تم تحميلها';
$string['event:callback_accepted'] = 'تم قبول رد الاتصال';
$string['event:error_handled'] = 'تم التعامل مع الخطأ';
$string['event:file_similarity_check_completed'] = 'اكتمل التحقق من التشابه';
$string['event:file_similarity_check_failed'] = 'فشل التحقق من التشابه';
$string['event:file_similarity_check_started'] = 'بدأ التحقق من التشابه';
$string['event:file_upload_completed'] = 'اكتمل تحميل الملف';
$string['event:file_upload_failed'] = 'فشل تحميل الملف';
$string['event:file_upload_started'] = 'بدأ تحميل الملف';
$string['exclude_citations'] = 'استبعاد المراجع والاقتباسات';
$string['exclude_citations_help'] = 'تمكين هذا الخيار لتحديد واستبعاد المراجع والاستشهادات. Unicheck يحدد الاستشهادات وفقا للقواعد الموضحة في APA ، MLA ، شيكاغو ، Turabian ، هارفارد أدلة. سيتم وضع علامة على الاستشهادات باللون الأزرق وسيتم وضع علامة على المراجع باللون البنفسجي. سيتم استبعاد هذه العناصر من مجموع درجات التشابه.';
$string['exclude_self_plagiarism'] = 'استبعاد الانتحال الذاتي';
$string['exclude_self_plagiarism_help'] = 'تمكين هذا الخيار لاستبعاد الانتحال الذاتي في نفس الدورة. لا يزال يتم الإبلاغ عن المباريات مع المهام من دورات أخرى. <br>يجب تفعيل هذا الخيار قبل بدء تقديم الطلبات ، ويجب عدم تغييره بعد ذلك.';
$string['explainerrors'] = 'تسرد هذه الصفحة أية ملفات موجودة حالياً في حالة خطأ. <br/>عندما يتم حذف الملفات في هذه الصفحة لن تكون قادرة على إعادة تقديمها ولن يتم عرض الأخطاء على المعلمين أو الطلاب';
$string['external_database'] = 'قاعدة بيانات خارجية';
$string['file'] = 'ملف';
$string['filedeleted'] = 'تم حذف الملف من قائمة الانتظار';
$string['filereset'] = 'تمت إعادة تعيين ملف لإعادة إرساله إلى Unicheck';
$string['fileresubmitted'] = 'ملف في قائمة انتظار لإعادة تقديم';
$string['generalinfo'] = 'معلومات عامة';
$string['getscore'] = 'الحصول على النتيجة';
$string['heldevents'] = 'المهام التي عقدت';
$string['heldeventsdescription'] = 'هذه مهام لم تكتمل في المحاولة الأولى وتم وضعها في قائمة الانتظار لإعادة التقديم - وهذا يمنع انتهاء المهام اللاحقة وقد تحتاج إلى مزيد من التحقيق. بعض هذه المهام قد لا تكون ذات صلة لـ Unicheck.';
$string['id'] = 'هو';
$string['identifier'] = 'المعرف';
$string['max_100000_words'] = 'يجب أن يكون الملف (الملفات) لا يزيد عن 100 000 كلمة ولا يزيد حجمها عن 70 ميغابايت';
$string['max_supported_archive_files_count'] = 'الحد الأقصى لعدد الملفات المراد فحصها في الأرشيف';
$string['max_supported_archive_files_count_help'] = 'حدد الحد الأقصى لعدد الملفات التي سيتم مراجعتها بواسطة Unicheck. سيقوم النظام باختيار أنواع الملفات التي يدعمها Unicheck فقط وسيقوم بمعالجة الملفات واحدًا تلو الآخر. التنسيقات المدعومة: ZIP ، RAR.';
$string['min_30_words'] = 'مطلوب 30 كلمة على الأقل';
$string['module'] = 'الوحدة النمطية';
$string['my_library'] = 'مكتبة';
$string['name'] = 'اسم';
$string['no_index_files'] = 'إضافة طلبات إلى المكتبة المؤسسية';
$string['no_index_files_help'] = 'تتم إضافة طلبات الطلاب إلى المكتبة المؤسسية الخاصة فقط عند تمكين هذا الخيار. تتم مقارنة الطلبات الجديدة للطلاب مع الأعمال المخزنة في هذه المكتبة المؤسسية ، بالإضافة إلى الإنترنت. تتكون هذه المكتبة فقط من أوراق مقدمة من طلاب هذه المؤسسة ولا يتم تقاسمها مع مؤسسات أخرى.';
$string['noreceiver'] = 'لم يتم تحديد عنوان المستلم';
$string['pending'] = 'هذا الملف في انتظار تقديمه إلى Unicheck';
$string['plagiarism'] = 'الانتحال المحتمل';
$string['plagiarismcheckerid'] = 'معرف Unicheck: {$a->id}';
$string['plagiarism_run_success'] = 'تم إرسال الملف لفحص السرقة الأدبية';
$string['pluginname'] = 'Unicheck الانتحال المساعد';
$string['previouslysubmitted'] = 'سبق تقديمه بوصفه';
$string['processing'] = 'تم إرسال هذا الملف إلى Unicheck ، في انتظار أن يكون التحليل متاحًا';
$string['progress'] = 'المسح الضوئي غير المرغوب فيه';
$string['receivernotvalid'] = 'هذا عنوان استقبال غير صالح.';
$string['refresh'] = 'تحديث الصفحة لرؤية النتائج';
$string['report'] = 'عرض التقرير الكامل';
$string['reportready'] = 'إعداد التقرير';
$string['resubmit'] = 'إعادة الإرسال';
$string['savedconfigfailed'] = 'تم إدخال تركيبة سرية هوية العميل/واجهة برمجة التطبيقات غير صحيحة. تم تعطيل Unicheck ، يرجى المحاولة مرة أخرى.';
$string['savedconfigsuccess'] = 'حفظ إعدادات الكشف عن السرقة الأدبية';
$string['scoreavailable'] = 'تمت معالجة هذا الملف بواسطة Unicheck ويتوفر الآن تقرير.';
$string['scorenotavailableyet'] = 'لم تتم معالجة هذا الملف بواسطة Unicheck حتى الآن.';
$string['sent_student_report'] = 'إعلام الطلاب عن طريق البريد الإلكتروني';
$string['sent_student_report_help'] = 'سيحصل الطلاب على معلومات حول نتائج الشيك عبر البريد الإلكتروني.';
$string['show_student_report'] = 'إظهار تقارير التشابه للطالب';
$string['show_student_report_help'] = 'لا يرى الطلاب سوى تقارير التشابه الخاصة بهم ولا يشاهدون تقارير الطلاب الآخرين.';
$string['show_student_score'] = 'إظهار درجات التشابه للطالب';
$string['show_student_score_help'] = 'لا يرى الطلاب سوى درجات التشابه الخاصة بهم ولا يرى عشرات الطلاب الآخرين.';
$string['showwhenclosed'] = 'عند إغلاق النشاط';
$string['similarity'] = 'تشابه';
$string['similarity_sensitivity'] = 'استبعاد المصادر التي تحتوي على تطابق أقل من (%)';
$string['similarity_sensitivity_help'] = 'المصادر التي لديها أقل من التشابه المحدد ٪ لن يتم تضمينها في مجموع درجات التشابه.';
$string['similarity_words_sensitivity'] = 'استبعاد المصادر التي تحتوي على تطابق أقل من (كلمات)';
$string['similarity_words_sensitivity_help'] = 'المصادر التي لديها أقل من عدد محدد من الكلمات (8 كحد أدنى) لن يتم تضمينها في مجموع درجات التشابه.';
$string['status'] = 'منزلة';
$string['studentdisclosure'] = 'تعريف الطلاب على خدمة السرقة الأدبية Unicheck';
$string['studentdisclosuredefault'] = 'سيتم إرسال جميع الملفات التي تم تحميلها إلى نظام الكشف عن الانتحال Unicheck.';
$string['studentdisclosure_help'] = 'سيرى الطلاب هذه الرسالة عند تحميل ملف في مهمة ، حيث يتم تمكين Unicheck.';
$string['studentemailcontent'] = 'تم بالفعل معالجة الملف الذي أرسلته إلى {$a->modulename} في {$a->coursename} بواسطة نظام الكشف عن الانتحال Unicheck';
$string['studentemailsubject'] = 'الملف الذي تمت معالجته بواسطة Unicheck';
$string['submitondraft'] = 'إرسال الملف عند تحميله لأول مرة';
$string['submitonfinal'] = 'إرسال الملف عندما يرسله الطالب للتصنيف';
$string['sync_failed'] = 'حاول مزامنة الملفات غير المجهزة';
$string['toolarge'] = 'هذا الملف كبير جدًا على Unicheck لمعالجة';
$string['ufiles'] = 'ملفات Unicheck';
$string['unicheck'] = 'Unicheck الانتحال المساعد';
$string['unicheck:changeaddsubmissiontolibrarysetting'] = 'السماح بتمكين/تعطيل إضافة التقديمات إلى المكتبة المؤسسية';
$string['unicheck:changecheckalreadysubmittedassignmentsetting'] = 'السماح بتمكين/تعطيل التحقق الذي تم تسليمه بالفعل';
$string['unicheck:changeenableunichecksetting'] = 'السماح بتمكين/تعطيل خدمة السرقة الأدبية Unicheck في الأنشطة';
$string['unicheck:changeexcludecitationssetting'] = 'السماح بتمكين/تعطيل استبعاد المراجع والاستشهادات';
$string['unicheck:changeexcludeselfplagiarismsetting'] = 'السماح بتمكين/تعطيل استبعاد الانتحال الذاتي في الدورة';
$string['unicheck:changemaxsupportedarchivefilescountsetting'] = 'السماح بتغيير الحد الأقصى لعدد الملفات ليتم التحقق منها في الأرشيف';
$string['unicheck:changesensitivitypercentagesetting'] = 'السماح بالتغيير باستبعاد المصادر ذات المطابقة أقل من (%)';
$string['unicheck:changesentstudentreportsetting'] = 'السماح بتمكين/تعطيل تقرير الطالب المرسل عبر البريد الإلكتروني';
$string['unicheck:changeshowstudentreportsetting'] = 'السماح بتمكين/تعطيل تقارير تشابه العرض إلى الطالب';
$string['unicheck:changeshowstudentscoresetting'] = 'السماح بتمكين/تعطيل علامات تشابه العرض إلى الطالب';
$string['unicheck:changesourcesforcomparisonsetting'] = 'السماح بمصادر التغيير للمقارنة';
$string['unicheck:changewordsensitivitysetting'] = 'السماح بتغيير استبعاد المصادر مع تطابق أقل من (الكلمات)';
$string['unicheck:checkfile'] = 'السماح ملف التحقق للتشابه';
$string['unicheckdebug'] = 'تصحيح الأخطاء';
$string['unicheckdefaults'] = 'افتراضيات Unicheck';
$string['unicheck_enable'] = 'تمكين المكون الإضافي Unicheck';
$string['unicheck:enable'] = 'السماح لتمكين/تعطيل Unicheck داخل نشاط';
$string['unicheck_lang'] = 'لغة';
$string['unicheck_lang_help'] = 'رمز اللغة المقدمة من قبل Unicheck';
$string['unicheck:resetfile'] = 'السماح بإعادة إرسال الملف إلى Unicheck بعد حدوث خطأ';
$string['unicheck_settings_url_text'] = 'فتح حساب المشرف unicheck.com لعرض/نسخ معرف العميل/أبي سر';
$string['unicheck:vieweditreport'] = 'السماح بتحرير التقرير الكامل من Unicheck';
$string['unicheck:viewreport'] = 'السماح بعرض التقرير الكامل من Unicheck';
$string['unicheck:viewsimilarity'] = 'السماح لعرض قيمة التشابه من Unicheck';
$string['unknownwarning'] = 'حدث خطأ عند محاولة إرسال هذا الملف إلى Unicheck';
$string['unsupportedfiletype'] = 'هذا النوع من الملفات غير معتمد من قبل Unicheck';
$string['upload_error'] = 'خطأ في تحميل الملف';
$string['uploading'] = 'تحميل';
$string['use_assign_desc_param'] = 'لإلغاء قفل إعدادات Unicheck';
$string['use_assign_desc_value'] = 'تعيين إعدادات المشاركات → تتطلب الطلاب انقر فوق زر إرسال = نعم';
$string['use_unicheck'] = 'تمكين خدمة السرقة الأدبية Unicheck';
$string['use_unicheck_help'] = 'سيتم التحقق تلقائيا من أوجه التشابه بعد تقديم الطلبات مباشرة.';
$string['validation:min_numeric_value'] = 'لا يمكن أن يكون الرقم أقل من {$a}';
$string['waitingevents'] = 'هناك مهام {$a->countallevents} تنتظر cron و {$a->countheld} تقام مهام لإعادة تقديم';
$string['web'] = 'إنترنت';
$string['web_and_my_lib_and_external_db'] = 'إنترنت + مكتبة + قاعدة بيانات خارجية';
$string['web_and_my_library'] = 'إنترنت + مكتبة';
