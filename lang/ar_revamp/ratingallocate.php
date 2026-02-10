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

$string['algorithm_already_running'] = 'مثيل آخر من خوارزمية التخصيص قيد التشغيل بالفعل. يرجى الانتظار بضع دقائق وتحديث الصفحة.';
$string['algorithm_scheduled_for_cron'] = 'يتم جدولة تشغيل خوارزمية التخصيص للتنفيذ الفوري من قبل مهمة كرون. يرجى الانتظار بضع دقائق وتحديث الصفحة.';
$string['algorithmtimeout'] = 'مهلة الخوارزمية';
$string['allocation_manual_explain_all'] = 'حدد خيارًا ليتم تعيينه لمستخدم.';
$string['allocation_manual_explain_only_raters'] = 'حدد خيارًا ليتم تعيينه لمستخدم. يتم سرد فقط المستخدمين الذين قاموا بتقييم خيار واحد على الأقل والذين لم يتم تخصيصهم بعد.';
$string['allocation_notification_message'] = 'فيما يتعلق بـ "{$a->ratingallocate} “، تم تعيينك لاختيار” {$a->choice} (".';
$string['allocation_notification_message_subject'] = 'توزيع تم نشره من أجل {$a}';
$string['allocations_table'] = 'لمحة عامة عن المخصصات';
$string['allocations_table_choice'] = 'اختيار';
$string['allocations_table_noallocation'] = 'بدون تخصيص';
$string['allocations_table_users'] = 'المستخدمين';
$string['allocation_statistics'] = 'إحصائيات المخصصات';
$string['allocation_statistics_description'] = 'و تعطي هذه الإحصائية انطباعا عن الارتياح العام لل تخصيص. يتم احتساب المخصصات وفقا للتصنيف الذي أعطاه المستخدم للخيار المعني. <ul> <li>{$a->rated} من {$a->usersinchoice} المستخدم (المستخدمين) قد وضعت التصويت. </li> <li>{$a->users} من قبل {$a->total} المستخدم (المستخدمين) حصلت على خيار قاموا بتقييمه مع "" ". </li> <li>تعذر تخصيص مستخدم (مستخدمين) {$a->unassigned} لاختيار حتى الآن. </li> </ul>';
$string['allocation_statistics_description_no_alloc'] = 'و تعطي هذه الإحصائية انطباعا عن الارتياح العام لل تخصيص. يتم احتساب المخصصات وفقا للتصنيف الذي أعطاه المستخدم للخيار المعني. <ul> <li>حاليا {$a->notrated} المستخدم (المستخدمين) لم يعط بعد تصنيف. </li> <li>{$a->rated} المستخدم (المستخدمين) وضع التصويت بالفعل. </li> <li>لا توجد مخصصات حتى الآن. </li> </ul>';
$string['allocation_table_description'] = 'تعطي هذه الإحصائية نظرة عامة على كافة عمليات تخصيص هذا المثيل. جميع المستخدمين ، التي تم تصنيفها ولم يتم تخصيصها ، مدرجة تحت \'No تخصيص \\</br>';
$string['at_least_one_rateable_choices_needed'] = 'تحتاج إلى خيار واحد على الأقل للمعدلات.';
$string['choice_active'] = 'الاختيار نشط';
$string['choice_active_help'] = 'يتم عرض الخيارات النشطة فقط للمستخدم. لا يتم عرض الخيارات غير النشطة.';
$string['choice_added_notification'] = 'تم حفظ الخيار.';
$string['choice_deleted_notification'] = 'تم حذف الاختيار “{$a}”.';
$string['choice_deleted_notification_error'] = 'تعذر العثور على الخيار المطلوب للحذف.';
$string['choice_explanation'] = 'الوصف (اختياري)';
$string['choice_maxsize'] = 'الحد الأقصى لعدد المشاركين';
$string['choice_maxsize_display'] = 'الحد الأقصى لعدد الطلاب';
$string['choicestatusheading'] = 'منزلة';
$string['choice_table_active'] = 'نشيط';
$string['choice_table_explanation'] = 'وصف';
$string['choice_table_maxsize'] = 'الحد الأقصى للمقاس';
$string['choice_table_title'] = 'عنوان';
$string['choice_table_tools'] = 'تعديل';
$string['choice_title'] = 'عنوان';
$string['choice_title_help'] = 'عنوان الاختيار. * تنبيه * سيتم عرض جميع الخيارات النشطة في حين أمر حسب العنوان.';
$string['configalgorithmtimeout'] = 'الوقت بالثواني التي يفترض بعدها أن تكون الخوارزمية عالقة. يتم إنهاء التشغيل الحالي ووضع علامة على أنه فشل.';
$string['confirm_start_distribution'] = 'سيؤدي تشغيل الخوارزمية إلى حذف كافة عمليات التخصيص الموجودة ، إن وجدت. هل أنت متأكد من المتابعة ؟';
$string['create_moodle_groups'] = 'إنشاء مجموعات من تخصيص';
$string['crontask'] = 'التخصيص الآلي للتخصيص العادل';
$string['deletechoice'] = 'حذف الخيار';
$string['delete_choice'] = 'حذف الخيار';
$string['deleteconfirm'] = 'هل تريد حقا حذف الخيار "{$a} “؟';
$string['delete_rating'] = 'حذف التقييم';
$string['distribution_algorithm'] = 'خوارزمية التوزيع';
$string['distribution_published'] = 'وقد تم نشر تخصيص.';
$string['distribution_saved'] = 'تم حفظ التوزيع (في {$a}s).';
$string['distribution_table'] = 'جدول التوزيع';
$string['download_problem_mps_format'] = 'تحميل المعادلات (mps/txt)';
$string['edit_choice'] = 'تحرير الخيار';
$string['edit_rating'] = 'تحرير التقييم';
$string['err_maximum'] = 'الحد الأقصى لقيمة هذا الحقل هو {$a}.';
$string['err_minimum'] = 'الحد الأدنى لقيمة هذا الحقل هو {$a}.';
$string['err_positivnumber'] = 'يجب عليك توفير رقم إيجابي هنا.';
$string['err_required'] = 'تحتاج إلى توفير قيمة لهذا الحقل.';
$string['export_choice_alloc_suffix'] = '- تخصيص';
$string['export_choice_text_suffix'] = '- نص';
$string['export_options'] = 'خيارات التصدير';
$string['filter_hide_users_without_rating'] = 'إخفاء المستخدمين دون تصنيف';
$string['filtermanualtabledesc'] = 'يصف الفلاتر التي يتم تطبيقها على جدول نموذج التخصيص اليدوي.';
$string['filter_show_alloc_necessary'] = 'إخفاء المستخدمين مع التخصيص';
$string['filtertabledesc'] = 'يصف الفلاتر التي يتم تطبيقها على جدول التخصيص.';
$string['groupingname'] = 'تم إنشاؤها من تخصيص المعرض “{$a}”';
$string['invalid_dates'] = 'التواريخ غير صالحة. يجب أن يكون تاريخ البدء قبل تاريخ الانتهاء.';
$string['invalid_publishdate'] = 'تاريخ النشر غير صالح. يجب أن يكون تاريخ النشر بعد نهاية التقييم.';
$string['is_published'] = 'منشورة';
$string['last_algorithm_run_date'] = 'يتم تشغيل الخوارزمية الأخيرة في';
$string['last_algorithm_run_date_none'] = '-';
$string['last_algorithm_run_status'] = 'حالة آخر جولة';
$string['last_algorithm_run_status_0'] = 'لم يبدأ';
$string['last_algorithm_run_status_1'] = 'تشغيل';
$string['last_algorithm_run_status_-1'] = 'فشل';
$string['last_algorithm_run_status_2'] = 'ناجح';
$string['log_allocation_published'] = 'توزيع منشور';
$string['log_allocation_published_description'] = 'المستخدم مع معرف “{$a->userid}” نشر تخصيص تخصيص عادل مع معرف "{$a->ratingallocateid} “.';
$string['log_allocation_statistics_viewed'] = 'إحصاءات المخصصات التي تم عرضها';
$string['log_allocation_statistics_viewed_description'] = 'عرض المستخدم مع معرف “{$a->userid}” إحصائيات التخصيص للتخصيص العادل مع معرف "{$a->ratingallocateid} “.';
$string['log_allocation_table_viewed'] = 'عرض جدول تخصيص';
$string['log_allocation_table_viewed_description'] = 'عرض المستخدم مع معرف “{$a->userid}” جدول التخصيص للتخصيص العادل مع معرف "{$a->ratingallocateid} “.';
$string['log_distribution_triggered'] = 'تم تشغيل التوزيع';
$string['log_distribution_triggered_description'] = 'قام المستخدم مع معرف “{$a->userid}” بتشغيل توزيع التوزيع العادل مع معرف "{$a->ratingallocateid} “. الخوارزمية تحتاج {$a- > time_حاجة} ثانية.';
$string['log_index_viewed'] = 'عرض المستخدم جميع مثيلات تخصيص عادل';
$string['log_index_viewed_description'] = 'المستخدم مع معرف \'{$a->userid}\' عرض جميع حالات تخصيص عادل في هذه الدورة.';
$string['log_manual_allocation_saved'] = 'تم حفظ التخصيص اليدوي';
$string['log_manual_allocation_saved_description'] = 'قام المستخدم مع معرف “{$a->userid}” بحفظ تخصيص يدوي للتخصيص العادل مع معرف "{$a->ratingallocateid} “.';
$string['log_ratingallocate_viewed'] = 'تصنيف المشاهدة';
$string['log_ratingallocate_viewed_description'] = 'المستخدم مع معرف “{$a->userid}” عرض تخصيص المعرض مع معرف "{$a->ratingallocateid} “.';
$string['log_rating_deleted'] = 'تم حذف تقييم المستخدم';
$string['log_rating_deleted_description'] = 'المستخدم مع معرف “{$a->userid}” حذف تصنيفه للتجميع العادل مع معرف "{$a->ratingallocateid} “.';
$string['log_ratings_and_allocation_table_viewed'] = 'عرض التصنيفات وجدول التخصيص';
$string['log_ratings_and_allocation_table_viewed_description'] = 'المستخدم مع معرف “{$a->userid}” عرض التصنيفات وجدول التخصيص للتخصيص العادل مع معرف "{$a->ratingallocateid} “.';
$string['log_rating_saved'] = 'تم حفظ تقييم المستخدم';
$string['log_rating_saved_description'] = 'المستخدم مع معرف “{$a->userid}” حفظ تصنيفه للتجميع العادل مع معرف "{$a->ratingallocateid} “.';
$string['log_rating_viewed'] = 'تقييم المستخدم تم مشاهدته';
$string['log_rating_viewed_description'] = 'المستخدم مع معرف “{$a->userid}” عرض تصنيفه للتجميع العادل مع معرف "{$a->ratingallocateid} “.';
$string['manual_allocation'] = 'تخصيص يدوي';
$string['manual_allocation_form'] = 'نموذج تخصيص يدوي';
$string['manual_allocation_nothing_to_be_saved'] = 'لم يكن هناك شيء يمكن إنقاذه.';
$string['manual_allocation_saved'] = 'تم حفظ التخصيص اليدوي.';
$string['messageprovider:allocation'] = 'إعلام حول التخصيص المنشور';
$string['messageprovider:notifyalloc'] = 'الإخطار بتخصيص الخيارات';
$string['modify_allocation_group'] = 'تعديل تخصيص';
$string['modify_allocation_group_desc_published'] = 'وقد نشرت المخصصات. يجب عليك فقط تغييرها بعناية. إذا قمت بذلك ، يرجى إبلاغ الطلاب عن التغييرات يدويا!';
$string['modify_allocation_group_desc_rating_in_progress'] = 'مرحلة التقييم قيد التشغيل حاليا. يمكنك بدء عملية التخصيص بعد انتهاء مرحلة التقييم.';
$string['modify_allocation_group_desc_ready'] = 'انتهت مرحلة التقييم. يمكنك الآن تشغيل الخوارزمية لتخصيص تلقائي.';
$string['modify_allocation_group_desc_ready_alloc_started'] = 'انتهت مرحلة التقييم. تم بالفعل إنشاء بعض عمليات التخصيص. سيؤدي Rerunning الخوارزمية إلى حذف جميع التخصيصات الحالية. يمكنك الآن تعديل عمليات التخصيص يدويًا أو المتابعة لنشر عمليات التخصيص.';
$string['modify_allocation_group_desc_too_early'] = 'لم تبدأ مرحلة التقييم بعد. يمكنك بدء عملية التخصيص بعد انتهاء مرحلة التقييم.';
$string['modify_choices'] = 'تحرير الخيارات';
$string['modify_choices_explanation'] = 'إظهار قائمة بجميع الاختيارات. هنا ، يمكن إخفاء الخيارات وتعديلها وحذفها.';
$string['modify_choices_group'] = 'خيارات';
$string['modify_choices_group_desc_published'] = 'وقد تم نشر المخصصات ، لم يعد يوصى بتغيير الخيارات.';
$string['modify_choices_group_desc_rating_in_progress'] = 'التقييم قيد التقدم ، يجب عدم تغيير مجموعة الخيارات المتاحة في هذه الخطوة.';
$string['modify_choices_group_desc_ready'] = 'مرحلة التقييم قد انتهت ، يمكنك الآن تعديل كمية الطلاب من كل خيار أو إلغاء تنشيط بعض الخيارات لتغيير نتائج التوزيع.';
$string['modify_choices_group_desc_ready_alloc_started'] = 'مرحلة التقييم قد انتهت ، يمكنك الآن تعديل كمية الطلاب من كل خيار أو إلغاء تنشيط بعض الخيارات لتغيير نتائج التوزيع.';
$string['modify_choices_group_desc_too_early'] = 'هنا ، يمكن تحديد الخيارات ، والتي ينبغي أن تكون متاحة للطلاب.';
$string['modulename'] = 'تخصيص عادل';
$string['modulename_help'] = 'وحدة تخصيص عادلة يتيح لك تحديد الخيارات يمكن للمشاركين ثم معدل. ويمكن بعد ذلك توزيع المشاركين تلقائيا على الخيارات المتاحة وفقا لتقييماتهم.';
$string['modulenameplural'] = 'المخصصات العادلة';
$string['moodlegroups_created'] = 'وقد أنشئت مجموعات ومجموعات موودل المقابلة.';
$string['newchoice'] = 'إضافة خيار جديد';
$string['newchoicetitle'] = 'خيار جديد {$a}';
$string['no_allocation_notification_message'] = 'فيما يتعلق بـ "{$a->ratingallocate} “، لا يمكن تعيين أي خيار.';
$string['no_choice_to_rate'] = 'لا توجد خيارات لتقييم!';
$string['no_id_or_m_error'] = 'يجب تحديد معرف course_module أو معرف مثيل';
$string['no_rating_given'] = 'غير مصنفة';
$string['no_rating_possible'] = 'حاليا ، لا يوجد تصنيف ممكن!';
$string['no_user_to_allocate'] = 'لا يوجد مستخدم يمكنك تخصيصه';
$string['pluginadministration'] = 'إدارة المخصصات العادلة';
$string['pluginname'] = 'تخصيص عادل';
$string['privacy:metadata:preference:flextable_filter'] = 'يخزن عوامل التصفية التي يتم تطبيقها على جدول المخصصات.';
$string['privacy:metadata:preference:flextable_manual_filter'] = 'يخزن الفلاتر التي يتم تطبيقها على جدول التخصيص اليدوي.';
$string['privacy:metadata:ratingallocate_allocations'] = 'معلومات حول الخيارات المخصصة user\'s لمثيل النشاط.';
$string['privacy:metadata:ratingallocate_allocations:choiceid'] = 'معرف الاختيار الذي تم تخصيصه للمستخدم';
$string['privacy:metadata:ratingallocate_allocations:ratingallocateid'] = 'ينتمي معرف مثيل النشاط هذا التخصيص إلى';
$string['privacy:metadata:ratingallocate_allocations:userid'] = 'معرف المستخدم الذي تم تخصيصه لاختيار';
$string['privacy:metadata:ratingallocate_ratings'] = 'معلومات حول تقييمات user\'s لخيارات معينة.';
$string['privacy:metadata:ratingallocate_ratings:choiceid'] = 'معرف الاختيار الذي قام المستخدم بتقييمه';
$string['privacy:metadata:ratingallocate_ratings:rating'] = 'التقييم الذي أعطاه المستخدم لاختيار.';
$string['privacy:metadata:ratingallocate_ratings:userid'] = 'معرف المستخدم تقييم هذا الاختيار';
$string['publish_allocation'] = 'توزيع النشر';
$string['publish_allocation_group'] = 'توزيع النشر';
$string['publish_allocation_group_desc_published'] = 'وقد تم نشر عمليات التخصيص بالفعل. يمكنك اختيار إنشاء مجموعات ضمن الدورة التدريبية لكل عمليات التخصيص. إذا تم بالفعل إنشاء نفس المجموعات من قبل هذا البرنامج المساعد ، سيتم تطهيرها قبل إعادة تعبئتها.';
$string['publish_allocation_group_desc_rating_in_progress'] = 'مرحلة التقييم قيد التنفيذ. الرجاء الانتظار حتى تنتهي مرحلة التقييم ثم البدء في إنشاء عمليات التخصيص ، أولاً.';
$string['publish_allocation_group_desc_ready'] = 'لا توجد عمليات تخصيص حتى الآن. الرجاء مراجعة قسم التخصيص المعدّل.';
$string['publish_allocation_group_desc_ready_alloc_started'] = 'ويمكن الآن نشر المخصصات. بعد نشر التخصيصات لم يعد من الممكن تغييرها. يرجى إلقاء نظرة على عمليات التخصيص الحالية باتباع الرابط الموجود في قسم التقارير. يمكنك اختيار إنشاء مجموعات ضمن الدورة التدريبية لكل عمليات التخصيص. إذا تم بالفعل إنشاء نفس المجموعات من قبل هذا البرنامج المساعد ، سيتم تطهيرها قبل إعادة تعبئتها. ويمكن القيام بذلك قبل وبعد نشر المخصصات.';
$string['publish_allocation_group_desc_too_early'] = 'لم تبدأ مرحلة التقييم بعد. الرجاء الانتظار حتى تنتهي مرحلة التقييم ثم البدء في إنشاء عمليات التخصيص ، أولاً.';
$string['publishdate'] = 'التاريخ التقديري للنشر';
$string['publishdate_estimated'] = 'التاريخ التقديري للنشر';
$string['rateable_choices'] = 'خيارات قابلة للتصنيف';
$string['rated'] = 'تصنيف {$a}';
$string['ratingallocate'] = 'تخصيص عادل';
$string['ratingallocate:addinstance'] = 'إضافة مثيل جديد من تخصيص عادل';
$string['ratingallocate:export_ratings'] = 'القدرة على تصدير تصنيفات المستخدم';
$string['ratingallocate:give_rating'] = 'إنشاء خيار أو تحريره';
$string['ratingallocate:modify_choices'] = 'القدرة على تعديل أو تعديل أو حذف مجموعة من الخيارات من تخصيص عادل';
$string['ratingallocatename'] = 'اسم هذا تخصيص المعرض';
$string['ratingallocatename_help'] = 'يرجى اختيار اسم لنشاط تخصيص المعرض هذا.';
$string['ratingallocate:start_distribution'] = 'بدء تخصيص المستخدمين للخيارات';
$string['ratingallocate:view'] = 'عرض مثيلات تخصيص عادل';
$string['rating_begintime'] = 'يبدأ التقييم في';
$string['rating_endtime'] = 'ينتهي التقييم عند';
$string['rating_is_over'] = 'التقييم إنتهى.';
$string['rating_is_over_no_allocation'] = 'لقد انتهى التقييم ، لا يمكن أن يتم تخصيصك لأي خيار.';
$string['rating_is_over_with_allocation'] = 'التقييم إنتهى. تم تخصيصك إلى \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com.';
$string['rating_raw'] = '{$a}';
$string['ratings_deleted'] = 'تم حذف تقييماتك.';
$string['ratings_saved'] = 'تم حفظ تقييماتك.';
$string['ratings_table'] = 'التصنيفات والتخصيصات';
$string['ratings_table_sum_allocations'] = 'عدد المخصصات / الحد الأقصى';
$string['ratings_table_sum_allocations_value'] = '{$a->sum} / {$a->max}';
$string['ratings_table_user'] = 'مستخدم';
$string['reports_group'] = 'تقارير';
$string['results_not_yet_published'] = 'ولم تنشر النتائج بعد.';
$string['runalgorithmbycron'] = 'التخصيص التلقائي بعد فترة التقييم';
$string['runalgorithmbycron_help'] = 'يقوم تلقائيًا بتشغيل خوارزمية التخصيص بعد انتهاء فترة التقييم. ومع ذلك ، يجب نشر النتائج يدويا.';
$string['saveandcontinue'] = 'حفظ ومتابعة';
$string['saveandnext'] = 'حفظ وإضافة التالي';
$string['select_strategy'] = 'استراتيجية التقييم';
$string['select_strategy_help'] = 'اختيار استراتيجية تصنيف: * * * قبول رفض * * يمكن للمستخدم أن يقرر لكل خيار لقبول أو رفض ذلك. * * * قبول حيادية-رفض * * يمكن للمستخدم أن يقرر لكل خيار لقبول أو رفض أو أن تكون محايدة حول هذا الموضوع. * * * Likert مقياس * * يمكن للمستخدم تقييم كل خيار مع عدد من نطاق محدد. يمكن تعريف نطاق الأرقام بشكل فردي (بدءًا من 0). عدد كبير يتوافق مع تفضيل عالية. * * * إعطاء نقاط * * يمكن للمستخدم تقييم الخيارات عن طريق تعيين عدد من النقاط. يمكن تعريف الحد الأقصى لعدد النقاط بشكل فردي. عدد كبير من النقاط يتوافق مع تفضيل عالية. * * * خيارات الترتيب * * يجب على المستخدم ترتيب الخيارات المتاحة. كم عدد الخيارات التي تحتاج إلى تقييم يمكن تعريفها بشكل فردي. * * * علامة قبول * * يمكن للمستخدم أن يذكر لكل خيار ما إذا كان مقبولا له/لها.';
$string['show_allocation_statistics'] = 'إظهار إحصائيات تخصيص';
$string['show_allocation_table'] = 'إظهار نظرة عامة على المخصصات';
$string['show_choices_header'] = 'قائمة بجميع الخيارات';
$string['show_table'] = 'إظهار التصنيفات والتخصيصات';
$string['start_distribution'] = 'تشغيل خوارزمية تخصيص';
$string['start_distribution_explanation'] = 'ستحاول الخوارزمية تلقائيًا تخصيص المستخدمين وفقًا لتقييماتهم المعطاة.';
$string['strategy_lickert_max_no'] = 'يمكنك فقط تعيين 0 نقطة إلى {$a} اختيار (خيارات) على الأكثر.';
$string['strategy_lickert_name'] = 'مقياس ليكيرت';
$string['strategy_lickert_rating_biggestwish'] = '{$a} - محل تقدير كبير';
$string['strategy_lickert_rating_exclude'] = '{$a} - استبعاد';
$string['strategy_lickert_setting_maxlickert'] = 'أعلى عدد على مقياس likert (3, 5 أو 7 هي القيم المشتركة)';
$string['strategy_lickert_setting_maxno'] = 'الحد الأقصى لعدد الخيارات التي يمكن للمستخدم أن معدل مع 0';
$string['strategyname'] = 'الاستراتيجية هي “{$a}”';
$string['strategy_not_specified'] = 'لديك لتحديد استراتيجية.';
$string['strategy_order_choice_none'] = 'الرجاء تحديد خيار';
$string['strategy_order_explain_choices'] = 'حدد خيارًا واحدًا في كل مربع تحديد. يحصل الخيار الأول على الأولوية العليا ، وهكذا.';
$string['strategy_order_header_description'] = 'الخيارات المتاحة';
$string['strategy_order_name'] = 'خيارات الترتيب';
$string['strategy_order_no_choice'] = '{$a} - الاختيار';
$string['strategy_order_setting_countoptions'] = 'الحد الأدنى لعدد الحقول التي يجب على المستخدم التصويت عليها (أصغر من أو يساوي عدد الخيارات!)';
$string['strategy_order_use_only_once'] = 'لا يمكن تحديد الخيارات مرتين ويجب أن تكون فريدة من نوعها.';
$string['strategy_points_explain_distribute_points'] = 'إعطاء نقاط لكل خيار ، لديك ما مجموعه {$a} نقاط لتوزيعها. إعطاء الأولوية لأفضل خيار من خلال إعطاء أكبر عدد من النقاط.';
$string['strategy_points_explain_max_zero'] = 'يمكنك فقط تعيين 0 نقطة إلى {$a} اختيار (خيارات) على الأكثر.';
$string['strategy_points_incorrect_totalpoints'] = 'العدد الإجمالي غير الصحيح للنقاط ، يجب أن يكون مجموع جميع النقاط {$a}.';
$string['strategy_points_max_count_zero'] = 'يجب عليك تعيين أكثر من 0 نقطة على الأقل {$a} اختيار (خيارات).';
$string['strategy_points_name'] = 'إعطاء النقاط';
$string['strategy_points_setting_maxzero'] = 'الحد الأقصى لعدد الخيارات التي يمكن للمستخدم إعطاء 0 نقطة';
$string['strategy_points_setting_totalpoints'] = 'العدد الإجمالي للنقاط التي يمكن للمستخدم تعيينها';
$string['strategy_settings_default'] = 'القيمة الافتراضية لنموذج التقييم';
$string['strategy_settings_default_help'] = 'نموذج التقييم ، يتم تزويد المستخدمين مع ، سوف تحتوي على مجموعة من أزرار الاختيار لكل خيار متاح. تحدد هذه القيمة القيمة الافتراضية التي تتم تهيئة أزرار الاختيار بها.';
$string['strategy_settings_label'] = 'تسمية “{$a}”';
$string['strategyspecificoptions'] = 'الخيارات المحددة للاستراتيجية';
$string['strategy_tickyes_accept'] = 'يقبل';
$string['strategy_tickyes_error_mintickyes'] = 'لديك لوضع علامة على الأقل {$a} مربعات.';
$string['strategy_tickyes_explain_mintickyes'] = 'لديك لوضع علامة على الحد الأدنى من صناديق {$a}.';
$string['strategy_tickyes_name'] = 'ضع علامة على قبول';
$string['strategy_tickyes_not_accept'] = '-';
$string['strategy_tickyes_setting_mintickyes'] = 'الحد الأدنى لعدد الخيارات التي يجب قبولها';
$string['strategy_yesmaybeno_max_count_no'] = 'يمكنك فقط تعيين “رفض” على الأكثر {$a} اختيار (خيارات).';
$string['strategy_yesmaybeno_max_no'] = 'يمكنك فقط تعيين “رفض” إلى {$a} اختيار (خيارات).';
$string['strategy_yesmaybeno_name'] = 'قبول الحياد - الرفض';
$string['strategy_yesmaybeno_rating_maybe'] = 'محايد';
$string['strategy_yesmaybeno_rating_no'] = 'نفى';
$string['strategy_yesmaybeno_rating_yes'] = 'يقبل';
$string['strategy_yesmaybeno_setting_maxno'] = 'الحد الأقصى لعدد الخيارات التي يمكن للمستخدم تقييم مع “رفض”';
$string['strategy_yesno_maximum_crossout'] = 'يمكنك فقط تعيين “رفض” على الأكثر {$a} اختيار (خيارات).';
$string['strategy_yesno_max_no'] = 'يمكنك فقط تعيين “رفض” إلى {$a} اختيار (خيارات).';
$string['strategy_yesno_name'] = 'قبول - رفض';
$string['strategy_yesno_rating_choose'] = 'يقبل';
$string['strategy_yesno_rating_crossout'] = 'نفى';
$string['strategy_yesno_setting_crossout'] = 'الحد الأقصى لعدد الخيارات التي يمكن للمستخدم تقييم مع “رفض”';
$string['timeremaining'] = 'الوقت المتبقي';
$string['too_early_to_distribute'] = 'من السابق لأوانه التوزيع التقييم لم ينته بعد';
$string['too_early_to_rate'] = 'ومن السابق لأوانه تقييم ذلك.';
$string['too_few_choices_to_rate'] = 'هناك عدد قليل جدا من الخيارات لتقييم! يجب على الطلاب ترتيب ما لا يقل عن {$a} الخيارات!';
$string['unassigned_users'] = 'المستخدمين غير المعينين';
$string['update_filter'] = 'تحديث عامل التصفية';
$string['you_are_not_allocated'] = 'لم يتم تخصيصك لأي خيار!';
$string['your_allocated_choice'] = 'تخصيص الخاص بك';
$string['your_rating'] = 'تقييمك';

// Text not changed
