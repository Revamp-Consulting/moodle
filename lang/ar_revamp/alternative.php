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

$string['alternative'] = 'بديل';
$string['alternativename'] = 'اسم النشاط';
$string['alternativeoptions'] = 'خيارات لهذا البديل';
$string['alternativeoptions_help'] = 'يظهر كل بديل للمستخدم عدة خيارات. يتم وصف هذه الخيارات في هذا النموذج. إذا لم يتم تعيين العنوان ، فلن يتم إنشاء الخيار (ولكن سيتم حذفه إذا كان موجودًا). يمكنك إضافة خيار جديد مع الزر بعد مجموعات الحقول هذه.';
$string['changeallowed'] = 'التغيير مسموح به';
$string['changeallowed_help'] = 'إذا لم يتم التحقق ، فلن يتمكن المستخدم من تغيير اختياره. المعلمين ، وجميع الأدوار التي لديها القدرة `البدائل: forceregistration` ، سوف تكون قادرة على تغيير اختيار أي شخص.';
$string['chooseteammembers'] = 'الرجاء اختيار أعضاء فريقك';
$string['chooseuser'] = 'يرجى اختيار المستخدم للتسجيل';
$string['csv'] = 'CSV استيراد';
$string['csv2ndfield'] = 'يجب أن يكون الحقل الثاني (الأماكن) رقميًا ، مع 0 = بدون حد.';
$string['csvbadfieldnb'] = 'عدد غير صحيح من الحقول: {$a} بدلاً من 4.';
$string['csv_help'] = 'يتكون كل سطر من العنوان ؛ الأماكن ؛ التاريخ ؛ الوصف';
$string['csvunableopen'] = 'غير قادر على فتح الملف CSV.';
$string['datecomment'] = 'تاريخ';
$string['datecomment_help'] = 'يمكن أن يحتوي هذا الحقل على أي نص ، ولكنه مخصص لتاريخ أو فاصل زمني للتاريخ.';
$string['displaycompact'] = 'شاشة صغيرة الحجم';
$string['displaycompact_help'] = 'إذا لم يتم التحقق ، سيتم عرض كل خيار على عدة أسطر ، مع وصف صريح. إذا تم تحديده ، سيتم عرض كل خيار على سطر واحد ، مع وصف مطوي.';
$string['fieldsetcsv'] = 'إدراج خيارات من ملف CSV';
$string['fieldsetmultiple'] = 'إعدادات التسجيلات المتعددة';
$string['fieldsetteam'] = 'إعدادات الفرق';
$string['forceregister'] = 'عمليات تسجيل القوة';
$string['groupdependent'] = 'تعتمد على المجموعة';
$string['groupdependent_help'] = 'إذا تم تحديد هذا المربع ، فسيعتمد عرض النص لكل مستخدم على مجموعته.';
$string['individual'] = 'فرد';
$string['instructionsforcereg'] = 'لا يمكنك تسجيل نفسك ولكن دورك يسمح لك لتسجيل الطلاب إلى أي خيار.';
$string['instructionsgeneral'] = '';
$string['instructionsmultiple'] = 'يجب عليك الاختيار بين {$a->multiplemin} و {$a->multiplemax} الخيارات.';
$string['instructionsmultiplenomax'] = 'يجب عليك اختيار خيارات {$a->multiplemin} على الأقل.';
$string['instructionsnochange'] = 'بمجرد حفظ الاختيار ، لن يُسمح بتغييره.';
$string['instructionsteam'] = 'يمكنك التسجيل كفريق. يجب أن يكون الفريق بين {$a->teammin} و {$a->teammax} أعضاء. كما قمت بتسجيل أعضاء آخرين من فريقك ، سوف تكون قائد الفريق.';
$string['messageprovider:reminder'] = 'نموذج / تذكير الطالب البديل';
$string['modulename'] = 'البديل';
$string['modulename_help'] = 'تسمح الوحدة البديلة للطلاب بتسجيل واحد أو عدة خيارات في قائمة معينة.';
$string['modulenameplural'] = 'بدائل';
$string['multiple'] = 'متعدد';
$string['multipleenable'] = 'تمكين هذه الإعدادات';
$string['multipleenable_help'] = 'كل مستخدم لديه لتسجيل عدة خيارات ، بين الحد الأدنى والحد الأقصى للقيم.';
$string['multiplemax'] = 'الحد الأقصى لتسجيلات المستخدم';
$string['multiplemin'] = 'تسجيلات الحد الأدنى للمستخدم';
$string['noselectedoption'] = 'يجب عليك تحديد خيار';
$string['noselectedusers'] = 'لم يتم تحديد أي مستخدمين';
$string['option'] = 'الخيار';
$string['optionintro'] = 'وصف';
$string['optionname'] = 'عنوان';
$string['options'] = 'خيارات';
$string['places'] = 'أماكن';
$string['placesavail'] = 'الأماكن المتاحة';
$string['pluginadministration'] = 'الإدارة البديلة';
$string['pluginname'] = 'بديل';
$string['potentialteammembers'] = 'أعضاء الفريق المحتملون';
$string['private'] = 'خاص';
$string['public'] = 'جمهور';
$string['publicreg'] = 'التسجيلات العامة';
$string['publicreg_help'] = 'يمكن أن تكون التسجيلات:<dl> <dt>العامة</dt> <dd>المعروضة للجميع ،</dd> <dt>الجمهور في نفس المجموعة</dt> <dd>المستخدمين رؤية تسجيلات المستخدمين التي تشارك على الأقل groupn</dd> <dt>خاصة</dt> <dd>تظهر فقط للمستخدمين السلطة (المعلمين ، الخ). </dd> </dl>';
$string['register'] = 'سجل';
$string['registrationforbidden'] = 'لا يمكنك التسجيل هنا.';
$string['registrations'] = 'التسجيلات';
$string['registrationsaved'] = 'تم حفظ خيار التسجيل الخاص بك.';
$string['regteams'] = 'الفرق المسجلة';
$string['remains'] = 'بقايا';
$string['reminderBefore'] = 'قبل [[تغيير حتى]]';
$string['reminderFull'] = 'يجب عليك الاختيار في النشاط “[[AlterName]]”';
$string['reminderFullHtml'] = 'يجب عليك الاختيار في النشاط “<i>[[AlterName]]</i>”';
$string['reminderSmall'] = 'يجب عليك الاختيار في النشاط “[[AlterName]]”';
$string['reminderSubject'] = 'تذكير: يجب عليك الاختيار من بين الخيارات البديلة';
$string['sendReminder'] = 'إرسال تذكير';
$string['separator'] = 'فاصل';
$string['students'] = 'طلاب وطالبات';
$string['synthesis'] = 'تركيب';
$string['synthfree'] = 'حر';
$string['synthlimitplaces'] = 'خيارات الأماكن المحدودة (فردية)';
$string['synthlimitteamplaces'] = 'خيارات الأماكن المحدودة (فريق)';
$string['synthplaces'] = 'أماكن (فردية)';
$string['synthpotential'] = 'الطلاب المحتملون';
$string['synthregistered'] = 'الطلاب المسجلون';
$string['synthreserved'] = 'محفوظة (بين محدودة)';
$string['synthteamplaces'] = 'أماكن (فريق)';
$string['synthunlimitplaces'] = 'خيارات أماكن غير محدودة (فردية)';
$string['synthunlimitteamplaces'] = 'خيارات أماكن غير محدودة (فريق)';
$string['synthunregistered'] = 'الطلاب غير المسجلين';
$string['team'] = 'فريق';
$string['teamenable'] = 'تمكين إعدادات الفريق';
$string['teamenable_help'] = 'تعيين الحد الأدنى والحد الأقصى لحجم الفرق.';
$string['teamleader'] = 'قائد الفريق';
$string['teamleadernotamember'] = 'لا ينبغي أن يكون رئيس الفريق عضوا في فريقه.';
$string['teammax'] = 'الحد الأقصى لحجم الفريق';
$string['teammin'] = 'الحد الأدنى لحجم الفريق';
$string['teamplaces'] = 'أماكن الفريق';
$string['teamplacesavail'] = 'الأماكن المتاحة للفرق';
$string['teams'] = 'فرق العمل';
$string['unique'] = 'فريد';
$string['unregister'] = 'إلغاء التسجيل';
$string['unregisterLeader'] = 'احذر: سيؤدي إلغاء تسجيل قائد إلى إلغاء تسجيل الفريق بأكمله.';
$string['uploadoverwrites'] = 'حذار: يؤدي تحميل ملف جديد إلى حذف جميع التسجيلات والخيارات السابقة.';
$string['userinfo'] = 'وقد سجلت لخيارات {$a}.';
$string['usersnotreg'] = 'مستخدمين غير مسجلين';
$string['usersreg'] = 'المستخدمون المسجلون';
$string['viewallregistrations'] = 'عرض التسجيلات';
$string['viewallusersnotreg'] = 'عرض المستخدمين غير المسجلين';
$string['viewallusersreg'] = 'عرض المستخدمين المسجلين';
$string['viewsynthesis'] = 'عرض التوليف';
$string['viewteams'] = 'عرض الفرق';
$string['wrongteamsize'] = 'حجم فريقك ليس بين الحدود المسموح بها.';
