---
description: AI エージェントに Docara スキルを追加し、新規サイトの作成、文書の移行、編集、検証、公開準備を依頼する方法を説明します。
tags: [ai, ai-agent, スキル, skill, claude, codex]
---

# AI エージェントを使う

Docara スキルを追加すると、AI エージェントがプロジェクトの作成、執筆、コンポーネントの追加、ビルド、検証を行えます。プロジェクトのディレクトリで動くエージェントに、普段の言葉で依頼してください。スキルは Apache 2.0 ライセンスで公開されており、Docara 以外の専用ツールは必要ありません。

## インストール

スキルは Docara パッケージに同梱されています。`composer require simai/docara` を実行すると、プロジェクトの `vendor/simai/docara/skills/docara` ディレクトリに配置されます。プロジェクトのルートからシンボリックリンクを作成すれば、`composer update` のたびにスキルも Docara と一緒に更新されます。

```bash
# Claude Code（すべてのプロジェクト用）
mkdir -p ~/.claude/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.claude/skills/docara
# Claude Code（このプロジェクトのみ）
mkdir -p .claude/skills
ln -s ../../vendor/simai/docara/skills/docara .claude/skills/docara
# Codex
mkdir -p ~/.codex/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.codex/skills/docara
```

[Agent Skills](https://agentskills.io/specification) 形式に対応した他のエージェントでも使えます。格納先はエージェントのドキュメントを参照してください。ビルドには手作業の場合と同じ [PHP、Composer、Node.js](/ja/start/templates/) が必要です。

## 依頼できる作業

プロジェクトに `docara.json` がある場合や、依頼で Docara に言及した場合、エージェントがスキルを選択します。依頼の例を示します。

- 「このライブラリのドキュメントサイトを日本語と英語で作ってください」
- 「`docs/` ディレクトリのドキュメントを Docara に移し、メニューも設定してください」
- 「OS ごとにタブを分けたインストール手順のページを追加してください」
- 「Docara を最新版に更新して、サイトをビルドできることを確認してください」
- 「ビルドエラーの原因を調べて修正してください」

スキルはプロジェクトにインストールされている Docara のバージョンに従います。
`docara capabilities --json` を確認し、そのバージョンにないコマンドは使いません。
作業後、エージェントは変更内容と実行した検証を報告します。

## 公開

エージェントはサイトをビルドし、`verify-static` を実行してローカルアドレスで結果を表示します。完成した `build_production/` は通常のディレクトリで、[任意の静的ホスティング](/ja/build/publish/)に配置できます。スキルが自動で本番に公開することはありません。アクセス権、バックアップ、公開の判断はサイト管理者が扱います。

## AGENTS.md ファイル

`init` は新規プロジェクトに `AGENTS.md` を配置します。スキルを使わないエージェントでも、ページの規約と
検証コマンドを確認できます。スキルは設定、コンポーネント、更新、エラー対応などを補います。

## 関連項目

- [クイックスタート](/ja/start/quick-start/)で同じ作業を手動で行う
- [Developer SDK](/ja/development/developer-sdk/)で JSON 出力コマンドとエージェント向け MCP サーバーを使う
- [ドキュメントの品質](/ja/authoring/documentation-quality/)でエージェントが書いた内容を確認する
