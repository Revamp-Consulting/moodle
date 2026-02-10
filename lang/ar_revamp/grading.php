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

$string['activemethodinfo'] = '\'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com محدد كطريقة تصنيف نشطة لمنطقة';
$string['activemethodinfonone'] = 'لا توجد طريقة تصنيف متقدمة محددة لمنطقة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com. سيتم استخدام الدرجات المباشرة البسيطة.';
$string['changeactivemethod'] = 'تغيير طريقة الدرجات النشطة إلى';
$string['clicktoclose'] = 'انقر للإغلاق';
$string['exc_gradingformelement'] = 'غير قادر على إنشاء نموذج الدرجات';
$string['formnotavailable'] = 'تم اختيار طريقة التقييم المتقدم لاستخدامها ولكن نموذج التقييم غير مُتاح حتى الان. تحتاج إلى تعريف النموذج أولاً من خلال الرابط الموجود في كتلة الإعدادات';
$string['gradingformunavailable'] = 'الرجاء الانتباه: نموذج التقييم المُتقدم غيرجاهز حتى الان.سيتم استخدام طريقة التقييم البسيطة حتى يكون النموذج جاهز.';
$string['gradingmanagement'] = 'تقييم متقدم';
$string['gradingmanagementtitle'] = 'الدرجات المتقدمة: {$a->component} ({$a->area})';
$string['gradingmethod'] = 'طريقة التقييم';
$string['gradingmethod_help'] = 'اختر طريقة التقييم المتقدمة التي ستستخدم لاحتساب العلامات في هذا السياق.

لإلغاء التقييم المتقدم والعودة لطريقة التقييم الافتراضية، اختر "تقييم بسيط ومباشر".';
$string['gradingmethodnone'] = 'تقييم بسيط ومباشر';
$string['gradingmethods'] = 'طرق التقييم';
$string['manageactionclone'] = 'إنشاء نموذج تقييم جديد من القالب';
$string['manageactiondelete'] = 'حذف النموذج المحدد حالياً';
$string['manageactiondeleteconfirm'] = 'أنت ذاهب لحذف نموذج الدرجات \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com وجميع المعلومات المرتبطة بها من قبل (و) \'. يرجى التأكد من فهم العواقب التالية: * لا توجد طريقة للتراجع عن هذه العملية. * يمكنك التبديل إلى طريقة تصنيف أخرى بما في ذلك \'Simple المباشر grading\' دون حذف هذا النموذج. * جميع المعلومات حول كيفية سيتم فقدان نماذج الدرجات. * لن تتأثر درجات النتيجة المحسوبة المخزنة في gradebook. غير أن شرح كيفية حسابها لن يكون متاحا. * هذه العملية لا تؤثر على النسخ النهائية من هذا النموذج في أنشطة أخرى.';
$string['manageactiondeletedone'] = 'تم حذف النموذج بنجاح';
$string['manageactionedit'] = 'تحرير تعريف النموذج الحالي';
$string['manageactionnew'] = 'أنشئ نموذج تقييم جديد من البداية';
$string['manageactionshare'] = 'نشر النموذج كقالب جديد';
$string['manageactionshareconfirm'] = 'أنت ذاهب لحفظ نسخة من نموذج الدرجات \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com كنموذج عام جديد. سيتمكن المستخدمون الآخرون في موقعك من إنشاء نماذج تصنيف جديدة في أنشطتهم من هذا القالب.';
$string['manageactionsharedone'] = 'تم حفظ النموذج بنجاح كقالب';
$string['noitemid'] = 'التقييم غير ممكن. عنصر التقييم غير موجود';
$string['nosharedformfound'] = 'لم يتم إيجاد القالب';
$string['privacy:metadata:grading_definitions'] = 'معلومات أساسية حول نموذج تصنيف متقدم محدد في منطقة قابلة للتدرج.';
$string['privacy:metadata:grading_definitions:areaid'] = 'معرف المنطقة حيث يتم تعريف نموذج الدرجات المتقدمة.';
$string['privacy:metadata:grading_definitions:copiedfromid'] = 'معرف تعريف الدرجات من حيث تم نسخ هذا.';
$string['privacy:metadata:grading_definitions:description'] = 'وصف طريقة الدرجات المتقدمة.';
$string['privacy:metadata:grading_definitions:method'] = 'طريقة الدرجات المسؤولة عن التعريف.';
$string['privacy:metadata:grading_definitions:name'] = 'اسم تعريف الدرجات المتقدمة.';
$string['privacy:metadata:grading_definitions:options'] = 'بعض إعدادات تعريف الدرجات هذا.';
$string['privacy:metadata:grading_definitions:status'] = 'حالة هذا التعريف المتقدم للتصنيف.';
$string['privacy:metadata:grading_definitions:timecopied'] = 'الوقت الذي تم فيه نسخ تعريف الدرجات.';
$string['privacy:metadata:grading_definitions:timecreated'] = 'الوقت الذي تم فيه إنشاء تعريف الدرجات.';
$string['privacy:metadata:grading_definitions:timemodified'] = 'الوقت الذي تم فيه آخر تعديل لتعريف الدرجات.';
$string['privacy:metadata:grading_definitions:usercreated'] = 'معرف المستخدم الذي أنشأ تعريف الدرجات.';
$string['privacy:metadata:grading_definitions:usermodified'] = 'معرف المستخدم الذي قام آخر تعديل لتعريف الدرجات.';
$string['privacy:metadata:gradingformpluginsummary'] = 'بيانات لطريقة الدرجات.';
$string['privacy:metadata:grading_instances'] = 'سجل تقييم لعنصر واحد قابل للتدرج يتم تقييمه بواسطة رقم واحد.';
$string['privacy:metadata:grading_instances:feedback'] = 'ردود الفعل المقدمة من قبل المستخدم.';
$string['privacy:metadata:grading_instances:feedbackformat'] = 'تنسيق النص من ردود الفعل المقدمة من قبل المستخدم.';
$string['privacy:metadata:grading_instances:raterid'] = 'معرف المستخدم الذي قام بتقييم مثيل الدرجات.';
$string['privacy:metadata:grading_instances:rawgrade'] = 'درجة لمثيل الدرجات.';
$string['privacy:metadata:grading_instances:status'] = 'حالة مثيل الدرجات هذا.';
$string['privacy:metadata:grading_instances:timemodified'] = 'الوقت الذي تم فيه آخر تعديل لمثيل الدرجات.';
$string['searchownforms'] = 'ضمِّن نماذجي الخاصة';
$string['searchtemplate'] = 'البحث في نماذج التقييم';
$string['searchtemplate_help'] = 'يمكنك البحث عن نموذج الدرجات واستخدامه كنموذج لنموذج الدرجات الجديد هنا. ببساطة اكتب الكلمات التي يجب أن تظهر في مكان ما في اسم النموذج أو وصفه أو نص النموذج نفسه. للبحث عن عبارة ، قم بلف الاستعلام بأكمله بعلامات اقتباس مزدوجة. بشكل افتراضي ، يتم تضمين نماذج الدرجات التي تم حفظها كقوالب مشتركة فقط في نتائج البحث. يمكنك أيضا تضمين جميع نماذج الدرجات الخاصة بك في نتائج البحث. بهذه الطريقة ، يمكنك ببساطة إعادة استخدام نماذج الدرجات الخاصة بك دون مشاركتها. يمكن إعادة استخدام النماذج التي تم وضع علامة عليها على أنها \'Ready لـ use\' بهذه الطريقة.';
$string['statusdraft'] = 'مسودة';
$string['statusready'] = 'جاهز للاستخدام';
$string['templatedelete'] = 'حذف';
$string['templatedeleteconfirm'] = 'أنت ذاهب لحذف القالب المشترك \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com. لا يؤثر حذف قالب على النماذج الموجودة التي تم إنشاؤها منه.';
$string['templateedit'] = 'تحرير';
$string['templatepick'] = 'استخدم هذا القالب';
$string['templatepickconfirm'] = 'هل ترغب في استخدام نموذج الدرجات \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com كنموذج لنموذج الدرجات الجديد في “” ، \' ؟';
$string['templatepickownform'] = 'استخدم هذا النموذج كقالب';
$string['templatesource'] = 'الموقع: {$a->component} ({$a->area})';
$string['templatetypeown'] = 'نموذج خاص';
$string['templatetypeshared'] = 'قالب مُشترك';
