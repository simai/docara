---
description: "Docara の変更をレビューに出す前に実行するテストと、ビルドしたドキュメントで確認する項目を説明します。"
---

# テスト

変更箇所に直接関係するテストから始め、最後に全体を検証します。

## サイトのビルド

次のテストは、Markdown の解析、メニュー、目次、コンポーネントカタログ、サイトのビルドを検証します。

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableConfigurationTest.php \
  tests/Unit/PortableDocumentOutlineBuilderTest.php \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/PortableNavigationBuilderTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/Unit/FrameworkComponentRuntimeTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/DocumentationContractTest.php \
  tests/Unit/DocumentationExamplesTest.php \
  tests/PortableSiteBuilderTest.php \
  tests/PortableInitCommandTest.php \
  tests/PortableDocumentationSiteTest.php
```

## リポジトリ全体の検証

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
composer validate --strict --no-check-publish
git diff --check
```

自動生成されるリファレンスが最新かどうかは、それぞれの生成スクリプトに `--check` を指定して確認します。

```bash
php scripts/capture-component-source-metadata.php --check
php scripts/capture-component-parameters.php --check
php scripts/capture-lang-reference.php --check
php scripts/capture-diagnostic-code-coverage.php --check
php scripts/capture-icon-names.php --check
```

JSON を解析できること、新規プロジェクトを作成してビルドできること、2 回のビルド結果が一致することも確認します。ソースと生成したページの両方でリンクを検証し、`main` や `latest` のように参照先が変わるバージョン指定がないかを調べます。ドキュメントとランディングページはブラウザーで開き、広い画面と狭い画面で、ライトテーマとダークテーマの両方を確認してください。

時間がかかるテストは、スイートをひとつずつ実行します。一部の古いテストが同じ一時ディレクトリを使うためです。

## ドキュメントの検証

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../scripts/verify-page-weight.php build_production --config=page-weight.json
php ../../docara serve production --host=localhost --port=8000 --no-build
```

ビルドしたドキュメントは、次の条件を満たす必要があります。

- 著者が作成した各ページに H1 見出しがひとつだけある。
- 各公開 URL に Markdown ファイルがひとつだけ対応し、元になるファイルのないページが存在しない。
- サイト内のすべてのリンクが有効である。
- ビルド記録のすべての項目に `main_source=pagebuilder_document_ir` があり、全体ビルドと単一ページのビルドで同じ HTML が得られる。

機械可読なコンポーネントカタログはビルドの生成物です。カタログから公開ページが追加されることはありません。

### ページの転送サイズと読み込み

`build_production.docara/performance.json` には、初期表示で読み込むスタイル、フォント、スクリプト、リクエスト数、転送サイズ、容量の大きい共有ファイルがページごとに記録されます。`verify-static` はこれらを再計算し、サイズやハッシュが実際のファイルと一致しない場合はエラーを返します。サイズの上限は `verify-page-weight.php` で検証します。設定方法は[ページの転送サイズ](/ja/build/verify/#ページの転送サイズ)を参照してください。リファレンス、ランディングページ、小規模なサイトでは必要な容量が異なるため、実測値を基にプロジェクトに適した上限を選びます。

### ページ内の移動と読みやすさ

異常系のテストには、見出しの深さが 1 または 7 の場合、HTML の `id` が重複する場合、存在しないアンカーへのリンク、URL のエンコードが不正な場合を含めます。ブラウザーでは、広い画面で目次が右側に表示されること、タブレットやスマートフォンで目次を展開できること、通常のリンクが機能すること、キーボードフォーカスの枠が見えることを確認します。「前へ」と「次へ」のボタンは、横スクロールせずに操作できる必要があります。

## 関連項目

- [開発を始める](/ja/development/getting-started/)
- [アーキテクチャ](/ja/development/architecture/)
- [ビルドの検証](/ja/build/verify/)
