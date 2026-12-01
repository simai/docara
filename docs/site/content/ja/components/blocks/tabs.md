---
description: 同等の選択肢をタブにまとめ、マウスまたはキーボードで切り替えられるようにします。
---

# タブ

OS 別のコマンド、インストール方法、言語別のコードなど、同じ目的を持つ選択肢をまとめます。ページから離れずに切り替えられます。

## 使用例

:::example {label="タブ"}
````markdown
:::tabs {sync=install default="アーカイブ"}
### Composer

```bash
composer create-project simai/docara my-docs
```

### アーカイブ

アーカイブをダウンロードし、空のディレクトリに展開します。

### 結果

生成したサイトはビルド用ディレクトリに配置されます。
:::
````
:::

## 書き方

```markdown
:::tabs
### 最初のタブのラベル

最初のタブの内容。

### 2 番目のタブのラベル

2 番目のタブの内容。
:::
```

- 各タブの先頭に `###` 見出しを置きます。これがタブのラベルになるので、短い名前を使います。
- タブは 2 つ以上用意します。それぞれにテキスト、リスト、リンク、コードなどの Markdown コンテンツを入れてください。

このブロックは SIMAI Framework の Smart タブ（`sf-tabs`、下線付き）を使います。見出しがタブになり、各見出しの内容がパネルになります。

## 最初に開くタブ

既定では最初のタブが開きます。別のタブを開くには、`default` にラベルまたはその名前（ラベルを小文字にし、空白や記号をハイフンに置き換えたもの）を指定します。

```markdown
:::tabs {default=linux}
### macOS

brew install docara

### Linux

apt install docara
:::
```

該当するタブがない場合、ビルドは
`MARKDOWN_TABS_DEFAULT_NOT_FOUND` で停止し、利用できる名前を表示します。

## 連動するタブ

`sync` はタブグループの名前です。同じ名前のグループは連動して切り替わり、ページ間でも選択を保持します。たとえばガイドの冒頭で Linux を選ぶと、その後のページでも Linux が選ばれます。

```markdown
:::tabs {sync=os}
### macOS

brew install docara

### Linux

apt install docara
:::
```

- 英小文字、数字、ハイフンを使い、32 文字以内にします。
- 連動には位置ではなくタブ名を使います。グループごとに選択肢が違っていても、名前が一致するタブを同期します。
- 選択はブラウザー（`localStorage`）に保存されます。保存済みの選択がない場合は、マークアップで指定したタブを開きます。

## バリエーション

既定は下線付き（`variant=underline`）です。`variant=pills` は SIMAI Framework の角丸セレクターを使います。トップページやランディングページでデモを切り替える場合に便利です。

タブには例、コード、図、アラートを入れられます。タブブロックをコロン 4 個（`::::tabs`）で開き、`::::` で閉じると、内側の `:::` が外側を閉じてしまうのを防げます。非表示のタブにある例は、そのタブを開いたときに読み込みます。

::::tabs {variant=pills}
### ボタン

:::example {label=ボタン}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">保存</span></button>
```
:::

### テキスト

:::example {label=テキスト}
```markdown
**完了。** サイトのビルドと検証が完了しました。
```
:::
::::

このブロックのソースコード：

~~~markdown
::::tabs {variant=pills}
### ボタン

:::example {label=ボタン}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">保存</span></button>
```
:::

### テキスト

:::example {label=テキスト}
```markdown
**完了。** サイトのビルドと検証が完了しました。
```
:::
::::
~~~

## 状態

### 選択中のタブ

ページを開くと最初のタブ、または `default` で指定したタブが表示されます。連動するグループでは保存済みの選択を復元します。スクリプトを読み込む前から内容が見えるので、主な情報は最初のタブに置きます。

## アクセシビリティ

- グループはタブリスト（`tablist`）です。Tab で選択中のタブに移動し、左右の矢印キーで切り替えられます。Home と End は先頭と末尾を選択します。
- 各タブは対応するパネルに関連付けられ、スクリーンリーダーはどのタブが選択中かを伝えます。
- スクリプトを無効にしている場合、各パネルはラベル付きで順に表示されます。
- 一連の手順を複数のタブに分けると、同時に 1 つしか見えません。順序がある場合は[ステップ](../steps/)を使ってください。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `sync` | 文字列 | — | グループ名。同名のグループはタブが同時に切り替わり、ページ間で選択を保持します。 |
| `default` | 文字列 | — | 初期表示するタブ。ラベルまたはその小文字表記を指定します。空白と記号はハイフンに置き換えます。 |
| `variant` | `underline`, `pills` | `underline` | タブの外観。下線または角丸セレクターを選べます。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [ステップ](../steps/)で順番のある手順を示す
- [コード](../../code-and-data/code/)をタブ内に配置する
- [インタラクティブな例](../example/)で結果とソースコードを並べる
