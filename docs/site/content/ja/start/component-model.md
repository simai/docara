# コンポーネントの仕組み

ドキュメントページは通常の Markdown から書き始めます。独立した意味、パラメーター、状態、組み合わせの規則が必要な箇所だけコンポーネントを使います。どの形式も Markdown と設定から Recipe、完成した Composition Document、HTML の順に変換されます。Docara が Recipe を自動生成し、SIMAI Framework の共通ビルダーがページ構造を検証します。

Docara は Markdown を読むために型付きの `DocumentIr` を使います。完成したページの領域、セクション、ブロックを表すのは Composition Document です。ビルドの各段階は[アーキテクチャ](/ja/development/architecture/)を参照してください。

## 選び方

| 用途 | 使用するもの | 参照先 |
| --- | --- | --- |
| 見出し、段落、リンク、画像、リスト、引用、コード、表 | 通常の Markdown | [Markdown](/ja/authoring/markdown/) |
| 行内の短いラベル、ボタン風リンク、アイコン、キー入力 | Inline Docara | [コンポーネントカタログ](/ja/components/) |
| 独立した意味を持つまとまり | Docara のブロックコンポーネント | [コンポーネントカタログ](/ja/components/) |
| 制約のある複数の入れ子ブロック | Docara のコンテナー | [背景付きの帯](/ja/components/layout/surface/)と[グリッド](/ja/components/layout/grid/) |
| SIMAI Framework で検証済みの UI 部品 | Framework の Smart コンポーネント | [Framework コンポーネント](/ja/development/smart-components/#simai-framework-のコンポーネントを追加する) |
| 特定のプロジェクトで使うコンポーネント | プロジェクトの Smart コンポーネントまたはサイトシェルの拡張 | [開発者向け SDK](/ja/development/developer-sdk/) |

## 通常の Markdown

通常の Markdown を基本にしてください。見出し、テキスト、リンク、画像、リスト、引用、行内コード、コードブロック、表、脚注を記述できます。ページに生の HTML は書けません。書くとビルドは
`MARKDOWN_RAW_HTML_FORBIDDEN` で停止します。
対応する記法の一覧は[コンポーネントカタログ](/ja/components/)、詳しい書き方は [Markdown ガイド](/ja/authoring/markdown/)にあります。

## Docara のインラインコンポーネント

段落を分割せずに使えます。

```markdown
ビルドが :badge[完了]{variant=main scheme=success size=1/2} しました。
:kbd[⌘ K] を押すか、:button[カタログを開く]{href=/ja/components/ variant=link} を選びます。
```

`badge`、`button`、`icon`、`kbd` に対応しています。不明な名前やパラメーター、安全でない値は HTML 出力の前に拒否されます。

## Docara のブロックコンポーネント

ブロックコンポーネントはページ内で独立した領域を占めます。

```markdown
:::alert {type=warning variant=outlined}
#### 注意

公開前にパラメーターを確認してください。
:::
```

Docara は `:::` の後の名前を型付きコンポーネントのレジストリで検索します。各パラメーターとエラーの詳細は該当するコンポーネントのページにあります。

## コンテナーと構成

コンテナーが受け入れるのは、その定義に記載した子ブロックとスロットだけです。`min_children`、`max_children`、順序、入れ子の深さを検証します。`::::` のコロンの数は入れ子を記述するためのもので、ブロックの型や検証規則を変えません。

```markdown
::::grid {columns=2 gap=2}
:::card
### 最初のステップ

設定を確認します。
:::
:::card
### 次のステップ

ページをビルドします。
:::
::::
```

共通の背景を付けるには[背景付きの帯](/ja/components/layout/surface/)を使います。Hero、Showcase、Promo にはすでに同じ装飾があるため、さらに帯で囲む必要はありません。

## SIMAI Framework

Docara は、提供元が承認し、複数のホスト環境で検証した固定版の Smart コンポーネントのみを使用します。HTML の出力前に定義、ビュー、プリセット、スロット、テンプレート、アセット、ブラウザーでのハイドレーションを検証します。`supported` は明示的に承認されたコンポーネントだけの状態で、似た Framework コンポーネントに自動で適用されるわけではありません。

コンテナー構成の例では、子の `ui.list-item` を
`ui.dropdown` の `options` スロットに配置します。この呼び出しをビルドするには、サイトの
`simai-framework.lock.json` が両方のコンポーネントを許可している必要があります。このサイトで現在許可しているのは
`ui.button`、`ui.alert`、`ui.badge`、`ui.tag`、`ui.tooltip`、
`ui.avatar`、`ui.progress-bar`、`ui.reference-link`、`ui.button-copy` なので、ここではコードのみを示します。

```markdown
::::ui.dropdown {label="プラン"}
:::ui.list-item {slot=options type=text value=team label="チーム向け"}
:::
::::
```

## プロジェクトのコンポーネント

プロジェクト独自の Smart コンポーネントやサイトシェルの拡張は、許可されたプロジェクトディレクトリに置けます。設定で選べるのは承認された識別子だけです。コールバック、PHP クラス、任意のテンプレートやファイルへのパスは渡せません。ドライラン（`dry-run`）で予定する変更と入力ファイルのハッシュを記録し、プランとファイルが変更されていない場合だけ適用します。

実際の手順は [inspect → scaffold → validate → preview → test](/ja/development/developer-sdk/) を参照してください。

## 同じ意味には同じ名前

コンポーネント全体で、同じ役割のパラメーターは同じ名前を使います。

| パラメーター | 説明 |
| --- | --- |
| `type` | 情報、成功、警告、危険などの意味 |
| `variant` | 塗りつぶし、枠線、枠なしなどの外観 |
| `scheme` | SIMAI Framework のパレットの色 |
| `layout` | ブロック内の要素の配置 |
| `size` | SIMAI Framework 共通スケールのサイズ |
| `ratio` | `幅/高さ` の形式で表す縦横比（例：`16/9`） |
| `label` | スクリーンリーダー用の名前。画面に表示されない場合もあります |
| `title` | 画面に表示するタイトル |
| `caption` | キャプション |
| `href`, `src` | リンク先とファイルのアドレス |
| `open` | 最初からブロックを開くかどうか |
| `sync` | 連動して切り替えるブロックのグループ |
| `tone` | 背景のトーン |

`caption` と `sync` は新しいコンポーネントのために予約されています。

## 旧パラメーター名

パラメーター名は共通の用語に統一されています。旧名と旧値も現在は動作し、ページの外観は変わりません。ビルドは停止せず、残っている旧名の件数を 1 行で知らせます。`docara validate page <アドレス>` は各箇所について行番号、旧名、置き換え先を示します（コード `MARKDOWN_PARAMETER_DEPRECATED`）。旧名の削除は早くても次のマイナーバージョンです。

| コンポーネント | 変更前 | 変更後 |
| --- | --- | --- |
| [バッジ](/ja/components/inline/badge/)、[ボタン風リンク](/ja/components/inline/button/) | `type` | `variant` |
| [折りたたみブロック](/ja/components/blocks/details/)、[ステップ](/ja/components/blocks/steps/) | `view` | `layout` |
| [Hero](/ja/components/layout/hero/) | `variant` | `layout` |
| [ダウンロード](/ja/components/images-and-files/download/) | `name`, `size` | `title`, `file_size` |
| [埋め込みコンテンツ](/ja/components/images-and-files/embed/) | `title` | `label` |
| [出典付きの引用](/ja/authoring/markdown/) | `url` | `href` |
| 画像、[図とキャプション](/ja/components/images-and-files/figure/)、[画像付きテキスト](/ja/components/images-and-files/media/)、embed | `ratio=16x9` | `ratio=16/9` |
| [ロゴ](/ja/components/images-and-files/logos/) | `tone=normal` | `tone=default` |

図、画像付きテキスト、埋め込みコンテンツに指定できる縦横比は共通です。`1/1`、`4/3`、
`3/2`、`16/9`、`21/9` を使えます。

## ビルドが停止する場合

未知のコンポーネントやパラメーター、許可されていない子ブロックやスロット、個数、順序、深さの違反、閉じていない `:::`、名前空間の衝突、ハッシュの不一致でビルドは停止します。`..` やリンクを使ってプロジェクト外に出るパス、実行可能なパス、許可されていないパスも拒否されます。これらはテンプレート実行前に検証され、プレビューでも同じ規則が適用されます。
