---
description: 用全宽首屏展示落地页标题、说明、操作和配图或背景动效。
---

# 首屏

首屏简要说明页面或产品的价值，并给出下一步操作。它位于落地页开头，不应在正文中重复。首屏自行控制全宽布局和背景，无需用[全宽区块](../surface/)包裹。

## 示例

:::example {label="首屏"}
```markdown
:::hero
# 易写易读的文档

Docara 将 Markdown 和经过校验的 JSON 配置构建为快速加载的静态站点。

[打开快速入门](../../../start/)

![文档页及其组件](../../../assets/hero-split.webp)
:::
```
:::

## 标记语法

```markdown
:::hero
# 简短的标题

用一两句话说明页面的价值。

[主要操作](/zh-hans/start/)

![图片说明](/assets/hero.webp)
:::
```

- 块以一个 `#` 标题开始，随后写一到两段文字。
- 正文之后依次放置最多两个操作链接和一张图片。
- 首屏内不允许嵌套其他 Docara 块或 Smart 组件。首屏自行控制宽度和背景，不可再用全宽区块包裹。

没有背景图片或动效时，首屏使用浅背景及半透明的点缀色，并自动适配浅色和深色主题。

## 用法

### 布局

`layout=split` 在宽屏上将文字与图片分为两栏，`centered` 将所有内容居中，`compact` 适合无图的简短介绍。

:::example {label="居中与紧凑布局"}
```markdown
:::hero {layout=centered}
# 从空目录开始

一条命令即可创建可验证的站点结构。

[打开快速入门](../../../start/)
:::

:::hero {layout=compact}
# 简短介绍

紧凑布局适合不带图片的内页。
:::
```
:::

### 图片位置

`side=left` 将宽屏上的图片或动效置于文字左侧，默认在右侧。仅适用于 `layout=split`。标记中始终先写文字，屏幕阅读器先读文字，手机上图片也位于文字下方。

### 高度

`padding` 设置上下内边距。`compact` 默认为 `lg`，其他布局默认为 `xl`。

| 值 | 上下内边距 |
| --- | --- |
| `lg` | SIMAI Framework 间距档位 3：窄屏为 16 px，屏幕达到 960 px 后为 24 px |
| `xl` | 间距档位 4：窄屏为 24 px，屏幕达到 960 px 后为 32 px |
| `2xl` | 随窗口宽度变化：400 px 及以下为 48 px，之后平滑增长，在 1470 px 及以上达到 112 px |

`2xl` 无需额外 CSS 即可增高首屏。动效暂停按钮放在 `2xl` 的下内边距内，因此添加动效不会进一步增加首屏高度。

:::example {label="高首屏"}
```markdown
:::hero {layout=centered padding=2xl}
# 易于阅读的文档

宽松的首屏布局，内边距随窗口宽度增长。

[打开快速入门](../../../start/)
:::
```
:::

### 图片

`media` 指定图片用途：

| 值 | 含义 |
| --- | --- |
| `auto` | 图片可选；有图片时显示在文字旁边 |
| `side` | 在文字旁显示一张带说明的内容图片；仅用于 `layout=split` |
| `background` | 使用带空替代文本 `![](…)` 的装饰性背景图片 |
| `none` | 不显示图片 |

背景图片也使用块末尾的 Markdown 图片声明。文件必须位于项目的 `assets/` 内；构建会拒绝外部地址和超出项目的路径。`background_fit`、`background_x`、`background_y`、`overlay` 和 `overlay_strength` 控制背景填充、位置和遮罩强度，仅适用于 `media=background`。

:::example {label="文字旁的图片"}
```markdown
:::hero {layout=split media=side}
# 一条命令构建文档

左侧是文字，右侧是提供信息的配图。
为配图写上说明，让读者知道它传达了什么。

[快速入门](/zh-hans/start/quick-start/)

![带侧边菜单和页面目录的文档页](/assets/hero-side.webp)
:::
```
:::

:::example {label="背景图片"}
```markdown
:::hero {media=background background_x=right overlay=dark overlay_strength=strong}
# 轻松编写文档

遮罩确保背景上的文字清晰可读。

![](/assets/hero-backdrop.webp)
:::
```
:::

### 背景动效

首屏可使用 SIMAI 动效目录中的动画代替背景图片。只需在 `docara.json` 中配置一次目录，再用 `effect` 选择动效。动效不能与 `media=background` 同时使用。

```markdown
:::hero {layout=centered padding=2xl effect=constellation-net}
# 易于阅读的文档

动效在文字下方绘制，不妨碍阅读。
:::
```

显式设置 `layout=split` 且没有图片时，动效占据首屏的第二栏，效果与配图类似。文字仍使用常规背景，窄屏上动效位于文字下方。只有显式的 `layout=split` 才使用此布局；省略 `layout` 并使用 `media=none` 时，动效仍然覆盖整个首屏。

```markdown
:::hero {layout=split padding=2xl effect=chladni}
# 从文件构建文档

站点根据 Markdown 和可验证的配置自动生成。

[开始](/zh-hans/start/)
:::
```

如何配置目录、选择动效和设置主机 Content-Security-Policy，参见[背景动效](../effects/)。

## 状态

### 暂停与减少动态效果

动效播放时，首屏下内边距处显示暂停按钮。启用系统的减少动态效果设置后，动效只显示静止画面。

## 无障碍

- 首屏标题是页面唯一的主标题 `<h1>`。
- 操作链接是普通链接，可用 Tab 和 Enter 操作。使用明确的操作名称，例如“打开快速入门”。
- 表达内容的图片（`side`）需要替代文本，省略会导致构建停止。作为装饰的背景图片应使用空替代文本。
- `overlay` 遮罩有助于提高文字与背景的对比度。请在浅色和深色主题下检查可读性。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `layout` | `split`, `centered`, `compact`, `stage` | `split` | `split` 并排显示文字和图片，`centered` 居中，`compact` 提供较矮的区块。旧参数名 `variant` 仍可用，但会产生警告。 |
| `padding` | `lg`, `xl`, `2xl` | — | 上下内边距。 |
| `media` | `auto`, `side`, `background`, `none` | `auto` | `auto` 根据布局选择，`side` 将图放在文字旁，`background` 作为背景，`none` 不显示图片。 |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | 背景图片的填充方式。 |
| `background_x` | `left`, `center`, `right` | `center` | 背景图片的水平位置。 |
| `background_y` | `top`, `center`, `bottom` | `center` | 背景图片的垂直位置。 |
| `overlay` | `light`, `dark` | `dark` | 深色或浅色遮罩，提高文字可读性。 |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | 深色或浅色遮罩的强度。 |
| `effect` | 字符串 | — | SIMAI Framework 背景动效的名称。 |
| `effect_theme` | `auto`, `dark`, `light` | `auto` | 跟随页面主题，或固定为深色或浅色。 |
| `effect_settings` | 字符串 | — | JSON 格式的动效设置。 |
| `effect_data` | 字符串 | — | 相对于站点目录的动效数据 JSON 文件路径。 |
| `side` | `left`, `right` | `right` | 宽屏 `layout=split` 中配图或动效的位置。标记始终先写文字；手机上图片位于文字下方。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [背景动效](../effects/)
- [落地页区块](../landing-blocks/)
- [全宽区块](../surface/)
- [提示框](../../blocks/alert/)适合在普通文章内发布公告
