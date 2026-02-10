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

$string['achievinggrade'] = 'تحقيق الدرجة';
$string['activities'] = 'الأنشطة';
$string['activitiescompleted'] = 'الأنشطة المكتملة';
$string['activitiescompletednote'] = 'ملاحظة: يجب تعيين إكمال النشاط لكي يظهر النشاط في القائمة أعلاه.';
$string['activitieslabel'] = 'الأنشطة/الموارد';
$string['activityaggregation'] = 'الشرط يتطلب';
$string['activityaggregation_all'] = 'سيتم الانتهاء من جميع الأنشطة المختارة';
$string['activityaggregation_any'] = 'أي أنشطة مختارة يتعين إنجازها';
$string['activitycompletion'] = 'إكتمال النشاط';
$string['activitycompletionupdated'] = 'التغييرات المحفوظة';
$string['affectedactivities'] = 'وستؤثر التغييرات على الأنشطة أو الموارد التالية: <b>{$a}</b> :';
$string['aggregationmethod'] = 'أسلوب التجميع';
$string['all'] = 'كل';
$string['any'] = 'أي';
$string['approval'] = 'موافقة';
$string['areyousureoverridecompletion'] = 'هل تريد بالتأكيد تجاوز حالة الإكمال الحالية لهذا النشاط لهذا المستخدم ووضع علامة عليه "{$a} “؟';
$string['badautocompletion'] = 'عندما تختار الإكمال التلقائي، يجب أن تقوم بتفعيل واحد على الأقل من المتطلبات (في الأسفل).';
$string['bulkactivitycompletion'] = 'إكمال نشاط التحرير بالجملة';
$string['bulkactivitydetail'] = 'حدد الأنشطة التي ترغب في تحريرها بالجملة.';
$string['bulkcompletiontracking'] = 'تتبع الإنجاز';
$string['bulkcompletiontracking_help'] = '<strong>لا شيء:</strong> لا تشير إلى إكمال النشاط<strong>دليل:</strong> يمكن للطلاب وضع علامة على النشاط يدويا على أنه مكتمل<strong>مع الشرط (الشروط):</strong> إظهار النشاط على أنه كامل عند استيفاء الشروط';
$string['checkactivity'] = 'خانة الاختيار للنشاط/الموارد: {$a}';
$string['checkall'] = 'التحقق من أو إلغاء تحديد جميع الأنشطة والموارد';
$string['checkallsection'] = 'تحقق أو ألغ تحديد جميع الأنشطة والموارد في القسم التالي: {$a}';
$string['completed'] = 'اكتمل';
$string['completedunlocked'] = 'خيارات الإكمال غير مقفلة';
$string['completedunlockedtext'] = 'عندما تقوم بحفظ التغييرات، سيتم محي وضع الإكامل لكافة الطلاب. إذا غيرت رأيك حول الموضوع، لا تقم بحفظ النموذج.';
$string['completedwarning'] = 'خيارات الإكمال مقفلة';
$string['completedwarningtext'] = 'طالب أو أكثر ({$a}) قاموا بتعليم هذا النشاط على أنه مكتمل. سيؤدي تغيير خيارات الإكمال إلى محي حالة إكمالهم مما قد يسبب التشويش. لذا تم قفل الخيارات ولا يجب إلغاء قفله مالم يكن ذلك ضرورياً تماماً.';
$string['completion'] = 'تتبع الإكمال';
$string['completionactivitydefault'] = 'استخدام النشاط الافتراضي';
$string['completion-alt-auto-enabled'] = 'يعلم النظام هذا العنصر على أنه مكتمل وفقاً لشروط';
$string['completion-alt-auto-fail'] = 'مكتمل (لم تحقق درحة النجاح)';
$string['completion-alt-auto-n'] = 'غير مكتمل';
$string['completion-alt-auto-n-override'] = 'لم يكتمل: {$a->modname} (حدده {$a->overrideuser})';
$string['completion-alt-auto-pass'] = 'مكتمل (حققت درجة النجاح)';
$string['completion-alt-auto-y'] = 'مكتمل';
$string['completion-alt-auto-y-override'] = 'أنجز: {$a->modname} (حدده {$a->overrideuser})';
$string['completion-alt-manual-enabled'] = 'يمكن للطلاب يدوياً اعتبار هذا العنصر مكتملاً';
$string['completion-alt-manual-n'] = 'غير مكتمل؛ حدد لجعل هذا العنصر مكتمل';
$string['completion-alt-manual-n-override'] = 'لم يكتمل: {$a->modname} (حددها {$a->overrideuser}). حدد لوضع علامة كاملة.';
$string['completion-alt-manual-y'] = 'مكتمل؛ حدد لجعل هذا العنصر غير مكتمل';
$string['completion-alt-manual-y-override'] = 'أنجز: {$a->modname} (حددها {$a->overrideuser}). حدد لوضع علامة على أنه غير مكتمل.';
$string['completion_automatic'] = 'إظهار النشاط كمكتمل عند تحقق الشروط';
$string['completiondefault'] = 'تتبع الإكمال الافتراضي';
$string['completiondisabled'] = 'غير مفعّل، لا يظهر في إعدادات النشاط';
$string['completionduration'] = 'التسجيل';
$string['completionenabled'] = 'مفعّل، يتم ضبطة من إعدادات النشاط والإكمال';
$string['completionexpected'] = 'من المتوقع الإكمال في';
$string['completionexpecteddesc'] = 'يُتوقع الانتهاء على العنوان التالي: {$a}';
$string['completionexpectedfor'] = 'ينبغي إكمال {$a->instancename}';
$string['completionexpected_help'] = 'هذا الإعداد يحدد التاريخ المتوقع إكمال هذا النشاط عنده. لا يظهر هذا التاريخ للطلاب بل يظهر فقط في تقرير إكمال النشاط.';
$string['completion-fail'] = 'اكتمل (لم يحقق النجاح في الصف)';
$string['completion_help'] = 'عند التفعيل، يتم تتبع إكمال النشاط يدوياً أو تلقائياً، وذلك بالعتماد على شروط معينة. يمكن ضبط عدة شروط حسب الرغبة. عندما يعتبر النشاط مكتملاً عن تحقق جميع الشروط.

تشير علامة موضوعة بجانب اسم النشاط في صفحة المقرر إلى متى يكتمل النشاط.';
$string['completionicons'] = 'مربعات علامة الإكمال';
$string['completionicons_help'] = 'يمكن وضع علامة بجانب اسم النشاط تشير إلى متى يكتمل النشاط.

عند عرض علامة منقطة، يمكنك النقر عليها لتعليم المربع والإشارة إلى أنك أكملت النشاط. (نقرها مرة أخرى يزيل العلامة إذا غيرت رأيك.) هذه العلامة اختيارية وهي طريقة بسيطة في تتبع تقدمك في المقرر.

عند عرض مربع فارغ، ستظهر عليه العلامة تلقائياً عند إكمالك للنشاط وفقط الشروط التي وضعها المدرس.';
$string['completion_link'] = 'النشاط/الإنجاز';
$string['completion_manual'] = 'يمكن للطلاب يدوياً تعليم النشاط على أنه مكتمل';
$string['completionmenuitem'] = 'الإكمال';
$string['completion-n'] = 'لم يكتمل';
$string['completion_none'] = 'لا تقم بالإشارة إلى إكتمال النشاط';
$string['completionnotenabled'] = 'خاصية اتمام المقرر الدراسي غير مفعلة';
$string['completionnotenabledforcourse'] = 'خاصية اتمام المقرر الدراسي غير مفعلة في هذا  المقرر الدراسي';
$string['completionnotenabledforsite'] = 'خاصية اتمام المقرر الدراسي غير مفعلة في هذا  الموقع';
$string['completion-n-override'] = 'لم تكتمل (تم تعيينها بواسطة {$a})';
$string['completionondate'] = 'تاريخ';
$string['completionondatevalue'] = 'يجب أن يظل المستخدم مسجلاً حتى';
$string['completion-pass'] = 'اكتمل (حقق درجة النجاح)';
$string['completionsettingslocked'] = 'إعدادات الإكمال مقفلة';
$string['completion-title-manual-n'] = 'علّمه بأنه مكتمل';
$string['completion-title-manual-y'] = 'علّمه بأنه غير مكتمل';
$string['completionupdated'] = 'استكمال الإنجاز للنشاط <b>{$a}</b>';
$string['completionusegrade'] = 'الدرجة المطلوبة';
$string['completionusegrade_desc'] = 'يجب أن يحصل الطالب على علامة لكي يستطيع إكمال هذا النشاط';
$string['completionusegrade_help'] = 'عند التفعيل، يعتبر النشاط مكتملاً عندما يحصل الطالب على العلامة. وتظهر أيقونات النجاح والرسوب إذا تم وضع علامة نجاح للنشاط.';
$string['completionview'] = 'الاستعراض مطلوب';
$string['completionview_desc'] = 'يجب على الطلاب استعراض هذا النشاط لإكماله';
$string['completion-y'] = 'اكتمل';
$string['completion-y-override'] = 'أُنجز (حُدد بواسطة {$a})';
$string['configcompletiondefault'] = 'الإعداد الافتراضي لتتبع الإكمال عند إنشاء أنشطة جديدة.';
$string['configenablecompletion'] = 'عند التفعيل، بيمح لك هذا بتشغيل مزايا تتبع الإكمال (التقدم) على مستوى المقرر.';
$string['confirmselfcompletion'] = 'تأكيد الإكمال الذاتي';
$string['courseaggregation'] = 'الشرط يتطلب';
$string['courseaggregation_all'] = 'سيتم الانتهاء من جميع الدورات المختارة';
$string['courseaggregation_any'] = 'أي دورات مختارة يجب إكمالها';
$string['coursealreadycompleted'] = 'لقد اتممت هذا المقرر الدراسي';
$string['coursecomplete'] = 'اكتمل المقرر';
$string['coursecompleted'] = 'المقرر مكتمل';
$string['coursecompletion'] = 'إكمال الدورة';
$string['coursecompletioncondition'] = 'الحالة: {$a}';
$string['coursegrade'] = 'علامة المقرر';
$string['coursesavailable'] = 'المقررات المتوافرة';
$string['coursesavailableexplaination'] = '<i>يجب ضبط معايير إكمال المقرر لكي يظهر المقرر في القائمة</i>';
$string['criteria'] = 'معايير';
$string['criteriagroup'] = 'مجموعة المعايير';
$string['criteriarequiredall'] = 'كل المعايير في الأسفل مطلوبة';
$string['criteriarequiredany'] = 'أي معيار في الأسفل مطلوب';
$string['csvdownload'] = 'حمل بتنسيق الجداول الإلكترونية (UTF-8 .csv)';
$string['datepassed'] = 'jadv';
$string['days'] = 'أيام';
$string['daysoftotal'] = '{$a->days} من {$a->total}';
$string['defaultcompletion'] = 'إكمال النشاط الافتراضي';
$string['defaultcompletionupdated'] = 'التغييرات المحفوظة';
$string['deletecompletiondata'] = 'حذف بيانات الإكمال';
$string['dependencies'] = 'تبعيات';
$string['dependenciescompleted'] = 'إكمال دورات أخرى';
$string['editcoursecompletionsettings'] = 'تحرير إعدادات إكمال المقرر';
$string['enablecompletion'] = 'تفعيل تتبع الإكمال';
$string['enablecompletion_help'] = 'في حالة التمكين ، قد يتم تعيين شروط إتمام النشاط في إعدادات النشاط و/أو قد يتم تعيين شروط إكمال الدورة. من المستحسن تمكين ذلك بحيث يتم عرض البيانات ذات الأهمية في نظرة عامة الدورة على لوحة التحكم.';
$string['enrolmentduration'] = 'يوم باقي';
$string['enrolmentdurationlength'] = 'يجب أن يظل المستخدم مسجلاً في';
$string['err_noactivities'] = 'خيارات الإكمال غير مفعّلة لأي من النشاطات، لذا لا يمكن عرض أي منها. يمكنك تفعيل معلومات الإكمال عبر تحرير إعدادات النشاط.';
$string['err_nocourses'] = 'خيارات الإكمال غير مفعّلة لأي من المقررات الأخرى، لذا لا يمكن عرض أي منها. يمكنك تفعيل الإكمال للمقرر من إعدادات المقرر.';
$string['err_nograde'] = 'لم يتم وضع علامة نجاح لهذا المقرر. يجب عليك إنشاء علامة نجاح لهذا المقرر لتفعيل هذا النوع من المعايير.';
$string['err_noroles'] = 'لا يوجد دور له إمكانية \'moodle/course:markcomplete\' في هذا المقرر. يمكنك تفعيل هذا المعيار بإضافة هذه الإمكانية للدور/الأدوار.';
$string['err_nousers'] = 'لا يوجد طلاب في هذا المقرر أو المجموعة ليتم عرض معلومات إكمالهم. (افتراضياً، يتم عرض معلومات الإكمال للطلاب فقط، لذا إن لم يكن هناك طلاب سترى هذا الخطأ. يمكن للمدراء تعديل هذا الخيار عبر لوحة الإدارة)';
$string['err_settingslocked'] = 'لقد قام طالب أو أكثر بإكمال المعايير لذا فقد تم قفل الإعدادات. إلغاء قفل إعدادات ومعايير الإكمال سيؤدي إلى حذف أي بيانات موجودة للمستخدمين مما قد يسبب التشويش.';
$string['err_system'] = 'حدث خطأ داخلي في نظام الإكمال. (يمكن لمديري النظام تفعيل معلومات التنقيح لمزيد من المعلومات.)';
$string['eventcoursecompleted'] = 'أُنجزت الدورة التدريبية';
$string['eventcoursecompletionupdated'] = 'استكمال الدورة';
$string['eventcoursemodulecompletionupdated'] = 'استكمال نشاط الدورة';
$string['eventdefaultcompletionupdated'] = 'تم تحديث الإعداد الافتراضي لإتمام نشاط الدورة';
$string['excelcsvdownload'] = 'تحميل بتنسيق متوافق مع إكسل (.csv)';
$string['fraction'] = 'جزء';
$string['graderequired'] = 'درجة الدورة المطلوبة';
$string['gradexrequired'] = '{$a} مطلوب';
$string['hiddenrules'] = 'تم إخفاء بعض الإعدادات الخاصة بـ <b>{$a}</b> . لعرض إلغاء تحديد أنشطة أخرى';
$string['inprogress'] = 'قيد التنفيذ';
$string['manual'] = 'كتيب';
$string['manualcompletionby'] = 'إكمال يدوي بواسطة';
$string['manualcompletionbynote'] = 'ملاحظة: القدرة على المزاج/الدورة: يجب السماح للعلامة لكي يظهر دور في القائمة.';
$string['manualselfcompletion'] = 'إكمال يدوي ذاتي';
$string['manualselfcompletionnote'] = 'ملاحظة: يجب إضافة كتلة الإكمال الذاتي إلى الدورة إذا تم تمكين الإكمال الذاتي اليدوي.';
$string['markcomplete'] = 'علّمه بأنه مكتمل';
$string['markedcompleteby'] = 'علّمه {$a} بأنه مكتمل';
$string['markingyourselfcomplete'] = 'اعتبار نفسك منتهياً (مكملاً)';
$string['modifybulkactions'] = 'تعديل الإجراءات التي ترغب في تحريرها بالجملة';
$string['moredetails'] = 'المزيد من التفاصيل';
$string['nocriteriaset'] = 'لم يتم إعداد معايير محددة لإكمال هذا المقرر الدراسي';
$string['nogradeitem'] = 'يتطلب تمكين can\'t الصف لـ <b>{$a}</b> لأنه لم يتم تصنيف النشاط.';
$string['notcompleted'] = 'لم يكتمل';
$string['notenroled'] = 'أنت لست مسجلاً كطالب في هذا المقرر';
$string['nottracked'] = 'أنت حاليا لا يتم تعقبك قبل الانتهاء في هذه الدورة';
$string['notyetstarted'] = 'لم يبدأ بعد';
$string['overallaggregation'] = 'متطلبات الإنجاز';
$string['overallaggregation_all'] = 'تكتمل الدورة عند استيفاء جميع الشروط';
$string['overallaggregation_any'] = 'تكتمل الدورة عند استيفاء أي من الشروط';
$string['pending'] = 'معلق';
$string['periodpostenrolment'] = 'الفترة ما بعد التسجيل';
$string['privacy:metadata:completionstate'] = 'إذا تم الانتهاء من النشاط';
$string['privacy:metadata:course'] = 'معرف الدورة';
$string['privacy:metadata:coursecompletedsummary'] = 'تخزين المعلومات حول المستخدمين الذين أتموا المعايير في دورة';
$string['privacy:metadata:coursemoduleid'] = 'معرف النشاط';
$string['privacy:metadata:coursemodulesummary'] = 'تخزين بيانات إكمال النشاط للمستخدم';
$string['privacy:metadata:coursesummary'] = 'يخزن بيانات إكمال الدورة للمستخدم.';
$string['privacy:metadata:gradefinal'] = 'الصف النهائي الذي تم استلامه لإكمال الدورة';
$string['privacy:metadata:overrideby'] = 'معرف المستخدم للشخص الذي تجاوز إكمال النشاط';
$string['privacy:metadata:reaggregate'] = 'إذا تم إعادة تجميع إكمال الدورة.';
$string['privacy:metadata:timecompleted'] = 'الوقت الذي تم الانتهاء من الدورة.';
$string['privacy:metadata:timeenrolled'] = 'الوقت الذي تم فيه تسجيل المستخدم في الدورة';
$string['privacy:metadata:timemodified'] = 'الوقت الذي تم فيه تعديل اكتمال النشاط';
$string['privacy:metadata:timestarted'] = 'الوقت الذي بدأت فيه الدورة.';
$string['privacy:metadata:unenroled'] = 'إذا كان المستخدم غير مسجل في الدورة';
$string['privacy:metadata:userid'] = 'معرف المستخدم للشخص مع بيانات إكمال الدورة التدريبية والنشاط';
$string['privacy:metadata:viewed'] = 'إذا تم عرض النشاط';
$string['progress'] = 'تقدّم الطالب';
$string['progress-title'] = '{$a->user}، {$a->activity}: {$a->state} {$a->date}';
$string['progresstotal'] = 'التقدم المحرز: {$a->complete} / {$a->total}';
$string['recognitionofpriorlearning'] = 'تمييز التعلم السابق';
$string['remainingenroledfortime'] = 'ابق مسجلاً للمدة الزمنية المحددة';
$string['remainingenroleduntildate'] = 'ابق مسجلاً حتى التاريخ المحدد';
$string['reportpage'] = 'عرض المستخدمين من {$a->from} إلى {$a->to} من أصل {$a->total}';
$string['requiredcriteria'] = 'المعايير المطلوبة';
$string['resetactivities'] = 'مسح جميع الأنشطة والموارد التي تم التحقق منها';
$string['restoringcompletiondata'] = 'كتابة بيانات الإكمال';
$string['roleaggregation'] = 'الشرط يتطلب';
$string['roleaggregation_all'] = 'جميع الأدوار المحددة لوضع علامة عند استيفاء الشرط';
$string['roleaggregation_any'] = 'أي أدوار محددة لوضع علامة عند استيفاء الشرط';
$string['roleidnotfound'] = 'لم يتم العثور على معرف الدور {$a}';
$string['saved'] = 'تم الحفظ';
$string['seedetails'] = 'مشاهدة التفاصيل';
$string['select'] = 'إختار';
$string['self'] = 'ذاتي';
$string['selfcompletion'] = 'إكمال ذاتي';
$string['showinguser'] = 'عرض المستخدم';
$string['unenrolingfromcourse'] = 'إلغاء التسجيل من المقرر';
$string['unenrolment'] = 'إلغاء التسجيل';
$string['unit'] = 'الوحدة';
$string['unlockcompletion'] = 'إلغاء قفل خيارات الإكمال';
$string['unlockcompletiondelete'] = 'إلغاء قفل خيارات الإكمال وحذف بيانات إكمال المستخدم';
$string['updateactivities'] = 'تحديث حالة إنجاز الأنشطة التي تم التحقق منها';
$string['usealternateselector'] = 'استخدم محدد المقرر البديل';
$string['usernotenroled'] = 'المستخدم غير منضم لهذا المقرر الدراسيِ';
$string['viewcoursereport'] = 'عرض تقرير المقرر';
$string['viewingactivity'] = 'عرض {$a}';
$string['withconditions'] = 'مع الظروف';
$string['writingcompletiondata'] = 'كتابة بيانات الإكمال';
$string['xdays'] = '{$a} يوم';
$string['yourprogress'] = 'تقدمك';
