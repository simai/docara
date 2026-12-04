---
noindex: true
---

# كيف بُنيت الصفحة الرئيسية؟

تعرّف الصفحة الرئيسية الزائر بمنتج Docara وتتيح له الدخول إلى التوثيق. وهي تجمع بين Markdown العادي ومكوّنات Docara ذات الأنواع المحدّدة وأصناف الأدوات المساعدة في SIMAI Framework.

:::cta
[افتح الصفحة الرئيسية](/ar/)
:::

## الكتل المستخدمة

:::features
- :icon[web]{size=2 container=square variant=tonal scheme=primary} **واجهة الصفحة والإجراءات.** يوضح النص في وسط الواجهة لمن صُمّم Docara ويوجّه القارئ إلى دليل البدء السريع. يُرسم التأثير في الخلفية خلف النص مباشرةً، لذلك يمكن ترجمة الصفحة من دون استبدال الصورة.
- :icon[code]{size=2 container=square variant=tonal scheme=primary} **الشيفرة وبطاقات المزايا.** تعرض بضعة أوامر كيفية إنشاء الموقع الأول. وتوضح البطاقات، بأيقونات Material Symbols، ما يميّز Docara وما يقدّمه عند التثبيت.
- :icon[help]{size=2 container=square variant=tonal scheme=primary} **التفاصيل والدعوة الختامية.** تتيح الأسئلة القابلة للتوسيع للقارئ الاطلاع على إجابات عن تساؤلاته، وتعرض الكتلة الأخيرة إجراءً واحدًا.
:::

لا تحتوي صور الصفحة الرئيسية على نص. لوضع أيقونة فوق عنوان بطاقة في كتلة `features`، ابدأ عنصر القائمة بالمكوّن `:icon[...]` كما في هذا المثال:
`- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **العنوان.** النص.`

ملف Markdown للصفحة الرئيسية بالعربية هو `content/ar/index.md`. راجع [واجهة الصفحة](/ar/components/layout/hero/) و[كتلة التفاصيل](/ar/components/blocks/details/) لمعرفة كيفية إعداد المقدمة والأسئلة القابلة للتوسيع. وتشرح صفحة [تأثيرات الخلفية](/ar/components/layout/effects/) طريقة تحريك الخلفية. للاطّلاع على أمثلة حيّة للكتل `features` و`showcase` و`promo` و`columns` و`cta`، افتح [كتل صفحة الهبوط](/ar/components/layout/landing-blocks/). تجد بقية المكوّنات في [دليل المكوّنات](/ar/components/).
