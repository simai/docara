---
description: "معرض Mermaid للأنواع الـ22 التي يرسمها Docara، مع المعاينة والشيفرة المصدرية وأمثلة من واقع التوثيق."
tags: [mermaid, مخططات, رسوم, flowchart, gantt]
---

# معرض المخططات

يجمع هذا المعرض أنواع المخططات التي يرسمها Docara باستخدام
Mermaid 11.16 المضمّن. لكل نوع شرح يوضح متى يُستخدم ومخطط حيّ
ومصدره في تبويب «Markdown». انسخ المصدر إلى صفحتك
وعدّل التسميات.

لمعرفة كيفية إدراج المخطط ومعاملاته وما قد يعيق عرض بعض التسميات،
راجع [المخططات](/ar/components/code-and-data/diagram/).

## العمليات والسلوك

### مخطط التدفق

يوضح `flowchart` خطوات العملية وتفرعاتها وتسلسلها
والوجهة التي يؤدي إليها كل قرار.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="نشر صفحة توثيق"}
flowchart LR
  draft[مسودة Markdown] --> build(بناء الموقع)
  build --> check{هل اجتازت الصفحة الفحوص؟}
  check -->|نعم| publish[نشر الصفحة]
  check -->|لا| fix[إصلاح الأخطاء]
  fix --> build
  publish --> reader([يرى القارئ الصفحة])
:::
```
:::

### مخطط التسلسل

يعرض `sequenceDiagram` الجهات التي تتبادل الطلبات والردود وترتيبها،
وهو مناسب لتوثيق واجهات API.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="طلب قائمة الصفحات من واجهة API"}
sequenceDiagram
  autonumber
  participant app as التطبيق
  participant api as API
  participant db as قاعدة البيانات
  app->>api: GET /v1/pages?section=components
  api->>api: التحقق من الرمز
  alt الرمز صالح
    api->>db: جلب صفحات القسم
    db-->>api: 30 سجلًا
    api-->>app: 200 OK وقائمة الصفحات
  else انتهت صلاحية الرمز
    api-->>app: 401 Unauthorized
  end
:::
```
:::

### مخطط الحالات

يبيّن `stateDiagram-v2` الحالات التي يمر بها الكائن وما يؤدي
إلى انتقاله من حالة إلى أخرى.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="دورة حياة الصفحة"}
stateDiagram-v2
  state "قيد المراجعة" as review
  state "قديمة" as outdated
  [*] --> مسودة
  مسودة --> review: أرسلها المؤلف
  review --> مسودة: توجد ملاحظات
  review --> منشورة: تمت الموافقة
  منشورة --> outdated: صدر إصدار جديد
  outdated --> مسودة: يجري تحديث الصفحة
  outdated --> [*]: حُذفت الصفحة
:::
```
:::

### رحلة المستخدم

يبيّن `journey` خطوات المستخدم وانطباعه عند كل خطوة
بتقييم من 1 إلى 5.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="رحلة القارئ إلى الإجابة"}
journey
  title رحلة القارئ إلى الإجابة
  section البحث
    يبحث في محرك بحث: 3: القارئ
    يفتح الصفحة: 4: القارئ
  section القراءة
    يجد مثالًا: 5: القارئ
    ينسخ المصدر: 5: القارئ
  section التطبيق
    يلصقه في موقعه: 4: القارئ, المؤلف
    يكتب إلى الدعم: 2: القارئ, الدعم
:::
```
:::

## البنية والبيانات

### مخطط الأصناف

يعرض `classDiagram` أصناف الشيفرة وحقولها وطرقها والعلاقات بينها.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="نموذج الصفحات والمكوّنات"}
classDiagram
  class Section["القسم"] {
    +string title
    +pages() list~Page~
  }
  class Page["الصفحة"] {
    +string slug
    +string title
    +render() string
  }
  class Component["المكوّن"] {
    <<interface>>
    +render(attributes) string
  }
  class Diagram["المخطط"]
  class Example["المثال"]
  Section "1" o-- "*" Page : يحتوي
  Page ..> Component : يستخدم
  Component <|.. Diagram
  Component <|.. Example
:::
```
:::

### نموذج البيانات

يعرض `erDiagram` الكيانات وحقولها وعدد سجلات كل كيان التي يمكن
أن ترتبط بسجل من كيان آخر.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="نموذج بيانات موقع التوثيق"}
erDiagram
  SITE["الموقع"] {
    string base_url "عنوان الموقع"
    string locale "اللغة الافتراضية"
  }
  SECTION["القسم"] {
    string title "الاسم في القائمة"
  }
  PAGE["الصفحة"] {
    string slug PK "مسار الصفحة"
    string title "العنوان"
    int order "الترتيب في القائمة"
  }
  TAG["الوسم"]
  EXAMPLE["المثال"]
  SITE ||--|{ SECTION : "ينقسم إلى"
  SECTION ||--o{ PAGE : "يحتوي"
  PAGE }o--o{ TAG : "تحمل وسمًا"
  PAGE ||--o{ EXAMPLE : "تعرض"
:::
```
:::

### المتطلبات

يربط `requirementDiagram` كل متطلب بالعناصر التي تحققه
وتتحقق منه.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="متطلبات البناء"}
requirementDiagram
  requirement offline_build {
    id: R1
    text: "يعمل البناء دون اتصال بالشبكة"
    risk: medium
    verifymethod: test
  }
  performanceRequirement page_weight {
    id: R2
    text: "حجم الصفحة ضمن الميزانية"
    risk: low
    verifymethod: analysis
  }
  element build_command {
    type: "أمر"
    docref: "docara build"
  }
  element weight_check {
    type: "برنامج نصي"
    docref: "verify-page-weight.php"
  }
  build_command - satisfies -> offline_build
  weight_check - verifies -> page_weight
:::
```
:::

### الخريطة الذهنية

يوزع `mindmap` الموضوع على فروع تنطلق من المركز. يناسب رسم بنية
قسم أو تخطيط التوثيق.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="بنية التوثيق"}
mindmap
  root((التوثيق))
    بدء الاستخدام
      التثبيت
      الموقع الأول
    التأليف
      Markdown
      المكوّنات
      المخططات
    الإعدادات
      docara.json
      التنقل
    البناء
      الفحوص
      النشر
:::
```
:::

### الخريطة الشجرية

يمثّل `treemap-beta` حصص الأجزاء المتداخلة بمستطيلات تتناسب
مساحاتها مع حجم كل جزء.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="أقسام التوثيق بحسب عدد الصفحات"}
treemap-beta
"التوثيق"
    "المكوّنات": 31
    "المرجع": 15
    "الأدلة"
        "بدء الاستخدام": 6
        "التأليف": 8
        "البناء": 8
        "الإعدادات": 8
        "التطوير": 8
    "الأمثلة": 17
    "نتائج العروض": 14
:::
```
:::

### الكتل

يرتب `block-beta` الكتل على شبكة لإبراز مواضعها بالنسبة إلى
بعضها.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="تخطيط صفحة التوثيق"}
block-beta
  columns 3
  header["الترويسة والبحث"]:3
  nav["قائمة القسم"] article["المقال"] toc["الفهرس"]
  footer["التذييل"]:3
:::
```
:::

### الحزم

يعرض `packet-beta` الحقول والبتات التي تتكون منها حزمة أو سجل
بالتنسيق الثنائي.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="ترويسة حزمة TCP"}
packet-beta
  title ترويسة TCP
  0-15: "منفذ المرسل"
  16-31: "منفذ الوجهة"
  32-63: "رقم التسلسل"
  64-95: "رقم التأكيد"
  96-99: "الطول"
  100-103: "محجوز"
  104-111: "الأعلام"
  112-127: "النافذة"
  128-143: "مجموع التحقق"
  144-159: "مؤشر البيانات العاجلة"
:::
```
:::

## البنية المعمارية

### سياق النظام

يعرض `C4Context` النظام ومستخدميه والأنظمة الخارجية، وهو المستوى الأول
من نموذج C4.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="سياق نظام التوثيق"}
C4Context
  title سياق نظام التوثيق
  Person(author, "المؤلف", "يكتب صفحات Markdown")
  Person(reader, "القارئ", "يبحث عن إجابة في الموقع")
  System(docara, "Docara", "يبني موقعًا ثابتًا")
  System_Ext(git, "GitHub", "يحفظ الملفات المصدرية")
  System_Ext(hosting, "الاستضافة", "تعرض الصفحات الجاهزة")
  Rel(author, git, "يرسل التعديلات")
  Rel(git, docara, "يشغّل البناء")
  Rel(docara, hosting, "ينشر HTML")
  Rel(reader, hosting, "يفتح الصفحات")
  UpdateLayoutConfig($c4ShapeInRow="3", $c4BoundaryInRow="1")
:::
```
:::

### بنية الخدمات

يرسم `architecture-beta` الخدمات والمجموعات بأيقونات السحابة والخادم
والقرص وقاعدة البيانات. ضع التسميات العربية بين علامتي اقتباس مزدوجتين.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="بنية موقع التوثيق"}
architecture-beta
  group site(cloud)["موقع التوثيق"]
  service cdn(internet)["CDN"] in site
  service web(server)["خادم الويب"] in site
  service search(disk)["فهرس البحث"] in site
  service builds(database)["مخزن نسخ البناء"] in site
  cdn:R --> L:web
  web:B --> T:search
  web:R --> L:builds
:::
```
:::

## الخطط والتاريخ

### مخطط غانت

يعرض `gantt` المهام على تقويم، بما فيها المدد الزمنية والتبعيات
والمحطات الرئيسية.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="خطة الإصدار"}
gantt
  title خطة الإصدار
  dateFormat YYYY-MM-DD
  axisFormat %d.%m
  section الإعداد
    مراجعة الصفحات :done, audit, 2026-10-19, 3d
    معرض المخططات :active, gallery, after audit, 4d
  section التحقق
    الاختبارات والبناء :tests, after gallery, 2d
    القبول :crit, accept, after tests, 1d
  section الإصدار
    النشر :milestone, release, after accept, 0d
:::
```
:::

### الخط الزمني

يسرد `timeline` الأحداث بحسب ترتيبها الزمني، مثل تسلسل الإصدارات.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="إصدارات Docara 3"}
timeline
  title إصدارات Docara 3
  section 14–18 أكتوبر
    3.0 : تضمين Framework
    3.2 : صفحات أخف
  section 19–21 أكتوبر
    3.4 : بناء مخصص للبوابة
    3.5 : مؤثرات الخلفية
    3.6 : التحقق من حجم الصفحات
  section 21–23 أكتوبر
    3.7 : صفحة 404
    3.8 : مرجع رموز الأخطاء
:::
```
:::

### فروع Git

يعرض `gitGraph` الفروع والالتزامات وعمليات الدمج، مثل تسلسل العمل
على تغيير معين.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="تنفيذ تعديل في Git"}
gitGraph
  commit id: "3.8.0" tag: "v3.8.0"
  branch feature/gallery
  checkout feature/gallery
  commit id: "معرض المخططات"
  commit id: "اختبار Mermaid"
  checkout main
  commit id: "إصلاح البحث"
  merge feature/gallery id: "دمج الفرع"
  commit id: "3.9.0" tag: "v3.9.0"
:::
```
:::

### كانبان

يوزع `kanban` المهام على أعمدة تمثّل حالاتها.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="لوحة مهام التوثيق"}
kanban
  todo[مطلوب]
    t1[أوصاف صفحات الإعدادات]
    t2[الصفحة الرئيسية الإنجليزية]
  doing[قيد التنفيذ]
    t3[معرض المخططات]@{ assigned: 'المؤلف', priority: 'High' }
  review[قيد المراجعة]
    t4[شعار جديد]
  done[مكتمل]
    t5[التحقق من حجم الصفحات]
:::
```
:::

## الرسوم والمقارنات

### المخطط الدائري

يعرض `pie` حصة كل جزء من الكل، ويلائم الحالات ذات الأجزاء القليلة التي تهم فيها النِّسب.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="صفحات التوثيق بحسب النوع"}
pie showData
  title الصفحات بحسب النوع
  "دليل" : 38
  "مكوّن" : 31
  "مثال" : 31
  "مرجع" : 15
:::
```
:::

### الرسم البياني

يرسم `xychart-beta` أعمدة وخطوطًا على محاور، مثل مقارنة حجم صفحات
الموقع بالميزانية الإجمالية البالغة 4.5 ميغابايت.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="حجم الصفحات والميزانية الإجمالية"}
xychart-beta
  title "حجم الصفحات بالميغابايت"
  x-axis ["وسيط الموقع", "الأيقونات", "المخطط", "المعرض"]
  y-axis "ميغابايت" 0 --> 8
  bar [2.75, 4.51, 6.35, 6.46]
  line [4.5, 4.5, 4.5, 4.5]
:::
```
:::

### مخطط الأرباع

يوزع `quadrantChart` العناصر على أربع مجموعات على محورين، وهو مفيد
عند ترتيب الأولويات.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="أولويات مهام التوثيق"}
quadrantChart
  title أولويات المهام
  x-axis جهد قليل --> جهد كبير
  y-axis فائدة قليلة --> فائدة كبيرة
  quadrant-1 للتخطيط
  quadrant-2 للتنفيذ الفوري
  quadrant-3 عند توفر الوقت
  quadrant-4 تُترك جانبًا
  أوصاف الصفحات: [0.2, 0.8]
  معرض المخططات: [0.45, 0.7]
  النسخة الإنجليزية: [0.85, 0.9]
  الأيقونات الجديدة: [0.3, 0.25]
  محرك مخططات خاص: [0.9, 0.15]
:::
```
:::

### مخطط التدفق الكمي

يعرض `sankey-beta` انتقال الكميات بين المراحل، ويتناسب عرض الشريط مع
الكمية. لا تقبل نسخة Mermaid المرفقة أسماء العقد بالأحرف العربية في هذا النوع، حتى بين علامتي اقتباس مزدوجتين. لذلك كُتبت التسميات في الرسم بأحرف لاتينية. تدخل صفحات Markdown ‏(Safahat Markdown) وإعدادات الصفحات (Idadat) والصور (Suwar) مرحلة البناء (Bina)، وتخرج منها صفحات HTML ‏(Safahat HTML) وفهرس البحث (Fihris) والأصول (Usul).

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="تدفق الملفات خلال البناء" label="تدخل البناء 118 صفحة Markdown و118 ملف إعدادات و40 صورة. ويعرض المخطط 118 صفحة HTML و118 مدخلًا في فهرس البحث و40 ملف أصول في المخرجات."}
sankey-beta
Safahat Markdown,Bina,118
Idadat,Bina,118
Suwar,Bina,40
Bina,Safahat HTML,118
Bina,Fihris,118
Bina,Usul,40
:::
```
:::

### المخطط الراداري

يقارن `radar-beta` عدة خيارات بحسب مجموعة معايير مشتركة.

:::example {label="مخطط"}
```markdown
:::diagram {engine=mermaid title="جودة أقسام التوثيق"}
radar-beta
  title جودة الأقسام
  axis complete["الاكتمال"], accuracy["الدقة"], examples["الأمثلة"], navigation["التنقل"], speed["السرعة"]
  curve components["المكوّنات"]{5, 4, 5, 4, 3}
  curve settings["الإعدادات"]{3, 5, 2, 4, 5}
  max 5
  min 0
:::
```
:::

## انظر أيضًا

- [المخططات](/ar/components/code-and-data/diagram/)
- [مثال تفاعلي](/ar/components/blocks/example/)
- [الصيغ الرياضية](/ar/components/code-and-data/math/)
