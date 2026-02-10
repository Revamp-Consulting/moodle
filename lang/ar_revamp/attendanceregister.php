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

$string['are_you_sure_to_delete_offline_session'] = 'هل أنت متأكد من حذف جلسة العمل هذه دون اتصال ؟';
$string['attendanceregister:addinstance'] = 'إضافة سجل حضور جديد';
$string['attendanceregister:addotherofflinesess'] = 'يمكن إضافة جلسات دون اتصال على people\'s أخرى تسجيل';
$string['attendanceregister:addownofflinesess'] = 'يمكن إضافة جلسات دون اتصال على سجله الخاص';
$string['attendanceregister:deleteotherofflinesess'] = 'يمكن حذف جلسات العمل دون اتصال على people\'s أخرى تسجيل';
$string['attendanceregister:deleteownofflinesess'] = 'يمكن حذف جلسات العمل دون اتصال من سجله الخاص';
$string['attendanceregister:recalcsessions'] = 'يمكن إجبار الحضور Register\'s جلسات إعادة الحساب';
$string['attendanceregister:tracked'] = 'يتم تتبع بواسطة سجل الحضور';
$string['attendanceregister:viewotherregisters'] = 'يمكن الاطلاع على سجلات الحضور الأخرى people\'s';
$string['attendanceregister:viewownregister'] = 'يمكنه الاطلاع على سجلات الحضور الخاصة به';
$string['back_to_normal'] = 'العودة إلى الإصدار العادي';
$string['back_to_tracked_user_list'] = 'العودة إلى قائمة المستخدمين المتعقبين';
$string['click_for_detail'] = 'انقر لمزيد من التفاصيل';
$string['comments'] = 'تعليقات';
$string['completiondurationgroup'] = 'إجمالي وقت التتبع';
$string['completiontotalduration'] = 'تتطلب الوقت [دقائق]';
$string['count'] = '#';
$string['crontask'] = 'إعادة حساب الحاضورتسجيل الجلسات';
$string['dayscertificable'] = 'أيام العودة';
$string['dayscertificable_exceeded'] = 'يجب أن لا يكون أكثر من {$a} قبل أيام';
$string['dayscertificable_help'] = 'يحد من عمر جلسات العمل دون اتصال. لا<br /> يجوز للطالب تسجيل جلسة عمل دون اتصال أقدم من هذا العدد من الأيام.';
$string['duration'] = 'مدة';
$string['duration_hh_mm'] = '{$a->hours} ساعة ، {$a->minutes} دقيقة';
$string['duration_mm'] = '{$a->minutes} دقيقة';
$string['enable_offline_sessions_certification'] = 'تمكين جلسات العمل دون اتصال';
$string['end'] = 'نهاية';
$string['first_calc_at_next_cron_run'] = 'سيتم عرض أي جلسة سابقة في كرون المقبل';
$string['force_recalc_all_session'] = 'إعادة حساب جميع الجلسات عبر الإنترنت';
$string['force_recalc_all_session_help'] = 'حذف وإعادة حساب جميع جلسات العمل عبر الإنترنت لجميع المستخدمين المتعقبين. <br /> عادة <b>لا تحتاج إلى القيام بذلك</b>! يتم حساب جلسات العمل<br /> الجديدة تلقائيًا في الخلفية (بعد بعض التأخير). قد تكون<br /> هذه العملية مفيدة <b>فقط</b>: <ul> <li>بعد تغيير دور المستخدم الذي تصرف سابقا في أي من الدورات المتعقبة مع دور مختلف (أي تغيير من المعلم إلى الطالب ، عندما يتم تتبع Studet والمعلم لا). <li>بعد تعديل إعدادات التسجيل التي تؤثر على حساب الجلسات (أي <i>وضع تتبع الحضور</i>، <i>مهلة جلسة العمل عبر الإنترنت</i>)</li> </ul> <b>لا تحتاج إلى إعادة الحساب عند تسجيل مستخدمين جدد</b>!</li> يمكن تنفيذ<br /><br />إعادة الحساب على الفور أو من المقرر تنفيذها بواسطة cron التالي. يمكن أن يكون التنفيذ المجدول أكثر كفاءة للدورات المزدحمة للغاية.';
$string['force_recalc_all_session_now'] = 'إعادة حساب الجلسات ، الآن';
$string['force_recalc_user_session'] = 'إعادة حساب هذه الجلسات عبر الإنترنت User\'s';
$string['force_recalc_user_session_help'] = 'حذف وإعادة حساب جميع الجلسات عبر الإنترنت لهذا المستخدم. <br /> عادة <b>لا تحتاج إلى القيام بذلك</b>! يتم حساب جلسات العمل<br /> الجديدة تلقائيًا في الخلفية (بعد بعض التأخير). قد تكون<br /> هذه العملية مفيدة <b>فقط</b>: <ul> <li>بعد تغيير دور المستخدم ، النمل انه/انها تصرفت سابقا في أي من الدورات تعقب مع دور مختلف (أي تغيير من المعلم إلى الطالب ، عندما يتم تتبع Studet والمعلم لا). </li> <li>بعد تعديل إعدادات التسجيل التي تؤثر على حساب جلسات العمل (أي <i>وضع تتبع الحضور</i>، <i>مهلة جلسة العمل عبر الإنترنت</i>)</li> </ul>';
$string['fullname'] = 'اسم';
$string['grandtotal_time'] = 'إجمالي الوقت';
$string['insert_new_offline_session'] = 'إدراج جلسة عمل جديدة دون اتصال';
$string['insert_new_offline_session_for_another_user'] = 'إدراج جلسة عمل جديدة دون اتصال لـ {$a->fullname}';
$string['last_calc_online_session_logout'] = 'آخر تسجيل على الانترنت نهاية الجلسة (باستثناء الجلسة الحالية)';
$string['last_session_logout'] = 'نهاية الجلسة الأخيرة';
$string['last_site_access'] = 'آخر نشاط على الموقع';
$string['last_site_login'] = 'آخر تسجيل دخول على الموقع';
$string['login_must_be_before_logout'] = 'ابدأ بعد النهاية!';
$string['logout_is_future'] = 'قد لا يكون في المستقبل';
$string['mandatory_offline_sessions_comments'] = 'تعليقات إلزامية';
$string['mandatoryofflinespecifycourse'] = 'اختيار الدورة الإلزامية';
$string['mandatoryofflinespecifycourse_help'] = 'تحديد دورة في جلسات غير اتصال سيكون إلزاميا';
$string['maynotaddselfcertforother'] = 'لا يمكنك إضافة جلسات عمل دون اتصال للمستخدمين الآخرين.';
$string['mod_attendance_recalculation'] = 'وحدة إعادة حساب سجل لتحديثات جلسات العمل';
$string['modulename'] = 'تسجيل الحضور';
$string['modulename_help'] = 'تسجيل الحضور بحساب الوقت الذي يقضيه المستخدمون في العمل في الدورات عبر الإنترنت. السماح للمستخدم تسجيل الأنشطة دون اتصال<br /> اختياريًا. <br /> اعتمادا على نمط الحضور ، يمكن للسجل تتبع الأنشطة في دورة واحدة ، في جميع الدورات في نفس الفئة أو في جميع الدورات “ميتا المرتبطة” بدورة التسجيل. يتم حساب جلسات العمل<br /> عبر الإنترنت على إدخالات السجل المسجلة بواسطة Moodle. <b>تتم إضافة جلسات<br /> جديدة عبر الإنترنت مع بعض التأخير بواسطة cron ، بعد خروج المستخدم. </b>';
$string['modulenameplural'] = 'سجلات الحضور';
$string['never'] = '(أبدا)';
$string['no_refcourse'] = '(لم يتم تحديد مقرر دراسي)';
$string['no_session'] = 'لا توجد جلسة';
$string['no_session_for_this_user'] = '- لا جلسة لهذا المستخدم ، حتى الآن -';
$string['no_tracked_user'] = '- لا مستخدم تتبع من قبل هذا التسجيل الحضور -';
$string['not_specified'] = '(غير محدد)';
$string['offline'] = 'غير متصل';
$string['offlinecomments'] = 'User\'s تعليقات';
$string['offlinecomments_help'] = 'تمكين إضافة تعليقات نصية إلى جلسات العمل دون اتصال';
$string['offline_refcourse_duration'] = 'الوقت دون اتصال ، الدورة التدريبية:';
$string['offline_session_comments'] = 'تعليقات';
$string['offline_session_comments_help'] = 'وصف موضوع جلسة العمل دون اتصال.';
$string['offline_session_deleted'] = 'تم حذف جلسة العمل دون اتصال';
$string['offline_session_end'] = 'نهاية';
$string['offline_session_ref_course'] = 'ref.بالطبع';
$string['offline_session_ref_course_help'] = 'حدد الدورة التدريبية التي تم العمل فيها دون اتصال أو الدورة التي تغطي موضوع العمل.';
$string['offline_session_saved'] = 'جلسة عمل جديدة دون اتصال تم حفظها';
$string['offline_sessions_certification'] = 'جلسات العمل دون اتصال';
$string['offline_sessions_certification_help'] = 'تمكين المستخدمين من إدراج جلسات عمل دون اتصال. <br /> هذا هو نوع من <i>المصادقة الذاتية</i> للعمل المنجز. <br /> وقد يكون ذلك مفيداً إذا اقتضت “البيروقراطية” الاحتفاظ بسجل لكل أنشطة student\'s. يمكن للمستخدمين الحقيقيين<br /> فقط إضافة جلسات دون اتصال: <i>تم تسجيل الدخول كـ... لا يمكن للمشرفين !</i>';
$string['offline_session_start'] = 'بدأ';
$string['offline_session_start_help'] = 'حدد البدء والانتهاء تاريخ ووقت جلسة العمل دون اتصال التي تريد إرسالها. قد لا تتداخل جلسة العمل دون اتصال مع أي جلسة تم تسجيلها مسبقًا ، سواء عبر الإنترنت أو دون اتصال ، أو مع جلسة العمل الحالية عبر الإنترنت .<br />';
$string['offline_sessions_total_duration'] = 'الوقت الإجمالي دون اتصال';
$string['offlinespecifycourse'] = 'تحديد الدورة التدريبية في جلسات العمل دون اتصال';
$string['offlinespecifycourse_help'] = 'السماح للمستخدم بتحديد الدورة التدريبية التي ترتبط بها جلسة العمل دون اتصال. ولا يكون<br /> هذا مفيداً إلا إذا كان السجل يتتبع أكثر من دورة دراسية واحدة (أي أن وضع الحضور هو “الفئة” أو “المرتبطة بميتا”)';
$string['online'] = 'على الانترنت';
$string['online_offline'] = 'على الانترنت/غير متصل';
$string['online_sessions_total_duration'] = 'الوقت الإجمالي لدورات الإنترنت';
$string['online_session_updated'] = 'تم تحديث جلسات العمل عبر الإنترنت';
$string['online_session_updated_report'] = '{$a->fullname} تم تحديث الجلسات عبر الإنترنت: {$a->numnewsessions} تم العثور على جديد';
$string['onlyrealusercanaddofflinesessions'] = 'يمكن للمستخدم الحقيقي فقط إضافة جلسة عمل دون اتصال';
$string['onlyrealusercandeleteofflinesessions'] = 'يمكن للمستخدم الحقيقي فقط حذف جلسات العمل دون اتصال';
$string['overlaps_current_session'] = 'تداخل الجلسة الحالية عبر الإنترنت (منذ تسجيل الدخول الحالي)';
$string['overlaps_old_sessions'] = 'تداخل جلسة أخرى ، سواء عبر الإنترنت أو دون اتصال';
$string['participants_attendance_report_viewed'] = 'عرض تقرير حضور المشاركين';
$string['pluginadministration'] = 'إدارة سجل الحضور';
$string['pluginname'] = 'تسجيل الحضور';
$string['prev_site_login'] = 'تسجيل الدخول السابق على الموقع';
$string['recalc_already_pending'] = '(بالفعل في انتظار التنفيذ على كرون المقبل)';
$string['recalc_complete'] = 'اكتملت إعادة الحساب في الجلسات';
$string['recalc_scheduled'] = 'تم جدولة إعادة حساب الجلسة ، وسيتم تنفيذها في Cron التالي';
$string['recalc_scheduled_on_next_cron'] = 'من المقرر إعادة حساب الجلسات للتنفيذ على كرون المقبل';
$string['ref_course'] = 'ref.بالطبع';
$string['registername'] = 'الحضور اسم التسجيل';
$string['registertype'] = 'وضع تتبع الحضور';
$string['registertype_help'] = 'تحدد طرق تتبع الحضور الدورات التي يتبعها السجل (أي حيث سيتم مراقبة نشاط user\'s): *_هذه الدورة فقط_: فقط في الدورة التي توجد فيها وحدة سجل الحضور. *_سيتم رصد جميع الدورات في نفس الفئة_: النشاط على جميع الدورات في نفس الفئة من الدورة هي الوحدة. *_جميع الدورات المرتبطة من قبل الرابط الوصفي للدورة_: سيتم رصد النشاط في هذه الدورة وجميع الدورات المرتبطة عن طريق الرابط الوصفي للدورة.';
$string['schedule_reclalc_all_session'] = 'جدولة جلسات إعادة حساب';
$string['select_a_course'] = '- اختر دورة دراسية -';
$string['select_a_course_if_any'] = '- اختر دورة ، إن وجدت -';
$string['session_added_by_another_user'] = 'أضيف بواسطة: {$a}';
$string['sessions_grandtotal_duration'] = 'إجمالي الوقت';
$string['sessiontimeout'] = 'مهلة جلسة العمل عبر الإنترنت';
$string['sessiontimeout_help'] = 'يتم استخدام مهلة الجلسة لتقدير مدة جلسة العمل عبر الإنترنت. ستكون جلسات العمل<br /> عبر الإنترنت <b>نصف</b> مدة الجلسة على الأقل. <br /> لاحظ أنه إذا كانت مهلة الجلسة طويلة جدًا ، فإن السجل يميل إلى المبالغة في تقدير مدة جلسات العمل عبر الإنترنت. <br /> إذا كانت قصيرة جدًا ، فستكسر الجلسات الحقيقية في العديد من الجلسات القصيرة. يتم <b>تخمين</b> جلسات العمل عبر الإنترنت<br /> <h3>لفترة طويلة</h3> بالنظر إلى إدخالات سجل المستخدم في الدورات المتعقبة (انظر <i>وضع تتبع الحضور</i>). <br/> إذا انقضت فترة زمنية أقصر من مهلة الجلسة بين إدخالتين متتاليتين للسجل ، فإن السجل يعتبر المستخدم يعمل بشكل مستمر عبر الإنترنت (أي متابعة الجلسة). <br /> إذا انقضت فترة زمنية أطول ثم انتهت مهلة الجلسة ، يخمن السجل أن المستخدم توقف عن العمل عبر الإنترنت <b>نصف</b> مهلة الجلسة بعد إدخال السجل السابق (أي تنتهي الجلسة) وعاد مرة أخرى في إدخال السجل التالي (أي تبدأ جلسة عمل جديدة)';
$string['show_my_sessions'] = 'عرض جلساتي';
$string['show_printable'] = 'إظهار النسخة القابلة للطباعة';
$string['standardlog_disabled'] = 'سجل Moodle القياسي معطل. لا يتم تتبع جلسة عمل المستخدمين الجدد';
$string['standardlog_readonly'] = 'سجل المودل القياسي للقراءة فقط. لا يتم تتبع كافة جلسة عمل المستخدمين الجدد';
$string['start'] = 'بدأ';
$string['total_time_offline'] = 'إجمالي الوقت غير المتصل';
$string['total_time_online'] = 'إجمالي الوقت على الإنترنت';
$string['tracked_courses'] = 'الدورات المتعقبة';
$string['tracked_users'] = 'المستخدمين المتعقّبة';
$string['type_category'] = 'جميع الدورات في نفس الفئة';
$string['type_course'] = 'هذه الدورة فقط';
$string['type_meta'] = 'جميع الدورات المرتبطة عن طريق الرابط الوصفي للدورة';
$string['unknown'] = '(غير معروف)';
$string['unreasoneable_session'] = 'هل أنت متأكد ؟ هذا هو أكثر من {$a} ساعة طويلة!';
$string['updating_online_sessions_of'] = 'تحديث جلسات البريد الإلكتروني {$a}';
$string['user_attendance_addoffline'] = 'إضافة مستخدم إدخال الحضور دون اتصال';
$string['user_attendance_deloffline'] = 'حذف المستخدم إدخال الحضور دون اتصال';
$string['user_attendance_details_viewed'] = 'عرض تفاصيل حضور المستخدم';
$string['user_sessions_summary'] = 'User\'s موجز الدورات';
