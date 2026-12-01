---
description: "右側の目次の下に重要な警告を配置します。outline 領域の 2 番目のパーツに SIMAI Framework の通知を使用します。"
---

# 目次の横に置く注記

右の目次の下に、ページをスクロールしても読者が確認できる警告を表示します。見落としてほしくない注意事項に適しています。

::::example {src="/ja/demonstrator-results/region-aside/" label="結果"}
### page.json

:::code {src="../demonstrator-results/region-aside.page.json" lang=json highlight="11-32"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/region-aside.md" lang=markdown}
:::
::::

例の上にある「レスポンシブ表示を確認」を押し、スマートフォンを選びます。スマートフォンでは右カラムがなく、注記も表示されません。全員に知らせたい警告は本文に配置してください。

## 仕組み

1. `outline` は右カラムの領域です。最初の `docara.outline` はページの見出しから目次を生成します。
2. 2 番目のパーツは SIMAI Framework の通知 `ui.alert` です。パラメーターはビルド時に Docara が検証します。
3. 通知はサイトのテーマに従い、ダークテーマでは暗い配色になります。

:::code {src="../demonstrator-results/region-aside.page.json" lang=json lines="16-30" highlight="5-13" dedent=true}
:::

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `type` | 通知の意味：`info`、`success`、`warning`、`danger`、`clear` |
| `variant` | 表示形式：`default` は塗りつぶし、`flat` はフラット、`outlined` は枠線付き |
| `title` | タイトル（最大 160 文字） |
| `supporting-text` | 本文（最大 500 文字） |
| `closable` | 通知を閉じられるかどうか |
| `aria-label` | スクリーンリーダー向けの通知名 |

## 関連項目

- [メニュー下のヒント](../region-sidebar/)
- [ページ本文の通知](../smart-alert/)
- [SIMAI Framework コンポーネント](/ja/components/simai-framework/smart-ui/)
