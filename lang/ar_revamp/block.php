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

$string['addtodock'] = 'انقل الى زاوية التصغير';
$string['anypagematchingtheabove'] = 'أي صفحة متطابقة مع الصفحة العليا';
$string['appearsinsubcontexts'] = 'يظهر في المتحويات الفرعية';
$string['assignrolesinblock'] = 'اعتماد صلاحيات في كتلة {$a}';
$string['blocksdrawertoggle'] = 'إخفاء/إظهار راسم الكتل';
$string['blocksettings'] = 'إعدادات الكتل';
$string['bracketfirst'] = '{$a} أولاً';
$string['bracketlast'] = '{$a} آخراً';
$string['configureblock'] = 'تهيئة {$a} كتلة';
$string['contexts'] = 'سياقات الصفحة';
$string['contexts_help'] = 'السياقات هي أنواع أكثر تحديدًا من الصفحات حيث يمكن عرض هذه الكتلة ضمن موقع الكتلة الأصلي. سيكون لديك خيارات مختلفة هنا اعتمادا على موقع كتلة الأصلي وموقعك الحالي. على سبيل المثال ، يمكنك تقييد كتلة تظهر فقط على صفحات المنتدى في الدورة عن طريق إضافة كتلة إلى الدورة (جعلها تظهر على جميع الصفحات الفرعية) ، ثم الذهاب إلى المنتدى وتحرير إعدادات الكتلة مرة أخرى لتقييد العرض على صفحات المنتدى فقط.';
$string['createdat'] = 'الموضع الأصلي للكتلة';
$string['createdat_help'] = 'الموقع الأصلي حيث تم إنشاء الكتلة. قد تتسبب إعدادات الحظر في ظهورها في مواقع أخرى (سياقات) داخل الموقع الأصلي. على سبيل المثال ، يمكن عرض كتلة تم إنشاؤها على صفحة الدورة التدريبية في الأنشطة ضمن تلك الدورة. يمكن عرض كتلة تم إنشاؤها على الصفحة الأولى في جميع أنحاء الموقع.';
$string['defaultregion'] = 'منظقة افتراضية';
$string['defaultregion_help'] = 'قد تحدد السمات منطقة كتلة مسماة واحدة أو أكثر حيث يتم عرض الكتل. يحدد هذا الإعداد أي منها تريد أن تظهر هذه الكتلة بشكل افتراضي. قد يتم تجاوز المنطقة على صفحات محددة إذا لزم الأمر.';
$string['defaultweight'] = 'وزن فتراضي';
$string['defaultweight_help'] = 'تسْمحُ لك القيمةِ الأفتراضي إخْتياَر المكان الذي تُريدُ الكتلةَ أَنْ تَظْهرَ فيه ضمن المنطقةِ المُختَاَرةِ، أمّا في الأعلى أَو الأسفل. مع العلم أنه سيتم حساب الموقعَ النهائيَ للكتلة مع باقي الكُتَل في تلك المنطقةِ (على سبيل المثال، فقط كتلة واحدة يُمْكِنُ أَنْ تَكُونَ في الأعلى). يُمْكِنُ أَنْ تُتجاوزَ هذه القيمةِ على الصفحاتِ المعيّنةِ إذا كان هذا مطلوبا.';
$string['deleteblock'] = 'حذف الصندوق';
$string['deleteblockcheck'] = 'هل انت متأكد وواثق من حذف عنوان الصندوق';
$string['deleteblockwarning'] = '<p>أنت على وشك حذف كتلة تظهر في مكان آخر. </p><p>موقع الكتلة الأصلي: {$a->location}<br />العرض على أنواع الصفحات: {$a->pagetype}</p><p>هل أنت متأكد من أنك تريد المتابعة ؟ </p>';
$string['deletecheck'] = 'حذف الصندوق';
$string['dockblock'] = 'تصغير الصندوق';
$string['hideblock'] = 'اخفاء الصندوق';
$string['hidedockpanel'] = 'اخفاء صندوق التصغير';
$string['hidepanel'] = 'اخفاء اللوحة';
$string['moveblock'] = 'نقل {$a} كتلة';
$string['moveblockafter'] = 'نقل الصندوق بعد الصندوق التالي';
$string['moveblockbefore'] = 'نقل الصندوق الى الصندوق الذي قبل';
$string['moveblockinregion'] = 'نقل الصندوق الى المنطقة';
$string['movingthisblockcancel'] = 'حرك هذه الكتلة ({$a})';
$string['myblocks'] = 'كتلي';
$string['onthispage'] = 'على هذه الصفحة';
$string['pagetypes'] = 'أنواع الصفحات';
$string['pagetypewarning'] = 'إنّ نوعَ الصفحةِ المحدّدِ سابقاً لَمْ يَعُدْ قابل للإختيار. رجاءً إخترْ نوعَ الصفحةِ الأكثر ملائمة من القائمة التالية';
$string['privacy:metadata:userpref:dockedinstance'] = 'السجلات عندما رست المستخدم كتلة';
$string['privacy:metadata:userpref:hiddenblock'] = 'السجلات عند انهيار/إخفاء كتلة';
$string['privacy:request:blockisdocked'] = 'يشير إلى ما إذا كانت الكتلة قد رست';
$string['privacy:request:blockishidden'] = 'يشير إلى ما إذا كانت الكتلة مخفية/منهار';
$string['region'] = 'منطقة';
$string['restrictpagetypes'] = 'أعرض أنواع الصفحة';
$string['showblock'] = 'عرض الصندوق';
$string['showoncontextandsubs'] = 'وأي صفحات اخرى متضمنة به \'{$a}\' أعرض في';
$string['showoncontextonly'] = 'فقط اعرض في a$';
$string['showonentiresite'] = 'اعرض في كافة الموقع';
$string['showonfrontpageandsubs'] = 'اعرض في الصفحة الرئيسية واي صفحة مضافة إلى الصفحة الرئيسية';
$string['showonfrontpageonly'] = 'أعرض في الصفحة الرئيسية فقط';
$string['subpages'] = 'أختر الصفحات';
$string['thisspecificpage'] = 'هذه الصفحة بذاتها (صفحة a$)';
$string['undockall'] = 'افتح الكل';
$string['undockblock'] = 'ازالة تصغير الصندوق';
$string['undockitem'] = 'افتح هذا البند';
$string['visible'] = 'مرئي';
$string['weight'] = 'وزن';
$string['wherethisblockappears'] = 'أين تظهر هذه الكتلة';
