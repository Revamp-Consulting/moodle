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

$string['chat_message'] = 'القدرة على تلقي دعوات الدردشة والصوت والفيديو غير متوفرة في الإصدار الحالي.';
$string['email_placeholder'] = 'someone@example.com';
$string['lbl_button'] = 'المحادثة المفتوحة';
$string['lbl_chat'] = 'خدمة الدردشة';
$string['lbl_contact'] = 'البحث عن جهة اتصال';
$string['lbl_contact_go'] = 'يذهب';
$string['lbl_email'] = 'إيميل';
$string['lbl_group'] = 'المجموعات';
$string['lbl_self'] = 'نفس';
$string['lbl_title'] = 'عنوان';
$string['lbl_userfound'] = 'تم العثور على مستخدم';
$string['location_placeholder'] = 'أدخل الموقع';
$string['option_available'] = 'متاح';
$string['option_away'] = 'اظهر بعيدا';
$string['option_back'] = 'سأعود حالاً';
$string['option_busy'] = 'مشغول';
$string['option_disturb'] = 'لا تزعج';
$string['pluginname'] = 'سكايب ويب';
$string['privacy:metadata'] = 'هذا البرنامج المساعد لا تخزين أي بيانات المستخدم ، ولكن لا التواصل مع الخدمة عن بعد كمستخدم الحالي. يتم إرسال معلومات الحضور والدردشة.';
$string['settings_clientid'] = 'معرف العميل';
$string['settings_clientid_desc'] = 'معرف عميل تطبيق Azure Active Directory الخاص بك.';
$string['setup_desc'] = 'هناك عدد قليل من خطوات الإعداد سوف تحتاج إلى تنفيذ لإعداد هذا البرنامج المساعد. <br /><br /><b>إذا كنت تستخدم حاليًا المكونات الإضافية للتكامل Moodle / Microsoft Office 365:</b> <ol> <li>انتقل إلى تطبيق Azure Active Directory المسجل في <a href="https://portal.azure.com" target="_blank">بوابة Azure</a>. </li> <li>انقر على “جميع الإعدادات” ، ثم “رد عناوين URL”. </li> <li>إضافة <b>RPHT1@testthistranslate.com /بلوكات/skypeweb/skypeloginreturn.php</b> إلى قائمة عناوين URL الرد للتطبيق. انقر على حفظ. </li> <li>اتبع الخطوات الموجودة في القسم الأخير لإضافة أذونات Skype. </li> </ol> <br /> <b>إذا كنت لا تستخدم المكونات الإضافية للتكامل موودل/ميكروسوفت أوفيس 365 ، وليس لديك تطبيق أزور أكتيف ديركتوري إعداد:</b> <ol> <li>انتقل إلى بوابة <a href="https://portal.azure.com" target="_blank">أزور</a>، انقر فوق “أزور أكتيف ديركتوري” ، ثم “التطبيق التسجيلات ". </li> <li>انقر فوق “تسجيل طلب جديد”. </li> <li>أدخل اسمًا من اختيارك ، واستخدم <b>{$a->wwwroot} /blocks/skypeweb/skypeloginreturn.php</b> كـ “تسجيل الدخول على URL”. </li> <li>انقر فوق “إنشاء”. </li> <li>انقر على اسم طلبك في قائمة التطبيقات المسجلة. </li> <li>انسخ قيمة “معرف التطبيق” في إعداد “معرف العميل” أعلاه ، وانقر على “حفظ التغييرات” في هذه الصفحة. </li> <li>اتبع الخطوات في القسم التالي. </li> </ol> <br /> <b>إضافة أذونات Skype إلى تطبيق Azure Active Directory الخاص بك:</b> <ol> <li>انتقل إلى تطبيق Azure Active Directory المسجل. </li> <li>انقر فوق “بيان” ، وتغيير “oauth2AllowImplicitFlow” من false إلى true. انقر على حفظ. </li> <li>انقر فوق “جميع الإعدادات” ، ثم “الأذونات المطلوبة”. </li> <li>انقر فوق “إضافة” ، ثم “حدد واجهة برمجة تطبيقات”. </li> <li>ابحث عن “Skype for Business Online” في القائمة ، وانقر فوقه ، وانقر فوق “تحديد” في أسفل الشاشة. </li> <li>تمكين كافة الأذونات في قسم “الأذونات المفوضة” ، وانقر على “تحديد” في الجزء السفلي من الشاشة. </li> <li>انقر على الزر “تم”. عند إعداد تطبيق Azure Active Directory الخاص بك وقمت بإدخال قيمة لإعداد “معرف العميل” أعلاه ، يمكنك إضافة كتلة ويب Skype إلى أي صفحة Moodle ، تمامًا مثل كتلة عادية .</li> </ol> إذا لم تقم بتسجيل الدخول ، فستظهر الكتلة زر تسجيل الدخول. إذا قمت بتسجيل الدخول ، فسترى معلومات Skype المعروضة.';
$string['setup_title'] = 'تعليمات الإعداد';
$string['signinerror'] = 'Can\'t تسجيل الدخول ، يرجى التحقق من اسم المستخدم وكلمة المرور.';
$string['skypelogin_button'] = 'تسجيل الدخول إلى Skype';
$string['skypesdkurl'] = 'https://swx.cdn.skype.com/shared/v/1.2.9/SkypeBootstrap.js';
$string['skypeweb'] = 'سكايب ويب';
$string['skypeweb:addinstance'] = 'إضافة كتلة ويب Skype جديدة';
$string['skypeweb:myaddinstance'] = 'إضافة كتلة ويب Skype جديدة إلى صفحة “موودل”';
$string['start_tooltip'] = 'بدء المراسلة الفورية';
$string['status_placeholder'] = 'What\'s يحدث اليوم ؟';
$string['stop_tooltip'] = 'إيقاف المراسلة الفورية';
$string['type_placeholder'] = 'اكتب رسالة هنا';
$string['waitmessage'] = 'الرجاء الانتظار أثناء إعادة توجيه النظام إلى موودل...!';
