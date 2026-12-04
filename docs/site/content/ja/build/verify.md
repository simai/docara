---
description: verify-static はビルド済みサイトの静的ファイルを読み取り、仕様に違反する箇所を報告します。プロジェクトの PHP の実行や出力の修正は行いません。
---

# ビルドの検証

`verify-static` はビルド済みのポータブル出力を検証します。
静的ファイルを読み取って仕様違反をエラーとして扱い、プロジェクトの PHP 設定の実行や出力の修正は行いません。

## ディレクトリを指定する場合

```bash
php vendor/bin/docara verify-static build_production
```

## 既定のディレクトリを使う場合

```bash
php vendor/bin/docara verify-static
```

引数を省略すると `build_production` を検証します。

## ビルドの検証記録

検証ツールは、出力ディレクトリと同じ階層にある
`build_production.docara/` からビルドの検証記録を読み取ります。Docara 3.0.0 でビルドした場合は
従来どおり出力内の `.docara/` を使用します。出力のみをホスティング環境にコピーした場合は、記録のディレクトリを明示してください。

```bash
php vendor/bin/docara verify-static /var/www/docs --receipts=build_production.docara
```

記録が外部にあるにもかかわらず検証対象に `.docara/` が見つかると、`@build-receipts-in-output` で検証に失敗します。ビルド用の管理ファイルを公開用ディレクトリに含めないでください。

## 検証する項目

- ビルド記録に含まれる `resolved-page-plans.json` マニフェスト
- 宣言されたページと実際の出力との対応
- ローカルのルート、リンク、フラグメント
- HTML ID の重複とフラグメントのエンコーディング
- 公開されたコンテンツのアセット
- 検索インデックスとバージョンを固定した検索ランタイム
- リダイレクトの記録、静的なリダイレクトページ、転送先
- 実際に適用されるコンポーネントカタログと、各コンポーネントページの元になる Markdown ファイル
- SIMAI Framework のアセットが正しく展開されていることと、共通の `docara-shell.<sha256>.css` ファイル。各ファイルのバイト列が元の CSS と一致し、各ページは記録どおりの順序で読み込み、そのページに必要な CSS の集合とカスケードの順序が保たれていること
- マニフェストの対象に余分なファイルや欠落がないこと

終了コードが成功なら、検証したディレクトリ内で整合性が取れています。本番環境へのデプロイや一般公開には別途承認が必要です。

## ビルドから確認までの流れ

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`http://127.0.0.1:8000` を開き、トップページと子ページ、検索、フラグメント付きのリンクを確認します。確認したら `Ctrl+C` を押します。

`--no-build` を付けると、プレビューには検証に合格したばかりのディレクトリがそのまま表示されます。
`file://` は使用しないでください。

## 検証に失敗した場合

1. そのディレクトリの公開を止めます。
2. 出力で最初の診断マーカーまたはファイルを探します。
3. 元の Markdown や JSON、またはランタイムが管理する入力を修正します。
4. `build_production` を手作業で修正しないでください。
5. 同じ順序でビルドと検証をやり直します。

リンクとフラグメントでよく表示されるマーカー：

- `@missing-fragment`;
- `@duplicate-html-id`;
- `@unsafe-fragment-encoding`.

各マーカーの原因と対処法は[ビルドの検証](/ja/reference/errors/verify-static/)、ビルドのエラーコードは[エラーコード一覧](/ja/reference/errors/)を参照してください。原因がわからない場合は、コマンド、終了コード、出力全文、正確なソースリビジョン、検証したディレクトリのパスを記録してください。

## ページの転送サイズ

`verify-static` はページサイズを制限しません。大きすぎる画像や
不要なフォントの公開を防ぐには、ビルドしたディレクトリで別の検査を実行します。

```bash
php vendor/simai/docara/scripts/verify-page-weight.php build_production --config=page-weight.json
```

スクリプトはページごとに、HTML と、そのページが読み込むファイルのサイズを合計します。`@import` を含むスタイルシート、スクリプト、プリロード、ファビコン、画像（`srcset` からは最大の候補）、CSS のフォントと背景が対象です。
`@font-face` のフォントとルール内の `url()` は、セレクターの全クラスがページに存在する場合にのみ計上します。
`unicode-range` 付きのフォントは、ページにその範囲の文字がある場合に計上します。同じファミリーのウェイトは通常（400）に最も近いものだけを計上します。その他のウェイトをブラウザーが読み込むのは、その文字やアイコンを使うときだけです。同じファイルを 1 ページで複数回計上することはありません。スクリプトが実行時に追加で読み込むファイルは静的解析の対象外です。このドキュメントサイトではその分が 1 ページあたり約 0.8 MB あります。

次の場合に検査が失敗します。

- ページのサイズが `max_page_bytes`（既定は 3 MB）を超える場合
- 画像のサイズが `max_image_bytes`（既定は 1 MB）を超える場合
- バリアントアイコンもシェル用サブセットにないアイコンも使わないページが Material Symbols の全フォントを読み込む場合
- `width` または `height` 属性を持つ `<img>` のラスター画像が指定サイズの `image_oversize_ratio` 倍（既定は 2.5 倍）を超える場合

予算を JSON ファイルに指定します。個別ページ用には `pages` を使います。

```json
{
  "max_page_bytes": 4500000,
  "max_image_bytes": 1300000,
  "pages": {
    "/ja/components/code-and-data/diagram/": {"max_page_bytes": 6900000, "reason": "Mermaid"}
  }
}
```

コマンドラインオプション `--max-page-bytes`、`--max-image-bytes`、
`--image-oversize-ratio`、`--base-url` はファイルの設定に優先します。`--json` で
機械可読のレポートを出力します。リダイレクトページは検査対象外です。

## 再現性の検証

リリース候補では、変更されない同じソースツリーから空のディレクトリ 2 つに別々にビルドし、正規化したツリーのダイジェストを比較します。変更可能な作業ツリーや、以前のビルドで残った Git の管理対象外の `build_*` は厳密な検証の根拠になりません。

[出力の再現性が必要な理由](/ja/build/php-only/#再現性)。
