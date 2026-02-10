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

$string['access'] = 'آخر مرة تم الوصول إليها قبل';
$string['anycategory'] = 'أي فئة';
$string['archive'] = 'أرشيف الدورات';
$string['archivedeletesetting'] = 'تأخير حذف الأرشيف';
$string['archivedeletesetting_help'] = 'كم يوما سيتم تأجيل حذف الأرشيف.';
$string['archiveemail'] = 'إرسال رسائل البريد الإلكتروني “سيتم أرشفة الدورة”';
$string['archivelimit'] = 'أرشيف محدد البحث';
$string['archivelimit_help'] = 'أقصى قدر من النتائج التي تظهر على الشاشة';
$string['archivelimitstring'] = 'الحد الأقصى للبيان';
$string['archivelist'] = 'أرشيف الدورة';
$string['archivelocation'] = 'الدليل الفرعي لأرشيف الدورة';
$string['archiverecoverform'] = 'قيد الحذف';
$string['archivewarningemailsetting'] = 'تحذير البريد الإلكتروني الافتراضي لأرشيف الدورة';
$string['archivewarningemailsettingdefault'] = '% إلى نود أن نعلمكم أن دورة (دورات) الموودل التالية التي قمت بتدريسها سيتم أرشفتها قريبًا. وهذا يعني أن الدورة سوف تكون احتياطية في حالتها الحالية ومن ثم إزالتها من موودل. إذا كنت ترغب في الانسحاب من هذه العملية في إحدى الدورات التالية ، يرجى النقر على الرابط الموجود بجانب الدورة. % الدورات شكرا لك.';
$string['archivewarningemailsetting_help'] = 'هذه هي محتويات البريد الإلكتروني التي سيتم إرسالها إلى جميع المعلمين من الدورة التي يتم اختيارها ليتم أرشفتها.';
$string['archivewarningsubject'] = 'ملاحظة: سيتم أرشفة الدورات قريبا.';
$string['back'] = 'ابدأ من جديد';
$string['cannotdeletecoursenotexist'] = 'لا يمكن حذف مسار غير موجود';
$string['category'] = 'الفئة';
$string['cli_cannot_continue'] = '~ مثل ~ nSTOPPED: لا توجد بيانات كافية للمتابعة. \\ n';
$string['cli_question_archive'] = 'أرشفة وحذف هذه الدورات {$a} ؟';
$string['cli_question_archiveemail'] = 'إرسال هؤلاء المستخدمين {$a} البريد الإلكتروني “دورة لتكون أرشفة” ؟';
$string['cli_question_delete'] = 'حذف هذه الدورات {$a} ؟';
$string['cli_question_hide'] = 'إخفاء هذه الدورات {$a} ؟';
$string['cli_question_hideemail'] = 'إرسال هؤلاء المستخدمين {$a} البريد الإلكتروني “بالطبع أن تكون مخفية” ؟';
$string['confirm'] = 'استمر';
$string['confirmdelete'] = 'هل أنت متأكد من رغبتك في الحذف ؟';
$string['confirmmessage'] = 'هل أنت متأكد من أنك تريد {$a}';
$string['confirmmessagearchive'] = 'أرشيف وإزالة هذه الدورات {$a} ؟';
$string['confirmmessagearchiveemail'] = 'إرسال بريد إلكتروني إلى هؤلاء أصحاب دورة {$a} ؟';
$string['confirmmessagedelete'] = 'إزالة هذه الدورات {$a} تماما ؟';
$string['confirmmessagehide'] = 'إخفاء هذه الدورات {$a} ؟';
$string['confirmmessagehideemail'] = 'إرسال بريد إلكتروني إلى هؤلاء أصحاب دورة {$a} ؟';
$string['confirmmessageoptout'] = 'إلغاء الاشتراك هذه الدورات {$a}?';
$string['confirmrestore'] = 'استعادة حذف الأرشيف المعلق ؟';
$string['coursearchiver'] = 'أرشيف الدورة';
$string['coursearchiver_help'] = 'البحث عن الدورات باستخدام المعايير التالية: الاسم القصير المطابقة ، الاسم الكامل ، رقم الهوية ، كورسيد ، تاريخ الوصول إلى الدورة الأخيرة ، أو * الدورات الفارغة. ~ ككت ~ ن يتم عرض الدورات كما الرمادي خارج إذا كانت مخفية بالفعل. سيكون للاسم الكامل للدورة خط من خلاله إذا كانت الدورة التدريبية فارغة. \\ n \\ QUT ~ n \\ n ملاحظة: سيؤدي البحث الأخير إلى إرجاع الدورات التي تم إنشاؤها قبل التاريخ المقدم. \\ n ملاحظة: قد تختلف كمية عناوين البريد الإلكتروني التي تم العثور عليها عن رسائل البريد الإلكتروني المرسلة. هذا له سببان. \\ n 1. الدورة التي تكون مخفية بالفعل لن ترسل رسالة بريد إلكتروني لإخطار المالك (المالكين) إذا تم تحديد الدورة لتكون مخفية. \\ n 2. سيتم ضم عنوان واحد يظهر تحت دورات متعددة في بريد إلكتروني واحد. \\ n \\ n * يتم تعريف الدورات الفارغة على أنها 0 مهام ، 0 موارد ، 0 فئات في gradebook ، و 0 عناصر الصف في gradebook.';
$string['coursearchiverpath'] = 'مسار المجلد لتخزين الدورات التدريبية المؤرشفة';
$string['coursearchiverpath_help'] = 'هذا المسار يتعلق بـ Moodle $CFG- > dataroot';
$string['coursearchiverpreview'] = 'تحميل معاينة الدورات';
$string['coursearchiverresult'] = 'تحميل نتائج الدورات';
$string['coursearchiver_settings'] = 'إعدادات أرشيف الدورة';
$string['coursedeleted'] = 'تم حذف الدورة التدريبية';
$string['coursedeletionnotallowed'] = 'حذف الدورة غير مسموح به';
$string['coursefullname'] = 'الاسم الكامل للدورة';
$string['courseid'] = 'معرف الدورة';
$string['courseidnum'] = 'رقم الرقم المعهدي للدورة';
$string['course_readded'] = 'تم حذف {$a->fullname} من قائمة عدم التقيد. شكرًا لك.';
$string['courseselector'] = 'نتائج البحث عن الدورة';
$string['courseshortname'] = 'اسم قصير للدورة';
$string['course_skipped'] = 'سيتم تخطي {$a->fullname} للشهر (الأشهر) التالية {$a->optoutmonths}. شكراً لك.';
$string['courseteacher'] = 'اسم المستخدم/البريد الإلكتروني للمدرس/المعلم';
$string['createdbefore'] = 'تم إنشاؤه من قبل';
$string['crontask'] = 'مهمة حذف أرشيف الدورة';
$string['delete'] = 'حذف المقررات الدراسية';
$string['deletedarchiveemails'] = 'عناوين البريد الإلكتروني للمعلم';
$string['deselectall'] = 'إلغاء تحديد الكل';
$string['email'] = 'إرسال بريد إلكتروني';
$string['emailselector'] = 'المستخدمون الذين تم اختيارهم لتلقي رسائل البريد الإلكتروني.';
$string['empty'] = 'فارغ';
$string['emptycourse'] = 'دورة فارغة';
$string['emptyonly'] = 'فقط إرجاع الدورات الفارغة';
$string['errorarchivefile'] = 'ملف أرشيف الدورة غير موجود.';
$string['errorarchivepath'] = 'تعذر إنشاء مسار الأرشيف.';
$string['errorarchivingcourse'] = 'الدورة: ({$a->id}) تعذر حفظ {$a->fullname}.';
$string['errorbackup'] = 'فشل النسخ الاحتياطي.';
$string['errordeletingcourse'] = 'الدورة: ({$a->id}) تعذّر حذف {$a->fullname}.';
$string['erroremptysearch'] = 'لا توجد معايير بحث معطاة.';
$string['errorhidingcourse'] = 'بالطبع: ({$a->id}) {$a->fullname} لا يمكن أن تكون مخفية.';
$string['errorinsufficientdata'] = 'لا توجد معلومات كافية لتنفيذ هذا الإجراء';
$string['error_key'] = 'مفتاح الأمان غير صحيح.';
$string['errormissingcourses'] = 'متغير% المساقات مفقود من قالب البريد الإلكتروني. هذه قائمة بالدورات التدريبية.';
$string['errormissingto'] = 'المتغير% إلى مفقود من قالب البريد الإلكتروني. هذا هو اسم المستلم.';
$string['error_nocourseid'] = 'لم يحتوي سجل الدورة على معرف';
$string['errornoform'] = 'لم يتم إعطاء النموذج.';
$string['errornonnumericaccess'] = 'يجب أن يكون الوصول رقميًا (الطابع الزمني لـ UNIX)';
$string['errornonnumericid'] = 'يجب أن يكون معرف الدورة رقميًا';
$string['erroroptoutcourse'] = 'الدورة: ({$a->id}) تعذر اختيار {$a->fullname}.';
$string['errors'] = 'أخطاء';
$string['errors_count'] = 'الأخطاء: {$a}';
$string['errorsendingemail'] = 'فشل البريد الإلكتروني إلى {$a->firstname} {$a->lastname} (';
$string['errorvalidarchive'] = 'ملف نسخ احتياطي غير صالح.';
$string['hidden'] = 'مخفي';
$string['hide'] = 'إخفاء الدورات';
$string['hideemail'] = 'إرسال رسائل البريد الإلكتروني “دورة لتكون مخفية”';
$string['hidewarningemailsetting'] = 'تحذير البريد الإلكتروني الافتراضي عن إخفاء الدورة التدريبية';
$string['hidewarningemailsettingdefault'] = '% إلى نود أن نعلمكم أن دورة (دورات) الموودل التالية التي قمت بتدريسها سيتم إخفاؤها قريباً. وهذا يعني أن الطلاب الذين لا يزالون مسجلين في الدورة لن يكون لديهم إمكانية الوصول إلى الدورات. إذا كنت ترغب في الانسحاب من هذه العملية في إحدى الدورات التالية ، يرجى النقر على الرابط الموجود بجانب الدورة. % الدورات شكرا لك.';
$string['hidewarningemailsetting_help'] = 'هذه هي محتويات البريد الإلكتروني التي سيتم إرسالها إلى جميع المعلمين من الدورة التي يتم اختيارها لتكون مخفية.';
$string['hidewarningsubject'] = 'ملاحظة: سيتم إخفاء الدورات قريبا.';
$string['includesubcat'] = 'إدراج الدورات في الفئات الفرعية';
$string['invalidmode'] = 'لم يتم إعطاء وضع صالح للأداة.';
$string['messageprovider:courseowner'] = 'إخطارات من أداة أرشيف/إخفاء الدورة.';
$string['never'] = 'أبدا';
$string['nocoursesfound'] = 'وقد أدى البحث إلى 0 دورات وجدت.';
$string['nocoursesselected'] = 'لتنفيذ هذا الإجراء يجب أن يكون لديك دورة واحدة على الأقل مختارة.';
$string['noticecoursehidden'] = 'بالطبع: ({$a->id}) {$a->fullname} كان مخفيا بالفعل.';
$string['notices'] = 'الإشعارات';
$string['notices_count'] = 'الإشعارات: {$a}';
$string['nousersfound'] = 'لا يوجد مالكي دورة لإشعار';
$string['nousersselected'] = 'لتنفيذ هذا الإجراء يجب أن يكون لديك مستخدم واحد على الأقل المحدد.';
$string['optout'] = 'دورات إلغاء الاشتراك';
$string['optoutarchive'] = 'عدم أرشفة هذه الدورة التدريبية';
$string['optoutby'] = 'طلب من قبل';
$string['optouthide'] = 'لا تخفي هذه الدورة';
$string['optoutleft'] = '{$a} أيام متبقية';
$string['optoutlist'] = 'إدارة قائمة التقيد';
$string['optoutmonthssetting'] = 'بالطبع اختيار الثبات';
$string['optoutmonthssetting_help'] = 'كم عدد الأشهر التي سيتم فيها تطبيق الانسحاب لكل دورة.';
$string['optouttime'] = 'الوقت المتبقي';
$string['outaccess'] = 'آخر وصول';
$string['outemail'] = 'إيميل';
$string['outfirstname'] = 'الاسم الأول';
$string['outfullname'] = 'الاسم الكامل';
$string['outid'] = 'هو';
$string['outidnumber'] = 'رقم الهوية';
$string['outlastname'] = 'اسم العائلة';
$string['outowners'] = 'مالكي الدورة';
$string['outselected'] = 'اختيار';
$string['outshortname'] = 'الاسم القصير';
$string['outuse'] = 'آخر استخدام';
$string['pluginname'] = 'أرشيف الدورة';
$string['privacy:metadata'] = 'لا يحتوي المكون الإضافي على بيانات المستخدم.';
$string['processarchiving'] = 'أرشفة الدورات المختارة';
$string['processcomplete'] = 'اكتمال العملية';
$string['processdeleting'] = 'حذف المقررات الدراسية المختارة';
$string['processemailing'] = 'إرسال رسائل البريد الإلكتروني';
$string['processhiding'] = 'إخفاء الدورات المختارة';
$string['processoptout'] = 'اختيار الدورات التدريبية المختارة';
$string['processstarted'] = 'لقد بدأت العملية بالفعل';
$string['recover'] = 'استعادة الدورات';
$string['results'] = 'النتائج';
$string['results_archive'] = 'الدورات المحفوظة في الأرشيف: {$a}';
$string['results_archiveemail'] = 'أرشيف بالطبع رسائل البريد الإلكتروني تحذير المرسلة: {$a}';
$string['results_courselist'] = 'المقررات المدرجة: {$a}';
$string['results_delete'] = 'الدورات المحذوفة: {$a}';
$string['results_getemails'] = 'عناوين البريد الإلكتروني المجمعة: {$a}';
$string['results_hide'] = 'الدورات المخفية: {$a}';
$string['results_hideemail'] = 'رسائل البريد الإلكتروني تحذير بالطبع المخفية المرسلة: {$a}';
$string['results_optout'] = 'دورات اختيار الاشتراك: {$a}';
$string['resume'] = 'السيرة الذاتية';
$string['resumenone'] = 'لم يتم العثور على عمليات حفظ';
$string['resumeselect'] = 'اختر نقطة حفظ';
$string['save'] = 'إنشاء نقطة حفظ';
$string['saved'] = 'تم إجراء حفظ نقطة';
$string['search'] = 'البحث عن الدورات';
$string['selectall'] = 'اختر الكل';
$string['status'] = 'منزلة';
$string['step2savetitle'] = 'حفظ قائمة الدورات {$a}';
$string['step3savetitle'] = 'حفظ قائمة البريد الإلكتروني {$a}';
$string['unknownerror'] = 'أدت العملية إلى خطأ يتطلب إعادة تشغيل العملية.';
$string['visible'] = 'منظور';
