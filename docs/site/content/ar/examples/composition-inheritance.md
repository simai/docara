---
description: "كيف تجمع الصفحة إعدادات الموقع والقسم والصفحة، وما الذي ترثه أو تغيّره، وكيف تعيد ضبط الإعدادات الموروثة."
---

# الإعدادات على ثلاثة مستويات

تحدد المستويات الأعلى الاسم والسمة. يضيف قسم «المدفوعات» كتلة أسفل القائمة ويخفي جدول المحتويات. وتُظهر إحدى صفحاته الجدول مجددًا، وتضيف إليه ملاحظة، وتفعّل التذييل.

::::example {src="/ar/demonstrator-results/composition-inheritance/page/" label="النتيجة"}
### ملف section.json للقسم

:::code {src="../demonstrator-results/composition-inheritance/section.json" lang=json highlight="8-21"}
:::

### ملف page.json للصفحة

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json highlight="7-9,22-23"}
:::

### مصدر الصفحة بصيغة Markdown

:::code {src="../demonstrator-results/composition-inheritance/page.md" lang=markdown}
:::
::::

## كيف يعمل المثال

1. **المستويات الأعلى.** يحدد ملف `docara.json` الخاص بالموقع السمة، ويحدد ملف `section.json` المشترك لقسم الأمثلة اسم «Acme Pay» وأقسام الترويسة. لذلك لا تتكرر هذه القيم في ملفات قسم «المدفوعات» أو الصفحة.
2. **القسم.** يضيف ملف `section.json` كتلة أسفل القائمة ويعطّل جدول المحتويات عبر `"outline": {"enabled": false}` في جميع صفحات القسم.
3. **الصفحة.** يتجاهل الإعداد `"$reset": true` في المنطقة `outline` القيم الموروثة من القسم. تعرّف الصفحة عمود المحتويات من جديد وتضع فيه الجدول وملاحظتها الخاصة، ثم تفعّل التذييل لهذه الصفحة وحدها.

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json lines="5-21" highlight="3-5" dedent=true}
:::

من دون `$reset` تندمج حقول الصفحة مع حقول القسم. عند إعادة الضبط يكفي الرجوع إلى `page.json` لمعرفة الإعداد الكامل للمنطقة.

## ما الذي يمكنك تغييره؟

| المعامل | أثره |
|---|---|
| `$reset` | تجاهل الإعداد الموروث وتعريفه من جديد |
| `enabled` | إظهار المنطقة أو إخفاؤها |
| `sections` | العناصر الموجودة في المنطقة مرتبة من الأعلى إلى الأسفل |

## انظر أيضًا

- [إعدادات مشتركة للقسم واستثناء لصفحة واحدة](../inheritance/)
- [تذييل الصفحة](../region-footer/)
- [الموقع والقسم والصفحة](/ar/settings/levels-and-inheritance/)
