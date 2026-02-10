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

$string['bufferwrites'] = 'يكتب المخزن المؤقت';
$string['bufferwrites_help'] = 'تمكين الإدخال/الإخراج المخزن مؤقتاً أو تعطيله. يؤدي تمكين الإدخال/الإخراج المخزن المؤقت إلى “المخزن المؤقت” أوامر التخزين بدلاً من إرسالها. يؤدي أي إجراء يقوم باسترداد البيانات إلى إرسال هذا المخزن المؤقت إلى الاتصال البعيد. سيؤدي إنهاء الاتصال أو إغلاق الاتصال أيضًا إلى دفع البيانات المخزنة مؤقتًا إلى الاتصال البعيد.';
$string['hash'] = 'طريقة التجزئة';
$string['hash_crc'] = 'سي دي سي';
$string['hash_default'] = 'افتراضي (واحد في المرة الواحدة)';
$string['hash_fnv1_32'] = 'FNV1_32';
$string['hash_fnv1_64'] = 'FNV1_64';
$string['hash_fnv1a_32'] = 'FNV1A_32';
$string['hash_fnv1a_64'] = 'FNV1A_64';
$string['hash_help'] = 'يحدد خوارزمية التجزئة المستخدمة لمفاتيح العنصر. كل خوارزمية التجزئة لها مزاياها وعيوبها. الذهاب مع الافتراضي إذا كنت don\'t تعرف أو don\'t الرعاية.';
$string['hash_hsieh'] = 'هسيه';
$string['hash_md5'] = 'MD5';
$string['hash_murmur'] = 'مورمور';
$string['pluginname'] = 'ممكاشيد';
$string['prefix'] = 'مفتاح البادئة';
$string['prefix_help'] = 'يمكن استخدام هذا لإنشاء “مجال” لمفاتيح العنصر الخاص بك مما يسمح لك بإنشاء مخازن memcached متعددة على تثبيت memcached واحد. لا يمكن أن يكون أطول من 16 حرفًا لضمان عدم مواجهة مشكلات طول المفتاح.';
$string['serialiser_igbinary'] = 'المتسلسل (إيغثنائي).';
$string['serialiser_json'] = 'مُسلِل JSON.';
$string['serialiser_php'] = 'التسلسل PHP الافتراضي.';
$string['servers'] = 'الخوادم';
$string['servers_help'] = 'يقوم هذا بتعيين الخوادم التي يجب استخدامها بواسطة هذا المحول memcached. يجب تعريف الخوادم واحدة لكل سطر وتتكون من عنوان الخادم واختياريا منفذ والوزن. إذا لم يتم توفير منفذ ثم يتم استخدام المنفذ الافتراضي (11211). على سبيل المثال: <pre> server.url.com ipaddress: منفذ سيرفيرنام: المنفذ: الوزن </pre>';
$string['testservers'] = 'اختبار الخوادم';
$string['testservers_desc'] = 'يتم استخدام خوادم الاختبار لاختبارات الوحدة واختبارات الأداء. فمن اختياري تماما لإعداد خوادم الاختبار. يجب تعريف الخوادم واحدة لكل سطر وتتكون من عنوان الخادم واختياريا منفذ والوزن. إذا لم يتم توفير منفذ ثم يتم استخدام المنفذ الافتراضي (11211).';
$string['usecompression'] = 'استخدام الضغط';
$string['usecompression_help'] = 'تمكين ضغط الحمولة أو تعطيله. عند تمكين ، سيتم ضغط قيم العنصر أطول من عتبة معينة (حاليا 100 بايت) أثناء التخزين وإلغاء الضغط أثناء الاسترجاع بشفافية.';
$string['useserialiser'] = 'استخدام المسلسل';
$string['useserialiser_help'] = 'يحدد المتسلسل لاستخدامه لتسلسل القيم غير العددية. المسلسلات الصالحة هي Memcached:: SERIALIZER_PHP أو Memcached:: SERIALIZER_IGBINARY. يتم دعم هذا الأخير فقط عندما يتم تكوين memcached مع خيار — enable-memcached-igbinary ويتم تحميل ملحق igbinary.';
