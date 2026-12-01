---
description: "أنشئ مكوّنًا خاصًا بمشروعك باستخدام scaffold، ونسّقه بأصناف SIMAI Framework، ثم أضفه إلى صفحة واختبره في نحو 20 دقيقة."
tags: [درس, smart, scaffold]
profile: tutorial
---

# درس تطبيقي: أول مكوّن خاص بالمشروع

عندما لا تكفي الكتل الجاهزة، يمكنك إضافة مكوّن من تصميمك. في هذا الدرس ستنشئ بطاقة إعلان لها عنوان ونص، وتنسّقها بأصناف SIMAI Framework، وتعرضها على الصفحة الرئيسية. يستغرق الدرس نحو 20 دقيقة.

ستنفّذ ست خطوات:

1. تحديد نطاق أسماء مكوّنات المشروع.
2. إعداد خطة لإنشاء ملفات المكوّن.
3. تطبيق الخطة.
4. تنسيق قالب العرض.
5. إدراج المكوّن في الصفحة.
6. بناء الموقع والتحقق من النتيجة.

استخدم المشروع الذي أنشأته في [دليل البدء السريع](/ar/start/quick-start/). تفترض المسارات أدناه أنك بدأت بالقالب الإنجليزي باستخدام `php vendor/bin/docara init . --lang=en`. إذا كنت قد أعددت النسخة العربية في درس صفحة الهبوط، فاستخدم `content/ar/index.md` بدلًا من `content/en/index.md`.

## 1. حدّد نطاق الأسماء

تبدأ أسماء المكوّنات الخاصة بالمشروع ببادئة مشتركة لتمييزها عن المكوّنات المدمجة. أضف الحقل `smart` إلى `docara.json`:

```json {title="docara.json"}
{
  "smart": { "namespace": "project" }
}
```

احتفظ ببقية إعدادات الملف. النطاقان `ui` و`docara` محجوزان للمكوّنات المدمجة.

## 2. أنشئ خطة لملفات المكوّن

```bash
php vendor/bin/docara scaffold smart project.notice-card --dry-run
```

تعرض المحاكاة الملفات المزمع إنشاؤها دون كتابتها. وستجد معرّف الخطة في الحقل `plan_id`:

```text
"plan_id": "3fe97af5…"
```

## 3. طبّق الخطة

استبدل `<plan_id>` بالمعرّف الكامل الذي عرضه الأمر السابق:

```bash
php vendor/bin/docara scaffold --apply=<plan_id>
```

ستجد الملفات الثلاثة التالية:

```text
smart/project.notice-card/
  manifest.json          وصف المكوّن ومعاملاته والغرض منه ومعلومات إمكانية الوصول
  view/default.json      طريقة العرض الافتراضية
  template/default.php   القالب الذي يولّد HTML
```

يعرّف `manifest.json` معاملين إلزاميين هما `title` و`text`. تحقّق من الملفات التي أنشأها الأمر:

```bash
php vendor/bin/docara validate smart project.notice-card
```

ينبغي أن تظهر العلامة `PASS` أمام كل فحص.

## 4. نسّق قالب العرض

يتلقى القالب المعاملات في `$props` ويولّد HTML. استبدل محتوى الملف `smart/project.notice-card/template/default.php` بما يلي:

```php {title="smart/project.notice-card/template/default.php"}
<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = htmlspecialchars((string) ($props['text'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo '<aside data-docara-smart="project.notice-card" class="flex flex-col gap-1/2 p-2 radius-surface border bg-surface-page m-bottom-1">'
    . '<strong>' . $title . '</strong>'
    . '<p class="m-0">' . $text . '</p>'
    . '</aside>';
```

- تحوّل الدالة `htmlspecialchars` المحارف الخاصة إلى كيانات HTML حتى يُعرض ما يمرّره المستخدم في المعاملات كنص. أبقِ هذا الاستدعاء عند تعديل القالب.
- الأصناف `flex` و`p-2` و`radius-surface` و`border` و`bg-surface-page` أدوات تنسيق من SIMAI Framework. يحمّل Docara الأنماط اللازمة لها، وتتكيّف الألوان مع المظهر الفاتح أو الداكن.

## 5. أدرج المكوّن في الصفحة

أضف الكتلة التالية إلى نهاية `content/en/index.md` أو إلى الصفحة الرئيسية العربية في مشروعك:

```markdown
:::project.notice-card
{"title":"إصدار جديد","text":"حدّثنا الخدمة وأصبح البحث أسرع."}
:::
```

اكتب المعاملات بصيغة JSON بين سطر فتح الكتلة وسطر الإغلاق `:::`.

## 6. ابنِ الموقع وتحقّق منه

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

افتح `http://127.0.0.1:8000/` وانتقل إلى أسفل الصفحة الرئيسية. ستجد بطاقة ذات إطار، تحمل العنوان «إصدار جديد» وتحته النص «حدّثنا الخدمة وأصبح البحث أسرع.». اضغط على `Ctrl+C` لإيقاف المعاينة.

جرّب الآن التحقق من المعاملات: احذف الحقل `"text"` من استدعاء المكوّن مع إبقاء JSON صالحًا، ثم أعِد بناء الموقع. سيتوقف البناء برسالة مثل:

```text
[PORTABLE_SMART_PROPS_INVALID] Portable Smart [project.notice-card] has invalid [props.text.required]. Source [content/en/index.md:38:1].
```

تحدّد الرسالة المعامل المفقود وموضعه في صفحتك. أعد الحقل `"text"` بعد التجربة.

## استكشاف الأخطاء

| الرسالة | طريقة المعالجة |
| --- | --- |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | تأكّد من أن اسم المكوّن يبدأ بنطاق الأسماء الذي حدّدته في `docara.json` في الخطوة الأولى. في هذا المثال يكون الاسم على هيئة `project.<name>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | انسخ قيمة `plan_id` كاملة ومرّرها إلى `--apply`. |
| `SCAFFOLD_TARGET_EXISTS` | يوجد مكوّن بهذا الاسم بالفعل. اختر اسمًا آخر. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | راجع كتابة اسم المكوّن في الصفحة وطابقه مع اسمه في `smart/`. |

تجد الرموز الأخرى في [مرجع أخطاء أدوات المطوّر](/ar/reference/errors/developer/) وفي [قسم مكوّنات المشروع ضمن أخطاء التخصيص والتوسعة](/ar/reference/errors/extend/#مكوّنات-المشروع).

## الخطوات التالية

- تعرّف على طريقة تنظيم الأنماط والسكربتات في `assets/`، وعلى طرق العرض والإعدادات المسبقة، في [دليل مكوّنات Smart](/ar/development/smart-components/).
- اتّبع مسار العمل الكامل من إعداد الخطة إلى التحقق منها في [دليل أدوات المطوّر ووكيل الذكاء الاصطناعي](/ar/development/developer-sdk/).
- يمكنك إدراج المكوّن داخل [مساحة محتوى منسّقة](/ar/components/layout/surface/) بعد التصريح بأنه قابل للتضمين.
