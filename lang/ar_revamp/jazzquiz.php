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

$string['add'] = 'اضاف';
$string['add_question'] = 'إضافة سؤال';
$string['add_to_quiz'] = 'أضف إلى المسابقة';
$string['answer'] = 'إجابة';
$string['a_out_of_b_responded'] = 'الرد {$a->a} / {$a->b}';
$string['a_out_of_b_voted'] = '{$a->a} / {$a->b} صوت';
$string['a_responses'] = 'ردود {$a}';
$string['a_students_answered'] = 'أجاب الطلاب<b>{$a}</b> على سؤال واحد على الأقل.';
$string['a_students_joined_quiz'] = 'انضم الطلاب<b>{$a}</b> إلى المسابقة.';
$string['attempts'] = 'محاولات';
$string['attempt_started'] = 'لقد بدأت محاولة بالفعل من قبلك ، الرجاء النقر أدناه لمتابعة المحاولة المفتوحة';
$string['attendance'] = 'الحضور';
$string['attendance_list'] = 'قائمة الحضور';
$string['click_to_show_original_results'] = 'انقر لإظهار النتائج الأصلية';
$string['click_to_show_vote_results'] = 'انقر لعرض نتائج التصويت';
$string['closing_session'] = 'جلسة إغلاق...';
$string['create_new_question'] = 'إنشاء سؤال جديد';
$string['default_question_time'] = 'وقت السؤال الافتراضي';
$string['default_question_time_help'] = 'الوقت الافتراضي لعرض كل سؤال.<br>يمكن تجاوز هذا بواسطة أسئلة فردية.';
$string['delete_question'] = 'حذف السؤال {$a}';
$string['download_attendance_list'] = 'تحميل قائمة الحضور';
$string['download_report'] = 'تحميل التقرير';
$string['download_responses'] = 'تنزيل الردود';
$string['edit'] = 'تعديل';
$string['edit_page_open_session_error'] = 'لا يمكنك تحرير الاختبار أثناء فتح الجلسة.';
$string['edit_question'] = 'تحرير السؤال';
$string['end'] = 'نهاية';
$string['error_getting_current_results'] = 'حدث خطأ في الحصول على النتائج الحالية.';
$string['error_getting_vote_results'] = 'حدث خطأ في الحصول على نتائج التصويت.';
$string['error_saving_vote'] = 'حدث خطأ في حفظ صوتك.';
$string['error_starting_vote'] = 'حدث خطأ في بدء التصويت.';
$string['error_with_request'] = 'حدث خطأ في الطلب.';
$string['event_attempt_started'] = 'الشروع في المحاولة';
$string['event_question_answered'] = 'الإجابة على سؤال لمحاولة';
$string['exit'] = 'مخرج';
$string['failed_to_end_question'] = 'فشل في إنهاء السؤال.';
$string['fullscreen'] = 'ملء الشاشة';
$string['goto_session'] = 'الانتقال إلى الجلسة قيد التنفيذ';
$string['improvise'] = 'إرتجل';
$string['instructions_for_instructor'] = '<h3>يرجى التأكد من قراءة التعليمات:</h3> <p>هناك مفاتيح الاختصار المتاحة ، والتي يمكن استخدامها عند عدم تركيز حقل الإدخال. </p> <table> <tr> <th>التحكم</th> <th>هوتكي</th> <th>الوصف <i class="fa fa-repeat"></i> </th> </tr> <tr> <td> إعادة استطلاع </td> <td> ص </td> <td> يسمح للمدرب لإعادة استطلاع السؤال الذي طرح للتو. هذا هو نفس بدء سؤال من القائمة المنسدلة <i class="fa fa-bars"></i> الانتقال السريع. </td> </tr> <tr> <td> <i class="fa fa-bar-chart"></i> التصويت</td> <td> ضد</td> <td> السماح للطلاب التصويت على إجاباتهم. يمكن للمدرب النقر على إجابة لتبديل ما إذا كان ينبغي إدراجها في التصويت أم لا. سيؤدي النقر على شريط الإجابة إلى بدء دمج من تلك الإجابة. لاحظ أن هذا الشريط سيستهلك الشريط الذي تنقر عليه بعد ذلك. </td> </tr> <tr> <td> <i class="fa fa-edit"></i> الارتجال</td> <td> ط</td> <td> يظهر قائمة من الأسئلة التي تم إجراؤها للارتجال. اكتب السؤال على السبورة واطلب إدخال مع هذه الأسئلة. </td> </tr> <tr> <td> <i class="fa fa-bars"></i> Jump</td> <td> j</td> <td> يعرض قائمة بجميع الأسئلة المخطط لها للاختبار. </td> </tr> <tr> <td> <i class="fa fa-forward"></i> التالي</td> <td> ن</td> <td> متابعة إلى السؤال التالي في قائمة الأسئلة المخطط لها. </td> </tr> <tr> <td> <i class="fa fa-close"></i> إنهاء</td> <td> ه</td> <td> إنهاء السؤال الحالي. </td> </tr> <tr> <td> <i class="fa fa-expand"></i> ملء الشاشة</td> <td> و</td> <td> عرض النتائج في ملء الشاشة. لن تظهر الإجابات أثناء السؤال ، حتى تتمكن من الحفاظ على ذلك طوال الجلسة. </td> </tr> <tr> <td> <i class="fa fa-square-o"></i> / <i class="fa fa-check-square-o"></i> الإجابة</td> <td> على</td> <td> إعطاء المدرب وجهة نظر للسؤال مع تحديد الإجابة الصحيحة. </td> </tr> <tr> <td> <i class="fa fa-square-o"></i> / <i class="fa fa-check-square-o"></i> الردود</td> <td> t (تبديل)</td> <td> إخفاء أو إظهار إجابات students\'. </td> </tr> <tr> <td> <i class="fa fa-window-close"></i> قم <td> </td> بإنهاء</td> <td> جلسة الاختبار الحالية. </td> </tr> </table>';
$string['instructions_for_student'] = '<p>الرجاء الانتظار حتى يبدأ المدرب الاختبار.</p>';
$string['instructor_sessions_going'] = 'هناك جلسة قيد التنفيذ بالفعل. الرجاء النقر فوق الزر أدناه للانتقال إلى الجلسة';
$string['invalid_question_time'] = 'يجب أن يكون وقت السؤال عددًا صحيحًا من 0 أو أعلى';
$string['jazzquiz:addinstance'] = 'إضافة مثيل من jazzquiz';
$string['jazzquiz:attempt'] = 'محاولة مسابقة الجاز';
$string['jazzquiz:control'] = 'التحكم في مسابقة الجاز (عادة للمدربين فقط)';
$string['jazzquiz:editquestions'] = 'تحرير الأسئلة لJazzQuiz.';
$string['jazzquiz:seeresponses'] = 'عرض ردود الطلاب الأخرى لدرجاتهم';
$string['jazzquizsettings'] = 'إعدادات جازكويز العامة';
$string['join_quiz'] = 'إنضم إلى مسابقة';
$string['join_quiz_instructions'] = 'انقر أدناه للانضمام إلى المسابقة';
$string['jump'] = 'قفزة';
$string['loading'] = 'جاري التحميل...';
$string['modulename'] = 'جازكويز';
$string['modulename_help'] = '<p> يتيح نشاط JazzQuiz للمدرب إنشاء وإدارة الاختبارات في الوقت الحقيقي. جميع أنواع الأسئلة مسابقة العادية يمكن استخدامها في JazzQuiz. </p> <p> المدرب لديه القدرة على القفز إلى أسئلة مختلفة أثناء تشغيل جلسة. يتم عرض الردود مباشرة في الرسم البياني شريط ، الأمثل لأجهزة العرض. وضع ملء الشاشة هو متاح أيضا. قد يتم تعيين حد زمني لإنهاء السؤال تلقائيًا ، أو يمكن للمدرب إنهاء السؤال يدويًا والانتقال إلى السؤال التالي. </p>';
$string['modulenameplural'] = 'جازكويز';
$string['next'] = 'التالي';
$string['no_attempts_found'] = 'لم يتم العثور على أية محاولات.';
$string['no_session'] = 'لا توجد جلسة مفتوحة';
$string['no_sessions_exist'] = 'لا توجد جلسات حتى الآن.';
$string['no_students_have_joined'] = 'لم ينضم أي طلاب.';
$string['no_time_limit'] = 'لا يوجد حد زمني';
$string['no_time_limit_help'] = 'تحقق من هذا الحقل لعدم وجود مؤقت على هذا السؤال. <p>سيطلب من المدرب بعد ذلك النقر على زر نهاية السؤال حتى ينتهي السؤال</p>';
$string['one_student_has_joined'] = 'انضم طالب واحد.';
$string['pluginadministration'] = 'إدارة جاز كويز';
$string['pluginname'] = 'جازكويز';
$string['question'] = 'مسألة';
$string['question_move_down'] = 'نقل السؤال {$a} إلى أسفل';
$string['question_move_up'] = 'نقل سؤال {$a} لأعلى';
$string['questions'] = 'أسئلة';
$string['question_time'] = 'وقت السؤال';
$string['question_time_help'] = 'وقت الأسئلة بالثواني.';
$string['question_will_end_in_x_seconds'] = 'سينتهي السؤال في {$a} ثانية';
$string['question_will_start_in_x_seconds'] = 'سيبدأ السؤال في {$a} ثانية';
$string['question_will_start_now'] = 'السؤال سيبدأ الآن';
$string['quit'] = 'توقف';
$string['quiz_not_running'] = '<p>انتظر معلمك لبدء الاختبار. </p><p>استخدم زر إعادة التحميل للتحقق مما إذا كان قد بدأ. </p>';
$string['repoll'] = 'إعادة استطلاع الرأي';
$string['reports'] = 'تقارير';
$string['responses'] = 'الردود';
$string['review'] = 'مراجعة';
$string['save_question'] = 'حفظ السؤال';
$string['select_session'] = 'حدد جلسة لمراجعتها:';
$string['session'] = 'جلسة';
$string['session_closed'] = 'الجلسة مغلقة الآن';
$string['session_name'] = 'اسم الجلسة';
$string['session_name_required'] = 'اسم الجلسة مطلوب';
$string['showing_original_results'] = 'عرض النتائج الأصلية';
$string['showing_vote_results'] = 'عرض نتائج التصويت';
$string['startquiz'] = 'بدء الاختبار';
$string['start_session'] = 'بدء الجلسة';
$string['student'] = 'طالب';
$string['teacher_start_instructions'] = '<p>بدء اختبار للطلاب لاتخاذ. </p><p>حدد اسم جلسة العمل أدناه للمساعدة عند النظر في النتائج في وقت لاحق. </p>';
$string['unable_to_create_session'] = 'غير قادر على إنشاء جلسة عمل';
$string['view'] = 'منظر';
$string['vote'] = 'تصويت';
$string['wait_for_instructor'] = 'الرجاء الانتظار حتى يبدأ المدرب السؤال التالي.';
$string['wait_for_question_time'] = 'انتظر وقت السؤال';
$string['wait_for_question_time_help'] = 'حان الوقت لانتظار السؤال ليبدأ.';
$string['wait_for_students'] = 'انتظار الاتصال بالطلاب';
$string['x_seconds_left'] = 'اليسار {$a}s';
$string['x_students_have_joined'] = 'وقد انضم الطلاب {$a}.';
$string['you_already_voted'] = 'آسف ، لكنك قد صوتت بالفعل.';
