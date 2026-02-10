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
 * Language file.
 *
 * @package   theme_remui
 * @copyright 2016 Frédéric Massart
 * @copyright (c) 2020 WisdmLabs (https://wisdmlabs.com/) <support@wisdmlabs.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['advancedsettings'] = 'اعدادات متقدمة';
$string['backgroundimage'] = 'Background image';
$string['backgroundimage_desc'] = 'The image to display as a background of the site. The background image you upload here will override the background image in your theme preset files.';
$string['brandcolor'] = 'Brand colour';
$string['brandcolor_desc'] = 'The accent colour.';
$string['bootswatch'] = 'Bootswatch';
$string['bootswatch_desc'] = 'A bootswatch is a set of Bootstrap variables and css to style Bootstrap';
$string['choosereadme'] = '
<div class="about-remui-wrapper text-center">
    <div class="about-remui m-auto" style="max-width: 1000px;">
        <h1 class="text-center">Welcome To Edwiser RemUI</h1><br>
        <h5 class="text-muted">
        Edwiser RemUI is the new revolution in Moodle User Experience. It has been suitably designed
        to elevate e-learning with custom layouts, simplified navigation, content creation & customization option. <br><br>
        We\'re sure you will enjoy the remodeled look!
        </h5>
        <div class="text-center mt-50">
        <img src="' . $CFG->wwwroot . '/theme/remui/pix/screenshot.jpg" class="w-full" alt="Edwiser RemUI screen shot" style="max-width: 100%;"/>
        </div>
        <br><br>
        <div class="text-center">
            <div class="btn-group text-center" role="group" aria-label="...">
              <div class="btn-group mr-1" role="group">
                <a href="https://edwiser.helpscoutdocs.com/collection/78-edwiser-remui-theme" target="_blank" class="btn btn-primary btn-round">FAQ</a>
              </div>
              <div class="btn-group mr-1" role="group">
                <a href="https://edwiser.org/remui/documentation/" target="_blank" class="btn btn-primary btn-round">Documentation</a>
              </div>
              <div class="btn-group" role="group">
                <a href="https://edwiser.org/contact-us/" target="_blank" class="btn btn-primary btn-round">Support</a>
              </div>
            </div>
        </div>
        <br>
        <h1 class="text-center">Personalize Your Theme</h1>
        <h5 class="text-muted text-center">
            We understand that not every LMS is the same. We\'ll work with you to understand your needs, and design and develop a solution to meet your goals.
        </h5>
        <br><br>
        <div class="row wdm_generalbox">
            <div class="marketing-spots span3 col-lg-6 col-12">
                <div class="iconsquare">
                    <i class="fa fa-cogs"></i>
                </div>
                <div class="iconbox-content">
                    <h4>Theme Customization</h4>
                </div>
            </div>
            <div class="marketing-spots span3 col-lg-6 col-12">
                <div class="iconsquare">
                    <i class="fa fa-edit"></i>
                </div>
                <div class="iconbox-content">
                    <h4>Functionality Development</h4>
                </div>
            </div>
            <br>
            <div class="marketing-spots span3 col-lg-6 col-12">
                <div class="iconsquare">
                    <i class="fa fa-link"></i>
                </div>
                <div class="iconbox-content">
                    <h4>API Integration</h4>
                </div>
            </div>
            <div class="marketing-spots span3 col-lg-6 col-12">
                <div class="iconsquare">
                    <i class="fa fa-life-ring"></i>
                </div>
                <div class="iconbox-content">
                    <h4>LMS Consultancy</h4>
                </div>
            </div>
        </div>
        <br>
        <br>
        <div class="text-center">
            <a class="btn btn-primary btn-lg" target="_blank" href="https://edwiser.org/contact-us/">Contact Us</a>&nbsp;&nbsp;
        </div>
    </div>
</div>
<br />';
$string['aboutremui'] = 'عن RemUI';
$string['currentinparentheses'] = '(الحالي)';
$string['configtitle'] = 'Edwiser RemUI';
$string['fontsize'] = 'حجم الخطوط الأساسية للموضوع';
$string['fontsize_desc'] = 'أدخل حجم الخط %';
$string['nobootswatch'] = 'لا شئ';
$string['pluginname'] = 'Edwiser RemUI';
$string['presetfiles'] = 'ملفات إضافية موضوعة مسبقًا';
$string['presetfiles_desc'] = 'يمكن استخدام ملفات الإعداد المسبق لتغيير مظهر النسق بشكل كبير. راجع <a href="https://docs.moodle.org/dev/remui_Presets"> إعدادات remui المسبقة </a> للحصول على معلومات حول إنشاء ملفات الضبط المسبق الخاصة بك ومشاركتها ، واطلع على <a href = "http: // moodle.net/remui "مستودع الإعداد المسبق" </a> للإعدادات المسبقة التي شاركها الآخرون.';
$string['preset'] = 'الإعداد المسبق للموضوع';
$string['preset_desc'] = 'اختر إعدادًا مسبقًا لتغيير مظهر النسق على نطاق واسع.';
$string['privacy:metadata'] = 'لا يقوم موضوع remui بتخزين أي بيانات شخصية حول أي مستخدم.';
$string['rawscss'] = 'SCSS الخام';
$string['rawscss_desc'] = 'استخدم هذا الحقل لتوفير رمز SCSS أو CSS الذي سيتم إدخاله في نهاية ورقة الأنماط.';
$string['rawscsspre'] = 'SCSS الأولية الخام';
$string['rawscsspre_desc'] = 'في هذا الحقل ، يمكنك توفير رمز تهيئة SCSS ، وسيتم إدخاله قبل أي شيء آخر. ستستخدم هذا الإعداد في معظم الأحيان لتعريف المتغيرات.';
$string['region-side-pre'] = 'يمين';
$string['region-side-top'] = 'أعلى';
$string['region-side-bottom'] = 'أسفل';
$string['privacy:metadata:preference:draweropennav'] = 'تفضيل المستخدم/ين لإخفاء أو إظهار قائمة التنقل في الدرج.';
$string['privacy:drawernavclosed'] = 'Tالتفضيل الحالي لدرج التنقل مغلق.';
$string['privacy:drawernavopen'] = 'التفضيل الحالي لدرج التنقل مفتوح.';
$string['cachedef_courses'] = 'ذاكرة التخزين المؤقت للمواد';
$string['cachedef_guestcourses'] = 'ذاكرة التخزين المؤقت لمواد الضيوف';
$string['cachedef_updates'] = 'ذاكرة التخزين المؤقت للتحديثات';


// Course view preference.
$string['privacy:metadata:preference:course_view_state'] = 'نوع العرض الذي يفضله المستخدم لقائمة المواد';
$string['course_view_state_description_grid'] = 'لعرض المواد في شكل شبكة';
$string['course_view_state_description_list'] = 'لعرض المواد في شكل قائمة';

// Course view preference.
$string['privacy:metadata:preference:viewCourseCategory'] = 'نوع العرض الذي يفضله المستخدم لقائمة المواد';
$string['viewCourseCategory_grid'] = 'لعرض المواد في شكل شبكة';
$string['viewCourseCategory_list'] = 'لعرض المواد في شكل قائمة';

// Aside right view preference.
$string['privacy:metadata:preference:aside_right_state'] = 'ما إذا كان يجب إبقاء البلوك الجانبي الموجود على اليمين مفتوح أو مثبت في موضعه';
$string['aside_right_state_'] = 'لعرض البلوك الجانبي على اليمين كما لو كان مفتوح'; // Blank value.
$string['aside_right_state_overrideaside'] = 'لعرض البلوك الجانبي على اليمين كما لو كان مثبت'; // Overrideaside.

// Menu view preference.
$string['privacy:metadata:preference:menubar_state'] = 'نوع العرض الذي يفضله المستخدم لشريط القائمة';
$string['menubar_state_fold'] = 'لعرض شريط القائمة مطوي';
$string['menubar_state_unfold'] = 'لعرض شريط القائمة غير مطوي';
$string['menubar_state_open'] = 'لعرض شريط القوائم مفتوح';
$string['menubar_state_hide'] = 'لعرض شريط القوائم مخفي';

// Profile Page.
$string['administrator'] = 'مدير';
$string['contacts'] = 'جهات الاتصال';
$string['blogentries'] = 'إدخالات المدونة';
$string['discussions'] = 'المناقشات';
$string['aboutme'] = 'معلومات عني';
$string['courses'] = 'المواد';
$string['interests'] = 'الإهتمامات';
$string['institution'] = 'القسم والمؤسسة';
$string['location'] = 'الموقع';
$string['description'] = 'الوصف';
$string['editprofile'] = 'تعديل الملف الشخصي';
$string['start_date'] = 'تاريخ البدأ';
$string['complete'] = 'إكمال';
$string['surname'] = 'الاسم الأخير';
$string['actioncouldnotbeperformed'] = 'لا يمكن تنفيذ الإجراء!';
$string['enterfirstname'] = 'يرجى إدخال الاسم الأول الخاص بك.';
$string['enterlastname'] = 'يرجى إدخال الاسم الأخير الخاص بك.';
$string['enteremailid'] = 'يرجى إدخال معرف البريد الإلكتروني الخاص بك.';
$string['enterproperemailid'] = 'يرجى ادخال معرف بريد الكتروني صحيح.';
$string['detailssavedsuccessfully'] = 'تم حفظ التفاصيل بنجاح!';
$string['forgotpassword'] = 'هل نسيت كلمة السر؟';

// Left Navigation Drawer.
$string['createarchivepage'] = 'صفحة أرشيف المواد';
$string['createanewcourse'] = 'أنشئ مادة جديدة';
$string['remuisettings'] = 'RemUI Settings';

// Right Navigation Drawer.
$string['navbartype'] = 'لون شريط التنقل';
$string['sidebarcolor'] = 'لون الشريط الجانبي';
$string['sitecolor'] = 'لون الموقع';
$string['applysitewide'] = 'يطبق على مستوى الموقع';
$string['applysitecolor'] = 'تطبيق لون الموقع';
$string['sidebarpinned'] = 'الشريط الجانبي مثبت.';
$string['sidebarunpinned'] = 'الشريط الجانبي غير مثبت.';
$string['pinsidebar'] = 'تثبيت الشريط الجانبي';
$string['unpinsidebar'] = 'قم بإلغاء تثبيت الشريط الجانبي';
$string['primary'] = 'أساسي';
$string['brown'] = 'بُني';
$string['cyan'] = 'ازرق سماوي';
$string['green'] = 'اخضر';
$string['grey'] = 'رمادي';
$string['indigo'] = 'نيلي';
$string['orange'] = 'برتقالي';
$string['pink'] = 'وردي';
$string['purple'] = 'بنفسجي';
$string['red'] = 'احمر';
$string['teal'] = 'تركواز';
$string['custom-color'] = 'لون مخصص';
$string['dark'] = 'داكن';
$string['light'] = 'فاتح';

// General Settings.
$string['generalsettings'] = 'الاعدادات العامة';
$string['enableannouncement'] = "تفعيل الإعلان على مستوى الموقع";
$string['enableannouncementdesc'] = "تفعيل الإعلان على مستوى الموقع لكل المستخدمين.";
$string['enabledismissannouncement'] = "تفعيل إعلان قابل للرفض على مستوى الموقع";
$string['enabledismissannouncementdesc'] = "في حالة التمكين ، اسمح للمستخدمين برفض الإعلان.";

$string['announcementtext'] = "إعلان";
$string['announcementtextdesc'] = "سيتم عرض رسالة إعلان على مستوى الموقع.";
$string['announcementtype'] = "نوع الإعلان";
$string['announcementtypedesc'] = "اختر نوع الإعلان لعرض لون مختلف لخلفية الإعلان.";
$string['typeinfo'] = "معلومات";
$string['typedanger'] = "عاجل";
$string['typewarning'] = "تحذير";
$string['typesuccess'] = "نجاح";
$string['enablerecentcourses'] = 'تمكين المواد الأخيرة';
$string['enablerecentcoursesdesc'] = 'في حالة التمكين ، سيتم عرض القائمة المنسدلة للمواد الحديثة في العنوان.';
$string['enableheaderbuttons'] = 'إظهار أزرار العنوان في القائمة المنسدلة';
$string['enableheaderbuttonsdesc'] = 'يتم تحويل جميع الأزرار التي يتم عرضها في العنوان إلى قائمة منسدلة واحدة.';
$string['mergemessagingsidebar'] = 'دمج لوحة الرسائل';
$string['mergemessagingsidebardesc'] = 'دمج لوحة الرسائل في الشريط الجانبي الأيمن';
$string['courseperpage'] = 'المواد في الصفحة';
$string['courseperpagedesc'] = 'عدد المواد التي سيتم عرضها في الصفحات على صفحة أرشيف االمادة.';
$string['none'] = 'لا شئ';
$string['fade'] = 'تبهت';
$string['slide-top'] = 'الانزلاق للأعلى';
$string['slide-bottom'] = 'الانزلاق للأسفل';
$string['slide-right'] = 'الانزلاق لليمين';
$string['scale-up'] = 'توسيع نطاق';
$string['scale-down'] = 'تضييق نطاق';
$string['courseanimation'] = 'حركة بطاقة المادة';
$string['courseanimationdesc'] = 'حدد حركة بطاقة المادة لتظهر على صفحة أرشيف المادة';
$string['enablenewcoursecards'] = 'تخطيطات بطاقة المادة';
$string['enablenewcoursecardsdesc'] = 'حدد تخطيط بطاقة المادة لتظهر في صفحة أرشيف المادة.';
$string['activitynextpreviousbutton'] = 'تمكين زر النشاط التالي والسابق';
$string['activitynextpreviousbuttondesc'] = 'عند التمكين ، سيظهر زر النشاط التالي والسابق في صفحة النشاط الفردي للتبديل بين الأنشطة';
$string['disablenextprevious'] = 'تعطيل';
$string['enablenextprevious'] = 'تفعيل';
$string['enablenextpreviouswithname'] = 'تفعيل مع اسم النشاط';
$string['logoorsitename'] = 'اختر صيغة شعار الموقع';
$string['logoorsitenamedesc'] = 'الشعار - سيتم عرض الشعار فقط ؛ <br /> Icon + sitename - سيظهر رمز مع اسم الموقع. <br/> اسم الموقع مع الشعار - سيتم عرض اسم الموقع والشعار (تخطيط رأس الصفحة رمز أعلى القائمة السفلية فقط)';
$string['onlylogo'] = 'الشعار فقط';
$string['iconsitename'] = 'الرمز واسم الموقع';
$string['logo'] = 'شعار';
$string['logodesc'] = 'يمكنك إضافة الشعار ليتم عرضه على رأس الصفحة. ملحوظة - الارتفاع المفضل هو 50 بكسل. إذا كنت ترغب في التخصيص ، فيمكنك القيام بذلك من مربع CSS المخصص.';
$string['logomini'] = 'الشعار مُصغر';
$string['logominidesc'] = 'يمكنك إضافة الشعار مُصغر ليتم عرضه على رأس الصفحة عند طي الشريط الجانبي. ملحوظة - الارتفاع المفضل هو 50 بكسل. إذا كنت ترغب في التخصيص ، فيمكنك القيام بذلك من مربع CSS المخصص.';
$string['siteicon'] = 'رمز الموقع';
$string['siteicondesc'] = 'ليس لديك شعار؟ يمكنك اختيار واحد من هذه <a href="https://fontawesome.com/v4.7.0/cheatsheet/" target="_new"> <b style = "color: # 17a2b8! important"> القائمة </ b> </a>. <br /> أدخل النص بعد "fa-".';
$string['customcss'] = 'CSS مخصص';
$string['customcssdesc'] = 'يمكنك تخصيص CSS من مربع النص أعلاه. ستنعكس التغييرات على جميع صفحات موقعك.';
$string['favicon'] = 'الرمز المفضل';
$string['favicosize'] = 'الحجم المتوقع 16 × 16 بكسل';
$string['favicondesc'] = '"الرمز المفضل" لموقعك. هنا ، يمكنك إدخال الرمز المفضل لموقعك.';
$string['fontselect'] = 'محدد نوع الخط';
$string['fontselectdesc'] = 'اختر من بين أنواع الخطوط القياسية أو أنواع <a href="https://fonts.google.com/" target="_new"> خطوط الويب من Google </a>. يرجى حفظ لإظهار الخيارات لاختيارك. ملاحظة: إذا تم ضبط خط Customizer على Standard ، فسيتم تطبيق خط الويب الخاص بـ Google.';
$string['fonttypestandard'] = 'الخط القياسي';
$string['fonttypegoogle'] = 'خط ويب Google';
$string['fontname'] = 'خط الموقع';
$string['fontnamedesc'] = 'أدخل الاسم الدقيق للخط لاستخدامه في موودل.';
$string['googleanalytics'] = 'معرف تتبع Google Analytics';
$string['googleanalyticsdesc'] = 'يرجى إدخال معرف تتبع Google Analytics الخاص بك لتمكين التحليلات على موقع الويب الخاص بك. يجب أن يكون تنسيق معرف التتبع مثل [UA-XXXXX-Y]. <br/> يُرجى العلم أنه من خلال تضمين هذا الإعداد ، سترسل البيانات إلى Google Analytics وعليك التأكد من تحذير المستخدمين بشأن هذا الأمر. لا يقوم منتجنا بتخزين أي من البيانات التي يتم إرسالها إلى Google Analytics.';
$string['enablecoursestats'] = 'تمكين إحصائيات المادة';
$string['enablecoursestatsdesc'] = 'في حالة التمكين ، سيرى المسؤول والمديرون والمدرسون إحصاءات المستخدم المتعلقة بالمادة المسجلة في صفحة المادة الواحدة.';
$string['enabledictionary'] = 'تفعيل القاموس';
$string['enabledictionarydesc'] = 'في حالة التفعيل ، سيتم تنشيط ميزة القاموس والتي ستظهر معنى النص المحدد في النافذة المنبثقة.';
$string['more'] = 'المزيد ...';


// Frontpage Old String
// Home Page Settings.
$string['homepagesettings'] = 'إعدادات الصفحة الرئيسية';
$string['frontpagedesign'] = 'تصميم الصفحة الأولى';
$string['frontpagedesigndesc'] = 'تفعيل Legacy Builder أو Edwiser RemUI Homepage Builder';
$string['frontpagechooser'] = 'اختر تصميم الصفحة الأولى';
$string['frontpagechooserdesc'] = 'اختر تصميم الصفحة الأولى الخاصة بك.';
$string['frontpagedesignold'] = 'الافتراضي: Legacy Homepage Builder';
$string['frontpagedesignolddesc'] = 'لوحة تحكم افتراضية مثل السابقة.';
$string['frontpagedesignnew'] = 'تصميم جديد';
$string['frontpagedesignnewdesc'] = 'تصميم جديد بأقسام متعددة. يمكنك تكوين الأقسام بشكل فردي على الصفحة الأولى.';
//$string['newhomepagedescription'] = 'انقر فوق \ 'Site Home \' من شريط التنقل للانتقال إلى \ 'Homepage Builder \' وإنشاء الصفحة الرئيسية الخاصة بك';
$string['frontpageloader'] = 'تحميل صورة جاري التحميل للصفحة الأولى';
$string['frontpageloaderdesc'] = 'هذا يستبدل صورة جاري التحميل الافتراضية بصورتك';
$string['frontpageimagecontent'] = 'محتوى العنوان';
$string['frontpageimagecontentdesc'] = ' يتعلق هذا القسم بالجزء العلوي من صفحتك الأولى.';
$string['frontpageimagecontentstyle'] = 'شكل';
$string['frontpageimagecontentstyledesc'] = 'يمكنك الاختيار بين ثابت وشريط تمرير.';
$string['staticcontent'] = 'ثابت';
$string['slidercontent'] = 'شريط تمرير';
$string['addtext'] = 'أضف نص';
$string['defaultaddtext'] = 'التعليم هو مسار تم اختباره عبر الزمن لتحقيق التقدم.';
$string['addtextdesc'] = 'يمكنك هنا إضافة النص ليتم عرضه في الصفحة الأولى ، ويفضل أن يكون بتنسيق HTML.';
$string['uploadimage'] = 'تحميل الصورة';
$string['uploadimagedesc'] = 'يمكنك تحميل الصورة كمحتوى للشريحة';
$string['video'] = 'كود iframe المضمن';
$string['videodesc'] = ' هنا ، يمكنك إدخال رمز iframe المضمن للفيديو المراد تضمينه.';
$string['contenttype'] = 'اختر نوع المحتوى';
$string['contentdesc'] = 'يمكنك الاختيار بين الصورة أو إعطاء رابط الفيديو.';
$string['imageorvideo'] = 'صورة/فيديو';
$string['image'] = 'صورة';
$string['videourl'] = 'رابط فيديو';
$string['slideinterval'] = 'الفاصل الزمني للشرائح';
$string['slideintervalplaceholder'] = 'عدد صحيح موجب بالملي ثانية.';
$string['slideintervaldesc'] = 'يمكنك ضبط وقت الانتقال بين الشرائح. إذا كانت هناك شريحة واحدة ، فلن يكون لهذا الخيار أي تأثير. إذا كان الفاصل الزمني غير صالح (فارغ | 0 | أقل من 0) فإن الفاصل الزمني الافتراضي هو 5000 مللي ثانية.';
$string['slidercount'] = 'عدد الشرائح';
$string['slidercountdesc'] = '';
$string['one'] = '1';
$string['two'] = '2';
$string['three'] = '3';
$string['four'] = '4';
$string['five'] = '5';
$string['eight'] = '8';
$string['twelve'] = '12';
$string['slideimage'] = 'تحميل الصور لشريط التمرير';
$string['slideimagedesc'] = 'يمكنك تحميل صورة كمحتوى لهذه الشريحة.';
$string['sliderurl'] = 'إضافة رابط إلى زر شريط التمرير';
$string['slidertext'] = 'أضف نص شريط التمرير';
$string['defaultslidertext'] = '';
$string['slidertextdesc'] = 'يمكنك ادخال محتوى النص لهذه الشريحة. يفضل أن يكون ذلك بتنسيق HTML.';
$string['sliderbuttontext'] = 'زر إضافة نص على الشريحة';
$string['sliderbuttontextdesc'] = 'يمكنك إضافة نص إلى الزر الموجود في هذه الشريحة.';
$string['sliderurldesc'] = 'يمكنك إدخال رابط الصفحة التي سيتم إعادة توجيه المستخدم إليها بمجرد النقر على الزر.';
$string['sliderautoplay'] = 'قم بتعيين التشغيل التلقائي لشريط التمرير ';
$string['sliderautoplaydesc'] = 'اختر "نعم" إذا كنت تريد الانتقال التلقائي في عرض الشرائح الخاص بك.';
$string['true'] = 'نعم';
$string['false'] = 'لا';
$string['frontpageblocks'] = 'المحتوى';
$string['frontpageblocksdesc'] = 'يمكنك إدخال عنوان للمحتوى الخاص بك';
$string['frontpageblockdisplay'] = 'قسم نبذة عنا';
$string['frontpageblockdisplaydesc'] = 'يمكنك إظهار أو إخفاء قسم "نبذة عنا" ، كما يمكنك إظهار قسم "نبذة عنا" بتنسيق الشبكة';
$string['donotshowaboutus'] = 'لا تعرض';
$string['showaboutusinrow'] = 'عرض القسم على شكل صف';
$string['showaboutusingridblock'] = 'عرض القسم على شكل شبكة ';

// About Us.
$string['frontpageaboutus'] = 'الصفحة الأولى بنذة عنا';
$string['frontpageaboutusdesc'] = 'هذا القسم للصفحة الأولى نبذة عنا';
$string['frontpageaboutustitledesc'] = 'أضف عنوانًا إلى قسم "نبذة عنا"';
$string['frontpageaboutusbody'] = 'وصف المحتوى لقسم نبذة عنا';
$string['frontpageaboutusbodydesc'] = 'وصف مختصر لهذا القسم';
$string['enablesectionbutton'] = 'تفعيل الأزرار في الأقسام';
$string['enablesectionbuttondesc'] = 'تفعيل الأزرار الموجودة في أقسام المحتوى.';
$string['sectionbuttontextdesc'] = 'أدخل النص الخاص بالزر في هذا القسم.';
$string['sectionbuttonlinkdesc'] = 'أدخل الرابط الخاص بهذا القسم.';
$string['frontpageblocksectiondesc'] = 'أضف عنوان لهذا القسم.';

// Block section 1.
$string['frontpageblocksection1'] = 'عنوان النص الأساسي للقسم الأول';
$string['frontpageblockdescriptionsection1'] = 'وصف المحتوى للقسم الأول';
$string['frontpageblockiconsection1'] = 'رمز Font-Awesome للقسم الأول';
$string['sectionbuttontext1'] = 'نص الزر للقسم الأول';
$string['sectionbuttonlink1'] = 'رابط URL للقسم الأول';

// Block section 2.
$string['frontpageblocksection2'] = 'عنوان النص الأساسي للقسم الثاني';
$string['frontpageblockdescriptionsection2'] = 'وصف المحتوى للقسم الثاني';
$string['frontpageblockiconsection2'] = 'رمز Font-Awesome للقسم الثاني';
$string['sectionbuttontext2'] = 'نص الزر للقسم الثاني';
$string['sectionbuttonlink2'] = 'رابط URL للقسم الثاني';

// Block section 3.
$string['frontpageblocksection3'] = 'عنوان النص الأساسي للقسم الثالث';
$string['frontpageblockdescriptionsection3'] = 'وصف المحتوى للقسم الثالث';
$string['frontpageblockiconsection3'] = 'رمز Font-Awesome للقسم الثالث';
$string['sectionbuttontext3'] = 'نص الزر للقسم الثالث';
$string['sectionbuttonlink3'] = 'رابط URL للقسم الثالث';


// Block section 4.
$string['frontpageblocksection4'] = 'عنوان النص الأساسي للقسم الرابع';
$string['frontpageblockdescriptionsection4'] = 'وصف المحتوى للقسم الرابع';
$string['frontpageblockiconsection4'] = 'رمز Font-Awesome للقسم الرابع';
$string['sectionbuttontext4'] = 'نص الزر للقسم الرابع';
$string['sectionbuttonlink4'] = 'رابط URL للقسم الرابع';
$string['defaultdescriptionsection'] = 'استفد تمامًا من التقنيات في الوقت المناسب عبر سيناريوهات الشركة.';
$string['frontpagetestimonial'] = 'تزكية على صفحتها الأولى';
$string['frontpagetestimonialdesc'] = 'قسم التزكية في الصفحة الأولى';
$string['enablefrontpageaboutus'] = 'تفعيل قسم التزكية';
$string['enablefrontpageaboutusdesc'] = 'تفعيل قسم التزكية في الصفحة الأولى.';
$string['frontpageaboutusheading'] = 'عنوان التزكية';
$string['frontpageaboutusheadingdesc'] = 'العنوان الخاص بنص العنوان الافتراضي للقسم';
$string['frontpageaboutustext'] = 'نص التزكية';
$string['frontpageaboutustextdesc'] = 'أدخل نص التزكية للصفحة الأولى.';
$string['frontpageaboutusdefault'] = '<p class="lead">هذا النص هو مثال لنص يمكن أن يستبدل في نفس المساحة، لقد تم توليد هذا النص من مولد النص العربى، حيث يمكنك أن تولد مثل هذا النص أو العديد من النصوص الأخرى إضافة إلى زيادة عدد الحروف.</p>';
$string['testimonialcount'] = 'عداد التزكيات';
$string['testimonialcountdesc'] = 'عدد التزكيات التي سيتم عرضها.';
$string['testimonialimage'] = 'صورة التزكية';
$string['testimonialimagedesc'] = 'عرض صورة الشخص مع التزكية';
$string['testimonialname'] = 'Person Name';
$string['testimonialnamedesc'] = 'Name of person';
$string['testimonialdesignation'] = 'Person Designation';
$string['testimonialdesignationdesc'] = 'Person\'s designation.';
$string['testimonialtext'] = 'شهادة الشخص';
$string['testimonialtextdesc'] = 'ما يقوله الشخص';
$string['frontpageblockimage'] = 'تحميل صورة';
$string['frontpageblockimagedesc'] = 'يمكنك تحميل صورة كمحتوى لهذا.';
$string['frontpageblockiconsectiondesc'] = 'يمكنك اختيار أي رمز من هذه <a href="https://fontawesome.com/v4.7.0/cheatsheet/" target="_new"> القائمة </a>. فقط أدخل النص بعد "fa-". ';
$string['frontpageblockdescriptionsectiondesc'] = 'وصف مختصر عن العنوان.';

// Footer Page Settings.
$string['footersettings'] = 'إعدادات تذييل الصفحة';
$string['socialmedia'] = 'إعدادات وسائل التواصل الاجتماعي';
$string['socialmediadesc'] = 'أدخل روابط وسائل التواصل الاجتماعي الخاصة بموقعك.';
$string['facebooksetting'] = 'اعدادات الفيسبوك';
$string['facebooksettingdesc'] = 'أدخل رابط صفحة الفيسبوك الخاصة بموقعك. على سبيل المثال. https://www.facebook.com/pagename';
$string['twittersetting'] = 'اعدادات تويتر';
$string['twittersettingdesc'] = 'أدخل رابط صفحة موقع تويتر الخاص بك. على سبيل المثال. https://www.twitter.com/pagename';
$string['linkedinsetting'] = 'اعدادات لينكد إن';
$string['linkedinsettingdesc'] = 'أدخل رابط صفحة لينكد إن الخاصة بموقعك. على سبيل المثال. https://www.linkedin.com/in/pagename';
$string['gplussetting'] = 'اعدادات جوجل بلس';
$string['gplussettingdesc'] = 'أدخل رابط صفحة جوجل بلس الخاصة بموقعك. على سبيل المثال. https://plus.google.com/pagename';
$string['youtubesetting'] = 'اعدادات يوتيوب';
$string['youtubesettingdesc'] = 'أدخل رابط صفحة موقع يوتيوب الخاص بك. على سبيل المثال. https://www.youtube.com/channel/UCU1u6QtAAPJrV0v0_c2EISA';
$string['instagramsetting'] = 'اعدادات انستجرام';
$string['instagramsettingdesc'] = 'أدخل رابط صفحة انستجرام الخاصة بموقعك. على سبيل المثال. https://www.instagram.com/name';
$string['pinterestsetting'] = 'إعدادات Pinterest';
$string['pinterestsettingdesc'] = 'أدخل رابط صفحة موقع Pinterest الخاص بك. على سبيل المثال. https://www.pinterest.com/name';
$string['quorasetting'] = 'إعدادات Quora';
$string['quorasettingdesc'] = 'أدخل رابط صفحة Quora الخاص بموقعك. على سبيل المثال. https://www.quora.com/name';
$string['footerbottomtext'] = 'نص التذييل أسفل اليسار';
$string['footerbottomlink'] = 'رابط التذييل أسفل اليسار';
$string['footerbottomlinkdesc'] = 'أدخل الرابط الخاص بالقسم السفلي الأيسر من التذييل. على سبيل المثال. http://www.yourcompany.com';
$string['footercolumn1heading'] = 'محتوى التذييل للعمود الأول (على اليسار)';
$string['footercolumn1headingdesc'] = 'يتعلق هذا القسم بالجزء السفلي (العمود 1) من صفحتك الأولى.';
$string['footercolumn1title'] = 'عنوان عمود التذييل الأول';
$string['footercolumn1titledesc'] = 'أضف عنوان لهذا العمود.';
$string['footercolumn1customhtml'] = 'HTML مخصص';
$string['footercolumn1customhtmldesc'] = 'يمكنك تخصيص HTML لهذا العمود باستخدام مربع النص المذكور أعلاه.';
$string['footercolumn2heading'] = 'محتوى التذييل للعمود الثاني (الأوسط)';
$string['footercolumn2headingdesc'] = 'يتعلق هذا القسم بالجزء السفلي (العمود 2) من صفحتك الأولى.';
$string['footercolumn2title'] = 'عنوان عمود التذييل الثاني';
$string['footercolumn2titledesc'] = 'أضف عنوان لهذا العمود.';
$string['footercolumn2customhtml'] = 'HTML مخصص';
$string['footercolumn2customhtmldesc'] = 'يمكنك تخصيص HTML لهذا العمود باستخدام مربع النص المذكور أعلاه.';
$string['footercolumn3heading'] = 'محتوى التذييل للعمود الثالث (على اليمين)';
$string['footercolumn3headingdesc'] = 'يتعلق هذا القسم بالجزء السفلي (العمود 3) من صفحتك الأولى.';
$string['footercolumn3title'] = 'عنوان عمود التذييل الثالث';
$string['footercolumn3titledesc'] = 'أضف عنوان لهذا العمود.';
$string['footercolumn3customhtml'] = 'HTML مخصص';
$string['footercolumn3customhtmldesc'] = 'يمكنك تخصيص HTML لهذا العمود باستخدام مربع النص المذكور أعلاه.';
$string['footerbottomheading'] = 'إعداد أسفل التذييل';
$string['footerbottomdesc'] = 'هنا يمكنك تحديد الرابط الخاص بك الذي تريد إدخاله في القسم السفلي من التذييل';
$string['footerbottomtextdesc'] = 'إضافة نص إلى إعداد "أسفل التذييل".';
$string['poweredbyedwiser'] = 'Powered by Edwiser';
$string['poweredbyedwiserdesc'] = 'Uncheck to remove  \'Powered by Edwiser\' from your site.';

// Login Page Settings.
$string['loginsettings'] = 'إعدادات صفحة تسجيل الدخول';
$string['navlogin_popup'] = 'تفعيل نافذة تسجيل الدخول المنبثقة';
$string['navlogin_popupdesc'] = 'قم بتمكين نافذة تسجيل الدخول المنبثقة لتسجيل الدخول بسرعة دون إعادة التوجيه إلى صفحة تسجيل الدخول.';
$string['loginsettingpic'] = 'تحميل صورة الخلفية';
$string['loginsettingpicdesc'] = 'تحميل الصورة كخلفية لنموذج تسجيل الدخول.';
$string['signuptextcolor'] = 'لون وصف التسجيل';
$string['signuptextcolordesc'] = 'حدد لون النص لوصف صفحة التسجيل.';
$string['left'] = "الجهة اليسرى";
$string['right'] = "الجهة اليمنى";
$string['remember_me'] = "تذكرني";
$string['brandlogopos'] = "إظهار الشعار في صفحة تسجيل الدخول";
$string['brandlogoposdesc'] = "في حالة التفعيل ، سيظهر الشعار على الشريط الجانبي الأيمن أعلى نموذج تسجيل الدخول.";
$string['brandlogotext'] = "وصف الموقع";
$string['brandlogotextdesc'] = "أضف نصًا لوصف الموقع الذي سيتم عرضه في صفحة تسجيل الدخول والاشتراك. اترك هذا فارغًا إذا كنت لا تريد وضع أي وصف.";
$string['loginpagelayout'] = 'تخطيط صفحة تسجيل الدخول';
$string['loginpagelayoutdesc'] = '';
$string['centerlayout'] = 'مخطط مركزي';
$string['overlaylayout'] = 'مخطط التراكب الأيمن';

// License Settings.
$string['licensenotactive'] = '<strong> تنبيه! </ strong> لم يتم تنشيط الترخيص ، يرجى <strong> تنشيط </ strong> الترخيص في إعدادات RemUI.';
$string['licensenotactiveadmin'] = '<strong> تنبيه! </ strong> الترخيص غير مفعل ، يرجى <strong> تفعيل </ strong> الترخيص <a href="'.$CFG-> wwwroot. '/ admin / settings.php؟ section = themeettingremui # remuilicensestatus "> هنا </a>.';
$string['activatelicense'] = 'تفعيل الترخيص';
$string['deactivatelicense'] = 'تعطيل الترخيص';
$string['renewlicense'] = 'تجديد الترخيص';
$string['deactivated'] = 'معطل';
$string['active'] = 'مفعل';
$string['notactive'] = 'غير مفعل';
$string['expired'] = 'منتهي';
$string['licensekey'] = 'مفتاح الترخيص';
$string['licensestatus'] = 'حالة الترخيص';
$string['no_activations_left'] = 'تم تجاوز الحد';
$string['activationfailed'] = 'فشل تنشيط مفتاح الترخيص. يرجى المحاولة مرة أخرى في وقت لاحق.';
$string['noresponsereceived'] = 'لم يتم تلقي أي رد من الخادم. يرجى المحاولة مرة أخرى في وقت لاحق.';
$string['licensekeydeactivated'] = 'مفتاح الترخيص معطل.';
$string['siteinactive'] = 'الموقع غير نشط (اضغط تفعيل الترخيص لتفعيل البرنامج المساعد).';
$string['entervalidlicensekey'] = 'الرجاء إدخال مفتاح ترخيص صالح.';
$string['nolicenselimitleft'] = 'تم الوصول إلى الحد الأقصى للتفعيل ، ولم يتبق أي عمليات تفعيل.';
$string['licensekeyisdisabled'] = 'تم تعطيل مفتاح الترخيص الخاص بك.';
$string['licensekeyhasexpired'] = "انتهت صلاحية مفتاح الترخيص الخاص بك. من فضلك ، قم بتجديده.";
$string['licensekeyactivated'] = "تم تفعيل مفتاح الترخيص الخاص بك.";
$string['entervalidlicensekey'] = "الرجاء إدخال مفتاح الترخيص الصحيح.";
$string['edwiserremuilicenseactivation'] = 'تفعيل ترخيص Edwiser RemUI';

// News And Updates Page.
$string['newsandupdates'] = 'الأخبار والتحديثات';
$string['newupdatemessage'] = 'تحديث جديد متاح للمكوِّن الإضافي Edwiser. <a class="text-white" href="{$a}"> <u> انقر هنا </ u> </a> لرؤية ما تريد.';
$string['currentversionmessage'] = 'الإصدار الحالي الخاص بك هو ';
$string['downloadupdate'] = 'قم بتنزيل التحديث';
$string['latestversionmessage'] = 'أنت تستخدم أحدث إصدار من RemUI.';
$string['rateremui'] = 'قم بتقييم RemUI';
$string['fullname']  = 'الاسم بالكامل';
$string['providefeedback'] = 'الرجاء تقديم ملاحظاتك حول RemUI';
$string['sendfeedback'] = 'إرسال التعليقات';
$string['recentnews'] = 'آخر الأخبار';

// About Edwiser RemUI.
$string['aboutsettings'] = 'نبذة عن Edwiser RemUI';
$string['notenrolledanycourse'] = 'غير مسجل في أي مادة.';

// My Course Page.
$string['resume'] = 'استئناف';
$string['start'] = 'ابدأ';
$string['completed'] = 'مكتمل';

// Course.
$string['graderreport'] = 'تقرير واضع الدرجات';
$string['enroluser'] = 'تسجيل المستخدمين';
$string['activityeport'] = 'تقرير النشاط';
$string['editcourse'] = 'تعديل المادة';
$string['sections'] = "الأقسامs";
// Next Previous Activity.
$string['activityprev'] = 'النشاط السابق';
$string['activitynext'] = 'النشاط التالي';

// Login Page.
$string['signin'] = 'تسجيل الدخول';
$string['signup'] = 'التسجيل';
$string['noaccount'] = 'لا يوجد حساب';

// Incourse Page.
$string['backtocourse'] = 'نظرة عامة على المادة';

// Header Section.
$string['togglefullscreen'] = 'تبديل لشاشة كاملة';
$string['recent'] = 'مؤخرًا';

// Course Stats.
$string['enrolledusers'] = 'المقيدين <br>الطلاب';
$string['studentcompleted'] = 'الطلاب <br>مكتمل';
$string['inprogress'] = 'قيد <br>التقدم';
$string['yettostart'] = 'سوف <br>للبدء';

// Footer Content.
$string['followus'] = 'تابعنا';
$string['poweredby'] = 'مدعوم من Edwiser RemUI';

// Course Archive Page.
$string['mycourses'] = "المواد الخاصه بي";
$string['allcategories'] = 'جميع الفئات';
$string['categorysort'] = 'تصنيف الفئات';
$string['sortdefault'] = 'تصنيف (لا شيئ)';
$string['sortascending'] = 'تصنيف من أ إلي ي';
$string['sortdescending'] = 'تصنيف من ي إلي أ';

// Dashboard Blocks.
$string['viewcourse'] = "إظهار المواد";
$string['searchcourses'] = "بحث في المواد";

$string['hiddencourse'] = 'المواد المخفية';

// Usage tracking.
$string['enableusagetracking'] = "تمكين تتبع الاستخدام";
$string['enableusagetrackingdesc'] = "<strong>إشعار تتبع الاستخدام</strong>

<hr class='كتم صوت النص' />

<p>Edwiser from now on will collect anonymous data to generate product usage statistics.</p>

<p>This information will help us guide the development in right direction and the Edwiser community prosper.</p>

<p>Having said that we don't gather your personal data or of your students during this process. You can disable this from the plugin whenever you wish to opt out of this service.</p>

<p>An overview of the data collected is available <strong><a href='https://forums.edwiser.org/topic/67/anonymously-tracking-the-usage-of-edwiser-products' target='_blank'>here</a></strong>.</p>";

$string['curlconnectionerror'] = 'خطأ في الاتصال !';
$string['purchasecodeinvalid'] = 'كود الشراء غير صالح!';
$string['validatecodefail'] = 'فشل التحقق من صحة الرمز بسبب خطأ: HTTP';
$string['errorparsingresponse'] = 'خطأ في الاستجابة';
$string['enterlicensekey'] = "أدخل مفتاح الترخيص ...";
$string['invalid'] = "غير صالح";

$string['focusmodesettings'] = 'إعدادات وضع التركيز';
$string['enablefocusmode'] = 'تمكين وضع التركيز';
$string['enablefocusmodedesc'] = 'في حالة التمكين ، سيظهر زر للتبديل إلى التعلم الخالي من التشتيت في صفحة المواد';
$string['focusmodeenabled'] = 'وضع التركيز ممكّن';
$string['focusmodedisabled'] = 'تم تعطيل وضع التركيز';
$string['coursedata'] = 'بيانات المواد';

$string['prev'] = 'السابق';
$string['next'] = 'التالى';
$string['continue'] = 'متابعة';
$string['savenext'] = 'حفظ واستمرار ';

// RemUI one-click update.
$string['errors'] = 'أخطاء';
$string['invalidzip'] = 'ملف مضغوط غير صالح. <b>{$a}</b>';
$string['errorfetching'] = 'خطأ في جلب المكون الإضافي. <b>{$a}</b>';
$string['errorfetchingexist'] = 'خطأ في جلب المكون الإضافي ZIP: الموقع المستهدف موجود. <b>{$a}</b>';
$string['unabletounzip'] = 'تعذر فك الضغط <b>{$a}</b>';
$string['unabletoloadplugindetails'] = 'تعذر تحميل تفاصيل المكون الإضافي <b>{$a}</b>';
$string['requirehigherversion'] = 'يتطلب اصدار Moodle : <b>{$a}</b>';
$string['noupdates'] = 'كل شيء محدث.';
$string['invalidjsonfile'] = 'خطأ: json غير صالح لقائمة منتجات Edwiser.';
$string['recommendation'] = 'ملحقات موصى بها';
$string['comeswith'] = 'يأتى مع: {$a}';
$string['changelog'] = 'سجل التغيير';
$string['currentrelease'] = 'الإصدار الحالي: {$a}';
$string['updateavailable'] = 'التحديث متاح: {$a}';
$string['uptodate'] = 'محدث';
$string['updatedown'] = 'خدمة التحديث معطلة مؤقتًا. <br>خطأ - {$a}.';

// Information center.
$string['informationcenter'] = 'مركز المعلومات';

$string['nocoursefound'] = 'لم يتم العثور على مقرر دراسي';

$string['badges'] = 'شارات';

$string['brandlogo'] = 'شعار العلامة التجارية';
$string['brandname'] = 'اسم العلامة التجارية';
$string['accordioncontrolmycourses'] = 'التحكم في الأكورديون لموادي';
$string['drawerfootermenu'] = 'قائمة التنقل في التذييل';

// Course Page Settings.
$string['coursesettings'] = "إعدادات صفحة المقرر الدراسي";
$string['enrolpagesettings'] = "إعدادات صفحة التسجيل";
$string['enrolpagesettingsdesc'] = "قم بإدارة محتوى صفحة التسجيل هنا.";
$string['coursearchivepagesettings'] = 'إعدادات صفحة أرشيف الدورة التدريبية';
$string['coursearchivepagesettingsdesc'] = 'إدارة تخطيط و محتوى صفحة أرشيف الدورة التدريبية.';

$string['currency'] = 'دولار أمريكي';
$string['currency_symbol'] = '$';
$string['enrolment_payment'] = 'دفع رسوم المواد';
$string['enrolment_payment_desc'] = 'إعدادات تفضيلات التسجيل في المادة. هل تتطلب جميع المواد دفع رسوم ، أم أن بعضها مجاني؟ يحدد هذا الإعداد كيفية عمل التسجيل في المواد وكيفية عرضها.';
$string['allrequirepayment'] = 'جميع المواد تتطلب الدفع';
$string['somearefree'] = 'بعض المواد مجانية';
$string['allarefree'] = 'كل المواد مجانية';

$string['showcoursepricing'] = 'إظهار تسعير المواد ';
$string['showcoursepricingdesc'] = 'قم بتمكين هذا الإعداد لإظهار قسم التسعير في صفحة التسجيل.';
$string['fullwidthcourseheader'] = 'رأس المواد بالعرض الكامل';
$string['fullwidthcourseheaderdesc'] = 'قم بتمكين هذا الإعداد لجعل رأس المواد بالعرض الكامل.';

$string['price'] = 'السعر';
$string['course_free'] = 'مجانى';
$string['enrolnow'] = 'انضم الأن';
$string['buyand'] = 'اشتري و ';
$string['notags'] = 'لا توجد علامات.';
$string['tags'] = 'العلامات';

$string['enrolment_layout'] = 'تخطيط صفحة التسجيل';
$string['enrolment_layout_desc'] = 'قم بتمكين تخطيط Edwiser لتصميم صفحة التسجيل الجديدة والمحسنة';
$string['disable'] = 'تعطيل';
$string['defaultlayout'] = 'تخطيط Moodle الافتراضي';
$string['enable_layout1'] = ' تخطيط Edwiser';

$string['webpage'] = "صفحة الويب";
$string['categorypagelayout'] = 'تخطيط صفحة أرشيف المواد';
$string['categorypagelayoutdesc'] = 'اختر من بين تخطيطات صفحة أرشيف المواد.';
$string['edwiserlayout'] = ' تخطيط Edwiser';
$string['categoryfilter'] = 'مرشح الفئة';

$string['skill1'] = 'مبتدئ';
$string['skill2'] = 'متوسط';
$string['skill3'] = 'متقدم';

$string['lastupdatedon'] = 'أخر تحديث في ';

// Plural and Singular.
$string['hourcourse'] = ' ساعة المادة';
$string['hourscourse'] = ' ساعة المادة';
$string['enrolledstudent'] = ' طالب مسجل';
$string['enrolledstudents'] = ' الطلاب المسجلين';
$string['downloadresource'] = ' مصدر قابل للتنزيل';
$string['assignment'] = ' واجب';
$string['strcourse'] = ' مادة';
$string['strcourses'] = ' مواد';
$string['strstudent'] = ' طالب';
$string['strstudents'] = ' طلاب';
$string['showenrolledcourses'] = 'إظهار المواد المسجله';
$string['categoryselectionrequired'] = 'اختيار الفئه مطلوب.';
$string['courseoverview'] = 'نظرة عامة علي المادة';
$string['coursecontent'] = 'محتوى المقرر الدراسي';
$string['startdate'] = 'تاريخ البدء';
$string['category'] = 'الفئة';
$string['aboutinstructor'] = "نبذة عن المدرب";
$string['showmore'] = "إظهار المزيد";
$string['coursefeatures'] = "ميزات المادة";

$string['lectures'] = "محاضرات";
$string['quizzes'] = "اختبارات";
$string['startdate'] = "تاريخ البدء";
$string['skilllevel'] = "مستوي المهارة";
$string['language'] = "لغة";
$string['assessments'] = "واجبات";

// Customizer strings.
$string['customizer-migrate-notice'] = 'يتم ترحيل إعدادات اللون إلى أداة التخصيص. الرجاء النقر فوق الزر أدناه لفتح أداة التخصيص.';
$string['customizer-close-heading'] = 'إغلاق أداة التخصيص';
$string['customizer-close-description'] = 'سيتم تجاهل التغييرات غير المحفوظة. هل ترغب في الاستمرار؟';
$string['reset-settings'] = 'إعادة تعيين كافة إعدادات أداة التخصيص';
$string['reset-settings-description'] = 'ستتم استعادة إعدادات أداة التخصيص إلى الوضع الافتراضي. سيتم اختيار جميع الإعدادات من التثبيت الجديد كافتراضي. هل تريد الاستمرار؟';
$string['customizer'] = 'أداة التخصيص';
$string['error'] = 'خطأ';
$string['resetdesc'] = 'إعادة تعيين الإعداد للحفظ الأخير أو الافتراضي عند عدم حفظ أي شيء';
$string['noaccessright'] = 'معذرة! ليس لديك الحق في استخدام هذه الصفحة';
$string['font-family'] = 'عائلة الخطوط';
$string['font-family_help'] = 'تعيين عائلة الخط {$a}';
$string['font-size'] = 'حجم الخط';
$string['font-size_help'] = 'تعيين حجم الخط {$a}';
$string['font-weight'] = 'وزن الخط';
$string['font-weight_help'] = 'اضبط حجم الخط على {$a}. تحدد خاصية وزن الخط كيفية عرض الأحرف السميكة أو الرفيعة في النص.';
$string['line-height'] = 'ارتفاع الخط';
$string['line-height_help'] = 'ضبط ارتفاع السطر على {$a}';
$string['global'] = 'عالمى';
$string['global_help'] = 'يمكنك إدارة الإعدادات العامة مثل اللون والخط والعنوان والأزرار وما إلى ذلك.';
$string['site'] = 'الموقع';
$string['text-color'] = 'لون النص';
$string['text-color_help'] = 'تعيين لون النص {$a}';
$string['text-hover-color'] = 'لون تمرير النص';
$string['text-hover-color_help'] = 'تعيين لون تمرير النص {$a}';
$string['link-color'] = 'لون الرابط';
$string['link-color_help'] = 'تعيين لون الرابط  {$a}';
$string['link-hover-color'] = 'لون تمرير الرابط';
$string['link-hover-color_help'] = 'تعيين لون تمرير الرابط {$a}';
$string['typography'] = 'الطباعه';
$string['inherit'] = 'توارث';
$string["weight-100"] = 'رفيع  100';
$string["weight-200"] = 'ضوء اضافيء  200';
$string["weight-300"] = 'ضوء  300';
$string["weight-400"] = 'طبيعي  400';
$string["weight-500"] = 'متوسط  500';
$string["weight-600"] = 'Semi-Bold 600';
$string["weight-700"] = 'Bold 700';
$string["weight-800"] = 'Extra-Bold 800';
$string["weight-900"] = 'Ultra-Bold 900';
$string['text-transform'] = 'تحويل النص';
$string['text-transform_help'] = 'تتحكم خاصية تحويل النص في الكتابة بالأحرف الكبيرة للنص. تعيين تحويل النص {$a}.';
$string["default"] = 'افتراضي';
$string["none"] = 'لا شيئ';
$string["capitalize"] = 'تكبير';
$string["uppercase"] = 'الأحرف الكبيرة';
$string["lowercase"] = 'أحرف صغيرة';
$string['background-color'] = 'لون الخلفية';
$string['background-color_help'] = 'ضبط لون الخلفية {$a}';
$string['background-hover-color'] = 'لون تمرير الخلفية';
$string['background-hover-color_help'] = 'تعيين لون تمرير الخلفية {$a}';
$string['color'] = 'اللون';
$string['customizing'] = 'تخصيص';
$string['savesuccess'] = 'تم الحفظ بنجاح.';
$string['mobile'] = 'هاتف محمول';
$string['tablet'] = 'تابلت';
$string['hide-customizer'] = 'اخفاء التخصيص';
$string['customcss_help'] = 'يمكنك إضافة CSS مخصص. سيتم تطبيق هذا على جميع صفحات موقعك.';

// Customizer Global body.
$string['body'] = 'محتوي';
$string['body-font-family_desc'] = 'تعيين عائلة الخطوط للموقع بالكامل. لاحظ أنه في حالة التعيين على الاساسي ، فسيتم تطبيق إعداد الخط من RemUI.';
$string['body-font-size_desc'] = 'عيّن حجم الخط الأساسي للموقع بأكمله.';
$string['body-fontweight_desc'] = 'عيّن وزن الخط للموقع بأكمله.';
$string['body-text-transform_desc'] = 'تعيين تحويل النص للموقع بأكمله.';
$string['body-lineheight_desc'] = 'ضبط ارتفاع السطر للموقع بأكمله.';
$string['faviconurl_help'] = 'رابط الصورة المفضلة';

// Customizer Global heading.
$string['heading'] = 'العنوان';
$string['use-custom-color'] = 'استخدام لون مخصص';
$string['use-custom-color_help'] = 'استخدام لون مخصص لـ {$a}';
$string['typography-heading-all-heading'] = 'Headings (H1 - H6)';
$string['typography-heading-h1-heading'] = 'Heading 1';
$string['typography-heading-h2-heading'] = 'Heading 2';
$string['typography-heading-h3-heading'] = 'Heading 3';
$string['typography-heading-h4-heading'] = 'Heading 4';
$string['typography-heading-h5-heading'] = 'Heading 5';
$string['typography-heading-h6-heading'] = 'Heading 6';

// Customizer Colors.
$string['primary-color'] = 'اللون الاساسى';
$string['primary-color_help'] = 'قم بتطبيق اللون الأساسي على الموقع بالكامل. سيتم تطبيق هذا اللون على علامة العنوان ، الزر الأساسي ، أداة تبديل الدرج الأيمن ، زر الانتقال العلوي ، إلخ. لاستخدامه يمكنك تطبيق bg-basic للخلفية و btn-basic للزر.';
$string['page-background'] = 'خلفية الصفحة';
$string['page-background_help'] = 'عيّن خلفية الصفحة المخصصة لمنطقة محتوى الصفحة. يمكنك اختيار اللون أو التدرج أو الصورة. زاوية التدرج اللوني 100 درجة.';
$string['page-background-color'] = 'لون خلفية الصفحة';
$string['page-background-color_help'] = 'عيّن لون الخلفية لمنطقة محتوى الصفحة.';
$string['page-background-image'] = 'صورة خلفية الصفحة';
$string['page-background-image_help'] = 'تعيين الصورة كخلفية لمنطقة محتوى الصفحة.';
$string['gradient'] = 'التدرج';
$string['gradient-color1'] = 'لون متدرج 1';
$string['gradient-color1_help'] = 'تعيين أول لون للتدرج';
$string['gradient-color2'] = 'لون متدرج 2';
$string['gradient-color2_help'] = 'تعيين اللون الثاني للتدرج';
$string['page-background-imageattachment'] = 'مرفق صورة الخلفية';
$string['page-background-imageattachment_help'] = 'تحدد خاصية مرفق الخلفية ما إذا كانت صورة الخلفية يتم تمريرها مع باقي الصفحة أم أنها ثابتة';
$stirng['image'] = 'صورة';
$string['additional-css'] = 'css اضافي';
$string['left-sidebar'] = 'الشريط الجانبي الأيسر';
$string['main-sidebar'] = 'الشريط الجانبي الرئيسي';
$string['sidebar-links'] = 'روابط الشريط الجانبي';
$string['secondary-sidebar'] = 'الشريط الجانبي الثانوي';
$string['header'] = 'رأس';
$string['menu'] = 'قائمة';
$string['site-identity'] = 'هوية الموقع';
$string['primary-header'] = 'رأس الرئيسي';
$string['color'] = 'اللون';

// Customizer Buttons.
$string['buttons'] = 'ازرار';
$string['border'] = 'الحدود';
$string['border-width'] = 'عرض الحدود';
$string['border-width_help'] = 'ضبط عرض الحد {$a}';
$string['border-color'] = 'لون الحدود';
$string['border-color_help'] = 'ضبط لون الحد {$a}';
$string['border-hover-color'] = 'لون تمرير الحدود';
$string['border-hover-color_help'] = 'لون تمرير الحدود {$a}';
$string['border-radius'] = 'نصف قطر الحدود';
$string['border-radius_help'] = 'ضبط نصف قطر الحد {$a}';
$string['letter-spacing'] = 'تباعد الأحرف';
$string['letter-spacing_help'] = 'تعيين تباعد الأحرف {$a}';
$string['text'] = 'نص';
$string['padding'] = 'المساحه المتروكه';
$string['padding-top'] = 'اعلي المساحه المتروكه';
$string['padding-top_help'] = 'ضبط المساحة المتروكة لأعلى {$a}';
$string['padding-right'] = 'المساحة المتروكة لليمين';
$string['padding-right_help'] = 'ضبط المساحة المتروكة على يمين {$a}';
$string['padding-bottom'] = 'ملء أسفل';
$string['padding-bottom_help'] = 'ضبط المساحة المتروكة أسفل {$a}';
$string['padding-left'] = 'ضبط المساحة المتروكة أسفل';
$string['padding-left_help'] = 'ضبط المساحة المتروكة على اليسار من {$a}';
$string['secondary'] = 'الثانوي';
$string['colors'] = 'الالوان';

// Customizer Header.
$string['header-background-color_help'] = 'تعيين لون الخلفية للرأس. سيكون لون خلفية شعار العلامة التجارية هو اللون الأساسي. سيتم تطبيق هذا اللون على عناصر القائمة.';
$string['site-logo'] = 'شعار الموقع';
$string['header-menu'] = 'قائمه رأس الصفحة';
$string['border-bottom-size'] = 'حجم قاع الحد';
$string['border-bottom-size_help'] = 'تعيين الحجم السفلي للحدود لرأس الموقع';
$string['border-bottom-color'] = 'لون قاع الحد';
$string['border-bottom-color_help'] = 'تعيين لون الحد السفلي لرأس الموقع';
$string['layout-desktop'] = 'تخطيط سطح المكتب';
$string['layout-desktop_help'] = 'تعيين تخطيط الرأس لسطح المكتب';
$string['layout-mobile'] = 'تخطيط المحمول';
$string['layout-mobile_help'] = 'تعيين تخطيط الرأس للجوال';
$string['header-left'] = 'أيقونة اليسار من القائمة اليمنى';
$string['header-right'] = 'أيقونة اليمين القائمة اليسرى';
$string['header-top'] = 'القائمة السفلية للأيقونة العلوية';
$string['hover'] = 'يحوم';
$string['logo'] = 'شعار';
$string['applynavbarcolor'] = 'تعيين لون موقع navbar';
$string['header-background-color-warning'] = 'لن يتم استخدامه إذا <strong>تعيين لون موقع شريط التنقل</strong> تم تفعيله.';
$string['applynavbarcolor_help'] = 'سيتم تطبيق اللون الأساسي "للموقع" على الرأس بالكامل. سيؤدي تغيير اللون الأساسي إلى تغيير لون خلفية العنوان. لا يزال بإمكانك تطبيق لون نص مخصص ولون تحوم على قوائم الرأس.';
$string['logosize'] = 'نسبة العرض إلى الارتفاع المتوقعة 130: 33 للعرض الأيسر و 140: 33 للعرض الأيمن.';
$string['logominisize'] = 'نسبة العرض إلى الارتفاع المتوقعة هي 40:33.';
$string['sitenamewithlogo'] = 'اسم الموقع بالشعار (العرض العلوي فقط)';

// Customizer Sidebar.
$string['link-text'] = 'نص الرابط';
$string['link-text_help'] = 'تعيين لون نص الرابط لـ {$a}';
$string['link-icon'] = 'أيقونه الرابط';
$string['link-icon_help'] = 'تعيين لون أيقونة الرابط لـ {$a}';
$string['active-link-color'] = 'لون الارتباط النشط';
$string['active-link-color_help'] = 'تعيين اللون المخصص للرابط النشط لـ {$a}';
$string['active-link-background'] = 'خلفية الرابط النشط';
$string['active-link-background_help'] = 'تعيين اللون المخصص لخلفية الرابط النشط لـ {$a}';
$string['link-hover-background'] = 'رابط تمرير الخلفية';
$string['link-hover-background_help'] = 'تعيين خلفية تمرير الرابط على {$a}';
$string['link-hover-text'] = 'نص تمرير الرابط';
$string['link-hover-text_help'] = 'تعيين لون نص الرابط لـ {$a}';
$string['hide-dashboard'] = 'اخفاء لوحة التحكم';
$string['hide-dashboard_help'] = 'بتمكين هذا ، سيتم إخفاء عنصر لوحة المعلومات من الشريط الجانبي';
$string['hide-home'] = 'اخفاء الصفحه الرئيسية';
$string['hide-home_help'] = 'بتمكين هذا ، سيتم إخفاء عنصر الصفحة الرئيسية من الشريط الجانبي';
$string['hide-calendar'] = 'إخفاء التقويم';
$string['hide-calendar_help'] = 'بتمكين هذا ، سيتم إخفاء عنصر التقويم من الشريط الجانبي';
$string['hide-private-files'] = 'اخفاء الملفات الخاصة';
$string['hide-private-files_help'] = 'بتمكين هذا ، سيتم إخفاء عنصر الملفات الخاصة من الشريط الجانبي';
$string['hide-my-courses'] = 'اخفاء المواد الخاصه بي';
$string['hide-my-courses_help'] = 'بتمكين ذلك ، سيتم إخفاء المقررات الدراسية وعناصر المقرر الدراسي المتداخلة من الشريط الجانبي';
$string['hide-content-bank'] = 'إخفاء بنك المحتوى';
$string['hide-content-bank_help'] = 'بتمكين ذلك ، سيتم إخفاء عنصر بنك المحتوى من الشريط الجانبي';

// Customizer Footer.
$string['footer'] = 'تذييل';
$string['basic'] = 'اساسي';
$string['advance'] = 'متقدم';
$string['footercolumn'] = 'قطعة';
$string['footercolumndesc'] = 'عدد الأدوات المراد عرضها في التذييل.';
$string['footercolumntype'] = 'النوع';
$string['footercolumntypedesc'] = 'يمكنك اختيار نوع عنصر واجهة مستخدم التذييل';
$string['footercolumnsocial'] = 'روابط وسائل التواصل الاجتماعي';
$string['footercolumnsocialdesc'] = 'إظهار روابط الوسائط الاجتماعية الانتقائية';
$string['footercolumntitle'] = 'عنوان';
$string['footercolumntitledesc'] = 'أضف عنوانًا لهذه الأداة.';
$string['footercolumncustomhtml'] = 'محتوى';
$string['footercolumncustomhtmldesc'] = 'يمكنك تخصيص محتوى هذا العرض باستخدام المحرر المحدد أدناه.';
$string['both'] = 'كلاهما';
$string['footercolumnsize'] = 'حجم القطعة';
$string['footercolumnsizenote'] = 'اسحب الخط الرأسي لضبط حجم الأداة.';
$string['footercolumnsizedesc'] = 'يمكنك تعيين حجم عنصر واجهة المستخدم الفردي';
$string['footercolumnmenu'] = 'قائمة';
$string['footercolumnmenudesc'] = 'رابط القائمه ';
$string['footermenu'] = 'قائمة';
$string['footermenudesc'] = 'إضافة قائمة في أداة التذييل.';
$string['customizermenuadd'] = 'إضافة عنصر قائمة';
$string['customizermenuedit'] = 'تحرير عنصر القائمة';
$string['customizermenumoveup'] = 'تحريك عنصر القائمة لأعلى';
$string['customizermenuemovedown'] = 'نقل عنصر القائمة لأسفل';
$string['customizermenuedelete'] = 'حذف عنصر القائمة';
$string['menutext'] = 'النص';
$string['menuaddress'] = 'العنوان';
$string['menuorientation'] = 'اتجاه القائمة';
$string['menuorientationdesc'] = 'اضبط اتجاه القائمة. يمكن أن يكون الاتجاه عموديًا أو أفقيًا.';
$string['menuorientationvertical'] = 'عمودي';
$string['menuorientationhorizontal'] = 'أفقي';
$string['footerfacebook'] = 'فيس بوك';
$string['footertwitter'] = 'تويتر';
$string['footerlinkedin'] = 'لينكد ان';
$string['footergplus'] = 'جوجل بلس';
$string['footeryoutube'] = 'يوتيوب';
$string['footerinstagram'] = 'انستجرام';
$string['footerpinterest'] = 'بنترست';
$string['footerquora'] = 'كورا';
$string['footershowlogo'] = 'اظهر الشعار';
$string['footershowlogodesc'] = 'إظهار الشعار في التذييل الثانوي.';
$string['footersecondarysocial'] = 'إظهار روابط الوسائط الاجتماعية';
$string['footersecondarysocialdesc'] = 'إظهار روابط الوسائط الاجتماعية في التذييل الثانوي.';
$string['footertermsandconditionsshow'] = 'إظهار الشروط والأحكام';
$string['footertermsandconditions'] = 'رابط الشروط والأحكام';
$string['footertermsandconditionsdesc'] = 'يمكنك إضافة ارتباط لصفحة الشروط والأحكام.';
$string['footerprivacypolicyshow'] = 'إظهار سياسة الخصوصية';
$string['footerprivacypolicy'] = 'رابط سياسة الخصوصية';
$string['footerprivacypolicydesc'] = 'يمكنك إضافة ارتباط لصفحة سياسة الخصوصية.';
$string['footercopyrightsshow'] = 'إظهار محتوى حقوق النشر';
$string['footercopyrights'] = 'حقوق النشر للمحتوى';
$string['footercopyrightsdesc'] = 'أضف محتوى حقوق النشر في أسفل الصفحة.';
//$string['footercopyrightstags'] = 'Tags:<br>[site]  -  Site name<br>[year]  -  Current year';
$string['termsandconditions'] = 'الشروط والأحكام';
$string['privacypolicy'] = 'سياسة الخصوصية';

// Customizer login.
$string['login'] = 'تسجيل الدخول';
$string['panel'] = 'لوحه';
$string['page'] = 'صفحة';
$string['loginbackgroundopacity'] = 'تعتيم خلفية تسجيل الدخول';
$string['loginbackgroundopacity_help'] = 'قم بتطبيق التعتيم على صورة خلفية صفحة تسجيل الدخول.';
$string['loginpanelbackgroundcolor_help'] = 'تطبيق لون الخلفية على لوحة تسجيل الدخول.';
$string['loginpaneltextcolor_help'] = 'تطبيق لون النص على لوحة تسجيل الدخول.';
$string['loginpanellinkcolor_help'] = 'تطبيق لون الارتباط على لوحة تسجيل الدخول.';
$string['loginpanellinkhovercolor_help'] = 'قم بتطبيق لون تمرير الرابط على لوحة تسجيل الدخول.';
$string['login-panel-position'] = 'موقع لوحة تسجيل الدخول';
$string['login-panel-position_help'] = 'تعيين موضع لوحة تسجيل الدخول والتسجيل';
$string['login-panel-logo-default'] = 'شعار رأس الصفحه';
$string['login-panel-logo-desc'] = 'يعتمد علي <strong>اختيار إعداد تنسيق شعار الموقع</strong>';
$string['login-page-info'] = 'لا يمكن معاينة صفحة تسجيل الدخول في أداة التخصيص لأنه يمكن عرضها بواسطة المستخدم الذي قام بتسجيل الخروج فقط.
يمكنك اختبار الإعداد عن طريق حفظ وفتح صفحة تسجيل الدخول في وضع التصفح المتخفي.';

// One click report  bug/feedback.
$string['sendfeedback'] = "إرسال ملاحظات إلى Edwiser";
$string['descriptionmodal_text1'] = "<p>تتيح لك التعليقات إرسال اقتراحات إلينا حول منتجاتنا. نرحب بتقارير المشكلات والأفكار المميزة والتعليقات العامة..</p><p>ابدأ بكتابة وصف موجز:</p>";
$string['descriptionmodal_text2'] = "<p>بعد ذلك سوف نتيح لك تحديد مناطق الصفحة المتعلقة بالوصف الخاص بك.</p>";
$string['emptydescription_error'] = "الرجاء إدخال وصف.";
$string['incorrectemail_error'] = "الرجاء إدخال معرف البريد الإلكتروني الصحيح.";

$string['highlightmodal_text1'] = "انقر واسحب على الصفحة لمساعدتنا على فهم ملاحظاتك بشكل أفضل. يمكنك تحريك مربع الحوار هذا إذا كان يعترض طريقك.";
$string['highlight_button'] = "منطقة التظليل";
$string['blackout_button'] = "إخفاء المعلومات";
$string['highlight_button_tooltip'] = "قم بتمييز المناطق ذات الصلة بتعليقاتك.";
$string['blackout_button_tooltip'] = "إخفاء أي معلومات شخصية.";

$string['feedbackmodal_next'] = 'أخذ لقطة الشاشة والمتابعة';
$string['feedbackmodal_skipnext'] = 'تخطي ومتابعة';
$string['feedbackmodal_previous'] = 'رجوع';
$string['feedbackmodal_submit'] = 'تأكيد';
$string['feedbackmodal_ok'] = 'حسناً';

$string['description_heading'] = 'الوصف';
$string['feedback_email_heading'] = 'البريد الالكتروني';
$string['additional_info'] = 'معلومات إضافية';
$string['additional_info_none'] = 'لا شيئ';
$string['additional_info_browser'] = 'معلومات المتصفح';
$string['additional_info_page'] = 'معلومات الصفحة';
$string['additional_info_pagestructure'] = 'هيكل الصفحة';
$string['feedback_screenshot'] = 'لقطة شاشة';
$string['feebdack_datacollected_desc'] = 'نظرة عامة على البيانات التي تم جمعها متاحة <strong><a href="https://forums.edwiser.org/topic/67/anonymously-tracking-the-usage-of-edwiser-products" target="_blank">هنا</a></strong>.';

$string['submit_loading'] = 'جاري التحميل ...';
$string['submit_success'] = 'شكرا لك على ملاحظاتك. نحن نقدر كل ردود الفعل التي نتلقاها.';
$string['submit_error'] = 'للأسف حدث خطأ أثناء إرسال ملاحظاتك. من فضلك حاول مرة اخرى.';
$string['send_feedback_license_error'] = "يرجى تفعيل الترخيص للحصول على دعم المنتج.";
$string['disabled'] = 'معطل';

// Setup wizard.
$string['setupwizard'] = "معالج الإعداد";
$string['general'] = "عام";
$string['coursepage'] = "صفحة المادة";
$string['pagelayout'] = "مخطط الصفحة";
$string['loginpage'] = "صفحة تسجيل الدخول";
$string['skipsetupwizard'] = "تخطي معالج الإعداد";
$string['setupwizardmodalmsg'] = "على بعد خطوة واحدة من استخدام Edwiser RemUI ، انقر فوق معالج الإعداد لتخصيص المظهر ، \"إلغاء \" لاستخدام الإعداد الافتراضي.";
$string["alert"] = "تنبيه";
$string["success"] = "نجاح";
$string["customizemore"] = "انقر هنا لتخصيص المزيد مع";
$string["finish"] = "إنهاء";
$string['coursesection'] = "محتوى المادة";
$string['coursespecificlinks'] = "التنقل في المادة";
$string['universallinks'] = 'التنقل في الموقع';

// Importer.
$string['importer'] = 'المستورد';
$string['showimporter'] = 'عرض المستورد';
$string['showimporterdesc'] = 'عرض أيقونة المستورد في تذييل الشريط الجانبي الأيسر.';
//$string['importer-missing'] = 'المكون الإضافي Edwiser Site Importer مفقود. يرجى زيارة موقع <a href="https://edwiser.org"> Edwiser </a> لتنزيل هذا المكون الإضافي.';

// Notification
$string['inproductnotification'] = "تحديث تفضيلات المستخدم (الإخطار داخل المنتج) - RemUI";

$string["noti_enrolandcompletion"] = 'لقد ساعدت تخطيطات Edwiser RemUI الحديثة ذات المظهر الاحترافي ببراعة في زيادة مشاركة المتعلم بشكل عام من خلال <b> {$ a-> registerment} التسجيلات الجديدة في المادة و {$ a-> complete} المواد المكتملة </ b> هذا الشهر';

$string["noti_completion"] = 'قام Edwiser RemUI بتحسين مستويات مشاركة الطلاب لديك: لديك إجمالي <b> {$ a-> Complete} المادة المكتملة </ b> هذا الشهر';

$string["noti_enrol"] = 'تصميم LMS الخاص بك يبدو رائعًا مع Edwiser RemUI: لديك <b> {$ a-> Registerment} تسجيلات مادة جديدة </ b> في بوابتك الإلكترونية هذا الشهر';

$string["coolthankx"] = "رائع ، شكرًا!";

// Languages
$string["en"] = "English";

$string['coursepagesettings'] = "إعدادات صفحة المادة";
$string['coursepagesettingsdesc'] = "الإعدادات المتعلقة بالمواد.";
$string['setthemeasdefault'] = "قم بتعيين RemUI كموضوع افتراضي";
$string['setthemeasdefaultwithwizard'] = "قم بتعيين RemUI كموضوع افتراضي وقم بتشغيل معالج الإعداد";
$string['setthememanually'] = "قم بذلك يدويًا لاحقًا";

$string["formsettings"] = "إعدادات الاستمارات";
$string["formsdesign"] = "تصميم مدخلات الاستمارات";
$string["formsdesigndesc"] = "سيساعدك هذا الإعداد في تغيير تصميم عناصر النموذج.";
$string["formsdesign1"] = "تخطيط شكل الحدود مدور";
$string["formsdesign3"] = "تخطيط شكل المواد";

$string["iconsettings"] = "اعدادات الأيقونة";
$string["icondesign"] = "تصميم الأيقونة";
$string["icondesigndesc"] = "سيساعدك هذا الإعداد على تغيير تصميم عناصر الأيقونة.";
$string["icondesign1"] = "داكن";
$string["icondesign2"] = "فاتح";
$string["icondesign3"] = "رأس فاتح ، شريط جانبي داكن";
$string["icondesign4"] = "رأس داكن ، شريط جانبي فاتح";

$string["formselementdesign"] = "تصميم عنصر النموذج";

$string["coursecarddesign"] = "تخطيط بطاقة المادة Edwiser";
