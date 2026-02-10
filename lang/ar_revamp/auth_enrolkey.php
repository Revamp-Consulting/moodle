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

$string['description'] = 'وهذا يوفر التسجيل الذاتي على أساس مفتاح التسجيل';
$string['noemail'] = 'تمت محاولة إرسال بريد إلكتروني لك ولكنها فشلت';
$string['pluginname'] = 'التسجيل الذاتي على أساس مفتاح التسجيل';
$string['recaptcha'] = 'يضيف عنصر نموذج التأكيد المرئي/الصوتي إلى صفحة التسجيل للمستخدمين الذين يقومون بالتسجيل الذاتي. هذا يحمي موقعك ضد مرسلي الرسائل غير المرغوب فيها ويساهم في سبب جدير بالاهتمام. انظر <a href="http://www.google.com/recaptcha">http://www.google.com/recaptcha</a> لمزيد من التفاصيل.';
$string['recaptcha_key'] = 'تمكين عنصر reCAPTCHA';
$string['settings_content'] = '<p>يتيح التسجيل الذاتي القائم على مفتاح التسجيل للمستخدم إنشاء حسابه الخاص عبر زر account\' جديد \'Create في صفحة تسجيل الدخول. ثم يتلقى المستخدم رسالة بريد إلكتروني تحتوي على رابط آمن إلى صفحة حيث يمكن تأكيد حسابه. تسجيلات الدخول المستقبلية فقط تحقق من اسم المستخدم وكلمة المرور مقابل القيم المخزنة في قاعدة بيانات Moodle. </p><p>أثناء التسجيل الذاتي إذا تم إدخال مفتاح التسجيل في حقل مفتاح التسجيل ، فإنه سيشرع تلقائيا في تسجيل المستخدم الجديد في أي مقرر يطابق. يتم تمكين المفاتيح في (إدارة الدورة > المستخدمون > طرق التسجيل > إضافة طريقة > التسجيل الذاتي). </p><p>ملاحظة: بالإضافة إلى تمكين البرنامج المساعد ، يجب أيضًا اختيار التسجيل الذاتي القائم على مفتاح التسجيل من القائمة المنسدلة للتسجيل الذاتي في صفحة \'Manage authentication\'. </p>';
$string['settings_heading'] = 'الإعدادات العامة';
$string['settings_required_description'] = 'سيكون مفتاح التسجيل مجالًا مطلوبًا للتحقق من صحة';
$string['settings_required_title'] = 'طلب مفتاح التسجيل للتحقق من صحة';
$string['settings_visible_description'] = 'يضيف عنصر نموذج جديد إلى صفحة التسجيل لمستخدمي التسجيل الذاتي. سيتم التحقق من ذلك مقابل مفاتيح التسجيل المتاحة وتسجيله في الدورات المطابقة';
$string['settings_visible_title'] = 'تمكين عنصر مفتاح التسجيل';
$string['signup_auth_instructions'] = 'مرحباً! للوصول الكامل إلى دورات you\'ll تحتاج إلى أن تأخذ دقيقة واحدة لإنشاء حساب جديد لنفسك على هذا الموقع. قد تحتوي كل دورة من الدورات الفردية على “مفتاح التسجيل” لمرة واحدة ، والتي يمكنك استخدامها خلال هذا الاشتراك: <ol> <li>املأ نموذج <a href="{$a}">الحساب الجديد</a> بتفاصيلك. </li> <li>ستتم مطالبتك بـ “مفتاح التسجيل” - استخدم المفتاح الذي أعطاه لك معلمك. هذا سوف “تسجيل” لك في الدورة. </li> <li>سيتم إنشاء حسابك وسيتم تسجيل الدخول. </li> <li>يمكنك الآن الوصول إلى الدورة الكاملة لهذه الدورة. </li> <li>كما تم إرسال بريد إلكتروني على الفور إلى عنوان بريدك الإلكتروني. </li> <li>اقرأ بريدك الإلكتروني ، وانقر على رابط الويب الذي يحتوي عليه. </li> <li>من الآن فصاعدا سوف تحتاج فقط إلى إدخال اسم المستخدم الشخصي وكلمة المرور (في النموذج على هذه الصفحة) لتسجيل الدخول والوصول إلى أي دورة كنت قد سجلت فيها. </li> </ol>';
$string['signup_failure'] = 'اوبس! حدث خطأ ما ، وربما لم يتم تسجيلك بشكل صحيح. الانتقال إلى <a href="{$a->href}">الصفحة الرئيسية</a>';
$string['signup_field_title'] = 'مفتاح التسجيل';
$string['signup_missing'] = 'مفتاح التسجيل مفقود';
$string['signup_token_invalid'] = 'مفتاح التسجيل الذي أدخلته غير صالح';
$string['signup_view'] = 'التسجيل في الدورة';
$string['signup_view_message_basic'] = 'لقد تم تسجيلك على شكل {$a->role} في الدورة<a href="{$a->href}">\'</a>— QUT ~';
$string['signup_view_message_basic_dates'] = 'لقد قمت بالتسجيل في {$a->course} ك{$a->role}. < a href = {$a->href} >انقر هنا لعرض الدورة. تبدأ<br />الدورة: {$a->startdate} تنتهي<br />الدورة: {$a->enddate}</a>';
$string['signup_view_message_basic_dates_endonly'] = 'لقد قمت بالتسجيل في {$a->course} ك{$a->role}. < a href = {$a->href} >انقر هنا لعرض الدورة. تنتهي<br />الدورة: {$a->enddate}</a>';
$string['signup_view_message_basic_dates_startonly'] = 'لقد قمت بالتسجيل في {$a->course} ك{$a->role}. < a href = {$a->href} >انقر هنا لعرض الدورة. بدء<br />الدورة: {$a->startdate}</a>';
