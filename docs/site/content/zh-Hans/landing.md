---
noindex: true
---

# 首页的构成

Docara 的首页既是产品着陆页，也是文档入口。它由普通 Markdown、Docara 类型化组件和 SIMAI Framework 实用类组成。

:::cta
[打开首页](/zh-hans/)
:::

## 页面使用的区块

:::features
- :icon[web]{size=2 container=square variant=tonal scheme=primary} **首屏与操作按钮。** 居中的首屏介绍 Docara 适合哪些人使用，并引导读者进入快速入门。文字后面直接渲染背景效果，因此翻译页面时无需更换截图。
- :icon[code]{size=2 container=square variant=tonal scheme=primary} **代码与功能卡片。** 简短的命令块展示如何创建第一个网站，带 Material Symbols 图标的卡片介绍 Docara 的特点和内置功能。
- :icon[help]{size=2 container=square variant=tonal scheme=primary} **折叠区块与行动提示。** 可展开的问题回应读者的疑虑，结尾区块提供一个明确的操作。
:::

首页没有把文字嵌入图片。功能卡片的图标来自列表项开头的 `:icon[...]` 组件，例如 `- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **标题。** 正文。`。该图标像图片一样显示在卡片标题上方。

首页的 Markdown 源文件是 `content/zh-Hans/index.md`。[首屏](/zh-hans/components/layout/hero/)和[折叠区块](/zh-hans/components/blocks/details/)介绍了首屏和可展开的问题，[背景效果](/zh-hans/components/layout/effects/)介绍了背景动画。[着陆页区块](/zh-hans/components/layout/landing-blocks/)提供 `features`、`showcase`、`promo`、`columns` 和 `cta` 的交互示例。其余组件见[组件参考](/zh-hans/components/)。
