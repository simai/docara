---
description: "أخفِ قائمة التنقّل وجدول المحتويات من صفحة نصية طويلة ليستفيد النص من العرض الكامل."
---

# صفحة بلا أعمدة جانبية

يمكن للأعمدة الجانبية أن تشتّت القارئ في الوثائق الطويلة مثل الشروط والسياسات والعقود. تعطّل هذه الصفحة القائمة وجدول المحتويات ليمتد النص بعرض الصفحة.

::::example {src="/ar/demonstrator-results/regions-disabled/" label="النتيجة"}
### page.json

:::code {src="../demonstrator-results/regions-disabled.page.json" lang=json highlight="6-9"}
:::

### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/regions-disabled.md" lang=markdown}
:::
::::

## كيف يعمل المثال

1. يعطّل `"enabled": false` المنطقة ويحرّر المساحة التي كانت تشغلها.
2. يضبط `container.max` عرض عمود النص وفق مقياس SIMAI Framework من 1 إلى 8. يستخدم المثال القيمة 7 لعمود عريض.
3. تبقى الترويسة ظاهرة وبها الاسم والبحث والإعدادات.

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `sidebar.enabled` | قائمة التنقّل الجانبية |
| `outline.enabled` | جدول محتويات الصفحة |
| `container.max` | عرض عمود النص، من 1 لعمود ضيق إلى 8 لعرض الشاشة كاملًا |

## انظر أيضًا

- [الترويسة وقائمة التنقّل وجدول المحتويات](../regions-composed/)
- [إعدادات مشتركة للقسم واستثناء لصفحة واحدة](../inheritance/)
- [مناطق التخطيط](/ar/settings/layout-and-regions/)
