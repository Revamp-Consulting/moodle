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

$string['pluginname'] = 'وضع الصيانة (فحص مباشر)';
$string['privacy:metadata'] = 'يوفر وضع الصيانة (الاختيار المباشر) المساعد وظائف موسعة لمستخدمي الموودل ، ولكن لا يخزن أي بيانات شخصية.';
$string['setting_advancedsettingsheading'] = 'إعدادات متقدمة';
$string['setting_backoff'] = 'وقت إعادة التحقق المباشر';
$string['setting_backoff_desc'] = 'باستخدام هذا الإعداد ، يمكنك تعيين وقت التراجع (بالثواني) حيث لن تقوم متصفحات users\' بإجراء أي فحص حتى الآن. يمكن استخدامه لتقليل الحمل على جانب الخادم ويتم وصفه بشكل أفضل مع مثال: إذا كنت دائما جدولة وضع الصيانة مع 10 دقائق مهلة وتعيين الفاصل الزمني للفحص المباشر إلى 60 ثانية ، يمكنك تعيين وقت التحقق المباشر مرة أخرى إلى 120 ثانية. ستقوم متصفحات users\' بعد ذلك بإجراء أول فحص مباشر بعد 180 ثانية من تحميل الصفحة. وبالتالي ، سيتم إخطار المستخدمين 7 دقائق قبل بدء وضع الصيانة في أسوأ الحالات التي ينبغي أن تكون كافية لمعظم السيناريوهات.';
$string['setting_checkinterval'] = 'الفاصل الزمني للفحص المباشر';
$string['setting_checkinterval_desc'] = 'باستخدام هذا الإعداد ، يمكنك تعيين الفاصل الزمني (بالثواني) الذي ستقوم متصفحات users\' بالتحقق مما إذا كان سيتم تمكين وضع الصيانة قريبًا أو تم تمكينه في غضون ذلك. حتى إذا كان هذا الاختيار خفيف الوزن جدًا على جانب الخادم ، فيجب أن تكون حذرًا مع فترات قصيرة جدًا لأن الفترات القصيرة ، بالإضافة إلى كمية كبيرة من المستخدمين النشطين المتزامنين ، قد تولد حملاً إضافيًا يمكن إدراكه على الخادم الخاص بك. بالنسبة إلى إعدادات Moodle العادية ، يجب أن يكون الإعداد الافتراضي جيدًا.';
$string['setting_enable'] = 'تمكين التحقق المباشر';
$string['setting_enable_desc'] = 'باستخدام هذا الإعداد ، يمكنك تمكين إعلان الصيانة التحقق المباشر. طالما لم يتم تمكين الفحص المباشر ، يتم عرض إعلانات الصيانة فقط عند تحميل صفحة كاملة.';
$string['setting_generalfunctionalityheading'] = 'الوظائف العامة';
$string['setting_livecheckend'] = 'وقت انتهاء الفحص المباشر';
$string['setting_livecheckend_desc'] = 'مع هذين الاعدادين ، يمكنك التحكم في النهار (المتعلقة وقت الخادم) عندما يجب إجراء الاختيار المباشر. إذا قمت بتعيين كلا الإعدادين إلى 0:00 ، فسيتم إجراء الفحص المباشر خلال اليوم بأكمله وهو أيضًا الإعداد الافتراضي. ومع ذلك ، إذا كنت متأكدا من أنك سوف تمكين دائما وضع الصيانة فقط خلال نافذة التفتيش محددة ، يمكنك الحد من الاختيار المباشر إلى نافذة التفتيش هذه لحفظ الحمل على جانب الخادم خلال بقية اليوم.';
$string['setting_livecheckstart'] = 'وقت بدء الاختيار المباشر';
$string['setting_livecheckweekdays'] = 'شيك مباشر أيام الأسبوع';
$string['setting_livecheckweekdays_desc'] = 'باستخدام هذا الإعداد ، يمكنك التحكم في أيام الأسبوع عندما يجب إجراء الاختيار المباشر. بشكل افتراضي ، يتم تمكين جميع أيام الأسبوع. ومع ذلك ، إذا كنت متأكدا من أنك لن تمكين وضع الصيانة في عطلة نهاية الأسبوع أو أيام عمل معينة ، يمكنك تعطيل هذه أيام الأسبوع لحفظ الحمل على جانب الخادم في هذه الأيام.';

// Text not changed
