---
description: "ランディングページ用の features、showcase、promo、columns、cta。特長、成果、次の操作、カラムを実例で紹介します。"
tags: [ランディングページ, landing, features, showcase, promo, columns, cta]
---

# ランディングページのブロック

これらのブロックを組み合わせて製品ページを作れます。このサイトの[トップページ](/ja/)では、ヒーローや折りたたみ式の質問と一緒に使っています。`:::名前` と `:::` の間に通常の Markdown を書きます。見た目は内容で決まり、幅、余白、テーマは SIMAI Framework が設定します。

| ブロック | 用途 |
| --- | --- |
| [`features`](#features-特長を示すカード) | アイコンまたは画像、見出し、短い説明からなるカードを 2～6 枚表示 |
| [`showcase`](#showcase-成果を紹介する) | 見出し、説明、アクションと成果を示す大きな画像 |
| [`promo`](#promo-最後の呼びかけ) | 1 つのアクションでページを締めくくるブロック |
| [`columns`](../columns/) | 指定した比率で 2～4 列を横に並べる |
| [`cta`](#cta-アクションボタン) | ボタンとして強調したリンクを 1 つ表示 |

## 使用例

:::example {label="特長を示すカード"}
```markdown
:::features
- :icon[description]{size=2 container=square variant=tonal scheme=primary} **Markdown。** ページを通常のテキストで書けます。
- :icon[tune]{size=2 container=square variant=tonal scheme=primary} **JSON。** スキーマで設定を検証できます。
- :icon[public]{size=2 container=square variant=tonal scheme=primary} **HTML。** 完成したサイトはサーバーなしで開けます。
:::
```
:::

## 書き方

- 行頭の `:::名前` でブロックを開始し、`:::` だけの行で閉じます。
- これらのブロック同士や、他の Docara ブロックの中には入れ子にできません。`columns` の中には通常の Markdown を書けます。
- リンクや画像には `https://` またはサイト内のパスを使います。
- 規則に合わない場合は `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` や `MARKDOWN_CTA_LINK_REQUIRED` などのエラーコードでビルドが停止します。原因と対処方法は[ページのエラーリファレンス](/ja/reference/errors/content/#features-logos-cta-showcase-promo-columns-surface)を参照してください。

冒頭のブロックは[ヒーロー](../hero/)、質問の開閉は[折りたたみブロック](../../blocks/details/)を参照してください。組み合わせた例は[トップページの構成](/ja/landing/)で説明しています。

### Features：特長を示すカード

箇条書きをカードのグリッドに変換します。リストには 2～6 個の項目を入れ、各項目は 1 段落で書きます。先頭に
`:icon[...]` アイコンまたは画像を置くと、カードの本文の上に表示されます。項目の
冒頭を太字にするとカードの見出しになります。

:::example {label="アイコン付きのカード"}
```markdown
:::features
- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **高速。** ビルドすると配信可能な HTML、CSS、JavaScript が生成されます。
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **検索。** サーバーなしで読み手のブラウザー内のインデックスを検索できます。
- :icon[translate]{size=2 container=square variant=tonal scheme=primary} **言語。** 言語ごとに Markdown 用のディレクトリがあります。
:::
```
:::

先頭以外に置いたアイコンは本文中のアイコンとして表示します。代わりに画像も使えます。例：`- ![](../../../assets/feature-layout.webp) **JSON。** 説明文。`。カード内の画像は装飾なので、代替テキストは空で構いません。

:::example {label="画像付きのカード"}
```markdown
:::features
- ![](../../../assets/feature-content.webp) **Markdown。** ソースはテキストのまま読めます。
- ![](../../../assets/feature-layout.webp) **JSON。** 設定を継承し、スキーマで検証できます。
- ![](../../../assets/feature-build.webp) **PHP。** ビルドに Node.js は不要です。
:::
```
:::

### Showcase：成果を紹介する

成果を大きく見せるブロックです。レベル 2 の見出し、説明 1～2 段落、任意のアクションリンク、最後の行に画像を 1 枚置きます。画像は情報を伝えるため、代替テキストが必須です。広い画面では画像の横、狭い画面では画像の上に本文が表示されます。

:::example {label="成果の表示"}
```markdown
:::showcase
## 公開前に結果を確認する

Docara は Markdown、JSON、検証済みのコンポーネントから
ドキュメントの画面を構築します。

[クイックスタートを開く](/ja/start/quick-start/)

![ライトテーマとダークテーマのドキュメントページ](../../../assets/showcase.webp)
:::
```
:::

### Promo：最後の呼びかけ

レベル 2 の見出し、1～2 段落、アクションリンク 1 つでページを締めくくります。最後の行には任意で画像を置けます。控えめな背景で区切られ、このサイトのトップページでは末尾からクイックスタートに案内します。

:::example {label="最後の呼びかけ"}
```markdown
:::promo
## 最初のサイトをビルドする

空のディレクトリから、ブラウザーでページを開くまでをクイックスタートで体験できます。

[クイックスタートに進む](/ja/start/quick-start/)
:::
```
:::

:::example {label="画像付きの呼びかけ"}
```markdown
:::promo
## サイトとドキュメントを同じソースから作る

Markdown と JSON から検証済みの静的サイトが生成されます。

[仕組みを見る](/ja/start/component-model/)

![](../../../assets/promo.webp)
:::
```
:::

### Columns：カラム

ページを 2～4 列に分け、指定した比率で並べます。[カラムと幅](../columns/)を参照してください。

### CTA：アクションボタン

リンク 1 つを目立つボタンとして表示します。テキスト付きのリンクを 1 つだけ入れてください。

:::example {label="アクションボタン"}
```markdown
:::cta
[コンポーネントカタログを開く](/ja/components/)
:::
```
:::

操作が複数ある場合は、段落内に[ボタン風リンク](/ja/components/inline/button/)を置くか、リンク付きの showcase を使います。

## アクセシビリティ

- `features` のカードと `columns` の各列は元の順序を保ちます。スマートフォンでは記述した順番のまま縦に並びます。
- `showcase` の画像は情報を伝えるので説明が必須です。`features` と `promo` の画像は装飾用なので、代替テキストは空（`![](…)`）で構いません。
- `showcase`、`promo`、`cta` のアクションは通常のリンクです。Tab と Enter で操作できます。「クイックスタートに進む」など、操作が分かるテキストを使ってください。
- ブロックの見出し（`showcase` と `promo` の `##`、`columns` の `###`）はページ全体の構造に含まれます。見出しの階層を保ってください。

## パラメーター

<!-- docara:component-parameters:start -->

### `:::cta`

パラメーターはありません。

### `:::features`

パラメーターはありません。

### `:::promo`

パラメーターはありません。

### `:::showcase`

パラメーターはありません。

<!-- docara:component-parameters:end -->

## 関連項目

- [ヒーロー](../hero/)
- [グリッド](../grid/)と[カード](../card/)で独自のカード一覧を作る
- [ボタン風リンク](../../inline/button/)
- [トップページの構成](/ja/landing/)
