---
description: "Docara 配置文件和内部文件的 JSON 模式：各文件对应的模式，以及构建时执行的附加检查。"
---

# JSON 模式

Docara 的每种配置文件和内部文件都由 JSON 模式描述。Docara 使用 JSON Schema Draft 2020-12，会拒绝未知字段、错误的值类型和不安全的路径。

| 模式标识符 | 文件 | 用途 |
| --- | --- | --- |
| `docara.site.v1` | `docara.json` | 全站设置 |
| `docara.section.v1` | `section.json` | 分区的可继承设置 |
| `docara.page.v1` | `<page>.page.json` | 单个页面的设置 |
| `docara.redirects.v1` | `redirects_file` 指定的文件 | 站内重定向 |
| `docara.redirect_receipt.v2` | `build_<environment>.docara/redirects.json` | 记录每个重定向目标的语言、文字方向和提示文本，用于验证生成的重定向页面。验证器也接受旧版本生成的 v1 记录。 |
| `docara.component_call.v1` | 规范化的组件调用 | 定义标识符和参数的形式；组件准入规则决定哪些组件可以调用 |
| `docara.framework_lock.v1` | `simai-framework.lock.json` | 已锁定版本的运行时、组件描述和资源 |
| `https://schemas.simai.io/docara/component-catalog-entry/v1` | 软件包源文件中的条目 | 一条组件目录记录 |
| `https://schemas.simai.io/docara/typed-component-definition/v1` | `resources/component-catalog/typed/*.json` | 类型化组件的定义 |
| `docara.effective_component_catalog.v1` | `_docara/component-catalog.json` | 本次构建生成的组件目录 |
| `docara.search_index.v1` | `_docara/search-index.json` | 本地搜索索引 |
| `docara.lang.v1` | `content/<locale>/lang.json` | 该语言区域共用的界面文字 |
| `docara.translation_lock.v1` | `translations.lock.json` | 已接受的译文哈希、审核级别和排除项 |
| `docara.translation_status.v1` | `build_<environment>.docara/translation-status.json` | 该语言区域的页面与文本键的确定性报告 |
| `docara.documentation_source.v1` | 项目源文件中的 JSON 或内置提供方 | 文档所描述对象的公开契约 |
| `docara.documentation_lock.v1` | `documentation.lock.json` | 已确认的页面、示例与源 API 指纹之间的关联 |
| `docara.documentation_status.v1` | `build_<environment>.docara/documentation-status.json` | 根据源代码生成的文档时效性报告 |
| `docara.authoring.v1` | `docara.authoring.json` | 供 `docara validate page` 使用的[页面配置类型](/zh-hans/authoring/page-profiles/) |

项目中的 `page-weight.json` 没有对应的 Docara 模式。此文件为 `verify-page-weight.php` 设置页面体积预算，详见[验证构建](/zh-hans/build/verify/)。`redirects.json` 的格式见[重定向](/zh-hans/authoring/redirects/)，`lang.json` 的格式见 [lang.json 界面文字](/zh-hans/reference/lang-json/)。

## 可验证的示例

最小有效站点配置：

<!-- docara-example valid schema=site.schema.json -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json"
}
```

含有未知字段的无效配置：

<!-- docara-example invalid schema=site.schema.json error=SCHEMA_VALIDATION_FAILED -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "unknown_setting": true
}
```

无效示例演示预期会出现的错误。请勿将其复制到项目中。

## 字段与配置层级

[站点、分区与页面](/zh-hans/settings/levels-and-inheritance/)说明各层级可设置的字段、继承方式和内置值。[docara.json](/zh-hans/reference/docara-json/) 与 [section.json 和 page.json](/zh-hans/reference/section-and-page/) 列出完整字段表，包括类型及验证规则。

每个外观配置分支至少需要一个字段；`{}` 和 `[]` 均无效。若要显式清空该分支，请使用 `{"$reset": true}`。还可在同一分支中同时重置并指定新键。模板中的初始设置（例如启用搜索）来自随附的 `docara.json`，没有隐藏的默认值。

## 构建生成的组件目录

机器可读的目录汇集普通 Markdown、Docara 类型化组件以及由锁定版本的 Framework 准入的 Smart 组件。描述需求的条目会指出哪些功能尚不可用，但不会提供调用它们的语法。

目录根节点包含 Framework 版本和提供方的不可变信息、排序后的条目、`content_sha256`，以及一份明确排除项的简表。具体参数、状态、限制与示例保存在源条目和标准示例中，可在[组件参考](/zh-hans/components/)中查看。

`_docara/component-catalog.json` 是构建产物。请勿手动编辑。不能通过它、Markdown 或外观配置 JSON 扩大获准使用的 Smart 组件集合。

## 构建生成的页面计划

在写入 HTML 前，Docara 会为每个页面生成一份可追溯的已解析页面计划（resolved page plan）。

`build_<environment>.docara/resolved-page-plans.json` 是位于输出目录旁的构建记录。它包含一个页面数组，每个页面有以下数据：

| 字段 | 含义 |
| --- | --- |
| `resolved_page_plan.configuration` | 继承后得到的最终配置 |
| `trace` | 输入文件、用途、模式及 SHA-256 |
| `provenance` | 每个值的来源文件 |
| `canonical_hash` | 规范化计划的哈希值 |
| `component_runtime` | 组件调用与资源计划 |
| `output`, `url` | 文件系统路径与公开路由 |
| `declarative.plan.schema` | 完整计划的模式版本 `docara.resolved_render_plan.v2` |
| `declarative.plan.layout.view_tree` | 经过解析且符合安全限制的布局结构 |
| `declarative.plan.regions.*[].slots` | 分区的命名插槽 |
| `declarative.plan.regions.*[].blocks` | 带有稳定标识符、插槽和 Smart 组件的块调用 |
| `declarative.plan.diagnostics` | 组合与视图树验证结果 |

计划由构建器生成，用于诊断和集成。需要修改时，请编辑 Markdown 或 JSON 源文件后重新构建网站。

`/reading/breadcrumbs`、`/reading/toc`、`/reading/toc_depth` 和 `/reading/previous_next` 的最终值在 `configuration` 中，其来源记录在 `provenance` 中。面包屑、目录及相邻页面链接由构建器根据内容与规范化的页面结构确定性地计算，不会作为可编辑设置写入计划。

## 模式以外的检查

模式验证负责确认文件结构，构建过程还会检查：

- 路径是否存在且位于各自允许的目录内；
- 符号链接及保留的输出目录；
- 品牌资源的文件类型、大小和哈希；
- Framework 锁文件的语义和版本引用的不可变性；
- 组件描述、参数、依赖项和资源布局；
- 页面是否属于已声明的语言区域，BCP 47 标签是否有效，各语言内容目录是否重叠，回退语言是否成环，以及 `locales.missing_page_policy` 和独立的 `documentation_version`；
- 重定向目标是否存在、是否有冲突、链式或循环重定向，以及地址是否位于 `base_url` 内；
- 是否有多个页面写入同一文件。

因此，即使 JSON 通过模式验证，只要外部文件有问题或违反构建规则，构建仍会失败。
