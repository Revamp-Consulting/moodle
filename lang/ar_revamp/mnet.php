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

$string['aboutyourhost'] = 'حول خادمك';
$string['accesslevel'] = 'مستوى الوصول';
$string['addhost'] = 'إضافة مستضيف';
$string['addnewhost'] = 'إضافة مضيف جديد';
$string['addtoacl'] = 'إضافة إلى التحكم في الوصول';
$string['allhosts'] = 'جميع المضيفين';
$string['allhosts_no_options'] = 'لا تتوفر خيارات عند عرض مضيف متعددة';
$string['allow'] = 'السمح';
$string['applicationtype'] = 'نوع الطلب';
$string['authfail_nosessionexists'] = 'فشل التفويض: جلسة mnet غير موجودة.';
$string['authfail_sessiontimedout'] = 'فشل التفويض: انتهت مهلة جلسة mnet.';
$string['authfail_usermismatch'] = 'فشل التفويض: المستخدم غير مطابق.';
$string['authmnetdisabled'] = 'تم <strong>تعطيل</strong>المكون الإضافي مصادقة MNet.';
$string['badcert'] = 'هذه ليست شهادة صالحة.';
$string['certdetails'] = 'تفاصيل الشهادة';
$string['configmnet'] = 'MNet يسمح الاتصال من هذا الملقم مع خوادم أو خدمات أخرى.';
$string['couldnotgetcert'] = 'لم يتم العثور على شهادة في <br />{$a}. قد يكون المضيف لأسفل أو تم تكوينه بشكل غير صحيح .<br />';
$string['couldnotmatchcert'] = 'لا يتطابق هذا مع الشهادة المنشورة حاليًا بواسطة خادم الويب.';
$string['courses'] = 'مقررات دراسية';
$string['courseson'] = 'مقررات دراسية في';
$string['currentkey'] = 'المفتاح العمومي الحالي';
$string['current_transport'] = 'النقل الحالي';
$string['databaseerror'] = 'تعذر كتابة التفاصيل إلى قاعدة البيانات.';
$string['deleteaserver'] = 'حذف ملقم';
$string['deletedhostinfo'] = 'تم حذف هذا المضيف. إذا كنت ترغب في إلغاء حذفه ، قم بتبديل الحالة المحذوفة مرة أخرى إلى \'NoRPHTQ @testthistranslatequote .com.';
$string['deletedhosts'] = 'المضيفات المحذوفة: {$a}';
$string['deletehost'] = 'حذف المضيف';
$string['deletekeycheck'] = 'هل أنت متأكد تمامًا من رغبتك في حذف هذا المفتاح ؟';
$string['deleteoutoftime'] = 'انتهت صلاحية إطار 60 ثانية لحذف هذا المفتاح. الرجاء البدء مرة أخرى.';
$string['deleteuserrecord'] = 'SSO ACL: حذف سجل للمستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com من.';
$string['deletewrongkeyvalue'] = 'حدث خطأ. إذا لم تكن تحاول حذف مفتاح SSL الخاص بك server\'s ، فمن الممكن أنك تعرضت لهجوم ضار. ولم يتخذ أي إجراء.';
$string['deny'] = 'أرفض';
$string['description'] = 'وصف';
$string['duplicate_usernames'] = 'فشلنا في إنشاء فهرس على الأعمدة “mnethostid” و “اسم المستخدم” في جدول المستخدم الخاص بك. يمكن أن يحدث<br />هذا عندما يكون لديك <a href="{$a}" target="_blank">أسماء مستخدمين مكررة في جدول المستخدم الخاص بك</a>. يجب أن تستمر عملية الترقية بنجاح .<br /> انقر على الرابط أعلاه ، وستظهر تعليمات حول إصلاح هذه المشكلة في نافذة جديدة. يمكنك حضور ذلك في نهاية الترقية. <br />';
$string['enabled_for_all'] = '(تم تمكين هذه الخدمة لجميع المضيفين).';
$string['enterausername'] = 'الرجاء إدخال اسم مستخدم ، أو قائمة بأسماء المستخدمين مفصولة بفواصل.';
$string['error7020'] = 'يحدث هذا الخطأ عادة إذا قام الموقع البعيد بإنشاء سجل لك مع wwwroot خاطئ ، على سبيل المثال ، http://yoursite.com بدلاً من http://www.yoursite.com. يجب عليك الاتصال بمسؤول الموقع البعيد مع wwwroot الخاص بك (كما هو محدد في config.php) يطلب منها تحديث سجلها لمضيفك.';
$string['error7022'] = 'تم تشفير الرسالة التي أرسلتها إلى الموقع البعيد بشكل صحيح ، ولكن لم يتم توقيعها. هذا غير متوقع للغاية ؛ ربما يجب عليك تقديم خطأ في حالة حدوث ذلك (إعطاء أكبر قدر ممكن من المعلومات حول إصدارات التطبيقات المعنية وما إلى ذلك).';
$string['error7023'] = 'حاول الموقع البعيد فك تشفير رسالتك مع جميع المفاتيح المسجلة لموقع الويب الخاص بك. لقد فشلوا جميعا. قد تتمكن من إصلاح هذه المشكلة عن طريق إعادة المفتاح يدوياً مع الموقع البعيد. ومن غير المرجح أن يحدث ذلك ما لم يكن you\'ve خارج الاتصال مع الموقع البعيد لبضعة أشهر.';
$string['error7024'] = 'إرسال رسالة غير مشفرة إلى الموقع البعيد ، ولكن الموقع البعيد doesn\'t يقبل الاتصال غير المشفر من موقعك. هذا غير متوقع للغاية ؛ ربما يجب عليك تقديم خطأ في حالة حدوث ذلك (إعطاء أكبر قدر ممكن من المعلومات حول إصدارات التطبيقات المعنية ، إلخ.';
$string['error7026'] = 'يختلف المفتاح الذي تم توقيع رسالتك به عن المفتاح الذي يحتوي عليه المضيف البعيد في ملف الخادم الخاص بك. علاوة على ذلك ، حاول المضيف البعيد جلب المفتاح الحالي وفشل في القيام بذلك. الرجاء إعادة المفتاح يدويًا باستخدام المضيف البعيد والمحاولة مرة أخرى.';
$string['error709'] = 'فشل الموقع البعيد في الحصول على مفتاح SSL منك.';
$string['eventaccesscontrolcreated'] = 'تم إنشاء التحكم بالوصول';
$string['eventaccesscontrolupdated'] = 'تحديث التحكم في الوصول';
$string['expired'] = 'ستنتهي صلاحية هذا المفتاح في';
$string['expires'] = 'صالح حتى';
$string['expireyourkey'] = 'أحذف هذا المفتاح';
$string['expireyourkeyexplain'] = 'تقوم Moodle بتبديل مفاتيحك تلقائيًا كل 28 يومًا (افتراضيًا) ولكن لديك خيار انتهاء صلاحية هذا المفتاح <em>يدويًا</em> في أي وقت. سيكون هذا مفيدًا فقط إذا كنت تعتقد أن هذا المفتاح قد تم اختراقه. سيتم إنشاء بديل على الفور تلقائيا. <br />سيؤدي حذف هذا المفتاح إلى جعل من المستحيل على التطبيقات الأخرى التواصل معك ، حتى تتصل بكل مسؤول يدويًا وتزويدهم بمفتاحك الجديد.';
$string['exportfields'] = 'حقول للتصدير';
$string['failedaclwrite'] = 'فشل الكتابة إلى قائمة التحكم بالوصول MNet للمستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com.';
$string['findlogin'] = 'البحث عن تسجيل الدخول';
$string['forbidden-function'] = 'لم يتم تمكين هذه الوظيفة لـ RPC.';
$string['forbidden-transport'] = 'طريقة النقل التي تحاول استخدامها غير مسموح بها.';
$string['forcesavechanges'] = 'فرض حفظ التغييرات';
$string['helpnetworksettings'] = 'تكوين اتصال MNet';
$string['hidelocal'] = 'إخفاء المستخدمين المحليين';
$string['hideremote'] = 'إخفاء المستخدمين البعيدين';
$string['host'] = 'مستضيف';
$string['hostcoursenotfound'] = 'لم يتم العثور على المضيف أو الدورة التدريبية';
$string['hostdeleted'] = 'تم حذف مستضيف';
$string['hostexists'] = 'يوجد بالفعل سجل لمضيف باسم المضيف هذا (قد يتم حذفه). <a href="{$a}">انقر هنا</a> لتحرير هذا السجل.';
$string['hostlist'] = 'قائمة المضيفين المتصلة بالشبكة';
$string['hostname'] = 'اسم المستضيف';
$string['hostnamehelp'] = 'اسم النطاق المؤهل بالكامل للمضيف البعيد ، على سبيل المثال www.example.com';
$string['hostnotconfiguredforsso'] = 'لم يتم تكوين هذا الملقم لتسجيل الدخول عن بعد.';
$string['hostsettings'] = 'عدادات مستضيف';
$string['http_self_signed_help'] = 'السماح بالاتصالات باستخدام شهادة SSL DIY موقعة ذاتيًا على المضيف البعيد.';
$string['https_self_signed_help'] = 'السماح الاتصالات باستخدام SSL DIY الموقعة ذاتيا في PHP على المضيف البعيد عبر http.';
$string['https_verified_help'] = 'السماح بالاتصالات باستخدام شهادة SSL تم التحقق منها على المضيف البعيد.';
$string['http_verified_help'] = 'السماح للاتصالات باستخدام شهادة SSL التحقق منها في PHP على المضيف البعيد ، ولكن عبر http (وليس https).';
$string['id'] = 'هو';
$string['idhelp'] = 'يتم تعيين هذه القيمة تلقائيًا ولا يمكن تغييرها';
$string['importfields'] = 'الحقول التي يجب استيرادها';
$string['inspect'] = 'فحص';
$string['installnosuchfunction'] = 'خطأ في الترميز! شيء يحاول تثبيت وظيفة mnet xmlrpc ({$a->method}) من ملف ({$a->file}) ويتم العثور عليه!';
$string['installnosuchmethod'] = 'خطأ في الترميز! شيء ما يحاول تثبيت طريقة mnet xmlrpc ({$a->method}) على فئة ({$a->class}) ويمكن العثور عليها!';
$string['installreflectionclasserror'] = 'خطأ في الترميز! فشل الاستبطان MNet للطريقة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com في الفئة. رسالة الخطأ الأصلية ، في حال أنها تساعد ، هي: \'RPHT 3@testthistranslate.comRPHTQ @testthistranslatequote .com';
$string['installreflectionfunctionerror'] = 'خطأ في الترميز! فشل الاستبطان MNet لوظيفة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com في الملف. رسالة الخطأ الأصلية ، في حال أنها تساعد ، هي: \'RPHT 3@testthistranslate.comRPHTQ @testthistranslatequote .com';
$string['invalidaccessparam'] = 'معلمة وصول غير صالحة.';
$string['invalidactionparam'] = 'معلمة إجراء غير صالحة.';
$string['invalidhost'] = 'يجب توفير معرف مضيف صالح';
$string['invalidpubkey'] = 'المفتاح ليس مفتاح SSL صالح. ({$a})';
$string['invalidurl'] = 'معلمة URL غير صالحة.';
$string['ipaddress'] = 'عنوان IP';
$string['is_in_range'] = 'يمثل عنوان IP <code>{$a}</code> مضيف موثوق صالح.';
$string['ispublished'] = 'قام {$a} بتمكين هذه الخدمة لك.';
$string['issubscribed'] = '{$a} الاشتراك في هذه الخدمة على المضيف الخاص بك.';
$string['keydeleted'] = 'تم حذف المفتاح الخاص بك واستبداله بنجاح.';
$string['keymismatch'] = 'يختلف المفتاح العمومي الذي تحتفظ به لهذا المضيف عن المفتاح العمومي الذي ينشره حاليًا. المفتاح المنشور حاليًا هو:';
$string['last_connect_time'] = 'آخر وقت اتصال';
$string['last_connect_time_help'] = 'آخر مرة قمت فيها بالاتصال بهذا المضيف.';
$string['last_transport_help'] = 'النقل الذي استخدمته لآخر اتصال بهذا المضيف.';
$string['leavedefault'] = 'استخدم الإعدادات الافتراضية بدلاً من ذلك';
$string['listservices'] = 'قائمة الخدمات';
$string['loginlinkmnetuser'] = '<br />إذا كنت مستخدم بعيد MNet ويمكن <a href="{$a}">تأكيد عنوان البريد الإلكتروني الخاص بك هنا</a>، يمكنك إعادة توجيهك إلى صفحة تسجيل الدخول الخاصة بك. <br />';
$string['logs'] = 'سجلات';
$string['managemnetpeers'] = 'إدارة الأقران';
$string['method'] = 'طريقة';
$string['methodhelp'] = 'طريقة مساعدة ل {$a}';
$string['methodsavailableonhost'] = 'الأساليب المتاحة على العنوان التالي: {$a}';
$string['methodsavailableonhostinservice'] = 'الطرق المتاحة لـ {$a->service} على {$a->host}';
$string['methodsignature'] = 'توقيع الطريقة لـ {$a}';
$string['mnet'] = 'شبكة مودل';
$string['mnet_concatenate_strings'] = 'قم بتسلسل (حتى) 3 سلاسل وإرجاع النتيجة';
$string['mnetdisabled'] = 'تم <strong>تعطيل</strong>MNet.';
$string['mnetidprovider'] = 'موفر معرف MNet';
$string['mnetidproviderdesc'] = 'يمكنك استخدام هذا المرفق لاسترداد رابط يمكنك تسجيل الدخول إليه ، إذا كان بإمكانك توفير عنوان البريد الإلكتروني الصحيح لمطابقة اسم المستخدم الذي حاولت من قبل تسجيل الدخول به.';
$string['mnetidprovidermsg'] = 'يجب أن تكون قادرا على تسجيل الدخول في مزود {$a} الخاص بك.';
$string['mnetidprovidernotfound'] = 'عذرا ، ولكن لم يتم العثور على مزيد من المعلومات.';
$string['mnetpeers'] = 'أقرانهم';
$string['mnetservices'] = 'خدمات';
$string['mnet_session_prohibited'] = 'لا يسمح للمستخدمين من الخادم المنزلي الخاص بك حالياً بالتجوال إلى {$a}.';
$string['mnetsettings'] = 'إعدادات شبمة مودل';
$string['moodle_home_help'] = 'المسار إلى الصفحة الرئيسية لتطبيق MNet على المضيف البعيد ، على سبيل المثل/moodle/.';
$string['name'] = 'اسم';
$string['net'] = 'شبكة';
$string['networksettings'] = 'إعدادات الشبكة';
$string['never'] = 'ابداَ';
$string['noaclentries'] = 'لا توجد إدخالات في قائمة التحكم بالوصول SSO';
$string['noaddressforhost'] = 'عذرا ، ولكن هذا المضيف ({$a}) لا يمكن حلها!';
$string['nocurl'] = 'لم يتم تثبيت مكتبة cURL PHP';
$string['nolocaluser'] = 'لا يوجد سجل محلي للمستخدم البعيد ، ولا يمكن إنشاؤه ، حيث لن يقوم هذا المضيف بإنشاء مستخدمين تلقائيًا. يرجى الاتصال بالمسؤول الخاص بك!';
$string['nomodifyacl'] = 'غير مسموح لك بتعديل قائمة التحكم بالوصول MNet.';
$string['nonmatchingcert'] = 'موضوع الشهادة: <br /><em>{$a->subject} <br /></em>لا يتطابق مع المضيف الذي جاء منه: <br /><em>{$a->host}</em>.';
$string['nopubkey'] = 'كانت هناك مشكلة في استرداد المفتاح العمومي. <br />ربما المضيف لا يسمح MNet أو المفتاح غير صالح.';
$string['nosite'] = 'تعذر العثور على دورة على مستوى الموقع';
$string['nosuchfile'] = 'الملف/الوظيفة {$a} غير موجود.';
$string['nosuchfunction'] = 'غير قادر على تحديد موقع الوظيفة أو الوظيفة المحظورة لـ RPC.';
$string['nosuchmodule'] = 'تمت معالجة الدالة بشكل غير صحيح وتعتعذر تحديد مكانها. يرجى استخدام صيغة modulename/lib/functionname الشكل.';
$string['nosuchpublickey'] = 'تعذر الحصول على المفتاح العمومي للتحقق من التوقيع.';
$string['nosuchservice'] = 'لا يتم تشغيل خدمة RPC على هذا المضيف.';
$string['nosuchtransport'] = 'لا يوجد نقل بهذا المعرف.';
$string['notBASE64'] = 'هذه السلسلة ليست بتنسيق base64 المشفر. لا يمكن أن تكون مفتاحًا صالحًا.';
$string['notenoughidpinfo'] = 'مزود الهوية الخاص بك لا يعطينا معلومات كافية لإنشاء أو تحديث حسابك محليا. آسف!';
$string['not_in_range'] = 'عنوان IP <code>{$a}</code> لا يمثل مضيف موثوق صالح.';
$string['notinxmlrpcserver'] = 'محاولة الوصول إلى العميل البعيد MNet ، وليس أثناء تنفيذ خادم XMLRPC';
$string['notmoodleapplication'] = 'تحذير: هذا ليس تطبيق مودل ، لذلك قد لا تعمل بعض طرق التفتيش بشكل صحيح.';
$string['notPEM'] = 'هذا المفتاح ليس بتنسيق PEM. لن يعمل.';
$string['notpermittedtojump'] = 'ليس لديك الإذن لبدء جلسة عمل بعيدة من ملقم Moodle هذا.';
$string['notpermittedtojumpas'] = 'يمكنك can\'t بدء جلسة عمل عن بعد أثناء تسجيل الدخول كمستخدم آخر.';
$string['notpermittedtoland'] = 'ليس لديك الإذن لبدء جلسة عمل عن بعد.';
$string['off'] = 'إيقاف';
$string['on'] = 'على';
$string['options'] = 'خيارات';
$string['peerprofilefielddesc'] = 'هنا يمكنك تجاوز الإعدادات العمومية التي حقول الملف الشخصي لإرسال واستيراد عند إنشاء مستخدمين جدد';
$string['permittedtransports'] = 'وسائل النقل المسموح بها';
$string['phperror'] = 'منع خطأ PHP داخلي من تلبية طلبك.';
$string['position'] = 'موقف';
$string['postrequired'] = 'تتطلب وظيفة الحذف طلب POST.';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي MNet بتخزين أي بيانات شخصية.';
$string['profileexportfields'] = 'الحقول التي تريد إرسالها';
$string['profilefielddesc'] = 'هنا يمكنك تكوين قائمة حقول الملف الشخصي التي يتم إرسالها واستلامها عبر MNet عند إنشاء حسابات المستخدمين ، أو تحديثها. يمكنك أيضًا تجاوز هذا لكل نظير MNet بشكل فردي. لاحظ أن الحقول التالية يتم إرسالها دائمًا وليست اختيارية: {$a}';
$string['profilefields'] = 'حقول الملف الشخصي';
$string['profileimportfields'] = 'الحقول التي يجب استيرادها';
$string['promiscuous'] = 'موهله';
$string['publickey'] = 'المفتاح العمومي';
$string['publickey_help'] = 'يتم الحصول على المفتاح العمومي تلقائيًا من الخادم البعيد.';
$string['publickeyrequired'] = 'يجب عليك توفير مفتاح عام.';
$string['publish'] = 'نشر';
$string['reallydeleteserver'] = 'هل تريد بالتأكيد حذف الملقم ؟';
$string['receivedwarnings'] = 'وردت التحذيرات التالية';
$string['recordnoexists'] = 'السجل غير موجود.';
$string['reenableserver'] = 'لا - حدد هذا الخيار لإعادة تمكين هذا الملقم.';
$string['registerallhosts'] = 'تسجيل جميع المضيفين (الوضع المختلط)';
$string['registerallhostsexplain'] = 'يمكنك اختيار تسجيل جميع المضيفين الذين يحاولون الاتصال بك تلقائيا. وهذا يعني أن سجل سيظهر في قائمة المضيفين لأي موقع MNet يتصل بك ويطلب مفتاحك العلني. <br />لديك الخيار أدناه لتكوين الخدمات لـ \'All hosts\' ومن خلال تمكين بعض الخدمات هناك ، يمكنك توفير الخدمات لأي خادم بعيد بشكل عشوائي.';
$string['registerhostsoff'] = 'تسجيل جميع المضيفين حاليا <b>خارج</b>';
$string['registerhostson'] = 'تسجيل جميع المضيفين حاليا <b>على</b>';
$string['remotecourses'] = 'دورات عن بعد';
$string['remotehost'] = 'مضيف بعيد';
$string['remotehosts'] = 'أجهزة المضيف عن بعد';
$string['remoteuser'] = 'مستخدم عن بعد {$a->remotetype}';
$string['remoteuserinfo'] = 'الملف الشخصي الذي تم جلبه من <a href="{$a->remoteurl}">{$a->remotename}</a>';
$string['requiresopenssl'] = 'تتطلب الشبكات ملحق OpenSSL';
$string['restore'] = 'يستعيد';
$string['returnvalue'] = 'قيمة الإرجاع';
$string['reviewhostdetails'] = 'مراجعة تفاصيل المضيف';
$string['reviewhostservices'] = 'مراجعة خدمات المضيف';
$string['RPC_HTTP_PLAINTEXT'] = 'HTTP غير مشفرة';
$string['RPC_HTTP_SELF_SIGNED'] = 'HTTP (موقعة ذاتيًا)';
$string['RPC_HTTPS_SELF_SIGNED'] = 'HTTPS (موقعة ذاتيًا)';
$string['RPC_HTTPS_VERIFIED'] = 'HTTPS (موقع)';
$string['RPC_HTTP_VERIFIED'] = 'HTTP (موقع)';
$string['selectaccesslevel'] = 'الرجاء تحديد مستوى وصول من القائمة.';
$string['selectahost'] = 'الرجاء تحديد مضيف بعيد.';
$string['service'] = 'اسم الخدمة';
$string['serviceid'] = 'معرف الخدمة';
$string['servicesavailableonhost'] = 'الخدمات المتاحة على العنوان التالي: {$a}';
$string['serviceswepublish'] = 'الخدمات التي ننشرها إلى {$a}.';
$string['serviceswesubscribeto'] = 'الخدمات على {$a} التي نشترك فيها.';
$string['settings'] = 'إعدادات';
$string['showlocal'] = 'إظهار المستخدمين المحليين';
$string['showremote'] = 'إظهار المستخدمين البعيدين';
$string['ssl_acl_allow'] = 'ACL لـ SSO: السماح للمستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com من';
$string['ssl_acl_deny'] = 'ACL لـ SSO: رفض المستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com من';
$string['sslverification'] = 'التحقق من SSL';
$string['sslverification_help'] = 'يسمح لك هذا الخيار بتكوين مستوى الأمان عند الاتصال بنظير باستخدام HTTPS. * لا شيء: لا يوجد مستوى أمان * التحقق من المضيف فقط: التحقق من صحة نطاق شهادة SSL * التحقق من المضيف والنظير (مستحسن): التحقق من صحة النطاق ومصدر شهادة SSL';
$string['ssoaccesscontrol'] = 'التحكم في الوصول إلى SSO';
$string['ssoacldescr'] = 'استخدم هذه الصفحة لمنح/رفض الوصول إلى مستخدمين محددين من مضيفي MNet البعيد. هذا هو وظيفية عندما كنت تقدم خدمات SSO للمستخدمين البعيدين. للتحكم في قدرتك <em>المحلية</em> users\' على التجوال إلى مضيفي MNet الآخرين ، استخدم نظام الأدوار لمنحهم القدرة <em>mnetlogintoremote</em> .';
$string['ssoaclneeds'] = 'لكي تعمل هذه الوظيفة ، يجب أن يكون لديك شبكة على ، بالإضافة إلى تمكين المكون الإضافي مصادقة MNet.';
$string['strict'] = 'صارم';
$string['subscribe'] = 'اشترك';
$string['system'] = 'نظام';
$string['testclient'] = 'عميل اختبار MNet';
$string['testtrustedhosts'] = 'اختبار عنوان';
$string['testtrustedhostsexplain'] = 'أدخل عنوان IP لمعرفة ما إذا كان مضيف موثوق به.';
$string['theypublish'] = 'ينشرون';
$string['theysubscribe'] = 'يشتركون';
$string['transport_help'] = 'هذه الخيارات هي متبادلة ، لذلك يمكنك فقط فرض مضيف بعيد لاستخدام شهادة SSL موقعة إذا كان الخادم الخاص بك يحتوي أيضًا على شهادة SSL موقعة.';
$string['trustedhosts'] = 'مضيف XML-RPC';
$string['trustedhostsexplain'] = '<p>تسمح آلية المضيفين الموثوق بها لأجهزة محددة بتنفيذ المكالمات عبر XML-RPC إلى أي جزء من واجهة برمجة تطبيقات Moodle. يتوفر هذا للبرامج النصية للتحكم في سلوك Moodle ويمكن أن يكون خيارًا خطيرًا جدًا للتمكين. إذا كنت في شك ، أبقه بعيدا. </p> <p><strong>ليست هناك حاجة لهذا لأي ميزة MNet القياسية! قم بتشغيله فقط إذا كنت تعرف ما تفعله .</strong> </p> <p>لتمكينه ، أدخل قائمة بعناوين IP أو الشبكات ، واحدة في كل سطر. بعض الأمثلة:</p> المضيف المحلي الخاص بك:<br />127.0.0.1 المضيف المحلي<br />الخاص بك (مع كتلة شبكة):<br />127.0.0.1/32<br />فقط المضيف مع عنوان IP 192.168.0.7:<br />192.168.0.7/32<br />أي مضيف مع عنوان IP بين 192.168.0.1 و 192.168.0.255:<br />192.168.0.0/24<br />أي مضيف على الإطلاق:<br />192.168.0 .0/0<br />من الواضح أن المثال الأخير <strong>ليس</strong> تكوين موصى به.';
$string['turnitoff'] = 'أطفئه';
$string['turniton'] = 'قم بتشغيله';
$string['type'] = 'نوع';
$string['unknown'] = 'مجهول';
$string['unknownerror'] = 'حدث خطأ غير معروف أثناء التفاوض.';
$string['usercannotchangepassword'] = 'لا يمكنك تغيير كلمة المرور هنا لأنك مستخدم بعيد.';
$string['userchangepasswordlink'] = '<br /> قد تتمكن من تغيير كلمة المرور الخاصة بك في مزود <a href="{$a->wwwroot}/login/change_password.php">{$a->description}</a> الخاص بك.';
$string['usernotfullysetup'] = 'حساب المستخدم الخاص بك غير كامل. تحتاج إلى <a href="{$a}">العودة إلى مزود الخدمة الخاص بك</a> والتأكد من اكتمال ملفك الشخصي هناك. قد تحتاج إلى تسجيل الخروج ومرة أخرى حتى يصبح هذا ساري المفعول.';
$string['usersareonline'] = 'تحذير: يتم تسجيل دخول مستخدمي {$a} من هذا الخادم حاليًا إلى موقعك.';
$string['validated_by'] = 'يتم التحقق من صحتها من قبل الشبكة: <code>{$a}</code>';
$string['verifyhostandpeer'] = 'التحقق من المضيف والنظير';
$string['verifyhostonly'] = 'التحقق من المضيف فقط';
$string['verifysignature-error'] = 'فشل التحقق من التوقيع. حدث خطأ.';
$string['verifysignature-invalid'] = 'فشل التحقق من التوقيع. يبدو أنك لم توقع هذه الحمولة.';
$string['version'] = 'إصدار';
$string['warning'] = 'تحذير';
$string['wrong-ip'] = 'عنوان IP الخاص بك لا يتطابق مع العنوان المسجل لدينا.';
$string['xmlrpc-missing'] = 'يجب أن يكون لديك XML-RPC مثبتة في بناء PHP الخاص بك لتكون قادرة على استخدام هذه الميزة.';
$string['yourhost'] = 'مستضيفك';
$string['yourpeers'] = 'أقرانكم';

// Text not changed
