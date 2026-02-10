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

$string['action:confirm-delete-exclusion'] = 'هل تريد بالتأكيد حذف هذا العنصر من قائمة الاستبعاد ؟';
$string['action:delete-exclusion'] = 'حذف عنصر من قائمة الاستبعاد';
$string['action:exclude:add:cohort'] = 'إضافة استبعاد أترابي';
$string['action:exclude:add:user'] = 'إضافة استثناء المستخدم';
$string['button:backtocourse'] = 'العودة إلى الدورة';
$string['button:backtoexclusions'] = 'نظرة عامة على الرجوع إلى الاستثناءات';
$string['button:backtouploadform'] = 'العودة إلى نموذج التحميل';
$string['button:continue'] = 'استمر';
$string['config:cleanlogs:disabled'] = 'تم تعطيل logالتنظيف التلقائي في التكوين العام';
$string['config:cleanup:disabled'] = 'تم تعطيل خيار تعليق المستخدم \'cleanupRPHTQ @testthistranslatequote .com في تكوين الأداة العمومية';
$string['config:fromfolder:disabled'] = 'تم تعطيل خيار تعليق المستخدم \'suspend من upload\' في تكوين الأداة العمومية';
$string['config:smartdetect:disabled'] = 'تم تعطيل خيار تعليق المستخدم \'smart detection\' في تكوين الأداة العمومية';
$string['config:tool:disabled'] = 'تم تعطيل الأداة المساعدة لتعليق المستخدم في تكوين الأداة العمومية';
$string['csv:delimiter'] = 'محدد';
$string['csv:enclosure'] = 'الضميمة';
$string['csv:upload:continue'] = 'استمر';
$string['email:user:delete:body'] = '<p>عزيزي {$a->name}</p> <p>تمت إزالة حسابك بعد أن تم إيقافه عن {$a->timesuspended}</p> <p>تح<br/>ياتي</p>';
$string['email:user:delete:subject'] = 'تمت إزالة حسابك';
$string['email:user:suspend:auto:body'] = '<p>عزيزي {$a->name}</p> <p><p>تم تعليق حسابك بعد عدم نشطه في {$a->timeinactive}</p> <p>إذا كنت تشعر أن هذا غير مقصود أو ترغب في تنشيط حسابك مرة أخرى ، يرجى الاتصال بـ<br/></p> </p>';
$string['email:user:suspend:manual:body'] = '<p>عزيزي {$a->name}</p> <p>تم تعليق حسابك. </p> <p>إذا كنت تشعر أن هذا غير مقصود أو ترغب في تنشيط حسابك مرة أخرى ، يرجى الاتصال {$a->contact}</p> <p>تحياتي<br/>{$a->signature}</p>';
$string['email:user:suspend:subject'] = 'تم تعليق حسابك';
$string['email:user:unsuspend:body'] = '<p>عزيزي {$a->name}</p> <p>لقد تم تنشيط حسابك. </p> <p>إذا كنت تشعر أن هذا غير مقصود أو ترغب في تعليق حسابك مرة أخرى ، يرجى الاتصال {$a->contact}</p> <p>تحياتي<br/>{$a->signature}</p>';
$string['email:user:unsuspend:subject'] = 'تم إعادة تنشيط حسابك';
$string['err:statustable:set_sql'] = 'set_sql () معطل. يحدد هذا الجدول it\'s الخاصة وليس للتخصيص';
$string['excludeuser'] = 'استبعاد المستخدم من المعالجة';
$string['form:static:uploadfile:desc'] = 'تحميل ملف تعليق المستخدم هنا يمكن تكوين ملف CSV الذي<br/> تم تحميله على النحو التالي:<br/> <ol> <li>\'simpleRPHTQ @testthistranslatequote .com ملف يحتوي فقط على عناوين بريد إلكتروني ، واحد لكل سطر</li> <li>\'smartRPHTQ @testthistranslatequote .com ملف تحتوي على عمودين ، مما يشير إلى النوع والقيمة. القيم<br/> المحتملة لعمود النوع هي <ul><li>البريد الإلكتروني: عمود القيمة يشير المستخدم account\'s عنوان البريد الإلكتروني</li> <li>معرف: عمود القيمة يشير المستخدم account\'s معرف</li> <li>اسم المستخدم: عمود القيمة يشير المستخدم accountRPHTQ @ اسم المستخدم الخاص بـ تيستثيسترانسلاتيكوتيكوم</li> </ul></ol>';
$string['info:no-exclusion-cohorts'] = 'لا يمكن تكوين أي مجموعات أخرى ليتم استبعادها بعد الآن. تمت إضافة كل شيء بالفعل إلى قائمة الاستبعاد';
$string['label:users:excluded'] = 'المستخدمون المستبعدون';
$string['label:users:potential'] = 'المستخدمون المحتملون';
$string['link:currentstatus:overview'] = 'عرض تغييرات الحالة الحالية';
$string['link:exclude:overview'] = 'نظرة عامة على الاستبعادات';
$string['link:log:overview'] = 'عرض سجلات تغيير الحالة';
$string['link:upload'] = 'تحميل ملف التعليق';
$string['link:viewstatus'] = 'عرض قائمة الحالة';
$string['msg:exclusion:cohort:none-selected'] = 'لم يتم اختيار أي مجموعة للاستبعاد';
$string['msg:exclusion:record:cohort:inserted'] = 'إدخال استبعاد لأتراب \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com تم إدراجها بنجاح';
$string['msg:exclusion:record:exists'] = 'إدخال الاستبعاد موجود بالفعل (لم يتم إضافة سجل)';
$string['msg:exclusion:record:inserted'] = 'إدخال الاستبعاد تم إدخاله بنجاح';
$string['msg:exclusion:records:cohort:deleted'] = 'تم حذف إدخالات الاستبعاد للمجموعات بنجاح';
$string['msg:exclusion:records:deleted'] = 'تم حذف إدخالات الاستبعاد بنجاح';
$string['msg:exclusion:records:user:deleted'] = 'تم حذف إدخالات الاستبعاد للمستخدمين بنجاح';
$string['msg:exclusion:record:user:deleted'] = 'إدخال الاستبعاد للمستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote تمت إزالته بنجاح';
$string['msg:exclusion:record:user:inserted'] = 'إدخال الاستبعاد للمستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com إدراج بنجاح';
$string['msg:file-not-readable'] = 'الملف الذي تم تحميله \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com غير قابل للقراءة';
$string['msg:file-not-writeable'] = 'الملف الذي تم تحميله \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com غير قابل للكتابة أو تتم إزالته';
$string['msg:file:upload:fail'] = 'تعذر حفظ الملف الذي تم تحميله بنجاح. تم إحباط المعالجة.';
$string['msg:user:not-found'] = 'تعذر العثور على المستخدم';
$string['msg:user:suspend:failed'] = 'تعذر تعليق العضو \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com';
$string['msg:user:suspend:success'] = 'تم تعليق العضو \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com بنجاح';
$string['msg:user:unsuspend:failed'] = 'تعذر إلغاء تعليق المستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com';
$string['msg:user:unsuspend:success'] = 'تم إلغاء تعليق المستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com بنجاح';
$string['notify:load-exclude-list'] = 'تحميل قائمة استبعاد المستخدم';
$string['notify:load-file'] = 'فتح الملف \'RPHT 1@testthistranslate.com \\';
$string['notify:load-file-fail'] = 'تعذر فتح الملف \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com للقراءة';
$string['notify:suspend-excluded-user'] = 'المستخدم: {$a->username} (id = {$a->id}) في قائمة الاستبعاد: لا تعليق';
$string['notify:suspend-user'] = 'تعليق المستخدم: {$a->username} (معرف = {$a->id})';
$string['notify:unknown-suspend-type'] = 'معرف نوع تعليق غير معروف \'RPHT 1@testthistranslate.com \\';
$string['page:view:exclude.php:introduction'] = '<p>تعرض هذه الصفحة الاستبعادات التي تم تكوينها. <br/> الاستبعادات هي إما مستخدمين أو مجموعات مستبعدة تماما من أي معالجة تلقائية. <br/> عندما يتم استبعاد مجموعة ، وهذا يعني أن كل مستخدم that\'s عضو من الفوج لن تتم معالجة. استخدم الخيارات الموجودة في هذه الصفحة لإضافة مجموعات أو مستخدمين إلى قائمة الاستبعاد. </p>';
$string['page:view:log.php:introduction'] = 'ويبين الجدول أدناه سجلات الحالات التي تم إعطاء المستخدمين أو مروا بها نتيجة المعالجة الآلية أو استخدام هذه الأداة. وسوف تظهر ، اعتمادا على التكوين الخاص بك ، حالة تعليق أو حالة حذف مستخدمي مودل الخاص بك واللحظة التي تم فيها تنفيذ بعض الإجراءات.';
$string['page:view:statuslist.php:introduction:delete'] = '<p>توضح هذه النظرة العامة حسابات المستخدمين التي سيتم حذفها ضمن الإطار الزمني الذي تم تكوينه لإعدادات tool\'s هذه</p>';
$string['page:view:statuslist.php:introduction:status'] = '<p>توضح هذه النظرة العامة المستخدمين الذين تم مراقبتهم بنشاط. المستخدمون الذين يتم مراقبتهم<br/> بشكل نشط هم المستخدمين الذين يتم مراقبتهم بالفعل (أي they\'re لم يتم تكوينه ليتم استبعاده من المراقبة). وبالتالي ، فإن<br/> هذه النظرة العامة تختلف عن الاستعراض العام الرئيسي administrator\'s أنها لن تظهر <i>أي</i> مستخدمين تم استبعادهم من مراقبة التعليق باستخدام قدرات tool\'s هذه لاستبعاد المستخدمين والأجانب. </p>';
$string['page:view:statuslist.php:introduction:suspended'] = '<p>توضح هذه النظرة العامة حسابات المستخدمين التي تم تعليقها.</p>';
$string['page:view:statuslist.php:introduction:tosuspend'] = '<p>توضح هذه النظرة العامة حسابات المستخدمين التي سيتم تعليقها ضمن الإطار الزمني الذي تم تكوينه لإعدادات tool\'s هذه</p>';
$string['pluginname'] = 'تعليق المستخدم';
$string['privacy:metadata:tool_usersuspension:mailedto'] = 'عنوان البريد الإلكتروني للمستخدم المستعاد';
$string['privacy:metadata:tool_usersuspension:mailsent'] = 'ما إذا كان قد تم إرسال بريد إلكتروني أم لا';
$string['privacy:metadata:tool_usersuspension:status'] = 'حالة التعليق';
$string['privacy:metadata:tool_usersuspension:timecreated'] = 'وقت إنشاء السجل.';
$string['privacy:metadata:tool_usersuspension:type'] = 'نوع استبعاد Schorsings (altijd \'userRPHTQ @testthistranslatequote .com).';
$string['privacy:metadata:tool_usersuspension:userid'] = 'المفتاح الأساسي لمستخدم Moodle الذي تمت استعادة الحساب له.';
$string['promo'] = 'usersuspension المساعد لموودل';
$string['promodesc'] = 'هو مكتوب هذا البرنامج المساعد من قبل Sebsoft إدارة استضافة وتطوير البرمجيات (< a href = \' http://www.sebsoft.nl/\' target = \' _new\' > http://sebsoft.nl</a>). <br /><br />{$a}<br /><br />';
$string['setting:cleanlogsafter'] = 'تردد سجلات نظيفة';
$string['setting:cleanup_deleteafter'] = 'الفاصل الزمني للحذف';
$string['setting:cleanup_interval'] = 'الفاصل الزمني للتنظيف';
$string['setting:desc:cleanlogsafter'] = 'تكوين التردد الذي يتم بعد تنظيف السجلات. ستتم إزالة أي سجلات أقدم من هذا الإعداد فعليًا.';
$string['setting:desc:cleanup_deleteafter'] = 'يحدد الفاصل الزمني الذي يتم فيه حذف المستخدمين بعد التعليق';
$string['setting:desc:cleanup_interval'] = 'يحدد الفاصل الزمني الذي يتم فيه تنظيف';
$string['setting:desc:enablecleanlogs'] = 'تمكين أو تعطيل التنظيف التلقائي لسجل المحفوظات.';
$string['setting:desc:enablecleanup'] = 'تمكين أو تعطيل تنظيف المستخدم';
$string['setting:desc:enabled'] = 'تمكين الأداة المساعدة لتعليق المستخدم أو تعطيلها';
$string['setting:desc:enablefromfolder'] = 'تمكين أداة تعليق المستخدم أو تعطيلها لتعليق المستخدمين تلقائيًا من ملف CSV الذي تم تحميله';
$string['setting:desc:enablefromupload'] = 'تمكين أداة تعليق المستخدم أو تعطيلها من تحميل ملف';
$string['setting:desc:enablesmartdetect'] = 'تمكين أو تعطيل تعليق المستخدم utility\'s الكشف الذكي.';
$string['setting:desc:senddeleteemail'] = 'إرسال بريد إلكتروني لإعلام المستخدم بعد حذفه ؟';
$string['setting:desc:sendsuspendemail'] = 'إرسال بريد إلكتروني لإعلام المستخدم بعد إيقافه ؟';
$string['setting:desc:smartdetect_interval'] = 'يحدد الفاصل الزمني الذي يتم فيه تشغيل الكشف الذكي';
$string['setting:desc:smartdetect_suspendafter'] = 'يحدد الفاصل الزمني الذي يتم تعليق المستخدمين عند غير نشط';
$string['setting:desc:uploaddetect_interval'] = 'تعيين الفاصل الزمني الذي يتم فيه فحص مجلد التحميل للملفات';
$string['setting:desc:uploadfilename'] = 'تعيين اسم ملف التعليق الذي تم تحميله';
$string['setting:desc:uploadfolder'] = 'تعيين المجلد حيث يجب تحميل الملفات من خلال FTP على سبيل المثال';
$string['setting:enablecleanlogs'] = 'تمكين تسجيل الدخول';
$string['setting:enablecleanup'] = 'تمكين التنظيف';
$string['setting:enabled'] = 'تمكين';
$string['setting:enablefromfolder'] = 'تعليق تلقائي باستخدام ملف CSV المخزن';
$string['setting:enablefromupload'] = 'تمكين من التحميل';
$string['setting:enablesmartdetect'] = 'تمكين الكشف الذكي';
$string['setting:senddeleteemail'] = 'إرسال البريد الإلكتروني الحذف ؟';
$string['setting:sendsuspendemail'] = 'إرسال بريد إلكتروني للتعليق ؟';
$string['setting:smartdetect_interval'] = 'الفاصل الزمني للكشف الذكي';
$string['setting:smartdetect_suspendafter'] = 'الفاصل الزمني للتعليق الخمول';
$string['setting:uploaddetect_interval'] = 'الفاصل الزمني لتحميل مجلد معالجة';
$string['setting:uploadfilename'] = 'تحميل اسم الملف';
$string['setting:uploadfolder'] = 'تحميل المجلد';
$string['status:deleted'] = 'محذوفة';
$string['status:suspended'] = 'معلق';
$string['status:unsuspended'] = 'غير معلق';
$string['suspensionsettings'] = 'إعدادات تعليق المستخدم';
$string['suspensionsettingscleanup'] = 'تنظيف';
$string['suspensionsettingscleanupdesc'] = 'تكوين إعدادات التنظيف أدناه. <br/> عملية التنظيف هنا لمزيد من أتمتة تنظيف المستخدمين ، وهذا يعني سيتم حذف حسابات المستخدمين المعلقة عند استخدام هذا الخيار. إذا كان يجب حذف حسابات المستخدمين تلقائيا بعد وقت معين يجب تكوين هذه الإعدادات. إذا كان الحذف التلقائي لحسابات المستخدمين غير مرغوب بأي حال من الأحوال ، يجب إيقاف تشغيل هذا الخيار.';
$string['suspensionsettingsdesc'] = '';
$string['suspensionsettingsfolder'] = 'تعليق من المجلد';
$string['suspensionsettingsfolderdesc'] = 'تكوين \'suspend من إعدادات المجلد folder\' أدناه. <br/> باستخدام هذه الإعدادات يمكنك أتمتة تعليق المستخدمين عن طريق تحميل ملف CSV إلى موقع عشوائي على الخادم (على سبيل المثال مجلد FTP مخصص). ستتم معالجة ملف CSV بما يتوافق مع الإعدادات أدناه. ملاحظة: سيتم حذف ملف CSV الذي تم تحميله بعد المعالجة!';
$string['suspensionsettingssmartdetect'] = 'الكشف الذكي';
$string['suspensionsettingssmartdetectdesc'] = 'قم بتكوين إعدادات الكشف الذكية أدناه. الكشف<br/> الذكي يعني بشكل فعال حسابات المستخدمين التي تم العثور عليها \'inactiveRPHTQ @testthistranslatequote .com وفقا للإعدادات أدناه سوف تحصل على تعليق تلقائيا. يعمل فقط في فاصل زمني تم تكوينه ، سيحدد \'smart detection\' ما إذا كان حساب مستخدم نشطًا أم لا وفقًا لإعداد التعليق الذي تم تكوينه ، و تعليق جميع حسابات المستخدمين التي تعتبر غير نشطة.';
$string['suspensionsettingsupload'] = 'تعليق من التحميل';
$string['suspensionsettingsuploaddesc'] = 'تكوين \'suspend من إعدادات upload\' أدناه';
$string['table:exclusions'] = 'الاستبعادات';
$string['table:log:all'] = 'سجل تعليق تاريخي';
$string['table:log:latest'] = 'أحدث سجلات التعليق';
$string['table:logs'] = 'سجلات';
$string['table:status:delete'] = 'المستخدمون المراد حذفهم';
$string['table:status:status'] = 'المستخدمين الذين يراقبهم بنشاط';
$string['table:status:suspended'] = 'المستخدمون المعلقوون';
$string['table:status:tosuspend'] = 'المستخدمون الذين يتعين إيقافها مؤقتهم';
$string['task:delete'] = 'مهمة Usersuspension: الإزالة التلقائية للمستخدمين الموقوفين';
$string['task:fromfolder'] = 'مهمة Usersuspension: تعليق المستخدم التلقائي من الملف الذي تم تحميله';
$string['task:logclean'] = 'سجلات نظيفة لتعليق المستخدم';
$string['task:mark'] = 'مهمة تعليق المستخدم: تعليق تلقائي للمستخدمين';
$string['thead:action'] = 'الإجراء (الإجراءات)';
$string['thead:lastlogin'] = 'آخر تسجيل دخول';
$string['thead:mailedto'] = 'أرسل بالبريد الإلكتروني إلى';
$string['thead:mailsent'] = 'إرسال البريد الإلكتروني';
$string['thead:name'] = 'اسم';
$string['thead:status'] = 'منزلة';
$string['thead:timecreated'] = 'الوقت الذي تم إنشاؤه';
$string['thead:timemodified'] = 'تعديل الوقت';
$string['thead:type'] = 'نوع';
$string['thead:userid'] = 'معرف المستخدم';
$string['thead:username'] = 'اسم المستخدم';
