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

$string['button:backtocourse'] = 'العودة إلى الدورة';
$string['button:backtoform'] = 'العودة إلى نموذج استعادة المستخدم';
$string['button:userrestore:continue'] = 'استعادة المستخدمين';
$string['config:cleanlogs:disabled'] = 'تم تعطيل logالتنظيف التلقائي في التكوين العام';
$string['config:tool:disabled'] = 'تم تعطيل الأداة المساعدة لاستعادة المستخدم في تكوين الأداة العمومية';
$string['deletedby'] = 'حذفت بواسطة';
$string['email:user:restore:body'] = '<p>عزيزي {fullname}</p> <p>تم استعادة حسابك</p> <p>ومع ذلك ، قد لا يكون اسم المستخدم الخاص بك قد تم استرجاعه بشكل صحيح بسبب كيفية التعامل مع مودل حذف المستخدم وما إذا كان قد تم تنظيف سجلات المهام أم لا. اسم المستخدم الخاص بك هو {username}</p> <p>إذا كنت تشعر أن هذا غير مقصود أو لديك أي أسئلة ، يرجى الاتصال {contact}</p> <p>يجب أن تكون قادرا على استخدام كلمة المرور القديمة لتسجيل الدخول إلى الموقع. <br/> إذا لم يكن الأمر كذلك ، فاستخدم عنوان البريد الإلكتروني الذي تم إرسال هذا البريد الإلكتروني إليه لطلب إعادة تعيين كلمة المرور. <br/> يرجى تسجيل الدخول إلى الموقع لإعادة إدخال جميع المعلومات الخاصة بك باستخدام الرابط أدناه:<br/> {loginlink}</p> <p>تحياتي<br/> {signature}</p>';
$string['email:user:restore:subject'] = 'تم استعادة حسابك';
$string['err:statustable:set_sql'] = 'set_sql () معطل. يحدد هذا الجدول it\'s الخاصة وليس للتخصيص';
$string['form:label:email'] = 'هيئة البريد الإلكتروني';
$string['form:label:sendmail'] = 'إرسال بريد إلكتروني';
$string['form:label:subject'] = 'موضوع البريد الإلكتروني';
$string['form:static:email:template'] = 'يمكنك استخدام سلاسل القوالب التالية في البريد الإلكتروني الخاص بك. سيتم استبدالها تلقائيا مع المتغيرات الصحيحة. يرجى استخدام بالضبط كما هو موضح ، أو قد تكون النتيجة غير متوقعة. <ul> <li>{firstname} - الاسم الأول للمستخدم that\'s استعادة</li> <li>- الاسم الأخير للمستخدم: استعادة واستعادة</li> <li>- الاسم الكامل للمستخدم thatRPHTQ @testthistranslatequote. coms استعادة</li> <li>{username} - استعادة user\'s اسم المستخدم (هذا قد يكون مختلفا عن قبل حذف الحساب)</li> <li>- التوقيع (الاسم الكامل لمستخدم الدعم لموقع موودل)</li> <li> الاتصال عنوان البريد الإلكتروني (استنادا إلى دعم المستخدم لموقع موودل)</li> <li>{loginlink} - رابط تسجيل الدخول للموقع (استنادا إلى اسم المستخدم المستعادة)</li> </ul>';
$string['hasloginfo'] = 'هل لديه معلومات سجل ؟';
$string['label:users:potential'] = 'المستخدمون المحتملون';
$string['link:currentstatus:overview'] = 'عرض تغييرات الحالة الحالية';
$string['link:log'] = 'استعادة سجلات المستخدمين';
$string['link:log:overview'] = 'عرض سجلات تغيير الحالة';
$string['link:restore'] = 'استعادة المستخدمين';
$string['link:viewstatus'] = 'عرض قائمة الحالة';
$string['msg:no-users-to-restore'] = 'لم يتم العثور على حسابات مستخدمين محذوفة للاستعادة.';
$string['page:view:log.php:introduction'] = 'يوضح الجدول أدناه سجلات الحالات التي تم استعادة المستخدمين.';
$string['page:view:restore.php:introduction'] = 'يتيح لك هذا النموذج تحديد المستخدمين لاستعادة وإرسال بريد إلكتروني لهم اختياريًا حول حسابات المستخدمين التي يتم استعادتها. يرجى ملاحظة ، في الجدول أدناه اسم المستخدم وعنوان البريد الإلكتروني يمثل المعلومات الأصلية للمستخدم كما ريتريفيد من سجلات سجل المهام.';
$string['pluginname'] = 'استعادة المستخدم';
$string['privacy:metadata:tool_userrestore:mailedto'] = 'عنوان البريد الإلكتروني للمستخدم المستعاد';
$string['privacy:metadata:tool_userrestore:mailsent'] = 'ما إذا كان قد تم إرسال بريد إلكتروني أم لا';
$string['privacy:metadata:tool_userrestore:restored'] = 'ما إذا كان قد تم استعادة الحساب أم لا';
$string['privacy:metadata:tool_userrestore:timecreated'] = 'وقت إنشاء السجل.';
$string['privacy:metadata:tool_userrestore:userid'] = 'المفتاح الأساسي لمستخدم Moodle الذي تمت استعادة الحساب له.';
$string['promo'] = 'userrestore المساعد لموودل';
$string['promodesc'] = 'هو مكتوب هذا البرنامج المساعد من قبل Sebsoft إدارة استضافة وتطوير البرمجيات (< a href = \' http://www.sebsoft.nl/\' target = \' _new\' > http://sebsoft.nl</a>). <br /><br />{$a}<br /><br />';
$string['restore:deleted-user-not-found'] = 'Can\'t استعادة المستخدم: لم يتم العثور على المستخدم المحذوف';
$string['restore:email-exists'] = 'Can\'t استعادة المستخدم: عنوان البريد الإلكتروني \'RPHT ، @testthistranslatequote .com موجود بالفعل لمستخدم نشط مختلف';
$string['restoresettings'] = 'إعدادات استعادة المستخدم';
$string['restoresettingsdesc'] = '';
$string['restore:user-mnet-not-local'] = 'Can\'t استعادة المستخدم: مضيف mnet للمستخدم المراد استعادته ليس مضيف mnet المحلي الذي تم تكوينه';
$string['restore:username-exists'] = 'Can\'t استعادة المستخدم: اسم المستخدم \'RPHT ، @testthistranslatequote .com موجود بالفعل لمستخدم نشط مختلف';
$string['restore:user-restored'] = 'تم استعادة المستخدم <i>\'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com</i> (';
$string['setting:cleanlogsafter'] = 'تردد سجلات نظيفة';
$string['setting:desc:cleanlogsafter'] = 'تكوين التردد الذي يتم بعد تنظيف السجلات. ستتم إزالة أي سجلات أقدم من هذا الإعداد فعليًا.';
$string['setting:desc:enablecleanlogs'] = 'تمكين أو تعطيل التنظيف التلقائي لسجل المحفوظات.';
$string['setting:desc:maxrestoreusers'] = 'هذا يحدد الحد الأقصى لعدد المستخدمين المعروضة في نموذج استعادة المستخدمين.';
$string['setting:enablecleanlogs'] = 'تمكين تسجيل الدخول';
$string['setting:maxrestoreusers'] = 'الحد الأقصى لمستخدمي الاستعادة';
$string['table:log:all'] = 'سجل الاستعادة التاريخي';
$string['table:log:latest'] = 'أحدث سجلات الاستعادة';
$string['table:logs'] = 'سجلات';
$string['task:logclean'] = 'سجلات نظيفة لاستعادة المستخدم';
$string['th:action'] = 'عمل';
$string['th:mailedto'] = 'أرسل بالبريد الإلكتروني إلى';
$string['th:mailsent'] = 'إرسال البريد الإلكتروني';
$string['th:name'] = 'اسم';
$string['th:restored'] = 'تم ترميمه';
$string['th:timecreated'] = 'تم إنشاؤه على';
$string['th:userid'] = 'معرف المستخدم';
$string['timedeleted'] = 'تم حذفه في';
