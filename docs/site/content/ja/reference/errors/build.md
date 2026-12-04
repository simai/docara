---
description: "ビルドエラーのコード：プロジェクトのルートおよびパス、設定レイヤー、1ページのビルド、結果ファイルおよびビルドディレクトリに関する原因と修正方法。"
tags: [error, build, page, path, build-folder]
---

# ビルドエラー

Docara がプロジェクトを読んで結果を書き込むときに、`build`、`serve`、1ページの再ビルド（`build --page`）で発生するエラーです。本文に関するエラーは[ページと Markdown のエラー](/ja/reference/errors/content/)を参照してください。

## プロジェクトのルートとパス

プロジェクトのルートは `docara.json` があるディレクトリです。設定内のパスはすべてここからの相対パスです。

| コード | 原因と対処方法 |
| --- | --- |
| `ROOT_NOT_FOUND`, `PORTABLE_ROOT_INVALID` | プロジェクトフォルダが存在しないか、読み取りが不可能です。**対処方法:** `docara.json`のフォルダ内からコマンドを実行するか、そのパスを指定してください。 |
| `ROOT_PATH_INVALID` | プロジェクトのパスが空か `..` を含んでいます。 **対処方法:** 上位ディレクトリへの移動を含まないパスでプロジェクトのディレクトリを指定してください。 |
| `ABSOLUTE_PATH_FORBIDDEN` | 設定内に `/Users/…/content` などの絶対パスが指定されています。 **対処方法:** `content/ja` のようにプロジェクトルートからの相対パスを指定してください。 |
| `RELATIVE_PATH_INVALID` | 設定のパスが空、またはバックスラッシュ `\` を含んでいます。 **対処方法:** `content/ja` のように区切りに `/` を使ってください。 |
| `PORTABLE_FILE_READ_FAILED` | ページファイルが読み込めません。**対処方法:** ファイルが存在し、読み取り可能であることを確認してください。 |

## 設定レイヤー

設定値は `docara.json`、`section.json`、`<ページ>.page.json` を組み合わせて決めます。設定グループをリセットする方法は、[サイト、セクション、ページ](/ja/settings/levels-and-inheritance/#設定を継承する順序)を参照してください。

| コード | 原因と対処方法 |
| --- | --- |
| `CONFIGURATION_ROOT_INVALID` | 設定ファイルはJSONオブジェクトではありません。たとえば、配列または文字列です。**対処方法:** ファイルの先頭に`{`を、末尾に`}`を追加してください。 |
| `RESET_DIRECTIVE_INVALID` | `$reset` は `true` として指定されていないか、または `$value` の周辺に他のキーがある。**対処方法:** 他のキーなしに `{"$reset": true}` または `{"$reset": true, "$value": {…}}` を記述してください。 |

## 1ページの再ビルド

`docara build --page /ja/section/page/`は、既に完成した完全なビルドの上に1つのページだけを再構築します。完全なビルドが古くなっているか、他のページに影響を与える変更が行われた場合、そのコマンドは停止し、サイトが半分古い状態に残らないようにします。

| コード | 原因と対処方法 |
| --- | --- |
| `PORTABLE_PAGE_SELECTOR_INVALID` | ページの URL が公開 URL の形式ではありません。 **対処方法:** `/ja/components/inline/badge/` のように先頭と末尾に `/` がある URL を指定してください。 |
| `PORTABLE_PAGE_NOT_FOUND` | 最新の完全なビルドでは、そのアドレスを持つページが存在しません。たとえば、新たに追加またはリネームしたページのケースです。**対処方法:** 完全なビルドを実行してください。 |
| `PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED` | 完成されたビルドは、別の環境用に作成されました。**対処方法:** 必要な環境用に完全なビルドを実行し、その後、ページを再ビルドしてください。 |
| `PORTABLE_INCREMENTAL_ENGINE_CHANGED` | 完全なビルド後にDocaraまたはその依存関係が更新されました。**対処方法:** 完全なビルドを実行してください。 |
| `PORTABLE_INCREMENTAL_THEME_CHANGED` | サイトのテーマが完全なビルド後に変更されました。**対処方法:** 完全なビルドを実行してください。 |
| `PORTABLE_INCREMENTAL_EXAMPLE_CHANGED` | 全体の例が`examples/`フォルダで変更され、他のページにも表示される可能性があります。**対処方法:** 完全なビルドを実行してください。 |
| `PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE`, `PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID` | 完成したビルドには、ページに関する完全な情報が含まれていません。または、ページのアドレスが変更されています。**対処方法:** 完全なビルドを実行してください。 |
| `PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID`, `PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID`, `PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID`, `PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID`, `PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID`, `PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID`, `PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID` | 完成したビルドにサイトの共通データ（コンポーネントカタログ、逆リンク、検索、サンプルなど）が存在しないか、または破損している場合があります。これは、旧バージョンからのビルドまたは中断されたビルドの結果です。**対処方法:** 完全なビルドを実行してください。 |
| `PORTABLE_INCREMENTAL_BASE_COPY_FAILED` | 準備されたビルドを一時フォルダにコピーできませんでした。**対処方法:** ディスク上の場所とビルドフォルダのアクセス権を確認の上、再度実行してください。 |

## 結果としてのファイルとアドレス

| コード | 原因と対処方法 |
| --- | --- |
| `PORTABLE_ASSET_OUTPUT_COLLISION` | コンテンツファイルは、Docaraの補助ファイルと同じアドレスに配置される（例：`_docara/`またはページの場所）。**対処方法:** そのファイルを名前を変更するか、`assets/`に移動してください。 |
| `PORTABLE_ASSET_SOURCE_COLLISION` | ルートフォルダの`assets/`ファイルと、言語フォルダ内の別のファイルが、同じアドレスを共有していますが、内容は異なります。**対処方法:** その中の1つのファイルの名前を変更してください。 |
| `PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE` | 参照されているページが指す`/assets/`ファイルは存在しません。または、シンボリックリンクまたはハードリンクです。**対処方法:** `assets/`に通常のファイルを配置し、サイトを再ビルドしてください。 |
| `PORTABLE_BUILD_LOCALE_MISMATCH` | ページは言語のフォルダに存在していますが、ビルドは別の言語のためのものになっています。**対処方法:** `content_root` 言語の `docara.json` で確認し、ページを自分の言語のフォルダに配置してください。 |

## ビルドの記録とビルドディレクトリの置き換え

Docara は一時ディレクトリでサイトをビルドし、完了してから既存の出力を置き換えます。置き換えに失敗すると以前のビルドが元の場所に戻ります。

| コード | 原因と対処方法 |
| --- | --- |
| `DESTINATION_OUTSIDE_SITE_FORBIDDEN` | ビルドディレクトリはプロジェクト外にあるか、`build` または `build_*` でない名前です。**対処方法:** プロジェクト内に`build_<環境>`でビルドしてください。 |
| `DESTINATION_SYMLINK_FORBIDDEN` | ビルドディレクトリ —シンボリックリンク。**対処方法:** リンクを通常のフォルダに置き換える。別の場所に公開する場合は、完成したビルドをコピーする。 |
| `DESTINATION_INPUT_OVERLAP_FORBIDDEN` | ビルドのディレクトリは、元のフォルダと一致しているか、それらにネストされている（たとえば `content/` において）。**対処方法:** `build_<環境>` という別々のディレクトリを選択してください。 |
| `DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN` | 出力ディレクトリまたはビルド記録のディレクトリがシンボリックリンクです。 **対処方法:** 通常のディレクトリに置き換えてください。別の場所に公開する場合は完成したビルドをコピーします。 |
| `DESTINATION_ROLLBACK_PREPARE_FAILED`, `DESTINATION_PROMOTION_FAILED` | 新しいビルドを古いビルドの場所に置き換えることができませんでした。古いビルドが復元されました。**対処方法:** フォルダのアクセス権を確認し、そのフォルダを保持しているプログラムをすべて終了した後、再試行してください。 |
| `DESTINATION_PROMOTION_AND_RESTORE_FAILED` | 新しいビルドを元の場所に置くことができず、古いバージョンを元に戻すこともできませんでした。**対処方法:** 完全なビルドを再実行してください。その前に、ビルドディレクトリを公開しないでください。 |
| `DESTINATION_ROLLBACK_CLEANUP_FAILED` | ビルドは完了しましたが、以前のビルドの一時コピーを削除できませんでした。**対処方法:** ビルドディレクトリの近くに存在する`<出力ディレクトリ>.docara-rollback`または`<出力ディレクトリ>.docara.rollback`ディレクトリを手動で削除してください。 |
| `DESTINATION_CANDIDATE_INVALID` | 新しいビルドの一時ディレクトリが消失したか、ビルド記録がありません。 **対処方法:** ビルドをやり直し、同じプロジェクトの複数のビルドを同時に実行しないでください。 |
| `PORTABLE_BUILD_IN_PROGRESS` | 同じ出力ディレクトリに対して別のビルドが実行中です。たとえば `serve` と `build` を同時に起動した場合、2つ目は何も変更せず停止します。 **対処方法:** 先のビルドの終了後に2つ目を再実行してください。出力ディレクトリの隣にある `<出力ディレクトリ>.docara-lock` は削除しないでください。 |
| `PORTABLE_BUILD_LOCK_FAILED` | ファイル `<出力ディレクトリ>.docara-lock`を開けませんでした。このファイルは、進行中のビルドを示しています。**対処方法:** プロジェクトフォルダ内の書き込み権限を確認した後、再試行してください。 |
| `BUILD_PURPOSE_UNSUPPORTED` | `verify-static`は、公開用でないビルド（たとえば`serve`コマンドで生成されたもの）を検証します。**対処方法:** `docara build production`コマンドでサイトをビルドし、そのビルドを検証してください。 |
| `PORTABLE_DIAGNOSTIC_WRITE_FAILED`, `PORTABLE_PERFORMANCE_RECEIPT_WRITE_FAILED` | ビルドレポートを書き込めませんでした。 **対処方法:** ディスクの空き容量と書き込み権限を確認してから再試行してください。 |
| `PORTABLE_PERFORMANCE_HTML_INVALID`, `PORTABLE_PERFORMANCE_PAGE_INVALID`, `PORTABLE_PERFORMANCE_PAGE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_OUTSIDE_BASE`, `PORTABLE_PERFORMANCE_RESOURCE_TRAVERSAL`, `PORTABLE_PERFORMANCE_RESOURCE_UNSAFE`, `PORTABLE_PERFORMANCE_RESOURCE_URL_INVALID`, `PORTABLE_VENDOR_SELECTION_INPUT_INVALID` | ページ容量のレポートが、ビルド済みページまたはそこから参照するファイルを解析できません。ファイルが消失した、`base_url` の外を指す、またはリンクになった可能性があります。 **対処方法:** `docara.json` の `base_url` とプロジェクトテンプレート内のファイル参照を確認し、フルビルドしてください。 |

## 関連項目

- [エラーコード](/ja/reference/errors/)
- [コマンド](/ja/reference/cli/)
- [サイト、セクション、ページ](/ja/settings/levels-and-inheritance/)
