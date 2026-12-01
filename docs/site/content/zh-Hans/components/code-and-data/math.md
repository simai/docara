---
description: 在行内或独立区块中编写 TeX 公式，并为屏幕阅读器提供标签。
---

# 数学公式

数学块用于显示 TeX 公式，适合短表达式和独立公式。对于较长的推导，可以分成多个公式块，并在块之间解释各个步骤。

## 示例

:::example {label="公式"}
```markdown
:::math {label="勾股定理"}
a^2 + b^2 = c^2
:::
```
:::

## 标记语法

```markdown
:::math {label="圆的面积"}
S = \pi r^2
:::
```

- 块内只写 TeX 公式，不需要 `$` 分隔符。
- 空块会导致构建停止，并报告 `MARKDOWN_MATH_SOURCE_REQUIRED`。

构建时不解析 TeX，只将公式源码保存在页面中。浏览器使用 KaTeX 渲染公式。Docara 自带该库，且仅在含公式的页面加载，无需连接外部网络。

## 用法

### 显示方式

`display=block` 将公式独立成行，`display=inline` 将公式紧凑地嵌入正文。

:::example {label="行内公式与块级公式"}
```markdown
:::math {display=inline label="勾股定理"}
a^2 + b^2 = c^2
:::

:::math {display=block label="从零到无穷大的积分"}
\int_0^\infty e^{-x}\,dx = 1
:::
```
:::

## 状态

### 禁用 JavaScript 时

禁用脚本后，读者看到的是以等宽字体显示的 TeX 源码。

## 无障碍

- 公式元素具有 `math` 角色。屏幕阅读器会读出 `label` 提供的名称。
- 标签应说明公式含义，例如“勾股定理”，而不是逐字朗读“a 平方加 b 平方”。
- 省略 `label` 时会得到一个通用名称，俄语页面使用本地化名称，其他语言页面使用 “Mathematical formula”。请为每个公式提供具体标签。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `display` | `inline`, `block` | `block` | `block` 让公式独立成行，`inline` 在正文内显示。 |
| `label` | 字符串 | `Mathematical formula` | 屏幕阅读器使用的公式说明。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [图表](../diagram/)
- [代码](../code/)
