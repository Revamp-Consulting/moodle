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

$string['allowconns'] = 'السماح بالاتصالات';
$string['allowconnsdescr'] = 'يسمح للمستخدمين بالوصول إلى ملفات مودل من خلال WebDAV';
$string['davroot:canconnect'] = 'السماح للمستخدم بالاتصال بخادم WebDAV تعريض ملفات Moodle';
$string['lockmanager'] = 'إدارة القفل';
$string['lockmanagerdescr'] = 'يسمح للتعامل مع جميع أقفال الملفات مركزيا في {$a->lockmngrfolder}';
$string['pluginbrowser'] = 'البرنامج المساعد للمتصفح';
$string['pluginbrowserdescr'] = 'ينتج الفهارس الشبيهة أباتشي لنظام الملفات الظاهري Moodle';
$string['pluginmount'] = 'دافمونت المساعد';
$string['pluginmountdescr'] = 'إضافة دعم لمعيار RFC 4709. تحدد هذه المواصفات وثيقة صغيرة يمكن أن تخبر العميل كيفية تحميل خادم WebDAV';
$string['pluginname'] = 'دافروت';
$string['pluginnamedescr'] = 'فضح ملفات الموودل من خلال WebDAV';
$string['plugintempfilefilter'] = 'المكون الإضافي لمرشح الملفات المؤقت';
$string['plugintempfilefilterdescr'] = 'اعتراض الملفات المؤقتة الشائعة المعروفة التي تم إنشاؤها بواسطة نظام التشغيل والتطبيقات ووضعها في دليل مؤقت ، {$a->tmpfilefilterfolder}';
$string['readonly'] = 'الوصول للقراءة فقط';
$string['readonlydescr'] = 'رفض كل شيء باستثناء الوصول DAV للقراءة فقط (الخيار الأكثر أمانًا)';
$string['slashrep'] = '[شرطة مائلة]';
$string['urlrewrite'] = 'تمكين إعادة كتابة عنوان URL';
$string['urlrewritedescr'] = 'يسمح عناوين URL DAV ليتم كتابتها بدون صفحة PHP في النهاية: {$a->wwwpath}';
$string['vhostenabled'] = 'تمكين المضيف الظاهري';
$string['vhostenableddescr'] = 'يسمح WebDAV أن يتعرض تحت جذر المضيف الظاهري تكوين لتعيين {$a->dirpath}';
$string['warnmdl35990'] = '<span style="color: red;"><a href="http://tracker.moodle.org/browse/MDL-35990" target="_blank">MDL-35990</a> يمنع DAVRoot للعمل ضمن تكوين المضيف الظاهري! </span>';
$string['warnmdl35990descr'] = '<span style="color: red;">توقع أخطاء حالة HTTP 500 حتى you\'ll إزالة السطر "<span style="font-family: courier new, courier, monospace; color: black;">تتطلب_once (dirname (dirname (__ FILE__)). \' / config.php\') ؛</span>"من <span style="font-family: courier new, courier, monospace; color: black;">الملف</span></span>';

// Text not changed
