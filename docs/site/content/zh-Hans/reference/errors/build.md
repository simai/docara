---
description: "构建错误代码：项目根目录和路径、设置层、单页构建、结果文件和构建目录 — 原因与解决方法。"
tags: [错误, 构建, build, page, 路径, 构建目录]
---

# 构建错误

Docara 在读取项目和写入输出时可能遇到以下错误，涉及 `build`、`serve` 以及单页重新构建命令 `build --page`。页面内容本身的问题请参阅[页面与 Markdown 错误](/zh-hans/reference/errors/content/)。

## 项目根目录和路径

项目根目录 — 包含 `docara.json` 的文件夹。所有配置中的路径均相对于该目录。

| 代码 | 原因和处理方法 |
| --- | --- |
| `ROOT_NOT_FOUND`, `PORTABLE_ROOT_INVALID` | 项目目录不存在或无法读取。**处理方法：** 在包含 `docara.json` 的目录中运行命令，或传入该目录的路径。 |
| `ROOT_PATH_INVALID` | 项目路径为空或包含 `..`。**处理方法：** 请指定项目文件夹路径，不得包含向上目录的跳转。 |
| `ABSOLUTE_PATH_FORBIDDEN` | 在设置中指定了绝对路径，例如 `/Users/…/content`。**处理方法：** 将路径改为相对于项目根目录的形式：`content/ru`。 |
| `RELATIVE_PATH_INVALID` | 路径在设置中为空或包含反斜杠`\`。**处理方法：** 使用正斜杠`/`指定路径：`content/ru`。 |
| `PORTABLE_FILE_READ_FAILED` | 页面文件无法读取。**处理方法：** 确认文件存在且可读。 |

## 配置层级

设置由 `docara.json`、`section.json` 和 `<page>.page.json` 组成。分支重置的处理方法请参见[「网站、分区和页面」](/zh-hans/settings/levels-and-inheritance/#继承顺序)部分。

| 代码 | 原因和处理方法 |
| --- | --- |
| `CONFIGURATION_ROOT_INVALID` | 配置文件不是 JSON 对象，例如数组或字符串。**处理方法：** 从文件开始使用 `{`，并在末尾使用 `}`。 |
| `RESET_DIRECTIVE_INVALID` | `$reset` 未指定为 `true` 或在 `$value` 旁边存在其他键。**处理方法：** 写为 `{"$reset": true}` 或 `{"$reset": true, "$value": {…}}`，且不得包含其他键。 |

## 单页重新构建

`docara build --page /zh-hans/section/page/` 会在现有完整构建基础上重新构建单个页面。如果完整构建已过时，或有影响其他页面的变更，该命令将中止执行，以防止网站出现半旧状态。

| 代码 | 原因和处理方法 |
| --- | --- |
| `PORTABLE_PAGE_SELECTOR_INVALID` | 页面地址未以公开地址形式填写。**处理方法：** 请在地址前和后加上 `/`：`/ru/components/inline/badge/` |
| `PORTABLE_PAGE_NOT_FOUND` | 在最近的一次完整构建中，没有找到该地址的页面——例如，刚刚添加或重命名了页面。**处理方法：** 执行完整构建。 |
| `PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED` | 已准备好的构建是为另一个环境创建的。**处理方法：** 为所需环境执行完整构建，然后重新构建页面。 |
| `PORTABLE_INCREMENTAL_ENGINE_CHANGED` | 完成构建后，Docara 或其依赖项已更新。**处理方法：** 执行完整构建。 |
| `PORTABLE_INCREMENTAL_THEME_CHANGED` | 在完成构建后，网站主题发生了变化。**处理方法：** 执行完整构建。 |
| `PORTABLE_INCREMENTAL_EXAMPLE_CHANGED` | 更新了 `examples/` 文件夹中的示例，它也可能出现在其他页面中。**处理方法：** 执行完整构建。 |
| `PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE`, `PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID` | 在最终构建中缺少页面的完整信息，或页面地址已更改。**处理方法：** 执行完整构建。 |
| `PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID`, `PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID`, `PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID`, `PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID`, `PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID`, `PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID`, `PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID` | 成品构建中缺少或损坏了网站的通用数据：组件目录、反向链接、搜索功能、示例。通常这是来自旧版本或中断的构建。**处理方法：** 执行完整构建。 |
| `PORTABLE_INCREMENTAL_BASE_COPY_FAILED` | 无法将预构建的文件复制到临时文件夹。**处理方法：** 检查磁盘空间和构建文件夹的权限，然后重试。 |

## 构建结果的文件和地址

| 代码 | 原因和处理方法 |
| --- | --- |
| `PORTABLE_ASSET_OUTPUT_COLLISION` | 内容文件将被保存到与 Docara 辅助文件相同的地址，例如 `_docara/` 或页面位置。**处理方法：** 重命名文件或将其移动到 `assets/`。 |
| `PORTABLE_ASSET_SOURCE_COLLISION` | 根目录 `assets/` 文件夹中的文件，页面指向该文件，以及语言文件夹中的另一个文件，具有相同的地址但内容不同。**处理方法：** 重命名其中一个文件。 |
| `PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE` | 页面所引用的 `/assets/` 中的文件不存在，或该文件是符号链接或硬链接。**处理方法：** 在 `assets/` 目录中放置一个普通文件，并重新构建网站。 |
| `PORTABLE_BUILD_LOCALE_MISMATCH` | 该页面位于某语言文件夹下，但构建操作针对的是另一个语言。**处理方法：** 检查 `docara.json` 文件中语言的 `content_root` 配置，并将页面放入对应语言的文件夹中。 |

## 写入和替换构建目录

Docara 将网站构建到临时文件夹中，并在新构建完成时替换旧结果。如果替换失败，将恢复之前的构建。

| 代码 | 原因和处理方法 |
| --- | --- |
| `DESTINATION_OUTSIDE_SITE_FORBIDDEN` | 构建目录位于项目外部，或名称不是 `build` 且不是 `build_*`。**处理方法：** 在项目内部使用 `build_<environment>` 进行构建。 |
| `DESTINATION_SYMLINK_FORBIDDEN` | 构建目录 — 符号链接。**处理方法：** 将链接替换为普通文件夹；若需发布到其他位置，请复制已完成的构建。 |
| `DESTINATION_INPUT_OVERLAP_FORBIDDEN` | 构建目录与原始文件夹相同，或嵌套在其中，例如在 `content/` 中。**处理方法：** 选择单独的目录 `build_<environment>`。 |
| `DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN` | 构建目录或存放构建记录的目录是符号链接。**处理方法：** 将符号链接替换为普通目录；如需发布到其他位置，请复制已完成的构建。 |
| `DESTINATION_ROLLBACK_PREPARE_FAILED`, `DESTINATION_PROMOTION_FAILED` | 无法将新构建安装到旧构建的位置；旧构建已恢复。**处理方法：** 检查文件夹权限，并关闭持有其文件的程序，然后重新尝试。 |
| `DESTINATION_PROMOTION_AND_RESTORE_FAILED` | 无法将新版本安装到位，也无法回滚旧版本。**处理方法：** 重新执行完整构建；在此之前，请勿发布构建目录。 |
| `DESTINATION_ROLLBACK_CLEANUP_FAILED` | 本次构建已经完成，但无法移除上次构建的临时副本。**处理方法：** 手动删除构建输出目录旁的 `<build-dir>.docara-rollback` 或 `<build-dir>.docara.rollback` 目录。 |
| `DESTINATION_CANDIDATE_INVALID` | 新构建的临时文件夹已丢失或其中没有构建记录。**处理方法：** 重新进行构建；不要同时运行同一项目的两个构建。 |
| `PORTABLE_BUILD_IN_PROGRESS` | 同一构建目录中正进行另一项构建：例如，`serve` 和 `build` 同时运行。第二项构建立即停止且不会产生任何更改。**处理方法：** 等待第一项构建完成，然后重新启动第二项构建。无需删除构建目录旁的 `<build-dir>.docara-lock` 文件。 |
| `PORTABLE_BUILD_LOCK_FAILED` | 无法打开文件 `<build-dir>.docara-lock`，该文件标记了正在进行的构建。**处理方法：** 检查项目文件夹的写入权限，然后重试。 |
| `BUILD_PURPOSE_UNSUPPORTED` | `verify-static` 检查未用于发布的构建，例如通过 `serve` 命令生成的构建。**处理方法：** 使用 `docara build production` 命令构建网站，并检查该构建。 |
| `PORTABLE_DIAGNOSTIC_WRITE_FAILED`, `PORTABLE_PERFORMANCE_RECEIPT_WRITE_FAILED` | 无法保存构建的辅助报告。**处理方法：** 检查磁盘空间和写入权限，然后重试。 |
| `PORTABLE_PERFORMANCE_HTML_INVALID`, `PORTABLE_PERFORMANCE_PAGE_INVALID`, `PORTABLE_PERFORMANCE_PAGE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_OUTSIDE_BASE`, `PORTABLE_PERFORMANCE_RESOURCE_TRAVERSAL`, `PORTABLE_PERFORMANCE_RESOURCE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_URL_INVALID`, `PORTABLE_VENDOR_SELECTION_INPUT_INVALID` | 页面重量报告无法解析目标页面或其引用的文件：文件已丢失，或超出了 `base_url` 范围，或已变为链接。**处理方法：** 检查 `docara.json` 中的 `base_url` 以及项目模板中文件的引用，然后执行完整构建。 |

## 另请参阅

- [错误代码](/zh-hans/reference/errors/)
- [CLI 命令](/zh-hans/reference/cli/)
- [网站、分区和页面](/zh-hans/settings/levels-and-inheritance/)
