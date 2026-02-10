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

$string['erroruniqueprefix'] = 'البادئة التي حددتها ليست فريدة. الرجاء اختيار بادئة فريدة.';
$string['maxttl'] = 'الحد الأقصى للتل (دقائق)';
$string['maxttl_help'] = 'يؤدي هذا إلى تعيين TTL كحد أقصى على كافة الإدخالات المخزنة في ذاكرة التخزين المؤقت. هذا يضمن أن العناصر الموجودة داخل ذاكرة التخزين المؤقت لا تحصل على قديمة. سيؤدي تعيين هذا إلى 0 إلى ضمان عدم تعيين TTL وستبقى العناصر في ذاكرة التخزين المؤقت حتى تتم إزالتها. يرجى ملاحظة أنه عند تعيين إلى 0 يمكننا التأكد من أن البيانات التي تم تعيينها إلى ذاكرة التخزين المؤقت متوفرة ومع ذلك كنت تواجه خطر أكبر من ملء ذاكرة التخزين المؤقت وتعاني من تدهور الأداء.';
$string['pluginname'] = 'ذاكرة التخزين المؤقت المشتركة XCache';
$string['prefix'] = 'بادئة';
$string['prefix_help'] = 'البادئة لاستخدامها لهذا المثيل. وهذا يسمح مثيلات متعددة من مخزن XCache أن توجد وئام ، يجب أن تكون فريدة من نوعها.';
