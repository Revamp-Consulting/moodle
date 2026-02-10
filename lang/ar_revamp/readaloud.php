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

$string['accadjust'] = 'تعديل ثابت.';
$string['accadjust_details'] = 'هذا هو عدد أخطاء القراءة لتعويض علامات WPM ل. إذا تم ضبط WPM على “ثابت” فسيتم استخدام هذه القيمة لتعويض WPM acores. هذه طريقة للتخفيف من أخطاء النسخ الآلي.';
$string['accadjust_help'] = 'يجب أن يتوافق هذا المعدل بقدر الإمكان مع متوسط خطأ النسخ الآلي المقدر للمرور.';
$string['accadjustmethod'] = 'ضبط WPM (AI)';
$string['accadjustmethod_details'] = 'ضبط درجة WPM عن طريق تجاهل ، أو خصم بعض ، أخطاء القراءة التي وجدت من قبل منظمة العفو الدولية. الافتراضي \'No adjustment\' يطرح كافة أخطاء القراءة من النتيجة WPM النهائية.';
$string['accadjustmethod_help'] = 'لضبط WPM يمكننا: أبدا ضبط ، ضبط بمبلغ ثابت ، أو تجاهل الأخطاء عند حساب WPM';
$string['accmethod_auto'] = 'جرأة السيارات';
$string['accmethod_fixed'] = 'الضبط حسب المبلغ الثابت';
$string['accmethod_noerrors'] = 'تجاهل جميع الأخطاء';
$string['accmethod_none'] = 'لا تعديل';
$string['accuracy'] = 'دقة';
$string['accuracy_p'] = 'Acc (%)';
$string['activitylink'] = 'الارتباط بالنشاط التالي';
$string['activitylink_help'] = 'لتوفير رابط بعد محاولة نشاط آخر في الدورة ، حدد النشاط من القائمة المنسدلة.';
$string['activitylinkname'] = 'متابعة النشاط التالي: {$a}';
$string['adjustedaccuracy_p'] = '(نسبة مئوية)';
$string['adjustedgrade_p'] = 'الرتبة (النسبة المئوية)';
$string['adjustedwpm'] = 'Adj. WPM';
$string['aigradenow'] = 'تصنيف منظمة العفو الدولية';
$string['allowearlyexit'] = 'يمكن الخروج في وقت مبكر';
$string['allowearlyexit_defaultdetails'] = 'يضبط الإعداد الافتراضي لـ allow_after_exit. يمكن تجاوزها على مستوى النشاط. إذا كان صحيحا ، allow_after_exit يعني أنه يمكن للطلاب الانتهاء قبل الحد الزمني ، عن طريق الضغط على زر إنهاء. يتم حساب WPM باستخدام وقت التسجيل.';
$string['allowearlyexit_details'] = 'إذا تم فحص الطلاب يمكن الانتهاء قبل الحد الزمني ، عن طريق الضغط على زر النهاية. يتم حساب WPM باستخدام وقت التسجيل.';
$string['alternatives'] = 'البدائل';
$string['apisecret'] = 'بودل أبي سر';
$string['apisecret_details'] = 'سر أبي بودل. < a href = "https://support.poodll.com/support/solutions/articles/19000083076-cloud-poodll-api-secret">لمزيد</a> من التفاصيل';
$string['apiuser'] = 'مستخدم واجهة برمجة تطبيقات Poodll';
$string['apiuser_details'] = 'اسم مستخدم حساب Poodll الذي يأذن Poodll على هذا الموقع.';
$string['appauthorised'] = 'مصرح بودل قراءة بصوت عال لهذا الموقع.';
$string['appnotauthorised'] = 'بودل قراءة بصوت عال غير مصرح لهذا الموقع.';
$string['attemptsbyuserheading'] = 'تقرير محاولات المستخدم';
$string['attemptsheading'] = 'تقرير المحاولات';
$string['attemptsperpage'] = 'محاولات لإظهار كل صفحة:';
$string['attemptsreport'] = 'تقرير المحاولات';
$string['audiofile'] = 'سمعي';
$string['awsregion'] = 'منطقة AWS';
$string['backtotop'] = 'العودة إلى البداية';
$string['basicheading'] = 'التقرير الأساسي';
$string['basicreport'] = 'التقرير الأساسي';
$string['beginreading'] = 'بدء القراءة';
$string['cannotgradenow'] = '-';
$string['credentialsinvalid'] = 'تعذر استخدام مستخدم واجهة برمجة التطبيقات والسر الذي تم إدخاله للحصول على الوصول. الرجاء التحقق منهما.';
$string['currenterrorestimate'] = 'تقدير الخطأ الحالي: {$a}';
$string['defaultfeedback'] = 'شكرا على القراءة يرجى التحلي بالصبر حتى يتم تقييم محاولتك.';
$string['defaultsettings'] = 'الإعدادات الافتراضية';
$string['defaultwelcome'] = 'لبدء النشاط ، اختبر الميكروفون أولاً. عندما نتمكن من سماع الصوت من الميكروفون الخاص بك ، سيظهر زر البدء. بعد الضغط على زر البداية ، سيظهر ممر القراءة. قراءة المقطع بصوت عال كما هو واضح كما يمكنك.';
$string['deletealluserdata'] = 'حذف كافة بيانات المستخدم';
$string['deleteattemptconfirm'] = 'هل تريد بالتأكيد حذف هذه المحاولة ؟';
$string['displaysubs'] = '{$a->subscriptionname}: تنتهي صلاحيتها {$a->expiredate}';
$string['doaigrade'] = 'تصنيف منظمة العفو الدولية';
$string['doclear'] = 'مسح كل العلامات';
$string['done'] = 'تم';
$string['dospotcheck'] = 'فحص سبوت';
$string['dublin'] = 'دبلن ، أيرلندا';
$string['enableai'] = 'تمكين الذكاء الاصطناعي';
$string['enableai_details'] = 'يمكن لـ Read Aloud تقييم نتائج محاولة طالب باستخدام الذكاء الاصطناعي.';
$string['enabletts'] = 'تمكين تحويل النص إلى كلام (تجريبي)';
$string['enabletts_details'] = 'تحويل النص إلى كلام غير مطبق حاليا';
$string['en-au'] = 'الإنجليزية (Aus.)';
$string['en-uk'] = 'الإنجليزية (المملكة المتحدة)';
$string['en-us'] = 'الإنجليزية (الولايات المتحدة)';
$string['errorheader'] = 'خطأ';
$string['es-us'] = 'الإسبانية (الولايات المتحدة)';
$string['evaluationview'] = 'عرض التقييم';
$string['evaluationview_details'] = 'ما الذي يجب عرضه للطلاب بعد محاولتهم الحصول على تقييم';
$string['exceededattempts'] = 'لقد أكملت الحد الأقصى لمحاولات {$a}.';
$string['expiredays'] = 'أيام للاحتفاظ بالملف';
$string['exportexcel'] = 'تصدير إلى CSV';
$string['feedbackheader'] = 'تم الانتهاء';
$string['feedbacklabel'] = 'رسالة ردود الفعل';
$string['feedbacklabel_details'] = 'النص الافتراضي الذي سيتم عرضه في حقل الملاحظات عند إنشاء نشاط جديد للقراءة بصوت عال.';
$string['forever'] = 'لا تنتهي صلاحيتها';
$string['frankfurt'] = 'فرانكفورت ، ألمانيا (لا يوجد منظمة العفو الدولية)';
$string['fr-ca'] = 'الفرنسية (علبة)';
$string['gotnosound'] = 'لم نستطع سماعك. الرجاء التحقق من الأذونات والإعدادات الخاصة بالميكروفون والمحاولة مرة أخرى.';
$string['grade'] = 'درجة';
$string['gradeaverage'] = 'متوسط درجة جميع المحاولات';
$string['gradehighest'] = 'أعلى محاولة التهديف';
$string['gradelatest'] = 'نتيجة من آخر محاولة';
$string['gradelowest'] = 'أدنى محاولة تسجيل';
$string['gradenone'] = 'بدون درجة';
$string['gradenow'] = 'الصف الآن';
$string['gradenowtitle'] = 'التصنيف: {$a}';
$string['gradeoptions'] = 'خيارات الدرجات';
$string['grade_p'] = 'الدرجة (%)';
$string['grader'] = 'تصنيف حسب';
$string['grader_ai'] = 'منظمة العفو';
$string['grader_human'] = 'بشري';
$string['grader_ungraded'] = 'غير مصنفة';
$string['gradesadmin'] = 'آلة الدرجات الإدارية';
$string['gradesadmininstructions'] = 'في هذه الصفحة ، يمكنك إعادة تقييم جميع تقييمات الجهاز ، وهو أمر جيد يجب القيام به إذا قمت بتغيير البدائل لهذا المقطع. إذا قمت بتمكين الدرجات الآلية ، يمكنك أيضًا دفع الدرجات المعدلة إلى gradebook.';
$string['gradesadmintitle'] = 'إدارة الدرجات الآلية';
$string['gradethisattempt'] = 'تصنيف هذه المحاولة';
$string['grading'] = 'تصنيف';
$string['gradingbutton'] = 'وضع الدرجات';
$string['gradingbyuserheading'] = 'تصنيف جميع المحاولات ل: {$a}';
$string['gradingheading'] = 'تصنيف أحدث المحاولات لكل مستخدم.';
$string['humanevaluatedmessage'] = 'تم تصنيف المحاولة الأخيرة من قبل معلمك ويتم عرض النتائج أدناه.';
$string['humanpostattempt'] = 'عرض التقييم (بشري)';
$string['humanpostattempt_details'] = 'ماذا تظهر للطلاب بعد أن حاولوا وتلقى تقييما إنسانيا';
$string['id'] = 'هو';
$string['itemsperpage'] = 'عناصر لكل صفحة';
$string['itemsperpage_details'] = 'هذا يحدد عدد الصفوف التي سيتم عرضها في التقارير أو قوائم المحاولات.';
$string['london'] = 'لندن ، المملكة المتحدة (لا يوجد منظمة العفو الدولية)';
$string['machineevaluatedmessage'] = 'تم تصنيف المحاولة الأخيرة <i>تلقائيًا</i> ويتم عرض النتائج أدناه.';
$string['machinegrademachine'] = 'استخدام الإنسان أو آلة قالة. للدرجة';
$string['machinegrademethod'] = 'تصنيف الإنسان/آلة';
$string['machinegrademethod_help'] = 'استخدام التقييمات الآلية أو التقييمات البشرية كدرجات في كتاب الصف.';
$string['machinegradenone'] = 'أبدا استخدام آلة إيفال. للصف';
$string['machinegradespushed'] = 'دفعت بنجاح الدرجات إلى gradebook';
$string['machinegrading'] = 'عمليات التقييم الآلية';
$string['machinegradingbyuserheading'] = 'محاولات تقييم الجهاز ل: {$a}';
$string['machinegradingheading'] = 'آلة تقييم أحدث محاولة لكل مستخدم.';
$string['machinepostattempt'] = 'عرض التقييم (الجهاز)';
$string['machinepostattempt_details'] = 'ما الذي يجب عرضه على الطلاب بعد محاولتهم الحصول على تقييم الآلة';
$string['machineregradeall'] = 'إعادة آلة تقييم جميع المحاولات';
$string['machineregraded'] = 'تمت إعادة تصنيف محاولات {$a->done} بنجاح. تخطي محاولات {$a->skipped}.';
$string['maxattempts'] = 'الحد الأقصى للمحاولات';
$string['mingrade'] = 'الحد الأدنى للدرجة';
$string['mingradedetails'] = 'الحد الأدنى للدرجة المطلوبة “لإكمال” هذا النشاط.';
$string['mistakes'] = 'الأخطاء';
$string['modulename'] = 'قراءة بصوت عال';
$string['modulename_help'] = 'ReadAloud هو نشاط مصمم لمساعدة المعلمين في تقييم طلاقة الطلاب في القراءة. يقرأ الطلاب مقطع ، وضعه المعلم ، في ميكروفون. في وقت لاحق المعلم يمكن وضع علامة على الكلمات على أنها غير صحيحة والحصول على درجات WCPM الطالب (الكلمات الصحيحة في الدقيقة).';
$string['modulenameplural'] = 'قراءة الألود';
$string['name'] = 'اسم';
$string['ng'] = 'غير موافق';
$string['noapisecret'] = 'لم يتم إدخال أي سر لواجهة برمجة التطبيقات. لن تعمل القراءة بصوت عال بشكل صحيح.';
$string['noapiuser'] = 'لم يتم إدخال أي مستخدم API. لن تعمل القراءة بصوت عال بشكل صحيح.';
$string['noattemptsregrade'] = 'لا محاولات لإعادة التصنيف';
$string['nodataavailable'] = 'لا توجد بيانات متوفرة حتى الآن';
$string['notgradedyet'] = 'تم استلام طلبك ، ولكن لم يتم تصنيفك بعد';
$string['notimelimit'] = 'لا يوجد حد زمني';
$string['notok'] = 'غير موافق';
$string['notokenincache'] = 'تحديث لعرض معلومات الترخيص. اتصل بدعم Poodll إذا كانت هناك مشكلة.';
$string['ok'] = 'طيب';
$string['onemin'] = '1 دقيقة';
$string['oneminxsecs'] = 'دقيقة واحدة {$a} ثانية';
$string['ottawa'] = 'أوتاوا ، كندا (بطيئة)';
$string['overview'] = 'لمحة عامة';
$string['overview_help'] = 'تعليمات نظرة عامة';
$string['passagelabel'] = 'ممر القراءة';
$string['pluginadministration'] = 'إدارة قراءة بصوت عال';
$string['pluginname'] = 'نشاط القراءة بصوت عال';
$string['postattempt_eval'] = 'إظهار مرور ، والتقييم (عشرات)';
$string['postattempt_evalerrors'] = 'إظهار مرور وتقييم (عشرات) والأخطاء';
$string['postattemptheader'] = 'خيارات محاولة النشر';
$string['postattempt_none'] = 'عرض المقطع. Don\'t عرض التقييم أو الأخطاء.';
$string['preview'] = 'معاينة';
$string['privacy:metadata'] = 'المساعد بودل قراءة بصوت عال لا تخزين البيانات الشخصية.';
$string['privacy:metadata:accuracy'] = 'درجة الدقة للمحاولة';
$string['privacy:metadata:aitable'] = 'يخزن الدرجات وبيانات المستخدم الأخرى المرتبطة بمحاولة القراءة بصوت عالٍ كما يتم تقييمها بواسطة الجهاز.';
$string['privacy:metadata:attemptid'] = 'المعرف الفريد للمستخدمين محاولة القراءة بصوت عال.';
$string['privacy:metadata:attempttable'] = 'يخزن الدرجات وبيانات المستخدم الأخرى المرتبطة بمحاولة القراءة بصوت عال.';
$string['privacy:metadata:cloudpoodllcom'] = 'يخزن البرنامج المساعد ReadAloud التسجيلات في دلاء AWS S3 عبر cloud.poodll.com.';
$string['privacy:metadata:cloudpoodllcom:userid'] = 'يتضمن البرنامج المساعد ReadAloud المستخدم مودل في عناوين المواقع من التسجيلات والنصوص';
$string['privacy:metadata:errorcount'] = 'عدد أخطاء القراءة للمحاولة';
$string['privacy:metadata:filename'] = 'عناوين المواقع ملف التسجيلات المقدمة.';
$string['privacy:metadata:fulltranscriptpurpose'] = 'النصوص الكاملة للتسجيلات.';
$string['privacy:metadata:readaloudid'] = 'المعرف الفريد لمثيل نشاط قراءة بصوت عال.';
$string['privacy:metadata:sessionendword'] = 'موقف الكلمة الأخيرة للمحاولة';
$string['privacy:metadata:sessionerrors'] = 'أخطاء القراءة للمحاولة';
$string['privacy:metadata:sessionscore'] = 'درجة الجلسة للمحاولة';
$string['privacy:metadata:sessiontime'] = 'وقت الجلسة (وقت التسجيل) للمحاولة';
$string['privacy:metadata:timemodified'] = 'تم تعديل المحاولة الأخيرة للمحاولة';
$string['privacy:metadata:transcriptpurpose'] = 'تسجيل النصوص القصيرة.';
$string['privacy:metadata:userid'] = 'معرف المستخدم لمحاولة القراءة بصوت عال';
$string['privacy:metadata:wpm'] = 'درجة الكلمات في الدقيقة للمحاولة';
$string['processing'] = 'معالجة';
$string['pushmachinegrades'] = 'دفع تقييمات الجهاز إلى gradebook';
$string['quickgrade'] = 'الصف السريع';
$string['rawaccuracy_p'] = 'Acc (%)';
$string['rawgrade_p'] = 'الدرجة (%)';
$string['rawwpm'] = 'WPM';
$string['readaloud'] = 'ريدالوود';
$string['readaloud:addinstance'] = 'إضافة قراءة جديدة بصوت عال';
$string['readaloudfieldset'] = 'مجموعة حقول المثال المخصصة';
$string['readaloud:itemedit'] = 'تحرير العناصر';
$string['readaloud:itemview'] = 'عرض العناصر';
$string['readaloud:manage'] = 'يمكن إدارة مثيلات القراءة بصوت عال';
$string['readaloud:manageattempts'] = 'يمكن إدارة محاولات القراءة بصوت عال';
$string['readaloudname'] = 'قراءة بصوت عال';
$string['readaloudname_help'] = 'هذا هو محتوى تلميح الأدوات المساعدة المقترن بحقل readaloudname. يتم دعم بناء الجملة Markdown.';
$string['readaloud:preview'] = 'يمكن معاينة أنشطة القراءة بصوت عال';
$string['readaloudsettings'] = 'إعدادات قراءة الصوت';
$string['readaloud:submit'] = 'يمكن إرسال محاولات القراءة بصوت عال';
$string['readaloudtask'] = 'مهمة القراءة بصوت عال';
$string['readaloud:tts'] = 'يمكن استخدام نص إلى كلام (tts)';
$string['readaloud:view'] = 'معاينة القراءة بصوت عال';
$string['reattempt'] = 'حاول مرة أخرى';
$string['recordingaiheader'] = 'خيارات التسجيل والذكاء الاصطناعي';
$string['refreshtoken'] = 'تحديث معلومات الترخيص';
$string['region'] = 'منطقة AWS';
$string['regrade'] = 'إعادة التصنيف';
$string['reports'] = 'تقارير';
$string['returntogradinghome'] = 'العودة إلى أعلى الدرجات';
$string['returntomachinegradinghome'] = 'العودة إلى أعلى التقييمات الآلية';
$string['returntoreports'] = 'العودة إلى التقارير';
$string['review'] = 'مراجعة';
$string['saopaulo'] = 'ساو باولو ، البرازيل (لا يوجد منظمة العفو الدولية)';
$string['saveandnext'] = 'حفظ... والتالي';
$string['showingattempt'] = 'محاولة إظهار: {$a}';
$string['showingmachinegradedattempt'] = 'آلة تقييم محاولة ل: {$a}';
$string['someadminsetting'] = 'بعض إعدادات المسؤول';
$string['someadminsetting_details'] = 'مزيد من المعلومات حول بعض إعدادات المشرف';
$string['someinstancesetting'] = 'بعض إعدادات المثيل';
$string['someinstancesetting_details'] = 'المزيد حول بعض إعدادات المثيل';
$string['spotcheckbutton'] = 'وضع الفحص الموضعي';
$string['submitted'] = 'المقدمة';
$string['sydney'] = 'سيدني ، أستراليا';
$string['targetwpm'] = 'الهدف WPM';
$string['targetwpm_details'] = 'الهدف الافتراضي WPM. يتم احتساب درجة الطلاب لgradebook باستخدام هذه القيمة كأقصى درجة. إذا كانت درجة WPM تساوي ، أو أكبر من الهدف WPM ، فإنها سوف يسجل 100 ٪. يمكن أيضًا تعيين WPM الهدف على مستوى مثيل النشاط.';
$string['targetwpm_help'] = 'النتيجة الهدف WPM. يتم احتساب درجة الطلاب لgradebook باستخدام هذه القيمة كأقصى درجة. إذا كانت درجة WPM تساوي ، أو أكبر من الهدف WPM ، فإنها سوف يسجل 100 ٪.';
$string['timecreated'] = 'الوقت الذي تم إنشاؤه';
$string['timelimit'] = 'الحد الزمني';
$string['tokyo'] = 'طوكيو ، اليابان (لا يوجد منظمة العفو الدولية)';
$string['totalattempts'] = 'محاولات';
$string['transcript'] = 'نسخة';
$string['transcriptcheckbutton'] = 'وضع فحص النص';
$string['ttslanguage'] = 'لغة المرور';
$string['unlimited'] = 'غير محدود';
$string['uploadconverterror'] = 'حدث خطأ أثناء نشر الملف إلى الخادم. لم يتم استلام طلبك. الرجاء تحديث الصفحة والمحاولة مرة أخرى.';
$string['useast1'] = 'شرق الولايات المتحدة';
$string['username'] = 'مستخدم';
$string['view'] = 'منظر';
$string['viewgradesadmin'] = 'مشرف الدرجات';
$string['viewgrading'] = 'عرض الدرجات';
$string['viewmachinegrading'] = 'تقييم الجهاز';
$string['viewreports'] = 'عرض التقارير';
$string['welcomelabel'] = 'رسالة ترحيبية';
$string['welcomelabel_details'] = 'النص الافتراضي لإظهاره في حقل الترحيب عند إنشاء نشاط جديد للقراءة بصوت عال.';
$string['wpm'] = 'WPM';
$string['xmins'] = '{$a} دقيقة';
$string['xminsecs'] = '{$a->minutes} دقيقة {$a->seconds} ثانية';
$string['xsecs'] = '{$a} ثانية';

// Text not changed
$string['deletenow'] = '';  // Not Translated
