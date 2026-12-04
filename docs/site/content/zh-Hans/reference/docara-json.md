---
description: "docara.json 的完整字段参考，包括字段说明、默认值、类型和验证规则。构建时根据 JSON Schema 生成字段表。"
tags: [docara-json, 配置, 字段, 模式]
---

# docara.json

`docara.json` 是整站的配置文件。内容根目录、基础路径、公开网址、语言注册表和路由规则、文档版本、重定向文件、阅读器面板、Framework 锁文件及项目 Smart 组件的命名空间都在此设置。这里的外观、菜单和阅读设置是所有页面的默认值。

## 如何阅读字段表

以下表格在构建时根据 JSON Schema 和 Docara 代码生成，覆盖 `docara.json` 的所有字段。说明下方的“默认值”表示省略该字段时 Docara 使用的值。没有这一行时，表示该字段为必填项，或省略后相应功能不启用。“技术详情”列出类型、验证规则及字段在模式中的位置。

也可以在 `section.json` 和 `<page>.page.json` 中设置外观、菜单和阅读选项，详见 [section.json 与 page.json](/zh-hans/reference/section-and-page/)。有关各层级以及继承规则，请参阅[站点、分区与页面](/zh-hans/settings/levels-and-inheritance/)。

## 基本设置

:::schema_reference {schema=site scope=site fields=schema,version,title,preset,framework_lock,content_root,documentation_version}
:::

## 站点地址与发布

详见[站点地址与搜索引擎](/zh-hans/settings/site-address/)。

:::schema_reference {schema=site scope=site fields=base_url,site_url,discovery,redirects_file,not_found,page_transforms,portal}
:::

## 语言与翻译

详见[语言区域与路由](/zh-hans/authoring/multilingual-site/)。

:::schema_reference {schema=site scope=site fields=locale,default_locale,authoring_locale,locales,locale_routing,translation_tracking}
:::

## 外观

详见[品牌与主题](/zh-hans/settings/branding-and-theme/)和[布局区域](/zh-hans/settings/layout-and-regions/)。

:::schema_reference {schema=site scope=site fields=theme,branding,settings,layout,effects}
:::

## 菜单、阅读与搜索

详见[菜单与分区](/zh-hans/authoring/navigation/)、[阅读上下文](/zh-hans/settings/reading/)、[搜索](/zh-hans/settings/search/)和[阅读器面板](/zh-hans/settings/reader-preferences/)。

:::schema_reference {schema=site scope=site fields=navigation,header_navigation,header,reading,search,reader_preferences}
:::

## 示例、代码与扩展

:::schema_reference {schema=site scope=site fields=examples,code,documentation_tracking,smart}
:::
