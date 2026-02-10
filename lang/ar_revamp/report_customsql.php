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

$string['addcategory'] = 'إضافة فئة جديدة';
$string['addcategorydesc'] = 'لتغيير فئة report\'s ، يجب تحرير هذا التقرير. هنا يمكنك تحرير نصوص الفئة ، حذف فئة أو إضافة فئة جديدة.';
$string['addreport'] = 'إضافة استعلام جديد';
$string['addreportcategory'] = 'إضافة فئة جديدة للتقارير';
$string['anyonewhocanveiwthisreport'] = 'أي شخص يمكنه عرض هذا التقرير (تقرير/customsql: عرض)';
$string['archivedversions'] = 'الإصدارات المؤرشفة من هذا الاستعلام';
$string['at'] = 'في';
$string['automaticallydaily'] = 'الجدول الزمني ، يوميا';
$string['automaticallymonthly'] = 'من المقرر ، في اليوم الأول من كل شهر';
$string['automaticallyweekly'] = 'من المقرر ، في اليوم الأول من كل أسبوع';
$string['availablereports'] = 'استفسارات عند الطلب';
$string['availableto'] = 'متاح إلى {$a}.';
$string['backtoreportlist'] = 'الرجوع إلى قائمة الاستعلامات';
$string['categorycontent'] = '({$a->manual} حسب الطلب ، {$a->daily} يوميا ، و ، و ، و “أسبوعيا” ، و “شهريا”)';
$string['categoryexists'] = 'يجب أن تكون أسماء الفئات فريدة من نوعها ، وهذا الاسم موجود بالفعل';
$string['categorynamex'] = 'اسم الفئة: {$a}';
$string['changetheparameters'] = 'تغيير المعلمات';
$string['crontask'] = 'استعلامات قاعدة البيانات المخصصة: تشغيل مهمة التقارير المجدولة';
$string['customdir'] = 'تصدير تقرير كسف إلى المسار / الدليل';
$string['customdir_help'] = 'يتم تصدير الملفات بتنسيق CSV إلى مسار الملف المحدد. إذا تم تحديد دليل سيتم الإبلاغ عن تنسيق اسم الملف timecreated.csv.';
$string['customdirmustexist'] = 'الدليل “{$a}” غير موجود.';
$string['customdirnotadirectory'] = 'المسار “{$a}” ليس دليلاً.';
$string['customdirnotwritable'] = 'الدليل “{$a}” غير قابل للكتابة.';
$string['customsql:definequeries'] = 'تعريف الاستعلامات المخصصة';
$string['customsql:managecategories'] = 'تعريف الفئات المخصصة';
$string['customsql:view'] = 'عرض تقرير الاستعلامات المخصصة';
$string['dailyheader'] = 'يوميا';
$string['dailyheader_help'] = 'يتم تشغيل هذه الاستعلامات تلقائيا كل يوم في الوقت المحدد. تتيح لك هذه الارتباطات عرض النتائج التي تراكمت بالفعل.';
$string['defaultcategory'] = 'متنوع';
$string['delete'] = 'حذف';
$string['deleteareyousure'] = 'هل تريد بالتأكيد حذف هذا الاستعلام ؟';
$string['deletecategoryareyousure'] = '<p>هل تريد بالتأكيد حذف هذه الفئة ؟ </p><p>لا يمكن أن تحتوي على أي استفسارات. </p>';
$string['deletecategoryyesno'] = '<p>هل أنت متأكد من أنك تريد حذف هذه الفئة ؟ </p>';
$string['deletethiscategory'] = 'حذف هذه الفئة';
$string['deletethisreport'] = 'حذف هذا الاستعلام';
$string['description'] = 'وصف';
$string['displayname'] = 'اسم الاستعلام';
$string['displaynamerequired'] = 'يجب إدخال اسم استعلام';
$string['displaynamex'] = 'اسم الاستعلام: {$a}';
$string['downloadthisreportascsv'] = 'قم بتنزيل هذه النتائج كـ CSV';
$string['edit'] = 'إضافة/تحرير';
$string['editcategory'] = 'تحديث الفئة';
$string['editingareport'] = 'تحرير استعلام قاعدة بيانات مخصص';
$string['editthiscategory'] = 'تحرير هذه الفئة';
$string['editthisreport'] = 'تحرير هذا الاستعلام';
$string['emailbody'] = 'عزيزي {$a}';
$string['emailink'] = 'للوصول إلى التقرير ، انقر على هذا الرابط: {$a}';
$string['emailnumberofrows'] = 'فقط عدد الصفوف والرابط';
$string['emailresults'] = 'وضع النتائج في نص البريد الإلكتروني';
$string['emailrow'] = 'عاد التقرير {$a} الصف.';
$string['emailrows'] = 'عاد التقرير إلى {$a} الصفوف.';
$string['emailsent'] = 'تم إرسال إشعار بالبريد الإلكتروني إلى {$a}';
$string['emailsentfailed'] = 'لا يمكن إرسال البريد الإلكتروني إلى {$a}';
$string['emailsubject'] = 'الاستعلام {$a}';
$string['emailto'] = 'البريد الإلكتروني تلقائيًا إلى';
$string['emailwhat'] = 'ما الذي يجب مراسلته';
$string['enterparameters'] = 'أدخل معلمات لاستعلام قاعدة البيانات المخصصة';
$string['errordeletingcategory'] = '<p>خطأ في حذف فئة استعلام.</p><p>يجب أن تكون فارغة لحذفها.</p>';
$string['errordeletingreport'] = 'خطأ في حذف استعلام.';
$string['errorinsertingreport'] = 'خطأ في إدخال استعلام.';
$string['errorupdatingreport'] = 'حدث خطأ أثناء تحديث استعلام.';
$string['invalidreportid'] = 'معرف استعلام غير صالح {$a}.';
$string['lastexecuted'] = 'تم تشغيل هذا الاستعلام الأخير على {$a->lastrun}. استغرق الأمر {$a->lastexecutiontime}s لتشغيل.';
$string['managecategories'] = 'إدارة فئات التقارير';
$string['manual'] = 'حسب الطلب';
$string['manualheader'] = 'حسب الطلب';
$string['manualheader_help'] = 'يتم تشغيل هذه الاستعلامات عند الطلب ، عند النقر فوق الارتباط لعرض النتائج.';
$string['messageprovider:notification'] = 'الإخطارات تقرير SQL مخصص والتنبيهات';
$string['monthlyheader'] = 'شهريا';
$string['monthlyheader_help'] = 'يتم تشغيل هذه الاستعلامات تلقائيًا في اليوم الأول من كل شهر ، للإبلاغ عن الشهر السابق. تتيح لك هذه الارتباطات عرض النتائج التي تراكمت بالفعل.';
$string['monthlynote_help'] = 'يتم تشغيل هذه الاستعلامات تلقائيًا في اليوم الأول من كل شهر ، للإبلاغ عن الشهر السابق. تتيح لك هذه الارتباطات عرض النتائج التي تراكمت بالفعل.';
$string['morethanonerowreturned'] = 'تم إرجاع أكثر من صف واحد. يجب أن يقوم هذا الاستعلام بإرجاع صف واحد.';
$string['nodatareturned'] = 'لم يقم هذا الاستعلام بإرجاع أية بيانات.';
$string['noexplicitprefix'] = 'يرجى القيام بتضمين بادئة اسم الجدول <code>{$a}</code> في SQL. بدلاً من ذلك ، ضع اسم الجدول غير المسبوق داخل <code>{}</code> أحرف.';
$string['noreportsavailable'] = 'لا توجد استفسارات متوفرة';
$string['norowsreturned'] = 'لم يتم إرجاع أي صفوف. يجب أن يقوم هذا الاستعلام بإرجاع صف واحد.';
$string['noscheduleifplaceholders'] = 'لا يمكن تشغيل الاستعلامات التي تحتوي على العناصر النائبة إلا عند الطلب.';
$string['nosemicolon'] = 'لا يسمح لك ؛ حرف في SQL.';
$string['notallowedwords'] = 'لا يسمح لك باستخدام الكلمات <code>{$a}</code> في SQL.';
$string['note'] = 'ملاحظات';
$string['notrunyet'] = 'لم يتم تشغيل هذا الاستعلام بعد.';
$string['onerow'] = 'الاستعلام بإرجاع صف واحد ، تجميع النتائج صف واحد في كل مرة';
$string['parametervalue'] = '{$a->name}: {$a->value}';
$string['pluginname'] = 'استعلامات قاعدة البيانات المخصصة';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد استعلامات قاعدة البيانات Ad-hoc بتخزين أي بيانات شخصية.';
$string['query_deleted'] = 'تم حذف الاستعلام';
$string['query_edited'] = 'تم تحرير الاستعلام';
$string['queryfailed'] = 'خطأ عند تنفيذ الاستعلام: {$a}';
$string['querylimit'] = 'عدد الصفوف التي تم إرجاعها';
$string['querylimitrange'] = 'يجب أن يكون الرقم بين 1 و {$a}';
$string['querynote'] = '<ul> <li>سيتم استبدال الرمز المميز <code>%%WWWROOT%%</code> في النتائج مع <code>{$a}</code> . </li> <li>سيتم تحويل أي قيمة في الإخراج تبدو وكأنها عنوان URL تلقائيًا إلى رابط. </li> <li>إذا كانت نتائج الاستعلام تحتوي على عمودين <code><i>_name</i></code> و <code><i>column_name</i>_link_url</code> ، فسيكون لإخراج التقرير الناتج عمود واحد يحتوي على رابط يحتوي على عمود أول كنص ارتباط والثاني كعنوان URL. </li> <li>إذا انتهى اسم عمود في النتائج <code>بتاريخ</code>الأحرف ، ويحتوي العمود على قيم صحيحة ، فسيتم التعامل معها على أنها طوابع زمنية Unix ، وتحويلها تلقائيًا إلى تواريخ قابلة للقراءة من قبل الإنسان. </li> <li>سيتم استبدال الرمز المميز <code>%%USERID%%</code> في الاستعلام بمعرف المستخدم للمستخدم الذي يعرض التقرير ، قبل تنفيذ التقرير. </li> <li>بالنسبة للتقارير المجدولة ، يتم استبدال الرموز المميزة <code>%%STARTTIME%%</code> و <code>%%ENDTIME%%</code> بالطابع الزمني Unix في بداية ونهاية أسبوع/شهر التقارير في الاستعلام قبل تنفيذه. </li> <li>يمكنك وضع المعلمات في SQL باستخدام العناصر النائبة المسماة ، على سبيل المثال <code>: parameter_name</code>. ثم ، عند تشغيل التقرير ، يمكن للمستخدم إدخال قيم للمعلمات لاستخدامها عند تشغيل الاستعلام. </li> <li>إذا بدأ <code>: parameter_name</code> أو انتهى <code>بتاريخ</code> الأحرف ، فسيتم استخدام محدد وقت التاريخ لإدخال هذه القيمة ، وإلا سيتم استخدام مربع نص عادي. </li> <li>لا يمكنك استخدام الأحرف <code>:</code>، <code>؛</code>أو <code>؟ في سلاسل في الاستعلام الخاص بك .</code> <ul> <li>إذا كنت بحاجة إليها في بيانات الإخراج (مثل عند إخراج عناوين URL) ، يمكنك استخدام الرموز المميزة <code>%%C%%</code><code>و</code><code>%%S%%</code>و </li> <li>إذا كنت بحاجة إليها في بيانات الإدخال (مثل التعبير العادي أو عند الاستعلام عن الأحرف) ، فستحتاج إلى استخدام وظيفة قاعدة بيانات للحصول على الأحرف وتسلسلها بنفسك. في بوستغريز ، على التوالي ، هذه هي حقوق الإنسان (58) ، حقوق الإنسان (59) و حقوق الإنسان (63) ؛ في الخلية شار (58) ، CHAR (59) و CHAR (63). </li> </ul></li> </ul>';
$string['queryparameters'] = 'معلمات الاستعلام';
$string['queryparams'] = 'الرجاء إدخال القيم الافتراضية لمعلمات الاستعلام.';
$string['queryparamschanged'] = 'تم تغيير العناصر النائبة في الاستعلام.';
$string['queryrundate'] = 'تاريخ تشغيل الاستعلام';
$string['querysql'] = 'استعلام SQL';
$string['querysqlrequried'] = 'يجب إدخال بعض SQL.';
$string['query_viewed'] = 'تم عرض الاستعلام';
$string['recordcount'] = 'يحتوي هذا التقرير على صفوف {$a}.';
$string['recordlimitreached'] = 'وصل هذا الاستعلام إلى حد {$a} صفوف. قد تم حذف بعض الصفوف من النهاية.';
$string['reportfor'] = 'تشغيل الاستعلام على {$a}';
$string['requireint'] = 'عدد صحيح مطلوب';
$string['runable'] = 'ركض';
$string['runablex'] = 'تشغيل: {$a}';
$string['schedulednote'] = 'يتم تشغيل هذه الاستفسارات تلقائيًا في اليوم الأول من كل أسبوع أو شهر ، للإبلاغ عن الأسبوع أو الشهر السابق. تتيح لك هذه الارتباطات عرض النتائج التي تراكمت بالفعل.';
$string['scheduledqueries'] = 'الاستعلامات المجدولة';
$string['selectcategory'] = 'حدد فئة لهذا التقرير';
$string['typeofresult'] = 'نوع النتيجة';
$string['unknowndownloadfile'] = 'ملف تنزيل غير معروف.';
$string['userhasnothiscapability'] = 'ليس لدى المستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com أي إمكانية. يرجى حذف هذا المستخدم من القائمة أو تغيير الاختيار في \'RPHT 3@testthistranslate.comRPHTQ @testthistranslatequote .com.';
$string['userinvalidinput'] = 'إدخال غير صالح ، مطلوب قائمة بأسماء المستخدمين مفصولة بفواصل';
$string['usernotfound'] = 'المستخدم مع اسم المستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com غير موجود';
$string['userswhocanconfig'] = 'فقط المسؤولين (المودل/الموقع: التكوين)';
$string['userswhocanviewsitereports'] = 'المستخدمون الذين يمكنهم الاطلاع على تقارير النظام (الموودل/الموقع: تقارير العرض)';
$string['verifyqueryandupdate'] = 'تحقق من نص SQL الاستعلام وتحديث النموذج';
$string['weeklyheader'] = 'اسبوعيا';
$string['weeklyheader_help'] = 'يتم تشغيل هذه الاستفسارات تلقائيا في اليوم الأول من كل أسبوع ، لتقديم تقرير عن الأسبوع السابق. تتيح لك هذه الارتباطات عرض النتائج التي تراكمت بالفعل.';
$string['whocanaccess'] = 'من يمكنه الوصول إلى هذا الاستعلام';
