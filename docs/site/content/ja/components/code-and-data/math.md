---
description: TeX の数式を行内または独立したブロックに表示し、スクリーンリーダー用の説明を付けます。
---

# 数式

TeX で書いた式を描画します。短い式や独立した数式に使います。長い導出は複数のブロックに分け、間に説明を挟みます。

## 使用例

:::example {label="数式"}
```markdown
:::math {label="ピタゴラスの定理"}
a^2 + b^2 = c^2
:::
```
:::

## 書き方

```markdown
:::math {label="円の面積"}
S = \pi r^2
:::
```

- 区切り記号 `$` を付けず、TeX の式だけを書きます。
- 空のブロックは `MARKDOWN_MATH_SOURCE_REQUIRED` でビルドが停止します。

Docara はビルド時に TeX を解釈せず、HTML にそのまま保存します。ブラウザーが同梱の KaTeX で描画します。数式のあるページでだけ読み込み、オフラインでも動作します。

## バリエーション

### 表示方法

`display=block` は数式を独立した行に表示し、`display=inline` は
本文の行内にコンパクトに表示します。

:::example {label="行内の数式と独立した数式"}
```markdown
:::math {display=inline label="ピタゴラスの定理"}
a^2 + b^2 = c^2
:::

:::math {display=block label="ゼロから無限大までの積分"}
\int_0^\infty e^{-x}\,dx = 1
:::
```
:::

## 状態

### JavaScript を使わない場合

スクリプトが無効な場合は、元の TeX を等幅フォントで表示します。

## アクセシビリティ

- 数式には `math` ロールと `label` から取得した名前が付き、スクリーンリーダーが読み上げます。
- 記号を列挙するのではなく、「ピタゴラスの定理」など式の意味を書きます。
- `label` を省略すると、ロシア語では「数式」に相当する語、それ以外の言語では「Mathematical formula」が使われます。各数式に具体的な名前を付けてください。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `display` | `inline`, `block` | `block` | `block` は独立した行、`inline` は本文の行内に数式を表示します。 |
| `label` | 文字列 | `Mathematical formula` | スクリーンリーダーに読み上げる数式の説明。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [ダイアグラム](../diagram/)
- [コード](../code/)
