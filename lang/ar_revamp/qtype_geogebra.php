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

$string['addconstraints'] = 'إضافة قيود (شروط) إلى المتغيرات.';
$string['addmorevarblanks'] = 'الفراغات ل {no} أكثر متغير (ق)';
$string['answerinvalid'] = 'السلسلة في الاستجابة غير صالحة. يجب ألا يحدث ذلك.';
$string['answermissing'] = 'الجواب في الرد مفقود. ربما تم تشغيل جافا سكريبت isn\'t في المتصفح أو حدث خطأ غير معروف';
$string['answervar'] = 'متغيرات الدرجات التلقائية';
$string['answervar_help'] = 'للتصنيف التلقائي: اسم كائن منطقي في GeoGebra وهو صحيح إذا حل الطالب السؤال (جزئيا). يلخص جميع الدرجات لجميع المتغيرات المنطقية. السؤال صحيح إذا تجاوز أي تركيبة 100 ٪ ، ولكن يجب أن يكون هناك تركيبة واحدة على الأقل تلخص 100 ٪ بالضبط. اترك فارغًا للدرجات اليدوية.';
$string['applet_advanced_settings'] = 'إعدادات متقدمة...';
$string['constraints'] = 'القيود (الشروط)';
$string['constraints_help'] = 'هل هناك أي قيود للمتغيرات ، مثل < b ، والتي لا يمكن الإعلان عنها باستخدام خيارات شريط التمرير ؟ فصل فاصلة. العلاقات المدعومة هي: < ، < = ، > ، > =. إذا كنت بحاجة إلى المساواة ، فيجب عليك استخدام المتغير نفسه عند إنشاء ورقة عمل GeoGebra. النطاقات الديناميكية ، أي استخدام المتغيرات لmin/max المنزلق غير معتمدة.';
$string['constraintswrongortoohard'] = '{$a->inequalities} خاطئة أو من الصعب جدا لتلبية ، حاولنا (القوة الغاشمة) {$a->tries} مرات في غضون ثانية. ربما we\'ll استخدام طريقة أفضل في المستقبل...';
$string['dragndrop'] = 'اسحب وإسقاط ملف GeoGebra في أي مكان على قسم GeoGebra Applet';
$string['enable_label_drags'] = 'تمكين سحب التسميات';
$string['enable_right_click'] = 'تمكين النقر بزر الماوس الأيمن وتحرير لوحة المفاتيح';
$string['enable_shift_drag_zoom'] = 'تمكين السحب والتكبير العالي';
$string['feedback'] = 'ردود الفعل عندما يكون المتغير صحيحًا';
$string['feedback_help'] = 'يتم أخذ ردود الفعل تلقائيا من التسمية التوضيحية للمتغير في ملف GeoGebra.';
$string['geogebraapplet'] = 'برنامج GeoGebra';
$string['getvars'] = 'الحصول على المتغيرات التي يمكن أن تكون عشوائية من التطبيق الصغير';
$string['ggbfilemissing'] = 'سلسلة base64 في الاستجابة مفقودة. ربما تم تشغيل جافا سكريبت isn\'t في المتصفح أو حدث خطأ غير معروف';
$string['ggbturl'] = 'URL أو معرف ملف عمل GeoGebra';
$string['ggbturl_help'] = 'يمكنك إما استخدام زر المشاركة على GeoGebra ونسخ الرابط ولصقه أو استخدام مستودع GeoGebra. يتم تخزين التطبيق الصغير والمعلمات في قاعدة البيانات ، لن يتم إعادة تحميل التطبيق الصغير من GeoGebra ما لم يطلب. يتم أيضًا دعم توفير المعرّف أو مفتاح المشاركة الخاص بالبرنامج الصغير.';
$string['ggbxmlmissing'] = 'سلسلة XML في الاستجابة مفقودة. ربما تم تشغيل جافا سكريبت isn\'t في المتصفح أو حدث خطأ غير معروف';
$string['invalidinequality'] = '{$a} غير صالح';
$string['isexercise'] = 'استخدام GeoGebra-تمرين للتحقق من السؤال';
$string['isexercise_help'] = 'يحتوي التطبيق الصغير على أدوات المعرفة من قبل المستخدم والتي يمكن استخدامها للتحقق التلقائي من التمرين. \\ nBeware: جميع الإجابات أدناه غير قابلة للتطبيق في هذه الحالة!';
$string['israndomized'] = 'هل هناك أي متغيرات يجب أن تكون عشوائية ؟';
$string['loadapplet'] = '(إعادة) تحميل وعرض التطبيق الصغير';
$string['loadapplet_help'] = '(إعادة) تحميل التطبيق الصغير من GeoGebra وتخزين الإصدار الجديد من GeoGebra في قاعدة البيانات.';
$string['mineqmax'] = 'الحد الأدنى والحد الأقصى للعشوائية aren\'t المحددة بشكل صحيح للمتغير {$a} ، إما أنك يجب تحديد الحد الأدنى المنزلق والحد الأقصى أو العنصر من المنزلق على الإطلاق. ربما يجب عليك تصحيح هذا في ملف GeoGebra الخاص بك.';
$string['minplusstepgtmax'] = 'الحد الأدنى زائد زيادة أكبر من ماكس للمتغير {$a} ، ربما لديك لتصحيح هذا في ملف GeoGebra الخاص بك.';
$string['noappletloaded'] = 'لا يوجد برنامج صغير محشو! تحقق مما إذا كان عنوان URL صحيحًا وإذا رأيت تطبيقًا صغيرًا بعد اختيار رابط أو (إعادة) تحميل التطبيق الصغير';
$string['nofractionsumeq1'] = 'يجب أن تصل مجموعة واحدة على الأقل من الدرجات إلى 100 ٪';
$string['pluginname'] = 'جيوجبرا';
$string['pluginnameadding'] = 'إضافة سؤال GeoGebra';
$string['pluginnameediting'] = 'تحرير سؤال GeoGebra';
$string['pluginname_help'] = 'أسئلة حيث يمكن للطالب حل السؤال باستخدام GeoGebra';
$string['pluginname_link'] = 'سؤال/نوع/جغرافي';
$string['pluginnamesummary'] = 'نسخة من الأسئلة المحسوبة التي تستخدم GeoGebra لإظهار السؤال والتحقق من الإجابة عند أخذ الاختبار.';
$string['randomizedbutnovars'] = 'لقد حددت أن السؤال يجب أن يكون عشوائيا ، ولكن يمكنك didn\'t تحديد أي متغيرات صالحة ليتم عشوائية.';
$string['randomizedvar'] = 'المتغيرات التي يجب أن تكون عشوائية';
$string['randomizedvar_help'] = 'المتغيرات التي يجب أن تكون عشوائية (مفصولة بفواصل). استخدم خيارات شريط التمرير في GeoGebra للإعلان عن الحد الأدنى ، الحد الأقصى وزيادة. يمكن استخدام هذه المتغيرات أيضًا في نص السؤال عن طريق ضمها بأقواس متعرجة ، على سبيل المثال: {a}';
$string['show_algebra_input'] = 'إظهار شريط الإدخال';
$string['show_menu_bar'] = 'إظهار القائمة';
$string['show_reset_icon'] = 'إظهار أيقونة لإعادة تعيين الإنشاء';
$string['show_tool_bar'] = 'إظهار شريط الأدوات';
$string['stepzero'] = 'الزيادة هي 0 للمتغير {$a} ؛ إما أنك haven\'t تحديد زيادة شريط التمرير أو العنصر ، شريط التمرير على الإطلاق. ربما يجب عليك تصحيح هذا في ملف GeoGebra الخاص بك.';
$string['useafile'] = '... أو استخدام ملف ggb-';
$string['valuecheckedfor'] = 'كائن منطقي في GeoGebra الذي يستخدم للتحقق من صحة.';
$string['variablenamewrong'] = 'تعذر العثور على متغير بهذا الاسم في ملف GeoGebra.';
$string['variableno'] = 'متغير {$a}';
$string['variables'] = 'المتغيرات';
$string['willbereadfromfile'] = 'سيتم قراءتها من GeoGebra... (انظر زر المساعدة)';
