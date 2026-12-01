---
description: "サイト、セクション、ページの設定がどのように組み合わされるかを解説します。各階層から継承する値、上書きする値、設定のリセット方法を確認できます。"
---

# 3 階層の設定

上位の設定で名前とテーマを指定します。「決済」セクションではメニューの下にブロックを追加し、目次を非表示にします。個別のページでは目次を再表示して注記を添え、フッターを有効にします。

::::example {src="/ja/demonstrator-results/composition-inheritance/page/" label="結果"}
### セクションの section.json

:::code {src="../demonstrator-results/composition-inheritance/section.json" lang=json highlight="8-21"}
:::

### ページの page.json

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json highlight="7-9,22-23"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/composition-inheritance/page.md" lang=markdown}
:::
::::

## 仕組み

1. **上位の階層。** テーマはサイトの `docara.json`、名前「Acme Pay」とヘッダーのセクションはデモ全体の `section.json` で指定します。「決済」セクションと個別ページのファイルにこれらの値はありません。
2. **セクション。** `section.json` はセクション内のすべてのページでメニューの下にブロックを置き、目次を無効にします（`"outline": {"enabled": false}`）。
3. **ページ。** `outline` 領域の `"$reset": true` でセクションからの継承を解除し、右カラムに目次と独自の注記を配置します。フッターを有効にするのはこのページだけです。

:::code {src="../demonstrator-results/composition-inheritance/page.page.json" lang=json lines="5-21" highlight="3-5" dedent=true}
:::

`$reset` を省略すると、ページとセクションのフィールドが統合されます。リセットすると `page.json` だけで領域の構成がわかり、上位の設定を確認する必要がありません。

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `$reset` | 継承した設定を破棄して指定し直す |
| `enabled` | 領域を表示するかどうか |
| `sections` | 領域に配置する要素と上から下への順序 |

## 関連項目

- [セクションの共通設定と個別ページの例外](../inheritance/)
- [ページのフッター](../region-footer/)
- [サイト、セクション、ページ](/ja/settings/levels-and-inheritance/)
