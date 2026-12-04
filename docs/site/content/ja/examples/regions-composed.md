---
description: "ヘッダー、左メニュー、右の目次を持つドキュメントページを作成します。page.json に 3 領域を設定し、本文を Markdown で記述します。"
---

# ヘッダー、メニュー、目次

通常のドキュメントページは、ヘッダー、左メニュー、本文、右の目次の 4 つで構成されます。本文は Markdown で書き、他の領域は `page.json` で名前を指定して組み込みます。

::::example {src="/ja/demonstrator-results/regions-composed/" label="結果"}
### page.json

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json highlight="7-18"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/regions-composed.md" lang=markdown}
:::
::::

例の上にある「レスポンシブ表示を確認」を押してスマートフォンを選びます。メニューとヘッダーのセクションは左上のボタンの中に折りたたまれ、目次を含む右カラムは非表示になります。

## 仕組み

1. ページは `header`（ヘッダー）、`sidebar`（左メニュー）、`outline`（右カラム）の領域に分かれます。Markdown の本文は常にメイン領域に置かれます。
2. 各領域には既存の Docara パーツを配置します。`docara.header` はサイト名、検索、設定を表示するヘッダー、`docara.navigation` はサイトメニュー、`docara.outline` は目次です。
3. Docara はページの `##` と `###` の見出しから目次を作成します。メニューはサイトのディレクトリ構造から生成します。

:::code {src="../demonstrator-results/regions-composed.page.json" lang=json lines="5-20" highlight="3,7,11" dedent=true}
:::

通常のドキュメントページでは省略してもこの 3 領域が有効になります。[他の例](../region-sidebar/)のように領域の構成を変えるときに明示します。

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `enabled` | 領域を表示するかどうか（`true` または `false`） |
| `sections` | 領域内のパーツと上からの順序（最大 8 個） |
| `id` | 領域内でパーツを識別するための英字の名前 |
| `section` | Docara のパーツ：`docara.header`、`docara.navigation`、`docara.outline`、または独自ブロック用の `docara.shell` |

## 関連項目

- [レイアウト領域](/ja/settings/layout-and-regions/)
- [ヒント付きメニュー](../region-sidebar/)
- [サイドカラムのないページ](../regions-disabled/)
