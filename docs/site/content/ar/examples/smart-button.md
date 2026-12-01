---
description: "أدرج زرًا من SIMAI Framework داخل نص الصفحة باستدعاء ui.button وتسميته ومظهره مباشرة في Markdown."
---

# زر داخل نص الصفحة

يعرض النص زرًا بتصميم SIMAI Framework. تكفي ثلاثة أسطر من Markdown لتعريفه دون كتابة HTML.

::::example {src="/ar/demonstrator-results/smart-button/" label="النتيجة"}
### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/smart-button.md" lang=markdown highlight="10-12"}
:::
::::

## كيف يعمل المثال

1. تستدعي التعليمة `:::ui.button` مكوّن الزر من SIMAI Framework.
2. يحدد `text` تسمية الزر، ويختار `preset` مظهرًا جاهزًا يزوّد الزر ببقية المعاملات.
3. هذا زر إجراء ولا ينقل القارئ إلى صفحة أخرى تلقائيًا. للتنقّل استخدم [رابط Docara على هيئة زر](/ar/components/inline/button/).

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `text` | تسمية الزر، حتى 120 محرفًا |
| `preset` | المظهر الجاهز: `primary` أو `secondary` أو `outline` أو `link`، أو أحد متغيراتها باللاحقة `_on_surface` |
| `size` | الحجم: `1/3` أو `1/2` أو `1` أو `2` أو `3` |
| `disabled` | تعطيل الزر لمنع الضغط عليه |
| `aria-label` | اسم الزر الذي يعلنه قارئ الشاشة |

## انظر أيضًا

- [ترويسة بزر إجراء](../region-header/)
- [تنبيه داخل نص الصفحة](../smart-alert/)
- [مكوّنات SIMAI Framework](/ar/components/simai-framework/smart-ui/)
