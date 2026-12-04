---
description: 用 features、showcase、promo、columns 和 cta 创建优势卡片、成果展示、行动号召和分栏，附交互示例。
tags: [落地页, landing, features, showcase, promo, columns, cta]
---

# 落地页区块

这些块可组合成产品页。本站[首页](/zh-hans/)就使用了这些块、首屏和可折叠的问题。内容使用普通 Markdown，放在 `:::name` 与 `:::` 之间。外观取决于块内容，宽度、间距和主题由 SIMAI Framework 提供。

| 块 | 用途 |
| --- | --- |
| [`features`](#features-优势卡片) | 两至六张卡片，每张包含图标或图片、标题和简短正文 |
| [`showcase`](#showcase-成果展示) | 标题、说明、操作链接和一张大的成果展示图 |
| [`promo`](#promo-结尾行动号召) | 带单个操作链接的收尾区块 |
| [`columns`](../columns/) | 按指定比例并排排列两至四栏 |
| [`cta`](#cta-操作按钮) | 一枚醒目的链接按钮 |

## 示例

:::example {label="优势卡片"}
```markdown
:::features
- :icon[description]{size=2 container=square variant=tonal scheme=primary} **Markdown。** 用纯文本编写页面。
- :icon[tune]{size=2 container=square variant=tonal scheme=primary} **JSON。** 通过模式验证配置。
- :icon[public]{size=2 container=square variant=tonal scheme=primary} **HTML。** 构建后的站点无需服务器运行时。
:::
```
:::

## 标记语法

- 在单独一行从行首写 `:::name` 打开块，使用单独一行 `:::` 关闭。
- 不要将这些块互相嵌套或嵌入其他 Docara 块中。`columns` 内可以使用普通 Markdown。
- 链接和图片地址只能使用 `https://` 或站内路径。
- 违反规则会导致构建停止，并报告 `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` 或 `MARKDOWN_CTA_LINK_REQUIRED` 等错误。所有代码、原因和解决方法见[页面错误参考](/zh-hans/reference/errors/content/#features-logos-cta-showcase-promo-columns-surface)。

首屏见[首屏](../hero/)，折叠问答见[折叠块](../../blocks/details/)。要了解如何组合本站首页，参见[首页的构建方式](/zh-hans/landing/)。

### Features：优势卡片

此块将无序列表转换为卡片网格。列表需包含两至六项，每项一个段落。列表项开头可放置 `:icon[...]` 或图片，显示在卡片文字上方。项首的粗体文字会成为卡片标题。

:::example {label="带图标的卡片"}
```markdown
:::features
- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **快速。** 构建直接生成 HTML、CSS 和 JavaScript。
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **搜索。** 索引在读者浏览器中使用，无需服务器。
- :icon[translate]{size=2 container=square variant=tonal scheme=primary} **多语言。** 每种语言在独立目录中存放 Markdown。
:::
```
:::

图标不在项首时，会作为普通行内图标显示。也可以用图片代替图标，例如 `- ![](../../../assets/feature-layout.webp) **JSON。** 配置。`。卡片图片是装饰性的，可将替代文本留空。

:::example {label="带图片的卡片"}
```markdown
:::features
- ![](../../../assets/feature-content.webp) **Markdown。** 内容以可读的源文本保存。
- ![](../../../assets/feature-layout.webp) **JSON。** 配置支持继承并通过模式验证。
- ![](../../../assets/feature-build.webp) **PHP。** 构建无需 Node.js。
:::
```
:::

### Showcase：成果展示

成果展示适合突出显示结果：依次放置二级标题、一两段说明、可选的操作链接，以及位于最后一行的图片。图片传达了实际信息，因此必须提供替代文本。宽屏上图文并排，窄屏上文字在图片上方。

:::example {label="成果展示"}
```markdown
:::showcase
## 发布前预览结果

Docara 根据 Markdown、JSON 和经过验证的组件
构建文档界面。

[打开快速入门](/zh-hans/start/quick-start/)

![浅色和深色主题下的文档页](../../../assets/showcase.webp)
:::
```
:::

### Promo：结尾行动号召

该块用于页面结尾，包括二级标题、一两段文字和一个操作链接。最后一行可添加图片。整个块使用柔和背景。本站首页在结尾使用 promo 引导读者进入快速入门。

:::example {label="结尾行动号召"}
```markdown
:::promo
## 构建第一个站点

从空目录开始，按照快速入门在浏览器中看到第一个页面。

[前往快速入门](/zh-hans/start/quick-start/)
:::
```
:::

:::example {label="带图片的行动号召"}
```markdown
:::promo
## 站点和文档共用一套源文件

将 Markdown 和 JSON 构建成经过验证的静态站点。

[了解工作原理](/zh-hans/start/component-model/)

![](../../../assets/promo.webp)
:::
```
:::

### Columns：分栏

分栏按指定比例并排展示两至四部分内容。详见[分栏与宽度](../columns/)。

### CTA：操作按钮

此块将一条链接显示为醒目的按钮。块内必须有且仅有一个带文字的链接。

:::example {label="操作按钮"}
```markdown
:::cta
[打开组件目录](/zh-hans/components/)
:::
```
:::

如果有多个操作，请在段落中使用[链接按钮](/zh-hans/components/inline/button/)，或使用带链接的 showcase。

## 无障碍

- `features` 中的卡片和 `columns` 中的各栏都按源码顺序排列，手机上也按相同顺序纵向堆叠。
- `showcase` 中的图片用于表达内容，必须填写替代文本。`features` 和 `promo` 中的图片仅作装饰，可使用 `![](…)`。
- `showcase`、`promo` 和 `cta` 的操作链接可用 Tab 和 Enter 操作。链接文字应写明动作，例如“前往快速入门”。
- 区块标题会成为页面结构的一部分（`showcase` 和 `promo` 中使用 `##`，`columns` 中使用 `###`），请保持标题级别相连。

## 参数

<!-- docara:component-parameters:start -->

### `:::cta`

无参数。

### `:::features`

无参数。

### `:::promo`

无参数。

### `:::showcase`

无参数。

<!-- docara:component-parameters:end -->

## 另请参阅

- [首屏](../hero/)
- [网格](../grid/)与[卡片](../card/)可用于自行设计卡片网格
- [链接按钮](../../inline/button/)
- [首页的构建方式](/zh-hans/landing/)
