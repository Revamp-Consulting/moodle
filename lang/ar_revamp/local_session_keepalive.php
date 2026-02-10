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

$string['pluginname'] = 'بقاء الجلسة على قيد الحياة';
$string['privacy:metadata'] = 'يوفر البرنامج المساعد keepalive جلسة وظائف موسعة لمستخدمي Moodle ، ولكن لا يخزن أي بيانات شخصية.';
$string['setting_advancedsettingsheading'] = 'إعدادات متقدمة';
$string['setting_enable'] = 'تمكين بقاء جلسة العمل على قيد الحياة';
$string['setting_enable_desc'] = 'باستخدام هذا الإعداد ، يمكنك تمكين بقاء جلسة العمل. طالما لم يتم تمكين keepalive جلسة ، هذا البرنامج المساعد لا تفعل أي شيء وجلسات المستخدم تنتهي بشكل طبيعي. وهذا يعني أن إدخال المستخدم الذي يتم إرساله إلى الخادم بعد انتهاء صلاحية جلسة المستخدم سيتم فقدانه. بمجرد تمكين هذه الميزة ، فإن البرنامج المساعد الحفاظ على الدورة على قيد الحياة طالما لزم الأمر.';
$string['setting_generalfunctionalityheading'] = 'الوظائف العامة';
$string['setting_keepaliveend'] = 'وقت نهاية البقاء على قيد الحياة';
$string['setting_keepaliveend_desc'] = 'باستخدام هذين الإعدادين ، يمكنك التحكم في النهار (المتعلقة بوقت الخادم) عندما يجب أن تكون جلسة keepalive نشطة. إذا قمت بتعيين كلا الإعدادين إلى 0:00 ، فسيكون بقاء جلسة العمل نشطًا خلال اليوم بأكمله وهو أيضًا الافتراضي. ومع ذلك ، إذا كنت متأكدًا من أنك ستحتاج فقط إلى الاحتفاظ بجلسة العمل خلال فتحة زمنية محددة ، فيمكنك تقييد بقاء الجلسة إلى هذه الفتحة الزمنية لحفظ الحمل على جانب الخادم خلال بقية اليوم.';
$string['setting_keepaliveinterval'] = 'الفاصل الزمني للحفاظ على الحياة';
$string['setting_keepaliveinterval_desc'] = 'باستخدام هذا الإعداد ، يمكنك تعيين الفاصل الزمني (بالدقائق) الذي ستقوم متصفحات users\' بالتحقق من إدخال المستخدم غير المرسل والحفاظ على الجلسة حية إذا لزم الأمر. حتى إذا كان هذا الطلب خفيف الوزن للغاية على جانب الخادم ، يمكنك shouldn\'t تعيين الفاصل الزمني أقصر حسب الضرورة لأن فترات قصيرة غير ضرورية ، جنبا إلى جنب مع كمية كبيرة من المستخدمين النشطين المتزامنين ، قد تولد حمولة إضافية يمكن إدراكها على الخادم الخاص بك. بالنسبة إلى إعدادات Moodle العادية ، يجب أن يكون الإعداد الافتراضي جيدًا. <br> من الأفضل تعيين الفاصل الزمني إلى نصف مهلة جلسة العمل التي تم تكوينها على صفحة التكوين {$a->page} (تم تعيينها حاليًا إلى {$a->minutes} دقيقة). مثال: إذا تم تعيين مهلة الجلسة إلى 120 دقيقة ، قم بتعيين وقت البقاء على قيد الحياة إلى 60 دقيقة. ستقوم متصفحات users\' بعد ذلك بتنفيذ أول طلب keepalive بعد 60 دقيقة من تحميل الصفحة الذي لا يزال الكثير من الوقت قبل انتهاء الدورة عادة.';
$string['setting_keepalivestart'] = 'البقاء على قيد الحياة وقت البدء';
$string['setting_keepaliveweekdays'] = 'أيام الأسبوع تبقى على قيد الحياة';
$string['setting_keepaliveweekdays_desc'] = 'باستخدام هذا الإعداد ، يمكنك التحكم في أيام الأسبوع عندما يجب أن تكون جلسة العمل نشطة. بشكل افتراضي ، يتم تمكين جميع أيام الأسبوع. ومع ذلك ، إذا كنت متأكدًا من أنك لن تحتاج أبدًا إلى الاحتفاظ بجلسة عمل في عطلات نهاية الأسبوع أو أيام عمل معينة ، فيمكنك تعطيل أيام الأسبوع هذه لحفظ الحمل على جانب الخادم في هذه الأيام.';
