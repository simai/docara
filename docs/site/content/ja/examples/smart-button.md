---
description: "本文に SIMAI Framework のボタンを配置します。Markdown で ui.button と、そのラベルと外観を直接指定します。"
---

# ページ本文のボタン

本文中に SIMAI Framework スタイルのボタンを表示します。HTML を書かずに Markdown の 3 行で設定できます。

::::example {src="/ja/demonstrator-results/smart-button/" label="結果"}
### ページの Markdown

:::code {src="../demonstrator-results/smart-button.md" lang=markdown highlight="10-12"}
:::
::::

## 仕組み

1. `:::ui.button` は SIMAI Framework のボタンを呼び出します。
2. `text` はボタンのラベル、`preset` は外観のプリセットです。他のパラメーターはプリセットから取得します。
3. ボタン単体にはリンク先がありません。他のページへの移動には [Docara のリンクボタン](/ja/components/inline/button/)を使います。

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `text` | ラベル（最大 120 文字） |
| `preset` | プリセット：`primary`、`secondary`、`outline`、`link`、および各 `_on_surface` バリアント |
| `size` | サイズ：`1/3`、`1/2`、`1`、`2`、`3` |
| `disabled` | ボタンを押せない状態にする |
| `aria-label` | スクリーンリーダー向けのボタン名 |

## 関連項目

- [アクションボタン付きヘッダー](../region-header/)
- [ページ本文の通知](../smart-alert/)
- [SIMAI Framework コンポーネント](/ja/components/simai-framework/smart-ui/)
