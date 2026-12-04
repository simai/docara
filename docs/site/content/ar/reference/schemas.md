---
description: "مرجع مخططات JSON لملفات إعداد Docara وملفات البناء، مع أمثلة توضّح ما يتحقق منه المخطط والفحوص الإضافية التي يجريها البناء."
---

# مخططات JSON

يصف كل مخطط بنية أحد ملفات إعداد Docara أو ملفاته المساعدة. يستخدم Docara مواصفة JSON Schema Draft 2020-12، ويرفض الحقول المجهولة والقيم التي لا تطابق النوع المطلوب والمسارات غير الآمنة.

| معرّف المخطط | الملف | الغرض |
| --- | --- | --- |
| `docara.site.v1` | `docara.json` | إعدادات الموقع |
| `docara.section.v1` | `section.json` | إعدادات القسم القابلة للوراثة |
| `docara.page.v1` | `<page>.page.json` | إعدادات صفحة واحدة |
| `docara.redirects.v1` | الملف المحدد في `redirects_file` | تعريف عمليات إعادة التوجيه الداخلية |
| `docara.redirect_receipt.v2` | `build_<environment>.docara/redirects.json` | سجلّ نشر عمليات إعادة التوجيه، ويتضمّن لغة كل وجهة واتجاه الكتابة فيها والنصوص المعروضة. تقبل أداة التحقّق أيضًا سجلّات v1 الصادرة عن الإصدارات السابقة. |
| `docara.component_call.v1` | استدعاء المكوّن بعد توحيد صيغته | بنية المعرّف والمعاملات. تحدد قواعد اعتماد المكوّنات أيّها يمكن استدعاؤه. |
| `docara.framework_lock.v1` | `simai-framework.lock.json` | النسخ المثبّتة لبيئة التشغيل وبيانات تعريف المكوّنات والموارد |
| `https://schemas.simai.io/docara/component-catalog-entry/v1` | مدخلة في مصادر الحزمة | مدخلة واحدة في دليل المكوّنات |
| `https://schemas.simai.io/docara/typed-component-definition/v1` | `resources/component-catalog/typed/*.json` | تعريف مكوّن محدد النوع |
| `docara.effective_component_catalog.v1` | `_docara/component-catalog.json` | دليل المكوّنات المتاحة في بناء بعينه |
| `docara.search_index.v1` | `_docara/search-index.json` | فهرس البحث المحلي |
| `docara.lang.v1` | `content/<locale>/lang.json` | النصوص المشتركة لواجهة اللغة المحددة فقط |
| `docara.translation_lock.v1` | `translations.lock.json` | بصمات الترجمات المعتمدة ومستوى مراجعتها والاستثناءات |
| `docara.translation_status.v1` | `build_<environment>.docara/translation-status.json` | تقرير يعطي النتيجة نفسها للمدخلات نفسها عن صفحات كل لغة ومفاتيحها |
| `docara.documentation_source.v1` | ملف JSON في مصدر المشروع أو بيانات من موفّر مدمج | العقد العام لما يصفه التوثيق |
| `docara.documentation_lock.v1` | `documentation.lock.json` | الروابط المعتمدة بين الصفحات والأمثلة وبصمات واجهة البرمجة المصدرية |
| `docara.documentation_status.v1` | `build_<environment>.docara/documentation-status.json` | تقرير مستمد من الشيفرة المصدرية يبيّن مدى مواكبة التوثيق لها |
| `docara.authoring.v1` | `docara.authoring.json` | [ملفات تعريف الصفحات](/ar/authoring/page-profiles/) التي يستخدمها الأمر `docara validate page` |

يحدّد ملف المشروع `page-weight.json` حدود حجم الصفحات التي يفحصها البرنامج النصي `verify-page-weight.php`. لا يملك هذا الملف مخططًا في Docara. راجع [التحقق من البناء](/ar/build/verify/). يشرح دليل [إعادة التوجيه](/ar/authoring/redirects/) تنسيق `redirects.json`، ويشرح [مرجع نصوص الواجهة](/ar/reference/lang-json/) تنسيق `lang.json`.

## أمثلة قابلة للتحقق

إعداد صالح لموقع بأقل عدد من الحقول:

<!-- docara-example valid schema=site.schema.json -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json"
}
```

إعداد غير صالح لاحتوائه على حقل مجهول:

<!-- docara-example invalid schema=site.schema.json error=SCHEMA_VALIDATION_FAILED -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "unknown_setting": true
}
```

يوضّح المثال الثاني الخطأ المتوقع. استخدم المثال الأول أساسًا لإعداد مشروعك.

## الحقول ومستويات الإعداد

يشرح دليل [إعدادات الموقع والقسم والصفحة](/ar/settings/levels-and-inheritance/) الحقول المتاحة في كل مستوى وكيفية وراثتها وقيمها الافتراضية المضمّنة. وللاطلاع على جداول الحقول الكاملة وأنواعها وقواعد التحقق منها، راجع [docara.json](/ar/reference/docara-json/) و[section.json وpage.json](/ar/reference/section-and-page/).

يجب أن تحتوي مجموعة إعدادات العرض على حقل واحد على الأقل. تُرفض كل من `{}` و`[]`. لمسح القيم الموروثة صراحةً، استخدم `{"$reset": true}`. ويمكنك إضافة مفاتيح جديدة إلى المجموعة نفسها عند إعادة ضبطها. بعض القيم الأولية، مثل تفعيل البحث، تأتي من ملف `docara.json` المرفق بالقالب.

## دليل المكوّنات المتاحة في البناء

يجمع الدليل القابل للقراءة آليًا بين Markdown العادي ومكوّنات Docara محددة النوع والمكوّنات الذكية المعتمدة في إصدار الإطار المثبّت. قد تسجّل مدخلات الاحتياجات ميزات غير متاحة، لكنها لا توفّر صيغة لاستدعائها.

يحتوي جذر الدليل على بيانات ثابتة عن إصدار الإطار والموفّر، ومدخلات مرتبة، وبصمة `content_sha256`، وقائمة قصيرة بما يخرج عن نطاق ضمانات الدليل. تُحفظ المعاملات والحالات والقيود والأمثلة الدقيقة في مدخلات المصدر والأمثلة المرجعية وتُعرض في [مرجع المكوّنات](/ar/components/).

ينشئ البناء ملف `_docara/component-catalog.json`. لا يُعدّله المؤلف، ولا يمكن توسيع مجموعة المكوّنات الذكية المعتمدة بتعديل هذا الملف أو Markdown أو إعدادات العرض في JSON.

## خطة الصفحة بعد البناء

يحسب Docara لكل صفحة إعداداتها النهائية ومصدر كل قيمة قبل كتابة HTML. وتُسمّى النتيجة خطة الصفحة النهائية (resolved page plan).

يحتوي ملف `build_<environment>.docara/resolved-page-plans.json`، وهو إيصال بناء محفوظ بجوار مجلد الإخراج، على مصفوفة صفحات تتضمن البيانات التالية:

| الحقل | المعنى |
| --- | --- |
| `resolved_page_plan.configuration` | الإعدادات النهائية بعد الوراثة |
| `trace` | ملفات الإدخال ودور كل ملف ومخططه وبصمة SHA-256 الخاصة به |
| `provenance` | الملف الذي حدّد كل قيمة |
| `canonical_hash` | بصمة الصيغة الموحّدة للخطة |
| `component_runtime` | استدعاءات المكوّنات وخطة الموارد |
| `output`، `url` | مسار الملف على القرص وعنوانه العام |
| `declarative.plan.schema` | إصدار الخطة الكاملة `docara.resolved_render_plan.v2` |
| `declarative.plan.layout.view_tree` | البنية الآمنة التي حُدّدت للتخطيط |
| `declarative.plan.regions.*[].slots` | المواضع المسمّاة في القسم |
| `declarative.plan.regions.*[].blocks` | استدعاءات الكتل مع المعرّف الثابت والموضع والمكوّن الذكي |
| `declarative.plan.diagnostics` | نتائج تركيب الصفحة والتحقق من شجرة العرض |

تُستخدم الخطة للتشخيص والتكامل. لإجراء تغيير، عدّل ملف Markdown أو JSON المصدري ثم أعد بناء الموقع.

توجد القيم النهائية للحقول `/reading/breadcrumbs` و`/reading/toc` و`/reading/toc_depth` و`/reading/previous_next` في `configuration`، ويظهر مصدرها في `provenance`. يستخرج البناء مسار التنقل وفهرس العناوين وروابط الصفحات المجاورة من المحتوى والبنية المعتمدة للموقع. لذلك لا تُحفظ النتائج المحسوبة في الخطة كإعدادات قابلة للتحرير.

## فحوص إضافية أثناء البناء

يتحقق المخطط من بنية الملف. وأثناء البناء تُفحص أيضًا الأمور التالية:

- وجود المسارات وبقاؤها داخل المجلدات المخصصة لها.
- الروابط الرمزية ومجلدات الإخراج المحجوزة.
- نوع ملفات الهوية البصرية وحجمها وبصمتها.
- اتساق محتوى ملف قفل الإطار وثبات المراجع التي تحدد الإصدارات.
- بيانات تعريف المكوّنات ومعاملاتها وتبعياتها وتوزيع ملفات الموارد.
- انتماء كل صفحة إلى لغة مُعلنة، وصحة وسوم BCP 47، وانفصال مجلدات اللغات، وخلوّ سلاسل اللغات البديلة من الحلقات، وإعداد `locales.missing_page_policy`، وقيمة `documentation_version` المستقلة.
- وجود وجهة كل إعادة توجيه، وغياب التعارضات والسلاسل والحلقات، وبقاء العناوين ضمن `base_url`.
- عدم كتابة صفحتين إلى ملف الإخراج نفسه.

لذلك قد يجتاز ملف JSON فحص المخطط ثم يفشل البناء بسبب ملف خارجي مفقود أو مخالفة إحدى قواعد البناء.
