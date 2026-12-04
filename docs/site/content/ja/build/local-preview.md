---
description: "serve コマンドによるローカルプレビュー。手元のコンピューターでビルドしてサイトを開く方法と、ブラウザーでの確認項目を紹介します。"
---

# ローカルプレビュー

`serve` コマンドは指定環境のサイトをビルドし、PHP の組み込みサーバーを起動します。

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

ビルド済みの出力を使う場合は `--no-build` を追加します。

```bash
php vendor/bin/docara serve local --host=localhost --port=8000 --no-build
```

ServBay などのローカル Web サーバーを使う場合は、ドキュメントルートを `build_local` または `build_production` に設定します。Markdown や JSON のソースは配信しないでください。

起動後にトップページ、子ルート、ライトテーマとダークテーマ、開発者ツールのネットワークとコンソールを確認します。

H2 や H3 が複数あるページでは、次の点も確認します。

- デスクトップでは目次が右側に固定され、パンくずリストと「前へ／次へ」が想定したページにリンクする。
- 幅 1152 px 以下では、記事の上にある標準の details 要素で目次を開ける。
- 幅 704 px 以下では、「前へ／次へ」が縦に並び、水平スクロールが発生しない。
- Tab でフォーカスが明確に表示され、Enter でリンクが開き、`#fragment` への移動で目的の見出しが画面内に入る。
- 3 種類のナビゲーションすべてで、ライトテーマでもダークテーマでも十分なコントラストが保たれる。

## 関連項目

- [ビルドの検証](/ja/build/verify/)
- [サイトのビルド](/ja/build/php-only/)
- [serve コマンド](/ja/reference/cli/)
