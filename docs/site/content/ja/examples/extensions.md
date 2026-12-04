---
description: "Docara を変更せずに独自の対話型コンポーネントを追加します。smart/ ディレクトリに定義、テンプレート、スクリプト、スタイルを配置します。"
---

# プロジェクト独自のコンポーネント

標準のブロックでは足りないときは、独自のコンポーネントを追加できます。この例にはインストールコマンド作成、料金計算、フッターリンクの 3 つがあります。いずれもサイトの `smart/` ディレクトリに配置するため、Docara 自体は変更しません。

::::example {src="/ja/project-demos/" label="結果"}
### ページの Markdown

:::code {src="../project-demos.md" lang=markdown highlight="13-15,21-23"}
:::

### manifest.json

:::code {src="../../../smart/project.install-builder/manifest.json" lang=json highlight="18-32"}
:::

### view/default.json

:::code {src="../../../smart/project.install-builder/view/default.json" lang=json}
:::

### template/default.php

:::code {src="../../../smart/project.install-builder/template/default.php" lang=php}
:::
::::

サンプルの画面で OS やバージョンを選び直すと、インストールコマンドがすぐに変わります。「コピー」ボタンでコピーできます。

## 仕組み

1. コンポーネントごとに `smart/` の下に `project.name` 形式のディレクトリを作ります。
2. `manifest.json` にはコンポーネントのパラメーター（`props`）、子要素の配置先（`slots`）、スタイルとスクリプトのファイルを記述します。
3. コードタブの基本ビュー `view/default.json` は SIMAI Framework のドロップダウン `ui.dropdown`、入力フィールド `ui.input`、チェックボックス `ui.checkbox` を組み合わせます。日本語のラベルは `view/ja.json` に指定し、日本語ページでは `"view":"ja"` で選択します。
4. `template/default.php` は Docara がビルド時に出力するマークアップです。`assets/` のスクリプトがブラウザーで動作を追加します。

ページからは SIMAI Framework のコンポーネントと同じ方法で呼び出せます。

:::code {src="../project-demos.md" lang=markdown lines="13-15"}
:::

## 変更できる項目

| ファイル | 変更できる内容 |
| --- | --- |
| `manifest.json` | コンポーネントのパラメーターと、使用を許可する子要素 |
| `view/ja.json` | 内部に置く要素と、それぞれのラベル |
| `template/default.php` | 要素を囲むマークアップ |
| `assets/*.css`, `assets/*.js` | ブラウザーでの表示と動作 |

サンプルのコンポーネントはネットワークにデータを送信しません。コマンド作成ツールは文字列を組み立て、料金計算ツールはブラウザー内で合計を計算します。

## 関連項目

- [SIMAI Framework コンポーネント](/ja/components/simai-framework/smart-ui/)
- [ページのフッター](../region-footer/)
