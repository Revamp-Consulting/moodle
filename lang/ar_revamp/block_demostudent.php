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

$string['advicefordemostudent'] = '';
$string['adviceforfirstuse'] = 'إنشاء حساب DemoStudent يسجل مستخدم يسمى DemoStudent في الدورة الدراسية الخاصة بك. يمكنك بعد ذلك تسجيل الدخول باسم DemoStudent الخاص بك لاختبار تجارب الطلاب المختلفة في الدورة الدراسية الخاصة بك.';
$string['adviceforinstructor'] = 'تم إنشاء حساب DemoStudent في هذه الدورة. الانتقال إلى حساب DemoStudent سيسمح لك بما يلي: </ul></blockquote><blockquote> <ul><li>عرض مساقك كطالب<li>اختبار خارج قيود المجموعة استنادًا<li>إلى أنشطة اختبار عضوية المجموعة لتجربة ما يراه طلابك بشكل كامل';
$string['advicetwowindows'] = '<p>اثنين من المتصفحات ، سواء لموودل تسجيل الدخول ،<br> واحد كمدرب ، والآخر التوأم ديموستيودنت ،<br> سوف تمنع لعنة التحول التي لا نهاية لها<br> من وجهة نظر واحدة إلى أخرى ، ذهابا وإيابا.';
$string['buttonfordemostudent'] = 'العودة إلى دور <b>المدرب الخاص</b> بي';
$string['buttonforfirstuse'] = 'إنشاء برنامج DemoStudent';
$string['buttonforinstructor'] = 'التبديل إلى برنامج DemoStudent';
$string['buttonforunenrol'] = 'إلغاء التسجيل ديموستيودنت';
$string['demostudent'] = 'عرض ديموطالب';
$string['demostudent:addinstance'] = 'إضافة كتلة DemoStudent جديدة (للمدربين فقط).';
$string['demostudent:seedemostudentblock'] = 'راجع كتلة DemoStudent (للمدربين وDemoStudents).';
$string['errorfailedtocreateuser'] = '<hr><h4>خطأ:</h4>تعذر إنشاء المستخدم <b>{$a}</b> . آسف.';
$string['errorinstructormasquerade'] = '<hr><h4>خطأ:</h4>لا يمكن حساب DemoStudent عرض الدورة كمدرب. <p>يرجى تسجيل الدخول مرة أخرى. <hr>';
$string['errormissingaddinstancecapability'] = '<hr><h4>خطأ:</h4>يجب أن يكون لديك <i>كتلة / demostudent: إمكانية addinstance</i> لإنشاء حساب DemoStudent. <p>يرجى أن يقوم المسؤول بالتحقق من دورك وإمكانياتك. <p>يرجى تسجيل الدخول مرة أخرى. <hr>';
$string['errorremovenotinstructor'] = '<hr><h4>خطأ:</h4><hr>يمكن للمدرب فقط إزالة برنامج DemoStudent الخاص به.<p>الرجاء تسجيل الدخول مرة أخرى.';
$string['pluginname'] = 'كتلة ديموستيودنت';
$string['returntocourse'] = '<p><a href="{$a}">العودة</a> إلى المسار.';
$string['roledemostudentdescription'] = 'الدور الذي تم تعيينه للحسابات التي تم إنشاؤها من خلال كتلة DemoStudent ، للمعلمين لاختبار مساراتهم.';
$string['roledemostudentname'] = 'ديموستيودنت';
$string['switchfromdemostudentview'] = 'ارجع إلى طريقة عرض “المدرب”. قد تحتاج إلى تسجيل الدخول مرة أخرى.';
$string['switchfromfirstuseview'] = 'قم بإنشاء برنامج DemoStudent والتسجيل في هذه الدورة.';
$string['switchfrominstructorview'] = 'عرض الدورة كما DemoStudent.';
$string['unenroltip'] = 'إزالة DemoStudent من هذه الدورة.';
$string['viewisdemostudent'] = 'أنت تشاهد حاليًا طريقة عرض <b>DemoStudent</b> .';
$string['viewisfirstuse'] = 'تشاهد حاليًا طريقة عرض “ <b>المدرب”</b> .';
$string['viewisinstructor'] = 'تشاهد حاليًا طريقة عرض “ <b>المدرب”</b> .';
$string['warningcoursenotvisible'] = '<hr><h4>هذه الدورة غير متاحة للطلاب. يمكن للمدرسين تعديل إعدادات الدورة لتغيير ذلك .</h4> <hr>';
$string['warningmissingrole'] = '<hr><h4>تحذير:</h4>لم يتم العثور على دور “demostudent” في قاعدة البيانات. قد يؤدي هذا إلى سلوك غير متوقع من كتلة DemoStudnet. يرجى أن تطلب من المسؤول التحقق من أدوار النظام ، وإعادة تثبيت المكون الإضافي إذا لزم الأمر. <hr>';
