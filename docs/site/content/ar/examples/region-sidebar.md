---
description: "أضف تلميحًا قصيرًا ورابطًا تحت قائمة التنقّل باستخدام الجزء الثاني من منطقة sidebar في page.json دون كتابة HTML."
---

# تلميح أسفل قائمة التنقّل

يظهر أسفل قائمة التنقّل تلميح قصير ورابط إلى الصفحة المناسبة، فيعرف القارئ إلى أين يتجه حتى إذا وصل من نتائج البحث.

::::example {src="/ar/demonstrator-results/region-sidebar/" label="النتيجة"}
### page.json

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json highlight="11-29"}
:::

### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/region-sidebar.md" lang=markdown}
:::
::::

اضغط على «معاينة المثال بأحجام شاشة مختلفة» فوق المثال واختر عرض الهاتف. تصبح القائمة متاحة من زر في الترويسة، وينتقل التلميح معها.

## كيف يعمل المثال

1. تضم منطقة `sidebar` جزأين. يعرض الأول، `docara.navigation`، قائمة تنقّل الموقع المعتادة.
2. الجزء الثاني، `docara.shell`، حاوية فارغة للكتل الخاصة بك. يضم المثال فقرة `p` ورابطًا `a`.
3. عرّف العناصر بالحقول. يتولى Docara كتابة HTML ويمنع إدراج برامج نصية أو عناوين خارجية غير مسموح بها.

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json lines="11-29" highlight="10,16" dedent=true}
:::

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `tag` | نوع العنصر: `p` لفقرة، أو `a` لرابط، أو `span` أو `div` |
| `text` | نص العنصر، حتى 500 محرف |
| `href` | وجهة الرابط: مسار داخل الموقع أو مرساة مثل `#anchor` |
| `aria_label` | اسم الرابط الذي يعلنه قارئ الشاشة |
| `utilities` | فئات SIMAI Framework للمسافات والخلفية، حتى 16 فئة |

لعرض التلميح في جميع صفحات القسم، انقل `layout` إلى
`section.json` الخاص بالقسم.

## انظر أيضًا

- [الترويسة وقائمة التنقّل وجدول المحتويات](../regions-composed/)
- [ملاحظة بجوار جدول المحتويات](../region-aside/)
- [مناطق التخطيط](/ar/settings/layout-and-regions/)
