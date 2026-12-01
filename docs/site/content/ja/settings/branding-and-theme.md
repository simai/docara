---
description: ロゴ、サイト名、サブタイトル、ファビコン、Docara のクレジット表示を設定します。基準色から作る配色、ライト／ダークテーマ、ぼかし、角の丸みも調整できます。
tags: [ロゴ, logo, favicon, ファビコン, ブランド, テーマ, 配色]
---

# ブランドとテーマ

ブランドにはロゴ、表示名、任意のサブタイトル、ファビコンが含まれます。これらのファイルはプロジェクトが管理し、Docara の更新では置き換えられません。ヘッダーを生成するのは Smart コンポーネント `docara.brand` なので、設定に HTML、テンプレートパス、CSS クラスを書く必要はありません。テーマではサイトの配色と明暗のモードを設定します。

## ブランドのファイル

画像はルートにある `assets` ディレクトリに置きます。

```text
assets/
  logo.svg
  favicon.ico
```

`..`、バックスラッシュ、先頭の `/` を含まない相対パスを使います。シンボリックリンクは使えません。SVG には `viewBox` を指定すると、狭い画面でもサイズを調整できます。

使用できるのは 2 MiB 以下の SVG、PNG、JPG、WebP、ICO です。シンボリックリンク、予約済みディレクトリや出力先を指すパス、通常のロゴを伴わないダークテーマ用ロゴは、前回のビルドを消去する前に拒否されます。ファビコンには SVG、PNG、ICO を使用できます。

## docara.json の設定

ブランドを設定した最小構成のサイトファイルの全体です。

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "content_root": "content/ja",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ja",
  "base_url": "/",
  "branding": {
    "title": "Acme",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  }
}
```

`branding.title` は製品名であり、ホームへのリンクのアクセシブルな名前でもあります。
ロゴだけを表示するモードでも必須です。通常はライトテーマとダークテーマで同じ `branding.logo` を使います。暗い背景用のロゴを別に用意した場合だけ `logo_dark` を追加します。

`branding.mode` はブランドの配置を指定します。

| 値 | 表示する内容 | どのような場合に使うか |
| --- | --- | --- |
| `compact` | ロゴと名前を横一列に表示 | ドキュメント向けの推奨形式 |
| `full` | ロゴ、名前、任意のサブタイトル | サブタイトルに伝えるべき情報がある場合 |
| `logo` | ロゴのみ | 見分けやすいマークがある場合。スクリーンリーダーは `title` を利用可能 |
| `text` | ロゴなしで名前と任意のサブタイトルを表示 | ロゴマークがない場合 |

`logo` モードではヘッダーにロゴのみを表示し、名前は表示しません。
ホームへのリンクのアクセシブルな名前には引き続き `title` を使用します。ロゴは
`<img>` で表示するため、ダークテーマ用のファイルがあれば `logo_dark` で指定します。

文字を含む横長のロゴは、スマートフォンのヘッダーでは検索、言語選択、設定と並べると収まらない場合があります。`logo` モードでは `branding.logo_icon` に正方形のブランドマークなど文字を含まないアイコンを指定します。幅 456 px 未満では、ライト／ダークの両方でロゴをアイコンに切り替えます。`logo_icon` がなければボタンに重ならないようロゴを縮小します。幅 360 px 未満では他のボタンのスペースを確保するため、リポジトリへのリンクをヘッダーから隠します。

`branding.label` は「ドキュメント」「API」などの短い 2 行目のラベルです。
`full` と `text` でのみ表示されます。伝える情報がある場合に使用してください。`branding.size` の値は `small`、`medium`、`large` のいずれかです。SIMAI Framework のスケールでブランド領域全体のサイズを変え、ロゴの高さは 24、32、40 px になります。横長ロゴは縦横比を保ちます。長い名前は 1 行で省略表示し、ヘッダーのボタンに重ならないようにします。

ロゴのみを表示する例：

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "mode": "logo",
    "size": "medium"
  }
}
```

`header` はレイアウト領域です。既定では
システムセクション `docara.header` が Smart コンポーネント
`docara.brand` を呼び出します。コンポーネントには検証済みの `branding` を渡すため、
設定の JSON にロゴの HTML やテンプレートへのパスを書く必要はありません。

## 言語選択ボタン

多言語サイトでは、ヘッダー（スマートフォンではサイドパネル）に言語選択ボタンがあります。表示内容は次のファイルの `header.language.trigger` で設定します。
`docara.json`:

| 値 | ボタンの表示内容 |
| --- | --- |
| `code` | 言語アイコン、現在の言語コード、矢印。既定の表示 |
| `icon` | 言語アイコンのみ。隣の設定ボタンと同じ正方形 |
| `name` | 言語アイコンと「日本語」「English」などの言語名を、その言語による表記でリンクとして表示 |

```json
{
  "schema": "docara.site.v1",
  "header": {
    "language": {"trigger": "icon"}
  }
}
```

`code` と `icon` の幅は固定され、読み込み中もヘッダーの位置が変わりません。`name` の幅は言語名に合わせます。ヘッダーが狭いときにコードだけの表示になるのは `code` です。`icon` と `name` は表示内容を維持します。

## セクションのブランド

`content/api/section.json` でディレクトリとその配下のサブタイトルを変更できます。

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "label": "API Reference",
    "mode": "full"
  }
}
```

他のフィールドは `docara.json` から継承します。すべて変更する場合はオブジェクトの最初に `"$reset": true` を置き、必要な値を明示します。[継承とリセット](/ja/settings/levels-and-inheritance/#継承とリセットの例)を参照してください。

## Docara のクレジット表示

Docara は左メニューの下に高さ 14 px のロゴと短いクレジットを表示します。英語では「Made with」など、ページの言語に応じた文言を使います。行全体が
<https://docara.io/> へのリンクになり、同じタブで開きます。スクリーンリーダーが読み上げる
「Made with Docara」に相当する文言は、ツールチップにも表示されます。

ロゴはページ内に SVG として埋め込みます。薄い輪のある灰色の正方形と、行の文字色（`on-surface-variant`）を使った文字で構成されるため、ライト／ダーク両方のテーマで同じロゴを使えます。ポインターを重ねると文字のコントラストが上がり、正方形が赤くなります。

この行はメニューパネルの下端に固定され、細い線で区切られます。長いメニューをスクロールしても常に表示されます。狭い画面の「ナビゲーション」パネルではページツリーの下に配置し、左メニューのないランディングページでは表示しません。

サイト全体からクレジットを消すには `docara.json` に次を設定します。

```json
{
  "branding": {"credit": false}
}
```

クレジットとその上の線が消えます。`credit` の既定値は `true` です。サイト全体の設定なので、`section.json` や `*.page.json` に設定すると `BRANDING_CREDIT_SITE_ONLY` でビルドが停止します。読者用の設定パネルからは変更できません。

## ライト／ダークモード、密度、ぼかし、角の丸み

`settings` の設定は継承され、`section.json` と
`<page>.page.json` で上書きできます。各フィールドには次の値を指定できます。

```json
{
  "settings": {"theme": "system", "density": "normal", "modal_blur": "none", "ui_radius": "default"}
}
```

- `settings.theme` は `system`、`light`、`dark` のいずれかで、初回表示のモードを指定します。読者が[読者パネル](/ja/settings/reader-preferences/)で選ぶと、そちらが優先されます。
- `settings.density` は UI の密度（`normal` または `compact`）で、既定値は `normal` です。`compact` ではボタン、フィールド、メニュー、表、内部余白など、すべての SIMAI Framework コンポーネントが 1 段階小さくなります。情報量の多いページに適しています。Docara はページルートの Framework 属性 `data-sf-density="compact"` でこのモードを有効にするため、スクリプトがなくても機能します。読者は[読者パネル](/ja/settings/reader-preferences/)で別の密度を選べます。
- `settings.modal_blur` は検索や設定のダイアログ背後のぼかし（`none`、`small`、`medium`、`large`）です。既定の `none` は背景を暗くするだけで、ぼかしません。
- `settings.ui_radius` は Framework 共通トークン `--sf-radius--ui` を `default`、`medium`、`large` から選んで設定します。`default` は Framework の値（`--sf-radius-1/3`）を維持し、`medium` は `--sf-radius-1/2`、`large` は `--sf-radius-1` を指定します。変更するのは 1 トークンだけです。各コンポーネントは独自の変数を使い、その予備値として共通トークンを参照します。

ぼかしと角の丸みは著者が設定し、読者パネルには表示しません。任意の CSS は受け付けず、Framework がスタイルを生成します。

## 1 色からサイトの配色を作成する

`docara.json` の `theme` でサイトの基準色を指定すると、Docara が残りの色を生成します。

```json
{
  "theme": {"color": "#0a7d4f"}
}
```

ビルド時に SIMAI Framework のテーマジェネレーター（`SF.ThemePalette`、`sf-theme-generator` コンポーネントと同じ計算）へ色を渡します。プライマリ、セカンダリ、ターシャリ、ニュートラルの 4 パレットに各 16 階調、計 64 個の `--sf-<palette>-<tone>` 変数と、80 個の半透明色 `--sf-<palette>-<tone>--alfa-<n>` を加え、合計 144 変数を生成します。エラー、警告、成功、情報の色は Framework の固定色です。`--sf-primary`、`--sf-surface`、`--sf-outline` などのセマンティックカラーはテーマのパレットから取得するため、ボタン、リンク、背景、枠線がライト／ダーク両方で切り替わります。フレーム内のサンプルにも他のページトークンと一緒に適用されます。

- `color` は `#rgb` または `#rrggbb` を指定し、大文字と小文字は区別しません。`choices` がない場合は必須です。
- `hue`（0～360）と `chroma`（0～150）は色相と彩度で、`sf-theme-generator` の詳細設定と同じ任意のフィールドです。指定すると基準色から読み取った値に優先します。`sf-theme-generator` で選んだ色を保存する場合は、3 値すべてを `theme` に移します。`value` は `color` として保存し、`hue` と `chroma` も移します。
- `theme` を省略すると Framework 標準の色を使い、設定を追加する前のビルドとバイト単位で一致します。

パレットのメインの色調は、選んだ色と一致するとは限りません。ジェネレーターは色相と彩度を読み取り、独自の規則でパレットを構成します。`#0a7d4f` ではライトモードのメインカラー（`--sf-primary-40`）は `#006d44` です。

半透明色はコンテナの塗りつぶし、トーナルボタン、ホバー時や選択時の背景に使われるため、これらも基準色に従います。

サイト全体のテーマは `docara.json` だけで設定します。
`section.json` や個別ページでは指定しません。`settings.theme` は
ライト／ダークの選択に使い、`theme` は実際の色を指定します。

ビルドはテーマを 1 つの `_docara/docara-theme.<sha256>.css` ファイルとして公開し、各ページは初回表示用スタイルの後に読み込みます。ファイルへの参照と検証情報は
`resolved-page-plans.json` の `build.theme` セクションに記録します。`docara verify-static` は
ファイルが記録と一致し、階調と半透明色の変数だけを含み、各ページで読み込まれることを検証します。

### 読者が選べる配色

`theme.choices` を指定すると[読者パネル](/ja/settings/reader-preferences/#色)に
「色」の項目が追加されます。読者は「サイトの色」または用意した色を選びます。この選択は他の読書設定と同じように保存されます。

```json
{
  "theme": {
    "color": "#005bbe",
    "choices": [
      {"id": "forest", "color": "#2e7d32", "title": {"ja": "森", "en": "Forest"}},
      {"id": "brick", "color": "#c62828", "title": {"ja": "れんが", "en": "Brick"}}
    ]
  }
}
```

- `id` は英小文字で始まり、英小文字、数字、ハイフンを使用できます。`site` は「サイトの色」用の予約値です。
- `color`、`hue`、`chroma` は基準色と同じ指定方法です。
- `title` はメニューに表示する名前で、最大 40 文字の文字列か、サイトの各言語での名前を指定するオブジェクトです。ページの言語がなければ最初の名前を使います。
- 選択肢は 1～8 件です。

`choices` 以外に何も指定しないなら `color` を省略できます。この場合「サイトの色」は
Framework 標準の色になります。各選択肢はビルド時に同じジェネレーターで生成し、同じテーマファイルの `:root[data-docara-color="<id>"]` 配下に配置します。読者が選んだ値を初回描画前にページのルート属性へ設定します。
`choices` がないとメニューに「色」は表示されません。

エラー：

- `THEME_COLOR_INVALID` — `color` が `#rgb` でも `#rrggbb` でもありません。例：`"green"`、`"#0a7d4"`。
- `THEME_CHOICES_INVALID` — `choices` が空または 8 件を超えています。あるいは選択肢の `id`、`color`、`title` がない、`id` が重複している、`site` と同じ、形式が正しくないといった問題があります。
- `THEME_HUE_INVALID`、`THEME_CHROMA_INVALID` — 数値が範囲外です。
- `THEME_FRAMEWORK_UNSUPPORTED` — `simai-framework.lock.json` はテーマジェネレーターを含まない Framework リリースを指定しています。`vendor/simai/docara/stubs/portable/simai-framework.lock.json` に置き換えてください。
- `PORTABLE_INCREMENTAL_THEME_CHANGED` — 配色の変更後に単一ページだけを再ビルドしました（`build --page`）。他のページは古いテーマを参照するため、全体を再ビルドします。

## 検証

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

ヘッダー、ファビコン、ライトテーマ、ダークテーマを確認し、
`Ctrl+C` でプレビューを停止します。アセットが存在しない場合やプロジェクトの外を指す場合は、
前の出力を置き換える前にビルドが停止します。

## 関連項目

- [レイアウト領域](/ja/settings/layout-and-regions/) — レイアウト領域としてのヘッダー
- [読者パネル](/ja/settings/reader-preferences/) — 読者による表示モードの選択
- [branding、settings、theme のフィールド](/ja/reference/docara-json/#外観)
