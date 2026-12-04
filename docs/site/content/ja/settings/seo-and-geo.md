---
description: 検索エンジンや AI アシスタントの回答から Docara サイトを見つけられるようにする方法。ビルドで生成されるもの、必要な設定、公開前の確認事項を解説します。
tags: [seo, geo, 検索, ai, llms, sitemap, robots, json-ld, 共有画像, share_image]
---

# SEO と GEO

SEO は読者が検索エンジンでサイトを見つけるための取り組みです。GEO（生成エンジン最適化）は、ChatGPT、Claude、Perplexity、Alice、生成 AI 搭載の検索などがドキュメントを読み取り、適切に参照するための取り組みです。公開アドレス [`site_url`](/ja/settings/site-address/#公開アドレス-site-url)を設定すれば、Docara が大半の作業を行います。

## Docara が自動で生成するもの

`site_url` を指定してビルドすると、次の情報が生成されます。

- **サイトマップ** `sitemap.xml`。インデックス可能な全ページ、翻訳、最終更新日（`lastmod`）を含みます。
- **`robots.txt`**。クロールを許可し、サイトマップの場所を示します。
- 各ページの**正規 URL** と翻訳へのリンク（`hreflang`）。
- 検索結果や共有カードに使われるページの**説明**。
- **SNS とメッセージアプリ用のカード**。タイトル、説明、画像を Open Graph と Twitter card で指定します。
- **schema.org の構造化データ**を JSON-LD で出力します。サイト、言語と更新日を含む記事、セクションのパス（パンくずリスト）が対象です。
- **AI 向けファイル：**
  - `llms.txt` は [llmstxt.org](https://llmstxt.org/) の規約によるサイト目次。
  - `llms-full.txt` は既定言語の全ページの本文をまとめたファイル。
  - 各ページのテキスト版は `index.html` に隣接する `index.md` です。ページは `<link rel="alternate" type="text/markdown">` で参照します。
- **サイトルートから既定言語へのリダイレクト**。完全な canonical URL と `noindex` を含みます。

`site_url` を指定しない場合はこれらを生成せず、従来どおりローカルプレビュー向けの出力になります。

## 著者が設定する項目

1. **`site_url`** は `docara.json` に指定する公開 URL です。[サイトのアドレス](/ja/settings/site-address/)の例のように、CI の公開ステップで設定すると便利です。
2. **各ページの説明**はフロントマターの `description` に、読者が得られる情報を 160 文字以内の 1 文で記述します。省略時は最初の段落を使いますが、専用の説明を書く方が内容を的確に伝えられます。
3. **共有画像**は `branding.share_image` で指定します。省略すると、Docara はサイト名、説明、URL を載せた画像を言語別に生成します。独自の画像には 1200×630 の PNG または JPEG を使います。WebP も指定できますが、一部のサービスでは表示されません。`false` は画像を無効にします。セクションまたはページで `section.json` や `<page>.page.json` から上書きできます。言語ごとにコンテンツディレクトリがあるため、画像の言語をページに合わせられます。
4. **AI 向けサイト説明**は `discovery.description` に製品の概要を 1～2 文で記述します。省略時は `llms.txt` がホームページの説明を使います。
5. **AI クローラーのアクセス**は `discovery.ai_crawlers` で指定します。

   | 値 | 動作 |
   |---|---|
   | `allow`（既定） | AI クローラーがサイトを読み、AI アシスタントがページを参照できます。 |
   | `deny` | `robots.txt` が GPTBot、ClaudeBot、Google-Extended、PerplexityBot、CCBot などの AI クローラーを拒否します。通常の検索エンジンには影響しません。 |

```json
{
  "site_url": "https://docs.example.com/",
  "discovery": {
    "description": "Example 製品ドキュメント：インストール、設定、API。",
    "ai_crawlers": "allow"
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

## AI が読み取りやすいページの書き方

AI アシスタントはページを分割して読み、個々の段落を引用します。次のように書いてください。

- **H1 は 1 つだけ**にし、答えを探しやすい小見出しを使います。
- **各節の最初の文で答えを示し**、続いて詳細を説明します。
- **全ページで用語を統一します。** 新しい用語は初出時に説明し、用語集に追加します。
- **コードとコマンドはそのままコピーできる完全な形で示し**、コードフェンスに言語を指定します。
- **関連ページへのリンク**には「こちら」ではなく、移動先の内容が分かる文言を使います。

[品質レポート](/ja/authoring/documentation-quality/)では、説明の有無と長さ、見出し、長すぎる文、用語を検査します。

## サイトルート

サイトのメインアドレス（`https://docs.example.com/`）は、既定言語へのリダイレクトページになります。検索エンジンも解釈できますが、サーバーの HTTP 301 の方が確実です。ホスティングが対応している場合は追加してください。各種サーバーの例は[ホスティングへの配置](/ja/build/hosting/#サイトルートからのリダイレクト)にあります。

## 更新日

ページの更新日は、そのソースファイルを最後に変更した Git コミットの日時です。`sitemap.xml` の `lastmod`、構造化データの `dateModified`、および
`_docara/page-metadata.json`.

次のファイルに含まれます。CI のビルドでは Git 履歴を参照できるようにしてください。GitHub Actions では
`actions/checkout` ステップの `fetch-depth: 0` を設定します。履歴がないとすべてのページに
最新コミットの日時が入ります。ソースが Git の外にある場合は日付を省略してビルドします。

## 公開前の確認

1. `site_url` を指定してビルドし、`verify-static` を実行します。`sitemap.xml`、`robots.txt`、`llms.txt` と、それらに含まれる各リンクを検証します。
2. `docara qa report` を実行し、説明が空または長すぎると報告されたページを修正します。
3. ブラウザーで `llms.txt` と `llms-full.txt` を開き、AI が読んでもどのようなサイトか分かるか確認します。
4. メッセージアプリまたは[カードの検証ツール](https://www.opengraph.xyz/)で共有カードを確認し、構造化データは [Rich Results Test](https://search.google.com/test/rich-results) で確認します。
5. `sitemap.xml` を Yandex Webmaster と Google Search Console に送信します。

## 関連項目

- [サイトのアドレスと検索エンジン](/ja/settings/site-address/) — `sitemap.xml`、`robots.txt`、`llms.txt` の内容
- [ブランドとテーマ](/ja/settings/branding-and-theme/) — ロゴと共有用画像
- [docara.json のフィールド](/ja/reference/docara-json/#url-と公開設定)
