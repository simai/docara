---
description: "ロゴの隣にメインのアクションボタンを追加します。HTML を書かず、page.json のセクションを 1 つ設定します。"
---

# アクションボタン付きヘッダー

ロゴの隣に「キーを取得」「開始」「ダウンロード」などのメインボタンを表示します。HTML を書かず、次のファイルにセクションを 1 つ追加します。
`page.json`.

::::example {src="/ja/demonstrator-results/region-header/" label="結果"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="12-29"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::

例の上にある「レスポンシブ表示を確認」を押して幅を切り替えます。広い画面ではボタンが右側の検索ボタンの手前に表示されます。スマートフォンではヘッダーが折りたたまれ、ボタンは他のセクションと一緒にドロワーメニューへ移ります。

## 仕組み

1. ヘッダーは複数のセクションで構成されます。最初の `docara.header` はサイト名、セクション、検索、設定を含む Docara 標準のヘッダーです。
2. 2 番目のセクションは SIMAI Framework のボタン `ui.button` を追加します。ヘッダーに追加した要素は、右側の検索ボタンの手前に配置されます。
3. Docara はビルド時にボタンのパラメーターを検証します。名前の入力ミスがあれば、ビルドを停止してエラーを表示します。

:::code {src="../demonstrator-results/region-header.page.json" lang=json lines="10-31" highlight="3-20" dedent=true}
:::

ヘッダーの「Acme Pay」という名前とセクションはデモ全体の `section.json` で設定しているため、`page.json` には記載されていません。通常のサイトでは `docara.json` に一度だけ設定します。

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `text` | ボタンに表示する文言 |
| `preset` | ボタンの種類：`primary` は主操作、`secondary` は副操作 |
| `aria-label` | 表示文言だけでは足りない場合に使うスクリーンリーダー向けのボタン名 |
| セクションの順序 | ヘッダー内の要素の順序 |

セクションのすべてのページにボタンを表示するには、`layout` を
`section.json` に移します。移動元はページの `page.json` です。

## 関連項目

- [レイアウト領域](/ja/settings/layout-and-regions/)
- [SIMAI Framework コンポーネント](/ja/components/simai-framework/smart-ui/)
