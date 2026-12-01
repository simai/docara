---
description: "verify-static の診断マーカー。リンク切れ、存在しないアンカー、重複する ID、検索、言語、リダイレクト、ビルドファイルに関する原因と対処方法を説明します。"
---

# ビルド検証の診断マーカー

`docara verify-static` はビルド済みサイトを検証します。問題が見つかると、JSON の `broken` に次のフィールドを持つ項目を返します。

```json
{"page": "ru/start/index.html", "reference": "../guide/#setup", "target": "@missing-fragment:setup"}
```

- `page` はエラーが見つかったページです。ビルド全体の問題なら `@build` です。
- `reference` はリンク、または `@` から始まる診断マーカーです。
- `target` はリンクの宛先、マーカー、または説明です。

項目に `@` マーカーがなければ通常のリンク切れで、ビルド結果に `target` のファイルが存在しません。元の Markdown のリンクを修正して再ビルドしてください。[ビルドの検証](/ja/build/verify/)を参照してください。

以下のマーカーの多くは、`docara build` の後に出力を編集したか、別のバージョンの Docara でビルドしたことを示します。同じバージョンで再ビルドし、`build_*` 内のファイルを直接編集しないでください。

## リンクとアンカー

通常、これらのエラーは Markdown で修正できます。

| マーカー | 原因と対処方法 |
| --- | --- |
| `@missing-fragment` | リンク先のアンカー `#...` がページにありません。アンカー名はコロンの後に表示されます。 **対処方法:** ビルド済みページで見出しの実際の `id` を確認し、リンクを修正してください。見出しの文言が変わるとアンカーも変わります。 |
| `@duplicate-html-id` | 同じ `id` を持つ要素がページ内に2つあります。通常は同じ見出しが2回使われています。 **対処方法:** 一方の見出しを書き換えてください。 |
| `@unsafe-fragment-encoding` | リンクのアンカーのエンコーディングが不正です。`%XX` の形式が壊れているか、UTF-8 ではありません。 **対処方法:** アンカーを通常のテキストで指定するか、エンコーディングを修正してください。 |
| `@unsafe-percent-encoding` | リンクのパスに不正な `%XX` があります。 **対処方法:** リンクのパスを修正してください。 |
| `@unsafe-decoded-path-segment` | デコードしたパスに `/`、`\` または `..` が含まれています。 **対処方法:** 区切り文字をエンコードせず通常のパスを使ってください。 |
| `@outside-root` | 相対リンクが `../` でサイトのルートより上に移動します。 **対処方法:** `/section/page/` のようにルートからのパスを指定してください。 |
| `@outside-deployment-base` | ルートからのリンク `/...` が `base_url` の外を指しています。 **対処方法:** `base_url` を確認するか、サイト内のパスを指定してください。 |
| `@html-fragment-inventory` | ページを解析して `id` の一覧を取得できませんでした。 **対処方法:** サイトを再ビルドしてください。再発する場合は不具合を報告してください。 |
| `@unreadable` | ビルド済みの HTML ファイルを読み取れません。 **対処方法:** ファイルの権限を確認して再ビルドしてください。 |

## ビルドの内容

| マーカー | 原因と対処方法 |
| --- | --- |
| `@unsafe-artifact-entry` | ビルドにシンボリックリンク、ハードリンク、特殊ファイルが含まれています。 **対処方法:** `assets/` とコンテンツから該当する項目を削除し、再ビルドしてください。 |
| `@build-receipts-in-output` | 公開ディレクトリ内に管理用の `.docara/` が含まれています。本来は出力と並ぶディレクトリです。 **対処方法:** 再ビルドし、公開するディレクトリに `.docara/` をコピーしないでください。 |
| `@html-base-element` | ページに `<base>` タグが含まれています。 **対処方法:** タグを削除してください。Docara は `<base>` を使わずにリンクを生成します。 |
| `@page-build-identity` | ページの管理情報（言語、ドキュメントのバージョン）がビルド計画と一致しません。 **対処方法:** サイト全体を再ビルドしてください。 |
| `@resolved-page-plans` | ビルド済みページの計画がないか破損しています。 **対処方法:** サイト全体を再ビルドしてください。 |
| `@standalone-examples` | 隔離して表示する例のファイルがビルド記録と一致しません。 **対処方法:** サイト全体を再ビルドしてください。 |
| `@discovery-files` | `sitemap.xml`、`robots.txt`、`llms.txt` が期待する内容と一致しないか、`llms.txt` のリンク先ファイルがありません。 **対処方法:** サイトを再ビルドしてください。`discovery.llms_links` の対象を別のスクリプトで生成する場合は、検証前に作成してください。 |

## 検索、言語、リダイレクト

| マーカー | 原因と対処方法 |
| --- | --- |
| `@search-artifacts-missing` | 検索が有効なのに、`_docara/` に検索ファイルがありません。 **対処方法:** サイトを再ビルドしてください。 |
| `@search-artifacts-unexpected` | 検索が無効なのに、検索ファイルまたはそのリンクが残っています。 **対処方法:** 空の出力ディレクトリに再ビルドしてください。 |
| `@search-index-contract` | 検索インデックスとビルド済みページが一致しません。 **対処方法:** サイト全体を再ビルドしてください。 |
| `@locale-route-contract` | 言語間のリダイレクトが `locale_routing` と一致しません。 **対処方法:** サイト全体を再ビルドしてください。 |
| `@redirect-contract` | リダイレクトページが `redirects.json` と一致しません。 **対処方法:** サイト全体を再ビルドしてください。 |

## SIMAI Framework とコンポーネントカタログ

| マーカー | 原因と対処方法 |
| --- | --- |
| `@framework-asset-projection`, `@framework-shell-asset`, `@vendor-asset-selection` | `_docara/` 内の SIMAI Framework のファイルが `simai-framework.lock.json` に固定した内容と異なります。 **対処方法:** サイトを再ビルドし、`_docara/` のファイルは直接編集しないでください。 |
| `@framework-shell-stylesheet`, `@site-theme-stylesheet` | ビルド後にサイトの外観やテーマのスタイルが変更されています。 **対処方法:** サイトを再ビルドしてください。 |
| `@framework-preload-order`, `@framework-preload-contract` | ページ上の SIMAI Framework ファイルのプリロード順序が想定と異なります。 **対処方法:** サイトを再ビルドしてください。 |
| `@component-catalog-contract`, `@component-index-contract`, `@public-registry-schema-projections` | サイトのコンポーネントカタログまたはスキーマリファレンスが Docara パッケージと一致しません。 **対処方法:** プロジェクトにインストールされているものと同じバージョンの Docara で再ビルドしてください。 |

## マーカーの代わりに返るエラーコード

| コード | 原因と対処方法 |
| --- | --- |
| `PREVIEW_BUILD_PURPOSE_FORBIDDEN` | 公開用のビルドではなく、プレビュー用のディレクトリを検証しています。 **対処方法:** `docara build production` でサイトをビルドし、`build_production` を検証してください。 |
