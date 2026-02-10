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

$string['clusternotice'] = 'يرجى الانتباه إلى أن APCu هو خيار مناسب فقط لمواقع العقدة المفردة أو مخابئ التخزين المؤقت التي يمكن تخزينها محليًا. لمزيد من المعلومات ، راجع <a href="{$a}">وثائق ذاكرة التخزين المؤقت للمستخدم APC</a>.';
$string['notice'] = 'لاحظ';
$string['pluginname'] = 'ذاكرة التخزين المؤقت لمستخدم APC (APCu)';
$string['prefix'] = 'بادئة';
$string['prefix_help'] = 'يتم استخدام البادئة أعلاه لجميع المفاتيح التي يتم تخزينها في مثيل مخزن APC هذا. افتراضيا يتم استخدام بادئة قاعدة البيانات.';
$string['prefixinvalid'] = 'البادئة التي حددتها غير صالحة. يمكنك فقط استخدام a-z A-Z 0-9-_.';
$string['prefixnotunique'] = 'البادئة التي حددتها ليست فريدة. الرجاء اختيار بادئة فريدة.';
$string['privacy:metadata'] = 'يخزن البرنامج المساعد لذاكرة التخزين المؤقت للمستخدم APC (APCu) البيانات لفترة وجيزة كجزء من وظيفة التخزين المؤقت ولكن يتم مسح هذه البيانات بانتظام ولا يتم إرسالها خارجيا بأي شكل من الأشكال.';
$string['testperformance'] = 'أداء الاختبار';
$string['testperformance_desc'] = 'إذا تم تمكينه ، سيتم تضمين أداء APCu عند عرض صفحة أداء الاختبار. لا ينصح بتمكين هذا على موقع الإنتاج.';
