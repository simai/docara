---
description: "メニュー、レイアウト領域、独自のシェル構成、プロジェクトのコンポーネント、design/ 内のレイアウト、構成レシピのエラーコードと対処方法。"
tags: [error, layout, regions, smart, design, recipe, binding]
---

# 外観と拡張のエラー

これらのエラーは、メニュー、レイアウト領域、独自のシェルセクション、`smart/` のプロジェクトコンポーネント、`design/` のレイアウトとセクション、構成レシピなど、ページの骨組みを組み立てる際に発生します。[レイアウトの領域](/ja/settings/layout-and-regions/)と[インターフェースの構成](/ja/development/composition/)を参照してください。

## メニューとレイアウト

| コード | 原因と対処方法 |
| --- | --- |
| `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` | メニューが4階層を超えています。 **対処方法:** 5階層目以降のページを上位に移すか、セクションをまとめてください。 |
| `DECLARATIVE_CONTAINER_MAX_INVALID` | `layout.container.max` — 1 から 8 までの整数ではありません。**対処方法:** 1 から 8 の範囲内の数を指定してください。多くのサイトでは `7` が適しています。 |
| `DECLARATIVE_CONTENT_GAP_INVALID` | `layout.content.gap` が0から8までの整数ではありません。 **対処方法:** 通常の記事には `0` を指定し、ランディングページには8以下の値を指定してください。 |
| `DECLARATIVE_REQUIRED_REGION_DISABLED` | 主要領域 `main` が無効です。**対処方法:** `layout.regions.main.enabled: false` を削除してください。 |
| `DECLARATIVE_LAYOUT_CONFIGURATION_INVALID` | `layout.key` は登録されていないレイアウトを指します。**対処方法:** `docara.docs` または `design/layouts/` のプロジェクトレイアウトを指定してください。 |
| `DECLARATIVE_SHELL_BRANDING_INVALID` | ダークテーマ用のロゴがメインロゴが指定されていない、または`logo`モードでロゴファイルが指定されていない場合があります。**対処方法:** `brand`セクションでメインロゴを指定してください。 |

## 自作の領域構成

`layout.regions.<領域>.sections`領域はセクションとブロックから構成されます。

| コード | 原因と対処方法 |
| --- | --- |
| `DECLARATIVE_REGION_UNKNOWN` | `layout.regions` にレイアウトに存在しない領域があります。 **対処方法:** `header`、`sidebar`、`main`、`outline`、`footer` を使ってください。 |
| `DECLARATIVE_REGION_CONFIGURATION_INVALID`, `DECLARATIVE_REGION_SECTION_INVALID`, `DECLARATIVE_REGION_BLOCK_INVALID`, `DECLARATIVE_REGION_ELEMENT_INVALID` | 領域、セクション、またはブロックの記述が誤っています：オブジェクトが存在しません、`id`または`section`が指定されていません、不明なフィールドがあります。**対処方法:**[「カスタム領域の構成」](/ja/settings/layout-and-regions/#領域を独自に構成する)の例と記録を確認してください。 |
| `DECLARATIVE_REGION_SECTION_LIMIT_EXCEEDED`, `DECLARATIVE_REGION_BLOCK_LIMIT_EXCEEDED` | 1つの領域が8セクション、または1つのセクションが12ブロックを超えています。 **対処方法:** 項目をまとめるか、不要な項目を削除してください。 |
| `DECLARATIVE_SECTION_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_BLOCK_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_DOCUMENT_NODE_ID_DUPLICATED` | 2つの要素が同じ`id`を取得しました。**対処方法:** 各セクションおよびブロックに独自の`id`を割り当ててください。 |
| `DECLARATIVE_DOCUMENT_REGION_MANAGED` | 領域`main`はページ自体で埋められ、セクションで説明することはできません。**対処方法:** `main`から`sections`を削除してください。 |
| `DECLARATIVE_SECTION_CAPABILITY_MISMATCH`, `DECLARATIVE_SECTION_REGION_FORBIDDEN` | そのセクションはこの領域に適していません。**対処方法:** そのセクションが対象とする領域に配置してください。対応する情報は`docara atlas --json`で確認できます。 |
| `DECLARATIVE_BLOCK_SECTION_FORBIDDEN`, `DECLARATIVE_BLOCK_SLOT_FORBIDDEN`, `DECLARATIVE_REGION_BLOCK_KIND_FORBIDDEN`, `DECLARATIVE_BLOCK_PAYLOAD_MISMATCH` | このセクションまたは指定位置にブロックを配置できないか、ブロックの種類とデータが適合しません。 **対処方法:** `shell.element` または `shell.smart` を使い、フィールドを例と照合してください。 |
| `DECLARATIVE_ELEMENT_INVALID`, `DECLARATIVE_ELEMENT_HREF_FORBIDDEN`, `DECLARATIVE_ELEMENT_HREF_INVALID`, `DECLARATIVE_ELEMENT_ARIA_LABEL_INVALID` | `shell.element` の定義で、リンク以外に `href` が指定されている、リンクがサイト外を指す、またはスクリーンリーダー用のラベルが空です。 **対処方法:** `href` は `a` にのみ指定し、サイトのルートからのパスとラベルを設定してください。 |
| `DECLARATIVE_REGION_SET_PASSPORT_INVALID`, `SET_PASSPORT_PACKAGE_UNKNOWN`, `SET_PASSPORT_INVALID` | `shell.set-passport` の定義が不正、フッター外に配置されている、または `simai-framework.lock.json` でコンポーネントセットとして定義されていないパッケージを指定しています。セットの `set.json` が読み取れない、または名前がない場合も該当します。 **対処方法:** ブロックを `footer` に置き、`package` にロックファイルのセット名、`history` にサイトのルートからのパスを指定してください。`set.json` に問題がある場合は、セットのパッケージを再度組み込んでください。 |
| `DECLARATIVE_VIEW_UTILITY_NOT_ALLOWED` | `utilities` では、固定バージョンの SIMAI Framework に存在しないクラスが指定されています。**対処方法:** [Framework ユーティリティリファレンス](https://ui.simai.io/) からクラスを使用してください。 |
| `DECLARATIVE_AUTHOR_EXECUTABLE_SURFACE_FORBIDDEN` | `layout` にテンプレートやコードとみなされるフィールドがあります。名前に `template`、`html`、`script`、`style`、`php`、`path` などがある場合や、値に `<script`、`<style`、`<?php`、`javascript:` がある場合です。設定で選択できるのは登録済み要素だけです。 **対処方法:** フィールドを削除し、独自のマークアップを `design/` のセクションとして定義してください。 |

## シェルのデータバインディング

| コード | 原因と対処方法 |
| --- | --- |
| `DECLARATIVE_REGION_BINDING_FORBIDDEN`, `DECLARATIVE_BINDING_CAPABILITY_MISMATCH` | `bind` が未知のバインディングまたは領域に適さないバインディングを指しています。 **対処方法:** `docara atlas --json` で該当領域に対応するバインディングを選んでください。 |
| `BINDING_SMART_MISMATCH`, `BINDING_PRESENTATION_FORBIDDEN` | バインディングが対象のコンポーネントまたはビューにデータを渡せません。 **対処方法:** バインディングの定義にあるコンポーネントとビューを指定してください。 |
| `BINDING_OWNED_PROP_COLLISION` | バインディングが設定するパラメーターを手動でも指定しています。 **対処方法:** `props` からそのパラメーターを削除してください。 |

## プロジェクトのコンポーネント

プロジェクトのコンポーネントは `smart/<名前>/` に置きます。ひな形の確認には `docara scaffold smart <名前> --dry-run` が使えます。

| コード | 原因と対処方法 |
| --- | --- |
| `SMART_PROJECT_NAMESPACE_RESERVED` | 名前空間 `ui` と `docara` は組み込みコンポーネント用です。 **対処方法:** `smart.namespace` に `project` など別の名前を指定してください。 |
| `SMART_PROVIDER_NAMESPACE_INVALID`, `SMART_PROVIDER_NAMESPACE_REQUIRED`, `SMART_PROVIDER_NAMESPACE_NOT_OWNED`, `SMART_PROVIDER_NAMESPACE_COLLISION` | コンポーネント名がプロジェクトの名前空間で始まらないか、ほかの名前と重複しています。 **対処方法:** `smart/<名前空間>.<名前>/` の形式でディレクトリを命名してください。例：`smart/project.notice/`。 |
| `SMART_PROVIDER_JSON_INVALID`, `SMART_MANIFEST_INVALID`, `DECLARATIVE_SMART_MANIFEST_INVALID` | `manifest.json` またはビューファイルの JSON が不正か、Atlas で使うパラメーターの例などの必須項目がありません。 **対処方法:** `docara validate smart <名前>` を実行し、指摘されたフィールドを修正してください。 |
| `SMART_PROVIDER_TEMPLATE_REQUIRED` | `template/` コンポーネントのフォルダには、`.php` または `.blade.php` のテンプレートが1つも存在しません。**対処方法:** たとえば `template/default.php` のテンプレートを追加してください。 |
| `SMART_PROVIDER_ASSET_INVALID` | `manifest.json` の `assets` にあるスタイルやスクリプトのパスが文字列ではないか、ファイルがありません。 **対処方法:** ファイルをコンポーネントのディレクトリに置き、パスを文字列で指定してください。 |
| `SMART_PROVIDER_ALIASES_INVALID` | `extensions.docara.aliases` にあるコンポーネントの別名が不正です。 **対処方法:** `{"other.name": "理由"}` のように、空でない理由を持つオブジェクトで指定してください。 |
| `SMART_PROVIDER_ROOT_UNSAFE`, `SMART_PROVIDER_PATH_UNSAFE`, `SMART_PROVIDER_SYMLINK_FORBIDDEN` | コンポーネントのフォルダ内にシンボリックリンクがあるか、またはパスが`smart/`を越えている場合があります。**対処方法:** リンクを通常のファイルに置き換えてください。 |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | ページまたはコマンドが存在しないコンポーネントを指定しています——通常は`:::`の後に名前が誤って入力されているものです。**対処方法:** `docara list smart`の名前を使用してください。 |
| `DECLARATIVE_COMPOSITE_PRESET_UNKNOWN`, `DECLARATIVE_COMPOSITE_PRESET_INVALID` | 複合コンポーネントにそのプレセットが存在しないか、または文字列で記録されていない場合があります。**対処方法:** `docara inspect smart <名前> --json` からプレセット名を取得してください。 |
| `DECLARATIVE_COMPOSITE_PROPS_INVALID`, `DECLARATIVE_COMPOSITE_MANIFEST_INVALID` | コンポーネントのパラメータがその記述と一致していませんまたは記述が破損しています。**対処方法:** `docara inspect smart <名前> --json`とパラメータを確認してください。 |

## プロジェクトのレイアウトとセクション

プロジェクト独自のレイアウト、ビュー、セクション、ブロックは、それぞれ `design/layouts/`、`design/views/`、`design/sections/`、`design/blocks/` に置きます。

| コード | 原因と対処方法 |
| --- | --- |
| `DESIGN_PROJECT_NAMESPACE_RESERVED` | 名前空間 `docara`、`content`、`shell` または `ui` が使用されています。**対処方法:** プロジェクトの名前空間を使用してください。 |
| `DESIGN_ARTIFACT_JSON_INVALID` | `design/` 内のファイルの JSON が不正です。 **対処方法:** 構文を修正してください。 |
| `DESIGN_ARTIFACT_ID_INVALID`, `DESIGN_VIEW_ID_INVALID` | ファイル名または`id`が誤っています。**対処方法:** `layout.<名前空間>.<名前>`または`section.<名前空間>.<名前>`でビューを命名してください。 |
| `DESIGN_ARTIFACT_NAMESPACE_FORBIDDEN`, `DESIGN_NAMESPACE_COLLISION` | 説明では外部の名前空間を使用しています。**対処方法:** プロジェクトの名前空間を使用してください。 |
| `DESIGN_ARTIFACT_DUPLICATE` | 2つの記述が同じ`id`を有しています。**対処方法:** そのうちの1つを再命名してください。 |
| `DESIGN_ARTIFACT_PATH_INVALID`, `DESIGN_ARTIFACT_OUTSIDE_ROOT`, `DESIGN_PROVIDER_ROOT_INVALID`, `DESIGN_PROVIDER_ROOT_MISSING`, `DESIGN_PROVIDER_DIRECTORY_INVALID` | `design/` またはそのサブディレクトリがリンク、存在しない、またはファイルが誤ったサブディレクトリに置かれています。 **対処方法:** 通常のディレクトリ `design/layouts`、`views`、`sections`、`blocks` にファイルを配置してください。 |
| `DESIGN_DEFAULT_LAYOUT_INVALID` | 既定のレイアウトが指定されていないか、複数指定されています。 **対処方法:** 既定のレイアウトを1つだけ指定してください。 |
| `DESIGN_LAYOUT_VIEW_INVALID`, `DESIGN_LAYOUT_REGION_CONTRACT_INVALID`, `DECLARATIVE_LAYOUT_VIEW_REGIONS_MISMATCH` | レイアウトが存在しないビューを参照しているか、ビューがレイアウトの領域の一部を省略または重複して配置しています。 **対処方法:** 各領域をビューに1回ずつ配置してください。 |
| `DESIGN_SECTION_VIEW_INVALID`, `DESIGN_SECTION_SLOT_CONTRACT_INVALID`, `DESIGN_SECTION_REGION_CONTRACT_INVALID`, `DESIGN_SECTION_BLOCK_CONTRACT_INVALID`, `DECLARATIVE_SECTION_VIEW_SLOTS_MISMATCH` | セクションが存在しないビューやブロックを参照している、スロットがビューと一致しない、または指定した領域に適合しません。 **対処方法:** `docara validate section <id>` でセクションを検証してください。 |
| `DESIGN_VIEW_TREE_INVALID`, `DECLARATIVE_VIEW_TAG_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_INVALID`, `DECLARATIVE_VIEW_UTILITY_INVALID`, `DECLARATIVE_VIEW_NODE_INVALID`, `DECLARATIVE_VIEW_TARGET_DUPLICATED` | ビューツリーが禁止されたタグや属性を使用している、形式が不正、または同じスロットを2回配置しています。 **対処方法:** `docara schema view --json` に表示される許可済みのタグと属性を使用してください。 |
| `DECLARATIVE_DEFINITION_NOT_ALLOWED`, `DESIGN_ARTIFACT_NOT_FOUND` | 登録されていない定義を指定しています。 **対処方法:** `docara list layout`、`view`、`section`、`block` で表示される `id` を選んでください。 |

## 構成レシピ

構成レシピ（ページのフロントマターの `composition_recipe`）は、あらかじめ用意された要素からページを組み立てます。

| コード | 原因と対処方法 |
| --- | --- |
| `COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT` | レシピページには独自のテキストがあります。**対処方法:** レシピのソースに表示されるテキストを移行し、ページファイルには`---`の間に位置する設定ブロックのみを残してください。 |
| `COMPOSITION_RECIPE_PLAN_PARITY_FAILED`, `COMPOSITION_RECIPE_DOCUMENT_INVALID` | 再現するだけのはずのページ計画をレシピが変更したか、ページの定義が不完全です。 **対処方法:** サイト全体を再ビルドし、再発する場合は報告してください。 |
| `COMPOSITION_RECIPE_LOCK_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_CONFLICT` | 別のビルドが同時に実行されています。**対処方法:** そのビルドが終了するまで待ち、再実行してください。 |
| `COMPOSITION_RECIPE_SNAPSHOT_MISSING`, `COMPOSITION_RECIPE_SNAPSHOT_UNKNOWN`, `COMPOSITION_RECIPE_SNAPSHOT_INTEGRITY_FAILED`, `COMPOSITION_RECIPE_SNAPSHOT_COLLISION`, `COMPOSITION_RECIPE_HEAD_INVALID`, `COMPOSITION_RECIPE_HEAD_COLLISION`, `COMPOSITION_RECIPE_DIGEST_INVALID`, `COMPOSITION_RECIPE_PAGE_KEY_INVALID`, `COMPOSITION_RECIPE_RESULT_INVALID`, `COMPOSITION_RECIPE_ACTIVATION_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_REVISION_INVALID` | レシピの保存済みの結果が破損している、手動で変更された、または書き込みに失敗しました。 **対処方法:** プロジェクトのルートにある `.docara/composition-recipe/` を削除してフルビルドしてください。 |

## 関連項目

- [レイアウトの領域](/ja/settings/layout-and-regions/)
- [インターフェイスの構成](/ja/development/composition/)
- [スマート・コンポーネント](/ja/development/smart-components/)
- [エラーコード](/ja/reference/errors/)
