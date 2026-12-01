---
description: "section.json と page.json の全フィールドの説明、既定値、型、検証規則、共通の外観設定、ページのメタデータキーをまとめます。"
tags: [section-json, page-json, front-matter, settings, fields]
---

# section.json と page.json

`section.json` はセクションの概要ページと、そのディレクトリ内の全ページを設定します。`<page>.page.json` は個々のページの設定を上書きし、`description` と `slug` も指定できます。継承とリセットについては[サイト、セクション、ページ](/ja/settings/levels-and-inheritance/)を参照してください。

## フィールド一覧の読み方

表はビルド時に JSON Schema から生成されます。ファイルで指定を省略すると、最も近い親ディレクトリの `section.json` または `docara.json` の値を継承します。どの階層にも指定がない場合の組み込み値は、説明の下の「既定値」に表示されます。「技術情報」には型、検証規則、スキーマ内の位置が表示されます。

## section.json

### 基本設定

:::schema_reference {schema=section scope=section fields=schema,version,title,locale,preset}
:::

### 外観

:::schema_reference {schema=section scope=section fields=branding,settings,layout}
:::

### メニュー、閲覧、検索

:::schema_reference {schema=section scope=section fields=navigation,header_navigation,reading,search}
:::

### 実行例とコード

:::schema_reference {schema=section scope=section fields=examples,code}
:::

## page.json

### 基本設定

:::schema_reference {schema=page scope=page fields=schema,version,title,description,slug,locale,preset}
:::

### 外観

:::schema_reference {schema=page scope=page fields=branding,settings,layout}
:::

### メニュー、閲覧、検索

:::schema_reference {schema=page scope=page fields=navigation,header_navigation,reading,search}
:::

### 実行例とコード

:::schema_reference {schema=page scope=page fields=examples,code}
:::

## 共通の外観設定

以下の設定グループは3つの階層で共通です。表は `presentation.schema.json` から生成されます。

:::schema_reference {schema=presentation scope=shared}
:::

## Markdown のメタデータ

Markdown ページ先頭のメタデータ（フロントマター）で指定できるキーは、`title`、`description`、`tags`、`draft`、`noindex`、`translation_key`、`profile`、`composition_recipe` です。各キーの説明は [Markdown](/ja/authoring/markdown/#метаданные-страницы) を参照してください。
