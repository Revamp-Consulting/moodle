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

$string['accept_entry'] = 'يقبل';
$string['acked_accept'] = 'يقبل';
$string['acked_notyet'] = 'ليس بعد';
$string['acked_reject'] = 'رفض';
$string['add_item'] = 'إضافة عنصر إدخال إلى النشاط';
$string['add_items'] = 'إضافة عناصر إدخال إلى النشاط';
$string['add_pagebreak'] = 'إضافة فاصل صفحات';
$string['adjustment'] = 'ضبط';
$string['apply:addinstance'] = 'إضافة تطبيق جديد';
$string['apply:applies'] = 'إصدار تطبيق';
$string['apply:createprivatetemplate'] = 'إنشاء قالب خاص';
$string['apply:createpublictemplate'] = 'إنشاء قالب عام';
$string['apply:deletesubmissions'] = 'حذف الطلبات المقدمة';
$string['apply:deletetemplate'] = 'حذف القالب';
$string['apply:edititems'] = 'تحرير العناصر';
$string['apply:edittemplates'] = 'تحرير القوالب';
$string['apply_is_already_submitted'] = 'تم تقديم الطلب بالفعل';
$string['apply_is_closed'] = 'تم إغلاق فترة تقديم الطلب';
$string['apply_is_disable'] = 'كنت كاليفورنيا لا تستخدم هذا تطبيق.';
$string['apply_is_not_open'] = 'لم يتم فتح التطبيق بعد';
$string['apply_is_not_ready'] = 'التطبيق غير جاهز بعد. الرجاء تحرير العناصر أولاً.';
$string['apply:mapcourse'] = 'خريطة الدورات إلى applys العالمية';
$string['apply:operatesubmit'] = 'تشغيل الدخول';
$string['apply_options'] = 'خيارات التطبيق';
$string['apply:preview'] = 'معاينة';
$string['apply:receivemail'] = 'تلقي إشعار بالبريد الإلكتروني';
$string['apply:submit'] = 'إرسال إدخال';
$string['apply:view'] = 'عرض تطبيق';
$string['apply:viewanalysepage'] = 'عرض صفحة التحليل بعد التقديم';
$string['apply:viewentries'] = 'قائمة الإدخالات';
$string['apply:viewreports'] = 'عرض التقارير';
$string['average'] = 'معدل';
$string['back_button'] = 'ظهر';
$string['before_apply'] = 'قبل التقديم';
$string['cancel_entry'] = 'ألغى';
$string['cancel_entry_button'] = 'ألغى';
$string['cancel_moving'] = 'إلغاء النقل';
$string['cannot_save_templ'] = 'حفظ القوالب غير مسموح';
$string['captcha'] = 'كابتشا';
$string['check'] = 'خانة الاختيار';
$string['checkbox'] = 'مربعات الاختيار';
$string['class_cancel'] = 'ألغى';
$string['class_draft'] = 'مسودة';
$string['class_newpost'] = 'بريد جديد';
$string['class_update'] = 'تحديث';
$string['confirm_cancel_entry'] = 'هل تريد بالتأكيد إلغاء هذا الإدخال ؟';
$string['confirm_delete_entry'] = 'هل تريد بالتأكيد سحب هذا الإدخال ؟';
$string['confirm_delete_item'] = 'هل تريد بالتأكيد حذف هذا العنصر ؟';
$string['confirm_delete_submit'] = 'هل تريد بالتأكيد حذف هذا التطبيق ؟';
$string['confirm_delete_template'] = 'هل تريد بالتأكيد حذف هذا القالب ؟';
$string['confirm_rollback_entry'] = 'هل تريد بالتأكيد سحب هذا الإدخال ؟';
$string['confirm_use_template'] = 'هل تريد بالتأكيد استخدام هذا القالب ؟';
$string['count_of_nums'] = 'عدد الأرقام';
$string['creating_templates'] = 'حفظ هذه الأسئلة كقالب جديد';
$string['delete_entry'] = 'سحب';
$string['delete_entry_button'] = 'سحب';
$string['delete_item'] = 'حذف العنصر';
$string['delete_submit'] = 'حذف التطبيق';
$string['delete_template'] = 'حذف القالب';
$string['delete_templates'] = 'حذف القالب...';
$string['depending'] = 'تبعيات';
$string['depending_help'] = 'من الممكن إظهار عنصر اعتمادًا على قيمة عنصر آخر. <br /> <strong>هنا مثال على ذلك. </strong><br /> <ul> <li>أولاً ، قم بإنشاء عنصر يعتمد عليه عنصر آخر. </li> <li>بعد ذلك ، أضف فاصل صفحات. </li> <li>ثم أضف العناصر التي تعتمد على قيمة العنصر الذي تم إنشاؤه من قبل. اختر العنصر من القائمة المسماة “عنصر التبعية” واكتب القيمة المطلوبة في مربع النص المسمى “قيمة التبعية”. </li> </ul> <strong>يجب أن تبدو بنية العنصر هكذا. </strong> <ol> <li>البند س: هل لديك سيارة ؟ ج: نعم</li> <li>/لا الصفحة</li> <li>البند س: ما لون سيارتك ؟ <br /> ( يعتمد هذا البند على البند 1 مع القيمة = نعم)</li> <li>البند س: لماذا لا يكون لديك سيارة ؟ <br /> ( يعتمد هذا العنصر على البند 1 مع القيمة = لا)</li> <li> ... عناصر أخرى</li> </ol>';
$string['dependitem'] = 'عنصر التبعية';
$string['dependvalue'] = 'قيمة التبعية';
$string['description'] = 'وصف';
$string['display_button'] = 'شاشة العرض';
$string['do_not_analyse_empty_submits'] = 'عدم تحليل الإرسال الفارغ';
$string['dropdown'] = 'القائمة المنسدلة';
$string['edit_entry'] = 'تعديل';
$string['edit_entry_button'] = 'تعديل';
$string['edit_item'] = 'تحرير السؤال';
$string['edit_items'] = 'تحرير العناصر';
$string['email_confirm_html'] = ': <i>\'{$a->apply}\'<br /><br /></i>يمكنك مشاهدته <a href="{$a->url}">هنا</a>.';
$string['email_confirm_text'] = ': \'{$a->apply}\' يمكنك مشاهدته هنا: {$a->url}';
$string['email_entry'] = 'إرسال بريد إلكتروني إلى مقدم الطلب';
$string['email_noreply'] = 'هذا البريد الإلكتروني تلقائياً. الرجاء عدم الرد على هذا البريد الإلكتروني.';
$string['email_notification'] = 'إرسال إشعارات البريد الإلكتروني إلى المشرف';
$string['email_notification_help'] = 'في حالة تمكين المسؤولين ، يتلقى المسؤولون إشعارًا بالبريد الإلكتروني عن تقديم الطلبات.';
$string['email_notification_user'] = 'إرسال إشعارات عبر البريد الإلكتروني للمتقدمين';
$string['email_notification_user_help'] = 'إذا تم تمكين ذلك ، يمكن للمسؤول إرسال البريد الإلكتروني لعمليات التطبيق إلى المتقدمين.';
$string['email_teacher'] = '{$a->username} قدم طلب النشاط';
$string['email_user_accept'] = 'تم قبول طلبك';
$string['email_user_done'] = 'تم الانتهاء من معالجة طلبك';
$string['email_user_other'] = 'قام المسؤول بمعالجة طلبك';
$string['email_user_reject'] = 'تم رفض طلبك';
$string['enable_deletemode'] = 'وضع الحذف';
$string['enable_deletemode_help'] = 'هذا يمكن المعلم من حذف جميع التطبيقات ،<br />وعادة ، يرجى تعيين “لا” للسلامة.';
$string['entries_list_title'] = 'قائمة الإدخالات';
$string['entry_saved'] = 'لقد تم حفظ موقعك شكراً لك';
$string['entry_saved_draft'] = 'تم حفظ التطبيق الخاص بك ك <strong>مسودة</strong>.';
$string['entry_saved_operation'] = 'تمت معالجة طلبك.';
$string['execd_done'] = 'تم';
$string['execd_entry'] = 'القيام به';
$string['execd_notyet'] = 'ليس بعد';
$string['exist'] = 'وجد';
$string['export_templates'] = 'تصدير القوالب';
$string['hide_no_select_option'] = 'إخفاء الخيار “غير محدد”';
$string['horizontal'] = 'أفقي';
$string['import_templates'] = 'استيراد القوالب';
$string['info'] = 'معلومات';
$string['infotype'] = 'نوع المعلومات';
$string['item_label'] = 'ملصق';
$string['item_label_help'] = 'تسميات خاصة<br /> <ul> <li><strong>submit_title</strong> <ul> <li>عندما يتم إرفاق هذه التسمية إلى حقل النص (إجابة النص القصير) ، يتم التعامل معها كعنوان للتطبيق. </li></ul> </li><li><strong>submit_only</strong> <ul><li>هذا عنصر يتم عرضه فقط في وقت التطبيق. يستخدم هذا لموافقة الاستخدام وما إلى ذلك</li></ul> </li><li><strong>admin_reply</strong> <ul><li>على الرغم من عدم عرضه على المستخدم في وقت التطبيق ، يتم عرضه بعد التطبيق. منذ المسؤول يمكن تحرير, هذا يستخدم للتعليق من المسؤول, إلخ. </li></ul> </li><li><strong>admin_only</strong> <ul><li>هذا هو العنصر الذي يمكن عرضه لمسؤول فقط ويمكن تحريره من قبل مسؤول فقط. يتم استخدامه لمذكرة المسؤول وما إلى ذلك.</li></ul> </li></ul>';
$string['item_name'] = 'مسألة';
$string['items_are_required'] = 'مطلوب إجابات لبنود البطولة.';
$string['label'] = 'ملصق';
$string['maximal'] = 'الحد الأقصى';
$string['messageprovider:message'] = 'رسالة';
$string['messageprovider:processed'] = 'تمت معالجة العملية';
$string['messageprovider:submission'] = 'تشغيل الدخول';
$string['modulename'] = 'استمارة التقديم';
$string['modulename_help'] = 'يمكنك إنشاء نماذج تطبيق بسيطة وجعل المستخدم إرساله.';
$string['modulenameplural'] = 'نماذج التقديم';
$string['movedown_item'] = 'نقل هذا السؤال لأسفل';
$string['move_here'] = 'تحركوا هنا';
$string['move_item'] = 'نقل هذا السؤال';
$string['moveup_item'] = 'نقل هذا السؤال لأعلى';
$string['multichoice'] = 'خيارات متعددة';
$string['multichoicerated'] = 'خيارات متعددة (مصنفة)';
$string['multichoicetype'] = 'نوع الاختيار المتعدد';
$string['multichoice_values'] = 'قيم الاختيار المتعدد';
$string['multiple_submit'] = 'العديد من المشاركات';
$string['multiple_submit_help'] = 'إذا تم تمكين المسوحات المجهولة ، يمكن للمستخدمين إرسال تطبيق عدد غير محدود من المرات.';
$string['name'] = 'اسم';
$string['name_required'] = 'الاسم المطلوب';
$string['next_page_button'] = 'الصفحة التالية';
$string['no_itemlabel'] = 'لا يوجد تسمية';
$string['no_itemname'] = 'لا يوجد اسم عنصر';
$string['no_items_available_yet'] = 'لم يتم إعداد أي أسئلة حتى الآن';
$string['no_settings_captcha'] = 'لا يمكن تحرير إعداد CAPTCHA.';
$string['no_submit_data'] = 'بيانات الإدخال المحددة غير موجودة';
$string['no_templates_available_yet'] = 'لا توجد قوالب متوفرة حتى الآن';
$string['not_exist'] = 'غير موجود';
$string['no_title'] = 'لا عنوان';
$string['not_selected'] = 'غير محدد';
$string['numeric'] = 'إجابة رقمية';
$string['numeric_range_from'] = 'المدى من';
$string['numeric_range_to'] = 'المدى إلى';
$string['only_one_captcha_allowed'] = 'يسمح CAPTCHA واحد فقط في تطبيق';
$string['operate_is_disable'] = 'كنت لا تستخدم هذه العملية';
$string['operate_submit'] = 'التشغيل';
$string['operate_submit_button'] = 'عملية';
$string['operation_error_execd'] = 'عندما كنت لا تقبل دخول, لا يمكنك التحقق من “القيام به”';
$string['overview'] = 'نظرة عامة و إرسال';
$string['pagebreak'] = 'فاصل الصفحات';
$string['pluginadministration'] = 'تطبيق الإدارة';
$string['pluginname'] = 'استمارة التقديم';
$string['position'] = 'موقف';
$string['preview'] = 'معاينة';
$string['preview_help'] = 'في المعاينة يمكنك تغيير ترتيب الأسئلة.';
$string['previous_apply'] = 'التقديم السابق';
$string['previous_page_button'] = 'الصفحة السابقة';
$string['public'] = 'جمهور';
$string['radio'] = 'زر الراديو';
$string['radiobutton'] = 'زر الراديو';
$string['radiobutton_rated'] = 'زر الراديو (مقنن)';
$string['radiorated'] = 'زر الراديو (مقنن)';
$string['reject_entry'] = 'رفض';
$string['related_items_deleted'] = 'سيتم أيضًا حذف جميع ردود المستخدم على هذا السؤال';
$string['required'] = 'مطلوب';
$string['resetting_data'] = 'إعادة تعيين ردود التطبيق';
$string['responsetime'] = 'وقت الاستجابة';
$string['returnto_course'] = 'عودة';
$string['rollback_entry'] = 'سحب';
$string['rollback_entry_button'] = 'سحب';
$string['save_as_new_item'] = 'حفظ كسؤال جديد';
$string['save_as_new_template'] = 'حفظ كقالب جديد';
$string['save_draft_button'] = 'حفظ كمسودة';
$string['save_entry_button'] = 'إرسال هذا الإدخال';
$string['save_item'] = 'حفظ العنصر';
$string['saving_failed'] = 'فشل الحفظ';
$string['saving_failed_because_missing_or_false_values'] = 'فشل الحفظ بسبب فقدان القيم أو الخاطئة.';
$string['separator_decimal'] = '.';
$string['separator_thousand'] = ',';
$string['show_all'] = 'عرض الكل {$a}';
$string['show_perpage'] = 'إظهار {$a} لكل صفحة';
$string['start'] = 'بدأ';
$string['started'] = 'بدأت';
$string['stop'] = 'نهاية';
$string['subject'] = 'موضوع';
$string['submit_form_button'] = 'تطبيق جديد';
$string['submit_new_apply'] = 'تقديم طلب جديد';
$string['submit_num'] = 'الرقم المقدم';
$string['submitted'] = 'المقدمة';
$string['switch_item_to_not_required'] = 'التبديل إلى: الإجابة غير مطلوبة';
$string['switch_item_to_required'] = 'التبديل إلى: الإجابة المطلوبة';
$string['templates'] = 'قوالب';
$string['template_saved'] = 'تم حفظ القالب';
$string['textarea'] = 'إجابة نص أطول';
$string['textarea_height'] = 'عدد الأسطر';
$string['textarea_width'] = 'عرض';
$string['textfield'] = 'إجابة نصية قصيرة';
$string['textfield_maxlength'] = 'الحد الأقصى للأحرف المقبولة';
$string['textfield_size'] = 'عرض حقل النص';
$string['time_close'] = 'وقت الإغلاق';
$string['time_close_help'] = 'يمكنك تحديد الأوقات التي يكون فيها التطبيق متاحًا للأشخاص للإجابة على التطبيقات. إذا لم يتم وضع علامة على مربع الاختيار ، فلا يوجد حد محدد.';
$string['time_open'] = 'وقت الفتح';
$string['time_open_help'] = 'يمكنك تحديد الأوقات التي يكون فيها التطبيق متاحًا للأشخاص للإجابة على التطبيقات. إذا لم يتم وضع علامة على مربع الاختيار ، فلا يوجد حد محدد.';
$string['title_ack'] = 'إستقبال.';
$string['title_before'] = 'قبل التقديم';
$string['title_check'] = 'دقق';
$string['title_class'] = 'منزلة';
$string['title_draft'] = 'مسودة';
$string['title_exec'] = '(إكسيك).';
$string['title_title'] = 'عنوان';
$string['title_version'] = '(فير).';
$string['update_entry'] = 'تحديث';
$string['update_entry_button'] = 'تحديث';
$string['update_item'] = 'حفظ التغييرات على السؤال';
$string['use_calendar'] = 'استخدام الأجندة';
$string['use_calendar_help'] = 'يتم تسجيل فترة تقديم الطلب في أجندة.';
$string['use_item'] = 'استخدام {$a}';
$string['use_one_line_for_each_value'] = '<br />استخدم سطر واحد لكل إجابة!';
$string['username_manage'] = 'إدارة اسم المستخدم';
$string['username_manage_help'] = 'يمكنك تحديد نمط اسم displied في هذه الوحدة النمطية.';
$string['user_pic'] = 'صورة';
$string['use_this_template'] = 'استخدام هذا القالب';
$string['using_templates'] = 'استخدام قالب';
$string['vertical'] = 'عمودي';
$string['view_entries'] = 'إظهار الإدخالات';
$string['wiki_url'] = 'http://www.nsl.tuis.ac.jp/xoops/modules/xpwiki/?mod_apply%20%28E%29';
$string['yes_button'] = 'نعم';
