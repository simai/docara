---
description: BCP 47 タグを使って複数の言語でサイトを公開し、言語ごとのアドレス、書字方向、翻訳の鮮度、インターフェースのラベルを設定する方法を説明します。
tags: [i18n, l10n, 翻訳, 地域化, 多言語, 言語]
---

# 多言語サイト

Docara では、`ar`、`zh-Hans`、`fr-CA`、`sr-Latn-RS` などの BCP 47 タグで任意の数のロケールを宣言できます。ロケールごとに Markdown のツリー、公開 URL のプレフィックス、書字方向、共通 UI ラベルの明示的なフォールバック順を設定します。宣言したロケールは一つのコマンドですべてビルドできます。

以下の例では、サイトの既定言語は英語で、`/en/` に公開します。本文はロシア語（`/ru/`）で執筆し、英語とアラビア語（`/ar/`）に翻訳します。`/` は常に既定ロケールにリダイレクトします。

## 1. 各言語のコンテンツ構造をそろえる

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

たとえば、英語のトップページ `content/en/index.md` は次のように書けます。

```markdown
# Documentation

Start with the installation guide.
```

ほかの言語にも同じ相対パスでページを作ります。`index.md` や `guide/install.md` が一致すると、`hreflang` と言語切り替えで対応付けられます。Docara は存在しない翻訳を推測しません。

各言語には「検索」「本文へ」「コピー」などの UI ラベルを含む `content/<locale>/lang.json` が必要です。ファイルがないと `MESSAGE_NOT_FOUND` でビルドが停止します。英語とロシア語にはパッケージに同梱されたファイルを使えます。

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

別の言語では、いずれかのファイルを翻訳します。代替言語を指定していれば、すべてのラベルがそろっていなくても構いません。必須ラベルは代替言語から取得し、残りは組み込みの文言を使います（手順 2）。

## 2. ロケールを宣言する

`docara.json` を次の完全な設定に置き換えます。

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "ロシア語",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

`fallbacks` に指定するロケールは、すべて同じレジストリに登録します。アラビア語の `content/ar/lang.json` で不足する必須ラベルは英語の `content/en/lang.json` から取得できます。フォールバックで Markdown 本文が翻訳されることはありません。右から左に書く言語は `"direction": "rtl"` を明示します。

上部メニューも言語別に設定できます。たとえば、アラビア語の `content/ar/section.json` では次の項目を指定します。

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "البدء السريع", "href": "/ar/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

`content/en/section.json` では独立して別の項目構成を指定できます。

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

ロケール間で項目数をそろえる必要はありません。ラベルは自動翻訳されません。

## 3. 翻訳の鮮度を確認する

`translation_tracking` はルーティング、フォールバック、`missing_page_policy` を変更しません。各言語の Markdown と `lang.json` を原文（`source_locale`、この例ではロシア語）と比較してレポートを作成します。ビルドは続行されます。

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

相対パスが同じページは自動で対応付けられます。パスが異なる場合は両方に同じ `translation_key` を指定します。タイトルの類似性は使いません。意図的に除外する場合は、理由とともに `translations.lock.json` に記録します。

翻訳では見出しレベル、`:::` ブロックとそのパラメーター、リンク、表、リスト、コードブロックの構造を保ちます。構造が異なると `structure_mismatch` になります。次の内容は変更できます。

- 見出し、ラベル、段落、リンクの表示テキスト。
- 内部リンクの言語部分とアンカー。`/fr/start/quick-start/#modifier-une-page` と `/en/start/quick-start/#change-a-page` は同一リンクとみなし、`#modifier-une-page` と `#change-a-page` も対応します。
- 同じ外部サイト内のリンク先。たとえば `https://semver.org/lang/ru/` と `https://semver.org/` は同一リンクとして扱われ、読者をその言語のページへ案内できます。
- `:::` ブロック内の読者向けの文言（`label`、`title`、`alt`、`caption`、`text`）、ファイルサイズ（`file_size`）、初期タブ（`default`）、`src` と `href` の言語部分。`/ru/demo/` と `/en/demo/`、また `inputs.json` と `inputs.en.json` はそれぞれ同じアドレスとして扱われます。
- コードブロックの内容。コメントやサンプルの文言を翻訳できます。比較対象はブロックの数と言語だけです。

翻訳の検証後、まず入力のハッシュにひも付いた計画を作り、その計画の識別子を指定して適用します。

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

確認済みの項目はまとめて一つの計画で承認できます。`--key` を複数指定するか、キーのプレフィックスでセクションを指定するか、絞り込んだレポートの結果を使います。

```bash
# 二つのキー
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# guide/ セクション全体
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# translations status --locale=en --status=unverified の結果すべて
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# lang.json の文字列
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

選択した項目のうち `unverified` と `stale` だけが計画の `accepted` に入ります。ほかのステータス（`orphan`、`missing`、`structure_mismatch` など）は変更されず `skipped` に載ります。計画は読み込んだ全ファイルのハッシュにひも付き、同じコマンドに `--apply=<plan-sha256>` を渡して適用します。除外理由（`--exclude-reason`）は引き続きキー単位で指定します。

コマンド間で Markdown、`lang.json`、設定、ロックファイルのいずれかが変わると適用は停止します。`ai_verified` は AI が技術面と内容を検証した翻訳を示し、`human_reviewed` は別途編集者がレビューした後に設定します。ビルダーは AI やネットワークを呼び出さず、ソースも変更しません。

### 自動生成される部分

バージョン表示やコードから作るリファレンスなどは、本文が変わらなくてもリリースごとに更新されます。この変更だけで翻訳が古くなったと判定されないよう、該当範囲をマーカーで囲みます。マーカーはそれぞれ独立した行に置きます。

```markdown
<!-- docara:generated -->
現在のバージョン：2.4.1
<!-- /docara:generated -->
```

マーカー間は翻訳の鮮度判定と構造比較から除かれます。この範囲は各言語用にプロジェクトのスクリプトで生成してください。Docara は生成も翻訳も行わず、公開サイトにマーカーは表示されません。

## publish-current 厳格モード

`report` モードではすべての翻訳を現状のまま公開します。古い翻訳や未検証の翻訳を読者に見せたくない場合は、厳格モードを有効にします。

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

翻訳先ロケールの各ページには次の規則が適用されます。

| 翻訳ステータス | 翻訳先のアドレスに公開する内容 |
|---|---|
| `current`、`excluded` | 翻訳をそのまま公開 |
| `stale`、`unverified`、`structure_mismatch` | 翻訳先言語の通知を添えた原文 |
| `orphan` | 対応する原文がないため公開しない |
| `missing` | 従来どおり `locales.missing_page_policy` に従う |
| `duplicate_key` | 公開するページを特定できないためビルドを停止 |

原文を表示するのは、翻訳先 URL がすでにリンク、ブックマーク、言語切り替えで使われている可能性があり、古い翻訳より原文のほうが正確だからです。翻訳先ページ自体がない場合（`missing`）には、従来どおり `missing_page_policy` を適用します。

原文を表示するページには次の特徴があります。

- 翻訳先ロケールのメニュー、テーマ、UI（例：`lang="en"`）を使い、本文と見出しは原文から取得します。
- `<article>` とページ目次の項目に原文の `lang` を設定し、書字方向が異なるときは `dir` も設定します。スクリーンリーダーは原文の言語で読み上げ、通知と UI は翻訳先言語のままです。
- 冒頭に原文へのリンクを含む通知を表示します（文言は後述）。
- `<meta name="robots" content="noindex">` と原文を指す `canonical` を付けます。どちらのページの `hreflang` にも含めず、サイト内検索と `sitemap.xml` からも除きます。

英語の既定の通知は「This page is being translated; the original is shown ({source}).」です。ロシア語でも同じ意味の通知を表示します。`content/<locale>/lang.json` の `language.fallback_notice` で変更でき、`{source}` は原文へのリンクになります。

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "This page is being translated; showing the Russian original ({source})."
  }
}
```

`lang.json` のうち `stale`、`unverified`、`structure_mismatch` の UI ラベルは原文の文字列に置き換わります。存在しないラベルは従来どおりロケールの規則から取得します。

ビルド時には、公開を保留した項目が表示されます。

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

同じ一覧は `build_<environment>.docara/translation-publication.json` にも保存されます。`report` モードの動作は変わりません。

## 4. 全言語をビルドして検証する

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`/` のリダイレクトと `/ru/`、`/en/`、`/ar/` を確認します。対応付けたページにはアイコン付きの言語切り替えボタン、ロケールメニュー、`hreflang` が必要です。アラビア語のルート HTML 要素には `lang="ar"` と `dir="rtl"` が付きます。検索インデックスは項目ごとのロケールを保持し、言語が違う同名ルートを混同しません。

## 翻訳がない場合

`missing_page_policy: "skip"` で `content/ar/guide/install.md` がなければ、アラビア語版のインストールページは生成されず、言語切り替えにも存在しない URL は出ません。全言語で同じ構成を必須にするには `"error"` を指定します。ビルドは不足するファイルの正確なパスを示して停止します。ロシア語の Markdown を暗黙の代替としてコピーしないでください。翻訳より先にアドレスが必要な場合は、`"redirect"` または `"source"` を選びます（後述）。UI ラベルが `fallbacks` から取得された場合、レポートは取得元のロケールを別に表示し、そのロケール自身の訳は引き続き未翻訳とみなします。

## 原稿言語、言語の状態、リダイレクト

これらの設定は SIMAI 共通のローカライズ標準に従います。ページは一つの言語で執筆し、まず英語に翻訳します。読者が自分の言語のアドレスで別の言語の本文を目にすることはありません。

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale` はページを執筆する言語です。`default_locale` と異なっても構いません。原文に手を加えずに、既定言語を後から英語に切り替えられます。言語に独自の `fallbacks` がない場合、Docara がチェーンを自動で組み立てます。最初が英語、次が原稿言語です。例では、イタリア語のチェーンは `it → en → ru`、英語のチェーンは `en → ru` です。`translation_tracking` を有効にした場合、その `source_locale` は `authoring_locale` と一致する必要があります。
- 言語の `state`：`published`（既定）は全員に公開されます。`in_progress` はプレビュー（`docara preview`）でのみページが生成され、通常のビルドには含まれません。`planned` はまったく生成されません。公開されていない言語は、言語切り替え、`hreflang`、サイトマップに表示されません。既定言語は常に公開されている必要があります。
- `missing_page_policy: "redirect"`：公開済みの言語にページがない場合、そのアドレスはチェーン内でそのページを持つ最初の言語の同じページへ転送されます。例では `/it/guide/install/` は `/en/guide/install/` へ、英語版もなければ `/ru/guide/install/` へ転送されます。どの言語にもページがなければアドレスは作られず、サーバーは 404 ページを返します。
- `missing_page_policy: "source"`：不足するページのアドレスは転送されず、チェーン内でそのページを持つ最初の言語の同じページをその場で表示します（選び方は `"redirect"` と同じです）。メニュー、ヘッダー、UI はアドレスの言語のまま（`<html lang="it">`）で、記事本文には原文の言語が付きます（`<article lang="en">`）。冒頭には原文へのリンクを含むアドレスの言語の通知が表示されます。これは `lang.json` の `language.fallback_notice` 文字列で、[publish-current モード](#publish-current-厳格モード)と同じものです。ページには `<meta name="robots" content="noindex">` と原文への `<link rel="canonical">` が付き、`sitemap.xml`、`hreflang`、サイト内検索から除かれます。記事の相対リンクが機能するよう、原文の言語のファイルと画像はアドレスの言語のプレフィックスの下に公開されます。ビルドの記録 `resolved-page-plans.json` では、このページに `translation_fallback` が付き、ステータス `missing`、原文のロケール、原文ファイルのパスが記録されます。
- まだ公開されていない言語のアドレスは既定言語へ転送されます。例では `/de/guide/install/` は `/ru/guide/install/` へ転送されます。

Docara は静的サイトを生成するため、リダイレクトは `<meta http-equiv="refresh">`、`noindex`、転送先ページへの canonical リンクを持つ小さな HTML ページです。その本文はアドレスの言語で書かれます。この方式はどの静的ホスティングでも動作します。302 応答はサーバー側で設定した場合にのみ使えます。リダイレクトはサイトマップと `hreflang` に含まれず、ビルドはすべてのリダイレクトの一覧をほかのビルドレポートと並べて `locale-routes.json` に書き出します。`locale_routing.root: "redirect"` を指定すると、サイトのルート `/` も同じ方法で既定言語へ転送されます。

## 多言語サイトの仕組み

### データの役割

- `docara.json`、`section.json`、`*.page.json`、コンポーネントカタログには構造、ID、パラメーター、対応関係を記録します。
- Markdown には各ロケールの翻訳対象の本文を記述します。
- `content/<locale>/lang.json` は繰り返し使う UI ラベル専用です。ページ本文やコンポーネントのパラメーターは移しません。
- PHP、JavaScript、テンプレートは意味を表すメッセージ ID を参照し、`ru` や `en` のような個別の値を判定しません。

そのため、新しい言語のためにジェネレーターを分岐させたり、PHP コードをコピーしたりする必要はありません。

### ロケールのレジストリとアドレス

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "ロシア語",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

ロケールのキーは正規の BCP 47 タグです。`public_prefix` はアドレス専用で、タグと異なっても構いません。各ロケールの `content_root` は重複できません。`locales`、`default_locale`、`locale_routing` は `docara.json` でのみ指定します。

`locale_routing.strategy: "prefixed"` では、既定言語を含むすべてのロケールにプレフィックスが付きます。たとえば英語は `/en/`、ロシア語は `/ru/` に公開されます。`root: "redirect"` は `default_locale` を指す静的な `/` ページを作ります。同じアドレスが常に同じ言語を示すよう、ブラウザー言語による自動選択は行いません。`legacy_unprefixed_redirects: true` は旧プレフィックスなし URL ごとのリダイレクトを作り、`build_<environment>.docara/locale-routes.json` に記録します。プロジェクト独自のリダイレクトは [`redirects.json`](/ja/authoring/redirects/) に設定します。

既存プロジェクトをすぐに移行する必要はありません。`strategy: "default_unprefixed"` は既定ロケールのプレフィックスを空にして、以前の Docara と同様にルートに公開します。`minimal` のひな形もこの方式です。両方式は同じ検証を受けますが、一つの構成内で規則を混在させることはできません。

`locales.missing_page_policy: "skip"` は存在するページだけを公開します。`"error"` は各言語で同じアドレスの集合を要求し、不足すると `LOCALE_PAGE_MISSING` と該当パスを示して停止します。`"redirect"` は不足するページのアドレスを代替言語へ転送し、`"source"` は代替言語のページを通知、`noindex`、原文への canonical リンク付きでそのアドレスに表示します（[前述](#原稿言語-言語の状態-リダイレクト)を参照）。それ以外のモードは他言語からページ本文を取得しません。

### UI ラベルとフォールバック

共通のラベルはロケールごとの `content/<locale>/lang.json` にあります。コードのコピーと折り返し、例のレスポンシブ表示、文字サイズとページ幅、設定パネルの「設定」と「設定をリセット」、「読書モード」と「目次を隠す」、ヒーローの背景アニメーションの一時停止と再生（`effects.pause`、`effects.play`）には組み込みのラベルがあります。英語とロシア語が用意され、ロケールタグの主要言語で選ばれます。`ru` と `ru-RU` はロシア語、専用のラベルがない言語は英語になります。

`lang.json` の設定は組み込み値より優先されるため、どのラベルもプロジェクト側で変更できます。ヘッダー、検索、ナビゲーション、設定パネルの基本ラベルは必須です。ロケール自身のファイルがなければビルドは停止します。ファイルの一部を省くことはできます。必須の文字列は明示した `fallbacks` を順に探し、組み込み値があればそれを使用します。言語名から代替言語を推測したり、Markdown ページをフォールバックで置き換えたりすることはありません。全キーは [lang.json の UI ラベル](/ja/reference/lang-json/)にあります。

### ビルド結果

各ロケールは独自の URL ツリー、`lang`、`dir`、ナビゲーション、翻訳済みコンポーネントカタログを持ちます。対応するページには `hreflang` と言語切り替えが付きます。各コンテンツページの canonical は自分自身を指し、`hreflang="x-default"` は安定したルートのリダイレクトを指します。右から左に書く言語は `"direction": "rtl"` を指定すると、ルート HTML 要素に `dir="rtl"` が付きます。言語一覧から書字方向を推測することはありません。

別言語のツリーに対応ページがなければ、言語切り替えには表示されません。相対パスが一致するか `translation_key` が一致する場合だけ結び付きます。

### 翻訳ステータス

`translation_tracking` は独立したレポート機能です。フォールバック、アドレス、`missing_page_policy` を変えず、`current`、`stale`、`missing`、`unverified`、`orphan`、`duplicate_key`、`structure_mismatch`、`excluded` を報告します。既定の `report` は報告のみです。`publish-current` の動作は[厳格モード](#publish-current-厳格モード)を参照してください。

レポートには、翻訳ごとに SIMAI 標準のマークも表示されます。`translation_status` は `machine`（人が読んでいない翻訳）、`reviewed`（読んで `--review=human_reviewed` で承認済み）、`outdated`（承認後に原文が変わった）のいずれかで、`translated_at` は翻訳本文が現在の形で承認された日です。原文のフィンガープリントは `source_sha256` に保存されます。

テキストレポートの冒頭には、言語ごとに 1 行が表示されます。

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

`translations status --check` は CI に適しています。重複キー、原文のないページ、英訳のない UI 文字列があると、コマンドはエラーで終了します。未翻訳、古い翻訳、余分な翻訳はレポートに載りますが、リリースは止めません。

## 新しい言語を追加する

一つのコマンドで言語を追加できます。

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

`--dry-run` は変更内容を表示するだけです。このオプションを外すと次を実行します。

1. `docara.json` の `locales` に登録します。ラベルはその言語自身の名前（`English`、`Deutsch` など）、書字方向はその言語の通常の方向（アラビア語、ヘブライ語、ペルシャ語では `rtl`）、URL のプレフィックスは小文字のタグ（`fr-CA` なら `fr-ca`）です。`--label="Français (Canada)" --direction=ltr` で上書きできます。
2. 既定言語の隣に `content/<code>/` を作り、`lang.json` を配置します。英語とロシア語では同梱のファイル、それ以外では空のファイルを使い、`fallbacks` に原文の言語を指定します。ラベルを翻訳するまでは原文が使われます。
3. そのディレクトリにページがなければ原文のホームページをコピーし、`draft: true` を付けます。ビルドには言語ごとに 1 ページ以上が必要ですが、下書きは公開されないため未翻訳の本文はサイトに出ません。翻訳してから `draft: true` を外します。
4. 未設定なら従来の既定言語を原文として `translation_tracking` を有効にし、`translations.lock.json` を作成します。`translations status --locale=<code>` で未翻訳ページをすぐに確認できます。

他のページはコピーしません。同じ相対パスに翻訳を作成し、存在するまでは `missing_page_policy` に従ってスキップします。言語フォルダーに翻訳済みページがあれば、内容に手を加えず言語だけ登録します。

### 新しい言語を既定にする

`--default` を加えると、その言語が `default_locale` になります。

```bash
php vendor/bin/docara locale add en --default
```

既定言語には公開可能なホームページが必要です。先に少なくとも `content/en/index.md` を翻訳してください。なければ `LOCALE_DEFAULT_HOME_MISSING` で停止します。続いて次の処理を行います。

- 全言語のアドレスをプレフィックス付き（`strategy: "prefixed"`、`root: "redirect"`）に変更します。`/` は `/en/` を指し、旧既定言語は `/ru/` など自身のプレフィックスで公開します。
- プレフィックスなしで公開していた旧既定言語の各ページに `guide/install` → `ru/guide/install` のようなリダイレクトを `redirects.json` に記録します。古いリンクやブックマークからは引き続き同じ言語の同じページを開けます。`legacy_unprefixed_redirects` が生成していたリダイレクトはファイルに保存し、フラグを無効にします。有効なままだと既定言語の変更後に別言語へ移動してしまうためです。
- 旧既定言語のプレフィックスなし URL を指す既存のリダイレクトも新しいアドレスに書き換え、リダイレクトの連鎖を残しません。
- 原文の言語は従来の言語のままです。執筆する言語は変わらず、読者が最初に見る言語だけが変わります。

すでにプレフィックスを使い、`legacy_unprefixed_redirects` を無効にしているサイトでは、ページのアドレスも `redirects.json` も変わりません。

言語コードが 2～3 文字の言語サブタグを持つ BCP 47 タグでない場合、`locales` に登録済みの場合、`docara.json` が検証に失敗した場合、またはポータル向けビルドの場合、コマンドは何も書き込みません。全ファイルをまとめて書き込み、失敗時は書き込み済みのファイルも元に戻します。コードは[サイト設定のエラー](/ja/reference/errors/site/)を参照してください。

手動で追加する場合は次の順に進めます。

1. `locales` にロケールを追加します。
2. その `content_root` と、同じ相対パスを持つ Markdown ツリーを作ります。
3. 共通 UI ラベルを記述した `content/<locale>/lang.json` を作ります。
4. ファイルが不完全なら `fallbacks` を明示します。
5. `build` と `verify-static` を実行します。

## 関連項目

- [lang.json の UI ラベル](/ja/reference/lang-json/) — 全キー一覧
- [リダイレクト](/ja/authoring/redirects/)
- [メニューとセクション](/ja/authoring/navigation/) — ロケールごとの上部メニュー
