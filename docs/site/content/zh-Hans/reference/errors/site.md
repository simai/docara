---
description: "网站设置错误码：重定向、语言、lang.json、搜索、特效、404页面、地址、主题、品牌和门户 — 修复方法："
---

# 站点配置错误

这些错误与 `docara.json`、`redirects.json`、`lang.json` 以及影响整个网站的设置相关。各字段说明请参见网站[设置指南](/zh-hans/reference/docara-json/)。

## 重定向

重定向在 `redirects_file` 字段的文件中指定，通常为 `redirects.json`。每条记录格式为 `{"from": "old/path", "to": "new/path"}`，不包含前导 `/`。更多详情请参见[重定向](/zh-hans/authoring/redirects/)部分。

| 代码 | 原因和处理方法 |
| --- | --- |
| `PORTABLE_REDIRECT_SOURCE_INVALID` | `redirects_file` 路径不安全：包含绝对路径或 `..`。**处理方法：** 请指定项目内的文件，例如 `redirects.json`。 |
| `PORTABLE_REDIRECT_SOURCE_UNSAFE`, `PORTABLE_REDIRECT_SOURCE_READ_FAILED` | 文件未找到或无法读取。**处理方法：** 检查文件名称和读取权限。 |
| `PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN` | 文件路径通过符号链接访问。**处理方法：** 将链接替换为实际文件。 |
| `PORTABLE_REDIRECT_JSON_INVALID` | 文件不是有效的 JSON。**处理方法：** 修正语法。 |
| `PORTABLE_REDIRECT_DOCUMENT_INVALID` | 文件中没有对象。**处理方法：** 从 `{"schema": "docara.redirects.v1", "version": 1, "redirects": [...]}` 开始。 |
| `PORTABLE_REDIRECT_RECORD_INVALID` | 在 `redirects` 中的条目不是对象。**处理方法：** 将每条记录写为 `{"from": "...", "to": "..."}`。 |
| `PORTABLE_REDIRECT_SOURCE_DUPLICATED` | 一个旧地址被重复列出。**处理方法：** 保留一条记录。 |
| `PORTABLE_REDIRECT_CHAIN_FORBIDDEN` | 重定向指向自身或指向一个自身也会重定向的地址。**处理方法：** 立即将每个重定向直接指向最终页面。 |
| `PORTABLE_REDIRECT_TARGET_NOT_FOUND` | 新地址不匹配网站中的任何页面。**处理方法：** 请提供现有页面的地址，例如 `ru/start/quick-start`。对于带前缀的语言，该地址包含前缀。 |
| `PORTABLE_REDIRECT_TARGET_IDENTITY_INVALID` | 新地址类似于页面，但不完全相同。**处理方法：** 从构建网站的页面地址中复制地址，去除开头和结尾的 `/`。 |
| `PORTABLE_REDIRECT_PAGE_COLLISION` | 旧地址上仍存在页面。**处理方法：** 删除或重命名旧页面，或移除重定向。 |
| `PORTABLE_REDIRECT_ASSET_COLLISION` | 旧地址与 `assets/` 文件夹中的文件或内容匹配。**处理方法：** 选择另一个地址或移动文件。 |
| `PORTABLE_REDIRECT_PUBLICATION_FAILED`, `PORTABLE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | 构建无法记录重定向页面。**处理方法：** 检查磁盘空间和构建目录的权限，然后重新构建。 |
| `PORTABLE_REDIRECT_PAGE_IDENTITY_INVALID` | 构建内部错误：在构建重定向时，页面没有确切地址。**处理方法：** 重新完整构建网站。如果错误再次出现，请在 Docara 仓库中提交问题。 |

## 语言区域

语言配置在 `locales` 中，语言地址配置在 `locale_routing` 中。详情请参见[本地化与路由](/zh-hans/authoring/multilingual-site/)部分。

| 代码 | 原因和处理方法 |
| --- | --- |
| `LOCALE_TAG_INVALID` | 语言代码填写错误。**处理方法：** 使用 BCP 47 代码：`ru`，`en`，`fr-CA`。 |
| `LOCALE_REGISTRY_EMPTY` | `locales` 为空。**处理方法：** 添加至少一个语言。 |
| `LOCALE_DEFINITION_INVALID` | 语言描述不是对象。**处理方法：** 将语言保存为包含 `label`、`direction` 和 `content_root` 的对象。 |
| `LOCALE_NOT_CONFIGURED` | 页面或命令引用了未在 `locales` 中的语言。**处理方法：** 在 `locales` 中添加该语言，或修正语言代码。 |
| `LOCALE_DUPLICATE` | 一个语言被标注为两种不同写法，例如 `en-us` 和 `en-US`。**处理方法：** 保留一个键。 |
| `LOCALE_DIRECTION_INVALID` | `direction` 不等于 `ltr` 或 `rtl`。**处理方法：** 请指定 `ltr` 或 `rtl`。 |
| `LOCALE_CONTENT_ROOT_INVALID` | 语言的 `content_root` 为空。**处理方法：** 指定一个目录，例如 `content/ru`。 |
| `LOCALE_CONTENT_ROOT_OVERLAP` | 双语目录相互嵌套。**处理方法：** 为每个语言提供独立的目录，例如 `content/ru` 和 `content/en`。 |
| `LOCALE_PUBLIC_PREFIX_INVALID` | 地址前缀包含不允许的符号。**处理方法：** 使用小写拉丁字母、数字和连字符。 |
| `LOCALE_PUBLIC_PREFIX_DUPLICATE` | 两种语言具有相同的前缀。**处理方法：** 使前缀不同。 |
| `LOCALE_FALLBACK_INVALID` | 备用语言未以字符串形式记录。**处理方法：** 列出语言代码（以字符串形式）：`["en"]` |
| `LOCALE_FALLBACK_DUPLICATE` | 指定的备用语言重复了。**处理方法：** 删除重复项。 |
| `LOCALE_FALLBACK_NOT_CONFIGURED` | 缺少备用语言在 `locales` 中。**处理方法：** 在 `locales` 中添加它，或从 `fallbacks` 中移除。 |
| `LOCALE_FALLBACK_CYCLE` | 语言相互引用形成循环，例如 `ru` → `en` → `ru`。**处理方法：** 打破循环：其中一个语言的 `fallbacks` 必须为空。 |
| `DEFAULT_LOCALE_NOT_CONFIGURED` | `default_locale` 不存在于 `locales` 中。**处理方法：** 在 `locales` 中添加该语言，或修正 `default_locale`。 |
| `DEFAULT_LOCALE_NOT_PUBLISHED` | 默认语言的 `state` 不是 `published`。**处理方法：** 发布默认语言，或将一种已发布的语言设为默认语言。 |
| `AUTHORING_LOCALE_NOT_CONFIGURED` | `authoring_locale` 不存在于 `locales` 中。**处理方法：** 在 `locales` 中添加该语言，或修正 `authoring_locale`。 |
| `LOCALE_STATE_INVALID` | 语言的 `state` 不是 `planned`、`in_progress` 或 `published`。**处理方法：** 请指定其中一个值。 |
| `DEFAULT_LOCALE_MUST_BE_UNPREFIXED` | 在 `strategy: default_unprefixed` 情况下，主语言具有前缀。若未明确指定 `public_prefix`，则前缀将变为语言代码。**处理方法：** 在主语言中指定 `"public_prefix": ""`。 |
| `DEFAULT_LOCALE_ROOT_COLLISION` | `root: default_locale`，但主要语言并未从根路径打开。**处理方法：** 为主要语言指定 `"public_prefix": ""` 或 `root: redirect`。 |
| `LOCALE_PREFIX_REQUIRED` | 在 `strategy: prefixed` 情况下，语言没有前缀。**处理方法：** 为每种语言指定 `public_prefix`。 |
| `LOCALE_ROOT_REDIRECT_REQUIRED` | 在 `strategy: prefixed` 情况下未指定 `root: redirect`。**处理方法：** 请设置 `"root": "redirect"`。 |
| `LOCALE_ROOT_REDIRECT_TARGET_INVALID` | `root: redirect`，但主语言没有前置缀。**处理方法：** 为默认语言设置前置缀。 |
| `LOCALE_ROUTING_INVALID`, `LOCALE_ROUTING_STRATEGY_INVALID`, `LOCALE_ROOT_ROUTE_INVALID` | `locale_routing` 未填写为对象或包含未知值。**处理方法：** 检查字段与[站点设置](/zh-hans/reference/docara-json/#语言与翻译)。 |
| `LEGACY_LOCALE_REDIRECT_COLLISION` | 旧地址（无前缀），需设置重定向，但该地址已被页面占用。**处理方法：** 重命名该页面，或关闭 `legacy_unprefixed_redirects`。 |
| `LEGACY_UNPREFIXED_REDIRECTS_REQUIRE_PREFIXED_ROUTING` | `legacy_unprefixed_redirects: true` 且未设置 `strategy: prefixed`。**处理方法：** 仅在使用 `prefixed` 时启用这些重定向，或删除该字段。 |
| `LOCALE_MISSING_PAGE_POLICY_INVALID` | `locales.missing_page_policy` 不是 `skip`、`error`、`redirect` 或 `source`。**处理方法：** 请指定其中一个值。 |
| `LOCALE_PAGE_MISSING` | 该语言下无页面，且 `missing_page_policy` 为 `error`。消息中包含预期路径。**处理方法：** 按此路径创建页面，或设置为 `missing_page_policy: skip`。 |
| `PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS` | 该页面位于所有语言目录之外。**处理方法：** 将页面移动到语言目录中。 |
| `PAGE_LOCALE_CONTENT_ROOT_MISMATCH` | 页面或分区的设置中 `locale` 与目录语言不匹配。**处理方法：** 删除 `locale` 或更正它。 |
| `PORTABLE_LOCALE_CONTENT_EMPTY` | 语言目录中没有一页 Markdown 页面。**处理方法：** 添加页面或从 `locales` 中移除该语言。 |
| `LOCALE_CANONICAL_URL_MISMATCH` | 页面地址与其语言不符。通常这是语言配置其他错误导致的。**处理方法：** 检查语言的 `public_prefix` 和 `content_root`。 |
| `LOCALE_REDIRECT_OUTPUT_DUPLICATE`, `LOCALE_REDIRECT_PUBLICATION_FAILED`, `LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | 构建无法记录语言间的重定向：两个重定向指向同一位置或记录错误。**处理方法：** 请确认语言地址不与页面地址重叠，并重新构建。 |

## lang.json 界面文字

所有字符串及其默认值的列表 — 位于 [本地化通用签名](/zh-hans/reference/lang-json/#界面文字清单) 页面。

| 代码 | 原因和处理方法 |
| --- | --- |
| `MESSAGE_NOT_FOUND` | 在 `lang.json` 中，语言及其备用语言无需包含必填字符串。消息中会包含该字符串的名称，例如 `search.placeholder`。**处理方法：** 在 `lang.json` 中添加该字符串，或在 `fallbacks` 中指定包含该字符串的备用语言。 |
| `MESSAGE_ID_INVALID`, `MESSAGE_PARAMETER_INVALID` | 请求行内部错误。**处理方法：** 在 Docara 仓库中提交此问题。 |
| `CONTENT_LANGUAGE_INVALID` | `lang.json` 不是有效的 JSON 或对象。**处理方法：** 修正语法。 |
| `CONTENT_LANGUAGE_SOURCE_INVALID` | `lang.json` — 符号链接或位于语言目录外部。**处理方法：** 将该文件放入 `content/<locale>/lang.json`。 |
| `TARGET_LANG_NAMESPACE_FORBIDDEN` | 在 `lang.json` 中存在未知的组，例如 `pages`。**处理方法：** 仅保留页面[通用本地化标签](/zh-hans/reference/lang-json/)页面列表中的界面组。 |
| `TARGET_LANG_VALUE_INVALID` | 该行为空，长度超过280个字符，为多行或包含HTML。**处理方法：** 缩短该行内容并删除标签。 |
| `READER_PREFERENCES_COPY_MISSING` | 读者面板中缺少设置签名。**处理方法：** 在 `lang.json` 或备用语言中添加 `reader` 组的条目。 |

## 翻译

这些代码在启用 `translation_tracking` 时会输出 `docara translations` 和构建命令。

| 代码 | 原因和处理方法 |
| --- | --- |
| `TRANSLATION_TRACKING_DISABLED` | 翻译追踪已禁用。**处理方法：** 在 `docara.json` 中启用 `translation_tracking.enabled`。 |
| `TRANSLATION_CONFIG_INVALID` | `docara.json` 无法被识别为 JSON。**处理方法：** 修正语法。 |
| `TRANSLATION_PROJECT_ROOT_INVALID` | 命令未在项目目录或目录链接中执行。**处理方法：** 请在网站目录中运行该命令。 |
| `TRANSLATION_KIND_INVALID` | `--kind` 不等于 `page` 或 `lang`。**处理方法：** 请指定 `--kind=page` 或 `--kind=lang`。 |
| `TRANSLATION_STATUS_FILTER_INVALID` | 过滤器中的未知状态。**处理方法：** 使用 `docara translations status` 的输出中的状态。 |
| `TRANSLATION_TARGET_LOCALE_INVALID` | 语言翻译与原文一致。**处理方法：** 请选择另一种语言。 |
| `TRANSLATION_SOURCE_LOCALE_CONFLICT` | `translation_tracking.source_locale` 与 `authoring_locale` 指定了不同的语言。**处理方法：** 在两个字段中都填写撰写页面所用的语言。 |
| `TRANSLATION_REVIEW_INVALID` | 检查级别不等于 `ai_verified` 或 `human_reviewed`。**处理方法：** 请选择其中一个值。 |
| `TRANSLATION_ACCEPT_SELECTION_REQUIRED` | 未指定要采用哪些翻译。**处理方法：** 请说明键名、键的前缀或状态。 |
| `TRANSLATION_ACCEPT_SELECTION_EMPTY` | 未找到任何未审核或过时的翻译。**处理方法：** 请检查选择：可能翻译已通过审核。 |
| `TRANSLATION_ACCEPT_TARGET_INVALID` | 指定的键不存在或有歧义。**处理方法：** 通过 `docara translations status` 报告核对键名。 |
| `TRANSLATION_EXCLUSION_REASON_REQUIRED` | 排除译文时未说明原因。**处理方法：** 填写排除原因。 |
| `TRANSLATION_LOCK_PATH_INVALID` | `translation_tracking.lock_file` — 不是项目根目录中的文件名。**处理方法：** 请指定文件名，例如 `translations.lock.json`。 |
| `TRANSLATION_LOCK_INVALID` | 已接受译文的记录文件损坏。**处理方法：** 从版本控制系统恢复该文件。 |
| `TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH` | 原始文件中的语言与 `docara.json` 不一致。**处理方法：** 恢复原来的 `source_locale` 或重新导入翻译。 |
| `TRANSLATION_LANG_INVALID`, `TRANSLATION_PAGE_SOURCE_INVALID` | `lang.json` 或页面无法以 UTF-8 编码读取，或位于项目外部。**处理方法：** 将文件保存为 UTF-8 编码，并置于语言目录内。 |
| `TRANSLATION_GENERATED_REGION_INVALID` | 生成的页面部分标签不会形成配对或相互嵌套。**处理方法：** 在页面中保留一对 `<!-- docara:generated -->` 和 `<!-- /docara:generated -->`，每条标签单独占一行。 |
| `TRANSLATION_PLAN_ID_INVALID`, `TRANSLATION_PLAN_INVALID`, `TRANSLATION_PLAN_HASH_MISMATCH` | 计划标识符与 `--dry-run` 生成的不一致，或计划已更改。**处理方法：** 重新运行 `--dry-run` 并使用生成的标识符。 |
| `TRANSLATION_PLAN_STALE` | 文件在执行 `--dry-run` 后发生了变化。**处理方法：** 重新运行 `--dry-run`。 |
| `TRANSLATION_PLAN_PATH_UNSAFE`, `TRANSLATION_PLAN_WRITE_FAILED`, `TRANSLATION_WRITE_FAILED` | 命令无法写入文件：目录为链接或无权限。**处理方法：** 检查项目目录和 `.docara/` 的权限。 |
| `TRANSLATION_WRITE_COLLISION` | 翻译文件已存在。**处理方法：** 删除或重命名现有文件。 |
| `TRANSLATION_GATE_REPORT_INVALID` | 启用了 `publish-current` 模式且未记录翻译。**处理方法：** 启用 `translation_tracking.enabled`。 |
| `TRANSLATION_DUPLICATE_KEY_BLOCKS_PUBLICATION` | 一个 `translation_key` 对应多个页面的同一语言。**处理方法：** 为每个页面分配独立的键。 |

## 添加语言区域：`locale add`

以下代码来自 `docara locale add`。遇到错误时，命令不会写入任何文件。用法见[多语言站点](/zh-hans/authoring/multilingual-site/)。

| 代码 | 原因和处理方法 |
| --- | --- |
| `LOCALE_ACTION_INVALID` | 未知命令操作。**处理方法：** 使用 `docara locale add <code>`。 |
| `LOCALE_ADD_CODE_INVALID` | 代码不是符合BCP 47标准的两种或三种字母语言代码，例如 `english` 或 `en_US`。**处理方法：** 请指定如下形式的代码，如 `en`、`de`、`pt-BR` 或 `zh-Hans`。 |
| `LOCALE_ADD_EXISTS` | 语言已存在于 `locales` 中，包括不同拼写形式（`EN` 和 `en`）。**处理方法：** 翻译其页面；要使其成为默认语言，请手动修改 `default_locale`。 |
| `LOCALE_ADD_SITE_INVALID` | `docara.json` 验证失败；错误详情请参见消息。**处理方法：** 修复该文件，直到 `docara validate project` 通过为止，然后重新运行该命令。 |
| `LOCALE_ADD_PORTAL_SINGLE_LOCALE` | 网站为门户（`portal`）构建，此类构建仅发布一种语言。**处理方法：** 为另一种语言创建独立的网站。 |
| `LOCALE_ADD_CONTENT_LAYOUT_UNSUPPORTED` | 主语言页面直接放在 `content/` 中，而不是放在语言文件夹内，且没有额外的空间可放置新文件夹。**处理方法：** 将页面移动到 `content/<locale>/`，例如 `content/ru/`，并在语言的 `content_root` 中指定该文件夹，然后重新运行命令。 |
| `LOCALE_ADD_CONTENT_ROOT_UNSAFE` | 在新语言文件夹或其 `lang.json` 文件处存在文件或符号链接。**处理方法：** 用普通文件夹替换，或删除后重新运行命令。 |
| `LOCALE_ADD_DIRECTION_INVALID` | `--direction` 不等于 `ltr` 或 `rtl`。**处理方法：** 请指定 `--direction=ltr` 或 `--direction=rtl`。 |
| `LOCALE_ADD_ROUTE_COLLISION` | 主语言无前缀时存在一个页面，其地址以新语言的前缀开始，例如 `/en/`。**处理方法：** 重命名或移动该页面，然后重新运行该命令。 |
| `LOCALE_DEFAULT_HOME_MISSING` | 新语言使用 `--default` 时没有发布首页：`content/<code>/index.md` 不存在或为草稿。**处理方法：** 首先翻译首页，或在不使用 `--default` 的情况下添加该语言。 |
| `LOCALE_DEFAULT_REDIRECTS_INVALID` | 重定向文件无法作为 `docara.redirects.v1` 列表读取，或该文件不是标准文件。**处理方法：** 修复文件并重新运行命令。 |
| `LOCALE_DEFAULT_REDIRECT_CONFLICT` | 旧页面地址已重定向到另一页面。**处理方法：** 从消息中删除或修正重定向，并重新执行命令。 |
| `LOCALE_ADD_CHANGED_DURING_WRITE` | 另一程序在命令执行写入时修改了该文件。已写入的内容已恢复为原始状态。**处理方法：** 重新执行该命令。 |
| `LOCALE_ADD_WRITE_FAILED` | 无法写入文件或文件夹，例如没有权限或缺少重定向文件夹。已恢复为先前状态。**处理方法：** 请检查消息中的权限和路径，并重新执行该命令。 |
| `LOCALE_ADD_TRACKING_DISABLED` | 警告：`translation_tracking` 已禁用，因此翻译报告将不会显示新语言。**处理方法：** 启用 `translation_tracking.enabled`。 |
| `LOCALE_ADD_PAGES_MISSING` | 警告：如果设置了 `missing_page_policy: "error"`，在新语言的页面尚未齐全时构建会停止。**处理方法：** 翻译缺失页面，或在翻译期间暂时设为 `"skip"`。 |

## 搜索

| 代码 | 原因和处理方法 |
| --- | --- |
| `SEARCH_INDEX_LOCALE_EMPTY` | 搜索已启用，但该语言的所有页面均被排除在搜索之外。**处理方法：** 为至少一页页面启用 `search.indexed`，或关闭该语言的搜索功能。 |
| `SEARCH_DOCUMENT_OUTSIDE_BASE` | 页面地址位于 `base_url` 之外。**处理方法：** 检查页面的 `base_url` 和 `slug`。 |
| `SEARCH_TEXT_INVALID_UTF8`, `SEARCH_TEXT_PARSE_FAILED` | 无法从页面文本中找到内容。**处理方法：** 将页面保存为 UTF-8，并在错误消息附近修正标记错误。 |
| `SEARCH_RUNTIME_MISSING`, `SEARCH_RUNTIME_INVALID_UTF8` | Docara 包中搜索文件损坏或缺失。**处理方法：** 重新安装 Docara：`composer install` |
| `SEARCH_COMPONENT_CALL_INVALID` | 组件的内部数据用于查找时已损坏。**处理方法：** 在 Docara 仓库中提交错误报告。 |

## 背景效果

效果通过 `docara.json` 文件中的 `effects` 字段和 [hero](/zh-hans/components/layout/hero/) 组件的 `effect` 参数进行设置。

| 代码 | 原因和处理方法 |
| --- | --- |
| `EFFECTS_INVALID` | `effects` — 不是对象。**处理方法：** 写入 `"effects": {"catalogue": "https://.../"}`。 |
| `EFFECTS_CATALOGUE_INVALID` | 目录地址不是 `https://`，不以 `/` 结尾，或未锁定到某个提交。**处理方法：** 请指定类似 `https://cdn.jsdelivr.net/gh/simai/ui-effects@<commit>/` 的地址。 |
| `EFFECTS_CATALOGUE_REQUIRED` | 该页面使用了效果，但未定义 `effects.catalogue`。**处理方法：** 在 `docara.json` 中添加 `effects.catalogue`。 |
| `EFFECTS_OUTSIDE_CATALOGUE` | 该效果指定了位于 `effects.catalogue` 外部的地址。**处理方法：** 仅从已连接的目录中获取效果。 |
| `EFFECTS_INDEX_INVALID` | `effects.index` — 不是相对于 `.json` 的路径。**处理方法：** 请指定类似 `catalogue/index.json` 的路径。 |
| `EFFECTS_INDEX_SHA256_INVALID` | `effects.index_sha256` — 不是 64 个大写十六进制字符。**处理方法：** 复制整个文件的 SHA-256 校验和。 |
| `EFFECTS_BOOT_INVALID` | 启动脚本在构建后已更改。**处理方法：** 重新构建网站，不要修改构建目录中的文件。 |

效果参数代码在区块内部的[英雄](/zh-hans/reference/errors/content/#hero)部分中有说明。

## 404 页面

Docara 在网站根目录下生成 `404.html`，如果 `not_found.enabled` 不等于 `false`。文本来自主语言的 `404.md` 或 `lang.json` 中的 `error.not_found.*` 字符串。

| 代码 | 原因和处理方法 |
| --- | --- |
| `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` | 在门户的构建中设置了 `not_found.enabled: true`。404 页面由门户接管。**处理方法：** 从 `docara.json` 中移除 `not_found`。 |
| `PORTAL_FILE_COLLISION` | 门户构建会发布门户所拥有的文件：`404.html`、`robots.txt`、`sitemap.xml`、`CNAME`、`.nojekyll`。**处理方法：** 从内容中移除该文件。 |

## 站点地址与 `llms.txt`

| 代码 | 原因和处理方法 |
| --- | --- |
| `SITE_URL_INVALID` | `site_url` — 不包含完整的 `http(s)://`，包含 `?`、`#`、登录信息或 `..`。**处理方法：** 请提供类似 `https://example.com/docs/` 的地址。 |
| `SITE_URL_BASE_MISMATCH` | `site_url` 路径与 `base_url` 不匹配。**处理方法：** 从同一发布地址中设置两个值。 |
| `DISCOVERY_FILE_COLLISION` | 内容已包含 `sitemap.xml`、`robots.txt` 或 `llms.txt`。**处理方法：** 删除您的文件或移除 `site_url`。 |
| `DISCOVERY_AI_CRAWLERS_INVALID` | `discovery.ai_crawlers` 不是 `allow` 也不是 `deny`。**处理方法：** 请设置 `allow` 以允许 AI 搜索爬虫访问，或设置 `deny` 以阻止它们访问网站。 |
| `DISCOVERY_LINK_INVALID` | `discovery.llms_links` 路径不安全。**处理方法：** 请指定相对于 `base_url` 的路径，不要使用 `..`。 |
| `DISCOVERY_URL_OUTSIDE_BASE` | `llms.txt` 文件中的地址位于 `base_url` 之外。**处理方法：** 检查 `base_url`、`site_url` 以及路径链接。 |

## 主题与品牌

| 代码 | 原因和处理方法 |
| --- | --- |
| `THEME_INVALID` | `theme` — 不是包含 `color` 的对象。**处理方法：** 写入 `"theme": {"color": "#0a7d4f"}`。 |
| `THEME_COLOR_INVALID` | 颜色不能以 `#rgb` 或 `#rrggbb` 的形式表示。**处理方法：** 请使用十六进制代码指定颜色。颜色名称不可接受。 |
| `THEME_CHOICES_INVALID` | `theme.choices` 为空或长度超过8，选项缺少`id`、`color`或`title`，`id`重复，等于`site`，或包含除拉丁小写字母、数字和连字符外的字符。**处理方法：** 按示例 `{"id": "forest", "color": "#2e7d32", "title": "森林"}` 修正该选项。 |
| `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` | `hue` 不在 0–360 范围内或 `chroma` 不在 0–150 范围内。**处理方法：** 输入范围内的整数或删除该字段。 |
| `THEME_FRAMEWORK_UNSUPPORTED` | 已锁定的 SIMAI Framework 版本无法生成主题。**处理方法：** 更新 `simai-framework.lock.json` 至支持主题生成的版本，或移除 `theme`。 |
| `THEME_PALETTE_FAILED`, `THEME_PALETTE_RESULT_INVALID`, `THEME_PALETTE_RUNTIME_UNAVAILABLE` | 色彩生成器未启动或返回了意外结果。**处理方法：** 确认 Node.js 已安装在构建环境中，并重新构建。 |
| `BRANDING_CREDIT_SITE_ONLY` | `branding.credit` 在 `section.json` 或 `<page>.page.json` 中指定。**处理方法：** 将其移至 `docara.json`。 |
| `BRAND_ASSET_NOT_FOUND` | 未找到徽标、图标或社交媒体图片文件。**处理方法：** 检查从项目根目录开始的路径。 |
| `BRAND_ASSET_PATH_INVALID`, `BRAND_ASSET_SYMLINK_FORBIDDEN` | 路径不安全或经过了链接。**处理方法：** 将文件放入项目中，并指定相对路径。 |
| `BRAND_ASSET_TYPE_FORBIDDEN` | 不支持该文件格式。**处理方法：** 使用 SVG、PNG、JPEG、WebP 或 ICO。 |
| `BRAND_SHARE_IMAGE_TYPE_FORBIDDEN` | 社交网络图片格式不是PNG、JPEG或WebP。**处理方法：** 将其保存为这三种格式之一。 |
| `BRAND_ASSET_TOO_LARGE` | 文件大于 2 MB。**处理方法：** 缩小文件。 |
| `BRAND_DARK_LOGO_REQUIRES_LOGO` | 指定了 `logo_dark` 但没有指定 `logo`。**处理方法：** 添加主 `logo`。 |
| `BRAND_ASSET_READ_FAILED`, `BRAND_ASSET_PUBLICATION_FAILED` | 无法读取文件或将其复制到构建中。**处理方法：** 检查文件权限及磁盘空间。 |

## 页眉菜单与阅读器面板

| 代码 | 原因和处理方法 |
| --- | --- |
| `DECLARATIVE_HEADER_NAVIGATION_ITEMS_REQUIRED` | `header_navigation.enabled: true` 且没有 `items`。**处理方法：** 在 `items` 中添加链接，或关闭菜单。 |
| `DECLARATIVE_HEADER_NAVIGATION_LIMIT_EXCEEDED` | 链接数量超过八条。**处理方法：** 保留不超过八条。 |
| `DECLARATIVE_HEADER_NAVIGATION_INVALID` | 链接记录有误或 `id` 重复。**处理方法：** 检查每条链接的 `id`、`label` 和 `href`。 |
| `READER_PREFERENCES_FIELD_UNKNOWN`, `READER_PREFERENCES_FIELD_INVALID` | 未知的阅读面板设置。**处理方法：** 使用 `appearance.theme`、`appearance.font_size` 或 `appearance.content_width`。 |
| `READER_PREFERENCES_FIELD_DUPLICATE`, `READER_PREFERENCES_GROUP_DUPLICATE` | 配置或组已指定两次。**处理方法：** 删除重复项。 |
| `READER_PREFERENCES_FIELD_GROUP_MISMATCH` | 设置不属于其所在组。**处理方法：** 将其移动到 `appearance` 组。 |
| `READER_PREFERENCES_FIELD_HIDDEN_CONFLICT` | 同时在分组和 `hidden_fields` 中设置 **处理方法：** 保留在一个地方。 |
| `READER_PREFERENCES_GROUP_INVALID`, `READER_PREFERENCES_HIDDEN_FIELDS_INVALID`, `READER_PREFERENCES_VIEW_INVALID` | 组、隐藏设置列表或 `view` 记录错误。**处理方法：** 检查 `reader_preferences` 与 [网站设置](/zh-hans/reference/docara-json/#菜单-阅读与搜索) 是否一致。 |
| `READER_PREFERENCES_AUTHORED_VALUE_INVALID` | 读取器设置的默认值不在允许列表中。**处理方法：** 请选择该设置的有效值之一。 |

## 门户构建

详情请参见 [门户构建](/zh-hans/build/portal/)。

| 代码 | 原因和处理方法 |
| --- | --- |
| `PORTAL_INVALID` | `portal` — 不是对象。**处理方法：** 将 `portal` 设置为包含 `product` 和 `home_url` 的对象。 |
| `PORTAL_PRODUCT_INVALID` | `portal.product` 格式错误。**处理方法：** 使用小写拉丁字母、数字和连字符，以字母开头。 |
| `PORTAL_HOME_URL_INVALID`, `PORTAL_HOME_INVALID` | `home_url` — 不是以 `https://` 开头，或包含 `?` 和 `#`。**处理方法：** 请提供类似 `https://simai.io/ru/` 的地址。 |
| `PORTAL_HOME_LABEL_INVALID` | `home_label` 为空或长度超过80个字符。**处理方法：** 缩短标签。 |
| `PORTAL_SITE_URL_REQUIRED` | 缺少 `site_url`。**处理方法：** 请提供门户的完整网址。 |
| `PORTAL_SINGLE_LOCALE_REQUIRED` | 构建中为门户配置了多个语言。**处理方法：** 每个语言单独构建。 |
| `PORTAL_UNPREFIXED_ROUTING_REQUIRED` | `locale_routing.strategy` 不等于 `default_unprefixed`。**处理方法：** 设置 `default_unprefixed`：语言将包含在门户路径中。 |
| `PORTAL_PROFILE_MISSING`, `PORTAL_SITE_MISSING` | `docara portal-artifact` 在没有 `portal` 或没有 `docara.json` 的网站上运行。**处理方法：** 在包含 `portal` 配置的网站目录中执行该命令。 |
| `PORTAL_BUILD_MISSING`, `PORTAL_INDEX_MISSING` | 没有构建目录或目录中没有 `index.html`。**处理方法：** 首先运行 `docara build`。 |
| `PORTAL_BUILD_LINK`, `PORTAL_BUILD_UNREADABLE`, `PORTAL_PATH_TOO_LONG` | 构建输出包含符号链接、不可读文件或过长的文件名。**处理方法：** 重新构建站点，并缩短过长的路径。 |
| `PORTAL_PAGE_INVALID`, `PORTAL_FRAMEWORK_PAIR_MISSING` | 页面与 Docara 为该门户生成的页面不符。**处理方法：** 重新构建站点，并保留生成文件的原始内容。 |
| `PORTAL_OUTPUT_INVALID`, `PORTAL_RELEASE_INVALID`, `PORTAL_DOCARA_VERSION_MISSING` | 无法创建归档文件，或者 Docara 安装已损坏。**处理方法：** 检查归档输出目录，并重新安装 Docara。 |
