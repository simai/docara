---
description: プロジェクト内のファイルから行番号、リージョン、区切り行を使ってコードを抜粋します。公開される例は元のファイルと同期します。
---

# ファイルから読み込むコード

ソースコードを Markdown にコピーせず、プロジェクトのファイルから抜粋します。Docara はビルド時に読み込むので、公開時のコードがそのまま例に反映されます。

## 使用例

:::example {label="ファイルから読み込むコード"}
```markdown
:::code {src="../../../../snippets/install.php" lines="1-8"}
:::
```
:::

## 書き方

```markdown
:::code {src="../../../../snippets/install.php" lines="1-8"}
:::
```

- ブロックの内容は空にします。Docara は `src` のファイルからコードを読み込みます。パスはページのディレクトリからの相対パスで、プロジェクトの中を指す必要があります。
- 言語とラベルはファイル名から自動で決まります。`lang` と `title` で指定することもできます。
- 抜粋の指定方法は `lines`、`region`、または `start_after` と `end_before` の組み合わせから 1 つだけ選びます。複数の方法を併用すると `MARKDOWN_CODE_OPTIONS_CONFLICT` でビルドが停止します。
- `highlight`、`numbers`、`focus`、`layout` は[通常のコードブロック](../code/)と同じように使えます。

## バリエーション

### ファイルの行を指定する

`lines` に 1 行（`4`）または範囲（`4-12`）を指定します。行番号は 1 から始まります。終了行が
ファイルの長さを超える場合は、末尾の行まで表示します。

### ファイルのリージョンを指定する

その言語のコメントでリージョンの開始と終了を示します。
`// #region build` と `// #endregion build` を使います。`# region build` と
`<!-- #region build -->` も使用できます。区切りを示すコメント行は抜粋に含まれません。

:::example {label="元の行番号を表示した build リージョン"}
```markdown
:::code {src="../../../../snippets/site-builder.php" region=build dedent=true numbers highlight=3}
:::
```
:::

`numbers` を指定すると元ファイルの行番号を表示します。`highlight` は抜粋の先頭を 1 行目として数えます。`dedent=true` は全行に共通するインデントを取り除きます。

### 区切り行の間を抜粋する

リージョンがない場合は、抜粋の前後にある行のテキストを指定できます。`start_after` と `end_before` を含む行は抜粋に含まれません。

:::example {label="区切り行の間を抜粋する"}
```markdown
:::code {src="../../../../snippets/site-builder.php" start_after="#region read" end_before="#endregion read"}
:::
```
:::

## 状態

### ビルド時の検証

Docara はビルド前にファイルを検証します。次の場合はビルドが停止します。

- パスが絶対パスか、プロジェクトのルートディレクトリの外を指しています。
- ファイルが存在しないか、ディレクトリまたはシンボリックリンクです。
- ファイルが 1 MiB を超えるか、UTF-8 ではありません。
- `lines` の書式が不正、終了行が開始行より前、または開始行が末尾を超えています。
- 指定したリージョン `region`、または区切り行 `start_after` と `end_before` が見つかりません。

各エラーコードと対処方法は、[ページのエラーリファレンス](/ja/reference/errors/content/#ファイルからのコード)でファイルから読み込むコードの項目を参照してください。

## アクセシビリティ

- 抜粋には通常のコードブロックと同じ表示と操作が適用されます。コピー、折り返し、変更行の表示も使えます。
- 既定のラベルはファイル名です。抜粋であることを明示するには、たとえば `title="install.php のインストール処理"` と指定します。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `src`（必須） | 文字列 | — | コードを読み込むプロジェクトファイルのパス。 |
| `lang` | 文字列 | `text` | 構文強調に使う言語。 |
| `lines` | 文字列 | — | ファイルの行範囲。例：`10-24`。 |
| `title` | 文字列 | — | コードの上のラベル。省略するとファイル名を使います。 |
| `highlight` | 文字列 | — | 強調表示する行。番号と範囲をコンマで区切ります。 |
| `numbers` | 文字列 | `false` | 行番号を表示します。`true` または最初の行番号を指定します。 |
| `focus` | 文字列 | — | 指定した行に焦点を当て、それ以外の行を薄く表示します。 |
| `layout` | `default`, `terminal` | `default` | `terminal` を指定するとターミナル風に表示します。 |
| `region` | 文字列 | — | コメント `#region` と `#endregion` で囲んだリージョンの名前。 |
| `start_after` | 文字列 | — | 抜粋の直前にある行のテキスト。 |
| `end_before` | 文字列 | — | 抜粋の直後にある行のテキスト。 |
| `dedent` | `true`, `false` | `false` | 抜粋の各行に共通するインデントを取り除きます。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [コード](../code/)
- [インタラクティブな例](../../blocks/example/)でプロジェクトの共有例を使う
- [プロジェクトファイル](/ja/start/project-files/)
