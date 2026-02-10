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

$string['clientid'] = 'معرف العميل';
$string['noauthtoken'] = 'لم يتم تلقي رمز مصادقة من Google. يرجى التأكد من السماح لـ Moodle بالوصول إلى حسابك في Google';
$string['nooauthcredentials'] = 'بيانات اعتماد OAuth مطلوبة.';
$string['nooauthcredentials_help'] = 'لاستخدام المكون الإضافي لمحفظة Google Drive ، يجب تكوين بيانات اعتماد OAuth في إعدادات المحفظة.';
$string['nosessiontoken'] = 'الرمز المميز للجلسة غير موجود يمنع التصدير إلى google.';
$string['oauthinfo'] = '<p>لاستخدام هذا البرنامج المساعد ، يجب عليك تسجيل موقع الويب الخاص بك مع جوجل ، كما هو موضح في وثائق <a href="{$a->docsurl}">إعداد جوجل أووث 2.0</a>. </p><p><p>كجزء من عملية التسجيل ، سوف تحتاج إلى إدخال عنوان URL التالي: \'Authorized إعادة توجيه URIs\':</p></p><p> جميع المكونات الإضافية جوجل دريف وبيكاسا. </p>';
$string['pluginname'] = 'محرك جوجل';
$string['privacy:metadata'] = 'هذا البرنامج المساعد يرسل البيانات خارجيا إلى حساب غوغل مرتبط ، فإنه لا يخزن البيانات محليا.';
$string['privacy:metadata:data'] = 'البيانات الشخصية التي تم تمريرها من النظام الفرعي للمحفظة.';
$string['secret'] = 'سر';
$string['sendfailed'] = 'فشل الملف {$a} لنقل إلى جوجل';
