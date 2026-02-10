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

$string['add'] = 'إضافة خادم > تعيين SMB';
$string['advancedsettings'] = 'إعدادات متقدمة';
$string['arg'] = 'حجة';
$string['back'] = 'العودة إلى إعدادات الحظر';
$string['clamav'] = 'استخدام كلاماف';
$string['courses'] = 'اختيار الدورات المرتبطة (اختيارات متعددة مسموح بها - عقد CTRL)';
$string['del'] = 'حذف';
$string['descadminshares'] = 'يحدد ما إذا كانت المشاركات على نطاق المنظومة (على سبيل المثال: مشاركات النوافذ اللاحقة مع $) تظهر';
$string['descallsharessite'] = 'إذا تم تعيين ، يتم عرض جميع المشاركات في جميع أنحاء الموقع ، وإلا يتم عرض المشاركات فقط عندما يكون المستخدم ضمن الدورات التي يتم تخصيص حصة.';
$string['descanonymous'] = 'إذا كان لديك مشاركات عامة في شبكتك (أي: تريد الجميع على الإطلاق - * العالم كله * - للوصول إليه) ، ضع علامة على هذا * [ملاحظة: غير مستحسن إذا تم تمكين وصول Moodle Guest] *';
$string['descauth'] = 'يحدد ما إذا كان SMBClient يستخدم متغير بيئة نظام التشغيل USER (أكثر أمانًا) أو يمر اسم المستخدم عبر معلمة smbclient -U';
$string['descav'] = 'استخدم ClamAV للتحقق من التحميلات بحثًا عن الفيروسات. ملاحظة: يجب تثبيت <a href="http://www.clamav.net/lang/en/download/packages/packages-linux/" target="_blank">ClamAV</a> لاستخدام هذه الميزة';
$string['descconfig'] = 'في حين يمكن إنشاء غالبية الإعدادات الشائعة هنا ، يمكن إجراء مزيد من الضبط الدقيق للإعدادات الأقل شيوعًا داخل <i>ملف config_smb_web_client.php</i> داخل مجلد التثبيت block\'s هذا.';
$string['desccustomtitle'] = 'يعطي كتلة عنوان مخصص بدلا من الافتراضي “أسهم ويندوز”';
$string['descdotfiles'] = 'تعيين ما إذا كان يمكن للمستخدمين عرض الملفات السابقة مع. (إخفاء ملف Unix)';
$string['descforcedl'] = 'فرض جميع الملفات ليتم تحميلها بدلا من محاولة فتح داخل المتصفح';
$string['deschomedirsharerep'] = 'نص ليحل محل في سلسلة الدليل الرئيسي';
$string['deschomedirsharesrch'] = 'نص للبحث عنه في سلسلة الدليل الرئيسي';
$string['deschomef'] = 'اترك فارغًا لاستخدام حقل AD homeDirectory الافتراضي ، وإلا ، حدد اسم حقل AD المخصص أعلاه.';
$string['deschomet'] = 'إذا تم تخزين مستندات user\'s الخاصة بك داخل SUBFOLDER داخل مسار الدليل الرئيسي AD ، قم بتمكين ذلك وحدد المجلد الفرعي أدناه.';
$string['deschometloc'] = 'حدد المجلد الفرعي من مسار homeDirectory لاستخدامه * (فقط في الواقع إذا تم تمكين \'Traverse homeDirectory\') *';
$string['desclog'] = 'يحدد مستوى التسجيل لأغراض التصحيح (سجلات مكتوبة إلى الخفي الافتراضي على مستوى نظام التشغيل - مع لينكس هذا هو عادة /var/log/syslog)';
$string['descmodrewrite'] = 'إذا كان لديك أباتشي mod_rewrite مثبتة يمكنك تمكين هذا الإعداد ووضع ما يلي ضمن ملف.htaccess ضمن هذا الجذر block\'s: <pre> < IfModule mod_rewrite.c > ريوريتيينجين على ريوريتيكوند ٪ {REQUEST_FILENAME} -d ريوريتيرول ^ (. * / [^ \\. /] * [^ /]) $1 / # ريوريتيرول ^ (. *) $smbwebclient.php ؟ path = $1 [QSA, L] < / IfModule > </pre> ثم سوف تكون قادرة على الوصول باستخدام عناوين URL “جميلة” (أي: http://server/windows-network/DOMAIN/SERVER/SHARE/PATH)';
$string['descoffice'] = 'يؤثر على تنسيقات مستندات ميكروسوفت أوفيس فقط - يمنع المستخدمين من فتح داخل المتصفح ، وبالتالي فتح من \'temporary الإنترنت files\' المجلد المحلي ، ويجبرهم على رايتكليك واختيار “الهدف AsRPHTQ @ testthistranslatequote.com (تتم مطالبة المستخدم للقيام بذلك)';
$string['descprn'] = 'إذا تم وضع علامة ، يتم إخفاء مشاركات الطابعة ، وإلا يتم عرضها';
$string['descsmbclient'] = 'تعيين المسار إلى ثنائي smbclient الخاص بك. <br /> أي: /usr/bin/smbclient (لينكس) ، /usr/local/bin/smbclient (ل FreeBSD) ، C: \\ cygwin \\ بن \\ smbclient (ل Windows)';
$string['descssl'] = 'فرض كتلة وصول مشاركة Windows للاتصال عبر SSL (مستحسن)';
$string['descuserprefix'] = 'إذا كان خادم الملفات الخاص بك منفصلاً عن خادم النطاق الخاص بك ، فمن المحتمل أن تتطلب جميع أسماء المستخدمين بادئة النطاق لتسجيل الدخول والوصول إلى المشاركات - على سبيل المثال CITRICITY/guy intead من الرجل فقط - في هذه الحالة ستحتاج إلى بادئة من CITRICITY /';
$string['descwebos'] = 'نظام تشغيل خادم الويب - إما لينكس أو ويندوز. (إذا BSD أو غيرها * نظام التشغيل NIX ، استخدم \'LinuxRPHTQ @testthistranslatequote .com)';
$string['desczipmax'] = 'عند تنزيل مجلد كملف مضغوط ، قم بفرض حد أقصى لحجم في ميغابايت كما هو موضح أعلاه. (0 = لا حد)';
$string['env'] = 'بيئة';
$string['false'] = 'كاذبة';
$string['generalsettings'] = 'الإعدادات العامة';
$string['headerconfig'] = 'ويندوز حصة الوصول ، ويعرف أيضا باسم سمبوبكلينت لموودل 2.3 +';
$string['homedir'] = 'دليل الصفحة الرئيسية';
$string['homedirshare'] = 'مشاركة الدليل الرئيسي';
$string['jsintfilter'] = 'يمكنك تصفية المشاركات بحيث تنطبق فقط على الأشخاص ذوي الأدوار المحددة (R) ، أو أن تكون في دورات محددة (CS) ، أو تكون في مجموعات محددة (CH) - على سبيل المثال R [manager ، site_learner] ، CS [1] ، CH [الآباء]';
$string['labeladminshares'] = 'إخفاء أسهم المسؤول';
$string['labelallsharessite'] = 'عرض كافة الأسهم على صفحة عرض الدورات التدريبية';
$string['labelanonymous'] = 'السماح بتسجيل الدخول المجهول';
$string['labelauth'] = 'أسلوب المصادقة';
$string['labelav'] = 'فحص مضاد الفيروسات';
$string['labelcustomtitle'] = 'حظر العنوان المخصص';
$string['labeldotfiles'] = 'إخفاء الملفات المخفية';
$string['labelforcedl'] = 'فرض التنزيلات';
$string['labelhomedirsharerep'] = 'استبدال سلسلة dir الرئيسية';
$string['labelhomedirsharesrch'] = 'البحث في سلسلة dir الرئيسية';
$string['labelhomef'] = 'حقل أكتيفديركتوري للدليل الرئيسي';
$string['labelhomet'] = 'اجتياز الدليل الرئيسي';
$string['labelhometloc'] = 'مجلد فرعي للاجتياز';
$string['labellog'] = 'مستوى التسجيل';
$string['labelmodrewrite'] = 'تمكين وظيفة \'mod _rewrite\' ؟';
$string['labeloffice'] = 'فرض النقر بزر الماوس الأيمن > حفظ';
$string['labelprn'] = 'إخفاء أسهم الطابعة';
$string['labelsmbclient'] = 'موقع SMBClient';
$string['labelssl'] = 'فرض SSL';
$string['labeluserprefix'] = 'بادئة اسم المستخدم';
$string['labelwebos'] = 'نظام تشغيل خادم الويب';
$string['labelzipmax'] = 'الحد الأقصى لحجم الرمز البريدي (Mb)';
$string['linux'] = 'لينكس';
$string['logact'] = 'الإجراءات الأساسية';
$string['logbtrace'] = 'تسجيل كل الإخراج و PHP backtrace';
$string['logfull'] = 'تسجيل جميع المخرجات';
$string['logonerror'] = 'خطأ تسجيل الدخول - انقر هنا لإعادة إدخال بيانات الاعتماد.';
$string['manageservers'] = 'وصول مشاركة Windows > إدارة الخوادم';
$string['manageshares'] = 'وصول مشاركة Windows > إدارة المجلدات المشتركة';
$string['manserver'] = 'تعيين الملقم إلى تعيين SMB';
$string['manserver2'] = 'الخطوة 1: تكوين مشاركة Windows لـ HomeDirectories';
$string['manshares'] = 'إضافة أسهم';
$string['manshares2'] = 'الخطوة 2: تكوين أي أسهم إضافية';
$string['noaccess'] = 'تم رفض الوصول';
$string['noav'] = 'لا يوجد فحص مضاد للفيروسات';
$string['nomsg'] = 'لا يوجد تسجيل';
$string['pluginname'] = 'وصول مشاركة ويندوز';
$string['serverexp'] = 'تحتاج إلى إدخال هنا لكل خادم يحتوي على user\'s homeDirectories الخاص بك.';
$string['shareformats'] = '<p>قم بإدراج كل مشاركة على سطر منفصل بتنسيق smb القياسي</p>على<p>سبيل المثال</p><pre> \\ \\ admin-server \\ QUT ~ \\ 192.168.40.2 \\ www </pre> <p>للحد من المشاركات حسب أدوار النظام ، إلحاق: R [rolename (s)] إلى المشاركة (فصل أدوار متعددة بفواصل) ، على سبيل المثال</p><pre> \\ ~ ~ ~ admin -server \\ staffshared: R [manager, site_learner] </pre> <p>للحد من سهم عن طريق الوصول إلى الدورات ، إلحاق: CS [courseid (s)] إلى حصة ، على سبيل المثال</p> <pre> \\ admin-server \\ staffshared: CS [100,5] </pre> <p>للحد من سهم من قبل عضوية النظام ، إلحاق: CH [cohortidnumber (ق)] إلى حصة ، على سبيل المثال</p> <pre> \\ \\ المشرف الخادم \\ studentshared: CH [الطلاب والموظفين] </pre>';
$string['sharename'] = 'مسار المشاركة (<i>المجال/الخادم/المشاركة</i>)';
$string['shares'] = 'الأسهم';
$string['sharetitle'] = 'اسم العرض';
$string['smbcall'] = 'مكالمات SMBClient';
$string['smbshare'] = 'سامبا المكافئ (<i>نطاق/اسم الخادم</i>)';
$string['smb_web_client:addinstance'] = 'إضافة مثيل عميل ويب SMB';
$string['sponsor'] = 'تطوير هذا الإصدار (2013101400) برعاية أوفرنت داتا المحدودة <a href="http://www.overnetdata.com">www.overnetdata.com</a>';
$string['true'] = 'صحيح';
$string['winarg'] = 'الوسيطة (الفوز فقط)';
$string['windows'] = 'نوافذ';
$string['winshare'] = 'خادم ويندوز (<i>\\ \\ الخادم</i>)';
