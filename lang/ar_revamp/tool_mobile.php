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

$string['adodbdebugwarning'] = 'تم تمكين تصحيح أخطاء ADOdb. يجب تعطيله في مصادقة قاعدة البيانات الخارجية أو إعدادات البرنامج المساعد تسجيل قاعدة البيانات الخارجية.';
$string['androidappid'] = 'الروبوت app\'s معرف فريد';
$string['androidappid_desc'] = 'قد يتم ترك هذا الإعداد كافتراضي ما لم يكن لديك تطبيق Android مخصص.';
$string['apppolicy'] = 'عنوان URL لسياسة التطبيق';
$string['apppolicy_help'] = 'عنوان URL لسياسة لمستخدمي التطبيق المسرودة في صفحة حول في التطبيق. إذا ترك الحقل فارغًا ، فسيتم استخدام عنوان URL لسياسة الموقع بدلاً من ذلك.';
$string['autologinkeygenerationlockout'] = 'تم حظر إنشاء مفتاح تسجيل الدخول التلقائي. يجب الانتظار لمدة 6 دقائق بين الطلبات.';
$string['autologinnotallowedtoadmins'] = 'لا يسمح بتسجيل الدخول التلقائي لمسؤولي الموقع.';
$string['cachedef_plugininfo'] = 'هذا يخزن قائمة الإضافات مع إضافات المحمول';
$string['clickheretolaunchtheapp'] = 'انقر هنا إذا كان التطبيق لا يفتح تلقائيا.';
$string['configmobilecssurl'] = 'ملف CSS لتخصيص واجهة التطبيق المحمول الخاص بك.';
$string['customlangstrings'] = 'سلاسل لغة مخصصة';
$string['customlangstrings_desc'] = 'الكلمات والعبارات المعروضة في التطبيق يمكن تخصيصها هنا. أدخل كل سلسلة لغة مخصصة على سطر جديد بالتنسيق: معرف السلسلة ، سلسلة اللغة المخصصة ورمز اللغة ، مفصولة بأحرف الأنابيب. على سبيل المثال: <pre> mm.user.student | المتعلم | en mm.user.student | Aprendiz | es </pre> للحصول على قائمة كاملة من معرفات السلسلة ، راجع الوثائق.';
$string['custommenuitems'] = 'عناصر القائمة المخصصة';
$string['custommenuitems_desc'] = 'يمكن إضافة عناصر إضافية إلى القائمة الرئيسية app\'s عن طريق تحديدها هنا. أدخل كل عنصر من عناصر القائمة المخصصة على سطر جديد بالتنسيق: نص العنصر ، رابط URL ، طريقة فتح الارتباط ورمز اللغة (اختياري ، لعرض العنصر لمستخدمي اللغة المحددة فقط) ، مفصولة بأحرف الأنابيب. طرق فتح الارتباط هي: التطبيق (للربط بنشاط مدعوم من قبل التطبيق) ، inappbrowser (لفتح رابط في متصفح دون مغادرة التطبيق) ، المتصفح (لفتح الرابط في المتصفح الافتراضي للجهاز خارج التطبيق) ومضمن (لعرض الرابط في iframe في صفحة جديدة في التطبيق). على سبيل المثال: <pre> مساعدة التطبيق | https://someurl.xyz/help|inappbrowser درجاتي | https://someurl.xyz/local/mygrades/index.php|embedded|en Mis calificaciones | </pre>';
$string['disabledfeatures'] = 'ميزات معطلة';
$string['disabledfeatures_desc'] = 'حدد هنا الميزات التي تريد تعطيلها في تطبيق الجوال لموقعك. يرجى ملاحظة أن بعض الميزات المذكورة هنا يمكن تعطيلها بالفعل من خلال إعدادات الموقع الأخرى. سيكون لديك لتسجيل الخروج وتسجيل الدخول مرة أخرى في التطبيق لرؤية التغييرات.';
$string['displayerrorswarning'] = 'تم تمكين رسائل تصحيح الأخطاء (debugdisplay). يجب تعطيلها.';
$string['downloadcourse'] = 'تحميل الدورة التدريبية';
$string['downloadcourses'] = 'تحميل الدورات';
$string['enablesmartappbanners'] = 'تمكين لافتات التطبيقات';
$string['enablesmartappbanners_desc'] = 'إذا تم تمكين ، سيتم عرض لافتة تروج لتطبيق الجوال عند الوصول إلى الموقع باستخدام متصفح الجوال.';
$string['forcedurlscheme'] = 'إذا كنت ترغب في السماح بفتح تطبيقك ذو العلامات التجارية المخصصة فقط عبر نافذة المتصفح ، فحدد مخطط عنوان URL الخاص به هنا ؛ وإلا اترك الحقل فارغًا.';
$string['forcedurlscheme_key'] = 'مخطط URL';
$string['forcelogout'] = 'فرض تسجيل الخروج';
$string['forcelogout_desc'] = 'إذا تم تمكين ، يتم استبدال خيار التطبيق \'Change site\' بـ. يؤدي هذا إلى تسجيل خروج المستخدم بالكامل. ثم يجب عليهم إعادة إدخال كلمة المرور الخاصة بهم في المرة القادمة التي يرغبون في الوصول إلى الموقع.';
$string['getmoodleonyourmobile'] = 'احصل على تطبيق الجوال';
$string['httpsrequired'] = 'مطلوب HTTPS';
$string['insecurealgorithmwarning'] = 'يبدو أن شهادة HTTPS تستخدم خوارزمية غير آمنة للتوقيع (SHA-1). الرجاء محاولة تحديث الشهادة.';
$string['invalidcertificatechainwarning'] = 'يبدو أن سلسلة الشهادات غير صالحة.';
$string['invalidcertificateexpiredatewarning'] = 'يبدو أن شهادة HTTPS للموقع قد انتهت صلاحيتها.';
$string['invalidcertificatestartdatewarning'] = 'يبدو أن شهادة HTTPS للموقع غير صالحة بعد (مع تاريخ البدء في المستقبل).';
$string['invalidprivatetoken'] = 'رمز مميز خاص غير صالح. يجب ألا يكون الرمز المميز فارغًا أو يتم تمريره عبر معلمة GET.';
$string['invaliduserquotawarning'] = 'يتم تعيين الحصة النسبية للمستخدم (userquota) إلى رقم غير صالح. يجب تعيينه إلى رقم صالح (قيمة صحيحة) في إعدادات أمان الموقع.';
$string['iosappid'] = 'دائرة الرقابة الداخلية app\'s معرف فريد';
$string['iosappid_desc'] = 'قد يتم ترك هذا الإعداد كافتراضي ما لم يكن لديك تطبيق iOS مخصص.';
$string['loginintheapp'] = 'عبر التطبيق';
$string['logininthebrowser'] = 'عبر نافذة المتصفح (لملحقات SSO)';
$string['loginintheembeddedbrowser'] = 'عبر متصفح مضمن (لملحقات SSO)';
$string['mainmenu'] = 'القائمة الرئيسية';
$string['mobileapp'] = 'تطبيق الجوال';
$string['mobileappconnected'] = 'تطبيق الجوال متصل';
$string['mobileappearance'] = 'مظهر الهاتف المحمول';
$string['mobileappenabled'] = 'يحتوي هذا الموقع على إمكانية الوصول إلى تطبيق الجوال. <br /><a href="{$a}">قم بتنزيل تطبيق الجوال</a>.';
$string['mobileauthentication'] = 'مصادقة الجوال';
$string['mobilecssurl'] = 'المغلق';
$string['mobilefeatures'] = 'ميزات الهاتف المحمول';
$string['mobilenotificationsdisabledwarning'] = 'لم يتم تمكين إشعارات الأجهزة المحمولة. يجب تمكينها في “إدارة مخرجات الرسائل”.';
$string['mobilesettings'] = 'إعدادات الجوال';
$string['offlineuse'] = 'استخدام دون اتصال';
$string['pluginname'] = 'أدوات تطبيق Moodle';
$string['pluginnotenabledorconfigured'] = 'لم يتم تمكين البرنامج المساعد أو تكوينه.';
$string['privacy:metadata:core_userkey'] = 'مفاتيح User\'s المستخدمة لإنشاء مفتاح تسجيل الدخول التلقائي للمستخدم الحالي.';
$string['privacy:metadata:preference:tool_mobile_autologin_request_last'] = 'تاريخ آخر طلب لمفتاح تسجيل الدخول التلقائي. بين كل طلب مطلوب 6 دقائق.';
$string['remoteaddons'] = 'الوظائف الإضافية عن بعد';
$string['selfsignedoruntrustedcertificatewarning'] = 'يبدو أن شهادة HTTPS موقعة ذاتيًا أو غير موثوق بها. سيعمل تطبيق الجوال فقط مع المواقع الموثوق بها.';
$string['setuplink'] = 'صفحة تنزيل التطبيق';
$string['setuplink_desc'] = 'URL للصفحة مع وصلات لتحميل التطبيق المحمول من المتجر وجوجل اللعب.';
$string['smartappbanners'] = 'لافتات التطبيقات';
$string['typeoflogin'] = 'نوع تسجيل الدخول';
$string['typeoflogin_desc'] = 'إذا كان الموقع يستخدم طريقة مصادقة SSO ، ثم حدد من خلال نافذة المتصفح أو من خلال متصفح مضمن. يوفر متصفح مضمن تجربة مستخدم أفضل ، على الرغم من أنه يعمل doesn\'t مع جميع الإضافات SSO.';

// Text not changed
