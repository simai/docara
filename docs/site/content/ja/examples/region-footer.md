---
description: "ページ下部にテキストとリンクを表示するフッターを追加します。HTML を書かず、page.json の footer 領域で設定します。"
---

# ページのフッター

ページの下部に会社案内とリンクを表示します。フッターは既定で無効なので、ページの設定で有効にします。

::::example {src="/ja/demonstrator-results/region-footer/" label="結果"}
### page.json

:::code {src="../demonstrator-results/region-footer.page.json" lang=json highlight="7-30"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/region-footer.md" lang=markdown}
:::
::::

サンプル画面を一番下までスクロールすると、フッターを確認できます。

## 仕組み

1. `footer` 領域はすべてのページで既定では無効です。`"enabled": true` で有効にします。
2. フッターには `docara.shell` が 1 つあり、段落とリンクの 2 要素を含みます。
3. 上部の区切り線と余白は Docara が設定します。本文の左端はメニュー項目と揃うため、独自の CSS は不要です。

:::code {src="../demonstrator-results/region-footer.page.json" lang=json lines="7-30" highlight="2,7" dedent=true}
:::

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `enabled` | フッターを表示するかどうか |
| `tag` | 要素の種類（`p`、`a`、`span`、`div`） |
| `text` | 要素のテキスト（最大 500 文字） |
| `href` | リンク先（サイト内のパスまたは `#anchor`） |
| `utilities` | 余白、背景、配置を指定する SIMAI Framework のクラス |

すべてのページにフッターを表示するには、`layout` を `docara.json` に移します。

## 関連項目

- [メニュー下のヒント](../region-sidebar/)
- [3 階層の設定](../composition-inheritance/)
- [レイアウト領域](/ja/settings/layout-and-regions/)
