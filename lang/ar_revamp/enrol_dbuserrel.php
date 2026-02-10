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

$string['dbencoding'] = 'ترميز قاعدة البيانات';
$string['dbhost'] = 'اسم IP للملقم أو رقمه';
$string['dbhost_desc'] = 'اكتب عنوان IP لملقم قاعدة البيانات أو اسم المضيف';
$string['dbname'] = 'اسم قاعدة البيانات';
$string['dbpass'] = 'كلمة مرور الخادم';
$string['dbtable'] = 'جدول قاعدة البيانات';
$string['dbtype'] = 'نوع قاعدة البيانات';
$string['dbtype_desc'] = 'ADOdb اسم برنامج تشغيل قاعدة البيانات ، نوع محرك قاعدة البيانات الخارجية.';
$string['dbuser'] = 'مستخدم الخادم';
$string['description'] = 'يمكنك استخدام قاعدة بيانات خارجية (من أي نوع تقريبًا) للتحكم في علاقاتك بين المستخدمين. يفترض أن قاعدة البيانات الخارجية الخاصة بك تحتوي على حقل يحتوي على اثنين من معرفات المستخدم ، ومعرف الدور. تتم مقارنة هذه مع الحقول التي تختارها في جداول المستخدم والدور المحلي';
$string['enrolname'] = 'قاعدة بيانات خارجية (علاقات المستخدم)';
$string['localobjectuserfield'] = 'حقل الكائن المحلي';
$string['localobjectuserfield_desc'] = 'اسم الحقل في جدول المستخدم الذي نستخدمه لمطابقة الإدخالات في قاعدة البيانات البعيدة (على سبيل المثال idnumber). لتعيين دور <i>الكائن</i>';
$string['localrolefield'] = 'ميدان الدور المحلي';
$string['localrolefield_desc'] = 'اسم الحقل في جدول الأدوار التي نستخدمها لمطابقة الإدخالات في قاعدة البيانات البعيدة (مثل الاسم القصير).';
$string['localsubjectuserfield'] = 'حقل الموضوع المحلي';
$string['localsubjectuserfield_desc'] = 'اسم الحقل في جدول المستخدم الذي نستخدمه لمطابقة الإدخالات في قاعدة البيانات البعيدة (مثل idnumber). لتعيين دور <i>الموضوع</i>';
$string['pluginname'] = 'تعيين دور مستخدم DB';
$string['pluginname_desc'] = 'يمكنك استخدام قاعدة بيانات خارجية (من أي نوع تقريبًا) للتحكم في دور معلمك. من المفترض أن تحتوي قاعدة البيانات الخارجية الخاصة بك على حقل يحتوي على اسم مستخدم طالب ، ودور موجه ، وحقل يحتوي على اسم مستخدم موجه. تتم مقارنة هذه مع الحقول التي تختارها في دور محلي وجداول المستخدم.';
$string['remoteenroltable'] = 'جدول تسجيل المستخدم البعيد';
$string['remoteenroltable_desc'] = 'حدد اسم الجدول الذي يحتوي على قائمة بتسجيلات المستخدمين. فارغة تعني عدم مزامنة تسجيل المستخدم.';
$string['remote_fields_mapping'] = 'تعيين حقل قاعدة البيانات';
$string['remoteobjectuserfield'] = 'حقل الكائن البعيد';
$string['remoteobjectuserfield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول المستخدم لتعيين دور <i>الكائن</i>';
$string['remoterolefield'] = 'حقل الدور البعيد';
$string['remoterolefield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول الأدوار.';
$string['remotesubjectuserfield'] = 'حقل الهدف البعيد';
$string['remotesubjectuserfield_desc'] = 'اسم الحقل في الجدول البعيد الذي نستخدمه لمطابقة الإدخالات في جدول المستخدم لتعيين دور <i>الموضوع</i>';
$string['server_settings'] = 'إعدادات خادم قاعدة البيانات الخارجية';
$string['settingsheaderdb'] = 'اتصال قاعدة بيانات خارجية';
$string['useauthdb'] = 'أوثيدب...';
$string['useauthdb_desc'] = 'استخدم نفس الإعدادات للاتصال بقاعدة البيانات كما يستخدم المكون الإضافي لمصادقة قاعدة البيانات (سيظل عليك تحديد اسم الجدول)';
$string['useenroldatabase'] = 'نفس اتصال قاعدة البيانات ؟';
$string['useenroldatabase_desc'] = 'استخدم نفس الإعدادات للاتصال بقاعدة البيانات التي يستخدمها البرنامج المساعد لتسجيل قاعدة البيانات (سيظل عليك تحديد اسم الجدول)';
