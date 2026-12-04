---
description: "docara.json の各フィールドの説明、既定値、型、検証規則をまとめます。表はビルド時に JSON Schema から生成します。"
tags: [docara-json, settings, fields, schema]
---

# docara.json

`docara.json` はサイト全体の設定ファイルです。コンテンツのルート、ベース URL と公開 URL、言語一覧とルーティング、ドキュメントのバージョン、リダイレクトファイル、閲覧設定パネル、Framework のロックファイル、プロジェクトの Smart コンポーネントの名前空間はここで設定します。外観、メニュー、閲覧に関する設定は、すべてのページの既定値になります。

## フィールド一覧の読み方

以下の表はビルド時に JSON Schema と Docara のコードから生成され、`docara.json` のすべてのフィールドを含みます。説明の下の「既定値」はフィールドを省略した際の値です。この行がない場合、フィールドは必須か、省略すると対応する機能が無効になります。「技術情報」には型、検証規則、スキーマ内の位置が表示されます。

外観、メニュー、閲覧に関する設定は、`section.json` と `<page>.page.json` でも指定できます。[section.json と page.json](/ja/reference/section-and-page/)を参照してください。設定の階層と継承については、[サイト、セクション、ページ](/ja/settings/levels-and-inheritance/)で説明します。

## 基本設定

:::schema_reference {schema=site scope=site fields=schema,version,title,preset,framework_lock,content_root,documentation_version}
:::

## URL と公開設定

詳細は[サイトの URL と検索エンジン](/ja/settings/site-address/)を参照してください。

:::schema_reference {schema=site scope=site fields=base_url,site_url,discovery,redirects_file,not_found,page_transforms,portal}
:::

## 言語と翻訳

詳細は[言語とルーティング](/ja/authoring/multilingual-site/)を参照してください。

:::schema_reference {schema=site scope=site fields=locale,default_locale,authoring_locale,locales,locale_routing,translation_tracking}
:::

## 外観

詳細は[ブランドとテーマ](/ja/settings/branding-and-theme/)、[レイアウトと領域](/ja/settings/layout-and-regions/)を参照してください。

:::schema_reference {schema=site scope=site fields=theme,branding,settings,layout,effects}
:::

## メニュー、閲覧、検索

詳細は[メニューとセクション](/ja/authoring/navigation/)、[閲覧時のナビゲーション](/ja/settings/reading/)、[検索](/ja/settings/search/)、[閲覧設定パネル](/ja/settings/reader-preferences/)を参照してください。

:::schema_reference {schema=site scope=site fields=navigation,header_navigation,header,reading,search,reader_preferences}
:::

## 実行例、コード、拡張機能

:::schema_reference {schema=site scope=site fields=examples,code,documentation_tracking,smart}
:::
