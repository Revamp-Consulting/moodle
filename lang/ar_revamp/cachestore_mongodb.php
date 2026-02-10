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

$string['database'] = 'قاعدة البيانات';
$string['database_help'] = 'اسم قاعدة البيانات للاستفادة من.';
$string['extendedmode'] = 'استخدام المفاتيح الموسعة';
$string['extendedmode_help'] = 'إذا تم تمكين مجموعات المفاتيح الكاملة سيتم استخدامها عند العمل مع البرنامج المساعد. هذا isn\'t المستخدمة داخليا حتى الآن ولكن من شأنه أن يسمح لك بسهولة البحث والتحقيق في البرنامج المساعد MongoDB يدويا إذا اخترت ذلك. سيؤدي تشغيل هذا إلى إضافة حمل صغير ، لذا يجب أن يتم ذلك فقط إذا كنت بحاجة إليه.';
$string['password'] = 'كلمة السر';
$string['password_help'] = 'كلمة مرور المستخدم المستخدمة للاتصال.';
$string['pleaseupgrademongo'] = 'أنت تستخدم إصدارًا قديمًا من ملحق PHP Mongo (< 1.3). سيتم إسقاط الدعم للإصدارات القديمة من ملحق مونغو في المستقبل. يرجى النظر في الترقية.';
$string['pluginname'] = 'مونغودب';
$string['privacy:metadata:mongodb'] = 'يقوم البرنامج المساعد cachestore MongoDB بتخزين البيانات لفترة وجيزة كجزء من وظيفة التخزين المؤقت الخاصة به. يتم تخزين هذه البيانات على خادم MongoDB حيث تتم إزالة البيانات بانتظام.';
$string['privacy:metadata:mongodb:data'] = 'البيانات المختلفة المخزنة في ذاكرة التخزين المؤقت';
$string['replicaset'] = 'مجموعة النسخ المتماثلة';
$string['replicaset_help'] = 'اسم مجموعة النسخ المتماثلة للاتصال بها. إذا تم إعطاء هذا سيتم تحديد الرئيسي باستخدام الأمر قاعدة بيانات ismaster على البذور ، لذلك قد ينتهي برنامج التشغيل بالاتصال بخادم لم يتم إدراجه حتى.';
$string['server'] = 'خادم';
$string['server_help'] = 'هذه هي سلسلة الاتصال للخادم الذي تريد استخدامه. يمكن تحديد ملقمات متعددة باستخدام قائمة مفصولة بفواصل.';
$string['testserver'] = 'خادم الاختبار';
$string['testserver_desc'] = 'سلسلة الاتصال لملقم لاستخدامها للاختبار. إذا تم تحديد خادم اختبار ، فيمكن اختبار أداء MongoDB باستخدام صفحة أداء ذاكرة التخزين المؤقت في كتلة الإدارة. على سبيل المثال: مونغودب: / 127.0.0. 1:27017';
$string['username'] = 'اسم المستخدم';
$string['username_help'] = 'اسم المستخدم المستخدم المستخدم عند إجراء اتصال.';
$string['usesafe'] = 'استخدام آمن';
$string['usesafe_help'] = 'إذا تم تمكين الخيار usesafe سيتم استخدام أثناء إدراج ، والحصول على ، وإزالة العمليات. إذا حدد you\'ve مجموعة نسخة متماثلة ، فسيتم فرض ذلك على أي حال.';
$string['usesafevalue'] = 'استخدام قيمة آمنة';
$string['usesafevalue_help'] = 'يمكنك اختيار توفير قيمة محددة للاستخدام الآمن. وسيحدد هذا عدد الخوادم التي يجب أن تكتمل العمليات عليها قبل اعتبار أنها قد اكتملت.';
