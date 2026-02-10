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

$string['adminurl'] = 'عنوان URL لإطلاق';
$string['adminurldesc'] = 'عنوان URL لإطلاق LTI المستخدم للوصول إلى تقرير إمكانية الوصول.';
$string['allyclientconfig'] = 'تكوين حليف';
$string['ally:clientconfig'] = 'الوصول إلى تكوين العميل وتحديثه';
$string['annotationmoderror'] = 'فشل التعليق التوضيحي لمحتوى وحدة حليف.';
$string['annotationmoderror:explanation'] = 'لم يتم تعريف الوحدة النمطية بشكل صحيح.';
$string['autoconfigapicall'] = 'يمكنك اختبار أن خدمة الويب تعمل عبر عنوان url التالي:';
$string['autoconfigsuccess'] = 'النجاح - تم تكوين خدمة ويب حليف تلقائيا.';
$string['autoconfigtoken'] = 'رمز خدمة الويب هو كما يلي:';
$string['autoconfigure'] = 'تكوين تلقائي خدمة ويب حليف';
$string['autoconfigureconfirmation'] = 'إنشاء دور خدمة الويب تلقائيًا والمستخدم للحليف وتمكين خدمة الويب. سيتم تنفيذ الإجراءات التالية: <ul><li>إنشاء دور بعنوان \'ally _webservice\' والمستخدم مع اسم المستخدم</li><li>. webuser\' المستخدم إلى دور \'ally</li>،<li>تمكين خدمات الويب</li><li>تمكين بروتوكول خدمة الويب بقية</li><li>تمكين خدمة ويب حليف</li><li>إنشاء رمز مميز ل حساب webuser\'</li></ul>';
$string['autoconfiguredesc'] = 'إنشاء دور خدمة الويب تلقائيًا والمستخدم للحليف.';
$string['cachedef_request'] = 'ذاكرة التخزين المؤقت لطلب تصفية حليف';
$string['clientid'] = 'معرف العميل';
$string['clientiddesc'] = 'معرف عميل حليف';
$string['contentauthors'] = 'مؤلفو المحتوى';
$string['contentauthorsdesc'] = 'سيتم تقييم ملفات الدورات التي تم تحميلها للمسؤولين والمستخدمين المعينين لهذه الأدوار المحددة من أجل إمكانية الوصول إليها. يتم إعطاء الملفات تصنيف إمكانية الوصول. تعني التقييمات المنخفضة أن الملف يحتاج إلى تغييرات لتكون أكثر سهولة.';
$string['contentupdatestask'] = 'مهمة تحديث المحتوى';
$string['curlerror'] = 'خطأ cURL: {$a}';
$string['curlinvalidhttpcode'] = 'رمز حالة HTTP غير صالح: {$a}';
$string['curlnohttpcode'] = 'تعذر التحقق من رمز حالة HTTP';
$string['error:componentcontentnotfound'] = 'لم يتم العثور على المحتوى للمكون {$a->component} مع معرف {$a->id}';
$string['error:invalidcomponentident'] = 'معرف مكون غير صالح {$a}';
$string['error:pluginfilequestiononly'] = 'يتم دعم مكونات السؤال فقط لعنوان url هذا';
$string['error:wstokenmissing'] = 'الرمز المميز لخدمة ويب مفقود. ربما يحتاج مستخدم المشرف إلى تشغيل التكوين التلقائي ؟';
$string['filecoursenotfound'] = 'الملف الذي تم تمريره لا ينتمي إلى أي دورة';
$string['fileupdatestask'] = 'دفع تحديثات الملف إلى ألي';
$string['key'] = 'مفتاح';
$string['keydesc'] = 'مفتاح المستهلك LTI.';
$string['lessonanswertitle'] = 'الإجابة عن الدرس “{$a}”';
$string['lessonresponsetitle'] = 'الرد على الدرس “{$a}”';
$string['pluginname'] = 'حليف';
$string['privacy:metadata:files:action'] = 'الإجراء المتخذ على الملف ، EG: إنشاء ، تحديث أو حذف.';
$string['privacy:metadata:files:contenthash'] = 'تجزئة المحتوى file\'s من أجل تحديد التفرد.';
$string['privacy:metadata:files:courseid'] = 'معرف الدورة الذي ينتمي إليه الملف.';
$string['privacy:metadata:files:externalpurpose'] = 'من أجل التكامل مع ألي ، يجب تبادل الملفات مع ألي.';
$string['privacy:metadata:files:filecontents'] = 'يتم إرسال محتوى file\'s الفعلي إلى ألي من أجل تقييمه للوصول.';
$string['privacy:metadata:files:mimetype'] = 'نوع الملف MIME ، EG: نص/عادي ، صورة/جبيغ ، الخ.';
$string['privacy:metadata:files:pathnamehash'] = 'تجزئة اسم مسار file\'s للتعرف عليه بشكل فريد.';
$string['privacy:metadata:files:timemodified'] = 'الوقت الذي تم فيه آخر تعديل للحقل.';
$string['pushcontenterror'] = 'حليف محتوى udpates خطأ.';
$string['pushcontenterror:explanation'] = 'الأخطاء المرتبطة بتحديثات المحتوى تدفع إلى خدمات Ally.';
$string['pushcontenterror:skip'] = 'تخطي المحتوى المباشر (المحتوى) المباشر بسبب مشاكل الاتصال. سيتم استعادة دفعة المحتوى المباشر عندما تكون مهمة تحديثات المحتوى ناجحة. الرجاء مراجعة التكوين الخاص بك.';
$string['pushfileserror'] = 'خطأ تحديث ملف حليف.';
$string['pushfileserror:explanation'] = 'الأخطاء المرتبطة بتحديثات الملفات تدفع إلى خدمات Ally.';
$string['pushfileserror:skip'] = 'تخطي الملفات الحية (الملفات) دفع بسبب مشاكل الاتصال. سيتم استعادة دفع الملف المباشر عندما تكون مهمة تحديثات الملف ناجحة. الرجاء مراجعة التكوين الخاص بك.';
$string['pushfilessummary'] = 'ملخص تحديثات ملف حليف.';
$string['pushfilessummary:explanation'] = 'ملخص تحديثات الملفات المرسلة إلى ألي.';
$string['pushurl'] = 'URL لتحديثات الملفات';
$string['pushurldesc'] = 'دفع الإخطارات حول تحديثات الملف إلى عنوان URL هذا.';
$string['queuesendmessagesfailure'] = 'حدث خطأ أثناء إرسال الرسائل إلى AWS SQS. بيانات الخطأ: $a';
$string['secret'] = 'سر';
$string['secretdesc'] = 'سر LTI.';
$string['section'] = 'الباب {$a}';
$string['usercapabilitymissing'] = 'ليس لدى المستخدم المزود القدرة على حذف هذا الملف.';
