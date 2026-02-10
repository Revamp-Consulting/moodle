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

$string['adminmetadata'] = 'تكوين المصنفات';
$string['apparence'] = 'أبرانس';
$string['category'] = 'الفئة';
$string['changetypeadvice'] = 'أنت على وشك أن thange بنية البيانات الداخلية لهذا العنصر. لا يمكن الحفاظ على المحتوى القديم. أستمر ؟';
$string['classification'] = 'تصنيف';
$string['classificationconstrainttable'] = 'جدول القيود';
$string['classificationconstrainttable_help'] = 'هذا الجدول قادر على تعيين أزواج القيمة التي تبونه غير متوافقة.';
$string['classificationmodel'] = 'نموذج التصنيف';
$string['classificationtypetable'] = 'جدول أبعاد التصنيف والمرشحات';
$string['classificationtypetable_help'] = 'يوفر هذا الجدول مجالات التصنيف. النطاق يحتوي على مجموعة من القيم.';
$string['classificationvalues'] = 'القيم';
$string['classificationvaluetable'] = 'جدول قيم التصنيف';
$string['classificationvaluetable_help'] = 'يوفر هذا الجدول كافة القيم لكافة المصنفات المعرفة في جدول الكتابة.';
$string['classificationvaluetypekey'] = 'حقل نوع المصنف';
$string['classificationvaluetypekey_help'] = 'يجب أن يحدد هذا اسم عمود الجدول المستخدم لمفتاح ملكية النوع على القيم.';
$string['classifiers'] = 'المصنفات';
$string['classifierstypes'] = 'نوع المصنفات';
$string['cleararea'] = 'مسح منطقة الملف هذه';
$string['code'] = 'رموز';
$string['commands'] = 'الأوامر';
$string['configclassificationconstrainttable'] = 'جدول القيد';
$string['configclassificationconstrainttable_desc'] = 'يحمل هذا الجدول القيود بين الأنواع المختلفة المشاركة في classificaiton.';
$string['configclassificationtypetable'] = 'جدول لأنواع المصنفات';
$string['configclassificationtypetable_desc'] = 'يحتوي نوع المصنف على مجموعة من القيم في جدول القيمة.';
$string['configclassificationvaluetable'] = 'جدول قيم التصنيف';
$string['configclassificationvaluetable_desc'] = 'هذا هو الجدول حيث يمكن العثور على قيم البيانات الوصفية';
$string['configclassificationvaluetypekey'] = 'اكتب اسم المفتاح في جدول القيمة';
$string['configclassificationvaluetypekey_desc'] = 'هذا هو اسم الحقل الذي يعمل كمفتاح خارجي نوع البيانات لتأهيل القيمة';
$string['configcoursemetadatacoursekey'] = 'اسم مفتاح الدورة في الموثق البيانات الوصفية';
$string['configcoursemetadatacoursekey_desc'] = 'هذا هو اسم الحقل الذي يعمل كمفتاح خارجي بالطبع في جدول البيانات الوصفية. يجب أن يكون محتوى هذا الحقل معرّف دورة صالح.';
$string['configcoursemetadatatable'] = 'جدول ربط البيانات الوصفية';
$string['configcoursemetadatatable_desc'] = 'يربط هذا الجدول العلاقة بين سجل الدورة وأي بيانات تعريفية مُشار إليها بمعرف ab. يجب أن تكون البيانات الوصفية موجودة في جدول قيمة البيانات الوصفية التالي.';
$string['configcoursemetadatavaluekey'] = 'اسم مفتاح القيمة في الموثق البيانات الوصفية';
$string['configcoursemetadatavaluekey_desc'] = 'هذا هو اسم الملف الذي يعمل كمفتاح خارجي قيمة البيانات في جدول البيانات الوصفية.';
$string['configmetadatabinding'] = 'ربط مخطط البيانات الوصفية';
$string['configmetadatabinding_desc'] = '<p>يعتمد فهرس couse على القدرة على فهرسة الدورات مع بعض البيانات الوصفية والمصنفين. يستخدم نموذج فهرس الدورة 4 جداول لتحقيق هذه الميزة ، ويسمح بربط تلك الجداول من أي تنفيذ يحتاجه تكامل. يستخدم الربط الافتراضي وحدة Customlabel و جدول المصنف الوارد. ولكن قد يرتبط فهرس ocurse بأي نموذج آخر يحترم defs التالية:</p> <ul> <li>هناك جدول لتخزين قيم مجال البيانات الوصفية يتم كتابة قيم</li> <li>البيانات الوصفية. يوجد جدول لتخزين أنواع البيانات التعريفية التي تشير إليها القيم. </li> <li>يتم الجمع بين أنواع البيانات الوصفية باستخدام جدول قيد ، الذي يخبر مجموعات القيم الصالحة</li> <li>يوجد جدول يربط مسار إلى قيمة البيانات الوصفية (وضع العلامات)</li> </ul>';
$string['constraints'] = 'القيود';
$string['content'] = 'محتوى';
$string['coursefilter'] = 'مرشح الدورة';
$string['coursemetadatacoursekey'] = 'مفتاح وضع العلامات للدورة (بالطبع إلى ربط البيانات الوصفية)';
$string['coursemetadatacoursekey_help'] = 'يجب أن يحدد هذا اسم عمود في قاعدة البيانات التي تقوم بتعيين سجل إلى معرف الدورة.';
$string['coursemetadatatable'] = 'جدول تمييز البيانات الوصفية للدورة';
$string['coursemetadatatable_help'] = 'يوفر هذا الجدول مسار لربط البيانات الوصفية.';
$string['coursemetadatavaluekey'] = 'حقل علامات للقيم (البيانات الوصفية لربط القيمة)';
$string['coursemetadatavaluekey_help'] = 'يجب أن يحدد هذا اسم عمود في قاعدة البيانات التي تقوم بتعيين سجل إلى قيمة بيانات التعريف.';
$string['cssoverrides'] = 'تجاوزات CSS';
$string['cssoverridesdesc'] = 'إذا تم استخدام هذا الحقل ، فسيتم إلحاق قواعد التصميم المكتوبة هنا إلى ورقة الأنماط العالمية لتغيير مظهر customlabel. هذا يحتاج إلى ضبط السمة الخاصة بك لتحديد نقطة الإدراج. انظر README.txt.';
$string['customlabel:addinstance'] = 'يمكن إضافة مثيل';
$string['customlabel:fullaccess'] = 'الوصول الكامل إلى جميع الحقول';
$string['customlabel:managemetadata'] = 'إدارة البيانات الوصفية';
$string['customlabelplugins'] = 'الإضافات';
$string['customlabeltools'] = 'أدوات الكتلة للتسميات المخصصة';
$string['customlabeltypepluginname'] = 'اسم نوع التسمية المخصصة';
$string['disabledsubtypes'] = 'أنواع فرعية معطلة';
$string['disabledsubtypesdesc'] = 'سيتم تعطيل أي نوع فرعي مذكراً في هذا الحقل بشكل عام للموقع بأكمله.';
$string['doupdate'] = 'تحديث!!';
$string['down'] = 'سقط';
$string['editclass'] = 'تحديث فئة المصنف';
$string['editvalues'] = 'تحرير القيم';
$string['errorclassloading'] = 'خطأ في التحميل: فئة فارغة';
$string['errorfailedloading'] = 'فشل تحميل الفئة للتسمية المخصصة {$a}. الرجوع إلى customlabel “text”.';
$string['errorinsertvalue'] = 'تعذر إدراج قيمة جديدة';
$string['errorupdatevalue'] = 'تعذر تحديث قيمة جديدة';
$string['exclude'] = 'استبعاد';
$string['exportdata'] = 'تصدير البيانات إلى XML';
$string['familygeneric'] = 'عناصر عامة';
$string['familymeta'] = 'عناصر البيتا-البيداغوجي';
$string['familypedagogic'] = 'عناصر التربية';
$string['familyspecial'] = 'عناصر خاصة';
$string['familystructure'] = 'العناصر الهيكلية';
$string['filter'] = 'تصفية';
$string['hideshow'] = 'إخفاء/إظهار';
$string['include'] = 'تضمين';
$string['labelclass'] = 'نوع التسمية';
$string['labelclasses'] = 'فئات العناصر';
$string['labelupdater'] = '{$a} أداة التجديد';
$string['languages'] = 'لغة';
$string['lockedsample'] = 'عينة حقل مؤمن';
$string['managecustomlabeltypeplugins'] = 'إدارة الإضافات المخصصة';
$string['metadata'] = 'قيم البيانات الوصفية';
$string['metadataset'] = 'قيم التصنيف';
$string['missingfields'] = 'لم يتم تعريف الحقول الإلزامية';
$string['model'] = 'نموذج البيانات';
$string['modulename'] = 'عنصر الدورة';
$string['modulename_help'] = 'توفر لك عناصر الدورة وحدات تعليمية تم تصميمها وتصميمها لخدمة بعض الاحتياجات التربوية عالية المستوى. تحتوي عناصر الدورة على أنواع فرعية تعالج إجراءات التعلم الشائعة: العمل الذي يجب القيام به ، الذوبان ، انظر أيضًا (المرجع الاختياري) ، والأهداف المحلية ، والتذكير ، وبعض المساعدين الطبيعيين مثل التعليقات التوضيحية للدورة. يمكن للمسؤول دمج نماذج محددة مع قيمة تحريرية إضافية مثل استخدام البنك صورة مجهزة مسبقا, أو دورات وضع العلامات, تحتاج فقط إلى إدخال البيانات المناسبة في كل وحدة وتسجيل.';
$string['modulenameplural'] = 'عناصر الدورة';
$string['name'] = 'ملصق';
$string['noclassifiers'] = 'لا يوجد مصنف';
$string['nocontentforthislanguage'] = 'لا يوجد محتوى متاح لهذه اللغة<br/>';
$string['none'] = 'غير معرّف';
$string['notypes'] = 'لا يوجد نوع مصنف';
$string['novalues'] = 'لا توجد قيمة مسجلة';
$string['pluginadministration'] = 'إدارة عناصر الدورة';
$string['pluginname'] = 'عنصر الدورة';
$string['qualifiers'] = 'التصفيات';
$string['regenerate'] = 'إعادة إنشاء';
$string['regeneration'] = 'تجديد كتلة المحتوى';
$string['resourcetypecustomlabel'] = 'عنصر الدورة';
$string['roleaccesstoelements'] = 'الوصول لكل دور';
$string['sametypes'] = 'لا يمكنك تقييد مرتين من نفس النوع';
$string['settings'] = 'إعدادات';
$string['show'] = 'عرض';
$string['specifics'] = 'نوع معين';
$string['storage'] = 'طراز التخزين';
$string['templatenotfound'] = 'لم يتم العثور على القالب {$a}';
$string['text'] = 'نص';
$string['title'] = 'اسم العنصر';
$string['typecode'] = 'رموز';
$string['typecode_help'] = '<p>سيساعد ذلك على مطابقة البيانات مع النظام الخارجي عند استخراج البيانات باستخدام الاستعلامات المخصصة في كتل من النوع تقارير مخصصة أو لوحة التحكم. </p> <p>لاحظ أن بعض الرموز مرتبطة ضمنيًا ببعض الميزات الخاصة لفهرسة الدورة باستخدام النوع الفرعي لتصنيف الدورات. النوع الفرعي المصنف هو أداة تصنيف تساعد بعض المكونات الأخرى كمؤشر المقررات المحلية على تقديم فهرس مقرر متعدد الفئات يمكن البحث فيه. </p> <ul> <li>LEVEL0: استخدم هذا الرمز لتحديد بُعد المصنف الأول في مصنف الدورة. </li> <li>LEVEL1: استخدم هذا الرمز لتحديد بُعد مصنف ثانٍ في مصنف الدورة. </li> <li>LEVEL2: استخدم هذا الرمز لتحديد بُعد مصنف ثالث في مصنف الدورة. </li> <li>الأشخاص: استخدم هذا الرمز لتعريف مرشح الجمهور المستهدف. للنوع الفرعي WorkTodo :</li> </ul> </p></p><ul> <li>WORKEFFORT: تأهيل جهد التعلم</li> <li>نوع العمل: تأهيل طبيعة العمل</li> <li>WORKMODE: تأهيل المحيط الاجتماعي للمهمة</li> </ul>';
$string['typename'] = 'اسم';
$string['typetype'] = 'نوع';
$string['typetype_help'] = '<p>نوع النوع يمكن أن يكون:</p> <ul> <li>فئة: فئة تتفاعل مع تطبيقات كتالوج الدورات لبناء تصنيف المقررات متعدد المعايير. </li> </p> <li>A filter: علامة بسيطة يمكن لبعض الأنواع الفرعية لعنصر الدورة استخدام <li>مرشح الدورة: علامة يمكن استخدامها من قبل بعض تطبيقات كتالوج الدورات لفلترة نتائج البحث. </p> </ul>';
$string['up'] = 'فوق';
$string['updateall'] = 'تحديث كافة المثيلات';
$string['updatelabels'] = 'إعادة إنشاء مثيلات {$a}';
$string['updatescope'] = 'تحديث النطاق';
$string['usedas'] = 'استخدام كـ';
$string['usesafestorage'] = 'استخدام التخزين الآمن للمحتوى (base64)';
$string['value'] = 'قيمة';
