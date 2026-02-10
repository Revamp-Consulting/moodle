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

$string['admin:page:legal'] = '<p>تم تطوير كلاسيك الدفع والكلاسيكية الدفع زائد من قبل سيبسوفت. </p> <p>ومع ذلك ، فإن Sebsoft <i>لا</i>يمكن ، بأي شكل من الأشكال ، أن تكون مسؤولة أو مسؤولة عن معالجة المعاملات من خلال استخدام هذا النظام. سيتم رفض<br/> جميع مطالبات المسؤولية مسبقا. </p> <p>أنت كتاجر (أو مالك موقع ويب) سوف تكون ملزما بPay.nl عن طريق عقد (قانوني) لغرض الحصول على الأموال التي تم جمعها (أي المدفوعات التي تم القيام بها). وسيتم توفير دفع تعويضات من قبل “Stichting Derdengelden Pay.nl” ، الشركة القانونية that\'s المسؤولة عن إدارة أموالك .<br/> سوف ترسل لك<br/> Sebsoft فاتورة لجميع المعاملات التي تم إجراؤها و/أو الفواتير التي تم إنشاؤها (تنطبق على ClassicPay Plus). </p>';
$string['api:notconfigured'] = 'لم يكن لديك رمز مميز لتاجر PAYNL تم تكوينه بعد. <br/> الرجاء تهيئة إعداداتك لتضمين رمز التاجر PAYNL أو <a href="{$a}">تطبيق هنا</a>';
$string['apply:addsignee'] = 'إضافة موقع';
$string['apply:addsignee_help'] = 'إذا كنت تريد إضافة موقع ، أكمل الحقول التالية.';
$string['apply:alreadyconfigured'] = 'لديك بالفعل رمز مميز لتاجر PAYNL تم تكوينه.';
$string['apply:authorizedtosign'] = 'مخول بالتوقيع';
$string['apply:authorizedtosign_help'] = 'يشير إلى ما إذا كان مخولًا بالتوقيع ، وإذا كان غير معروف ، اترك الخيار إلى NO';
$string['apply:authorizedtosign:no'] = 'لا';
$string['apply:authorizedtosign:shared'] = 'مشترك مأذون له بالتوقيع';
$string['apply:authorizedtosign:yes'] = 'مخول بالتوقيع بشكل مستقل';
$string['apply:bankaccountnumber'] = 'رقم الحساب البنكي (IBAN)';
$string['apply:bankaccountnumber_help'] = 'رقم الحساب البنكي ، يجب أن يكون رقم الحساب المصرفي الدولي لأوروبا.';
$string['apply:bankaccountowner'] = 'مالك الحساب البنكي';
$string['apply:bankaccountowner_help'] = 'Owner\'s اسم الحساب المصرفي';
$string['apply:bankcity'] = 'مدينة البنك';
$string['apply:bankcity_help'] = 'اسم المدينة التي يوجد بها البنك الخاص بك.';
$string['apply:bankdocument'] = 'نسخ رصيد الحساب البنكي';
$string['apply:bankdocument_help'] = 'آخر نسخة من رصيد حسابك المصرفي. نحن بحاجة إلى هذا لأغراض التحقق من الصحة. يسمح<br/> بأي تفاصيل دفع لتكون غير قابلة للقراءة ، طالما أن تفاصيل الحساب مرئية.';
$string['apply:bankname'] = 'اسم البنك';
$string['apply:bankname_help'] = 'اسم البنك الذي تتعامل معه ، على سبيل المثال Rabobank ، ING ،...';
$string['apply:bic'] = 'BIC / سويفت';
$string['apply:bic_help'] = 'BIC أو رمز سويفت';
$string['apply:button:addsignee'] = 'إضافة {no} الموقع (الموقعين) إلى النموذج';
$string['apply:city'] = 'مدينة';
$string['apply:city_help'] = 'المدينة التي توجد فيها المنظمة';
$string['apply:cocdocument'] = 'مقتطفات COC';
$string['apply:cocdocument_help'] = 'مقتطف من تسجيل غرفة التجارة الخاصة بك ، ونحن بحاجة إلى ذلك لأغراض التحقق من صحة.';
$string['apply:cocnumber'] = 'رقم COC';
$string['apply:cocnumber_help'] = 'رقم تسجيل غرفة التجارة الخاصة بك';
$string['apply:companyname'] = 'اسم المؤسسة';
$string['apply:companyname_help'] = 'اسم المؤسسة';
$string['apply:countrycode'] = 'رمز البلد';
$string['apply:countrycode_help'] = 'البلد الذي توجد فيه المنظمة';
$string['apply:cpp:error'] = 'خطأ في تبديل الدفع الكلاسيكي زائد: {$a}';
$string['apply:cpp:fail'] = 'فشل تبديل الدفع الكلاسيكي زائد';
$string['apply:cpp:success'] = 'تم تبديل الدفع الكلاسيكي زائد بنجاح';
$string['apply:email'] = 'عنوان البريد الإلكتروني';
$string['apply:email_help'] = 'عنوان البريد الإلكتروني. هذا مطلوب لتقديم طلب للحصول على PAYNL الحصول على اتصال معك بخصوص طلبك.';
$string['apply:fail'] = '<div><p>فشل التسجيل:</p><p>{$a->errcode}:<p>{$a->error}</p></p></div>';
$string['apply:firstname'] = 'الاسم الأول';
$string['apply:firstname_help'] = 'اسمك الأول';
$string['apply:gender'] = 'جنس';
$string['apply:gender:female'] = 'أنثى';
$string['apply:gender_help'] = 'جنسك';
$string['apply:gender:male'] = 'ذكر';
$string['apply:header:details'] = 'معلومات التسجيل';
$string['apply:header:paymentprofiles'] = 'طرق الدفع المطبقة على الطلب';
$string['apply:header:signees'] = 'توقيع إضافي اختياري للتطبيق';
$string['apply:housenumber'] = 'هوسنومبر';
$string['apply:housenumber_help'] = 'رقم منزل المنظمة';
$string['apply:iddocument'] = 'وثيقة الهوية';
$string['apply:iddocument_help'] = 'آخر نسخة من بطاقة الهوية الخاصة بك (جواز السفر أو بطاقة الهوية) ، أو نسخة من رخصة driver\'s الخاصة بك.';
$string['apply:information'] = '<div class="enrol-classicpay-info"><strong>معلومات هامة عن التطبيق. <br/> يرجى توخي الحذر لقراءة التعليمات بشكل جيد جدا قبل الشروع في تطبيق .</strong> <br/> <ul> <li>تأكد من ملء هذا النموذج لأفضل معرفتك والصدق. </li> <li>تحقق مرة أخرى من هذا النموذج قبل تقديمه. </li> <li>لاحظ حقيقة أن <b>جميع</b> الوثائق مطلوبة في الواقع لتطبيقك. </li> <li>سيؤدي تحميل كل مستند مطلوب إلى تسريع التطبيق الخاص بك. </li> <li>لن يتم إيقاف طلبك عند عدم تحميل المستندات المطلوبة. <br/> سوف تكون قادرا على البدء فورا ، شريطة أن يكون طلبك ناجحا<br/> ومع ذلك ، سوف نتصل بك فيما يتعلق بالوثائق المطلوبة وسوف لا يزال لديك لتزويدها. <br/> يؤدي عدم القيام بذلك ، أو أي نوع من إساءة المعاملة إلى تعليق حسابك. </li> <li>سيتم الإبلاغ عن أي إساءة استخدام أو إساءة استخدام إلى السلطات ويمكن أن يؤدي إلى إيقاف حسابك أو إدراجه في القائمة السوداء ، إما من قبلنا أو من قبل مزود خدمة الدفع. </li> <li>أي مؤشر على تزوير أو تزوير المستندات المطلوبة سيؤدي إلى إبلاغها إلى السلطات ، إما من قبلنا أو من قبل مزود خدمة الدفع. </li> <li><b><i>ما لم تتم الموافقة على جميع المستندات ، فلن يتم تحرير أموالك من قبل مزود خدمة الدفع. </i></b></li> </ul></div>';
$string['apply:invoiceinterval_help'] = 'كم مرة تريد معالجة الفواتير ؟';
$string['apply:languageid'] = 'معرف اللغة';
$string['apply:languageid_help'] = 'اللغة المفضلة لحسابك';
$string['apply:lastname'] = 'اسم العائلة';
$string['apply:lastname_help'] = 'اسم العائلة';
$string['apply:nav'] = 'تطبيق التاجر PAYNL.';
$string['apply:page:heading'] = 'التقدم بطلب للحصول على رمز التاجر باينل.';
$string['apply:paymentprofile'] = 'طريقة (طرق) الدفع';
$string['apply:phone'] = 'رقم الهاتف';
$string['apply:phone2'] = 'رقم هاتف بديل';
$string['apply:phone2_help'] = 'رقم الهاتف الثانوي إذا لم يكن هناك حاجة ، يمكنك ترك هذا فارغة';
$string['apply:phone_help'] = 'رقم الهاتف حيث يمكن الاتصال بك. سنحاول الاتصال بك إذا كانت هناك أي مشاكل تتعلق بالطلب';
$string['apply:sendemail_help'] = 'الإشارة إلى ما إذا كنت ترغب في تلقي بريد إلكتروني للتسجيل ونوع التسجيل.';
$string['apply:settlebalance_help'] = '???';
$string['apply:sitename'] = 'اسم الموقع';
$string['apply:sitename_help'] = 'اسم الموقع نحن بحاجة إلى هذا لأغراض تسجيل البرنامج.';
$string['apply:siteurl'] = 'رابط الموقع';
$string['apply:siteurl_help'] = 'نحن بحاجة إلى هذا لأغراض تسجيل البرنامج.';
$string['apply:street'] = 'شارع';
$string['apply:street_help'] = 'عنوان الشارع للمنظمة';
$string['apply:submit'] = 'تقديم الطلب';
$string['apply:success'] = '<div><p>تم استلام التسجيل ومعالجته بنجاح</p><p>{$a->info}</p>';
$string['apply:ubo'] = 'أوبو';
$string['apply:ubo_help'] = 'أوبو';
$string['apply:usecompanyauth_help'] = 'استخدام مصادقة المؤسسة ؟';
$string['apply:vatnumber'] = 'رقم ضريبة القيمة المضافة';
$string['apply:vatnumber_help'] = 'رقم التسجيل المحتمل لضريبة القيمة المضافة للمؤسسة';
$string['apply:zipcode'] = 'الرمز البريدي';
$string['apply:zipcode_help'] = 'الرمز البريدي للمنظمة';
$string['assignrole'] = 'تعيين دور';
$string['button:cppo:update'] = 'تحديث طرق الدفع';
$string['button:pay'] = 'دفع';
$string['checkcode'] = 'التحقق من رمز القسيمة';
$string['classicpay:config'] = 'تكوين الكلاسيكيالدفع';
$string['classicpay:createcoupon'] = 'إنشاء كوبونات';
$string['classicpay:deletecoupon'] = 'حذف الكوبونات';
$string['classicpay:editcoupon'] = 'تعديل الكوبونات';
$string['classicpay:manage'] = 'إدارة الدفع الكلاسيكي';
$string['classicpay:plus:description'] = '<div class="enrol-classicpay-info">عند طلب حساب Classicpay Plus ، يعني ذلك على نحو فعال you\'re تقديم طلب لإنشاء / طلب الفواتير. <br/> وهذا يجلب بعض التكاليف الإضافية ، ولكن لديه ميزة على حد سواء أنت والمستخدم النهائي سوف تتلقى تلقائيا فاتورة من خدمتنا عندما يتم شراء دورة. <br/> من خلال تمكين Classicpay Plus ، فإنك توافق معنا تلقائيًا على إرسال الفواتير لك 10 سنت ، بالإضافة إلى تكاليف المعاملات ، لكل معاملة. <br/> سيتم تقديم الفواتير لك بشكل دوري من قبلنا. سوف تتلقى فاتورة لعدد الفواتير التي تم إنشاؤها. التاريخ<br/> الأول لتوليد فاتورة هو الرائدة. هو isn\'t بالضرورة حالة عدد المعاملات في غضون فترة معينة هو نفس عدد الفواتير التي تم إنشاؤها بفوترة. </div>';
$string['classicpay:plus:status:error'] = 'خطأ أثناء التحقق من حساب classicpay plus: {$a}';
$string['classicpay:plus:status:invalid'] = 'ليس لديك حساب كلاسيكساب زائد';
$string['classicpay:plus:status:valid'] = 'لديك حساب كلاسيكساب زائد';
$string['classicpay:unenrol'] = 'إلغاء تسجيل المستخدمين';
$string['classicpay:unenrolself'] = 'إلغاء التسجيل الذاتي';
$string['cost'] = 'تكلفة التسجيل';
$string['couponcode'] = 'كوبونكود';
$string['couponcodeexists'] = 'رمز القسيمة موجود بالفعل';
$string['couponcodemissing'] = 'يجب تعيين كوبونكود';
$string['coupon:delete'] = 'حذف القسيمة';
$string['coupon:deleted'] = 'تم حذف الكوبون بنجاح';
$string['coupon:delete:warn'] = '<p>أنت على وشك إزالة قسيمة مع التفاصيل التالية. </p> <p><i>بالطبع: <i>{$a->course}<br/></i>كوبونكود: <i>{$a->code}<br/></i>الصلاحية:</i></p> <p> </p>';
$string['coupon:details'] = 'تفاصيل الكوبون';
$string['coupon:edit'] = 'تحرير القسيمة الموجودة';
$string['coupon:expired'] = 'انتهت صلاحية رمز القسيمة';
$string['coupon:invalid'] = 'رمز القسيمة غير صالح';
$string['coupon:invoice'] = 'إعادة طلب الفاتورة';
$string['coupon:new'] = 'إضافة قسيمة جديدة';
$string['coupon:newprice'] = 'الخصم: {$a->percentage}<br/>الخصم: RPHT2@testthistranslate.com<br/>+ السعر <b>الجديد:</b>';
$string['coupon:saved'] = 'تم إدراج الكوبون بنجاح';
$string['coupons:backtooverview'] = 'العودة إلى قائمة القسائم';
$string['coupon:status:active'] = 'نشيط';
$string['coupon:status:expired'] = 'منتهية الصلاحية';
$string['coupon:status:impending'] = 'وشيكة';
$string['coupon:status:maxused'] = 'ماكسيود';
$string['coupontype'] = 'نوع';
$string['coupontype:percentage'] = 'النسبة المئوية';
$string['coupontype:value'] = 'قيمة';
$string['coupon:updated'] = 'تم تحديث بيانات القسيمة بنجاح';
$string['cp:apply'] = 'طلب التاجر';
$string['cp:coupons'] = 'إدارة الكوبونات';
$string['cp:legal'] = 'معلومات المسؤولية';
$string['cppapply:disable'] = 'تعطيل Classicpay Plus';
$string['cppapply:enable'] = 'تمكين Classicpay Plus';
$string['cppapply:header'] = 'حالة حساب Classicpay Plus';
$string['cp:paynlconnection'] = 'معلومات خدمة Classicpay';
$string['cppoapply:header:paymentprofiles'] = 'طرق الدفع التي تم تكوينها';
$string['cppoapply:paymentprofiles:setting'] = '<div class="enrol-classicpay-info"><span style="color:red">*</span>تتطلب الطرق التالية توفير معلومات إضافية عن الحساب. <br/> عند اختيار هذه سوف تتلقى رسالة تأكيد بالبريد الإلكتروني التي يجب أن تخبرك we\'ll الحصول على اتصال معك بخصوص التفاصيل. <br/></div>';
$string['cppoapply:paymentprofiles:simple'] = '<div class="enrol-classicpay-info">الطرق المتاحة بحرية. يمكن تشغيل<br/> هذه الطرق أو إيقافها دون الحاجة إلى تفاصيل إضافية. </div>';
$string['cp:subscriptions'] = 'التسجيل';
$string['cp:transactions'] = 'المعاملات';
$string['currency'] = 'عملة';
$string['defaultrole'] = 'تعيين الدور الافتراضي';
$string['defaultrole_desc'] = 'حدد الدور الذي يجب تعيينه للمستخدمين أثناء تسجيل ClassicPay';
$string['enablecoupon'] = 'تمكين الكوبونات ؟';
$string['enablecoupon_help'] = 'تحقق من هذا الخيار لتمكين إدخال القسائم بشكل افتراضي في شاشة الدفع. يمكنك تمكينه أو تعطيله على مستوى مثيل التسجيل.';
$string['enabled'] = 'ممكّن';
$string['enabled_desc'] = 'حالة البوابة إذا كان هذا يمكن استخدامها لإنشاء معاملة';
$string['enrol:already'] = 'لقد تم تسجيلك بالفعل في الدورة: {$a->fullname}';
$string['enrolenddate'] = 'تاريخ الانتهاء';
$string['enrolenddate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل حتى هذا التاريخ فقط.';
$string['enrolenddaterror'] = 'لا يمكن أن يكون تاريخ انتهاء التسجيل قبل تاريخ البدء';
$string['enrol:fail'] = 'لم يتم تسجيلك في هذه الدورة.';
$string['enrol:fail:tx'] = 'حالة المعاملة الخاصة بك هي: {$a->statusname}.';
$string['enrol:ok'] = 'شكرا على شرائك ،<br> لقد تم تسجيلك الآن في الدورة: {$a->fullname}';
$string['enrolperiod'] = 'مدة التسجيل';
$string['enrolperiod_desc'] = 'المدة الافتراضية التي يكون فيها التسجيل صالحًا. إذا تم تعيينها إلى الصفر ، فإن مدة التسجيل ستكون غير محدودة بشكل افتراضي.';
$string['enrolperiod_help'] = 'مدة التسجيل صالحة ، بدءا من لحظة تسجيل المستخدم. في حالة الإعاقة ، تكون مدة التسجيل غير محدودة.';
$string['enrolstartdate'] = 'تاريخ البدء';
$string['enrolstartdate_help'] = 'إذا تم تمكين المستخدمين ، يمكن تسجيل المستخدمين من هذا التاريخ فصاعدا فقط.';
$string['entiresite'] = 'الموقع بأكمة/أي دورة';
$string['err:getserviceprofiles'] = 'خطأ في تحميل خيارات الدفع: {$a->error}';
$string['err:percentage-exceed'] = 'نسبة الخصم can\'t تتجاوز 100%';
$string['err:percentage-negative'] = 'النسبة المئوية للخصم can\'t تكون سلبية';
$string['err:setserviceprofiles'] = 'خطأ في تحديث خيارات الدفع: {$a->error}';
$string['err:value-negative'] = 'الخصم can\'t يكون سلبيا';
$string['event:payment:complete'] = 'اكتمل الدفع كلاسيكالدفع';
$string['event:payment:started'] = 'بدأ الدفع كلاسيكالدفع';
$string['expiredaction'] = 'إجراءات انتهاء مدة التسجيل';
$string['expiredaction_help'] = 'حدد الإجراء الذي يجب تنفيذه عند انتهاء مدة تسجيل المستخدم. يرجى ملاحظة أن بعض بيانات المستخدم والإعدادات يتم تطهيرها من الدورة أثناء عدم التسجيل في الدورة.';
$string['expirymessageenrolledbody'] = 'عزيزي {$a->user} ، هذا إشعار بأن تسجيلك في الدورة \'RPHT و @testthistranslatequote .com من المقرر أن تنتهي صلاحيته على. إذا كنت بحاجة إلى مساعدة ، يرجى الاتصال {$a->enroller}.';
$string['expirymessageenrolledsubject'] = 'إخطار انتهاء مدة التسجيل';
$string['expirymessageenrollerbody'] = 'التسجيل في الدورة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ستنتهي صلاحيته خلال الفترة التالية من قبل المستخدمين:';
$string['expirymessageenrollersubject'] = 'إخطار انتهاء مدة التسجيل';
$string['gettokentime'] = 'الوقت على واجهة برمجة التطبيقات عن بعد: {$a}';
$string['invoice:requested'] = 'تمت معالجة طلبك لمعالجة الفاتورة بنجاح';
$string['mailadmins'] = 'إعلام المشرف';
$string['mailstudents'] = 'إعلام الطلاب';
$string['mailteachers'] = 'إعلام المعلمين';
$string['maximum'] = 'الحد الأقصى';
$string['maxusage'] = 'الاستخدام الأقصى';
$string['maxusage_help'] = 'الحد الأقصى لعدد المرات التي يمكن استخدام رمز القسيمة هذا. <br/> إذا تم إدخال 0 ، فهذا يعني الاستخدام غير المحدود.';
$string['minimum'] = 'الحد الأدنى';
$string['name'] = 'اسم';
$string['nocost'] = 'لا توجد تكلفة مرتبطة بالتسجيل في هذه الدورة!';
$string['page:title:spapply'] = 'التقدم بطلب للحصول على تاجر PAYNL';
$string['paylogin'] = 'تسجيل الدخول إلى PAYNL';
$string['payment:cancelled'] = 'لقد ألغيت دفعتك للدورة: {$a->fullname}';
$string['paynlapitoken'] = 'رمز أبي باينل';
$string['paynlapitoken_desc'] = 'هناك حاجة إلى الرمز المميز للتواصل مع أبي باينل';
$string['paynlconn:remote:error'] = 'خطأ أثناء استدعاء أبي أبي عن بعد: {$a}';
$string['paynlmerchantid'] = 'معرف التاجر PAYNL';
$string['paynlmerchantid_desc'] = 'يجب تحديد هوية التاجر لتحديد التاجر على واجهة برمجة تطبيقات PAYNL';
$string['paynlserviceid'] = 'معرف خدمة PAYNL';
$string['paynlserviceid_desc'] = 'معرف الخدمة مطلوب لتحديد الخدمة على واجهة برمجة تطبيقات PAYNL';
$string['paynlsettings'] = 'إعدادات تاجر حساب PAYNL';
$string['paynlsettings_apply'] = '<a href="">التقدم بطلب للحصول على PAYNL</a>';
$string['paynlsettings_desc'] = 'أدناه سوف تحتاج إلى تعيين إعدادات التاجر PAYNL التي سوف تمكنك من تهيئة واستخدام المدفوعات.';
$string['percentage'] = 'النسبة المئوية';
$string['percentagemissing'] = 'يجب إعطاء النسبة المئوية';
$string['pluginname'] = 'كلاسيكباي';
$string['pluginname_desc'] = 'هذا البرنامج المساعد يسمح لك لشراء دورة مع بوابة PAYNL';
$string['promo'] = 'ClassicPay التسجيل المساعد لموودل';
$string['promodesc'] = 'هو مكتوب هذا البرنامج المساعد من قبل Sebsoft إدارة استضافة وتطوير البرمجيات (< a href = \' http://www.sebsoft.nl/\' target = \' _new\' > http://sebsoft.nl</a>). <br /><br />{$a}<br /><br />';
$string['purchase'] = 'دورة شراء';
$string['registrationcancelled'] = 'تم إلغاء التسجيل ، يتم الآن إعادة توجيهك إلى الصفحة الرئيسية.';
$string['setserviceprofiles:success'] = 'تم تحديث خيارات الدفع بنجاح:<br/>{$a}';
$string['settings'] = 'إعدادات';
$string['status'] = 'السماح بتسجيل ClassicPay';
$string['status_desc'] = 'السماح للمستخدمين باستخدام ClassicPay للتسجيل في دورة بشكل افتراضي.';
$string['task:process_pending_orders'] = 'مزامنة حالة أمر الدفع المعلقة في حال فوّتنا طلبات الاستبدال';
$string['task:request_invoices'] = 'مزامنة قائمة انتظار طلبات الفاتورة';
$string['task:sync_cpplus'] = 'مزامنة ما إذا كان لدينا حساب classicpay PLUS أم لا';
$string['th:action'] = 'الإجراء (الإجراءات)';
$string['th:code'] = 'رموز';
$string['th:cost'] = 'التكلفة';
$string['th:courseid'] = 'دورة';
$string['th:discount'] = 'خصم';
$string['th:maxusage'] = 'الحد الأقصى للاستخدام';
$string['th:numused'] = '#Used';
$string['th:paymentcreated'] = 'بدء المعاملة';
$string['th:paymentmodified'] = 'آخر تحديث';
$string['th:percentage'] = 'النسبة المئوية';
$string['th:rawcost'] = 'سعر الدورة';
$string['th:status'] = 'منزلة';
$string['th:txid'] = 'معرف المعاملة';
$string['th:type'] = 'نوع';
$string['th:user'] = 'مستخدم';
$string['th:validfrom'] = 'يسري العرض من';
$string['th:validto'] = 'يسري العرض على';
$string['th:value'] = 'قيمة';
$string['title:cancelpage'] = 'تم إلغاء الدفعة';
$string['title:couponedit'] = 'ClassicPay - تعديل القسيمة';
$string['title:couponmanager'] = 'إدارة القسائم';
$string['title:couponmanager:delete'] = 'مدير القسيمة - إزالة';
$string['title:couponmanager:details'] = 'تفاصيل مدير الكوبون';
$string['title:couponmanager:edit'] = 'مدير القسيمة - تحرير';
$string['title:enrolments'] = 'Classicpay - التسجيل';
$string['title:legal'] = 'Classicpay - معلومات المسؤولية';
$string['title:returnpage'] = 'حالة الدفع';
$string['title:service'] = 'Classicpay - معلومات الحساب';
$string['title:transactions'] = 'كلاسيكباي - المعاملات';
$string['validfrom'] = 'يسري العرض من';
$string['validfromhigherthanvalidto'] = 'صلاحية البيانات قد تجاوزت صلاحيتها حتى الآن';
$string['validfrommissing'] = 'يجب تحديد تاريخ بدء الصلاحية';
$string['validto'] = 'يسري العرض على';
$string['validtomissing'] = 'يجب تحديد تاريخ انتهاء الصلاحية';
$string['value'] = 'قيمة';
$string['valuemissing'] = 'يجب إعطاء قيمة';
$string['vat'] = 'ضريبة القيمة المضافة';
$string['vat_help'] = 'نسبة ضريبة القيمة المضافة من تكلفة الدورة (ملاحظة: تكلفة الدورة تشمل ضريبة القيمة المضافة).';
$string['warn:servicepage'] = '<div class="enrol-classicpay-warn">سيتم تنفيذ كل إجراء تقوم به في هذه الصفحة على خدمة Classicpay لدينا. <br/> احرص على قراءة التعليقات وفهمها بالكامل قبل المتابعة. </div>';

// Text not changed
