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

$string['activetrackingparams'] = 'إعدادات التتبع النشطة';
$string['activities'] = 'الأنشطة';
$string['allowrule'] = 'السماح بإرسال عند مطابقة القاعدة';
$string['allusers'] = 'جميع المستخدمين';
$string['blockdisplay'] = 'ضبط العرض كتلة';
$string['blockname'] = 'استخدام الإحصائيات';
$string['byname'] = 'بالاسم';
$string['bytimedesc'] = 'حسب الوقت';
$string['cachedef_aggregate'] = 'المجاميع';
$string['capabilitycontrol'] = 'القدرة';
$string['configbacktrackmode'] = 'وضع المسار الخلفي';
$string['configbacktrackmode_desc'] = 'يحدد كيفية اختيار كتل من عند التراجع مرات.';
$string['configbacktracksource'] = 'مصدر المسار الخلفي';
$string['configbacktracksource_desc'] = 'يختار من يخبر كتل مرجع وقت التراجع.';
$string['configcalendarskin'] = 'جلد الأجندة';
$string['configcalendarskin_desc'] = 'تغيير شفافية الأجندة.';
$string['configcustomtagselect'] = 'تحديد للعلامة المخصصة';
$string['configcustomtagselect_desc'] = 'يحتاج هذا الاستعلام إلى إرجاع نتيجة فريدة واحدة لكل صف سجل. هذه النتيجة سوف تغذي العمود customtag {$a}.';
$string['configdisplayactivitytimeonly'] = 'اختر الوقت المرجعي الذي تريد عرضه';
$string['configdisplayactivitytimeonly_desc'] = 'يمكنك اختيار ما هو وقت التعلم المرجعي للعرض';
$string['configdisplayothertime'] = 'عرض “خارج بالطبع” الوقت';
$string['configdisplayothertime_desc'] = 'يتم تعيين ، يعرض خط الدورة الزمنية “خارج بالطبع”';
$string['configenablecompilecube'] = 'تمكين تجميع المكعب';
$string['configenablecompilecube_desc'] = 'عند التمكين ، يتم حساب أبعاد إضافية باستخدام تحديدات محددة';
$string['configenrolmentfilter'] = 'تصفية الفترات المسجلة';
$string['configenrolmentfilter_desc'] = 'إذا كانت نشطة ، سيتم تحليل السجلات من تاريخ التسجيل الفعلي الأول المتاح ، أو تبدأ الدورة في أقرب وقت ممكن. إذا تم تعطيل ، فإن بدء الدورة سيكون الحد الأقصى الوحيد.';
$string['configfilterdisplayunder'] = 'عرض التصفية تحت';
$string['configfilterdisplayunder_desc'] = 'إذا لم يكن nul ، سيتم عرض أوقات الدورة فقط فوق الحد المحدد (بالثواني) في الكتلة';
$string['configfromwhen'] = 'منذ';
$string['configfromwhen_desc'] = 'فترة التجميع (بالأيام حتى اليوم)';
$string['configkeepalivecontrol'] = 'طريقة التحكم';
$string['configkeepalivecontrol_desc'] = 'البيانات الداخلية المستخدمة للتحكم في إمكانية الإرسال';
$string['configkeepalivecontrolvalue'] = 'اسم عنصر التحكم';
$string['configkeepalivecontrolvalue_desc'] = 'القاعدة إذا كانت القدرة مسموح بها أو إذا كان حقل التشكيل الجانبي لا يحتوي على قيمة فارغة. يستثني الإعداد الافتراضي المشرفين.';
$string['configkeepalivedelay'] = 'فترة بقاء الجلسة قيد الحياة';
$string['configkeepalivedelay_desc'] = 'التأخير بين اثنين من آثار سجل keepalive للمستخدمين المتصلين (ثوان). الحفاظ على أكبر قدر ممكن لخفض تحميل الخادم عندما يتم توصيل العديد من المستخدمين, مع الحفاظ على تتبع المسارات ثابت.';
$string['configkeepaliverule'] = 'إرسال البقاء على قيد الحياة إذا';
$string['configkeepaliverule_desc'] = 'قاعدة للسيطرة على اياماكس حفظ على قيد الحياة إرسال';
$string['configlastcompiled'] = 'آخر تاريخ سجل تم تجميعه';
$string['configlastcompiled_desc'] = 'عند تغيير تاريخ المسار هذا ، سيقوم cron بإعادة حساب جميع السجلات بعد التاريخ المحدد';
$string['configlastpingcredit'] = 'رصيد الوقت الإضافي على آخر بينغ';
$string['configlastpingcredit_desc'] = 'سيتم إضافة هذا المبلغ من الوقت (بالدقائق) بشكل منهجي لتسجيل عدد الوقت في كل مرة يتم فيها تخمين إغلاق الجلسة أو انقطاع';
$string['configonesessionpercourse'] = 'دورة واحدة لكل دورة';
$string['configonesessionpercourse_desc'] = 'عند تمكين ، سوف استخدام stat تقسيم الجلسات في كل مرة يتغير المسار مسار كوررينت. إذا تم تعطيلها ، تمثل جلسة العمل تسلسل العمل الذي قد يستخدم عدة دورات.';
$string['configthreshold'] = 'عتبة';
$string['configthreshold_desc'] = 'عتبة استمرارية النشاط (الدقائق). فوق هذا الوقت الفجوة بين مسارين متتاليين في السجل ، ويعتبر المستخدم كما deconnected. سيتم إضافة وقت “آخر بينغ الائتمان” التعسفي إلى عدد وقته.';
$string['credittime'] = '(LTC)';
$string['datacubing'] = 'مكعبة البيانات';
$string['declaredtime'] = 'الوقت الذي تم الإعلان فيه';
$string['denyrule'] = 'السماح بالإرسال إلا إذا كانت القاعدة مطابقة';
$string['dimensionitem'] = 'فصول قابلة للملاحظة';
$string['displayactivitiestime'] = 'الوقت المخصص للأنشطة الفعالة في الدورة';
$string['displaycoursetime'] = 'دورة الوقت الحقيقي (كل الوقت تنفق في جميع سياقات الدورة)';
$string['emulatecommunity'] = 'محاكاة إصدار المجتمع';
$string['emulatecommunity_desc'] = 'إذا تم تمكين ، فإن البرنامج المساعد تتصرف كإصدار المجتمع العامي.وهذا قد تفقد الميزات!';
$string['errornorecords'] = 'لا توجد معلومات تتبع';
$string['eventscount'] = 'الزيارات';
$string['eventusestatskeepalive'] = 'إبقاء الجلسة على قيد الحياة';
$string['fixedchoice'] = 'إعدادات اضطر إلى الدورة الدراسية/تاريخ بدء الحساب';
$string['fixeddate'] = 'من مرجع تاريخ ثابت';
$string['from'] = 'منذ';
$string['fromrange'] = 'من';
$string['go'] = 'اذهب!';
$string['hidecourselist'] = 'إخفاء أوقات الدورة';
$string['isfiltered'] = 'يتم عرض الوقت فوق {$a} ثانية فقط';
$string['keepuseralive'] = 'المستخدم {$a} لا يزال في الجلسة';
$string['loganalysisparams'] = 'معلمات تحليل السجل';
$string['modulename'] = 'تتبع النشاط';
$string['noavailablelogs'] = 'لا توجد سجلات متوفرة';
$string['onthismoodlefrom'] = 'هنا منذ';
$string['other'] = 'أخرى خارج بالطبع حضور';
$string['othershort'] = 'أخرى';
$string['plugindist'] = 'توزيع المكونات الإضافية';
$string['plugindist_desc'] = '<p>هذا البرنامج المساعد هو إصدار المجتمع ويتم نشره لأي شخص لاستخدام كما هو والتحقق من التطبيق الأساسي plugin\'s. وهناك نسخة “الموالية” من هذا البرنامج المساعد موجود ويتم توزيعها في ظل ظروف لإطعام دورة الحياة ، والترقية ، والتوثيق وجهود التحسين. </p> <p>يرجى الاتصال بأحد الموزعين لدينا للحصول على دعم الإصدار “Pro”. </p> <ul><li><a href="http://www.activeprolearn.com/plugin.php?plugin=block_use_stats&lang=en">محرك أقراص SAS<li><a href="http://www.edunao.com">Edunao SAS</a></li> ActiveProLearn</a></li> </ul>';
$string['pluginname'] = 'استخدام الإحصائيات';
$string['pluginname_desc'] = 'كتلة تقوم بتجميع أوقات الجلسة';
$string['printpdf'] = 'طباعة PDF';
$string['profilefieldcontrol'] = 'حقل الملف الشخصي';
$string['showdetails'] = 'عرض التفاصيل';
$string['sliding'] = 'نافذة الوقت المنزلقة';
$string['studentchoice'] = 'يختار الطلاب';
$string['studentscansee'] = 'يمكن للطلاب رؤية';
$string['task_cache_ttl'] = 'ذاكرة التخزين المؤقت المجمعة TTL';
$string['task_cleanup'] = 'تنظيف الثغرات الزمنية';
$string['task_compile'] = 'تجميع الثغرات الزمنية';
$string['timeelapsed'] = 'الوقت المنقضي';
$string['to'] = 'إلى';
$string['use_stats:addinstance'] = 'يمكن إضافة مثيل';
$string['use_stats_description'] = 'من خلال نشر هذه الخدمة ، يمكنك السماح للخوادم البعيدة لطلب إحصاءات القراءة للمستخدمين المحليين. <br/>عند الاشتراك في هذه الخدمة ، يمكنك السماح للخادم المحلي للاستعلام عن خادم بعيد حول الإحصاءات على أعضائه. <br/>';
$string['use_stats:export'] = 'يمكن تصدير قوات الدفاع الشعبي (تقرير الدورات التدريبية الاحتياجات)';
$string['use_stats:myaddinstance'] = 'يمكن إضافة مثيل إلى صفحتي';
$string['use_stats_name'] = 'الوصول عن بعد إلى الإحصاءات';
$string['use_stats_rpc_service'] = 'الوصول عن بعد إلى الإحصاءات';
$string['use_stats_rpc_service_name'] = 'الوصول عن بعد إلى الإحصاءات';
$string['use_stats:seecoursedetails'] = 'يمكن أن نرى تفاصيل جميع المستخدمين من دورته';
$string['use_stats:seegroupdetails'] = 'يمكن أن نرى تفاصيل جميع المستخدمين من مجموعته';
$string['use_stats:seeowndetails'] = 'يمكن أن نرى التفاصيل الخاصة به';
$string['use_stats:seesitedetails'] = 'يمكن رؤية التفاصيل من جميع المستخدمين';
$string['use_stats:view'] = 'يمكن رؤية الإحصائيات';
$string['youspent'] = 'لقد أنفقت';
