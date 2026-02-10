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

$string['cohortnotfound'] = '{$a->line} {$a->linenum} [1]: لم يتم العثور على الفوج "". {$a->skipped}.';
$string['csvcomment'] = '{$a->line} {$a->linenum} [تعليق]:';
$string['csvfile_help'] = 'يجب أن يكون تنسيق ملف CSV كما يلي: * الأسطر التي تبدأ بـ # أو ؛ الحرف عبارة عن تعليقات ، وتخطي. * يحتوي كل سطر من الملف على سجل واحد. * كل سجل عبارة عن سلسلة من البيانات بترتيب ثابت مفصولة بفواصل. * جميع الحقول مطلوبة. * الحقول هي: التشغيل ، طريقة التسجيل ، الهدف اسم قصير بالطبع ، اسم قصير بالطبع الوالدين أو رقم التعريف الفوج ، حالة المعوقين ، اسم المجموعة. * العمليات هي إضافة ، ديل (ete) و upd (ate). * طرق التسجيل المعتمدة هي الفوقية والفوج. * قيم حالة المعوقين هي 1 (المعوقين) أو 0 (تمكين). * سيتم وضع الطلاب المسجلين عبر هذه الطريقة في المحددة في حقل اسم المجموعة. سيتم إنشاء المجموعة إذا كانت doesn\'t موجودة بالفعل.';
$string['heading'] = 'تحميل طرق التسجيل من ملف CSV';
$string['invalidmethod'] = '{$a->line} {$a->linenum} [2]: طريقة غير صالحة.';
$string['invalidop'] = '{$a->line} {$a->linenum} [2]: عملية غير صالحة.';
$string['methoddisabled'] = '{$a->line} {$a->linenum} [1]: {$a->skipped}.';
$string['methoddisabledwarning'] = 'طريقة التسجيل: {$a->methodname} “: {$a->disabled}.';
$string['parentnotfound'] = '{$a->line} {$a->linenum} [1]: لم يتم العثور على دورة ميتا "" ". {$a->skipped}.';
$string['pluginname'] = 'تحميل طرق التسجيل';
$string['pluginname_help'] = 'تحميل طرق التسجيل من ملف CSV لتعيين طرق التسجيل لمجموعة من الدورات في عملية واحدة.';
$string['privacy:metadata'] = 'لا تقوم أداة إدارة أساليب تحميل التسجيل بتخزين البيانات الشخصية.';
$string['reladded'] = '{$a->line} {$a->linenum} [: دورة "" "“({$a->targetid}) مرتبطة بـ” {$a->parentname} “({$a->parentid}) مع اسم” {$a->instancename} “. {$a->status}.';
$string['reladderror'] = '{$a->line} {$a->linenum} [1]: خطأ في ربط "" "“({$a->targetid}) بـ” {$a->parentname} "({$a->parentid}). {$a->skipped}.';
$string['relalreadyexists'] = '{$a->line} {$a->linenum} [1]: "" "" “({$a->targetid}) مرتبطة بالفعل بـ” {$a->parentname} "({$a->parentid}). {$a->skipped}.';
$string['reldeleted'] = '{$a->line} {$a->linenum} [1]: حذفت طريقة "" “من” {$a->targetname} "({$a->targetid}).';
$string['reldoesntexist'] = '{$a->line} {$a->linenum} [1]: "" "" “({$a->targetid}) غير مرتبط بـ” {$a->parentname} "({$a->parentid}) ، لذلك لا يمكن إزالتها. {$a->skipped}.';
$string['relupdated'] = '{$a->line} {$a->linenum} [: تحديث طريقة \'في\' {$a->targetname} \'({$a->targetid}). {$a->status}.';
$string['targetisparent'] = '{$a->line} {$a->linenum} [1]: "" "" "“({$a->targetid}) هو أحد الوالدين ل” {$a->parentname} "({$a->parentid}) ، لذلك لا يمكن أن تضاف كهدف لها. {$a->skipped}.';
$string['targetnotfound'] = '{$a->line} {$a->linenum} [1]: دورة غير معروفة "" "". {$a->skipped}.';
$string['toofewcols'] = '{$a->line} {$a->linenum}: عدد قليل جدا من الأعمدة ، ويتوقع 6. {$a->skipped}.';
$string['toomanycols'] = '{$a->line} {$a->linenum}: عدد كبير جدا من الأعمدة ، ويتوقع 6. {$a->skipped}.';

// Text not changed
$string['csvfile'] = '';  // Not Translated
