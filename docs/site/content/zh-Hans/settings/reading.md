---
description: "Docara 根据项目结构和文章标题自动生成面包屑导航、本页目录以及相邻页面链接。"
tags: [面包屑, 目录, 页面目录, 锚点, 导航]
---

# 阅读导航

阅读导航帮助读者了解当前页面的位置、页面内容和下一步可阅读的页面。Docara 根据 Markdown 项目结构和文章标题自动生成这些导航元素。

## 页面上的导航元素

`docs` 预设支持以下设置：

| 字段 | 默认值 | 作用 |
| --- | --- | --- |
| `reading.breadcrumbs` | `true` | 显示从首页到当前页面的路径 |
| `reading.toc` | `true` | 根据文章标题生成目录 |
| `reading.mobile_toc` | `"auto"` | 控制移动端目录按钮，可选 `auto`、`always` 或 `never` |
| `reading.toc_depth` | `3` | 收录从 H2 到指定层级的标题，取值为 2–6 |
| `reading.previous_next` | `true` | 按页面树顺序显示相邻页面 |

目录使用 SIMAI Framework 的 `sf-contents` 组件。在宽屏上，目录固定在右栏，并标出正在阅读的章节。在宽度小于 1152 px 时，`auto` 模式仅在目录有至少四项，或存在 H3–H6 嵌套标题时，才在正文上方显示当前章节按钮。单击可展开列表。这样，较短且层级简单的页面就不会在首屏多占空间。

文章下方的“上一页”和“下一页”是 SIMAI Framework 的 `sf-pager` 组件生成的两张卡片。

设为 `always` 时，只要目录非空就会显示移动端按钮。`never` 则始终隐藏它。这两项设置均不影响桌面端固定的目录。

当路径超过三级时，Docara 保留根节点和当前页，将中间层级折叠到省略号按钮中。单击即可展开完整路径，无需跳转。在 JavaScript 加载前或被禁用时，服务器渲染的完整路径仍可访问，在窄屏上可在导航区域内滚动。

折叠功能使用 SIMAI Framework 的基础 `breadcrumbs` 组件。Docara 直接使用章节树和页面导航共用的路径数据，无需另存一份路径或创建新组件。

`landing` 预设不显示面包屑、目录和相邻页面链接，这些元素用于文档阅读。

## 网站和章节设置

通常只需在 `docara.json` 中启用一次阅读导航：

```json
{
  "schema": "docara.site.v1",
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

章节可以只覆盖需要修改的字段，其余值继续继承：

```json
{
  "schema": "docara.section.v1",
  "reading": { "toc_depth": 4 }
}
```

## 单个页面的设置

要保留稳定的标题链接，同时隐藏所有辅助导航，可在 `<page>.page.json` 中添加：

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "breadcrumbs": false,
    "toc": false,
    "previous_next": false
  }
}
```

Docara 仍会为标题生成确定的 `id`。只要标题文字和顺序不变，即使隐藏目录，章节链接也能继续使用。更改标题会改变自动生成的锚点，需检查指向该位置的深层链接。

## 锚点的生成方式

所有 H1–H6 标题都会获得确定的 Unicode 锚点。字母转换为小写，空格和标点转换为连字符：

```text
## 安装与配置
→ #安装与配置
```

同一标题重复时，Docara 会依次添加 `-1`、`-2` 等后缀。没有字母或数字的标题使用 `section` 作为基础名称。目录只包含 `toc_depth` 范围内的 H2–H6 标题，H1 始终为页面标题。

在 Markdown 中，可以用普通的页内链接指向该章节：

```markdown
[前往配置说明](#安装与配置)
```

静态构建验证会拒绝指向不存在片段的链接，以及包含重复 HTML `id` 的页面。

## 页面顺序

面包屑导航和相邻页面链接使用同一套页面层级：

1. 目录结构决定嵌套关系；
2. `navigation.order` 决定同级页面的顺序；
3. 顺序相同时，按稳定的源文件路径排序；
4. 其他语言或采用 `landing` 预设的页面不会成为本文档的相邻页；
5. 隐藏页面可以出现在路径中，但不能成为相邻页链接的目标。

`navigation.hidden: true` 只将页面从全局菜单中隐藏。如果它有可见的子页面，该分支会以无链接分组的形式保留。由于各导航使用同一套层级，隐藏页面的面包屑仍呈现其真实路径，相邻页链接则会找到最近的可见页面。

首页不显示只有一项的面包屑。只有 H1 的页面不显示空目录，但 H1 仍有锚点。

## 何时关闭导航元素

- 对于只有一个标题的短页面，可以关闭 `toc`。
- 如果长页面也不需要移动端目录按钮，使用 `mobile_toc: "never"`；如果需要始终快速打开目录，使用 `"always"`。
- 如果过深的技术子标题使右栏过于拥挤，可以降低 `toc_depth`。
- 对于没有特定阅读顺序的独立参考页，可以关闭 `previous_next`。
- 仅在页面本身已清楚说明路径时关闭 `breadcrumbs`。左侧页面树仍可使用。

修改网站或章节的 `reading` 设置后，需要完整构建。最终值及其来源见[构建后的页面计划](/zh-hans/reference/schemas/#构建生成的页面计划)。

## 另请参阅

- [菜单与章节](/zh-hans/authoring/navigation/)：页面树中的排列顺序
- [读者面板](/zh-hans/settings/reader-preferences/)：“阅读模式”和“隐藏本页目录”按钮
- [reading 字段](/zh-hans/reference/section-and-page/)
