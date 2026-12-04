---
description: 按指定比例将文字和区块分栏，或让单个区块比页面正文更窄。
---

# 分栏与宽度

分栏适合并排展示文字与代码、问题与参考资料、摘要与细节等内容。`:::container` 可让单个区块比正文更窄，例如在中间放置一个行动号召。

这两种块都根据自身宽度调整布局，不依赖窗口宽度。因此同一段标记可以用于两侧都有菜单的文档正文、全宽落地页或另一个块内。

## 示例

:::example {label="1:2 分栏"}
```markdown
:::columns {ratio=1/2 gap=4 align=start}
### 版本 1.10

本次更新的变化。

---

- 新增“状态”列
- 可在列表旁打开记录
- 改进长列表的性能
:::
```
:::

## 标记语法

```markdown
:::columns {ratio=2/1}
第一栏可以包含任意 Markdown。

---

第二栏。
:::
```

- 栏之间用单独一行 `---` 分隔，前后各留一个空行。
- 每块可包含两至四栏。栏内允许普通 Markdown、卡片、提示框、步骤和折叠块。外层块要多用一个冒号，例如 `::::columns` 包裹 `:::details`。
- 如果可用宽度不足，各栏会按原顺序纵向排列。

## 用法

### 宽度比例

`ratio` 从左到右指定各栏的比例。`2/1` 表示左栏宽度是右栏的两倍，`1/1/1` 表示三栏等宽。比例的项数必须与栏数相同；未指定时各栏等宽。

:::example {label="按 3:1 排列文字与注释"}
```markdown
:::columns {ratio=3/1 align=center}
记录面板的默认宽度。

---

**52 个字符**
:::
```
:::

### 栏内嵌套块

栏内可以放置[折叠块](/zh-hans/components/blocks/details/)、[卡片](/zh-hans/components/layout/card/)、[提示框](/zh-hans/components/blocks/alert/)、[插图](/zh-hans/components/images-and-files/figure/)或[步骤](/zh-hans/components/blocks/steps/)。此时外层块比内层块多用一个冒号。

:::example {label="并排展示问题与说明"}
```markdown
::::columns {ratio=2/1}
### 常见问题

:::details {layout=lines}
### 服务器需要 Node.js 吗？

不需要。仅构建阶段需要 Node.js，构建结果是静态站点。
:::

:::details {layout=lines}
### 可以制作落地页吗？

可以。使用 `landing` 预设可以移除文档菜单。
:::

---

:::card
### 要点

Docara 3 采用 Apache 2.0 许可证。
:::
::::
```
:::

### 何时堆叠

`fold` 决定何时将各栏上下排列。按块宽度计算：`sm` 为小于 32rem，`md` 为小于 44rem，`lg` 为小于 60rem，`none` 表示始终并排。默认两栏在 `md` 处堆叠，三栏或四栏在 `lg` 处堆叠。

:::example {label="始终并排的三栏"}
```markdown
:::columns {ratio=1/1/1 fold=none gap=1}
**Markdown**

---

**JSON**

---

**HTML**
:::
```
:::

### 间距与对齐

`gap` 使用 SIMAI Framework 的间距刻度，接受 `0` 到 `8`，默认为 `2`。`align` 设置垂直对齐：`start` 顶部、`center` 居中、`end` 底部、`stretch` 拉伸到行高。

## 区块宽度

`:::container` 可以缩小区块相对于正文的宽度。`width` 接受 `1/4`、`1/3`、`1/2`、`2/3`、`3/4` 或 `full`。`align` 可为 `start`、`center` 或 `end`；`1/3`、`1/2` 和 `2/3` 可居中。可用宽度小于 44rem 时，占满整栏。

:::example {label="半宽居中"}
```markdown
:::container {width=1/2 align=center}
**从一条命令开始。** 其余工作交给 Docara。
:::
```
:::

:::example {label="从行首占三分之二宽"}
```markdown
:::container {width=2/3}
适合不需占满整行的章节说明或备注。
:::
```
:::

以字符为单位的宽度（`width=44`、`width=64`）有待 SIMAI Framework 提供相应的文本宽度刻度。

## 无障碍

- 分栏和容器宽度只控制布局。读者和屏幕阅读器仍按源码顺序从左向右阅读。
- 请勿为了视觉布局打乱顺序，窄屏上的内容会按原顺序纵向排列。
- 栏内使用普通页面标题，并保持标题级别连续。

## 参数

<!-- docara:component-parameters:start -->

### `:::columns`

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `ratio` | `1/1`, `2/1`, `1/2`, `3/1`, `1/3`, `3/2`, `2/3`, `1/1/1`, `2/1/1`, `1/2/1`, `1/1/2`, `1/1/1/1` | — | 各栏在宽屏上从左到右的宽度比例。`2/1` 表示左栏为右栏的两倍，比例项数必须与栏数一致。省略时等宽，在手机上纵向排列。 |
| `gap` | `0`, `1`, `2`, `3`, `4`, `5`, `6`, `7`, `8` | `2` | 栏间距，使用 SIMAI Framework 的 `0` 至 `8` 间距刻度。 |
| `fold` | `sm`, `md`, `lg`, `none` | — | 按块宽度决定堆叠时机：`sm` 小于 32rem，`md` 小于 44rem，`lg` 小于 60rem，`none` 不堆叠。默认两栏使用 `md`，三栏和四栏使用 `lg`。 |
| `align` | `start`, `center`, `end`, `stretch` | — | 垂直对齐：`start` 为顶部，`center` 为居中，`end` 为底部，`stretch` 拉伸到行高。 |

### `:::container`

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `width` (必填) | `1/4`, `1/3`, `1/2`, `2/3`, `3/4`, `full` | — | 相对于正文栏的宽度，可用 `1/4`、`1/3`、`1/2`、`2/3`、`3/4` 或 `full`（全宽）。小于 44rem 时占满整栏。 |
| `align` | `start`, `center`, `end` | `start` | 指定区块的位置：`start` 为行首，`center` 为居中（适用于 `1/3`、`1/2`、`2/3`），`end` 为行尾。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [网格](../grid/)适合排列多个等宽卡片
- [页面布局](../../layout/)介绍块下方的间距 `space`
- [落地页区块](../landing-blocks/)
