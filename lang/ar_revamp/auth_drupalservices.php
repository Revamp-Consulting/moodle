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

$string['auth_drupalservicescantinsert'] = 'خطأ مودل دب. لا يمكن إدراج المستخدم: {$a}';
$string['auth_drupalservicescantupdate'] = 'خطأ مودل دب. لا يمكن تحديث المستخدم: {$a}';
$string['auth_drupalservices_cohorts'] = 'إنشاء مجموعات من خلال النظر في عرض مخصص على دروباله.';
$string['auth_drupalservices_cohorts_key'] = 'إنشاء مجموعات';
$string['auth_drupalservices_cohort_view'] = 'المسار إلى عرض الأتراب.';
$string['auth_drupalservices_cohort_view_key'] = 'المسار إلى عرض الأتراب';
$string['auth_drupalservicescreateaccount'] = 'غير قادر على إنشاء حساب موودل للمستخدم {$a}';
$string['auth_drupalservicesdeleteuser'] = 'المستخدم المحذوف {$a->name} معرف {$a->id}';
$string['auth_drupalservicesdeleteusererror'] = 'خطأ في حذف المستخدم {$a}';
$string['auth_drupalservicesdescription'] = 'يتيح هذا المكون الإضافي للمصادقة تسجيل الدخول الفردي (SSO) مع Drupal. ستبحث هذه الوحدة عن ملف تعريف ارتباط Drupal الذي يمثل جلسة عمل صالحة ومصادقة ، وسوف تستخدمه لإنشاء جلسة Moodle مصادق عليها لنفس المستخدم. سيتم مزامنة مستخدم دروفال مع المستخدم المقابل في موودل. إذا لم يكن المستخدم موجودًا بعد في Moodle ، فسيتم إنشاؤه. يجب تثبيت خدمات دروبل وتكوينها على دروبل. الرجاء قراءة ملف README للحصول على إرشادات التثبيت.';
$string['auth_drupalservices_host_uri'] = 'اسم المضيف ومسار موقع Drupal الذي تستخدمه لـ SSO. تضمين بروتوكول (http: // أو https: //) ولا شرطة مائلة زائدة.';
$string['auth_drupalservices_host_uri_key'] = 'عنوان URL لموقع دروبل';
$string['auth_drupalservices_logout_drupal'] = 'وينبغي التحقق من ذلك عادة. إذا كان موقع دروفال الخاص بك يستخدم وحدات المستخدم التنكر أو devel التبديل ، وسوف تحتاج إلى تعطيل هذا للسماح للتبديل أسهل بين المستخدمين.';
$string['auth_drupalservices_logout_drupal_key'] = 'تسجيل الخروج من دروفال عندما يحدث الخروج مودل';
$string['auth_drupalservicesnorecords'] = 'قاعدة بيانات دروبل ليس لديها سجلات المستخدم!';
$string['auth_drupalservices_remote_pw'] = 'هذه هي كلمة مرور المستخدم البعيد.';
$string['auth_drupalservices_remote_pw_key'] = 'كلمة مرور المستخدم البعيد';
$string['auth_drupalservices_remote_user'] = 'هذا هو المستخدم دروبل المستخدمة للحصول على فهرس جميع المستخدمين عند المزامنة. يجب أن تكون قادرة على الحصول على فهارس غير محدودة ، لذلك تعيين هذا الإذن لهذا المستخدم. انظر المستندات.';
$string['auth_drupalservices_remote_user_key'] = 'اسم المستخدم عن بعد';
$string['auth_drupalservicesremove_user'] = 'حدد ما يجب القيام به مع حسابات المستخدمين الداخلية أثناء المزامنة الجماعية عند إزالة المستخدمين من دروفال. يتم إحياء المستخدمين المعلقون فقط تلقائيًا إذا ظهروا مرة أخرى في Drupal.';
$string['auth_drupalservicesremove_user_key'] = 'تمت إزالة دروبل المستخدم';
$string['auth_drupalservicessuspenduser'] = 'مستخدم موقوف {$a->name} معرف {$a->id}';
$string['auth_drupalservicessuspendusererror'] = 'خطأ في تعليق المستخدم {$a}';
$string['auth_drupalservicesupdateuser'] = 'مستخدم محدث {$a}';
$string['auth_drupalservicesuserstoremove'] = 'إدخالات المستخدم التي يجب إزالتها: {$a}';
$string['auth_drupalservicesuserstoupdate'] = 'إدخالات المستخدم للتحديث: {$a}';
$string['fieldmap'] = 'قيمة دروبل ل {$a}';
$string['pluginname'] = 'دروبل للخدمات';
$string['servicesettings_header'] = 'إعدادات خدمة ويب دروبل';
$string['servicesettings_header_info'] = 'الإعدادات التالية تخبر Moodle كيفية الوصول إلى موقع Drupal لإنشاء SSO.';
$string['servicesettings_header_info_firsttime'] = 'يبدو أن هذه هي المرة الأولى التي يتم فيها تكوين هذا البرنامج المساعد. حاول Moodle اكتشاف تكوين SSO الصحيح تلقائيًا. يرجى التحقق من أن عنوان URL المضيف دروبل صحيح.';
$string['servicestatus_header'] = 'حالة خدمة دروبالِ';
$string['servicestatus_header_info'] = 'يتم سرد حالة اتصال Moodle/Drupal SSO أدناه';
$string['userfieldmap_header'] = 'تعيينات حقول المستخدم';
$string['userfieldmap_header_desc'] = 'ترتبط تعيينات حقول المستخدم حقول ملف تعريف المستخدم Moodle مع حقول ملف تعريف المستخدم Drupal. سيتم تحديث هذه الرسائل عندما يقوم المستخدمون بتسجيل الدخول لأول مرة إلى moodle ، وفي كل مرة يتم فيها تحديث جلسة moodle. إذا تم تكوين استيراد المستخدم بالجملة وتمكينه أدناه ، سيتم أيضًا تحديث ملفات تعريف مستخدم Moodle على تشغيل المزامنة التالية بعد تغييرها.';
$string['userimport_header'] = 'إعدادات استيراد/ترحيل المستخدم';
$string['userimport_header_desc'] = 'تنطبق هذه الإعدادات على استيراد المستخدمين السائبة من دروبل إلى موودل عبر البرنامج النصي sync_users.php. يجب إنشاء حساب مستخدم في دروفال يحتوي على دور “خدمات مودل” المرتبط به. يجب توفير بيانات اعتماد المستخدمين أدناه. سيكون لكل مستخدم مستورد قيم ملف تعريف تستخدم تعيينات الحقول المحددة في المقطع السابق.';
