# ページの執筆

Docara では、プロジェクトファイルがサイトの正本です。Markdown にページの本文と構造を記述し、JSON ファイルにサイト、セクション、ページごとの設定を記述します。ビルドすると、これらのファイルから HTML、検索インデックス、検証用の記録が生成されます。

:::card
## 基本方針

まず通常の Markdown で書きます。表示やナビゲーションの設定が必要になったら JSON を追加します。Markdown で表現できない場合は、コンポーネントの解説ページから正確な呼び出し例をコピーしてください。

:::

## ページを作成する手順

1. [Markdown でページを執筆します](/ja/authoring/markdown/)。見出し、リスト、リンク、表、コード、ページのメタデータを記述できます。
2. [メニューでページを並べます](/ja/authoring/navigation/)。セクション、順序、非表示のページ、上部メニューを設定します。
3. 複数の言語に対応するには、[多言語サイトを作成します](/ja/authoring/multilingual-site/)。
4. ページのアドレスを変更する場合は、[リダイレクトを設定します](/ja/authoring/redirects/)。
5. 必要に応じて[ページプロファイル](/ja/authoring/page-profiles/)と[ドキュメントの鮮度](/ja/authoring/documentation-tracking/)の検証を有効にします。
6. Markdown だけでは足りない場合は、[コンポーネントを選びます](/ja/components/)。
7. [すべての読者がページを利用できること](/ja/authoring/accessibility/)を確認します。
8. [サイト設定](/ja/settings/)で外観を調整し、[ビルドして結果を検証します](/ja/build/verify/)。

## ビルド結果の修正

`build_*`、`build_*.docara/` 内の検証記録（`resolved-page-plans.json`、
`redirects.json` など）、および `_docara/component-catalog.json` は
ビルドのたびに再生成されます。出力に誤りがある場合は、元の Markdown または JSON を修正して再度ビルドします。

## ドキュメントとランディングページ

ドキュメント（`docs`）とランディングページ（`landing`）では、コンテンツの形式、SIMAI Framework のバージョン、セキュリティ規則は共通です。ドキュメントにはメニューと目次が付き、ランディングページではこれらを省きます。詳しくは[レイアウト領域](/ja/settings/layout-and-regions/)を参照してください。
