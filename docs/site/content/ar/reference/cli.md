---
description: "مرجع أوامر Docara لبناء الموقع والتحقق منه ومعاينته وتحديثه واستخدام حزمة التطوير. تُشغّل الأوامر من مجلد الموقع باستخدام php vendor/bin/docara."
---

# أوامر سطر الأوامر

شغّل الأوامر من مجلد الموقع الذي يحتوي على `docara.json` و`simai-framework.lock.json`، باستخدام نسخة `php vendor/bin/docara` المثبتة في المشروع. يعرض `docara` دون وسائط و`docara list` دون تحديد نوع قائمة الأوامر، ويعرض `docara --version` الإصدار المثبت. لا تسرد هذه الصفحة خيارات Symfony Console العامة مثل `--help` و`--quiet` و`--verbose`.

يعيد الخيار `--json` في أوامر حزمة تطوير التطبيقات للمطورين ومساعدات الذكاء الاصطناعي نتيجة العملية بصيغة ثابتة قابلة للقراءة آليا، مع رمز الخروج.

## `init`

```bash
php vendor/bin/docara init [path] [--template=minimal|showcase|set] [--lang=en|ru] [--set=<id>]
```

ينشئ مشروعا في مجلد فارغ، أو في مجلد لا يحتوي إلا على ملفات Composer المحلية التي جرى التحقق منها: `composer.json` و`composer.lock` ومجلد `vendor/` المثبت فيه `simai/docara`. يمكن أن يكون المسار مطلقا أو نسبيا، والمجلد الحالي هو الافتراضي.

- يختار `--template` (أو `-t`) قالب البداية. يوفّر `minimal`، وهو الافتراضي، صفحة رئيسية وصفحة عن تأليف الصفحات وأخرى عن المكوّنات. يضم `showcase` دليل المكوّنات وصفحة تعريفية وأدلة متفرعة وأمثلة Smart خاصة بالمشروع. وينشئ `set` موقعا لمجموعة مكوّنات SIMAI Framework يتضمن نظرة عامة وتعليمات الربط والمكوّنات والعروض التوضيحية والتغييرات.
- يحدد `--lang` (أو `-l`) لغة محتوى القالب: `en` افتراضيا أو `ru`. يقبل قالب `showcase` الخيار `--lang=ru` فقط. عند تمرير `--lang=en` ينتهي الأمر بخطأ من دون كتابة ملفات.
- مع `--template=set` يحدد `--set` معرّف المجموعة الوارد في ملفها `set.json`، مثل `view`؛ والقيمة الافتراضية `my-set`. يضع القالب المعرّف في سطر الربط وفي العناوين. يجب أن يبدأ بحرف لاتيني صغير، ثم يتكون من حروف لاتينية صغيرة أو أرقام أو شرطات. يرفض الأمر أي معرّف آخر من دون كتابة ملفات.
- يعمل `--update` (أو `-u`) كإجراء وقائي: يتوقف الأمر بخطأ من دون إنشاء شيء، ويبيّن تسلسل التحديث الصريح: `update --verify` ثم `--dry-run` ثم `--apply`.

## `build`

```text
php vendor/bin/docara build [environment] [--page=/public/url/]
```

البيئة الافتراضية هي `local` ويُكتب الناتج في `build_<environment>`. استخدم `build production` للحصول على ناتج مخصص للنشر. عملية البناء ذرّية، فإذا حدث خطأ بقي الناتج السابق محفوظا.

يتيح `--page` تحديث صفحة موجودة بسرعة بعد أول بناء كامل:

```bash
php vendor/bin/docara build production --page=/ar/components/inline/badge/
```

يتحقق Docara من سجلات البناء الكامل المعتمد ويحدد مسار الصفحة قبل ترجمة بقية الصفحات، ثم يولّد ملف HTML المطلوب باستخدام PageBuilder نفسه. يظل التنقل والبحث كما كانا في البناء الكامل المعتمد. عند إضافة صفحات أو حذفها أو إعادة تسميتها، أو تغيير القائمة أو `docara.json` أو ملف قفل Framework، نفّذ بناء كاملا من دون `--page`.

إذا حددت `site_url` في `docara.json`، يولّد البناء أيضا `sitemap.xml` و`robots.txt` و`llms.txt`، وروابط `canonical` و`hreflang` المطلقة ووسوم Open Graph. راجع [عنوان الموقع ومحركات البحث](/ar/settings/site-address/).

## `verify-static`

```text
php vendor/bin/docara verify-static [directory] [--receipts=DIR]
```

يفحص الأمر `build_production` إذا لم تحدّد مجلدا. يقرأ سجلات البناء من المجلد المجاور `<directory>.docara/`. لتحديد مكانها صراحة، مثلما تفعل عند فحص نسخة على الاستضافة، استخدم `--receipts`. يقرأ الفحص المجلد الثابت والسجلات وملف البيان دون تنفيذ شيفرة PHP للمشروع، ويعرض JSON يتضمن `html_pages` و`local_references_checked` وقائمة `broken`. راجع [التحقق من الموقع الثابت](/ar/build/verify/).

إذا كان للموقع `site_url`، يفحص الأمر أيضا `sitemap.xml` و`robots.txt` و`llms.txt`. يتحقق من صحة الملفات، ومن أن كل عنوان يقع تحت `site_url`، وأن كل عنوان في خريطة الموقع يشير إلى صفحة مبنية قابلة للفهرسة وأن الخريطة تشمل جميع هذه الصفحات. تظهر الأخطاء مع `reference: "@discovery-files"`.

## `portal-artifact`

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

يحزم ناتج بناء البوابة من `build_<environment>` لموقع يحتوي `docara.json` فيه على القسم `portal`. ينشئ الأرشيف `<product>-<version>-portal.tar.gz` وملف التحقق `.sha256` وسجل `simai.io.portal-artifact`. من دون وسيط يقرأ `build_production`، ومن دون `--output` يكتب الملفات في `build_<environment>.portal/`. قبل الكتابة يفحص لغة كل صفحة وعنوانها ووصفها ورابط `canonical` تحت `site_url` ورابط الصفحة الرئيسية للبوابة واستخدام زوج واحد من حزم Framework. راجع [بناء الموقع للبوابة](/ar/build/portal/).

## `serve`

```text
php vendor/bin/docara serve [environment] [--host=localhost] [--port=8000] [--no-build]
```

يبني البيئة المحددة ويشغّل خادم PHP المدمج. يحدد `--host` عنوان الخادم (افتراضيا `localhost`)، ويحدد `--port` أو `-p` المنفذ (افتراضيا `8000`). يفتح `--no-build` المجلد الذي بُني وفُحص مسبقا دون إعادة بنائه. يعمل الخادم إلى أن تضغط `Ctrl+C`.

## `capabilities`

```bash
php vendor/bin/docara capabilities [--json]
```

يعرض رقم إصدار Docara المثبت ومراجعته الدقيقة، وإصدار `docara.ai_contract`، والأوامر والخيارات الفعلية، والمخططات، وأنواع كائنات حزمة التطوير، وسجلات العمليات، وإمكانات التتبّع والتحديث والتراجع. يستمد البيانات من كائن Application وسجل المخططات المستخدمين فعلا، ولا توجد قائمة أوامر مستقلة للذكاء الاصطناعي. يعرض `--json` النتيجة بصيغة JSON.

## `doctor`

```bash
php vendor/bin/docara doctor [--json]
```

يفحص العقود المعمول بها في المشروع: الإعدادات وسجلات مكوّنات Smart وعناصر التصميم والارتباطات ودليل المخططات، ثم يعرض بصماتها. يعرض `--json` النتيجة بصيغة JSON.

## `upgrade`

```bash
php vendor/bin/docara upgrade [path]
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.0.1 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
php vendor/bin/docara upgrade --rollback=<id|latest> --json
```

عند تشغيل `upgrade` صراحة، يختار إصدار تصحيح أو إصدارا فرعيا مستقرا ومتوافقا ضمن الإصدار الرئيسي الحالي وقيد Composer. قبل التطبيق يجتاز الإصدار المرشّح فحوص التشخيص والتحقق ومزامنة المحرك والبناء للإنتاج و`verify-static`. إذا أخفقت العملية، يستعيد الأمر ملفات القفل والتبعيات والمحرك والبناء المتحقق منه إلى حالتها الأصلية.

- يفحص `--check` توفر تحديث متوافق.
- يحدد `--to` الإصدار المستقر المطلوب بالصيغة الدقيقة `X.Y.Z`.
- يُعدّ `--dry-run` خطة متحققاً منها وغير قابلة للتعديل ويحفظها.
- يطبق `--apply` الخطة ببصمة SHA-256 إذا لم تتغيّر المدخلات.
- يستعيد `--rollback` الحالة السابقة لتحديث مطبّق باختيار معرّفه أو `latest`، دون اتصال بالشبكة.
- مع `status`، ينهي `--check` الأمر بخطأ إذا وُجدت مشكلة توقف الإصدار (مفتاح مكرر، أو صفحة بلا مصدر، أو سلسلة واجهة بلا ترجمة إنجليزية)؛ وهو مخصص لبيئة CI.
- يعرض `--json` النتيجة بصيغة JSON.

يرفض الأمر الانتقال إلى إصدار رئيسي آخر والمراجع المتغيرة والخطط التي تقادمت. يعيد طلب إصدار رئيسي مختلف الرمز `MAJOR_UPGRADE_REQUIRED`. راجع [الانتقال من 2.x إلى 3.0](/ar/build/update/#الانتقال-من-2-x-إلى-3-0).

## `update`

```bash
php vendor/bin/docara update [path] --verify
php vendor/bin/docara update [path] --dry-run
php vendor/bin/docara update [path] --apply
php vendor/bin/docara update [path] --rollback=<id|latest>
```

يزامن مجلد المحرك `.docara/engine` الذي تديره الحزمة مع الإصدار المثبت. إذا لم تحدّد إجراء ينفذ `--verify`. يمكن تحديد إجراء واحد فقط في كل استدعاء.

- يتحقق `--verify` من ملكية الملفات ويبيّن ما إذا كانت هناك تغييرات.
- ينشئ `--dry-run` خطة مرتبطة ببصمة ويعرض العمليات بالتفصيل. يؤدي `--diff` الوظيفة نفسها.
- يطبّق `--apply` الخطة ما دامت مطابقة لمدخلاتها، ويستبدل حالة الملفات التي يديرها المحرك بعملية ذرّية ويحفظ نقطة للتراجع.
- يفحص `--rollback` ملف البيان والبصمات أولا، ثم يستعيد حالة المحرك السابقة.
- يُسمح بـ `--adopt` فقط عند معاينة الخطة، لتبنّي مشروع لا يملك بيان ملكية صراحة.
- يعرض `--json` استجابة مستقرة قابلة للقراءة آليا ورمز الخروج.

يحافظ التحديث على `content/**` و`assets/**` و`docara.json` و`section.json` و`.page.json` وملفات اللغات وملف `composer.lock` الذي يديره المشروع المستهلك، ولا يعيد الكتابة عليها.

## `list`

```bash
php vendor/bin/docara list [kind] [--json]
```

من دون نوع يعرض قائمة الأوامر. عند تحديد نوع يسرد الكائنات المسجّلة في حزمة التطوير: `page` أو `source` أو `smart` أو `binding` أو `layout` أو `view` أو `section` أو `block` أو `provider` أو `fixture` أو `state` أو `schema`. يعرض `page` صفحات Markdown الموجودة كملفات. يعرض `--json` النتيجة بصيغة JSON.

```bash
php vendor/bin/docara list page --json
```

## `inspect`

```bash
php vendor/bin/docara inspect <kind> <id> [--json]
```

يعرض كائنا مسجّلا واحدا مع معلومات عن مالكه ومصدره. الأنواع المتاحة هي `page` و`source` و`smart` و`binding` و`layout` و`view` و`section` و`block` و`provider` و`schema` و`fixture` و`state`. يعرض `--json` النتيجة بصيغة JSON.

```bash
php vendor/bin/docara inspect page /ar/start/ --json
php vendor/bin/docara inspect source simai-framework:component.buttons --json
```

## `schema`

```bash
php vendor/bin/docara schema <kind> [--json]
```

يعرض مخطط JSON المعمول به لأحد أجزاء حزمة التطوير: `smart` أو `layout` أو `view` أو `section` أو `block` أو `binding` أو `authoring` أو `documentation-source` أو `documentation-tracking` أو `capabilities` أو `upgrade-plan` أو `upgrade-result` أو `upgrade-journal`، ويمكن أيضا تحديد اسم ملف `*.schema.json`. يعرض `--json` النتيجة بصيغة JSON.

## `validate`

```bash
php vendor/bin/docara validate <kind> [id] [--json]
```

يفحص المشروع أو الصفحة أو مصدر التوثيق أو مكوّن Smart أو عنصر التصميم باستخدام خدمات الإنتاج نفسها التي يستخدمها البناء. الأنواع المتاحة هي `project` و`page` و`source` و`smart` و`layout` و`view` و`section` و`block`. يعرض `--json` النتيجة بصيغة JSON.

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /ar/start/ --json
```

يعيّن الملف الاختياري `docara.authoring.json` أحد ملفات التعريف المدمجة للصفحة: `landing` أو `article` أو `tutorial` أو `how_to` أو `reference` أو `explanation`. إذا غاب الملف فلا يجري فحص ملف التعريف. يبيّن الفحص أوجه النقص البنيوية القابلة للقياس، ويترك قائمة مراجعة للمضمون بحالة `review_required`، من دون استدعاء الذكاء الاصطناعي أو تعديل Markdown. راجع [ملفات تعريف الصفحات](/ar/authoring/page-profiles/) لمعرفة صيغة الملف والملفات المتاحة.

## `scaffold`

```bash
php vendor/bin/docara scaffold page [<route>] --type=how_to --title="..." [--locale=ar] [--json]
php vendor/bin/docara scaffold <kind> <id> [--locale=ar] [--title="..."] \
  [--profile=how_to] [--source=<id>] [--entity=<key>] --dry-run [--json]
php vendor/bin/docara scaffold --apply=<plan-sha256> [--json]
```

ينشئ خطة لتوليد الهيكل الأولي مرتبطة ببصمة، ويتيح تطبيقها بخطوة صريحة. النوع هو `smart` أو `design` أو `page`، ويمثل `id` معرّف العنصر أو مسار الصفحة بالنسبة إلى اللغة. عند إنشاء صفحة من دون `--dry-run` ينشئها الأمر مباشرة من قالب نوعها. إذا لم تحدد `<route>` يُشتق المسار من النوع والعنوان، مثل `how-to/rotate-the-keys`. راجع [إنشاء صفحة بحسب النوع](/ar/authoring/page-profiles/#إنشاء-صفحة-بحسب-النوع).

- يحدد `--locale` لغة مهيأة للصفحة. لغة الموقع الأساسية هي الافتراضية.
- يحدد `--title` عنوان الصفحة.
- يحدد `--type` نوع الصفحة ويؤدي وظيفة `--profile` نفسها.
- يحدد `--profile` ملف تعريف مدمجا للصفحة.
- يختار `--template` قالبا من `docara.authoring.json`، فتُضاف أقسامه إلى الصفحة بالترتيب. راجع [قوالب الصفحات](/ar/authoring/page-templates/).
- يحدد `--source` معرّف مصدر توثيق مهيأ.
- يحدد `--entity` مفتاحا ثابتا لكيان المصدر.
- ينشئ `--dry-run` خطة قابلة لإعادة الإنتاج من المدخلات نفسها لمراجعتها.
- يطبق `--apply` الخطة المحددة ببصمة SHA-256 بعد إعادة فحص المدخلات.
- يعرض `--json` النتيجة بصيغة JSON.

```bash
php vendor/bin/docara scaffold page guides/new-page \
  --locale=ar --title="صفحة جديدة" --profile=how_to --dry-run --json
php vendor/bin/docara scaffold --apply=<plan-sha256> --json
```

لا يولّد الأمر إلا صفحات Markdown غير الموجودة. عدّل الصفحة الموجودة مباشرة ثم شغّل `validate` وأمر البناء و`verify-static`. عند التوليد من مصدر يستمد الأمر العنوان والبنية القابلة للقياس من العقد دون اختلاق واجهة برمجة أو مثال غير معروف:

```bash
php vendor/bin/docara scaffold page /ar/components/new-component/ \
  --source=simai-framework --entity=component.new-component \
  --locale=ar --profile=reference --dry-run --json
```

## `documentation`

```bash
php vendor/bin/docara documentation status [--source=<id>] [--kind=<kind>] [--status=<status>] [--json]
php vendor/bin/docara documentation accept --source=<id> --key=<key> \
  --route=<route> --example=<case>=<example-id> \
  --review=ai_verified|human_reviewed --dry-run [--json]
php vendor/bin/docara documentation accept --apply=<plan-sha256> [--json]
php vendor/bin/docara documentation linkage [--source=<id>] [--today=<yyyy-mm-dd>] [--json]
```

الإجراءات المتاحة هي `status` و`accept` و`linkage`. يربط الإعداد الاختياري `documentation_tracking` ملفات Markdown والأمثلة المشتركة بالعقد العام للمشروع المصدر.

- يحدد `--source` معرّف مصدر توثيق مهيأ.
- يرشح `--kind` النتائج بحسب نوع الكيان.
- يرشح `--status` التقرير بحسب الحالة.
- يحدد `--key` مفتاح الكيان الثابت في المصدر.
- يحدد `--route` المسار العام للصفحة بلغة المصدر. لا حاجة إليه مع مصدر `page_sources`، لأن مفتاحه هو عنوان الصفحة أصلًا.
- يربط `--example` حالة مطلوبة بمثال بصيغة `case=example/id`. يمكنك تكرار الخيار.
- يقبل `--review` القيمة `ai_verified` (الافتراضية) أو `human_reviewed`.
- يستبعد `--exclude-reason` الكيان عمدا مع بيان سبب واضح.
- يُنشئ `--dry-run` خطة قبول مرتبطة ببصمة.
- يطبّق `--apply` الخطة المحددة ببصمة SHA-256.
- يحدد `--today` لأمر `linkage` التاريخ المرجعي لمقارنته بالمهلة المحددة للأسماء القديمة.
- يعرض `--json` النتيجة بصيغة JSON.

إذا ضُبط `linkage` للمصدر، يقارن إجراء `linkage` الصفحات بإصدار SIMAI Framework وفق معيار `simai.linkage` ويبيّن الصفحات التي تصف مكوّنات تغيّرت منذ الإصدار `since`، مع اقتباس من سجل التغييرات. يكتب البناء النتيجة نفسها في `build_<environment>.docara/framework-linkage.json` ويستمر حتى إن ظهرت تغييرات.

تكتفي أوامر `status` و`validate` والبناء بقراءة المدخلات. ينشئ البناء سجل `build_<environment>.docara/documentation-status.json` ويستمر مهما كانت حالات المراجعة التحريرية. والاستثناء هو `documentation_tracking.strict_sections`: توقف صفحة بالحالة `changed` أو `missing` في قسم صارم البناء، وينتهي `status` بالرمز 1. ولا يتغير `documentation.lock.json` إلا بتطبيق خطة مرتبطة ببصمة ما دامت مدخلاتها مطابقة.

```bash
php vendor/bin/docara documentation status --source=simai-framework --kind=component --json
php vendor/bin/docara documentation accept \
  --source=simai-framework --key=component.buttons \
  --route=/ru/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
```

## `translations`

```text
php vendor/bin/docara translations status [--locale=ar] [--status=stale] [--kind=page|lang] [--check] [--json]
php vendor/bin/docara translations accept --locale=ar --key=<key> --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --locale=ar [--key=<key> ...] [--prefix=<prefix>] [--status=<status>] [--kind=page|lang] --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

الإجراء المتاح هو `status` أو `accept`.

- يحدد `--locale` اللغة المستهدفة.
- يرشح `--status` التقرير بحسب الحالة. ومع `accept` يقبل جميع النتائج التي يعرضها التقرير بعد التصفية.
- يحدد `--kind` النوع: `page` للصفحات أو `lang` لمفاتيح `lang.json`. يعرض `status` النوعين عند حذف `--kind`، بينما يعالج `accept` الصفحات (`page`) عند حذف `--kind`.
- يحدد `--key` مفتاح الترجمة. كرر الخيار لقبول عدة مفاتيح.
- يقبل `--prefix` جميع المفاتيح بالحالة `unverified` أو `stale` التي تبدأ بالبادئة المحددة، مثل قسم `guide/`.
- يقبل `--review` القيمة `ai_verified` (الافتراضية) أو `human_reviewed`.
- يستبعد `--exclude-reason` زوج اللغة والمفتاح عمدا، ويشترط دائما سببا واضحا.
- ينشئ `--dry-run` خطة قبول يمكن فحصها.
- يطبّق `--apply` الخطة المحددة ببصمة SHA-256 في عملية ذرّية.
- يعرض `--json` النتيجة بصيغة JSON.

ينشئ `--key` واحد دون `--prefix` و`--status` خطة المفتاح الواحد المعتادة، وهي التي تقبل `--exclude-reason`. أما تحديد عدة مفاتيح أو بادئة أو حالة فينشئ خطة لمجموعة: يحوي `accepted` العناصر المقبولة من الحالتين `unverified` و`stale`، ويحوي `skipped` العناصر المختارة ذات الحالات الأخرى التي تبقى كما هي. إذا خلت المجموعة يعيد الأمر الخطأ `TRANSLATION_ACCEPT_SELECTION_EMPTY`.

عند ضبط `translation_tracking.mode: "publish-current"` لا ينشر البناء إلا الترجمات الحالية ويعرض قائمة الصفحات والنصوص المؤجلة. راجع [موقع متعدد اللغات](/ar/authoring/multilingual-site/).

يقرأ `status` الملفات المصدرية وملف القفل فقط. عند تفعيل `translation_tracking` ينشئ البناء المعتاد أيضا سجل `build_<environment>.docara/translation-status.json`. تظهر المشكلات المكتشفة كتحذير ويستمر البناء بنجاح. يغيّر `--apply` ملف القفل المحدد وحده، وفقط عند تطابق بصمات جميع المدخلات مع الخطة.

## `locale`

```text
php vendor/bin/docara locale add <code> [--default] [--label=<label>] [--direction=ltr|rtl] [--dry-run] [--json]
```

الإجراء المتاح هو `add`. رمز اللغة وسم BCP 47 يبدأ برمز لغة من حرفين أو ثلاثة، مثل `en` و`de` و`fr-CA`.

- يعيّن `--default` اللغة الأساسية (`default_locale`). يشترط وجود صفحة رئيسية منشورة لهذه اللغة في `content/<code>/index.md`.
- يحدد `--label` تسمية اللغة في مبدّل اللغات. التسمية الافتراضية هي اسم اللغة المكتوب بها.
- يحدد `--direction` اتجاه الكتابة `ltr` أو `rtl`. الافتراضي هو الاتجاه المعتاد للغة.
- يعرض `--dry-run` جميع التغييرات من دون كتابة ملفات.
- يعرض `--json` النتيجة بصيغة JSON.

يضيف الأمر اللغة إلى `docara.json` وينشئ `content/<code>/lang.json` ومسودة للصفحة الرئيسية عند عدم وجود صفحات، كما يفعّل `translation_tracking`. مع `--default` يضيف بادئات اللغة إلى المسارات ويسجل في `redirects.json` تحويلات من عناوين اللغة الأساسية السابقة. تُكتب الملفات كلها معا، أو تبقى جميعها كما هي عند الإخفاق. راجع [موقع متعدد اللغات](/ar/authoring/multilingual-site/).

## `atlas`

```bash
php vendor/bin/docara atlas [--json]
```

يعرض أطلس التصميم الذي يُولّد بصورة قابلة لإعادة الإنتاج من السجلات المعتمدة. يضم عناصر التصميم ومكوّنات Smart مع إعداداتها المسبقة والارتباطات مع طرق عرضها. يعرض `--json` النتيجة بصيغة JSON.

## `preview`

```bash
php vendor/bin/docara preview <target> [--page=/route/] [--selector=<id>] [--json]
php vendor/bin/docara preview <target> --watch [--interval=250] [--max-cycles=0]
```

ينشئ معاينة محدودة النطاق عبر مسار العرض المستخدم في الإنتاج. يقبل `target` القيم `smart` أو `region` أو `layout` أو `page`.

- يحدد `--page` المسار العام الذي يوفّر سياق الإنتاج.
- يحدد `--selector` معرّف مكوّن Smart أو اسم المنطقة عند معاينة هدف محدّد.
- يعرض `--json` النتيجة بصيغة JSON.
- يراقب `--watch` تبعيات الهدف باستخدام PHP وحدها.
- يحدد `--interval` الفاصل بين عمليات التحقق بالملّي ثانية (افتراضيا `250`).
- يحدد `--max-cycles` أقصى عدد لدورات المراقبة. تستمر القيمة `0` حتى المقاطعة.

## `test`

```bash
php vendor/bin/docara test <kind> <id> [--page=/route/] [--json]
```

يتحقق من حالة اختبار مُعلنة لمكوّن Smart أو لتخطيط ويعرضها باستخدام PreviewKernel. يقبل `kind` القيمة `smart` أو `layout`. يحدد `--page` المسار العام لسياق الإنتاج ويعرض `--json` النتيجة بصيغة JSON.

## `qa`

```bash
php vendor/bin/docara qa report [--env=local] [--top=10] [--html] [--min-score=N] [--json]
php vendor/bin/docara qa review-packet [route] [--env=local] [--json]
php vendor/bin/docara qa <smart|region|layout> <id> --page=/route/ --dry-run [--json]
php vendor/bin/docara qa --finalize-reference=<draft> [--json]
php vendor/bin/docara qa --verify=<plan-sha256> [--json]
```

يفحص `qa report` الموقع المبني في `build_<env>/` ويمنح التوثيق درجة من 0 إلى 100. يعرض الدرجة الإجمالية ودرجات المجموعات وقائمة الإصلاحات ذات الأولوية، ويكتب `build_<env>.docara/quality-report.json`. ابنِ الموقع أولا بالأمر `build <env>` للبيئة نفسها.

- يحدد `--env` البناء المطلوب فحصه. القيمة الافتراضية هي `local`.
- يحدد `--top` عدد العناصر المعروضة في قائمة «Fix first». القيمة الافتراضية 10.
- ينشئ `--html` أيضا ملف `build_<env>.docara/quality-report.html` للاستخدام خارج الموقع المنشور.
- يفعّل `--min-score` الوضع الصارم: إذا انخفضت الدرجة عن الحد المحدد، يعيد الأمر رمز الخروج 1 مع `QUALITY_SCORE_BELOW_MINIMUM`. عند حذف الخيار يُستخدم `quality.min_score` من `docara.authoring.json`.

يكتب `qa review-packet` في `build_<env>.docara/review-packets/` أسئلة لمراجعة مضمون صفحة واحدة إذا حددت عنوانها، أو الموقع كله إذا حذفته، ويرفق نصوص الصفحات وملفات تعريفها ومصادرها. يجيب عن الأسئلة مراجع بشري أو مساعد ذكاء اصطناعي، ويتولى Docara إعدادها فقط. راجع [جودة التوثيق](/ar/authoring/documentation-quality/).

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/bin/docara qa review-packet /ar/start/quick-start/ --env=production
```

تتيح الأنواع `smart` و`region` و`layout` إعداد خطة لاختبارات المتصفح وإمكانية الوصول والمظهر أو التحقق من نتائجها. تُجرى هذه الاختبارات الاختيارية في معاينة معزولة عبر مسار العرض المستخدم في الإنتاج.

- يحدد `--page` المسار العام للصفحة قيد الفحص، وهو مطلوب مع `--dry-run`.
- ينشر `--dry-run` المعاينة وينشئ خطة سيناريوهات قابلة لإعادة الإنتاج. إذا لم تُمرر `--dry-run` مع مسار غير فارغ في `--page`، ولم تستخدم `--verify` أو `--finalize-reference`، يعيد الأمر `QA_DRY_RUN_REQUIRED`.
- يتحقق `--finalize-reference` من مسودة المرجع المحفوظة ويربط ملف بيانها بخطة جديدة غير قابلة للتعديل.
- يتحقق `--verify` من تقرير الاختبار الخارجي باستخدام بصمة SHA-256 للخطة.
- يعرض `--json` النتيجة بصيغة JSON.

## أول تشغيل مع التحقق من الناتج

```bash
mkdir /path/to/site
cd /path/to/site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=ru
php vendor/bin/docara capabilities --json
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```
