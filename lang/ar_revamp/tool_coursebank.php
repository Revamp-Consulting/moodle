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

$string['backupdate'] = 'تاريخ النسخ الاحتياطي';
$string['backupfailed'] = 'فشل إرسال النسخ الاحتياطي {$a}.';
$string['backupfilename'] = 'اسم الملف';
$string['backupfiles'] = '{$a} ملف (ملفات)';
$string['backupqueue'] = 'قائمة انتظار نقل النسخ الاحتياطية البنكية بالطبع';
$string['backupsummary'] = 'تقرير تحويل النسخ الاحتياطي البنكي للدورة';
$string['check_delete'] = 'هل تريد بالتأكيد حذف {$a} من قائمة انتظار النقل ؟';
$string['check_go'] = 'هل أنت متأكد من رغبتك في استئناف نقل {$a} ؟';
$string['checking'] = 'جاري التحقق...';
$string['check_stop'] = 'هل أنت متأكد من أنك تريد تأجيل نقل {$a} ؟';
$string['completion'] = 'الانتهاء';
$string['conncheckbutton'] = 'التحقق من الاتصال';
$string['conncheckfail'] = 'فشل الاتصال بـ “{$a}”. يرجى التأكد من صحة إعدادات البنك للدورة التدريبية الخارجية وتكوين الشبكة.';
$string['connchecksuccess'] = 'تم تمرير التحقق من الاتصال إلى “{$a}”!';
$string['connchecktitle'] = 'التحقق من الاتصال';
$string['coursebank:download'] = 'تحميل ملفات النسخ الاحتياطي البنك بالطبع';
$string['coursebank:edit'] = 'تحرير ملفات النسخ الاحتياطي المصرفي بالطبع';
$string['coursebanklogging'] = 'تسجيل بنك الدورة';
$string['coursebank:view'] = 'عرض قائمة بملفات النسخ الاحتياطي المصرفي بالطبع';
$string['coursebank:viewlogs'] = 'عرض السجلات المصرفية للدورة';
$string['coursefullname'] = 'اسم الدورة';
$string['coursename'] = 'اسم الدورة';
$string['cron_duplicate'] = 'قفل كرون مكرر';
$string['cron_force'] = 'يمكن إزالة القفل عن طريق تشغيل هذا البرنامج النصي مع — force كوسيطة.';
$string['cron_lock_cleared'] = 'مسح سجل قفل كرون القديم في قاعدة البيانات لأنه يعتبر قديمة.';
$string['cron_locked'] = 'سجل قفل كرون في قاعدة البيانات. قد تكون العملية قد توقفت مؤخرا أو لا تزال قيد التشغيل.';
$string['cron_removinglock'] = 'إزالة قفل كرون في قاعدة البيانات...';
$string['cron_sending'] = 'يتم الآن إرسال نسخ احتياطية...';
$string['cron_skippingexternal'] = 'لم يتم تكوين الأداة ليتم تشغيلها عبر CLI. يتم الآن إنهاء...';
$string['cron_skippingmoodle'] = 'تم تكوين لاستخدام كرون خارجي ، تخطي...';
$string['crontimeout'] = 'تم الوصول إلى الحد الزمني لتنفيذ كرون تأجيل نقل الدورات المتبقية إلى الجولة التالية.';
$string['delete'] = 'حذف من قائمة الانتظار';
$string['deletefailed'] = 'فشل حذف النسخ الاحتياطي {$a}.';
$string['disabled'] = 'يتم تعطيل إرسال النسخ الاحتياطية بالطبع.';
$string['download'] = 'تحميل ملف النسخ الاحتياطي';
$string['downloadsummary'] = 'نسخة احتياطية من البنك دورة خارجية';
$string['errordownloading'] = 'حدث خطأ أثناء تنزيل ملف النسخ الاحتياطي.';
$string['errorgetdownloadlist'] = 'Can\'t الحصول على قائمة من النسخ الاحتياطي من البنك بالطبع الخارجي. يرجى التأكد من صحة إعدادات البنك للدورة التدريبية الخارجية وتكوين الشبكة.';
$string['ERROR_MAX_ATTEMPTS_REACHED'] = 'تم الوصول إلى الحد الأقصى للمحاولات.';
$string['errorsonly'] = 'الأخطاء فقط';
$string['ERROR_TIMEOUT'] = 'انتهت مهلة الاتصال.';
$string['errorupdatingstatus'] = 'خطأ في تحديث الحالة';
$string['event_backup_chunk_interrupted'] = 'نقل النسخ الاحتياطي مع {$a} توقف بسبب فشل قطعة.';
$string['eventbackupdeleted'] = 'تم حذف ملف النسخ الاحتياطي';
$string['eventbackupdeletefailed'] = 'فشل حذف النسخ الاحتياطي';
$string['eventbackupdeleteskipped'] = 'تم تخطي حذف النسخ الاحتياطي';
$string['eventbackupdownloaded'] = 'تم تنزيل النسخ الاحتياطي';
$string['eventbackupdownloadfailed'] = 'فشل تنزيل النسخ الاحتياطي';
$string['event_backup_init_completed'] = 'تم بالفعل نقل النسخ الاحتياطي للدورة مع {$a} إلى Coursebank.';
$string['event_backup_init_exists_data'] = 'النسخ الاحتياطي بالطبع مع {$a} موجود بالفعل في Coursebank. سيتم الكتابة فوق البيانات الموجودة.';
$string['event_backup_init_exists_nodata'] = 'النسخ الاحتياطي بالطبع مع {$a} موجود بالفعل في Coursebank ، ولكن لم يتم نقل أي بيانات حتى الآن.';
$string['event_backup_init_interrupted'] = 'نقل النسخ الاحتياطي مع {$a} توقف أثناء تهيئة النسخ الاحتياطي';
$string['eventbackupsendfailed'] = 'فشل إرسال النسخ الاحتياطي';
$string['event_backup_transfer_completed'] = 'نقل النسخ الاحتياطي بالطبع مع {$a} الانتهاء.';
$string['event_backup_transfer_started'] = 'نقل النسخ الاحتياطي بالطبع مع {$a} بدأت.';
$string['event_backup_update'] = 'نقل سجل النسخ الاحتياطي مع {$a} تحديث.';
$string['eventbackupupdated'] = 'تم تحديث سجل النسخ الاحتياطي';
$string['event_backup_update_interrupted'] = 'نقل النسخ الاحتياطي مع {$a} توقف بسبب فشل التحديث الاحتياطي.';
$string['eventconnectionchecked'] = 'تم التحقق من الاتصال';
$string['eventconnectioncheckfailed'] = 'فشل التحقق من الاتصال';
$string['eventcroncompleted'] = 'إنجاز المهمة المجدولة لبنك Coursebank';
$string['eventcronstarted'] = 'بدأت المهمة المجدولة Coursebank';
$string['eventdownloadsviewed'] = 'تحميل الصفحة التي تمت مشاهدتها';
$string['event_downloads_viewed'] = 'المستخدم مع معرف \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com عرض صفحة التنزيلات الاحتياطية.';
$string['eventdownloadviewfailed'] = 'فشل عرض صفحة التحميل';
$string['event_download_view_failed'] = 'حاول المستخدم مع معرف \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com عرض صفحة تنزيلات النسخ الاحتياطي ولكن حدث خطأ.';
$string['eventgetsession'] = 'تم إنشاء مفتاح جلسة عمل جديد.';
$string['eventgetsessionfailed'] = 'فشل إنشاء مفتاح جلسة العمل.';
$string['eventhttprequest'] = 'طلب HTTP';
$string['eventhttprequestfailed'] = 'فشل طلب HTTP';
$string['eventloggedas'] = '{$a->realusername} إلى {$a->asusername}';
$string['eventname'] = 'اسم الحدث';
$string['eventorigin'] = 'منشأ';
$string['eventqueuepopulated'] = 'قائمة انتظار النسخ الاحتياطي للدورة';
$string['eventstatusupdated'] = 'تم تحديث حالة النسخ الاحتياطي';
$string['eventstatusupdatefailed'] = 'فشل تحديث حالة النسخ الاحتياطي';
$string['eventtimeoutreached'] = 'تم الوصول إلى مهلة كرون';
$string['eventtimeoutreached_desc'] = 'تم التوصل إلى الحد الزمني لإخراج كرون خلال نقل بالطبع {$a}.';
$string['eventtransfercompleted'] = 'اكتمل نقل النسخ الاحتياطي';
$string['eventtransferinterrupted'] = 'توقف نقل النسخ الاحتياطي';
$string['event_transfer_queue_populated'] = '{$a} ملفات النسخ الاحتياطي بالطبع تضاف إلى قائمة انتظار النقل.';
$string['eventtransferresumed'] = 'تم استئناف نقل النسخ الاحتياطي';
$string['eventtransferstarted'] = 'بدأ نقل النسخ الاحتياطي';
$string['eventtransferstartfailed'] = 'فشل بدء نقل النسخ الاحتياطي';
$string['filename'] = 'اسم الملف';
$string['filesize'] = 'حجم الملف';
$string['filetimemodified'] = 'تاريخ النسخ الاحتياطي';
$string['filterisequalto'] = 'يساوي';
$string['filterlessthan'] = 'أقل من';
$string['filtermorethan'] = 'أكثر من';
$string['go'] = 'استئناف نقل';
$string['identify_backup'] = 'UUID \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com واسم الملف';
$string['limiterfor'] = 'محدد حقل {$a}';
$string['localdeletesuccess'] = 'تم حذف {$a} بنجاح من منطقة التخزين المعينة.';
$string['moodledeleteskip'] = 'تخطي حذف {$a} من ملف النسخ الاحتياطي الآلي لأن آخر نسخة احتياطية مؤتمتة للدورة غير ناجحة.';
$string['moodledeletesuccess'] = 'تم حذف {$a} بنجاح من منطقة ملف النسخ الاحتياطي الآلي.';
$string['nav_download'] = 'تحميل النسخ الاحتياطية';
$string['nav_queue'] = 'نقل قائمة انتظار';
$string['nav_report'] = 'سجلات البنك بالطبع';
$string['nav_summary'] = 'تقرير نقل النسخ الاحتياطي';
$string['noaccesstofeature'] = 'عذرا ، فقط المشرف أو CLI لديه حق الوصول إلى هذه الميزة.';
$string['nologreaderenabled'] = 'لم يتم تمكين قارئ سجل';
$string['notavailable'] = 'غير متوفر';
$string['notcompleted'] = 'لم يكتمل';
$string['notstarted'] = 'لم يبدأ';
$string['pluginname'] = 'بنك الدورة';
$string['reportpageheader'] = 'سجلات البنك بالطبع';
$string['return'] = 'الانتقال إلى صفحة الإعدادات';
$string['selectlogreader'] = 'تحديد قارئ السجل';
$string['sendcoursebackups'] = 'نسخ احتياطية من الدورات الدراسية الخارجية';
$string['settings_authtoken'] = 'الرمز المميز للمصادقة';
$string['settings_authtoken_desc'] = 'رمز المصادقة للاستخدام في التواصل مع مثيل البنك بالطبع الخارجي.';
$string['settings_chunksize'] = 'حجم القطعة';
$string['settings_chunksize_desc'] = 'حجم قطع النسخ الاحتياطي الفردية ليتم إرسالها إلى ملقم النسخ الاحتياطي.';
$string['settings_deletelocalbackup'] = 'حذف النسخ الاحتياطية المحلية';
$string['settings_deletelocalbackup_desc'] = 'إذا تم تمكين ملف النسخ الاحتياطي المحلي سيتم حذف بمجرد إرساله إلى coursebank.';
$string['settings_disablestring'] = 'تعطيل';
$string['settings_displaypages'] = 'عرض الصفحات';
$string['settings_displaypages_desc'] = 'إخفاء/عرض صفحات البنك دورة في قائمة التنقل تحت إدارة الموقع > الدورات > النسخ الاحتياطي > البنك بالطبع';
$string['settings_enable'] = 'نشيط';
$string['settings_enable_desc'] = 'تمكين أو تعطيل إرسال النسخ الاحتياطية بالطبع.';
$string['settings_enablestring'] = 'تمكين';
$string['settings_externalcron'] = 'استخدام كرون خارجي';
$string['settings_externalcron_desc'] = 'إذا فحص سيتم تشغيل العملية بواسطة كرون خارجي. يجب على مسؤولي<br />الخادم إعداد كرون خارجي. مثال بسيط: <PRE>2-57/5 * * * * وو-البيانات فب /مسار/إلى/الخاص بك/مودل/أدمة/كورسيبانك/cli/backup.php > > /var/log/backup.log<br /></PRE>';
$string['settings_header'] = 'خيارات تكوين البنك للدورة';
$string['settings_intro'] = 'يرجى الاطلاع على <a href="https://account.coursebank.biz/content/moodle-setup" target="_blank">وثائق إعداد Moodle</a> لمعرفة كيفية تكوين البرنامج المساعد الخاص بك. هناك أيضا <a href="https://account.coursebank.biz/content/faq" target="_blank">صفحة أسئلة وأجوبة</a>.';
$string['settingspage'] = 'التكوين';
$string['settings_proxyheader'] = 'تكوين الوكيل';
$string['settings_proxypass'] = 'كلمة السر';
$string['settings_proxypass_desc'] = 'بيانات اعتماد كلمة مرور الوكيل';
$string['settings_proxyport'] = 'ميناء';
$string['settings_proxyport_desc'] = 'منفذ الوكيل';
$string['settings_proxyurl'] = 'عنوان URL للوكيل';
$string['settings_proxyurl_desc'] = 'عنوان URL لموفر الوكيل';
$string['settings_proxyuser'] = 'اسم المستخدم';
$string['settings_proxyuser_desc'] = 'بيانات اعتماد اسم المستخدم الوكيل';
$string['settings_requestretries'] = 'عمليات إعادة محاولة طلب HTTP';
$string['settings_requestretries_desc'] = 'عدد المرات لإعادة محاولة إرسال طلب فشل فردي.';
$string['settings_sessionkey'] = 'مفتاح جلسة العمل';
$string['settings_sessionkey_desc'] = 'مفتاح جلسة العمل المستخدمة من قبل بنك بالطبع (مودل) للمصادقة مع البنك دورة خارجية.';
$string['settings_timeout'] = 'مهلة خدمة ويب';
$string['settings_timeout_desc'] = 'المهلة (بالثواني) لطلبات HTTP الفردية.';
$string['settings_url'] = 'عنوان URL المستهدف';
$string['settings_url_desc'] = 'موقع ملقم النسخ الاحتياطي الهدف.';
$string['speedtestbutton'] = 'سرعة نقل الاختبار';
$string['speedtestchunk'] = 'حجم القطعة الموصى به للنظام الخاص بك هو';
$string['speedtestfail'] = 'فشل الاتصال بـ “{$a}”. يرجى التأكد من صحة إعدادات البنك للدورة التدريبية الخارجية وتكوين الشبكة.';
$string['speedtestslow'] = 'التحويلات الصادرة إلى “{$a}” بطيئة جدا. كانت سرعة نقل الاختبار تقريبًا';
$string['speedtestsuccess'] = 'اختبار سرعة الاتصال إلى “{$a}” مرت! كانت سرعة نقل الاختبار تقريبًا';
$string['speedtesttitle'] = 'اختبار سرعة الاتصال';
$string['status'] = 'منزلة';
$string['statuscancelled'] = 'تم إلغاء التحويل';
$string['statuserror'] = 'خطأ';
$string['statusfinished'] = 'اكتمل التحويل';
$string['statusinprogress'] = 'النقل قيد التنفيذ';
$string['statusnotstarted'] = 'قيد النقل';
$string['statusonhold'] = 'النقل في حالة تعليق';
$string['stop'] = 'توقف عن العمل';
$string['timecompleted'] = 'اكتمل النقل';
$string['timecreated'] = 'بدأ النقل';
$string['timetransferstarted'] = 'بدأ النقل';
$string['transferinprogress'] = 'تواصل Can\'t. النقل قيد التنفيذ أو قد يكون قد توقف مؤخرا. سجل القفل في قاعدة البيانات.';
$string['valuefor'] = 'قيمة {$a}';
