---
description: 了解 docara qa report 的检查项、0 到 100 分的评分方法、CI 严格模式以及人工内容审查。
tags: [quality, score, check, report, ci, ai]
profile: reference
---

# 文档质量

`docara qa report` 检查已构建的网站，为文档给出 0 到 100 分的评分，并列出需要处理的页面和建议的修复顺序。`docara qa review-packet` 汇集需要人或 AI 助手判断的问题：内容是否准确、表述是否清楚、读者能否按说明完成任务。

两条命令都可离线运行，不修改页面。Docara 本身不调用 AI。同一网站在相同的输入下会得到相同的分数。

## 运行检查

先构建网站，再对同一份构建产物运行报告：

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
php vendor/bin/docara qa report --env=production --html --top=15
```

| 选项 | 用途 |
| --- | --- |
| `--env` | 检查 `build_<env>/` 对应的环境。默认值与 `docara build` 相同，均为 `local`。 |
| `--top` | “优先修复”列表的条目数，默认为 10。 |
| `--html` | 额外生成 HTML 报告。 |
| `--min-score` | 启用严格模式：低于指定分数时命令失败。 |
| `--json` | 以 JSON 格式输出结果。 |

报告写入构建目录旁的 `build_production.docara/quality-report.json`，使用 `--html` 时还会写入 `build_production.docara/quality-report.html`。这两个文件不会发布到网站。

示例输出：

```text
Documentation quality: 93/100 — 102 page(s) scored, 48 need attention, 15 skipped.

  completeness   83
  freshness      n/a (documentation tracking off)
  findability    93
  readability    95
  accessibility  100
  links          100

Fix first:
  1. +0.07  /zh-hans/components/images-and-files/figure/  QUALITY_DESCRIPTION_MISSING
       No description in front matter or in the page file. Add description: one sentence about what the reader gets from the page.

Biggest gains by check (fixed on every page):
  +2.86  QUALITY_DESCRIPTION_MISSING on 42 page(s)

Report (json): build_production.docara/quality-report.json
```

项目含 `docara.authoring.json` 时，`docara build` 在构建结束后输出一行评分：

```text
Documentation quality: 93/100, 48 page(s) need attention (docara qa report --env=production).
```

若没有该文件，构建输出和以前一样。构建本身不会因分数过低而停止。

## 检查内容

检查分为六组。每项检查都有稳定的代码、级别和修复建议。“warning”表示问题很可能妨碍读者，“advice”表示建议编辑留意。

| 组别 | 检查内容 |
| --- | --- |
| 完整性 | 页面包含其类型要求的部分；`description` 长度为 40–160 个字符；正文至少 80 词；没有遗留 `scaffold page` 的模板提示，也没有指向草稿的链接。 |
| 时效性 | 自上次审查以来，页面跟踪的数据源没有更改。仅在启用[文档跟踪](/zh-hans/authoring/documentation-tracking/)时检查。 |
| 可发现性 | 菜单和搜索包含本页，有其他页面链接到它；页面含出站链接或“另请参阅”一节；有标签，或标题中的词也出现在描述或第一段。 |
| 可读性 | 平均每句不超过 20 词，单句不超过 40 词。全文不超过 2500 词；超过 600 词时包含 `##` 小节；没有五级或六级标题。对非拉丁文字语言，拉丁文字词语所占比例不超过 25%。英语术语在网站术语表中有解释。 |
| 无障碍访问 | 图片有替代文本（`alt`）；链接文字说明目的地；页面以唯一的 `#` 标题开头，标题层级连续；表格有表头；页面已声明语言。 |
| 链接 | 链接指向构建中实际存在的页面或文件；目标页面包含所引用的 `#…` 锚点。 |

完整的代码、原因和处理方法见[文档质量错误](/zh-hans/reference/errors/quality/)。

字数仅从正文统计，跳过代码块、可运行示例和按钮。拉丁文字比例只对俄语、乌克兰语、汉语等使用其他文字的语言计算。Docara 识别 `glossary.md` 及两个分别表示“术语表”和“词典”的俄语文件名。使用其他名称时，请在 `quality.glossary` 中指定页面地址。术语指正文中至少出现两次的小写拉丁字母词。Docara 等专名、JSON 等缩写，以及 source、output、title 等常用英语词不计为术语。单复数视为同一术语：术语表中有 asset 时，也算解释了 assets。

如果标题中至少一个长度不小于四个字母的词以任一词形出现在描述或第一段，就算已点明主题。例如英文标题“Update errors”与正文中的“error codes”可以匹配。带连字符的词按组成部分比较。若标题没有超过三个字母的词，如“API”，则跳过此检查。

网站已通过 `noindex` 主动从搜索中排除的页面不参与评分。

## 评分方法

每个网站均使用以下公式：

1. 每页的每组初始为 100 分。未通过一项 warning 扣 25 分，advice 扣 10 分。同一问题在页面上出现多次也只扣一次。每组最低为 0 分。
2. 页面得分是各组的加权平均：完整性 25、时效性 10、可发现性 20、可读性 15、无障碍访问 15、链接 15。不适用的组不参与计算，例如未启用跟踪时的时效性；其余权重保持原有比例。
3. 全站各组得分和总分均为所有参与页面的算术平均值。

例如，某页缺少描述（完整性 warning），且主题不清楚（可发现性 advice）。完整性为 75 分，可发现性为 90 分，其余组为 100 分。如果没有启用跟踪，权重总和为 90，页面得分为 (25 × 75 + 20 × 90 + 15 × 100 × 3) / 90 ≈ 91。

页面只要有一项 warning 级检查未通过，就归入“需要处理”。

## 如何确定修复顺序

报告会计算单独修复每个问题后，全站得分可提高多少。“Fix first”按增分从高到低排序。同分时优先列出 warning，其次优先列出被更多页面引用的页面。

下方的“Biggest gains by check”表示在所有页面上修复同一项检查能提高多少分，适合用来安排批量修订。

## 在 CI 中使用严格模式

默认情况下，报告仅提供建议。可设置最低分数，使未达标的 CI 检查失败：

```bash
php vendor/bin/docara qa report --env=production --min-score=80
```

也可以在 `docara.authoring.json` 中统一设置：

```json
{
  "schema": "docara.authoring.v1",
  "quality": {
    "min_score": 80,
    "glossary": "/zh-hans/reference/glossary/",
    "exclude": ["examples/**"]
  }
}
```

| 字段 | 用途 |
| --- | --- |
| `quality.min_score` | 最低分数（0–100）。低于此值时，`qa report` 以状态码 1 退出并报告 `QUALITY_SCORE_BELOW_MINIMUM`。`--min-score` 选项优先。 |
| `quality.glossary` | 术语表页面地址。文件名与默认名称不同时填写。 |
| `quality.exclude` | 不参与评分的页面，例如内部演示页。路径相对于语言目录，和 `rules` 一样，`*` 表示名称的一部分，`**` 表示任意层目录。 |

## 内容审查

程序无法判断页面事实是否正确。`docara qa review-packet` 会为人工或 AI 助手准备审查资料：

```bash
php vendor/bin/docara qa review-packet /zh-hans/start/quick-start/ --env=production
php vendor/bin/docara qa review-packet --env=production
```

提供地址时只检查一个页面，省略地址时覆盖全站。审查资料写入 `build_production.docara/review-packets/`，包括供程序使用的 JSON 和方便阅读的 Markdown。其中包含：

- 每页四个问题：内容是否符合来源、读者是否能看懂、是否解决了目标问题、示例是否能运行；
- 与页面类型相关的问题，例如操作指南会询问“是否在第一步之前说明了所有前提条件？”；
- 页面正文、类型、`audiences` 中列出的读者及跟踪的数据源；
- 最近一次 `qa report` 发现的问题；
- 答案格式：问题、结论（`pass`、`fail` 或 `unsure`）、引文和修复建议。

`docara init` 创建的 `AGENTS.md` 要求 AI 助手对每个修改过的页面运行 `qa report` 和 `qa review-packet`。也可通过 MCP 使用 `docara_qa_report` 和 `docara_qa_review_packet` 工具。

## 报告的检查范围之外

- 外部链接：检查在离线环境下运行。
- 事实和示例的正确性：通过内容审查资料核实。
- 样式和布局：使用浏览器检查 `docara qa smart`、`region` 和 `layout`，详见 [CLI 命令](/zh-hans/reference/cli/#qa)。

## 另请参阅

- [页面类型](/zh-hans/authoring/page-profiles/)：各类页面的必需内容
- [文档时效性](/zh-hans/authoring/documentation-tracking/)：时效性检查的数据源
- [文档质量错误](/zh-hans/reference/errors/quality/)：全部检查代码
- [CLI 命令](/zh-hans/reference/cli/#qa)：`qa report` 和 `qa review-packet` 的选项
- [验证构建产物](/zh-hans/build/verify/)
