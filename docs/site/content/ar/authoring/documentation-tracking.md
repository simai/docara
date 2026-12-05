---
description: "تحقّق من مواكبة الصفحات المرجعية والأمثلة للعقد العام للمشروع باستخدام ميزة التتبّع الاختيارية في Docara."
title: "متابعة حداثة التوثيق"
profile: reference
---

# متابعة حداثة التوثيق

تستطيع Docara إظهار الصفحات المرجعية والأمثلة التي تطابق الواجهة البرمجية العامة الحالية للمشروع. يمكنك تشغيل الموقع بالإعدادات المعتادة أو تفعيل `documentation_tracking` لإضافة هذا الفحص. في المثال التالي، اللغة المصدر للتوثيق هي الروسية.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## المصادر

يقرأ المزوّد المدمج `simai_framework` بيانات النواة والأدوات والمكوّنات العادية والذكية من عقد الإصدار المثبّت لبيئة تشغيل SIMAI Framework، ويتحقق من هويته باستخدام بصمته. وعند قراءة إصدار قديم لا يتضمن إشارة إلى هذا العقد، يستعين بمحوّل متوافق مع `rule.json` ويصدر تنبيهًا بأن الدقة محدودة. للمشاريع الأخرى، استخدم `provider: "contract_json"` وملفًا يطابق المخطط `docara.documentation_source.v1`. يضمّ العقد المعرّفات الثابتة والسلوك العام فقط، لذلك لا يؤثر تغيير تنسيق الشيفرة المصدرية في بصمته.

## الملفات التي تصفها الصفحة

يناسب المزوّد `page_sources` أي شيفرة بأي لغة برمجة: تذكر الصفحة الملفات التي تصفها، ويسجّل Docara بصمة SHA-256 لمحتواها عند اعتماد الصفحة. وإذا تغيّر أي ملف منها، تحصل الصفحة على الحالة `changed`، ويُظهر التقرير الملفات التي تغيّرت.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Settings
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots` — أسماء لمجلدات الشيفرة: مسار نسبي إلى مجلد الموقع (`../ui-source`) أو مسار مطلق. يبدأ المسار بصيغة `root:path` من هذا المجلد، أما المسار الذي لا يتضمن اسم جذر فيبدأ من مجلد الموقع.
- `routes` — أقسام من دون بادئة اللغة. تحصل صفحة لغة المصدر الواقعة فيها من دون `sources` على الحالة `unbound`. وإذا لم يُحدَّد `routes`، تُراقَب كل صفحات لغة المصدر.
- تعلن صفحة `source_locale` وحدها عن `sources`، وتتبعها الترجمات عبر [تتبّع الترجمات](/ar/authoring/multilingual-site/).
- يُسمح بالرمزين `*` و`?` في الجزء الأخير من المسار فقط: `src/view/*.scss`. ويؤدي النمط الذي لا يطابق أي ملف، وكذلك الملف المفقود، إلى الحالة `missing`.
- المسارات نسبية فقط: يوقف المسار المطلق و`..` و`\` والرابط الرمزي الذي يقود خارج الجذر عملية التحقق بخطأ.
- تُحسب بصمة بايتات الملف كما هي: تعديل تعليق أو تنسيق يجعل الصفحة أيضًا `changed`. لذلك اذكر أضيق مجموعة ممكنة من الملفات.

يتم الاعتماد بالخطة نفسها، ومفتاح الصفحة هو عنوانها:

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

استبعد الصفحة التي لا تصف شيفرة مع ذكر السبب:
`--key=/ru/guide/overview/ --exclude-reason="An overview without code" --dry-run`.

### الأقسام الصارمة

يضمّ `strict_sections` أقسامًا من دون بادئة اللغة. إذا وُجدت في أحد هذه الأقسام صفحة بالحالة `changed` أو `missing`، يتوقف البناء بالخطأ `DOCUMENTATION_STRICT_SECTION_BLOCKED`، وينتهي الأمر `docara documentation status` برمز غير صفري. أما الحالات `new` و`unverified` و`unbound` والصفحات خارج الأقسام الصارمة فتبقى في التقرير ولا توقف البناء. ومن دون `strict_sections` يكون كل ذلك تقريرًا فقط.

## الحالات

- `current` — اعتُمد المصدر وملف Markdown والأمثلة المطلوبة.
- `new` و`changed` — أُضيف عنصر جديد أو تغيّر العقد العام لعنصر قائم.
- `missing` و`missing_example` — فُقدت الصفحة أو أحد أمثلتها المطلوبة.
- `unverified` — عُدّل ملف Markdown أو أحد الأمثلة بعد اعتماده.
- `orphan` — لم يعد العنصر موجودًا في المصدر.
- `excluded` — تقرّر صراحةً أن العنصر لا يحتاج إلى توثيق، وسُجّل السبب.
- `unbound` — صفحة في قسم يتبع `page_sources` لا تعلن عن `sources`.

بالنسبة إلى `page_sources`، تعني `changed` أن ملفًا معلنًا واحدًا على الأقل قد تغيّر (يُدرج في `changed_sources`)، وتعني `missing` أن أحد المسارات لم يطابق أي ملف (يُدرج في `missing_sources`).

تظهر تعارضات المعرّفات والروابط الملتبسة في رسائل التشخيص التقنية، وتظلّ ظاهرة بصرف النظر عن حالة المراجعة التحريرية.

## المقارنة بإصدار SIMAI Framework

في `documentation_tracking.sources`، يمكن إضافة كتلة `linkage` إلى إعدادات المصدر لربط الصفحات بسجل تغييرات إصدار SIMAI Framework وفق المعيار `simai.linkage`. تتضمن الكتلة الحقول `inventory` و`since` و`changes` و`journal` و`usage` و`brought_up_on`. يعرض الأمر `docara documentation linkage` الصفحات التي توثّق مكوّنات تغيّرت منذ الإصدار المحدد في `since`، مع مقتطف من سجل التغييرات. يكتب البناء المعلومات نفسها في `build_<environment>.docara/framework-linkage.json` ويستمر حتى إذا اكتشف تغييرات. راجع [مرجع الأوامر](/ar/reference/cli/) لتفاصيل المعاملات.

## خطوات العمل عند استخدام وكيل

يبدأ الوكيل بقراءة ناتج `documentation status` ثم يفحص المصدر المعني باستخدام `inspect source`. بعد ذلك يعدّل Markdown والأمثلة المشتركة ويشغّل `validate project` ثم يبني الموقع ويفحصه باستخدام `verify-static`. للاعتماد خطوة منفصلة تبدأ بمعاينة الخطة باستخدام `documentation accept --dry-run`. إذا تغيّر أي مدخل، تفقد الخطة المُعدّة صلاحيتها. تنفّذ Docara هذه الفحوص محليًا، دون استدعاء خدمات ذكاء اصطناعي أو الاتصال بالشبكة أو إجراء تعديلات تلقائية على التوثيق.

## مواضيع ذات صلة

- [ملفات تعريف الصفحات](/ar/authoring/page-profiles/) — فحص اختياري آخر للصفحات.
- [الموقع متعدد اللغات](/ar/authoring/multilingual-site/) — متابعة حداثة الترجمات.
- [مرجع سطر الأوامر](/ar/reference/cli/) — أوامر `documentation`.
