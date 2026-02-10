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

$string['accesscontrolexception'] = 'حدث أسيشكونترولكسيبتيون.';
$string['apperance_heading'] = 'شكل';
$string['arrayindexoutofboundexception'] = 'حدث أريندكسوتوفبوندكسيبتيون.';
$string['assertfailures_actual'] = 'القيمة الفعلية:';
$string['assertfailures_expected'] = 'القيمة المتوقعة:';
$string['assertfailures_string'] = 'وصف الخطأ:';
$string['bufferoverflowexception'] = 'حدث بافيرفلوكسيبتيون.';
$string['bufferunderflowexception'] = 'حدث BufferUnderflowError.';
$string['CA'] = 'الإجابة الصحيحة: جميع الإجابات صحيحة.';
$string['CE'] = 'خطأ في التحويل البرمجي: لا يتم تجميع التعليمات البرمجية المصدر. الرجاء التحقق من وجود أخطاء.';
$string['classcastexception'] = 'حدث كلاسكستكسيبتيون.';
$string['compiling'] = 'تجميع... [{$a}s]';
$string['crontask'] = 'تنظيف ملاحظات غير متناثرة';
$string['debug_heading'] = 'معلومات التصحيح المحلي';
$string['debug_heading_desc'] = 'تمكين فقط للاختبار (تنفيذ جافا المحلي فقط)';
$string['debug_logfile'] = 'حفظ ملفات السجل إلى الدليل المؤقت';
$string['debug_nocleanup'] = 'لا تقم بتنظيف الملفات المؤقتة والدلائل';
$string['editor'] = 'حقول إدخال التعليمات البرمجية';
$string['editor_desc'] = 'يحدد مظهر حقول إدخال التعليمات البرمجية. </a><br>كوديميرور: يستخدم محرر <a href="http://codemirror.net/">كوديميرور ، عندما يتم تنشيط جافا سكريبت. <br>EnableTab Textarea: يستخدم منطقة نص مشتركة ، حيث يمكن استخدام علامات التبويب للمسافة البادئة ، عندما يتم تنشيط جافا سكريبت. <br>Textarea بسيط: يستخدم منطقة نص مشتركة دون أي ميزات.';
$string['feedbacklevel_assertactual'] = 'في تأكيد حالة الفشل تظهر القيمة الفعلية (الافتراضي 0))';
$string['feedbacklevel_assertactual_help'] = 'في تأكيد حالة الفشل تظهر القيمة الفعلية. <br>مثال: <tt>assertEquals (“الأسلوب MyMath.add () خاطئ” ، “2" ، Integer.toString (MyMath.add (1 ، 1))</tt><br>يضيف إلى ردود الفعل: <i>طريقة MyMath.add () خاطئة</i>، القيمة الفعلية <i>-17</i><br>قابلة للتجميع مع إظهار تأكيد القيمة المتوقعة<br><br>يمكن أن يؤدي الطلاب إلى أساليب التنفيذ فقط لتناسب حالات الاختبار. <br>يمكن إساءة استخدامها لعرض معلومات النظام أو معلومات الاختبار حول هذا المتغير في حالة إعدادات النهج المطابقة.';
$string['feedbacklevel_assertexpected'] = 'في تأكيد حالة الفشل تظهر القيمة المتوقعة (الافتراضي 0)';
$string['feedbacklevel_assertexpected_help'] = 'في تأكيد حالة الفشل تظهر القيمة المتوقعة. <br>مثال: <tt>assertEquals (“الأسلوب MyMath.add () خاطئ” ، “2" ، Integer.toString (MyMath.add (1 ، 1))</tt><br>يضيف إلى ردود الفعل: <i>طريقة MyMath.add () خاطئة</i>، القيمة المتوقعة <i>2</i><br>قابلة للدمج مع إظهار تأكيد القيمة الفعلية<br>يمكن أن يؤدي إلى اختبار تطبيقات محددة من الطلاب.';
$string['feedbacklevel_assertheader'] = 'طرق التأكيد';
$string['feedbacklevel_assertstring'] = 'في تأكيد حالة الفشل تظهر تأكيد سلسلة ردود الفعل';
$string['feedbacklevel_assertstring_help'] = 'في تأكيد حالة الفشل تظهر تأكيد سلسلة ردود الفعل. <br>مثال: <tt>assertEquals (“الأسلوب MyMath.add () خاطئ” ، “2" ، Integer.toString (MyMath.add (1 ، 1))</tt><br>يضيف إلى ردود الفعل: <i>طريقة MyMath.add () غير صحيح</i>';
$string['feedbacklevel_compilerheader'] = 'تعليقات المترجم';
$string['feedbacklevel_completeheader'] = 'جونيت';
$string['feedbacklevel_counttests'] = 'إظهار عدد الاختبارات والفشل والأخطاء';
$string['feedbacklevel_counttests_help'] = 'إظهار عدد الاختبارات والفشل والأخطاء التي يتم إرجاعها بواسطة Junit';
$string['feedbacklevelheader'] = 'تقييم';
$string['feedbacklevel_junitcompiler'] = 'إظهار أخطاء برنامج التحويل البرمجي لرمز junit (الافتراضي 0 ، انظر (؟) الزر والوثائق)';
$string['feedbacklevel_junitcompiler_help'] = 'إظهار أخطاء المحول البرمجي ، عندما لا يتم ترجمة رمز اختبار JUnit. <br>هناك سببان أساسيان:<br>- يحتوي رمز JUnit على أخطاء ويجب إصلاحه من قبل منشئ الأسئلة. <br>- يتوقع رمز JUnit واجهة معينة لرمز الطالب (على سبيل المثال استدعاء طريقة متوقعة في رمز الطالب) ، وهو في الواقع غير متوفر. هناك إمكانيات مختلفة للتعامل مع ذلك:<br>أ) فقط استخدام الانعكاسات للوصول إلى الطالب \\ \'s رمز (يحتاج إلى حقوق معينة في سياسة مدير الأمن)<br>ب) إضافة خطأ مترجم JUnit إلى ردود الفعل من خلال تنشيط هذه (يجب على الطالب إلغاء رسالة الخطأ هذه لحل المشكلة ؛ يرى أجزاء من فئة الاختبار كأثر جانبي)<br>ج) إضافة التوقيع المتوقع لرمز الطالب إلى السؤال في القسم الاختياري الحل. يتم فحص الهيكل الصحيح لرمز الطالب بين تجميع رمز الطالب ورمز الاختبار.';
$string['feedbacklevel_junitcomplete'] = 'إظهار إخراج junit بالكامل (افتراضي 0))';
$string['feedbacklevel_junitcomplete_help'] = 'عرض إخراج junit بالكامل <br>مفيد لتصحيح الأخطاء ، لا ينصح باستخدام الإنتاج ، لأن الطلاب سيتعاملون مع معلومات غير ذات صلة أو نظام معين.';
$string['feedbacklevel_junitheader'] = 'إظهار رأس JUnit (افتراضي 0)';
$string['feedbacklevel_junitheader_help'] = 'يظهر رأس JUnit (الإصدار والاختبارات والفشل والأخطاء ، تقريبا نفس الخيار السابق)';
$string['feedbacklevel_studentcompiler'] = 'إظهار أخطاء برنامج التحويل البرمجي لرمز الطالب';
$string['feedbacklevel_studentcompiler_help'] = 'إظهار أخطاء برنامج التحويل البرمجي لرمز الطالب ، إذا لم يتم ترجمة';
$string['feedbacklevel_studentsignature'] = 'إظهار اختلافات التوقيع';
$string['feedbacklevel_studentsignature_help'] = 'إظهار اختلافات التوقيع الملموسة ، إذا تم إيداع توقيع متوقع ولا يتطابق مع توقيع رمز student\'s.';
$string['feedbacklevel_testnumheader'] = 'ملخص الاختبار';
$string['feedbacklevel_times'] = 'إظهار وقت ذهابا وإيابا للحساب';
$string['feedbacklevel_times_help'] = 'إظهار وقت ذهابا وإيابا لتجميع والتحقق والتنفيذ والمعالجة';
$string['filenotfoundexception'] = 'حدث فيلينوتفوندكسيبتيون.';
$string['givencode'] = 'رمز معين';
$string['givencode_help'] = 'إعطاء رمز ليتم إكماله من قبل الطالب. يظهر الرمز في منطقة النص. يؤدي تحديث الاختبار إلى تعيين الرمز مرة أخرى إلى رمز معين. <br>يُسمح بوجود فئة <tt>عامة</tt> واحدة فقط ، ولا يوجد حد للفصول غير العامة.';
$string['hiddenfails'] = 'فشل {$a} اختبارات أخرى.';
$string['ioexception'] = 'حدث IOException.';
$string['JE'] = 'خطأ ملف اختبار جونيت: لا يمكن تنفيذ الاختبار. يبدو أن الإجابة المعطاة غير متوافقة مع فئة الاختبار أو تعذر تجميع فئة الاختبار. (تم تجميع التعليمات البرمجية بنجاح ولكن لا تتطابق مع رمز الاختبار. يرجى التحقق مرة أخرى من جميع الأعضاء والأساليب مع معرفاتها وأنواع البيانات الخاصة بها.)';
$string['limit_heading'] = 'حدود الموارد';
$string['local_execution_desc'] = 'إذا كنت تريد تجميع واختبار تشغيل على هذا الملقم تحتاج إلى تعيين ما يلي.';
$string['local_execution_heading'] = 'التنفيذ على هذا الملقم';
$string['memory_limit_output'] = 'حد الذاكرة (الإخراج) في كيلوبايت';
$string['memory_limit_output_desc'] = 'يحد من حجم المخرجات أثناء تنفيذ الاختبار.';
$string['memory_xmx'] = 'حد الذاكرة (كومة الذاكرة المؤقتة) بالميجابايت';
$string['memory_xmx_desc'] = 'هذا يحدد الخيار -Xmx لـ Java VM. يحدد الحد الأقصى لحجم تجمع تخصيص الذاكرة.';
$string['missing_classes_headline'] = 'فئات مفقودة:';
$string['missing_classes_text1'] = 'الفئة المتوقعة <tt>{$a}</tt>';
$string['missing_classes_text2'] = '(<tt>{$a}</tt>) مفقود.';
$string['missing_members_headline'] = 'أعضاء الفصل المفقودون:';
$string['missing_members_text1'] = 'في الصف <tt>{$a}</tt>';
$string['missing_members_text2'] = 'العضو <tt>{$a}</tt> مفقود.';
$string['missing_methods_headline'] = 'الطرق المفقودة:';
$string['missing_methods_text1'] = 'في الصف <tt>{$a}</tt>';
$string['missing_methods_text2'] = 'الطريقة <tt>{$a}</tt> مفقودة.';
$string['negativearraysizeexception'] = 'حدث سجاتيفياريسيزيكسيبتيون.';
$string['nlines'] = '{$a} خطوط';
$string['nullpointerexception'] = 'حدث نولبوانتيركسيبتيون.';
$string['outofmemoryerror'] = 'حدث أوتوفميموريرور.';
$string['pathhamcrest'] = 'مسار جرة هامكريست';
$string['pathjava'] = 'مسار جافا ثنائي';
$string['pathjavac'] = 'مسار جافاك ثنائي';
$string['pathjavap'] = 'مسار جافاب';
$string['pathjunit'] = 'مسار جرة junit';
$string['pathpolicy'] = 'مسار ملف النهج لإدارة أمان Java';
$string['PCA'] = 'إجابة صحيحة بشكل جزئي: بعض الإجابات صحيحة ، بعضها لا.';
$string['pluginname'] = 'جافاونيتست';
$string['pluginnameadding'] = 'إضافة سؤال جافاونيتست';
$string['pluginnameediting'] = 'تحرير سؤال جافاونيتست';
$string['pluginname_help'] = 'JUnit نوع السؤال';
$string['pluginname_link'] = 'سؤال/نوع/جافاونيتست';
$string['pluginnamesummary'] = 'يسمح بتقييم استجابات شفرة جافا بواسطة اختبار JUnit مكتوب ذاتيًا';
$string['precommand'] = 'الأمر قبل تنفيذ الاختبار';
$string['precommand_desc'] = 'سيتم تنفيذ هذا على shell قبل الاختبارات. يمكنك استخدام ulimit للحد من الموارد (على سبيل المثال وقت وحدة المعالجة المركزية) للاختبارات.';
$string['remote_execution_heading'] = 'التنفيذ على خادم آخر';
$string['remoteserver'] = 'عنوان URL البعيد';
$string['remoteserver_desc'] = 'إعطاء عنوان URL لجهاز بعيد إذا كنت تريد تجميع واختبار عن بعد. وإلا اترك هذا فارغًا إذا كنت ترغب في التنفيذ على هذا الخادم. قد يتجاوز الملقم البعيد إعدادات الذاكرة والحد الزمني. (على سبيل المثال http://remoteserver/moodle_qtype_javaunittest/server.php)';
$string['remoteserver_password'] = 'كلمة السر';
$string['remoteserver_user'] = 'اسم المستخدم';
$string['responsefieldlines'] = 'حجم مربع الإدخال لtextareas التعليمات البرمجية';
$string['RSE'] = 'خطأ الخادم البعيد: الملقم البعيد غير قابل للوصول أو لا يعمل.';
$string['running'] = 'تشغيل... [{$a}s]';
$string['signature'] = 'التوقيع المتوقع (اختياري)';
$string['signature_help'] = 'التوقيع المتوقع من رمز الطالب يمكن وضعها هنا. <br>عند تجميع رمز الطالب ، سيتم تقييم التجميع إلى هذا التوقيع. يجب أن يحتوي توقيع التجميع على هذا التوقيع المتوقع. عندما تكون العناصر مفقودة ، سيتم إنهاء التحقق من الصحة ويتم إعطاء 0 نقطة. <br>من المفيد تجنب عدم ترجمة رمز اختبار junit ، لأن الواجهة غير مطابقة. (على سبيل المثال ، لدى الطالب سمة أو أسماء أو أنواع مختلفة حسب التمرين المطلوب). استخدام الانعكاسات كوسيلة أخرى أو قبول إمكانية عدم تجميع فئة الاختبار. <br>يستخدم <tt>جافاب -p -الثوابت Studentfile.class</tt>. <br>ترتيب الطبقات والأساليب ليست مهمة. <br><b>لا</b> يحذف مسافات بيضاء إضافية. يجب أن يكون التوقيع مناسبًا لتنسيق إخراج <tt>javap</tt> . </tt><br><br>توقيع مثال:<tt><br>class Factorial {<br>عامل مزدوج ثابت عام (int) ؛<br>}<br><br>(يمكنك ترجمة حل العينة المحلية ، تشغيل<tt>javap -p -constants Studentfile.class</tt>، نسخ الإخراج هنا. (ميزة مخططة لإضافة زر يقوم بذلك بالضبط.))';
$string['solution'] = 'حل عينة (اختياري)';
$string['solutionannounce'] = 'حل عينة';
$string['solutionheader'] = 'حل عينة';
$string['solution_help'] = 'يمكن وضع حل عينة هنا. <br>يمكن تحميل حل عينة في معاينة مسابقة مع زر ، للتحقق من نموذج التعليمات البرمجية لاختبار الطبقة. <br>يمكن عرض حل العينة للطالب بعد الانتهاء من التمرين ، مع إعدادات الاختبار المطابقة.';
$string['SSM'] = 'خطأ التوقيع: لا يمكن تنفيذ الاختبار. لا يتطابق الرمز المعطى مع التوقعات. يرجى التحقق مرة أخرى من جميع الأعضاء والمنهجية مع معرفاتها وأنواع البيانات.';
$string['stackoverflowerror'] = 'حدث ستاكوفيرفلورور.';
$string['stringindexoutofboundexception'] = 'حدث سترينغينديكسوتوفوندكسيبتيون.';
$string['testclassname'] = 'JUnit اسم فئة اختبار';
$string['testclassname_help'] = 'اسم فئة JUnit لرمز اختبار JUnit التالي. يجب أن يكون اسم فئة JUnit هو نفس اسم الفئة في قسم “رمز اختبار JUnit” التالي.';
$string['timeout_real'] = 'المهلة';
$string['timeout_real_desc'] = 'المهلة بالثواني (في الوقت الحقيقي) لعمليات الإعدام التجريبية.';
$string['TO'] = 'الوقت: يتم الوصول إلى الحد الزمني للتنفيذ.';
$string['uploadtestclass'] = 'فئة اختبار جونيت';
$string['uploadtestclass_help'] = 'تقوم فئة اختبار JUnit بتقييم رمز الطالب. </a><br>معلومات وأمثلة إلى جونيت في وثائق جافاونيتست وعلى <a href="http://junit.org/">http://junit.org';
$string['WA'] = 'إجابة خاطئة: جميع الإجابات خاطئة.';
