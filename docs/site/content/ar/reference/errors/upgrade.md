---
description: "أسباب أخطاء docara upgrade وكيفية إصلاحها عند اختيار الإصدار أو فحصه أو تطبيق خطة التحديث أو التراجع عنها."
---

# أخطاء التحديث

يعرض الأمر `docara upgrade` الرموز التالية. يتحقق Docara من الإصدار الجديد قبل تغيير ملفات المشروع. وإذا وقع خطأ أثناء التطبيق، يستعيد ملف `composer.lock` ومجلد `vendor/` ونسخة الموقع المبنية كما كانت قبل التحديث. راجع [دليل تحديث Docara](/ar/build/update/) لمعرفة الخطوات بالترتيب.

## اختيار الإصدار

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `UPGRADE_ACTION_CONFLICT` | حددت أكثر من إجراء. اختر واحدًا فقط من `--check` و`--dry-run` و`--apply` و`--rollback`. |
| `UPGRADE_TARGET_VERSION_INVALID` | يتطلب `--to` رقم إصدار مستقرًا دقيقًا بالصيغة `X.Y.Z`. أدخل مثلًا `--to=3.7.0` بدل اسم فرع أو نطاق إصدارات أو `latest` أو إصدار تمهيدي. |
| `UPGRADE_CURRENT_VERSION_INVALID` | تعذّر تحديد إصدار Docara المثبّت من `composer.lock`. نفّذ `composer install` ثم أعد المحاولة. |
| `MAJOR_UPGRADE_REQUIRED` | طلبت إصدارًا رئيسيًا مختلفًا، مثل 3.x لمشروع يستخدم 2.x. يتطلب هذا الانتقال تحديثًا يدويًا. اتبع [خطوات الانتقال من 2.x إلى 3.0](/ar/build/update/#الانتقال-من-2-x-إلى-3-0). |
| `UPGRADE_DOWNGRADE_FORBIDDEN` | الإصدار المطلوب أقدم من الإصدار المثبّت. للعودة إلى الإصدار السابق، استخدم `docara upgrade --rollback=latest`. |
| `UPGRADE_TARGET_RESOLUTION_MISMATCH` | اختار Composer إصدارًا مختلفًا عن المطلوب، وغالبًا ما يرجع ذلك إلى قيد في `composer.json`. راجع قيد إصدار `simai/docara` في ذلك الملف. |
| `UPGRADE_ENGINE_ADOPTION_REQUIRED` | أُنشئ المشروع قبل إضافة سجل ملكية ملفات المحرّك في `.docara/engine`. نفّذ `docara update --dry-run --adopt --json` مرة واحدة، وراجع الخطة ثم نفّذ `docara update --apply --json`. بعد ذلك أعد تشغيل `upgrade`. |

## المشروع وComposer

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `UPGRADE_PROJECT_UNSAFE`, `UPGRADE_PROJECT_INVALID` | مجلد المشروع مفقود، أو هو رابط، أو ينقصه ملف مطلوب مثل `docara.json`. شغّل الأمر من مجلد الموقع. |
| `PROJECT_LOCAL_RUNTIME_REQUIRED` | ثُبّت Docara خارج المشروع، لذا يفتقر المشروع إلى نسخته المحلية من `composer.json` و`composer.lock` و`vendor/`. نفّذ `composer require simai/docara:^3.0` داخل مجلد الموقع ثم أعد المحاولة. يبقى المحرّك القديم في مكانه. |
| `UPGRADE_PROJECT_PATH_UNSAFE` | المسار `.docara/upgrades` رابط رمزي. أزل الرابط. |
| `UPGRADE_COMPOSER_MISSING` | تعذّر العثور على الأمر `composer`. ثبّت Composer أو أضفه إلى `PATH`. |
| `UPGRADE_COMPOSER_INVALID`, `UPGRADE_COMPOSER_LOCK_INVALID` | ملف `composer.json` أو `composer.lock` تالف. استعد الملف ثم نفّذ `composer install`. |
| `UPGRADE_COMPOSER_FAILED` | تعذّر على Composer تثبيت الإصدار الجديد، مثلًا بسبب انقطاع الاتصال أو تعارض التبعيات. تتضمن الرسالة نص الخطأ الصادر عن Composer. عالج السبب المذكور ثم أعد المحاولة. |

## فحص الإصدار المرشّح

قبل استبدال الإصدار الحالي، يبني Docara الموقع ويفحصه في نسخة من المشروع.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `UPGRADE_CANDIDATE_CHECK_FAILED` | أخفق فحص `doctor` أو `validate` أو البناء أو `verify-static` مع الإصدار الجديد. اقرأ التفاصيل في الرسالة وأصلح الخطأ في المشروع، أو استمر باستخدام الإصدار الحالي. |
| `UPGRADE_CANDIDATE_INCOMPLETE`, `UPGRADE_CANDIDATE_INVALID` | لم يكتمل بناء نسخة المشروع التي تستخدم الإصدار الجديد. أعد تشغيل `docara upgrade`. |
| `UPGRADE_FAILED` | وقع خطأ في التحديث لا يملك رمزًا أكثر تحديدًا. اقرأ نص الرسالة لمعرفة التفاصيل. استعاد Docara ملفات المشروع. |

## خطة التحديث وتطبيقها

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `UPGRADE_PLAN_ID_INVALID` | المعرّف الممرّر إلى `--apply` لا يطابق المعرّف الصادر عن `--dry-run`. انسخ قيمة `plan_sha256` من نتيجة `--dry-run`. |
| `UPGRADE_PLAN_NOT_FOUND`, `UPGRADE_PLAN_INVALID`, `UPGRADE_PLAN_HASH_MISMATCH` | الخطة مفقودة أو تغيّر محتواها. أعد تشغيل `--dry-run`. |
| `UPGRADE_PLAN_STALE` | تغيّرت ملفات المشروع بعد تشغيل `--dry-run`. أعد تشغيله ثم طبّق الخطة الجديدة. |
| `UPGRADE_INCOMPLETE` | انقطع التحديث السابق قبل اكتماله. نفّذ `docara upgrade --rollback=latest` ثم أعد المحاولة. |
| `UPGRADE_PROMOTION_FAILED`, `UPGRADE_COMPENSATION_FAILED` | تعذّر استبدال `vendor/` أو استعادته بسبب الصلاحيات أو نفاد مساحة القرص. تحقق من صلاحيات مجلد المشروع والمساحة المتاحة ثم نفّذ `composer install`. |
| `UPGRADE_STATE_COLLISION`, `UPGRADE_STATE_COPY_FAILED`, `UPGRADE_STATE_WRITE_FAILED`, `UPGRADE_STATE_CLEANUP_FAILED`, `UPGRADE_JOURNAL_INVALID` | تعذّرت كتابة ملفات حالة التحديث في `.docara/upgrades/` أو قراءتها. تحقق من صلاحيات المجلد `.docara/`. |

## التراجع عن التحديث

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `UPGRADE_ROLLBACK_ID_INVALID` | معرّف التراجع غير صالح. استخدم `latest` أو قيمة `rollback_id` من نتيجة `--apply`. |
| `UPGRADE_ROLLBACK_UNAVAILABLE` | لا يوجد تحديث يمكن التراجع عنه. المشروع يستخدم الإصدار السابق بالفعل. |
| `UPGRADE_ROLLBACK_STALE` | تغيّر محتوى `vendor/` بعد التحديث وسيؤدي التراجع إلى فقدان هذه التغييرات. حدّد الإصدار السابق يدويًا بالأمر `composer require simai/docara:<version>` بعد استبدال `<version>` برقم الإصدار المطلوب. |
