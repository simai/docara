---
description: "Docara のエラーコードと、その原因、対処方法をまとめます。メッセージの読み方、共通の設定エラー、分野別の診断を確認できます。"
tags: [error, errors, error-code, diagnostics]
---

# エラーコード

ビルドやコマンドが停止すると、Docara は角括弧で囲んだコードと短い英語の説明を表示します。

```text
[FRONT_MATTER_KEY_UNKNOWN] Supported keys: title, description, ... Source [content/ja/start.md], line [3], column [1].
```

コードは言語やバージョンによって変わらないため、エラーの検索に使えます。その後の説明は修正するファイル、行、フィールドを示します。`--json` を指定した場合も、診断一覧の `code` フィールドに同じコードが入ります。

元の Markdown、`docara.json`、`section.json`、`<page>.page.json`、`lang.json`、`redirects.json` を修正して再ビルドしてください。`build_local` や `build_production` 内を編集しても、次のビルドで置き換えられます。

## 診断の内容

各エラーには固定コード、重要度、安全に表示できるファイルパス、フィールドの JSON Pointer、ファイル内の行と列、担当する所有者、値の出典、対処方法が含まれます。通常の出力、`--json`、任意の MCP アダプターは、同じ `OperationResult` を異なる形式で表します。

```bash
docara doctor --json
docara atlas --json
docara inspect smart ui.dropdown --json
docara inspect page /ja/start/component-model/ --json
docara schema smart --json
```

ビルド記録は、ページの URL を、元のファイルと設定の連鎖、エンジンと SIMAI Framework のバージョン、コンポーネント定義・テンプレート・アセットのハッシュ、解析済み文書のハッシュ、各値の出典と対応付けます。非公開の絶対パスは含みません。リファレンスのフィールド表は、各フィールドのスキーマ内の位置を `resources/schemas/<file>#<pointer>` で示します。

エラーがファイルを指している場合は、該当するパス、フィールド、行を修正してください。その後 `doctor` または `validate` を再実行し、プレビューとビルドを行います。値の出典を修正するためにビルド記録を編集しないでください。

## 分野別のエラーコード

| 分野 | 内容 |
| --- | --- |
| [ページと Markdown のエラー](/ja/reference/errors/content/) | フロントマター、Markdown ブロック、コンポーネントとパラメーター、目次 |
| [サイト設定のエラー](/ja/reference/errors/site/) | リダイレクト、言語と翻訳、検索、背景エフェクト、404 ページ、サイトの URL、テーマ、ブランド、ポータル |
| [ビルドのエラー](/ja/reference/errors/build/) | プロジェクトのルートとパス、設定の階層、1ページの再ビルド、出力ファイル、ビルドディレクトリの置き換え |
| [開発ツールのエラー](/ja/reference/errors/developer/) | `scaffold`、`preview`、`qa`、`documentation`、ローカル MCP |
| [SIMAI Framework 配布物のエラー](/ja/reference/errors/framework/) | ロックファイル `simai-framework.lock.json`、プリセット、読み込みの警告、Framework ファイルの検証 |
| [外観と拡張のエラー](/ja/reference/errors/extend/) | メニューとレイアウト領域、シェルの独自構成、データバインディング、プロジェクトのコンポーネント、レイアウト、セクション、構成レシピ |
| [更新時のエラー](/ja/reference/errors/upgrade/) | `upgrade` コマンドとロールバック |
| [ビルド検証の診断マーカー](/ja/reference/errors/verify-static/) | `@` で始まる `verify-static` のマーカー |
| [ドキュメント品質の診断](/ja/reference/errors/quality/) | `docara qa report` による、網羅性、鮮度、見つけやすさ、読みやすさ、アクセシビリティ、リンクの指摘 |
| [内部エラー](/ja/reference/errors/internal/) | Docara 自体の検証、失敗時の対処、検証成功を示すマーカー |

## 共通のコード

以下のコードは、どのプロジェクトでも設定ファイルやディレクトリ構造を検証するときに返ることがあります。

| コード | 原因と対処方法 |
| --- | --- |
| `JSON_INVALID` | 設定ファイルの JSON が不正です。余分なカンマ、カンマの欠落、単一引用符、コメントなどが原因です。 **対処方法:** メッセージに示されたファイルの構文を修正してください。JSON を検証できるエディターなら該当箇所を確認できます。 |
| `JSON_OBJECT_REQUIRED` | ファイルの内容がオブジェクト `{...}` ではなく、配列、文字列、数値になっています。 **対処方法:** 設定を波括弧で囲んでください。 |
| `SCHEMA_VALIDATION_FAILED` | 未知のフィールド、型の不一致、許可されていない値のいずれかです。メッセージには `/settings/theme` のような JSON Pointer が表示されます。 **対処方法:** [サイト設定](/ja/reference/docara-json/)、[セクション設定](/ja/reference/section-and-page/)、[ページ設定](/ja/reference/section-and-page/)を確認し、定義にないフィールドを削除してください。 |
| `FILE_NOT_FOUND` | `docara.json` または、そこから参照する `simai-framework.lock.json` などの必須ファイルがありません。 **対処方法:** サイトのディレクトリで実行するか、ファイルを復元してください。`framework_lock` のパスはサイトのディレクトリを基準とします。 |
| `SYMLINK_FORBIDDEN`, `ROOT_SYMLINK_FORBIDDEN` | コンテンツへのパスまたはサイトディレクトリそのものがシンボリックリンクを経由しています。 **対処方法:** リンクを実ファイルまたは実ディレクトリに置き換えてください。Docara はプロジェクト外を読み取らないよう、リンクをたどりません。 |
| `PATH_ESCAPE_FORBIDDEN` | 設定のパスが `../` などでサイトのディレクトリの外を指しています。 **対処方法:** プロジェクト内のパスを指定してください。 |
| `CONTENT_ROOT_INVALID`, `CONTENT_ROOT_NOT_FOUND` | `content_root` が空、安全でない、または存在しないディレクトリを指しています。 **対処方法:** `content` など、Markdown のある既存ディレクトリへの相対パスを指定してください。 |
| `PAGE_EXTENSION_INVALID` | ページの拡張子が `.md` または `.markdown` ではありません。 **対処方法:** ファイル名を変更してください。 |
| `PAGE_OUTSIDE_CONTENT_ROOT` | ページが `content_root` の外にあります。 **対処方法:** コンテンツディレクトリに移すか、`content_root` を修正してください。 |
| `PORTABLE_OUTPUT_COLLISION`, `PAGE_SOURCE_ROUTE_AMBIGUOUS` | `guide.md` と `guide/index.md` など、2つのページが同じ URL になります。 **対処方法:** 一方だけを残すか、他方を改名してください。 |
| `FILE_INVALID` | 設定のパスがディレクトリなど、通常のファイル以外を指しています。 **対処方法:** ファイルへのパスを指定してください。 |
| `PAGE_SOURCE_EXTENSION_INVALID` | コンテンツディレクトリ内のページの拡張子が `.md` ではありません。 **対処方法:** 拡張子を `.md` に変更してください。 |
| `PAGE_SOURCE_PATH_INVALID`, `PAGE_SOURCE_OUTSIDE_LOCALE_ROOT` | ページのパスが `..` を含むか、言語ディレクトリの外を指しています。 **対処方法:** ページを該当言語のディレクトリ内に置いてください。 |
| `PAGE_SOURCE_LOCALE_ROOT_MISSING` | `locales` に登録した言語のコンテンツディレクトリがありません。 **対処方法:** ディレクトリを作成するか、言語の `content_root` を修正してください。 |
| `PAGE_SOURCE_SYMLINK_FORBIDDEN` | コンテンツディレクトリにシンボリックリンクがあります。 **対処方法:** 実ファイルまたは実ディレクトリに置き換えてください。 |
| `PAGE_SLUG_INVALID` | ページの `slug` に使えない文字または `..` が含まれています。 **対処方法:** 小文字のラテン文字、数字、`-`、`/` を使ってください。 |
| `PAGE_SLUG_RESERVED` | `slug` が `_docara` などの Docara の予約 URL と重複しています。 **対処方法:** ほかの URL を選んでください。 |
| `PAGE_DRAFT_NOT_PUBLISHED` | `draft: true` の下書きに対して1ページのビルド（`--page`）を要求しています。 **対処方法:** `draft` を解除するか、別のページをビルドしてください。 |
| `PAGE_ROUTE_UNKNOWN` | コマンドに指定した URL に対応するページがありません。 **対処方法:** `/ja/start/` のように URL の先頭と末尾が `/` か確認してください。 |
| `SECTION_DESCRIPTOR_LEGACY_NAME` | 旧名のセクション設定ファイル `_section.json` が見つかりました。 **対処方法:** `section.json` に改名し、両方のファイルを残さないでください。 |
| `COMPOSITION_RECIPE_RUNTIME_REQUIRED` | `node` または SIMAI Framework のページ構成コードが見つかりません。ビルドには Node.js 20 以降が必要ですが、生成済みのサイトを閲覧するのに Node.js は不要です。 **対処方法:** Node.js 20 以降をインストールするか、`DOCARA_NODE_BINARY` にパスを指定してください。 |
| `PORTABLE_PAGE_TRANSFORM_FAILED` | `page_transforms` のコマンドが失敗しました。メッセージに終了コードと出力が含まれます。 **対処方法:** コマンドまたは入力データを修正してください。最後の引数にはビルド済みサイトのディレクトリが渡されます。 |
| `PORTABLE_INCREMENTAL_BASE_MISSING` | フルビルドがない状態で1ページのビルド（`--page`）を実行しました。 **対処方法:** 先に `--page` を付けずにフルビルドしてください。 |
| `AUTHORING_JSON_INVALID`, `AUTHORING_SCHEMA_INVALID`, `AUTHORING_FILE_UNSAFE`, `AUTHORING_RULE_CONFLICT`, `AUTHORING_PROFILE_UNKNOWN` | `docara.authoring.json` の JSON が不正、ファイルがリンク、同一ページに異なるプロファイルの規則がある、または未知のプロファイルがあります。 **対処方法:** [ページプロファイル](/ja/authoring/page-profiles/#ошибки-файла)を参照してください。 |
| `AUTHORING_TEMPLATE_UNKNOWN`, `AUTHORING_TEMPLATE_INVALID`, `AUTHORING_RULE_INVALID`, `AUTHORING_TEMPLATE_OMIT_INVALID`, `PAGE_TEMPLATE_GENERATED_REGION_INVALID` | ページテンプレートで、未定義テンプレート、重複する ID や見出し、プロファイルとテンプレートのない規則、不正な `template_omit`、生成範囲のマーカーの不一致が見つかりました。 **対処方法:** [ページテンプレート](/ja/authoring/page-templates/#ошибки-файла)を参照してください。 |
| `PAGE_PROFILE_ONE_H1_MISSING`, `PAGE_PROFILE_INTRODUCTION_MISSING`, `PAGE_PROFILE_MULTIPLE_SECTIONS_MISSING`, `PAGE_PROFILE_MAIN_MATERIAL_MISSING`, `PAGE_PROFILE_ORDERED_STEPS_MISSING`, `PAGE_PROFILE_STRUCTURED_REFERENCE_MISSING`, `PAGE_PROFILE_ACTION_MISSING` | `docara validate page` の警告。プロファイルが要求する要素がありません。ビルドは続行します。 **対処方法:** 不足する要素を追加するかプロファイルを変更してください。[ページプロファイル](/ja/authoring/page-profiles/#профили-и-что-они-проверяют)を参照してください。 |
| `PAGE_PROFILE_INFERRED` | `docara validate page` のヒント。ページにプロファイルがなく、パスと本文から Docara が推定しました。ビルドは続行します。 **対処方法:** 正しく推定されていればフロントマターに `profile:` を追加してください。[ページプロファイル](/ja/authoring/page-profiles/#если-профиль-не-задан)を参照してください。 |
| `PAGE_EDITORIAL_REVIEW_REQUIRED` | `docara validate page` のリマインダー。プロファイルの内容に関する設問には人による確認が必要です。 **対処方法:** レポートの設問に沿って確認してください。エラーではありません。 |
| `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_SECTION_ORDER` | `docara validate page` の指摘。ページの `##` 見出しがテンプレートと異なり、必須セクションがない、余分なセクションがある、または順序が違います。ビルドは続行します。 **対処方法:** セクションをテンプレートに合わせるか、意図的に省略したセクションを `template_omit` に列挙してください。[ページテンプレート](/ja/authoring/page-templates/#что-проверяет-docara-validate-page)を参照してください。 |
| `PAGE_TEMPLATE_EXAMPLE_MISSING`, `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | `docara validate page` の指摘。セクションまたはその `###` 見出しの下に、テンプレートが要求する実行例がありません。 **対処方法:** `:::example` ブロックを追加してください。 |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | `docara validate page` の指摘。生成するセクション内で `<!-- docara:generated -->` の外にテキストがあります。 **対処方法:** 変更をソースまたはセクションを生成するプログラムに移し、再度生成してください。 |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | `docara validate page` のヒント。ページ言語の見出しがテンプレートにないため、検証を行いません。 **対処方法:** テンプレートの各セクションの `heading` にその言語の見出しを追加してください。 |
| `QA_DRY_RUN_REQUIRED` | `docara qa` が種類 `report` または `review-packet` を指定せず、対象 `--page` と `--dry-run` の組み合わせもない状態で実行されました。 **対処方法:** ドキュメントの評価には `docara qa report`、ブラウザー検証には `docara qa <種類> <id> --dry-run --page=<パス>` を使ってください。 |

## 一覧にコードがない場合

このリファレンスは作成者やサイト管理者がよく遭遇するコードから掲載しています。ビルド、Smart コンポーネント、Framework ロックの内部検証コードには、エラーメッセージ内の説明だけが用意されているものもあります。未掲載のコードの一覧は Docara リポジトリの `docs/diagnostic-code-coverage.json` にあり、コードとともに更新されます。

コードの後の説明を読んでください。通常はファイル名とフィールド名が示されます。情報が足りない場合は[トラブルシューティング](/ja/troubleshooting/)を確認するか、エラー全文を添えて [Docara リポジトリ](https://github.com/simai/docara/issues)で質問してください。
