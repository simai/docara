---
description: "Docara 错误代码及其原因与解决方法。如何阅读错误消息，配置通用错误代码及各分区的错误代码链接。"
tags: [错误, 诊断, 故障排查]
---

# 错误代码

当构建或命令停止时，Docara 会打印出方括号内的代码以及一段英文说明：

```text
[FRONT_MATTER_KEY_UNKNOWN] Supported keys: title, description, ... Source [content/zh-Hans/start.md], line [3], column [1].
```

代码在不同版本间不会改变，且与语言无关，因此便于查找。代码后的说明会指出需要修改的文件、行或字段。带有 `--json` 的命令会在诊断列表的 `code` 字段中返回相同的代码。

请修改 Markdown、`docara.json`、`section.json`、`<page>.page.json`、`lang.json` 或 `redirects.json` 等源文件后重新构建。不要手动修改 `build_local` 或 `build_production` 中的输出，否则下次构建将覆盖这些修改。

## 诊断信息的组成

每条错误都有一个固定的代码和级别，安全的文件路径以及 JSON Pointer 字段路径，文件中的行和列位置，所有者，值来源（provenance）以及处理建议。普通输出、`--json` 和可选的 MCP 适配器是同一个结果 `OperationResult` 的三种呈现方式。

```bash
docara doctor --json
docara atlas --json
docara inspect smart ui.dropdown --json
docara inspect page /zh-hans/start/component-model/ --json
docara schema smart --json
```

构建记录将页面地址与源文件和配置的继承链、引擎版本、SIMAI Framework 版本、组件描述、模板及资源的哈希、解析后的文档哈希和配置值的来源关联起来。记录中不包含本机的私有绝对路径。参考文档中的字段表还为每个字段提供了精确的模式位置，形式为 `resources/schemas/<file>#<pointer>`。

如果错误指向文件，首先更正指定的路径、字段或行，然后再次运行 `doctor` 或 `validate`，接着进行查看和构建。请勿编辑构建记录以“修复”源值。

## 按主题查找错误代码

| 分区 | 说了什么 |
| --- | --- |
| [页面错误和 Markdown](/zh-hans/reference/errors/content/) | 页面标题（前端内容），Markdown区块、组件及其参数、目录 |
| [网站配置错误](/zh-hans/reference/errors/site/) | 重定向、语言和翻译、搜索、背景音效、404页面、网站地址、主题、品牌、门户 |
| [构建错误](/zh-hans/reference/errors/build/) | 项目根目录和路径，设置层，重新构建单页，构建结果文件，替换构建目录 |
| [开发工具错误](/zh-hans/reference/errors/developer/) | 命令 `scaffold`、`preview`、`qa`、`documentation` 以及本地 MCP |
| [SIMAI Framework交付错误](/zh-hans/reference/errors/framework/) | 锁定文件 `simai-framework.lock.json`，预设，加载警告，框架文件检查 |
| [格式和扩展错误](/zh-hans/reference/errors/extend/) | 菜单和页面布局，自定义外壳组合、数据绑定、项目组件、布局和区域，组合配方 |
| [更新错误](/zh-hans/reference/errors/upgrade/) | `upgrade` 命令及其回滚 |
| [构建检查标记](/zh-hans/reference/errors/verify-static/) | 标记 `verify-static`，以 `@` 开头 |
| [文档质量错误](/zh-hans/reference/errors/quality/) | `docara qa report` 的发现：完整性、时效性、可发现性、可读性、可访问性、链接 |
| [内部错误](/zh-hans/reference/errors/internal/) | 检查 Docara 本身，如果检查通过了，应如何操作，以及成功检查的标记 |

## 通用错误代码

这些代码出现在任何项目中：它们会检查配置文件和目录结构。

| 代码 | 原因和处理方法 |
| --- | --- |
| `JSON_INVALID` | 配置文件不是有效的 JSON：多余的或缺失的逗号、单引号、注释。**处理方法：** 打开消息中的文件并修正语法。带有 JSON 检查功能的编辑器将标出具体位置。 |
| `JSON_OBJECT_REQUIRED` | 文件中的值是数组、字符串或数字，预期为对象 `{...}`。**处理方法：** 将配置字段放在花括号内。 |
| `SCHEMA_VALIDATION_FAILED` | 字段未知、类型有误或值超出允许范围。消息中会给出字段的 JSON Pointer，例如 `/settings/theme`。**处理方法：** 对照[站点设置](/zh-hans/reference/docara-json/)、[分区](/zh-hans/reference/section-and-page/)或[页面](/zh-hans/reference/section-and-page/)参考检查该字段，并移除参考中没有的字段。 |
| `FILE_NOT_FOUND` | 缺少必需文件：`docara.json` 或其指向的文件，例如 `simai-framework.lock.json`。**处理方法：** 在站点目录中运行该命令，或恢复该文件。`framework_lock` 路径从站点目录开始计算。 |
| `SYMLINK_FORBIDDEN`, `ROOT_SYMLINK_FORBIDDEN` | 内容或网站目录的路径通过符号链接访问。**处理方法：** 将链接替换为实际目录或文件。Docara不会跟随符号链接，以免构建读取项目外部的文件。 |
| `PATH_ESCAPE_FORBIDDEN` | 从设置中访问的路径超出网站目录，例如通过 `../`。**处理方法：** 请指定项目内部的路径。 |
| `CONTENT_ROOT_INVALID`, `CONTENT_ROOT_NOT_FOUND` | `content_root` 为空、不安全或指向一个不存在的目录。**处理方法：** 请指定一个相对路径，指向包含 Markdown 文件的实际目录，例如 `content`。 |
| `PAGE_EXTENSION_INVALID` | 该页面扩展名不是 `.md` 或 `.markdown`。**处理方法：** 重命名文件。 |
| `PAGE_OUTSIDE_CONTENT_ROOT` | 页面位于 `content_root` 之外。**处理方法：** 将页面移动到内容目录中，或修正 `content_root`。 |
| `PORTABLE_OUTPUT_COLLISION`, `PAGE_SOURCE_ROUTE_AMBIGUOUS` | 两个页面具有相同的地址，例如 `guide.md` 和 `guide/index.md`。**处理方法：** 保留其中一个，或重命名另一个。 |
| `FILE_INVALID` | 设置中的路径指向的不是普通文件，而是目录。**处理方法：** 指定文件路径。 |
| `PAGE_SOURCE_EXTENSION_INVALID` | 在内容目录中存在一个不以 `.md` 为扩展名的页面。**处理方法：** 将文件重命名为 `.md`。 |
| `PAGE_SOURCE_PATH_INVALID`, `PAGE_SOURCE_OUTSIDE_LOCALE_ROOT` | 页面路径包含 `..` 或超出语言目录。**处理方法：** 将页面放入语言目录内。 |
| `PAGE_SOURCE_LOCALE_ROOT_MISSING` | 缺少 `locales` 目录中的语言内容。**处理方法：** 创建目录或修正语言的 `content_root`。 |
| `PAGE_SOURCE_SYMLINK_FORBIDDEN` | 目录中存在符号链接。**处理方法：** 用实际文件或目录替换它。 |
| `PAGE_SLUG_INVALID` | 页面的 `slug` 包含了不允许的符号或 `..`。**处理方法：** 使用小写拉丁字母、数字、`-` 和 `/`。 |
| `PAGE_SLUG_RESERVED` | `slug` 占用 Docara 的专用地址，例如 `_docara`。**处理方法：** 选择另一个地址。 |
| `PAGE_DRAFT_NOT_PUBLISHED` | 请求对标记为 `draft: true` 的草稿执行单页构建（`--page`）。**处理方法：** 移除 `draft` 或选择其他页面进行构建。 |
| `PAGE_ROUTE_UNKNOWN` | 命令收到的地址不对应任何页面。**处理方法：** 检查地址，确保首尾均为斜杠，例如 `/zh-hans/start/`。 |
| `SECTION_DESCRIPTOR_LEGACY_NAME` | 发现分区文件使用了旧名称 `_section.json`。**处理方法：** 将其重命名为 `section.json`。不要保留两个文件。 |
| `COMPOSITION_RECIPE_RUNTIME_REQUIRED` | 未找到命令 `node` 或 SIMAI Framework页面组合代码。构建需要 Node.js 20 或更高版本，而预置站点则不需要。**处理方法：** 安装 Node.js 20 或更高版本，或在变量 `DOCARA_NODE_BINARY` 中指定路径。 |
| `PORTABLE_PAGE_TRANSFORM_FAILED` | `page_transforms` 命令执行失败。错误消息中包含其退出码和输出内容。**处理方法：** 修正该命令或其输入数据。该命令以网站构建目录为最后一个参数。 |
| `PORTABLE_INCREMENTAL_BASE_MISSING` | 构建单个页面（`--page`）时未启用完整构建模板。**处理方法：** 先执行完整构建（不带 `--page`）。 |
| `AUTHORING_JSON_INVALID`, `AUTHORING_SCHEMA_INVALID`, `AUTHORING_FILE_UNSAFE`, `AUTHORING_RULE_CONFLICT`, `AUTHORING_PROFILE_UNKNOWN` | `docara.authoring.json` 文件中的 JSON 错误：链接而非文件，同一页面存在两个不同配置的规则，或未知的配置。**处理方法：** 请参见 [页面配置](/zh-hans/authoring/page-profiles/#文件错误)。 |
| `AUTHORING_TEMPLATE_UNKNOWN`, `AUTHORING_TEMPLATE_INVALID`, `AUTHORING_RULE_INVALID`, `AUTHORING_TEMPLATE_OMIT_INVALID`, `PAGE_TEMPLATE_GENERATED_REGION_INVALID` | 页面模板错误：未知模板、重复ID或分节标题、缺少配置文件和模板的规则、`template_omit`或生成区域标签不匹配。 **处理方法：** 参见 [页面模板](/zh-hans/authoring/page-templates/#文件错误)。 |
| `PAGE_PROFILE_ONE_H1_MISSING`, `PAGE_PROFILE_INTRODUCTION_MISSING`, `PAGE_PROFILE_MULTIPLE_SECTIONS_MISSING`, `PAGE_PROFILE_MAIN_MATERIAL_MISSING`, `PAGE_PROFILE_ORDERED_STEPS_MISSING`, `PAGE_PROFILE_STRUCTURED_REFERENCE_MISSING`, `PAGE_PROFILE_ACTION_MISSING` | 警告 `docara validate page`：该页面缺少其配置文件所要求的部分。构建将继续。**处理方法**：添加缺失的部分或更换配置文件。参见 [页面配置文件](/zh-hans/authoring/page-profiles/#各类型的检查项)。 |
| `PAGE_PROFILE_INFERRED` | `docara validate page` 提示：页面未指定配置类型，Docara 已根据路径和内容推断类型。构建会继续。**处理方法：** 如果推断正确，请在前置元数据中写入 `profile:`。见[页面配置类型](/zh-hans/authoring/page-profiles/#未设置类型时)。 |
| `PAGE_EDITORIAL_REVIEW_REQUIRED` | `docara validate page` 提醒：配置类型中的语义问题需要人工审核。**处理方法：** 逐项回答报告中的问题。这是一项提醒。 |
| `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_SECTION_ORDER` | `docara validate page` 提示：页面的 `##` 分区与模板不匹配，可能缺少必需分区、包含多余分区或顺序不对。构建会继续。**处理方法：** 按模板调整分区，或在 `template_omit` 中列出有意省略的分区。见[页面模板](/zh-hans/authoring/page-templates/#docara-validate-page-的检查项)。 |
| `PAGE_TEMPLATE_EXAMPLE_MISSING`, `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | `docara validate page` 提示：分区内或其 `###` 子标题下缺少模板要求的交互示例。**处理方法：** 添加 `:::example` 块。 |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | `docara validate page` 提示：自动生成的分区中有文本位于 `<!-- docara:generated -->` 标记之外。**处理方法：** 将修改移到源代码或生成该分区的程序中，然后重新运行生成程序。 |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | `docara validate page` 提示：模板未提供该页面语言的标题，因此页面没有经过这项检查。**处理方法：** 在模板各分区的 `heading` 中添加该语言的标题。 |
| `QA_DRY_RUN_REQUIRED` | `docara qa` 未指定 `report` 或 `review-packet`，也未同时提供 `--dry-run` 和准确的 `--page`。**处理方法：** 运行 `docara qa report` 评估文档质量；要进行浏览器检查，请运行 `docara qa <kind> <id> --dry-run --page=<route>`。 |

## 参考中未列出的代码

本参考优先列出作者和站点维护者最常遇到的代码。构建、Smart 组件和 Framework 锁文件的某些内部检查目前只在错误消息中提供说明。Docara 仓库的 `docs/diagnostic-code-coverage.json` 列出尚未编入本参考的代码，并随代码一起更新。

如未找到代码，请阅读其后的错误说明，其中通常包含文件名和字段名。如果仍无法定位问题，请查阅[故障排查](/zh-hans/troubleshooting/)或在 [Docara 仓库](https://github.com/simai/docara/issues)中提问，并附上完整错误消息。
