---
description: "كيفية بناء موقع Docara والتحقق منه بعد كل تغيير، مع أوامر لأي نظام تكامل مستمر ومثال لنشر الموقع على GitHub Pages باستخدام GitHub Actions."
tags: [ci, github-actions, github-pages, البناء-الآلي, التحقق]
---

# البناء في بيئة التكامل المستمر

يساعد البناء الآلي على اكتشاف الأخطاء قبل أن تصل إلى الموقع المنشور. عند كل تغيير، يُبنى الموقع من الصفر ويُفحص قبل النشر. إذا واجهت Docara خطأً، تُنهي الأمر برمز خروج غير صفري، فيسجّل نظام التكامل المستمر (CI) فشل الخطوة.

## متطلبات خادم البناء

- إصدار PHP 8.2 أو أحدث مع الامتدادات `ctype` و`dom` و`intl` و`json` و`libxml` و`mbstring`.
- Composer.
- إصدار Node.js 20 أو أحدث.

يتكوّن الموقع المبني من ملفات ثابتة، لذلك لا يحتاج خادم الاستضافة إلى PHP أو Node.js.

## أوامر لأي نظام تكامل مستمر

يمكن تشغيل هذه الخطوات في GitHub Actions أو GitLab CI أو Jenkins أو من برنامج نصي على خادمك. نفّذها من جذر المشروع حيث يوجد الملفان `docara.json` و`composer.json`.

```bash
composer install --no-interaction --prefer-dist
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/simai/docara/scripts/verify-page-weight.php build_production
```

| الخطوة | وظيفتها |
| --- | --- |
| `composer install` | يثبّت إصدار Docara المسجّل في `composer.lock`. |
| `build production` | يبني الموقع ويتوقف إذا وجد خطأً في الصفحات أو الإعدادات. |
| `verify-static` | يفحص الروابط والملفات والبحث والبيانات الداخلية في المجلد المبني. |
| `qa report --min-score=80` | يفشل الفحص إذا كانت درجة جودة التوثيق أقل من 80 من 100. |
| `verify-page-weight.php` | يفشل الفحص إذا تجاوز حجم صفحة أو صورة الحد المحدّد. |

الخطوتان الأخيرتان اختياريتان. يمكنك حفظ الحد الأدنى للجودة في الحقل `quality.min_score` داخل `docara.authoring.json`. راجع [جودة التوثيق](/ar/authoring/documentation-quality/). ولتحديد حدود الحجم، مرّر ملف الإعدادات عبر `--config=page-weight.json` كما يوضح قسم [حجم الصفحات](/ar/build/verify/#حجم-الصفحات).

بعد نجاح جميع الخطوات، انشر مجلد `build_production` وحده.

## GitHub Actions وGitHub Pages

يبني سير العمل التالي الموقع عند كل تغيير في فرع `main` وينشره على GitHub Pages. ويستخدم موقع توثيق Docara نفسه الطريقة ذاتها.

قبل التشغيل الأول، افتح **Settings** ثم **Pages**، واختر **GitHub Actions** في حقل **Source**. بعد ذلك احفظ ملف `.github/workflows/docs.yml` بالمحتوى التالي:

```yaml {title=".github/workflows/docs.yml"}
name: توثيق الموقع

on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: pages
  cancel-in-progress: false

jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@11d5960a326750d5838078e36cf38b85af677262
      - id: pages
        uses: actions/configure-pages@45bfe0192ca1faeb007ade9deae92b16b8254a0d # v6.0.0
      - uses: shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240
        with:
          php-version: "8.3"
          coverage: none
          tools: composer
      - run: composer install --no-interaction --prefer-dist
      - uses: actions/setup-node@49933ea5288caeca8642d1e84afbd3f7d6820020 # v4.4.0
        with:
          node-version: "24"
      - name: ضبط عنوان الموقع
        env:
          BASE_PATH: ${{ steps.pages.outputs.base_path }}
          SITE_URL: ${{ steps.pages.outputs.base_url }}
        run: |
          jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
            '.base_url = $base | .site_url = $site' docara.json > docara.json.ci
          mv docara.json.ci docara.json
      - run: php vendor/bin/docara build production
      - run: php vendor/bin/docara verify-static build_production
      - uses: actions/upload-pages-artifact@fc324d3547104276b827a68afc52ff2a11cc49c9 # v5.0.0
        with:
          path: build_production

  deploy:
    if: github.event_name != 'pull_request'
    needs: build
    runs-on: ubuntu-latest
    permissions:
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    steps:
      - id: deployment
        uses: actions/deploy-pages@368f82528645a54fb793d4d04e342629a3f51346 # v5.0.1
```

انتبه إلى التفاصيل التالية:

- **عنوان الموقع.** يكون عنوان موقع المشروع على GitHub Pages عادةً على النمط `https://<owner>.github.io/<repository>/`، أي إن الموقع في مجلد فرعي. تقرأ خطوة «ضبط عنوان الموقع» العنوان من GitHub وتكتبه في `base_url` و`site_url` لعملية البناء. ويحتفظ ملف `docara.json` في المستودع بالقيمة `"base_url": "/"` للعمل المحلي. عند استخدام نطاق خاص، يعيد GitHub مسارًا فارغًا فيُبنى الموقع لجذر النطاق. راجع [عنوان الموقع](/ar/settings/site-address/).
- **فحص طلبات الدمج.** عند وقوع حدث `pull_request`، يُبنى الموقع ويُفحص. ويستثني شرط `if` في المهمة `deploy` طلبات الدمج من النشر.
- **تثبيت إصدارات الإجراءات.** يحدّد المثال كل إجراء بمعرّف التزام Git دقيق. بذلك لا يتغير سلوك سير العمل تلقائيًا عند صدور نسخة جديدة من الإجراء. حدّث هذه المعرّفات عندما تختار اعتماد إصدار جديد.

## إذا توقّف الفحص

تعرض Docara رمز الخطأ بين قوسين مربعين. ابحث عنه في [مرجع رموز الأخطاء](/ar/reference/errors/) لمعرفة السبب وما ينبغي تصحيحه. ولإعادة إنتاج الخطأ محليًا، نفّذ الأوامر نفسها بدءًا من `composer install`.

في ما يلي بعض المشكلات الشائعة في CI:

| العَرَض | السبب والإجراء |
| --- | --- |
| يفشل البناء في CI وينجح محليًا. | قد يختلف إصدار Docara المثبّت محليًا. احفظ `composer.lock` في المستودع واستخدم `composer install` لتثبيت الإصدارات المسجّلة فيه. يؤدي `composer update` إلى تحديثها. |
| تنجح الفحوص لكن الموقع المنشور يفتقد الأنماط أو تشير روابطه إلى وجهات خاطئة. | قد تختلف قيمة `base_url` عن عنوان الاستضافة الفعلي. يفحص `verify-static` الموقع وفق القيمة المستخدمة أثناء البناء. راجع خطوة ضبط عنوان الموقع. |
| يظهر الرمز `QUALITY_SCORE_BELOW_MINIMUM`. | درجة الجودة أقل من الحد المطلوب. شغّل `qa report` محليًا وصحّح الصفحات الواردة في قائمة الإصلاحات ذات الأولوية. |

## مواضيع ذات صلة

- [التحقق من ناتج البناء](/ar/build/verify/)
- [الاستضافة](/ar/build/hosting/)
- [النشر والعودة إلى الإصدار السابق](/ar/build/publish/)
- [عنوان الموقع](/ar/settings/site-address/)
