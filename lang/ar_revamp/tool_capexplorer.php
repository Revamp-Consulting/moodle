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

$string['assigned'] = 'تم تعيينه';
$string['autoassign'] = 'تعيين تلقائي';
$string['autoassignment'] = 'التعيين التلقائي';
$string['autoassignment_help'] = 'يمكن تعيين بعض الأدوار تلقائيًا للمستخدمين في سياق النظام. يمكن تعيين الأدوار من إدارة الموقع > المستخدمين > الأذونات > سياسات المستخدم';
$string['capability'] = 'القدرة';
$string['capability_help'] = '<p>حدد إمكانية للتحقق منها. </p><p>يستخدم هذا الحقل الإكمال التلقائي لذلك ابدأ بكتابة اسم القدرة ثم حدد من الخيارات التي تظهر. </p>';
$string['capabilityplaceholder'] = 'إدخال إمكانية';
$string['capdenied'] = 'خطأ (مرفوض)';
$string['capexplorerresult'] = 'النتيجة الإجمالية';
$string['capexplorersummary'] = '<p>تمكين إكسبلورر هو أداة للمساعدة في شرح كيفية عمل نظام القدرة Moodle\'s. إرسال النموذج أدناه للحصول على شرح لكيفية حساب التحقق من القدرة. </p>';
$string['capexplorer:view'] = 'عرض مستكشف القدرات';
$string['capgranted'] = 'صحيح (منح)';
$string['change'] = 'تغيير';
$string['combineusingcontextaggregation'] = '<p>الجمع بين الأذونات الفردية باستخدام تجميع السياق rules{$a} للحصول على مجموعة من مجاميع الأدوار. </p>';
$string['context'] = 'سياق';
$string['contextaggrrules'] = 'قواعد تجميع السياق';
$string['contextaggrrules_help'] = '<p>لتحديد إجمالي الدور لدور معين ، قم بتجميع الأذونات في كل سياق باستخدام القواعد أدناه:</p> <ol> <li>إذا ظهر “حظر” في أي سياق ، فإن إجمالي الدور هو “حظر”. </li> <li>إذا كان لجميع السياقات الإذن “غير محدد” ، فإن إجمالي الدور هو “غير محدد”. </li> <li>وإلا ، فإن إجمالي الدور هو نفس الإذن الأكثر تحديدًا الذي تم تعيينه (أي السماح أو منع that\'s الأقرب إلى السياق الذي يتم فيه التحقق من القدرة). </li> </ol>';
$string['context_help'] = '<p>يجب توفير <em>مثيل سياق</em> للتحقق من إمكانية مقابل. تعرض الشجرة المعروضة التسلسل الهرمي لجميع مثيلات السياق على موقعك. </p> <p>قم بتوسيع العقد بالنقر فوق السهم لرؤية سياقات فرعية أكثر تحديدًا. حدد مثيل بالنقر فوق الاسم. </p> <p>تمثل الرموز <em>مستوى السياق</em> لكل مثيل: سياق</p> <div class="capexplorer-tree-label capexplorer-tree-category"><p><div class="capexplorer-tree-label capexplorer-tree-system">النظام (الموقع) سياق</div> <div class="capexplorer-tree-label capexplorer-tree-user">المستخدم</div> سياق الفئة سياق</div> <div class="capexplorer-tree-label capexplorer-tree-course">الدورة سياق</div> <div class="capexplorer-tree-label capexplorer-tree-module">الوحدة النمطية سياق</div> <div class="capexplorer-tree-label capexplorer-tree-block">الكتلة</div> </p>';
$string['contextinfo'] = '{$a->contextstring} (سياق {$a->contextlevel})';
$string['contextlevel'] = 'مستوى السياق';
$string['error:invalidcapability'] = 'لا توجد إمكانية تسمى “{$a}”';
$string['error:invalidcontext'] = 'يجب تحديد مثيل سياق';
$string['error:invalidusername'] = 'لا يوجد مستخدم مع اسم مستخدم من “{$a}”';
$string['error:missingcapability'] = 'يجب إدخال إمكانية';
$string['error:missingusername'] = 'يجب إدخال اسم مستخدم';
$string['exploreanother'] = 'استكشف إمكانية أخرى';
$string['finalresultsummary'] = '<p>وأخيرًا ، قم بدمج مجاميع الأدوار باستخدام تجميع الأدوار rules{$a} للحصول على النتيجة الإجمالية. </p>';
$string['guestaccessblocked'] = '<p>ملاحظة: كإجراء أمان إضافي يمنع مودل المستخدمين غير المحظوظين من الحصول على قدرات “محفوفة بالمخاطر”. يعتبر “{$a->capability}” محفوفة بالمخاطر لأنه يمكن استخدامه لتحرير أو إزالة البيانات ، وتعديل تكوين الموقع ، أو إضافة نصوص برمجية ضارة محتملة إلى صفحات الموقع. وتبين النتائج أدناه كيف سيتم حساب وصولهم إذا كانت القدرة wasn\'t تعتبر محفوفة بالمخاطر. </p>';
$string['instancename'] = 'اسم المثيل';
$string['manualassign'] = 'تم تعيينه يدويًا';
$string['manualassignment'] = 'التعيين اليدوي';
$string['manualassignment_help'] = 'الأدوار المخصصة مباشرة لمستخدم معين ، على سبيل المثال عن طريق \'Assign النظام roles\' ، أو عن طريق التسجيل في الدورة.';
$string['none'] = 'لا شيء';
$string['nopermtoassign'] = 'بدون إذن';
$string['nopermtoassign_help'] = '<p>ليس لدى جميع المستخدمين الإذن بتعيين أدوار لمستخدمين آخرين. تعتمد القدرة على تعيين الأدوار على الأدوار الخاصة بك ويمكن التحكم فيها هنا:</p><p><em>مسؤول الموقع > المستخدمون > الأذونات > تحديد الأدوار > السماح بتخصيصات</em></p>الأدوار<p>بالإضافة إلى ذلك يجب أن يكون لدى المستخدم القدرة “المزاج/الدور: تعيين” في السياق الذي يتم فيه تعيين الدور المكان. </p><p>يمكن لمسؤولي الموقع تعيين جميع الأدوار. </p>';
$string['nopermtoautoassign'] = 'بدون إذن';
$string['nopermtoautoassign_help'] = 'ليس لدى جميع المستخدمين الإذن بتغيير الأدوار المعينة تلقائيًا. يتم التحكم في القدرة على تغيير مجموعة سياسات المستخدم هذه من خلال القدرة “مودل/الموقع: التكوين” في سياق النظام.';
$string['nopermtodefinerole'] = 'بدون إذن';
$string['nopermtodefinerole_help'] = 'القدرة على تحديد أذونات الدور يتطلب القدرة “المزاج/الدور: إدارة” في سياق النظام. يمكن للمستخدمين الذين لديهم إذن التحكم في تعريفات الدور هنا:</p></p><p><em>مسؤول الموقع > المستخدمون > الأذونات > تحديد الأدوار<p>المستخدم الحالي ليس لديه هذا الإذن لذلك غير قادر على تغيير تعريفات الدور. </p>';
$string['nopermtooverride'] = 'بدون إذن';
$string['nopermtooverride_help'] = 'ليس لدى جميع المستخدمين الإذن بتجاوز الأدوار. تعتمد القدرة على تجاوز الأدوار على أدوارك الخاصة ويمكن التحكم فيها هنا:</p><p><em>مسؤول الموقع > المستخدمون > الأذونات > تحديد الأدوار > السماح بتجاوز الدور</em></p><p>بالإضافة إلى ذلك يجب أن يكون لدى المستخدم القدرة “موديل/دور: تجاوز” أو “موديل/دور: سافيسوفر” في السياق حيث يحدث التجاوز. </p><p>يمكن لمسؤولي الموقع تجاوز جميع الأدوار. </p>';
$string['notassignable'] = 'غير قابل للإحالة';
$string['notassignable_help'] = '<p>يحدد كل دور مستويات السياق حيث يمكن تعيين الدور. </p><p>يمكن تخصيص هذا عن طريق تغيير إعداد “أنواع السياق حيث يمكن تعيين هذا الدور” في تعريف الدور:</p><p><em>مسؤول الموقع > المستخدمون > الأذونات > تعريف الأدوار > [اسم الدور] > تحرير</em>. </p>';
$string['notassigned'] = 'غير مُعيّن';
$string['notoverridable'] = 'لا يمكن تجاوزه';
$string['notoverridable_help'] = '<p>تحدد كل قدرة مستوى السياق الذي هو أدنى مستوى سيتم التحقق من السياق في. تحت هذا المستوى ، لا تتوفر القدرة على تجاوز نظرًا لأن التجاوز لن يكون له أي تأثير. </p><p>هذا يمنع القدرات التي من الواضح أنها غير قابلة للتطبيق في سياقات أكثر تحديدًا من التشويش على صفحة التجاوز. </p><p>في هذه الحالة ، حددت القدرة التي يتم فحصها مستوى سياق أعلى بحيث لا يمكن تجاوز هذه القدرة على هذا المستوى. </p>';
$string['overallresult'] = 'النتيجة الإجمالية';
$string['parentcontexts'] = 'السياقات الأم';
$string['parentcontexts_help'] = '<p>نظرًا للطبيعة الهرمية لنظام الأذونات ، يمكن أن تؤثر التعيينات في أي سياق أصل على فحص القدرة في سياق تابع. ولذلك فإن الخطوة الأولى هي تحديد جميع السياقات بين مستوى النظام والسياق الذي يتم التحقق منه. </p>';
$string['parentcontextssummary'] = '<p>تحديد جميع مستويات السياق بين مستوى النظام والسياق الذي يتم التحقق منه.</p>';
$string['permission'] = 'تصريح';
$string['permissionallow'] = 'سمح';
$string['permissioninherit'] = 'ورث';
$string['permissionnotset'] = 'لم يتم تعيين';
$string['permissionprevent'] = 'منع';
$string['permissionprohibit'] = 'منع';
$string['permissionunknown'] = 'مجهول';
$string['pluginname'] = 'مستكشف القدرات';
$string['result'] = 'نتيجة';
$string['resultdiffersfromaccesslib'] = '<p>النتيجة المحسوبة بواسطة هذه الأداة لا تتطابق مع النتيجة من التعليمات البرمجية الأساسية! </p><p>يمكنك محاولة <a href="{$a->cacheurl}">مسح ذاكرة التخزين المؤقت الخاصة بك</a> ولكن إذا كان هذا doesn\'t مساعدة ، فمن المحتمل أن يكون خطأ في Capability Explorer. <a href="{$a->bugurl}">واسمحوا لنا أن نعرف عن ذلك</a> وإذا كان يمكنك تضمين لقطة من هذه الصفحة لمساعدتنا في تعقب المشكلة. </p>';
$string['role'] = 'دور';
$string['roleaggrrules'] = 'قواعد تجميع الأدوار';
$string['roleaggrrules_help'] = '<p>لتحديد النتيجة الإجمالية ، قم بتجميع الأذونات من كافة مجاميع الأدوار باستخدام القواعد أدناه:</p> <ol> <li>إذا ظهر “حظر” في أي إجمالي دور ، فإن النتيجة الإجمالية هي “رفض”. </li> <li>خلاف ذلك ، إذا كان أي مجموع دور واحد هو “السماح” النتيجة الإجمالية هي “منح”. </li> <li>إذا لم يكن أي من مجاميع الأدوار “السماح” ، والنتيجة الإجمالية هي “رفض”. </li> </ol>';
$string['roleassignmentsforuserx'] = '<p>فيما يلي جميع الأدوار التي لها تعيينات لـ “{$a}” في أي من السياقات المذكورة أعلاه:</p>';
$string['roleassignmentsummary'] = '<p>تحديد الأدوار التي تم تعيينها للمستخدم في أي من السياقات الرئيسية. تساهم الأدوار المعينة في أحد السياقات الرئيسية فقط في النتيجة النهائية. </p>';
$string['rolepermissionsandoverridesforcapx'] = '<p>جميع أذونات الأدوار والتجاوزات للقدرة “{$a}”</p>';
$string['rolepermissionsummary'] = '<p>لكل دور معين ، سرد الإذن من تعريف الدور لسياق النظام. أيضا سرد أي تجاوز دور في أي من السياقات الأصل. </p>';
$string['roletotal'] = 'مجموع الدور';
$string['roletotals'] = 'مجاميع الأدوار';
$string['step1'] = 'الخطوة 1: سياقات الوالدين';
$string['step2'] = 'الخطوة 2: مهام الأدوار';
$string['step3'] = 'الخطوة 3: أذونات الدور والتجاوزات';
$string['step4'] = 'الخطوة 4: التجميع عبر السياقات';
$string['step5'] = 'الخطوة 5: التجميع عبر الأدوار';
$string['systemcontext'] = 'سياق النظام (الموقع)';
$string['user'] = 'مستخدم';
$string['usercontext'] = 'سياق المستخدم';
$string['userisadmin'] = '<p>ملاحظة: “{$a->user}” هو <a href="{$a->url}">مسؤول الموقع</a>، وعلى هذا النحو يتم منحهم تلقائيا جميع القدرات. توضح النتائج أدناه كيفية حساب وصولهم بدون امتيازات مسؤول الموقع. </p>';
$string['username'] = 'اسم المستخدم';
$string['username_help'] = '<p>حدد مستخدم للتحقق منه. </p><p>يستخدم هذا الحقل الإكمال التلقائي لذلك ابدأ بكتابة اسم مستخدم أو عنوان بريد إلكتروني أو اسم user\'s وحدد من الخيارات التي تظهر. </p>';
$string['usernameplaceholder'] = 'أدخل الاسم أو اسم المستخدم أو البريد الإلكتروني';
$string['xfrontpage'] = '{$a} (الصفحة الأولى)';
