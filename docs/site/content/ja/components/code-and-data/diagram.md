---
description: Mermaid の図を本文に記載し、同梱の Mermaid を使ってブラウザーで描画します。フローチャートや各種グラフなどに対応しています。
---

# ダイアグラム

記事の中に Mermaid の定義を書き、ブラウザーで図として表示します。ソースが同じページにあるため、ドキュメントと一緒に変更をレビューできます。

## 使用例

:::example {label="フローチャート"}
```markdown
:::diagram {title="ドキュメントページの公開" label="Markdown の下書きをビルドします。検証に成功すれば公開し、失敗した場合は修正して再度ビルドします。"}
flowchart LR
  draft["Markdown の下書き"] --> build("サイトをビルド")
  build --> check{"検証に成功したか"}
  check -->|はい| publish["公開"]
  check -->|いいえ| fix["エラーを修正"]
  fix --> build
:::
```
:::

## 書き方

```markdown
:::diagram {title="図の内容を表すタイトル"}
flowchart LR
  A["最初のステップ"] --> B["次のステップ"]
:::
```

- Mermaid の構文で図を記述します。1 行目には `flowchart`、`sequenceDiagram`、`gantt` などの種類を書きます。
- 図が横に広がりすぎないよう、ラベルは短くします。
- Docara が対応する図の種類は、同梱の Mermaid 11.16 に準じます。

## バリエーション

### 図の種類

ブラウザーで 22 種類の描画を確認しています。すべての実例は[ダイアグラムギャラリー](../diagram-gallery/)にあります。

| 用途 | Mermaid の種類 |
| --- | --- |
| プロセスと動作 | `flowchart` は手順と分岐、`sequenceDiagram` は要求と応答、`stateDiagram-v2` は状態、`journey` はユーザージャーニーに使います。 |
| 構造とデータ | `classDiagram` はクラス、`erDiagram` はデータモデル、`requirementDiagram` は要件、`mindmap` はマインドマップ、`treemap-beta` は階層内の割合、`block-beta` はグリッド上のブロック、`packet-beta` はパケットのフィールドを表します。 |
| アーキテクチャ | `C4Context` はシステムのコンテキスト、`architecture-beta` はサービスとグループを示します。 |
| 計画と履歴 | `gantt` はカレンダー上のタスク、`timeline` は時系列、`gitGraph` は Git ブランチ、`kanban` はカンバンを表します。 |
| グラフと比較 | `pie` は割合、`xychart-beta` は棒や折れ線、`quadrantChart` は四象限、`sankey-beta` はフロー、`radar-beta` は複数の評価項目の比較に使います。 |

末尾が `-beta` の種類は Mermaid で実験的な機能とされています。将来のバージョンでは構文が変わる可能性があります。

:::example {label="シーケンス図"}
```markdown
:::diagram {title="API の呼び出し"}
sequenceDiagram
  participant app as アプリ
  participant api as API
  participant db as データベース
  app->>api: GET /v1/pages
  api->>db: ページを取得
  db-->>api: レコード一覧
  api-->>app: 200 OK
:::
```
:::

:::example {label="状態図"}
```markdown
:::diagram {title="ページのライフサイクル"}
stateDiagram-v2
  state "レビュー中" as review
  [*] --> 下書き
  下書き --> review: レビュー依頼
  review --> 下書き: 修正依頼
  review --> 公開済み: 承認
  公開済み --> [*]
:::
```
:::

### キリル文字を使うラベル

- **`sankey-beta` はキリル文字のラベルに対応していません。** 引用符で囲んでも使えないため、フローのラベルにはラテン文字を使います。
- **`architecture-beta` と `xychart-beta` では、キリル文字を含むラベルに二重引用符が必要です。** 日本語ラベルも同じように書けます。例：`service web(server)["ウェブサーバー"]`、`x-axis ["開始", "アイコン"]`。
- **`erDiagram` では、画面に表示するエンティティ名に別名を使います。** 関係の定義にはラテン文字の識別子を指定します。

:::example {label="データモデル"}
```markdown
:::diagram {title="サイトのデータモデル"}
erDiagram
  SECTION["セクション"] {
    string title "メニュー名"
  }
  PAGE["ページ"] {
    string slug PK "ページのパス"
    string title "タイトル"
  }
  SECTION ||--o{ PAGE : "含む"
:::
```
:::

## 状態

### 図の描画方法

Docara は図のソースをテキストとしてページに出力し、外部 CDN を使わずに同梱の Mermaid を読み込みます。図がないページでは読み込みません。サイトのビルドにも、図を使うページがある場合にだけ含めます。Mermaid のサイズは約 3.6 MB で、図がいくつあっても 1 ページにつき 1 回だけ読み込みます。

### JavaScript が無効な場合と構文エラー

スクリプトが無効な場合はソースを表示します。Mermaid が図を解釈できない場合もソースは残り、ブロックに次の属性が付きます。
`data-docara-render-error="diagram"`.

### 制限事項

- **図内のリンクとクリックハンドラーは無効です。** Mermaid は厳格なセキュリティモードで動作し、`click` と `href` を無視します。リンクは図のそばの本文に置いてください。
- **ZenUML は同梱されていません。** `zenuml` の図は描画されません。

## アクセシビリティ

- 図は画像として扱われます。スクリーンリーダーは `label` を読み上げ、省略時は `title` のタイトルを使います。`label` には図が何を示すかを短く書きます。

```markdown
:::diagram {title="ビルドの工程" label="ソースからレシピを作り、構成ドキュメントに変換してから HTML を生成します。"}
graph LR
  原本 --> レシピ --> ドキュメント --> HTML
:::
```

- `title` を省略すると、ロシア語では「図」に相当する語、それ以外の言語では「Diagram」という汎用タイトルになります。`label` を空にすると `MARKDOWN_DIAGRAM_LABEL_EMPTY` でビルドが停止します。
- 図のソースは直接ブロックに書きます。```` ```mermaid ```` で囲むと `MARKDOWN_DIAGRAM_SOURCE_FENCED` でビルドが停止します。
- 複雑な図では、手順と主な判断を本文でも説明してください。図は説明を補足します。
- 色を見分けなくても意味が伝わるように、ノードと矢印にラベルを付けます。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `engine` | `mermaid` | `mermaid` | 図の描画エンジン。現在は Mermaid に対応しています。 |
| `title` | 文字列 | `Diagram` | 図の上に表示され、アクセシブルな名前にも使われるタイトル。 |
| `label` | 文字列 | — | 図の内容を伝えるスクリーンリーダー用の代替テキスト。省略時は `title` のタイトルを読み上げます。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [ダイアグラムギャラリー](../diagram-gallery/)
- [インタラクティブな例](../../blocks/example/)
- [数式](../math/)
- [図とキャプション](../../images-and-files/figure/)
