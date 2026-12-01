---
description: "本文に SIMAI Framework の通知を配置します。Markdown で ui.alert とそのパラメーターを直接記述します。"
---

# ページ本文の通知

本文の途中に目立つ通知を表示します。この例では、テストモードで実際の請求が発生しないことを知らせます。HTML を書かず、Markdown で設定できます。

::::example {src="/ja/demonstrator-results/smart-alert/" label="結果"}
### ページの Markdown

:::code {src="../demonstrator-results/smart-alert.md" lang=markdown highlight="10-12"}
:::
::::

## 仕組み

1. `:::ui.alert` は SIMAI Framework の通知を呼び出します。
2. 次の行でパラメーターを JSON で指定します。Docara がビルド時に検証し、未知のパラメーターや無効な値があればビルドを停止します。
3. 通知はサイトのテーマに従います。

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `type` | 意味：`info`、`success`、`warning`、`danger`、`clear` |
| `variant` | 表示形式：`default`、`flat`、`outlined` |
| `title` | タイトル（最大 160 文字） |
| `supporting-text` | 本文（最大 500 文字） |
| `closable` | 通知を閉じられるかどうか |
| `aria-label` | スクリーンリーダー向けの通知名 |

SIMAI Framework を使わない簡単な注記には、[通知ブロック](/ja/components/blocks/alert/)を使用できます。

## 関連項目

- [目次の横に置く注記](../region-aside/)
- [ページ本文のボタン](../smart-button/)
- [SIMAI Framework コンポーネント](/ja/components/simai-framework/smart-ui/)
