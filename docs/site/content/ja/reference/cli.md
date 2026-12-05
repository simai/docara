---
description: "Docara のビルド、検証、プレビュー、更新、SDK のコマンド一覧。サイトのディレクトリで php vendor/bin/docara を実行します。"
---

# CLI コマンド

`docara.json` と `simai-framework.lock.json` があるサイトのディレクトリで、プロジェクト内の `php vendor/bin/docara` を使います。引数なしの `docara` と種類を指定しない `docara list` はコマンド一覧を、`docara --version` はインストール済みバージョンを表示します。このページでは Symfony Console 共通のオプション（`--help`、`--quiet`、`--verbose` など）は省略します。

開発者・AI 向け SDK のコマンドに `--json` を渡すと、形式が安定した機械可読の結果と終了コードが得られます。

## `init`

```bash
php vendor/bin/docara init [path] [--template=minimal|showcase|set] [--lang=en|ru] [--set=<id>]
```

空のディレクトリ、または検証済みのローカルの `composer.json`、`composer.lock`、`simai/docara` を含む `vendor/` だけがあるディレクトリにプロジェクトを作成します。絶対パスと相対パスに対応し、省略時は現在のディレクトリを使います。

- `--template`（`-t`）はテンプレートの指定です。既定の `minimal` はホーム、ページ作成ガイド、コンポーネントページを作成します。`showcase` はコンポーネントカタログ、ランディングページ、階層化したガイド、プロジェクト用 Smart コンポーネントの例を含みます。`set` は SIMAI Framework のコンポーネントセット用サイトで、概要、導入、コンポーネント、デモ、変更履歴を含みます。
- `--lang`（`-l`）はテンプレートのコンテンツ言語です。`en`（既定）または `ru` を指定できます。`showcase` には `--lang=ru` が必要です。`--lang=en` と組み合わせるとエラーになり、ファイルは作成されません。
- `--set` は `--template=set` で作成するセットの `set.json` 内の ID です。例：`view`。既定値は `my-set` です。テンプレートはこの ID を読み込み用コードと見出しに使います。小文字のラテン文字で始め、小文字のラテン文字、数字、ハイフンだけを使用してください。不正な ID ではエラーになり、ファイルは作成されません。
- `--update`（`-u`）は誤操作防止用です。コマンドは何も作成せずにエラーで終了し、`update --verify`、`--dry-run`、`--apply` の順に明示的に実行するよう案内します。

## `build`

```text
php vendor/bin/docara build [environment] [--page=/public/url/]
```

既定の環境は `local`、出力先は `build_<environment>` です。公開用の成果物には `build production` を使います。出力の切り替えはアトミックに行われ、失敗した場合は直前の結果が維持されます。

最初のフルビルドが済んでいれば、`--page` で既存の1ページだけをすばやく更新できます。

```bash
php vendor/bin/docara build production --page=/ja/components/inline/badge/
```

Docara は承認済みのフルビルド記録を確認し、ほかのページをコンパイルする前に対象ルートを選び、通常と同じ PageBuilder で HTML を生成します。ナビゲーションと検索には承認済みフルビルドの結果を使います。ページの追加、削除、改名、メニュー、`docara.json`、Framework ロックの変更後は、`--page` を指定せずにフルビルドしてください。

`docara.json` に `site_url` を設定すると、`sitemap.xml`、`robots.txt`、`llms.txt`、絶対 URL の `canonical` と `hreflang`、Open Graph タグも生成します。[サイトの URL と検索エンジン](/ja/settings/site-address/)を参照してください。

## `verify-static`

```text
php vendor/bin/docara verify-static [directory] [--receipts=DIR]
```

引数を省略すると `build_production` が検証対象になります。ビルド記録は隣の `<directory>.docara/` から読みます。ホスティング先に配置済みのコピーなどを検証するときは `--receipts` で記録のディレクトリを指定できます。プロジェクトの PHP は実行しません。静的ファイル、ビルド記録、マニフェストを読み、`html_pages`、`local_references_checked`、`broken` の一覧を JSON で返します。[静的ビルドの検証](/ja/build/verify/)を参照してください。

`site_url` があるサイトでは `sitemap.xml`、`robots.txt`、`llms.txt` も検証します。ファイル形式が正しく、各 URL が `site_url` 配下にあり、サイトマップの各 URL が索引登録の対象となるビルド済みページを指し、対象ページがすべてサイトマップに含まれることを確認します。エラーは `reference: "@discovery-files"` として表示します。

## `portal-artifact`

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

`docara.json` に `portal` があるサイトの `build_<environment>` を、`<product>-<version>-portal.tar.gz`、その `.sha256`、`simai.io.portal-artifact` 記録にまとめます。引数省略時は `build_production` を読み、`--output` を省略すると `build_<environment>.portal/` に出力します。書き出す前に各ページの言語、タイトル、説明、`site_url` 配下の `canonical`、ポータルのホームへのリンク、Framework のペアが1組であることを検証します。[ポータル用のビルド](/ja/build/portal/)を参照してください。

## `serve`

```text
php vendor/bin/docara serve [environment] [--host=localhost] [--port=8000] [--no-build]
```

指定した環境をビルドして PHP の組み込みサーバーを起動します。`--host` はアドレス（既定は `localhost`）、`--port`（`-p`）はポート（既定は `8000`）です。`--no-build` を付けると、検証済みのビルドディレクトリを再ビルドせずに開きます。`Ctrl+C` で停止します。

## `capabilities`

```bash
php vendor/bin/docara capabilities [--json]
```

インストールした Docara の正確なバージョンとリビジョン、`docara.ai_contract` のバージョン、実際のコマンドとオプション、スキーマ、SDK の種類、ビルド記録、追跡、更新・ロールバックの機能を返します。実際の Application とスキーマレジストリから生成しており、AI 専用の別のコマンド一覧はありません。`--json` で JSON 出力に切り替えます。

## `doctor`

```bash
php vendor/bin/docara doctor [--json]
```

プロジェクトで有効な設定、Smart コンポーネント、デザイン成果物、バインディングの各レジストリとスキーマカタログを検証し、それぞれのフィンガープリントを返します。`--json` で JSON を出力します。

## `upgrade`

```bash
php vendor/bin/docara upgrade [path]
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.0.1 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
php vendor/bin/docara upgrade --rollback=<id|latest> --json
```

明示的に実行した `upgrade` は、現在のメジャーバージョンと Composer の制約内で互換性のある安定版のパッチまたはマイナーリリースを選び、検証します。適用前に候補に対して doctor、検証、エンジンの同期、production ビルド、`verify-static` を実行します。失敗した場合は、元のロック、依存関係、エンジン、検証済みのビルドを復元します。

- `--check` は互換性のある更新の有無を調べます。
- `--to` は対象の安定版を `X.Y.Z` で指定します。
- `--dry-run` は検証済みで変更できない計画を生成して保存します。
- `--apply` は入力が変わっていないことを確認し、SHA-256 で指定した計画を適用します。
- `--rollback` はネットワークを使わず、ID または `latest` で指定した更新を取り消します。
- `--json` は結果を JSON で出力します。

別のメジャーバージョン、可変参照、古くなった計画は拒否されます。別のメジャーバージョンを要求すると `MAJOR_UPGRADE_REQUIRED` が返ります。[2.x から 3.0 への移行](/ja/build/update/#2-x-から-3-0-への移行)を参照してください。

## `update`

```bash
php vendor/bin/docara update [path] --verify
php vendor/bin/docara update [path] --dry-run
php vendor/bin/docara update [path] --apply
php vendor/bin/docara update [path] --rollback=<id|latest>
```

パッケージが管理する `.docara/engine` をインストール済みのバージョンに同期します。処理を指定しなければ `--verify` を実行します。一度に指定できる処理は1つです。

- `--verify` はファイルの所有権を確認し、変更の有無を報告します。
- `--dry-run` はハッシュ付きの計画を作成し、実行する操作を表示します。`--diff` は同じ意味です。
- `--apply` は変更されていない計画だけを適用します。エンジンが管理する状態をアトミックに置き換え、復元用のデータを保存します。
- `--rollback` は先にマニフェストとハッシュを検証し、以前のエンジンの状態を復元します。
- `--adopt` はドライランとの併用時だけ指定できます。所有権マニフェストのないプロジェクトの明示的な取り込みに使います。
- `--json` は形式が安定した機械可読の結果と終了コードを返します。

更新時に `content/**`、`assets/**`、`docara.json`、`section.json`、`.page.json`、言語ファイル、利用側が管理する `composer.lock` を上書きすることはありません。

## `list`

```bash
php vendor/bin/docara list [kind] [--json]
```

種類を省略するとコマンド一覧を表示します。種類を指定すると SDK に登録されたオブジェクトを一覧表示します。`page`、`source`、`smart`、`binding`、`layout`、`view`、`section`、`block`、`provider`、`fixture`、`state`、`schema` が指定できます。`page` は実際の Markdown ファイルを表示します。`--json` で JSON を出力します。

```bash
php vendor/bin/docara list page --json
```

## `inspect`

```bash
php vendor/bin/docara inspect <kind> <id> [--json]
```

登録された1つのオブジェクトと、その所有者、出典を表示します。種類は `page`、`source`、`smart`、`binding`、`layout`、`view`、`section`、`block`、`provider`、`schema`、`fixture`、`state` です。`--json` で JSON を出力します。

```bash
php vendor/bin/docara inspect page /ja/start/ --json
php vendor/bin/docara inspect source simai-framework:component.buttons --json
```

## `schema`

```bash
php vendor/bin/docara schema <kind> [--json]
```

SDK の有効な JSON Schema を表示します。`smart`、`layout`、`view`、`section`、`block`、`binding`、`authoring`、`documentation-source`、`documentation-tracking`、`capabilities`、`upgrade-plan`、`upgrade-result`、`upgrade-journal` または `*.schema.json` のファイル名を指定できます。`--json` で JSON を出力します。

## `validate`

```bash
php vendor/bin/docara validate <kind> [id] [--json]
```

ビルドと同じ本番用サービスを使い、プロジェクト、ページ、ドキュメントの情報源、Smart コンポーネント、デザイン成果物を検証します。種類は `project`、`page`、`source`、`smart`、`layout`、`view`、`section`、`block` です。`--json` で JSON を出力します。

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /ja/start/ --json
```

任意の `docara.authoring.json` でページに `landing`、`article`、`tutorial`、`how_to`、`reference`、`explanation` のいずれかの組み込みプロファイルを割り当てます。設定がなければプロファイル検証は実行しません。検証は構造上の不足を報告し、内容を確認するチェックリストを `review_required` として残します。AI の呼び出しや Markdown の変更は行いません。[ページプロファイル](/ja/authoring/page-profiles/)を参照してください。

## `scaffold`

```bash
php vendor/bin/docara scaffold page [<route>] --type=how_to --title="..." [--locale=ja] [--json]
php vendor/bin/docara scaffold <kind> <id> [--locale=ja] [--title="..."] \
  [--profile=how_to] [--source=<id>] [--entity=<key>] --dry-run [--json]
php vendor/bin/docara scaffold --apply=<plan-sha256> [--json]
```

ひな形のハッシュ付き計画を作り、明示的な操作で適用します。種類は `smart`、`design`、`page`。`id` は成果物の ID または言語ルートからのページパスです。ページの場合は `--dry-run` を省略すると、その種類のテンプレートからすぐに作成します。`<route>` を省略すると、種類とタイトルから `how-to/rotate-the-keys` のような URL を生成します。[ページプロファイル](/ja/authoring/page-profiles/#種類を指定して新しいページを作る)を参照してください。

- `--locale` はページの登録済み言語です。既定はサイトの既定言語です。
- `--title` はページタイトルです。
- `--type` はページの種類を指定します。`--profile` と同じです。
- `--profile` は組み込みのページプロファイルを指定します。
- `--template` は `docara.authoring.json` のテンプレートを指定し、定義順にセクションを追加します。[ページテンプレート](/ja/authoring/page-templates/)を参照してください。
- `--source` は設定済みのドキュメント情報源の ID です。
- `--entity` は情報源内のエンティティの固定キーです。
- `--dry-run` は検証用の再現可能な計画を生成します。
- `--apply` は入力を再検証し、SHA-256 で指定した計画を適用します。
- `--json` は結果を JSON で出力します。

```bash
php vendor/bin/docara scaffold page guides/new-page \
  --locale=ja --title="新しいページ" --profile=how_to --dry-run --json
php vendor/bin/docara scaffold --apply=<plan-sha256> --json
```

ひな形を作成できるのは Markdown ファイルがまだ存在しない場合です。既存のページは直接編集し、`validate`、ビルド、`verify-static` を実行します。情報源を指定した場合、タイトルと検証可能な構造は契約から取り込みます。未定義の API や例は生成しません。

```bash
php vendor/bin/docara scaffold page /ja/components/new-component/ \
  --source=simai-framework --entity=component.new-component \
  --locale=ja --profile=reference --dry-run --json
```

## `documentation`

```bash
php vendor/bin/docara documentation status [--source=<id>] [--kind=<kind>] [--status=<status>] [--json]
php vendor/bin/docara documentation accept --source=<id> --key=<key> \
  --route=<route> --example=<case>=<example-id> \
  --review=ai_verified|human_reviewed --dry-run [--json]
php vendor/bin/docara documentation accept --apply=<plan-sha256> [--json]
php vendor/bin/docara documentation linkage [--source=<id>] [--today=<yyyy-mm-dd>] [--json]
```

指定できる操作は `status`、`accept`、`linkage` です。任意の `documentation_tracking` は、Markdown と共有例を元のプロジェクトの公開契約と照合します。

- `--source` は設定済みのドキュメント情報源の ID です。
- `--kind` はエンティティの種類で絞り込みます。
- `--status` はレポートを状態で絞り込みます。
- `--key` は情報源内のエンティティの固定キーです。
- `--route` は原文の言語でのページの公開ルートです。キーがすでにページのアドレスである `page_sources` ソースでは不要です。
- `--example` は必須のケースを実行例に対応付けます。形式は `case=example/id` で、複数回指定できます。
- `--review` は `ai_verified`（既定）または `human_reviewed` を指定します。
- `--exclude-reason` は具体的な理由を付けてエンティティを意図的に除外します。
- `--dry-run` はハッシュ付きの承認計画を作成します。
- `--apply` は SHA-256 で指定した計画を適用します。
- `--today` は `linkage` で旧名の有効期限と比較する日付です。
- `--json` は結果を JSON で出力します。

情報源に `linkage` がある場合、`linkage` コマンドは `simai.linkage` 標準に従ってページを SIMAI Framework のリリースと照合します。`since` 以降に変わったコンポーネントをどのページが説明しているか、変更履歴の引用とともに示します。ビルドも同じ内容を `build_<environment>.docara/framework-linkage.json` に書き出します。変更が見つかってもビルドは続行します。

`status`、`validate`、ビルドは入力を読み取るだけです。ビルドは `build_<environment>.docara/documentation-status.json` を生成し、編集上の状態を理由には停止しません。例外は `documentation_tracking.strict_sections` です。厳格なセクションに `changed` または `missing` のページがあるとビルドは停止し、`status` はコード 1 で終了します。`documentation.lock.json` を変更できるのは、生成後の変更がないハッシュ付き計画を適用した場合だけです。

```bash
php vendor/bin/docara documentation status --source=simai-framework --kind=component --json
php vendor/bin/docara documentation accept \
  --source=simai-framework --key=component.buttons \
  --route=/ja/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
```

## `translations`

```text
php vendor/bin/docara translations status [--locale=en] [--status=stale] [--kind=page|lang] [--check] [--json]
php vendor/bin/docara translations accept --locale=en --key=<key> --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --locale=en [--key=<key> ...] [--prefix=<prefix>] [--status=<status>] [--kind=page|lang] --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

指定できる操作は `status` と `accept` です。

- `--locale` は翻訳先の言語です。
- `--status` は状態によりレポートを絞り込みます。`accept` では絞り込んだレポートの項目をまとめて承認します。
- `--kind` はページの `page` または `lang.json` キーの `lang` です。`status` で `--kind` を省略すると両方を表示し、`accept` で `--kind` を省略するとページ（`page`）を対象にします。
- `--key` は翻訳キーです。複数回指定すれば複数のキーをまとめて承認できます。
- `--prefix` は指定したプレフィックス（例：`guide/`）で始まる `unverified` と `stale` のキーをすべて承認対象にします。
- `--review` は `ai_verified`（既定）または `human_reviewed` を指定します。
- `--exclude-reason` は言語とキーの組を意図的に除外します。具体的な理由が必須です。
- `--dry-run` は検証可能な承認計画を作成します。
- `--apply` は SHA-256 で指定した計画をアトミックに適用します。
- `--check` は `status` 用です。リリースを止める問題（重複キー、原文のないページ、英訳のない UI 文字列）があるとエラーで終了します。CI 向けです。
- `--json` は結果を JSON で出力します。

`--prefix` と `--status` を使わずに `--key` を1つ指定すると、従来の単一キー用計画を生成します。この形式で `--exclude-reason` が使えます。キーを複数指定するか、プレフィックスや状態を指定すると一括計画になります。`accepted` には承認する `unverified` と `stale` の項目が入り、`skipped` には選択範囲内にあるほかの状態の項目が入り、変更されません。選択結果が空なら `TRANSLATION_ACCEPT_SELECTION_EMPTY` です。

`translation_tracking.mode: "publish-current"` の場合、ビルドは最新の翻訳のみを公開し、保留したページと文字列を一覧表示します。[多言語サイト](/ja/authoring/multilingual-site/)を参照してください。

`status` はソースとロックファイルを読むだけです。`translation_tracking` が有効なとき、通常のビルドでも `build_<environment>.docara/translation-status.json` を生成します。問題は警告として報告し、ビルドは続行します。`--apply` は入力の全ハッシュが計画と一致する場合だけ、指定したロックファイルを更新します。

## `locale`

```text
php vendor/bin/docara locale add <コード> [--default] [--label=<ラベル>] [--direction=ltr|rtl] [--dry-run] [--json]
```

操作は `add` です。コードには2文字または3文字の言語コードを持つ BCP 47 タグを指定します。例：`en`、`de`、`fr-CA`。

- `--default` は言語を既定（`default_locale`）にします。その言語で公開できる `content/<コード>/index.md` がすでに必要です。
- `--label` は言語切り替えの表示名です。既定ではその言語自身の名称を使います。
- `--direction` は `ltr` または `rtl` です。既定ではその言語の通常の書字方向を使います。
- `--dry-run` は変更予定をすべて表示し、ファイルを書き込みません。
- `--json` は結果を JSON で出力します。

このコマンドは `docara.json` に言語を追加し、`content/<コード>/lang.json` と、まだページがない場合はホームページの下書きを作成し、`translation_tracking` を有効にします。`--default` を指定すると URL に言語プレフィックスを付け、従来の既定言語の旧 URL からの転送を `redirects.json` に記録します。すべてのファイルをまとめて更新し、失敗した場合は何も変更しません。[多言語サイト](/ja/authoring/multilingual-site/)を参照してください。

## `atlas`

```bash
php vendor/bin/docara atlas [--json]
```

利用を許可された各レジストリから再現可能な Design Atlas を生成します。デザイン成果物、Smart コンポーネントとそのプリセット、バインディングと対応ビューを表示します。`--json` では JSON を返します。

## `preview`

```bash
php vendor/bin/docara preview <target> [--page=/route/] [--selector=<id>] [--json]
php vendor/bin/docara preview <target> --watch [--interval=250] [--max-cycles=0]
```

本番と同じ処理経路で対象を限定したプレビューを描画します。`target` は `smart`、`region`、`layout`、`page` のいずれかです。

- `--page` は本番と同じコンテキストを決めるページの公開ルートです。
- `--selector` は対象を絞り込む Smart コンポーネントの ID または領域名です。
- `--json` は結果を JSON で出力します。
- `--watch` は PHP だけを使って対象の依存ファイルを監視します。
- `--interval` は確認間隔をミリ秒で指定します。既定は `250` です。
- `--max-cycles` は監視サイクルの上限です。`0` は中断するまで監視します。

## `test`

```bash
php vendor/bin/docara test <kind> <id> [--page=/route/] [--json]
```

PreviewKernel で定義済みの Smart コンポーネントまたはレイアウトのフィクスチャ1件を検証して描画します。`kind` は `smart` または `layout` です。`--page` は本番コンテキストの公開ルートを指定し、`--json` は結果を JSON で出力します。

## `qa`

```bash
php vendor/bin/docara qa report [--env=local] [--top=10] [--html] [--min-score=N] [--json]
php vendor/bin/docara qa review-packet [route] [--env=local] [--json]
php vendor/bin/docara qa <smart|region|layout> <id> --page=/route/ --dry-run [--json]
php vendor/bin/docara qa --finalize-reference=<draft> [--json]
php vendor/bin/docara qa --verify=<plan-sha256> [--json]
```

`qa report` はビルド済みの `build_<env>/` を検証し、ドキュメントを0点から100点で評価します。総合点、グループ別得点、優先して直す項目を表示し、`build_<env>.docara/quality-report.json` を生成します。事前に同じ環境を `build <env>` でビルドしてください。

- `--env` は確認するビルド環境です。既定は `local` です。
- `--top` は「Fix first」に表示する項目数です。既定は10件です。
- `--html` は `build_<env>.docara/quality-report.html` も生成します。このファイルは公開されません。
- `--min-score` は厳密モードです。得点が指定値未満の場合、終了コード1と `QUALITY_SCORE_BELOW_MINIMUM` を返します。省略すると `docara.authoring.json` の `quality.min_score` を使います。

`qa review-packet` はページ内容のレビュー用の質問を、本文、プロファイル、情報源とともに `build_<env>.docara/review-packets/` に書き出します。URL を指定すると1ページ、省略するとサイト全体が対象です。質問には人または AI アシスタントが回答します。[ドキュメントの品質](/ja/authoring/documentation-quality/)を参照してください。

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/bin/docara qa review-packet /ja/start/quick-start/ --env=production
```

`smart`、`region`、`layout` は、本番と同じ経路で作成した独立プレビューを対象に、任意のブラウザー検証、アクセシビリティ検証、視覚的な検証を計画または確認します。

- `--page` は検証するページの公開ルートです。`--dry-run` と併用する場合は必須です。
- `--dry-run` はプレビューを用意し、再現可能なシナリオ計画を生成します。`--verify` も `--finalize-reference` も使わない場合、`--dry-run` と空でない `--page` が必要です。指定しなければ `QA_DRY_RUN_REQUIRED` を返します。
- `--finalize-reference` は記録済みの比較基準の下書きを検証し、そのマニフェストを新しい不変の計画に関連付けます。
- `--verify` は計画の SHA-256 を使って外部の QA レポートを検証します。
- `--json` は結果を JSON で出力します。

## 最初の検証付き実行

```bash
mkdir /path/to/site
cd /path/to/site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=ru
php vendor/bin/docara capabilities --json
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```
