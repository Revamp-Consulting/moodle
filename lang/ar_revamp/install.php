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

$string['admindirerror'] = 'مجلد الإدارة المحدد غير صحيح';
$string['admindirname'] = 'مجلد الإدارة';
$string['admindirsetting'] = 'القليل جداً من شركات استضافة الويب تستخدم /admin كعنوان URL للوصول إلى لوحة التحكم أو أي شيء آخر. لسوء الحظ هذا يتعارض مع المكان الافتراضي لصفحات إدارة مودل. يمكنك حل هذه المشكلة بإعادة تسمية مجلد الإدارة admin، ثم وضع هذا الاسم الجديد هنا. مثلاً: <br /> <br /><b>moodleadmin</b><br /> <br />';
$string['admindirsettinghead'] = 'أعداد دليل المدير';
$string['admindirsettingsub'] = 'القليل جداً من شركات استضافة الويب تستخدم /admin كعنوان URL للوصول إلى لوحة التحكم أو أي شيء آخر. لسوء الحظ هذا يتعارض مع المكان الافتراضي لصفحات إدارة مودل. يمكنك حل هذه المشكلة بإعادة تسمية مجلد الإدارة admin، ثم وضع هذا الاسم الجديد هنا. مثلاً: <br /> <br /><b>moodleadmin</b><br /> <br />';
$string['availablelangs'] = 'حزم اللغة المتوفره';
$string['caution'] = 'تحذير';
$string['chooselanguage'] = 'اختر اللغة';
$string['chooselanguagehead'] = 'اختر اللغة';
$string['chooselanguagesub'] = 'الرجاء حدد لغة للتثبيت. هذه اللغة ستستخدم أيضاً كاللغة الافتراضية للموقع، لكن يمكنك تغييرها لاحقا.';
$string['cliadminemail'] = 'عنوان بريد إلكتروني جديد لمستخدم المشرف';
$string['cliadminpassword'] = 'كلمة سر جديدة  للمدير';
$string['cliadminusername'] = 'اسم المستخدم المدير';
$string['clialreadyconfigured'] = 'ملف التكوين config.php موجود بالفعل. الرجاء استخدام المشرف/cli/install_database .php لتثبيت الموودل لهذا الموقع.';
$string['clialreadyinstalled'] = 'الملف config.php موجود مسبقاً، يرجى استخدام admin/cli/upgrade.php إن كنت تريد تحديث موقعك.';
$string['cliinstallfinished'] = 'تم التنصيب بنجاح.';
$string['cliinstallheader'] = 'Moodle {$a} برنامج تثبيت سطر الأوامر';
$string['climustagreelicense'] = 'في الوضع غير التفاعلي يجب أن توافق على الترخيص عن طريق تحديد خيار الموافقة على الترخيص';
$string['cliskipdatabase'] = 'تخطي تثبيت قاعدة البيانات.';
$string['clitablesexist'] = 'جداول قاعدة البيانات موجودة بالفعل ؛ لا يمكن متابعة تثبيت CLI.';
$string['compatibilitysettings'] = 'أفحص إعدادات الـ PHP';
$string['compatibilitysettingshead'] = 'أفحص إعدادات الـ PHP';
$string['compatibilitysettingssub'] = 'يجب أن يمر الخادم الخاص بك كل هذه الاختبارات لجعل تشغيل Moodle بشكل صحيح';
$string['configfilenotwritten'] = 'لم يتمكن البرنامج النصي المثبت من إنشاء ملف config.php يحتوي على الإعدادات التي اخترتها تلقائيًا ، ربما لأن دليل Moodle غير قابل للكتابة. يمكنك نسخ التعليمة البرمجية التالية يدويًا إلى ملف باسم config.php داخل الدليل الجذر لـ Moodle.';
$string['configfilewritten'] = 'تم انشاء ملف config.php بنجاح';
$string['configurationcomplete'] = 'تمت عملية الإعداد';
$string['configurationcompletehead'] = 'تمت عملية الإعداد';
$string['configurationcompletesub'] = 'قام Moodle بمحاولة لحفظ التكوين الخاص بك في ملف في جذر تثبيت Moodle الخاص بك.';
$string['database'] = 'قاعدة بيانات';
$string['databasehead'] = 'إعدادات قاعدة البيانات';
$string['databasehost'] = 'مستضيف قاعدة البيانات';
$string['databasename'] = 'اسم قاعدة البيانات';
$string['databasepass'] = 'كلمة سر قاعدة البيانات';
$string['databaseport'] = 'منفذ قاعدة البيانات';
$string['databasesocket'] = 'مقبس يونيكس';
$string['databasetypehead'] = 'اختيار برنامج تشغيل قاعدة البيانات';
$string['databasetypesub'] = 'Moodle يدعم عدة أنواع من خوادم قاعدة البيانات. الرجاء الاتصال بمسؤول الخادم إذا كنت لا تعرف النوع الذي تريد استخدامه.';
$string['databaseuser'] = 'مستخدم قاعدة البيانات';
$string['dataroot'] = 'مجلد البيانات';
$string['datarooterror'] = 'إعداد المعلومات غير صحيح';
$string['datarootpermission'] = 'إذن أدلة البيانات';
$string['datarootpublicerror'] = 'يمكن الوصول إلى \'data directory\' الذي حددته مباشرة عبر الويب ، يجب عليك استخدام دليل مختلف.';
$string['dbconnectionerror'] = 'لم يتم التوصيل بقاعدة البيانات المحددة. تأكد من إعدادات قاعدة البيانات.';
$string['dbcreationerror'] = 'خطاء في إنشاء قاعدة البيانات. لم يم انشاء قاعدة البيانات المسماه في الأعدادات المعطاه.';
$string['dbhost'] = 'الخادم المضيف';
$string['dbpass'] = 'كلمة مرور';
$string['dbport'] = 'ميناء';
$string['dbprefix'] = 'مقدمة الجداول';
$string['dbtype'] = 'نوع';
$string['directorysettings'] = '<p>الرجاء تأكيد مواقع تثبيت Moodle هذا. </p> <p><b>عنوان الويب:</b> حدد عنوان الويب الكامل حيث سيتم الوصول إلى Moodle. إذا كان موقع الويب الخاص بك يمكن الوصول إليه عبر عناوين URL متعددة ، فاختر أكثر المواقع الطبيعية التي سيستخدمها الطلاب. لا تتضمن شرطة مائلة زائدة. </p> <p><b>دليل Moodle:</b> حدد مسار الدليل الكامل لهذا التثبيت تأكد من صحة الحالة العلوية والسفلية. </p> <p><b>دليل البيانات:</b> تحتاج إلى مكان حيث Moodle يمكن حفظ الملفات التي تم تحميلها. يجب أن يكون هذا الدليل قابلاً للقراءة وكتاباً من قبل مستخدم خادم الويب (عادةً \'nobodyRPHTQ @testthistranslatequote .com أو \'apacheRPHTQ @testthistranslatequote .com) ، ولكن يجب ألا يكون الوصول إليه مباشرةً عبر الويب. سيحاول المثبت إنشاءه إذا كان doesn\'t موجودًا. </p>';
$string['directorysettingshead'] = 'الرجاء تأكيد مكان تثبت مودل';
$string['directorysettingssub'] = '<b>عنوان الويب:</b> حدد عنوان الويب الكامل حيث سيتم الوصول إلى Moodle. إذا كان موقع الويب الخاص بك يمكن الوصول إليه عبر عناوين URL متعددة ، فاختر أكثر المواقع الطبيعية التي سيستخدمها الطلاب. لا تتضمن شرطة مائلة زائدة. <b>دليل<br /> <br /> Moodle:</b> حدد مسار الدليل الكامل لهذا التثبيت تأكد من صحة الحالة العلوية والسفلية. <b>دليل<br /> <br /> البيانات:</b> تحتاج إلى مكان حيث Moodle يمكن حفظ الملفات التي تم تحميلها. يجب أن يكون هذا الدليل قابلاً للقراءة وكتاباً من قبل مستخدم خادم الويب (عادةً \'nobodyRPHTQ @testthistranslatequote .com أو \'apacheRPHTQ @testthistranslatequote .com) ، ولكن يجب ألا يكون الوصول إليه مباشرةً عبر الويب. سيحاول المثبت إنشاءه إذا كان doesn\'t موجودًا.';
$string['dirroot'] = 'مجلد مودل';
$string['dirrooterror'] = 'إعدادّّّ"الدليل" غير صحيح. حاول إعادة الإعداد';
$string['download'] = 'تنزيل';
$string['downloadlanguagebutton'] = 'قم بتنزيل حزمة اللغة “{$a}”';
$string['downloadlanguagehead'] = 'تنزيل حزمة اللغة';
$string['downloadlanguagenotneeded'] = 'يمكنك متابعة عملية التثبيت باستخدام حزمة اللغة الافتراضية ، "{$a} “.';
$string['downloadlanguagesub'] = 'لديك الآن خيار تنزيل حزمة لغة ومواصلة عملية التثبيت بهذه اللغة. <br /><br />إذا لم تتمكن من تنزيل حزمة اللغة ، فستستمر عملية التثبيت باللغة الإنجليزية. (بمجرد اكتمال عملية التثبيت ، ستتاح لك الفرصة لتحميل وتثبيت حزم لغات إضافية.)';
$string['doyouagree'] = 'هل أنت موافق؟ (نعم/لا):';
$string['environmenthead'] = 'يتم فحص البيئة';
$string['environmentsub'] = 'نحن نتحقق مما إذا كانت المكونات المختلفة للنظام الخاص بك تلبي متطلبات النظام';
$string['environmentsub2'] = 'كل إصدار Moodle لديه بعض الحد الأدنى من متطلبات الإصدار PHP وعدد من ملحقات PHP إلزامية. يتم التحقق من البيئة الكاملة قبل كل تثبيت وترقية. يرجى الاتصال بمسؤول الخادم إذا كنت لا تعرف كيفية تثبيت إصدار جديد أو تمكين ملحقات PHP.';
$string['errorsinenvironment'] = 'فشل فحص البيئة!';
$string['fail'] = 'فشل';
$string['fileuploads'] = 'تحميل ملف';
$string['fileuploadserror'] = 'هذا يجب أن يكون نشط';
$string['fileuploadshelp'] = '<p>يبدو أن تحميل الملف معطل على الخادم الخاص بك. </p> <p>لا يزال من الممكن تثبيت الموودل ، ولكن بدون هذه القدرة ، لن تتمكن من تحميل ملفات الدورات أو صور ملف المستخدم الجديد. </p> <p>لتمكين تحميل الملف ، ستحتاج (أو مسؤول النظام) إلى تحرير ملف php.ini الرئيسي على النظام الخاص بك وتغيير إعداد <b>file_uploads</b> إلى \' 1\'. </p>';
$string['inputdatadirectory'] = 'مجلد البيانات';
$string['inputwebadress'] = 'عنوان الويب:';
$string['inputwebdirectory'] = 'مجلد مودل';
$string['installation'] = 'تثبيت';
$string['langdownloaderror'] = 'للأسف تعذر تنزيل اللغة “{$a}”. ستستمر عملية التثبيت باللغة الإنجليزية.';
$string['langdownloadok'] = 'تم تثبيت اللغة “{$a}” بنجاح. ستستمر عملية التثبيت بهذه اللغة.';
$string['memorylimit'] = 'حد الذاكرة';
$string['memorylimiterror'] = 'ذاكرة الـ PHP صغيرة جداً... من المحتل ستواجه بعض المشاكل لاحقاً';
$string['memorylimithelp'] = '<p>يتم تعيين حد الذاكرة PHP لخادمك حاليا إلى {$a}. </p> <p>قد يتسبب هذا في أن يكون لدى Moodle مشاكل في الذاكرة لاحقًا ، خاصة إذا كان لديك الكثير من الوحدات النمطية ممكّنة و/أو الكثير من المستخدمين. </p> <p>نوصي بتكوين PHP بحد أعلى إن أمكن ، مثل 40M. هناك عدة طرق للقيام بذلك يمكنك تجربتها:</p> <ol> <li>إذا كنت قادرًا على إعادة ترجمة PHP باستخدام <i>الحد الأقصى للذاكرة</i>. سيسمح هذا Moodle بتعيين حد الذاكرة نفسه. </li> <li>إذا كان لديك حق الوصول إلى ملف php.ini الخاص بك ، يمكنك تغيير إعداد <b>memory_limit</b> هناك إلى شيء مثل 40M. إذا كان لديك don\'t حق الوصول ، فقد تتمكن من مطالبة المسؤول الخاص بك للقيام بذلك نيابة عنك. </li> <li>على بعض خوادم PHP يمكنك إنشاء ملف.htaccess في دليل Moodle يحتوي على هذا السطر: <blockquote><div>php_value memory_limit 40M</div></blockquote> <p>ومع ذلك ، على بعض الخوادم سيؤدي هذا إلى منع <b>جميع</b> صفحات PHP من العمل (سترى أخطاء عند النظر إلى الصفحات) حتى youRPHTQ @ testthistranslatequote.comll لديك لإزالة ملف.htaccess. </p></li> </ol>';
$string['mysqliextensionisnotpresentinphp'] = 'لم يتم تكوين PHP بشكل صحيح مع ملحق MySQLi لذلك للتواصل مع MySQL. يرجى التحقق من ملف php.ini الخاص بك أو إعادة ترجمة PHP.';
$string['nativemariadb'] = 'MariaDB (الوطني/mariadb)';
$string['nativemariadbhelp'] = '<p>قاعدة البيانات هي المكان الذي يتم تخزين معظم إعدادات Moodle والبيانات ويجب تكوينها هنا. </p> <p>اسم قاعدة البيانات واسم المستخدم وكلمة المرور حقول مطلوبة ؛ بادئة الجدول اختيارية. </p> <p>قد يحتوي اسم قاعدة البيانات على أحرف أبجدية رقمية فقط ، بالدولار ($) وتسطير سفلي (_). </p> <p>إذا كانت قاعدة البيانات غير موجودة حاليًا ، وكان لدى المستخدم الذي تحدده إذن ، سيحاول Moodle إنشاء قاعدة بيانات جديدة بالأذونات والإعدادات الصحيحة. </p> <p>برنامج التشغيل هذا غير متوافق مع محرك MyISAM القديم. </p>';
$string['nativemysqli'] = 'تحسين الخلية (الوطني/ميسكلي)';
$string['nativemysqlihelp'] = '<p>قاعدة البيانات هي المكان الذي يتم تخزين معظم إعدادات Moodle والبيانات ويجب تكوينها هنا. </p> <p>اسم قاعدة البيانات واسم المستخدم وكلمة المرور حقول مطلوبة ؛ بادئة الجدول اختيارية. </p> <p>قد يحتوي اسم قاعدة البيانات على أحرف أبجدية رقمية فقط ، بالدولار ($) وتسطير سفلي (_). </p> <p>إذا كانت قاعدة البيانات غير موجودة حاليًا ، وكان لدى المستخدم الذي تحدده إذن ، سيحاول Moodle إنشاء قاعدة بيانات جديدة بالأذونات والإعدادات الصحيحة. </p>';
$string['nativeoci'] = 'أوراكل (موطني/أوسي)';
$string['nativeocihelp'] = 'الآن تحتاج إلى تكوين قاعدة البيانات حيث سيتم تخزين معظم بيانات موودل. يجب أن تكون قاعدة البيانات هذه قد تم إنشاؤها بالفعل وإنشاء اسم مستخدم وكلمة مرور للوصول إليها. بادئة الجدول إلزامية.';
$string['nativepgsql'] = 'بوستغريزل (الأصلي / بسكل)';
$string['nativepgsqlhelp'] = '<p>قاعدة البيانات هي المكان الذي يتم تخزين معظم إعدادات Moodle والبيانات ويجب تكوينها هنا. </p> <p>اسم قاعدة البيانات ، اسم المستخدم ، كلمة المرور ، بادئة الجدول الحقول المطلوبة. </p> <p>يجب أن تكون قاعدة البيانات موجودة بالفعل ويجب أن يكون لدى المستخدم حق الوصول إلى كل من القراءة والكتابة إليها. </p>';
$string['nativesqlsrv'] = 'سكل * سيرفر ميكروسوفت (الأصلي / سكلسرف)';
$string['nativesqlsrvhelp'] = 'الآن تحتاج إلى تكوين قاعدة البيانات حيث سيتم تخزين معظم بيانات موودل. يجب أن تكون قاعدة البيانات هذه قد تم إنشاؤها بالفعل وإنشاء اسم مستخدم وكلمة مرور للوصول إليها. بادئة الجدول إلزامية.';
$string['nativesqlsrvnodriver'] = 'لم يتم تثبيت برامج تشغيل Microsoft لـ SQL Server لـ PHP أو لم يتم تكوينها بشكل صحيح.';
$string['ociextensionisnotpresentinphp'] = 'لم يتم تكوين PHP بشكل صحيح مع ملحق OCI8 بحيث يمكن التواصل مع Oracle. يرجى التحقق من ملف php.ini الخاص بك أو إعادة ترجمة PHP.';
$string['pass'] = 'اجتياز';
$string['paths'] = 'مسارات';
$string['pathserrcreatedataroot'] = 'لا يمكن إنشاء دليل البيانات ({$a->dataroot}) بواسطة المثبت.';
$string['pathshead'] = 'تأكيد المسارات';
$string['pathsrodataroot'] = 'دليل Dataroot غير قابل للكتابة.';
$string['pathsroparentdataroot'] = 'الدليل الأصل ({$a->parent}) غير قابل للكتابة. لا يمكن إنشاء دليل البيانات ({$a->dataroot}) بواسطة المثبت.';
$string['pathssubadmindir'] = 'عدد قليل جدا من المضيفين استخدام /admin كعنوان URL خاص لك للوصول إلى لوحة تحكم أو شيء من هذا القبيل. للأسف هذا يتعارض مع الموقع القياسي لصفحات المشرف Moodle. يمكنك إصلاح هذا عن طريق إعادة تسمية دليل المشرف في التثبيت الخاص بك ، ووضع هذا الاسم الجديد هنا. على سبيل المثال: <em>موددليمين</em>. سيؤدي هذا إلى إصلاح روابط المشرف في Moodle.';
$string['pathssubdataroot'] = '<p>دليل حيث سيتم تخزين Moodle كل محتوى الملف الذي تم تحميله من قبل المستخدمين. </p> <p>يجب أن يكون هذا الدليل قابلاً للقراءة والكتابة من قبل مستخدم خادم الويب (عادةً: \'www -data\' أو + + + @testthistranslatequote .com أو + + + @testthistranslatequote .com). </p> <p>يجب ألا يكون الوصول إليها مباشرة عبر الويب. </p> <p>إذا لم يكن الدليل موجودًا حاليًا ، فستحاول عملية التثبيت إنشاءه. </p>';
$string['pathssubdirroot'] = '<p>المسار الكامل إلى الدليل الذي يحتوي على رمز Moodle.</p>';
$string['pathssubwwwroot'] = '<p>العنوان الكامل حيث سيتم الوصول إلى Moodle أي العنوان الذي سيدخل المستخدمون في شريط العناوين في متصفحهم للوصول إلى Moodle. </p> <p>لا يمكن الوصول إلى Moodle باستخدام عناوين متعددة. إذا كان موقع الويب الخاص بك يمكن الوصول إليه عبر عناوين متعددة ، فاختر أسهل واحد وقم بإعداد إعادة توجيه دائمة لكل عنوان من العناوين الأخرى. </p> <p>إذا كان موقعك يمكن الوصول إليه من الإنترنت ، ومن شبكة داخلية (تسمى أحيانًا إنترانت) ، فاستخدم العنوان العام هنا. </p> <p>إذا كان العنوان الحالي غير صحيح ، يرجى تغيير عنوان URL في شريط عنوان browser\'s وإعادة تشغيل التثبيت. </p>';
$string['pathsunsecuredataroot'] = 'موقع البيانات غير آمن';
$string['pathswrongadmindir'] = 'دليل المسؤول غير موجود';
$string['pgsqlextensionisnotpresentinphp'] = 'لم يتم تكوين PHP بشكل صحيح مع ملحق PGSQL بحيث يمكن التواصل مع PostgreSQL. يرجى التحقق من ملف php.ini الخاص بك أو إعادة ترجمة PHP.';
$string['phpextension'] = '{$a} ملحق PHP';
$string['phpversion'] = 'أصدار PHP';
$string['phpversionhelp'] = '<p> يتطلب مودل على الاقل الأصدار 4.3.0 لـ PHP </p>
<p> انت تستخدم الأصدار {$a} </p>
<p> يجب عليك ترقية PHP أو الانتقال إلى مستظيف أخر لديه أصدار اجد لـ PHP.</p>
في حالة وجود إصدار 5.0 فما بعد يمكنك الرجوع إلى إصدار 4.4 فما بعد';
$string['releasenoteslink'] = 'للحصول على معلومات حول هذا الإصدار من Moodle ، يرجى الاطلاع على ملاحظات الإصدار على {$a}';
$string['safemode'] = 'وضع الامان';
$string['safemodeerror'] = 'من الممكن ان مودل يواجه مشاكل عندما يكون وضع الامان نشط';
$string['safemodehelp'] = '<p>قد يكون لدى Moodle مجموعة متنوعة من المشاكل مع الوضع الآمن على ، وليس أقلها أنه ربما يسمح won\'t لإنشاء ملفات جديدة. </p> <p>عادة ما يتم تمكين الوضع الآمن فقط من قبل مضيفي الويب العام بجنون العظمة ، لذلك قد تضطر إلى العثور على شركة استضافة ويب جديدة لموقع Moodle الخاص بك. </p> <p>يمكنك محاولة متابعة التثبيت إذا أردت ، ولكن توقع بعض المشاكل في وقت لاحق. </p>';
$string['sessionautostart'] = 'البدء الآلي للجلسة';
$string['sessionautostarterror'] = 'يجب أن يكون هذا معطل';
$string['sessionautostarthelp'] = '<p> يتطلب مودل لدعم الجلسات وبدونها لا يستطع العمل.</p>
<p>.يمكن تمكين الجلسات من خلال ملف php.in ...ابحث عن session.auto_start  </p>';
$string['sqliteextensionisnotpresentinphp'] = 'لم يتم تكوين PHP بشكل صحيح مع ملحق SQLite. يرجى التحقق من ملف php.ini الخاص بك أو إعادة ترجمة PHP.';
$string['upgradingqtypeplugin'] = 'ترقية سؤال/نوع البرنامج المساعد';
$string['welcomep10'] = '{$a->installername} ({$a->installerversion})';
$string['welcomep20'] = 'تظهر هذه الصفحة لأنك قمت بتثبيت حزمة <strong>{$a->packname} {$a->packversion}</strong> وتشغيلها بنجاح في جهاز الكمبيوتر الخاص بك. مبروك!';
$string['welcomep30'] = 'يتضمن هذا الإصدار من <strong>{$a->installername}</strong> تطبيقات لخلق بيئة تعمل فيها <strong>موودل</strong> ، وهي:';
$string['welcomep40'] = 'وتشمل الحزمة أيضا <strong>موودل {$a->moodlerelease} ({$a->moodleversion})</strong>.';
$string['welcomep50'] = 'يخضع استخدام جميع التطبيقات في هذه الحزمة لتراخيص كل منها. حزمة <strong>{$a->installername}</strong> كاملة <a href="http://www.opensource.org/docs/definition_plain.html">مفتوحة المصدر</a> ويتم توزيعها تحت ترخيص <a href="http://www.gnu.org/copyleft/gpl.html">GPL</a> .';
$string['welcomep60'] = 'الصفحات التالية سوف تقودك من خلال بعض الخطوات سهلة لمتابعة لتكوين وإعداد <strong>Moodle</strong> على جهاز الكمبيوتر الخاص بك. يمكنك قبول الإعدادات الافتراضية أو ، اختياريًا ، تعديلها لتناسب احتياجاتك الخاصة.';
$string['welcomep70'] = 'انقر على زر “التالي” أدناه لمتابعة إعداد <strong>موودل</strong>.';
$string['wwwroot'] = 'WWW';
$string['wwwrooterror'] = 'إعداد \'WWW\' غير صحيح';

// Text not changed
