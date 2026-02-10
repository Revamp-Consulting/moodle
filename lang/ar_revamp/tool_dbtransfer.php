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

$string['clidriverlist'] = 'برامج تشغيل قاعدة البيانات المتاحة للترحيل';
$string['cliheading'] = 'ترحيل قاعدة البيانات - تأكد من عدم وصول أحد إلى الخادم أثناء الترحيل!';
$string['climigrationnotice'] = 'ترحيل قاعدة البيانات قيد التقدم ، يرجى الانتظار حتى اكتمال الترحيل ومسؤول الخادم بتحديث التكوين وحذف ملف $CFG- > dataroot/cliالصيانة .html.';
$string['convertinglogdisplay'] = 'تحويل إجراءات عرض السجل';
$string['dbexport'] = 'تصدير قاعدة البيانات';
$string['dbtransfer'] = 'نقل قاعدة البيانات';
$string['enablemaintenance'] = 'تمكين وضع الصيانة';
$string['enablemaintenance_help'] = 'يتيح هذا الخيار وضع الصيانة أثناء وبعد ترحيل قاعدة البيانات ، ويمنع وصول كافة المستخدمين حتى اكتمال الترحيل. يرجى ملاحظة أن المسؤول لديه لحذف ملف $CFG- > dataroot/cliالصيانة .html يدويا بعد تحديث إعدادات config.php لاستئناف التشغيل العادي.';
$string['exportdata'] = 'تصدير البيانات';
$string['notargetconectexception'] = 'لا يمكن الاتصال بقاعدة البيانات الهدف، عذراً.';
$string['options'] = 'خيارات';
$string['pluginname'] = 'تصدير قاعدة البيانات';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لنقل قاعدة البيانات بتخزين أي بيانات شخصية.';
$string['targetdatabase'] = 'قاعدة البيانات المستهدفة';
$string['targetdatabasenotempty'] = 'يجب ألا تحتوي قاعدة البيانات الهدف على أي جداول مع بادئة معينة!';
$string['transferdata'] = 'نقل البيانات';
$string['transferdbintro'] = 'سيقوم هذا السكريبت بنقل كامل محتويات قاعدة البيانات هذه إلى مخدم قواعد بيانات آخر.';
$string['transferdbtoserver'] = 'انقل قاعدة بيانات مودل هذه إلى مخدم آخر';
$string['transferringdbto'] = 'جاري نقل قاعدة البيانات هذه إلى قاعدة بيانات {$a->dbtype}  {$a->dbname} على {$a->dbhost}';
