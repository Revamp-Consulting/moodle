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

$string['addgroup'] = 'إضافة إلى المجموعة';
$string['coursesort'] = 'فرز قائمة الدورات';
$string['coursesort_help'] = 'يحدد هذا ما إذا كانت قائمة الدورات التي يمكن ربطها مرتبة حسب ترتيب الفرز (أي الترتيب المحدد في إدارة الموقع > الدورات > إدارة الدورات والفئات) أو حسب الترتيب الأبجدي حسب إعداد الدورة.';
$string['creategroup'] = 'إنشاء مجموعة جديدة';
$string['defaultgroupnametext'] = '{$a->name} دورة: {$a->increment}';
$string['enrolmetasynctask'] = 'مهمة مزامنة التسجيل الفوقية';
$string['linkedcourse'] = 'رابط بالطبع';
$string['meta:config'] = 'تكوين مثيلات تسجيل التعريف';
$string['meta:selectaslinked'] = 'حدد المساق كارتباط وصفي';
$string['meta:unenrol'] = 'إلغاء تسجيل المستخدمين المعلقين';
$string['nosyncroleids'] = 'الأدوار غير المتزامنة';
$string['nosyncroleids_desc'] = 'بشكل افتراضي تتم مزامنة جميع مهام الدور على مستوى الدورة من دورات الوالدين إلى دورات الأطفال. لن يتم تضمين الأدوار المحددة هنا في عملية التزامن. سيتم تحديث الأدوار المتاحة للمزامنة في تنفيذ cron التالي.';
$string['pluginname'] = 'رابط التعريف للدورة';
$string['pluginname_desc'] = 'البرنامج المساعد الرابط الوصفي للالتحاق بمزامنة التسجيل والأدوار في دورتين مختلفتين.';
$string['privacy:metadata:core_group'] = 'تسجيل ميتا المساعد يمكن إنشاء مجموعة جديدة أو استخدام مجموعة موجودة لإضافة جميع المشاركين في الدورة مرتبطة.';
$string['syncall'] = 'مزامنة جميع المستخدمين المسجلين';
$string['syncall_desc'] = 'إذا تم تمكين جميع المستخدمين المسجلين تتم مزامنة حتى إذا لم يكن لديهم دور في الدورة الأم ، إذا تم تعطيل فقط المستخدمين الذين لديهم دور واحد متزامن على الأقل يتم تسجيلهم في دورة الطفل.';
