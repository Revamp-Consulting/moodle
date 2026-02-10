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

$string['addmoreanswerblanks'] = 'الفراغات ل {no} المزيد من الإجابات';
$string['addmorevariants'] = 'إضافة المزيد من الفراغات {$a} لمزيد من المتغيرات';
$string['addmorevars'] = 'إضافة {no} المزيد من الفراغات للمتغيرات';
$string['ae_numericallycorrect'] = 'إجابتك صحيحة تقريبا ، لديك القيمة الصحيحة ويتم تقريبها بشكل صحيح.';
$string['ae_numericallycorrectandwrongformat'] = 'إجابتك صحيحة تقريبا. لديك القيمة الصحيحة ويتم تقريبها بشكل صحيح ولكنها ليست في التدوين العلمي.';
$string['ae_roundingincorrect'] = 'إجابتك صحيحة تقريبا ، ولكن يتم تقريبها بشكل غير صحيح.';
$string['ae_roundingincorrectandwrongformat'] = 'إجابتك صحيحة تقريبا ، ولكن يتم تقريبها بشكل غير صحيح وليس في التدوين العلمي.';
$string['ae_toomanysigfigs'] = 'إجابتك صحيحة تقريبا ، ولكن تعطى لعدد كبير جدا من الأرقام الهامة.';
$string['ae_toomanysigfigsandwrongformat'] = 'إجابتك صحيحة تقريبا ، ولكنها تعطى لعدد كبير جدا من الشخصيات الهامة وليس في التدوين العلمي.';
$string['ae_wrongbyfactorof10'] = 'إجابتك صحيحة تقريبا ، ولكن لديك عامل 10 خطأ.';
$string['ae_wrongbyfactorof10andwrongformat'] = 'إجابتك صحيحة تقريبا ، ولكن لديك عامل 10 خطأ وليس في التدوين العلمي.';
$string['answer'] = 'الإجابة: {$a}';
$string['answermustbegiven'] = 'يجب إدخال إجابة إذا كان هناك درجة أو ردود فعل.';
$string['answerno'] = 'الرد {$a}';
$string['autofirehdr'] = 'تقديم ملاحظات والائتمان الجزئي حيث الإجابة {$a} خاطئة جزئيا';
$string['calculatewhen'] = 'متى تحسب القيم المحسوبة';
$string['cannotrecalculate'] = 'لا يمكن إعادة حساب القيم للمتغيرات المحسوبة لأن هناك أخطاء في النموذج ، آسف. الرجاء إصلاح الأخطاء ثم يمكنك إعادة حساب القيم.';
$string['checknumerical'] = 'إذا كان صحيحا عدديا';
$string['checkpowerof10'] = 'إذا تم إيقاف تشغيل الطاقة من 10';
$string['checkrounding'] = 'إذا كان التقريب غير صحيح';
$string['checkscinotation'] = 'إذا كان التدوين العلمي مطلوبًا ولكن لم يتم استخدامه';
$string['correctansweris'] = 'الإجابة الصحيحة هي: {$a}';
$string['correctansweriserror'] = '{$a->answer} <sup>+</sup>/<sub>-</sub> {$a->error}';
$string['correctanswerissigfigs'] = '{$a->answer} (أرقام هامة {$a->sigfigs})';
$string['correctanswers'] = 'الإجابات الصحيحة';
$string['error'] = 'خطأ مقبول + / -';
$string['errorreportedbyexpressionevaluator'] = 'خطأ في تقييم التعبير: {$a}';
$string['expectingassignment'] = 'يجب استخدام تعبير رياضي لتعيين قيمة إلى \'Calculated variable\'.';
$string['expectingvariablename'] = 'توقع اسم متغير هنا';
$string['expressionevaluatesasinfinite'] = 'النتيجة لانهائية.';
$string['expressionevaluatesasnan'] = 'النتيجة ليست رقمًا.';
$string['expressionmustevaluatetoanumber'] = 'يجب عليك إدخال تعبير يتم تقييمه إلى رقم هنا ، وليس مهمة';
$string['filloutoneanswer'] = 'يجب عليك تقديم إجابة واحدة على الأقل. لن يتم استخدام الإجابات التي تركت فارغة. \' * \' يمكن استخدامها كحرف بدل لمطابقة أي رقم. سيتم استخدام الإجابة المطابقة الأولى لتحديد النتيجة وردود الفعل.';
$string['forallanswers'] = 'لجميع الإجابات';
$string['hintoverride'] = 'إذا كانت الحرائق التحقق التلقائي تسمح بمحاولة أخرى ولكن لا تظهر هذا التلميح أو تطبيق هذه العقوبة';
$string['illegalthousandseparator'] = 'لقد استخدمت فاصل آلاف غير قانوني “{$a->thousandssep}” في إجابتك. نحن نقبل فقط الإجابات مع فاصل عشري "{$a->decimalsep} “.';
$string['notenoughanswers'] = 'يتطلب هذا النوع من الأسئلة إجابات {$a} على الأقل';
$string['notolerancehere'] = 'لا يمكنك إدخال التسامح لهذه المباراة أي شيء الجواب';
$string['notvalidnumber'] = 'لم تقم بإدخال رقم بتنسيق معترف به.';
$string['notvalidnumberprepostfound'] = 'الرجاء إدخال رقم صالح ولا شيء آخر.';
$string['options'] = 'خيارات';
$string['pleaseenterananswer'] = 'الرجاء إدخال إجابة.';
$string['pluginname'] = 'مجموعة رقمية متغيرة';
$string['pluginnameadding'] = 'إضافة سؤال مجموعة رقمية متغير';
$string['pluginnameediting'] = 'تحرير سؤال مجموعة رقمية متغير';
$string['pluginname_help'] = 'وردا على سؤال ، يقوم المدعى عليه بتصنيف رقم. يتم اختيار الأرقام المستخدمة في السؤال وتستخدم لحساب الإجابة من مجموعات محددة مسبقا والتي يمكن حسابها مسبقا من التعبيرات الرياضية. يتم حساب جميع التعبيرات في وقت إنشاء السؤال والقيم من وظائف عشوائية هي نفسها لجميع المستخدمين. لسؤال بدون متغيرات ، مع التعبيرات المحسوبة على الطاير ومع قيم عشوائية مختلفة لكل مستخدم ، راجع نوع السؤال \'variable numeric\'.';
$string['pluginname_link'] = 'سؤال/نوع/فارنوميريسيت';
$string['pluginnamesummary'] = 'يسمح استجابة رقمية ، يمكن أن يكون السؤال عدة \'variantsRPHTQ @testthistranslatequote .com ، يتم تقييم التعبيرات قبل لكل متغير السؤال';
$string['preandpostfixesignored'] = 'تم تصنيف الجزء العددي فقط من إجابتك.';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لمجموعة رقمية المتغير بتخزين أي بيانات شخصية.';
$string['questiontext'] = 'نص السؤال والمتغيرات المتضمنة';
$string['questiontext_help'] = 'يمكنك تضمين أسماء المتغيرات والتعبيرات في نص السؤال ، والتعليقات العامة ، والرد على ردود الفعل وتلميحات سيتم تقييم أي شيء مضمن بين قوسين معقوفين قبل عرضه. على سبيل المثال ، إذا قمت بإدخال ، على سبيل المثال ، [[a]] ، فسيتم عرض قيمة المتغير a. [log (a)] سيعرض سجل a. يمكنك أيضًا تحديد كيفية عرض النتيجة باستخدام رموز printf. على سبيل المثال [[a ، .3e]] سوف يعرض قيمة في التدوين العلمي مع 4 أرقام هامة.';
$string['randomseed'] = 'سلسلة لتكون بمثابة البذور للعشوائية';
$string['recalculatenow'] = 'إعادة الحساب الآن';
$string['requirescinotation'] = 'تتطلب تدوين علمي';
$string['sigfigs'] = 'أرقام هامة';
$string['syserrorpenalty'] = 'لكل خصم خطأ';
$string['unspecified'] = 'غير محدد';
$string['usesuperscript'] = 'استخدام إدخال النص الفائق';
$string['varheader'] = 'متغير {no}';
$string['variables'] = 'المتغيرات';
$string['variant'] = 'قيمة البديل {$a}';
$string['variants'] = 'قيمة المتغيرات';
$string['variants_help'] = 'أدخل قيم \'Predefined variables\' هنا أو إذا كان هذا هو ، سترى القيم المحسوبة المعروضة هنا. بالنسبة لمتغير محدد مسبقًا ، يجب إدخال قيمة لمتغير سؤال واحد على الأقل ولجميع المتغيرات المحددة مسبقًا ، يجب عليك ملء عدد متساو من المربعات. يحدد Moodle تلقائيًا عدد المتغيرات التي يمتلكها السؤال من خلال رؤية عدد قيم المتغير للمتغيرات المحددة مسبقًا التي تم ملؤها ، أو إذا لم تكن هناك متغيرات محددة مسبقًا محسوبة فقط ، فإننا نفترض 5 متغيرات سؤال. لم يكن لديك لملء الفراغات الأخيرة ، فهي هناك بالنسبة لك لإضافة المزيد من القيم للمتغيرات على السؤال ، إذا لزم الأمر.';
$string['varname'] = 'الاسم أو التعيين';
$string['varname_help'] = 'بالنسبة إلى \'Predefined variable\' ، يمكنك إدخال اسم متغير فقط هنا على سبيل المثال. ثم أدخل قيم هذا المتغير لكل متغير سؤال أدناه. أو لـ \'Calculated variable\' أدخل اسم متغير وقم بتعيينه قيمة من تعبير على سبيل المثال: المتغير المحدد سابقا). إذا تركت هذا الحقل فارغًا ، فسيتم تجاهل أي قيم أدناه.';
$string['varnumericset'] = 'مجموعة رقمية متغيرة';
$string['varnumericset_help'] = 'وردا على سؤال ، يقوم المدعى عليه بتصنيف رقم. يتم اختيار الأرقام المستخدمة في السؤال وتستخدم لحساب الإجابة من مجموعات محددة مسبقا والتي يمكن حسابها مسبقا من التعبيرات الرياضية. يتم حساب جميع التعبيرات في وقت إنشاء السؤال والقيم من وظائف عشوائية هي نفسها لجميع المستخدمين. لسؤال بدون متغيرات ، مع التعبيرات المحسوبة على الطاير ومع قيم عشوائية مختلفة لكل مستخدم ، راجع نوع السؤال \'variable numeric\'.';
$string['varnumericset_link'] = 'سؤال/نوع/فارنوميريسيت';
$string['varnumericsetsummary'] = 'يسمح استجابة رقمية ، يمكن أن يكون السؤال عدة \'variantsRPHTQ @testthistranslatequote .com ، يتم تقييم التعبيرات قبل لكل متغير السؤال';
$string['vartypecalculated'] = 'متغير محسوب';
$string['vartypepredefined'] = 'متغير محدد مسبقًا';
$string['youmustprovideavalueforallvariants'] = 'يرجى ملء عدد متساو من الفراغات لجميع المتغيرات المحددة مسبقا ، أي. قيمة لكل متغير محدد مسبقا لجميع المتغيرات الأسئلة التي تحتاجها.';
$string['youmustprovideavalueforatleastonevariant'] = 'يجب توفير قيمة هنا.';
