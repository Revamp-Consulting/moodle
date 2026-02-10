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

$string['aim'] = 'تساعد أداة الإدارة هذه المطورين والكتاب اختبار لإنشاء ملفات.الميزة تصف وظائف Moodle\'s وتشغيلها تلقائيا. يتم سرد تعريفات الخطوات المتاحة للاستخدام في ملفات.الميزة أدناه.';
$string['allavailablesteps'] = 'جميع تعريفات الخطوات المتاحة';
$string['errorbehatcommand'] = 'خطأ في تشغيل الأمر behat CLI. حاول تشغيل “{$a} — مساعدة” يدويا من CLI لمعرفة المزيد عن المشكلة.';
$string['errorcomposer'] = 'لم يتم تثبيت تبعيات الملحن.';
$string['errordataroot'] = '$CFG- > لم يتم تعيين behat_dataroot أو غير صالح.';
$string['errorsetconfig'] = '$CFG- > behat_dataroot ، $CFG- > behat_البادئة و $CFG- > behat_wwwroot تحتاج إلى تعيين في config.php.';
$string['erroruniqueconfig'] = '$CFG- > behat_dataroot ، $CFG- > behat_prefix و $CFG- > behat_wwwroot يجب أن تكون مختلفة عن $CFG- > dataroot ، $CFG- > البادئة ، $CFG- > wwwroot ، $CFG- > phpunit_dataroot و $CFG- > phpunit_prefix.';
$string['fieldvalueargument'] = 'وسيطات قيمة الحقل';
$string['fieldvalueargument_help'] = 'يجب إكمال هذه الوسيطة بقيمة حقل. هناك العديد من أنواع الحقول ، بما في ذلك أنواع بسيطة مثل مربعات الاختيار ، أو يختار أو textareas ، أو معقدة مثل محددات التاريخ. راجع وثائق dev <a href="http://docs.moodle.org/dev/Acceptance_testing" target="_blank">Acceptance_testing</a> للحصول على تفاصيل قيم الحقول المتوقعة.';
$string['giveninfo'] = 'معطى عمليات إعداد البيئة';
$string['infoheading'] = 'معلومات';
$string['installinfo'] = 'اقرأ {$a} للحصول على معلومات تنفيذ التثبيت والاختبارات';
$string['newstepsinfo'] = 'اقرأ {$a} للحصول على معلومات حول كيفية إضافة تعريفات خطوة جديدة';
$string['newtestsinfo'] = 'اقرأ {$a} للحصول على معلومات حول كيفية كتابة اختبارات جديدة';
$string['nostepsdefinitions'] = 'هناك aren\'t أي تعريفات خطوة مطابقة هذا الفلتر';
$string['pluginname'] = 'اختبار القبول';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لاختبار القبول بتخزين أي بيانات شخصية.';
$string['stepsdefinitionscomponent'] = 'منطقة';
$string['stepsdefinitionscontains'] = 'يحتوي على';
$string['stepsdefinitionsfilters'] = 'تعريفات الخطوة';
$string['stepsdefinitionstype'] = 'نوع';
$string['theninfo'] = 'ثم التحقُّق لضمان النتائج هي النتائج المتوقعة';
$string['unknownexceptioninfo'] = 'كانت هناك مشكلة مع السيلينيوم أو متصفحك. يرجى التأكد من أنك تستخدم أحدث إصدار من السيلينيوم. خطأ:';
$string['viewsteps'] = 'تصفية';
$string['wheninfo'] = 'متى ، الإجراء الذي يؤدي إلى حدوث حدث';
$string['wrongbehatsetup'] = 'هناك خطأ ما في إعداد behat وبالتالي لا يمكن سرد تعريفات الخطوة: <b>{$a->errormsg}<br/><br/></b>يرجى التحقق من:<ul> <li>$CFG- > behat_dataroot ، $CFG- > behat_prefix و $CFG- > behat_wwwroot يتم تعيينها في config.php مع قيم مختلفة من $CFG- > dataroot ، $CFG- > البادئة و $CFG- > wwwroot. </li> <li>لقد قمت بتشغيل “{$a->behatinit}” من دليل مودل الجذر الخاص بك. </li> <li>يتم تثبيت التبعيات في البائع/وملف {$a->behatcommand} لديه أذونات التنفيذ. </li></ul>';
