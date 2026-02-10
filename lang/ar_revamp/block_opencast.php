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

$string['accesspolicies'] = 'سياسات الوصول';
$string['aclgroupdeleted'] = 'تم حذف الوصول للفيديو: {$a->title}';
$string['aclnothingtobesaved'] = 'لم يتم إجراء أي تغييرات على الرؤية.';
$string['aclrolesadded'] = 'تم تشغيل تغيير الرؤية للسماح لجميع الطلاب من الدورة للوصول إلى الفيديو: {$a->title} يرجى تحديث الموقع بعد مرور بعض الوقت لرؤية حالة الرؤية الحالية.';
$string['aclrolesaddedgroup'] = 'تم تشغيل تغيير الرؤية للسماح للطلاب من مجموعات مختارة للوصول إلى الفيديو: {$a->title} يرجى تحديث الموقع بعد مرور بعض الوقت لرؤية حالة الرؤية الحالية.';
$string['aclroleschangeerror'] = 'خطأ أثناء تغيير رؤية الفيديو: {$a->title} قد لا يتم حفظ بعض التغييرات. إذا حدث ذلك بشكل متكرر ، يرجى الاتصال بفريق الدعم الخاص بك.';
$string['aclrolesdeleted'] = 'تم تشغيل تغيير الرؤية لمنع جميع طلاب الدورة من الوصول إلى الفيديو: {$a->title} يرجى تحديث الموقع بعد مرور بعض الوقت لرؤية حالة الرؤية الحالية.';
$string['aclrolesname'] = 'الأدوار';
$string['aclrolesnamedesc'] = 'يمكنك استخدام العنصر النائب [COURSEID] في اسم الدور الذي يتم استبداله تلقائيًا.';
$string['actions'] = 'قائمة الإجراءات مفصولة بفواصل';
$string['addrole'] = 'إضافة دور جديد';
$string['addvideo'] = 'إضافة فيديو';
$string['adhocfiledeletion'] = 'حذف videofile من الموودل';
$string['adhocfiledeletiondesc'] = 'إذا تم تنشيط البرنامج المساعد يحاول حذف videofile من نظام الملفات moodle\'s مباشرة بعد تحميله إلى خادم opencast. يرجى ملاحظة أن الملف سيظل في نظام الملفات ، إذا تم استخدامه داخل أماكن أخرى في الموودل.';
$string['adminchoice_noworkflow'] = '— لا سير عمل —';
$string['allowunassign'] = 'السماح بإلغاء التعيين من الدورة التدريبية';
$string['allowunassigndesc'] = 'حذف تعيين سلسلة الدورات للتحكم في الرؤية في filepicker وقوائم الدورات الدراسية. هذه الميزة متاحة فقط, عندما يكون من الممكن أن يكون المهام دون سلسلة في أوبينكاست. يرجى أن تسأل المعجب من نظام أوبينكاست قبل تفعيل هذا.';
$string['blocksettings'] = 'إعدادات لمثيل كتلة';
$string['changevisibility'] = 'تغيير الرؤية';
$string['changevisibility_group'] = 'الفيديو مرئي لجميع الطلاب الذين ينتمون إلى مجموعات محددة. انقر لتغيير الرؤية.';
$string['changevisibility_header'] = 'تغيير الرؤية لـ {$a->title}';
$string['changevisibility_hidden'] = 'الفيديو غير مرئي لأي طالب. انقر لتغيير الرؤية.';
$string['changevisibility_mixed'] = 'رؤية الفيديو في حالة غير صالحة. انقر لاختيار الرؤية الصحيحة.';
$string['changevisibility_visible'] = 'الفيديو مرئي لجميع طلاب المساق ، انقر لتغيير الرؤية.';
$string['countfailed'] = 'خطأ';
$string['createdby'] = 'تم إنشاؤه بواسطة';
$string['createseriesforcourse'] = 'إنشاء سلسلة جديدة';
$string['cronsettings'] = 'إعدادات مهام التحميل';
$string['deleteaclgroup'] = 'حذف الفيديو من هذه القائمة.';
$string['delete_confirm'] = 'هل تريد بالتأكيد حذف هذا الدور ؟';
$string['deleteevent'] = 'حذف حدث في أوبينكاست';
$string['deleteeventdesc'] = 'أنت على وشك حذف هذا الفيديو بشكل دائم ولا رجعة فيه من opencast. ستصبح جميع الروابط المضمنة إليها غير صالحة. من فضلك لا تستمر إلا إذا كنت متأكدا تماما.';
$string['deletegroupacldesc'] = 'أنت على وشك حذف الوصول إلى هذا الفيديو من هذه الدورة. إذا تم حذف الوصول ، لا يتم عرض الفيديو في filepicker وفي قائمة مقاطع الفيديو المتاحة. هذا لا يؤثر على مقاطع الفيديو ، التي تم تضمينها بالفعل. لن يتم حذف الفيديو في Opencast.';
$string['deleteworkflow'] = 'سير العمل لبدء قبل حذف الحدث';
$string['deleteworkflowdesc'] = 'قبل حذف الفيديو ، يمكن تعريف سير العمل ، والذي يسمى لسحب الحدث من جميع قنوات النشر.';
$string['deleting'] = 'سيتم حذفه';
$string['dodeleteaclgroup'] = 'حذف الوصول إلى مقاطع الفيديو من هذه الدورة';
$string['dodeleteevent'] = 'حذف الفيديو بشكل دائم';
$string['editseriesforcourse'] = 'تحرير تعيين السلسلة';
$string['edituploadjobs'] = 'إضافة فيديو/تحرير مهام التحميل';
$string['errorgetblockvideos'] = 'لا يمكن تحميل القائمة (خطأ: {$a})';
$string['eventdeleted'] = 'تم حذف الفيديو.';
$string['eventdeletedfailed'] = 'فشل حذف الحدث';
$string['eventdeletionstarted'] = 'سيتم حذف الفيديو قريبا.';
$string['eventuploadfailed'] = 'فشل التحميل';
$string['eventuploadsucceeded'] = 'تم التحميل بنجاح';
$string['form_seriesid'] = 'معرف السلسلة';
$string['form_seriestitle'] = 'عنوان السلسلة';
$string['gotooverview'] = 'انتقل إلى نظرة عامة...';
$string['groupcreation'] = 'إنشاء مجموعة';
$string['groupcreationdesc'] = 'إذا تم تحديدها ، يتم إنشاء مجموعة أثناء التحميل.';
$string['groupname'] = 'اسم المجموعة';
$string['groupnamedesc'] = 'المجموعة التي تمت إضافة الفيديو إليها. هام: يقتصر طول اسم المجموعة على 128 بايت. يمكنك استخدام العناصر النائبة [COURSEID] و [COURSENAME] التي يتم استبدالها تلقائيًا.';
$string['group_name_empty'] = 'يجب ألا يكون اسم المجموعة فارغًا إذا كان يجب إنشاء مجموعة.';
$string['heading_actions'] = 'الإجراءات';
$string['heading_delete'] = 'حذف';
$string['heading_permanent'] = 'دائم';
$string['heading_role'] = 'دور';
$string['hend_date'] = 'تاريخ الانتهاء';
$string['hlocation'] = 'موقع';
$string['hpublished'] = 'منشورة';
$string['hstart_date'] = 'تاريخ البدء';
$string['htitle'] = 'اسم';
$string['hvisibility'] = 'الرؤية';
$string['hworkflow_state'] = 'منزلة';
$string['invalidacldata'] = 'بيانات acl غير صالحة';
$string['limituploadjobs'] = 'الحد من وظيفة تحميل بواسطة كرون';
$string['limituploadjobsdesc'] = 'الحد من عدد الملفات المحموَّلة التي قام بها cronjob واحد. يمكن جدولة cronjob هنا: {$a}';
$string['limitvideos'] = 'عدد مقاطع الفيديو';
$string['limitvideosdesc'] = 'الحد الأقصى لعدد مقاطع الفيديو التي سيتم عرضها في كتلة';
$string['missingevent'] = 'فشل إنشاء الحدث';
$string['missinggroup'] = 'مجموعة مفقودة في أوبينكاست';
$string['missingseries'] = 'سلسلة مفقودة في أوبينكاست';
$string['missingseriesassignment'] = 'تعيين متسلسل مفقود';
$string['morevideos'] = 'المزيد من الفيديوهات...';
$string['mstatecreatingevent'] = 'جاري التحميل...';
$string['mstatecreatinggroup'] = 'يتم الآن إنشاء مجموعة Opencast...';
$string['mstatecreatingseries'] = 'يتم الآن إنشاء سلسلة Opencast...';
$string['mstatereadytoupload'] = 'جاهز للتحميل';
$string['mstatetransferred'] = 'منقولة';
$string['mstateunknown'] = 'الدولة غير معروفة';
$string['mstateuploaded'] = 'تتم معالجة مهام ما بعد التحميل...';
$string['noseriesid'] = 'لم يتم تعريف معرف السلسلة بعد.';
$string['nothingtodisplay'] = 'لا توجد مقاطع فيديو متوفرة';
$string['notpublished'] = 'لم ينشر';
$string['novideosavailable'] = 'لا توجد مقاطع فيديو متوفرة';
$string['ocstatefailed'] = 'فشل';
$string['ocstateprocessing'] = 'معالجة';
$string['ocstatesucceeded'] = 'نجح';
$string['opencast:addinstance'] = 'إضافة كتلة تحميل أوبينكاست جديدة';
$string['opencast:addvideo'] = 'إضافة فيديو جديد إلى كتلة تحميل أوبينكاست';
$string['opencast:createseriesforcourse'] = 'إنشاء سلسلة جديدة في أوبينكاست لدورة مزاجية';
$string['opencast:defineseriesforcourse'] = 'ربط سلسلة أوبينكاست القائمة إلى دورة موودل';
$string['opencast:deleteevent'] = 'وأخيرا حذف فيديو (حدث) في أوبينكاست';
$string['opencast:myaddinstance'] = 'إضافة كتلة تحميل أوبينكاست جديدة إلى لوحة التحكم';
$string['opencast:unassignevent'] = 'إلغاء تعيين فيديو من الدورة ، حيث تم تحميل الفيديو.';
$string['opencast:viewunpublishedvideos'] = 'عرض جميع مقاطع الفيديو من خادم opencast ، حتى عندما لا يتم pusblished';
$string['overview'] = 'لمحة عامة';
$string['planned'] = 'المخطط لها';
$string['pluginname'] = 'فيديوهات مفتوحة';
$string['privacy:metadata:block_opencast_uploadjob'] = 'معلومات حول تحميلات الفيديو.';
$string['privacy:metadata:block_opencast_uploadjob:courseid'] = 'معرف الدورة حيث يتم تحميل الفيديو';
$string['privacy:metadata:block_opencast_uploadjob:fileid'] = 'معرف الملف/الفيديو الذي يتم تحميله';
$string['privacy:metadata:block_opencast_uploadjob:opencasteventid'] = 'معرف الحدث أوبينكاست الذي تم إنشاؤه أثناء التحميل';
$string['privacy:metadata:block_opencast_uploadjob:status'] = 'حالة عملية التحميل';
$string['privacy:metadata:block_opencast_uploadjob:timecreated'] = 'تاريخ إنشاء مهمة التحميل.';
$string['privacy:metadata:block_opencast_uploadjob:timemodified'] = 'تاريخ آخر تعديل لمهمة التحميل.';
$string['privacy:metadata:block_opencast_uploadjob:userid'] = 'معرف المستخدم الذي قام بتحميل الفيديو';
$string['privacy:metadata:core_files'] = 'تقوم كتلة opencast بتخزين الملفات (مقاطع الفيديو) التي تم تحميلها من قبل المستخدم.';
$string['privacy:metadata:opencast'] = 'يتفاعل الكتلة مع مثيل opencast وبالتالي يجب تبادل البيانات.';
$string['privacy:metadata:opencast:file'] = 'يتم تحميل الملف الذي تم تحديده إلى opencast.';
$string['processdelete'] = 'عملية حذف وظائف لأوبيكاست';
$string['processupload'] = 'تحميل العملية';
$string['publishtoengage'] = 'نشر للتفاعل';
$string['publishtoengagedesc'] = 'حدد هذا الخيار لنشر الفيديو بعد التحميل لإشراك المشغل. يجب أن يدعم سير عمل الإعداد هذا.';
$string['reuseexistingupload'] = 'إعادة استخدام التحميلات الموجودة';
$string['reuseexistinguploaddesc'] = 'إذا تم تفعيلها ، يتم تحميل مقاطع فيديو متعددة مع نفس تجزئة المحتوى إلى أوبينكاست مرة واحدة فقط. هذا يوفر التخزين والطاقة المعالجة ، ولكن قد يسبب مشاكل ، عند استخدام سياسات وصول محددة استناداً إلى سلسلة opencast.';
$string['rolename'] = 'اسم الدور';
$string['series_already_exists'] = 'تم تعيين هذه الدورة بالفعل إلى سلسلة.';
$string['seriescreated'] = 'تم إنشاء سلسلة.';
$string['series_does_not_exist'] = 'السلسلة المخصصة لهذه الدورة غير صالحة. الرجاء الاتصال بالمسؤول!';
$string['series_does_not_exist_admin'] = 'تعذر استرداد السلسلة التي تحتوي على معرف \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com من Opencast.';
$string['seriesidnotvalid'] = 'السلسلة غير موجودة.';
$string['seriesidsaved'] = 'تم حفظ معرف السلسلة.';
$string['seriesidunset'] = 'تمت إزالة معرف السلسلة.';
$string['seriesname'] = 'اسم السلسلة';
$string['seriesnamedesc'] = 'السلسلة التي تمت إضافة الفيديو إليها. يمكنك استخدام العناصر النائبة [COURSEID] و [COURSENAME] التي يتم استبدالها تلقائيًا.';
$string['series_name_empty'] = 'يجب ألا يكون اسم السلسلة فارغًا.';
$string['seriesnotcreated'] = 'تعذر إنشاء السلسلة.';
$string['setting_permanent'] = 'دائم';
$string['settings'] = 'فيديوهات مفتوحة';
$string['show_public_channels'] = 'عرض قنوات المنشورات';
$string['show_public_channels_desc'] = 'إذا تم وضع علامة ، يمكن للمستخدمين رؤية العمود مع قنوات النشر في قائمة مقاطع الفيديو المنشورة.';
$string['submit'] = 'حفظ التغييرات';
$string['uploadingeventfailed'] = 'فشل إنشاء الحدث';
$string['uploadjobssaved'] = 'تحميل المهام المحفوظة.';
$string['uploadqueuetoopencast'] = 'مقاطع الفيديو التي يتم تحميلها حاليًا إلى خادم البث';
$string['uploadworkflow'] = 'سير العمل للبدء بعد التحميل';
$string['uploadworkflowdesc'] = 'قم بإعداد الاسم القصير الفريد لسير العمل ، الذي يجب أن يبدأ بعد تحميل ملف فيديو بنجاح إلى opencast. إذا تركت فارغة ، سيتم استخدام سير العمل القياسي (ng-- جدول وتحميل). اطلب مهام سير عمل إضافية قد يكون قد تم إنشاؤها بواسطة مسؤول opencast.';
$string['videonotfound'] = 'لم يتم العثور على الفيديو';
$string['videosavailable'] = 'الفيديوهات المتوفرة في هذه الدورة';
$string['videostoupload'] = 'مقاطع الفيديو لتحميلها إلى أوبينكاست';
$string['visibility'] = 'رؤية الفيديو';
$string['visibility_group'] = 'السماح لجميع الطلاب المنتمين إلى مجموعات محددة بالوصول إلى الفيديو';
$string['visibility_hide'] = 'منع أي طالب من الوصول إلى الفيديو';
$string['visibility_show'] = 'السماح لجميع طلاب الدورة بالوصول إلى الفيديو';
$string['workflownotdefined'] = 'لم يتم تعريف سير العمل لتحديث البيانات الوصفية.';
$string['workflow_not_existing'] = 'سير العمل هذا غير موجود.';
$string['workflowrolesdesc'] = 'يتم تشغيل سير العمل هذا عند حذف أو إضافة قواعد ACL غير الدائمة. إذا لم يتم تعيين ، فإنه لن يكون من الممكن تغيير رؤية أشرطة الفيديو التي تم تحميلها من خلال كتلة.';
$string['workflowrolesname'] = 'سير العمل لتغيير قواعد ACL';
$string['worklowisrunning'] = 'سير عمل قيد التشغيل. لا يمكنك تغيير الرؤية في الوقت الحالي.';
$string['wrongmimetypedetected'] = 'تم استخدام نوع mimetype غير صالح أثناء تحميل الفيديو {$a->filename} من الدورة {$a->coursename}. يسمح فقط بملفات الفيديو!';
