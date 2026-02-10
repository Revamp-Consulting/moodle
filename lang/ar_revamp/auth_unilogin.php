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

$string['application_id'] = 'معرف التطبيق';
$string['application_id_description'] = 'يحتوي كل تطبيق على معرف فريد يستخدم لتحديد UNI C';
$string['application_info_description'] = 'المعلومات الأساسية حول طلبك ، يمكنك الحصول على هذا infromation عن طريق التسجيل مع UNI C';
$string['application_info_header'] = 'معلومات التطبيق';
$string['application_secret'] = 'سر التطبيق';
$string['application_secret_description'] = 'السر الذي يتم استخدامه ، جنبا إلى جنب مع معرف التطبيق لتحديد UNI C';
$string['application_settings_description'] = 'إعدادات لكيفية قيام المستخدم بتسجيل الدخول';
$string['application_settings_header'] = 'إعدادات تسجيل الدخول';
$string['auth_unilogindescription'] = 'البرنامج المساعد لتسجيل الدخول للمستخدمين باستخدام خدمة تسجيل الدخول UNI الدنماركية.';
$string['fieldlocks'] = 'حدد ما يجب أن يحدث لكل حقل مستخدم.';
$string['login_behaviour'] = 'سلوك تسجيل الدخول';
$string['login_behaviour_description'] = 'كيف يجب أن تتصرف الصفحة عندما ينقر المستخدم على “تسجيل الدخول” ؟ الرابط يعني أنه سيتم إدراج رابط مع النص “UNI • تسجيل الدخول” في الصفحة قبل نموذج تسجيل الدخول الموودل العادي. يمكن تغيير نص الارتباط مع الإعداد أدناه. إعادة التوجيه يعني أنه سيتم إرسال المستخدم مباشرة إلى UNI • صفحة تسجيل الدخول. وهذا يعني أيضا أن تسجيلات الدخول العادية الموودل لم تعد تعمل ، حيث سيتم دائما إعادة توجيه المستخدم إلى UNI • تسجيل الدخول. ومع ذلك ، للوصول الإداري وما شابه ذلك ، لا يزال من الممكن الوصول إلى نموذج تسجيل الدخول الموودل العادي على: {$a} /login/index.php ؟ unilogin = false.';
$string['login_behaviour_link'] = 'رابط';
$string['login_behaviour_link_selector'] = 'محدد إدخال الارتباط';
$string['login_behaviour_link_selector_default'] = '#login';
$string['login_behaviour_link_selector_description'] = 'محدد لإدراج رابط تسجيل الدخول في. سيتم وضع رابط تسجيل الدخول في آخر طفل من العنصر المحدد. مع موضوع التمهيد ، وهذا يعني أن #login سوف إدراجه بعد رابط “نسيت كلمة المرور الخاصة بك”';
$string['login_behaviour_link_text'] = 'نص الارتباط';
$string['login_behaviour_link_text_default'] = 'UNI • تسجيل الدخول';
$string['login_behaviour_link_text_description'] = 'النص المستخدم لعرض رابط إلى UNI • صفحة تسجيل الدخول. يتم إرسال السلسلة من خلال [`format_string`] (https://docs.moodle.org/dev/Output_functions#format_string.28.29) قبل الإخراج ، لذلك تدعم [سلاسل متعددة اللغات] (https://docs.moodle.org/28/en/Multi-language_content_filter)';
$string['login_behaviour_redirect'] = 'إعادة توجيه';
$string['login_type'] = 'نوع تسجيل الدخول';
$string['login_type_description'] = 'كيف يجب أن يعمل إجراء تسجيل الدخول للمستخدمين. تسجيل الدخول المفرد (SSO) يعني أنه إذا كان المستخدم قد قام بتسجيل الدخول بالفعل إلى خدمة أخرى تستخدم UNI C فلن يطلب من المستخدم إدخال كلمة المرور الخاصة به ، في حين أن تسجيل الدخول المفرد (SLI) يعني أنه سيطلب من المستخدمين دائمًا إدخال كلمة المرور الخاصة بهم ، على الرغم من تسجيل الدخول إلى خدمات UNI C الأخرى التي تستخدم SSO.';
$string['login_type_sli'] = 'تسجيل دخول فردي';
$string['login_type_sso'] = 'تسجيل دخول فردي';
$string['pluginname'] = 'تسجيل الدخول إلى UNI';
$string['ticketvalidationerror'] = 'التذكرة التي تم إرجاعها بواسطة UNI • تعذر التحقق من صحة تسجيل الدخول. وقد انتهت صلاحيتها ، أو تم استخدامها بالفعل.';
$string['validatetime'] = 'الحد الزمني للتحقق';
$string['validatetime_description'] = 'الحد الأقصى لعمر التذكرة بالثواني لتكون صالحة.';
$string['validation_behaviour'] = 'سلوك التحقق من الصحة';
$string['validation_behaviour_db'] = 'قاعدة البيانات';
$string['validation_behaviour_description'] = 'كيف يجب التحقق من صحة التذاكر التي تم إرجاعها من UNI C ؟ قاعدة البيانات يحفظ التذاكر في جدول في DB للتأكد من أن كل تذكرة يتم استخدامها مرة واحدة فقط ، في حين يضمن الوقت أن التذكرة قد صدرت في غضون ثانية x الأخيرة (انظر الخيار أدناه)';
$string['validation_behaviour_time'] = 'وقت';
$string['webserviceerror'] = 'حدث خطأ في الاتصال بخدمة ويب UNI • تسجيل الدخول';
$string['ws_id'] = 'معرف خدمة الويب';
$string['ws_id_description'] = 'كل تطبيق لديه فريدة من نوعها تستخدم لتحديد إلى خدمة ويب UNI C';
$string['ws_secret'] = 'سر خدمة الويب';
$string['ws_secret_description'] = 'السر الذي يتم استخدامه ، جنبا إلى جنب مع معرف خدمة الويب لتحديد خدمة ويب UNI C';
