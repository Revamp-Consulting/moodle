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

$string['commma_error'] = '<font color="#990000"> فشل التحميل. فاصلة غير ضرورية (،) موجودة في <b> السؤال {$a}<br /> </b>يرجى إزالة الفاصلة (،) من الحقل أو وضع النص بأكمله بين علامات الاقتباس المزدوجة (” “) ، لذلك يمكن تجاهل coomma (،) بين السمة. <br /></font>';
$string['csv_file_error'] = '<font color="#990000">فشل التحميل. حدث خطأ ما في الخط رقم <b/> {$a}. تأكد من تحميل ملف CSV صالح .</b> <br /> الرجاء تصحيح الخطأ وحاول الاستيراد مرة أخرى. <br /> لم يتم استيراد أي سؤال. </font>';
$string['newline_error'] = '<font color="#990000">فشل التحميل. تم العثور على الخط الجديد في <b> سؤال {$a}. تأكد من أن السؤال بأكمله مع الخيارات والإجابات في سطر واحد نفسه .</b> <br /> الرجاء تصحيح هذا السؤال ومحاولة الاستيراد مرة أخرى. <br /> لم يتم استيراد أي سؤال. </font>';
$string['pluginname'] = 'تنسيق CSV';
$string['pluginname_help'] = 'هذا تنسيق CSV لاستيراد وتصدير أسئلة متعددة الخيارات (4 خيارات) مع واحد أو الحد الأقصى من إجابتين من ملف CSV (قيمة مفصولة بفواصل). يرجى العثور على ملف csv عينة (sample.csv) أرسلت جنبا إلى جنب مع هذا البرنامج المساعد للرجوع إليها.';
$string['pluginname_link'] = 'qformat/csv';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي بتنسيق CSV بتخزين أي بيانات شخصية.';
$string['samplefile'] = 'نموذج ملف';
