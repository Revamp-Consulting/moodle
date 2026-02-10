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

$string['auth_ldap_ad_create_req'] = 'لا يمكن إنشاء الحساب الجديد في Active Directory. تأكد من تلبية جميع متطلبات هذا للعمل (اتصال LDAPS ، ربط المستخدم بحقوق كافية ، وما إلى ذلك)';
$string['auth_ldap_attrcreators'] = 'قائمة المجموعات أو السياقات التي يسمح لأعضائها بإنشاء سمات. مجموعات متعددة منفصلة مع \' ؛ \'. عادة ما شيء مثل \'cn = المعلمين ، أوو = الموظفين ، س = myorg\'';
$string['auth_ldap_attrcreators_key'] = 'منشئي السمات';
$string['auth_ldap_auth_user_create_key'] = 'أنشاء المستخدمين خارجياً';
$string['auth_ldap_bind_dn'] = 'إذا أردت استخدام وظيفة bind-user للبحث عن مستخدمين فيمكنك تعيين ذلك هنا، كأن تحدد مثلا: \'cn=ldapuser,ou=public,o=org\'';
$string['auth_ldap_bind_dn_key'] = 'اسم مميز';
$string['auth_ldap_bind_pw'] = 'كلمة مرور bind-user';
$string['auth_ldap_bind_pw_key'] = 'كلمة مرور';
$string['auth_ldap_bind_settings'] = 'إعدادات بايند';
$string['auth_ldap_changepasswordurl_key'] = 'عنوان تغير كلمة المرور';
$string['auth_ldap_contexts'] = 'قائمة السياقات الموجود بها المستخدمين، حيث يفصل بين كل سياق وآخر بفاصلة هكذا: \'ou=users,o=org; ou=others,o=org\'';
$string['auth_ldap_contexts_key'] = 'صياغ';
$string['auth_ldap_create_context'] = 'لو مكّنت إنشاء المستخدم بتأكيد البريد الإلكترونيّ, حدّد السّياق إنشاء مستخدمون . يجب أن يكون هذا السّياق مختلف عن المستخدمين الآخرين لمنع القضايا الأمنيّة . لا تحتاج لإضافة هذا السّياق سياق الـمتغير(ldap_context-variable) مودل سيبحث عن المستخدمين من هذا السّياق تلقائيًّا';
$string['auth_ldap_create_context_key'] = 'الصياغ للمستخدمين الجدد';
$string['auth_ldap_create_error'] = 'خطأ في إنشاء مستخدم في LDAP.';
$string['auth_ldap_creators'] = 'قائمة الجماعات التى يُسْمَح لأعضائها القيام بانشاء مناهج دراسية جديدة. أفصل بين الجماعات المتعدّدة بـ ";" عادة على الشكل التالي (cn=teachers,ou=staff,o=myorg)';
$string['auth_ldap_creators_key'] = 'منشؤن';
$string['auth_ldapdescription'] = 'هذا الأسلوب يقدم التوثيق في مقابل مزود خارجي لبروتوكول الدخول على الدليل الخفيف LDAP.
إذا كان كل من اسم المستخدم وكلمة المرور صحيحا فإن نظام Moodle يقوم بإنشاء إدخال مستخدم جديد في قاعدة بياناته. ويمكن لهذه الوحدة النمطية قراءة سمات المستخدم من بروتوكول الدخول على الدليل الخفيف LDAP  وملء الحقول المطلوبة في نظام Moodle  . ولا يحتاج عند الدخول لاحقا سوى إلى التحقق من اسم المستخدم وكلمة المرور.';
$string['auth_ldap_expiration_desc'] = 'حدد \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com لتعطيل التحقق من كلمة المرور التي انتهت صلاحيتها أو يجب قراءة وقت انتهاء صلاحية كلمة المرور مباشرة من خادم LDAP.';
$string['auth_ldap_expiration_key'] = 'أنتهاء تاريخ الصلاحية';
$string['auth_ldap_expiration_warning_desc'] = 'قبل كم يوم سيتم إرسال تحذير انتهاء صلاحية كلمة المرور.';
$string['auth_ldap_expiration_warning_key'] = 'تحذير أنتهاء تاريخ الصلاحية';
$string['auth_ldap_expireattr_desc'] = 'اختياري: تجاوز السمة LDAP التي تخزن وقت انتهاء صلاحية كلمة المرور.';
$string['auth_ldap_expireattr_key'] = 'معطيات أنتهاء تاريخ الصلاحية';
$string['auth_ldapextrafields'] = 'هذه الحقول اختيارية، ويمكنك ملء بعض حقول المستخدم في نظام Moodle  مسبقا بالمعلومات من <b>حقول LDAP </b> التي تقوم بتحديدها هنا. <br />إذا تركت هذه الحقول فارغة فلن يتم نقل أي شيء من بروتوكول الدخول على الدليل الخفيف LDAP ، بل يتم استخدام الأوضاع الافتراضية الموجودة بنظام Moodle.<br />وفي كل الأحوال، فسوف يتمكن المستخدم من تعديل كل تلك الحقول بعد الدخول.';
$string['auth_ldap_graceattr_desc'] = 'اختياري: تجاوز سمة تسجيل الدخول نعمة';
$string['auth_ldap_gracelogin_key'] = 'سمة تسجيل الدخول إلى Grace';
$string['auth_ldap_gracelogins_desc'] = 'تمكين دعم تسجيل الدخول نعمة LDAP. بعد انتهاء صلاحية كلمة المرور ، يمكن للمستخدم تسجيل الدخول حتى يكون عدد تسجيل الدخول إلى نعمة 0. يؤدي تمكين هذا الإعداد إلى عرض رسالة تسجيل الدخول إلى السماح إذا انتهت صلاحية كلمة المرور.';
$string['auth_ldap_gracelogins_key'] = 'تسجيلات دخول غريس';
$string['auth_ldap_groupecreators'] = 'قائمة المجموعات أو السياقات التي يسمح لأعضائها بإنشاء مجموعات. مجموعات متعددة منفصلة مع \' ؛ \'. عادة ما شيء مثل \'cn = المعلمين ، أوو = الموظفين ، س = myorg\'';
$string['auth_ldap_groupecreators_key'] = 'منشئي المجموعة';
$string['auth_ldap_host_url'] = 'حدد مضيف برتوكول الدخول على الدليل الخفيف LDAPفي  شكل عنوان إنترنت مثل \'ldap://ldap.myorg.com/\' أو \'ldaps://ldap.myorg.com/\'';
$string['auth_ldap_host_url_key'] = 'عنوان المستضيف';
$string['auth_ldap_ldap_encoding'] = 'الترميز المستخدم من قبل خادم لداب ، على الأرجح utf-8. إذا تم تحديد LDAP v2 ، يستخدم Active Directory الترميز الذي تم تكوينه ، مثل cp1252 أو cp1250.';
$string['auth_ldap_ldap_encoding_key'] = 'ترميز إل بي أي دي';
$string['auth_ldap_login_settings'] = 'أعدادات الدخول';
$string['auth_ldap_memberattribute'] = 'حدد صفة العضو المستخدم، عندما ينتمي المستخدمون لمجموعة. عادة "عضو"';
$string['auth_ldap_memberattribute_isdn'] = 'اختياري: يتجاوز التعامل مع قيم سمة العضو ، إما 0 أو 1';
$string['auth_ldap_memberattribute_isdn_key'] = 'يستخدم سمة العضو dn';
$string['auth_ldap_memberattribute_key'] = 'سمة العضو';
$string['auth_ldap_noconnect'] = 'لداب وحدة لا يمكن الاتصال بالخادم: {$a}';
$string['auth_ldap_noconnect_all'] = 'لداب وحدة لا يمكن الاتصال بأي خوادم: {$a}';
$string['auth_ldap_noextension'] = '<em>لا يبدو أن وحدة PHP LDAP موجودة. يرجى التأكد من تثبيته وتمكينه إذا كنت ترغب في استخدام هذا المكون الإضافي المصادقة. </em>';
$string['auth_ldap_no_mbstring'] = 'تحتاج إلى ملحق مبسترينغ لإنشاء مستخدمين في أكتيف ديركتوري.';
$string['auth_ldapnotinstalled'] = 'لا يمكن استخدام مصادقة LDAP. لم يتم تثبيت وحدة PHP LDAP.';
$string['auth_ldap_objectclass'] = 'اختياري: يتجاوز objectClass المستخدمة لاسم/البحث المستخدمين على ldap_user_type. عادة ما تحتاج don\'t إلى تغيير هذا.';
$string['auth_ldap_objectclass_key'] = 'فئة الكائن';
$string['auth_ldap_opt_deref'] = 'يحدد كيفية التعامل مع الأسماء المستعارة أثناء البحث. حدد إحدى القيم التالية: “لا” (LDAP_DEREF_NEVER) أو “نعم” (LDAP_DEREF_ALWAYS)';
$string['auth_ldap_opt_deref_key'] = 'الأسماء المستعارة للإلغاء المرجعي';
$string['auth_ldap_passtype'] = 'حدد تنسيق كلمات المرور الجديدة أو المتغيرة في خادم LDAP.';
$string['auth_ldap_passtype_key'] = 'تنسيق كلمة المرور';
$string['auth_ldap_passwdexpire_settings'] = 'إعدادات انتهاء صلاحية كلمة مرور LDAP';
$string['auth_ldap_preventpassindb'] = 'حدد نعم لمنع تخزين كلمات المرور في Moodle\'s DB.';
$string['auth_ldap_preventpassindb_key'] = 'أخفاء كلمة المرور';
$string['auth_ldap_rolecontext'] = 'سياق {$a->localname}';
$string['auth_ldap_rolecontext_help'] = 'سياق LDAP المستخدمة لتحديد تعيين <i>{$a->localname}</i> . مجموعات متعددة منفصلة مع \' ؛ \'. عادة ما يكون شيئا مثل “cn = {$a->shortname} ، أوو = الموظفين ، س = myorg”.';
$string['auth_ldap_search_sub'] = 'ضع قيمة <> 0 إذا أردت أن تبحث عن مستخدمين من سياقات فرعية.';
$string['auth_ldap_search_sub_key'] = 'البحث في السياقات الفرعية';
$string['auth_ldap_server_settings'] = 'إعدادات مزود LDAP';
$string['auth_ldap_suspended_attribute'] = 'اختياري: عند توفير سيتم استخدام هذه السمة لتمكين/تعليق حساب المستخدم الذي تم إنشاؤه محليًا.';
$string['auth_ldap_suspended_attribute_key'] = 'السمة المعلقة';
$string['auth_ldap_unsupportedusertype'] = 'المصادقة: ldap user_create () لا يدعم نوع المستخدم المحدد: {$a}';
$string['auth_ldap_update_userinfo'] = 'تحديث معلومات المستخدم (الاسم الأول، الاسم الأخير، العنوان، …) من برتوكول الدخول على الدليل الخفيف  LDAPإلى نظام Moodle . أنظر /auth/ldap/attr_mappings.php للحصول على معلومات عن التخطيط';
$string['auth_ldap_user_attribute'] = 'الوصف المستخدم لتسمية/البحث عن المستخدمين، وغالبا ما يكون \'cn\'.';
$string['auth_ldap_user_attribute_key'] = 'سمة المستخدم';
$string['auth_ldap_user_exists'] = 'اسم مستخدم LDAP موجود مسبقاً.';
$string['auth_ldap_user_settings'] = 'أعدادات البحث عن مستخدم';
$string['auth_ldap_user_type'] = 'حدد كيفية تخزين المستخدمين في LDAP. يحدد هذا الإعداد أيضا كيفية انتهاء صلاحية تسجيل الدخول ، وتسجيل الدخول نعمة وإنشاء المستخدم سوف تعمل.';
$string['auth_ldap_user_type_key'] = 'نوع المستخدم';
$string['auth_ldap_usertypeundefined'] = 'config.user_type غير محدد أو الدالة ldap_expirationtime2unix لا يدعم النوع المحدد!';
$string['auth_ldap_usertypeundefined2'] = 'config.user_type غير محدد أو الدالة ldap_unixi2expirationtime لا يدعم النوع المحدد!';
$string['auth_ldap_version'] = 'أصدار نظام الـ LDAP المستخدم في خادمك';
$string['auth_ldap_version_key'] = 'لإصدار';
$string['auth_ntlmsso'] = 'نتلم سو';
$string['auth_ntlmsso_enabled'] = 'تعيين إلى نعم لمحاولة تسجيل الدخول المفرد مع مجال NTLM. <strong>ملاحظة:</strong> يتطلب هذا إعدادًا إضافيًا على خادم الويب للعمل ، راجع <a href="http://docs.moodle.org/en/NTLM_authentication">http://docs.moodle.org/en/NTLM_authentication</a>';
$string['auth_ntlmsso_enabled_key'] = 'تمكين';
$string['auth_ntlmsso_ie_fastpath'] = 'تعيين لتمكين المسار السريع NTLM SSO (يتجاوز خطوات معينة إذا كان المتصفح client\'s هو MS Internet Explorer).';
$string['auth_ntlmsso_ie_fastpath_attempt'] = 'محاولة NTLM مع جميع المتصفحات';
$string['auth_ntlmsso_ie_fastpath_key'] = 'مس إي المسار السريع ؟';
$string['auth_ntlmsso_ie_fastpath_yesattempt'] = 'نعم ، حاول NTLM المتصفحات الأخرى';
$string['auth_ntlmsso_ie_fastpath_yesform'] = 'نعم ، جميع المتصفحات الأخرى تستخدم نموذج تسجيل الدخول القياسي';
$string['auth_ntlmsso_maybeinvalidformat'] = 'غير قادر على استخراج اسم المستخدم من رأس REMOTE_USER. هل التنسيق الذي تم تكوينه صحيح ؟';
$string['auth_ntlmsso_missing_username'] = 'يجب تحديد% username% على الأقل بتنسيق اسم المستخدم البعيد';
$string['auth_ntlmsso_remoteuserformat'] = 'إذا اخترت \'NTLMRPHTQ @testthistranslatequote .com في \'Authentication ، يمكنك تحديد تنسيق اسم المستخدم عن بعد هنا. إذا تركت هذا فارغًا ، فسيتم استخدام تنسيق اسم المستخدم الافتراضي DOMAIN \\. يمكنك استخدام العنصر النائب <b>%domain%</b> الاختياري لتحديد مكان ظهور اسم المجال ، والعنصر النائب <b>% username%</b> الإلزامي لتحديد مكان ظهور اسم المستخدم. <br /><br />بعض التنسيقات المستخدمة على نطاق واسع هي <tt>٪ المجال ٪ \\ ٪ اسم المستخدم ٪</tt> (مايكروسوفت ويندوز الافتراضي) ، <tt>٪ المجال ٪ / ٪ اسم المستخدم</tt> <tt>٪ ، ٪ المجال ٪ + ٪ اسم المستخدم ٪</tt> وفقط <tt>٪ اسم المستخدم ٪</tt> (إذا لم يكن هناك جزء المجال).';
$string['auth_ntlmsso_remoteuserformat_key'] = 'تنسيق اسم المستخدم البعيد';
$string['auth_ntlmsso_subnet'] = 'إذا تم تعيينها ، فإنه سيحاول فقط SSO مع العملاء في هذه الشبكة الفرعية. التنسيق: xxx.xxx.xxx.xxx/قناع البت. منفصلة شبكات فرعية متعددة مع \' ، \' (فاصلة).';
$string['auth_ntlmsso_subnet_key'] = 'الشبكة الفرعية';
$string['auth_ntlmsso_type'] = 'طريقة المصادقة التي تم تكوينها في خادم الويب لمصادقة المستخدمين (في حالة الشك ، اختر NTLM)';
$string['auth_ntlmsso_type_key'] = 'نوع المصادقة';
$string['cannotmaprole'] = 'لا يمكن تعيين الدور \'{$a->rolename}\' لأن اسمه القصير \'{$a->shortname}\' طويل جداً و/أو يحتوي على واصلات. للسماح بتعيين الاسم القصير ، يجب تقليل الاسم القصير إلى حد أقصى من {$a->charlimit} أحرف وأي واصلات إزالتها. <a href="{$a->link}">تحرير الدور</a>';
$string['connectingldap'] = 'جاري الاتصال بملقم LDAP...';
$string['connectingldapsuccess'] = 'كان الاتصال بخادم LDAP ناجحًا';
$string['creatingtemptable'] = 'إنشاء جدول مؤقت {$a}';
$string['didntfindexpiretime'] = 'password_expire () didn\'t العثور على وقت انتهاء الصلاحية.';
$string['didntgetusersfromldap'] = 'لم تحصل على أي مستخدمين من لداب — خطأ ؟ — الخروج';
$string['gotcountrecordsfromldap'] = 'حصلت على سجلات {$a} من لداب';
$string['ldapnotconfigured'] = 'لم يتم تكوين عنوان url مضيف LDAP حاليًا';
$string['morethanoneuser'] = 'تم العثور على أكثر من سجل مستخدم واحد في LDAP. باستخدام السجل الأول فقط.';
$string['needbcmath'] = 'تحتاج إلى ملحق BCMath لاستخدام التحقق من كلمة المرور منتهية الصلاحية مع Active Directory.';
$string['needmbstring'] = 'تحتاج إلى ملحق مبسترينغ لتغيير كلمات المرور في أكتيف ديركتوري';
$string['nodnforusername'] = 'خطأ في user_update_password (). لا يوجد اسم لـ: {$a->username}';
$string['noemail'] = 'تمت محاولة إرسال بريد إلكتروني لك ولكنها فشلت';
$string['notcalledfromserver'] = 'لا ينبغي أن يسمى من خادم الويب!';
$string['noupdatestobedone'] = 'لا توجد تحديثات يجب القيام بها';
$string['nouserentriestoremove'] = 'لا توجد إدخالات المستخدم المراد إزالتها';
$string['nouserentriestorevive'] = 'لا توجد إدخالات مستخدم ليتم إحياؤها';
$string['nouserstobeadded'] = 'لا توجد إدخالات المستخدم المراد إضافتها';
$string['ntlmsso_attempting'] = 'جاري محاولة تسجيل الدخول المفرد عبر NTLM...';
$string['ntlmsso_failed'] = 'فشل تسجيل الدخول التلقائي ، حاول صفحة تسجيل الدخول العادية...';
$string['ntlmsso_isdisabled'] = 'تم تعطيل NTLM SSO.';
$string['ntlmsso_unknowntype'] = 'نوع ntlmsso غير معروف!';
$string['pagedresultsnotsupp'] = 'نتائج LDAP مقسم إلى صفحات غير معتمدة (إما إصدار PHP الخاص بك يفتقر إلى الدعم ، قمت بتكوين Moodle لاستخدام بروتوكول LDAP الإصدار 2 أو Moodle لا يمكن الاتصال بخادم LDAP لمعرفة ما إذا كان الدعم المقسم إلى صفحات متاح.)';
$string['pagesize'] = 'تأكد من أن هذه القيمة أصغر من حد مجموعة نتائج خادم LDAP (الحد الأقصى لعدد الإدخالات التي يمكن إرجاعها في استعلام واحد)';
$string['pagesize_key'] = 'حجم الصفحة';
$string['pluginname'] = 'استخدم مزود LDAP';
$string['pluginnotenabled'] = 'لم يتم تمكين البرنامج المساعد!';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لمصادقة خادم LDAP بتخزين أي بيانات شخصية.';
$string['renamingnotallowed'] = 'إعادة تسمية المستخدم غير مسموح بها في LDAP';
$string['rootdseerror'] = 'خطأ في الاستعلام عن rootDSE لـ Active Directory';
$string['start_tls'] = 'استخدام خدمة LDAP العادية (المنفذ 389) مع تشفير TLS';
$string['start_tls_key'] = 'استخدام TLS';
$string['syncroles'] = 'مزامنة أدوار النظام من LDAP';
$string['synctask'] = 'يقوم مستخدمو LDAP بمزامنة مهمة';
$string['systemrolemapping'] = 'تعيين دور النظام';
$string['updatepasserror'] = 'خطأ في user_update_password (). رمز الخطأ: {$a->errno} ؛ سلسلة الأخطاء: {$a->errstring}';
$string['updatepasserrorexpire'] = 'خطأ في user_update_password () عند قراءة وقت انتهاء صلاحية كلمة المرور. رمز الخطأ: {$a->errno} ؛ سلسلة الأخطاء: {$a->errstring}';
$string['updatepasserrorexpiregrace'] = 'خطأ في user_update_password () عند تعديل وقت انتهاء الصلاحية و/أو تسجيل الدخول نعمة. رمز الخطأ: {$a->errno} ؛ سلسلة الأخطاء: {$a->errstring}';
$string['updateremfail'] = 'حدث خطأ أثناء تحديث سجل LDAP. رمز الخطأ: {$a->errno} ؛ سلسلة الخطأ: {$a->errstring}<br/>مفتاح (+ + +) - قيمة الموودل القديمة: + + @testthistranslatequote .com القيمة الجديدة: \'RPHT 5@testthistranslate.comRPHTQ @ تستيستيستيستيسترانسلاتيكو دوت كوم';
$string['updateremfailamb'] = 'فشل تحديث LDAP بحقل غامض {$a->key} ؛ قيمة المزاجية القديمة: \'RPHT ، @testthistranslatequote .com ، قيمة جديدة:';
$string['updateremfailfield'] = 'فشل تحديث LDAP بحقل غير موجود (\'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com). مفتاح ({$a->key}) - قيمة الموودل القديمة: \'RPHT ، @testthistranslatequote .com القيمة الجديدة:';
$string['updateusernotfound'] = 'تعذر العثور على المستخدم أثناء التحديث خارجياً. التفاصيل التالية: قاعدة البحث: \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ؛ مرشح البحث: (objectClass = *) ؛ سمات البحث:';
$string['useracctctrlerror'] = 'حدث خطأ في الحصول على وسيركونكترول لـ {$a}';
$string['user_activatenotsupportusertype'] = 'المصادقة: ldap user_activate () لا يدعم نوع المستخدم المحدد: {$a}';
$string['user_disablenotsupportusertype'] = 'المصادقة: ldap user_disable () لا يدعم نوع المستخدم المحدد: {$a}';
$string['userentriestoadd'] = 'إدخالات المستخدم المراد إضافتها: {$a}';
$string['userentriestoremove'] = 'إدخالات المستخدم المراد إزالتها: {$a}';
$string['userentriestorevive'] = 'إدخالات المستخدم المراد إحياؤها: {$a}';
$string['userentriestoupdate'] = 'إدخالات المستخدم التي سيتم تحديثها: {$a}';
$string['usernotfound'] = 'لم يتم العثور على المستخدم في LDAP';
