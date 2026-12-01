---
description: "مرجع حقول section.json وpage.json: وظيفة كل حقل وقيمته الافتراضية ونوعه وقواعد التحقق منه، وإعدادات العرض المشتركة ومفاتيح البيانات الوصفية."
tags: [section-json, page-json, front-matter, إعدادات, حقول]
---

# ملفا section.json وpage.json

تسري إعدادات `section.json` على صفحة النظرة العامة المجاورة لمجلد القسم وعلى صفحات المجلد كلها. أما `<page>.page.json` فيخصّ صفحة واحدة، ويمكنك فيه أيضًا تحديد وصفها في `description` ومسارها في `slug`. راجع [إعدادات الموقع والقسم والصفحة](/ar/settings/levels-and-inheritance/) لمعرفة كيفية وراثة الإعدادات وإعادة ضبطها.

## قراءة جداول الحقول

تُولَّد الجداول أثناء البناء من مخططات JSON. إذا لم يحدّد الملف قيمة الحقل، يرثها من أقرب ملف `section.json` في المجلدات الأعلى أو من `docara.json`. يبيّن سطر القيمة الافتراضية أسفل الوصف القيمة التي يستخدمها Docara عند غياب الإعداد من جميع المستويات. وتعرض التفاصيل التقنية نوع الحقل وقاعدة التحقق منه وموضعه في المخطط.

## section.json

### الحقول الأساسية

:::schema_reference {schema=section scope=section fields=schema,version,title,locale,preset}
:::

### المظهر

:::schema_reference {schema=section scope=section fields=branding,settings,layout}
:::

### قوائم التنقل والقراءة والبحث

:::schema_reference {schema=section scope=section fields=navigation,header_navigation,reading,search}
:::

### الأمثلة والشيفرة

:::schema_reference {schema=section scope=section fields=examples,code}
:::

## page.json

### الحقول الأساسية

:::schema_reference {schema=page scope=page fields=schema,version,title,description,slug,locale,preset}
:::

### المظهر

:::schema_reference {schema=page scope=page fields=branding,settings,layout}
:::

### قوائم التنقل والقراءة والبحث

:::schema_reference {schema=page scope=page fields=navigation,header_navigation,reading,search}
:::

### الأمثلة والشيفرة

:::schema_reference {schema=page scope=page fields=examples,code}
:::

## حقول العرض المشتركة

تتطابق هذه المجموعات في إعدادات الموقع والقسم والصفحة. ويُولَّد الجدول من `presentation.schema.json`.

:::schema_reference {schema=presentation scope=shared}
:::

## البيانات الوصفية في Markdown

تقبل كتلة البيانات الوصفية (front matter) في أول صفحة Markdown المفاتيح التالية فقط: `title` و`description` و`tags` و`draft` و`noindex` و`translation_key` و`profile` و`composition_recipe`. يشرح [دليل البيانات الوصفية للصفحة](/ar/authoring/markdown/#البيانات-الوصفية-للصفحة) وظيفة كل مفتاح.
