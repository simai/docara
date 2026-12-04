---
description: "docara qa report の診断コード。ドキュメントの網羅性、鮮度、見つけやすさ、読みやすさ、アクセシビリティ、リンクに関する指摘の原因と対処方法を説明します。"
tags: [quality, score, errors]
---

# ドキュメント品質の診断

これらは [`docara qa report`](/ja/authoring/documentation-quality/) の診断コードです。`quality-report.json` の各ページの結果と「Fix first」一覧で確認できます。指摘があってもビルドは続行します。warning は読者が問題に直面しやすい箇所、advice は確認したほうがよい箇所です。不合格の項目ごとに、該当ページの評価グループから warning は25点、advice は10点を差し引きます。

## 網羅性

| コード | 重要度 | 原因と対処方法 |
| --- | --- | --- |
| `QUALITY_PROFILE_PART_MISSING` | warning | プロファイルで要求される要素（番号付きの手順など）がありません。プロファイルが推定された場合、重要度は advice です。 **対処方法:** 要素を追加するか、適切なプロファイルを指定してください。`docara validate page <パス>` で詳細を確認できます。 |
| `QUALITY_TEMPLATE_MISMATCH` | warning | ページが `docara.authoring.json` のテンプレートと一致しません。必須セクションの不足、余分なセクション、順序のずれ、実行例の欠落、生成セクションの手動編集などが該当します。 **対処方法:** セクションをテンプレートに合わせ、意図的な省略は `template_omit` に指定し、生成部分は生成プログラムを再実行してください。`docara validate page <パス>` と[ページテンプレート](/ja/authoring/page-templates/)で詳細を確認できます。 |
| `QUALITY_DESCRIPTION_MISSING` | warning | フロントマターにも `<page>.page.json` にも `description` がありません。先頭の段落から自動取得した説明は対象外です。 **対処方法:** 読者がページで何を得られるかを1文で記述してください。 |
| `QUALITY_DESCRIPTION_LENGTH` | advice | 説明が40文字未満または160文字を超えています。 **対処方法:** 指定範囲内の1文にまとめてください。 |
| `QUALITY_PAGE_STUB` | warning | コードブロックを除く本文が80語未満です。 **対処方法:** 加筆するか、関連ページと統合するか、`draft: true` にしてください。 |
| `QUALITY_PLACEHOLDER_LEFT` | warning | `docara scaffold page` のひな形の案内文が残っています。コードブロック内のテキストは対象外です。 **対処方法:** 案内文を実際の説明に書き換えてください。 |
| `QUALITY_DRAFT_LINKED` | warning | `draft: true` の未公開ページへのリンクがあります。 **対処方法:** 下書きを公開するか、リンクを削除してください。 |

## 鮮度

| コード | 重要度 | 原因と対処方法 |
| --- | --- | --- |
| `QUALITY_SOURCE_CHANGED` | warning | 前回の確認後に、このページが追跡する情報源が変わりました。[ドキュメントの追跡](/ja/authoring/documentation-tracking/)が有効な場合のみ検査します。 **対処方法:** 内容を更新し、`docara documentation plan` と `apply` で照合結果を承認してください。 |

## 見つけやすさ

| コード | 重要度 | 原因と対処方法 |
| --- | --- | --- |
| `QUALITY_NOT_IN_NAVIGATION` | advice | サイトのどのメニューからもページに移動できません。 **対処方法:** メニューに表示するか、セクションのページからリンクしてください。 |
| `QUALITY_NOT_IN_SEARCH` | advice | 検索が有効ですが、ページがインデックスにありません。 **対処方法:** `search.indexed: false` を削除してください。管理用ページなら `quality.exclude` で評価対象から外せます。 |
| `QUALITY_ORPHAN_PAGE` | warning | 他ページの本文からこのページへのリンクがありません。メニューからのリンクは数えません。各言語のホームは検査対象外です。 **対処方法:** 読者が先に開くページからリンクしてください。 |
| `QUALITY_NO_RELATED_LINKS` | advice | 本文にほかのサイト内ページへのリンクも「関連項目」セクションもありません。 **対処方法:** 本文にリンクを入れるか、「関連項目」を設けてください。 |
| `QUALITY_TOPIC_UNCLEAR` | advice | ページにタグがなく、説明にも先頭の段落にも、見出しに含まれる4文字以上の単語が活用形も含めて見つかりません。 **対処方法:** `tags` を追加するか、説明に見出しの主題を明記してください。 |

## 読みやすさ

| コード | 重要度 | 原因と対処方法 |
| --- | --- | --- |
| `QUALITY_SENTENCES_LONG` | advice | 文の平均が20語を超えています。文中のコードは1語とし、表や、アイコン名などのコード識別子を列挙する段落は除外します。 **対処方法:** 長い文を分け、1文につき1つの内容を伝えてください。 |
| `QUALITY_SENTENCE_TOO_LONG` | advice | 40語を超える文があります。平均語数と同様に、表とコード名の列挙は除外します。 **対処方法:** 2～3文に分けてください。 |
| `QUALITY_PAGE_TOO_LONG` | advice | コードブロックを除いて2500語を超えています。 **対処方法:** タスクまたはトピックごとにページを分けてください。 |
| `QUALITY_NO_SUBHEADINGS` | advice | 600語を超えるのに `##` セクションがありません。 **対処方法:** 読者が見渡せるようにセクションを設けてください。 |
| `QUALITY_HEADING_TOO_DEEP` | advice | レベル5または6の見出しがあります。 **対処方法:** 4階層以内に収めるか、ページを分けてください。 |
| `QUALITY_LATIN_HEAVY` | advice | ラテン文字以外を使う言語で、コード外の単語の25%を超えてラテン文字が使われています。 **対処方法:** 用語を翻訳または説明し、ファイル名、フィールド名、コマンド名はコードとして記述してください。 |
| `QUALITY_TERM_NOT_IN_GLOSSARY` | advice | 少なくとも2回登場する英語の用語が3つ以上あり、サイトの用語集に掲載されていません。source、output、title などの一般語は除外されます。この検査には用語集が必要です。 **対処方法:** 用語集に説明を追加するか、分かりやすい表現に置き換えてください。 |

## アクセシビリティ

| コード | 重要度 | 原因と対処方法 |
| --- | --- | --- |
| `QUALITY_IMAGE_ALT_MISSING` | warning | 画像に代替テキストがありません。 **対処方法:** `![ビルド手順](scheme.png)` のように内容を説明してください。 |
| `QUALITY_LINK_TEXT_GENERIC` | warning | リンクのテキストが空か、「こちら」「詳細」「click here」などで宛先が分かりません。 **対処方法:** `[サイトを公開](/ja/build/publish/)` のように宛先を明示してください。 |
| `QUALITY_HEADING_ORDER` | warning | ページの先頭が1つの `#` 見出しではないか、同じレベルの見出しが複数あります。 **対処方法:** 先頭に `#` 見出しを1つだけ置いてください。 |
| `QUALITY_HEADING_LEVEL_SKIPPED` | warning | `##` の次が `####` など、見出しのレベルが飛んでいます。 **対処方法:** 一度に1階層ずつ下げてください。 |
| `QUALITY_TABLE_HEADER_MISSING` | warning | 表に見出し行がありません。 **対処方法:** 先頭行に列名を入れてください。 |
| `QUALITY_LANG_MISSING` | warning | ビルド後のページに `lang` 属性がないか、ページの言語と異なります。 **対処方法:** `docara.json` の言語設定を確認してください。ビルドはその設定を基に `lang` を書き出します。 |

## リンク

| コード | 重要度 | 原因と対処方法 |
| --- | --- | --- |
| `QUALITY_LINK_BROKEN` | warning | 本文のリンクがビルド結果に存在しないページやファイル、またはサイト外を指しています。 **対処方法:** URL を修正するか、ページを復元してください。 |
| `QUALITY_ANCHOR_MISSING` | warning | リンク先のページにアンカー `#…` がありません。 **対処方法:** 既存の見出しを指定してください。見出しを改名するとアンカーも変わります。 |

## コマンド自体のエラー

| コード | 原因と対処方法 |
| --- | --- |
| `QUALITY_BUILD_MISSING` | 検証用のフルビルドがなく、`build_<env>/_docara/` に `page-metadata.json` がありません。 **対処方法:** `--page` なしで `docara build <env>` を実行し、同じ `--env` でレポートを生成してください。 |
| `QUALITY_ENVIRONMENT_INVALID` | `--env` の環境名に不正な文字が含まれています。 **対処方法:** `docara build` と同じく、英数字、`_`、`-` を使用してください。 |
| `QUALITY_MIN_SCORE_INVALID` | `--min-score` が0から100までの整数ではありません。 **対処方法:** `--min-score=80` などの整数を指定してください。 |
| `QUALITY_TOP_INVALID` | `--top` が整数ではありません。 **対処方法:** `--top=15` のように整数を指定してください。 |
| `QUALITY_OUTPUT_UNSAFE` | `build_<env>.docara` またはレポートのパスがシンボリックリンク、必要なディレクトリが存在しない、または書き込みに失敗しました。 **対処方法:** リンクを削除して再ビルドしてください。 |
| `QUALITY_SCORE_BELOW_MINIMUM` | 厳密モードで得点が `--min-score` または `quality.min_score` を下回りました。終了コードは1です。 **対処方法:** 「Fix first」の項目を修正するか、しきい値を下げてください。 |

## 関連項目

- [ドキュメントの品質](/ja/authoring/documentation-quality/)：得点の計算方法
- [ページプロファイル](/ja/authoring/page-profiles/)
- [エラーコード](/ja/reference/errors/)
