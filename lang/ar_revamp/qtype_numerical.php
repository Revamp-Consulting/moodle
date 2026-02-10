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

$string['acceptederror'] = 'خطأ مقبول';
$string['addmoreanswerblanks'] = 'الفراغات ل {no} المزيد من الإجابات';
$string['addmoreunitblanks'] = 'الفراغات لمزيد من الوحدات {no}';
$string['answercolon'] = 'الإجابة:';
$string['answererror'] = 'خطأ';
$string['answermustbenumberorstar'] = 'يجب أن يكون الجواب رقمًا ، على سبيل المثال -1.234 أو 3e8 ، أو \' * \'.';
$string['answerno'] = 'الرد {$a}';
$string['decfractionofquestiongrade'] = 'كجزء (0-1) من درجة السؤال';
$string['decfractionofresponsegrade'] = 'كجزء (0-1) من درجة الاستجابة';
$string['decimalformat'] = 'الكسور العشرية';
$string['editableunittext'] = 'عنصر إدخال النص';
$string['errornomultiplier'] = 'يجب تحديد مضاعف لهذه الوحدة.';
$string['errorrepeatedunit'] = 'لا يمكن أن يكون لديك وحدتين بنفس الاسم.';
$string['geometric'] = 'هندسي';
$string['invalidnumber'] = 'يجب إدخال رقم صالح.';
$string['invalidnumbernounit'] = 'يجب إدخال رقم صالح. لا تقم بتضمين وحدة في ردك.';
$string['invalidnumericanswer'] = 'أحد الإجابات التي أدخلتها لم يكن رقمًا صالحًا.';
$string['invalidnumerictolerance'] = 'أحد التفاوتات التي أدخلتها لم يكن رقمًا صالحًا.';
$string['leftexample'] = 'على اليسار ، على سبيل المثال $1.00 أو £1.00';
$string['manynumerical'] = 'الوحدات اختيارية. إذا تم إدخال وحدة ، يتم استخدامه لتحويل الاستجابة إلى الوحدة 1 قبل الدرجات.';
$string['multiplier'] = 'مضاعف';
$string['nominal'] = 'الاسمي';
$string['noneditableunittext'] = 'نص غير قابل للتحرير للوحدة رقم 1';
$string['nonvalidcharactersinnumber'] = 'أحرف غير صالحة في العدد';
$string['notenoughanswers'] = 'يجب إدخال إجابة واحدة على الأقل.';
$string['nounitdisplay'] = 'لا يوجد تصنيف للوحدة';
$string['numericalmultiplier'] = 'مضاعف';
$string['numericalmultiplier_help'] = 'المضاعف هو العامل الذي سيتم من خلاله مضاعفة الاستجابة العددية الصحيحة. الوحدة الأولى (الوحدة 1) لديها مضاعف افتراضي من 1. وبالتالي إذا كانت الاستجابة العددية الصحيحة هي 5500 وقمتم بتعيين W كوحدة في الوحدة 1 التي تحتوي على 1 كمضاعف افتراضي ، فإن الاستجابة الصحيحة هي 5500 W. إذا قمت بإضافة وحدة كيلوواط بمضاعف 0.001 ، فإن ذلك سيضيف استجابة صحيحة من 5.5 كيلوواط. وهذا يعني أن الإجابات 5500W أو 5.5kW سيتم وضع علامة صحيحة. لاحظ أن الخطأ المقبول هو أيضا ضرب ، لذلك خطأ مسموح به من 100W سيصبح خطأ 0.1kW.';
$string['oneunitshown'] = 'يتم عرض الوحدة 1 تلقائيًا بجانب مربع الإجابة.';
$string['onlynumerical'] = 'لا يتم استخدام الوحدات على الإطلاق. يتم تصنيف القيمة العددية فقط.';
$string['pleaseenterananswer'] = 'الرجاء إدخال إجابة.';
$string['pleaseenteranswerwithoutthousandssep'] = 'الرجاء إدخال إجابتك دون استخدام فاصل ألف ({$a}).';
$string['pluginname'] = 'عددية';
$string['pluginnameadding'] = 'إضافة سؤال عددي';
$string['pluginnameediting'] = 'تحرير سؤال عددي';
$string['pluginname_help'] = 'من منظور الطالب ، يبدو السؤال العددي مثل سؤال إجابة قصيرة. الفرق هو أن الإجابات العددية مسموح بها أن يكون لها خطأ مقبول. هذا يسمح بتقييم مجموعة ثابتة من الإجابات كإجابة واحدة. على سبيل المثال ، إذا كانت الإجابة 10 مع خطأ مقبول من 2 ، ثم أي رقم بين 8 و 12 سيتم قبوله على أنه صحيح.';
$string['pluginname_link'] = 'سؤال/نوع/رقمي';
$string['pluginnamesummary'] = 'يسمح باستجابة رقمية ، ربما مع وحدات ، يتم تصنيفها بمقارنة إجابات نماذج مختلفة ، ربما مع التحمل.';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لنوع السؤال العددي بتخزين أي بيانات شخصية.';
$string['relative'] = 'نسبي';
$string['rightexample'] = 'على اليمين ، على سبيل المثال 1.00cm أو 1.00km';
$string['selectunit'] = 'اختر وحدة واحدة';
$string['selectunits'] = 'اختر الوحدات';
$string['studentunitanswer'] = 'يتم إدخال الوحدات باستخدام';
$string['tolerancetype'] = 'نوع التسامح';
$string['unit'] = 'وحدة';
$string['unitappliedpenalty'] = 'وتشمل هذه العلامات عقوبة {$a} لوحدة سيئة.';
$string['unitchoice'] = 'اختيار متعدد الخيارات';
$string['unitedit'] = 'تحرير الوحدة';
$string['unitgraded'] = 'يجب إعطاء الوحدة ، وسيتم تصنيفها.';
$string['unithandling'] = 'معالجة الوحدة';
$string['unitincorrect'] = 'أنت لم تعط الوحدة الصحيحة.';
$string['unitmandatory'] = 'إجباري';
$string['unitmandatory_help'] = '* سيتم تصنيف الاستجابة باستخدام الوحدة المكتوبة. * سيتم تطبيق عقوبة الوحدة إذا كان حقل الوحدة فارغًا';
$string['unitnotselected'] = 'يجب تحديد وحدة.';
$string['unitonerequired'] = 'يجب إدخال وحدة واحدة على الأقل';
$string['unitoptional'] = 'وحدة اختيارية';
$string['unitoptional_help'] = '* إذا لم يكن حقل الوحدة فارغًا ، فسيتم تصنيف الاستجابة باستخدام هذه الوحدة. * إذا كانت الوحدة مكتوبة بشكل سيئ أو غير معروفة ، فسيتم اعتبار الاستجابة غير صالحة.';
$string['unitpenalty'] = 'عقوبة الوحدة';
$string['unitpenalty_help'] = 'يتم تطبيق العقوبة إذا تم إدخال اسم الوحدة الخطأ في إدخال الوحدة ، أو * تم إدخال وحدة في مربع إدخال القيمة';
$string['unitposition'] = 'الوحدات تذهب';
$string['units'] = 'الوحدات';
$string['unitselect'] = 'قائمة منسدلة';
$string['unitx'] = 'الوحدة: {no}';
$string['validnumberformats'] = 'تنسيقات أرقام صالحة';
$string['validnumberformats_help'] = '* الأرقام العادية 13500.67 ، 13 500.67 ، 13500,67 أو 13 500,67 * إذا كانت إعدادات حزمة اللغة الخاصة بك (ملف langconfig.php) تستخدم فاصلة (،) كألف فاصل * دائما * ضع العلامة العشرية (.) كما هو الحال في 13,500.67:13,500. * لشكل الأس ، قل 1.350067 * 10<sup>4</sup>، استخدم 1.350067 E4:1.350067';
$string['validnumbers'] = '13500.67 ، أو 500.67 13 ، أو 500.67 13 ، أو 500.67 13 ، أو 500.67 13 ، أو 1.350067';
$string['xmustbenumeric'] = 'يجب أن يكون {$a} رقمًا.';
$string['xmustnotbenumeric'] = '{$a} لا يمكن أن يكون رقمًا.';
$string['youmustenteramultiplierhere'] = 'يجب إدخال مضاعف هنا.';
