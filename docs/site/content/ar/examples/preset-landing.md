---
description: "أنشئ صفحة هبوط للمنتج من دون قائمة التوثيق باستخدام النمط landing ومقدمة بارزة وبطاقات وزر إجراء."
---

# صفحة هبوط للمنتج

تختلف الصفحة الرئيسية للمنتج عن صفحة التوثيق. تعرض مقدمة بارزة وبطاقات توضح المزايا وزر إجراء، وتستغني عن قائمة التنقّل وجدول المحتويات. ويبنيها Docara من Markdown كغيرها من الصفحات.

::::example {src="/ar/demonstrator-results/preset-landing/" label="النتيجة"}
### page.json

:::code {src="../demonstrator-results/preset-landing.page.json" lang=json highlight="5"}
:::

### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown}
:::
::::

## كيف يعمل المثال

1. يزيل `"preset": "landing"` قائمة التنقّل وجدول المحتويات ويتيح للمحتوى عرض الصفحة كله.
2. ينشئ `:::hero` المقدمة البارزة التي تضم العنوان ونصًا قصيرًا والزر الرئيسي.
3. يحوّل `:::features` القائمة إلى بطاقات، ويحوّل `:::cta` الرابط إلى زر.
4. خيار البحث معطّل هنا لأن صفحة الهبوط لا تحتاج إليه.

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown lines="5-11"}
:::

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `preset` | نمط الصفحة: `landing` أو `docs` |
| `layout.container.max` | عرض المحتوى، من 1 إلى 8 |
| `search.enabled` | البحث في الترويسة |
| `search.indexed` | تضمين الصفحة في نتائج البحث |

## انظر أيضًا

- [المقدمة البارزة](/ar/components/layout/hero/)
- [كتل صفحة الهبوط](/ar/components/layout/landing-blocks/)
- [صفحة توثيق](../preset-docs/)
