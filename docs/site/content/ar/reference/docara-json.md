---
description: "مرجع حقول docara.json وإعداداتها الافتراضية وأنواعها وقواعد التحقق منها. يولّد Docara الجداول من مخطط JSON عند بناء الموقع."
tags: [docara-json, إعدادات, حقول, مخطط]
---

# docara.json

يحتوي `docara.json` على إعدادات الموقع بأكمله. وفي هذا الملف وحده تحدّد مجلد المحتوى، ومسار النشر والعنوان العام، واللغات المتاحة وقواعد توجيه عناوينها، وإصدار التوثيق، وملف إعادة التوجيه، وإعدادات لوحة القارئ، وملف قفل الإطار، ومساحة أسماء المكوّنات الذكية للمشروع. أما إعدادات المظهر والقوائم والقراءة التي تضبطها هنا فتكون القيم الافتراضية لجميع الصفحات.

## قراءة جداول الحقول

عند البناء، يولّد Docara الجداول التالية من مخطط JSON وشيفرة Docara لتشمل كل حقل يقبله `docara.json`. يبيّن سطر القيمة الافتراضية أسفل الوصف القيمة التي يستخدمها Docara عند غياب الحقل. إذا لم يظهر هذا السطر فلا توجد قيمة افتراضية: إما أن الحقل مطلوب، أو أن الميزة تظل معطّلة حتى تضبطه. تعرض التفاصيل التقنية نوع القيمة وقاعدة التحقق منها وموضع الحقل في المخطط.

يمكنك أيضًا ضبط المظهر والقوائم والقراءة في `section.json` و`<page>.page.json`. راجع [حقول القسم والصفحة](/ar/reference/section-and-page/) لمعرفة الحقول المتاحة، و[إعدادات الموقع والقسم والصفحة](/ar/settings/levels-and-inheritance/) لمعرفة ترتيب الوراثة.

## الحقول الأساسية

:::schema_reference {schema=site scope=site fields=schema,version,title,preset,framework_lock,content_root,documentation_version}
:::

## العنوان والنشر

راجع [عنوان الموقع ومحركات البحث](/ar/settings/site-address/) لشرح إعدادات العنوان والاكتشاف.

:::schema_reference {schema=site scope=site fields=base_url,site_url,discovery,redirects_file,not_found,page_transforms,portal}
:::

## اللغات والترجمات

يشرح [دليل المواقع متعددة اللغات](/ar/authoring/multilingual-site/) كيفية تعريف اللغات وتوجيه عناوين الصفحات.

:::schema_reference {schema=site scope=site fields=locale,default_locale,authoring_locale,locales,locale_routing,translation_tracking}
:::

## المظهر

راجع [الهوية البصرية والسمة](/ar/settings/branding-and-theme/) و[مناطق التخطيط](/ar/settings/layout-and-regions/).

:::schema_reference {schema=site scope=site fields=theme,branding,settings,layout,effects}
:::

## القوائم والقراءة والبحث

راجع [القوائم والأقسام](/ar/authoring/navigation/) و[سياق القراءة](/ar/settings/reading/) و[البحث](/ar/settings/search/) و[لوحة القارئ](/ar/settings/reader-preferences/).

:::schema_reference {schema=site scope=site fields=navigation,header_navigation,header,reading,search,reader_preferences}
:::

## الأمثلة والشيفرة والتوسعات

:::schema_reference {schema=site scope=site fields=examples,code,documentation_tracking,smart}
:::
