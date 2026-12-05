---
description: "ページと動作例をプロジェクトの公開契約と照合し、ドキュメントの鮮度を確認する方法を説明します。この機能は任意です。"
title: "ドキュメントの鮮度"
profile: reference
---

# ドキュメントの鮮度

Docara は、どのリファレンスページと動作例が現在の公開 API に対応しているかを表示できます。`documentation_tracking` を設定しなければ、サイトは従来どおり動作します。

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## ソース

組み込みプロバイダー `simai_framework` は、固定された Framework ランタイムがハッシュで指定する契約から、Core、ユーティリティ、通常のコンポーネントと Smart Components を取得します。古いランタイムにその参照がない場合は互換 `rule.json` アダプターを使い、精度が限定される旨を警告します。別のプロジェクトには `provider: "contract_json"` とスキーマ `docara.documentation_source.v1` のファイルを使います。契約に含めるのは安定したキーと公開動作だけなので、内部ソースの書式が変わってもフィンガープリントは変わりません。

## ページが説明するファイル

`page_sources` プロバイダーは任意の言語のコードに使えます。ページは自分が説明するファイルを列挙し、Docara はページの承認時にその内容の SHA-256 を記録します。これらのファイルのいずれかが変わると、ページのステータスは `changed` になり、レポートには変わったファイルが表示されます。

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Settings
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots` はコードのフォルダーに付ける名前です。サイトのフォルダーからの相対パス（`../ui-source`）または絶対パスで指定します。`root:path` 形式のパスはそのフォルダーを起点とし、ルート名のないパスはサイトのフォルダーを起点とします。
- `routes` は言語プレフィックスを除いたセクションです。そこに含まれる原文の言語のページに `sources` がなければ、ステータスは `unbound` になります。`routes` がなければ、原文の言語のすべてのページを監視します。
- `sources` を宣言するのは `source_locale` のページだけです。翻訳は[翻訳の追跡](/ja/authoring/multilingual-site/)を通じて原文に従います。
- `*` と `?` はパスの最後の部分でのみ使えます（`src/view/*.scss`）。どのファイルにも一致しないパターンや存在しないファイルは、ステータス `missing` になります。
- パスは相対パスのみです。絶対パス、`..`、`\`、ルートの外を指すシンボリックリンクがあると、チェックはエラーで停止します。
- ファイルのバイト列はそのままハッシュ化されます。コメントや書式を変えただけでもページは `changed` になります。できるだけ範囲の狭いファイルを指定してください。

承認も同じ計画で行います。ページのキーはそのアドレスです。

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

コードのないページは理由を付けて除外します：
`--key=/ru/guide/overview/ --exclude-reason="An overview without code" --dry-run`。

### 厳格なセクション

`strict_sections` には言語プレフィックスを除いたセクションを列挙します。そのセクションにステータスが `changed` または `missing` のページがあると、ビルドは `DOCUMENTATION_STRICT_SECTION_BLOCKED` で停止し、`docara documentation status` は 0 以外のコードで終了します。ステータス `new`、`unverified`、`unbound` のページと、厳格なセクション外のページはレポートに残るだけで、ビルドを停止しません。`strict_sections` がなければ、すべてレポートのみです。

## ステータス

- `current` — ソース、Markdown、必須の例が承認済みです。
- `new` と `changed` — 項目が追加されたか、公開契約が変わりました。
- `missing` と `missing_example` — ページまたは必須の例がありません。
- `unverified` — 承認済みの Markdown または例が編集されました。
- `orphan` — 対応するソースの項目がなくなりました。
- `excluded` — ドキュメントを意図して除外し、理由を記録しています。
- `unbound` — `page_sources` のセクションにあるページが `sources` を宣言していません。

`page_sources` では、`changed` は宣言したファイルの少なくとも一つが変わったこと（`changed_sources` に列挙）を、`missing` はパスがどのファイルにも一致しないこと（`missing_sources` に列挙）を意味します。

キーの衝突や対応関係が曖昧な場合は、技術的な診断として表示されます。編集上のステータスでこれらの診断が隠れることはありません。

## Framework リリースとの照合

`documentation_tracking.sources` のソースに任意の `linkage` ブロックを追加すると、`simai.linkage` 標準に従って SIMAI Framework のリリース変更履歴とページが結び付きます。フィールドは `inventory`、`since`、`changes`、`journal`、`usage`、`brought_up_on` です。`docara documentation linkage` は、`since` で指定したリリース以降に変わったコンポーネントを扱うページを、履歴の引用とともに表示します。ビルドは同じ情報を `build_<environment>.docara/framework-linkage.json` に保存し、変更を検出しても続行します。オプションは[コマンドリファレンス](/ja/reference/cli/)を参照してください。

## エージェントによる安全な作業手順

まず `documentation status` と対象を指定した `inspect source` を読み、Markdown と共有の例を編集してから、`validate project`、ビルド、`verify-static` を実行します。承認は別途 `documentation accept --dry-run` で準備します。入力が変わると準備済みの計画は無効になります。Docara 自体は AI やネットワークを呼び出さず、ドキュメントを自動編集しません。

## 関連項目

- [ページプロファイル](/ja/authoring/page-profiles/) — 必要に応じて使える別のページ検証
- [多言語サイト](/ja/authoring/multilingual-site/) — 翻訳の鮮度
- [CLI コマンド](/ja/reference/cli/) — `documentation` コマンド
