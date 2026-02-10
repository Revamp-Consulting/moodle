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

$string['authconfirm'] = 'سيمنح هذا الإجراء حق الوصول الدائم لواجهة برمجة التطبيقات إلى Moodle للحساب المصادق عليه. ويهدف هذا إلى أن تستخدم كحساب نظام لإدارة الملفات المملوكة من قبل مودل.';
$string['authconnected'] = 'حساب النظام متصل الآن للوصول دون اتصال';
$string['authnotconnected'] = 'لم يتم توصيل حساب النظام للوصول دون اتصال';
$string['configured'] = 'تم تكوين';
$string['configuredstatus'] = 'تم تكوين';
$string['connectsystemaccount'] = 'الاتصال بحساب نظام';
$string['createfromtemplate'] = 'إنشاء خدمة OAuth 2 من قالب';
$string['createfromtemplatedesc'] = 'اختر أحد قوالب خدمة OAuth 2 أدناه لإنشاء خدمة OAuth ذات تكوين صالح لأحد أنواع الخدمة المعروفة. سيؤدي ذلك إلى إنشاء خدمة OAuth 2 ، مع جميع نقاط النهاية الصحيحة والمعلمات المطلوبة للمصادقة ، على الرغم من أنك ستظل بحاجة إلى إدخال معرف العميل والسر للخدمة الجديدة قبل أن يمكن استخدامها.';
$string['createnewendpoint'] = 'إنشاء نقطة نهاية جديدة للمصدر “{$a}”';
$string['createnewfacebookissuer'] = 'إنشاء خدمة جديدة على الفيسبوك';
$string['createnewgoogleissuer'] = 'إنشاء خدمة Google جديدة';
$string['createnewissuer'] = 'إنشاء خدمة مخصصة جديدة';
$string['createnewmicrosoftissuer'] = 'إنشاء خدمة Microsoft جديدة';
$string['createnewnextcloudissuer'] = 'إنشاء خدمة Nextcloud جديدة';
$string['createnewuserfieldmapping'] = 'إنشاء تعيين حقل مستخدم جديد للمصدر “{$a}”';
$string['deleteconfirm'] = 'هل تريد بالتأكيد حذف مصدر الهوية "{$a} “؟ ستتوقف أي مكونات إضافية تعتمد على هذا المصدر عن العمل.';
$string['deleteendpointconfirm'] = 'هل تريد بالتأكيد حذف نقطة النهاية “{$a->endpoint}” للمصدر "{$a->issuer} “؟ أي ملحقات تعتمد على نقطة النهاية هذه ستتوقف عن العمل.';
$string['deleteuserfieldmappingconfirm'] = 'هل تريد بالتأكيد حذف تعيين حقل المستخدم للمصدر "{$a} “؟';
$string['discovered'] = 'نجاح اكتشاف الخدمة';
$string['discovered_help'] = 'اكتشاف يعني أنه يمكن تحديد نقاط نهاية OAuth 2 تلقائيًا من عنوان URL الأساسي لخدمة OAuth. لا يلزم “اكتشاف” جميع الخدمات ، ولكن إذا لم تكن كذلك ، فيجب إدخال نقاط النهاية ومعلومات تعيين المستخدم يدويًا.';
$string['discoverystatus'] = 'اكتشاف';
$string['editendpoint'] = 'تحرير نقطة النهاية: {$a->endpoint} للإصدار {$a->issuer}';
$string['editendpoints'] = 'تكوين نقاط النهاية';
$string['editissuer'] = 'تحرير مصدر الهوية: {$a}';
$string['edituserfieldmapping'] = 'تحرير تعيين حقل المستخدم للمصدر {$a}';
$string['edituserfieldmappings'] = 'تكوين تعيينات حقول المستخدم';
$string['endpointdeleted'] = 'حذف نقطة النهاية';
$string['endpointname'] = 'اسم';
$string['endpointname_help'] = 'المفتاح المستخدم للبحث عن نقطة النهاية هذه. يجب أن ينتهي بـ “_endpoint”.';
$string['endpointsforissuer'] = 'نقاط النهاية للجهة المصدرة: {$a}';
$string['endpointurl'] = 'رابط';
$string['endpointurl_help'] = 'لنقطة النهاية هذه. يجب استخدام https: // protocol.';
$string['issueralloweddomains'] = 'نطاقات تسجيل الدخول';
$string['issueralloweddomains_help'] = 'إذا تم تعيينه ، فإن هذا الإعداد عبارة عن قائمة مفصولة بفواصل من المجالات التي سيتم تقييد عمليات تسجيل الدخول إليها عند استخدام هذا الموفر.';
$string['issueralloweddomains_link'] = 'OAuth_2_login_domains';
$string['issuerbaseurl'] = 'عنوان URL الأساسي للخدمة';
$string['issuerbaseurl_help'] = 'URL الأساسي المستخدم للوصول إلى الخدمة.';
$string['issuerclientid'] = 'معرف العميل';
$string['issuerclientid_help'] = 'معرف عميل OAuth لهذا المصدر.';
$string['issuerclientsecret'] = 'سر العميل';
$string['issuerclientsecret_help'] = 'سر عميل OAuth لهذا المصدر.';
$string['issuerdeleted'] = 'تم حذف مصدر الهوية';
$string['issuerdisabled'] = 'تم تعطيل مصدر الهوية';
$string['issuerenabled'] = 'تم تمكين مُصدِر الهوية';
$string['issuerimage'] = 'عنوان URL للشعار';
$string['issuerimage_help'] = 'عنوان URL للصور يستخدم لإظهار شعار لهذه الجهة المصدرة. قد يتم عرضه على صفحة تسجيل الدخول.';
$string['issuerloginparams'] = 'معلمات إضافية مضمنة في طلب تسجيل الدخول.';
$string['issuerloginparams_help'] = 'تتطلب بعض الأنظمة معلمات إضافية لطلب تسجيل الدخول من أجل قراءة الملف الشخصي الأساسي user\'s.';
$string['issuerloginparamsoffline'] = 'معلمات إضافية مضمنة في طلب تسجيل الدخول للوصول دون اتصال.';
$string['issuerloginparamsoffline_help'] = 'يحدد كل نظام OAuth طريقة مختلفة لطلب الوصول دون اتصال. على سبيل المثال ، تتطلب Google المعلمات الإضافية: “الوصول_type = offline & prompt = الموافقة”. يجب أن تكون هذه المعلمات بتنسيق معلمة استعلام URL.';
$string['issuerloginscopes'] = 'النطاقات المضمنة في طلب تسجيل الدخول.';
$string['issuerloginscopes_help'] = 'تتطلب بعض الأنظمة نطاقات إضافية لطلب تسجيل الدخول من أجل قراءة الملف الشخصي الأساسي user\'s. النطاقات القياسية لنظام متوافق مع OpenID Connect هي “بريد إلكتروني ملف تعريف مفتوح”.';
$string['issuerloginscopesoffline'] = 'النطاقات المضمنة في طلب تسجيل الدخول للوصول دون اتصال.';
$string['issuerloginscopesoffline_help'] = 'يحدد كل نظام OAuth طريقة مختلفة لطلب الوصول دون اتصال. على سبيل المثال تتطلب Microsoft نطاقًا إضافيًا “offline_Access”.';
$string['issuername'] = 'اسم';
$string['issuername_help'] = 'اسم مُصدِر الهوية. قد يظهر في صفحة تسجيل الدخول.';
$string['issuerrequireconfirmation'] = 'تتطلب التحقق من البريد الإلكتروني';
$string['issuerrequireconfirmation_help'] = 'اطلب من جميع المستخدمين التحقق من عنوان البريد الإلكتروني الخاص بهم قبل أن يتمكنوا من تسجيل الدخول باستخدام OAuth. ينطبق هذا على الحسابات التي تم إنشاؤها حديثًا كجزء من عملية تسجيل الدخول ، أو عند اتصال حساب Moodle موجود بتسجيل دخول OAuth عبر عناوين البريد الإلكتروني المطابقة.';
$string['issuers'] = 'المصدرين';
$string['issuersetup'] = 'تعليمات مفصلة حول تكوين خدمات OAuth 2 الشائعة';
$string['issuersetuptype'] = 'تعليمات مفصلة حول إعداد مزود OAuth 2 {$a}';
$string['issuershowonloginpage'] = 'عرض على صفحة تسجيل الدخول';
$string['issuershowonloginpage_help'] = 'إذا تم تمكين المكون الإضافي للمصادقة OAuth 2 ، فسيتم إدراج مصدر تسجيل الدخول هذا في صفحة تسجيل الدخول للسماح للمستخدمين بتسجيل الدخول باستخدام حسابات من هذا المصدر.';
$string['loginissuer'] = 'السماح بتسجيل الدخول';
$string['notconfigured'] = 'لم يتم تكوينه';
$string['notdiscovered'] = 'لم ينجح اكتشاف الخدمة';
$string['notloginissuer'] = 'عدم السماح بتسجيل الدخول';
$string['pluginname'] = 'خدمات OAuth 2';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لخدمات OAuth 2 بتخزين أي بيانات شخصية.';
$string['savechanges'] = 'حفظ التغييرات';
$string['serviceshelp'] = 'تعليمات إعداد موفر الخدمة.';
$string['systemaccountconnected'] = 'حساب النظام متصل';
$string['systemaccountconnected_help'] = 'يتم استخدام حسابات النظام لتوفير وظائف متقدمة للمكونات الإضافية. وهي غير مطلوبة لوظائف تسجيل الدخول فقط ، ولكن الإضافات الأخرى التي تستخدم خدمة OAuth قد توفر مجموعة مخفضة من الميزات إذا لم يكن حساب النظام متصلاً. على سبيل المثال ، لا يمكن للمستودعات دعم “الارتباطات التي يتم التحكم فيها” بدون حساب نظام لتنفيذ عمليات الملفات.';
$string['systemaccountnotconnected'] = 'حساب النظام غير متصل';
$string['systemauthstatus'] = 'حساب النظام متصل';
$string['usebasicauth'] = 'مصادقة طلبات الرمز المميز عبر رؤوس HTTP';
$string['usebasicauth_help'] = 'استخدام نظام مصادقة HTTP Basic عند إرسال معرف العميل وكلمة المرور مع طلب رمز تحديث. يوصى به معيار OAuth 2 ، ولكن قد لا يكون متاحًا مع بعض المصدرين.';
$string['userfieldexternalfield'] = 'اسم الحقل الخارجي';
$string['userfieldexternalfield_error'] = 'لا يمكن أن يحتوي هذا الحقل على HTML.';
$string['userfieldexternalfield_help'] = 'اسم الحقل الذي يوفره نظام OAuth الخارجي.';
$string['userfieldinternalfield'] = 'اسم الحقل الداخلي';
$string['userfieldinternalfield_help'] = 'اسم حقل المستخدم Moodle الذي يجب تعيينه من الحقل الخارجي.';
$string['userfieldmappingdeleted'] = 'حذف تعيين حقل المستخدم';
$string['userfieldmappingsforissuer'] = 'تعيينات حقول المستخدم للمصدر: {$a}';

// Text not changed
