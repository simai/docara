---
description: "أضف مكوّنًا تفاعليًا إلى موقعك بوضع تعريفه وقالبه وسلوكه وأنماطه في المجلد smart/ الخاص بالموقع."
---

# مكوّن خاص بالمشروع

عندما لا تكفي الكتل الجاهزة، يمكنك إضافة مكوّنات خاصة بالموقع. تضم هذه الصفحة ثلاثة مكوّنات: منشئ أمر التثبيت وحاسبة تكلفة الاشتراك وروابط التذييل. توجد كلها في مجلد `smart/` الخاص بالموقع، فلا تحتاج إلى تعديل Docara.

::::example {src="/ar/project-demos/" label="النتيجة"}
### مصدر الصفحة بصيغة Markdown

:::code {src="../project-demos.md" lang=markdown highlight="13-15,21-23"}
:::

### manifest.json

:::code {src="../../../smart/project.install-builder/manifest.json" lang=json highlight="18-32"}
:::

### view/default.json

:::code {src="../../../smart/project.install-builder/view/default.json" lang=json}
:::

### template/default.php

:::code {src="../../../smart/project.install-builder/template/default.php" lang=php}
:::
::::

اختر نظامًا أو إصدارًا آخر في نافذة المثال. يتغيّر أمر التثبيت فورًا، ويمكنك نسخه بالضغط على «نسخ».

## كيف يعمل المثال

1. لكل مكوّن مجلد داخل `smart/` يحمل اسمًا بالصيغة `project.name`.
2. يصف `manifest.json` معاملات المكوّن (`props`)، والمواضع المتاحة للعناصر المتداخلة (`slots`)، وملفات الأنماط والبرامج النصية.
3. يجمع `view/default.json` المكوّن من عناصر SIMAI Framework الجاهزة، ومنها القوائم المنسدلة `ui.dropdown` وحقول الإدخال `ui.input` ومربعات الاختيار
   `ui.checkbox`. توجد التسميات العربية في الملف المجاور `view/default.json`، وتختاره الصفحة العربية باستخدام `"view":"ar"`.
4. يحتوي `template/default.php` على بنية HTML التي ينشئها Docara عند البناء. يضيف البرنامج النصي من `assets/` التفاعل في المتصفح.

تستدعي الصفحة مكوّن المشروع بالطريقة نفسها التي تستدعي بها مكوّنات SIMAI Framework:

:::code {src="../project-demos.md" lang=markdown lines="13-15"}
:::

## ما الذي يمكنك تغييره؟

| الملف | ما الذي يضبطه؟ |
|---|---|
| `manifest.json` | معاملات المكوّن والعناصر التي يُسمح بإدراجها فيه |
| `view/default.json` | العناصر الداخلية والتسميات المعروضة لها |
| `template/default.php` | بنية HTML المحيطة بالعناصر |
| `assets/*.css`, `assets/*.js` | المظهر والسلوك في المتصفح |

لا ترسل مكوّنات المثال شيئًا عبر الشبكة. ينشئ المكوّن الأول نص الأمر فحسب، وتحسب الحاسبة المجموع في المتصفح.

## انظر أيضًا

- [مكوّنات SIMAI Framework](/ar/components/simai-framework/smart-ui/)
- [تذييل الصفحة](../region-footer/)
