---
description: "重要なリンクをボタンの外観で表示します。ページやファイルへのリンクに、スタイル、色、サイズ、アイコンを指定できます。"
---

# ボタン風リンク

次のステップ、別のページ、ファイルなどへの重要なリンクを強調します。通常のリンクをボタンのように表示するため、スクリプトなしでも使えます。

## 使用例

:::example {label="ボタン風リンク"}
```markdown
:button[コンポーネントを見る]{href=../../ variant=outline scheme=on-surface icon=arrow_forward}
```
:::

## 書き方

```markdown
:button[ガイドを開く]{href=/ja/start/}
```

- 角括弧にテキスト、波括弧にパラメーターを書きます。`href` は必須です。アドレスがないとビルドは停止します。
- サイト内のパス、アンカー、`https://` アドレスを指定できます。安全でないアドレスはビルド時に拒否されます。

SIMAI Framework のボタン `sf-button` を使います。

## バリエーション

### 外観

`variant` で主な操作を示す塗りつぶしから、通常のリンクのような控えめな表示まで、
強調の度合いを選べます。

:::example {label="ボタンのスタイル"}
```markdown
:button[塗りつぶし]{href=../../../ variant=default}
:button[淡い背景]{href=../../../ variant=tonal}
:button[枠線]{href=../../ variant=outline}
:button[リンク風]{href=../../../ variant=link}
```
:::

### 色

`scheme` はプライマリ、セカンダリ、またはページの文字色を選びます。

:::example {label="ボタンの色"}
```markdown
:button[プライマリ]{href=../../../ scheme=primary}
:button[セカンダリ]{href=../../../ scheme=secondary}
:button[文字色]{href=../../../ variant=outline scheme=on-surface}
```
:::

### サイズとアイコン

`size` はサイズを選び、`icon` は Material Symbols のアイコンを
名前で追加します。

:::example {label="サイズとアイコンの例"}
```markdown
:button[コンパクト]{href=../../../ size=1/2}
:button[標準]{href=../../../ size=1 icon=arrow_forward}
:button[大]{href=../../../ size=2}
```
:::

## アクセシビリティ

- このボタンは `<a>` リンクです。Tab でフォーカスを移し、Enter で開けます。
- 表示テキストがリンクのアクセシブルな名前になります。「ファイルをダウンロード」など、押すと何が起きるかを書きます。アイコンは装飾として扱われ、スクリーンリーダーでは読み飛ばされます。
- 塗りつぶしで強調する主な操作は 1 つに絞ります。他の操作には枠線またはリンク風の外観を使います。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `href`（必須） | 文字列 | — | リンク先。サイト内のパス、アンカー、`https://` アドレスを指定できます。 |
| `variant` | `default`, `tonal`, `outline`, `link` | `default` | 外観。`default` は塗りつぶし、`tonal` は淡い背景、`outline` は枠線、`link` はリンク風です。旧名 `type` も使えますが警告が出ます。 |
| `scheme` | `primary`, `secondary`, `on-surface` | `primary` | ボタンの色。プライマリ、セカンダリ、ページの文字色から選べます。 |
| `size` | `1/2`, `1`, `2` | `1` | ボタンのサイズ段階。 |
| `icon` | 文字列 | — | ボタンの文字の後に表示する Material Symbols のアイコン名。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [バッジ](../badge/)で静的なラベルを表示する
- [SIMAI Framework の ui.* コンポーネント](../../simai-framework/smart-ui/)のボタン `ui.button`
- [リンクと画像](/ja/authoring/markdown/#リンクと画像)
