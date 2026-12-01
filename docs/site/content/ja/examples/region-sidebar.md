---
description: "左のメニューの下に、リンク付きの短いヒントを追加します。HTML を書かず、page.json の sidebar 領域の 2 番目のパーツで設定します。"
---

# メニュー下のヒント

左のメニューの下に、ヒントと関連ページへのリンクを表示します。検索から直接訪れた読者にも次の操作がわかります。

::::example {src="/ja/demonstrator-results/region-sidebar/" label="結果"}
### page.json

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json highlight="11-29"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/region-sidebar.md" lang=markdown}
:::
::::

例の上にある「レスポンシブ表示を確認」を押してスマートフォンを選びます。メニューはヘッダーのボタンの中に折りたたまれ、ヒントも一緒に移ります。

## 仕組み

1. `sidebar` 領域に 2 つのパーツを置きます。最初の `docara.navigation` は通常のサイトメニューです。
2. 2 番目の `docara.shell` は独自のブロックを置ける空の枠です。ここには段落 `p` とリンク `a` の 2 要素を配置します。
3. 要素は各フィールドで指定します。マークアップは Docara が生成し、スクリプトや許可されていないアドレスの挿入を防ぎます。

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json lines="11-29" highlight="10,16" dedent=true}
:::

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `tag` | 要素の種類：`p` は段落、`a` はリンク、その他に `span` または `div` |
| `text` | 要素のテキスト（最大 500 文字） |
| `href` | リンク先（サイト内のパスまたは `#anchor`） |
| `aria_label` | スクリーンリーダー向けのリンク名 |
| `utilities` | 余白や背景を指定する SIMAI Framework のクラス（最大 16 個） |

セクションの全ページにヒントを表示するには、`layout` を
そのセクションの `section.json` に移します。

## 関連項目

- [ヘッダー、メニュー、目次](../regions-composed/)
- [目次の横に置く注記](../region-aside/)
- [レイアウト領域](/ja/settings/layout-and-regions/)
