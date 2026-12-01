---
description: 各変更時に Docara サイトをビルドして検証する方法。各種 CI で使えるコマンドと、GitHub Actions で GitHub Pages に公開するワークフローを紹介します。
tags: [ci, github-actions, github-pages, 自動ビルド, 検証]
---

# CI でのビルド

変更のたびにクリーンな状態からビルドし、検証後に公開すれば、サイトに反映する前にエラーを見つけられます。Docara はエラー時に 0 以外の終了コードを返すため、CI は検証を失敗として扱います。

## ビルドサーバーの要件

- PHP 8.2 以上と拡張機能 `ctype`、`dom`、`intl`、`json`、`libxml`、`mbstring`
- Composer;
- Node.js 20 以降。

生成物は静的ファイルなので、ホスティング環境に PHP や Node.js は不要です。

## どの CI でも使えるコマンド

GitHub Actions、GitLab CI、Jenkins、自社サーバーのスクリプトなどで同じ手順を使えます。実行場所は
`docara.json` と `composer.json` のあるプロジェクトルートです。

```bash
composer install --no-interaction --prefer-dist
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/simai/docara/scripts/verify-page-weight.php build_production
```

| ステップ | 確認内容 |
| --- | --- |
| `composer install` | `composer.lock` に記録したバージョンの Docara をインストールします。 |
| `build production` | サイトをビルドします。ページや設定にエラーがあれば停止します。 |
| `verify-static` | 出力ディレクトリのリンク、ファイル、検索、管理データを検証します。 |
| `qa report --min-score=80` | ドキュメントの品質スコアが 100 点中 80 点を下回ると検証を停止します。 |
| `verify-page-weight.php` | ページまたは画像のサイズが上限を超えると検証を停止します。 |

最後の 2 ステップは任意です。品質スコアのしきい値は
`docara.authoring.json` の `quality.min_score` に設定できます。詳しくは
[ドキュメントの品質](/ja/authoring/documentation-quality/)を参照してください。転送サイズの上限は `--config=page-weight.json` で設定します。[ページの転送サイズ](/ja/build/verify/#ページの転送サイズ)を参照してください。

すべてのステップが成功してから、`build_production` ディレクトリだけを公開します。

## GitHub Actions と GitHub Pages

このワークフローは `main` ブランチが変更されるたびにサイトをビルドし、GitHub Pages に公開します。Docara のドキュメントサイトも同じ流れでビルドしています。

初回実行の前に **Settings → Pages → Source: GitHub Actions** で公開を有効にし、次のファイルを `.github/workflows/docs.yml` として保存します。

```yaml {title=".github/workflows/docs.yml"}
name: Documentation

on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: pages
  cancel-in-progress: false

jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@11d5960a326750d5838078e36cf38b85af677262
      - id: pages
        uses: actions/configure-pages@45bfe0192ca1faeb007ade9deae92b16b8254a0d # v6.0.0
      - uses: shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240
        with:
          php-version: "8.3"
          coverage: none
          tools: composer
      - run: composer install --no-interaction --prefer-dist
      - uses: actions/setup-node@49933ea5288caeca8642d1e84afbd3f7d6820020 # v4.4.0
        with:
          node-version: "24"
      - name: Set the site address
        env:
          BASE_PATH: ${{ steps.pages.outputs.base_path }}
          SITE_URL: ${{ steps.pages.outputs.base_url }}
        run: |
          jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
            '.base_url = $base | .site_url = $site' docara.json > docara.json.ci
          mv docara.json.ci docara.json
      - run: php vendor/bin/docara build production
      - run: php vendor/bin/docara verify-static build_production
      - uses: actions/upload-pages-artifact@fc324d3547104276b827a68afc52ff2a11cc49c9 # v5.0.0
        with:
          path: build_production

  deploy:
    if: github.event_name != 'pull_request'
    needs: build
    runs-on: ubuntu-latest
    permissions:
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    steps:
      - id: deployment
        uses: actions/deploy-pages@368f82528645a54fb793d4d04e342629a3f51346 # v5.0.1
```

設定のポイント：

- **サイトのアドレス。** GitHub Pages のプロジェクトサイトは `https://<owner>.github.io/<repository>/` のようにサブディレクトリで公開されます。「Set the site address」ステップは GitHub からアドレスを取得して `base_url` と `site_url` に設定します。ローカル作業用に、リポジトリの `docara.json` は `"base_url": "/"` のままです。独自ドメインの場合、GitHub が空のパスを返すため、サイトはルートに配置されます。詳しくは[サイトのアドレス](/ja/settings/site-address/)を参照してください。
- **プルリクエストの検証。** `pull_request` の場合はビルドと検証だけを行います。`deploy` の条件 `if` によって公開を制限しています。
- **アクションのバージョン固定。** 指定には移動可能なタグではなく、正確なコミットを使います。新バージョンが公開されてもワークフローは自動で変わりません。更新は意図的に行ってください。

## 検証が停止したとき

Docara は角括弧付きのエラーコードを出力します。[エラーコード一覧](/ja/reference/errors/)で原因と対処法を調べられます。ローカルで再現するには、`composer install` から始めて同じコマンドを実行します。

CI でよくある原因：

| 症状 | 原因と対処法 |
| --- | --- |
| ローカルでは成功するが CI のビルドが停止する | Docara のバージョンが異なっています。**対処：** `composer.lock` をリポジトリに保存し、`composer update` ではなく `composer install` を実行します。 |
| 検証に成功したのに、公開サイトのスタイルが読み込まれずリンク先も違う | `base_url` と実際のサイトアドレスが一致していません。`verify-static` はビルド自身の `base_url` を基準に検証します。**対処：** サイトアドレスを設定するステップを確認します。 |
| `QUALITY_SCORE_BELOW_MINIMUM` | 品質スコアがしきい値を下回っています。**対処：** `qa report` をローカルで実行し、優先度の高い修正一覧に表示されたページを直します。 |

## 関連項目

- [ビルドの検証](/ja/build/verify/)
- [ホスティングへの配置](/ja/build/hosting/)
- [公開とロールバック](/ja/build/publish/)
- [サイトのアドレス](/ja/settings/site-address/)
