---
description: "静的サイトのビルド手順、出力ディレクトリの内容、スタイルとスクリプトの組み込み、ページの後処理、再現性を解説します。"
tags: [ビルド, build, 静的サイト, 再現性, キャッシュ]
---

# サイトのビルド

ビルドには PHP 8.2 以降、Composer、Node.js 20 以降が必要です。PHP が Markdown と設定を読み込み、Node.js が Composition Recipe ランタイムを実行し、Docara が完成した HTML ページを書き出します。固定バージョンの SIMAI Framework は Docara パッケージに同梱されているため、別途用意する必要はありません。

```bash
php vendor/bin/docara build local
php vendor/bin/docara build production
```

`node` が `PATH` にない場合は、
`DOCARA_NODE_BINARY=/path/to/node` を指定します。サイトに npm 依存パッケージをインストールする必要はありません。

最初の引数は環境名です。既定値は `local` で、出力先はサイトルート直下の `build_<environment>` です。

ビルダーが消去できるのは、安全なディレクトリ `build` または
`build_*` だけです。シンボリックリンク、ルート外への参照、入力ファイルとの
重複があると、既存の結果を削除する前に停止します。

公開時に PHP、Composer、Node.js は不要です。Web サーバーが HTML、CSS、JavaScript を配信します。通常のサイトはプロジェクト独自の PHP コードを必要としません。

## 生成したページの後処理

`page_transforms` は、Docara が計測する前にビルド済みサイトを受け取るコマンドです。
たとえばビルド時のシンタックスハイライトに使えます。各コマンドはプロジェクトルートで実行され、最後の引数でサイトのディレクトリを受け取り、生成済みページを直接書き換えます。

```json
{
  "page_transforms": [
    {"command": ["node", "scripts/highlight-code.mjs"]}
  ]
}
```

ページの書き込み後、パフォーマンスレポートとビルド検証記録の生成前に、指定した順序でコマンドが実行されます。このため `verify-static` は公開される状態のページを検証します。終了コードが 0 以外の場合は `PORTABLE_PAGE_TRANSFORM_FAILED` でビルドが停止します。ビルド終了後に手作業で変更したページは検証に失敗します。

## 出力ディレクトリの内容

出力には各ページの HTML、コンテンツのアセット、Framework が使うアセットが含まれます。隣のディレクトリには、ビルド方法を記録した検証ファイルが置かれます。これらは公開しません。

```text
build_production/                  すべて公開
  index.html
  404.html                         存在しない URL 用のページ
  section/page/index.html
  _docara/search-index.json
  _docara/search.js
  _docara/docara-shell.<sha256>.css   初回表示用の共通スタイル（1 ページあたり複数）
  _docara/framework/
  _docara/vendor/simai-framework/runtime/<revision>/
  old/route/index.html
build_production.docara/           公開対象外のビルド検証記録
  resolved-page-plans.json
  redirects.json
  locale-routes.json
  performance.json
  examples.json
  …
```

`build_production/` は管理ファイルを含まないため、そのままホスティング環境にコピーできます。`build_production.docara/` の検証記録は
`verify-static`、単一ページの再ビルド `build --page`、`preview`、`inspect` が使用します。
Docara 3.0.0 のビルドでは記録を出力内の `.docara/` に格納していました。従来のディレクトリも検証できますが、新しくビルドすると記録は出力の外に置かれます。

`_docara/vendor/` にはビルド済みページが使うものだけが含まれます。Mermaid は図がある場合、KaTeX とそのフォントは数式がある場合に公開します。Rounded と Sharp のアイコンはマークアップ、サンプルスクリプト、独自のスタイルがそのファミリーを要求する場合に、Framework の完全な `utility.full.css` はページが参照する場合に公開します。各ライブラリのライセンスも同梱されます。アイコンのサブセット、Outlined カタログ、完全な Outlined フォントは常に公開します。Smart コンポーネントがブラウザー内でサブセット外のアイコンを選択できるためです。`verify-static` はページごとに必要なファイルを再計算し、不足やパッケージ内のファイルとの相違があれば `@vendor-asset-selection` を報告します。

`_docara/vendor/docara/icon-catalog/` のアイコンカタログには、Material Symbols の各ファミリー（`outlined`、`rounded`、
`sharp`）、ウェイト（`light`、`regular`、`medium`）、塗りつぶしの有無を組み合わせた静的コピーがあります。各コピーは
約 0.3 MB で、ブラウザーはページのアイコンに必要なものだけ取得します。通常のページには Outlined のサブセットを使います。Rounded、Sharp、別ウェイト、塗りつぶしを使うページは、3.5～5.3 MB の完全版の代わりに、組み合わせごとのコピーを取得します。完全版を読み込むのは、異なるウェイト（例：`bold`）、`grade`、またはオプティカルサイズを指定した場合だけです。

HTML は通常の静的 Web サーバーで配信できます。`base_url` を公開先の接頭辞に合わせます。ドメイン直下なら `/`、サブディレクトリなら `/project/docs/` などの安全なパスを指定します。

少なくとも 1 ページで `search.enabled: true` が有効な場合だけ検索用ファイルが生成されます。インデックスは出力先を消去する前に作成し、JSON Schema で検証します。公開ページの URL、ロケール、見出し、説明、ナビゲーション上のパス、画面上の本文だけが含まれます。ブラウザーは必要になった時点で読み込みます。インデックスと検索ランタイムにはそれぞれ独立した SHA-256 のクエリリビジョンを使います。

アーティファクト検証では、`base_url` を
`resolved-page-plans.json` から読み取ります。一致するデプロイ接頭辞を取り除いてから、
ビルドディレクトリ内のファイルを探します。似ているだけのパスや、無関係な絶対パスは拒否されます。

検証には正確なスキーマのマニフェストと空でないページ一覧が必要です。マニフェストの `output` とリダイレクトの記録は、出力にあるすべての HTML ファイルと一致しなければなりません。欠落、重複、余分なファイル、シンボリックリンク、ハードリンクは許可されません。相対的な `href` と `src` の引用符付き属性値を検証ツールとブラウザーが同じように解決するよう、HTML 要素 `<base>` は禁止されています。

`404.html` はサイトのシェルを使った「ページが見つかりません」画面です。
`resolved-page-plans.json` には `"not_found": true` 付きで登録され、すべての URL は
サイトルート相対です。検索インデックス、`sitemap.xml`、`llms.txt`、
`_docara/page-metadata.json` には含まれません。設定とサーバーへの組み込みについては、
[ホスティングへの配置](/ja/build/hosting/#404-ページ)を参照してください。

`redirects_file` が空でない場合、`redirects.json` はソースの SHA-256、ロケール、ドキュメントのバージョン、`base_url`、各リダイレクトの元 URL と転送先 URL および出力先を記録します。リダイレクト HTML には同じサイト内の転送先を指す canonical、`noindex`、meta refresh、可視リンクが含まれます。

`#fragment` 付きのローカルリンクは、Unicode とパーセントエンコードの両方で、実際の HTML の `id` に照らして検証されます。主な診断マーカー：

| マーカー | 原因 |
| --- | --- |
| `@duplicate-html-id` | 1 ページ内で同じ `id` が複数回出現しています。 |
| `@missing-fragment` | ローカルリンクのアンカーが見つかりません。 |
| `@unsafe-fragment-encoding` | フラグメントのパーセントエンコードが不正か、有効な UTF-8 ではありません。 |

これらのマーカーがあると、アーティファクトの検証は失敗します。

現在のロックファイルは、Docara が必要とする SIMAI Framework のファイルをローカルに公開します。Core、使用するユーティリティ、Docara に必要な webpack と言語チャンク、Inter、Material Symbols、採用済みの Smart アセットが対象です。実行時に CDN から取得する必要はありません。

初回表示前に SIMAI Framework 共通の本番用 Asset Planner が、動的 Loader と同じ `distr/rule/rule.json` 規則で最終 HTML を解析します。依存関係を展開し、ページで必要な CSS と Docara のレイアウト用スタイルをカスケード順に追加します。

これらの CSS は、内容で名前が決まる複数の共通ファイル `docara-shell.<sha256>.css` として公開されます。全ページの生成後、サイト全体の共通部分、よく使うコンポーネントの組み合わせ、その他の小さな組み合わせに分けて CSS をまとめます。各ページが読み込むのは必要な CSS だけで、平均約 50 ファイルから 4～6 ファイルになり、ブラウザーはページ間でキャッシュを再利用できます。配信ファイルの総容量は、サイト内の重複しない元の CSS の合計の 2 倍以内です。

各ページのカスケードは維持されます。生成ファイルは元の CSS のバイト列を順に連結したものです。順序を入れ替えられるのは、宣言に影響しない場合だけです。つまり、同じカスケードレイヤーに共通プロパティがなく（短縮形、論理／物理プロパティ、ベンダープレフィックス付きの別名は同じものとして扱います）、同名の `@keyframes`、
`@property`、`@font-face` などもない場合です。レイヤー順は先に読み込む Framework の `core.css`
が決めます。解析できない記述は元の位置に残します。必要な JavaScript モジュールを依存順に Core より先に読み込み、
`window.SF_PRELOADED` には実際に公開するリソースだけを列挙します。
このため Loader は最初の表示後に同じリソースを再取得せず、後から追加されたコンテンツだけを処理します。

Docara は Framework コンポーネント一覧を独自に管理せず、共通のビルド時機構を最初に利用する製品です。本番用の事前計画を使わないプロジェクトでは、従来の動的な `sfPath`、
`sfSmartPath`、`core.css`、`core.js` の流れを引き続き利用できます。最終 HTML に現れず
自動検出できない初回表示用リソースは、任意の次の設定で明示できます。
`data-sf-require`.

同じ先行読み込みリソースには、使用する Inter と Material Symbols のサブセットも含みます。通常のコードフェンスにも、最終的なコピー用ツールバーと同じ寸法の言語ヘッダーをサーバー側で付けます。ページ本文はすぐに表示され、コンポーネントが後から登録されてもシェルとコードブロックの寸法は変わりません。

Inter の読み込み中は、Framework がローカルのメトリック互換フォントを使います。テキストや操作要素の寸法を保つため、フォントの切り替えでヘッダー、メニュー、カラムを再配置する必要がありません。ヘッダーの高さ固定、ページの非表示、専用のキャッシュも不要です。

`resolved-page-plans.json` には、HTML 出力ごとの
Framework アセットの検証記録が含まれます。各入力と SHA-256、JavaScript の順序、プリロードするモジュール、HTML 内容のハッシュ、生成した CSS の公開名と読み込み順を記録します。
`verify-static` は最終 HTML から各プランを再計算し、
誤ったプリロード、変更された CSS、リソースの欠落、古い検証記録、読み込み順の違いを拒否します。厳密な本番モードでは `utility.full.css` は公開されません。

静的ホスティングではキャッシュを次のように分けることを推奨します。

- ファイル名に SHA-256 を含むものは `Cache-Control: public, max-age=31536000, immutable`。
- HTML は `immutable` を付けず、`ETag` または `Last-Modified` で通常どおり再検証。

この仕組みだけで任意の上流コンポーネントがサポート対象になるわけではありません。採用条件はマニフェスト、提供元のポリシー、固定したロックファイルが規定します。

本番環境や一般公開に使えるとの判断は、対象アーティファクトと配布条件の個別の受け入れ検証後に行います。

### ビルドが記録する情報

ビルドの検証記録から、実際に生成した内容を確認できます。
`build_production.docara/resolved-page-plans.json` には各ページに適用した設定と
値の出所が記録され、
`_docara/component-catalog.json` にはそのビルドで利用できる
コンポーネントが記録されます。

## 再現性

Markdown、JSON、Framework のロックファイル、ジェネレーターのバージョンが同じなら、繰り返しビルドしてもバイト単位で同じ結果になる必要があります。

Docara は現在日付やローカルの絶対パスをポータブル出力に記録しません。`_docara/page-metadata.json` は、利用できれば対象ソースの Git 履歴を使用します。`.git` がない Composer 配布パッケージでは `updated_at`、`revision`、`author` は `null` になります。ファイルの展開日時や更新時刻は公開結果に含まれません。各ページについて `build_production.docara/resolved-page-plans.json` に以下を記録します。

- 最終的な設定
- 順番を保持した入力ファイルの履歴と SHA-256
- 各値の設定元
- プランの正規化ハッシュ
- 正規化したコンポーネント呼び出し
- 正確なアセットプラン
- 出力パスと公開 URL

検証するには空のディレクトリで 2 回ビルドし、ツリーのハッシュを比較します。入力やロックファイルが変わった場合は、該当するプランの変化がその変更で説明できる必要があります。

検索が有効なときは、`_docara/search-index.json` の `content_sha256` を正規化済みドキュメントから計算し、クエリリビジョン `_docara/search.js` をランタイムのバイト列から計算します。本文と検索コードのどちらの変更でも、対応するキャッシュだけを再現可能な形で無効化できます。

固定シェルの CSS は固定された Framework リソースと
`declarative-shell.css` から作成し、共通ファイル
`docara-shell.<sha256>.css` として公開します。ファイル名は正確なバイト列から決まります。グループ分けは
全ページの CSS の組み合わせにのみ依存するため、同じ入力なら同じファイルになります。Framework のシェルの検証記録は、各ページの元の CSS、読み込むファイルと順序、プリロード済みモジュール、個々のハッシュを記録します。内容が変わると名前も変わります。`build --page` による単一ページの再ビルドは既存の公開ファイルを再利用し、変更した組み合わせのファイルだけを追加します。全体のビルドではサイト全体を改めてグループ化します。

リダイレクトを設定すると、`redirects.json` に正規化済みのレコード、正規化したソースの SHA-256、ロケール、ドキュメントのバージョン、`base_url` が記録されます。入力 JSON の書式やレコード順は結果に影響しません。

## 関連項目

- [ビルドの検証](/ja/build/verify/) — `verify-static` が確認する項目
- [ホスティングへの配置](/ja/build/hosting/)
- [ローカルプレビュー](/ja/build/local-preview/)
