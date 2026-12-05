---
description: "Markdown 页面错误代码，涵盖前置元数据、内容块、组件及其参数、图片、链接和页内目录。每项均附原因及修复方法。"
---

# 页面与 Markdown 错误

这些错误属于同一页面。在错误代码后方的说明中通常会包含文件路径和行号。各个块的编写方式如页面 [Markdown](/zh-hans/authoring/markdown/) 和 [组件](/zh-hans/components/) 所示。

## 页面前置元数据（front matter）

前置元数据是页面开头两行 `---` 之间的内容。Docara 只接受 `title`、`description`、`tags`、`draft`、`noindex`、`translation_key`、`profile`、`template`、`template_omit`、`composition_recipe` 和 `sources`，每行写一个键。

| 代码 | 原因和处理方法 |
| --- | --- |
| `FRONT_MATTER_UNTERMINATED` | 块以 `---` 开始，但未闭合。**处理方法：** 添加闭合行 `---`。 |
| `FRONT_MATTER_SYNTAX_INVALID` | 这一行不符合 `key: value` 格式，例如键含有大写字母或值跨多行。**处理方法：** 每行写一对 `key: value`。 |
| `FRONT_MATTER_KEY_UNKNOWN` | 不支持该配置键。**处理方法：** 删除该键，或将对应设置移至 `<page>.page.json`。 |
| `FRONT_MATTER_KEY_DUPLICATE` | 键值重复指定。**处理方法：** 保留一个。 |
| `FRONT_MATTER_VALUE_EMPTY` | 键没有值或字符串为空。**处理方法：** 指定值或删除该键。 |
| `FRONT_MATTER_STRING_INVALID` | 该文本在双引号内不是正确的 JSON 字符串，或没有引号的文本包含 `[`、`]`、`{`、`}`。**处理方法：** 将此类文本放入双引号中：`title: "字段 [beta]"`。 |
| `FRONT_MATTER_DRAFT_INVALID` | `draft` 具有不同于 `true` 或 `false` 的值。**处理方法：** 请指定 `draft: true` 或 `draft: false`。 |
| `FRONT_MATTER_NOINDEX_INVALID` | `noindex` 的值不是 `true` 或 `false`。**处理方法：** 请指定 `noindex: true` 或 `noindex: false`。 |
| `FRONT_MATTER_TAGS_INVALID` | `tags` 未以方括号形式书写。**处理方法：** 写作 `tags: [ui, status]`。 |
| `FRONT_MATTER_TAG_INVALID` | 标签包含大写字母、空格或其他符号。**处理方法：** 使用任意字母表的小写字母、数字、`.`、`_` 和 `-`，例如 `tags: [deploy, i18n]`。 |
| `FRONT_MATTER_TAG_DUPLICATE` | 标签重复了。**处理方法：** 删除重复项。 |
| `FRONT_MATTER_TRANSLATION_KEY_INVALID` | `translation_key` 不是合法的小写标识符。**处理方法：** 使用小写拉丁字母、数字、`.`、`_` 和 `-`，例如 `start.install`。 |
| `FRONT_MATTER_PROFILE_INVALID` | 未知页面配置。**处理方法：** 请选择一个配置：`landing`，`article`，`tutorial`，`how_to`，`reference`，`explanation`。 |
| `FRONT_MATTER_TEMPLATE_INVALID` | `template` 不是模板 ID。**处理方法：** 请从 `docara.authoring.json` 中指定模板 ID：仅包含小写拉丁字母、数字、`_` 和 `-`。 |
| `FRONT_MATTER_TEMPLATE_OMIT_INVALID` | `template_omit` 未以方括号形式列出或包含无效的 id。**处理方法：** 写作 `template_omit: [classes]`，列出模板分区的 id。 |
| `FRONT_MATTER_SOURCES_INVALID` | `sources` 未以方括号列表形式书写，或包含超过 200 个路径。**处理方法：** 写作 `sources: [ui-source:src/smart/settings/index.js]`。 |
| `FRONT_MATTER_SOURCE_PATH_INVALID` | `sources` 中的某个路径是绝对路径，包含 `.`、`..`、`\` 或空段，在最后一段之外使用了 `*`/`?` 模式，或者重复出现。**处理方法：** 从其根目录开始书写路径，例如 `ui-source:src/smart/settings/*.scss`，或从网站文件夹开始写 `docs/config.json`。 |
| `FRONT_MATTER_COMPOSITION_RECIPE_INVALID` | `composition_recipe` 中的路径不是相对于 `.json` 文件的安全路径。**处理方法：** 请指定从项目根目录开始的路径，不要使用 `..` 和 `//`。 |

## 内容块通用规则

Markdown 块以 `:::name` 开始，以 `:::` 结束。

| 代码 | 原因和处理方法 |
| --- | --- |
| `MARKDOWN_BLOCK_UNCLOSED` | 该块没有结束行 `:::`。**处理方法：** 在块内容后添加 `:::`。起始行号已在消息中注明。 |
| `MARKDOWN_BLOCK_EMPTY` | 块已打开又立即关闭了。**处理方法：** 添加内容或删除该块。 |
| `MARKDOWN_BLOCK_NESTING_UNSUPPORTED` | 内部区块中包含另一个 Docara 或 Smart 块。**处理方法：** 将内部区块移至外部。内部可使用普通 Markdown。例外情况：`grid` 中的 `card` 和 `columns`。 |
| `MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED` | 块从缩进开始，例如在列表或引用中。**处理方法：** 从页面顶层开始，不加缩进地使用 `:::name` 开始行。 |
| `MARKDOWN_BLOCK_LIMIT_EXCEEDED`, `FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED` | 页面上超过 64 个区块和组件的打开条目。**处理方法：** 将页面分成多个部分。 |
| `MARKDOWN_BLOCK_INPUT_INVALID`, `MARKDOWN_INLINE_INPUT_INVALID` | 文件不是UTF-8编码。**处理方法：** 将页面保存为UTF-8。 |
| `MARKDOWN_COMPONENT_ATTRIBUTES_INVALID` | 块名称后 `{...}` 中的属性书写有误。**处理方法：** 写成 `{name=value}`；若值包含空格，请用双引号包围。 |
| `MARKDOWN_COMPONENT_ATTRIBUTE_DUPLICATE` | 属性被指定两次，包括旧名称和新名称，例如徽章的 `type` 和 `variant`。**处理方法：** 保留一个，使用新名称。 |
| `MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN` | 此内容块不支持该属性。**处理方法：** 在[组件目录](/zh-hans/components/)中找到该块的参考页，核对其属性列表。 |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | 属性值不在允许列表中。**处理方法：** 从区块描述中选取值。 |
| `MARKDOWN_PARAMETER_DEPRECATED` | 警告，而非错误：页面使用了旧参数名称或旧值，例如 `view` 而非 `layout` 或 `ratio=16x9` 而非 `ratio=16/9`。页面外观不变，构建不会停止，仅输出一条汇总信息。**处理方法：** 运行 `docara validate page <route>`：它将显示该行及新的名称。替换名称或值。完整列表请参见[“过时的参数名称”](/zh-hans/start/component-model/#已弃用的参数名称)部分。 |
| `PRESERVED_NOT_SHOWN` | 警告，而非错误：在页面中存在一个 `:::preserved` 块。其内容会保留在原始 Markdown 中，但在构建后的页面中，该块的标题和描述将不会显示。构建过程不会中断，只会输出一行最终结果。**处理方法：** 如果文本确实有意保留在该块中，则无需操作。若希望在网站上显示该文本，请将内容移出该块，或删除 `:::preserved` 及其对应的结束 `:::`。运行 `docara validate page <route>` 可显示每个块的行内容。如果块内包含其他块，请使用更长的开启行（例如 `::::preserved`）来打开该块，并用 `::::` 来关闭。 |
| `MARKDOWN_RAW_HTML_FORBIDDEN` | Markdown 中包含 HTML 标签。Docara 不会允许 HTML 内容出现在页面中。**处理方法：** 将该片段改写为 Markdown 格式，或将代码放入 [html](/zh-hans/components/code-and-data/html/) 或 [example](/zh-hans/components/blocks/example/) 块中，以独立的框架展示。 |
| `MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID`, `MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID`, `FRAMEWORK_PLACEHOLDER_CARDINALITY_INVALID` | 页面文本意外与占位标签匹配，Docara 使用该标签标记区块位置。**处理方法：** 修改区块附近的文本。如果错误反复出现，请在 Docara 仓库中提交问题。 |

## 链接和图片

| 代码 | 原因和处理方法 |
| --- | --- |
| `MARKDOWN_LINK_URL_UNSAFE`, `MARKDOWN_IMAGE_URL_UNSAFE` | 链接或图片使用了危险的协议，例如 `javascript:` 或 `data:`。**处理方法：** 请使用 `https://`、`mailto:` 或网站内部路径。 |
| `MARKDOWN_LOCAL_IMAGE_UNSAFE` | 无法找到路径为 `/assets/...` 的图片，该文件位于 `assets/` 目录之外，或通过链接访问，或格式不受支持。**处理方法：** 将文件放置在 `assets/` 目录下，与 `docara.json` 文件同级。支持的格式为 AVIF、GIF、JPEG、PNG、SVG 和 WebP。 |
| `MARKDOWN_LOCAL_IMAGE_CASE_MISMATCH` | 路径中的字母大小写与文件名不匹配，例如 `Logo.png` 和 `logo.png`。**处理方法：** 修正路径。在 Linux 服务器上此类图片将无法打开。 |
| `MARKDOWN_LOCAL_IMAGE_CONTEXT_INVALID`, `MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID` | 从 `/assets/` 目录中引用图片的文件位于内容语言目录之外。**处理方法：** 仅在 `content/<locale>/` 页面中使用此类图片。 |

## 页面内容块

| 代码 | 原因和处理方法 |
| --- | --- |
| `MARKDOWN_ALERT_CONTENT_REQUIRED` | 警报中没有文本。**处理方法：** 添加说明文本。 |
| `MARKDOWN_BANNER_CONTENT_REQUIRED` | 过时的区块 `:::banner` 为空。**处理方法：** 使用 [提醒](/zh-hans/components/blocks/alert/) 区块（无标题）替换它，并添加文本。 |
| `MARKDOWN_DETAILS_HEADING_REQUIRED` | [详情](/zh-hans/components/blocks/details/) 不以 2 到 4 级标题开头。**处理方法：** 首行添加标题，它将作为可展开区块的标签。 |
| `MARKDOWN_DETAILS_CONTENT_REQUIRED` | 详情中标题后没有文本。**处理方法：** 添加内容。 |
| `MARKDOWN_STEPS_ORDERED_LIST_REQUIRED` | [步骤](/zh-hans/components/blocks/steps/) 不包含恰好一个编号列表。**处理方法：** 保留块中一个列表 `1.`, `2.`, `3.`。 |
| `MARKDOWN_TABS_ITEMS_REQUIRED` | 在 [选项卡](/zh-hans/components/blocks/tabs/) 中少于两个选项卡。选项卡是带有文本的三级标题。**处理方法：** 添加至少两个三级标题 `###` 并填写内容。 |
| `MARKDOWN_TABS_ITEM_INVALID` | 该选项卡没有标题或内容。**处理方法：** 为每个标题 `###` 添加其下方的文本。 |
| `MARKDOWN_TABS_DEFAULT_NOT_FOUND` | 在 [选项卡](/zh-hans/components/blocks/tabs/) 组件中，参数 `default` 指定块中不存在的选项卡。消息会列出块中选项卡的名称。**处理方法：** 请指定一个选项卡的标签或其名称——标签使用小写字母，替换符号用连字符。 |
| `MARKDOWN_TREE_LIST_REQUIRED` | [树](/zh-hans/components/blocks/tree/) 不包含一个嵌套的有序列表。**处理方法：** 在块中保留一个列表 `-` 及其嵌套项。 |
| `MARKDOWN_FIGURE_IMAGE_REQUIRED` | [图](/zh-hans/components/images-and-files/figure/) 包含不止一张图片或多余的文字。**处理方法：** 保留一张图片，必要时添加一段图注。 |
| `MARKDOWN_MEDIA_CONTENT_REQUIRED` | 在 [媒体](/zh-hans/components/images-and-files/media/) 中没有图片或文本。**处理方法：** 添加一张图片及其旁边的文本。 |
| `MARKDOWN_GRID_CARD_REQUIRED` | 在 [grid](/zh-hans/components/layout/grid/) 中除了 `card` 块之外还有其他内容。**处理方法：** 将内容放入 [card](/zh-hans/components/layout/card/) 块中。 |
| `MARKDOWN_GRID_COLUMNS_MIN_CONFLICT` | 在 [网格](/zh-hans/components/layout/grid/) 组件中同时设置了 `columns` 和 `min`。**处理方法：** 保留其中一个：`columns` 表示确切的列数，`min` 表示可容纳的卡片数量。 |
| `MARKDOWN_DOWNLOAD_LINK_REQUIRED` | [下载](/zh-hans/components/images-and-files/download/) 包含多个链接。**处理方法：** 保留文件的一条链接。 |
| `MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED` | 引文未注明作者或来源。**处理方法：** 请注明作者或来源。 |
| `MARKDOWN_MATH_SOURCE_REQUIRED` | [数学](/zh-hans/components/code-and-data/math/) 为空。**处理方法：** 在 TeX 中添加公式。 |
| `MARKDOWN_DIAGRAM_SOURCE_REQUIRED` | [图示](/zh-hans/components/code-and-data/diagram/) 为空。**处理方法：** 添加图示说明。 |
| `MARKDOWN_DIAGRAM_LABEL_EMPTY` | 在 [图示](/zh-hans/components/code-and-data/diagram/) 组件中，`label` 参数为空，而该参数是屏幕阅读器的文本替代内容。**处理方法：** 在 `label` 中填写显示的图示名称，或删除该参数，此时将使用 `title` 中的名称。 |
| `MARKDOWN_DIAGRAM_SOURCE_FENCED` | [图表](/zh-hans/components/code-and-data/diagram/)块中的代码被包裹在 ```` ```mermaid ```` 围栏中。该块本身已声明图表类型；嵌套围栏会作为文本传入浏览器，使 Mermaid 报错。**处理方法：** 移除含 ```` ``` ```` 的行，块内只保留图表定义。 |
| `MARKDOWN_HTML_FENCE_REQUIRED` | [HTML](/zh-hans/components/code-and-data/html/) 包含多个 HTML 代码块。**处理方法：** 保留一个语言为 `html` 的代码块。 |
| `MARKDOWN_BACKLINKS_LIMIT_INVALID` | `limit` 在 [回链](/zh-hans/components/blocks/backlinks/) 中超出 1–50 范围。**处理方法：** 请指定 1 到 50 之间的数字。 |
| `MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID` | `fields` 在 `schema_reference` 中指 schema 中不存在的字段，或字段包含空格。**处理方法：** 用逗号分隔，不加空格列出顶层字段：`fields=reading,search` |
| `MARKDOWN_INLINE_COMPONENT_LABEL_REQUIRED` | 内联文本组件（例如 `:badge[...]` 或 `:kbd[...]`）为空。**处理方法：** 在方括号内填写文本：`:kbd[Esc]`。 |
| `MARKDOWN_ATLAS_FILTER_INVALID` | Atlas 过滤器包含不允许的符号。**处理方法：** 用逗号分隔标识符：小写拉丁字母、数字、`.`、`_`、`-`。 |

## 从文件加载代码

| 代码 | 原因和处理方法 |
| --- | --- |
| `MARKDOWN_CODE_SOURCE_REQUIRED` | [文件代码块](/zh-hans/components/code-and-data/code-from-file/)缺少 `src`。**处理方法：** 用 `src` 指定文件路径。 |
| `MARKDOWN_CODE_SOURCE_UNSAFE` | 路径在 `src` 中是绝对路径，会超出项目范围或指向符号链接，或者文件不存在。**处理方法：** 请提供相对于页面的现有文件路径。 |
| `MARKDOWN_CODE_SOURCE_INVALID` | 文件大于1 MiB 或不是UTF-8编码。**处理方法：** 取一个更小的文件或通过 `lines` 提取片段。 |
| `MARKDOWN_CODE_LINES_INVALID` | `lines` 未写成 `N` 或 `N-M` 的形式。**处理方法：** 写成 `lines=5` 或 `lines=5-12`。 |
| `MARKDOWN_CODE_LANGUAGE_INVALID` | 语法高亮语言包含非法符号。**处理方法：** 请使用小写字母指定语言，例如 `php` 或 `json`。 |
| `MARKDOWN_CODE_RANGE_INVALID` | 在 `highlight` 或 `focus` 中，[代码块](/zh-hans/components/code-and-data/code/) 的行号超过代码块中的行数，范围顺序颠倒或不为数字；或者 `start_after` 和 `end_before` 未保留任何行。**处理方法：** 用逗号分隔行号，从代码块的第一行开始计数：`highlight="1,4-6"`。 |
| `MARKDOWN_CODE_REGION_UNKNOWN` | 未找到 `region` 指定的区域，区域没有以 `#endregion` 结束，或者文件中没有任何一行包含 `start_after` 或 `end_before` 的文本。**处理方法：** 在文件中用 `// #region name` 和 `// #endregion name` 标记区域，或更正区域名和标记文本。 |
| `MARKDOWN_CODE_OPTIONS_CONFLICT` | 文件片段以两种方式同时选择：`lines` 与 `region` 或 `start_after` 和 `end_before`。**处理方法：** 保留其中一种方式。 |

## 组件参考

| 代码 | 原因和处理方法 |
| --- | --- |
| `MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID` | [组件参考](/zh-hans/components/code-and-data/component-reference/)的 `component` 值为空或不是有效标签。标签只能使用小写拉丁字母和数字，且必须包含至少一个连字符。**处理方法：** 指定一个标签，例如 `component=sf-view-table`。 |
| `MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID` | `sections` 指的是未知部分、重复部分或包含空格的部分。**处理方法：** 用逗号分隔，不加空格，列出 `overview`、`attributes`、`events`、`methods`、`css`、`accessibility` 中的各个部分。 |
| `COMPONENT_REFERENCE_MANIFEST_MISSING` | 不存在标签 `component` 中的文件 `components/<folder>/smart.manifest.json`。文件夹名称为不带前缀 `sf-` 的标签。**处理方法：** 将组件清单复制到该文件夹，或更正标签。 |
| `COMPONENT_REFERENCE_MANIFEST_INVALID` | `smart.manifest.json` 或 `component.json` — 不是 JSON 对象，大小超过 4 MB，是符号链接，描述了另一个标签（`custom_element`）或字段 `inputs`、`events`、`methods`、`accessibility`、`css-variables` 不是对象。**处理方法：** 从未经修改的组件版本中获取清单，并确认 `custom_element` 与 `component` 一致。 |
| `COMPONENT_REFERENCE_DICTIONARY_INVALID` | 语言目录中的 `component-reference.json` 文件不是 JSON 文件，缺少 `"schema": "docara.component_reference.v1"` 和 `strings` 字段，包含其他键或翻译为空。**处理方法：** 保留 `schema`、`strings` 及必要时的 `$comment`；每条条目必须有非空翻译。 |
| `COMPONENT_REFERENCE_TRANSLATION_MISSING` | 词汇中没有 manifest 行的翻译，该行由区块显示——通常在更新 manifest 后。消息会列出词汇和最初出现的这些行。**处理方法：** 在 `strings` 中添加这些行，与 manifest 中完全一致，并附上翻译；对于 CSS 变量，键为 `css:<name>`。 |
| `COMPONENT_REFERENCE_TRANSLATION_STALE` | 在词典中存在一条字符串，没有任何 `:::component_reference` 块会显示它：manifest 的文本已更改，或组件已被从页面移除。仅在完整构建时进行检查。**处理方法：** 删除该字符串或使用新的 manifest 文本替换键值。 |

## 嵌入与预览

| 代码 | 原因和处理方法 |
| --- | --- |
| `MARKDOWN_EMBED_LINK_REQUIRED` | [嵌入](/zh-hans/components/images-and-files/embed/) 包含多个链接。**处理方法：** 保留一个指向嵌入内容的链接。 |
| `MARKDOWN_EMBED_LABEL_REQUIRED` | 嵌入链接中没有文本。**处理方法：** 输入链接文本：在加载前将可见。 |
| `MARKDOWN_EMBED_URL_UNSAFE` | 嵌入链接使用了危险的协议。**处理方法：** 使用地址 `https://`。 |
| `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` | 地址不适用于所选服务提供商或同意模式。**处理方法：** 使用 `provider` 中指定的服务的地址。地址列表请参见 [embed](/zh-hans/components/images-and-files/embed/) 页面。 |
| `MARKDOWN_EMBED_ID_INVALID` | embed 中的 `id` 包含了不合法的字符。**处理方法：** 使用小写拉丁字母、数字和连字符。 |
| `MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED` | 页面预览包含多个链接。**处理方法：** 保留一个链接。 |
| `MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED` | 预览中框架没有标题。**处理方法：** 添加标题：屏幕访问程序会读取它。 |
| `MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE` | 链接指向另一个网站或未从根路径开始。**处理方法：** 请提供该网站的路径，路径应以 `/` 开头。 |

## 代码示例

| 代码 | 原因和处理方法 |
| --- | --- |
| `MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED` | 在 [示例](/zh-hans/components/blocks/example/) 中没有代码块。**处理方法：** 添加 Markdown 或 HTML、CSS 和 JavaScript 的代码块。 |
| `MARKDOWN_EXAMPLE_SOURCE_ONLY` | 示例的代码块之外还有正文。**处理方法：** 将说明文字移到整个示例块之外。 |
| `MARKDOWN_EXAMPLE_HTML_REQUIRED` | 有 CSS 或 JavaScript，但没有 HTML。**处理方法：** 添加 `html` 代码块。 |
| `MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID` | 示例包含 Markdown 混合 HTML、CSS 或 JavaScript。**处理方法：** 创建两个独立示例。 |
| `MARKDOWN_EXAMPLE_SOURCE_DUPLICATE` | 示例中有两个相同语言的代码块。**处理方法：** 将它们合并为一个代码块。 |
| `MARKDOWN_EXAMPLE_LABEL_INVALID` | 示例签名为空。**处理方法：** 输入签名或删除该属性。 |
| `MARKDOWN_EXAMPLE_PREVIEW_INVALID` | `preview` 不等于 `auto`、`inline` 或 `sandbox`。**处理方法：** 请选择这三个值中的一个。 |
| `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` | 指定 `preview=inline`，但示例会执行脚本或样式，或更改其主题（`theme_switch=true`），或专为工作台设计（`viewport=desktop`），而后者需要独立的框架。**处理方法：** 移除 `preview=inline` 或指定 `preview=sandbox`。 |
| `MARKDOWN_EXAMPLE_ID_INVALID` | `id` 示例来自 `examples/` 目录的记录有误。**处理方法：** 请使用小写字母并通过 `/` 指定路径，位于 `examples/` 内部。 |
| `MARKDOWN_EXAMPLE_ID_BODY_CONFLICT` | 在示例中，块内同时存在 `id` 和代码。**处理方法：** 仅保留一项。 |
| `MARKDOWN_EXAMPLE_SRC_UNSAFE` | `src` 示例页面的地址指向另一个网站或路径错误。**处理方法：** 请提供该网站根路径，例如 `/ru/demo/`。 |
| `MARKDOWN_EXAMPLE_SRC_CONFLICT` | 整页示例的 `src` 与其他选项同时使用了：`id`、`preview`、日志选项（`log`、`log_console`、`log_open`）、`theme_switch` 或 `viewport`。**处理方法：** 只保留 `src`。 |
| `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` | 示例设置了 `scroll=true`，但没有 `height`：框架没有可供示例页面滚动的高度。**处理方法：**以像素为单位指定 `height`，例如 `height=480`，或删除 `scroll=true`。 |
| `MARKDOWN_EXAMPLE_LOG_REQUIRED` | 示例中存在 `log_open` 或 `log_console=false`，但日志未启用。**处理方法：** 在 `log` 中指定事件或启用 `log_console=true`；否则删除该参数。 |
| `MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID` | 整个页面示例中没有标签页，标签页为空或重复，或在第一个 `###` 之前有文本。**处理方法：** 从 `### 文件名` 开始区块，并在每个标题后放置一个 `:::code` 区块。 |
| `MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED` | 按 `id` 的示例在项目构建之外使用。**处理方法：** 使用命令 `docara build` 在网站目录中执行构建页面。 |
| `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` | 页面上的两个示例获得了相同的标识符。**处理方法：** 为示例提供不同的 `id` 或签名。 |
| `MARKDOWN_EXAMPLE_INLINE_ID_CHECK_FAILED` | 无法解析该页面以检查示例。**处理方法：** 修复与构建报告提示的示例相邻的标记错误。 |

## 着陆页内容块

### Hero

| 代码 | 原因和处理方法 |
| --- | --- |
| `MARKDOWN_HERO_H1_REQUIRED` | [英雄](/zh-hans/components/layout/hero/) 不以一级标题开头。**处理方法：** 首行添加 `# 标题`。 |
| `MARKDOWN_HERO_DESCRIPTION_REQUIRED` | 缺少一段或两段描述。**处理方法：** 在标题后添加一段到两段描述。 |
| `MARKDOWN_HERO_STRUCTURE_INVALID` | 在 hero 中除了标题、段落、链接按钮和图片之外，还有其他内容。**处理方法：** 删除列表、表格和其他区块。 |
| `MARKDOWN_HERO_LINK_REQUIRED` | 按钮上没有文字。**处理方法：** 输入链接文字。 |
| `MARKDOWN_HERO_LINK_UNSAFE`, `MARKDOWN_HERO_IMAGE_UNSAFE` | 链接或图片使用了危险的协议。**处理方法：** 使用 `https://` 或网站路径。 |
| `MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID` | 一张图片以上。**处理方法：** 保留一张。 |
| `MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED` | `media=side` 或 `media=background` 但没有图片。**处理方法：** 添加一张图片。 |
| `MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN` | `media=none`，但 hero 中有图片。**处理方法：** 删除图片或指定 `media=side`。 |
| `MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE` | `media=side` 无 `layout=split`。**处理方法：** 添加 `layout=split`。 |
| `MARKDOWN_HERO_SIDE_ALT_REQUIRED` | 侧边图片的alt属性为空。**处理方法：** 在 `![说明](...)` 中添加图片描述。 |
| `MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN` | 背景图片有alt属性。背景本身没有意义，屏幕阅读器不应读取它。**处理方法：** 将alt属性留空：`![](...)`。 |
| `MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED` | 背景设置中未指定 `media=background`。**处理方法：** 添加 `media=background` 或删除背景设置。 |
| `MARKDOWN_HERO_SIDE_IMAGE_UNSAFE`, `MARKDOWN_HERO_BACKGROUND_UNSAFE` | 图片未在 `assets/` 目录中找到或格式不被支持。**处理方法：** 将文件放入 `assets/` 并指定路径 `/assets/...`。 |
| `MARKDOWN_HERO_SIDE_IMAGE_CASE_MISMATCH`, `MARKDOWN_HERO_BACKGROUND_CASE_MISMATCH` | 路径中的字母大小写与文件名不匹配。**处理方法：** 修正路径。 |
| `MARKDOWN_HERO_SIDE_IMAGE_CONTEXT_INVALID`, `MARKDOWN_HERO_BACKGROUND_CONTEXT_INVALID` | 从 `/assets/` 中的图片在 `content/<locale>/` 之外的文件中使用。**处理方法：** 在语言目录页面中使用 hero。 |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` — 不是目录中的效果名称，也不是地址 `https://.../effect.json`。**处理方法：** 请指定效果名称，例如 `aurora-curtain`。 |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`、`effect_settings` 或 `effect_data` 指定时缺少 `effect`。**处理方法：** 添加 `effect` 或移除这些属性。 |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` 不是 JSON 对象。**处理方法：** 将设置写为 `{"speed": 0.5}`。 |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | 网站目录中缺少 `effect_data` 文件。**处理方法：** 检查路径：它从 `docara.json` 所在的目录开始计算。 |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | `effect_data` 文件无法读取为 JSON 或大小超过 1 MiB。**处理方法：** 修正 JSON 或减小文件大小。 |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` — 绝对路径，包含 `..` 的路径，链接，文件不是 `.json`，或地址中的效果名称不匹配 `id`。**处理方法：** 将 `.json` 文件放入网站文件夹，并指定相对于该文件夹的路径。 |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | 同时背景音效和背景图片。**处理方法：** 仅保留一项。 |

依赖于 `docara.json` 的背景效果代码在 [背景效果](/zh-hans/reference/errors/site/#背景效果) 部分中有说明。

### Features, logos, CTA, showcase, promo, columns, surface

| 代码 | 原因和处理方法 |
| --- | --- |
| `MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED` | 在 features 中没有一个平级的带标记列表。**处理方法：** 保留一个列表 `-`，不包含嵌套项。 |
| `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` | 点数少于两个或超过六个。**处理方法：** 保留两个到六个。 |
| `MARKDOWN_FEATURES_ITEM_CONTENT_INVALID` | 在段落中包含多个段落或不支持的元素。**处理方法：** 每段段落中只保留一段文本。 |
| `MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED` | 无可见文本的项目。**处理方法：** 添加文本。 |
| `MARKDOWN_FEATURES_IMAGE_UNSAFE` | 该选项中的图片使用了危险的链接方案。**处理方法：** 使用 `https://` 或网站路径。 |
| `MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED` | [logos](/zh-hans/components/images-and-files/logos/) 未使用单个扁平列表。**处理方法：** 只保留一个以 `-` 编写的列表。 |
| `MARKDOWN_LOGOS_ITEM_COUNT_INVALID` | 标志数量少于两个或超过十二个。**处理方法：** 保留两个到十二个。 |
| `MARKDOWN_LOGOS_ITEM_CONTENT_INVALID` | 该部分不能有多个段落。**处理方法：** 保留该部分的一张图片或包含图片的链接。 |
| `MARKDOWN_CTA_LINK_REQUIRED` | 在 CTA 中不应有不止一个带有文本的链接。**处理方法：** 保留一个链接按钮。 |
| `MARKDOWN_CTA_LINK_UNSAFE` | 链接使用了危险的方案。**处理方法：** 使用 `https://` 或网站路径。 |
| `MARKDOWN_SHOWCASE_HEADING_REQUIRED`, `MARKDOWN_PROMO_HEADING_REQUIRED` | 块没有以正确的级别标题开头。**处理方法：** 首行添加标题。 |
| `MARKDOWN_SHOWCASE_STRUCTURE_INVALID`, `MARKDOWN_PROMO_STRUCTURE_INVALID` | 区块中除了段落、链接和末尾的一张图片外，还有其他内容。**处理方法：** 删除多余内容；将图片放在最后。 |
| `MARKDOWN_SHOWCASE_DESCRIPTION_REQUIRED`, `MARKDOWN_PROMO_DESCRIPTION_REQUIRED` | 没有描述段落。**处理方法：** 在标题后添加一段描述。 |
| `MARKDOWN_SHOWCASE_IMAGE_REQUIRED`, `MARKDOWN_PROMO_IMAGE_REQUIRED` | 没有图片。**处理方法：** 在区块末尾添加图片。 |
| `MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED` | 图片的alt属性为空。**处理方法：** 描述图片。 |
| `MARKDOWN_SHOWCASE_IMAGE_UNSAFE`, `MARKDOWN_PROMO_IMAGE_UNSAFE`, `MARKDOWN_SHOWCASE_LINK_UNSAFE`, `MARKDOWN_PROMO_LINK_UNSAFE` | 图片或链接使用了危险的协议。**处理方法：** 使用 `https://` 或网站路径。 |
| `MARKDOWN_SHOWCASE_LINK_REQUIRED`, `MARKDOWN_PROMO_LINK_REQUIRED` | 链接没有文本。**处理方法：** 输入链接文本。 |
| `MARKDOWN_COLUMNS_REGION_COUNT_INVALID` | 列数少于两列或超过四列。**处理方法：** 将内容分为 2–4 部分。 |
| `MARKDOWN_COLUMNS_SEPARATOR_INVALID` | 列之间没有用 `---` 分隔，并且前后没有空行。**处理方法：** 在列之间单独添加一行 `---`，并用前后空行包围。 |
| `MARKDOWN_COLUMNS_REGION_EMPTY` | 一列为空。**处理方法：** 在该列中添加文本，或减少列的数量。 |
| `MARKDOWN_COLUMNS_RATIO_MISMATCH` | 在 `ratio` 的比例中，份额多于或少于列数：`ratio=2/1/1` 表示两列。**处理方法：** 每列指定一个份额，例如 `ratio=2/1`，或删除该参数。 |
| `MARKDOWN_CONTAINER_WIDTH_REQUIRED` | 该 [容器](/zh-hans/components/layout/columns/#区块宽度) 组件没有 `width`。**处理方法：** 指定列的比例，例如 `width=1/2`，或 `width=full`。 |
| `MARKDOWN_CONTAINER_ALIGN_INVALID` | 宽为 `1/4` 或 `3/4` 的 `container` 块无法居中显示：它无法将十二列等分。**处理方法：** 使用 `1/3`、`1/2` 或 `2/3`，或将其放置在行的开头或结尾 (`align=start`, `align=end`)。 |
| `MARKDOWN_CONTAINER_CONTENT_REQUIRED` | `container` 区域中没有可见内容。**处理方法：** 在其中添加文本或组件，或删除空的区块。 |
| `MARKDOWN_SURFACE_CONTENT_REQUIRED` | [表面](/zh-hans/components/layout/surface/) 为空。**处理方法：** 添加内容。 |
| `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` | 背景图片未指定 `background_image`。**处理方法：** 添加 `background_image` 或移除位置设置。 |
| `MARKDOWN_SURFACE_OVERLAY_REQUIRED` | `overlay_strength` 在 `overlay=none` 时指定。**处理方法：** 请指定 `overlay=light` 或 `overlay=dark`。 |
| `MARKDOWN_SURFACE_BACKGROUND_UNSAFE`, `MARKDOWN_SURFACE_BACKGROUND_CASE_MISMATCH`, `MARKDOWN_SURFACE_BACKGROUND_CONTEXT_INVALID` | 未在 `assets/` 中找到背景图片，路径大小写不匹配，或页面位于 `content/<locale>/` 之外。**处理方法：** 将文件放入 `assets/` 并指定完整路径 `/assets/...`。 |

## 行内组件：图标、徽标、链接按钮和按键

行内组件写在段落中：`:icon[name]{...}`、`:badge[文本]{...}`、`:button[文本]{...}`、`:kbd[按键]`。有关参数，请参阅[图标](/zh-hans/components/inline/icon/)、[徽标](/zh-hans/components/inline/badge/)、[链接按钮](/zh-hans/components/inline/button/)和[按键](/zh-hans/components/inline/kbd/)。

| 代码 | 原因和处理方法 |
| --- | --- |
| `CONTENT_COMPONENT_ICON_UNKNOWN` | 该标识符在Docara附带的Material Symbols集合中不存在，通常是因为拼写错误：`:icon[setings]` 应为 `:icon[settings]`。**处理方法：** 在[所有图标名称列表](/zh-hans/components/inline/icon/#全部图标名称)中查找正确名称并进行修正。 |
| `CONTENT_COMPONENT_SLOT_INVALID` | 图标名称包含大写字母、空格或其他符号，例如 `:icon[Search]`。**处理方法：** 使用小写拉丁字母、数字和 `_`，例如 `check_circle`。 |
| `CONTENT_COMPONENT_PROP_UNKNOWN` | 该组件没有此参数，例如 `:kbd[Esc]{size=1}`。**处理方法：** 删除该参数或根据组件页面更正其名称。 |
| `CONTENT_COMPONENT_PROP_INVALID` | 参数值不在允许列表中，例如 `:icon[search]{weight=bold}`，或按钮没有安全的 `href`。 **处理方法：** 从组件页面获取值。 |
| `CONTENT_COMPONENT_PROP_COMBINATION_INVALID` | 各个参数单独有效，但组合后失效，例如 `:icon[search]{variant=main}` 无容器包裹。**处理方法：** 添加 `container=square` 或 `container=circle`，或移除 `variant`。 |
| `CONTENT_COMPONENT_ICON_CATALOG_INVALID` | Docara 安装包中的图标文件已损坏或不一致。**处理方法：** 通过 Composer 重新安装 Docara。如果错误持续出现，请在 Docara 仓库中提交问题。 |

## 组件及其参数

SIMAI Framework组件通过带有参数的 JSON 块调用。每个组件的参数列表位于其组件目录页面中：[组件目录](/zh-hans/components/)。

| 代码 | 原因和处理方法 |
| --- | --- |
| `FRAMEWORK_COMPONENT_UNSUPPORTED` | 该版本的Docara目录中没有此组件。**处理方法：** 从目录中获取该组件。不要将其替换为相似的HTML元素。 |
| `FRAMEWORK_COMPONENT_ID_INVALID` | 组件名称填写有误。**处理方法：** 从组件页面复制名称。 |
| `FRAMEWORK_DIRECTIVE_UNCLOSED` | 组件块未闭合。**处理方法：** 添加闭合行。 |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | 组件参数不是有效的 JSON。**处理方法：** 检查引号和逗号。 |
| `FRAMEWORK_DIRECTIVE_PROPS_INVALID` | 参数未以 `{...}` 对象形式提供。**处理方法：** 将参数包裹在大括号中。 |
| `FRAMEWORK_DIRECTIVE_NESTING_UNSUPPORTED` | 组件嵌套在另一个组件或区块中。**处理方法：** 将其提升到页面顶层。 |
| `FRAMEWORK_DIRECTIVE_INDENTATION_UNSUPPORTED` | 组件块从缩进开始。**处理方法：** 删除缩进。 |
| `FRAMEWORK_DIRECTIVE_MARKDOWN_INVALID` | 页面编码不是UTF-8。**处理方法：** 将文件保存为UTF-8。 |
| `FRAMEWORK_PROP_UNKNOWN` | 该组件没有此参数。消息中指定了 `component:parameter`。**处理方法：** 删除该参数或更正其名称。 |
| `FRAMEWORK_PROP_REQUIRED` | 未指定必需参数。**处理方法：** 添加它。 |
| `FRAMEWORK_PROP_MANAGED` | 该参数定义了 Docara 本身，例如标识符。**处理方法：** 从调用中移除它。 |
| `FRAMEWORK_PROP_TYPE_INVALID` | 类型错误，例如将字符串当作数字。**处理方法：** 更正类型。消息中指定了预期的类型。 |
| `FRAMEWORK_PROP_ENUM_INVALID` | 列表中没有该值。**处理方法：** 从组件页面获取值。 |
| `FRAMEWORK_PROP_MINIMUM_INVALID`, `FRAMEWORK_PROP_MAXIMUM_INVALID` | 数值小于最小值或大于最大值。**处理方法：** 请在允许的范围内指定数值。 |
| `FRAMEWORK_PROP_MIN_LENGTH_INVALID`, `FRAMEWORK_PROP_MAX_LENGTH_INVALID` | 文本过短或过长。**处理方法：** 缩短或扩展文本。 |
| `FRAMEWORK_PROP_PATTERN_INVALID` | 该行不符合参数格式。**处理方法：** 检查组件页面的格式。 |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | 参数值在 `simai-framework.lock.json` 中被禁止：静态站点不支持该参数，例如 `"closable": true` 或 `ui.alert` 中的 `"type": "success"`。错误消息中指明了 `component:parameter`。**处理方法：** 选择其他值；禁用列表请参见页面 [SIMAI Framework 的 ui.* 组件](/zh-hans/components/simai-framework/smart-ui/)。 |
| `SMART_PROPS_INVALID` | Smart组件的参数检查未通过。消息中包含字段路径。**处理方法：** 检查Smart组件的参数与说明是否一致。 |
| `TYPED_COMPONENT_UNSUPPORTED` | 该模块在Docara中不存在。**处理方法：** 请检查模块名称在[组件目录](/zh-hans/components/)中的设置。 |

## 页面结构

输出前，Docara 会将页面解析为内容块，并检查每个打开的块是否已闭合以及是否位于允许的位置。

| 代码 | 原因和处理方法 |
| --- | --- |
| `DOCUMENT_TYPED_DIRECTIVE_UNCLOSED`, `DOCUMENT_COMPONENT_BLOCK_UNCLOSED`, `DOCUMENT_SMART_UNCLOSED` | 该块没有结束行。**处理方法：** 添加一行 `:::`，冒号数量与开头行相同。 |
| `DOCUMENT_TYPED_DIRECTIVE_NESTED_FORBIDDEN`, `DOCUMENT_COMPONENT_BLOCK_NESTED_FORBIDDEN`, `DOCUMENT_SMART_NESTED_FORBIDDEN` | 在不支持嵌套块的区块内，嵌套了另一个区块。**处理方法：** 将内部区块移出到外部。其他区块仅支持 [表面](/zh-hans/components/layout/surface/)、[网格](/zh-hans/components/layout/grid/) 和 [卡片](/zh-hans/components/layout/card/)；具体信息请参考各区块的页面说明。 |
| `DOCUMENT_COMPONENT_ALIAS_UNKNOWN` | 在 `:::` 之后出现了项目中组件或模块列表中不存在的名称。**处理方法：** 请检查 [组件目录](/zh-hans/components/)。 |
| `DOCUMENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `DOCUMENT_COMPONENT_SLOT_REQUIRED` | 空白区块，但需要可见内容。**处理方法：** 在区块内添加文本，或删除该区块。 |
| `DOCUMENT_COMPONENT_BLOCK_CHILD_INVALID`, `DOCUMENT_IR_EXAMPLE_COMPONENT_BOUNDARY_INVALID` | 代码块从内部块开始，到外部结束——或相反。**处理方法：** 在 `:::` 行之前关闭代码块。如果代码块内部包含 `:::`，请用更长的边界包围它：四个反引号或 `~~~`。 |
| `DOCUMENT_IR_CODE_BLOCK_UNCLOSED` | 代码块没有闭合。**处理方法：** 在开头使用相同引号添加闭合行。 |
| `DOCUMENT_IR_CODE_BLOCK_OPENING_INVALID` | 第一条代码块的开头写错了：边界长度少于三个字符，或同时混用了 `` ` `` 和 `~`。**处理方法：** 以三个反引号或三个波浪号开头，然后跟上语言。 |
| `DOCUMENT_IR_EXAMPLE_UNCLOSED` | 在 [示例](/zh-hans/components/blocks/example/) 中缺少闭合行 `:::`。**处理方法：** 在示例代码的最后一个代码块后添加它。 |
| `DOCUMENT_HTML_COMMENT_UNCLOSED` | 注释 `<!--` 未闭合。**处理方法：** 添加 `-->`。 |
| `DOCUMENT_DIRECTIVE_LIMIT_EXCEEDED` | 页面上超过128个区块。**处理方法：** 将页面分成多个部分。 |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MIN` | 空白或网格为空。**处理方法：** 添加内容或删除该区块。 |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MAX` | 嵌套元素数量超过区块容量，例如条带中超过64张卡片。**处理方法：** 将内容分成多个区块。 |
| `DOCUMENT_CONTAINER_CHILD_FORBIDDEN`, `DOCUMENT_CONTAINER_SMART_CHILD_FORBIDDEN` | 内部块中嵌套了它无法容纳的内容：例如，条带嵌套条带，或未声明为可嵌套的项目组件。**处理方法：** 将嵌套的块移出到外部。哪些内容可以嵌套，请参见块页面说明。 |
| `DOCUMENT_CONTAINER_DEPTH_EXCEEDED` | 块嵌套过深。**处理方法：** 减少嵌套层级：“条带 → 网格 → 卡片” 为最深允许的层级链。 |
| `DOCUMENT_SMART_PROPS_JSON_INVALID` | 组件项目参数 — JSON格式不正确。**处理方法：** 检查引号和逗号。 |
| `DOCUMENT_SMART_PROPS_INVALID` | 组件参数未以 `{…}` 对象形式书写。**处理方法：** 将参数用大括号包裹起来。 |
| `DOCUMENT_IR_INPUT_INVALID` | 无法读取页面内容为UTF-8文本。**处理方法：** 将文件保存为UTF-8。 |

## 项目组件

项目组件位于 `smart/` 目录中，通过 `:::project.name` 块调用，并使用 JSON 传入参数。创建方法见 [Smart 组件](/zh-hans/development/smart-components/)。

| 代码 | 原因和处理方法 |
| --- | --- |
| `PROJECT_SMART_ROOT_UNSAFE` | 在 `docara.json` 中声明了命名空间 `smart`，但不存在 `smart/` 文件夹或该路径仅为链接。**处理方法：** 在项目根目录下创建一个普通的 `smart/` 文件夹。 |
| `PROJECT_SMART_TREE_UNSAFE` | 在 `smart/` 文件夹中存在符号链接或非文件。**处理方法：** 将链接替换为实际文件。 |
| `PROJECT_SMART_CONFIGURATION_INVALID` | `smart` 分区在 `docara.json` 中配置错误。**处理方法：** 写为 `{"smart": {"namespace": "project"}}`。 |
| `PORTABLE_SMART_PROPS_INVALID`, `PORTABLE_SMART_PROP_POLICY_FORBIDDEN` | 组件参数检查未通过或无法从 Markdown 中设置。消息中包含组件和参数的名称。**处理方法：** 检查参数并参考 `docara inspect smart <name> --json`。 |
| `PORTABLE_SMART_VIEW_UNKNOWN`, `PORTABLE_SMART_PRESET_UNKNOWN` | 该组件没有此类视图（`view`）或预设（`preset`）。**处理方法：** 从 `docara inspect smart <name> --json` 中获取名称，或移除该参数。 |
| `PORTABLE_SMART_REQUIRED_SLOT_MISSING` | 必填槽位未填写，例如下拉列表的选项。**处理方法：** 在该槽位中添加子元素。 |
| `PORTABLE_SMART_CHILD_SLOT_FORBIDDEN`, `PORTABLE_SMART_CHILD_COUNT_INVALID`, `PORTABLE_SMART_CHILD_INVALID`, `PORTABLE_SMART_CHILDREN_INVALID`, `PORTABLE_SMART_CHILDREN_COLLISION`, `PORTABLE_SMART_SLOTS_INVALID` | 组件的子元素配置错误：插入到错误的槽位、超出最大允许范围、类型不匹配，或在调用和渲染中重复出现。**处理方法：** 检查槽位和子元素配置，使用 `docara inspect smart <name> --json`。 |
| `PORTABLE_SMART_PARENT_FORBIDDEN` | 组件嵌套在另一个不接受它的组件内。**处理方法：** 将其移出或选择一个允许的父组件。 |
| `PORTABLE_SMART_COMPOSITION_DEPTH_EXCEEDED` | 组件嵌套过深。**处理方法：** 减少嵌套层级。 |
| `PORTABLE_SMART_ARTIFACT_INVALID`, `PORTABLE_SMART_ARTIFACT_UNSAFE`, `PORTABLE_SMART_CONTRACT_INVALID`, `PORTABLE_SMART_PROVIDER_MISMATCH`, `PORTABLE_SMART_LEGACY_ADAPTER_INVALID` | `smart/<name>/` 中的组件文件已损坏、与 `manifest.json` 的描述不符，或放错了位置。**处理方法：** 运行 `docara validate smart <name>` 并修复指出的文件。对于新组件，请先运行 `docara scaffold smart <name> --dry-run`。 |

## examples 目录中的共用示例

共用示例位于 `examples/<path>/`，通过 `:::example {id="<path>"}` 调用。详见[交互示例](/zh-hans/components/blocks/example/#项目共享示例)。

| 代码 | 原因和处理方法 |
| --- | --- |
| `PROJECT_EXAMPLES_ROOT_MISSING` | 项目根目录中没有 `examples/` 文件夹。**处理方法：** 在 `docara.json` 文件旁边创建该文件夹。 |
| `PROJECT_EXAMPLE_NOT_FOUND` | 没有此类 `id` 的示例文件夹。**处理方法：** 检查路径：`id="utilities/animation-duration"` 将查找 `examples/utilities/animation-duration/`。 |
| `PROJECT_EXAMPLE_CASE_COLLISION` | `id` 中的字母大小写与文件夹名称不匹配，或文件夹中存在仅大小写不同的两个文件。**处理方法：** 使用小写字母书写路径，并重命名重复文件。 |
| `PROJECT_EXAMPLE_PATH_ESCAPE`, `PROJECT_EXAMPLE_PATH_INVALID` | 示例路径位于 `examples/` 之外，或无法读取文件夹。**处理方法：** 将示例放入 `examples/` 内的普通文件夹中，不要包含链接。 |
| `PROJECT_EXAMPLE_FILE_FORBIDDEN` | 除基础文件外，只允许存放 `assets/` 目录和 HTML、CSS、JS 的语言版本。文件名应使用 `docara.json` 的 `locales` 中声明的语言代码。请将其他文件移入 `assets/`。 |
| `PROJECT_EXAMPLE_BASE_SOURCE_MISSING` | 存在 `index.zh-Hans.html` 等语言文件，但缺少基础文件。请添加 `index.html`，供没有专用 HTML 文件的语言使用。 |
| `PROJECT_EXAMPLE_SOURCE_INVALID` | `index.html`、`index.css` 或 `index.js` 大于 1 MiB，不是 UTF-8 编码，或为符号链接或硬链接。**处理方法：** 将文件保存为 UTF-8 并压缩其大小。 |
| `PROJECT_EXAMPLE_ASSET_ROOT_INVALID` | 示例文件夹中的 `assets` 文件夹——不是普通文件夹。**处理方法：** 用文件夹替换它。 |
| `PROJECT_EXAMPLE_ASSET_INVALID` | `assets/` 目录中的文件——链接文件，大小超过 10 MiB 或非 UTF-8 文本文件。**处理方法：** 用普通文件替换并减小其大小。 |
| `PROJECT_EXAMPLE_ASSET_TYPE_FORBIDDEN` | `assets/` 中的文件类型不被支持。**处理方法：** 使用 AVIF、CSS、GIF、ICO、JPEG、JS、JSON、MP3、MP4、OTF、PDF、PNG、SVG、TTF、TXT、WAV、WebM、webmanifest、WebP、WOFF 或 WOFF2。 |
| `PROJECT_EXAMPLE_ASSET_TOTAL_LIMIT` | 同一示例的 `assets/` 文件夹总大小超过 50 MiB。**处理方法：** 减小或删除大文件。 |

## 页面检查

这些发现由 `docara validate page <route>` 和 `docara inspect page` 在构建前显示 —— 模板。

| 代码 | 原因和处理方法 |
| --- | --- |
| `PAGE_LINK_TARGET_MISSING` | 链接指向了一个不存在的页面。**处理方法：** 修正链接地址。 |
| `PAGE_ASSET_MISSING` | 图片指向了一个不存在的文件。**处理方法：** 将文件放入 `assets/` 或修正路径。 |

## 页内目录与搜索

| 代码 | 原因和处理方法 |
| --- | --- |
| `DOCUMENT_OUTLINE_DEPTH_INVALID` | `reading.toc_depth` 超出 2–6 范围。**处理方法：** 请指定 2 到 6 之间的数字。 |
| `DOCUMENT_OUTLINE_HEADING_TEXT_REQUIRED` | 标题无文本，例如一张图片无alt属性。**处理方法：** 添加文本或图片的alt属性。 |
| `DOCUMENT_OUTLINE_INVALID_UTF8`, `SEARCH_TEXT_INVALID_UTF8` | 该页面包含非UTF-8编码的字节。**处理方法：** 将文件保存为UTF-8编码。 |
