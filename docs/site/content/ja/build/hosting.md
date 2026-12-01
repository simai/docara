---
description: nginx、Apache、GitHub Pages、Netlify、S3 に build_production を配置する方法。PHP、Composer、Node.js はビルドマシンにのみ必要です。
tags: [デプロイ, ホスティング, deploy]
---

# ホスティングへの配置

`build production` の出力は静的ファイル一式です。nginx、Apache、GitHub Pages、Netlify、Web 配信対応の S3 互換ストレージなど、静的ホスティングは `build_production/` をそのまま配信できます。PHP、Composer、Node.js はビルドする環境にだけ必要です。

## アップロードの前に

アップロードするディレクトリをビルドし、そのディレクトリ自体を検証します。

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static` はプロジェクトの PHP コードを実行せず、静的な
ディレクトリを検証します。対象はマニフェストのページと実際の HTML ファイル、ローカルリンクと
`#fragment`、HTML の `id` の一意性、アセット、検索インデックス、解決済みページプラン、
リダイレクトページ、コンポーネントカタログ、SIMAI Framework の展開結果、ビルドの検証記録です。終了コードが 0 以外ならアップロードを中止してください。詳しくは[静的サイトの検証](/ja/build/verify/)を参照してください。

`build_production/` の中身をすべてそのままアップロードします。隣の `build_production.docara/` にあるビルドの検証記録は読者には不要なので、ホスティング環境にはアップロードしません。`file://` で直接開くと、読みやすい URL、`base_url`、検索、アセットの読み込みが動作しません。ローカルプレビューには次を使用します。
`serve production --no-build`.

## ルーティング

各ページは `index.html` を含むディレクトリです。ルート `/guides/install/` はファイル `guides/install/index.html` に対応します。ディレクトリへのリクエストに対して
サーバーが `index.html` を返すようにします。ほとんどの静的ホスティングでは
これが既定の動作です。

nginx:

```nginx
server {
    root /var/www/docs/current;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }
}
```

Apache（`.htaccess` または仮想ホストの設定）：

```apache
DirectoryIndex index.html
```

## サブディレクトリでの公開

ドメイン直下ではなく、たとえば
`https://example.com/docs/` で開くサイトでは、ビルド前に `docara.json` の `base_url` を設定します。

```json
{
  "base_url": "/docs/"
}
```

Docara はこの接頭辞に合わせてリンク、アセット、検索の URL を作り、`verify-static` もそれを基準に検証します。Markdown の `[クイックスタート](/ja/start/quick-start/)`、メニュー項目の `href`（
`header_navigation` 内）、内部プレビューの URL、画像
`![図](/ja/guide/scheme.png)`、`srcset`、動画の `poster` など、著者がルート相対で書いたアドレスにも、ビルド時に
接頭辞を追加します。同じコンテンツをドメイン直下でもサブディレクトリでも使えます。サーバーが `/docs/` で配信するディレクトリに `build_production/` の中身をアップロードしてください。ビルド後にリンクを手動で修正する必要はありません。GitHub Pages のプロジェクトサイトは通常、
`https://<owner>.github.io/<repository>/` という形式なので、`base_url` は
`"/<repository>/"`.

## Redirects

`redirects.json` のエントリは旧 URL の通常の HTML ページになります。`old/route/index.html` には同じ転送先への canonical、`noindex`、meta refresh、画面に表示するリンクが入ります。サーバーにリダイレクト設定は不要です。HTTP 301 を返せるホスティングなら別途ルールを追加できますが、静的なリダイレクトページも残します。ファイル形式は[リダイレクト](/ja/authoring/redirects/)を参照してください。

## サイトルートからのリダイレクト

Docara はサイトルート（`base_url` 配下の `/`）を、`/ja/` など既定の言語へのリダイレクトページとしてビルドします。完全な canonical URL と `noindex` があるため、検索エンジンも解釈できます。ホスティングが HTTP 301 に対応する場合は、ルールを 1 つ追加するとクローラーに新しい URL を直接返せます。

- **nginx:**

  ```nginx
  location = / {
      return 301 /ja/;
  }
  ```

- **Apache**（サイトルートの `.htaccess`）：

  ```apache
  RedirectMatch 301 ^/$ /ja/
  ```

- **Netlify と Cloudflare Pages**（出力ルートの `_redirects` ファイル）：

  ```text
  /  /ja/  301
  ```

このリダイレクトページは、サーバールールを設定できないホスティングやローカルプレビューでも使えるよう出力に残します。

## ページのテキスト版

`site_url` を設定すると、各ページの横に AI アシスタント向けのテキスト版が生成されます（`index.html` の隣の `index.md`）。ダウンロードではなくテキストとして配信してください。nginx は既定で `.md` の MIME タイプを定義していないため、次の設定を追加します。

```nginx
types {
    text/markdown md;
}
```

テキスト版と AI 向けのファイルの詳細は [SEO と GEO](/ja/settings/seo-and-geo/) を参照してください。

## 404 ページ

ビルドは、サイトルート（`base_url` 配下）に `404.html` を生成します。通常のヘッダー、ナビゲーション、検索、テーマを備えた「ページが見つかりません」画面です。見出し、短い説明、ホームへのリンク、検索を開くリンク（JavaScript 無効時はホームへ移動）を表示します。文言はサイトの既定言語（`default_locale`）から取得します。Docara には英語版とロシア語版が用意されています。

サーバーは存在しない任意の URL にこのページを返します。例：
`/ja/a/b/c/`。リンク、スタイル、スクリプト、検索インデックスはすべて
`base_url` を考慮したサイトルート相対の URL を使うため、どの階層でも同じように動作します。

このページは検索エンジンとサイトの構造から除外されます。
`<meta name="robots" content="noindex">` が付き、ナビゲーション、検索、および以下のファイルには含まれません。
`sitemap.xml`、`llms.txt`、`_docara/page-metadata.json` を使えます。

### ホスティングで有効にする

存在しない URL には `404.html` を返し、HTTP ステータスコード 404 を維持します。

- **nginx:**

  ```nginx
  server {
      root /var/www/docs/current;
      index index.html;
      error_page 404 /404.html;

      location / {
          try_files $uri $uri/ =404;
      }
  }
  ```

- **Apache**（`.htaccess` または仮想ホストの設定）：

  ```apache
  ErrorDocument 404 /404.html
  ```

- **GitHub Pages** はサイトルートの `404.html` を自動的に返します。Netlify も同様で、追加設定は不要です。
- **S3 互換ストレージ：** 静的サイト設定のエラードキュメントに `404.html` を指定します。

サブディレクトリで公開するサイトでは、パスに `base_url` を加えます。たとえば
nginx や Apache では `/404.html` の代わりに `/docs/404.html` を指定します。

### 文言を変更する

ページの文言には既定言語の `lang.json` 内の `error.not_found.*` キーを使います。

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "error": {
    "not_found": {
      "title": "ページが見つかりません",
      "message": "ページが移動した可能性があります。ホームまたは検索からお探しください。",
      "home": "ホームへ",
      "search": "ドキュメントを検索"
    }
  }
}
```

内容全体を置き換えるには、既定言語のコンテンツルートに `404.md` ページを作成します（例：`content/ja/404.md`）。通常の Markdown でフロントマターやコンポーネントを使えます。ビルド時に `404.html` として公開し、
`/ja/404/` の代わりに使用します。`noindex` を追加します。ナビゲーションと検索から除外し、
パンくずリスト、目次、「前へ／次へ」リンクも無効にします。このページではホームと検索へのリンクを自分で記述します。アドレスが
`#docara-search` のリンクは組み込みページと同じように検索を開きます。JavaScript を無効にした場合や
検索機能がないサイトではホームに移動します（[サイト内検索](/ja/settings/search/#検索を開くリンク)を参照）。

```markdown
# ページが見つかりません

アドレスを確認するか、[ホームページに戻る](/ja/)、または
[検索を開いてください](#docara-search)。
```

リンクはサイトルートから書きます（`/ja/start/`）。ビルド時に `base_url` が追加されます。相対リンクと画像も、ページのアドレスが `/ja/404/` であると想定して、サイトルートからの URL に変換されます。

### 無効にする

```json
{
  "not_found": {
    "enabled": false
  }
}
```

このページを無効にすれば、`404.html` の追加前と同じようにファイルは生成されず、
`404.md` がある場合は、通常の `/ja/404/` ページとして公開されます。

### 多言語サイトとポータル

サイトには既定言語の `404.html` が 1 つだけあります。存在しない URL にはサーバーが同じファイルを返すためです。Docara は他の言語用の `/en/404.html` を作りません。`content/en/404.md` は通常の
`/en/404/` ページとなり、`sitemap.xml` には含まれません。

ポータル向けビルドでは `404.html` を生成しません。ポータルが管理するファイルだからです。`"not_found": {"enabled": true}` を指定すると、
`PORTAL_NOT_FOUND_PAGE_FORBIDDEN` でビルドが停止します。詳しくは
[ポータル向けのビルド](/ja/build/portal/)を参照してください。

## キャッシュ

共通リソースは `<base_url>_docara/` に一度だけ公開します。パスに SHA-256 やリビジョンが入るファイルは内容が変わると URL も変わるので、長期間キャッシュできます。

- `_docara/docara-shell.<sha256>.css` — 複数ページで共用するシェルの CSS。通常は 1 ページにつき 4～6 ファイルです。
- `_docara/brand/<sha256>.*`;
- `_docara/vendor/simai-framework/runtime/<revision>/**`.

これらには `Cache-Control: public, max-age=31536000, immutable` が適しています。HTML ページと、パスにハッシュを含まない `_docara/` のファイル、たとえば
`_docara/search-index.json` と `_docara/search.js` は `immutable` を付けずに配信し、
`ETag` または `Last-Modified` で更新を確認します。ページのリソースの一部はバージョンパラメーター（`?docara_v=…`、`?sf_v=…`）を使うので、CDN はクエリ文字列をキャッシュキーに含める必要があります。

```nginx
location ~ ^/_docara/(docara-shell\.[0-9a-f]{64}\.css$|brand/[0-9a-f]{64}\.|vendor/simai-framework/runtime/) {
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

サブディレクトリで公開する場合は、式の先頭に `base_url` の接頭辞を加えます。

## サンプルが読み込むファイル

独立したサンプル（`preview=sandbox`）は、固有の URL を持たない隔離フレームで実行され、ブラウザーからは別のオリジンとして扱われます。このフレームが SIMAI Framework のフォントとアイコン名一覧を取得するには、サーバーの `Access-Control-Allow-Origin: *` ヘッダーで任意のオリジンからの読み取りを許可します。許可しないとアイコンや Inter フォントが表示されず、アイコン選択欄も空になります。

```nginx
location ~ ^/_docara/vendor/simai-framework/runtime/.+\.(woff2|otf)$|^/_docara/vendor/simai-framework/runtime/.+/core/contracts/icon-names\.v1\.json$ {
    add_header Access-Control-Allow-Origin "*";
    add_header Cache-Control "public, max-age=31536000, immutable";
}
```

このヘッダーが必要なのは該当ファイルだけで、ページや他のリソースには不要です。GitHub Pages ではすべてのファイルに自動で付きます。

## ホスティングサービスごとの設定

- **GitHub Pages。** GitHub Actions（`actions/upload-pages-artifact`）で公開する場合は `build_production/` をアーティファクトとしてアップロードします。ブランチから公開する場合はルートに空の `.nojekyll` を置いてください。Jekyll がアンダースコアで始まる `_docara/` を除外するのを防ぎます。
- **Netlify など。** 公開ディレクトリに `build_production` を指定します。サービス内でビルドする場合は PHP 8.2 以上、Composer、Node.js 20 以上が必要です。CI で事前にビルドと検証を済ませ、出力をアップロードする方法もあります。
- **S3 互換ストレージ。** 静的サイトモードを有効にし、インデックスドキュメントに `index.html` を指定すると、ディレクトリ URL でページを開けます。CDN を経由する場合は、子ルートに対しても CDN が `index.html` を返すことを確認してください。

## アップロード後の確認

サイトルートと子ページを開き、スタイル、検索、
`#fragment` 付きのリンク、リダイレクトページを 1 つ確認します。複数の階層にある存在しない URL を開き、
サーバーがステータスコード 404 と、スタイルと検索のある `404.html` ページを返すことを確認します。ステージング、ダイジェスト照合、旧バージョンへの復元の手順は[公開とロールバック](/ja/build/publish/)を参照してください。
