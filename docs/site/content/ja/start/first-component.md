---
description: 約 20 分で、scaffold コマンドからプロジェクトコンポーネントを作り、SIMAI Framework のクラスで外観を整えてページに追加します。
tags: [チュートリアル, プロジェクトコンポーネント, Smart, scaffold]
profile: tutorial
---

# チュートリアル：初めてのプロジェクトコンポーネント

既存のブロックで表現できない内容には、独自のコンポーネントを作成できます。ここでは見出しと本文を持つお知らせカードを作り、SIMAI Framework のクラスで外観を整えてトップページに配置します。所要時間は約 20 分です。

次の 6 ステップで進めます。

1. プロジェクトのコンポーネントの名前空間を宣言します。
2. テンプレートを生成するプランを作ります。
3. プランを適用します。
4. テンプレートの外観を整えます。
5. ページにコンポーネントを挿入します。
6. サイトをビルドして結果を確認します。

[クイックスタート](/ja/start/quick-start/)のプロジェクトを使用します。たとえば `php vendor/bin/docara init . --lang=en` で作成したものです。

## 1. 名前空間を宣言する

組み込みコンポーネントと区別するため、プロジェクト独自のコンポーネントには共通の名前を使います。`docara.json` に `smart` フィールドを追加します。

```json {title="docara.json"}
{
  "smart": { "namespace": "project" }
}
```

それ以外のフィールドはそのままにします。`ui` と `docara` は組み込みコンポーネントが使用しています。

## 2. 生成プランを作る

```bash
php vendor/bin/docara scaffold smart project.notice-card --dry-run
```

この段階ではファイルを書き込みません。作成予定のファイルを表示し、`plan_id` にプラン番号を返します。

```text
"plan_id": "3fe97af5…"
```

## 3. プランを適用する

プラン番号全体を渡します。

```bash
php vendor/bin/docara scaffold --apply=<plan_id>
```

次の 3 ファイルができます。

```text
smart/project.notice-card/
  manifest.json          定義：パラメーター、用途、アクセシビリティ
  view/default.json      既定のビュー
  template/default.php   HTML 出力用のテンプレート
```

`manifest.json` にはすでに必須パラメーター `title` と
`text` が定義されています。生成したファイルを検証します。

```bash
php vendor/bin/docara validate smart project.notice-card
```

応答のすべてのチェックに `PASS` が付いていることを確認してください。

## 4. テンプレートの外観を整える

テンプレートは `$props` でパラメーターを受け取り、HTML を出力します。次のファイルの内容を置き換えます。
`smart/project.notice-card/template/default.php`:

```php {title="smart/project.notice-card/template/default.php"}
<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = htmlspecialchars((string) ($props['text'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo '<aside data-docara-smart="project.notice-card" class="flex flex-col gap-1/2 p-2 radius-surface border bg-surface-page m-bottom-1">'
    . '<strong>' . $title . '</strong>'
    . '<p class="m-0">' . $text . '</p>'
    . '</aside>';
```

- `htmlspecialchars` はテキストをエスケープし、パラメーターを通じて別のマークアップが入り込むのを防ぎます。この処理は残してください。
- `flex`、`p-2`、`radius-surface`、`border`、`bg-surface-page` は SIMAI Framework のユーティリティです。Docara がスタイルを読み込み、明暗のテーマに合わせて色を調整します。

## 5. ページに追加する

`content/en/index.md` の末尾に追加します。

```markdown
:::project.notice-card
{"title":"新しいバージョン","text":"サービスを更新し、検索が速くなりました。"}
:::
```

パラメーターは `:::` の行の間に JSON で記述します。

## 6. ビルドして確認する

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`http://127.0.0.1:8000/` を開いてトップページの下までスクロールすると、枠内に「新しいバージョン」という見出しとその本文が表示されます。プレビューを終了するには次のキーを押します。
`Ctrl+C`.

次にパラメーターの検証を試します。呼び出しから
`"text"` を外して再度サイトをビルドすると、次のエラーで停止します。

```text
[PORTABLE_SMART_PROPS_INVALID] Portable Smart [project.notice-card] has invalid [props.text.required]. Source [content/en/index.md:38:1].
```

メッセージにはパラメーター名とページ内の行番号が表示されます。確認したら `"text"` を元に戻してください。

## うまくいかない場合

| メッセージ | 対処方法 |
| --- | --- |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | コンポーネント名が `docara.json` で定義した名前空間から始まっていません。ステップ 1 を確認し、`project.<名前>` の形式で記述します。 |
| `SCAFFOLD_PLAN_ID_INVALID` | `--apply` にプラン番号の一部しか渡されていません。`plan_id` をすべてコピーしてください。 |
| `SCAFFOLD_TARGET_EXISTS` | 同名のコンポーネントがすでに存在します。別の名前を使ってください。 |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | ページ内のコンポーネント名に誤りがあり、`smart/` に該当するコンポーネントがありません。 |

その他のコードは[開発者ツールのエラー](/ja/reference/errors/developer/)と[外観と拡張のエラー](/ja/reference/errors/extend/#プロジェクトのコンポーネント)を参照してください。

## 次のステップ

- `assets/` のスタイルやスクリプト、ビュー、プリセットなどは [Smart コンポーネント](/ja/development/smart-components/)で説明しています。
- 開発者や AI エージェントがプラン作成から検証まで進める手順は[開発者と AI エージェント向けの SDK](/ja/development/developer-sdk/)を参照してください。
- コンポーネントを埋め込み可能として宣言すると、[背景付きの帯](/ja/components/layout/surface/)にも配置できます。
