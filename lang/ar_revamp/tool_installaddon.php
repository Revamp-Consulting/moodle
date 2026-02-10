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

$string['acknowledgement'] = 'شكر وتقدير';
$string['acknowledgementtext'] = 'وأنا أفهم أنه من مسؤوليتي الحصول على نسخ احتياطية كاملة من هذا الموقع قبل تثبيت الإضافات الإضافية. أقبل وأفهم أن المكونات الإضافية (خاصة وليس فقط تلك التي تنشأ من مصادر غير رسمية) قد تحتوي على ثغرات أمنية ، ويمكن أن تجعل الموقع غير متوفر ، أو تتسبب في تسرب البيانات الخاصة أو فقدانها.';
$string['featuredisabled'] = 'يتم تعطيل المثبت المساعد على هذا الموقع.';
$string['installaddon'] = 'تثبيت البرنامج المساعد!';
$string['installaddons'] = 'تثبيت المكونات الإضافية';
$string['installfromrepo'] = 'تثبيت المكونات الإضافية من دليل المكونات الإضافية Moodle';
$string['installfromrepo_help'] = 'سيتم توجيهك إلى دليل الإضافات Moodle للبحث عن البرنامج المساعد وتثبيته. لاحظ أنه سيتم إرسال الاسم الكامل لموقعك ورل وإصدار موودل أيضا ، لجعل عملية التثبيت أسهل بالنسبة لك.';
$string['installfromzip'] = 'تثبيت البرنامج المساعد من ملف ZIP';
$string['installfromzipfile'] = 'حزمة الرمز البريدي';
$string['installfromzipfile_help'] = 'يجب أن تحتوي حزمة ZIP المساعد على دليل واحد فقط ، اسمه لتتناسب مع اسم البرنامج المساعد. سيتم استخراج ZIP إلى موقع مناسب لنوع البرنامج المساعد. إذا تم تنزيل الحزمة من دليل الإضافات Moodle ، فسيكون لها هذا الهيكل.';
$string['installfromzip_help'] = 'بديل لتثبيت البرنامج المساعد مباشرة من دليل الإضافات مودل هو تحميل حزمة زيب من البرنامج المساعد. يجب أن تحتوي حزمة ZIP على نفس بنية الحزمة التي تم تنزيلها من دليل ملحقات Moodle.';
$string['installfromzipinvalid'] = 'يجب أن تحتوي حزمة ZIP المساعد على دليل واحد فقط ، اسمه لتتناسب مع اسم البرنامج المساعد. الملف المقدم ليس حزمة ZIP المساعد صالحة.';
$string['installfromziprootdir'] = 'إعادة تسمية الدليل الجذر';
$string['installfromziprootdir_help'] = 'قد تحتوي بعض حزم ZIP ، مثل تلك التي تم إنشاؤها بواسطة Github ، على اسم دليل جذر غير صحيح. إذا كان الأمر كذلك ، يمكن إدخال الاسم الصحيح هنا.';
$string['installfromzipsubmit'] = 'تثبيت البرنامج المساعد من ملف ZIP';
$string['installfromziptype'] = 'نوع البرنامج المساعد';
$string['installfromziptype_help'] = 'بالنسبة إلى المكونات الإضافية التي تعلن اسم المكون الخاص بها بشكل صحيح ، يستطيع المثبت اكتشاف نوع المكون الإضافي تلقائيًا. إذا فشل الكشف التلقائي ، اختر النوع الصحيح من المكون الإضافي يدويا. تحذير: يمكن أن تفشل عملية التثبيت بشكل سيء إذا تم تحديد نوع مكون إضافي غير صحيح.';
$string['installfromziptype_link'] = 'التطوير: الإضافات';
$string['permcheck'] = 'تأكد من أن موقع جذر نوع المكون الإضافي قابل للكتابة بواسطة عملية خادم الويب.';
$string['permcheckerror'] = 'خطأ أثناء التحقق من إذن الكتابة';
$string['permcheckprogress'] = 'جاري التحقق من إذن الكتابة...';
$string['permcheckrepeat'] = 'تحقق مرة أخرى';
$string['permcheckresultno'] = 'نوع البرنامج المساعد الموقع <em>{$a->path}</em> غير قابل للكتابة';
$string['permcheckresultyes'] = 'نوع البرنامج المساعد الموقع <em>{$a->path}</em> قابل للكتابة';
$string['pluginname'] = 'المثبت المساعد';
$string['privacy:metadata'] = 'البرنامج المساعد المثبت المساعد لا يخزن أي بيانات شخصية.';
$string['remoterequestalreadyinstalled'] = 'هناك طلب لتثبيت البرنامج المساعد {$a->name} ({$a->component}) الإصدار من دليل الإضافات مودل على هذا الموقع. ومع ذلك ، <strong>تم تثبيت هذا البرنامج المساعد بالفعل</strong> على الموقع.';
$string['remoterequestconfirm'] = 'هناك طلب لتثبيت البرنامج المساعد <strong>{$a->name}</strong> ({$a->component}) الإصدار من دليل الإضافات مودل على هذا الموقع. إذا كنت لا تزال ، سيتم تحميل حزمة ZIP المساعد للتحقق من الصحة. لن يتم تثبيت أي شيء حتى الآن.';
$string['remoterequestinvalid'] = 'هناك طلب لتثبيت البرنامج المساعد من دليل الإضافات مودل على هذا الموقع. للأسف الطلب غير صالح وبالتالي لا يمكن تثبيت المكون الإضافي.';
$string['remoterequestnoninstallable'] = 'هناك طلب لتثبيت البرنامج المساعد {$a->name} ({$a->component}) الإصدار من دليل الإضافات مودل على هذا الموقع. ومع ذلك ، فشل التحقق المسبق من تثبيت البرنامج المساعد (رمز السبب: {$a->reason}).';
$string['remoterequestpermcheck'] = 'هناك طلب لتثبيت البرنامج المساعد {$a->name} ({$a->component}) الإصدار من دليل الإضافات مودل على هذا الموقع. ومع ذلك ، فإن الموقع <strong>{$a->typepath}</strong> <strong>غير قابل للكتابة</strong> . تحتاج إلى إعطاء حق الوصول للكتابة لمستخدم خادم الويب إلى الموقع ، ثم اضغط على زر المتابعة لتكرار الاختيار.';
$string['remoterequestpluginfoexception'] = 'عفوا... حدث خطأ أثناء محاولة الحصول على معلومات حول الإصدار {$a->name} ({$a->component}) الإضافي. لا يمكن تثبيت المكون الإضافي. قم بتشغيل وضع التصحيح لمعرفة تفاصيل الخطأ.';
$string['typedetectionfailed'] = 'غير قادر على الكشف عن نوع المكون الإضافي. الرجاء اختيار نوع المكون الإضافي يدويًا.';
$string['typedetectionmismatch'] = 'لا يتطابق نوع المكون الإضافي المحدد مع النوع الذي أعلنه المكون الإضافي: {$a}';

// Text not changed
