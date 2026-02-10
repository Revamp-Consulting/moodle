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

$string['accy'] = 'دقة';
$string['cbm_accy'] = 'دقة CB';
$string['cbm_av'] = 'المتوسط (الحد الأقصى = 3)';
$string['cbm_bonus'] = 'مكافأة CB';
$string['cbmexplanations'] = 'شرح تدابير بناء الثقة:';
$string['cbmgrade'] = 'درجة CB';
$string['cbmgrades'] = 'درجات تدابير بناء الثقة';
$string['cbmgradesdownload'] = 'تحميل CBM';
$string['cbmgradesfilename'] = 'cbmgrades';
$string['cbmgrades_help'] = 'مع الوسم القائم على اليقين (CBM) ، كل الصحيح في C = 1 (اليقين المنخفض) سيعطي درجة مودل من 100 ٪. قد تكون الدرجات عالية تصل إلى 300 ٪ إذا كان كل سؤال صحيحًا مع C = 3 (درجة عالية من اليقين). لا تتم مقارنة درجات الموودل البسيطة مع تدابير بناء الثقة بسهولة مع الدرجات دون تدابير بناء الثقة ، ما لم يتم تحويلها إلى درجات CB (أدناه). * * الدقة * * هي النسبة المئوية الصحيحة ، وتجاهل اليقين ولكن مرجحة مع القيم القصوى المخصصة لكل سؤال. إذا كان الطالب يميز بنجاح إجابات أكثر وأقل موثوقية ، وينعكس ذلك في * * CB مكافأة * * ، وهو إيجابي إذا كانت العلامات الإجمالية أعلى مما يمكن الحصول عليه مع نفس الإجابات في يقين موحد. دقة * * CB * * (= دقة + مكافأة) هي أوضح مقياس للمعرفة. درجة * * CB * * هي دقة CB مضروبة في الحد الأقصى للدرجة المخصصة للاختبار.';
$string['cbmgrades_link'] = 'كوسلوكير/تأجيلcbm/التيقن';
$string['cbmgradesoptions'] = 'خيارات درجات إدارة بناء الثقة';
$string['cbmgradesreport'] = 'تقرير تدابير بناء الثقة';
$string['cbmgradestitle'] = 'درجات تدابير بناء الثقة';
$string['chosenresps'] = 'إظهار الدرجات على أساس الأسئلة المختارة بدلا من الاختبار كله.';
$string['grade'] = 'الصف الموودل';
$string['marks'] = 'علامة المجموع';
$string['pagesize'] = 'حجم الصفحة';
$string['pluginname'] = 'ملخص تدابير بناء الثقة';
$string['privacy:preference:chosenrs'] = 'ما إذا كان لإظهار الدرجات على أساس الأسئلة المختارة بدلا من اختبار كامل.';
$string['privacy:preference:qdata'] = 'ما إذا كان لإظهار البيانات لكل Q.';
$string['privacy:preference:qtext'] = 'ما إذا كان لإظهار أعمدة نص السؤال.';
$string['privacy:preference:resp'] = 'ما إذا كان لإظهار أعمدة استجابة students\'.';
$string['qdata'] = 'إظهار البيانات لكل Q';
$string['qx'] = 'Q{$a}';
$string['responses'] = 'الردود';
$string['responsex'] = '<br>Q{$a}';
$string['scoreschosenrs'] = 'نقاط تدابير بناء الثقة: * * * تستند نتائج ملحوظة * * إلى الردود المختارة على student\'s ، وليس على الاختبار بأكمله.';
$string['scoreswhole'] = 'درجة CBM & SCORES: عرض الدرجات على أساس الاختبار كله.';
$string['showthe'] = 'خيارات:';
