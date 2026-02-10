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

$string['check_configrw_details'] = '<p>من المستحسن أن يتم تغيير أذونات الملف من config.php بعد التثبيت بحيث لا يمكن تعديل الملف بواسطة خادم الويب. يرجى ملاحظة أن هذا الإجراء لا يحسن أمن الخادم بشكل كبير ، على الرغم من أنه قد يبطئ أو يحد من مآثر عامة. </p>';
$string['check_configrw_name'] = 'config.php قابلة للكتابة';
$string['check_configrw_ok'] = 'لا يمكن تعديل config.php بواسطة البرامج النصية PHP.';
$string['check_configrw_warning'] = 'قد تقوم البرامج النصية PHP بتعديل config.php.';
$string['check_cookiesecure_details'] = '<p>إذا تم تمكين الاتصال https ، فمن المستحسن تمكين إرسال ملفات تعريف الارتباط الآمنة. يجب أن يكون لديك إعادة توجيه دائمة من http إلى https وأن تخدم بشكل مثالي رؤوس HSTS أيضًا. </p>';
$string['check_cookiesecure_error'] = 'الرجاء تمكين ملفات تعريف الارتباط الآمنة';
$string['check_cookiesecure_name'] = 'ملفات تعريف الارتباط الآمنة';
$string['check_cookiesecure_ok'] = 'تم تمكين ملفات تعريف الارتباط الآمنة.';
$string['check_defaultuserrole_details'] = 'يتم<p>إعطاء جميع المستخدمين الذين قاموا بتسجيل الدخول قدرات دور المستخدم الافتراضي. يرجى التأكد من عدم السماح بقدرات محفوفة بالمخاطر في هذا الدور. </p> <p>النوع القديم المدعوم فقط لدور المستخدم الافتراضي هو <em>المستخدم المصدق</em>. يجب عدم تمكين إمكانية عرض الدورة التدريبية. </p>';
$string['check_defaultuserrole_error'] = 'يتم تعريف دور المستخدم الافتراضي “{$a}” بشكل غير صحيح!';
$string['check_defaultuserrole_name'] = 'الدور الافتراضي لجميع المستخدمين';
$string['check_defaultuserrole_notset'] = 'لم يتم تعيين الدور الافتراضي.';
$string['check_defaultuserrole_ok'] = 'الدور الافتراضي لجميع المستخدمين تعريف موافق.';
$string['check_displayerrors_details'] = '<p>لا ينصح بتمكين إعداد PHP <code>display_errors</code> على مواقع الإنتاج لأن رسائل الخطأ يمكن أن تكشف عن معلومات حساسة حول الخادم الخاص بك. </p>';
$string['check_displayerrors_error'] = 'تم تمكين إعداد PHP لعرض الأخطاء ، فمن المستحسن أن يتم تعطيل ذلك.';
$string['check_displayerrors_name'] = 'عرض أخطاء PHP';
$string['check_displayerrors_ok'] = 'عرض أخطاء PHP تعطيل.';
$string['check_emailchangeconfirmation_details'] = '<p>من المستحسن أن تكون خطوة تأكيد البريد الإلكتروني مطلوبة عندما يقوم المستخدمون بتغيير عنوان بريدهم الإلكتروني في ملفهم الشخصي. إذا تم تعطيل ، قد يحاول مرسلي الرسائل غير المرغوب فيها استغلال الخادم لإرسال الرسائل غير المرغوب فيها. </p> <p>قد يكون حقل البريد الإلكتروني مؤمنا أيضا من الإضافات المصادقة ، لا يعتبر هذا الاحتمال هنا. </p>';
$string['check_emailchangeconfirmation_error'] = 'يمكن للمستخدمين إدخال أي عنوان بريد إلكتروني.';
$string['check_emailchangeconfirmation_info'] = 'يمكن للمستخدمين إدخال عناوين البريد الإلكتروني من النطاقات المسموح بها فقط.';
$string['check_emailchangeconfirmation_name'] = 'تأكيد تغيير البريد الإلكتروني';
$string['check_emailchangeconfirmation_ok'] = 'تأكيد تغيير عنوان البريد الإلكتروني في ملف تعريف المستخدم.';
$string['check_embed_details'] = '<p>تضمين الكائن غير المحدود أمر خطير للغاية - قد يقوم أي مستخدم مسجل بإطلاق هجوم XSS ضد مستخدمي الخادم الآخرين. يجب تعطيل هذا الإعداد على ملقمات الإنتاج. </p>';
$string['check_embed_error'] = 'تمكين تضمين كائن غير محدود - وهذا أمر خطير جدا بالنسبة لغالبية الخوادم.';
$string['check_embed_name'] = 'السماح لـ EMBED والكائن';
$string['check_embed_ok'] = 'غير مسموح بتضمين كائن غير محدود.';
$string['check_frontpagerole_details'] = '<p>يتم إعطاء دور الصفحة الأمامية الافتراضي لجميع المستخدمين المسجلين لأنشطة الصفحة الأمامية. يرجى التأكد من عدم السماح بقدرات محفوفة بالمخاطر لهذا الدور. </p> <p>من المستحسن إنشاء دور خاص لهذا الغرض ولا يتم استخدام دور نوع قديم. </p>';
$string['check_frontpagerole_error'] = 'تم الكشف عن دور الصفحة الأمامية المحدد بشكل غير صحيح “{$a}”!';
$string['check_frontpagerole_name'] = 'دور الصفحة الأمامية';
$string['check_frontpagerole_notset'] = 'لم يتم تعيين دور Frontpage.';
$string['check_frontpagerole_ok'] = 'تعريف دور Frontpage على ما يرام.';
$string['check_google_details'] = '<p>يتيح الإعداد المفتوح إلى Google لمحركات البحث دخول الدورات الدراسية مع وصول الضيوف. لا جدوى من تمكين هذا الإعداد إذا كان تسجيل دخول الضيف غير مسموح به. </p>';
$string['check_google_error'] = 'يسمح بالوصول إلى محرك البحث ولكن تم تعطيل وصول الضيف.';
$string['check_google_info'] = 'قد تدخل محركات البحث كضيوف.';
$string['check_google_name'] = 'فتح على جوجل';
$string['check_google_ok'] = 'لم يتم تمكين الوصول إلى محرك البحث.';
$string['check_guestrole_details'] = '<p>يتم استخدام دور الضيف للضيوف ، وليس تسجيل الدخول للمستخدمين والوصول المؤقت لدورة الضيوف. يرجى التأكد من عدم السماح بقدرات محفوفة بالمخاطر في هذا الدور. </p> <p>النوع القديم المدعوم الوحيد لدور الضيف هو <em>Guest</em>. </p>';
$string['check_guestrole_error'] = 'يتم تعريف دور الضيف “{$a}” بشكل غير صحيح!';
$string['check_guestrole_name'] = 'دور الضيف';
$string['check_guestrole_notset'] = 'لم يتم تعيين دور الضيف.';
$string['check_guestrole_ok'] = 'تعريف دور الضيف على ما يرام.';
$string['check_mediafilterswf_details'] = '<p>تضمين swf التلقائي أمر خطير للغاية - قد يقوم أي مستخدم مسجل بإطلاق هجوم XSS ضد مستخدمي الخادم الآخرين. يرجى تعطيله على خوادم الإنتاج. </p>';
$string['check_mediafilterswf_error'] = 'يتم تمكين فلتر وسائط فلاش - وهذا أمر خطير جدا بالنسبة لغالبية الخوادم.';
$string['check_mediafilterswf_name'] = 'عامل تصفية الوسائط. swf ممكّن';
$string['check_mediafilterswf_ok'] = 'لم يتم تمكين عامل تصفية وسائط الفلاش.';
$string['check_noauth_details'] = '<p>المكون الإضافي <em>“لا مصادقة</em> ” غير مخصص لمواقع الإنتاج. يرجى تعطيله ما لم يكن هذا موقع اختبار تطوير. </p>';
$string['check_noauth_error'] = 'لا يمكن استخدام المكون الإضافي “لا مصادقة” على مواقع الإنتاج.';
$string['check_noauth_name'] = 'لا توجد مصادقة';
$string['check_noauth_ok'] = 'لم يتم تعطيل أي مكون إضافي للمصادقة.';
$string['check_nodemodules_details'] = '<p>يحتوي الدليل <em>{$a->path}</em> على وحدات Node.js وتبعياتها ، يتم تثبيتها عادة بواسطة الأداة المساعدة الوقائية الوطنية. وقد تكون هذه الوحدات ضرورية لتطوير الموودل المحلي ، مثل استخدام إطار النخر. ليست هناك حاجة لتشغيل موقع مودل في الإنتاج ويمكن أن تحتوي على رمز يحتمل أن تكون خطرة تعريض موقعك للهجمات عن بعد. </p><p>يوصى بشدة بإزالة الدليل إذا كان الموقع متاحًا عبر عنوان URL عام ، أو على الأقل حظر الوصول إلى الويب في تكوين خادم الويب الخاص بك. </p>';
$string['check_nodemodules_info'] = 'يجب ألا يكون دليل node_modules موجودًا على المواقع العامة.';
$string['check_nodemodules_name'] = 'دليل وحدات Node.js';
$string['check_openprofiles_details'] = 'يمكن إساءة استخدام ملفات تعريف المستخدمين المفتوحة من قبل مرسلي الرسائل غير المرغوب فيها. من المستحسن أن يتم تمكين إما <code>فرض المستخدمين على تسجيل الدخول للحصول على ملفات تعريف</code> أو <code>فرض المستخدمين على تسجيل الدخول</code> .';
$string['check_openprofiles_error'] = 'يمكن لأي شخص عرض ملفات تعريف المستخدم دون تسجيل الدخول.';
$string['check_openprofiles_name'] = 'فتح ملفات تعريف المستخدمين';
$string['check_openprofiles_ok'] = 'تسجيل الدخول مطلوب قبل عرض ملفات تعريف المستخدمين.';
$string['check_passwordpolicy_details'] = '<p>من المستحسن تعيين سياسة كلمة المرور ، لأن تخمين كلمة المرور هو في كثير من الأحيان أسهل طريقة للحصول على وصول غير مصرح به. لا تجعل المتطلبات صارمة جدا على الرغم من ذلك ، وهذا يمكن أن يؤدي إلى عدم تمكن المستخدمين من تذكر كلمات المرور الخاصة بهم وإما نسيانها أو كتابتها. </p>';
$string['check_passwordpolicy_error'] = 'لم يتم تعيين سياسة كلمة المرور.';
$string['check_passwordpolicy_name'] = 'سياسة كلمة المرور';
$string['check_passwordpolicy_ok'] = 'تم تمكين سياسة كلمة المرور.';
$string['check_preventexecpath_details'] = '<p>السماح بتعيين المسارات القابلة للتنفيذ عبر واجهة المستخدم الرسومية المشرف هو متجه لتصعيد الامتيازات.</p>';
$string['check_preventexecpath_name'] = 'مسارات قابلة للتنفيذ';
$string['check_preventexecpath_ok'] = 'مسارات قابلة للتنفيذ فقط في config.php.';
$string['check_preventexecpath_warning'] = 'يمكن تعيين المسارات القابلة للتنفيذ في واجهة المستخدم الرسومية المشرف.';
$string['check_riskadmin_detailsok'] = '<p>الرجاء التحقق من القائمة التالية لمسؤولي النظام:</p>{$a}';
$string['check_riskadmin_detailswarning'] = '<p>الرجاء التحقق من القائمة التالية لمسؤولي النظام:</p>{$a->admins}<p>من المستحسن تعيين دور المسؤول في سياق النظام فقط. المستخدمين التالية لديهم (غير معتمد) مهام دور المسؤول في سياقات أخرى:</p>{$a->unsupported}';
$string['check_riskadmin_name'] = 'المشرفون';
$string['check_riskadmin_ok'] = 'تم العثور على {$a} مسؤول الخادم.';
$string['check_riskadmin_unassign'] = '<a href="{$a->url}">{$a->fullname} ({$a->email}) استعراض إسناد الدور</a>';
$string['check_riskadmin_warning'] = 'تم العثور على مدراء الخادم {$a->admincount} و {$a->unsupcount} مهام دور المشرف غير المدعومة.';
$string['check_riskbackup_detailsok'] = 'لا توجد أدوار تسمح بشكل صريح بالنسخ الاحتياطي لبيانات المستخدم. ومع ذلك ، لاحظ أن المسؤولين الذين لديهم القدرة على “doشيء” لا يزال من المرجح أن تكون قادرة على القيام بذلك.';
$string['check_riskbackup_details_overriddenroles'] = '<p>هذه التجاوزات النشطة تعطي المستخدمين القدرة على تضمين بيانات المستخدم في النسخ الاحتياطي. يرجى التأكد من أن هذا الإذن ضروري. {$a}</p>';
$string['check_riskbackup_details_systemroles'] = '<p>أدوار النظام التالية تسمح حاليًا للمستخدمين بتضمين بيانات المستخدم في النسخ الاحتياطية. يرجى التأكد من أن هذا الإذن ضروري. {$a}</p>';
$string['check_riskbackup_details_users'] = '<p>بسبب الأدوار المذكورة أعلاه أو التجاوزات المحلية ، لدى حسابات المستخدمين التالية حاليًا الإذن بعمل نسخ احتياطية تحتوي على بيانات خاصة من أي مستخدمين مسجلين في الدورة الدراسية الخاصة بهم. تأكد من أنها (أ) موثوق بها و (ب) محمية بواسطة كلمات مرور قوية:</p> {$a}';
$string['check_riskbackup_editoverride'] = '<a href="{$a->url}">{$a->name} في {$a->contextname}</a>';
$string['check_riskbackup_editrole'] = '<a href="{$a->url}">{$a->name}</a>';
$string['check_riskbackup_name'] = 'نسخ احتياطي لبيانات المستخدم';
$string['check_riskbackup_ok'] = 'لا توجد أدوار تسمح بشكل صريح بالنسخ الاحتياطي لبيانات المستخدم';
$string['check_riskbackup_unassign'] = '<a href="{$a->url}">{$a->fullname} ({$a->email}) في</a>';
$string['check_riskbackup_warning'] = 'تم العثور على الأدوار {$a->rolecount} ، {$a->overridecount} تجاوز المستخدمين مع القدرة على النسخ الاحتياطي لبيانات المستخدم.';
$string['check_riskxss_details'] = '<p>يشير RISK_XSS إلى جميع الإمكانات الخطيرة التي قد يستخدمها المستخدمون الموثوق بهم فقط. </p> <p>يرجى التحقق من القائمة التالية للمستخدمين والتأكد من أنك تثق بهم تماما على هذا الخادم:</p> <p>{$a}</p>';
$string['check_riskxss_name'] = 'مستخدمي XSS الموثوق بهم';
$string['check_riskxss_warning'] = 'RISK_XSS - العثور على {$a} المستخدمين التي يجب الوثوق بها.';
$string['check_unsecuredataroot_details'] = '<p>يجب ألا يمكن الوصول إلى دليل dataroot عبر الويب. أفضل طريقة للتأكد من عدم الوصول إلى الدليل هي استخدام دليل خارج دليل الويب العام. </p> <p>إذا قمت بنقل الدليل ، تحتاج إلى تحديث إعداد <code>$CFG- > dataroot</code> في <code>config.php</code> وفقا لذلك. </p>';
$string['check_unsecuredataroot_error'] = 'دليل البيانات الخاص بك <code>{$a}</code> هو في موقع خاطئ ويتعرض على شبكة الإنترنت!';
$string['check_unsecuredataroot_name'] = 'بيانات غير آمنة';
$string['check_unsecuredataroot_ok'] = 'يجب عدم الوصول إلى دليل Dataroot عبر الويب.';
$string['check_unsecuredataroot_warning'] = 'يوجد دليل dataroot <code>{$a}</code> في الموقع الخاطئ وقد يتعرض للويب.';
$string['check_vendordir_details'] = '<p>الدليل <em>{$a->path}</em> يحتوي على مختلف المكتبات طرف ثالث وتبعياتها ، وعادة ما يتم تثبيتها من قبل الملحن PHP. قد تكون هناك حاجة إلى هذه المكتبات لتطوير الموودل المحلي ، مثل لتثبيت إطار PHPUnit. ليست هناك حاجة لتشغيل موقع مودل في الإنتاج ويمكن أن تحتوي على رمز يحتمل أن تكون خطرة تعريض موقعك للهجمات عن بعد. </p><p>يوصى بشدة بإزالة الدليل إذا كان الموقع متاحًا عبر عنوان URL عام ، أو على الأقل حظر الوصول إلى الويب في تكوين خادم الويب الخاص بك. </p>';
$string['check_vendordir_info'] = 'يجب ألا يكون دليل المورد موجودًا على المواقع العامة.';
$string['check_vendordir_name'] = 'دليل البائع';
$string['check_webcron_details'] = '<p>تشغيل كرون من متصفح ويب يمكن أن يعرض المعلومات المميزة للمستخدمين المجهولين. من المستحسن تشغيل cron فقط من سطر الأوامر أو تعيين كلمة مرور cron للوصول عن بعد. </p>';
$string['check_webcron_name'] = 'كرون ويب';
$string['check_webcron_ok'] = 'لا يمكن للمستخدمين المجهولين الوصول إلى كرون.';
$string['check_webcron_warning'] = 'يمكن للمستخدمين المجهولين الوصول إلى كرون.';
$string['configuration'] = 'التكوين';
$string['description'] = 'وصف';
$string['details'] = 'تفاصيل';
$string['issue'] = 'العدد';
$string['pluginname'] = 'نظرة عامة على الأمن';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي “نظرة عامة على الأمان” بتخزين أي بيانات شخصية.';
$string['security:view'] = 'عرض تقرير الأمان';
$string['status'] = 'منزلة';
$string['statuscritical'] = 'النقد';
$string['statusinfo'] = 'معلومات';
$string['statusok'] = 'طيب';
$string['statusserious'] = 'جاد';
$string['statuswarning'] = 'تحذير';
$string['timewarning'] = 'معالجة البيانات قد يستغرق وقتا طويلا ، يرجى التحلي بالصبر...';
