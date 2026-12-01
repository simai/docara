---
description: 将重要链接显示为按钮，自定义外观、颜色、大小和图标，并链接到页面或文件。
---

# 链接按钮

用按钮突出重要的跳转，例如下一步操作、其他页面或文件。它本质上是带有按钮样式的普通链接，禁用脚本后仍可使用。

## 示例

:::example {label="链接按钮"}
```markdown
:button[查看组件]{href=../../ variant=outline scheme=on-surface icon=arrow_forward}
```
:::

## 标记语法

```markdown
:button[开始设置]{href=/zh-hans/start/}
```

- 在方括号中填写按钮文字，在花括号中填写参数。必须提供 `href`，缺少地址会导致构建停止。
- 地址可以是站内路径、锚点或 `https://` URL。构建时会拒绝不安全的地址。

此组件基于 SIMAI Framework 的按钮（`sf-button`）。

## 用法

### 外观

用 `variant` 调整强调程度，从用于主要操作的实心按钮到形似普通链接的按钮。

:::example {label="按钮外观"}
```markdown
:button[实心]{href=../../../ variant=default}
:button[浅色背景]{href=../../../ variant=tonal}
:button[描边]{href=../../ variant=outline}
:button[链接样式]{href=../../../ variant=link}
```
:::

### 颜色

用 `scheme` 选择主色、次色或页面文本色。

:::example {label="按钮颜色"}
```markdown
:button[主色]{href=../../../ scheme=primary}
:button[次色]{href=../../../ scheme=secondary}
:button[文本色]{href=../../../ variant=outline scheme=on-surface}
```
:::

### 大小和图标

用 `size` 选择尺寸档位，用 `icon` 按名称添加 Material Symbols 图标。

:::example {label="按钮大小和图标"}
```markdown
:button[紧凑]{href=../../../ size=1/2}
:button[标准]{href=../../../ size=1 icon=arrow_forward}
:button[大号]{href=../../../ size=2}
```
:::

## 无障碍

- 按钮是 `<a>` 链接。和其他链接一样，用 Tab 键移入焦点，按 Enter 打开。
- 屏幕阅读器使用按钮文字作为无障碍名称。写明操作结果，例如“下载压缩包”，避免使用“点击这里”。图标仅作装饰，不会被读出。
- 每屏突出一个操作：主要操作使用实心按钮，其余操作使用描边或链接样式。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `href` (必填) | 字符串 | — | 链接目标：站内路径、锚点或 `https://` 地址。 |
| `variant` | `default`, `tonal`, `outline`, `link` | `default` | 按钮外观：`default` 为实心，`tonal` 为浅色背景，`outline` 为描边，`link` 为链接样式。旧参数名 `type` 仍可使用，但会产生警告。 |
| `scheme` | `primary`, `secondary`, `on-surface` | `primary` | 按钮颜色：主色、次色或页面文本色。 |
| `size` | `1/2`, `1`, `2` | `1` | 按钮尺寸档位。 |
| `icon` | 字符串 | — | 按钮文字后方的 Material Symbols 图标名称。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [徽标](../badge/)用于显示标签，无跳转功能
- [SIMAI Framework 的 ui.* 组件](../../simai-framework/smart-ui/)中的 `ui.button`
- [链接与图片](/zh-hans/authoring/markdown/#链接与图片)
