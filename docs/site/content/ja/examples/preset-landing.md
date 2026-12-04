---
description: "ドキュメント用メニューのない製品ランディングページを作成します。landing プリセット、ヒーロー、カード、アクションボタンを使用します。"
---

# 製品のランディングページ

製品のトップページにはメニューや目次を置かず、大きなヒーロー、特長を紹介するカード、操作を促すボタンを配置します。通常のドキュメントと同じく、Docara が Markdown から生成します。

::::example {src="/ja/demonstrator-results/preset-landing/" label="結果"}
### page.json

:::code {src="../demonstrator-results/preset-landing.page.json" lang=json highlight="5"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown}
:::
::::

## 仕組み

1. `"preset": "landing"` はメニューと目次を非表示にして、横幅全体をページに使います。
2. `:::hero` は見出し、短い説明、メインのボタンを表示するヒーローです。
3. `:::features` はリストをカードに変換し、`:::cta` はリンクをボタンとして表示します。
4. ランディングページでは使用しないため、このページでは検索を無効にしています。

:::code {src="../demonstrator-results/preset-landing.md" lang=markdown lines="5-12"}
:::

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `preset` | ページの種類（`landing` または `docs`） |
| `layout.container.max` | コンテンツの幅（1～8） |
| `search.enabled` | ヘッダーの検索 |
| `search.indexed` | 検索結果にページを表示するかどうか |

## 関連項目

- [ヒーロー](/ja/components/layout/hero/)
- [ランディングページのブロック](/ja/components/layout/landing-blocks/)
- [ドキュメントページ](../preset-docs/)
