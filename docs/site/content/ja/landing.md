---
noindex: true
---

# ホームページの構成

Docara のホームページは、製品を紹介するランディングページであり、ドキュメントへの入口でもあります。通常の Markdown、型付きの Docara コンポーネント、SIMAI Framework のユーティリティで構成されています。

:::cta
[ホームページを開く](/ja/)
:::

## 使用しているブロック

:::features
- :icon[web]{size=2 container=square variant=tonal scheme=primary} **ヒーローとボタン。** 最初の画面では、中央に Docara の対象読者を示し、クイックスタートへ案内します。テキストの背後に背景エフェクトを描画するので、翻訳時にスクリーンショットを差し替える必要がありません。
- :icon[code]{size=2 container=square variant=tonal scheme=primary} **コードと機能紹介。** 短いコマンド例で初めてのサイトの作り方を示し、Material Symbols のアイコン付きカードで Docara の特長と標準機能を紹介します。
- :icon[help]{size=2 container=square variant=tonal scheme=primary} **詳細とプロモーション。** 開閉式の質問でよくある疑問に答え、最後のブロックで次の操作を一つに絞ります。
:::

ホームページでは文字を含む画像を使っていません。機能紹介カードのアイコンには
`:icon[...]` を使い、リスト項目の先頭に配置します。例：
`- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **見出し。** 本文。`
アイコンは画像と同様にカードの見出しの上に表示されます。

ホームページの Markdown は `content/ja/index.md` にあります。ヒーローと開閉式の質問については[ヒーロー](/ja/components/layout/hero/)と[開閉ブロック](/ja/components/blocks/details/)、背景アニメーションについては[背景エフェクト](/ja/components/layout/effects/)を参照してください。`features`、`showcase`、
`promo`、`columns`、`cta` の各ブロックを実際に操作できる例は、
[ランディングページのブロック](/ja/components/layout/landing-blocks/)にあります。他のコンポーネントについては[コンポーネントリファレンス](/ja/components/)を参照してください。
