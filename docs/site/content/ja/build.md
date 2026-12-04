# ビルドと公開

ビルドには PHP と Node.js 20 以降が必要です。Vite や npm パッケージなどのフロントエンド用ビルドツールは不要です。ビルドコマンドは Markdown と JSON を読み込み、Framework のロック情報を検証して静的サイトのディレクトリを生成します。Node.js は SIMAI Framework のページ構成コードを実行します。

## 安全に公開する手順

:::steps
1. `production` の出力をビルドします。
2. `verify-static` コマンドで出力を検証します。
3. `serve --no-build` を使い、同じ出力を HTTP 経由で開きます。
4. 公開前に、検証済みのディレクトリをステージング環境に転送します。
5. ダイジェストを照合し、スモークテストを実行してからトラフィックを切り替えます。
6. エラーが起きたら、保存しておいた直前のディレクトリに戻します。

:::

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

プレビューは `Ctrl+C` を押すまでターミナルを占有します。`file://` は使用しないでください。

## ガイド

- [サイトのビルド](/ja/build/php-only/) — コマンド、出力ディレクトリ、再現性
- [ローカルプレビュー](/ja/build/local-preview/)
- [ビルドの検証](/ja/build/verify/)
- [CI でのビルド](/ja/build/ci/) — 各種 CI 用のコマンドと GitHub Actions から GitHub Pages に公開するワークフロー
- [ホスティングへの配置](/ja/build/hosting/)
- [公開とロールバック](/ja/build/publish/)
- [ポータル向けのビルド](/ja/build/portal/)
- [Docara の更新](/ja/build/update/) — 2.x から 3.0 への移行を含む

ローカルでの検証に成功しても、一般公開や本番環境へのデプロイには別途承認が必要です。
