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

$string['allownonor'] = 'السماح بتقديم أي نوع ملف ؟';
$string['allownonor_help'] = 'سيسمح هذا الإعداد بتقديم أي نوع ملف. مع تعيين هذا الخيار على & #34; نعم & #34;, سيتم التحقق من الأصالة حيثما كان ذلك ممكنا, سوف تكون المشاركات متاحة للتحميل وأدوات التغذية المرتدة GradeMark متاحة حيثما كان ذلك ممكنا.';
$string['anonblindmarkingnote'] = 'ملاحظة: تم إزالة إعداد علامات مجهول Turnitin منفصلة. سوف Turnitin استخدام Moodle\'s وضع العلامات الأعمى لتحديد إعداد العلامات المجهولة.';
$string['assigngeterror'] = 'تعذر الحصول على بيانات turnitintool2';
$string['attachrubric'] = 'إرفاق معيار قياسي بهذا الواجب';
$string['attachrubricnote'] = 'ملاحظة: سيتمكن الطلاب من عرض نماذج التقييم المرفقة ومحتواها قبل التقديم.';
$string['because'] = 'كان ذلك بسبب حذف مسؤول المهمة المعلقة من قائمة انتظار المعالجة وإحباط عملية الإرسال إلى Turnitin. <br /><strong>الملف لا يزال موجودا في Moodle ، يرجى الاتصال بمدربك. <br />يرجى الاطلاع أدناه على أي رموز خطأ :</strong>';
$string['changerubricwarning'] = 'سيؤدي تغيير أو فصل معيار قياسي إلى إزالة جميع نقاط التقييم الحالية من الأوراق في هذا الواجب ، بما في ذلك بطاقات الأداء التي تم وضع علامة عليها مسبقًا. و ستظل الدرجات الإجمالية لل أوراق المصنفة سابقا قائمة.';
$string['checkagainstnote'] = 'ملاحظة: إذا لم تقم بتحديد “نعم” لواحد على الأقل من خيارات “التحقق ضد...” أدناه ، فلن يتم إنشاء تقرير أصالة.';
$string['classupdateerror'] = 'تعذر تحديث بيانات فئة Turnitin';
$string['closebutton'] = 'قريب';
$string['code'] = 'رموز';
$string['compareinstitution'] = 'مقارنة الملفات المقدمة مع الأوراق المقدمة داخل هذه المؤسسة';
$string['config'] = 'التكوين';
$string['configupdated'] = 'تم تحديث التكوين';
$string['configureerror'] = 'يجب تكوين هذه الوحدة بشكل كامل كمسؤول قبل استخدامها ضمن دورة. يرجى الاتصال بمسؤول Moodle الخاص بك.';
$string['connecttesterror'] = 'حدث خطأ في الاتصال بـ Turnitin رسالة خطأ الإرجاع أدناه:<br />';
$string['course'] = 'دورة';
$string['coursegeterror'] = 'تعذر الحصول على بيانات الدورة التدريبية';
$string['cronsubmittedsuccessfully'] = 'التقديم: {$a->title} (ID TII: {$a->submissionid}) للمهمة في الدورة التدريبية. تم تقديم الرسالة بنجاح إلى Turnitin.';
$string['defaultinserterror'] = 'حدث خطأ عند محاولة إدراج قيمة إعداد افتراضية في قاعدة البيانات';
$string['defaults'] = 'الإعدادات الافتراضية';
$string['defaultsdesc'] = 'الإعدادات التالية هي الإعدادات الافتراضية التي تم تعيينها عند تمكين Turnitin داخل وحدة النشاط';
$string['defaultupdated'] = 'تم تحديث إعدادات Turnitin الافتراضية';
$string['defaultupdateerror'] = 'حدث خطأ عند محاولة تحديث قيمة إعداد افتراضية في قاعدة البيانات';
$string['deleteconfirm'] = 'هل تريد بالتأكيد حذف هذا الإرسال ؟ \\ n \\ nلا يمكن التراجع عن هذا الإجراء.';
$string['deleted'] = 'المحذوفة';
$string['deletesubmission'] = 'حذف الإرسال';
$string['digitalreceipt'] = 'إيصال رقمي';
$string['digital_receipt_subject'] = 'هذا هو إيصال تورنيتين الرقمي الخاص بك';
$string['draftsubmit'] = 'متى يجب تقديم الملف إلى Turnitin ؟';
$string['erater'] = 'تمكين التدقيق النحوي في القائمة الإلكترونية';
$string['erater_categories'] = 'فئات التصنيف الإلكتروني';
$string['erater_dictionary'] = 'قاموس المر الإلكتروني';
$string['erater_dictionary_en'] = 'كل من الولايات المتحدة والمملكة المتحدة القواميس الإنجليزية';
$string['erater_dictionary_engb'] = 'قاموس المملكة المتحدة باللغة الإنجليزية';
$string['erater_dictionary_enus'] = 'قاموس الولايات المتحدة الإنجليزية';
$string['erater_grammar'] = 'قواعد';
$string['erater_handbook'] = 'ETS © كتيب';
$string['erater_handbook_advanced'] = 'متقدم';
$string['erater_handbook_elementary'] = 'مدرسة ابتدائية';
$string['erater_handbook_highschool'] = 'مدرسة ثانوية';
$string['erater_handbook_learners'] = 'المتعلمين اللغة الإنجليزية';
$string['erater_handbook_middleschool'] = 'المدرسة الإعدادية';
$string['erater_mechanics'] = 'ميكانيكا';
$string['erater_spelling'] = 'تهجئة';
$string['erater_style'] = 'أسلوب';
$string['erater_usage'] = 'الاستخدام';
$string['errorcode0'] = 'لم يتم إرسال هذا الملف إلى Turnitin ، يرجى استشارة مسؤول النظام الخاص بك';
$string['errorcode1'] = 'لم يتم إرسال هذا الملف إلى Turnitin لأنه لا يحتوي على محتوى كافٍ لإنتاج تقرير أصالة.';
$string['errorcode10'] = 'لم يتم إرسال هذا الملف إلى Turnitin لأن هناك مشكلة في إنشاء الفصل في Turnitin الذي يمنع الإرسال ، يرجى مراجعة سجلات API للحصول على مزيد من المعلومات';
$string['errorcode11'] = 'لم يتم إرسال هذا الملف إلى Turnitin لأنه مفقود البيانات';
$string['errorcode12'] = 'لم يتم إرسال هذا الملف إلى Turnitin لأنه ينتمي إلى مهمة تم فيها حذف الدورة. معرف الصف: ({$a->id}) | معرف الوحدة النمطية للدورة: ({$a->cm}) | معرف المستخدم: (';
$string['errorcode13'] = 'لم يتم العثور على هذا الإرسالية - {$a->externalid} في Turnitin. غير قادر على استرداد درجة التشابه وبيانات الإرسال الأخرى.';
$string['errorcode2'] = 'لن يتم إرسال هذا الملف إلى Turnitin لأنه يتجاوز الحد الأقصى لحجم {$a->maxfilesize} المسموح به';
$string['errorcode3'] = 'لم يتم إرسال هذا الملف إلى Turnitin لأن المستخدم لم يقبل اتفاقية ترخيص المستخدم النهائي Turnitin.';
$string['errorcode4'] = 'يجب تحميل نوع ملف مدعوم لهذا الواجب. أنواع الملفات المقبولة هي ؛ .doc ، .docx ، .ppt ، .pptx ، .ppsx ، .pdf ، .txt ، .htm ، .html ، .hwp ، .odt ، .wpd ، .ps و .rtf';
$string['errorcode5'] = 'لم يتم إرسال هذا الملف إلى Turnitin لأن هناك مشكلة في إنشاء الوحدة النمطية في Turnitin التي تمنع عمليات الإرسال ، يرجى مراجعة سجلات API للحصول على مزيد من المعلومات';
$string['errorcode6'] = 'لم يتم إرسال هذا الملف إلى Turnitin لأن هناك مشكلة في تحرير إعدادات الوحدة النمطية في Turnitin الذي يمنع الإرسال ، يرجى مراجعة سجلات API للحصول على مزيد من المعلومات';
$string['errorcode7'] = 'لم يتم إرسال هذا الملف إلى Turnitin لأن هناك مشكلة في إنشاء المستخدم في Turnitin الذي يمنع الإرسال ، يرجى مراجعة سجلات API للحصول على مزيد من المعلومات';
$string['errorcode8'] = 'لم يتم إرسال هذا الملف إلى Turnitin لوجود مشكلة في إنشاء الملف المؤقت. السبب الأكثر احتمالاً هو اسم ملف غير صالح. الرجاء إعادة تسمية الملف وإعادة تحميله باستخدام تحرير الإرسال.';
$string['errorcode9'] = 'لا يمكن إرسال الملف لأنه لا يوجد محتوى يمكن الوصول إليه في تجمع الملفات المراد إرساله.';
$string['errors'] = 'أخطاء';
$string['excludebiblio'] = 'استبعاد الببليوغرافيا';
$string['excludepercent'] = 'بالمائة';
$string['excludequoted'] = 'استبعاد المواد المقتبسة';
$string['excludevalue'] = 'استبعاد المباريات الصغيرة';
$string['excludewords'] = 'كلمات';
$string['faultcode'] = 'رمز الخطأ';
$string['filedoesnotexist'] = 'تم حذف الملف';
$string['genduedate'] = 'إنشاء تقارير في تاريخ الاستحقاق (يمكن للطلاب إعادة التقديم حتى تاريخ الاستحقاق)';
$string['genimmediately1'] = 'إنشاء التقارير على الفور (لا يمكن للطلاب إعادة تقديمها)';
$string['genimmediately2'] = 'إنشاء التقارير على الفور (يمكن للطلاب إعادة تقديمها حتى تاريخ الاستحقاق): بعد إعادة تقديم {$a- > num_resubmissions} ، يتم إنشاء التقارير بعد {$a- > num_hours} ساعات';
$string['grademark'] = 'علامة الدرجات';
$string['id'] = 'هو';
$string['institutionalrepository'] = 'مستودع المؤسسات (حيثما ينطبق ذلك)';
$string['internetcheck'] = 'تحقق ضد الإنترنت';
$string['journalcheck'] = 'التحقق من المجلات والد<br />وريات والمنشورات';
$string['launchpeermarkmanager'] = 'إطلاق مدير Peermark';
$string['launchpeermarkreviews'] = 'إطلاق استعراض Peermark';
$string['launchquickmarkmanager'] = 'بدء تشغيل مدير Quickmark';
$string['launchrubricmanager'] = 'إطلاق مدير روبريك';
$string['launchrubricview'] = 'عرض المعيار القياسي المستخدم لوضع العلامات';
$string['line'] = 'خط';
$string['loadingdv'] = 'يتم الآن تحميل عارض مستندات Turnitin...';
$string['locked_message'] = 'رسالة مؤمنة';
$string['locked_message_default'] = 'هذا الإعداد مؤمن على مستوى الموقع';
$string['locked_message_help'] = 'إذا تم تأمين أي إعدادات ، تظهر هذه الرسالة لتقول السبب.';
$string['message'] = 'رسالة';
$string['messageprovider:submission'] = 'Turnitin السرقة الأدبية المساعد الإشعارات الإيصالات الرقمية';
$string['module'] = 'الوحدة النمطية';
$string['norepository'] = 'لا يوجد مستودع';
$string['norubric'] = 'لا يوجد عنوان قياسي';
$string['noscriptula'] = '(بما أنك لم تقم بتمكين جافا سكريبت ، فسيتعين عليك تحديث هذه الصفحة يدويًا قبل أن تتمكن من إجراء عملية إرسال بعد قبول اتفاقية مستخدم Turnitin)';
$string['notavailableyet'] = 'غير متوفر';
$string['notorcapable'] = 'لا يمكن إنتاج تقرير أصالة لهذا الملف.';
$string['otherrubric'] = 'استخدام معيار قياسي ينتمي إلى مدرب آخر';
$string['pending'] = 'معلق';
$string['pluginname'] = 'Turnitin السرقة الأدبية المساعد';
$string['pp_configuredesc'] = 'يجب تكوين هذه الوحدة داخل وحدة turnitintoolاثنين. الرجاء النقر < a href = {$a} /admin/settings.php? section = modsettingturnitintooltwo > هنا</a> لتكوين هذا البرنامج المساعد';
$string['pp_createsubmissionerror'] = 'حدث خطأ في محاولة إنشاء الإرسال في Turnitin';
$string['ppcronsubmissionlimitreached'] = 'لن يتم إرسال أي طلبات أخرى إلى Turnitin بواسطة تنفيذ cron هذا حيث تتم معالجة {$a} فقط لكل تشغيل';
$string['pp_digital_receipt_message'] = 'عزيزي {$a->firstname} {$a->lastname} ،<br /><br />لقد قمت بنجاح بإرسال الملف <strong>{$a- > request_title}</strong> إلى الواجب <strong>{$و- > assignment_name} {$أ- > assignment_part}</strong> في الصف <strong>{$أ- > بالطبع_fullname}</strong> على <strong>{$أ- > تقديم_ التاريخ}</strong>. معرف الإرسال الخاص بك هو <strong>{$a- > request_id}</strong>. يمكن عرض الإيصال الرقمي الكامل وطباعته من زر الطباعة/التنزيل في عارض المستندات. <br /><br />شكرا لك على استخدام تيرنيتين ،<br /><br />فريق تورنيتين';
$string['pperrorsdesc'] = 'حدثت مشكلة في محاولة تحميل الملفات أدناه إلى Turnitin. لإعادة الإرسال ، حدد الملفات التي تريد إعادة تقديمها واضغط على زر إعادة الإرسال. ثم ستتم معالجة هذه في المرة التالية التي يتم فيها تشغيل cron.';
$string['pperrorsfail'] = 'حدثت مشكلة في بعض الملفات التي حددتها ، تعذر إنشاء حدث cron جديد لهم.';
$string['pperrorssuccess'] = 'تم إعادة إرسال الملفات التي حددتها وسيتم معالجتها بواسطة cron.';
$string['ppeventsfailedconnection'] = 'لن تتم معالجة أي مهام من قبل البرنامج المساعد Turnitin الانتحال من قبل هذا التنفيذ كرون كاتصال لTurnitin لا يمكن أن تنشأ.';
$string['ppqueuesize'] = 'عدد المهام في قائمة انتظار مهام البرنامج المساعد الانتحال';
$string['pp_submission_error'] = 'أرجع Turnitin خطأ مع تقديمك:';
$string['ppsubmissionerrorseelogs'] = 'لم يتم إرسال هذا الملف إلى Turnitin ، يرجى استشارة مسؤول النظام الخاص بك';
$string['ppsubmissionerrorstudent'] = 'لم يتم إرسال هذا الملف إلى Turnitin ، يرجى استشارة معلمك للحصول على مزيد من التفاصيل';
$string['pp_updatesubmissionerror'] = 'حدث خطأ في محاولة إعادة إرسال إرسالك إلى Turnitin';
$string['privacy:metadata:core_files'] = 'يقوم Turnitin Assignment بتخزين الملفات التي تم تحميلها إلى Moodle لتشكيل تقديم Turnitin.';
$string['privacy:metadata:plagiarism_turnitin_client'] = 'لإجراء عملية إرسال بنجاح إلى Turnitin ، يجب تبادل بيانات المستخدم المحددة بين Moodle و Turnitin.';
$string['privacy:metadata:plagiarism_turnitin_client:email'] = 'يتم مشاركة عنوان البريد الإلكتروني user\'s بواسطة Moodle لتمكين إنشاء حساب Turnitin.';
$string['privacy:metadata:plagiarism_turnitin_client:firstname'] = 'يتم إرسال الاسم الأول user\'s إلى Turnitin بحيث يمكن التعرف على المستخدم.';
$string['privacy:metadata:plagiarism_turnitin_client:lastname'] = 'يتم إرسال اسم العائلة user\'s إلى Turnitin بحيث يمكن التعرف على المستخدم.';
$string['privacy:metadata:plagiarism_turnitin_client:submission_filename'] = 'يتم إرسال اسم الملف المقدم إلى تورنتين بحيث يمكن التعرف عليه.';
$string['privacy:metadata:plagiarism_turnitin_client:submission_title'] = 'يتم إرسال عنوان الطلب إلى تورنتين بحيث يمكن التعرف عليه.';
$string['privacy:metadata:plagiarism_turnitin_files'] = 'المعلومات التي تربط تقديم الموودل إلى تقديم Turnitin.';
$string['privacy:metadata:plagiarism_turnitin_files:attempt'] = 'طابع زمني يشير إلى متى عرض المستخدم ردود الفعل على تقديمها.';
$string['privacy:metadata:plagiarism_turnitin_files:grade'] = 'الدرجة التي يطبقها المعلم على التقديم.';
$string['privacy:metadata:plagiarism_turnitin_files:lastmodified'] = 'طابع زمني يشير إلى متى قام المستخدم بتعديل إرسالهم آخر مرة.';
$string['privacy:metadata:plagiarism_turnitin_files:orcapable'] = 'يشير إلى ما إذا كان Turnitin قادرا على إنتاج تقرير الأصالة لتقديم user\'s.';
$string['privacy:metadata:plagiarism_turnitin_files:student_read'] = 'يشير إلى ما إذا كان الطالب قد قرأ تعليقاته.';
$string['privacy:metadata:plagiarism_turnitin_files:submissionscore'] = 'درجة التشابه في تقديم.';
$string['privacy:metadata:plagiarism_turnitin_files:transmatch'] = 'يشير إلى ما إذا كان Turnitin يستخدم مطابقة مترجمة لإنتاج تقرير التشابه لتقديم.';
$string['privacy:metadata:plagiarism_turnitin_files:userid'] = 'معرف المستخدم الذي قدم عملية تقديم.';
$string['queued'] = 'في قائمة الانتظار';
$string['reportgenspeed'] = 'سرعة توليد التقارير';
$string['reportgenspeed_resubmission'] = 'لقد قمت بالفعل بتقديم ورقة لهذا الواجب وتم إنشاء تقرير تشابه لتقديمه. إذا اخترت إعادة إرسال الورقة الخاصة بك ، سيتم استبدال طلبك السابق وسيتم إنشاء تقرير جديد. بعد إعادة تقديم {$a- > num_resubmissions} ، ستحتاج إلى الانتظار {$a- > num_hours} بعد ساعات من إعادة تقديم لمشاهدة تقرير التشابه الجديد.';
$string['resubmitselected'] = 'إعادة إرسال الملفات المحددة';
$string['resubmitting'] = 'إعادة تقديم';
$string['resubmittoturnitin'] = 'إعادة الإرسال إلى تيرنيتين';
$string['saveusage'] = 'حفظ تفريغ البيانات';
$string['semptytable'] = 'لم يتم العثور على نتائج.';
$string['sendqueuedsubmissions'] = 'إرسال الملفات في قائمة الانتظار من البرنامج المساعد الانتحال Turnitin';
$string['sharedrubric'] = 'معيار قياسي مشترك';
$string['showusage'] = 'إظهار تفريغ البيانات';
$string['similarity'] = 'تشابه';
$string['spapercheck'] = 'التحقق من أوراق الطلاب المخزنة';
$string['standardrepository'] = 'مستودع قياسي';
$string['student'] = 'طالب';
$string['student_notread'] = 'الطالب لم ينظر إلى هذه الورقة.';
$string['student_read'] = 'شاهد الطالب الورقة على:';
$string['studentreports'] = 'عرض تقارير الأصالة للطلاب';
$string['studentreports_help'] = 'يسمح لك بعرض تقارير أصالة Turnitin للمستخدمين الطلاب. إذا تم تعيين إلى نعم تقرير الأصالة الذي تم إنشاؤه بواسطة Turnitin متاح للطالب للعرض.';
$string['submitondraft'] = 'إرسال الملف عند تحميله لأول مرة';
$string['submitonfinal'] = 'إرسال الملف عندما يرسل الطالب لوضع العلامات';
$string['submitpapersto'] = 'تخزين أوراق الطلاب';
$string['submitpapersto_help'] = '<strong>لا مستودع: </strong>تعليمات<br />Turnitin بعدم تخزين المستندات المقدمة إلى أي مستودع. سنقوم بمعالجة الورقة فقط لإجراء فحص التشابه الأولي. <strong>مستودع<br /><br />قياسي: </strong>سيقوم<br />Turnitin بتخزين نسخة من المستند المقدم فقط في المستودع القياسي. باختيار هذا الخيار ، يتم توجيه Turnitin لاستخدام المستندات المخزنة فقط لإجراء عمليات التحقق من التشابه مع أي مستندات يتم تقديمها في المستقبل. <strong>المستودع<br /><br />المؤسسي (حيثما ينطبق ذلك):<br /></strong>إن اختيار هذا الخيار يرشد Turnitin إضافة المستندات المقدمة فقط إلى مستودع خاص بمؤسستك. لن يتم التحقق من التشابه مع الوثائق المقدمة إلا من قبل مدربين آخرين داخل مؤسستك.';
$string['tiiassignmentgeterror'] = 'حدث خطأ عند محاولة الحصول على مهمة من Turnitin';
$string['tiiexplain'] = '< a href = http://docs.moodle.org/en/Turnitin_administration>Turnitin منتج تجاري ويجب أن يكون لديك اشتراك مدفوع لاستخدام هذه الخدمة لمزيد من المعلومات انظر http://docs.moodle.org/en/Turnitin_offices</a>';
$string['tii_submission_failure'] = 'يرجى استشارة معلمك أو مسؤول النظام للحصول على مزيد من التفاصيل';
$string['tiisubmissiongeterror'] = 'حدث خطأ عند محاولة الحصول على إرسال من Turnitin';
$string['tiisubmissionsgeterror'] = 'حدث خطأ عند محاولة الحصول على عمليات إرسال لهذا الواجب من Turnitin';
$string['transmatch'] = 'مطابقة مترجمة';
$string['turnitin'] = 'تورنيتين';
$string['turnitinconfig'] = 'تكوين المكون الإضافي Turnitin السرقة الأدبية';
$string['turnitindefaults'] = 'Turnitin الانتحال الإعدادات الافتراضية المساعد المساعد';
$string['turnitindeletionerror'] = 'فشل حذف إرسال Turnitin. تمت إزالة نسخة الموودل المحلية ولكن تعذر حذف الطلب الوارد في Turnitin.';
$string['turnitin:enable'] = 'تمكين Turnitin';
$string['turnitinid'] = 'معرف تورنيتين';
$string['turnitinpluginsettings'] = 'Turnitin الانتحال إعدادات المساعد';
$string['turnitinppulapost'] = 'لم يتم إرسال ملفك إلى Turnitin ، الرجاء النقر هنا لقبول اتفاقية ترخيص المستخدم الخاص بنا.';
$string['turnitinppulapre'] = 'لإرسال ملف إلى Turnitin يجب عليك أولا قبول اتفاقية ترخيص المستخدم لدينا. اختيار عدم قبول اتفاقية ترخيص المستخدم الخاص بنا سوف يقدم ملفك إلى موودل فقط. انقر هنا لقبول.';
$string['turnitinrefreshingsubmissions'] = 'تقديم منعش';
$string['turnitinrefreshsubmissions'] = 'تحديث المشاركات';
$string['turnitinstatus'] = 'حالة تورنيتين';
$string['turnitintoolofflineerror'] = 'نواجه مشكلة مؤقتة. الرجاء المحاولة مرة أخرى بعد قليل.';
$string['turnitintooltwo'] = 'أداة Turnitin';
$string['turnitin:viewfullreport'] = 'عرض تقرير الأصالة';
$string['updatereportscores'] = 'تحديث تقرير عشرات لTurnitin الانتحال المساعد';
$string['useturnitin'] = 'تمكين Turnitin';
$string['useturnitin_mod'] = 'تمكين Turnitin من أجل {$a}';
