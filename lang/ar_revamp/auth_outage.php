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

$string['auth_outagedescription'] = 'المساعد المساعد الذي يحذر المستخدمين من انقطاع في المستقبل ويمنعهم من تسجيل الدخول بمجرد بدء انقطاع.';
$string['autostart'] = 'وضع الصيانة التلقائي.';
$string['autostart_help'] = 'إذا تم تحديده ، عند بدء انقطاع التيار ، فإنه سيتم تلقائيا تشغيل وضع صيانة موودل.';
$string['clicreatehelp'] = 'يخلق انقطاع جديد.';
$string['clicreateparamautostart'] = 'Y أو N ، يحدد إذا كان انقطاع تلقائيا تشغيل وضع الصيانة.';
$string['clicreateparamblock'] = 'كتل حتى يبدأ انقطاع.';
$string['clicreateparamclone'] = 'استنساخ انقطاع آخر باستثناء وقت البدء.';
$string['clicreateparamdescription'] = 'وصف الانقطاع.';
$string['clicreateparamduration'] = 'كم ثانية يجب أن يستمر انقطاع.';
$string['clicreateparamhelp'] = 'يساعد المعلمات.';
$string['clicreateparamonlyid'] = 'فقط إخراج معرف انقطاع جديد ، مفيد للنصوص البرمجية.';
$string['clicreateparamstart'] = 'في عدد الثواني التي يجب أن يبدأ هذا الانقطاع.';
$string['clicreateparamtitle'] = 'عنوان انقطاع.';
$string['clicreateparamwarn'] = 'كم ثانية قبل أن يبدأ في عرض تحذير.';
$string['clierrorinvalidvalue'] = 'قيمة غير صالحة للمعلمة: {$a->param}';
$string['clierrormissingparamaters'] = 'يجب تحديد وقت البدء, استخدام — مساعدة لمزيد من المعلومات.';
$string['clierroroutagechanged'] = 'تم تغيير الإنقطاع أثناء الانتظار.';
$string['clierroroutageended'] = 'لقد انتهى الانهاء بالفعل.';
$string['clierroroutagenotfound'] = 'لم يتم العثور على الانف.';
$string['clifinishhelp'] = 'ينهي انقطاع مستمر.';
$string['clifinishnotongoing'] = 'و الانزال لا يزال مستمرا.';
$string['clifinishparamactive'] = 'ينهي انقطاع نشط حاليا.';
$string['clifinishparamhelp'] = 'يساعد المعلمات.';
$string['clifinishparamoutageid'] = 'معرف انقطاع لإنهاء.';
$string['clioutagecreated'] = 'تم إنشاء معرّف: {$a->id}';
$string['cliplugindisabled'] = 'تم تعطيل المكون الإضافي للمصادقة \'OutageRPHTQ @testthistranslatequote .com. الرجاء تمكينه في إدارة الموقع والمحاولة مرة أخرى.';
$string['cliwaitforiterroridxoractive'] = 'يجب عليك استخدام - outageid = # أو - المعلمة النشطة ولكن ليس كلاهما.';
$string['cliwaitforithelp'] = 'ينتظر حتى يبدأ انقطاع التيار.';
$string['cliwaitforitoutagestarted'] = 'لقد بدأ الانكطاح!';
$string['cliwaitforitoutagestartingin'] = 'بدء الانكسار في {$a->countdown}.';
$string['cliwaitforitparamactive'] = 'انتظر الانقطاع النشط حاليا.';
$string['cliwaitforitparamhelp'] = 'يساعد المعلمات.';
$string['cliwaitforitparamoutageid'] = 'معرف انقطاع الانتظار حتى يبدأ.';
$string['cliwaitforitparamsleep'] = 'أقصى قدر من الثواني قبل إخراج الحالة.';
$string['cliwaitforitparamverbose'] = 'تمكين الوضع المطول.';
$string['clone'] = 'استنساخ';
$string['datetimeformat'] = '% a%d%h%Y عند% I:%M% P% Z';
$string['defaultdescription'] = 'وصف';
$string['defaultdescriptiondescription'] = 'رسالة تحذير افتراضية للانقطاع. استخدم العناصر النائبة {{start}} و {{stop}} كما هو مطلوب.';
$string['defaultdescriptionvalue'] = 'هناك صيانة مجدولة من {{start}} إلى {{stop}} ولن يكون نظامنا متاحًا خلال ذلك الوقت.';
$string['defaultlayoutcss'] = 'تخطيط CSS';
$string['defaultlayoutcssdescription'] = 'سيتم استخدام هذا الرمز CSS لعرض شريط تحذير الانبطار.';
$string['defaultoutageautostart'] = 'بدء التشغيل التلقائي';
$string['defaultoutageautostartdescription'] = 'إذا كان انقطاع يجب تلقائيا تشغيل وضع الصيانة بمجرد أن يبدأ ، قفل أسفل الموقع بأكمله.';
$string['defaultoutageduration'] = 'مدة الانغطاس';
$string['defaultoutagedurationdescription'] = 'المدة الافتراضية (بالدقائق) من انقطاع التيار.';
$string['defaulttitle'] = 'عنوان';
$string['defaulttitledescription'] = 'العنوان الافتراضي للانقطاع. استخدم العناصر النائبة {{start}} و {{stop}} كما هو مطلوب.';
$string['defaulttitlevalue'] = 'تم إنزال النظام من {{start}} لـ {{duration}}.';
$string['defaultwarningduration'] = 'مدة التحذير';
$string['defaultwarningdurationdescription'] = 'وقت التحذير الافتراضي (بالدقائق) للانقطاع.';
$string['description'] = 'وصف عام';
$string['description_help'] = 'وصف كامل للانقطاع ، مرئية للجمهور من قبل جميع المستخدمين.';
$string['finish'] = 'أنهى';
$string['info15secondsbefore'] = 'قبل 15 ثانية';
$string['infoendofoutage'] = 'نهاية الانقطاع';
$string['infofrom'] = 'من:';
$string['infopagestaticgenerated'] = 'تم إنشاء هذا التحذير على {$a->time}.';
$string['infostart'] = 'بدأ';
$string['infostartofwarning'] = 'بداية التحذير';
$string['infountil'] = 'حتى:';
$string['menudefaults'] = 'الإعدادات الافتراضية';
$string['menumanage'] = 'إدارة';
$string['messageoutagebackonline'] = 'لقد عدنا للعمل!';
$string['messageoutagebackonlinedescription'] = 'يمكنك استئناف التصفح بأمان.';
$string['messageoutageongoing'] = 'العودة إلى الإنترنت على {$a->stop}.';
$string['messageoutagewarning'] = 'إغلاق في {{countdown}}';
$string['na'] = 'غير ناص/أ';
$string['notfound'] = 'لم يتم العثور على انقطاع التيار الكهربائي.';
$string['outageclone'] = 'انقطاع النسخ';
$string['outageclonecrumb'] = 'استنساخ';
$string['outagecreate'] = 'إنشاء انقطاع';
$string['outagecreatecrumb'] = 'خلق';
$string['outagedelete'] = 'حذف انقطاع التيار';
$string['outagedeletewarning'] = 'أنت على وشك حذف انقطاع التيار أدناه بشكل دائم. لا يمكن التراجع عن هذا.';
$string['outageduration'] = 'مدة الانغطاس';
$string['outagedurationerrorinvalid'] = 'يجب أن تكون مدة الانعطاس إيجابية.';
$string['outageduration_help'] = 'كم من الوقت يستمر انقطاع بعد أن يبدأ.';
$string['outageedit'] = 'تحرير انقطاع';
$string['outageeditcrumb'] = 'تعديل';
$string['outagefinish'] = 'إنهاء انقطاع التيار';
$string['outagefinishwarning'] = 'أنت على وشك وضع علامة على هذا الانقطاع على أنه انتهى النظام سوف يعود على الفور';
$string['outageslistfuture'] = 'حالات انقطاع التيار المخطط لها';
$string['outageslistpast'] = 'تاريخ الانعطاف';
$string['pluginname'] = 'مدير الاناج';
$string['starttime'] = 'تاريخ ووقت البدء';
$string['starttime_help'] = 'في أي تاريخ ووقت يبدأ انقطاع التيار ، ومنع الوصول العام إلى النظام.';
$string['tableheaderduration'] = 'مدة';
$string['tableheaderdurationactual'] = 'المدة الفعلية';
$string['tableheaderdurationplanned'] = 'المدة المقررة';
$string['tableheaderstarttime'] = 'يبدأ في';
$string['tableheadertitle'] = 'عنوان';
$string['tableheaderwarnbefore'] = 'يحذر من قبل';
$string['taskupdatestaticpage'] = 'تحديث صفحة انقطاع التيار الثابت';
$string['textplaceholdershint'] = 'يمكنك استخدام {{start}} و {{stop}} و {و} كعناصر نائبة في العنوان والوصف.';
$string['title'] = 'عنوان';
$string['titleerrorinvalid'] = 'لا يمكن ترك العنوان فارغاً.';
$string['titleerrortoolong'] = 'لا يمكن أن يحتوي العنوان على أكثر من {$a} حرف.';
$string['title_help'] = 'عنوان قصير لهذا الانقطاع. سيتم عرضه على شريط التحذير وعلى الأجندة.';
$string['warningduration'] = 'مدة التحذير';
$string['warningdurationerrorinvalid'] = 'يجب أن تكون مدة التحذير إيجابية.';
$string['warningduration_help'] = 'متى يجب عرض التحذير قبل بدء الانقطاع.';
