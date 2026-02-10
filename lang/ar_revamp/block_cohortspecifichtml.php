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

$string['cohortselection'] = 'إظهار للمجموعات';
$string['cohortselection_help'] = 'سيتم عرض الكتلة فقط لأعضاء مجموعة مختارة واحدة على الأقل. وهذا يعني أنه إذا قمت بتحديد ، على سبيل المثال ، اثنين من المجموعات والمستخدم هو عضو فقط في واحد منهم ، سيتم عرض كتلة له كما هو جزء من مجموعة مختارة واحدة على الأقل. هذا يعادل اتصال OR.';
$string['cohortspecifichtml:addinstance'] = 'إضافة كتلة HTML جديدة (على مجموعات)';
$string['cohortspecifichtml:myaddinstance'] = 'إضافة كتلة HTML جديدة (على cohorts) إلى لوحة المعلومات';
$string['cohortspecifichtml:viewalways'] = 'عرض الكتلة دائمًا';
$string['invertcohortselection'] = 'عكس التحديد (إخفائه للمجموعات المحددة)';
$string['invertcohortselection_help'] = 'مع هذا الإعداد يمكنك عكس اختيارك. وهذا يعني أن الكتلة لن تظهر لأعضاء الفوج المحدد ولكن لأي شخص آخر. <br/> أمثلة: <ul> <li>إذا تطابق المستخدم مع واحد على الأقل من المجموعات المحددة ، فلن يتم عرض الكتلة له ، حتى لو كان أيضًا عضوًا في مجموعة لم يتم تحديدها. </li> <li>إذا كنت قد حددت أيا من الأتراب وعكست ذلك ، فإن كتلة تكون مرئية <strong>لجميع</strong> المستخدمين. </li></ul>';
$string['newhtmlcohortblock'] = 'HTML جديد (على مجموعات)';
$string['nocohorts'] = 'لم يتم تعريف أي مجموعات حتى الآن. بدون أي مجموعات <strong>لن تكون الكتلة مرئية</strong> لأي شخص ، حتى لو كنت قد أدخلت المحتوى أعلاه. يمكن إدارة<br/> مجموعات في <a href="{$a->url}">إدارة الموقع</a>.';
$string['notvisibletoall'] = '<br/>هذه الكتلة <strong>غير مرئية</strong> <strong>لأي</strong> مستخدم.';
$string['notvisibletocohorts'] = '<br/><strong>غير</strong> مرئي للمجموعات:';
$string['pluginname'] = 'HTML (على مجموعات)';
$string['privacy:metadata:block'] = 'تقوم كتلة HTML (على cohorts) بتخزين كافة بياناتها داخل النظام الفرعي للكتلة.';
$string['resetcohortselection'] = 'إعادة تعيين التحديد';
$string['resetcohortselection_help'] = 'إذا قمت بتمكين هذا الإعداد وحفظه ، فسيتم إعادة تعيين التحديد الذي قمت به. وهذا يعني أنه لا يتم اختيار أي مجموعات. لسوء الحظ ، هناك حاجة إلى هذا الحل البديل ، لأن إلغاء تحديد كافة مجموعات لن يؤدي إلى أي تغيير حيث يتم تمرير نتيجة فارغة إلى الخادم. <br/> إذا قمت بفتح تكوين الكتلة مرة أخرى يتم إعادة تعيين هذا الإعداد ويظهر won\'t لأنه لا يوجد شيء يمكن إعادة تعيين بعد الآن.';
$string['unrestricted'] = 'غير مقيد';
$string['visibletoall'] = '<br/>هذه الكتلة <strong>مرئية</strong> <strong>لجميع</strong> المستخدمين.';
$string['visibletocohorts'] = 'مرئية<br/><strong>فقط</strong> للمجموعات:';
