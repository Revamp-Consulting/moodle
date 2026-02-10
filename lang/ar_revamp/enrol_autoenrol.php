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

$string['alwaysenrol'] = 'التسجيل دائما';
$string['alwaysenrol_help'] = 'عند تعيينها إلى نعم ، ستقوم الإضافات دائمًا بتسجيل المستخدمين ، حتى لو كان لديهم بالفعل حق الوصول إلى الدورة من خلال طريقة أخرى.';
$string['auto'] = 'السيارات';
$string['auto_desc'] = 'تم إنشاء هذه المجموعة تلقائيًا بواسطة البرنامج المساعد التلقائي للتسجيل. سيتم حذفها إذا قمت بإزالة البرنامج المساعد للتسجيل التلقائي من الدورة.';
$string['autoenrol:config'] = 'تكوين التسجيل التلقائي';
$string['autoenrol:hideshowinstance'] = 'يمكن للمستخدم تمكين أو تعطيل مثيلات autoenrol';
$string['autoenrol:manage'] = 'إدارة المستخدمين المسجلين تلقائياً';
$string['autoenrol:method'] = 'يمكن للمستخدم تسجيل المستخدمين في دورة عند تسجيل الدخول';
$string['autoenrol:unenrol'] = 'يمكن للمستخدم إلغاء تسجيل المستخدمين المسجلين تلقائيا';
$string['autoenrol:unenrolself'] = 'يمكن للمستخدم إلغاء تسجيل أنفسهم إذا تم تسجيلهم في الوصول';
$string['autounenrolaction'] = 'إجراء إلغاء التسجيل التلقائي';
$string['autounenrolaction_help'] = 'حدد الإجراء المطلوب تنفيذه عند عدم مطابقة قاعدة تصفية المستخدم. يرجى ملاحظة أن بعض بيانات المستخدم والإعدادات يتم تطهيرها من الدورة أثناء عدم التسجيل في الدورة.';
$string['cannotenrol'] = 'يمكنك can\'t التسجيل في هذه الدورة باستخدام التسجيل التلقائي.';
$string['config'] = 'التكوين';
$string['confirmbulkdeleteenrolment'] = 'هل تريد بالتأكيد حذف إدخالات المستخدمين هذه ؟';
$string['countlimit'] = 'حد';
$string['countlimit_help'] = 'سيحسب هذا المثال عدد عمليات التسجيل التي يقوم بها في دورة دراسية ويمكنه إيقاف تسجيل المستخدمين بمجرد وصولها إلى مستوى معين. الإعداد الافتراضي 0 يعني غير محدود.';
$string['customwelcomemessage'] = 'رسالة ترحيب مخصصة';
$string['customwelcomemessage_help'] = 'يمكن إضافة رسالة ترحيب مخصصة كنص عادي أو تنسيق مودل-تلقائي ، بما في ذلك علامات HTML والعلامات متعددة لانج. يمكن تضمين العناصر النائبة التالية في الرسالة: * اسم الدورة: {$a->coursename} * رابط إلى user\'s صفحة الملف الشخصي * البريد الإلكتروني للمستخدم: * اسم المستخدم الكامل';
$string['defaultrole'] = 'تعيين الدور الافتراضي';
$string['defaultrole_desc'] = 'حدد الدور الذي يجب تعيينه للمستخدمين أثناء التسجيل التلقائي';
$string['deleteselectedusers'] = 'حذف سجلات المستخدم المحددة';
$string['editselectedusers'] = 'تحرير عمليات تسجيل المستخدم المحددة';
$string['emptyfield'] = 'لا {$a}';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddate_help'] = 'في حالة تمكين ، سيتم تسجيل المستخدمين حتى هذا التاريخ فقط.';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، سيتم تسجيل المستخدمين من هذا التاريخ فصاعدا فقط.';
$string['filter'] = 'السماح فقط';
$string['filter_help'] = 'عندما يتم تحديد تركيز المجموعة ، يمكنك استخدام هذا الحقل لتصفية نوع المستخدم الذي ترغب في التسجيل في الدورة. على سبيل المثال ، إذا قمت بتجميع بواسطة المصادقة وتصفيتها باستخدام “يدوي” فقط المستخدمين الذين سجلوا مباشرة مع موقعك سيتم تسجيلهم.';
$string['filtering'] = 'تصفية المستخدم';
$string['g_auth'] = 'طريقة المصادقة';
$string['g_dept'] = 'قسم';
$string['g_email'] = 'عنوان البريد الإلكتروني';
$string['general'] = 'عام';
$string['g_inst'] = 'مؤسسة';
$string['g_lang'] = 'لغة';
$string['g_none'] = 'اختر...';
$string['groupon'] = 'المجموعة حسب';
$string['groupon_help'] = 'AutoEnrol يمكن تلقائياً إضافة مستخدمين إلى مجموعة عندما يتم تسجيلهم بناءً على أحد حقول المستخدمين هذه.';
$string['instancename'] = 'تسمية مخصصة';
$string['instancename_help'] = 'يمكنك إضافة تسمية مخصصة لتوضيح طريقة التسجيل هذه. هذا الخيار هو الأكثر فائدة عندما يكون هناك مثيلات متعددة من AutoEnrol على دورة واحدة.';
$string['m_course'] = 'تحميل الدورة التدريبية';
$string['method'] = 'التسجيل عند';
$string['method_help'] = 'يمكن للمستخدمين استخدام هذا الإعداد لتغيير سلوك plugin\'s بحيث يتم تسجيل المستخدمين في الدورة عند تسجيل الدخول بدلا من الانتظار للوصول إلى الدورة. هذا مفيد للدورات التي يجب أن تكون مرئية على قائمة المستخدمين “دوراتي” بشكل افتراضي.';
$string['m_site'] = 'تسجيل الدخول إلى الموقع';
$string['pluginname'] = 'التسجيل التلقائي';
$string['pluginname_desc'] = 'تتيح وحدة التسجيل التلقائي إمكانية منح المستخدمين المسجلين الدخول تلقائياً للدخول إلى دورة دراسية والتسجيل. وهذا مشابه للسماح بدخول الضيوف ولكن سيتم تسجيل الطلاب بشكل دائم وبالتالي يمكنهم المشاركة في المنتدى والأنشطة داخل المنطقة.';
$string['privacy:metadata:core_group'] = 'يمكن للمكوّن الإضافي Autoenrol إنشاء مجموعات جديدة أو استخدام المجموعات الموجودة لإضافة المشاركين الذين يطابقون عامل تصفية Autoenrol.';
$string['removegroups'] = 'إزالة المجموعات';
$string['removegroups_desc'] = 'عندما يتم حذف مثيل التسجيل ، هل يجب عليه محاولة إزالة المجموعات التي أنشأها ؟';
$string['role'] = 'دور';
$string['role_help'] = 'يمكن للمستخدمين استخدام هذا الإعداد لتغيير مستوى الأذون الذي يتم تسجيل المستخدمين فيه.';
$string['selfunenrol'] = 'تمكين إلغاء التسجيل الذاتي';
$string['selfunenrol_help'] = 'عند تعيينها إلى نعم ، يمكن للمستخدمين إلغاء التسجيل بأنفسهم.';
$string['sendcoursewelcomemessage'] = 'إرسال رسالة ترحيب بالطبع';
$string['sendcoursewelcomemessage_help'] = 'عندما يتم تسجيل المستخدم تلقائيا في الدورة, أنها قد ترسل رسالة ترحيب البريد الإلكتروني. إذا تم إرسالها من جهة اتصال الدورة (افتراضيا المعلم) ، وأكثر من مستخدم واحد لديه هذا الدور ، يتم إرسال البريد الإلكتروني من أول مستخدم يتم تعيينه للدور.';
$string['softmatch'] = 'مباراة لينة';
$string['softmatch_help'] = 'عند تمكين AutoEnrol سيقوم بتسجيل مستخدم عندما يتطابق جزئيًا مع قيمة “السماح فقط” بدلاً من الحاجة إلى مطابقة تامة. كما أن التطابقات الناعمة غير حساسة لحالة الأحرف. سيتم استخدام قيمة “تصفية بواسطة” لاسم المجموعة.';
$string['unenrolselfconfirm'] = 'هل تريد حقا إلغاء التسجيل نفسك من بالطبع "{$a} “? يمكنك إعادة النظر في الدورة لإعادة التسجيل ، ولكن قد تفقد معلومات مثل الدرجات وطلبات المهام.';
$string['unenrolusers'] = 'إلغاء تسجيل المستخدمين';
$string['warning'] = 'إنذروا!';
$string['warning_message'] = 'إضافة هذا البرنامج المساعد إلى الدورة الدراسية الخاصة بك سوف تسمح لأي المستخدمين الموودل المسجلين الوصول إلى الدورة التدريبية الخاصة بك. فقط تثبيت هذا البرنامج المساعد إذا كنت ترغب في السماح بالوصول المفتوح إلى الدورة الخاصة بك للمستخدمين الذين قاموا بتسجيل الدخول.';
$string['welcomemessage'] = 'رسالة ترحيبية';
$string['welcometocourse'] = 'مرحبا بكم في {$a}';
