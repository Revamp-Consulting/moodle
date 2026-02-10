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

$string['actions'] = 'الإجراءات';
$string['add_all'] = 'إضافة الكل';
$string['add_button'] = 'اضاف';
$string['addionalemail'] = 'السماح برسائل البريد الإلكتروني إلى عناوين البريد الإلكتروني الخارجية';
$string['addionalemail_desc'] = 'إذا تم تمكين هذا الخيار يتم إرسال رسائل البريد الإلكتروني السريع أيضا حتى عناوين البريد الإلكتروني الخارجي المستخدم الذي تم إدخاله داخل النموذج.';
$string['additional_emails'] = 'رسائل بريد إلكتروني إضافية';
$string['additional_emails_help'] = 'عناوين البريد الإلكتروني الأخرى التي ترغب في إرسال الرسالة إليها ، في قائمة مفصولة بفاصلة أو فاصلة منقوطة. مثال: email1@example.com ، email2@example.com';
$string['admin_email_send_receipt'] = 'البريد الإلكتروني المشرف إرسال إيصال';
$string['allowstudents'] = 'السماح للطلاب باستخدام Quickmail';
$string['allowstudentsdesc'] = 'السماح للطلاب باستخدام Quickmail. إذا اخترت “مطلقًا” ، فلا يمكن تكوين الكتلة للسماح للطلاب بالوصول إلى مستوى الدورة.';
$string['all_sections'] = 'جميع المجموعات';
$string['allusers'] = 'جميع المستخدمين';
$string['alternate'] = 'رسائل بريد إلكتروني بديلة';
$string['alternate_body'] = '<p> وأضاف {$a->fullname} {$a->address} كعنوان إرسال بديل ل. </p> <p> كان الغرض من هذا البريد الإلكتروني هو التحقق من وجود هذا العنوان ، وأن مالك هذا العنوان لديه الأذونات المناسبة في Moodle. </p> <p> إذا كنت ترغب في إكمال عملية التحقق ، يرجى المتابعة عن طريق توجيه المتصفح الخاص بك إلى عنوان URL التالي: {$a->url}. </p> <p> إذا لم يكن وصف هذا البريد الإلكتروني منطقيًا بالنسبة لك ، فربما تكون قد استلمته عن طريق الخطأ. ببساطة تجاهل هذه الرسالة. شكراً لك .</p>';
$string['alternate_from'] = 'المودل: البريد السريع';
$string['alternate_new'] = 'إضافة عنوان بديل';
$string['alternate_subject'] = 'التحقق من عنوان البريد الإلكتروني البديل';
$string['approved'] = 'تمت الموافقة عليه';
$string['are_you_sure'] = 'هل تريد بالتأكيد حذف {$a->title} ؟ لا يمكن عكس هذا الإجراء.';
$string['attachment'] = 'المرفقات (المرفقات)';
$string['back_to_previous'] = 'العودة إلى الصفحة السابقة';
$string['backup_block_configuration'] = 'إعدادات تكوين مستوى كتلة Quickmail الاحتياطية (مثل [السماح للطلاب باستخدام Quickmail])';
$string['backup_history'] = 'تضمين محفوظات البريد السريع';
$string['body'] = 'جثة';
$string['composenew'] = 'إنشاء بريد إلكتروني جديد';
$string['config'] = 'التكوين';
$string['courseferpa'] = 'وضع دورة الاحترام';
$string['courselayout'] = 'تخطيط الدورة';
$string['courselayout_desc'] = 'استخدم تخطيط_Course_page عند عرض صفحات كتلة Quickmail. تمكين هذا الإعداد ، إذا كنت تحصل على نموذج مودل القضايا العرض الثابتة.';
$string['default_flag'] = 'افتراضي';
$string['delete_confirm'] = 'هل تريد بالتأكيد حذف الرسالة مع التفاصيل التالية: {$a}';
$string['delete_failed'] = 'فشل حذف البريد الإلكتروني';
$string['download_all'] = 'تحميل الكل';
$string['download_auth_only'] = 'المستخدمين المصرح لهم فقط';
$string['download_open'] = 'فتح التنزيلات';
$string['downloads'] = 'طلب تسجيل الدخول للمرفقات';
$string['downloads_desc'] = 'يحدد هذا الإعداد ما إذا كانت المرفقات متوفرة فقط لمستخدمي Moodle الذين قاموا بتسجيل الدخول';
$string['drafts'] = 'عرض المسودات';
$string['draftssuccess'] = 'مسودة';
$string['email'] = 'إيميل';
$string['email_error'] = 'تعذر إرسال البريد الإلكتروني: {$a->firstname} {$a->lastname} (';
$string['email_error_field'] = 'لا يمكن أن يكون فارغة: {$a}';
$string['entry_activated'] = 'يمكن الآن استخدام البريد الإلكتروني البديل {$a->address} في {$a->course}.';
$string['entry_failure'] = 'تعذر إرسال بريد إلكتروني إلى RPHT1@testthistranslate.com. يرجى التحقق من وجود {$a->address} ، والمحاولة مرة أخرى.';
$string['entry_key_not_valid'] = 'ارتباط التنشيط لم يعد صالحًا لـ {$a->address}. الاستمرار في إعادة إرسال رابط التنشيط.';
$string['entry_saved'] = 'تم حفظ العنوان البديل {$a->address}.';
$string['entry_success'] = 'تم إرسال بريد إلكتروني للتحقق من صحة العنوان إلى {$a->address}. وترد تعليمات حول كيفية تفعيل العنوان في محتوياته.';
$string['eventalternateemailadded'] = 'إضافة بريد إلكتروني بديل';
$string['failed_to_send_to'] = 'فشل الإرسال إلى';
$string['ferpa'] = 'وضع FERPA';
$string['ferpa_desc'] = 'يسمح للنظام أن يتصرف إما وفقا لإعداد groupmode بالطبع ، تجاهل إعداد groupmode ولكن فصل المجموعات ، أو تجاهل المجموعات تماما.';
$string['from'] = 'من';
$string['history'] = 'عرض التاريخ';
$string['log'] = 'عرض التاريخ';
$string['logsuccess'] = 'تم إرسال كافة الرسائل بنجاح';
$string['message'] = 'رسالة';
$string['message_body_as_follows'] = 'نص الرسالة كما يلي';
$string['message_failure'] = 'بعض المستخدمين لم تحصل على رسالة';
$string['messageprovider:broadcast'] = 'إرسال رسائل البث باستخدام البريد الإلكتروني المشرف.';
$string['message_sent_to'] = 'الرسالة المرسلة إلى';
$string['moodle_attachments'] = 'مرفقات الموودل ({$a})';
$string['new'] = 'جديد';
$string['no'] = 'لا';
$string['no_alternates'] = 'لم يتم العثور على رسائل بريد إلكتروني بديلة لـ {$a->fullname}.';
$string['no_course'] = 'دورة غير صالحة مع معرف {$a}';
$string['no_drafts'] = 'ليس لديك مسودات بريد إلكتروني.';
$string['no_email'] = 'تعذر إرسال البريد الإلكتروني {$a->firstname} {$a->lastname}.';
$string['no_email_address'] = 'تعذر إرسال البريد الإلكتروني {$a}';
$string['noferpa'] = 'لا يوجد إحترام جماعي';
$string['no_filter'] = 'لا يوجد مرشح';
$string['no_log'] = 'ليس لديك سجل البريد الإلكتروني حتى الآن.';
$string['no_permission'] = 'ليس لديك الإذن لإرسال رسائل البريد الإلكتروني مع Quickmail.';
$string['noreply'] = 'بدون رد';
$string['no_section'] = 'ليس في مجموعة';
$string['no_selected'] = 'يجب تحديد بعض المستخدمين لإرسال البريد الإلكتروني.';
$string['no_subject'] = 'يجب أن يكون لديك موضوع';
$string['not_valid'] = 'هذا ليس نوع عارض سجل بريد إلكتروني صالح: {$a}';
$string['not_valid_action'] = 'يجب عليك تقديم إجراء صالح: {$a}';
$string['not_valid_typeid'] = 'يجب عليك تقديم بريد إلكتروني صالح لـ {$a}';
$string['not_valid_user'] = 'لا يمكنك عرض محفوظات البريد الإلكتروني الأخرى.';
$string['no_type'] = '{$a} ليس في عارض النوع المقبول. الرجاء استخدام التطبيق بشكل صحيح.';
$string['no_usergroups'] = 'لا يوجد مستخدمين في مجموعتك قادرين على إرسال بريد إلكتروني.';
$string['no_users'] = 'لا يوجد مستخدمين يمكنك مراسلتهم عبر البريد الإلكتروني.';
$string['overwrite_history'] = 'الكتابة فوق محفوظات البريد السريع';
$string['pluginname'] = 'البريد السريع';
$string['potential_sections'] = 'المجموعات المحتملة';
$string['potential_users'] = 'المستفيدون المحتملون';
$string['prepend_class'] = 'اسم الدورة السابقة';
$string['prepend_class_desc'] = 'إعداد الاسم القصير للدورة لموضوع البريد الإلكتروني.';
$string['qm_contents'] = 'تنزيل محتويات الملف';
$string['quickmail:addinstance'] = 'إضافة كتلة Quickmail جديدة إلى صفحة دورة تدريبية';
$string['quickmail:allowalternate'] = 'يسمح للمستخدمين بإضافة بريد إلكتروني بديل للدورات الدراسية.';
$string['quickmail:canconfig'] = 'يسمح للمستخدمين بتكوين مثيل Quickmail.';
$string['quickmail:candelete'] = 'يسمح للمستخدمين بحذف البريد الإلكتروني من السجل.';
$string['quickmail:canimpersonate'] = 'يسمح للمستخدمين بتسجيل الدخول كمستخدمين آخرين وعرض السجل.';
$string['quickmail:cansend'] = 'يسمح للمستخدمين بإرسال البريد الإلكتروني من خلال Quickmail';
$string['quickmail:myaddinstance'] = 'إضافة كتلة Quickmail جديدة إلى صفحتي';
$string['receipt'] = 'استلام نسخة';
$string['receipt_help'] = 'استلام نسخة من البريد الإلكتروني الذي يتم إرساله';
$string['remove_all'] = 'إزالة الكل';
$string['remove_button'] = 'نقل';
$string['required'] = 'يرجى ملء الحقول المطلوبة.';
$string['reset'] = 'استعادة افتراضات النظام';
$string['restore_history'] = 'استعادة محفوظات البريد السريع';
$string['role_filter'] = 'مرشح الدور';
$string['save_draft'] = 'حفظ المسودة';
$string['seconds'] = 'ثواني';
$string['selected'] = 'المستلمون المختارون';
$string['select_groups'] = 'تحديد أقسام...';
$string['select_roles'] = 'أدوار التصفية حسب';
$string['select_users'] = 'تحديد مستخدمين...';
$string['sendadmin'] = 'إرسال بريد إلكتروني للمشرف';
$string['send_again'] = 'إرسال مرة أخرى';
$string['send_email'] = 'إرسال بريد إلكتروني';
$string['sent_success'] = 'تم إرسال كافة الرسائل بنجاح';
$string['sent_successfully_to_the_following_users'] = 'تم إرسالها بنجاح إلى المستخدمين التاليين:';
$string['sig'] = 'توقيع';
$string['signature'] = 'التوقيعات';
$string['something_broke'] = 'يبدو أنك إما لديك إرسال بريد إلكتروني معطل أو الأشياء مكسورة للغاية';
$string['status'] = 'منزلة';
$string['strictferpa'] = 'مجموعات منفصلة دائماً';
$string['subject'] = 'موضوع';
$string['sure'] = 'هل تريد بالتأكيد حذف {$a->address} ؟ لا يمكن التراجع عن هذا الإجراء.';
$string['time_elapsed'] = 'الوقت المنقضي:';
$string['title'] = 'عنوان';
$string['user'] = 'مستخدم';
$string['users'] = 'المستخدمين';
$string['valid'] = 'حالة التنشيط';
$string['waiting'] = 'في انتظار';
$string['warnings'] = 'تحذيرات';
