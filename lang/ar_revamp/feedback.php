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

$string['add_item'] = 'أضف سؤال للنشاط';
$string['add_pagebreak'] = 'اضف فاصل صفحة';
$string['adjustment'] = 'تعديلات';
$string['after_submit'] = 'بعد التسليم';
$string['allowfullanonymous'] = 'اسمح بغير مشخصن كامل';
$string['analysis'] = 'تحليل';
$string['anonymous'] = 'غير مشخصن';
$string['anonymous_edit'] = 'سجل اسم المستخدم';
$string['anonymous_entries'] = 'مدخلات غير مشخصنة';
$string['anonymous_user'] = 'مستخدم غير مشخصن';
$string['answerquestions'] = 'أجب على الأسئلة';
$string['append_new_items'] = 'إلحاق عناصر جديدة';
$string['autonumbering'] = 'أرقام لآلية';
$string['autonumbering_help'] = 'تمكين أو تعطيل الأرقام الآلية لكل سؤال';
$string['average'] = 'متوسط';
$string['bold'] = 'داكن';
$string['calendarend'] = '{$a} يغلق';
$string['calendarstart'] = '{$a} يفتح';
$string['cannotaccess'] = 'يمكنك فقط الوصول إلى هذه التعليقات من دورة';
$string['cannotsavetempl'] = 'حفظ القوالب غير مسموح به';
$string['captcha'] = 'كابتشا';
$string['captchanotset'] = 'تم تعيين كلمة التحقق hasn\'t.';
$string['check'] = 'متعدد الخيارات - متعدد الاجابات';
$string['checkbox'] = 'اختيار متعدد - إجابات متعددة مسموح بها (خانات الاختيار)';
$string['check_values'] = 'الاجابات المحتمله';
$string['choosefile'] = 'اختر ملف';
$string['chosen_feedback_response'] = 'استجابة مرتدة مختارة';
$string['closebeforeopen'] = 'لقد حددت تاريخ انتهاء قبل تاريخ البدء.';
$string['completed'] = 'تم';
$string['completed_feedbacks'] = 'الاجابات المسلمة';
$string['completedon'] = 'أُنجز على العنوان {$a}';
$string['complete_the_form'] = 'اجب على الأسئلة.....';
$string['completionsubmit'] = 'عرض كما تم الانتهاء إذا تم تقديم ردود الفعل';
$string['configallowfullanonymous'] = 'إذا تم تعيين \'yesRPHTQ @testthistranslatequote .com ، يمكن للمستخدمين إكمال نشاط التغذية المرتدة على الصفحة الأولى دون الحاجة إلى تسجيل الدخول.';
$string['confirmdeleteentry'] = 'هل تريد بالتأكيد حذف هذا الإدخال ؟';
$string['confirmdeleteitem'] = 'هل تريد بالتأكيد حذف هذا العنصر ؟';
$string['confirmdeletetemplate'] = 'هل تريد بالتأكيد حذف هذا القالب ؟';
$string['confirmusetemplate'] = 'هل تريد بالتأكيد استخدام هذا القالب ؟';
$string['continue_the_form'] = 'استمر من';
$string['count_of_nums'] = 'عدد الأرقام';
$string['courseid'] = 'معرف المقرر الدراسي';
$string['creating_templates'] = 'أحفظ هذه الأسئلة كقالب جديد';
$string['delete_entry'] = 'احذف المدخل';
$string['delete_item'] = 'احذف سؤال';
$string['delete_old_items'] = 'احذف العناصر القديمة';
$string['delete_pagebreak'] = 'حذف فاصل الصفحات';
$string['delete_template'] = 'احذف قالب';
$string['delete_templates'] = 'احذف قالب';
$string['depending'] = 'تبعيات';
$string['depending_help'] = 'من الممكن إظهار عنصر اعتمادًا على قيمة عنصر آخر. <br /> <strong>هنا مثال على ذلك. </strong><br /> <ul> <li>أولاً ، قم بإنشاء عنصر يعتمد عليه عنصر آخر. </li> <li>بعد ذلك ، أضف فاصل صفحات. </li> <li>ثم أضف العناصر التي تعتمد على قيمة العنصر الذي تم إنشاؤه من قبل. اختر العنصر من القائمة المسماة “عنصر التبعية” واكتب القيمة المطلوبة في مربع النص المسمى “قيمة التبعية”. </li> </ul> <strong>يجب أن تبدو بنية العنصر هكذا. </strong> <ol> <li>البند س: هل لديك سيارة ؟ ج: نعم</li> <li>/لا الصفحة</li> <li>البند س: ما لون سيارتك ؟ <br /> ( هذا البند يعتمد على البند 1 مع القيمة = نعم)</li> <li>البند س: لماذا don\'t لديك سيارة ؟ <br /> ( يعتمد هذا العنصر على البند 1 مع القيمة = لا)</li> <li> ... عناصر أخرى</li> </ol>';
$string['dependitem'] = 'عنصر التبعية';
$string['dependvalue'] = 'قيمة التبعية';
$string['description'] = 'وصف';
$string['do_not_analyse_empty_submits'] = 'عدم تحليل الإرسال الفارغ';
$string['downloadresponseas'] = 'تحميل جميع الردود على النحو التالي:';
$string['dropdown'] = 'خيارات متعددة - إجابة واحدة المستدلة المسموح بها';
$string['dropdownlist'] = 'خيارات متعددة - إجابة واحدة المستدلة';
$string['dropdownrated'] = 'المستدلة';
$string['dropdown_values'] = 'إجابات';
$string['drop_feedback'] = 'أحذف من المقرر الدراسي هذا';
$string['edit_item'] = 'حرر السؤال';
$string['edit_items'] = 'حرر الأسئلة';
$string['email_notification'] = 'ارسال إشعارات بريد الإلكتروني';
$string['email_notification_help'] = '';
$string['emailteachermail'] = 'أتم {$a->username} الإفادة: \'{$a->feedback}\' يمكنك مشاهدتها هنا: {$a->url}';
$string['emailteachermailhtml'] = 'أتم {$a->username} الإفادة: <i>\'{$a->feedback}\'</i> يمكنك مشاهدتها <a href="{$a->url}">هنا</a>.';
$string['entries_saved'] = 'شكراً، لقد تم حفظ إجاباتك';
$string['eventresponsedeleted'] = 'حذف الرد';
$string['eventresponsesubmitted'] = 'الرد المقدم';
$string['export_questions'] = 'تصدير الأسئلة';
$string['export_to_excel'] = 'تصدير إلى إكسل';
$string['feedback:addinstance'] = 'إضافة ملاحظات جديدة';
$string['feedbackclose'] = 'إغلاق الأفادة';
$string['feedback:complete'] = 'إكمال إفادة';
$string['feedbackcompleted'] = 'أنجز {$a->username} {$a->feedbackname}';
$string['feedback:createprivatetemplate'] = 'أنشئ قالب خاص';
$string['feedback:createpublictemplate'] = 'أنشئ قالب عام';
$string['feedback:deletesubmissions'] = 'أحذف التسليمات بالكامل';
$string['feedback:deletetemplate'] = 'أحذف القالب';
$string['feedback:edititems'] = 'حرر العنصر';
$string['feedback_is_not_for_anonymous'] = 'ردود الفعل ليست لمجهول';
$string['feedback_is_not_open'] = 'التعليقات غير مفتوحة';
$string['feedback:mapcourse'] = 'خريطة الدورات للتغذية المرتدة العالمية';
$string['feedbackopen'] = 'فتح الإفادة';
$string['feedback:receivemail'] = 'تلقي إشعار بالبريد الإلكتروني';
$string['feedback:view'] = 'عرض ملاحظات';
$string['feedback:viewanalysepage'] = 'شاهد صفحة التحليل بعد الإرسال';
$string['feedback:viewreports'] = 'عايين التقرير';
$string['file'] = 'ملف';
$string['filter_by_course'] = 'تصفية حسب الدورة';
$string['handling_error'] = 'حدث خطأ في معالجة إجراء وحدة التغذية المرتدة';
$string['hide_no_select_option'] = 'إخفاء الخيار “غير محدد”';
$string['horizontal'] = 'أفقي';
$string['importfromthisfile'] = 'استورد من هذا الملف';
$string['import_questions'] = 'اسنورد الأسئلة';
$string['import_successfully'] = 'تم الإستيراد بنجاح';
$string['indicator:cognitivedepth'] = 'ردود الفعل المعرفية';
$string['indicator:cognitivedepth_help'] = 'يعتمد هذا المؤشر على العمق المعرفي الذي توصل إليه الطالب في نشاط التغذية المرتدة.';
$string['indicator:socialbreadth'] = 'ردود الفعل الاجتماعية';
$string['indicator:socialbreadth_help'] = 'ويستند هذا المؤشر إلى الاتساع الاجتماعي الذي توصل إليه الطالب في نشاط التغذية المرتدة.';
$string['info'] = 'معلومات';
$string['infotype'] = 'نوع المعلومات';
$string['insufficient_responses'] = 'إجابات غير كافية';
$string['insufficient_responses_for_this_group'] = 'لا توجد ردود كافية لهذه المجموعة';
$string['insufficient_responses_help'] = 'لكي تكون التعليقات مجهولة الهوية ، يجب أن يكون هناك على الأقل 2 ردود.';
$string['item_label'] = 'ملصق';
$string['item_name'] = 'سؤال';
$string['label'] = 'ملصق';
$string['labelcontents'] = 'محتوى';
$string['mapcourse'] = 'خريطة ردود الفعل إلى الدورات';
$string['mapcourse_help'] = 'بشكل افتراضي ، تتوفر نماذج التعليقات التي تم إنشاؤها على صفحتك الرئيسية على نطاق الموقع وستظهر في جميع الدورات باستخدام كتلة التعليقات. يمكنك فرض نموذج ردود الفعل على الظهور من خلال جعله كتلة لزجة أو الحد من الدورات التي سيظهر فيها نموذج ردود الفعل عن طريق تعيين لدورات محددة.';
$string['mapcourseinfo'] = 'هذه هي ردود الفعل على نطاق الموقع والتي تتوفر لجميع الدورات باستخدام كتلة ردود الفعل. ومع ذلك ، يمكنك تحديد الدورات التي ستظهر لها من خلال تعيين لهم. ابحث في الدورة التدريبية وخريطة لهذه التعليقات.';
$string['mapcoursenone'] = 'لم يتم تعيين المقررات الدراسية. تتوفر الملاحظات لجميع الدورات';
$string['mapcourses'] = 'خريطة ردود الفعل إلى الدورات';
$string['mappedcourses'] = 'الدورات الدراسية المعينة';
$string['mappingchanged'] = 'تم تغيير تعيين الدورة التدريبية';
$string['maximal'] = 'الحد الأقصى';
$string['messageprovider:message'] = 'تذكير إفادة';
$string['messageprovider:submission'] = 'إعلامات الإفادة';
$string['minimal'] = 'الحد الأدنى';
$string['mode'] = 'نمط';
$string['modulename'] = 'إفادة';
$string['modulename_help'] = 'تمكن وحدة نشاط التغذية المرتدة المعلم من إنشاء استبيان مخصص لجمع ردود الفعل من المشاركين باستخدام مجموعة متنوعة من أنواع الأسئلة بما في ذلك الاختيار المتعدد ، نعم/لا أو إدخال النص. قد تكون ردود الملاحظات مجهولة المصدر إذا رغبت في ذلك ، وقد تظهر النتائج لجميع المشاركين أو تقتصر على المعلمين فقط. قد يتم أيضًا إكمال أي أنشطة تعليقات على الصفحة الأولى للموقع من قبل المستخدمين غير المسجلين. يمكن استخدام أنشطة التغذية المرتدة * لتقييم الدورات ، مما يساعد على تحسين المحتوى للمشاركين في وقت لاحق * لتمكين المشاركين من الاشتراك في وحدات الدورات التدريبية والفعاليات وما إلى ذلك. * لاستطلاعات الضيوف بالطبع خيارات الدورات والسياسات المدرسية وما إلى ذلك. * لاستطلاعات مكافحة البلطجة التي يمكن للطلاب الإبلاغ عن الحوادث مجهول';
$string['modulename_link'] = 'صيغة / ردود الفعل / عرض';
$string['modulenameplural'] = 'إفادة';
$string['move_item'] = 'أنقل هذا السؤال ';
$string['multichoice'] = 'متعدد الخيارات';
$string['multichoiceoption'] = '<span class="weight">( {$a->weight}) </span>{$a->name}';
$string['multichoicerated'] = 'خيارات متعددة (مصنفة)';
$string['multichoicetype'] = 'نوع متعدد الخيارات';
$string['multichoice_values'] = 'قيم متعدد الخيارات';
$string['multiplesubmit'] = 'إرسالات متعددة';
$string['multiplesubmit_help'] = 'إذا تم تمكين الاستطلاعات المجهولة ، يمكن للمستخدمين إرسال ردود الفعل عدد غير محدود من المرات.';
$string['name'] = 'اسم';
$string['name_required'] = 'الاسم مطلوب';
$string['next_page'] = 'الصفحة التالية';
$string['no_handler'] = 'لا يوجد معالج إجراء لـ';
$string['no_itemlabel'] = 'لا يوجد تسمية';
$string['no_itemname'] = 'لا يوجد اسم عنصر';
$string['no_items_available_yet'] = 'لم يتم إعداد أي أسئلة حتى الآن';
$string['non_anonymous'] = 'سيتم تسجيل اسم المستخدم وعرضه مع الإجابات';
$string['non_anonymous_entries'] = 'إدخالات غير مجهولة المصدر ({$a})';
$string['non_respondents_students'] = 'غير مستجيبين';
$string['not_completed_yet'] = 'لم يكتمل بعد';
$string['no_templates_available_yet'] = 'لا توجد قوالب متوفرة حتى الآن';
$string['not_selected'] = 'لم يتم الاختيار';
$string['not_started'] = 'لم يتم البدء';
$string['numberoutofrange'] = 'عدد خارج النطاق';
$string['numeric'] = 'اجابة رقمية';
$string['numeric_range_from'] = 'المجال من:';
$string['numeric_range_to'] = 'المجال إلى:';
$string['of'] = 'إضافة';
$string['oldvaluespreserved'] = 'سيتم الحفاظ على جميع الأسئلة القديمة والقيم المعينة';
$string['oldvalueswillbedeleted'] = 'سيتم حذف الأسئلة الحالية وجميع الردود.';
$string['only_one_captcha_allowed'] = 'يسمح كابتشا واحد فقط في ردود الفعل';
$string['openafterclose'] = 'لقد حددت تاريخًا مفتوحًا بعد تاريخ الإغلاق';
$string['overview'] = 'نظرة عامة';
$string['page'] = 'صفحة';
$string['page_after_submit'] = 'الصفحة بعد الإرسال';
$string['pagebreak'] = 'فاصل الصفحات';
$string['page-mod-feedback-x'] = 'أي صفحة وحدة ردود الفعل';
$string['pluginadministration'] = 'إدارة الإفادة';
$string['pluginname'] = 'إفادة';
$string['position'] = 'موضع';
$string['previous_page'] = 'صفحة سابقة';
$string['privacy:metadata:completed'] = 'سجل التقارير المقدمة إلى التعليقات';
$string['privacy:metadata:completed:anonymousresponse'] = 'ما إذا كان سيتم استخدام الطلب دون الكشف عن هويته.';
$string['privacy:metadata:completed:timemodified'] = 'الوقت الذي تم فيه آخر تعديل للطلب.';
$string['privacy:metadata:completedtmp'] = '(أ) سجل للتقارير التي لا تزال قيد التنفيذ.';
$string['privacy:metadata:completed:userid'] = 'معرف المستخدم الذي أكمل نشاط التغذية المرتدة.';
$string['privacy:metadata:value'] = 'سجل للإجابة على سؤال.';
$string['privacy:metadata:valuetmp'] = 'سجل للإجابة على سؤال في تقديم قيد التنفيذ.';
$string['privacy:metadata:value:value'] = 'الإجابة المختارة.';
$string['public'] = 'عام';
$string['question'] = 'سؤال';
$string['questionandsubmission'] = 'إعدادات الأسئلة والإرسالــة';
$string['questions'] = 'أسئلة';
$string['questionslimited'] = 'عرض الأسئلة الأولى {$a} فقط ، عرض الإجابات الفردية أو تحميل بيانات الجدول لعرض الكل.';
$string['radio'] = 'خيار متعدد - إجابة واحدة';
$string['radio_values'] = 'الردود';
$string['ready_feedbacks'] = 'ردود الفعل جاهزة';
$string['required'] = 'مطلوب';
$string['resetting_data'] = 'إعادة تعيين ردود التعليقات';
$string['resetting_feedbacks'] = 'إعادة ضبط الملاحظات';
$string['response_nr'] = 'رقم الرد';
$string['responses'] = 'إجابات';
$string['responsetime'] = 'وقت الاستجابة';
$string['save_as_new_item'] = 'أحفظ كسؤال جديد';
$string['save_as_new_template'] = 'أحفظ كقالب جديد';
$string['save_entries'] = 'سلم إجاباتك';
$string['save_item'] = 'أحفظ السؤال';
$string['saving_failed'] = 'فشل الحفظ';
$string['search:activity'] = 'ردود الفعل - معلومات النشاط';
$string['search_course'] = 'البحث في مقرر دراسي';
$string['searchcourses'] = 'البحث في المقررات الدراسية';
$string['searchcourses_help'] = 'ابحث عن رمز أو اسم الدورة (الدورات) التي ترغب في ربطها بهذه التعليقات.';
$string['selected_dump'] = 'يتم التخلص من الفهارس المحددة لمتغير الدورة $أدناه:';
$string['send'] = 'إرسل';
$string['send_message'] = 'ارسل رسالة';
$string['show_all'] = 'إظهار الكل';
$string['show_analysepage_after_submit'] = 'عرض صفحة التحليل بعد الإرسال';
$string['show_entries'] = 'عرض الردود';
$string['show_entry'] = 'إظهار إجابة';
$string['show_nonrespondents'] = 'معاينة غير المستجيبين';
$string['site_after_submit'] = 'الموقع بعد الإرسال';
$string['sort_by_course'] = 'أفرز حسب المقرر الدراسي';
$string['started'] = 'بداء';
$string['startedon'] = 'بدأ العمل على {$a}';
$string['subject'] = 'موضوع';
$string['switch_item_to_not_required'] = 'تغيير إلى: الجواب غير مطلوب';
$string['switch_item_to_required'] = 'تغيير إلى: الجواب مطلوب';
$string['template'] = 'قالب';
$string['template_deleted'] = 'تم حذف القالب';
$string['templates'] = 'قوالب';
$string['template_saved'] = 'القالب الذي تم حفظه';
$string['textarea'] = 'إجابة نص أطول';
$string['textarea_height'] = 'عدد الأسطر';
$string['textarea_width'] = 'عرض';
$string['textfield'] = 'نص إجابة قصيرة';
$string['textfield_maxlength'] = 'الحد الأقصى للأحرف المقبولة';
$string['textfield_size'] = 'عرض حقل النص';
$string['there_are_no_settings_for_recaptcha'] = 'لا توجد إعدادات لكابتشا';
$string['this_feedback_is_already_submitted'] = 'لقد قمت مسبقاً بإكمال هذا النشاط.';
$string['typemissing'] = 'قيمة مفقودة “نوع”';
$string['update_item'] = 'حفظ التغييرات على السؤال';
$string['url_for_continue'] = 'الارتباط بالنشاط التالي';
$string['url_for_continue_help'] = 'بعد إرسال التعليقات ، يتم عرض زر متابعة ، والذي يرتبط بصفحة الدورة. بدلاً من ذلك ، قد يرتبط بالنشاط التالي إذا تم إدخال عنوان URL للنشاط هنا.';
$string['use_one_line_for_each_value'] = 'استخدم سطر واحد لكل إجابة!';
$string['use_this_template'] = 'استخدم هذا القالب';
$string['using_templates'] = 'استخدم قالب';
$string['vertical'] = 'عاموي';
