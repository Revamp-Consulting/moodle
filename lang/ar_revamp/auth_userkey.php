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

$string['auth_userkeydescription'] = 'تسجيل الدخول إلى موودل باستخدام مفتاح المستخدم مرة واحدة.';
$string['createuser'] = 'إنشاء مستخدم ؟';
$string['createuser_desc'] = 'إذا تم تمكين ، سيتم إنشاء مستخدم جديد إذا فشل في العثور على واحد في LMS.';
$string['incorrectkeylifetime'] = 'يجب أن يكون عمر مفتاح المستخدم رقمًا';
$string['incorrectredirecturl'] = 'يجب عليك توفير عنوان URL صالح';
$string['incorrectssourl'] = 'يجب عليك توفير عنوان URL صالح';
$string['iprestriction'] = 'تقييد IP';
$string['iprestriction_desc'] = 'إذا تم تمكينها ، يجب أن تحتوي مكالمة الويب على معلمة “IP” عند طلب عنوان URL لتسجيل الدخول. يجب أن يكون المستخدم قد قدم IP ليكون قادرا على استخدام مفتاح لتسجيل الدخول إلى LMS.';
$string['ipwhitelist'] = 'نطاقات IP القائمة البيضاء';
$string['ipwhitelist_desc'] = 'تجاهل قيود IP إذا كان عنوان IP تم إصدار الرمز المميز له أو جاءت محاولة تسجيل الدخول من السقوط ضمن أي من هذه النطاقات. \\ nيمكن أن يحدث هذا عندما يصل بعض المستخدمين إلى Moodle أو النظام الذي يصدر رموز تسجيل الدخول عبر شبكة خاصة أو DMZ. \\ nإذا كان الطريق إلى النظام الذي يصدر الرموز المميزة أو هذا الموودل هو عبر نطاق عنوان خاص ثم تعيين هذه القيمة إلى 10.0.0.0/8 ؛ 172.16.0.0/12 ؛ 192.168.0.0/16';
$string['keylifetime'] = 'عمر مفتاح المستخدم';
$string['keylifetime_desc'] = 'وقت الحياة في ثوان من كل مفتاح تسجيل دخول المستخدم.';
$string['mappingfield'] = 'حقل تعيين';
$string['mappingfield_desc'] = 'سيتم استخدام حقل المستخدم هذا للعثور على المستخدم ذي الصلة في LMS.';
$string['noip'] = 'غير قادر على جلب عنوان IP للعميل.';
$string['pluginisdisabled'] = 'تم تعطيل المكون الإضافي مصادقة userkey.';
$string['pluginname'] = 'مصادقة مفتاح المستخدم';
$string['redirecterrordetected'] = 'تم الكشف عن إعادة توجيه غير معتمد إلى {$a} ، وتم إنهاء التنفيذ.';
$string['redirecturl'] = 'عنوان URL لإعادة توجيه تسجيل الخروج';
$string['redirecturl_desc'] = 'اختياريًا ، يمكنك إعادة توجيه المستخدمين إلى عنوان URL هذا بعد تسجيل خروجهم من LMS.';
$string['ssourl'] = 'عنوان URL لمضيف SSO';
$string['ssourl_desc'] = 'عنوان URL لمضيف SSO لإعادة توجيه المستخدمين إليه. إذا سيتم إعادة توجيه المستخدمين المعرفة هنا على تسجيل الدخول بدلا من صفحة تسجيل الدخول Moodle';
$string['updateuser'] = 'تحديث المستخدم ؟';
$string['updateuser_desc'] = 'إذا تم تمكين المستخدمين ، سيتم تحديث مع الخصائص المتوفرة عند استدعاء خدمة الويب.';
$string['userkey:generatekey'] = 'إنشاء مفتاح مستخدم تسجيل الدخول';
