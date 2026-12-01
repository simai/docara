---
description: "ヒーローの背景エフェクト。docara.json のカタログ設定、エフェクトとテーマの選択、一時停止、動きの軽減、Content-Security-Policy、エラーを説明します。"
tags: [アニメーション, エフェクト, effects, 背景]
---

# 背景エフェクト

[ヒーロー](/ja/components/layout/hero/)のテキストの背後に、星空、格子、波などのアニメーションを表示できます。背景画像の代わりに使うため、言語ごとに画像を描き直す必要がありません。上に重ねる文字は通常のページ本文なので、選択、翻訳、検索ができます。

SIMAI Framework が SIMAI のエフェクトカタログを使って描画します。Docara はヒーローに使用するエフェクトを記録し、ビルド時に設定を検証します。

## エフェクトを追加する

### 1. カタログを設定する

サイト全体で使うカタログを `docara.json` に一度だけ設定します。

```json
{
  "effects": {
    "catalogue": "https://cdn.jsdelivr.net/gh/simai/ui-effects@264cb2efc182fd7af6bc273bdcc3006f1588af18/"
  }
}
```

`catalogue` はカタログのアドレスです。ブランチ
（`@main`）を指定すると、気づかないうちにサイトのエフェクトが変わることがあります。特定のコミットに固定してください。このサイトは上記のアドレスを使用しています。

さらに 2 つの任意の項目があります。

| フィールド | 説明 |
| --- | --- |
| `index` | カタログ内のエフェクト一覧へのパス。既定値は `catalogue/index.json` です。 |
| `index_sha256` | 一覧の SHA-256 チェックサム。指定すると、一覧が変更された場合にブラウザーがエフェクトを実行しません。 |

### 2. エフェクトを選ぶ

[effects.simai.io](https://effects.simai.io/) でカタログ内の全エフェクト、見た目、設定を確認できます。設定を試してコピーすることもできます。Docara はビルド時にカタログをダウンロードしないため、最新の一覧はこのサイトで管理されています。

エフェクト ID を控えます。英小文字、数字、ハイフンを使います（例：`constellation-net`、`aurora-curtain`）。

### 3. ヒーローでエフェクトを指定する

:::example {label="星座"}
```markdown
:::hero {layout=centered effect=constellation-net}
# 読みやすいドキュメント

文字の背後でエフェクトが動くため、読む妨げになりません。
:::
```
:::

このサイトの[トップページ](/ja/)では「クラドニ図形」（`chladni`）を使い、ヒーローの余白を `padding=2xl` にしています。どのヒーローの種類でもエフェクトを使えますが、背景画像とは併用できません。`effect` か、次の背景画像設定のどちらかを指定します。
`media=background`.

## パラメーター

| パラメーター | 値 |
| --- | --- |
| `effect` | カタログのエフェクト ID（2～41 文字）、またはカタログ内の `effect.json` ファイルを指す `https` アドレス。 |
| `effect_theme` | 明るい版または暗い版を選択します。既定の `auto` はページのテーマに従い、`dark` と `light` は固定します。 |
| `effect_settings` | エフェクトの設定を単一引用符で囲んだ JSON オブジェクトとして指定します（例：`'{"speed": 80}'`）。各エフェクトの対応項目は effects.simai.io で確認できます。 |
| `effect_data` | エフェクトがページから読み込むデータを収めた `.json` ファイルのパス。サイトのディレクトリを起点とします（例：`data/registry-graph.json`）。 |

```markdown
:::hero {layout=centered effect=aurora-curtain effect_theme=dark effect_settings='{"speed": 80}'}
# ダークテーマのヒーロー

常に暗い版のエフェクトを描画し、文字を明るく表示します。
:::
```

### エフェクトのテーマ

`effect_theme=auto` を選ぶと、ページのテーマを切り替えたときにエフェクトも切り替わります。`dark` または `light` ではエフェクトのテーマを固定し、ヒーローの文字色がそれに合わせて変わります。読み込み中も背景と文字は指定したテーマの色なので、すぐに本文を読めます。

明るいページに暗い版しかないエフェクトを指定した場合など、必要な版がなければ描画を省き、通常のヒーローを表示します。

### エフェクトのデータ

SIMAI Framework の部品の関係図など、サイトのデータを描画するエフェクトもあります。ページ内の
`<script type="application/json">` のうち、`id` がエフェクト名と一致するものからデータを
読み込みます。JSON ファイルをサイトのディレクトリに配置し、次のパラメーターにパスを指定します。
`effect_data`:

```markdown
:::hero {layout=stage effect=registry-graph effect_theme=dark effect_data="data/registry-graph.json"}
# Framework の部品とその関係

点はコンポーネントを、線はその使用箇所を示します。
:::
```

Docara はファイルがサイトのディレクトリ内にあり、JSON を含むことを確認して、ヒーローのボタンの後に
`<script type="application/json" id="registry-graph">` として挿入します。データ形式は
エフェクト側で定義され、Docara は解釈しません。エフェクトを
`effect.json` アドレスで指定した場合はディレクトリ名を使います。ファイルは最大 1 MiB で、
ビルドのたびに再度読み込みます。

## その他のエフェクト

このサイトのカタログから、さらに 3 つのエフェクトを紹介します。どれも明るい版と暗い版があり、サイトのテーマを切り替えると変化します。画面に見えている間だけ動き、非表示のタブでは描画を停止します。

:::example {label="光の導線"}
```markdown
:::hero {layout=compact effect=hex-conduits}
# 光の導線

六角形の格子に沿って光が流れます。
:::
```
:::

:::example {label="記号の波"}
```markdown
:::hero {layout=compact effect=glyph-tide effect_settings='{"charset": "binary"}'}
# 記号の波

記号で波を描きます。`charset` で 16 進数の代わりに
2 進数を選べます。
:::
```
:::

:::example {label="等高線"}
```markdown
:::hero {layout=compact effect=contour-map}
# 等高線

地形図のように高さを線で示します。
:::
```
:::

全エフェクトと設定は [effects.simai.io](https://effects.simai.io/) で確認できます。

## 画面いっぱいのシーン

`layout=stage` はヒーローをウィンドウの高さの約 5 分の 4 を占める動くシーンにします。
高さは画面の 82% で、最小 576 px、最大 832 px です。テキストをシーンに重ねます。シーン自体がエフェクトなので `effect` は必須で、省略するとビルドが停止します。画像は指定できません。

:::example {label="画面いっぱいのシーン"}
```markdown
:::hero {layout=stage effect=constellation-net effect_theme=dark}
# 読みやすいドキュメント
トークンから Smart コンポーネントまで、用意された部品を CDN から読み込めます。npm やビルドは不要です。

[5 分で始める](/ja/start/quick-start/)
:::
```
:::

通常のヒーローにエフェクトを追加した場合とは、次の点が異なります。

- **操作に反応します。** ポインターの移動、クリック、長押し、Ctrl を押しながらのスクロール、タッチ操作がエフェクトに届きます。文字はこれらの操作を遮らず、リンクとボタンだけをクリックできます。
- **背景が動いても文字を読めます。** テキスト側に、背景色に合わせたグラデーションを重ねます。広い画面では左側（右から左の言語では右側）、スマートフォンでは上部に表示します。
- **スマートフォンでもシーンを表示します。** テキストは上部のグラデーションに重なります。
- **見出しを大きく表示します。** SIMAI Framework のディスプレイ用サイズで、広い画面は 11、スマートフォンは 9 です。
- **キーボードでシーンをスキップできます。** 最初に Tab を押すと「シーンをスキップ」リンクが現れ、ヒーローの次のブロックへ移動できます。ラベルは `lang.json` の `effects.skip` から取得します。

シーンのテーマは `effect_theme` で指定します。たとえば `dark` なら明暗どちらのページでも夜の表示を維持します。言語と文字方向はページから継承します。一時停止、動きを減らす設定による静止画表示、画面外での停止は他のエフェクトと同じです。

## 一時停止と動きの軽減

エフェクトの再生中は、ヒーローの右下（右から左の言語では左下）に「背景アニメーションを停止」ボタンが表示されます。スマートフォンでも文字や画像に重なりません。もう一度押すと再開します。ブラウザーはサイト全体の設定として選択を記憶します。

ボタンはヒーロー下部の余白に収まります。`padding=2xl` ではヒーローの高さは変わりません。`lg` と `xl` では、エフェクトのあるヒーローの下余白が狭い画面で 52 px、幅 960 px 以上で 56 px になります。

OS で動きを減らす設定が有効な場合は静止した 1 フレームだけを表示し、ボタンは表示しません。

ボタンのラベルは `effects.pause` と `effects.play` の文字列を
`lang.json` から取得します。ロシア語と英語は同梱されています。他の言語は
[lang.json のインターフェース文字列](/ja/reference/lang-json/)に従って指定してください。

## 狭い画面

画面幅が 704 px 未満ではヒーローが 1 列になり、本文が横幅いっぱいに表示されます。エフェクトが見出し、本文、ボタンと重ならないよう、この場合は描画を隠して再生を停止します。ヒーローには読み込み前の背景が残り、一時停止ボタンも表示されません。704 px を超えるとエフェクトが再び表示されます。

## エフェクトが表示されない場合

エフェクトを使ってもサイトは静的です。エフェクトは読み手のブラウザーがカタログから取得します。次の場合はエフェクトなしでヒーローを表示します。

- オフラインなどの理由でブラウザーがカタログのファイルを取得できない。
- エフェクトファイルのチェックサムがカタログの一覧と一致しない。
- 指定したテーマに対応する版がない。
- `ui-08c07b3e938a` より前のエフェクトに対応していない SIMAI Framework でビルドした。Docara は対応版を同梱しています。

原因はブラウザーの開発者ツールで確認できます。ヒーローの `data-sf-effect-state` 属性には `refused` または `failed` が設定され、`data-sf-effect-reason` に `fetch-failed` などの理由が記録されます。別の例：
`integrity`.

## Content-Security-Policy

Docara は Content-Security-Policy ヘッダーを設定しません。ホスティング側が追加する場合は、エフェクトが使うリソースを許可してください。

| ディレクティブ | 許可する内容 | 理由 |
| --- | --- | --- |
| `connect-src` | カタログのアドレス（例：`https://cdn.jsdelivr.net`） | Framework が一覧とエフェクトファイルを取得し、チェックサムを照合するため |
| `script-src` | `blob:` | 検証済みファイルを再度ダウンロードせず、ブラウザーのメモリから実行するため |
| `script-src` | ページ内のインラインスクリプト（`'unsafe-inline'` またはハッシュ） | 短い `<script data-docara-effects>` スクリプトが Framework にカタログのアドレスを渡すため |

許可がない場合、ブラウザーはエフェクトをブロックし、ヒーローだけを表示します。

## ビルドエラー

エフェクトの設定が正しくない場合、ビルドは停止します。各エラーの原因と対処は[ページのエラー](/ja/reference/errors/content/)と[サイト設定のエラー](/ja/reference/errors/site/)を参照してください。

| コード | 発生条件 |
| --- | --- |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` がエフェクト ID でも `effect.json` アドレスでもありません。 |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect` がない状態で `effect_theme`、`effect_settings`、`effect_data` のいずれかを指定しています。 |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` が JSON オブジェクトではありません。 |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | `effect_data` で指定したファイルがサイトディレクトリ内にありません。 |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | `effect_data` のファイルが JSON ではないか、1 MiB を超えています。 |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` はサイトディレクトリ内の `.json` へのパスで指定します。リンクや `..` で外に出るパスは使えません。 |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | 1 つのヒーローにエフェクトと背景画像の両方を指定しています。 |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | `effect_theme` の値が `auto`、`dark`、`light` のいずれでもありません。 |
| `EFFECTS_CATALOGUE_REQUIRED` | ページでエフェクトを使用していますが、`docara.json` に `effects.catalogue` がありません。 |
| `EFFECTS_OUTSIDE_CATALOGUE` | 設定したカタログの外のアドレスを指定しています。Docara がビルドするのはカタログ内のエフェクトだけです。 |
| `EFFECTS_CATALOGUE_INVALID` | カタログのアドレスが `https://` でない、末尾が `/` でない、または使えない文字が含まれています。 |
| `EFFECTS_INDEX_INVALID`, `EFFECTS_INDEX_SHA256_INVALID` | `index` が `.json` へのパスでないか、`index_sha256` が 64 桁の 16 進数ではありません。 |
