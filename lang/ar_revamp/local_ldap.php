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

$string['attributesynctask'] = 'مزامنة مجموعات من سمات LDAP';
$string['cohort_synching_ldap_attribute_attribute'] = 'اسم السمة للبحث';
$string['cohort_synching_ldap_attribute_attribute_desc'] = 'اضبط على سمة LDAP user\'s للبحث عن (حالة الاحترام)';
$string['cohort_synching_ldap_attribute_autocreate_cohorts'] = 'إنشاء مجموعات مفقودة تلقائياً';
$string['cohort_synching_ldap_attribute_autocreate_cohorts_desc'] = 'إذا تم تحديده سيؤدي إلى إنشاء مجموعات مفقودة تلقائيًا';
$string['cohort_synching_ldap_attribute_idnumbers'] = 'مجموعات الهدف أرقام الأرقام';
$string['cohort_synching_ldap_attribute_idnumbers_desc'] = 'قائمة مفصولة بفواصل من أرقام تعريف الأتراب المستهدفة ؛ إذا فقدت جميع القيم المميزة للسمة سوف تنتج مجموعة متزامنة';
$string['cohort_synching_ldap_attribute_objectclass'] = 'فئة المستخدم';
$string['cohort_synching_ldap_attribute_objectclass_desc'] = 'استخدام لتجاوز القيمة الافتراضية الموروثة من LDAP أو CAS المصادقة المساعد (حالة الاحترام)';
$string['cohort_synching_ldap_groups_autocreate_cohorts'] = 'إنشاء مجموعات مفقودة تلقائياً';
$string['cohort_synching_ldap_groups_autocreate_cohorts_desc'] = 'إذا تم تحديده سيؤدي إلى إنشاء مجموعات مفقودة تلقائيًا';
$string['cohort_synchronized_with_attribute'] = 'تزامن الفوج مع سمة لداب {$a}';
$string['cohort_synchronized_with_group'] = 'يتزامن الفوج مع مجموعة لداب {$a}';
$string['group_attribute'] = 'سمة المجموعة';
$string['group_attribute_desc'] = 'تسمية سمة مجموعات LDAP الخاصة بك ، عادة cn';
$string['group_class'] = 'فئة المجموعة';
$string['group_class_desc'] = 'تعيين إذا كانت مجموعاتك من فئة أخرى مثل المجموعة ، groupOfNames...';
$string['groupsynctask'] = 'مزامنة المجموعات من مجموعات LDAP';
$string['pluginname'] = 'البرامج النصية مزامنة LDAP';
$string['privacy:metadata'] = 'لا تقوم البرامج النصية لمزامنة LDAP بتخزين أية بيانات.';
$string['process_nested_groups'] = 'معالجة المجموعات المتداخلة';
$string['process_nested_groups_desc'] = 'إذا تم تحديدها ، سيتم معالجة مجموعات LDAP المضمنة في المجموعات';
$string['real_user_attribute'] = 'فئة المستخدم الحقيقي';
$string['real_user_attribute_desc'] = 'استخدم إذا كان user_attribute في حالة مختلطة في LDAP (sAMAccountName) ، ولكن ليس في إعدادات Moodle\'s CAS/LDAP';
$string['synccohortattribute'] = 'مزامنة Moodle\'s cohorts مع سمة لداب';
$string['synccohortgroup'] = 'مزامنة Moodle\'s مجموعات مع مجموعات لداب';

// Text not changed
$string['synccohortattribute_info'] = '';  // Not Translated
$string['synccohortgroup_info'] = '';  // Not Translated
