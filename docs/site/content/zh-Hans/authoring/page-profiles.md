---
description: 在 docara.authoring.json 中配置页面类型，使用 docara validate page 检查页面、推断类型、按类型创建页面，并配置 AGENTS.md。
---

# 页面类型

页面类型（profile）指定页面的用途，如操作指南、参考资料或着陆页。`docara validate page` 会按类型检查必需内容，例如操作指南是否含有编号步骤，并为编辑提供一份待审问题清单。此检查不会修改 Markdown、调用 AI 或中断构建。

页面类型是可选的。项目没有 `docara.authoring.json`，且页面元数据中没有 `profile` 时，不会运行这项检查，构建也不会增加输出。用 `docara init` 初始化的新项目包含该配置文件、按类型组织的页面骨架，以及给 AI 助手使用的 `AGENTS.md`。

## docara.authoring.json 文件

将该文件放在项目根目录，与 `docara.json` 同级：

```json
{
  "schema": "docara.authoring.v1",
  "default_profile": "article",
  "rules": [
    {"match": "index.md", "profile": "landing"},
    {"match": "start.md", "profile": "tutorial"},
    {"match": "reference/**", "profile": "reference"},
    {"match": "development/architecture.md", "profile": "explanation"}
  ]
}
```

| 字段 | 作用 |
| --- | --- |
| `schema` | 文件类型，固定为 `docara.authoring.v1`。 |
| `default_profile` | 没有匹配任何规则的页面使用的类型。省略时会推断类型，详见[未设置类型时](#未设置类型时)。 |
| `infer_profiles` | 设为 `false` 可关闭推断。默认值为 `true`。 |
| `rules` | 根据页面路径指定类型的规则。 |
| `rules[].match` | 页面相对于语言目录的路径，例如 `reference/cli.md`。`*` 匹配单个目录内的部分名称，`**` 匹配任意层目录，`?` 匹配一个字符。 |
| `rules[].profile` | 匹配页面使用的类型。 |
| `rules[].template` | 匹配页面使用的模板，详见[页面模板](/zh-hans/authoring/page-templates/)。规则至少要包含 `profile` 和 `template` 中的一项。 |
| `templates` | 配置页面模板的章节及其顺序，详见[页面模板](/zh-hans/authoring/page-templates/)。 |
| `audiences` | 读者类别列表，例如 `["reader", "author"]`。目前仅检查格式，不影响结果。 |

同一页面匹配了两条指定不同类型的规则时，检查以 `AUTHORING_RULE_CONFLICT` 停止。请缩小路径匹配范围，让每页只对应一个类型。

## 在页面元数据中指定类型

可直接在页面开头的元数据中指定它的类型。此设置优先于 `docara.authoring.json` 中的规则：

```markdown
---
profile: how_to
---

# 如何发布网站
```

## 各类型的检查项

| 类型 | 用途 | 必需内容 |
| --- | --- | --- |
| `landing` | 章节入口及引导读者采取行动的页面 | 一个 `#` 标题、引言、至少两个 `##` 章节、一个链接或内容块 |
| `article` | 连贯地讲述一个主题 | 一个 `#` 标题、引言、至少一个 `##` 章节 |
| `tutorial` | 通过实例引导读者从零完成操作 | 一个 `#` 标题、含至少两个步骤的有序列表 |
| `how_to` | 解决一个实际问题 | 一个 `#` 标题、含至少两个步骤的有序列表 |
| `reference` | 提供准确、可查阅的事实 | 一个 `#` 标题、引言、表格、列表、代码或内容块 |
| `explanation` | 说明理由、设计和限制 | 一个 `#` 标题、引言、至少一个 `##` 章节 |

缺少必需内容时，`docara validate page` 返回 `PAGE_PROFILE_<PART>_MISSING`，例如 `PAGE_PROFILE_ORDERED_STEPS_MISSING`。每个受检页面还会得到 `PAGE_EDITORIAL_REVIEW_REQUIRED`，其中列出需要编辑判断的问题；程序不会回答这些问题。

```bash
php vendor/bin/docara validate page /zh-hans/start/ --json
```

`docara build` 完成后会输出一行文档质量分数和需要处理的页面数，网站仍然会生成。`docara qa report` 可查看详细报告，见[文档质量](/zh-hans/authoring/documentation-quality/)。

## 未设置类型时

如果页面元数据、规则和 `default_profile` 均未指定类型，Docara 会依据路径和正文推断类型。以下规则从上到下匹配，以首个匹配项为准：

| 特征 | 类型 |
| --- | --- |
| 任意目录中的 `index.md` | `landing` |
| 目录或文件名为 `tutorial`、`getting-started`、`quickstart` 或 `learn` | `tutorial` |
| 目录或文件名为 `how-to` 或 `howto` | `how_to` |
| 目录或文件名为 `reference`、`api` 或 `glossary` | `reference` |
| 目录或文件名为 `explanation`、`concepts` 或 `architecture` | `explanation` |
| 至少三个编号步骤 | `how_to` |
| 表格、列表和定义占正文行数的 60% 或以上 | `reference` |
| 其他情况 | `article` |

推断结果仅供参考。`docara validate page` 以 `PAGE_PROFILE_INFERRED` 提示类型及理由，缺失部分标为 `advisory`，不计入构建统计，也不会中止构建。如果推断正确，可把 `profile:` 写入页面元数据。要关闭推断，在 `docara.authoring.json` 中添加 `"infer_profiles": false`。

只有含 `docara.authoring.json` 的项目才会推断页面类型。没有该文件的旧网站仍按原方式构建。

## 按类型创建页面

`docara scaffold page` 会按指定类型创建页面，包括元数据、用于填写 `description` 的位置以及该类型所需的章节。

```bash
php vendor/bin/docara scaffold page --type=how_to --title="如何轮换密钥"
php vendor/bin/docara scaffold page guides/install --type=tutorial --title="安装"
```

省略地址时，命令会使用相应类型的目录（如有），如 `getting-started/`、`how-to/`、`reference/` 或 `explanation/`，并根据标题生成文件名。模板文字使用主语言：英文站用英语，俄文站用俄语，其他语言默认使用英语。新页面带 `draft: true`。替换提示文字并移除该行后，页面才会出现在网站上。与智能组件相同，使用 `--dry-run` 只生成计划。

## AI 助手说明

`docara init` 会在项目根目录生成 `AGENTS.md`，许多 AI 编程助手都会读取该文件。文件说明项目结构、页面类型及其必需内容、写作规则、创建新页的命令以及完工前要做的检查。可按项目需求修改。

如果已有 `AGENTS.md`，`init` 会保留它，并将新说明写入 `docs/AGENTS.docara.md`。请在现有的 `AGENTS.md` 中添加指向该文件的链接。

`docara capabilities --json` 的 `documentation_standard` 字段和 MCP 工具 `docara_authoring_standard` 也返回同一份标准。

## 文件错误

| 代码 | 原因与处理方法 |
| --- | --- |
| `AUTHORING_JSON_INVALID` | JSON 无效。请修正语法。 |
| `AUTHORING_SCHEMA_INVALID` | 文件内容不是对象。请以 `{"schema": "docara.authoring.v1", ...}` 开头。 |
| `SCHEMA_VALIDATION_FAILED` | 存在未知字段、无效的类型，或 `match` 路径以 `/` 开头或含有 `..`。请对照上表修正。 |
| `AUTHORING_FILE_UNSAFE` | 文件为符号链接或硬链接。请改用普通文件。 |
| `AUTHORING_RULE_CONFLICT` | 同一页面匹配了不同类型的规则。请缩小 `match` 范围。 |
| `AUTHORING_PROFILE_UNKNOWN` | 类型未知。请使用以上六种类型之一。 |

## 另请参阅

- [页面模板](/zh-hans/authoring/page-templates/)：指定同类页面的完整章节列表
- [页面元数据](/zh-hans/authoring/markdown/#页面元数据)：`profile` 键
- [入门模板与环境](/zh-hans/start/templates/)：按类型生成的骨架和 `AGENTS.md`
- [CLI 命令](/zh-hans/reference/cli/)：`scaffold page` 和 `validate page`
- [文档质量](/zh-hans/authoring/documentation-quality/)：0–100 分的评分和内容审查资料
- [文档时效性](/zh-hans/authoring/documentation-tracking/)
- [JSON 模式](/zh-hans/reference/schemas/)：`docara.authoring.v1` 模式
- [错误代码](/zh-hans/reference/errors/)
