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

$string['btn_audio'] = 'تسجيل الصوت';
$string['btn_help'] = 'تعليمات التسجيل';
$string['btn_help_help'] = 'تعليمات التسجيل:<br> <ol> <li>استخدم زر التسجيل لتسجيل الصوت أو الفيديو</li> <li>يمكنك إعادة تشغيل التسجيل باستخدام زر التشغيل استخدم المقب</li> <li>ضين المثلثيين لتقليم بداية ونهاية تسجيل الفيديو بمجرد الانتهاء من</li> <li>التحرير ، انقر على الزر حفظ لإرسال تسجيلك إلى Moodle. (قد تستغرق المعالجة بعض الوقت اعتمادًا على الطول وعرض النطاق الترددي وسرعة معالجة الخادم.) </li> </ol>';
$string['btn_photo'] = 'التقط صورة';
$string['btn_play'] = 'تشغيل/إيقاف مؤقت';
$string['btn_record'] = 'سجل';
$string['btn_record_photo'] = 'التقط صورة';
$string['btn_reset'] = 'حاول مرة أخرى';
$string['btn_save'] = 'أنقذ';
$string['btn_settings'] = 'إعدادات التسجيل';
$string['btn_stop'] = 'توقف';
$string['btn_video'] = 'تسجيل الفيديو';
$string['capture:audio'] = 'استخدام وضع التقاط الصوت في منتقي الملفات';
$string['capture:photo'] = 'استخدام وضع التقاط الصور في منتقي الملفات';
$string['capture:video'] = 'استخدام وضع التقاط الفيديو في منتقي الملفات';
$string['capture:view'] = 'استخدام الالتقاط في منتقي الملفات';
$string['configplugin'] = 'تكوين البرنامج المساعد الالتقاط';
$string['default_filename'] = 'تسجيل';
$string['download'] = 'تنزيل';
$string['err_no_hardware'] = 'الكاميرا أو الميكروفون مفقود. يرجى توصيل جهازك وتحديث الصفحة (اعتمادا على المتصفح الخاص بك ، قد تحتاج إلى إعادة تشغيل المتصفح)';
$string['err_record_ffmpeg_exec'] = 'فشل تنفيذ مسار ffmpeg. الرجاء التحقق من المسار والمحاولة مرة أخرى.';
$string['err_record_file_not_exists'] = 'التسجيل غير موجود. ربما تكون هناك مشكلة في تكوين الخادم. تحقق من أن المجلد المؤقت قابل للكتابة وأن FFMPEG مثبت بشكل صحيح.';
$string['err_record_fps_range'] = 'يجب أن تكون القيمة بين 10 و 60';
$string['err_record_quality_range'] = 'يجب أن تكون القيمة بين 20 - 100';
$string['head_index'] = 'التقاط الصور';
$string['pluginname'] = 'التقاط الصور';
$string['pluginname_help'] = 'تسجيل الصوت أو الفيديو مباشرة في Moodle وتحميله في نظام ملفات Moodle.';
$string['radio_no'] = 'لا';
$string['radio_yes'] = 'نعم';
$string['record_audio'] = 'السماح بتسجيل الصوت';
$string['record_audio_help'] = 'حدد نعم إذا كنت تريد السماح للمستخدمين بتسجيل الصوت باستخدام الميكروفون الخاص بهم';
$string['record_ffmpeg'] = 'المسار exec FFMPEG';
$string['record_ffmpeg_help'] = 'المسار إلى ffmpeg (أو avconv اعتمادا على النظام الخاص بك). عموما <b>ffmpeg</b> يكفي ولكن على بعض الخوادم ، تحتاج إلى تحديد المسار الكامل مثل <b>“C: \\ Program Files \\ ffmpeg \\ bin \\ ffmpeg.exe”</b> (علامات الاقتباس مهمة إذا كانت هناك مسافات في المسار)';
$string['record_fps'] = 'فراميرات';
$string['record_fps_help'] = 'اضبط الإطار في إطارات في الثانية. <b>الافتراضي = 15</b>. <br> <b>ملاحظة</b>: كلما زاد عدد الإطارات في الثواني ، كلما زاد حجم الفيديو ويصبح العرض أبطأ. ماكس FPS 60';
$string['record_photo'] = 'السماح بالتقاط الصور من كاميرا الويب';
$string['record_photo_help'] = 'حدد نعم إذا كنت تريد السماح للمستخدمين بالتقاط صورة من كاميرا الويب';
$string['record_quality'] = 'جودة السجل (في المائة)';
$string['record_quality_help'] = 'افتراضي 70%. 100% للحصول على أفضل جودة. <br> <b>ملاحظة</b>: كلما ارتفعت الجودة ، كلما زاد الوقت اللازم لترميز الفيديو';
$string['record_video'] = 'السماح بتسجيل الفيديو';
$string['record_video_help'] = 'حدد نعم إذا كنت تريد السماح للمستخدمين بتسجيل الفيديو باستخدام كاميرا الويب والميكروفون';
$string['saveas'] = 'اسم الملف:';
$string['setauthor'] = 'المؤلف:';
$string['setlicense'] = 'اختر الترخيص:';
$string['title_audio'] = 'سمعي';
$string['title_audio_help'] = 'اضغط على تسجيل صوت لاستخدام الميكروفون الخاص بك لإضافة ملف MP3 جديد';
$string['title_info'] = 'معلومات';
$string['title_info_help'] = 'أكمل المعلومات التالية لحفظ الملف';
$string['title_photo'] = 'صورة';
$string['title_photo_help'] = 'اختر حجم الصورة وانقر على “التقاط صورة” لاستخدام كاميرا الويب لإضافة ملف jpg جديد';
$string['title_video'] = 'فيديو';
$string['title_video_help'] = 'اختر حجم الفيديو الخاص بك وانقر على تسجيل الفيديو لاستخدام كاميرا الويب والميكروفون لإضافة ملف mp4 جديد';
$string['video_conversion_processing'] = 'جاري الآن معالجة...';
$string['video_height'] = '- الارتفاع:';
$string['video_width'] = 'العرض:';
