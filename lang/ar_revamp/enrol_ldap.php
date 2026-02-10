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

$string['assignrole'] = 'تعيين دور \' {$أ- > role_shortname} \' للمستخدم و [$أ- > user_username} و [$أ- > course_shortname} \' (معرف {$أ- > بالطبع_id})';
$string['assignrolefailed'] = 'فشل في تعيين الدور \'{$a->role_shortname}\' للمستخدم \'{$a->user_username}\' في المقرر \'{$a->course_shortname}\' (id {$a->course_id})';
$string['autocreate'] = '<p>يمكن إنشاء الدورات تلقائيا إذا كان هناك تسجيل في الدورة التي doesn\'t حتى الآن موجودة في موودل</p><p>إذا كنت تستخدم إنشاء الدورة الدراسية التلقائي ، فمن المستحسن أن تقوم بإزالة القدرات التالية: مودلي/بالطبع: التغيير ، مودلي/بالطبع: changeidnumber ، moodle/بالطبع: changeshortname ، moodle/بالطبع: تغييرالاسم والمزاج/الدورة: التغيير ، من الأدوار ذات الصلة لمنع تعديلات الحقول الأربعة المحددة أعلاه (رقم الهوية ، الاسم القصير ، الاسم الكامل والملخص). </p>';
$string['autocreate_key'] = 'إنشاء تلقائي';
$string['autocreation_settings'] = 'الاعدادت الآليه لأنشاء المقرر دراسي';
$string['autoupdate_settings'] = 'إعدادات التحديث التلقائي للدورة';
$string['autoupdate_settings_desc'] = '<p>حدد الحقول للتحديث عند تشغيل البرنامج النصي للمزامنة (إنرول/لداب /cli/sync .php). </p><p>عند تحديد حقل واحد على الأقل ، سيحدث تحديث. </p>';
$string['bind_dn'] = 'إذا كنت ترغب في استخدام مستخدم ربط للبحث عن المستخدمين ، حدده هنا. سوميتينغ مثل \'cn = لدابوسير ، أوو = العامة ، س = org\'';
$string['bind_dn_key'] = 'ربط اسم المستخدم المميز';
$string['bind_pw'] = 'كلمة مرور لمستخدم مرتبط';
$string['bind_pw_key'] = 'كلمة السر';
$string['bind_settings'] = 'إعدادات الربط';
$string['cannotcreatecourse'] = 'لا يمكن إنشاء مسار: البيانات المطلوبة مفقودة من سجل LDAP!';
$string['cannotupdatecourse'] = 'لا يمكن تحديث الدورة التدريبية: البيانات المطلوبة مفقودة من سجل LDAP! رقم الدورة: \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com';
$string['cannotupdatecourse_duplicateshortname'] = 'لا يمكن تحديث الدورة التدريبية: تكرار الاسم القصير. تخطي الدورة مع الرقم الإلكتروني \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com...';
$string['category'] = 'صنف المقررات المنشأة آلياً';
$string['category_key'] = 'الفئة';
$string['contexts'] = 'سياقات LDAP';
$string['couldnotfinduser'] = 'تعذر العثور على المستخدم \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ، تخطي';
$string['course_fullname'] = 'اختياري: السمة LDAP للحصول على الاسم الكامل من';
$string['course_fullname_key'] = 'الاسم الكامل';
$string['course_fullname_updateonsync'] = 'تحديث الاسم الكامل أثناء البرنامج النصي للمزامنة';
$string['course_fullname_updateonsync_key'] = 'تحديث الاسم الكامل';
$string['course_idnumber'] = 'سمة LDAP للحصول على رقم معرف الدورة من. عادة \'cnRPHTQ @testthistranslatequote .com أو \'uidRPHTQ @testthistranslatequote .com.';
$string['course_idnumber_key'] = 'رقم الهوية';
$string['coursenotexistskip'] = 'بالطبع \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com غير موجود ، وخلق تلقائي تعطيل ، تخطي';
$string['course_search_sub'] = 'عضوية مجموعة البحث من السياقات الفرعية';
$string['course_search_sub_key'] = 'البحث في السياقات الفرعية';
$string['course_settings'] = 'اعدادات التسجيل في مقرر دراسي';
$string['course_shortname'] = 'خيارى: حقل الـ LDAP للحصول على اسم قصير من';
$string['course_shortname_key'] = 'الاسم المختصر';
$string['course_shortname_updateonsync'] = 'تحديث الاسم القصير أثناء البرنامج النصي للمزامنة';
$string['course_shortname_updateonsync_key'] = 'تحديث الاسم القصير';
$string['course_summary'] = 'خيارى: حقل الـ LDAP للحصول على ملخص من';
$string['course_summary_key'] = 'خلاصة';
$string['course_summary_updateonsync'] = 'تحديث الملخص أثناء البرنامج النصي للمزامنة';
$string['course_summary_updateonsync_key'] = 'ملخص التحديث';
$string['courseupdated'] = 'تم تحديث الدورة مع الرقم الإلكتروني \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com بنجاح.';
$string['courseupdateskipped'] = 'بالطبع مع الرقم الإلكتروني \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com لا يتطلب التحديث. تخطي...';
$string['createcourseextid'] = 'إنشاء مستخدم مسجل في دورة غير موجودة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com';
$string['createnotcourseextid'] = 'مستخدم مسجل في دورة غير موجودة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com';
$string['creatingcourse'] = 'إنشاء دورة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com...';
$string['duplicateshortname'] = 'فشل إنشاء الدورة. الاسم القصير المكرر. تخطي الدورة مع الرقم الإلكتروني \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com...';
$string['editlock'] = 'أغلق القيمة';
$string['emptyenrolment'] = 'التسجيل الفارغ للدور \' {$a- > role_shortname} \' في الدورة التدريبية [$a- > course_shortname}';
$string['enrolname'] = 'LDAP';
$string['enroluser'] = 'تسجيل المستخدم \' {$a- > user_username} \' في الدورة التدريبية + $a- > course_shortname} (معرف {$a- > course_id})';
$string['enroluserenable'] = 'تمكين التسجيل للمستخدم \' {$a- > user_username} \' في الدورة التدريبية. {$a- > course_shortname} (معرف {$a- > course_id})';
$string['explodegroupusertypenotsupported'] = 'ldap_explode_group () لا يدعم نوع المستخدم المحدد: {$a}';
$string['extcourseidinvalid'] = 'المعرف الخارجي بالطبع غير صالح!';
$string['extremovedsuspend'] = 'تسجيل معطل للمستخدم \' {$a- > user_username} \' في الدورة التدريبية. {$a- > course_shortname} (معرف {$a- > course_id})';
$string['extremovedsuspendnoroles'] = 'تعطيل التسجيل والأدوار المحذوفة للمستخدم \'{$a->user_username}\' في المقرر \'{$a->course_shortname}\' (id {$a->course_id})';
$string['extremovedunenrol'] = 'Unrol المستخدم \' {$a- > user_username} \' من الدورة التدريبية [$a- > course_shortname} (معرف {$a- > course_id})';
$string['failed'] = 'فشل!';
$string['general_options'] = 'خيارات عامة';
$string['group_memberofattribute'] = 'اسم السمة التي تحدد المجموعات التي ينتمي إليها مستخدم معين أو مجموعة معينة (على سبيل المثال ، memberOf ، groupMembership ، وما إلى ذلك)';
$string['group_memberofattribute_key'] = 'سمة \'Member of\'';
$string['host_url'] = 'حدد مضيف لداب في شكل ورل مثل \'ldap: / / ldap.myorg.com / \' أو: / ldap.myorg.com /';
$string['host_url_key'] = 'عنوان URL للمضيف';
$string['idnumber_attribute'] = 'إذا كانت عضوية المجموعة تحتوي على أسماء مميزة ، حدد نفس السمة التي استخدمتها للمستخدم \'ID Number\' تعيين في إعدادات مصادقة LDAP.';
$string['idnumber_attribute_key'] = 'سمة رقم المعرّف';
$string['ldap_encoding'] = 'حدد الترميز المستخدم من قبل خادم LDAP. على الأرجح utf-8 ، يستخدم MS AD v2 ترميز النظام الأساسي الافتراضي مثل cp1252 ، cp1250 ، إلخ.';
$string['ldap_encoding_key'] = 'ترميز LDAP';
$string['ldap:manage'] = 'إدارة مثيلات تسجيل LDAP';
$string['memberattribute'] = 'سمة عضو LDAP';
$string['memberattribute_isdn'] = 'إذا كانت عضوية المجموعة تحتوي على أسماء مميزة ، فستحتاج إلى تحديدها هنا. إذا كان الأمر كذلك ، تحتاج أيضا إلى تكوين الإعدادات المتبقية في هذا القسم.';
$string['memberattribute_isdn_key'] = 'يستخدم سمة العضو dn';
$string['nested_groups'] = 'هل تريد استخدام مجموعات متداخلة (مجموعات من المجموعات) للتسجيل ؟';
$string['nested_groups_key'] = 'المجموعات المتداخلة';
$string['nested_groups_settings'] = 'إعدادات المجموعات المتداخلة';
$string['nosuchrole'] = 'لا يوجد مثل هذا الدور: \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com';
$string['objectclass'] = 'objectClass المستخدمة للبحث عن الدورات. عادة \'groupRPHTQ @testthistranslatequote .com أو \'posixGroupRPHTQ @testthistranslatequote .com';
$string['objectclass_key'] = 'فئة الكائن';
$string['ok'] = 'حسناً!';
$string['opt_deref'] = 'إذا كانت عضوية المجموعة تحتوي على أسماء مميزة ، حدد كيفية التعامل مع الأسماء المستعارة أثناء البحث. حدد إحدى القيم التالية: \'NoRPHTQ @testthistranslatequote .com (LDAP_DEREF_NEVER) أو \'YesRPHTQ @testthistranslatequote .com (LDAP_DEREF_ALWAYS).';
$string['opt_deref_key'] = 'الأسماء المستعارة للإلغاء المرجعي';
$string['phpldap_noextension'] = '<em>لا يبدو أن وحدة PHP LDAP موجودة. يرجى التأكد من تثبيته وتمكينه إذا كنت ترغب في استخدام هذا البرنامج المساعد التسجيل. </em>';
$string['pluginname'] = 'تسجيل LDAP';
$string['pluginname_desc'] = '<p>يمكنك استخدام خادم LDAP للتحكم في عمليات التسجيل الخاصة بك. من المفترض أن تحتوي شجرة LDAP الخاصة بك على مجموعات تقوم بتعيين الدورات ، وأن كل من هذه المجموعات/الدورات سيكون لها إدخالات عضوية لخريطة للطلاب. </p><p>من المفترض أن يتم تعريف الدورات كمجموعات في LDAP ، مع وجود كل مجموعة حقول عضوية متعددة (<em>عضو</em> أو<em>memberUid</em> ) التي تحتوي على uniqueID للمستخدم. </p><p>لاستخدام تسجيل LDAP ، <strong>يجب أن</strong> يكون لدى المستخدمين حقل رقم هوية صالح. يجب أن يكون لدى مجموعات LDAP هذا الرقم في حقول الأعضاء حتى يتم تسجيل المستخدم في الدورة. سيعمل هذا عادةً بشكل جيد إذا كنت تستخدم بالفعل مصادقة LDAP. </p><p>سيتم تحديث التسجيل عندما يقوم المستخدم بتسجيل الدخول. يمكنك أيضًا تشغيل برنامج نصي للحفاظ على عمليات التسجيل في المزامنة. ابحث في <em>الإنضمام/لداب/كلي/sync .php</em>. </p><p>ويمكن أيضا تعيين هذا البرنامج المساعد لإنشاء دورات جديدة تلقائيا عندما تظهر مجموعات جديدة في LDAP. </p>';
$string['pluginnotenabled'] = 'لم يتم تمكين البرنامج المساعد!';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد LDAP بتخزين أي بيانات شخصية.';
$string['role_mapping'] = '<p>لكل دور ، تحتاج إلى تحديد جميع سياقات LDAP حيث توجد المجموعات التي تمثل الدورات. سياقات مختلفة منفصلة مع فاصلة منقوطة (؛). </p><p>تحتاج أيضًا إلى تحديد السمة التي يستخدمها خادم LDAP للاحتفاظ بأعضاء المجموعة. هذا عادة \'memberRPHTQ @testthistranslatequote .com أو \'memberUidRPHTQ @testthistranslatequote .com. </p>';
$string['role_mapping_attribute'] = 'سمة عضو لداب ل {$a}';
$string['role_mapping_context'] = 'سياقات LDAP لـ {$a}';
$string['role_mapping_key'] = 'تعيين الأدوار من LDAP';
$string['roles'] = 'تعيين الأدوار';
$string['server_settings'] = 'اعدادات مزود LDAP';
$string['synccourserole'] = '= = دورة مزامنة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com للدور: {$a- > role_shortname}';
$string['syncenrolmentstask'] = 'مهمة مزامنة التسجيل';
$string['template'] = 'خياري: المناهج الدراسية المنشئه آليا يمكن أن تنسخ اعداداتهامن قالب مقرر دراسي.';
$string['template_key'] = 'قالب';
$string['unassignrole'] = 'إلغاء تعيين دور \' {$أ- > role_shortname} \' إلى المستخدم و [$أ- > user_username} و [$أ- > بالطبع_shortname} \' (معرف {$أ- > بالطبع_id})';
$string['unassignrolefailed'] = 'فشل في إلغاء تعيين الدور \'{$a->role_shortname}\' للمستخدم \'{$a->user_username}\' في المقرر \'{$a->course_shortname}\' (id {$a->course_id})';
$string['unassignroleid'] = 'إلغاء تعيين معرف الدور \' {$a- > role_id} \' إلى معرف المستخدم و {$a- > user_id}';
$string['updatelocal'] = 'حدث المعلومات المحلية';
$string['user_attribute'] = 'إذا كانت عضوية المجموعة تحتوي على أسماء مميزة ، حدد السمة المستخدمة لاسم/البحث عن المستخدمين. إذا كنت تستخدم مصادقة LDAP ، يجب أن تتطابق هذه القيمة مع السمة المحددة في تعيين \'ID Number\' في المكون الإضافي مصادقة LDAP.';
$string['user_attribute_key'] = 'سمة رقم المعرّف';
$string['user_contexts'] = 'إذا كانت عضوية المجموعة تحتوي على أسماء مميزة ، حدد قائمة السياقات التي يوجد فيها المستخدمون. سياقات مختلفة منفصلة مع منقوطة (؛). على سبيل المثال: \'ou = المستخدمين ، o = org ؛ ou = الآخرين ، o = org\'.';
$string['user_contexts_key'] = 'السياقات';
$string['user_search_sub'] = 'إذا كانت عضوية المجموعة تحتوي على أسماء مميزة ، حدد ما إذا كان البحث عن المستخدمين يتم في سياقات فرعية أيضًا.';
$string['user_search_sub_key'] = 'بحث السياقات الفرعية';
$string['user_settings'] = 'إعدادات بحث المستخدم';
$string['user_type'] = 'إذا كانت عضوية المجموعة تحتوي على أسماء مميزة ، حدد كيفية تخزين المستخدمين في LDAP';
$string['user_type_key'] = 'نوع المستخدم';
$string['version'] = 'مزودك يستخدم هذا الأصدار من بروتوكول LDAP.';
$string['version_key'] = 'الإصدار';

// Text not changed
