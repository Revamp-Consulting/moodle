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

$string['host_empty_error'] = 'حقل اسم المضيف mediacore فارغ. الرجاء تحديث تكوين المكون الإضافي الخاص بك مع اسم المضيف الصحيح';
$string['no_course_id'] = 'معرف مقرر صالح';
$string['no_lti_config'] = 'بعض إعدادات تكوين LTI المتوقعة. الرجاء تحديث حزمة MediaCore';
$string['pluginname'] = 'تهيئة حزمة ميدياكور';
$string['setting_consumer_key_desc'] = '* * ملاحظة: * * يجب أن يتطابق هذا مع مفتاح عميل LTI موجود في موقع MediaCore الخاص بك.';
$string['setting_consumer_key_label'] = 'مفتاح المستهلك ميدياكور الخاص بك';
$string['setting_heading_desc'] = 'تقوم هذه الإعدادات بتخصيص الطريقة التي يتصل بها مثيل Moodle بموقع MediaCore الخاص بك. <br/><br/>يرجى الاطلاع على [دعم المواد] (http://support.mediacore.com/customer/portal/articles/search?q=moodle “) التالية للحصول على معلومات كاملة عن هذا البرنامج المساعد. قد يكون من<br/><br/>الضروري أيضًا تطهير مخابئ Moodle الخاصة بك بعد تغيير هذه الإعدادات. <br/><br/>';
$string['setting_host_desc'] = '* * ملاحظة: * * هذا الإعداد يحدد عنوان URL موقع ميدياكور الخاص بك (* على سبيل المثال: demo.mediacore.tv *). <em>يجب ألا<br/>يحتوي على جزء http (s): // من عنوان url. فقط اسم المضيف. <br/><br/></em>';
$string['setting_host_label'] = 'اسم المضيف MediaCore الخاص بك:';
$string['setting_scheme_desc'] = '* * ملاحظة: * * يعرف هذا الإعداد ما إذا كان سيتم استخدام HTTP أو HTTPS عند الوصول إلى منتقي أو عرض التضمين. <br/><em>إذا كان موقع Moodle الخاص بك يستخدم HTTP ، فيمكن تحديد هذا الخيار أو إلغاء تحديده. إذا كان موقع Moodle الخاص بك يستخدم HTTPS ، فيجب التحقق من هذا الخيار. <br/><br/></em>';
$string['setting_scheme_label'] = 'استخدام HTTPS';
$string['setting_shared_secret_desc'] = '* * ملاحظة: * * يجب أن يتطابق هذا مع سر مشترك للمستهلك LTI موجود في موقع MediaCore الخاص بك.';
$string['setting_shared_secret_label'] = 'سر ميدياكور المشترك';
$string['setting_use_lti_auth_desc'] = '* * ملاحظة: * * يحدد هذا الإعداد ما إذا كان سيتم استخدام مصادقة Lti عند الوصول إلى محدد MediaCore أو عرض الوسائط. <br/><em>إذا تم تحديد هذا الخيار ، سيتم استخدام مصادقة LTI. إذا لم يتم تحديد هذا الخيار ، فلن يتم استخدام مصادقة LTI وسيتم عرض المستخدم بصفحة تسجيل دخول MediaCore قياسية. <br/><br/></em>';
$string['setting_use_lti_auth_label'] = 'استخدام مصادقة LTI ؟';
$string['setting_use_trusted_embeds_desc'] = '* * ملاحظة: * * يحدد هذا الإعداد ما إذا كان سيتم استخدام التضمين الموثوق بها عند تضمين عناوين URL للفيديو أم لا. تتيح التضمين الموثوق بها للمستخدمين مشاركة المحتوى من المجموعات الخاصة مع مستخدمين آخرين. تتطلب التضمين الموثوق به دائمًا تسجيل دخول المستخدم قبل عرض المحتوى.';
$string['setting_use_trusted_embeds_label'] = 'استخدام تضمين موثوق بها ؟';
