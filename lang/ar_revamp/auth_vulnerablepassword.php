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

$string['acknowledgements'] = 'الإقرارات';
$string['acknowledgementsdesc'] = 'يستخدم هذا البرنامج المساعد <a href="https://haveibeenpwned.com/">هل كنت Pwned</a> API. </a><br> تم إنشاؤها بواسطة <a href="https://www.troyhunt.com/">تروي هانت. </a><br> واستندت هذه الفكرة من مشروع وورد مماثل من قبل <a href="https://www.wordfence.com/blog/2018/03/password-leak-attacks-wordpress/"> وردسور. </a> </a> <br> تم إنشاء هذا البرنامج المساعد من قبل <a href="https://joshwillcock.co.uk/"> جوش ويلكوك لأعضاء <a href="https://charitylearning.org/"> جمعية التعلم الخيرية.';
$string['auth_description'] = 'يتحقق هذا البرنامج المساعد إذا تم اختراق كلمة مرور المستخدمين ويحذرهم إذا كانوا بحاجة إلى تغييره.';
$string['auth_pluginname'] = 'كلمة المرور الضعيفة';
$string['auth_vulnerablepassworddescription'] = 'يتحقق هذا البرنامج المساعد إذا تم اختراق كلمة مرور المستخدمين ويحذرهم إذا كانوا بحاجة إلى تغييره.';
$string['continuetodashboard'] = 'تابع إلى لوحة المعلومات';
$string['howdoesthiswork'] = 'كيف يعمل هذا ؟';
$string['howdoesthisworkdesc'] = 'من المهم ألا نرسل كلمة المرور الخاصة بك ليتم التحقق من صحتها إلى طرف ثالث. لذلك عندما تزودنا بكلمة المرور الخاصة بك ، نقوم بتشفيرها باستخدام طريقة تسمى SHA-1 (<a href="https://en.wikipedia.org/wiki/SHA-1"> https://en.wikipedia.org/wiki/SHA-1</a>). وكمثال على ذلك ، سيتم تشفير كلمة المرور “Password123” على أنها “b2e98ad6f6eb8508dd6a14cfa704bad7f05f6fb1". ثم نطلب من API لجميع كلمات المرور التي تبدأ “B2e98” ، وبهذه الطريقة لا يتم إرسال كلمة المرور الخاصة بك خارج LMS. ثم يتم إعطاء قائمة من كل كلمة السر التي تبدأ مع ذلك. ثم نتحقق لمعرفة ما إذا كانت 35 حرفًا المتبقية من كلمة المرور المشفرة تظهر في القائمة التي يتم إعطاؤها. إذا حدث ذلك ، سنعلمك على الفور.';
$string['howdoweknowthis'] = 'كيف نعرف هذا ؟';
$string['howdoweknowthisdesc'] = 'لقد أدمجنا هذه المنصة مع “هل كنت بونيد” خدمة عامة أنشأتها تروي هانت ( <a href="https://www.troyhunt.com/">https://www.troyhunt.com/</a>). تروي خلق هل أنا بونيد (<a href="https://haveibeenpwned.com/"> https://haveibeenpwned.com/</a>) الذي يسمح لك للتحقق مما إذا كانت التفاصيل الخاصة بك تظهر على هذه القوائم تسربت. إذا ظهر اسم المستخدم أو كلمة المرور الخاصة بك في قائمة تضم أكثر من 5 مليارات حساب من أكثر من 300 مصدر مسرب ، فإن المنصة ستكون قادرة على إخبارك بذلك.';
$string['pluginname'] = 'كلمة المرور الضعيفة';
$string['resetyourpassword'] = 'إعادة تعيين كلمة المرور';
$string['whatshouldido'] = 'ماذا علي أن أفعل ؟';
$string['whatshouldidodesc'] = 'إذا رأيت هذا التحذير ، فستظهر كلمة المرور التي أدخلتها مرة واحدة أو أكثر في هذه القوائم. يجب عليك تغيير كلمة المرور الخاصة بك على أي حساب يستخدم كلمة المرور هذه ، وليس فقط هذا النظام الأساسي. يفهم المتسللون أن العديد من الأشخاص يستخدمون نفس كلمة المرور على منصات متعددة ، وهذا يعني أنه إذا حصلوا على كلمة المرور الخاصة بك من Facebook ، فإنهم سيأملون أن تكون نفس كلمة المرور الخاصة ببريدك الإلكتروني.';
$string['yourpasswordisvulnerabledesc'] = 'على مدى السنوات القليلة الماضية ، قام المتسللون بإرهاق عدد كبير من المؤسسات والحصول على تفاصيل حساباتهم. هذه عادة أسماء المستخدمين وعناوين البريد الإلكتروني وكلمات المرور وأحيانا التفاصيل المصرفية. هذه المعلومات غالبا ما تكون للبيع على شبكة الإنترنت المظلمة أو تسربت علنا';
$string['yourpasswordisvulnerableheader'] = 'كلمة المرور الخاصة بك ضعيفة.';
