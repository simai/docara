---
description: 使用 BCP 47 标签建立多语言网站，为每种语言配置地址、书写方向、页面翻译和界面文案。
tags: [i18n, l10n, translation, translations, localization, multilingual, language, languages]
---

# 多语言网站

Docara 允许一个项目声明任意数量的语言区域（locale）。使用 BCP 47 标签，例如 `ar`、`zh-Hans`、`fr-CA` 或 `sr-Latn-RS`。每个语言区域都有独立的 Markdown 目录树、公开地址前缀、书写方向，以及为共享界面文案显式指定的回退链。一条命令即可构建所有已声明的语言。

在以下示例中，网站的默认语言为英语，发布在 `/en/`。作者先用俄语编写原文（`/ru/`），再翻译成英语和阿拉伯语（`/ar/`）。根路径 `/` 始终重定向至默认语言。

## 1. 创建相同的内容结构

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

例如，`content/en/index.md` 可以只包含：

```markdown
# Documentation

Start with the installation guide.
```

为其他语言按相同的相对路径创建页面。Docara 根据对应的 `index.md` 和 `guide/install.md` 建立 `hreflang` 和语言切换器之间的关联；没有译本时不会推测目标页面。

每种语言都需要一个界面文案文件 `content/<language>/lang.json`，用于“搜索”“跳到正文”“复制”等文字。缺少此文件时构建会以 `MESSAGE_NOT_FOUND` 停止。英语和俄语可直接使用软件包提供的文件：

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

其他语言可从其中一份翻译而来。设置了回退语言时，不必立即填全：缺少的必需文案从回退语言获取，其他缺项使用 Docara 的内置文本（见第 2 步）。

## 2. 声明语言区域

将 `docara.json` 的内容替换为可直接运行的完整注册配置：

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russian",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

`fallbacks` 中的所有语言都必须在同一份配置中注册。阿拉伯语的 `content/ar/lang.json` 可以不完整：缺少的必需标签从英语的 `content/en/lang.json` 获取。回退机制不会翻译 Markdown 正文。对于从右到左书写的语言，请显式设置 `"direction": "rtl"`。

各语言也可独立设置顶部菜单。例如，`content/ar/section.json` 使用阿拉伯语标签：

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "البدء السريع", "href": "/ar/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

`content/en/section.json` 则可独立配置不同的菜单项：

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Docara 不要求各语言具有相同数量的菜单项，也不会自动翻译标签。

## 3. 跟踪翻译时效性

`translation_tracking` 不影响路由、回退链或 `missing_page_policy`。它将译本的 Markdown 和 `lang.json` 与 `source_locale` 指定语言的源文件（本例为俄语）比较并生成报告，不中止构建：

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

相对路径相同的页面会自动关联。若路径不同，可为两页设置相同的 `translation_key`。Docara 不会因标题相似而建立关联。如需有意排除某项，请提供原因；排除项和原因保存在 `translations.lock.json` 中。

译文应保留页面结构，包括标题层级、`:::` 块及其参数、链接、表格、列表和代码块。如果结构不一致，状态会变为 `structure_mismatch`。翻译时可以修改以下内容：

- 标题、标签、段落和链接文字。
- 站内链接的语言部分及锚点。例如 `/fr/start/#étapes` 和 `/en/start/#steps` 视为同一链接，`#étapes` 和 `#steps` 同理。
- 同一外部网站的本地化页面地址。例如 `https://semver.org/lang/ru/` 与 `https://semver.org/` 视为同一链接，方便读者查看相应语言的版本。
- `:::` 块参数中面向读者的文字（`label`、`title`、`alt`、`caption`、`text`）、文件大小（`file_size`）、所选标签页（`default`），以及 `src` 和 `href` 地址的语言部分。`/ru/demo/` 与 `/en/demo/` 视为同一地址，`inputs.json` 与 `inputs.en.json` 也是如此。
- 代码块内的注释和示例文字。仅比较代码块的数量和语言。

审查译文后，先生成与哈希绑定的计划，再使用其确切标识符应用该计划：

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

一批已审查的项目可用一份计划验收。重复使用 `--key`，按键前缀选择一个章节，或验收报告筛选出的结果：

```bash
# 两个键
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# 整个 guide/ 章节
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# translations status --locale=en --status=unverified 列出的所有项目
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# lang.json 界面文案
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

批量计划仅接纳所选范围内的 `unverified` 和 `stale` 项目，并列在 `accepted` 中。其他状态（如 `orphan`、`missing`、`structure_mismatch`）保持原状，列在 `skipped` 中。计划绑定所有已读取文件的哈希，仍用 `--apply=<plan-sha256>` 应用。通过 `--exclude-reason` 排除项目时一次只能指定一个键。

两条命令之间若有 Markdown、`lang.json`、配置文件或锁文件发生变化，应用计划会停止。`ai_verified` 表示 AI 已从技术和语义两方面核对译文；经过独立编辑审查后可标记为 `human_reviewed`。构建工具本身不会调用 AI、访问网络或修改源文件。

### 自动生成的内容

自有脚本可以生成页面的某些部分，例如版本号或代码参考。即使正文不变，这些部分也可能随每次发布而变化。为避免译文因此被标记为过期，在自动生成的内容前后各添加一行标记：

```markdown
<!-- docara:generated -->
当前版本：2.4.1
<!-- /docara:generated -->
```

标记之间的内容不影响翻译时效性和页面结构比较。应由项目脚本为每种语言生成该区段，Docara 不会翻译或生成它。标记本身不会出现在网站上。

## 严格发布模式 publish-current

在 `report` 模式下，构建原样发布全部译文。若需避免向读者展示过时或未经审查的译文，可启用严格模式：

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

目标语言的每个页面按以下规则处理：

| 翻译状态 | 译文地址发布的内容 |
|---|---|
| `current`、`excluded` | 原样发布译文 |
| `stale`、`unverified`、`structure_mismatch` | 显示源页面，并使用目标语言给出提示 |
| `orphan` | 不发布，该页面没有对应源文件 |
| `missing` | 按原有的 `locales.missing_page_policy` 规则处理 |
| `duplicate_key` | 无法确定应发布哪一页，构建停止 |

译文地址可能已出现在链接、书签和语言切换器里。显示源页面既保留可用地址，又能让读者看到比过时译文更准确的内容。`missing` 页面仍然缺失，`missing_page_policy` 的规则不变。

当页面显示源语言正文时：

- 菜单、主题和界面仍使用目标语言（例如 `lang="en"`），正文和标题来自源页。
- `<article>` 和页内目录项使用源语言的 `lang`，书写方向不同时还设置 `dir`，以便屏幕阅读器按原文语言朗读。提示和界面仍使用目标语言。
- 页面开头会显示带有原文链接的提示（文案见下文）。
- 页面包含 `<meta name="robots" content="noindex">` 和指向源页面的 `canonical`，不参与其自身或源页的 `hreflang` 关联，不进入站内搜索或 `sitemap.xml`。

默认英文提示为“This page is being translated; the original is shown ({source}).”。俄语也有内置文本。可在 `content/<locale>/lang.json` 中用 `language.fallback_notice` 自定义提示，`{source}` 会被替换为指向源页面的链接：

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "本页正在翻译中，当前显示俄语原文（{source}）。"
  }
}
```

对于状态为 `stale`、`unverified` 或 `structure_mismatch` 的 `lang.json` 界面文案，构建会使用源语言的文本。缺失字符串仍按语言自身的回退规则查找。

构建会输出本次暂缓发布的内容：

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

同一清单也保存在构建记录 `build_<environment>.docara/translation-publication.json` 中。`report` 模式的行为保持不变。

## 4. 构建并检查所有语言

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

先检查 `/` 的重定向，再检查 `/ru/`、`/en/` 和 `/ar/`。在互为译本的页面上，带图标的语言切换按钮、语言菜单以及 `hreflang` 均应有效。阿拉伯语页面的根 HTML 元素必须含 `lang="ar"` 和 `dir="rtl"`。每条搜索记录都带有其语言，搜索不会混合不同语言下路径相同的页面。

## 没有译本时

若 `missing_page_policy: "skip"` 且缺少 `content/ar/guide/install.md`，则不生成阿拉伯语安装页面，切换器也不会提供不存在的 URL。要强制各语言页面一致，可选用 `"error"`，此时构建会停止并指出所缺文件的确切路径。请勿偷偷复制俄语 Markdown 充当译本：如果在翻译完成前就需要该地址，请选择 `"redirect"` 或 `"source"`（见下文）。对于确实来自 `fallbacks` 的界面文案，翻译报告会单列回退来源；该语言本身的翻译仍计为缺失。

## 源语言、语言状态与重定向

这些设置遵循 SIMAI 统一本地化标准：页面只用一种语言撰写，并首先译为英语；读者在自己语言的地址下永远不会看到其他语言的文本。

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale` 是撰写页面所用的语言。它可以与 `default_locale` 不同：以后可以把默认语言切换为英语，而无需改动源文本。如果某种语言没有自己的 `fallbacks` 列表，Docara 会自动构建回退链：先英语，再源语言。在示例中，意大利语的回退链为 `it → en → ru`，英语为 `en → ru`。启用 `translation_tracking` 时，其 `source_locale` 必须与 `authoring_locale` 一致。
- 语言的 `state`：`published`（默认）表示所有人都能看到该语言；`in_progress` 表示其页面仅在预览（`docara preview`）中构建，常规构建中不包含；`planned` 表示该语言完全不构建。未发布的语言不会出现在语言切换器、`hreflang` 和站点地图中。默认语言必须始终处于已发布状态。
- `missing_page_policy: "redirect"`：如果已发布的语言缺少某个页面，其地址会跳转到回退链中第一个拥有该页面的语言的同一页面。在示例中，`/it/guide/install/` 跳转到 `/en/guide/install/`；如果英语页面也不存在，则跳转到 `/ru/guide/install/`。如果该页面在所有语言中都不存在，则不生成该地址，服务器返回 404 页面。
- `missing_page_policy: "source"`：缺失页面的地址不会跳转，而是在原地显示回退链中第一个拥有该页面的语言的同一页面（选择方式与 `"redirect"` 相同）。菜单、页眉和界面保持该地址所属的语言（`<html lang="it">`），正文标注原文的语言（`<article lang="en">`），并在最前面显示一条使用该地址语言、带有原文链接的提示：即 `lang.json` 中的 `language.fallback_notice` 字符串，与[严格发布模式 publish-current](#严格发布模式-publish-current) 中使用的相同。该页面带有 `<meta name="robots" content="noindex">` 和指向原文的 `<link rel="canonical">`，并且不会进入 `sitemap.xml`、`hreflang` 和站内搜索。源语言的文件和图片会发布在该地址语言的前缀下，以便正文中的相对链接正常工作。在构建回执 `resolved-page-plans.json` 中，此类页面带有 `translation_fallback`，其中包含 `missing` 状态、源语言和源文件路径。
- 尚未发布的语言的地址会跳转到默认语言：在示例中，`/de/guide/install/` 跳转到 `/ru/guide/install/`。

Docara 构建的是静态网站，因此重定向是一个带有 `<meta http-equiv="refresh">`、`noindex` 以及指向目标页面的 canonical 链接的小型 HTML 页面。其文字使用该地址所属的语言。这种方式适用于任何静态托管；只有在服务器本身做了相应配置时才能返回 302 响应。重定向不会进入站点地图和 `hreflang`，构建会把所有重定向的清单写入 `locale-routes.json`，与其他构建报告放在一起。设置 `locale_routing.root: "redirect"` 时，站点根路径 `/` 也会以同样方式跳转到默认语言。

## 多语言机制

### 数据组织

- `docara.json`、`section.json`、`*.page.json` 和组件目录保存结构、ID、参数和关联。
- 各语言的可翻译正文保存在 Markdown 中。
- `content/<locale>/lang.json` 只保存重复使用的界面文案。页面正文和组件参数仍在各自的文件中。
- PHP、JavaScript 和模板使用语义化消息 ID，不判断 `ru` 或 `en` 这样的具体值。

因此新增语言时，无需在生成器中添加条件分支或复制 PHP 代码。

### 语言注册表与地址

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russian",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

语言键使用规范的 BCP 47 标签。`public_prefix` 只决定地址，无需与标签完全相同。不同语言的 `content_root` 不得重叠。`locales` 注册表、`default_locale` 和 `locale_routing` 只能在 `docara.json` 中设置。

`locale_routing.strategy: "prefixed"` 启用对称地址：每种语言（包括主语言）都有前缀，例如英语使用 `/en/`，俄语使用 `/ru/`。`root: "redirect"` 会创建静态根页 `/`，指向 `default_locale`。自动检测浏览器语言的功能有意关闭，让每个地址始终对应一种语言。如果设置 `legacy_unprefixed_redirects: true`，构建会为以前没有前缀的每个地址生成重定向，并记录到 `build_<environment>.docara/locale-routes.json`。项目自定义的地址重定向另行在 [`redirects.json`](/zh-hans/authoring/redirects/) 中设置。

现有项目可以暂不改用前缀。`strategy: "default_unprefixed"` 可像早期 Docara 一样让主语言使用空前缀、发布到根目录，`minimal` 入门模板也采用此模式。两种模式通过相同的检查，但不能在一份配置中混用两套规则。

`locales.missing_page_policy: "skip"` 仅发布已存在的页面。`"error"` 要求各语言具有完全相同的地址集合，缺页时构建以 `LOCALE_PAGE_MISSING` 停止，并指出预期文件路径。`"redirect"` 会把缺失页面的地址跳转到回退语言；`"source"` 则在该地址显示回退语言的页面，并附带提示、`noindex` 以及指向原文的 canonical 链接（见[上文](#源语言-语言状态与重定向)）。其他模式不会从其他语言获取页面正文。

### 界面文案与回退

各语言的共享标签存放在 `content/<locale>/lang.json`。Docara 为部分标签提供默认值：代码块的复制与换行按钮、响应式示例预览的标签、字号与页宽设置、设置面板的标题和重置按钮、阅读模式按钮、隐藏页内目录按钮，以及首屏背景动画的暂停与播放按钮（`effects.pause`、`effects.play`）。内置文案有英语、俄语两套，按语言标签的主语言部分选择。例如 `ru` 和 `ru-RU` 使用俄语，未提供内置翻译的语言使用英语。

`lang.json` 中的键优先于内置值，因此项目可覆盖任意标签。页眉、搜索、导航和设置面板的主要文案为必填项。如果一种语言完全没有自己的文案文件，构建会停止，不会默默采用其他语言。文件内容可以不完整：缺少的必需字符串沿显式声明的 `fallbacks` 链获取；有内置文本的使用内置值。回退链不会根据语言名称猜测，也不替换 Markdown 页面。所有键见 [lang.json 界面文案](/zh-hans/reference/lang-json/)。

### 构建结果

每种语言都有独立的地址树、`lang`、`dir`、导航和本地化组件目录。互为译本的页面带有 `hreflang` 和语言切换器。每个内容页以自身地址作为规范链接，`hreflang="x-default"` 指向稳定的根路径重定向。对于从右向左书写的语言，请显式设置 `"direction": "rtl"`。Docara 会在 HTML 根元素上添加 `dir="rtl"`，不会从已知语言列表推断方向。

如果其他语言目录中没有对应页面，切换器不会虚构译本：只有相对内容路径相同或 `translation_key` 相同的页面才会关联。

### 翻译状态

`translation_tracking` 是独立的报告机制，其本身不改变回退链、地址和 `missing_page_policy`。它报告 `current`、`stale`、`missing`、`unverified`、`orphan`、`duplicate_key`、`structure_mismatch` 和 `excluded`。默认的 `report` 模式仅报告状态；`publish-current` 模式见[严格发布模式 publish-current](#严格发布模式-publish-current)。

对于每个译本，报告还会显示 SIMAI 标准的标记：`translation_status` 为 `machine`（尚无人审读该译本）、`reviewed`（已审读并通过 `--review=human_reviewed` 接受）或 `outdated`（接受后源文本已发生变化）；`translated_at` 是译文以当前形式被接受的日期。源文本指纹保存在 `source_sha256` 中。

文本报告开头为每种语言各一行：

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

`translations status --check` 适用于 CI：当存在重复键、缺少源页面的页面或缺少英语译文的界面文案时，命令以错误退出。缺失、过时和多余的译本会写入报告，但不会阻止发布。

## 如何添加其他语言

一条命令即可添加语言：

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

`--dry-run` 会列出全部变更而不写入文件。去掉该选项后，命令会：

1. 将语言添加到 `docara.json` 的 `locales`。标签使用语言自己的名称（如 `English`、`Deutsch`），方向使用该语言通常的书写方向（阿拉伯语、希伯来语和波斯语为 `rtl`），地址前缀使用小写代码（如 `fr-CA` 对应 `fr-ca`）。可用 `--label="Français (Canada)" --direction=ltr` 明确指定标签和方向。
2. 在默认语言目录旁创建 `content/<code>/` 并加入 `lang.json`。英语与俄语直接使用 Docara 的现成文件，其他语言则生成空文案文件，并将源语言加入 `fallbacks`，在翻译完成前使用该语言的界面文案。
3. 如果该目录中没有页面，复制源语言的首页并标为 `draft: true`。每种语言至少需要一个页面才能构建，而草稿不会发布，因此未翻译的文字不会出现在网站上。请翻译首页并移除 `draft: true`。
4. 启用 `translation_tracking`，并创建 `translations.lock.json`。如果先前未配置跟踪，则使用原默认语言作为源语言。运行 `translations status --locale=<code>` 即可看到哪些页面尚待翻译。

命令不会复制其余页面：译文按相同的相对路径创建，缺页时遵循 `missing_page_policy` 跳过页面。如果语言目录中已有译文，命令会保留已有文件，只注册该语言。

### 将新语言设为默认语言

使用 `--default` 还会将该语言设为默认语言（`default_locale`）：

```bash
php vendor/bin/docara locale add en --default
```

默认语言必须有已发布的首页。因此请先翻译至少 `content/en/index.md`；否则命令会以 `LOCALE_DEFAULT_HOME_MISSING` 停止。随后命令会：

- 将所有语言改为带前缀的地址（`strategy: "prefixed"`、`root: "redirect"`）。`/` 会指向 `/en/`，原默认语言则发布在自己的前缀下，如 `/ru/`。
- 为原默认语言所有原先没有前缀的已发布页面在 `redirects.json` 中写入重定向，例如 `guide/install` → `ru/guide/install`，让旧链接和书签仍然打开同一语言的同一页面。如果此前由 `legacy_unprefixed_redirects` 创建这些重定向，命令会将其写入文件并关闭该标志，以免切换默认语言后重定向到另一种语言。
- 将原本指向旧默认语言无前缀页面的重定向更新为新地址，避免产生重定向链。
- 保留原有的翻译源语言。正文仍用它编写，改变的只是读者最先看到的语言。

如果网站已使用前缀，且没有启用 `legacy_unprefixed_redirects`，页面地址和 `redirects.json` 均保持原状。

如果语言代码不是主语言部分为两个或三个字母的 BCP 47 标签、语言已在 `locales` 中、`docara.json` 未通过检查，或网站面向门户构建，命令不会写入任何内容。所有文件一起写入；若写入失败，已写入的文件会恢复。错误代码见[网站设置错误](/zh-hans/reference/errors/site/)。

如需手动添加语言：

1. 将语言加入 `locales`。
2. 创建对应的 `content_root` 及相对路径相同的 Markdown 目录树。
3. 创建 `content/<locale>/lang.json`，填写共享界面文案。
4. 如文件不完整，明确设置 `fallbacks`。
5. 运行 `build` 和 `verify-static`。

## 另请参阅

- [lang.json 界面文案](/zh-hans/reference/lang-json/)：文件的所有键
- [重定向](/zh-hans/authoring/redirects/)
- [菜单与章节](/zh-hans/authoring/navigation/)：各语言的顶部菜单
