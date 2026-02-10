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

$string['apidiagnostics'] = 'تشخيص واجهة برمجة التطبيقات';
$string['apidiagnosticsavenotice'] = 'ملاحظة: يجب إرسال هذا النموذج قبل تشغيل اختبار api';
$string['apisettings'] = 'دمج مودل الإنتاج';
$string['attendance'] = 'الحضور';
$string['boundaryminutes'] = 'حدود الوقت';
$string['cachedef_recordingcounts'] = 'ذاكرة التخزين المؤقت لطرق العرض والتنزيلات في تسجيل التعاون';
$string['chair'] = 'كرسي';
$string['cleanupsessionstask'] = 'مهمة تنظيف جلسات العمل';
$string['collaborate'] = 'تعاون';
$string['collaborate:addinstance'] = 'إضافة مثيل التعاون';
$string['collaborate:deleterecordings'] = 'حذف التسجيلات';
$string['collaboratefieldset'] = 'مجموعة حقول المثال المخصصة';
$string['collaborate:moderate'] = 'مثيل التعاون المعتدل';
$string['collaboratename'] = 'اسم الجلسة';
$string['collaboratename_help'] = 'هذا هو محتوى تلميح الأدوات المساعدة المقترن بحقل اسم التعاون. يتم دعم بناء الجملة Markdown.';
$string['collaborate:participate'] = 'الانضمام إلى مثيل التعاون';
$string['collaborate:view'] = 'عرض مثيل التعاون';
$string['collaborate:viewattendance'] = 'عرض الحضور';
$string['completionlaunch'] = 'يجب على الطالب بدء جلسة التعاون لإكمالها';
$string['configlogging'] = 'تسجيل الدخول';
$string['configloggingdesc'] = 'مستويات التسجيل - يحدد مقدار البيانات التي يتم تسجيلها لأغراض التصحيح. ملاحظة: يختلف هذا عن سجلات المهام الموودل التي لم يتم تصميمها لأخطاء التسجيل والمكالمات الهاتفية وما إلى ذلك.';
$string['configpassword'] = 'كلمة السر';
$string['configrestkey'] = 'مفتاح';
$string['configrestmigrate'] = 'الترحيل إلى REST API';
$string['configrestsecret'] = 'سر';
$string['configrestserver'] = 'عنوان URL لخادم REST';
$string['configrestserverdesc'] = 'يتم إنشاء خادم REST الخاص بك جلسات التعاون.';
$string['configserver'] = 'رابط';
$string['configserverdesc'] = 'يتم إنشاء خادم SOAP (القديم) الخاص بك جلسات التعاون على.';
$string['configusername'] = 'اسم المستخدم';
$string['configwsdebug'] = 'تصحيح خدمات ويب';
$string['configwsdebugdesc'] = 'تشغيل تصحيح أخطاء خدمات الويب: مفيد عند تلقي أخطاء خطأ باستخدام هذه الوحدة ولكن يطبع الكثير من المعلومات الإضافية';
$string['connectionfailed'] = 'فشل الاتصال - يرجى التحقق من بيانات الاعتماد';
$string['connectionstatusunknown'] = 'حالة الاتصال غير معروفة';
$string['connectionverified'] = 'التحقق من وثائق التفويض';
$string['copiedlink'] = 'تم نسخ الارتباط إلى الحافظة.';
$string['copylink'] = 'نسخ الارتباط';
$string['crontask'] = 'التعاون في المهمة المجدولة';
$string['debugging'] = 'تصحيح الأخطاء';
$string['deleterecording'] = 'يحذف التسجيل المعنون “{$a}”';
$string['deleterecordingconfirmation'] = 'هل تريد بالتأكيد حذف التسجيل المعنون "{$a} “؟';
$string['downloadrec'] = 'تحميل التسجيل';
$string['duration'] = 'مدة';
$string['ends'] = 'ينتهي - {$a}';
$string['error:apicallfailed'] = 'فشل استدعاء API ({$a})';
$string['error:apifailure'] = 'حدث خطأ أثناء التحدث إلى خادم التعاون - يرجى المحاولة مرة أخرى لاحقًا. إذا استمرت المشكلة ، يرجى الاتصال بالدعم.';
$string['error:failedtocreateurl'] = 'فشل إنشاء عنوان url للجلسة';
$string['error:failedtodeletesession'] = 'فشل حذف جلسة عمل التعاون';
$string['error:invalidmoduleid'] = 'يجب تحديد معرف course_module صالح أو معرف مثيل';
$string['error:noconfiguration'] = 'لم يتم تكوين الوحدة النمطية التعاونية بشكل صحيح. اتصل بمسؤول الموقع.';
$string['error:restapiduplicatecontexts'] = 'سياقات متعددة في التعاون مع extId {$a}.';
$string['error:restapiduplicateusers'] = 'العديد من المستخدمين في التعاون مع extId {$a}.';
$string['error:restapifailedtocreateaccesstoken'] = 'التعاون مع مشكلة REST API - فشل إنشاء رمز وصول. يرجى طلب من المسؤول التحقق من بيانات اعتماد واجهة برمجة التطبيقات';
$string['error:restapifailedtoenroll'] = 'فشل إنشاء التسجيل للمستخدم {$a->userid} و sessionid {$a->sessionid}';
$string['error:restapimultpleenrollments'] = 'تم العثور على العديد من التسجيلات لسسيونيد {$a->sessionid} و أوسيريد {$a->userid}';
$string['error:restapisessionguesturlmissing'] = 'عنوان ورل الضيف مفقود لسسيسيونيد {$a}.';
$string['error:restapiunexpectedresponsecode'] = 'فشل واجهة برمجة تطبيقات REST. رمز استجابة غير متوقع ({$a}). يرجى الاتصال بالمسؤول';
$string['error:restapiunreachable'] = 'تعذر الوصول إلى واجهة برمجة تطبيقات REST التعاونية. الرجاء الاتصال بمسؤول';
$string['error:restapiunusable'] = 'لا توجد واجهة برمجة تطبيقات REST التعاونية في حالة قابلة للاستخدام. الرجاء الاتصال بمسؤول.';
$string['error:serviceunreachable'] = 'WSDL لا يمكن الوصول إليها';
$string['error:unknownaction'] = 'إجراء غير معروف';
$string['eventrecordingdeleted'] = 'تم حذف التسجيل';
$string['eventrecordingdownloaded'] = 'تم تنزيل التسجيل';
$string['eventrecordingviewed'] = 'عرض التسجيل';
$string['eventsessionlaunched'] = 'تم إطلاق جلسة كوللاب';
$string['exitapidiagnostics'] = 'إنهاء تشخيص واجهة برمجة التطبيقات';
$string['group'] = 'المجموعة:';
$string['guestaccessenabled'] = 'السماح بالوصول إلى الضيف التعاوني';
$string['guestlink'] = 'ارتباط الضيف المتعاون';
$string['guestlinks'] = 'روابط الضيوف';
$string['guestrole'] = 'تعاون دور الضيف';
$string['hour'] = '1 ساعة';
$string['hourminutes'] = '1 ساعة و {$a->minutes} دقيقة';
$string['hours'] = '{$a} ساعات';
$string['hoursminutes'] = '{$a->hours} ساعات و {$a->minutes} دقيقة';
$string['lastjoined'] = 'آخر انضمام: {$a}';
$string['lastleft'] = 'آخر يسار: {$a}';
$string['log:all'] = 'جميع';
$string['logging'] = 'تسجيل الدخول';
$string['log:light'] = 'ضوء - طوارئ | تنبيه | حرج';
$string['log:medium'] = 'متوسطة - طوارئ | تنبيه | حرج | خطأ | تحذير';
$string['log:none'] = 'لا شيء';
$string['meetingtimecurrent'] = 'الدورة قيد التنفيذ';
$string['meetingtimejoin'] = 'الانضمام إلى الجلسة';
$string['meetingtimepast'] = 'انتهت الجلسة';
$string['minutes'] = '{$a} دقائق';
$string['moderator'] = 'مدير المناقشة';
$string['modulename'] = 'تعاون';
$string['modulename_help'] = 'استخدم السبورة التعاونية مع تجربة Ultra للتواصل مع طالب واحد أو الفصل الدراسي بأكمله. أنشئ قاعات دراسية ومكاتب ومساحات اجتماعات افتراضية لإشراك طلابك في تجربة تعليمية تفاعلية أكثر تعاونية.';
$string['modulenameplural'] = 'المثيلات التعاونية';
$string['nogroup'] = 'الجلسة الرئيسية';
$string['noguestentry'] = 'عذرا ، لا يسمح للضيوف بالمشاركة في المناقشات';
$string['openended'] = 'مدة الدورة';
$string['participant'] = 'مشارك';
$string['pluginadministration'] = 'الإدارة المتعاونة';
$string['pluginname'] = 'تعاون';
$string['presenter'] = 'مقدم العرض';
$string['privacy:metadata:collaborate'] = 'لتحديد المستخدم الذي ينضم إلى الجلسة ، يتم إرسال بيانات المستخدم إلى خدمة التعاون.';
$string['privacy:metadata:collaborate:avatarurl'] = 'يتم إرسال صورة ملفك الشخصي إلى خدمة التعاون.';
$string['privacy:metadata:collaborate:fullname'] = 'يتم إرسال اسمك الكامل إلى النظام البعيد للسماح بتجربة مستخدم أفضل.';
$string['privacy:metadata:collaborate:role'] = 'دورك في جلسة التعاون.';
$string['privacy:metadata:collaborate:userid'] = 'يتم إرسال معرف المستخدم من مودل للسماح لك بالوصول إلى البيانات الخاصة بك على النظام البعيد.';
$string['recording'] = 'التسجيل {$a}';
$string['recordingcounts'] = 'عرض (وجهات) {$a->views}';
$string['recordingcountsincdownloads'] = '{$a->views} عرض (ق) · {$a->downloads} تحميل (ق)';
$string['recordingdeleted'] = 'تم حذف التسجيل المعنون “{$a}”.';
$string['recordings'] = 'التسجيلات';
$string['restapisettings'] = 'إعدادات واجهة برمجة تطبيقات REST';
$string['session'] = 'جلسة';
$string['sessiongroup'] = 'مجموعة {$a}';
$string['sessionstart'] = 'بدأ';
$string['sessionstarthelp'] = 'يمكن للمشاركين الانضمام إلى الجلسة قبل 15 دقيقة من بدء الدورة';
$string['soapapisettings'] = 'إعدادات API SOAP (القديمة)';
$string['starts'] = 'يبدأ - {$a}';
$string['testapi'] = 'اختبار الاتصال';
$string['timezone'] = 'المنطقة الزمنية: {$a}';
$string['unrestored'] = 'يجب على المشرف عرض الجلسة أو الانضمام إليها قبل أن تتمكن من الوصول إليها.';
$string['verifyingapi'] = 'جاري التحقق من اتصال API. الرجاء الانتظار...';
$string['viewrec'] = 'عرض التسجيل';
