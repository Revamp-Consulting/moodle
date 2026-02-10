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

$string['choose_users'] = 'اختيار المستخدمين المراد دمجهم';
$string['clear_selection'] = 'مسح تحديد المستخدم الحالي';
$string['cligathering:description'] = 'إدخال أزواج من user\'s معرف لدمج أول واحد في \\ n الثانية. سوف معرف المستخدم الأول (fromid) \'loseRPHTQ @testthistranslatequote .com جميع بياناته لتكون \'migratedRPHTQ @testthistranslatequote .com \\ n في الثانية (toid). سيتضمن المستخدم \'toidRPHTQ @testthistranslatequote .com بيانات من كلا المستخدمين.';
$string['cligathering:fromid'] = 'معرف المستخدم المصدر (fromid):';
$string['cligathering:stopping'] = 'لإيقاف الدمج ، Ctrl + C أو النوع -1 إما في الحقول fromid أو toid.';
$string['cligathering:toid'] = 'معرف المستخدم المستهدف (toid):';
$string['dbko_no_transactions'] = '<strong>فشل الدمج! محرك قاعدة البيانات <br/>الخاص بك لا يدعم المعاملات .</strong> لذلك ، <strong>تم تحديث</strong>قاعدة البيانات الخاصة بك. قد تكون حالة قاعدة البيانات غير متناسقة. <br/>ولكن ، نلقي نظرة على سجل دمج ، ويرجى إبلاغ عن الخطأ لمطوري البرنامج المساعد. سوف تحصل على حل في وقت قصير. بعد تحديث البرنامج المساعد إلى الإصدار الأخير ، والتي سوف تشمل الحل لهذه المشكلة ، كرر إجراء الدمج لإكماله بنجاح.';
$string['dbko_transactions'] = '<strong>فشل الدمج! محرك قاعدة البيانات <br/>الخاص بك يدعم المعاملات .</strong> لذلك ، تم التراجع عن المعاملة الحالية بأكملها ولم يتم <strong>إجراء أي تعديل على قاعدة البيانات الخاصة بك</strong>.';
$string['dbok'] = 'دمج ناجح';
$string['deleted'] = 'تم حذف المستخدم مع معرف {$a}';
$string['errordatabase'] = 'خطأ: نوع قاعدة البيانات {$a} غير معتمد.';
$string['error_return'] = 'العودة إلى نموذج البحث';
$string['errorsameuser'] = 'محاولة دمج نفس المستخدم';
$string['errortransactionsonly'] = 'خطأ: المعاملات مطلوبة ، ولكن نوع قاعدة البيانات {$a} لا يدعمها. إذا لزم الأمر ، يمكنك السماح بدمج المستخدمين دون المعاملات. يرجى مراجعة إعدادات البرنامج المساعد لإعدادها وفقا لذلك.';
$string['eventusermergedfailure'] = 'فشل الدمج';
$string['eventusermergedsuccess'] = 'النجاح في دمج';
$string['excluded_exceptions'] = 'استبعاد الاستثناءات';
$string['excluded_exceptions_desc'] = 'و تشير الخبرة المكتسبة في هذا الموضوع إلى أنه ينبغي استبعاد جميع جداول قواعد البيانات هذه من عملية الدمج. راجع README لمزيد من التفاصيل. <br> لذلك ، لتطبيق سلوك المكون الإضافي الافتراضي ، تحتاج إلى اختيار \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com لاستبعاد كل تلك الجداول من عملية الدمج (مستحسن). <br> إذا كنت تفضل ذلك ، يمكنك استبعاد أي من هذه الجداول وتضمينها في عملية الدمج (غير مستحسن).';
$string['finishtime'] = 'الانتهاء من الدمج على {$a}';
$string['form_description'] = '<p>يمكنك البحث عن المستخدمين هنا إذا كنت don\'t تعرف اسم المستخدم/رقم معرف user\'s. وإلا يمكنك توسيع النموذج لإدخال تلك المعلومات مباشرة. يرجى الاطلاع على تعليمات حول الحقول لمزيد من المعلومات</p>';
$string['form_header'] = 'البحث عن مستخدمين لدمجهم';
$string['header'] = 'دمج اثنين من المستخدمين في حساب واحد';
$string['header_help'] = '<p>بالنظر إلى مستخدم ليتم حذفه والمستخدم للاحتفاظ به ، سيؤدي ذلك إلى دمج بيانات المستخدم المرتبطة بالمستخدم السابق في المستخدم الأخير. لاحظ أنه يجب أن يكون كلا المستخدمين موجودين بالفعل ولن يتم حذف أي حسابات بالفعل. يتم ترك هذه العملية للمسؤول للقيام يدويا. </p> <p><strong>افعل هذا فقط إذا كنت تعرف ما تفعله لأنه غير قابل للانعكاس! </strong></p>';
$string['into'] = 'إلى';
$string['invalid_option'] = 'خيار نموذج غير صالح';
$string['invaliduser'] = 'مستخدم غير صالح';
$string['logid'] = 'لمزيد من الرجوع ، يتم تسجيل هذه النتائج في معرف السجل {$a}.';
$string['logko'] = 'حدث بعض الأخطاء:';
$string['loglist'] = 'كل هذه السجلات هي دمج الإجراءات التي تم القيام بها ، والتي تبين ما إذا كانت على ما يرام:';
$string['logok'] = 'فيما يلي الاستعلامات التي تم إرسالها إلى DB:';
$string['mergeusers'] = 'دمج حسابات المستخدمين';
$string['mergeusersadvanced'] = '<strong>إدخال المستخدم المباشر</strong>';
$string['mergeusersadvanced_help'] = 'هنا يمكنك إدخال الحقول التالية إذا كنت تعرف بالضبط ما المستخدمين الذين تريد دمجهم. <br /><br />انقر على زر “البحث” من أجل التحقق/تأكيد أن المدخلات التي تم إدخالها هي في الواقع المستخدمين.';
$string['mergeusers_confirm'] = 'بعد التأكد من بدء عملية الدمج. <br /><strong>هذا لن يكون عكسها! هل أنت متأكد من أنك تريد المتابعة ؟</strong>';
$string['mergeusers:mergeusers'] = 'دمج حسابات المستخدمين';
$string['mergeusers:view'] = 'دمج حسابات المستخدمين';
$string['merging'] = 'دمج';
$string['newuser'] = 'المستخدم الذي يجب الاحتفاظ به';
$string['newuserid'] = 'معرف المستخدم ليتم الاحتفاظ به';
$string['newuseridonlog'] = 'المستخدم المحتفظ به';
$string['nologs'] = 'لا توجد سجلات دمج حتى الآن.';
$string['no_saveselection'] = 'لم تقم بتحديد مستخدم قديم أو جديد.';
$string['olduser'] = 'المستخدم الذي يجب إزالته';
$string['olduserid'] = 'معرف المستخدم المراد إزالته';
$string['olduseridonlog'] = 'تمت إزالة المستخدم';
$string['pluginname'] = 'دمج حسابات المستخدمين';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي “حسابات المستخدمين” بتخزين أي بيانات شخصية.';
$string['qa_action_delete_fromid'] = 'الاحتفاظ بالمحاولات من المستخدم الجديد';
$string['qa_action_delete_toid'] = 'الحفاظ على محاولات من المستخدم القديم';
$string['qa_action_remain'] = 'لا تفعل شيئا: لا دمج أو حذف';
$string['qa_action_remain_log'] = 'لم يتم تحديث بيانات المستخدم من الجدول <strong>{$a}</strong> .';
$string['qa_action_renumber'] = 'دمج محاولات من كل من المستخدمين وإعادة ترقيم';
$string['qa_chosen_action'] = 'الخيار النشط لمحاولات الاختبار: {$a}.';
$string['qa_grades'] = 'إعادة حساب الدرجات للامتحانات: {$a}.';
$string['quizattemptsaction'] = 'كيفية حل محاولات الاختبار';
$string['quizattemptsaction_desc'] = 'عند دمج محاولات مسابقة قد تكون هناك ثلاث حالات: <ol> <li>المستخدم القديم فقط لديه محاولات اختبار. ستظهر جميع الصور كما لو كانت مصنوعة من قبل المستخدم الجديد. </li> <li>فقط المستخدم الجديد لديه محاولات اختبار. كل شيء صحيح ولا شيء يتم القيام به. </li> <li>كلا المستخدمين لديهم محاولات لنفس الاختبار. <strong>عليك أن تختار ما يجب القيام به في هذه الحالة من الصراع. .</strong> مطلوب منك اختيار أحد الإجراءات التالية: <ul> <li><strong>{$a->renumber}</strong>. يتم دمج محاولات المستخدم القديم مع محاولات المستخدم الجديد وإعادة ترقيمها بحلول الوقت الذي بدأت فيه. </li> <li><strong>{ $و- > delete_fromid}</strong>. تتم إزالة محاولات من المستخدم القديم. يتم الاحتفاظ بمحاولات المستخدم الجديد ، لأن هذا الخيار يعتبرها الأكثر أهمية. </li> <li><strong>{ $و- > delete_toid}</strong>. تتم إزالة محاولات المستخدم الجديد. يتم الاحتفاظ بمحاولات من المستخدم القديم ، لأن هذا الخيار يعتبرها الأكثر أهمية. </li> <li><strong>{$a->remain}</strong> (افتراضيا). لا يتم دمج المحاولات أو حذفها ، تبقى مرتبطة بالمستخدم الذي قام بها. هذا هو الإجراء الأكثر أمانًا ، ولكن دمج المستخدمين من المستخدم A إلى المستخدم B أو B إلى A قد ينتج درجات اختبار مختلفة. </li> </ul> </li> </ol>';
$string['results'] = 'دمج النتائج والسجل';
$string['review_users'] = 'تأكيد دمج المستخدمين';
$string['saveselection_submit'] = 'حفظ التحديد';
$string['searchuser'] = 'البحث عن مستخدم';
$string['searchuser_help'] = 'أدخل اسم المستخدم أو الاسم الأول/الأخير أو عنوان البريد الإلكتروني أو معرف المستخدم للبحث عن المستخدمين المحتملين. يمكنك أيضا تحديد ما إذا كنت تريد فقط البحث من خلال حقل معين.';
$string['starttime'] = 'بدأ الدمج في {$a}';
$string['suspenduser_setting'] = 'إيقاف المستخدم القديم';
$string['suspenduser_setting_desc'] = 'إذا تم تمكينه ، فإنه يقوم بتعليق المستخدم القديم تلقائيًا عند عملية دمج ناجحة ، مما يمنع المستخدم من تسجيل الدخول إلى Moodle (مستحسن). إذا تم تعطيله ، يبقى المستخدم القديم نشطًا. في كلتا الحالتين ، المستخدم القديم لن يكون لديه البيانات ذات الصلة.';
$string['tableko'] = 'الجدول {$a}: تحديث لا بأس!';
$string['tableok'] = 'الجدول {$a}: تحديث موافق';
$string['tableskipped'] = 'لأسباب تسجيل أو أمنية نحن تخطي <strong>{$a}</strong>. <br />لإزالة هذه الإدخالات ، احذف المستخدم القديم بمجرد تشغيل هذا البرنامج النصي بنجاح.';
$string['timetaken'] = 'استغرق دمج {$a} ثانية';
$string['transactions_not_supported'] = 'لمعلوماتك ، قاعدة البيانات الخاصة بك <strong>لا تدعم المعاملات</strong>.';
$string['transactions_setting'] = 'المعاملات المسموح بها فقط';
$string['transactions_setting_desc'] = 'إذا تم تمكين ، دمج المستخدمين لن تعمل على الإطلاق على قواعد البيانات التي لا تدعم المعاملات (مستحسن). تمكين من الضروري التأكد من أن قاعدة البيانات الخاصة بك لا تزال متسقة في حالة دمج الأخطاء. <br />إذا تم تعطيله ، ستقوم دائمًا بتشغيل إجراءات الدمج. في حالة وجود أخطاء ، سيظهر لك سجل الدمج ما هي المشكلة. الإبلاغ عن ذلك إلى أنصار البرنامج المساعد سوف تعطيك حلا باختصار. <br />قبل كل شيء ، تعتبر الجداول الموودل الأساسية وبعض الإضافات طرف ثالث بالفعل من قبل هذا البرنامج المساعد. إذا لم يكن لديك أي الإضافات طرف ثالث في تثبيت مودل الخاص بك ، يمكنك أن تكون هادئة على تشغيل هذا البرنامج المساعد تمكين أو تعطيل هذا الخيار.';
$string['transactions_supported'] = 'لمعلوماتك ، قاعدة البيانات الخاصة بك <strong>تدعم المعاملات</strong>.';
$string['uniquekeynewidtomaintain'] = 'الاحتفاظ ببيانات جديدة user\'s';
$string['uniquekeynewidtomaintain_desc'] = 'في حالة وجود تعارض ، مثل عندما يكون العمود المتصل user.id مفتاحًا فريدًا ، سيحتفظ هذا المكون الإضافي بالبيانات من مستخدم جديد (افتراضيًا). وهذا يعني أيضا أنه يتم حذف البيانات من المستخدم القديم للحفاظ على الاتساق. وإلا ، إذا قمت بإلغاء تحديد هذا الخيار ، سيتم الاحتفاظ بالبيانات من المستخدم القديم.';
$string['usermergingheader'] = '(معرف المستخدم = {$a->id})';
$string['userreviewtable_legend'] = '<b>مراجعة المستخدمين لدمجها</b>';
$string['userselecttable_legend'] = '<b>تحديد المستخدمين المراد دمجهم</b>';
$string['viewlog'] = 'راجع سجلات الدمج';
$string['wronglogid'] = 'السجل الذي تطلبه غير موجود.';
