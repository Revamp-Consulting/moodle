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

$string['auth_oidcdescription'] = 'يوفر المكون الإضافي OpenID Connect وظيفة تسجيل الدخول لمرة واحدة باستخدام موفري الهوية القابلة للتكوين.';
$string['cfg_authendpoint_desc'] = 'عنوان URI لنقطة نهاية التخويل من موفر الهوية الخاص بك لاستخدام.';
$string['cfg_authendpoint_key'] = 'نقطة النهاية التخويل';
$string['cfg_autoappend_desc'] = 'إلحاق هذه السلسلة تلقائيًا عند تسجيل الدخول إلى المستخدمين باستخدام أسلوب المصادقة “بيانات اعتماد كلمة مرور مالك المورد”. يكون هذا مفيدًا عندما يتطلب موفر الهوية نطاقًا شائعًا ، ولكن don\'t تريد مطالبة المستخدمين بكتابته عند تسجيل الدخول. على سبيل المثال ، إذا كان مستخدم OpenID Connect الكامل هو “james@example.com” وقمتَ بإدخال “@example .com” هنا ، فسيتعين على المستخدم فقط إدخال “james” كاسم مستخدم خاص به. <br /><b>ملاحظة:</b> في حالة وجود أسماء مستخدمين متضاربة - أي أن مستخدم Moodle موجود بنفس الاسم ، يتم استخدام أولوية المكون الإضافي للمصادقة لتحديد المستخدم الذي يفوز بها.';
$string['cfg_autoappend_key'] = 'إلحاق تلقائي';
$string['cfg_clientid_desc'] = 'معرف العميل المسجل على مزود الهوية';
$string['cfg_clientid_key'] = 'معرف العميل';
$string['cfg_clientsecret_desc'] = 'سر العميل المسجل على مزود الهوية. في بعض مقدمي الخدمات ، يشار إليها أيضا كمفتاح.';
$string['cfg_clientsecret_key'] = 'سر العميل';
$string['cfg_customicon_desc'] = 'إذا كان you\'d ترغب في استخدام الرمز الخاص بك ، تحميله هنا. هذا يتجاوز أي رمز تم اختياره أعلاه. <br /><br /><b>ملاحظات حول استخدام الرموز المخصصة:</b><ul><li><b>لن</b>يتم تغيير حجم هذه الصورة في صفحة تسجيل الدخول ، لذلك نوصي بتحميل صورة لا تزيد عن 35x35 بكسل. </li><li>إذا قمت بتحميل رمز مخصص وتريد العودة إلى أحد رموز الأسهم ، انقر فوق الرمز المخصص في المربع أعلاه ، ثم انقر فوق “حذف” ، ثم انقر فوق “موافق” ، ثم انقر فوق “حفظ التغييرات” في أسفل هذا النموذج. سيظهر رمز الأسهم المحدد الآن في صفحة تسجيل الدخول إلى Moodle. </li></ul>';
$string['cfg_customicon_key'] = 'رمز مخصص';
$string['cfg_debugmode_desc'] = 'إذا تم تمكينها ، سيتم تسجيل المعلومات إلى سجل Moodle الذي يمكن أن يساعد في تحديد المشاكل.';
$string['cfg_debugmode_key'] = 'تسجيل رسائل تصحيح الأخطاء';
$string['cfg_domainhint_desc'] = 'عند استخدام طريقة المصادقة “رمز التفويض” ، قم بتمرير هذه القيمة كمعلمة “domain_hint”. يتم استخدام “domain_hint” من قبل بعض موفري OpenID Connect لتسهيل عملية تسجيل الدخول للمستخدمين. تحقق مع موفر الخدمة لمعرفة ما إذا كان يدعم هذه المعلمة.';
$string['cfg_domainhint_key'] = 'تلميح المجال';
$string['cfg_err_invalidauthendpoint'] = 'نقطة نهاية تفويض غير صالحة';
$string['cfg_err_invalidclientid'] = 'معرف عميل غير صالح';
$string['cfg_err_invalidclientsecret'] = 'سر عميل غير صالح';
$string['cfg_err_invalidtokenendpoint'] = 'نقطة نهاية الرمز المميز غير صالحة';
$string['cfg_iconalt_check'] = 'رمز علامة الاختيار';
$string['cfg_iconalt_go'] = 'دائرة خضراء';
$string['cfg_iconalt_group'] = 'رمز المجموعة';
$string['cfg_iconalt_group2'] = 'رمز المجموعة البديل';
$string['cfg_iconalt_key'] = 'رمز المفتاح';
$string['cfg_iconalt_lock'] = 'رمز القفل';
$string['cfg_iconalt_locked'] = 'رمز مؤمن';
$string['cfg_iconalt_mnet'] = 'رمز MNET';
$string['cfg_iconalt_o365'] = 'رمز Office 365';
$string['cfg_iconalt_plus'] = 'رمز زائد';
$string['cfg_iconalt_rightarrow'] = 'رمز السهم لليمين';
$string['cfg_iconalt_stop'] = 'دائرة حمراء';
$string['cfg_iconalt_user'] = 'رمز المستخدم';
$string['cfg_iconalt_user2'] = 'رمز المستخدم البديل';
$string['cfg_iconalt_userlock'] = 'مستخدم مع رمز القفل';
$string['cfg_icon_desc'] = 'رمز لعرضها بجوار اسم الموفر في صفحة تسجيل الدخول.';
$string['cfg_icon_key'] = 'أيقونة';
$string['cfg_loginflow_authcode'] = 'تدفق رمز التفويض (مستحسن)';
$string['cfg_loginflow_authcode_desc'] = 'باستخدام هذا التدفق ، ينقر المستخدم على اسم موفر الهوية (راجع “اسم الموفر” أعلاه) في صفحة تسجيل الدخول Moodle ويتم إعادة توجيهه إلى الموفر لتسجيل الدخول. بمجرد تسجيل الدخول بنجاح ، يتم إعادة توجيه المستخدم مرة أخرى إلى موودل حيث يتم تسجيل الدخول موودل بشكل شفاف. هذه هي الطريقة الأكثر توحيدًا وآمنة لتسجيل دخول المستخدم.';
$string['cfg_loginflow_key'] = 'أسلوب المصادقة';
$string['cfg_loginflow_rocreds'] = 'منحة اعتماد كلمة مرور مالك المورد';
$string['cfg_loginflow_rocreds_desc'] = 'باستخدام هذا التدفق ، يدخل المستخدم اسم المستخدم وكلمة المرور في نموذج تسجيل الدخول الموودل كما يفعلون مع تسجيل الدخول اليدوي. سيؤدي ذلك إلى تفويض المستخدم مع موفر الهوية ، ولكن لن يقوم بإنشاء جلسة عمل على موقع الهوية provider\'s. على سبيل المثال ، في حالة استخدام Office 365 مع OpenID Connect ، سيتم تسجيل دخول المستخدم إلى Moodle ولكن ليس تطبيقات ويب Office 365. يوصى باستخدام طلب التفويض إذا كنت تريد تسجيل دخول المستخدمين إلى كل من Moodle وموفر الهوية. لاحظ أنه لا يدعم جميع موفري الهوية هذا التدفق. يجب استخدام هذا الخيار فقط عندما لا تتوفر أنواع منح التفويض الأخرى.';
$string['cfg_oidcresource_desc'] = 'مورد اتصال OpenID الذي لإرسال الطلب.';
$string['cfg_oidcresource_key'] = 'الموارد';
$string['cfg_opname_desc'] = 'هذا هو تسمية تواجه المستخدم النهائي الذي يحدد نوع بيانات الاعتماد التي يجب على المستخدم استخدامها لتسجيل الدخول. يتم استخدام هذه التسمية في جميع أنحاء أجزاء تواجه المستخدم من هذا البرنامج المساعد لتحديد مزود الخاص بك.';
$string['cfg_opname_key'] = 'اسم الموفر';
$string['cfg_redirecturi_desc'] = 'هذا هو URI للتسجيل باسم “URI إعادة توجيه”. يجب أن يطلب موفر هوية OpenID Connect هذا عند تسجيل Moodle كعميل. <br /><b>ملاحظة:</b> يجب إدخال هذا في موفر OpenID Connect * بالضبط * كما يظهر هنا. سيؤدي أي اختلاف إلى منع عمليات تسجيل الدخول باستخدام OpenID Connect.';
$string['cfg_redirecturi_key'] = 'إعادة توجيه URI';
$string['cfg_tokenendpoint_desc'] = 'عنوان URI لنقطة النهاية المميزة من موفر الهوية الخاص بك لاستخدامها.';
$string['cfg_tokenendpoint_key'] = 'نقطة نهاية الرمز المميز';
$string['cfg_userrestrictions_desc'] = 'السماح للمستخدمين فقط بتسجيل الدخول التي تلبي بعض القيود. <br /><b>كيفية استخدام قيود المستخدم: </b> <ul><li>أدخل نمط <a href="https://en.wikipedia.org/wiki/Regular_expression">تعبير عادي</a> يطابق أسماء المستخدمين المستخدمين التي تريد السماح بها. </li><li>أدخل نمط واحد في كل سطر</li><li>إذا قمت بإدخال أنماط متعددة ، سيتم السماح للمستخدم إذا تطابق أي من الأنماط. </li><li>يجب الهروب من الحرف “/” مع “\\”. </li><li>إذا قمت don\'t بإدخال أي قيود أعلاه ، سيتم قبول جميع المستخدمين الذين يمكنهم تسجيل الدخول إلى موفر OpenID Connect من قبل Moodle. </li><li>سيتم منع أي مستخدم لا يطابق أي نمط (أنماط) تم إدخالها من تسجيل الدخول باستخدام OpenID Connect. </li></ul>';
$string['cfg_userrestrictions_key'] = 'قيود المستخدم';
$string['errorauthdisconnectemptypassword'] = 'لا يمكن أن تكون كلمة المرور فارغة';
$string['errorauthdisconnectemptyusername'] = 'لا يمكن أن يكون اسم المستخدم فارغًا';
$string['errorauthdisconnectifmanual'] = 'إذا كنت تستخدم طريقة تسجيل الدخول اليدوية ، أدخل بيانات الاعتماد أدناه.';
$string['errorauthdisconnectinvalidmethod'] = 'تم تلقي أسلوب تسجيل دخول غير صالح.';
$string['errorauthdisconnectnewmethod'] = 'استخدام طريقة تسجيل الدخول';
$string['errorauthdisconnectusernameexists'] = 'اسم المستخدم هذا مأخوذ بالفعل. الرجاء اختيار اسم آخر.';
$string['errorauthgeneral'] = 'حدثت مشكلة في تسجيل دخولك. الرجاء الاتصال بالمسؤول للحصول على المساعدة.';
$string['errorauthinvalididtoken'] = 'تم تلقي id_token غير صالح.';
$string['errorauthloginfailednouser'] = 'تسجيل دخول غير صالح: لم يتم العثور على المستخدم في Moodle. إذا تم تمكين إعداد “authpreventaccountcreate” هذا الموقع ، فقد يعني ذلك أنك تحتاج إلى مسؤول لإنشاء حساب لك أولاً.';
$string['errorauthnoauthcode'] = 'لم يتم تلقي أي رمز تفويض من ملقم الهوية. قد تحتوي سجلات الأخطاء على مزيد من المعلومات.';
$string['errorauthnocreds'] = 'الرجاء تكوين بيانات اعتماد عميل OpenID Connect.';
$string['errorauthnoendpoints'] = 'الرجاء تكوين نقاط نهاية ملقم اتصال OpenID.';
$string['errorauthnohttpclient'] = 'الرجاء تعيين عميل HTTP.';
$string['errorauthnoidtoken'] = 'لم يتم تلقي أوبينيد الاتصال id_token.';
$string['errorauthunknownstate'] = 'حالة غير معروفة.';
$string['errorauthuseralreadyconnected'] = 'You\'re متصل بالفعل إلى مستخدم اتصال أوبينيد مختلف.';
$string['errorauthuserconnectedtodifferent'] = 'مستخدم اتصال OpenID الذي تمت مصادقته متصل بالفعل بمستخدم Moodle.';
$string['errorbadloginflow'] = 'تم تحديد نوع مصادقة غير صالح. ملاحظة: إذا كنت تتلقى هذا بعد تثبيت أو ترقية مؤخرا ، يرجى مسح ذاكرة التخزين المؤقت Moodle.';
$string['errorinvalidredirect_message'] = 'عنوان URL الذي تحاول إعادة التوجيه إليه غير موجود.';
$string['errorjwtbadpayload'] = 'تعذر قراءة حمولة JWT.';
$string['errorjwtcouldnotreadheader'] = 'تعذر قراءة رأس JWT';
$string['errorjwtempty'] = 'تم تلقي JWT فارغة أو غير سلسلة.';
$string['errorjwtinvalidheader'] = 'رأس JWT غير صالح';
$string['errorjwtmalformed'] = 'تلقى JWT مشوهة.';
$string['errorjwtunsupportedalg'] = 'JWS Alg أو JWE غير مدعوم';
$string['errorlogintoconnectedaccount'] = 'هذا المستخدم Office 365 متصل بحساب Moodle ، ولكن لم يتم تمكين تسجيل الدخول اتصال OpenID لحساب Moodle هذا. الرجاء تسجيل الدخول إلى حساب Moodle باستخدام طريقة المصادقة المعرّفة account\'s لاستخدام ميزات Office 365';
$string['errornodisconnectionauthmethod'] = 'لا يمكن قطع الاتصال بسبب عدم وجود مكون إضافي للمصادقة يمكن الرجوع إليه. (إما user\'s طريقة تسجيل الدخول السابقة أو طريقة تسجيل الدخول اليدوية).';
$string['erroroidccall'] = 'خطأ في اتصال OpenID. الرجاء التحقق من السجلات للحصول على مزيد من المعلومات.';
$string['erroroidccall_message'] = 'خطأ في أوبينيد الاتصال: {$a}';
$string['erroroidcclientinsecuretokenendpoint'] = 'يجب أن تستخدم نقطة النهاية المميزة SSL/TLS لهذا الغرض.';
$string['erroroidcclientinvalidendpoint'] = 'تم تلقي عنوان URI لنقطة النهاية غير صالح.';
$string['erroroidcclientnoauthendpoint'] = 'لا توجد نقطة نهاية تفويض يرجى تعيين مع $this- > setendpoints';
$string['erroroidcclientnocreds'] = 'يرجى تعيين بيانات اعتماد العميل مع setcreds';
$string['erroroidcclientnotokenendpoint'] = 'لا توجد نقطة نهاية رمزية يرجى تعيين مع $this- > setendpoints';
$string['erroroidcnotenabled'] = 'لم يتم تمكين المكون الإضافي مصادقة OpenID Connect.';
$string['errorrestricted'] = 'يحتوي هذا الموقع على قيود على المستخدمين الذين يمكنهم تسجيل الدخول باستخدام OpenID Connect. تمنعك هذه القيود حاليًا من إكمال محاولة تسجيل الدخول هذه.';
$string['errorucpinvalidaction'] = 'تم تلقي إجراء غير صالح.';
$string['event_debug'] = 'رسالة تصحيح الأخطاء';
$string['eventuserauthed'] = 'المستخدم المصرح به مع اتصال OpenID';
$string['eventuserconnected'] = 'مستخدم متصل بـ OpenID الاتصال';
$string['eventusercreated'] = 'المستخدم الذي تم إنشاؤه باستخدام اتصال أوبينيد';
$string['eventuserdisconnected'] = 'تم قطع اتصال المستخدم من اتصال OpenID';
$string['eventuserloggedin'] = 'قام المستخدم بتسجيل الدخول باستخدام اتصال OpenID';
$string['oidc:manageconnection'] = 'السماح باتصال OpenID وفصل الاتصال';
$string['oidc:manageconnectionconnect'] = 'السماح بالاتصال OpenID';
$string['oidc:manageconnectiondisconnect'] = 'السماح بفصل OpenID';
$string['pluginname'] = 'اتصال OpenID';
$string['privacy:metadata:auth_oidc_prevlogin'] = 'معلومات حول أساليب تسجيل الدخول السابقة للمستخدمين للتراجع عن اتصالات Office 365';
$string['privacy:metadata:auth_oidc_prevlogin:method'] = 'طريقة تسجيل الدخول السابقة';
$string['privacy:metadata:auth_oidc_prevlogin:password'] = 'حقل كلمة مرور المستخدم السابق (المشفر).';
$string['privacy:metadata:auth_oidc_prevlogin:userid'] = 'معرف المستخدم الموودل';
$string['privacy:metadata:auth_oidc_token'] = 'معلومات حول الرموز المميزة لـ OpenID Connect للمستخدمين';
$string['privacy:metadata:auth_oidc_token:authcode'] = 'رمز المصادقة للرمز المميز';
$string['privacy:metadata:auth_oidc_token:expiry'] = 'انتهاء صلاحية الرمز المميز';
$string['privacy:metadata:auth_oidc_token:idtoken'] = 'الرمز المميز لمعرف الرمز المميز';
$string['privacy:metadata:auth_oidc_token:oidcuniqid'] = 'معرف المستخدم الفريد OIDC.';
$string['privacy:metadata:auth_oidc_token:oidcusername'] = 'اسم المستخدم لمستخدم OIDC';
$string['privacy:metadata:auth_oidc_token:refreshtoken'] = 'الرمز المميز لتحديث الرمز المميز';
$string['privacy:metadata:auth_oidc_token:resource'] = 'مورد الرمز المميز';
$string['privacy:metadata:auth_oidc_token:scope'] = 'نطاق الرمز المميز';
$string['privacy:metadata:auth_oidc_token:token'] = 'الرمز المميز';
$string['privacy:metadata:auth_oidc_token:userid'] = 'معرف المستخدم للمستخدم Moodle';
$string['privacy:metadata:auth_oidc_token:username'] = 'اسم المستخدم للمستخدم الموودل';
$string['ucp_disconnect_details'] = 'سيؤدي ذلك إلى قطع حساب Moodle الخاص بك من {$a}. You\'ll تحتاج إلى إنشاء اسم مستخدم وكلمة مرور لتسجيل الدخول إلى موودل.';
$string['ucp_disconnect_title'] = '{$a} قطع الاتصال';
$string['ucp_general_intro'] = 'هنا يمكنك إدارة الاتصال الخاص بك إلى RPHT1@testthistranslate.com. إذا تم تمكينها ، ستتمكن من استخدام حسابك على RPHT2@testthistranslate.com لتسجيل الدخول إلى Moodle بدلاً من اسم مستخدم وكلمة مرور منفصلين. بمجرد الاتصال ، you\'ll لم يعد لديك لتذكر اسم المستخدم وكلمة المرور لمودل ، سيتم التعامل مع جميع تسجيل الدخول من قبل {$a}.';
$string['ucp_login_start'] = 'بدء استخدام {$a} لتسجيل الدخول إلى موودل';
$string['ucp_login_start_desc'] = 'سيؤدي ذلك إلى تبديل حسابك لاستخدام RPHT1@testthistranslate.com لتسجيل الدخول إلى Moodle. بمجرد تمكين ، سوف تقوم بتسجيل الدخول باستخدام بيانات اعتماد {$a} - لن يعمل اسم المستخدم وكلمة المرور الحاليين لـ Moodle. يمكنك فصل حسابك في أي وقت والعودة إلى تسجيل الدخول بشكل طبيعي.';
$string['ucp_login_status'] = '{$a} تسجيل الدخول هو:';
$string['ucp_login_stop'] = 'التوقف عن استخدام {$a} لتسجيل الدخول إلى موودل';
$string['ucp_login_stop_desc'] = 'أنت تستخدم حاليا RPHT1@testthistranslate.com لتسجيل الدخول إلى موودل. سيؤدي النقر فوق “إيقاف استخدام تسجيل الدخول RPHT2@testthistranslate.com” إلى قطع حساب Moodle الخاص بك من RPHT3@testthistranslate.com. لن تتمكن بعد الآن من تسجيل الدخول إلى Moodle باستخدام حسابك على {$a}. You\'ll أن يطلب منك إنشاء اسم مستخدم وكلمة مرور ، ومن ثم سوف تكون قادرة على تسجيل الدخول إلى موودل مباشرة.';
$string['ucp_o365accountconnected'] = 'هذا الحساب Office 365 متصل بالفعل بحساب Moodle آخر.';
$string['ucp_status_disabled'] = 'معطل';
$string['ucp_status_enabled'] = 'ممكّن';
$string['ucp_title'] = 'إدارة {$a}';
