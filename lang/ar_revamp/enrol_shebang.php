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

$string['description'] = '<p style="text-align: justify">{$a->a}<br /><br />هذا البرنامج المساعد للتسجيل يوفر وسيلة لاستهلاك رسائل بانر® التي تم إنشاؤها من لومينيس الرسائل وسيط. هذا البرنامج المساعد ليس Ellucian (سابقا SunGard HE) المنتج ، ولا يؤيد ولا يدعمها Ellucian. يتم توفير هذه الوحدة كما هي ، مع عدم وجود ضمانات أو ضمانات ، سواء صريحة أو ضمنية. استخدمه على مسؤوليتك الخاصة. <br /><br />يرجى مراجعة ملف README.md في الدليل المساعد للحصول على معلومات تتعلق بالأمن والأداء القضايا. لا تقم بتمكين هذا البرنامج المساعد حتى يكون لديك حق الوصول إلى البرنامج النصي post.php. <br /><br />لتنفيذ المهام الإدارية ، استخدم <a href="{$a->b}">المسؤول. المرافق</a>. </p>';
$string['ERR_CONFIGS_NOTSET'] = 'لم يتم العثور على إعدادات التكوين';
$string['ERR_COURSECAT_ZERO'] = 'تعذر تحديد فئة لدورة جديدة';
$string['ERR_COURSE_IDNUMBER'] = 'رقم معرف الدورة غير صالح';
$string['ERR_CREATE_CHLID_COURSE'] = 'فشل في إضافة دورة الطفل إلى ميتاكورس';
$string['ERR_CREATE_CROSSLIST_GROUP'] = 'فشل في إنشاء مجموعة المقررات الدراسية';
$string['ERR_CREATE_PARENT_COURSE'] = 'فشل في إنشاء دورة دراسية أصل قائمة متقاطعة';
$string['ERR_CROSSLISTNOTENABLED'] = 'لم يتم تمكين الإدراج التبادلي';
$string['ERR_DATADIR_CREATE'] = 'غير قادر على إنشاء دليل البيانات enrol_shebang';
$string['ERR_DATADIR_MESGLOG'] = 'تعذر إنشاء دليل تسجيل الرسائل';
$string['ERR_DATADIR_PROCLOG'] = 'غير قادر على إنشاء دليل تسجيل العملية';
$string['ERR_DATAFILE_NOFILE'] = 'لم يتم العثور على ملف الاستيراد أو غير قابل للقراءة';
$string['ERR_DATAFILE_NOOPEN'] = 'تعذر تأمين ملف الاستيراد';
$string['ERR_ENROL_INSERT'] = 'تعذر إنشاء مثيل التسجيل في الدورة';
$string['ERR_ENROLL_FAIL'] = 'فشل في تسجيل شخص في قسم الدورة';
$string['ERR_ENROLL_ROLETYPE_BADMAP'] = 'تعيين نوع الدور غير صالح';
$string['ERR_ENROLL_ROLETYPE_NOMAP'] = 'لا تعيين لنوع الدور الذي تم تكوينه';
$string['ERR_MEMBERSHIP_IDTYPE'] = 'تعذر تحديد نوع العضوية (المعرف)';
$string['ERR_MESGLOG_CLOSE'] = 'فشل إغلاق ملف تسجيل الرسائل';
$string['ERR_MESGLOG_NOOPEN'] = 'تعذر فتح ملف تسجيل الرسائل';
$string['ERR_METANOTENABLED'] = 'لم يتم تمكين الإدراج التبادلي';
$string['ERR_MISSINGVAL_USERNAME'] = 'قيمة اسم المستخدم فارغة';
$string['ERR_MSG_NOHEADERS'] = 'لم يتم العثور على رؤوس رسائل HTTP المطلوبة';
$string['ERR_PERSON_SOURCE_ID'] = 'معرف مصدر شخص غير صالح';
$string['ERR_PROCLOG_CLOSE'] = 'فشل إغلاق ملف تسجيل العملية';
$string['ERR_PROCLOG_NOOPEN'] = 'غير قادر على فتح ملف تسجيل العملية';
$string['ERR_RECORDNOTFOUND'] = 'لم يتم العثور على السجل';
$string['ERR_SUSPEND_FAIL'] = 'فشل في إيقاف تسجيل المستخدم';
$string['ERR_UNENROLL_FAIL'] = 'فشل في إلغاء تسجيل شخص من قسم الدورة التدريبية';
$string['ERR_UPDATE_CROSSLIST_GROUP'] = 'فشل تحديث القائمة التبادلية بمعرف مجموعة الدورة التدريبية';
$string['ERR_XMLLIBS_NOTFOUND'] = 'مكتبات XML المطلوبة غير موجودة';
$string['ERR_XMLPARSER_CREATE'] = 'فشل إنشاء xml_parser';
$string['HELP_MONITOR_EMAILS'] = 'قائمة عناوين البريد الإلكتروني ، مفصولة بفواصل أو منقوطة ، والتي لإرسال تنبيهات النشاط.';
$string['HELP_MONITOR_THRESHOLD'] = 'عدد الدقائق التي بعدها لم يكن هناك نشاط يجب إرسال بريد إلكتروني تنبيه.';
$string['HELP_RESPONSES_200_ON_ERROR'] = 'حتى عند فشل معالجة الرسالة الاستجابة مع رمز حالة HTTP 200 لمنع وسيط رسائل Luminis من تعليق الإرسال.';
$string['HELP_RESPONSES_EMAILS'] = 'قائمة عناوين البريد الإلكتروني ، مفصولة بفواصل أو شبه نقطتين ، والتي لإرسال إشعارات الخطأ.';
$string['HELP_RESPONSES_NOTIFY_ON_ERROR'] = 'إرسال إشعار البريد الإلكتروني عند حدوث خطأ في معالجة الرسائل (تقتصر على رسالة واحدة كل 30 دقيقة).';
$string['INF_COURSEDELETE_NOACTION'] = 'لم يتم اتخاذ أي إجراء لحذف بالطبع';
$string['INF_COURSE_TERM_FILTERED'] = 'تمت تصفية مدة الدورة';
$string['INF_CRON_MONITOR_ALERT'] = 'تنبيه مهمة المراقبة';
$string['INF_CRON_MONITOR_FINISH'] = 'SHEBanG كرون: انتهت مهمة المراقبة.';
$string['INF_CRON_MONITOR_MSGTHRESHOLD'] = 'SHEBanG cron: لم يتم تجاوز الحد الزمني للرسالة الأخيرة.';
$string['INF_CRON_MONITOR_NOTICESENT'] = 'SHEBanG كرون: إرسال إشعار بالبريد الإلكتروني إلى {$a}.';
$string['INF_CRON_MONITOR_NOTICETHRESHOLD'] = 'SHEBanG كرون: لم يتم تجاوز الحد الزمني للإشعار الأخير.';
$string['INF_CRON_MONITOR_START'] = 'SHEBanG كرون: تبدأ مهمة المراقبة.';
$string['INF_TOOLS_IMPORT_FILENOTFOUND'] = 'لم يتم العثور على الملف المحدد';
$string['INF_TOOLS_IMPORT_PROGRESS'] = '{$و- > block_read} من {$و- > block_الإجمالي} كتل قراءة';
$string['INF_USERCREATE_NOACTION'] = 'لم يتم اتخاذ أي إجراء لإنشاء مستخدم';
$string['INF_USERDELETE_NOACTION'] = 'لم يتم اتخاذ أي إجراء لحذف إعادة وضع المستخدم';
$string['LBL_COURSE'] = 'رسائل الدورة (القسم)';
$string['LBL_COURSE_CATEGORY'] = 'فئة الدورات الجديدة';
$string['LBL_COURSE_CATEGORY_DEPT'] = 'حسب القسم';
$string['LBL_COURSE_CATEGORY_ID'] = 'فئة ل \'Use الحالية \\';
$string['LBL_COURSE_CATEGORY_NEST'] = 'عش: الترميم/القسم';
$string['LBL_COURSE_CATEGORY_PICK'] = 'استخدام موجود';
$string['LBL_COURSE_CATEGORY_TERM'] = 'حسب المدة';
$string['LBL_COURSE_FULLNAME_CHANGES'] = 'تطبيق التغييرات على الاسم الكامل على التحديثات';
$string['LBL_COURSE_FULLNAME_PATTERN'] = 'نمط للاسم الكامل للدورة';
$string['LBL_COURSE_FULLNAME_UPPERCASE'] = 'فرض الاسم الكامل للدورة إلى الحالة العليا';
$string['LBL_COURSE_help'] = '<p><ul><li>مرشح المصطلح - قائمة مفصولة بفواصل من قيم المصدر المصطلحي التي تحدد شروط الدورة المراد معالجتها. </li><li>فئة الدورات الجديدة - يحدد فئة الدورات المستخدمة في الدورات التي تم إنشاؤها حديثا:<ul><li>حسب الفصل الدراسي - يتم تصنيف الدورات حسب الفصل الدراسي</li><li>حسب القسم - يتم تصنيف الدورات حسب القسم الأكاديمي</li><li>عش: الفئة / القسم - يتم تصنيف الدورات حسب القسم الأكاديمي التابع له فئات المصطلح الأكاديمي</li><li>استخدام القائمة: أماكن دورات جديدة في فئة محددة</li></ul></li><li>الفئة ل \'Use Existing\' - فئة لاستخدامها عندما مختارة. </li><li>الأقسام التي تعتمد على تواريخ بدء/إيقاف - عند تحديدها ، قم بإنشاء العديد من الأقسام (الأسابيع) اللازمة لتتزامن مع تواريخ بدء/إيقاف الدورة. </li><li>نمط للاسم الكامل بالطبع - نمط للاستخدام للاسم الكامل بالطبع. الرموز المميزة المتاحة هي:<ul><li>% termcode% - الرمز المستخدم في الفصل الدراسي ، على سبيل المثال 201010</li><li>% termdesc% - وصف المصطلح الأكاديمي</li><li>% الاسم الكامل% - بالطبع section\'s الاسم الكامل% اسم</li><li>طويل% - بالطبع section\'s اسم طويل < / li ><li>% اسم قصير% - بالطبع section\'s اسم قصير</li><li>%sourceid% - بالطبع section\'s رمز راية (CRN)</li><li>%deptcode% - رمز القسم ، تم تحليلها من الاسم الطويل والواصلة (-) محدد</li><li>%deptname% - اسم القسم. </li><li>% parentcode% - الأصل course\'s مصدر/معرف</li><li>% coursenum% - Course\'s رقم</li><li>%sectionnum% - رقم القسم</li></ul></li><li>فرض الاسم الكامل للدورة إلى الحالة العليا - تغيير الاسم الكامل إلى الحقيبة العليا. </li><li>تطبيق التغييرات على الاسم الكامل على التحديثات - تحديث الاسم الكامل للدورة مع محتويات رسالة LMB ، وإلا الحفاظ على الاسم الكامل. </li><li>نمط للاسم القصير بالطبع - نمط للاسم القصير بالطبع. استخدم نفس الرموز كما هو الحال مع الاسم الكامل بالطبع. </li><li>فرض اسم قصير بالطبع إلى الحالة العليا - تغيير الاسم القصير إلى الحالة العليا. </li> <li>تطبيق التغييرات على الاسم القصير على التحديثات - تحديث الاسم القصير للدورة مع محتويات رسالة LMB ، وإلا الحفاظ على الاسم القصير. </li><li>إخفاء الدورات عند إنشائها - لن تكون الدورات التي تم إنشاؤها حديثًا مرئية للطلاب. </li><li>حرف الرائدة قطاع من معرف بالطبع الأصل - عدد الأحرف الرائدة ، إن وجدت ، لتجريد من معرف المصدر course\'s الأصل.</li></ul></p>';
$string['LBL_COURSE_HIDDEN'] = 'إخفاء الدورات عند إنشائها';
$string['LBL_COURSE_PARENT_STRIPLEAD'] = 'حرف الرائدة قطاع من معرف بالطبع الأم';
$string['LBL_COURSE_SECTIONS_EQUAL_WEEKS'] = 'أقسام على أساس تواريخ بدء/إيقاف';
$string['LBL_COURSE_SHORTNAME_CHANGES'] = 'تطبيق التغييرات على الاسم القصير على التحديثات';
$string['LBL_COURSE_SHORTNAME_PATTERN'] = 'نمط للاسم القصير للدورة';
$string['LBL_COURSE_SHORTNAME_UPPERCASE'] = 'فرض اسم قصير بالطبع إلى الحالة العليا';
$string['LBL_COURSE_TERM_FILTER'] = 'مرشح المدى';
$string['LBL_CROSSLIST'] = 'إدراج متقاطع';
$string['LBL_CROSSLIST_ENABLED'] = 'عملية الإدراج التبادلي للدورة التدريبية';
$string['LBL_CROSSLIST_FULLNAME_PREFIX'] = 'بادئة الاسم الكامل القائمة المتقاطعة';
$string['LBL_CROSSLIST_GROUPS'] = 'المقيدون في مجموعات على أساس دورات الأطفال';
$string['LBL_CROSSLIST_help'] = '<p>تؤثر هذه الإعدادات على كيفية التعامل مع أقسام الدورة المدرجة في القائمة. </p><p><ul><li>معالجة القوائم المتقاطعة للدورة - تمكين معالجة < membership > رسائل المجموعة ، أي الدورات الفرعية المدرجة. </li><li>تنفيذ القوائم المتقاطعة باستخدام - تحديد ما إذا كان سيتم تنفيذ دورة مدرجة كدورة تدريبية أو دورة عادية حيث يتم إعادة توجيه التسجيل إلى الدورة الأم. مع metacourses ، يتم التسجيل في دورة الطفل ، كالعادة ، و مودل سينسكرونيسس التسجيل. </li><li>مجموعة الملتحقين على أساس دورات الطفل - إنشاء مجموعات في الدورة الأم التي تتوافق مع دورات الطفل ، وملء لهم وفقا لذلك. </li><li>القائمة المتقاطعة بادئة الاسم الكامل - بادئة للاسم الكامل بالطبع الأصل عبر القائمة. </li><li>بادئة الاسم القصير القائمة المتقاطعة - بادئة للاسم القصير بالطبع الأصل عبر القائمة. </li><li>إخفاء دورات الطفل عند سرد متقاطع - يجعل دورة مخفية بعد أن تم تعيينها كدورة الطفل. </li></ul></p>';
$string['LBL_CROSSLIST_HIDE_ON_PARENT'] = 'إخفاء دورات الأطفال عند إدراج قائمة متقاطعة';
$string['LBL_CROSSLIST_SHORTNAME_PREFIX'] = 'بادئة الاسم القصير القائمة التبادلية';
$string['LBL_DISCLAIMER'] = 'الترخيص وإخلاء المسؤولية';
$string['LBL_DISCLAIMER_help'] = '<h4 style="width: 100%; text-align: center;">SHEBanG التسجيل المساعد</h4><p style="width: 100%; text-align: center;">حقوق الطبع والنشر © 2010 جامعة ولاية أبالاش ، بون ، NC</p><p style="text-align: justify">موزعة بموجب شروط رخصة غنو العامة الإصدار 3. هذا البرنامج هو برنامج مجاني: يمكنك إعادة توزيعه و/أو تعديله بموجب شروط رخصة غنو العامة التي نشرتها مؤسسة البرمجيات الحرة ، إما الإصدار 3 من الترخيص ، أو (حسب اختيارك) أي إصدار لاحق. يتم توزيع<br /><br />هذا البرنامج على أمل أن يكون مفيدا ، ولكن دون أي ضمان ؛ حتى دون ضمان ضمنية للتسويق أو الملاءمة لغرض معين. انظر رخصة جنو العامة لمزيد من التفاصيل. <br /><br />يجب أن تكون قد حصلت على نسخة من رخصة جنو العامة مع هذا البرنامج. وإذا لم يكن الأمر كذلك ، انظر <a href="http://www.gnu.org/licenses/">www.gnu.org/licenses/</a>. </p>';
$string['LBL_ENROLL'] = 'تعيينات دور التسجيل';
$string['LBL_ENROLL_help'] = '<p>تحدد تعيينات التسجيل دور الموودل المستخدم عندما يتم تعيين دور في دورة دراسية. لدور LMB/IMS معين يستخدم في < membership > الرسائل ، حدد أي دور Moodle لاستخدامه. </p>';
$string['LBL_ENROLLMENTS'] = 'التسجيل';
$string['LBL_ENROLLMENTS_DELETE_INACTIVE'] = 'غير نشط مثل الحذف';
$string['LBL_ENROLLMENTS_help'] = '<p>تؤثر هذه الإعدادات على كيفية < membership > التعامل مع الرسائل (للأشخاص). </p><ul><li>غير نشط نفس الحذف - عند تمكين التسجيل سيتم حذف عندما يكون رسالة العضوية حالة دور تشير إلى غير نشطة</li></ul>';
$string['LBL_ENROLL_ROLEMAP_01'] = 'المتعلم (01) إلى';
$string['LBL_ENROLL_ROLEMAP_02'] = 'مدرب (02) إلى';
$string['LBL_ENROLL_ROLEMAP_03'] = 'المحتوى (03) إلى';
$string['LBL_ENROLL_ROLEMAP_04'] = 'عضو (04) إلى';
$string['LBL_ENROLL_ROLEMAP_05'] = 'المدير (05) إلى';
$string['LBL_ENROLL_ROLEMAP_06'] = 'منتور (06) إلى';
$string['LBL_ENROLL_ROLEMAP_07'] = 'المشرف. (07) إلى';
$string['LBL_ENROLL_ROLEMAP_08'] = 'تعليم Asst. (08) إلى';
$string['LBL_ENROLL_ROLE_NOMAP'] = 'لم يتم تعيين';
$string['LBL_LOGGING'] = 'تسجيل الدخول';
$string['LBL_LOGGING_DIRPATH'] = 'مسار دليل السجل';
$string['LBL_LOGGING_help'] = '<p>تؤثر هذه الإعدادات على تسجيل الرسائل والعمليات. </p><ul><li>كتابة الأخطاء فقط - عند التحقق ، سيتم إجراء إدخالات السجل معالجة فقط عند حدوث خطأ. </li><li>كتابة رسالة XML - عند التحقق ، سيتم تسجيل كل رسالة يتم تلقيها من LMB إلى ملف في الدليل الفرعي enrol_shebang لدليل moodledata. </li><li>تعليق قفل - لا تسلسل. لن يتم تأمين ملف سجل الرسائل حصريًا حيث يعالج كل عملية عامل استيراد رسالة LMB POST الخاصة به. </li><li>مسار دليل السجل - دليل بديل لوضع ملفات سجل العملية والرسائل. </li></ul>';
$string['LBL_LOGGING_LOGXML'] = 'كتابة رسالة XML';
$string['LBL_LOGGING_NOLOGLOCK'] = 'تعليق قفل';
$string['LBL_LOGGING_ONLYERRORS'] = 'كتابة الأخطاء فقط';
$string['LBL_MONITOR'] = 'مراقبة';
$string['LBL_MONITOR_EMAILS'] = 'إعلام عنوان (عناوين) البريد الإلكتروني';
$string['LBL_MONITOR_help'] = '<p>إذا تم تمكين هذه الميزة يمكنك طلب إشعارات البريد الإلكتروني ليتم إرسالها عندما لا يكون هناك نشاط لأكثر من عدد محدد من الدقائق. يتم إجراء الفحص أثناء مهمة جهاز العرض المجدولة بحيث يعتمد تكرار المراقبة عند تلقي آخر رسالة على تكوين المهمة. </p><p><ul><li>بدء الإخطارات بعد - العتبة ، في دقائق ، وبعد ذلك يجب إرسال إشعار إذا لم يكن هناك نشاط. سيتم إرسال الإشعارات كل 30 دقيقة بعد ذلك حتى تصل رسالة LMB جديدة. </li><li>إعلام عنوان (عناوين) البريد الإلكتروني - قائمة مفصولة بفواصل من عناوين البريد الإلكتروني التي لإرسال الإخطار. </li></ul></p>';
$string['LBL_MONITOR_THRESHOLD'] = 'بدء الإشعارات بعد';
$string['LBL_PERSON'] = 'رسائل الشخص';
$string['LBL_PERSON_ADDRESS'] = 'استيراد معلومات العنوان';
$string['LBL_PERSON_ADDRESS_CHANGES'] = 'تطبيق التغييرات على العنوان على التحديثات';
$string['LBL_PERSON_AUTH_METHOD'] = 'طريقة جديدة users\' auth.';
$string['LBL_PERSON_COUNTRY'] = 'البلد للمستخدمين الجدد';
$string['LBL_PERSON_CREATE'] = 'إنشاء حسابات مستخدمين';
$string['LBL_PERSON_DELETE'] = 'الإجراء عند إعادة الوضع = 3 (حذف)';
$string['LBL_PERSON_DELETE_DELETE'] = 'حذف';
$string['LBL_PERSON_DELETE_NOACTION'] = 'لا يوجد إجراء';
$string['LBL_PERSON_DELETE_UNENROL'] = 'إلغاء التسجيل';
$string['LBL_PERSON_EMAIL_CHANGES'] = 'تطبيق التغييرات على البريد الإلكتروني على التحديثات';
$string['LBL_PERSON_FIRSTNAME_CHANGES'] = 'تطبيق التغييرات على الاسم الأول على التحديثات';
$string['LBL_PERSON_FULLNAME_DESC'] = 'استخدام الاسم الكامل لوصف المستخدم';
$string['LBL_PERSON_help'] = '<p>تؤثر هذه الإعدادات على كيفية < person > التعامل مع الرسائل. </p><ul><li>إنشاء حسابات المستخدمين - عند تمكين سيتم إنشاء حسابات المستخدمين Moodle إذا لم تكن موجودة بالفعل عند استلام رسالة شخص LMB. </li><li>الإجراء عند إعادة الوضع = 3 (حذف) - الإجراء الذي يجب اتخاذه عند < person > وصول رسالة مع إعادة وضع تشير إلى أن الشخص قد تم حذفه من الشعار. </li><li>حقل المصدر لاسم المستخدم - الحقل في الرسالة التي تأخذ اسم المستخدم مودل. </li><li>Luminis\' المصدر كما فشل آمنة - إذا لم يكن من الممكن تحديد اسم المستخدم كما تم تكوينه ، استخدم مصدر لومينيس (قيمة فريدة). </li><li>جديد users\' auth. طريقة - طريقة المصادقة لاستخدامها للمستخدمين الذين تم إنشاؤها حديثا. </li><li>مجال Shibboleth للمستخدمين الجدد - إذا تم استخدام مصادقة Shibboleth للمستخدمين الجدد ، مجال لإلحاق اسم المستخدم لمطابقة epn مؤهل بالكامل Shibboleth. </li><li>حقل المصدر لكلمة مرور المستخدم - إذا تم استخدام المصادقة اليدوية ، يحدد مصدر كلمة المرور الأولية. </li><li>الحفاظ على كلمات المرور تحديث - عند التحقق سيتم تحديث كلمات المرور users\' من رسالة LMB. </li><li>تطبيق التغييرات على الاسم الأول على التحديثات - الكتابة فوق الاسم الأول user\'s الحالي بالاسم الأول من رسالة LMB. </li><li>تطبيق التغييرات على الاسم الأخير على التحديثات - الكتابة فوق اسم العائلة user\'s الحالي مع اسم العائلة من رسالة LMB. </li><li>استيراد معلومات الهاتف - ملء معلومات الهاتف user\'s من رسالة LMB. </li><li>تطبيق التغييرات على الهاتف على التحديثات - الكتابة فوق الهاتف user\'s الحالي مع الهاتف من رسالة LMB. </li><li>استيراد معلومات العنوان - ملء معلومات عنوان user\'s من رسالة LMB. </li><li>تطبيق التغييرات على العنوان على التحديثات - الكتابة فوق عنوان user\'s الحالي مع العنوان من رسالة LMB. </li><li>حقل المصدر لمدينة user\'s - حقل في الرسالة التي لاتخاذ مدينة user\'s (محلة). </li><li>المنطقة الافتراضية/المدينة - إذا كان لا يمكن تحديد المدينة كما تم تكوينها من رسالة LMB ، القيمة لاستخدامها لمدينة user\'s جديدة. </li><li>بلد للمستخدمين الجدد - بلد لاستخدامها للمستخدمين الذين تم إنشاؤها حديثا. </li><li>استخدم SCTID للرقم التعريفي - عند التحقق سيتم ملء حقل معرف المستخدم Moodle باستخدام معرف المستخدم SCTID (Banner) بدلاً من معرف المصدر (Luminis).</li><li><nickname> وإلا <givenname> يتم استخدام العنصر. </li><li>استخدام اسم كامل لوصف المستخدم - عند التحقق من حقل وصف المستخدم مودل سيتم ملء مع <fn> العنصر. </li></ul>';
$string['LBL_PERSON_IDNUMBER_SCTID'] = 'استخدام SCTID لرقم التعريف';
$string['LBL_PERSON_LASTNAME_CHANGES'] = 'تطبيق التغييرات على الاسم الأخير على التحديثات';
$string['LBL_PERSON_LOCALITY'] = 'حقل المصدر لمدينة user\'s';
$string['LBL_PERSON_LOCALITY_DEF'] = 'القيمة الافتراضية التي تم تكوينها';
$string['LBL_PERSON_LOCALITY_DEFAULT'] = 'المنطقة الافتراضية / المدينة';
$string['LBL_PERSON_LOCALITY_IFF'] = 'محلية إذا كانت موجودة ، وإلا الافتراضي';
$string['LBL_PERSON_LOCALITY_MSG'] = 'حقل المنطقة من رسالة LMB';
$string['LBL_PERSON_NICKNAME_PREFER'] = 'استخدام الاسم المستعار لاسم المستخدم الأول';
$string['LBL_PERSON_PASSWORD'] = 'حقل المصدر لكلمة مرور المستخدم';
$string['LBL_PERSON_PASSWORD_CHANGES'] = 'الحفاظ على تحديث كلمات المرور';
$string['LBL_PERSON_PASSWORD_INFO'] = 'فعالة فقط للحصول على المصادقة اليدوية.';
$string['LBL_PERSON_PASSWORD_RANDOM'] = 'سلسلة عشوائية';
$string['LBL_PERSON_PASSWORD_USERID_LOGON'] = 'كلمة مرور لافتة';
$string['LBL_PERSON_PASSWORD_USERID_SCTID'] = 'كلمة مرور SCTID';
$string['LBL_PERSON_SHIB_DOMAIN'] = 'مجال Shibboleth للمستخدمين الجدد';
$string['LBL_PERSON_TELEPHONE'] = 'استيراد معلومات الهاتف';
$string['LBL_PERSON_TELEPHONE_CHANGES'] = 'تطبيق التغييرات على الهاتف على التحديثات';
$string['LBL_PERSON_USERNAME'] = 'حقل المصدر لاسم المستخدم';
$string['LBL_PERSON_USERNAME_EMAIL'] = 'عنوان البريد الإلكتروني (اسم المستخدم @domain)';
$string['LBL_PERSON_USERNAME_FAILSAFE'] = 'Luminis\' المصدر كما فشل آمنة';
$string['LBL_PERSON_USERNAME_FAILSAFE_INFO'] = 'تستخدم إذا لم يتم الكشف عن اسم المستخدم وفارغ خلاف ذلك';
$string['LBL_PERSON_USERNAME_USERID_EMAIL'] = 'اسم مستخدم البريد الإلكتروني (لا مجال)';
$string['LBL_PERSON_USERNAME_USERID_LOGON'] = 'اسم مستخدم الشعار';
$string['LBL_PERSON_USERNAME_USERID_SCTID'] = 'معرف الشعار';
$string['LBL_RESPONSES'] = 'استجابات الملقم';
$string['LBL_RESPONSES_200_ON_ERROR'] = 'إرسال هتب 200 على الخطأ';
$string['LBL_RESPONSES_EMAILS'] = 'إعلام عنوان (عناوين) البريد الإلكتروني';
$string['LBL_RESPONSES_NOTIFY_ON_ERROR'] = 'إعلام بالخطأ';
$string['LBL_SECURE'] = 'الأمان (الاتصالات)';
$string['LBL_SECURE_help'] = '<p>إذا لم تتمكن في بيئة الاستضافة الخاصة بك من تقييد الوصول إلى ملف <b>آمن/post .php</b> باستخدام تكوينات Apache أو ملف.htaccess ، فيمكنك اختياريًا توفير اسم مستخدم وكلمة مرور هنا. <br /><br />إذا كان بإمكانك تأمين الدليل/الملف باستخدام تكوينات Apache أو ملف.htaccess ، فلا داعي لاستخدام هذه الميزة ، ويجب ترك كل من حقلي اسم المستخدم وكلمة المرور فارغين. </p><p><ul><li>اسم المستخدم - اسم مستخدم لاستخدامه للدخول</li><li>كلمة المرور - كلمة مرور مقابلة لاستخدامها للوصول</li><li>مصادقة HTTP. الطريقة - ملخص (افتراضي) أو أساسي (نص واضح)</li></ul></p>';
$string['LBL_SECURE_METHOD'] = 'طريقة مصادقة HTTP';
$string['LBL_SECURE_METHOD_BASIC'] = 'أساسي';
$string['LBL_SECURE_METHOD_DIGEST'] = 'هضم';
$string['LBL_SECURE_PASSWD'] = 'كلمة السر';
$string['LBL_SECURE_USERNAME'] = 'اسم المستخدم';
$string['LBL_TOOLS_FILES'] = 'SHEBanG إدارة الملفات';
$string['LBL_TOOLS_IMPORT'] = 'ملف استيراد SHEBanG';
$string['LBL_TOOLS_IMPORT_CANCEL'] = 'ألغى';
$string['LBL_TOOLS_IMPORT_help'] = '<p>استيراد ملف تم تحميله مسبقًا ، أو تحميل ملف جديد.</p>';
$string['LBL_TOOLS_IMPORT_LINK_DELETE'] = 'حذف ملف';
$string['LBL_TOOLS_IMPORT_LINK_IMPORT'] = 'استيراد ملف';
$string['LBL_TOOLS_IMPORT_SAVE'] = 'حفظ إلى ملفات شيبانغ';
$string['LBL_TOOLS_IMPORT_SELECT'] = 'تحديد ملف لاستيراده';
$string['LBL_TOOLS_IMPORT_UPLOAD'] = 'تحميل ملف أو تحديده';
$string['LBL_TOOLS_INDEX'] = 'المرافق العامة لـ SHEBanG';
$string['LBL_TOOLS_LINK'] = 'الأدوات المساعدة الإدارية: <a href="{$a}">اضغط هنا</a>';
$string['LBL_VERSION'] = 'SHEBanG التسجيل البرنامج المساعد الإصدار {$a}';
$string['monitor_activity_task_name'] = 'مهمة نشاط مراقب SHEBanG';
$string['pluginname'] = 'شيبانغ';
$string['shebang:config'] = 'تكوين مثيل التسجيل في المسار';
$string['shebang:unenrol'] = 'إلغاء تسجيل المستخدمين من الدورة';
