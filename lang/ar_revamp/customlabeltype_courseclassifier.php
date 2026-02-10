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

$string['classifierrow'] = '<tr valign="top"> <td class="custombox-param courseclassifier" width="30%"> {$a->label}: </td> <td class="custombox-value courseclassifier"> {$a->values} </td> </tr>';
$string['configtypename'] = 'تمكين فئة المقررات الدراسية من النوع الفرعي';
$string['courseclassifier'] = 'تصنيف المقررات الدراسية';
$string['courseclassifier:addinstance'] = 'يمكن إضافة مثيل';
$string['courseclassifier:view'] = 'يمكن عرض المحتوى';
$string['family'] = 'خاص';
$string['fonction'] = 'وظيفة';
$string['level0'] = 'مستوى التصنيف 1';
$string['level1'] = 'مستوى التصنيف 2';
$string['level2'] = 'مستوى التصنيف 3';
$string['people'] = 'شعب';
$string['pluginname'] = 'عنصر الدورة: مصنف الدورة';
$string['showpeople'] = 'إظهار محدد الجمهور';
$string['status'] = 'حالة الدورة';
$string['tablecaption'] = 'تسمية توضيحية للجدول';
$string['template'] = '</th> </tr> <table class="custombox-courseclassifier"> <tr valign="top"> <th class="custombox-title courseclassifier" colspan="2"> < %%tablecaption%% > <tr valign="top"> <td class="custombox-param courseclassifier" width="30%"> التصنيف المستوى 1: </td> <td class="custombox-value courseclassifier"> < %%level0%% > </td> </tr> </td> </tr> <% if%% uselevels > = 2 ٪ ٪ ٪ > <tr valign="top"> <td class="custombox-param courseclassifier" width="30%"> التصنيف المستوى 2: </td> <td class="custombox-value courseclassifier"> < %%level1%% > <% endif% > <% if%% uselevels > = 3 ٪ ٪ ٪ > < tr valign = “top” > <td class="custombox-param courseclassifier" width="30%"> مستوى التصنيف 3: </td> </td> </tr> </table> <td class="custombox-value courseclassifier"> < %%level2%% > <% endif% > <% if %%classifiers%%% > <table class="custombox-courseclassifier other"> <tr valign="top"> < th </th> </tr> </table> < %%classifierrows%% > <% endif% >class = “custombox-title courseclassifier” colspan = "2" > معلومات تصنيف أخرى';
$string['typename'] = 'تصنيف المقررات الدراسية';
$string['uselevels'] = 'مستويات الاستخدام';
