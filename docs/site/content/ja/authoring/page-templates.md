---
description: "docara.authoring.json のページテンプレートで、同じ種類のページに必要なセクション、検証、ひな形、自動生成する部分を定義します。"
---

# ページテンプレート

テンプレートは同じ種類のページに共通する `##` セクション、その順序、必須かどうかを定めます。読者はどのリファレンスページでも同じ場所から同じ種類の情報を探せます。執筆者と AI アシスタントも同じ構成で新しいページを書けます。

[プロファイル](/ja/authoring/page-profiles/)はリファレンスなどのページの種類を示し、表やリストの有無といった共通事項を検査します。テンプレートはセクション名まで指定します。テンプレートにプロファイルがあれば、そのテンプレートを使うページにも適用されます。

テンプレートの使用は任意です。どのページにも割り当てていない間は、検査項目は増えません。

## 例

次はコンポーネントのページ用テンプレートと、`components/` 配下の全ページにそれを適用するルールです。

```json
{
  "schema": "docara.authoring.v1",
  "templates": {
    "component": {
      "description": "コンポーネントのリファレンスページ。",
      "profile": "reference",
      "sections": [
        {"id": "example", "heading": "例", "required": true, "example": true},
        {"id": "markup", "heading": "マークアップ", "required": true,
         "hint": "有効な最小限のマークアップと必須要素を示します。"},
        {"id": "variants", "heading": "バリエーション", "example_per_subsection": true},
        {"id": "accessibility", "heading": "アクセシビリティ", "required": true},
        {"id": "classes", "heading": "クラス", "required": true, "generated": true},
        {"id": "see-also", "heading": "関連項目"}
      ]
    }
  },
  "rules": [
    {"match": "components/**", "template": "component"}
  ]
}
```

このテンプレートのページは `#` と短い導入で始まり、`## 例`、`## マークアップ` などがリストの順に続きます。「バリエーション」と「関連項目」は省略できますが、他のセクションは必須です。

## テンプレートのフィールド

| フィールド | 設定内容 |
| --- | --- |
| `templates` | プロジェクトのテンプレート。キーはテンプレート ID で、英小文字、数字、`_`、`-` を使います。 |
| `description` | テンプレートの用途。AI アシスタントが選択する手がかりになります。 |
| `profile` | このテンプレートのページに使うプロファイル。フロントマターまたはルールで明示した `profile` が優先されます。 |
| `other_sections` | `true` ならテンプレートにない `##` も使えます。既定は `false` で、余分なセクションは指摘されます。 |
| `sections` | 表示順に並べたセクション。 |
| `sections[].id` | セクションの固定 ID。`template_omit` から参照します。 |
| `sections[].heading` | `##` 見出しのテキスト。全言語共通の文字列か、`{"ja": "例", "en": "Example"}` のような言語別オブジェクトを指定します。 |
| `sections[].required` | `true` は必須セクションを表します。 |
| `sections[].example` | `true` ならセクションに動作例 `:::example` が必要です。 |
| `sections[].example_per_subsection` | `true` ならセクションの各 `###` に動作例が必要です。各バリエーションや状態に対応する例を用意します。 |
| `sections[].generated` | `true` ならプロジェクトのプログラムがセクションを生成します。[自動生成セクション](#自動生成セクション)を参照してください。 |
| `sections[].hint` | セクションに書く内容。新規ページのひな形にコメントとして入ります。 |

## ページへのテンプレートの割り当て

次の順に、最初に該当するものを使います。

1. ページのフロントマターの `template`。
2. ページのパスに一致する `rules` 内のルールの `template`。

異なるテンプレートを持つルールが同じページに一致すると、`AUTHORING_RULE_CONFLICT` で検証が停止します。一つのルールに `profile` と `template` の両方を指定できます。

```markdown
---
template: component
---

# ボタン
```

コンポーネント固有のクラスがない場合など、意図してセクションを省くには、その ID を `template_omit` に列挙します。

```markdown
---
template_omit: [classes]
---
```

## docara validate page の検査内容

`docara validate page` はページの `##` セクションをテンプレートと比較し、不一致をそれぞれのコードで報告します。コードブロックの見出しは数えず、見出し末尾のアンカー `{#id}` は比較に影響しません。

| コード | 問題 |
| --- | --- |
| `PAGE_TEMPLATE_SECTION_MISSING` | 必須のセクションがありません。 |
| `PAGE_TEMPLATE_SECTION_UNKNOWN` | テンプレートにないセクションがあり、`other_sections` が無効です。 |
| `PAGE_TEMPLATE_SECTION_ORDER` | セクションの順序が違います。 |
| `PAGE_TEMPLATE_EXAMPLE_MISSING` | `example` を指定したセクションに動作例がありません。 |
| `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING` | `example_per_subsection` を指定したセクションの `###` の下に動作例がありません。 |
| `PAGE_TEMPLATE_GENERATED_SECTION_EDITED` | 自動生成セクション内で生成領域の外にテキストがあります。 |
| `PAGE_TEMPLATE_LOCALE_UNDECLARED` | ページの言語の見出しがテンプレートにありません。参考情報として報告し、その言語のページは検査しません。 |

プロファイルの指摘と同様にビルドは続行します。`docara qa report` では、これらを一つの `QUALITY_TEMPLATE_MISMATCH` にまとめ、ページの完全性の点数を下げます。

```bash
php vendor/bin/docara validate page /ja/components/inline/button/ --json
```

## テンプレートからページを作成する

`docara scaffold page --template` は全セクションをテンプレートの順序で含むページを作成します。

```bash
php vendor/bin/docara scaffold page components/inline/badge --template=component --title="バッジ"
```

ひな形には次のものが含まれます。

- フロントマターの `template`、テンプレートのプロファイル、`draft: true`。
- 導入と各セクションの執筆用案内文。
- `hint` から生成した HTML コメント。公開サイトには表示されません。
- 自動生成セクション内の空の生成領域。
- 必要な位置に動作例を追加するよう促す案内。

案内文を置き換え、例を追加して `draft: true` を削除します。残った案内文は `docara qa report` が検出します。テンプレートと[ドキュメントのソース](/ja/authoring/documentation-tracking/)からのひな形生成は併用できません。どちらかを指定してください。

## 自動生成セクション

CSS から作るクラス表やマニフェストから作る API リファレンスなどを、プロジェクトのプログラムで生成できます。このセクションを変更したいときは、生成済みの本文を手で編集せず、元のコードか生成プログラムを修正します。

プログラムは 2 行のマーカーの間にセクションを書き込みます。各マーカーは単独の行に置きます。

```markdown
## クラス

<!-- docara:generated -->
| クラス | CSS |
| --- | --- |
| `sf-button` | `display: inline-flex` |
<!-- /docara:generated -->
```

プログラムがセクション全体を生成する場合は、見出しもマーカーの間に置けます。マーカーはテンプレートのセクションに限らず、どのページでも使えます。生成領域はプログラムが言語ごとに再生成するため、翻訳の鮮度には影響しません。対になっていないマーカーがあると `PAGE_TEMPLATE_GENERATED_REGION_INVALID` で検証が停止します。

## 設定ファイルのエラー

| コード | 原因と対処 |
| --- | --- |
| `AUTHORING_TEMPLATE_UNKNOWN` | ルール、フロントマター、または `--template` が `templates` にないテンプレートを指定しています。**対処：** ID を修正するか、テンプレートを追加してください。 |
| `AUTHORING_TEMPLATE_INVALID` | 同じ ID または見出しを持つセクションが二つあるか、自動生成セクションが動作例を要求しています。**対処：** 別々の ID と見出しを使い、自動生成セクションの例はプログラムで生成してください。 |
| `AUTHORING_RULE_INVALID` | `profile` と `template` がどちらもありません。**対処：** 一方を追加するか、ルールを削除してください。 |
| `AUTHORING_TEMPLATE_OMIT_INVALID` | `template_omit` にページのテンプレートにない ID があります。**対処：** テンプレートのセクション ID を指定してください。 |

## 関連項目

- [ページプロファイル](/ja/authoring/page-profiles/) — ページの種類と `docara.authoring.json`
- [ページのメタデータ](/ja/authoring/markdown/#ページのメタデータ) — `template` と `template_omit`
- [ドキュメントの品質](/ja/authoring/documentation-quality/) — 0～100 点の評価
