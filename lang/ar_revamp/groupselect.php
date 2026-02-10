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

$string['action'] = 'عمل';
$string['assignedteacher'] = 'المشرف';
$string['assigngroup'] = 'تعيين المشرفين على المجموعات';
$string['assigngroup_help'] = 'إذا تم تعيين, تمكين زر الذي يعين المشرفين لمجموعات (إذا كان بالطبع المشرفين). المشرفون المعينون ليسوا أعضاء في المجموعة ، لكنهم يظهرون في ملف التصدير وفي العرض الرئيسي (إذا تم ضبطه). مفيدة إذا كان بالطبع يستخدم المساعدين للتعامل مع المجموعات. يمكن تعيين هذا الإذن بشكل أكبر في قدرات الدور.';
$string['cannotselectclosed'] = 'لا يمكنك أن تصبح عضوا في المجموعة بعد الآن.';
$string['cannotselectmaxed'] = 'لا يمكنك الانضمام إلى مجموعة {$a} - الحد الأقصى لعدد الأعضاء الوصول.';
$string['cannotselectnocap'] = 'لا يسمح لك بتحديد مجموعة.';
$string['cannotselectnoenrol'] = 'يجب أن تكون مسجلاً في الدورة لكي تصبح عضواً في المجموعة.';
$string['cannotunselectclosed'] = 'لا يمكنك ترك المجموعة أكثر من ذلك';
$string['creategroup'] = 'إنشاء مجموعة جديدة';
$string['deleteallgrouppasswords'] = 'حذف كافة كلمات مرور المجموعة';
$string['deleteemptygroups'] = 'حذف المجموعة عند مغادرة آخر مشارك';
$string['deleteemptygroups_help'] = 'إذا تم تعيينها ، يقوم تلقائيًا بحذف المجموعة عند مغادرة آخر مشارك منها';
$string['description'] = 'وصف المجموعة';
$string['duedate'] = 'تاريخ الاستحقاق';
$string['edittooltip'] = 'انقر للتحرير';
$string['enablepermissions'] = 'أذونات عامة';
$string['eventexportlinkcreated'] = 'تم إنشاء ارتباط تصدير';
$string['eventgroupteacheradded'] = 'وأضاف المعلم المشرف';
$string['export'] = 'إنشاء ارتباط تنزيل لملف بيانات المجموعة (CSV)';
$string['export_download'] = 'تنزيل ملف CSV';
$string['fromallgroups'] = 'جميع المجموعات';
$string['globalpassword_help'] = 'تعيين كلمة مرور عمومية للانضمام إلى المجموعة. تجاوز تعيين كلمات مرور المشاركين.';
$string['groupid'] = 'معرف المجموعة';
$string['groupselect:addinstance'] = 'إضافة اختيار ذاتي لمجموعة جديدة';
$string['groupselect:assign'] = 'السماح بتعيين المشرفين على المجموعات';
$string['groupselect:create'] = 'السماح بإنشاء مجموعة';
$string['groupselect:export'] = 'السماح بتصدير أعضاء المجموعة';
$string['groupselect:select'] = 'السماح بأن تصبح عضواً في المجموعة';
$string['groupselect:unselect'] = 'السماح بترك المجموعة';
$string['hidefullgroups'] = 'إخفاء المجموعات الكاملة من العرض الرئيسي';
$string['hidefullgroups_help'] = 'إذا تم تعيينها ، يخفي جميع المجموعات ، التي وصلت إلى الحد الأقصى لعدد الأعضاء ، من عرض القائمة الرئيسية (باستثناء user\'s المجموعة الخاصة). قد يكون مفيدًا إذا كان النشاط يحتوي على الكثير من المجموعات.';
$string['incorrectpassword'] = 'كلمة مرور غير صحيحة';
$string['managegroups'] = 'إدارة المجموعات';
$string['maxcharlenreached'] = 'تم الوصول إلى الحد الأقصى لعدد الأحرف';
$string['maxgroupmembership'] = 'الحد الأقصى لعدد المجموعات للمشاركة في';
$string['maxgroupmembership_error_low'] = 'لا يسمح بالأرقام السالبة!';
$string['maxgroupmembership_help'] = 'الحد الأقصى لعدد المجموعات للمشاركة فيها. A 0 يعني عدم وجود مشاركة ممكنة.';
$string['maxlimitreached'] = 'الحد الأقصى للعدد الذي تم الوصول إليه';
$string['maxmembers'] = 'الحد الأقصى لعدد الأعضاء لكل مجموعة';
$string['maxmembers_error_low'] = 'لا يسمح بالأرقام السالبة! استخدم 0 لأجل غير محدود!';
$string['maxmembers_error_smaller_minmembers'] = 'يجب أن يكون أكبر من الحد الأدنى للمشاركين في كل مجموعة!';
$string['maxmembers_help'] = 'الحد الأقصى لعدد الأعضاء لكل مجموعة. استخدم 0 لعدد غير محدود.';
$string['maxmembers_icon'] = 'المجموعة لديها عدد كبير جدا من الأعضاء';
$string['maxmembers_notification'] = 'مجموعتك لديها عدد كبير جدا من الأعضاء! الحد الأقصى هو {$a}.';
$string['member'] = 'عضو';
$string['membercount'] = 'عد';
$string['membershidden'] = 'قائمة الأعضاء غير متوفرة';
$string['memberslist'] = 'الأعضاء';
$string['minmembers'] = 'الحد الأدنى للأعضاء لكل مجموعة';
$string['minmembers_error_bigger_maxmembers'] = 'يجب أن يكون الحد الأدنى لحجم المجموعة أصغر من الحد الأقصى للمشاركين في كل مجموعة!';
$string['minmembers_error_low'] = 'لا يسمح بالأرقام السالبة للحد الأدنى لحجم المجموعة! استخدم 0 للتعطيل!';
$string['minmembers_help'] = 'الحد الأدنى لعدد الأعضاء لكل مجموعة. إضافة إشعارات لأعضاء المجموعات التي هي تحت هذا الحد. الافتراضي هو 0 (معطل).';
$string['minmembers_icon'] = 'عدد أعضاء المجموعة أقل مما هو مطلوب';
$string['minmembers_notification'] = 'عدد أعضاء مجموعتك أقل مما هو مطلوب! {$a} كحد أدنى.';
$string['miscellaneoussettings'] = 'إعدادات متنوعة';
$string['modulename'] = 'الاختيار الذاتي للمجموعة';
$string['modulename_help'] = '<p>يتيح للمشاركين إنشاء مجموعات وتحديدها. الميزات: </p><ul><li>يمكن للمشاركين إنشاء مجموعات ، ومنحهم وصفا وتعيين لهم كلمة مرور محمية ، إذا أراد</li><li>يمكن للمشاركين اختيار والانضمام إلى مجموعات</li><li>يمكن تعيين المشرفين لمجموعات</li><li>المعلم تصدير قائمة مجموعة بالطبع كملف CSV</li><li>التوافق الكامل مع الأساسية مجموعات الموودل: قد يتم إنشاء المجموعات بوسائل أخرى إذا لزم الأمر ، وتدعم تقديم مهمة المجموعة وما إلى ذلك.</li></ul>';
$string['modulenameplural'] = 'التحديدات الذاتية للمجموعة';
$string['nogroups'] = 'لا توجد مجموعات متاحة للاختيار من بينها ، آسف.';
$string['notavailableanymore'] = 'اختيار المجموعة غير متوفر بعد الآن ، آسف (منذ {$a}).';
$string['notavailableyet'] = 'وسيتاح اختيار المجموعة على العنوان التالي: {$a}.';
$string['notifyexpiredselection'] = 'إظهار الرسالة ، إذا تم الوصول إلى فتح حتى التاريخ';
$string['notifyexpiredselection_help'] = 'إذا تم تعيين ، ستظهر رسالة إذا تم الوصول إلى فتح حتى التاريخ';
$string['ok'] = 'طيب';
$string['password'] = 'يتطلب كلمة مرور';
$string['pluginadministration'] = 'إدارة الوحدة النمطية';
$string['pluginname'] = 'الاختيار الذاتي للمجموعة';
$string['privacy:metadata'] = 'البرنامج المساعد مجموعة الاختيار الذاتي لا تخزن أي بيانات شخصية.';
$string['removeallsupervisors'] = 'إزالة المشرفين على المجموعة';
$string['saving'] = 'جاري الحفظ...';
$string['select'] = 'انضم إلى {$a}';
$string['selectconfirm'] = 'هل تريد حقا أن تصبح عضوا في المجموعة <em>{$a}</em>؟';
$string['selectgroupaction'] = 'تحديد مجموعة';
$string['showassignedteacher'] = 'إظهار المشرفين المعينين';
$string['showassignedteacher_help'] = 'إذا تم تعيين المشرفين المعينين سوف تظهر في أعضاء المجموعة. مفيدة إذا كان المشاركون بحاجة إلى معرفة معلمهم المعين';
$string['studentcancreate'] = 'يمكن للمشاركين إنشاء مجموعات';
$string['studentcancreate_help'] = 'إذا تم تعيينها ، يمكن للمشاركين بدون مجموعة (في التجميع المحدد) إنشاء مجموعات. يمكن تعيين هذا الإذن بشكل أكبر في قدرات الدور.';
$string['studentcanjoin'] = 'يمكن للمشاركين الانضمام إلى المجموعات';
$string['studentcanjoin_help'] = 'إذا تم تعيينها ، يمكن للمشاركين الانضمام إلى المجموعات. يمكن تعيين هذا الإذن بشكل أكبر في قدرات الدور.';
$string['studentcanleave'] = 'يمكن للمشاركين ترك المجموعات';
$string['studentcanleave_help'] = 'إذا تم تعيينها ، يمكن للمشاركين ترك المجموعات. يمكن تعيين هذا الإذن بشكل أكبر في قدرات الدور.';
$string['studentcansetdesc'] = 'يمكن للمشاركين تعيين وتعديل وصف المجموعة';
$string['studentcansetdesc_help'] = 'إذا تم تعيين ، يمكن للمشاركين تعيين وصف مجموعة عند إنشاء واحد وأعضاء المجموعة يمكن تحريره.';
$string['studentcansetenrolmentkey'] = 'يمكن للمشاركين تعيين كلمات المرور للانضمام إلى المجموعات';
$string['studentcansetenrolmentkey_help'] = 'إذا تم تعيينها ، يمكن للمشاركين تعيين مفتاح التسجيل للانضمام إلى المجموعات.';
$string['studentcansetgroupname'] = 'يمكن للمشاركين تعيين اسم مجموعات جديدة';
$string['studentcansetgroupname_help'] = 'إذا تم تعيين ، يمكن للمشاركين تعيين اسم المجموعة للمجموعات الجديدة.';
$string['supervisionrole'] = 'دور المشرف';
$string['supervisionrole_help'] = 'تحديد دور المشرفين (المعلمين غير المحررين رسميا).';
$string['targetgrouping'] = 'تحديد مجموعات من التجميع';
$string['timeavailable'] = 'فتح من';
$string['timeavailable_error_past_timedue'] = 'لا يمكن البدء بعد تاريخ الاستحقاق!';
$string['timedue'] = 'فتح حتى';
$string['timedue_error_pre_timeavailable'] = 'لا يمكن الانتهاء قبل تاريخ البدء!';
$string['unassigngroup'] = 'إلغاء تعيين المشرفين من المجموعات';
$string['unassigngroup_confirm'] = 'سيؤدي ذلك إلى إلغاء تعيين المشرفين من المجموعات. هل أنت متأكد ؟';
$string['unselect'] = 'ترك مجموعة {$a}';
$string['unselectconfirm'] = 'هل تريد حقا ترك المجموعة <em>{$a}</em>؟';
