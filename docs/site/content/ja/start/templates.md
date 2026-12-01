---
description: init の minimal、showcase、set テンプレート、生成ファイル、ビルド環境の要件、インストールの確認方法を説明します。
tags: [init, テンプレート, ひな形]
---

# テンプレートと実行環境

[クイックスタート](/ja/start/quick-start/)で使う `init` コマンドはテンプレートからプロジェクトを作成します。ここではテンプレートの選び方、生成されるファイル、ビルドに必要な環境を説明します。

## テンプレートを選ぶ

`init` の主なオプションは 2 つです。`--template`（`-t`）で
テンプレート、`--lang`（`-l`）でそのコンテンツの言語を指定します。既定は
`--template=minimal --lang=en` で、英語の小さなサイトを作成します。テンプレートは
最初の `init` で選択します（[クイックスタートのステップ 1](/ja/start/quick-start/#1-プロジェクトを作成する)）。作成済みのプロジェクトでは `init` を再実行できません。

```bash
# 小さな英語サイト（既定）
php vendor/bin/docara init .

# 同じサイトのロシア語版
php vendor/bin/docara init . --lang=ru

# コンポーネントカタログ、ランディングページ、階層化したガイド、Smart コンポーネントの例
php vendor/bin/docara init . --template=showcase --lang=ru

# ID が「view」の SIMAI Framework コンポーネントセットのサイト
php vendor/bin/docara init . --template=set --set=view --lang=ru
```

| テンプレート | 内容 | 言語 |
| --- | --- | --- |
| `minimal` | トップページ、執筆例（Markdown、コード、表、`:::example`）、コンポーネントのページ（アラート、ボタン、JSON コンポーネント `:::ui.button`） | `en`, `ru` |
| `showcase` | コンポーネントカタログ、ランディングページ、階層化したガイド、プロジェクトの Smart コンポーネントの例 | `ru` |
| `set` | SIMAI Framework コンポーネントセットのサイト。概要、導入、コンポーネント、デモ、変更履歴 | `en`, `ru` |

`showcase` テンプレートはロシア語のみです。
`--template=showcase --lang=en` を指定するとエラーの理由を表示し、ファイルを
書き込まずに終了します。

## コンポーネントセットのサイト

`set` は SIMAI Framework コンポーネントセット用のドキュメントです。各セットに共通の 5 セクションが次の順でメニューに並びます。

| セクション | ページ | 置き換える内容 |
| --- | --- | --- |
| 概要 | `index.md` | コンポーネントの一覧表とライセンス |
| 導入 | `connection.md` | リリース表。読み込み用のコードにはセット ID がすでに入っています |
| コンポーネント | `components/` | 例の `first-component.md` を実際の各コンポーネントのページに置き換える |
| デモ | `demos/` | コンポーネントを組み合わせた画面のページ |
| 変更履歴 | `changes.md` | セットのバージョンごとのセクション |

`--set` はセットの `set.json` にある ID です（例：`view`）。テンプレートはこの値を読み込み用の `data-sf-sets`、設定の
`SF_BOOT_CONFIG`、見出しに挿入します。`--set` を省略すると `my-set` が使われます。
大文字や空白を含む ID は `init` で拒否され、何も書き込まれません。4 種類のページ用ディレクトリの代わりに、`docara.authoring.json` でセクションの種類を定義しています。概要はランディングページ、コンポーネントと変更履歴はリファレンス、導入とデモは記事です。

各ページのフッターにセットのリリース情報を出すには、
`footer` 領域に `shell.set-passport` を配置し、セットのパッケージを
`simai-framework.lock.json` で固定します。[フッターにセット情報を表示する](/ja/settings/layout-and-regions/#フッターにコンポーネントセットの情報を表示する)を参照してください。

## ビルド環境

Docara は固定版の SIMAI Framework と Composition Recipe のランタイムを同梱します。Framework を別途用意したり、そのための環境変数を設定したりする必要はありません。

`node` コマンドで Node.js を起動できるようにします。別の場所にインストールしている場合は、自動検証や Docara の更新も含め、ビルド環境で `export DOCARA_NODE_BINARY=/path/to/node` を設定してください。

ビルドせずにインストールを確認するには、`capabilities` で Docara のバージョンと機能を、`doctor` でプロジェクトの契約の状態を確認します。

```bash
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
```

## 更新

`php vendor/bin/docara upgrade` で Docara を更新し、次のコマンドで以前の検証済みバージョンに戻せます。
`php vendor/bin/docara upgrade --rollback=latest`。仕組みと検証内容は
[Docara の更新](/ja/build/update/)を参照してください。

## テンプレートが作るファイル

`minimal` テンプレートに `--lang=ru` を指定すると次のファイルが生成されます。

```text
docara.json
docara.authoring.json
AGENTS.md
composer.json
composer.lock
vendor/
redirects.json
simai-framework.lock.json
assets/
contracts/
.docara/
  engine/
content/
  ru/
    section.json
    lang.json
    index.md
    index.page.json
    writing.md
    writing.page.json
    components.md
    components.page.json
    getting-started/
    how-to/
    reference/
    explanation/
```

`--lang=en` を選ぶとコンテンツは `content/en/` に置かれます。単一言語サイトなので、`/`、`/writing/`、`/components/` のように URL に言語の接頭辞は付けません。

4 つのディレクトリはチュートリアル、手順書、リファレンス、解説のためのひな形です。それぞれに含まれる短いサンプルを自分の内容に置き換えます。`docara.authoring.json` はページ種別の検証を有効にし、`AGENTS.md` は同じ規約を AI アシスタントに伝えます。詳細は[ページプロファイル](/ja/authoring/page-profiles/)を参照してください。

## 関連項目

- [プロジェクトファイル](/ja/start/project-files/)でファイルとディレクトリの役割を確認する
- [CLI コマンド](/ja/reference/cli/)で `init`、`capabilities`、`doctor` の全オプションを見る
