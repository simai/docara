---
description: "مرجع تسميات واجهة Docara في content/<locale>/lang.json، من البحث والفهرس ونسخ الشيفرة إلى التنقّل وإمكانية الوصول، مع أمثلة عربية وقيم افتراضية."
tags: [lang-json, تسميات, ترجمة, واجهة, i18n]
---

# تسميات الواجهة في lang.json

تحتفظ كل لغة بتسميات الواجهة المتكررة في ملف واحد هو `content/<locale>/lang.json`. يتضمّن الملف نصوص البحث وجدول المحتويات وزر النسخ وروابط التنقّل والتسميات التي يقرؤها قارئ الشاشة. وتبقى نصوص الصفحات وأوصاف المكوّنات في Markdown.

## إنشاء `lang.json`

فيما يلي مقتطف من ملف تسميات عربي في `content/ar/lang.json`:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "على سبيل المثال، الوراثة"
  },
  "code": {
    "copy": "نسخ",
    "copied": "تم النسخ"
  }
}
```

يحدّد `resources/schemas/lang.schema.json` المجموعات الجذرية المسموح بها لتسميات الواجهة: `accessibility` و`atlas` و`blocks` و`code` و`common` و`copy` و`effects` و`error` و`examples` و`language` و`navigation` و`reader` و`redirect` و`reference` و`search` و`set` و`shell` و`toc` و`transitions`. تختص `examples` بواجهة الأمثلة، مثل زر معاينة المثال بأحجام مختلفة. وتوفّر `blocks` و`atlas` تسميات الكتل وقائمة Design Atlas عند البناء، بينما تخصّ `reference` [مرجع المكوّن](/ar/components/code-and-data/component-reference/). لا تُقبل المجموعات `pages` و`components` و`catalog`، فملفات Markdown هي مكان نصوص الصفحات وأوصاف المكوّنات.

## تعريف اللغة

حدّد في `docara.json` مجلد المحتوى وبادئة العنوان واتجاه الكتابة واللغات البديلة الصريحة في `fallbacks`:

```json
{
  "label": "العربية",
  "direction": "rtl",
  "content_root": "content/ar",
  "public_prefix": "ar",
  "fallbacks": ["en"]
}
```

هذا محتوى السجل `locales.ar` داخل `docara.json`. عندما تنقص تسمية مشتركة إلزامية من ملف اللغة العربية، يمكن لـ Docara جلبها من `content/en/lang.json` إذا عُرّفت الإنجليزية لغةً بديلة. لا تُستخدم هذه الآلية لاستبدال صفحات Markdown.

## التحقق من الموقع

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

يتحقق البناء من مخطط `lang.json` ووسوم BCP 47 وتسلسل اللغات البديلة وتوفّر التسميات التي تستخدمها الواجهة. من الأخطاء الشائعة:

- `LOCALE_FALLBACK_NOT_CONFIGURED` — لم تُسجّل اللغة البديلة في `locales`.
- `LOCALE_FALLBACK_CYCLE` — تُحيل اللغات البديلة بعضها إلى بعض في حلقة.
- `MESSAGE_NOT_FOUND` — التسمية المطلوبة مفقودة في اللغة وفي جميع بدائلها.

لا يتطلب Docara حزمة لغة مستقلة، ولا يستخدم حقلًا باسم `language_pack` أو مجلدًا باسم `languages/`.

## جميع تسميات الواجهة

تسرد الجداول التالية التسميات التي يتعرّف عليها Docara. اكتب المفتاح ككائنات متداخلة في `lang.json`: فالمفتاح `search.placeholder` يُكتب `{"search": {"placeholder": "..."}}`. تُستبدل الرموز بين الأقواس المعقوفة مثل `{count}` بقيمها عند العرض، فاحتفظ بها عند الترجمة. يقبل `search.found` نصًا واحدًا، وتصلح صيغة «عدد النتائج: {count}» لأي عدد. أمّا عدّاد نتائج مكوّن البحث فيستخدم قاموس SIMAI Framework الذي يميّز في العربية بين الصفر والمفرد والمثنى والجمع القليل والكثير وسائر الأعداد؛ مثل «لا نتائج»، و«نتيجة واحدة»، و«نتيجتان»، و«3 نتائج»، و«11 نتيجة»، و«102 نتيجة».

يستخرج الأمر `php scripts/capture-lang-reference.php` مفاتيح المرجع من شيفرة Docara حتى تشمل الجداول المفاتيح المضافة. يبيّن العمود العربي في الجداول القابلة للتخصيص قيم مشروع التوثيق العربي، والعمود الإنجليزي قيم المرجع.

<!-- docara:lang-reference:start -->

### التسميات الإلزامية

يجب توفير هذه التسميات في `lang.json` للغة أو في إحدى اللغات المحددة ضمن `fallbacks`. إذا تعذّر العثور على تسمية، يتوقف البناء بالخطأ `MESSAGE_NOT_FOUND`. لا توجد نصوص مضمّنة احتياطية لهذه المفاتيح. يكتب `docara init` القيم الإنجليزية أو الروسية عند تهيئة المشروع.

| المفتاح وموضع استخدامه | English | العربية |
| --- | --- | --- |
| `shell.skip_to_content` — رابط في بداية الصفحة للانتقال بلوحة المفاتيح إلى المحتوى | Skip to content | الانتقال إلى المحتوى |
| `navigation.open` — زر فتح قائمة التنقّل على الهاتف | Open navigation | فتح التنقل |
| `navigation.mobile_title` — عنوان قائمة التنقّل على الهاتف | Navigation | التنقل |
| `navigation.primary` — اسم القائمة الرئيسية لقارئ الشاشة | Primary | التنقّل الرئيسي |
| `navigation.sections` — اسم قائمة أقسام التوثيق الجانبية | Documentation | التوثيق |
| `navigation.title` — عنوان قائمة الأقسام | Sections | الأقسام |
| `navigation.close` — زر إغلاق قائمة التنقّل على الهاتف | Close navigation | إغلاق التنقل |
| `navigation.breadcrumbs` — اسم مسار التنقّل لقارئ الشاشة | Breadcrumbs | مسار التنقل |
| `navigation.breadcrumbs_expand` — زر إظهار مستويات المسار المخفية | Show hidden breadcrumb levels | إظهار مستويات مسار التنقل المخفية |
| `navigation.outline` — عنوان جدول محتويات الصفحة | Contents | محتويات هذه الصفحة |
| `navigation.outline_close` — زر إغلاق جدول المحتويات على الهاتف | Close page outline | إغلاق قائمة محتويات الصفحة |
| `navigation.previous_next` — اسم مجموعة روابط الصفحة السابقة والتالية | Page navigation | التنقل بين الصفحات |
| `navigation.previous` — رابط الصفحة السابقة | Previous | السابقة |
| `navigation.next` — رابط الصفحة التالية | Next | التالية |
| `navigation.expand` — بداية تسمية زر توسيع قسم من القائمة | «Expand: » | «توسيع القسم: » |
| `navigation.collapse` — بداية تسمية زر طيّ قسم من القائمة | «Collapse: » | «طي القسم: » |
| `navigation.contains_current` — عبارة تُضاف إلى اسم القسم الذي يضم الصفحة المفتوحة | , contains the current page | ، يحتوي على الصفحة الحالية |
| `language.label` — تسمية مبدّل اللغة | Language | اللغة |
| `search.open` — زر فتح البحث في التوثيق | Open documentation search | فتح البحث في التوثيق |
| `search.label` — تسمية زر البحث | Search | بحث |
| `search.title` — عنوان نافذة البحث | Search documentation | البحث في التوثيق |
| `search.close` — زر إغلاق نافذة البحث | Close search | إغلاق البحث |
| `search.query` — تسمية حقل عبارة البحث | Query | عبارة البحث |
| `search.placeholder` — النص الإرشادي في حقل البحث الفارغ | For example, inheritance | على سبيل المثال، الوراثة |
| `search.idle` — رسالة تظهر قبل إدخال عبارة البحث | Enter at least 2 characters | أدخل حرفين على الأقل |
| `search.loading` — رسالة أثناء تحميل فهرس البحث | Loading search… | جارٍ تحميل البحث… |
| `search.found` — عدد النتائج، ويُستبدل `{count}` بالعدد | Found: {count} | عدد النتائج: {count} |
| `search.empty` — رسالة البحث عند غياب النتائج | No results found | لم يتم العثور على نتائج |
| `search.error` — رسالة تعذّر تحميل البحث | Search is temporarily unavailable. Reload the page and try again. | البحث غير متاح مؤقتًا. أعد تحميل الصفحة وحاول مرة أخرى. |
| `search.navigate` — تلميح لوحة المفاتيح للتنقّل بين النتائج | navigate | التنقّل بين النتائج |
| `search.open_result` — تلميح لوحة المفاتيح لفتح النتيجة | open | فتح النتيجة المحددة |
| `search.dismiss` — تلميح لوحة المفاتيح لإغلاق البحث | close | إغلاق |
| `reader.open` — زر فتح لوحة إعدادات القراءة | Open reading settings | فتح إعدادات القراءة |
| `reader.close` — زر إغلاق لوحة الإعدادات | Close reading settings | إغلاق إعدادات القراءة |
| `reader.theme_title` — اسم إعداد المظهر | Theme | السمة |
| `reader.theme_description` — شرح إعداد المظهر | Choose a light or dark appearance. | اختر المظهر الفاتح أو الداكن. |
| `reader.theme_system` — خيار اتّباع مظهر النظام | Use system setting | استخدام إعداد النظام |
| `reader.theme_light` — خيار المظهر الفاتح | Light | فاتح |
| `reader.theme_dark` — خيار المظهر الداكن | Dark | داكن |
| `reader.saved` — تأكيد الحفظ، حيث `{setting}` اسم الإعداد و`{value}` قيمته | Saved: {setting} — {value}. | تم الحفظ: {setting} — {value}. |
| `reader.applied_not_saved` — تنبيه عند تطبيق الإعداد وتعذّر حفظه في المتصفح | The setting was applied. The browser did not allow the choice to be saved. | تم تطبيق الإعداد. لم يسمح المتصفح بحفظ الاختيار. |
| `reader.restored` — رسالة تأكيد استعادة الإعدادات | The site settings have been restored. | تمت استعادة إعدادات الموقع. |
| `redirect.title` — عنوان صفحة إعادة التوجيه | Page moved | تم نقل الصفحة |
| `redirect.message` — نص صفحة إعادة التوجيه | The page address has changed. | تم تغيير عنوان الصفحة. |
| `redirect.link` — رابط العنوان الجديد في صفحة إعادة التوجيه | Open the current page | فتح الصفحة الحالية |

### التسميات الاختيارية

إذا لم يوجد المفتاح في `lang.json`، يستخدم Docara النص المضمّن. تتوفر لهذه التسميات قيم روسية للغة الروسية، وتُستخدم الإنجليزية في اللغات التي لا تملك قيمًا خاصة بها.

| المفتاح وموضع استخدامه | English | العربية |
| --- | --- | --- |
| `code.copy` — زر نسخ الشيفرة | Copy | نسخ |
| `code.copied` — تأكيد نجاح النسخ | Copied | تم النسخ |
| `code.plain` — تسمية كتلة الشيفرة عندما لا تُحدَّد لغة البرمجة | Code | شيفرة |
| `code.wrap` — زر تفعيل التفاف أسطر الشيفرة الطويلة | Wrap source lines | التفاف أسطر الشيفرة |
| `code.unwrap` — زر إلغاء التفاف أسطر الشيفرة | Keep original source lines | عرض أسطر الشيفرة بطولها الأصلي |
| `code.added` — وصف ينطقه قارئ الشاشة قبل سطر مضاف | added | سطر مضاف |
| `code.removed` — وصف ينطقه قارئ الشاشة قبل سطر محذوف | removed | سطر محذوف |
| `navigation.repository` — تسمية أيقونة المستودع في الترويسة | Source repository | مستودع الشيفرة المصدرية |
| `effects.pause` — زر إيقاف حركة خلفية Hero مؤقتًا | Pause background animation | إيقاف حركة الخلفية مؤقتًا |
| `effects.play` — زر تشغيل حركة خلفية Hero | Play background animation | تشغيل حركة الخلفية |
| `effects.skip` — رابط لتخطّي مشهد Hero بلوحة المفاتيح عند استخدام `layout=stage` | Skip the scene | تخطّي المشهد |
| `examples.example` — تسمية المثال التفاعلي | Example | مثال |
| `examples.viewer` — زر اختبار المثال بأحجام عرض مختلفة | Check responsive preview | معاينة المثال بأحجام شاشة مختلفة |
| `examples.viewer_exit` — زر الخروج من معاينة أحجام العرض | Exit responsive preview | إنهاء معاينة المثال |
| `examples.viewer_dialog` — اسم نافذة المعاينة بأحجام مختلفة | Responsive example preview | معاينة المثال بأحجام شاشة مختلفة |
| `examples.desktop_scroll` — تسمية فوق مثال سطح المكتب القابل للتمرير أفقيًا | 1280 · 100 % · scroll | ١٢٨٠ · ١٠٠٪ · تمرير أفقي |
| `examples.desktop_scroll_label` — الاسم المتاح لمنطقة التمرير في مثال سطح المكتب | Example 1280 px wide, scrolls sideways | مثال بعرض ١٢٨٠ بكسل يمكن تمريره أفقيًا |
| `examples.tablet_scroll` — تسمية فوق مثال الجهاز اللوحي القابل للتمرير أفقيًا | 768 · 100 % · scroll | ٧٦٨ · ١٠٠٪ · تمرير أفقي |
| `examples.tablet_scroll_label` — الاسم المتاح لمنطقة التمرير في مثال الجهاز اللوحي | Example 768 px wide, scrolls sideways | مثال بعرض ٧٦٨ بكسل يمكن تمريره أفقيًا |
| `examples.viewport_group` — تسمية أداة تحديد عرض المعاينة | Preview width | عرض المعاينة |
| `examples.viewport_desktop` — خيار عرض سطح المكتب | Desktop | حاسوب |
| `examples.viewport_tablet` — خيار عرض الجهاز اللوحي | Tablet | جهاز لوحي |
| `examples.viewport_mobile` — خيار عرض الهاتف | Mobile | هاتف |
| `examples.log_title` — تسمية السجل أسفل المثال | Example log | سجلّ المثال |
| `examples.log_events` — علامة تبويب الأحداث في سجلّ المثال | Events | الأحداث |
| `examples.log_console` — علامة تبويب وحدة التحكم في سجلّ المثال | Console | وحدة التحكم |
| `examples.log_clear` — زر مسح سجلّ المثال | Clear the log | مسح السجلّ |
| `examples.log_collapse` — زر طيّ سجلّ المثال | Collapse the log | طي السجلّ |
| `examples.log_expand` — زر توسيع سجلّ المثال | Expand the log | توسيع السجلّ |
| `examples.log_events_empty` — رسالة علامة تبويب الأحداث عندما تكون فارغة | The example's events appear here | ستظهر أحداث المثال هنا |
| `examples.log_console_empty` — رسالة وحدة التحكم عندما تكون فارغة | The console is empty | وحدة التحكم فارغة |
| `reader.font_size_title` — اسم إعداد حجم الخط | Font size | حجم الخط |
| `reader.font_size_description` — شرح إعداد حجم الخط | Changes the size of the whole documentation interface. | يغيّر حجم الخط في واجهة التوثيق بأكملها. |
| `reader.font_size_small` — خيار الخط الصغير | Small | صغير |
| `reader.font_size_normal` — خيار الخط العادي | Normal | عادي |
| `reader.font_size_large` — خيار الخط الكبير | Large | كبير |
| `reader.content_width_title` — اسم إعداد عرض الصفحة | Page width | عرض الصفحة |
| `reader.content_width_description` — شرح إعداد عرض الصفحة | Wide uses the full window and does not limit line length. | يستخدم العرض الواسع عرض النافذة بالكامل من دون تحديد طول السطر. |
| `reader.content_width_normal` — خيار عرض الصفحة العادي | Normal | عادي |
| `reader.content_width_wide` — خيار عرض الصفحة الواسع | Wide | واسع |
| `reader.density_title` — اسم إعداد كثافة الواجهة | Density | كثافة العرض |
| `reader.density_description` — شرح إعداد كثافة الواجهة | Compact makes every element one size smaller, so more fits on the screen. | يصغّر العرض المضغوط كل عنصر بمقدار درجة واحدة، فتتّسع الشاشة لمزيد من المحتوى. |
| `reader.density_normal` — خيار الكثافة العادية | Normal | عادية |
| `reader.density_compact` — خيار الواجهة المضغوطة | Compact | مضغوطة |
| `reader.color_title` — اسم إعداد لون الموقع | Colour | اللون |
| `reader.color_description` — شرح إعداد لون الموقع | The main colour of the site design. | اللون الرئيسي في تصميم الموقع. |
| `reader.color_site` — خيار استخدام اللون الذي حدّده الموقع | Site colour | لون الموقع |
| `reader.outline_hide` — زر إخفاء جدول محتويات الصفحة | Hide page contents | إخفاء قائمة محتويات الصفحة |
| `reader.outline_show` — زر إظهار جدول المحتويات بعد إخفائه | Show page contents | إظهار قائمة محتويات الصفحة |
| `reader.focus_mode` — زر تفعيل وضع القراءة | Reading mode | وضع القراءة |
| `reader.focus_mode_exit` — زر إنهاء وضع القراءة | Exit reading mode (Esc) | إنهاء وضع القراءة (Esc) |
| `reader.reset_all` — زر استعادة جميع إعدادات القراءة | Reset settings | استعادة الإعدادات الافتراضية |
| `reader.panel_title` — عنوان لوحة إعدادات القراءة | Settings | إعدادات القراءة |
| `navigation.backlinks_heading` — عنوان كتلة الروابط الواردة `:::backlinks` | Referenced by | صفحات تشير إلى هذه الصفحة |
| `navigation.backlinks_empty` — رسالة كتلة الروابط الواردة عندما لا تتوفر روابط | No backlinks yet. | لا توجد صفحات تشير إلى هذه الصفحة حتى الآن. |

### تسميات يكتبها Docara عند البناء

يمكن تخصيص هذه التسميات في `lang.json` ضمن مجموعات `error` و`language` و`blocks` و`atlas` و`examples` و`set` و`reference`. إذا غابت التسمية، يستخدم Docara القيمة المضمّنة المتاحة للغة أو القيمة الإنجليزية.

| المفتاح وموضع استخدامه | English | العربية |
| --- | --- | --- |
| `error.not_found.title` — عنوان صفحة الخطأ 404 | Page not found | تعذّر العثور على الصفحة |
| `error.not_found.message` — نص صفحة الخطأ 404 | There is no page at this address. It may have moved, or the address has a typo. | لا توجد صفحة في هذا العنوان. ربما نُقلت الصفحة أو كُتب العنوان خطأً. |
| `error.not_found.home` — رابط الصفحة الرئيسية في صفحة 404 | Go to the home page | الانتقال إلى الصفحة الرئيسية |
| `error.not_found.search` — زر البحث في صفحة 404 | Search the documentation | البحث في التوثيق |
| `language.fallback_notice` — تنبيه عند عرض الأصل مؤقتًا، مع رابط المصدر في `{source}` | This page is being translated; the original is shown ({source}). | ترجمة هذه الصفحة قيد الإعداد. تُعرض حاليًا باللغة {source}. |
| `examples.preview_title` — اسم الإطار الذي يعرض نتيجة المثال | Example result | معاينة المثال |
| `blocks.diagram` — تسمية المخطط عند غياب `title` | Diagram | مخطط |
| `blocks.math` — اسم الصيغة الرياضية لقارئ الشاشة عند غياب `label` | Mathematical formula | صيغة رياضية |
| `blocks.html` — اسم إطار مثال HTML | HTML example | مثال HTML |
| `atlas.empty` — رسالة قائمة Design Atlas الفارغة | The accepted Atlas has no entries for this filter. | لا توجد عناصر مطابقة في الأطلس المعتمد. |
| `atlas.owner` — تسمية المالك في Design Atlas | Owner | المالك |
| `atlas.namespace` — تسمية نطاق الأسماء في Design Atlas | namespace | نطاق الأسماء |
| `atlas.origin` — تسمية المصدر في Design Atlas | origin | المصدر |
| `atlas.provider` — تسمية المزوّد في Design Atlas | provider | المزوّد |
| `atlas.authoring` — تسمية طريقة إدراج العنصر في Design Atlas | authoring | وضع التأليف |
| `atlas.capabilities` — تسمية الإمكانات في Design Atlas | Capabilities | الإمكانات |
| `atlas.container` — تسمية قواعد التداخل للحاوية في Design Atlas | Container | الحاوية |
| `set.version` — اسم مجموعة المكوّنات ورقم إصدارها في التذييل (`shell.set-passport`) | {title} {version} | {title}، الإصدار {version} |
| `set.build` — اسم المجموعة ومعرّف البناء المختصر قبل تخصيص رقم إصدار | {title}, build {revision} | {title}، البناء {revision} |
| `set.framework_from` — إصدار SIMAI Framework المطلوب عندما يُحدّد الحد الأدنى | For SIMAI Framework {version} and later | متوافق مع SIMAI Framework بدءًا من الإصدار {version} |
| `set.framework` — نطاق إصدارات SIMAI Framework المطلوب عند استخدام نطاق آخر | For SIMAI Framework {range} | إصدارات SIMAI Framework المدعومة: {range} |
| `set.licence` — ترخيص المجموعة في التذييل | Licence: {licence} | الترخيص: {licence} |
| `set.source` — رابط الشيفرة المصدرية للمجموعة في التذييل | Source code | الشيفرة المصدرية |
| `set.history` — رابط سجلّ إصدارات المجموعة في التذييل | Version history | سجلّ الإصدارات |
| `reference.tag` — تسمية وسم المكوّن في مرجع `:::component_reference` | Tag | الوسم |
| `reference.summary` — تسمية الغرض من المكوّن في مرجعه | Purpose | الغرض |
| `reference.contract` — تسمية عقد المكوّن الذي يتضمّن المعرّف وإصدار ملف التعريف | Contract | العقد |
| `reference.contract_version` — معرّف العقد وإصدار ملف تعريف المكوّن | {id}, version {version} | {id}، الإصدار {version} |
| `reference.lifecycle` — تسمية مرحلة دورة حياة المكوّن | Lifecycle | دورة الحياة |
| `reference.lifecycle_experimental` — وصف مرحلة دورة الحياة `experimental` | experimental: the API may change between releases | تجريبي، وقد تتغيّر واجهة البرمجة بين الإصدارات |
| `reference.lifecycle_stable` — وصف مرحلة دورة الحياة `stable` | stable | مستقر |
| `reference.section_attributes` — عنوان قسم السمات في مرجع المكوّن | Attributes | السمات |
| `reference.section_events` — عنوان قسم الأحداث | Events | الأحداث |
| `reference.section_methods` — عنوان قسم الطرق | Methods | الطرق |
| `reference.section_css` — عنوان قسم متغيّرات CSS | CSS variables | متغيّرات CSS |
| `reference.section_accessibility` — عنوان قسم إمكانية الوصول | Accessibility | إمكانية الوصول |
| `reference.attribute` — عنوان عمود السمة | Attribute | السمة |
| `reference.values` — عنوان عمود القيم المقبولة للسمة | Values | القيم |
| `reference.default` — عنوان عمود القيمة الافتراضية | Default | القيمة الافتراضية |
| `reference.description` — عنوان عمود الوصف | Description | الوصف |
| `reference.required` — علامة السمة الإلزامية | required | مطلوب |
| `reference.empty` — تسمية السلسلة النصية الفارغة كقيمة | empty | فارغ |
| `reference.event` — عنوان عمود الحدث | Event | الحدث |
| `reference.detail` — عنوان عمود بيانات الحدث في `detail` | Data in detail | محتوى detail |
| `reference.former_events` — عبارة تسبق الأسماء القديمة للأحداث التي تُرسل أيضًا | Former names, still sent after the current event with the same detail: | بعد إطلاق الأحداث الحالية، تُطلق أيضًا الأحداث التالية بأسمائها السابقة وبمحتوى detail نفسه. |
| `reference.method` — عنوان عمود الطريقة | Method | الطريقة |
| `reference.returns` — عنوان عمود القيمة التي تعيدها الطريقة | Returns | القيمة المُعادة |
| `reference.variable` — عنوان عمود متغيّر CSS | Variable | المتغيّر |
| `reference.type` — عنوان عمود نوع متغيّر CSS | Type | النوع |
| `reference.role` — تسمية دور المكوّن | Role | الدور |
| `reference.accessible_name` — تسمية الاسم المتاح لقارئ الشاشة | Accessible name | الاسم الذي يقرؤه قارئ الشاشة |
| `reference.name_required` — علامة الاسم المتاح الإلزامي (`required`) | required | مطلوب |
| `reference.name_optional` — علامة الاسم المتاح الاختياري (`optional`) | optional | اختياري |
| `reference.keyboard` — تسمية مفاتيح لوحة المفاتيح | Keyboard | لوحة المفاتيح |
| `reference.focus` — تسمية سلوك التركيز | Focus | التركيز |
| `reference.none` — رسالة القسم الذي لم يُصرّح بمحتواه في ملف تعريف المكوّن | Not declared in the manifest. | لم يُصرّح به في ملف التعريف. |

### تسميات مضمّنة لا يغيّرها lang.json

يكتب Docara هذه التسميات عند البناء. لا يمكن تخصيصها في `lang.json`، فالحقل `schema` محجوز لمخطط الملف نفسه، وتخضع عبارة «أُنشئ باستخدام Docara» لقواعد الهوية البصرية. يعرض العمود العربي النص الفعلي الذي يعيده المحرّك للغة العربية، بما فيه النص الإنجليزي حيث لا تتوفر قيمة عربية مضمّنة.

| المفتاح وموضع استخدامه | English | العربية |
| --- | --- | --- |
| `examples.result_label` — تسمية نتيجة المثال الذي ينشئه `docara scaffold` | Result | Result |
| `schema.field` — عنوان عمود الحقل في مرجع الإعدادات | Field | الحقل |
| `schema.description` — عنوان عمود وصف الحقل | What it does | الوصف |
| `schema.default` — تسمية القيمة الافتراضية أسفل وصف الحقل | Default | القيمة الافتراضية |
| `schema.required` — علامة الحقل الإلزامي | required | مطلوب |
| `schema.details` — عنوان تفاصيل الحقل التقنية القابلة للتوسيع | Technical details | تفاصيل تقنية |
| `schema.type` — تسمية نوع الحقل | Type | النوع |
| `schema.scope` — تسمية مستوى الإعداد | Level | النطاق |
| `schema.validation` — تسمية قاعدة التحقق | Validation | قواعد التحقق |
| `schema.provenance` — تسمية موضع الحقل في المخطط | Schema | تعريف المخطط |
| `schema.description_missing` — الرسالة المعروضة عند غياب وصف الحقل | No description yet. | لا يوجد وصف. |
| `schema.inherited` — وصف قيمة موروثة | inherited | موروث |
| `schema.default_inherited` — وصف قيمة موروثة أو القيمة المضمّنة `{value}` عند غيابها | inherited; otherwise {value} | تُستخدم القيمة الموروثة إن وُجدت، وإلا فتُستخدم {value}. |
| `schema.path` — تسمية المسار الدقيق للحقل | Path | المسار |
| `schema.key_region` — اسم منطقة في مسار الحقل | region | المنطقة |
| `schema.key_locale` — رمز اللغة في مسار الحقل | locale | الإعدادات المحلية |
| `schema.key_any` — مفتاح اختياري الاسم في مسار الحقل | key | المفتاح |
| `branding.credit` — عبارة التعريف بـ Docara، حيث يُستبدل `{docara}` بالرابط | Made with {docara} | أُنشئ باستخدام {docara} |

### مفاتيح لا تُستخدم حاليًا

تكتب قوالب `docara init` المفاتيح `reader.appearance` و`reader.appearance_description` و`reader.help`، لكن واجهة Docara 3.x لا تعرضها حاليًا.

<!-- docara:lang-reference:end -->

## انظر أيضًا

- [موقع متعدد اللغات](/ar/authoring/multilingual-site/) — كيفية تعريف اللغات واللغات البديلة.
- [رموز أخطاء lang.json](/ar/reference/errors/site/#تسميات-الواجهة-lang-json)
- [تأثيرات الخلفية](/ar/components/layout/effects/) — تسميات زر الإيقاف المؤقت.
