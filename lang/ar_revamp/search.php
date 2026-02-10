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

$string['advancedsearch'] = 'بحث متقدم';
$string['all'] = 'الكل';
$string['allareas'] = 'جميع المناطق';
$string['allcourses'] = 'جميع الدورات';
$string['allusers'] = 'جميع المستخدمين';
$string['author'] = 'الكاتب';
$string['authorname'] = 'اسم الكاتب';
$string['back'] = 'رجوع';
$string['beadmin'] = 'يجب أن تكون مستخدم مسؤول لتستخدم هذه الصفحة';
$string['checkdb'] = 'التحقق من قاعدة البيانات';
$string['checkdbadvice'] = 'التحقق من أي مشاكل في قاعدة البيانات';
$string['checkdir'] = 'التحقق من المجلد';
$string['checkdiradvice'] = 'التحقق من أن مجلد البيانات موجود ويمكن الكتابة فيه';
$string['commenton'] = 'تعليق على';
$string['confirm_delete'] = 'هل تريد بالتأكيد حذف الفهرس لـ {$a} ؟ حتى تتم فهرسة منطقة البحث ، لن يحصل المستخدمون على نتائج البحث من هذه المنطقة.';
$string['confirm_deleteall'] = 'هل تريد بالتأكيد حذف كافة المحتويات المفهرسة الآن ؟ حتى يتم فهرسة الموقع مرة أخرى ، لن يحصل المستخدمون على نتائج البحث.';
$string['confirm_indexall'] = 'هل تريد بالتأكيد تحديث المحتويات المفهرسة الآن ؟ إذا كان هناك قدر كبير من المحتوى يحتاج إلى فهرسة ، فقد يستغرق ذلك وقتًا طويلاً. بالنسبة للخوادم المباشرة ، يجب عليك عادة ترك الفهرسة إلى مهمة البحث \'Global indexing\' المجدولة.';
$string['confirm_reindexall'] = 'هل تريد بالتأكيد إعادة فهرسة جميع محتويات الموقع الآن ؟ إذا كان موقعك يحتوي على كمية كبيرة من المحتوى ، فسيستغرق ذلك وقتًا طويلاً ، وقد لا يحصل المستخدمون على نتائج بحث كاملة حتى يكتمل.';
$string['createanindex'] = 'إنشاء فهرس';
$string['createdon'] = 'تم إنشاؤه في';
$string['database'] = 'قاعدة البيانات';
$string['databasestate'] = 'حالة فهرسة قاعدة البيانات';
$string['datadirectory'] = 'مجلد البيانات';
$string['deleteindex'] = 'حذف الفهرس {$a}';
$string['deletionsinindex'] = 'المحذوفات في الفهرس';
$string['docmodifiedon'] = 'آخر تعديل على {$a}';
$string['doctype'] = 'نوع المستند';
$string['doctypenotsupported'] = 'نوع المستند المحدد غير معتمد بعد';
$string['documents'] = 'المستندات';
$string['documentsfor'] = 'المستندات لـ';
$string['documentsindatabase'] = 'المستندات في قاعدة البيانات';
$string['documentsinindex'] = 'المستندات في الفهرس';
$string['duration'] = 'المدة';
$string['emptydatabaseerror'] = 'جدول قاعدة البيانات غير موجود، أو لايحوي سجلات فهرس.';
$string['enginenotfound'] = 'لم يتم العثور على محرك {$a}.';
$string['enginenotinstalled'] = 'لم يتم تثبيت محرك {$a}.';
$string['enginenotselected'] = 'لم تقم بتحديد أي محرك بحث.';
$string['engineserverstatus'] = 'محرك البحث غير متوفر. الرجاء الاتصال بالمسؤول.';
$string['enteryoursearchquery'] = 'ادخل استفسار بحثك';
$string['errorareanotavailable'] = '{$a} منطقة البحث غير متوفرة.';
$string['error_indexing'] = 'حدث خطأ أثناء الفهرسة';
$string['errors'] = 'الأخطاء';
$string['everywhere'] = 'في كل مكان يمكنك الوصول إليه';
$string['filesinindexdirectory'] = 'الملفات في مجلد الفهرس';
$string['filterheader'] = 'تصفية';
$string['fromtime'] = 'تم التعديل بعد';
$string['globalsearch'] = 'بحث عالمي';
$string['globalsearchdisabled'] = 'البحث الشامل غير مفعل';
$string['gradualreindex'] = 'إعادة الفهرسة التدريجية {$a}';
$string['gradualreindex_confirm'] = 'هل تريد بالتأكيد إعادة فهرسة {$a} ؟ قد يستغرق هذا بعض الوقت ، على الرغم من أن البيانات الموجودة ستبقى متاحة خلال إعادة الفهرس.';
$string['gradualreindex_queued'] = 'وطُلب إعادة الفهرسة من أجل {$a->name} (سياقها {$a->count}). سيتم تنفيذ هذه الفهرسة من خلال مهمة “فهرسة البحث العالمية” المقررة.';
$string['incourse'] = 'في الدورة {$a}';
$string['index'] = 'دليل';
$string['indexwhendisabledfullnotice'] = 'الفهرسة غير مسموح بها حالياً عند تعطيل البحث. لتمكين ذلك ، يرجى الاطلاع على إعداد <a href="{$a->url}">searchindexعند تعطيل</a> .';
$string['indexwhendisabledshortnotice'] = 'الفهرسة غير متوفرة.';
$string['invalidindexerror'] = 'مجلد الفهرس يحوي فهرس غير صالح، أو لا يحوي فهرس على الإطلاق.';
$string['ittook'] = 'لقد استغرق';
$string['matchingfile'] = 'مطابقة من الملف <span class="filename">{$a}</span>';
$string['matchingfiles'] = 'مطابقة من الملفات:';
$string['next'] = 'التالي';
$string['noindexmessage'] = 'من فضلك يامدير: يبدو انه لا يوجد فهرس بحث';
$string['noresults'] = 'لا توجد نتائج';
$string['normalsearch'] = 'بحث عادي';
$string['notitle'] = 'لا عنوان';
$string['openedon'] = 'تم فتحه في';
$string['optimize'] = 'تحسين';
$string['order'] = 'ترتيب النتائج';
$string['order_location'] = 'إعطاء الأولوية للنتائج المتعلقة {$a}';
$string['order_relevance'] = 'أهم النتائج ذات الصلة أولاً';
$string['priority'] = 'أولوية';
$string['priority_normal'] = 'طبيعي';
$string['priority_reindexing'] = 'إعادة الفهرسة';
$string['privacy:metadata'] = 'لا يقوم النظام الفرعي للبحث بتخزين أي بيانات شخصية.';
$string['progress'] = 'تقدم';
$string['queryerror'] = 'تعذر تحليل الاستعلام الذي قدمته بواسطة محرك البحث: {$a}';
$string['queueheading'] = 'قائمة انتظار فهرسة إضافية (عناصر {$a})';
$string['resultsreturnedfor'] = 'هذه النتائج عادة لـ';
$string['runindexer'] = 'إجراء الفهرسة (فعلياً)';
$string['runindexertest'] = 'إجراء اختبار الفهرسة';
$string['schemanotupdated'] = 'مخطط البحث قديم.';
$string['schemaversionunknown'] = 'محرك البحث لا يعرف عن إصدار المخطط الحالي.';
$string['score'] = 'نتيجة';
$string['search'] = 'بحث';
$string['searcharea'] = 'منطقة البحث';
$string['searching'] = 'البحث في';
$string['search:message_received'] = 'الرسائل - المستلمة';
$string['search:message_sent'] = 'الرسائل - المرسلة';
$string['search:mycourse'] = 'دوراتي';
$string['searchnotpermitted'] = 'لا يسمح لك بالبحث';
$string['search:section'] = 'أقسام الدورة';
$string['searchsetupdescription'] = 'تساعدك الخطوات التالية على إعداد البحث العالمي Moodle.';
$string['search:user'] = 'المستخدمين';
$string['searchwithin'] = 'البحث داخل';
$string['seconds'] = 'ثواني';
$string['solutions'] = 'حلول';
$string['statistics'] = 'إحصائيات';
$string['step'] = 'خطوة';
$string['thesewordshelpimproverank'] = 'هذه الكلمات ستساعد في تحسين المرتبة';
$string['thesewordsmustappear'] = 'يجب أن تظهر هذه الكلمات';
$string['thesewordsmustnotappear'] = 'يجب ألا تظهر هذه الكلمات';
$string['title'] = 'العنوان';
$string['tofetchtheseresults'] = 'لجلب هذه النتائج';
$string['totalsize'] = 'الحجم الكلي';
$string['totime'] = 'تم التعديل من قبل';
$string['type'] = 'النوع';
$string['uncompleteindexingerror'] = 'لم يتم إجراء الفهرسة بنجاح، الرجاء إعادتها من جديد.';
$string['versiontoolow'] = 'عذراً، البحث الشامل يحتاج إلى النسخة 5.0.0 من PHP أو أحدث';
$string['viewresultincontext'] = 'عرض هذه النتيجة في السياق';
$string['wordsintitle'] = 'الكلمات في العنوان';
