---
description: 插入图片，并指定替代文本、图注和宽高比。
---

# 插图

插图块显示一张图片，支持图注和固定宽高比。需要用图片解释正文、添加图注或保持统一边框时，可选用此块。

## 示例

:::example {label="插图"}
```markdown
:::figure {ratio=16/9 fit=cover}
![带图表和卡片的项目面板](../../../assets/figure-scene.webp)

宽幅插图填满 16:9 区域。
:::
```
:::

## 标记语法

```markdown
:::figure {ratio=4/3}
![图片说明](../../../assets/scheme.webp)

图片下方的图注。
:::
```

- 第一行应是 Markdown 图片。没有图片会导致构建停止。
- 图片下方的文字成为图注，可省略。
- 每块仅含一张图片。

## 用法

### 宽高比

`ratio` 固定图片框的宽高比，不会拉伸原图。默认按原始比例显示。

:::example {label="方形与全景"}
```markdown
:::figure {ratio=1/1 fit=contain}
![Docara 标志](../../../assets/docara-mark.svg)

正方形图片框。
:::

:::figure {ratio=21/9 fit=cover}
![带图表和卡片的项目面板](../../../assets/figure-scene.webp)

21:9 全景图。
:::
```
:::

### 填充方式

`fit=cover` 填满图片框并裁剪超出部分，适合照片和场景图。`fit=contain` 完整显示图片，适合标志和示意图。

:::example {label="裁剪与完整显示"}
```markdown
:::figure {ratio=16/9 fit=cover}
![手机上的文档页面](../../../assets/figure-tall.webp)

`cover` 裁去竖屏截图的上下两端。
:::

:::figure {ratio=16/9 fit=contain}
![手机上的文档页面](../../../assets/figure-tall.webp)

`contain` 完整显示同一张截图。
:::
```
:::

## 无障碍

- 方括号中的文字是屏幕阅读器使用的替代文本（`alt`）。应描述图片的含义，如“构建流程：Markdown → HTML”，避免只写“图片”。
- 使用空替代文本 `![](…)` 时，图片被视为装饰，屏幕阅读器会跳过它。仅在图片没有提供额外信息时这样做。
- 所有读者都能看到图注，但它并不能替代图片的替代文本。
- 图片在读者滚动到附近时才加载，因此不会拖慢页面的初次打开。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `auto` | 图片框的宽高比。 |
| `fit` | `cover`, `contain` | `cover` | `cover` 填满图片框并裁去超出边框的部分，`contain` 完整显示原图。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [图文](../media/)将图片放在文字旁边
- [链接与图片](/zh-hans/authoring/markdown/#链接与图片)介绍如何在正文中插入普通图片
- [首屏](../../layout/hero/)
