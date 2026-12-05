---
description: "رموز أخطاء إعدادات الموقع وأسبابها وطرق إصلاحها، من إعادة التوجيه واللغات والبحث والتأثيرات إلى صفحة 404 والعنوان والمظهر والهوية البصرية والبوابة."
---

# أخطاء إعدادات الموقع

تتعلق هذه الأخطاء بملفات `docara.json` و`redirects.json` و`lang.json` وبالإعدادات التي تسري على الموقع كله. يشرح [مرجع إعدادات الموقع](/ar/reference/docara-json/) حقول الإعدادات.

## إعادة التوجيه

عرّف عمليات إعادة التوجيه في الملف الذي يشير إليه `redirects_file`، وعادةً ما يكون `redirects.json`. اكتب كل سجل على هيئة `{"from": "old/path", "to": "new/path"}` من دون شرطة مائلة `/` في البداية. راجع [إعادة التوجيه](/ar/authoring/redirects/).

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `PORTABLE_REDIRECT_SOURCE_INVALID` | المسار في `redirects_file` غير آمن لأنه مطلق أو يتضمن `..`. **الإصلاح:** حدّد ملفًا داخل المشروع، مثل `redirects.json`. |
| `PORTABLE_REDIRECT_SOURCE_UNSAFE`, `PORTABLE_REDIRECT_SOURCE_READ_FAILED` | الملف مفقود أو يتعذّر قراءته. **الإصلاح:** تحقّق من اسم الملف وصلاحيات القراءة. |
| `PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN` | يمرّ مسار الملف عبر رابط رمزي. **الإصلاح:** استبدل الرابط بملف عادي. |
| `PORTABLE_REDIRECT_JSON_INVALID` | صيغة JSON في الملف غير صحيحة. **الإصلاح:** صحّح الصياغة. |
| `PORTABLE_REDIRECT_DOCUMENT_INVALID` | البيانات في جذر الملف ليست كائنًا. **الإصلاح:** ابدأ الملف بالبنية `{"schema": "docara.redirects.v1", "version": 1, "redirects": [...]}`. |
| `PORTABLE_REDIRECT_RECORD_INVALID` | أحد سجلات `redirects` ليس كائنًا. **الإصلاح:** اكتب كل سجل بالصيغة `{"from": "...", "to": "..."}`. |
| `PORTABLE_REDIRECT_SOURCE_DUPLICATED` | تكرر العنوان القديم. **الإصلاح:** أبقِ سجلًا واحدًا له. |
| `PORTABLE_REDIRECT_CHAIN_FORBIDDEN` | تشير إعادة التوجيه إلى عنوانها نفسه أو إلى عنوان يعيد التوجيه بدوره. **الإصلاح:** وجّه كل عنوان قديم مباشرة إلى الصفحة النهائية. |
| `PORTABLE_REDIRECT_TARGET_NOT_FOUND` | العنوان الجديد لا يطابق أي صفحة في الموقع. **الإصلاح:** استخدم عنوان صفحة موجودة مثل `ar/start/quick-start`. أدرج بادئة اللغة إذا كانت عناوينها تستخدم بادئة. |
| `PORTABLE_REDIRECT_TARGET_IDENTITY_INVALID` | يشبه العنوان الجديد عنوان صفحة لكنه لا يطابقه تمامًا. **الإصلاح:** انسخ العنوان من الموقع المبني واحذف `/` من بدايته ونهايته. |
| `PORTABLE_REDIRECT_PAGE_COLLISION` | لا تزال هناك صفحة عند العنوان القديم. **الإصلاح:** احذف تلك الصفحة أو أعد تسميتها، أو أزل إعادة التوجيه. |
| `PORTABLE_REDIRECT_ASSET_COLLISION` | يتعارض العنوان القديم مع ملف في `assets/` أو في المحتوى. **الإصلاح:** اختر عنوانًا آخر أو انقل الملف. |
| `PORTABLE_REDIRECT_PUBLICATION_FAILED`, `PORTABLE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | تعذّر على البناء كتابة صفحة إعادة التوجيه. **الإصلاح:** تحقّق من مساحة القرص وصلاحيات مجلد البناء، ثم أعد البناء. |
| `PORTABLE_REDIRECT_PAGE_IDENTITY_INVALID` | خطأ داخلي في البناء: لم تُحدّد عناوين الصفحات بدقة وقت إنشاء التحويلات. **الإصلاح:** أعد بناء الموقع كاملًا. إذا تكرر الخطأ فأبلغ عنه في مستودع Docara. |

## اللغات

عرّف اللغات في `locales` وعناوينها في `locale_routing`. راجع [اللغات وتوجيه العناوين](/ar/authoring/multilingual-site/).

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `LOCALE_TAG_INVALID` | صيغة رمز اللغة غير صحيحة. **الإصلاح:** استخدم وسم BCP 47 مثل `ru` أو `en` أو `fr-CA`. |
| `LOCALE_REGISTRY_EMPTY` | قائمة `locales` فارغة. **الإصلاح:** أضف لغة واحدة على الأقل. |
| `LOCALE_DEFINITION_INVALID` | تعريف اللغة ليس كائنًا. **الإصلاح:** عرّف اللغة بكائن يحتوي على `label` و`direction` و`content_root`. |
| `LOCALE_NOT_CONFIGURED` | تشير صفحة أو أمر إلى لغة غير موجودة في `locales`. **الإصلاح:** أضف اللغة إلى `locales` أو صحّح رمزها. |
| `LOCALE_DUPLICATE` | سُجّلت اللغة نفسها مرتين بصيغتين مثل `en-us` و`en-US`. **الإصلاح:** أبقِ مفتاحًا واحدًا. |
| `LOCALE_DIRECTION_INVALID` | قيمة `direction` ليست `ltr` أو `rtl`. **الإصلاح:** اختر `ltr` أو `rtl`. |
| `LOCALE_CONTENT_ROOT_INVALID` | قيمة `content_root` للغة فارغة. **الإصلاح:** حدّد مجلدًا، مثل `content/ru`. |
| `LOCALE_CONTENT_ROOT_OVERLAP` | أحد مجلدَي اللغتين يقع داخل الآخر. **الإصلاح:** خصّص لكل لغة مجلدًا مستقلًا، مثل `content/ru` و`content/en`. |
| `LOCALE_PUBLIC_PREFIX_INVALID` | تحتوي بادئة العنوان على محارف غير مقبولة. **الإصلاح:** استخدم الأحرف اللاتينية الصغيرة والأرقام والشرطة. |
| `LOCALE_PUBLIC_PREFIX_DUPLICATE` | تستخدم لغتان البادئة نفسها. **الإصلاح:** عيّن بادئة مختلفة لكل لغة. |
| `LOCALE_FALLBACK_INVALID` | قيمة اللغة البديلة ليست سلسلة نصية. **الإصلاح:** اكتب رموز اللغات كسلاسل نصية مثل `["en"]`. |
| `LOCALE_FALLBACK_DUPLICATE` | تكرّرت إحدى اللغات البديلة. **الإصلاح:** احذف التكرار. |
| `LOCALE_FALLBACK_NOT_CONFIGURED` | اللغة البديلة غير مسجّلة في `locales`. **الإصلاح:** أضفها إلى `locales` أو أزلها من `fallbacks`. |
| `LOCALE_FALLBACK_CYCLE` | تُحيل اللغات البديلة بعضها إلى بعض في حلقة، مثل الانتقال من `ru` إلى `en` ثم إلى `ru`. **الإصلاح:** اقطع الحلقة بترك `fallbacks` فارغًا لإحدى اللغات. |
| `DEFAULT_LOCALE_NOT_CONFIGURED` | اللغة الرئيسية المحدّدة في `default_locale` غير موجودة في `locales`. **الإصلاح:** أضفها إلى `locales` أو صحّح `default_locale`. |
| `DEFAULT_LOCALE_NOT_PUBLISHED` | قيمة `state` للغة الرئيسية ليست `published`. **الإصلاح:** انشر اللغة الرئيسية أو اجعل لغة منشورة هي اللغة الرئيسية. |
| `AUTHORING_LOCALE_NOT_CONFIGURED` | اللغة المحدّدة في `authoring_locale` غير موجودة في `locales`. **الإصلاح:** أضفها إلى `locales` أو صحّح `authoring_locale`. |
| `LOCALE_STATE_INVALID` | قيمة `state` للغة ليست `planned` أو `in_progress` أو `published`. **الإصلاح:** اختر إحدى هذه القيم. |
| `DEFAULT_LOCALE_MUST_BE_UNPREFIXED` | للغة الرئيسية بادئة مع استخدام `strategy: default_unprefixed`. وعند إغفال `public_prefix` يُستخدم رمز اللغة كبادئة. **الإصلاح:** عيّن `"public_prefix": ""` للغة الرئيسية. |
| `DEFAULT_LOCALE_ROOT_COLLISION` | اختير `root: default_locale` لكن اللغة الرئيسية لا تُفتح عند الجذر. **الإصلاح:** عيّن `"public_prefix": ""` للغة الرئيسية أو اختر `root: redirect`. |
| `LOCALE_PREFIX_REQUIRED` | إحدى اللغات بلا بادئة مع استخدام `strategy: prefixed`. **الإصلاح:** حدّد `public_prefix` لكل لغة. |
| `LOCALE_ROOT_REDIRECT_REQUIRED` | تستخدم الإعدادات `strategy: prefixed` من دون `root: redirect`. **الإصلاح:** عيّن `"root": "redirect"`. |
| `LOCALE_ROOT_REDIRECT_TARGET_INVALID` | اختير `root: redirect` وبادئة اللغة الرئيسية فارغة. **الإصلاح:** أعطِ اللغة الرئيسية بادئة. |
| `LOCALE_ROUTING_INVALID`, `LOCALE_ROUTING_STRATEGY_INVALID`, `LOCALE_ROOT_ROUTE_INVALID` | قيمة `locale_routing` ليست كائنًا أو تتضمن قيمة غير معروفة. **الإصلاح:** راجع الحقول في [إعدادات الموقع](/ar/reference/docara-json/#اللغات-والترجمات). |
| `LEGACY_LOCALE_REDIRECT_COLLISION` | تشغل صفحة العنوان القديم الخالي من البادئة والمطلوب تحويله. **الإصلاح:** أعد تسمية الصفحة أو عطّل `legacy_unprefixed_redirects`. |
| `LEGACY_UNPREFIXED_REDIRECTS_REQUIRE_PREFIXED_ROUTING` | فُعّل `legacy_unprefixed_redirects: true` من دون `strategy: prefixed`. **الإصلاح:** فعّل هذه التحويلات مع `prefixed` فقط أو أزل الحقل. |
| `LOCALE_MISSING_PAGE_POLICY_INVALID` | قيمة `locales.missing_page_policy` ليست `skip` أو `error` أو `redirect` أو `source`. **الإصلاح:** اختر إحدى هذه القيم. |
| `LOCALE_PAGE_MISSING` | تغيب الصفحة عن إحدى اللغات، وقيمة `missing_page_policy` هي `error`. تعرض الرسالة المسار المتوقع. **الإصلاح:** أنشئ الصفحة في ذلك المسار أو عيّن `missing_page_policy: skip`. |
| `PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS` | تقع الصفحة خارج مجلدات المحتوى لجميع اللغات. **الإصلاح:** انقلها إلى مجلد لغتها. |
| `PAGE_LOCALE_CONTENT_ROOT_MISMATCH` | قيمة `locale` في إعدادات الصفحة أو القسم لا تطابق لغة المجلد. **الإصلاح:** احذف `locale` أو صحّح قيمته. |
| `PORTABLE_LOCALE_CONTENT_EMPTY` | لا يضم مجلد اللغة أي صفحة Markdown. **الإصلاح:** أضف صفحات أو احذف اللغة من `locales`. |
| `LOCALE_CANONICAL_URL_MISMATCH` | عنوان الصفحة لا ينتمي إلى لغتها. ينتج ذلك عادة عن خطأ آخر في إعدادات اللغات. **الإصلاح:** راجع `public_prefix` و`content_root` لكل لغة. |
| `LOCALE_REDIRECT_OUTPUT_DUPLICATE`, `LOCALE_REDIRECT_PUBLICATION_FAILED`, `LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | تعذّرت كتابة التحويلات بين اللغات بسبب تعارض مساري إخراج أو خطأ في الكتابة. **الإصلاح:** تأكّد من أن عناوين اللغات لا تتعارض مع عناوين الصفحات، ثم أعد البناء. |

## تسميات الواجهة (`lang.json`)

يعرض [مرجع تسميات الواجهة](/ar/reference/lang-json/#جميع-تسميات-الواجهة) جميع التسميات وقيمها الافتراضية.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `MESSAGE_NOT_FOUND` | تغيب تسمية إلزامية من `lang.json` للغة ولغاتها البديلة. تذكر الرسالة اسمها، مثل `search.placeholder`. **الإصلاح:** أضف التسمية إلى `lang.json` أو حدّد في `fallbacks` لغة بديلة تتضمنها. |
| `MESSAGE_ID_INVALID`, `MESSAGE_PARAMETER_INVALID` | حدث خطأ داخلي عند طلب التسمية. **الإصلاح:** أبلغ عن الخطأ في مستودع Docara. |
| `CONTENT_LANGUAGE_INVALID` | ملف `lang.json` ليس JSON صالحًا أو أن جذره ليس كائنًا. **الإصلاح:** صحّح الصياغة. |
| `CONTENT_LANGUAGE_SOURCE_INVALID` | ملف `lang.json` رابط رمزي أو يقع خارج مجلد اللغة. **الإصلاح:** ضع ملفًا عاديًا في `content/<locale>/lang.json`. |
| `TARGET_LANG_NAMESPACE_FORBIDDEN` | يحتوي `lang.json` على مجموعة غير معروفة، مثل `pages`. **الإصلاح:** احتفظ فقط بمجموعات الواجهة المذكورة في [مرجع تسميات الواجهة](/ar/reference/lang-json/). |
| `TARGET_LANG_VALUE_INVALID` | التسمية فارغة أو تتجاوز 280 محرفًا أو تمتد على عدة أسطر أو تتضمن HTML. **الإصلاح:** استخدم سطرًا واحدًا موجزًا غير فارغ وأزل الوسوم. |
| `READER_PREFERENCES_COPY_MISSING` | تنقص تسمية لأحد إعدادات لوحة القراءة. **الإصلاح:** أضف تسميات المجموعة `reader` إلى `lang.json` أو حدّد لغة بديلة تتضمنها. |

## الترجمات

تصدر هذه الرموز عن أوامر `docara translations` وعن البناء عند تفعيل `translation_tracking`.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `TRANSLATION_TRACKING_DISABLED` | تتبّع الترجمات معطّل. **الإصلاح:** فعّل `translation_tracking.enabled` في `docara.json`. |
| `TRANSLATION_CONFIG_INVALID` | تعذّرت قراءة `docara.json` بصيغة JSON. **الإصلاح:** صحّح الصياغة. |
| `TRANSLATION_PROJECT_ROOT_INVALID` | شُغّل الأمر خارج مجلد المشروع، أو المجلد رابط رمزي. **الإصلاح:** شغّل الأمر من مجلد الموقع. |
| `TRANSLATION_KIND_INVALID` | قيمة `--kind` ليست `page` أو `lang`. **الإصلاح:** استخدم `--kind=page` أو `--kind=lang`. |
| `TRANSLATION_STATUS_FILTER_INVALID` | حالة التصفية غير معروفة. **الإصلاح:** استخدم إحدى الحالات الواردة في مخرجات `docara translations status`. |
| `TRANSLATION_TARGET_LOCALE_INVALID` | اللغة المستهدفة مطابقة للغة المصدر. **الإصلاح:** اختر لغة أخرى للترجمة. |
| `TRANSLATION_SOURCE_LOCALE_CONFLICT` | تشير `translation_tracking.source_locale` و`authoring_locale` إلى لغتين مختلفتين. **الإصلاح:** حدّد في الحقلين اللغة التي تُكتب بها الصفحات. |
| `TRANSLATION_REVIEW_INVALID` | مستوى المراجعة ليس `ai_verified` أو `human_reviewed`. **الإصلاح:** اختر إحدى القيمتين. |
| `TRANSLATION_ACCEPT_SELECTION_REQUIRED` | لم تُحدّد الترجمات المطلوب قبولها. **الإصلاح:** حدّد المفاتيح أو بادئة المفتاح أو الحالة. |
| `TRANSLATION_ACCEPT_SELECTION_EMPTY` | لم يشمل الاختيار أي ترجمة غير مراجعة أو قديمة. **الإصلاح:** راجع معايير الاختيار، فقد تكون الترجمات مقبولة بالفعل. |
| `TRANSLATION_ACCEPT_TARGET_INVALID` | لا توجد ترجمة بذلك المفتاح أو أن المفتاح ملتبس. **الإصلاح:** تحقّق من المفتاح في تقرير `docara translations status`. |
| `TRANSLATION_EXCLUSION_REASON_REQUIRED` | طُلب استثناء ترجمة من دون بيان السبب. **الإصلاح:** أدخل سبب الاستثناء. |
| `TRANSLATION_LOCK_PATH_INVALID` | قيمة `translation_tracking.lock_file` ليست اسم ملف في جذر المشروع. **الإصلاح:** استخدم اسم ملف مثل `translations.lock.json`. |
| `TRANSLATION_LOCK_INVALID` | ملف الترجمات المقبولة تالف. **الإصلاح:** استعد الملف من نظام التحكم في الإصدارات. |
| `TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH` | لغة المصدر في ملف الترجمات المقبولة تختلف عن اللغة في `docara.json`. **الإصلاح:** استعد قيمة `source_locale` السابقة أو أعد قبول الترجمات. |
| `TRANSLATION_LANG_INVALID`, `TRANSLATION_PAGE_SOURCE_INVALID` | تعذّرت قراءة `lang.json` أو الصفحة بترميز UTF-8، أو يقع الملف خارج المشروع. **الإصلاح:** احفظه بترميز UTF-8 داخل مجلد اللغة. |
| `TRANSLATION_GENERATED_REGION_INVALID` | علامات الجزء المُنشأ تلقائيًا من الصفحة غير متزاوجة أو متداخلة. **الإصلاح:** استخدم زوجًا من `<!-- docara:generated -->` و`<!-- /docara:generated -->` لكل جزء، وضع كل علامة في سطر مستقل. |
| `TRANSLATION_PLAN_ID_INVALID`, `TRANSLATION_PLAN_INVALID`, `TRANSLATION_PLAN_HASH_MISMATCH` | معرّف الخطة لا يطابق المعرّف الصادر عن `--dry-run`، أو عُدّلت الخطة. **الإصلاح:** أعد تشغيل `--dry-run` وطبّق الخطة بالمعرّف الصادر عنه. |
| `TRANSLATION_PLAN_STALE` | تغيّرت الملفات بعد تشغيل `--dry-run`. **الإصلاح:** أعد تشغيل `--dry-run`. |
| `TRANSLATION_PLAN_PATH_UNSAFE`, `TRANSLATION_PLAN_WRITE_FAILED`, `TRANSLATION_WRITE_FAILED` | تعذّرت كتابة الملف لأن المجلد رابط رمزي أو لأن صلاحيات الكتابة غير كافية. **الإصلاح:** تحقّق من صلاحيات مجلد المشروع و`.docara/`. |
| `TRANSLATION_WRITE_COLLISION` | ملف الترجمة موجود بالفعل. **الإصلاح:** احذف الملف الموجود أو أعد تسميته. |
| `TRANSLATION_GATE_REPORT_INVALID` | فُعّل وضع `publish-current` من دون تقرير للترجمات. **الإصلاح:** فعّل `translation_tracking.enabled`. |
| `TRANSLATION_DUPLICATE_KEY_BLOCKS_PUBLICATION` | تشترك عدة صفحات من اللغة نفسها في `translation_key` واحد. **الإصلاح:** امنح كل صفحة مفتاحًا مستقلًا. |

## إضافة لغة باستخدام `locale add`

تصدر هذه الرموز عن الأمر `docara locale add`. عند حدوث خطأ لا يترك الأمر تغييرات مكتوبة. يشرح [دليل الموقع متعدد اللغات](/ar/authoring/multilingual-site/) طريقة عمله.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `LOCALE_ACTION_INVALID` | إجراء الأمر غير معروف. **الإصلاح:** استخدم `docara locale add <code>`. |
| `LOCALE_ADD_CODE_INVALID` | الرمز ليس وسم BCP 47 يبدأ برمز لغة من حرفين أو ثلاثة، مثل القيمتين غير الصالحتين `english` و`en_US`. **الإصلاح:** استخدم صيغة مثل `en` أو `de` أو `pt-BR` أو `zh-Hans`. |
| `LOCALE_ADD_EXISTS` | اللغة مسجّلة بالفعل في `locales`، ولو اختلفت حالة الأحرف مثل `EN` و`en`. **الإصلاح:** ترجم صفحاتها. ولجعلها اللغة الرئيسية، غيّر `default_locale` يدويًا. |
| `LOCALE_ADD_SITE_INVALID` | فشل التحقق من `docara.json`، ويظهر رمز الخطأ الأصلي في الرسالة. **الإصلاح:** صحّح الملف حتى ينجح `docara validate project`، ثم أعد الأمر. |
| `LOCALE_ADD_PORTAL_SINGLE_LOCALE` | يُبنى الموقع لبوابة (`portal`) لا تنشر إلا لغة واحدة في كل بناء. **الإصلاح:** أنشئ موقعًا منفصلًا للغة الأخرى. |
| `LOCALE_ADD_CONTENT_LAYOUT_UNSUPPORTED` | صفحات اللغة الرئيسية موجودة مباشرة في `content/`، ولا يوجد مجلد لغة يمكن إنشاء مجلد موازٍ له. **الإصلاح:** انقل الصفحات إلى `content/<locale>/` مثل `content/ru/`، واضبط `content_root` للغة على ذلك المجلد ثم أعد الأمر. |
| `LOCALE_ADD_CONTENT_ROOT_UNSAFE` | يوجد ملف أو رابط رمزي في الموضع المخصص لمجلد اللغة الجديدة أو لملف `lang.json` فيه. **الإصلاح:** استبدل العنصر المتعارض بمجلد عادي حيث يُنتظر مجلد، أو أزل العنصر ثم أعد الأمر. |
| `LOCALE_ADD_DIRECTION_INVALID` | قيمة `--direction` ليست `ltr` أو `rtl`. **الإصلاح:** استخدم `--direction=ltr` أو `--direction=rtl`. |
| `LOCALE_ADD_ROUTE_COLLISION` | لإحدى صفحات اللغة الرئيسية غير المسبوقة ببادئة عنوان يبدأ ببادئة اللغة الجديدة، مثل `/en/`. **الإصلاح:** أعد تسمية الصفحة أو انقلها ثم أعد الأمر. |
| `LOCALE_DEFAULT_HOME_MISSING` | طُلب `--default` من دون صفحة رئيسية منشورة للغة الجديدة: الملف `content/<code>/index.md` مفقود أو مسودّة. **الإصلاح:** ترجم الصفحة الرئيسية أولًا أو أضف اللغة من دون `--default`. |
| `LOCALE_DEFAULT_REDIRECTS_INVALID` | تعذّرت قراءة ملف التحويلات كقائمة `docara.redirects.v1` أو أنه ليس ملفًا عاديًا. **الإصلاح:** صحّح الملف ثم أعد الأمر. |
| `LOCALE_DEFAULT_REDIRECT_CONFLICT` | العنوان القديم للصفحة يحوّل بالفعل إلى صفحة أخرى. **الإصلاح:** احذف التحويل المذكور في الرسالة أو صحّحه ثم أعد الأمر. |
| `LOCALE_ADD_CHANGED_DURING_WRITE` | غيّر برنامج آخر الملف أثناء كتابة الأمر، فاستُعيدت حالته السابقة. **الإصلاح:** أعد تشغيل الأمر. |
| `LOCALE_ADD_WRITE_FAILED` | تعذّرت كتابة ملف أو إنشاء مجلد. قد تكون الصلاحيات غير كافية أو المجلد الحاوي لملف التحويلات مفقودًا. استُعيدت الحالة السابقة. **الإصلاح:** تحقّق من الصلاحيات والمسار المذكور في الرسالة ثم أعد الأمر. |
| `LOCALE_ADD_TRACKING_DISABLED` | تحذير: `translation_tracking` معطّل ولن تظهر اللغة الجديدة في تقرير الترجمات. **الإصلاح:** فعّل `translation_tracking.enabled`. |
| `LOCALE_ADD_PAGES_MISSING` | تحذير: مع `missing_page_policy: "error"` سيتوقف البناء حتى تتوفر جميع الصفحات باللغة الجديدة. **الإصلاح:** ترجم الصفحات أو استخدم `"skip"` مؤقتًا خلال الترجمة. |

## البحث

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `SEARCH_INDEX_LOCALE_EMPTY` | البحث مفعّل لكن جميع صفحات هذه اللغة مستبعدة من الفهرس. **الإصلاح:** فعّل `search.indexed` لصفحة واحدة على الأقل أو عطّل البحث لهذه اللغة. |
| `SEARCH_DOCUMENT_OUTSIDE_BASE` | عنوان الصفحة خارج `base_url`. **الإصلاح:** تحقّق من `base_url` ومن `slug` الخاص بالصفحة. |
| `SEARCH_TEXT_INVALID_UTF8`, `SEARCH_TEXT_PARSE_FAILED` | تعذّر تحليل نص الصفحة لفهرسته. **الإصلاح:** احفظ الصفحة بترميز UTF-8 وصحّح خطأ الترميز النصي قرب الموضع المذكور في الرسالة. |
| `SEARCH_RUNTIME_MISSING`, `SEARCH_RUNTIME_INVALID_UTF8` | ملف البحث في حزمة Docara تالف أو مفقود. **الإصلاح:** أعد تثبيت Docara بالأمر `composer install`. |
| `SEARCH_COMPONENT_CALL_INVALID` | البيانات الداخلية للمكوّن والمخصّصة للبحث تالفة. **الإصلاح:** أبلغ عن الخطأ في مستودع Docara. |

## تأثيرات الخلفية

تُربط التأثيرات بالحقل `effects` في `docara.json` والمعامل `effect` في كتلة [الواجهة الافتتاحية](/ar/components/layout/hero/).

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `EFFECTS_INVALID` | قيمة `effects` ليست كائنًا. **الإصلاح:** استخدم `"effects": {"catalogue": "https://.../"}`. |
| `EFFECTS_CATALOGUE_INVALID` | عنوان الكتالوج لا يبدأ بـ `https://`، أو لا ينتهي بـ `/`، أو لم يُثبّت عند مراجعة محددة. **الإصلاح:** استخدم عنوانًا على غرار `https://cdn.jsdelivr.net/gh/simai/ui-effects@<commit>/`. |
| `EFFECTS_CATALOGUE_REQUIRED` | تستخدم الصفحة تأثيرًا لكن `effects.catalogue` غير مضبوط. **الإصلاح:** أضف `effects.catalogue` إلى `docara.json`. |
| `EFFECTS_OUTSIDE_CATALOGUE` | عنوان التأثير خارج الكتالوج المحدد في `effects.catalogue`. **الإصلاح:** استخدم تأثيرات من الكتالوج المتصل فقط. |
| `EFFECTS_INDEX_INVALID` | قيمة `effects.index` ليست مسارًا نسبيًا لملف `.json`. **الإصلاح:** استخدم مسارًا مثل `catalogue/index.json`. |
| `EFFECTS_INDEX_SHA256_INVALID` | قيمة `effects.index_sha256` ليست سلسلة من 64 محرفًا سداسيًا عشريًا بأحرف صغيرة. **الإصلاح:** انسخ بصمة SHA-256 للملف كاملة. |
| `EFFECTS_BOOT_INVALID` | عُدّل سكربت تشغيل التأثيرات بعد البناء. **الإصلاح:** أعد بناء الموقع وتجنّب تعديل ملفات مجلد البناء. |

تجد رموز أخطاء معاملات التأثير داخل الكتلة نفسها في [قسم Hero](/ar/reference/errors/content/#hero).

## صفحة 404

ينشئ Docara الملف `404.html` في جذر الموقع ما لم تكن قيمة `not_found.enabled` هي `false`. يأتي النص من `404.md` للغة الرئيسية أو من تسميات `error.not_found.*` في `lang.json`.

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` | ضُبط `not_found.enabled: true` في بناء خاص ببوابة تتولّى إدارة صفحة 404. **الإصلاح:** احذف `not_found` من `docara.json`. |
| `PORTAL_FILE_COLLISION` | ينشر بناء الموقع ملفًا تديره البوابة، مثل `404.html` أو `robots.txt` أو `sitemap.xml` أو `CNAME` أو `.nojekyll`. **الإصلاح:** أزل الملف من محتوى الموقع. |

## عنوان الموقع وملف `llms.txt`

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `SITE_URL_INVALID` | قيمة `site_url` ليست عنوانًا كاملًا يبدأ بـ `http(s)://`، أو تحتوي على `?` أو `#` أو اسم مستخدم أو `..`. **الإصلاح:** استخدم عنوانًا مثل `https://example.com/docs/`. |
| `SITE_URL_BASE_MISMATCH` | المسار في `site_url` لا يطابق `base_url`. **الإصلاح:** اضبط القيمتين انطلاقًا من عنوان النشر نفسه. |
| `DISCOVERY_FILE_COLLISION` | ينشر المحتوى بالفعل ملفًا باسم `sitemap.xml` أو `robots.txt` أو `llms.txt`. **الإصلاح:** احذف الملف الذي أضفته أو أزل `site_url`. |
| `DISCOVERY_AI_CRAWLERS_INVALID` | قيمة `discovery.ai_crawlers` ليست `allow` أو `deny`. **الإصلاح:** اختر `allow` للسماح لبرامج جمع النصوص للذكاء الاصطناعي بدخول الموقع أو `deny` لمنعها. |
| `DISCOVERY_LINK_INVALID` | أحد المسارات في `discovery.llms_links` غير آمن. **الإصلاح:** استخدم مسارًا نسبيًا إلى `base_url` لا يتضمّن `..`. |
| `DISCOVERY_URL_OUTSIDE_BASE` | العنوان الناتج في `llms.txt` خارج `base_url`. **الإصلاح:** تحقّق من `base_url` و`site_url` ومسارات الروابط. |

## المظهر والهوية البصرية

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `THEME_INVALID` | قيمة `theme` ليست كائنًا يحتوي على `color`. **الإصلاح:** اكتب مثلًا `"theme": {"color": "#0a7d4f"}`. |
| `THEME_COLOR_INVALID` | قيمة اللون ليست بالصيغة `#rgb` أو `#rrggbb`. **الإصلاح:** عيّن اللون برمز سداسي عشري. لا تُقبل أسماء الألوان. |
| `THEME_CHOICES_INVALID` | قائمة `theme.choices` فارغة أو تتجاوز ثمانية خيارات، أو ينقص خيار أحد الحقول `id` أو `color` أو `title`. وقد يكون `id` مكررًا أو مساويًا لـ `site` أو يحتوي محارف غير الأحرف اللاتينية الصغيرة والأرقام والشرطة. **الإصلاح:** صحّح الخيار وفق المثال `{"id": "forest", "color": "#2e7d32", "title": "الغابة"}`. |
| `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` | قيمة `hue` خارج النطاق 0–360 أو `chroma` خارج 0–150. **الإصلاح:** أدخل عددًا صحيحًا ضمن النطاق أو احذف الحقل. |
| `THEME_FRAMEWORK_UNSUPPORTED` | إصدار SIMAI Framework المثبّت لا يدعم توليد لوحة الألوان. **الإصلاح:** حدّث `simai-framework.lock.json` إلى إصدار يتضمن مولّد المظهر، أو أزل `theme`. |
| `THEME_PALETTE_FAILED`, `THEME_PALETTE_RESULT_INVALID`, `THEME_PALETTE_RUNTIME_UNAVAILABLE` | تعذّر تشغيل مولّد لوحة الألوان أو أعاد نتيجة غير متوقعة. **الإصلاح:** تأكّد من توفر Node.js لعملية البناء ثم أعد بناء الموقع. |
| `BRANDING_CREDIT_SITE_ONLY` | وُضع `branding.credit` في `section.json` أو `<page>.page.json`. **الإصلاح:** انقله إلى `docara.json`. |
| `BRAND_ASSET_NOT_FOUND` | لم يُعثر على ملف الشعار أو الأيقونة أو صورة المشاركة على شبكات التواصل. **الإصلاح:** تحقّق من المسار انطلاقًا من جذر المشروع. |
| `BRAND_ASSET_PATH_INVALID`, `BRAND_ASSET_SYMLINK_FORBIDDEN` | المسار غير آمن أو يمر عبر رابط رمزي. **الإصلاح:** ضع الملف داخل المشروع وحدّد مسارًا نسبيًا إليه. |
| `BRAND_ASSET_TYPE_FORBIDDEN` | صيغة الملف غير مدعومة. **الإصلاح:** استخدم SVG أو PNG أو JPEG أو WebP أو ICO. |
| `BRAND_SHARE_IMAGE_TYPE_FORBIDDEN` | صورة المشاركة على شبكات التواصل ليست PNG أو JPEG أو WebP. **الإصلاح:** احفظها بإحدى هذه الصيغ. |
| `BRAND_ASSET_TOO_LARGE` | يتجاوز الملف 2 ميغابايت. **الإصلاح:** قلّل حجم الملف. |
| `BRAND_DARK_LOGO_REQUIRES_LOGO` | حُدّد `logo_dark` من دون `logo`. **الإصلاح:** أضف الشعار الأساسي `logo`. |
| `BRAND_ASSET_READ_FAILED`, `BRAND_ASSET_PUBLICATION_FAILED` | تعذّرت قراءة الملف أو نسخه إلى مجلد البناء. **الإصلاح:** تحقّق من صلاحيات الملف والمساحة المتاحة على القرص. |

## قائمة الترويسة ولوحة القراءة

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `DECLARATIVE_HEADER_NAVIGATION_ITEMS_REQUIRED` | فُعّل `header_navigation.enabled: true` من دون `items`. **الإصلاح:** أضف الروابط إلى `items` أو عطّل القائمة. |
| `DECLARATIVE_HEADER_NAVIGATION_LIMIT_EXCEEDED` | تتضمن القائمة أكثر من ثمانية روابط. **الإصلاح:** أبقِ ثمانية على الأكثر. |
| `DECLARATIVE_HEADER_NAVIGATION_INVALID` | صيغة أحد الروابط خاطئة أو أن `id` مكرر. **الإصلاح:** راجع `id` و`label` و`href` لكل رابط. |
| `READER_PREFERENCES_FIELD_UNKNOWN`, `READER_PREFERENCES_FIELD_INVALID` | أحد إعدادات لوحة القراءة غير معروف. **الإصلاح:** استخدم `appearance.theme` أو `appearance.font_size` أو `appearance.content_width`. |
| `READER_PREFERENCES_FIELD_DUPLICATE`, `READER_PREFERENCES_GROUP_DUPLICATE` | تكرر إعداد أو مجموعة. **الإصلاح:** احذف التكرار. |
| `READER_PREFERENCES_FIELD_GROUP_MISMATCH` | ينتمي الإعداد إلى مجموعة أخرى. **الإصلاح:** انقله إلى المجموعة `appearance`. |
| `READER_PREFERENCES_FIELD_HIDDEN_CONFLICT` | أُدرج الإعداد ضمن مجموعة وفي `hidden_fields` في الوقت نفسه. **الإصلاح:** اتركه في موضع واحد. |
| `READER_PREFERENCES_GROUP_INVALID`, `READER_PREFERENCES_HIDDEN_FIELDS_INVALID`, `READER_PREFERENCES_VIEW_INVALID` | صيغة المجموعة أو قائمة الإعدادات المخفية أو `view` غير صحيحة. **الإصلاح:** قارن `reader_preferences` بـ [مرجع إعدادات الموقع](/ar/reference/docara-json/#القوائم-والقراءة-والبحث). |
| `READER_PREFERENCES_AUTHORED_VALUE_INVALID` | القيمة الافتراضية لأحد إعدادات القراءة خارج قائمة القيم المقبولة. **الإصلاح:** اختر إحدى القيم المسموح بها لهذا الإعداد. |

## البناء للبوابة

راجع [دليل البناء للبوابة](/ar/build/portal/).

| الرمز | السبب وطريقة الإصلاح |
| --- | --- |
| `PORTAL_INVALID` | قيمة `portal` ليست كائنًا. **الإصلاح:** عرّف `portal` ككائن يضم `product` و`home_url`. |
| `PORTAL_PRODUCT_INVALID` | صيغة `portal.product` غير صحيحة. **الإصلاح:** ابدأ بحرف صغير واستخدم الأحرف اللاتينية الصغيرة والأرقام والشرطة فقط. |
| `PORTAL_HOME_URL_INVALID`, `PORTAL_HOME_INVALID` | قيمة `home_url` ليست عنوان `https://` أو تحتوي على علامة الاستعلام `?` أو علامة الجزء `#`. **الإصلاح:** استخدم عنوانًا مثل `https://simai.io/ru/`. |
| `PORTAL_HOME_LABEL_INVALID` | قيمة `home_label` فارغة أو تتجاوز 80 محرفًا. **الإصلاح:** اكتب تسمية موجزة غير فارغة. |
| `PORTAL_SITE_URL_REQUIRED` | الحقل `site_url` مفقود. **الإصلاح:** حدّد عنوان الموقع الكامل على البوابة. |
| `PORTAL_SINGLE_LOCALE_REQUIRED` | يتضمّن بناء البوابة أكثر من لغة. **الإصلاح:** ابنِ كل لغة على حدة. |
| `PORTAL_UNPREFIXED_ROUTING_REQUIRED` | قيمة `locale_routing.strategy` ليست `default_unprefixed`. **الإصلاح:** اختر `default_unprefixed` لأن اللغة موجودة أصلًا في مسار البوابة. |
| `PORTAL_PROFILE_MISSING`, `PORTAL_SITE_MISSING` | شُغّل `docara portal-artifact` لموقع بلا إعداد `portal` أو بلا ملف `docara.json`. **الإصلاح:** شغّل الأمر من مجلد موقع ضُبط فيه `portal`. |
| `PORTAL_BUILD_MISSING`, `PORTAL_INDEX_MISSING` | مجلد البناء مفقود أو لا يضم `index.html`. **الإصلاح:** شغّل `docara build` أولًا. |
| `PORTAL_BUILD_LINK`, `PORTAL_BUILD_UNREADABLE`, `PORTAL_PATH_TOO_LONG` | يتضمن ناتج البناء رابطًا رمزيًا أو ملفًا يتعذّر قراءته أو اسمًا مفرط الطول. **الإصلاح:** أعد بناء الموقع، واختصر المسارات الطويلة. |
| `PORTAL_PAGE_INVALID`, `PORTAL_FRAMEWORK_PAIR_MISSING` | لا تحمل إحدى الصفحات سمات ناتج Docara المبني لهذه البوابة. **الإصلاح:** أعد بناء الموقع وتجنّب تعديل ملفات البناء. |
| `PORTAL_OUTPUT_INVALID`, `PORTAL_RELEASE_INVALID`, `PORTAL_DOCARA_VERSION_MISSING` | تعذّر إنشاء الأرشيف أو أن تثبيت Docara تالف. **الإصلاح:** تحقّق من المجلد المخصّص للأرشيف وأعد تثبيت Docara. |
