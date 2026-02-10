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

$string['aftersaving...'] = 'بمجرد حفظ إعداداتك ، قد ترغب في';
$string['allowunenrol'] = 'السماح لبيانات نظام الرصد الدولي <strong>بإلغاء تسجيل</strong> الطلاب/المعلمين';
$string['allowunenrol_desc'] = 'إذا تم تمكينها ، سيتم إزالة التسجيل في الدورة عند تحديدها في بيانات المؤسسة.';
$string['basicsettings'] = 'الأعدادات الأساسية';
$string['categoryidnumber'] = 'السماح برقم معرفي الفئة';
$string['categoryidnumber_desc'] = 'إذا تم تمكين IMS Enterprise سيتم إنشاء فئة مع الرقم';
$string['categoryseparator'] = 'حرف فاصل الفئة';
$string['categoryseparator_desc'] = 'مطلوب عند تمكين “رقم المعرف للفئة”. حرف لفصل اسم الفئة ورقم المعرف.';
$string['coursesettings'] = 'خيارات بيانات مقرر دراسي';
$string['createnewcategories'] = 'إنشاء فئات دورة جديدة (مخفية) إذا لم يتم العثور عليها في Moodle';
$string['createnewcategories_desc'] = 'إذا كان <org><orgunit> العنصر موجودًا في بيانات واردة course\'s ، فسيتم استخدام محتواه لتحديد فئة إذا كان المقرر إنشاء الدورة من الصفر. لن يقوم البرنامج المساعد بإعادة تصنيف الدورات الحالية. إذا لم تكن هناك فئة بالاسم المطلوب ، فسيتم إنشاء فئة مخفية.';
$string['createnewcourses'] = 'إنشاء دورات جديدة (مخفية) إذا لم يتم العثور عليها في Moodle';
$string['createnewcourses_desc'] = 'وإذا تم تمكين البرنامج المساعد للالتحاق بنظام IMS Enterprise ، يمكن أن ينشئ دورات جديدة لأي دورات يجدها في بيانات نظام IMS ولكن ليس في قاعدة بيانات Moodle\'s. يتم إخفاء أي دورات تم إنشاؤها حديثا في البداية.';
$string['createnewusers'] = 'إنشاء حسابات مستخدمين للمستخدمين غير المسجلين بعد في Moodle';
$string['createnewusers_desc'] = 'وعادة ما تصف بيانات التسجيل في نظام IMS Enterprise مجموعة من المستخدمين. إذا تم تمكين ، يمكن إنشاء حسابات لأي مستخدم غير موجود في قاعدة بيانات Moodle\'s. يتم البحث عن المستخدمين لأول مرة من قبل “الرقم التعريفي” ، والثاني من قبل اسم المستخدم مودل الخاص بهم. لا يتم استيراد كلمات المرور بواسطة المكون الإضافي IMS Enterprise. يوصى باستخدام المكون الإضافي للمصادقة لمصادقة المستخدمين.';
$string['cronfrequency'] = 'تكرار المعالجة';
$string['deleteusers'] = 'حذف حسابات المستخدمين عند تحديدها في بيانات IMS';
$string['deleteusers_desc'] = 'إذا تم تمكينها ، يمكن أن تحدد بيانات التسجيل IMS Enterprise حذف حسابات المستخدمين (إذا تم تعيين علامة “recstatus” إلى 3 ، مما يمثل حذف حساب). كما هو المعيار في موودل ، سجل المستخدم isn\'t حذف فعلا من قاعدة بيانات Moodle\'s ، ولكن يتم تعيين علامة لوضع علامة على الحساب كما حذف.';
$string['doitnow'] = 'إجراء استيراد IMS Enterprise الآن';
$string['emptyattribute'] = 'اتركه فارغاً';
$string['filelockedmail'] = 'لا يمكن حذف الملف النصي الذي تستخدمه في عمليات التسجيل المستندة إلى ملف IMS ({$a}) بواسطة عملية cron. هذا يعني عادة أن الأذونات خاطئة على ذلك. الرجاء إصلاح الأذونات بحيث Moodle يمكن حذف الملف ، وإلا فإنه قد تتم معالجتها بشكل متكرر.';
$string['filelockedmailsubject'] = 'خطأ هام: ملف التسجيل';
$string['fixcasepersonalnames'] = 'تغيير الأسماء الشخصية إلى حالة العنوان';
$string['fixcaseusernames'] = 'تغيير أسماء المستخدمين إلى حالة أصغر';
$string['ignore'] = 'تجاهل';
$string['importimsfile'] = 'استيراد ملف IMS Enterprise';
$string['imsenterprise:config'] = 'تكوين مثيلات تسجيل IMS Enterprise';
$string['imsenterprisecrontask'] = 'تجهيز ملفات التسجيل';
$string['imsrolesdescription'] = 'تتضمن مواصفات IMS Enterprise 8 أنواع أدوار متميزة. الرجاء اختيار الطريقة التي تريد أن يتم تعيينها في Moodle ، بما في ذلك ما إذا كان يجب تجاهل أي منها.';
$string['location'] = 'موقع الملف';
$string['logtolocation'] = 'موقع إخراج ملف السجل (فارغ بدون تسجيل)';
$string['mailadmins'] = 'احط المدير عبر البريد الإلكتروني';
$string['mailusers'] = 'احط المستخدم عبر البريد الإلكتروني';
$string['messageprovider:imsenterprise_enrolment'] = 'رسائل التسجيل في مؤسسة IMS';
$string['miscsettings'] = 'متنوعات';
$string['nestedcategories'] = 'السماح بالفئات المتداخلة';
$string['nestedcategories_desc'] = 'إذا تم تمكين IMS Enterprise إنشاء فئات متداخلة';
$string['pluginname'] = 'ملف المؤسسة IMS';
$string['pluginname_desc'] = 'ستقوم هذه الطريقة بالتحقق من ملف نصي منسق بشكل خاص ومعالجتها في الموقع الذي تحدده. يجب أن يتبع الملف مواصفات IMS Enterprise التي تحتوي على عناصر XML الشخص والمجموعة والعضوية.';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد لتسجيل ملفات IMS Enterprise بتخزين أي بيانات شخصية.';
$string['processphoto'] = 'اضف بيانات صورة المستحدم للمحة الشخصية';
$string['processphotowarning'] = 'تحذير: من المحتمل أن تضيف معالجة الصور عبئًا كبيرًا إلى الخادم. يُنصح بعدم تنشيط هذا الخيار إذا كان من المتوقع معالجة أعداد كبيرة من الطلاب.';
$string['restricttarget'] = 'معالجة البيانات فقط إذا تم تحديد الهدف التالي';
$string['restricttarget_desc'] = 'و يمكن أن يكون ملف بيانات المؤسسة من أجل “أهداف” متعددة - نظم LMSS مختلفة, أو أنظمة مختلفة داخل المدرسة/الجامعة. It\'s ممكن لتحديد في ملف المؤسسة أن البيانات مخصصة لواحد أو أكثر من أنظمة الهدف مسمى ، عن طريق تسمية لهم في <target> العلامات الواردة داخل <properties> العلامة. بشكل عام don\'t تحتاج إلى القلق بشأن هذا. اترك الإعداد فارغًا وسيتولى Moodle دائمًا معالجة ملف البيانات ، بغض النظر عما إذا كان الهدف محددًا أم لا. خلاف ذلك ، املأ الاسم الدقيق الذي سيتم إخراجه داخل <target> العلامة.';
$string['roles'] = 'الأدوار';
$string['settingfullname'] = 'علامة وصف IMS للاسم الكامل للدورة';
$string['settingfullnamedescription'] = 'الاسم الكامل هو حقل مقرر مطلوب لذلك يجب عليك تحديد علامة الوصف المحددة في ملف IMS Enterprise الخاص بك';
$string['settingshortname'] = 'علامة وصف IMS للاسم القصير للدورة';
$string['settingshortnamedescription'] = 'الاسم المختصر هو حقل مقرر مطلوب لذلك يجب عليك تحديد علامة الوصف المحددة في ملف IMS Enterprise';
$string['settingsummary'] = 'علامة وصف IMS لملخص الدورة';
$string['settingsummarydescription'] = 'هو حقل اختياري ، حدد \'Leave it empty\' إذا كنت تريد تحديد ملخص الدورة';
$string['sourcedidfallback'] = 'استخدم \'sourcedidRPHTQ @testthistranslatequote .com لمعرف مستخدم user\'s إذا لم يتم العثور على الحقل';
$string['sourcedidfallback_desc'] = 'في بيانات نظام الرصد الدولي ، <sourcedid> يمثل الحقل رمز الهوية المستمر لشخص كما هو مستخدم في النظام المصدر. <userid> الحقل هو حقل منفصل يجب أن يحتوي على رمز المعرف المستخدم عند تسجيل الدخول. في كثير من الحالات قد تكون هذه الرموز هي نفسها - ولكن ليس دائما. بعض أنظمة معلومات الطلاب تفشل في إخراج <userid> الحقل. إذا كانت هذه هي الحالة ، يجب تمكين هذا الإعداد للسماح باستخدام <sourcedid> معرف المستخدم Moodle. وإلا ، اترك هذا الإعداد معطلاً.';
$string['truncatecoursecodes'] = 'اقتطاع رموز الدورة إلى هذا الطول';
$string['truncatecoursecodes_desc'] = 'في بعض الحالات قد يكون لديك رموز الدورة التي ترغب في اقتطاعها إلى طول محدد قبل المعالجة. إذا كان الأمر كذلك ، أدخل عدد الأحرف في هذا المربع. وإلا ، اترك المربع فارغًا ولن يحدث اقتطاع.';
$string['updatecourses'] = 'تحديث الدورة';
$string['updatecourses_desc'] = 'إذا تم تمكين البرنامج المساعد للتسجيل IMS Enterprise يمكن تحديث أسماء الدورة الكاملة والقصيرة (إذا تم تعيين علامة “recstatus” إلى 2 ، وهو ما يمثل تحديثًا).';
$string['updateusers'] = 'تحديث حسابات المستخدمين عند تحديدها في بيانات IMS';
$string['updateusers_desc'] = 'إذا تم تمكينها ، يمكن لبيانات تسجيل IMS Enterprise تحديد التغييرات على حسابات المستخدمين (إذا تم تعيين علامة “recstatus” إلى 2 ، وهو ما يمثل تحديثًا).';
$string['usecapitafix'] = 'ضع علامة على هذا المربع في حالة استخدام Capita (حيث أن تنسيق XML الخاص به مختلف قليلاً)';
$string['usecapitafix_desc'] = 'تم العثور على نظام بيانات الطلاب التي تنتجها كابيتا أن يكون خطأ طفيف واحد في إخراج شمل. إذا كنت تستخدم Capita ، فيجب عليك تمكين هذا الإعداد - وإلا اتركه غير موقوتة.';
$string['usersettings'] = 'خيارات بيانات المستخدم';
$string['zeroisnotruncation'] = '0 يشير إلى عدم اقتطاع';
