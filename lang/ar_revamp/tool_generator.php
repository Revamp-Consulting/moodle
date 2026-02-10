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

$string['bigfile'] = 'ملف كبير {$a}';
$string['courseexplanation'] = 'تقوم هذه الأداة بإنشاء دورات اختبار قياسية تتضمن العديد من الأقسام والأنشطة والملفات. ويهدف هذا إلى توفير مقياس موحد للتحقق من موثوقية وأداء مختلف مكونات النظام (مثل النسخ الاحتياطي والاستعادة). هذا الاختبار مهم لأنه كان هناك العديد من الحالات في السابق حيث تواجه حالات استخدام الحياة الحقيقية (على سبيل المثال دورة مع 1000 نشاط) ، لا يعمل النظام. الدورات التي تم إنشاؤها باستخدام هذه الميزة يمكن أن تشغل كمية كبيرة من قاعدة البيانات ومساحة نظام الملفات (عشرات غيغابايت). ستحتاج إلى حذف الدورات الدراسية (وانتظر العديد من عمليات التنظيف) لتحرير هذه المساحة مرة أخرى. * * لا تستخدم هذه الميزة على نظام مباشر * *. استخدم فقط على خادم مطور البرامج. (لتجنب الاستخدام العرضي ، يتم تعطيل هذه الميزة إلا إذا قمت بتحديد مستوى تصحيح أخطاء المطور أيضًا.)';
$string['coursesize_0'] = 'XS (~ 10 كيلوبايت ؛ إنشاء في ~ 1 ثانية)';
$string['coursesize_1'] = 'S (~ 10 ميغابايت ؛ إنشاء في ~ 30 ثانية)';
$string['coursesize_2'] = 'M (~ 100MB ؛ إنشاء في ~ 2 دقيقة)';
$string['coursesize_3'] = 'L (~ 1GB ؛ إنشاء في ~ 30 دقيقة)';
$string['coursesize_4'] = 'XL (~ 10 غيغابايت ؛ إنشاء في ~ 2 ساعة)';
$string['coursesize_5'] = 'XXL (~ 20 غيغابايت ؛ إنشاء في ~ 4 ساعات)';
$string['coursewithoutusers'] = 'الدورة المختارة لا تحتوي على مستخدمين';
$string['createcourse'] = 'إنشاء دورة دراسية';
$string['createtestplan'] = 'إنشاء خطة اختبار';
$string['creating'] = 'إنشاء دورة دراسية';
$string['done'] = '({$a}s)';
$string['downloadtestplan'] = 'تحميل خطة الاختبار';
$string['downloadusersfile'] = 'تنزيل ملف المستخدمين';
$string['error_nocourses'] = 'لا توجد دورات لإنشاء خطة الاختبار';
$string['error_noforumdiscussions'] = 'الدورة المختارة لا تحتوي على مناقشات المنتدى';
$string['error_noforuminstances'] = 'لا تحتوي الدورة المحددة على مثيلات وحدة المنتدى';
$string['error_noforumreplies'] = 'لا تحتوي الدورة المختارة على ردود المنتدى';
$string['error_nonexistingcourse'] = 'الدورة المحددة غير موجودة';
$string['error_nopageinstances'] = 'لا تحتوي الدورة المحددة على مثيلات وحدة الصفحة';
$string['error_notdebugging'] = 'غير متوفر على هذا الملقم لأنه لم يتم تعيين التصحيح على المطور';
$string['error_nouserspassword'] = 'تحتاج إلى تعيين $CFG- > tool_generator_users_password في config.php لتوليد خطة الاختبار';
$string['fullname'] = 'دورة الاختبار: {$a->size}';
$string['maketestcourse'] = 'جعل دورة الاختبار';
$string['maketestplan'] = 'جعل خطة اختبار جميتر';
$string['notenoughusers'] = 'الدورة المختارة لا تحتوي على عدد كاف من المستخدمين';
$string['pluginname'] = 'مولد بيانات التنمية';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لمولد بيانات التطوير بتخزين أي بيانات شخصية.';
$string['progress_checkaccounts'] = 'التحقق من حسابات المستخدمين ({$a})';
$string['progress_coursecompleted'] = 'أُنجزت الدورة ({$a}s)';
$string['progress_createaccounts'] = 'إنشاء حسابات المستخدمين ({$a->from} - {$a->to})';
$string['progress_createassignments'] = 'إنشاء المهام ({$a})';
$string['progress_createbigfiles'] = 'إنشاء ملفات كبيرة ({$a})';
$string['progress_createcourse'] = 'إنشاء دورة {$a}';
$string['progress_createforum'] = 'إنشاء منتدى (وظائف {$a})';
$string['progress_createpages'] = 'إنشاء الصفحات ({$a})';
$string['progress_createsmallfiles'] = 'إنشاء ملفات صغيرة ({$a})';
$string['progress_enrol'] = 'تسجيل المستخدمين في الدورة الدراسية ({$a})';
$string['progress_sitecompleted'] = 'اكتمل الموقع ({$a}s)';
$string['shortsize_0'] = 'XS';
$string['shortsize_1'] = 'S';
$string['shortsize_2'] = 'م';
$string['shortsize_3'] = 'L';
$string['shortsize_4'] = 'XL';
$string['shortsize_5'] = 'XXL';
$string['sitesize_0'] = 'XS (~ 10MB ؛ 3 دورات ، تم إنشاؤها في ~ 30 ثانية)';
$string['sitesize_1'] = 'S (~ 50MB ؛ 8 دورات ، تم إنشاؤها في ~ 2 دقيقة)';
$string['sitesize_2'] = 'M (~ 200MB ؛ 73 دورة ، تم إنشاؤها في ~ 10 دقائق)';
$string['sitesize_3'] = 'L (~ 1\' 5 غيغابايت ؛ 277 دورات ، تم إنشاؤها في ~ 1\' 5 ساعات)';
$string['sitesize_4'] = 'XL (~ 10GB ؛ 1065 دورات ، تم إنشاؤها في ~ 5 ساعات)';
$string['sitesize_5'] = 'XXL (~ 20 جيجابايت ؛ 4177 دورات ، تم إنشاؤها في ~ 10 ساعات)';
$string['size'] = 'حجم الدورة';
$string['smallfiles'] = 'ملفات صغيرة';
$string['targetcourse'] = 'دورة اختبار الهدف';
$string['testplanexplanation'] = 'تقوم هذه الأداة بإنشاء ملف خطة اختبار JMeter جنبا إلى جنب مع ملف بيانات اعتماد المستخدم. تم تصميم خطة الاختبار هذه للعمل جنبا إلى جنب مع {$a} ، مما يجعل من الأسهل لتشغيل خطة الاختبار في بيئة موودل محددة ، وجمع المعلومات حول أشواط ومقارنة النتائج ، لذلك سوف تحتاج إلى تحميل البرنامج واستخدام it\'s test_runner.sh النصي أو اتبع إرشادات التثبيت والاستخدام. تحتاج إلى تعيين كلمة مرور لمستخدمي الدورة في config.php (على سبيل المثال $CFG- > tool_generator_users_password = \'moodleRPHTQ @testthistranslatequote .com ؛). لا توجد قيمة افتراضية لكلمة المرور هذه لمنع الاستخدامات غير المقصودة للأداة. تحتاج إلى استخدام خيار كلمات مرور التحديث في حالة وجود كلمات مرور أخرى لمستخدمي الدورة التدريبية أو تم إنشاؤها بواسطة tool_generator ولكن بدون تعيين قيمة $CFG- > tool_generator_users_password. وهو جزء من tool_generator لذلك يعمل بشكل جيد مع الدورات التي تم إنشاؤها من قبل الدورات ومولدات الموقع ، كما يمكن استخدامه مع أي دورة تحتوي على الأقل: * يكفي من المستخدمين المسجلين (يعتمد على حجم خطة الاختبار الذي قمت باختياره) مع إعادة تعيين كلمة المرور إلى \'moodleRPHTQ @ testthistranslatequote.com * مثال وحدة الصفحة * مثيل وحدة المنتدى مع مناقشة واحدة على الأقل ورد واحد قد ترغب في النظر في سعة الخوادم الخاصة بك عند تشغيل خطط اختبار كبيرة حيث أن المبلغ الذي يتم تحميله بواسطة JMeter يمكن أن يكون كبيرًا بشكل خاص. تم تعديل فترة المنحدر وفقا لعدد من المواضيع (المستخدمين) للحد من هذا النوع من القضايا ولكن الحمل لا يزال ضخما. * * لا تقم بتشغيل خطة الاختبار على نظام مباشر * *. تقوم هذه الميزة فقط بإنشاء الملفات لإطعام JMeter لذا فهي ليست خطيرة في حد ذاتها ، ولكن يجب عليك * * NEVER * * تشغيل خطة الاختبار هذه في موقع الإنتاج.';
$string['testplansize_0'] = 'XS ({$a->users} المستخدمين ، {$a->loops} الحلقات وفترة المنحدر)';
$string['testplansize_1'] = 'S ({$a->users} المستخدمين ، {$a->loops} الحلقات وفترة المنحدر)';
$string['testplansize_2'] = 'M ({$a->users} المستخدمين ، {$a->loops} الحلقات وفترة المنحدر)';
$string['testplansize_3'] = 'L (المستخدمين {$a->users} ، حلقات {$a->loops} وفترة منحدر)';
$string['testplansize_4'] = 'XL ({$a->users} المستخدمين ، {$a->loops} الحلقات وفترة منحدر)';
$string['testplansize_5'] = 'XXL (مستخدمي {$a->users} ، حلقات {$a->loops} وفترة منحدر)';
$string['updateuserspassword'] = 'تحديث كلمة مرور مستخدمي الدورة';
$string['updateuserspassword_help'] = 'يحتاج جميتر إلى تسجيل الدخول كمستخدمين بالطبع ، يمكنك تعيين كلمة مرور المستخدمين باستخدام $CFG- > tool_generator_users_password في config.php ؛ هذا الإعداد بتحديث دورة user\'s كلمة المرور وفقا ل $CFG- > tool_generator_users_password. يمكن أن يكون مفيدا في حال كنت تستخدم دورة لم يتم إنشاؤها بواسطة tool_generator أو $CFG- > لم يتم تعيين tool_generator_users_password عند إنشاء دورات الاختبار.';
