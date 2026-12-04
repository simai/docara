---
description: 在约 15 分钟内从空项目开始，制作一个包含首屏、功能介绍和行动号召的着陆页。
tags: [教程, 着陆页, 首屏, landing]
profile: tutorial
---

# 教程：制作第一个着陆页

本教程将带你为一个虚构的笔记服务制作着陆页。页面包含带标题和按钮的首屏、三个产品亮点，以及邀请访客注册的行动号召。整个过程约需 15 分钟。

教程分为六步：

1. 创建项目。
2. 配置着陆页。
3. 添加首屏。
4. 介绍产品亮点。
5. 在页末添加行动号召。
6. 构建网站并在浏览器中打开。

和[快速入门](/zh-hans/start/quick-start/)一样，你需要 PHP 8.2 或更高版本、Composer 以及 Node.js 20 或更高版本。

## 1. 创建项目

```bash
mkdir notes-site
cd notes-site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=en
```

这会创建一个小型英文站点，首页位于 `content/en/index.md`。

## 2. 配置着陆页

着陆页与普通页面使用不同的布局：没有侧边菜单，内容块可以占满窗口宽度。布局由页面配置文件指定。创建 `content/en/product.page.json`：

```json {title="content/en/product.page.json"}
{
  "schema": "docara.page.v1",
  "title": "笔记服务",
  "description": "了解笔记服务的功能，以及如何开始使用。",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true }
}
```

- `"preset": "landing"` 选择着陆页布局。
- `"navigation": { "hidden": true }` 将页面从文档侧边菜单中隐藏。访客通常通过链接进入着陆页。

## 3. 添加首屏

创建 `content/en/product.md` 并写入以下首屏内容：

```markdown {title="content/en/product.md"}
:::hero {layout=centered padding=2xl}
# 想找的笔记，就在手边

汇集邮件、聊天和文档中的笔记，在你工作时随时呈现。

[免费开始使用](/getting-started/first-page/)
:::
```

[首屏](/zh-hans/components/layout/hero/)包含一个 `#` 标题、一段说明和一个将显示为按钮的链接。`layout=centered` 将内容居中，`padding=2xl` 增大内边距，使首屏更高。

## 4. 介绍产品亮点

在同一文件中追加：

```markdown
## 服务功能

:::features
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **语义搜索。** 即使忘记了原文，也能找到需要的笔记。
- :icon[sync]{size=2 container=square variant=tonal scheme=primary} **多端同步。** 在手机和电脑上查看同一份笔记。
- :icon[lock]{size=2 container=square variant=tonal scheme=primary} **隐私保护。** 笔记以加密形式存储。
:::
```

`features` 块中的每个列表项都会变成一张卡片，包含图标、粗体标题和正文。图标名称请参阅[图标](/zh-hans/components/inline/icon/)。

## 5. 在页末添加行动号召

在文件末尾追加：

```markdown
## 今天就试试

前 30 天免费，无需绑定银行卡。

:::cta
[创建账户](/getting-started/first-page/)
:::
```

`cta` 块内只能有一个链接。标题和说明以普通 Markdown 写在块之前。

## 6. 构建并打开页面

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

打开 `http://127.0.0.1:8000/product/`。你会看到首屏标题“想找的笔记，就在手边”和一个按钮，其下是三张产品亮点卡片和“创建账户”按钮。打开页眉右侧的齿轮菜单，切换主题，分别检查浅色和深色模式。

按 `Ctrl+C` 停止预览。

## 故障排查

| 消息 | 处理方法 |
| --- | --- |
| `MARKDOWN_CTA_LINK_REQUIRED` | `cta` 块内只能有一个链接。将标题和正文移到块之前。 |
| `MARKDOWN_BLOCK_UNCLOSED` | 缺少结束行 `:::`。请确保每个块都已闭合。 |
| `MARKDOWN_HERO_H1_REQUIRED`、`MARKDOWN_HERO_STRUCTURE_INVALID` | 首屏内容顺序不正确。先写一个 `#` 标题，再写正文、链接和图片。 |

其他错误码请参阅[内容错误参考](/zh-hans/reference/errors/content/)。

## 后续步骤

- 使用[首屏](/zh-hans/components/layout/hero/)页面介绍的 `layout=split` 布局添加图片。
- 在[着陆页内容块](/zh-hans/components/layout/landing-blocks/)中了解其他可用内容块。
- 参考[本文档的首页](/zh-hans/landing/)，将着陆页设为网站首页。
