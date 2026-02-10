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

$string['connectionerror'] = 'خادم Solr المحدد غير متوفر أو الفهرس المحدد غير موجود';
$string['connectionsettings'] = 'إعدادات الاتصال';
$string['errorcreatingschema'] = 'خطأ في إنشاء مخطط سولر: {$a}';
$string['errorvalidatingschema'] = 'خطأ في التحقق من صحة مخطط سولر: الحقل {$a->fieldname} غير موجود. يرجى <a href="{$a->setupurl}">اتباع هذا الرابط</a> لإعداد الحقول المطلوبة.';
$string['extensionerror'] = 'لم يتم تثبيت ملحق PHP Apache Solr. الرجاء التحقق من الوثائق.';
$string['fileindexing'] = 'تمكين فهرسة الملفات';
$string['fileindexing_help'] = 'إذا كان تثبيت Solr الخاص بك يدعم ذلك ، تسمح هذه الميزة Moodle بإرسال الملفات ليتم فهرستها. <br/> ستحتاج إلى إعادة فهرسة جميع محتويات الموقع بعد تمكين هذا الخيار لجميع الملفات المراد إضافتها.';
$string['fileindexsettings'] = 'إعدادات فهرسة الملفات';
$string['maxindexfilekb'] = 'الحد الأقصى لحجم الملف إلى الفهرس (kB)';
$string['maxindexfilekb_help'] = 'لن يتم تضمين ملفات أكبر من هذا العدد من كيلوبايت في فهرسة البحث. إذا تم تعيينها إلى الصفر ، سيتم فهرسة الملفات من أي حجم.';
$string['minimumsolr4'] = 'سولر 4.0 هو الحد الأدنى للإصدار المطلوب لمودل';
$string['missingconfig'] = 'لم يتم تكوين خادم Apache Solr الخاص بك بعد في Moodle.';
$string['multivaluedfield'] = 'قام الحقل “{$a}” بإرجاع مصفوفة بدلاً من العددية. يرجى حذف الفهرس الحالي ، وإنشاء واحد جديد وتشغيل setup_schema.php قبل فهرسة البيانات في سولر.';
$string['nodatafromserver'] = 'لا توجد بيانات من الملقم';
$string['pluginname'] = 'سولر';
$string['privacy:metadata'] = 'هذا البرنامج المساعد يرسل البيانات خارجيا إلى محرك بحث سولر مرتبط ، فإنه لا تخزين البيانات محليا.';
$string['privacy:metadata:data'] = 'البيانات الشخصية التي تم تمريرها من النظام الفرعي للبحث.';
$string['schemafieldautocreated'] = 'الحقل “{$a}” موجود بالفعل في مخطط سولر. ربما نسيت تشغيل هذا البرنامج النصي قبل فهرسة البيانات والحقول تم إنشاؤها تلقائيًا بواسطة Solr. يرجى حذف الفهرس الحالي ، وإنشاء واحد جديد وتشغيل setup_schema.php مرة أخرى قبل فهرسة البيانات في سولر.';
$string['schemasetupfromsolr5'] = 'إصدار خادم سولر الخاص بك هو أقل من 5.0. يمكن لهذا البرنامج النصي تعيين المخطط الخاص بك فقط إذا كان إصدار سولر 5.0 أو أعلى. تحتاج إلى تعيين الحقول يدويا في المخطط الخاص بك وفقا ل \\ search_solr \\ المستند:: get_default_fields_التعريف ().';
$string['searchinfo'] = 'البحث عن الاستعلامات';
$string['searchinfo_help'] = 'يمكن تحديد الحقل المراد البحث فيه عن طريق بادئة استعلام البحث بـ \'title: \' ، أو: + + + + + + + + + + + + + + + + + + + + + + + + تستيستيستيسترانسلاتيكوتيكوم إنترو: \'. على سبيل المثال ، سيؤدي البحث عن \'title: news\' إلى إرجاع النتائج مع الكلمة + + @testthistranslatequote .com في العنوان. يمكن استخدام المشغلات المنطقية (\'ANDRPHTQ @testthistranslatequote .com ، \'ORRPHTQ @testthistranslatequote .com ، و "" “@testthistranslatequote .com”) لدمج الكلمات الرئيسية أو استبعادها. أحرف البدل (\' * \' أو \') لتمثيل الأحرف في استعلام البحث.';
$string['setupok'] = 'المخطط جاهز للاستخدام.';
$string['solrauthpassword'] = 'كلمة مرور مصادقة HTTP';
$string['solrauthuser'] = 'اسم مستخدم مصادقة HTTP';
$string['solrhttpconnectionport'] = 'ميناء';
$string['solrhttpconnectiontimeout'] = 'المهلة';
$string['solrhttpconnectiontimeout_desc'] = 'مهلة اتصال HTTP هي الحد الأقصى للوقت بالثواني المسموح به لعملية نقل بيانات HTTP.';
$string['solrindexname'] = 'اسم الفهرس';
$string['solrinfo'] = 'سولر';
$string['solrnotselected'] = 'محرك سولر ليس محرك البحث تكوين';
$string['solrsecuremode'] = 'الوضع الآمن';
$string['solrserverhostname'] = 'اسم المضيف';
$string['solrserverhostname_desc'] = 'اسم المجال لخادم سولر.';
$string['solrsetting'] = 'إعدادات سولر';
$string['solrsslcainfo'] = 'اسم شهادات المرجع المصدق SSL';
$string['solrsslcainfo_desc'] = 'اسم الملف الذي يحمل شهادة CA واحدة أو أكثر للتحقق من النظير مع';
$string['solrsslcapath'] = 'مسار شهادات المرجع المصدق SSL';
$string['solrsslcapath_desc'] = 'مسار الدليل يحمل شهادات CA متعددة للتحقق من النظير مع';
$string['solrsslcert'] = 'شهادة SSL';
$string['solrsslcert_desc'] = 'اسم الملف إلى شهادة خاصة منسقة PEM';
$string['solrsslkey'] = 'مفتاح SSL';
$string['solrsslkey_desc'] = 'اسم الملف إلى مفتاح خاص منسق PEM';
$string['solrsslkeypassword'] = 'كلمة مرور مفتاح SSL';
$string['solrsslkeypassword_desc'] = 'كلمة المرور لملف المفتاح الخاص بتنسيق PEM';
