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

$string['autocreate'] = 'إنشاء دليل تلقائي';
$string['autocreate_help'] = 'إذا تم تمكين الدليل المحدد في المسار سيتم إنشاؤه تلقائيا إذا لم يكن موجودا بالفعل.';
$string['path'] = 'مسار ذاكرة التخزين المؤقت';
$string['path_help'] = 'الدليل الذي يجب استخدامه لتخزين الملفات لمخزن ذاكرة التخزين المؤقت هذا. إذا تركت فارغًا (افتراضيًا) فسيتم إنشاء دليل تلقائيًا في دليل moodledata. يمكن استخدام هذا للإشارة إلى مخزن ملفات نحو دليل على محرك أقراص أفضل أداء (مثل واحد في الذاكرة).';
$string['pluginname'] = 'ذاكرة التخزين المؤقت للملف';
$string['prescan'] = 'دليل بريكان';
$string['prescan_help'] = 'إذا تم تمكين يتم مسح الدليل عند استخدام ذاكرة التخزين المؤقت لأول مرة ويتم فحص طلبات الملفات لأول مرة مقابل بيانات المسح الضوئي. هذا يمكن أن يساعد إذا كان لديك نظام ملفات بطيء وتجد أن عمليات الملفات تسبب لك رقبة زجاجة.';
$string['privacy:metadata'] = 'يخزن البرنامج المساعد cachestore ذاكرة التخزين المؤقت البيانات لفترة وجيزة كجزء من وظيفة التخزين المؤقت ولكن يتم مسح هذه البيانات بانتظام.';
$string['singledirectory'] = 'مخزن دليل واحد';
$string['singledirectory_help'] = 'إذا تم تمكين الملفات (العناصر المخزنة مؤقتًا) سيتم تخزينها في دليل واحد بدلاً من تقسيمها إلى أدلة متعددة. <br /> سيؤدي تمكين ذلك إلى تسريع تفاعلات الملفات ولكن يأتي على حساب زيادة خطر ضرب قيود نظام الملفات. من<br /> المستحسن تشغيل هذا فقط إذا كان ما يلي صحيحًا:<br /> - إذا كنت تعرف أن عدد العناصر في ذاكرة التخزين المؤقت سيكون صغيرًا بما فيه الكفاية بحيث يتسبب won\'t في مشكلات في نظام الملفات الذي تقوم بتشغيله. <br /> - البيانات التي يتم تخزينها مؤقتا ليست مكلفة لتوليد. إذا كان الالتصاق مع الافتراضي قد لا يزال الخيار الأفضل لأنه يقلل من فرصة حدوث مشكلات.';
