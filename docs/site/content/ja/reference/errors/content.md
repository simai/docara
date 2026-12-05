---
description: "Markdown ページのエラーコード。フロントマター、ブロック、コンポーネントとパラメーター、画像、リンク、目次の問題と対処方法を説明します。"
---

# ページと Markdown のエラー

これらのエラーは1つのページに関連しています。コードの後に記載されている説明には、ファイルへのパスと行番号が含まれます。ブロックの記述方法は、[Markdown](/ja/authoring/markdown/) および [コンポーネント](/ja/components/) のページで示されています。

## ページのフロントマター

フロントマターはページの先頭で2行の `---` に挟まれたブロックです。Docara は `title`、`description`、`tags`、`draft`、`noindex`、`translation_key`、`profile`、`template`、`template_omit`、`composition_recipe`、`sources` のみを受け付けます。1行に1つのキーを指定します。

| コード | 原因と対処方法 |
| --- | --- |
| `FRONT_MATTER_UNTERMINATED` | ブロックは `---` で始まりますが、閉じられていません。**対処方法:** `---` を追加して閉じてください。 |
| `FRONT_MATTER_SYNTAX_INVALID` | 文字列が`キー: 値`に一致していません。たとえば、大文字のキーまたは複数行の値が含まれている場合です。**対処方法:** 1行に1つの`キー: 値`ペアを記述してください。 |
| `FRONT_MATTER_KEY_UNKNOWN` | キーがサポートされるリストに含まれていません。**対処方法:** キーを削除するか、設定を`<page>.page.json`に移行してください。 |
| `FRONT_MATTER_KEY_DUPLICATE` | キーが2回指定されています。**対処方法:** 1つだけを残してください。 |
| `FRONT_MATTER_VALUE_EMPTY` | 値が設定されていないか、ダブルクォートで囲まれた空の文字列です。**対処方法:** 値を指定するか、キーを削除してください。 |
| `FRONT_MATTER_STRING_INVALID` | 二重引用符で囲んだ文字列が有効な JSON 文字列ではないか、引用符のないテキストに `[`、`]`、`{`、`}` が含まれています。 **対処方法:** `title: "フィールド [beta]"` のように、テキストを二重引用符で囲んでください。 |
| `FRONT_MATTER_DRAFT_INVALID` | `draft`は`true`または`false`とは異なります。**対処方法:** `draft: true`または`draft: false`を指定してください。 |
| `FRONT_MATTER_NOINDEX_INVALID` | `noindex`は`true`または`false`とは異なります。**対処方法:** `noindex: true`または`noindex: false`を指定してください。 |
| `FRONT_MATTER_TAGS_INVALID` | `tags` は角括弧で囲まれたリストとして記録されていません。**対処方法:** `tags: [ui, status]` を記述してください。 |
| `FRONT_MATTER_TAG_INVALID` | ラベルには大文字やスペース、その他記号が含まれています。**対処方法:** 任意のアルファベットの小文字、数字、`.`、`_`、`-`（例：`tags: [デプロイ, i18n]`）を使用してください。 |
| `FRONT_MATTER_TAG_DUPLICATE` | タグが重複しています。**対処方法:** 重複を削除してください。 |
| `FRONT_MATTER_TRANSLATION_KEY_INVALID` | `translation_key` は小文字の識別子ではありません。**対処方法:** 小文字のラテン文字、数字、`.`、`_` および `-`（例：`start.install`）を使用してください。 |
| `FRONT_MATTER_PROFILE_INVALID` | ページのプロフィールが指定されていません。**対処方法:** 以下のプロフィールのいずれかを指定してください：`landing`, `article`, `tutorial`, `how_to`, `reference`, `explanation`。 |
| `FRONT_MATTER_TEMPLATE_INVALID` | `template` はテンプレートのIDではありません。**対処方法:** `docara.authoring.json`:  small letters, 数字, `_` および `-` からなるテンプレートのIDを指定してください。 |
| `FRONT_MATTER_TEMPLATE_OMIT_INVALID` | `template_omit` は square bracket 内のリストとして記録されていないか、不正な id を含んでいます。**対処方法:** `template_omit: [classes]` を記述し、テンプレートのセクション ID を一覧で指定してください。 |
| `FRONT_MATTER_SOURCES_INVALID` | `sources` が角括弧内のリストとして書かれていないか、200 を超えるパスを含んでいます。**対処方法:** `sources: [ui-source:src/smart/settings/index.js]` と記述してください。 |
| `FRONT_MATTER_SOURCE_PATH_INVALID` | `sources` のパスが絶対パスである、`.`、`..`、`\`、空の部分を含む、最後の部分以外に `*`/`?` のパターンがある、または重複しています。**対処方法:** `ui-source:src/smart/settings/*.scss` のようにルートからのパス、またはサイトのフォルダーからの `docs/config.json` のようなパスを記述してください。 |
| `FRONT_MATTER_COMPOSITION_RECIPE_INVALID` | `composition_recipe`へのパスは、`.json`への安全な相対パスではありません。**対処方法:** プロジェクトのルートから直接パスを指定してください。`..`および`//`は含めないでください。 |

## ブロックの一般的なルール

Markdownブロックは`:::名前`で始まり、`:::`で終了します。

| コード | 原因と対処方法 |
| --- | --- |
| `MARKDOWN_BLOCK_UNCLOSED` | ブロックに終端行 `:::` がありません。**対処方法:** ブロックの内容の後に `:::` を追加してください。行の開始位置はメッセージに記載されています。 |
| `MARKDOWN_BLOCK_EMPTY` | ブロックが開かれ、すぐに閉じられます。**対処方法:** 内容を追加するか、ブロックを削除してください。 |
| `MARKDOWN_BLOCK_NESTING_UNSUPPORTED` | 別の Docara ブロックまたは Smart ブロックがブロック内にあります。 **対処方法:** 内側のブロックを外に移動してください。ブロック内には通常の Markdown を使用できます。例外は `card` を含む `grid` と `columns` です。 |
| `MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED` | ブロックは、リストや引用文の内部など、インデントによって開始されます。**対処方法:** `:::名前` の行をインデントなしで、ページのトップレベルに開始してください。 |
| `MARKDOWN_BLOCK_LIMIT_EXCEEDED`, `FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED` | ページ内でブロックまたはコンポーネントの開始行が64行を超えています。 **対処方法:** ページを分割してください。 |
| `MARKDOWN_BLOCK_INPUT_INVALID`, `MARKDOWN_INLINE_INPUT_INVALID` | ファイルがUTF-8エンコーディングではありません。**対処方法:** ページをUTF-8エンコーディングで保存してください。 |
| `MARKDOWN_COMPONENT_ATTRIBUTES_INVALID` | ブロック名の後に`{...}`の属性が誤って記載されています。**対処方法:** `{名前=値}`を記述してください。スペースを含む値はダブルクォートで囲みます。 |
| `MARKDOWN_COMPONENT_ATTRIBUTE_DUPLICATE` | 属性が2回指定されています。旧名と新名の両方で指定されている場合があります。たとえば、バッジの`type`と`variant`です。**対処方法:** 新しい名前で1つだけを残してください。 |
| `MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN` | ブロックはその属性をサポートしていません。**対処方法:** コンポーネントのカタログページでブロックの属性リストを確認してください。（[コンポーネント一覧](/ja/components/)） |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | 属性値が許容される値のリストに含まれていません。**対処方法:** ブロックの説明から値を取得してください。 |
| `MARKDOWN_PARAMETER_DEPRECATED` | 警告（エラーではありません）：ページが古いパラメータ名または古い値を使用しています。たとえば、`view` ではなく `layout`、または `ratio=16x9` ではなく `ratio=16/9` などです。ページの表示は変わりませんが、ビルドは停止せず、1行の総まとめを表示します。**対処方法:**`docara validate page <パス>` を実行してください。これにより、行が表示され、新しい名前が確認できます。その名前または値を変更してください。完全なリストは[「古くなったパラメータ名」](/ja/start/component-model/#旧パラメーター名)のセクションで確認できます。 |
| `PRESERVED_NOT_SHOWN` | 警告：ページに `:::preserved` ブロックがあります。そのテキストは Markdown に残りますが、ビルドしたページの本文、タイトル、説明には入りません。ビルドは続行し、要約を1行表示します。 **対処方法:** 意図的に保存した場合は対応不要です。表示するにはテキストをブロックの外に移すか、開始行 `:::preserved` と終了行 `:::` を削除してください。`docara validate page <パス>` で各ブロックの行を確認できます。ほかのブロックを含める場合は、`::::preserved` と `::::` のように長い区切りを使います。 |
| `MARKDOWN_RAW_HTML_FORBIDDEN` | MarkdownにHTMLタグがあります。DocaraはページにHTMLを許容しません。**対処方法:** フレグメントをMarkdownに再構成するか、コードを[html](/ja/components/code-and-data/html/)または[example](/ja/components/blocks/example/)ブロックに配置してください。これらはそのHTMLを孤立したフレーム内で表示します。 |
| `MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID`, `MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID`, `FRAMEWORK_PLACEHOLDER_CARDINALITY_INVALID` | ページのテキストが偶然、ブロックの場所を示すサービスメタラベルと一致した。**対処方法:** ブロックの近くのテキストを変更してください。誤りが再発した場合は、Docaraのリポジトリにその事象を報告してください。 |

## リンクと画像

| コード | 原因と対処方法 |
| --- | --- |
| `MARKDOWN_LINK_URL_UNSAFE`, `MARKDOWN_IMAGE_URL_UNSAFE` | リンクまたは画像が危険なスキーマを使用しています。たとえば `javascript:` または `data:` です。**対処方法:** `https://`、`mailto:`、またはサイト内のパスを使用してください。 |
| `MARKDOWN_LOCAL_IMAGE_UNSAFE` | パス `/assets/...` の画像が見つかりません。サイトのディレクトリ `assets/` の外に存在し、リンク経由でアクセスされるか、またはサポートされていない形式です。**対処方法:** ファイルを `assets/` に `docara.json` の近くに配置してください。AVIF、GIF、JPEG、PNG、SVG、WebP が対応されます。 |
| `MARKDOWN_LOCAL_IMAGE_CASE_MISMATCH` | 文字の大小がファイル名と一致していません。たとえば `Logo.png` と `logo.png` の場合です。**対処方法:** パスを修正してください。Linuxサーバーではこのような状況ではファイルが開けません。 |
| `MARKDOWN_LOCAL_IMAGE_CONTEXT_INVALID`, `MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID` | `/assets/`を使用する画像は、言語コンテンツフォルダの外のファイルを使用しています。**対処方法:** `content/<言語>/`のページにのみ、この画像を使用してください。 |

## ページブロック

| コード | 原因と対処方法 |
| --- | --- |
| `MARKDOWN_ALERT_CONTENT_REQUIRED` | アラートにテキストがありません。**対処方法:** 説明テキストを追加してください。 |
| `MARKDOWN_BANNER_CONTENT_REQUIRED` | 古くなったブロック `:::banner` は空です。**対処方法:** ヘッダーのない [alert](/ja/components/blocks/alert/) に置き換えてテキストを追加してください。 |
| `MARKDOWN_DETAILS_HEADING_REQUIRED` | [詳細](/ja/components/blocks/details/) は、2段目から4段目までの見出しで始まらない。**対処方法:** 1行目として見出しが設定され、その見出しは展開されるブロックのタグになります。 |
| `MARKDOWN_DETAILS_CONTENT_REQUIRED` | details にはヘッダーの後にテキストがありません。**対処方法:** 内容を追加してください。 |
| `MARKDOWN_STEPS_ORDERED_LIST_REQUIRED` | [ステップ](/ja/components/blocks/steps/) には正確に1つの番号付きリストが含まれていません。**対処方法:** ブロック内に1つのリスト（`1.`、`2.`、`3.`）を残してください。 |
| `MARKDOWN_TABS_ITEMS_REQUIRED` | [tabs](/ja/components/blocks/tabs/) では2つのタブ未満です。タブは3段階の見出しで構成され、その下にテキストが表示されます。**対処方法:** 2つ以上の見出し`###`を追加し、その中身を設定してください。 |
| `MARKDOWN_TABS_ITEM_INVALID` | タブにラベルまたは内容がありません。 **対処方法:** 各 `###` 見出しにタイトルを付け、その下に内容を記述してください。 |
| `MARKDOWN_TABS_DEFAULT_NOT_FOUND` | [tabs](/ja/components/blocks/tabs/) の `default` が存在しないタブを指しています。メッセージにはブロック内のタブ名が表示されます。 **対処方法:** タブのラベルか、ラベルを小文字にして記号をハイフンに置き換えた名前を指定してください。 |
| `MARKDOWN_TREE_LIST_REQUIRED` | [Tree](/ja/components/blocks/tree/) には内蔵された箇条書きリストが含まれていません。**対処方法:** ブロック内に1つのリスト `-` を保持し、その中に階層的な項目を含めます。 |
| `MARKDOWN_FIGURE_IMAGE_REQUIRED` | [figure](/ja/components/images-and-files/figure/) に画像が1枚だけ含まれていないか、余分なテキストがあります。 **対処方法:** 画像は1枚にし、必要な場合だけキャプションを1段落追加してください。 |
| `MARKDOWN_MEDIA_CONTENT_REQUIRED` | [media](/ja/components/images-and-files/media/) には画像またはテキストがありません。**対処方法:** 画像とその周辺にテキストを追加してください。 |
| `MARKDOWN_GRID_CARD_REQUIRED` | [grid](/ja/components/layout/grid/) には `card` ブロック以外の要素があります。**対処方法:** 内容を [card](/ja/components/layout/card/) ブロックに移動してください。 |
| `MARKDOWN_GRID_COLUMNS_MIN_CONFLICT` | [grid](/ja/components/layout/grid/) に `columns` および `min` が指定されています。**対処方法:** どちらか一方のみを残してください：`columns` はカラムの正確な数、`min` は収まるタイルの数です。 |
| `MARKDOWN_DOWNLOAD_LINK_REQUIRED` | [download](/ja/components/images-and-files/download/) 内のリンク数が1ではありません。 **対処方法:** ファイルへのリンクを1つだけ残してください。 |
| `MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED` | 引用に著者名または出典がありません。 **対処方法:** 著者または出典を指定してください。 |
| `MARKDOWN_MATH_SOURCE_REQUIRED` | [Math](/ja/components/code-and-data/math/) が空です。**対処方法:** TeX の記録に式を追加してください。 |
| `MARKDOWN_DIAGRAM_SOURCE_REQUIRED` | [図解](/ja/components/code-and-data/diagram/) が空です。**対処方法:** 図解の説明を追加してください。 |
| `MARKDOWN_DIAGRAM_LABEL_EMPTY` | [スケマ](/ja/components/code-and-data/diagram/) において、パラメータ `label` は空で、これはスクリーンリーダー用のテキスト代替です。**対処方法:** `label` にスケマが示す内容を記述する、またはパラメータを削除してください。その場合、名前は `title` から読み取られます。 |
| `MARKDOWN_DIAGRAM_SOURCE_FENCED` | [スケーマ](/ja/components/code-and-data/diagram/) 内部でコードは ```` ```mermaid ```` で囲まれています。ブロック自体がスケーマを定義しているため、そのラップはブラウザにテキストとして表示され、代わりに Mermaid のエラーが表示されます。**対処方法:** ```` ``` ```` の行を削除し、ブロック内にスケーマの記述だけを残してください。 |
| `MARKDOWN_HTML_FENCE_REQUIRED` | [html](/ja/components/code-and-data/html/) 内の HTML コードブロックの数が1ではありません。 **対処方法:** 言語が `html` のコードブロックを1つだけ残してください。 |
| `MARKDOWN_BACKLINKS_LIMIT_INVALID` | `limit` は [backlinks](/ja/components/blocks/backlinks/) で 1–50 の範囲外です。**対処方法:** 1 から 50 の間の数値を指定してください。 |
| `MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID` | `fields` が `schema_reference` でフィールドを定義しているが、スキーマに存在しない、またはスペースを含んだフィールドがある。**対処方法:** 上位レベルのフィールドをスペースなしでコンマで区切り、次のように記述してください：`fields=reading,search`。 |
| `MARKDOWN_INLINE_COMPONENT_LABEL_REQUIRED` | テキスト内に埋め込まれたコンポーネント（たとえば `:badge[...]` または `:kbd[...]`）は空です。**対処方法:** ブラケット内にテキストを入力してください: `:kbd[Esc]`。 |
| `MARKDOWN_ATLAS_FILTER_INVALID` | アタラスのフィルターには許容されない記号が含まれています。**対処方法:** 以下のような識別子をコンマで区切り、リストしてください：小文字のラテン文字、数字、`.`、`_`、`-`。 |

## ファイルからのコード

| コード | 原因と対処方法 |
| --- | --- |
| `MARKDOWN_CODE_SOURCE_REQUIRED` | [ファイルからコードを読み込むブロック](/ja/components/code-and-data/code-from-file/)に `src` がありません。 **対処方法:** `src` にファイルのパスを指定してください。 |
| `MARKDOWN_CODE_SOURCE_UNSAFE` | `src`におけるパスは絶対パスであり、プロジェクトの範囲を越えており、もしくはシンボリックリンクまたはファイルが存在しない可能性があります。**対処方法:** ページに対して存在するファイルへの相対パスを指定してください。 |
| `MARKDOWN_CODE_SOURCE_INVALID` | ファイルが1 MiBを超えているか、UTF-8 で保存されていません。 **対処方法:** より小さいファイルを使うか、`lines` で必要な範囲を選んでください。 |
| `MARKDOWN_CODE_LINES_INVALID` | `lines` は `N` または `N-M` として記録されていません。**対処方法:** `lines=5` または `lines=5-12` を記録してください。 |
| `MARKDOWN_CODE_LANGUAGE_INVALID` | ハイライトの言語に不正な記号が含まれています。**対処方法:** 言語を小文字で指定してください。たとえば `php` または `json` など。 |
| `MARKDOWN_CODE_RANGE_INVALID` | `highlight` または `focus` で [コードブロック](/ja/components/code-and-data/code/)内の行番号がブロックの行数を上回っている、または範囲が逆に記録されている、または数字でない場合；または `start_after` および `end_before` が1行も残していない場合。**対処方法:** ブロックの最初の行から1行ずつ、カンマで区切って番号を記述してください。例：`highlight="1,4-6"`。 |
| `MARKDOWN_CODE_REGION_UNKNOWN` | ファイルに`region`の領域が存在しません。また、領域が`#endregion`で閉じられていないか、あるいはどの行にもテキストが含まれていません（`start_after`または`end_before`）。**対処方法:** ファイル内の領域にコメント（`// #region 名前`および`// #endregion 名前`）を付与するか、ラベルの名前およびテキストを修正してください。 |
| `MARKDOWN_CODE_OPTIONS_CONFLICT` | ファイルのフェーズは2つの方法で選択されています：`lines` と `region` または `start_after` と `end_before`。**対処方法:** 1つの方法だけを残してください。 |

## コンポーネントの参考資料

| コード | 原因と対処方法 |
| --- | --- |
| `MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID` | `component` は [コンポーネントの参照情報](/ja/components/code-and-data/component-reference/) に空またはタグの形式に一致しません。小文字のラテン文字、数字、および少なくとも1つのハイフンが必要です。**対処方法:** タグを指定してください。たとえば `component=sf-view-table`。 |
| `MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID` | `sections`は不明な部分を指定したり、部分を繰り返したり、スペースを含んで記録しています。**対処方法:** `overview`、`attributes`、`events`、`methods`、`css`、`accessibility`からスペースのないコンマ区切りで部分を一覧して記述してください。 |
| `COMPONENT_REFERENCE_MANIFEST_MISSING` | `component`のタグに対して`components/<ディレクトリ>/smart.manifest.json`ファイルが存在しません。フォルダは`sf-`のプレフィックスを持たないタグです。**対処方法:** コンポーネントのマニフェストをこのフォルダにコピーするか、タグを修正してください。 |
| `COMPONENT_REFERENCE_MANIFEST_INVALID` | `smart.manifest.json` または `component.json` — JSONオブジェクトではない、4MBを超える、シンボリックリンクで、別のタグ（`custom_element`）またはフィールド `inputs`、`events`、`methods`、`accessibility`、`css-variables` がオブジェクトではない。**対処方法:** コンポーネントのリリースマニフェスト（修正なし）を取得し、`custom_element` が `component` と一致することを確認してください。 |
| `COMPONENT_REFERENCE_DICTIONARY_INVALID` | 言語フォルダ内の`component-reference.json`辞書 — JSONではない。`"schema": "docara.component_reference.v1"`や`strings`は存在せず、他のキーまたは空の翻訳が含まれている。**対処方法:** `schema`、`strings`、必要に応じて`$comment`を残す。各行には空でない翻訳が必須である。 |
| `COMPONENT_REFERENCE_TRANSLATION_MISSING` | 辞書にマニフェストの行の翻訳は存在しません——通常、マニフェストの更新後にブロックが表示します。このメッセージは辞書とその最初の行を示します。**対処方法:** `strings` にこれらの行をマニフェストと同様に、翻訳とともに追加してください。CSS変数のキーは `css:<名前>` です。 |
| `COMPONENT_REFERENCE_TRANSLATION_STALE` | 言語の辞書に、サイトのどのブロック`:::component_reference`でも表示されない文字列があります。その原因は、マニフェストのテキストが変更されたか、またはコンポーネントがページから削除されたことです。この確認は、完全なビルド時にのみ行われます。**対処方法:** その文字列を削除するか、キーを新しいマニフェストのテキストに置き換えてください。 |

## インスールとプレビュー

| コード | 原因と対処方法 |
| --- | --- |
| `MARKDOWN_EMBED_LINK_REQUIRED` | [embed](/ja/components/images-and-files/embed/) 内のリンク数が1ではありません。 **対処方法:** 埋め込むコンテンツへのリンクを1つだけ残してください。 |
| `MARKDOWN_EMBED_LABEL_REQUIRED` | embed内のリンクにテキストがありません。**対処方法:** リンクのテキストを記入してください。これは、読み込み前に表示されます。 |
| `MARKDOWN_EMBED_URL_UNSAFE` | embedに含まれるリンクは危険なスキーマを使用しています。**対処方法:** `https://`を使用してください。 |
| `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` | URL が選択したプロバイダーまたは同意モードに対応していません。 **対処方法:** `provider` に指定したサービスの URL を使ってください。対応する URL は [embed](/ja/components/images-and-files/embed/) を参照してください。 |
| `MARKDOWN_EMBED_ID_INVALID` | `id` では embed に不正な記号が含まれています。**対処方法:** 小文字のラテン文字、数字、ハイフンを使用してください。 |
| `MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED` | ページのプレビューに含まれるリンク数が1ではありません。 **対処方法:** リンクを1つだけ残してください。 |
| `MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED` | プレビューではフレームのタイトルが表示されていません。**対処方法:** タイトルを追加してください。スクリーンリーダーがこれを読み取ることができます。 |
| `MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE` | リンクは別のサイトに向けられているか、ルートから記録されていない。**対処方法:** 同じサイトのルートから始まるパス（`/`を含む）を指定してください。 |

## コードの例

| コード | 原因と対処方法 |
| --- | --- |
| `MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED` | [example](/ja/components/blocks/example/) にはコードブロックがありません。**対処方法:** MarkdownまたはHTML、CSS、JavaScriptのコードブロックを追加してください。 |
| `MARKDOWN_EXAMPLE_SOURCE_ONLY` | 例に、コードブロックの外にテキストが含まれています。**対処方法:** 説明をコードブロックの外に移してください。 |
| `MARKDOWN_EXAMPLE_HTML_REQUIRED` | CSSまたはJavaScriptはありますが、HTMLはありません。**対処方法:** コードブロック`html`を追加してください。 |
| `MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID` | Markdown と HTML、CSS、または JavaScript の混在例。**対処方法:** 2つの別々の例を作成してください。 |
| `MARKDOWN_EXAMPLE_SOURCE_DUPLICATE` | 同じ言語のコードブロックが2つあります。 **対処方法:** 1つのブロックにまとめてください。 |
| `MARKDOWN_EXAMPLE_LABEL_INVALID` | 実行例のラベルが空です。 **対処方法:** ラベルを入力するか、属性を削除してください。 |
| `MARKDOWN_EXAMPLE_PREVIEW_INVALID` | `preview` は `auto`、`inline` または `sandbox` に等しくない。**対処方法:** 3つの値のいずれかを指定してください。 |
| `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` | `preview=inline`が指定されていますが、サンプルはスクリプトまたはスタイルを実行したり、テーマを変更したり（`theme_switch=true`）するか、デスクトップ用に作成されています（`viewport=desktop`）。その場合、独立したフレームが必要です。**対処方法:** `preview=inline`を削除するか、`preview=sandbox`を指定してください。 |
| `MARKDOWN_EXAMPLE_ID_INVALID` | `examples/` の例を指す `id` が不正です。 **対処方法:** `examples/` からの相対パスを小文字で記述し、区切りに `/` を使ってください。 |
| `MARKDOWN_EXAMPLE_ID_BODY_CONFLICT` | 例では、`id` とブロック内のコードが同時に存在しています。**対処方法:** どちらか一方だけを残してください。 |
| `MARKDOWN_EXAMPLE_SRC_UNSAFE` | `src` の例ページのアドレスは別のサイトにリダイレクトされるか、誤って記録されている。**対処方法:** このサイトのルートからそのパスまでを指定してください。たとえば `/ru/demo/`。 |
| `MARKDOWN_EXAMPLE_SRC_CONFLICT` | 全体のページの例では、同時に `src` と `id`、`preview` のログ（`log`、`log_console`、`log_open`）、`theme_switch` または `viewport` が存在します。**対処方法:** `src` だけを残してください。 |
| `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` | 使用例に `scroll=true` がありますが、`height` がありません。使用例のページをスクロールさせる高さがフレームにありません。**対処方法:** `height=480` のように `height` をピクセルで指定するか、`scroll=true` を削除してください。 |
| `MARKDOWN_EXAMPLE_LOG_REQUIRED` | 例に`log_open`または`log_console=false`がありますが、ログは含まれていません。**対処方法:** `log`でイベントを指定するか、`log_console=true`を有効にするか、その他の場合、このパラメータを削除してください。 |
| `MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID` | 例ページではタブが存在しないか、タブが空または重複しているか、または最初の`###`の前にテキストが含まれている。**対処方法:** `### ファイル名`でブロックを開始し、各見出しの下に`:::code`ブロックを設定してください。 |
| `MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED` | `id`の例はビルドプロジェクト外で使用されています。**対処方法:** サイトディレクトリ内の`docara build`でページをビルドしてください。 |
| `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` | 2つの実行例に同じ識別子が使われています。 **対処方法:** 例ごとに別の `id` またはラベルを指定してください。 |
| `MARKDOWN_EXAMPLE_INLINE_ID_CHECK_FAILED` | ページを解析できず、例の確認が不可能です。**対処方法:** サンプルの近くでビルドが報告したマークアップのエラーを修正してください。 |

## ランディングページブロック

### Hero

| コード | 原因と対処方法 |
| --- | --- |
| `MARKDOWN_HERO_H1_REQUIRED` | [ヒーロー](/ja/components/layout/hero/) は1レベルの見出しで始まらない。**対処方法:** 1行目には `# タイトル` を設定してください。 |
| `MARKDOWN_HERO_DESCRIPTION_REQUIRED` | 一つまたは二つの段落の説明がありません。**対処方法:** タイトルの後に一つまたは二つの段落を追加してください。 |
| `MARKDOWN_HERO_STRUCTURE_INVALID` | hero には、見出し、段落、リンク・ボタン、および画像以外の要素が含まれています。**対処方法:** リストや表、その他ブロックを削除してください。 |
| `MARKDOWN_HERO_LINK_REQUIRED` | ボタンにテキストが表示されていません。**対処方法:** リンクのテキストを入力してください。 |
| `MARKDOWN_HERO_LINK_UNSAFE`, `MARKDOWN_HERO_IMAGE_UNSAFE` | リンクまたは画像が危険なスキーマを使用しています。**対処方法:** `https://`またはサイト内のパスを使用してください。 |
| `MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID` | 複数の画像があります。**対処方法:** 1つだけを残してください。 |
| `MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED` | `media=side` または `media=background` で画像が表示されません。**対処方法:** 1つの画像を追加してください。 |
| `MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN` | `media=none`ですが、heroに画像があります。**対処方法:** 画像を削除するか、`media=side`を指定してください。 |
| `MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE` | `media=side` に `layout=split` が含まれていない。**対処方法:** `layout=split` を追加してください。 |
| `MARKDOWN_HERO_SIDE_ALT_REQUIRED` | サイドイメージにalt属性が設定されていません。**対処方法:** `![説明](...)`に画像の説明を追加してください。 |
| `MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN` | 背景画像にはalt属性があります。背景は意味をもたず、スクリーンリーダーはそれを読み取るべきではありません。**対処方法:** altを空にします。`![](...)`。 |
| `MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED` | 背景の設定は`media=background`が指定されていません。**対処方法:** `media=background`を追加するか、背景の設定を削除してください。 |
| `MARKDOWN_HERO_SIDE_IMAGE_UNSAFE`, `MARKDOWN_HERO_BACKGROUND_UNSAFE` | 画像が`assets/`サイトに見つからないか、サポートされていない形式です。**対処方法:** ファイルを`assets/`に配置し、パス`/assets/...`を指定してください。 |
| `MARKDOWN_HERO_SIDE_IMAGE_CASE_MISMATCH`, `MARKDOWN_HERO_BACKGROUND_CASE_MISMATCH` | 文字の大小がファイル名と一致していません。**対処方法:** パスを修正してください。 |
| `MARKDOWN_HERO_SIDE_IMAGE_CONTEXT_INVALID`, `MARKDOWN_HERO_BACKGROUND_CONTEXT_INVALID` | `/assets/`に使用されている画像ファイルは`content/<言語>/`の外で参照されています。**対処方法:** 言語ディレクトリのページでheroを使用してください。 |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` — カテゴリ内のエフェクト名ではなく、`https://.../effect.json` でもない。**対処方法:** エフェクト名を指定してください。たとえば `aurora-curtain`。 |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect_theme`、`effect_settings`、または`effect_data`が指定されているが`effect`は指定されていない。**対処方法:** `effect`を追加するか、これらの属性を削除してください。 |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings`はJSONオブジェクトではありません。**対処方法:** 設定を`{"speed": 0.5}`として記録してください。 |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | `effect_data`のファイルがサイトフォルダ内に存在しません。**対処方法:** パスを確認してください。パスは`docara.json`のフォルダから数えられます。 |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | `effect_data`ファイルはJSONとして読み込めず、1MB以上です。**対処方法:** JSONを修正するか、ファイルサイズを減らしてください。 |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` — 絶対パス、`..`付きパス、参照、ファイルが`.json`でない、またはアドレスから取得したエフェクトの名前が`id`に一致しない。**対処方法:** サイトフォルダにファイル`.json`を配置し、その相対パスを指定してください。 |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | バックグラウンド効果とバックグラウンド画像を同時に使用しない。**対処方法:** どちらか一方だけを使用してください。 |

バックグラウンド効果のコードは`docara.json`に依存しており、[バックグラウンド効果](/ja/reference/errors/site/#背景エフェクト)のセクションで説明されています。

### Features, logos, CTA, showcase, promo, columns, surface

| コード | 原因と対処方法 |
| --- | --- |
| `MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED` | features には一つの単純なリストが含まれていません。**対処方法:** 1つのリスト `-` を残し、内側の項目を含めないでください。 |
| `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` | 項目が2個未満または6個を超えています。 **対処方法:** 2個から6個までにしてください。 |
| `MARKDOWN_FEATURES_ITEM_CONTENT_INVALID` | 1つの段落またはサポートされない要素が含まれている場合。**対処方法:** ポイント内に1つの段落テキストを残してください。 |
| `MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED` | テキストが表示されていない項目です。**対処方法:** テキストを追加してください。 |
| `MARKDOWN_FEATURES_IMAGE_UNSAFE` | 該当項目の画像は危険なスキーマを使用しています。**対処方法:** `https://`またはサイトパスを使用してください。 |
| `MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED` | [logos](/ja/components/images-and-files/logos/) には1つの平たいリストがありません。**対処方法:** 1つのリスト `-` を残してください。 |
| `MARKDOWN_LOGOS_ITEM_COUNT_INVALID` | ロゴが2個未満または12個を超えています。 **対処方法:** 2個から12個までにしてください。 |
| `MARKDOWN_LOGOS_ITEM_CONTENT_INVALID` | 項目に含まれる段落の数が1ではありません。 **対処方法:** 項目には画像1枚、または画像を含むリンク1つだけを残してください。 |
| `MARKDOWN_CTA_LINK_REQUIRED` | CTAには正確に1つのリンクボタンのみを設定してください。**対処方法:** 1つのリンクボタンを残してください。 |
| `MARKDOWN_CTA_LINK_UNSAFE` | リンクは危険なスキーマを使用しています。**対処方法:** `https://`またはサイトパスを使用してください。 |
| `MARKDOWN_SHOWCASE_HEADING_REQUIRED`, `MARKDOWN_PROMO_HEADING_REQUIRED` | ブロックは必要なレベルの見出しで始まらない。**対処方法:** 1行目には適切なレベルの見出しが必要です。 |
| `MARKDOWN_SHOWCASE_STRUCTURE_INVALID`, `MARKDOWN_PROMO_STRUCTURE_INVALID` | ブロックには段落、リンク、または最後に1枚の画像以外の要素が含まれています。**対処方法:** 過剰な要素を削除し、画像を最後に配置してください。 |
| `MARKDOWN_SHOWCASE_DESCRIPTION_REQUIRED`, `MARKDOWN_PROMO_DESCRIPTION_REQUIRED` | 説明の段落が存在しません。**対処方法:** タイトルの後に段落を追加してください。 |
| `MARKDOWN_SHOWCASE_IMAGE_REQUIRED`, `MARKDOWN_PROMO_IMAGE_REQUIRED` | 画像がありません。**対処方法:** ブロックの最後に画像を追加してください。 |
| `MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED` | 画像のalt属性が空です。**対処方法:** 画像の内容を説明してください。 |
| `MARKDOWN_SHOWCASE_IMAGE_UNSAFE`, `MARKDOWN_PROMO_IMAGE_UNSAFE`, `MARKDOWN_SHOWCASE_LINK_UNSAFE`, `MARKDOWN_PROMO_LINK_UNSAFE` | 画像またはリンクが危険なスキーマを使用しています。**対処方法:** `https://`またはサイトパスを使用してください。 |
| `MARKDOWN_SHOWCASE_LINK_REQUIRED`, `MARKDOWN_PROMO_LINK_REQUIRED` | URLにテキストがありません。**対処方法:** URLにテキストを入力してください。 |
| `MARKDOWN_COLUMNS_REGION_COUNT_INVALID` | 列が2列未満または4列を超えています。 **対処方法:** 内容を2～4列に分けてください。 |
| `MARKDOWN_COLUMNS_SEPARATOR_INVALID` | カラム間には、`---`で区切られた空の行が存在しません。**対処方法:** カラム間には、空の行で囲まれた`---`を挿入してください。 |
| `MARKDOWN_COLUMNS_REGION_EMPTY` | 一つのカラムが空です。**対処方法:** そのカラムにテキストを追加するか、カラムの数を減らしてください。 |
| `MARKDOWN_COLUMNS_RATIO_MISMATCH` | `ratio` の比率の数が列数と一致しません。たとえば2列に `ratio=2/1/1` を指定しています。 **対処方法:** `ratio=2/1` のように列ごとに値を1つ指定するか、パラメーターを削除してください。 |
| `MARKDOWN_CONTAINER_WIDTH_REQUIRED` | [container](/ja/components/layout/columns/#ブロック幅) ブロックに `width` がありません。 **対処方法:** `width=1/2` のような幅の比率、または `width=full` を指定してください。 |
| `MARKDOWN_CONTAINER_ALIGN_INVALID` | 幅が`1/4`または`3/4`のブロック`container`は中央に配置できません。十二のカラムを均等に分割しないからです。**対処方法:** `1/3`、`1/2`、または`2/3`を使用するか、行の開始または終端にブロックを配置（`align=start`、`align=end`）してください。 |
| `MARKDOWN_CONTAINER_CONTENT_REQUIRED` | `container` ブロックにはvisibleなコンテンツがありません。**対処方法:** テキストまたはブロックに内容を記述してください。または、空のブロックを削除してください。 |
| `MARKDOWN_SURFACE_CONTENT_REQUIRED` | [Surface](/ja/components/layout/surface/) が空です。**対処方法:** 内容を追加してください。 |
| `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` | フォンの位置は`background_image`を含んでいません。**対処方法:** `background_image`を追加するか、位置設定を削除してください。 |
| `MARKDOWN_SURFACE_OVERLAY_REQUIRED` | `overlay_strength` は `overlay=none` で指定されています。**対処方法:** `overlay=light` または `overlay=dark` を指定してください。 |
| `MARKDOWN_SURFACE_BACKGROUND_UNSAFE`, `MARKDOWN_SURFACE_BACKGROUND_CASE_MISMATCH`, `MARKDOWN_SURFACE_BACKGROUND_CONTEXT_INVALID` | 背景画像が`assets/`に見つかりません。パスの文字の大小が異なるか、またはページが`content/<言語>/`の外に存在しています。**対処方法:** ファイルを`assets/`に配置し、正確なパス`/assets/...`を指定してください。 |

## 小規模なコンポーネント：アイコン、バージョンタグ、ボタン、キー

小文字のコンポーネントは、段落内に記述されます：`:icon[名前]{...}`、`:badge[テキスト]{...}`、`:button[テキスト]{...}`、`:kbd[キー]`。各パラメータの詳細は、そのページで説明されています：[マーク](/ja/components/inline/icon/)、[バージョンタグ](/ja/components/inline/badge/)、[リンクボタン](/ja/components/inline/button/)、[ボタン](/ja/components/inline/kbd/)。

| コード | 原因と対処方法 |
| --- | --- |
| `CONTENT_COMPONENT_ICON_UNKNOWN` | その名前のマークは、Docaraが提供するMaterial Symbolsのセットに存在しません。ほとんどの場合、誤字誤記です。`:icon[setings]`が`:icon[settings]`の誤りです。**対処方法:**[すべてのマークのリスト](/ja/components/inline/icon/#アイコン名の一覧)でその名前のマークを検索し、正しい名前へ修正してください。 |
| `CONTENT_COMPONENT_SLOT_INVALID` | マークの名前には大文字やスペース、その他記号（例：`:icon[Search]`）が含まれている場合があります。**対処方法:** マークの名前は小文字のラテン文字、数字、および`_`を使用してください。例：`check_circle`。 |
| `CONTENT_COMPONENT_PROP_UNKNOWN` | このコンポーネントにはそのパラメータ（たとえば`:kbd[Esc]{size=1}`）が存在しません。**対処方法:** パラメータを削除するか、コンポーネントのページでその名前を修正してください。 |
| `CONTENT_COMPONENT_PROP_INVALID` | パラメータの値が許容される値のリストに含まれない場合（例：`:icon[search]{weight=bold}`）またはボタンが安全な`href`を持たない場合です。**対処方法:** コンポーネントのページから値を取得してください。 |
| `CONTENT_COMPONENT_PROP_COMBINATION_INVALID` | 個々のパラメータは正しいが、組み合わせると動作しない。たとえば `:icon[search]{variant=main}` はコンテナなしで動作しない。**対処方法:** `container=square` または `container=circle` を追加するか、`variant` を削除する。 |
| `CONTENT_COMPONENT_ICON_CATALOG_INVALID` | アイコンセットファイルがDocaraで破損しているか、互いに一致していない可能性があります。**対処方法:** Composerを使用してDocaraを再インストールしてください。もしエラーが再発する場合は、Docaraのリポジトリにその事象を報告してください。 |

## コンポーネントとそのパラメータ

SIMAI Frameworkのコンポーネントは、JSON形式のパラメータを持つブロックによって呼び出されます。各コンポーネントのパラメータ一覧は、[コンポーネントカタログ](/ja/components/)の該当ページで確認できます。

| コード | 原因と対処方法 |
| --- | --- |
| `FRAMEWORK_COMPONENT_UNSUPPORTED` | このバージョンのDocaraのカタログにはコンポーネントが存在しません。**対処方法:** そのコンポーネントをカタログから取得してください。似たHTML要素で置き換えることは避けてください。 |
| `FRAMEWORK_COMPONENT_ID_INVALID` | コンポーネントの名前が誤って記載されています。**対処方法:** コンポーネントのページから名前をコピーしてください。 |
| `FRAMEWORK_DIRECTIVE_UNCLOSED` | コンポーネントブロックは閉じていません。**対処方法:** 閉じる行を追加してください。 |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | コンポーネントのパラメータは正しいJSONではありません。**対処方法:** 引号とコンマを確認してください。 |
| `FRAMEWORK_DIRECTIVE_PROPS_INVALID` | パラメータは`{...}`オブジェクトとして記録されていません。**対処方法:** パラメータを角括弧で囲みます。 |
| `FRAMEWORK_DIRECTIVE_NESTING_UNSUPPORTED` | コンポーネントが別のコンポーネントまたはブロックにネストされています。**対処方法:** そのコンポーネントをページの上層レベルに移動してください。 |
| `FRAMEWORK_DIRECTIVE_INDENTATION_UNSUPPORTED` | コンポーネントブロックはインデントで始まります。**対処方法:** インデントを削除してください。 |
| `FRAMEWORK_DIRECTIVE_MARKDOWN_INVALID` | ページがUTF-8エンコーディングではありません。**対処方法:** ファイルをUTF-8エンコーディングに保存してください。 |
| `FRAMEWORK_PROP_UNKNOWN` | コンポーネントにはそのパラメータが存在しません。メッセージに`コンポーネント:パラメーター`が記載されています。**対処方法:** パラメータを削除するか、名前を修正してください。 |
| `FRAMEWORK_PROP_REQUIRED` | 必須パラメータが指定されていません。**対処方法:** それを追加してください。 |
| `FRAMEWORK_PROP_MANAGED` | パラメータはDocara自体を指定します。たとえば、識別子です。**対処方法:** 関数呼び出しからこれを削除してください。 |
| `FRAMEWORK_PROP_TYPE_INVALID` | タイプが不正な値の場合、たとえば数値の代わりに文字列。**対処方法:** タイプを修正してください。メッセージには期待されるタイプが示されています。 |
| `FRAMEWORK_PROP_ENUM_INVALID` | 値が許容される値のリストに含まれていません。**対処方法:** コンポーネントのページから値を取得してください。 |
| `FRAMEWORK_PROP_MINIMUM_INVALID`, `FRAMEWORK_PROP_MAXIMUM_INVALID` | 数値が最小値を下回るか、最大値を超えています。 **対処方法:** 許容範囲内の数値を指定してください。 |
| `FRAMEWORK_PROP_MIN_LENGTH_INVALID`, `FRAMEWORK_PROP_MAX_LENGTH_INVALID` | 文字列が許容される長さよりも短いか長い。**対処方法:** 文字を短くしたり、長くしたりしてください。 |
| `FRAMEWORK_PROP_PATTERN_INVALID` | 文字列がパラメータのフォーマットに一致しません。**対処方法:** コンポーネントのページでフォーマットを確認してください。 |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | パラメータの値は`simai-framework.lock.json`サイトで禁止されています。静的サイトはこの機能をサポートしていません。たとえば`"closable": true`または`"type": "success"`ではサポートされていますが、`ui.alert`ではサポートされていません。通知に記載されているのは`コンポーネント:パラメーター`です。**対処方法:** 他の値を選択してください。禁止されている値のリストは、[Smart-コンポーネント ui.*](/ja/components/simai-framework/smart-ui/)のページで確認できます。 |
| `SMART_PROPS_INVALID` | スマートコンポーネントのパラメータが検証に合格しません。メッセージにフィールドのパスが含まれています。**対処方法:** スマートコンポーネントの仕様とパラメータを確認してください。 |
| `TYPED_COMPONENT_UNSUPPORTED` | このようなブロックはDocaraに存在しません。**対処方法:** [コンポーネントカタログ](/ja/components/)でブロックの名前を確認してください。 |

## ページの構造

Docaraがページをブロックに分割し、各開いているブロックが正しく閉じられており、許可された場所に存在しているかを検証します。

| コード | 原因と対処方法 |
| --- | --- |
| `DOCUMENT_TYPED_DIRECTIVE_UNCLOSED`, `DOCUMENT_COMPONENT_BLOCK_UNCLOSED`, `DOCUMENT_SMART_UNCLOSED` | ブロックに閉じる行がありません。**対処方法:** 開始行に含まれるコロンの数と同じ数のコロンを含む行（`:::`）を追加してください。 |
| `DOCUMENT_TYPED_DIRECTIVE_NESTED_FORBIDDEN`, `DOCUMENT_COMPONENT_BLOCK_NESTED_FORBIDDEN`, `DOCUMENT_SMART_NESTED_FORBIDDEN` | ブロックの内部に、ネストされたブロックを含まないブロックが存在しています。**対処方法:** 内部のブロックを外部に移動してください。他のブロックは、[バンド](/ja/components/layout/surface/)、[グリッド](/ja/components/layout/grid/)、[カード](/ja/components/layout/card/)のみを受付します。どの要素が対象かは、ブロックのページ上に記載されています。 |
| `DOCUMENT_COMPONENT_ALIAS_UNKNOWN` | `:::`の後に、Docaraのブロックやプロジェクトのコンポーネントに含まれない名前が指定されています。**対処方法:** [コンポーネントのカタログ](/ja/components/)でその名前を確認してください。 |
| `DOCUMENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `DOCUMENT_COMPONENT_SLOT_REQUIRED` | ブロックは空で、表示すべきコンテンツが存在しません。**対処方法:** ブロックにテキストを追加するか、ブロックを削除してください。 |
| `DOCUMENT_COMPONENT_BLOCK_CHILD_INVALID`, `DOCUMENT_IR_EXAMPLE_COMPONENT_BOUNDARY_INVALID` | コードブロックが別のブロック内で始まって外で終わるか、その逆になっています。 **対処方法:** `:::` の行より前にコードブロックを閉じてください。コード自体に `:::` が含まれる場合は、4個のバッククォートまたは `~~~` で囲んでください。 |
| `DOCUMENT_IR_CODE_BLOCK_UNCLOSED` | コードブロックに終了のブロックがありません。**対処方法:** 開始の行と同じ引用符を使用した行を追加してください。 |
| `DOCUMENT_IR_CODE_BLOCK_OPENING_INVALID` | コードブロックの開始行で、区切り文字が3個未満、または `` ` `` と `~` が混在しています。 **対処方法:** バッククォート3個またはチルダ3個で始め、その後に言語を指定してください。 |
| `DOCUMENT_IR_EXAMPLE_UNCLOSED` | [例](/ja/components/blocks/example/) には終端行 `:::` がありません。**対処方法:** 例の最後のコードブロックの後にその行を追加してください。 |
| `DOCUMENT_HTML_COMMENT_UNCLOSED` | コメント `<!--` は閉じられていません。**対処方法:** `-->` を追加してください。 |
| `DOCUMENT_DIRECTIVE_LIMIT_EXCEEDED` | ページのブロック数が128個を超えています。 **対処方法:** ページを分割してください。 |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MIN` | 帯またはグリッドが空です。 **対処方法:** 内容を追加するか、ブロックを削除してください。 |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MAX` | ブロック内に許容数を超える子要素があります。たとえば1つの帯に64枚を超えるカードがあります。 **対処方法:** 内容を複数のブロックに分けてください。 |
| `DOCUMENT_CONTAINER_CHILD_FORBIDDEN`, `DOCUMENT_CONTAINER_SMART_CHILD_FORBIDDEN` | ブロック内に許可されていない子要素があります。たとえば帯の中に別の帯を置いたり、埋め込み可能として定義されていないプロジェクトコンポーネントを配置した場合です。 **対処方法:** 子ブロックを外に移してください。使用できる子要素は各ブロックのページで確認できます。 |
| `DOCUMENT_CONTAINER_DEPTH_EXCEEDED` | ブロックの入れ子が深すぎます。 **対処方法:** 「帯 → グリッド → カード」が最も深い構成です。この範囲に収めてください。 |
| `DOCUMENT_SMART_PROPS_JSON_INVALID` | コンポーネントのパラメーター — 修正されていないJSONです。**対処方法:** 引号とコンマを確認してください。 |
| `DOCUMENT_SMART_PROPS_INVALID` | コンポーネントのパラメータが`{…}`オブジェクトとして記録されていません。**対処方法:** パラメータを{}（カッコ）で囲み直してください。 |
| `DOCUMENT_IR_INPUT_INVALID` | ページをUTF-8としてテキストで読み込めませんでした。**対処方法:** ファイルをUTF-8で保存してください。 |

## プロジェクトのコンポーネント

プロジェクトのコンポーネントは`smart/`フォルダに配置され、パラメータをJSONで指定してブロック`:::project.名前`から呼び出されます。その作成方法については、「スマートコンポーネント」セクションで説明されています。[「Smart-コンポーネント」](/ja/development/smart-components/)

| コード | 原因と対処方法 |
| --- | --- |
| `PROJECT_SMART_ROOT_UNSAFE` | `docara.json` では `smart` の名前空間が宣言されていますが、`smart/` のフォルダは存在しないか、またはシンボリックリンクです。**対処方法:** プロジェクトのルートに通常のフォルダ `smart/` を作成してください。 |
| `PROJECT_SMART_TREE_UNSAFE` | フォルダ `smart/` にはシンボリックリンクまたはファイルが存在しません。**対処方法:** リンクを実際のファイルに置き換えてください。 |
| `PROJECT_SMART_CONFIGURATION_INVALID` | `docara.json` の `smart` セクションが誤って記録されています。**対処方法:** `{"smart": {"namespace": "project"}}` を記述してください。 |
| `PORTABLE_SMART_PROPS_INVALID`, `PORTABLE_SMART_PROP_POLICY_FORBIDDEN` | コンポーネントのパラメータが検証に合格していませんまたはMarkdownから設定することはできません。メッセージにはコンポーネント名およびパラメータ名が含まれます。**対処方法:** `docara inspect smart <名前> --json`を確認してください。 |
| `PORTABLE_SMART_VIEW_UNKNOWN`, `PORTABLE_SMART_PRESET_UNKNOWN` | コンポーネントにそのビュー（`view`）またはプレセット（`preset`）は存在しません。**対処方法:** `docara inspect smart <名前> --json`から名前を取得するか、パラメータを削除してください。 |
| `PORTABLE_SMART_REQUIRED_SLOT_MISSING` | 必須のスロットが埋まっていません。たとえば、ドロップダウンリストの選択肢などです。**対処方法:** このスロットに子要素を追加してください。 |
| `PORTABLE_SMART_CHILD_SLOT_FORBIDDEN`, `PORTABLE_SMART_CHILD_COUNT_INVALID`, `PORTABLE_SMART_CHILD_INVALID`, `PORTABLE_SMART_CHILDREN_INVALID`, `PORTABLE_SMART_CHILDREN_COLLISION`, `PORTABLE_SMART_SLOTS_INVALID` | コンポーネントの子要素が正しく記述されていません。不正なスロット、大きすぎるスロット、不適切なタイプ、または呼び出しと表示で2回設定されています。**対処方法:** `docara inspect smart <名前> --json`とスロットおよび子要素を確認してください。 |
| `PORTABLE_SMART_PARENT_FORBIDDEN` | コンポーネントは、それを受け取らないコンポーネントの内部に存在しています。**対処方法:** そのコンポーネントを外部に移すか、許可された親コンポーネントを選択してください。 |
| `PORTABLE_SMART_COMPOSITION_DEPTH_EXCEEDED` | コンポーネントが互いに非常に深い階層でネストされています。**対処方法:** ネストの深さを減らしてください。 |
| `PORTABLE_SMART_ARTIFACT_INVALID`, `PORTABLE_SMART_ARTIFACT_UNSAFE`, `PORTABLE_SMART_CONTRACT_INVALID`, `PORTABLE_SMART_PROVIDER_MISMATCH`, `PORTABLE_SMART_LEGACY_ADAPTER_INVALID` | コンポーネントのファイルが`smart/<名前>/`で損傷しているか、`manifest.json`の記述と一致しないか、または正しい場所にない。**対処方法:** `docara validate smart <名前>`を実行し、指定されたファイルを修正してください。新しいコンポーネントの場合、`docara scaffold smart <名前> --dry-run`から始めます。 |

## 例: examples フォルダ内の一般的な例

一般的な例は `examples/<パス>/` に保存されており、`:::example {id="<パス>"}` で呼び出されます。詳細は[「インタラクティブな例」](/ja/components/blocks/example/#プロジェクトで共有する例)のページをご覧ください。

| コード | 原因と対処方法 |
| --- | --- |
| `PROJECT_EXAMPLES_ROOT_MISSING` | プロジェクトのルートに`examples/`のフォルダが存在しません。**対処方法:** `docara.json`の隣にそのフォルダを作成してください。 |
| `PROJECT_EXAMPLE_NOT_FOUND` | サンプルのフォルダは`id`はありません。**対処方法:** パスを確認してください。`id="utilities/animation-duration"`は`examples/utilities/animation-duration/`を検索しています。 |
| `PROJECT_EXAMPLE_CASE_COLLISION` | `id`の文字の大小がフォルダ名と一致していません。または、フォルダ内に文字の大小だけが異なる2つのファイルがあります。**対処方法:** フォルダパスを小文字で指定し、重複ファイルを再命名してください。 |
| `PROJECT_EXAMPLE_PATH_ESCAPE`, `PROJECT_EXAMPLE_PATH_INVALID` | 例のパスが`examples/`を超えているか、フォルダが読み込めない場合。**対処方法:** 例を`examples/`内の通常のフォルダに配置してください。リンクは含めないでください。 |
| `PROJECT_EXAMPLE_FILE_FORBIDDEN` | 基本ファイル以外に置けるのは `assets/` と HTML・CSS・JS の言語別ファイルだけです。ファイル名には `docara.json` の `locales` で宣言したコードを使い、その他のファイルは `assets/` に移してください。 |
| `PROJECT_EXAMPLE_BASE_SOURCE_MISSING` | `index.ja.html` などの言語別ファイルがあり、基本ファイルがありません。HTML の翻訳がない言語で表示する `index.html` を追加してください。 |
| `PROJECT_EXAMPLE_SOURCE_INVALID` | `index.html`、`index.css`、`index.js` のいずれかが1 MiBを超えている、UTF-8 ではない、またはシンボリックリンクやハードリンクです。 **対処方法:** ファイルを UTF-8 で保存し、サイズを縮小してください。 |
| `PROJECT_EXAMPLE_ASSET_ROOT_INVALID` | `assets` はサンプルフォルダではありません。**対処方法:** それをフォルダとして置き換えてください。 |
| `PROJECT_EXAMPLE_ASSET_INVALID` | `assets/` のファイルがリンクである、10 MiBを超えている、またはテキストが UTF-8 ではありません。 **対処方法:** 通常のファイルに置き換え、サイズを縮小してください。 |
| `PROJECT_EXAMPLE_ASSET_TYPE_FORBIDDEN` | `assets/`形式のファイルはサポートされていません。**対処方法:** AVIF、CSS、GIF、ICO、JPEG、JS、JSON、MP3、MP4、OTF、PDF、PNG、SVG、TTF、TXT、WAV、WebM、webmanifest、WebP、WOFF、またはWOFF2を使用してください。 |
| `PROJECT_EXAMPLE_ASSET_TOTAL_LIMIT` | `assets/` の1つの例のファイルの総和が50MiBを超えています。**対処方法:** 大きなファイルを縮小または削除してください。 |

## ページの確認

これらの発見は`docara validate page <パス>`および`docara inspect page`で、ビルド前に確認されます。

| コード | 原因と対処方法 |
| --- | --- |
| `PAGE_LINK_TARGET_MISSING` | リンクは存在しないサイトのページに向けられています。**対処方法:** リンクのアドレスを修正してください。 |
| `PAGE_ASSET_MISSING` | 画像が存在しないファイルを参照しています。**対処方法:** ファイルを `assets/` に配置するか、パスを修正してください。 |

## 目次とページ内検索

| コード | 原因と対処方法 |
| --- | --- |
| `DOCUMENT_OUTLINE_DEPTH_INVALID` | `reading.toc_depth` が 2 から 6 までの範囲外です。**対処方法:** 2 から 6 の間の数値を指定してください。 |
| `DOCUMENT_OUTLINE_HEADING_TEXT_REQUIRED` | テキストのないヘッダー、たとえばalt属性のない画像1枚のみのケース。**対処方法:** テキストまたは画像のalt属性を追加してください。 |
| `DOCUMENT_OUTLINE_INVALID_UTF8`, `SEARCH_TEXT_INVALID_UTF8` | このページはUTF-8以外のバイトで構成されています。**対処方法:** ファイルをUTF-8に保存してください。 |
