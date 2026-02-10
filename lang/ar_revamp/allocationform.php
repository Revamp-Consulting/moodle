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

$string['accessdenied'] = 'نموذج تخصيص تم رفض الوصول';
$string['add_option'] = 'إضافة خيار جديد';
$string['allocationform'] = 'نموذج تخصيص';
$string['allocationform:addinstance'] = 'إضافة نموذج تخصيص جديد';
$string['allocationform:edit'] = 'تحرير نماذج التخصيص';
$string['allocationform_instructions'] = 'يجب عليك ترتيب خيارات {$a->choices} ، سيتم تخصيصك إلى {$a->allocation} من الخيارات. {$a->extratext}';
$string['allocationformname'] = 'اسم نموذج تخصيص';
$string['allocationformname_help'] = 'اسم نموذج التخصيص هذا ، سيتم استخدامه لربط النموذج.';
$string['allocationform_notwant'] = 'يمكنك تحديد خيار واحد لا ترغب في تخصيصه له.';
$string['allocationform:reallocate'] = 'فرض إعادة تخصيص';
$string['allocationform:reopen'] = 'السماح للمستخدم بإعادة فتح نموذج تخصيص.';
$string['allocationform:viewallocations'] = 'عرض جميع عمليات التخصيص التي تم إجراؤها';
$string['allocationform:viewform'] = 'عرض نماذج التخصيص';
$string['allocations'] = 'المخصصات';
$string['allocations_not_visible'] = 'تحذير: لا يمكن مشاهدة التوزيعات إلا من قبل المحررين حتى يتم توفيرها.';
$string['allocationviewed'] = 'عرض نموذج تخصيص';
$string['al_notwant'] = 'لا أريد';
$string['al_notwant_help'] = 'حدد خيارًا لا ترغب في تخصيصه له';
$string['availabilityheading'] = 'توفر النموذج';
$string['back_to_edit'] = 'التبديل إلى وضع التحرير';
$string['back_to_edit_warning'] = 'سيؤدي ذلك إلى حذف جميع المعلومات المقدمة إلى النموذج.';
$string['before_start'] = 'لم يتم بعد تمرير تاريخ بدء نموذج التخصيص هذا.';
$string['choice'] = 'الاختيار {$a->choice}';
$string['choiceheading'] = 'خيارات الإعداد';
$string['choice_help'] = 'حدد خيارًا ترغب في تخصيصه له.';
$string['cron'] = 'معالجة الخلفية لنماذج تخصيص';
$string['csvgenerated'] = 'تم إنشاء CSV';
$string['currentstate'] = 'الحالة الحالية:';
$string['deadline'] = 'الموعد النهائي';
$string['deadline_help'] = 'في آخر مرة يتمكن فيها المستخدمون من تحديد عمليات التخصيص الخاصة بهم ، يعد ذلك أيضًا أقرب وقت يتم فيه وضع نموذج تخصيص في قائمة الانتظار حتى تحدث عملية التخصيص.';
$string['deadline_message'] = 'الموعد النهائي لملء هذا النموذج هو: {$a->deadline}';
$string['deadline_passed'] = 'لقد مر الموعد النهائي لهذا النموذج ، إذا قمت بتفعيله الآن ، فستبدأ المعالجة فورًا.';
$string['defaultrole'] = 'الدور الافتراضي';
$string['defaultrole_help'] = 'تعيين الدور الافتراضي الذي سيتم استخدامه لتحديد المستخدمين الذين سيتم تخصيصهم باستخدام النشاط';
$string['deny_access'] = 'ليس لديك الإذن لعرض نموذج التخصيص هذا.';
$string['disallow_list'] = 'قائمة عدم السماح';
$string['disallow_list_help'] = 'لن يتمكن جميع المستخدمين الذين تم فحصهم من تحديد {$a- > option_name}';
$string['duplicate_choice'] = 'يمكنك اختيار اختيار مرة واحدة فقط';
$string['duplicateoption'] = 'خطأ: تعذر حفظ التغييرات في قاعدة البيانات. هذا على الأرجح بسبب إدخال اسم خيار مكرر';
$string['editingmode'] = 'تحرير';
$string['form_allocation_error'] = 'خطأ في البريد الإلكتروني {$a->formid}:';
$string['form_allocation_error2'] = 'خطأ: غير قادر على تخصيص معرف المستخدم {$a->userid}';
$string['generate_allocation_csv'] = 'إنشاء كسف من تخصيصات المستخدم';
$string['generate_csv'] = 'توليد كسف من خيارات المستخدم';
$string['invalidstate'] = 'تم تمرير تغيير حالة غير صالح إلى نموذج التخصيص';
$string['make_active'] = 'جعل النموذج نشطاً';
$string['modulename'] = 'نموذج تخصيص';
$string['modulename_help'] = 'يمكن استخدام نموذج التخصيص لتعيين الطلاب إلى ما بين واحد وعشرة خيارات (على سبيل المثال الوحدات ، الواجبات ، المواضع...) يحدد المعلم: * قائمة الخيارات المتاحة للطلاب. * عدد الطلاب الذين يمكن تعيينهم لخيار. * كم عدد الخيارات التي يتم تعيينها للطلاب (بين واحد وعشرة) * كم عدد الخيارات التي يمكن للطالب ترتيبها (بين واحد وعشرة) * إذا كان الطلاب قادرين على تحديد خيار أنهم لا ترغب في أن تخصص ل. * النقطة الأخيرة التي يمكن للطلاب تقديم خيار. تحذير: عند تحويل النشاط من الوضع النشط مرة أخرى إلى وضع التحرير ، سيتم حذف أي اختيارات قام بها الطلاب. بعد تاريخ الإغلاق ، سيحاول النموذج القيام بتخصيص “أفضل ملاءمة” للطلاب بحيث: * كما يتم تعيين العديد من الطلاب إلى خيارات عالية على ترتيبها قدر الإمكان. * لن يتم تعيين الطلاب إلى خيار يختارونه باسم “لا تريد”. * لن يتم تعيين الطلاب إلى الخيارات التي لديهم تم تقييد الاختيار. * الطلاب الذين لا تجعل الاختيار سيتم تخصيص الماضي. بعد أن تتم معالجة المخصصات المعلمين قد: * مراجعة النتيجة وammend عدد الطلاب المخصص للخيارات قبل أن يطلق النتائج للطلاب. * الحصول على csv من خيارات الطلاب. * الحصول على csv من المخصصات.';
$string['modulenameplural'] = 'نماذج تخصيص';
$string['noallocationforms'] = 'لم يتم العثور على نماذج تخصيص لهذه الدورة';
$string['no_allocations'] = 'لم يتم العثور على عمليات تخصيص';
$string['noformdatapassed'] = 'لم يتم تمرير أي بيانات نموذج. لم يتم إجراء أي تحديث.';
$string['not_active'] = 'نموذج التخصيص غير متوفر ، يرجى المحاولة مرة أخرى لاحقاً.';
$string['not_enough_slots'] = 'لا تتوفر فتحات كافية لجميع الأشخاص المؤهلين للمهمة';
$string['notrequired'] = 'غير مطلوب';
$string['notsaved'] = 'لم يتم حفظها ، لم يكن لديك الدور المطلوب.';
$string['not_set'] = 'يجب أن تختار';
$string['notwant'] = 'تضمين لا تريد';
$string['notwant_help'] = 'إذا تم تحديد المستخدم سيتم إعطاء oportunity لتحديد خيار لا يرغبون في تخصيصه ل';
$string['numberofallocations'] = 'المخصصات لكل مستخدم';
$string['numberofallocations_help'] = 'عدد الخيارات التي سيتم تخصيصها للمستخدم';
$string['numberofchoices'] = 'عدد الخيارات';
$string['numberofchoices_help'] = 'عدد الخيارات التي سيتعين على المستخدم اختيارها';
$string['ok_to_continue'] = 'هل أنت متأكد من رغبتك في المتابعة ؟';
$string['optionedited'] = 'تم تحرير الخيار';
$string['option_form_header'] = 'خيار جديد';
$string['option_heading'] = 'العنوان';
$string['option_heading_help'] = 'عنوان ليتم عرضه بشكل imediatly فوق هذا الخيار.';
$string['option_list'] = 'قائمة الخيارات';
$string['option_maxallocation'] = 'الحد الأقصى للمخصصات';
$string['option_maxallocation_help'] = 'الحد الأقصى لعدد الأشخاص الذين يمكن تخصيصهم لهذا الخيار.';
$string['option_maxallocation_invalid'] = 'لم يتم تعيين الحد الأقصى للمخصصات';
$string['option_name'] = 'اسم الخيار';
$string['option_name_help'] = 'سيتم عرض اسم الخيار للمستخدم.';
$string['option_restricted'] = 'المستخدمون المقيدون';
$string['overviewclose'] = 'تاريخ الإغلاق: {$a->closedate}';
$string['overviewname'] = 'المخصصات: {$a->link}';
$string['overviewready'] = 'تخصيص الخاص بك متاح.';
$string['overviewreview'] = 'جاهز للمراجعة ، الأشخاص الذين تم تخصيصهم لا يمكنهم رؤية النتائج.';
$string['people'] = 'عدد الأشخاص الذين سيتم تخصيصهم';
$string['permissionedited'] = 'تم تحرير الإذن';
$string['pluginadministration'] = 'إدارة نموذج تخصيص';
$string['pluginname'] = 'نماذج تخصيص (نماذج eForms)';
$string['processedmode'] = 'تم تجهيزها';
$string['processmode'] = 'معالجة';
$string['queued_for_processing'] = 'نموذج التخصيص ينتظر أن يتم معالجته... يرجى العودة لاحقا.';
$string['readymode'] = 'نشيط';
$string['reprocess'] = 'إعادة توزيع القوة';
$string['reprocess_warning'] = 'سيؤدي هذا إلى حذف كافة عمليات التخصيص الحالية';
$string['requirechoice'] = 'يتطلب الاختيار';
$string['restrict'] = 'حدد';
$string['restrictionsexceeded'] = 'لقد تجاوزت عدد القيود القابلة للتطبيق للمستخدم (المستخدمين) {$a->users}. مطلوب على الأقل {$a->numberofchoices} الخيارات المتاحة لكل مستخدم.';
$string['reviewmode'] = 'مراجعة';
$string['roleselect'] = 'الدور المقرر تخصيصه';
$string['roleselect_help'] = 'حدد دور المستخدمين في هذه الدورة التي سيتم تخصيصها باستخدام هذا النموذج.';
$string['saved'] = 'الخيارات المحفوظة ، يمكنك الآن العودة إلى الدورة';
$string['search:activity'] = 'نموذج تخصيص - معلومات عن النشاط';
$string['show_allocations'] = 'إتاحة عمليات التخصيص';
$string['show_course'] = 'العودة إلى {$a->coursename}';
$string['slots'] = 'عدد المساحات المخصصة للتخصيص';
$string['startdate'] = 'تاريخ البدء';
$string['startdate_help'] = 'في أقرب وقت أن المستخدمين سوف تكون قادرة على تحديد تخصيصات الخاصة بهم.';
$string['statechanged'] = 'الدولة تغيرت';
$string['trackcompletion'] = 'تتطلب تقديم خيار لإكمال هذا النشاط ؟';
$string['unallocated'] = 'غير مخصص';
