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

$string['accountsuspended'] = 'تم تعليق حسابك ، حيث أن نظام منع الرسائل غير المرغوب فيها قد أشار إلى أنه ربما ينتمي إلى مرسل الرسائل غير المرغوب فيها. إذا كان هذا خطأ ، البريد الإلكتروني helen@moodle.org ، نسخ ولصق محاولة نشر في البريد الإلكتروني.';
$string['accountsuspendedtitle'] = 'تم تعليق الحساب';
$string['akismetaccountage'] = 'عمر حساب المستخدم Akismet';
$string['akismetaccountagedesc'] = 'تخطي الكشف عن البريد المزعج akismet على المشاركات من حسابات المستخدمين أقدم من هذه القيمة.';
$string['akismetkey'] = 'مفتاح واجهة برمجة التطبيقات Akismet';
$string['akismetreports'] = 'تقارير أكيسميت: {$a}';
$string['alreadyreported'] = 'You\'ve سبق الإبلاغ عن هذا المحتوى كما البريد المزعج.';
$string['badwords'] = 'حمية, الفياجرا, كرة القدم, كرة القدم, يعيش, مباراة';
$string['badwordslist'] = 'قائمة الكلمات غير المرغوب فيها المخصصة';
$string['badwordslistdesc'] = 'قائمة مفصولة بفواصل من الكلمات لاستخدامها لتحديد الرسائل غير المرغوب فيها.';
$string['blockedspamdescription'] = 'تم تعليق الحساب {$a} بعد أن تم حظره من النشر.';
$string['cannotdelete'] = 'لا يمكن حذف المحتوى لهذا الحساب المعلق.';
$string['confirmdelete'] = 'حذف مرسلة الرسائل غير المرغوب';
$string['confirmdeletemsg'] = 'هل أنت متأكد ، تريد وضع علامة <strong>{$a->firstname} {$a->lastname} (2) ك</strong> مرر البريد المزعج ؟ سيتم مسح البيانات الخاصة بهذا المستخدم أو إزالتها.';
$string['confirmspamreportmsg'] = 'هل أنت متأكد من أنك ترغب في الإبلاغ عن هذا المحتوى كرسائل غير مرغوب فيها ؟';
$string['countcomment'] = 'تعليقات: {$a}';
$string['countforum'] = 'وظائف المنتدى: {$a}';
$string['countmessageread'] = 'قراءة الرسائل: {$a}';
$string['countmessageunread'] = 'الرسائل غير المقروءة: {$a}';
$string['counttags'] = 'العلامات الفريدة: {$a}';
$string['deleteandreporttoakismet'] = 'حذف المستخدم وحفظ المحتوى لتقرير akismet';
$string['deletebutton'] = 'حذف مرسلة الرسائل غير المرغوب';
$string['eventspammerdeleted'] = 'حذف مرر الرسائل غير المطرقة';
$string['invalidcharspercentage'] = 'النسبة المئوية للأحرف غير الصالحة المسموح بها';
$string['invalidcharspercentagedesc'] = 'إذا كانت المشاركة تحتوي على نسبة أعلى من الأحرف غير الصالحة (على سبيل المثال الأحرف الكورية في دورة اللغة الإسبانية) سيتم حظرها.';
$string['messageblocked'] = 'تم حظر مشاركة المنتدى الخاص بك ، حيث أن نظام منع الرسائل غير المرغوب فيها قد وضع علامة على أنها تحتوي على البريد المزعج. إذا لم يكن هذا هو الحال ، يرجى البريد الإلكتروني helen@moodle.org ، نسخ ولصق مشاركتك في البريد الإلكتروني.';
$string['messageblockedtitle'] = 'تم الكشف عن الرسائل غير المرغوب فيها المحتملة!';
$string['messageprovider:spamreport'] = 'تقرير البريد المزعج';
$string['notrecentlyaccessed'] = 'إحذر! تاريخ الوصول الأول لهذا الحساب هو أكثر من شهر واحد. تأكد من مضاعفة أنه هو حقا البريد المزعج.';
$string['pluginname'] = 'حذف الرسائل غير المرغوب';
$string['postthrottlecount'] = 'الحد الأقصى للوظيفة';
$string['postthrottlecountdesc'] = 'عدد المشاركات التي يسمح للمستخدمين الجدد بإنشائها في مدة تكوين قبل أن يتم حظرها.';
$string['postthrottleduration'] = 'مدة الحد الأقصى للوظيفة';
$string['postthrottledurationdesc'] = 'المدة التي للبحث عن المشاركات عند حظر.';
$string['reportasspam'] = 'الإبلاغ عن الرسائل غير المرغوب فيها';
$string['reportcontentasspam'] = 'الإبلاغ عن المحتوى كرسائل غير مرغوب فيها';
$string['spam_deletion:addinstance'] = 'إضافة حذف كتلة مرسلة البريد المزعج';
$string['spam_deletion:spamdelete'] = 'حذف البريد المزعج';
$string['spam_deletion:viewspamreport'] = 'عرض تقارير البريد المزعج';
$string['spamdescription'] = 'الرسائل غير المرغوب فيها - حذف البريد المزعج وحجب الحساب {$a}';
$string['spamreportmessage'] = '{$a->spammer} قد يكون البريد المزعج. عرض تقارير البريد المزعج على {$a->url}';
$string['spamreportmessagetitle'] = '{$a->spammer} قد يكون البريد المزعج.';
$string['spamreports'] = 'تقارير البريد المزعج: {$a}';
$string['thanksspamrecorded'] = 'شكرا ، تم تسجيل تقرير البريد المزعج الخاص بك.';
$string['totalcount'] = 'مجموع السجلات';
$string['unknowncomponent'] = 'مكون تعليق غير معتمد: {$a}';
