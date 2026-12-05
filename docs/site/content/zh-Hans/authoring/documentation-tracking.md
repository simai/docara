---
description: 根据项目公开契约检查文档和示例是否仍然有效。这项检查可按需启用。
title: 文档时效性
profile: reference
---

# 文档时效性

Docara 可以检查哪些参考页面和示例仍与项目当前的公开 API 一致。此功能可选，未配置 `documentation_tracking` 时网站仍按原方式运行。

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## 数据源

内置的 `simai_framework` 提供程序从固定版本的 Framework 运行时读取由哈希值绑定的确切契约，获取 Core、工具类、普通组件和智能组件。如果旧版运行时没有该引用，Docara 会使用兼容的 `rule.json` 适配器读取，并提示精度有限。其他项目可使用 `provider: "contract_json"` 和符合 `docara.documentation_source.v1` 模式的文件。契约只包含稳定的键和公开行为，源文件内部的排版不会改变指纹。

## 页面描述的文件

`page_sources` 提供程序适用于任何语言的任何代码：页面列出它所描述的文件，Docara 在验收页面时记录这些文件内容的 SHA-256。其中任何一个文件发生变化，页面就会获得 `changed` 状态，报告中会显示哪些文件发生了变化。

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: 设置
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots`：代码文件夹的名称，可相对于网站文件夹（`../ui-source`）或使用绝对路径。`root:path` 形式的路径从该文件夹开始；不带根名称的路径从网站文件夹开始。
- `routes`：不带语言前缀的栏目。其中没有 `sources` 的源语言页面获得 `unbound` 状态。未设置 `routes` 时，会监视所有源语言页面。
- 只有 `source_locale` 的页面声明 `sources`；译文通过[翻译跟踪](/zh-hans/authoring/multilingual-site/)跟随源页面。
- `*` 和 `?` 只允许出现在路径的最后一段：`src/view/*.scss`。没有匹配任何文件的模式以及不存在的文件会得到 `missing` 状态。
- 路径只能是相对路径：绝对路径、`..`、`\` 以及指向根目录之外的符号链接会以错误中止检查。
- 文件字节按原样计算哈希：修改注释或排版同样会使页面变为 `changed`。请列出范围最小的文件。

验收使用同样的计划；页面的键就是它的地址：

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

没有代码的页面可附带原因排除：`--key=/ru/guide/overview/ --exclude-reason="An overview without code" --dry-run`。

### 严格栏目

`strict_sections` 列出不带语言前缀的栏目。此类栏目中状态为 `changed` 或 `missing` 的页面会以 `DOCUMENTATION_STRICT_SECTION_BLOCKED` 中止构建，`docara documentation status` 也会以非零代码退出。`new`、`unverified` 和 `unbound` 状态以及严格栏目之外的页面只出现在报告中，不会中止构建。未设置 `strict_sections` 时，一切都只是报告。

## 状态

- `current`：源、Markdown 和必需示例均已验收。
- `new` 和 `changed`：出现了新实体，或其公开契约发生变化。
- `missing` 和 `missing_example`：缺少页面或必需示例。
- `unverified`：已验收的 Markdown 页面或示例后来被修改。
- `orphan`：对应的源实体已不存在。
- `excluded`：已明确记录该实体无需编写文档的原因。
- `unbound`：`page_sources` 栏目中的页面没有声明 `sources`。

对于 `page_sources`，`changed` 表示至少一个已声明的文件发生了变化（列在 `changed_sources` 中），`missing` 表示某个路径没有匹配任何文件（列在 `missing_sources` 中）。

技术键冲突和指向不明确的链接会单独产生诊断信息，编辑状态不会将其隐藏。

## 对照 Framework 版本检查

在 `documentation_tracking.sources` 的源条目中，可通过 `linkage` 按 `simai.linkage` 标准将页面与 SIMAI Framework 的版本变更日志关联起来。字段包括 `inventory`、`since`、`changes`、`journal`、`usage` 和 `brought_up_on`。`docara documentation linkage` 列出哪些页面涉及自 `since` 指定版本以来发生变更的组件，并摘录日志。构建时会将相同信息写入 `build_<environment>.docara/framework-linkage.json`；发现变更不会中止构建。选项见[命令参考](/zh-hans/reference/cli/)。

## 代理的安全操作流程

代理先读取 `documentation status` 以及针对相应源的 `inspect source` 结果，再修改 Markdown 和共享示例，运行 `validate project`、构建和 `verify-static`。验收前需单独运行 `documentation accept --dry-run`，输入如有变更，已生成的计划即失效。Docara 不会调用 AI、访问网络或自行修改文档。

## 另请参阅

- [页面类型](/zh-hans/authoring/page-profiles/)：另一项可选的页面检查
- [多语言网站](/zh-hans/authoring/multilingual-site/)：跟踪翻译的时效性
- [CLI 命令](/zh-hans/reference/cli/)：`documentation` 命令组
