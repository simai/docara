---
description: "اقرأ رسائل Docara التشخيصية، وابحث عن رمز الخطأ لمعرفة سببه وكيفية تصحيحه في ملفات المصدر."
tags: [خطأ, أخطاء, رموز-الأخطاء, تشخيص]
---

# رموز الأخطاء

عندما يتوقف البناء أو يتعذر تنفيذ أمر، يطبع Docara رمزًا بين قوسين مربعين يتبعه شرح مختصر بالإنجليزية، مثل:

```text
[FRONT_MATTER_KEY_UNKNOWN] Supported keys: title, description, ... Source [content/ar/start.md], line [3], column [1].
```

يبقى الرمز ثابتًا بين الإصدارات وفي جميع اللغات، لذا يمكنك البحث عنه كما هو. يشير الشرح إلى الملف أو السطر أو الحقل الذي يحتاج إلى تصحيح. وعند تشغيل أمر بالخيار `--json` تجد الرمز نفسه في الحقل `code` من قائمة الرسائل التشخيصية.

صحّح ملف Markdown أو ملف الإعداد المعني مثل `docara.json` أو `section.json` أو `<page>.page.json` أو `lang.json` أو `redirects.json`، ثم أعد البناء. أي تعديل يدوي في `build_local` أو `build_production` يزول عند البناء التالي.

## قراءة الرسالة التشخيصية

تتضمن الرسالة رمزًا ثابتًا ومستوى للخطورة، ومسارًا آمنًا للملف ومؤشر JSON Pointer إلى الحقل، ورقمَي السطر والعمود للبيانات المقروءة من ملف. وتبيّن أيضًا الجهة المسؤولة ومصدر القيمة (provenance) والإجراء المقترح. يعرض سطر الأوامر العادي والخيار `--json` ومهايئ MCP الاختياري النتيجة نفسها بصيغ مختلفة. مصدرها كائن `OperationResult` واحد.

```bash
docara doctor --json
docara atlas --json
docara inspect smart ui.dropdown --json
docara inspect page /ar/start/component-model/ --json
docara schema smart --json
```

يربط إيصال البناء عنوان الصفحة بسلسلة ملفات المصدر والإعدادات، وإصداري المحرّك وSIMAI Framework، وبصمات بيانات المكوّنات والقوالب والموارد، وبصمة المستند بعد تحليله ومصادر القيم. لا يكشف الإيصال المسارات المطلقة الخاصة بجهازك. تبيّن جداول الحقول موضع كل حقل في مخططه بالصيغة `resources/schemas/<file>#<pointer>`.

إذا ذكرت الرسالة ملفًا، فصحّح المسار أو الحقل أو السطر المحدد فيه. أعد تشغيل `doctor` أو `validate`، ثم عاين الصفحة وأعد البناء. تغيير الإيصال يدويًا لا يصلح مصدر القيمة.

## الرموز حسب القسم

| القسم | ما يغطيه |
| --- | --- |
| [أخطاء الصفحات وMarkdown](/ar/reference/errors/content/) | البيانات الوصفية في أول الصفحة وكتل Markdown والمكوّنات ومعاملاتها وفهرس العناوين |
| [أخطاء إعداد الموقع](/ar/reference/errors/site/) | إعادة التوجيه واللغات والترجمات والبحث وتأثيرات الخلفية وصفحة 404 وعنوان الموقع والسمة والهوية البصرية والبوابة |
| [أخطاء البناء](/ar/reference/errors/build/) | جذر المشروع والمسارات ومستويات الإعداد وإعادة بناء صفحة واحدة وملفات الإخراج واستبدال مجلد البناء |
| [أخطاء أدوات المطوّرين](/ar/reference/errors/developer/) | أوامر `scaffold` و`preview` و`qa` و`documentation` ومهايئ MCP المحلي |
| [أخطاء توزيع SIMAI Framework](/ar/reference/errors/framework/) | ملف القفل `simai-framework.lock.json` والإعدادات المسبقة وتحذيرات التحميل وفحوص ملفات الإطار |
| [أخطاء العرض والتوسعة](/ar/reference/errors/extend/) | القوائم ومناطق التخطيط وتركيب الواجهة وربط البيانات ومكوّنات المشروع والتخطيطات والأقسام ووصفات التركيب |
| [أخطاء التحديث](/ar/reference/errors/upgrade/) | أمر `upgrade` والتراجع عن التحديث |
| [علامات التحقق من البناء](/ar/reference/errors/verify-static/) | علامات `verify-static` التي تبدأ بـ `@` |
| [أخطاء جودة التوثيق](/ar/reference/errors/quality/) | نتائج `docara qa report` المتعلقة بالاكتمال والحداثة وسهولة العثور على المحتوى وقراءته وإمكانية الوصول والروابط |
| [الأخطاء الداخلية](/ar/reference/errors/internal/) | فحوص Docara الداخلية، وكيفية التعامل مع إخفاقها، وعلامات نجاح الفحوص |

## الرموز العامة

قد تظهر هذه الرموز في أي مشروع عند فحص ملفات الإعداد وبنية المجلدات.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `JSON_INVALID` | صيغة JSON غير صحيحة، مثل فاصلة زائدة أو ناقصة، أو علامات اقتباس مفردة، أو تعليق. افتح الملف المذكور في محرّر يتحقق من JSON وصحّح الموضع الذي يشير إليه. |
| `JSON_OBJECT_REQUIRED` | القيمة مصفوفة أو نص أو عدد. ضع الإعدادات داخل كائن تحيط به أقواس معقوفة `{...}`. |
| `SCHEMA_VALIDATION_FAILED` | الحقل مجهول أو نوعه غير صحيح أو قيمته خارج القائمة المقبولة. تحدد الرسالة الحقل بمؤشر مثل `/settings/theme`. راجع [إعدادات الموقع](/ar/reference/docara-json/) أو [حقول القسم](/ar/reference/section-and-page/) أو [حقول الصفحة](/ar/reference/section-and-page/) واحذف الحقول غير المدعومة. |
| `FILE_NOT_FOUND` | ملف مطلوب مفقود، مثل `docara.json` أو ملف يشير إليه مثل `simai-framework.lock.json`. شغّل الأمر من مجلد الموقع أو استعد الملف. يُحسب مسار `framework_lock` نسبةً إلى مجلد الموقع. |
| `SYMLINK_FORBIDDEN`, `ROOT_SYMLINK_FORBIDDEN` | يمرّ مسار المحتوى أو جذر الموقع برابط رمزي. استبدل به الملف أو المجلد الفعلي. يتجنب Docara تتبّع هذه الروابط كي يبقى البناء داخل المشروع. |
| `PATH_ESCAPE_FORBIDDEN` | يشير مسار في الإعدادات إلى خارج الموقع، مثل مسار يبدأ بـ `../`. حدّد مسارًا داخل المشروع. |
| `CONTENT_ROOT_INVALID`, `CONTENT_ROOT_NOT_FOUND` | قيمة `content_root` فارغة أو غير آمنة أو تشير إلى مجلد غير موجود. عيّن مسارًا نسبيًا لمجلد Markdown موجود مثل `content`. |
| `PAGE_EXTENSION_INVALID` | امتداد الصفحة ليس `.md` أو `.markdown`. أعد تسمية الملف بأحد الامتدادين المقبولين. |
| `PAGE_OUTSIDE_CONTENT_ROOT` | الصفحة خارج `content_root`. انقلها إلى مجلد المحتوى أو صحّح قيمة `content_root`. |
| `PORTABLE_OUTPUT_COLLISION`, `PAGE_SOURCE_ROUTE_AMBIGUOUS` | ينتج ملفان العنوان نفسه، مثل `guide.md` و`guide/index.md`. احتفظ بأحدهما أو أعد تسمية الآخر. |
| `FILE_INVALID` | يشير المسار في الإعدادات إلى مجلد أو عنصر آخر غير ملف عادي. حدّد مسار الملف المطلوب. |
| `PAGE_SOURCE_EXTENSION_INVALID` | ملف الصفحة في مجلد المحتوى يحمل امتدادًا غير `.md`. أعد تسميته بهذا الامتداد. |
| `PAGE_SOURCE_PATH_INVALID`, `PAGE_SOURCE_OUTSIDE_LOCALE_ROOT` | يحتوي مسار الصفحة على `..` أو يتجاوز مجلد اللغة. ضع الصفحة داخل مجلد لغتها. |
| `PAGE_SOURCE_LOCALE_ROOT_MISSING` | مجلد محتوى إحدى اللغات المدرجة في `locales` مفقود. أنشئ المجلد أو صحّح `content_root` لتلك اللغة. |
| `PAGE_SOURCE_SYMLINK_FORBIDDEN` | يحتوي مجلد المحتوى على رابط رمزي. استبدل به الملف أو المجلد الفعلي. |
| `PAGE_SLUG_INVALID` | يتضمن `slug` محارف غير مسموح بها أو `..`. استخدم أحرفًا لاتينية صغيرة وأرقامًا و`-` و`/`. |
| `PAGE_SLUG_RESERVED` | يستخدم `slug` مسارًا محجوزًا لـ Docara مثل `_docara`. اختر عنوانًا آخر. |
| `PAGE_DRAFT_NOT_PUBLISHED` | استُخدم `--page` لبناء مسودة تحمل `draft: true`. أزل إعداد `draft` لنشر الصفحة أو اختر صفحة أخرى. |
| `PAGE_ROUTE_UNKNOWN` | العنوان المُمرّر للأمر لا يطابق أي صفحة. تأكد من أنه يبدأ وينتهي بـ `/`، مثل `/ar/start/`. |
| `SECTION_DESCRIPTOR_LEGACY_NAME` | عُثر على ملف قسم بالاسم القديم `_section.json`. أعد تسميته إلى `section.json` واحتفظ بملف واحد فقط. |
| `COMPOSITION_RECIPE_RUNTIME_REQUIRED` | تعذّر العثور على الأمر `node` أو شيفرة تركيب صفحات SIMAI Framework. يحتاج جهاز البناء إلى Node.js 20 أو أحدث. ثبّته أو حدّد مساره في `DOCARA_NODE_BINARY`. لا يحتاج إليه الموقع المبني. |
| `PORTABLE_PAGE_TRANSFORM_FAILED` | أخفق أمر من `page_transforms`. تعرض الرسالة رمز خروجه ومخرجاته. صحّح الأمر أو مدخلاته؛ يتلقى الأمر مجلد الموقع المبني بوصفه الوسيط الأخير. |
| `PORTABLE_INCREMENTAL_BASE_MISSING` | طُلب بناء صفحة واحدة باستخدام `--page` قبل توفر بناء كامل. ابنِ الموقع كاملًا أولًا من دون هذا الخيار. |
| `AUTHORING_JSON_INVALID`, `AUTHORING_SCHEMA_INVALID`, `AUTHORING_FILE_UNSAFE`, `AUTHORING_RULE_CONFLICT`, `AUTHORING_PROFILE_UNKNOWN` | يتضمن `docara.authoring.json` خطأ في JSON، أو استُخدم رابط بدل الملف، أو عيّنت قاعدتان نوعين مختلفين للصفحة نفسها، أو كان النوع مجهولًا. راجع [أخطاء إعداد أنواع الصفحات](/ar/authoring/page-profiles/#أخطاء-ملف-الإعدادات). |
| `AUTHORING_TEMPLATE_UNKNOWN`, `AUTHORING_TEMPLATE_INVALID`, `AUTHORING_RULE_INVALID`, `AUTHORING_TEMPLATE_OMIT_INVALID`, `PAGE_TEMPLATE_GENERATED_REGION_INVALID` | تحقق مما إذا كان القالب مجهولًا، أو كان معرّف القسم أو عنوانه مكررًا، أو خلت قاعدة من النوع والقالب، أو كانت `template_omit` غير صحيحة، أو غابت إحدى علامتي المنطقة المولّدة. راجع [أخطاء إعداد القوالب](/ar/authoring/page-templates/#أخطاء-ملف-الإعدادات). |
| `PAGE_PROFILE_ONE_H1_MISSING`, `PAGE_PROFILE_INTRODUCTION_MISSING`, `PAGE_PROFILE_MULTIPLE_SECTIONS_MISSING`, `PAGE_PROFILE_MAIN_MATERIAL_MISSING`, `PAGE_PROFILE_ORDERED_STEPS_MISSING`, `PAGE_PROFILE_STRUCTURED_REFERENCE_MISSING`, `PAGE_PROFILE_ACTION_MISSING` | يحذّر `docara validate page` من غياب جزء يتطلبه نوع الصفحة. يستمر البناء. أضف الجزء أو غيّر النوع. راجع [الأنواع ومتطلبات كل نوع](/ar/authoring/page-profiles/#الأنواع-ومتطلبات-كل-نوع). |
| `PAGE_PROFILE_INFERRED` | استنتج `docara validate page` نوع الصفحة من المسار والنص لأن النوع غير محدد. يستمر البناء. إذا صحّ الاستنتاج، أضف `profile:` إلى البيانات الوصفية. راجع [استنتاج نوع الصفحة](/ar/authoring/page-profiles/#استنتاج-نوع-الصفحة). |
| `PAGE_EDITORIAL_REVIEW_REQUIRED` | يذكّرك `docara validate page` بمراجعة مضمون الصفحة يدويًا. أجب عن أسئلة التقرير؛ هذه رسالة تذكيرية. |
| `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_SECTION_ORDER` | يلاحظ `docara validate page` أن أقسام `##` تختلف عن القالب في اكتمالها أو عددها أو ترتيبها. يستمر البناء. طابق الأقسام مع القالب أو أدرج القسم المحذوف عمدًا في `template_omit`. راجع [فحوص القالب](/ar/authoring/page-templates/). |
| `PAGE_TEMPLATE_EXAMPLE_MISSING`, `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | يفتقد قسم أو عنوان فرعي `###` مثالًا حيًا يتطلبه القالب. أضف كتلة `:::example` في الموضع المطلوب. |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | اكتشف `docara validate page` نصًا في قسم مولّد خارج علامات `<!-- docara:generated -->`. انقل التغيير إلى المصدر أو البرنامج الذي ينشئ القسم ثم أعد تشغيله. |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | يتعذر على `docara validate page` التحقق من الصفحة لأن قالبها لا يعرّف عناوين بلغتها. أضف عناوين تلك اللغة إلى `heading` في أقسام القالب. |
| `QA_DRY_RUN_REQUIRED` | شُغّل `docara qa` دون `report` أو `review-packet` ودون `--dry-run` مع عنوان محدد في `--page`. استخدم `docara qa report` لتقييم التوثيق، أو `docara qa <type> <id> --dry-run --page=<url>` لفحص المتصفح. |

## إذا لم تجد الرمز في المرجع

يبدأ المرجع بالرموز الأكثر شيوعًا لدى مؤلفي المحتوى ومالكي المواقع. تشرح رسالة الخطأ نفسها بعض الفحوص الداخلية للبناء والمكوّنات الذكية وملف قفل الإطار التي لم تُوثّق بعد. يسرد الملف `docs/diagnostic-code-coverage.json` في مستودع Docara الرموز التي لم تُشرح، وتُحدَّث القائمة مع الشيفرة.

اقرأ الشرح بعد الرمز، فهو يذكر عادةً اسم الملف والحقل. إذا احتجت إلى مزيد من التفاصيل، راجع [استكشاف الأخطاء وإصلاحها](/ar/troubleshooting/) أو اطرح سؤالك في [مستودع Docara](https://github.com/simai/docara/issues) وأرفق نص الرسالة كاملًا.
