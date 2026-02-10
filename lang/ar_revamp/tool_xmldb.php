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

$string['actual'] = 'فعلي';
$string['aftertable'] = 'بعد الجدول:';
$string['back'] = 'للخلف';
$string['backtomainview'] = 'العودة الي الأساس';
$string['cannotuseidfield'] = 'لا يمكن إدراج حقل المعرف "id" لأنه عمود تلقائي';
$string['change'] = 'غير';
$string['charincorrectlength'] = 'طول غير صحيح لحقل المحارف';
$string['checkbigints'] = 'التحقق من الأعداد الصحيحة الكبيرة جداً';
$string['check_bigints'] = 'البحث عن أعداد صحيحة في قاعدة البيانات غير صحيحة';
$string['checkdefaults'] = 'التحقق من الافتراضيات';
$string['check_defaults'] = 'البحث عن قيم افتراضية غير متناسقة';
$string['checkforeignkeys'] = 'التحقق من المفاتيح الخارجية';
$string['check_foreign_keys'] = 'التحقق من انتهاكات المفاتيح الخارجية';
$string['checkindexes'] = 'التحقق من الفهارس';
$string['check_indexes'] = 'ابحث عن فهارس DB المفقودة';
$string['checkoraclesemantics'] = 'التحقق من الدلالات';
$string['check_oracle_semantics'] = 'ابحث عن دلالات طول غير صحيحة';
$string['completelogbelow'] = '(راجع السجل الكامل للبحث أدناه)';
$string['confirmcheckbigints'] = 'ستبحث هذه الوظيفة عن <a href="http://tracker.moodle.org/browse/MDL-11038">حقول صحيحة خاطئة محتملة</a> في خادم Moodle الخاص بك ، وتوليد (ولكن لا تنفذ!) تلقائيًا عبارات SQL المطلوبة للحصول على كافة الأعداد الصحيحة في DB الخاص بك محددة بشكل صحيح. بمجرد إنشاء يمكنك نسخ مثل هذه العبارات وتنفيذها بأمان مع واجهة SQL المفضلة لديك (don\'t ننسى النسخ الاحتياطي للبيانات الخاصة بك قبل القيام بذلك). It\'s يوصى بشدة بتشغيل أحدث (+ إصدار) متاح من إصدار Moodle الخاص بك قبل تنفيذ البحث عن الأعداد الصحيحة الخاطئة. هذه الوظيفة doesn\'t تنفيذ أي إجراء ضد دب (يقرأ فقط منه) ، لذلك يمكن تنفيذها بأمان في أي لحظة.';
$string['confirmcheckdefaults'] = 'ستبحث هذه الوظيفة عن قيم افتراضية غير متناسقة في خادم Moodle الخاص بك ، وتوليد (ولكن لا تنفذ!) عبارات SQL المطلوبة للحصول على كافة القيم الافتراضية محددة بشكل صحيح. بمجرد إنشاء يمكنك نسخ مثل هذه العبارات وتنفيذها بأمان مع واجهة SQL المفضلة لديك (don\'t ننسى النسخ الاحتياطي للبيانات الخاصة بك قبل القيام بذلك). It\'s يوصى بشدة بتشغيل أحدث (+ إصدار) متاح من إصدار Moodle الخاص بك قبل تنفيذ البحث عن القيم الافتراضية غير المتناسقة. هذه الوظيفة doesn\'t تنفيذ أي إجراء ضد دب (يقرأ فقط منه) ، لذلك يمكن تنفيذها بأمان في أي لحظة.';
$string['confirmcheckforeignkeys'] = 'ستبحث هذه الوظيفة عن الانتهاكات المحتملة للمفاتيح الخارجية المحددة في تعريفات install.xml. (لا ينشئ Moodle حاليًا قيود المفتاح الخارجي الفعلية في قاعدة البيانات ، وهذا هو السبب في وجود بيانات غير صالحة.) It\'s يوصى بشدة بتشغيل أحدث (+ إصدار) متاح من إصدار Moodle الخاص بك قبل تنفيذ البحث عن الانتهاكات المحتملة للمفاتيح الخارجية. هذه الوظيفة doesn\'t تنفيذ أي إجراء ضد دب (يقرأ فقط منه) ، لذلك يمكن تنفيذها بأمان في أي لحظة.';
$string['confirmcheckindexes'] = 'ستبحث هذه الوظيفة عن الفهارس المفقودة المحتملة في خادم Moodle الخاص بك ، وتوليد (ولكن لا تنفذ!) تلقائيًا عبارات SQL المطلوبة للحفاظ على تحديث كل شيء. بمجرد إنشاء يمكنك نسخ مثل هذه العبارات وتنفيذها بأمان مع واجهة SQL المفضلة لديك (don\'t ننسى النسخ الاحتياطي للبيانات الخاصة بك قبل القيام بذلك). It\'s يوصى بشدة بتشغيل أحدث (+ إصدار) متاح من إصدار Moodle الخاص بك قبل تنفيذ البحث عن الفهارس المفقودة. هذه الوظيفة doesn\'t تنفيذ أي إجراء ضد دب (يقرأ فقط منه) ، لذلك يمكن تنفيذها بأمان في أي لحظة.';
$string['confirmcheckoraclesemantics'] = 'ستبحث هذه الوظيفة عن <a href="http://tracker.moodle.org/browse/MDL-29322">أعمدة Oracle varchar2 باستخدام دلالات BYTE</a> في خادم Moodle الخاص بك ، وتوليد (ولكن لا تنفذ!) تلقائيًا عبارات SQL المطلوبة لتحويل جميع الأعمدة إلى استخدام دلالات CHAR بدلاً من ذلك (أفضل للتوافق عبر db وزيادة المحتويات كحد أقصى). بمجرد إنشاء يمكنك نسخ مثل هذه العبارات وتنفيذها بأمان مع واجهة SQL المفضلة لديك (don\'t ننسى النسخ الاحتياطي للبيانات الخاصة بك قبل القيام بذلك). It\'s يوصى بشدة بتشغيل أحدث (+ إصدار) متاح من إصدار Moodle الخاص بك قبل تنفيذ البحث عن دلالات BYTE. هذه الوظيفة doesn\'t تنفيذ أي إجراء ضد دب (يقرأ فقط منه) ، لذلك يمكن تنفيذها بأمان في أي لحظة.';
$string['confirmdeletefield'] = 'هل أنت متأكد تمامًا من أنك تريد حذف الحقل:';
$string['confirmdeleteindex'] = 'هل أنت متأكد تمامًا من أنك تريد حذف الفهرس:';
$string['confirmdeletekey'] = 'هل أنت متأكد تمامًا من أنك تريد حذف المفتاح:';
$string['confirmdeletetable'] = 'هل أنت متأكد تمامًا من أنك تريد حذف الجدول:';
$string['confirmdeletexmlfile'] = 'هل أنت متأكد تمامًا من أنك تريد حذف الملف:';
$string['confirmrevertchanges'] = 'هل أنت متأكد تمامًا من أنك تريد إرجاع التغييرات التي تم إجراؤها عبر:';
$string['create'] = 'أنشئ';
$string['createtable'] = 'أنشئ جدول';
$string['defaultincorrect'] = 'افتراضي غير صحيح';
$string['delete'] = 'حذف';
$string['delete_field'] = 'حذف حقل';
$string['delete_index'] = 'حذف الفهرس';
$string['delete_key'] = 'حذف المفتاح';
$string['delete_table'] = 'حذف جدول';
$string['delete_xml_file'] = 'حذف ملف أكس أم إل (XML)';
$string['doc'] = 'دوك';
$string['docindex'] = 'فهرس الوثائق:';
$string['documentationintro'] = 'يتم إنشاء هذه الوثائق تلقائيا من تعريف قاعدة بيانات XMLDB. وهي متاحة باللغة الإنجليزية فقط.';
$string['down'] = 'اسفل';
$string['duplicate'] = 'مكرر';
$string['duplicatefieldname'] = 'يوجد حقل اخر بنفس الأسم';
$string['duplicatefieldsused'] = 'الحقول المكررة المستخدمة';
$string['duplicateindexname'] = 'اسم فهرس مكرر';
$string['duplicatekeyname'] = 'مفتاح آخر بهذا الاسم موجود';
$string['duplicatetablename'] = 'يوجد جدول آخر بهذا الاسم';
$string['edit'] = 'تحرير';
$string['edit_field'] = 'تحرير حقل';
$string['edit_field_save'] = 'حفظ الحقل';
$string['edit_index'] = 'تحرير الفهرس';
$string['edit_index_save'] = 'حفظ الفهرس';
$string['edit_key'] = 'تحرير المفتاح';
$string['edit_key_save'] = 'حفظ المفتاح';
$string['edit_table'] = 'تحرير جدول';
$string['edit_table_save'] = 'حفظ الجدول';
$string['edit_xml_file'] = 'حرير ملف أكس أم إل (XML)';
$string['enumvaluesincorrect'] = 'قيم غير صحيحة لحقل التعداد';
$string['expected'] = 'متوقع';
$string['extensionrequired'] = 'عذرا - مطلوب ملحق PHP \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com لهذا الإجراء. الرجاء تثبيت الإضافة إذا كنت تريد استخدام هذه الميزة.';
$string['field'] = 'حقل';
$string['fieldnameempty'] = 'اسم الحقل فارغ';
$string['fields'] = 'حقول';
$string['fieldsnotintable'] = 'الميدان doesn\'t موجود في الجدول';
$string['fieldsusedinindex'] = 'يستخدم هذا الحقل كفهرس';
$string['fieldsusedinkey'] = 'يستخدم هذا الحقل كمفتاح.';
$string['filemodifiedoutfromeditor'] = 'تحذير: تم تعديل الملف محليًا أثناء استخدام محرر XMLDB. سيؤدي الحفظ إلى استبدال التغييرات المحلية.';
$string['filenotwriteable'] = 'الملف غير قابل للكتابة';
$string['fkunknownfield'] = 'يشير المفتاح الخارجي {$a->keyname} على الجدول {$a->tablename} إلى حقل غير موجود في الجدول المشار إليه.';
$string['fkunknowntable'] = 'المفتاح الخارجي {$a->keyname} على الجدول {$a->tablename} يشير إلى جدول غير موجود.';
$string['fkviolationdetails'] = 'يتم انتهاك المفتاح الخارجي {$a->keyname} على الطاولة {$a->tablename} من قبل.';
$string['float2numbernote'] = 'ملاحظة: على الرغم من أن الحقول “float” مدعومة بنسبة 100 ٪ بواسطة XMLDB ، أوصى it\'s بالترحيل إلى حقول “number” بدلاً من ذلك.';
$string['floatincorrectdecimals'] = 'عدد غير صحيح من الكسور العشرية لحقل تعويم';
$string['floatincorrectlength'] = 'طول غير صحيح لحقل تعويم';
$string['generate_all_documentation'] = 'جميع الوثائق';
$string['generate_documentation'] = 'وثائق';
$string['gotolastused'] = 'انتقل إلى آخر ملف مستخدم';
$string['incorrectfieldname'] = 'اسم غير صحيح';
$string['incorrectindexname'] = 'اسم فهرس غير صحيح';
$string['incorrectkeyname'] = 'اسم مفتاح غير صحيح';
$string['incorrecttablename'] = 'اسم جدول غير صحيح';
$string['index'] = 'دليل';
$string['indexes'] = 'فهارس';
$string['indexnameempty'] = 'اسم الفهرس فارغ';
$string['integerincorrectlength'] = 'طول غير صحيح للحقل الصحيح';
$string['key'] = 'مفتاح';
$string['keynameempty'] = 'لا يمكن أن يكون اسم المفتاح فارغًا';
$string['keys'] = 'مفاتيح';
$string['listreservedwords'] = 'قائمة الكلمات المحجوزة<br />(تستخدم للحفاظ على <a href="http://docs.moodle.org/en/XMLDB_reserved_words" target="_blank">XMLDB_reserved_words</a> تحديث)';
$string['load'] = 'حمل';
$string['main_view'] = 'المعاينة الأساسية';
$string['masterprimaryuniqueordernomatch'] = 'يجب سرد الحقول الموجودة في المفتاح الخارجي بنفس الترتيب كما يتم سردها في المفتاح الفريد على الجدول المشار إليه.';
$string['missing'] = 'مفقود';
$string['missingindexes'] = 'تم العثور على فهارس مفقودة';
$string['mustselectonefield'] = 'يجب تحديد حقل واحد لمشاهدة الإجراءات ذات الصلة بالحقل!';
$string['mustselectoneindex'] = 'يجب عليك تحديد فهرس واحد لمشاهدة الإجراءات ذات الصلة بالفهرس!';
$string['mustselectonekey'] = 'يجب عليك تحديد مفتاح واحد لرؤية الإجراءات ذات الصلة الرئيسية!';
$string['newfield'] = 'حقل جديد';
$string['newindex'] = 'فهرس جديد';
$string['newkey'] = 'مفتاح جديد';
$string['newtable'] = 'جدول جديد';
$string['newtablefrommysql'] = 'جدول جديد من MySQL';
$string['new_table_from_mysql'] = 'جدول جديد من MySQL';
$string['nofieldsspecified'] = 'لم يتم تحديد حقول';
$string['nomasterprimaryuniquefound'] = 'يجب تضمين العمود (الأعمدة) الذي مراجع المفاتيح الخارجية في مفتاح أساسي أو فريد في الجدول المشار إليه. ملاحظة ، العمود الموجود في مؤشر فريد ليس جيدًا بما فيه الكفاية.';
$string['nomissingindexesfound'] = 'لم يتم العثور على فهارس مفقودة ، يحتاج DB doesn\'t إلى مزيد من الإجراءات.';
$string['noreffieldsspecified'] = 'لم يتم تحديد حقول مرجعية';
$string['noreftablespecified'] = 'لم يتم العثور على الجدول المرجعي المحدد';
$string['noviolatedforeignkeysfound'] = 'لم يتم العثور على مفاتيح خارجية منتهكة';
$string['nowrongdefaultsfound'] = 'لم يتم العثور على قيم افتراضية غير متناسقة ، لا يحتاج DB إلى إجراءات أخرى.';
$string['nowrongintsfound'] = 'لم يتم العثور على أعداد صحيحة خاطئة ، يحتاج DB doesn\'t إلى مزيد من الإجراءات.';
$string['nowrongoraclesemanticsfound'] = 'لم يتم العثور على أعمدة Oracle باستخدام دلالات BYTE ، يحتاج DB doesn\'t إلى مزيد من الإجراءات.';
$string['numberincorrectdecimals'] = 'عدد غير صحيح من الكسور العشرية لحقل الأرقام';
$string['numberincorrectlength'] = 'طول غير صحيح لحقل الرقم';
$string['numberincorrectwholepart'] = 'جزء رقم صحيح كبير جدًا لحقل الرقم';
$string['pendingchanges'] = 'ملاحظة: لقد أجريت تغييرات على هذا الملف. يمكن حفظها في أي لحظة.';
$string['pendingchangescannotbesaved'] = 'هناك تغييرات في هذا الملف ولكن لا يمكن حفظها! يرجى التحقق من أن كل من الدليل و “install.xml” داخله لديهم أذونات الكتابة لخادم الويب.';
$string['pendingchangescannotbesavedreload'] = 'هناك تغييرات في هذا الملف ولكن لا يمكن حفظها! يرجى التحقق من أن كل من الدليل و “install.xml” داخله لديهم أذونات الكتابة لخادم الويب. ثم أعد تحميل هذه الصفحة ويجب أن تكون قادرًا على حفظ هذه التغييرات.';
$string['pluginname'] = 'محرر XMLDB';
$string['primarykeyonlyallownotnullfields'] = 'لا يمكن أن تكون المفاتيح الأساسية فارغة';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي محرر XMLDB بتخزين أي بيانات شخصية.';
$string['reserved'] = 'محجوز';
$string['reservedwords'] = 'الكلمات المحجوزة';
$string['revert'] = 'ارجع-';
$string['revert_changes'] = 'عكس التغييرات';
$string['save'] = 'حفظ';
$string['searchresults'] = 'نتائج البحث';
$string['selectaction'] = 'اختر الإجراء:';
$string['selectdb'] = 'اختر قاعدة البيانات:';
$string['selectfieldkeyindex'] = 'حدد حقل/مفتاح/فهرس:';
$string['selectonecommand'] = 'يرجى تحديد إجراء واحد من القائمة لعرض كود PHP';
$string['selectonefieldkeyindex'] = 'يرجى تحديد حقل واحد/مفتاح/فهرس من القائمة لعرض رمز PHP';
$string['selecttable'] = 'أختر الجدول:';
$string['table'] = 'جدول';
$string['tablenameempty'] = 'لا يمكن أن يكون اسم الجدول فارغًا';
$string['tables'] = 'جداول';
$string['unknownfield'] = 'يشير إلى حقل غير معروف';
$string['unknowntable'] = 'يشير إلى جدول غير معروف';
$string['unload'] = 'تحميل';
$string['up'] = 'أعلى';
$string['view'] = 'عاين (معاينة)';
$string['viewedited'] = 'معاينة ما تم تحريره';
$string['vieworiginal'] = 'معاينة الاصل';
$string['viewphpcode'] = 'معاينة ترميز بي أتش بي';
$string['view_reserved_words'] = 'عرض الكلمات المحجوزة';
$string['viewsqlcode'] = 'معاينة ترميز أس كيو إل';
$string['view_structure_php'] = 'عرض بنية PHP';
$string['view_structure_sql'] = 'عرض هيكل SQL';
$string['view_table_php'] = 'معاينة جدول بي أتش بي';
$string['view_table_sql'] = 'معاينة جدول أس كيو إل';
$string['viewxml'] = 'XML';
$string['violatedforeignkeys'] = 'المفاتيح الخارجية المنتهك';
$string['violatedforeignkeysfound'] = 'تم العثور على مفاتيح خارجية مخالفة';
$string['violations'] = 'الانتهاكات';
$string['wrong'] = 'خطأ';
$string['wrongdefaults'] = 'تم العثور على افتراضيات خاطئة';
$string['wrongints'] = 'تم العثور على أعداد صحيحة خاطئة';
$string['wronglengthforenum'] = 'طول غير صحيح لحقل التعداد';
$string['wrongnumberofreffields'] = 'عدد خاطئ من الحقول المرجعية';
$string['wrongoraclesemantics'] = 'تم العثور على دلالات أوراكل بيت خاطئة';
$string['wrongreservedwords'] = 'تستخدم حاليا الكلمات المحجوزة<br />(لاحظ أن أسماء الجداول aren\'t مهمة إذا كان استخدام $CFG- > البادئة)';
$string['yesmissingindexesfound'] = '<p>تم العثور على بعض الفهارس المفقودة في DB الخاص بك. فيما يلي تفاصيلهم وبيانات SQL المطلوبة ليتم تنفيذها مع واجهة SQL المفضلة لديك لإنشاء كل منهم. تذكر النسخ الاحتياطي للبيانات الخاصة بك أولا! </p> <p>بعد القيام بذلك ، أوصى it\'s بشدة لتنفيذ هذه الأداة مرة أخرى للتحقق من عدم العثور على الفهارس المفقودة. </p>';
$string['yeswrongdefaultsfound'] = '<p>تم العثور على بعض الافتراضات غير المتناسقة في DB الخاص بك. فيما يلي تفاصيلها وبيانات SQL المطلوبة ليتم تنفيذها باستخدام واجهة SQL المفضلة لديك لإصلاحها جميعًا. تذكر النسخ الاحتياطي للبيانات الخاصة بك أولا! </p> <p>بعد القيام بذلك ، أوصى it\'s بشدة لتنفيذ هذه الأداة المساعدة مرة أخرى للتحقق من عدم العثور على المزيد من الافتراضات غير المتناسقة. </p>';
$string['yeswrongintsfound'] = '<p>تم العثور على بعض الأعداد الصحيحة الخاطئة في DB الخاص بك. فيما يلي تفاصيلها وبيانات SQL المطلوبة ليتم تنفيذها مع واجهة SQL المفضلة لديك لإصلاحها. تذكر النسخ الاحتياطي للبيانات الخاصة بك أولا! </p> <p>بعد إصلاحها ، يوصى بشدة بتنفيذ هذه الأداة مرة أخرى للتحقق من عدم العثور على أعداد صحيحة خاطئة. </p>';
$string['yeswrongoraclesemanticsfound'] = '<p>تم العثور على بعض أعمدة Oracle باستخدام دلالات BYTE في DB الخاص بك. فيما يلي تفاصيلها وبيانات SQL المطلوبة ليتم تنفيذها مع واجهة SQL المفضلة لديك لإنشاء كل منهم. تذكر النسخ الاحتياطي للبيانات الخاصة بك أولا! </p> <p>بعد القيام بذلك ، أوصى it\'s بشدة لتنفيذ هذه الأداة مرة أخرى للتحقق من عدم العثور على دلالات خاطئة أكثر. </p>';
