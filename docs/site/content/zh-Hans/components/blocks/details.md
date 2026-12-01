---
description: 将补充说明放入折叠块，保持主要步骤简洁。
---

# 折叠块

折叠块会隐藏补充说明，直到读者主动展开。它适合详细解释和常见问题，让核心操作始终显示在页面上。

## 示例

:::example {label="折叠块"}
```markdown
:::details
## 构建完成后会怎样？

Docara 会生成一个无需服务器运行时即可浏览的静态站点。
:::
```
:::

## 标记语法

```markdown
:::details
## 简短的问题

回答或说明可以包含段落、列表和代码。
:::
```

- 块内第一行是 `##`、`###` 或 `####` 标题。标题会成为展开按钮的标签，不会出现在页面目录中。
- 标题下方至少要有一项内容。缺少标题或内容都会导致构建停止。

此组件基于 SIMAI Framework 的手风琴组件（`sf-accordion`）。

## 用法

### 外观

用 `layout` 设置折叠块的外观，内容含义保持不变。

:::example {label="折叠块外观"}
```markdown
:::details
## 细边框

默认外观，适合大多数情况。
:::

:::details {layout=surface}
## 填充背景

适合单独放置且需要突出显示的折叠块。
:::

:::details {layout=lines}
## 分隔线

适合连续排列多个问题。
:::

:::details {layout=lines}
## 另一个问题

相邻的块由线条分隔。
:::
```
:::

## 状态

### 初始展开

折叠块通常默认关闭。设置 `open=true` 可在页面加载时展开。仅当读者需要立即看到这段补充内容时才使用此设置。

:::example {label="已展开的折叠块"}
```markdown
:::details {open=true}
## 默认已展开

内容一开始就可见，读者也可以随时收起。
:::
```
:::

## 无障碍

- 标题是按钮。用 Tab 移入焦点，按 Enter 或空格展开或收起。
- 按钮与正文关联，通过 `aria-expanded` 告知屏幕阅读器当前的展开状态。
- 浏览器的页面内搜索能找到折叠内容，并会自动展开对应的块。
- 所有读者都需要看到的操作、错误和警告应保持可见。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `open` | `true`, `false` | `false` | 页面加载后是否立即展开。 |
| `layout` | `outline`, `surface`, `lines` | `outline` | `outline` 显示细边框，`surface` 使用填充背景，`lines` 在块之间显示分隔线。旧参数名 `view` 仍可用，但会产生警告。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [反向链接](../backlinks/)列出链接到此页的页面
- [提示框](../alert/)适合必须保持可见的信息
- [选项卡](../tabs/)适合并列选项
