---
description: "أسباب أخطاء بناء Docara وطرق إصلاحها عند قراءة مسارات المشروع وإعداداته، وإعادة بناء صفحة واحدة، وكتابة ملفات الموقع واستبدال مجلد الإخراج."
tags: [أخطاء, بناء, build, صفحة, مسار, مجلد-البناء]
---

# أخطاء البناء

تظهر هذه الأخطاء عندما يقرأ Docara ملفات المشروع ويكتب ناتج البناء، سواء عند تشغيل `build` أو `serve` أو إعادة بناء صفحة واحدة باستخدام `build --page`. لأخطاء محتوى الصفحات، راجع [أخطاء الصفحات وMarkdown](/ar/reference/errors/content/).

## جذر المشروع والمسارات

جذر المشروع هو المجلد الذي يحتوي على `docara.json`. اكتب المسارات في الإعدادات نسبةً إلى هذا المجلد.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `ROOT_NOT_FOUND`, `PORTABLE_ROOT_INVALID` | مجلد المشروع مفقود أو يتعذّر قراءته. شغّل الأمر من المجلد الذي يحتوي على `docara.json` أو حدّد مساره. |
| `ROOT_PATH_INVALID` | مسار المشروع فارغ أو يحتوي على `..`. حدّد مسار مجلد المشروع دون الرجوع إلى المجلد الأعلى. |
| `ABSOLUTE_PATH_FORBIDDEN` | تحتوي الإعدادات على مسار مطلق مثل `/Users/…/content`. استخدم مسارًا نسبيًا من جذر المشروع، مثل `content/ar`. |
| `RELATIVE_PATH_INVALID` | المسار فارغ أو يحتوي على شرطة مائلة عكسية `\`. اكتب المسار باستخدام `/`، مثل `content/ar`. |
| `PORTABLE_FILE_READ_FAILED` | تتعذّر قراءة ملف الصفحة. تأكد من وجوده ومن توفّر إذن قراءته. |

## مستويات الإعداد

يجمع Docara الإعدادات من `docara.json` و`section.json` و`<page>.page.json`. يشرح [ترتيب الوراثة](/ar/settings/levels-and-inheritance/#ترتيب-الوراثة) كيفية إعادة ضبط مجموعة من الإعدادات.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `CONFIGURATION_ROOT_INVALID` | ملف الإعدادات مصفوفة أو سلسلة نصية أو قيمة أخرى بدل كائن JSON. ضع الإعدادات داخل كائن يبدأ بـ `{` وينتهي بـ `}`. |
| `RESET_DIRECTIVE_INVALID` | قيمة `$reset` ليست `true`، أو توجد مفاتيح إضافية مع `$value`. استخدم `{"$reset": true}` أو `{"$reset": true, "$value": {…}}` دون مفاتيح أخرى. |

## إعادة بناء صفحة واحدة

يعيد الأمر `docara build --page /ar/start/component-model/` بناء صفحة واحدة في نسخة مكتملة من الموقع. إذا تقادمت النسخة أو طرأ تغيير يؤثر في صفحات أخرى، يتوقف الأمر كي تظل صفحات الموقع متّسقة.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `PORTABLE_PAGE_SELECTOR_INVALID` | صيغة مسار الصفحة لا تطابق عنوانها العام. استخدم مسارًا يبدأ وينتهي بـ `/` مثل `/ar/components/inline/badge/`. |
| `PORTABLE_PAGE_NOT_FOUND` | لا يضم آخر بناء كامل صفحة بهذا العنوان. ربما أُضيفت الصفحة أو تغيّر اسمها منذ ذلك الحين. أعد بناء الموقع كاملًا. |
| `PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED` | تخصّ النسخة المبنية بيئة أخرى. نفّذ بناءً كاملًا للبيئة المطلوبة قبل إعادة بناء صفحات منفردة. |
| `PORTABLE_INCREMENTAL_ENGINE_CHANGED` | تغيّر إصدار Docara أو إحدى تبعياته منذ آخر بناء كامل. أعد بناء الموقع كاملًا. |
| `PORTABLE_INCREMENTAL_THEME_CHANGED` | تغيّرت سمة الموقع منذ آخر بناء كامل. أعد بناء الموقع كاملًا. |
| `PORTABLE_INCREMENTAL_EXAMPLE_CHANGED` | تغيّر مثال مشترك في `examples/` وقد تستخدمه صفحات أخرى. أعد بناء الموقع كاملًا. |
| `PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE`, `PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID` | بيانات الصفحات في البناء الحالي ناقصة، أو تغيّر عنوان الصفحة منذ إنشائه. أعد بناء الموقع كاملًا. |
| `PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID`, `PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID`, `PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID`, `PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID`, `PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID`, `PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID`, `PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID` | بيانات مشتركة مفقودة أو تالفة، مثل دليل المكوّنات أو الروابط الواردة أو بيانات البحث أو الأمثلة. يحدث هذا عادةً بعد بناء انقطع أو استخدم إصدارًا قديمًا. أعد بناء الموقع كاملًا. |
| `PORTABLE_INCREMENTAL_BASE_COPY_FAILED` | تعذّر نسخ البناء الحالي إلى مجلد مؤقت. افحص مساحة القرص وأذونات مجلد البناء ثم أعد المحاولة. |

## ملفات الإخراج وعناوينها

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `PORTABLE_ASSET_OUTPUT_COLLISION` | يُكتب ملف من المحتوى في عنوان محجوز لملف داخلي في Docara أو لصفحة، مثل مسار داخل `_docara/`. أعد تسمية الملف أو انقله إلى `assets/`. |
| `PORTABLE_ASSET_SOURCE_COLLISION` | يستهدف ملف تشير إليه الصفحة من مجلد `assets/` في الجذر وملف آخر من مجلد اللغة عنوان الإخراج نفسه مع اختلاف محتواهما. غيّر اسم أحدهما. |
| `PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE` | الملف الذي تشير إليه الصفحة في `/assets/` مفقود أو رابط رمزي أو صلب. ضع ملفًا عاديًا في `assets/` ثم أعد البناء. |
| `PORTABLE_BUILD_LOCALE_MISMATCH` | تقع الصفحة في مجلد لغة مختلفة عن لغة البناء. تحقق من `content_root` لكل لغة في `docara.json` وضع الصفحة في مجلد لغتها. |

## كتابة مجلد البناء واستبداله

يبني Docara الموقع في مجلد مؤقت ويستبدل الناتج السابق بعد اكتمال البناء الجديد. إذا تعذّر الاستبدال، يحاول استعادة البناء السابق في مكانه.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `DESTINATION_OUTSIDE_SITE_FORBIDDEN` | مجلد البناء خارج المشروع، أو اسمه لا يطابق `build` أو `build_*`. استخدم مجلدًا مثل `build_<environment>` داخل المشروع. |
| `DESTINATION_SYMLINK_FORBIDDEN` | مجلد البناء رابط رمزي. استبدل به مجلدًا عاديًا. للنشر في مكان آخر، انسخ البناء المكتمل إلى الوجهة المطلوبة. |
| `DESTINATION_INPUT_OVERLAP_FORBIDDEN` | يتطابق مجلد البناء مع مجلد مصدر أو يقع داخله، مثل `content/`. اختر مجلدًا منفصلًا باسم `build_<environment>`. |
| `DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN` | مجلد البناء أو مجلد إيصالاته رابط رمزي. استخدم مجلدًا عاديًا وانسخ الناتج المكتمل عند النشر في مكان آخر. |
| `DESTINATION_ROLLBACK_PREPARE_FAILED`, `DESTINATION_PROMOTION_FAILED` | تعذّر استبدال البناء القديم بالجديد، واستُعيد البناء القديم. تحقّق من أذونات المجلد وأغلق البرامج التي تُبقي ملفاته مفتوحة، ثم أعد المحاولة. |
| `DESTINATION_PROMOTION_AND_RESTORE_FAILED` | تعذّر وضع البناء الجديد في مكانه واستعادة البناء السابق أيضًا. أعد بناء الموقع كاملًا قبل نشر أي ملف من مجلد الإخراج. |
| `DESTINATION_ROLLBACK_CLEANUP_FAILED` | اكتمل البناء لكن تعذّر حذف النسخة المؤقتة من البناء السابق. احذف مجلد النسخة الاحتياطية المجاور لمجلد البناء يدويًا؛ يكون اسمه `<build-dir>.docara-rollback` أو `<build-dir>.docara.rollback`، حيث يشير `<build-dir>` إلى اسم مجلد البناء. |
| `DESTINATION_CANDIDATE_INVALID` | اختفى المجلد المؤقت للبناء الجديد أو فُقدت إيصالاته. أعد البناء وتجنّب تشغيل عمليتي بناء للمشروع نفسه في وقت واحد. |
| `PORTABLE_BUILD_IN_PROGRESS` | هناك عملية بناء أخرى تكتب في مجلد الإخراج نفسه، مثل تشغيل `serve` و`build` معًا. تتوقف العملية الثانية فورًا دون تغيير الملفات. انتظر اكتمال الأولى ثم أعد تشغيل الثانية. اترك ملف `<build-dir>.docara-lock` المجاور لمجلد البناء في مكانه. |
| `PORTABLE_BUILD_LOCK_FAILED` | تعذّر فتح ملف `<build-dir>.docara-lock` الذي يشير إلى أن البناء جارٍ. تحقّق من إذن الكتابة في مجلد المشروع ثم أعد المحاولة. |
| `BUILD_PURPOSE_UNSUPPORTED` | يفحص `verify-static` نسخة أُعدّت لغرض آخر، مثل المعاينة باستخدام `serve`. نفّذ `docara build production` ثم افحص ناتج هذا البناء. |
| `PORTABLE_DIAGNOSTIC_WRITE_FAILED`, `PORTABLE_PERFORMANCE_RECEIPT_WRITE_FAILED` | تعذّرت كتابة تقرير البناء. تحقّق من مساحة القرص وأذونات الكتابة ثم أعد المحاولة. |
| `PORTABLE_PERFORMANCE_HTML_INVALID`, `PORTABLE_PERFORMANCE_PAGE_INVALID`, `PORTABLE_PERFORMANCE_PAGE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_OUTSIDE_BASE`, `PORTABLE_PERFORMANCE_RESOURCE_TRAVERSAL`, `PORTABLE_PERFORMANCE_RESOURCE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_URL_INVALID`, `PORTABLE_VENDOR_SELECTION_INPUT_INVALID` | تعذّر على تقرير حجم الصفحات تحليل صفحة مبنية أو أحد ملفاتها المرتبطة. ربما فُقد الملف أو أصبح رابطًا أو أصبح مساره خارج `base_url`. راجع `base_url` في `docara.json` وروابط الملفات في قوالب المشروع ثم أعد بناء الموقع كاملًا. |

## مواضيع ذات صلة

- [رموز الأخطاء](/ar/reference/errors/)
- [أوامر سطر الأوامر](/ar/reference/cli/)
- [إعدادات الموقع والقسم والصفحة](/ar/settings/levels-and-inheritance/)
