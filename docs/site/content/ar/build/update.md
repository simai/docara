---
description: حدّث Docara بالأمر upgrade بعد اختبار الإصدار المرشّح، وتعرّف على التراجع دون اتصال، ومزامنة المحرّك باستخدام update، والانتقال اليدوي من 2.x إلى 3.0.
tags: [تحديث, upgrade, update, تراجع, rollback, ترحيل-3]
---

# تحديث Docara

لتحديث Docara، شغّل أمر التحديث من داخل المشروع. لا تجري التحديثات في الخلفية، ولا يحتاج Docara إلى الاتصال بالشبكة عند بناء الموقع أو تشغيل خادم المعاينة.

## التحديث المعتاد

```bash
git status --short
php vendor/bin/docara upgrade
```

ينفّذ Docara الخطوات التالية تلقائيًا:

1. يتحقق من بيئة تشغيل Composer المحلية للمشروع، وإصدار PHP، وملكية الملفات، وملف قفل Framework، وأي عمليات تحديث غير مكتملة.
2. يختار أحدث إصدار تصحيحي أو فرعي مستقر ضمن الإصدار الرئيسي الحالي، وفق القيود الواردة في `composer.json`.
3. يجهّز نسخة مرشّحة منفصلة في `.docara/upgrades/<id>/`.
4. يستخدم النسخة المرشّحة لتشغيل `doctor` و`validate project`، ومزامنة المحرّك، وبناء نسخة الإنتاج، وتشغيل `verify-static` على نسخة معزولة من المشروع.
5. يعيد التحقق من بصمات جميع المدخلات.
6. بعد نجاح التحقق، يستبدل التبعيات والمحرّك ونسخة الموقع التي اجتازت الفحص.

إذا فشلت أي خطوة، تُستعاد محليًا النسخ الأصلية من `composer.lock` و`vendor/` والمحرّك وآخر نسخة بناء اجتازت الفحص. يحتفظ المشروع بملفات Markdown والأمثلة والموارد والإعدادات والترجمات وملفات Smart والتصميم وملف قفل Framework كما هي.

## التحقق ومعاينة خطة التحديث

```bash
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.6.0 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
```

يقبل `--to` رقم إصدار مستقر محددًا بالصيغة `X.Y.Z`. ويرفض أسماء الفروع و`dev` و`latest` ونطاقات الإصدارات والإصدارات التمهيدية. يجب أن يقع الإصدار ضمن الإصدار الرئيسي الحالي وأن يطابق قيد Composer في المشروع. تفقد الخطة صلاحيتها إذا تغيّر أي من مدخلاتها، بما في ذلك `composer.json` أو `composer.lock` أو المحرّك أو المحتوى أو الأمثلة أو الموارد أو الإعدادات أو ملف قفل Framework أو نسخة البناء السابقة التي اجتازت الفحص.

## التراجع دون اتصال بالشبكة

```bash
php vendor/bin/docara upgrade --rollback=latest
# أو استخدم قيمة rollback_id المحددة في نتيجة apply
php vendor/bin/docara upgrade --rollback=<id>
```

قبل تطبيق التحديث، يحفظ Docara مجموعتي التبعيات محليًا. لذا يمكن التراجع من دون الاتصال بـ Packagist أو أي خدمة خارجية. إذا عُدّلت بيئة التشغيل بعد تطبيق التحديث، يتوقف التراجع التلقائي حفاظًا على التغييرات اللاحقة.

## الترقية إلى إصدار رئيسي جديد

يعمل `upgrade` ضمن الإصدار الرئيسي الحالي فقط. عند طلب إصدار رئيسي آخر، مثل تشغيل `upgrade --to=3.0.0` في مشروع يستخدم Docara 2.x، يعيد الأمر الخطأ `MAJOR_UPGRADE_REQUIRED`. اتّبع خطوات [الانتقال من 2.x إلى 3.0](#الانتقال-من-2-x-إلى-3-0) أدناه.

## مشروع قديم بلا ملف ملكية

يظل المحرّك القديم في مكانه. إذا كان المشروع يتضمّن توثيقًا بالفعل لكنه يفتقر إلى `.docara/engine`، فأنشئ بيئة تشغيل محلية للمشروع واعتمد المحرّك الذي تديره الحزمة. يلزم ذلك مرة واحدة:

```bash
composer require simai/docara:^3.0
php vendor/bin/docara capabilities --json
php vendor/bin/docara update --dry-run --adopt --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --verify --json
php vendor/bin/docara upgrade --check --json
```

راجع العمليات التي تعرضها المعاينة قبل تشغيل `--apply`. ينشئ الاعتماد مجلد `.docara/engine` الذي تديره الحزمة، ويحافظ على ملفات Markdown والإعدادات والأمثلة والموارد. إذا شغّلت `upgrade` قبل الاعتماد، فسيعيد Docara الخطأ `UPGRADE_ENGINE_ADOPTION_REQUIRED` ويعرض الخطوات نفسها. بعد الاعتماد، استخدم `upgrade` للتحديثات المتوافقة اللاحقة.

## المزامنة المباشرة باستخدام `update`

استخدم `update` لمزامنة `.docara/engine` وحده من إصدار الحزمة المحدد مسبقًا. يتحقق الأمر من ملكية الملفات بالرجوع إلى ملف الملكية:

```bash
php vendor/bin/docara update --verify --json
php vendor/bin/docara update --dry-run --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --rollback=latest
```

عند تشغيل `update` من دون تحديد إجراء، ينفّذ `--verify`. لا يشغّل Composer ولا يغيّر ملف قفل التبعيات. تجنّب تعديل `.docara` أو `vendor/` أو `build_production` يدويًا. تعرض `--dry-run` خطة ثابتة مرتبطة ببصمة تحقق، وتطبّق `--apply` الخطة نفسها.

الأمر `init --update` معطّل. إذا شغّلته، يعيد خطأً يوضح تسلسل المزامنة: ابدأ بـ `update --verify`، ثم عاين الخطة باستخدام `--dry-run`، ثم طبّقها صراحةً باستخدام `--apply`.

## الانتقال من 2.x إلى 3.0

Docara 3.0 إصدار رئيسي جديد. لترحيل مشروع يستخدم 2.x، اتّبع الخطوات اليدوية أدناه. تحتفظ خلال الترحيل بمحتوى Markdown وإعدادات المشروع وترجماته وموارده.

### ما الذي تغيّر؟

#### تتضمّن الحزمة إصدار Framework

يتضمّن Docara 3.0 إصدارًا محددًا من SIMAI Framework من المستودع العام `simai/ui`، مع بيئة تشغيل Composition Recipe. تأتي ملفات Core من `distr/` وملفات Smart من `distr/smart/` في المراجعة نفسها. تختلف مراجعة Framework باختلاف إصدار Docara:
`ui-82fc0ba882ba` للإصدارات 3.0.0–3.0.5،
و`ui-25beeb814ae8` للإصدارات 3.1.0–3.5.0،
و`ui-32c7a64e4575` للإصدارات 3.6.0–3.9.1،
و`ui-7153f7a9c092` للإصدارات 3.10.0–3.11.1،
و`ui-c3015f76bcc2` للإصدارات 3.12.0–3.12.2،
و`ui-2a671352d67b` للإصدارات 3.13.0–3.13.1،
و`ui-b4a77681f0a7` للإصدارات 3.14.0–3.14.2،
و`ui-7fb26d395af2` للإصدار 3.14.3،
و`ui-141822273efe` للإصدارات 3.15.0–3.17.0،
و`ui-dc9fc39aeb26` للإصدارات 3.18.0–3.19.0،
و`ui-73df5d1b4d4c` للإصدار 3.20.0،
و`ui-da57c86bfa12` للإصدارات 3.21.0–3.22.0،
و`ui-23a7f858ed53` للإصدارات اللاحقة. لم يعد البناء يتطلب نسخة منفصلة من Framework. يمكنك إزالة المتغيرين `DOCARA_SIMAI_UI_ROOT` و`SIMAI_UI_ROOT` من بيئة البناء والتكامل المستمر. تحتاج إليهما فقط إذا اخترت توزيعة أخرى تطبّق مواصفة Recipe نفسها.

لا يزال جهاز البناء يحتاج إلى Node.js 20 أو أحدث لتشغيل Recipe. إذا لم يكن `node` متاحًا في `PATH`، فاضبط `DOCARA_NODE_BINARY`. يبقى الموقع الناتج ثابتًا.

#### ملف قفل Framework في المشروع

- يمكنك البناء باستخدام إصدار الحزمة مع ملف القفل `simai-framework.lock.json` المرفق بـ Docara 2.18 من دون تعديله.
- إذا حدّد ملف القفل مراجعة أقدم من Smart، يستخدم البناء النسخة المحمولة القديمة من Smart. لاستخدام الإصدار المرفق بالحزمة، استبدل ملف قفل المشروع بالملف `vendor/simai/docara/stubs/portable/simai-framework.lock.json`.

#### المكوّنان `sf-admin-menu` و`sf-table`

انتقل `sf-admin-menu` و`sf-table` من الإصدار الحر من SIMAI Framework إلى حزمة مكوّنات SIMAI التجارية. عدّل الصفحات التي تستخدمهما. يمكنك مثلًا استبدال `sf-table` بجدول Markdown عادي، كما يوضّح [دليل جداول Markdown](/ar/authoring/markdown/#الجداول).

#### المشروع الجديد وسطر الأوامر

- يقبل `docara init` الخيارين `--template=minimal|showcase` و`--lang=en|ru`. القالب الافتراضي هو `minimal` باللغة الإنجليزية. ينشئ صفحة رئيسية وصفحة عن كتابة الصفحات وصفحة للمكوّنات، بلغة واحدة ومن دون بادئة لغة في المسارات. لإنشاء كتالوج المكوّنات شغّل `init . --template=showcase --lang=ru`. راجع [البدء السريع](/ar/start/quick-start/).
- يعرض `docara` من دون وسائط و`docara list` من دون تحديد نوع قائمة الأوامر، ويعرض `docara --version` رقم الإصدار. للاطّلاع على القائمة الكاملة، راجع [مرجع سطر الأوامر](/ar/reference/cli/).

#### ناتج البناء

- تُنشر الموارد المشتركة مرة واحدة في `<base_url>_docara/`، ولا تُنسخ داخل بادئة كل لغة مثل `/ru/_docara/`.
- تُكتب النصوص التي يدرجها Docara في الصفحات بلغة الصفحة، ومنها عناوين جداول مرجع المخططات، ونص فهرس Atlas، والعنوان الافتراضي لـ `internal_preview`، وتسمية المثال في القالب. ويُستخدم النص الإنجليزي للغات التي تفتقر إلى نص مضمّن.
- تتضمّن بيانات كتالوج المكوّنات، في الحقل `metadata` لكل سجل في `_docara/component-catalog.json`، الحقل `release` لرقم إصدار Docara، والرابطين `source_url` و`history_url` اللذين يشيران إلى وسم الإصدار. أُزيلت الحقول `revision` و`author` و`changed_at`. حدّث أي أداة خارجية تعتمد عليها.

#### المتطلبات

يحدّد `composer.json` الخاص بالحزمة PHP 8.2 أو أحدث، والامتدادات `ctype` و`dom` و`intl` و`json` و`libxml` و`mbstring`. يرفض Composer تثبيت Docara 3.0 إذا كان أحد هذه الامتدادات مفقودًا.

### خطوات الانتقال

نفّذ الخطوات من مجلد المشروع.

#### 1. احفظ الحالة الحالية

```bash
git status --short
```

سجّل تغييراتك الحالية في Git أو احفظها مؤقتًا. احتفظ بآخر نسخة من `build_production` اجتازت الفحص حتى تتمكن من استعادتها.

#### 2. ثبّت Docara 3.0

```bash
composer require simai/docara:^3.0 -W
```

يسمح `-W` لـ Composer بتحديث تبعيات Docara مع الحزمة.

#### 3. زامن محرّك المشروع

```bash
php vendor/bin/docara update --verify
php vendor/bin/docara update --dry-run
php vendor/bin/docara update --apply
```

يتحقق `--verify` من ملكية الملفات، ويعرض `--dry-run` العمليات المحددة، ثم يحدّث `--apply` مجلد `.docara/engine` الذي تديره الحزمة وفق الخطة في عملية واحدة. تبقى ملفات المحتوى و`docara.json` وإعدادات الأقسام والصفحات كما هي. إذا لم يكن للمشروع ملف ملكية بعد، فعاين الخطة مع `--adopt` كما يوضّح قسم [مشروع قديم بلا ملف ملكية](#مشروع-قديم-بلا-ملف-ملكية).

#### 4. تحقّق من ملف قفل Framework

اعرض قيمة `runtime.pair_id` في `simai-framework.lock.json`:

```bash
php -r 'echo json_decode(file_get_contents("simai-framework.lock.json"), true)["runtime"]["pair_id"], PHP_EOL;'
```

يمكن البناء باستخدام إصدار الحزمة مع أي من القيم التالية:
`ui-23a7f858ed53` (الإصدار الحالي)،
و`ui-da57c86bfa12` (Docara 3.21.0–3.22.0)،
و`ui-73df5d1b4d4c` (Docara 3.20.0)،
و`ui-dc9fc39aeb26` (Docara 3.18.0–3.19.0)،
و`ui-141822273efe` (Docara 3.15.0–3.17.0)،
و`ui-7fb26d395af2` (Docara 3.14.3)،
و`ui-b4a77681f0a7` (Docara 3.14.0–3.14.2)،
و`ui-2a671352d67b` (Docara 3.13.0–3.13.1)،
و`ui-c3015f76bcc2` (Docara 3.12.0–3.12.2)،
و`ui-7153f7a9c092` (Docara 3.10.0–3.11.1)،
و`ui-32c7a64e4575` (Docara 3.6.0–3.9.1)،
و`ui-25beeb814ae8` (Docara 3.1.0–3.5.0)،
و`ui-82fc0ba882ba` (Docara 3.0.0–3.0.5)،
و`ui-4f5e5067afeb-smart-7d932ed51408` (ملف قفل Docara 2.18).
إذا ظهرت قيمة أخرى، فاستبدل ملف القفل:

```bash
cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
```

#### 5. ابحث عن المكوّنات التي أُزيلت

```bash
grep -rn "sf-admin-menu\|sf-table" content
```

عدّل الصفحات التي يعثر عليها الأمر.

#### 6. أزل متغيّرات Framework

إذا كنت تستخدم `DOCARA_SIMAI_UI_ROOT` و`SIMAI_UI_ROOT` للإشارة إلى نسخة من Framework لأغراض البناء فقط، فأزلهما من بيئة البناء والتكامل المستمر.

#### 7. ابنِ الموقع وتحقّق منه

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

افتح `http://127.0.0.1:8000` وتحقق من الصفحة الرئيسية وصفحة داخلية والبحث وتبديل المظهر والصفحات التي تتضمّن مكوّنات. ثم انشر مجلد البناء باتباع دليلي [الاستضافة](/ar/build/hosting/) و[النشر والتراجع](/ar/build/publish/).

للتحديثات المتوافقة اللاحقة ضمن سلسلة 3.x، شغّل `php vendor/bin/docara upgrade`.

## انظر أيضًا

- [النشر والتراجع](/ar/build/publish/)
- [رموز أخطاء التحديث](/ar/reference/errors/upgrade/)
- [الأمر upgrade](/ar/reference/cli/)
