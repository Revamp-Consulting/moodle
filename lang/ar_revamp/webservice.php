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

$string['accessexception'] = 'استثناء التحكم في الوصول';
$string['actwebserviceshhdr'] = 'بروتوكولات خدمة ويب النشطة';
$string['addaservice'] = 'إضافة خدمة';
$string['addcapabilitytousers'] = 'التحقق من إمكانية المستخدمين';
$string['addcapabilitytousersdescription'] = 'يجب أن يكون لدى المستخدمين قدرتين - خدمة الويب: createtoken وقدرة مطابقة البروتوكولات المستخدمة ، على سبيل المثال webservice/rest: use ، webservice/soap: use. لتحقيق ذلك ، قم بإنشاء دور خدمات ويب مع القدرات المناسبة المسموح بها وتعيينه لمستخدم خدمات الويب كدور نظام.';
$string['addfunction'] = 'إضافة وظيفة';
$string['addfunctionhelp'] = 'حدد الوظيفة المراد إضافتها إلى الخدمة.';
$string['addfunctions'] = 'إضافة وظائف';
$string['addfunctionsdescription'] = 'حدد الوظائف المطلوبة للخدمة التي تم إنشاؤها حديثًا.';
$string['addrequiredcapability'] = 'تعيين/إلغاء تعيين القدرة المطلوبة';
$string['addservice'] = 'إضافة خدمة جديدة: {$a->name} (رقم الهوية: {$a->id})';
$string['addservicefunction'] = 'إضافة وظائف إلى الخدمة “{$a}”';
$string['allusers'] = 'جميع المستخدمين';
$string['apiexplorer'] = 'مستكشف واجهة برمجة التطبيقات';
$string['apiexplorernotavalaible'] = 'API إكسبلورر غير متوفر بعد.';
$string['arguments'] = 'الحجج';
$string['authmethod'] = 'طريقة المصادقة';
$string['callablefromajax'] = 'قابل للاستدعاء من AJAX';
$string['cannotcreatetoken'] = 'لا يوجد إذن لإنشاء رمز خدمة ويب للخدمة {$a}.';
$string['cannotgetcoursecontents'] = 'لا يمكن الحصول على محتويات الدورة التدريبية';
$string['checkusercapability'] = 'التحقق من إمكانية المستخدم';
$string['checkusercapabilitydescription'] = 'يجب أن يكون لدى المستخدم القدرات المناسبة وفقًا للبروتوكولات المستخدمة ، على سبيل المثال خدمة الويب/الراحة: الاستخدام ، خدمة الويب/الصابون: الاستخدام. لتحقيق ذلك ، إنشاء دور خدمات ويب مع قدرات البروتوكول المسموح بها وتعيينه إلى مستخدم خدمات الويب كدور نظام.';
$string['configwebserviceplugins'] = 'لأسباب أمنية ، يجب تمكين البروتوكولات قيد الاستخدام فقط.';
$string['context'] = 'سياق';
$string['createservicedescription'] = 'الخدمة هي مجموعة من وظائف خدمة الويب. سوف تسمح للمستخدم بالوصول إلى خدمة جديدة. في صفحة <strong>إضافة خدمة</strong> تحقق \'EnableRPHTQ @testthistranslatequote .com و \'Authorised. حدد \'No المطلوبة capability\'.';
$string['createserviceforusersdescription'] = 'الخدمة هي مجموعة من وظائف خدمة الويب. سوف تسمح للمستخدمين بالوصول إلى خدمة جديدة. في صفحة <strong>إضافة خدمة</strong> تحقق \'EnableRPHTQ @testthistranslatequote .com وألغ تحديد \'Authorised. حدد \'No المطلوبة capability\'.';
$string['createtoken'] = 'إنشاء رمز مميز';
$string['createtokenforuser'] = 'إنشاء رمز مميز للمستخدم';
$string['createtokenforuserdescription'] = 'إنشاء رمز مميز لمستخدم خدمات الويب.';
$string['createuser'] = 'إنشاء مستخدم محدد';
$string['createuserdescription'] = 'مطلوب مستخدم خدمات الويب لتمثيل النظام الذي يتحكم في موودل.';
$string['criteriaerror'] = 'أذونات مفقودة للبحث عن معيار.';
$string['default'] = 'الافتراضي إلى “{$a}”';
$string['deleteaservice'] = 'حذف الخدمة';
$string['deleteservice'] = 'حذف الخدمة: {$a->name} (المعرف: {$a->id})';
$string['deleteserviceconfirm'] = 'سيؤدي حذف الخدمة أيضًا إلى حذف الرموز المميزة المرتبطة بهذه الخدمة. هل تريد حقا حذف الخدمة الخارجية "{$a} “؟';
$string['deletetokenconfirm'] = 'هل تريد حقا حذف رمز خدمة الويب هذا لـ <strong>{$a->user}</strong> على الخدمة <strong>{$a->service}</strong> ؟';
$string['disabledwarning'] = 'تم تعطيل كافة بروتوكولات خدمة الويب. يمكن العثور على إعداد “تمكين خدمات الويب” في الميزات المتقدمة.';
$string['doc'] = 'وثائق';
$string['docaccessrefused'] = 'لا يسمح لك برؤية وثائق هذا الرمز المميز';
$string['documentation'] = 'وثائق خدمة الويب';
$string['downloadfiles'] = 'يمكن تحميل الملفات';
$string['downloadfiles_help'] = 'إذا تم تمكين أي مستخدم ، يمكن تحميل الملفات مع مفاتيح الأمان الخاصة بهم. بالطبع فهي تقتصر على الملفات التي يسمح لها بتنزيلها في الموقع.';
$string['editaservice'] = 'تحرير الخدمة';
$string['editservice'] = 'تحرير الخدمة: {$a->name} (معرف: {$a->id})';
$string['enabled'] = 'ممكّن';
$string['enabledocumentation'] = 'تمكين وثائق المطور';
$string['enabledocumentationdescription'] = 'تتوفر وثائق خدمات الويب المفصلة للبروتوكولات التي تم تمكينها.';
$string['enableprotocols'] = 'تمكين البروتوكولات';
$string['enableprotocolsdescription'] = 'يجب تمكين بروتوكول واحد على الأقل. لأسباب أمنية ، يجب تمكين البروتوكولات التي سيتم استخدامها فقط.';
$string['enablews'] = 'تمكين خدمات الويب';
$string['enablewsdescription'] = 'يجب تمكين خدمات ويب في الميزات المتقدمة.';
$string['entertoken'] = 'أدخل مفتاح/رمز أمان:';
$string['error'] = 'الخطأ: {$a}';
$string['errorcatcontextnotvalid'] = 'لا يمكنك تنفيذ الدالات في سياق الفئة (معرف الفئة: {$a->catid}). كانت رسالة خطأ السياق: {$a->message}';
$string['errorcodes'] = 'رسالة خطأ';
$string['errorcoursecontextnotvalid'] = 'لا يمكنك تنفيذ الوظائف في سياق الدورة (معرف الدورة: {$a->courseid}). كانت رسالة خطأ السياق: {$a->message}';
$string['errorinvalidparam'] = 'المعلمة “{$a}” غير صالحة.';
$string['errornotemptydefaultparamarray'] = 'معلمة وصف خدمة الويب المسماة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com هي بنية واحدة أو متعددة. يمكن أن يكون الافتراضي صفيف فارغ فقط. تحقق من وصف خدمة الويب.';
$string['erroroptionalparamarray'] = 'معلمة وصف خدمة الويب المسماة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com هي بنية واحدة أو متعددة. لا يمكن تعيينه على أنه VALUE_OPTIONAL. تحقق من وصف خدمة الويب.';
$string['eventwebservicefunctioncalled'] = 'وظيفة خدمة ويب تسمى';
$string['eventwebserviceloginfailed'] = 'فشل تسجيل الدخول إلى خدمة ويب';
$string['eventwebserviceservicecreated'] = 'تم إنشاء خدمة ويب';
$string['eventwebserviceservicedeleted'] = 'تم حذف خدمة ويب';
$string['eventwebserviceserviceupdated'] = 'تم تحديث خدمة ويب';
$string['eventwebserviceserviceuseradded'] = 'تمت إضافة مستخدم خدمة ويب';
$string['eventwebserviceserviceuserremoved'] = 'تمت إزالة مستخدم خدمة ويب';
$string['eventwebservicetokencreated'] = 'تم إنشاء الرمز المميز لخدمة ويب';
$string['eventwebservicetokensent'] = 'تم إرسال الرمز المميز لخدمة ويب';
$string['execute'] = 'ينفذ';
$string['executewarnign'] = 'تحذير: إذا قمت بالضغط على تنفيذ سيتم تعديل قاعدة البيانات الخاصة بك ولا يمكن إرجاع التغييرات تلقائيا!';
$string['externalservice'] = 'الخدمات الخارجية';
$string['externalservicefunctions'] = 'وظائف الخدمات الخارجية';
$string['externalservices'] = 'الخدمات الخارجية';
$string['externalserviceusers'] = 'مستعملو الخدمات الخارجيون';
$string['failedtolog'] = 'فشل في التسجيل';
$string['filenameexist'] = 'اسم الملف موجود مسبقاً: {$a}';
$string['forbiddenwsuser'] = 'لا يمكن إنشاء رمز مميز لمستخدم غير مؤكد أو محذوف أو معلق أو ضيف.';
$string['function'] = 'وظيفة';
$string['functions'] = 'الوظائف';
$string['generalstructure'] = 'الهيكل العام';
$string['information'] = 'معلومات';
$string['installexistingserviceshortnameerror'] = 'خدمة ويب مع الاسم القصير “{$a}” موجودة بالفعل. لا يمكن تثبيت/تحديث خدمة ويب مختلفة مع هذا الاسم القصير.';
$string['installserviceshortnameerror'] = 'خطأ في الترميز: يمكن أن يحتوي الاسم القصير للخدمة “{$a}” فقط على أحرف أبجدية رقمية (حروف وأرقام) ، تسطير سفلي (_) ، واصلة (-) أو التوقف الكامل (.)';
$string['invalidextparam'] = 'معلمة واجهة برمجة التطبيقات الخارجية غير صالحة: {$a}';
$string['invalidextresponse'] = 'استجابة واجهة برمجة التطبيقات الخارجية غير صالحة: {$a}';
$string['invalidiptoken'] = 'رمز مميز غير صالح - IP الخاص بك غير معتمد';
$string['invalidtimedtoken'] = 'رمز مميز غير صالح - انتهت صلاحية الرمز المميز';
$string['invalidtoken'] = 'رمز مميز غير صالح - لم يتم العثور على الرمز المميز';
$string['iprestriction'] = 'تقييد IP';
$string['iprestriction_help'] = 'سيحتاج المستخدم إلى استدعاء خدمة الويب من عناوين IP المدرجة (مفصولة بفواصل).';
$string['key'] = 'المعرف';
$string['keyshelp'] = 'يتم استخدام المفاتيح للوصول إلى حساب Moodle الخاص بك من التطبيقات الخارجية.';
$string['loginrequired'] = 'مقيد للمستخدمين الذين قاموا بتسجيل الدخول';
$string['manageprotocols'] = 'إدارة البروتوكولات';
$string['managetokens'] = 'إدارة الرموز المميزة';
$string['missingcaps'] = 'القدرات المفقودة';
$string['missingcaps_help'] = 'قائمة القدرات المطلوبة للخدمة التي ليس لدى المستخدم المحدد. يجب إضافة القدرات المفقودة إلى دور user\'s من أجل استخدام الخدمة.';
$string['missingpassword'] = 'كلمة مرور مفقودة';
$string['missingrequiredcapability'] = 'مطلوب القدرة على {$a}.';
$string['missingusername'] = 'اسم مستخدم مفقود';
$string['missingversionfile'] = 'خطأ في الترميز: ملف version.php مفقود للمكون {$a}';
$string['nameexists'] = 'هذا الاسم قيد الاستخدام بالفعل من قبل خدمة أخرى';
$string['nocapabilitytouseparameter'] = 'ليس لدى المستخدم القدرة المطلوبة لاستخدام المعلمة {$a}';
$string['nofunctions'] = 'هذه الخدمة ليس لها وظائف.';
$string['norequiredcapability'] = 'لا توجد قدرات مطلوبة';
$string['notoken'] = 'قائمة الرموز المميزة فارغة.';
$string['onesystemcontrolling'] = 'السماح لنظام خارجي بالتحكم في الموودل';
$string['onesystemcontrollingdescription'] = 'تساعدك الخطوات التالية على إعداد خدمات الويب Moodle للسماح لنظام خارجي بالتفاعل مع Moodle. يتضمن ذلك إعداد أسلوب مصادقة رمز مميز (مفتاح الأمان).';
$string['onlyseecreatedtokens'] = 'يمكن حذف أي رمز مميز ، على الرغم من أنه يمكنك فقط عرض الرموز المميزة التي قمت بإنشائها.';
$string['operation'] = 'عملية';
$string['optional'] = 'اختياري';
$string['passwordisexpired'] = 'انتهت صلاحية كلمة المرور.';
$string['phpparam'] = 'XML-RPC (هيكل PHP)';
$string['phpresponse'] = 'XML-RPC (هيكل PHP)';
$string['postrestparam'] = 'رمز فب ريست (طلب بوست)';
$string['potusers'] = 'مستخدمين غير مصرح لهم';
$string['potusersmatching'] = 'المستخدمون غير المصرح لهم بمطابقة';
$string['print'] = 'طباعة الكل';
$string['privacy:metadata:serviceusers'] = 'قائمة بالمستخدمين الذين يمكنهم استخدام خدمة خارجية معينة';
$string['privacy:metadata:serviceusers:iprestriction'] = 'يقتصر IP على استخدام الخدمة';
$string['privacy:metadata:serviceusers:timecreated'] = 'التاريخ الذي تم فيه إنشاء السجل';
$string['privacy:metadata:serviceusers:userid'] = 'معرف المستخدم';
$string['privacy:metadata:serviceusers:validuntil'] = 'تاريخ صلاحية التفويض حتى';
$string['privacy:metadata:tokens'] = 'سجل الرموز المميزة للتفاعل مع موودل من خلال خدمات الويب أو تطبيقات الجوال.';
$string['privacy:metadata:tokens:creatorid'] = 'معرف المستخدم الذي أنشأ الرمز المميز';
$string['privacy:metadata:tokens:iprestriction'] = 'يقتصر IP على استخدام هذا الرمز المميز';
$string['privacy:metadata:tokens:lastaccess'] = 'التاريخ الذي تم فيه استخدام الرمز المميز لآخر مرة';
$string['privacy:metadata:tokens:privatetoken'] = 'رمز مميز أكثر خصوصية يستخدم أحيانًا للتحقق من صحة بعض العمليات ، مثل SSO';
$string['privacy:metadata:tokens:timecreated'] = 'التاريخ الذي تم فيه إنشاء الرمز المميز';
$string['privacy:metadata:tokens:token'] = 'الرمز المميز user\'s';
$string['privacy:metadata:tokens:tokentype'] = 'نوع الرمز المميز';
$string['privacy:metadata:tokens:userid'] = 'معرف المستخدم الذي هو الرمز المميز';
$string['privacy:metadata:tokens:validuntil'] = 'التاريخ الذي يكون فيه الرمز المميز صالحًا حتى';
$string['privacy:request:notexportedsecurity'] = 'لم يتم تصديرها لأسباب أمنية';
$string['protocol'] = 'البروتوكول';
$string['removefunction'] = 'نقل';
$string['removefunctionconfirm'] = 'هل تريد حقا إزالة وظيفة “{$a->function}” من الخدمة "{$a->service} “؟';
$string['requireauthentication'] = 'تتطلب هذه الطريقة المصادقة بإذن xxx.';
$string['required'] = 'مطلوب';
$string['requiredcapability'] = 'القدرة المطلوبة';
$string['requiredcapability_help'] = 'إذا تم تعيين ، يمكن فقط للمستخدمين الذين لديهم القدرة المطلوبة الوصول إلى الخدمة.';
$string['requiredcaps'] = 'القدرات المطلوبة';
$string['resettokenconfirm'] = 'هل تريد حقًا إعادة تعيين مفتاح خدمة الويب هذا لـ <strong>{$a->user}</strong> على الخدمة <strong>{$a->service}</strong> ؟';
$string['resettokenconfirmsimple'] = 'هل تريد حقا إعادة تعيين هذا المفتاح ؟ أي روابط محفوظة تحتوي على المفتاح القديم لن تعمل بعد الآن.';
$string['response'] = 'الرد';
$string['restcode'] = 'راحة';
$string['restexception'] = 'راحة';
$string['restoredaccountresetpassword'] = 'يحتاج الحساب المستعاد إلى إعادة تعيين كلمة المرور قبل الحصول على رمز مميز.';
$string['restparam'] = 'REST (معلمات POST)';
$string['restrictedusers'] = 'المستخدمين المصرح لهم فقط';
$string['restrictedusers_help'] = 'يحدد هذا الإعداد ما إذا كان يمكن لجميع المستخدمين الذين لديهم إذن لإنشاء رمز مميز لخدمات الويب إنشاء رمز مميز لهذه الخدمة عبر صفحة مفاتيح الأمان الخاصة بهم أو ما إذا كان يمكن للمستخدمين المخولين فقط القيام بذلك.';
$string['securitykey'] = 'مفتاح الأمان (رمز مميز)';
$string['securitykeys'] = 'مفاتيح الأمان';
$string['selectauthorisedusers'] = 'تحديد مستخدمين مصرح لهم';
$string['selectedcapability'] = 'اختيار';
$string['selectedcapabilitydoesntexit'] = 'ولم تعد القدرات المطلوبة المحددة حاليا ({$a}) doesn\'t موجودة. الرجاء تغييره وحفظ التغييرات.';
$string['selectservice'] = 'اختر خدمة';
$string['selectspecificuser'] = 'تحديد مستخدم معين';
$string['selectspecificuserdescription'] = 'إضافة مستخدم خدمات الويب كمستخدم معتمد.';
$string['service'] = 'خدمة';
$string['servicehelpexplanation'] = 'الخدمة عبارة عن مجموعة من الدالات ، ويمكن الوصول إلى الخدمة من قبل جميع المستخدمين أو مستخدمين محددين فقط.';
$string['servicename'] = 'اسم الخدمة';
$string['servicenotavailable'] = 'خدمة ويب غير متوفرة. (doesn\'t موجودة أو قد يتم تعطيلها.)';
$string['servicerequireslogin'] = 'خدمة ويب غير متوفرة. (تم تسجيل خروج جلسة العمل أو انتهت صلاحيتها.)';
$string['servicesbuiltin'] = 'خدمات مدمجة';
$string['servicescustom'] = 'الخدمات المخصصة';
$string['serviceusers'] = 'مستخدمون معتمون';
$string['serviceusersettings'] = 'إعدادات المستخدم';
$string['serviceusersmatching'] = 'مطابقة المستخدمين المصرح لهم';
$string['serviceuserssettings'] = 'تغيير إعدادات المستخدمين المصرح لهم';
$string['shortnametaken'] = 'الاسم المختصر يستخدم بالفعل لخدمة أخرى ({$a})';
$string['simpleauthlog'] = 'تسجيل الدخول البسيط للمصادقة';
$string['step'] = 'خطوة';
$string['supplyinfo'] = 'المزيد من التفاصيل';
$string['testauserwithtestclientdescription'] = 'محاكاة الوصول الخارجي إلى الخدمة باستخدام عميل اختبار خدمة الويب. قبل القيام بذلك ، قم بتسجيل الدخول كمستخدم مع الموودل/خدمة الويب: إمكانية إنشاء توكين والحصول على مفتاح الأمان (الرمز المميز) عبر صفحة تفضيلات user\'s. ستستخدم هذا الرمز المميز في عميل الاختبار. في عميل الاختبار ، اختر أيضًا بروتوكولًا ممكنًا بمصادقة الرمز المميز. <strong>تحذير: سيتم تشغيل الوظائف التي تختبرها لهذا المستخدم ، لذا كن حذرًا مما اخترت اختباره! </strong>';
$string['testclient'] = 'عميل اختبار خدمة ويب';
$string['testclientdescription'] = '* عميل اختبار خدمة الويب <strong>ينفذ</strong> وظائف <strong>REAL</strong> . لا اختبار الوظائف التي تعرف don\'t. <br/>* لم يتم بعد تنفيذ جميع وظائف خدمة الويب الموجودة في عميل الاختبار. <br/>* من أجل التحقق من أن المستخدم لا يستطيع الوصول إلى بعض الوظائف ، يمكنك اختبار بعض الوظائف التي تسمح بها didn\'t. <br/>* لمشاهدة رسائل خطأ أكثر وضوحا تعيين التصحيح إلى <strong>{$a->mode}</strong> في {$a->atag}.';
$string['testwithtestclient'] = 'اختبار الخدمة';
$string['testwithtestclientdescription'] = 'محاكاة الوصول الخارجي إلى الخدمة باستخدام عميل اختبار خدمة الويب. استخدم بروتوكول ممكّن بمصادقة الرمز المميز. <strong>تحذير: سيتم تشغيل الوظائف التي تختبرها ، لذا كن حذرًا مما تختاره! </strong>';
$string['token'] = 'الرمز المميز';
$string['tokenauthlog'] = 'مصادقة الرمز المميز';
$string['tokencreatedbyadmin'] = 'يمكن إعادة تعيين فقط من قبل المسؤول (*)';
$string['tokencreator'] = 'خالق';
$string['unknownoptionkey'] = 'مفتاح خيار غير معروف ({$a})';
$string['unnamedstringparam'] = 'معلمة سلسلة غير مسمى.';
$string['updateusersettings'] = 'تحديث';
$string['uploadfiles'] = 'يمكن تحميل الملفات';
$string['uploadfiles_help'] = 'إذا تم تمكين أي مستخدم ، يمكن تحميل الملفات مع مفاتيح الأمان الخاصة بهم إلى منطقة الملفات الخاصة بهم أو منطقة ملف المسودة. يتم تطبيق الحصص النسبية لملفات المستخدم.';
$string['userasclients'] = 'المستخدمين كعملاء مع الرمز المميز';
$string['userasclientsdescription'] = 'تساعدك الخطوات التالية على إعداد خدمة ويب Moodle للمستخدمين كعملاء. تساعد هذه الخطوات أيضًا على إعداد أسلوب مصادقة الرمز المميز (مفاتيح الأمان) الموصى به. في حالة الاستخدام هذه ، سيقوم المستخدم بإنشاء الرمز المميز الخاص به من صفحة مفاتيح الأمان عبر صفحة تفضيلاته.';
$string['usermissingcaps'] = 'القدرات المفقودة: {$a}';
$string['usernameorid'] = 'اسم المستخدم/معرف المستخدم';
$string['usernameorid_help'] = 'أدخل اسم مستخدم أو معرف مستخدم.';
$string['usernameoridnousererror'] = 'لم يتم العثور على أي مستخدمين مع اسم المستخدم/معرف المستخدم هذا.';
$string['usernameoridoccurenceerror'] = 'تم العثور على أكثر من مستخدم واحد باسم المستخدم هذا. الرجاء إدخال معرف المستخدم.';
$string['usernotallowed'] = 'غير مسموح للمستخدم بهذه الخدمة. أولا تحتاج إلى السماح لهذا المستخدم على {$a}RPHTQ @testthistranslatequote .coms يسمح للمستخدمين صفحة إدارة.';
$string['userservices'] = 'خدمات المستعملين: {$a}';
$string['usersettingssaved'] = 'إعدادات المستخدم المحفوظة';
$string['validuntil'] = 'يسري العرض حتى';
$string['validuntil_help'] = 'إذا تم تعيينها ، سيتم تعطيل الخدمة بعد هذا التاريخ لهذا المستخدم.';
$string['webservice'] = 'خدمة ويب';
$string['webservices'] = 'خدمات الوب';
$string['webservicesoverview'] = 'لمحة عامة';
$string['webservicetokens'] = 'الرموز المميزة لخدمة ويب';
$string['wrongusernamepassword'] = 'اسم مستخدم أو كلمة مرور خاطئة';
$string['wsaccessuserdeleted'] = 'رفض الوصول إلى خدمة الويب لاسم المستخدم المحذوف: {$a}';
$string['wsaccessuserexpired'] = 'رفض الوصول إلى خدمة الويب لكلمة المرور اسم المستخدم منتهية الصلاحية: {$a}';
$string['wsaccessusernologin'] = 'رفض الوصول إلى خدمة الويب لاسم المستخدم مصادقة nologin: {$a}';
$string['wsaccessusersuspended'] = 'تم رفض الدخول لخدمة الوب للمستخدم المعلق: {$a}';
$string['wsaccessuserunconfirmed'] = 'رفض الوصول إلى خدمة الويب لاسم مستخدم غير مؤكد: {$a}';
$string['wsclientdoc'] = 'وثائق عميل خدمة ويب Moodle';
$string['wsdocapi'] = 'وثائق واجهة برمجة التطبيقات';
$string['wsdocumentation'] = 'وثائق خدمة ويب';
$string['wsdocumentationdisable'] = 'تم تعطيل وثائق خدمة ويب.';
$string['wsdocumentationintro'] = 'لإنشاء عميل ننصحك بقراءة {$a->doclink}';
$string['wsdocumentationlogin'] = 'أو أدخل اسم المستخدم وكلمة المرور لخدمة الويب:';
$string['wspassword'] = 'كلمة مرور خدمة ويب';
$string['wsusername'] = 'اسم مستخدم خدمة ويب';

// Text not changed
