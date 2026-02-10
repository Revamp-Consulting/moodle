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

$string['auth_battlenetclientid'] = 'يمكن إنشاء معرف العميل الخاص بك/سر في <a href="https://dev.battle.net/apps/mykeys" target="_blank">موقع Battle.net API</a>. أدخل الإعدادات التالية عند إنشاء تطبيق (لاحظ أن Battle.net يدعم فقط عنوان url https ، لذلك يجب أن يدعم موقع Moodle https): موقع <br/>الويب: {$a->siteurl} <br/>تسجيل عنوان url الخاص باستدعاء: {$a->callbackurl} [يجب أن يكون عنوان url HTTPS وإلا سترفض Battle.net تسجيل الدخول في] <br/>الامتيازات: ستاركرافت II';
$string['auth_battlenetclientid_key'] = 'مفتاح Battle.net';
$string['auth_battlenetclientsecret'] = '';
$string['auth_battlenetclientsecret_key'] = 'Battle.net سر';
$string['auth_dropboxclientid'] = 'يتم إنشاء مفتاح/سر التطبيق الخاص بك في <a href="https://www.dropbox.com/developers/apps" target="_blank">وحدة تحكم التطبيق دروببوإكس</a>. أدخل الإعدادات التالية عند إنشاء تطبيق (لاحظ أن Dropbox يدعم فقط عنوان url https ، لذلك يجب أن يدعم موقع Moodle https): موقع <br/>التطبيق على الويب: {$a->siteurl} <br/>إعادة توجيه URI: {$a->callbackurl}';
$string['auth_dropboxclientid_key'] = 'مفتاح التطبيق دروببوإكس';
$string['auth_dropboxclientsecret'] = '';
$string['auth_dropboxclientsecret_key'] = 'Dropbox التطبيق السري';
$string['auth_facebookclientid'] = 'يمكن إنشاء معرف التطبيق/سر التطبيق الخاص بك في <a href="https://developers.facebook.com/apps/" target="_blank">صفحة المطور الفيسبوك</a>الخاص بك: <br/>إضافة تطبيق جديد > موقع الويب > أدخل اسم الموقع الخاص بك كاسم التطبيق > إنشاء معرف التطبيق الفيسبوك الجديد > أدخل URL الموقع - لا حاجة لإدخال URL المحمول > في صفحة التأكيد ، انظر لرابط “تخطي إلى لوحة تحكم المطور” > في لوحة معلومات التطبيق ، يجب أن تجد المعرف / السري > الإعدادات > متقدم > أدخل عنوان URL <br/>لموقع URI لإعادة توجيه OAuth صالح: {$a->siteurl} مجالات <br/>التطبيق: {$a->sitedomain} <br/>صالح OAuth إعادة توجيه URI: <br/>';
$string['auth_facebookclientid_key'] = 'معرف التطبيق الفيسبوك';
$string['auth_facebookclientsecret'] = '';
$string['auth_facebookclientsecret_key'] = 'الفيسبوك التطبيق السري';
$string['auth_githubclientid'] = 'يمكن إنشاء معرف العميل/سر الخاص بك في <a href="https://github.com/settings/applications/new" target="_blank">صفحة تطبيق تسجيل جيثب الخاص بك: عنوان ورل الصفحة <br/></a>الرئيسية: {$a->siteurl} عنوان ورل رد الاتصال <br/>التخويل: {$a->callbackurl}';
$string['auth_githubclientid_key'] = 'معرف عميل جيثب';
$string['auth_githubclientsecret'] = '';
$string['auth_githubclientsecret_key'] = 'جيثب عميل سر';
$string['auth_googleclientid'] = 'يمكن إنشاء معرف عميلك / سر في <a href="https://code.google.com/apis/console" target="_blank">واجهة برمجة تطبيقات وحدة تحكم Google</a>: <br/> Project > APIS & AUTH > بيانات الاعتماد > إنشاء معرف عميل جديد > تطبيق <br/> ويب أصول جافا سكريبت المعتمدة: {$a->jsorigins} عنوان URI <br/> المعتمد لإعادة التوجيه: {$a->redirecturls} <br/> تحتاج أيضا إلى <strong>تمكين “غوغل + أبي”</strong> في المشروع > أبيس و أوث > واجهات برمجة التطبيقات';
$string['auth_googleclientid_key'] = 'معرف عميل Google';
$string['auth_googleclientsecret'] = '';
$string['auth_googleclientsecret_key'] = 'سر عميل Google';
$string['auth_googleipinfodbkey'] = 'IPinfoDB هي خدمة تمكنك من معرفة ما هو بلد ومدينة الزائر. هذا الإعداد اختياري. يمكنك الاشتراك في <a href="http://www.ipinfodb.com/register.php">IPinfoDB</a> للحصول على مفتاح مجاني. <br/> الموقع الإلكتروني: {$a->website}';
$string['auth_googleipinfodbkey_key'] = 'مفتاح IPinfoDB';
$string['auth_googleoauth2description'] = 'السماح للمستخدم بالاتصال بالموقع مع موفر مصادقة خارجي: غوغل/فيس بوك/ويندوز لايف. في المرة الأولى التي يتصل فيها المستخدم بموفر مصادقة ، يتم إنشاء حساب جديد. منع إنشاء الحساب (إعداد مسؤول authpreventaccountإنشاء) عند المصادقة <b>يجب</b> إلغاء تعيين.';
$string['auth_googlesettings'] = 'إعدادات';
$string['auth_googleuserprefix'] = 'سيبدأ اسم المستخدم user\'s الذي تم إنشاؤه بهذه البادئة. على موقع Moodle الأساسي تحتاج إلى تغييره don\'t.';
$string['auth_googleuserprefix_key'] = 'بادئة اسم المستخدم';
$string['auth_linkedinclientid'] = 'يمكن إنشاء مفاتيح API/Secret الخاصة بك في <a href="https://www.linkedin.com/secure/developer" target="_blank">صفحة تطبيق تسجيل Linkedin</a>: عنوان URL <br/>لموقع الويب: {$a->siteurl} <br/>OAuth 2.0 قبول عنوان URL لإعادة التوجيه: {$a->callbackurl}';
$string['auth_linkedinclientid_key'] = 'مفتاح واجهة برمجة تطبيقات ينكدين';
$string['auth_linkedinclientsecret'] = '';
$string['auth_linkedinclientsecret_key'] = 'مفتاح لينكدين السري';
$string['auth_messengerclientid'] = 'يمكن إنشاء معرف العميل/سر الخاص بك في <a href="https://account.live.com/developers/applications" target="_blank">صفحة تطبيقات ويندوز لايف</a>الخاصة بك: <br/>إعادة توجيه المجال: {$a->domain}';
$string['auth_messengerclientid_key'] = 'معرف عميل رسول';
$string['auth_messengerclientsecret'] = '';
$string['auth_messengerclientsecret_key'] = 'سر عميل رسول';
$string['auth_microsoftclientid'] = 'يمكن إنشاء معرف العميل/سر الخاص بك في <a href="https://apps.dev.microsoft.com/" target="_blank">بوابة تسجيل تطبيقات Microsoft</a>: <br />إعادة توجيه URI: {$a->callbackurl}';
$string['auth_microsoftclientid_key'] = 'معرف التطبيق الخاص بـ Microsoft v2';
$string['auth_microsoftclientsecret'] = '';
$string['auth_microsoftclientsecret_key'] = 'سر تطبيق مايكروسوفت v2';
$string['auth_sign-in_with'] = 'تسجيل الدخول عبر {$a->providername}';
$string['auth_vkclientid'] = 'يمكن إنشاء معرف التطبيق والمفاتيح السرية في <a href="https://vk.com/editapp?act=create" target="_blank">صفحة مطوري VK</a>. النطاق<br/> الأساسي: {$a->siteurl} (بدون http: / /) عنوان<br/> الموقع: {$a->callbackurl}';
$string['auth_vkclientid_key'] = 'معرف التطبيق VK';
$string['auth_vkclientsecret'] = '';
$string['auth_vkclientsecret_key'] = 'سر التطبيق VK';
$string['couldnotauthenticate'] = 'فشلت المصادقة - الرجاء محاولة تسجيل الدخول مرة أخرى.';
$string['couldnotauthenticateuserlogin'] = 'خطأ أسلوب المصادقة. <br/> يرجى محاولة تسجيل الدخول مرة أخرى باستخدام اسم المستخدم وكلمة المرور الخاصة بك. <br/> <br/> <a href="{$a->loginpage}">حاول مرة أخرى</a>. <br/> <a href="{$a->forgotpass}">نسيت كلمة المرور</a>؟';
$string['couldnotgetgoogleaccesstoken'] = 'أرسل لنا موفر المصادقة خطأ في الاتصال. الرجاء محاولة تسجيل الدخول مرة أخرى.';
$string['emailaddressmustbeverified'] = 'لم يتم التحقق من عنوان البريد الإلكتروني الخاص بك بواسطة طريقة المصادقة التي حددتها. من المحتمل أنك نسيت النقر على رابط “التحقق من عنوان البريد الإلكتروني” الذي كان يجب على Google أو Facebook إرساله إليك أثناء اشتراكك في خدمتهما.';
$string['faileduserdetails'] = 'نجح الموقع في الاتصال بالموفر المحدد ولكنه فشل في استرداد تفاصيل المستخدم. إذا كنت تستخدم Google ، فتحقق من تمكين مسؤول موقعك واجهة برمجة تطبيقات Google + في وحدة تحكم مطوري Google. هذا هو السبب الأكثر شيوعا لهذا الخطأ.';
$string['microsoft_failure'] = 'لم يتلق رمز تفويض من ملقمات Microsoft.';
$string['moreproviderlink'] = 'تسجيل الدخول مع خدمة أخرى.';
$string['noaccountyet'] = 'ليس لديك إذن لاستخدام الموقع حتى الآن. يرجى الاتصال بالمسؤول واطلب منه تفعيل حسابك.';
$string['oauth2displaybuttons'] = 'عرض الأزرار على صفحة تسجيل الدخول';
$string['oauth2displaybuttonshelp'] = 'عرض أزرار الشعار Google/Facebook/... في الجزء العلوي من صفحة تسجيل الدخول. إذا كنت ترغب في وضع الأزرار نفسك في صفحة تسجيل الدخول الخاصة بك ، يمكنك إبقاء هذا الخيار معطلاً وإضافة التعليمات البرمجية التالية: {$a}';
$string['othermoodle'] = 'مصادقة الموودل الأخرى';
$string['pluginname'] = 'Oauth2';
$string['signinwithanaccount'] = 'تسجيل الدخول عبر {$a}';
$string['stattitle'] = 'إحصاءات تسجيل الدخول للأيام {$a->periodindays} الأخيرة (بدءا من تثبيت البرنامج المساعد / وقت الترقية)';
$string['supportmaintenance'] = 'بدءًا من Moodle 3.3 ، سيتم دعم Oauth2 في جوهر Moodle. نحن نشجعك بشدة على الترقية إلى Moodle 3.3 واستخدام المساعد (ق) المصادقة الأساسية Oauth2. لا يتم استخدام هذا البرنامج المساعد من قبل المشرف لذلك عندما تنشأ علة حرجة تحتاج إلى الاعتماد على المجتمع للعثور على إصلاح. من المرجح جدا أن يتم حل مشكلة مماثلة تحدث على جوهر مودل أسرع بكثير من قبل مودل. يرجى فهم أنك تستخدم ملحق طرف ثالث لإدارة مصادقة المستخدمين. عندما تحدث مشاكل مع البرنامج المساعد المصادقة فإنها ليست طفيفة أبدا.';
$string['unknownfirstname'] = 'اسم أول غير معروف';
$string['unknownlastname'] = 'اسم العائلة غير معروف';
