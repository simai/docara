---
description: "文档质量报告 docara qa report 的代码：完整性、时效性、可查找性、可读性、可访问性及链接性 — 原因与修正方法。**处理方法：**"
tags: [质量, 评分, 错误]
---

# 文档质量错误

这些代码由 [`docara qa report`](/zh-hans/authoring/documentation-quality/)"生成。发现码位于每页的 `quality-report.json` 报告中，以及“优先修复”列表中。发现不会中断构建：“warning”表示读者很可能遇到问题，“advice”表示建议查看该页面。每项未完成的检查将扣除页面组 25 分（warning）或 10 分（advice）。

## 完整性

| 代码 | 等级 | 原因和处理方法 |
| --- | --- | --- |
| `QUALITY_PROFILE_PART_MISSING` | warning | 页面缺少其配置文件所需的部分，例如编号步骤。如果配置文件匹配，该级别为建议。**处理方法：** 添加该部分或设置合适的配置文件。详情请查看 `docara validate page <route>`。 |
| `QUALITY_TEMPLATE_MISMATCH` | warning | 页面不符合 `docara.authoring.json` 模板：缺少必需的分区、多余分区或顺序错误，缺少实时示例，或手动修改了生成的分区。**处理方法：** 将分区调整为模板规范，或在 `template_omit` 中明确列出被遗漏的分区，或重新运行生成分区的程序。详情请参见 `docara validate page <route>`，参见 [「页面模板」](/zh-hans/authoring/page-templates/)。 |
| `QUALITY_DESCRIPTION_MISSING` | warning | 没有在 front matter 或 `<page>.page.json` 文件中提供 `description`。构建过程不会从第一段中提取描述。**处理方法：** 请撰写一句说明读者将在页面上获得什么内容。 |
| `QUALITY_DESCRIPTION_LENGTH` | advice | 简短描述不超过40个字符，或长于160个字符。**处理方法：** 将描述放入所需长度的一句话中。 |
| `QUALITY_PAGE_STUB` | warning | 页面内少于80词（不含代码块）。**处理方法：** 补充内容，与相邻页面合并，或标注 `draft: true`。 |
| `QUALITY_PLACEHOLDER_LEFT` | warning | 页面上保留了来自 `docara scaffold page` 模板的提示文本。代码块内的文本不计入。**处理方法：** 用实际内容替换提示文本。 |
| `QUALITY_DRAFT_LINKED` | warning | 该页面指向一个 `draft: true` 的草稿，但网站上不存在该草稿。**处理方法：** 发布草稿或移除该链接。 |

## 时效性

| 代码 | 等级 | 原因和处理方法 |
| --- | --- | --- |
| `QUALITY_SOURCE_CHANGED` | warning | 页面的可追踪源在上次比对后已更改。仅支持 [文档追踪](/zh-hans/authoring/documentation-tracking/)。**处理方法：** 刷新页面，并通过 `docara documentation plan` 和 `apply` 确认比对。 |

## 可发现性

| 代码 | 等级 | 原因和处理方法 |
| --- | --- | --- |
| `QUALITY_NOT_IN_NAVIGATION` | advice | 网站的任何菜单都不指向页面。**处理方法：** 在菜单中显示页面，或在分区页面中提供链接。 |
| `QUALITY_NOT_IN_SEARCH` | advice | 搜索已启用，但页面未收录至搜索索引。**处理方法：** 删除 `search.indexed: false` 或通过 `quality.exclude` 排除该辅助页面。 |
| `QUALITY_ORPHAN_PAGE` | warning | 没有其他页面在其文本中引用了该页面。菜单中的链接不计入。语言首页不进行检查。**处理方法：** 在读者最先访问的页面中提供链接。 |
| `QUALITY_NO_RELATED_LINKS` | advice | 正文没有指向站内其他页面的链接，且没有“另请参阅”一节。**处理方法：** 在正文中添加链接，或添加“另请参阅”一节。 |
| `QUALITY_TOPIC_UNCLEAR` | advice | 该页面没有标签，且描述和首段内容均未重复任何长度为四字或以上的标题词汇——即使以其他形式也是如此。**处理方法：** 添加 `tags` 或在描述中提及标题主题。 |

## 可读性

| 代码 | 等级 | 原因和处理方法 |
| --- | --- | --- |
| `QUALITY_SENTENCES_LONG` | advice | 句子的平均长度超过 20 个词。行内代码算作一个词；表格文本以及用于枚举代码名称的段落（如图标清单）不参与统计。**处理方法：** 拆分长句，每个句子只表达一个意思。 |
| `QUALITY_SENTENCE_TOO_LONG` | advice | 建议长度超过40个词。与中等长度相同，表单和名称列表在代码中不计入。**处理方法：** 将其拆分为两个或三个部分。 |
| `QUALITY_PAGE_TOO_LONG` | advice | 页面中非代码部分超过2500个单词。**处理方法：** 按任务或主题划分页面。 |
| `QUALITY_NO_SUBHEADINGS` | advice | 超过600词且没有一个 `##` 分区。**处理方法：** 增加分区，使页面能够直观浏览。 |
| `QUALITY_HEADING_TOO_DEEP` | advice | 存在五级或六级标题。**处理方法：** 使用四个级别或划分页面。 |
| `QUALITY_LATIN_HEAVY` | advice | 用非拉丁文字以拉丁字母书写，且在非代码部分出现的单词比例超过25%。**处理方法：** 翻译或解释术语；文件名、字段和命令保持代码格式。 |
| `QUALITY_TERM_NOT_IN_GLOSSARY` | advice | 至少三个英文术语在文中出现两次或更多次，却没有收录在站点术语表中。source、output 和 title 等常见英文词不计为术语。此项检查仅在站点设有术语表时执行。**处理方法：** 在术语表中解释这些术语，或改为读者熟悉的表述。 |

## 无障碍

| 代码 | 等级 | 原因和处理方法 |
| --- | --- | --- |
| `QUALITY_IMAGE_ALT_MISSING` | warning | 图片没有替代文本。**处理方法：** 写出图片内容：`![构建流程图](scheme.png)` |
| `QUALITY_LINK_TEXT_GENERIC` | warning | 链接文本未说明其指向的位置：“这里”、“此处”、“了解更多”、“点击此处”——或根本没有。 **处理方法：** 说明该链接的目的：`[发布站点](/zh-hans/build/publish/)` |
| `QUALITY_HEADING_ORDER` | warning | 页面不以一个标题 `#` 开始，或包含多个这样的标题。**处理方法：** 在页面开头保留一个标题 `#`。 |
| `QUALITY_HEADING_LEVEL_SKIPPED` | warning | 标题层级错误，例如在 `##` 之后出现 `####`。**处理方法：** 每次只降低一个层级。 |
| `QUALITY_TABLE_HEADER_MISSING` | warning | 表格中没有标题行。**处理方法：** 添加第一行以包含各列的名称。 |
| `QUALITY_LANG_MISSING` | warning | 已构建的页面缺少 `lang` 属性或该属性与页面语言不符。**处理方法：** 检查 `docara.json` 中页面的语言设置：构建会从该文件中读取 `lang` 值。 |

## 链接

| 代码 | 等级 | 原因和处理方法 |
| --- | --- | --- |
| `QUALITY_LINK_BROKEN` | warning | 文本中的链接指向构建中不存在的页面或文件，或超出网站范围。**处理方法：** 修正地址或返回页面。 |
| `QUALITY_ANCHOR_MISSING` | warning | 链接指向了目标页面中不存在的锚点 `#…`。**处理方法：** 参考现有的标题。重命名的标题会更新其锚点。 |

## 命令自身的错误

| 代码 | 原因和处理方法 |
| --- | --- |
| `QUALITY_BUILD_MISSING` | 没有完整的构建可供检查：在 `build_<env>/_docara/` 目录中缺少 `page-metadata.json`。**处理方法：** 运行 `docara build <env>` 时不要使用 `--page` 参数，并再次生成报告，使用相同的 `--env`。 |
| `QUALITY_ENVIRONMENT_INVALID` | 环境名称在 `--env` 中包含不合法的字符。**处理方法：** 使用字母、数字、`_` 和 `-`，如 `docara build` 中所示。 |
| `QUALITY_MIN_SCORE_INVALID` | `--min-score` — 不是 0 到 100 之间的整数。**处理方法：** 请输入一个数字，例如 `--min-score=80`。 |
| `QUALITY_TOP_INVALID` | `--top` — 不是整数。**处理方法：** 请指定一个数字，例如 `--top=15`。 |
| `QUALITY_OUTPUT_UNSAFE` | 目录 `build_<env>.docara` 或报告文件——符号链接或不是目录，或记录未创建。**处理方法：** 删除链接并重新运行构建。 |
| `QUALITY_SCORE_BELOW_MINIMUM` | 严格模式：评分低于 `--min-score` 或 `quality.min_score`。命令将退出并返回代码 1。**处理方法：** 修复“优先修复”项或降低阈值。 |

## 另请参阅

- [文档质量](/zh-hans/authoring/documentation-quality/) — 评估方式
- [页面配置文件](/zh-hans/authoring/page-profiles/)
- [错误代码](/zh-hans/reference/errors/)
