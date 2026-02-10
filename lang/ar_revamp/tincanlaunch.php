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

$string['apCreationFailed'] = 'فشل إنشاء موفر نشاط مستجمع المياه.';
$string['badarchive'] = 'يجب توفير ملف مضغوط صالح';
$string['badimsmanifestlocation'] = 'تم العثور على ملف tincan.xml لكنه لم يكن في جذر ملف zip الخاص بك ، يرجى إعادة حزم الدورة';
$string['badmanifest'] = 'بعض أخطاء البيان: راجع سجل الأخطاء';
$string['behaviorheading'] = 'سلوك الوحدة النمطية';
$string['checkcompletion'] = 'التحقق من اكتمال';
$string['completionexpiry'] = 'انتهاء الصلاحية';
$string['completionexpirygroup'] = 'ينتهي الانتهاء بعد (أيام)';
$string['completionexpirygroup_help'] = 'إذا تم التحقق ، عند البحث عن الانتهاء سوف Moodle ننظر فقط في البيانات المخزنة في LRS في الأيام X السابقة. لن يتم تعيين إكمال للمتعلمين الذين أكملوا من قبل ولكن انتهت مدة إتمامهم الآن.';
$string['completionverb'] = 'فعل';
$string['completionverbgroup'] = 'تتبع الإكمال حسب الفعل (ب)';
$string['completionverbgroup_help'] = 'سوف Moodle البحث عن البيانات حيث يكون الممثل هو المستخدم الحالي ، الكائن هو معرف النشاط المحدد والفعل هو مجموعة واحدة هنا. إذا وجدت عبارة مطابقة ، سيتم وضع علامة على النشاط كاملة.';
$string['eventactivitycompleted'] = 'اكتمل النشاط';
$string['eventactivitylaunched'] = 'النشاط الذي أُطلق';
$string['expirecredentials'] = 'انتهاء بيانات الاعتماد';
$string['idmissing'] = 'يجب تحديد معرف course_module أو معرف مثيل';
$string['lrsdefaults'] = 'إعدادات LRS الافتراضية';
$string['lrsheading'] = 'إعدادات LRS';
$string['lrssettingdescription'] = 'بشكل افتراضي ، يستخدم هذا النشاط إعدادات LRS العالمية الموجودة في إدارة الموقع > المكونات الإضافية > وحدات النشاط > رابط تشغيل القصدير. لتغيير إعدادات هذا النشاط المحدد ، حدد إلغاء تأمين الإعدادات الافتراضية.';
$string['modulename'] = 'القصدير يمكن إطلاق الرابط';
$string['modulename_help'] = 'المكونات في الموودل التي تسمح لإطلاق محتوى القصدير يمكن (xAPI) الذي يتم بعد ذلك تتبع إلى LRS منفصلة.';
$string['modulenameplural'] = 'القصدير يمكن إطلاق الروابط';
$string['nomanifest'] = 'حزمة ملف غير صحيحة - tincan.xml مفقود';
$string['overridedefaults'] = 'فتح الافتراضيات';
$string['overridedefaults_help'] = 'يسمح للنشاط أن يكون إعدادات LRS مختلفة عن إعدادات LRS الافتراضية على مستوى الموقع.';
$string['pluginadministration'] = 'القصدير يمكن إطلاق إدارة الارتباط';
$string['pluginname'] = 'القصدير يمكن إطلاق الرابط';
$string['tincanactivityid'] = 'معرف النشاط';
$string['tincanactivityid_help'] = 'تحديد IRI للنشاط الأساسي الذي يتم إطلاقه.';
$string['tincanlaunch'] = 'القصدير يمكن إطلاق الرابط';
$string['tincanlaunch:addinstance'] = 'إضافة نشاط علبة القصدير (xAPI) جديد إلى دورة';
$string['tincanlaunch_attempt'] = 'بدء تسجيل جديد';
$string['tincanlaunch_completed'] = 'اكتملت التجربة!';
$string['tincanlaunchcustomacchp'] = 'الصفحة الرئيسية للحساب المخصص';
$string['tincanlaunchcustomacchp_help'] = 'إذا دخلت ، سوف مودل استخدام هذه الصفحة الرئيسية جنبا إلى جنب مع حقل ملف تعريف المستخدم رقم الهوية لتحديد المتعلم. إذا لم يتم إدخال رقم الهوية للمتعلم ، سيتم تحديدهم بدلاً من ذلك عن طريق البريد الإلكتروني أو رقم معرف الموودل. ملاحظة: إذا تم تغيير معرف learner\'s ، فسيفقد الوصول إلى التسجيلات المرتبطة بمعرفات سابقة وقد تتم إعادة تعيين بيانات الإكمال. قد تتأثر التقارير الموجودة في LRS أيضًا.';
$string['tincanlaunchlrsauthentication'] = 'دمج LRS';
$string['tincanlaunchlrsauthentication_help'] = 'استخدم ميزات تكامل إضافية لإنشاء بيانات اعتماد مصادقة جديدة لكل عملية تشغيل لـ LRSs المدعومة.';
$string['tincanlaunchlrsauthentication_option_0'] = 'لا شيء';
$string['tincanlaunchlrsauthentication_option_1'] = 'مستجمعات المياه';
$string['tincanlaunchlrsauthentication_option_2'] = 'خزانة التعلم 1';
$string['tincanlaunchlrsauthentication_watershedhelp'] = 'ملاحظة: لدمج مستجمعات المياه ، لا يتطلب موفر النشاط تمكين الوصول إلى واجهة برمجة التطبيقات.';
$string['tincanlaunchlrsauthentication_watershedhelp_label'] = 'تكامل مستجمعات المياه';
$string['tincanlaunchlrsduration'] = 'مدة';
$string['tincanlaunchlrsduration_default'] = '9000';
$string['tincanlaunchlrsduration_help'] = 'تستخدم مع \'LRS الأساسية المتكاملة authentication\'. يطلب من LRS الاحتفاظ ببيانات الاعتماد صالحة لهذا العدد من الدقائق.';
$string['tincanlaunchlrsendpoint'] = 'نقطة النهاية';
$string['tincanlaunchlrsendpoint_help'] = 'نقطة نهاية LRS (على سبيل المثال http://lrs.example.com/endpoint/). يجب أن تتضمن شرطة مائلة للأمام.';
$string['tincanlaunchlrsfieldset'] = 'القيم الافتراضية لإعدادات نشاط رابط إطلاق TinCan';
$string['tincanlaunchlrsfieldset_help'] = 'هذه هي القيم الافتراضية على مستوى الموقع المستخدمة عند إنشاء نشاط جديد. كل نشاط لديه القدرة على تجاوز وتوفير قيم بديلة.';
$string['tincanlaunchlrslogin'] = 'تسجيل الدخول الأساسي';
$string['tincanlaunchlrslogin_help'] = 'مفتاح تسجيل الدخول LRS الخاص بك.';
$string['tincanlaunchlrspass'] = 'كلمة المرور الأساسية';
$string['tincanlaunchlrspass_help'] = 'كلمة مرور LRS الخاصة بك (سرية).';
$string['tincanlaunchname'] = 'اسم ارتباط التشغيل';
$string['tincanlaunchname_help'] = 'اسم رابط الإطلاق كما سيظهر للمستخدم.';
$string['tincanlaunch_notavailable'] = 'مخزن السجلات التعليمية غير متوفر. يرجى الاتصال بمسؤول النظام. إذا كنت مسؤول النظام ، فانتقل إلى مسؤول الموقع/التطوير/التصحيح وقم بتعيين رسائل التصحيح إلى المطور. قم بتعيينه مرة أخرى إلى NONE أو MINIMAL بمجرد تسجيل تفاصيل الخطأ.';
$string['tincanlaunch_progress'] = 'المحالة قيد التنفيذ';
$string['tincanlaunch_regidempty'] = 'لم يتم العثور على معرف التسجيل. الرجاء إغلاق هذا الإطار.';
$string['tincanlaunchurl'] = 'عنوان URL لإطلاق';
$string['tincanlaunchurl_help'] = 'عنوان URL الأساسي لنشاط علبة القصدير الذي تريد تشغيله (على سبيل المثال http://example.com/content/index.html).';
$string['tincanlaunchuseactoremail'] = 'تحديد عن طريق البريد الإلكتروني';
$string['tincanlaunchuseactoremail_help'] = 'إذا تم اختيارهم ، سيتم تحديد المتعلمين من خلال عنوان البريد الإلكتروني الخاص بهم إذا كان لديهم واحد مسجل في موودل.';
$string['tincanlaunchviewfirstlaunched'] = 'تم إطلاقه لأول مرة';
$string['tincanlaunchviewlastlaunched'] = 'آخر إطلاق';
$string['tincanlaunchviewlaunchlink'] = 'أطلق';
$string['tincanlaunchviewlaunchlinkheader'] = 'وصلة الإطلاق';
$string['tincanmultipleregs'] = 'السماح بتسجيلات متعددة.';
$string['tincanmultipleregs_help'] = 'إذا تم تحديده ، فاسمح للمتعلم ببدء أكثر من تسجيل واحد للنشاط. يمكن للمتعلمين دائمًا العودة إلى أي تسجيلات بدؤوها ، حتى إذا لم يتم تحديد هذا الإعداد.';
$string['tincanpackage'] = 'حزمة الرمز البريدي';
$string['tincanpackage_help'] = 'إذا كان لديك دورة علبة القصدير تعبئتها ، يمكنك تحميله هنا. إذا قمت بتحميل حزمة ، سيتم ملء حقول URL و معرف النشاط أعلاه تلقائيًا عند حفظ البيانات باستخدام ملف tincan.xml الموجود في الرمز البريدي. يمكنك تحرير هذه الإعدادات في أي وقت ، ولكن يجب عدم تغيير معرف النشاط (إما مباشرة أو عن طريق تحميل الملف) إلا إذا فهمت العواقب.';
$string['tincanpackagetext'] = 'يمكنك ملء إعدادات عنوان URL للإطلاق ومعرف النشاط مباشرة ، أو عن طريق تحميل حزمة zip تحتوي على ملف tincan.xml. قد يشير عنوان ورل الإطلاق المحدد في tincan.xml إلى ملفات أخرى في حزمة zip ، أو إلى عنوان URL خارجي. يجب أن يكون معرف النشاط دائمًا عنوان URL كامل (أو IRI آخر).';
$string['tincanpackagetitle'] = 'إعدادات التشغيل';

// Text not changed
$string['tincanlaunchcustomacchp_default'] = '';  // Not Translated
$string['tincanlaunchlrsendpoint_default'] = '';  // Not Translated
$string['tincanlaunchlrslogin_default'] = '';  // Not Translated
$string['tincanlaunchlrspass_default'] = '';  // Not Translated
