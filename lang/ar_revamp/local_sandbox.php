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

$string['adjustcoursestartdate'] = 'ضبط تاريخ بدء الدورة';
$string['adjustcoursestartdate_desc'] = 'تعيين تاريخ بدء الدورة إلى اليوم بدلاً من تعيينه إلى التاريخ المحفوظ في ملف النسخ الاحتياطي للدورة';
$string['coursebackups'] = 'نسخ احتياطية للدورة التدريبية';
$string['coursebackups_desc'] = 'قم بتحميل ملفات.mbz مع ملفات النسخ الاحتياطي للدورة لاستخدامها لاستعادة الدورة هنا. يجب تسمية ملفات النسخ الاحتياطي للدورة في منطقة الملف هذه بالاسم القصير المناسب للدورة ويجب أن يكون لها ملحق اسم ملف.mbz. انظر ملف README للحصول على التفاصيل.';
$string['coursebackupsheading'] = 'نسخ احتياطية للدورة التدريبية';
$string['cronrunday'] = 'أيام التنفيذ';
$string['cronrunday_desc'] = 'استعادة دورات رمل في هذه الأيام';
$string['cronruntime'] = 'وقت التنفيذ';
$string['cronruntime_desc'] = 'استعادة دورات رمل في هذا الوقت من اليوم';
$string['cronruntimeheading'] = 'وقت التنفيذ';
$string['cronruntimescheduledtasksactivate'] = 'بشكل افتراضي ، يتم تعطيل مهمة مجدولة sandbox\'s في نظام “المهام المجدولة”. لديك لتمكينه هناك للاستفادة من هذا البرنامج المساعد.';
$string['cronruntimescheduledtasksmanagement'] = 'مودل الأساسية يدعم نظام يسمى “المهام المجدولة”. يتم تكوين إعدادات وقت التنفيذ من البرنامج المساعد رمل في نظام “المهام المجدولة”.';
$string['cronruntimescheduledtasksstandardtime'] = 'بشكل افتراضي ، يتم تعيين مهمة مجدولة sandbox\'s لتشغيل كل يوم أحد في الساعة 1:00 بتوقيت جرينتش في نظام “المهام المجدولة”. يرجى تغيير هذا الوقت وفقا لاحتياجاتك.';
$string['emailsubjecterror'] = 'خطأ: رمل';
$string['emailsubjectnotice'] = 'ملاحظة: رمل';
$string['emailsubjectwarning'] = 'تحذير: رمل';
$string['errorlastcronerror'] = 'خطأ: تعذر الحصول على الطابع الزمني لتنفيذ وضع الحماية الأخير من قاعدة البيانات ، والخروج...';
$string['eventcourserestored'] = 'تم استعادة الدورة التدريبية';
$string['eventcourserestored_desc'] = 'تم استعادة دورة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com إلى حالة الدورة المحددة مسبقا';
$string['exitingnoneed'] = 'لا حاجة لاستعادة دورات رمل حتى الآن ، let\'s الانتظار لوقت تشغيل كرون المقبل ، والخروج...';
$string['keepcourseid'] = 'الاحتفاظ بمعرف المساق';
$string['keepcourseid_desc'] = 'افتراضيا ، لتكون آمنة تماما عند استعادة دورة من ملفات النسخ الاحتياطي للدورة ، رمل حذف الدورة وإنشاء واحدة جديدة. بعد ذلك ، سيكون للدورة المستعادة معرّف مسار جديد. مع تمكين هذا الإعداد ، سيتحول صندوق الحماية إلى الاحتفاظ بالدورة الحالية وسيحذف محتوى الدورة الحالية فقط قبل استعادة محتوى الدورة من ملفات النسخ الاحتياطي للدورة. سيكون للدورة التي تم استعادتها بعد ذلك نفس معرف الدورة.';
$string['noticedaysnotconfigured'] = 'ملاحظة: لم يتم تكوين أيام تنفيذ رمل ، لذلك there\'s لا شيء للقيام به ، الخروج...';
$string['noticenocoursebackups'] = 'ملاحظة: رمل filearea لا يحتوي على أي نسخ احتياطية بالطبع ، لذلك there\'s لا شيء للقيام به ، الخروج...';
$string['noticerestorecount'] = 'ملاحظة: استعادة رمل دورات {$a}';
$string['notifyheading'] = 'الإشعارات';
$string['notifylevel'] = 'عتبة البريد الإلكتروني';
$string['notifylevel_desc'] = 'سيتم إرسال إشعارات البريد الإلكتروني فقط للمهام التي ترغب في إعلامك بها. ما الذي تريد أن يتم إعلامك به ؟';
$string['notifyonerrors'] = 'فشل البريد الإلكتروني في';
$string['notifyonerrors_desc'] = 'في حالة حدوث فشل في وضع الحماية ، يمكن إرسال إشعارات البريد الإلكتروني. من الذي يجب أن يشاهد هذه الإشعارات ؟';
$string['nowprocessing'] = 'الآن: تجهيز دورة “{$a}”';
$string['pluginname'] = 'رمل';
$string['privacy:metadata'] = 'يوفر البرنامج المساعد رمل وظائف موسعة لمسؤولي موودل ، ولكن لا يخزن أي بيانات شخصية.';
$string['restoreheading'] = 'استعادة الإعدادات';
$string['restoresettingsdescription'] = 'على غرار إعدادات الاستعادة العالمية في مودل وإعدادات الاستعادة التي سترى عند استعادة دورة يدويا ، يمكنك تكوين التفاصيل لاستعادة دورات رمل هنا.';
$string['restoresettingswarning'] = 'يرجى ملاحظة أن وضع الحماية لا يتحقق إذا كان النسخ الاحتياطي للدورة التي تم تحميلها يتوافق مع الإعدادات التي تم تكوينها. يرجى التأكد من أنك تحقق فقط من الإعدادات التي تريد استعادتها باستخدام رمل. اختبار الإعدادات الخاصة بك بشكل صحيح قبل تشغيل رمل دون اهتمام. تأكد فقط من تمكين إعدادات الاستعادة التي تتوافق معها جميع ملفات النسخ الاحتياطي للدورة ، وإلا فإنك تخاطر بأن تفشل رمل بأمان عندما يحاول استعادة ملفات النسخ الاحتياطي للدورة.';
$string['skippingadjuststartdatefailed'] = 'تحذير: فشل تعديل تاريخ بدء الدورة بالطبع “{$a}” ، تخطي الملف...';
$string['skippingcreatefailed'] = 'تحذير: فشل إنشاء الدورة بالطبع “{$a}” ، تخطي الملف...';
$string['skippingdbupdatefailed'] = 'تحذير: فشل تحديث قاعدة بيانات الدورة بالطبع “{$a}” ، تخطي الملف...';
$string['skippingdeletecontentfailed'] = 'تحذير: فشل حذف محتوى الدورة الحالية في الدورة “{$a}” (جزئيا أو كليا) ، وتخطي الملف...';
$string['skippingdeletionfailed'] = 'تحذير: حذف الدورة الحالية “{$a}” فشل (جزئيا أو كليا) ، تخطي الملف...';
$string['skippingnocourse'] = 'تحذير: لا يوجد بالطبع موجود مع الاسم القصير "{$a} “، تخطي الملف...';
$string['skippingrestorefailed'] = 'تحذير: بالطبع استعادة “{$a}” فشل ، تخطي الملف...';
$string['skippingunzipfailed'] = 'تحذير: فشل فك ضغط ملف النسخ الاحتياطي “{$a}” ، تخطي الملف...';
$string['successrestored'] = 'النجاح: دورة استعادة “{$a}”';
$string['taskrestorecourses'] = 'استعادة دورات وضع الحماية';
$string['upgrade_notice_2014051200'] = '<strong>تحديث ملاحظة:</strong> يضيف هذا التحديث من البرنامج المساعد رمل الدعم لنظام المهام المجدولة Moodle\'. <strong>لن</strong> يتم ترحيل إعدادات وقت التنفيذ plugin\'s إلى نظام المهام المجدولة. يتم تعطيل المهمة المجدولة plugin\'s بعد هذه الترقية ويتم تعيين وقت التنفيذ إلى القيمة الافتراضية plugin\'s ، يرجى التحقق من إعدادات المهمة المجدولة لتكوين وإعادة تمكين البرنامج المساعد وفقا الاحتياجات.';
$string['upgrade_notice_2018020902'] = '<strong>إشعار ترقية:</strong> تم نقل ملفات النسخ الاحتياطي بالطبع إلى filearea الجديدة داخل Moodle. يمكنك حذف دليل النسخ الاحتياطي للدورة التعليمية القديمة {$a} الآن. لمزيد من إرشادات الترقية ، راجع ملف README.';

// Text not changed
