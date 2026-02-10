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

$string['allimagesmissing'] = 'يتضمن ملف.tex صورًا. إذا قمت بتحميل أرشيف مضغوط يحتوي على الصور وملف .tex ، سيتم تضمين الصور تلقائيًا (التنسيقات المدعومة: png).';
$string['badpercentage'] = 'في السؤال “{$a->question}”: المعلمة الاختيارية {$a->fraction} تحتوي على أحرف سيئة.';
$string['cannotopenzip'] = 'لا يمكن فتح أرشيف مضغوط ، رمز الخطأ: {$a}.';
$string['cannotreadimage'] = 'لا يمكن قراءة الصورة من {$a}';
$string['changedpercentage'] = 'في السؤال “{$a->question}”: النسبة المئوية {$a->original} غير مسموح بها في الموودل وتم تغييرها إلى.';
$string['configmissing'] = 'لا يمكن الوصول إلى ملف التكوين config.php من تنسيق QUtionTeX.';
$string['embederror'] = 'خطأ أثناء تحليل الصورة المضمنة';
$string['gradingmissing'] = 'لا يمكن الوصول إلى ملف grading.php الذي يحتوي على مخططات الدرجات.';
$string['imagefolder'] = 'الصور /';
$string['imagemissing'] = 'صورة “{$a}” لا يمكن العثور عليها في أرشيف مضغوط.';
$string['instructions'] = '% QuestionTeX% تعليمات% = = = = = = = = = = =% - هذا المصدر LaTeX يمكن تجميعها إما من قبل اللاتكس أو pdflatex.% - يتطلب حزمة questiontex.% بدلا من ذلك ، يمكن وضع questiontex.sty في نفس المجلد.% ويمكن تحميلها من ٪ www.lemuren.math.ethz.ch/coursesupport/multiplechoice% حيث يمكنك يمكن أيضا العثور على وثائق أكثر تفصيلا.';
$string['latexcompilation'] = 'خطأ أثناء تجميع LaTeX: \\ n{$a}';
$string['latexdistromissing'] = 'لم يتم العثور على توزيع LaTeX. الرجاء تعيين المسار إلى latex.exe في config.php.';
$string['macrosmissing'] = 'ملف مع وحدات الماكرو QuestionTeX مفقود.';
$string['multipletex'] = 'العثور على عدة ملفات.tex {$a} في أرشيف مضغوط. لا أعرف ، والتي تترجم.';
$string['noanswers'] = 'لم يتم العثور على إجابات للسؤال "{$a->question} “.';
$string['norenderenginefound'] = 'لم يتم الكشف عن مرشح نص للرياضيات. بافتراض مرشح تدوين TeX القياسي.';
$string['notexfound'] = 'لم يتم العثور على ملف.tex في أرشيف مضغوط.';
$string['notreadable'] = 'لا يمكن قراءة filepath {$a} وبالتالي لا يمكن تضمينها في التصدير.';
$string['pluginname'] = 'تنسيق QUtionTeX';
$string['pluginname_help'] = 'QUtionTeX عبارة عن مجموعة من وحدات الماكرو LaTeX-التي تمكن المؤلفين من إنشاء اختبارات متعددة الخيارات.';
$string['pluginname_link'] = 'qformat/qtex';
$string['questionsincludeimages'] = 'وتشمل الأسئلة المختارة الصور. يتم إنشاء أرشيف مضغوط يحتوي على الصور بالإضافة إلى ملف.tex.';
$string['renderenginefound'] = 'تم الكشف عن “{$a}” مرشح لعرض الصيغ.';
$string['tempdir'] = 'مشكلة في إنشاء/حذف الدليل المؤقت.';
$string['unknownenvironment'] = 'بيئة LaTeX غير معروفة {$a}.';
$string['unknownexportformat'] = 'تصدير شكل {$a} غير معتمد.';
$string['unknownfiletype'] = 'ملحق ملف غير معروف: {$a}.';
$string['unknowngradingscheme'] = 'لا يمكن العثور على نظام الدرجات المحدد.';
$string['unsupportedimagetype'] = 'قد لا يكون نوع صورة {$a} مدعومًا للعرض في Moodle.';
$string['wrongidentifier'] = 'المعرف {$a} غير معروف.';
