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

$string['admin_diff'] = 'تمكين الكشف عن الفرق بشكل افتراضي';
$string['admin_diff_help'] = 'إذا تم تعيينها ، سيتم تمكين توليد الاختلافات بين المرفوعات بشكل افتراضي لجميع المهام الجديدة. <br>يتطلب جيل الاختلاف جيل التغيير.';
$string['allow_changelog'] = 'السماح بالكشف عن التغييرات في طلبات الطلاب';
$string['allow_changelog_help'] = 'إذا تم تعيين ، يمكن إنشاء تغيير مع جميع التحديثات من تقديم. يمكنك تعيين هذا الخيار في إعدادات الإرسال. إذا تم إلغاء تنشيط هذا الخيار ، لا يمكن إنشاء تغيير.';
$string['default'] = 'تمكين التغيير بشكل افتراضي';
$string['default_help'] = 'إذا تم تعيينها ، سيتم تمكين التغيير بشكل افتراضي لجميع المهام الجديدة.';
$string['diff'] = 'الكشف التلقائي الفرق';
$string['diff_help'] = 'اكتشاف الاختلافات في الطلبات المقدمة للطلاب';
$string['diff_not_available'] = '<p>الكشف عن التغييرات في ملفات PDF غير متوفر لأنه تعذر العثور على <code>فرق</code> الأداة على النظام الخاص بك. إذا قمت بتمكين الإعداد أعلاه ، ألق نظرة في إعدادات المشرف من البرنامج المساعد المحلي ChangelogLib لتحديد المسار الصحيح. تختفي هذه الرسالة إذا أمكن العثور على الأداة. </p>';
$string['diff_prefix'] = 'تم تغيير الصفحات التالية من الملف الجديد:';
$string['diff_requires_changelog'] = 'يجب تمكين التغيير لجيل الفرق';
$string['edit_form_changes'] = 'إدخال التغيير';
$string['edit_form_changes_help'] = 'وصف الأجزاء التي تم تغييرها في إرسالك.';
$string['edit_form_error_empty'] = 'يجب ألا يكون إدخال التغيير فارغًا.';
$string['edit_form_error_too_long'] = 'لا يمكنك استخدام أكثر من {$a->max} أحرف كنص وصف. لقد قمت بإرسال البريد الإلكتروني {$a->used}.';
$string['edit_form_headline'] = 'قم بتحرير نص التغيير المعروض لتقديمك على {$a}.';
$string['edit_form_link'] = 'تعديل';
$string['enabled'] = 'التغيير';
$string['enabled_help'] = 'تمكين الكشف عن التغييرات.';
$string['is_an_update'] = 'هو تحديث لـ';
$string['last_grading'] = 'كان التصنيف الأخير على';
$string['long_diff'] = 'تم تغيير صفحات {$a}';
$string['max_filesize'] = 'ماكس ملف في ميغابايت للكشف عن الفرق';
$string['max_filesize_help'] = 'الحد الأقصى لملف التقديم حيث سيتم الكشف عن الاختلافات إلى سلف. يمكن أن تؤثر القيمة الأعلى على وقت استجابة الخادم وعبء العمل. قم بتعيين هذه القيمة إلى صفر لتعطيل الكشف عن الفرق.';
$string['new_changes_prefix'] = 'تم إجراء التغييرات التالية من قبل المستخدم بعد آخر تصنيف';
$string['no_changes'] = 'لم يتم الكشف عن أي تغييرات.';
$string['no_last_grading'] = 'لا يوجد تصنيف حتى الآن.';
$string['no_new_changes'] = 'لا توجد تغييرات في التقديم بعد آخر تصنيف';
$string['no_old_changes'] = 'لم يقدم الطالب أي تغييرات قبل آخر درجة';
$string['no_ungraded_changes'] = 'لا توجد تغييرات غير مصنفة';
$string['old_changes_prefix'] = 'تم إجراء التغييرات التالية من قبل المستخدم قبل التصنيف الأخير';
$string['pdftotext_not_available'] = '<p>الكشف عن التغييرات في ملفات PDF غير متوفر لأنه تعذر العثور على الأداة <code>pdftotext</code> على النظام الخاص بك. إذا قمت بتمكين الإعداد أعلاه ، ألق نظرة في إعدادات المشرف من البرنامج المساعد المحلي ChangelogLib لتحديد المسار الصحيح. تختفي هذه الرسالة إذا أمكن العثور على الأداة. </p>';
$string['pluginname'] = 'التغييرات';
$string['pluginname_desc'] = 'تغييرات مهمة الإرسال';
$string['pluginname_help'] = 'تغييرات مهمة الإرسال';
$string['pluginname_link'] = 'https://github.com/hwuerz/moodle-assignsubmission_changes';
$string['replaces'] = 'يستبدل';
$string['ungraded_changes'] = 'هناك تغييرات غير مصنفة';
$string['warning'] = 'تحذير';
$string['was_added'] = 'تمت إضافته';
$string['was_deleted'] = 'تم حذف';
