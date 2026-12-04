# استكشاف الأخطاء وإصلاحها

اختر المشكلة التي تطابق ما تراه، ثم صحّح ملف Markdown أو JSON المصدري وأعد بناء الموقع. تجنّب تعديل الملفات داخل `build_local` أو `build_production` لأن البناء التالي سيستبدلها.

إذا طبع أمر أو عملية بناء رمزًا بين قوسين مربعين، مثل `[FRONT_MATTER_KEY_UNKNOWN]`، فابحث عنه في [مرجع رموز الأخطاء](/ar/reference/errors/) لمعرفة السبب وطريقة الإصلاح.

## لا يعثر Composer على الإصدار 3.x

تعني الرسالة `Root composer.json requires simai/docara ^3.0, found simai/docara[... v2.18.2] but it does not match the constraint` أن Composer يرى إصدارات السلسلة 2.x فقط. تتوفر سلسلة Docara 3.x على Packagist. السبب المعتاد هو أن بيانات Composer المخزّنة مؤقتًا قديمة، أو أن إدخالًا في `repositories` داخل `composer.json` يشير إلى المستودع السابق. احذف الإدخال القديم إن وجد، ثم امسح الذاكرة المؤقتة وأعد التثبيت:

```bash
composer clear-cache
composer require simai/docara:^3.0
```

## يطلب Composer إضافة PHP

تعني رسالة مثل `simai/docara requires ext-intl * -> it is missing from your system` أن إضافة مطلوبة غير متاحة في نسخة PHP المستخدمة. يعتمد Docara على `ctype` و`dom` و`intl` و`json` و`libxml` و`mbstring`. اعرف إصدار PHP بالأمر `php -v`، وثبّت الإضافة لذلك الإصدار، ثم تأكد من ظهورها في ناتج `php -m`.

## يرفض init إنشاء المشروع

تشير رسالة `Initialization requires an empty target directory` إلى أن المجلد المستهدف يحتوي على ملفات أخرى. يقبل `init` مجلدًا فارغًا، أو مجلدًا يحتوي فقط على `composer.json` و`composer.lock` و`vendor/` بعد تشغيل `composer require`. ويقبل أيضًا `.git/` و`.gitignore` و`.gitattributes` و`.DS_Store`. أنشئ المشروع في مجلد جديد أو انقل الملفات الأخرى.

تعني رسالة `Detected an existing Docara project` أن المشروع موجود بالفعل. استخدم `docara update` لتحديث ملفات المشروع المساعدة، أو `docara upgrade` للانتقال إلى إصدار جديد من Docara. راجع [تحديث Docara](/ar/build/update/).

## يتعذر على أداة البناء العثور على Node.js

يعني الرمز `COMPOSITION_RECIPE_RUNTIME_REQUIRED` أن الأمر `node` غير متاح. تنفّذ أداة البناء شيفرة تركيب الصفحات الخاصة بـ SIMAI Framework باستخدام Node.js 20 أو أحدث. ثبّت Node.js أو حدّد مساره:

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

تحتاج إلى Node.js على جهاز البناء فقط. يعمل الموقع المبني من دونه.

## يتوقف البناء عند التحقق من JSON

ابحث في رسالة الخطأ عن اسم الملف ومؤشر JSON Pointer والرمز `SCHEMA_VALIDATION_FAILED`.

1. افحص الفواصل وعلامات الاقتباس ونوع القيمة.
2. قارن الحقل بما ورد في [مرجع المخططات](/ar/reference/schemas/).
3. احذف الحقول غير المعروفة بدل الاحتفاظ بها لاستخدام مستقبلي.
4. أعد تشغيل `php vendor/bin/docara build local`.

إذا غيّرت إعدادات قسم، فافحص أقرب ملف `section.json`. وإذا غيّرت إعدادات صفحة، فافحص ملف `<page>.page.json` المجاور لها.

يعني الرمز `SECTION_DESCRIPTOR_LEGACY_NAME` أن Docara وجد ملفًا بالاسم القديم `_section.json`. أعد تسمية الملف المذكور في الرسالة إلى `section.json` واحتفظ بنسخة واحدة بهذا الاسم. راجع [رموز الأخطاء العامة](/ar/reference/errors/) لبقية أخطاء التحقق من الملفات.

## تظهر الصفحة بلا تنسيق

شغّل خادم معاينة عبر HTTP. فتح ملف HTML مباشرةً باستخدام `file://` لا يوفّر بيئة العرض المطلوبة.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

افتح تبويب الشبكة (Network) في أدوات المطوّر. تحقق من تحميل ملفات CSS وJavaScript لنواة الإطار من المراجعة المثبّتة، وكذلك الملفات المحلية في `_docara/framework`. عند ضبط جذر المستندات في ServBay أو خادم آخر، وجّهه إلى `build_local` أو `build_production` بحسب النسخة التي تعاينها. أما مجلد مصدر المشروع فلا يحتوي على الموقع المبني.

## ما زالت المعاينة تعرض النسخة القديمة

يعرض الخيار `--no-build` ناتج البناء الموجود مسبقًا. أوقف المعاينة بالضغط على `Ctrl+C` ثم شغّل `serve` بدون هذا الخيار:

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

إذا طلب Docara تأكيد إفراغ مجلد الإخراج ورفضت، فلن يبدأ المعاينة. يمنع ذلك عرض نسخة قديمة من دون تنبيه.

## يعيد مسار متداخل أو مسار مكوّن الخطأ 404

استخدم `docara serve` للمعاينة المحلية. يدعم الموجّه المدمج للقراءة فقط المسارات المقروءة مثل `/components/blocks/alert/` وكذلك المعرّفات التي تحتوي على نقطة.

على الخادم الخارجي، اضبط الخادم ليقدّم `index.html` عند طلب مجلد. تجنّب إعادة كتابة المسارات إلى PHP أو توجيه الطلبات إلى ملفات Markdown المصدرية.

## يرفض Docara المكوّن

ابحث عن المعرّف المطابق في [مرجع المكوّنات](/ar/components/):

- تعرض المدخلة الموسومة بالحالة `supported` طريقة استدعاء صالحة ومثالًا حيًا.
- إذا تعذّر استخدام المكوّن، توضّح المدخلة السبب والبديل الآمن والشرط المطلوب لإتاحته.
- احذف أي خاصية غير معروفة.
- يعني `FRAMEWORK_PROP_MANAGED` أن Docara يحسب قيمة الحقل.
- عند ظهور `FRAMEWORK_COMPONENT_UNSUPPORTED`، لا تحاول تجاوز الخطأ بإنشاء عنصر مخصّص مشابه.

يسرد [مرجع أخطاء المكوّنات وخصائصها](/ar/reference/errors/content/) الرموز الخاصة بالمكوّنات ومعاملاتها. ارجع إلى الصفحة المولّدة للمكوّن المدعوم لمعرفة صيغة استخدامه الدقيقة؛ فقد تعرض المسارات القديمة المكتوبة يدويًا صيغة سابقة.

## لا تظهر الصفحة في نتائج البحث

تحقق من القيم النهائية بعد تطبيق الإعدادات الموروثة:

```json
{
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

أعد بناء الموقع بعد تعديل الإعدادات. يتيح `search.enabled` واجهة البحث، بينما تستبعد القيمة `search.indexed: false` الصفحة المعنيّة من الفهرس.

## يبلغ verify-static عن رابط معطّل

صحّح الرابط في ملف Markdown المصدري ثم أعد بناء نسخة النشر:

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

استخدم المسار النهائي مثل `/section/page/` في المحتوى. المسار `page.md` يشير إلى الملف المصدري. إذا تضمّن الرابط `#fragment`، فافحص قيمة `id` الفعلية للعنوان في الصفحة المبنية. يشرح [مرجع التحقق من البناء](/ar/reference/errors/verify-static/) معنى كل علامة تبدأ بـ `@...` في التقرير.

## تختلط ألوان المظهر الفاتح والداكن

احذف أي أصناف أضفتها يدويًا مثل `theme-light` أو `theme-dark` في Markdown. اختر السمة في إعدادات القراءة، ثم أعد ضبط اختيار المستخدم واختبر وضع `system`. تحقّق من أن الواجهة تستمد ألوانها من متغيرات SIMAI Framework بدل تثبيت قيم الألوان مباشرةً.

## منفذ المعاينة مشغول

أوقف عملية المعاينة السابقة بالضغط على `Ctrl+C` أو اختر منفذًا آخر:

```bash
php vendor/bin/docara serve local --host=localhost --port=8010
```

لنقل موقع قائم، اتبع [دليل الترحيل](/ar/migration/).
