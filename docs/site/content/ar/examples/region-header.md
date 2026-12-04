---
description: "أضف إلى ترويسة الموقع زر إجراء رئيسيًا بجوار الشعار باستخدام قسم واحد في page.json من دون كتابة HTML."
---

# ترويسة بزر إجراء

يظهر بجوار الشعار زر للإجراء الرئيسي مثل «احصل على مفتاح» أو «ابدأ» أو «تنزيل». يكفي تعريف قسم واحد في
`page.json`.

::::example {src="/ar/demonstrator-results/region-header/" label="النتيجة"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="12-29"}
:::

### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::

اضغط على «معاينة المثال بأحجام شاشة مختلفة» فوق المثال وغيّر عرض الشاشة. يظهر الزر قبل البحث على الشاشات العريضة. وعلى الهاتف تنطوي الترويسة وينتقل الزر مع أقسامها إلى القائمة المنزلقة.

## كيف يعمل المثال

1. تتكون الترويسة من أقسام. أولها `docara.header`، وهو ترويسة Docara القياسية التي تعرض الاسم والأقسام والبحث والإعدادات.
2. يضيف القسم الثاني زر `ui.button` من SIMAI Framework. يضع Docara العناصر التي تضيفها إلى الترويسة قبل البحث.
3. يتحقّق Docara من معاملات الزر أثناء البناء. إذا كتبت اسم معامل خطأً، يتوقف البناء ويعرض رسالة توضّح السبب.

:::code {src="../demonstrator-results/region-header.page.json" lang=json lines="10-31" highlight="3-20" dedent=true}
:::

يحدد ملف `section.json` المشترك لقسم الأمثلة اسم «Acme Pay» وأقسام الترويسة، لذا لا تظهر هذه القيم في `page.json`. في المواقع الفعلية تُعرّف عادةً مرة واحدة في `docara.json`.

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `text` | النص الظاهر على الزر |
| `preset` | مظهر الزر: `primary` للإجراء الرئيسي أو `secondary` للإجراء الثانوي |
| `aria-label` | اسم الزر الذي يعلنه قارئ الشاشة إذا لم يكن النص كافيًا |
| ترتيب الأقسام | ترتيب العناصر داخل الترويسة |

لعرض الزر في جميع صفحات القسم، انقل `layout` من
`page.json` إلى `section.json` الخاص بالقسم.

## انظر أيضًا

- [مناطق التخطيط](/ar/settings/layout-and-regions/)
- [مكوّنات SIMAI Framework](/ar/components/simai-framework/smart-ui/)
