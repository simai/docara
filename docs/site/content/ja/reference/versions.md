---
description: "Docara のバージョン番号の読み方、メジャー・マイナー・パッチで変わる点、変更履歴、非推奨の名前の確認方法、更新手順を説明します。"
tags: [versions, changelog, update, deprecated]
---

# バージョンと変更履歴

Docara は[セマンティック バージョニング](https://semver.org/lang/ja/)に従います。バージョン番号は `major.minor.patch` の形式で表します。例：`3.10.0`。

| 番号の種類 | 変更内容 | プロジェクトの修正 |
| --- | --- | --- |
| patch: `3.10.0` → `3.10.1` | 不具合の修正 | 不要 |
| minor: `3.9` → `3.10` | コンポーネント、パラメーター、コマンドの追加。古い名前は引き続き使えますが、警告が表示されます。 | 不要。次のマイナーバージョンに更新する前に警告を解消してください。 |
| major: `2.x` → `3.0` | 従来のプロジェクトと互換性のない変更 | 必要。移行手順に従ってください。 |

エラーコードはバージョンが変わっても同じなので、コードを手がかりに調べた対処方法は更新後も使えます。

## 変更履歴

各バージョンの変更内容は、Docara リポジトリの [CHANGELOG.md](https://github.com/simai/docara/blob/main/CHANGELOG.md) に英語で記載されています。「Added」（追加）、「Changed」（変更）、「Fixed」（修正）、「Deprecated」（非推奨）に分かれており、[Releases](https://github.com/simai/docara/releases) の各リリースの説明にも同じ内容が掲載されます。先頭の「Unreleased」は次のリリースに入る変更です。

プロジェクトにインストールされているバージョンは、`composer.lock` または次のコマンドで確認できます。

```bash
composer show simai/docara
```

## 非推奨の名前

パラメーター名や値が置き換わっても、以前の名前や値は次のマイナーバージョンまでは使えます。ビルドは続行され、古い名前の使用件数が1行で表示されます。`docara validate page <パス>` を実行すると、該当箇所と置き換え先が診断コード `MARKDOWN_PARAMETER_DEPRECATED` とともに表示されます。一覧は[非推奨のパラメーター名](/ja/start/component-model/#устаревшие-имена-параметров)を参照してください。

新しいマイナーバージョンに更新する前に、次のコマンドで警告が残っていないことを確認してください。

```bash
php vendor/bin/docara build production
```

## 更新方法

同じメジャーバージョン内では、`docara upgrade` が新しいバージョンを選び、プロジェクトのコピーでサイトをビルドして検証します。検証に成功した場合にのみファイルを置き換えます。メジャーバージョンをまたぐ移行は手動で行います。どちらの手順も [Docara の更新](/ja/build/update/)を参照してください。

## 関連項目

- [Docara の更新](/ja/build/update/)
- [エラーコード](/ja/reference/errors/)
- [コマンド](/ja/reference/cli/)
