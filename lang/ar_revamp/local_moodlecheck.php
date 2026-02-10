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

$string['check'] = 'دقق';
$string['checkallrules'] = 'التحقق من جميع القواعد';
$string['checkselectedrules'] = 'تحقق من القواعد المحددة (انقر على زر “إظهار خيارات متقدمة” لرؤية القائمة)';
$string['error_categoryvalid'] = 'الفئة <b>{$a->category}</b> غير صالحة';
$string['error_classesdocumented'] = 'الفئة <b>{$a->class}</b> غير موثقة';
$string['error_classeshavecopyright'] = 'الفئة <b>{$a->object}</b> ليس لديها علامة @copyright';
$string['error_classeshavelicense'] = 'الفئة <b>{$a->object}</b> ليس لديها علامة @license';
$string['error_constsdocumented'] = '<b>{$a->object}</b> ثابت غير موثق';
$string['error_default'] = 'الخطأ: {$a}';
$string['error_definedoccorrect'] = 'يجب أن تبدأ Phpdocs لبيان التعريف بالاسم الثابت وشرطة: <b>{$a->object}</b>';
$string['error_definesdocumented'] = 'لم يتم توثيق بيان تعريف <b>{$a->object}</b>';
$string['error_filehascopyright'] = 'لا تحتوي كتلة phpdocs على مستوى الملف على علامة @copyright';
$string['error_filehaslicense'] = 'لا تحتوي كتلة phpdocs على مستوى الملف على علامة @license';
$string['error_filephpdocpresent'] = 'لم يتم العثور على كتلة phpdocs على مستوى الملف';
$string['error_functionarguments'] = 'Phpdocs لوظيفة <b>{$a->function}</b> لديه قائمة المعلمات غير مكتملة';
$string['error_functiondescription'] = 'لا يوجد وصف في phpdocs لوظيفة <b>{$a->object}</b>';
$string['error_functionsdocumented'] = 'وظيفة <b>{$a->function}</b> غير موثقة';
$string['error_noemptysecondline'] = 'تم العثور على سطر فارغ بعد علامة PHP المفتوحة';
$string['error_noinlinephpdocs'] = 'تم العثور على تعليق يبدأ بثلاث خطوط مائلة أو أكثر';
$string['error_packagespecified'] = 'لم يتم تحديد الحزمة ل <b>{$a->object}</b>. كما أنه غير محدد في phpdocs على مستوى الملف';
$string['error_packagevalid'] = 'الباقة <b>{$a->package}</b> غير صالحة';
$string['error_phpdocsfistline'] = 'لم يتم العثور على وصف سطر واحد في phpdocs لـ <b>{$a->object}</b>';
$string['error_phpdocsinvalidinlinetag'] = 'تم العثور على علامة phpdocs المضمنة غير صالحة <b>{$a->tag}</b>';
$string['error_phpdocsinvalidtag'] = 'علامة phpdocs غير صالحة <b>{$a->tag}</b> المستخدمة';
$string['error_phpdocsnotrecommendedtag'] = 'غير مستحسن علامة phpdocs <b>{$a->tag}</b> المستخدمة';
$string['error_phpdocsuncurlyinlinetag'] = 'تم العثور على علامة phpdocs المضمنة مع الأقواس المتعرجة <b>{$a->tag}</b>';
$string['error_variablesdocumented'] = 'لم يتم توثيق <b>{$a->variable}</b> المتغير';
$string['error_variableshasvar'] = 'Phpdocs للمتغير <b>{$a->variable}</b> لا يحتوي على @var أو غير صحيحة';
$string['ignorepath'] = 'مسارات فرعية لتجاهلها';
$string['linenum'] = 'الخط <b>: {$a}</b>:';
$string['path'] = 'المسار (المسارات)';
$string['path_help'] = 'حدد ملف واحد أو أكثر و/أو الدلائل للتحقق كمسارات محلية من دليل تثبيت Moodle';
$string['pluginname'] = 'مودل فدوك الاختيار';
$string['rule_categoryvalid'] = 'علامة الفئة صالحة';
$string['rule_classesdocumented'] = 'جميع الفئات موثقة';
$string['rule_classeshavecopyright'] = 'تحتوي جميع الفئات على علامة @copyright';
$string['rule_classeshavelicense'] = 'تحتوي جميع الفئات على علامة @license';
$string['rule_constsdocumented'] = 'يتم توثيق جميع الثوابت';
$string['rule_definedoccorrect'] = 'تحقق من بناء الجملة لتعريف العبارة';
$string['rule_definesdocumented'] = 'يتم توثيق جميع عبارات التعريف';
$string['rule_filehascopyright'] = 'تحتوي الملفات على علامة @copyright';
$string['rule_filehaslicense'] = 'تحتوي الملفات على علامة @license';
$string['rule_filephpdocpresent'] = 'كتلة phpdocs على مستوى الملف موجودة';
$string['rule_functionarguments'] = 'Phpdocs للوظائف تحدد بشكل صحيح جميع المعلمات';
$string['rule_functiondescription'] = 'وظائف لها أوصاف في phpdocs';
$string['rule_functionsdocumented'] = 'جميع الوظائف موثقة';
$string['rule_noemptysecondline'] = 'لا يتبع علامة Php المفتوحة في السطر الأول بخط فارغ';
$string['rule_noinlinephpdocs'] = 'لا توجد تعليقات تبدأ بثلاث خطوط مائلة أو أكثر';
$string['rule_packagespecified'] = 'تحتوي جميع الوظائف (التي ليست طرقًا) والفئات على حزمة محددة أو موروثة';
$string['rule_packagevalid'] = 'علامة الحزمة صالحة';
$string['rule_phpdocsfistline'] = 'يجب أن تحتوي كتلة phpdocs على مستوى الملف و phpdocs الطبقة على وصف قصير من سطر واحد';
$string['rule_phpdocsinvalidinlinetag'] = 'علامات phpdocs المضمنة صالحة';
$string['rule_phpdocsinvalidtag'] = 'علامات phpdocs المستخدمة صالحة';
$string['rule_phpdocsnotrecommendedtag'] = 'يوصى باستخدام علامات phpdocs المستعملة';
$string['rule_phpdocsuncurlyinlinetag'] = 'يتم تضمين علامات phpdocs المضمنة مع أقواس مجعد';
$string['rule_variablesdocumented'] = 'جميع المتغيرات موثقة';
$string['rule_variableshasvar'] = 'تحتوي Phpdocs للمتغيرات على @var مع نوع المتغير والاسم';

// Text not changed
