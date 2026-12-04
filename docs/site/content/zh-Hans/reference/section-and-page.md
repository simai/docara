---
description: "section.json 与 page.json 的完整字段参考，包含说明、默认值、类型、验证规则、通用外观字段及页面元数据键。"
tags: [section-json, page-json, front-matter, 配置, 字段]
---

# section.json 与 page.json

`section.json` 配置整个分区，包括相邻的概览页和该目录中的所有页面。`<page>.page.json` 可调整单个页面的设置，还可以指定 `description` 和 `slug`。有关层级继承和重置，请参阅[站点、分区与页面](/zh-hans/settings/levels-and-inheritance/)。

## 如何阅读字段表

以下表格在构建时根据 JSON Schema 生成。文件中省略的字段从上级继承，取自最近的上级 `section.json` 或 `docara.json`。说明下方的“默认值”是任何层级都未指定该字段时 Docara 使用的内置值。“技术详情”列出类型、验证规则以及该字段在模式中的位置。

## section.json

### 基本设置

:::schema_reference {schema=section scope=section fields=schema,version,title,locale,preset}
:::

### 外观

:::schema_reference {schema=section scope=section fields=branding,settings,layout}
:::

### 菜单、阅读与搜索

:::schema_reference {schema=section scope=section fields=navigation,header_navigation,reading,search}
:::

### 示例与代码

:::schema_reference {schema=section scope=section fields=examples,code}
:::

## page.json

### 基本设置

:::schema_reference {schema=page scope=page fields=schema,version,title,description,slug,locale,preset}
:::

### 外观

:::schema_reference {schema=page scope=page fields=branding,settings,layout}
:::

### 菜单、阅读与搜索

:::schema_reference {schema=page scope=page fields=navigation,header_navigation,reading,search}
:::

### 示例与代码

:::schema_reference {schema=page scope=page fields=examples,code}
:::

## 通用外观字段

这几组字段在三个层级中相同。下表根据 `presentation.schema.json` 生成。

:::schema_reference {schema=presentation scope=shared}
:::

## Markdown 元数据

Markdown 页面开头的前置元数据块仅接受 `title`、`description`、`tags`、`draft`、`noindex`、`translation_key`、`profile` 和 `composition_recipe`。各键的作用见 [Markdown](/zh-hans/authoring/markdown/#页面元数据)。
