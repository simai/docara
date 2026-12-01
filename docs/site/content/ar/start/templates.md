---
description: "تعرّف على قوالب minimal وshowcase وset في أمر init، والملفات التي ينشئها كل قالب، ومتطلبات بيئة البناء وطريقة التحقق من التثبيت."
tags: [init, قالب, قوالب]
---

# القوالب وبيئة العمل

ينشئ أمر `init` الوارد في [دليل البدء السريع](/ar/start/quick-start/) مشروعًا من قالب. يشرح هذا الدليل كيفية اختيار القالب، والملفات التي ستجدها في مجلد المشروع، وكيفية إعداد بيئة البناء.

## اختيار قالب

يحدّد الخيار `--template` (أو `-t`) القالب، ويحدّد `--lang` (أو `-l`) لغة محتواه. يستخدم الأمر افتراضيًا `--template=minimal --lang=en`، وينشئ موقعًا صغيرًا جاهزًا للعمل بالإنجليزية. اختر القالب عند تشغيل `init` أول مرة، كما في [الخطوة الأولى من دليل البدء السريع](/ar/start/quick-start/#1-أنشئ-المشروع). يرفض الأمر تهيئة مشروع موجود بالفعل.

```bash
# موقع صغير بالإنجليزية (الخيار الافتراضي)
php vendor/bin/docara init .

# الموقع نفسه بالروسية
php vendor/bin/docara init . --lang=ru

# كتالوج المكوّنات وصفحة هبوط وأدلة متفرعة وأمثلة لمكوّنات Smart
php vendor/bin/docara init . --template=showcase --lang=ru

# موقع لمجموعة مكوّنات SIMAI Framework ذات المعرّف view
php vendor/bin/docara init . --template=set --set=view --lang=ru
```

| القالب | المحتوى | اللغات |
| --- | --- | --- |
| `minimal` | صفحة رئيسية، وصفحة عن كتابة المحتوى تتضمن Markdown وشيفرة وجدولًا وكتلة `:::example`، وصفحة مكوّنات تتضمن تنبيهًا وزرًا ومكوّن `:::ui.button` بمعاملات JSON | `en`، `ru` |
| `showcase` | كتالوج مكوّنات وصفحة هبوط وأدلة متفرعة وأمثلة لمكوّنات Smart خاصة بالمشروع | `ru` |
| `set` | موقع لمجموعة مكوّنات SIMAI Framework يضم نظرة عامة وطريقة الربط والمكوّنات والعروض التوضيحية وسجل التغييرات | `en`، `ru` |

يتوفر قالب `showcase` بالروسية فقط. إذا استخدمت `--template=showcase --lang=en`، يعرض الأمر رسالة خطأ دون كتابة أي ملفات.

## موقع مجموعة المكوّنات

استخدم القالب `set` لتوثيق مجموعة مكوّنات SIMAI Framework. يضم الموقع خمسة أقسام تظهر في القائمة بهذا الترتيب:

| القسم | الصفحة | ما تحتاج إلى تخصيصه |
| --- | --- | --- |
| نظرة عامة | `index.md` | جدول المكوّنات والترخيص |
| الربط | `connection.md` | جدول الإصدارات؛ أمّا سطر الربط فيتضمن معرّف المجموعة بالفعل |
| المكوّنات | `components/` | استبدل النموذج `first-component.md` بصفحة لكل مكوّن |
| العروض التوضيحية | `demos/` | أضف صفحات تعرض واجهات مبنية من المكوّنات |
| التغييرات | `changes.md` | أضف قسمًا لكل إصدار من المجموعة |

يأخذ الخيار `--set` معرّف المجموعة من ملفها `set.json`، مثل `view`. يدرج القالب المعرّف في سطر الربط `data-sf-sets` وإعداد `SF_BOOT_CONFIG` والعناوين. عند إغفال `--set` يُستخدم `my-set`. وإذا احتوى المعرّف على حروف كبيرة أو مسافات، يرفضه `init` دون كتابة ملفات. في هذا القالب يضبط `docara.authoring.json` أنواع الصفحات بحسب أقسام الموقع بدل تقسيمها إلى أربعة مجلدات حسب النوع: النظرة العامة صفحة هبوط، والمكوّنات والتغييرات صفحات مرجعية، والربط والعروض التوضيحية مقالات.

عندما تكون حزمة المجموعة مثبّتة الإصدار في `simai-framework.lock.json`، تضيف الكتلة `shell.set-passport` في منطقة `footer` سطرًا يعرّف بإصدار المجموعة أسفل كل صفحة. راجع [بيانات مجموعة المكوّنات في التذييل](/ar/settings/layout-and-regions/#بيانات-مجموعة-المكوّنات-في-التذييل).

## بيئة البناء

يضم Docara نسخة محددة الإصدار من SIMAI Framework مع بيئة تشغيل Composition Recipe، لذلك لا تحتاج إلى تثبيت نسخة منفصلة من إطار العمل أو ضبط متغيرات بيئة للإشارة إليها.

ينبغي أن تتمكن من تشغيل Node.js بالأمر `node`. إذا كان مثبتًا في مسار آخر، فاضبط `export DOCARA_NODE_BINARY=/path/to/node` في بيئة البناء، بما في ذلك البيئة التي تستخدمها الفحوص التلقائية وتحديثات Docara.

للتحقق من التثبيت دون بناء الموقع، استخدم الأمرين التاليين. يعرض `capabilities` إصدار Docara المثبّت وإمكاناته، ويبيّن `doctor` حالة عقود المشروع.

```bash
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
```

## التحديث

لتحديث Docara نفّذ `php vendor/bin/docara upgrade`. وللعودة إلى آخر إصدار اجتاز التحقق استخدم `php vendor/bin/docara upgrade --rollback=latest`. يشرح [دليل تحديث Docara](/ar/build/update/) آلية التحديث والفحوص المصاحبة له.

## ما الملفات التي ينشئها القالب؟

عند استخدام القالب `minimal` مع `--lang=ru`، تحصل على الملفات التالية:

```text
docara.json
docara.authoring.json
AGENTS.md
composer.json
composer.lock
vendor/
redirects.json
simai-framework.lock.json
assets/
contracts/
.docara/
  engine/
content/
  ru/
    section.json
    lang.json
    index.md
    index.page.json
    writing.md
    writing.page.json
    components.md
    components.page.json
    getting-started/
    how-to/
    reference/
    explanation/
```

مع `--lang=en` يُحفظ المحتوى في `content/en/`. ينشئ القالب موقعًا بلغة واحدة، لذلك تظهر المسارات دون بادئة لغوية، مثل `/` و`/writing/` و`/components/`.

تمثل المجلدات الأربعة أنواع صفحات التوثيق: درس تطبيقي، ودليل لإنجاز مهمة، ومرجع، وشرح. ستجد في كل مجلد صفحة قصيرة من النوع المقابل، ويمكنك استبدالها بمحتواك. يفعّل `docara.authoring.json` التحقق من أنواع الصفحات، ويلخّص `AGENTS.md` القواعد نفسها لمساعدي الذكاء الاصطناعي. راجع [ملفات تعريف الصفحات](/ar/authoring/page-profiles/) لمعرفة التفاصيل.

## اقرأ أيضًا

- [ملفات المشروع](/ar/start/project-files/) — وظيفة كل ملف ومجلد.
- [مرجع أوامر CLI](/ar/reference/cli/) — جميع خيارات `init` و`capabilities` و`doctor`.
