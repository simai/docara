---
description: 在正文中添加表示状态、版本或类别的简短徽标，并设置其外观、颜色和大小。
---

# 徽标

徽标是用来标注状态、版本或类别的行内短标签。需要读者一眼看到一两个词时，可以使用徽标。

## 示例

:::example {label="徽标"}
```markdown
组件已就绪 :badge[新增]{variant=tonal scheme=primary size=1}
```
:::

## 标记语法

```markdown
:badge[标签文字]{scheme=success}
```

- 在方括号中填写标签文字，在花括号中填写参数。所有参数均可省略。
- 可以在段落、列表项、表格单元格和标题中插入行内徽标。
- 如果一个段落中只有徽标，它们会排成一行，在空间不足时自动换行，并保持均匀间距。

此组件基于 SIMAI Framework 的徽标（`sf-badge`）。

## 用法

### 外观

用 `variant` 控制徽标的醒目程度。

:::example {label="徽标外观"}
```markdown
:badge[实心]{variant=main size=1}
:badge[浅色背景]{variant=tonal size=1}
:badge[描边]{variant=outline size=1}
```
:::

### 颜色

用 `scheme` 从 SIMAI Framework 调色板中选择主色、辅助色、中性色或状态色。

:::example {label="徽标颜色"}
```markdown
:badge[主色]{scheme=primary size=1}
:badge[次色]{scheme=secondary size=1}
:badge[第三色]{scheme=tertiary size=1}
:badge[中性色]{scheme=neutral size=1}
:badge[信息]{scheme=info size=1}
:badge[成功]{scheme=success size=1}
:badge[警告]{scheme=warning size=1}
:badge[错误]{scheme=danger size=1}
:badge[表面文字色]{variant=main scheme=on-surface size=1}
```
:::

### 大小

用 `size` 选择 SIMAI Framework 的尺寸档位。默认尺寸较小，适合嵌入正文。

:::example {label="徽标大小"}
```markdown
:badge[1/3]{size=1/3}
:badge[1/2]{size=1/2}
:badge[1]{size=1}
```
:::

### 名称和值

`value` 为标签添加第二段文字，构成“名称 │ 值”，例如软件包及其版本号。两者之间有一条与文字等高的细竖线。整组内容不会从中间换行；过长的名称会显示省略号，值仍完整显示。省略 `value` 时显示普通徽标。

:::example {label="带名称和值的徽标"}
```markdown
:badge[@simai-studio/view]{value=1.19.1 variant=outline scheme=neutral size=1}
:badge[docara]{value=3.20.0 variant=outline scheme=primary size=1}
:badge[构建状态]{value=完成 scheme=success size=1}
```
:::

含空格的值要加引号，如 `value="1.19.1 beta"`。空值会导致构建失败。徽标是静态元素，点击不会复制内容。

## 无障碍

- 屏幕阅读器会将徽标作为正文的一部分读出。请确保即使看不到颜色也能理解标签。
- 用颜色辅助传达含义，例如在红色背景上写“错误”，避免只放一个红点。
- 徽标不支持点击。需要跳转时请使用[链接按钮](../button/)。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `variant` | `main`, `tonal`, `outline` | `tonal` | `main` 使用主色填充，`tonal` 使用浅色背景，`outline` 只显示边框。旧参数名 `type` 仍可使用，但会产生警告。 |
| `scheme` | `primary`, `secondary`, `tertiary`, `neutral`, `info`, `success`, `warning`, `danger`, `on-surface` | `primary` | 从 SIMAI Framework 调色板选择主色、辅助色、中性色或状态色。 |
| `size` | `1/3`, `1/2`, `1` | `1/3` | 徽标尺寸档位。 |
| `value` | 字符串 | — | 显示在名称后面的值，中间用细线分隔，例如软件包版本。传入空值会导致错误。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [链接按钮](../button/)
- [图标](../icon/)
- [键盘输入](../kbd/)
