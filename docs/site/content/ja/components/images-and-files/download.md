---
description: "ファイルをダウンロードする前に、名前、形式、サイズ、チェックサムを表示します。"
---

# ダウンロード

ファイルをダウンロードするボタンを表示します。読み手はボタンを押す前に名前、形式、サイズを確認でき、指定があればチェックサムも確認できます。

## 使用例

:::example {label="ダウンロード"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB"}
[Docara のシンボルをダウンロード](../../../assets/docara-mark.svg)
:::
```
:::

## 書き方

```markdown
:::download {title="archive.zip" format="ZIP" file_size="4.8 MB"}
[アーカイブをダウンロード](../../../files/archive.zip)
:::
```

- ファイルへの Markdown リンクを 1 つだけ入れます。リンクがないとビルドは停止します。
- リンクのテキストがボタンのラベルになります。操作と対象ファイルが分かるように書きます。
- パラメーターはすべて省略できます。指定しない場合はダウンロードボタンだけが表示されます。

## バリエーション

### ファイル情報

`title`、`format`、`file_size`、`checksum` はボタンのそばに表示されます。
確認済みの値だけを記載してください。

:::example {label="チェックサム付き"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB" checksum="SHA-256: 061e…fa90"}
[ダウンロードして検証](../../../assets/docara-mark.svg)
:::
```
:::

### 動作

`action=download` はファイルの保存、`action=open` はブラウザーでの
表示に使います。PDF や画像を開くときに便利です。

:::example {label="ブラウザーで開く"}
```markdown
:::download {title="docara-mark.svg" format="SVG" action=open}
[Docara のシンボルを開く](../../../assets/docara-mark.svg)
:::
```
:::

## アクセシビリティ

- ボタンはリンクです。Tab でフォーカスし、Enter で開けます。
- リンクのテキストはアクセシブルな名前になります。「ドキュメントのアーカイブをダウンロード」など、具体的に書きます。
- 形式とサイズはボタンのそばにテキストとして表示され、読み手はダウンロード内容を事前に把握できます。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `title` | 文字列 | — | 表示用のファイル名。旧名 `name` も使えますが、警告が表示されます。 |
| `format` | 文字列 | — | ファイル形式。例：`PDF`、`ZIP`。 |
| `file_size` | 文字列 | — | ファイルサイズ。例：`2 MB`。旧名 `size` も使えますが、警告が表示されます。 |
| `checksum` | 文字列 | — | ファイルを検証するためのチェックサム。 |
| `action` | `download`, `open` | `download` | `download` はファイルをダウンロードし、`open` はブラウザーで開きます。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [ボタン風リンク](../../inline/button/)でファイル情報なしのリンクを表示する
- [図とキャプション](../figure/)
- [リンクと画像](/ja/authoring/markdown/#リンクと画像)
