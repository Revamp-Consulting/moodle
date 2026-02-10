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

$string['auth_shib_auth_logo'] = 'شعار أسلوب المصادقة';
$string['auth_shib_auth_logo_description'] = 'قم بتوفير شعار لطريقة مصادقة Shibboleth التي هي مألوفة للمستخدمين. يمكن أن يكون هذا شعار اتحاد شيبولث الخاص بك ، على سبيل المثال تسجيل الدخول <tt>SWITCHaai أو تسجيل الدخول</tt> <tt>غير المشترك</tt> أو ما شابه ذلك.';
$string['auth_shib_auth_method'] = 'اسم طريقة التوثيق';
$string['auth_shib_auth_method_description'] = 'قم بتوفير اسم لطريقة مصادقة Shibboleth التي هي مألوفة للمستخدمين. يمكن أن يكون هذا اسم اتحاد شيبولث الخاص بك ، على سبيل المثال تسجيل الدخول <tt>SWITCHaai أو تسجيل الدخول</tt> <tt>غير المشترك</tt> أو ما شابه ذلك.';
$string['auth_shibbolethdescription'] = 'باستخدام هذه الطريقة يتم إنشاء المستخدمين ومصادقة باستخدام <a href="http://shibboleth.internet2.edu/">شيبولث</a>. <br />تأكد من قراءة < a href = ".. /auth/shibboleth/README.txt “> قراءة لي</a> لشيبولث حول كيفية إعداد موودل الخاص بك مع شيبولث';
$string['auth_shibboleth_errormsg'] = 'الرجاء اختيار المنظمة التي أنت عضو فيها';
$string['auth_shibboleth_login'] = 'دخول شيبولث';
$string['auth_shibboleth_login_long'] = 'الدخول إلى مودل عن طريق شيبولث';
$string['auth_shibboleth_manual_login'] = 'الدخول اليدوي';
$string['auth_shibboleth_select_member'] = 'I\'m عضو في...';
$string['auth_shibboleth_select_organization'] = 'أنا عضو في';
$string['auth_shib_changepasswordurl'] = 'عنوان تغير كلمة المرور';
$string['auth_shib_contact_administrator'] = 'في حال لم تكن مرتبطًا بالمنظمات المعطاة وكنت بحاجة إلى الوصول إلى دورة تدريبية على هذا الخادم ، يرجى الاتصال ب <a href="mailto:{$a}">مسؤول الموودل</a>.';
$string['auth_shib_convert_data'] = 'تعديل البيانات API';
$string['auth_shib_convert_data_description'] = 'يمكنك استخدام واجهة برمجة التطبيقات هذه لتعديل البيانات التي يوفرها Shibboleth. اقرأ < a href = ".. /auth/shibboleth/README.txt “> قراءة</a> لمزيد من التعليمات.';
$string['auth_shib_convert_data_warning'] = 'الملف غير موجود أو غير قابل للقراءة بواسطة عملية خادم الويب!';
$string['auth_shib_idp_list'] = 'موفرو الهوية';
$string['auth_shib_idp_list_description'] = 'قم بتقديم قائمة بكيانمعرفات موفر الهوية للسماح للمستخدم بالاختيار من بينها على صفحة تسجيل الدخول. <br />في كل سطر يجب أن يكون هناك مجموعة مفصولة بفواصل لكانيةID من IdP (راجع ملف البيانات الوصفية Shibboleth) واسم IdP كما يجب عرضه في القائمة المنسدلة. كمعلمة ثالثة اختيارية يمكنك إضافة موقع البادئ جلسة Shibboleth الذي يجب استخدامه في حالة تثبيت Moodle الخاص بك هو جزء من إعداد اتحاد متعدد .<br />';
$string['auth_shib_instructions'] = 'استخدم <a href="{$a}">تسجيل دخول Shibboleth</a> للوصول عبر Shibboleth ، إذا كانت مؤسستك تدعم ذلك. <br />خلاف ذلك ، استخدم نموذج تسجيل الدخول العادي الموضح هنا.';
$string['auth_shib_instructions_help'] = 'هنا يجب عليك توفير تعليمات مخصصة للمستخدمين لشرح Shibboleth. سيتم عرضه على صفحة تسجيل الدخول في قسم التعليمات. يجب أن تتضمن التعليمات رابطًا إلى “<b>{$a}</b>” ينقر عليه المستخدمون عندما يريدون تسجيل الدخول.';
$string['auth_shib_instructions_key'] = 'تعليمات تسجيل الدخول';
$string['auth_shib_integrated_wayf'] = 'خدمة مودل واي إف';
$string['auth_shib_integrated_wayf_description'] = 'إذا قمت بتمكين هذا ، ستستخدم Moodle خدمة WAYF الخاصة بها بدلاً من الخدمة التي تم تكوينها لـ Shibboleth. سيعرض Moodle قائمة منسدلة في صفحة تسجيل الدخول البديلة هذه حيث يتعين على المستخدم تحديد مزود الهوية الخاص به.';
$string['auth_shib_logout_return_url'] = 'عنوان URL لإرجاع الخروج البديل';
$string['auth_shib_logout_return_url_description'] = 'قم بتوفير عنوان URL الذي يجب إعادة توجيه مستخدمي Shibboleth إليه بعد تسجيل الخروج. <br />إذا تركت فارغة ، سيتم إعادة توجيه المستخدمين إلى الموقع الذي سيقوم مودل بإعادة توجيه المستخدمين إليه';
$string['auth_shib_logout_url'] = 'عنوان URL لمعالج تسجيل خروج موفر خدمة Shibboleth';
$string['auth_shib_logout_url_description'] = 'قم بتوفير عنوان URL إلى معالج تسجيل خروج موفر خدمة Shibboleth. هذا عادة ما يكون <tt>/Shibboleth.sso/تسجيل الخروج</tt>';
$string['auth_shib_no_organizations_warning'] = 'إذا كنت ترغب في استخدام خدمة WAYF المتكاملة ، يجب توفير قائمة مفصولة بفواصل من كيانمعرفات موفر الهوية وأسمائهم واختياريًا بادئ جلسة العمل.';
$string['auth_shib_only'] = 'شيبولث فقط';
$string['auth_shib_only_description'] = 'في حالة تعزيز توثيق شيبولث أختر هذا الخيار.';
$string['auth_shib_username_description'] = 'اسم متغير بيئة خادم الويب Shibboleth الذي يجب استخدامه كاسم مستخدم Moodle';
$string['pluginname'] = 'شيبولث';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي للمصادقة Shibboleth بتخزين أي بيانات شخصية.';
$string['shib_invalid_account_error'] = 'يبدو أنك مصدق على شيبولث ولكن مودل ليس لديه حساب صالح لاسم المستخدم الخاص بك. قد لا يكون حسابك موجودًا أو قد يكون قد تم تعليقه.';
$string['shib_no_attributes_error'] = 'يبدو أنك شيبولث مصادقة ولكن مودل didn\'t تلقي أي سمات المستخدم. يرجى التحقق من أن موفر الهوية الخاص بك ينشر السمات الضرورية ({$a}) إلى موودل موفر الخدمة قيد التشغيل أو إبلاغ المسؤول عن الموقع من هذا الخادم.';
$string['shib_not_all_attributes_error'] = 'Moodle يحتاج بعض سمات Shibboleth التي ليست موجودة في قضيتك. السمات هي: {$a}<br />يرجى الاتصال بمسؤول الموقع من هذا الخادم أو مزود الهوية الخاص بك.';
$string['shib_not_set_up_error'] = 'يبدو أن مصادقة Shibboleth doesn\'t يتم إعدادها بشكل صحيح لأنه لا توجد متغيرات بيئة Shibboleth موجودة لهذه الصفحة. الرجاء مراجعة <a href="README.txt">README</a> لمزيد من الإرشادات حول كيفية إعداد مصادقة Shibboleth أو الاتصال بمسؤول الموقع الخاص بتثبيت Moodle هذا.';
