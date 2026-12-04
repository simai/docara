---
description: "ضع تحذيرًا مهمًا تحت جدول المحتويات بإضافة تنبيه من SIMAI Framework إلى الجزء الثاني من منطقة outline."
---

# ملاحظة بجوار جدول المحتويات

يظهر تحذير أسفل جدول المحتويات ويبقى في متناول القارئ أثناء التمرير. يناسب هذا الموضع القواعد التي ينبغي الانتباه إليها.

::::example {src="/ar/demonstrator-results/region-aside/" label="النتيجة"}
### page.json

:::code {src="../demonstrator-results/region-aside.page.json" lang=json highlight="11-32"}
:::

### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/region-aside.md" lang=markdown}
:::
::::

اضغط على «معاينة المثال بأحجام شاشة مختلفة» فوق المثال واختر عرض الهاتف. يختفي عمود المحتويات ومعه الملاحظة. ضع التحذيرات التي يجب أن يراها الجميع داخل نص الصفحة.

## كيف يعمل المثال

1. تمثّل منطقة `outline` عمود المحتويات. ينشئ الجزء الأول، `docara.outline`، الجدول من عناوين الصفحة.
2. يحتوي الجزء الثاني على تنبيه `ui.alert` من SIMAI Framework. يتحقّق Docara من معاملاته أثناء البناء.
3. يتبع التنبيه سمة الموقع، فيظهر بألوان داكنة عند تفعيل السمة الداكنة.

:::code {src="../demonstrator-results/region-aside.page.json" lang=json lines="16-30" highlight="5-13" dedent=true}
:::

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `type` | نوع التنبيه: `info` أو `success` أو `warning` أو `danger` أو `clear` |
| `variant` | المظهر: `default` بخلفية ملوّنة، أو `flat` بمظهر مسطّح، أو `outlined` بإطار |
| `title` | العنوان، حتى 160 محرفًا |
| `supporting-text` | النص، حتى 500 محرف |
| `closable` | السماح بإغلاق التنبيه |
| `aria-label` | اسم التنبيه الذي يعلنه قارئ الشاشة |

## انظر أيضًا

- [تلميح أسفل قائمة التنقّل](../region-sidebar/)
- [تنبيه داخل نص الصفحة](../smart-alert/)
- [مكوّنات SIMAI Framework](/ar/components/simai-framework/smart-ui/)
