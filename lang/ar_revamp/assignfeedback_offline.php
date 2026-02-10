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

$string['confirmimport'] = 'تأكيد استيراد الدرجات';
$string['default'] = 'ممكّن بشكل افتراضي';
$string['default_help'] = 'إذا تم تعيينها ، سيتم تمكين الدرجات دون اتصال باستخدام أوراق العمل بشكل افتراضي لجميع المهام الجديدة.';
$string['downloadgrades'] = 'تنزيل ورقة عمل الدرجات';
$string['enabled'] = 'ورقة عمل الدرجات دون اتصال';
$string['enabled_help'] = 'إذا تم تمكين المعلم ، سيكون قادرا على تحميل وتحميل ورقة عمل مع درجات الطلاب عند وضع علامة على الواجبات.';
$string['feedbackupdate'] = 'تعيين الحقل “{$a->field}” ل “{$a->student}” إلى "" "" ".';
$string['gradelockedingradebook'] = 'تم تأمين الصف في gradebook ل {$a}';
$string['graderecentlymodified'] = 'تم تعديل الصف في نظام الموودل في الآونة الأخيرة أكثر مما تم في ورقة العمل المتعلقة بالدرجات من أجل {$a}';
$string['gradesfile'] = 'ورقة عمل الدرجات (تنسيق csv)';
$string['gradesfile_help'] = 'ورقة عمل تصنيف بالدرجات المعدلة. يجب أن يكون هذا الملف ملف CSV مع ترميز UTF-8 الذي تم تنزيله من المهمة ، مع أعمدة لصف الطالب ومعرف.';
$string['gradeupdate'] = 'تعيين درجة من {$a->student} إلى {$a->grade}';
$string['ignoremodified'] = 'السماح بتحديث السجلات التي تم تعديلها مؤخرًا في Moodle من جدول البيانات.';
$string['ignoremodified_help'] = 'عندما يتم تنزيل ورقة عمل الدرجات من Moodle ، فإنها تحتوي على آخر تاريخ معدّل لكل من الدرجات. إذا تم تحديث أي من الدرجات في Moodle بعد تنزيل هذا الملف التدريبي ، فسيرفض Moodle بشكل افتراضي الكتابة فوق هذه المعلومات المحدثة عند استيراد الدرجات. عن طريق تحديد هذا الخيار سوف Moodle تعطيل هذا الاختيار السلامة وقد يكون من الممكن لعلامات متعددة الكتابة فوق بعضها البعض الدرجات.';
$string['importgrades'] = 'تأكيد التغييرات في ورقة عمل الدرجات';
$string['invalidgradeimport'] = 'تعذر على Moodle قراءة ورقة العمل التي تم تحميلها. تأكد من حفظه بتنسيق قيمة مفصولة بفواصل (.csv) وحاول مرة أخرى.';
$string['nochanges'] = 'لم يتم العثور على درجات معدلة في ورقة العمل التي تم تحميلها';
$string['offlinegradingworksheet'] = 'الدرجات';
$string['pluginname'] = 'ورقة عمل الدرجات دون اتصال';
$string['privacy:nullproviderreason'] = 'هذا البرنامج المساعد لا يوجد لديه قاعدة بيانات لتخزين معلومات المستخدم. يستخدم واجهات برمجة التطبيقات فقط في mod_assign للمساعدة في عرض واجهة الدرجات.';
$string['processgrades'] = 'درجات الاستيراد';
$string['skiprecord'] = 'تخطي السجل';
$string['updatedgrades'] = 'تحديث {$a} الدرجات وردود الفعل';
$string['updaterecord'] = 'تحديث السجل';
$string['uploadgrades'] = 'تحميل ورقة عمل الدرجات';
