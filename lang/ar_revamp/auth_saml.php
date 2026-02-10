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

$string['auth_saml_autologin'] = 'تسجيل الدخول التلقائي SAML';
$string['auth_saml_autologin_description'] = 'إعادة التوجيه تلقائيا إلى SAML IdP دون إظهار نموذج تسجيل الدخول.';
$string['auth_saml_course_field_id'] = 'حقل يستخدم لتحديد مسار';
$string['auth_saml_course_field_id_description'] = 'يمكننا تعيين مسار SAML مع اسم الموودل القصير أو مع رقم معرف الدورة';
$string['auth_saml_course_mapping_dsn'] = 'دورة dsn';
$string['auth_saml_course_mapping_sql'] = 'بالطبع sql';
$string['auth_saml_course_not_found'] = 'بالطبع saml {\\ $a- > بالطبع} لم يتم العثور على المستخدم saml {\\ $a- > المستخدم} \\ n';
$string['auth_saml_courses'] = 'رسم خرائط دورات SAML';
$string['auth_saml_courses_description'] = 'سمة SAML التي تحتوي على بيانات الدورات (الافتراضي إلى schacUserStatus)';
$string['auth_saml_courses_not_found'] = 'قام IdP بإرجاع مجموعة من البيانات التي لا تحتوي على حقل تعيين دورات SAML ({\\ $a}). هذا الحقل مطلوب لتسجيل المستخدم';
$string['auth_saml_db_reset_button'] = 'إعادة تعيين القيم إلى إعدادات المصنع';
$string['auth_saml_db_reset_error'] = 'خطأ في إعادة تعيين قيم المكون الإضافي saml';
$string['auth_samldescription'] = 'تسجيل الدخول الفردي باستخدام SimpleSAMLphp';
$string['auth_saml_disable_debugdisplay'] = '* تعطيل debugdisplay من أجل إخفاء الأخطاء في عملية تسجيل الدخول/التسجيل';
$string['auth_saml_disablejit'] = 'تعطيل الإمداد في الوقت المناسب';
$string['auth_saml_disablejit_description'] = 'تحقق من ذلك من أجل تعطيل توفير فقط في الوقت المناسب. عند تعطيل JIT ، لن يتم إنشاء الحساب.';
$string['auth_saml_dosinglelogout'] = 'تسجيل خروج فردي';
$string['auth_saml_dosinglelogout_description'] = 'تحقق من ذلك لتمكين الخروج المفرد. سيؤدي ذلك إلى تسجيل خروجك من Moodle ، موفر الهوية وجميع موفري الخدمة المتصلين.';
$string['auth_saml_duplicated_lms_data'] = 'يتم تكرار البيانات lms التالية:';
$string['auth_saml_duplicated_saml_data'] = 'يتم تكرار بيانات saml التالية:';
$string['auth_saml_error_attribute_course_mapping'] = 'خطأ في أسماء السمات (الفهرس) بالطبع تعيين الجدول.';
$string['auth_saml_error_attribute_role_mapping'] = 'خطأ في أسماء السمات (فهرس) تعيين جدول الأدوار. تحقق من بناء جملة externalrolemappingsql';
$string['auth_saml_error_authentication_process'] = 'خطأ في عملية المصادقة من {\\ $a}';
$string['auth_saml_errorbadhook'] = 'ملف ربط المساعد SAML غير صحيح: {\\ $a}';
$string['auth_saml_errorbadlib'] = 'دليل SimpleSAMLphp lib {\\ $a} غير صحيح.';
$string['auth_saml_error_complete_user_data'] = 'فشل إكمال بيانات المستخدم من {\\ $a}';
$string['auth_saml_error_complete_user_login'] = 'فشل إكمال تسجيل دخول المستخدم من {\\ $a}';
$string['auth_saml_error_creating_course_mapping'] = 'خطأ في إنشاء course_mapping في قاعدة بيانات مودل';
$string['auth_saml_error_creating_role_mapping'] = 'خطأ في إنشاء role_mapping في قاعدة بيانات مودل';
$string['auth_saml_error_executing'] = 'خطأ أثناء التنفيذ';
$string['auth_saml_error_executing_course_mapping_query'] = 'خطأ في تنفيذ استعلام تعيين الدورة التدريبية';
$string['auth_saml_error_executing_role_mapping_query'] = 'خطأ في تنفيذ استعلام تعيين الدور';
$string['auth_saml_error_role_not_found'] = 'خطأ عند التسجيل الدور {\\ $a} غير موجود في مودل';
$string['auth_saml_errorsamlexternal'] = 'تنص على أن تعيين المصدر للدورة والدور سيكون خارجيًا ولذلك يجب تحديد كافة المعلمات من استعلامات DSN و SQL.';
$string['auth_saml_errorsp_source'] = 'مصدر SimpleSAMLphp SP {\\ $a} غير صحيح';
$string['auth_saml_form_error'] = 'هناك بعض الأخطاء في النموذج ، يرجى مراجعة أدناه لتصحيحها';
$string['auth_saml_ignoreinactivecourses'] = 'تجاهل غير نشط';
$string['auth_saml_ignoreinactivecourses_description'] = 'إذا لم يتم التحقق من البرنامج المساعد سوف إلغاء تسجيل \'inactiveRPHTQ @testthistranslatequote .com المستخدمين من الدورات';
$string['auth_saml_initialize_roles'] = 'تهيئة الدور';
$string['auth_saml_jit_not_active'] = 'حساب المستخدم {\\ $a} غير موجود ويتم تعطيل الإمداد في الوقت المناسب';
$string['auth_saml_logfile'] = 'مسار ملف السجل';
$string['auth_saml_logfile_description'] = 'تعيين اسم ملف إذا كنت تريد تسجيل أخطاء المساعد SAML في ملف مختلف أن syslog. (استخدم مسارًا مطلقًا أو سيحفظ Moodle هذا الملف في مجلد moodledata).';
$string['auth_saml_loginusing'] = 'تسجيل الدخول هنا باستخدام اسم المستخدم وكلمة المرور الخاصة بك';
$string['auth_saml_logo_info'] = 'وصف تسجيل الدخول لـ SAML';
$string['auth_saml_logo_info_description'] = 'الوصف الذي سيتم عرضه أسفل زر تسجيل الدخول SAML.';
$string['auth_saml_logo_path'] = 'صورة SAML';
$string['auth_saml_logo_path_description'] = 'مسار الصورة لزر تسجيل الدخول SAML.';
$string['auth_saml_mapping_dsn_description'] = 'سلسلة اسم مصدر البيانات للاتصال بقاعدة بيانات تعيين الدورة/الدور. (يجب أن يكون dsn مسارًا مطلقًا في حالة استخدام SQLite)';
$string['auth_saml_mapping_dsn_examples'] = 'ميسكل: / / مودلوزر: مودليباس @localhost /saml_course_mapping sqlite: /<path-to-db>/mapping.sqlite3 oci8: / / المستخدم: بود @host /سيد بوستغريقl7: / / المستخدم: بود سيني/سيد';
$string['auth_saml_mapping_external_warning'] = 'ملاحظة: عندما تكون قاعدة بيانات mappinng و moodle من نفس النوع ، فشل الاتصال. لذلك في هذه الحالة أفضل استخدام وضع كورسيمابينج الداخلي وتفريغ سابقا جميع البيانات داخل ديسيبل يدويا';
$string['auth_saml_mapping_sql_examples'] = 'حدد فيلد1 كما lms_course_id ، فيلد2 كما saml_course_id ، فيلد3 كما saml_course_time من course_mapping سيليكت فيلد1 كما lms_role ، فيلد2 كما saml_role من role_mapping';
$string['auth_saml_missed_data'] = 'تحتوي البيانات التالية على سمات غاب:';
$string['auth_saml_moodle_course_id_field_warning'] = 'قبل إضافة أي تعيين مسار ، تقرر ما حقل معرف (اسم قصير بالطبع أو رقم معرف) ستعمل لتحديد مسار موودل. بمجرد أن تقرر حفظ النموذج ثم اسم قصير أو معرف الرقم سوف تظهر في معرف دورة مودل حدد. ضع في اعتبارك أن numberid غير مطلوب افتراضيًا في moodle ولكن يجب عليك تقديمه إذا كان هذا هو خيارك المحدد (أو سيظهر خيار فارغ لهذه الدورة). إذا قمت بتبديل قيمة الحقل المستخدم لتحديد مسار بعد تقديم بعض التعيينات ، سيتم تجاهل هذه التعيينات (ولكن لا تزال مخزنة في قاعدة البيانات)';
$string['auth_saml_not_authorize'] = '{\\ $a} ليس لديه دورة CAV نشطة.';
$string['auth_saml_role_mapping_dsn'] = 'دور dsn';
$string['auth_saml_role_mapping_sql'] = 'دور سكل';
$string['auth_saml_samlhookfile'] = 'مسار ملف هوك';
$string['auth_saml_samlhookfile_description'] = 'قم بتعيين مسار إذا كنت ترغب في استخدام ملف ربط يحتوي على الوظائف المحددة الخاصة بك. يمكن أن يكون المسار إما مطلقًا أو نسبًا إلى دليل جذر Moodle الخاص بك.';
$string['auth_saml_samllib'] = 'مسار مكتبة سيمبليساملفب';
$string['auth_saml_samllib_description'] = 'مسار المكتبة لبيئة SimpleSAMLphp التي تريد استخدامها ، على سبيل المثال: /var/www/sp/simplesamlphp/lib.';
$string['auth_saml_sp_source'] = 'مصدر سمبلملفب سب';
$string['auth_saml_sp_source_description'] = 'حدد مصدر SP الذي تريد الاتصال به Moodle. (المصادر في/config/authsources.php).';
$string['auth_saml_sucess_creating_course_mapping'] = 'الجدول course_mapping التي تم إنشاؤها في قاعدة بيانات موودل';
$string['auth_saml_sucess_creating_role_mapping'] = 'الجدول course_role التي تم إنشاؤها في قاعدة بيانات موودل';
$string['auth_saml_supportcourses'] = 'دورات دعم SAML';
$string['auth_saml_supportcourses_description'] = 'حدد داخلي أو خارجي للحصول على مستخدمي Moodle لصناعة السيارات في التسجيل في الدورات من خلال البرنامج المساعد للتسجيل/saml. (استخدم خارجي إذا كان تعيين الدورة/الدور الخاص بك في DB خارجي).';
$string['auth_saml_syncusersfrom'] = 'مزامنة المستخدمين من الوحدة النمطية';
$string['auth_saml_syncusersfrom_description'] = 'مزامنة المستخدمين في موودل باستخدام وحدة نمطية أخرى. سيتم إنشاء المستخدمين باستخدام auth = \'samlRPHTQ @testthistranslatequote .com ، على الرغم من أنها تتم مزامنتها فعليًا بواسطة وحدة نمطية أخرى. يسمح لك هذا بإنشاء وتحديث وحذف المستخدمين من LDAP على سبيل المثال ، ولكن تسجيل الدخول عبر SAML. لاحظ أنه يجب تمكين الوحدة النمطية التي ترغب في مزامنتها منها ، ويجب التحكم في جميع إعدادات المزامنة من تلك الوحدة ، وليس من SAML. لتشغيل المزامنة ، إضافة auth/saml/cli/sync_users .php إلى كرون الخاص بك.';
$string['auth_samltitle'] = 'مصادقة SAML';
$string['auth_saml_username'] = 'تعيين اسم مستخدم SAML';
$string['auth_saml_username_description'] = 'سمة SAML التي تم تعيينها إلى اسم المستخدم موودل - هذه الإعدادات الافتراضية إلى eduPersonPrincipalName.';
$string['auth_saml_username_not_found'] = 'قام IdP بإرجاع مجموعة من البيانات التي لا تحتوي على حقل تعيين اسم المستخدم SAML ({\\ $a}). هذا الحقل مطلوب لتسجيل الدخول';
$string['pluginname'] = 'مصادقة SAML';
$string['pluginnotenabled'] = 'لم يتم تمكين البرنامج المساعد!';
$string['syncfromnotenabled'] = 'لم يتم تحديد مكون إضافي خارجي. لا يمكن لـ SAML مزامنة المستخدمين من تلقاء نفسها.';
$string['unknownplugin'] = 'لا يعرف SAML كيفية استدعاء الأسلوب sync_users المكون الإضافي المحدد:';
