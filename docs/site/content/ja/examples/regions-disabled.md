---
description: "長い文章のページからメニューと目次を取り除き、全幅で本文を表示します。"
---

# サイドカラムのないページ

利用条件、方針、契約書などの長い文章では、左右のカラムを省くと本文に集中できます。このページはメニューと目次を非表示にし、全幅で本文を表示します。

::::example {src="/ja/demonstrator-results/regions-disabled/" label="結果"}
### page.json

:::code {src="../demonstrator-results/regions-disabled.page.json" lang=json highlight="6-9"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/regions-disabled.md" lang=markdown}
:::
::::

## 仕組み

1. `"enabled": false` は領域を無効にします。Docara はその領域に空白を残しません。
2. `container.max` は SIMAI Framework の 1～8 のスケールで本文カラムの幅を指定します。ここで使う 7 は幅広のカラムです。
3. ヘッダーにはサイト名、検索、設定が残ります。

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `sidebar.enabled` | 左メニュー |
| `outline.enabled` | 右の目次 |
| `container.max` | 本文カラムの幅（1 は狭く、8 は画面の全幅） |

## 関連項目

- [ヘッダー、メニュー、目次](../regions-composed/)
- [セクションの共通設定と個別ページの例外](../inheritance/)
- [レイアウト領域](/ja/settings/layout-and-regions/)
