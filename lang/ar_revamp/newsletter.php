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

$string['account_already_confirmed'] = 'تم تمكين حسابك بالفعل. للمتابعة إلى النشرة الإخبارية ، انقر على {$a->newsletterlink}.';
$string['account_confirmed'] = 'مرحبا بكم في {$a->sitename} ، {$a->fullname}! تم تمكين حسابك {$a->username}. لتعديل تفاصيل حسابك ، انقر على {$a->editlink}. للمتابعة إلى النشرة الإخبارية ، انقر على {$a->newsletterlink}.';
$string['allowguestusersubscriptions'] = 'السماح باشتراك المستخدم الضيف';
$string['allowguestusersubscriptions_help'] = 'تمكين للسماح للمستخدمين الضيوف للاشتراك في النشرات الإخبارية على هذا الموقع. وهذا يتطلب إنشاء حسابات المستخدمين.';
$string['allusers'] = 'المستخدمون (بما في ذلك غير المشتركين):';
$string['already_published'] = 'تم نشر هذا العدد.';
$string['attachments'] = 'مرفقات';
$string['attachments_help'] = 'تحميل الملفات التي تريد تسليمها مع هذه المشكلة كمرفقات.';
$string['attachments_no'] = 'لم يتم تحميل أي مرفقات.';
$string['cohortmanagement'] = 'اشتراك/إلغاء الاشتراك في مجموعات';
$string['cohortsavailable'] = 'مجموعات متاحة';
$string['config_activation_timeout_desc'] = 'حدد عدد الأيام التي ستكون فيها روابط التنشيط المرسلة عن طريق البريد الإلكتروني صالحة.';
$string['config_activation_timeout_label'] = 'وقت انتهاء صلاحية روابط التنشيط';
$string['config_bounce_email'] = 'عنوان البريد الإلكتروني الذي يجب أن يتلقى مستبعد. تأكد, أن هذا العنوان يستخدم فقط للتعامل مع رسائل ترتد.';
$string['config_bounce_enable'] = 'تمكين معالجة الارتداد لوحدة النشرة الإخبارية';
$string['config_bounceinfo'] = 'استخدام معالجة ترتد للنشرة الإخبارية فقط إذا لم تتمكن من تكوين إعدادات ترتد مودل VERP كما هو موضح في الصفحة التالية: https://docs.moodle.org/dev/Email_processing باستخدام أسلوب VERP الموودل لا يمكن استخدامها على كل نظام ومن الصعب جدا الإعداد. هذا هو بديل أسهل ، ولكن يعمل فقط لوحدة النشرة الإخبارية. بعد حفظ الإعدادات اختبارها في {$a}';
$string['config_bounceprocessing'] = 'إعدادات معالجة الارتداد: توفير بيانات تسجيل الدخول إلى علبة البريد لعنوان البريد الارتداد';
$string['config_debug_desc'] = 'حدد هذا المربع لتمكين إخراج التصحيح للمهمة كرون النشرة الإخبارية.';
$string['config_debug_label'] = 'وضع التصحيح كرون';
$string['config_host'] = 'خادم مضيف البريد (على سبيل المثال mail.yourserver.com)';
$string['config_password'] = 'كلمة مرور علبة البريد';
$string['config_port'] = 'المنفذ للوصول إلى صندوق البريد الخاص بك ؛ الافتراضي 143 ، الخيارات الشائعة الأخرى هي 110 (pop3) ، 995 (gmail)';
$string['config_send_notifications_desc'] = 'حدد هذا المربع لتمكين إرسال إشعارات الاشتراك إلى المشتركين.';
$string['config_send_notifications_label'] = 'إرسال الإشعارات';
$string['config_service'] = 'الخدمة للاستخدام (imap أو pop3)';
$string['config_service_option'] = 'خيارات الخدمة (لا شيء ، tls ، notls ، ssl)';
$string['config_username'] = 'اسم مستخدم علبة البريد';
$string['create_new_issue'] = 'إنشاء مشكلة جديدة';
$string['default_stylesheet'] = 'ورقة الأنماط الافتراضية';
$string['delete_all_subscriptions'] = 'حذف كافة الاشتراكات';
$string['delete_issue'] = 'حذف هذه المشكلة';
$string['delete_issue_question'] = 'هل تريد بالتأكيد حذف هذه المشكلة ؟';
$string['delete_subscription_question'] = 'هل تريد بالتأكيد حذف هذا الاشتراك ؟';
$string['edit_issue'] = 'تحرير هذه المشكلة';
$string['edit_issue_title'] = 'تحرير قضية النشرة الإخبارية';
$string['edit_subscription_title'] = 'تعديل الاشتراك';
$string['emailexists'] = 'يوجد بالفعل حساب مستخدم يحتوي على عنوان البريد الإلكتروني هذا. يرجى تسجيل الدخول من أجل الاشتراك في النشرة الإخبارية. إذا نسيت تسجيل الدخول الخاص بك ، استخدم الرابط {$a} في صفحة تسجيل الدخول لاستعادته.';
$string['entries_per_page'] = 'الإدخالات لكل صفحة';
$string['eventissuecreated'] = 'تم إنشاء مشكلة في النشرة الإخبارية';
$string['eventissueviewed'] = 'عدد الرسائل الإخبارية التي تمت مشاهدتها';
$string['eventsubscriptioncreated'] = 'اشتراك جديد في النشرة الإخبارية';
$string['eventsubscriptiondeleted'] = 'تم حذف الاشتراك في النشرة الإخبارية';
$string['eventsubscriptionresubscribed'] = 'إعادة الاشتراك في النشرة الإخبارية';
$string['eventsubscriptionsviewed'] = 'الاشتراكات في النشرة الإخبارية التي تمت مشاهدتها';
$string['eventsubscriptionunsubscribed'] = 'الاشتراك في النشرة الإخبارية غير مشترك';
$string['filteredusers'] = 'المستخدمون الذين تم تصفيتهم:';
$string['groupby'] = 'مشكلات المجموعة حسب:';
$string['guestsubscribe'] = 'اشترك الآن!';
$string['guestsubscriptionsuccess'] = 'تم تسجيل بريدك الإلكتروني بنجاح. من<br /> أجل تفعيل الاشتراك ، يرجى التحقق من البريد الوارد لحساب البريد الخاص بك ({$a}) وانقر على رابط التأكيد';
$string['header_actions'] = 'الإجراءات';
$string['header_content'] = 'محتوى الإصدار';
$string['header_email'] = 'البريد الإلكتروني';
$string['header_health'] = 'الحالة (الوتد)';
$string['header_name'] = 'اسم';
$string['header_publish'] = 'خيارات النشر';
$string['header_publishinfo'] = 'بعد بدء تسليم قضية النشرة الإخبارية ، لن يكون من الممكن تغيير تاريخ النشر بعد الآن';
$string['header_subscriberid'] = 'الاشتراك من قبل';
$string['header_timestatuschanged'] = 'آخر تغيير في الحالة';
$string['header_timesubscribed'] = 'تاريخ الاشتراك';
$string['header_unsubscriberid'] = 'إلغاء الاشتراك من قبل';
$string['health_0'] = 'نشيط';
$string['health_1'] = 'إشكالية';
$string['health_2'] = 'القائمة السوداء';
$string['health_4'] = 'غير مشترك';
$string['issue_htmlcontent'] = 'محتوى HTML';
$string['issue_stylesheet'] = 'ملف ورقة الأنماط لمحتوى HTML';
$string['issue_title'] = 'عنوان المشكلة';
$string['issue_title_help'] = 'اكتب عنوان هذه المشكلة. مطلوب.';
$string['manage_subscriptions'] = 'إدارة الاشتراكات';
$string['mode_group_by_month'] = 'مشكلات المجموعة حسب الشهر';
$string['mode_group_by_week'] = 'أعداد المجموعات حسب اﻷسبوع';
$string['mode_group_by_year'] = 'المسائل المتعلقة بالمجموعات حسب السنة';
$string['modulename'] = 'النشرة الإخبارية';
$string['modulename_help'] = 'وتتيح وحدة الرسائل الإخبارية نشر الرسائل الإخبارية بالبريد الإلكتروني.';
$string['modulenameplural'] = 'النشرات الاخبارية';
$string['newsletter'] = 'النشرة الإخبارية';
$string['newsletter:addinstance'] = 'إضافة رسالة إخبارية';
$string['newsletter:createissue'] = 'إنشاء مشكلة نشرة إخبارية';
$string['newsletter:deleteissue'] = 'حذف مشكلة في نشرة إخبارية';
$string['newsletter:deletesubscription'] = 'حذف الاشتراكات في النشرة الإخبارية';
$string['newsletter:editissue'] = 'تحرير مشكلة في النشرة الإخبارية';
$string['newsletter:editsubscription'] = 'تحرير اشتراكات النشرة الإخبارية';
$string['newsletterintro'] = 'وصف';
$string['newsletter:manageownsubscription'] = 'إدارة بلدي subsctiption إلى النشرة الإخبارية';
$string['newsletter:managesubscriptions'] = 'إدارة الاشتراكات في النشرة الإخبارية';
$string['newslettername'] = 'اسم';
$string['newslettername_help'] = 'هذا هو محتوى تلميح الأدوات المساعدة المرتبطة حقل النشرة الإخبارية. يتم دعم بناء الجملة Markdown.';
$string['newsletter:publishissue'] = 'نشر عدد من الرسائل الإخبارية';
$string['newsletter:readissue'] = 'قراءة عدد النشرة الإخبارية';
$string['newsletter:subscribecohort'] = 'اشترك في النشرة الإخبارية';
$string['newsletter:subscribeuser'] = 'الاشتراك في النشرة الإخبارية';
$string['newsletter:unsubscribecohort'] = 'إلغاء الاشتراك في مجموعة من الرسائل الإخبارية';
$string['newsletter:viewnewsletter'] = 'عرض نسخة إخبارية';
$string['new_user_subscribe_message'] = 'مرحبا {$a->fullname} ، لقد طلبت الاشتراك في النشرة الإخبارية \'RPHT ، @testthistranslatequote .com على الموقع الإلكتروني: تم إنشاء حساب جديد لك: اسم المستخدم: {$a->username} كلمة المرور: {$a->password} يمكنك تغيير تفاصيل الحساب بعد التأكيد. لتأكيد حسابك الجديد ، يرجى الانتقال إلى عنوان الويب هذا: {$a->link} في معظم برامج البريد ، يجب أن يظهر هذا كرابط أزرق يمكنك النقر عليه فقط. إذا كان هذا doesn\'t يعمل ، ثم قطع ولصق العنوان في سطر العنوان في الجزء العلوي من نافذة متصفح الويب الخاص بك. إذا كنت بحاجة إلى مساعدة ، يرجى الاتصال بمسؤول الموقع ، {$a->admin}';
$string['no_issues'] = 'هذه النشرة ليس لديها أي مشاكل حتى الآن.';
$string['page_first'] = 'أول';
$string['page_last'] = 'آخر';
$string['page_next'] = 'التالي';
$string['page_previous'] = 'سابق';
$string['pluginadministration'] = 'إدارة النشرة الإخبارية';
$string['pluginname'] = 'النشرة الإخبارية';
$string['privacy:metadata:newsletter_bounces'] = 'تمثل النشرات الإخبارية التي تلقينا ترتد من الخادم.';
$string['privacy:metadata:newsletter_bounces:issueid'] = 'ما هي الرسالة الإخبارية التي ارتد';
$string['privacy:metadata:newsletter_bounces:statuscode'] = 'رمز حالة تلقينا';
$string['privacy:metadata:newsletter_bounces:timecreated'] = 'الطابع الزمني عندما أنشأنا الإدخال';
$string['privacy:metadata:newsletter_bounces:timereceived'] = 'الطابع الزمني عندما تلقينا ترتد';
$string['privacy:metadata:newsletter_bounces:type'] = 'النوع الذي تلقيناه';
$string['privacy:metadata:newsletter_bounces:userid'] = 'المستخدم الذي أنشأ السجل';
$string['privacy:metadata:newsletter_deliveries'] = 'تمثل النشرات الإخبارية التي أرسلناها للمستخدمين.';
$string['privacy:metadata:newsletter_deliveries:delivered'] = 'التبديل إذا تم تسليمها';
$string['privacy:metadata:newsletter_deliveries:issueid'] = 'معرف المشكلة التي أرسلناها';
$string['privacy:metadata:newsletter_deliveries:newsletterid'] = 'معرف الرسالة الإخبارية التي أرسلناها';
$string['privacy:metadata:newsletter_deliveries:userid'] = 'المستخدم الذي تلقى النشرة الإخبارية';
$string['privacy:metadata:newsletter_subscriptions'] = 'تمثيل اشتراك في النشرة الإخبارية.';
$string['privacy:metadata:newsletter_subscriptions:health'] = 'صحة الاشتراك لتخزين إذا تم العثور على أخطاء';
$string['privacy:metadata:newsletter_subscriptions:newsletterid'] = 'معرف النشرة الإخبارية المشتركة';
$string['privacy:metadata:newsletter_subscriptions:sentnewsletters'] = 'عدد الرسائل الإخبارية المرسلة بالفعل';
$string['privacy:metadata:newsletter_subscriptions:subscriberid'] = 'معرف المستخدم الذي اشترك';
$string['privacy:metadata:newsletter_subscriptions:timestatuschanged'] = 'الطابع الزمني للتغيير الأخير';
$string['privacy:metadata:newsletter_subscriptions:timesubscribed'] = 'الطابع الزمني عند الاشتراك';
$string['privacy:metadata:newsletter_subscriptions:unsubscriberid'] = 'معرف المستخدم الذي إلغاء الاشتراك';
$string['privacy:metadata:newsletter_subscriptions:userid'] = 'المستخدم الذي أنشأ السجل';
$string['process_bounces'] = 'معالجة رسائل البريد الإلكتروني المرتدة';
$string['publish_in'] = 'سيتم نشرها في {$a->days} يوما ، {$a->hours} ساعة ، 2 دقيقة ، 2 ثانية.';
$string['publishon'] = 'نشر على';
$string['readonline'] = 'عرض إصدار الويب';
$string['resubscribe'] = 'تأكيد إعادة الاشتراك';
$string['resubscribe_btn'] = 'أكد';
$string['resubscribe_text'] = 'تم إلغاء اشتراكك في هذه النشرة الإخبارية. هل تريد إعادة التسجيل ؟';
$string['resubscriptionsuccess'] = 'تم إعادة اشتراكك بنجاح.';
$string['send_newsletter'] = 'إرسال النشرة الإخبارية';
$string['stylesheets'] = 'تحميل أوراق أنماط النشرة الإخبارية';
$string['stylesheets_help'] = 'تحميل ملفات CSS التي ستكون بمثابة أوراق أنماط لهذه القضايا newsletter\'s. يمكنك تحميل أكثر من واحد ، ويمكنك تحديدها عند إنشاء مشكلة جديدة. هذا الحقل اختياري ، حيث أن الوحدة تأتي مع ملف ورقة أنماط واحد على الأقل خارج الصندوق.';
$string['sub_mode_forced'] = 'مجبر';
$string['sub_mode_opt_in'] = 'اختيار';
$string['sub_mode_opt_out'] = 'إلغاء الاشتراك';
$string['subscribe'] = 'اشترك';
$string['subscribedusers'] = 'المستخدمين المشتركين';
$string['subscribedusersmatching'] = 'مطابقة المستخدمين المشتركين ({$a})';
$string['subscribe_question'] = 'هل ترغب في الاشتراك في النشرة الإخبارية “{$a->name}” باستخدام عنوان البريد الإلكتروني "{$a->email} “؟';
$string['subscribercandidates'] = 'المشتركون المحتملون';
$string['subscribercandidatesmatching'] = 'مطابقة المستخدمين ل ({$a})';
$string['subscription_mode'] = 'وضع الاشتراك';
$string['subscription_mode_help'] = 'حدد ما إذا كان المستخدمون المسجلين مشتركين في هذه النشرة الإخبارية تلقائيًا (إلغاء الاشتراك) أو يجب عليهم الاشتراك يدويًا (إلغاء الاشتراك). تحذير! إلغاء الاشتراك تلقائيا الاشتراك جميع المستخدمين المسجلين!';
$string['toc'] = 'حدد كيفية إنشاء جدول المحتوى تلقائيًا';
$string['toc_header'] = 'جدول المحتويات';
$string['toc_help'] = 'هذا هو عدد المستويات الرئيسية التي يجب تضمينها. مثال: لديك مشكلة في النشرة الإخبارية مع ثلاثة مستويات عناوين مختلفة (h1 ، h2 ، h3). ثم يمكنك اختيار استخدام العناوين الرئيسية الأكثر أهمية لجدول المحتوى فقط. ثم اخترت تحديد مستوى عنوان واحد فقط. إذا كنت ترغب أيضًا في إضافة h2 في جدول المحتوى ، فاختر مستويين.';
$string['toc_no'] = 'عدم إنشاء جدول محتوى تلقائي';
$string['toc_yes'] = 'استخدام مستوى (مستويات) عنوان {$a}';
$string['unsubscribe'] = 'إلغاء الاشتراك';
$string['unsubscribedinfo'] = 'تم إلغاء اشتراك المستخدمين الذين تم وضع علامة عليهم (!)';
$string['unsubscribe_link_text'] = 'انقر هنا لإلغاء الاشتراك';
$string['unsubscribe_mail_subj'] = 'تم إلغاء اشتراكك في النشرة الإخبارية بنجاح';
$string['unsubscribe_mail_text'] = '<p> عزيزي {$a->firstname} {$a->lastname} ، <br> تم إلغاء اشتراكك بنجاح من النشرة الإخبارية. إذا فعلت هذا عن قصد ، لا يوجد شيء أكثر للقيام به. إذا قمت بإلغاء الاشتراك عن طريق الخطأ ، يمكنك إعادة التسجيل الآن تحت الرابط التالي:</p><br> {$a->newsletterurl}';
$string['unsubscribe_nounsub'] = 'الموزع';
$string['unsubscribe_nounsub_text'] = 'Don\'t إرسال رابط إلغاء الاشتراك.';
$string['unsubscribe_question'] = 'هل ترغب في إلغاء الاشتراك في عنوان البريد الإلكتروني الخاص بك “{$a->email}” من النشرة الإخبارية "{$a->name} “؟';
$string['unsubscription_succesful'] = 'تمت إزالة البريد الإلكتروني الخاص بك “{$a->email}” بنجاح من النشرة الإخبارية التالية: "{$a->name} “.';
$string['welcomemessage'] = 'رسالة ترحيبية';
$string['welcomemessageguestuser'] = 'مستخدم ضيف رسالة ترحيب';
$string['welcomemessageguestuser_help'] = 'سيتم عرض هذا النص لمستخدم جديد بعد أن كان قد سجل بنجاح كمستخدم لرسالة إخبارية.';
$string['welcomemessage_help'] = 'سيتم تقديم هذا النص إلى المستخدم بعد أن كان قد سجل بنجاح في النشرة الإخبارية.';
$string['welcomeredirect'] = 'سيتم إعادة توجيهك إلى صفحة تسجيل الدخول قريبا.';
$string['welcometonewsletter'] = 'مرحبا بكم في النشرة الإخبارية';
$string['welcometonewsletter_guestsubscription'] = 'مرحبا بكم في النشرة الإخبارية! <br />يمكنك إلغاء الاشتراك في أي وقت من خلال النقر على زر إلغاء الاشتراك بعد تسجيل الدخول أو على رابط إلغاء الاشتراك في كل إصدار النشرة الإخبارية.';

// Text not changed
