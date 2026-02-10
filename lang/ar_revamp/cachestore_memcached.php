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
$string['clustered'] = 'تمكين الملقمات متفاوت المسافات';
$string['clusteredheader'] = 'تقسيم الخوادم';
$string['clustered_help'] = 'يتم استخدام هذا للسماح للقراءة واحدة ، مجموعة وظائف متعددة. حالة الاستخدام المقصود هي إنشاء مخزن محسن للتكوينات المتوازنة للحمل. سيجلب المتجر من خادم واحد (عادةً localhost) ، ولكن يتم تعيينه على العديد (جميع الخوادم في تجمع رصيد التحميل). بالنسبة لذاكرة التخزين المؤقت ذات القراءة العالية جدًا لتعيين النسب ، يوفر هذا قدرًا كبيرًا من النفقات العامة للشبكة. عند تمكين هذا الإعداد ، سيتم استخدام الخادم المذكور أعلاه للجلب.';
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
$string['isshared'] = 'ذاكرة التخزين المؤقت المشتركة';
$string['isshared_help'] = 'هل يتم استخدام خادم memcached الخاص بك أيضًا من قبل التطبيقات الأخرى ؟ إذا تمت مشاركة ذاكرة التخزين المؤقت بواسطة تطبيقات أخرى ، فسيتم حذف كل مفتاح بشكل فردي للتأكد من أن البيانات التي يملكها هذا التطبيق فقط يتم تطهيرها (ترك بيانات ذاكرة التخزين المؤقت للتطبيق الخارجية دون تغيير). يمكن أن يؤدي ذلك إلى انخفاض الأداء عند تطهير ذاكرة التخزين المؤقت ، اعتمادًا على تكوين الخادم الخاص بك. إذا كنت تقوم بتشغيل ذاكرة تخزين مؤقت مخصصة لهذا التطبيق ، فيمكن مسح ذاكرة التخزين المؤقت بالكامل بأمان دون أي خطر من تدمير بيانات ذاكرة التخزين المؤقت application\'s أخرى. يجب أن يؤدي ذلك إلى زيادة الأداء عند تطهير ذاكرة التخزين المؤقت.';
$string['pluginname'] = 'ممكاشيد';
$string['prefix'] = 'مفتاح البادئة';
$string['prefix_help'] = 'يمكن استخدام هذا لإنشاء “مجال” لمفاتيح العنصر الخاص بك مما يسمح لك بإنشاء مخازن memcached متعددة على تثبيت memcached واحد. لا يمكن أن يكون أطول من 16 حرفًا لضمان عدم مواجهة مشكلات طول المفتاح.';
$string['prefixinvalid'] = 'بادئة غير صالحة. يمكنك فقط استخدام a-z A-Z 0-9-_.';
$string['privacy:metadata:memcached'] = 'يخزن المكون الإضافي Memcached cachestore البيانات لفترة وجيزة كجزء من وظيفة التخزين المؤقت الخاصة به. يتم تخزين هذه البيانات على خادم Memcache حيث تتم إزالة البيانات بانتظام.';
$string['privacy:metadata:memcached:data'] = 'البيانات المختلفة المخزنة في ذاكرة التخزين المؤقت';
$string['serialiser_igbinary'] = 'المتسلسل (إيغثنائي).';
$string['serialiser_json'] = 'مُسلِل JSON.';
$string['serialiser_php'] = 'التسلسل PHP الافتراضي.';
$string['servers'] = 'الخوادم';
$string['serversclusterinvalid'] = 'مطلوب خادم واحد بالضبط عند تمكين التجميع.';
$string['servers_help'] = 'يقوم هذا بتعيين الخوادم التي يجب استخدامها بواسطة هذا المحول memcached. يجب تعريف الخوادم واحدة لكل سطر وتتكون من عنوان الخادم واختياريا منفذ والوزن. إذا لم يتم توفير منفذ ثم يتم استخدام المنفذ الافتراضي (11211). على سبيل المثال: <pre> server.url.com ipaddress: port servername: port: weight </pre> إذا تم تمكين * تمكين خوادم متفاوت المسافات * أدناه ، يجب أن يكون هناك خادم واحد فقط مدرج هنا. عادةً ما يكون هذا اسمًا يحل دائمًا إلى الجهاز المحلي ، مثل 127.0.0.1 أو localhost.';
$string['sessionhandlerconflict'] = 'تحذير: تم تكوين مثيل memcached ({$a}) لاستخدام نفس خادم memcached كجلسات عمل. تطهير جميع مخابئ سوف يؤدي إلى جلسات أيضا يجري تطهير.';
$string['setservers'] = 'تعيين الخوادم';
$string['setservers_help'] = 'هذه هي قائمة الخوادم التي سيتم تحديثها عند تعديل البيانات في ذاكرة التخزين المؤقت. عموما اسم مؤهل تماما من كل خادم في التجمع. يجب أن تتضمن * * الخادم المدرج في * الخوادم * أعلاه ، حتى لو كان ذلك بواسطة اسم مضيف مختلف. يجب تعريف الخوادم واحدة لكل سطر وتتكون من عنوان الخادم واختياريا منفذ. إذا لم يتم توفير منفذ ثم يتم استخدام المنفذ الافتراضي (11211). على سبيل المثال: <pre> عنوان ipaddress server.url.com: المنفذ </pre>';
$string['testservers'] = 'اختبار الخوادم';
$string['testservers_desc'] = 'سلسلة اتصال واحدة أو أكثر للخوادم memcached لاختبار ضدها. إذا تم تحديد خادم اختبار ، يمكن اختبار أداء memcached باستخدام صفحة أداء ذاكرة التخزين المؤقت في كتلة الإدارة. على سبيل المثال: 127.0.0. 1:11211';
$string['upgrade200recommended'] = 'نوصي بترقية ملحق PHP Memcached الخاص بك إلى الإصدار 2.0.0 أو أكبر. إصدار تمديد PHP Memcached الذي تستخدمه حاليا لا يوفر وظيفة يستخدم مودل لضمان ذاكرة التخزين المؤقت رمل. حتى تقوم بالترقية نوصي بعدم تكوين أي تطبيقات أخرى لاستخدام نفس خوادم Memcached كما تم تكوين Moodle لاستخدامها.';
$string['usecompression'] = 'استخدام الضغط';
$string['usecompression_help'] = 'تمكين ضغط الحمولة أو تعطيله. عند تمكين ، سيتم ضغط قيم العنصر أطول من عتبة معينة (حاليا 100 بايت) أثناء التخزين وإلغاء الضغط أثناء الاسترجاع بشفافية.';
$string['useserialiser'] = 'استخدام المسلسل';
$string['useserialiser_help'] = 'يحدد المتسلسل لاستخدامه لتسلسل القيم غير العددية. المسلسلات الصالحة هي Memcached:: SERIALIZER_PHP أو Memcached:: SERIALIZER_IGBINARY. يتم دعم هذا الأخير فقط عندما يتم تكوين memcached مع خيار — enable-memcached-igbinary ويتم تحميل ملحق igbinary.';
