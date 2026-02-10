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

$string['attemptlifetime'] = 'حذف المحاولات الأقدم من';
$string['attemptlifetime_help'] = 'سيتم حذف اختبار аttempts أقدم من القيمة المحددة مع مهمة جدولة. إذا تم تحديد قيمة “عدم حذف المحاولات القديمة” ، فلا يزال بإمكانك حذف atttempts باستخدام الأمر CLI.';
$string['attemptsdeleted'] = 'تم حذف محاولات اختبار {$a}.';
$string['attemptsprogress'] = 'حذفت {$a->deleted} من {$a->total}';
$string['deleteunusedhiddenquestions'] = 'حذف الأسئلة المخفية غير المستخدمة';
$string['deleteunusedhiddenquestions_help'] = 'الأسئلة المخفية هي الأسئلة ، التي تم حذفها منطقيًا ، ولكن لم يتم حذفها فعليًا ، لأنها تمت الإشارة إليها في بعض محاولات الاختبار. بعد محاولة اختبار حذف ، من المحتمل أن هذه الأسئلة لم تعد مطلوبة.';
$string['donotdeleteonschedule'] = 'لا تحذف المحاولات القديمة';
$string['maxexecutiontime'] = 'الحد الأقصى لوقت التنفيذ';
$string['maxexecutiontime_help'] = 'يمكن أن يؤدي حذف المحاولات القديمة إلى ارتفاع تحميل الخادم. تحدد هذه المعلمة الحد الأقصى لوقت التنفيذ لمهمة جدولة.';
$string['maxexecutiontime_reached'] = 'توقفت العملية بسبب المهلة الزمنية المحددة';
$string['notlimited'] = 'غير محدود';
$string['pluginname'] = 'اختبار قديم ومحاولات السؤال الحذف';
$string['questionsdeleted'] = 'حذف {$a->deleted} ، تخطي {$a->skipped} الأسئلة المخفية غير المستخدمة.';
$string['questionsprogress'] = 'حذف {$a->deleted} ، تخطي {$a->skipped} من';
$string['taskname'] = 'اختبار قديم ومحاولات السؤال الحذف';

// Text not changed
