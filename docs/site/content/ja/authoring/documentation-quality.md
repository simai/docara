---
description: "ドキュメントを 0～100 点で評価する docara qa report の検査項目、採点方法、CI の厳格モードと内容レビューを説明します。"
tags: [品質, 評価, 検証, 報告, ci, ai]
profile: reference
---

# ドキュメントの品質

`docara qa report` はビルド済みのサイトを検査し、ドキュメントを 0～100 点で評価します。手直しが必要なページと優先すべき修正がわかります。`docara qa review-packet` は、自動では判断できない内容の正確さ、わかりやすさ、読者の目的を達成できるかといった点を質問にまとめます。回答するのは人または AI アシスタントです。

両コマンドはオフラインで動作し、ページを書き換えません。Docara 自体は AI を呼び出しません。同じサイトには常に同じ点数が付きます。

## 実行方法

サイトをビルドしてから、そのビルドに対してレポートを実行します。

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
php vendor/bin/docara qa report --env=production --html --top=15
```

| オプション | 用途 |
| --- | --- |
| `--env` | 検査するビルド（`build_<env>/`）。既定値は `docara build` と同じ `local` です。 |
| `--top` | 優先修正リストに表示する件数。既定値は 10 です。 |
| `--html` | レポートを HTML ページとしても保存します。 |
| `--min-score` | 厳格モードの基準点。これを下回るとエラーで終了します。 |
| `--json` | 結果を JSON で出力します。 |

レポートはビルドの隣の `build_production.docara/quality-report.json` に保存されます。`--html` を指定すると `build_production.docara/quality-report.html` も生成されます。これらはサイトに公開されません。

出力例：

```text
Documentation quality: 93/100 — 102 page(s) scored, 48 need attention, 15 skipped.

  completeness   83
  freshness      n/a (documentation tracking off)
  findability    93
  readability    95
  accessibility  100
  links          100

Fix first:
  1. +0.07  /ja/components/images-and-files/figure/  QUALITY_DESCRIPTION_MISSING
       No description in front matter or in the page file. Add description: one sentence about what the reader gets from the page.

Biggest gains by check (fixed on every page):
  +2.86  QUALITY_DESCRIPTION_MISSING on 42 page(s)

Report (json): build_production.docara/quality-report.json
```

プロジェクトに `docara.authoring.json` があれば、`docara build` はビルド後に評価結果を 1 行表示します。

```text
Documentation quality: 93/100, 48 page(s) need attention (docara qa report --env=production).
```

ファイルがなければ出力は変わりません。点数だけを理由にビルドが停止することはありません。

## 検査項目

検査は六つのグループに分かれます。各項目には固定のコード、重要度、修正のヒントがあります。`warning` は読者が困る可能性が高い問題、`advice` はページを見直すきっかけとなる指摘です。

| グループ | 検査内容 |
| --- | --- |
| 完全性（completeness） | ページプロファイルが要求する要素があること。`description` が 40～160 文字で、本文が 80 語以上であること。`scaffold page` のひな形に含まれる執筆用の指示や、下書きへのリンクが残っていないこと。 |
| 鮮度（freshness） | 前回の確認以降に追跡対象のソースが変わっていないこと。[ドキュメントの追跡](/ja/authoring/documentation-tracking/)を有効にした場合に検査します。 |
| 見つけやすさ（findability） | メニューと検索結果に表示され、他のページからリンクされていること。他のページへのリンクまたは「関連項目」があること。タグがあるか、タイトルの語が概要または最初の段落に現れること。 |
| 読みやすさ（readability） | 一文が平均 20 語以下で、40 語を超える文がないこと。本文が 2,500 語以下で、600 語を超える場合は `##` に分かれていること。レベル 5 と 6 の見出しがないこと。非ラテン文字の言語ではラテン文字の語が 25% 以下で、英語の用語がサイトの用語集で説明されていること。 |
| アクセシビリティ（accessibility） | 画像に代替テキスト（`alt`）があり、リンクは「こちら」などでなく行き先を示すこと。ページの冒頭に `#` が一つだけあり、見出しレベルが連続していること。表に見出し行があり、ページの言語が指定されていること。 |
| リンク（links） | リンク先のページやファイルがビルドに存在し、指定されたアンカー `#…` が移動先のページにあること。 |

コードごとの原因と修正方法は[ドキュメント品質のエラー](/ja/reference/errors/quality/)を参照してください。

語数にはコードブロック、動作例、ボタンを含めません。ラテン文字の比率を調べるのはロシア語、ウクライナ語、中国語など、他の文字体系を使う言語だけです。Docara が用語集として認識する名前は `glossary` と、「用語集」「辞書」を意味するロシア語の 2 語です。後者の正確な綴りは JSON のエスケープ表記でそれぞれ `"\u0433\u043b\u043e\u0441\u0441\u0430\u0440\u0438\u0439"`、`"\u0441\u043b\u043e\u0432\u0430\u0440\u044c"` です。実際のファイル名にはデコードした文字を使います。3 つの名前はいずれも `<名前>.md` と `<名前>/index.md` の両方に対応します。それ以外のページは `quality.glossary` で指定します。小文字のラテン文字で始まり、本文に 2 回以上現れる語が用語の候補です。Docara のような固有名、JSON のような略語、source、output、title などの一般的な英単語は除きます。単数形と複数形は同じ用語として扱うため、asset の項目があれば assets も説明済みです。

タイトルに含まれる 4 文字以上の単語が、説明または最初の段落に活用形を含めて一つでも現れれば、主題が明示されているとみなします。たとえば英語の見出し「Update errors」と本文の「error codes」は、単数形と複数形の違いがあっても同じ語を含むと判定されます。ハイフンでつないだ語は分割して比較します。「API」のように 4 文字以上の単語を含まないタイトルには、この検査を適用しません。

`noindex` のページはサイト側で検索対象から外しているため採点しません。

## 評価点の計算

どのサイトにも同じ計算方法を使います。

1. ページの各グループは 100 点から始まります。違反した項目ごとに `warning` は 25 点、`advice` は 10 点を引きます。同じ項目に複数回違反しても減点は 1 回で、最低点は 0 点です。
2. ページの点数は加重平均です。重みは完全性 25、鮮度 10、見つけやすさ 20、読みやすさ 15、アクセシビリティ 15、リンク 15 です。追跡を無効にした場合の鮮度など、適用されないグループは除き、残りの重みの比率は維持します。
3. サイト全体のグループ別評価と総合評価には、各ページの点数の単純平均を使います。

たとえば説明がなく（completeness、warning）、主題も不明瞭（findability、advice）なページは、完全性が 75 点、見つけやすさが 90 点、他のグループが 100 点です。追跡が無効なら重みの合計は 90 なので、ページの点数は (25 × 75 + 20 × 90 + 15 × 100 × 3) / 90 ≈ 91 です。

`warning` が一つでもあれば、要確認のページになります。

## 修正の優先順位

レポートは、個々の問題を単独で直した場合にサイト全体の点数がどれだけ上がるかを計算します。「Fix first」はその効果の大きい順です。同点なら `warning` を優先し、次に他のページからのリンクが多いページを優先します。

続く「Biggest gains by check」には、同じ検査項目の問題を全ページで解消した場合の改善幅が表示されます。サイト全体を見直すときの出発点になります。

## CI の厳格モード

既定ではレポートは助言を表示するだけです。CI の検査を失敗させるには基準点を指定します。

```bash
php vendor/bin/docara qa report --env=production --min-score=80
```

または `docara.authoring.json` に一度設定します。

```json
{
  "schema": "docara.authoring.v1",
  "quality": {
    "min_score": 80,
    "glossary": "/ja/reference/glossary/",
    "exclude": ["examples/**"]
  }
}
```

| フィールド | 設定内容 |
| --- | --- |
| `quality.min_score` | 0～100 の基準点。下回ると `qa report` は `QUALITY_SCORE_BELOW_MINIMUM` を表示し終了コード 1 を返します。`--min-score` がこの設定より優先されます。 |
| `quality.glossary` | 上記の標準名に当てはまらない用語集を使う場合に指定するページのアドレス。 |
| `quality.exclude` | 内部用の例など、評価から外すページ。`rules` と同様に、言語ディレクトリからのパスを指定します。`*` は名前の一部、`**` は任意のディレクトリに一致します。 |

## 内容のレビュー

本文が事実に合っているかはプログラムでは判断できません。そこで `docara qa review-packet` は人または AI アシスタント向けの質問集を作ります。

```bash
php vendor/bin/docara qa review-packet /ja/start/quick-start/ --env=production
php vendor/bin/docara qa review-packet --env=production
```

アドレスを渡すと 1 ページ、指定しなければサイト全体が対象です。`build_production.docara/review-packets/` に機械処理用の JSON と閲覧用の Markdown を保存します。内容は次のとおりです。

- 各ページに対する四つの質問。ソースと一致しているか、読者に伝わるか、目的を達成できるか、例は動作するか。
- プロファイル固有の質問。たとえば手順書なら「最初の手順の前に前提条件をすべて示したか」。
- 本文、プロファイル、`audiences` に指定した読者、追跡対象のソース。
- 最新の `qa report` で検出された問題。
- 回答の形式。質問、判定（`pass`、`fail`、`unsure`）、該当箇所の引用、修正内容。

`docara init` が作る `AGENTS.md` には、変更したページごとに AI アシスタントが `qa report` と `qa review-packet` を実行するよう記載されています。MCP では `docara_qa_report` と `docara_qa_review_packet` で同じ操作ができます。

## レポートの対象外

- 外部リンク。検査はオフラインで実行します。
- 事実と例の正しさ。内容レビューの質問で確認します。
- デザインとレイアウト。ブラウザーを使う `docara qa smart`、`region`、`layout` で検証します（[CLI コマンド](/ja/reference/cli/#qa)を参照）。

## 関連項目

- [ページプロファイル](/ja/authoring/page-profiles/) — ページの種類ごとに必要な要素
- [ドキュメントの鮮度](/ja/authoring/documentation-tracking/) — 鮮度グループの判定元
- [ドキュメント品質のエラー](/ja/reference/errors/quality/) — すべての検査コード
- [CLI コマンド](/ja/reference/cli/#qa) — `qa report` と `qa review-packet` のオプション
- [ビルドの検証](/ja/build/verify/)
