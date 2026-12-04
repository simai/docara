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

## ステータス

- `current` — ソース、Markdown、必須の例が承認済みです。
- `new` と `changed` — 項目が追加されたか、公開契約が変わりました。
- `missing` と `missing_example` — ページまたは必須の例がありません。
- `unverified` — 承認済みの Markdown または例が編集されました。
- `orphan` — 対応するソースの項目がなくなりました。
- `excluded` — ドキュメントを意図して除外し、理由を記録しています。

キーの衝突や対応関係が曖昧な場合は、技術的な診断として表示されます。編集上のステータスでこれらの診断が隠れることはありません。

## Framework リリースとの照合

`documentation_tracking.sources` のソースに任意の `linkage` ブロックを追加すると、`simai.linkage` 標準に従って SIMAI Framework のリリース変更履歴とページが結び付きます。フィールドは `inventory`、`since`、`changes`、`journal`、`usage`、`brought_up_on` です。`docara documentation linkage` は、`since` で指定したリリース以降に変わったコンポーネントを扱うページを、履歴の引用とともに表示します。ビルドは同じ情報を `build_<environment>.docara/framework-linkage.json` に保存し、変更を検出しても続行します。オプションは[コマンドリファレンス](/ja/reference/cli/)を参照してください。

## エージェントによる安全な作業手順

まず `documentation status` と対象を指定した `inspect source` を読み、Markdown と共有の例を編集してから、`validate project`、ビルド、`verify-static` を実行します。承認は別途 `documentation accept --dry-run` で準備します。入力が変わると準備済みの計画は無効になります。Docara 自体は AI やネットワークを呼び出さず、ドキュメントを自動編集しません。

## 関連項目

- [ページプロファイル](/ja/authoring/page-profiles/) — 必要に応じて使える別のページ検証
- [多言語サイト](/ja/authoring/multilingual-site/) — 翻訳の鮮度
- [CLI コマンド](/ja/reference/cli/) — `documentation` コマンド
