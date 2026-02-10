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

$string['cannotopentempfile'] = 'لا يمكن فتح الملف المؤقت <b>{$a}</b>';
$string['cannotreadzippedfile'] = 'لا يمكن قراءة الملف المضغوطة <b>{$a}</b>';
$string['cannotwritetotempfile'] = 'لا يمكن الكتابة إلى الملف المؤقت <b>{$a}</b>';
$string['cloze_distractor_column_label'] = 'جهات تشغّلها';
$string['cloze_feedback_column_label'] = 'ردود فعل مشوشة';
$string['cloze_instructions'] = 'استخدم <strong>جريئة</strong> للخيارات المتعددة ، وما <em>ئلة</em> للإجابة القصيرة ، و <u>خط سط</u> ري للأسئلة العددية.';
$string['cloze_mcformat_label'] = 'الاتجاه (D = المنسدلة ؛ V = عمودي ، H = أزرار الاختيار الأفقية)';
$string['description_instructions'] = 'هذا ليس في الواقع سؤالا. بدلاً من ذلك ، إنها طريقة لإضافة بعض التعليمات أو المعيار أو المحتوى الآخر إلى النشاط. وهذا مشابه للطريقة التي يمكن بها استخدام التصنيفات لإضافة محتوى إلى صفحة الدورة.';
$string['docnotsupported'] = 'الملفات بتنسيق Word 2003 غير معتمدة: <b>{$a}</b>، استخدم Moodle2Word 3.x بدلاً من ذلك';
$string['essay_instructions'] = 'يسمح باستجابة عدد قليل من الجمل أو الفقرات. يجب بعد ذلك أن يتم تصنيفه يدويًا.';
$string['export_type_set'] = 'تم تعيين نوع تصدير السؤال إلى';
$string['htmldocnotsupported'] = 'تنسيق Word غير صحيح: الرجاء استخدام <i>ملف > حفظ باسم... لحفظ <b>{$a}</b> في تنسيق Word 2010 الأصلي (.docx) والاستيراد مرة أخرى</i>';
$string['htmlnotsupported'] = 'الملفات بتنسيق HTML غير معتمدة: <b>{$a}</b>';
$string['interface_language_mismatch'] = 'لا توجد أسئلة مستوردة لأن لغة التسميات في ملف Word لا تتطابق مع لغة واجهة Moodle الحالية.';
$string['multichoice_instructions'] = 'يسمح بتحديد ردود واحدة أو متعددة من قائمة محددة مسبقا.';
$string['noquestions'] = 'لا أسئلة للتصدير';
$string['pluginname'] = 'تنسيق جدول ميكروسوفت ورد 2010 (وورد)';
$string['pluginname_help'] = 'هذا هو الواجهة الأمامية لتحويل ملفات ميكروسوفت ورد 2010 إلى تنسيق مودل سؤال شمل للاستيراد ، وتحويل مودل سؤال تنسيق شمل إلى تنسيق مناسب للتحرير في ميكروسوفت ورد.';
$string['pluginname_link'] = 'qformat/wordtable';
$string['preview_question_not_found'] = 'لم يتم العثور على معاينة السؤال ، الاسم / معرف الدورة: {$a}';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لتنسيق السؤال WordTable بتخزين أي بيانات شخصية.';
$string['stylesheetunavailable'] = 'ورقة أنماط XSLT <b>{$a}</b> غير متوفرة';
$string['tempfile'] = 'ملف XML المؤقت: <b>{$a}</b>';
$string['templateunavailable'] = 'قالب XHTML متوافق مع كلمة <b>{$a}</b> غير متوفر';
$string['transformationfailed'] = 'فشل تحويل XSLT (<b>{$a}</b>)';
$string['truefalse_instructions'] = 'تعيين الصف \' 100\' إلى الإجابة الصحيحة.';
$string['unsupported_instructions'] = 'استيراد نوع السؤال هذا غير معتمد.';
$string['word_about_moodle2word'] = 'حول Moodle2Word';
$string['word_about_moodle2word_screentip'] = 'حول قوالب Moodle2Word Word والمكونات في Moodle';
$string['word_addcategory_supertip'] = 'تستخدم أسماء الفئات نمط العنوان 1';
$string['word_conversionfailed'] = 'فشل استيراد السؤال';
$string['word_conversionsucceeded'] = '<b>نجح</b>استيراد السؤال ، <br>انقر فوق الزر <b>\'CloseRPHTQ @testthistranslatequote .com</b>للمتابعة.';
$string['word_conversionsucceeded2'] = '<b>نجح</b>استيراد السؤال ، <br>انقر فوق الزر \'ContinueRPHTQ @testthistranslatequote .com للمتابعة.';
$string['word_convert_images'] = 'تحويل الصور';
$string['word_convert_images_screentip'] = 'استيراد بيانات الصورة في الأسئلة المصدرة';
$string['word_convert_images_supertip'] = 'تضمين الصور في ملف ورد';
$string['word_currentquestion'] = '(السؤال الحالي)';
$string['word_import_mathtype'] = 'استيراد صور نوع MathType';
$string['word_import_mathtype_screentip'] = 'استيراد صور معادلات MathType';
$string['word_import_mathtype_supertip'] = 'تشغيل أفير ماثتيب \'Export Equations\' الأمر';
$string['word_import_screentip'] = 'تحميل واستيراد جميع الأسئلة إلى خادم Moodle الخاص بك';
$string['word_login_supertip'] = 'اختر خادم Moodle الخاص بك';
$string['word_multiple_answer'] = 'إجابة متعددة';
$string['word_new_question_file'] = 'ملف أسئلة جديد';
$string['word_new_question_file_screentip'] = 'يجب حفظ الأسئلة بتنسيق Word 2010 (.docx)';
$string['word_new_question_file_supertip'] = 'قد يحتوي كل ملف Word على فئات متعددة';
$string['word_preview'] = 'معاينة السؤال الحالي';
$string['word_preview_screentip'] = 'تحميل السؤال الحالي إلى موودل للمعاينة';
$string['word_preview_supertip'] = 'يجب أن يكون المؤشر داخل جدول';
$string['word_setunset_assessment_screentip'] = 'إعادة صياغة الأسئلة للتقييم المطبوع';
$string['word_setunset_assessment_supertip'] = 'تعيين البيانات الوصفية للأسئلة (الاسم ، مؤشرات الإجابة الصحيحة ، التعليقات ، إلخ) إلى مخفي';
$string['word_setunset_assessment_view'] = 'تعيين/إلغاء تعيين طريقة عرض التقييم';
$string['word_showhide_assessment_screentip'] = 'إظهار بيانات تعريف الأسئلة لتحريرها ، إخفاء لمعاينة التقييم المطبوع';
$string['word_showhide_assessment_supertip'] = 'إظهار أو إخفاء النص المخفي';
$string['word_showhide_assessment_view'] = 'إظهار/إخفاء طريقة عرض التقييم';
$string['word_shuffle_screentip'] = 'خلط الإجابات على أسئلة MCQ/TF/MA';
$string['word_shuffle_supertip'] = 'بعض المراوغات أفضل من 1';
$string['wordtable'] = 'تنسيق جدول ميكروسوفت ورد 2010 (وورد)';
$string['wordtable_help'] = 'هذا هو الواجهة الأمامية لتحويل ملفات Microsoft Word 2010 إلى تنسيق XML سؤال Moodle للاستيراد ، وتحويل تنسيق XML سؤال Moodle إلى تنسيق XHTML محسن للتصدير إلى تنسيق مناسب للتحرير في Microsoft Word.';
$string['word_view'] = 'منظر';
$string['xmlnotsupported'] = 'الملفات بتنسيق XML غير معتمدة: <b>{$a}</b>';
$string['xsltunavailable'] = 'تحتاج إلى مكتبة XSLT مثبتة في PHP لحفظ ملف Word هذا';

// Text not changed
