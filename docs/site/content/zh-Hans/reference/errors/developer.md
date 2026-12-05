---
description: "开发人员和AI代理的命令错误码：scaffold、preview、QA检查、文档跟踪和MCP——带原因及解决方法。"
tags: [错误, scaffold, preview, qa, documentation, mcp, sdk]
---

# 开发工具错误

以下错误由创建和验证项目内容的命令返回，包括 `scaffold`、`preview`、`qa` 和 `documentation`，以及通过本地 MCP 调用的等效操作。命令用法见[开发者和 AI 智能体 SDK](/zh-hans/development/developer-sdk/)。

大多数命令分两步执行：先用 `--dry-run` 生成计划并返回其哈希值 `plan_id`，再用 `--apply=<plan_id>` 应用该计划。如果项目在两步之间发生变化，则不会应用计划。

## 项目

| 代码 | 原因和处理方法 |
| --- | --- |
| `SDK_PROJECT_ROOT_INVALID` | 项目文件夹 — 是符号链接或不存在。**处理方法：** 从项目文件夹的实际路径中运行该命令。 |
| `SDK_PROJECT_CONFIG_MISSING` | 文件夹中没有普通文件 `docara.json`。**处理方法：** 进入网站文件夹或运行命令 `docara init` 创建项目。 |
| `SDK_PROJECT_CONFIG_INVALID` | `docara.json` — JSON 格式不正确。**处理方法：** 修正文件的语法。 |
| `SDK_PROJECT_NAMESPACE_INVALID` | `smart.namespace` 在 `docara.json` 中包含不合法的字符。**处理方法：** 名称必须以小写字母开头，并且只能使用小写字母、数字、`_` 和 `-`，例如 `project`。 |
| `SDK_PROJECT_OWNED_ROOT_UNSAFE` | 文件夹 `smart/` 或 `design/`，用于存放命令的目录——是一个符号链接。**处理方法：** 将其替换为普通文件夹。 |
| `SDK_WRITE_PATH_UNSAFE`, `SDK_WRITE_COLLISION` | 命令无法安全地写入文件：路径超出项目范围，经过了链接，或文件已存在。**处理方法：** 删除消息中提到的链接或现有文件，然后重新运行 `--dry-run`。 |
| `SDK_DISCOVERY_KIND_UNKNOWN`, `SDK_SCHEMA_KIND_UNKNOWN` | 命令 `list`、`inspect` 或 `schema` 接收到了未知的类型。**处理方法：** 从 `docara list` 或命令的 `--help` 帮助中获取该类型。 |
| `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` | `docara test layout` 查看到页面使用了不同的模板。**处理方法：** 在 `--page` 中指定该模板实际被应用的页面。 |
| `SDK_ARGUMENT_REQUIRED` | 命令缺少必需的参数；其名称位于消息中的冒号后。**处理方法：** 添加该参数，例如 `id` 用于 `validate smart <id>`。 |
| `SDK_DISCOVERY_SUBJECT_UNKNOWN` | `inspect` 找不到该 `id` 对应的对象。**处理方法：** 从 `docara list <kind>` 的输出中选择有效的 `id`。 |
| `SDK_VALIDATION_KIND_UNKNOWN`, `SDK_TEST_KIND_UNKNOWN` | `validate` 或 `test` 接收到了未知的类型。**处理方法：** 对于 `validate`，请指定 `project`、`page`、`source`、`smart`、`layout`、`view`、`section` 或 `block`；对于 `test`，请指定 `smart` 或 `layout`。 |
| `SDK_TEST_PAGE_REQUIRED` | `docara test` 未指定页面。**处理方法：** 添加 `--page=/zh-hans/route/`。 |
| `SDK_OPERATION_UNKNOWN` | 通过MCP或SDK调用了未知操作。**处理方法：** 使用 `docara capabilities --json` 中的指令。 |
| `SDK_INPUT_INVALID` | 命令参数填写错误。**处理方法：** 参考 `docara <command> --help` 帮助文档。 |
| `SDK_OPERATION_FAILED` | 该操作因无对应错误码而中止。**处理方法：** 请阅读错误消息；如果仍无法解决，请参见[“内部错误”](/zh-hans/reference/errors/internal/)。 |

## 生成项目骨架：scaffold

| 代码 | 原因和处理方法 |
| --- | --- |
| `SCAFFOLD_KIND_INVALID` | 未知的模板类型。**处理方法：** 请指定 `smart`、`design` 或 `page`。 |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | 组件名称不以项目命名空间开头。**处理方法：** 如果 `docara.json` 中指定 `"namespace": "project"`，请写作 `project.name`。 |
| `SCAFFOLD_TARGET_EXISTS` | 模板文件或文件夹已存在。**处理方法：** 请选择其他名称或删除旧的模板。 |
| `SCAFFOLD_PAGE_ARGUMENT_REQUIRED` | 页面未指定语言或标题。**处理方法：** 添加 `--locale=ru --title="…"`。 |
| `SCAFFOLD_PAGE_ROUTE_INVALID` | 页面地址填写错误。**处理方法：** 使用小写拉丁字母、数字和连字符（短横线）编写：`guides/new-page` |
| `SCAFFOLD_PAGE_PROFILE_INVALID` | 在 `--type` 中指定的页面类型未知，或 `--template` 模板中缺少配置文件，且未指定 `--type`。**处理方法：** 请指定 `landing`、`article`、`tutorial`、`how_to`、`reference` 或 `explanation`，或为模板添加 `profile`。 |
| `SCAFFOLD_PAGE_SOURCE_ARGUMENT_INVALID` | 仅指定了 `--source` 或 `--entity` 中的一个。**处理方法：** 同时指定两个，或都不指定。 |
| `SCAFFOLD_PAGE_VALIDATION_FAILED` | 页面已创建，但无法找到其构建，例如在导航设置中被关闭。**处理方法：** 检查分区的 `section.json` 文件，并运行 `docara validate page <route>`。 |
| `SCAFFOLD_DRY_RUN_REQUIRED` | 该计划将直接应用，无需预先查看。**处理方法：** 首先执行带有 `--dry-run` 的命令，然后执行 `--apply=<plan_id>`。 |
| `SCAFFOLD_PLAN_ID_INVALID` | 在 `--apply` 中传入了错误的哈希值。**处理方法：** 请完整复制 `--dry-run` 响应中的 `plan_id`。 |
| `SCAFFOLD_PLAN_INVALID`, `SCAFFOLD_PLAN_HASH_MISMATCH` | 计划文件在 `.docara/sdk-plans/` 中已损坏或被手动修改。**处理方法：** 使用命令 `--dry-run` 重新生成计划。 |
| `SCAFFOLD_PLAN_STALE`, `SCAFFOLD_CONTENT_HASH_MISMATCH` | 在执行 `--dry-run` 后，`docara.json` 或计划要写入的文件发生了变化。**处理方法：** 重新运行 `--dry-run` 并应用新的计划。 |
| `SCAFFOLD_PLAN_COLLISION` | 该哈希值的计划已记录。**处理方法：** 使用 `--apply=<plan_id>` 应用它，或从 `.docara/sdk-plans/` 中删除该计划文件。 |
| `SCAFFOLD_SOURCE_TEMPLATE_INVALID` | 模板示例来自文档的源文件已损坏。**处理方法：** 更新源文件并重新运行 `--dry-run`。 |

## 预览页面片段：preview

`docara preview` 显示一个组件、区域或页面模板的预览。

| 代码 | 原因和处理方法 |
| --- | --- |
| `PREVIEW_PAGE_INVALID`, `PREVIEW_PAGE_UNKNOWN` | 页面在 `--page` 中未设置为公开地址，或该页面不存在。**处理方法：** 请在地址前后加上 `/`：`/ru/project-demos/`。 |
| `PREVIEW_PAGE_MISSING`, `PREVIEW_PAGE_OUTPUT_INVALID`, `PREVIEW_RECEIPT_INVALID` | 页面尚未构建或构建已过期。**处理方法：** 执行完整构建并重新尝试。 |
| `PREVIEW_SELECTOR_INVALID`, `PREVIEW_SELECTOR_FORBIDDEN` | 对于 `page` 和 `layout` 指定了 `--selector`，而对于其他类型则没有或指定错误。**处理方法：** 删除 `page` 和 `layout` 的 `--selector`；对于其他类型，请使用小写字母指定名称：`--selector=ui.dropdown`。 |
| `PREVIEW_TARGET_NOT_FOUND` | 该页面中没有此组件或区域。**处理方法：** 选择它所在页面，或检查名称。 |
| `PREVIEW_WATCH_OPTIONS_INVALID` | `--interval` 或 `--max-cycles` 值不合法。**处理方法：** 请将间隔设置为 50 到 5000 毫秒之间，并确保循环次数不小于 0。 |
| `PREVIEW_DEPENDENCY_PATH_INVALID` | `--watch` 所监控的文件位于项目外部或已变为链接。**处理方法：** 移除链接并重新启动监控。 |
| `PREVIEW_OUTPUT_COLLISION`, `PREVIEW_PUBLIC_ROOT_INVALID`, `PREVIEW_PUBLIC_ROOT_PURPOSE_INVALID`, `PREVIEW_PUBLIC_FILE_INVALID`, `PREVIEW_HTML_INVALID`, `PREVIEW_ASSET_PROVENANCE_INVALID` | 查看文件夹被占用、损坏或未用于查看。**处理方法：** 删除消息中提到的查看文件夹，然后重新运行命令。 |

## 视觉验证：qa

`docara qa` 可以提取组件、区域或页面模板，在浅色和深色主题、宽屏和窄屏下进行对比，并将其与基准图像进行比对。

| 代码 | 原因和处理方法 |
| --- | --- |
| `QA_KIND_INVALID` | 未知的检查类型。**处理方法：** 请指定 `smart`、`region` 或 `layout`。 |
| `QA_LAYOUT_CONTEXT_MISMATCH` | `--page` 页面使用了其他布局。**处理方法：** 请指定该布局被选中的页面。 |
| `QA_TARGET_LOCATOR_MISSING`, `QA_TARGET_BINDING_INVALID` | 页面上未找到可验证的元素或计划属于另一个元素。**处理方法：** 检查名称和页面，重新编制计划 `--dry-run` |
| `QA_PLAN_ID_INVALID`, `QA_PLAN_ID_MISMATCH`, `QA_ARTIFACT_INVALID`, `QA_PREVIEW_BINDING_INVALID`, `QA_PLAN_COLLISION` | 计划在 `.docara-qa/plans/` 中与哈希不匹配，已损坏或已存在。**处理方法：** 请提供来自 `--dry-run` 响应中的准确 `plan_id` 或重新创建计划。 |
| `QA_REFERENCE_DRAFT_INVALID`, `QA_REFERENCE_DRAFT_BINDING_INVALID`, `QA_REFERENCE_DRAFT_SCENARIOS_INVALID`, `QA_REFERENCE_COLLISION` | 草稿标准不完整，根据其他计划创建或已批准。**处理方法：** 重新根据当前计划创建标准，并再次运行 `--finalize-reference`。 |
| `QA_REFERENCE_INVALID`, `QA_REFERENCE_BINDING_INVALID`, `QA_REFERENCE_ID_MISMATCH`, `QA_REFERENCE_MANIFEST_MISMATCH` | 已批准的基准模板在批准后被修改。**处理方法：** 不要手动修改基准模板的截图，请批准新的基准模板。 |
| `QA_SCREENSHOT_INVALID`, `QA_REPORT_BINDING_INVALID`, `QA_REPORT_SCENARIOS_INCOMPLETE` | 截图数量少于计划，或报告按了不同的计划生成。**处理方法：** 重新根据批准的计划执行对比。 |
| `QA_VISUAL_DIFF_MISMATCH` | 截图与模板不符。**处理方法：** 查看差异；如果变更已计划，请确认新的模板。 |
| `QA_ACCEPTANCE_FAILED` | 存在可访问性错误、浏览器控制台错误或水平滚动问题。**处理方法：** 修复报告中发现的问题，并重新进行检查。 |

## 文档时效性跟踪

时效性跟踪会将页面和来源进行比较，例如对照 SIMAI Framework 的组件描述。配置方法见[文档时效性](/zh-hans/authoring/documentation-tracking/)。

| 代码 | 原因和处理方法 |
| --- | --- |
| `DOCUMENTATION_TRACKING_DISABLED` | 追踪已禁用。**处理方法：** 在 `docara.json` 中启用 `documentation_tracking`。 |
| `DOCUMENTATION_PROVIDER_UNKNOWN` | 未知的源提供方。 **处理方法：** 请指定 `simai_framework`、`contract_json` 或 `page_sources`。 |
| `DOCUMENTATION_SOURCE_UNKNOWN`, `DOCUMENTATION_SOURCE_DUPLICATE`, `DOCUMENTATION_SOURCE_ID_MISMATCH` | 源未配置、重复指定，或设置中的 `id` 与源文件中的 `id` 不匹配。**处理方法：** 保留一个 `id` 相同的源，确保两者一致。 |
| `DOCUMENTATION_SOURCE_CONTRACT_INVALID`, `DOCUMENTATION_SOURCE_HASH_MISMATCH` | 源文件已损坏或与锁定版本不匹配。**处理方法：** 从 `simai-framework.lock.json` 中指定的同一版本中重新获取源文件。 |
| `DOCUMENTATION_FRAMEWORK_LOCK_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_MISSING` | 已锁定的 SIMAI Framework 版本与该版本 Docara 不匹配。**处理方法：** 更新 Docara 或恢复其提供的锁定版本。 |
| `DOCUMENTATION_ENTITY_UNKNOWN`, `DOCUMENTATION_ENTITY_DUPLICATE` | 源中没有此类键对应的实体或键重复出现。**处理方法：** 从 `docara documentation status --json` 中获取该键。 |
| `DOCUMENTATION_ROUTE_INVALID`, `DOCUMENTATION_ROUTE_LOCALE_INVALID` | 未找到实体页面，找到多个页面或该页面不是源语言版本。**处理方法：** 将实体关联到 `source_locale` 语言的一页。 |
| `DOCUMENTATION_EXAMPLE_CASES_MISSING` | 页面上没有源文件中列出的必填示例。**处理方法：** 添加消息中提到的示例。 |
| `DOCUMENTATION_EXCLUSION_REASON_REQUIRED` | 该实体被无故排除。**处理方法：** 输入排除原因。 |
| `DOCUMENTATION_REVIEW_INVALID` | `--review` 中的未知检查类型。**处理方法：** 请指定 `ai_verified` 或 `human_reviewed`。 |
| `DOCUMENTATION_STATUS_FILTER_INVALID` | `--status` 中的状态未知。**处理方法：** 从[状态列表](/zh-hans/authoring/documentation-tracking/#状态)中选择支持的状态。 |
| `DOCUMENTATION_LOCK_INVALID`, `DOCUMENTATION_LOCK_DUPLICATE`, `DOCUMENTATION_LOCK_SOURCE_LOCALE_MISMATCH` | `documentation.lock.json` 文件已损坏，其中实体被重复记录，或语言与设置不符。**处理方法：** 不要手动编辑该文件：请从历史记录中恢复它，并使用命令 `docara documentation accept` 接受更改。 |
| `DOCUMENTATION_LINKAGE_NOT_CONFIGURED` | 已运行命令 `docara documentation linkage`，但任一源中均无 `linkage`。**处理方法：** 在 `documentation_tracking.sources` 中为源添加 `linkage`。 |
| `DOCUMENTATION_LINKAGE_INVENTORY_INVALID`, `DOCUMENTATION_LINKAGE_CHANGES_INVALID`, `DOCUMENTATION_LINKAGE_JOURNAL_INVALID` | 组件清单、变更报告或变更日志格式不正确、损坏或未位于项目中。**处理方法：** 保持不变地复制文件：`simai.framework.unit-inventory`，`simai.framework.unit-change-report` 或 `simai.change-journal`。 |
| `DOCUMENTATION_LINKAGE_USAGE_INVALID` | `linkage.usage` 中的使用记录与 `simai.framework.unit-usage` 版本 1 不匹配；消息中列出了相关字段。**处理方法：** 修正所列字段。 |
| `DOCUMENTATION_LINKAGE_BASELINE_REQUIRED` | 未知最后一次关联到哪个版本的页面。**处理方法：** 请指定 `linkage.since` — 某版本的组件列表 — 或 `linkage.usage`。 |
| `DOCUMENTATION_PAGE_SOURCES_DUPLICATE` | `page_sources` 提供程序在 `documentation_tracking.sources` 中出现了不止一次。**处理方法：** 只保留一个 `page_sources` 源，并通过其 `routes` 字段指定栏目。 |
| `DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN` | 页面 `sources` 中的路径以 `page_sources` 源的 `roots` 未定义的根名称开头。**处理方法：** 修正页面上的根名称，或将该根添加到 `roots`。 |
| `DOCUMENTATION_PAGE_SOURCE_UNSAFE` | `sources` 中的文件通过符号链接指向其根目录之外，或链接已损坏。**处理方法：** 指定根目录内的真实文件。 |
| `DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE` | `sources` 中的路径指向一个文件夹。**处理方法：** 列出具体文件，或使用 `folder/*.js` 这样的模式。 |
| `DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING` | 警告：`roots` 中的根文件夹不存在，其下的所有文件都会得到 `missing` 状态。**处理方法：** 将源代码放在网站旁边（例如克隆仓库），或修正根路径。 |
| `DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED` | 警告：在译文页面上设置了 `sources`。只有源语言页面声明源文件；译文通过翻译跟踪跟随源页面。**处理方法：** 将 `sources` 移到 `source_locale` 的页面。 |
| `DOCUMENTATION_PAGE_SOURCES_UNBOUND` | 正在验收没有 `sources` 的页面。**处理方法：** 在前置元数据中添加 `sources`，或排除该页面：`--exclude-reason "…"`。 |
| `DOCUMENTATION_PAGE_SOURCES_MISSING` | 正在验收的页面的 `sources` 中有路径没有匹配任何文件。**处理方法：** 修正路径或恢复文件，然后重新运行 `accept --dry-run`。 |
| `DOCUMENTATION_STRICT_SECTION_BLOCKED` | `documentation_tracking.strict_sections` 中的某个栏目包含状态为 `changed` 或 `missing` 的页面；构建和 `docara documentation status` 会中止。**处理方法：** 更新所列页面并通过 `docara documentation accept` 验收，或将该栏目从 `strict_sections` 中移除。 |
| `DOCUMENTATION_LINKAGE_RELEASE_MISMATCH` | 警告：`linkage.inventory` 中的列表并非来自 `simai-framework.lock.json` 中锁定的版本。 **处理方法：** 获取已锁定版本的列表。 |
| `DOCUMENTATION_PLAN_ID_INVALID`, `DOCUMENTATION_PLAN_INVALID`, `DOCUMENTATION_PLAN_HASH_MISMATCH`, `DOCUMENTATION_PLAN_COLLISION` | 计划在 `.docara/documentation-plans/` 中与哈希不匹配，已损坏或已存在。**处理方法：** 请提供来自 `--dry-run` 响应中的准确 `plan_id` 或重新创建计划。 |
| `DOCUMENTATION_PLAN_STALE` | 页面或来源在执行 `--dry-run` 后已发生变化。**处理方法：** 重新运行 `--dry-run` 并应用新的计划。 |
| `DOCUMENTATION_PAGE_INVALID`, `DOCUMENTATION_INPUT_UNSAFE` | 页面或源文件 — 为链接或位于项目外部。**处理方法：** 将链接替换为项目内的普通文件。 |
| `DOCUMENTATION_WRITE_FAILED`, `DOCUMENTATION_WRITE_PATH_UNSAFE`, `DOCUMENTATION_WRITE_CASE_COLLISION` | 无法写入文件：无权限，路径经过链接，或仅大小写不同。**处理方法：** 修正路径或权限后重试。 |
| `DOCUMENTATION_SOURCE_COMPATIBILITY_ADAPTER` | 警告：已锁定的 SIMAI Framework 版本不包含自身描述以供追踪，Docara 将根据 Framework 提供的规则进行构建。**处理方法：** 无需操作；当锁定的 Framework 版本开始提供自身描述时，该警告将自动消失。 |

## 本地 MCP

| 代码 | 原因和处理方法 |
| --- | --- |
| `MCP_METHOD_NOT_FOUND`, `MCP_TOOL_UNKNOWN` | 客户端调用了 Docara 不存在的方法或工具。**处理方法：** 通过 `tools/list` 方法获取工具列表，并仅调用其中的工具。 |
| `MCP_WRITE_CAPABILITY_REQUIRED` | 该计划不可用：MCP 仅用于读取。**处理方法：** 查看计划，然后使用 `--allow-writes` 重新启动本地 MCP。 |

## 另请参阅

- [开发者 SDK 和 AI Agent](/zh-hans/development/developer-sdk/)
- [CLI 命令](/zh-hans/reference/cli/)
- [文档时效性](/zh-hans/authoring/documentation-tracking/)
- [错误代码](/zh-hans/reference/errors/)
