---
description: "أسباب أخطاء أدوات المطوّر ووكيل الذكاء الاصطناعي في إنشاء الملفات والمعاينة والفحص البصري وتتبع التوثيق واستخدام MCP المحلي، وطرق إصلاحها."
tags: [أخطاء, scaffold, preview, qa, documentation, mcp, sdk]
---

# أخطاء أدوات المطوّر

تظهر هذه الرموز عند إنشاء أجزاء من المشروع أو فحصها بأوامر `scaffold` و`preview` و`qa` و`documentation`، أو عند تشغيل العمليات نفسها عبر MCP المحلي. يشرح [دليل SDK للمطوّر ووكيل الذكاء الاصطناعي](/ar/development/developer-sdk/) كيفية استخدام الأدوات.

تعمل معظم الأوامر على خطوتين. ينشئ `--dry-run` خطة ويعيد بصمتها في `plan_id`، ثم يطبّق `--apply=<plan_id>` تلك الخطة بعينها. إذا تغيّر المشروع بين الخطوتين، يمتنع الأمر عن تطبيقها.

## المشروع

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `SDK_PROJECT_ROOT_INVALID` | مجلد المشروع مفقود أو رابط رمزي. شغّل الأمر من مجلد المشروع الفعلي. |
| `SDK_PROJECT_CONFIG_MISSING` | لا يحتوي المجلد على ملف عادي باسم `docara.json`. انتقل إلى مجلد الموقع أو أنشئ المشروع بالأمر `docara init`. |
| `SDK_PROJECT_CONFIG_INVALID` | صيغة JSON غير صحيحة في `docara.json`. صحّح بناء الجملة في الملف. |
| `SDK_PROJECT_NAMESPACE_INVALID` | يحتوي `smart.namespace` في `docara.json` على محارف غير مقبولة. ابدأ بحرف لاتيني صغير واستخدم أحرفًا لاتينية صغيرة وأرقامًا و`_` و`-` فقط، مثل `project`. |
| `SDK_PROJECT_OWNED_ROOT_UNSAFE` | مجلد الكتابة `smart/` أو `design/` رابط رمزي. استخدم مجلدًا عاديًا مكانه. |
| `SDK_WRITE_PATH_UNSAFE`, `SDK_WRITE_COLLISION` | تعذرت الكتابة بأمان لأن المسار خارج المشروع أو يمر برابط أو لأن الملف موجود. أزل الرابط أو الملف المتعارض المحدد في الرسالة، ثم أعد تشغيل `--dry-run`. |
| `SDK_DISCOVERY_KIND_UNKNOWN`, `SDK_SCHEMA_KIND_UNKNOWN` | تلقّى `list` أو `inspect` أو `schema` نوعًا مجهولًا. اختر النوع من `docara list` أو من تعليمات الأمر `--help`. |
| `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` | تستخدم الصفحة المقدَّمة إلى `docara test layout` تخطيطًا مختلفًا. حدّد في `--page` صفحة تستخدم التخطيط المطلوب. |
| `SDK_ARGUMENT_REQUIRED` | ينقص الأمر وسيط إلزامي يظهر اسمه بعد النقطتين في الرسالة. أضفه، مثل `id` في `validate smart <id>`. |
| `SDK_DISCOVERY_SUBJECT_UNKNOWN` | لم يعثر `inspect` على عنصر بهذا المعرّف. انسخ `id` من `docara list <type>`. |
| `SDK_VALIDATION_KIND_UNKNOWN`, `SDK_TEST_KIND_UNKNOWN` | لم يتعرّف `validate` أو `test` على النوع. يقبل `validate` القيم `project` و`page` و`source` و`smart` و`layout` و`view` و`section` و`block`. ويقبل `test` القيمتين `smart` و`layout`. |
| `SDK_TEST_PAGE_REQUIRED` | شُغّل `docara test` دون تحديد صفحة. أضف مثلًا `--page=/ar/start/`. |
| `SDK_OPERATION_UNKNOWN` | استدعى عميل MCP أو SDK عملية غير معروفة. اختر عملية من ناتج `docara capabilities --json`. |
| `SDK_INPUT_INVALID` | أحد وسائط الأمر غير صالح. راجع التعليمات باستخدام `docara <command> --help`. |
| `SDK_OPERATION_FAILED` | توقفت العملية لسبب لا يملك رمزًا خاصًا. اقرأ نص الرسالة، ثم راجع [الأخطاء الداخلية](/ar/reference/errors/internal/) إذا احتجت إلى مزيد من التفاصيل. |

## إنشاء الملفات باستخدام scaffold

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `SCAFFOLD_KIND_INVALID` | نوع القالب المطلوب غير معروف. اختر `smart` أو `design` أو `page`. |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | لا يبدأ اسم المكوّن بمساحة أسماء المشروع. إذا تضمّن `docara.json` الإعداد `"namespace": "project"` فاستخدم اسمًا مثل `project.notice`. |
| `SCAFFOLD_TARGET_EXISTS` | يوجد مسبقًا ملف أو مجلد بالاسم المطلوب. اختر اسمًا آخر أو احذف القالب القديم. |
| `SCAFFOLD_PAGE_ARGUMENT_REQUIRED` | لم تُحدَّد لغة الصفحة أو عنوانها. أضف مثلًا `--locale=ar --title="دليل التثبيت"`. |
| `SCAFFOLD_PAGE_ROUTE_INVALID` | عنوان الصفحة غير صالح. اكتب مسارًا داخل مجلد اللغة باستخدام أحرف لاتينية صغيرة وأرقام وشرطات، مثل `guides/new-page`. |
| `SCAFFOLD_PAGE_PROFILE_INVALID` | النوع المحدد في `--type` مجهول، أو أن القالب المحدد في `--template` لا يعرّف نوعًا ولم تُمرَّر قيمة `--type`. اختر `landing` أو `article` أو `tutorial` أو `how_to` أو `reference` أو `explanation`، أو أضف حقل `profile` إلى القالب. |
| `SCAFFOLD_PAGE_SOURCE_ARGUMENT_INVALID` | حُدّد أحد الوسيطين `--source` و`--entity` فقط. حدّدهما معًا أو احذفهما معًا. |
| `SCAFFOLD_PAGE_VALIDATION_FAILED` | أُنشئت الصفحة لكن البناء لا يعثر عليها؛ قد تخفيها إعدادات التنقل. افحص `section.json` في القسم وشغّل `docara validate page <url>`. |
| `SCAFFOLD_DRY_RUN_REQUIRED` | طُلب تطبيق خطة قبل معاينتها. شغّل الأمر أولًا مع `--dry-run` ثم مع `--apply=<plan_id>`. |
| `SCAFFOLD_PLAN_ID_INVALID` | البصمة الممرّرة إلى `--apply` غير صحيحة. انسخ قيمة `plan_id` كاملةً من نتيجة `--dry-run`. |
| `SCAFFOLD_PLAN_INVALID`, `SCAFFOLD_PLAN_HASH_MISMATCH` | تلف ملف الخطة في `.docara/sdk-plans/` أو عُدّل يدويًا. أنشئ خطة جديدة باستخدام `--dry-run`. |
| `SCAFFOLD_PLAN_STALE`, `SCAFFOLD_CONTENT_HASH_MISMATCH` | تغيّر `docara.json` أو أحد الملفات المستهدفة بعد `--dry-run`. أعد تشغيله وطبّق الخطة الجديدة. |
| `SCAFFOLD_PLAN_COLLISION` | توجد خطة مسجّلة بهذه البصمة. طبّقها باستخدام `--apply=<plan_id>` أو احذف ملف الخطة من `.docara/sdk-plans/`. |
| `SCAFFOLD_SOURCE_TEMPLATE_INVALID` | قالب المثال الوارد من مصدر التوثيق تالف. حدّث المصدر ثم أعد تشغيل `--dry-run`. |

## معاينة جزء من الصفحة باستخدام preview

يعرض `docara preview` مكوّنًا أو منطقة أو تخطيطًا من صفحة مبنية في الموقع.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `PREVIEW_PAGE_INVALID`, `PREVIEW_PAGE_UNKNOWN` | قيمة `--page` ليست عنوانًا عامًا صالحًا أو الصفحة غير موجودة. أدخل مسارًا يبدأ وينتهي بـ `/`، مثل `/ar/project-demos/`. |
| `PREVIEW_PAGE_MISSING`, `PREVIEW_PAGE_OUTPUT_INVALID`, `PREVIEW_RECEIPT_INVALID` | لم تُبنَ الصفحة بعد أو أصبح البناء قديمًا. أعد بناء الموقع كاملًا ثم أعد المحاولة. |
| `PREVIEW_SELECTOR_INVALID`, `PREVIEW_SELECTOR_FORBIDDEN` | لا يقبل النوعان `page` و`layout` خيار `--selector`. احذفه لهذين النوعين. للأنواع الأخرى، حدّد اسمًا صالحًا بأحرف صغيرة مثل `--selector=ui.dropdown`. |
| `PREVIEW_TARGET_NOT_FOUND` | المكوّن أو المنطقة غير موجودين على الصفحة المختارة. تحقّق من الاسم أو اختر صفحة تعرض العنصر. |
| `PREVIEW_WATCH_OPTIONS_INVALID` | قيمة `--interval` أو `--max-cycles` خارج النطاق. حدّد فاصلًا من 50 إلى 5000 ملّي ثانية وعدد دورات لا يقل عن صفر. |
| `PREVIEW_DEPENDENCY_PATH_INVALID` | الملف الذي يراقبه `--watch` خارج المشروع أو أصبح رابطًا. أزل الرابط وأعد تشغيل المعاينة. |
| `PREVIEW_OUTPUT_COLLISION`, `PREVIEW_PUBLIC_ROOT_INVALID`, `PREVIEW_PUBLIC_ROOT_PURPOSE_INVALID`, `PREVIEW_PUBLIC_FILE_INVALID`, `PREVIEW_HTML_INVALID`, `PREVIEW_ASSET_PROVENANCE_INVALID` | مجلد المعاينة مستخدم أو تالف أو أُنشئ لغرض آخر. احذف مجلد المعاينة المحدد في الرسالة ثم أعد تشغيل الأمر. |

## الفحص البصري باستخدام qa

يلتقط `docara qa` صورًا للمكوّن أو المنطقة أو التخطيط في المظهرين الفاتح والداكن وعلى شاشتين عريضة وضيقة، ويقارنها بالصور المرجعية.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `QA_KIND_INVALID` | نوع الفحص مجهول. اختر `smart` أو `region` أو `layout`. |
| `QA_LAYOUT_CONTEXT_MISMATCH` | تستخدم الصفحة المحددة في `--page` تخطيطًا آخر. اختر صفحة تستخدم التخطيط المطلوب. |
| `QA_TARGET_LOCATOR_MISSING`, `QA_TARGET_BINDING_INVALID` | تعذّر العثور على العنصر المراد فحصه، أو تخص الخطة عنصرًا آخر. تحقق من الاسم والصفحة ثم أنشئ خطة جديدة باستخدام `--dry-run`. |
| `QA_PLAN_ID_INVALID`, `QA_PLAN_ID_MISMATCH`, `QA_ARTIFACT_INVALID`, `QA_PREVIEW_BINDING_INVALID`, `QA_PLAN_COLLISION` | الخطة في `.docara-qa/plans/` لا تطابق البصمة أو أنها تالفة أو موجودة مسبقًا. مرّر قيمة `plan_id` الدقيقة من نتيجة `--dry-run` أو أنشئ خطة جديدة. |
| `QA_REFERENCE_DRAFT_INVALID`, `QA_REFERENCE_DRAFT_BINDING_INVALID`, `QA_REFERENCE_DRAFT_SCENARIOS_INVALID`, `QA_REFERENCE_COLLISION` | مسودة الصور المرجعية ناقصة، أو التُقطت وفق خطة أخرى، أو اعتُمدت بالفعل. التقط الصور مجددًا وفق الخطة الحالية ثم أعد تشغيل `--finalize-reference`. |
| `QA_REFERENCE_INVALID`, `QA_REFERENCE_BINDING_INVALID`, `QA_REFERENCE_ID_MISMATCH`, `QA_REFERENCE_MANIFEST_MISMATCH` | تغيّرت الصور المرجعية بعد اعتمادها. اعتمد صورًا مرجعية جديدة وتجنب تحرير الصور المعتمدة يدويًا. |
| `QA_SCREENSHOT_INVALID`, `QA_REPORT_BINDING_INVALID`, `QA_REPORT_SCENARIOS_INCOMPLETE` | عدد اللقطات أقل مما تتطلبه الخطة أو أُنشئ التقرير وفق خطة أخرى. أعد المقارنة باستخدام الخطة المعتمدة. |
| `QA_VISUAL_DIFF_MISMATCH` | تختلف اللقطة عن الصورة المرجعية. افحص الفروق واعتمد مرجعًا جديدًا إذا كان التغيير مقصودًا. |
| `QA_ACCEPTANCE_FAILED` | يوجد خلل في إمكانية الوصول أو خطأ في وحدة تحكم المتصفح أو تمرير أفقي. صحّح المشكلات المذكورة في التقرير ثم أعد الفحص. |

## تتبّع التوثيق

يقارن التتبّع الصفحات بمصادرها، مثل تعريفات مكوّنات SIMAI Framework. راجع [تتبّع حداثة التوثيق](/ar/authoring/documentation-tracking/) لإعداده.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `DOCUMENTATION_TRACKING_DISABLED` | تتبّع التوثيق معطّل. فعّل `documentation_tracking` في `docara.json`. |
| `DOCUMENTATION_PROVIDER_UNKNOWN` | موفّر المصدر غير معروف. اختر `simai_framework` أو `contract_json` أو `page_sources`. |
| `DOCUMENTATION_SOURCE_UNKNOWN`, `DOCUMENTATION_SOURCE_DUPLICATE`, `DOCUMENTATION_SOURCE_ID_MISMATCH` | المصدر غير معرّف أو مكرّر أو تختلف قيمة `id` في الإعدادات عنها في ملف المصدر. احتفظ بتعريف واحد له المعرّف نفسه في الموضعين. |
| `DOCUMENTATION_SOURCE_CONTRACT_INVALID`, `DOCUMENTATION_SOURCE_HASH_MISMATCH` | ملف المصدر تالف أو لا يطابق الإصدار المثبّت. استعد نسخة الملف الخاصة بالإصدار المحدد في `simai-framework.lock.json`. |
| `DOCUMENTATION_FRAMEWORK_LOCK_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_MISSING` | لا يتوافق إصدار SIMAI Framework المثبّت مع إصدار Docara. حدّث Docara أو استعد ملف القفل المرفق به. |
| `DOCUMENTATION_ENTITY_UNKNOWN`, `DOCUMENTATION_ENTITY_DUPLICATE` | مفتاح الكيان غير موجود في المصدر أو مكرّر فيه. خذ المفتاح من `docara documentation status --json`. |
| `DOCUMENTATION_ROUTE_INVALID`, `DOCUMENTATION_ROUTE_LOCALE_INVALID` | تعذّر العثور على صفحة الكيان، أو طابقه أكثر من صفحة، أو كُتبت الصفحة بلغة أخرى. اربط الكيان بصفحة واحدة باللغة المحددة في `source_locale`. |
| `DOCUMENTATION_EXAMPLE_CASES_MISSING` | تنقص الصفحة أمثلة إلزامية مذكورة في المصدر. أضف الأمثلة التي تسمّيها الرسالة. |
| `DOCUMENTATION_EXCLUSION_REASON_REQUIRED` | استُبعد الكيان دون تعليل. سجّل سبب الاستبعاد. |
| `DOCUMENTATION_REVIEW_INVALID` | قيمة `--review` غير معروفة. اختر `ai_verified` أو `human_reviewed`. |
| `DOCUMENTATION_STATUS_FILTER_INVALID` | قيمة `--status` غير معروفة. اختر قيمة من [جدول الحالات](/ar/authoring/documentation-tracking/#الحالات). |
| `DOCUMENTATION_LOCK_INVALID`, `DOCUMENTATION_LOCK_DUPLICATE`, `DOCUMENTATION_LOCK_SOURCE_LOCALE_MISMATCH` | ملف `documentation.lock.json` تالف، أو تكرّر فيه كيان، أو اختلفت لغته عن الإعدادات. استعد الملف من سجل المشروع ثم اقبل التغييرات بالأمر `docara documentation accept` بدل تحرير الملف يدويًا. |
| `DOCUMENTATION_LINKAGE_NOT_CONFIGURED` | شُغّل `docara documentation linkage` من دون تحديد `linkage` لأي مصدر. أضف `linkage` إلى المصدر في `documentation_tracking.sources`. |
| `DOCUMENTATION_LINKAGE_INVENTORY_INVALID`, `DOCUMENTATION_LINKAGE_CHANGES_INVALID`, `DOCUMENTATION_LINKAGE_JOURNAL_INVALID` | قائمة المكوّنات أو تقرير التغييرات أو سجل تغييرات SIMAI Framework تالف أو خارج المشروع أو بتنسيق غير صحيح. انسخ ملف الإصدار كما هو: `simai.framework.unit-inventory` أو `simai.framework.unit-change-report` أو `simai.change-journal`. |
| `DOCUMENTATION_LINKAGE_USAGE_INVALID` | لا يطابق سجل الاستخدام في `linkage.usage` الإصدار الأول من `simai.framework.unit-usage`. صحّح الحقول الواردة في الرسالة. |
| `DOCUMENTATION_LINKAGE_BASELINE_REQUIRED` | تعذّر تحديد آخر إصدار حُدّثت الصفحات لتطابقه. عيّن `linkage.since` إلى قائمة مكوّنات ذلك الإصدار أو حدّد `linkage.usage`. |
| `DOCUMENTATION_PAGE_SOURCES_DUPLICATE` | يظهر المزوّد `page_sources` في `documentation_tracking.sources` أكثر من مرة. احتفظ بمصدر `page_sources` واحد، وحدّد أقسامه في الحقل `routes`. |
| `DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN` | يبدأ مسار في `sources` الخاص بالصفحة باسم جذر غير معرّف في `roots` لمصدر `page_sources`. صحّح اسم الجذر في الصفحة أو أضف الجذر إلى `roots`. |
| `DOCUMENTATION_PAGE_SOURCE_UNSAFE` | يقود ملف من `sources` خارج جذره عبر رابط رمزي، أو الرابط معطوب. اذكر ملفًا حقيقيًا داخل الجذر. |
| `DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE` | يشير مسار من `sources` إلى مجلد. اذكر الملفات أو استخدم نمطًا مثل `folder/*.js`. |
| `DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING` | تحذير: مجلد جذر من `roots` غير موجود، لذلك يحصل كل ملف تحته على الحالة `missing`. ضع المصادر بجوار الموقع (مثلًا استنسخ المستودع) أو صحّح مسار الجذر. |
| `DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED` | تحذير: حُدّد `sources` في صفحة ترجمة. تعلن صفحة لغة المصدر وحدها عن المصادر، وتتبعها الترجمات عبر تتبّع الترجمات. انقل `sources` إلى صفحة `source_locale`. |
| `DOCUMENTATION_PAGE_SOURCES_UNBOUND` | تُعتمد صفحة لا تحتوي على `sources`. أضف `sources` إلى ترويسة الصفحة أو استبعد الصفحة: `--exclude-reason "…"`. |
| `DOCUMENTATION_PAGE_SOURCES_MISSING` | تُعتمد صفحة بينما لا يطابق أحد مسارات `sources` فيها أي ملف. صحّح المسار أو استعد الملف، ثم كرّر `accept --dry-run`. |
| `DOCUMENTATION_STRICT_SECTION_BLOCKED` | يحتوي قسم من `documentation_tracking.strict_sections` على صفحة بالحالة `changed` أو `missing`، فيتوقف البناء و`docara documentation status`. حدّث الصفحات المذكورة واعتمدها بالأمر `docara documentation accept`، أو أزل القسم من `strict_sections`. |
| `DOCUMENTATION_LINKAGE_RELEASE_MISMATCH` | تحذير: قائمة `linkage.inventory` تخص إصدارًا مختلفًا عن الإصدار المثبّت في `simai-framework.lock.json`. استخدم قائمة الإصدار المثبّت. |
| `DOCUMENTATION_PLAN_ID_INVALID`, `DOCUMENTATION_PLAN_INVALID`, `DOCUMENTATION_PLAN_HASH_MISMATCH`, `DOCUMENTATION_PLAN_COLLISION` | الخطة في `.docara/documentation-plans/` لا تطابق البصمة أو أنها تالفة أو موجودة مسبقًا. مرّر `plan_id` بدقة من نتيجة `--dry-run` أو أنشئ خطة جديدة. |
| `DOCUMENTATION_PLAN_STALE` | تغيّرت الصفحة أو المصدر بعد `--dry-run`. أعد تشغيله وطبّق الخطة الجديدة. |
| `DOCUMENTATION_PAGE_INVALID`, `DOCUMENTATION_INPUT_UNSAFE` | صفحة أو ملف مصدر خارج المشروع أو رابط. استخدم ملفًا عاديًا داخل المشروع. |
| `DOCUMENTATION_WRITE_FAILED`, `DOCUMENTATION_WRITE_PATH_UNSAFE`, `DOCUMENTATION_WRITE_CASE_COLLISION` | تعذرت الكتابة بسبب الأذونات أو وجود رابط في المسار أو تعارض اسمين لا يميّزهما سوى حالة الأحرف. صحّح المسار أو الأذونات ثم أعد المحاولة. |
| `DOCUMENTATION_SOURCE_COMPATIBILITY_ADAPTER` | تحذير: لا يضم إصدار SIMAI Framework المثبّت وصفًا خاصًا بالتتبّع، لذا يولّد Docara الوصف من قواعد الإطار المرفقة به. لا يلزم إجراء؛ يزول التحذير عندما يوفّر الإصدار المثبّت وصفه الخاص. |

## خادم MCP المحلي

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MCP_METHOD_NOT_FOUND`, `MCP_TOOL_UNKNOWN` | استدعى العميل طريقة أو أداة لا يوفّرها Docara. اعرض الأدوات المتاحة باستخدام `tools/list` واقتصر على الأدوات الواردة في النتيجة. |
| `MCP_WRITE_CAPABILITY_REQUIRED` | خادم MCP في وضع القراءة فقط ولا يستطيع تطبيق الخطة. راجع الخطة ثم أعد تشغيل الخادم المحلي مع `--allow-writes`. |

## مواضيع ذات صلة

- [دليل SDK للمطوّر ووكيل الذكاء الاصطناعي](/ar/development/developer-sdk/)
- [أوامر سطر الأوامر](/ar/reference/cli/)
- [تتبّع حداثة التوثيق](/ar/authoring/documentation-tracking/)
- [رموز الأخطاء](/ar/reference/errors/)
