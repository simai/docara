---
title: 開発者と AI エージェント向け SDK
description: Docara のコマンドを使い、開発者や AI エージェントがプロジェクトのコンポーネントやレイアウトを安全に検索、作成、検証、プレビューする方法を説明します。
tags: [development, sdk, smart, design, mcp, ai, safety]
---

# 開発者と AI エージェント向け SDK

SDK は、プロジェクト独自のコンポーネントやレイアウトを追加するためのコマンド群です。Docara 本体を変更する必要はありません。SDK の検証とプレビューは通常のビルドと同じレジストリとページビルダーを使うため、SDK で検証した構成をそのままサイトでビルドできます。

## コマンドの概要

プロジェクトのルートディレクトリで実行します。

```bash
docara capabilities --json
docara doctor
docara list smart
docara inspect smart ui.alert --json
docara schema smart --json

docara scaffold smart project.notice-card --dry-run
docara scaffold --apply=<plan_id>
docara validate smart project.notice-card
docara preview smart --page=/ja/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/ja/project-demos/ --json
```

AI エージェントは最初に `capabilities` を実行します。インストール済みの Docara が提供する操作、パラメーター、スキーマを取得できます。別のプロジェクトや新しいバージョンで使えた機能を前提にせず、この結果を基に操作を選びます。

最初のコンポーネントを作成する手順は[プロジェクトに初めてコンポーネントを追加する](/ja/start/first-component/)を参照してください。

## 操作手順

CLI、`--json` 形式の出力、任意で利用できる MCP は、同じ Docara サービスを呼び出します。いずれも同じルールで入力を検証します。

### 1. 利用可能な機能を調べる

```bash
docara doctor --json
docara list smart --json
docara atlas --json
docara inspect smart project.install-builder --json
docara schema smart --json
```

これらは読み取り専用のコマンドです。結果には、操作、対象、結果コード、管理元、値が定義されたファイルとその位置、対処のヒントが含まれます。

### 2. 計画を作成してプレビューする

```bash
docara scaffold smart project.notice-card --dry-run
docara preview smart --page=/ja/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/ja/project-demos/ --json
```

`--dry-run` はファイルを書き込まず、作成予定のファイルのパスと内容、現在のファイルのハッシュ、計画の識別子 `plan_id` を表示します。プレビューは本番ビルドと同じコードでページの一部を生成し、公開サイトとは別のディレクトリに出力します。

スクリプトで計画の識別子を取得するには、`--json` を使います。

```bash
PLAN_ID="$(docara scaffold smart project.notice-card --dry-run --json | php -r '$r=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); echo $r["data"]["plan_id"];')"
```

### 3. 計画を適用する

```bash
docara scaffold --apply="$PLAN_ID" --json
docara validate smart project.notice-card --json
```

適用できるのは試行時に提示された計画だけです。Docara は書き込みの直前にすべてのハッシュを再確認します。次の場合は何も変更せずに停止します。

- 試行後に設定またはファイルが変更された。
- 同名のファイル、または大文字と小文字だけが異なるファイルがすでに存在する。
- `..` やリンクを経由してパスがプロジェクトの外を指す。
- 書き込み先が Docara 本体、ロックファイル、ビルドの出力先、またはプロジェクト外のディレクトリである。

### 操作が拒否された場合

```text
SDK_WRITE_PATH_UNSAFE
source: .docara-preview
pointer: /operations/preview/output
suggestion: remove the unsafe symlink and repeat dry-run
```

計画、レポート、ビルド記録を直接編集しないでください。プロジェクトのファイルにある原因を修正し、利用可能な機能の確認と試行をやり直して、新しい計画を取得します。エラーコードと対処方法は[開発ツールのエラー](/ja/reference/errors/developer/)を参照してください。

## 確認できる項目

`list`、`inspect`、`schema` の対象は、コンポーネント（`smart`）、レイアウト（`layout`）、ビュー（`view`）、セクション（`section`）、ブロック（`block`）、プロバイダー（`provider`）、テスト用データ（`fixture`）、状態（`state`）、スキーマ（`schema`）です。通常の出力と `--json` は同じ結果 `docara.operation_result.v1` を異なる形式で表示します。各診断には固定のコード、レベル、管理元、値の出所、ファイル内の位置、対処のヒントがあります。

`schema smart --json` は SIMAI Framework が管理する `manifest.json` のスキーマをそのまま返します。Docara は、そのスキーマに独自の受け入れ条件 `docara.smart_admission.v1` を追加して検証します。ファイル形式は共通なので、ひな型が生成した `manifest.json` をこのスキーマで直接検証できます。

`inspect smart` は Framework、Docara、プロジェクト独自のコンポーネントを同じ方法で記述します。形式は `sf.smart_artifact_abi` のバージョン `1.0.0` です。`provider_adapter` と `template_abi` はプロバイダーがコンポーネントをどう接続したかを示します。旧形式名 `sf5.smart.artifact.v1` は互換用の別名（`storage_compatibility_alias`）として扱います。

## SDK が書き込める範囲

`scaffold` は `smart/` または `design/` に新規ファイルを作成します。既存のコンポーネントは上書きしません。`src/`、`resources/`、`content/`、`assets/`、ロックファイル、ビルドの出力先、別のリポジトリへの書き込みも対象外です。`..` によるディレクトリ外への移動、シンボリックリンク、ハードリンク、名前空間の重複、古くなった計画は拒否されます。

コンポーネントのひな型は SIMAI Framework 5 の Smart コンポーネント形式に従います。デザインのひな型は、相互に関連付けられたレイアウトとそのビュー、セクションとそのビュー、ブロックを作成します。生成物はそのまま検証を通り、ページの JSON 設定で選択できます。必要に応じて、各スキーマの範囲内でファイルを編集してください。

## 表示の検証

```bash
docara qa smart ui.dropdown --page=/ja/project-demos/ --dry-run --json
```

このコマンドは独立したプレビューとスクリーンショットの撮影計画を作成します。広い画面と狭い画面、ライトテーマとダークテーマ、左書きと右書きを対象とします。計画には撮影する範囲（コンポーネント、領域、またはレイアウト全体）も記録されます。

続いて、次の 3 段階で検証します。

1. ブラウザーを操作するテストランナー（任意の開発ツール）で基準画像の候補を撮影します。
2. `docara qa --finalize-reference=<draft_id>` で画像を検証し、基準として確定します。識別子はページ、シナリオ、画像のパス、各画像のハッシュを対象とします。
3. テストランナーで現在の状態を撮影し、`docara qa --verify=<plan_id>` で基準画像と比較します。

すべてのシナリオに画像があり、アクセシビリティ違反、ブラウザーコンソールのエラー、横スクロール、基準画像との差分がなければ合格です。Docara は実際の画像を比較して差分を再計算します。

`test layout` と `qa layout` の `--page` には、対象のレイアウトを使用するページを指定します。レイアウトが一致しないと、コマンドは `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` または `QA_LAYOUT_CONTEXT_MISMATCH` を返して停止します。

## AI エージェント向け MCP

ローカルの MCP サーバーは別途起動します。

```bash
php vendor/simai/docara/tools/mcp-docara/server.php
```

エージェントは同じ操作（`capabilities`、`doctor`、`list`、`inspect`、`schema`、計画の作成、`validate`、`test`、`qa`）を利用できます。MCP は検証も出力も Docara に委ねます。既定では読み取り専用です。エージェントに計画を適用させる場合は、まず計画を自分で確認し、`--allow-writes` を付けてサーバーを再起動します。書き込みはプロジェクトのディレクトリ内で、指定した `plan_id` の内容に限られます。MCP は開発環境でのみ使用するため、公開サイトでは不要です。

## 全体ビルドが必要な場合

既存ページの変更は、そのページだけをビルドして確認できます。ページを追加、改名、削除した場合や、共通設定、`lang.json`、レジストリを変更した場合は、メニュー、検索データ、ビルド記録を合わせて更新するためにサイト全体をビルドします。
