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

$string['add_assignmentcapa_cli_capxcreated'] = 'القدرة على إنشاء {$a}';
$string['add_assignmentcapa_cli_choose_plugin'] = 'اختيار البرنامج المساعد الذي القدرة إضافة مثيل جديد في حين أن يتم إنشاؤها:';
$string['add_assignment_capa_cli_help'] = 'إضافة القدرة على اتخاذ التحكم في الرؤية المسؤول من ردود الفعل أو تعيين الإضافات على سياقات الاستخدام: \\ $sudo -u www-data /usr/bin/php المشرف/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php خيارات add_assignment_capa: -h ، - مساعدة طباعة هذه المساعدة';
$string['add_assignmentcapa_cli_mustbeint'] = 'يجب أن تكون القيمة المدخلة هي int';
$string['add_assignmentcapa_cli_noassignplugin'] = 'لا توجد مكونات إضافية للمهمة';
$string['allow_assign_cli_allowed'] = 'تعيين الدور المسموح به';
$string['allow_assign_cli_disallowed'] = 'تعيين دور غير مسموح به';
$string['allow_assign_cli_help'] = 'السماح بتعيين دور الهدف لاستخدام دور: \\ $sudo -u www-data /usr/bin/php المشرف/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php allow_assign دور الهدف خيارات: -h ، - مساعدة طباعة هذه المساعدة';
$string['allow_assign_cli_rolexnotexists'] = 'الدور {$a} غير موجود';
$string['apply_defaults_settings_to_all_plugins_cli_help'] = 'تطبيق إعدادات البرنامج المساعد الافتراضية لإعدادات البرنامج المساعد غير محددة مثل upgradesettings.php الاستخدام: \\ $sudo -u www-data /usr/bin/php المشرف/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php apply_defaults_settings_to_all_plugins خيارات: -ح ، - مساعدة طباعة هذه المساعدة';
$string['apply_defaults_settings_to_plugin_cli_notimplementedtype'] = 'نوع البرنامج المساعد {$a} لم تنفذ';
$string['apply_defaults_settings_to_plugin_cli_pluginnotexists'] = 'البرنامج المساعد من نوع {$a->type} مع اسم {$a->name} غير موجود';
$string['apply_defaults_settings_to_plugin_cli_settingset'] = 'البرنامج المساعد {$a->plugin} مفتاح {$a->key} قيمة مجموعة!';
$string['badnumberarguments'] = 'عدد غير صالح من الوسيطات';
$string['badstoreinstancename_set_cache_cli'] = 'تعيين اسم مثيل مخزن غير صالح {$a}: غير موجود أو غير قابل للاستخدام لوضع ذاكرة التخزين المؤقت هذا';
$string['capabilitynotexists_set_capability_cli'] = 'القدرة $a غير موجود';
$string['clifailed_add_assignment_capa_cli'] = 'فشل إمكانية إضافة مهمة';
$string['clifailed_allow_assign_cli'] = 'فشل السماح بتعيين دور';
$string['clifailed_apply_defaults_settings_to_all_plugins_cli'] = 'فشل تطبيق إعدادات المكون الإضافي الافتراضية';
$string['clifailed_cmdlinecli'] = 'خطأ في أداة مودل سطر الأوامر';
$string['clifailed_create_role_cli'] = 'فشل تعيين مستوى سياق الدور';
$string['clifailed_create_user_cli'] = 'فشل إنشاء مستخدم';
$string['clifailed_delete_js_cache_cli'] = 'فشل حذف ذاكرة التخزين المؤقت js';
$string['clifailed_delete_plugin_cli'] = 'فشل حذف المكون الإضافي';
$string['clifailed_delete_theme_cache_cli'] = 'فشل حذف ذاكرة التخزين المؤقت للموضوع';
$string['clifailed_hard_delete_js_cache_cli'] = 'فشل القرص الصلب حذف جس ذاكرة التخزين المؤقت';
$string['clifailed_hard_delete_theme_cache_cli'] = 'فشل الحذف الثابت لذاكرة التخزين المؤقت للموضوع';
$string['clifailed_hideshow_plugin_cli'] = 'إخفاء/إظهار المساعد فشل';
$string['clifailed_passwordaltmain_generator_cli'] = 'فشل جيل باسووردالتمين';
$string['clifailed_remove_assignment_capa_cli'] = 'فشلت مهمة الجدولة';
$string['clifailed_role_assign_cli'] = 'فشل تعيين دور للمستخدم';
$string['clifailed_set_cache_cli'] = 'فشل تعيين تعيين ذاكرة التخزين المؤقت';
$string['clifailed_set_capability_cli'] = 'فشل تعيين القدرة';
$string['clifailed_set_config_cli'] = 'فشل تعيين التكوين';
$string['clisuccessfull_add_assignment_capa_cli'] = 'إضافة القدرة على إنجاز المهمة بنجاح';
$string['clisuccessfull_allow_assign_cli'] = 'السماح بنجاح تعيين دور';
$string['clisuccessfull_apply_defaults_settings_to_all_plugins_cli'] = 'تطبيق إعدادات البرنامج المساعد الافتراضية بنجاح';
$string['clisuccessfull_create_role_cli'] = 'إنشاء دور ناجح';
$string['clisuccessfull_create_user_cli'] = 'إنشاء مستخدم بنجاح';
$string['clisuccessfull_delete_js_cache_cli'] = 'حذف ذاكرة التخزين المؤقت شبيبة sucessfull';
$string['clisuccessfull_delete_plugin_cli'] = 'بلوجين حذف بنجاح';
$string['clisuccessfull_delete_theme_cache_cli'] = 'تم حذف ذاكرة التخزين المؤقت للموضوع بنجاح';
$string['clisuccessfull_hard_delete_js_cache_cli'] = 'من الصعب حذف ذاكرة التخزين المؤقت شبيبة sucessfull';
$string['clisuccessfull_hard_delete_theme_cache_cli'] = 'ذاكرة التخزين المؤقت الموضوع بالكاد حذف بنجاح';
$string['clisuccessfull_hideshow_plugin_cli'] = 'إخفاء/إظهار المساعد المضي قدما بنجاح';
$string['clisuccessfull_passwordaltmain_generator_cli'] = 'باسووردالتمين ولدت بنجاح';
$string['clisuccessfull_remove_assignment_capa_cli'] = 'إزالة القدرة على المهمة تم إكمالها بنجاح';
$string['clisuccessfull_role_assign_cli'] = 'تعيين دور بنجاح للمستخدم';
$string['clisuccessfull_role_set_context_level_cli'] = 'مستوى سياق الدور الذي تم تعيينه بنجاح';
$string['clisuccessfull_schedule_task_cli'] = 'إكمال جدولة المهمة بنجاح';
$string['clisuccessfull_set_cache_cli'] = 'مجموعة تعيين ذاكرة التخزين المؤقت';
$string['clisuccessfull_set_capability_cli'] = 'مجموعة القدرات';
$string['clisuccessfull_set_config_cli'] = 'مجموعة التكوين';
$string['clititle_'] = 'عنوان cli';
$string['clititle_add_assignment_capa_cli'] = 'إضافة إمكانية التعيين';
$string['clititle_allow_assign_cli'] = 'السماح بتعيين دور';
$string['clititle_apply_defaults_settings_to_all_plugins_cli'] = 'تطبيق إعدادات البرنامج المساعد الافتراضية';
$string['clititle_cmdlinecli'] = 'أداة مودل سطر الأوامر';
$string['clititle_create_role_cli'] = 'إنشاء دور';
$string['clititle_create_user_cli'] = 'إنشاء مستخدم';
$string['clititle_delete_js_cache_cli'] = 'حذف ذاكرة التخزين المؤقت js';
$string['clititle_delete_plugin_cli'] = 'حذف البرنامج المساعد';
$string['clititle_delete_theme_cache_cli'] = 'حذف ذاكرة التخزين المؤقت للموضوع';
$string['clititle_hard_delete_js_cache_cli'] = 'القرص الصلب حذف شبيبة ذاكرة التخزين المؤقت';
$string['clititle_hard_delete_theme_cache_cli'] = 'ذاكرة التخزين المؤقت للموضوع حذف الثابت';
$string['clititle_hideshow_plugin_cli'] = 'إخفاء/إظهار البرنامج المساعد';
$string['clititle_passwordaltmain_generator_cli'] = 'مولد باسووردالتم الرئيسي';
$string['clititle_remove_assignment_capa_cli'] = 'إزالة إمكانية التعيين';
$string['clititle_role_assign_cli'] = 'تعيين دور للمستخدم';
$string['clititle_role_set_context_level_cli'] = 'تعيين مستوى سياق الدور';
$string['clititle_schedule_task_cli'] = 'أداة جدولة المهام';
$string['clititle_set_cache_cli'] = 'تعيين تعيين ذاكرة التخزين المؤقت لتعريف ذاكرة التخزين المؤقت';
$string['clititle_set_capability_cli'] = 'القدرة على ضبط';
$string['clititle_set_config_cli'] = 'أداة إعداد التكوين';
$string['cmdlinecli_help'] = 'أداة سطر الأوامر لإطلاق الأوامر مودل: الاستخدام: \\ $sudo -u www-data /usr/bin/php admin/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php [حجة] الوسيطة (اختياري): اسم أمر لتنفيذ (المذكورة أدناه) {$a} خيارات: -h ، - مساعدة طباعة هذه المساعدة';
$string['create_role_cli_createrolexid'] = 'الدور الذي تم إنشاؤه باستخدام معرف {$a}';
$string['create_role_cli_help'] = 'إنشاء دور مع استخدام الاسم القصير معين: \\ $sudo -u www-data /usr/bin/php admin/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php create_role الاسم القصير حيث يجب أن يكون الاسم القصير خيارات فريدة من نوعها: -h ، — مساعدة في طباعة هذه المساعدة -n ، — اسم الدور اسم -d ، — وصف -d ، — وصف -a ، — النموذج الأصلي';
$string['create_role_cli_rolexexists'] = 'الدور {$a} موجود بالفعل';
$string['create_user_cli_createuserxid'] = 'المستخدم الذي تم إنشاؤه باستخدام معرف {$a}';
$string['create_user_cli_help'] = 'إنشاء مستخدم مع استخدام اسم المستخدم المعطى: \\ $sudo -u www-data /usr/bin/php admin/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php اسم المستخدم إنشاء_user حيث يجب أن يكون اسم المستخدم خيارات فريدة: -h ، - مساعدة طباعة هذه التعليمات -a ، - طريقة المصادقة المصادقة (الافتراضي فارغة) -p ، - كلمة المرور إذا لزم الأمر ، - البريد الإلكتروني (الافتراضي فارغ) -c ، - مدينة المدينة (الافتراضي فارغ) -C ، - بلد البلد (الافتراضي فارغ) -f ، - الاسم الأول الأول -l ، - اسم العائلة الأخير -i ، - رقم معرف رقم (الافتراضي فارغ) -d ، - هضم maildigest (الافتراضي 0)';
$string['create_user_cli_userxexists'] = 'المستخدم {$a} موجود بالفعل';
$string['definitionmappingsrequired_set_cache_cli'] = 'مطلوب تعريف والثدييات';
$string['delete_js_cache_cli_help'] = 'حذف شبيبة ذاكرة التخزين المؤقت الاستخدام: \\ $سودو -u وو-داتات/أسر/بن/فب أدمين/كلي/أدمول/كمدلينتوولس/كلي/cmdline_manager .php delete_js_cache الخيارات: -ح ، — مساعدة طباعة هذه المساعدة';
$string['delete_plugin_cli_badtype'] = 'نوع البرنامج المساعد سيئة';
$string['delete_plugin_cli_cantremovexplugin'] = 'can\'t إزالة الإضافات {$a}';
$string['delete_plugin_cli_help'] = 'حذف استخدام البرنامج المساعد: \\ $sudo -u www-data /usr/bin/php المشرف/cli/admin/أدة/cmdlinetools/cli/cmdline_manager .php delete_plugin plugintype plugintype pluginname حيث: plugintype هو وزارة الدفاع ، كتلة ، qtype ، qtype ، قيد ، مرشح ، محرر ، المصادقة ، ترخيص ، مستودع ، كورسيفورمات ، أوريفورمات ، أوريفورمات ، أوسيفورمات ، أوسيفورمات ، أوريسيفورمات ، أوسيفورمات ، أوسيفورمات ، أوسيفورمات ، أو pluginname هو اسم البرنامج المساعد (اسم الدليل المساعد) خيارات: -h ، — مساعدة طباعة هذه المساعدة';
$string['delete_plugin_cli_notyetimplemented'] = 'لم تنفذ بعد بسبب الأثر الصعب';
$string['delete_plugin_cli_undeletableplugintype'] = '{$a->type} {$a->name}';
$string['delete_plugin_cli_undeletablerequiredplugintype'] = '{$a->type} {$a->name} 2 حذف لأن من المطلوب';
$string['delete_plugin_cli_unreconizedplugintype'] = 'غير معترف بها {$a->type} {$a->name}';
$string['delete_theme_cache_cli_help'] = 'حذف موضوع ذاكرة التخزين المؤقت الاستخدام: \\ $sudo -u www-data /usr/bin/php المشرف/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php delete_theme_cache خيارات: -ح ، — مساعدة طباعة هذه المساعدة';
$string['hard_delete_js_cache_cli_help'] = 'بالكاد حذف شبيبة ذاكرة التخزين المؤقت الاستخدام: \\ $سودو -u www-data /usr/bin/php المشرف/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php hard_delete_cache الخيارات: -h ، — مساعدة طباعة هذه المساعدة';
$string['hard_delete_theme_cache_cli_help'] = 'بالكاد حذف خيارات ذاكرة التخزين المؤقت موضوع: -h ، — مساعدة طباعة هذه المساعدة';
$string['hideshow_plugin_cli_authpluginnotexists'] = 'البرنامج المساعد {$a->type} {$a->name} غير موجود';
$string['hideshow_plugin_cli_badplugintype'] = 'نوع البرنامج المساعد سيئة';
$string['hideshow_plugin_cli_courseformatcantenabledisable'] = 'can\'t تمكين/تعطيل تنسيق الدورة';
$string['hideshow_plugin_cli_courseformatnotexists'] = 'تنسيق الدورة {$a} غير موجود';
$string['hideshow_plugin_cli_editorpluginnotexists'] = 'محرر {$a} غير موجود';
$string['hideshow_plugin_cli_enrolmethodnotexists'] = 'طريقة التسجيل {$a} غير موجود';
$string['hideshow_plugin_cli_filterpluginnotexists'] = 'فلتر {$a} غير موجود';
$string['hideshow_plugin_cli_help'] = 'إخفاء تظهر استخدام البرنامج المساعد: \\ $sudo -u www-data /usr/bin/php المشرف/cli/admin/أدة/cmdlinetools/cli/cmdline_manager .php hideshow_plugin plugintype pluginname hideshow حيث: plugintype هو وزارة الدفاع ، كتلة ، qtype ، qالسلوك ، تسجيل ، محرر ، المصادقة ، ترخيص ، مستودع ، كورسيفورمات إرسال ردود الفعل أو تعيين pluginname هو اسم البرنامج المساعد (اسم الدليل المساعد) hideshow هو قيمة int 0 لخطأ أو إيقاف (مرشح المساعد) ، 1 لصحيح أو على (مرشح المساعد) ، -9999 للمعاقين (مرشح المساعد) خيارات: -ح ، - مساعدة طباعة هذه المساعدة';
$string['hideshow_plugin_cli_licensecantenabledisable'] = 'can\'t تمكين/تعطيل الترخيص {$a}';
$string['hideshow_plugin_cli_licensepluginnotexists'] = 'محرر {$a} غير موجود';
$string['hideshow_plugin_cli_parametervalues'] = 'ممكن إظهار/إخفاء القيم هي {$a}';
$string['hideshow_plugin_cli_pluginnotexists'] = '{$a->type} {$a->name} غير موجود';
$string['hideshow_plugin_cli_qbehaviourcantenabledisable'] = 'can\'t تمكين/تعطيل كوكولوك {$a}';
$string['hideshow_plugin_cli_qbehaviournotexits'] = 'qالسلوك {$a} غير موجود';
$string['hideshow_plugin_cli_qtypenotexits'] = 'qtype {$a} غير موجود';
$string['hideshow_plugin_cli_repositorynotimplemented'] = 'لم يتم تنفيذه بسبب طلب نموذج إعداد المستودع';
$string['manager_notexistingfilename'] = 'اسم الملف غير موجود {$a}';
$string['namevaluerequired_set_config_cli'] = 'يجب عليك إدخال إما — اسم وآخرون — معلمات القيمة';
$string['notexistingdefinition_set_cache_cli'] = 'لا يوجد تعريف ذاكرة التخزين المؤقت {$a}';
$string['passwordaltmain_generator_cli_help'] = 'إنشاء مفتاح passwordaltmain ل config.php \\ $CFG- > استخدام passwordsaltmain: \\ $sudo -u www-data /usr/bin/php المشرف/cli/tool/cmdlinetools/cli/cmdline_manager .php passwordaltmain_generator خيارات: -h ، — مساعدة طباعة هذه المساعدة';
$string['permissionvalues_set_capability_cli'] = 'يجب أن يكون الإذن int كما يلي {$CAP_INHERIT}, {$CAP_ALLOW}, {$CAP_PREVENT}, {$CAP_PROHIBIT}';
$string['pluginname'] = 'مدير سطر الأوامر';
$string['remove_assignmentcapa_cli_cannotunassignrolex'] = 'لا يمكن إلغاء تعيين القدرة على الدور {$a}';
$string['remove_assignmentcapa_cli_capaxnotremoved'] = 'القدرة $كاباسبليست {$a} لم تتم إزالتها';
$string['remove_assignmentcapa_cli_capxremoved'] = 'إزالة القدرة {$a}';
$string['remove_assignmentcapa_cli_choose_plugin'] = 'اختيار البرنامج المساعد الذي القدرة إضافة مثيل جديد في حين أن تتم إزالتها:';
$string['remove_assignment_capa_cli_help'] = 'إزالة القدرة على اتخاذ التحكم في الرؤية المسؤول من ردود الفعل أو تعيين الإضافات على سياقات الاستخدام: \\ $sudo -u www-data /usr/bin/php admin/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php إزالة_assignment_capa الخيارات: -h ، — مساعدة طباعة هذه المساعدة';
$string['remove_assignmentcapa_cli_mustbeint'] = 'يجب أن تكون القيمة المدخلة هي int';
$string['remove_assignmentcapa_cli_noassignplugin'] = 'لا توجد مكونات إضافية للمهمة';
$string['role_assign_cli_contextxnotexists'] = 'السياق {$a} غير موجود';
$string['role_assign_cli_help'] = 'تعيين دور معين لمستخدم معين في استخدام معرف سياق معين: \\ $sudo -u www-data /usr/bin/php admin/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php role_assign اسم المستخدم اسم قصير contextid حيث اسم المستخدم: اسم المستخدم اسم المستخدم اسم المستخدم: اسم المستخدم القصير: دور اسم قصير contextid: خيارات معرف السياق: -h ، - مساعدة الطباعة هذه المساعدة';
$string['role_assign_cli_rolexnotexists'] = 'الدور {$a} غير موجود';
$string['role_assign_cli_userxnotexists'] = 'المستخدم {$a} غير موجود';
$string['role_set_context_level_cli_help'] = 'تعيين مستوى السياق دور الاستخدام: \\ $sudo -u www-data /usr/bin/php المشرف/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php set_role_context_level اسم قصير السياق حيث: يجب أن يكون اسم قصير السياق فريدة من نوعها يجب أن تكون قائمة إنت مفصولة ، القيم CONTEXT_COURSE (50) ، CONTEXT_COURSE القطاع (40) ، CONTEXT_SYSTEM (10) ، CONTEXT_BLOCK (80) ، CONTEXT_MODULE (70) ، CONTEXT_USER (30) الخيارات: -h ، — مساعدة في طباعة هذه التعليمات';
$string['role_set_context_level_cli_rolexnotexists'] = 'الدور {$a} موجود بالفعل';
$string['schedule_task_cli_badtaskname'] = 'المهمة {$a} غير موجودة';
$string['schedule_task_cli_help'] = 'مهمة جدولة تمكين لتعيين المعلمات لمزاج معين المقرر استخدام المهمة: \\ $sudo -u www-data /usr/bin/php المشرف/cli/admin/أدة/cmdlinetools/cli/cmdline_manager .php schedule_task taskname [خيارات] taskname مكتوب على النحو التالي: \\ المساعد \\ المهمة ~ taskname ~ auth_cas \\ المهمة \\ sync_task خيارات: -h, — مساعدة طباعة هذه المساعدة -M, — دقيقة * كل دقيقة (القيمة الافتراضية) * / 5 كل 5 دقائق 2-10 كل دقيقة بين 2 و 10 الماضي ساعة (شاملة) 2,6,9 2 6 و 9 دقائق الماضية ساعة -H, — ساعة * كل ساعة (القيمة الافتراضية) * / 2 كل 2 ساعة 2-10 كل ساعة من 2am حتى 10am ( شامل) 2,6,9 2am, 6am و 9am -d, - يوم * كل يوم (القيمة الافتراضية) * / 2 كل يوم 2 1 أول من كل شهر 1,15 الأول والخامس عشر من كل شهر -m, — شهر * كل شهر (القيمة الافتراضية) * / 2 كل شهر الثاني 1 كل يناير 1,5 كل شهر ومايو -ث, — dayofweek * كل يوم (القيمة الافتراضية) 0 كل يوم أحد 6 كل سبت 1,5 كل يوم اثنين وجمعة -x, — تعطيل 0 لم يتم تعطيل (القيمة الافتراضية), 1 تعطيل -r, — restoretodefaults 0 لا استعادة إلى الافتراضي (القيمة الافتراضية), 1 استعادة إلى الافتراضي خيارات أخرى لن تأخذ بعين الاعتبار';
$string['schedule_task_cli_tasklist'] = 'اسم المهام المتاحة هي: {$a}';
$string['set_cache_cli_help'] = 'تعيين تعيينات ذاكرة التخزين المؤقت إلى تعريف ذاكرة التخزين المؤقت معين الاستخدام: \\ $sudo -u www-data /usr/bin/php admin/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php تعيين تعيين تعريف cache حيث: تعريف: تعريف ذاكرة التخزين المؤقت تحتوي على مكون ومنطقة مفصولة /. على سبيل المثال الأساسية/userselections تعيينات: أسماء المتاجر تعيين المثيل مفصولة ، وأمر على سبيل المثال default_application ، خيارات my_memcache_instance: -h ، - مساعدة في طباعة هذه المساعدة';
$string['set_capability_cli_help'] = 'تعيين القدرة على دور في سياق معين الاستخدام: \\ $sudo -u www-data /usr/bin/php admin/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php set_capabiliy.php القدرة على إذن السياق حيث: القدرة هي إذن القدرة على المزاجية الحالية هو إذن القدرة كما قيمة إنت {$كاب _INHERIT}, {$CAP_ALLOW}, {$CAP_PREVENT}, {$CAP_PROHIBIT} السياق هو قيمة لتطبيق هذا الدور القدرة دور اسم قصير لتطبيق هذه القدرة خيارات: -h, — مساعدة طباعة هذه المساعدة';
$string['set_config_cli_help'] = 'تعيين التكوين فار الاستخدام: \\ $sudo -u www-data /usr/bin/php المشرف/cli/admin/tool/cmdlinetools/cli/cmdline_manager .php set_config [خيارات] خيارات: -h ، — مساعدة في طباعة هذه المساعدة -n ، — name = config_name اسم التكوين إذا لم يكن وضع موجه كما config_param_name إذا المعلمة التكوين العامة أو plugintype الاسم / config_param_name إذا كان اسم المعلمة المساعد -v ، - value = قيمة التكوين config_value إذا لم يكن هناك وضع موجه -c ، - تحقق مما إذا كان اسم التكوين موجودًا';
$string['settingsnamenotexists_set_config_cli'] = 'إعداد الاسم {$a} غير موجود';
$string['toofewargs'] = 'إلى عدد قليل من الحجج';
