---
description: "رموز أخطاء صفحات Markdown وأسبابها وطرق إصلاحها، من ترويسة الصفحة والكتل ومعاملات المكوّنات إلى الصور والروابط وجدول المحتويات."
---

# أخطاء الصفحات وMarkdown

تخص هذه الأخطاء صفحة واحدة. يبيّن الشرح الذي يلي الرمز عادة مسار الملف ورقم السطر. للاطلاع على طريقة كتابة الكتل، راجع [Markdown](/ar/authoring/markdown/) و[دليل المكوّنات](/ar/components/).

## ترويسة الصفحة (front matter)

ترويسة الصفحة كتلة بين سطرين يحتوي كل منهما على `---` في بداية الملف. يقبل Docara المفاتيح `title` و`description` و`tags` و`draft` و`noindex` و`translation_key` و`profile` و`template` و`template_omit` و`composition_recipe` و`sources`، بمعدل مفتاح واحد في كل سطر.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `FRONT_MATTER_UNTERMINATED` | تبدأ الكتلة بالسطر `---` من دون سطر إغلاق. **الإصلاح:** أضف سطر الإغلاق `---`. |
| `FRONT_MATTER_SYNTAX_INVALID` | صيغة السطر غير صالحة، كأن يحتوي المفتاح على أحرف كبيرة أو تمتد القيمة على عدة أسطر. **الإصلاح:** اكتب مفتاحا وقيمته في كل سطر، مثل `title: مثال`. |
| `FRONT_MATTER_KEY_UNKNOWN` | المفتاح غير مدعوم. **الإصلاح:** احذفه أو انقل الإعداد إلى `<page>.page.json`. |
| `FRONT_MATTER_KEY_DUPLICATE` | ورد المفتاح مرتين. **الإصلاح:** احتفظ بنسخة واحدة. |
| `FRONT_MATTER_VALUE_EMPTY` | ليس للمفتاح قيمة أو أن النص بين علامتي الاقتباس فارغ. **الإصلاح:** أدخل قيمة أو احذف المفتاح. |
| `FRONT_MATTER_STRING_INVALID` | النص بين علامتي الاقتباس المزدوجتين ليس سلسلة JSON صالحة، أو أن النص غير المقتبس يحتوي على `[` أو `]` أو `{` أو `}`. **الإصلاح:** ضع النص بين علامتي اقتباس مزدوجتين، مثل `title: "الحقل [beta]"`. |
| `FRONT_MATTER_DRAFT_INVALID` | قيمة `draft` تختلف عن `true` و`false`. **الإصلاح:** استخدم `draft: true` أو `draft: false`. |
| `FRONT_MATTER_NOINDEX_INVALID` | قيمة `noindex` تختلف عن `true` و`false`. **الإصلاح:** استخدم `noindex: true` أو `noindex: false`. |
| `FRONT_MATTER_TAGS_INVALID` | لم تُكتب `tags` في صورة قائمة بين قوسين مربعين. **الإصلاح:** استخدم `tags: [ui, status]`. |
| `FRONT_MATTER_TAG_INVALID` | يحتوي الوسم على أحرف كبيرة أو مسافات أو رموز أخرى غير مقبولة. **الإصلاح:** استخدم حروفا صغيرة من أي أبجدية أو أرقاما أو `.` أو `_` أو `-`، مثل `tags: [نشر, i18n]`. |
| `FRONT_MATTER_TAG_DUPLICATE` | تكرر الوسم. **الإصلاح:** احذف التكرار. |
| `FRONT_MATTER_TRANSLATION_KEY_INVALID` | قيمة `translation_key` ليست معرّفا بأحرف صغيرة. **الإصلاح:** استخدم حروفا لاتينية صغيرة أو أرقاما أو `.` أو `_` أو `-`، مثل `start.install`. |
| `FRONT_MATTER_PROFILE_INVALID` | ملف تعريف الصفحة غير معروف. **الإصلاح:** اختر أحد الملفات التالية: `landing` أو `article` أو `tutorial` أو `how_to` أو `reference` أو `explanation`. |
| `FRONT_MATTER_TEMPLATE_INVALID` | لا تمثّل `template` معرّف قالب. **الإصلاح:** أدخل معرّف قالب من `docara.authoring.json` مكوّنا من حروف لاتينية صغيرة أو أرقام أو `_` أو `-`. |
| `FRONT_MATTER_TEMPLATE_OMIT_INVALID` | قيمة `template_omit` ليست قائمة بين قوسين مربعين، أو تحتوي على معرّف غير صالح. **الإصلاح:** أدرج معرّفات أقسام القالب بهذه الصيغة: `template_omit: [classes]`. |
| `FRONT_MATTER_SOURCES_INVALID` | قيمة `sources` ليست قائمة بين قوسين مربعين، أو تحتوي على أكثر من 200 مسار. **الإصلاح:** اكتب `sources: [ui-source:src/smart/settings/index.js]`. |
| `FRONT_MATTER_SOURCE_PATH_INVALID` | مسار في `sources` مطلق، أو يحتوي على `.` أو `..` أو `\` أو جزء فارغ، أو فيه نمط `*`/`?` خارج الجزء الأخير، أو مكرّر. **الإصلاح:** اكتب المسار انطلاقا من جذره، مثل `ui-source:src/smart/settings/*.scss`، أو `docs/config.json` انطلاقا من مجلد الموقع. |
| `FRONT_MATTER_COMPOSITION_RECIPE_INVALID` | المسار في `composition_recipe` ليس مسارا نسبيا آمنا إلى ملف `.json`. **الإصلاح:** اذكر المسار انطلاقا من جذر المشروع من دون `..` أو `//`. |

## القواعد العامة للكتل

تبدأ كتلة Markdown بسطر مثل `:::name` وتنتهي بسطر `:::`.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MARKDOWN_BLOCK_UNCLOSED` | تفتقر الكتلة إلى سطر الإغلاق `:::`. **الإصلاح:** أضف `:::` بعد محتواها. تعرض الرسالة رقم سطر البداية. |
| `MARKDOWN_BLOCK_EMPTY` | أُغلقت الكتلة فور فتحها. **الإصلاح:** أضف محتوى أو احذف الكتلة. |
| `MARKDOWN_BLOCK_NESTING_UNSUPPORTED` | تحتوي الكتلة على كتلة Docara أو Smart أخرى. **الإصلاح:** انقل الكتلة الداخلية إلى الخارج. يمكنك كتابة Markdown عادي داخل الكتلة؛ وتوجد استثناءات، منها `grid` مع `card` وكتلة `columns`. |
| `MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED` | يبدأ سطر الكتلة بمسافة بادئة، كما يحدث داخل قائمة أو اقتباس. **الإصلاح:** ابدأ السطر `:::name` في المستوى الأعلى من الصفحة من دون مسافة بادئة. |
| `MARKDOWN_BLOCK_LIMIT_EXCEEDED`, `FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED` | يتجاوز عدد أسطر فتح الكتل والمكوّنات في الصفحة 64. **الإصلاح:** قسّم المحتوى إلى عدة صفحات. |
| `MARKDOWN_BLOCK_INPUT_INVALID`, `MARKDOWN_INLINE_INPUT_INVALID` | ترميز الملف ليس UTF-8. **الإصلاح:** احفظ الصفحة بترميز UTF-8. |
| `MARKDOWN_COMPONENT_ATTRIBUTES_INVALID` | صيغة السمات داخل `{...}` بعد اسم الكتلة غير صالحة. **الإصلاح:** استخدم `{name=value}` وضع القيم التي تتضمن مسافات بين علامتي اقتباس مزدوجتين. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_DUPLICATE` | ذُكرت السمة مرتين، وقد تظهر باسمها القديم والجديد معا، مثل `type` و`variant` للشارة. **الإصلاح:** احتفظ بالسمة مرة واحدة باسمها الجديد. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN` | لا تدعم الكتلة هذه السمة. **الإصلاح:** راجع قائمة السمات في صفحة الكتلة في [دليل المكوّنات](/ar/components/). |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | قيمة السمة ليست ضمن القيم المسموح بها. **الإصلاح:** اختر قيمة من وصف الكتلة. |
| `MARKDOWN_PARAMETER_DEPRECATED` | تحذير: تستخدم الصفحة اسما أو قيمة قديمة لأحد المعاملات، مثل `view` بدلا من `layout` أو `ratio=16x9` بدلا من `ratio=16/9`. يبقى المظهر كما هو، ويستمر البناء مع سطر يلخص التحذير. **الإصلاح:** شغّل `docara validate page <url>` لمعرفة رقم السطر والاسم الجديد، ثم استبدل الاسم أو القيمة. انظر القائمة الكاملة في [أسماء المعاملات القديمة](/ar/start/component-model/#أسماء-المعاملات-القديمة). |
| `PRESERVED_NOT_SHOWN` | تحذير: تحتوي الصفحة على كتلة `:::preserved`. يبقى نصها في ملف Markdown المصدري ويُستبعد من الصفحة المبنية وعنوانها ووصفها. يستمر البناء مع سطر تلخيصي. **الإصلاح:** إذا كنت تقصد الاحتفاظ بالنص بهذه الطريقة فلا يلزم إجراء. لعرضه على الموقع انقله خارج الكتلة أو احذف سطر الفتح `:::preserved` وسطر الإغلاق `:::`. يعرض الأمر `docara validate page <url>` رقم سطر كل كتلة. إذا احتوت الكتلة على كتل أخرى فاستعمل فاصلا أطول، مثل `::::preserved` للفتح و`::::` للإغلاق. |
| `MARKDOWN_RAW_HTML_FORBIDDEN` | يحتوي Markdown على وسوم HTML لا يمررها Docara إلى الصفحة. **الإصلاح:** أعد كتابة المقطع بصيغة Markdown أو اعرض الشيفرة في إطار معزول باستخدام كتلة [html](/ar/components/code-and-data/html/) أو [example](/ar/components/blocks/example/). |
| `MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID`, `MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID`, `FRAMEWORK_PLACEHOLDER_CARDINALITY_INVALID` | يطابق نص في الصفحة العلامة الداخلية التي يستخدمها Docara لتحديد موضع الكتلة. **الإصلاح:** عدّل النص قرب الكتلة. إذا تكررت المشكلة فأبلغ عنها في مستودع Docara. |

## الروابط والصور

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MARKDOWN_LINK_URL_UNSAFE`, `MARKDOWN_IMAGE_URL_UNSAFE` | يستخدم الرابط أو مسار الصورة مخطط عنوان غير آمن، مثل `javascript:` أو `data:`. **الإصلاح:** استخدم `https://` أو `mailto:` أو مسارا داخل الموقع. |
| `MARKDOWN_LOCAL_IMAGE_UNSAFE` | تعذّر العثور على الصورة ذات المسار `/assets/...`، أو أنها خارج مجلد الموقع `assets/`، أو يمر المسار عبر رابط رمزي، أو أن تنسيقها غير مدعوم. **الإصلاح:** ضع الملف في `assets/` بجوار `docara.json`. التنسيقات المقبولة هي AVIF وGIF وJPEG وPNG وSVG وWebP. |
| `MARKDOWN_LOCAL_IMAGE_CASE_MISMATCH` | لا تطابق حالة الأحرف في المسار اسم الملف، مثل `Logo.png` و`logo.png`. **الإصلاح:** صحّح المسار، إذ يتعذر فتح الصورة بهذا المسار على خادم Linux. |
| `MARKDOWN_LOCAL_IMAGE_CONTEXT_INVALID`, `MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID` | يستخدم ملف خارج مجلد محتوى اللغة صورة من `/assets/`. **الإصلاح:** استخدم هذه الصور فقط في صفحات `content/<locale>/`. |

## كتل الصفحة

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MARKDOWN_ALERT_CONTENT_REQUIRED` | كتلة التنبيه خالية من النص. **الإصلاح:** أضف نصا يشرح التنبيه. |
| `MARKDOWN_BANNER_CONTENT_REQUIRED` | الكتلة القديمة `:::banner` فارغة. **الإصلاح:** استبدلها بكتلة [alert](/ar/components/blocks/alert/) بلا عنوان وأضف النص. |
| `MARKDOWN_DETAILS_HEADING_REQUIRED` | لا تبدأ كتلة [قسم قابل للطي](/ar/components/blocks/details/) بعنوان من المستوى 2 إلى 4. **الإصلاح:** ضع عنوانا في السطر الأول ليصبح تسمية القسم القابل للطي. |
| `MARKDOWN_DETAILS_CONTENT_REQUIRED` | لا يوجد نص بعد عنوان كتلة التفاصيل. **الإصلاح:** أضف المحتوى. |
| `MARKDOWN_STEPS_ORDERED_LIST_REQUIRED` | لا تحتوي كتلة [الخطوات](/ar/components/blocks/steps/) على قائمة مرقّمة واحدة بالضبط. **الإصلاح:** اجعل الكتلة تضم قائمة واحدة بالترقيم `1.` ثم `2.` ثم `3.`. |
| `MARKDOWN_TABS_ITEMS_REQUIRED` | تضم كتلة [tabs](/ar/components/blocks/tabs/) أقل من علامتي تبويب. تتكوّن كل علامة من عنوان من المستوى 3 يليه نص. **الإصلاح:** أضف عنوانين `###` على الأقل مع محتوى لكل منهما. |
| `MARKDOWN_TABS_ITEM_INVALID` | تفتقر علامة التبويب إلى تسمية أو محتوى. **الإصلاح:** أعط كل عنوان `###` تسمية واكتب النص تحته. |
| `MARKDOWN_TABS_DEFAULT_NOT_FOUND` | يشير المعامل `default` في [tabs](/ar/components/blocks/tabs/) إلى علامة تبويب غير موجودة. تسرد الرسالة أسماء العلامات المتاحة. **الإصلاح:** أدخل تسمية إحدى العلامات أو اسمها المشتق من التسمية بأحرف صغيرة مع استبدال الرموز بشرطات. |
| `MARKDOWN_TREE_LIST_REQUIRED` | لا تضم كتلة [شجرة الملفات](/ar/components/blocks/tree/) قائمة نقطية متداخلة واحدة. **الإصلاح:** احتفظ بقائمة `-` واحدة ذات عناصر فرعية. |
| `MARKDOWN_FIGURE_IMAGE_REQUIRED` | تحتوي كتلة [رسم توضيحي](/ar/components/images-and-files/figure/) على عدد صور غير صحيح أو نص زائد. **الإصلاح:** اترك صورة واحدة، ويمكنك إضافة فقرة واحدة للتعليق عليها. |
| `MARKDOWN_MEDIA_CONTENT_REQUIRED` | تنقص كتلة [media](/ar/components/images-and-files/media/) صورة أو نص. **الإصلاح:** أضف صورة واحدة ونصا بجوارها. |
| `MARKDOWN_GRID_CARD_REQUIRED` | تحتوي كتلة [grid](/ar/components/layout/grid/) على عناصر غير كتل `card`. **الإصلاح:** ضع المحتوى داخل كتل [card](/ar/components/layout/card/). |
| `MARKDOWN_GRID_COLUMNS_MIN_CONFLICT` | تحدّد كتلة [grid](/ar/components/layout/grid/) كلا المعاملين `columns` و`min`. **الإصلاح:** اختر `columns` لعدد أعمدة ثابت أو `min` ليتكيّف عدد البطاقات مع المساحة المتاحة. |
| `MARKDOWN_DOWNLOAD_LINK_REQUIRED` | لا تحتوي كتلة [تنزيل ملف](/ar/components/images-and-files/download/) على رابط واحد بالضبط. **الإصلاح:** اترك رابطا واحدا يشير إلى الملف. |
| `MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED` | لا يذكر سطر إسناد الاقتباس مؤلفا أو مصدرا. **الإصلاح:** أضف اسم المؤلف أو المصدر. |
| `MARKDOWN_MATH_SOURCE_REQUIRED` | كتلة [الصيغ الرياضية](/ar/components/code-and-data/math/) فارغة. **الإصلاح:** أضف صيغة رياضية مكتوبة بترميز TeX. |
| `MARKDOWN_DIAGRAM_SOURCE_REQUIRED` | كتلة [المخططات](/ar/components/code-and-data/diagram/) فارغة. **الإصلاح:** أضف وصف المخطط. |
| `MARKDOWN_DIAGRAM_LABEL_EMPTY` | قيمة `label` فارغة في [المخطط](/ar/components/code-and-data/diagram/)، وهي النص البديل الذي تقرؤه قارئات الشاشة. **الإصلاح:** اكتب في `label` ما يوضحه المخطط، أو احذف المعامل ليُقرأ العنوان من `title`. |
| `MARKDOWN_DIAGRAM_SOURCE_FENCED` | أُحيطت الشيفرة داخل [المخطط](/ar/components/code-and-data/diagram/) بسياج ```` ```mermaid ````. تعرّف الكتلة المخطط بنفسها، فيتلقى المتصفح السياج كنص ويعرض خطأ Mermaid مكان الرسم. **الإصلاح:** احذف سطري ```` ``` ```` واترك تعريف المخطط وحده داخل الكتلة. |
| `MARKDOWN_HTML_FENCE_REQUIRED` | لا تحتوي كتلة [HTML معزول](/ar/components/code-and-data/html/) على كتلة شيفرة HTML واحدة بالضبط. **الإصلاح:** احتفظ بكتلة شيفرة واحدة لغتها `html`. |
| `MARKDOWN_BACKLINKS_LIMIT_INVALID` | قيمة `limit` في [backlinks](/ar/components/blocks/backlinks/) خارج النطاق 1–50. **الإصلاح:** أدخل عددا من 1 إلى 50. |
| `MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID` | يذكر `fields` في `schema_reference` حقلا غير موجود في المخطط، أو يحتوي على مسافات. **الإصلاح:** افصل أسماء حقول المستوى الأعلى بفواصل من دون مسافات، مثل `fields=reading,search`. |
| `MARKDOWN_INLINE_COMPONENT_LABEL_REQUIRED` | المكوّن المضمّن في النص، مثل `:badge[...]` أو `:kbd[...]`، فارغ. **الإصلاح:** اكتب النص بين القوسين المربعين، مثل `:kbd[Esc]`. |
| `MARKDOWN_ATLAS_FILTER_INVALID` | يحتوي مرشّح الأطلس على رموز غير مسموح بها. **الإصلاح:** افصل المعرّفات بفواصل واستخدم فيها حروفا لاتينية صغيرة أو أرقاما أو `.` أو `_` أو `-`. |

## إدراج شيفرة من ملف

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MARKDOWN_CODE_SOURCE_REQUIRED` | لم تحدّد كتلة [شيفرة من ملف](/ar/components/code-and-data/code-from-file/) السمة `src`. **الإصلاح:** ضع مسار الملف في `src`. |
| `MARKDOWN_CODE_SOURCE_UNSAFE` | المسار في `src` مطلق أو يخرج من المشروع أو يشير إلى رابط رمزي، أو أن الملف غير موجود. **الإصلاح:** حدّد مسارا إلى ملف موجود، بالنسبة إلى الصفحة. |
| `MARKDOWN_CODE_SOURCE_INVALID` | يتجاوز حجم الملف 1 ميبيبايت أو أن ترميزه ليس UTF-8. **الإصلاح:** استخدم ملفا أصغر أو حدّد المقطع المطلوب باستخدام `lines`. |
| `MARKDOWN_CODE_LINES_INVALID` | قيمة `lines` ليست بالصيغة `N` أو `N-M`. **الإصلاح:** استخدم مثلا `lines=5` أو `lines=5-12`. |
| `MARKDOWN_CODE_LANGUAGE_INVALID` | يحتوي اسم لغة تلوين الشيفرة على رموز غير مقبولة. **الإصلاح:** اكتب اسم اللغة بأحرف صغيرة، مثل `php` أو `json`. |
| `MARKDOWN_CODE_RANGE_INVALID` | تتضمن `highlight` أو `focus` في [كتلة الشيفرة](/ar/components/code-and-data/code/) رقم سطر يتجاوز طول الكتلة، أو نطاقا معكوسا أو غير رقمي؛ أو لم يبق أي سطر بين `start_after` و`end_before`. **الإصلاح:** رقّم الأسطر من بداية الكتلة وافصل الأرقام بفواصل، مثل `highlight="1,4-6"`. |
| `MARKDOWN_CODE_REGION_UNKNOWN` | لا يحتوي الملف على المنطقة المسماة في `region`، أو لم تُغلق بعلامة `#endregion`، أو لا يتضمن أي سطر النص المحدّد في `start_after` أو `end_before`. **الإصلاح:** حدّد المنطقة بالتعليقين `// #region sample` و`// #endregion sample` أو صحّح اسم المنطقة ونص العلامتين. |
| `MARKDOWN_CODE_OPTIONS_CONFLICT` | استُخدمت طريقتان لاختيار المقطع: `lines` مع `region` أو مع `start_after` و`end_before`. **الإصلاح:** احتفظ بطريقة واحدة. |

## مرجع المكوّن

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID` | قيمة `component` في [مرجع المكوّن](/ar/components/code-and-data/component-reference/) فارغة أو لا تتبع صيغة اسم الوسم. **الإصلاح:** اكتب وسما بحروف لاتينية صغيرة وأرقام مع شرطة واحدة على الأقل، مثل `component=sf-view-table`. |
| `MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID` | يشير `sections` إلى قسم مجهول أو مكرر، أو يحتوي على مسافات. **الإصلاح:** اكتب أسماء الأقسام مفصولة بفواصل بلا مسافات، واختر من `overview` و`attributes` و`events` و`methods` و`css` و`accessibility`. |
| `COMPONENT_REFERENCE_MANIFEST_MISSING` | لم يُعثر على الملف `components/<folder>/smart.manifest.json` للوسم المحدّد في `component`. اسم المجلد هو اسم الوسم بعد حذف السابقة `sf-`. **الإصلاح:** انسخ ملف بيان المكوّن إلى ذلك المجلد أو صحّح الوسم. |
| `COMPONENT_REFERENCE_MANIFEST_INVALID` | الملف `smart.manifest.json` أو `component.json` ليس كائن JSON، أو يتجاوز 4 ميغابايت، أو هو رابط رمزي، أو يصف وسما آخر في `custom_element`، أو أن أحد الحقول `inputs` أو `events` أو `methods` أو `accessibility` أو `css-variables` ليس كائنا. **الإصلاح:** استخدم ملف البيان الأصلي من إصدار المكوّن وتأكد من تطابق `custom_element` مع `component`. |
| `COMPONENT_REFERENCE_DICTIONARY_INVALID` | قاموس اللغة `component-reference.json` ليس ملف JSON صالحا، أو ينقصه `"schema": "docara.component_reference.v1"` أو `strings`، أو يحتوي على مفاتيح إضافية أو ترجمة فارغة. **الإصلاح:** احتفظ بـ `schema` و`strings` وأضف `$comment` عند الحاجة. اكتب ترجمة غير فارغة لكل نص. |
| `COMPONENT_REFERENCE_TRANSLATION_MISSING` | يفتقر قاموس اللغة إلى ترجمة نص يعرضه المكوّن من ملف البيان، وغالبا ما يحدث ذلك بعد تحديثه. تسمّي الرسالة القاموس وتعرض أول النصوص الناقصة. **الإصلاح:** أضف إلى `strings` النصوص كما ترد في البيان مع ترجماتها. مفتاح متغير CSS هو `css:<name>`. |
| `COMPONENT_REFERENCE_TRANSLATION_STALE` | يحتوي قاموس اللغة على نص لا تعرضه أي كتلة `:::component_reference` في الموقع. ربما تغيّر النص في ملف البيان أو أزيل المكوّن من الصفحات. يقتصر هذا الفحص على البناء الكامل. **الإصلاح:** احذف الإدخال أو استبدل مفتاحه بالنص الجديد من البيان. |

## التضمين والمعاينة

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MARKDOWN_EMBED_LINK_REQUIRED` | لا تحتوي كتلة [محتوى مضمّن](/ar/components/images-and-files/embed/) على رابط واحد بالضبط. **الإصلاح:** احتفظ برابط واحد للمحتوى المراد تضمينه. |
| `MARKDOWN_EMBED_LABEL_REQUIRED` | رابط التضمين بلا نص. **الإصلاح:** اكتب نص الرابط ليظهر قبل تحميل المحتوى. |
| `MARKDOWN_EMBED_URL_UNSAFE` | يستخدم رابط التضمين مخطط عنوان غير آمن. **الإصلاح:** استخدم عنوانا يبدأ بـ `https://`. |
| `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` | لا يتوافق العنوان مع المزوّد المختار أو وضع الموافقة. **الإصلاح:** استخدم عنوانا للخدمة المحددة في `provider`. تجد العناوين المقبولة في صفحة [embed](/ar/components/images-and-files/embed/). |
| `MARKDOWN_EMBED_ID_INVALID` | تحتوي قيمة `id` في كتلة التضمين على رموز غير مسموح بها. **الإصلاح:** استخدم حروفا لاتينية صغيرة وأرقاما وشرطات. |
| `MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED` | لا تحتوي معاينة صفحة الموقع على رابط واحد بالضبط. **الإصلاح:** احتفظ برابط واحد. |
| `MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED` | إطار المعاينة بلا عنوان. **الإصلاح:** أضف عنوانا تستطيع قارئة الشاشة قراءته. |
| `MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE` | يشير الرابط إلى موقع آخر أو لا يبدأ مساره من الجذر. **الإصلاح:** أدخل مسارا في الموقع نفسه يبدأ بـ `/`. |

## أمثلة الشيفرة

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED` | لا تحتوي كتلة [example](/ar/components/blocks/example/) على كتلة شيفرة. **الإصلاح:** أضف كتلة شيفرة Markdown أو كتل HTML وCSS وJavaScript. |
| `MARKDOWN_EXAMPLE_SOURCE_ONLY` | يوجد نص داخل المثال وخارج كتل الشيفرة. **الإصلاح:** انقل الشرح إلى خارج كتلة المثال. |
| `MARKDOWN_EXAMPLE_HTML_REQUIRED` | توجد شيفرة CSS أو JavaScript من دون HTML. **الإصلاح:** أضف كتلة شيفرة `html`. |
| `MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID` | يجمع المثال بين Markdown وبين HTML أو CSS أو JavaScript. **الإصلاح:** افصل المحتوى في مثالين. |
| `MARKDOWN_EXAMPLE_SOURCE_DUPLICATE` | توجد كتلتان للغة البرمجة نفسها. **الإصلاح:** ادمجهما في كتلة واحدة. |
| `MARKDOWN_EXAMPLE_LABEL_INVALID` | تسمية المثال فارغة. **الإصلاح:** اكتب تسمية أو احذف السمة. |
| `MARKDOWN_EXAMPLE_PREVIEW_INVALID` | قيمة `preview` ليست `auto` ولا `inline` ولا `sandbox`. **الإصلاح:** اختر إحدى هذه القيم الثلاث. |
| `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` | حددت `preview=inline`، لكن المثال يشغّل نصا برمجيا أو يطبق أنماطا أو يبدّل سمته عبر `theme_switch=true` أو يستهدف سطح المكتب عبر `viewport=desktop`. تحتاج هذه الحالات إلى إطار معزول. **الإصلاح:** احذف `preview=inline` أو عيّن `preview=sandbox`. |
| `MARKDOWN_EXAMPLE_ID_INVALID` | صيغة `id` للمثال في مجلد `examples/` غير صالحة. **الإصلاح:** اكتب مسارا بأحرف صغيرة داخل `examples/` وافصل أجزاءه بـ `/`. |
| `MARKDOWN_EXAMPLE_ID_BODY_CONFLICT` | يحدّد المثال `id` ويتضمن شيفرة داخل الكتلة أيضا. **الإصلاح:** اختر أحد المصدرين. |
| `MARKDOWN_EXAMPLE_SRC_UNSAFE` | عنوان الصفحة في `src` يشير إلى موقع آخر أو صيغته غير صالحة. **الإصلاح:** أدخل مسارا من جذر الموقع الحالي، مثل `/ar/demo/`. |
| `MARKDOWN_EXAMPLE_SRC_CONFLICT` | يجمع مثال الصفحة الكاملة بين `src` وأحد الخيارات `id` أو `preview` أو إعدادات السجل (`log`، `log_console`، `log_open`) أو `theme_switch` أو `viewport`. **الإصلاح:** احتفظ بـ `src` وحده. |
| `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` | للمثال `scroll=true` لكن من دون `height`: ليس للإطار ارتفاع تتمرر فيه صفحة المثال. **الإصلاح:** حدد `height` بالبكسل، مثل `height=480`، أو احذف `scroll=true`. |
| `MARKDOWN_EXAMPLE_LOG_REQUIRED` | يحدّد المثال `log_open` أو `log_console=false` مع أن السجل غير مفعّل. **الإصلاح:** سمِّ الأحداث في `log` أو فعّل `log_console=true`، وإلا فاحذف المعامل. |
| `MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID` | لا توجد علامات تبويب في مثال الصفحة الكاملة، أو توجد علامة فارغة أو مكررة، أو يظهر نص قبل أول `###`. **الإصلاح:** ابدأ الكتلة بـ `### اسم الملف` وضع كتلة `:::code` تحت كل عنوان. |
| `MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED` | استُخدم مثال بمعرّف `id` خارج سياق بناء المشروع. **الإصلاح:** ابنِ الصفحة بتشغيل `docara build` في مجلد الموقع. |
| `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` | حصل مثالان على الصفحة على المعرّف نفسه. **الإصلاح:** امنح كل مثال `id` أو تسمية مختلفة. |
| `MARKDOWN_EXAMPLE_INLINE_ID_CHECK_FAILED` | تعذّر تحليل الصفحة للتحقق من الأمثلة. **الإصلاح:** صحّح خطأ الترميز الذي أبلغ عنه البناء قرب المثال. |

## كتل الصفحات التعريفية

### Hero

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MARKDOWN_HERO_H1_REQUIRED` | لا تبدأ كتلة [الواجهة الافتتاحية](/ar/components/layout/hero/) بعنوان من المستوى الأول. **الإصلاح:** اكتب `# العنوان` في السطر الأول. |
| `MARKDOWN_HERO_DESCRIPTION_REQUIRED` | لا يوجد وصف يتكوّن من فقرة واحدة أو فقرتين. **الإصلاح:** أضف فقرة أو فقرتين بعد العنوان. |
| `MARKDOWN_HERO_STRUCTURE_INVALID` | تحتوي كتلة المقدمة على محتوى غير العنوان والفقرات وروابط الأزرار والصورة. **الإصلاح:** احذف القوائم والجداول والكتل الأخرى. |
| `MARKDOWN_HERO_LINK_REQUIRED` | الزر بلا نص. **الإصلاح:** اكتب نص الرابط. |
| `MARKDOWN_HERO_LINK_UNSAFE`, `MARKDOWN_HERO_IMAGE_UNSAFE` | يستخدم الرابط أو مسار الصورة مخطط عنوان غير آمن. **الإصلاح:** استخدم `https://` أو مسارا داخل الموقع. |
| `MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID` | توجد أكثر من صورة واحدة. **الإصلاح:** احتفظ بصورة واحدة. |
| `MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED` | حددت `media=side` أو `media=background` من دون صورة. **الإصلاح:** أضف صورة واحدة. |
| `MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN` | تحتوي كتلة المقدمة على صورة رغم تعيين `media=none`. **الإصلاح:** احذف الصورة أو عيّن `media=side`. |
| `MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE` | استُخدم `media=side` دون `layout=split`. **الإصلاح:** أضف `layout=split`. |
| `MARKDOWN_HERO_SIDE_ALT_REQUIRED` | النص البديل للصورة الجانبية فارغ. **الإصلاح:** صِف الصورة داخل `![وصف](...)`. |
| `MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN` | للصورة الخلفية نص بديل مع أنها للزينة ولا ينبغي لقارئة الشاشة قراءته. **الإصلاح:** اترك النص البديل فارغا كما في `![](...)`. |
| `MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED` | حُدّدت إعدادات الخلفية دون `media=background`. **الإصلاح:** أضف `media=background` أو احذف إعدادات الخلفية. |
| `MARKDOWN_HERO_SIDE_IMAGE_UNSAFE`, `MARKDOWN_HERO_BACKGROUND_UNSAFE` | تعذّر العثور على الصورة في `assets/` أو أن تنسيقها غير مدعوم. **الإصلاح:** ضع الملف في `assets/` واستخدم المسار `/assets/...`. |
| `MARKDOWN_HERO_SIDE_IMAGE_CASE_MISMATCH`, `MARKDOWN_HERO_BACKGROUND_CASE_MISMATCH` | تختلف حالة الأحرف في المسار عن اسم الملف. **الإصلاح:** صحّح المسار. |
| `MARKDOWN_HERO_SIDE_IMAGE_CONTEXT_INVALID`, `MARKDOWN_HERO_BACKGROUND_CONTEXT_INVALID` | يستخدم ملف خارج `content/<locale>/` صورة من `/assets/`. **الإصلاح:** استخدم كتلة المقدمة في صفحات مجلد اللغة. |
| `MARKDOWN_HERO_EFFECT_INVALID` | قيمة `effect` ليست اسم تأثير من الدليل ولا عنوانا بالصيغة `https://.../effect.json`. **الإصلاح:** اكتب اسم التأثير، مثل `aurora-curtain`. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | حُدّد `effect_theme` أو `effect_settings` أو `effect_data` دون `effect`. **الإصلاح:** أضف `effect` أو احذف هذه السمات. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | قيمة `effect_settings` ليست كائن JSON. **الإصلاح:** اكتب الإعدادات على غرار `{"speed": 0.5}`. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | لا يوجد الملف الذي يشير إليه `effect_data` في مجلد الموقع. **الإصلاح:** تحقّق من المسار بالنسبة إلى المجلد الذي يحتوي على `docara.json`. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | تعذّرت قراءة ملف `effect_data` بصيغة JSON أو تجاوز حجمه 1 ميبيبايت. **الإصلاح:** صحّح JSON أو صغّر الملف. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | قيمة `effect_data` مسار مطلق أو تتضمن `..` أو تشير إلى رابط أو إلى ملف بامتداد غير `.json`، أو أن اسم التأثير في العنوان لا يصلح قيمة لـ `id`. **الإصلاح:** ضع ملف `.json` في مجلد الموقع وحدّد المسار بالنسبة إليه. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | حُدّد تأثير للخلفية وصورة خلفية معا. **الإصلاح:** اختر أحدهما. |

لرموز أخطاء تأثيرات الخلفية التي تعتمد على `docara.json`، راجع [تأثيرات الخلفية](/ar/reference/errors/site/#تأثيرات-الخلفية).

### Features وlogos وCTA وshowcase وpromo وcolumns وsurface

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED` | لا تحتوي كتلة الميزات على قائمة نقطية واحدة بمستوى واحد. **الإصلاح:** اترك قائمة `-` واحدة بلا عناصر متداخلة. |
| `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` | عدد العناصر أقل من اثنين أو أكبر من ستة. **الإصلاح:** احتفظ بعنصرين إلى ستة عناصر. |
| `MARKDOWN_FEATURES_ITEM_CONTENT_INVALID` | يحتوي العنصر على أكثر من فقرة أو على محتوى غير مدعوم. **الإصلاح:** اترك فقرة نصية واحدة في العنصر. |
| `MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED` | العنصر بلا نص ظاهر. **الإصلاح:** أضف نصا. |
| `MARKDOWN_FEATURES_IMAGE_UNSAFE` | تستخدم صورة العنصر مخطط عنوان غير آمن. **الإصلاح:** استخدم `https://` أو مسارا داخل الموقع. |
| `MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED` | لا تحتوي كتلة [logos](/ar/components/images-and-files/logos/) على قائمة واحدة بمستوى واحد. **الإصلاح:** احتفظ بقائمة `-` واحدة. |
| `MARKDOWN_LOGOS_ITEM_COUNT_INVALID` | عدد الشعارات أقل من اثنين أو أكبر من اثني عشر. **الإصلاح:** احتفظ بشعارين إلى اثني عشر شعارا. |
| `MARKDOWN_LOGOS_ITEM_CONTENT_INVALID` | لا يتكوّن العنصر من فقرة واحدة. **الإصلاح:** احتفظ فيه بصورة واحدة أو برابط يحتوي على صورة. |
| `MARKDOWN_CTA_LINK_REQUIRED` | لا تحتوي كتلة الدعوة إلى إجراء على رابط نصي واحد بالضبط. **الإصلاح:** احتفظ برابط واحد يظهر في صورة زر. |
| `MARKDOWN_CTA_LINK_UNSAFE` | يستخدم الرابط مخطط عنوان غير آمن. **الإصلاح:** استخدم `https://` أو مسارا داخل الموقع. |
| `MARKDOWN_SHOWCASE_HEADING_REQUIRED`, `MARKDOWN_PROMO_HEADING_REQUIRED` | لا تبدأ الكتلة بعنوان من المستوى المطلوب. **الإصلاح:** اكتب العنوان في السطر الأول. |
| `MARKDOWN_SHOWCASE_STRUCTURE_INVALID`, `MARKDOWN_PROMO_STRUCTURE_INVALID` | تحتوي الكتلة على محتوى غير الفقرات والروابط وصورة واحدة في النهاية. **الإصلاح:** احذف المحتوى الزائد وضع الصورة في النهاية. |
| `MARKDOWN_SHOWCASE_DESCRIPTION_REQUIRED`, `MARKDOWN_PROMO_DESCRIPTION_REQUIRED` | تنقص الكتلة فقرة وصفية. **الإصلاح:** أضف فقرة بعد العنوان. |
| `MARKDOWN_SHOWCASE_IMAGE_REQUIRED`, `MARKDOWN_PROMO_IMAGE_REQUIRED` | تنقص الكتلة صورة. **الإصلاح:** أضف صورة في السطر الأخير من الكتلة. |
| `MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED` | النص البديل للصورة فارغ. **الإصلاح:** اكتب وصفا للصورة. |
| `MARKDOWN_SHOWCASE_IMAGE_UNSAFE`, `MARKDOWN_PROMO_IMAGE_UNSAFE`, `MARKDOWN_SHOWCASE_LINK_UNSAFE`, `MARKDOWN_PROMO_LINK_UNSAFE` | تستخدم الصورة أو الرابط مخطط عنوان غير آمن. **الإصلاح:** استخدم `https://` أو مسارا داخل الموقع. |
| `MARKDOWN_SHOWCASE_LINK_REQUIRED`, `MARKDOWN_PROMO_LINK_REQUIRED` | الرابط بلا نص. **الإصلاح:** اكتب نص الرابط. |
| `MARKDOWN_COLUMNS_REGION_COUNT_INVALID` | تضم كتلة الأعمدة أقل من عمودين أو أكثر من أربعة. **الإصلاح:** قسّم المحتوى إلى 2–4 أجزاء. |
| `MARKDOWN_COLUMNS_SEPARATOR_INVALID` | لم تُفصل الأعمدة بسطر `---` يسبقه ويتبعه سطر فارغ. **الإصلاح:** ضع `---` وحده بين العمودين واترك سطرا فارغا قبله وبعده. |
| `MARKDOWN_COLUMNS_REGION_EMPTY` | أحد الأعمدة فارغ. **الإصلاح:** أضف إليه نصا أو قلّل عدد الأعمدة. |
| `MARKDOWN_COLUMNS_RATIO_MISMATCH` | عدد الحصص في `ratio` لا يساوي عدد الأعمدة، مثل `ratio=2/1/1` لعمودين. **الإصلاح:** عيّن حصة لكل عمود، مثل `ratio=2/1`، أو احذف المعامل. |
| `MARKDOWN_CONTAINER_WIDTH_REQUIRED` | تفتقر كتلة [container](/ar/components/layout/columns/#عرض-الكتلة) إلى `width`. **الإصلاح:** عيّن جزءا من العرض، مثل `width=1/2`، أو استخدم `width=full`. |
| `MARKDOWN_CONTAINER_ALIGN_INVALID` | يتعذر توسيط كتلة `container` بعرض `1/4` أو `3/4` لأن المساحة المتبقية من الأعمدة الاثني عشر لا تنقسم بالتساوي. **الإصلاح:** اختر `1/3` أو `1/2` أو `2/3`، أو حاذ الكتلة إلى بداية السطر أو نهايته باستخدام `align=start` أو `align=end`. |
| `MARKDOWN_CONTAINER_CONTENT_REQUIRED` | لا تحتوي كتلة `container` على محتوى ظاهر. **الإصلاح:** أضف نصا أو كتلة بداخلها، أو احذف الكتلة الفارغة. |
| `MARKDOWN_SURFACE_CONTENT_REQUIRED` | كتلة [السطح](/ar/components/layout/surface/) فارغة. **الإصلاح:** أضف محتوى. |
| `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` | حُدد موضع الخلفية من دون `background_image`. **الإصلاح:** أضف `background_image` أو احذف إعدادات الموضع. |
| `MARKDOWN_SURFACE_OVERLAY_REQUIRED` | استُخدم `overlay_strength` مع `overlay=none`. **الإصلاح:** عيّن `overlay=light` أو `overlay=dark`. |
| `MARKDOWN_SURFACE_BACKGROUND_UNSAFE`, `MARKDOWN_SURFACE_BACKGROUND_CASE_MISMATCH`, `MARKDOWN_SURFACE_BACKGROUND_CONTEXT_INVALID` | تعذّر العثور على صورة الخلفية في `assets/`، أو اختلفت حالة الأحرف في المسار، أو كانت الصفحة خارج `content/<locale>/`. **الإصلاح:** ضع الملف في `assets/` وحدّد مساره الدقيق بالصيغة `/assets/...`. |

## المكوّنات السطرية: الأيقونة والشارة والزر والمفتاح

تُكتب المكوّنات السطرية داخل الفقرة، مثل `:icon[search]{...}` و`:badge[نص]{...}` و`:button[نص]{...}` و`:kbd[Esc]`. تبيّن صفحة كل مكوّن معاملاته: [الأيقونة](/ar/components/inline/icon/) و[الشارة](/ar/components/inline/badge/) و[زر الرابط](/ar/components/inline/button/) و[المفتاح](/ar/components/inline/kbd/).

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `CONTENT_COMPONENT_ICON_UNKNOWN` | لا تضم مجموعة Material Symbols المرفقة مع Docara أيقونة بهذا الاسم. والسبب الشائع هو خطأ إملائي مثل `:icon[setings]` بدلا من `:icon[settings]`. **الإصلاح:** ابحث عن الاسم في [قائمة أسماء الأيقونات](/ar/components/inline/icon/#جميع-أسماء-الأيقونات) وصحّحه. |
| `CONTENT_COMPONENT_SLOT_INVALID` | يحتوي اسم الأيقونة على أحرف كبيرة أو مسافات أو رموز أخرى، مثل `:icon[Search]`. **الإصلاح:** استخدم حروفا لاتينية صغيرة أو أرقاما أو `_`، مثل `check_circle`. |
| `CONTENT_COMPONENT_PROP_UNKNOWN` | لا يقبل المكوّن هذا المعامل، مثل `:kbd[Esc]{size=1}`. **الإصلاح:** احذفه أو صحّح اسمه بالرجوع إلى صفحة المكوّن. |
| `CONTENT_COMPONENT_PROP_INVALID` | قيمة المعامل غير مسموح بها، مثل `:icon[search]{weight=bold}`، أو أن الزر يفتقر إلى `href` آمن. **الإصلاح:** اختر قيمة من صفحة المكوّن. |
| `CONTENT_COMPONENT_PROP_COMBINATION_INVALID` | كل معامل صالح بمفرده، لكن التركيبة غير مدعومة، مثل `:icon[search]{variant=main}` دون حاوية. **الإصلاح:** أضف `container=square` أو `container=circle` أو احذف `variant`. |
| `CONTENT_COMPONENT_ICON_CATALOG_INVALID` | ملفات مجموعة الأيقونات في نسخة Docara المثبتة تالفة أو غير متوافقة فيما بينها. **الإصلاح:** أعد تثبيت Docara عبر Composer. إذا تكررت المشكلة فأبلغ عنها في مستودع Docara. |

## المكوّنات ومعاملاتها

تُستدعى مكوّنات SIMAI Framework بكتل تُكتب معاملاتها بصيغة JSON. تجد قائمة معاملات كل مكوّن في صفحته ضمن [دليل المكوّنات](/ar/components/).

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `FRAMEWORK_COMPONENT_UNSUPPORTED` | المكوّن غير موجود في دليل هذا الإصدار من Docara. **الإصلاح:** اختر مكوّنا من الدليل وتجنّب استبداله بعنصر HTML مشابه. |
| `FRAMEWORK_COMPONENT_ID_INVALID` | كُتب اسم المكوّن خطأ. **الإصلاح:** انسخ الاسم من صفحة المكوّن. |
| `FRAMEWORK_DIRECTIVE_UNCLOSED` | كتلة المكوّن غير مغلقة. **الإصلاح:** أضف سطر الإغلاق. |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | معاملات المكوّن ليست بصيغة JSON صالحة. **الإصلاح:** تحقّق من علامات الاقتباس والفواصل. |
| `FRAMEWORK_DIRECTIVE_PROPS_INVALID` | لم تُكتب المعاملات في صورة كائن `{...}`. **الإصلاح:** ضع المعاملات بين قوسين معقوفين. |
| `FRAMEWORK_DIRECTIVE_NESTING_UNSUPPORTED` | المكوّن متداخل في مكوّن أو كتلة أخرى. **الإصلاح:** انقله إلى المستوى الأعلى من الصفحة. |
| `FRAMEWORK_DIRECTIVE_INDENTATION_UNSUPPORTED` | تبدأ كتلة المكوّن بمسافة بادئة. **الإصلاح:** احذف المسافة البادئة. |
| `FRAMEWORK_DIRECTIVE_MARKDOWN_INVALID` | ترميز الصفحة ليس UTF-8. **الإصلاح:** احفظ الملف بترميز UTF-8. |
| `FRAMEWORK_PROP_UNKNOWN` | لا يقبل المكوّن هذا المعامل. تذكر الرسالة الاسمين بالصيغة `component:parameter`. **الإصلاح:** احذف المعامل أو صحّح اسمه. |
| `FRAMEWORK_PROP_REQUIRED` | لم تُحدّد قيمة لمعامل إلزامي. **الإصلاح:** أضف المعامل. |
| `FRAMEWORK_PROP_MANAGED` | يعيّن Docara هذا المعامل تلقائيا، مثل المعرّف. **الإصلاح:** احذفه من استدعاء المكوّن. |
| `FRAMEWORK_PROP_TYPE_INVALID` | نوع القيمة غير صحيح، كسلسلة نصية بدلا من عدد. **الإصلاح:** استخدم النوع المتوقّع الموضّح في الرسالة. |
| `FRAMEWORK_PROP_ENUM_INVALID` | القيمة ليست ضمن القيم المسموح بها. **الإصلاح:** اختر قيمة من صفحة المكوّن. |
| `FRAMEWORK_PROP_MINIMUM_INVALID`, `FRAMEWORK_PROP_MAXIMUM_INVALID` | العدد أصغر من الحد الأدنى أو أكبر من الحد الأقصى. **الإصلاح:** أدخل عددا ضمن النطاق المقبول. |
| `FRAMEWORK_PROP_MIN_LENGTH_INVALID`, `FRAMEWORK_PROP_MAX_LENGTH_INVALID` | النص أقصر أو أطول مما يسمح به المعامل. **الإصلاح:** اختصره أو أضف إليه. |
| `FRAMEWORK_PROP_PATTERN_INVALID` | لا يتطابق النص مع الصيغة المطلوبة للمعامل. **الإصلاح:** راجع الصيغة في صفحة المكوّن. |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | يحظر ملف الموقع `simai-framework.lock.json` قيمة المعامل لأن الموقع الثابت لا يدعمها، مثل `"closable": true` أو `"type": "success"` في `ui.alert`. تذكر الرسالة الاسمين بالصيغة `component:parameter`. **الإصلاح:** اختر قيمة أخرى. راجع قائمة القيود في صفحة [مكوّنات Smart من عائلة ui.*](/ar/components/simai-framework/smart-ui/). |
| `SMART_PROPS_INVALID` | لم تجتز معاملات مكوّن Smart التحقق. تذكر الرسالة مسار الحقل. **الإصلاح:** راجع المعاملات في وصف مكوّن Smart. |
| `TYPED_COMPONENT_UNSUPPORTED` | لا توجد كتلة Docara بهذا الاسم. **الإصلاح:** تحقّق من الاسم في [دليل المكوّنات](/ar/components/). |

## بنية الصفحة

قبل العرض يحلّل Docara الصفحة إلى كتل ويتحقق من إغلاق كل كتلة مفتوحة ووجودها في موضع مسموح به.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `DOCUMENT_TYPED_DIRECTIVE_UNCLOSED`, `DOCUMENT_COMPONENT_BLOCK_UNCLOSED`, `DOCUMENT_SMART_UNCLOSED` | تفتقر الكتلة إلى سطر الإغلاق. **الإصلاح:** أضف سطرا مثل `:::` مستخدما عدد علامات النقطتين نفسه الذي في سطر الفتح. |
| `DOCUMENT_TYPED_DIRECTIVE_NESTED_FORBIDDEN`, `DOCUMENT_COMPONENT_BLOCK_NESTED_FORBIDDEN`, `DOCUMENT_SMART_NESTED_FORBIDDEN` | توجد كتلة داخل كتلة لا تقبل التداخل. **الإصلاح:** انقل الكتلة الداخلية إلى الخارج. تقبل كتل [الشريط](/ar/components/layout/surface/) و[الشبكة](/ar/components/layout/grid/) و[البطاقة](/ar/components/layout/card/) فقط كتلا أخرى، وتبيّن صفحة كل منها الأنواع المقبولة. |
| `DOCUMENT_COMPONENT_ALIAS_UNKNOWN` | يرد بعد `:::` اسم لا يطابق أي كتلة في Docara أو مكوّن في المشروع. **الإصلاح:** راجع الاسم في [دليل المكوّنات](/ar/components/). |
| `DOCUMENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `DOCUMENT_COMPONENT_SLOT_REQUIRED` | الكتلة فارغة وتتطلب محتوى ظاهرا. **الإصلاح:** اكتب نصا داخلها أو احذفها. |
| `DOCUMENT_COMPONENT_BLOCK_CHILD_INVALID`, `DOCUMENT_IR_EXAMPLE_COMPONENT_BOUNDARY_INVALID` | يبدأ سياج الشيفرة داخل الكتلة وينتهي خارجها، أو العكس. **الإصلاح:** أغلق سياج الشيفرة قبل السطر `:::`. إذا تضمنت الشيفرة نفسها `:::` فاستخدم سياجا أطول يتكوّن من أربع علامات اقتباس معكوسة أو استخدم `~~~`. |
| `DOCUMENT_IR_CODE_BLOCK_UNCLOSED` | سياج الشيفرة غير مغلق. **الإصلاح:** أضف سطرا يتضمن العلامات نفسها التي فتحت بها السياج. |
| `DOCUMENT_IR_CODE_BLOCK_OPENING_INVALID` | سطر الفتح غير صالح: السياج أقصر من ثلاثة محارف أو يجمع بين `` ` `` و`~`. **الإصلاح:** ابدأ بثلاث علامات اقتباس معكوسة أو ثلاث علامات مد ثم اكتب اسم اللغة. |
| `DOCUMENT_IR_EXAMPLE_UNCLOSED` | تفتقر كتلة [المثال](/ar/components/blocks/example/) إلى سطر الإغلاق `:::`. **الإصلاح:** أضفه بعد آخر كتلة شيفرة في المثال. |
| `DOCUMENT_HTML_COMMENT_UNCLOSED` | التعليق الذي يبدأ بـ `<!--` غير مغلق. **الإصلاح:** أضف `-->`. |
| `DOCUMENT_DIRECTIVE_LIMIT_EXCEEDED` | تحتوي الصفحة على أكثر من 128 كتلة. **الإصلاح:** قسّمها إلى عدة صفحات. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MIN` | الشريط أو الشبكة فارغ. **الإصلاح:** أضف محتوى أو احذف الكتلة. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MAX` | تجاوز عدد العناصر الداخلية الحد الذي تقبله الكتلة، مثل أكثر من 64 بطاقة في الشريط. **الإصلاح:** وزّع المحتوى على عدة كتل. |
| `DOCUMENT_CONTAINER_CHILD_FORBIDDEN`, `DOCUMENT_CONTAINER_SMART_CHILD_FORBIDDEN` | تحتوي الكتلة على عنصر لا تقبله، مثل شريط داخل شريط أو مكوّن مشروع لم يصرّح بإمكانية تضمينه. **الإصلاح:** انقل العنصر إلى الخارج. تبيّن صفحة الكتلة العناصر التي يمكن تضمينها. |
| `DOCUMENT_CONTAINER_DEPTH_EXCEEDED` | تجاوز تداخل الكتل العمق المسموح به. **الإصلاح:** قلّل عدد المستويات. أعمق بنية متاحة هي شريط يحتوي على شبكة تحتوي بدورها على بطاقة. |
| `DOCUMENT_SMART_PROPS_JSON_INVALID` | معاملات مكوّن المشروع ليست بصيغة JSON صالحة. **الإصلاح:** تحقّق من علامات الاقتباس والفواصل. |
| `DOCUMENT_SMART_PROPS_INVALID` | لم تُكتب معاملات المكوّن في صورة كائن `{…}`. **الإصلاح:** ضع المعاملات بين قوسين معقوفين. |
| `DOCUMENT_IR_INPUT_INVALID` | تعذّرت قراءة الصفحة كنص UTF-8. **الإصلاح:** احفظ الملف بترميز UTF-8. |

## مكوّنات المشروع

توجد مكوّنات المشروع في مجلد `smart/`. لاستدعاء مكوّن اكتب كتلة مثل `:::project.name` وأدخل معاملاتها بصيغة JSON. يشرح فصل [مكوّنات Smart](/ar/development/smart-components/) طريقة إنشائها.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `PROJECT_SMART_ROOT_UNSAFE` | يُعلن `docara.json` نطاق الأسماء `smart`، لكن المجلد `smart/` غير موجود أو أنه رابط رمزي. **الإصلاح:** أنشئ مجلدا عاديا باسم `smart/` في جذر المشروع. |
| `PROJECT_SMART_TREE_UNSAFE` | يحتوي مجلد `smart/` على رابط رمزي أو عنصر ليس ملفا عاديا. **الإصلاح:** استبدل الروابط بملفات فعلية. |
| `PROJECT_SMART_CONFIGURATION_INVALID` | صيغة القسم `smart` في `docara.json` غير صالحة. **الإصلاح:** استخدم `{"smart": {"namespace": "project"}}`. |
| `PORTABLE_SMART_PROPS_INVALID`, `PORTABLE_SMART_PROP_POLICY_FORBIDDEN` | لم يجتز معامل المكوّن التحقق، أو لا يُسمح بتعيينه من Markdown. تعرض الرسالة اسم المكوّن والمعامل. **الإصلاح:** قارن المعاملات بمخرجات `docara inspect smart <name> --json`. |
| `PORTABLE_SMART_VIEW_UNKNOWN`, `PORTABLE_SMART_PRESET_UNKNOWN` | لا يوفّر المكوّن طريقة العرض `view` أو الإعداد المسبق `preset` المحدد. **الإصلاح:** اختر اسما من مخرجات `docara inspect smart <name> --json` أو احذف المعامل. |
| `PORTABLE_SMART_REQUIRED_SLOT_MISSING` | أحد المواضع الإلزامية فارغ، مثل موضع خيارات القائمة المنسدلة. **الإصلاح:** أضف عناصر فرعية إلى ذلك الموضع. |
| `PORTABLE_SMART_CHILD_SLOT_FORBIDDEN`, `PORTABLE_SMART_CHILD_COUNT_INVALID`, `PORTABLE_SMART_CHILD_INVALID`, `PORTABLE_SMART_CHILDREN_INVALID`, `PORTABLE_SMART_CHILDREN_COLLISION`, `PORTABLE_SMART_SLOTS_INVALID` | العناصر الفرعية في الموضع الخطأ، أو عددها أكبر من المسموح، أو نوعها غير مدعوم، أو ذُكرت مرتين في الاستدعاء وطريقة العرض. **الإصلاح:** قارن المواضع والعناصر الفرعية بمخرجات `docara inspect smart <name> --json`. |
| `PORTABLE_SMART_PARENT_FORBIDDEN` | المكوّن متداخل في مكوّن أب لا يقبله. **الإصلاح:** انقله إلى الخارج أو اختر مكوّنا أبا مسموحا به. |
| `PORTABLE_SMART_COMPOSITION_DEPTH_EXCEEDED` | تجاوز تداخل المكوّنات العمق المسموح به. **الإصلاح:** قلّل عدد المستويات. |
| `PORTABLE_SMART_ARTIFACT_INVALID`, `PORTABLE_SMART_ARTIFACT_UNSAFE`, `PORTABLE_SMART_CONTRACT_INVALID`, `PORTABLE_SMART_PROVIDER_MISMATCH`, `PORTABLE_SMART_LEGACY_ADAPTER_INVALID` | ملفات المكوّن في `smart/<name>/` تالفة أو تخالف وصف `manifest.json` أو ليست في موقعها المتوقع. **الإصلاح:** شغّل `docara validate smart <name>` وصحّح الملف الذي يذكره الأمر. للمكوّن الجديد ابدأ بـ `docara scaffold smart <name> --dry-run`. |

## الأمثلة المشتركة من مجلد examples

يُحفَظ المثال المشترك في `examples/<path>/` ويُستدعى بكتلة `:::example {id="<path>"}`. للتفاصيل، راجع [المثال التفاعلي](/ar/components/blocks/example/#مثال-مشترك-من-المشروع).

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `PROJECT_EXAMPLES_ROOT_MISSING` | لا يوجد مجلد `examples/` في جذر المشروع. **الإصلاح:** أنشئه بجوار `docara.json`. |
| `PROJECT_EXAMPLE_NOT_FOUND` | لا يوجد مجلد مثال يطابق `id`. **الإصلاح:** تحقّق من المسار، فالقيمة `id="utilities/animation-duration"` تشير إلى `examples/utilities/animation-duration/`. |
| `PROJECT_EXAMPLE_CASE_COLLISION` | لا تطابق حالة الأحرف في `id` اسم المجلد، أو أن فيه ملفين لا يختلف اسماهما إلا بحالة الأحرف. **الإصلاح:** اكتب المسار بأحرف صغيرة وأعد تسمية الملفات المتعارضة. |
| `PROJECT_EXAMPLE_PATH_ESCAPE`, `PROJECT_EXAMPLE_PATH_INVALID` | يخرج مسار المثال من `examples/` أو يتعذر قراءة المجلد. **الإصلاح:** ضع المثال داخل `examples/` في مجلد عادي بلا روابط رمزية. |
| `PROJECT_EXAMPLE_FILE_FORBIDDEN` | إلى جانب الملفات الأساسية، يُسمح فقط بالمجلد `assets/` والنسخ اللغوية لملفات HTML وCSS وJS. استخدم في اسم الملف رمزًا معلنًا في `locales` داخل `docara.json` وانقل بقية الملفات إلى `assets/`. |
| `PROJECT_EXAMPLE_BASE_SOURCE_MISSING` | توجد نسخة لغوية مثل `index.ar.html` دون ملف أساسي. أضف `index.html` لعرضه في اللغات التي لا تملك ملف HTML خاصًا بها. |
| `PROJECT_EXAMPLE_SOURCE_INVALID` | حجم `index.html` أو `index.css` أو `index.js` أكبر من 1 ميبيبايت، أو أن ترميزه ليس UTF-8، أو أنه رابط رمزي أو صلب. **الإصلاح:** احفظه كملف عادي بترميز UTF-8 وقلّل حجمه. |
| `PROJECT_EXAMPLE_ASSET_ROOT_INVALID` | ليس `assets` في مجلد المثال مجلدا عاديا. **الإصلاح:** استبدله بمجلد عادي. |
| `PROJECT_EXAMPLE_ASSET_INVALID` | أحد ملفات `assets/` رابط أو يتجاوز حجمه 10 ميبيبايت، أو أنه ملف نصي بترميز غير UTF-8. **الإصلاح:** استخدم ملفا عاديا أصغر حجما واحفظ النص بترميز UTF-8. |
| `PROJECT_EXAMPLE_ASSET_TYPE_FORBIDDEN` | نوع أحد الملفات في `assets/` غير مدعوم. **الإصلاح:** استخدم AVIF أو CSS أو GIF أو ICO أو JPEG أو JS أو JSON أو MP3 أو MP4 أو OTF أو PDF أو PNG أو SVG أو TTF أو TXT أو WAV أو WebM أو webmanifest أو WebP أو WOFF أو WOFF2. |
| `PROJECT_EXAMPLE_ASSET_TOTAL_LIMIT` | يتجاوز الحجم الإجمالي لملفات `assets/` في مثال واحد 50 ميبيبايت. **الإصلاح:** قلّل حجم الملفات الكبيرة أو احذفها. |

## التحقق من الصفحة

يعرض الأمران `docara validate page <url>` و`docara inspect page` هذه النتائج قبل البناء.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `PAGE_LINK_TARGET_MISSING` | يشير الرابط إلى صفحة غير موجودة في هذا الموقع. **الإصلاح:** صحّح العنوان. |
| `PAGE_ASSET_MISSING` | تشير الصورة إلى ملف غير موجود. **الإصلاح:** ضع الملف في `assets/` أو صحّح المسار. |

## جدول المحتويات والبحث داخل الصفحة

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `DOCUMENT_OUTLINE_DEPTH_INVALID` | قيمة `reading.toc_depth` خارج النطاق 2–6. **الإصلاح:** أدخل عددا من 2 إلى 6. |
| `DOCUMENT_OUTLINE_HEADING_TEXT_REQUIRED` | العنوان بلا نص، كأن يتكوّن من صورة ليس لها نص بديل. **الإصلاح:** أضف نصا للعنوان أو وصفا بديلا للصورة. |
| `DOCUMENT_OUTLINE_INVALID_UTF8`, `SEARCH_TEXT_INVALID_UTF8` | تتضمن الصفحة بايتات لا تمثّل نص UTF-8 صالحا. **الإصلاح:** احفظ الملف بترميز UTF-8. |
