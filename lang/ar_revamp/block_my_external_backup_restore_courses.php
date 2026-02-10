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

$string['cantrestorecourseincategorycontext'] = 'المستخدم “{$a->username}” can\'t استعادة الدورة في الفئة "" “بسبب القدرة على المزاج/بالطبع: إنشاء. \\ n سيتم استعادة الدورة في الفئة” "".';
$string['cantrestorecourseindefaultcategorycontext'] = 'المستخدم “{$a->username}” can\'t استعادة الدورة في الفئة الافتراضية "" "بسبب القدرة على المزاج/بالطبع: إنشاء.';
$string['categorytable'] = 'اسم جدول قاعدة البيانات حيث يتم تخزين معلومات الفئة';
$string['categorytable_categoryfield'] = 'حقل جدول قاعدة البيانات الفريد الذي يمثل الفئة نفسها للمزاج الحالي والأجنبي ضمنية';
$string['categorytable_categoryfield_desc'] = 'حقل جدول قاعدة البيانات الفريد الذي يمثل الفئة نفسها للمزاج الحالي والأجنبي ضمنية';
$string['categorytable_desc'] = 'اسم جدول قاعدة البيانات حيث يتم تخزين معلومات الفئة';
$string['categorytable_foreignkey'] = 'مفتاح خارجي لجدول قاعدة البيانات لمعرف الفئة';
$string['categorytable_foreignkey_desc'] = 'مفتاح خارجي لجدول قاعدة البيانات لمعرف الفئة';
$string['choose_to_restore'] = 'تحديد للاستعادة';
$string['defaultcategory'] = 'معرف الفئة حيث استعادة الدورات بشكل افتراضي';
$string['defaultcategory_desc'] = 'معرف الفئة حيث استعادة الدورات بشكل افتراضي';
$string['error_mail_main_message'] = 'حدثت أخطاء أثناء استعادة دورة “{$a->externalcoursename}” من منصة موودل {$a->externalmoodle} إلى منصة موودل. ~ ككت ~ nانظر التفاصيل أدناه. ~ ككت ~ ن';
$string['error_mail_subject'] = '[استعادة مسار Moodle]: خطأ أثناء استعادة دورة خارجية';
$string['error_mail_task_error_message'] = '{$a->message}. ~ كما ~ ن';
$string['error_mail_task_error_message_courseid'] = 'العنوان الداخلي: {$a->courseid}: {$a->message}. ~ مثل ~ ن';
$string['error_msg_admin'] = 'خطأ بالطبع مع معرف خارجي {$externalcourseid} والمعرف الداخلي {$courseid} ، من ، لاسم المستخدم: \\';
$string['executiontime'] = 'الوقت التقديري للتنفيذ';
$string['external_moodle'] = 'قائمة الموودل الخارجية للاتصال';
$string['externalmoodlecourselist'] = 'قائمة الدورات المودلز الخارجية';
$string['external_moodleDesc'] = 'قائمة منسقة من الموودل الخارجي كما moodle_url1 ، token_compte_webservice_moodle_externe1 ؛ moodle_url2 ، token_compte_webservice_moodle_externe2 ؛...';
$string['externalmoodlehelpsection'] = 'في الجدول folling:</ul> <ul><li> تحقق لتحديد الدورات عن بعد التي تريد استعادتها على لوحة forme الحالية</li><li> انقر فوق زر “إرسال” ثم يتم جدولة الدورات ليتم استعادتها. <br><br>يمكنك استشارة حالة المقرر الخاص بك لدورات الترميم (التاريخ المقرر ، إعادة الترميم الانتهاء ،...). <br> سيتم إرسال إشعار رسالة بمجرد استعادة الدورة التدريبية.';
$string['includeexternalurlinmail'] = 'تضمين رابط منصة خارجية في بريد الإعلام';
$string['includeexternalurlinmail_desc'] = 'تضمين رابط منصة خارجية في بريد الإعلام';
$string['invalidusername'] = 'ليس لديك حساب على هذا النظام الأساسي';
$string['keepcategory'] = 'الاحتفاظ بالفئة الأصلية';
$string['limitend'] = 'إنهاء وقت التنفيذ';
$string['limitend_desc'] = 'إنهاء وقت التنفيذ';
$string['limitstart'] = 'وقت بدء التنفيذ';
$string['limitstart_desc'] = 'وقت بدء التنفيذ';
$string['mailexternalmoodleinfo'] = '{$a->externalmoodlesitename} ({$a->externalmoodleurl})';
$string['maillocalmoodleinfo'] = '{$a->site} ({$a->siteurl})';
$string['messageprovider:restorationfailed'] = 'إعلام أن دورة خارجية كما فشل في استعادة';
$string['messageprovider:restorationsuccess'] = 'إعلام أنه يتم استعادة دورة خارجية بنجاح';
$string['misconfigured_plugin'] = 'مكون إضافي غير مهيأ';
$string['my_external_backup_restore_courses:addinstance'] = 'إضافة مثيل استرداد النسخ الاحتياطي استعادة الدورات من الموودل الخارجي';
$string['my_external_backup_restore_courses:can_retrieve_courses'] = 'استرداد ملفات النسخ الاحتياطي الخارجية';
$string['my_external_backup_restore_courses:can_see_backup_courses'] = 'عرض الدورات الاحتياطية';
$string['my_external_backup_restore_courses:myaddinstance'] = 'إضافة مثيل استرداد دورات النسخ الاحتياطي من الموودل الخارجي إلى لوحة التحكم';
$string['my_external_backup_restore_courses_task'] = 'استعادة الدورة من مهمة مودلز عن بعد';
$string['my_external_backup_restore_courses:view'] = 'انظر \'Restore الدورات من كتلة Moodles\' عن بعد';
$string['NA'] = 'غير ناص/أ';
$string['nextruntime'] = 'تم تنفيذ';
$string['noexternalmoodleconnected'] = 'لا يوجد مودل خارجي متصل';
$string['notexistinginternalcategory'] = 'المستخدم “{$a->username}” can\'t استعادة الدورة في الفئة "" "لأن الفئة الداخلية المعطاة لم تعد موجودة بعد الآن \\ n.';
$string['pluginname'] = 'استعادة الدورات من Moodles عن بعد';
$string['restore'] = 'استعادة دورة تدريبية';
$string['restorecourseinoriginalcategory'] = 'استعادة الدورة في فئتها إن أمكن';
$string['restorecourseinoriginalcategory_desc'] = 'استعادة الدورة في فئتها إن أمكن. وهذا يتطلب الإضافات course_category_types المحلية (فئات الدورات مزامنة معلومات النظام).';
$string['restorecourses'] = 'استعادة الدورات';
$string['roles_included_in_external_courses_search'] = 'الأدوار في الدورة لإضافتها إلى البحث عن الدورة الخارجية';
$string['roles_included_in_external_courses_search_Desc'] = 'الأدوار في الدورة لإضافة إلى البحث بالطبع الخارجي أثناء البحث في حقول المستخدم: الأسماء القصيرة المحددة بواسطة اقتباس بسيط `\' وفصلها ،';
$string['status_0'] = 'مجدولة';
$string['status_1'] = 'في التقدم';
$string['status_-1'] = 'خطأ';
$string['status_2'] = 'تم تنفيذ';
$string['success_mail_main_message'] = 'استعادة الدورة “{$a->externalcoursename}” من منصة موودل {$a->externalmoodle} إلى منصة موودل.';
$string['success_mail_subject'] = '[استعادة دورة Moodle]: دورة خارجية استعادة بنجاح';
$string['timelimitedmod'] = 'إعدام بيتوين اثنين مرة وزارة الدفاع';
$string['timelimitedmod_desc'] = 'تنفيذ بيتوين اثنين من وزارة الدفاع الوقت يعني أن المهمة المرتبطة التي استيراد واستعادة الدورات من الموودل الخارجي لن تعمل بعد قبل وبعد تحديد الحدود الزمنية';
$string['warningstoowner'] = 'إظهار التحذيرات لمالك الدورة المستعادة';
$string['warningstoowner_desc'] = 'إظهار التحذيرات لمالك الدورة المستعادة';
