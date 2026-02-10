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

$string['adapter_access'] = 'الوصول الآمن إلى Red5 محول المساعد ؟';
$string['adapter_access_help'] = 'هل خادم RAP محمي بشهادة ؟ أي: https';
$string['adapter_file'] = 'اسم الملف الخاص بالمكون الإضافي لمحول Red5';
$string['adapter_file_help'] = 'أدخل اسم الملف (بدون إضافة) المعطى لك من قبل مسؤول Red5. يستخدم البرنامج المساعد محول Red5 (RAP) لمعالجة التدفقات المسجلة على خادم Red5. مثال: عند حذف نشاط مختبر اللغة ، يقوم RAP بحذف ملفات الصوت والفيديو المقترنة ، مع الحفاظ على نظافة خادم Red5. في الإصدار التالي, وسوف تستخدم أيضا للنسخ الاحتياطي ملفات الصوت والفيديو عند القيام النسخ الاحتياطي الموودل. هذه الميزة غير متوفرة بعد. يتم استخدام اسم الملف لأسباب أمنية. بهذه الطريقة إذا قام شخص ما بالوصول إلى خادم Red5 ، فلن تظهر أي صفحة رئيسية افتراضية. هذا هو الملف الوحيد في المجلد ، مما يجعل من الصعب معرفة. بالطبع ، يجب تعطيل تصفح الدليل.';
$string['adapter_server'] = 'عنوان الملقم للوصول إلى المحول.';
$string['adapter_server_help'] = 'عنوان الملقم للوصول إلى المحول. عموما نفس خادم Red5. يمكنك إضافة منفذ في نهاية عنوان الخادم إذا كان مختلفًا عن منفذ http الكلاسيكي. (مثال: 123.456. 789:8081)';
$string['adminconfig_header'] = 'بعد الانتهاء ، يمكنك النقر <a href="{$a}">هنا</a> لاختبار تكوين RAP.';
$string['advanced'] = 'إعدادات متقدمة';
$string['agoAfter'] = 'قبل';
$string['agoBefore'] = '';
$string['april'] = 'أبريل';
$string['async'] = 'مناقشة (مثل المنتدى)';
$string['attempts'] = 'تسجيل واحد لكل طالب';
$string['attempts_help'] = 'حدد هذا المربع إذا كنت تريد أن يسجل الطلاب في ملف واحد فقط.';
$string['attempts_warning'] = 'ملاحظة: يسمح بتقديم واحد فقط. <br>يمكنك العودة والتسجيل على التقديم السابق. سيؤدي هذا إلى حذف التسجيل السابق. <br>سيتم تقييم آخر تسجيل تم تقديمه فقط';
$string['august'] = 'أغسطس';
$string['availabledate'] = 'متوفر من:';
$string['btnCancel'] = 'ألغى';
$string['btnDiscard'] = 'تجاهل التغييرات';
$string['cancel'] = 'ألغى';
$string['classmonitor'] = 'مراقبة صفك الدراسي';
$string['classmonitor_help'] = 'انقر هنا للوصول إلى شاشة الفصل';
$string['confirmDeleteHistory'] = 'هل تريد بالتأكيد حذف التسجيل';
$string['connectClient'] = 'جاري الاتصال...';
$string['connected_class'] = 'أنت الآن متصل بالفصل ، اضغط على الزر إغلاق لإنهاء المناقشة';
$string['connected_class_btnStop'] = 'قريب';
$string['connected_class_title'] = 'متصلة مع الفئة';
$string['connected_error'] = 'خطأ في الاتصال';
$string['connected_no_student_connected'] = 'لا يوجد طالب متصل';
$string['connected_student'] = 'أنت الآن متصل بالطالب اضغط على الزر إغلاق لإنهاء المناقشة';
$string['connected_student_btnStop'] = 'قريب';
$string['connected_student_title'] = 'متصل بالطالب';
$string['connectiongServer'] = 'جاري الاتصال بالخادم...';
$string['content'] = 'مختبر اللغة';
$string['corrNotes'] = 'أدخل ملاحظات التصحيح هنا';
$string['days'] = 'أيام';
$string['december'] = 'ديسمبر';
$string['defaultTitleNewRecording'] = 'تسجيل جديد';
$string['deletealldata'] = 'حذف جميع تسجيلات الطلاب';
$string['deletealldata_notice'] = '<b>تحذير</b>: حذف جميع بيانات الطلاب لا رجعة فيه.';
$string['deleteRecord'] = 'حذف';
$string['deleteRecord_help'] = 'حدد سجلاً وانقر لحذفه';
$string['description'] = 'وصف';
$string['dialogue'] = 'حوار';
$string['disconnectClient'] = 'قطع الاتصال...';
$string['downloadRecord'] = 'تنزيل';
$string['downloadRecord_help'] = 'انقر لتحميل التسجيل';
$string['duedate'] = 'تاريخ الاستحقاق:';
$string['emailbodydelete'] = 'أريد منك إعادة تشغيل تسجيلك. يرجى العودة إلى النشاط وتسجيل نفسك مرة أخرى.';
$string['emailbodynewreply'] = 'لقد أضفت تعليقا على تسجيلك. يرجى العودة إلى النشاط والاستماع/قراءة تعليقاتي.';
$string['emailgreeting'] = 'مرحبا';
$string['emailsubject'] = 'النشاط -';
$string['emailthankyou'] = 'شكرا لك';
$string['enableGradebook'] = 'تمكين التكامل غرادبووك للوصول إلى واجهة الدرجات';
$string['error_activity_not_available'] = 'لم يعد هذا النشاط متاحًا';
$string['error_activity_not_available_delete'] = 'لم يعد هذا النشاط متاحًا ، والحذف غير ممكن';
$string['error_cannot_connect_student'] = 'لا يمكن الاتصال بالطالب';
$string['error_delete_notexists'] = 'لم يتم العثور على هذا السجل ، لم يكتمل الحذف';
$string['error_delete_permission'] = 'لديك don\'t الإذن لحذف هذا السجل';
$string['error_grade_notsaved'] = 'حدث خطأ أثناء حفظ الصف. لم يتم حفظ الصف.';
$string['error_grade_permission'] = 'يمكنك don\'t الحصول على إذن لتصنيف طالب';
$string['error_grade_user_notexists'] = 'هذا المستخدم غير موجود لهذا النشاط. لم يتم حفظ التصنيف';
$string['error_insert_feedback_parent_notexists'] = 'تسجيل الطالب غير موجود ، لا يمكن إدراج ردود الفعل';
$string['error_insert_feedback_permission'] = 'لديك don\'t الإذن لإنشاء تعليقات';
$string['error_missing_camera'] = 'لم يتم الكشف عن كاميرا. الرجاء توصيل كاميرا وإعادة تشغيل المتصفح.';
$string['error_missing_microphone'] = 'لم يتم الكشف عن ميكروفون. الرجاء توصيل ميكروفون وإعادة تشغيل المتصفح.';
$string['error_record_save'] = 'حدث خطأ ، لم يتم حفظ التسجيل';
$string['errorTitle'] = 'خطأ';
$string['error_user_max_attempts'] = 'يمكنك can\'t إنشاء المزيد من التسجيلات. يجب عليك حذف تسجيل واحد من أجل إنشاء تسجيل جديد';
$string['february'] = 'فبراير';
$string['feedback'] = 'تقييم';
$string['filterStudents'] = 'مرشح الطلاب:';
$string['filterStudents_help'] = 'اكتب اسم student\'s لعرض هذا الطالب فقط';
$string['folder'] = 'اسم المجلد على خادم Red5 حيث يتم حفظ الملفات';
$string['folder_help'] = 'اكتب اسم المجلد حيث يتم حفظ الملفات لهذا المزاج.';
$string['friday'] = 'الجمعة';
$string['fullscreen_student'] = 'واجهة الطالب في ملء الشاشة';
$string['fullscreen_student_help'] = 'إذا تم تحديد هذا الخيار ، فسيحصل الطالب على مختبر اللغة في وضع ملء الشاشة بدون رأس/تذييل أو كتل. (يعتمد على الموضوع)';
$string['general'] = 'عام';
$string['goBackCourse'] = 'العودة إلى المسار';
$string['goBackCourse_help'] = 'العودة إلى المسار';
$string['grade'] = 'درجة';
$string['gradeStudentWithRecordings'] = 'يمكن تصنيف الطلاب الذين لديهم تسجيل واحد على الأقل';
$string['grading'] = 'تصنيف';
$string['group_type'] = 'نوع المجموعة';
$string['group_type_help'] = '<b>ملاحظة: استخدم هذا الإعداد فقط إذا كنت تستخدم مجموعات منفصلة أو مجموعات مرئية</b><br> <ul><li><i>مناقشة:</i> استخدم هذا النوع إذا كنت ترغب في تسجيل الطلاب بشكل غير متزامن. سيقوم منتدى مثل مؤشر الترابط بعرض</li> <li><i>حوار المحادثة:</i> استخدم هذا النوع إذا كنت تريد أن يكون لمجموعتك من الطلاب محادثة مسجلة. </li></ul>';
$string['hours'] = 'ساعات';
$string['january'] = 'يناير';
$string['july'] = 'يوليو';
$string['june'] = 'يونيو';
$string['languagelab'] = 'مختبر اللغات - OWLL';
$string['languagelab:addinstance'] = 'إضافة مختبر لغة جديد';
$string['languagelab:manage'] = 'مختبر اللغات: مدير.';
$string['languagelab:studentview'] = 'مختبر اللغة: نظرة الطالب.';
$string['languagelab:teacherview'] = 'مختبر اللغة: عرض المعلم.';
$string['languagelab:view'] = 'عرض مختبر اللغة';
$string['listened'] = 'معلمك يستمع إليك الآن';
$string['listRecordings'] = 'التسجيلات';
$string['listRecordings_help'] = 'انقر هنا لفتح التسجيلات في نافذة منبثقة';
$string['LLnext'] = 'التالي';
$string['LLnext_help'] = 'الذهاب إلى مختبر اللغة التالي';
$string['LLprevious'] = 'سابق';
$string['LLprevious_help'] = 'الذهاب إلى مختبر اللغة السابق';
$string['load_prev_master'] = 'الرجوع إلى المسار الرئيسي السابق';
$string['march'] = 'مار';
$string['master_track'] = 'المسار الرئيسي (MP3 فقط)';
$string['master_track_file'] = 'المسار الرئيسي المستخدمة حاليا';
$string['master_track_help'] = 'وبالمثل ، إذا كان لديك تسجيلات سابقة بصيغة MP3 ، يمكنك اختيار تحميل ملف MP3 واستخدامه كمسار رئيسي. إذا كنت لا تستخدم ملف MP3 ، فمن المهم أن تحقق مربع الاختيار التالي \'<i>استخدام MP3 تحميلها كما المسار الرئيسي. \' خلاف ذلك ، سيتم استخدام المسار المسجل يدويا أعلاه .</i> <br>إذا كنت قد قمت بتحميل MP3 من قبل ، ولكن كنت ترغب في استخدام التسجيل اليدوي ، قم بإلغاء تحديد خانة الاختيار من \'<i>استخدم MP3 الذي تم تحميله كمسار رئيسي. \'</i>';
$string['master_track_recorder'] = 'المسار الرئيسي';
$string['master_track_recorder_help'] = 'المسار الرئيسي هو عينة صوتية مع مسافات فارغة تسمح للطلاب بتسجيل أنفسهم خلال المساحات الفارغة. <br>ما عليك سوى الضغط على زر التسجيل الدائري وتسجيل التمرين الخاص بك. على سبيل المثال ، يمكنك تسجيل التمرين التالي: <ul><li> يرجى قول كلمة bonjour <i>(اترك وقفة ثانية 5)</i> الآن ، قل كلمات bonsoir <i>(مرة أخرى ، اترك وقفة ثانية 5)</i> </li></ul> هذا التسجيل سوف تلعب مرة أخرى عندما يضغط الطالب على زر التسجيل. خلال 5 توقف الثانية ، يمكن للطالب أن يقول الكلمات وسيتم تسجيلها. كمعلم ، عند الاستماع إلى تسجيلات الطلاب ، سيتم تشغيل المسار الرئيسي مع استجابة الطلاب مما يسمح لك بسهولة مقارنة. <br>ملاحظة: كان علينا أن ندمج بهذه الطريقة لأن فلاش لا يسمح بالتوقف المؤقت أثناء التسجيل.';
$string['max_users'] = 'الحد الأقصى لعدد المستخدمين.';
$string['max_users_help'] = 'الحد الأقصى لعدد المستخدمين الذين يمكنهم استخدام مختبر اللغة بشكل محاكاة.';
$string['may'] = 'مايو';
$string['message'] = 'يمكنك كتابة رسالة هنا.';
$string['micConfig'] = 'التكوين';
$string['minutes'] = 'دقائق';
$string['modulename'] = 'مختبر اللغات - OWLL';
$string['modulename_help'] = 'OWLL (OOHOO على شبكة الإنترنت مختبر اللغة) هو البرنامج المساعد الموودل تكرار جميع وظائف مختبر اللغة التقليدية ، مع الميزات المضافة التي تنبع من كونها على شبكة الإنترنت. وهو يسمح للاستخدام المتزامن وكذلك غير المتزامن ، في وجها لوجه وكذلك في إعداد التعلم عن بعد.';
$string['modulename_link'] = 'http://oohoo.biz/index.php/en/plug-ins/language-learning/owll-oohoo-web-based-language-lab/';
$string['modulenameplural'] = 'مختبرات اللغات - OWLL';
$string['monday'] = 'الإثنين';
$string['months'] = 'أشهر';
$string['name'] = 'اسم النشاط';
$string['newMastertrack'] = 'ماسترتراك جديد';
$string['newRecording'] = 'تسجيل جديد';
$string['newReply'] = 'رد المعلم';
$string['no_available_date'] = 'لم يتم إدخال تاريخ بدء.';
$string['no_due_date'] = 'لم يتم إدخال تاريخ استحقاق.';
$string['nonStreamingBasePath'] = 'مسار HTTP إلى ملفات الصوت/الفيديو.';
$string['nonStreamingBasePath_help'] = 'هذا هو المسار إلى ملفات الصوت/الفيديو الفعلية من خلال http. هذا مطلوب لتحسين الغسل. يمكنك ترك هذا فارغًا إذا لم يكن لديك هذا المسار.';
$string['norappermission'] = 'ليس لديك الأذونات المطلوبة لعرض هذه الصفحة.';
$string['not_available'] = 'انتهت صلاحية هذا النشاط. يمكنك قراءة/الاستماع إلى الملاحظات المعلمين الخاصة بك. ومع ذلك ، لن تتمكن من القيام بأي تسجيلات جديدة.';
$string['note_play_mastertrack'] = '<i><b>ملاحظة: </b> إذا قمت بتحميل مسار MP3 الرئيسي ، فإن هذا الصوت لن يكون قادرا على تشغيله في المشغل أعلاه حتى تقوم بحفظ هذا النموذج. </i>';
$string['notesCorrection'] = 'ملاحظات وتصحيح';
$string['november'] = 'نوفمبر';
$string['october'] = 'أكتوبر';
$string['playeroptionsBtnOk'] = 'طيب';
$string['playeroptionstxt1'] = 'لاستخدام مختبر اللغة ، تحتاج إلى تفويض الوصول إلى الميكروفون الخاص بك. للقيام بذلك:';
$string['playeroptionstxt2'] = 'على علامة التبويب “{$a} الخصوصية”';
$string['playeroptionstxt3'] = 'اختر “{$a} السماح”';
$string['playeroptionstxt4'] = 'حدد مربع {$a} بجوار تذكر';
$string['playeroptionstxt5'] = 'انقر على إغلاق';
$string['playeroptionstxt6'] = 'انقر على موافق في أسفل النافذة لحفظ التغييرات.';
$string['pluginadministration'] = 'مختبر اللغات - OWLL';
$string['pluginname'] = 'مختبر اللغات - OWLL';
$string['prefix'] = 'أدخل بادئة للتدفقات المسجلة.';
$string['prefix_help'] = 'البادئة هنا مفيدة إذا تم استخدام خادم red5 لتدفق مواد أخرى. سوف تكون قادرة على تحديد التدفقات المسجلة بسهولة';
$string['prerequisitesNotMet'] = 'الملقم المستهدف غير محدد. اتصل بمسؤول الموقع.';
$string['previous_recording'] = 'تسجيلاتك السابقة:';
$string['prev_next_lab'] = 'إضافة أزرار تفضيل/تالي';
$string['prev_next_lab_help'] = 'إضافة اثنين من الأزرار السابقة والتالية في الجزء السفلي من النشاط من أجل الذهاب إلى مختبر اللغة السابق أو التالي من الدورة.';
$string['privateNotes'] = 'ملاحظات خاصة';
$string['raiseHand'] = 'رفع اليد';
$string['raiseHand_help'] = 'اضغط هنا لرفع يدك إلى معلمك';
$string['recorderdescription'] = 'مسجل';
$string['recording_exists'] = 'ملاحظة: لديك تسجيل بالفعل. يرجى مراجعة التسجيل قبل الضغط على زر التسجيل. <br>سيؤدي الضغط على زر التسجيل إلى محو التسجيل السابق.';
$string['recording_failed_save'] = 'فشل حفظ التسجيل في قاعدة البيانات';
$string['recordingRequired'] = 'يجب عليك التسجيل قبل إرسال';
$string['recordings'] = 'التسجيلات';
$string['recording_saved'] = 'تم إرسال تسجيلك';
$string['recordingsHistory'] = 'التسجيلات';
$string['recording_timelimit'] = 'الحد الزمني المحدد في دقائق. (0 = غير محدود)';
$string['recordingTitle'] = 'عنوان';
$string['red5config'] = 'أدخل عنوان IP أو الاسم المؤهل بالكامل لخادم red5. لن يعمل Localhost!';
$string['red5server'] = 'المسار إلى خادم Red5';
$string['red5serverfolder'] = 'المسار إلى مجلد خادم Red5 الخاص بك (على سبيل المثال: oflaDemo)';
$string['red5serverfolder_help'] = 'المجلد الأول لملقم RTMP. هذا المجلد هو التطبيق الذي يقرأ الملفات وتسجيلها.';
$string['red5server_help'] = 'أدخل عنوان IP أو الاسم المؤهل بالكامل لخادم red5 الخاص بك. سوف لوكالهوست لا تعمل! يمكنك تحديد المنفذ إذا كان مختلفا عن الافتراضي في النهاية (على سبيل المثال: 123.456. 789:12345)';
$string['red5serverprotocol'] = 'بروتوكول خادم RTMP';
$string['red5serverprotocol_help'] = 'بروتوكول خادم RTMP الخاص بك. rtmp عموما.';
$string['reFeedBack'] = 'إعادة:';
$string['refresh'] = 'تحديث التاريخ';
$string['salt'] = 'قيمة ملح كلمة المرور:';
$string['salt_help'] = 'أدخل قيمة ملح كلمة المرور لمثيل red5 الخاص بك كما هو منصوص عليه من قبل مسؤول red5.';
$string['saturday'] = 'السبت';
$string['search'] = 'البحث عن:';
$string['seconds'] = 'ثواني';
$string['secondsRefreshClassmonitor'] = 'ملحوظة من الميكروثانية قبل تحديث شاشة الفئة التلقائية التالية';
$string['secondsRefreshClassmonitor_help'] = 'اكتب عدد الميكروثانية لتحديث قائمة الطلاب تلقائيًا في شاشة الصف.';
$string['secondsRefreshHistory'] = 'Nb من الميكروثانية قبل تحديث التاريخ التلقائي التالي';
$string['secondsRefreshHistory_help'] = 'اكتب عدد الميكروثانية لتحديث التسجيلات تلقائيًا.';
$string['secondsRefreshStudentView'] = 'ملحوظة من الميكروثانية قبل التحديث التلقائي التالي للطلاب';
$string['secondsRefreshStudentView_help'] = 'اكتب عدد الميكروثانية لتحديث طريقة عرض الطالب تلقائيًا. يستخدم في';
$string['select_group_type'] = 'تحديد نوع المجموعة';
$string['september'] = 'سبتمبر';
$string['simplified_interface_student'] = 'واجهة مبسطة للطلاب';
$string['simplified_interface_student_help'] = 'إذا كنت ترغب في واجهة مبسطة للطالب مع مجرد مسجل وزر الإرسال. متوفر فقط في حالة تفعيل “تسجيل واحد لكل طالب”.';
$string['speakToClass'] = 'تحدث إلى الفصل الدراسي';
$string['speakToClasshelp'] = 'السماح لك بالتحدث مباشرة إلى جميع الطلاب عبر الإنترنت';
$string['startOver'] = 'تتطلب من الطالب أن يبدأ من جديد';
$string['stealth'] = 'الشبح';
$string['stealthActive'] = 'نشط حالياً';
$string['stealthInactive'] = 'غير نشط حالياً';
$string['stealthMode'] = 'تفعيل وضع التخفي ؟';
$string['stealthMode_help'] = 'عند تفعيلها ، لن يعلم الطلاب أنهم يخضعون للمراقبة عندما يستخدم المعلم شاشة الفصل الدراسي.';
$string['student_delete_recordings'] = 'السماح للطلاب بحذف تسجيلاتهم';
$string['student_delete_recordings_help'] = 'إذا تم تحديد مربع الاختيار هذا ، يمكن للطلاب حذف تسجيلاتهم ، باستثناء: إذا كان هناك إجابة المعلم على هذا التسجيل ، فإن النشاط غير متوفر';
$string['student_recording'] = 'تسجيل الطلاب';
$string['studentsOffline'] = 'الطلاب غير متصل';
$string['studentsOnline'] = 'الطلاب على الانترنت';
$string['subject'] = 'تسجيل';
$string['submit'] = 'إرسال';
$string['submitBlank'] = 'إرسال';
$string['submitChanges'] = 'إرسال التغييرات';
$string['submitGrade'] = 'إرسال';
$string['submitGrade_help'] = 'انقر لتقديم درجة الطالب';
$string['submitNew'] = 'إرسال التسجيل';
$string['submitRecord'] = 'إرسال';
$string['submitRecord_help'] = 'اضغط لإرسال سجلك';
$string['submit_recording'] = 'إرسال تسجيلك';
$string['sunday'] = 'الشمس';
$string['talkToStudent_help'] = 'اضغط هنا للتحدث مع هذا الطالب';
$string['teacher_class_speak'] = '<div class="dialogTeacherPic">{$a} <br /></div> التحدث إلى الصف';
$string['teacher_class_speak_title'] = 'المعلم يتحدث إلى الصف';
$string['teacher_student_speak'] = '<div class="dialogTeacherPic">{$a} <br /></div> قد بدأت مناقشة معك. أنت متصل الآن.';
$string['teacher_student_speak_title'] = 'مناقشة مع معلم';
$string['thumbsUp_help'] = 'كليك هنا لإرسال “الإبهام حتى” لهذا الطالب';
$string['thumbsup_student'] = 'عمل جيد!';
$string['thursday'] = 'الخميس';
$string['timesOut'] = 'انتهى الوقت';
$string['titleConfirm'] = 'تأكيد';
$string['titlePlayerOptions'] = 'خيارات الميكروفون';
$string['titleRecording'] = 'تسجيل';
$string['tuesday'] = 'الثلاثاء';
$string['use_grade_book'] = 'استخدام كتاب الصف';
$string['use_grade_book_help'] = 'افتراضيا ، لن يتم إعطاء أي تصنيف لأنشطة مختبر اللغة. وبهذه الطريقة يمكنك إنشاء أكبر عدد من الأنشطة اللغوية لأغراض التمرين ، دون ملء النص الخاص بك. إذا كنت تريد تصنيف هذا النشاط المعين ، حدد هذا المربع.';
$string['use_mp3'] = 'استخدام MP3 تحميلها كما المسار الرئيسي ؟';
$string['use_mp3_help'] = 'إذا كنت تستخدم ملفًا تم تحميله ، فأنت تريد التأكد من تحديد خانة الاختيار. خلاف ذلك ، عند الحفظ ، سيتم استخدام التسجيل اليدوي كمسار رئيسي. من ناحية أخرى ، إذا كنت تريد استخدام التسجيل اليدوي ، تأكد من إلغاء تحديد خانة الاختيار هذه. تذكر حفظ التغييرات';
$string['use_video'] = 'السماح بالفيديو';
$string['video'] = 'السماح الفيديو.';
$string['video_help'] = 'حدد هذا المربع إذا كنت ترغب في أن يستخدم الطلاب الفيديو والصوت أثناء التسجيل. يمكن أن يكون هذا مفيدًا ، على سبيل المثال ، للغة الإشارة.';
$string['video_unavailable'] = 'خيار الفيديو قيد التطوير.';
$string['warningLossOfWork'] = 'أنت تحاول الابتعاد عن التسجيل الذي قمت بإجراء تغييرات غير قابلة للتقديم. هل تريد بالتأكيد تجاهل التغييرات التي أجريتها ؟';
$string['wednesday'] = 'تزوج';
$string['weeks'] = 'أسابيع';
$string['words'] = 'قائمة الكلمات للطلاب للتسجيل';
$string['XMLLoadFail'] = 'يتم تحميل XML couldn\'t. اتصل بمسؤول الموقع الخاص بك.';
$string['years'] = 'سنوات';
