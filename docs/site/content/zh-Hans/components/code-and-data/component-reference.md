---
description: 构建时根据清单生成组件属性、事件、方法、CSS 变量和无障碍信息，并使用语言词典翻译。
---

# 组件参考

组件参考展示标签、属性、事件、方法、CSS 变量和无障碍信息。构建时从组件清单读取这些数据，因此页面与发布的组件一致。通常将该块放在组件页面的“参数”或“参考”标题下方。

## 示例

:::example {label="组件参考"}
```markdown
:::component_reference {component=demo-counter}
:::
```
:::

## 标记语法

```markdown
:::component_reference {component=sf-view-table}
:::
```

- 块内留空，由构建过程生成内容。
- `component` 指定组件标签。构建过程在项目的 `components/` 目录中查找 `components/<folder>/smart.manifest.json` 及可选的 `components/<folder>/component.json`。目录名为去掉 `sf-` 前缀的标签。例如 `sf-view-table` 位于 `components/view-table/`，`demo-counter` 位于 `components/demo-counter/`。SIMAI Framework 及其组件集发行版中的 `smart/` 目录采用同一结构，可直接复制。
- 清单中的 `custom_element` 必须与标签匹配，否则构建停止。

```text
docara.json
components/
  view-table/
    smart.manifest.json
    component.json
content/
  ru/
    lang.json
    component-reference.json
```

## 参考内容

| 部分 | 数据来源 |
| --- | --- |
| `overview` | 标签以及清单的 `summary`、`id`、`version` 和 `lifecycle` |
| `attributes` | `inputs.properties` 提供类型或允许值、默认值及 `description`；必填属性来自 `inputs.required` |
| `events` | `events` 中的 `payload` 提供 `detail` 数据，`summary` 提供说明；带 `alias_of` 的旧名称列于表格下方 |
| `methods` | `methods` 中的参数、`returns` 和 `summary` |
| `css` | `component.json` 中的 `css-variables` 提供名称和类型 |
| `accessibility` | `accessibility` 提供角色、无障碍名称、按键及焦点信息 |

如果说明只重复名称，例如 “Public runtime method reset.”，则不显示。即使清单中缺少某一节，该节仍会保留，并提示清单未声明此内容。

## 用法

### 只显示部分参考内容

用 `sections` 选择要显示的部分及其顺序。指定多个部分时，除 `overview` 外每部分都有三级标题。只指定一个部分时不自动添加标题，由页面作者提供。

:::example {label="仅显示事件"}
```markdown
:::component_reference {component=demo-counter sections=events}
:::
```
:::

## 翻译

清单文字使用英语。要使用页面的语言显示参考内容，请将 `component-reference.json` 放在该语言的内容目录中，与 `lang.json` 同级：

```json
{
    "schema": "docara.component_reference.v1",
    "strings": {
        "The current value.": "当前值。",
        "css:--demo-counter-gap": "输入框与按钮之间的间距。"
    }
}
```

- 键是清单中的完整原文，值是译文。译文中用反引号表示代码。
- `component.json` 中的 CSS 变量没有面向读者的说明，可在词典中用 `css:<变量名>` 提供。未提供词典时说明列为空。
- 没有词典的语言直接显示清单原文。
- 每次构建都会检查词典。区块使用的字符串缺少翻译时，构建会停止并报告 `COMPONENT_REFERENCE_TRANSLATION_MISSING`，同时列出首批缺失项。如果词典中留有全站所有区块都不再使用的字符串，完整构建会报告 `COMPONENT_REFERENCE_TRANSLATION_STALE`。请移除旧项或按新的清单文本更新。单页构建只检查当前页，因此无法检测过时项。

“属性”“默认值”“说明”等参考标签使用 [`lang.json`](/zh-hans/reference/lang-json/) 中的 `reference.*` 键，可自行替换。

## 无障碍

- 属性、事件、方法和 CSS 变量使用带列标题的普通表格。
- 标签、契约和无障碍信息使用定义列表，屏幕阅读器可以成对读出名称和值。
- 各部分标题会出现在页面目录中。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `component` (必填) | 字符串 | — | 要显示参考的组件标签，例如 `sf-view-table`。从 `components/<folder>/` 读取清单。 |
| `sections` | 字符串 | `overview,attributes,events,methods,css,accessibility` | 要显示的部分及其顺序，用逗号分隔。可选 `overview`、`attributes`、`events`、`methods`、`css` 和 `accessibility`。省略时显示全部。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [页面和 Markdown 错误](/zh-hans/reference/errors/content/)
- [lang.json 界面字符串](/zh-hans/reference/lang-json/)
