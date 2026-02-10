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

$string['auth_emailadminconfirmation'] = 'مرحبا مودل الادارية ، وقد طلب حساب جديد في \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com مع البيانات التالية: أي مثال حقل مستخدم محدد: user- > اسم العائلة: الحقول المخصصة: {$a->userdata} لتأكيد الحساب الجديد ، يرجى الانتقال إلى عنوان الويب هذا: {$a->link} في معظم برامج البريد ، يجب أن يظهر هذا كرابط أزرق يمكنك النقر عليه فقط. إذا كان هذا doesn\'t يعمل ، ثم قطع ولصق العنوان في سطر العنوان في الجزء العلوي من نافذة متصفح الويب الخاص بك. يمكنك أيضا تأكيد الحسابات من داخل موودل عن طريق الذهاب إلى إدارة الموقع - > المستخدمين';
$string['auth_emailadminconfirmationsubject'] = '{$a}: تأكيد الحساب';
$string['auth_emailadminconfirmsent'] = '<p> تم تسجيل حسابك وينتظر تأكيده من قبل المسؤول. يجب أن تتوقع إما الحصول على تأكيد أو أن يتم الاتصال بك للحصول على مزيد من التوضيح. </p>';
$string['auth_emailadmindescription'] = '<p>التسجيل الذاتي القائم على البريد الإلكتروني مع تأكيد المشرف تمكن المستخدم من إنشاء حسابه الخاص عبر \'Create زر account\' جديد على صفحة تسجيل الدخول. ثم يتلقى مشرفو الموقع رسالة بريد إلكتروني تحتوي على رابط آمن إلى صفحة حيث يمكنهم تأكيد الحساب. تسجيلات الدخول المستقبلية فقط تحقق من اسم المستخدم وكلمة المرور مقابل القيم المخزنة في قاعدة بيانات Moodle. </p><p>ملاحظة: بالإضافة إلى تمكين البرنامج المساعد ، يجب أيضا اختيار التسجيل الذاتي القائم على البريد الإلكتروني مع تأكيد المشرف من القائمة المنسدلة التسجيل الذاتي على صفحة \'Manage authentication\'. </p>';
$string['auth_emailadminnoadmin'] = 'لم يتم العثور على مسؤول استنادًا إلى إستراتيجية الإعلام. الرجاء التحقق من تكوين auth_emailadmin.';
$string['auth_emailadminnoemail'] = 'تمت محاولة إرسال بريد إلكتروني لك ولكنها فشلت';
$string['auth_emailadminnotif_failed'] = 'تعذر إرسال إشعار التسجيل إلى:';
$string['auth_emailadminnotif_strategy'] = 'يحدد استراتيجية لإرسال إشعارات التسجيل. الخيارات المتاحة هي “الأول” المستخدم المشرف ، “جميع” المستخدمين المشرف أو مستخدم مشرف معين واحد.';
$string['auth_emailadminnotif_strategy_all'] = 'جميع مستخدمي الإدارة';
$string['auth_emailadminnotif_strategy_first'] = 'أول مستخدم مسؤول';
$string['auth_emailadminnotif_strategy_key'] = 'استراتيجية الإخطار:';
$string['auth_emailadminrecaptcha'] = 'يضيف عنصر نموذج التأكيد المرئي/الصوت إلى صفحة الاشتراك للمستخدمين التسجيل الذاتي البريد الإلكتروني. هذا يحمي موقعك ضد مرسلي الرسائل غير المرغوب فيها ويساهم في سبب جدير بالاهتمام. انظر http://www.google.com/recaptcha/learnmore لمزيد من التفاصيل. <em>مطلوب تمديد cURL<br />PHP. </em>';
$string['auth_emailadminrecaptcha_key'] = 'تمكين عنصر reCAPTCHA';
$string['auth_emailadminsettings'] = 'إعدادات';
$string['auth_emailadminuserconfirmation'] = 'مرحبا {$a->firstname} ، مرحبا بكم في (مؤسستي)! تمت الموافقة على حسابك. إذا لم تكن قد فعلت ذلك بالفعل ، يرجى إخبارنا كيف اكتشفت (مؤسستي). بالنسبة لحسابات الطلاب ، يرجى إعلامنا بالمشروع الذي ترغب في المشاركة فيه وسوف نقوم بإنشاء حساب المعلم الخاص بك. المعلومات اللازمة لإنشاء حسابات الطلاب على الموقع http://www.my.org/student-accountshere < a href = http://www.my.org/student-accounts>.</a> يجب أن يكون الاسم الأول الطلاب “الاسم الأول” و “الاسم الأول الأول من الاسم الأخير”. سيكون اسم العائلة للطلاب هو اسم المنشأة. يجب أن تكون كلمات المرور 8 أحرف على الأقل. We\'re سعداء بانضمامكم إلينا ونأمل أن نراكم أنتم وطلابكم يشاركون في بعض مشاريعنا. أنت الآن عضو في مجتمع ينمو بسرعة من المعلمين والطلاب باستخدام (منظمتي) لمشاركة المشاريع والعمل والمعرفة. إذا كنت بحاجة إلى مساعدة don\'t تتردد في الكتابة إلينا في myorg@gmail.com < a href = mailto: myorg@gmail.com > هنا</a>. حاول We\'ll معالجة أي أسئلة أو تعليقات أو مخاوف قد تكون لديك بشأن (مؤسستي) باستخدام موارد Google وخدماتها وأدواتها. تحقق من صفحات الويب الخاصة بنا على http://www.my.orghere < a href = http://www.my.org/> *</a> * * ما هي (مؤسستي) ؟ (منظمتي) بيئة تعاونية سهلة الاستخدام قائمة على الإنترنت تمكن المعلمين من تطوير وإدارة مشاريع المناهج الدراسية القائمة على شبكة الإنترنت وتبادل المعلومات والعمل معا على المستوى الدولي. (مؤسستي) مجموعة متنوعة من أدوات وأدوات Google بما في ذلك المراسلة المدمجة والمؤتمرات والأجندةات ، لدعم التعاون بين المعلمين والطلاب داخل (مؤسستي). (مؤسستي) بمشاريعك وتتطلع إلى مشاركة مجموعة غنية ومتنوعة من المشاريع والأنشطة مع طلابك المشاركين. عند تسجيل الدخول ، تظهر قائمة الفئات الشائعة. انقر على واحدة من الفئات لتصفح المشاريع المحددة من قبل ذلك. أثناء تصفحك لهذه المشاريع (انقر على العناوين) ، قد تساعدك على توليد فكرة أو فكرتين لتستخدمهما في تطوير مشروع خاص بك في (مؤسستي) أو قد تساعدك على تحديد المشاريع التي قد ترغب في التعاون فيها مع معلمين آخرين وطلابهم. * * * لأن ( المنظمة) هو مشروع يقودها ويديره متطوعون ، نود منك أن تفكر في إنشاء مشروع في (مؤسستي) أو العمل التطوعي للمساعدة في واحد. إذا قررت أنك ترغب في إنشاء مشروع أو تطوع لمساعدة أو دعم مشاريع أخرى ، يرجى مراسلتنا عبر البريد الإلكتروني myorg@gmail.com < a href = mailto: myorg@gmail.com > هنا</a>. (منظمتي) قادة ومتطوعين هنا لدعم احتياجاتك. تذكر أن الدعم عبر الإنترنت لجميع المشاركين (منظمتي) يتم توفيره من قبل متطوعين (منظمتي). يرجى أخذ ما تتعلمه منا ومساعدة المعلمين الآخرين على التعلم أيضا! نحن نتطلع إلى العمل معكم ورؤية مشاريعكم الجديدة! شكرا لكم ، اسمي ، مدير - (منظمتي) الفريق http://www.my.org < a href = http://www.my.org/> myorg@gmail.com</a> < a href = mailto: myorg@gmail.com > 123</a> < a href = tel: 123% 20555% 205555 > 555 5555</a>';
$string['pluginname'] = 'التسجيل الذاتي القائم على البريد الإلكتروني مع تأكيد المشرف';
