---
description: "通常の Docara ドキュメントページの構成。page.json の 1 行でメニューと目次を表示します。"
---

# ドキュメントページ

`docs` は標準のドキュメントページです。ヘッダー、左のメニュー、右の目次を表示します。他の種類を指定しない限り、サイトのすべてのページはこの形式になります。

::::example {src="/ja/demonstrator-results/preset-docs/" label="結果"}
### page.json

:::code {src="../demonstrator-results/preset-docs.page.json" lang=json highlight="5"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/preset-docs.md" lang=markdown}
:::
::::

## 仕組み

1. `"preset": "docs"` はページ全体の種類を選択し、表示する領域とその配置を決めます。
2. `docs` は既定値なので省略できます。この例では、どの設定で種類を選ぶのかを示すために明示しています。
3. それ以外は通常の Markdown です。

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `preset` | ページの種類：`docs` はドキュメント、`landing` はランディングページ |

## 関連項目

- [製品のランディングページ](../preset-landing/)
- [ヘッダー、メニュー、目次](../regions-composed/)
