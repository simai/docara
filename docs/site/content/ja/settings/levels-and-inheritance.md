---
description: サイト、セクション、ページの設定が組み合わされる順序、継承とリセットの仕組み、値の出所を確認する方法を解説します。
tags: [設定, 構成, 継承, reset, docara-json, section-json, page-json]
---

# サイト、セクション、ページ

Docara は 3 階層の JSON ファイルから設定を読み取ります。

| 階層 | ファイル | 領域 |
| --- | --- | --- |
| サイト | `docara.json` | すべてのページ |
| セクション | `section.json` | ディレクトリと配下の全ページ |
| ページ | `<page>.page.json` | 個別の Markdown ページ |

各ファイルには `schema` フィールドが必要です。`version` は任意で、指定する場合は `1` です。これはファイル形式のバージョンで、ドキュメントのバージョンとは別です。未定義のフィールド、不正な型、空の外観設定、安全でないパスはビルドエラーになります。各フィールドは [docara.json](/ja/reference/docara-json/) と [section.json と page.json](/ja/reference/section-and-page/) を参照してください。

## 各階層で指定できる設定

| フィールド | サイト | セクション | ページ |
| --- | :---: | :---: | :---: |
| `preset`, `title`, `locale` | ✓ | ✓ | ✓ |
| `branding`, `layout`, `settings`, `examples`, `code` | ✓ | ✓ | ✓ |
| `navigation`, `header_navigation`, `search`, `reading` | ✓ | ✓ | ✓ |
| `reader_preferences` | ✓ | — | — |
| `framework_lock`, `content_root`, `base_url`, `site_url`, `default_locale`, `locales`, `locale_routing`, `translation_tracking`, `documentation_tracking` | ✓ | — | — |
| `documentation_version`, `redirects_file`, `page_transforms`, `not_found`, `discovery`, `portal`, `theme`, `effects`, `smart` | ✓ | — | — |
| `description`, `slug` | — | — | ✓ |

`section.json` は隣の概要ページとディレクトリ配下のページすべてに適用されます。
Framework のロックファイル、コンテンツルート、ベース URL、言語レジストリ、ドキュメントのバージョン、リダイレクト、プロジェクトの名前空間は指定できません。独自の設定が不要な場合はファイルを作成しなくて構いません。

個別ページの設定ファイルも任意です。`install.md` は
`install.page.json` がなくても、サイトと親セクションの設定を継承してビルドできます。本文は
`<route>.md` に記述し、`title`、`description`、`tags`、`draft`、
`translation_key` は
[Markdown のメタデータ](/ja/authoring/markdown/#ページのメタデータ)に記述すると便利です。個別の設定ファイルは `slug`、ページの種類、メニュー、レイアウトなどに使います。ページ名を変えた場合は全体をビルドし、旧 URL からの[リダイレクト](/ja/authoring/redirects/)を設定します。

## 組み込み値とプロジェクトテンプレート

Docara はまず次の組み込み値を使います。

| フィールド | 組み込み値 |
| --- | --- |
| `content_root` | `"content"` |
| `layout.key` | `"docara.docs"` |
| `layout.container.max` | `7` |
| `layout.content.gap` | `0` |
| `layout.scrollbar.preset` | `"overlay"` |
| `layout.regions.header.enabled` | `true` |
| `layout.regions.sidebar.enabled` | `true` |
| `layout.regions.main.enabled` | `true` |
| `layout.regions.outline.enabled` | `true` |
| `layout.regions.footer.enabled` | `false` |
| `search.enabled` | `false` |
| `search.indexed` | `true` |
| `reading.breadcrumbs` | `true` |
| `reading.toc` | `true` |
| `reading.mobile_toc` | `"auto"` |
| `reading.toc_depth` | `3` |
| `reading.previous_next` | `true` |
| `examples.fullscreen` | `true` |
| `examples.wrap` | `true` |
| `code.wrap` | `true` |

次に `init` テンプレートが `docara.json` に値を設定します。`docs` プリセット、言語、ルートの `base_url`、ブランド、`7` コンテナ、システムテーマ、ドキュメントバージョン、リダイレクトファイル、検索の有効化、テーマ選択を含む読者パネルです。これらはプロジェクトファイルに明示された設定で、変更できます。

## docara.json の例

```json
{
  "schema": "docara.site.v1",
  "title": "サンプルプロジェクト",
  "preset": "docs",
  "content_root": "content/ja",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "ja",
  "locales": {
    "missing_page_policy": "skip",
    "ja": {
      "label": "日本語",
      "direction": "ltr",
      "content_root": "content/ja",
      "public_prefix": "ja",
      "fallbacks": []
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "documentation_version": "current",
  "redirects_file": "redirects.json",
  "base_url": "/",
  "branding": {
    "title": "サンプルプロジェクト",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  },
  "layout": {
    "key": "docara.docs",
    "container": { "max": 7 },
    "content": { "gap": 0 },
    "scrollbar": { "preset": "overlay" }
  },
  "settings": {
    "theme": "system",
    "modal_blur": "none",
    "ui_radius": "default"
  },
  "examples": {
    "fullscreen": true,
    "wrap": true
  },
  "code": {
    "wrap": true
  },
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.font_size", "appearance.content_width"]
      }
    ]
  },
  "search": { "enabled": true, "indexed": true },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "mobile_toc": "auto",
    "toc_depth": 3,
    "previous_next": true
  }
}
```

セクションの例（`content/ja/guides/section.json`）：

```json
{
  "schema": "docara.section.v1",
  "title": "ガイド",
  "branding": { "label": "ユーザーガイド" },
  "layout": { "container": { "max": 6 } },
  "search": { "indexed": true },
  "reading": { "toc_depth": 4 }
}
```

ページの例（`content/ja/guides/install.page.json`）：

```json
{
  "schema": "docara.page.v1",
  "title": "インストール",
  "description": "プロジェクトのインストール手順。",
  "slug": "guides/install",
  "navigation": { "order": 20 },
  "reading": { "previous_next": false }
}
```

## 設定を継承する順序

`content/guides/install.md` の場合、各階層を次の順序で適用します。

:::steps
1. Docara の組み込み値。
2. `docara.json`.
3. 任意のルート `section.json`。
4. `content/section.json`.
5. `content/guides/section.json`.
6. `content/guides/install.page.json`.
7. 本文を記述する Markdown。

:::

下位の階層は明示した値だけを上書きし、上書きできるのはその階層で許されているフィールドのみです。オブジェクトを統合しても、未定義のキーは許可されません。

| 入力 | 結果 |
| --- | --- |
| フィールドを省略 | 継承した値を維持 |
| キーの一部を含むオブジェクト | オブジェクトを再帰的に統合 |
| 配列 | 以前の配列全体を置換 |
| スカラー | 以前の値を置換 |
| 外観設定内の `{}` または `[]` | スキーマエラー |
| `{"$reset": true}` | 空のオブジェクトにリセット |
| 他のキーを伴うリセット | その部分を空にして新しい値を設定 |

上位階層の値に戻すには、ページに近い階層のフィールドを削除します。最終オブジェクト全体を下位にコピーすると、設定元が分かりにくくなり、将来の既定値の変更も反映されません。

例外は `layout` のうち構造を決める部分です。検証可能なページ構造を保つため、リセット後には登録済みの `layout.key` と完全な `layout.regions` マップが復元されます。`layout.container` は新しい値を同時に指定しない限り組み込み値 `{"max": 7}` に戻り、著者が指定したレイアウト値は削除されます。

同じ継承順序が `examples.fullscreen`、`examples.wrap`、
`code.wrap` にも適用されます。`fullscreen` は独立したサンプルのレスポンシブ表示確認を
有効にします。この名前は互換性のために維持しています。
特定の `:::example` に指定する `fullscreen` と `wrap` は、設定の確定後に適用され、
そのブロックだけを制御します。

## 継承とリセットの例

### 一部だけを上書きする

ルートのブランドには title、label、logo を設定できます。セクションで label だけを変更する例：

```json
{
  "schema": "docara.section.v1",
  "branding": { "label": "API" }
}
```

title と logo は引き続き継承されます。

### リセットして新しい値を設定する

継承したブランドファイルを削除し、文字による名前だけを残す例：

```json
{
  "schema": "docara.page.v1",
  "branding": {
    "$reset": true,
    "title": "印刷用"
  }
}
```

このページには、継承した `logo`、`logo_dark`、`favicon`、`label` が残りません。

### 値を指定せずにリセットする

```json
{
  "schema": "docara.page.v1",
  "navigation": { "$reset": true }
}
```

最終プランでは `navigation` が空の JSON オブジェクトになり、この設定の出所はページファイルになります。上位階層の値は消えます。具体的な値がなければ、ページは非表示にならず、順序も明示されないという安全な動作になります。設定ファイルでこの枝自体を省略すると、上位階層の値を継承する点が異なります。

### 検索

セクション単位でページをインデックスから除外します。

```json
{
  "schema": "docara.section.v1",
  "search": { "indexed": false }
}
```

あるページだけリセットし、すべての値を指定し直します。

```json
{
  "schema": "docara.page.v1",
  "search": {
    "$reset": true,
    "enabled": true,
    "indexed": true
  }
}
```

リセットせずに `{"indexed": true}` だけを指定すると、`enabled` は継承されます。

### 読書時のナビゲーション

```json
{
  "schema": "docara.page.v1",
  "reading": {
    "$reset": true,
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 2,
    "previous_next": false
  }
}
```

リセットの対象は `reading` だけです。branding、layout、search、navigation は個別に継承されます。

### レイアウト領域

セクションの全ページで右側の目次を非表示にします。

```json
{
  "schema": "docara.section.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": false }
    }
  }
}
```

個別ページで目次を再表示できます。

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "outline": { "enabled": true }
    }
  }
}
```

継承した `sections` リストは維持されます。`sections` を明示した場合は、新しい配列が以前の構成全体を置き換えます。詳しくは[レイアウト領域](/ja/settings/layout-and-regions/)を参照してください。

[サイト、セクション、ページの設定を組み合わせる例](/ja/examples/composition-inheritance/)では、ブランドを継承し、サイドバーを置き換えます。セクションで無効にした右カラムをページでリセットし、1 ページだけフッターを有効にしています。

## 値の出所を調べる

ビルド後、出力に隣接する検証記録を開きます。

```text
build_<environment>.docara/resolved-page-plans.json
```

`output` または `url` でページを検索し、次を確認します。

1. `resolved_page_plan.configuration` で最終値を確認します。
2. フィールドの JSON Pointer（例：`/layout/container/max`）を控えます。
3. `provenance` で同じポインターを探します。
4. `trace` に記載された入力とその SHA-256 を確認します。

`@defaults` は組み込み値を示します。`docara.json`、`section.json`、または
ページファイルは、値を設定したファイルを示します。リセット後にポインターがなければ、その値は削除済みです。リセットした枝自体のポインターは残り、どのファイルでリセットしたかを示します。記録のフィールドは [JSON スキーマ](/ja/reference/schemas/#ビルド後のページ計画)を参照してください。

単一ページの設定は次のコマンドでも確認できます。

```bash
docara inspect page /ja/components/blocks/alert/ --json
docara build production --page=/ja/components/blocks/alert/
```

## 全体ビルドが必要になる変更

言語、アドレス、メニュー、共通の文言 `lang.json`、スキーマ、
`section.json` を変更した場合は、全体をビルドします。メニュー、検索、前後のページへのリンク、複数の
子ページが同時に変わるためです。個別ページの本文や設定だけの変更なら、全体ビルドの検証記録を使って単一ページを再ビルドできます（`build --page`）。

## 関連項目

- [docara.json](/ja/reference/docara-json/) — サイト設定の全フィールド
- [section.json と page.json](/ja/reference/section-and-page/) — セクションとページのフィールド
- [ブランドとテーマ](/ja/settings/branding-and-theme/)
