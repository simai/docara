---
description: "Docara の設定ファイルと管理用ファイルに対応する JSON スキーマの一覧と、スキーマ検証のほかにビルドが確認する項目。"
---

# JSON スキーマ

Docara の設定ファイルと管理用ファイルの形式は JSON スキーマで定義されています。Docara は JSON Schema Draft 2020-12 を使用し、未知のフィールド、型が異なる値、安全でないパスを拒否します。

| スキーマ識別子 | ファイル | 用途 |
| --- | --- | --- |
| `docara.site.v1` | `docara.json` | サイトの設定 |
| `docara.section.v1` | `section.json` | セクションから継承する設定 |
| `docara.page.v1` | `<page>.page.json` | 個々のページの設定 |
| `docara.redirects.v1` | `redirects_file` で指定したファイル | サイト内のリダイレクト |
| `docara.redirect_receipt.v2` | `build_<environment>.docara/redirects.json` | リダイレクト先ごとの言語、文字の表示方向、表示文言を記録した公開結果。旧バージョンが生成した v1 の記録も検証できます。 |
| `docara.component_call.v1` | 正規化されたコンポーネント呼び出し | 識別子とパラメーターの形式。呼び出し可否はコンポーネントの利用許可で決まります。 |
| `docara.framework_lock.v1` | `simai-framework.lock.json` | 固定されたランタイム、コンポーネント定義、アセットのバージョン |
| `https://schemas.simai.io/docara/component-catalog-entry/v1` | パッケージのソースにある定義 | コンポーネントカタログの1項目 |
| `https://schemas.simai.io/docara/typed-component-definition/v1` | `resources/component-catalog/typed/*.json` | 型付きコンポーネントの定義 |
| `docara.effective_component_catalog.v1` | `_docara/component-catalog.json` | 特定のビルドで使えるコンポーネントのカタログ |
| `docara.search_index.v1` | `_docara/search-index.json` | ローカル検索インデックス |
| `docara.lang.v1` | `content/<locale>/lang.json` | 言語ごとの共通インターフェースラベルのみ |
| `docara.translation_lock.v1` | `translations.lock.json` | 承認済みの翻訳のハッシュ、レビュー水準、除外項目 |
| `docara.translation_status.v1` | `build_<environment>.docara/translation-status.json` | ページと言語キーに関する再現可能なレポート |
| `docara.documentation_source.v1` | プロジェクトのソースにある JSON または組み込みプロバイダー | ドキュメントが説明する機能の公開契約 |
| `docara.documentation_lock.v1` | `documentation.lock.json` | ページ、例、元の API のフィンガープリントの承認済みの対応関係 |
| `docara.documentation_status.v1` | `build_<environment>.docara/documentation-status.json` | ソースコードに照らしたドキュメントの更新状況のレポート |
| `docara.authoring.v1` | `docara.authoring.json` | `docara validate page` が使用する[ページプロファイル](/ja/authoring/page-profiles/) |

プロジェクトで使う `page-weight.json` には Docara のスキーマがありません。このファイルは `verify-page-weight.php` のページ容量の上限を定義します。[ビルドの検証](/ja/build/verify/)を参照してください。`redirects.json` は[リダイレクト](/ja/authoring/redirects/)、`lang.json` は[インターフェース文字列](/ja/reference/lang-json/)で説明しています。

## 検証に使う例

有効な最小構成のサイト：

<!-- docara-example valid schema=site.schema.json -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json"
}
```

未知のフィールドを含む無効なサイト：

<!-- docara-example invalid schema=site.schema.json error=SCHEMA_VALIDATION_FAILED -->
```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "unknown_setting": true
}
```

無効な例は想定されるエラーを示すものです。プロジェクトにはコピーしないでください。

## フィールドと設定の階層

サイト、セクション、ページに指定できるフィールドと、継承および組み込み値の仕組みは[サイト、セクション、ページ](/ja/settings/levels-and-inheritance/)を参照してください。型と検証規則を含む全フィールドの一覧は [docara.json](/ja/reference/docara-json/) と [section.json と page.json](/ja/reference/section-and-page/)にあります。

外観設定の各グループには1つ以上のフィールドが必要です。`{}` と `[]` は拒否されます。明示的なリセットには `{"$reset": true}` を使い、同じグループの新しいキーも一緒に指定できます。テンプレートで検索が有効になっているなどの初期値は、同梱の `docara.json` に明記されています。

## ビルドのコンポーネントカタログ

機械可読のカタログには、標準 Markdown、Docara の型付きコンポーネント、固定バージョンの Framework で利用を許可された Smart コンポーネントが含まれます。未対応の機能は要求項目として記載されますが、呼び出し用の構文は提供されません。

カタログの最上位には、不変の Framework バージョンとプロバイダー情報、並べ替え済みの項目、`content_sha256`、カタログの保証対象外の事項が記載されます。正確なパラメーター、状態、制約、例は元の定義と検証済みの例に保持し、[コンポーネントリファレンス](/ja/components/)に表示します。

`_docara/component-catalog.json` はビルド結果です。作成者は直接編集しません。このファイル、Markdown、外観設定の JSON を使って利用可能な Smart コンポーネントを増やすことはできません。

## ビルド後のページ計画

Docara は HTML を書き出す前に、各ページの構成とその根拠を示す計画（resolved page plan）を生成します。

`build_<environment>.docara/resolved-page-plans.json` は出力ディレクトリの隣に置かれるビルド記録です。各ページの以下の情報を配列として格納します。

| フィールド | 内容 |
| --- | --- |
| `resolved_page_plan.configuration` | 継承を適用した最終設定 |
| `trace` | 入力ファイル、その役割、スキーマ、SHA-256 |
| `provenance` | 各設定値を指定したファイル |
| `canonical_hash` | 正規化された計画のハッシュ |
| `component_runtime` | コンポーネントの呼び出しとアセットの配置計画 |
| `output`, `url` | 物理パスと公開ルート |
| `declarative.plan.schema` | 完全な `docara.resolved_render_plan.v2` のバージョン |
| `declarative.plan.layout.view_tree` | 使用を許可された安全なレイアウトの骨組み |
| `declarative.plan.regions.*[].slots` | セクション内の名前付きスロット |
| `declarative.plan.regions.*[].blocks` | 固定 ID、スロット、Smart コンポーネントを含むブロックの呼び出し |
| `declarative.plan.diagnostics` | 構成結果と View Tree の検証結果 |

この計画は診断と統合に使う生成ファイルです。変更するには元の Markdown または JSON を編集してから、サイトを再ビルドしてください。

継承後の `/reading/breadcrumbs`、`/reading/toc`、`/reading/toc_depth`、`/reading/previous_next` の値は `configuration`、各値の出典は `provenance` にあります。生成されたパンくずリスト、目次、前後のページへのリンクを編集用の設定として計画に保存することはありません。これらはビルド時にコンテンツと正規のサイト構造から一意に導出します。

## スキーマの範囲を超える検証

スキーマでファイル形式を確認した後、ビルドはさらに以下の項目を検証します。

- パスが存在し、指定されたディレクトリ内に収まること。
- シンボリックリンクと、出力用に予約されたディレクトリ。
- ブランド用ファイルの種類、サイズ、ハッシュ。
- Framework ロックの内容と、バージョン参照が不変であること。
- コンポーネントの定義、パラメーター、依存関係、アセットの配置。
- 各ページが登録済み言語に属すること、BCP 47 タグ、言語間のディレクトリの重複、フォールバックの循環、`locales.missing_page_policy`、言語とは独立した `documentation_version`。
- リダイレクト先が存在し、衝突、連鎖、循環がなく、すべての URL が `base_url` の範囲に収まること。
- 複数のページが同じファイルに書き込まないこと。

JSON がスキーマに適合していても、参照先のファイルやビルド規則に問題があればビルドは失敗します。
