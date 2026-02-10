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

$string['autocreate'] = 'إنشاء تلقائي';
$string['bigfilesize'] = 'حجم الملفات الكبيرة';
$string['bigfilesizedesc'] = 'حجم الملف الذي يجب أن يكون عليه وضع علامة كبيرة الحجم. بالميجابايت';
$string['botcantgettestpage'] = 'تعذر على بوت طلب صفحة الاختبار';
$string['botpassword'] = 'بوت كلمة السر';
$string['botpassworddesc'] = 'كلمة مرور المستخدم مودل إلى الزحف كما. يجب أن يكون لدى هذا المستخدم إذن عرض واسع للموقع ، ولكن أذونات تحرير محدودة للغاية ، ويتم تكوينه لاستخدام المصادقة الأساسية.';
$string['bottestpagenotreturned'] = 'الصفحة اختبار بوت wasn\'t عاد';
$string['bottestpageredirected'] = 'تمت إعادة توجيه صفحة اختبار بوت إلى {$a->resredirect}';
$string['botuser'] = 'مستخدم البوت';
$string['botusermissing'] = 'مستخدم Bot مفقود';
$string['botusername'] = 'اسم المستخدم بوت';
$string['botusernamedesc'] = 'اسم المستخدم للمستخدم مودل للزحف كما';
$string['broken'] = 'الارتباطات المكسورة / عناوين URL';
$string['broken_header'] = '<p>سيتم البحث عن عناوين URL المكررة مرة واحدة فقط.</p>';
$string['configmissing'] = 'التكوين مفقود';
$string['course'] = 'دورة';
$string['crawlend'] = 'نهاية الزحف';
$string['crawlstart'] = 'بدء الزحف';
$string['cronticks'] = 'القراد كرون';
$string['curcrawlstart'] = 'بدأ الزحف الحالي في';
$string['duration'] = 'مدة';
$string['event:crawlstart'] = 'بدأ الارتباطات التحقق من الارتباط';
$string['event:crawlstartdesc'] = 'بدأ الزحف التحقق من الارتباط {$a}';
$string['eventrobotcleanupcompleted'] = 'ينكتشكر الروبوت تنظيف الانتهاء';
$string['eventrobotcleanupcompleteddesc'] = 'انتهى Linkchecker الروبوت مسح عناوين URL القديمة من تاريخ الزحف. عدد السجلات التي تمت إزالتها: {$a->numrecsdeleted}';
$string['eventrobotcleanupstarted'] = 'بدأ تنظيف الروبوت Linkchecker';
$string['excludecourses'] = 'استبعاد courses\'s';
$string['excludecoursesdesc'] = 'دورة واحدة رمز قصير regex لكل سطر';
$string['excludeexturl'] = 'استبعاد البريد الإلكتروني URL\'s';
$string['excludeexturldesc'] = 'عنوان ورل واحد regex في كل سطر ، يتم مطابقة كل منهما مقابل عنوان ورل الكامل';
$string['excludemdldom'] = 'استبعاد موودل DOM\'s';
$string['excludemdldomdesc'] = 'تعبير css / xpath واحد لكل سطر ، ستتم إزالة هذه الأجزاء من DOM قبل استخراج الروابط';
$string['excludemdlparam'] = 'استبعاد عنوان URL الموودل params\'s';
$string['excludemdlparamdesc'] = 'مفتاح معلمة واحد لكل سطر. سيظل يتم الزحف إلى Url\'s باستخدام هذا ولكن مع إزالة هذه المعلمات لتجنب التكرارات.';
$string['excludemdlurl'] = 'استبعاد موودل URL\'s';
$string['excludemdlurldesc'] = 'عنوان url regex واحد لكل سطر ، يتم مطابقة كل منها باستثناء wwwroot';
$string['found'] = 'تم العثور عليه';
$string['frompage'] = 'من الصفحة';
$string['good'] = 'جيد';
$string['hellorobot'] = 'مرحبا الروبوت: \'RPHT 1@testthistranslate.com \\';
$string['idattr'] = 'سياق HTML';
$string['incomingurls'] = 'البريد الإلكتروني التالي: URL\'s';
$string['incourse'] = 'بالطبع';
$string['lastcrawledtime'] = 'آخر وقت تم زحفه';
$string['lastcrawlend'] = 'انتهى الزحف الأخير عند';
$string['lastcrawlproc'] = 'عملية الزحف الأخيرة';
$string['lastqueuesize'] = 'آخر حجم قائمة انتظار';
$string['linktext'] = 'نص الارتباط';
$string['maxcrontime'] = 'حد تشغيل كرون';
$string['maxcrontimedesc'] = 'سوف الزحف الحفاظ على الزحف حتى يتم ضرب هذا الحد على كل علامة كرون.';
$string['maxtime'] = 'الحد الأقصى لوقت التنفيذ';
$string['maxtimedesc'] = 'المهلة لكل طلب الزحف';
$string['mimetype'] = 'نوع المايم';
$string['missing'] = 'مفقود';
$string['neverfinished'] = 'لم تنته أبداً';
$string['neverrun'] = 'لا تهرب أبداً';
$string['notyetknown'] = 'لم يعرف بعد';
$string['numberurlsfound'] = 'تم العثور على {$و- > تقارير_number} {$و- > repoprt_type} عناوين URL';
$string['numlinks'] = 'مجموع الروابط';
$string['numurls'] = 'إجمالي عناوين المواقع';
$string['outgoingurls'] = 'البريد الصادر URL\'s';
$string['oversize'] = 'روابط كبيرة/بطيئة';
$string['oversize_header'] = '<p>سيتم تكرار الملفات الكبيرة التي تحتوي على ارتباطات واردة متعددة إليها.</p>';
$string['pluginname'] = 'رابط الزاحف الروبوت';
$string['progress'] = 'تقدم';
$string['progresseta'] = '{$a->percent}: إيتا في {$a->eta}';
$string['queued'] = 'قائمة الانتظار URL\'s';
$string['queued_header'] = '<p>العنوان والمسار معروفان فقط إذا كان عنوان URL قد شوهد على الزحف السابق.</p>';
$string['recent'] = 'زحف مؤخرا URL\'s';
$string['recent_header'] = '';
$string['resetprogress'] = 'إعادة تعيين التقدم';
$string['resetprogress_header'] = 'إعادة تعيين الزاحف التقدم';
$string['resetprogress_warning'] = 'تحذير ، أنت على وشك إعادة تعيين الزاحف هل أنت متأكد أنك تريد فعل هذا ؟';
$string['response'] = 'الرد';
$string['retentionperiod'] = 'فترة الاستبقاء لعناوين URL السيئة';
$string['retentionperioddesc'] = 'كم يوما للحفاظ على عناوين URL سيئة في ديسيبل.';
$string['retry'] = 'إعادة المحاولة';
$string['robotcleanup'] = 'تنظيف الروبوت';
$string['robotstatus'] = 'حالة الروبوت';
$string['seedurl'] = 'عنوان URL للبذور';
$string['seedurldesc'] = 'حيث سيبدأ الزاحف';
$string['settings'] = 'إعدادات';
$string['size'] = 'حجم';
$string['slowurl'] = 'عنوان URL بطيء';
$string['status'] = 'حالة الروبوت';
$string['unknown'] = 'مجهول';
$string['url'] = 'رابط';
$string['urldetails'] = 'تفاصيل عنوان URL';
$string['urldetails_help'] = 'يعرض هذا كل الارتباطات الواردة والصادرة لعنوان URL هذا. لن يتم عرض الروابط التي تم إدراجها في القائمة السوداء أو الموجودة في عناصر DOM المستثناة.';
$string['useraccount'] = 'حساب المستخدم';
$string['useragent'] = 'سلسلة وكيل المستخدم بوت';
$string['useragentdesc'] = 'سلسلة وكيل المستخدم التي تستخدمها في رؤوس http + إصدار هذا البرنامج المساعد';
$string['whenqueued'] = 'عند وضع قائمة الانتظار';
