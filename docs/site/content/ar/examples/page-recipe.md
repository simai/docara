---
description: "ابنِ صفحة من قالب SIMAI Framework واختر شكل الترويسة بإعداد واحد قبل توليد HTML."
---

# صفحة من قالب بترويسة قابلة للاختيار

يصف القالب أجزاء الصفحة، ويحدد إعداد واحد نوع الترويسة: موجزة أو موسّعة. تستخدم الصفحتان أدناه ملفات القالب نفسها وتختلفان في قيمة هذا الإعداد فقط.

هذه ميزة متقدمة لمن ينشئ الصفحات برمجيًا. يمكنك كتابة صفحات التوثيق العادية من دونها.

## ترويسة موجزة

::::example {src="/ar/demonstrator-recipes/compact/" label="النتيجة"}
### inputs-compact.ar.json

:::code {src="../../../composition/inputs-compact.ar.json" lang=json highlight="5-7"}
:::

### header-compact.ar.json

:::code {src="../../../composition/header-compact.ar.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## ترويسة موسّعة

::::example {src="/ar/demonstrator-recipes/expanded/" label="النتيجة"}
### inputs-expanded.ar.json

:::code {src="../../../composition/inputs-expanded.ar.json" lang=json highlight="5-7"}
:::

### header-expanded.ar.json

:::code {src="../../../composition/header-expanded.ar.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## كيف يعمل المثال

1. يحدد القالب `recipe.json` الجزء المضاف إلى الترويسة بحسب قيمة
   `headerMode`، ويأخذ نص المحتوى الرئيسي من `body`.
2. يضبط ملف القيم `headerMode` على `compact` أو `expanded`. تتشارك الصفحتان بقية الإعدادات.
3. لكل ترويسة ملف مستقل. تعرض الموجزة العنوان وحده. وتعرض الموسّعة فوقه اسم القسم وإصدار واجهة API، وتحته ملخصًا يبيّن الطلب والمهلة والحدث المتوقع عند اكتماله.
4. تشير صفحة Docara إلى مجموعة الملفات التي تستخدمها بإضافة
   `composition_recipe` في بداية ملف Markdown. ينشئ SIMAI Framework الصفحة أثناء بناء الموقع، فلا يحتاج المتصفح إلى حساب أي شيء.

:::code {src="../demonstrator-recipes/compact.md" lang=markdown highlight=4}
:::

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `headerMode` | شكل الترويسة: `compact` أو `expanded` |
| `composition_recipe` | مجموعة ملفات القالب المستخدمة لبناء الصفحة |

## انظر أيضًا

- [الترويسة وقائمة التنقّل وجدول المحتويات](../regions-composed/)
- [صفحة توثيق](../preset-docs/)
