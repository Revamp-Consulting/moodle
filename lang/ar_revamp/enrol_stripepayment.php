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

$string['addtogroup'] = 'إضافة إلى المجموعة';
$string['addtogroup_help'] = 'إذا قمت بتحديد مجموعة هنا ، ثم عندما يكمل المستخدم عملية الدفع ويسجل في هذه الدورة ، سيتم إضافتها إلى هذه المجموعة.';
$string['assignrole'] = 'تعيين دور';
$string['assignrole_help'] = 'إذا قمت بتحديد دور هنا ، ثم عندما يكمل المستخدم عملية الدفع ويسجل في هذه الدورة ، سيتم تعيين هذا الدور.';
$string['billingaddress'] = 'مطالبة المستخدمين بإدخال عنوان الفوترة الخاص بهم';
$string['billingaddress_desc'] = 'هذا يحدد خيار الدفع الشريط لما إذا كان يجب أن يطلب من المستخدم إدخال عنوان الفوترة الخاص به. يتم إيقاف تشغيله بشكل افتراضي ، ولكن من الجيد تشغيله.';
$string['btntext'] = 'ادفع الآن';
$string['canntenrol'] = 'التسجيل معطل أو غير نشط';
$string['charge_description1'] = 'إنشاء عميل لاستلام البريد الإلكتروني';
$string['charge_description2'] = 'رسوم على تكلفة التسجيل في الدورة الدراسية.';
$string['cost'] = 'تكلفة التسجيل';
$string['costerror'] = 'تكلفة التسجيل ليست رقمية';
$string['costorkey'] = 'يرجى اختيار إحدى طرق التسجيل التالية.';
$string['currency'] = 'عملة';
$string['customwelcomemessage'] = 'رسالة ترحيب مخصصة';
$string['customwelcomemessage_help'] = 'إذا قمت بإدخال بعض النصوص هنا ، فسيتم عرضها بدلاً من النص القياسي “تتطلب هذه الدورة دفعًا للدخول”. في صفحة خيارات التسجيل التي يراها الطلاب عند محاولتهم الدخول إلى دورة لم يكونوا مسجلين فيها. إذا تركت هذا فارغًا ، فسيتم استخدام النص القياسي.';
$string['defaultrole'] = 'تعيين الدور الافتراضي';
$string['defaultrole_desc'] = 'حدد الدور الذي يجب تعيينه للمستخدمين أثناء التسجيل في الشريط';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل حتى هذا التاريخ فقط.';
$string['enrolenddaterror'] = 'لا يمكن أن يكون تاريخ انتهاء التسجيل قبل تاريخ البدء';
$string['enrolmentnew'] = 'الالتحاق الجديد';
$string['enrolmentnewuser'] = 'تسجيل مستخدم جديد';
$string['enrolperiod'] = 'مدة التسجيل';
$string['enrolperiod_desc'] = 'المدة الافتراضية التي يكون فيها التسجيل صالحًا. إذا تم تعيينها إلى الصفر ، فإن مدة التسجيل ستكون غير محدودة بشكل افتراضي.';
$string['enrolperiod_help'] = 'مدة التسجيل صالحة ، بدءا من لحظة تسجيل المستخدم. في حالة الإعاقة ، تكون مدة التسجيل غير محدودة.';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل المستخدمين من هذا التاريخ فصاعدا فقط.';
$string['expiredaction'] = 'إجراءات انتهاء مدة التسجيل';
$string['expiredaction_help'] = 'حدد الإجراء الذي يجب تنفيذه عند انتهاء مدة تسجيل المستخدم. يرجى ملاحظة أن بعض بيانات المستخدم والإعدادات يتم تطهيرها من الدورة أثناء عدم التسجيل في الدورة.';
$string['mailadmins'] = 'إعلام المشرف';
$string['mailstudents'] = 'إعلام الطلاب';
$string['mailteachers'] = 'إعلام المعلمين';
$string['maxenrolled'] = 'الحد الأقصى للمستخدمين المسجلين';
$string['maxenrolled_help'] = 'يحدد الحد الأقصى لعدد المستخدمين الذين يمكن stripeدفع التسجيل. 0 يعني أي حد.';
$string['maxenrolledreached'] = 'وقد تم بالفعل الوصول إلى الحد الأقصى لعدد المستخدمين المسموح لهم بالتسجيل في شريط الدفع.';
$string['messageprovider:stripe_enrolment'] = 'رسائل التسجيل بشريط';
$string['messageprovider:stripepayment_enrolment'] = 'موفر الرسائل';
$string['nocost'] = 'لا توجد تكلفة مرتبطة بالتسجيل في هذه الدورة!';
$string['paymentthanks'] = 'شكرا على دفعتك';
$string['pluginname'] = 'الدفع المشارب';
$string['pluginname_desc'] = 'تسمح لك وحدة الشريط بإعداد دورات مدفوعة الأجر. إذا كانت تكلفة أي دورة هي صفر ، ثم لا يطلب من الطلاب لدفع ثمن الدخول. هناك تكلفة على نطاق الموقع التي قمت بتعيينها هنا كافتراضي للموقع بأكمله ثم إعداد الدورة التي يمكنك تعيينها لكل دورة على حدة. تكلفة الدورة تتجاوز تكلفة الموقع.';
$string['publishablekey'] = 'شريط مفتاح قابل للنشر';
$string['publishablekey_desc'] = 'مفتاح API القابل للنشر من حساب الشريط';
$string['secretkey'] = 'مفتاح سر مخطط';
$string['secretkey_desc'] = 'مفتاح أبي السري من الشريط حساب';
$string['sendpaymentbutton'] = 'إرسال الدفع عبر الشريط';
$string['status'] = 'السماح بالتسجيل في الشريط';
$string['status_desc'] = 'السماح للمستخدمين باستخدام الشريط للتسجيل في دورة بشكل افتراضي.';
$string['stripeaccepted'] = 'المبالغ المقبوولة بشريط';
$string['stripe:config'] = 'تكوين مثيلات تسجيل الشريط';
$string['stripe:manage'] = 'إدارة المستخدمين المسجلين';
$string['stripepayment:config'] = 'تكوين الدفع الشريطية';
$string['stripepayment:manage'] = 'إدارة الدفع الشريطية';
$string['stripepayment:unenrol'] = 'إلغاء التسديد الشريطية';
$string['stripepayment:unenrolself'] = 'الدفع الذاتي للخطوط';
$string['stripe_sorry'] = 'عذرا ، لا يمكنك استخدام البرنامج النصي بهذه الطريقة.';
$string['stripe:unenrol'] = 'إلغاء تسجيل المستخدمين من الدورة';
$string['stripe:unenrolself'] = 'إلغاء التسجيل الذاتي من الدورة';
$string['unenrolselfconfirm'] = 'هل تريد حقا إلغاء التسجيل نفسك من بالطبع "{$a} “?';
$string['validatezipcode'] = 'التحقق من صحة الرمز البريدي للفوترة';
$string['validatezipcode_desc'] = 'هذا يحدد خيار الدفع الشريط لمعرفة ما إذا كان يجب التحقق من عنوان الفوترة كجزء من معالجة الدفع. وهم يوصون بشدة أن يكون هذا الخيار على, للحد من الغش.';
