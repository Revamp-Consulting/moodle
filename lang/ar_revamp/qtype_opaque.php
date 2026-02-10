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

$string['accessoutofsequence'] = 'لقد قمت بالوصول إلى هذه الصفحة خارج التسلسل. الرجاء عدم استخدام الزر السابق عند محاولة طرح الأسئلة.';
$string['addengine'] = 'إضافة محرك آخر';
$string['cannotaccessfile'] = 'غير مسموح لك بالوصول إلى هذا الملف.';
$string['configuredquestionengines'] = 'محركات الأسئلة المُكوّنت';
$string['configuredquestionengines_help'] = 'Opaque هو وسيلة لربط محركات الأسئلة المتوافقة الأخرى في موودل. لكي يستخدم Moodle محرك أسئلة آخر ، يجب إعداده هنا. تسرد هذه الشاشة كافة محركات الأسئلة التي تم تكوينها. يتيح لك تحرير تكوينات وحذف تكوينات وإنشاء تكوينات جديدة.';
$string['couldnotconnect'] = 'تعذر الاتصال بالملقم غير الشفاف {$a}.';
$string['couldnotgetengineinfo'] = 'تعذر الحصول على معلومات الملقم البعيد لمعرف المحرك {$a}.';
$string['couldnotgetquestionmetadata'] = 'لم يتمكن محرك الأسئلة من إرجاع الحد الأقصى للدرجات لهذا السؤال. هل أنت متأكد من أن المعرف البعيد والإصدار صحيحين ؟ (معلومات تقنية: {$a})';
$string['couldnotloadenginename'] = 'تعذر تحميل اسم المحرك من قاعدة البيانات لمعرف المحرك {$a}.';
$string['couldnotloadengineservers'] = 'تعذر تحميل قائمة الملقمات من قاعدة البيانات لمعرف المحرك {$a}.';
$string['couldnotsaveengineinfo'] = 'تعذر حفظ تفاصيل محرك الأسئلة إلى قاعدة البيانات.';
$string['deleteconfigareyousure'] = 'هل تريد بالتأكيد حذف تكوين المحرك {$a} ؟';
$string['deletefailed'] = 'خطأ عند محاولة حذف تكوين المحرك.';
$string['editquestionengine'] = 'تحرير تكوين محرك الأسئلة غير القاتم';
$string['editquestionengine_help'] = 'يجب أن يكون لكل نظام بعيد تقوم بتكوينه اسم ، والذي سيتم استخدامه للتعرف عليه داخل Moodle. يجب تحديد عنوان URL لمحرك سؤال واحد على الأقل. يمكنك أيضًا تحديد عناوين URL لبنك الأسئلة ، إذا كان محرك الأسئلة البعيد يستخدم بنك أسئلة منفصل. عند تحديد عناوين URL ، يمكنك تحديد عدة ، واحد لكل سطر. قم بذلك عندما يكون لديك العديد من الخوادم المتوازنة للحمل. سيتم توزيع المكالمات إلى محركات الأسئلة بالتساوي تقريبا على الخوادم البعيدة المختلفة.';
$string['editquestionengineshort'] = 'محرك التحرير';
$string['enginecannotbedeleted'] = 'لا يمكن حذف هذا المحرك. إنه قيد الاستخدام من قبل بعض الأسئلة.';
$string['enginedeleted'] = 'تم حذف تكوين المحرك.';
$string['enginename'] = 'اسم المحرك';
$string['enginenotused'] = '{$a->name} (غير مستخدم)';
$string['engineusedby'] = '{$a->name} (يستخدمها {$a->count} الأسئلة)';
$string['eventengine_created'] = 'تم إنشاء تكوين محرك الأسئلة';
$string['eventengine_deleted'] = 'تم حذف تكوين محرك الأسئلة';
$string['eventengine_edited'] = 'تعديل تكوين محرك الأسئلة';
$string['getmetadatacallfailed'] = 'فشل استرداد البيانات التعريفية لهذا السؤال. هل أنت متأكد من أن المعرف البعيد والإصدار صحيحين ؟';
$string['invalidquestionidsyntax'] = 'هذا لا يطابق بناء الجملة لمعرف السؤال';
$string['invalidquestionversionsyntax'] = 'يجب أن يكون إصدار السؤال من النموذج major.minor ، حيث الرئيسية والثانوية هي الأعداد الصحيحة.';
$string['managequestionengines'] = 'إدارة قائمة محركات الأسئلة المثبتة.';
$string['maxgradenotreturned'] = 'لم يتمكن محرك الأسئلة من إرجاع الحد الأقصى للدرجات لهذا السؤال. هل أنت متأكد من أن المعرف البعيد والإصدار صحيحين ؟';
$string['missingenginedetailsinimport'] = 'تفاصيل المحرك المفقودة عند استيراد سؤال معتم.';
$string['missingenginename'] = 'اسم محرك مفقود';
$string['missingengineurls'] = 'عناوين URL لمحرك الأسئلة مفقودة';
$string['missingremoteidinimport'] = 'معرف بعيد مفقود في ملف الاستيراد.';
$string['missingremoteversioninimport'] = 'إصدار بعيد مفقود في ملف الاستيراد.';
$string['noengines'] = 'حاليا ، لا توجد محركات بعيدة تكوين.';
$string['notcompleted'] = '[لم يكتمل]';
$string['onequestionperpage'] = 'لأسباب فنية ، لا يمكن عرض هذا السؤال هنا في هذا الوقت. (يمكن عرض سؤال واحد فقط من هذا النوع على كل شاشة.) يرجى مراجعة سؤال واحد في كل مرة من خلال النقر على رقم السؤال في لوحة التنقل.';
$string['passkey'] = 'مفتاح المرور';
$string['passkey_help'] = 'مفتاح المرور هو إجراء أمني تنفذه بعض محركات الأسئلة. لن تتمكن من الاتصال بمحرك الأسئلة هذا إلا إذا كنت تعرف مفتاح المرور. راجع الوثائق الخاصة بنوع معين من محرك الأسئلة الذي تحاول الاتصال به.';
$string['pluginname'] = 'مبهمة';
$string['pluginnameadding'] = 'إضافة سؤال معتم';
$string['pluginnameediting'] = 'تحرير سؤال غير شفاف';
$string['pluginname_help'] = 'Opaque هو وسيلة لربط محركات الأسئلة المتوافقة الأخرى في موودل. تتيح لك هذه الشاشة إنشاء سؤال معتم من خلال تحديد محرك الأسئلة البعيد الذي تريد الاتصال به ، وإعطاء هوية السؤال على ذلك المحرك البعيد ، كما هو موضح في الوثائق المعتمة. تحتاج محركات الأسئلة إلى تكوين على شاشة المشرف تكوين محرك السؤال.';
$string['pluginnamesummary'] = 'استخدم سؤالًا يقدمه نظام محرك أسئلة آخر.';
$string['privacy:metadata'] = 'لا يخزن المكون الإضافي المعتم أي بيانات شخصية.';
$string['processcallfailed'] = 'فشل معالجة الرد. {$a}';
$string['questionbankurls'] = 'عناوين URL لبنك الأسئلة';
$string['questionengine'] = 'محرك الأسئلة';
$string['questionengine_help'] = 'حدد محرك الأسئلة البعيد الذي يستضيف السؤال الذي ترغب في استخدامه.';
$string['questionengineurls'] = 'عناوين URL لمحرك الأسئلة';
$string['questionid'] = 'معرف السؤال';
$string['questionid_help'] = 'يتم تحديد الأسئلة المعتمة من قبل كل من معرف السؤال ورقم إصدار السؤال. الشخص الذي أنشأ السؤال الذي تحاول الرجوع إليه سيكون قادراً على إخبارك بذلك.';
$string['questionversion'] = 'إصدار السؤال';
$string['startcallfailed'] = 'فشل بدء جلسة أسئلة. {$a}';
$string['stopcallfailed'] = 'فشل إغلاق جلسة الأسئلة. {$a}';
$string['testconnection'] = 'اختبار الاتصال';
$string['testconnectionfailed'] = 'فشل اختبار الاتصال.';
$string['testconnectionpassed'] = 'تم اجتياز اختبار الاتصال.';
$string['testconnectionto'] = 'اختبار الاتصال إلى محرك الأسئلة {$a}';
$string['testconnectionunknownreturn'] = 'قام اختبار الاتصال بإرجاع استجابة غير معترف بها.';
$string['testingengine'] = 'اختبار محرك الأسئلة';
$string['timeout'] = 'مهلة الاتصال (بالثواني)';
$string['timeout_help'] = 'تتحكم المهلة في المدة التي سينتظر فيها Moodle حتى يستجيب محرك الأسئلة. إذا قمت بتعيين هذه المرة قصيرة جدًا ، فسيتم الإبلاغ عن الأخطاء عندما تعمل الأشياء فعليًا في النهاية. إذا قمت بتعيين هذا الوقت وقتا طويلا ، ثم عندما لا يستجيب محرك السؤال ، سوف مودل الجلوس هناك لفترة طويلة في انتظار ذلك. لذا ، فإن القيمة الصحيحة هي التوازن بين الاثنين.';
$string['timeoutmustbepositive'] = 'يجب أن تكون المهلة عددًا صحيحًا.';
$string['unknownengine'] = 'محرك غير معروف. {$a}';
$string['unrecognisedservertype'] = 'نوع ملقم غير معروف مقروء من قاعدة البيانات.';
$string['urlsinvalid'] = 'يجب إدخال قائمة بعناوين URL ، واحدة لكل سطر.';
