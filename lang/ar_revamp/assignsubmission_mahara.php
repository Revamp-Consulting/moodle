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

$string['assign_submission_mahara_description'] = 'وظائف ماهارا المستخدمة في ماهارا محفظة تعيين تقديم المساعد. <br />نشر هذه الخدمة على موقع موودل ليس له أي تأثير. الاشتراك في هذه الخدمة إذا كنت تريد أن تكون قادرا على استخدام الواجبات مع {$a}. <br />';
$string['assign_submission_mahara_name'] = 'تعيين تقديم خدمات مهرة';
$string['collectionsby'] = 'المبالغ المحصلة على العنوان التالي: {$a}';
$string['defaultlockpages'] = 'الافتراضي “{$a}”';
$string['defaultlockpages_help'] = 'الإعداد الافتراضي لاستخدامه لإعداد “{$a}” في مهام Mahara الجديدة.';
$string['defaulton'] = 'ممكّن بشكل افتراضي';
$string['defaulton_help'] = 'إذا تم تعيينها ، سيتم تمكين طريقة الإرسال هذه بشكل افتراضي لجميع المهام الجديدة.';
$string['defaultsite'] = 'الافتراضي “{$a}”';
$string['defaultsite_help'] = 'الإعداد الافتراضي لاستخدامه لإعداد “{$a}” في مهام Mahara الجديدة.';
$string['emptysubmission'] = 'لم تقم باختيار الصفحة التي تريد إرسالها.';
$string['enabled'] = 'محفظة ماهارا';
$string['enabled_help'] = 'إذا تم تمكين الطلاب ، يمكن تقديم صفحات ماهارا للتقييم في موودل. يجب تكوين موقع Mahara بالفعل لشبكة mnet مع هذا الموقع Moodle.';
$string['errorinvalidhost'] = 'معرف مضيف غير صالح محدد';
$string['errorinvalidstatus'] = 'خطأ المطور: تم إرسال حالة إرسال غير صالحة إلى assign_request_mahara:: set_mahara_request_status ()';
$string['errormnetrequest'] = 'أدت محاولة إرسال طلب mnet إلى خطأ: {$a}';
$string['errorvieworcollectionalreadysubmitted'] = 'تعذر إرسال طريقة عرض أو مجموعة Mahara المحددة. الرجاء اختيار طريقة عرض أخرى.';
$string['eventassessableuploaded'] = 'تم تقديم صفحة ماهارا أو مجموعة.';
$string['lockpages'] = 'تأمين الصفحات المرسلة';
$string['lockpages_help'] = 'إذا تم تحديد “نعم ، حافظ على القفل” ، سيتم تأمين صفحات Mahara والمجموعات المقدمة من التحرير في Mahara وستبقى مقفلة بعد الدرجات. إذا كان “نعم ، ولكن إلغاء القفل بعد الدرجات” ، سيتم إلغاء تأمين الصفحة أو المجموعة بعد تصنيف التقديم ، أو ، إذا تم استخدام وضع علامات سير العمل ، فسيتم إلغاء قفلها عند إصدار العلامات إلى الطالب.';
$string['mahara'] = 'محفظة ماهارا';
$string['nomaharahostsfound'] = 'لم يتم العثور على مضيفين ماهارا.';
$string['noneselected'] = 'لم يتم تحديد أي شيء';
$string['noviewscreated'] = 'ليس لديك أي صفحات أو مجموعات متاحة من Mahara. يرجى <a target="_blank" href="{$a->jumpurl}">النقر هنا</a> لزيارة “{$a->name}” وإنشاء واحدة جديدة.';
$string['option_collections'] = 'المقتنيات';
$string['option_views'] = 'المشاهدات';
$string['outputforlog'] = '{$a->remotehostname}: {$a->viewtitle} (عرض المعرف:';
$string['outputforlognew'] = 'تقديم جديد على العنوان التالي: {$a}.';
$string['pluginname'] = 'محفظة ماهارا';
$string['previousattemptsnotvisible'] = 'المحاولات السابقة مع البرنامج المساعد تقديم Mahara غير مرئية.';
$string['privacy:metadata:assignment'] = 'معرف المهمة';
$string['privacy:metadata:assignsubmission_mahara'] = 'يخزن معلومات حول صفحات Mahara والمجموعات المقدمة إلى المهام.';
$string['privacy:metadata:auth_mnet'] = 'يستخدم إرسال تعيين ماهارا mnet لتوصيل المستخدمين إلى ماهارا.';
$string['privacy:metadata:iscollection'] = 'هل هذا التقديم صفحة أو مجموعة';
$string['privacy:metadata:submission'] = 'معرف التقديم';
$string['privacy:metadata:viewid'] = 'معرف صفحة ماهارا أو مجموعة';
$string['privacy:metadata:viewstatus'] = 'حالة صفحة أو مجموعة ماهارا';
$string['privacy:metadata:viewtitle'] = 'عنوان صفحة أو مجموعة ماهارا';
$string['privacy:metadata:viewurl'] = 'عنوان URL لصفحة أو مجموعة ماهارا';
$string['privacy:path'] = 'صفحات ومجموعات ماهارا';
$string['selectmaharaview'] = 'اختر إحدى صفحات محفظتك أو مجموعاتك المتاحة من القائمة أدناه ، أو <a target="_blank" href="{$a->jumpurl}">انقر هنا</a> لزيارة “{$a->name}” وإنشاء صفحة جديدة.';
$string['site'] = 'موقع';
$string['site_help'] = 'يتيح لك هذا الإعداد تحديد موقع Mahara الذي يجب على الطلاب إرسال صفحاتهم منه.';
$string['viewsby'] = 'صفحات البريد الإلكتروني {$a}';
$string['yeskeeplocked'] = 'نعم ، ابقي مغلقاً';
$string['yesunlock'] = 'نعم ، ولكن فتح بعد الدرجات';
