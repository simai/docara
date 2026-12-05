---
description: أنشئ موقعًا بأي عدد من اللغات باستخدام وسوم BCP 47، وحدّد عنوان كل لغة واتجاه كتابتها وتسمية عناصر واجهتها، وتابع حالة ترجمات الصفحات.
tags: [i18n, l10n, ترجمة, ترجمات, توطين, تعدد-اللغات, لغة, لغات]
---

# موقع متعدد اللغات

يمكنك تعريف أي عدد من اللغات في موقع Docara باستخدام وسوم BCP 47، مثل `ar` أو `zh-Hans` أو `fr-CA` أو `sr-Latn-RS`. لكل لغة شجرة ملفات Markdown خاصة بها، وبادئة للعناوين العامة، واتجاه كتابة، وقائمة صريحة باللغات البديلة لتسميات الواجهة. يبني أمر واحد جميع اللغات المعرّفة.

في هذا المثال، الإنجليزية هي لغة الموقع الرئيسية وتُنشر تحت `/en/`. يكتب المؤلفون المحتوى بالروسية (`/ru/`) ثم يترجمونه إلى الإنجليزية والعربية (`/ar/`). ويعيد العنوان `/` توجيه الزائر دائمًا إلى اللغة الرئيسية.

## 1. أنشئ البنية نفسها للمحتوى في كل لغة

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

هذا مثال مصغّر للصفحة الرئيسية بالعربية في `content/ar/index.md`:

```markdown
# التوثيق

ابدأ بدليل التثبيت.
```

أنشئ صفحات اللغات الأخرى بالمسارات النسبية نفسها. تطابُق المسارات مثل `index.md` و`guide/install.md` هو ما يربط الصفحات من أجل `hreflang` ومبدّل اللغة. لا يفترض Docara وجود ترجمة مفقودة.

تحتاج كل لغة إلى ملف `content/<locale>/lang.json` خاص بها لتسميات الواجهة، مثل «بحث» و«الانتقال إلى المحتوى» و«نسخ». إذا غاب الملف، يتوقف البناء بالخطأ `MESSAGE_NOT_FOUND`. انسخ الملفين الجاهزين للإنجليزية والروسية من الحزمة:

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

لإضافة لغة أخرى، ترجم أحد الملفين. إذا عرّفت لغة بديلة، فيمكن أن يكون الملف غير مكتمل: تؤخذ التسميات الإلزامية المفقودة من اللغة البديلة، ويستخدم Docara النص المضمّن للتسميات الأخرى (انظر الخطوة الثانية).

## 2. عرّف اللغات

استبدل محتوى `docara.json` بهذا المثال الكامل لإعداد الموقع وسجلّ اللغات:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "الروسية",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

يجب أن تكون كل لغة واردة في `fallbacks` معرّفة في السجل نفسه. فإذا خلا `content/ar/lang.json` من تسمية إلزامية، يأخذها Docara من `content/en/lang.json`. لا تترجم هذه الآلية محتوى Markdown. ولعرض العربية من اليمين إلى اليسار، حدّد `"direction": "rtl"` صراحةً.

يمكن أن يكون لكل لغة شريط تنقّل علوي مستقل. مثلًا، يحتوي `content/ar/section.json` على تسميات عربية:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "البدء السريع", "href": "/ar/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

ويمكن أن يحدّد `content/en/section.json` مجموعة عناصر مختلفة:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

اختر العدد المناسب من العناصر لكل لغة، وترجم التسميات بنفسك.

## 3. تابع حالة الترجمات

يقارن `translation_tracking` ملفات Markdown وملف `lang.json` في كل ترجمة بنظائرها في لغة المصدر (`source_locale`، وهي الروسية هنا). ويصدر تقريرًا من دون إيقاف البناء أو تعديل التوجيه أو قواعد اللغة البديلة أو `missing_page_policy`:

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

تُربط الصفحات التي تحمل المسار النسبي نفسه تلقائيًا. إذا اختلف المساران، فأعطِ الصفحتين قيمة `translation_key` نفسها. تشابه العناوين وحده لا يكفي. تُحفظ الاستثناءات المقصودة في `translations.lock.json` ويجب تعليل كل استثناء.

حافظ في الترجمة على مستويات العناوين وكتل `:::` ومعاملاتها والروابط والجداول والقوائم وكتل الشيفرة. يؤدي اختلاف هذه البنية إلى الحالة `structure_mismatch`. يمكنك تغيير ما يلي:

- نصوص العناوين والتسميات والفقرات والروابط.
- بادئة اللغة والجزء الذي يشير إلى عنوان فرعي في الرابط الداخلي. يعدّ Docara `/ar/start/#الخطوات` و`/en/start/#steps` رابطًا واحدًا، وينطبق ذلك أيضًا على `#الخطوات` و`#steps`.
- عنوان الرابط الخارجي إذا ظلّ على الموقع نفسه. مثلًا، يُعدّ `https://semver.org/lang/ru/` و`https://semver.org/` رابطًا واحدًا، فيمكن توجيه القارئ إلى النسخة المكتوبة بلغته.
- في معاملات كتل `:::`، يمكنك تغيير النص الموجّه للقارئ (`label` و`title` و`alt` و`caption` و`text`)، وحجم الملف (`file_size`)، وعلامة التبويب المحددة (`default`)، والجزء الخاص باللغة في `src` و`href`. يعامل Docara `/ru/demo/` و`/en/demo/` على أنهما عنوان واحد، وكذلك `inputs.json` و`inputs.en.json`.
- محتوى كتل الشيفرة، مثل التعليقات والنصوص التوضيحية. تقتصر المقارنة على عدد الكتل واللغة المعلنة لكل كتلة.

بعد مراجعة الترجمة، أنشئ خطة قبول مرتبطة ببصمة تحقق، ثم طبّق الخطة باستخدام معرّفها نفسه:

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

يمكن قبول مجموعة من الترجمات المراجعة في خطة واحدة. كرّر `--key`، أو عيّن بادئة مفاتيح القسم، أو حدّد نتائج تقرير تمت تصفيته:

```bash
# مفتاحان
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# قسم guide/ بأكمله
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# كل ما يعرضه translations status --locale=en --status=unverified
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# تسميات lang.json
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

لا تتضمن قائمة `accepted` في خطة المجموعة إلا العناصر المحددة ذات الحالة `unverified` أو `stale`. أما العناصر ذات الحالات الأخرى مثل `orphan` و`missing` و`structure_mismatch` فتظهر في `skipped` وتبقى كما هي. ترتبط الخطة ببصمات جميع الملفات التي قُرئت وتُطبّق بالأمر نفسه مع `--apply=<plan-sha256>`. ويظل تحديد استثناء باستخدام `--exclude-reason` مقصورًا على مفتاح واحد.

إذا تغيّر Markdown أو `lang.json` أو الإعدادات أو ملف القفل بين إنشاء الخطة وتطبيقها، يتوقف التطبيق. تشير `ai_verified` إلى أن الترجمة خضعت لمراجعة تقنية ومراجعة محتوى باستخدام الذكاء الاصطناعي، بينما تتطلب `human_reviewed` مراجعة تحريرية بشرية منفصلة. لا يستدعي المولّد خدمة ذكاء اصطناعي، ولا يتصل بالشبكة أو يغيّر ملفات المصدر.

### الأجزاء التي تُنشأ تلقائيًا

قد يولّد سكربت المشروع جزءًا من الصفحة، مثل سطر رقم الإصدار أو مرجع مشتق من الشيفرة. تتغيّر هذه الأجزاء مع كل إصدار حتى لو ظلّ النص المترجم كما هو. لاستبعادها من حساب تغيّرات الترجمة، ضع كل علامة من العلامتين التاليتين في سطر مستقل:

```markdown
<!-- docara:generated -->
الإصدار الحالي: 2.4.1
<!-- /docara:generated -->
```

لا يؤثر ما بين العلامتين في حالة الترجمة أو مقارنة بنية الصفحتين. يتولّى سكربت المشروع إنشاء ذلك الجزء لكل لغة. لا يولّده Docara ولا يترجمه، ولا تظهر العلامتان في الموقع.

## وضع النشر الصارم publish-current

في وضع `report`، تُنشر كل الترجمات بصورتها الحالية. لمنع عرض ترجمة قديمة أو لم تُراجع بعد، فعّل وضع النشر الصارم:

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

يُطبّق على كل صفحة في اللغة المستهدفة ما يلي:

| حالة الترجمة | ما يُنشر في عنوان الترجمة |
|---|---|
| `current`، `excluded` | الترجمة كما هي |
| `stale`، `unverified`، `structure_mismatch` | الصفحة الأصلية مع تنبيه بلغة الترجمة |
| `orphan` | لا تُنشر الصفحة لغياب الأصل |
| `missing` | تُطبّق السياسة المحددة في `locales.missing_page_policy` |
| `duplicate_key` | يتوقف البناء لتعذّر تحديد الصفحة التي ينبغي نشرها |

قد يكون عنوان الترجمة مستخدمًا بالفعل في رابط أو إشارة مرجعية أو مبدّل اللغة. يظل العنوان صالحًا بعرض الأصل، ويحصل القارئ على نص أدق من ترجمة قديمة. وإذا كانت الصفحة مفقودة أصلًا (`missing`)، تظل مفقودة وتُطبَّق سياسة `missing_page_policy` المعتادة.

عند عرض النص الأصلي في عنوان الترجمة:

- تستخدم الصفحة قائمة اللغة المستهدفة ومظهرها وواجهتها (`lang="en"` في المثال الإنجليزي)، وتأخذ العنوان والمحتوى من الصفحة الأصلية.
- يحمل عنصر `<article>` وبنود جدول المحتويات السمة `lang` للغة المصدر، وكذلك `dir` إذا اختلف اتجاه الكتابة. يقرأ قارئ الشاشة هذه العناصر بصوت اللغة الأصلية، بينما يبقى التنبيه والواجهة بلغة الترجمة.
- يظهر في البداية تنبيه يتضمّن رابطًا إلى الأصل، كما يبيّن المثال أدناه.
- تُضاف `<meta name="robots" content="noindex">`، ويشير `canonical` إلى الصفحة الأصلية. وتُستبعد صفحة النص البديل من روابط `hreflang` فيها وفي الصفحة الأصلية، ومن البحث الداخلي ومن `sitemap.xml`.

في الإنجليزية يوضّح التنبيه الافتراضي أن ترجمة الصفحة جارية وأن النص المعروض هو الأصل الروسي، وتوجد صياغة مماثلة بالروسية. لتخصيصه عيّن `language.fallback_notice` في `content/<locale>/lang.json`. يستبدل Docara الرمز `{source}` برابط إلى الصفحة الأصلية. يوضّح المثال تسمية النسخة الإنجليزية:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "This page is being translated; showing the Russian original ({source})."
  }
}
```

إذا كانت تسمية واجهة من `lang.json` في الحالة `stale` أو `unverified` أو `structure_mismatch`، تُعرض تسمية لغة المصدر. أما التسميات المفقودة فتتبع قواعد اللغة المعتادة.

يعرض البناء قائمة بالمواد التي أُجّل نشرها:

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

تُحفظ القائمة نفسها في سجل البناء `build_<environment>.docara/translation-publication.json`. ويستمر وضع `report` في العمل كالمعتاد.

## 4. ابنِ جميع اللغات وتحقّق منها

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

تحقّق من إعادة التوجيه عند `/`، ثم افتح `/ru/` و`/en/` و`/ar/`. في الصفحات المرتبطة، جرّب زر مبدّل اللغة ذي الأيقونة وقائمة اللغات، وافحص `hreflang`. يجب أن يحتوي عنصر HTML الجذر في الصفحة العربية على `lang="ar"` و`dir="rtl"`. يحتفظ فهرس البحث بلغة كل سجلّ ويميّز بين المسارات المتطابقة في اللغات المختلفة.

## عند غياب الترجمة

مع `missing_page_policy: "skip"`، إذا غاب `content/ar/guide/install.md`، فلن تُنشأ صفحة التثبيت العربية ولن يوجّه مبدّل اللغة الزائر إلى عنوان غير موجود. إذا كنت تشترط تطابق جميع المسارات، فاختر `"error"` ليتوقف البناء ويعرض مسار الملف المتوقع بدقة. تجنّب نسخ Markdown الروسي إلى مجلد الترجمة كبديل خفي: إذا احتجت إلى العنوان قبل توفّر الترجمة، فاختر `"redirect"` أو `"source"` (راجع ما يلي). وإذا جلبت الواجهة إحدى التسميات من `fallbacks`، يُظهر تقرير الترجمة اللغة البديلة على حدة ويظل يعدّ الترجمة المحلية مفقودة.

## لغة التأليف وحالة اللغة وإعادة التوجيه

تتبع هذه الإعدادات معيار التوطين المشترك في SIMAI: تُكتب الصفحات بلغة واحدة وتُترجم إلى الإنجليزية أولًا، ولا يرى القارئ أبدًا نصًا بلغة أخرى تحت عنوان لغته.

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale` هي اللغة التي تُكتب بها الصفحات. ويمكن أن تختلف عن `default_locale`: يمكن لاحقًا جعل الإنجليزية اللغة الرئيسية من دون المساس بالمصدر. إذا لم تكن للغة قائمة `fallbacks` خاصة بها، يبني Docara السلسلة بنفسه: الإنجليزية أولًا، ثم لغة التأليف. في المثال، سلسلة الإيطالية هي `it → en → ru`، وسلسلة الإنجليزية `en → ru`. وإذا كان `translation_tracking` مفعّلًا، فيجب أن تطابق قيمة `source_locale` فيه قيمة `authoring_locale`.
- `state` للغة: `published` (القيمة الافتراضية) تعني أن اللغة ظاهرة للجميع؛ و`in_progress` تعني أن صفحات اللغة تُبنى في المعاينة فقط (`docara preview`) وتغيب عن البناء العادي؛ و`planned` تعني أن اللغة لا تُبنى إطلاقًا. لا تظهر اللغة غير المنشورة في مبدّل اللغة ولا في `hreflang` ولا في خريطة الموقع. ويجب أن تكون اللغة الرئيسية منشورة دائمًا.
- `missing_page_policy: "redirect"`: إذا غابت صفحة من لغة منشورة، يوجّه عنوانها إلى الصفحة نفسها في أول لغة من السلسلة تتوفر فيها. في المثال، يوجّه `/it/guide/install/` إلى `/en/guide/install/`، وإذا لم تتوفر الصفحة الإنجليزية أيضًا فإلى `/ru/guide/install/`. وإذا لم تكن الصفحة موجودة في أي لغة، فلا يوجد عنوان، ويرد الخادم بصفحة 404.
- `missing_page_policy: "source"`: لا يُعاد توجيه عنوان الصفحة المفقودة، بل يعرض في مكانه الصفحة نفسها من أول لغة في السلسلة تتوفر فيها (الاختيار نفسه كما في `"redirect"`). تبقى القائمة والترويسة والواجهة بلغة العنوان (`<html lang="it">`)، ويُوسَم نص المقالة بلغة الأصل (`<article lang="en">`)، ويظهر في البداية تنبيه بلغة العنوان مع رابط إلى الأصل: السلسلة `language.fallback_notice` من `lang.json`، وهي نفسها المستخدمة في [وضع النشر الصارم publish-current](#وضع-النشر-الصارم-publish-current). تحصل الصفحة على `<meta name="robots" content="noindex">` و`<link rel="canonical">` يشير إلى الأصل، وتُستبعد من `sitemap.xml` و`hreflang` والبحث في الموقع. وتُنشر ملفات لغة المصدر وصورها تحت بادئة لغة العنوان كي تعمل الروابط النسبية في المقالة. وفي سجل البناء `resolved-page-plans.json` يكون لهذه الصفحة الحقل `translation_fallback` بالحالة `missing` ولغة المصدر ومسار ملف المصدر.
- توجّه عناوين اللغة التي لم تُنشر بعد إلى اللغة الرئيسية: في المثال، يوجّه `/de/guide/install/` إلى `/ru/guide/install/`.

يبني Docara موقعًا ثابتًا، لذلك فإن إعادة التوجيه صفحة HTML صغيرة تحتوي على `<meta http-equiv="refresh">` و`noindex` ورابط canonical إلى الصفحة الهدف. ويُكتب نصها بلغة العنوان. تعمل هذه الطريقة على أي استضافة ثابتة؛ أما الاستجابة 302 فلا تتاح إلا بضبطها على الخادم نفسه. لا تدخل عمليات إعادة التوجيه في خريطة الموقع ولا في `hreflang`، ويكتب البناء قائمتها كاملة في `locale-routes.json` بجوار تقارير البناء الأخرى. ويوجّه جذر الموقع `/` إلى اللغة الرئيسية بالطريقة نفسها عند ضبط `locale_routing.root: "redirect"`.

## كيف تعمل اللغات في Docara؟

### توزيع البيانات

- تخزّن `docara.json` و`section.json` و`*.page.json` وكتالوج المكوّنات البنية والمعرّفات والمعاملات والعلاقات.
- تحتفظ ملفات Markdown بمحتوى الصفحات المترجم لكل لغة.
- يُخصّص `content/<locale>/lang.json` لتسميات الواجهة المتكررة. وتبقى نصوص الصفحات ومعاملات المكوّنات في ملفاتها.
- تستخدم ملفات PHP وJavaScript والقوالب معرّفات رسائل تصف المعنى، من دون فحص قيم لغوية محددة مثل `ru` أو `en`.

لذلك يمكنك إضافة لغة من دون إنشاء فرع جديد لمنطق المولّد أو نسخ شيفرة PHP.

### سجل اللغات والعناوين

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "الروسية",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

مفتاح كل لغة هو وسم BCP 47 بصيغته المعيارية. تحدّد `public_prefix` بادئة العنوان فقط وقد تختلف عن الوسم. يجب ألّا تتداخل مجلدات `content_root` الخاصة باللغات المختلفة. توضع إعدادات `locales` و`default_locale` و`locale_routing` في `docara.json` وحده.

يُلزم `locale_routing.strategy: "prefixed"` جميع اللغات، بما فيها الرئيسية، باستخدام بادئة: تُنشر الإنجليزية تحت `/en/` والروسية تحت `/ru/`. وينشئ `root: "redirect"` صفحة ثابتة عند `/` تعيد التوجيه إلى `default_locale`. يبقى الكشف التلقائي عن لغة المتصفح معطّلًا حتى يشير كل عنوان دائمًا إلى اللغة نفسها. عند استخدام `legacy_unprefixed_redirects: true`، ينشئ البناء إعادة توجيه لكل عنوان قديم بلا بادئة، ويسجّلها في `build_<environment>.docara/locale-routes.json`. اضبط عمليات إعادة التوجيه الخاصة بمشروعك بصورة مستقلة في [`redirects.json`](/ar/authoring/redirects/).

يمكن للمشاريع الحالية اعتماد البادئات لاحقًا. يُبقي `strategy: "default_unprefixed"` بادئة اللغة الرئيسية فارغة وينشر صفحاتها في الجذر كما في إصدارات Docara السابقة. يستخدم قالب `minimal` هذا الوضع أيضًا. يخضع الوضعان للتحقق نفسه، لكن لكل منهما قواعد يجب عدم خلطها في إعداد واحد.

تنشر السياسة `locales.missing_page_policy: "skip"` الصفحات الموجودة فقط. أما القيمة `"error"` فتشترط مجموعة العناوين نفسها لكل اللغات، وتوقف البناء بالخطأ `LOCALE_PAGE_MISSING` مع مسار الملف المتوقع. وتوجّه القيمة `"redirect"` عنوان الصفحة الناقصة إلى لغة بديلة، بينما تعرض القيمة `"source"` صفحة اللغة البديلة على ذلك العنوان مع تنبيه و`noindex` ورابط canonical إلى الأصل (راجع [ما سبق](#لغة-التأليف-وحالة-اللغة-وإعادة-التوجيه)). ولا تأخذ الأوضاع الأخرى نص صفحة من لغة أخرى.

### تسميات الواجهة واللغات البديلة

توجد التسميات المشتركة لكل لغة في `content/<locale>/lang.json`. يوفّر Docara نصوصًا افتراضية لبعضها، ومنها زرا نسخ الشيفرة والتفاف الأسطر، وأدوات معاينة الأمثلة بأحجام مختلفة، وحجم الخط وعرض الصفحة، وعنوان لوحة «الإعدادات» وزر استعادتها، وزرا «وضع القراءة» و«إخفاء قائمة محتويات الصفحة»، والتحكم في إيقاف حركة خلفية Hero واستئنافها (`effects.pause` و`effects.play`). تتوفر قيم مضمّنة بالإنجليزية والروسية. تُختار اللغة بناءً على الجزء الأساسي من وسمها، لذلك يستخدم `ru` و`ru-RU` التسميات الروسية، وتحصل اللغات التي تفتقر إلى مجموعة خاصة بها على التسميات الإنجليزية.

تسبق القيمة التي تكتبها في `lang.json` القيمة المضمّنة، فيمكنك تخصيص أي تسمية في المشروع. التسميات الأساسية للترويسة والبحث والتنقّل ولوحة الإعدادات إلزامية. إذا لم يكن للغة ملفها الخاص يتوقف البناء. أمّا إذا وُجد الملف ولم يكتمل، فيبحث Docara عن السلاسل الإلزامية الناقصة وفق ترتيب `fallbacks` الصريح، ويستخدم النص المضمّن للسلاسل التي تتوفر لها قيمة افتراضية. لا يستنتج Docara اللغة البديلة من اسم اللغة، ولا يستخدمها لملء صفحة Markdown. راجع جميع المفاتيح في [مرجع تسميات الواجهة lang.json](/ar/reference/lang-json/).

### ناتج البناء

لكل لغة شجرة عناوين مستقلة وقيمتا `lang` و`dir` خاصتان بها، وتنقّل وكتالوج مكوّنات بلغتها. تحصل الصفحات المتناظرة على روابط `hreflang` ومبدّل للغة. وتشير كل صفحة محتوى إلى عنوانها الأساسي باستخدام الرابط canonical، بينما يشير `hreflang="x-default"` إلى إعادة التوجيه الثابتة في الجذر. للغات المكتوبة من اليمين إلى اليسار، عيّن `"direction": "rtl"` صراحةً حتى يضيف Docara السمة `dir="rtl"` إلى عنصر HTML الجذر. لا يحدّد المولّد الاتجاه بناءً على قائمة لغات معروفة.

إذا غابت الصفحة المقابلة من شجرة لغة أخرى، فلا ينشئ مبدّل اللغة رابطًا افتراضيًا. يعتمد الربط على تطابق المسارين النسبيين أو قيمة `translation_key`.

### حالات الترجمة

يوفّر `translation_tracking` تقريرًا مستقلًا يعرض الحالات `current` و`stale` و`missing` و`unverified` و`orphan` و`duplicate_key` و`structure_mismatch` و`excluded`. لا يغيّر التتبع العناوين أو قواعد اللغة البديلة أو `missing_page_policy`. يكتفي الوضع الافتراضي `report` بعرض الحالات. راجع أيضًا [وضع النشر الصارم publish-current](#وضع-النشر-الصارم-publish-current).

ويعرض التقرير أيضًا لكل ترجمة علامات معيار SIMAI: `translation_status` وقيمته `machine` (لم يراجع أي شخص الترجمة)، أو `reviewed` (روجعت وقُبلت باستخدام `--review=human_reviewed`)، أو `outdated` (تغيّر المصدر بعد القبول)؛ و`translated_at` وهو اليوم الذي قُبل فيه نص الترجمة بصورته الحالية. وتُحفظ بصمة المصدر في `source_sha256`.

يبدأ التقرير النصي بسطر لكل لغة:

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

يناسب `translations status --check` بيئة CI: ينتهي الأمر بخطأ إذا وُجد مفتاح مكرر، أو صفحة بلا مصدر، أو سلسلة واجهة بلا ترجمة إنجليزية. أما الترجمات المفقودة والقديمة والزائدة فتظهر في التقرير لكنها لا توقف الإصدار.

## إضافة لغة جديدة

يكفي أمر واحد لإضافة اللغة. لعرض أثره قبل التنفيذ استخدم المعاينة:

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

يعرض `--dry-run` جميع التغييرات من دون كتابة الملفات. وعند تشغيل الأمر من دون هذا الخيار:

1. يضيف اللغة إلى `locales` في `docara.json`. يختار اسم اللغة كما يكتبه أهلها (مثل `English` أو `Deutsch`)، واتجاهها المعتاد (`rtl` للعربية والعبرية والفارسية)، وبادئة عنوان بأحرف صغيرة (`fr-ca` للوسم `fr-CA`). يمكنك تحديد الاسم والاتجاه صراحةً، مثل `--label="Français (Canada)" --direction=ltr`.
2. ينشئ مجلد `content/<code>/` بجوار مجلد اللغة الرئيسية ويضع فيه `lang.json`. يستخدم ملف Docara الجاهز للإنجليزية والروسية. بالنسبة إلى اللغات الأخرى ينشئ ملفًا فارغًا ويضع لغة المصدر في `fallbacks`، فتظهر تسميات المصدر حتى تترجمها.
3. إذا كان المجلد خاليًا من الصفحات، ينسخ إليه الصفحة الرئيسية للغة المصدر موسومة بـ `draft: true`. يحتاج البناء إلى صفحة واحدة على الأقل لكل لغة، لكنه لا ينشر المسودّة، فلا يظهر النص غير المترجم للزائر. ترجم الصفحة ثم أزل `draft: true`.
4. إذا لم يكن تتبّع الترجمة مضبوطًا، يفعّل `translation_tracking` ويجعل اللغة الرئيسية السابقة لغة المصدر، وينشئ `translations.lock.json`. يعرض `translations status --locale=<code>` الصفحات التي ما زالت بحاجة إلى الترجمة.

لا ينسخ الأمر الصفحات الأخرى. أنشئ الترجمة باستخدام المسارات النسبية نفسها. وإلى أن تتوفر، تُتخطى الصفحة وفق `missing_page_policy`. إذا كان مجلد اللغة موجودًا ويحتوي على ترجمات، يكتفي الأمر بتسجيل اللغة ويحافظ على الصفحات الموجودة.

### تعيين اللغة الجديدة لغة رئيسية

يجعل الخيار `--default` اللغة المضافة هي اللغة الرئيسية للموقع (`default_locale`):

```bash
php vendor/bin/docara locale add en --default
```

تحتاج اللغة الرئيسية إلى صفحة رئيسية منشورة. ترجم أولًا `content/en/index.md` على الأقل، وإلا فسيتوقف الأمر بالخطأ `LOCALE_DEFAULT_HOME_MISSING`. بعد ذلك ينفّذ ما يلي:

- يضيف بادئة إلى عناوين كل اللغات (`strategy: "prefixed"` و`root: "redirect"`). يوجّه `/` إلى `/en/`، وتُنشر اللغة الرئيسية السابقة تحت بادئتها، مثل `/ru/`.
- يسجّل في `redirects.json` إعادة توجيه لكل صفحة منشورة من اللغة الرئيسية السابقة كانت تُفتح بلا بادئة، مثل الانتقال من `guide/install` إلى `ru/guide/install`. تظلّ الروابط والإشارات المرجعية القديمة تفتح الصفحة نفسها بلغتها الأصلية. إذا كان `legacy_unprefixed_redirects` ينشئ التحويلات، ينقلها الأمر إلى الملف ويعطّل الخيار حتى لا توجّه إلى اللغة الرئيسية الجديدة.
- يحدّث عمليات إعادة التوجيه التي كانت تشير إلى عناوين بلا بادئة في اللغة الرئيسية السابقة، بحيث تشير مباشرة إلى العناوين الجديدة من دون سلاسل تحويل.
- يُبقي لغة المصدر كما هي. يواصل المؤلفون الكتابة بلغتهم المعتادة، بينما تتغيّر اللغة التي يراها القارئ أولًا.

إذا كان الموقع يستخدم البادئات من قبل من دون `legacy_unprefixed_redirects`، فتظل عناوين الصفحات وملف `redirects.json` كما هي.

لن يكتب الأمر أي ملفات إذا لم يكن الوسم متوافقًا مع BCP 47 برمز لغة من حرفين أو ثلاثة، أو كانت اللغة مسجّلة بالفعل في `locales`، أو فشل التحقق من `docara.json`، أو كان الموقع يُبنى لبوابة. تُكتب الملفات كلها في عملية واحدة، وفي حال تعذّر إتمامها تُستعاد الملفات التي كُتبت إلى حالتها السابقة. راجع [أخطاء إعدادات الموقع](/ar/reference/errors/site/) لمعرفة رموز الأخطاء.

لإضافة لغة يدويًا:

1. أضف اللغة إلى `locales`.
2. أنشئ `content_root` الخاص بها وشجرة Markdown بالمسارات النسبية نفسها.
3. أنشئ `content/<locale>/lang.json` لتسميات الواجهة المشتركة.
4. عرّف `fallbacks` صراحةً إذا كان الملف غير مكتمل.
5. شغّل `build` و`verify-static`.

## انظر أيضًا

- [تسميات الواجهة في lang.json](/ar/reference/lang-json/) — جميع مفاتيح الملف.
- [إعادة التوجيه](/ar/authoring/redirects/)
- [القوائم والأقسام](/ar/authoring/navigation/) — ضبط القائمة العلوية لكل لغة.
