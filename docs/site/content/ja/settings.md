---
description: "Docara サイトの設定を始める方法と検証手順。設定の階層、アドレス、SEO と GEO、ブランドとテーマ、レイアウト、検索、読書環境、読者パネルを解説します。"
tags: [サイト設定, 設定, 構成, docara-json]
---

# サイト設定

Docara の設定には、サイト（`docara.json`）、セクション（`section.json`）、ページ（`<page>.page.json`）の 3 階層の検証可能な JSON ファイルを使います。変更したい内容に応じて該当するファイルだけを編集し、ページの最終構成を確認します。

## このセクションの内容

- [サイト、セクション、ページ](/ja/settings/levels-and-inheritance/) — 各階層の設定、継承とリセット、値の取得元
- [サイトのアドレスと検索エンジン](/ja/settings/site-address/) — `base_url`、`site_url`、`sitemap.xml`、`robots.txt`、`llms.txt`
- [SEO と GEO](/ja/settings/seo-and-geo/) — 検索エンジンや AI アシスタントがサイトを見つける仕組み、公開前の設定と確認事項
- [ブランドとテーマ](/ja/settings/branding-and-theme/) — ロゴ、名前、ファビコン、配色、ライトテーマとダークテーマ
- [レイアウト領域](/ja/settings/layout-and-regions/) — ページ形式、幅、スクロールバー、ヘッダー、メニュー、目次、フッター
- [検索](/ja/settings/search/) — インデックス、ページの除外、同義語
- [読書時のナビゲーション](/ja/settings/reading/) — パンくずリスト、ページの目次、前後のページへのリンク
- [読者パネル](/ja/settings/reader-preferences/) — 読者が選べるテーマ、文字サイズ、本文の幅

言語と翻訳については[多言語サイト](/ja/authoring/multilingual-site/)、メニューについては[メニューとセクション](/ja/authoring/navigation/)を参照してください。全フィールドの型と既定値は [docara.json](/ja/reference/docara-json/) と [section.json と page.json](/ja/reference/section-and-page/) に掲載しています。

## 設定を変更する手順

1. リファレンスでフィールドを探し、どの階層で設定できるか確認します。
2. スキーマに従い、`docara.json`、最も近い `section.json`、ページの設定ファイル、Markdown のメタデータのうち、該当するものを編集します。
3. `docara doctor`、単一ページのビルド `build --page`、`verify-static` を実行します。共通の構造を変更した場合はサイト全体をビルドします。
4. 予期しない値になった場合は、[ページプラン](/ja/settings/levels-and-inheritance/#値の出所を調べる)で値の取得元を調べます。
