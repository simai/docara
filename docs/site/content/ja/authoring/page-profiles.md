---
description: "docara.authoring.json でページの種類を設定し、docara validate page で検証する方法、種類の推定、新規ページの作成、AGENTS.md について説明します。"
---

# ページプロファイル

プロファイルは手順書、リファレンス、ランディングページなど、ページの種類を表します。`docara validate page` はそれに基づき、手順書の番号付き手順などの必須要素を確認し、編集者向けの質問を出力します。Markdown を書き換えたり、AI を呼び出したり、ビルドを停止したりはしません。

プロファイルは任意です。`docara.authoring.json` もフロントマターの `profile` もなければ検査は行われず、ビルドの出力は変わりません。`docara init` で作成する新規プロジェクトには、この設定ファイル、種類ごとのページのひな形、AI アシスタント用の `AGENTS.md` が最初から含まれます。

## `docara.authoring.json` ファイル

ファイルはプロジェクトのルートで `docara.json` の隣に置きます。

```json
{
  "schema": "docara.authoring.v1",
  "default_profile": "article",
  "rules": [
    {"match": "index.md", "profile": "landing"},
    {"match": "start.md", "profile": "tutorial"},
    {"match": "reference/**", "profile": "reference"},
    {"match": "development/architecture.md", "profile": "explanation"}
  ]
}
```

| フィールド | 設定内容 |
| --- | --- |
| `schema` | ファイルの種類。常に `docara.authoring.v1` です。 |
| `default_profile` | どのルールにも一致しないページのプロファイル。指定しなければ[プロファイル未指定時](#プロファイル未指定時)の規則で推定します。 |
| `infer_profiles` | `false` にすると推定を無効にします。既定値は `true` です。 |
| `rules` | パスに応じてページのプロファイルを指定するルール。 |
| `rules[].match` | 言語ディレクトリからのパス（例：`reference/cli.md`）。`*` は同じディレクトリ内の名前の一部、`**` は任意の数のディレクトリ、`?` は 1 文字に一致します。 |
| `rules[].profile` | 一致したページに使うプロファイル。 |
| `rules[].template` | 一致したページに使う[ページテンプレート](/ja/authoring/page-templates/)。ルールには `profile`、`template`、または両方を指定します。 |
| `templates` | セクションの構成と順序を定める[ページテンプレート](/ja/authoring/page-templates/)。 |
| `audiences` | サイトの読者の一覧（例：`["reader", "author"]`）。現時点では形式だけを検証し、結果には影響しません。 |

一つのページが異なるプロファイルを指定する二つのルールに一致すると、検証は `AUTHORING_RULE_CONFLICT` で停止します。一つのプロファイルに決まるようパスを絞ってください。

## フロントマターで指定する

個別ページのフロントマターにもプロファイルを指定できます。これは `docara.authoring.json` のルールより優先されます。

```markdown
---
profile: how_to
---

# サイトを公開する方法
```

## プロファイル別の検査内容

| プロファイル | 用途 | 必要な要素 |
| --- | --- | --- |
| `landing` | セクションの入口と次の行動への案内 | `#` 一つ、導入、二つ以上の `##`、リンクまたはブロック |
| `article` | 一つのテーマについて筋道立てて説明 | `#` 一つ、導入、一つ以上の `##` |
| `tutorial` | 実例に沿って最初から成果を得るまで学習 | `#` 一つ、2 ステップ以上の番号付きリスト |
| `how_to` | 一つの具体的な課題を解決 | `#` 一つ、2 ステップ以上の番号付きリスト |
| `reference` | 必要な情報を正確に引ける資料 | `#` 一つ、導入、表・リスト・コード・ブロックのいずれか |
| `explanation` | 理由、仕組み、制約を説明 | `#` 一つ、導入、一つ以上の `##` |

必要な要素がないと、`docara validate page` は `PAGE_PROFILE_ORDERED_STEPS_MISSING` などの `PAGE_PROFILE_<PART>_MISSING` を報告します。検証した各ページには `PAGE_EDITORIAL_REVIEW_REQUIRED` も付きます。これは自動判定できない内容を編集者が確認するための質問一覧です。

```bash
php vendor/bin/docara validate page /ja/start/ --json
```

`docara build` はビルド後にドキュメントの評価点と要確認ページ数を 1 行で表示します。サイトはそのまま生成されます。詳細は `docara qa report` で確認できます（[ドキュメントの品質](/ja/authoring/documentation-quality/)を参照）。

## プロファイル未指定時

フロントマター、ルール、`default_profile` のいずれでも決まらない場合、Docara はパスと本文からプロファイルを推定します。次の条件を上から調べ、最初に一致したものを使います。

| 条件 | プロファイル |
| --- | --- |
| どのディレクトリでも `index.md` | `landing` |
| ディレクトリ名またはファイル名が `tutorial`、`getting-started`、`quickstart`、`learn` | `tutorial` |
| ディレクトリ名またはファイル名が `how-to`、`howto` | `how_to` |
| ディレクトリ名またはファイル名が `reference`、`api`、`glossary` | `reference` |
| ディレクトリ名またはファイル名が `explanation`、`concepts`、`architecture` | `explanation` |
| 番号付きの手順が三つ以上 | `how_to` |
| 表、リスト、定義が本文の行の 60% 以上 | `reference` |
| その他 | `article` |

推定結果は参考情報です。`docara validate page` は `PAGE_PROFILE_INFERRED` と推定理由を表示し、不足する要素には `advisory` を付けます。これらはビルドの集計対象にならず、ビルドも停止しません。推定が合っていればフロントマターに `profile:` を書きます。推定を無効にするには `docara.authoring.json` に `"infer_profiles": false` を追加します。

推定は `docara.authoring.json` がある場合だけ機能します。このファイルがない旧サイトは従来どおりビルドできます。

## 種類を指定して新しいページを作る

`docara scaffold page` は、フロントマター、`description` の記入欄、種類に応じたセクションを含むページを作成します。

```bash
php vendor/bin/docara scaffold page --type=how_to --title="キーの変更方法"
php vendor/bin/docara scaffold page guides/install --type=tutorial --title="インストール"
```

アドレスを省くと、その種類のディレクトリ（`getting-started/`、`how-to/`、`reference/`、`explanation/`）があればそこに作られ、タイトルからファイル名が決まります。ひな形は既定ロケールが英語かロシア語ならその言語、それ以外は英語で作られます。作成時は `draft: true` です。案内文を自分の内容に置き換えてこの行を削除すると公開できます。Smart コンポーネントと同様、`--dry-run` は計画だけを作ります。

## AI アシスタント向けの手引き

`docara init` は、多くのコーディング用 AI アシスタントが参照する `AGENTS.md` をプロジェクトのルートに置きます。プロジェクト、ページの種類と必須要素、執筆規則、新規ページを作るコマンド、完了前に実行する検証を説明したファイルです。必要に応じて編集できます。

`AGENTS.md` がすでにあれば `init` はそのまま残し、`docs/AGENTS.docara.md` に手引きを書きます。既存の `AGENTS.md` から参照してください。

同じ標準は `docara capabilities --json` の `documentation_standard` と MCP ツール `docara_authoring_standard` からも取得できます。

## 設定ファイルのエラー

| コード | 原因と対処 |
| --- | --- |
| `AUTHORING_JSON_INVALID` | JSON の構文が不正です。**対処：** 構文を修正してください。 |
| `AUTHORING_SCHEMA_INVALID` | ルートがオブジェクトではありません。**対処：** `{"schema": "docara.authoring.v1", ...}` で始めてください。 |
| `SCHEMA_VALIDATION_FAILED` | 未知のフィールド、不正なプロファイル、先頭が `/` または `..` を含む `match` パスがあります。**対処：** 上の表と照合してください。 |
| `AUTHORING_FILE_UNSAFE` | シンボリックリンクまたはハードリンクです。**対処：** 通常のファイルに置き換えてください。 |
| `AUTHORING_RULE_CONFLICT` | 複数のルールが異なるプロファイルを指定しています。**対処：** `match` のパスを絞ってください。 |
| `AUTHORING_PROFILE_UNKNOWN` | 未知のプロファイルです。**対処：** 六つのプロファイルから選んでください。 |

## 関連項目

- [ページテンプレート](/ja/authoring/page-templates/) — 同種のページに必要なセクション
- [ページのメタデータ](/ja/authoring/markdown/#ページのメタデータ) — `profile` キー
- [ひな形と環境](/ja/start/templates/) — 種類ごとのひな形と `AGENTS.md`
- [CLI コマンド](/ja/reference/cli/) — `scaffold page` と `validate page`
- [ドキュメントの品質](/ja/authoring/documentation-quality/) — 0～100 の評価点と内容レビュー用の質問集
- [ドキュメントの鮮度](/ja/authoring/documentation-tracking/)
- [JSON スキーマ](/ja/reference/schemas/) — `docara.authoring.v1` スキーマ
- [エラーコード](/ja/reference/errors/)
