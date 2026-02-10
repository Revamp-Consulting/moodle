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

$string['addpage'] = 'إضافة صفحة';
$string['admin.activate.success.false'] = 'تسجيل النقر المعطل ({$a->cid}) لـ {$a->user}';
$string['admin.activate.success.true'] = 'تسجيل النقر المفعّل ({$a->cid}) من أجل {$a->user}';
$string['admin.config.domainurl'] = 'عنوان URL للنطاق';
$string['admin.config.header'] = 'ط > التكوين المساعد الفرس';
$string['admin.config.ssoenabled'] = 'تمكين تسجيل الدخول لمرة واحدة';
$string['admin.config.ssosharedkey'] = 'مفتاح مشترك';
$string['admin.config.syncenabled'] = 'تم تمكين المزامنة الوطنية';
$string['admin.config.synchour'] = 'تتم المزامنة في الساعة';
$string['admin.config.usewebservices'] = 'استخدام خدمات الويب الوطنية';
$string['admin.config.workspacepagetitle'] = 'عنوان أداة مساحة العمل';
$string['admin.controls.header'] = 'عناصر التحكم';
$string['admin.csv.download'] = 'تحميل ملف CSV لجميع تسجيلات الفرس';
$string['admin.delete.success'] = 'تسجيل النقر المحذوفة ({$a->cid}) ({$a->rid}) لـ';
$string['admin.errors.header'] = 'أحدث الإخفاقات';
$string['admin.no.regs'] = 'لا توجد تسجيلات';
$string['admin.paging'] = 'ترحيل الصفحات:';
$string['admin.purge.success'] = 'تم بنجاح تطهير تسجيلات الفرس {$a}';
$string['admin.regs.table.summary'] = 'يسرد الأفراس المسجلة لجميع المستخدمين للمشرف ؛ اسم المستخدم ، clickerId ، التاريخ المسجل ، والضوابط';
$string['admin.remove.submit.alt'] = 'إزالة هذا التسجيل نهائياً';
$string['admin.search.end'] = 'نهاية:';
$string['admin.search.id'] = 'i > النقر/معرف عن بعد:';
$string['admin.search.purge'] = 'تطهير';
$string['admin.search.purge.confirm'] = 'هل تريد بالتأكيد تطهير تسجيلات النقر {$a} بشكل دائم استنادًا إلى البحث الحالي ؟';
$string['admin.search.reset'] = 'إعادة تعيين';
$string['admin.search.search'] = 'بحث';
$string['admin.search.start'] = 'بداية:';
$string['admin.title'] = 'التحكم الإداري';
$string['admin.username.header'] = 'اسم المستخدم';
$string['app.activate'] = 'فعل';
$string['app.allowed'] = 'مسموح به';
$string['app.disable'] = 'تعطيل';
$string['app.iclicker'] = 'ط > الفرس';
$string['app.register'] = 'سجل';
$string['app.remove'] = 'نقل';
$string['app.title'] = 'ط > الفرس موودل دمج';
$string['config_allow_sharing'] = 'i > الفرس المشاركة عن بعد';
$string['config_allow_sharing_desc'] = 'السماح للطلاب بمشاركة i > أجهزة التحكم عن بعد الفرس ، DEFAULT: false (المشاركة غير مسموح بها - يمكن لطالب واحد فقط تسجيل كل جهاز تحكم عن بعد)';
$string['config_disable_alternateid'] = 'معرف بديل معطل';
$string['config_disable_alternateid_desc'] = 'ما إذا كان سيتم تعطيل استخدام معرفات الفرس البديلة ، DEFAULT: false (تمكين معرفات الفرس البديلة)';
$string['config_disable_sync'] = 'تعطيل مزامنة خدمات الويب';
$string['config_disable_sync_desc'] = 'تعطيل المزامنة التلقائية لخدمات الويب الوطنية ، DEFAULT: false (تمكين المزامنة)';
$string['config_domain_url'] = 'عنوان URL للنطاق';
$string['config_domain_url_desc'] = 'عنوان URL لنطاق الفرس i > ، اترك فارغًا لـ DEFAULT: عنوان URL لخادم Moodle (على سبيل المثال http://your.server.edu)';
$string['config_enable_shortname'] = 'تمكين الاسم القصير للدورة';
$string['config_enable_shortname_desc'] = 'تمكين استخدام الاسم القصير للدورة كجزء من اسم الدورة المعروض في تطبيق iclicker';
$string['config_general'] = 'عام';
$string['config_max_courses'] = 'التحكم في الحد الأقصى للدورات المحفورة';
$string['config_max_courses_desc'] = 'يتحكم في الحد الأقصى لعدد الدورات التي يتم جلبها للمدرب بواسطة تطبيق iclicker. تحذير: قد يؤدي زيادة هذه القيمة إلى مشكلات في الأداء';
$string['config_notify_emails'] = 'البريد الإلكتروني لإشعار الفشل';
$string['config_notify_emails_desc'] = 'عناوين البريد الإلكتروني لإرسال الإشعارات على الإخفاقات. يشير فارغة إلى تعطيل.';
$string['config_notify_emails_disabled'] = 'معاق';
$string['config_notify_emails_enabled'] = 'سيتم إرسال رسائل البريد الإلكتروني إلى {$a}';
$string['config_shared_key'] = 'مفتاح SSO المشترك';
$string['config_shared_key_desc'] = 'تمكين دعم تسجيل الدخول المفرد عن طريق تعيين مفتاح مشترك (يجب أن يكون طوله 10 أحرف على الأقل). تعيين هذا إلى فارغة لتعطيل دعم SSO';
$string['config_sso'] = 'تسجيل دخول فردي';
$string['config_sso_disabled'] = 'تم تعطيل دعم تسجيل الدخول المفرد حالياً. أدخل المفتاح أدناه لتمكين دعم SSO.';
$string['config_sso_enabled'] = 'تم تمكين دعم تسجيل الدخول المفرد.';
$string['config_use_national_ws'] = 'تمكين خدمات الويب';
$string['config_use_national_ws_desc'] = 'ما إذا كان سيتم استخدام خدمات الويب لتخزين تسجيلات الفرس';
$string['config_webservices'] = 'خدمات الويب';
$string['config_webservices_password'] = 'كلمة مرور خدمات الويب';
$string['config_webservices_password_desc'] = 'كلمة مرور خدمات الويب ، اترك فارغًا لكلمة مرور خدمات الويب الوطنية DEFAULT';
$string['config_webservices_url'] = 'عنوان URL لخدمات الويب';
$string['config_webservices_url_desc'] = 'عنوان URL لخدمات الويب ، اترك فارغًا لـ DEFAULT: عنوان URL للخادم الوطني i > خدمات الويب الفرس';
$string['config_webservices_username'] = 'اسم مستخدم خدمات الويب';
$string['config_webservices_username_desc'] = 'اسم المستخدم ويبسيرفيس ، ترك فارغة لاسم المستخدم الوطني ديفولت لخدمات الويب';
$string['confirmdelete'] = 'تأكيد الحذف';
$string['deletepage'] = 'هل تريد حقا حذف \'RPHT 1@testthistranslate.com \\';
$string['iclicker:addinstance'] = 'إضافة كتلة جديدة i > الفرس';
$string['iclicker:myaddinstance'] = 'إضافة كتلة الفرس i > جديدة إلى صفحة موودل بلدي';
$string['inserterror'] = 'فشل الإدراج';
$string['inst.all.courses'] = 'جميع الدورات';
$string['inst.course'] = 'دورة';
$string['inst.courses.header'] = 'قائمة الدورات';
$string['inst.courses.table.summary'] = 'يسرد الدورات التي يدرسها هذا المدرب ؛ العنوان ، الرابط إلى قائمة الطلاب';
$string['inst.course.view.students'] = 'عرض الطلاب';
$string['inst.no.courses'] = 'لا توجد دورات';
$string['inst.sso.disabled'] = 'لم يتم تمكين SSO ، لا يمكنك الوصول إلى مفتاح أمان أو إنشاء';
$string['inst.sso.generated.new.key'] = 'تم إنشاء مفتاح أمان جديد';
$string['inst.sso.generate.key'] = 'إنشاء مفتاح جديد';
$string['inst.sso.instructions'] = 'تم تكوين هذا التثبيت من Moodle لاستخدام تسجيل الدخول المفرد. عند المزامنة مع i > clicker ، يجب إدخال مفتاح الأمان المعروض هنا بدلاً من كلمة المرور الخاصة بك.';
$string['inst.sso.key.message'] = 'مفتاح الأمان';
$string['inst.sso.link'] = 'مفتاح أمان SSO';
$string['inst.sso.message'] = 'يتم تمكين تسجيل الدخول المفرد لتثبيت Moodle هذا. ستحتاج إلى استخدام مفتاح الأمان مع i > clicker بدلاً من كلمة المرور الخاصة بك.';
$string['inst.sso.title'] = 'مفتاح أمان تسجيل الدخول المفرد';
$string['inst.student.email.header'] = 'إيميل';
$string['inst.student.name.header'] = 'اسم';
$string['inst.student.registered.false'] = 'غير مسجل';
$string['inst.student.registered.true'] = 'مسجل';
$string['inst.students'] = 'طلاب وطالبات';
$string['inst.students.table.summary'] = 'يسرد الطلاب في الدورة المختارة ؛ الاسم ، البريد الإلكتروني ، حالة التسجيل';
$string['inst.student.status.header'] = 'منزلة';
$string['inst.title'] = 'تقرير المدرب';
$string['invalidcourse'] = 'معرف الدورة غير صالح:';
$string['leaveblanktohide'] = 'ترك فارغة لإخفاء';
$string['pluginname'] = 'ط > الفرس موودل دمج';
$string['reg.activate.registrationId.empty'] = 'لا يمكن أن يكون registrationId فارغًا ، خطأ داخلي في النموذج';
$string['reg.activate.success.false'] = 'تسجيل النقر المعطل ({$a})';
$string['reg.activate.success.true'] = 'تسجيل النقر الذي أعيد تنشيطه ({$a})';
$string['reg.disable.submit.alt'] = 'تعطيل هذا التسجيل';
$string['reg.reactivate.submit.alt'] = 'إعادة تنشيط هذا التسجيل';
$string['reg.register.clickers'] = 'تسجيل أفراس إضافية';
$string['reg.registered.below.duplicate'] = 'لقد قمت بالفعل بتسجيل هذا الفرس بنجاح ({$a}) وهو مرتبط بمعرف المستخدم الخاص بك.';
$string['reg.registered.below.duplicate.noshare'] = 'وقد قام شخص آخر بالفعل بتسجيل هذا الفرس ({$a}) ولا يمكنك تسجيله كذلك.';
$string['reg.registered.below.success'] = 'تهانينا ؛ you\'ve سجلت بنجاح ط الخاص بك > الفرس! سيتم الآن ربط جميع بيانات التصويت الخاصة بك (المسجلة سابقا والأصوات المستقبلية) إلى هويتك.';
$string['reg.registered.clickerId.duplicate'] = 'معرف الفرس ({$a}) مسجل بالفعل';
$string['reg.registered.clickerId.duplicate.notowned'] = 'تم تسجيل الفرس الخاص بك ({$a}) بالفعل ، ولكن لطالب آخر. يمكن أن يكون هذا نتيجة لإمكانين: 1) أنت تشارك جهاز التحكم عن بعد مع طالب آخر في نفس الدورة. يمكنك مشاركة الخاص بك ط > الفرس عن بعد مع طالب آخر في الحرم الجامعي طالما ق/انه ليس في نفس الدورة. لا يمكنك مشاركة i > أجهزة التحكم عن بعد للنقر مع الطلاب في نفس الدورة/القسم. 2) قمت ببساطة بإدخال معرف بعيد الخاص بك. الرجاء المحاولة مرة أخرى. إذا تلقيت هذه الرسالة مرة ثانية ، اتصل support@iclicker.com للحصول على مساعدة إضافية.';
$string['reg.registered.clickerId.empty'] = 'لا يمكن أن يكون معرف الفرس فارغًا ، يرجى ملء المربع والمحاولة مرة أخرى';
$string['reg.registered.clickerId.failure'] = 'خطأ عام في محاولة للتحقق من i > معرف التحكم عن بعد ({$a}). يرجى الاتصال بالدعم';
$string['reg.registered.clickerId.go.invalid'] = 'هذا i > معرف النقر ({$a}) غير صالح. الرجاء إدخال معرف i > صالح.';
$string['reg.registered.clickerId.go.wrong.lastname'] = 'يتم تعيين معرف الفرس هذا لطالب له اسم مختلف. يرجى التحقق من أن اسمك في حساب i > clicker الخاص بك يتطابق مع اسمك في LMS هذا وحاول مرة أخرى.';
$string['reg.registered.clickerId.invalid'] = 'هذا i > معرف عن بعد للنقر ({$a}) غير صالح. الرجاء إدخال معرف i > صالح.';
$string['reg.registered.clickerId.wrong.length'] = 'i > يجب أن يكون طول معرفات النقر عن بعد 8 أحرف. الرجاء التحقق من الإدخال والمحاولة مرة أخرى.';
$string['reg.registered.date.header'] = 'مسجل';
$string['reg.registered.instructions'] = 'لقد قمت بتسجيل معرف التحكم عن بعد i > مع النظام بنجاح. إذا فقدت أو كنت بحاجة إلى ربط الفرس الثاني إلى معرف الطالب/المستخدم الخاص بك ، يمكنك القيام بذلك هنا عن طريق إضافة معرف الفرس آخر إلى التسجيل الخاص بك. كما هو الحال مع التسجيل الآخر ، لتحديد موقع معرف الفرس الخاص بك ، راجع الجزء الخلفي من جهاز التحكم عن بعد الخاص بك وأدخل سلسلة من الأرقام (وربما الحروف) على الملصق الأبيض في الجزء السفلي من الفرس الخاص بك.';
$string['reg.registered.success'] = 'مسجل i > معرف الفرس ({$a})';
$string['reg.register.submit.alt'] = 'تسجيل معرف النقر';
$string['reg.registration.instructions'] = 'لتحديد موقع معرف الفرس الخاص بك ، راجع الجزء الخلفي من جهاز التحكم عن بعد الخاص بك وأدخل سلسلة من الأرقام (وربما الحروف) على الملصق الأبيض في الجزء السفلي من الفرس الخاص بك.';
$string['reg.registration.table.summary'] = 'يسرد الأفراس المسجلة للمستخدم الحالي ؛ clickerId والتاريخ المسجل وعناصر التحكم';
$string['reg.remote.faq1.answer'] = 'تتم طباعة معرف التحكم عن بعد i > على ملصق موجود على الجزء الخلفي من جهاز التحكم عن بعد. المعرف هو الرمز المكون من 8 أحرف أسفل الباركود. أحدث الأصلي i > أجهزة التحكم عن بعد الفرس لديها موقع معرف ثانوي خلف مقصورة البطارية و i > الفرس 2 أجهزة التحكم عن بعد تعرض المعرف على السلطة حتى. سوف يحتوي المعرف البعيد فقط على الحروف A-F والأرقام 0-9.';
$string['reg.remote.faq1.image.alt'] = 'I-clicker نموذج التحكم عن بعد تظهر الجزء الخلفي من جهاز التحكم عن بعد مع موقع معرف';
$string['reg.remote.faq1.question'] = 'أين يمكنني العثور على هويتي عن بعد ؟';
$string['reg.remote.faq2.answer'] = 'إذا تم مسح المعرف عن بُعد أو كان غير مقروء ولم يكن لديك موقع معرف ثانوي على جهاز التحكم عن بُعد ، فانتقل إلى support.iclicker.com / للحصول على إرشادات استكشاف الأخطاء وإصلاحها.';
$string['reg.remote.faq2.question'] = 'ماذا أفعل إذا لم أتمكن من قراءة الهوية المطبوعة على جهاز التحكم عن بعد ؟';
$string['reg.remote.faq3.answer'] = 'معرف بعيد الخاص بك هو رمز 8 أحرف التي يجب أن تحتوي فقط على الحروف A-F والأرقام 0-9. تأكد من عدم إدخال الحرف “O” للرقم “0" أو الحرف “I” للرقم “1”.';
$string['reg.remote.faq3.question'] = 'لماذا أحصل على خطأ “معرف بعيد غير صالح” عند محاولة التسجيل ؟';
$string['reg.remote.faq4.answer'] = 'نعم ، يمكنك تسجيل أجهزة التحكم عن بعد متعددة لأي سبب من الأسباب. i > سوف يقوم النقر بربط كل من أجهزة التحكم عن بعد باسمك بحيث تحصل على رصيد الأصوات التي أجريتها مع أي من أجهزة التحكم عن بعد.';
$string['reg.remote.faq4.question'] = 'I\'ve هل يمكنني تسجيل جهاز التحكم عن بعد آخر ؟';
$string['reg.remote.faq5.answer'] = 'لا ، تسجيل جهاز التحكم عن بعد لا يعني تلقائيا أنك سوف تكون قادرة على استخدامه في الفصول الدراسية الخاصة بك. يجب أن يسمح المدرب الخاص بك ط > الفرس وتسجيل دورة له أو لها للتواصل مع i > خوادم الفرس. أيضا ، قد لا تحتوي بعض الجامعات أو الفصول الدراسية على البنية التحتية لدعم i > استخدام الفرس. تحقق مع المدرب الخاص بك للتأكد من أن i > الفرس مسموح به ومدعوم لدورتك.';
$string['reg.remote.faq5.question'] = 'إذا قمت بتسجيل جهاز التحكم عن بعد في LMS الخاص بي ، فهل يعني ذلك تلقائيًا أنه يمكنني استخدامه في جميع فصولي الدراسية ؟';
$string['reg.remote.faq6.answer'] = 'يحتاج مدربك إلى مزامنة وثيقة التسجيل الخاصة به للحصول على أحدث معلومات التسجيل. قد يكون معلمك لم يفعل ذلك منذ أن قمت بالتسجيل. تم تسجيل أصواتك في الصف من قبل i > clicker ، وبمجرد تسجيل جهاز التحكم عن بعد ، سيتم ربط هذه الأصوات معك في المرة القادمة التي يقوم فيها مدربك بمزامنة دورة gradebook أو القائمة.';
$string['reg.remote.faq6.question'] = 'لقد سجلت جهاز التحكم عن بعد ، لماذا لا يظهر تسجيلي في الفصل الدراسي ؟';
$string['reg.remote.faq7.answer'] = 'لا ، تحتاج فقط للتسجيل في موقع واحد. بمجرد التسجيل ، سيتم تطبيق معلوماتك تلقائيًا على جميع الفئات التي يتم تسجيلك فيها واستخدام i > clicker.';
$string['reg.remote.faq7.question'] = 'أستخدم جهاز التحكم عن بعد لفصول دراسية متعددة ، هل أحتاج إلى تسجيل معلوماتي لكل فصل ؟';
$string['reg.remote.faq8.answer'] = 'إذا قمت بتسجيل خطأ i > معرف الفرس ، ببساطة إزالة الإدخال غير الصحيح والتسجيل مرة أخرى مع المعلومات الصحيحة.';
$string['reg.remote.faq8.question'] = 'ماذا أفعل إذا قمت بتسجيل معرف الفرس عن بعد خاطئ/i > غير صحيح عن طريق الخطأ ؟';
$string['reg.remote.faq9.answer'] = 'نعم ، أصواتكم لا تزال تحسب. تم تسجيل أصواتك في الصف من قبل i > clicker ، وبمجرد تسجيل حساب الفرس عن بعد الخاص بك / i > ، سيتم ربط هذه الأصوات معك في المرة القادمة التي يقوم فيها مدربك بمزامنة دورة gradebook أو القائمة.';
$string['reg.remote.faq9.question'] = 'I\'ve استخدم بالفعل حساب الفرس عن بعد الخاص بي عن بعد في الفصل قبل تسجيله في LMS الخاص بي. هل ما زلت أحصل على رصيد لأصواتي ؟';
$string['reg.remote.faqs'] = 'الأسئلة الشائعة حول تسجيل الطلاب';
$string['reg.remote.id.enter'] = 'أدخل الخاص بك i > معرف عن بعد للنقر';
$string['reg.remote.id.header'] = 'i > معرف الفرس';
$string['reg.remote.instructions'] = 'أدخل الخاص بك 8 أحرف i > معرف عن بعد الفرس أدناه. يمكنك تسجيل أجهزة التحكم عن بعد متعددة أو إزالة إدخال تسجيل في أي وقت.';
$string['reg.remove.submit.alt'] = 'إزالة هذا التسجيل';
$string['reg.remove.success'] = 'إزالة ط > معرف الفرس ({$a}) التسجيل';
$string['reg.title'] = 'تسجيل الطلاب';
$string['updateerror'] = 'فشل التحديث';
