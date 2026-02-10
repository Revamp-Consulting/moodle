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

$string['canntenrol'] = 'التسجيل معطل أو غير نشط';
$string['canntenrolearly'] = 'لا يمكنك التسجيل حتى الآن يبدأ التسجيل في {$a}.';
$string['canntenrollate'] = 'لا يمكنك التسجيل بعد الآن ، حيث انتهى التسجيل في {$a}.';
$string['cohortnonmemberinfo'] = 'فقط أعضاء الفوج \'{$a}\' يمكنهم تسجيل أنفسهم.';
$string['cohortonly'] = 'فقط أعضاء الفوج';
$string['cohortonly_help'] = 'يمكن أن يقتصر التسجيل الذاتي على أعضاء مجموعة محددة فقط. لاحظ أن تغيير هذا الإعداد ليس له أي تأثير على عمليات التسجيل الموجودة.';
$string['confirmbulkdeleteenrolment'] = 'هل تريد بالتأكيد حذف إدخالات المستخدمين هذه ؟';
$string['customwelcomemessage'] = 'رسالة ترحيب مخصصة';
$string['customwelcomemessage_help'] = 'يمكن إضافة رسالة ترحيب مخصصة كنص عادي أو تنسيق مودل-تلقائي ، بما في ذلك علامات HTML والعلامات متعددة لانج. يمكن تضمين العناصر النائبة التالية في الرسالة: * اسم الدورة: {$a->coursename} * رابط إلى user\'s صفحة الملف الشخصي * البريد الإلكتروني للمستخدم: * اسم المستخدم الكامل';
$string['defaultrole'] = 'تحديد الدور الأساسي';
$string['defaultrole_desc'] = 'حدد الدور الذي يجب تعيينه للمستخدمين أثناء التسجيل الذاتي';
$string['deleteselectedusers'] = 'حذف سجلات المستخدم المحددة';
$string['editselectedusers'] = 'تحرير عمليات تسجيل المستخدم المحددة';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل أنفسهم حتى هذا التاريخ فقط.';
$string['enrolenddaterror'] = 'لا يمكن أن يكون تاريخ الانتهاء للتسجيل قبل تاريخ بداية المقرر الدراسي';
$string['enrolme'] = 'سجلني';
$string['enrolperiod'] = 'مدة التسجيل';
$string['enrolperiod_desc'] = 'المدة الافتراضية التي يكون فيها التسجيل صالحًا. إذا تم تعيينها إلى الصفر ، فإن مدة التسجيل ستكون غير محدودة بشكل افتراضي.';
$string['enrolperiod_help'] = 'طول الوقت الذي يكون فيه التسجيل صالحًا ، بدءًا من اللحظة التي يسجل فيها المستخدم نفسه. في حالة الإعاقة ، تكون مدة التسجيل غير محدودة.';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل أنفسهم من هذا التاريخ فصاعدا فقط.';
$string['expiredaction'] = 'إجراءات انتهاء مدة التسجيل';
$string['expiredaction_help'] = 'حدد الإجراء الذي يجب تنفيذه عند انتهاء مدة تسجيل المستخدم. يرجى ملاحظة أن بعض بيانات المستخدم والإعدادات يتم تطهيرها من الدورة أثناء عدم التسجيل في الدورة.';
$string['expirymessageenrolledbody'] = 'عزيزي {$a->user} ، هذا إشعار بأن تسجيلك في الدورة \'RPHT و @testthistranslatequote .com من المقرر أن تنتهي صلاحيته على. إذا كنت بحاجة إلى مساعدة ، يرجى الاتصال {$a->enroller}.';
$string['expirymessageenrolledsubject'] = 'إشعار انتهاء صلاحية التسجيل الذاتي';
$string['expirymessageenrollerbody'] = 'التسجيل الذاتي في الدورة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ستنتهي صلاحيته خلال الدورة التالية للمستخدمين التالين:';
$string['expirymessageenrollersubject'] = 'إشعار انتهاء صلاحية التسجيل الذاتي';
$string['expirynotifyall'] = 'المعلم والمستخدم المسجل';
$string['expirynotifyenroller'] = 'المعلم فقط';
$string['groupkey'] = 'استخدام مفاتيح تسجيل المجموعة';
$string['groupkey_desc'] = 'استخدم مفاتيح تسجيل المجموعة بشكل افتراضي.';
$string['groupkey_help'] = 'بالإضافة إلى قصر الوصول إلى الدورة على أولئك الذين يعرفون المفتاح فقط ، فإن استخدام مفاتيح التسجيل الجماعي يعني أنه يتم إضافة المستخدمين تلقائيًا إلى المجموعات عند تسجيلهم في الدورة. ملاحظة: يجب تحديد مفتاح التسجيل للدورة في إعدادات التسجيل الذاتي بالإضافة إلى مفاتيح التسجيل الجماعي في إعدادات المجموعة.';
$string['keyholder'] = 'يجب أن تكون قد استلمت مفتاح التسجيل هذا من:';
$string['longtimenosee'] = 'إلغاء التسجيل غير نشط بعد';
$string['longtimenosee_help'] = 'إذا كان المستخدمون haven\'t الوصول إلى دورة لفترة طويلة ، ثم يتم إلغاء تسجيلهم تلقائيا. تحدد هذه المعلمة هذا الحد الزمني.';
$string['maxenrolled'] = 'الحد الأقصى للمستخدمين المسجلين';
$string['maxenrolled_help'] = 'يحدد الحد الأقصى لعدد المستخدمين الذين يمكنهم التسجيل الذاتي. 0 يعني أي حد.';
$string['maxenrolledreached'] = 'تم بالفعل الوصول إلى الحد الأقصى لعدد المستخدمين المسموح لهم بالتسجيل الذاتي.';
$string['messageprovider:expiry_notification'] = 'إشعارات انتهاء صلاحية التسجيل الذاتي';
$string['newenrols'] = 'السماح بالإنضمامات الجديدة';
$string['newenrols_desc'] = 'السماح للمستخدمين بالتسجيل الذاتي في دورات جديدة بشكل افتراضي.';
$string['newenrols_help'] = 'يحدد هذا الإعداد ما إذا كان يمكن للمستخدم التسجيل في هذه الدورة.';
$string['nopassword'] = 'لا حاجة لمفتاح تسجيل';
$string['password'] = 'مفتاح التسجيل';
$string['password_help'] = 'يتيح مفتاح التسجيل الوصول إلى الدورة أن يقتصر على أولئك الذين يعرفون المفتاح فقط. إذا ترك الحقل فارغاً ، يجوز لأي مستخدم التسجيل في الدورة. إذا تم تحديد مفتاح التسجيل ، سيطلب من أي مستخدم يحاول التسجيل في الدورة تقديم المفتاح. لاحظ أن المستخدم يحتاج فقط إلى توفير مفتاح التسجيل مرة واحدة ، عند التسجيل في الدورة.';
$string['passwordinvalid'] = 'مفتاح التسجيل غير صحيح ، يرجى المحاولة مرة أخرى';
$string['passwordinvalidhint'] = 'مفتاح التسجيل غير صحيح. يرجى إعادة المحاولة<br />
(هذا تلميح - إنه يبدأ بـ \'{$a}\'';
$string['pluginname'] = 'التسجيل الذاتي';
$string['pluginname_desc'] = 'البرنامج المساعد للتسجيل الذاتي يسمح للمستخدمين لاختيار الدورات التي يريدون المشاركة فيها. يمكن حماية الدورات من خلال مفتاح التسجيل. داخليًا يتم التسجيل من خلال البرنامج المساعد اليدوي للتسجيل الذي يجب تمكينه في نفس الدورة.';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد للتسجيل الذاتي بتخزين أي بيانات شخصية.';
$string['requirepassword'] = 'طلب مفتاح التسجيل';
$string['requirepassword_desc'] = 'طلب مفتاح التسجيل في الدورات الجديدة ومنع إزالة مفتاح التسجيل من الدورات الحالية.';
$string['role'] = 'الدور المحدد الافتراضي';
$string['self:config'] = 'تكوين مثيلات التسجيل الذاتي';
$string['self:holdkey'] = 'الظهور كحامل مفتاح التسجيل الذاتي';
$string['self:manage'] = 'إدارة المستخدمين المسجلين';
$string['self:unenrol'] = 'إلغاء تسجيل المستخدمين من مقرر';
$string['self:unenrolself'] = 'إلغاء التسجيل الذاتي من الدورة';
$string['sendcoursewelcomemessage'] = 'إرسال رسالة ترحيب بالطبع';
$string['sendcoursewelcomemessage_help'] = 'عندما يسجل المستخدم نفسه في الدورة ، فإنها قد ترسل رسالة ترحيب البريد الإلكتروني. إذا تم إرسالها من جهة اتصال الدورة (افتراضيا المعلم) ، وأكثر من مستخدم واحد لديه هذا الدور ، يتم إرسال البريد الإلكتروني من أول مستخدم يتم تعيينه للدور.';
$string['sendexpirynotificationstask'] = 'التسجيل الذاتي إرسال مهمة إخطارات انتهاء الصلاحية';
$string['showhint'] = 'إظهار التلميح';
$string['showhint_desc'] = 'إظهار الحرف الأول من مفتاح وصول الضيف.';
$string['status'] = 'السماح بالإنضمامات الموجودة';
$string['status_desc'] = 'تمكين طريقة التسجيل الذاتي في الدورات الجديدة.';
$string['status_help'] = 'إذا تم تمكين جنبا إلى جنب مع \'Allow الجديد enrolments\' تعطيل ، فقط المستخدمين الذين تم تسجيلهم ذاتيا سابقا يمكن الوصول إلى الدورة. إذا تم تعطيله ، يتم تعطيل طريقة التسجيل الذاتي هذه بشكل فعال ، حيث يتم تعليق جميع عمليات التسجيل الذاتي الموجودة ولا يمكن للمستخدمين الجدد التسجيل الذاتي.';
$string['syncenrolmentstask'] = 'مهمة مزامنة التسجيل الذاتي';
$string['unenrol'] = 'إلغاء تسجيل المستخدم';
$string['unenrolselfconfirm'] = 'هل تريد بالفعل إلغاء تسجيلك من المقرر "{$a}"؟';
$string['unenroluser'] = 'هل تريد حقا إلغاء التسجيل “{$a->user}” من بالطبع "{$a->course} “؟';
$string['unenrolusers'] = 'إلغاء تسجيل المستخدمين';
$string['usepasswordpolicy'] = 'استخدام سياسة كلمة المرور';
$string['usepasswordpolicy_desc'] = 'استخدم سياسة كلمة المرور القياسية لمفاتيح التسجيل.';
$string['welcometocourse'] = 'مرحبا في {$a}';
$string['welcometocoursetext'] = 'مرحبا في {$a->coursename}!
من الأشياء التي يجب أن تفعلها ابتداء أن تقوم بتعديل الصفحة السيرة الذاتية خلال المقرر الدراسي حتى نعرف المزيد عنك
 {$a->profileurl}';
