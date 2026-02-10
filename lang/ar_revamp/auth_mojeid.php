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

$string['adult_control'] = 'تحكم الكبار';
$string['adult_control_failed'] = 'تحقق من سن الرشد لم تنجح.';
$string['adult_control_info'] = 'قم بتشغيل إذا كنت تريد السماح بالوصول إلى المستخدمين الأقدم من 18 عامًا فقط.';
$string['auth_mojeiddescription'] = '<p>هذا البرنامج المساعد يسمح لتسجيل الدخول عن طريق سلطة mojeID. </p><p><strong>“ المستوى الأمني”</strong> مناسب لإنفاذ استخدام التحقق الموثوق به. ولكن ليس كل مستخدم قادر على استخدام غير إجراء التحقق القياسي باستخدام تسجيل الدخول وكلمة المرور. </p><p>يسمح <strong>“مستوى التحقق”</strong> بتسجيل الدخول فقط للمستخدمين الذين لديهم مستوى التحقق أعلى أو على الأقل قمت بتعيين هنا. <strong>حذار</strong>، إذا كنت بحاجة إلى استخدام المصادقة في<strong>“التحقق من الصحة “</strong>أو<strong>“التحقق من الصحة مع التحكم الكبار “</strong>، فمن الضروري التقدم بطلب للحصول على<strong>مستوى “الوصول الكامل” mojeID. يمكنك تطبيق الارتباط CZ.NIC كموفر لهذه الخدمة .</strong> <a href="https://www.mojeid.cz/page/1861/varianty-sluzby/">اقرأ المزيد هنا. في حالة الخدمات مجيد في مستوى “الوصول الجزئي” ،</a> <strong>لا يتم تقييم “مستوى التحقق” في عملية المصادقة ويمكن للمستخدم الوصول في كل مرة يتطابق فيها اسم المستخدم و passowrd. </strong></p><p><strong>“ لماذا mojeID (URL)”</strong>يتم استخدام الإعداد عندما تريد تضمين في Moodle الخاص بك بعض الصفحات مع شرح الفوائد لماذا استخدام سلطة mojeID. من فضلك ، قم بتعبئة عنوان URL / HTTP الذي يشير إلى صفحتك “لماذا mojeID”. سيشير الرابط الموجود تحت نموذج تسجيل الدخول إلى الصفحة مع وصف سيتم توجيهه بعد ذلك إلى عنوانك المحدد. </p><h3>كيفية إنشاء صفحة “لماذا mojeID”</h3><p>تسجيل الدخول كمسؤول Moodle وانتقل إلى الصفحة الرئيسية من Moodle. في <strong>“الإدارة”</strong> تمكين وضع التحرير. في <strong>“القائمة الرئيسية”</strong> حدد <strong>“إضافة نشاط أو مورد”</strong> . من القائمة ، حدد <strong>“الصفحة”</strong> وهنا في <strong>“الاسم”</strong> و <strong>“الوصف”</strong> إدراج النص <strong>“لماذا mojeID”</strong> . في <strong>“محتوى الموقع”</strong> إدراج النص ، أو حتى الصور <a href="https://www.mojeid.cz/vyhody/">من هذا الموقع</a>. احفظ الزر <strong>“حفظ وعرض”</strong> من شريط العناوين الصفحة المعروضة ، انسخ عنوان URL الذي تدخله في component\'s MojeID. </p><h3>إضافة شعار “يدعم mojeID”</h3><p>في القائمة ، حدد <strong>“إدارة الموقع”</strong> - > <strong>“اللغة”</strong> - > <strong>“تخصيص اللغة”</strong> . في مربع التحديد ، حدد اللغة التي تريد تحريرها واضغط على <strong>“فتح حزمة اللغة للتحرير”</strong>. بعد تحميل الحزمة ، تأكد مع <strong>“متابعة”</strong>. في الفلتر ، حدد من <strong>“الأساسية”</strong> - > <strong>“moodle.php”</strong> كنوع معرف سلسلة <strong>“loggedinit”</strong> واضغط على <strong>“إظهار السلسلة”</strong> . ثم في المربع الذي يظهر مع سلسلة <strong>“لم يتم تسجيل الدخول”</strong> إلحاق هذا النص <strong>“< div id =” auth_mojeid_logo "> < img src = “/ auth/mojeid/api/image/logo -podporuje.png” width = "90" ارتفاع =" 41" / > < / div >”</strong> واضغط على <strong>“حفظ التغييرات على حزمة اللغة”</strong> . </p><p>إذا كنت ترغب في استخدام شعار مختلف ، فاختر الشعار الآخر في <a href="https://www.mojeid.cz/files/mojeid/ikony_podporuje_mojeID.zip">هذا الأرشيف</a>، ضعه في مجلد يمكن الوصول إليه من الويب واستخدمه بدلاً من الرمز الافتراضي. في هذه الحالة ، هناك حاجة لتعيين الحجم الصحيح للصورة. </p><h3>تغيير زر “تسجيل الدخول عبر mojeID”</h3><p>حدد ملف الصورة في <a href="https://www.mojeid.cz/files/documents/mojeID_tlacitka.zip">هذا الأرشيف</a>. ضع الصورة على مجلد يمكن الوصول إليه من الويب وأدخل عنوان URL في <strong>“تسجيل الدخول عبر موجيد (URL)”</strong></p>';
$string['cant_validate_user_account'] = 'لم يكن من الممكن التحقق من ذلك. الرجاء الاتصال بالمسؤول LMS Moodle.';
$string['certificate'] = 'شهادة';
$string['create'] = 'إنشاء حساب موجيد';
$string['disponsable_password'] = 'كلمة مرور قابلة للإلغاء';
$string['email_already_used'] = 'تم تعيين البريد الإلكتروني مسبقاً لطريقة مصادقة أخرى.';
$string['login_mojeid_url'] = 'تسجيل الدخول باستخدام mojeID (URL)';
$string['login_mojeid_url_info'] = 'عند إدخال عنوان URL إلى الصورة ، يمكنك تغيير الزر للتوقيع على mojeID.';
$string['minimal_verification_level_is'] = 'الحد الأدنى لمستوى المصادقة هو';
$string['not_exists_mojeid_user_data'] = 'في ملف التعريف الخاص بك mojeID إضافة البيانات التالية أو تمكين أثناء عملية تسجيل الدخول.';
$string['password'] = 'كلمة السر';
$string['pin1_pin2'] = 'PIN1/PIN2';
$string['pin3'] = 'PIN3';
$string['pluginname'] = 'موجيد';
$string['security_level'] = 'مستوى الأمان';
$string['security_level_info'] = 'ما هو مستوى الأمان الذي تحتاجه للمستخدمين عبر تطبيق لmojeID السلطة.';
$string['sign_in_with'] = 'تسجيل الدخول باستخدام MOjeID';
$string['unknown_error_during_communication_with_mojeid'] = 'أثناء التواصل مع الخادم mojeID حدث خطأ غير معروف.';
$string['unknown_error_during_create_user'] = 'خطأ غير معروف أثناء إنشاء مستخدم.';
$string['unknown_error_during_login_user'] = 'خطأ غير معروف أثناء تسجيل الدخول المستخدم.';
$string['validation'] = 'التحقق من الصحة';
$string['validation_adult_control'] = 'التحقق من صحة مع التحكم الكبار';
$string['verification_cancelled'] = 'تم إلغاء التحقق.';
$string['verification_failed'] = 'فشلت مصادقة OpenID:';
$string['verification_level'] = 'مستوى التحقق';
$string['verification_level_control_failed'] = 'فشل التحقق من المصادقة.';
$string['verification_level_info'] = 'تعيين المستوى الذي تريد استخدام المصادقة عند تسجيل المستخدمين.';
$string['why'] = 'لماذا مجيد';
$string['why_mojeid_url'] = 'لماذا موجيد (URL)';
$string['why_mojeid_url_info'] = 'العنوان داخل هذا التثبيت موودل تحت المعلومات حول فوائد أساليب المصادقة موجيديد.';
$string['you_are_not_adult'] = 'أنت لست بالغا';
$string['your_account_is_not_valid'] = 'لم يتم التحقق من صحة حسابك.';
$string['your_verification_level_is'] = 'مستوى التحقق الخاص بك هو';
