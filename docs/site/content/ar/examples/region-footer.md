---
description: "أضف تذييلًا بنص ورابط أسفل الصفحة من خلال منطقة footer في page.json، من دون كتابة HTML."
---

# تذييل الصفحة

يظهر في أسفل الصفحة تذييل يضم سطرًا عن الشركة ورابطًا. التذييل معطّل افتراضيًا وتفعّله هذه الصفحة في إعداداتها.

::::example {src="/ar/demonstrator-results/region-footer/" label="النتيجة"}
### page.json

:::code {src="../demonstrator-results/region-footer.page.json" lang=json highlight="7-30"}
:::

### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/region-footer.md" lang=markdown}
:::
::::

مرّر إلى نهاية الصفحة في نافذة المثال لرؤية التذييل.

## كيف يعمل المثال

1. منطقة `footer` معطّلة افتراضيًا لجميع الصفحات. فعّلها باستخدام `"enabled": true`.
2. يحتوي التذييل على جزء واحد من نوع `docara.shell` يتضمن عنصرين هما الفقرة والرابط.
3. يضيف Docara الخط الفاصل فوق التذييل والمسافات المحيطة به، ويحاذي بداية النص مع عناصر القائمة. لا تحتاج إلى كتابة CSS خاص.

:::code {src="../demonstrator-results/region-footer.page.json" lang=json lines="7-30" highlight="2,7" dedent=true}
:::

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `enabled` | إظهار التذييل أو إخفاؤه |
| `tag` | نوع العنصر: `p` أو `a` أو `span` أو `div` |
| `text` | نص العنصر، حتى 500 محرف |
| `href` | وجهة الرابط: مسار داخل الموقع أو مرساة مثل `#anchor` |
| `utilities` | فئات SIMAI Framework لضبط المسافات والخلفية والموضع |

لعرض التذييل في جميع الصفحات، انقل `layout` إلى `docara.json`.

## انظر أيضًا

- [تلميح أسفل قائمة التنقّل](../region-sidebar/)
- [الإعدادات على ثلاثة مستويات](../composition-inheritance/)
- [مناطق التخطيط](/ar/settings/layout-and-regions/)
