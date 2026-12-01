---
description: "Docara エンジンを開発するための環境を整え、変更に応じたテストを実行し、ドキュメントをビルドする手順です。"
---

# 開発を始める

この手順は Docara エンジン自体を変更するメンテナー向けです。ドキュメントサイトを作成する場合は[クイックスタート](/ja/start/quick-start/)を参照してください。

## 作業環境を準備する

1. リポジトリを取得し、そのルートディレクトリに移動します。
2. PHP 8.2 以降を使用していることを確認します。
3. ロックファイルで指定されたバージョンの依存パッケージをインストールします。

```bash
composer install
composer validate --strict --no-check-publish
```

ビルドの検証には Node.js 20 以降が必要です。作業コピーにはバージョンを固定した SIMAI Framework が含まれているため、Framework を別途用意する必要はありません。Node.js が `PATH` に含まれていない場合は `DOCARA_NODE_BINARY` を設定します。同じ Recipe 仕様を実装した別の配布物を使う場合は、任意の環境変数 `DOCARA_SIMAI_UI_ROOT` でその場所を指定できます。サイトの npm 依存パッケージを別途インストールする必要はありません。

## 変更に関連するテストを実行する

変更する仕様を検証するテストを選びます。たとえば、ポータブル Markdown、コンポーネント、静的出力のテストを実行するには、次のコマンドを使います。

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/PortableSiteBuilderTest.php
```

関連するテストが通ったら、次のコマンドを順番に実行して全体を検証します。

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
git diff --check
```

## ドキュメントをビルドする

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../docara serve production --host=localhost --port=8000 --no-build
```

ブラウザーで HTTP 経由でサイトを開き、変更した操作をキーボードで試します。画面幅 1440、768、390 px で、ライトテーマとダークテーマの両方を確認してください。`Ctrl+C` でプレビューを終了します。

## 変更をレビューに出す

- 修正、リリース、公開、Framework 側の変更は個別に扱います。
- ライフサイクルの段階を進める前に、正常系と異常系のテストを追加します。
- 生成された HTML に合わせるために、正本となる JSON を変更しないでください。
- クリーンな状態から 2 回ビルドし、結果が一致することを確認します。
- レビュー時には正確なコミット SHA と、変更・検証した範囲を明記します。

テストの成功だけでは、本番利用、一般公開、またはすべてのコンポーネントの準備が整ったかどうかは判断できません。
