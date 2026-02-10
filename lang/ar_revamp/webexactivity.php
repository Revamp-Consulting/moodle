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

$string['additionalsettings'] = 'إعدادات اجتماع إضافية';
$string['allchat'] = 'يمكن للمشاركين الدردشة مع المشاركين الآخرين';
$string['apipassword'] = 'كلمة مرور المسؤول WebEx';
$string['apipassword_help'] = 'كلمة المرور لحساب المشرف على موقعك.';
$string['apisettings'] = 'إعدادات واجهة برمجة التطبيقات';
$string['apiusername'] = 'اسم مستخدم مسؤول WebEx';
$string['apiusername_help'] = 'اسم المستخدم لحساب المشرف على موقعك. يجب أن يكون هذا حساب مخصص لموودل لأسباب أمنية.';
$string['availabilityendtime'] = 'وقت انتهاء التوفر الممتد';
$string['badpassword'] = 'اسم مستخدم وكلمة مرور WebEx غير متطابقين.';
$string['badpasswordexception'] = 'كلمة مرور WebEx غير صحيحة ولا يمكن تحديثها.';
$string['confirmrecordingdelete'] = 'هل تريد بالتأكيد حذف التسجيل <b>{$a->name}</b>، بطول {$a->time} ؟ لا يمكن التراجع عن هذا.';
$string['confirmrecordingsdelete'] = 'هل تريد بالتأكيد حذف التسجيلات المحددة ؟ لا يمكن التراجع عن هذا.';
$string['connectionexception'] = 'حدث خطأ أثناء محاولة الاتصال: {$a->error}';
$string['curlsetupexception'] = 'حدث خطأ أثناء إعداد curl.';
$string['defaultmeetingtype'] = 'نوع الاجتماع الافتراضي';
$string['defaultmeetingtype_help'] = 'نوع الاجتماع الذي سيتم اختياره مسبقًا عند إنشاء اجتماع جديد.';
$string['deletelink'] = '<a href="{$a->url}">حذف</a>';
$string['deletetime'] = 'وقت الحذف';
$string['deletionin'] = '<div>{$a->time} حتى الحذف.</div>';
$string['deletionsoon'] = '<div>سيتم حذفه قريباً</div>';
$string['description'] = 'وصف';
$string['directlinks'] = 'روابط مباشرة';
$string['directlinkstext'] = '<p>توفر هذه الروابط الوصول المباشر إلى التسجيلات على خادم موودل. الوصول إليها doesn\'t تتطلب تسجيل الدخول ، ولم يتم تسجيل الدخول. <br /> البث :</p><a target="_blank" href="RPHT1@testthistranslate.com" alt="Streaming link">{$a->streamurl}<br /> </a>تحميل: <a target="_blank" href="RPHT3@testthistranslate.com" alt="Streaming link">{$a->fileurl}<br /> </a>';
$string['duration'] = 'المدة المتوقعة';
$string['duration_help'] = 'المدة المتوقعة للاجتماع. إنه فقط لأغراض إعلامية ، ولا يؤثر على المدة التي يمكن أن يستمر فيها الاجتماع.';
$string['enablecallin'] = 'تمكين استدعاء الهاتف';
$string['enablecallin_help'] = 'تمكين دعم الاتصال الهاتفي للاجتماعات التي تم إنشاؤها حديثًا. لا تقم بالتمكين إلا إذا كان لديك دعم الاتصال الهاتفي من CALLIN.';
$string['error_'] = '';
$string['errordeletingrecording'] = 'خطأ في حذف التسجيل';
$string['error_HM_AccessDenied'] = 'و رفض السماح باستضافة هذا الاجتماع.';
$string['error_JM_InvalidMeetingKey'] = 'حدث خطأ في مفتاح الاجتماع في WebEx ولا يمكنك الانضمام إلى هذا الاجتماع.';
$string['error_JM_InvalidMeetingKeyOrPassword'] = 'حدث خطأ في مفتاح اجتماع أو كلمة مرور في WebEx ولا يمكنك الانضمام إلى هذا الاجتماع.';
$string['error_JM_MeetingLocked'] = 'هذا الاجتماع مغلق ولا يمكنك الانضمام إليه.';
$string['error_JM_MeetingNotInProgress'] = 'و الاجتماع غير جار حاليا, و ربما لم يبدأ بعد أو انتهى بالفعل.';
$string['error_LI_AccessDenied'] = 'تعذر تسجيل المستخدم في WebEx.';
$string['error_LI_AccountLocked'] = 'حساب مستخدم WebEx مقفل.';
$string['error_LI_AutoLoginDisabled'] = 'يتم تعطيل عمليات تسجيل الدخول التلقائية لهذا المستخدم';
$string['error_LI_InvalidSessionTicket'] = 'تذكرة الجلسة غير صالحة. الرجاء المحاولة مرة أخرى.';
$string['error_LI_InvalidTicket'] = 'تذكرة تسجيل الدخول غير صالحة. الرجاء المحاولة مرة أخرى.';
$string['error_unknown'] = 'حدث خطأ غير معروف.';
$string['event_meeting_ended'] = 'انتهت الجلسة';
$string['event_meeting_hosted'] = 'الاجتماع المستضاف';
$string['event_meeting_joined'] = 'انضم إلى الاجتماع';
$string['event_meeting_started'] = 'بدأ الاجتماع';
$string['event_recording_created'] = 'تم إنشاء التسجيل';
$string['event_recording_deleted'] = 'تم حذف التسجيل';
$string['event_recording_downloaded'] = 'تم تنزيل التسجيل';
$string['event_recording_undeleted'] = 'التسجيل غير محذوف';
$string['event_recording_viewed'] = 'عرض التسجيل';
$string['externallinktext'] = '<p>هذا الرابط هو للمشاركين غير المسجلين في هذه الدورة. لن يحتاج الطلاب في الدورة إلى إرسال هذا الرابط عبر البريد الإلكتروني ، حيث يمكنهم النقر فقط على رابط “تاريخ الاجتماع” في الصفحة السابقة. وينبغي توزيع هذا الرابط بعناية - أي شخص لديه هذا الرابط سيكون قادرا على الوصول إلى هذا الاجتماع. لدعوة الآخرين إلى الاجتماع ، انسخ عنوان URL أدناه وأرسله إليهم. و إذا كانت هذه الجلسة علنية, يمكن أيضا وضع هذا الرابط على موقع على شبكة الإنترنت. </p>';
$string['externalpassword'] = 'سيحتاج المشاركون أيضاً إلى معرفة كلمة السر الخاصة بالاجتماع: <b>{$a}</b>';
$string['getexternallink'] = '<a href="{$a->url}">الحصول على رابط مشارك خارجي</a>';
$string['host'] = 'مضيف';
$string['hostmeetinglink'] = '<a href="{$a->url}">اجتماع المضيف</a>';
$string['hostschedulingexception'] = 'يتعذر على المستخدم جدولة اجتماع لهذا المضيف.';
$string['inprogress'] = 'قيد التنفيذ';
$string['invalidtype'] = 'نوع غير صالح';
$string['joinmeetinglink'] = '<a href="{$a->url}">انضم إلى الاجتماع</a>';
$string['longavailability'] = 'التوفر الموسع';
$string['longavailability_help'] = 'سيؤدي تعيين هذا الخيار إلى ترك الاجتماع متاحًا لاستضافة الاجتماع حتى انتهاء فترة التوفر الموسعة. يسمح باجتماعات قابلة لإعادة الاستخدام لأشياء مثل ساعات العمل.';
$string['manageallrecordings'] = 'إدارة جميع تسجيلات WebEx';
$string['manageallrecordings_help'] = 'إدارة جميع التسجيلات من خادم WebEx ، وليس فقط تلك التي تحتوي على نشاط Moodle.';
$string['meetingclosegrace'] = 'فترة السماح للاجتماع';
$string['meetingclosegrace_help'] = 'عدد الدقائق بعد وقت البدء بالإضافة إلى المدة التي يعتبر بعدها الاجتماع مكتملا.';
$string['meetingpassword'] = 'كلمة مرور الاجتماع';
$string['meetingpast'] = 'هذا الإجتماع قد مضى';
$string['meetingsettings'] = 'إعدادات الاجتماع';
$string['meetingtemplate'] = 'قالب WebEx';
$string['meetingtemplate_help'] = 'اسم القالب الذي قمت بإعداده على حساب WebEx الخاص بك لنوع الاجتماع هذا. اترك فارغًا لاستخدام الإعدادات الافتراضية. ملاحظة: الإشارة إلى اسم قالب غير موجود سيمنع إنشاء جلسات من نوع الاجتماع هذا.';
$string['meetingtype'] = 'نوع الاجتماع';
$string['meetingtypes'] = 'أنواع الاجتماعات';
$string['meetingtypes_desc'] = 'هذه هي أنواع الاجتماعات WebEx التي تدعمها هذه الوحدة. لكل نوع ، يمكنك تحديد ما إذا كان “متاحًا” (لديك ترخيص له في WebEx ، وتريد أن يكون قادرًا على استخدامه من Moodle) ، وإذا كنت تريد أن يكون “متاحًا لجميع المستخدمين”. الأنواع التي هي “متاحة” ، ولكن ليس “متاحة لجميع المستخدمين” ستكون قابلة للاختيار فقط من قبل الأشخاص الذين لديهم صيغة /webexactivity: allavailabletypes إذن. “كلمة مرور الاجتماع المطلوبة” هو إخبار البرنامج المساعد إذا كان WebEx يتطلب كلمة مرور. استخدم “إنشاء كلمات المرور المطلوبة” أدناه للسماح للمستخدم بعدم توفير كلمة مرور.';
$string['meetingupcoming'] = 'هذا الاجتماع غير متاح بعد للانضمام.';
$string['modulename'] = 'اجتماع WebEx';
$string['modulename_help'] = 'يتيح نشاط اجتماع WebEx للمدربين جدولة الاجتماعات في نظام WebEx لعقد المؤتمرات على شبكة الإنترنت *. عند إضافة نشاط اجتماع WebEx ، يمكنك تحديد تاريخ ووقت الاجتماع ، بالإضافة إلى عدد من المعلمات الاختيارية الأخرى (مثل المدة المتوقعة ، وصف ، إلخ). يمكن للمشاركين (الطلاب المسجلين) بعد ذلك الدخول إلى اجتماع WebEx بالنقر على رابط “الانضمام إلى الاجتماع” ضمن النشاط في Moodle (سيشاهد المعلمون رابطًا يقول “اجتماع المضيف”). إذا تم تسجيل الاجتماع ، سيكون الطلاب قادرين على عرض التسجيل بعد انتهاء الاجتماع. * WebEx هو نظام مؤتمرات ويب يسمح للطلاب والمعلمين بالتعاون بشكل متزامن. وهو ينقل الصوت والفيديو في الوقت الحقيقي ، ويتضمن أدوات مثل السبورة البيضاء والدردشة ومشاركة سطح المكتب.';
$string['modulenameplural'] = 'اجتماعات WebEx';
$string['page_managerecordings'] = 'إدارة التسجيلات';
$string['page_manageusers'] = 'إدارة المستخدمين';
$string['pluginadministration'] = 'إدارة اجتماعات WebEx';
$string['pluginname'] = 'اجتماع WebEx';
$string['pluginnamepural'] = 'اجتماعات WebEx';
$string['prefix'] = 'بادئة اسم المستخدم';
$string['prefix_help'] = 'سيتم مسبوقة هذه السلسلة لجميع أسماء المستخدمين التي تم إنشاؤها بواسطة هذه الوحدة.';
$string['recordingfileurl'] = 'تنزيل';
$string['recordinglength'] = '({$a->time} ، {$a->size})';
$string['recordingname'] = 'اسم التسجيل';
$string['recordings'] = 'التسجيلات';
$string['recordingsettings'] = 'إعدادات التسجيلات';
$string['recordingstreamurl'] = 'لعب';
$string['recordingtrashtime'] = 'تسجيل وقت المهملات';
$string['recordingtrashtime_help'] = 'عدد الساعات التي سيحتفظ بها التسجيل قبل حذفه نهائياً.';
$string['requiremeetingpassword'] = 'تتطلب كلمات مرور الاجتماع';
$string['requiremeetingpassword_help'] = 'تتطلب من المستخدم إدخال كلمة مرور اجتماع. إذا لم يتم تحديد ، ويتم وضع علامة على نوع الاجتماع على أنه يتطلب كلمة مرور أعلاه ، سيتم إنشاء كلمة مرور عشوائيا.';
$string['search:activity'] = 'اجتماع WebEx - معلومات النشاط';
$string['selectnone'] = 'إلغاء تحديد الكل';
$string['settings'] = 'إعدادات اجتماع WebEx';
$string['sitename'] = 'اسم الموقع';
$string['sitename_help'] = 'جزء عنوان url قبل .webex.com. إذا كان عنوان URL لموقعك هو "https://example.webex.com “، فستدخل “مثال” أعلاه.';
$string['startssoon'] = 'يبدأ قريبا';
$string['starttime'] = 'وقت البدء';
$string['stream'] = 'جدول';
$string['studentdownload'] = 'السماح للطلاب بتنزيل التسجيلات';
$string['studentdownload_help'] = 'السماح للطلاب بالوصول إلى رابط التحميل للتسجيلات.';
$string['studentvisible'] = 'مرئية للطلاب';
$string['task_deleterecordings'] = 'إزالة التسجيلات المحذوفة';
$string['task_updateallrecordings'] = 'تحديث جميع التسجيلات';
$string['task_updatemediumrecordings'] = 'تحديث التسجيلات السابقة المتوسطة';
$string['task_updateopensessions'] = 'تحديث الجلسات المفتوحة';
$string['task_updaterecentrecordings'] = 'تحديث التسجيلات السابقة الأخيرة';
$string['typeforall'] = 'متاح لجميع المستخدمين';
$string['typeinstalled'] = 'متاح';
$string['typemeetingcenter'] = 'مركز الاجتماعات';
$string['typemeetingcenter_desc'] = '';
$string['typepwreq'] = 'كلمة مرور الاجتماع مطلوبة';
$string['typetrainingcenter'] = 'مركز التدريب';
$string['typetrainingcenter_desc'] = '';
$string['undeletelink'] = '<a href="{$a->url}">إلغاء الحذف</a>';
$string['unknownhostwebexidexception'] = 'معرف المضيف WebEx doesn\'t موجودة';
$string['usereditauto'] = 'تتم إدارة مستخدم WebEx داخليًا ، ولا يمكن تحريره.';
$string['usereditbad'] = 'لم يكن من المفترض أن تصل إلى هذه الصفحة.';
$string['usereditunabletoload'] = 'غير قادر على تحميل المستخدم من WebEx.';
$string['userexistsexplanation'] = 'عنوان البريد الإلكتروني الخاص بك ({$a->email}) هو بالفعل في المستخدم من قبل المستخدم WebEx <b>{$a->username}</b>. الرجاء إدخال كلمة مرور WebEx أدناه.';
$string['webexactivity:addinstance'] = 'إضافة اجتماع WebEx جديد';
$string['webexactivity:allavailabletypes'] = 'إنشاء اجتماعات من جميع الأنواع المثبتة';
$string['webexactivity:hostmeeting'] = 'استضافة وإدارة اجتماع WebEx';
$string['webexactivityname'] = 'اسم الاجتماع';
$string['webexactivity:reports'] = 'استخدام تقارير WebEx';
$string['webexactivity:view'] = 'عرض اجتماع WebEx';
$string['webexid'] = 'معرف WebEx';
$string['webexrecordings'] = 'تسجيلات WebEx';
$string['webexusercollision'] = 'الاصطدام مع مستخدم WebEx الحالي.';
$string['webexxmlexception'] = 'حدث خطأ في WebEx أثناء معالجة XML: {$a->errorcode} {$a->error}';
