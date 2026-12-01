---
description: "製品、パートナー、参加者をテキスト、リンク、ロゴのグリッドで紹介します。"
---

# ロゴと参加者

製品、パートナー、参加者をコンパクトな列にまとめます。各項目にはテキスト、リンク、画像を使えます。

## 使用例

:::example {label="ロゴ"}
```markdown
:::logos
- [![SIMAI](../../../assets/simai.svg)](https://simai.io/)
- ![Docara](../../../assets/docara-mark.svg)
- SIMAI Effects
:::
```
:::

## 書き方

```markdown
:::logos
- 最初の参加者
- [2 番目の参加者](https://example.com/)
- ![3 番目の参加者](../../../assets/logo.svg)
:::
```

- 箇条書きのリストを 1 つだけ入れます。入れ子のリストや追加のテキストは使えません。
- 項目は 2～12 件です。各項目には短い 1 段落のテキスト、リンク、または画像を指定します。
- このブロックのエラーは[ページのエラーリファレンス](/ja/reference/errors/content/)を参照してください。

## バリエーション

### トーン

`tone=muted` はロゴの色を抑えて主なコンテンツに視線が向くように
します。ラベルはそのまま読めます。

:::example {label="控えめなロゴの列"}
```markdown
:::logos {tone=muted}
- [SIMAI](https://simai.io/)
- [GitHub](https://github.com/)
- [ドキュメント](../../)
:::
```
:::

### 列数

列数は自動で変わります。スマートフォンは 2 列、タブレットは 3 列、大きな画面では 6 列です。

## アクセシビリティ

- ロゴの列はリストなので、スクリーンリーダーは項目数を読み上げます。
- 画像の代替テキストには製品名や参加者名を書きます（例：`![SIMAI](…)`）。名前がないとスクリーンリーダーの利用者がロゴを識別できません。
- 各項目にはロゴを 1 つだけ置きます。長い説明は近くの本文に書きます。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `tone` | `default`, `muted` | `default` | `muted` はロゴの色を抑えて主なコンテンツを目立たせます。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [ランディングページのブロック](../../layout/landing-blocks/)
- [ヒーロー](../../layout/hero/)
- [図とキャプション](../figure/)
