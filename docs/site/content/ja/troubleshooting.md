# トラブルシューティング

症状に合う項目を探し、ソースの Markdown または JSON を修正してからビルドし直します。`build_local` と `build_production` の中のファイルは、次回のビルドで置き換えられます。

ビルドやコマンドで次のような角括弧付きのコードが表示された場合は、
`[FRONT_MATTER_KEY_UNKNOWN]` などのコードを
[エラーコード一覧](/ja/reference/errors/)で検索すると、原因と対処法がわかります。

## Composer が 3.x を見つけられない

`Root composer.json requires simai/docara ^3.0, found simai/docara[... v2.18.2] but it does not match the constraint` というメッセージは、Composer が 2.x しか認識していないことを示します。Docara 3.x は Packagist で公開されています。通常は Composer のメタデータキャッシュが古いか、`composer.json` の `repositories` が古いリポジトリを指しています。その設定を削除し、キャッシュを消去してインストールをやり直します。

```bash
composer clear-cache
composer require simai/docara:^3.0
```

## Composer が PHP 拡張を要求する

`simai/docara requires ext-intl * -> it is missing from your system` のようなメッセージは、PHP に必要な拡張がないことを示します。Docara が使用する拡張は `ctype`、
`dom`、`intl`、`json`、`libxml`、`mbstring` です。
`php -v` が起動する PHP のバージョンに合わせて拡張をインストールし、`php -m` で確認します。

## `init` がプロジェクトを作成できない

`Initialization requires an empty target directory` は、ディレクトリ内に
すでにファイルがあることを示します。`init` は、空のディレクトリか、
`composer require` の実行後に `composer.json`、`composer.lock`、`vendor/` だけがあるディレクトリで使用できます。
管理用の `.git/`、`.gitignore`、`.gitattributes`、`.DS_Store` があっても構いません。新しいディレクトリを使うか、無関係なファイルを別の場所に移してください。

`Detected an existing Docara project` は、プロジェクトを作成済みであることを示します。
管理用ファイルの更新には `docara update`、新しい Docara バージョンへの移行には `docara upgrade` を使用します（[Docara の更新](/ja/build/update/)を参照）。

## ビルド時に Node.js が見つからない

`COMPOSITION_RECIPE_RUNTIME_REQUIRED` は、`node` コマンドが見つからないことを示します。ビルドでは Node.js 20 以降で SIMAI Framework のページ構成コードを実行します。Node.js をインストールするか、実行ファイルのパスを指定します。

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

完成したサイトには Node.js は不要です。ビルドを実行するマシンにのみ必要です。

## JSON の検証でビルドが停止する

エラーメッセージでファイル名、JSON Pointer、次のコードを確認します。
`SCHEMA_VALIDATION_FAILED`.

1. カンマ、引用符、値の型を確認します。
2. [スキーマリファレンス](/ja/reference/schemas/)とフィールドを照合します。
3. 未知のフィールドは将来用に残さず削除します。
4. `php vendor/bin/docara build local` をもう一度実行します。

セクションの設定を変えた場合は最も近い `section.json` を、単一ページの設定を変えた場合は隣にある `<page>.page.json` を確認します。

`SECTION_DESCRIPTOR_LEGACY_NAME` は、古いファイル名
`_section.json` が見つかったことを示します。エラーで示されたファイル名を `section.json` に変更してください。
両方の名前を残すことはできません。正式な名前は `section.json` だけです。他のファイル検証コードは[共通のエラーコード](/ja/reference/errors/#共通のコード)にあります。

## ページにスタイルが適用されない

`file://` で HTML を直接開かず、HTTP プレビューを起動します。

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

開発者ツールのネットワークタブで、固定コミットの Core CSS/JS とローカルの `_docara/framework` が読み込まれることを確認します。ServBay などのサーバーでは、ドキュメントルートをプロジェクトのソースディレクトリではなく `build_local` または `build_production` に設定します。

## 変更後も以前のページが表示される

`--no-build` は既存のビルド結果をそのまま表示するオプションです。
`Ctrl+C` でプレビューを止め、このオプションを外して `serve` を起動します。

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

出力先を消去するか尋ねられて許可しなかった場合、プレビューは起動しません。古いビルドを新しいものとして表示するのを防ぐためです。

## ネストしたルートやコンポーネントが 404 を返す

ローカルでは `docara serve` を使います。組み込みの読み取り専用ルーターは、読みやすい URL と、次のようなドット付きの識別子を扱えます。
`/components/blocks/alert/`.

外部サーバーでは、ディレクトリに対して通常どおり `index.html` を返すように設定します。URL を PHP に書き換えたり、Markdown ソースに転送したりする必要はありません。

## コンポーネントが拒否される

[コンポーネントリファレンス](/ja/components/)を開き、正確な識別子を探します。

- `supported` には使用可能な呼び出しと実際に動作する例があります。
- 未対応の項目には、理由、安全な代替手段、採用条件が表示されます。
- 未定義の prop は削除します。
- `FRAMEWORK_PROP_MANAGED` は、Docara が計算するフィールドであることを示します。
- `FRAMEWORK_COMPONENT_UNSUPPORTED` を似たカスタム要素で回避することはできません。

コンポーネントとそのパラメーターに関するコードは、[コンポーネントとパラメーター](/ja/reference/errors/content/#コンポーネントとそのパラメータ)に掲載しています。

対応するコンポーネントの正確な構文は、それぞれの自動生成ページで確認してください。旧バージョンで手動作成したルートには掲載していません。

## 検索でページが見つからない

継承した設定の最終値を確認します。

```json
{
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

変更したらサイトをビルドし直します。`search.enabled` はサイトの検索機能全体を有効にし、`search.indexed: false` は個別のページをインデックスから除外します。

## `verify-static` がリンク切れを報告する

元の Markdown のリンクを修正し、本番用ビルドをやり直します。

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

本文のリンクには最終的なルート `/section/page/` を使用します。ソースのパス
`page.md` は使用しません。`#fragment` 付きのリンクでは、ビルド後に見出しの実際の `id` を
確認します。レポートの `@...` の意味については[ビルドの検証](/ja/reference/errors/verify-static/)を参照してください。

## テーマの色が混在する

Markdown に独自の `theme-light` や `theme-dark` クラスを追加しないでください。読書設定でテーマを選び、ユーザー設定をリセットし、`system` モードを確認します。UI の色は固定値を指定せず、SIMAI Framework のトークンを使います。

## プレビューのポートが使用中

`Ctrl+C` で以前のプロセスを停止するか、別のポートを指定します。

```bash
php vendor/bin/docara serve local --host=localhost --port=8010
```

既存サイトを移す場合は、[サイト移行の手順](/ja/migration/)を参照してください。
