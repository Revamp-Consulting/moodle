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

$string['acceptrecommendation'] = 'يقبل';
$string['addquestion'] = 'إضافة سؤال';
$string['addrequest'] = 'طلب التوصية';
$string['allrequests'] = 'جميع الطلبات';
$string['areyousure_delete_request'] = 'هل تريد بالتأكيد حذف طلب التوصية هذا بالكامل ؟';
$string['areyousure_reject_recommendation'] = 'هل تريد بالتأكيد رفض هذه التوصية ؟';
$string['completiononlyaccepted'] = 'عد التوصيات المقبولة فقط';
$string['completionrequired'] = 'الحد الأدنى لعدد التوصيات المنجزة:';
$string['editquestion'] = 'تحرير السؤال';
$string['editquestions'] = 'تحرير الأسئلة';
$string['error_cannotdeleterequest'] = 'عذرا ، لا يمكن حذف هذا الطلب';
$string['error_emailduplicated'] = 'تكرار عنوان البريد الإلكتروني';
$string['error_emailmissing'] = 'لم يتم تحديد البريد الإلكتروني لهذه التوصية';
$string['error_emailnotvalid'] = 'عنوان البريد الإلكتروني غير صالح';
$string['error_emailused'] = 'تم إرسال طلب هذا البريد الإلكتروني بالفعل';
$string['error_questionnotfound'] = 'لم يتم العثور على السؤال';
$string['error_recommendationsubmitted'] = 'وقد قدمت هذه التوصية بالفعل';
$string['error_requestnotfound'] = 'عذرا لم نتمكن من العثور على طلب التوصية هذا';
$string['eventquestioncreated'] = 'السؤال المتعلق بالتوصية الذي تم إنشاؤه';
$string['eventquestiondeleted'] = 'حذف سؤال التوصية';
$string['eventquestionupdated'] = 'تحديث سؤال التوصية';
$string['eventrequestaccepted'] = 'التوصية المقبولة';
$string['eventrequestcompleted'] = 'أُنجزت التوصية';
$string['eventrequestcreated'] = 'تم إنشاء طلب توصية';
$string['eventrequestdeclined'] = 'رفض طلب التوصية';
$string['eventrequestdeleted'] = 'حذف طلب التوصية';
$string['eventrequestrejected'] = 'التوصية المرفوضة';
$string['eventrequestsent'] = 'أُرسل طلب التوصية';
$string['labelcontents'] = 'محتوى';
$string['maxrequests'] = 'الحد الأقصى للطلبات المسموح بها';
$string['maxrequests_help'] = 'الحد الأقصى لعدد الطلبات المسموح للمشترك بإرسالها. ومن المعقول وضع هذه القيمة منخفضة لتشجيع المشاركين على تأكيد مسبق مع الشخص الموصى به ومنعهم من إرسال عدد كبير من الطلبات بالجملة. ولكن الظروف المختلفة قد تمنع الشخص الموصى به من ملء الاستمارة ويجب السماح للمشاركين بإرسال طلبات أكثر من العدد المطلوب من التوصيات';
$string['messageprovider:completed'] = 'إخطار توصية مكتملة لطلاب الصف';
$string['messageprovider:statuschanged'] = 'إخطار بتغيير حالة طلب التوصية';
$string['modulename'] = 'طلب التوصية';
$string['modulename_help'] = 'تتيح هذه الوحدة للمشاركين طلب التوصيات. لا يحتاج الشخص الموصى به للتسجيل على الموقع. الصف قادر على عرض التوصيات ، وقبولها أو رفضها.';
$string['modulenameplural'] = 'طلبات التوصية';
$string['norequests'] = 'لم يتم إنشاء طلبات توصية';
$string['notificationcompleted_body'] = 'عزيزي {$a->recipient} ، تم الانتهاء من توصية جديدة على {$a->site} وينتظر الآن أن يتم قبولها. المشارك: {$a->participant} اسم الشخص الموصى به: {$a->name} لعرض التوصية اتبع الرابط: إذا كنت بحاجة إلى مساعدة ، يرجى الاتصال بمسؤول الموقع ،';
$string['notificationcompleted_short'] = 'توصية جديدة';
$string['notificationcompleted_subject'] = '{$a->courseshortname}: {$a->modulename}: توصية جديدة';
$string['notificationstatuschanged_body'] = 'عزيزي {$a->recipient} ، هذا هو لإعلامك عن التغيير في حالة التوصية التي طلبتها. اسم الشخص الموصى به: {$a->name} البريد الإلكتروني: {$a->email} الحالة الجديدة: و <b>لعرض</b> جميع طلبات التوصية الخاصة بك اتبع الرابط: و إذا كنت بحاجة إلى مساعدة ، يرجى الاتصال بمسؤول الموقع ، و';
$string['notificationstatuschanged_short'] = '{$a->courseshortname}: {$a->modulename}: تم تغيير حالة طلب التوصية';
$string['notificationstatuschanged_subject'] = 'تم تغيير حالة طلب التوصية';
$string['options'] = 'خيارات';
$string['options_help'] = 'حدد خيار واحد في كل سطر ، بادئة كل سطر مع الوزن و / علامة. يجب أن تكون جميع الأوزان مختلفة ، على سبيل المثال:</pre><br><pre>1/سيئة<br>3/جيد<br>5/ممتاز';
$string['pluginadministration'] = 'إدارة طلبات التوصية';
$string['pluginname'] = 'طلب التوصية';
$string['prefillwith'] = 'تعبئة مسبقة مع:';
$string['preview'] = 'معاينة التوصية';
$string['question'] = 'مسألة';
$string['questiontype'] = 'نوع';
$string['recommend:accept'] = 'قبول التوصيات المكتملة ورفضها';
$string['recommend:addinstance'] = 'إضافة نشاط جديد لطلب التوصية';
$string['recommendationaccepted'] = 'التوصية المقبولة';
$string['recommendationfor'] = 'التوصية المتعلقة بالبريد الإلكتروني {$a}';
$string['recommendationrejected'] = 'التوصية المرفوضة';
$string['recommendationtitle'] = 'التوصية {$a}';
$string['recommendatorname'] = 'اسم الشخص الموصى به';
$string['recommend:delete'] = 'حذف أي طلب أو توصية';
$string['recommend:editquestions'] = 'تحرير الأسئلة في التوصية';
$string['recommendname'] = 'اسم';
$string['recommendname_help'] = 'اسم النشاط كما هو موضح في صفحة الدورة الدراسية ، لا يظهر للشخص الموصى به.';
$string['recommend:request'] = 'طلب توصية جديدة';
$string['recommend:viewdetails'] = 'عرض تفاصيل التوصية (المطلوبة والمنجزة)';
$string['rejectrecommendation'] = 'رفض';
$string['requestdeleted'] = 'تم حذف الطلب';
$string['requestemailsubject'] = 'طلب عنوان البريد الإلكتروني';
$string['requestemailtemplate'] = 'نموذج طلب البريد الإلكتروني';
$string['requestinstructions'] = 'استخدم هذا النموذج لإرسال طلبات إلى ما يصل إلى {$a} الأشخاص الذين يستطيعون التوصية بك. وسيتلقى كل شخص يوصي رسالة بريد إلكتروني مع وصلة إلى نموذج توصية عبر الإنترنت. كن حذرا عند ملء هذا النموذج ، بعد إرسال طلب التوصية لن تكون قادرا على إجراء أي تغييرات.';
$string['requestinstructionsmult'] = 'لا تحتاج إلى إرسال جميع الطلبات دفعة واحدة ، يمكنك العودة في إرسال طلبات إضافية في أي وقت.';
$string['requestscreated'] = 'تم إنشاء طلب (طلبات) التوصية.';
$string['requestsent'] = 'أُرسل طلب التوصية';
$string['requestssettings'] = 'إعدادات الطلبات';
$string['requesttemplatebody'] = 'عزيزي {NAME} {PARTICIPANT} طلبت منك توصية على. لملء استمارة التوصية عبر الإنترنت يرجى اتباع الرابط: {LINK} إذا كنت بحاجة إلى مساعدة ، يرجى الاتصال بمسؤول الموقع ، {ADMIN}';
$string['requesttemplatesubject'] = 'طلب توصية من {SITE}';
$string['requiredrecommendgroup'] = 'التوصيات الواردة';
$string['requiredrecommendgroup_help'] = 'إذا لم يتم تحديد الإعداد “عد التوصيات المقبولة فقط” ، فسيتم حساب التوصيات المكتملة التي لم يتم مراجعتها بعد من قبل المعلم. ولكن إذا تم رفض التوصية المكتملة في وقت لاحق من قبل المعلم ، قد يصبح النشاط المكمل غير مكتمل مرة أخرى.';
$string['resend'] = 'إعادة إرسال الطلب';
$string['selectquestiontype'] = 'تحديد نوع السؤال';
$string['sendnow'] = 'إرسال دون تأخير';
$string['status'] = 'منزلة';
$string['status0'] = 'مجدولة';
$string['status1'] = 'أُرسل طلب التوصية';
$string['status2'] = 'رفض طلب التوصية';
$string['status3'] = 'أُنجزت التوصية';
$string['status4'] = 'التوصية المرفوضة';
$string['status5'] = 'التوصية المقبولة';
$string['suredeletequestion'] = 'هل تريد بالتأكيد حذف هذا السؤال ؟ كما ستحذف جميع الردود على هذا السؤال الواردة في التوصيات الحالية';
$string['taskname'] = 'إرسال طلبات توصية مجدولة';
$string['thanksforrecommendation'] = 'شكرا لك ، تمت معالجة توصيتك.';
$string['timecompleted'] = 'اكتمل';
$string['timerequested'] = 'مطلوب';
$string['typelabel'] = 'نص التفسير بدون التحكم في الإدخال';
$string['typeradio'] = 'مجموعة من أزرار الراديو';
$string['typetextarea'] = 'نص متعدد الأسطر مع محرر';
$string['typetextfield'] = 'حقل نص سطر واحد';
$string['yourrecommendations'] = 'توصياتكم';
