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

$string['addfail'] = 'فشل إضافة مستند إلى الفهرس';
$string['adminsettings'] = 'إعدادات البرنامج المساعد';
$string['aws'] = 'أوس';
$string['basicsettings'] = 'الإعدادات الأساسية';
$string['boostdescription'] = 'تتحكم هذه الإعدادات في إعدادات التعزيز لمناطق البحث. سيتم تعزيز المناطق ذات القيم الأعلى بشكل أكبر وستظهر أعلى في نتائج البحث. قيمة دفعة من 20 سيجعل المنطقة مرجحة 2X تصل إلى مساحة مع قيمة 10.';
$string['boostsettings'] = 'إعدادات التعزيز';
$string['boostvalue'] = '';
$string['boostvalue_help'] = 'قم بتعيين القيمة التي تريد أن يتم تعزيز مساحة البحث هذه بها في نتائج البحث. تعطي قيم التعزيز الأعلى أولوية أكبر.';
$string['enrichdesc'] = 'يمكن للبحث العالمي إثراء البيانات المفهرسة المستخدمة في البحث عن طريق استخراج النص وغيرها من البيانات من الملفات. يتم التحكم في البيانات المستخرجة من الملفات في Moodle بواسطة المجموعات التالية من الإعدادات.';
$string['enrichsettings'] = 'إعدادات إثراء البيانات';
$string['fileindexing'] = 'تمكين فهرسة الملفات';
$string['fileindexing_help'] = 'تمكين فهرسة الملفات لهذا البرنامج المساعد.';
$string['fileindexselect'] = 'معالج الملفات';
$string['fileindexselect_help'] = 'حدد معالج الملفات أو الخدمة التي ستقوم باستخراج النص من الملفات. سيتم تحديث النموذج مع إعدادات الخدمة المختارة.';
$string['fileindexsettings'] = 'فهرسة الملفات';
$string['fileindexsettingsdesc'] = 'قبل معالجة الملفات ومحتواها والمعلومات المستخرجة يجب تمكين فهرسة الملفات للبحث العام.';
$string['fileindexsettings_help'] = 'أدخل تفاصيل خدمة Tika. هذه مطلوبة إذا تم تمكين فهرسة الملفات أعلاه.';
$string['hostname'] = 'اسم المضيف';
$string['hostname_help'] = 'فدن من نقطة نهاية محرك إلاستيكشيرتش';
$string['imageindexselect'] = 'معالج الصور';
$string['imageindexselect_help'] = 'حدد معالج الصور أو الخدمة التي ستقوم باستخراج المعلومات من صورك. سيتم تحديث النموذج مع إعدادات الخدمة المختارة.';
$string['imagerecognitionsettings'] = 'التعرف على الصور';
$string['imagerecognitionsettingsdesc'] = 'التعرف على الصور يستخرج تفاصيل حول محتوى الصورة ويضيفها إلى فهرس البحث. تتحكم هذه الإعدادات في العملية أو الخدمة المستخدمة لاستخراج البيانات من الصورة وكيفية إضافة بيانات الصورة إلى محرك البحث.';
$string['index'] = 'دليل';
$string['indexfail'] = 'فشل في إنشاء فهرس';
$string['index_help'] = 'فهرس مساحة الاسم لتخزين بيانات البحث في الخلفية';
$string['maxlabels'] = 'تسميات ماكسيوم';
$string['maxlabels_help'] = 'الحد الأقصى لعدد تسميات النتائج التي تم إرجاعها بواسطة Rekognition.';
$string['minconfidence'] = 'الحد الأدنى من الثقة';
$string['minconfidence_help'] = 'سوف Reckognition فقط إرجاع التسميات بثقة فوق هذا';
$string['noconfig'] = 'تكوين إلاستيكشيرتش مفقود';
$string['none'] = 'لا شيء';
$string['noserver'] = 'إلاستيكشيرتش نقطة النهاية لا يمكن الوصول إليها';
$string['order_newest'] = 'الأحدث أولاً';
$string['order_oldest'] = 'الأقدم أولاً';
$string['pluginname'] = 'مطاطا';
$string['pluginname_help'] = 'البحث الخلفية لمحرك البحث إلاستيكشيرتش';
$string['pluginsettings'] = 'إعدادات البرنامج المساعد';
$string['port'] = 'ميناء';
$string['port_help'] = 'ميناء نقطة نهاية محرك إلاستيكشيرتش';
$string['privacy:metadata'] = 'يرسل هذا البرنامج المساعد البيانات خارجيا إلى محرك البحث Elasticsearch المرتبطة. لا يخزن البيانات محليًا.';
$string['privacy:metadata:data'] = 'البيانات الشخصية التي تم تمريرها من النظام الفرعي للبحث.';
$string['region'] = 'منطقة';
$string['region_help'] = 'منطقة أوس مثيل إلاستيكشيرتش في ، على سبيل المثال أب-سوثيست-2';
$string['rekkeyid'] = 'معرف المفتاح';
$string['rekkeyid_help'] = 'معرف المفتاح لاستخدامه للوصول إلى Rekcognition.';
$string['rekognitionsettings'] = 'إعدادات إعادة الإدراك AWS';
$string['rekognitionsettings_help'] = 'إعدادات لتكوين التعرف على الصور والفهرسة باستخدام خدمة AWS Rekognition.';
$string['rekregion'] = 'منطقة';
$string['rekregion_help'] = 'منطقة AWS خدمة Rekognition في ، على سبيل المثال us-West-2';
$string['reksecretkey'] = 'المفتاح السري';
$string['reksecretkey_help'] = 'المفتاح السري لاستخدامه للوصول إلى Rekcognition.';
$string['searchinfo'] = 'البحث عن الاستعلامات';
$string['searchinfo_help'] = 'يمكن تحديد الحقل المراد البحث فيه عن طريق بادئة استعلام البحث بـ \'title: \' ، أو: + + + + + + + + + + + + + + + + + + + + + + + + تستيستيستيسترانسلاتيكوتيكوم إنترو: \'. على سبيل المثال ، سيؤدي البحث عن \'title: news\' إلى إرجاع النتائج مع الكلمة + + @testthistranslatequote .com في العنوان. يمكن استخدام عوامل التشغيل المنطقية (\'ANDRPHTQ @testthistranslatequote .com ، \'ORRPHTQ @testthistranslatequote .com) لدمج أو استبعاد الكلمات الرئيسية. أحرف البدل (\' * \' أو \') لتمثيل الأحرف في استعلام البحث.';
$string['sendsize'] = 'حجم الطلب';
$string['sendsize_help'] = 'بعض موفري Elasticsearch مثل AWS لديهم حد على حجم حمولة HTTP يمكن أن يكون. لذلك نحدده إلى حجم بالبايت.';
$string['signing'] = 'تمكين توقيع الطلب';
$string['signing_help'] = 'عند تمكين موودل سوف يوقع كل طلب إلى إلاستيكشيرتش مع بيانات الاعتماد أدناه';
$string['signingkeyid'] = 'معرف المفتاح';
$string['signingkeyid_help'] = 'معرف المفتاح لاستخدامه لتوقيع الطلبات.';
$string['signingsecretkey'] = 'المفتاح السري';
$string['signingsecretkey_help'] = 'المفتاح السري لاستخدامه لتوقيع الطلبات.';
$string['signingsettings'] = 'إعدادات توقيع الطلب';
$string['signingsettings_help'] = 'إذا كان إعداد Elasticsearch الخاص بك يستخدم طلب التوقيع تمكين وتكوينه أدناه. ينطبق هذا بشكل عام فقط إذا كنت تستخدم Amazon Web Service (AWS) لتوفير نقطة النهاية Elasticsearch الخاصة بك';
$string['textextractionsettings'] = 'استخراج النص';
$string['textextractionsettingsdesc'] = 'يأخذ استخراج النص النص الفعلي الموجود في ملف ويضيفه كمحتوى قابل للبحث إلى فهرس البحث.';
$string['tika'] = 'أباتشي تيكا';
$string['tikahostname'] = 'اسم المضيف تيكا';
$string['tikahostname_help'] = 'فكدن من نقطة نهاية أباتشي تيكا';
$string['tikaport'] = 'ميناء تيكا';
$string['tikaport_help'] = 'ميناء نقطة النهاية أباتشي تيكا';
$string['tikasendsize'] = 'الحد الأقصى لحجم الملف';
$string['tikasendsize_help'] = 'إرسال ملفات كبيرة إلى تيكا يمكن أن يسبب مشاكل الذاكرة. لذلك نحدده إلى حجم بالبايت.';
