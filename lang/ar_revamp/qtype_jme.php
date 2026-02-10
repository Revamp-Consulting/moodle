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

$string['addmoreanswerblanks'] = 'الفراغات ل {no} المزيد من الإجابات';
$string['answer'] = 'الإجابة: {$a}';
$string['answermustbegiven'] = 'يجب إدخال إجابة إذا كان هناك درجة أو ردود فعل.';
$string['answerno'] = 'الرد {$a}';
$string['author'] = 'بقلم بيتر إرتل وبرونو بينفيه';
$string['configjmeoptions'] = 'قائمة مفصولة بفواصل من خيارات التطبيق الصغير JSME (انظر <a href="http://www.molinspiration.com/jme/doc/jme_functions.html">قائمة الخيارات المتاحة</a>)';
$string['correctansweris'] = 'الجواب الصحيح هو: {$a}.';
$string['correctanswers'] = 'الإجابات الصحيحة';
$string['enablejava'] = 'حاول ولكن فشل في تحميل محرر JME. لم يكن لديك بيئة تشغيل جافا تعمل في المتصفح الخاص بك. ستحتاج إلى واحد لمحاولة هذا السؤال.';
$string['enablejavaandjavascript'] = 'يتم الآن تحميل محرر JME... إذا لم يتم استبدال هذه الرسالة بمحرر JME ، فلن تحصل على javascript وبيئة تشغيل JAVA تعمل في المتصفح الخاص بك.';
$string['enablejavascript'] = 'يتم الآن تحميل محرر JME... إذا لم يتم استبدال هذه الرسالة بمحرر JSME ، فلن يكون لديك javascript يعمل في متصفحك.';
$string['filloutanswers'] = 'استخدم محرر جافا سكريبت الجزيئي لإنشاء الإجابات ، ثم اضغط على زر “إدراج من محرر” لإدراج رمز سمايلز في مربعات الإجابة';
$string['filloutoneanswer'] = 'استخدم محرر جافا سكريبت الجزيئي لإنشاء الإجابة ، ثم اضغط على زر “إدراج من المحرر” لإدراج رمز سمايلز في مربع الإجابة';
$string['height'] = 'ارتفاع';
$string['insert'] = 'إدراج من المحرر';
$string['insertfromeditor'] = 'إدراج من المحرر';
$string['jmeeditor'] = 'محرر JSME';
$string['jmeoptions'] = 'خيارات تطبيق JSME';
$string['jme_options'] = 'خيارات تطبيق JSME';
$string['jmeoptions_help'] = 'أدخل قائمة مفصولة بفواصل من خيارات JSME الصغير:<ul> <li><strong>xbutton ، noxbutton</strong> - إظهار/إخفاء الزر X (حتى عندما تكون وظيفة الزر X غير مرئية يمكن الوصول إليها من خلال اختصارات المفتاح X و H</li> <li><strong>rbutton ، norbutton</strong> - إظهار/إخفاء الزر R (لوضع علامة على الاتصال من بديل مع السقالة الرئيسية)</li> <! — r1button ، r2button ، r3button - تظهر أزرار مع R1 ، R2 و R3 (مفيدة لإنشاء السقالات للكيمياء التوافقية)<br>— > <li><strong>atommovebutton ، noatommovebutton</strong> - إظهار/إخفاء ذرة زر</li> <li><strong>الهيدروجين ، النوهيدروجينات</strong> - عرض/إخفاء هيدروجينات</li> <li>< قوي > الاستعلام ، noquery</strong> - تمكين/تعطيل ميزات الاستعلام</li> <li><strong>autoez ، noautoez</strong> - الجيل التلقائي من SMILES مع E ، Z النمطية</li> <li><strong>nocanonize</strong> - سمايلز canonicalization والكشف عن أروماتيسيتي قمع</li> <li><strong>nostereo</strong> - لا تؤخذ في الاعتبار عند إنشاء</li> <li><strong>تفاعل SMILES ، noreaction</strong> - تمكين/تعطيل تفاعل الإدخال</li> <li><strong>متعدد الأجزاء</strong> - إمكانية إدخال هياكل متعددة الأجزاء</li> <li><strong>polarnitro</strong> - منع التحويل التلقائي للنيترو (وما شابه ذلك) مجموعات إلى</li> <li><strong>عدد شكل غير قطبي / autonumber</strong> - إمكانية لعدد (علامة) ذرات</li> <li><strong>تصور</strong> - سيظهر التطبيق الصغير دون تحرير butons ، وهذا يستخدم لعرض هيكل<strong>الحدود</strong> فقط</li> <li>(تستخدم جنبا إلى جنب مع خيار تصوير) - يعرض الحدود حول الجزيء يصور</li> <li><strong>نيولوك ، أولد</strong> لوك - تشغيل/إيقاف نظرة جمي القديمة المستندة إلى جافا (الافتراضي هو خارج)</li> </ul>';
$string['notenoughanswers'] = 'يتطلب هذا النوع من الأسئلة إجابات {$a} على الأقل';
$string['pleaseenterananswer'] = 'الرجاء إدخال إجابة.';
$string['pluginname'] = 'محرر جافا سكريبت الجزيئي';
$string['pluginnameadding'] = 'إضافة سؤال محرر جافا سكريبت الجزيئي';
$string['pluginnameediting'] = 'تحرير سؤال محرر الجزيئي جافا سكريبت';
$string['pluginname_help'] = 'يسمح استجابة جزيء يتم تصنيفه بمقارنة إجابات نموذج مختلفة.';
$string['pluginname_link'] = 'سؤال/نوع/جمي';
$string['pluginnamesummary'] = 'يسمح استجابة جزيء يتم تصنيفه بمقارنة إجابات نموذج مختلفة.';
$string['setoptions'] = 'تعيين خيارات JSME';
$string['width'] = 'عرض';
$string['youranswer'] = 'إجابتك: {$a}';

// Text not changed
