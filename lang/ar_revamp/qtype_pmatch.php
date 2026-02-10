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
$string['addmoresynonymblanks'] = 'الفراغات ل {no} المزيد من المرادفات';
$string['allowsubscript'] = 'السماح باستخدام الاكتتاب';
$string['allowsuperscript'] = 'السماح باستخدام النص الفائق';
$string['amatiwsurl'] = 'عنوان URL لخدمة الويب الخاص بـ Amati';
$string['amatiwsurl_desc'] = 'عنوان URL لخدمة ويب Amati';
$string['answer'] = 'الإجابة: {$a}';
$string['answeringoptions'] = 'خيارات إدخال الإجابات';
$string['answermustbegiven'] = 'يجب إدخال إجابة إذا كان هناك درجة أو ردود فعل.';
$string['answerno'] = 'الرد {$a}';
$string['answeroptions'] = 'خيارات الإجابة';
$string['anyotheranswer'] = 'أي إجابة أخرى';
$string['applydictionarycheck'] = 'التدقيق الإملائي للطالب';
$string['caseno'] = 'لا ، القضية غير مهمة';
$string['casesensitive'] = 'حساسية الحالة';
$string['caseyes'] = 'نعم ، يجب أن تتطابق الحالة';
$string['combinedcontrolnamepmatch'] = 'إدخال النص';
$string['converttospace'] = 'تحويل الأحرف التالية إلى مسافة';
$string['correctanswers'] = 'الإجابات الصحيحة';
$string['env_dictmissing'] = 'تم تثبيت قاموس التدقيق الإملائي المفقود {$a->langforspellchecker} للغة المثبتة {$a->humanfriendlylang}.';
$string['env_dictmissing2'] = 'حاول طالب التدقيق الإملائي في اللغة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com. ولكن لم يتم تثبيت قاموس aspell لهذه اللغة.';
$string['env_dictok'] = 'يتم تثبيت قاموس التدقيق الإملائي {$a->langforspellchecker} للغة المثبتة {$a->humanfriendlylang}.';
$string['environmentcheck'] = 'فحوصات البيئة لنوع السؤال pmatch';
$string['env_peclnormalisationmissing'] = 'يبدو أن حزمة PECL لـ Unicode Normalizer لا يتم تثبيتها بشكل صحيح';
$string['env_peclnormalisationok'] = 'يبدو أن حزمة PECL لـ Unicode Normalizer مثبتة بشكل صحيح';
$string['env_pspellmissing'] = 'يبدو أن مكتبة Pspell غير مثبتة بشكل صحيح';
$string['env_pspellok'] = 'يبدو أن مكتبة Pspell مثبتة بشكل صحيح';
$string['errorfilecell'] = 'يتطلب الملف صفين على الأقل (الصف الأول هو صف الرأس ، الصف الثاني فصاعدًا للردود).';
$string['errorfilecolumnbigger'] = 'يحتوي الملف على أكثر من عمودين. الرجاء فقط تضمين العلامة المتوقعة والاستجابة.';
$string['errorfilecolumnless'] = 'يتطلب الملف عمودين على الأقل (العمود الأول للعلامات المتوقعة ، العمود الثاني للردود).';
$string['errorfileformat'] = 'يجب أن يكون الملف بتنسيق .csv.';
$string['errors'] = 'الرجاء إصلاح المشاكل التالية: {$a}';
$string['err_providepmatchexpression'] = 'يجب توفير تعبير pmatch هنا.';
$string['extenddictionary'] = 'إضافة هذه الكلمات إلى القاموس';
$string['filloutoneanswer'] = 'استخدم بناء جملة مطابقة النمط لوصف الإجابات الصحيحة. يجب عليك تقديم إجابة واحدة على الأقل. لن يتم استخدام الإجابات التي تركت فارغة. سيتم استخدام الإجابة المطابقة الأولى لتحديد النتيجة وردود الفعل.';
$string['forcelength'] = 'إذا كانت الإجابة أكثر من 20 كلمة';
$string['forcelengthno'] = 'عدم إصدار تحذير';
$string['forcelengthyes'] = 'تحذير من أن الإجابة طويلة جدا ودعوة المستجيب لتقصير ذلك';
$string['ie_illegaloptions'] = 'خيارات غير قانونية في التعبير “تطابق<strong><em>{$a}</em></strong>()”.';
$string['ie_lastsubcontenttypeorcharacter'] = 'أو يجب ألا ينتهي الحرف الفرعي في "{$a} “.';
$string['ie_lastsubcontenttypeworddelimiter'] = 'يجب ألا ينتهي حرف محدد كلمة المحتوى الفرعي "{$a} “.';
$string['ie_missingclosingbracket'] = 'قوس إغلاق مفقود في جزء التعليمات البرمجية "{$a} “.';
$string['ie_nofullstop'] = 'لا يُسمح بأحرف التوقف الكاملة في تعبيرات pmatch. (النقاط العشرية في منتصف الأرقام على ما يرام.)';
$string['ie_nomatchfound'] = 'خطأ في رمز مطابقة النمط.';
$string['ie_unrecognisedexpression'] = 'تعبير غير معروف.';
$string['ie_unrecognisedsubcontents'] = 'محتوى فرعي غير معروف في جزء التعليمات البرمجية "{$a} “.';
$string['inputareatoobig'] = 'منطقة الإدخال المحددة من قبل “{$a}” كبيرة جدا. يقتصر حجم مساحة الإدخال على عرض 150 حرفًا وارتفاع 100 حرفًا.';
$string['minresponses'] = 'الحد الأدنى لعدد الردود';
$string['minresponses_desc'] = 'الحد الأدنى لعدد الردود ملحوظ التي ينبغي تحميلها من أجل نظام Amati لتوليد القواعد';
$string['nomatchingsynonymforword'] = 'لم يتم إدخال مرادفات للكلمة. احذف الكلمة أو أدخل مرادفا لها.';
$string['nomatchingwordforsynonym'] = 'لم تقم بإدخال كلمة أن المرادف يعادل أيضا. حذف المرادف (المرادف) أو أدخل كلمة مكافئة له.';
$string['notenoughanswers'] = 'يتطلب هذا النوع من الأسئلة إجابات {$a} على الأقل';
$string['pleaseenterananswer'] = 'الرجاء إدخال إجابة.';
$string['pluginname'] = 'مطابقة النمط';
$string['pluginnameadding'] = 'إضافة سؤال مطابق للنمط';
$string['pluginnameediting'] = 'تحرير سؤال مطابق للنمط';
$string['pluginname_help'] = 'ردا على سؤال (قد يتضمن صورة) يقوم المدعى عليه بتصنيف عبارة قصيرة. قد يكون هناك العديد من الإجابات الصحيحة الممكنة ، ولكل منها درجة مختلفة. إذا تم تحديد الخيار “حساس لحالة الأحرف” ، فيمكنك الحصول على درجات مختلفة لـ “Word” أو “word”.';
$string['pluginname_link'] = 'سؤال/نوع/pmatch';
$string['pluginnamesummary'] = 'يسمح باستجابة قصيرة لواحدة أو بضع جمل يتم تصنيفها بمقارنة إجابات نماذج مختلفة ، والتي يتم وصفها باستخدام بناء جملة مطابقة نمط OU\'s.';
$string['privacy:metadata:preference:pagesize'] = 'عدد محاولات السؤال المطابق للنمط لإظهار كل صفحة.';
$string['processingxofy'] = 'معالجة الرد على {$a->row} من {$a->total}:';
$string['repeatedword'] = 'تظهر هذه الكلمة أكثر من مرة في قائمة المرادفات.';
$string['row'] = 'صف';
$string['ruleaccuracy'] = 'بوس = {$a->positive} نغ = {$a->negative}';
$string['ruleaccuracylabel'] = 'دقة';
$string['rulecreationasst'] = 'إظهار/إخفاء مساعد إنشاء القاعدة';
$string['rulecreationtoomanyors'] = 'آسف الكثير من or\'s.';
$string['rulecreationtoomanyterms'] = 'آسف على الكثير من الشروط.';
$string['rulesuggestionbutton'] = 'إنشاء تلقائي لقواعد المطابقة';
$string['rulesuggestiondescriptionnoresponses'] = 'إنشاء قواعد المطابقة تلقائيًا عن طريق تحميل مجموعة من الردود المميزة الموجودة';
$string['rulesuggestionlabel'] = 'اقتراح القاعدة';
$string['savedxresponses'] = 'الردود المحفوظة على {$a}';
$string['showcoverage'] = 'تغطية العرض';
$string['showingresponsesforquestion'] = 'عرض الردود على السؤال المحدد: {$a}';
$string['spellcheckerenchant'] = 'سحر مكتبة التدقيق الإملائي';
$string['spellcheckernull'] = 'لا يوجد تدقيق إملائي متوفر';
$string['spellcheckerpspell'] = 'مكتبة التدقيق الإملائي';
$string['spellcheckertype'] = 'مكتبة التدقيق الإملائي';
$string['spellcheckertype_desc'] = 'أي مكتبة التدقيق الإملائي لاستخدامها. يجب تعيين هذا تلقائيًا إلى القيمة الصحيحة عند التثبيت.';
$string['spellingmistakes'] = 'الكلمات التالية ليست في قاموسنا: {$a}. الرجاء تصحيح تهجيتك.';
$string['subsuponelineonly'] = 'لا يمكن استخدام محرر البرنامج النصي الفرعي/السوبر إلا مع مربع الإدخال سطر واحد عالية.';
$string['synonym'] = 'مرادفات';
$string['synonymcontainsillegalcharacters'] = 'يحتوي المرادف على أحرف غير قانونية.';
$string['synonymsheader'] = 'تحديد المرادفات للكلمات في الإجابات';
$string['synonymsno'] = 'مرادفات {$a}';
$string['testquestionactualmark'] = 'علامة محوسبة';
$string['testquestionbacklink'] = 'الرجوع إلى سؤال الاختبار';
$string['testquestionchangescore'] = 'تغيير النتيجة';
$string['testquestioncorrect'] = 'صحيح';
$string['testquestiondeletedresponses'] = 'تم حذف الردود بنجاح.';
$string['testquestionexpectedfraction'] = 'علامة الإنسان';
$string['testquestionformcancelresponsebutton'] = 'ألغى';
$string['testquestionformdeletecheck'] = 'هل أنت متأكد تماما من أنك تريد حذف هذه الردود تماما ؟';
$string['testquestionformdeletesubmit'] = 'حذف';
$string['testquestionformduplicateresponse'] = 'لا يسمح باستجابات مكررة.';
$string['testquestionformerror_incorrectquestionid'] = 'معرف سؤال غير صحيح ، أو ليس سؤال مطابق للنمط.';
$string['testquestionformheader'] = 'الردود التي تم وضع علامة عليها للتحميل';
$string['testquestionforminfo'] = 'يجب تحميل ملف CSV مع عمودين. يحتوي العمود الأول على العلامة المتوقعة لتلك الاستجابة ، ويجب أن يحتوي العمود الثاني على تلك الاستجابة. يفترض أن يحتوي الصف الأول في الملف على عناوين الأعمدة ، ويتم تجاهله.';
$string['testquestionformnewresponsebutton'] = 'إضافة استجابة جديدة';
$string['testquestionformsaveresponsebutton'] = 'أنقذ';
$string['testquestionformtestsubmit'] = 'اختبار الردود المختارة';
$string['testquestionformtitle'] = 'أداة اختبار الأسئلة المطابقة لنمط';
$string['testquestionformuploadlabel'] = 'الردود التي تم وضع علامة عليها';
$string['testquestionheader'] = 'سؤال الاختبار: {$a}';
$string['testquestionidlabel'] = '#';
$string['testquestionincorrectlymarkedrights'] = 'سالب غاب';
$string['testquestionincorrectlymarkedwrong'] = 'غاب إيجابي';
$string['testquestionmatches'] = 'مباريات';
$string['testquestionresponse'] = 'الرد';
$string['testquestionresponsesthatare'] = 'الردود التي هي';
$string['testquestionresultsheader'] = 'نتائج الاختبار: {$a}';
$string['testquestionresultssummary'] = '(نقاط البيع =<b>{$a->correctlymarkedright}</b>/<b>{$a->humanmarkedright}</b>نغ =<b>+</b>+<b>+</b>أونم<b>=</b>= = =<b>{$a->accuracy}</b>%)';
$string['testquestionruleslabel'] = 'القواعد';
$string['testquestionungraded'] = 'غير متدرج';
$string['testquestionuploadanother'] = 'تحميل ملف آخر';
$string['testquestionuploadresponses'] = 'تحميل هذه الردود';
$string['testquestionuploadrowhastwoitems'] = 'يجب أن يحتوي كل صف على عنصرين بالضبط ، علامة رقمية واستجابة. يحتوي الصف <b>{$a->row}</b> على <b>{$a->items}</b> العنصر (العناصر).';
$string['testquestionuploadrownotvalidutf8'] = 'تحتوي الاستجابة في الصف <b>{$a}</b> على أحرف خاصة غير معروفة. يجب أن يكون الإدخال صالحًا UTF-8.';
$string['testthisquestion'] = 'اختبار هذا السؤال';
$string['testthisquestionnoresmoreponsesrequired'] = 'هناك حاجة إلى المزيد من الردود من أجل اقتراح تلقائي للعمل. هناك ردود {$a->existing} وتحتاج {$a->required}';
$string['testthisquestionnoresponsesfound'] = 'لم يتم العثور على أي ردود.';
$string['testthisquestionnorulesreturned'] = 'ولم تقترح أي قواعد.';
$string['toomanywords'] = 'إجابتك طويلة جدا ، يرجى تحريرها بحيث لا تزيد عن 20 كلمة.';
$string['tryrulecoverage'] = 'تغطية';
$string['tryrulegradeerror'] = 'عذرا ، حاول القاعدة تعمل فقط إذا تم تعيين الصف إلى 100 ٪ أو لا شيء.';
$string['tryrulenogradedresponses'] = 'لا توجد ردود متدرجة ، يرجى تصنيف مجموعة الردود الخاصة بك.';
$string['tryrulenomatch'] = 'لا تتطابق هذه القاعدة مع أي ردود متدرجة.';
$string['tryrulenovalidrule'] = 'هذه القاعدة ليست تعبير pmatch صالح.';
$string['unparseable'] = 'نحن لا نفهم الأحرف أو علامات الترقيم هنا “{$a}”';
$string['wordcontainsillegalcharacters'] = 'يحتوي Word على أحرف غير قانونية.';
$string['wordwithsynonym'] = 'كلمة';
$string['xresponsesduplicated'] = 'تم تكرار الردود التالية على العنوان التالي: {$a}';
$string['xresponsesproblems'] = 'لم يتم حفظ ردود {$a} التالية';
$string['xrulesuggested'] = 'تم اقتراح إجابة (إجابات) جديدة وإضافتها إلى نهاية الإجابات الحالية';
