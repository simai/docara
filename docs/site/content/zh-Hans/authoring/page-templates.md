---
description: 在 docara.authoring.json 中为同类页面指定精确的章节列表，验证页面、从模板生成页面并维护自动生成的章节。
---

# 页面模板

页面模板为同类页面指定一致的章节结构，包括应有哪些 `##` 章节、排列顺序以及哪些必填。读者可在各个参考页面的相同位置找到同类信息，作者和 AI 助手也能用相同的方式编写新页面。

[页面类型](/zh-hans/authoring/page-profiles/)用于区分参考资料等页面，并检查一般特征，如有无表格或列表。模板进一步指定每个章节的标题。模板可以关联一个页面类型，由该模板创建的页面也会获得该类型。

模板是可选的。没有页面使用模板时，Docara 不会进行额外检查。

## 示例

以下模板定义组件页面的结构，规则将其应用于 `components/` 目录下的所有页面：

```json
{
  "schema": "docara.authoring.v1",
  "templates": {
    "component": {
      "description": "组件参考页。",
      "profile": "reference",
      "sections": [
        {"id": "example", "heading": "示例", "required": true, "example": true},
        {"id": "markup", "heading": "标记", "required": true,
         "hint": "最简有效标记和必需部分。"},
        {"id": "variants", "heading": "变体", "example_per_subsection": true},
        {"id": "accessibility", "heading": "无障碍访问", "required": true},
        {"id": "classes", "heading": "类", "required": true, "generated": true},
        {"id": "see-also", "heading": "另请参阅"}
      ]
    }
  },
  "rules": [
    {"match": "components/**", "template": "component"}
  ]
}
```

套用此模板的页面以一个 `#` 标题和简短引言开头，随后是 `## 示例`、`## 标记` 等章节。“变体”和“另请参阅”可省略，其他章节均为必填项。

## 模板字段

| 字段 | 作用 |
| --- | --- |
| `templates` | 项目的模板集合。键为模板 ID，可用小写拉丁字母、数字、下划线和连字符。 |
| `description` | 模板用途，帮助 AI 助手选择模板。 |
| `profile` | 由此模板生成的页面类型。页面元数据或规则中的 `profile` 优先。 |
| `other_sections` | `true` 允许模板外的 `##` 章节。默认值为 `false`，出现额外章节会产生诊断。 |
| `sections` | 按顺序排列的章节。 |
| `sections[].id` | 章节的永久 ID，供 `template_omit` 引用。 |
| `sections[].heading` | `##` 标题文字。可以是各语言共用的字符串，也可以是按语言区分的对象，如 `{"zh-Hans": "示例", "en": "Example"}`。 |
| `sections[].required` | `true` 表示此章节必填。 |
| `sections[].example` | `true` 表示此章节需要可交互的 `:::example`。 |
| `sections[].example_per_subsection` | `true` 表示此章节的每个 `###` 标题下都要有可运行的示例，分别演示对应的变体或状态。 |
| `sections[].generated` | `true` 表示此章节由项目程序生成，详见[自动生成的章节](#自动生成的章节)。 |
| `sections[].hint` | 本节写作提示，创建新页面时插入为注释。 |

## 如何选择页面模板

按以下顺序选择模板，使用第一个匹配项：

1. 页面元数据中的 `template`。
2. `rules` 中路径匹配且含有 `template` 的规则。

同一页面匹配了指定不同模板的规则时，检查以 `AUTHORING_RULE_CONFLICT` 停止。一条规则可同时指定 `profile` 和 `template`。

```markdown
---
template: component
---

# 按钮
```

如果页面有意省略某节，例如组件没有专有的类，请在 `template_omit` 中列出该章节的 ID：

```markdown
---
template_omit: [classes]
---
```

## docara validate page 的检查项

`docara validate page` 将页面中的 `##` 章节与模板对比，每种差异各有一个诊断代码。代码块内的标题不参与比较，标题末尾的 `{#id}` 锚点也不会影响比较。

| 代码 | 问题 |
| --- | --- |
| `PAGE_TEMPLATE_SECTION_MISSING` | 缺少必填章节。 |
| `PAGE_TEMPLATE_SECTION_UNKNOWN` | 章节未列入模板，且未启用 `other_sections`。 |
| `PAGE_TEMPLATE_SECTION_ORDER` | 章节顺序不符。 |
| `PAGE_TEMPLATE_EXAMPLE_MISSING` | 标记为 `example` 的章节缺少可运行示例。 |
| `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | 标记为 `example_per_subsection` 的章节内有 `###` 小节缺少可运行示例。 |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | 自动生成的章节在生成区段以外含有文字。 |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | 模板没有定义该页面语言的标题。这是一条提示，该语言的页面会跳过检查。 |

与类型检查的诊断一样，这些问题不会中断构建。`docara qa report` 会将它们合并为一项 `QUALITY_TEMPLATE_MISMATCH`，并降低页面的完整性分数。

```bash
php vendor/bin/docara validate page /zh-hans/components/inline/button/ --json
```

## 从模板创建页面

`docara scaffold page --template` 会按模板中的顺序创建包含全部章节的页面：

```bash
php vendor/bin/docara scaffold page components/inline/badge --template=component --title="徽章"
```

新页面包含：

- 页面元数据中的 `template`、模板的类型和 `draft: true`；
- 引言和各章节中的提示文字；
- 以 HTML 注释形式插入的 `hint`，不会显示在网站上；
- 自动生成章节中的空生成区段；
- 在需要可运行示例的位置添加示例的提示。

替换提示文字、添加示例并移除 `draft: true`。`docara qa report` 可找出页面遗漏的提示文字。一个页面只能选择模板或[文档数据源](/zh-hans/authoring/documentation-tracking/)中的一种创建方式。

## 自动生成的章节

这类章节由项目程序写入，例如从 CSS 提取的类表或从清单生成的 API 参考。要修改内容，应修改源代码或生成程序。

程序在两个标记之间写入内容，每个标记各占一行：

```markdown
## 类

<!-- docara:generated -->
| 类 | CSS |
| --- | --- |
| `sf-button` | `display: inline-flex` |
<!-- /docara:generated -->
```

如果整个章节都由程序生成，章节标题也可以放在标记内。这些标记适用于所有页面。生成区段不影响翻译时效性，必须由程序分别为各语言重新生成。标记不成对时，检查以 `PAGE_TEMPLATE_GENERATED_REGION_INVALID` 停止。

## 文件错误

| 代码 | 原因与处理方法 |
| --- | --- |
| `AUTHORING_TEMPLATE_UNKNOWN` | 规则、页面元数据或 `--template` 指定的模板不在 `templates` 中。请修正 ID 或添加模板。 |
| `AUTHORING_TEMPLATE_INVALID` | 两个章节使用同一 ID 或标题，或自动生成的章节要求可运行示例。请使用不同的 ID 和标题；在生成的章节中，应由程序写入示例。 |
| `AUTHORING_RULE_INVALID` | 规则既无 `profile` 也无 `template`。请添加其中一项或移除规则。 |
| `AUTHORING_TEMPLATE_OMIT_INVALID` | `template_omit` 中的 ID 不属于该页面的模板。请填写模板的章节 ID。 |

## 另请参阅

- [页面类型](/zh-hans/authoring/page-profiles/)：页面类型和 `docara.authoring.json`
- [页面元数据](/zh-hans/authoring/markdown/#页面元数据)：`template` 和 `template_omit` 键
- [文档质量](/zh-hans/authoring/documentation-quality/)：0–100 分的评分
