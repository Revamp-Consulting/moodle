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

$string['pluginname'] = 'مجموعة ممكاشيد';
$string['servers'] = 'ملقمات جلب';
$string['servers_help'] = 'هذا هو الخادم (أو مجموعة الخوادم) التي سيتم استدعاؤها عند استرداد البيانات من ذاكرة التخزين المؤقت. يجب تعريف الخوادم واحدة لكل سطر وتتكون من عنوان الخادم واختياريا منفذ والوزن. إذا لم يتم توفير منفذ ثم يتم استخدام المنفذ الافتراضي (11211). على سبيل المثال: <pre> server.url.com ipaddress: منفذ سيرفيرنام: المنفذ: الوزن </pre>';
$string['setservers'] = 'تعيين الخوادم';
$string['setservers_help'] = 'هذه هي قائمة الخوادم التي سيتم تحديثها عند تعديل البيانات في ذاكرة التخزين المؤقت. يجب * تضمين خدمات memcached في خوادم Fetch ، حتى لو كان ذلك بواسطة اسم مضيف مختلف. يجب تعريف الخوادم واحدة لكل سطر وتتكون من عنوان الخادم واختياريا منفذ. إذا لم يتم توفير منفذ ثم يتم استخدام المنفذ الافتراضي (11211). على سبيل المثال: <pre> عنوان ipaddress server.url.com: المنفذ </pre>';
$string['testfetchservers'] = 'اختبار جلب ملقمات';
$string['testfetchservers_desc'] = 'يتم استخدام خوادم الاختبار لاختبارات الأداء. فمن اختياري تماما لإعداد خوادم الاختبار. يجب تعريف الخوادم واحدة لكل سطر وتتكون من عنوان الخادم واختياريا منفذ والوزن. إذا لم يتم توفير منفذ ثم يتم استخدام المنفذ الافتراضي (11211).';
$string['testsetservers'] = 'خوادم مجموعة اختبار';
$string['testsetservers_desc'] = 'يجب تعريف الخوادم واحدة لكل سطر وتتكون من عنوان الخادم واختياريا منفذ. إذا لم يتم توفير منفذ ثم يتم استخدام المنفذ الافتراضي (11211).';
