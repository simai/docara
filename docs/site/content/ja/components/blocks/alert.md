---
description: ヒント、警告、エラーを本文の中で目立たせる方法を説明します。
---

# アラート

アラートを使うと、ヒント、処理結果、警告、エラーなど、読み手に気づいてほしい情報を本文の中で強調できます。

## 使用例

:::example {label="アラート"}
```markdown
:::alert {type=info}
#### 補足情報

通常の手順で続けてください。
:::
```
:::

## 書き方

```markdown
:::alert {type=warning}
#### 状況を伝える短い見出し

何が起きたか、次に何をするかを説明します。
:::
```

- 最初の行には `##` から `#####` までの見出しを置き、状況を簡潔に伝えます。
- 見出しの後に説明や次の操作を書きます。本文がないとビルドは停止します。
- 1～2 行の短いメッセージなら見出しを省略できます。ページ全体のお知らせに適しています。

アラートは SIMAI Framework の `sf-alert` を使います。

## バリエーション

### 種類

`type` はメッセージの意味を指定します。色とアイコンもこの値に応じて変わります。

:::example {label="アラートの種類"}
```markdown
:::alert {type=clear}
#### お知らせ

対応は不要です。
:::

:::alert {type=info}
#### 補足情報

通常の手順で続けてください。
:::

:::alert {type=success}
#### 完了

ビルドの検証に成功しました。
:::

:::alert {type=warning}
#### 注意

公開前にパラメーターを確認してください。
:::

:::alert {type=danger}
#### 修正が必要です

設定の検証に失敗しました。
:::
```
:::

### 見出しなし

ドキュメントのバージョン、有効期限、重要な変更など、ページ全体に関わる短いお知らせは、見出しを省いてページの冒頭に置きます。

:::example {label="見出しのないアラート"}
```markdown
:::alert {type=warning variant=flat}
このバージョンへのセキュリティ修正の提供は終了しました。
:::
```
:::

以前は専用の `:::banner` ブロックを使っていました。現在もビルドできますが、`docara validate page` は見出しのないアラート（`MARKDOWN_PARAMETER_DEPRECATED`）への置き換えを推奨します。

### 外観

`variant` は強調の度合いを変えます。メッセージの意味は変わりません。

:::example {label="アラートの外観"}
```markdown
:::alert {type=info variant=default}
#### 塗りつぶし

ほとんどのアラートに適しています。
:::

:::alert {type=info variant=flat}
#### 影なし

控えめにメッセージを伝えるときに使います。
:::

:::alert {type=info variant=outlined}
#### 枠線

背景を塗りつぶさずに強調したい場合に使います。
:::
```
:::

## アクセシビリティ

- アラートは見出しを名前とする `status` 領域です。スクリーンリーダーは独立したブロックとして読み上げます。見出しのない `danger` のアラートには `alert` が付くため、すぐに読み上げられます。
- 種類は色だけでなく、アイコンと見出しでも伝わります。「注意」「修正が必要です」など、状況が分かる言葉を使ってください。
- アラートを続けて並べると、読み手が注意を払わなくなることがあります。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `type` | `clear`, `info`, `success`, `warning`, `danger` | `info` | メッセージの意味。`clear` は一般的な注記、`info` は情報、`success` は成功、`warning` は警告、`danger` は危険またはエラーを示します。 |
| `variant` | `default`, `flat`, `outlined` | `default` | 外観。`default` は塗りつぶし、`flat` は影なし、`outlined` は枠線です。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [折りたたみブロック](../details/)で補足説明を表示する
- [SIMAI Framework の ui.* コンポーネント](../../simai-framework/smart-ui/)のアラート `ui.alert`
