---
description: "docara upgrade がバージョン選択、更新候補の検証、計画の適用、ロールバックで返すエラーコードと対処方法。"
---

# 更新時のエラー

これらは `docara upgrade` の診断コードです。検証に成功するまでプロジェクトのファイルは変更されません。適用中にエラーが起きた場合、Docara は元の `composer.lock`、`vendor/`、ビルド結果を復元します。手順は [Docara の更新](/ja/build/update/)を参照してください。

## バージョンの選択

| コード | 原因と対処方法 |
| --- | --- |
| `UPGRADE_ACTION_CONFLICT` | `--check`、`--dry-run`、`--apply`、`--rollback` の複数の操作を指定しています。 **対処方法:** 操作を1つだけ指定してください。 |
| `UPGRADE_TARGET_VERSION_INVALID` | `--to` に安定版の正確な番号 `X.Y.Z` ではなく、ブランチ、バージョン範囲、`latest`、プレリリースを指定しています。 **対処方法:** `--to=3.7.0` のような正確な番号を指定してください。 |
| `UPGRADE_CURRENT_VERSION_INVALID` | `composer.lock` のインストール済み Docara バージョンを認識できません。 **対処方法:** `composer install` を実行して再試行してください。 |
| `MAJOR_UPGRADE_REQUIRED` | 2.x のプロジェクトに 3.x を指定するなど、異なるメジャーバージョンを要求しています。自動更新はできません。 **対処方法:** [2.x から 3.0 への移行](/ja/build/update/#переход-с-2-x-на-3-0)の手順に従って手動で移行してください。 |
| `UPGRADE_DOWNGRADE_FORBIDDEN` | 現在より古いバージョンを要求しています。 **対処方法:** 元に戻すには `docara upgrade --rollback=latest` を使ってください。 |
| `UPGRADE_TARGET_RESOLUTION_MISMATCH` | Composer が指定とは異なるバージョンを選びました。通常は `composer.json` の制約が原因です。 **対処方法:** `composer.json` の `simai/docara` の制約を確認してください。 |
| `UPGRADE_ENGINE_ADOPTION_REQUIRED` | エンジンの所有権記録（`.docara/engine`）に対応する前のプロジェクトです。 **対処方法:** 一度だけ `docara update --dry-run --adopt --json` を実行して計画を確認し、`docara update --apply --json` を実行してから `upgrade` を再試行してください。 |

## プロジェクトと Composer

| コード | 原因と対処方法 |
| --- | --- |
| `UPGRADE_PROJECT_UNSAFE`, `UPGRADE_PROJECT_INVALID` | プロジェクトのディレクトリが存在しない、リンクになっている、または `docara.json` などの必須ファイルがありません。 **対処方法:** サイトのディレクトリで実行してください。 |
| `PROJECT_LOCAL_RUNTIME_REQUIRED` | このプロジェクト内に `composer.json`、`composer.lock`、`vendor/` がなく、Docara が別の場所にインストールされています。 **対処方法:** サイトのディレクトリで `composer require simai/docara:^3.0` を実行して再試行してください。既存のエンジンは変更されません。 |
| `UPGRADE_PROJECT_PATH_UNSAFE` | `.docara/upgrades` がシンボリックリンクです。 **対処方法:** リンクを削除してください。 |
| `UPGRADE_COMPOSER_MISSING` | `composer` が見つかりません。 **対処方法:** Composer をインストールするか、実行ファイルのディレクトリを `PATH` に追加してください。 |
| `UPGRADE_COMPOSER_INVALID`, `UPGRADE_COMPOSER_LOCK_INVALID` | `composer.json` または `composer.lock` が破損しています。 **対処方法:** ファイルを復元して `composer install` を実行してください。 |
| `UPGRADE_COMPOSER_FAILED` | ネットワークエラーや依存関係の競合で Composer が新しいバージョンをインストールできません。メッセージには Composer のエラーも含まれます。 **対処方法:** Composer の出力で原因を確認し、修正して再試行してください。 |

## 更新候補の検証

Docara はファイルを置き換える前に、プロジェクトのコピーでサイトをビルドして検証します。

| コード | 原因と対処方法 |
| --- | --- |
| `UPGRADE_CANDIDATE_CHECK_FAILED` | 新しいバージョンで `doctor`、`validate`、ビルド、`verify-static` のいずれかが失敗しました。詳細はメッセージに表示されます。 **対処方法:** プロジェクトの問題を直すか、現在のバージョンを使用してください。 |
| `UPGRADE_CANDIDATE_INCOMPLETE`, `UPGRADE_CANDIDATE_INVALID` | 新しいバージョンをインストールしたプロジェクトのコピーでビルドが完了していません。 **対処方法:** `docara upgrade` を再実行してください。 |
| `UPGRADE_FAILED` | 個別のコードがない更新エラーです。 **対処方法:** メッセージを確認してください。プロジェクトのファイルは復元されています。 |

## 計画と適用

| コード | 原因と対処方法 |
| --- | --- |
| `UPGRADE_PLAN_ID_INVALID` | `--apply` に渡した識別子が `--dry-run` の出力と異なります。 **対処方法:** `--dry-run` の結果の `plan_sha256` をコピーしてください。 |
| `UPGRADE_PLAN_NOT_FOUND`, `UPGRADE_PLAN_INVALID`, `UPGRADE_PLAN_HASH_MISMATCH` | 計画が見つからないか、変更されています。 **対処方法:** `--dry-run` を再実行してください。 |
| `UPGRADE_PLAN_STALE` | `--dry-run` の後でプロジェクトのファイルが変わりました。 **対処方法:** `--dry-run` を再実行し、新しい計画を適用してください。 |
| `UPGRADE_INCOMPLETE` | 前回の更新が中断されました。 **対処方法:** `docara upgrade --rollback=latest` を実行してから、もう一度更新してください。 |
| `UPGRADE_PROMOTION_FAILED`, `UPGRADE_COMPENSATION_FAILED` | 権限またはディスク容量の不足で `vendor/` の置き換えや復元に失敗しました。 **対処方法:** プロジェクトディレクトリの権限と空き容量を確認し、`composer install` を実行してください。 |
| `UPGRADE_STATE_COLLISION`, `UPGRADE_STATE_COPY_FAILED`, `UPGRADE_STATE_WRITE_FAILED`, `UPGRADE_STATE_CLEANUP_FAILED`, `UPGRADE_JOURNAL_INVALID` | `.docara/upgrades/` の管理ファイルを読み書きできません。 **対処方法:** `.docara/` ディレクトリの権限を確認してください。 |

## ロールバック

| コード | 原因と対処方法 |
| --- | --- |
| `UPGRADE_ROLLBACK_ID_INVALID` | ロールバックの識別子が無効です。 **対処方法:** `latest` または `--apply` が返した `rollback_id` を指定してください。 |
| `UPGRADE_ROLLBACK_UNAVAILABLE` | 元に戻せる更新がありません。 **対処方法:** プロジェクトはすでに元のバージョンなので、ロールバックは不要です。 |
| `UPGRADE_ROLLBACK_STALE` | 更新後に `vendor/` が変更されたため、ロールバックすると変更内容を上書きしてしまいます。 **対処方法:** `composer require simai/docara:<バージョン>` で手動で元のバージョンに戻してください。 |
