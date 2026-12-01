---
description: "بناء موقع Docara لمسار محدّد داخل بوابة وتجهيز أرشيف الإصدار مع بصمة للتحقق وسجل يصف محتوياته."
---

# البناء لبوابة

تجمع البوابة عدة منتجات في موقع واحد، مثل `https://portal.example.com/`. لكل منتج مساره الخاص، مثل `/ar/acme/docs/`، وتدير البوابة الصفحة الرئيسية وبادئة اللغة وملفات الاستضافة. اضبط القسم `portal` في `docara.json` لبناء الموقع لمسار المنتج، ثم استخدم `portal-artifact` لإنتاج ثلاثة ملفات تنزّلها البوابة وتتحقق منها قبل وضع محتواها في المسارات المخصصة له.

## الإعداد

خصّص إعدادات مستقلة لبناء البوابة. حدّد لغة واحدة، ومسار المنتج داخل البوابة في `base_url`، وعنوانه الكامل في `site_url`، ثم أضف القسم `portal`.

```json
{
  "default_locale": "ar",
  "locales": {
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "default_unprefixed",
    "root": "default_locale",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": false
  },
  "base_url": "/ar/acme/docs/",
  "site_url": "https://portal.example.com/ar/acme/docs/",
  "portal": {
    "product": "acme-docs",
    "home_url": "https://portal.example.com/ar/",
    "home_label": "portal.example.com"
  }
}
```

| المفتاح | إلزامي؟ | القيمة |
|---|---|---|
| `portal.product` | نعم | معرّف المنتج في سجل البوابة. يبدأ بحرف لاتيني صغير ويقبل الحروف اللاتينية الصغيرة والأرقام والشرطة. يدخل في أسماء ملفات الإصدار. |
| `portal.home_url` | نعم | عنوان `https` المطلق للصفحة الرئيسية للبوابة، وتضع كل صفحة رابطًا إليه في ترويستها. |
| `portal.home_label` | لا | نص رابط الصفحة الرئيسية للبوابة، بحد أقصى 80 محرفًا. القيمة الافتراضية هي اسم المضيف الوارد في `home_url`. |

يتوقف البناء في الحالات التالية:

- غياب `site_url`، ويظهر الخطأ `PORTAL_SITE_URL_REQUIRED`.
- تحديد أكثر من لغة، ويظهر `PORTAL_SINGLE_LOCALE_REQUIRED`. تُبنى كل لغة على حدة لمسارها في البوابة.
- تعيين `locale_routing.strategy` إلى قيمة غير `default_unprefixed`، ويظهر `PORTAL_UNPREFIXED_ROUTING_REQUIRED`. يتضمّن مسار البوابة بادئة اللغة بالفعل، لذلك لا تُضاف بادئة ثانية إلى مسارات الصفحات.

إذا غاب القسم `portal`، يُبنى الموقع بالطريقة المعتادة.

## ما الذي يتغيّر في البناء؟

- يحتوي `canonical` لكل صفحة على عنوانها الكامل في البوابة، أي `site_url` متبوعًا بمسار الصفحة.
- تبدأ الترويسة برابط إلى `portal.home_url` وتحمل السمة `data-portal-shell="header"`، ويحمل التذييل السمة `data-portal-shell="footer"`. تستخدم البوابة هاتين السمتين للتحقق من أن الصفحة تستخدم الواجهة المشتركة.
- يبقى `llms.txt` ضمن البناء، ويشير إلى الصفحات وإلى `_docara/page-metadata.json` بعناوين البوابة. وتتولى البوابة إنشاء `sitemap.xml` و`robots.txt`.
- إذا وضعت ملفات المحتوى أو الموارد أحد الملفات `CNAME` أو `.nojekyll` أو `robots.txt` أو `sitemap.xml` أو `404.html` في جذر البناء، يتوقف البناء بالخطأ `PORTAL_FILE_COLLISION`.
- تتولى البوابة الرد على العناوين غير الموجودة، لذلك لا ينشئ بناء المنتج ملف `404.html` (انظر [صفحة 404](/ar/build/hosting/#صفحة-404)). يتسبب الإعداد `"not_found": {"enabled": true}` في الخطأ `PORTAL_NOT_FOUND_PAGE_FORBIDDEN`، بينما يُنشر `404.md` كصفحة عادية على المسار `404/`.
- تُضبط روابط المحتوى الذي أُعدّ لموقع ذي بادئة لغة بحيث تشير إلى الصفحات داخل مسار البوابة دون تكرار البادئة. مثلًا، يشير `[البدء السريع](/ar/start/quick-start/)` في بناء مخصّص للمسار `/ar/acme/docs/` إلى `/ar/acme/docs/start/quick-start/`. وتعمل الروابط المكتوبة من جذر الموقع مثل `/start/` بالطريقة نفسها.
- تبقى ملفات فهرس البحث والموارد والوسائط وإطارات الأمثلة داخل البناء، وتبدأ عناوينها بالمسار المحدّد في `base_url`.

استخدم أمْرَي البناء والتحقق المعتادين مع بيئة البوابة:

```bash
php vendor/bin/docara build portal
php vendor/bin/docara verify-static build_portal
```

يفحص `verify-static` ملف `llms.txt` ويتحقق من خلوّ البناء من الملفات التي تنشئها البوابة نفسها. تحمل الأخطاء المرجع `reference: "@discovery-files"`.

## تجهيز حزمة الإصدار

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

يقرأ الأمر محتوى `build_<environment>` (افتراضيًا `build_production`) والقسم `portal` من `docara.json`، ثم يكتب الملفات التالية إلى المجلد المحدّد في `--output` (افتراضيًا `build_<environment>.portal/`):

| الملف | المحتوى |
|---|---|
| `<product>-<version>-portal.tar.gz` | الموقع المبني، وفي جذر الأرشيف ملف `index.html`. |
| `<product>-<version>-portal.tar.gz.sha256` | بصمة SHA-256 للأرشيف بصيغة `sha256sum`. |
| `<product>-<version>-portal-receipt.json` | سجل الحزمة بالمخطط `simai.io.portal-artifact`، الإصدار 1. |

تأتي `<version>` من `--product-version`، أو من `--release` بعد حذف حرف `v` من بدايته.

```bash
php vendor/bin/docara portal-artifact portal \
  --release=v1.2.0 \
  --repository=acme/docs \
  --commit="$(git rev-parse HEAD)" \
  --output=portal-out
```

مثال على سجل الحزمة:

```json
{
    "schema": "simai.io.portal-artifact",
    "version": 1,
    "product": "acme-docs",
    "release": "v1.2.0",
    "repository": "acme/docs",
    "commit": "<40 hex>",
    "locale": "ar",
    "base_path": "/ar/acme/docs/",
    "archive": "acme-docs-1.2.0-portal.tar.gz",
    "sha256": "<64 hex>",
    "files": 1706,
    "framework_pair": "ui-<12 hex>",
    "docara_version": "3.6.0"
}
```

يمثّل `files` عدد الملفات في الأرشيف، ويحدّد `framework_pair` زوج إصدارات SIMAI Framework الذي تحمّله الصفحات، ويسجّل `docara_version` إصدار Docara الذي أنشأ الحزمة.

قبل كتابة الملفات، يفحص الأمر البناء. وتظهر الأخطاء `PORTAL_PAGE_INVALID` أو `PORTAL_FILE_COLLISION` أو `PORTAL_INDEX_MISSING` أو `PORTAL_BUILD_LINK` عند اكتشاف إحدى المشكلات التالية:

- يحتوي البناء على رابط رمزي أو ملف مخصّص للبوابة.
- لا يحتوي المجلد الجذري على `index.html`.
- تفتقد الصفحة سمة اللغة في `<html lang>` المطابقة للغة البناء، أو عنوانًا غير فارغ في `<title>`، أو وصفًا، أو رابطًا إلى الصفحة الرئيسية للبوابة.
- يشير `canonical` إلى عنوان خارج `site_url`.
- تحمّل الصفحات أزواجًا مختلفة من إصدارات الإطار.

إذا لم تتضمن البيانات الوصفية للصفحة حقل `description`، تُستخدم الفقرة الأولى وصفًا لها. وإذا لم توجد فقرة، فأضف الحقل يدويًا. لا تحتاج صفحات إعادة التوجيه إلى وصف، ويشير `canonical` فيها إلى وجهتها داخل `base_url`.

## قابلية إعادة إنتاج الأرشيف

تُتّبع القواعد التالية للحصول على أرشيف متطابق بايتًا ببايت عند حزم البناء نفسه:

- تُرتّب مدخلات tar حسب المسار، ويأتي كل مجلد قبل محتوياته.
- يُضبط وقت تعديل كل مدخل على صفر، والمالك على `root` ‏(0:0)، والأذونات على `0644` للملفات و`0755` للمجلدات.
- تكون ترويسة gzip ثابتة، بلا اسم ملف، وبوقت يساوي صفرًا، ومعرّف نظام تشغيل غير محدّد.

تعتمد البايتات المضغوطة على تنفيذ zlib، لذا قارِن أرشيفات أُنشئت على المنصة نفسها. أنشئ الأرشيف المرجعي في مكان واحد، مثل بيئة CI للمشروع، لتعتمد البوابة بصمة SHA-256 الواردة في سجله.

منذ الإصدار 3.5.0، ينشر مشروع Docara توثيقه على GitHub Pages فقط. ولم يعد سير عمل إصدار Docara يبني أرشيف بوابة لتوثيقه أو يرفقه بالإصدار. يظل القسم `portal` والأمر `portal-artifact` متاحين للمشاريع.

بعد التنزيل، تحقّق من الأرشيف واقرأ البصمة المسجّلة:

```bash
sha256sum -c acme-docs-1.2.0-portal.tar.gz.sha256
jq -r .sha256 acme-docs-1.2.0-portal-receipt.json
```

يجب أن ينجح التحقق وأن تطابق بصمة الأرشيف القيمة الواردة في السجل.
