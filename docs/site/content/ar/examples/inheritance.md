---
description: "اضبط الإعدادات المشتركة للقسم في section.json، ثم غيّر إعدادًا واحدًا لصفحة محددة."
---

# إعدادات مشتركة للقسم واستثناء لصفحة واحدة

يعرض قسم «مرجع API» النص في عمود ضيق بلا جدول محتويات. تحتاج صفحة واحدة إلى مساحة أكبر لجدول عريض، فتغيّر عرض العمود وحده وترث سائر الإعدادات من القسم.

::::example {src="/ar/demonstrator-results/inheritance/page/" label="النتيجة"}
### ملف section.json للقسم

:::code {src="../demonstrator-results/inheritance/section.json" lang=json highlight="4-10"}
:::

### ملف page.json للصفحة

:::code {src="../demonstrator-results/inheritance/page.page.json" lang=json highlight="5-7"}
:::

### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/inheritance/page.md" lang=markdown}
:::
::::

## كيف يعمل المثال

1. يوجد `section.json` في مجلد القسم. تسري إعداداته على جميع صفحات ذلك المجلد ومجلداته الفرعية.
2. يضبط القسم عمودًا ضيقًا باستخدام `container.max: 4` ويعطّل جدول المحتويات وروابط «السابق» و«التالي».
3. يغيّر ملف `page.json` الذي يحمل اسم الصفحة عرض العمود وحده. يظل جدول المحتويات وروابط التنقّل معطّلة لأن الصفحة لم تغيّر إعداداتها.

يقرأ Docara ملفات الإعداد بالترتيب: `docara.json` للموقع، ثم ملفات `section.json` للأقسام من الخارج إلى الداخل، وأخيرًا `page.json` للصفحة. يغيّر كل ملف القيم المحددة فيه فقط.

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `layout.container.max` | عرض عمود النص، من 1 إلى 8 |
| `reading.toc` | جدول محتويات الصفحة |
| `reading.previous_next` | روابط الصفحتين السابقة والتالية في أسفل الصفحة |
| `reading.breadcrumbs` | مسار التنقّل فوق العنوان |

## انظر أيضًا

- [الإعدادات على ثلاثة مستويات](../composition-inheritance/)
- [الموقع والقسم والصفحة](/ar/settings/levels-and-inheritance/)
