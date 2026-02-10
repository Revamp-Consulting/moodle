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

$string['allusers'] = 'جميع المستخدمين';
$string['awardedsubject'] = 'إخطار الشهادة الممنوح: {$a->certificate} صادر إلى {$a->student}';
$string['awardedto'] = 'منحت إلى';
$string['bulkaction'] = 'اختيار عملية بالجملة';
$string['bulkbuttonlabel'] = 'إرسل';
$string['bulkview'] = 'العمليات السائبة';
$string['cantdeleteissue'] = 'خطأ في إزالة الشهادات الصادرة';
$string['cantissue'] = 'إصدار الشهادة can\'t ، لأن المستخدم hasn\'t استوفى شروط النشاط';
$string['certificatecopy'] = 'نسخة';
$string['certificateimage'] = 'ملف صورة الشهادة';
$string['certificateimage_help'] = 'هذه هي الصورة التي سيتم استخدامها في الشهادة';
$string['certificatename'] = 'اسم الشهادة';
$string['certificatename_help'] = 'اسم الشهادة';
$string['certificatenot'] = 'لم يتم العثور على مثيل الشهادة البسيط';
$string['certificatetext'] = 'نص الشهادة';
$string['certificatetext_help'] = 'هذا هو النص الذي سيتم استخدامه في الشهادة مرة أخرى ، سيتم استبدال بعض الكلمات الخاصة بمتغيرات مثل اسم الدورة ، اسم student\'s ، الصف... هذه هي: <ul> <li>{USERNAME} - > اسم المستخدم الكامل</li> <li>{COURSENAME} - > اسم الدورة الكاملة (أو اسم الدورة البديلة المحددة)</li> <li>- > المرتبة المرتبة</li> <li>التنسيقة - > تاريخ</li> <li>التنسيق - > المخرجات</li> <li>{TEACHERS} - > قائمة المعلمين {IDNUMBER} - ></li> <li>رقم معرف المستخدم - > اسم المستخدم</li> <li>اول__</li> ________ <li>_</li> ________ <li>_____________</li> <li>_____ testthistranslate.com - > المستخدم ICQ</li> <li>{SKYPE} - > المستخدم سكايب</li> <li>{YAHOO} - > المستخدم ياهو رسول</li> <li>- > المستخدم AIM</li> <li>- > المستخدم MSN</li> <li>و - > المستخدم 1° رقم الهاتف</li> <li>{PHONE2} - > المستخدم 2° رقم الهاتف</li> <li>{INSTITUTION} - > مؤسسة المستخدم</li> و<li>- > قسم المستخدم</li> و<li>- > عنوان المستخدم</li> و - > اسم<li>المستخدم - > مدينة المستخدم</li> <li>{COUNTRY} - > بلد المستخدم</li> <li>{URL} - > المستخدم الصفحة الرئيسية</li> <li>{CERTIFICATECODE} - > نص رمز الشهادة الفريد</li> <li>- > اسم دور المستخدم في الدورة التدريبية</li> <li>- > تاريخ بدء تسجيل المستخدم في الدورة</li> <li>RPHT27 @ testthistranslate.com - > صورة ملف تعريف المستخدم</li> <li>{USERRESULTS} - > نتائج المستخدم (الصف) في أنشطة دورة أخرى</li> <li>{PROFILE_xxxx} - > حقول الملف الشخصي المخصص للمستخدم</li> </ul> من أجل استخدام حقول ملفات تعريف مخصصة يجب عليك استخدام البادئة “PORFILE_" ، على سبيل المثال: قمت بإنشاء مع اسم قصير من “عيد ميلاد” ، لذلك يجب أن تكون علامة النص المستخدمة على الشهادة {PROFILE_BIRTHDAY}. النص يمكن استخدام أتش تي أم أل الأساسية ، الخطوط الأساسية ، الجداول ، ولكن تجنب أي تعريف الموقف.';
$string['certificatetextx'] = 'موضع نص الشهادة الأفقي';
$string['certificatetexty'] = 'موضع نص الشهادة الرأسي';
$string['certificateverification'] = 'التحقق من الشهادة';
$string['certlifetime'] = 'الاحتفاظ بالشهادات الصادرة لـ: (بالأشهر)';
$string['certlifetime_help'] = 'يحدد هذا طول الوقت الذي تريد الاحتفاظ بالشهادات الصادرة. يتم حذف الشهادات التي تم إصدارها أقدم من هذا العمر تلقائيًا.';
$string['code'] = 'رموز';
$string['codex'] = 'الموضع الأفقي لرمز الاستجابة السريعة للشهادة';
$string['codey'] = 'شهادة رمز الاستجابة السريعة الوضع الرأسي';
$string['completedusers'] = 'المستخدمون الذين يستوفون شروط النشاط';
$string['completiondate'] = 'إكمال الدورة التدريبية';
$string['coursegrade'] = 'الصف الدراسي';
$string['coursename'] = 'اسم الدورة البديلة';
$string['coursename_help'] = 'اسم الدورة البديلة';
$string['coursenotfound'] = 'لم يتم العثور على الدورة التدريبية';
$string['coursestartdate'] = 'تاريخ بدء الدورة';
$string['coursetimereq'] = 'الدقائق المطلوبة في الدورة';
$string['coursetimereq_help'] = 'أدخل هنا الحد الأدنى من الوقت ، في دقائق ، أن الطالب يجب أن يتم تسجيل الدخول إلى الدورة قبل أن تكون قادرة على الحصول على الشهادة.';
$string['datefmt'] = 'تنسيق التاريخ';
$string['datefmt_help'] = 'أدخل نمط تنسيق تاريخ PHP صالح (<a href="http://www.php.net/manual/en/function.strftime.php"> تنسيقات التاريخ</a>). أو ، اتركه فارغًا لاستخدام تنسيق اللغة المختارة user\'s.';
$string['defaultcertificatetextx'] = 'موضع النص الأفقي الافتراضي';
$string['defaultcertificatetexty'] = 'موضع النص الرأسي الافتراضي';
$string['defaultcodex'] = 'وضع رمز الاستجابة السريعة الأفقي الافتراضي';
$string['defaultcodey'] = 'موضع رمز QR العمودي الافتراضي';
$string['defaultheight'] = 'الارتفاع الافتراضي';
$string['defaultperpage'] = 'لكل صفحة';
$string['defaultperpage_help'] = 'عدد الشهادات التي سيتم عرضها لكل صفحة (بحد أقصى 200)';
$string['defaultwidth'] = 'العرض الافتراضي';
$string['deleteall'] = 'حذف الكل';
$string['deleteselected'] = 'حذف محدد';
$string['deletissuedcertificates'] = 'حذف الشهادات الصادرة';
$string['delivery'] = 'تسليم';
$string['delivery_help'] = 'اختر هنا كيف تريد أن يحصل طلابك على شهادتهم. <ul> <li>فتح في المتصفح: يفتح الشهادة في نافذة متصفح جديدة. </li> <li>فرض التنزيل: يفتح نافذة تنزيل ملف المتصفح. </li> <li>شهادة البريد الإلكتروني: يؤدي اختيار هذا الخيار إلى إرسال الشهادة إلى الطالب كمرفق بريد إلكتروني. </li> <li>بعد أن يتلقى المستخدم شهادته ، إذا نقروا على رابط الشهادة من الصفحة الرئيسية للدورة ، فسيرى تاريخ استلامه لشهادته وسيتمكنون من مراجعة شهادته المستلمة. </li> </ul>';
$string['designoptions'] = 'خيارات التصميم';
$string['download'] = 'فرض التحميل';
$string['emailcertificate'] = 'إيميل';
$string['emailfrom'] = 'البريد الإلكتروني من الاسم';
$string['emailfrom_help'] = 'اسم نموذج البريد الإلكتروني البديل';
$string['emailothers'] = 'بريد إلكتروني آخر';
$string['emailothers_help'] = 'أدخل عناوين البريد الإلكتروني هنا ، مفصولة بفاصلة ، لأولئك الذين يجب تنبيههم بالبريد الإلكتروني كلما حصل الطلاب على شهادة.';
$string['emailsent'] = 'تم إرسال رسائل البريد الإلكتروني';
$string['emailstudentsubject'] = 'شهادتك على {$a->course}';
$string['emailstudenttext'] = 'مرحبا {$a->username} ، المرفقة هي الشهادة الخاصة بك ل{$a->course}. هذه رسالة آلية - من فضلك لا ترد';
$string['emailteachermail'] = 'تلقى {$a->student} شهادتهم: \'RPHT ، @testthistranslatequote .com ل. يمكنك مراجعته هنا: {$a->url}';
$string['emailteachermailhtml'] = 'تلقى {$a->student} شهادتهم:<i>\'</i>من أجل. يمكنك مراجعته هنا: <a href="{$a->url}">تقرير الشهادة</a>.';
$string['emailteachers'] = 'البريد الإلكتروني للمعلمين';
$string['emailteachers_help'] = 'إذا تم تمكين المعلمين ، ثم يتم تنبيه المعلمين مع البريد الإلكتروني كلما تلقى الطلاب شهادة.';
$string['enablesecondpage'] = 'تمكين الصفحة الخلفية للشهادة';
$string['enablesecondpage_help'] = 'تمكين إصدار الصفحة الخلفية للشهادة ، إذا تم تعطيله ، سيتم طباعة رمز الاستجابة السريعة للشهادة فقط في الصفحة الخلفية (إذا تم تمكين رمز الاستجابة السريعة)';
$string['eventcertificate_verified'] = 'تم التحقق من الشهادة';
$string['eventcertificate_verified_description'] = 'تحقق المستخدم مع معرف {$a->userid} من الشهادة مع معرف {$a->certificateid} ، الصادرة للمستخدم مع معرف {$a- > certiticate_userid}.';
$string['filenotfound'] = 'لم يتم العثور على الملف';
$string['getcertificate'] = 'الحصول على شهادة';
$string['grade'] = 'درجة';
$string['gradefmt'] = 'تنسيق الدرجات';
$string['gradefmt_help'] = 'هناك ثلاثة تنسيقات متوفرة إذا اخترت طباعة درجة على الشهادة: <ul> <li>النسبة المئوية للدرجة: طباعة الصف كنسبة مئوية. </li> <li>درجة النقاط: يطبع قيمة النقطة للدرجة. </li> <li>درجة الحرف: يطبع درجة النسبة المئوية كحرف. </li> </ul>';
$string['gradeletter'] = 'درجة الحروف';
$string['gradepercent'] = 'النسبة المئوية';
$string['gradepoints'] = 'تصنيف النقاط';
$string['height'] = 'ارتفاع الشهادة';
$string['hours'] = 'ساعات';
$string['intro'] = 'مقدمة';
$string['invalidcode'] = 'رمز شهادة غير صالح';
$string['issued'] = 'تم إصداره';
$string['issuedcertificatenotfound'] = 'لم يتم العثور على الشهادة التي تم إصدارها';
$string['issueddate'] = 'تاريخ الإصدار';
$string['issueddownload'] = 'تم تحميل الشهادة التي تم إصدارها [معرف: {$a}]';
$string['issuedview'] = 'الشهادات الصادرة';
$string['issueoptions'] = 'خيارات المشكلة';
$string['keywords'] = 'شهادة, بالطبع, قوات الدفاع الشعبي, موودل';
$string['modulename'] = 'شهادة بسيطة';
$string['modulename_help'] = 'تمكن وحدة نشاط الشهادة البسيطة المعلم من إنشاء شهادة مخصصة يمكن إصدارها للمشاركين الذين استكملوا متطلبات المعلم المحددة.';
$string['modulenameplural'] = 'شهادات بسيطة';
$string['multipdf'] = 'تحميل الشهادات في ملف مضغوط';
$string['neverdeleteoption'] = 'لا تحذف مطلقًا';
$string['nocertificatesissued'] = 'لا توجد شهادات تم إصدارها';
$string['nodelivering'] = 'لا تسليم ، سوف يتلقى المستخدم هذه الشهادة باستخدام طرق أخرى';
$string['notreceived'] = 'لم تصدر شهادة';
$string['onepdf'] = 'تحميل الشهادات في ملف pdf واحد';
$string['openbrowser'] = 'فتح في نافذة جديدة';
$string['opendownload'] = 'انقر على الزر أدناه لحفظ الشهادة على جهاز الكمبيوتر الخاص بك.';
$string['openemail'] = 'انقر على الزر أدناه وسيتم إرسال شهادتك إليك كمرفق بريد إلكتروني.';
$string['openwindow'] = 'انقر على الزر أدناه لفتح شهادتك في نافذة متصفح جديدة.';
$string['pluginadministration'] = 'إدارة الشهادات';
$string['pluginname'] = 'شهادة بسيطة';
$string['printdate'] = 'تاريخ الطباعة';
$string['printdate_help'] = 'هذا هو التاريخ الذي سيتم طباعته ، إذا تم تحديد تاريخ الطباعة. إذا تم تحديد تاريخ إكمال الدورة ولكن الطالب لم يكمل الدورة ، سيتم طباعة التاريخ المستلم. يمكنك أيضًا اختيار طباعة التاريخ بناءً على وقت تصنيف النشاط. إذا تم إصدار شهادة قبل تصنيف هذا النشاط ، سيتم طباعة التاريخ المستلم.';
$string['printgrade'] = 'درجة الطباعة';
$string['printgrade_help'] = 'يمكنك اختيار أي مواد دراسية متاحة من كتاب gradebook لطباعة الصف user\'s الذي تم استلامه لهذا البند على الشهادة. يتم سرد عناصر الصف بالترتيب الذي تظهر به في gradebook. اختر تنسيق الصف أدناه.';
$string['printoutcome'] = 'نتائج الطباعة';
$string['printoutcome_help'] = 'يمكنك اختيار أي نتيجة بالطبع لطباعة اسم النتيجة ونتائج user\'s المستلمة على الشهادة. ومن الأمثلة على ذلك: نتيجة التعيين: يتقن.';
$string['printqrcode'] = 'طباعة رمز الاستجابة السريعة للشهادة';
$string['printqrcode_help'] = 'طباعة (أو لا) شهادة رمز الاستجابة السريعة';
$string['qrcodefirstpage'] = 'طباعة رمز الاستجابة السريعة في الصفحة الأولى';
$string['qrcodefirstpage_help'] = 'طباعة رمز الاستجابة السريعة في الصفحة الأولى';
$string['qrcodeposition'] = 'موضع رمز الاستجابة السريعة للشهادة';
$string['qrcodeposition_help'] = 'هذه هي إحداثيات XY (بالملليمتر) من شهادة رمز الاستجابة السريعة';
$string['receiveddate'] = 'تاريخ الإصدار';
$string['report'] = 'تقرير';
$string['requiredtimenotmet'] = 'يجب أن يكون لديك ما لا يقل عن {$a->requiredtime} دقيقة في هذه الدورة لإصدار هذه الشهادة';
$string['secondimage'] = 'ملف صورة الشهادة الخلفية';
$string['secondimage_help'] = 'هذه هي الصورة التي سيتم استخدامها في الجزء الخلفي من الشهادة';
$string['secondpageoptions'] = 'الصفحة الخلفية للشهادة';
$string['secondpagetext'] = 'النص الخلفي للشهادة';
$string['secondpagex'] = 'موضع النص الخلفي للشهادة أفقي';
$string['secondpagey'] = 'الموضع الرأسي للنص الخلفي للشهادة';
$string['secondtextposition'] = 'موضع النص الخلفي للشهادة';
$string['secondtextposition_help'] = 'هذه هي إحداثيات XY (بالملليمتر) من نص الصفحة الخلفية للشهادة';
$string['sendtoemail'] = 'إرسال إلى البريد الإلكتروني user\'s';
$string['showusers'] = 'اظهار';
$string['simplecertificate:addinstance'] = 'إضافة نشاط شهادة بسيط';
$string['simplecertificate:manage'] = 'إدارة نشاط الشهادة البسيط';
$string['simplecertificate:view'] = 'عرض نشاط الشهادة البسيط';
$string['size'] = 'حجم الشهادة';
$string['size_help'] = 'هذه هي حجم العرض والارتفاع (بالملليمتر) من الشهادة ، والحجم الافتراضي هو A4 أفقي';
$string['standardview'] = 'إصدار شهادة اختبار';
$string['summaryofattempts'] = 'ملخص الشهادات المستلمة سابقاً';
$string['textposition'] = 'موضع نص الشهادة';
$string['textposition_help'] = 'هذه هي إحداثيات XY (بالملليمتر) من نص الشهادة';
$string['timestartdatefmt'] = 'تنسيق تاريخ بدء التسجيل';
$string['timestartdatefmt_help'] = 'أدخل نمط تنسيق تاريخ PHP صالح (<a href="http://www.php.net/manual/en/function.strftime.php"> تنسيقات التاريخ</a>). أو ، اتركه فارغًا لاستخدام تنسيق اللغة المختارة user\'s.';
$string['upgradeerror'] = 'خطأ أثناء ترقية $a';
$string['usercontextnotfound'] = 'لم يتم العثور على سياق المستخدم';
$string['userdateformat'] = 'User\'s تنسيق تاريخ اللغة';
$string['usernotfound'] = 'لم يتم العثور على المستخدم';
$string['variablesoptions'] = 'خيارات أخرى';
$string['verifycertificate'] = 'التحقق من الشهادة';
$string['viewcertificateviews'] = 'عرض الشهادات الصادرة عن {$a}';
$string['width'] = 'عرض الشهادة';
