---
description: ベースパス base_url と公開アドレス site_url の設定。サイトマップ、robots.txt、llms.txt、正規 URL、共有カード、ブラウザータブのタイトルを解説します。
tags: [site_url, base_url, sitemap, robots, llms, seo, アドレス]
---

# サイトのアドレスと検索エンジン

## ベースパス：base_url

`base_url` はサーバーでサイトを公開するパスです。ドメインのルートなら `"/"`、
サブディレクトリなら `"/docs/"` などを本番ビルド前に指定します。ジェネレーターは内部リンクやファイルの URL にこの値を付け、`verify-static` はリンク先がその範囲内にあることを検証します。

## 公開アドレス：site_url

`site_url` はサイトの絶対公開 URL で、オリジンと `base_url` を組み合わせたものです。
`site_url` のパスと `base_url` が異なる場合、ビルドは次のエラーで停止します。
`SITE_URL_BASE_MISMATCH`.

```json
{
  "base_url": "/docara/",
  "site_url": "https://simai.github.io/docara/",
  "discovery": {
    "description": "Docara ドキュメント。",
    "llms_links": [
      {"title": "AI manifest", "path": "ai.json", "description": "機械可読なドキュメントインデックス"}
    ]
  },
  "branding": {
    "share_image": "assets/share.png"
  }
}
```

`site_url` を指定すると、ビルド時に次の処理が追加されます。

- サイトルート（`base_url` 配下）に `sitemap.xml`、`robots.txt`、`llms.txt`、`llms-full.txt` を書き出します。
- インデックス対象の各ページの隣にテキスト版 `index.md` を置きます。
- 各ページの `canonical` と `hreflang`、リダイレクトページの正規 URL を絶対 URL にします。
- schema.org の JSON-LD を追加します。`WebSite`、`inLanguage` と `dateModified` と画像を含む `TechArticle`（言語別ホームは `WebPage`）、パンくずリストがあれば `BreadcrumbList` を追加します。
- Open Graph と Twitter card の `og:title`、`og:description`、`og:url`、`og:type`（言語別ホームは `website`、他は `article`）、翻訳用の `og:locale` と `og:locale:alternate`、`og:site_name`、`twitter:card`、`og:image`、`twitter:image` を追加します。

**`sitemap.xml`** はインデックス対象の全公開ページの絶対 URL と最終更新日 `lastmod` を列挙します。更新日はソースファイルの最終 Git コミット日時で、Git がなければ省略します。翻訳ページには全訳への `xhtml:link hreflang` を付けます。下書き（`draft: true`）、フロントマターに
`noindex: true` があるページ、リダイレクトページ、`404.html` ページ、
末尾のパスが 4xx／5xx のコードであるその他のエラーページ（例：
`404/`）、`publish-current` モードで翻訳の代わりに
原文を表示するページは含みません。

**`robots.txt`** はサイト全体のクロールを許可し、`sitemap.xml` の場所を示します。
`discovery.ai_crawlers: "deny"` を設定すると、
GPTBot、ClaudeBot、Google-Extended、PerplexityBot、CCBot などの AI クローラーを拒否します。通常の検索エンジンには影響しません。検索ロボットが `robots.txt` を読むのはドメインのルートだけです。GitHub Pages のプロジェクトサイトなどサブディレクトリにある場合は、ドメインルートから同じファイルを返すか、サイトマップへのリンクが必要です。

**`llms.txt`** は [llmstxt.org](https://llmstxt.org/) の規約に従います。見出しはサイト名、その後に説明（`discovery.description` または既定言語のホームの description）、既定言語のトップレベルのメニューへのリンクと説明、他の言語のホーム、`discovery.llms_links` と `sitemap.xml` からのリンクを含む機械可読ファイル、および
`_docara/page-metadata.json` を掲載します。`llms_links` のパスは `base_url` を基準とします。
ファイルはビルド後に作成しても構いません（例：専用スクリプトで作る `ai.json`）が、`verify-static` 実行時には存在する必要があります。

**`llms-full.txt`** は既定言語のインデックス対象ページを 1 ファイルにまとめます。各ページはタイトル、説明、URL で始まり、内部リンクは絶対 URL です。各ページの隣の **`index.md`** は同じ形式の単一ページのテキスト版です。ページから次のタグで参照します。
`<link rel="alternate" type="text/markdown">`。生成対象は
Markdown ページだけで、フロントマターと `:::preserved` ブロックは除外します。用途と AI 向けの書き方は [SEO と GEO](/ja/settings/seo-and-geo/) を参照してください。

`branding.share_image` は共有用画像です。プロジェクト内の PNG または JPEG（WebP は
一部のサービスで表示されません）、`"auto"`、`false` が指定できます。既定値 `"auto"` では言語ごとに 1200×630 の画像を生成します。サイト名、言語別ホームの説明（既定言語では `discovery.description`）、サイトの URL を表示します。PHP の GD と FreeType が必要で、利用できない場合は画像を出力しません。文字はラテン、キリル、ギリシャ文字に対応し、それ以外の文字体系は画像に描画されません。`false` で画像を無効にし、`section.json` と `*.page.json` でセクションまたはページごとに上書きできます。`site_url` がなければ画像は公開されません。

`site_url` を指定しないと、これらのファイルとタグは生成されず、従来の出力になります。コンテンツがルートに独自の `robots.txt`、
`sitemap.xml`、`llms.txt`、`llms-full.txt` をすでに公開している場合、`site_url` 付きのビルドは次のエラーで停止します。
`DISCOVERY_FILE_COLLISION`.

`verify-static` は `site_url` が設定されている場合に 3 つのファイルの存在と
内容を検証します。`sitemap.xml` が正しい urlset であり、各 URL が
`site_url` 配下のビルド済みインデックス対象ページを指すこと、対象ページをすべて
網羅すること、`hreflang` がその言語のページを指すこと、`robots.txt` が期待値と一致すること、`llms.txt` の各リンクが `site_url` 配下の出力ファイルを指すことを確認します。

ポータル内の単一パス用にビルドする場合は `site_url` に加えて `portal` セクションを指定します。この場合 `llms.txt` だけを書き出し、`sitemap.xml` と
`robots.txt` はポータルに任せます。[ポータル向けのビルド](/ja/build/portal/)を参照してください。

CI では `base_url` と同じステップで `site_url` を指定すると便利です。GitHub Pages では `actions/configure-pages` が両方の値を返します。

```bash
jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
  '.base_url = $base | .site_url = $site' docara.json > docara.json.pages
mv docara.json.pages docara.json
```

ここで `BASE_PATH` は `steps.pages.outputs.base_path`、`SITE_URL` は
`steps.pages.outputs.base_url` です。次のサイトもこの構成でビルドしています。
<https://simai.github.io/docara/>.

## ブラウザータブのタイトル

ページの `<title>` は「ページタイトル — サイト名」です。ページタイトルが
サイト名と同じ場合（通常はホームページ）、重複を省いて `<title>Docara</title>` と表示します。「Docara — Docara」にはなりません。

## 関連項目

- [ホスティングへの配置](/ja/build/hosting/) — 各種のホスティングにおける `base_url`
- [ポータル向けのビルド](/ja/build/portal/)
- [docara.json のアドレスと公開に関するフィールド](/ja/reference/docara-json/#url-と公開設定)
