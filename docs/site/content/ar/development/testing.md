---
description: "اختبار تغييرات Docara: مجموعات الاختبارات المطلوبة قبل التسليم وما يجب التحقق منه في موقع التوثيق المبني."
---

# الاختبارات

قبل تسليم أي تغيير، ابدأ بالاختبارات المستهدفة ثم انتقل إلى الفحوص الشاملة.

## بناء المواقع

تغطي هذه الاختبارات تحليل Markdown والقائمة وفهرس الصفحة وكتالوج المكونات وبناء الموقع:

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableConfigurationTest.php \
  tests/Unit/PortableDocumentOutlineBuilderTest.php \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/PortableNavigationBuilderTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/Unit/FrameworkComponentRuntimeTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/DocumentationContractTest.php \
  tests/Unit/DocumentationExamplesTest.php \
  tests/PortableSiteBuilderTest.php \
  tests/PortableInitCommandTest.php \
  tests/PortableDocumentationSiteTest.php
```

## المستودع كاملًا

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
composer validate --strict --no-check-publish
git diff --check
```

للتحقق من المراجع المولّدة، استخدم أوامرها المنفصلة مع الخيار `--check`:

```bash
php scripts/capture-component-source-metadata.php --check
php scripts/capture-component-parameters.php --check
php scripts/capture-lang-reference.php --check
php scripts/capture-diagnostic-code-coverage.php --check
php scripts/capture-icon-names.php --check
```

تحقّق أيضًا من تحليل JSON، وإنشاء مشروع جديد وبنائه من الصفر، وتطابق ناتج عمليتي بناء، وسلامة الروابط في المصادر والصفحات النهائية، وعدم استخدام مراجع إصدار متغيرة مثل `main` و`latest`. افحص موقع التوثيق وصفحة الهبوط في المتصفح، في المظهرين الفاتح والداكن وعلى شاشة عريضة وأخرى ضيقة.

شغّل مجموعات الاختبارات الطويلة واحدة تلو الأخرى. تستخدم بعض الاختبارات القديمة المجلد المؤقت نفسه.

## التوثيق

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../scripts/verify-page-weight.php build_production --config=page-weight.json
php ../../docara serve production --host=localhost --port=8000 --no-build
```

يجب أن تتوافر الشروط التالية في موقع التوثيق الناتج:

- لكل صفحة كتبها مؤلف عنوان H1 واحد.
- لكل عنوان عام ملف Markdown واحد، ولا تنشأ صفحة من دون ملف يقابلها.
- تؤدي جميع الروابط المحلية إلى وجهات موجودة.
- يحتوي كل سجل في تقرير البناء على `main_source=pagebuilder_document_ir`، ويتطابق HTML الناتج عن البناء الكامل مع ناتج بناء الصفحة منفردة.

كتالوج المكونات المقروء آليًا ناتج مشتق من البناء ولا ينشئ صفحات عامة.

### حجم الصفحات وتحميلها

يعرض التقرير `build_production.docara/performance.json` لكل صفحة الأنماط والخطوط والبرامج النصية التي تُحمّل فورًا، وعدد الطلبات، والحجم، وأكبر الملفات المشتركة. يعيد `verify-static` حساب هذه القيم ويرفض الأحجام والبصمات القديمة. يطبّق `verify-page-weight.php` حدود الحجم الموضحة في [حجم الصفحات](/ar/build/verify/#حجم-الصفحات). اضبطها وفق قياسات مشروعك؛ فالمرجع التقني وصفحة الهبوط والموقع البسيط تختلف احتياجاتها.

### وسائل مساعدة القارئ

اختبر الحالات التي يجب رفضها: عمق العناوين 1 أو 7، وتكرار `id` في HTML، ورابط إلى موضع غير موجود، وعنوان URL بترميز غير صحيح. افحص في المتصفح فهرس الصفحة الجانبي على الشاشة العريضة، وإمكانية فتحه على الجهاز اللوحي والهاتف، والروابط العادية، ووضوح مؤشر التركيز، وزرّي «السابق» و«التالي» دون تمرير أفقي.

## انظر أيضًا

- [البدء في تطوير Docara](/ar/development/getting-started/)
- [البنية المعمارية](/ar/development/architecture/)
- [التحقق من البناء](/ar/build/verify/)
