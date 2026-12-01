---
description: "docs と landing の違い、幅、余白、スクロールバー、5 つのレイアウト領域（header、sidebar、main、outline、footer）を解説します。"
tags: [レイアウト, layout, 領域, リージョン, preset, ランディングページ, 幅]
---

# レイアウト領域

レイアウトはページの種類、グリッドの幅、スクロールバー、ページを構成する領域を定義します。すべて JSON データで指定し、描画前にスキーマで検証します。

## 2 種類のページ

同じコンテンツ形式で 2 種類のページ（`preset`）を作成できます。

| 外観 | どのような場合に使うか | 読者に表示されるもの |
| --- | --- | --- |
| `docs` | ガイド、リファレンス、ナレッジベース | メニュー、パンくずリスト、ページの目次、前後のページへのリンク |
| `landing` | 製品のホームページや特定の用途に絞った入口 | ドキュメントメニューのないコンテンツ |

どちらも同じ Markdown、JSON、Framework ロックファイル、セキュリティ規則を使います。種類は `docara.json`、`section.json`、
または `<page>.page.json` の `preset` フィールドで指定します。

## ドキュメントページの構成例

`content/guides/install.md` を作成し、隣に次のファイルを置きます。
`content/guides/install.page.json`:

```json
{
  "schema": "docara.page.v1",
  "title": "インストール",
  "description": "プロジェクトをゼロからインストールする手順。",
  "preset": "docs",
  "layout": { "container": { "max": 6 } },
  "navigation": { "order": 20 },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 3,
    "previous_next": true
  }
}
```

サイトをビルドし、ページがメニューに表示されて親階層が展開されること、パンくずリストからセクション概要へ移動できること、目次に H2 と H3 があることを確認します。

## ランディングページの構成例

`content/landing.md` と対応する設定ファイルを作成します。

```json
{
  "schema": "docara.page.v1",
  "title": "ランディングページ",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true },
  "search": { "enabled": false, "indexed": false }
}
```

本文は Markdown で記述し、構成にはランディングページ用のブロックを使います。

- [hero](/ja/components/layout/hero/) は全幅のヒーローを表示します。
- [grid](/ja/components/layout/grid/) と [card](/ja/components/layout/card/) を組み合わせると、専用コンポーネントを追加せずに機能を横並びに紹介できます。
- [figure](/ja/components/images-and-files/figure/) または [media](/ja/components/images-and-files/media/) で製品のスクリーンショットを表示します。
- [logos](/ja/components/images-and-files/logos/) で参加企業や顧客のロゴを表示します。
- 見出しなしの [alert](/ja/components/blocks/alert/) に [button](/ja/components/inline/button/) を置くと、ページの最後に次の操作を案内できます。

通常の見出し、本文、コードは内側のコンテナに収まります。landing 領域の全幅を使うのは登録済みの全幅ブロックだけです。負のマージン、CSS クラス、メディアサイズを著者が追加する必要はありません。

特長、成果、行動を促す既成ブロックは[ランディングページのブロック](/ja/components/layout/landing-blocks/)を参照してください。[このドキュメントのホームページを開く](/ja/)。

## 両方の構成を確認する

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

HTTP で `/guides/install/` と `/landing/` を確認し、`Ctrl+C` を押します。

## 幅、余白、スクロールバー

```json
{"layout":{"key":"docara.docs","container":{"max":7},"scrollbar":{"preset":"overlay"},"content":{"gap":0}}}
```

- `layout.key` は登録済みレイアウトを選択します。現在は `docara.docs` が利用できます。テンプレート、ファイル、クラスを直接指定することはできません。
- `layout.container.max` は `1..8` の整数です。Docara はこれを SIMAI Framework のクラス `max-container-N` に変換します。実際の幅は Framework のトークンを参照し、Docara の CSS では重複定義しません。多くのサイトには `7` が適しています。値を小さくするとグリッド全体が狭く、大きくすると広くなります。ヘッダー、ドキュメントのグリッド、フッター、全幅ランディングブロックの内側は同じグリッドに揃います。
- `layout.content.gap` は記事内で隣り合うブロックの間隔を SIMAI Framework の `gap-0..gap-8` スケールで指定します。通常のドキュメントでは `0` を選びます。記事を通常のブロックフローに保つため、見出し、段落、リストなどの縦マージンは CSS 標準の規則で相殺され、要素ごとの自然な間隔を維持できます。`1..8` は、ランディングページのようにブロックを任意の間隔で縦に並べたい場合に使います。
- `layout.scrollbar.preset` は左メニューとページ目次のスクロールバーを設定します。

左のツリーとページ目次は、固定バージョンの SIMAI Framework の `sf-scrollbar` コンポーネントでスクロールバーを表示します。

| モード | 動作 |
| --- | --- |
| `overlay` | 既定。細いバーがスクロール時に表示され、ホバー時に広がり、操作が止まると消えます。グリッドの幅は変わりません。 |
| `persistent` | 同じ細いバーを常時表示します。 |
| `standard` | ブラウザーと OS の標準スクロールバーを使います。 |
| `hidden` | バーを隠します。本文のスクロールは可能です。 |

`layout.scrollbar` がない場合は `overlay` を使います。設定はセクションから継承でき、個別のページで上書きできます。色、幅、ホバー、ドラッグ、自動非表示までの時間、キーボードでのスクロール、`ltr/rtl` 方向の処理は Framework が提供します。プロジェクトの CSS で上書きしません。

配色、ぼかし、角の丸みについては[ブランドとテーマ](/ja/settings/branding-and-theme/#ライト-ダークモード-密度-ぼかし-角の丸み)を参照してください。

## 5 つの領域

`docara.docs` レイアウトは名前のある 5 つの領域で構成されます。

| 領域 | 既定の内容 | 必須 |
| --- | --- | :---: |
| `header` | ブランドとホームへのリンク | — |
| `sidebar` | 多階層メニュー | — |
| `main` | 現在のページの Markdown | ✓ |
| `outline` | ページ目次（H2～H6 へのリンク） | — |
| `footer` | 空 | — |

`sidebar` と `outline` はセマンティックな `aside` 要素で出力します。`outline` は
右側の領域の固定された技術名です。画面上は「ページの目次」と表示します。`aside` という別の領域はありません。

## 領域の有効化と無効化

特定のページで左メニューと右の目次を非表示にするには、そのページの設定ファイルに次を追加します。

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "sidebar": { "enabled": false },
      "outline": { "enabled": false }
    }
  }
}
```

ヘッダーと本文が残り、2 つの `aside` とモバイルメニューボタンは HTML から除かれます。[動作例とソースファイルを見る](/ja/examples/regions-disabled/)。

設定を記述できるファイル：

- `docara.json` — サイト全体に適用
- `section.json` — セクションとその配下に適用
- `<page>.page.json` — 隣の Markdown ページだけに適用

下位の階層は明示した領域だけを変更します。

[開発者向けの例](/ja/development/examples/)では領域の有効化、シェルの構成、継承、2 種類のページ、Smart コンポーネントを比較できます。すべて実際のサイトと同じジェネレーターでビルドしたものです。

## 領域の構成要素

詳細な記述形式では、SIMAI の商用パッケージと同じ構成順序を使います。

```text
Page -> Region -> Section -> Block -> Smart
```

標準の左ナビゲーションの記述例：

```json
{
  "layout": {
    "regions": {
      "sidebar": {
        "enabled": true,
        "sections": [
          {
            "id": "docs-navigation",
            "section": "docara.navigation"
          }
        ]
      }
    }
  }
}
```

標準セクションに記述するのは固定のインスタンス ID と登録済みセクションへの参照だけです。スロット、`shell.smart` ブロック、Smart コンポーネント、
`maximum_depth`、データのバインドは
`resources/sections/docara.navigation.json` の定義に含まれ、
各ページにコピーする必要はありません。

| 領域 | セクション | Smart コンポーネント | データ |
| --- | --- | --- | --- |
| `header` | `docara.header` | `docara.brand` | `docara.branding` |
| `sidebar` | `docara.navigation` | `docara.navigation` | `docara.navigation` |
| `outline` | `docara.outline` | `docara.toc` | `docara.outline` |

セクションは領域を構成する登録済みのレシピです。Smart コンポーネントはマニフェスト、props、ビュー、テンプレート、アセット、利用可否の状態を持つ独立した UI 要素です。ブランドの場合、`docara.header` はセクション名、コンポーネント名は `docara.brand` です。ページ目次も同様にセクション名は `docara.outline`、コンポーネント名は `docara.toc` です。

標準セクションに指定と異なる組み合わせを使うと、ビルド時に拒否されます。

## 独自の領域構成

独自の内容を配置するには、登録済みセクション
`docara.shell` を使います。固定したブロック ID、検証済みの SIMAI Framework のユーティリティ、
次の 2 種類の呼び出しを指定できます。

- `shell.element` — テキストを含む安全なセマンティック要素 1 つ。`a` にはローカルの `href` を指定できます。
- `shell.smart` — 登録済みの Smart コンポーネント。props は対応するマニフェストで検証します。シェルのデータを読む場合、`bind` は型付きの `BindingRegistry` から選び、対象領域が許可する機能と一致させます。

最小構成のフッター：

```json
{
  "layout": {
    "regions": {
      "footer": {
        "enabled": true,
        "sections": [
          {
            "id": "site-footer",
            "section": "docara.shell",
            "utilities": ["flex", "flex-col", "gap-1"],
            "blocks": [
              {
                "id": "copyright",
                "block": "shell.element",
                "slot": "content",
                "element": {
                  "tag": "p",
                  "text": "Docara — コードとしてのドキュメント。",
                  "utilities": ["m-0"]
                }
              }
            ]
          }
        ]
      }
    }
  }
}
```

カラム端からパーツまでの余白は Docara が設定します。左カラムでは本文がメニュー項目、右カラムでは目次の位置に揃い、境界線に重なりません。フッターには区切り線と上下の余白が付きます。ユーティリティはパーツ内の要素の配置にだけ必要です。

HTML を直接記述する仕組みではありません。許可されたタグ、テキスト、ローカルリンク、固定した Framework のユーティリティから選択します。PHP、Blade、生の HTML、イベントハンドラー、JavaScript URL、style/class 文字列、コールバック、テンプレートパスは指定できません。

利用できるユーティリティは `resources/framework/view-utilities.json` にあります。たとえばページ背景用の `bg-surface-page` や、
下側の境界線を引く `border-bottom-1 border-bottom-solid` などの SIMAI Framework のクラスです。旧名称の
`surface-0`、`bg-surface-0`、`border-bottom` は Framework では廃止されていますが、
Docara は引き続き受け付けます。ページには対応する Framework のクラスを出力し、置き換えをページプランの `deprecated_utilities` に記録します。新しいファイルでは Framework の名称を使用してください。

ナビゲーションには 3 種類の登録済み表示バリアントがあります。
`header`、`tree`、`compact` です。すべて同じ `docara.navigation` に属し、
同じ Gateway を通ります。対応するセクション内でのブロックの例：

```json
{
  "id": "navigation",
  "block": "shell.smart",
  "slot": "content",
  "smart": "docara.navigation",
  "view": "compact",
  "bind": "docara.navigation",
  "props": {"maximum_depth": 4}
}
```

`items`、`label`、`expand_label`、`collapse_label`、
`contains_current_label` はバインドから取得するフィールドです。直接指定しないでください。

ソースを確認できる例：

- [ブランド付きヘッダー](/ja/examples/region-header/)
- [ブロックを追加したサイドバー](/ja/examples/region-sidebar/)
- [目次と Alert のある右カラム](/ja/examples/region-aside/)
- [安全な要素で作るフッター](/ja/examples/region-footer/)

### フッターにコンポーネントセットの情報を表示する

SIMAI View のようなコンポーネントセットのドキュメントでは、各ページのフッターにセット名、リリース、必要な SIMAI Framework、ライセンス、ソースとバージョン履歴へのリンクを表示します。`shell.set-passport` ブロックが、`set.json` のセット定義とパッケージの検証記録からビルドのたびに生成します。参照先は
`simai-framework.lock.json` で固定します。セットを更新すると、
表示内容も更新されます。

```json
{
  "id": "set",
  "block": "shell.set-passport",
  "slot": "content",
  "package": "view",
  "history": "/ja/guide/history/"
}
```

- `package` はロックファイルの `package_projections` にあるセット名です。パッケージはセットであることを示す `set.json` を含む必要があります。
- `history` は任意です。バージョン履歴ページへのサイトルート相対 URL を指定します。

`set.json` にリリース番号がなければ、「SIMAI View、ビルド 4d70706」のように短いビルドコードを表示します。ソースへのリンク先はセット定義にある GitHub リポジトリです。Docara がフッターに自動で追加する外部リンクはこれだけです。ブロックを置けるのは
`footer` 領域のみです。文言は `lang.json` の `set.*` キーで設定します（
[`lang.json` リファレンス](/ja/reference/lang-json/)を参照）。

## マークアップの生成

レイアウトとセクションは、登録済みの安全な View Tree を参照します。

```text
Layout View Tree -> Region
Section View Tree -> Slot -> Block -> Smart
```

View Tree の格納先は `resources/views/*.json` です。限定されたセマンティックタグ、安全な属性、固定した SIMAI Framework のユーティリティだけを扱います。未知のクラスやタグ、領域やスロットの重複はビルドエラーになります。複雑な末端の表示要素で Blade を使えるのは Docara の内部レジストリ経由のみで、著者のファイルから Blade へのパスを指定することはできません。

## 無効にできないもの

`docara.docs` では `main` が必須です。
`layout.regions.main.enabled: false` を設定すると、ビルドは次のエラーで停止します。
`DECLARATIVE_REQUIRED_REGION_DISABLED`.

異なる構成が必要なら、既存レイアウトの仕様を変更せず別のレイアウトを登録します。

## 継承と値の出所

`sections` は配列です。下位の配列は継承した配列全体を置き換えます。
`enabled` の一部を変更しても、継承したセクション一覧は変わりません。セクション ID とブロック ID は一意で、配列の順序が維持されます。[リセットを使う 3 階層の例](/ja/examples/composition-inheritance/)で `docara.json → section.json → page.page.json` の結果を確認できます。

最終的な設定と各値を定義したファイルは次にあります。

```text
build_<environment>.docara/resolved-page-plans.json
```

`configuration.layout.regions` と、それに対応する次の形式のポインターを
確認します：`/layout/regions/sidebar/enabled`（`provenance` 内）。

:::ui.alert
{"type":"info","title":"領域の構成はデータで決まります","supporting-text":"コンパイラは検証済みのレイアウト仕様を受け取り、ヘッダー、サイドバー、目次をその定義に従って生成します。"}
:::

領域と互換性のあるセクション、スロット、ブロックは[インターフェースの構成](/ja/development/composition/)を参照してください。未定義の領域、非互換のセクションやブロック、無効な View Tree ユーティリティ、安全でないパスは描画前に拒否されます。

## 関連項目

- [領域の継承](/ja/settings/levels-and-inheritance/#レイアウト領域)
- [Smart コンポーネント](/ja/development/smart-components/) — ヘッダー、メニュー、目次のコンポーネントの仕組み
- [ヘッダー、メニュー、目次の動作例](/ja/examples/regions-composed/)
