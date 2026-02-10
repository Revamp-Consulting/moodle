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

$string['delete_local_objects_task'] = 'نظام ملفات الكائن حذف مهمة الكائنات المحلية';
$string['generate_status_report_task'] = 'مهمة مولد تقرير حالة الكائن';
$string['not_enabled'] = 'لم يتم تمكين مهام خلفية نظام ملفات الكائن. لن تقوم الكائنات بنقل الموقع حتى تقوم بذلك.';
$string['object_status:files'] = 'كائنات';
$string['object_status:last_run'] = 'تم إنشاء هذا التقرير على {$a}';
$string['object_status:location'] = 'موقع الكائن';
$string['object_status:location:duplicated'] = 'مكررة في filedir ووحدات تخزين خارجية';
$string['object_status:location:error'] = 'مفقود من filedir والتخزين الخارجي';
$string['object_status:location:external'] = 'فقط في وحدة التخزين الخارجية';
$string['object_status:location:local'] = 'فقط في filedir';
$string['object_status:location:total'] = 'مجموع';
$string['object_status:location:unknown'] = 'موقع كائن غير معروف';
$string['object_status:never_run'] = 'لم يتم تشغيل مهمة إنشاء هذا التقرير.';
$string['object_status:page'] = 'حالة الكائن';
$string['object_status:size'] = 'الحجم الإجمالي';
$string['pluginname'] = 'نظام ملفات تخزين الكائنات';
$string['pull_objects_from_storage_task'] = 'مهمة تنزيل كائنات نظام ملفات الكائن';
$string['push_objects_to_storage_task'] = 'مهمة تحميل نظام ملفات الكائن';
$string['recover_error_objects_task'] = 'مهمة استرداد خطأ الكائن';
$string['settings'] = 'إعدادات';
$string['settings:aws:bucket'] = 'دلو';
$string['settings:aws:bucket_help'] = 'الأمازون S3 دلو لتخزين الملفات في.';
$string['settings:aws:header'] = 'إعدادات أمازون S3';
$string['settings:aws:key'] = 'مفتاح';
$string['settings:aws:key_help'] = 'بيانات اعتماد أمازون S3 الرئيسية.';
$string['settings:aws:region'] = 'منطقة';
$string['settings:aws:region_help'] = 'الأمازون S3 واجهة برمجة التطبيقات المنطقة.';
$string['settings:aws:secret'] = 'سر';
$string['settings:aws:secret_help'] = 'الأمازون S3 الاعتماد السري.';
$string['settings:azure:accountname'] = 'اسم الحساب';
$string['settings:azure:accountname_help'] = 'اسم حساب التخزين.';
$string['settings:azure:container'] = 'اسم الحاوية';
$string['settings:azure:container_help'] = 'اسم الحاوية التي ستخزن النقط.';
$string['settings:azure:header'] = 'إعدادات تخزين Azure Blob';
$string['settings:azure:sastoken'] = 'توقيع وصول مشترك';
$string['settings:azure:sastoken_help'] = 'يجب أن يحتوي توقيع الوصول المشترك هذا على القبيلتين التاليتين فقط. اقرأ واكتب.';
$string['settings:clientnotavailable'] = 'العميل الذي تم تكوينه \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com غير متوفر. الرجاء تثبيت التبعيات المطلوبة.';
$string['settings:clientselection:header'] = 'تحديد نظام ملفات التخزين';
$string['settings:clientselection:matchfilesystem'] = 'يطابق هذا الإعداد $CFG- > alternative_file_system_class';
$string['settings:clientselection:mismatchfilesystem'] = 'لا يطابق هذا الإعداد $CFG- > alternative_file_system_class';
$string['settings:clientselection:title'] = 'نظام ملفات التخزين';
$string['settings:clientselection:title_help'] = 'نظام ملفات التخزين هذا هو أيضا نظام الملفات النشط لمهام الخلفية.';
$string['settings:connectionfailure'] = 'تعذر تأسيس الاتصال بتخزين الكائن الخارجي.';
$string['settings:connectionsuccess'] = 'يمكن إنشاء اتصال لتخزين الكائن الخارجي.';
$string['settings:consistencydelay'] = 'تأخير الاتساق';
$string['settings:consistencydelay_help'] = 'متى يجب أن يكون الكائن موجودًا بعد نقله إلى تخزين كائن خارجي قبل أن يكون مرشحًا للحذف محليًا.';
$string['settings:deleteerror'] = 'تعذر حذف الكائن من تخزين الكائن الخارجي.';
$string['settings:deletelocal'] = 'حذف الكائنات المحلية';
$string['settings:deletelocal_help'] = 'حذف الكائنات المحلية بمجرد أن تكون في تخزين الكائن الخارجي بعد تأخير التناسق.';
$string['settings:deletesuccess'] = 'يمكن حذف الكائن من تخزين الكائن الخارجي - فمن غير المستحسن للمستخدم أن يكون أذونات حذف.';
$string['settings:enablelogging'] = 'تمكين التسجيل في الوقت الحقيقي';
$string['settings:enablelogging_help'] = 'تمكين أو تعطيل تسجيل نظام الملفات. سيتم إخراج المعلومات التشخيصية إلى سجل أخطاء php.';
$string['settings:enabletasks'] = 'تمكين مهام النقل';
$string['settings:enabletasks_help'] = 'تمكين أو تعطيل مهام نظام ملفات الكائن التي تنقل الملفات بين filedir وتخزين الكائن الخارجي.';
$string['settings:filetransferheader'] = 'إعدادات نقل الملفات';
$string['settings:generalheader'] = 'الإعدادات العامة';
$string['settings:handlernotset'] = 'لم يتم تعيين $CFG- > alternative_file_system_class ، لن يتمكن نظام الملفات من القراءة من تخزين الكائن الخارجي. لا تزال مهام الخلفية تعمل.';
$string['settings:maxtaskruntime'] = 'أقصى وقت تشغيل مهمة النقل';
$string['settings:maxtaskruntime_help'] = 'مهام الخلفية التعامل مع نقل الكائنات من وإلى تخزين الكائن الخارجي. يتحكم هذا الإعداد في الحد الأقصى لوقت التشغيل لكافة المهام ذات الصلة بنقل الكائنات.';
$string['settings:minimumage'] = 'الحد الأدنى للسن';
$string['settings:minimumage_help'] = 'الحد الأدنى للعمر الذي يجب أن يوجد كائن على filedir المحلي قبل أن يتم النظر في نقله.';
$string['settings:permissioncheckpassed'] = 'تم تمرير التحقق من الأذونات.';
$string['settings:preferexternal'] = 'تفضل الكائنات الخارجية';
$string['settings:preferexternal_help'] = 'إذا تم تخزين ملف محليًا وفي تخزين كائن خارجي ، فاقرأ من خارجي \\. هذا الإعداد هو أساسا لأغراض الاختبار ويدخل النفقات العامة للتحقق من الموقع.';
$string['settings:readfailure'] = 'تعذر قراءة الكائن من مخزن الكائن الخارجي.';
$string['settings:sizethreshold'] = 'الحد الأدنى للحجم (KB)';
$string['settings:sizethreshold_help'] = 'الحد الأدنى لحجم الحد الأدنى لنقل الكائنات إلى تخزين كائن خارجي. إذا كانت الكائنات أكثر من هذا الحجم سيتم نقلها.';
$string['settings:writefailure'] = 'تعذر كتابة الكائن إلى تخزين الكائن الخارجي.';
