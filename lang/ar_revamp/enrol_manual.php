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

$string['advanced'] = 'متقدم';
$string['alterstatus'] = 'حالة تغيير';
$string['altertimeend'] = 'تغيير وقت الانتهاء';
$string['altertimestart'] = 'تغيير وقت البدء';
$string['assignrole'] = 'تعيين دور';
$string['assignroles'] = 'تعيين الأدوار';
$string['browsecohorts'] = 'تصفح مجموعات';
$string['browseusers'] = 'تصفح المستخدمين';
$string['confirmbulkdeleteenrolment'] = 'هل تريد بالتأكيد حذف إدخالات المستخدمين هذه ؟';
$string['defaultperiod'] = 'مدة التسجيل الافتراضية';
$string['defaultperiod_desc'] = 'المدة الافتراضية التي يكون فيها التسجيل صالحًا. إذا تم تعيينها إلى الصفر ، فإن مدة التسجيل ستكون غير محدودة بشكل افتراضي.';
$string['defaultperiod_help'] = 'طول الوقت الافتراضي الذي يكون فيه التسجيل صالحًا ، بدءًا من لحظة تسجيل المستخدم. في حالة تعطيل ، تكون مدة التسجيل غير محدودة بشكل افتراضي.';
$string['defaultstart'] = 'بدء التسجيل الافتراضي';
$string['deleteselectedusers'] = 'حذف سجلات المستخدم المحددة';
$string['editselectedusers'] = 'تحرير عمليات تسجيل المستخدم المحددة';
$string['enrolledincourserole'] = 'تم التسجيل في عنوان “{$a->course}” باسم “{$a->role}”';
$string['enrolusers'] = 'تسجيل المستخدمين';
$string['enroluserscohorts'] = 'تسجيل مستخدمين وفراقات مختارة';
$string['expiredaction'] = 'إجراءات انتهاء مدة التسجيل';
$string['expiredaction_help'] = 'حدد الإجراء الذي يجب تنفيذه عند انتهاء مدة تسجيل المستخدم. يرجى ملاحظة أن بعض بيانات المستخدم والإعدادات يتم تطهيرها من الدورة أثناء عدم التسجيل في الدورة.';
$string['expirymessageenrolledbody'] = 'عزيزي {$a->user} ، هذا إشعار بأن تسجيلك في الدورة \'RPHT و @testthistranslatequote .com من المقرر أن تنتهي صلاحيته على. إذا كنت بحاجة إلى مساعدة ، يرجى الاتصال {$a->enroller}.';
$string['expirymessageenrolledsubject'] = 'إخطار انتهاء مدة التسجيل';
$string['expirymessageenrollerbody'] = 'التسجيل في الدورة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ستنتهي صلاحيته خلال الفترة التالية من قبل المستخدمين:';
$string['expirymessageenrollersubject'] = 'إخطار انتهاء مدة التسجيل';
$string['manual:config'] = 'تكوين مثيلات التسجيل اليدوي';
$string['manual:enrol'] = 'تسجيل المستخدمين';
$string['manual:manage'] = 'إدارة عمليات تسجيل المستخدمين';
$string['manualpluginnotinstalled'] = 'لم يتم تثبيت المكون الإضافي “اليدوي” بعد';
$string['manual:unenrol'] = 'إلغاء تسجيل المستخدمين من هذا المقرر.';
$string['manual:unenrolself'] = 'إلغاء التسجيل الذاتي من الدورة';
$string['messageprovider:expiry_notification'] = 'إشعارات انتهاء صلاحية التسجيل اليدوية';
$string['now'] = 'الآن';
$string['pluginname'] = 'المسجلين بشكل يدوي';
$string['pluginname_desc'] = 'يسمح البرنامج المساعد للتسجيل اليدوي للمستخدمين بالتسجيل يدويا عن طريق رابط في إعدادات إدارة الدورة ، من قبل مستخدم مع الأذونات المناسبة مثل المعلم. يجب تمكين البرنامج المساعد عادة ، لأن بعض الإضافات الأخرى للتسجيل ، مثل التسجيل الذاتي ، تتطلب ذلك.';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد للالتحاق اليدوي بتخزين أي بيانات شخصية.';
$string['selectcohorts'] = 'إختر مجموعات';
$string['selection'] = 'اختيار';
$string['selectusers'] = 'تحديد المستخدمين';
$string['sendexpirynotificationstask'] = 'التسجيل اليدوي إرسال مهمة إخطارات انتهاء الصلاحية';
$string['status'] = 'تفعيل التسجيل بشكل يدوي';
$string['status_desc'] = 'السماح بالوصول إلى الدورة التدريبية للمستخدمين المسجلين داخليا.وينبغي الحفاظ على تمكين ذلك في معظم الحالات.';
$string['statusdisabled'] = 'معطل';
$string['statusenabled'] = 'ممكّن';
$string['status_help'] = 'يحدد هذا الإعداد ما إذا كان يمكن تسجيل المستخدمين يدويا ، من خلال رابط في إعدادات إدارة الدورة ، من قبل مستخدم لديه أذونات مناسبة مثل المعلم.';
$string['syncenrolmentstask'] = 'مهمة التسجيل اليدوي لمزامنة التسجيل';
$string['unenrol'] = 'إلغاء تسجيل المستخدم';
$string['unenrolselectedusers'] = 'إلغاء تسجيل المستخدمين المحددين';
$string['unenrolselfconfirm'] = 'هل تريد بالفعل إلغاء تسجيلك من المقرر "{$a}"؟';
$string['unenroluser'] = 'هل تريد حقا إلغاء التسجيل “{$a->user}” من بالطبع "{$a->course} “؟';
$string['unenrolusers'] = 'إلغاء تسجيل المستخدمين';
$string['wscannotenrol'] = 'المثال المساعد لا يمكن تسجيل المستخدم يدويا في معرف الدورة = {$a->courseid}';
$string['wsnoinstance'] = 'دليل التسجيل المساعد المثال doesn\'t موجود أو معطل للدورة (معرف = {$a->courseid})';
$string['wsusercannotassign'] = 'لديك don\'t الإذن لتعيين هذا الدور ({$a->roleid}) لهذا المستخدم (و) في هذه الدورة (و).';
