---
description: "サイト設定に関するエラーコードと対処方法。リダイレクト、言語、lang.json、検索、背景エフェクト、404 ページ、URL、テーマ、ブランド、ポータルに対応します。"
---

# サイト設定のエラー

以下は `docara.json`、`redirects.json`、`lang.json` とサイト全体に適用される設定に関するエラーです。各フィールドについては[サイト設定リファレンス](/ja/reference/docara-json/)を参照してください。

## リダイレクト

リダイレクトは `redirects_file` に指定したファイル（通常は `redirects.json`）で定義します。各項目は `{"from": "old/path", "to": "new/path"}` のように、先頭に `/` を付けずに指定します。[リダイレクト](/ja/authoring/redirects/)を参照してください。

| コード | 原因と対処方法 |
| --- | --- |
| `PORTABLE_REDIRECT_SOURCE_INVALID` | `redirects_file` のパスが絶対パスであるか、`..` を含んでいます。 **対処方法:** `redirects.json` など、プロジェクト内のファイルを指定してください。 |
| `PORTABLE_REDIRECT_SOURCE_UNSAFE`, `PORTABLE_REDIRECT_SOURCE_READ_FAILED` | ファイルがないか、読み取れません。 **対処方法:** ファイル名と読み取り権限を確認してください。 |
| `PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN` | ファイルへのパスがシンボリックリンクを経由しています。 **対処方法:** リンクを実ファイルに置き換えてください。 |
| `PORTABLE_REDIRECT_JSON_INVALID` | ファイルの JSON が不正です。 **対処方法:** 構文を修正してください。 |
| `PORTABLE_REDIRECT_DOCUMENT_INVALID` | ファイルの内容がオブジェクトではありません。 **対処方法:** `{"schema": "docara.redirects.v1", "version": 1, "redirects": [...]}` の形式にしてください。 |
| `PORTABLE_REDIRECT_RECORD_INVALID` | `redirects` の要素がオブジェクトではありません。 **対処方法:** 各項目を `{"from": "...", "to": "..."}` の形式で記述してください。 |
| `PORTABLE_REDIRECT_SOURCE_DUPLICATED` | 同じ旧 URL が2回指定されています。 **対処方法:** 1件だけ残してください。 |
| `PORTABLE_REDIRECT_CHAIN_FORBIDDEN` | リダイレクトが自己参照しているか、別の転送元を指しています。 **対処方法:** 各リダイレクトから最終ページを直接指すようにしてください。 |
| `PORTABLE_REDIRECT_TARGET_NOT_FOUND` | 新しい URL に対応するページがありません。 **対処方法:** `ja/start/quick-start` のような既存ページのパスを指定してください。プレフィックスを使う言語ではこれも含めます。 |
| `PORTABLE_REDIRECT_TARGET_IDENTITY_INVALID` | 新しい URL がページの URL と完全には一致しません。 **対処方法:** ビルド済みサイトから URL をコピーし、先頭と末尾の `/` を外してください。 |
| `PORTABLE_REDIRECT_PAGE_COLLISION` | 旧 URL にまだページがあります。 **対処方法:** 旧ページを削除または改名するか、リダイレクトを削除してください。 |
| `PORTABLE_REDIRECT_ASSET_COLLISION` | 旧 URL が `assets/` またはコンテンツ内のファイルと重複しています。 **対処方法:** 別の URL を選ぶか、ファイルを移動してください。 |
| `PORTABLE_REDIRECT_PUBLICATION_FAILED`, `PORTABLE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | ビルドがリダイレクトページを書き出せませんでした。 **対処方法:** ディスクの空き容量と出力ディレクトリの権限を確認し、再ビルドしてください。 |
| `PORTABLE_REDIRECT_PAGE_IDENTITY_INVALID` | 内部エラー：リダイレクト生成時点でページの正確な URL が確定していません。 **対処方法:** サイト全体を再ビルドし、再発する場合は Docara リポジトリに報告してください。 |

## 言語

言語を `locales` に、言語ごとの URL を `locale_routing` に設定します。[言語とルーティング](/ja/authoring/multilingual-site/)を参照してください。

| コード | 原因と対処方法 |
| --- | --- |
| `LOCALE_TAG_INVALID` | 言語コードが不正です。 **対処方法:** `ru`、`en`、`fr-CA` などの BCP 47 タグを使ってください。 |
| `LOCALE_REGISTRY_EMPTY` | `locales` が空です。 **対処方法:** 1つ以上の言語を追加してください。 |
| `LOCALE_DEFINITION_INVALID` | 言語の定義がオブジェクトではありません。 **対処方法:** `label`、`direction`、`content_root` を持つオブジェクトとして定義してください。 |
| `LOCALE_NOT_CONFIGURED` | ページまたはコマンドが `locales` にない言語を参照しています。 **対処方法:** `locales` に言語を追加するか、言語コードを修正してください。 |
| `LOCALE_DUPLICATE` | `en-us` と `en-US` のように、大文字と小文字だけが違う同じ言語のキーが2つあります。 **対処方法:** いずれか1つだけ残してください。 |
| `LOCALE_DIRECTION_INVALID` | `direction` が `ltr` または `rtl` ではありません。 **対処方法:** `ltr` または `rtl` を指定してください。 |
| `LOCALE_CONTENT_ROOT_INVALID` | 言語の `content_root` が空です。 **対処方法:** `content/ja` などのディレクトリを指定してください。 |
| `LOCALE_CONTENT_ROOT_OVERLAP` | 2つの言語ディレクトリが入れ子になっています。 **対処方法:** `content/ja`、`content/en` のように別々のディレクトリを割り当ててください。 |
| `LOCALE_PUBLIC_PREFIX_INVALID` | URL プレフィックスに無効な文字が含まれています。 **対処方法:** 小文字のラテン文字、数字、ハイフンを使ってください。 |
| `LOCALE_PUBLIC_PREFIX_DUPLICATE` | 2つの言語のプレフィックスが同じです。 **対処方法:** 異なるプレフィックスを指定してください。 |
| `LOCALE_FALLBACK_INVALID` | フォールバック言語が文字列ではありません。 **対処方法:** `["en"]` のように言語コードを文字列で列挙してください。 |
| `LOCALE_FALLBACK_DUPLICATE` | 同じフォールバック言語が2回指定されています。 **対処方法:** 重複を削除してください。 |
| `LOCALE_FALLBACK_NOT_CONFIGURED` | フォールバック言語が `locales` にありません。 **対処方法:** `locales` に追加するか、`fallbacks` から削除してください。 |
| `LOCALE_FALLBACK_CYCLE` | `ru` → `en` → `ru` のようにフォールバック先が循環しています。 **対処方法:** いずれかの言語の `fallbacks` を空にして循環を解消してください。 |
| `DEFAULT_LOCALE_NOT_CONFIGURED` | `default_locale` が `locales` にありません。 **対処方法:** 言語を `locales` に追加するか、`default_locale` を修正してください。 |
| `DEFAULT_LOCALE_NOT_PUBLISHED` | 既定言語の `state` が `published` ではありません。 **対処方法:** 既定言語を公開するか、公開済みの言語を既定にしてください。 |
| `AUTHORING_LOCALE_NOT_CONFIGURED` | `authoring_locale` が `locales` にありません。 **対処方法:** 言語を `locales` に追加するか、`authoring_locale` を修正してください。 |
| `LOCALE_STATE_INVALID` | 言語の `state` が `planned`、`in_progress`、`published` のいずれでもありません。 **対処方法:** これらのいずれかの値を指定してください。 |
| `DEFAULT_LOCALE_MUST_BE_UNPREFIXED` | `strategy: default_unprefixed` で既定言語にプレフィックスがあります。`public_prefix` を明示しなければ言語コードがプレフィックスになります。 **対処方法:** 既定言語に `"public_prefix": ""` を設定してください。 |
| `DEFAULT_LOCALE_ROOT_COLLISION` | `root: default_locale` なのに既定言語がルートから開きません。 **対処方法:** 既定言語に `"public_prefix": ""` を設定するか、`root: redirect` を使ってください。 |
| `LOCALE_PREFIX_REQUIRED` | `strategy: prefixed` なのにプレフィックスのない言語があります。 **対処方法:** すべての言語に `public_prefix` を設定してください。 |
| `LOCALE_ROOT_REDIRECT_REQUIRED` | `strategy: prefixed` に対して `root: redirect` がありません。 **対処方法:** `"root": "redirect"` を指定してください。 |
| `LOCALE_ROOT_REDIRECT_TARGET_INVALID` | `root: redirect` なのに既定言語のプレフィックスが空です。 **対処方法:** 既定言語にプレフィックスを指定してください。 |
| `LOCALE_ROUTING_INVALID`, `LOCALE_ROUTING_STRATEGY_INVALID`, `LOCALE_ROOT_ROUTE_INVALID` | `locale_routing` がオブジェクトではないか、未知の値を含んでいます。 **対処方法:** [サイト設定](/ja/reference/docara-json/#言語と翻訳)と照合してください。 |
| `LEGACY_LOCALE_REDIRECT_COLLISION` | 転送元にするプレフィックスなしの旧 URL が既存ページと重複しています。 **対処方法:** ページを改名するか、`legacy_unprefixed_redirects` を無効にしてください。 |
| `LEGACY_UNPREFIXED_REDIRECTS_REQUIRE_PREFIXED_ROUTING` | `strategy: prefixed` がない状態で `legacy_unprefixed_redirects: true` が指定されています。 **対処方法:** これらのリダイレクトは `prefixed` でのみ有効にするか、フィールドを削除してください。 |
| `LOCALE_MISSING_PAGE_POLICY_INVALID` | `locales.missing_page_policy` が `skip`、`error`、`redirect`、`source` のいずれでもありません。 **対処方法:** これらのいずれかの値を指定してください。 |
| `LOCALE_PAGE_MISSING` | ある言語にページがなく、`missing_page_policy` が `error` になっています。メッセージに想定パスが表示されます。 **対処方法:** そのパスにページを作成するか、`missing_page_policy: skip` を指定してください。 |
| `PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS` | ページがすべての言語ディレクトリの外にあります。 **対処方法:** 該当言語のディレクトリに移動してください。 |
| `PAGE_LOCALE_CONTENT_ROOT_MISMATCH` | ページまたはセクション設定の `locale` とディレクトリの言語が異なります。 **対処方法:** `locale` を削除するか修正してください。 |
| `PORTABLE_LOCALE_CONTENT_EMPTY` | 言語ディレクトリに Markdown ページが1件もありません。 **対処方法:** ページを追加するか、`locales` から言語を削除してください。 |
| `LOCALE_CANONICAL_URL_MISMATCH` | ページの URL がその言語に対応していません。通常は別の言語設定エラーが原因です。 **対処方法:** 各言語の `public_prefix` と `content_root` を確認してください。 |
| `LOCALE_REDIRECT_OUTPUT_DUPLICATE`, `LOCALE_REDIRECT_PUBLICATION_FAILED`, `LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED` | 言語間のリダイレクトが重複しているか、書き込みに失敗しました。 **対処方法:** 各言語の URL がページの URL と重なっていないことを確認して再ビルドしてください。 |

## インターフェース文字列（`lang.json`）

全キーと既定値は[言語別のインターフェース文字列](/ja/reference/lang-json/#インターフェース文字列一覧)を参照してください。

| コード | 原因と対処方法 |
| --- | --- |
| `MESSAGE_NOT_FOUND` | 対象言語とそのフォールバック言語の `lang.json` のどちらにも必須文字列がありません。メッセージには `search.placeholder` などのキーが表示されます。 **対処方法:** `lang.json` にキーを追加するか、そのキーを持つ言語を `fallbacks` に指定してください。 |
| `MESSAGE_ID_INVALID`, `MESSAGE_PARAMETER_INVALID` | 文字列を取得する際の内部エラーです。 **対処方法:** Docara リポジトリに報告してください。 |
| `CONTENT_LANGUAGE_INVALID` | `lang.json` の JSON が不正か、内容がオブジェクトではありません。 **対処方法:** 構文を修正してください。 |
| `CONTENT_LANGUAGE_SOURCE_INVALID` | `lang.json` がシンボリックリンクであるか、言語ディレクトリの外にあります。 **対処方法:** `content/<言語>/lang.json` に実ファイルを置いてください。 |
| `TARGET_LANG_NAMESPACE_FORBIDDEN` | `lang.json` に `pages` などの未知のグループがあります。 **対処方法:** [言語別のインターフェース文字列](/ja/reference/lang-json/)に掲載されたグループだけを使ってください。 |
| `TARGET_LANG_VALUE_INVALID` | 文字列が空、280文字を超える、複数行にわたる、または HTML を含んでいます。 **対処方法:** 1行の短いテキストにし、タグを削除してください。 |
| `READER_PREFERENCES_COPY_MISSING` | 閲覧設定パネルの項目にラベルがありません。 **対処方法:** `lang.json` またはフォールバック言語に `reader` グループの文字列を追加してください。 |

## 翻訳

以下のコードは `translation_tracking` が有効なときに、`docara translations` コマンドまたはビルドが返します。

| コード | 原因と対処方法 |
| --- | --- |
| `TRANSLATION_TRACKING_DISABLED` | 翻訳の追跡が無効です。 **対処方法:** `docara.json` の `translation_tracking.enabled` を有効にしてください。 |
| `TRANSLATION_CONFIG_INVALID` | `docara.json` を JSON として読み取れません。 **対処方法:** 構文を修正してください。 |
| `TRANSLATION_PROJECT_ROOT_INVALID` | コマンドがプロジェクト外で実行されたか、ディレクトリがリンクです。 **対処方法:** サイトの実ディレクトリで実行してください。 |
| `TRANSLATION_KIND_INVALID` | `--kind` が `page` または `lang` ではありません。 **対処方法:** `--kind=page` または `--kind=lang` を指定してください。 |
| `TRANSLATION_STATUS_FILTER_INVALID` | 絞り込み条件に未知の状態が含まれます。 **対処方法:** `docara translations status` に表示される状態を使ってください。 |
| `TRANSLATION_TARGET_LOCALE_INVALID` | 翻訳先の言語と原文の言語が同じです。 **対処方法:** 別の言語を指定してください。 |
| `TRANSLATION_SOURCE_LOCALE_CONFLICT` | `translation_tracking.source_locale` と `authoring_locale` が異なる言語を指しています。 **対処方法:** 両方のフィールドに、ページを執筆する言語を指定してください。 |
| `TRANSLATION_REVIEW_INVALID` | レビュー水準が `ai_verified` または `human_reviewed` ではありません。 **対処方法:** いずれかの値を指定してください。 |
| `TRANSLATION_ACCEPT_SELECTION_REQUIRED` | 承認する翻訳が指定されていません。 **対処方法:** キー、キープレフィックス、状態のいずれかを指定してください。 |
| `TRANSLATION_ACCEPT_SELECTION_EMPTY` | 選択範囲に未確認または古くなった翻訳がありません。 **対処方法:** 条件を確認してください。すでに承認されている可能性があります。 |
| `TRANSLATION_ACCEPT_TARGET_INVALID` | キーがどの翻訳にも対応していないか、一意に特定できません。 **対処方法:** `docara translations status` のレポートでキーを確認してください。 |
| `TRANSLATION_EXCLUSION_REASON_REQUIRED` | 理由がないまま翻訳が除外されています。 **対処方法:** 除外理由を指定してください。 |
| `TRANSLATION_LOCK_PATH_INVALID` | `translation_tracking.lock_file` がプロジェクトルートに置くファイル名ではありません。 **対処方法:** `translations.lock.json` のようなファイル名を指定してください。 |
| `TRANSLATION_LOCK_INVALID` | 承認済み翻訳の記録ファイルが破損しています。 **対処方法:** バージョン管理から復元してください。 |
| `TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH` | 承認済み翻訳の記録ファイルの原文言語が `docara.json` と異なります。 **対処方法:** 以前の `source_locale` に戻すか、翻訳を再承認してください。 |
| `TRANSLATION_LANG_INVALID`, `TRANSLATION_PAGE_SOURCE_INVALID` | `lang.json` またはページが UTF-8 として読めないか、プロジェクトの外にあります。 **対処方法:** 言語ディレクトリ内に UTF-8 で保存してください。 |
| `TRANSLATION_GENERATED_REGION_INVALID` | ページ内の自動生成範囲のマーカーが対になっていないか、入れ子になっています。 **対処方法:** `<!-- docara:generated -->` と `<!-- /docara:generated -->` を対にし、それぞれを独立した行に置いてください。 |
| `TRANSLATION_PLAN_ID_INVALID`, `TRANSLATION_PLAN_INVALID`, `TRANSLATION_PLAN_HASH_MISMATCH` | 計画の識別子が `--dry-run` の出力と異なるか、計画が変更されています。 **対処方法:** `--dry-run` を再実行し、返された識別子を使って適用してください。 |
| `TRANSLATION_PLAN_STALE` | `--dry-run` の後でファイルが変わりました。 **対処方法:** `--dry-run` を再実行してください。 |
| `TRANSLATION_PLAN_PATH_UNSAFE`, `TRANSLATION_PLAN_WRITE_FAILED`, `TRANSLATION_WRITE_FAILED` | ディレクトリがリンクであるか、権限が不足しており、ファイルを書き込めません。 **対処方法:** プロジェクトのディレクトリと `.docara/` の権限を確認してください。 |
| `TRANSLATION_WRITE_COLLISION` | 翻訳ファイルがすでに存在します。 **対処方法:** 既存のファイルを削除するか改名してください。 |
| `TRANSLATION_GATE_REPORT_INVALID` | 翻訳レポートの設定なしで `publish-current` が有効です。 **対処方法:** `translation_tracking.enabled` を有効にしてください。 |
| `TRANSLATION_DUPLICATE_KEY_BLOCKS_PUBLICATION` | 同じ言語の複数のページが同じ `translation_key` を使っています。 **対処方法:** ページごとに固有のキーを設定してください。 |

## 言語の追加：`locale add`

以下は `docara locale add` の診断コードです。エラーが発生した場合はファイルを書き込みません。[多言語サイト](/ja/authoring/multilingual-site/)を参照してください。

| コード | 原因と対処方法 |
| --- | --- |
| `LOCALE_ACTION_INVALID` | 対応していない操作です。 **対処方法:** `docara locale add <コード>` を使ってください。 |
| `LOCALE_ADD_CODE_INVALID` | `english` や `en_US` など、2文字または3文字の言語コードを持つ BCP 47 タグではありません。 **対処方法:** `en`、`de`、`pt-BR`、`zh-Hans` などを指定してください。 |
| `LOCALE_ADD_EXISTS` | 言語はすでに `locales` にあります。`EN` と `en` のように大文字と小文字だけが異なるものも同じ言語です。 **対処方法:** 既存の言語のページを翻訳してください。既定言語にする場合は `default_locale` を手動で変更してください。 |
| `LOCALE_ADD_SITE_INVALID` | `docara.json` の検証に失敗しました。元のエラーコードはメッセージに表示されます。 **対処方法:** `docara validate project` が成功するまで修正してから再実行してください。 |
| `LOCALE_ADD_PORTAL_SINGLE_LOCALE` | サイトは単一言語を公開するポータル用（`portal`）に構成されています。 **対処方法:** 別の言語には別のサイトを作成してください。 |
| `LOCALE_ADD_CONTENT_LAYOUT_UNSUPPORTED` | 既定言語のページが言語別ディレクトリではなく `content/` の直下にあり、新言語のディレクトリを並べられません。 **対処方法:** `content/<言語>/`（例：`content/ja/`）に移動し、そのディレクトリを言語の `content_root` に指定して再実行してください。 |
| `LOCALE_ADD_CONTENT_ROOT_UNSAFE` | 新言語のディレクトリまたはその `lang.json` の場所にファイルやシンボリックリンクがあります。 **対処方法:** 通常のディレクトリに置き換えるか、該当するファイルやリンクを削除して再実行してください。 |
| `LOCALE_ADD_DIRECTION_INVALID` | `--direction` が `ltr` または `rtl` ではありません。 **対処方法:** `--direction=ltr` または `--direction=rtl` を指定してください。 |
| `LOCALE_ADD_ROUTE_COLLISION` | プレフィックスのない既定言語に、新言語のプレフィックス（例：`/en/`）で始まるページがあります。 **対処方法:** ページを改名または移動して再実行してください。 |
| `LOCALE_DEFAULT_HOME_MISSING` | `--default` を指定しましたが、新言語の `content/<コード>/index.md` がないか下書きで、公開可能なホームページがありません。 **対処方法:** ホームを先に翻訳するか、`--default` を付けずに言語を追加してください。 |
| `LOCALE_DEFAULT_REDIRECTS_INVALID` | リダイレクトファイルが `docara.redirects.v1` の一覧として読めないか、通常のファイルではありません。 **対処方法:** ファイルを修正して再実行してください。 |
| `LOCALE_DEFAULT_REDIRECT_CONFLICT` | 旧 URL はすでに別のページに転送されています。 **対処方法:** メッセージに示されたリダイレクトを修正または削除し、再実行してください。 |
| `LOCALE_ADD_CHANGED_DURING_WRITE` | ファイルの書き込み中に別のプログラムが変更しました。変更内容は元に戻りました。 **対処方法:** コマンドを再実行してください。 |
| `LOCALE_ADD_WRITE_FAILED` | 権限不足やリダイレクトファイルの親ディレクトリがないことなどが原因で、ファイルやディレクトリを書き込めませんでした。変更内容は元に戻りました。 **対処方法:** 表示されたパスと権限を確認し、再実行してください。 |
| `LOCALE_ADD_TRACKING_DISABLED` | 警告：`translation_tracking` が無効なので、翻訳レポートに新言語が表示されません。 **対処方法:** `translation_tracking.enabled` を有効にしてください。 |
| `LOCALE_ADD_PAGES_MISSING` | 警告：`missing_page_policy: "error"` では、新言語の全ページがそろうまでビルドが停止します。 **対処方法:** ページを翻訳するか、翻訳中は `"skip"` を指定してください。 |

## 検索

| コード | 原因と対処方法 |
| --- | --- |
| `SEARCH_INDEX_LOCALE_EMPTY` | 検索は有効ですが、この言語のページがすべて検索対象から除外されています。 **対処方法:** 1ページ以上で `search.indexed` を有効にするか、この言語の検索を無効にしてください。 |
| `SEARCH_DOCUMENT_OUTSIDE_BASE` | ページの URL が `base_url` の範囲外です。 **対処方法:** `base_url` とページの `slug` を確認してください。 |
| `SEARCH_TEXT_INVALID_UTF8`, `SEARCH_TEXT_PARSE_FAILED` | 検索用にページのテキストを解析できません。 **対処方法:** UTF-8 で保存し、メッセージに示された箇所のマークアップを修正してください。 |
| `SEARCH_RUNTIME_MISSING`, `SEARCH_RUNTIME_INVALID_UTF8` | Docara パッケージ内の検索ファイルが破損しているか、存在しません。 **対処方法:** `composer install` で Docara を再インストールしてください。 |
| `SEARCH_COMPONENT_CALL_INVALID` | コンポーネントの検索用内部データが破損しています。 **対処方法:** Docara リポジトリに報告してください。 |

## 背景エフェクト

エフェクトは `docara.json` の `effects` と [hero](/ja/components/layout/hero/) ブロックの `effect` パラメーターで設定します。

| コード | 原因と対処方法 |
| --- | --- |
| `EFFECTS_INVALID` | `effects` がオブジェクトではありません。 **対処方法:** `"effects": {"catalogue": "https://.../"}` のように指定してください。 |
| `EFFECTS_CATALOGUE_INVALID` | カタログ URL が `https://` で始まらない、末尾に `/` がない、またはコミットに固定されていません。 **対処方法:** `https://cdn.jsdelivr.net/gh/simai/ui-effects@<コミット>/` の形式で指定してください。 |
| `EFFECTS_CATALOGUE_REQUIRED` | ページがエフェクトを使っていますが、`effects.catalogue` がありません。 **対処方法:** `docara.json` に `effects.catalogue` を追加してください。 |
| `EFFECTS_OUTSIDE_CATALOGUE` | エフェクトの URL が `effects.catalogue` のカタログ外です。 **対処方法:** 設定したカタログのエフェクトだけを使用してください。 |
| `EFFECTS_INDEX_INVALID` | `effects.index` が `.json` ファイルへの相対パスではありません。 **対処方法:** `catalogue/index.json` のようなパスを指定してください。 |
| `EFFECTS_INDEX_SHA256_INVALID` | `effects.index_sha256` が64桁の小文字の16進数ではありません。 **対処方法:** ファイルの SHA-256 ハッシュを省略せずコピーしてください。 |
| `EFFECTS_BOOT_INVALID` | ビルド後にエフェクトの起動スクリプトが変更されています。 **対処方法:** 再ビルドし、出力ディレクトリのファイルを直接編集しないでください。 |

ブロック内のエフェクトパラメーターに関するコードは [Hero](/ja/reference/errors/content/#hero) を参照してください。

## 404 ページ

`not_found.enabled` が `false` でなければ、Docara はサイトのルートに `404.html` を生成します。本文は既定言語の `404.md`、または `lang.json` の `error.not_found.*` から取得します。

| コード | 原因と対処方法 |
| --- | --- |
| `PORTAL_NOT_FOUND_PAGE_FORBIDDEN` | ポータル用ビルドに `not_found.enabled: true` が指定されています。404 ページはポータルが管理します。 **対処方法:** `docara.json` から `not_found` を削除してください。 |
| `PORTAL_FILE_COLLISION` | ポータルが管理する `404.html`、`robots.txt`、`sitemap.xml`、`CNAME`、`.nojekyll` のいずれかがビルドに含まれています。 **対処方法:** コンテンツから該当ファイルを削除してください。 |

## サイトの URL と `llms.txt`

| コード | 原因と対処方法 |
| --- | --- |
| `SITE_URL_INVALID` | `site_url` が完全な `http(s)://` の URL ではないか、`?`、`#`、ログイン情報、`..` を含んでいます。 **対処方法:** `https://example.com/docs/` のような URL を指定してください。 |
| `SITE_URL_BASE_MISMATCH` | `site_url` のパスと `base_url` が一致しません。 **対処方法:** 公開する URL を基に両方の値をそろえてください。 |
| `DISCOVERY_FILE_COLLISION` | コンテンツ内に公開対象の `sitemap.xml`、`robots.txt` または `llms.txt` がすでにあります。 **対処方法:** 独自のファイルを削除するか、`site_url` の指定を外してください。 |
| `DISCOVERY_AI_CRAWLERS_INVALID` | `discovery.ai_crawlers` が `allow` または `deny` ではありません。 **対処方法:** AI 向けテキストクローラーにサイトへのアクセスを許可する場合は `allow`、拒否する場合は `deny` を使ってください。 |
| `DISCOVERY_LINK_INVALID` | `discovery.llms_links` に安全でないパスが指定されています。 **対処方法:** `..` を含まない、`base_url` を基準とする相対パスを指定してください。 |
| `DISCOVERY_URL_OUTSIDE_BASE` | `llms.txt` の URL が `base_url` の範囲外です。 **対処方法:** `base_url`、`site_url`、リンクのパスを確認してください。 |

## テーマとブランド

| コード | 原因と対処方法 |
| --- | --- |
| `THEME_INVALID` | `theme` が `color` を持つオブジェクトではありません。 **対処方法:** `"theme": {"color": "#0a7d4f"}` のように指定してください。 |
| `THEME_COLOR_INVALID` | 色が `#rgb` または `#rrggbb` 形式ではありません。 **対処方法:** 色名の代わりに16進カラーコードを指定してください。 |
| `THEME_CHOICES_INVALID` | `theme.choices` が空または8件を超えています。選択肢に `id`、`color`、`title` がない場合や、`id` が重複する、`site` と一致する、小文字のラテン文字・数字・ハイフン以外を含む場合も該当します。 **対処方法:** `{"id": "forest", "color": "#2e7d32", "title": "森"}` を参考に修正してください。 |
| `THEME_HUE_INVALID`, `THEME_CHROMA_INVALID` | `hue` が0～360、または `chroma` が0～150の範囲外です。 **対処方法:** 範囲内の整数を指定するか、フィールドを削除してください。 |
| `THEME_FRAMEWORK_UNSUPPORTED` | 固定された SIMAI Framework のバージョンはパレットを生成できません。 **対処方法:** テーマ生成に対応するバージョンに `simai-framework.lock.json` を更新するか、`theme` を削除してください。 |
| `THEME_PALETTE_FAILED`, `THEME_PALETTE_RESULT_INVALID`, `THEME_PALETTE_RUNTIME_UNAVAILABLE` | パレット生成プログラムが起動しないか、想定外の結果を返しました。 **対処方法:** ビルド環境で Node.js を利用できることを確認して再ビルドしてください。 |
| `BRANDING_CREDIT_SITE_ONLY` | `branding.credit` が `section.json` または `<page>.page.json` にあります。 **対処方法:** `docara.json` に移動してください。 |
| `BRAND_ASSET_NOT_FOUND` | ロゴ、アイコン、ソーシャルメディア用画像のファイルが見つかりません。 **対処方法:** プロジェクトのルートからのパスを確認してください。 |
| `BRAND_ASSET_PATH_INVALID`, `BRAND_ASSET_SYMLINK_FORBIDDEN` | パスが安全でないか、リンクを経由しています。 **対処方法:** ファイルをプロジェクト内に置き、相対パスを指定してください。 |
| `BRAND_ASSET_TYPE_FORBIDDEN` | ファイル形式が対応外です。 **対処方法:** SVG、PNG、JPEG、WebP、ICO を使ってください。 |
| `BRAND_SHARE_IMAGE_TYPE_FORBIDDEN` | ソーシャルメディア用画像が PNG、JPEG、WebP のいずれでもありません。 **対処方法:** 対応する形式で保存してください。 |
| `BRAND_ASSET_TOO_LARGE` | ファイルが2 MBを超えています。 **対処方法:** ファイルサイズを小さくしてください。 |
| `BRAND_DARK_LOGO_REQUIRES_LOGO` | `logo` なしで `logo_dark` が指定されています。 **対処方法:** 通常の `logo` を追加してください。 |
| `BRAND_ASSET_READ_FAILED`, `BRAND_ASSET_PUBLICATION_FAILED` | ファイルを読み取れないか、ビルド結果にコピーできませんでした。 **対処方法:** ファイルの権限とディスクの空き容量を確認してください。 |

## ヘッダーメニューと閲覧設定パネル

| コード | 原因と対処方法 |
| --- | --- |
| `DECLARATIVE_HEADER_NAVIGATION_ITEMS_REQUIRED` | `header_navigation.enabled: true` に対して `items` がありません。 **対処方法:** `items` にリンクを追加するか、メニューを無効にしてください。 |
| `DECLARATIVE_HEADER_NAVIGATION_LIMIT_EXCEEDED` | リンクが8件を超えています。 **対処方法:** 8件以下にしてください。 |
| `DECLARATIVE_HEADER_NAVIGATION_INVALID` | リンクの形式が不正であるか、`id` が重複しています。 **対処方法:** 各リンクの `id`、`label`、`href` を確認してください。 |
| `READER_PREFERENCES_FIELD_UNKNOWN`, `READER_PREFERENCES_FIELD_INVALID` | 閲覧設定パネルに未知の項目が指定されています。 **対処方法:** `appearance.theme`、`appearance.font_size`、`appearance.content_width` を使ってください。 |
| `READER_PREFERENCES_FIELD_DUPLICATE`, `READER_PREFERENCES_GROUP_DUPLICATE` | 設定項目またはグループが重複しています。 **対処方法:** 重複を削除してください。 |
| `READER_PREFERENCES_FIELD_GROUP_MISMATCH` | 設定項目が別のグループにあります。 **対処方法:** `appearance` グループに移動してください。 |
| `READER_PREFERENCES_FIELD_HIDDEN_CONFLICT` | 同じ設定項目がグループと `hidden_fields` の両方にあります。 **対処方法:** どちらか一方だけにしてください。 |
| `READER_PREFERENCES_GROUP_INVALID`, `READER_PREFERENCES_HIDDEN_FIELDS_INVALID`, `READER_PREFERENCES_VIEW_INVALID` | グループ、非表示設定のリスト、または `view` の形式が不正です。 **対処方法:** `reader_preferences` を[サイト設定](/ja/reference/docara-json/#メニュー-閲覧-検索)と照合してください。 |
| `READER_PREFERENCES_AUTHORED_VALUE_INVALID` | 閲覧設定の既定値が許可されていません。 **対処方法:** 対応する選択肢から値を選んでください。 |

## ポータル用のビルド

詳しくは[ポータル用のビルド](/ja/build/portal/)を参照してください。

| コード | 原因と対処方法 |
| --- | --- |
| `PORTAL_INVALID` | `portal` がオブジェクトではありません。 **対処方法:** `product` と `home_url` を持つオブジェクトとして `portal` を記述してください。 |
| `PORTAL_PRODUCT_INVALID` | `portal.product` の形式が不正です。 **対処方法:** 小文字のラテン文字で始め、小文字のラテン文字、数字、ハイフンだけを使ってください。 |
| `PORTAL_HOME_URL_INVALID`, `PORTAL_HOME_INVALID` | `home_url` が `https://` の URL ではないか、`?` や `#` を含んでいます。 **対処方法:** `https://simai.io/ru/` のような URL を指定してください。 |
| `PORTAL_HOME_LABEL_INVALID` | `home_label` が空か、80文字を超えています。 **対処方法:** 短いラベルを指定してください。 |
| `PORTAL_SITE_URL_REQUIRED` | `site_url` がありません。 **対処方法:** ポータル上のサイトの完全な URL を指定してください。 |
| `PORTAL_SINGLE_LOCALE_REQUIRED` | ポータル用のビルドに複数の言語が含まれています。 **対処方法:** 言語ごとにビルドしてください。 |
| `PORTAL_UNPREFIXED_ROUTING_REQUIRED` | `locale_routing.strategy` が `default_unprefixed` ではありません。 **対処方法:** ポータル側のパスに言語が含まれるので、`default_unprefixed` を指定してください。 |
| `PORTAL_PROFILE_MISSING`, `PORTAL_SITE_MISSING` | `portal` の設定または `docara.json` がないサイトで `docara portal-artifact` を実行しました。 **対処方法:** `portal` を設定したサイトのディレクトリで実行してください。 |
| `PORTAL_BUILD_MISSING`, `PORTAL_INDEX_MISSING` | 出力ディレクトリまたはその中の `index.html` が見つかりません。 **対処方法:** 先に `docara build` を実行してください。 |
| `PORTAL_BUILD_LINK`, `PORTAL_BUILD_UNREADABLE`, `PORTAL_PATH_TOO_LONG` | ビルド結果にリンク、読み取れないファイル、長すぎる名前が含まれています。 **対処方法:** 長いパスを短くし、サイトを再ビルドしてください。 |
| `PORTAL_PAGE_INVALID`, `PORTAL_FRAMEWORK_PAIR_MISSING` | ビルド済みページが、このポータル向けに Docara が生成する形式と一致しません。 **対処方法:** 再ビルドし、出力を直接編集しないでください。 |
| `PORTAL_OUTPUT_INVALID`, `PORTAL_RELEASE_INVALID`, `PORTAL_DOCARA_VERSION_MISSING` | アーカイブを作成できないか、Docara のインストールが破損しています。 **対処方法:** アーカイブの出力ディレクトリを確認し、Docara を再インストールしてください。 |
