---
description: "إعداد نسخة عمل من محرك Docara، واختيار الاختبارات المناسبة للتغيير، وبناء موقع التوثيق."
---

# البدء في تطوير Docara

هذا الدليل لمن يعدّل محرك Docara نفسه. أما لإنشاء موقع توثيق عادي فاتبع [دليل البدء السريع](/ar/start/quick-start/).

## إعداد نسخة العمل

1. احصل على نسخة من المستودع وانتقل إلى مجلده الجذري.
2. تأكد من استخدام PHP 8.2 أو أحدث.
3. ثبّت إصدارات التبعيات المحددة في ملف القفل.

```bash
composer install
composer validate --strict --no-check-publish
```

تحتاج اختبارات البناء إلى Node.js 20 أو أحدث. تتضمن نسخة العمل توزيعة SIMAI Framework بالإصدار المطلوب، فلا تحتاج إلى نسخة أخرى. إذا لم يكن Node.js ضمن `PATH` فاضبط `DOCARA_NODE_BINARY`. ويمكنك اختياريًا ضبط `DOCARA_SIMAI_UI_ROOT` لاستخدام توزيعة أخرى تطبّق مواصفات Recipe نفسها. لا يحتاج الموقع إلى تثبيت تبعيات npm بصورة منفصلة.

## تشغيل الاختبارات المستهدفة

ابدأ باختبارات الجزء المسؤول عن العقد الذي تغيّره. للتحقق من Markdown المحمول والمكونات والمخرجات الثابتة، شغّل:

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/PortableSiteBuilderTest.php
```

بعد الاختبارات المستهدفة، شغّل مجموعة الاختبارات الكاملة بالتتابع:

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
git diff --check
```

## بناء التوثيق

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../docara serve production --host=localhost --port=8000 --no-build
```

افتح الموقع عبر HTTP وجرّب المهمة التي عدّلتها بلوحة المفاتيح، عند عرض 1440 و768 و390 بكسل، في المظهرين الفاتح والداكن. أوقف المعاينة بالضغط على `Ctrl+C`.

## تجهيز التغيير للمراجعة

- افصل الإصلاح عن إصدار المنتج أو نشره أو تعديل المستودع المسؤول عن SIMAI Framework.
- أضف اختبارات للحالات المقبولة والمرفوضة قبل رفع حالة الجاهزية.
- لا تغيّر بيانات JSON المرجعية لتطابق HTML الناتج.
- قارن ناتج عمليتي بناء نظيفتين للتحقق من ثبات النتيجة.
- سلّم معرّف الالتزام الكامل (SHA) وحدّد بدقة نطاق النتيجة التي تحققت منها.

نجاح اختبار واحد لا يكفي لإثبات الجاهزية للإنتاج أو الإصدار العام أو جاهزية جميع المكونات.
