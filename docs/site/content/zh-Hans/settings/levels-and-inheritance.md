---
description: "了解 Docara 如何合并网站、章节和页面设置，如何继承或重置设置，以及如何追溯配置值的来源。"
tags: [设置, 配置, 继承, reset, docara-json, section-json, page-json]
---

# 网站、章节和页面

Docara 从三个层级的 JSON 文件读取设置：

| 层级 | 文件 | 作用范围 |
| --- | --- | --- |
| 网站 | `docara.json` | 全部页面 |
| 章节 | `section.json` | 当前目录及其下的所有页面 |
| 页面 | `<page>.page.json` | 一份 Markdown 页面 |

每种文件都包含 `schema` 字段。`version` 可省略，若指定必须为 `1`。它表示文件格式版本，与文档的版本号无关。出现未知字段、错误类型、空的外观配置分支或不安全路径时，构建会停止。字段说明见 [docara.json](/zh-hans/reference/docara-json/) 和 [section.json 与 page.json](/zh-hans/reference/section-and-page/)。

## 各层级支持的设置

| 字段 | 网站 | 章节 | 页面 |
| --- | :---: | :---: | :---: |
| `preset`, `title`, `locale` | ✓ | ✓ | ✓ |
| `branding`, `layout`, `settings`, `examples`, `code` | ✓ | ✓ | ✓ |
| `navigation`, `header_navigation`, `search`, `reading` | ✓ | ✓ | ✓ |
| `reader_preferences` | ✓ | — | — |
| `framework_lock`, `content_root`, `base_url`, `site_url`, `default_locale`, `locales`, `locale_routing`, `translation_tracking`, `documentation_tracking` | ✓ | — | — |
| `documentation_version`, `redirects_file`, `page_transforms`, `not_found`, `discovery`, `portal`, `theme`, `effects`, `smart` | ✓ | — | — |
| `description`, `slug` | — | — | ✓ |

`section.json` 作用于对应的章节概览页及目录中的所有后代。Framework 锁定文件、内容根目录、基础地址、语言注册表、文档版本、重定向和项目命名空间只由网站配置管理。如果某个分支不需要自己的设置，就不用创建章节配置文件。

页面配置文件也是可选的。即使没有 `install.page.json`，`install.md` 也会继承网站和父章节设置并正常构建。正文保存在 `<route>.md` 中；`title`、`description`、`tags`、`draft` 和 `translation_key` 适合放在 [Markdown 元数据](/zh-hans/authoring/markdown/#页面元数据)中。页面配置文件则用于 `slug`、页面类型、菜单、布局等设置。重命名页面后需完整构建，并为旧地址添加[重定向](/zh-hans/authoring/redirects/)。

## 内置值和项目模板

Docara 从一组精简的内置设置开始：

| 字段 | 内置值 |
| --- | --- |
| `content_root` | `"content"` |
| `layout.key` | `"docara.docs"` |
| `layout.container.max` | `7` |
| `layout.content.gap` | `0` |
| `layout.scrollbar.preset` | `"overlay"` |
| `layout.regions.header.enabled` | `true` |
| `layout.regions.sidebar.enabled` | `true` |
| `layout.regions.main.enabled` | `true` |
| `layout.regions.outline.enabled` | `true` |
| `layout.regions.footer.enabled` | `false` |
| `search.enabled` | `false` |
| `search.indexed` | `true` |
| `reading.breadcrumbs` | `true` |
| `reading.toc` | `true` |
| `reading.mobile_toc` | `"auto"` |
| `reading.toc_depth` | `3` |
| `reading.previous_next` | `true` |
| `examples.fullscreen` | `true` |
| `examples.wrap` | `true` |
| `code.wrap` | `true` |

`init` 模板会在 `docara.json` 中写入 `docs` 预设、语言、根路径 `base_url`、品牌信息、宽度为 `7` 的容器、跟随系统的主题、文档版本、重定向文件、已启用的搜索和包含主题选项的读者面板。这些设置在项目文件中可见，可以直接修改。

## docara.json 示例

```json
{
  "schema": "docara.site.v1",
  "title": "我的项目",
  "preset": "docs",
  "content_root": "content/zh-Hans",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "zh-Hans",
  "locales": {
    "missing_page_policy": "skip",
    "zh-Hans": {
      "label": "简体中文",
      "direction": "ltr",
      "content_root": "content/zh-Hans",
      "public_prefix": "zh-hans",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "documentation_version": "current",
  "redirects_file": "redirects.json",
  "base_url": "/",
  "branding": {
    "title": "我的项目",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  },
  "layout": {
    "key": "docara.docs",
    "container": { "max": 7 },
    "content": { "gap": 0 },
    "scrollbar": { "preset": "overlay" }
  },
  "settings": {
    "theme": "system",
    "modal_blur": "none",
    "ui_radius": "default"
  },
  "examples": {
    "fullscreen": true,
    "wrap": true
  },
  "code": {
    "wrap": true
  },
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.font_size", "appearance.content_width"]
      }
    ]
  },
  "search": { "enabled": true, "indexed": true },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

章节配置示例，如 `content/zh-Hans/guides/section.json`：

```json
{
  "schema": "docara.section.v1",
  "title": "指南",
  "branding": { "label": "用户指南" },
  "layout": { "container": { "max": 6 } },
  "search": { "indexed": true },
  "reading": { "toc_depth": 4 }
}
```

页面配置示例，如 `content/zh-Hans/guides/install.page.json`：

```json
{
  "schema": "docara.page.v1",
  "title": "安装",
  "description": "如何安装项目。",
  "slug": "guides/install",
  "navigation": { "order": 20 },
  "reading": { "previous_next": false }
}
```

## 继承顺序

对于 `content/guides/install.md`，各层按以下顺序应用：

:::steps
1. Docara 内置值。
2. `docara.json`.
3. 可选的根级 `section.json`。
4. `content/section.json`.
5. `content/guides/section.json`.
6. `content/guides/install.page.json`.
7. Markdown 正文。

:::

后一级只在显式指定值时覆盖前一级。较近层级只能覆盖该层允许的字段；合并对象并不会使未知键变为有效键。

| 输入 | 结果 |
| --- | --- |
| 省略字段 | 保留继承值 |
| 只指定部分键的对象 | 递归合并对象 |
| 数组 | 整体替换原数组 |
| 标量 | 替换原值 |
| 外观配置分支中的 `{}` 或 `[]` | 模式验证错误 |
| `{"$reset": true}` | 将分支清空为空对象 |
| 重置并同时提供其他键 | 先清空分支，再写入新值 |

要重新继承上一级的值，请删除较近层级中的对应字段。不要向下复制整个最终对象，否则会掩盖值的来源，并阻止未来的默认值更新生效。

`layout` 的结构部分是例外。清空后，Docara 会恢复已注册的 `layout.key` 和完整的 `layout.regions` 映射，以确保页面仍具有可验证的框架。重置 `layout.container` 后，如果未同时指定新值，则使用内置值 `{"max": 7}`。作者原先指定的布局值会被移除。

`examples.fullscreen`、`examples.wrap` 和 `code.wrap` 遵循同样的层级。`fullscreen` 启用独立示例的响应式预览，此名称为兼容现有配置而保留。单个 `:::example` 的 `fullscreen` 和 `wrap` 在最终配置之后应用，仅控制该区块。

## 继承与重置示例

### 部分覆盖

网站的品牌信息可以包含 title、label 和 logo。章节只需更改 label：

```json
{
  "schema": "docara.section.v1",
  "branding": { "label": "API" }
}
```

title 和 logo 仍从上一级继承。

### 重置并指定新值

要移除继承的品牌文件并仅保留文字名称：

```json
{
  "schema": "docara.page.v1",
  "branding": {
    "$reset": true,
    "title": "打印版"
  }
}
```

最终页面不再保留继承的 `logo`、`logo_dark`、`favicon` 或 `label`。

### 重置且不指定值

```json
{
  "schema": "docara.page.v1",
  "navigation": { "$reset": true }
}
```

最终计划中的 `navigation` 会变为空 JSON 对象，该分支的来源指向页面配置文件，之前各层的值将被移除。渲染时使用安全行为：页面可见，且没有显式顺序。如果页面文件完全省略此分支，则仍会继承之前的设置。

### 搜索

下列章节配置将页面排除在索引之外：

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

某个页面可清空这一分支，并指定一组完整的新值：

```json
{
  "schema": "docara.page.v1",
  "search": {
    "$reset": true,
    "enabled": true,
    "indexed": true
  }
}
```

如果只指定 `{"indexed": true}` 而不重置，`enabled` 会继续继承。

### 阅读导航

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "$reset": true,
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 2,
    "previous_next": false
  }
}
```

重置只作用于 `reading`；branding、layout、search 和 navigation 各自独立继承。

### 布局区域

章节可为所有后代关闭右侧目录：

```json
{
  "schema": "docara.section.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": false }
    }
  }
}
```

某一页可以重新启用目录：

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": true }
    }
  }
}
```

此操作保留继承的 `sections` 列表。若显式指定 `sections`，新数组将整体替换原有的组合。详见[布局区域](/zh-hans/settings/layout-and-regions/)。

[网站、章节和页面的组合示例](/zh-hans/examples/composition-inheritance/)展示品牌继承、替换侧栏、章节关闭侧边区域后在页面层级重置，以及只为单页启用页脚的效果。

## 查明设置值的来源

构建后，打开输出目录旁的构建记录：

```text
build_<environment>.docara/resolved-page-plans.json
```

通过 `output` 或 `url` 找到页面，然后：

1. 在 `resolved_page_plan.configuration` 中查看最终设置；
2. 确认字段的 JSON Pointer，例如 `/layout/container/max`；
3. 在 `provenance` 中查找相同的指针；
4. 在 `trace` 中核对所列来源及其 SHA-256。

`@defaults` 表示内置值。`docara.json`、`section.json` 或页面配置文件则指明定义该值的具体文件。如果某字段的指针在重置后消失，其值就已经删除；被清空分支本身的指针仍保留，并指向执行重置的文件。构建记录字段详见 [JSON 模式](/zh-hans/reference/schemas/#构建生成的页面计划)。

对于单个页面，也可以通过下列命令查看上述信息：

```bash
docara inspect page /zh-hans/components/blocks/alert/ --json
docara build production --page=/zh-hans/components/blocks/alert/
```

## 何时需要完整构建

修改语言、地址、菜单、`lang.json` 中的共享标签、模式或 `section.json` 后，需要完整构建，因为菜单、搜索、页面导航和多个后代页面会同时受到影响。如果只修改某一页的文字或设置，并且保留了完整构建记录，则可以通过 `build --page` 单独重建该页。

## 另请参阅

- [docara.json](/zh-hans/reference/docara-json/)：全部网站级字段
- [section.json 与 page.json](/zh-hans/reference/section-and-page/)：章节和页面字段
- [品牌与主题](/zh-hans/settings/branding-and-theme/)
