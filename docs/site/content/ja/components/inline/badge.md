---
description: "本文に状態、バージョン、カテゴリのバッジを追加し、外観、色、サイズを指定します。"
---

# バッジ

バッジは、状態、バージョン、カテゴリなどを示す短いラベルです。本文内で 1～2 語を強調したい場合に使います。

## 使用例

:::example {label="バッジ"}
```markdown
コンポーネントが利用可能になりました :badge[新着]{variant=tonal scheme=primary size=1}
```
:::

## 書き方

```markdown
:badge[ラベルのテキスト]{scheme=success}
```

- 角括弧にラベル、波括弧にパラメーターを書きます。パラメーターはすべて省略できます。
- バッジは段落、リスト、表のセル、見出しなどの行内に表示されます。
- バッジだけの段落はひとまとまりの列になります。入りきらないラベルは折り返し、間隔は均等に保たれます。

SIMAI Framework の `sf-badge` を使います。

## バリエーション

### 外観

`variant` でバッジの強調の度合いを選びます。

:::example {label="バッジの外観"}
```markdown
:badge[塗りつぶし]{variant=main size=1}
:badge[淡い背景]{variant=tonal size=1}
:badge[枠線]{variant=outline size=1}
```
:::

### 色

`scheme` は SIMAI Framework のパレットから、プライマリ、セカンダリ、
ニュートラル、状態色などを選びます。

:::example {label="バッジの色"}
```markdown
:badge[プライマリ]{scheme=primary size=1}
:badge[セカンダリ]{scheme=secondary size=1}
:badge[ターシャリ]{scheme=tertiary size=1}
:badge[ニュートラル]{scheme=neutral size=1}
:badge[情報]{scheme=info size=1}
:badge[成功]{scheme=success size=1}
:badge[警告]{scheme=warning size=1}
:badge[エラー]{scheme=danger size=1}
:badge[サーフェス上の文字色]{variant=main scheme=on-surface size=1}
```
:::

### サイズ

`size` は SIMAI Framework のサイズ段階を選びます。既定のバッジは本文の行に収まる
小さめのサイズです。

:::example {label="バッジのサイズ"}
```markdown
:badge[1/3]{size=1/3}
:badge[1/2]{size=1/2}
:badge[1]{size=1}
```
:::

### 名前と値

`value` を指定すると 2 つ目のテキストが加わり、「名前 │
値」の組み合わせになります。パッケージ名とバージョンなどを表示できます。文字の高さに合わせた細い縦線で区切り、同じ行に並べます。長い名前は末尾を省略し、値はすべて表示します。`value` を省略すると通常のバッジになります。

:::example {label="名前と値を持つバッジ"}
```markdown
:badge[@simai-studio/view]{value=1.19.1 variant=outline scheme=neutral size=1}
:badge[docara]{value=3.20.0 variant=outline scheme=primary size=1}
:badge[ビルドの状態]{value=完了 scheme=success size=1}
```
:::

値に空白がある場合は `value="1.19.1 beta"` のように引用符で囲みます。空の値はビルドエラーです。バッジは静的な表示で、クリックしてもコピーされません。

## アクセシビリティ

- スクリーンリーダーはバッジを本文と一緒に読み上げます。色が分からなくても意味が伝わるラベルを使ってください。
- 色はラベルの意味を補います。たとえば赤い背景には「エラー」と書きます。
- ページを移動するリンクには[ボタン風リンク](../button/)を使います。バッジ自体は操作できません。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `variant` | `main`, `tonal`, `outline` | `tonal` | 外観。`main` はメインカラーの塗りつぶし、`tonal` は淡い背景、`outline` は枠線です。旧名の `type` も使えますが警告が出ます。 |
| `scheme` | `primary`, `secondary`, `tertiary`, `neutral`, `info`, `success`, `warning`, `danger`, `on-surface` | `primary` | SIMAI Framework の色。プライマリ、セカンダリ、ニュートラル、状態色などを選びます。 |
| `size` | `1/3`, `1/2`, `1` | `1/3` | バッジのサイズ段階。 |
| `value` | 文字列 | — | 名前の後に細い縦線を挟んで表示する値。パッケージのバージョンなどに使えます。「名前 │ 値」の形式になり、値が空の場合はエラーになります。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [ボタン風リンク](../button/)
- [アイコン](../icon/)
- [キー入力](../kbd/)
