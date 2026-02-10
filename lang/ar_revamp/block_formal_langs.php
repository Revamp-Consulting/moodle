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

$string['addnewlanguage'] = 'إضافة لغة جديدة';
$string['affectedcourses'] = 'الدورات المتأثرة:';
$string['changevisibility'] = 'تغيير الرؤية في السياق الحالي';
$string['clanguagemulticharliteral'] = 'هناك عدة أحرف في الحرف الحرفي في {$a->line}: {$a->col}';
$string['clanguageunknownsymbol'] = 'هناك حرف غير معروف “{$a->symbol}” في {$a->line}:';
$string['clanguageunmatchedquote'] = 'هناك اقتباس لا مثيل له في {$a->line}: {$a->col}';
$string['clanguageunmatchedsquote'] = 'هناك اقتباس واحد لا مثيل له في {$a->line}: {$a->col}';
$string['defaultlangdescription'] = 'اللغة المحددة افتراضيا عند إنشاء {$a} جديد';
$string['defaultlanglabel'] = 'اللغة الافتراضية';
$string['deletelanguage'] = 'تحذف اللغة “{$a}”';
$string['editinglanguage'] = 'تحرير اللغة “{$a}”';
$string['editingnewlanguage'] = 'تحرير لغة جديدة';
$string['editlanguage'] = 'تحرير اللغة “{$a}”';
$string['editpermissionslink'] = 'تحرير الأذونات في السياق الحالي';
$string['editpermissionspagename'] = 'تحرير الأذونات';
$string['extraseparatormsg'] = 'قد يكون هناك فاصل إضافي داخل {$a->correct0}';
$string['formal_langs:addinstance'] = 'إضافة كتلة لغات رسمية جديدة إلى الوحدة الحالية';
$string['formal_langs:addlanguage'] = 'يمكن إضافة لغة رسمية جديدة';
$string['formal_langs:changelanguagevisibility'] = 'يمكن تغيير رؤية اللغة في النماذج';
$string['formal_langs:editalllanguages'] = 'يمكن تحرير جميع اللغات الرسمية المسجلة (باستثناء النظام)';
$string['formal_langs:editownlanguages'] = 'يمكن تحرير اللغات الرسمية التي تم إنشاؤها فقط';
$string['formallangsglobalsettings'] = 'إعدادات الموقع لكتلة اللغة الرسمية';
$string['formal_langs:viewlanguagelist'] = 'يمكن عرض قائمة اللغات الرسمية';
$string['formallangsvisibilitysettings'] = 'الإعدادات العامة لرؤية اللغة';
$string['inherited'] = '(موروثة)';
$string['inherited_course'] = 'دورة';
$string['inherited_site'] = 'موقع';
$string['lang_c_language'] = 'لغة البرمجة C';
$string['lang_c_language_help'] = 'لغة البرمجة C. المسح فقط.';
$string['lang_cpp_language'] = 'لغة البرمجة C + +';
$string['lang_cpp_language_help'] = 'لغة البرمجة C + +. المسح الضوئي فقط.';
$string['lang_cpp_parseable_language'] = 'لغة البرمجة C + +';
$string['lang_cpp_parseable_language_help'] = 'لغة البرمجة C + + مع دعم preprocessor الأساسي';
$string['lang_not_found'] = 'لم يتم العثور على اللغة';
$string['lang_printf_language'] = 'لغة تنسيق السلسلة (لغة C ، كما هو الحال في printf).';
$string['lang_printf_language_help'] = 'لغة تنسيق السلسلة (لغة C ، كما هو الحال في printf). المسح الضوئي فقط.';
$string['lang_simple_english'] = 'إنجليزي';
$string['lang_simple_english_help'] = 'اللغة الإنجليزية مع دعم للكلمات والأرقام وعلامات الترقيم.';
$string['language_editing_field_description'] = 'الوصف:';
$string['language_editing_field_lexemname'] = 'اسم الرمز المميز باللغة';
$string['language_editing_field_name'] = 'الاسم المتضمن للغة';
$string['language_editing_field_parserules'] = 'قواعد تحليل اللغة';
$string['language_editing_field_scanrules'] = 'القواعد المعجمية للغة';
$string['language_editing_field_uiname'] = 'الاسم المرئي';
$string['language_editing_field_version'] = 'الإصدار';
$string['language_editing_field_visible'] = 'مرئية في السياق العالمي للموقع';
$string['language_editing_submit_add'] = 'إضافة لغة وإرجاع';
$string['language_editing_submit_edit'] = 'تحرير اللغة وإرجاع';
$string['language_editing_submit_save_as_new'] = 'حفظ اللغة كجديدة';
$string['lexeme'] = 'ليكسيمي';
$string['lexical_error_message'] = 'لا يمكن مطابقة الإدخال {$a->symbol} بالقرب من {$a->line}:';
$string['maximumlexicalbacktrackingexecutuiontimesettingdescription'] = 'أقصى وقت للتنفيذ للتراجع العودية لتحليل الأخطاء المطبعية. يمكن أن يكون algortithm للتراجع العودية مضيعة للوقت للغاية ، لذلك يمكنك تقييده لتجنب المشاكل مع إجابات طويلة جدًا';
$string['maximumlexicalbacktrackingexecutuiontimesettingname'] = 'أقصى وقت للتنفيذ للتراجع العودية لتحليل الأخطاء المطبعية (بالثواني)';
$string['maximumvariationsoftypocorrectionsettingdescription'] = 'في بعض الأحيان ، عندما يقوم الطالب بالكثير من الأخطاء المطبعية في الإجابة ، يمكن للمكون الإضافي توليد الكثير من الاختلافات لإصلاحها ، مع أخذ الكثير من الوقت لتحليلها جميعًا. في مثل هذه الحالات ، يجب تقليل هذا الإعداد. لاحظ أن هذا يؤثر على كمية الأخطاء المطبعية التي تم العثور عليها. إذا قمت بتعيينه منخفضًا جدًا ، فقد يفشل في العثور على بعض الأخطاء المطبعية';
$string['maximumvariationsoftypocorrectionsettingname'] = 'أقصى قدر من الاختلافات من تصحيح الخطأ المطبعي في استجابة الطالب';
$string['missingseparatormsg'] = 'لا يوجد فاصل بين {$a->correct0} و {$a->correct1}';
$string['missingseparatornodescriptionmsg'] = 'هناك فاصل مفقود في {$a->compared}';
$string['part'] = 'جزء';
$string['pluginname'] = 'كتلة اللغات الرسمية';
$string['quote'] = '“{$a}”';
$string['quoteat'] = '“{$a->value}” بدءا من الموقع {$a->line}:';
$string['quoteatsingleline'] = '“{$a->value}” بدءا من الحرف {$a->column}';
$string['tokenseparatorpart'] = '{$a->correct0} و {$a->correct1}';
$string['typomsg'] = 'قد يكون هناك خطأ مطبعي في {$a->correct0}';
$string['visiblelangsdescription'] = 'يمكن للمستخدمين على موقعك استخدام هذه اللغات فقط ، وسيتم إخفاء لغات أخرى منها';
$string['visiblelangslabel'] = 'اللغات المرئية';
$string['word'] = 'كلمة';
