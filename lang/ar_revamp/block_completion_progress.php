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

$string['completed_colour'] = '#73A839';
$string['completed_colour_descr'] = 'HTML رمز اللون للعناصر التي تم إكمالها';
$string['completed_colour_title'] = 'لون مكتمل';
$string['completion_not_enabled'] = 'لم يتم تمكين تتبع الإكمال على هذا الموقع.';
$string['completion_not_enabled_course'] = 'لم يتم تمكين تتبع الإكمال في هذه الدورة.';
$string['completion_progress:addinstance'] = 'إضافة كتلة “تقدم الإكمال” جديدة';
$string['completion_progress:myaddinstance'] = 'إضافة كتلة تقدم الإكمال إلى صفحتي الرئيسية';
$string['completion_progress:overview'] = 'عرض لمحة عامة عن التقدم المحرز في إتمام الدراسة لجميع الطلاب';
$string['completion_progress:showbar'] = 'إظهار الشريط في كتلة تقدم الإكمال';
$string['config_activitiesincluded'] = 'الأنشطة المشمولة';
$string['config_activitycompletion'] = 'جميع الأنشطة مع مجموعة الإنجاز';
$string['config_default_title'] = 'تقدم الإنجاز';
$string['config_group'] = 'مرئية فقط للمجموعات';
$string['config_header_monitored'] = 'تم رصده';
$string['config_icons'] = 'استخدام الرموز في شريط';
$string['config_longbars'] = 'كيفية تقديم أشرطة طويلة';
$string['config_orderby'] = 'شريط الطلب بواسطة';
$string['config_orderby_course_order'] = 'طلب في الدورة';
$string['config_orderby_due_time'] = 'الوقت باستخدام التاريخ “{$a}”';
$string['config_percentage'] = 'إظهار النسبة المئوية للطلاب';
$string['config_scroll'] = 'قم بالتمرير';
$string['config_selectactivities'] = 'اختر الأنشطة';
$string['config_selectedactivities'] = 'أنشطة مختارة';
$string['config_squeeze'] = 'عصر';
$string['config_title'] = 'عنوان بديل';
$string['config_wrap'] = 'لف';
$string['coursenametoshow'] = 'اسم الدورة لتظهر على لوحة التحكم';
$string['defaultlongbars'] = 'العرض التقديمي الافتراضي للأشرطة الطويلة';
$string['fullname'] = 'اسم الدورة الكاملة';
$string['futureNotCompleted_colour'] = '#025187';
$string['futureNotCompleted_colour_descr'] = 'HTML رمز اللون للعناصر المستقبلية التي لم تكتمل بعد';
$string['futureNotCompleted_colour_title'] = 'لون غير مكتمل في المستقبل';
$string['how_activitiesincluded_works'] = 'كيف يعمل تضمين الأنشطة';
$string['how_activitiesincluded_works_help'] = '<p>بشكل افتراضي ، يتم تضمين كافة الأنشطة مع ضبط إعدادات إكمال النشاط في الشريط. </p><p>يمكنك أيضًا تحديد الأنشطة المراد تضمينها يدويًا. </p>';
$string['how_group_works'] = 'كيف تعمل المجموعة المرئية';
$string['how_group_works_help'] = '<p>تحديد مجموعة سيحد عرض هذه الكتلة لتلك المجموعة فقط.</p>';
$string['how_longbars_works'] = 'كم من الوقت يتم تقديم أشرطة';
$string['how_longbars_works_help'] = '<p>عندما تتجاوز القضبان طول مجموعة ، كيف يمكن تقديمها بإحدى الطرق التالية. </p><ul><li>ضغط في شريط أفقي واحد</li><li>التمرير جانبية لإظهار شرائح شريط تفيض التفاف لإظهار جميع شرائح</li><li>شريط على خطوط متعددة</li></ul><p>لاحظ أنه عندما يتم لف شريط ، لن يتم عرض مؤشر NOW. </p>';
$string['how_ordering_works'] = 'كيف يعمل الطلب';
$string['how_ordering_works_help'] = '<p>هناك طريقتان لترتيب الأنشطة في كتلة تقدم الإكمال. </p><ul><li><em>الوقت باستخدام تاريخ “توقع الإكمال على”</em> (افتراضي)<br />يتم استخدام تواريخ الإكمال المتوقعة للأنشطة/الموارد لطلب الشريط. عندما يكون للأنشطة/الموارد don\'t تاريخ الانتهاء المتوقع ، يتم استخدام الطلب في الدورة بدلا من ذلك. عند استخدام هذا الخيار ، يظهر مؤشر NOW. </li><li><em>الطلب في الدورة</em>يتم عرض<br />الأنشطة/الموارد بنفس الترتيب كما هي على صفحة الدورة. عند استخدام هذا الخيار ، يتم تجاهل تواريخ الإكمال المتوقعة. عند استخدام هذا الخيار ، لا يظهر مؤشر NOW. </li></ul>';
$string['how_selectactivities_works'] = 'كيف يعمل تضمين الأنشطة';
$string['how_selectactivities_works_help'] = '<p>لتحديد الأنشطة المراد تضمينها يدويًا في الشريط ، تأكد من تعيين “الأنشطة المضمنة” على “الأنشطة المحددة”. </p><p>يمكن فقط تضمين الأنشطة التي تم ضبط إعدادات إكمال النشاط. </p><p>اضغط باستمرار على مفتاح CTRL لتحديد أنشطة متعددة. </p>';
$string['lastonline'] = 'الأخير في المسار';
$string['mouse_over_prompt'] = 'الماوس فوق أو شريط اللمس للحصول على معلومات.';
$string['no_activities_config_message'] = 'لا توجد أنشطة أو موارد مع مجموعة إكمال النشاط أو لم يتم اختيار أي أنشطة أو موارد. تعيين إكمال النشاط على الأنشطة والموارد ثم تكوين هذه الكتلة.';
$string['no_activities_message'] = 'لا توجد أنشطة أو موارد قيد المراقبة. استخدم التهيئة لإعداد المراقبة.';
$string['no_blocks'] = 'لا يتم إعداد كتل تقدم الإكمال لدوراتك.';
$string['no_courses'] = 'أنت غير مسجل في أي مقرر ، ولن يتم عرض سوى أشرطة من الدورات الدراسية المسجلة.';
$string['not_all_expected_set'] = 'ليس كل الأنشطة التي أنجزت لها تاريخ محدد “{$a}”.';
$string['notCompleted_colour'] = '#C71C22';
$string['notCompleted_colour_descr'] = 'رمز لون HTML للعناصر الحالية التي لم تكتمل بعد';
$string['notCompleted_colour_title'] = 'لون غير مكتمل';
$string['no_visible_activities_message'] = 'ولا يوجد في الوقت الراهن أي من الأنشطة التي تم رصدها.';
$string['now_indicator'] = 'الآن';
$string['overview'] = 'نظرة عامة على الطلاب';
$string['pluginname'] = 'تقدم الإنجاز';
$string['privacy:metadata'] = 'تعرض كتلة تقدم الإكمال بيانات الإكمال الموجودة فقط.';
$string['progress'] = 'تقدم';
$string['progressbar'] = 'تقدم الإنجاز';
$string['shortname'] = 'اسم الدورة القصيرة';
$string['showallinfo'] = 'عرض جميع المعلومات';
$string['showinactive'] = 'عرض الطلاب غير النشطين في نظرة عامة';
$string['submitted'] = 'تم تقديمه';
$string['submittednotcomplete_colour'] = '#FFCC00';
$string['submittednotcomplete_colour_descr'] = 'رمز لون HTML للعناصر التي تم تقديمها ، ولكنها لم تكتمل بعد';
$string['submittednotcomplete_colour_title'] = 'تم تقديمه ولكن ليس لونه كاملاً';
$string['time_expected'] = 'متوقع';
$string['why_set_the_title'] = 'لماذا قد ترغب في تعيين عنوان مثيل الكتلة ؟';
$string['why_set_the_title_help'] = '<p>يمكن أن يكون هناك مثيلات متعددة من كتلة تقدم الإكمال. يمكنك استخدام كتل تقدم الإكمال المختلفة لمراقبة مجموعات مختلفة من الأنشطة أو الموارد. على سبيل المثال ، يمكنك تتبع التقدم في المهام في كتلة واحدة ومسابقات في أخرى. لهذا السبب يمكنك تجاوز العنوان الافتراضي وتعيين عنوان كتلة أكثر ملاءمة لكل مثيل. </p>';
$string['why_show_precentage'] = 'لماذا تظهر نسبة التقدم للطلاب ؟';
$string['why_show_precentage_help'] = '<p>ومن الممكن إظهار نسبة مئوية إجمالية من التقدم للطلاب. وي@@</p><p>حسب هذا العدد على أنه عدد الأنشطة المنجزة مقسوما على العدد الإجمالي للأنشطة في شريط. </p><p>تظهر نسبة التقدم حتى يقوم الطالب بتلويح فوق عنصر في الشريط. </p>';
$string['why_use_icons'] = 'لماذا قد ترغب في استخدام الرموز ؟';
$string['why_use_icons_help'] = '<p>قد ترغب في إضافة الرموز القراد والتقاطع في تقدم الإكمال لجعل هذه الكتلة أكثر سهولة بصريا للطلاب الذين لديهم عمى الألوان. </p><p>قد يجعل معنى الكتلة أكثر وضوحًا إذا كنت تعتقد أن الألوان ليست بديهية ، سواء لأسباب ثقافية أو شخصية. </p>';
$string['wrapafter'] = 'عند التفاف ، الحد من الصفوف إلى';
