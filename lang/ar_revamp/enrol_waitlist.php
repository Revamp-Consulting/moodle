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

$string['confirmation'] = 'إذا كنت المضي قدما سوف تكون مسجلا في هذه الدورة. <br><br>هل أنت متأكد أنك تريد فعل هذا ؟';
$string['confirmation_cancel'] = 'ألغى';
$string['confirmationfull'] = '<strong>هذه الدورة محجوزة حاليا. إذا قمت بالمتابعة سيتم وضعك على قائمة الانتظار وسيتم تسجيلك تلقائيا وإبلاغك عن طريق البريد الإلكتروني في حالة توافر مساحات كافية .</strong> <br>';
$string['confirmation_no'] = 'لا';
$string['confirmation_yes'] = 'نعم';
$string['continue'] = 'استمر';
$string['customwelcomemessage'] = 'رسالة ترحيب مخصصة';
$string['defaultrole'] = 'تعيين الدور الافتراضي';
$string['defaultrole_desc'] = 'حدد الدور الذي يجب تعيينه للمستخدمين أثناء التسجيل في قائمة الانتظار';
$string['disable'] = 'لا يمكنك تسجيل نفسك في هذه الدورة.';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل أنفسهم حتى هذا التاريخ فقط.';
$string['enrolenddaterror'] = 'لا يمكن أن يكون تاريخ انتهاء التسجيل قبل تاريخ البدء';
$string['enrolme'] = 'التسجيل لي';
$string['enrolperiod'] = 'مدة التسجيل';
$string['enrolperiod_desc'] = 'طول المدة الافتراضية التي يكون فيها التسجيل صالحًا (بالثواني). إذا تم تعيينها إلى الصفر ، فإن مدة التسجيل ستكون غير محدودة بشكل افتراضي.';
$string['enrolperiod_help'] = 'طول الوقت الذي يكون فيه التسجيل صالحًا ، بدءًا من اللحظة التي يسجل فيها المستخدم نفسه. في حالة الإعاقة ، تكون مدة التسجيل غير محدودة.';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل أنفسهم من هذا التاريخ فصاعدا فقط.';
$string['enrolusers'] = 'تسجيل المستخدمين';
$string['faculty'] = 'كلية';
$string['groupkey'] = 'استخدام مفاتيح تسجيل المجموعة';
$string['groupkey_desc'] = 'استخدم مفاتيح تسجيل المجموعة بشكل افتراضي.';
$string['groupkey_help'] = 'بالإضافة إلى قصر الوصول إلى الدورة على أولئك الذين يعرفون المفتاح فقط ، فإن استخدام مفتاح التسجيل الجماعي يعني إضافة المستخدمين تلقائيًا إلى المجموعة عند تسجيلهم في الدورة. لاستخدام مفتاح التسجيل في المجموعة ، يجب تحديد مفتاح التسجيل في إعدادات الدورة بالإضافة إلى مفتاح التسجيل في المجموعة في إعدادات المجموعة.';
$string['lineconfirm'] = '<br>هل أنت متأكد أنك تريد فعل هذا ؟';
$string['lineinfo'] = '<br>عدد الأشخاص الذين ينتظرون أمامك:';
$string['longtimenosee'] = 'إلغاء التسجيل غير نشط بعد';
$string['longtimenosee_help'] = 'إذا كان المستخدمون haven\'t الوصول إلى دورة لفترة طويلة ، ثم يتم إلغاء تسجيلهم تلقائيا. تحدد هذه المعلمة هذا الحد الزمني.';
$string['manage::assign'] = 'تعيين';
$string['manage::define'] = 'تعريف';
$string['maxenrolled'] = 'الحد الأقصى للمستخدمين المسجلين';
$string['maxenrolled_help'] = 'يحدد الحد الأقصى لعدد المستخدمين الذين يمكنهم التسجيل في قائمة الانتظار. 0 يعني أي حد.';
$string['maxenrolledreached'] = 'تم بالفعل الوصول إلى الحد الأقصى لعدد المستخدمين المسموح لهم بالتسجيل في قائمة الانتظار.';
$string['nocursefields'] = 'لا يوجد حقول';
$string['password'] = 'مفتاح التسجيل';
$string['password_help'] = 'يتيح مفتاح التسجيل الوصول إلى الدورة أن يقتصر على أولئك الذين يعرفون المفتاح فقط. إذا ترك الحقل فارغاً ، يجوز لأي مستخدم التسجيل في الدورة. إذا تم تحديد مفتاح التسجيل ، سيطلب من أي مستخدم يحاول التسجيل في الدورة تقديم المفتاح. لاحظ أن المستخدم يحتاج فقط إلى توفير مفتاح التسجيل مرة واحدة ، عند التسجيل في الدورة.';
$string['passwordinvalid'] = 'مفتاح التسجيل غير صحيح ، يرجى المحاولة مرة أخرى';
$string['passwordinvalidhint'] = 'مفتاح التسجيل هذا غير صحيح ، يرجى المحاولة مرة أخرى<br /> (Here\'s تلميح - يبدأ مع \'RPHT ، @testthistranslatequote .com)';
$string['pluginname'] = 'التسجيل في قائمة الانتظار';
$string['pluginname_desc'] = 'يسمح البرنامج المساعد للتسجيل في قائمة الانتظار للمستخدمين باختيار الدورات التي يرغبون في المشاركة فيها. يمكن حماية الدورات من خلال مفتاح التسجيل. داخليًا يتم التسجيل من خلال البرنامج المساعد اليدوي للتسجيل الذي يجب تمكينه في نفس الدورة.';
$string['profilecreatefield'] = 'إنشاء قائمة انتظار جديدة';
$string['profiledescription2'] = 'الوصف2 من الحقل';
$string['profilefield'] = 'مجال';
$string['requirepassword'] = 'طلب مفتاح التسجيل';
$string['requirepassword_desc'] = 'طلب مفتاح التسجيل في الدورات الجديدة ومنع إزالة مفتاح التسجيل من الدورات الحالية.';
$string['role'] = 'تعيين دور';
$string['sendcoursewelcomemessage'] = 'إرسال رسالة ترحيب بالطبع';
$string['sendcoursewelcomemessage_help'] = 'إذا تم تمكين المستخدمين ، يتلقى رسالة ترحيب عبر البريد الإلكتروني عندما يسجلون نادل في دورة.';
$string['showhint'] = 'إظهار التلميح';
$string['showhint_desc'] = 'إظهار الحرف الأول من مفتاح وصول الضيف.';
$string['status'] = 'السماح بتسجيل قوائم الانتظار';
$string['status_desc'] = 'السماح للمستخدمين بالتسجيل في قائمة الانتظار في الدورة بشكل افتراضي.';
$string['status_help'] = 'يحدد هذا الإعداد ما إذا كان يمكن للمستخدم التسجيل (وأيضا إلغاء التسجيل إذا كان لديه الإذن المناسب) نفسه من الدورة.';
$string['unenrolwaitlistconfirm'] = 'هل تريد حقا إلغاء التسجيل "{$a} “؟';
$string['usepasswordpolicy'] = 'استخدام سياسة كلمة المرور';
$string['usepasswordpolicy_desc'] = 'استخدم سياسة كلمة المرور القياسية لمفاتيح التسجيل.';
$string['users_on_waitlist'] = 'المستخدمون على قائمة الانتظار';
$string['waitlist:config'] = 'تكوين مثيلات تسجيل قائمة الانتظار';
$string['waitlisted_users'] = 'المستخدمون المدرجون في قائمة الانتظار';
$string['waitlistinfo'] = '<b>هذه الدورة محجوزة حاليا</b>. <br/><br/>شكرا لك على طلب الطلب الخاص بك. تم وضعك على قائمة الانتظار وسيتم إعلامه عبر البريد الإلكتروني في حالة توفر مساحة.';
$string['waitlist:manage'] = 'إدارة المستخدمين المسجلين';
$string['waitlist:unenrol'] = 'إلغاء تسجيل المستخدمين من الدورة';
$string['waitlist:unenrolself'] = 'إلغاء التسجيل الذاتي من الدورة';
$string['waitlist:unenrolwaitlist'] = 'قائمة انتظار أونرول من الدورة';
$string['welcometocourse'] = 'مرحبا بكم في {$a}';
$string['welcometocoursetext'] = '<p>مرحبا بكم في {$a->coursename}! </p> <p>تاريخ البدء: {$a->startdate}</p> <p>وصف الدورة:</p> <p>{$a->summary}</p>';
