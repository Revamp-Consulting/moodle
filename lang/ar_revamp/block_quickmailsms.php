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
$string['addionalemail'] = 'السماح للرسائل النصية القصيرة بعناوين البريد الإلكتروني الخارجية';
$string['addionalemail_desc'] = 'إذا تم تمكين هذا الخيار يتم إرسال نصوص quickmailsms أيضًا حتى عناوين الاختبار الخارجية المستخدم الذي تم إدخاله داخل النموذج.';
$string['additional_emails'] = 'رسائل SMS إضافية';
$string['additional_emails_help'] = 'عناوين الرسائل القصيرة الأخرى التي ترغب في إرسال الرسالة إليها ، في قائمة مفصولة بفاصلة أو فاصلة منقوطة. مثال: SMS1@example.com ، SMS2@example.com';
$string['admin_email_send_receipt'] = 'المشرف إرسال إيصال الرسائل القصيرة';
$string['allowstudents'] = 'السماح للطلاب باستخدام QuickmailSMS';
$string['allowstudentsdesc'] = 'السماح للطلاب باستخدام QuickmailSMS. إذا اخترت “مطلقًا” ، فلا يمكن تكوين الكتلة للسماح للطلاب بالوصول إلى مستوى الدورة.';
$string['all_sections'] = 'جميع المجموعات';
$string['allusers'] = 'جميع المستخدمين';
$string['alternate'] = 'الرسائل القصيرة البديلة';
$string['alternate_body'] = '<p> وأضاف {$a->fullname} {$a->address} كعنوان إرسال بديل ل. </p> <p> كان الغرض من هذه الرسالة هو التحقق من وجود هذا العنوان ، ومالك هذا العنوان لديه الأذونات المناسبة في Moodle. </p> <p> إذا كنت ترغب في إكمال عملية التحقق ، يرجى المتابعة عن طريق توجيه المتصفح الخاص بك إلى عنوان URL التالي: {$a->url}. </p> <p> إذا كان وصف هذه الرسائل القصيرة لا معنى له بالنسبة لك ، فقد تكون قد تلقيت ذلك عن طريق الخطأ. ببساطة تجاهل هذه الرسالة. شكراً لك .</p>';
$string['alternate_from'] = 'الموودل: QuickmailSMS';
$string['alternate_new'] = 'إضافة عنوان بديل';
$string['alternate_subject'] = 'التحقق من عنوان الرسائل القصيرة البديلة';
$string['approved'] = 'تمت الموافقة عليه';
$string['are_you_sure'] = 'هل تريد بالتأكيد حذف {$a->title} ؟ لا يمكن عكس هذا الإجراء.';
$string['attachment'] = 'المرفقات (المرفقات)';
$string['backup_block_configuration'] = 'إعدادات تكوين مستوى كتلة QuickmailSMS النسخ الاحتياطي (مثل [السماح للطلاب باستخدام QuickmailSMS])';
$string['backup_history'] = 'تضمين محفوظات الرسائل السريعة';
$string['body'] = 'جثة';
$string['composenew'] = 'إنشاء رسالة نصية جديدة';
$string['config'] = 'التكوين';
$string['courseferpa'] = 'وضع دورة الاحترام';
$string['courselayout'] = 'تخطيط الدورة';
$string['courselayout_desc'] = 'استخدم تخطيط_Course_page عند عرض صفحات كتلة QuickmailSMS. تمكين هذا الإعداد ، إذا كنت تحصل على نموذج مودل القضايا العرض الثابتة.';
$string['default_flag'] = 'افتراضي';
$string['delete_confirm'] = 'هل تريد بالتأكيد حذف الرسالة مع التفاصيل التالية: {$a}';
$string['delete_failed'] = 'فشل حذف الرسائل القصيرة';
$string['download_all'] = 'تحميل الكل';
$string['download_auth_only'] = 'المستخدمين المصرح لهم فقط';
$string['download_open'] = 'فتح التنزيلات';
$string['downloads'] = 'طلب تسجيل الدخول للمرفقات';
$string['downloads_desc'] = 'يحدد هذا الإعداد ما إذا كانت المرفقات متوفرة فقط لمستخدمي Moodle الذين قاموا بتسجيل الدخول';
$string['drafts'] = 'عرض المسودات';
$string['draftssuccess'] = 'مسودة';
$string['email'] = 'الرسائل القصيرة';
$string['email_error'] = 'تعذر إرسال رسالة نصية قصيرة: {$a->firstname} {$a->lastname} (';
$string['email_error_field'] = 'لا يمكن أن يكون فارغة: {$a}';
$string['entry_activated'] = 'يمكن الآن استخدام الرسائل القصيرة البديلة {$a->address} في {$a->course}.';
$string['entry_failure'] = 'تعذر إرسال رسالة نصية قصيرة إلى RPHT1@testthistranslate.com. يرجى التحقق من وجود {$a->address} ، والمحاولة مرة أخرى.';
$string['entry_key_not_valid'] = 'ارتباط التنشيط لم يعد صالحًا لـ {$a->address}. الاستمرار في إعادة إرسال رابط التنشيط.';
$string['entry_saved'] = 'تم حفظ العنوان البديل {$a->address}.';
$string['entry_success'] = 'تم إرسال رسالة نصية قصيرة للتحقق من صحة العنوان إلى {$a->address}. وترد تعليمات حول كيفية تفعيل العنوان في محتوياته.';
$string['eventalternateemailadded'] = 'إضافة الرسائل القصيرة البديلة';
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
$string['messageprovider:broadcast'] = 'إرسال رسائل البث باستخدام SMS المشرف.';
$string['message_sent_to'] = 'الرسالة المرسلة إلى';
$string['moodle_attachments'] = 'مرفقات الموودل ({$a})';
$string['no_agreement'] = 'لم يوافق المستخدم على تلقي رسائل SMS.';
$string['no_alternates'] = 'لم يتم العثور على رسائل بديلة لـ {$a->fullname}. استمر في إنشاء واحدة.';
$string['no_course'] = 'دورة غير صالحة مع معرف {$a}';
$string['no_drafts'] = 'ليس لديك مسودات SMS.';
$string['no_email'] = 'تعذر إرسال رسالة قصيرة إلى {$a->firstname} {$a->lastname}.';
$string['no_email_address'] = 'تعذر إرسال رسالة قصيرة {$a}';
$string['noferpa'] = 'لا يوجد إحترام جماعي';
$string['no_filter'] = 'لا يوجد مرشح';
$string['no_log'] = 'ليس لديك تاريخ الرسائل القصيرة حتى الآن.';
$string['no_permission'] = 'ليس لديك الإذن لإرسال الرسائل القصيرة مع QuickmailSMS.';
$string['noreply'] = 'بدون رد';
$string['no_section'] = 'ليس في مجموعة';
$string['no_selected'] = 'يجب تحديد بعض المستخدمين لSMSing.';
$string['no_subject'] = 'يجب أن يكون لديك موضوع';
$string['not_valid'] = 'هذا ليس نوع عارض سجل SMS صالح: {$a}';
$string['not_valid_action'] = 'يجب عليك تقديم إجراء صالح: {$a}';
$string['not_valid_typeid'] = 'يجب تقديم رسالة نصية قصيرة صالحة لـ {$a}';
$string['not_valid_user'] = 'لا يمكنك عرض محفوظات الرسائل القصيرة الأخرى.';
$string['no_type'] = '{$a} ليس في عارض النوع المقبول. الرجاء استخدام التطبيق بشكل صحيح.';
$string['no_usergroups'] = 'لا يوجد مستخدمين في مجموعتك قادرين على أن يكونوا SMSed.';
$string['no_users'] = 'لا يوجد مستخدمين كنت قادرا على SMSing.';
$string['overwrite_history'] = 'الكتابة فوق محفوظات QuickmailSMS';
$string['pluginname'] = 'البريد السريع';
$string['potential_sections'] = 'المجموعات المحتملة';
$string['potential_users'] = 'المستفيدون المحتملون';
$string['prepend_class'] = 'اسم الدورة السابقة';
$string['prepend_class_desc'] = 'إعداد الاسم القصير للدورة لموضوع الرسالة القصيرة.';
$string['qm_contents'] = 'تنزيل محتويات الملف';
$string['quickmailsms:addinstance'] = 'إضافة كتلة QuickmailSMS جديدة إلى صفحة الدورة التدريبية';
$string['quickmailsms:allowalternate'] = 'يسمح للمستخدمين بإضافة رسالة نصية بديلة للدورات التدريبية.';
$string['quickmailsms:canconfig'] = 'يسمح للمستخدمين بتكوين مثيل QuickmailSMS.';
$string['quickmailsms:candelete'] = 'يسمح للمستخدمين بحذف الرسائل القصيرة من السجل.';
$string['quickmailsms:canimpersonate'] = 'يسمح للمستخدمين بتسجيل الدخول كمستخدمين آخرين وعرض السجل.';
$string['quickmailsms:cansend'] = 'يسمح للمستخدمين بإرسال الرسائل القصيرة من خلال QuickmailSMS';
$string['quickmailsms:myaddinstance'] = 'إضافة كتلة QuickmailSMS جديدة إلى صفحتي';
$string['receipt'] = 'استلام نسخة';
$string['receipt_help'] = 'الحصول على نسخة من الرسالة النصية التي يتم إرسالها';
$string['remove_all'] = 'إزالة الكل';
$string['remove_button'] = 'نقل';
$string['required'] = 'يرجى ملء الحقول المطلوبة.';
$string['reset'] = 'استعادة افتراضات النظام';
$string['restore_history'] = 'استعادة محفوظات QuickmailSMS';
$string['role_filter'] = 'مرشح الدور';
$string['save_draft'] = 'حفظ المسودة';
$string['seconds'] = 'ثواني';
$string['selected'] = 'المستلمون المختارون';
$string['select_groups'] = 'تحديد أقسام...';
$string['select_roles'] = 'أدوار التصفية حسب';
$string['select_users'] = 'تحديد مستخدمين...';
$string['sendadmin'] = 'إرسال رسالة نصية قصيرة للمشرف';
$string['send_again'] = 'إرسال مرة أخرى';
$string['send_email'] = 'إرسال رسالة نصية قصيرة';
$string['sent_success'] = 'تم إرسال كافة الرسائل بنجاح';
$string['sent_successfully_to_the_following_users'] = 'تم إرسالها بنجاح إلى المستخدمين التاليين:';
$string['sig'] = 'توقيع';
$string['signature'] = 'التوقيعات';
$string['something_broke'] = 'يبدو أنك إما لديك الرسائل القصيرة تعطيل أو الأشياء مكسورة جدا';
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
