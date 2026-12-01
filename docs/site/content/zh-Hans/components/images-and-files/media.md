---
description: 将短文与一张图片并排显示，在手机上自动改为单列。
---

# 图文

图文块将简短说明和一张图片放在一起。宽屏上分为两栏，手机上按阅读顺序上下排列。

## 示例

:::example {label="图文"}
```markdown
:::media
## 文字在左

图片用于补充说明，在窄屏上移到文字下方。

![从源文件经组件到最终页面的流程图](../../../assets/media-flow.webp)
:::
```
:::

## 标记语法

```markdown
:::media
## 清晰的标题

简要说明文字与图片的关系。

![图片说明](../../../assets/scheme.webp)
:::
```

- 块内应有正文，以及单独成段的一张图片。缺少图片或正文时构建停止，报告 `MARKDOWN_MEDIA_CONTENT_REQUIRED`。
- 如果包含多张图片，仅第一张放入图片区，其他图片留在正文中。需要展示多张图片时可以使用[插图](../figure/)。

## 用法

### 图片位置

`side` 选择宽屏上图片的位置，源 Markdown 的顺序不变。

:::example {label="图片在左"}
```markdown
:::media {side=left}
## 图片在左

左右布局互换时，源 Markdown 仍按相同顺序编写。

![环绕 Docara 标志排列的页面组件](../../../assets/media-components.webp)
:::
```
:::

### 宽高比

`ratio` 固定图片的宽高比，避免加载时页面布局跳动。

:::example {label="正方形图片"}
```markdown
:::media {ratio=1/1}
## 正方形

适合标志和头像。

![环绕 Docara 标志排列的页面组件](../../../assets/media-components.webp)
:::
```
:::

## 无障碍

- 阅读顺序与图片位置无关，始终先读文字再读图片。
- 图片说明应传达含义，例如“宽屏和窄屏上的 Docara 页面”，避免只写“截图”。
- 图片随滚动加载，不会拖慢页面的初次打开。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `side` | `left`, `right` | `right` | 图片显示在哪一侧。 |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | 图片的宽高比。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [插图](../figure/)
- [落地页区块](../../layout/landing-blocks/)
- [首屏](../../layout/hero/)
