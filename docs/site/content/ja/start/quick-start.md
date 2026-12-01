---
tags: [インストール, setup, install, はじめに]
---

# クイックスタート

空のディレクトリから始め、HTTP で最初のページを開くまでを説明します。ビルドには PHP 8.2 以上と拡張機能 `ctype`、`dom`、`intl`、`json`、
`libxml`、`mbstring`、Composer、Node.js 20 以上が必要です。完成したサイトは静的なので、
これらのツールはビルド用のコンピューターまたはサーバーにだけ必要です。

## 1. プロジェクトを作成する

サイトを作るディレクトリに安定版の Docara パッケージをインストールします。Composer は Packagist から取得します。

```bash
mkdir /path/to/my-docara
cd /path/to/my-docara
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

Composer はインストールしたバージョンを `composer.lock` に固定し、
`vendor/bin/docara` は常にこのプロジェクトのものを参照します。`init` は
空のディレクトリか、検証可能な
`composer.json`、`composer.lock`、および `simai/docara` の入った `vendor/` だけがあるディレクトリで実行できます。管理用の
`.git/`、`.gitignore`、`.gitattributes`、`.DS_Store` やプロジェクトの `AGENTS.md` があっても
問題ありません。`init` はそれらを変更しません。

パスは絶対パスか現在のディレクトリからの相対パスを指定します。省略すると `init` は現在のディレクトリを使います。他のテンプレートは[テンプレートと実行環境](/ja/start/templates/)を参照してください。

## 2. 本番用のディレクトリをビルドする

```bash
php vendor/bin/docara build production
```

結果は `build_production` に出力されます。

## 3. 静的サイトを検証する

```bash
php vendor/bin/docara verify-static build_production
```

コマンドが成功してから次に進みます。検証ではページ、ローカルリンクとフラグメント、アセット、検索、解決済みプラン、コンポーネントカタログ、Framework の投影結果を確認します。

## 4. HTTP でサイトを開く

```bash
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

次の行が表示されたら、

```text
Server started on http://127.0.0.1:8000
```

ブラウザーで `http://127.0.0.1:8000` を開きます。Docara の開始ページ、リンク、スタイルが正しく表示されれば成功です。サーバーは現在のターミナルを使用します。確認後は `Ctrl+C` を押してください。

`build_production/index.html` を `file://` で直接開くと、読みやすい URL、`base_url`、検索、アセットの読み込みを確認できません。HTTP を使ってください。

## ページを編集する

1. `content/en/index.md`（ロシア語テンプレートでは `content/ru/index.md`）を開きます。
2. 見出しまたは本文を変更します。
3. サイト全体を一度ビルドした後、`php vendor/bin/docara build production --page=/` を実行します。
4. `verify-static` をもう一度実行します。
5. HTTP プレビューを再起動します。または `serve production` を `--no-build` なしで実行し、先にサイトをビルドし直します。

通常の Markdown ページには JSON ファイルは不要です。サイト全体は `docara.json` で設定します。`section.json` はディレクトリに継承させる設定がある場合、隣の `<page>.page.json` は特定のページだけを設定する場合に追加します。テンプレートには使用例として用意されていますが、Markdown ごとに作る必要はありません。

`--page` を使えるのは、既存のページを所有する Markdown の編集に限られます。
`.md` の追加、改名、削除、ルーティング、メニュー、共通設定、Framework のロックファイルを変更した場合は、全体を次のコマンドでビルドします。
`php vendor/bin/docara build production`.

テンプレートは `default_locale`、明示的な `locales` レジストリ、言語接頭辞なしの `locale_routing`、宣言的な `redirects_file` を設定します。2 言語目の追加は[多言語サイト](/ja/authoring/multilingual-site/)を参照してください。異なるドキュメントバージョンは 1 つのビルドに混在させず、サイトのバリアントと出力先を分けます。

## Git に含めるファイル

`init` が作成したファイルは `.docara/engine/` も含めてリポジトリに保存します。`docara update` と `docara upgrade` はこれらを使ってプロジェクトを検証します。依存パッケージとビルド成果物は保存しません。たとえば次の `.gitignore` が使えます。

```text
/vendor/
/build_*
/.docara-preview/
/.docara-qa/
/.docara/upgrades/
```

生成サイトの隣にある `build_production.docara/` は、
`verify-static` 用のビルドレポートを格納します。`/build_*` はこのディレクトリと次のロックファイルを除外します。
`build_*.docara-lock`.

## 次に読むもの

- [テンプレートと実行環境](/ja/start/templates/)で `init` が生成するファイルとインストールの確認方法を見る
- [プロジェクトファイル](/ja/start/project-files/)
- [コンポーネントの仕組み](/ja/start/component-model/)
- [チュートリアル：初めてのランディングページ](/ja/start/first-landing/)
- [ページの執筆](/ja/authoring/)
- [サイト設定](/ja/settings/)
- [ビルドの検証](/ja/build/verify/)
- [公開とロールバック](/ja/build/publish/)
- [ホスティングへの配置](/ja/build/hosting/)
- [CI でのビルド](/ja/build/ci/)
