---
description: "content/<locale>/lang.json に設定する検索、目次、コピー、ナビゲーション、アクセシビリティのラベルと既定値の一覧。"
tags: [lang-json, labels, translation, interface, i18n]
---

# lang.json のインターフェース文字列

各言語で繰り返し使うラベルは、`content/<locale>/lang.json` にまとめます。検索、目次、コピーボタン、ナビゲーション、スクリーンリーダー向けのラベルが対象です。ページの本文とコンポーネントの説明は Markdown に記述します。

## `lang.json` を作成する

日本語の例（`content/ja/lang.json`）：

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "ドキュメントを検索"
  },
  "code": {
    "copy": "コピー",
    "copied": "コピーしました"
  }
}
```

最上位に指定できるグループは `resources/schemas/lang.schema.json` に定義されています。`accessibility`、`atlas`、`blocks`、`code`、`common`、`copy`、`effects`、`error`、`examples`、`language`、`navigation`、`reader`、`redirect`、`reference`、`search`、`shell`、`toc`、`transitions` です。`examples` には画面幅の切り替えボタンなど、実行例の操作ラベルだけを置きます。`blocks` と `atlas` はビルド時に生成するブロックと Design Atlas の一覧のラベル、`reference` は[コンポーネントリファレンス](/ja/components/code-and-data/component-reference/)のラベルです。`pages`、`components`、`catalog` は指定できません。ページの本文とコンポーネントの説明には Markdown を使います。

## 言語を登録する

`docara.json` に、コンテンツのディレクトリ、URL プレフィックス、書字方向、フォールバック言語（`fallbacks`）を指定します。

```json
{
  "label": "日本語",
  "direction": "ltr",
  "content_root": "content/ja",
  "public_prefix": "ja",
  "fallbacks": ["en"]
}
```

この例は `locales.ja` の内容を示します。`docara.json` 全体ではありません。日本語の `lang.json` に共通ラベルがない場合、Docara は明示したフォールバック先の `content/en/lang.json` から取得できます。Markdown ページはこの仕組みでは置き換えません。

## サイトを検証する

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

ビルドでは `lang.json` のスキーマ、BCP 47 タグ、フォールバック言語の連鎖、実際に使うインターフェース文字列の有無を確認します。よくあるエラーは次のとおりです。

- `LOCALE_FALLBACK_NOT_CONFIGURED`：フォールバック言語が `locales` に登録されていません。
- `LOCALE_FALLBACK_CYCLE`：フォールバック言語の設定が循環しています。
- `MESSAGE_NOT_FOUND`：対象言語にもフォールバック言語にもラベルがありません。

Docara には独立した言語パック、`language_pack` フィールド、`languages/` ディレクトリはありません。

## インターフェース文字列一覧

Docara が認識する文字列の一覧です。表のキーは `lang.json` ではオブジェクトを入れ子にして記述します。たとえば `search.placeholder` は `{"search": {"placeholder": "..."}}` です。`{count}` など波括弧で囲んだ部分は Docara が値に置き換えるため、翻訳でもそのまま残してください。

表は `php scripts/capture-lang-reference.php` が Docara のコードから生成するため、新しい文字列も含まれます。

<!-- docara:lang-reference:start -->

### 必須の文字列

各言語の `lang.json` または `fallbacks` に指定した言語で定義してください。見つからないとビルドは `MESSAGE_NOT_FOUND` で停止します。組み込みの既定値はなく、`docara init` は英語またはロシア語の初期値を書き込みます。表は英語の値と日本語での表記例を示します。

| キーと表示箇所 | 英語 | 日本語の表記例 |
| --- | --- | --- |
| `shell.skip_to_content` — ページの先頭からキーボードで本文に移動するリンク | Skip to content | 本文へ移動 |
| `navigation.open` — スマートフォンでメニューを開くボタン | Open navigation | ナビゲーションを開く |
| `navigation.mobile_title` — スマートフォンのメニューの見出し | Navigation | ナビゲーション |
| `navigation.primary` — スクリーンリーダー用の上部メニュー名 | Primary | メインナビゲーション |
| `navigation.sections` — 左側のセクションメニューの名前 | Documentation | ドキュメント |
| `navigation.title` — セクション一覧の見出し | Sections | セクション |
| `navigation.close` — スマートフォンでメニューを閉じるボタン | Close navigation | ナビゲーションを閉じる |
| `navigation.breadcrumbs` — スクリーンリーダー用のパンくずリストの名前 | Breadcrumbs | パンくずリスト |
| `navigation.breadcrumbs_expand` — パンくずリストで省略された階層を表示するボタン | Show hidden breadcrumb levels | 省略された階層を表示 |
| `navigation.outline` — ページの目次の見出し | Contents | このページの目次 |
| `navigation.outline_close` — スマートフォンで目次を閉じるボタン | Close page outline | このページの目次を閉じる |
| `navigation.previous_next` — 前後のページへのリンクグループの名前 | Page navigation | 前後のページ |
| `navigation.previous` — 前のページへのリンク | Previous | 前へ |
| `navigation.next` — 次のページへのリンク | Next | 次へ |
| `navigation.expand` — メニューのセクションを展開するボタンのラベルの先頭部分 | «Expand: » | 展開： |
| `navigation.collapse` — メニューのセクションを折りたたむボタンのラベルの先頭部分 | «Collapse: » | 折りたたむ： |
| `navigation.contains_current` — 現在のページが属するセクションの名前に追加するテキスト | , contains the current page | （現在のページを含む） |
| `language.label` — 言語切り替えのラベル | Language | 言語 |
| `search.open` — 検索を開くボタン | Open documentation search | ドキュメント検索を開く |
| `search.label` — 検索ボタンのラベル | Search | 検索 |
| `search.title` — 検索画面のタイトル | Search documentation | ドキュメントを検索 |
| `search.close` — 検索画面を閉じるボタン | Close search | 検索を閉じる |
| `search.query` — 検索入力欄のラベル | Query | 検索語 |
| `search.placeholder` — 検索欄が空のときに表示するプレースホルダー | For example, inheritance | 例：継承 |
| `search.idle` — 検索語を入力する前の案内 | Enter at least 2 characters | 2 文字以上入力してください |
| `search.loading` — 検索インデックスを読み込んでいるときのメッセージ | Loading search… | 検索を読み込み中… |
| `search.found` — 検索結果の件数。`{count}` は件数 | Found: {count} | 検索結果：{count} 件 |
| `search.empty` — 検索結果がないときのメッセージ | No results found | 一致する結果はありません |
| `search.error` — 検索を読み込めなかったときのメッセージ | Search is temporarily unavailable. Reload the page and try again. | 現在、検索を利用できません。ページを再読み込みして、もう一度お試しください。 |
| `search.navigate` — 検索結果間を移動するキーの案内 | navigate | 結果を選択 |
| `search.open_result` — 検索結果を開くキーの案内 | open | 開く |
| `search.dismiss` — 検索を閉じるキーの案内 | close | 閉じる |
| `reader.open` — 閲覧設定パネルを開くボタン | Open reading settings | 閲覧設定を開く |
| `reader.close` — 設定パネルを閉じるボタン | Close reading settings | 閲覧設定を閉じる |
| `reader.theme_title` — テーマ設定の名前 | Theme | テーマ |
| `reader.theme_description` — テーマ設定の説明 | Choose a light or dark appearance. | ライトテーマまたはダークテーマを選択します。 |
| `reader.theme_system` — システムのテーマに合わせる選択肢 | Use system setting | システム設定に従う |
| `reader.theme_light` — ライトテーマの選択肢 | Light | ライト |
| `reader.theme_dark` — ダークテーマの選択肢 | Dark | ダーク |
| `reader.saved` — 設定の保存完了メッセージ。`{setting}` は設定名、`{value}` は値 | Saved: {setting} — {value}. | 設定を保存しました：{setting}（{value}） |
| `reader.applied_not_saved` — ブラウザーが設定を保存できなかったときのメッセージ | The setting was applied. The browser did not allow the choice to be saved. | 設定を適用しましたが、ブラウザーの制限により保存できませんでした。 |
| `reader.restored` — 設定を初期化したときのメッセージ | The site settings have been restored. | サイトの既定値に戻しました。 |
| `redirect.title` — リダイレクトページのタイトル | Page moved | ページが移動しました |
| `redirect.message` — リダイレクトページの本文 | The page address has changed. | このページのアドレスが変わりました。 |
| `redirect.link` — リダイレクトページにある新しい URL へのリンク | Open the current page | 移動先のページを開く |

### 任意の文字列

`lang.json` にない場合、Docara はロシア語のサイトにはロシア語の組み込みテキスト、それ以外の言語には英語の組み込みテキストを使います。

| キーと表示箇所 | 英語 | 日本語の表記例 |
| --- | --- | --- |
| `code.copy` — コードをコピーするボタン | Copy | コピー |
| `code.copied` — コードのコピー完了メッセージ | Copied | コピーしました |
| `code.plain` — 言語を指定していないコードブロックのラベル | Code | コード |
| `code.wrap` — コードの長い行を折り返すボタン | Wrap source lines | 長い行を折り返す |
| `code.unwrap` — コードの行の折り返しを解除するボタン | Keep original source lines | 行の折り返しを解除 |
| `code.added` — 追加された行の前にスクリーンリーダーが読み上げる語 | added | 追加 |
| `code.removed` — 削除された行の前にスクリーンリーダーが読み上げる語 | removed | 削除 |
| `navigation.repository` — ヘッダーのリポジトリアイコンのラベル | Source repository | ソースリポジトリ |
| `effects.pause` — hero の背景アニメーションを一時停止するボタン | Pause background animation | 背景アニメーションを一時停止 |
| `effects.play` — hero の背景アニメーションを開始するボタン | Play background animation | 背景アニメーションを再生 |
| `effects.skip` — キーボードで `layout=stage` の hero をスキップするリンク | Skip the scene | シーンをスキップ |
| `examples.example` — 実行例のラベル | Example | 使用例 |
| `examples.viewer` — 画面幅を変えて例を確認するボタン | Check responsive preview | レスポンシブ表示を確認 |
| `examples.viewer_exit` — 画面幅のプレビューを終了するボタン | Exit responsive preview | プレビューを終了 |
| `examples.viewer_dialog` — 画面幅のプレビュー画面の名前 | Responsive example preview | 画面幅を変えて使用例を確認 |
| `examples.desktop_scroll` — 横スクロールするデスクトップ用の例の上に表示するラベル | 1280 · 100 % · scroll | 1280 · 100% · スクロール |
| `examples.desktop_scroll_label` — デスクトップ用の例のスクロール領域の名前 | Example 1280 px wide, scrolls sideways | 幅 1280 ピクセルで横スクロールできる使用例 |
| `examples.tablet_scroll` — 横スクロールするタブレット用の例の上に表示するラベル | 768 · 100 % · scroll | 768 · 100% · スクロール |
| `examples.tablet_scroll_label` — タブレット用の例のスクロール領域の名前 | Example 768 px wide, scrolls sideways | 幅 768 ピクセルで横スクロールできる使用例 |
| `examples.viewport_group` — 画面幅切り替えのラベル | Preview width | 使用例の表示幅 |
| `examples.viewport_desktop` — デスクトップ幅の選択肢 | Desktop | デスクトップ |
| `examples.viewport_tablet` — タブレット幅の選択肢 | Tablet | タブレット |
| `examples.viewport_mobile` — スマートフォン幅の選択肢 | Mobile | スマートフォン |
| `examples.log_title` — 実行例の下にあるログのラベル | Example log | 使用例のログ |
| `examples.log_events` — ログのイベントタブ | Events | イベント |
| `examples.log_console` — ログのコンソールタブ | Console | コンソール |
| `examples.log_clear` — ログを消去するボタン | Clear the log | ログを消去 |
| `examples.log_collapse` — ログを折りたたむボタン | Collapse the log | ログを折りたたむ |
| `examples.log_expand` — ログを展開するボタン | Expand the log | ログを展開 |
| `examples.log_events_empty` — イベントタブが空のときのメッセージ | The example's events appear here | 使用例で発生したイベントがここに表示されます |
| `examples.log_console_empty` — コンソールタブが空のときのメッセージ | The console is empty | コンソールに出力はありません |
| `reader.font_size_title` — 文字サイズ設定の名前 | Font size | 文字サイズ |
| `reader.font_size_description` — 文字サイズ設定の説明 | Changes the size of the whole documentation interface. | ドキュメントの画面全体の表示サイズを変更します。 |
| `reader.font_size_small` — 小さい文字の選択肢 | Small | 小 |
| `reader.font_size_normal` — 標準の文字サイズの選択肢 | Normal | 標準 |
| `reader.font_size_large` — 大きい文字の選択肢 | Large | 大 |
| `reader.content_width_title` — ページ幅設定の名前 | Page width | ページ幅 |
| `reader.content_width_description` — ページ幅設定の説明 | Wide uses the full window and does not limit line length. | 幅を広げると、1 行の長さを制限せず、ウィンドウの幅いっぱいに表示します。 |
| `reader.content_width_normal` — 標準幅の選択肢 | Normal | 標準 |
| `reader.content_width_wide` — 広いページ幅の選択肢 | Wide | 広い |
| `reader.density_title` — 表示密度設定の名前 | Density | 表示密度 |
| `reader.density_description` — 表示密度設定の説明 | Compact makes every element one size smaller, so more fits on the screen. | コンパクト表示では各要素を一段階小さくして、画面内により多くの情報を表示します。 |
| `reader.density_normal` — 標準の表示密度の選択肢 | Normal | 標準 |
| `reader.density_compact` — コンパクト表示の選択肢 | Compact | コンパクト |
| `reader.color_title` — サイトカラー設定の名前 | Colour | 色 |
| `reader.color_description` — サイトカラー設定の説明 | The main colour of the site design. | サイトのメインカラーです。 |
| `reader.color_site` — サイト固有の色を使う選択肢 | Site colour | サイトの色 |
| `reader.outline_hide` — ページの目次を非表示にするボタン | Hide page contents | ページの目次を隠す |
| `reader.outline_show` — 目次を再表示するボタン | Show page contents | ページの目次を表示 |
| `reader.focus_mode` — 閲覧モードを有効にするボタン | Reading mode | 閲覧モード |
| `reader.focus_mode_exit` — 閲覧モードを終了するボタン | Exit reading mode (Esc) | 閲覧モードを終了（Esc） |
| `reader.reset_all` — すべての閲覧設定をリセットするボタン | Reset settings | 設定をリセット |
| `reader.panel_title` — 設定パネルのタイトル | Settings | 設定 |
| `navigation.backlinks_heading` — 被リンクブロック `:::backlinks` の見出し | Referenced by | このページへのリンク元 |
| `navigation.backlinks_empty` — 被リンクがないときのメッセージ | No backlinks yet. | このページにリンクしているページはまだありません。 |

### ビルド時に書き出す文字列

`lang.json` の `error`、`language`、`blocks`、`atlas`、`examples` グループで指定できます。省略すると、ロシア語のサイトにはロシア語、それ以外には英語の組み込みテキストを書き出します。

| キーと表示箇所 | 英語 | 日本語の表記例 |
| --- | --- | --- |
| `error.not_found.title` — 404 ページのタイトル | Page not found | ページが見つかりません |
| `error.not_found.message` — 404 ページの本文 | There is no page at this address. It may have moved, or the address has a typo. | このアドレスにページはありません。ページが移動したか、アドレスに入力ミスがある可能性があります。 |
| `error.not_found.home` — 404 ページからホームに移動するリンク | Go to the home page | トップページへ |
| `error.not_found.search` — 404 ページの検索ボタン | Search the documentation | ドキュメントを検索 |
| `language.fallback_notice` — 翻訳待ちの案内。`{source}` は原文へのリンク | This page is being translated; the original is shown ({source}). | このページは翻訳中です。現在は原文（{source}）を表示しています。 |
| `examples.preview_title` — 実行結果のフレームのラベル | Example result | 実行結果 |
| `blocks.diagram` — 独自の `title` を持たない図のラベル | Diagram | 図 |
| `blocks.math` — 独自の `label` を持たない数式の読み上げ用の名前 | Mathematical formula | 数式 |
| `blocks.html` — HTML の例のフレームの名前 | HTML example | HTML の例 |
| `atlas.empty` — Design Atlas の一覧が空のときのメッセージ | The accepted Atlas has no entries for this filter. | 承認済みの Atlas に、この条件に一致する項目はありません。 |
| `atlas.owner` — Design Atlas の所有者のラベル | Owner | 管理者 |
| `atlas.namespace` — Design Atlas の名前空間のラベル | namespace | 名前空間 |
| `atlas.origin` — Design Atlas の出典のラベル | origin | 出典 |
| `atlas.provider` — Design Atlas のプロバイダーのラベル | provider | プロバイダー |
| `atlas.authoring` — Design Atlas の埋め込み方法のラベル | authoring | 作成モード |
| `atlas.capabilities` — Design Atlas の利用可能な機能のラベル | Capabilities | 機能 |
| `atlas.container` — Design Atlas のコンテナーの入れ子規則のラベル | Container | コンテナー |
| `set.version` — フッターに表示するコンポーネントセットの名前とバージョン（`shell.set-passport`） | {title} {version} | {title} {version} |
| `set.build` — バージョン番号がない場合のセット名と短いビルド識別子 | {title}, build {revision} | {title}（ビルド {revision}） |
| `set.framework_from` — 下限が指定されている場合の必須 SIMAI Framework バージョン | For SIMAI Framework {version} and later | SIMAI Framework {version} 以降に対応 |
| `set.framework` — それ以外の範囲で指定する必須 SIMAI Framework バージョン | For SIMAI Framework {range} | 対応する SIMAI Framework：{range} |
| `set.licence` — フッターに表示するセットのライセンス | Licence: {licence} | ライセンス：{licence} |
| `set.source` — フッターのセットのソースコードへのリンク | Source code | ソースコード |
| `set.history` — フッターのバージョン履歴へのリンク | Version history | バージョン履歴 |
| `reference.tag` — コンポーネントのタグを示す列の名前（`:::component_reference`） | Tag | タグ |
| `reference.summary` — コンポーネントの用途のラベル（`:::component_reference`） | Purpose | 用途 |
| `reference.contract` — マニフェストの識別子とバージョンを示す契約情報のラベル（`:::component_reference`） | Contract | 契約 |
| `reference.contract_version` — 契約識別子とマニフェストのバージョン（`:::component_reference`） | {id}, version {version} | {id}（バージョン {version}） |
| `reference.lifecycle` — コンポーネントのライフサイクルのラベル（`:::component_reference`） | Lifecycle | ライフサイクル |
| `reference.lifecycle_experimental` — `experimental` 状態の説明（`:::component_reference`） | experimental: the API may change between releases | 試験段階：バージョン間で API が変更される場合があります |
| `reference.lifecycle_stable` — `stable` 状態の説明（`:::component_reference`） | stable | 安定版 |
| `reference.section_attributes` — 属性セクションの見出し（`:::component_reference`） | Attributes | 属性 |
| `reference.section_events` — イベントセクションの見出し（`:::component_reference`） | Events | イベント |
| `reference.section_methods` — メソッドセクションの見出し（`:::component_reference`） | Methods | メソッド |
| `reference.section_css` — CSS 変数セクションの見出し（`:::component_reference`） | CSS variables | CSS 変数 |
| `reference.section_accessibility` — アクセシビリティセクションの見出し（`:::component_reference`） | Accessibility | アクセシビリティ |
| `reference.attribute` — 属性名の列（`:::component_reference`） | Attribute | 属性 |
| `reference.values` — 属性値の列（`:::component_reference`） | Values | 値 |
| `reference.default` — 既定値の列（`:::component_reference`） | Default | 既定値 |
| `reference.description` — 説明の列（`:::component_reference`） | Description | 説明 |
| `reference.required` — 必須属性の表示（`:::component_reference`） | required | 必須 |
| `reference.empty` — 空文字列を示す値（`:::component_reference`） | empty | 空 |
| `reference.event` — イベントの列（`:::component_reference`） | Event | イベント |
| `reference.detail` — イベントデータの列（`:::component_reference`） | Data in detail | detail の内容 |
| `reference.former_events` — イベントの旧名の前に表示する語（`:::component_reference`） | Former names, still sent after the current event with the same detail: | 現在のイベントに続いて、以下の旧名称のイベントも同じ detail で発行されます。 |
| `reference.method` — メソッドの列（`:::component_reference`） | Method | メソッド |
| `reference.returns` — メソッドの戻り値の列（`:::component_reference`） | Returns | 戻り値 |
| `reference.variable` — CSS 変数の列（`:::component_reference`） | Variable | 変数 |
| `reference.type` — CSS 変数の型の列（`:::component_reference`） | Type | 型 |
| `reference.role` — アクセシビリティ上のロールのラベル（`:::component_reference`） | Role | ロール |
| `reference.accessible_name` — アクセシブルな名前のラベル（`:::component_reference`） | Accessible name | アクセシブルな名前 |
| `reference.name_required` — アクセシブルな名前が必須（`required`）であることを示す表記（`:::component_reference`） | required | 必須 |
| `reference.name_optional` — アクセシブルな名前が任意（`optional`）であることを示す表記（`:::component_reference`） | optional | 任意 |
| `reference.keyboard` — キーのラベル（`:::component_reference`） | Keyboard | キーボード |
| `reference.focus` — フォーカスの動作のラベル（`:::component_reference`） | Focus | フォーカス |
| `reference.none` — マニフェストに対応するリファレンス項目が定義されていないときのメッセージ（`:::component_reference`） | Not declared in the manifest. | マニフェストに宣言がありません。 |

### 上書きできない組み込み文字列

Docara はこれらの文字列をビルド時に英語またはロシア語で書き出します。`lang.json` の `schema` キーはファイル自体のスキーマを表し、Docara のクレジット表記はブランド表示の検証対象なので、`lang.json` では変更できません。日本語欄は意味を示しています。

| キーと表示箇所 | 英語 | 日本語の表記例 |
| --- | --- | --- |
| `examples.result_label` — `docara scaffold` が生成する例の結果のラベル | Result | 結果 |
| `schema.field` — 設定リファレンスのフィールド列の見出し | Field | フィールド |
| `schema.description` — 説明列の見出し | What it does | 説明 |
| `schema.default` — フィールドの説明の下に表示する既定値のラベル | Default | 既定値 |
| `schema.required` — 必須フィールドの表示 | required | 必須 |
| `schema.details` — 展開できるフィールドの技術情報のラベル | Technical details | 技術情報 |
| `schema.type` — フィールドの型のラベル | Type | 型 |
| `schema.scope` — 設定を適用する階層のラベル | Level | 適用範囲 |
| `schema.validation` — 検証規則のラベル | Validation | 検証 |
| `schema.provenance` — スキーマ内の位置のラベル | Schema | スキーマ |
| `schema.description_missing` — フィールドの説明がないときのメッセージ | No description yet. | 説明はまだありません。 |
| `schema.inherited` — 継承値を示す表記 | inherited | 継承 |
| `schema.default_inherited` — 継承値、または継承値がない場合の組み込み値（`{value}`） | inherited; otherwise {value} | 継承値。なければ {value} |
| `schema.path` — フィールドの正確なパスのラベル | Path | パス |
| `schema.key_region` — フィールドのパス内の領域名 | region | 領域 |
| `schema.key_locale` — フィールドのパス内の言語コード | locale | 言語 |
| `schema.key_any` — フィールドのパス内の任意のキー | key | キー |
| `branding.credit` — Docara のクレジット表記。`{docara}` はリンク | Made with {docara} | {docara} で作成 |

### 現在は使われていないキー

`docara init` のテンプレートは `reader.appearance`、`reader.appearance_description`、`reader.help` を書き込みますが、Docara 3.x の画面には現在表示されません。

<!-- docara:lang-reference:end -->

## 関連項目

- [多言語サイト](/ja/authoring/multilingual-site/)：言語とフォールバックの仕組み
- [lang.json のエラーコード](/ja/reference/errors/site/#インターフェース文字列-lang-json)
- [背景エフェクト](/ja/components/layout/effects/)：一時停止ボタンのラベル
