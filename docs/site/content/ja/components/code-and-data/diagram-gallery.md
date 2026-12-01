---
description: "Docara がサポートする 22 種類の Mermaid 図を、表示結果、ソースコード、ドキュメントでの使用例とともに紹介します。"
tags: [Mermaid, 図, ダイアグラム, flowchart, gantt]
---

# ダイアグラムギャラリー

Docara に同梱された Mermaid 11.16 で描画できる図を紹介します。各例には短い説明、図、「Markdown」タブのソースコードがあります。自分のページにコピーして、ラベルを書き換えてください。

パラメーターとラベルの書き方は[ダイアグラム](/ja/components/code-and-data/diagram/)を参照してください。

## プロセスと動作

### フローチャート

`flowchart` は各ステップと条件分岐を表します。実行順序と各判断の
結果を確認できます。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ドキュメントページの公開"}
flowchart LR
  draft["Markdown の下書き"] --> build("サイトをビルド")
  build --> check{"検証に成功したか"}
  check -->|はい| publish["公開"]
  check -->|いいえ| fix["エラーを修正"]
  fix --> build
  publish --> reader(["読者がページを閲覧"])
:::
```
:::

### シーケンス図

`sequenceDiagram` は誰から誰へリクエストや応答が渡るかを順番に示します。
API のドキュメントに適しています。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="API でページ一覧を取得する"}
sequenceDiagram
  autonumber
  participant app as アプリ
  participant api as API
  participant db as データベース
  app->>api: GET /v1/pages?section=components
  api->>api: トークンを検証
  alt 有効なトークン
    api->>db: セクションのページを取得
    db-->>api: 30 件のレコード
    api-->>app: 200 OK とページ一覧
  else 期限切れのトークン
    api-->>app: 401 Unauthorized
  end
:::
```
:::

### 状態図

`stateDiagram-v2` はオブジェクトが取り得る状態と、状態の
遷移条件を示します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ページのライフサイクル"}
stateDiagram-v2
  state "レビュー中" as review
  state "要更新" as outdated
  [*] --> 下書き
  下書き --> review: レビュー依頼
  review --> 下書き: 修正依頼
  review --> 公開済み: 承認
  公開済み --> outdated: 新しいバージョン
  outdated --> 下書き: 更新中
  outdated --> [*]: ページを削除
:::
```
:::

### ユーザージャーニー

`journey` は利用者が経験するステップと各ステップでの体験を示します。
評価は 1～5 の範囲です。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="読み手が答えを見つけるまで"}
journey
  title 読み手が答えを見つけるまで
  section 検索
    ウェブで検索: 3: 読者
    ページを開く: 4: 読者
  section 閲覧
    例を見つける: 5: 読者
    ソースコードをコピー: 5: 読者
  section 利用
    自分のサイトに貼り付ける: 4: 読者, 著者
    サポートに問い合わせる: 2: 読者, サポート
:::
```
:::

## 構造とデータ

### クラス図

`classDiagram` はコードのクラス、そのフィールド、メソッド、クラス間の関係を示します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ページとコンポーネントのモデル"}
classDiagram
  class Section["セクション"] {
    +string title
    +pages() list~Page~
  }
  class Page["ページ"] {
    +string slug
    +string title
    +render() string
  }
  class Component["コンポーネント"] {
    <<interface>>
    +render(attributes) string
  }
  class Diagram["ダイアグラム"]
  class Example["例"]
  Section "1" o-- "*" Page : 含む
  Page ..> Component : 使用
  Component <|.. Diagram
  Component <|.. Example
:::
```
:::

### データモデル

`erDiagram` はエンティティとフィールド、および他のエンティティとの
対応関係の多重度を示します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ドキュメントサイトのデータモデル"}
erDiagram
  SITE["サイト"] {
    string base_url "サイトのアドレス"
    string locale "既定の言語"
  }
  SECTION["セクション"] {
    string title "メニュー名"
  }
  PAGE["ページ"] {
    string slug PK "ページのパス"
    string title "タイトル"
    int order "メニュー内の順番"
  }
  TAG["タグ"]
  EXAMPLE["例"]
  SITE ||--|{ SECTION : "区分する"
  SECTION ||--o{ PAGE : "含む"
  PAGE }o--o{ TAG : "持つ"
  PAGE ||--o{ EXAMPLE : "表示する"
:::
```
:::

### 要件

`requirementDiagram` は要件と、それを満たしたり検証したりする
要素を対応付けます。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ビルドの要件"}
requirementDiagram
  requirement offline_build {
    id: R1
    text: "オフラインでビルドできる"
    risk: medium
    verifymethod: test
  }
  performanceRequirement page_weight {
    id: R2
    text: "ページサイズが上限内である"
    risk: low
    verifymethod: analysis
  }
  element build_command {
    type: "コマンド"
    docref: "docara build"
  }
  element weight_check {
    type: "スクリプト"
    docref: "verify-page-weight.php"
  }
  build_command - satisfies -> offline_build
  weight_check - verifies -> page_weight
:::
```
:::

### マインドマップ

`mindmap` は中心となる概念から枝を伸ばし、トピックを整理します。セクションの設計や
ドキュメントの計画に役立ちます。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ドキュメントの構成"}
mindmap
  root((ドキュメント))
    はじめに
      インストール
      最初のサイト
    執筆
      Markdown
      コンポーネント
      ダイアグラム
    設定
      docara.json
      ナビゲーション
    ビルド
      検証
      公開
:::
```
:::

### ツリーマップ

`treemap-beta` は階層内の割合を長方形で表します。各長方形の
面積が値に比例します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ページ数で見るドキュメントの構成"}
treemap-beta
"ドキュメント"
    "コンポーネント": 31
    "リファレンス": 15
    "ガイド"
        "はじめに": 6
        "執筆": 8
        "ビルド": 8
        "設定": 8
        "開発": 8
    "例": 17
    "デモの結果": 14
:::
```
:::

### ブロック図

`block-beta` はブロックをグリッドに並べ、それぞれの位置関係を
表します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ドキュメントページのレイアウト"}
block-beta
  columns 3
  header["ヘッダーと検索"]:3
  nav["セクションメニュー"] article["記事"] toc["目次"]
  footer["フッター"]:3
:::
```
:::

### パケット図

`packet-beta` はパケットやレコードを構成するフィールドとビットを
バイナリ形式で示します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="TCP パケットのヘッダー"}
packet-beta
  title TCP ヘッダー
  0-15: "送信元ポート"
  16-31: "宛先ポート"
  32-63: "シーケンス番号"
  64-95: "確認応答番号"
  96-99: "長さ"
  100-103: "予約済み"
  104-111: "フラグ"
  112-127: "ウィンドウ"
  128-143: "チェックサム"
  144-159: "緊急ポインター"
:::
```
:::

## アーキテクチャ

### システムコンテキスト

`C4Context` はシステム、その利用者、外部システムを示します。C4 モデルの
最初のレベルに相当します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ドキュメントシステムのコンテキスト"}
C4Context
  title ドキュメントシステムのコンテキスト
  Person(author, "著者", "Markdown でページを執筆")
  Person(reader, "読者", "サイトで回答を検索")
  System(docara, "Docara", "静的サイトをビルド")
  System_Ext(git, "GitHub", "ソースコードを保管")
  System_Ext(hosting, "ホスティング", "ビルド済みのページを配信")
  Rel(author, git, "変更を送信")
  Rel(git, docara, "ビルドを開始")
  Rel(docara, hosting, "HTML を公開")
  Rel(reader, hosting, "ページを閲覧")
  UpdateLayoutConfig($c4ShapeInRow="3", $c4BoundaryInRow="1")
:::
```
:::

### サービス構成図

`architecture-beta` はクラウド、サーバー、ディスク、データベースなどのアイコンで、
サービスとグループを表します。日本語のラベルは二重引用符で囲みます。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ドキュメントサイトの構成"}
architecture-beta
  group site(cloud)["ドキュメントサイト"]
  service cdn(internet)["CDN"] in site
  service web(server)["ウェブサーバー"] in site
  service search(disk)["検索インデックス"] in site
  service builds(database)["ビルドの保管場所"] in site
  cdn:R --> L:web
  web:B --> T:search
  web:R --> L:builds
:::
```
:::

## 計画と履歴

### ガントチャート

`gantt` はタスクをカレンダーに配置し、期限、依存関係、
マイルストーンを示します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="公開計画"}
gantt
  title 公開計画
  dateFormat YYYY-MM-DD
  axisFormat %d.%m
  section 準備
    ページの棚卸し :done, audit, 2026-10-19, 3d
    図のギャラリー :active, gallery, after audit, 4d
  section 検証
    テストとビルド :tests, after gallery, 2d
    受け入れ確認 :crit, accept, after tests, 1d
  section リリース
    公開 :milestone, release, after accept, 0d
:::
```
:::

### タイムライン

`timeline` は出来事を時系列に並べます。バージョン履歴などに使えます。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="Docara 3 のバージョン"}
timeline
  title Docara 3 のバージョン
  section 10 月 14～18 日
    3.0 : Framework 配布物を同梱
    3.2 : サイトを軽量化
  section 10 月 19～21 日
    3.4 : ポータル向けビルド
    3.5 : 背景エフェクト
    3.6 : ページサイズの検証
  section 10 月 21～23 日
    3.7 : 404 ページ
    3.8 : エラーコードリファレンス
:::
```
:::

### Git のブランチ

`gitGraph` はブランチ、コミット、マージを示し、変更を取り込むまでの
流れを説明できます。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="Git での変更の流れ"}
gitGraph
  commit id: "3.8.0" tag: "v3.8.0"
  branch feature/gallery
  checkout feature/gallery
  commit id: "図のギャラリー"
  commit id: "Mermaid の検証"
  checkout main
  commit id: "検索の修正"
  merge feature/gallery id: "ブランチをマージ"
  commit id: "3.9.0" tag: "v3.9.0"
:::
```
:::

### カンバン

`kanban` はタスクを状態ごとの列に分けて表示します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ドキュメントのタスクボード"}
kanban
  todo[未着手]
    t1[設定ページの説明]
    t2[英語版トップページ]
  doing[作業中]
    t3[図のギャラリー]@{ assigned: '著者', priority: 'High' }
  review[レビュー中]
    t4[新しいロゴ]
  done[完了]
    t5[ページサイズの検証]
:::
```
:::

## グラフと比較

### 円グラフ

`pie` は全体に占める各項目の割合を示します。少数のカテゴリを比べるときに便利です。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="種類別のドキュメントページ数"}
pie showData
  title 種類別のページ数
  "ガイド" : 38
  "コンポーネント" : 31
  "例" : 31
  "リファレンス" : 15
:::
```
:::

### 軸を使うグラフ

`xychart-beta` は軸に沿って棒や折れ線を描きます。以下はサイトのページサイズを
全体の上限 4.5 MB と比較した例です。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ページサイズと全体の上限"}
xychart-beta
  title "ページサイズ（MB）"
  x-axis ["サイトの中央値", "アイコン", "図", "ギャラリー"]
  y-axis "メガバイト" 0 --> 8
  bar [2.75, 4.51, 6.35, 6.46]
  line [4.5, 4.5, 4.5, 4.5]
:::
```
:::

### 四象限図

`quadrantChart` は 2 つの軸を使って項目を 4 つのグループに分けます。
優先順位を決める際に役立ちます。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ドキュメントのタスクの優先順位"}
quadrantChart
  title タスクの優先順位
  x-axis 労力が少ない --> 労力が多い
  y-axis 効果が小さい --> 効果が大きい
  quadrant-1 計画する
  quadrant-2 今すぐ実行
  quadrant-3 時間があれば実行
  quadrant-4 対象外
  ページの説明: [0.2, 0.8]
  図のギャラリー: [0.45, 0.7]
  英語版: [0.85, 0.9]
  新しいアイコン: [0.3, 0.25]
  独自の描画エンジン: [0.9, 0.15]
:::
```
:::

### フロー

`sankey-beta` は量が段階ごとにどう分配されるかを示します。帯の幅は
値に比例します。フローのラベルにはラテン文字を使ってください。キリル文字のラベルには対応していません。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ビルド時のファイルの流れ"}
sankey-beta
Markdown pages,Build,118
Page settings,Build,118
Images,Build,40
Build,HTML pages,118
Build,Search index,118
Build,Assets,40
:::
```
:::

### レーダーチャート

`radar-beta` は共通の評価基準で複数の対象を比較します。

:::example {label="ダイアグラム"}
```markdown
:::diagram {engine=mermaid title="ドキュメントセクションの品質"}
radar-beta
  title セクションの品質
  axis complete["網羅性"], accuracy["正確さ"], examples["例"], navigation["ナビゲーション"], speed["速度"]
  curve components["コンポーネント"]{5, 4, 5, 4, 3}
  curve settings["設定"]{3, 5, 2, 4, 5}
  max 5
  min 0
:::
```
:::

## 関連項目

- [ダイアグラム](/ja/components/code-and-data/diagram/)
- [インタラクティブな例](/ja/components/blocks/example/)
- [数式](/ja/components/code-and-data/math/)
