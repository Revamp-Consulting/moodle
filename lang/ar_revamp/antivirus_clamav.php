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

$string['clamfailed'] = 'لم يتمكن كلامأيفي من العمل. رسالة الخطاء الواردة هي {$a}.هناء الناتج من كلامأيفي.';
$string['clamfailureonupload'] = 'على فشل كلاماف';
$string['configclamactlikevirus'] = 'التعامل مع الملفات مثل الفيروسات';
$string['configclamdonothing'] = 'التعامل مع الملفات على أنها موافق';
$string['configclamfailureonupload'] = 'إذا قمت بتكوين clam لمسح الملفات التي تم تحميلها ، ولكن تم تكوينه بشكل غير صحيح أو فشل في تشغيل لسبب غير معروف ، كيف يجب أن تتصرف ؟ إذا اخترت “علاج الملفات مثل الفيروسات” ، فسيتم نقلها إلى منطقة الحجر الصحي ، أو حذفها. إذا اخترت “معاملة الملفات على أنها موافق” ، سيتم نقل الملفات إلى الدليل الوجهة كالمعتاد. وفي كلتا الحالتين ، سيتم تنبيه المشرفين بأن البطلينوس قد فشل. إذا اخترت “علاج الملفات مثل الفيروسات” ولسبب ما فشل في تشغيل clam (عادة لأنك أدخلت pathtoclam غير صالح) ، فسيتم نقل جميع الملفات التي يتم تحميلها إلى منطقة الحجر الصحي المحددة ، أو حذفها. كن حذرا مع هذا الإعداد.';
$string['errorcantopensocket'] = 'أدى الاتصال بمقبس نطاق Unix إلى خطأ {$a}';
$string['errorclamavnoresponse'] = 'كلاماف لا يستجيب. تحقق حالة تشغيل الخفي.';
$string['errornounixsocketssupported'] = 'لا يتم اعتماد نقل مأخذ توصيل المجال Unix على هذا النظام. الرجاء استخدام خيار سطر الأوامر بدلاً من ذلك.';
$string['invalidpathtoclam'] = 'لقد تم إعداد مودل لتشغيل كلام عند تحميل الملفات، ولكن المسار الذي تم تزويدة لكلامأيفي،{$a}، غير صحيحز';
$string['pathtoclam'] = 'سطر الأوامر';
$string['pathtoclamdesc'] = 'إذا تم تعيين طريقة التشغيل إلى “سطر الأوامر” ، أدخل المسار إلى ClamAV هنا. على لينكس سيكون هذا /usr/bin/clamscan أو/usr/bin/clamdscan.';
$string['pathtounixsocket'] = 'مقبس مجال Unix';
$string['pathtounixsocketdesc'] = 'إذا تم تعيين طريقة التشغيل إلى “مقبس نطاق Unix” ، فأدخل المسار إلى مقبس ClamAV Unix هنا. على دبيان لينكس سيكون هذا /فار/تشغيل/clamav/clamd.ctl. يرجى التأكد من أن كلاماف ديمون قد قرأ الوصول إلى الملفات التي تم تحميلها ، وأسهل طريقة للتأكد من أن ذلك هو إضافة مستخدم \'كلاماف\' إلى مجموعة خادم الويب الخاص بك (\'www-data\' على دبيان لينكس).';
$string['pluginname'] = 'كلاماف مكافحة الفيروسات';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لمكافحة الفيروسات ClamAV بتخزين أي بيانات شخصية.';
$string['quarantinedir'] = 'دليل الحجر الصحي';
$string['runningmethod'] = 'طريقة التشغيل';
$string['runningmethodcommandline'] = 'سطر الأوامر';
$string['runningmethoddesc'] = 'طريقة تشغيل كلاماف. يتم استخدام سطر الأوامر بشكل افتراضي ، ولكن على أنظمة Unix يمكن الحصول على أداء أفضل باستخدام مآخذ النظام.';
$string['runningmethodunixsocket'] = 'مقبس مجال Unix';
$string['unknownerror'] = 'يوجد خطاء غير معروف مع كلامأيفي.';
