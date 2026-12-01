---
title: "SIMAI Framework の ui.* コンポーネント"
description: "SIMAI Framework のボタン、アラート、バッジ、タグ、ツールチップ、アバター、進捗バー、リンクカード、コピーボタンを紹介します。ロックファイルで有効にし、Markdown から呼び出す方法を説明します。"
tags: [smart, ui, framework, sf-button, sf-alert, sf-badge, sf-tag, sf-tooltip, sf-avatar, sf-progress-bar, sf-reference-link, sf-button-copy]
---

# SIMAI Framework の ui.* コンポーネント

Smart コンポーネント `ui.*` は、ボタン、アラート、入力欄など SIMAI Framework が提供する UI 部品です。Markdown では
`:::ui.名前` ブロックに JSON でパラメーターを渡します。Docara はビルド時にパラメーターをコンポーネントの
定義と照合します。ブラウザーでは SIMAI Framework を使う他の製品と同じように動作します。

通常の Docara コンポーネントとは、次のように使い分けます。

- [アラート](/ja/components/blocks/alert/) `:::alert` などの通常のコンポーネントは Markdown で記述でき、ほとんどのページに適しています。
- Smart コンポーネントは Framework の定義どおりにパラメーターを受け取ります。読み込み中のボタンや、見出しと補足文付きのアラートなど、Framework の UI 部品そのものを表示したい場合に使います。

## サイトでコンポーネントを許可する仕組み

サイトから呼び出せるのは、次のファイルに記載した Smart コンポーネントだけです。
`docara.json` の隣にある `simai-framework.lock.json` の `manifests` セクションに、
各コンポーネントの提供元、厳密なバージョン、定義のチェックサム、静的サイトでの制約を記録します。

```json
{
  "manifests": {
    "ui.button": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "235e049d…"
    },
    "ui.alert": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "056329bb…",
      "consumer_policy": {
        "blocked": [
          {"prop": "closable", "value": true, "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"},
          {"prop": "type", "value": "success", "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"}
        ]
      }
    }
  }
}
```

`docara init` がこのファイルを作成し、Docara の更新では変更しません。ビルドは同梱のコンポーネント定義とチェックサムを照合します。ロックファイルに記載がない場合や定義が一致しない場合はビルドが停止します。このサイトのロックファイルが許可するのは、
`ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`,
`ui.progress-bar`、`ui.reference-link`、`ui.button-copy`
など、新規プロジェクトと同じ部品です。各項目は [Framework のロックファイル](/ja/reference/framework-lock/)を参照してください。

## ボタン ui.button

```markdown
:::ui.button
{"preset":"primary","text":"続ける","aria-label":"設定を続ける"}
:::
```

表示結果：

:::ui.button
{"preset":"primary","text":"続ける","aria-label":"設定を続ける"}
:::

`preset` は外観のプリセットを選びます。指定できるのは `primary`、`secondary`、`tonal_on_surface`、
`outline`、`outline_on_surface`、`link`、`link_on_surface`、`on_surface` です。
その他のパラメーター：

| パラメーター | 値 |
| --- | --- |
| `text` | ボタンの表示テキスト。120 文字まで |
| `aria-label` | スクリーンリーダー用のラベル。120 文字まで |
| `size` | `1/3`、`1/2`、`1`、`2`、`3` |
| `loading` | `true` で読み込み中の状態を表示 |
| `disabled` | `true` でボタンを無効化 |
| `native-type` | `button`、`submit`、`reset` |

:::ui.button
{"preset":"outline","text":"保存中","loading":true,"disabled":true,"native-type":"button","aria-label":"変更を保存しています"}
:::

`ui.button` は画面内の操作を実行するボタンです。別のページに移動するには、
[ボタン風リンク](/ja/components/inline/button/)
`:button[...]` または [cta ブロック](/ja/components/layout/landing-blocks/#cta-アクションボタン)を使います。

## アラート ui.alert

```markdown
:::ui.alert
{"type":"info","variant":"default","title":"ビルド時にパラメーターを検証します","supporting-text":"不明なパラメーターや値を検出すると、公開前にビルドが停止します。","closable":false,"aria-label":"ビルド時にパラメーターを検証します"}
:::
```

表示結果：

:::ui.alert
{"type":"info","variant":"default","title":"ビルド時にパラメーターを検証します","supporting-text":"不明なパラメーターや値を検出すると、公開前にビルドが停止します。","closable":false,"aria-label":"ビルド時にパラメーターを検証します"}
:::

| パラメーター | 値 |
| --- | --- |
| `type` | `clear`、`info`、`warning`、`danger` |
| `variant` | `default`、`flat`、`outlined` |
| `title` | 見出し。160 文字まで |
| `supporting-text` | 補足テキスト。500 文字まで |
| `closable` | `false` のみ。静的サイト上ではアラートを閉じられません |
| `aria-label` | スクリーンリーダー用のラベル |

:::ui.alert
{"type":"warning","variant":"outlined","title":"カタログのアドレスを確認してください","supporting-text":"外部アドレスはブランチではなく特定のコミットに固定してください。","closable":false,"aria-label":"カタログのアドレスを確認してください"}
:::

このサイトのロックファイルでは `type=success` と `closable=true` を禁止しています。静的サイトでは
これらの動作をサポートできないため、指定すると
`FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` でビルドが停止します。`id` の識別子は Docara が
自動的に設定します。

## バッジ ui.badge

状態、種類、数などを示す短いラベルです。

```markdown
:::ui.badge
{"text":"支払い済み","status":"success"}
:::
```

表示結果：

:::ui.badge
{"text":"支払い済み","status":"success"}
:::

| パラメーター | 値 |
| --- | --- |
| `text` | 表示テキスト。80 文字まで |
| `status` | `info`、`success`、`warning`、`error` から、バッジが伝える意味を選びます |
| `appearance` | `tonal`（既定）、`outline`、`main`。`main` は状態 `error` のカウンター専用 |
| `scheme` | `neutral`、`primary`、`secondary`、`tertiary`、`on-surface` |
| `size` | `1/3`（既定）、`1/2`、`1` |
| `line` | `1/2`、`1`、`2`、`text` から行の高さを指定。本文や表の行の高さがバッジによって変わるのを防ぎます |
| `activity` | 進行状況。`running`、`waiting`、`done`、`stopped`、`failed`、`paused`、`queued` から選びます。ページの言語に合った語とアイコンを自動で表示します |
| `icon`, `icon-position` | アイコン名と位置（`start` または `end`） |
| `icon-only` | `true` はアイコンだけを表示し、スクリーンリーダーにはテキストも提供 |
| `tight` | `true` は密な配置のため余白を縮小 |
| `aria-label` | スクリーンリーダー用のラベル。120 文字まで |

:::ui.badge
{"text":"PHP 8.4","appearance":"outline","scheme":"on-surface","size":"1/2"}
:::

:::ui.badge
{"activity":"running"}
:::

本文の行内には、Docara の[バッジ](/ja/components/inline/badge/) `:badge[...]` が便利です。

## タグ ui.tag

短い語でコンテンツに印を付けます。`checkbox` はフィルターの切り替えとして動作し、押すと選択と解除を切り替えます。

```markdown
:::ui.tag
{"text":"コンポーネント","kind":"checkbox","count":"12"}
:::
```

表示結果：

:::ui.tag
{"text":"コンポーネント","kind":"checkbox","count":"12"}
:::

| パラメーター | 値 |
| --- | --- |
| `text` | 表示テキスト。80 文字まで |
| `kind` | `default`（既定）はラベルのみ。`checkbox` は切り替え可能 |
| `status` | `info`、`success`、`warning`、`error` |
| `appearance` | `default`、`outline`、`ghost` |
| `size` | `1/3`、`1/2`（既定）、`1`、`2`、`3` |
| `height` | `low`、`default`、`high`、`highest` |
| `inline` | `true` は他の要素の行内にタグを配置 |
| `count` | ラベルの後に置く数。例：`12`、`99+` |
| `disabled` | `true` はタグを無効化 |
| `aria-label` | スクリーンリーダー用のラベル |

:::ui.tag
{"text":"PHP 8.4","appearance":"outline"}
:::

閉じるボタンで削除するタグや、メニューを開くタグは、静的サイト側で操作を処理できません。Docara はこれらを受け付けません。

## ツールチップ ui.tooltip

Framework のツールチップの吹き出し本体です。短いテキスト、補足行、ショートカットキーを表示できます。ここでは通常ツールチップを表示する対象の要素を置かず、吹き出しだけを示します。

```markdown
:::ui.tooltip
{"text":"アドレスをコピー","shortcut":"mod+c","arrow":"top-center"}
:::
```

表示結果：

:::ui.tooltip
{"text":"アドレスをコピー","shortcut":"mod+c","arrow":"top-center"}
:::

| パラメーター | 値 |
| --- | --- |
| `text` | 主なテキスト。160 文字まで |
| `supporting-text` | 2 行目。300 文字まで |
| `shortcut` | ショートカットキー。例：`mod+c`、`shift+/` |
| `appearance` | `dark`（既定）または `light` |
| `arrow` | 吹き出しの突起の位置。`none`（既定）、`top-center`、`bottom-center`、`inline-start`、`inline-end`、`bottom-inline-start`、`bottom-inline-end` |

SIMAI Framework のツールチップはすべて同じサイズです。`size` パラメーターを指定するとビルドが停止し、次のコードが表示されます。
`FRAMEWORK_PROP_UNKNOWN`.

:::ui.tooltip
{"text":"下書き","supporting-text":"このページは自分だけが閲覧できます。","appearance":"light","arrow":"inline-start"}
:::

## アバター ui.avatar

人や組織を、名前から作るイニシャルまたはアイコンで表します。隅に状態を示す印を付けられます。

```markdown
:::ui.avatar
{"heading":"山田 花子","hue":"auto","status":"online"}
:::
```

表示結果：

:::ui.avatar
{"heading":"山田 花子","hue":"auto","status":"online"}
:::

| パラメーター | 値 |
| --- | --- |
| `heading` | イニシャルとスクリーンリーダー用のラベルに使う名前 |
| `text` | 名前から作る代わりに表示する任意のイニシャル。8 文字まで |
| `icon` | イニシャルの代わりのアイコン。ボットやサービスなどに使用 |
| `size` | `1/4`、`1/3`、`1/2`、`1`（既定）、`2`、`3` |
| `shape` | `circle`（既定）は人物、`square` は組織、プロジェクト、グループ |
| `hue` | イニシャルの色。`auto` は名前から選択。`red`、`teal`、`indigo` などの色名も指定可能 |
| `status` | 隅の印。`online`、`away`、`offline`、`company`、`verified`、`none` |
| `badge-count`, `badge-dot` | アバターに表示するカウンターまたは点 |
| `line` | `1/2`、`1`、`2` から選ぶ行の高さ。本文の横にアバターを置く場合に使用 |
| `aria-label` | スクリーンリーダー用のラベル |

:::ui.avatar
{"heading":"ドキュメントチーム","shape":"square","hue":"indigo","status":"verified"}
:::

## 進捗バー ui.progress-bar

作業の完了率や、ディスク容量など既知の容量に対する使用率を表示します。

```markdown
:::ui.progress-bar
{"value":40,"label":"読み込み","text-position":"top"}
:::
```

表示結果：

:::ui.progress-bar
{"value":40,"label":"読み込み","text-position":"top"}
:::

| パラメーター | 値 |
| --- | --- |
| `value` | 完了した割合。0～100 のパーセンテージ |
| `label` | 実行している作業のラベル |
| `value-text` | スクリーンリーダー用の値の説明。例：「8 ファイル中 3 ファイル」 |
| `text-position` | 割合の表示位置。`none`（既定）、`top` はバーの上、`inline-end` は行末 |
| `status` | 色。空の場合はテーマのプライマリ色。`neutral`、`info`、`success`、`warning`、`error` も指定可能 |
| `warning-at`, `error-at` | 割合のしきい値。到達すると自動で警告またはエラーに切り替わります |
| `indeterminate` | 処理中で総量が不明な状態。バーの中を短い線が移動します |
| `paused` | 一時停止中 |
| `meter` | 作業の進捗ではなく容量の使用率を示す設定。ディスクや割り当て量などに使用 |
| `inline` | 行末に置く短いバー。表のセルなどで `meter` と併用します |
| `size` | `1/3`、`1/2`、`1`（既定）、`2`、`3` |
| `aria-label` | スクリーンリーダー用のラベル |

:::ui.progress-bar
{"value":83,"label":"ディスク","meter":true,"warning-at":80,"error-at":95,"text-position":"top"}
:::

:::ui.progress-bar
{"label":"準備中","indeterminate":true}
:::

## リンクカード ui.reference-link

ページへのリンクを、名前、短い補足、種類を示すアイコンとともに表示します。本文のリンクより目立たせたい場合に使います。

```markdown
:::ui.reference-link
{"label":"コンポーネントモデル","href":"/ja/start/component-model/","text":"はじめに"}
:::
```

表示結果：

:::ui.reference-link
{"label":"コンポーネントモデル","href":"/ja/start/component-model/","text":"はじめに"}
:::

| パラメーター | 値 |
| --- | --- |
| `label` | リンクの名前 |
| `href` | リンク先。サイト内のアドレス（`/…`、`./…`、`#…`）または外部の `https://…` アドレス |
| `text` | 名前に添える短い補足。セクション、出典、番号など |
| `appearance` | `card`（既定）は独立したカード、`inline` は本文の行内リンク、`plain` は独立した行に置くリンク |
| `icon` | 名前の前のアイコン。省略するとカードに矢印を表示 |
| `target` | `_self`（既定）または新しいタブを開く `_blank` |
| `state` | ページを利用できない状態。`missing` は削除済み、`forbidden` はアクセス不可で、リンクは無効になります |
| `disabled` | リンクを無効化 |
| `size`, `line` | `1/2`、`1`、`2` から選ぶフォームフィールドのサイズまたは行の高さ。表のセルなどに使用 |
| `aria-label` | スクリーンリーダー用のラベル |

:::ui.reference-link
{"label":"以前のページ","state":"missing"}
:::

## コピーボタン ui.button-copy

指定した値やページ内要素のテキストをコピーし、一時的にチェックマークを表示して、結果をスクリーンリーダーに通知します。

```markdown
:::ui.button-copy
{"value":"composer require simai/docara","label":"コマンドをコピー"}
:::
```

表示結果：

:::ui.button-copy
{"value":"composer require simai/docara","label":"コマンドをコピー"}
:::

| パラメーター | 値 |
| --- | --- |
| `value` | コピーするテキスト |
| `target` | `value` の代わりにページ内要素の `#id` を指定し、テキストまたはフィールド値を取得します。`value` とは併用できません |
| `text` | 表示するラベル。省略するとアイコンのみ |
| `label` | スクリーンリーダーに対してコピー対象を説明する文。例：「コマンドをコピー」。省略時は「コピー」 |
| `size` | `1/3`、`1/2`、`1`（既定）、`2`、`3` |
| `appearance` | `ghost`（既定）、`outline`、`tonal`、または背景なしでアイコンだけを表示する `plain` |
| `icon`, `success-icon` | コピー前（`content_copy`）と成功後（`check`）のアイコン |
| `success-text`, `error-text` | 成功と失敗を伝える任意のテキスト |
| `duration` | 結果の表示時間（ミリ秒）。既定は 2000 |

:::ui.button-copy
{"value":"https://docara.io/","text":"リンクをコピー","icon":"link","appearance":"tonal"}
:::

## その他のコンポーネント

- `ui.input`、`ui.checkbox`、`ui.dropdown`、`ui.list-item`（`ui.dropdown` 内のテキスト版のみ）も Docara に同梱されています。インストールコマンド生成ツールなど、サイト独自のコンポーネントで利用されています。[拡張の例](/ja/examples/extensions/)を参照してください。Markdown から直接呼び出す場合は、サイトのロックファイルで許可する必要があります。
- Framework のタブ（`sf-tabs`）は Docara の[タブ](/ja/components/blocks/tabs/)を介して配置します。`ui.tabs` を直接呼び出すことはできません。`ui.dataview` も未対応です。代わりに Docara の[表](/ja/authoring/markdown/#表)を使います。

現在のサイトが使用できるコンポーネントは
`php vendor/bin/docara atlas --json` で一覧表示します。1 つのコンポーネントの詳細は
`php vendor/bin/docara inspect smart ui.button --json` で確認できます。Smart コンポーネントの
内部構造や自作する方法は [Docara の Smart コンポーネント](/ja/development/smart-components/)を参照してください。

## エラー

呼び出しの内容が正しくない場合はビルドが停止します。よくあるエラーを挙げます。

| コード | 原因 |
| --- | --- |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | パラメーターが有効な JSON ではありません |
| `FRAMEWORK_PROP_UNKNOWN` | コンポーネントにそのパラメーターがありません |
| `FRAMEWORK_PROP_ENUM_INVALID` | 許可された値の一覧に含まれていません |
| `FRAMEWORK_PROP_MANAGED` | `id` など、Docara 自身が設定するパラメーターです |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | 静的サイトのロックファイルで禁止されている値です |

全コードの原因と対処方法は[ページのエラーリファレンス](/ja/reference/errors/content/#コンポーネントとそのパラメータ)を参照してください。
