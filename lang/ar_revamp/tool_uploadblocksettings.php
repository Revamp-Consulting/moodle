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

$string['blockadded'] = '{$a->line} {$a->linenum} [1]: كتلة "" "“أضيفت إلى دورة” {$a->coursename} "({$a->courseid}).';
$string['blockadderror'] = '{$a->line} {$a->linenum} [و]: خطأ: كتلة \'و "" “(، لم يتم إضافة إلى الدورة” {$a->coursename} "({$a->courseid}). {$a->skipped}.';
$string['blockalreadyadded'] = '{$a->line} {$a->linenum} [1]: كتلة \'و "" “تم إضافة بالفعل إلى دورة” {$a->coursename} "({$a->courseid}). {$a->skipped}.';
$string['blockdeleted'] = '{$a->line} {$a->linenum} [1]: تم حذف كتلة \'من دورة\' {$a->coursename} \'({$a->courseid}).';
$string['blockdoesntexist'] = '{$a->line} {$a->linenum} [1]: كتلة "" "“(+ +) لم تضاف إلى الدورة” {$a->coursename} "({$a->courseid}). {$a->skipped}.';
$string['blockinstancenotfound'] = '{$a->line} {$a->linenum} [1]: تحذير: كتلة "" "“(” "“لم يتم العثور عليها في الدورة” {$a->coursename} "({$a->courseid}).';
$string['blockmoved'] = '{$a->line} {$a->linenum} [و]: كتلة \'و "" “؛ في الدورة” {$a->coursename} "({$a->courseid}) انتقل.';
$string['blocknotinstalled'] = '{$a->line} {$a->linenum} [2]: لم يتم تثبيت الحظر (1). {$a->skipped}.';
$string['courseblocksreset'] = '{$a->line} {$a->linenum} [و]: دورة “و” كتل إعادة تعيين.';
$string['coursenotfound'] = '{$a->line} {$a->linenum} [1]: لم يتم العثور على دورة "" ". {$a->skipped}.';
$string['csvcomment'] = '{$a->line} {$a->linenum} [تعليق]:';
$string['csvfile'] = '';
$string['csvfile_help'] = 'يجب أن يكون تنسيق ملف CSV كما يلي: * الخطوط التي تبدأ بـ # أو ؛ الحرف هي تعليقات ، وتخطي. * يحتوي كل سطر من الملف على سجل واحد. * كل سجل عبارة عن سلسلة من البيانات بترتيب ثابت مفصولة بفواصل. * الحقول المطلوبة هي العملية ، اسم قصير بالطبع ، كتلة ، منطقة ، وزن. * العمليات المسموح بها هي إضافة, ديل (ete), الدقة (et), upd (أكل). * المناطق المسموح بها هي الجانب قبل و الجانب آخر. * الأوزان المسموح بها هي -10 إلى 10 (0 محايد)';
$string['fieldscannotbeblank'] = '{$a->line} {$a->linenum} [و]: الحقول لا يمكن أن تكون فارغة: كتلة (و) ، بالطبع ($أ- > كورسينام) ، المنطقة ($أ- > المنطقة) ، الوزن ($أ- > الوزن). {$a->skipped}.';
$string['heading'] = 'تحميل إعدادات كتلة الدورة من ملف CSV';
$string['operationnotvalid'] = '{$a->line} {$a->linenum} [2]: العملية غير صالحة للكتلة "" “(و” "). {$a->skipped}.';
$string['operationunknown'] = '{$a->line} {$a->linenum} [2]: عملية غير معروفة.';
$string['pluginname'] = 'تحميل إعدادات الكتلة';
$string['pluginname_help'] = 'تحميل إعدادات كتلة من ملف CSV لتعيين إعدادات كتلة لمجموعة من الدورات في عملية واحدة.';
$string['privacy:metadata'] = 'لا تقوم أداة إدارة إعدادات تحميل كتلة تخزين تخزين البيانات الشخصية.';
$string['regionnotvalid'] = '{$a->line} {$a->linenum} [1]: المنطقة "" "غير معروفة. {$a->skipped}.';
$string['toofewcols'] = '{$a->line} {$a->linenum} [2]: عدد قليل جدا من الأعمدة ، ويتوقع 5. {$a->skipped}.';
$string['toomanycols'] = '{$a->line} {$a->linenum} [2]: عدد كبير جدا من الأعمدة ، ويتوقع 5. {$a->skipped}.';
$string['weightnotvalid'] = '{$a->line} {$a->linenum} [2]: الوزن "" "غير صالح. {$a->skipped}.';
