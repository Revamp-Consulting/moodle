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

$string['password'] = 'كلمة السر';
$string['password_help'] = 'يؤدي هذا إلى تعيين كلمة مرور خادم Redis.';
$string['pluginname'] = 'ريديس';
$string['prefix'] = 'بادئة المفتاح';
$string['prefix_help'] = 'يتم استخدام هذه البادئة لجميع أسماء المفاتيح على خادم Redis. * إذا كان لديك مثيل Moodle واحد فقط باستخدام هذا الخادم ، فيمكنك ترك هذه القيمة الافتراضية. * نظرًا لقيود طول المفتاح ، يُسمح بحد أقصى 5 أحرف.';
$string['prefixinvalid'] = 'بادئة غير صالحة. يمكنك فقط استخدام a-z A-Z 0-9-_.';
$string['privacy:metadata:redis'] = 'يخزن المكون الإضافي لـ Redis cachestore البيانات لفترة وجيزة كجزء من وظيفة التخزين المؤقت الخاصة به. يتم تخزين هذه البيانات على خادم Redis حيث تتم إزالة البيانات بانتظام.';
$string['privacy:metadata:redis:data'] = 'البيانات المختلفة المخزنة في ذاكرة التخزين المؤقت';
$string['serializer_igbinary'] = 'المتسلسل (إيغثنائي).';
$string['serializer_php'] = 'التسلسل PHP الافتراضي.';
$string['server'] = 'خادم';
$string['server_help'] = 'يقوم هذا بتعيين اسم المضيف أو عنوان IP الخاص بخادم Redis لاستخدامه.';
$string['test_password'] = 'اختبار كلمة مرور الخادم';
$string['test_password_desc'] = 'اختبار Redis كلمة مرور الخادم.';
$string['test_serializer'] = 'سيرياليزر';
$string['test_serializer_desc'] = 'Serializer لاستخدامها للاختبار.';
$string['test_server'] = 'خادم الاختبار';
$string['test_server_desc'] = 'خادم Redis لاستخدامه للاختبار.';
$string['useserializer'] = 'استخدام المتسلسل';
$string['useserializer_help'] = 'يحدد المتسلسل لاستخدامه لإجراء تسلسل. المسلسلات الصالحة هي Redis:: SERIALIZER_PHP أو Redis:: SERIALIZER_IGBINARY. ويدعم هذا الأخير فقط عندما يتم تكوين phpredis مع خيار — enable-redis-igbinary ويتم تحميل ملحق igbinary.';
