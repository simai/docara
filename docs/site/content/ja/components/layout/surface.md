---
description: 通常の Markdown を背景付きの帯で囲みます。本文幅または領域の全幅で表示し、背景色、装飾画像、オーバーレイを指定できます。
---

# 背景付きの帯

段落、カードグリッド、プロジェクトコンポーネントなどを共通の背景でまとめます。本文幅にも領域の全幅にもでき、内側のテキストはページの他の本文と位置をそろえられます。

[ヒーロー](../hero/)、`showcase`、`promo` はすでに同様の外観を持つため、帯で囲みません。

## 使用例

:::example {label="全幅の帯"}
```markdown
:::surface {width=full tone=muted padding=lg}
## 本文とそろえる

帯の中のテキストは前後の本文と位置がそろいます。
:::
```
:::

## 書き方

```markdown
:::surface {width=full tone=muted}
## 見出し

段落、リスト、カードグリッドなど、通常の Markdown を記述します。
:::
```

- 通常の Markdown に加え、グリッド、カード、ステップなどのブロックと、埋め込み可能として宣言されたプロジェクトコンポーネントを入れられます。
- 帯を他の帯に入れたり、ヒーロー、`showcase`、`promo` を帯で囲んだりすると、ビルド時に拒否されます。
- 帯の中にグリッドを置き、その中にカードを入れる構成は使えます。

## バリエーション

### 幅

`width=content` は本文の幅、`width=full` は領域の
全幅を使います。ランディングページではウィンドウの端まで、ドキュメントではメニューと目次を除くメインカラムの端まで広がります。

`content_width` は帯の内容の幅を選びます。`container` は本文の
位置をページにそろえ、`full` は帯の幅いっぱいに表示します。

### トーンと余白

`tone` は標準、控えめ、アクセント、コントラストの各背景を選びます。
`padding` は内側の余白を指定します。`content_width=container` では
上下の余白だけが変わり、左右は本文の余白にそろいます。

:::example {label="本文幅のアクセント帯"}
```markdown
:::surface {width=content tone=accent padding=md}
## アクセント

本文幅にアクセント色の背景を付けた帯です。
:::
```
:::

### 装飾背景

`background_image` はプロジェクトの `assets/` 内にある画像を背景として表示します。
背景の位置とフィット方法は `background_fit`、`background_x`、
`background_y` で指定します。テキストを読みやすくするための明暗の層は `overlay` と
`overlay_strength` で調整します。

:::example {label="暗い層を重ねた背景画像"}
```markdown
:::surface {width=full background_image=/assets/surface-backdrop.webp background_x=right overlay=dark overlay_strength=strong padding=xl tone=contrast}
## 製品としてのドキュメント

テキストは装飾用の層の上に表示されます。
:::
```
:::

### プロジェクトコンポーネントを帯に入れる

プロジェクトコンポーネントが埋め込み可能（`content.embeddable`）として宣言されていれば、帯の中に置けます。インタラクティブな例の内部には表示できないため、以下には実際の帯とマークアップを載せています。

:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"ja","title":"ローカル構成ツール","base_price":2500,"team_price":4500,"business_price":8000,"currency":"円"}
:::
:::::

``````markdown
:::::surface {width=content padding=md}
:::project.product-configurator
{"view":"ja","title":"ローカル構成ツール","base_price":2500,"team_price":4500,"business_price":8000,"currency":"円"}
:::
:::::
``````

## 状態

### ビルド時の検証

| 記述上の誤り | 結果 |
| --- | --- |
| 別の帯の中に帯を置く、またはヒーロー、`showcase`、`promo` を帯で囲む | 入れ子が拒否されます |
| 背景に外部アドレス、`data:`、プロジェクト外へのパス、シンボリックリンクを使う | パスが拒否されます |
| `background_image` なしで `background_x`、`background_y`、`background_fit` を指定する | `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` |
| `overlay` なしで `overlay_strength` を指定する | `MARKDOWN_SURFACE_OVERLAY_REQUIRED` |
| 未知のパラメーター、CSS クラス、スタイルを指定する | パラメーターエラーになります |

## アクセシビリティ

- 背景画像は装飾です。代替テキストは空で、スクリーンリーダーの対象外になります。
- オーバーレイはフォーカスを受けず、クリックを遮りません。上に置いたテキストとリンクは元の順番で通常どおり操作できます。
- 明暗両テーマでテキストが背景に埋もれないよう、オーバーレイの強さを選んでください。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `width` | `content`, `full` | `content` | `content` は本文幅、`full` はウィンドウ幅を使います。 |
| `content_width` | `container`, `full` | `container` | 帯の内容の幅。コンテナーの幅または全幅を選びます。 |
| `background_image` | 文字列 | — | 帯の背景画像。 |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | 背景画像を帯に収める方法。 |
| `background_x` | `left`, `center`, `right` | `center` | 背景の水平位置。 |
| `background_y` | `top`, `center`, `bottom` | `center` | 背景の垂直位置。 |
| `overlay` | `none`, `light`, `dark` | `none` | 背景を明るくする層または暗くする層。 |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | 明るい層または暗い層の強さ。 |
| `padding` | `none`, `sm`, `md`, `lg`, `xl` | `md` | 帯の内側の余白。 |
| `tone` | `default`, `muted`, `accent`, `contrast` | `default` | 背景のトーン。標準、控えめ、アクセント、コントラストから選べます。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [ヒーロー](../hero/)
- [グリッド](../grid/)と[カード](../card/)
- [ランディングページのブロック](../landing-blocks/)
- [ステップ](../../blocks/steps/)で帯の中に手順を表示する
