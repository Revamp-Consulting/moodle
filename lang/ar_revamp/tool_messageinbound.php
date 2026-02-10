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

$string['classname'] = 'اسم الفئة';
$string['component'] = 'عنصر';
$string['configmessageinboundhost'] = 'عنوان الخادم الذي يجب على Moodle التحقق من البريد مقابل. لتحديد منفذ غير افتراضي ، استخدم [server]: [port] ، على سبيل المثال mail.example.com: 587. إذا تم تحديد منفذ isn\'t ، سيتم استخدام المنفذ الافتراضي لنوع خادم البريد.';
$string['defaultexpiration'] = 'فترة انتهاء صلاحية العنوان الافتراضية';
$string['defaultexpiration_help'] = 'عندما يتم إنشاء عنوان بريد إلكتروني بواسطة المعالج ، يمكن تعيينه لينتهي صلاحيته تلقائيًا بعد فترة من الزمن ، بحيث لا يمكن استخدامه بعد الآن. من المستحسن تحديد فترة انتهاء الصلاحية.';
$string['description'] = 'وصف';
$string['domain'] = 'نطاق البريد الإلكتروني';
$string['edit'] = 'تعديل';
$string['edithandler'] = 'تحرير إعدادات معالج {$a}';
$string['editinghandler'] = 'التحرير {$a}';
$string['enabled'] = 'ممكّن';
$string['fixedenabled_help'] = 'لا يمكنك تغيير حالة هذا المعالج. قد يكون هذا لأن المعالج مطلوب من قبل معالجات أخرى.';
$string['fixedvalidateaddress'] = 'التحقق من صحة عنوان المرسل';
$string['fixedvalidateaddress_help'] = 'لا يمكنك تغيير التحقق من صحة العنوان لهذا المعالج. قد يكون هذا لأن المعالج يتطلب إعداد معين.';
$string['handlerdisabled'] = 'تم تعطيل معالج البريد الإلكتروني الذي حاولت الاتصال به. غير قادر على معالجة الرسالة في الوقت الحالي.';
$string['incomingmailconfiguration'] = 'تكوين البريد الوارد';
$string['incomingmailserversettings'] = 'إعدادات خادم البريد الوارد';
$string['incomingmailserversettings_desc'] = 'Moodle قادر على الاتصال بخوادم IMAP التي تم تكوينها بشكل مناسب. يمكنك تحديد الإعدادات المستخدمة للاتصال بخادم IMAP هنا.';
$string['invalidrecipientdescription'] = 'تعذر مصادقة الرسالة “{$a->subject}” ، حيث تم إرسالها من عنوان بريد إلكتروني مختلف عنه في ملف تعريف المستخدم الخاص بك. لكي تتم مصادقة الرسالة ، تحتاج إلى الرد على هذه الرسالة.';
$string['invalidrecipientdescriptionhtml'] = 'تعذر مصادقة الرسالة “{$a->subject}” ، حيث تم إرسالها من عنوان بريد إلكتروني مختلف عنه في ملف تعريف المستخدم الخاص بك. لكي تتم مصادقة الرسالة ، تحتاج إلى الرد على هذه الرسالة.';
$string['invalidrecipientfinal'] = 'تعذر مصادقة الرسالة “{$a->subject}”. يرجى التحقق من أنك ترسل رسالتك من نفس عنوان البريد الإلكتروني كما في ملفك الشخصي.';
$string['invalid_recipient_handler'] = 'إذا تم تلقي رسالة صالحة ولكن لا يمكن مصادقة المرسل ، يتم تخزين الرسالة على خادم البريد الإلكتروني ويتم الاتصال بالمستخدم باستخدام عنوان البريد الإلكتروني في ملف تعريف المستخدم الخاص به. يتم إعطاء المستخدم فرصة للرد لتأكيد صحة الرسالة الأصلية. يعالج هذا المعالج تلك الردود. لا يمكن تعطيل التحقق من المرسل من هذا المعالج لأن المستخدم قد يرد من عنوان بريد إلكتروني غير صحيح إذا كان تكوين عميل البريد الإلكتروني الخاص بهم غير صحيح.';
$string['invalid_recipient_handler_name'] = 'معالج المرسل غير صالح';
$string['mailbox'] = 'اسم علبة البريد';
$string['mailboxconfiguration'] = 'تكوين علبة البريد';
$string['mailboxdescription'] = '[صندوق البريد] + العنوان الفرعي @ [المجال]';
$string['mailsettings'] = 'إعدادات البريد';
$string['message_handlers'] = 'معالجات الرسائل';
$string['messageinbound'] = 'رسالة واردة';
$string['messageinboundenabled'] = 'تمكين معالجة البريد الوارد';
$string['messageinboundenabled_desc'] = 'يجب تمكين معالجة البريد الوارد حتى يتم إرسال الرسائل مع المعلومات المناسبة.';
$string['messageinboundgeneralconfiguration'] = 'التكوين العام';
$string['messageinboundgeneralconfiguration_desc'] = 'تتيح لك معالجة الرسائل الواردة تلقي ومعالجة البريد الإلكتروني داخل Moodle. يحتوي هذا على تطبيقات مثل إرسال ردود البريد الإلكتروني إلى مشاركات المنتدى أو إضافة ملفات إلى ملفاتي user\'s.';
$string['messageinboundhost'] = 'ملقم البريد الوارد';
$string['messageinboundhostpass'] = 'كلمة السر';
$string['messageinboundhostpass_desc'] = 'هذه هي كلمة المرور التي سيقدمها مزود الخدمة لتسجيل الدخول إلى حساب البريد الإلكتروني الخاص بك.';
$string['messageinboundhostssl'] = 'استخدام SSL';
$string['messageinboundhostssl_desc'] = 'تدعم بعض خوادم البريد مستوى إضافي من الأمان عن طريق تشفير الاتصال بين Moodle والخادم الخاص بك. نوصي باستخدام تشفير SSL هذا إذا كان الخادم يدعم ذلك.';
$string['messageinboundhosttype'] = 'نوع الخادم';
$string['messageinboundhostuser'] = 'اسم المستخدم';
$string['messageinboundhostuser_desc'] = 'هذا هو اسم المستخدم الذي سيقدمه مزود الخدمة الخاص بك لتسجيل الدخول إلى حساب البريد الإلكتروني الخاص بك.';
$string['messageinboundmailboxconfiguration_desc'] = 'عندما يتم إرسال الرسائل ، فإنها تتناسب مع عنوان التنسيق + data@example.com. لإنشاء عناوين موثوق بها من Moodle ، يرجى تحديد العنوان الذي تستخدمه عادة قبل علامة @ ، والنطاق بعد علامة @ بشكل منفصل. على سبيل المثال ، اسم علبة البريد في المثال سيكون “عنوان” ، وسيكون مجال البريد الإلكتروني “example.com”. يجب عليك استخدام حساب بريد إلكتروني مخصص لهذا الغرض.';
$string['messageprocessingerror'] = 'لقد أرسلت مؤخرًا بريدًا إلكترونيًا “{$a->subject}” ولكن للأسف لا يمكن معالجته. وترد أدناه تفاصيل الخطأ. {$a->error}';
$string['messageprocessingerrorhtml'] = '<p>لقد أرسلت مؤخرًا بريدًا إلكترونيًا “{$a->subject}” ولكن للأسف لا يمكن معالجته. </p> <p>وترد أدناه تفاصيل الخطأ. </p> <p>{$a->error}</p>';
$string['messageprocessingfailed'] = 'تعذر معالجة البريد الإلكتروني “{$a->subject}”. الخطأ هو كما يلي: "{$a->message} “.';
$string['messageprocessingfailedunknown'] = 'تعذر معالجة البريد الإلكتروني “{$a->subject}”. اتصل بالمسؤول للحصول على مزيد من المعلومات.';
$string['messageprocessingsuccess'] = '{$a->plain} إذا كنت لا ترغب في تلقي هذه الإخطارات في المستقبل ، يمكنك تعديل تفضيلات الرسائل الشخصية الخاصة بك عن طريق فتح {$a->messagepreferencesurl} في متصفحك.';
$string['messageprocessingsuccesshtml'] = '{$a->html} <p>إذا كنت لا ترغب في تلقي هذه الإخطارات في المستقبل ، يمكنك <a href="{$a->messagepreferencesurl}">تعديل تفضيلات الرسائل الشخصية الخاصة بك</a>. </p>';
$string['messageprovider:invalidrecipienthandler'] = 'رسالة لتأكيد أن رسالة واردة جاءت منك';
$string['messageprovider:messageprocessingerror'] = 'تحذير عند تعذر معالجة رسالة واردة';
$string['messageprovider:messageprocessingsuccess'] = 'تأكيد أن الرسالة تمت معالجتها بنجاح';
$string['name'] = 'اسم';
$string['noencryption'] = 'إيقاف - لا تشفير';
$string['noexpiry'] = 'لا تنتهي الصلاحية';
$string['oldmessagenotfound'] = 'لقد حاولت مصادقة رسالة يدويًا ، ولكن تعذر العثور على الرسالة. قد يكون ذلك بسبب معالجتها بالفعل ، أو بسبب انتهاء صلاحية الرسالة.';
$string['oneday'] = 'يوم واحد';
$string['onehour'] = 'ساعة واحدة';
$string['oneweek'] = 'أسبوع واحد';
$string['oneyear'] = 'سنة واحدة';
$string['pluginname'] = 'تكوين الرسالة الواردة';
$string['privacy:metadata:coreuserkey'] = 'User\'s مفاتيح للتحقق من صحة البريد الإلكتروني المستلم';
$string['privacy:metadata:messagelist'] = 'قائمة بمعرفات الرسائل التي فشلت في التحقق من صحتها وتتطلب المزيد من التفويض';
$string['privacy:metadata:messagelist:address'] = 'العنوان الذي تم فيه إرسال البريد الإلكتروني';
$string['privacy:metadata:messagelist:messageid'] = 'معرف الرسالة';
$string['privacy:metadata:messagelist:timecreated'] = 'الوقت الذي تم فيه تسجيل';
$string['privacy:metadata:messagelist:userid'] = 'معرف المستخدم الذي يحتاج إلى الموافقة على الرسالة';
$string['replysubjectprefix'] = 'إعادة:';
$string['requirevalidation'] = 'التحقق من صحة عنوان المرسل';
$string['ssl'] = 'SSL (إصدار SSL للكشف التلقائي)';
$string['sslv2'] = 'SSLv2 (فرض إصدار SSL 2)';
$string['sslv3'] = 'SSLv2 (فرض إصدار SSL 3)';
$string['taskcleanup'] = 'تنظيف البريد الإلكتروني الوارد غير المتحقق منه';
$string['taskpickup'] = 'استلام البريد الإلكتروني الوارد';
$string['tls'] = 'TLS (TLS) ؛ بدأ عبر التفاوض على مستوى البروتوكول عبر قناة غير مشفرة ؛ الطريقة الموصى بها لبدء اتصال آمن)';
$string['tlsv1'] = 'TLSv1 (TLS الإصدار المباشر 1.x اتصال إلى الخادم)';
$string['validateaddress'] = 'التحقق من صحة عنوان البريد الإلكتروني للمرسل';
$string['validateaddress_help'] = 'عندما يتم تلقي رسالة من مستخدم ، يحاول Moodle التحقق من صحة الرسالة عن طريق مقارنة عنوان البريد الإلكتروني للمرسل مع عنوان البريد الإلكتروني في ملف تعريف المستخدم الخاص بهم. إذا لم يتطابق المرسل ، فسيتم إرسال إشعار للمستخدم لتأكيد أنه أرسل بالفعل البريد الإلكتروني. إذا تم تعطيل هذا الإعداد ، فلن يتم تحديد عنوان البريد الإلكتروني للمرسل على الإطلاق.';
