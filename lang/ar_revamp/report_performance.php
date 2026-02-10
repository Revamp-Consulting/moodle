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

$string['check_backup'] = 'النسخ الاحتياطي التلقائي';
$string['check_backup_comment_disable'] = 'قد يتأثر الأداء أثناء عملية النسخ الاحتياطي. إذا تم تمكينها ، يجب جدولة النسخ الاحتياطية خارج أوقات الذروة.';
$string['check_backup_comment_enable'] = 'قد يتأثر الأداء أثناء عملية النسخ الاحتياطي. يجب جدولة النسخ الاحتياطية خارج أوقات الذروة.';
$string['check_backup_details'] = 'سيؤدي تمكين النسخ الاحتياطي الآلي تلقائيًا إلى إنشاء أرشيفات لجميع الدورات التدريبية على الخادم في الوقت الذي حددته. <p>أثناء هذه العملية ، سوف تستهلك المزيد من موارد الخادم وقد تؤثر على الأداء. </p>';
$string['check_cachejs_comment_disable'] = 'إذا تم تمكين ، يتم تحسين أداء تحميل الصفحة.';
$string['check_cachejs_comment_enable'] = 'إذا تم تعطيل الصفحة ، قد يتم تحميل بطيئة.';
$string['check_cachejs_details'] = 'يعمل التخزين المؤقت والضغط على جافا سكريبت بشكل كبير على تحسين أداء تحميل الصفحة. يوصى بشدة لمواقع الإنتاج.';
$string['check_debugmsg_comment_developer'] = 'إذا تم تعيينها إلى قيمة أخرى غير المطور ، فقد يتم تحسين الأداء بشكل طفيف.';
$string['check_debugmsg_comment_nodeveloper'] = 'إذا تم تعيينه على المطور ، فقد يتأثر الأداء قليلاً.';
$string['check_debugmsg_details'] = 'نادرا ما يكون هناك أي ميزة في الذهاب إلى مستوى المطور ، ما لم يطلب من قبل المطور. <p>بمجرد الحصول على رسالة الخطأ ، ونسخها ولصقها في مكان ما ، يوصى بشدة بإعادة Debug إلى NONE. يمكن أن تعطي رسائل التصحيح أدلة للقراصنة على إعداد موقعك وقد تؤثر على الأداء. </p>';
$string['check_enablestats_comment_disable'] = 'وقد يتأثر الأداء بتجهيز الإحصاءات. إذا تم تمكين ، يجب تعيين إعدادات الإحصاءات بحذر.';
$string['check_enablestats_comment_enable'] = 'وقد يتأثر الأداء بتجهيز الإحصاءات. يجب تعيين إعدادات الإحصاءات بحذر.';
$string['check_enablestats_details'] = 'سيؤدي تمكين هذا إلى معالجة السجلات في cronjob وجمع بعض الإحصاءات. اعتمادا على كمية حركة المرور على موقعك ، وهذا يمكن أن يستغرق بعض الوقت. <p>أثناء هذه العملية ، سوف تستهلك المزيد من موارد الخادم وقد تؤثر على الأداء. </p>';
$string['check_themedesignermode_comment_disable'] = 'إذا تم تمكينها ، لن يتم تخزين الصور وأوراق الأنماط مؤقتًا ، مما يؤدي إلى تدهور كبير في الأداء.';
$string['check_themedesignermode_comment_enable'] = 'إذا تم تعطيلها ، يتم تخزين الصور وأوراق الأنماط مؤقتًا ، مما يؤدي إلى تحسينات كبيرة في الأداء.';
$string['check_themedesignermode_details'] = 'هذا غالبا ما يكون سبب بطء مواقع الموودل. في<p>المتوسط ، قد يستغرق الأمر ضعف مقدار وحدة المعالجة المركزية على الأقل لتشغيل موقع Moodle مع تمكين وضع مصمم السمة. </p>';
$string['comments'] = 'تعليقات';
$string['disabled'] = 'معطل';
$string['edit'] = 'تعديل';
$string['enabled'] = 'ممكّن';
$string['issue'] = 'العدد';
$string['morehelp'] = 'المزيد من المساعدة';
$string['performancereportdesc'] = 'يسرد هذا التقرير القضايا التي قد تؤثر على أداء الموقع {$a}';
$string['performance:view'] = 'عرض تقرير الأداء';
$string['pluginname'] = 'لمحة عامة عن الأداء';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد نظرة عامة على الأداء بتخزين أي بيانات شخصية.';
$string['value'] = 'قيمة';

// Text not changed
