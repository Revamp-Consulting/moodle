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

$string['alterlogout'] = 'URL بديل لتسجيل الخروج';
$string['alterlogout_help'] = 'عنوان URL لإعادة توجيه مستخدم بعد تشغيل كافة آليات الخروج الداخلية';
$string['anyauth'] = 'يسمح بأي نوع مصادقة';
$string['anyauth_help'] = 'نعم: السماح بتسجيل الدخول SAML لجميع المستخدمين ؟ لا: فقط المستخدمين الذين لديهم saml2 كنوع لهم.';
$string['auth_data_mapping'] = 'تعيين البيانات';
$string['auth_fieldlock_expl'] = '<p><b>قيمة القفل:</b> إذا تم تمكينها ، سيمنع مستخدمي Moodle والمشرفين من تحرير الحقل مباشرة. استخدم هذا الخيار إذا كنت تحتفظ بهذه البيانات في نظام المصادقة الخارجي. </p>';
$string['auth_fieldlockfield'] = 'قيمة القفل ({$a})';
$string['auth_fieldlocks'] = 'تأمين حقول المستخدم';
$string['auth_fieldmapping'] = 'رسم خرائط البيانات ({$a})';
$string['auth_saml2description'] = 'المصادقة باستخدام SAML2 IdP';
$string['auth_updatelocalfield'] = 'تحديث محلي ({$a})';
$string['auth_updateremotefield'] = 'تحديث خارجي ({$a})';
$string['autocreate'] = 'إنشاء تلقائي للمستخدمين';
$string['autocreate_help'] = 'إذا كان المستخدمون في IdP ولكن ليس في moodle إنشاء حساب moodle.';
$string['cannotmapfield'] = 'تعيين الاصطدام الكشف - اثنين من الحقول خرائط لنفس البند الصف {$a}';
$string['certificate'] = 'إعادة إنشاء الشهادة';
$string['certificatedetails'] = 'تفاصيل الشهادة';
$string['certificatedetailshelp'] = '<h1>SAML2 تلقائيا إنشاء محتويات الشهادة العامة</h1><p>مسار الشهادة هنا:</p>';
$string['certificate_help'] = 'إعادة إنشاء المفتاح الخاص والشهادة المستخدمة من قبل SP هذا. | < a href = \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com > عرض شهادة SP</a>';
$string['certificatelock'] = 'شهادة تأمين';
$string['certificatelock_help'] = 'سيؤدي تأمين الشهادات إلى منعها من الكتابة فوقها بمجرد إنشائها.';
$string['certificatelock_locked'] = 'الشهادة مؤمنة';
$string['certificatelock_warning'] = 'تحذير ، أنت على وشك قفل الشهادات ، هل أنت متأكد من أنك تريد القيام بذلك ؟';
$string['commonname'] = 'الاسم الشائع';
$string['countryname'] = 'بلد';
$string['debug'] = 'تصحيح الأخطاء';
$string['debug_help'] = '<p>يضيف هذا تصحيحًا إضافيًا إلى سجل المزاجية العادي | < a href = \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com > عرض تهيئة SSP</a></p>';
$string['duallogin'] = 'تسجيل الدخول المزدوج';
$string['duallogin_help'] = '<p>إذا كان على ، ثم المستخدمين سوف نرى كل من دليل وزر تسجيل الدخول SAML. إذا كان قبالة سيتم دائما اتخاذها مباشرة إلى صفحة تسجيل الدخول إدب. </p> <p>إذا كان السلبي ، ثم المستخدمين الذين تمت مصادقتهم بالفعل في IDP سيتم تسجيل الدخول تلقائيا ، وإلا سيتم إرسالها إلى صفحة تسجيل الدخول Moodle. </p> <p>إذا كان إيقاف ، ثم المشرفون لا تزال ترى صفحة تسجيل الدخول اليدوية عبر/login/index.php ؟ saml = off</p> <p>إذا كان على ، ثم الصفحات الخارجية يمكن أن تصل عميقا في موودل باستخدام saml مثل/course/view.php ؟ معرف = 45 & سامل = على</p>';
$string['errorparsingxml'] = 'خطأ في تحليل XML: {$a}';
$string['exception'] = 'استثناء SAML2: {$a}';
$string['expirydays'] = 'انتهاء الصلاحية بالأيام';
$string['idpattr'] = 'تعيين IdP';
$string['idpattr_help'] = 'أي سمة إدب يجب أن تكون مطابقة مع حقل مستخدم مودل ؟';
$string['idpmetadata'] = 'معرف البيانات الوصفية شمل أو عنوان URL شمل العام';
$string['idpmetadata_badurl'] = 'عنوان url didn\'t إرجاع أي بيانات';
$string['idpmetadata_help'] = 'لاستخدام IdPs متعددة ، أدخل كل عنوان URL للبيانات الوصفية العامة على سطر جديد. <br/>لتجاوز اسم ، ضع النص قبل http. على سبيل المثال. “اسم IDP القسري http://ssp.local/simplesaml/saml2/idp/metadata.php”';
$string['idpmetadata_invalid'] = 'وIDP XML isn\'t صالح';
$string['idpmetadata_noentityid'] = 'لا يحتوي شمل إدب على كيانيد';
$string['idpmetadatarefresh'] = 'تحديث بيانات تعريف IdP';
$string['idpmetadatarefresh_help'] = 'تشغيل مهمة مجدولة لتحديث بيانات تعريف IdP من عنوان URL لبيانات تعريف IdP';
$string['idpname'] = 'تجاوز تسمية IdP';
$string['idpnamedefault'] = 'تسجيل الدخول عبر SAML2';
$string['idpnamedefault_varaible'] = 'تسجيل الدخول عبر SAML2 ({$a})';
$string['idpname_help'] = 'على سبيل المثال myUNI - يتم الكشف عن ذلك من البيانات الوصفية وسوف تظهر على صفحة تسجيل الدخول المزدوجة (إذا تم تمكينها)';
$string['localityname'] = 'المنطقة';
$string['locked'] = 'مقفل';
$string['logdir'] = 'دليل السجل';
$string['logdirdefault'] = '/tmp/';
$string['logdir_help'] = 'سيكتب دليل السجل SSPHP إلى ، سيتم تسمية الملف simplesamlphp.log';
$string['logtofile'] = 'تمكين تسجيل الدخول إلى الملف';
$string['logtofile_help'] = 'سيؤدي تشغيل هذا إلى إعادة توجيه إخراج سجل SSPHP إلى ملف في logdir';
$string['mdlattr'] = 'رسم خريطة موودل';
$string['mdlattr_help'] = 'أي حقل مستخدم مودل يجب أن تتطابق مع سمة إدب ؟';
$string['metadatafetchfailed'] = 'فشل جلب البيانات الوصفية: {$a}';
$string['metadatafetchfailedstatus'] = 'فشل جلب البيانات الوصفية: رمز الحالة {$a}';
$string['metadatafetchfailedunknown'] = 'فشل جلب البيانات الوصفية: خطأ cURL غير معروف';
$string['nameidasattrib'] = 'كشف اسم كسمة';
$string['nameidasattrib_help'] = 'سيتم عرض مطالبة NameID إلى SSPHP كسمة باسم nameid';
$string['nameidpolicy'] = 'نهج معرف الاسم';
$string['nameidpolicy_help'] = '';
$string['noattribute'] = 'لقد قمت بتسجيل الدخول بنجاح ولكن لم نتمكن من العثور على خاصية \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com الخاصة بك لربطك بحساب في Moodle.';
$string['nouser'] = 'لقد قمت بتسجيل الدخول بنجاح كما \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ولكن ليس لديك حساب في موودل.';
$string['nullprivatecert'] = 'فشل إنشاء الشهادة الخاصة.';
$string['nullpubliccert'] = 'فشل إنشاء الشهادة العامة.';
$string['organizationalunitname'] = 'الوحدة التنظيمية';
$string['organizationname'] = 'المؤسسة';
$string['passivemode'] = 'الوضع السلبي';
$string['phone1'] = 'تلفن';
$string['phone2'] = 'الهاتف المحمول';
$string['pluginname'] = 'SAML2';
$string['regenerate_submit'] = 'إعادة إنشاء';
$string['required'] = 'هذا الحقل مطلوب';
$string['requireint'] = 'هذا الحقل مطلوب ويجب أن يكون عدد صحيح إيجابي';
$string['showidplink'] = 'عرض ارتباط IdP';
$string['showidplink_help'] = 'سيؤدي هذا إلى عرض ارتباط IdP عند تكوين الموقع.';
$string['spmetadata'] = 'بيانات التعريف SP';
$string['spmetadata_help'] = '< a href = \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com >عرض البيانات الوصفية لموفر الخدمة</a> | < a href = \'RPHT 2@testthistranslate.com ؟ download = 1\' > تحميل SP الفوقية</a> <p>قد تحتاج إلى إعطاء هذا إلى المشرف IdP لالقائمة البيضاء لك. </p>';
$string['spmetadatasign'] = 'توقيع بيانات التعريف SP';
$string['spmetadatasign_help'] = 'قم بالتوقيع على بيانات التعريف SP.';
$string['sspversion'] = 'إصدار سيمبليساملفب';
$string['stateorprovincename'] = 'الولاية أو المقاطعة';
$string['suspendeduser'] = 'لقد قمت بتسجيل الدخول بنجاح كما \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ولكن تم تعليق حسابك في Moodle.';
$string['taskmetadatarefresh'] = 'مهمة تحديث البيانات الوصفية';
$string['test_auth'] = '<a href="{$a}">اختبار هو موثقة وتسجيل الدخول</a>';
$string['test_auth_button_login'] = 'تسجيل الدخول إلى IDP';
$string['test_auth_button_logout'] = 'تسجيل خروج IdP';
$string['test_auth_str'] = 'اختبار هو موثقة وتسجيل الدخول';
$string['test_passive'] = '<a href="{$a}">اختبار باستخدام isPassive</a>';
$string['test_passive_str'] = 'اختبار باستخدام isPassive';
$string['tolower'] = 'حقيبة صغيرة';
$string['tolower_help'] = '[Ip] تطبيق الأحرف الصغيرة على سمة إدب قبل مطابقة ؟';
$string['unlocked'] = 'غير مؤمن';
$string['unlockedifempty'] = 'غير مؤمن إذا كان فارغًا';
$string['update_never'] = 'أبدا';
$string['update_oncreate'] = 'عند الإنشاء';
$string['update_onlogin'] = 'على كل تسجيل دخول';
$string['update_onupdate'] = 'عند التحديث';
$string['wrongauth'] = 'لقد قمت بتسجيل الدخول بنجاح كما \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ولكن غير مخول للوصول إلى موودل.';
