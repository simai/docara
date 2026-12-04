---
description: 为普通 Markdown 添加背景区块，选择正文宽度或全宽，并设置色调、装饰图片和遮罩。
---

# 全宽区块

使用背景区块突出一组段落、卡片网格或项目组件。可以与正文等宽，也可以横跨所在区域，内部文字仍能与页面其余正文对齐。

[首屏](../hero/)、`showcase` 和 `promo` 已有类似外观，不需要再包裹一层背景区块。

## 示例

:::example {label="全宽区块"}
```markdown
:::surface {width=full tone=muted padding=lg}
## 与正文对齐

区块内的文字与相邻正文对齐。
:::
```
:::

## 标记语法

```markdown
:::surface {width=full tone=muted}
## 标题

普通 Markdown：段落、列表或卡片网格。
:::
```

- 块内支持普通 Markdown 以及允许嵌套的网格、卡片、步骤和已声明可嵌入的项目组件。
- 在背景区块中嵌套同类区块，或用它包裹首屏、`showcase`、`promo`，都会在构建时被拒绝。
- 允许“背景区块 → 网格 → 卡片”的嵌套结构。

## 用法

### 宽度

`width=content` 与正文同宽。`width=full` 占满所在区域：在落地页上延伸至窗口边缘，在文档页上延伸至主栏边缘，不会覆盖侧边菜单和页面目录。

`content_width` 控制内部宽度。`container` 让文字与页面其他正文对齐，`full` 允许内容使用整个区块宽度。

### 色调与内边距

`tone` 可选择普通、柔和、强调或高对比背景。`padding` 设置内边距。使用 `content_width=container` 时，它只改变上下内边距，左右仍与正文对齐。

:::example {label="与正文等宽的强调区块"}
```markdown
:::surface {width=content tone=accent padding=md}
## 强调

使用强调背景并与正文等宽的区块。
:::
```
:::

### 装饰性背景

`background_image` 从项目的 `assets/` 目录中选取背景图片。`background_fit`、`background_x` 和 `background_y` 控制填充方式和位置，`overlay` 和 `overlay_strength` 在图片上添加深色或浅色遮罩以保证文字清晰。

:::example {label="带深色遮罩的背景图片"}
```markdown
:::surface {width=full background_image=/assets/surface-backdrop.webp background_x=right overlay=dark overlay_strength=strong padding=xl tone=contrast}
## 将文档作为产品

文字保持在装饰图层之上。
:::
```
:::

### 嵌入项目组件

项目组件的描述中声明 `content.embeddable` 后即可嵌入此区块。交互示例无法呈现项目组件，所以下面分别提供实际区块及其源码。

:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"zh-hans","title":"本地配置器","base_price":2500,"team_price":4500,"business_price":8000,"currency":"CNY"}
:::
:::::

``````markdown
:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"zh-hans","title":"本地配置器","base_price":2500,"team_price":4500,"business_price":8000,"currency":"CNY"}
:::
:::::
``````

## 状态

### 构建检查

| 编写错误 | 结果 |
| --- | --- |
| 在背景区块中嵌套同类区块，或包裹首屏、`showcase`、`promo` | 拒绝嵌套 |
| 背景图片使用外部 URL、`data:`、超出项目的路径或符号链接 | 拒绝路径 |
| 未设置 `background_image` 却使用 `background_x`、`background_y` 或 `background_fit` | `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` |
| 未设置 `overlay` 却使用 `overlay_strength` | `MARKDOWN_SURFACE_OVERLAY_REQUIRED` |
| 未知参数、CSS 类或样式 | 参数错误 |

## 无障碍

- 背景图片仅作装饰，具有空替代文本，对屏幕阅读器隐藏。
- 遮罩不会获得焦点或拦截点击。其上方的文字和链接仍按源码顺序工作。
- 选择遮罩时，应确保浅色和深色主题下的文字都可读。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `width` | `content`, `full` | `content` | `content` 与正文同宽，`full` 占满可用宽度。 |
| `content_width` | `container`, `full` | `container` | 内部内容使用容器宽度或全宽。 |
| `background_image` | 字符串 | — | 装饰性背景图片。 |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | 背景图片填充区块的方式。 |
| `background_x` | `left`, `center`, `right` | `center` | 背景的水平位置。 |
| `background_y` | `top`, `center`, `bottom` | `center` | 背景的垂直位置。 |
| `overlay` | `none`, `light`, `dark` | `none` | 在背景之上增加浅色或深色遮罩。 |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | 遮罩的明暗强度。 |
| `padding` | `none`, `sm`, `md`, `lg`, `xl` | `md` | 区块的内边距。 |
| `tone` | `default`, `muted`, `accent`, `contrast` | `default` | 背景色调：普通、柔和、强调或高对比。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [首屏](../hero/)
- [网格](../grid/)与[卡片](../card/)
- [落地页区块](../landing-blocks/)
- [步骤](../../blocks/steps/)介绍如何在区块中展示操作顺序
