---
description: "شريط منسق يحيط بمحتوى Markdown، بعرض النص أو بعرض المنطقة كلها، مع لون للخلفية وصورة زخرفية وطبقة تظليل."
---

# السطح

يبرز السطح مجموعة من المحتويات بخلفية واحدة، مثل فقرات أو شبكة بطاقات أو مكون خاص بالمشروع. يمكنك تحديد عرضه بعرض النص أو تمديده ليشغل عرض المنطقة، مع بقاء النص الداخلي بمحاذاة بقية الصفحة.

تتضمن [الواجهة الافتتاحية](../hero/) وكتلتا `showcase` و`promo` تنسيقًا مماثلًا، فلا يوضع أيٌّ منها داخل سطح.

## مثال

:::example {label="سطح بعرض المنطقة كلها"}
```markdown
:::surface {width=full tone=muted padding=lg}
## محاذاة موحدة للنص

يحاذي نص السطح الفقرات المجاورة في الصفحة.
:::
```
:::

## الترميز

```markdown
:::surface {width=full tone=muted}
## عنوان

محتوى Markdown عادي: فقرات وقوائم وشبكة بطاقات.
:::
```

- يمكن تضمين محتوى Markdown والكتل التي تدعم التداخل، مثل الشبكات والبطاقات والخطوات ومكونات المشروع المعرّفة بأنها قابلة للتضمين.
- يرفض البناء وضع سطح داخل سطح آخر أو حول واجهة افتتاحية أو كتلة `showcase` أو `promo`.
- يجوز تداخل سطح ثم شبكة ثم بطاقة.

## صيغ الاستخدام

### العرض

تجعل `width=content` عرض السطح مساويًا لعرض النص. أما `width=full` فتمدده إلى حافتي منطقته: حافتي النافذة في صفحة الهبوط أو حافتي العمود الرئيسي في التوثيق، مع بقاء القائمة الجانبية وفهرس العناوين ظاهرين.

يحدد `content_width` عرض المحتوى داخل السطح: يحافظ `container` على محاذاته مع بقية الصفحة، بينما يمنحه `full` عرض السطح كله.

### لون الخلفية والحشوة

يختار `tone` خلفية افتراضية أو هادئة أو بارزة أو عالية التباين. ويضبط `padding` الحشوة الداخلية. مع `content_width=container` تتغير الحشوة العلوية والسفلية فقط، وتبقى الحشوة الجانبية مثل النص الرئيسي.

:::example {label="سطح بارز بعرض النص"}
```markdown
:::surface {width=content tone=accent padding=md}
## خلفية بارزة

سطح بعرض النص يتميز بلون خلفيته.
:::
```
:::

### خلفية زخرفية

يحدد `background_image` صورة خلفية من مجلد `assets/` في المشروع. تحدد `background_fit` و`background_x` و`background_y` موضع الصورة وكيفية ملئها للمساحة، ويضبط `overlay` و`overlay_strength` تفتيح الخلفية أو تعتيمها ليظل النص مقروءًا.

:::example {label="صورة خلفية مع طبقة تظليل"}
```markdown
:::surface {width=full background_image=/assets/surface-backdrop.webp background_x=right overlay=dark overlay_strength=strong padding=xl tone=contrast}
## التوثيق كمنتج

يبقى النص فوق الطبقة الزخرفية.
:::
```
:::

### تضمين مكون من المشروع

يمكن وضع مكون من المشروع داخل السطح إذا وُصف بأنه قابل للتضمين (`content.embeddable`). لا تظهر مكونات المشروع داخل الأمثلة التفاعلية، لذا يرد أدناه سطح فعلي والترميز المقابل له.

:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"ar","title":"أداة الإعداد المحلية","base_price":2500,"team_price":4500,"business_price":8000,"currency":"SAR"}
:::
:::::

``````markdown
:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"ar","title":"أداة الإعداد المحلية","base_price":2500,"team_price":4500,"business_price":8000,"currency":"SAR"}
:::
:::::
``````

## الحالات

### التحقق أثناء البناء

| خطأ في المحتوى | النتيجة |
| --- | --- |
| سطح داخل سطح آخر أو حول واجهة افتتاحية أو `showcase` أو `promo` | يُرفض التداخل |
| خلفية بعنوان خارجي أو عنوان `data:` أو مسار خارج المشروع أو رابط رمزي | يُرفض المسار |
| `background_x`, `background_y` أو `background_fit` دون `background_image` | `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` |
| `overlay_strength` دون `overlay` | `MARKDOWN_SURFACE_OVERLAY_REQUIRED` |
| معامل أو فئة CSS أو نمط غير معروف | يظهر خطأ في المعامل |

## إمكانية الوصول

- صورة الخلفية زخرفية. تُعرض بنص بديل فارغ وتُخفى عن برامج قراءة الشاشة.
- لا تستقبل طبقة التظليل تركيز لوحة المفاتيح أو النقرات. يبقى النص والروابط فوقها قابلين للاستخدام بالترتيب الوارد في المصدر.
- اختر طبقة تظليل تحافظ على وضوح النص في النسقين الفاتح والداكن.

## المعاملات

<!-- docara:component-parameters:start -->

| المعامل | القيم | القيمة الافتراضية | الوظيفة |
| --- | --- | --- | --- |
| `width` | `content`, `full` | `content` | يجعل `content` العرض مساويًا لعرض النص، ويستخدم `full` عرض النافذة كله. |
| `content_width` | `container`, `full` | `container` | عرض المحتوى داخل السطح: عرض الحاوية أو العرض الكامل. |
| `background_image` | string | — | صورة خلفية السطح. |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | طريقة ملء السطح بصورة الخلفية. |
| `background_x` | `left`, `center`, `right` | `center` | الموضع الأفقي للخلفية. |
| `background_y` | `top`, `center`, `bottom` | `center` | الموضع الرأسي للخلفية. |
| `overlay` | `none`, `light`, `dark` | `none` | تعتيم الخلفية أو تفتيحها. |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | شدة التعتيم أو التفتيح. |
| `padding` | `none`, `sm`, `md`, `lg`, `xl` | `md` | الحشوة الداخلية للسطح. |
| `tone` | `default`, `muted`, `accent`, `contrast` | `default` | لون الخلفية: افتراضي أو هادئ أو بارز أو عالي التباين. |

<!-- docara:component-parameters:end -->

## انظر أيضًا

- [الواجهة الافتتاحية](../hero/)
- [الشبكة](../grid/) و[البطاقة](../card/)
- [كتل صفحة الهبوط](../landing-blocks/)
- [الخطوات](../../blocks/steps/) — سلسلة متتابعة داخل سطح
