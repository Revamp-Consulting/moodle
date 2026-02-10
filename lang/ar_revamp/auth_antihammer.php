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

$string['action:confirm-delete-hammer'] = 'حذف عنصر مطرقة';
$string['action:confirm-delete-log'] = 'حذف عنصر السجل';
$string['action:delete:hammeritem'] = 'حذف عنصر مطرقة';
$string['action:delete:logitem'] = 'حذف عنصر السجل';
$string['action:view:logitem'] = 'عرض تفاصيل السجل';
$string['addcfgipblock'] = 'إضافة بروتوكول الإنترنت المحظور إلى تكوين الموقع';
$string['addcfgipblock_desc'] = 'تحقق من هذا الخيار إذا كنت ترغب في إضافة IP محظور إلى القائمة العامة <a href="{$a}">لعناوين IP المحظورة</a>.';
$string['antihammer:administration'] = 'إدارة المصادقة المضادة للمطرقة';
$string['antihammer:delete'] = 'إزالة السجلات';
$string['ap:log'] = 'سجلات مضادة للمطرقة';
$string['ap:logdetails'] = 'تفاصيل سجل مضاد للمطرقة';
$string['ap:report'] = 'تقارير مضادة للمطرقة';
$string['attemptcounter'] = 'الفترة الزمنية لمحاولات';
$string['attempts'] = 'العدد الأقصى للمحاولات';
$string['auth_antihammer'] = 'مضاد المطرقة المضادة للمطرقة/مانع الدخول';
$string['auth_antihammerdescription'] = 'لا يمكن للمستخدمين تسجيل الدخول. هذه الوحدة النمطية المصادقة بمثابة نظام حظر لمحاولات تسجيل الدخول';
$string['auth_antihammer_ipblocksettings'] = 'إضافة حظر IP إلى تكوين الموقع ؟';
$string['auth_antihammer_ipblocksettings_desc'] = 'تحذير! أنت لا تريد أبدًا تمكين الخيار أدناه. <br/> فرص حقيقية جدا سوف تستبعد نفسك على هذا الموقع ، وخاصة إذا قمت بتشغيل شبكة حيث الكثير من الناس تقاسم نفس عنوان إب الرئيسي. <br/> إذا كنت تريد ، لأي سبب من الأسباب ، تمكين هذا الخيار ، فتأكد من there\'s على الأقل عنوان IP واحد مسموح به على وجه التحديد ، وتمكين الخيار العالمي للسماح بمعالجة قائمة السماح قبل قائمة الحظر. يمكن أن يؤدي الفشل في القيام بذلك إلى إقفال المسؤولين.';
$string['auth_antihammer_ipsettings'] = 'إعدادات حظر IP';
$string['auth_antihammer_ipsettings_desc'] = '';
$string['auth_antihammer_messagesettings'] = 'إعدادات المراسلات/الإعلام';
$string['auth_antihammer_messagesettings_desc'] = '';
$string['auth_antihammer_miscsettings'] = 'الإعدادات المسيلة';
$string['auth_antihammer_miscsettings_desc'] = '';
$string['auth_antihammer_usersettings'] = 'إعدادات حظر المستخدم';
$string['auth_antihammer_usersettings_desc'] = '';
$string['autocleanlog'] = 'تنظيف السجلات تلقائيًا ؟';
$string['autocleanlog_after'] = 'مسح السجلات القديمة تلقائيًا من';
$string['autoclear_ipblock'] = 'مسح عناوين IP المحظورة تلقائيًا ؟';
$string['autoclear_ipblock_after'] = 'مسح كتلة IP تلقائيًا بعد';
$string['autoclear_userblock'] = 'مسح المستخدمين المحظورين بشكل تلقائي ؟';
$string['autoclear_userblock_after'] = 'مسح تلقائي للمستخدمين المحظورين بعد';
$string['blockip'] = 'حظر بواسطة عناوين IP ؟';
$string['blockpage'] = 'الصفحة التي سيتم عرضها عند حظر شخص ما';
$string['blockusername'] = 'حظر بواسطة اسم المستخدم ؟';
$string['config:autocleanlog:disabled'] = 'يتم تعطيل التنظيف التلقائي للسجلات المضادة للمطرقة في التكوين العالمي';
$string['err:blocked:ip'] = 'تم الكشف عن المطرقة: عنوان IP = {$a->ip} (تم حظر IP)';
$string['err:blocked:user'] = 'اكتشاف طرق: اسم المستخدم = {$a->username} عنوان IP = {$a->ip} (تم حظر IP و/أو اسم المستخدم)';
$string['err:sqltable:set_sql'] = 'set_sql () معطل. يحدد هذا الجدول it\'s الخاصة وليس للتخصيص';
$string['ip_attemptcounter'] = 'الفترة الزمنية لمحاولات IP';
$string['ip_attempts'] = 'الحد الأقصى لعدد المحاولات';
$string['log:info:blocked'] = 'محظور: {$a}';
$string['mail:blocking:message'] = '<p>عزيزي {$a->firstname} {$a->lastname}</p> <p>تم تعيين كتلة نتيجة الكثير من محاولات تسجيل الدخول</p> <p>يتم إنشاء كتلة نشطة لعنوان IP ، اسم المستخدم ، نوع الت</p> <p>حيات ، نظام<br/>الدعم</p>';
$string['mail:blocking:subject'] = 'تسجيل الدخول Anti-hammering: المستخدم أو عنوان IP محجوب';
$string['messageprovider:antihammerblocking'] = 'الإخطار بحظر IP/الحساب';
$string['notifymainadmin'] = 'هل تخطر المدير الرئيسي دائماً ؟';
$string['notifymainadmin_desc'] = 'تحقق من هذا الخيار إذا كنت تريد دائمًا إعلام مسؤول Moodle الرئيسي عن طريق البريد الإلكتروني. <br/> ملاحظة: <i>قد</i> يتلقى المسؤول الرئيسي إخطارين إذا تم تمكين الخيار أعلاه ولديهم أيضا خيار تلقي الرسائل من خلال تمكين البريد الإلكتروني!';
$string['pluginname'] = 'مانع الدخول ضد المطرقة/مانع الدخول';
$string['privacy:metadata:auth_antihammer:blocked'] = 'الإشارة إلى ما إذا كان المستخدم محظوراً مؤقتاً أم لا.';
$string['privacy:metadata:auth_antihammer:blocktime'] = 'الوقت حتى يتم حظر المستخدم.';
$string['privacy:metadata:auth_antihammer:firstattempt'] = 'الوقت تم إنشاء السجل لأول مرة.';
$string['privacy:metadata:auth_antihammer:ip'] = 'عنوان إب للمستخدم المكتشف الذي يتم تسجيل يدق مؤقتا';
$string['privacy:metadata:auth_antihammer_log:data'] = 'المعلومات التسلسلية المخزنة لهذا المستخدم ، وهو نسخة متسلسلة من البيانات المضادة للمطرقة بما في ذلك اسم المستخدم وعنوان IP.';
$string['privacy:metadata:auth_antihammer_log:datecreated'] = 'وقت إنشاء السجل.';
$string['privacy:metadata:auth_antihammer_log:userid'] = 'المفتاح الأساسي لمستخدم مودل الذي يتم تسجيل يدق مؤقتا.';
$string['privacy:metadata:auth_antihammer:userid'] = 'المفتاح الأساسي لمستخدم مودل الذي يتم تسجيل يدق مؤقتا.';
$string['privacy:metadata:auth_antihammer:username'] = 'اسم المستخدم حاول في Moodle الذي يتم تسجيل يدق مؤقتا.';
$string['promo'] = 'المضادة للطرق/لوجينبلوكر المصادقة المساعد لموودل';
$string['promodesc'] = 'هو مكتوب هذا البرنامج المساعد من قبل Sebsoft إدارة استضافة وتطوير البرمجيات (< a href = \' http://www.sebsoft.nl/\' target = \' _new\' > http://sebsoft.nl</a>). <br /><br />{$a}<br /><br />';
$string['str:blocked:page'] = 'تم حظر حسابك و/أو عنوان IP الخاص بك.';
$string['task:logcleaner'] = 'منظف سجل مضاد للمطرقة';
$string['thead:action'] = 'عمل';
$string['thead:blocked'] = 'محظور';
$string['thead:blocktime'] = 'انسداد الوقت';
$string['thead:code'] = 'رموز';
$string['thead:count'] = 'عدد الكشف';
$string['thead:datecreated'] = 'تاريخ الإنشاء';
$string['thead:firstattempt'] = 'المحاولة الأولى';
$string['thead:ip'] = 'الملكية الفكرية';
$string['thead:module'] = 'وحدة';
$string['thead:msg'] = 'رسالة';
$string['thead:type'] = 'نوع';
$string['thead:userid'] = 'معرف المستخدم';
$string['thead:username'] = 'اسم المستخدم';
$string['title:report:hammer'] = 'تقارير مضادة للمطرقة';
$string['title:report:logs'] = 'سجلات مضادة للمطرقة';
$string['type:info'] = 'معلومات';
$string['type:ip'] = 'كتلة IP';
$string['type:user'] = 'كتلة المستخدم';
$string['usemessaging'] = 'استخدام واجهة برمجة تطبيقات الرسائل ؟';
$string['usemessaging_desc'] = 'تحقق من هذا الخيار إذا كنت تريد استخدام واجهة برمجة تطبيقات الرسائل لإعلام المستلمين المطبقين';
