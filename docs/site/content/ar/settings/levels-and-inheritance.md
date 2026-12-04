---
description: "كيف تدمج Docara إعدادات الموقع والقسم والصفحة، وكيف تعيد ضبط الإعدادات الموروثة وتتتبّع مصدر أي قيمة."
tags: [الإعدادات, التهيئة, الوراثة, reset, docara-json, section-json, page-json]
---

# الموقع والقسم والصفحة

تقرأ Docara إعداداتها من ملفات JSON على ثلاثة مستويات:

| المستوى | الملف | نطاق التطبيق |
| --- | --- | --- |
| الموقع | `docara.json` | جميع الصفحات |
| القسم | `section.json` | المجلد والصفحات المتفرّعة منه |
| الصفحة | `<page>.page.json` | صفحة Markdown واحدة |

يحتوي كل ملف على الحقل `schema`. والحقل `version` اختياري، وقيمته `1` عند تحديده، وهو إصدار صيغة الملف. يتوقف البناء عند وجود حقل مجهول أو نوع بيانات خاطئ أو فرع إعدادات مظهر فارغ أو مسار غير آمن. راجع وصف الحقول في مرجع [docara.json](/ar/reference/docara-json/) ومرجع [section.json وpage.json](/ar/reference/section-and-page/).

## الحقول المتاحة في كل مستوى

| الحقل | الموقع | القسم | الصفحة |
| --- | :---: | :---: | :---: |
| `preset`, `title`, `locale` | ✓ | ✓ | ✓ |
| `branding`, `layout`, `settings`, `examples`, `code` | ✓ | ✓ | ✓ |
| `navigation`, `header_navigation`, `search`, `reading` | ✓ | ✓ | ✓ |
| `reader_preferences` | ✓ | — | — |
| `framework_lock`, `content_root`, `base_url`, `site_url`, `default_locale`, `locales`, `locale_routing`, `translation_tracking`, `documentation_tracking` | ✓ | — | — |
| `documentation_version`, `redirects_file`, `page_transforms`, `not_found`, `discovery`, `portal`, `theme`, `effects`, `smart` | ✓ | — | — |
| `description`, `slug` | — | — | ✓ |

تسري إعدادات `section.json` على الصفحة التعريفية المجاورة للقسم وجميع الصفحات المتفرّعة من مجلده. يُضبط ملف تثبيت إصدار الإطار وجذر المحتوى ومسار النشر وسجل اللغات وإصدار التوثيق وإعادة التوجيه ونطاق أسماء المشروع على مستوى الموقع. إذا لم يكن للقسم إعداد خاص، فيمكن الاستغناء عن الملف.

ملف إعدادات الصفحة اختياري أيضًا. يُبنى `install.md` دون `install.page.json` باستخدام الإعدادات الموروثة من الموقع والأقسام الأعلى. اكتب المحتوى في `<route>.md`، وحدّد `title` و`description` و`tags` و`draft` و`translation_key` في [بيانات Markdown الوصفية](/ar/authoring/markdown/#البيانات-الوصفية-للصفحة). واستخدم ملف إعدادات الصفحة لضبط `slug` أو نوع العرض أو القائمة أو التخطيط أو غير ذلك من خصائص العرض. عند تغيير عنوان صفحة، أعد بناء الموقع كاملًا وأضف [إعادة توجيه](/ar/authoring/redirects/) من العنوان القديم.

## القيم المدمجة وإعدادات المشروع الأولية

تبدأ Docara بالقيم المدمجة التالية:

| الحقل | القيمة المدمجة |
| --- | --- |
| `content_root` | `"content"` |
| `layout.key` | `"docara.docs"` |
| `layout.container.max` | `7` |
| `layout.content.gap` | `0` |
| `layout.scrollbar.preset` | `"overlay"` |
| `layout.regions.header.enabled` | `true` |
| `layout.regions.sidebar.enabled` | `true` |
| `layout.regions.main.enabled` | `true` |
| `layout.regions.outline.enabled` | `true` |
| `layout.regions.footer.enabled` | `false` |
| `search.enabled` | `false` |
| `search.indexed` | `true` |
| `reading.breadcrumbs` | `true` |
| `reading.toc` | `true` |
| `reading.mobile_toc` | `"auto"` |
| `reading.toc_depth` | `3` |
| `reading.previous_next` | `true` |
| `examples.fullscreen` | `true` |
| `examples.wrap` | `true` |
| `code.wrap` | `true` |

ثم يحدّد القالب الأولي الذي ينشئه `init` إعدادات المشروع داخل `docara.json`: العرض `docs`، واللغة، و`base_url` عند الجذر، والهوية البصرية، وعرض الحاوية `7`، ومظهر النظام، وإصدار التوثيق، وملف إعادة التوجيه، وتفعيل البحث ولوحة القارئ مع حقل المظهر. يمكنك رؤية هذه القيم وتعديلها مباشرة في ملف المشروع.

## مثال على docara.json

```json
{
  "schema": "docara.site.v1",
  "title": "مشروعي",
  "preset": "docs",
  "content_root": "content/ar",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ar",
  "locales": {
    "missing_page_policy": "skip",
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "documentation_version": "current",
  "redirects_file": "redirects.json",
  "base_url": "/",
  "branding": {
    "title": "مشروعي",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  },
  "layout": {
    "key": "docara.docs",
    "container": { "max": 7 },
    "content": { "gap": 0 },
    "scrollbar": { "preset": "overlay" }
  },
  "settings": {
    "theme": "system",
    "modal_blur": "none",
    "ui_radius": "default"
  },
  "examples": {
    "fullscreen": true,
    "wrap": true
  },
  "code": {
    "wrap": true
  },
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.font_size", "appearance.content_width"]
      }
    ]
  },
  "search": { "enabled": true, "indexed": true },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

يمكن للقسم، مثل `content/ar/guides/section.json`، تخصيص الإعدادات التي يحتاج إليها:

```json
{
  "schema": "docara.section.v1",
  "title": "الأدلة",
  "branding": { "label": "دليل المستخدم" },
  "layout": { "container": { "max": 6 } },
  "search": { "indexed": true },
  "reading": { "toc_depth": 4 }
}
```

ويمكن للصفحة، مثل `content/ar/guides/install.page.json`، تخصيص إعداداتها:

```json
{
  "schema": "docara.page.v1",
  "title": "التثبيت",
  "description": "كيفية تثبيت المشروع.",
  "slug": "guides/install",
  "navigation": { "order": 20 },
  "reading": { "previous_next": false }
}
```

## ترتيب الوراثة

تُطبَّق الإعدادات على `content/guides/install.md` بالترتيب التالي:

:::steps
1. القيم المدمجة في Docara.
2. ملف `docara.json`.
3. ملف `section.json` الاختياري في جذر المشروع.
4. ملف `content/section.json`.
5. ملف `content/guides/section.json`.
6. ملف `content/guides/install.page.json`.
7. محتوى Markdown.

:::

تستبدل الطبقة اللاحقة من الإعدادات القيم التي تحدّدها صراحةً فقط. ويمكن للمستوى الأقرب إلى الصفحة تجاوز الحقول المسموح بها في مخطّطه. وتظل المفاتيح المجهولة غير صالحة حتى عند دمج الكائنات.

| المُدخل | النتيجة |
| --- | --- |
| حقل غائب | تبقى القيمة الموروثة. |
| كائن يحدّد بعض المفاتيح | تُدمج الكائنات تكراريًا، بما فيها الكائنات المتداخلة. |
| مصفوفة | تحلّ المصفوفة الجديدة محل السابقة بالكامل. |
| قيمة مفردة | تُستبدل القيمة السابقة. |
| `{}` أو `[]` في فرع إعدادات المظهر | خطأ في المخطّط. |
| `{"$reset": true}` | يُفرَّغ الفرع ويصبح كائنًا فارغًا. |
| إعادة الضبط مع مفاتيح أخرى | يُفرَّغ الفرع ثم تُضاف القيم الجديدة. |

لاستعادة القيمة الموروثة، احذف الحقل من المستوى الأقرب إلى الصفحة. إن نسخ الكائن النهائي كاملًا إلى مستوى أدنى يحجب مصدر القيم ويمنع وصول التحديثات اللاحقة إلى القيم الافتراضية.

تُعامَل البنية الأساسية في `layout` معاملة خاصة: بعد إعادة الضبط تستعيد Docara قيمة `layout.key` المسجّلة والخريطة الكاملة لـ `layout.regions` كي يبقى للصفحة هيكل يمكن التحقق منه. تعود `layout.container` إلى القيمة المدمجة `{"max": 7}` ما لم تحدّد قيمة جديدة عند إعادة الضبط، وتُزال إعدادات التخطيط التي أضافها المؤلف.

ينطبق الترتيب نفسه على `examples.fullscreen` و`examples.wrap` و`code.wrap`. يفعّل `fullscreen` وضع اختبار التجاوب في المثال المعزول، واحتُفظ بهذا الاسم للتوافق. وعند تعيين `fullscreen` أو `wrap` في كتلة `:::example` بعينها، تُطبّق قيمتهما بعد حساب الإعدادات النهائية ويسري أثرها على تلك الكتلة وحدها.

## أمثلة على الوراثة وإعادة الضبط

### تعديل جزء من الإعداد

قد تتضمّن الهوية البصرية للموقع عنوانًا وتسمية وشعارًا. يغيّر القسم التالي التسمية فقط:

```json
{
  "schema": "docara.section.v1",
  "branding": { "label": "API" }
}
```

يبقى العنوان والشعار موروثين.

### إعادة الضبط مع تعيين قيم جديدة

لإزالة ملفات الهوية البصرية الموروثة والاكتفاء بعنوان نصي:

```json
{
  "schema": "docara.page.v1",
  "branding": {
    "$reset": true,
    "title": "نسخة للطباعة"
  }
}
```

لا تتبقى في إعدادات الصفحة النهائية القيم الموروثة للحقول `logo` و`logo_dark` و`favicon` و`label`.

### إعادة الضبط دون قيم إضافية

```json
{
  "schema": "docara.page.v1",
  "navigation": { "$reset": true }
}
```

في الخطة النهائية يصبح فرع `navigation` كائن JSON فارغًا، ويشير سجل مصدر الفرع إلى ملف الصفحة. تُزال قيم الطبقات السابقة. وعند العرض، تبقى الصفحة ظاهرة دون ترتيب صريح. أما إذا أغفلت الحقل كله في ملف الصفحة، فتظل الإعدادات السابقة موروثة.

### البحث

يستبعد القسم صفحاته من الفهرس:

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

يمكن لصفحة واحدة مسح هذا الفرع وتعيين جميع قيمه من جديد:

```json
{
  "schema": "docara.page.v1",
  "search": {
    "$reset": true,
    "enabled": true,
    "indexed": true
  }
}
```

إذا كتبت `{"indexed": true}` فقط دون إعادة ضبط، تظل قيمة `enabled` موروثة.

### سياق القراءة

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "$reset": true,
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 2,
    "previous_next": false
  }
}
```

يسري هذا التغيير على `reading` وحده، وتُورث إعدادات الهوية البصرية والتخطيط والبحث والتنقّل كلٌّ على حدة.

### مناطق التخطيط

يعطّل القسم فهرس العناوين الجانبي لجميع الصفحات المتفرعة منه:

```json
{
  "schema": "docara.section.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": false }
    }
  }
}
```

ويمكن لصفحة واحدة تفعيله من جديد:

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": true }
    }
  }
}
```

تبقى قائمة `sections` الموروثة كما هي. وإذا حدّدت `sections` صراحةً، تحلّ المصفوفة الجديدة محل التركيبة السابقة بالكامل. راجع [مناطق التخطيط](/ar/settings/layout-and-regions/).

يعرض [المثال الحيّ لتركيب الموقع والقسم والصفحة](/ar/examples/composition-inheritance/) هوية بصرية موروثة، وقائمة جانبية مستبدلة، ومنطقة جانبية يعطّلها القسم وتعيد الصفحة ضبطها، وتذييلًا مفعّلًا لصفحة واحدة فقط.

## مصدر القيمة

بعد البناء، افتح سجل خطط الصفحات بجوار مجلد الناتج:

```text
build_<environment>.docara/resolved-page-plans.json
```

ابحث عن الصفحة بواسطة `output` أو `url`، ثم اتبع الخطوات التالية:

1. اطّلع على الإعدادات الفعلية في `resolved_page_plan.configuration`.
2. حدّد مسار الحقل بصيغة JSON Pointer، مثل `/layout/container/max`.
3. ابحث عن المسار نفسه في `provenance`.
4. راجع المصدر المحدّد في `trace` وبصمته المحسوبة باستخدام SHA-256.

يشير `@defaults` إلى قيمة مدمجة. وفي سائر الحالات يظهر الملف المسؤول عن القيمة، مثل `docara.json` أو `section.json` أو ملف الصفحة. إذا اختفى مسار الحقل بعد إعادة الضبط، فإن قيمته حُذفت بالفعل. يبقى مسار الفرع المُفرَّغ ويشير إلى الملف الذي أعاد ضبطه. يشرح [مرجع مخططات JSON](/ar/reference/schemas/#خطة-الصفحة-بعد-البناء) حقول السجل.

ولفحص صفحة واحدة وبنائها:

```bash
docara inspect page /ar/components/blocks/alert/ --json
docara build production --page=/ar/components/blocks/alert/
```

## متى يلزم بناء الموقع كاملًا؟

تتطلب تعديلات اللغات والعناوين والقوائم والتسميات المشتركة في `lang.json` والمخطّط وملف `section.json` بناءً كاملًا، لأنها قد تؤثر في التنقّل والبحث وروابط الانتقال وعدة صفحات في الوقت نفسه. أما تعديل نص صفحة واحدة أو إعداداتها فيمكن تطبيقه عبر `build --page` إذا احتفظت بسجل آخر بناء كامل.

## مواضيع ذات صلة

- [docara.json](/ar/reference/docara-json/) — جميع إعدادات الموقع.
- [section.json وpage.json](/ar/reference/section-and-page/) — إعدادات الأقسام والصفحات.
- [الهوية البصرية والمظهر](/ar/settings/branding-and-theme/)
