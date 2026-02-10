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

$string['accountmatching'] = 'حساب المزامنة';
$string['accountmatching_desc'] = 'مزامنة بيانات SIF مع حسابات موودل الداخلية';
$string['activedirectoryimport'] = 'استيراد الدليل النشط';
$string['autocreate'] = 'إنشاء وصيانة تلقائي';
$string['autocreate_desc'] = 'حدد العناصر التي تريد أن يقوم ZiLink بإنشائها وصيانتها.';
$string['categoryandcoursestructure'] = 'إنشاء بنية الفئة';
$string['categoryandcoursestructure_desc'] = 'يرجى تحديد ما تريد زيلينك لإدارة';
$string['cohorts'] = 'أكوورتس';
$string['configuration'] = 'التكوين';
$string['courses_class'] = 'دورة لكل فئة لكل موضوع.';
$string['courses_subject'] = 'دورة في السنة لكل موضوع.';
$string['coursetemplate'] = 'قالب الدورة التدريبية';
$string['coursetemplate_desc'] = 'يرجى اختيار مقرر قالب. سوف يقوم ZiLink بإنشاء أي دورة من هذا القالب';
$string['enrol_zilink_account_synchronisation'] = 'مزامنة الحساب';
$string['enrol_zilink_account_synchronisation_desc'] = 'تمكين استخدام ZiLink لمطابقة سجلات نظام المعلومات الإدارية لحسابات مستخدمي Moodle. في حالة حدوث تطابق ، سيتم تحديث زيلينك حساب موودل مع ZiLink\'s معرف فريد';
$string['enrol_zilink_course_sorting'] = 'فرز المقررات الدراسية';
$string['enrol_zilink_course_sorting_desc'] = 'تعطيل لإيقاف زيلينك فرز الفئات والدورات';
$string['errornocategoriesfound'] = 'لم يتم العثور على فئات للفرز';
$string['errornorootcategory'] = 'لم يتم تعريف فئة الجذر';
$string['errornotemplatecourse'] = 'لم يتم العثور على مقرر قالب';
$string['guardians'] = 'الأوصياء';
$string['manualmatching'] = 'مطابقة يدوية';
$string['matchedaccounts'] = 'حسابات مطابقة';
$string['nosyncrequired'] = 'لا توجد حسابات تتطلب التزامن';
$string['notemplates'] = 'لا توجد قوالب متوفرة';
$string['pluginname'] = 'ZiLink - تسجيل المعلمين';
$string['pluginname_desc'] = 'ZiLink تلقائيا تسجيل المستخدمين في الدورات استنادا إلى المعلومات التي عقدت في نظام المعلومات الإدارية الخاص بك.';
$string['rootcategory'] = 'فئة الجذر';
$string['rootcategory_desc'] = 'يرجى تحديد فئة الجذر التي ZiLink مع إنشاء جميع الفئات الجديدة في';
$string['showimportfile'] = 'إظهار ملف الاستيراد';
$string['staff'] = 'طاقم العمل';
$string['stucture_categories_level_0'] = 'لا شيء';
$string['stucture_categories_level_1'] = 'موضوع';
$string['stucture_categories_level_1_and_cohorts'] = 'إنشاء فئات (الموضوع) وفئات';
$string['stucture_categories_level_1_courses_and_cohorts'] = 'إنشاء فئات (الموضوع) ، الدورات والأجانب';
$string['stucture_categories_level_2'] = 'الموضوع/السنة';
$string['stucture_categories_level_2_and_cohorts'] = 'إنشاء فئات (الموضوع ، السنة) والفئات';
$string['stucture_categories_level_2_courses_and_cohorts'] = 'إنشاء فئات (الموضوع ، السنة) ، الدورات والأجانب';
$string['stucture_categories_level_3'] = 'الموضوع/السنة/الفصول الدراسية';
$string['stucture_categories_level_3_and_cohorts'] = 'إنشاء فئات (الموضوع ، السنة ، الفصول) والفئات';
$string['stucture_categories_level_3_courses_and_cohorts'] = 'إنشاء فئات (الموضوع ، السنة ، الفصول) ، الدورات والأجانب';
$string['stucture_cohorts'] = 'مجموعات فقط';
$string['syncaccounts'] = 'مزامنة الحسابات';
$string['unmatchedaccounts'] = 'حسابات غير متطابقة';
$string['zilinkaccountsync'] = 'مزامنة حساب ZiLink';
$string['zilinkaccountsync_desc'] = 'الأسماء المدرجة تحت علامة التبويب \'Unmatched Accounts\' هي سجلات وجدت في نظام المعلومات الإدارية الخاص بك مع عدم مطابقة حساب المستخدم موودل. إذا كان هناك تطابق أو تطابقات متعددة ، تتوفر خيارات لربط سجل MIS الصحيح بحساب مستخدم Moodle الصحيح.';
$string['zilink:enrol'] = 'زيلينك إنرول';

// Text not changed
