---
description: upgrade コマンドで Docara を更新し、更新候補を検証してオフラインでロールバックする方法。低水準の update コマンドと 2.x から 3.0 への手動移行も解説します。
tags: [更新, upgrade, update, 切り戻し, rollback, 3系への移行]
---

# Docara の更新

通常の更新は、プロジェクト内からコマンドを明示的に 1 回実行して行います。Docara はバックグラウンドで自動更新せず、build や serve の際にネットワークを使って更新することもありません。

## 通常の更新

```bash
git status --short
php vendor/bin/docara upgrade
```

Docara は次の処理を自動で行います。

1. プロジェクト内の Composer ランタイム、PHP、ファイルの管理元、Framework のロックファイル、未完了のトランザクションを確認します。
2. 現在のメジャーバージョンと `composer.json` の制約に合う最新の安定したパッチまたはマイナーバージョンを選びます。
3. `.docara/upgrades/<id>/` の下に独立した更新候補を作成します。
4. プロジェクトの隔離コピー上で、更新候補を使って `doctor`、`validate project`、エンジンの同期、本番ビルド、`verify-static` を実行します。
5. すべての入力ファイルのハッシュを再確認します。
6. 検証に成功した場合に限り、依存パッケージ、エンジン、検証済みビルドを置き換えます。

途中でエラーが発生した場合は、元の `composer.lock`、`vendor/`、エンジン、最後に検証したビルドがローカルで復元されます。Markdown、サンプル、アセット、設定、翻訳、Smart とデザインのソース、Framework のロックファイルは変更されません。

## 検証と確定した更新計画

```bash
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.6.0 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
```

`--to` に指定できるのは、安定版の完全なバージョン番号 `X.Y.Z` だけです。ブランチ、`dev`、
`latest`、範囲指定、プレリリースは受け付けません。バージョンは
現在のメジャーバージョンに属し、プロジェクトの Composer 制約を満たす必要があります。
`composer.json`、`composer.lock`、エンジン、コンテンツ、サンプル、アセット、設定、
Framework のロックファイル、以前の検証済みビルドのいずれかが変わると、計画は無効になります。

## ネットワークを使わないロールバック

```bash
php vendor/bin/docara upgrade --rollback=latest
# または apply の結果に表示された正確な rollback_id を指定します
php vendor/bin/docara upgrade --rollback=<id>
```

適用前に新旧両方の依存パッケージ一式をローカルに保存するため、ロールバックに Packagist などの外部サービスは必要ありません。適用後にランタイムが変更されている場合は、新しい作業を上書きしないよう自動ロールバックが停止します。

## 新しいメジャーバージョンへの移行

`upgrade` は現在のメジャーバージョン内でのみ動作します。メジャー更新は自動適用されません。たとえば Docara 2.x のプロジェクトで `upgrade --to=3.0.0` を指定すると `MAJOR_UPGRADE_REQUIRED` が返ります。下の[2.x から 3.0 への移行](#2-x-から-3-0-への移行)に従って手動で移行してください。

## 管理マニフェストがない旧プロジェクト

旧エンジンを自動で削除または移動することはありません。すでにドキュメントがあり、`.docara/engine` がないプロジェクトでは、一度だけプロジェクトローカルのランタイムを作成し、パッケージ管理下のエンジンを明示的に受け入れます。

```bash
composer require simai/docara:^3.0
php vendor/bin/docara capabilities --json
php vendor/bin/docara update --dry-run --adopt --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --verify --json
php vendor/bin/docara upgrade --check --json
```

`--apply` の前に dry-run の操作を確認します。受け入れで作成するのはパッケージが管理する `.docara/engine` だけです。Markdown、設定、サンプル、アセットは変更しません。受け入れ前に `upgrade` を実行すると、
`UPGRADE_ENGINE_ADOPTION_REQUIRED` と同じ手順が表示されます。受け入れ後は、
以降の互換更新を `upgrade` で実行できます。

## 低水準の `update`

`update` は、管理マニフェストを検証し、選択済みの正確なバージョンからパッケージ管理下の `.docara/engine` だけを同期するために使用します。
以下の手順で同期します。

```bash
php vendor/bin/docara update --verify --json
php vendor/bin/docara update --dry-run --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --rollback=latest
```

`update` は操作フラグを指定しないと `--verify` を実行します。Composer を起動せず、
依存関係のロックファイルも変更しません。
`.docara`、`vendor/`、`build_production` を手動で編集しないでください。`--dry-run` と
`--apply` はハッシュで固定された同じ計画を使用します。

`init --update` はこの手順の短縮形ではありません。このコマンドは無効で、
エラーとともに、`update --verify`、続いて
`--dry-run`、最後に明示的な `--apply` を実行する手順を表示します。

## 2.x から 3.0 への移行

Docara 3.0 は新しいメジャーバージョンです。2.x プロジェクトは次の手順で手動移行します。プロジェクトの Markdown、設定、翻訳、アセットは書き換えません。

### 変更点

#### Framework をパッケージに同梱

Docara 3.0 には公開リポジトリ `simai/ui` の固定リリース（同一コミットの `distr/` から Core、`distr/smart/` から Smart）と Composition Recipe のランタイムが含まれます。3.0.0～3.0.5 では `ui-82fc0ba882ba`、3.1.0～3.5.0 では `ui-25beeb814ae8`、
3.6.0～3.9.1 では `ui-32c7a64e4575`、
3.10.0～3.11.1 では `ui-7153f7a9c092`、
3.12.0～3.12.2 では `ui-c3015f76bcc2`、
3.13.0～3.13.1 では `ui-2a671352d67b`、
3.14.0～3.14.2 では `ui-b4a77681f0a7`、
3.14.3 では `ui-7fb26d395af2`、
3.15.0～3.17.0 では `ui-141822273efe`、
3.18.0～3.19.0 では `ui-dc9fc39aeb26`、
3.20.0 では `ui-73df5d1b4d4c`、
3.21.0～3.22.0 では `ui-da57c86bfa12`、
それ以降では `ui-23a7f858ed53` を使用します。ビルドのために
Framework の別コピーや以下の環境変数を用意する必要はありません。
`DOCARA_SIMAI_UI_ROOT` と `SIMAI_UI_ROOT` はビルド環境と
CI から削除できます。同じ Recipe 仕様を実装した別の配布物でビルドする場合にのみ、任意で指定します。

ビルドマシンには引き続き Node.js 20 以降が必要です。Recipe ランタイムの実行に使います。`node` が `PATH` にない場合は `DOCARA_NODE_BINARY` を指定してください。生成されたサイトは静的です。

#### プロジェクトの Framework ロックファイル

- Docara 2.18 付属のロックファイル `simai-framework.lock.json` は変更せず、パッケージのリリースでビルドできます。
- 以前の Smart リビジョンを指定するロックファイルでは、旧バージョンのポータブルな Smart コピーを使ってビルドします。パッケージ内のリリースを使うにはプロジェクトのロックファイルを同梱のものに置き換えます。`vendor/simai/docara/stubs/portable/simai-framework.lock.json`。

#### `sf-admin-menu` と `sf-table` コンポーネント

SIMAI Framework の無償リリースには `sf-admin-menu` と
`sf-table` が含まれなくなりました。これらは SIMAI の商用コンポーネントパッケージに移りました。使用しているページは
更新してください。たとえば `sf-table` を通常の [Markdown の表](/ja/authoring/markdown/#表)に置き換えられます。

#### 新しいプロジェクトとコマンドライン

- `docara init` は `--template=minimal|showcase` と `--lang=en|ru` を受け付けます。既定のテンプレートは英語の `minimal` です。ホーム、ページ執筆の説明、コンポーネントのページを用意し、言語は 1 つ、ルートに言語接頭辞はありません。コンポーネントカタログは `init . --template=showcase --lang=ru` で生成します。詳しくは[クイックスタート](/ja/start/quick-start/)を参照してください。
- 引数なしの `docara` と種類を省略した `docara list` はコマンド一覧、`docara --version` はバージョンを表示します。コマンドの詳細は [CLI リファレンス](/ja/reference/cli/)にあります。

#### ビルド結果

- 共通リソースは `<base_url>_docara/` に一度だけ公開し、`/ja/_docara/` などの言語接頭辞ごとに複製しません。
- Docara がページに書き込む組み込みの文言（スキーマリファレンスの表見出し、Atlas インデックスの本文、`internal_preview` の既定の見出し、テンプレート内のサンプルラベル）は、ページの言語に従います。対応する組み込みの文言がない言語では英語を使います。
- コンポーネントカタログのメタデータ（`_docara/component-catalog.json` の各項目の `metadata` フィールド）には Docara のバージョン `release` と、リリースタグへのリンク `source_url`、`history_url` が含まれます。`revision`、`author`、`changed_at` は削除されたため、これらを読み取る外部ツールは更新してください。

#### 要件

パッケージの `composer.json` には PHP 8.2 以降と拡張機能 `ctype`、`dom`、
`intl`、`json`、`libxml`、`mbstring` が指定されています。いずれかの拡張がなければ
Composer は Docara 3.0 をインストールしません。

### 移行手順

各ステップをプロジェクトのディレクトリで実行します。

#### 1. 現在の状態を保存する

```bash
git status --short
```

進行中の変更をコミットするか退避し、最後に検証した `build_production` を保存して元に戻せるようにします。

#### 2. Docara 3.0 をインストールする

```bash
composer require simai/docara:^3.0 -W
```

`-W` を付けると、Composer が Docara とその依存パッケージを一緒に更新できます。

#### 3. プロジェクトのエンジンを同期する

```bash
php vendor/bin/docara update --verify
php vendor/bin/docara update --dry-run
php vendor/bin/docara update --apply
```

`--verify` はファイルの管理元を検証し、`--dry-run` は実行する操作を表示します。
`--apply` はこの計画に従い、パッケージが管理する `.docara/engine` をアトミックに更新します。
コンテンツ、`docara.json`、セクションとページの設定は変更しません。管理マニフェストがない場合は、`--adopt` を指定して dry-run を行います。上記の[管理マニフェストがない旧プロジェクト](#管理マニフェストがない旧プロジェクト)を参照してください。

#### 4. Framework のロックファイルを確認する

`simai-framework.lock.json` の `runtime.pair_id` の値を調べます。

```bash
php -r 'echo json_decode(file_get_contents("simai-framework.lock.json"), true)["runtime"]["pair_id"], PHP_EOL;'
```

`ui-23a7f858ed53`（現行リリース）、`ui-da57c86bfa12`（Docara 3.21.0～3.22.0）、`ui-73df5d1b4d4c`（Docara 3.20.0）、`ui-dc9fc39aeb26`（3.18.0～3.19.0）、`ui-141822273efe`（3.15.0～3.17.0）、`ui-7fb26d395af2`（3.14.3）、`ui-b4a77681f0a7`（3.14.0～3.14.2）、`ui-2a671352d67b`（3.13.0～3.13.1）、`ui-c3015f76bcc2`（3.12.0～3.12.2）、`ui-7153f7a9c092`（3.10.0～3.11.1）、`ui-32c7a64e4575`（3.6.0～3.9.1）、`ui-25beeb814ae8`（3.1.0～3.5.0）、`ui-82fc0ba882ba`（3.0.0～3.0.5）、および
`ui-4f5e5067afeb-smart-7d932ed51408` (lock Docara 2.18)
この値のときはパッケージ内のリリースでビルドできます。それ以外の場合はロックファイルを置き換えます。

```bash
cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
```

#### 5. 削除されたコンポーネントを探す

```bash
grep -rn "sf-admin-menu\|sf-table" content
```

該当するページを修正します。

#### 6. Framework の環境変数を取り除く

ビルドのためだけに Framework のコピーを指していた `DOCARA_SIMAI_UI_ROOT` と `SIMAI_UI_ROOT` を、ビルド環境と CI から削除します。

#### 7. ビルドして検証する

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`http://127.0.0.1:8000` を開き、ホーム、子ページ、検索、テーマ切り替え、コンポーネントを含むページを確認します。その後、[ホスティングへの配置](/ja/build/hosting/)と[公開とロールバック](/ja/build/publish/)に従ってディレクトリを公開します。

3.x 内での互換更新には次のコマンドを使います。
`php vendor/bin/docara upgrade`.

## 関連項目

- [公開とロールバック](/ja/build/publish/)
- [更新のエラーコード](/ja/reference/errors/upgrade/)
- [upgrade コマンド](/ja/reference/cli/)
