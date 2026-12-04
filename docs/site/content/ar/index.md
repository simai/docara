:::hero {space=6 layout=centered padding=2xl effect=text-flow}
# أنشئ موقع توثيق من ملفات Markdown

يحوّل Docara ملفات Markdown إلى موقع ثابت يضم قوائم تنقّل وبحثًا ودعمًا لعدة لغات، ويتحقق من الروابط قبل النشر. يمكنك استضافة الموقع على GitHub Pages أو لدى أي مزوّد استضافة.

[ابدأ الآن](/ar/start/quick-start/)

[التوثيق](/ar/start/)
:::

::::grid {space=7 columns=3 gap=4}
:::card
### التوثيق مثل الشيفرة

```markdown
# البدء السريع
ثبّت الحزمة وأنشئ الموقع.

1. composer require simai/docara
2. docara init .
```

احفظ ملفات Markdown مع المشروع. عندما تعدّل ملفًا، يتغيّر محتوى الصفحة. يحتفظ GitHub بسجل التغييرات ويمكنك مراجعتها عبر طلبات السحب.
:::

:::card
### موقع ثابت جاهز للنشر

:icon[check_circle]{scheme=success} بناء الموقع\
:icon[check_circle]{scheme=success} التحقق من الروابط والبحث\
:icon[check_circle]{scheme=success} النشر على GitHub Pages

يمكنك بناء الموقع على GitHub ونشره على GitHub Pages أو على استضافة أخرى. الموقع سريع لأنه يتكوّن من ملفات ثابتة ولا يحتاج إلى خادم تطبيقات أو قاعدة بيانات. واستضافته على GitHub Pages مجانية.
:::

:::card
### مجموعة من الكتل الجاهزة

:badge[خطوات]{size=1} :badge[بطاقات]{size=1} :badge[علامات تبويب]{size=1} :badge[مخططات]{size=1} :badge[جداول]{size=1}
:badge[تنبيهات]{size=1} :badge[واجهة افتتاحية]{size=1} :badge[أعمدة]{size=1} :badge[أمثلة]{size=1}

استخدم هذه الكتل لإعداد المراجع والأدلة الإرشادية وصفحات الهبوط.
:::
::::

## كيف يعمل Docara؟

::::grid {columns=3 gap=4}
:::card
### 1. اكتب المحتوى بصيغة Markdown

```markdown
## التثبيت
نفّذ الأمر التالي في الطرفية:
`composer require simai/docara`
```

كل صفحة ملف في مجلد `docs/`. وتُكتب الكتل أيضًا بصيغة Markdown، مثل `:::steps`،
`:::tabs`, `:::card`.
:::

:::card
### 2. أرسل التغييرات إلى GitHub

```bash
git commit -m "إضافة صفحة التثبيت"
git push
```

استخدم `git push` أو افتح طلب سحب كما تفعل عند تعديل الشيفرة.
:::

:::card
### 3. يتحدّث الموقع تلقائيًا

```text
✓ البناء   ✓ التحقق   ✓ GitHub Pages
```

يبني GitHub Actions الموقع ويتحقق منه ثم ينشره على GitHub Pages. إذا فشل التحقق، تبقى النسخة السابقة متاحة.
:::
::::

:::container {width=full space=7}
ستجد ملف سير العمل الجاهز لـ GitHub Actions في [دليل البناء بالتكامل المستمر](/ar/build/ci/).
:::

## كتل يمكنك استخدامها في صفحاتك

جرّب الأمثلة التالية. انتقل إلى علامة تبويب المصدر لرؤية نص Markdown الذي ينتج كل مثال.

:::::tabs
### خطوات

::::example {label="خطوات إنشاء المشروع"}
```markdown
:::steps {current=2}
1. أنشئ المشروع.
2. أضف الصفحات.
3. انشر الموقع.
:::
```
::::

### بطاقات

::::example {label="بطاقات Markdown وJSON وPHP"}
```markdown
::::grid {columns=3}
:::card
#### Markdown

الصفحات نصوص تُنظّم بعناوين وقوائم.
:::

:::card
#### JSON

إعدادات الموقع والأقسام والصفحات.
:::

:::card
#### PHP

حزمة Composer واحدة للبناء والتحقق.
:::
::::
```
::::

### علامات تبويب

::::example {label="طرق تثبيت الحزمة"}
````markdown
:::tabs
### Composer
```bash
composer require simai/docara:^3.0
```
### الأرشيف
نزّل الأرشيف وفك ضغطه في مجلد فارغ.
### النتيجة
ستجد الموقع الجاهز في مجلد البناء.
:::
````
::::

### الشيفرة

::::example {label="ملف إعداد الموقع"}
`````markdown
````php {title="config/site.php" highlight=3 numbers}
return [
    'name' => 'Docara',
    'locale' => 'ar',
];
````
`````
::::

### الطرفية

::::example {label="أوامر التثبيت والبناء"}
`````markdown
````bash {layout=terminal}
composer require simai/docara:^3.0
php vendor/bin/docara init .
php vendor/bin/docara build production
````
`````
::::

### شجرة الملفات

::::example {label="بنية ملفات الموقع"}
```markdown
:::tree
- content
  - ar
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
::::

### مخطط

::::example {label="مراحل نشر الصفحة"}
```markdown
:::diagram {title="نشر صفحة توثيق" label="يبدأ البناء من مسودة Markdown. إذا نجحت الفحوص تُنشَر الصفحة، وإذا فشلت تُصحّح الأخطاء ويُعاد البناء."}
flowchart RL
  draft[مسودة Markdown] --> build(بناء الموقع)
  build --> check{هل نجحت الفحوص؟}
  check -->|نعم| publish[النشر]
  check -->|لا| fix[تصحيح الأخطاء]
  fix --> build
:::
```
::::

### كتلة قابلة للتوسيع

::::example {label="سؤال حول تعطل البناء"}
```markdown
:::details
#### ماذا أفعل إذا توقف البناء؟

يعرض Docara رمز الخطأ واسم الملف وما يلزم تصحيحه. عدّل الملف ثم أعد البناء.
:::
```
::::

### تنبيه

::::example {label="تنبيه معلوماتي"}
```markdown
:::alert {type=info}
#### معلومات مفيدة

يمكنك مواصلة العمل كالمعتاد.
:::
```
::::
:::::

## للفرق والمشاريع الكبيرة

::::grid {space=7 columns=3 gap=2}
:::card
:icon[translate]{size=2 container=square variant=tonal scheme=primary}

#### [التوثيق بعدة لغات](/ar/authoring/multilingual-site/)

لكل لغة مجلدها الخاص. يرصد Docara الترجمات التي تغيّر أصلها منذ آخر ترجمة، ويمكن ضبطه لنشر الصفحات المحدّثة فقط.
:::

:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [البحث دون خادم](/ar/settings/search/)

يُنشأ فهرس البحث عند بناء الموقع. يجري البحث في متصفح القارئ دون إرسال الاستعلامات إلى خادم.
:::

:::card
:icon[dark_mode]{size=2 container=square variant=tonal scheme=primary}

#### [إعدادات القراءة](/ar/settings/reader-preferences/)

يختار القارئ المظهر الفاتح أو الداكن وحجم الخط وعرض النص.
:::

:::card
:icon[fact_check]{size=2 container=square variant=tonal scheme=primary}

#### [التحقق قبل النشر](/ar/build/verify/)

يتحقق Docara من الروابط والملفات والبحث قبل النشر. إذا فشل أحد الفحوص، يتوقف النشر.
:::

:::card
:icon[package_2]{size=2 container=square variant=tonal scheme=primary}

#### [التثبيت عبر Composer](/ar/build/update/)

يُثبّت Docara بوصفه حزمة PHP باسم `simai/docara`، ويُحفظ إصدارها في `composer.lock`. يمكنك التحديث بأمر واحد، ويستعيد Docara الإصدار السابق تلقائيًا عند حدوث خطأ.
:::

:::card
:icon[menu_book]{size=2 container=square variant=tonal scheme=primary}

#### [توثيق مفصّل](/ar/start/)

ستجد مثالًا تفاعليًا لكل كتلة، وشرحًا للإعدادات وخطوات البناء والنشر.
:::
::::

## العمل مع وكلاء الذكاء الاصطناعي

يمكنك استخدام Docara دون ذكاء اصطناعي. وإذا كنت تكتب باستخدام Claude Code أو Codex، فأضف مهارة Docara ليتعرّف الوكيل على الكتل وقواعد الموقع ويتحقق من عمله ببناء الموقع.

::::grid {columns=3 gap=2}
:::card
:icon[language]{size=2 container=square variant=tonal scheme=primary}

#### ترجمة الصفحات

يترجم الوكيل النص، ويتحقق Docara من احتفاظ الصفحة ببنيتها ومن مواكبة الترجمة للأصل.
:::

:::card
:icon[drive_file_move]{size=2 container=square variant=tonal scheme=primary}

#### نقل المحتوى

يمكن تحويل ملف README ومجلد `docs/` والملاحظات إلى صفحات Docara يسهل تصفحها والبحث فيها.
:::

:::card
:icon[edit_note]{size=2 container=square variant=tonal scheme=primary}

#### إنشاء صفحة من وصف

اطلب مثلًا «أضف صفحة تشرح التثبيت، مع علامة تبويب لكل نظام تشغيل». سيُنشئها الوكيل من الكتل الجاهزة.
:::
::::

:::container {width=full space=7}
[طريقة إضافة المهارة](/ar/start/ai-agent/). يبني الوكيل الموقع ويتحقق منه، وأنت تقرر متى تنشره.
:::

## الأسئلة الشائعة

:::details {layout=lines}
### هل أحتاج إلى خادم وقاعدة بيانات؟

لا. يتكوّن الموقع الجاهز من ملفات HTML وCSS وJavaScript ثابتة. تحتاج إلى PHP 8.2 أو أحدث، وComposer، وNode.js 20 أو أحدث في بيئة البناء فقط، سواء كانت جهازك أو GitHub Actions.
:::

:::details {layout=lines}
### هل يمكنني إنشاء مواقع أخرى غير مواقع التوثيق؟

نعم. استخدم الكتل نفسها لإنشاء صفحة هبوط أو صفحة منتج أو قسم للأمثلة. ويتوفر إعداد `landing` للصفحة الرئيسية.
:::

:::details {layout=lines}
### كيف أحدّث Docara؟

نفّذ `php vendor/bin/docara upgrade`. يبني Docara الموقع بالإصدار الجديد في مجلد منفصل ويتحقق منه قبل استبدال الإصدار القديم. إذا فشلت العملية، يبقى الإصدار السابق في مكانه.
:::

:::details {layout=lines}
### هل استخدام الذكاء الاصطناعي إلزامي؟

لا. يمكنك إنجاز العمل كله بتحرير الملفات وتنفيذ الأوامر المعتادة. مهارة الوكيل خيار إضافي.
:::

:::details {space=7 layout=lines}
### ما الفرق بين Docara وبين VitePress وDocusaurus؟

تثبّت Docara عبر Composer كأي حزمة PHP، عوضًا عن npm. ويتضمن البحث والتحقق من الروابط قبل النشر ومتابعة حالة الترجمات.
:::

:::surface {width=full tone=muted padding=xl space=0}
## ابدأ بطلب واحد أو بثلاثة أوامر

اطلب من الوكيل إنشاء الموقع أو ثبّت Docara بنفسك. يمكنك بناء الموقع على جهازك أو في GitHub Actions.

:button[استعن بالوكيل]{href=/ar/start/ai-agent/} :button[البدء السريع]{href=/ar/start/quick-start/ variant=outline scheme=on-surface}
:::
