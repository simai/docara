---
description: Docara サイトをポータルの特定パス向けにビルドし、チェックサムと検証記録を添えてリリースアーカイブにまとめる方法。
---

# ポータル向けのビルド

ポータルは `https://portal.example.com/` のように複数の製品を 1 つのサイトにまとめます。各製品には専用のパス（`/ja/acme/docs/`）があり、ホームページ、言語接頭辞、ホスティング用ファイルはポータルが管理します。`portal` セクションを
`docara.json` に設定すると、そのパス向けのサイトがビルドされます。`portal-artifact` コマンドは
結果を 3 つのリリースファイルにまとめます。ポータルはこれをダウンロードして検証し、所定のパスに配置します。

## 設定

ポータル向けには個別のサイト設定を用意します。言語を 1 つに限定し、`base_url` にポータル内のパス、`site_url` に完全な URL を指定し、`portal` セクションを追加します。

```json
{
  "default_locale": "ja",
  "locales": {
    "ja": {
      "label": "日本語",
      "direction": "ltr",
      "content_root": "content/ja",
      "public_prefix": "",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "default_unprefixed",
    "root": "default_locale",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": false
  },
  "base_url": "/ja/acme/docs/",
  "site_url": "https://portal.example.com/ja/acme/docs/",
  "portal": {
    "product": "acme-docs",
    "home_url": "https://portal.example.com/ja/",
    "home_label": "portal.example.com"
  }
}
```

| キー | 必須 | 値 |
| --- | --- | --- |
| `portal.product` | はい | ポータルのレジストリにおける製品 ID。先頭は英小文字、以降には英小文字、数字、ハイフンを使用できます。リリースファイル名にも使われます。 |
| `portal.home_url` | はい | ポータルのホームページの絶対 `https` URL。各ページのヘッダーからリンクします。 |
| `portal.home_label` | いいえ | ポータルトップへのリンクテキスト（最大 80 文字）。既定値は `home_url` のホスト名です。 |

次の場合、ビルドは理由を示して停止します。

- `site_url` が設定されていない（`PORTAL_SITE_URL_REQUIRED`）。
- 言語が複数ある（`PORTAL_SINGLE_LOCALE_REQUIRED`）。言語ごとに別のポータルパスを指定して個別にビルドしてください。
- `locale_routing.strategy` が `default_unprefixed` ではない（`PORTAL_UNPREFIXED_ROUTING_REQUIRED`）。言語接頭辞はポータルパスに含まれるため、サイト内のページでは接頭辞を使いません。

`portal` セクションがないサイトは通常どおりビルドされます。

## 生成物の違い

- 各ページの `canonical` には `site_url` とページのルートを組み合わせたポータル上の完全な URL が入ります。
- ヘッダーの先頭に `portal.home_url` へのリンクが付き、ヘッダーには `data-portal-shell="header"`、フッターには `data-portal-shell="footer"` が設定されます。ポータルはこの属性を使って共通のシェルに切り替えられることを確認します。
- `llms.txt` はビルドに残り、ポータル上の URL で各ページと `_docara/page-metadata.json` を参照します。`sitemap.xml` と `robots.txt` はポータルが作成するため、このビルドでは生成しません。
- コンテンツやアセットが出力のルートに `CNAME`、`.nojekyll`、`robots.txt`、`sitemap.xml`、`404.html` を公開しようとすると、ビルドは `PORTAL_FILE_COLLISION` で停止します。
- [404 ページ](/ja/build/hosting/#404-ページ)の `404.html` は生成されません。存在しない URL への応答はポータルが返します。ポータルビルドで `"not_found": {"enabled": true}` を指定すると `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` で停止します。`404.md` は通常の `404/` ページとして公開されます。
- 言語接頭辞付きサイト向けに書いたリンクは、接頭辞なしのページを参照します。たとえば `[スタート](/ja/start/quick-start/)` は `/ja/acme/docs/` 向けビルドで `/ja/acme/docs/start/quick-start/` になります。サイトルートからのリンク（`/start/`）も同様です。
- 検索インデックス、アセット、メディア、サンプルのフレームは出力内に配置され、`base_url` 配下の URL で参照できます。

通常のサイトと同じようにポータル向けビルドを実行し、結果を検証します。

```bash
php vendor/bin/docara build portal
php vendor/bin/docara verify-static build_portal
```

ポータル向けの `verify-static` は、`llms.txt` とポータル専用ファイルが
存在しないことを検証します。エラーには `reference: "@discovery-files"` が表示されます。

## リリースのパッケージ化

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

コマンドは `build_<environment>`（既定は `build_production`）と `docara.json` 内の `portal` セクションを読み込み、`--output`（既定は
`build_<environment>.portal/`):

| ファイル | 内容 |
| --- | --- |
| `<product>-<version>-portal.tar.gz` | ビルドしたサイト。`index.html` はアーカイブのルートにあります。 |
| `<product>-<version>-portal.tar.gz.sha256` | `sha256sum` 形式のアーカイブの SHA-256。 |
| `<product>-<version>-portal-receipt.json` | バージョン 1 の検証記録 `simai.io.portal-artifact`。 |

`<version>` には、先頭の `v` を除いた `--product-version` または `--release` の値が入ります。

```bash
php vendor/bin/docara portal-artifact portal \
  --release=v1.2.0 \
  --repository=acme/docs \
  --commit="$(git rev-parse HEAD)" \
  --output=portal-out
```

検証記録：

```json
{
    "schema": "simai.io.portal-artifact",
    "version": 1,
    "product": "acme-docs",
    "release": "v1.2.0",
    "repository": "acme/docs",
    "commit": "<40 hex>",
    "locale": "ja",
    "base_path": "/ja/acme/docs/",
    "archive": "acme-docs-1.2.0-portal.tar.gz",
    "sha256": "<64 hex>",
    "files": 1706,
    "framework_pair": "ui-<12 hex>",
    "docara_version": "3.6.0"
}
```

`files` はアーカイブ内のファイル数、`framework_pair` はページが読み込む SIMAI Framework の組み合わせ、
`docara_version` はビルドをパッケージ化した Docara のバージョンです。

書き込む前にビルドを検証し、次の条件にあたると
`PORTAL_PAGE_INVALID`、`PORTAL_FILE_COLLISION`、`PORTAL_INDEX_MISSING`、
または `PORTAL_BUILD_LINK` で停止します。

- ビルドにシンボリックリンクまたはポータル用ファイルが含まれる。
- ルートに `index.html` がない。
- ページにビルド言語の `<html lang>`、空でない `<title>`、説明、またはポータルトップへのリンクがない。
- ページの `canonical` が `site_url` の外にある。
- 複数のページが異なる Framework の組み合わせを読み込む。

フロントマターに `description` のないページでは、最初の段落を説明として使います。段落もない場合はフロントマターに `description` を追加してください。リダイレクトページは `canonical` が `base_url` 内の転送先を示すため、説明は不要です。

## アーカイブの再現性

同じビルドから同じバイト列を生成するため、アーカイブを次のように作成します。

- tar のエントリはパス順で、各ディレクトリがその中身より先に並びます。
- 全エントリの更新時刻は 0、所有者は `root`（0:0）、権限はファイルに `0644`、ディレクトリに `0755` を設定します。
- gzip のヘッダーは固定し、ファイル名なし、時刻 0、OS は未指定にします。

圧縮後のバイト列は zlib 実装に依存するため、同じプラットフォームで作成したアーカイブ同士を比較してください。正本となるアーカイブはプロジェクトの CI など決まった場所で一度生成します。ポータルは検証記録の SHA-256 でその内容を固定します。

Docara 自体のドキュメントは 3.5.0 から GitHub Pages のみで公開しています。Docara のリリースワークフローはポータル用アーカイブを生成・添付しません。プロジェクトでは引き続き `portal` セクションと `portal-artifact` コマンドを利用できます。

ダウンロード後の確認：

```bash
sha256sum -c acme-docs-1.2.0-portal.tar.gz.sha256
jq -r .sha256 acme-docs-1.2.0-portal-receipt.json
```

両方の値が一致することを確認します。
