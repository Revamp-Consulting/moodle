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

$string['accessiblefilepicker'] = 'منتقي ملفات يمكن الوصول إليه';
$string['activaterep'] = 'المخازن النشطة';
$string['activerepository'] = 'موصلات المخزم المتوفرة';
$string['activitybackup'] = 'نسخ احتياط للنشاط';
$string['add'] = 'أضف';
$string['addfile'] = 'أضف.....';
$string['addfiletext'] = 'إضافة ملف';
$string['addplugin'] = 'أضف موصل للمخزن';
$string['allowexternallinks'] = 'اسمح بالوابط الخارجية';
$string['areacategoryintro'] = 'مقدمة الفتئة';
$string['areacourseintro'] = 'مقدمة المقرر الدراسي';
$string['areacourseoverviewfiles'] = 'صورة الدورة';
$string['areamainfile'] = 'الملف الرئيس';
$string['arearoot'] = 'نظام';
$string['areauserbackup'] = 'النسخ الاحتياطي الخاص بمستخدم';
$string['areauserdraft'] = 'مسودات';
$string['areauserpersonal'] = 'ملفاتي';
$string['areauserprofile'] = 'السيرة الذاتية';
$string['attachedfiles'] = 'أرقف ملف';
$string['attachment'] = 'مرفقات';
$string['author'] = 'كاتب';
$string['automatedbackup'] = 'النسخ الاحتياطي الآلي';
$string['back'] = 'ظهر';
$string['backtodraftfiles'] = 'العودة إلى مدير ملفات المسودة';
$string['cachecleared'] = 'تتم إزالة الملفات المخزنة مؤقتًا';
$string['cacheexpire'] = 'انتهاء صلاحية ذاكرة التخزين المؤقت';
$string['cannotaccessparentwin'] = 'عند استخدام HTTPS ، لا يتم تحديث المستودع تلقائيًا. بدلاً من ذلك ، تحتاج إلى العودة إلى منتقي الملفات وتحديد المستودع مرة أخرى.';
$string['cannotdelete'] = 'لم يتم حذف هذا الملف';
$string['cannotdownload'] = 'لم يتم تنزيل هذا الملف';
$string['cannotdownloaddir'] = 'لا يمكن تنزيل هذا المجلد';
$string['cannotinitplugin'] = 'فشل استدعاء plugin_init';
$string['choosealink'] = 'أختر رابط';
$string['chooselicense'] = 'أختر رخصة';
$string['cleancache'] = 'تنظيف ملفات ذاكرة التخزين المؤقت';
$string['close'] = 'أغلق';
$string['commonrepositorysettings'] = 'إعدادات المستودع الشائعة';
$string['configallowexternallinks'] = 'يتيح هذا الخيار لجميع المستخدمين اختيار ما إذا كان يتم نسخ الوسائط الخارجية إلى Moodle أم لا. إذا كان هذا خارج ، فسيتم دائمًا نسخ الوسائط إلى Moodle (عادةً ما يكون هذا أفضل لسلامة البيانات وأمنها بشكل عام). إذا كان هذا على ، فيمكن للمستخدمين اختيار كل مرة يضيفون فيها وسائط إلى نص.';
$string['configcacheexpire'] = 'مقدار الوقت الذي يتم فيه تخزين قوائم الملفات مؤقتًا محليًا (بالثواني) عند استعراض المستودعات الخارجية.';
$string['configgetfiletimeout'] = 'المهلة بالثواني لتنزيل ملف خارجي في Moodle.';
$string['configsaved'] = 'تم حفظ التكوين!';
$string['configsyncfiletimeout'] = 'المهلة بالثواني لمزامنة حجم الملف الخارجي.';
$string['configsyncimagetimeout'] = 'المهلة بالثواني لتنزيل ملف صورة من مستودع خارجي أثناء التزامن.';
$string['confirmdelete'] = 'هل تريد بالتأكيد حذف المستودع {$a} ؟ إذا اخترت “متابعة وتنزيل” ، سيتم تنزيل مراجع الملفات إلى محتويات خارجية إلى Moodle. هذا يمكن أن يستغرق وقتا طويلا لمعالجة.';
$string['confirmdeletefile'] = 'هل تريد بالتأكيد حذف هذا الملف ؟';
$string['confirmdeletefilewithhref'] = 'هل تريد بالتأكيد حذف هذا الملف ؟ هناك {$a} اسم مستعار/ملفات الاختصار التي تستخدم هذا الملف كمصدر لها. إذا قمت بالمتابعة ، فسيتم تحويل هذه الأسماء المستعارة إلى نسخ حقيقية.';
$string['confirmdeletefolder'] = 'هل تريد بالتأكيد حذف هذا المجلد ؟ سيتم حذف كافة الملفات والمجلدات الفرعية.';
$string['confirmremove'] = 'هل تريد بالتأكيد إزالة هذا المكون الإضافي للمستودع وخياراته <strong>وجميع مثيلاتها</strong> - {$a} ؟ إذا اخترت “متابعة وتنزيل” ، سيتم تنزيل مراجع الملفات إلى محتويات خارجية إلى Moodle. هذا يمكن أن يستغرق وقتا طويلا لمعالجة.';
$string['confirmrenamefile'] = 'هل تريد بالتأكيد إعادة تسمية/نقل هذا الملف ؟ هناك {$a} اسم مستعار/ملفات الاختصار التي تستخدم هذا الملف كمصدر لها. إذا قمت بالمتابعة ، فسيتم تحويل هذه الأسماء المستعارة إلى نسخ حقيقية.';
$string['confirmrenamefolder'] = 'هل تريد بالتأكيد نقل/إعادة تسمية هذا المجلد ؟ سيتم تحويل أي ملفات مستعارة أو مختصرة تشير إلى ملفات في هذا المجلد إلى نسخ حقيقية.';
$string['continueuninstall'] = 'استمر';
$string['continueuninstallanddownload'] = 'متابعة وتحميل';
$string['copying'] = 'نسخ';
$string['coursebackup'] = 'نسخ احتياطي لمقرر دراسي';
$string['create'] = 'أنشئ';
$string['createfolder'] = 'إنشاء مجلد';
$string['createfolderfail'] = 'لم يتم انشاء هذا المجلد';
$string['createfoldersuccess'] = 'إنشاء مجلد بنجاح';
$string['createinstance'] = 'إنشاء نسخة من المخزن';
$string['createrepository'] = 'إنشاء نسخة من المخزن';
$string['createxxinstance'] = 'إنشاء نسخة من "{$a}"';
$string['date'] = 'تاريخ';
$string['datecreated'] = 'تم إنشاؤه';
$string['deleted'] = 'حذف المخزن';
$string['deleterepository'] = 'حذف هذا المخزن';
$string['detailview'] = 'عرض التفاصيل';
$string['dimensions'] = 'الأبعاد';
$string['disabled'] = 'معطل';
$string['displayasdetails'] = 'عرض كتفاصيل ملف';
$string['displayasicons'] = 'عرض كأيقونات ملف';
$string['displayastree'] = 'عرض كشجرة ملف';
$string['displaydetails'] = 'عرض المجلد مع تفاصيل الملف';
$string['displayicons'] = 'عرض مجلد مع رموز الملف';
$string['displaytree'] = 'عرض المجلد كشجرة ملف';
$string['download'] = 'تنزيل';
$string['downloadallfiles'] = 'تحميل كافة الملفات';
$string['downloadfolder'] = 'تنزيل الكل';
$string['downloadsucc'] = 'تم تنزيل الملف بنجاح';
$string['draftareanofiles'] = 'لا يمكن تنزيلها بسبب عدم وجود ملفات مرفقة';
$string['editrepositoryinstance'] = 'تحرير نسخة المخزن';
$string['emptylist'] = 'قائمة فارغة';
$string['emptytype'] = 'لا يمكن إنشاء نوع المستودع: اسم النوع فارغ';
$string['enablecourseinstances'] = 'السماح للمستخدمين بإضافة مثيل مستودع إلى الدورة التدريبية';
$string['enableuserinstances'] = 'السماح للمستخدمين بإضافة مثيل مستودع إلى سياق المستخدم';
$string['enter'] = 'ادخل';
$string['entername'] = 'الرجاء إدخال اسم المجلد';
$string['enternewname'] = 'الرجاء إدخال اسم الملف الجديد';
$string['error'] = 'حدث خطأ غير معروف!';
$string['errordoublereference'] = 'غير قادر على الكتابة فوق الملف باستخدام اختصار/اسم مستعار لأن اختصارات هذا الملف موجودة بالفعل.';
$string['errornotyourfile'] = 'يمكنك فقط اختيار الملفات التي قمت بإضافتها.';
$string['errorpostmaxsize'] = 'الملف الذي حاولت تحميله كبير جدًا بحيث يتعذر على الخادم معالجته.';
$string['erroruniquename'] = 'يجب أن يكون اسم مثيل المستودع فريدًا';
$string['errorwhilecommunicatingwith'] = 'حدث خطأ أثناء الاتصال بالمستودع \'RPHT 1@testthistranslate.comRPHTQ @testthistranslatequote .com.';
$string['errorwhiledownload'] = 'حدث خطأ أثناء تنزيل الملف: {$a}';
$string['existingrepository'] = 'هذا المخزن موجود مسبقا';
$string['federatedsearch'] = 'بحث في الولايات المتحدة';
$string['fileexists'] = 'اسم الملف قيد الاستخدام بالفعل ، يرجى استخدام اسم آخر';
$string['fileexistsdialog_editor'] = 'تم بالفعل إرفاق ملف بهذا الاسم بالنص الذي تقوم بتحريره.';
$string['fileexistsdialog_filemanager'] = 'تم إرفاق ملف بهذا الاسم بالفعل';
$string['fileexistsdialogheader'] = 'لملف موجود';
$string['filename'] = 'اسم الملف';
$string['filenotnull'] = 'يجب عليك اختيار ملف لتحميله';
$string['filepicker'] = 'اختيار ملف';
$string['filesaved'] = 'لقد تم حفظ الملف';
$string['filesizenull'] = 'لا يمكن تحديد حجم الملف';
$string['folderexists'] = 'اسم المجلد قيد الاستخدام بالفعل ، يرجى استخدام اسم آخر';
$string['foldernotfound'] = 'لم يتم العثور على المجلد';
$string['folderrecurse'] = 'لا يمكن نقل المجلد إلى مجلد فرعي خاص it\'s';
$string['getfile'] = 'اختر هذا الملف';
$string['getfiletimeout'] = 'الحصول على مهلة الملف';
$string['help'] = 'مساعدة';
$string['iconview'] = 'معاينة الايقونات';
$string['imagesize'] = '{$a->width} × {$a->height} بكسل';
$string['instance'] = 'نسخة';
$string['instancedeleted'] = 'تم حذف المثيل';
$string['instances'] = 'مثيلات المستودع';
$string['instancesforcourses'] = '{$a} محكمة (محاكم) مشتركة على نطاق الدورة';
$string['instancesforsite'] = '{$a} مثال (مثيلات) مشتركة على نطاق الموقع';
$string['instancesforusers'] = '{$a} مثيل (مثيلات) المستخدم الخاصة';
$string['invalidfiletype'] = '{$a} نوع الملف لا يمكن قبوله.';
$string['invalidjson'] = 'سلسلة JSON غير صالحة';
$string['invalidparams'] = 'معلمات غير صالحة';
$string['invalidplugin'] = 'مستودع غير صالح {$a} البرنامج المساعد';
$string['invalidrepositoryid'] = 'معرف مستودع غير صحيح';
$string['isactive'] = 'نشط';
$string['keyword'] = 'كلمة مفتاحية';
$string['lastmodified'] = 'آخر تعديل';
$string['license'] = 'رخصة';
$string['linkexternal'] = 'الربط الخارجي';
$string['listview'] = 'معاينة كقائمة';
$string['loading'] = 'يتم التحميل';
$string['login'] = 'دخول';
$string['logintoaccount'] = 'تسجيل الدخول إلى حسابك {$a}';
$string['logout'] = 'خروج';
$string['lostsource'] = 'خطأ ، المصدر مفقود. {$a}';
$string['makefilecontrolledlink'] = 'إنشاء ارتباط التحكم بالوصول إلى الملف';
$string['makefileinternal'] = 'قم بعمل نسخة من الملف';
$string['makefilelink'] = 'رابط إلى الملف مباشرة';
$string['makefilereference'] = 'إنشاء اسم مستعار / اختصار للملف';
$string['manage'] = 'إدارة المخزن';
$string['manageinstances'] = 'إدارة المثيلات';
$string['manageurl'] = 'إدارة';
$string['manageuserrepository'] = 'أدر مخزن فردي';
$string['missingsourcekey'] = 'المفتاح المصدر مفقود. يجب توفير هذا المفتاح أيضاً لاسترداد الملف.';
$string['moving'] = 'متحرك';
$string['name'] = 'اسم';
$string['newfolder'] = 'مجلد جديد';
$string['newfoldername'] = 'اسم مجلد جديد';
$string['noenter'] = 'لم يتم إدخال اي شئ';
$string['nofilesattached'] = 'لم يتم ارفاق ملفات';
$string['nofilesavailable'] = 'لا توجد ملفات ';
$string['nomorefiles'] = 'لا يسمح بمزيد من المرفقات';
$string['nopathselected'] = 'لا يوجد مسار الوجهة حدد بعد (انقر نقرًا مزدوجًا فوق عقدة شجرة لتحديد)';
$string['nopermissiontoaccess'] = 'لا يوجد إذن للوصول إلى هذا المستودع.';
$string['norepositoriesavailable'] = 'عذرًا ، لا يمكن لأي من مستودعاتك الحالية إرجاع الملفات بالتنسيق المطلوب.';
$string['norepositoriesexternalavailable'] = 'عذرًا ، لا يمكن لأي من مستودعاتك الحالية إرجاع الملفات الخارجية.';
$string['noresult'] = 'لا يوجد نتائح للبحث';
$string['notyourinstances'] = 'لا يمكنك عرض/تحرير مثيلات المستودع لمستخدم آخر';
$string['off'] = 'مفعل ولكن مخفي';
$string['on'] = 'مفعل وظاهر';
$string['openpicker'] = 'اختر ملف';
$string['operation'] = 'عملية';
$string['original'] = 'أصلي';
$string['overwrite'] = 'الكتابة فوق';
$string['overwriteall'] = 'الكتابة فوق الكل';
$string['path'] = 'مسار';
$string['plugin'] = 'إضافات المخازن';
$string['pluginerror'] = 'أخطاء في المكون الإضافي للمستودع.';
$string['pluginname'] = 'اسم المكون الإضافي للمستودع';
$string['pluginnamehelp'] = 'إذا تركت هذا فارغًا ، فسيتم استخدام الاسم الافتراضي.';
$string['popup'] = 'انقر على زر “تسجيل الدخول” لتسجيل الدخول';
$string['popupblockeddownload'] = 'يتم حظر نافذة التنزيل ، يرجى السماح بالنافذة المنبثقة ، والمحاولة مرة أخرى.';
$string['preview'] = 'معاينة';
$string['privacy:metadata:repository'] = 'يقوم مكون المستودع بتخزين أنواع المستودع داخل النظام الفرعي الأساسي.';
$string['privacy:metadata:repository_instances'] = 'يقوم المكون الإضافي للمستودع بتخزين بيانات مثيلات مستودع المستخدم داخل النظام الفرعي الأساسي.';
$string['privacy:metadata:repository_instances:name'] = 'الاسم المخصص لمثيل المستودع.';
$string['privacy:metadata:repository_instances:password'] = 'كلمة المرور الاختيارية التي تم تكوينها لمثيل المستودع.';
$string['privacy:metadata:repository_instances:timecreated'] = 'تاريخ/وقت الإنشاء لمثيل المستودع.';
$string['privacy:metadata:repository_instances:timemodified'] = 'تاريخ/وقت تعديل مثيل المستودع.';
$string['privacy:metadata:repository_instances:typeid'] = 'نوع معرف مثيل المستودع.';
$string['privacy:metadata:repository_instances:userid'] = 'معرف المستخدم الذي يمتلك مثيل المستودع.';
$string['privacy:metadata:repository_instances:username'] = 'اسم المستخدم الاختياري الذي تم تكوينه لمثيل المستودع.';
$string['privatefilesof'] = '{$a} ملفاتي';
$string['readonlyinstance'] = 'لا يمكنك تحرير/حذف مثيل للقراءة فقط';
$string['referencesexist'] = 'هناك {$a} اسم مستعار/ملفات الاختصار التي تستخدم هذا الملف كمصدر لها';
$string['referenceslist'] = 'الأسماء المستعارة / الاختصارات';
$string['refresh'] = 'تنشيط';
$string['refreshnonjsfilepicker'] = 'يرجى إغلاق هذه النافذة وتحديث منتقي الملفات غير جافا سكريبت';
$string['removed'] = 'تم نقل المخزن';
$string['renameall'] = 'إعادة تسمية الكل';
$string['renameto'] = 'اعد التسمية إلى';
$string['repositories'] = 'مخازن';
$string['repository'] = 'مخزن';
$string['repositorycourse'] = 'مخازن المقررات الدارسية';
$string['repositoryerror'] = 'إرجاع المستودع البعيد الخطأ: {$a}';
$string['repositoryicon'] = 'رمز المستودع';
$string['save'] = 'حفظ';
$string['saveas'] = 'حفظ باسم';
$string['saved'] = 'تم الحفظ';
$string['saving'] = 'جاري الحفظ';
$string['search'] = 'بحث';
$string['searching'] = 'بحث في';
$string['searchrepo'] = 'مستودع البحث';
$string['sectionbackup'] = 'انسخ احتياطي لجزء';
$string['select'] = 'اختر';
$string['setmainfile'] = 'حدد الملف الرئيسي';
$string['setmainfile_help'] = 'إذا كان هناك ملفات متعددة في المجلد ، فإن الملف الرئيسي هو الملف الذي يظهر في صفحة العرض. قد يتم تضمين ملفات أخرى مثل الصور أو مقاطع الفيديو فيه. في filemanager يشار إلى الملف الرئيسي مع عنوان بالخط العريض.';
$string['settings'] = 'إعدادات';
$string['setupdefaultplugins'] = 'إعداد الإضافات الافتراضية للمستودع';
$string['siteinstances'] = 'مثيلات المستودعات للموقع';
$string['size'] = 'حجم';
$string['sourcekeymismatch'] = 'لا يتطابق عنوان URL المصدر مع المفتاح المصدر.';
$string['submit'] = 'سلم';
$string['sync'] = 'زامن/تزامن';
$string['syncfiletimeout'] = 'انتهاء مهلة ملف المزامنة';
$string['syncimagetimeout'] = 'مزامنة مهلة الصورة';
$string['thumbview'] = 'معاينة كايقونة';
$string['title'] = 'اختر ملف';
$string['type'] = 'نوع';
$string['typenotvisible'] = 'النوع غير مرئي';
$string['undisclosedreference'] = '(غير مكشوف عنه)';
$string['undisclosedsource'] = '(غير مكشوف عنه)';
$string['unknownoriginal'] = 'مجهول';
$string['unknownsource'] = 'مصدر غير معروف';
$string['unzipped'] = 'تم فك الملف المضغوط بنجاح';
$string['upload'] = 'حمل هذا الملف';
$string['uploading'] = 'يتم التحميل';
$string['uploadsucc'] = 'تم تحميل الملف بنجاح';
$string['uselatestfile'] = 'استخدام أحدث ملف';
$string['usenonjsfilemanager'] = 'فتح مدير الملفات في نافذة جديدة';
$string['usenonjsfilepicker'] = 'فتح منتقي الملفات في نافذة جديدة';
$string['usercontextrepositorydisabled'] = 'لا يمكنك تحرير هذا المستودع في سياق المستخدم';
$string['wrongcontext'] = 'لا يمكنك الوصول إلى هذا السياق';
$string['xhtmlerror'] = 'ربما كنت تستخدم رأس XHTML صارم. بعض مكونات YUI don\'t تعمل في هذا الوضع ؛ يرجى إيقاف تشغيله.';
$string['ziped'] = 'ضغط المجلد بنجاح';
