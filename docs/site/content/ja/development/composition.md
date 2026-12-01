---
description: "Docara のインターフェースを構成するしくみ。レイアウトが領域を定義し、セクションがブロックを配置し、Smart コンポーネントが個々の要素を描画します。"
tags: [構成, デザイン, レイアウト, セクション, ブロック, atlas, プレビュー]
---

# インターフェースの構成

Docara はインターフェースを3つの階層で組み立てます。レイアウトがページの領域を定義し、セクションがその領域にブロックを配置し、Smart コンポーネントまたはビューが個々の要素を描画します。各階層は、レジストリで検証された定義をもとに設定できるため、別のテンプレートエンジンは必要ありません。

## 3つの階層

1. **レイアウト（layout）** がページの配置と領域名を定義します。
2. **セクション（section）** を対応する領域に置き、そのスロットにブロックを配置します。
3. **ブロック（block）**、Smart コンポーネント、またはビュー（view）が検証済みのデータを受け取り、共通のレジストリと `SmartComponentGateway` を通じて最終的な HTML を生成します。

ページの Markdown は構成とは別に解析され、メモリ上に型付きの文書（Document IR）が作成されます。`:::` フェンスの長さで構成の階層が決まることはありません。

検証済みの設定と解析済みの Markdown から共通の構成レシピ（Composition Recipe）が作成されます。SIMAI Framework の標準ビルダーは、レシピからページのツリーである Composition Document を生成します。Docara はこのツリーからレンダラーへの入力を復元し、HTML を生成します。この処理で執筆者のファイルを書き換えることはありません。

## ファイルからページができるまで

各段階は、それぞれ登録されたファイルで定義されます。

| 段階 | ファイルまたは定義元 | 役割 |
| --- | --- | --- |
| レイアウト | `resources/layouts/docara.docs.json` | 領域、各領域が必須かどうか、コンテナの幅 |
| レイアウトのツリー | `resources/views/layout.docara.docs.json` | 使用できる要素と領域の配置先 |
| 領域 | レイアウト定義の `header`、`sidebar`、`main`、`outline`、`footer` | 挿入位置を指定。コンポーネント ID によるコードの分岐は不要 |
| セクション | `resources/sections/docara.article.json`、`docara.header.json`、`docara.navigation.json`、`docara.outline.json`、`docara.shell.json` | 対応する領域と使用できるブロック |
| セクションのツリー | `resources/views/section.docara.article.json`、`section.docara.header.json`、`section.docara.shell.json` | 使用できるスロット |
| ブロック | `resources/blocks/content.document.json`、`content.markdown.json`、`content.smart.json`、`shell.element.json`、`shell.smart.json` | ブロックのデータスキーマと提供する機能 |
| Smart コンポーネント | Docara パッケージ、SIMAI Framework またはプロジェクト | パラメーター、ビュー、プリセット、スロット、アセット、ブラウザー上での動作 |
| ビュー | 登録済みのビュー、プリセットまたはテンプレート | 最終的な HTML、アセット、その出所 |
| 共通の外観 | `src/PortableSite/SurfacePresentation.php` | Surface、Hero、Showcase、Promo に共通する外枠 |

通常のドキュメントページが通る経路を示します。

```text
Markdown owner
  -> typed Document IR
  -> Layout docara.docs
  -> region main
  -> Section docara.article
  -> slot content
  -> Block content.document
  -> generated Composition Recipe
  -> Framework resolveRecipe
  -> Composition Document
  -> Docara renderer projection
  -> SmartComponentGateway when a Smart leaf is present
  -> registered View
  -> DeclarativePageRenderer: regions into the layout View Tree
  -> PageBuilder result
```

## 互換性の検証

Atlas はコンテナごとに、入れ子の規則を表す `allowed_children`、`slots`、`min_children`、`max_children`、`order`、`max_depth`、`depth_semantics` を表示します。`relative_subtree_root_level_1` の場合、各コンテナは自分自身を第1階層として数えます。

マークアップツリー（View Tree）に未知のノード種別、タグ、属性、ユーティリティ、領域またはスロットがあると、レジストリは登録前にその定義を拒否します。プロジェクトの設定で選択できるのは許可済みの ID だけです。クラス、コールバック関数、PHP コード、テンプレートのパスは指定できません。

### 外観を共有しても管理元は変わらない

Surface は執筆者のコンテンツを収めるコンテナです。Hero、Showcase、Promo はそれぞれ固有の役割を持つ型付きブロックです。管理元、状態、パラメーター、出所は各ブロック自身の定義から取得します。幅、コンテナ、背景からなる外枠はすべて、Surface の共通の不変な表示定義で組み立てます。これらのブロックを Surface で包むことはできません。ページ全体と `<head>` の管理は引き続きアプリケーションが担い、`DeclarativePageRenderer` がレイアウトのツリーに各領域を配置します。

## プロジェクトの Atlas

Atlas は、ページで使用できるレイアウト、セクション、ブロック、ビュー、バインディング、プリセットの一覧です。`docara atlas --json` で表示できます。生成元は許可された3つのレジストリ `DesignRegistry`、`SmartRegistry`、`BindingRegistry` に限られます。ビルド時には Atlas のフィンガープリントがビルドレシートに記録されます。Atlas はレジストリから生成されるため、定義元として直接編集することはできません。以下の一覧には現在の登録内容が自動的に反映されます。

:::atlas_index {kind=layout,section,block,view,binding,preset}
:::

## シェルの構成要素

`docs`、`site`、`landing` の各ページ形式は同じサイトシェルを使用します。形式ごとに登録済みの外観を切り替えますが、描画経路は共通です。

| インターフェース要素 | 担当 | 機能または表示形式 | プロジェクトで置き換え可能か |
| --- | --- | --- | --- |
| ロゴと名称 | `docara.branding` を通じた `docara.brand` | `full`、`compact`、`logo`、`text` | 許可されたブランド機能を通じて可能 |
| ヘッダーメニュー | `docara.navigation` | `header` | 可 |
| サイドバーのセクションツリー | `docara.navigation` | `tree` | 可 |
| モバイル向けのコンパクトメニュー | `docara.navigation` | `compact` | 可 |
| ページの目次 | `docara.toc` | バインディング `docara.outline` | 可 |
| 検索 | 登録済みの検索 Smart コンポーネント | シェルの検索機能 | 可 |
| パンくずリスト | 登録済みの Smart コンポーネント | 閲覧コンテキスト | 可 |
| 前後のページへのリンク | 登録済みの Smart コンポーネント | 閲覧コンテキスト | 可 |
| 閲覧設定 | `docara.preferences` | サイドパネル | 可 |
| フッター | パッケージまたはプロジェクトの Smart コンポーネント | フッター機能 | 可 |
| 文書全体（`<head>`、正規 URL、メタデータ、アセット一覧） | `PageBuilder` とアプリケーション | アプリケーションが管理 | 不可 |

`header`、`tree`、`compact` は、同じ `docara.navigation` の3つのビューです。`BindingRegistry` が機能とプロバイダーの定義をもとにビューを選択します。`SmartComponentGateway`、レンダラー、`DeclarativePageRenderer`、`PageBuilder` は共通です。`view` を省略した場合は従来の既定動作が維持されます。

プロジェクトの拡張で、正規 URL、言語メタデータ、ビルドレシート、検索やメニューの出所を上書きしたり、`<head>` の任意の部分を置き換えたりすることはできません。これらはアプリケーションが管理します。このため `verify-static` でサイトを検証でき、全体ビルドと単一ページのビルドで同じページが得られます。

## シェルのデータバインディング

`shell.smart` ブロックの `bind` フィールドで選択できるのは、登録済みのバインディングだけです。バインディングはページのデータを登録済みの Smart コンポーネントに接続します。PHP 関数やテンプレートのパスを指定する仕組みではありません。組み込みレジストリには次の3つがあります。

| ID | 対応する機能 | Smart コンポーネント |
| --- | --- | --- |
| `docara.branding` | `shell.brand` | `docara.brand` |
| `docara.navigation` | `shell.primary-navigation`、`shell.secondary-navigation` | `docara.navigation` |
| `docara.outline` | `shell.outline` | `docara.toc` |

バインディングの定義と出所は次のコマンドで確認できます。

```bash
docara list binding
docara inspect binding docara.navigation
docara schema binding
```

レイアウトの領域とセクションは、対応する機能を宣言します。未知のバインディングや互換性のない機能があると、描画の前にビルドが停止します。バインディングが管理するパラメーターを渡した場合や、パッケージの ID を置き換えようとした場合も同様です。プロジェクトの JSON では、クラス、関数、PHP ファイル、テンプレート、その他の任意のファイルへのパスを指定できません。

## プロジェクト独自のレイアウトとブロック

プロジェクトは `design/` ディレクトリに独自のレイアウト、セクション、ブロック、安全なマークアップツリーを追加できます。エンジンの変更は不要で、構成の順序も共通です。

```text
Layout → Region → Section → Slot → Block → Smart または安全な element
```

すべての定義は単一の `DesignRegistry` が読み込みます。組み込み ID はパッケージが所有し、プロジェクトの ID は `docara.json` で指定した名前空間に属します。

```json
{"smart":{"namespace":"project"}}
```

この設定では、プロジェクトの ID は `project.` で始めます。`docara.*`、`content.*`、`shell.*`、`ui.*` を置き換えることはできません。ID の重複、シンボリックリンク、ルート外を指すパス、未知の定義があるとビルドは停止します。

### ファイル

```text
design/
├── layouts/project.docs.json
├── sections/project.article.json
├── blocks/project.document.json
└── views/
    ├── layout.project.docs.json
    └── section.project.article.json
```

レイアウトでは、安全なマークアップツリー、領域とその既定値、文書の配置先を定義します。

```json
{
  "schema": "docara.layout.v1",
  "key": "project.docs",
  "default": false,
  "view": "layout.project.docs",
  "configuration": {
    "container": {"max": 7},
    "scrollbar": {"preset": "overlay"},
    "content": {"gap": 0}
  },
  "document": {
    "region": "stage",
    "section": "project.article",
    "slot": "content",
    "block": "project.document"
  },
  "regions": {
    "stage": {
      "required": true,
      "default_enabled": true,
      "default_sections": [],
      "section_types": ["content"]
    }
  },
  "assets": []
}
```

セクションは対応する領域、スロット、ブロックを宣言します。ブロックは登録済みの安全なレンダラー種別から1つを選択します。JSON に PHP、テンプレートのパス、関数、任意の HTML や CSS を指定することはできません。

プロジェクトのレイアウトを選択するには、継承した設定の該当部分をリセットします。

```json
{
  "layout": {
    "$reset": true,
    "key": "project.docs"
  }
}
```

## プロジェクトからシェルを拡張する

シェルに独自の要素を追加するには、許可された `design/` または `smart/` ディレクトリにデータファイルを用意し、使用が許可されたバインディング ID を参照します。エンジンの `src/` を変更する必要はありません。

1. `docara.json` でプロジェクトの名前空間を選択します。
2. `docara scaffold` でファイルを作成します。まず `--dry-run` を実行し、次にその計画のハッシュを指定して `--apply` を実行します。
3. 定義、スキーマ、名前空間、機能を検証します。
4. `docara atlas --json` で、その要素の `owner=project` と `support=project` を確認します。
5. 実際のページを対象に独立したプレビューを開き、結果を確認します。
6. その後、サイト全体をビルドします。

以下の場合はビルドが停止します。

- プロジェクトの ID がパッケージまたは SIMAI Framework の ID と重複する。
- 設定でバインディングが管理するパラメーターを上書きしようとしている。
- 機能、領域、スロットが使用中のものと競合する。
- パスがルート外を指す、シンボリックリンクやハードリンクを経由する、大文字小文字を区別しないと別のパスと一致する、または任意のファイルを参照する。
- シェルの拡張でページ全体または `<head>` を変更しようとしている。

スターターテンプレートには、小さなフッターの実装例があります。プロジェクトのセクションとブロックは、`footer` 領域で登録済みの `project.footer-links` のみを許可します。設定や Markdown から PHP ファイルやテンプレートのパスを指定することはありません。プロジェクトの通常の Smart コンポーネントプロバイダーがコンポーネント、ビュー、アセットを解決します。

フッターはシェルの一部として動作し、`project.install-builder` と `project.product-configurator` はページのコンテンツとして動作します。いずれも同じレジストリと `SmartComponentGateway` を経由します。このサイトで使用するプロジェクトの要素を以下に示します。

:::atlas_index {support=project}
:::

## プレビュー

プレビュー専用のレンダラーはありません。`PreviewKernel` は通常の `PortableSiteBuilder` を起動します。Markdown パーサー、`DesignRegistry`、`SmartComponentGateway`、レンダラー、アセット収集処理、`DeclarativePageRenderer`、`PageBuilder` はすべて通常のビルドと共通です。完成したページから指定の部分を取り出します。

### ページ全体の構成

:::internal_preview {size=tall title="領域を組み合わせたページ"}
[結果を開く](/ja/demonstrator-results/regions-composed/)
:::

### docs ビュー

:::internal_preview {size=tall title="docs ビュー"}
[結果を開く](/ja/demonstrator-results/preset-docs/)
:::

### landing ビュー

:::internal_preview {size=tall title="landing ビュー"}
[結果を開く](/ja/demonstrator-results/preset-landing/)
:::

### コマンド

`docara preview smart|region|layout|page` は指定した部分を `.docara-preview/output/<target>/` にビルドします。

```bash
docara preview page --page=/ja/components/blocks/alert/
docara preview layout --page=/ja/components/blocks/alert/
docara preview region --page=/ja/components/blocks/alert/ --selector=main
docara preview smart --page=/ja/components/blocks/alert/ --selector=ui.alert
```

自動処理で結果を利用する場合は `--json` を追加します。`--watch` は選択したページの依存先を監視します。対象には、その言語の UI ラベルと、実際に使用しているパッケージおよびプロジェクトのレイアウト、セクション、ブロック、Smart コンポーネント、テンプレート、アセットが含まれます。

```bash
docara preview region --page=/ja/components/blocks/alert/ --selector=main --watch
```

出力ディレクトリには次の3ファイルがあります。

- `artifact.html` は、選択した部分だけを含みます。
- `index.html` は通常のビルドと同じページで、ブラウザーでの確認に使います。
- `preview.json` は、アセット、出所、依存関係、ハッシュを記録します。

必要なローカルの CSS、JS、SIMAI Framework のファイル、ページのアセットも同じ場所に出力されます。`.docara-preview/output/<target>/` を HTTP で配信し、`index.html` を開いてください。通常のビルドレシートやほかのページはここにはコピーされません。プレビューは通常の `build_*` ディレクトリを上書きしません。

選択した部分で使用していないプロジェクトの Smart コンポーネントを変更しても、再ビルドは起きません。実際に使用しているプロジェクトまたはパッケージの要素内でファイルを変更・追加・削除すると、このページが1回再ビルドされます。`target_only=true` はこの動作と再ビルドの結果から導かれる値です。

### プレビューが公開サイトに含まれない理由

プレビューの出力は `.docara-preview/` に分離されます。レシートには `build.purpose=preview` が記録されているため、`verify-static` は `PREVIEW_BUILD_PURPOSE_FORBIDDEN` エラーで終了します。判定にはレシートそのものを使い、別のマーカーファイルには依存しません。公開には通常の全体ビルドが必要です。

## 検証

```bash
php vendor/bin/phpunit --filter 'DesignRegistryTest|ProjectDesignCompositionTest|PreviewKernelTest'
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
```

エンジンの PHP コードやスキーマの列挙値にプロジェクトの ID を追加しないでください。新しい実行可能なレンダラーや API が必要な場合は、プロジェクトの JSON とは別にプラットフォームを拡張します。

## 関連項目

- [レイアウトの領域](/ja/settings/layout-and-regions/) — サイトの執筆者による領域の設定
- [Smart コンポーネント](/ja/development/smart-components/) — コンポーネント定義、プロバイダー、ゲートウェイ
- [アーキテクチャ](/ja/development/architecture/) — Markdown から HTML までのビルド経路
- [開発者と AI エージェント向け SDK](/ja/development/developer-sdk/) — `inspect`、`schema`、`scaffold`、`preview` コマンド
- [用語集](/ja/reference/glossary/)
- [開発者向けの例](/ja/development/examples/)
