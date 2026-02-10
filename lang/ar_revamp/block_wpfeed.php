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

$string['block_wpfeed_api_url_title'] = 'طلب وردبريس ريست أبي ورل';
$string['block_wpfeed_api_version'] = 'إصدار واجهة برمجة تطبيقات وورد الخاص بك';
$string['block_wpfeed_api_version_desc'] = 'WP API <strong>الإصدار 1</strong> البرنامج المساعد URL مستودع: <a href="https://wordpress.org/plugins/json-rest-api/" target="_blank">https://wordpress.org/plugins/json-rest-api/</a> (<em>لإصدارات الفسفور الابيض 3.9 4.4.2</em>)<br />WP API <strong>الإصدار 2</strong> البرنامج المساعد URL مستودع: < a href =” https://wordpress.org/plugins/rest-api/ "target = "_blank" > https://wordpress.org/plugins/rest-api/</a> (<em>للإصدارات WP 4.4 +</em>)';
$string['block_wpfeed_clear_cache'] = 'إذا قمت بتحديث إعدادات الحظر ، لا تنسى';
$string['block_wpfeed_debug_title'] = 'معلومات التصحيح';
$string['block_wpfeed_default_title'] = 'وورد تغذية';
$string['block_wpfeed_empty_response'] = 'بيانات الاستجابة الفارغة';
$string['block_wpfeed_error_string'] = 'وصف الخطأ';
$string['block_wpfeed_no_posts'] = 'لا توجد مشاركات في استجابة API';
$string['block_wpfeed_request_title'] = 'طلب البيانات';
$string['block_wpfeed_response_title'] = 'بيانات الاستجابة';
$string['block_wpfeed_settings_cache_interval'] = 'الفاصل الزمني للتخزين المؤقت';
$string['block_wpfeed_settings_cache_interval_desc'] = 'WP API استجابة التخزين المؤقت في دقيقة القيمة هي <code>{$a- > min_cache_time}</code>، 0 = لا التخزين المؤقت';
$string['block_wpfeed_settings_categories'] = 'وورد المشاركات فئات د - ق';
$string['block_wpfeed_settings_categories_desc'] = 'يجب فصل عدة فئات بـ “،”. <code>0 = جميع الفئات</code>';
$string['block_wpfeed_settings_dev_mode'] = 'وضع المطور';
$string['block_wpfeed_settings_dev_mode_desc'] = 'بيانات متقدمة للمطورين ، يعمل فقط مع <code>وضع التطوير</code>';
$string['block_wpfeed_settings_excerpt_length'] = 'طول مقتطف المحتوى';
$string['block_wpfeed_settings_excerpt_length_desc'] = 'طول المحتوى لتقليم';
$string['block_wpfeed_settings_new_window'] = 'فتح الروابط/المشاركات في نافذة/علامة تبويب جديدة';
$string['block_wpfeed_settings_noindex'] = 'تمكين noindex';
$string['block_wpfeed_settings_noindex_desc'] = 'إضافة</code> <code>< noindex > علامة لجعل محتوى كتلة غير مرئية لمحركات البحث مثل جوجل. مفيدة في بعض الأحيان لكبار المسئولين الاقتصاديين.';
$string['block_wpfeed_settings_post_date'] = 'شكل تاريخ النشر';
$string['block_wpfeed_settings_post_date_desc'] = 'الإخراج وظيفة PHP تنسيق <code>تاريخ</code> وظيفة';
$string['block_wpfeed_settings_posts_limit'] = 'حد الوظائف';
$string['block_wpfeed_settings_posts_limit_desc'] = 'عدد الوظائف إلى النواتج';
$string['block_wpfeed_settings_post_type'] = 'وورد نوع آخر';
$string['block_wpfeed_settings_post_type_desc'] = 'نوع إبرة آخر من موقع وورد الخاص بك الافتراضي هو <code>{$و- > default_post_type}</code>';
$string['block_wpfeed_settings_session_store'] = 'تخزين استجابة في جلسة عمل المستخدم';
$string['block_wpfeed_settings_session_store_desc'] = 'يمكنك استخدام هذه الحالة لتخزين استجابة API المحفوظة للمستخدم الحالي. في كل مرة يقوم فيها المستخدم بزيارة موقع Moodle الخاص بك - يتم تخزين الاستجابة إلى كائن <code>$SESSION</code> مرة واحدة';
$string['block_wpfeed_settings_skin'] = 'جلد الإخراج';
$string['block_wpfeed_settings_thumbnail_link'] = 'المصغر هو رابط';
$string['block_wpfeed_settings_thumbnail_link_desc'] = 'جعل صورة مصغرة كرابط إلى آخر';
$string['block_wpfeed_settings_thumbnail_show'] = 'إظهار الصور المصغرة للمشاركات';
$string['block_wpfeed_settings_thumbnail_size'] = 'حجم الصورة المصغرة';
$string['block_wpfeed_settings_thumbnail_size_desc'] = 'معالج حجم المصغرات المستندة إلى وردبريس. يعمل إذا ظهرت المشاركات الصور المصغرة تمكين. الأحجام<br />الافتراضية المستندة إلى وردبريس:<br /><code>مصغرة<br /></code><code>متوسطة<br /></code><code>كبيرة<br /></code><code>صغيرة</code>';
$string['block_wpfeed_settings_thumbnail_width'] = 'عرض المصغر';
$string['block_wpfeed_settings_thumbnail_width_desc'] = 'صورة مصغرة عرض HTML (بكسل) السمة المحددة من قبل المشرف. <code>0 = السيارات</code>';
$string['block_wpfeed_settings_title'] = 'عنوان الحظر';
$string['block_wpfeed_settings_url_title'] = 'انتقل إلى إعدادات كتلة WPFeed';
$string['block_wpfeed_settings_wp_api_prefix'] = 'وورد ريست أبي أوري بادئة';
$string['block_wpfeed_settings_wp_api_prefix_desc'] = 'البادئة بعد عنوان URL للموقع للطلبات <strong>بدون خطوط مائلة</strong>. البادئة<br />الافتراضية لواجهة برمجة التطبيقات v1: <code>{$a- > default_api_prefix_v1}</code>البادئة<br />الافتراضية لواجهة برمجة التطبيقات v2: <code>{$a- > default_api_prefix_v2}<br /></code>طلب عنوان URL API في النتيجة سيكون مثل <code>http://yoursite.com/{$a->default_api_prefix_v1}</code>أو <code>http://yoursite.com/{$a->default_api_prefix_v2}</code >';
$string['block_wpfeed_settings_wp_url'] = 'وردبريس الموقع';
$string['block_wpfeed_settings_wp_url_desc'] = 'عنوان ورل موقع وورد الخاص بك <strong>دون مائلة</strong>. مثال: <em>http://mysite.com</em>';
$string['block_wpfeed_update_cache'] = 'تحديث ذاكرة التخزين المؤقت WPFeed';
$string['pluginname'] = 'وورد تغذية';
$string['wpfeed:addinstance'] = 'إضافة كتلة WPFeed جديدة';
$string['wpfeed:myaddinstance'] = 'إضافة كتلة HTML بسيطة جديدة إلى صفحة موودل بلدي';
