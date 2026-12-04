---
description: يُبنى مرجع المكوّن من بياناته أثناء البناء، فيعرض السمات والأحداث والطرق ومتغيرات CSS وإمكانية الوصول، ويستخدم قاموس اللغة للترجمة.
---

# مرجع المكوّن

يعرض المرجع وسم المكوّن وسماته وأحداثه وطرقه
ومتغيرات CSS ومعلومات إمكانية الوصول. يقرأ البناء هذه التفاصيل من ملفات البيان،
فتتطابق الصفحة مع الإصدار الفعلي. أدرج الكتلة في صفحة المكوّن
تحت عنوان «المعاملات» أو «المرجع».

## مثال

:::example {label="مرجع المكوّن"}
```markdown
:::component_reference {component=demo-counter}
:::
```
:::

## الصياغة

```markdown
:::component_reference {component=sf-view-table}
:::
```

- اترك الكتلة فارغة ليتولى البناء توليد محتواها.
- يحدد `component` وسم المكوّن. يبحث البناء عن بياناته في المجلد
  `components/` داخل المشروع، في `components/<dir>/smart.manifest.json`، وكذلك
  `components/<dir>/component.json` إن وُجد. يطابق اسم المجلد الوسم بعد حذف
  البادئة `sf-`. مثلًا، يوجد `sf-view-table` في `components/view-table/`، ويوجد
  `demo-counter` في `components/demo-counter/`. بهذا الترتيب يأتي المجلد `smart/`
  في إصدار SIMAI Framework أو حزمة المكوّنات، لذا يمكنك نسخه كما هو.
- يجب أن يشير البيان إلى الوسم نفسه في `custom_element`، وإلا
  يتوقف البناء.

```text
docara.json
components/
  view-table/
    smart.manifest.json
    component.json
content/
  ru/
    lang.json
    component-reference.json
```

## ما الذي يعرضه المرجع؟

| الجزء | مصدر المحتوى |
| --- | --- |
| `overview` | الوسم و`summary` و`id` و`version` و`lifecycle` من البيان |
| `attributes` | النوع أو القيم المقبولة والقيمة الافتراضية و`description` من `inputs.properties`، والسمات الإلزامية من `inputs.required` |
| `events` | بيانات `detail` من `payload` و`summary` في `events`. تُسرد الأسماء السابقة التي تحمل `alias_of` أسفل الجدول |
| `methods` | الوسائط و`returns` و`summary` من `methods` |
| `css` | أسماء متغيرات `css-variables` وأنواعها في `component.json` |
| `accessibility` | الدور والاسم المتاح ومفاتيح التحكم والتركيز من `accessibility` |

لا يعرض المرجع أوصافًا تكرر الاسم من دون إضافة معلومة، مثل «Public runtime
method reset.». عند غياب قسم من البيان يبقى عنوانه ظاهرًا،
ويظهر تحته تنبيه يفيد بأن البيان لم يصرّح به.

## الخيارات

### عرض جزء من المرجع

يحدد `sections` الأجزاء وترتيبها. عند تحديد عدة أجزاء يُعرض عنوان من المستوى الثالث
لكل جزء عدا `overview`. أما الجزء المنفرد فيظهر بلا عنوان
ليتولى مؤلف الصفحة كتابة العنوان.

:::example {label="الأحداث فقط"}
```markdown
:::component_reference {component=demo-counter sections=events}
:::
```
:::

## الترجمة

كُتبت نصوص ملفات البيان بالإنجليزية. لعرض المرجع بلغة الصفحة،
ضع قاموس `component-reference.json` في مجلد محتوى تلك اللغة
بجانب `lang.json`:

```json
{
    "schema": "docara.component_reference.v1",
    "strings": {
        "The current value.": "القيمة الحالية.",
        "css:--demo-counter-gap": "المسافة بين الحقل والأزرار."
    }
}
```

- المفتاح هو نص البيان كما كُتب تمامًا والقيمة هي ترجمته.
  تحوّل علامات الاقتباس العكسية ما بينها إلى شيفرة.
- لا يحتوي `component.json` على وصف لمتغيرات CSS موجّه إلى القارئ. حدّد الوصف
  بالمفتاح `css:<variable-name>`. يبقى عمود الوصف فارغًا عند غياب القاموس.
- عند غياب قاموس للغة يظهر النص الأصلي للبيان.
- يتحقق Docara من القاموس في كل بناء. إذا لم يجد ترجمة لنص
  تعرضه الكتلة، يتوقف البناء بالخطأ
  `COMPONENT_REFERENCE_TRANSLATION_MISSING` ويذكر أوائل النصوص الناقصة.
  إذا احتوى القاموس على نص لم تعد تعرضه أي كتلة في الموقع،
  يتوقف البناء الكامل بالخطأ `COMPONENT_REFERENCE_TRANSLATION_STALE`.
  احذف المدخل أو حدّثه ليتوافق مع النص الجديد. يقتصر بناء الصفحة الواحدة
  على محتواها ولا يتحقق من المدخلات القديمة.

عناوين المرجع مثل «السمات» و«الافتراضي» و«الوصف»
مسجلة ضمن `reference.*` في [`lang.json`](/ar/reference/lang-json/)، ويمكنك
تعديلها.

## إمكانية الوصول

- تُعرض السمات والأحداث والطرق ومتغيرات CSS في جداول عادية
  ذات عناوين أعمدة.
- يُعرض الوسم والعقد وخصائص إمكانية الوصول في قوائم تعريفات يقرأ فيها قارئ
  الشاشة الاسم والقيمة معًا.
- تدخل عناوين الأجزاء في فهرس الصفحة.

## المعاملات

<!-- docara:component-parameters:start -->

| المعامل | القيم | الافتراضي | الوظيفة |
| --- | --- | --- | --- |
| `component` (مطلوب) | سلسلة نصية | — | وسم المكوّن المطلوب، مثل `sf-view-table`. تُقرأ بياناته من `components/<dir>/`. |
| `sections` | سلسلة نصية | `overview,attributes,events,methods,css,accessibility` | الأجزاء وترتيبها، مفصولة بفواصل. القيم هي `overview` و`attributes` و`events` و`methods` و`css` و`accessibility`. عند الإغفال تظهر جميع الأجزاء. |

<!-- docara:component-parameters:end -->

## انظر أيضًا

- [أخطاء الصفحات وMarkdown](/ar/reference/errors/content/)
- [نصوص الواجهة في lang.json](/ar/reference/lang-json/)
