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

$string['accuracy'] = 'دقة';
$string['accuracyandbonus'] = 'دقة + مكافأة';
$string['assumingcertainty'] = 'لم تقم بتحديد اليقين. على افتراض: {$a}.';
$string['averagecbmmark'] = 'متوسط علامة تدابير بناء الثقة';
$string['basemark'] = 'العلامة الأساسية {$a}';
$string['breakdownbycertainty'] = 'التوزيع حسب اليقين';
$string['cbmbonus'] = 'مكافأة تدابير بناء الثقة';
$string['cbmgradeexplanation'] = 'بالنسبة لتدابير بناء الثقة ، يظهر الصف أعلاه بالنسبة إلى الحد الأقصى للجميع الصحيح في C = 1.';
$string['cbmgrades'] = 'درجات بناء الثقة';
$string['cbmgrades_help'] = 'مع وضع العلامات على أساس اليقين (CBM) الحصول على كل سؤال صحيح مع C = 1 (اليقين المنخفض) يعطي درجة 100 ٪. قد تكون الدرجات عالية تصل إلى 300 ٪ إذا كان كل سؤال صحيحًا مع C = 3 (درجة عالية من اليقين). تصورات خاطئة (ردود خاطئة واثقة) أقل بكثير من الردود الخاطئة التي يعترف بأنها غير مؤكدة. وقد يؤدي ذلك حتى إلى درجات سلبية عامة. * * الدقة * * هي النسبة المئوية الصحيحة التي تتجاهل اليقين ولكنها مرجحة للعلامة القصوى لكل سؤال. إن التمييز الناجح للردود الأكثر موثوقية يعطي درجة أفضل من اختيار نفس اليقين لكل سؤال. وينعكس ذلك في * * مكافأة تدابير بناء الثقة * *. * * الدقة * * + * * مكافأة CBM * * هو مقياس أفضل للمعرفة من * * الدقة * *. المفاهيم الخاطئة يمكن أن تؤدي إلى مكافأة سلبية ، تحذير للنظر بعناية في ما هو وغير معروف.';
$string['cbmgrades_link'] = 'كوسلوكير/تأجيلcbm/التيقن';
$string['cbmmark'] = 'علامة تدابير بناء الثقة {$a}';
$string['certainty'] = 'اليقين';
$string['certainty1'] = 'جيم = 1 (غير متأكد: أقل من 67 في المائة)';
$string['certainty-1'] = 'لا فكرة';
$string['certainty2'] = 'C = 2 (متوسط: > 67 ٪)';
$string['certainty3'] = 'C = 3 (متأكد تماما: > 80 ٪)';
$string['certainty_help'] = 'تتطلب العلامات المستندة إلى اليقين الإشارة إلى مدى موثوقية إجابتك. المستويات المتاحة هي: مستوى اليقين | C = 1 (غير متأكد) | C = 2 (منتصف) | C = 3 (متأكد تماما) - | - | - علامة إذا كان صحيحا | 1 | 2 | 3 علامة إذا كان خطأ | 0 | -2 | -6 الاحتمال الصحيح | < 67% | 67- 80% | > 80% يتم اكتساب أفضل العلامات من خلال الاعتراف بعدم اليقين. على سبيل المثال ، إذا كنت تعتقد أن هناك أكثر من 1 في 3 فرصة للخطأ ، يجب عليك إدخال C = 1 وتجنب خطر علامة سلبية.';
$string['certainty_link'] = 'كوسلوكير/تأجيلcbm/اليقين';
$string['certaintyshort1'] = 'ج = 1';
$string['certaintyshort-1'] = 'لا فكرة';
$string['certaintyshort2'] = 'ج = 2';
$string['certaintyshort3'] = 'ج = 3';
$string['dontknow'] = 'لا فكرة لدي';
$string['foransweredquestions'] = 'نتائج الأسئلة أجاب {$a} فقط';
$string['forentirequiz'] = 'نتائج الاختبار كله ({$a} أسئلة)';
$string['howcertainareyou'] = 'Certainty{$a->help}: {$a->choices}';
$string['judgementok'] = 'طيب';
$string['judgementsummary'] = 'الردود: {$a->responses}. الدقة: {$a->fraction}. (النطاق الأمثل {$a->idealrangelow} إلى {$a->idealrangehigh}). كنت {$a->judgement} تستخدم هذا المستوى اليقين.';
$string['noquestions'] = 'لا توجد ردود';
$string['overconfident'] = 'الإفراط في الثقة';
$string['pluginname'] = 'ردود الفعل المؤجلة مع تدابير بناء الثقة';
$string['privacy:metadata'] = 'التعليقات المؤجلة مع المكون الإضافي سلوك السؤال CBM لا تخزن أي بيانات شخصية.';
$string['slightlyoverconfident'] = 'قليلا أكثر من الثقة';
$string['slightlyunderconfident'] = 'القليل من الثقة';
$string['underconfident'] = 'ثقة ناقصة';
$string['weightx'] = 'الوزن {$a}';

// Text not changed
