---
description: 在同一网格中以文字、链接和图片展示产品、合作伙伴或参与者。
---

# 标志与参与者

标志块可以紧凑地展示一组产品、合作伙伴或参与者。每项可以是文字、链接或图片。

## 示例

:::example {label="标志"}
```markdown
:::logos
- [![SIMAI](../../../assets/simai.svg)](https://simai.io/)
- ![Docara](../../../assets/docara-mark.svg)
- SIMAI Effects
:::
```
:::

## 标记语法

```markdown
:::logos
- 第一位参与者
- [第二位参与者](https://example.com/)
- ![第三位参与者](../../../assets/logo.svg)
:::
```

- 块内只放一个无序列表，不使用嵌套列表，也不放置其他文字。
- 列表应包含两至十二项。每项是一个简短的段落，仅包含文字、链接或图片。
- 此块的错误见错误参考中的[落地页区块](/zh-hans/reference/errors/content/#着陆页内容块)。

## 用法

### 色调

`tone=muted` 降低标志的视觉强调，使其不与主要内容争夺注意力。标签仍然可见。

:::example {label="弱化显示的标志"}
```markdown
:::logos {tone=muted}
- [SIMAI](https://simai.io/)
- [GitHub](https://github.com/)
- [文档](../../)
:::
```
:::

### 列数

无需设置列数：手机显示两列，平板三列，宽屏六列。

## 无障碍

- 标志行以列表呈现，屏幕阅读器会读出项目数。
- 图片的替代文本应写明产品或参与者名称，例如 `![SIMAI](…)`。没有描述的标志无法通过屏幕阅读器识别。
- 每项只放一个标志。较长的说明应另写在相邻正文中。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `tone` | `default`, `muted` | `default` | `muted` 弱化标志的视觉效果，以免突出于主要内容。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [落地页区块](../../layout/landing-blocks/)
- [首屏](../../layout/hero/)
- [插图](../figure/)
