---
description: "أسباب أخطاء القوائم ومناطق التخطيط ومكوّنات المشروع وملفات design/ ووصفات تركيب الصفحات، وخطوات تصحيح إعداداتها."
tags: [أخطاء, تخطيط, مناطق, smart, design, تركيب, ربط]
---

# أخطاء العرض والتوسعة

تظهر هذه الأخطاء أثناء تركيب هيكل الصفحة من القوائم ومناطق التخطيط وأقسام الواجهة المخصّصة ومكوّنات المشروع في `smart/` والتخطيطات والأقسام في `design/` ووصفات التركيب. راجع [مناطق التخطيط](/ar/settings/layout-and-regions/) و[تركيب الواجهة](/ar/development/composition/) لشرح كيفية عمل هذه الأجزاء معًا.

## القوائم والتخطيط

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` | تتجاوز القائمة أربعة مستويات. انقل الصفحات الأعمق إلى مستوى أعلى أو ادمج الأقسام. |
| `DECLARATIVE_CONTAINER_MAX_INVALID` | يتطلب `layout.container.max` عددًا صحيحًا من 1 إلى 8. تناسب القيمة `7` معظم المواقع. |
| `DECLARATIVE_CONTENT_GAP_INVALID` | يتطلب `layout.content.gap` عددًا صحيحًا من 0 إلى 8. استخدم `0` للمقال العادي واختر قيمة حتى 8 للصفحة الترويجية. |
| `DECLARATIVE_REQUIRED_REGION_DISABLED` | عُطّلت منطقة المحتوى الرئيسية `main`. أزل الإعداد `layout.regions.main.enabled: false`. |
| `DECLARATIVE_LAYOUT_CONFIGURATION_INVALID` | يشير `layout.key` إلى تخطيط غير مسجّل. اختر `docara.docs` أو تخطيطًا من `design/layouts/`. |
| `DECLARATIVE_SHELL_BRANDING_INVALID` | حُدّد شعار للمظهر الداكن وحده، أو اختير وضع `logo` من دون ملف شعار. عيّن الشعار الأساسي في `branding.logo`. |

## تخصيص محتوى المنطقة

تتكون كل منطقة من أقسام وكتل تُحدَّد في `layout.regions.<region>.sections`.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `DECLARATIVE_REGION_UNKNOWN` | لا يعرّف التخطيط المنطقة المذكورة في `layout.regions`. استخدم `header` أو `sidebar` أو `main` أو `outline` أو `footer`. |
| `DECLARATIVE_REGION_CONFIGURATION_INVALID`, `DECLARATIVE_REGION_SECTION_INVALID`, `DECLARATIVE_REGION_BLOCK_INVALID`, `DECLARATIVE_REGION_ELEMENT_INVALID` | تعريف المنطقة أو القسم أو الكتلة ليس كائنًا، أو ينقصه `id` أو `section`، أو يحتوي على حقل مجهول. قارنه بمثال [تخصيص محتوى المنطقة](/ar/settings/layout-and-regions/#تخصيص-محتوى-المنطقة). |
| `DECLARATIVE_REGION_SECTION_LIMIT_EXCEEDED`, `DECLARATIVE_REGION_BLOCK_LIMIT_EXCEEDED` | تجاوز عدد الأقسام في المنطقة 8 أو عدد الكتل في القسم 12. ادمج العناصر أو احذف الزائد. |
| `DECLARATIVE_SECTION_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_BLOCK_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_DOCUMENT_NODE_ID_DUPLICATED` | يشترك عنصران في قيمة `id` واحدة. امنح كل قسم وكل كتلة معرّفًا فريدًا. |
| `DECLARATIVE_DOCUMENT_REGION_MANAGED` | تملأ الصفحة منطقة `main` تلقائيًا. احذف `sections` من إعدادات `main`. |
| `DECLARATIVE_SECTION_CAPABILITY_MISMATCH`, `DECLARATIVE_SECTION_REGION_FORBIDDEN` | القسم غير متوافق مع المنطقة. استخدم `docara atlas --json` لمعرفة المنطقة المخصّصة له وانقله إليها. |
| `DECLARATIVE_BLOCK_SECTION_FORBIDDEN`, `DECLARATIVE_BLOCK_SLOT_FORBIDDEN`, `DECLARATIVE_REGION_BLOCK_KIND_FORBIDDEN`, `DECLARATIVE_BLOCK_PAYLOAD_MISMATCH` | لا تقبل الكتلة هذا القسم أو هذا الموضع داخله، أو لا تلائم البيانات نوع الكتلة. استخدم `shell.element` أو `shell.smart` وقارن الحقول بالمثال. |
| `DECLARATIVE_ELEMENT_INVALID`, `DECLARATIVE_ELEMENT_HREF_FORBIDDEN`, `DECLARATIVE_ELEMENT_HREF_INVALID`, `DECLARATIVE_ELEMENT_ARIA_LABEL_INVALID` | تعريف `shell.element` غير صالح. عيّن `href` لعنصر الرابط `a` وحده، واكتب مسارًا يبدأ من جذر الموقع، واملأ التسمية التي يقرؤها قارئ الشاشة. |
| `DECLARATIVE_REGION_SET_PASSPORT_INVALID`, `SET_PASSPORT_PACKAGE_UNKNOWN`, `SET_PASSPORT_INVALID` | تحقق من تعريف `shell.set-passport` وموقعه واسم الحزمة. ضعه في `footer` وحدّد في `package` اسم مجموعة مكوّنات مثبّتة في `simai-framework.lock.json`، وفي `history` مسارًا يبدأ من جذر الموقع. إذا تعذرت قراءة `set.json` أو لم يتضمن اسم المجموعة، فأعد ربط حزمة المجموعة. |
| `DECLARATIVE_VIEW_UTILITY_NOT_ALLOWED` | تتضمن `utilities` صنفًا لا يوفره إصدار SIMAI Framework المثبّت. اختر صنفًا من [مرجع أدوات الإطار](https://ui.simai.io/). |
| `DECLARATIVE_AUTHOR_EXECUTABLE_SURFACE_FORBIDDEN` | تتضمن إعدادات `layout` حقلًا يشير إلى قالب أو شيفرة، مثل اسم يحتوي على `template` أو `html` أو `script` أو `style` أو `php` أو `path`، أو قيمة تتضمن `<script` أو `<style` أو `<?php` أو `javascript:`. تختار الإعدادات أجزاء مسجّلة فقط. أزل الحقل وعرّف البنية المخصّصة في قسم داخل `design/`. |

## ربط بيانات الواجهة

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `DECLARATIVE_REGION_BINDING_FORBIDDEN`, `DECLARATIVE_BINDING_CAPABILITY_MISMATCH` | يشير `bind` إلى ربط مجهول أو غير متوافق مع المنطقة. اختر ربطًا تدعمه هذه المنطقة من ناتج `docara atlas --json`. |
| `BINDING_SMART_MISMATCH`, `BINDING_PRESENTATION_FORBIDDEN` | لا يوفّر الربط البيانات لهذا المكوّن أو لهذا العرض. اختر المكوّن والعرض المحددين في تعريف الربط. |
| `BINDING_OWNED_PROP_COLLISION` | عُيّنت يدويًا خاصية يملؤها الربط. احذفها من `props`. |

## مكوّنات المشروع

توجد المكوّنات في `smart/<name>/`. لمعاينة خطة إنشاء مكوّن، استخدم `docara scaffold smart <name> --dry-run`.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `SMART_PROJECT_NAMESPACE_RESERVED` | مساحتا الأسماء `ui` و`docara` محجوزتان للمكوّنات المدمجة. اختر اسمًا آخر في `smart.namespace`، مثل `project`. |
| `SMART_PROVIDER_NAMESPACE_INVALID`, `SMART_PROVIDER_NAMESPACE_REQUIRED`, `SMART_PROVIDER_NAMESPACE_NOT_OWNED`, `SMART_PROVIDER_NAMESPACE_COLLISION` | لا يبدأ اسم المكوّن بمساحة أسماء المشروع أو يتعارض مع مساحة أخرى. استخدم النمط `smart/<namespace>.<name>/`، مثل `smart/project.notice/`. |
| `SMART_PROVIDER_JSON_INVALID`, `SMART_MANIFEST_INVALID`, `DECLARATIVE_SMART_MANIFEST_INVALID` | يتضمن `manifest.json` أو ملف العرض JSON غير صالح، أو تنقصه حقول مثل مثال للمعاملات في الأطلس. نفّذ `docara validate smart <name>` وصحّح الحقل المذكور. |
| `SMART_PROVIDER_TEMPLATE_REQUIRED` | لا يحتوي مجلد `template/` في المكوّن على أي قالب بامتداد `.php` أو `.blade.php`. أضف قالبًا مثل `template/default.php`. |
| `SMART_PROVIDER_ASSET_INVALID` | مسار ملف الأنماط أو البرنامج النصي في `assets` داخل `manifest.json` ليس سلسلة نصية، أو أن الملف مفقود. ضع الملف داخل مجلد المكوّن واكتب مساره كسلسلة. |
| `SMART_PROVIDER_ALIASES_INVALID` | الأسماء البديلة في `extensions.docara.aliases` غير صالحة. استخدم كائنًا يربط كل اسم بسبب غير فارغ، مثل `{"project.banner": "اسم مستخدم سابقًا"}`. |
| `SMART_PROVIDER_ROOT_UNSAFE`, `SMART_PROVIDER_PATH_UNSAFE`, `SMART_PROVIDER_SYMLINK_FORBIDDEN` | يحتوي مجلد المكوّن على رابط رمزي أو مسار يتجاوز `smart/`. استخدم ملفات عادية داخل المجلد. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | تشير الصفحة أو الأمر إلى مكوّن غير موجود. تحقق من تهجئة الاسم بعد `:::` وانسخه من `docara list smart`. |
| `DECLARATIVE_COMPOSITE_PRESET_UNKNOWN`, `DECLARATIVE_COMPOSITE_PRESET_INVALID` | الإعداد المسبق غير معرّف للمكوّن المركّب أو اسمه ليس سلسلة نصية. انسخ الاسم من `docara inspect smart <name> --json`. |
| `DECLARATIVE_COMPOSITE_PROPS_INVALID`, `DECLARATIVE_COMPOSITE_MANIFEST_INVALID` | لا تطابق معاملات المكوّن المركّب تعريفه أو أن التعريف تالف. قارن المعاملات بمخرجات `docara inspect smart <name> --json`. |

## تخطيطات المشروع وأقسامه

توجد التخطيطات وطرق العرض والأقسام والكتل المخصّصة في `design/layouts/` و`design/views/` و`design/sections/` و`design/blocks/` على الترتيب.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `DESIGN_PROJECT_NAMESPACE_RESERVED` | مساحات الأسماء `docara` و`content` و`shell` و`ui` محجوزة. استخدم مساحة أسماء المشروع. |
| `DESIGN_ARTIFACT_JSON_INVALID` | صيغة JSON غير صالحة في ملف داخل `design/`. صحّح بناء الجملة. |
| `DESIGN_ARTIFACT_ID_INVALID`, `DESIGN_VIEW_ID_INVALID` | اسم الملف أو `id` غير صالح. سمِّ العرض وفق النمط `layout.<namespace>.<name>` أو `section.<namespace>.<name>`. |
| `DESIGN_ARTIFACT_NAMESPACE_FORBIDDEN`, `DESIGN_NAMESPACE_COLLISION` | يستخدم التعريف مساحة أسماء مملوكة لجهة أخرى. استخدم مساحة أسماء المشروع. |
| `DESIGN_ARTIFACT_DUPLICATE` | يشترك تعريفان في قيمة `id` واحدة. أعد تسمية أحدهما. |
| `DESIGN_ARTIFACT_PATH_INVALID`, `DESIGN_ARTIFACT_OUTSIDE_ROOT`, `DESIGN_PROVIDER_ROOT_INVALID`, `DESIGN_PROVIDER_ROOT_MISSING`, `DESIGN_PROVIDER_DIRECTORY_INVALID` | مجلد `design/` أو أحد مجلداته الفرعية مفقود أو رابط رمزي، أو وُضع الملف في مجلد فرعي غير مناسب. استخدم مجلدات عادية تحت `design/` وضع الملفات في `layouts` أو `views` أو `sections` أو `blocks` بحسب نوعها. |
| `DESIGN_DEFAULT_LAYOUT_INVALID` | لم يُعيَّن تخطيط افتراضي أو عُيّن أكثر من واحد. اختر تخطيطًا افتراضيًا واحدًا فقط. |
| `DESIGN_LAYOUT_VIEW_INVALID`, `DESIGN_LAYOUT_REGION_CONTRACT_INVALID`, `DECLARATIVE_LAYOUT_VIEW_REGIONS_MISMATCH` | يشير التخطيط إلى عرض غير موجود، أو يُغفل العرض منطقة أو يكرّرها. تحقق من مرجع العرض وأدرج كل منطقة فيه مرة واحدة. |
| `DESIGN_SECTION_VIEW_INVALID`, `DESIGN_SECTION_SLOT_CONTRACT_INVALID`, `DESIGN_SECTION_REGION_CONTRACT_INVALID`, `DESIGN_SECTION_BLOCK_CONTRACT_INVALID`, `DECLARATIVE_SECTION_VIEW_SLOTS_MISMATCH` | يشير القسم إلى عرض أو كتلة غير موجودين، أو تختلف مواضعه عن مواضع العرض، أو لا يلائم المنطقة المعنية. افحصه بالأمر `docara validate section <id>`. |
| `DESIGN_VIEW_TREE_INVALID`, `DECLARATIVE_VIEW_TAG_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_INVALID`, `DECLARATIVE_VIEW_UTILITY_INVALID`, `DECLARATIVE_VIEW_NODE_INVALID`, `DECLARATIVE_VIEW_TARGET_DUPLICATED` | تحتوي شجرة العرض على وسم أو سمة غير مسموح بهما، أو بُنيت بصيغة غير صالحة، أو تكرّر فيها موضع واحد. اعرض الوسوم والسمات المسموح بها باستخدام `docara schema view --json`. |
| `DECLARATIVE_DEFINITION_NOT_ALLOWED`, `DESIGN_ARTIFACT_NOT_FOUND` | يشير الإعداد إلى تعريف غير مسجّل. انسخ `id` من قائمة النوع المناسب باستخدام `docara list layout` أو أوامر القائمة للأنواع `view` و`section` و`block`. |

## وصفات التركيب

تجمع وصفة التركيب الصفحة من أجزاء جاهزة. يحددها الحقل `composition_recipe` في البيانات الوصفية للصفحة.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT` | تحتوي صفحة الوصفة على نص مستقل. انقل النص الظاهر للقارئ إلى مصادر الوصفة، واترك في ملف الصفحة البيانات الوصفية وحدها بين علامتي `---`. |
| `COMPOSITION_RECIPE_PLAN_PARITY_FAILED`, `COMPOSITION_RECIPE_DOCUMENT_INVALID` | غيّرت الوصفة خطة الصفحة التي يُفترض أن تعيد إنتاجها، أو أن تعريف الصفحة ناقص. أعد بناء الموقع كاملًا وأبلغ عن الخطأ إذا تكرر. |
| `COMPOSITION_RECIPE_LOCK_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_CONFLICT` | تعمل عملية بناء أخرى على الوصفة نفسها. انتظر انتهاءها ثم أعد المحاولة. |
| `COMPOSITION_RECIPE_SNAPSHOT_MISSING`, `COMPOSITION_RECIPE_SNAPSHOT_UNKNOWN`, `COMPOSITION_RECIPE_SNAPSHOT_INTEGRITY_FAILED`, `COMPOSITION_RECIPE_SNAPSHOT_COLLISION`, `COMPOSITION_RECIPE_HEAD_INVALID`, `COMPOSITION_RECIPE_HEAD_COLLISION`, `COMPOSITION_RECIPE_DIGEST_INVALID`, `COMPOSITION_RECIPE_PAGE_KEY_INVALID`, `COMPOSITION_RECIPE_RESULT_INVALID`, `COMPOSITION_RECIPE_ACTIVATION_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_REVISION_INVALID` | ناتج الوصفة المحفوظ تالف أو عُدّل يدويًا أو تعذّرت كتابته. احذف مجلد `.docara/composition-recipe/` من جذر المشروع ثم أعد بناء الموقع كاملًا. |

## مواضيع ذات صلة

- [مناطق التخطيط](/ar/settings/layout-and-regions/)
- [تركيب الواجهة](/ar/development/composition/)
- [المكوّنات الذكية](/ar/development/smart-components/)
- [رموز الأخطاء](/ar/reference/errors/)
