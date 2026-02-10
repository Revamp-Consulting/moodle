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

$string['advanced_settings'] = 'إعدادات متقدمة';
$string['disable_dynamic_inline'] = 'تعطيل عمليات الإرسال المضمنة الديناميكية';
$string['disable_dynamic_inline_help'] = 'سيؤدي تعطيل عمليات الإرسال المضمنة الديناميكية إلى عمليات إرسال لمرة واحدة فقط. لن يتم إعادة إرسال التعديلات على النص المضمن من قبل الطالب إلى VeriCite.';
$string['enable_debugging'] = 'تمكين التصحيح';
$string['enable_debugging_help'] = 'تمكين تصحيح الأخطاء لوحدة VeriCite. ستتم طباعة الأخطاء إلى ملف.log vericitete.log في داتاروت مودل.';
$string['enablestupreviewvericite'] = 'تمكين معاينة الطالب';
$string['enablestupreviewvericite_help'] = 'تعيين الافتراضي لكافة التقارير التي تم إرسالها إلى هذا الواجب. إذا اخترت تمكين معاينة الطالب ، سيتمكن المستخدمون من مراجعة أوراقهم وإعادة تقديمها حتى تاريخ الاستحقاق. ولن يتمكن المدربون من الاطلاع على التقديم النهائي إلا أن سجلا لدرجات كل ورقة سيظهر في سجلات التقرير. إذا كان للمهمة تاريخ استحقاق ، سيتم تقديم المسودة الأخيرة للطالب تلقائيًا إذا لم يكن هناك أي طلبات مقدمة من الطالب.';
$string['enablestupreviewvericite_hideinstructor'] = 'إخفاء إعداد “تمكين معاينة الطالب” من المدرب';
$string['enablestupreviewvericite_hideinstructor_help'] = 'قم بقفل الإعداد لـ “تمكين معاينة الطالب” ، بحيث لا يمكن للمدرب رؤية الإعداد أو تغييره عند إنشاء مهمة جديدة.';
$string['excludequotesvericite'] = 'استبعاد عروض الأسعار';
$string['excludequotesvericite_help'] = 'تعيين الافتراضي لكافة التقارير التي تم إرسالها إلى هذا الواجب. لتقليل عدد التطابقات الخاطئة ، نوصي باستبعاد علامات الاقتباس بشكل افتراضي. سيظل المعلمون قادرين على تبديل هذا الخيار لكل تقرير على حدة بعد تقديمه.';
$string['excludequotesvericite_hideinstructor'] = 'إخفاء إعداد “استبعاد عروض الأسعار” من المدرب.';
$string['excludequotesvericite_hideinstructor_help'] = 'قم بقفل إعدادات استبعاد عروض الأسعار ، بحيث لا يمكن للمدرب رؤية الإعداد أو تغييره عند إنشاء مهمة جديدة.';
$string['excludeselfplagvericite'] = 'استبعاد السرقة الأدبية الذاتية';
$string['excludeselfplagvericite_help'] = 'تعيين الافتراضي لكافة التقارير التي تم إرسالها إلى هذا الواجب. لتقليل عدد التطابقات الخاطئة ، نوصي باستبعاد الانتحال الذاتي في نفس الدورة بشكل افتراضي. سيظل المعلمون قادرين على تبديل هذا الخيار لكل تقرير على حدة بعد تقديمه. سيتم دائما التحقق من الانتحال الذاتي مقابل تقارير المستخدم في دورات أخرى.';
$string['excludeselfplagvericite_hideinstructor'] = 'إخفاء إعداد “استبعاد السرقة الأدبية الذاتية” من المدرب';
$string['excludeselfplagvericite_hideinstructor_help'] = 'قفل الإعداد لاستبعاد السرقة الأدبية الذاتية ، بحيث عند إنشاء مهمة جديدة ، لا يمكن للمدرب رؤية أو تغيير الإعداد.';
$string['pluginname'] = 'فيريسايت';
$string['preliminaryreportvericite'] = 'إظهار درجة التشابه الأولية';
$string['preliminaryreportvericite_help'] = 'تمكين لإظهار درجة التشابه الأولية (غير النهائية). إذا تم تعطيل ثم لن يتم عرض النتيجة حتى يتم تحديد النتيجة النهائية ، والتي قد تستغرق عدة ساعات.';
$string['savedconfigsuccess'] = 'حفظ إعدادات السرقة الأدبية';
$string['sendfiles'] = 'فيريسايت كرون مهمة لتقديم الملفات';
$string['similarity'] = 'تشابه';
$string['storeinstindexvericite'] = 'تخزين في الفهرس المؤسسي';
$string['storeinstindexvericite_help'] = 'تعيين الافتراضي لكافة التقارير التي تم إرسالها إلى هذا الواجب. إذا اخترت عدم تخزين التقارير في الفهرس المؤسسي الخاص بك ، فلن يتم استخدام التقارير للتحقق من الانتحال مقارنة بالتقارير الطلابية الأخرى في مؤسستك. بمجرد إرسال تقرير ، لا يمكنك تغيير هذا الخيار لذلك التقرير.';
$string['storeinstindexvericite_hideinstructor'] = 'إخفاء الإعداد ل “مخزن في الفهرس المؤسسي” من المدرب';
$string['storeinstindexvericite_hideinstructor_help'] = 'تأمين إعداد مخزن في الفهرس المؤسسي ، بحيث عند إنشاء مهمة جديدة ، لا يمكن للمدرب رؤية أو تغيير الإعداد.';
$string['studentdisclosure'] = 'إفصاح الطالب';
$string['studentdisclosuredefault'] = 'سيتم تحميل الرسائل النصية والملفات إلى خدمة الكشف عن الانتحال لمراجعتها من قبل المدرب.';
$string['studentreportvericite'] = 'السماح للطلاب بعرض التقارير';
$string['studentreportvericite_help'] = 'تمكين للسماح للطلاب بعرض تقرير VeriCite الكامل بما في ذلك السياق الخاص بالمطابقات التي تم العثور عليها.';
$string['studentscorevericite'] = 'السماح للطلاب بعرض النقاط';
$string['studentscorevericite_help'] = 'تمكين لتمكين الطلاب من رؤية درجة تشابه VeriCite. تتراوح درجات التشابه بين 0-100 وتمثل مقدار المحتوى الذي يتطابق مع أوراق الطلاب الأخرى أو محتوى الويب.';
$string['usevericite'] = 'تمكين خدمة السرقة الأدبية VeriCite';
$string['usevericite_help'] = 'تمكين إذا كنت تريد تمكين VeriCite من المهام الجديدة بشكل افتراضي.';
$string['vericite'] = 'ملحق VeriCite السرقة الأدبية';
$string['vericiteaccountid'] = 'معرف الحساب';
$string['vericiteaccountid_help'] = 'الهوية المقدمة كجزء من اتفاقية تجريبية مع VeriCite';
$string['vericiteapi'] = 'رابط واجهة برمجة التطبيقات';
$string['vericiteapi_help'] = 'عنوان URL لواجهة برمجة التطبيقات المقدم كجزء من اتفاقية تجريبية مع VeriCite';
$string['vericitedefaultsettings'] = 'الإعدادات الافتراضية للتعيينات الجديدة:';
$string['vericitedefaultsettingsforums'] = 'الإعدادات الافتراضية للمنتديات الجديدة:';
$string['vericiteexplain'] = 'VeriCite هي خدمة قائمة على السحابة تحدد الانتحال من خلال مقارنة العمل المقدم مع قاعدة بيانات متزايدة من المصادر. VeriCite هي خدمة تجارية وتتطلب اشتراكًا صالحًا. تتوفر تجارب لمدة 60 يومًا على <a href="https://vericite.com" target="_blank">VeriCite.com</a>. يتم مراقبة<br/><br/>VeriCite باستمرار < a href =” http://status.vericite.com/ "target = "_blank" "> وتتوفر تحديثات الحالة</a>. <br/><br/>الأخبار وتحديثات النظام متوفرة في <a href="https://updates.vericite.com" target="_blank"/>updates.vericite.com</a>. <br/><hr/>';
$string['vericitesecretkey'] = 'المفتاح السري';
$string['vericitesecretkey_help'] = 'السر المقدم كجزء من اتفاق محاكمة مع شركة VeriCite';

// Text not changed
$string['studentdisclosure_help'] = '';  // Not Translated
