# プロジェクトファイル

新しいプロジェクトにはルートの JSON ファイル 3 つ、ページの本文を置くディレクトリ、Docara が管理するファイルを記録する管理ファイルがあります。

## プロジェクトのツリー

```text
docara.json
redirects.json
simai-framework.lock.json
assets/
  logo.svg
  logo-dark.svg
  favicon.svg
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
content/
  ja/
    lang.json
    section.json
    index.md
    guides.md
    guides/
      section.json
      install.md
      install.page.json  # このページ専用の構成（任意）
translations.lock.json  # レビュー済みの翻訳状態（任意）
.docara/
  engine/
    ownership.json
```

## サイト、セクション、ページの設定

`docara.json` は共通設定と `redirects_file` を指定します。
`redirects.json` は旧アドレスと、その移動先のページを
記録します。旧アドレスを維持しない場合は、フィールドもファイルも省略できます。各 `section.json` は自身のディレクトリとその配下に適用されます。独自の設定が不要な階層には作成しなくて構いません。

ページファイル `<page>.page.json` は、そのページの設定だけを上書きします。これも任意です。`install.md` は `install.page.json` がなくてもサイトと親セクションの設定を継承してビルドできます。JSON が必要なのは、そのページのスラッグ、外観、ナビゲーション、レイアウトなどを変える場合です。`title`、`description`、`tags`、`draft`、`translation_key` は Markdown のフロントマターに書きます。

セクションにはフラットな構成を推奨します。`content/ja/guides.md` が
`/ja/guides/` のアドレスを持ち、隣の `content/ja/guides/` ディレクトリに子ページと
`section.json` を置きます。`content/ja/guides/index.md` の形式も使えますが、両方を同時に作ると次のエラーでビルドが停止します。
`PAGE_SOURCE_ROUTE_AMBIGUOUS`.

すべての階層でファイル名は `section.json` です。先頭にアンダースコアは付けません。古いプロジェクトに `_section.json` が残っている場合は改名してください。設定を黙って読み飛ばさないよう、ビルドは `SECTION_DESCRIPTOR_LEGACY_NAME` で停止します。

## Docara が生成するもの

`build_local` と `build_production` はビルドの成果物です。
その中にある管理用の `_docara` ディレクトリもビルドが生成します。

`.docara/engine` には Docara パッケージが管理するファイルと、その一覧 `ownership.json` があります。更新時には近くにプランとロールバック用の検証済みパッケージを一時保存します。これらは手動で編集しません。

## プロジェクト側のファイル

`content`、`assets`、ルートの JSON、自分で用意した `composer.lock` はプロジェクトに属するため、
Docara の更新で変更されません。

- `examples/` はインタラクティブな例のソースです。1 つの例を複数のページや言語で共有できます。
- `translations.lock.json` を変更するのは保護された `translations accept` コマンドだけです。状態確認やビルドでは上書きされません。
- ルートの `assets/` はロゴやサイトアイコンに便利です。記事の画像は Markdown の隣にも置けます。ブランド用ファイルのパスは `docara.json` で指定し、以前のビルドを消去する前に検証されます。

次は[サイト、セクション、ページの設定と継承](/ja/settings/levels-and-inheritance/)を参照してください。
