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

$string['allowframeembedding'] = 'ملاحظة: من المستحسن أن يتم تمكين إعداد إدارة الموقع \'Allow إطار embedding\' ، بحيث يتم عرض الأدوات داخل إطار بدلا من نافذة جديدة.';
$string['authltimustbeenabled'] = 'ملاحظة: يتطلب هذا البرنامج المساعد المساعد مصادقة LTI ليتم تمكينها أيضا.';
$string['cartridgeurl'] = 'عنوان URL للخرطوشة';
$string['couldnotestablishproxy'] = 'تعذر إنشاء وكيل مع المستهلك.';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddateerror'] = 'لا يمكن أن يكون تاريخ انتهاء التسجيل قبل تاريخ البدء';
$string['enrolenddate_help'] = 'إذا تم تمكين المستخدمين ، يمكن الوصول حتى هذا التاريخ فقط.';
$string['enrolisdisabled'] = 'يتم تعطيل البرنامج المساعد \'Publish كما LTI tool\'.';
$string['enrolmentfinished'] = 'انتهى التسجيل.';
$string['enrolmentnotstarted'] = 'ولم يبدأ التسجيل.';
$string['enrolperiod'] = 'مدة التسجيل';
$string['enrolperiod_help'] = 'طول الوقت الذي يكون فيه التسجيل صالحًا ، بدءًا من لحظة تسجيل المستخدم نفسه من النظام البعيد. في حالة الإعاقة ، تكون مدة التسجيل غير محدودة.';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، يمكن الوصول من هذا التاريخ فصاعدا فقط.';
$string['failedrequest'] = 'فشل الطلب. السبب: {$a->reason}';
$string['frameembeddingnotenabled'] = 'للوصول إلى الأداة ، يرجى اتباع الرابط أدناه.';
$string['gradesync'] = 'مزامنة الدرجات';
$string['gradesync_help'] = 'ما إذا كانت الدرجات من الأداة يتم إرسالها إلى النظام البعيد (المستهلك LTI).';
$string['incorrecttoken'] = 'الرمز المميز كان غير صحيح. يرجى التحقق من عنوان URL والمحاولة مرة أخرى ، أو الاتصال بمسؤول هذه الأداة.';
$string['invalidrequest'] = 'طلب غير صالح';
$string['invalidtoolconsumer'] = 'مستهلك أداة غير صالح.';
$string['launchdetails'] = 'تفاصيل الإطلاق';
$string['launchdetails_help'] = 'مطلوب عنوان URL للخرطوشة (يسمى أيضًا URL للتكوين) بالإضافة إلى عنوان URL السري أو عنوان URL للإطلاق لتكوين الأداة.';
$string['launchurl'] = 'عنوان URL لإطلاق';
$string['lti:config'] = 'تكوين \'Publish كمثيلات LTI tool\'';
$string['lti:unenrol'] = 'إلغاء تسجيل المستخدمين من الدورة';
$string['maxenrolled'] = 'الحد الأقصى للمستخدمين المسجلين';
$string['maxenrolled_help'] = 'الحد الأقصى لعدد المستخدمين البعيدين الذين يمكنهم الوصول إلى الأداة. إذا تم تعيينه إلى الصفر ، فإن عدد المستخدمين المسجلين غير محدود.';
$string['maxenrolledreached'] = 'تم الوصول إلى الحد الأقصى لعدد المستخدمين عن بعد المسموح لهم بالوصول إلى الأداة.';
$string['membersync'] = 'مزامنة المستخدم';
$string['membersync_help'] = 'ما إذا كانت المهمة المجدولة تقوم بمزامنة المستخدمين المسجلين في النظام البعيد مع التسجيل في هذه الدورة ، وإنشاء حساب لكل مستخدم بعيد حسب الضرورة ، وتسجيلهم أو إلغاء تسجيلهم حسب الحاجة. إذا تم تعيينها إلى لا ، في اللحظة التي يصل فيها مستخدم بعيد إلى الأداة ، سيتم إنشاء حساب لهم وسيتم تسجيلهم تلقائيا.';
$string['membersyncmode'] = 'وضع مزامنة المستخدم';
$string['membersyncmodeenrolandunenrol'] = 'تسجيل المستخدمين الجدد وإلغاء تسجيل المفقودين';
$string['membersyncmodeenrolnew'] = 'تسجيل مستخدمين جدد';
$string['membersyncmode_help'] = 'ما إذا كان ينبغي تسجيل المستخدمين عن بعد و/أو عدم تسجيلهم في هذه الدورة.';
$string['membersyncmodeunenrolmissing'] = 'إلغاء تسجيل المستخدمين المفقودين';
$string['notoolsprovided'] = 'لم يتم توفير أدوات';
$string['opentool'] = 'أداة فتح';
$string['pluginname'] = 'نشر كأداة LTI';
$string['pluginname_desc'] = 'كما \'Publish كما LTI tool\' المساعد ، جنبا إلى جنب مع المساعد مصادقة LTI ، يسمح للمستخدمين عن بعد للوصول إلى الدورات والأنشطة المحددة. وبعبارة أخرى ، يعمل Moodle كمزود أداة LTI.';
$string['privacy:metadata:enrol_lti_users'] = 'قائمة المستخدمين المسجلين عبر مزود LTI';
$string['privacy:metadata:enrol_lti_users:lastaccess'] = 'الوقت الذي دخل فيه المستخدم آخر مرة إلى الدورة';
$string['privacy:metadata:enrol_lti_users:lastgrade'] = 'الصف الأخير تم تسجيل المستخدم من وجود';
$string['privacy:metadata:enrol_lti_users:timecreated'] = 'الوقت الذي تم فيه تسجيل المستخدم';
$string['privacy:metadata:enrol_lti_users:userid'] = 'معرف المستخدم';
$string['registration'] = 'تسجيل الأداة المنشورة';
$string['registrationurl'] = 'عنوان URL للتسجيل';
$string['registrationurl_help'] = 'إذا تم استخدام عنوان URL للتسجيل (يسمى أيضًا عنوان URL للوكيل) ، فسيتم تكوين الأداة تلقائيًا.';
$string['remotesystem'] = 'نظام التحكم عن بعد';
$string['requirecompletion'] = 'تتطلب إكمال الدورة أو النشاط قبل تزامن الصف';
$string['returnurlnotset'] = 'لم يتم تعيين URL للإرجاع.';
$string['roleinstructor'] = 'دور المعلم';
$string['roleinstructor_help'] = 'الدور المعين في الأداة للمعلم البعيد.';
$string['rolelearner'] = 'دور الطالب';
$string['rolelearner_help'] = 'الدور المعين في الأداة للطالب البعيد.';
$string['secret'] = 'سر';
$string['secret_help'] = 'سلسلة من الأحرف التي يتم مشاركتها مع النظام البعيد (LTI المستهلك) لتوفير الوصول إلى الأداة.';
$string['sharedexternaltools'] = 'نشرت كأدوات LTI';
$string['successfulregistration'] = 'التسجيل الناجح';
$string['tasksyncgrades'] = 'نشر كمزامنة الصف أداة LTI';
$string['tasksyncmembers'] = 'النشر كمزامنة مستخدمي أداة LTI';
$string['toolsprovided'] = 'الأدوات المنشورة';
$string['toolsprovided_help'] = 'يمكن مشاركة أداة مع موقع آخر من خلال تقديم تفاصيل الإطلاق أو عنوان URL للتسجيل.';
$string['tooltobeprovided'] = 'الأداة التي سيتم نشرها';
$string['toolurl'] = 'عنوان URL للأداة';
$string['userdefaultvalues'] = 'القيم الافتراضية للمستخدم';
