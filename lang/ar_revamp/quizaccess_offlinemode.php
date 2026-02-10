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

$string['answerchanged'] = 'تم تغيير الإجابة';
$string['backtothequiz'] = 'العودة إلى المسابقة';
$string['changesmadereallygoaway'] = 'لم يتم حفظ ردودك على الملقم. هل تريد بالتأكيد ترك هذه المحاولة.';
$string['dataprocessedsuccessfully'] = 'تمت معالجة البيانات بنجاح ({$a}).';
$string['description'] = 'يستخدم هذا الاختبار وضع التسامح مع الأخطاء ، ويمكن للمشرفين {$a}';
$string['descriptionlink'] = 'تحميل الردود المصدرة';
$string['finishattemptsafterupload'] = 'إرسال وإنهاء كل محاولة بعد معالجة التحميل';
$string['lastsaved'] = 'آخر حفظ: {$a}';
$string['lastsavedtotheserver'] = 'آخر حفظ على الخادم: {$a}';
$string['lastsavedtothiscomputer'] = 'آخر حفظ على هذا الكمبيوتر: {$a}';
$string['loggedinaswronguser'] = 'لقد قمت بتسجيل الدخول باستخدام حساب آخر غير الحساب الذي كان يحاول الاختبار. هذا لن ينفع انقر فوق متابعة لتسجيل الدخول مرة أخرى كمستخدم مناسب.';
$string['logindialogueheader'] = 'قد تحتاج إلى تسجيل الدخول مرة أخرى';
$string['loginokagain'] = 'تسجيل الدخول الخاص بك هو الآن موافق.';
$string['offlinemodeenabled'] = 'وضع تجريبي متسامح مع الأخطاء';
$string['offlinemodeenabled_desc'] = 'ما إذا كان يجب تمكين وضع التسامح مع الخطأ افتراضيا للامتحانات الجديدة ، وأيضا ما إذا كان ينبغي أن يكون إعدادات متقدمة (وراء \'Show أكثر ...\') في نموذج إعدادات الاختبار.';
$string['offlinemodeenabled_help'] = 'الهدف من هذا الخيار التجريبي هو السماح للطلاب محاولة اختبار حتى لو كان اتصال الشبكة غير موثوق بها. على سبيل المثال على قطار يمر عبر الأنفاق ، أو فقط مع واي فاي سيئة. يمكن للطلاب التنقل بين صفحات الاختبار حتى لو كان الخادم غير متوافر ، ويتم تخزين جميع إجاباتهم محليًا ، وإرسالها إلى الخادم عند الإمكان.';
$string['offlinemode:uploadresponses'] = 'تحميل الردود';
$string['pluginname'] = 'وضع متسامح مع الأخطاء في الاختبار';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد وضع متسامح مع الأخطاء بتخزين أي بيانات شخصية.';
$string['privatekey'] = 'مفتاح التشفير الخاص';
$string['privatekey_desc'] = 'يمكنك استخدام تشفير المفتاح العمومي لحماية الردود التي تم تنزيلها. للقيام بذلك ، تحتاج إلى توفير زوج مفتاح خاص/عام. يمكنك إنشاء مفتاح خاص باستخدام <code>openssl genrsa خارج rsa_1024_priv.pem 1024</code> في سطر الأوامر (إذا كان لديك OpenSSL مثبت من https://www.openssl.org/). ثم قم بلصق محتوى الملف rsa_1024_priv.pem في هذا المربع.';
$string['processingcomplete'] = 'اكتملت المعالجة';
$string['processingfile'] = 'معالجة الملف {$a}';
$string['publickey'] = 'المفتاح العمومي للتشفير';
$string['publickey_desc'] = 'يجب أن يتوافق هذا مع المفتاح الخاص. يمكنك توليده من المفتاح الخاص باستخدام <code>openssl rsa -pubout -in rsa_1024_priv.pem خارج rsa_1024_pub.pem</code> ثم الماضي محتويات rsa_1024_pub.pem هنا.';
$string['responsefiles'] = 'ملفات الاستجابة';
$string['responsefiles_help'] = 'يمكنك تحميل ملف استجابة واحد أو أكثر تم تنزيله باستخدام رابط الرد \'Emergency export\' أثناء محاولة اختبار.';
$string['reviewthisattempt'] = 'مراجعة هذه المحاولة';
$string['savefailed'] = 'فشل الحفظ. يمكنك متابعة العمل. من وقت لآخر يجب عليك {$a}.';
$string['savetheresponses'] = 'حفظ الردود';
$string['savingdots'] = 'جاري الحفظ...';
$string['savingtryagaindots'] = 'محاولة الحفظ مرة أخرى إلى الخادم...';
$string['submitfailed'] = 'فشل الإرسال';
$string['submitfaileddownloadmessage'] = '... أو يمكنك {$a} كملف يمكن معالجته لاحقًا.';
$string['submitfailedmessage'] = 'تعذر إرسال ردودك. يمكنك إما المحاولة مرة أخرى...';
$string['submitting'] = 'يتم إرسال...';
$string['uploadfailed'] = 'فشل التحميل';
$string['uploadingresponsesfor'] = 'تحميل الردود على {$a}';
$string['uploadmoreresponses'] = 'تحميل المزيد من الردود';
$string['uploadresponses'] = 'تحميل الردود';
$string['uploadresponsesfor'] = 'تحميل الردود على {$a}';
