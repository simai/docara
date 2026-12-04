---
description: "在浏览器中搜索网站内容：如何启用搜索、排除页面、控制索引、添加同义标签、链接到搜索框和排查问题。"
tags: [搜索, search, 索引, 同义词, 标签]
---

# 搜索

Docara 构建静态网站时会生成搜索索引。搜索在浏览器中执行，不向外部服务发送查询，也不需要服务器数据库。

## 启用搜索

在 `docara.json` 中添加以下设置：

```json
{
  "schema": "docara.site.v1",
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

- `enabled` 在当前范围的页面上显示搜索按钮和搜索框；
- `indexed` 将当前范围的页面加入索引。

这两项设置可通过 `section.json` 和页面配置文件继承。与 branding、layout、navigation 和 settings 一样，搜索配置也支持 `$reset`（见[示例](/zh-hans/settings/levels-and-inheritance/#搜索)）。修改搜索设置后需要完整构建。

## 排除页面

要从搜索结果中排除整个章节，请在该章节的 `section.json` 中设置：

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

`navigation.hidden` 控制菜单可见性，`search.indexed` 控制是否加入索引。页面可以隐藏在菜单中，但仍可通过直达链接或搜索访问。这两项设置都不能控制访问权限：生成的 HTML 和 JSON 索引是公开的静态文件。请勿在可移植网站中发布机密或受限数据。

如果某种语言已启用搜索，但其所有页面都被排除，构建会在清理上一版输出前报 `SEARCH_INDEX_LOCALE_EMPTY` 并停止。

## 索引包含什么

索引包含：

- 页面的 title 和 description；
- 文件头中的 `tags` 标签；
- 来自菜单树的章节路径；
- Markdown 标题；
- 段落、列表、表格和代码块中可见的文字；
- Smart 组件的文本属性：`title`、`text`、`supporting-text`、`label` 和 `description`。

文本从渲染后的页面提取，因此无需单独列出可搜索的组件。`script`、`style`、`template`、隐藏节点（`hidden`、`aria-hidden="true"`）和技术参数不进入索引。菜单、页面目录、面包屑导航、页面间跳转以及索引中的章节路径均来自同一棵页面树。

## 用页面标签添加同义词

搜索依据页面中的词查找结果。如果读者习惯用“部署”搜索“发布”，或用“图示”搜索“图标”，可以在文件头的 `tags` 中添加这些词：

```markdown
---
tags: [部署, 发布, deploy]
---

# 发布网站
```

标签会进入搜索索引。如果查询词匹配标签，页面的排名高于仅在正文或小标题中匹配的页面，但低于页面标题匹配的结果。页面正文不显示这些标签。

标签可以是单个词或用 `-` 连接的多个词。允许任意文字系统的小写字母、数字、`.`、`_` 和 `-`，例如 `部署`、`i18n` 或 `material-symbols`。大写字母或空格会导致 `FRONT_MATTER_TAG_INVALID`。搜索按前缀匹配：`deployments` 能匹配 `deploy`，却不能匹配 `deployed`。需要其他词形时请分别添加标签。

## 在浏览器中使用

搜索窗口使用 SIMAI Framework 的 `sf-search` 组件。Docara 提供当前语言的搜索结果，按页面标题、标签、小标题和正文排序。首次查询时才加载索引。单击“搜索”，或按 `Cmd/Ctrl + K` 或 `/`，输入至少两个字符，再使用方向键和 Enter 选择结果。宽屏上会在结果列表右侧显示匹配词周围的文字。最近的查询保存在浏览器中。按 Escape 先清空查询；输入框为空时再按一次即可关闭窗口，并将焦点移回按钮。

### 通过链接打开搜索

要从正文链接打开搜索框，请在 Markdown 中使用 `#docara-search` 作为链接地址：

```markdown
没有找到答案？[打开搜索](#docara-search)。
```

可以把这个链接放在段落、列表、首屏或行动按钮中。构建后它指向当前语言首页，并带有 `data-docara-search-open` 属性。`_docara/search.js` 根据该属性打开同一个搜索框。禁用 JavaScript 时，点击链接会打开首页。页面禁用搜索（`search.enabled: false`）时，它也是普通的首页链接。内置的 [404 页面](/zh-hans/build/hosting/#404-页面)使用相同的链接。

搜索会统一大小写和 Unicode 表示，并将俄语字母 U+0435 和 U+0451 视为等价。结果按页面标题、`tags`、小标题、描述和正文排序。这是支持前缀匹配的本地全文搜索，目前不支持纠正拼写、词形分析或 AI 语义搜索。

## 搜索无法使用时

1. 检查最终页面计划中是否包含 `search.enabled: true`。
2. 确认 `_docara/search-index.json` 和 `_docara/search.js` 存在。
3. 运行 `php vendor/bin/docara verify-static build_production`。
4. 按报告顺序修复第一个搜索错误，然后重新构建网站。

“没有找到结果”表示查询成功但没有匹配页面。“搜索暂时不可用”表示索引加载失败，或索引与锁定的接口约定不符。

## 另请参阅

- [页面元数据](/zh-hans/authoring/markdown/#页面元数据)：`tags` 的设置位置
- [搜索错误代码](/zh-hans/reference/errors/site/#搜索)
- [菜单与章节](/zh-hans/authoring/navigation/)：隐藏页面和搜索
