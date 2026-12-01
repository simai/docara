---
description: マニフェストから属性、イベント、メソッド、CSS 変数、アクセシビリティのリファレンスを生成します。説明文は辞書で翻訳できます。
---

# コンポーネントリファレンス

コンポーネントのタグ、属性、イベント、メソッド、CSS 変数、アクセシビリティ情報を表示します。Docara はビルド時にマニフェストを読むため、公開版と記載が一致します。コンポーネントのページの「パラメーター」や「リファレンス」の下に置きます。

## 使用例

:::example {label="コンポーネントリファレンス"}
```markdown
:::component_reference {component=demo-counter}
:::
```
:::

## 書き方

```markdown
:::component_reference {component=sf-view-table}
:::
```

- ブロックの中身は空にしてください。ビルド時に内容が入ります。
- `component` は対象のタグです。Docara は `components/` の `components/<ディレクトリ>/smart.manifest.json` と、存在すれば `components/<ディレクトリ>/component.json` を読みます。ディレクトリ名はタグから `sf-` 接頭辞を取り除いたものです。たとえば `sf-view-table` は `components/view-table/`、`demo-counter` は `components/demo-counter/` に対応します。SIMAI Framework やセットの配布物にある `smart/` も同じ構成なので、そのままコピーできます。
- マニフェストが示すタグ（`custom_element`）は指定したタグと一致する必要があります。一致しない場合、ビルドは停止します。

```text
docara.json
components/
  view-table/
    smart.manifest.json
    component.json
content/
  ru/
    lang.json
    component-reference.json
```

## 表示される内容

| 項目 | 取得元 |
| --- | --- |
| `overview` | マニフェストのタグ、`summary`、`id`、`version`、`lifecycle` |
| `attributes` | `inputs.properties` の型または許容値、既定値、`description`。必須かどうかは `inputs.required` で決まります。 |
| `events` | `events` の `payload` の `detail` と `summary`。`alias_of` が付いた旧名は表の下に表示されます。 |
| `methods` | `methods` の引数、`returns`、`summary` |
| `css` | `component.json` の `css-variables` にある名前と型 |
| `accessibility` | `accessibility` のロール、アクセシブルな名前、キー操作、フォーカス |

「Public runtime method reset.」のように名前を繰り返すだけの説明は省略します。マニフェストに該当するセクションがない場合は、見出しを残し、未定義であることを表示します。

## バリエーション

### 一部の項目を表示する

`sections` で表示する項目と順番を選びます。複数ある場合は
`overview` を除く各項目にレベル 3 の見出しが付きます。1 項目だけの場合は
見出しが付かないため、ページ側で見出しを記述できます。

:::example {label="イベントのみ"}
```markdown
:::component_reference {component=demo-counter sections=events}
:::
```
:::

## 翻訳

マニフェストの説明文は英語です。翻訳するには、その言語のコンテンツディレクトリで `lang.json` の隣に辞書 `component-reference.json` を置きます。

```json
{
    "schema": "docara.component_reference.v1",
    "strings": {
        "The current value.": "現在の値。",
        "css:--demo-counter-gap": "フィールドとボタンの間隔。"
    }
}
```

- キーにはマニフェストの文字列を正確に記載し、値には訳文を入れます。コード表記にはバッククォートを使えます。
- `component.json` には読み手向けの CSS 変数の説明がありません。`css:<変数名>` を辞書に追加すると説明を表示できます。辞書がない場合は表のセルが空になります。
- その言語の辞書がない場合は、マニフェストの原文が表示されます。
- 辞書はビルドのたびに検証されます。ブロックで使う文字列の訳がない場合は `COMPONENT_REFERENCE_TRANSLATION_MISSING` で停止し、不足している最初の数件を表示します。利用されなくなった項目が残っていると、全体ビルドは `COMPONENT_REFERENCE_TRANSLATION_STALE` で停止します。削除するか、マニフェストに合わせて更新してください。1 ページだけのビルドでは未使用項目を検証しません。

「属性」「既定値」「説明」などのラベルは [`lang.json`](/ja/reference/lang-json/) の `reference.*` から取得します。必要に応じて変更できます。

## アクセシビリティ

- 属性、イベント、メソッド、CSS 変数は、列見出しのある表で表示します。
- タグ、契約、アクセシビリティは定義リストで表示し、スクリーンリーダーが各項目の名前と値を一緒に読み上げられるようにします。
- 各項目の見出しはページの目次に含まれます。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `component`（必須） | 文字列 | — | 対象コンポーネントのタグ（例：`sf-view-table`）。Docara は `components/<ディレクトリ>/` のマニフェストを読み込みます。 |
| `sections` | 文字列 | `overview,attributes,events,methods,css,accessibility` | 表示する項目をカンマ区切りで順に指定します。`overview`、`attributes`、`events`、`methods`、`css`、`accessibility` が使えます。省略するとすべて表示します。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [ページと Markdown のエラー](/ja/reference/errors/content/)
- [lang.json のインターフェース文字列](/ja/reference/lang-json/)
