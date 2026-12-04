---
description: "كيف تتكوّن واجهة Docara: يحدد التخطيط المناطق، وتملأها الأقسام بالكتل، وترسم مكونات Smart عناصر الواجهة."
tags: [تركيب, تصميم, تخطيط, قسم, كتلة, أطلس, معاينة]
---

# تركيب الواجهة

يُنشئ Docara الواجهة على ثلاثة مستويات: يحدد التخطيط مناطق الصفحة، ويملأ القسم منطقة بالكتل، ثم يعرض مكون Smart أو عرض مسجّل العنصر النهائي. تستند هذه الاختيارات إلى أوصاف يجري التحقق منها في سجلات مشتركة دون الحاجة إلى محرك قوالب إضافي.

## المستويات الثلاثة

1. يحدد **التخطيط** هندسة الصفحة وأسماء مناطقها.
2. يشغل **القسم** منطقة متوافقة ويوزّع الكتل في مواضعها (slots).
3. تتلقى **الكتلة** أو مكون Smart أو العرض بيانات خضعت للتحقق، وتولّد HTML النهائي عبر السجلات المشتركة و`SmartComponentGateway`.

يُحلّل Markdown للصفحة بصورة منفصلة إلى مستند محدد النوع في الذاكرة (Document IR). عدد النقطتين في الفاصل `:::` لا يحدد مستوى التركيب.

تتحول الإعدادات المدققة وMarkdown المحلّل إلى وصفة تركيب مشتركة (Composition Recipe). وينشئ باني SIMAI Framework القياسي منها مستند التركيب (Composition Document)، وهو شجرة الصفحة النهائية. يستخرج Docara من الشجرة مدخلات العوارض وينشئ HTML. وتبقى ملفات المؤلف دون إعادة كتابة.

## من ملف المصدر إلى الصفحة

لكل خطوة ملف مسجّل يصفها:

| الخطوة | الملف أو الموضع | المسؤولية |
| --- | --- | --- |
| التخطيط | `resources/layouts/docara.docs.json` | المناطق، ومدى إلزاميتها، وعرض الحاوية |
| شجرة التخطيط | `resources/views/layout.docara.docs.json` | العناصر المسموحة ومواضع المناطق |
| المنطقة | `header` و`sidebar` و`main` و`outline` و`footer` من وصف التخطيط | موضع إدراج، دون تفريع الشيفرة حسب معرّف المكون |
| القسم | `resources/sections/docara.article.json`، `docara.header.json`، `docara.navigation.json`، `docara.outline.json`، `docara.shell.json` | المناطق المتوافقة والكتل المسموحة |
| شجرة القسم | `resources/views/section.docara.article.json`، `section.docara.header.json`، `section.docara.shell.json` | المواضع المسموحة |
| الكتلة | `resources/blocks/content.document.json`، `content.markdown.json`، `content.smart.json`، `shell.element.json`، `shell.smart.json` | مخطط بيانات الكتلة ووظيفتها |
| مكون Smart | من حزمة Docara أو SIMAI Framework أو المشروع | المعاملات والعروض والإعدادات المسبقة والمواضع والموارد وتفعيل التفاعل في المتصفح |
| العرض | عرض أو إعداد مسبق أو قالب مسجّل | HTML النهائي والموارد ومصادر القيم |
| العرض المشترك | `src/PortableSite/SurfacePresentation.php` | الإطار الخارجي الموحد لعناصر Surface وHero وShowcase وPromo |

هذا هو المسار الذي تمر به صفحة توثيق عادية:

```text
مصدر Markdown
  -> Document IR محدد النوع
  -> Layout docara.docs
  -> المنطقة main
  -> Section docara.article
  -> slot content
  -> Block content.document
  -> وصفة التركيب المولّدة
  -> Framework resolveRecipe
  -> Composition Document
  -> بيانات الإدخال لعارض Docara
  -> SmartComponentGateway عند وجود عنصر Smart طرفي
  -> عرض مسجّل
  -> DeclarativePageRenderer: إدراج المناطق في شجرة عرض التخطيط
  -> نتيجة PageBuilder
```

## من يتحقق من التوافق؟

يعرض الأطلس لكل حاوية قواعد التداخل: `allowed_children` و`slots` و`min_children` و`max_children` و`order` و`max_depth` و`depth_semantics`. وتعني القيمة `relative_subtree_root_level_1` أن كل حاوية تحسب جذرها المستوى الأول.

يرفض السجل قبل التسجيل أي نوع عقدة أو وسم أو سمة أو فئة مساعدة أو منطقة أو موضع غير معروف في شجرة العرض (View Tree). تختار إعدادات المشروع المعرّفات المعتمدة فقط. ولا يمكنها تحديد فئة أو دالة استدعاء عكسي أو شيفرة PHP أو مسار قالب.

### العرض المشترك يحافظ على مسؤولية كل عنصر

Surface حاوية لمحتوى المؤلف. أما Hero وShowcase وPromo فكتل محددة النوع لكل منها دلالة مستقلة. تحدد أوصافها الجهة المسؤولة عنها وحالاتها ومعاملاتها ومصادر بياناتها. ويجمع عرض Surface واحد غير قابل للتغيير إطارها الخارجي، أي العرض والحاوية والخلفية. لا يجوز تغليف هذه الكتل بحاوية Surface إضافية. يبقى المستند كاملًا وعنصر `<head>` من مسؤولية التطبيق، ويتولى `DeclarativePageRenderer` وضع المناطق في شجرة التخطيط.

## أطلس المشروع

الأطلس قائمة بما يمكنك وضعه في الصفحة من تخطيطات وأقسام وكتل وعروض وروابط بيانات وإعدادات مسبقة. يعرضه الأمر `docara atlas --json`. وتُستمد عناصره فقط من السجلات المعتمدة `DesignRegistry` و`SmartRegistry` و`BindingRegistry`. يسجل تقرير البناء بصمة الأطلس. وهو عرض محسوب من السجلات، ولا يُعدّل بوصفه مصدرًا. هذه محتوياته الحالية:

:::atlas_index {kind=layout,section,block,view,binding,preset}
:::

## أجزاء الإطار العام

تتشارك أنواع الصفحات `docs` و`site` و`landing` إطارًا عامًا واحدًا. تغيّر الصيغ المختلفة العرض المسجّل مع بقاء مسار العرض نفسه.

| عنصر الواجهة | الجهة المسؤولة | الوظيفة أو العرض | هل يستطيع المشروع استبداله؟ |
| --- | --- | --- | --- |
| الشعار والاسم | `docara.brand` عبر رابط البيانات `docara.branding` | `full` و`compact` و`logo` و`text` | عبر وظيفة هوية معتمدة |
| قائمة الترويسة | `docara.navigation` | `header` | نعم |
| شجرة الأقسام في الشريط الجانبي | `docara.navigation` | `tree` | نعم |
| قائمة الهاتف المدمجة | `docara.navigation` | `compact` | نعم |
| فهرس الصفحة | `docara.toc` | رابط البيانات `docara.outline` | نعم |
| البحث | مكون Smart مسجّل للبحث | البحث في الإطار العام | نعم |
| مسار التنقل | مكون Smart مسجّل | وسائل مساعدة القارئ | نعم |
| رابطا «السابق» و«التالي» | مكون Smart مسجّل | وسائل مساعدة القارئ | نعم |
| إعدادات القراءة | `docara.preferences` | لوحة جانبية | نعم |
| التذييل | مكون Smart من الحزمة أو المشروع | وظيفة التذييل | نعم |
| المستند كاملًا، بما فيه `<head>` والعنوان المرجعي والبيانات الوصفية وقائمة الموارد | `PageBuilder` والتطبيق | من مسؤولية التطبيق | لا |

تمثل `header` و`tree` و`compact` ثلاثة عروض للمكون `docara.navigation` نفسه. ويختار `BindingRegistry` العرض المتوافق مع الوظيفة ووصف المزوّد. يبقى `SmartComponentGateway` والعارض و`DeclarativePageRenderer` و`PageBuilder` دون تغيير. إذا لم يُحدد `view`، يستمر السلوك الافتراضي.

لا تستطيع مساهمة المشروع استبدال العنوان المرجعي أو بيانات اللغة أو سجل البناء أو مصادر البحث والقائمة أو أي جزء حر من `<head>`. هذه الأجزاء من مسؤولية التطبيق. بذلك يستطيع `verify-static` التحقق من الموقع، وتنتج عملية البناء الكاملة وبناء صفحة واحدة النتيجة ذاتها.

## روابط بيانات الإطار العام

لا يمكن للكتلة `shell.smart` أن تختار في `bind` سوى رابط بيانات مسجّل يصل بيانات الصفحة بمكون Smart مسجّل مسبقًا. ليس الرابط دالة PHP أو مسار قالب. يحتوي السجل المدمج على ثلاثة روابط:

| المعرّف | الوظائف | مكون Smart |
| --- | --- | --- |
| `docara.branding` | `shell.brand` | `docara.brand` |
| `docara.navigation` | `shell.primary-navigation` و`shell.secondary-navigation` | `docara.navigation` |
| `docara.outline` | `shell.outline` | `docara.toc` |

تعرض الأوامر التالية وصف الرابط ومصدره:

```bash
docara list binding
docara inspect binding docara.navigation
docara schema binding
```

تحدد منطقة التخطيط والقسم الوظائف المتوافقة. وقبل العرض يرفض البناء رابط البيانات غير المعروف والوظيفة غير المتوافقة. ويرفض كذلك تمرير معاملات يملكها رابط البيانات أو محاولة استبدال معرّف الحزمة. ولا يستطيع JSON الخاص بالمشروع تحديد فئة أو دالة أو مسار إلى ملف PHP أو قالب أو أي ملف آخر.

## تخطيطات وكتل خاصة بالمشروع

يمكنك إضافة تخطيط وقسم وكتلة وشجرة ترميز آمنة إلى مجلد `design/` في المشروع دون تعديل المحرك. مسار التركيب هو نفسه:

```text
Layout → Region → Section → Slot → Block → مكون Smart أو عنصر آمن
```

يقرأ سجل واحد، `DesignRegistry`، جميع التعريفات. تعود المعرّفات المدمجة إلى الحزمة، وتُشتق معرّفات المشروع من مساحة الأسماء في `docara.json`:

```json
{"smart":{"namespace":"project"}}
```

يجب أن يبدأ معرّف المشروع بـ `project.`، ولا يمكنه الحلول محل `docara.*` أو `content.*` أو `shell.*` أو `ui.*`. تؤدي المعرّفات المتكررة والروابط الرمزية والخروج من المجلد الجذري والتعريفات المجهولة إلى توقف البناء.

### الملفات

```text
design/
├── layouts/project.docs.json
├── sections/project.article.json
├── blocks/project.document.json
└── views/
    ├── layout.project.docs.json
    └── section.project.article.json
```

يحدد التخطيط شجرة الترميز الآمنة والمناطق وقيمها الافتراضية وموضع المستند:

```json
{
  "schema": "docara.layout.v1",
  "key": "project.docs",
  "default": false,
  "view": "layout.project.docs",
  "configuration": {
    "container": {"max": 7},
    "scrollbar": {"preset": "overlay"},
    "content": {"gap": 0}
  },
  "document": {
    "region": "stage",
    "section": "project.article",
    "slot": "content",
    "block": "project.document"
  },
  "regions": {
    "stage": {
      "required": true,
      "default_enabled": true,
      "default_sections": [],
      "section_types": ["content"]
    }
  },
  "assets": []
}
```

يعرّف القسم المناطق والمواضع والكتل المتوافقة. وتختار الكتلة أحد أنواع العوارض الآمنة المسجّلة مسبقًا. لا يقبل JSON شيفرة PHP أو مسار قالب أو دالة أو HTML وCSS حرّين.

لاختيار تخطيط المشروع، أعد ضبط الفرع الموروث:

```json
{
  "layout": {
    "$reset": true,
    "key": "project.docs"
  }
}
```

## إضافة من المشروع إلى الإطار العام

تتكون الإضافة من ملفات بيانات في `design/` أو `smart/` ومرجع إلى معرّف رابط بيانات معتمد. لا حاجة إلى تعديل `src/` في المحرك. اتبع هذا الترتيب:

1. اختر مساحة الأسماء في `docara.json`.
2. أنشئ الملفات باستخدام `docara scaffold`: شغّل `--dry-run` أولًا، ثم `--apply` مع بصمة الخطة.
3. تحقق من الوصف والمخطط ومساحة الأسماء والوظائف.
4. استخدم `docara atlas --json` وتأكد من أن العنصر يحمل `owner=project` و`support=project`.
5. عاين النتيجة بصورة منفصلة على صفحة فعلية.
6. ابنِ الموقع كاملًا بعد ذلك.

يتوقف البناء في الحالات التالية:

- تطابق معرّف المشروع مع معرّف موجود في الحزمة أو في SIMAI Framework.
- حاولت الإعدادات تجاوز معاملات يملكها رابط البيانات.
- تعارضت وظيفة أو منطقة أو موضع مع عنصر موجود.
- خرج مسار من المجلد الجذري، أو مرّ برابط رمزي أو صلب، أو لم يختلف عن مسار آخر إلا في حالة الأحرف، أو أشار إلى ملف اعتباطي.
- حاولت إضافة المشروع تغيير الصفحة كاملة أو عنصر `<head>`.

يتضمن قالب المشروع مثالًا صغيرًا للتذييل. لا يسمح القسم والكتلة الخاصان بالمشروع في منطقة `footer` إلا بالمكون المسجّل `project.footer-links`. لا تختار الإعدادات ولا Markdown مسار ملف PHP أو قالب. يعثر مزوّد مكونات Smart المعتاد على المكون وعرضه وموارده.

يعمل التذييل جزءًا من الإطار العام، بينما يعمل `project.install-builder` و`project.product-configurator` ضمن محتوى الصفحة. تمر الثلاثة عبر السجلات نفسها و`SmartComponentGateway`. فيما يلي عناصر المشروع على هذا الموقع:

:::atlas_index {support=project}
:::

## المعاينة

تستخدم المعاينة العارض المعتاد. يشغّل `PreviewKernel` أداة `PortableSiteBuilder` نفسها بما فيها محلّل Markdown و`DesignRegistry` و`SmartComponentGateway` والعارض وأداة بناء الموارد و`DeclarativePageRenderer` و`PageBuilder`. ثم يستخرج الجزء المطلوب من الصفحة النهائية.

### التركيب الكامل

:::internal_preview {size=tall title="تركيب مناطق الصفحة"}
[فتح النتيجة](/ar/demonstrator-results/regions-composed/)
:::

### النوع docs

:::internal_preview {size=tall title="صفحة توثيق"}
[فتح النتيجة](/ar/demonstrator-results/preset-docs/)
:::

### النوع landing

:::internal_preview {size=tall title="صفحة هبوط"}
[فتح النتيجة](/ar/demonstrator-results/preset-landing/)
:::

### الأوامر

يبني الأمر `docara preview smart|region|layout|page` الجزء المختار في `.docara-preview/output/<target>/`:

```bash
docara preview page --page=/ar/components/blocks/alert/
docara preview layout --page=/ar/components/blocks/alert/
docara preview region --page=/ar/components/blocks/alert/ --selector=main
docara preview smart --page=/ar/components/blocks/alert/ --selector=ui.alert
```

للاستخدام الآلي أضف `--json`. وعند استخدام `--watch` يراقب الأمر جميع تبعيات الصفحة المختارة: عبارات واجهة لغتها والتخطيط والقسم والكتلة ومكون Smart والقالب والموارد التي تستخدمها فعليًا من الحزمة والمشروع.

```bash
docara preview region --page=/ar/components/blocks/alert/ --selector=main --watch
```

يحتوي مجلد النتيجة على ثلاثة ملفات:

- `artifact.html` – الجزء المختار وحده.
- `index.html` – الصفحة نفسها كما تظهر في البناء المعتاد لفحصها في المتصفح.
- `preview.json` – الموارد ومصادرها والتبعيات والبصمات.

تُنشر بجوارها ملفات CSS وJavaScript المحلية وملفات SIMAI Framework وموارد الصفحة التي تحتاج إليها المعاينة. لذلك افتح `index.html` عبر HTTP من مجلد `.docara-preview/output/<target>/`. لا تُنسخ إليه تقارير البناء المعتاد ولا بقية الصفحات. ولا تكتب المعاينة فوق مجلدات `build_*` المعتادة.

إذا تغير مكون Smart لا تستخدمه الصفحة، فلن يعاد بناء الجزء المختار. وإذا تغير ملف أو أضيف أو حُذف داخل عنصر مستعمل من المشروع أو الحزمة، أعيد بناء الصفحة مرة واحدة. يُستنتج `target_only=true` من هذا السلوك ومن نتيجة البناء الفعلية.

### سبب عدم نشر المعاينة

تبقى نتيجة المعاينة معزولة في `.docara-preview/` ولا تُعد بناءً للنشر. يتضمن سجلها `build.purpose=preview`، ولذلك يرفضها `verify-static` بالرمز `PREVIEW_BUILD_PURPOSE_FORBIDDEN`. تأتي الحماية من السجل نفسه دون ملف علامة منفصل. يتطلب النشر بناءً كاملًا عاديًا.

## التحقق

```bash
php vendor/bin/phpunit --filter 'DesignRegistryTest|ProjectDesignCompositionTest|PreviewKernelTest'
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
```

لا تضف معرّفات المشروع إلى شيفرة PHP الخاصة بالمحرك أو إلى تعداد قيم المخطط. إذا احتجت إلى عارض جديد قابل للتنفيذ أو واجهة API جديدة، فذلك يتطلب توسعة مستقلة للمنصة تتجاوز ملف JSON للمشروع.

## انظر أيضًا

- [مناطق التخطيط](/ar/settings/layout-and-regions/) – إعداد المناطق بوصفك مؤلف الموقع
- [مكونات Smart](/ar/development/smart-components/) – أوصاف المكونات والمزوّدون ونقطة الدخول
- [البنية المعمارية](/ar/development/architecture/) – مسار البناء من Markdown إلى HTML
- [حزمة تطوير البرمجيات للمطورين ووكلاء الذكاء الاصطناعي](/ar/development/developer-sdk/) – أوامر `inspect` و`schema` و`scaffold` و`preview`
- [مسرد المصطلحات](/ar/reference/glossary/)
- [أمثلة للمطورين](/ar/development/examples/)
