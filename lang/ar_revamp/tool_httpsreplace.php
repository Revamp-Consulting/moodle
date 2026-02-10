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

$string['complete'] = 'اكتمل';
$string['count'] = 'عدد عناصر المحتوى المضمنة';
$string['disclaimer'] = 'أنا أفهم مخاطر هذه العملية';
$string['doclink'] = 'أداة تحويل HTTPS';
$string['doit'] = 'إجراء التحويل';
$string['domain'] = 'مجال إشكالي';
$string['domainexplain'] = 'عندما يتم نقل موقع من HTTP إلى HTTPS ، سيتوقف كل محتوى HTTP المضمن عن العمل. تسمح لك هذه الأداة بتحويل محتوى HTTP تلقائيًا إلى HTTPS. قبل إجراء التحويل ، سيتم مسح المحتوى للعثور على أي عناوين URL قد لا تعمل بعد التحويل. قد ترغب في التحقق من أن كل واحد لديه HTTPS المتاحة ، أو العثور على موارد بديلة.';
$string['domainexplainhelp'] = 'توجد هذه النطاقات في المحتوى الخاص بك ، ولكن لا يبدو أنها تدعم محتوى HTTPS. بعد التبديل إلى HTTPS ، لن يتم عرض المحتوى المتضمن من هذه المواقع داخل Moodle للمستخدمين الذين لديهم متصفحات حديثة آمنة. من الممكن أن تكون هذه المواقع غير متوفرة بشكل مؤقت أو دائم ولن تعمل مع أي من إعداد الأمان. المضي قدما فقط بعد مراجعة هذه النتائج وتحديد ما إذا كان هذا المحتوى المستضاف خارجيا غير ضروري. ملاحظة: لن يعمل هذا المحتوى بعد الآن عند التبديل إلى HTTPS على أي حال.';
$string['httpwarning'] = 'لا يزال هذا المثيل قيد التشغيل على HTTP. لا يزال بإمكانك تشغيل هذه الأداة وسيتم تغيير المحتوى الخارجي إلى HTTPS ، ولكن المحتوى الداخلي سيبقى على HTTP. ستحتاج إلى تشغيل هذا البرنامج النصي مرة أخرى بعد التبديل إلى HTTPS لتحويل المحتوى الداخلي.';
$string['notimplemented'] = 'عذرًا ، لا يتم تطبيق هذه الميزة في برنامج تشغيل قاعدة البيانات.';
$string['oktoprocede'] = 'لا يجد الفحص أي مشاكل مع المحتوى الخاص بك. يمكنك المتابعة لترقية أي محتوى HTTP لاستخدام HTTPS.';
$string['pageheader'] = 'ترقية عناوين URL للمحتوى المستضاف خارجيًا إلى HTTPS';
$string['pluginname'] = 'أداة تحويل HTTPS';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لأداة تحويل HTTPS بتخزين أي بيانات شخصية.';
$string['replacing'] = 'استبدال محتوى HTTP بـ HTTPS...';
$string['searching'] = 'البحث {$a}';
$string['takeabackupwarning'] = 'تحذير: بعد تشغيل هذه الأداة ، لا يمكن إرجاع التغييرات. فمن المستحسن أن يتم إجراء نسخة احتياطية للموقع قبل المتابعة ، حيث أن هناك خطر صغير من استبدال محتوى خاطئ.';
$string['toolintro'] = 'إذا كنت تخطط لتحويل موقعك إلى HTTPS ، فيمكنك استخدام <a href="{$a}">أداة تحويل HTTPS</a> لتحويل المحتوى المضمن إلى HTTPS.';
