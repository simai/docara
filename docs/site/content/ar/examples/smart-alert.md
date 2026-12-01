---
description: "أدرج تنبيهًا بارزًا من SIMAI Framework داخل نص الصفحة باستدعاء ui.alert ومعاملاته مباشرة في Markdown."
---

# تنبيه داخل نص الصفحة

يظهر وسط النص تنبيه بارز ينبّه القارئ إلى أن وضع الاختبار لا يخصم أي مبلغ. عرّف التنبيه في Markdown دون كتابة HTML.

::::example {src="/ar/demonstrator-results/smart-alert/" label="النتيجة"}
### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/smart-alert.md" lang=markdown highlight="10-12"}
:::
::::

## كيف يعمل المثال

1. تستدعي التعليمة `:::ui.alert` مكوّن التنبيه من SIMAI Framework.
2. ضع المعاملات بصيغة JSON في السطر التالي. يتحقق Docara منها أثناء البناء، ويتوقف إذا صادف معاملًا مجهولًا أو قيمة غير صالحة.
3. يتبع التنبيه سمة الموقع.

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `type` | نوع التنبيه: `info` أو `success` أو `warning` أو `danger` أو `clear` |
| `variant` | المظهر: `default` أو `flat` أو `outlined` |
| `title` | العنوان، حتى 160 محرفًا |
| `supporting-text` | النص، حتى 500 محرف |
| `closable` | السماح بإغلاق التنبيه |
| `aria-label` | اسم التنبيه الذي يعلنه قارئ الشاشة |

للملاحظات البسيطة دون SIMAI Framework، استخدم [كتلة التنبيه](/ar/components/blocks/alert/).

## انظر أيضًا

- [ملاحظة بجوار جدول المحتويات](../region-aside/)
- [زر داخل نص الصفحة](../smart-button/)
- [مكوّنات SIMAI Framework](/ar/components/simai-framework/smart-ui/)
