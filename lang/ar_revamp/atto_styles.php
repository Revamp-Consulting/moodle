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

$string['config'] = 'تكوين الأنماط';
$string['config_desc'] = 'تكوين القطعة الأنماط لأتو في شكل جسون. على<hr /> سبيل المثال:<br /> {<br /> “title”: “Blue box”,<br /> “type”: “block”,<br /> “classes”: “box blue”<br /> }, {<br /> “title”: “النص الأحمر”,<br /> “type”: “مضمنة”,<br /> & nbsp; “classes”: “red”<br /> }<br /> <hr /> تحدد سمة <em>العنوان</em> اسم النمط داخل القطعة أنماط Atto. يمكن أن يدعم العنوان أيضًا مرشح Moodle multilang (إذا تم تمكينه) ، ولكن يجب التخلص من علامات الاقتباس المزدوجة الإضافية باستخدام شرطة مائلة عكسية .<br /> <br /> <br /> يرجى إلقاء نظرة على ملف README المساعد على سبيل المثال. يمكن أن تحتوي سمة <em>النوع</em> على واحدة من قيمتين: “block” أو “مضمنة” .<br /> <hr /> سيؤدي<br /> <br /> “block” إلى إنشاء علامة div مع الفئة (الفئات) المحددة وستعمل كعنصر مستوى الكتلة القياسي. سيتولى هذا عنصر مستوى الكتلة الحالي وقد ينطبق على أكثر من النص المحدد حاليًا فقط. سيؤدي<br /> <br /> “المضمنة” إلى إنشاء علامة span مع الفئة (الفئات) المحددة وستعمل كعنصر مضمّن قياسي. سيتم تطبيق هذا فقط على النص المحدد حاليًا. تأخذ سمة <em>الفئات<hr /> </em> اسم فئة CSS التي سيتم تطبيقها على النص الكتلة/المضمنة. يمكن تعريف فئات<br /> <br /> متعددة لكل عنصر ، مفصولة بمسافة. سيتم تطبيقها جميعًا على النص المكتلف/المضمن. <br /> <br /> يتم تعريف فئة CSS can\'t داخل هذا البرنامج المساعد. سيكون لديك لإضافة تعريفات فئة CSS إلى موضوع الخاص بك أو إعدادات HTML إضافية الموودل. <hr /> على عمليات تثبيت Moodle ذات السمات المستندة إلى bootstrap (خاصة <em>Boost</em>و <em>More</em>و <em>Clean</em>، يمكنك أيضًا إنشاء أنماط باستخدام فئات CSS bootstrap بدلاً من تحديد الفئات الخاصة بك. على<br /><br />سبيل المثال:<br />{<br />“title”: “تنبيه النجاح”,<br />“type”: “block”,<br />“classes”: “تنبيه النجاح”<br />}, {<br />“title”: “شارة المعلومات”,<br />“type”: “مضمنة”, < br / > “classes”: “شارة شارة الشارة”<br /> }, {<br /> “title”: “شارة التحذير”,<br /> “type”: “مضمنة”,<br /> “classes”: “تحذير شارة الشارة”<br /> }<br /> <br /> لمزيد من المعلومات حول فئات التمهيد ، يرجى زيارة الارتباطات التالية في مستند Bootstrap 2.3 (للت <em>نظيف</em> <em>والمزيد</em> ): <ul> <li><a href="http://getbootstrap.com/2.3.2/components.html#labels-badges">تسميات Bootstrap وشارات</a></li> <li><a href="http://getbootstrap.com/2.3.2/components.html#alerts">Bootstrap تنبيهات</a></li> <li>< a href </a></li> </ul> </a></li> <li>=” http://getbootstrap.com/2.3.2/components.html#misc">Bootstrap فئات المساعد أو في توثيق بوتستراب 4 ( <em>لتعزيز</em>): <ul> <li>شارات<a href="http://v4-alpha.getbootstrap.com/components/badge/"><a href="http://v4-alpha.getbootstrap.com/components/alerts/">بوتستراب تنبيهات Bootstrap</a></li> </a></li> </ul><li>الأدوات المساعدة<a href="http://v4-alpha.getbootstrap.com/utilities/">Bootstrap';
$string['nostyle'] = 'لا يوجد نمط';
$string['pluginname'] = 'أنماط';
$string['privacy:metadata'] = 'لا يقوم البرنامج المساعد atto_styles بتخزين أي بيانات شخصية.';
$string['settings'] = 'إعدادات الأنماط';
