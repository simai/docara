---
description: ランディングページの先頭を飾る全幅の領域に、見出し、説明、アクション、画像または背景エフェクトを表示します。
---

# ヒーロー

ヒーローはページや製品の価値を簡潔に伝え、次の操作を案内します。ランディングページの冒頭に一度だけ置きます。ブロック自身がウィンドウの全幅に広がり、背景を設定するので、[背景付きの帯](../surface/)で囲む必要はありません。

## 使用例

:::example {label="ヒーロー"}
```markdown
:::hero
# 作りやすく、読みやすいドキュメント

Docara は Markdown と検証済みの JSON 設定から高速な静的サイトを生成します。

[クイックスタートを開く](../../../start/)

![ドキュメントページとそのコンポーネント](../../../assets/hero-split.webp)
:::
```
:::

## 書き方

```markdown
:::hero
# 短い見出し

このページでできることを 1～2 文で説明します。

[主な操作](/ja/start/)

![画像の説明](/assets/hero.webp)
:::
```

- 最初に `#` 見出しを 1 つ置き、続けて 1～2 段落を書きます。
- その後に最大 2 つのアクションリンクと画像 1 枚を、この順で置きます。
- 他の Docara ブロックや Smart コンポーネントは入れ子にできません。ヒーロー自身が幅と背景を管理するため、帯で囲むとビルドで拒否されます。

背景画像やエフェクトがない場合、半透明のアクセントのある淡い背景が表示されます。背景はページのライトテーマとダークテーマに自動で合わせます。

## バリエーション

### 配置

`layout=split` は広い画面でテキストと画像を 2 列にし、
`centered` はすべてを中央寄せにし、`compact` は画像を使わず
短い導入を表示します。

:::example {label="中央寄せとコンパクト"}
```markdown
:::hero {layout=centered}
# 空のディレクトリから始める

コマンド 1 つで検証できるサイト構成ができます。

[クイックスタートを開く](../../../start/)
:::

:::hero {layout=compact}
# 短い導入

コンパクトな形式は画像を使わない下層ページに適しています。
:::
```
:::

### 画像を置く側

`side=left` は広い画面で画像やエフェクトをテキストの左に置きます。既定では
右側に表示します。`layout=split` の場合のみ使用できます。マークアップでは常にテキストが先なので、読み上げ順は変わらず、スマートフォンでは画像がテキストの下に来ます。

### 高さ

`padding` は上下の余白を設定します。既定では `compact` が `lg` を使い、
それ以外は `xl` を使います。

| 値 | 上下の余白 |
| --- | --- |
| `lg` | SIMAI Framework の段階 3。狭い画面で 16 px、960 px 以上で 24 px |
| `xl` | SIMAI Framework の段階 4。狭い画面で 24 px、960 px 以上で 32 px |
| `2xl` | 画面幅とともに増加。400 px 以下では 48 px、そこから滑らかに増え、1470 px 以上で 112 px |

`2xl` は独自 CSS を書かずにヒーローに高さを持たせます。背景エフェクトの
一時停止ボタンは `2xl` の下余白に収まるため、エフェクトを追加しても高さは変わりません。

:::example {label="背の高いヒーロー"}
```markdown
:::hero {layout=centered padding=2xl}
# 読みやすいドキュメント

ウィンドウ幅に合わせて余白が大きくなります。

[クイックスタートを開く](../../../start/)
:::
```
:::

### 画像

`media` で画像の役割を指定します。

| 値 | 意味 |
| --- | --- |
| `auto` | 画像は任意。あればテキストの横に表示 |
| `side` | 説明のある情報画像をテキストの横に 1 枚配置。`layout=split` のみ |
| `background` | 代替テキストが空（`![](…)`）の装飾画像を背景に 1 枚配置 |
| `none` | 画像なし |

ブロックの最後に書いた Markdown 画像を背景に使います。ファイルはプロジェクト内の `assets/` に置きます。外部アドレスやプロジェクト外へのパスはビルド時に拒否されます。背景の位置、収め方、オーバーレイの種類と強さは
`background_fit`、`background_x`、`background_y`、`overlay`、
`overlay_strength` で指定します。これらは `media=background` のときだけ使えます。

:::example {label="テキストの横に置く画像"}
```markdown
:::hero {layout=split media=side}
# コマンド 1 つでビルドできるドキュメント

左にテキスト、右に説明用の画像を置きます。画像は情報を伝えるため、
何を示すかを代替テキストに書きます。

[クイックスタート](/ja/start/quick-start/)

![サイドメニューと目次を備えたドキュメントページ](/assets/hero-side.webp)
:::
```
:::

:::example {label="背景画像"}
```markdown
:::hero {media=background background_x=right overlay=dark overlay_strength=strong}
# 手軽に作れるドキュメント

オーバーレイの上で文字が読みやすく表示されます。

![](/assets/hero-backdrop.webp)
:::
```
:::

### 背景エフェクト

ヒーローの背景画像の代わりに、SIMAI のカタログからアニメーションを表示できます。カタログは `docara.json` に一度設定し、`effect` でエフェクトを選びます。`media=background` とは併用できません。

```markdown
:::hero {layout=centered padding=2xl effect=constellation-net}
# 読みやすいドキュメント

文字の背後でエフェクトが動くため、読む妨げになりません。
:::
```

`layout=split` に画像を指定せずに使うと、エフェクトは画像と同じようにヒーローの後半を占めます。テキストには通常の背景が付き、狭い画面ではエフェクトがその下に移ります。この動作は `layout=split` を明示したときだけです。`layout` を省略して `media=none` を指定した場合は、これまでどおりブロック全体の背後に描画します。

```markdown
:::hero {layout=split padding=2xl effect=chladni}
# ファイルから作るドキュメント

Markdown と検証可能な設定から、サイトを自動でビルドします。

[始める](/ja/start/)
:::
```

カタログの設定、エフェクトの選び方、ホスティングで必要な Content-Security-Policy については[背景エフェクト](../effects/)を参照してください。

## 状態

### 一時停止と動きの軽減

エフェクトの再生中は下部の余白に一時停止ボタンが出ます。OS で動きを減らす設定が有効なら、静止した 1 フレームを表示します。

## アクセシビリティ

- ヒーローの見出しはページの主見出し `<h1>` です。1 ページに 1 つだけ置いてください。
- アクションリンクは通常のリンクです。Tab で移動し、Enter で開けます。「クイックスタートを開く」のように操作を示すテキストを使います。
- 情報を伝える画像（`side`）には代替テキストが必要で、省略するとビルドが停止します。背景画像は装飾なので代替テキストを空にします。
- オーバーレイ（`overlay`）は文字と背景のコントラストを確保します。明暗両方のテーマで読みやすさを確認してください。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `layout` | `split`, `centered`, `compact`, `stage` | `split` | 配置。`split` はテキストと画像を横に並べ、`centered` は中央寄せ、`compact` は高さを抑えた表示です。旧名 `variant` も使えますが警告が出ます。 |
| `padding` | `lg`, `xl`, `2xl` | — | 上下の内側の余白。 |
| `media` | `auto`, `side`, `background`, `none` | `auto` | 画像の位置。`auto` はレイアウトに従い、`side` はテキストの横、`background` は背景、`none` は画像なしです。 |
| `background_fit` | `cover`, `contain`, `auto` | `cover` | 背景画像を枠に収める方法。 |
| `background_x` | `left`, `center`, `right` | `center` | 背景画像の水平位置。 |
| `background_y` | `top`, `center`, `bottom` | `center` | 背景画像の垂直位置。 |
| `overlay` | `light`, `dark` | `dark` | 背景の上に明るい層または暗い層を重ねて文字を読みやすくします。 |
| `overlay_strength` | `soft`, `medium`, `strong` | `medium` | 明るい層または暗い層の強さ。 |
| `effect` | 文字列 | — | SIMAI Framework の背景エフェクト名。 |
| `effect_theme` | `auto`, `dark`, `light` | `auto` | エフェクトのテーマ。ページに合わせるか、明るい版または暗い版に固定します。 |
| `effect_settings` | 文字列 | — | JSON 形式のエフェクト設定。 |
| `effect_data` | 文字列 | — | サイトのディレクトリを起点とした、エフェクト用データの JSON ファイルへのパス。 |
| `side` | `left`, `right` | `right` | 広い画面で `layout=split` を使う場合に、画像またはエフェクトを置く側。マークアップではテキストが常に先で、スマートフォンでは画像がその下に来ます。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [背景エフェクト](../effects/)
- [ランディングページのブロック](../landing-blocks/)
- [背景付きの帯](../surface/)
- [アラート](../../blocks/alert/)で通常の記事内にお知らせを表示する
