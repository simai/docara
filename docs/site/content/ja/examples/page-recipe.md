---
description: "SIMAI Framework のテンプレートを使い、HTML の生成前に設定値でヘッダーの種類を選ぶページを作成します。"
---

# ヘッダーを切り替えられるページテンプレート

テンプレートでページの構成を定義し、設定値で簡易ヘッダーと詳細ヘッダーのどちらを使うか選びます。以下の 2 ページは同じテンプレートファイルから生成し、設定値だけを変えています。

プログラムでページを組み立てる際に使う高度な機能です。通常のドキュメントページでは使う必要はありません。

## 簡易ヘッダー

::::example {src="/ja/demonstrator-recipes/compact/" label="結果"}
### inputs-compact.ja.json

:::code {src="../../../composition/inputs-compact.ja.json" lang=json highlight="5-7"}
:::

### header-compact.ja.json

:::code {src="../../../composition/header-compact.ja.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## 詳細ヘッダー

::::example {src="/ja/demonstrator-recipes/expanded/" label="結果"}
### inputs-expanded.ja.json

:::code {src="../../../composition/inputs-expanded.ja.json" lang=json highlight="5-7"}
:::

### header-expanded.ja.json

:::code {src="../../../composition/header-expanded.ja.json" lang=json}
:::

### recipe.json

:::code {src="../../../composition/recipe.json" lang=json highlight="13-21"}
:::
::::

## 仕組み

1. `recipe.json` はテンプレートです。ヘッダーには `headerMode` の値で選んだフラグメント、本文には `body` の値から取得したテキストを配置します。
2. 値のファイルでは `headerMode` に `compact` または `expanded` を指定します。他の設定は両ページで共通です。
3. ヘッダーは別々のファイルです。簡易版は見出しだけを表示します。詳細版では見出しの上にセクションと API バージョン、その下にリクエスト、期限、結果を通知するイベントの概要を表示します。
4. Docara のページは Markdown 冒頭の `composition_recipe` で使用するファイル群を指定します。サイトのビルド時に SIMAI Framework がページを生成するため、ブラウザーで組み立てる処理はありません。

:::code {src="../demonstrator-recipes/compact.md" lang=markdown highlight=4}
:::

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `headerMode` | ヘッダーの種類（`compact` または `expanded`） |
| `composition_recipe` | ページを組み立てるテンプレートファイル群 |

## 関連項目

- [ヘッダー、メニュー、目次](../regions-composed/)
- [ドキュメントページ](../preset-docs/)
