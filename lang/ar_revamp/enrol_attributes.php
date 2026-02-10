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

$string['addcondition'] = 'إضافة شرط';
$string['addgroup'] = 'إضافة مجموعة';
$string['ajax-error'] = 'حدث خطأ';
$string['ajax-okforced'] = 'حسنا ، تم تسجيل المستخدمين {$a}';
$string['ajax-okpurged'] = 'حسناً ، لقد تم تطهير التسجيل';
$string['attributes:config'] = 'تكوين مثيلات المكون الإضافي';
$string['attributes:manage'] = 'إدارة المستخدمين المسجلين';
$string['attributes:unenrol'] = 'إلغاء تسجيل المستخدمين من الدورة';
$string['attributes:unenrolself'] = 'إلغاء التسجيل الذاتي من الدورة';
$string['attrsyntax'] = 'قواعد حقول ملف تعريف المستخدم';
$string['attrsyntax_help'] = '<p>يمكن لهذه القواعد استخدام حقول ملف تعريف المستخدم المخصصة فقط.</p>';
$string['confirmforce'] = 'سيؤدي ذلك (إعادة) تسجيل جميع المستخدمين المطابق لهذه القاعدة.';
$string['confirmpurge'] = 'سيؤدي ذلك إلى إزالة كافة عمليات التسجيل المطابقة لهذه القاعدة.';
$string['defaultrole'] = 'الدور الافتراضي';
$string['defaultrole_desc'] = 'الدور الافتراضي المستخدم لتسجيل الناس مع هذا البرنامج المساعد (كل مثيل يمكن تجاوز هذا).';
$string['defaultwhenexpired'] = 'السلوك الافتراضي بعد انتهاء صلاحية السمات';
$string['defaultwhenexpired_desc'] = 'ما يجب القيام به مع المستخدمين الذين don\'t تطابق قاعدة السمة بعد الآن. يمكن تجاوز هذا الإعداد في كل مثيل تسجيل.';
$string['deletecondition'] = 'حذف الشرط';
$string['force'] = 'عدد الملتحقين بالقوة الآن';
$string['mappings'] = 'تعيينات شيبولث';
$string['mappings_desc'] = 'عند استخدام مصادقة Shibboleth ، يمكن لهذا البرنامج المساعد تلقائيا تحديث ملف تعريف user\'s عند كل تسجيل دخول. <br><br>على سبيل المثال ، إذا كنت ترغب في تحديث حقل ملف تعريف <code>نوع homeorganizationtype</code> user\'s مع سمة Shibboleth <code>Shib-HomeOrganizationType</code> (شريطة أن يكون متغير البيئة المتاح للخادم أثناء تسجيل الدخول) ، يمكنك إدخال على سطر واحد: < رمز > Shib-HomeOrganizationType: homeorganizationtype</code><br>يمكنك إدخال العديد من الأسطر حسب الحاجة. <br><br>لعدم استخدام هذه الميزة أو إذا كنت don\'t تستخدم مصادقة Shibboleth ، ببساطة ترك هذا فارغة.';
$string['observelogins'] = 'تسجيل المستخدمين على الفور عند تسجيل الدخول';
$string['observelogins_desc'] = 'حاول تسجيل المستخدمين على الفور عند تسجيل الدخول. هذا يمكن أن يكون له تأثير على الأداء على موقعك ، إلغاء تنشيط هذا إذا قام الكثير من المستخدمين بتسجيل الدخول في نفس الوقت ويصبح تسجيلهم في وقت واحد عنق الزجاجة.';
$string['pluginname'] = 'التسجيل حسب حقول ملف تعريف المستخدم';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد التسجيل عن طريق حقول الملف الشخصي للمستخدم بتخزين أي بيانات شخصية.';
$string['profilefields'] = 'حقول الملف الشخصي لاستخدامها في المحدد';
$string['profilefields_desc'] = 'ما هي حقول ملف تعريف المستخدم التي يمكن استخدامها عند تكوين مثيل التسجيل ؟ <br><br><b>إذا قمت don\'t اختيار أي دور هنا ، وهذا يجعل البرنامج المساعد موضع نقاش وبالتالي تعطيل استخدامه في الدورات. </b><br>ومع ذلك ، يمكن استخدام الميزة أدناه في هذه الحالة.';
$string['purge'] = 'تطهير الملتحقين';
$string['removewhenexpired'] = 'إلغاء التسجيل بعد انتهاء صلاحية السمات';
$string['removewhenexpired_help'] = 'Unenrol المستخدمين عند تسجيل الدخول إذا كانت don\'t تطابق قاعدة السمة بعد الآن.';
$string['whenexpired'] = 'السلوك بعد انتهاء صلاحية السمات';
$string['whenexpireddonothing'] = 'ترك المستخدم المسجل';
$string['whenexpired_help'] = 'ما يجب القيام به مع المستخدمين الذين don\'t تطابق قاعدة السمة بعد الآن.';
$string['whenexpiredremove'] = 'إلغاء تسجيل المستخدم';
$string['whenexpiredsuspend'] = 'إيقاف المستخدم';
