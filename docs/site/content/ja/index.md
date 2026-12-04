:::hero {space=6 layout=centered padding=2xl effect=text-flow}
# Markdown から作るドキュメントサイト

Docara は Markdown ファイルからメニュー、検索、多言語表示を備えた静的サイトを生成し、公開前にリンクを検証します。GitHub Pages をはじめ、静的ファイルを配信できるホスティングで動作します。

[始める](/ja/start/quick-start/)

[ドキュメント](/ja/start/)
:::

::::grid {space=7 columns=3 gap=4}
:::card
### コードと一緒に管理するドキュメント

```markdown
# クイックスタート
パッケージをインストールしてサイトを作成します。

1. composer require simai/docara
2. docara init .
```

記事はプロジェクトと一緒に置く Markdown ファイルです。ファイルを編集するとページに反映されます。GitHub に履歴を残し、コードと同じようにプルリクエストで変更できます。
:::

:::card
### そのまま配信できる静的サイト

:icon[check_circle]{scheme=success} サイトをビルド\
:icon[check_circle]{scheme=success} リンクと検索を検証\
:icon[check_circle]{scheme=success} GitHub Pages に公開

GitHub 上でビルドし、GitHub Pages や任意のホスティングに公開できます。配信するのはファイルだけなのでサーバー処理やデータベースは不要です。表示も速く、GitHub Pages なら無料で公開できます。
:::

:::card
### 組み合わせて使えるブロック

:badge[ステップ]{size=1} :badge[カード]{size=1} :badge[タブ]{size=1} :badge[図]{size=1} :badge[表]{size=1}
:badge[アラート]{size=1} :badge[ヒーロー]{size=1} :badge[カラム]{size=1} :badge[例]{size=1}

リファレンス、手順書、ランディングページをこれらのブロックで構成できます。
:::
::::

## 仕組み

::::grid {columns=3 gap=4}
:::card
### 1. Markdown を書く

```markdown
## インストール
ターミナルで実行します。
`composer require simai/docara`
```

ページは `docs/` ディレクトリのファイルです。ブロックも Markdown で記述します。たとえば `:::steps`、
`:::tabs`, `:::card`.
:::

:::card
### 2. GitHub に送る

```bash
git commit -m "インストール手順を追加"
git push
```

コードと同じように `git push` またはプルリクエストを使います。
:::

:::card
### 3. サイトが自動で更新される

```text
✓ ビルド   ✓ 検証   ✓ GitHub Pages
```

GitHub Actions がサイトをビルドして検証し、GitHub Pages に公開します。検証に失敗した場合は、これまでのサイトがそのまま残ります。
:::
::::

:::container {width=full space=7}
GitHub Actions 用のワークフローファイルは [CI でのビルド](/ja/build/ci/)にあります。
:::

## ページを構成するブロック

以下は操作できる例です。タブを切り替えると、元の Markdown を確認できます。

:::::tabs
### ステップ

::::example
```markdown
:::steps {current=2}
1. プロジェクトを作成します。
2. ページを追加します。
3. サイトを公開します。
:::
```
::::

### カード

::::example
```markdown
::::grid {columns=3}
:::card
#### Markdown

ページは見出しやリストを含む通常のテキストです。
:::

:::card
#### JSON

サイト、セクション、ページの設定を記述します。
:::

:::card
#### PHP

ビルドと検証を 1 つの Composer パッケージで実行できます。
:::
::::
```
::::

### タブ

::::example
````markdown
:::tabs
### Composer
```bash
composer require simai/docara:^3.0
```
### アーカイブ
アーカイブをダウンロードし、空のディレクトリに展開します。
### 結果
生成したサイトはビルド用ディレクトリに配置されます。
:::
````
::::

### コード

::::example
`````markdown
````php {title="config/site.php" highlight=3 numbers}
return [
    'name' => 'Docara',
    'locale' => 'ru',
];
````
`````
::::

### ターミナル

::::example
`````markdown
````bash {layout=terminal}
composer require simai/docara:^3.0
php vendor/bin/docara init .
php vendor/bin/docara build production
````
`````
::::

### ファイルツリー

::::example
```markdown
:::tree
- content
  - ru
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
::::

### ダイアグラム

::::example
```markdown
:::diagram {title="ドキュメントページの公開" label="Markdown の下書きをビルドします。検証に成功すれば公開し、失敗した場合は修正して再度ビルドします。"}
flowchart LR
  draft["Markdown の下書き"] --> build("サイトをビルド")
  build --> check{"検証に成功したか"}
  check -->|はい| publish["公開"]
  check -->|いいえ| fix["エラーを修正"]
  fix --> build
:::
```
::::

### 折りたたみブロック

::::example
```markdown
:::details
#### ビルドが停止したらどうすればよいですか？

Docara はエラーコード、ファイル、修正内容を表示します。ファイルを修正して
もう一度ビルドしてください。
:::
```
::::

### アラート

::::example
```markdown
:::alert {type=info}
#### 補足情報

通常の手順で続けてください。
:::
```
::::
:::::

## チームや大規模なプロジェクト向けの機能

::::grid {space=7 columns=3 gap=2}
:::card
:icon[translate]{size=2 container=square variant=tonal scheme=primary}

#### [多言語対応](/ja/authoring/multilingual-site/)

言語ごとにディレクトリを分けます。Docara は原文の更新後に古くなった翻訳を検出し、最新のページだけを公開できます。
:::

:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [サーバー不要の検索](/ja/settings/search/)

インデックスはサイトと一緒にビルドします。検索は読み手のブラウザーで処理され、検索語は外部に送信されません。
:::

:::card
:icon[dark_mode]{size=2 container=square variant=tonal scheme=primary}

#### [読みやすさの調整](/ja/settings/reader-preferences/)

明暗のテーマ、文字サイズ、本文幅を読み手が選べます。
:::

:::card
:icon[fact_check]{size=2 container=square variant=tonal scheme=primary}

#### [公開前の検証](/ja/build/verify/)

公開前にリンク、ファイル、検索を検証します。問題があれば公開しません。
:::

:::card
:icon[package_2]{size=2 container=square variant=tonal scheme=primary}

#### [Composer でのインストール](/ja/build/update/)

`simai/docara` は通常の PHP パッケージで、バージョンは `composer.lock` に固定します。更新はコマンド 1 つで実行でき、失敗時には以前のバージョンを自動で復元します。
:::

:::card
:icon[menu_book]{size=2 container=square variant=tonal scheme=primary}

#### [詳しいドキュメント](/ja/start/)

各ブロックの実例、すべての設定、ビルドと公開の手順を確認できます。
:::
::::

## AI エージェントでも利用可能

Docara は AI なしでも使えます。Claude Code や Codex で作業する場合は Docara スキルを追加してください。エージェントがブロックとサイトの規則に従い、ビルドして結果を確認できるようになります。

::::grid {columns=3 gap=2}
:::card
:icon[language]{size=2 container=square variant=tonal scheme=primary}

#### ページを翻訳する

エージェントが翻訳し、Docara がページの構造と原文に対する更新状況を確認します。
:::

:::card
:icon[drive_file_move]{size=2 container=square variant=tonal scheme=primary}

#### 既存の資料を移行する

README、`docs/` ディレクトリ、メモから、メニューと検索のある Docara ページを作成します。
:::

:::card
:icon[edit_note]{size=2 container=square variant=tonal scheme=primary}

#### 説明をもとにページを作る

「OS ごとにタブを分けたインストール手順のページを追加して」と指示すると、エージェントが既存のブロックを組み合わせて作成します。
:::
::::

:::container {width=full space=7}
[スキルの導入方法](/ja/start/ai-agent/)を参照してください。ビルドと検証はエージェントに任せ、公開するかどうかは自分で決められます。
:::

## よくある質問

:::details {layout=lines}
### サーバーやデータベースは必要ですか？

いいえ。生成されるのは HTML、CSS、JavaScript からなる静的サイトです。PHP 8.2 以上、Composer、Node.js 20 以上が必要なのは、ローカル環境や GitHub Actions など、ビルドを行う場所だけです。
:::

:::details {layout=lines}
### ドキュメント以外のページも作れますか？

はい。同じブロックでランディングページ、製品ページ、作例集も作れます。トップページには `landing` テンプレートを利用できます。
:::

:::details {layout=lines}
### Docara の更新方法は？

`php vendor/bin/docara upgrade` を実行します。Docara は別のディレクトリで新しいバージョンのサイトをビルド、検証してから以前の版と入れ替えます。失敗した場合は以前の版が残ります。
:::

:::details {layout=lines}
### AI の利用は必須ですか？

いいえ。通常のコマンドとファイル編集だけで作業できます。AI エージェント用のスキルは任意です。
:::

:::details {space=7 layout=lines}
### VitePress や Docusaurus との違いは何ですか？

Docara は通常の PHP パッケージとして Composer でインストールします。npm でのインストールは不要です。検索、公開前のリンク検証、翻訳の更新管理を備えています。
:::

:::surface {width=full tone=muted padding=xl space=0}
## 一言の指示、または 3 つのコマンドから始める

エージェントに依頼するか、自分で Docara をインストールしてください。ローカル環境でも GitHub Actions でもビルドできます。

:button[エージェントに依頼する]{href=/ja/start/ai-agent/} :button[クイックスタート]{href=/ja/start/quick-start/ variant=outline scheme=on-surface}
:::
