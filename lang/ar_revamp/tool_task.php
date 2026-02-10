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

$string['asap'] = 'في اسرع وقت ممكن';
$string['backtoscheduledtasks'] = 'العودة إلى المهام المجدولة';
$string['blocking'] = 'حجب';
$string['cannotfindthepathtothecli'] = 'لا يمكن العثور على المسار إلى PHP CLI القابل للتنفيذ حتى يتم إحباط تنفيذ المهمة. تعيين \'Path إلى PHP CLI\' الإعداد في مسارات إدارة الموقع/الخادم/النظام.';
$string['clearfaildelay_confirm'] = 'هل تريد بالتأكيد مسح تأخير الفشل للمهمة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com ؟ بعد مسح التأخير ، سيتم تشغيل المهمة وفقا لجدولها الزمني العادي.';
$string['component'] = 'عنصر';
$string['corecomponent'] = 'نواة';
$string['default'] = 'افتراضي';
$string['disabled'] = 'معطل';
$string['disabled_help'] = 'لا يتم تنفيذ المهام المجدولة المعطلة من cron ، ومع ذلك يمكن تنفيذها يدويًا عبر أداة CLI.';
$string['edittaskschedule'] = 'تحرير جدول المهام: {$a}';
$string['enablerunnow'] = 'السماح \'Run now\' للمهام المجدولة';
$string['enablerunnow_desc'] = 'يسمح للمسؤولين بتشغيل مهمة مجدولة واحدة على الفور ، بدلاً من انتظار تشغيلها كما هو مجدول. تتطلب الميزة \'Path إلى PHP CLI\' (pathtophp) ليتم تعيينها في مسارات النظام. يتم تشغيل المهمة على خادم الويب ، لذلك قد ترغب في تعطيل هذه الميزة لتجنب مشكلات الأداء المحتملة.';
$string['faildelay'] = 'تأخر الفشل';
$string['lastruntime'] = 'آخر جولة';
$string['nextruntime'] = 'التشغيل التالي';
$string['plugindisabled'] = 'تعطيل البرنامج المساعد';
$string['pluginname'] = 'تكوين المهام المجدولة';
$string['privacy:metadata'] = 'لا يقوم المكون الإضافي لتكوين المهام المجدولة بتخزين أي بيانات شخصية.';
$string['resettasktodefaults'] = 'إعادة تعيين جدول المهام إلى الإعدادات الافتراضية';
$string['resettasktodefaults_help'] = 'سيؤدي ذلك إلى تجاهل أي تغييرات محلية وإرجاع الجدول الزمني لهذه المهمة إلى إعداداته الأصلية.';
$string['runnow'] = 'اركض الآن';
$string['runnow_confirm'] = 'هل تريد بالتأكيد تشغيل هذه المهمة \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com الآن ؟ سيتم تشغيل المهمة على خادم الويب وقد تستغرق بعض الوقت لإكمالها.';
$string['runpattern'] = 'نمط التشغيل';
$string['scheduledtaskchangesdisabled'] = 'تم منع التعديلات على قائمة المهام المجدولة في تكوين Moodle';
$string['scheduledtasks'] = 'المهام المجدولة';
$string['taskdisabled'] = 'تم تعطيل المهمة';
$string['taskscheduleday'] = 'يوم';
$string['taskscheduleday_help'] = 'يوم من الشهر الحقل لجدول المهام. يستخدم الحقل نفس التنسيق مثل cron unix. بعض الأمثلة هي:<br/><ul><li><strong>*</strong> كل يوم</li><li><strong>* / 2</strong> كل يوم 2</li><li><strong>1</strong> الأول من كل شهر</li><li><strong>1,15</strong> الأول والخامس عشر من كل شهر</li></ul>';
$string['taskscheduledayofweek'] = 'يوم من الأسبوع';
$string['taskscheduledayofweek_help'] = 'يوم من الأسبوع الحقل لجدول المهام. يستخدم الحقل نفس التنسيق مثل cron unix. بعض الأمثلة هي:<br/><ul><li><strong>*</strong> كل يوم</li><li><strong>0</strong> كل يوم أحد</li><li><strong>6</strong> كل سبت</li><li><strong>1,5</strong> كل يوم اثنين وجمعة</li></ul>';
$string['taskschedulehour'] = 'ساعة';
$string['taskschedulehour_help'] = 'حقل الساعة لجدول المهام. يستخدم الحقل نفس التنسيق مثل cron unix. بعض الأمثلة هي:<br/><ul><li><strong>*</strong> كل ساعة</li><li><strong>* / 2</strong> كل 2 ساعة</li><li><strong>2-10</strong> كل ساعة من 2 صباحا حتى 10 صباحا (شاملة)</li><li><strong>2, 6, 9</strong> 2 صباحا, 6 صباحا و 9 صباحا</li></ul>';
$string['taskscheduleminute'] = 'دقيقة';
$string['taskscheduleminute_help'] = 'حقل دقيقة لجدول المهام. يستخدم الحقل نفس التنسيق مثل cron unix. بعض الأمثلة هي:<br/><ul><li><strong>*</strong> كل دقيقة</li><li><strong>* / 5</strong> كل 5 دقائق</li><li><strong>2-10</strong> كل دقيقة بين 2 و 10 الماضي ساعة (شاملة)</li><li><strong>2 ، 6 ، 9</strong> 2 6 و 9 دقائق بعد الساعة</li></ul>';
$string['taskschedulemonth'] = 'شهر';
$string['taskschedulemonth_help'] = 'حقل الشهر لجدول المهام. يستخدم الحقل نفس التنسيق مثل cron unix. بعض الأمثلة هي:<br/><ul><li><strong>*</strong> كل شهر</li><li><strong>* / 2</strong> كل شهر الثاني</li><li><strong>1</strong> كل يناير</li><li><strong>1,5</strong> كل يناير ومايو</li></ul>';
