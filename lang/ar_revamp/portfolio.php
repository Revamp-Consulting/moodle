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

$string['activeexport'] = 'حل التصدير النشط';
$string['activeportfolios'] = 'المحفظات المتوفرة';
$string['addalltoportfolio'] = 'تصدير الكل إلى المحفظة';
$string['addnewportfolio'] = 'أضف محفظة جديدة';
$string['addtoportfolio'] = 'صدر إلى محفظة';
$string['alreadyalt'] = 'تصدير بالفعل - يرجى النقر هنا لحل هذا النقل';
$string['alreadyexporting'] = 'لديك بالفعل تصدير محفظة نشطة في هذه الجلسة. قبل المتابعة ، يجب إما إكمال هذا التصدير أو إلغائه. هل ترغب في مواصلة ذلك ؟ (لا سيتم إلغاء ذلك)';
$string['availableformats'] = 'تنسيقات التصدير المتوفرة';
$string['callbackclassinvalid'] = 'طبقة رد النداء المحددة غير صالحة أو ليست جزءا من التسلسل الهرمي portfolio_caller';
$string['callercouldnotpackage'] = 'فشل لحزم البيانات احتياطيا للتصدير: كان الخطأ الأصلي {$a}';
$string['cannotsetvisible'] = 'لا يمكن  تغيير هذا الخيار إلى مرئي - البرنامج المساعد تم تعطيله تماماً بسبب الإعدادت الخاطئة';
$string['commonportfoliosettings'] = 'الإعدادات العامة للمحفظة';
$string['commonsettingsdesc'] = '<p> تعتمد مدة  نقل إذا ما كانت "متوسطة" أو "عالية" على ما إذا كان المستخدم قادر على الانتظار لاستكمال النقل أم لا. </ P> <P> إذا كانت مدة النقل \'معتدل "فستحدث على الفور دون إذن المستخدم ، أما إذا كانت المدة " معتدل "و" عالي "يعني أن المستخدم يُمنح الخيار لكن يتم التحذير من أن الأمر قد يستغرق بعض الوقت. </ P> <P> وبالإضافة إلى ذلك، بعض الإضافات  قد تتجاهل هذا الخيار تماماً، وإجبار جميع عمليات النقل هذه في قائمة الانتظار. </ P>';
$string['configexport'] = 'تهيئة البيانات التي تم تصديرها';
$string['configplugin'] = 'تهيئة البرنامج المساعد الحافظة';
$string['configure'] = 'تهيئة';
$string['confirmcancel'] = 'هل أنت متأكد من رغبتك بإلغاء هذا التصدير؟';
$string['confirmexport'] = 'الرجاء تأكيد هذا التصدير';
$string['confirmsummary'] = 'ملخص لتصديرك';
$string['continuetoportfolio'] = 'استمر إلى حافظتك';
$string['deleteportfolio'] = 'حذف أنموذج المحفظة';
$string['destination'] = 'الوجهة';
$string['disabled'] = 'عذراً، ولكن لم يتم تمكين تصدير المحفظة في هذا الموقع';
$string['disabledinstance'] = 'معطل';
$string['displayarea'] = 'منطقة التصدير';
$string['displayexpiry'] = 'نقل وقت الانتهاء';
$string['displayinfo'] = 'معلومات التصدير';
$string['dontwait'] = 'لا تنتظر';
$string['enabled'] = 'فعل محافظ';
$string['enableddesc'] = 'إذا تم التفعيل، يمكن للمستخدمين تصدير المحتوى، مثل المشاركات في المنتدى وإجابات التكاليف، إلى المحافظ الخارجية أو صفحات HTML.';
$string['err_uniquename'] = 'يجب أن يكون اسم المحفظة فريد من نوعه (لكل برنامج مساعد)';
$string['exportalreadyfinished'] = 'تم اكتمال تصدير المحفظة!';
$string['exportalreadyfinisheddesc'] = 'تم اكتمال تصدير المحفظة!';
$string['exportcomplete'] = 'تم اكتمال تصدير المحفظة!';
$string['exportedpreviously'] = 'التصديرات السابقة';
$string['exportexceptionnoexporter'] = 'تم طرح portfolio_export_exception مع جلسة عمل نشطة ولكن لا يوجد كائن مصدر';
$string['exportexpired'] = 'انتهت صلاحية  تصديرالمحفظة';
$string['exportexpireddesc'] = 'حاولت تكرار تصدير بعض المعلومات، أو بدء تصدير فارغ. للقيام بذلك بشكل صحيح يجب أن تذهب مرة أخرى إلى الموقع الأصلي والبدء من جديد. هذا يحدث في بعض الأحيان إذا كنت تستخدم زر الرجوع بعد اكتمال التصدير، أو عن طريق النقر على ارتباط لعنوان إلكتروني غير صالح.';
$string['exporting'] = 'التصدير إلى محفظة';
$string['exportingcontentfrom'] = 'تصدير المحتوى من {$a}';
$string['exportingcontentto'] = 'تصدير المحتوى إلى {$a}';
$string['exportqueued'] = 'تم اصطفاف تصدير المحفظة  بنجاح لنقلها';
$string['exportqueuedforced'] = 'تم اصطفاف تصدير المحفظة  بنجاح لنقلها (فرض النظام البعيد نقل قائمة الانتظار)';
$string['failedtopackage'] = 'تعذر العثور على الملفات المراد حزبها';
$string['failedtosendpackage'] = 'فشل إرسال البيانات إلى نظام المحفظة المختارة: كان الخطأ الأصلي{$a}';
$string['filedenied'] = 'تم رفض الوصول إلى هذا الملف';
$string['filenotfound'] = 'لم يتم العثور على الملف';
$string['fileoutputnotsupported'] = 'إعادة كتابة الملف غير مدعوم بهذا الشكل';
$string['format_document'] = 'مستند';
$string['format_file'] = 'ملف';
$string['format_image'] = 'صورة';
$string['format_leap2a'] = 'تصميم المحفظة هو  Leap2A';
$string['format_mbkp'] = 'تنسيق النسخ الاحتياطي لمودل';
$string['format_pdf'] = 'PDF';
$string['format_plainhtml'] = 'أتش تي إم إل';
$string['format_presentation'] = 'عرض';
$string['format_richhtml'] = 'HTML مع المرفقات';
$string['format_spreadsheet'] = 'جداول';
$string['format_text'] = 'نص';
$string['format_video'] = 'فيديو';
$string['highdbsizethreshold'] = 'حجم dbsize نقل عالي';
$string['highdbsizethresholddesc'] = 'أقصى عدد لسجلات قاعدة البيانات وأي عدد أعلى منها ستستهلك';
$string['highfilesizethreshold'] = 'نقل الملفات عالية';
$string['highfilesizethresholddesc'] = 'سيتم اعتبار الملفات التي تتجاوز هذه العتبة أنها تستغرق قدرا كبيرا من الوقت لنقل';
$string['insanebody'] = 'مرحباً! تتلقى هذه الرسالة كمسؤول عن {$a->sitename}. تم تعطيل بعض مثيلات البرنامج المساعد محفظة تلقائيا بسبب تكوينات خاطئة. وهذا يعني أنه لا يمكن للمستخدمين حاليا تصدير المحتوى إلى هذه المحافظ. قائمة حالات البرنامج المساعد المحفظة التي تم تعطيلها هي: {$a->textlist} يجب تصحيح هذا في أقرب وقت ممكن ، عن طريق زيارة {$a->fixurl}.';
$string['insanebodyhtml'] = '<p>مرحباً! تتلقى هذه الرسالة كمسؤول عن {$a->sitename}. </p> <p>تم تعطيل بعض مثيلات البرنامج المساعد محفظة تلقائيا بسبب تكوينات خاطئة. وهذا يعني أنه لا يمكن للمستخدمين حاليا تصدير المحتوى إلى هذه المحافظ. </p> <p>قائمة الحالات المساعد محفظة التي تم تعطيلها هي:</p> {$a->htmllist} <p>يجب تصحيح هذا في أقرب وقت ممكن ، من <a href="{$a->fixurl}">خلال زيارة صفحات تكوين المحفظة</a></p>';
$string['insanebodysmall'] = 'مرحباً! تتلقى هذه الرسالة كمسؤول عن {$a->sitename}. تم تعطيل بعض مثيلات البرنامج المساعد محفظة تلقائيا بسبب تكوينات خاطئة. وهذا يعني أنه لا يمكن للمستخدمين حاليا تصدير المحتوى إلى هذه المحافظ. وينبغي تصحيح ذلك في أقرب وقت ممكن ، عن طريق زيارة العنوان التالي: {$a->fixurl}.';
$string['insanesubject'] = 'تم تعطيل بعض مثيلات المحفظة تلقائيًا';
$string['instancedeleted'] = 'تم حذف المحفظة بنجاح';
$string['instanceismisconfigured'] = 'تم تكوين مثيل المحفظة بشكل خاطئ ، وتخطي الخطأ: {$a}';
$string['instancenotdelete'] = 'فشل حذف المحفظة';
$string['instancenotsaved'] = 'فشل حفظ المحفظة';
$string['instancesaved'] = 'تم حفظ المحفظة بنجاح';
$string['intro'] = 'يمكن تصدير المحتوى الذي قمت بإنشائه ، مثل إرسال المهام ، مشاركات المنتدى ، وإدخالات المدونة ، إلى محفظة أو تنزيله. <br> قد يتم إخفاء أي محفظة لا ترغب في استخدامها بحيث لا يتم إدراجها كخيار لتصدير المحتوى إليها.';
$string['invalidaddformat'] = 'تم تمرير تنسيق إضافة غير صالح إلى portfolio_add_button. ({$a}) يجب أن يكون واحدا من PORTFOLIO_ADD_XXX';
$string['invalidbuttonproperty'] = 'تعذر العثور على هذه الخاصية ({$a}) من portfolio_button';
$string['invalidconfigproperty'] = 'تعذر العثور على خاصية التكوين ({$a->property} من {$a->class})';
$string['invalidexportproperty'] = 'تعذر العثور على خاصية تكوين التصدير ({$a->property} من {$a->class})';
$string['invalidfileareaargs'] = 'يجب أن تحتوي وسيطات منطقة الملف غير الصالحة التي تم تمريرها إلى set_file_and_format_data على السياق ، المكون ، filearea و itemid';
$string['invalidformat'] = 'شيء ما يقوم بتصدير تنسيق غير صالح ، {$a}';
$string['invalidinstance'] = 'تعذر العثور على مثيل المحفظة هذا';
$string['invalidpreparepackagefile'] = 'استدعاء غير صالح لإعداد_package_file - يجب تعيين إما واحد أو ملفات متعددة';
$string['invalidproperty'] = 'تعذر العثور على هذه الخاصية ({$a->property} من {$a->class})';
$string['invalidsha1file'] = 'استدعاء غير صالح للحصول على_sha1_file - يجب تعيين إما مفردة أو متعددة الملفات';
$string['invalidtempid'] = 'معرف تصدير غير صالح. ربما انتهت صلاحيته';
$string['invaliduserproperty'] = 'تعذر العثور على خاصية تكوين المستخدم ({$a->property} من {$a->class})';
$string['leap2a_emptyselection'] = 'القيمة المطلوبة غير محددة';
$string['leap2a_entryalreadyexists'] = 'حاولت إضافة إدخال Leap2A مع معرف ({$a}) موجود بالفعل في هذه الخلاصة';
$string['leap2a_feedtitle'] = 'تصدير Leap2A من موودل ل {$a}';
$string['leap2a_filecontent'] = 'حاول تعيين محتوى إدخال Leap2A إلى ملف ، بدلاً من استخدام الفئة الفرعية للملف';
$string['leap2a_invalidentryfield'] = 'حاولت تعيين حقل إدخال موجود didn\'t ({$a}) أو قمت بتعيين مباشرة';
$string['leap2a_invalidentryid'] = 'حاولت الوصول إلى إدخال بواسطة معرف موجود didn\'t ({$a})';
$string['leap2a_missingfield'] = 'مطلوب حقل إدخال Leap2A {$a} مفقود';
$string['leap2a_nonexistantlink'] = 'حاول إدخال Leap2A ({$a->from}) الارتباط بإدخال غير موجود ({$a->to}) مع rel';
$string['leap2a_overwritingselection'] = 'الكتابة فوق النوع الأصلي للإدخال ({$a}) إلى التحديد في make_التحديد';
$string['leap2a_selflink'] = 'حاول إدخال Leap2A ({$a->id}) ربط نفسه مع rel {$a->rel}';
$string['logs'] = 'سجلات النقل';
$string['logsummary'] = 'عمليات النقل الناجحة السابقة';
$string['manageportfolios'] = 'إدارة محافظ';
$string['manageyourportfolios'] = 'قم بإدارة محافظ الخاصة بك';
$string['mimecheckfail'] = 'البرنامج المساعد محفظة {$a->plugin} doesn\'t دعم أن mimetype';
$string['missingcallbackarg'] = 'وسيطة رد اتصال مفقودة {$a->arg} للفئة {$a->class}';
$string['moderatedbsizethreshold'] = 'dbsize نقل معتدل';
$string['moderatedbsizethresholddesc'] = 'عدد سجلات ديسيبل التي سيتم النظر فيها لاتخاذ قدر معتدل من الوقت لنقل';
$string['moderatefilesizethreshold'] = 'نقل الملفات بشكل معتدل';
$string['moderatefilesizethresholddesc'] = 'سيتم اعتبار الملفات التي تتجاوز هذه العتبة تستغرق وقتًا معتدلًا لنقل';
$string['multipleinstancesdisallowed'] = 'محاولة إنشاء نسخة أخرى من إضافة تمنع إنشاء عدة نسخ ({$a}).';
$string['mustsetcallbackoptions'] = 'يجب تعيين خيارات رد الاتصال إما في منشئ portfolio_add_button أو باستخدام طريقة set_callback_options';
$string['noavailableplugins'] = 'عذرا ، ولكن لا توجد محافظ متاحة لك لتصديرها إلى';
$string['nocallbackclass'] = 'تعذر العثور على فئة رد الاتصال لاستخدامها ({$a})';
$string['nocallbackcomponent'] = 'تعذر العثور على المكون المحدد {$a}.';
$string['nocallbackfile'] = 'شيء في الوحدة النمطية you\'re تحاول التصدير من مكسور - couldn\'t العثور على ملف محفظة المطلوبة';
$string['noclassbeforeformats'] = 'يجب تعيين فئة رد الاتصال قبل استدعاء set_formats في portfolio_button';
$string['nocommonformats'] = 'لا تنسيقات مشتركة بين أي البرنامج المساعد محفظة المتاحة وموقع الاتصال {$a->location} (يدعم المتصل {$a->formats})';
$string['noinstanceyet'] = 'لم يتم اختياره بعد';
$string['nologs'] = 'لا يوجد سجلات للقيام بعرضها';
$string['nomultipleexports'] = 'آسف ، ولكن وجهة المحفظة ({$a->plugin}) doesn\'t دعم صادرات متعددة في نفس الوقت. الرجاء <a href="{$a->link}">إنهاء القائمة الحالية أولاً</a> وحاول مرة أخرى';
$string['nonprimative'] = 'تم تمرير قيمة غير بدائية كوسيطة رد اتصال إلى portfolio_add_button. رفض الاستمرار. كان المفتاح {$a->key} وكانت القيمة {$a->value}';
$string['nopermissions'] = 'عذرا ولكن ليس لديك الأذونات المطلوبة لتصدير الملفات من هذه المنطقة';
$string['notexportable'] = 'عذرا ، ولكن نوع المحتوى الذي تحاول تصديره غير قابل للتصدير';
$string['notimplemented'] = 'عذرًا ، ولكنك تحاول تصدير محتوى بتنسيق ما لم يتم تنفيذه بعد ({$a})';
$string['notyetselected'] = 'لم يتم اختياره بعد';
$string['notyours'] = 'أنت تحاول استئناف تصدير المحفظة التي doesn\'t تنتمي لك!';
$string['nouploaddirectory'] = 'تعذر إنشاء دليل مؤقت لحزم بياناتك في';
$string['off'] = 'ممكن/مفعل ولكنة مخفي';
$string['on'] = 'ممكن/مفعل وظاهر';
$string['plugin'] = 'البرنامج المساعد المحفظة';
$string['plugincouldnotpackage'] = 'فشل في تجميع بياناتك للتصدير: الخطأ الأصلي هو {$a}';
$string['pluginismisconfigured'] = 'تم تكوين البرنامج المساعد المحفظة بشكل خاطئ ، تخطي الخطأ: {$a}';
$string['portfolio'] = 'محفظة';
$string['portfolios'] = 'محافظ';
$string['privacy:metadata'] = 'يعمل النظام الفرعي للمحفظة كقناة ، ويمر الطلبات من الإضافات إلى مختلف الإضافات محفظة.';
$string['privacy:metadata:instance'] = 'معرف المحفظة';
$string['privacy:metadata:instancesummary'] = 'يخزن البيانات حول مثيلات المحفظة وتفضيلاتها.';
$string['privacy:metadata:name'] = 'الاسم المفضل';
$string['privacy:metadata:portfolio_log'] = 'سجل تحويلات المحفظة (يستخدم للتحقق فيما بعد من وجود نسخ مكررة)';
$string['privacy:metadata:portfolio_log:caller_class'] = 'اسم الفئة المستخدمة لإنشاء النقل';
$string['privacy:metadata:portfolio_log:caller_component'] = 'اسم المكون المسؤول عن التصدير';
$string['privacy:metadata:portfolio_log:time'] = 'وقت النقل (في حالة النقل في قائمة الانتظار هذا هو الوقت الذي تم فيه تشغيل النقل الفعلي ، وليس عندما بدأ المستخدم ذلك)';
$string['privacy:metadata:portfolio_log:userid'] = 'معرف المستخدم الذي قام بتصدير المحتوى';
$string['privacy:metadata:portfolio_tempdata'] = 'يخزن البيانات المؤقتة لصادرات الحافظة.';
$string['privacy:metadata:portfolio_tempdata:data'] = 'تصدير البيانات';
$string['privacy:metadata:portfolio_tempdata:expirytime'] = 'وقت انتهاء صلاحية هذا السجل';
$string['privacy:metadata:portfolio_tempdata:instance'] = 'مثيل البرنامج المساعد المحفظة قيد الاستخدام';
$string['privacy:metadata:portfolio_tempdata:userid'] = 'المستخدم الذي يقوم بالتصدير';
$string['privacy:metadata:userid'] = 'معرف المستخدم';
$string['privacy:metadata:value'] = 'قيمة التفضيل';
$string['privacy:path'] = 'مثيلات المحفظة';
$string['queuesummary'] = 'عمليات النقل في قائمة الانتظار حاليا';
$string['returntowhereyouwere'] = 'العودة إلى حيث كنت';
$string['save'] = 'حفظ';
$string['selectedformat'] = 'تنسيق التصدير الذي تم اختياره';
$string['selectedwait'] = 'إختيرت للانتظار ؟';
$string['selectplugin'] = 'اختر الوجهة';
$string['showhide'] = 'إظهار/إخفاء';
$string['singleinstancenomultiallowed'] = 'فقط نسخة المساعد محفظة واحدة هو متاح ، فإنه doesn\'t دعم صادرات متعددة في كل جلسة ، و there\'s بالفعل تصدير نشط في الجلسة باستخدام هذا البرنامج المساعد!';
$string['somepluginsdisabled'] = 'تم تعطيل بعض الإضافات الحافظة بأكملها لأنها إما خاطئة أو تعتمد على شيء آخر هو:';
$string['sure'] = 'هل تريد بالتأكيد حذف \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ؟ لا يمكن التراجع عن هذا.';
$string['thirdpartyexception'] = 'تم طرح استثناء طرف ثالث أثناء تصدير الحافظة ({$a}). اشتعلت و ريريرييت ولكن هذا ينبغي حقا أن تكون ثابتة';
$string['transfertime'] = 'وقت التحويل';
$string['unknownplugin'] = 'غير معروف (ربما تمت إزالته من قبل مسؤول)';
$string['wait'] = 'انتظر';
$string['wanttowait_high'] = 'فمن غير المستحسن أن تنتظر هذا النقل لإكمال ، ولكن يمكنك إذا you\'re متأكد ومعرفة ما يفعل you\'re';
$string['wanttowait_moderate'] = 'هل تريد الانتظار لهذا النقل ؟ قد يستغرق بضع دقائق';
