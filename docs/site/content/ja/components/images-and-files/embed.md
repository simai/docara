---
description: "動画、地図、外部リソースを縦横比を保って埋め込み、読み手が選んだときだけ読み込みます。"
---

# 埋め込みコンテンツ

信頼できる動画、地図などのリソースを、縦横比が一定のフレーム内に表示します。読み手が読み込みを選ぶまでは、外部サイトにリクエストを送りません。

## 使用例

:::example {label="埋め込み動画"}
```markdown
:::embed {provider=video label="外部デモ"}
[埋め込みコンテンツを開く](https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ)
:::
```
:::

## 書き方

```markdown
:::embed {provider=map ratio=4/3 label="操作できる地図"}
[地図を開く](https://www.openstreetmap.org/export/embed.html)
:::
```

- Markdown リンクを 1 つ入れます。アドレスはリソースを指定し、リンクテキストは読み込みボタンのラベルになります。
- Docara はビルド時にアドレスを検証します。サポートされないアドレスの場合は `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` で停止します。

## バリエーション

### プロバイダー

`provider` によって指定できるアドレスが決まります。

| `provider` | 指定できるアドレス |
| --- | --- |
| `generic` | このサイトのルートからのパスのみ。例：`/demo/widget/` |
| `video` | `https` のみ。`youtube.com`、`www.youtube.com`、`youtube-nocookie.com`、`www.youtube-nocookie.com`、`player.vimeo.com` |
| `map` | `https` のみ。`openstreetmap.org`、`www.openstreetmap.org` |
| `external` | 任意の `https` アドレス。`consent=required` が必須 |

:::example {label="地図と外部ウィジェット"}
```markdown
:::embed {provider=map ratio=4/3 label="操作できる地図"}
[地図を開く](https://www.openstreetmap.org/export/embed.html)
:::

:::embed {provider=external ratio=1/1 label="外部ウィジェット"}
[外部ウィジェットを開く](https://example.com/)
:::
```
:::

### 縦横比

`ratio` でフレームの縦横比を指定します。あらかじめスペースを確保するため、
読み込み時に周囲の内容がずれません。

## 状態

### 同意する前の表示

`consent=required` を指定するとリソースの代わりにボタンが表示され、押すと同じ場所にフレームが読み込まれます。

### すぐに読み込む

`consent=none` はページを開いた時点で読み込みます。指定できるのは
同じサイト内のアドレスだけです。外部の動画、地図、ウィジェットは常に読み手の操作を待ちます。

## アクセシビリティ

- 読み込み前はリンクのテキストをラベルとするボタンが表示され、Tab でフォーカスできます。
- `label` はフレームのアクセシブルな名前になります。画面に表示しない場合でも、フレームを識別できる名前を指定してください。
- フレームは隔離されています。埋め込んだサイトからドキュメントページにはアクセスできません。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `provider` | `generic`, `video`, `map`, `external` | `generic` | 埋め込むリソース。`generic` はページ、`video` は動画、`map` は地図、`external` は外部サービスです。 |
| `id` | 文字列 | — | ブロックのアンカー。`#id` でリンクできます。英数字、ピリオド、ハイフン、アンダースコアを使用できます。 |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | フレームの縦横比。 |
| `label` | 文字列 | `Embedded content` | リソースのアクセシブルな名前。旧名 `title` も使えますが警告が出ます。 |
| `consent` | `required`, `none` | `required` | `required` は読み手の同意を待ち、`none` はすぐに読み込みます。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [隔離された HTML](../../code-and-data/html/)
- [図とキャプション](../figure/)
- [セキュリティ](/ja/reference/security-and-errors/)
