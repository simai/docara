---
description: "開発者およびAIエージェント用のコマンドエラーコード：scaffold、preview、QA検証、ドキュメントの追跡およびMCPに関する原因と修正方法。"
tags: [error, scaffold, preview, qa, documentation, mcp, sdk]
---

# 開発ツールのエラー

`scaffold`、`preview`、`qa`、`documentation` など、プロジェクト内の要素を作成・検証するコマンドと、ローカル MCP 経由で同じ操作を行うときに返るエラーです。[開発者と AI エージェント向け SDK](/ja/development/developer-sdk/) を参照してください。

ほとんどのコマンドは2段階で処理します。まず `--dry-run` が計画を作成してハッシュ `plan_id` を返し、次に `--apply=<plan_id>` がその計画だけを適用します。途中でプロジェクトが変わった場合、計画は適用されません。

## プロジェクト

| コード | 原因と対処方法 |
| --- | --- |
| `SDK_PROJECT_ROOT_INVALID` | プロジェクトのディレクトリが見つからないか、シンボリックリンクです。 **対処方法:** プロジェクトの実ディレクトリからコマンドを実行してください。 |
| `SDK_PROJECT_CONFIG_MISSING` | フォルダ内に通常のファイル `docara.json` は存在しません。**対処方法:** サイトフォルダに移動してくださいまたは、コマンド `docara init` でプロジェクトを作成してください。 |
| `SDK_PROJECT_CONFIG_INVALID` | `docara.json` — 不正な JSON。**対処方法:** ファイルの構文を修正してください。 |
| `SDK_PROJECT_NAMESPACE_INVALID` | `smart.namespace` が `docara.json` に含むシンボルは許容されません。**対処方法:** 名前は小文字のラテン文字で始まり、小文字の文字、数字、`_` および `-` を使用してください。たとえば `project` など。 |
| `SDK_PROJECT_OWNED_ROOT_UNSAFE` | `smart/`または`design/`のフォルダ（コマンドを記録する場所）はシンボリックリンクです。**対処方法:** リンクを通常のフォルダに置き換えてください。 |
| `SDK_WRITE_PATH_UNSAFE`, `SDK_WRITE_COLLISION` | ファイルを安全に書き込むことができません：パスがプロジェクトの範囲を越え、リンクを経由するか、またはすでにファイルが存在します。**対処方法:**メッセージに示されたリンクまたは既に存在するファイルを削除し、`--dry-run`を再実行してください。 |
| `SDK_DISCOVERY_KIND_UNKNOWN`, `SDK_SCHEMA_KIND_UNKNOWN` | コマンド `list`、`inspect`、または `schema` が未知の種を取得しました。**対処方法:** `docara list` から種を取得するか、コマンド `--help` のヘルプを参照してください。 |
| `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` | `docara test layout` が別のレイアウトを使用するページを取得しました。**対処方法:** `--page` で、そのレイアウトが実際に選択されているページを指定してください。 |
| `SDK_ARGUMENT_REQUIRED` | 引数が必須です。メッセージ内のコロン後にはその引数の名前が示されています。**対処方法:** 引数を追加してください。たとえば、`validate smart <id>` に対して `id` を指定してください。 |
| `SDK_DISCOVERY_SUBJECT_UNKNOWN` | `inspect` は `id` を持つオブジェクトを発見できませんでした。**対処方法:** `docara list <種類>` から `id` を取得してください。 |
| `SDK_VALIDATION_KIND_UNKNOWN`, `SDK_TEST_KIND_UNKNOWN` | `validate` または `test` が未知のタイプを取得しました。**対処方法:** `validate` の場合、`project`、`page`、`source`、`smart`、`layout`、`view`、`section`、または `block` を指定してください。`test` の場合、`smart` または `layout` を指定してください。 |
| `SDK_TEST_PAGE_REQUIRED` | `docara test` はページなしで実行されています。**対処方法:** `--page=/ja/path/` を追加してください。 |
| `SDK_OPERATION_UNKNOWN` | MCPまたはSDKを通じて不明な操作が実行されました。**対処方法:** `docara capabilities --json`の操作を使用してください。 |
| `SDK_INPUT_INVALID` | コマンドの引数が正しく指定されていません。**対処方法:** `docara <コマンド> --help`のドキュメントを確認してください。 |
| `SDK_OPERATION_FAILED` | 操作は、コードが指定されていない原因で終了しました。**対処方法:** エラーメッセージの内容を確認してください。それでも解決しない場合は、[「内部エラー」](/ja/reference/errors/internal/) を参照してください。 |

## ひな形の生成：scaffold

| コード | 原因と対処方法 |
| --- | --- |
| `SCAFFOLD_KIND_INVALID` | 未確認の部品タイプです。**対処方法:** `smart`、`design`、または`page`を指定してください。 |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | コンポーネントの名前がプロジェクトの名前空間から始まらない。**対処方法:** `docara.json` に `"namespace": "project"` が指定されている場合は `project.名前` を使用してください。 |
| `SCAFFOLD_TARGET_EXISTS` | テンプレートファイルまたはフォルダが既に存在します。**対処方法:** 他の名前を選択するか、古いテンプレートを削除してください。 |
| `SCAFFOLD_PAGE_ARGUMENT_REQUIRED` | ページに言語またはタイトルが指定されていません。**対処方法:** `--locale=ru --title="…"`を追加してください。 |
| `SCAFFOLD_PAGE_ROUTE_INVALID` | ページのアドレスが誤っています。**対処方法:** ラテン文字、数字、およびハイフンのみを使用して、言語内で `guides/new-page` と入力してください。 |
| `SCAFFOLD_PAGE_PROFILE_INVALID` | `--type` でのページタイプが不明、または `--template` のテンプレートにプロファイルが指定されていない、かつ `--type` が指定されていない場合です。**対処方法:** `landing`、`article`、`tutorial`、`how_to`、`reference`、または `explanation` を指定する、またはテンプレートに `profile` を追加してください。 |
| `SCAFFOLD_PAGE_SOURCE_ARGUMENT_INVALID` | `--source` および `--entity` のいずれかのみが指定されています。**対処方法:** 両方を指定するか、どちらも指定しないでください。 |
| `SCAFFOLD_PAGE_VALIDATION_FAILED` | ページは作成されていますが、ビルドが見つかりません。たとえば、ナビゲーション設定でそのページが閉じられます。**対処方法:** `section.json` セクションを確認し、`docara validate page <パス>` を実行してください。 |
| `SCAFFOLD_DRY_RUN_REQUIRED` | プランは事前に確認なしに適用されます。**対処方法:** まず`--dry-run`のコマンドを実行した後、`--apply=<plan_id>`を実行してください。 |
| `SCAFFOLD_PLAN_ID_INVALID` | `--apply` で渡されたハッシュが正しくありません。**対処方法:** `--dry-run` の回答から `plan_id` を完全にコピーしてください。 |
| `SCAFFOLD_PLAN_INVALID`, `SCAFFOLD_PLAN_HASH_MISMATCH` | `.docara/sdk-plans/`のプランファイルが損傷または手動で変更されました。**対処方法:** コマンド `--dry-run` でプランを再作成してください。 |
| `SCAFFOLD_PLAN_STALE`, `SCAFFOLD_CONTENT_HASH_MISMATCH` | `--dry-run`以降、`docara.json`またはビルドが記録すべきファイルが変更されました。**対処方法:** `--dry-run`を再実行し、新しいプランを適用してください。 |
| `SCAFFOLD_PLAN_COLLISION` | そのハッシュでプランが既に記録されています。**対処方法:** `--apply=<plan_id>` に適用するか、`.docara/sdk-plans/` からプランファイルを削除してください。 |
| `SCAFFOLD_SOURCE_TEMPLATE_INVALID` | ドキュメントのサンプルが破損しています。**対処方法:** ソースを更新し、`--dry-run` を再実行してください。 |

## プレビューの確認

`docara preview` は、ビルド済みのページにあるコンポーネント、領域、レイアウトのいずれか1つを表示します。

| コード | 原因と対処方法 |
| --- | --- |
| `PREVIEW_PAGE_INVALID`, `PREVIEW_PAGE_UNKNOWN` | `--page`に記録されたページが公開アドレスとして記録されていないか、そのページが存在しない場合。**対処方法:** `/`で始まり、`/ru/project-demos/`で終了する形式でアドレスを指定してください。 |
| `PREVIEW_PAGE_MISSING`, `PREVIEW_PAGE_OUTPUT_INVALID`, `PREVIEW_RECEIPT_INVALID` | ページはまだ構築されていないか、構築が古くなっています。**対処方法:** 完全なビルドを実行し、再度試してください。 |
| `PREVIEW_SELECTOR_INVALID`, `PREVIEW_SELECTOR_FORBIDDEN` | `page` または `layout` に `--selector` が指定されているか、ほかの種類でセレクターが未指定または不正です。 **対処方法:** `page` と `layout` には `--selector` を付けず、それ以外では `--selector=ui.dropdown` のように小文字で名前を指定してください。 |
| `PREVIEW_TARGET_NOT_FOUND` | そのページにはそのコンポーネントまたは領域が存在しません。**対処方法:** そのコンポーネントが存在するページを選択するか、名前を確認してください。 |
| `PREVIEW_WATCH_OPTIONS_INVALID` | `--interval` または `--max-cycles` が許容範囲外の値です。**対処方法:** 50 から 5000 ミリ秒の間の間隔を指定し、サイクル数は 0 以上にする必要があります。 |
| `PREVIEW_DEPENDENCY_PATH_INVALID` | `--watch`が追跡しているファイルはプロジェクト外にあるか、参照ファイルになっている可能性があります。**対処方法:** 参照を削除し、再びビューを再起動してください。 |
| `PREVIEW_OUTPUT_COLLISION`, `PREVIEW_PUBLIC_ROOT_INVALID`, `PREVIEW_PUBLIC_ROOT_PURPOSE_INVALID`, `PREVIEW_PUBLIC_FILE_INVALID`, `PREVIEW_HTML_INVALID`, `PREVIEW_ASSET_PROVENANCE_INVALID` | ビュー用のフォルダが使用中、損傷している、またはビュー用にコンパイルされていません。**対処方法:** メッセージに示されたビュー用のフォルダを削除し、コマンドを再実行してください。 |

## 視覚的確認：qa

`docara qa` はライトテーマとダークテーマ、広い画面と狭い画面でコンポーネント、領域、レイアウトを撮影し、基準のスクリーンショットと比較します。

| コード | 原因と対処方法 |
| --- | --- |
| `QA_KIND_INVALID` | 認識できない検証タイプです。**対処方法:** `smart`、`region`、または`layout`を指定してください。 |
| `QA_LAYOUT_CONTEXT_MISMATCH` | `--page`におけるページは別のレイアウトを使用しています。**対処方法:** このレイアウトが選択されているページを指定してください。 |
| `QA_TARGET_LOCATOR_MISSING`, `QA_TARGET_BINDING_INVALID` | 検証可能な要素がページに見つからないか、プランが別の要素に割り当てられています。**対処方法:** 名前およびページを確認し、プランを再作成してください `--dry-run`。 |
| `QA_PLAN_ID_INVALID`, `QA_PLAN_ID_MISMATCH`, `QA_ARTIFACT_INVALID`, `QA_PREVIEW_BINDING_INVALID`, `QA_PLAN_COLLISION` | `.docara-qa/plans/`のプランがハッシュと一致しません。破損しているか、既に存在している可能性があります。**対処方法:** `--dry-run`の回答から正確な`plan_id`を提供するか、プランを新たに作成してください。 |
| `QA_REFERENCE_DRAFT_INVALID`, `QA_REFERENCE_DRAFT_BINDING_INVALID`, `QA_REFERENCE_DRAFT_SCENARIOS_INVALID`, `QA_REFERENCE_COLLISION` | スケッチは不完全で、別の計画に基づいて削除されたり既に承認されている可能性があります。**対処方法:** 現在の計画に基づいてスケッチを再作成し、`--finalize-reference`を再実行してください。 |
| `QA_REFERENCE_INVALID`, `QA_REFERENCE_BINDING_INVALID`, `QA_REFERENCE_ID_MISMATCH`, `QA_REFERENCE_MANIFEST_MISMATCH` | 承認済みの基準が承認後にも変更された場合。**対処方法:** 手動で基準のスクリーンショットを編集しないでください — 新しい基準を承認してください。 |
| `QA_SCREENSHOT_INVALID`, `QA_REPORT_BINDING_INVALID`, `QA_REPORT_SCENARIOS_INCOMPLETE` | スクリーンショットが計画よりも少ない、またはレポートが別の計画に基づいて取得されました。**対処方法:** 承認された計画に基づいて比較を再実行してください。 |
| `QA_VISUAL_DIFF_MISMATCH` | スクリーンは基準と異なる。**対処方法:** 差異を確認し、意図された変更であれば新しい基準を承認してください。 |
| `QA_ACCEPTANCE_FAILED` | アクセス可能性の問題、ブラウザコンソールのエラー、または水平スクロールが発生しています。**対処方法:** レポートに記載された問題を修正し、再確認を行ってください。 |

## ドキュメントの追跡

ページとその情報源（SIMAI Framework のコンポーネント定義など）を比較して、ドキュメントの更新状況を確認します。設定は[ドキュメントの更新状況](/ja/authoring/documentation-tracking/)を参照してください。

| コード | 原因と対処方法 |
| --- | --- |
| `DOCUMENTATION_TRACKING_DISABLED` | 追跡が無効です。**対処方法:** `documentation_tracking` を `docara.json` に有効にします。 |
| `DOCUMENTATION_PROVIDER_UNKNOWN` | 不明なソース提供者です。**対処方法:** `simai_framework`、`contract_json`、`page_sources` のいずれかを指定してください。 |
| `DOCUMENTATION_SOURCE_UNKNOWN`, `DOCUMENTATION_SOURCE_DUPLICATE`, `DOCUMENTATION_SOURCE_ID_MISMATCH` | ソースが設定されていない、2回指定されている、または設定内の`id`がファイル内の`id`と一致しない場合です。**対処方法:** 両方の場所で`id`が一致するように1つのソースを残してください。 |
| `DOCUMENTATION_SOURCE_CONTRACT_INVALID`, `DOCUMENTATION_SOURCE_HASH_MISMATCH` | ソースファイルが損傷しているか、または固定されたバージョンと一致していません。**対処方法:** `simai-framework.lock.json`に指定されたバージョンのソースファイルを再取得してください。 |
| `DOCUMENTATION_FRAMEWORK_LOCK_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_INVALID`, `DOCUMENTATION_FRAMEWORK_RULES_MISSING` | 固定されたバージョンのSIMAI Frameworkは、このバージョンのDocaraと適合しません。**対処方法:** Docaraをアップデートするか、提供されているロックを解除してください。 |
| `DOCUMENTATION_ENTITY_UNKNOWN`, `DOCUMENTATION_ENTITY_DUPLICATE` | ソースにそのキーを持つエンティティは存在せず、またはキーが重複しています。**対処方法:** `docara documentation status --json`からキーを取得してください。 |
| `DOCUMENTATION_ROUTE_INVALID`, `DOCUMENTATION_ROUTE_LOCALE_INVALID` | エンティティページが見つかりません。複数のページが見つかったか、またはソース言語のメイン言語ではありません。**対処方法:** `source_locale`言語のページ1つにエンティティを関連付けてください。 |
| `DOCUMENTATION_EXAMPLE_CASES_MISSING` | ページには、通知で示された例が含まれていません。**対処方法:** 通知で示された例を追加してください。 |
| `DOCUMENTATION_EXCLUSION_REASON_REQUIRED` | そのエンティティは理由なく除外されました。**対処方法:** 除外の理由を記述してください。 |
| `DOCUMENTATION_REVIEW_INVALID` | 認識できない検証タイプが`--review`に存在します。**対処方法:** `ai_verified`または`human_reviewed`を指定してください。 |
| `DOCUMENTATION_STATUS_FILTER_INVALID` | 不明なステータスが `--status` で発生しました。**対処方法:** [「ステータス」](/ja/authoring/documentation-tracking/#ステータス) のセクションからステータスを取得してください。 |
| `DOCUMENTATION_LOCK_INVALID`, `DOCUMENTATION_LOCK_DUPLICATE`, `DOCUMENTATION_LOCK_SOURCE_LOCALE_MISMATCH` | `documentation.lock.json`が損傷しています。その中でエンティティが2回記録されているか、言語設定と一致していない可能性があります。**対処方法:**ファイルを手動で編集しないでください。履歴からファイルを復元し、コマンド `docara documentation accept` で変更を適用してください。 |
| `DOCUMENTATION_LINKAGE_NOT_CONFIGURED` | コマンド `docara documentation linkage` が実行されていますが、どのソースにも `linkage` が存在しません。**対処方法:** `documentation_tracking.sources` に `linkage` をソースに追加してください。 |
| `DOCUMENTATION_LINKAGE_INVENTORY_INVALID`, `DOCUMENTATION_LINKAGE_CHANGES_INVALID`, `DOCUMENTATION_LINKAGE_JOURNAL_INVALID` | コンポーネント一覧、変更報告書または変更ログがSIMAI Frameworkの形式でない、損傷している、またはプロジェクト外に存在する場合。**対処方法:** 変更なしでバージョンファイル（`simai.framework.unit-inventory`、`simai.framework.unit-change-report`、または`simai.change-journal`）をコピーしてください。 |
| `DOCUMENTATION_LINKAGE_USAGE_INVALID` | `linkage.usage`での使用記録は`simai.framework.unit-usage`バージョン1と一致しません。メッセージに掲載されたフィールドが示されています。**対処方法:** そのフィールドを修正してください。 |
| `DOCUMENTATION_LINKAGE_BASELINE_REQUIRED` | ページを最後にどのリリースに合わせたか特定できません。 **対処方法:** `linkage.since` に該当リリースのコンポーネント一覧を指定するか、`linkage.usage` を設定してください。 |
| `DOCUMENTATION_PAGE_SOURCES_DUPLICATE` | `documentation_tracking.sources` に `page_sources` プロバイダーが複数あります。**対処方法:** `page_sources` ソースは一つにし、セクションはその `routes` フィールドで指定してください。 |
| `DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN` | ページの `sources` のパスが、`page_sources` ソースの `roots` に定義されていないルート名で始まっています。**対処方法:** ページのルート名を修正するか、`roots` にルートを追加してください。 |
| `DOCUMENTATION_PAGE_SOURCE_UNSAFE` | `sources` のファイルがシンボリックリンクを通じてルートの外を指しているか、リンクが壊れています。**対処方法:** ルート内の実在するファイルを指定してください。 |
| `DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE` | `sources` のパスがフォルダーを指しています。**対処方法:** ファイルを列挙するか、`folder/*.js` のようなパターンを使ってください。 |
| `DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING` | 警告：`roots` のルートフォルダーが存在しないため、その下のすべてのファイルがステータス `missing` になります。**対処方法:** ソースをサイトの隣に置く（たとえばリポジトリをクローンする）か、ルートのパスを修正してください。 |
| `DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED` | 警告：翻訳ページに `sources` が指定されています。ソースを宣言するのは原文の言語のページだけで、翻訳は翻訳の追跡を通じて原文に従います。**対処方法:** `sources` を `source_locale` のページに移してください。 |
| `DOCUMENTATION_PAGE_SOURCES_UNBOUND` | `sources` のないページを承認しようとしています。**対処方法:** フロントマターに `sources` を追加するか、ページを除外してください：`--exclude-reason "…"`。 |
| `DOCUMENTATION_PAGE_SOURCES_MISSING` | `sources` のパスがどのファイルにも一致しない状態でページを承認しようとしています。**対処方法:** パスを修正するかファイルを復元し、`accept --dry-run` をやり直してください。 |
| `DOCUMENTATION_STRICT_SECTION_BLOCKED` | `documentation_tracking.strict_sections` のセクションに、ステータスが `changed` または `missing` のページがあります。ビルドと `docara documentation status` は停止します。**対処方法:** 示されたページを更新して `docara documentation accept` で承認するか、そのセクションを `strict_sections` から外してください。 |
| `DOCUMENTATION_LINKAGE_RELEASE_MISMATCH` | 警告：`linkage.inventory` のリストは、`simai-framework.lock.json` で指定されたバージョンとは異なります。**対処方法:** 指定されたバージョンのリストを取得してください。 |
| `DOCUMENTATION_PLAN_ID_INVALID`, `DOCUMENTATION_PLAN_INVALID`, `DOCUMENTATION_PLAN_HASH_MISMATCH`, `DOCUMENTATION_PLAN_COLLISION` | `.docara/documentation-plans/`のプランがハッシュと一致しません。破損しているか、既に存在している可能性があります。**対処方法:** `--dry-run`の回答から正確な`plan_id`を提供するか、プランを新たに作成してください。 |
| `DOCUMENTATION_PLAN_STALE` | ページまたはソースが`--dry-run`の後で変更されました。**対処方法:** `--dry-run`を再実行し、新しいプランを適用してください。 |
| `DOCUMENTATION_PAGE_INVALID`, `DOCUMENTATION_INPUT_UNSAFE` | ページまたはソースファイル — シンボルリンクまたはプロジェクト外に存在する。**対処方法:** プロジェクト内の通常のファイルにリンクを置き換える。 |
| `DOCUMENTATION_WRITE_FAILED`, `DOCUMENTATION_WRITE_PATH_UNSAFE`, `DOCUMENTATION_WRITE_CASE_COLLISION` | ファイルの記録に失敗しました：権限がありません、パスがリンクを経由しているか、または文字の大小が異なるだけです。**対処方法:** パスまたは権限を修正して再実行してください。 |
| `DOCUMENTATION_SOURCE_COMPATIBILITY_ADAPTER` | 警告：固定した SIMAI Framework のバージョンには追跡用の定義がないため、Docara 自身に同梱された Framework の規則から生成します。 **対処方法:** 対応は不要です。使用する Framework が定義の提供を始めれば、警告は消えます。 |

## ローカル MCP

| コード | 原因と対処方法 |
| --- | --- |
| `MCP_METHOD_NOT_FOUND`, `MCP_TOOL_UNKNOWN` | クライアントがDocaraに存在しないメソッドまたはツールを呼び出した場合。**対処方法:** メソッド`tools/list`でツールの一覧を取得し、その中からのみ呼び出してください。 |
| `MCP_WRITE_CAPABILITY_REQUIRED` | プランの使用は禁止されています：MCPは読み取り専用で実行されています。**対処方法:** プランを確認の上、`--allow-writes`でローカルMCPを再起動してください。 |

## 関連項目

- [開発者向けSDKおよびAIエージェント](/ja/development/developer-sdk/)
- [コマンド](/ja/reference/cli/)
- [ドキュメントの最新性](/ja/authoring/documentation-tracking/)
- [エラーコード](/ja/reference/errors/)
