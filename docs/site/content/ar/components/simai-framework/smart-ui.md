---
title: "مكوّنات ui.* من SIMAI Framework"
description: "مكوّنات Smart من عائلة ui.* في SIMAI Framework، ومنها الزر والتنبيه والشارة والوسم والتلميح والصورة الرمزية وشريط التقدم وبطاقة الرابط وزر النسخ. تعرّف إلى طريقة التصريح بها في ملف القفل واستدعائها في Markdown."
tags: [smart, ui, framework, sf-button, sf-alert, sf-badge, sf-tag, sf-tooltip, sf-avatar, sf-progress-bar, sf-reference-link, sf-button-copy]
---

# مكوّنات ui.* من SIMAI Framework

مكوّنات Smart من عائلة `ui.*` عناصر واجهة جاهزة من SIMAI Framework،
كالزر والتنبيه وحقل الإدخال. تُستدعى من Markdown بكتلة من الشكل
`:::ui.name` مع معاملات JSON. يتحقق Docara من مطابقة المعاملات لوصف
المكوّن أثناء البناء. وفي المتصفح يعمل المكوّن كما يعمل في سائر منتجات
SIMAI Framework.

تختلف هذه المكوّنات عن مكوّنات Docara العادية في طريقة الاستخدام:

- يُكتب المكوّن العادي، مثل [التنبيه](/ar/components/blocks/alert/) ‏`:::alert`،
  بنص Markdown ويناسب معظم الصفحات.
- يقبل مكوّن Smart المعاملات وفق وصف الإطار. استخدمه عند الحاجة إلى
  عنصر Framework الفعلي، مثل زر يعرض حالة التحميل أو تنبيه
  يحتوي على عنوان ونص توضيحي.

## كيف يُصرّح الموقع باستخدام المكوّنات؟

يستطيع الموقع استدعاء مكوّنات Smart المذكورة فقط في قسم `manifests` من الملف
`simai-framework.lock.json` بجانب `docara.json`. يثبّت الملف
لكل مكوّن اسم المورّد والإصدار الدقيق وبصمة تحقق
لوصفه، فضلًا عن القيود الخاصة بالمواقع الثابتة:

```json
{
  "manifests": {
    "ui.button": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "235e049d…"
    },
    "ui.alert": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "056329bb…",
      "consumer_policy": {
        "blocked": [
          {"prop": "closable", "value": true, "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"},
          {"prop": "type", "value": "success", "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"}
        ]
      }
    }
  }
}
```

يُنشئ `docara init` هذا الملف، ولا يتغير عند تحديث Docara. يتحقق البناء من تطابق
البصمات مع أوصاف المكوّنات المرفقة مع Docara. إذا غاب المكوّن عن ملف القفل
أو اختلف وصفه، يتوقف البناء.
يسمح ملف القفل في هذا الموقع بالمكوّنات التالية:
`ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`,
و`ui.progress-bar` و`ui.reference-link` و`ui.button-copy`،
وهي نفسها المتاحة للمشروع الجديد. تجد شرح حقول الملف في
[مرجع قفل Framework](/ar/reference/framework-lock/).

## الزر ui.button

```markdown
:::ui.button
{"preset":"primary","text":"متابعة","aria-label":"متابعة الإعداد"}
:::
```

النتيجة:

:::ui.button
{"preset":"primary","text":"متابعة","aria-label":"متابعة الإعداد"}
:::

يحدد `preset` تنسيقًا جاهزًا من بين `primary` و`secondary` و`tonal_on_surface`
و`outline` و`outline_on_surface` و`link` و`link_on_surface` و`on_surface`.
المعاملات الأخرى:

| المعامل | القيمة |
| --- | --- |
| `text` | نص الزر، حتى 120 محرفًا |
| `aria-label` | تسمية لقارئات الشاشة، حتى 120 محرفًا |
| `size` | `1/3` أو `1/2` أو `1` أو `2` أو `3` |
| `loading` | يعرض الزر حالة التحميل عند تحديد `true` |
| `disabled` | يعطّل الزر عند تحديد `true` |
| `native-type` | `button` أو `submit` أو `reset` |

:::ui.button
{"preset":"outline","text":"جارٍ الحفظ","loading":true,"disabled":true,"native-type":"button","aria-label":"عملية الحفظ جارية"}
:::

يُستخدم `ui.button` لتنفيذ إجراء. لإنشاء زر ينتقل
إلى صفحة أخرى استخدم [زر الرابط](/ar/components/inline/button/)
‏`:button[...]` أو كتلة [cta](/ar/components/layout/landing-blocks/#cta-زر-الإجراء).

## التنبيه ui.alert

```markdown
:::ui.alert
{"type":"info","variant":"default","title":"يتحقق البناء من المعاملات","supporting-text":"إذا كان المعامل أو قيمته غير معروفين، يتوقف البناء قبل النشر.","closable":false,"aria-label":"يتحقق البناء من المعاملات"}
:::
```

النتيجة:

:::ui.alert
{"type":"info","variant":"default","title":"يتحقق البناء من المعاملات","supporting-text":"إذا كان المعامل أو قيمته غير معروفين، يتوقف البناء قبل النشر.","closable":false,"aria-label":"يتحقق البناء من المعاملات"}
:::

| المعامل | القيمة |
| --- | --- |
| `type` | `clear` أو `info` أو `warning` أو `danger` |
| `variant` | `default` أو `flat` أو `outlined` |
| `title` | عنوان من 160 محرفًا على الأكثر |
| `supporting-text` | نص توضيحي من 500 محرف على الأكثر |
| `closable` | القيمة الوحيدة `false`، إذ لا يمكن إغلاق التنبيه على الموقع الثابت |
| `aria-label` | تسمية تقرؤها قارئات الشاشة |

:::ui.alert
{"type":"warning","variant":"outlined","title":"تحقّق من عنوان الفهرس","supporting-text":"ثبّت عناوين الموارد الخارجية على مراجعة محددة بدل اسم الفرع.","closable":false,"aria-label":"تحقّق من عنوان الفهرس"}
:::

لا يجيز ملف القفل هنا `type=success` أو `closable=true` لأن البيئة الثابتة
لا تدعمهما. يوقف هذا الاستدعاء البناء بالرمز
`FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME`. يعيّن Docara المعرّف `id`
تلقائيًا.

## الشارة ui.badge

وسم قصير يعرض حالة أو نوعًا أو عددًا.

```markdown
:::ui.badge
{"text":"مدفوع","status":"success"}
:::
```

النتيجة:

:::ui.badge
{"text":"مدفوع","status":"success"}
:::

| المعامل | القيمة |
| --- | --- |
| `text` | نص الشارة، حتى 80 محرفًا |
| `status` | الحالة التي تدل عليها الشارة، مثل `info` أو `success` أو `warning` أو `error` |
| `appearance` | `tonal` (الافتراضي) أو `outline` أو `main`. يقتصر `main` على العدّاد ذي الحالة `error` |
| `scheme` | `neutral` أو `primary` أو `secondary` أو `tertiary` أو `on-surface` |
| `size` | `1/3` (الافتراضي) أو `1/2` أو `1` |
| `line` | ارتفاع السطر، `1/2` أو `1` أو `2` أو `text`، للحفاظ على ارتفاع سطر الجدول أو النص المحيط |
| `activity` | سير العمل: `running` أو `waiting` أو `done` أو `stopped` أو `failed` أو `paused` أو `queued`. تعرض الشارة الأيقونة والنص بلغة الصفحة تلقائيًا |
| `icon`، `icon-position` | اسم الأيقونة وموضعها، `start` أو `end` |
| `icon-only` | عند `true` تظهر الأيقونة وحدها ويبقى النص متاحًا لقارئات الشاشة |
| `tight` | يقلل `true` الحشو في الأماكن الضيقة |
| `aria-label` | تسمية لقارئات الشاشة، حتى 120 محرفًا |

:::ui.badge
{"text":"PHP 8.4","appearance":"outline","scheme":"on-surface","size":"1/2"}
:::

:::ui.badge
{"activity":"running"}
:::

لإضافة شارة داخل سطر نصي، استخدم
[شارة Docara](/ar/components/inline/badge/) ‏`:badge[...]`.

## الوسم ui.tag

يميز الوسم المحتوى بكلمة قصيرة. يحوّل النوع `checkbox` الوسم إلى مفتاح تصفية
يمكن تحديده أو إلغاء تحديده بالنقر.

```markdown
:::ui.tag
{"text":"المكوّنات","kind":"checkbox","count":"12"}
:::
```

النتيجة:

:::ui.tag
{"text":"المكوّنات","kind":"checkbox","count":"12"}
:::

| المعامل | القيمة |
| --- | --- |
| `text` | نص الشارة، حتى 80 محرفًا |
| `kind` | `default` (الافتراضي) لوسم بسيط أو `checkbox` لخيار قابل للتحديد |
| `status` | `info` أو `success` أو `warning` أو `error` |
| `appearance` | `default` أو `outline` أو `ghost` |
| `size` | `1/3` أو `1/2` (الافتراضي) أو `1` أو `2` أو `3` |
| `height` | `low` أو `default` أو `high` أو `highest` |
| `inline` | يُدرج `true` الوسم ضمن سطر عنصر آخر |
| `count` | عدد بعد النص، مثل `12` أو `99+` |
| `disabled` | يعطّل الوسم عند تحديد `true` |
| `aria-label` | تسمية تقرؤها قارئات الشاشة |

:::ui.tag
{"text":"PHP 8.4","appearance":"outline"}
:::

لا تحتاج هذه الصفحة إلى الوسوم التي تفتح قائمة أو تُحذف بزر الإغلاق.
لا يوجد في الموقع الثابت معالج لتنفيذ هذه الإجراءات، لذلك لا يقبلها
Docara.

## التلميح ui.tooltip

يعرض هذا المكوّن فقاعة التلميح من الإطار، بما فيها نص قصير وسطر ثانٍ
واختصار لوحة المفاتيح. تظهر هنا منفردة من دون العنصر الذي يظهر التلميح
فوقه عادةً.

```markdown
:::ui.tooltip
{"text":"نسخ العنوان","shortcut":"mod+c","arrow":"top-center"}
:::
```

النتيجة:

:::ui.tooltip
{"text":"نسخ العنوان","shortcut":"mod+c","arrow":"top-center"}
:::

| المعامل | القيمة |
| --- | --- |
| `text` | النص الرئيسي، حتى 160 محرفًا |
| `supporting-text` | السطر الثاني، حتى 300 محرف |
| `shortcut` | اختصار لوحة المفاتيح، مثل `mod+c` أو `shift+/` |
| `appearance` | `dark` (الافتراضي) أو `light` |
| `arrow` | موضع رأس السهم: `none` (الافتراضي) أو `top-center` أو `bottom-center` أو `inline-start` أو `inline-end` أو `bottom-inline-start` أو `bottom-inline-end` |

للتلميحات حجم موحد في SIMAI Framework. لا يقبل البناء
المعامل `size` لهذا المكوّن ويتوقف بالخطأ
`FRAMEWORK_PROP_UNKNOWN`.

:::ui.tooltip
{"text":"مسودة","supporting-text":"لا يرى هذه الصفحة أحد سواك.","appearance":"light","arrow":"inline-start"}
:::

## الصورة الرمزية ui.avatar

تمثّل الصورة الرمزية شخصًا أو مؤسسة وتعرض أحرف الاسم الأولى أو أيقونة،
مع شارة في الزاوية.

```markdown
:::ui.avatar
{"heading":"سارة ناصر","hue":"auto","status":"online"}
:::
```

النتيجة:

:::ui.avatar
{"heading":"سارة ناصر","hue":"auto","status":"online"}
:::

| المعامل | القيمة |
| --- | --- |
| `heading` | الاسم الذي تأتي منه الأحرف الأولى والتسمية الخاصة بقارئات الشاشة |
| `text` | أحرف تعرضها بدل الأحرف المستخرجة من الاسم، حتى 8 محارف |
| `icon` | أيقونة بدل الأحرف، مثلًا لبوت أو خدمة |
| `size` | `1/4` أو `1/3` أو `1/2` أو `1` (الافتراضي) أو `2` أو `3` |
| `shape` | `circle` (الافتراضي) لشخص أو `square` لمؤسسة أو مشروع أو مجموعة |
| `hue` | لون الأحرف الأولى. تستخرجه `auto` من الاسم أو يمكنك تحديد لون مثل `red` أو `teal` أو `indigo` |
| `status` | شارة الزاوية، وقيمها `online` أو `away` أو `offline` أو `company` أو `verified` أو `none` |
| `badge-count`، `badge-dot` | عداد أو نقطة على الصورة الرمزية |
| `line` | ارتفاع السطر عند وضع الصورة الرمزية بجانب النص. القيم `1/2` أو `1` أو `2` |
| `aria-label` | تسمية تقرؤها قارئات الشاشة |

:::ui.avatar
{"heading":"فريق التوثيق","shape":"square","hue":"indigo","status":"verified"}
:::

## شريط التقدم ui.progress-bar

يبيّن شريط التقدم مقدار العمل المنجز أو نسبة المساحة المستخدمة
من سعة معلومة مثل القرص.

```markdown
:::ui.progress-bar
{"value":40,"label":"التحميل","text-position":"top"}
:::
```

النتيجة:

:::ui.progress-bar
{"value":40,"label":"التحميل","text-position":"top"}
:::

| المعامل | القيمة |
| --- | --- |
| `value` | نسبة الإنجاز المئوية من 0 إلى 100 |
| `label` | تسمية توضح المهمة الجارية |
| `value-text` | وصف القيمة لقارئات الشاشة، مثل «3 من 8 ملفات» |
| `text-position` | موضع النسبة: `none` (الافتراضي) أو `top` فوق الشريط أو `inline-end` عند نهاية السطر |
| `status` | لون الحالة. يُستخدم لون المظهر الرئيسي عند تركه فارغًا، أو تُحدَّد `neutral` أو `info` أو `success` أو `warning` أو `error` |
| `warning-at`، `error-at` | نسبتان يتحول عند بلوغهما الشريط تلقائيًا إلى تحذير أو خطأ |
| `indeterminate` | يشير الجزء المتحرك إلى مهمة جارية لم يُعرف حجمها بعد |
| `paused` | العمل متوقف مؤقتًا |
| `meter` | يعرض نسبة استخدام سعة، مثل حصة التخزين أو مساحة القرص |
| `inline` | شريط قصير في نهاية السطر، مثل خلية جدول. يُستخدم مع `meter` |
| `size` | `1/3` أو `1/2` أو `1` (الافتراضي) أو `2` أو `3` |
| `aria-label` | تسمية تقرؤها قارئات الشاشة |

:::ui.progress-bar
{"value":83,"label":"القرص","meter":true,"warning-at":80,"error-at":95,"text-position":"top"}
:::

:::ui.progress-bar
{"label":"التحضير","indeterminate":true}
:::

## بطاقة الرابط ui.reference-link

تنقل البطاقة إلى صفحة أخرى وتعرض عنوانًا ووصفًا قصيرًا
وأيقونة للنوع. استخدمها لإبراز الرابط بشكل أوضح من رابط نصي عادي.

```markdown
:::ui.reference-link
{"label":"نموذج المكوّنات","href":"/ar/start/component-model/","text":"بدء الاستخدام"}
:::
```

النتيجة:

:::ui.reference-link
{"label":"نموذج المكوّنات","href":"/ar/start/component-model/","text":"بدء الاستخدام"}
:::

| المعامل | القيمة |
| --- | --- |
| `label` | عنوان الرابط |
| `href` | وجهة داخل الموقع (`/…` أو `./…` أو `#…`) أو عنوان خارجي يبدأ بـ `https://…` |
| `text` | توضيح قصير بجانب العنوان، مثل القسم أو المصدر أو الرقم |
| `appearance` | `card` (الافتراضي) لبطاقة مستقلة أو `inline` لرابط داخل النص أو `plain` لرابط على سطر مستقل |
| `icon` | أيقونة قبل العنوان. عند إغفالها تظهر في البطاقة أيقونة سهم |
| `target` | ‏`_self` (الافتراضي) أو `_blank` لفتح الرابط في تبويب جديد |
| `state` | حالة وجهة الرابط: `missing` للصفحة المحذوفة أو `forbidden` عند تعذر الوصول. يتعطّل الرابط في الحالتين |
| `disabled` | تعطيل الرابط |
| `size`، `line` | `1/2` أو `1` أو `2` لحجم حقل النموذج أو ارتفاع السطر، مثلًا داخل خلية جدول |
| `aria-label` | تسمية تقرؤها قارئات الشاشة |

:::ui.reference-link
{"label":"صفحة قديمة","state":"missing"}
:::

## زر النسخ ui.button-copy

ينسخ زر النسخ قيمة محددة أو نص عنصر في الصفحة، ويعرض علامة نجاح للحظة،
ويعلن النتيجة لقارئات
الشاشة.

```markdown
:::ui.button-copy
{"value":"composer require simai/docara","label":"نسخ الأمر"}
:::
```

النتيجة:

:::ui.button-copy
{"value":"composer require simai/docara","label":"نسخ الأمر"}
:::

| المعامل | القيمة |
| --- | --- |
| `value` | النص المطلوب نسخه |
| `target` | بديل لـ `value`. مرّر `#id` للعنصر الذي تريد نسخ نصه أو قيمة حقله. لا تجمعه مع `value` |
| `text` | النص الظاهر على الزر. بدونه يعرض الزر أيقونة فقط |
| `label` | وصف ما سيُنسخ لقارئ الشاشة، مثل «نسخ الأمر». القيمة الافتراضية «نسخ» |
| `size` | `1/3` أو `1/2` أو `1` (الافتراضي) أو `2` أو `3` |
| `appearance` | `ghost` (الافتراضي) أو `outline` أو `tonal` أو `plain` لأيقونة مجردة من الخلفية |
| `icon`، `success-icon` | الأيقونة قبل النقر (`content_copy`) وبعد نجاح النسخ (`check`) |
| `success-text`، `error-text` | رسالتا النجاح والخطأ المخصصتان |
| `duration` | مدة عرض النتيجة بالمللي ثانية. القيمة الافتراضية 2000 |

:::ui.button-copy
{"value":"https://docara.io/","text":"نسخ الرابط","icon":"link","appearance":"tonal"}
:::

## مكوّنات أخرى

- تتضمن حزمة Docara كذلك `ui.input` و`ui.checkbox` و`ui.dropdown` و`ui.list-item`
  (يُتاح النوع النصي فقط داخل `ui.dropdown`). تستخدم مكوّنات الموقع المخصصة
  هذه العناصر، مثل أداة إنشاء أمر التثبيت الموضحة في
  [أمثلة التوسعة](/ar/examples/extensions/). لا يمكن استدعاؤها مباشرة في Markdown
  إلا إذا أجازها ملف قفل الموقع.
- يستخدم Docara مكوّن Framework ‏(`sf-tabs`) لعرض
  [علامات التبويب](/ar/components/blocks/tabs/). لا يدعم الاستدعاء المباشر لـ `ui.tabs`.
  ولا يدعم `ui.dataview` حاليًا، فاستخدم
  [جداول Docara](/ar/authoring/markdown/#الجداول) بدلًا منه.

يعرض الأمر
`php vendor/bin/docara atlas --json` المكوّنات المتاحة في موقعك، ويعرض
`php vendor/bin/docara inspect smart ui.button --json` تفاصيل مكوّن معين.
لمعرفة بنية مكوّنات Smart أو كيفية كتابة مكوّن خاص بك، راجع
[مكوّنات Smart في Docara](/ar/development/smart-components/).

## الأخطاء

يوقف الاستدعاء غير الصالح عملية البناء. من الأخطاء الشائعة:

| الرمز | السبب |
| --- | --- |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | المعاملات ليست JSON صالحًا |
| `FRAMEWORK_PROP_UNKNOWN` | لم يعرّف المكوّن هذا المعامل |
| `FRAMEWORK_PROP_ENUM_INVALID` | القيمة ليست ضمن القيم المسموح بها |
| `FRAMEWORK_PROP_MANAGED` | يعيّن Docara المعامل تلقائيًا، مثل `id` |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | يحظر ملف القفل استخدام القيمة في الموقع الثابت |

لمعرفة أسباب جميع الرموز وطرق التصحيح، راجع
[أخطاء الصفحات](/ar/reference/errors/content/#المكوّنات-ومعاملاتها).
