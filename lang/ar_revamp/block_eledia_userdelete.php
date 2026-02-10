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

$string['back'] = 'ظهر';
$string['delete_desc'] = 'سيتم عرض 100 مستخدم على كل صفحة. سيتم عرض المستخدمين التالية بعد حذف المستخدم على الصفحة الحالية. يمكنك حذف المستخدمين الحاليين المعروضين باستخدام الزر “حذف المستخدم”.';
$string['desc'] = 'هذا البرنامج المساعد يحذف المستخدم على أساس عنوان البريد الإلكتروني الخاص بهم. أدخل عناوين البريد الإلكتروني في مربع النص أدناه وانقر على “التحقق من المستخدم” للمتابعة. <br /><br />أدخل بريدًا إلكترونيًا واحدًا فقط لكل سطر.';
$string['desc2'] = 'هذا الموقع يسمح لك بحذف قائمة المستخدمين ، والتي يتم قراءتها من الملف "{moodledata} /temp/delete_users.csv “. <br><br>يجب وضع الملف manuall في هذا المجلد. يتم تحديد المستخدمين من خلال عنوان البريد الإلكتروني الخاص بك. في كل سطر من ملف csv يجب أن يكون هناك عنوان بريد واحد. <br><br>يتم عرض المستخدمين في خطوات 100 مستخدم لكل صفحة. يمكنك تأكيد الحذف. المستخدم الذي تم حذفه بالفعل لن يتم عرضه.';
$string['eledia_config_header'] = 'تكوين كتلة حذف المستخدم';
$string['eledia_delete_header'] = 'قائمة البريد للمستخدم المراد حذفه';
$string['eledia_desc_header'] = '';
$string['eledia_header'] = 'حذف مستخدم';
$string['eledia_userdelete:addinstance'] = 'إضافة كتلة حذف المستخدم';
$string['failed_deleting'] = 'تعذر حذف بعض المستخدمين';
$string['file_not_found'] = 'لم يتم العثور على الملف!';
$string['file_not_readable'] = 'تعذر قراءة الملف!';
$string['last_seen'] = 'آخر مشاهدة';
$string['only_deletted_user'] = 'تحتوي القائمة فقط على المستخدمين المحذوفين.';
$string['pluginname'] = 'حذف المستخدم بواسطة Maillist';
$string['privacy:metadata'] = 'لا يقوم eledia حذف المستخدم بواسطة البرنامج المساعد Maillist بتخزين أي بيانات شخصية.';
$string['start_confirm'] = 'التحقق من المستخدم';
$string['start_deleting'] = 'حذف المستخدم';
$string['successful_deleting'] = 'تم حذف المستخدمين المختارين.';
$string['title'] = 'حذف المستخدم بواسطة Maillist';
