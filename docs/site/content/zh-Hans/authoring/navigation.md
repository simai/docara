---
description: Docara 如何根据文件和目录生成菜单，包括章节首页、页面排序与隐藏、顶部导航、目录树深度和窄屏交互。
tags: [menu, navigation, sections, order, hidden]
---

# 菜单与章节

Docara 根据 Markdown 文件的组织结构生成左侧菜单。无需单独维护菜单项列表：添加页面后，它便会出现在菜单中；移动文件后，它在树中的位置也会改变。

## 菜单树的生成方式

层级取决于目录和 Markdown 文件，与公开的 `slug` 无关。章节首页与同名目录合并为一个菜单项：链接打开章节概览，旁边的按钮展开该章节的子页面。

```text
content/
  guides.md
  guides/
    install.md
    configuration.md
    configuration/
      theme.md
      advanced/
        overrides.md
```

可用 `guides/index.md` 代替 `guides.md`，两者只能选其一。没有概览页的目录以分组显示，不会生成空链接。

菜单最多支持四层嵌套。页面层级更深时，构建将因 `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` 停止。请将页面上移一层，或合并章节。

## 顺序和可见性

在页面旁的 `<page>.page.json` 中配置菜单项的顺序及可见性。章节使用概览页旁的配置文件，例如 `guides.page.json`：

```json
{
  "schema": "docara.page.v1",
  "navigation": { "order": 20 }
}
```

- `navigation.order` 为非负整数；同级菜单项中，值越小越靠前。
- 未设置 `order` 的页面排在所有显式指定顺序的页面之后。
- 数值相同时，按源文件的稳定路径排序。
- `navigation.hidden: true` 将页面从菜单中隐藏。

建议为章节内的每个页面明确设置 `order`，否则菜单将按文件名排序，而文件名通常无法体现阅读顺序。

隐藏的页面仍会生成公开 HTML，可通过直接链接访问。若还要从搜索中排除，请设置 `search.indexed: false`。如果隐藏的页面下有可见子页，菜单会保留该分组，但不提供分组链接。`hidden` 和 `indexed` 均不承担访问控制功能。

## 网站顶部菜单

在根文件 `content/<locale>/section.json` 中配置页眉的主要链接。标签按语言定义，因此每种语言可使用不同的菜单项和顺序：

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {
        "id": "guide",
        "label": "指南",
        "href": "/zh-hans/start/",
        "sections": ["/zh-hans/start/", "/zh-hans/authoring/", "/zh-hans/settings/", "/zh-hans/build/"]
      },
      {"id": "components", "label": "组件", "href": "/zh-hans/components/"}
    ]
  }
}
```

`id` 是稳定的技术标识符，`label` 是本地化标签，`href` 可以是站内路径、锚点或安全的 HTTPS 地址。最多可添加八个菜单项，均为单层。

如需在页眉右侧的搜索、语言和设置按钮后显示代码仓库图标，请在 `header_navigation` 中添加值为 `https://…` 地址的 `repository` 字段：

```json
{
  "header_navigation": {
    "enabled": true,
    "repository": "https://github.com/simai/docara",
    "items": [{"id": "home", "label": "首页", "href": "/zh-hans/"}]
  }
}
```

对于 github.com 地址，Docara 显示 GitHub 标志；其他地址则显示通用代码图标。屏幕阅读器使用的名称来自 `lang.json` 的 `navigation.repository`。只在配置了 `repository` 时显示图标。删除该字段可在整个网站隐藏图标。子章节会继承它；若只想在某个章节隐藏图标，可在该章节的 `header_navigation` 中设置 `"$reset": true` 并重新填写所需字段，省略 `repository`。

可选的 `sections` 能把多个一级章节归入一个菜单项，并保留其原有地址。在这些章节的所有页面中，该项均会高亮。侧栏同时列出各个章节，各成一组。这样，即使网站有多个章节，顶部也只需两三个菜单项。在子章节中设置 `"header_navigation": {"enabled": false}` 可关闭顶部菜单。要替换继承的菜单项，请直接提供新的 `items` 列表；列表整体继承，不按索引合并。

访问顶部菜单项指向的页面及其章节中的任一页面时，该项都会高亮。构建时 Docara 只选中一个菜单项：优先选取当前页导航层级中最靠上的匹配章节，若没有则选地址前缀匹配最长的一项。首页菜单项只在首页高亮。当前页面使用 `aria-current="page"`，当前章节使用 `aria-current="true"`，二者的外观均与左侧菜单的活动项一致。

网站页眉采用 SIMAI 各站通用的 Framework 组件 `sf-header-site`。宽屏上，顶部菜单位于品牌标志与搜索、语言、设置和仓库按钮之间。屏幕宽度低于 1152 px（Framework 的 `xl` 断点）时，菜单不会缩小或被裁切：品牌标志前会出现菜单按钮，链接移入“导航”侧栏，先显示“主导航”分组，再显示文档树。未配置顶部菜单时，按钮在宽度低于 960 px（`lg` 断点）、左侧菜单隐藏后出现。没有文档树的着陆页仅显示主要链接。点击关闭按钮或面板外、选择链接或按 Escape 均可关闭面板。面板会记住滚动位置。

## 全站目录与当前章节

`navigation.scope=section` 让侧栏只显示读者所在一级章节的页面；`navigation.scope=site` 显示整个网站的目录树。

配置了顶部菜单时，默认使用 `section`：读者在顶部选择章节，在左侧浏览该章节的页面。因此请把主要章节加入顶部菜单。没有顶部菜单时默认使用 `site`。显式设置的 `navigation.scope` 优先。

在网站菜单中隐藏的章节（其 `section.json` 包含 `navigation.hidden: true`），例如仅用于示例的演示站点，默认在该章节页面显示整个网站的菜单。若希望读者只看到该章节内的其他页面，请在同一文件中添加 `"scope": "section"`：

```json
{
  "schema": "docara.section.v1",
  "navigation": {"hidden": true, "scope": "section"}
}
```

该章节的页面按各自的 `order` 在侧栏中排列；章节本身仍然隐藏于全站菜单。

顶部菜单、面包屑、搜索以及相邻页面链接仍使用完整的目录树。

## 当前页面与窄屏布局

当前链接带有 `aria-current="page"`，所有上级项自动展开。宽屏使用固定在左侧的目录树；窄屏则在正文上方打开“导航”面板，正文不会移位。按 Escape、点击关闭按钮或变暗的背景均可关闭面板，焦点随后回到打开面板的按钮。

面包屑、页内目录和“上一页”“下一页”链接源自同一棵树，因此顺序一致，详见[阅读导航](/zh-hans/settings/reading/)。着陆页（`preset: landing`）不显示这些元素。

菜单由同一个智能组件 `docara.navigation` 以三种视图绘制：`header`（顶部菜单）、`tree`（左侧目录树）和 `compact`（移动端面板）。网站设置不指定菜单的模板、类或渲染方式。要替换或扩展布局区域内的菜单，请参阅[布局区域](/zh-hans/settings/layout-and-regions/)。

## 修改之后

添加、重命名或删除页面，修改 `order`、`hidden` 或顶部菜单项后，应重新完整构建网站。菜单、搜索、面包屑和相邻页面链接都依赖全站页面数据。重命名页面时，请为旧地址添加[重定向](/zh-hans/authoring/redirects/)。

## 另请参阅

- [阅读导航](/zh-hans/settings/reading/)：面包屑和相邻页面链接
- [重定向](/zh-hans/authoring/redirects/)
- [navigation 和 header_navigation 字段](/zh-hans/reference/section-and-page/)
