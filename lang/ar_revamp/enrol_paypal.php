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

$string['assignrole'] = 'تعيين دور';
$string['businessemail'] = 'البريد الإلكتروني للأعمال في PayPal';
$string['businessemail_desc'] = 'عنوان البريد الإلكتروني لحساب PayPal التجاري الخاص بك';
$string['cost'] = 'تكلفة التسجيل';
$string['costerror'] = 'تكلفة التسجيل ليست رقمية';
$string['costorkey'] = 'الرجاء اختيار أحد الطرق التالية للنضمام.';
$string['currency'] = 'عملة';
$string['defaultrole'] = 'تعيين الدور الافتراضي';
$string['defaultrole_desc'] = 'حدد الدور الذي يجب تعيينه للمستخدمين أثناء تسجيل PayPal';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل حتى هذا التاريخ فقط.';
$string['enrolenddaterror'] = 'لا يمكن أن يكون تاريخ انتهاء التسجيل قبل تاريخ البدء';
$string['enrolperiod'] = 'مدة التسجيل';
$string['enrolperiod_desc'] = 'المدة الافتراضية التي يكون فيها التسجيل صالحًا. إذا تم تعيينها إلى الصفر ، فإن مدة التسجيل ستكون غير محدودة بشكل افتراضي.';
$string['enrolperiod_help'] = 'مدة التسجيل صالحة ، بدءا من لحظة تسجيل المستخدم. في حالة الإعاقة ، تكون مدة التسجيل غير محدودة.';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل المستخدمين من هذا التاريخ فصاعدا فقط.';
$string['errdisabled'] = 'تم تعطيل البرنامج المساعد للتسجيل PayPal ولا يتعامل مع إشعارات الدفع.';
$string['erripninvalid'] = 'لم يتم التحقق من إشعار الدفع الفوري من قبل PayPal.';
$string['errpaypalconnect'] = 'تعذر الاتصال بـ {$a->url} للتحقق من إشعار الدفع الفوري: {$a->result}';
$string['expiredaction'] = 'إجراءات انتهاء مدة التسجيل';
$string['expiredaction_help'] = 'حدد الإجراء الذي يجب تنفيذه عند انتهاء مدة تسجيل المستخدم. يرجى ملاحظة أن بعض بيانات المستخدم والإعدادات يتم تطهيرها من الدورة أثناء عدم التسجيل في الدورة.';
$string['mailadmins'] = 'إعلام المشرف';
$string['mailstudents'] = 'إعلام الطلاب';
$string['mailteachers'] = 'إعلام المعلمين';
$string['messageprovider:paypal_enrolment'] = 'رسائل التسجيل في PayPal';
$string['nocost'] = 'لا توجد تكلفة مرتبطة بالتسجيل في هذه الدورة!';
$string['paypalaccepted'] = 'تم قبول التبرع المدفوع';
$string['paypal:config'] = 'تكوين مثيلات تسجيل PayPal';
$string['paypal:manage'] = 'إدارة المستخدمين المسجلين';
$string['paypal:unenrol'] = 'إلغاء تسجيل المستخدمين من مقرر';
$string['paypal:unenrolself'] = 'إلغاء التسجيل الذاتي من الدورة';
$string['pluginname'] = 'بايبالف';
$string['pluginname_desc'] = 'تسمح لك وحدة PayPal بإعداد دورات مدفوعة الأجر. إذا كانت تكلفة أي دورة هي صفر ، ثم لا يطلب من الطلاب لدفع ثمن الدخول. هناك تكلفة على نطاق الموقع التي قمت بتعيينها هنا كافتراضي للموقع بأكمله ثم إعداد الدورة التي يمكنك تعيينها لكل دورة على حدة. تكلفة الدورة تتجاوز تكلفة الموقع.';
$string['privacy:metadata:enrol_paypal:enrol_paypal'] = 'معلومات حول معاملات PayPal للالتحاق PayPal.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:business'] = 'عنوان البريد الإلكتروني أو معرف حساب PayPal لمستلم الدفع (أي التاجر).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:courseid'] = 'معرف الدورة التي تباع.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:instanceid'] = 'معرف مثيل التسجيل في الدورة.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:item_name'] = 'الاسم الكامل للدورة التي تم بيعها للالتحاق بها.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:memo'] = 'ملاحظة تم إدخالها من قبل المشتري في حقل ملاحظة المدفوعات موقع PayPal.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:option_selection1_x'] = 'الاسم الكامل للمشتري.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:parent_txn_id'] = 'في حالة استرداد الأموال أو التراجع أو الإلغاء ، سيكون هذا هو معرف المعاملة الخاصة بالمعاملة الأصلية.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:payment_status'] = 'حالة الدفع.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:payment_type'] = 'يحمل ما إذا كان الدفع قد تم تمويله بواسطة شيك eCheck (echeck) ، أو تم تمويله باستخدام رصيد PayPal ، أو بطاقة الائتمان ، أو التحويل الفوري (الفوري).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:pending_reason'] = 'السبب في أن حالة الدفع معلقة (إذا كان ذلك).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:reason_code'] = 'السبب في عكس حالة الدفع ، ردها ، Canceled_Reversal ، أو رفض (إذا كانت الحالة واحدة منها).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:receiver_email'] = 'عنوان البريد الإلكتروني الأساسي لمستلم الدفع (أي التاجر).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:receiver_id'] = 'معرف حساب PayPal الفريد لمستلم الدفع (أي التاجر).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:tax'] = 'مبلغ الضريبة المفروضة على الدفع.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:timeupdated'] = 'وقت موودل يتم إخطار من قبل بايبل عن الدفع.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:txn_id'] = 'رقم الهوية الأصلي للمعاملة merchant\'s للدفع من المشتري ، الذي سجلت القضية ضده';
$string['privacy:metadata:enrol_paypal:enrol_paypal:userid'] = 'هوية المستخدم الذي اشترى التسجيل في الدورة.';
$string['privacy:metadata:enrol_paypal:paypal_com'] = 'البرنامج المساعد للتسجيل PayPal ينقل بيانات المستخدم من Moodle إلى موقع PayPal.';
$string['privacy:metadata:enrol_paypal:paypal_com:address'] = 'عنوان المستخدم الذي يشتري الدورة.';
$string['privacy:metadata:enrol_paypal:paypal_com:city'] = 'مدينة المستخدم الذي يشتري الدورة.';
$string['privacy:metadata:enrol_paypal:paypal_com:country'] = 'بلد المستخدم الذي يشتري الدورة.';
$string['privacy:metadata:enrol_paypal:paypal_com:custom'] = 'سلسلة مفصولة بالواصلة تحتوي على معرف المستخدم (المشتري) ، معرف الدورة ، معرف مثيل التسجيل.';
$string['privacy:metadata:enrol_paypal:paypal_com:email'] = 'عنوان البريد الإلكتروني للمستخدم الذي يشتري الدورة.';
$string['privacy:metadata:enrol_paypal:paypal_com:first_name'] = 'الاسم الأول للمستخدم الذي يشتري الدورة.';
$string['privacy:metadata:enrol_paypal:paypal_com:last_name'] = 'الاسم الأخير للمستخدم الذي يشتري الدورة.';
$string['privacy:metadata:enrol_paypal:paypal_com:os0'] = 'الاسم الكامل للمشتري.';
$string['processexpirationstask'] = 'إرسال مهمة إشعارات انتهاء صلاحية الاشتراك في PayPal';
$string['sendpaymentbutton'] = 'ارسل القيمة المدفوعة عن طريق التبرع';
$string['status'] = 'السماح بتسجيل PayPal';
$string['status_desc'] = 'السماح للمستخدمين باستخدام PayPal للتسجيل في دورة بشكل افتراضي.';
$string['transactions'] = 'معاملات PayPal';
$string['unenrolselfconfirm'] = 'هل تريد بالفعل إلغاء تسجيلك من المقرر "{$a}"؟';
