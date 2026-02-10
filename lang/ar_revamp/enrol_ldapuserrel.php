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

$string['bind_dn'] = 'إذا كنت ترغب في استخدام مستخدم ربط للبحث عن المستخدمين ، حدده هنا. سوميتينغ مثل \'cn = لدابوسير ، أوو = العامة ، س = أورغ \\';
$string['bind_dn_key'] = 'ربط اسم المستخدم المميز';
$string['bind_pw'] = 'كلمة مرور لمستخدم الربط';
$string['bind_pw_key'] = 'كلمة السر';
$string['bind_settings'] = 'إعدادات الربط';
$string['filter'] = 'مرشح LDAP المستخدمة للبحث الموجهين. عادة \' (objectclass = *) \' أو (objectclass = posixGroup) \\';
$string['filter_key'] = 'مرشح LDAP';
$string['host_url'] = 'حدد مضيف لداب في شكل ورل مثل \'ldap: // ldap.myorg.com / \' أو: // ldap.myorg.com / \\';
$string['host_url_key'] = 'عنوان URL للمضيف';
$string['idnumber_attribute'] = 'اسم الحقل في LDAP الذي يمثل المعرف الفريد للمعلم.';
$string['idnumber_attribute_key'] = 'المعرّف الفريد للمرشدين في LDAP';
$string['ldap_encoding'] = 'حدد الترميز المستخدم من قبل خادم LDAP. على الأرجح utf-8 ، يستخدم MS AD v2 ترميز النظام الأساسي الافتراضي مثل cp1252 ، cp1250 ، إلخ.';
$string['ldap_encoding_key'] = 'ترميز LDAP';
$string['localobjectuserfield'] = 'حقل المستخدم في موودل للمينتي';
$string['localobjectuserfield_desc'] = 'اسم الحقل في جدول المستخدم Moodle الذي يستخدم لتحديد mentee';
$string['localsubjectuserfield'] = 'حقل المستخدم في موودل للمعلم';
$string['localsubjectuserfield_desc'] = 'اسم الحقل في جدول المستخدم Moodle الذي يتم استخدامه لتحديد المعلم';
$string['pluginname'] = 'تعيين دور المستخدم LDAP';
$string['pluginname_desc'] = 'يمكنك استخدام LDAP للتحكم في دور معلمك. يفترض أن LDAP يحتوي على حقل يحتوي على اسم مستخدم mentee في إدخال المعلم على الأقل. تتم مقارنة هذه مع الحقول التي تختارها في جداول المستخدمين المحليين.';
$string['remote_fields_mapping'] = 'تعيين الحقل البعيد LDAP';
$string['role_mapping'] = '<p>لكل دور تريد تعيينه من LDAP ، تحتاج إلى تحديد قائمة السياقات حيث يوجد الموجهون. منفصلة سياقات مختلفة مع \' ؛ \'. </p><p>تحتاج أيضًا إلى تحديد السمة التي يستخدمها خادم LDAP للاحتفاظ بقائمة mentees. </p>';
$string['role_mapping_key'] = 'تعيين الأدوار من LDAP';
$string['roles'] = 'تعيين الأدوار';
$string['search_sub'] = 'بحث دور المستخدم من السياقات الفرعية';
$string['search_sub_key'] = 'بحث السياقات الفرعية';
$string['server_settings'] = 'إعدادات خادم LDAP';
$string['user_type'] = 'إذا كانت عضوية المجموعة تحتوي على أسماء مميزة ، حدد كيفية تخزين المستخدمين في LDAP';
$string['user_type_key'] = 'نوع المستخدم';
$string['version'] = 'إصدار بروتوكول LDAP الذي يستخدمه الخادم';
$string['version_key'] = 'الإصدار';

// Text not changed
