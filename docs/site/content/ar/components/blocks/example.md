---
description: "عرض نتيجة تفاعلية بجانب شيفرتها، وتجربتها بعرض حاسوب أو جهاز لوحي أو هاتف، ونسخ الاستدعاء المستخدم."
---

# المثال التفاعلي

تعرض الكتلة النتيجة بجانب شيفرتها. يستطيع القارئ التنقل بين علامات التبويب وتجربة النتيجة بعروض شاشة مختلفة ونسخ الاستدعاء كما هو.

## مثال

:::example {label="معاينة المثال التفاعلي"}
```markdown
:badge[اكتملت العملية]{variant=main scheme=success size=1/2}
```
:::

## الترميز

~~~markdown
:::example {label="اسم النتيجة"}
```markdown
:badge[اكتملت العملية]{variant=main scheme=success}
```
:::
~~~

- ضع مصدر المثال داخل كتلة شيفرة: إما كتلة `markdown` واحدة، وإما كتلة `html` يمكن أن تصحبها كتلتا `css` و`javascript`.
- يضيف `label` تعليقا أسفل المثال كما في الصور، بخط صغير خافت يلتف إذا طال. تحمل علامة التبويب الأولى دائما اسم «مثال» من المفتاح `examples.example` في `lang.json`، فتظهر علامات الشيفرة بجانبها. احذف `label` للاستغناء عن التعليق.
- يمكنك الإشارة إلى مثال مشترك في المشروع باستخدام `id="…"` بدلا من كتابة المصدر. اختر طريقة واحدة فقط.
- لعرض صفحة كاملة من الموقع مع الملفات التي بُنيت منها، ضع عنوانها في `src`. راجع قسم «مثال لصفحة كاملة».

## الخيارات

### HTML وCSS وJavaScript

لإنشاء واجهة صغيرة مستقلة، اجمع HTML مع CSS وJavaScript عند الحاجة. يعمل المثال في إطار معزول دون وصول إلى صفحة التوثيق.

:::example {label="المثال التفاعلي"}
```html
<button class="example-button" type="button">اضغط</button>
<output class="example-result">اكتملت العملية</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = 'تم التنفيذ';
});
```
:::

### سجل المثال

يمكنك عرض سجل أسفل المثال يضم الأحداث ورسائل وحدة التحكم. يضغط القارئ الأزرار فيرى ما يصدره المثال دون فتح أدوات المطور. السجل جزء من إطار المثال خارج محتواه. يكون مخفيا افتراضيا.

:::example {label="الروابط" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/ar/start/"><span class="sf-button-text-container">الدليل</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#المعاملات"><span class="sf-button-text-container">المرجع</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">مراسلة</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">ليس رابطا</span></button>
</div>
```
```css
.links { display: flex; flex-wrap: wrap; gap: .75rem; }
```
```javascript
document.querySelector('.links').addEventListener('click', (event) => {
  const button = event.target.closest('[data-href]');
  if (!button) return;
  const href = button.dataset.href;
  docara.example.log('navigate', { href, text: button.textContent.trim() });
  if (href.startsWith('ftp:')) {
    console.warn('مخطط العنوان ftp: لا يفتحه المتصفح');
  } else {
    console.log('أُلغي الانتقال:', href);
  }
});
```
:::

استخدم معاملات المثال لتفعيل السجل:

~~~markdown
:::example {label="الروابط" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('أُلغي الانتقال:', href);
```
:::
~~~

- يحدد `log` أسماء الأحداث مفصولة بمسافات، مثل `log="click sf-button-press"`. يستمع Docara للأحداث عند جذر المثال قبل معالجات المثال نفسه، فيسجّل حتى الأحداث التي يوقفها المثال. يعرض السطر الوقت واسم الحدث وما يصل إلى أربعة حقول من `event.detail`، ويختصر القيم الطويلة بعلامة الحذف. للأحداث التي لا تحمل بيانات خاصة، مثل `click`، يظهر العنصر ونصه.
- يضيف `log_console=true` علامة تبويب «وحدة التحكم» لرسائل `console.log` و`console.info` و`console.warn` و`console.error` ولأخطاء المثال غير المعالجة. تتميز التحذيرات والأخطاء بلون خاص. يفعّل هذا المعامل السجل حتى دون `log`.
- يجعل `log_open=false` السجل مطويا في البداية.
- اكتب سطرا مخصصا من شيفرة المثال باستخدام `docara.example.log('submit', { plan: 'pro' })` مع اسم الحدث وبيانات اختيارية. تتاح الدالة في كل مثال فُعّل سجله.

تظهر الأسطر الجديدة في الأعلى، ويعرض عدّاد علامة التبويب عددها. يُحتفظ بآخر 200 سطر. يُفرغ زر سلة المهملات علامة التبويب المفتوحة، ويطوي السهم السجل. يظهر السجل في الإطار المعزول وفي المثال المضمّن وعند اختبار عروض الشاشات.

يمكن أيضا تفعيل السجل في المثال المضمّن، وتركه مطويا عند التحميل كما يلي:

:::example {label="مثال مضمّن" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">اضغط</span></button>
```
:::

لا يشغّل المثال المضمّن نصوصا برمجية خاصة به، لأن وجود نص برمجي ينقله إلى إطار معزول. لذلك تعرض علامة «وحدة التحكم» رسائل الصفحة كلها. وعند اختبار العرض يفتح المثال في إطار، فيعرض السجل رسائل المثال وحده.

يتوقف البناء بالخطأ `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` عند تحديد اسم حدث غير صالح أو مكرر أو أكثر من 16 اسما. يؤدي استخدام `log_open` دون `log` أو `log_console=true` إلى `MARKDOWN_EXAMPLE_LOG_REQUIRED`. تأتي تسميات السجل من مفاتيح `examples.log_*` في `lang.json`.

### سمة خاصة بالمثال

يستخدم المثال عادة سمة الصفحة، ولا تعمل مفاتيح تبديل السمة داخله لأن القارئ يختار سمة للموقع كله. لعرض مفتاح التبديل نفسه، أضف `theme_switch=true` لتتغير السمة داخل إطار المثال وحده:

:::example {label="تبديل السمة" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">تتغير السمة داخل هذا الإطار فقط.</p>
</div>
```
:::

- يفتح المثال دائما في إطار معزول يستمد سمته من الصفحة. ويتبع تغييرات سمة الصفحة إلى أن يختار القارئ سمة داخل المثال نفسه.
- تعمل مفاتيح Framework مثل `sf-button-group theme-switch` وأزرار `sf-theme-button` والدالة `SF.Loader.setTheme()` داخل الإطار. تبقى سمة الصفحة وتفضيلات القارئ في الموقع كما هي. لا يُحفظ الاختيار داخل المثال، فيعود إلى سمة الصفحة عند إعادة التحميل.
- يؤدي الجمع بين `preview=inline` و`theme_switch=true` إلى إيقاف البناء بالخطأ `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`، إذ سيغير المفتاح المضمّن سمة الموقع كله. تؤدي القيمة غير الصالحة إلى `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`.

### مثال مشترك من المشروع

إذا احتجت إلى المثال في عدة صفحات أو في جميع اللغات، فاحفظ نسخة واحدة منه في مجلد `examples/` بجذر المشروع:

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

الملف `index.html` إلزامي، والبقية اختيارية. يصبح مسار المجلد معرّف المثال:

```markdown
:::example {id="utilities/animation-duration" label="النتيجة"}
:::
```

يعرض Docara علامات التبويب التي لها ملفات فقط، وينشر الملفات المطلوبة مع مراعاة `base_url`. بعد تعديل مثال مشترك نفّذ بناء كاملا. يتوقف بناء الصفحة المفردة كي لا تبقى نسخة قديمة في صفحات أخرى.

ضع الترجمة بجوار الملف الأساسي، مثل `index.ar.html`، وأضف `index.ar.css` و`index.ar.js` عند الحاجة. استخدم رمز اللغة المعلن في `locales` داخل `docara.json`. يختار Docara كل ملف على حدة بحسب لغة الصفحة في المعاينة وفي تبويبات الشيفرة. إذا غابت نسخة أحد الملفات، يستخدم الملف الأساسي المقابل. تشترك جميع اللغات في المعرّف `id` والمجلد `assets/`. يظل الملف الأساسي `index.html` إلزاميًا حتى مع وجود ترجمة. إذا استُخدم رمز لغة غير معلن، يتوقف البناء بالخطأ `PROJECT_EXAMPLE_FILE_FORBIDDEN`.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.ar.html
      index.css
```

استخدم مسارات نسبية لملفات `assets/`، مثل `assets/photo.svg`، ليشير المسار داخل الإطار إلى مجلد المثال المنشور. في المثال المضمّن يستبدل Docara مسارات ملفات المثال في السمات بعناوين من المجلد المنشور، حتى داخل قيمة JSON لسمة Smart. لذلك لا تحتاج إلى `preview=sandbox` لمجرد عرض الصور. تبقى النصوص ومسارات الملفات غير الموجودة في `assets/` المثال كما كُتبت.

### الصور داخل الأمثلة

هذه قاعدة توثيق SIMAI ‏(D22). لا يتحقق Docara منها ولا يرسم الصور بنفسه، ويمكن للمواقع الأخرى الاقتداء بها. تستخدم أمثلة SIMAI وصفحات توثيقها رسومات SVG مسطحة يولدها برنامج واحد من لوحة الألوان الثابتة لزوج إصدارات SIMAI Framework المثبّت (`--sf-<hue>-<tone>` من `distr/core/css/core.css`). لا تستخدم هذه الصفحات صورا فوتوغرافية أو جاهزة أو خدمات صور خارجية أو ألوانا مختارة يدويا. يصلح الملف نفسه للسمتين الفاتحة والداكنة.

- **المجموعات.** خمس مجموعات في كل منها ثماني صور: أماكن ومنتجات وأشخاص بلا ملامح ووثائق وشاشات وأغلفة، وتندرج الوثائق والشاشات في مجموعة واحدة. وتوجد دراسة لونية منفصلة لأمثلة المرشّحات والتمويه والتأثير الزجاجي.
- **الأبعاد.** النسب هي 1:1 و4:3 و3:4 و3:2 و2:3 و16:9. يوضع العنصر الرئيسي في الثلث الأوسط، ويبلغ طول الضلع الأطول 1200 بكسل.
- **الأسماء.** استخدم `<set>-<nn>-<shape>.svg`، مثل `place-03-16x9.svg`. استعمل النسخة التي يظهر رقمها وشكلها في الزاوية (`place-03-16x9-label.svg`) فقط إذا كان المثال يوضح الترتيب أو الأبعاد أو الاقتصاص، مثل معرض صور أو شريط تمرير أو حقل صورة.
- **النص البديل.** قيمة `alt` جملة قصيرة من ملف البيان بلغة الصفحة. اتركها فارغة للأغلفة الزخرفية واستخدم اسم الشخص للصور الرمزية.

تُحفظ أداة التوليد والصور وملف `manifest.json` في `assets/illustrations/` في مواقع توثيق SIMAI. ينشر Docara مجلد المثال فقط، لذا ينسخ `node assets/illustrations/generate.mjs sync` الصور المطلوبة إلى `assets/` لكل مثال. تشمل فحوص الموقع `sync --check`، الذي يفشل إذا اختلفت نسخة أو لم تعد مستخدمة أو احتوى المثال على صورة نقطية. أعد توليد الصور بعد كل تحديث لزوج إصدارات Framework المثبت بتشغيل `generate.mjs` دون وسائط.

### مثال لصفحة كاملة

لا يظهر رأس الموقع والقائمة ومناطق التخطيط وإعدادات القسم في سياقها إلا عند عرض الصفحة كاملة. ابنِ الصفحة على حدة وضع عنوانها في `src`، ثم اسرد ملفاتها داخل الكتلة. يصبح كل عنوان `###` علامة تبويب، وتحته كتلة [شيفرة من ملف](../../code-and-data/code-from-file/) تقرأ الملف الفعلي:

~~~markdown
::::example {src="/ar/demonstrator-results/region-header/" label="النتيجة"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### ملف Markdown للصفحة

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- افتح الكتلة الخارجية بأربع علامات نقطتين حتى يمكن إغلاق كتل الشيفرة الداخلية بثلاث علامات.
- تحدد `src` مسارا من جذر الموقع دون اسم النطاق. لا تُقبل عناوين المواقع الأخرى.
- لا تقبل الكتلة سوى عناوين `###` وكتل `:::code`. تطابق الشيفرة دائما الملفات التي بُنيت منها الصفحة.
- تظهر الصفحة داخل المقال على هيئة شاشة حاسوب بعرض 1280 بكسل مصغّرة إلى عرض العمود. يتيح زر اختبار العرض فتحها بملء الشاشة بالعرض الفعلي لحاسوب أو جهاز لوحي أو هاتف.
- لا يمكن الجمع بين `src` وأي من `id` أو `preview` أو معاملات السجل (`log` و`log_console` و`log_open`) أو `theme_switch`، لأن الصفحة المعروضة تعمل بصورة مستقلة.

انظر المثال الجاهز [رأس الصفحة مع زر إجراء](/ar/examples/region-header/).

### طريقة العرض

يحدد `preview` مكان عرض النتيجة:

- يختار `auto` الطريقة عند البناء: يضمّن Docara كود Markdown وHTML الآمن الذي لا يعرّف أنماطا أو نصوصا برمجية، ويعرض غير ذلك داخل إطار معزول؛
- يعرض `inline` المثال داخل الصفحة. يتوقف البناء برسالة خطأ توضح السبب إذا كان المثال يتطلب العزل؛
- يعرض `sandbox` المثال في إطار معزول حين يحتاج إلى أنماط أو نصوص برمجية خاصة أو بيئة مستقلة.

مع `auto`، تفتح الأمثلة التي تستخدم أدوات تجاوب مثل `sm:` و`md:` و`lg:` و`cq-md:` في إطار. تعتمد تلك الأدوات على عرض النافذة، بينما لا يرى المثال المضمّن إلا عرض صفحة التوثيق.

:::example {label="بطاقة متجاوبة" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>بطاقة منتج</strong>
  <span>يتغير موضع السعر والزر على الهاتف.</span>
  <button type="button">أضف إلى السلة</button>
</article>
```
```css
.adaptive-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid currentColor;
  border-radius: 1rem;
}

.adaptive-card button {
  grid-column: 2;
  grid-row: 1 / span 2;
}

@media (max-width: 600px) {
  .adaptive-card {
    grid-template-columns: 1fr;
  }

  .adaptive-card button {
    grid-column: 1;
    grid-row: auto;
  }
}
```
:::

يُحفظ أسلوب العرض وسبب اختياره في `build_<environment>.docara/examples.json`، ويمكن الاطلاع عليهما باستخدام `inspect page`.

### ما الذي يمكن تضمينه في الصفحة؟

يبدو المثال المضمّن كما يبدو داخل الموقع الحقيقي، وتُفتح القوائم المنسدلة والتلميحات فوق صفحة التوثيق. لا تنطبق أنماط نص التوثيق على المثال، وتُحمّل مكوّنات Framework التي يستخدمها الترميز تلقائيا.

يسمح HTML المضمّن بما يلي:

- سمات `data-*` باستثناء `data-docara-*`، على ألا تبدأ القيمة بمخططات `javascript:` أو `vbscript:` أو `data:`؛
- معرّف `id` بصيغة kebab-case فيه شرطة واحدة على الأقل ولا يبدأ بـ `docara-`؛
- سمة `slot` بقيمة بسيطة بصيغة kebab-case؛
- عنصر `form` دون `action` أو `method` أو `target` أو `enctype` أو `name`. يلغي Docara إرسال هذا النموذج؛
- السمات التي يعلنها إصدار Framework المثبّت لكل وسم من عناصر Smart التي تبدأ بـ `sf-*`.

لا يقبل التضمين سمات `on*` و`href` و`src` و`srcdoc` و`style` و`action` و`formaction` و`form` و`autofocus` و`contenteditable`. ويستبعد أيضا عناصر `script` و`style` و`link` و`iframe` و`a` و`img` والعناصر الأخرى الخارجة عن القائمة المسموح بها. يُعرض المثال الذي يستخدمها في إطار.

يشارك معرّف `id` للمثال المضمّن مساحة أسماء الصفحة. إذا تطابق مع معرّف في مثال آخر أو في هيكل الصفحة يتوقف البناء بالخطأ `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE`. غيّر `id` أو استخدم `preview=sandbox`.

### ما لا يتوفر داخل الإطار

إطار المثال معزول عن الموقع: ليس لمستنده عنوان خاص به (أصل معتم). لذلك داخل الإطار:

- لا يتوفر `localStorage` ولا `sessionStorage` ولا ملفات تعريف الارتباط ولا IndexedDB: استخدامها لا يحفظ شيئًا أو ينتهي بخطأ؛
- ينتهي `history.replaceState()` و`history.pushState()` مع عنوان بخطأ، حتى مع `#مرساة` وحدها: لا يغير المثال عنوان الصفحة؛
- تطلق النماذج الحدث `submit`، لكن الإرسال نفسه لا يذهب إلى أي مكان: عالج الحدث في نص المثال البرمجي.

احتفظ بحالة المثال في الذاكرة، مثلًا في متغيرات النص البرمجي. بعد إعادة تحميل الصفحة يبدأ المثال من جديد.

## الحالات

### اختبار عروض الشاشة

يفتح زر الأجهزة في رأس المثال نافذة بملء الشاشة لاختيار العرض: 1280 بكسل للحاسوب أو عرض الشاشة إن كانت أضيق، و768 بكسل للجهاز اللوحي، و390 بكسل للهاتف. يتغير عرض الإطار المعزول فعليا فتعمل قواعد التجاوب كما في نافذة منفصلة. لا يُحمَّل إطار المثال المضمّن إلا عند فتح الاختبار، وتظهر النتيجة العادية حتى يجهز. اضغط زر الخروج أو Escape لإعادة المثال إلى موضعه.

### التفاف الأسطر الطويلة

يفعّل زر في علامة تبويب المصدر التفاف الأسطر على الشاشة. يبقى نص المصدر ونسخته المنسوخة كما هما. يسري الاختيار على جميع الأمثلة وكتل الشيفرة في الصفحة ويُحفظ في المتصفح.

يمكنك تعطيل الزرين على مستوى الموقع أو القسم أو الصفحة:

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

أو في كتلة واحدة باستخدام `:::example {fullscreen=false wrap=false}`.

### النتيجة فقط

لا تحتاج الصفحة الرئيسية والصفحات التعريفية عادة إلى إظهار الشيفرة بجوار المثال. يخفي `sources=false` علامات تبويب المصدر وزر التفاف الأسطر، فيرى القارئ النتيجة فقط. يبقى المصدر في الكتلة ويستمر استخدامه لبناء النتيجة. يظل زر اختبار العرض متاحا.

:::example {label=النتيجة sources=false}
```markdown
**اكتملت العملية.** اكتمل بناء الموقع وفحصه.
```
:::

مصدر هذه الكتلة:

~~~markdown
:::example {label=النتيجة sources=false}
```markdown
**اكتملت العملية.** اكتمل بناء الموقع وفحصه.
```
:::
~~~

مع `sources=false` في مثال صفحة كاملة، يمكنك حذف قائمة ملفاتها. اكتب `:::example {src="/ar/start/" sources=false}` ثم `:::` في السطر التالي.

### استخدام عرض الصفحة كاملا

في الصفحة التعريفية (`"preset": "landing"`) يمدّ `layout=wide` المثال من حافة النافذة إلى الأخرى، مثل خلفية عريضة. أما في صفحة التوثيق فيبقى داخل عمود النص. استخدم ذلك لعرض نموذج في الرئيسية أو الصفحة التعريفية. ولإظهار النتيجة وحدها استخدم `:::example {layout=wide sources=false}`.

### مثال لسطح المكتب

قد يتطلب رأس الموقع أو شريط القوائم أو التخطيط شاشة عريضة. يعرض `viewport=desktop` المثال بعرضه الفعلي البالغ 1280 بكسل دون تصغير. إذا تجاوز عرض العمود 512 بكسل، يُمرّر الإطار أفقيا ويشير ظل عند الحافة إلى وجود محتوى إضافي. تظهر فوقه عبارة «1280 · 100 % · تمرير». وفي الأعمدة الأضيق من 512 بكسل، كما على الهاتف، يتبع المثال عرض العمود. تعرضه معاينة الأجهزة بعرض الجهاز المحدد دون تمرير.

:::example {viewport=desktop label="شريط الموقع: تظهر القائمة كاملة على سطح المكتب"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>المنتجات</span><span>التوثيق</span><span>الأسعار</span><span>المدونة</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">تسجيل الدخول</span>
</div>
<p class="m-top-1">على شاشة أضيق من 768 بكسل تتحول القائمة إلى زر واحد.</p>
```
:::

يُعرض هذا النوع دائما في إطار معزول. لا يكتشف Docara الأمثلة العريضة تلقائيا، فحدّدها بنفسك.

### مثال للجهاز اللوحي

يفعل `viewport=tablet` الشيء نفسه للجهاز اللوحي: يظهر المثال بعرض ٧٦٨ بكسل، مثل خيار «جهاز لوحي» في المعاينة حسب الجهاز. في عمود أضيق من ٧٦٨ بكسل وأعرض من ٥١٢ بكسل يمكن تمرير الإطار أفقيًا، ويظهر فوق المثال «٧٦٨ · ١٠٠٪ · تمرير أفقي». في عمود بعرض ٧٦٨ بكسل أو أكثر يظهر المثال بعرض ٧٦٨ دون تمرير. في عمود أضيق من ٥١٢ بكسل وفي المعاينة حسب الجهاز يتصرف مثل مثال سطح المكتب.

:::example {viewport=tablet label="بطاقة: على الجهاز اللوحي تكون الصورة بجانب النص"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  الهاتف: الصورة فوق النص.
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>صورة</strong>
  <span>الجهاز اللوحي: الصورة بجانب النص، بدءًا من ٧٠٤ بكسل.</span>
</div>
```
:::

يحصل هذا المثال أيضًا دائمًا على إطار معزول.

### التمرير داخل الإطار

عادةً يكبر إطار المثال مع محتواه. أما `scroll=true` مع `height` فيعمل بالعكس: يحتفظ الإطار بارتفاع `height` بكسل تمامًا، وتتمرر صفحة المثال داخله كما على شاشة بهذا الارتفاع. استخدمه لعرض صفحة طويلة أو ترويسة ثابتة أو زر «العودة إلى الأعلى».

:::example {height=320 scroll=true label="صفحة طويلة: تبقى الترويسة في الأعلى"}
```html
<header class="demo-head">Docara · الدليل</header>
<main>
  <h2>صفحة طويلة</h2>
</main>
<button type="button" class="demo-top" hidden>العودة إلى الأعلى</button>
```
```css
.demo-head {
  position: sticky;
  top: 0;
  padding: 0.75rem 1rem;
  background: var(--sf-surface-container);
  font-weight: 600;
}

main {
  padding: 0 1rem 1rem;
}

.demo-top {
  position: fixed;
  inset-inline-end: 1rem;
  bottom: 1rem;
}
```
```javascript
const main = document.querySelector('main');
for (let index = 1; index <= 12; index++) {
  const paragraph = document.createElement('p');
  paragraph.textContent = `القسم ${index}. مرر الصفحة داخل الإطار: تبقى الترويسة في الأعلى.`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height` مطلوب: من دونه يتوقف البناء بالخطأ `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. الارتفاع من 32 إلى 4000 بكسل، كما من دون تمرير. لا ينطبق الارتفاع المحفوظ للقارئ على هذا المثال.
- تمرر عجلة الفأرة صفحة المثال ما دام يمكنها التمرير؛ بعد ذلك تتمرر الوثائق.
- يُفتح المثال دائمًا في إطار معزول، ومثال Markdown أيضًا؛ ويوقف `preview=inline` مع `scroll=true` البناء بالخطأ `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`.
- في المعاينة حسب الجهاز يشغل الإطار ارتفاع النافذة كله، وتظل صفحة المثال تتمرر داخله. يحدد `viewport=tablet` و`viewport=desktop` العرض ويمكن جمعهما مع `scroll=true`؛ أما `wrap` فيخص الشيفرة المصدرية فقط.
- لمثال الصفحة الكاملة (`src`) مقياسه الخاص، ولا يُجمع معه `scroll`: يتوقف البناء بالخطأ `MARKDOWN_EXAMPLE_SRC_CONFLICT`.

### التحميل

يبدأ تحميل الإطار المعزول عندما يقترب مسافة 600 بكسل من الحيز المرئي. وينتظر الإطار في علامة التبويب المخفية إلى أن تُفتح. لهذا لا تبطئ الأمثلة أسفل الشاشة التحميل الأولي. يرث الإطار السمة واتجاه الكتابة والخطوط وقيم الألوان من الصفحة، فينسجم مع التوثيق المحيط به.

## إمكانية الوصول

- استخدم الأسهم للتنقل بين علامات تبويب المثال، وTab لنقل التركيز إلى أزرار النسخ والتفاف الأسطر واختبار العرض.
- يحصل إطار المثال وعلامات تبويبه على أسمائها من `label`. اختر تسمية واضحة.
- يمكن نقل التركيز إلى الإطار القابل للتمرير في مثال سطح المكتب. يحمل تسمية «مثال بعرض 1280 بكسل، يمكن تمريره أفقيا»، ويمكن تمريره بالسهمين الأيمن والأيسر.
- يفتح اختبار العرض في مربع حوار يحتفظ بالتركيز. يغلقه Escape ويعيد التركيز إلى الزر.
- يمثل السجل منطقة باسم «سجل المثال». تتنقل الأسهم بين علامات تبويبه، وتعلن قارئة الشاشة الأسطر كسجل، ويبيّن زر الطي ما إذا كان السجل مفتوحا.

## المعاملات

<!-- docara:component-parameters:start -->

| المعامل | القيم | القيمة الافتراضية | الوظيفة |
| --- | --- | --- | --- |
| `id` | نص | — | معرّف مثال مشترك في مجلد `examples/` الخاص بالمشروع. |
| `src` | نص | — | عنوان صفحة مبنية من الموقع نفسه يعرضها المثال كاملة. تُسرد ملفاتها في علامات تبويب داخل الكتلة. |
| `label` | نص | `Example` | تعليق أسفل المثال. عند حذفه لا يظهر تعليق ويُسمى الإطار «مثال». |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | طريقة عرض النتيجة: `auto` للاختيار بحسب المحتوى، و`inline` للتضمين في الصفحة، و`sandbox` للعرض في إطار معزول. |
| `fullscreen` | `true`, `false` | — | زر اختبار المثال بعرض حاسوب أو جهاز لوحي أو هاتف. |
| `wrap` | `true`, `false` | — | زر التفاف الأسطر الطويلة في الشيفرة المصدرية. |
| `sources` | `true`, `false` | `true` | علامات تبويب الشيفرة المصدرية. تعرض `false` النتيجة وحدها. |
| `layout` | `column`, `wide` | `column` | عرض المثال: `column` يتبع عمود النص، و`wide` يمتد من حافة النافذة إلى الأخرى في الصفحة التعريفية. |
| `viewport` | `column`, `desktop` | `column` | الشاشة المستهدفة: `column` لعمود النص، و`desktop` لسطح مكتب بعرض 1280 بكسل. يُعرض مثال سطح المكتب بعرضه مع تمرير أفقي، ويتبع عرض العمود إذا كان أضيق من 512 بكسل. |
| `height` | عدد صحيح | — | ارتفاع إطار المثال أثناء التحميل بالبكسل، من 32 إلى 4000، لمنع تغيّر مواضع عناصر الصفحة عند الفتح الأول. بعد ظهور النتيجة يتكيف الإطار مع الارتفاع الفعلي ويحفظه الموقع لدى القارئ للزيارات التالية. ينطبق ذلك على الأمثلة المعروضة في إطار منفصل. احجز الارتفاع هنا، لا عبر `min-height` على `html` أو `body` في المثال: الإطار يعيد ضبطهما لأن ارتفاعه يتبع محتواه. |
| `scroll` | `true`, `false` | `false` | التمرير داخل الإطار: مع `true` يحتفظ الإطار بالارتفاع `height` وتتمرر صفحة المثال داخله كما على شاشة بهذا الارتفاع. من دون `height` يتوقف البناء بالخطأ `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. في المعاينة حسب الجهاز يشغل الإطار ارتفاع النافذة كله. |
| `log` | نص | — | أحداث يسجلها المثال عند جذره. افصل أسماء الأحداث بمسافات، مثل `"click sf-button-press"`. |
| `log_console` | `true`, `false` | `false` | علامة تبويب «وحدة التحكم» في السجل لرسائل `console.log` و`info` و`warn` و`error` الصادرة عن المثال. تفعّل السجل حتى دون `log`. |
| `log_open` | `true`, `false` | `true` | فتح السجل عند التحميل. تتركه `false` مطويا. |
| `theme_switch` | `true`, `false` | `false` | سمة خاصة بالمثال. مع `true` يغيّر مفتاح السمة مظهر إطار المثال وحده دون تغيير الصفحة. |

<!-- docara:component-parameters:end -->

## انظر أيضا

- [الشيفرة](../../code-and-data/code/)
- [شيفرة من ملف](../../code-and-data/code-from-file/)
- [الموقع والقسم والصفحة](/ar/settings/levels-and-inheritance/) لتوارث إعدادَي `examples.fullscreen` و`examples.wrap`
