---
description: "実行結果とソースコードを並べて表示し、画面幅を変えて動作を確認したり、呼び出しコードをコピーしたりできます。"
---

# インタラクティブな例

実行結果とソースコードをまとめて表示します。読み手はタブを切り替えて画面幅ごとの動作を試し、実際に使われているコードをコピーできます。

## 使用例

:::example
```markdown
:badge[完了]{variant=main scheme=success size=1/2}
```
:::

## 書き方

~~~markdown
:::example {label="結果の名前"}
```markdown
:badge[完了]{variant=main scheme=success}
```
:::
~~~

- ソースコードは `markdown` ブロック、または `css` と `javascript` を任意で追加した `html` ブロックとして記述します。
- `label` は例の下に付くキャプションです。画像のキャプションと同様に控えめな小さい文字で表示され、長ければ折り返します。最初のタブ名は常に「例」（`lang.json` の `examples.example`）なので、コードのタブもすぐに見つかります。`label` を省略するとキャプションは表示されません。
- プロジェクト内で共有している例を参照するには、コードを書く代わりに `id="…"` を指定します。両方を同時には指定できません。
- ページ全体とビルドに使ったファイルを見せるには、ページのアドレスを `src` に指定します。「ページ全体の例」を参照してください。

## バリエーション

### HTML、CSS、JavaScript

小さな独立した UI には、HTML に必要に応じて CSS と JavaScript を組み合わせます。例はドキュメントページにアクセスできない隔離フレーム内で動作します。

:::example {label="インタラクティブな例"}
```html
<button class="example-button" type="button">押してください</button>
<output class="example-result">準備完了</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = '完了';
});
```
:::

### 例のログ

例の下にイベントとコンソールのログを表示できます。読み手はボタンを押すだけで、開発者ツールを開かずにメッセージを確認できます。ログは例のフレームに属し、既定では無効です。

:::example {label="リンク" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/ja/start/"><span class="sf-button-text-container">ガイド</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#パラメーター"><span class="sf-button-text-container">リファレンス</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">メールを作成</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">リンクではありません</span></button>
</div>
```
```css
.links { display: flex; flex-wrap: wrap; gap: .75rem; }
```
```javascript
document.querySelector('.links').addEventListener('click', (event) => {
  const button = event.target.closest('[data-href]');
  if (!button) return;
  const href = button.dataset.href;
  docara.example.log('navigate', { href, text: button.textContent.trim() });
  if (href.startsWith('ftp:')) {
    console.warn('ブラウザーは ftp: スキームを開けません');
  } else {
    console.log('移動がキャンセルされました:', href);
  }
});
```
:::

次のパラメーターでログを有効にします。

~~~markdown
:::example {label="リンク" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('移動がキャンセルされました:', href);
```
:::
~~~

- `log` にはイベント名を空白区切りで指定します（例：`log="click sf-button-press"`）。Docara は例のルートで個別のハンドラーより先にイベントを監視し、伝播が止められたイベントも記録します。各行には時刻、名前、`event.detail` のフィールドを最大 4 件表示します。長い値は末尾を省略します。`click` のように固有のデータがないイベントでは、要素とそのテキストを表示します。
- `log_console=true` は「コンソール」タブを追加し、例の `console.log`、`console.info`、`console.warn`、`console.error` の呼び出しと未処理のエラーを表示します。警告やエラーは色で強調されます。`log` を省略しても、この指定でログが有効になります。
- `log_open=false` を指定するとログが折りたたまれた状態で開きます。
- コードから項目を追加するには `docara.example.log('submit', { plan: 'pro' })` を使い、名前と任意のデータを渡します。ログを有効にしたすべての例で利用できます。

新しい項目が上に表示され、タブのカウンターに件数が出ます。直近の 200 件を保持します。ごみ箱のボタンで開いているタブを消去し、矢印でログを折りたためます。隔離フレーム、ページに埋め込んだ例、画面幅別のプレビューでログを使えます。

ページに埋め込んだ例でもログを使えます。最初は折りたたんでおく例を示します。

:::example {label="ページに埋め込む例" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">押してください</span></button>
```
:::

ページに埋め込む例では独自のスクリプトを実行しません。スクリプトを加えると隔離フレームに切り替わります。そのため、埋め込み例の「コンソール」にはページ全体のログが表示されます。画面幅別のプレビューではフレーム内で開くため、その例のコンソールだけが記録されます。

イベント名が不正な場合、同じ名前を重複指定した場合、または 16 件を超えた場合は `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` でビルドが停止します。`log_open` を指定して
`log` も `log_console=true` も指定しない場合は `MARKDOWN_EXAMPLE_LOG_REQUIRED` が発生します。
ログのラベルは `lang.json` の文字列 `examples.log_*` から取得します。

### 例専用のテーマ

通常、例はページのテーマに従い、例の中のテーマ切り替えは無効です。テーマの切り替え自体を実演するには `theme_switch=true` を追加します。変更は例のフレーム内にのみ適用されます。

:::example {label="テーマ切り替え" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">このフレーム内だけでテーマが変わります。</p>
</div>
```
:::

- 例は常に隔離フレーム内で開き、最初はページのテーマを使います。読み手が例の中でテーマを選ぶまでは、ページのテーマ変更に追従します。
- Framework のテーマコントロール（`sf-button-group theme-switch`、`sf-theme-button` と `SF.Loader.setTheme()` のボタン）はフレーム内で動作します。ページのテーマやサイト設定は変わりません。例での選択は保存されず、再読み込みするとページのテーマに戻ります。
- `preview=inline` と `theme_switch=true` を組み合わせると、サイト全体のテーマを変更してしまうため、ビルドは `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` で停止します。不正な値を指定すると `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` が発生します。

### プロジェクトで共有する例

複数のページや言語で例を再利用するには、プロジェクトのルートにある `examples/` ディレクトリに一度だけ保存します。

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

`index.html` は必須です。それ以外のファイルは省略できます。ディレクトリへのパスが
識別子になります。

```markdown
:::example {id="utilities/animation-duration" label="結果"}
:::
```

Docara は存在するファイルのタブを表示し、`base_url` に応じて必要なファイルを公開します。共有する例を変更したら、サイト全体をビルドしてください。他のページに古い内容が残らないよう、部分ビルドは停止します。

翻訳ファイルは基本ファイルと同じフォルダーに置きます。たとえば `index.ja.html` を作り、必要に応じて `index.ja.css` と `index.ja.js` を追加します。言語コードには `docara.json` の `locales` で宣言した値を使います。プレビューとコードタブのどちらでも、Docara はページの言語に応じてファイルを個別に選び、対応する翻訳がなければ同じ種類の基本ファイルを使います。`id` と `assets/` フォルダーは全言語で共通です。翻訳があっても基本の `index.html` は必須です。未登録の言語コードを使うと `PROJECT_EXAMPLE_FILE_FORBIDDEN` でビルドが停止します。

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.ja.html
      index.css
```

`assets/` 内のファイルは `assets/photo.svg` のような相対パスで参照します。フレーム内では、公開された例のディレクトリを基準に解決されます。ページに埋め込む例では、Smart 属性の JSON 値を含め、Docara が属性内の参照を書き換えます。このため、
画像に `preview=sandbox` は不要です。例の
`assets/` ディレクトリにないファイルへのパスや本文はそのままです。

### 例で使用する画像

SIMAI のドキュメントは規則 D22 に従っています。他のサイトでも適用できますが、Docara 自体は検証も画像生成も行いません。SIMAI は固定した SIMAI Framework 版の静的パレット（`distr/core/css/core.css` の `--sf-<色相>-<トーン>`）から、共通のスクリプトで平面的な SVG を生成します。写真、ストック素材、外部サービス、手動で選んだ色は使用しません。両方のテーマで同じファイルを使います。

- **コレクション。** 場所、製品、顔の特徴を描かない人物、文書と画面、カバーの 5 種に各 8 点があります。フィルター、ぼかし、ガラス風の効果を示す配色サンプルもあります。
- **縦横比。** 1:1、4:3、3:4、3:2、2:3、16:9 を使用します。主な被写体を中央の 3 分の 1 に収め、長辺は 1200 px とします。
- **ファイル名。** `<コレクション>-<連番>-<縦横比>.svg` の形式にします（例：`place-03-16x9.svg`）。隅に番号と縦横比を表示する版（`place-03-16x9-label.svg`）は、ギャラリー、カルーセル、画像フィールドなどで並べ替え、縦横比、トリミングの動作を示す場合に限って使います。
- **代替テキスト。** `alt` にはマニフェストにある短い説明をページの言語で記載します。装飾用カバーの `alt` は空にし、アバターには人物名を付けます。

SIMAI のドキュメントでは、スクリプト、画像、`manifest.json` はサイトの
`assets/illustrations/` ディレクトリにあります。Docara が公開するのは各例のディレクトリだけなので、
`node assets/illustrations/generate.mjs sync` で必要な画像を各例の
`assets/` にコピーします。サイトの検証には `sync --check` が含まれます。
コピーが原本と異なる、使用されていない、または例にラスター画像がある場合は検証が失敗します。Framework の固定版を更新したら、引数なしの `generate.mjs` で画像を再生成してください。

### ページ全体の例

ヘッダー、メニュー、領域、セクション設定を示すには、ページ全体を表示します。対象ページを別途ビルドし、アドレスを `src` に指定して、ブロック内に元ファイルを列挙します。各 `###` 見出しがタブになり、中には[ファイルから読み込むコード](../../code-and-data/code-from-file/)を 1 つ置きます。

~~~markdown
::::example {src="/ja/demonstrator-results/region-header/" label="結果"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- 外側のブロックはコロン 4 個で開きます。内側のコードブロックはコロン 3 個で閉じられます。
- `src` にはドメインを含まないサイトルートからのパスを指定します。外部アドレスは指定できません。
- ブロックに置けるのは `###` 見出しと `:::code` ブロックだけです。コードは実際にページの生成に使ったファイルから読み込まれます。
- 記事内には幅 1280 px のデスクトップ表示をカラム幅に縮小して表示します。画面幅別プレビューのボタンを押すと、デスクトップ、タブレット、スマートフォンの実寸で全画面表示できます。
- 表示するページは独立して動作します。`src` は `id`、`preview`、ログ（`log`、`log_console`、`log_open`）、`theme_switch` とは併用できません。

[アクションボタン付きのヘッダー](/ja/examples/region-header/)の例を参照してください。

### 表示モード

`preview` で結果の表示場所を指定します。

- `auto` ではビルド時に Docara が選びます。独自のスタイルやスクリプトを含まない Markdown と安全な HTML はページ内に表示し、それ以外は隔離フレームで開きます。
- `inline` は結果をページ内に表示します。隔離が必要な例ではビルドが停止し、理由が示されます。
- `sandbox` は独自のスタイル、スクリプト、または独立した環境を必要とする例を隔離フレーム内で開きます。

`auto` の場合、レスポンシブユーティリティ（`sm:`、`md:`、`lg:`、`cq-md:` など）を使う例はフレーム内で開きます。ユーティリティはウィンドウ幅に応答するため、ページ内に直接表示するとページの幅だけが参照されるからです。

:::example {label="レスポンシブなカード" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>商品カード</strong>
  <span>スマートフォンでは価格とボタンの位置が変わります。</span>
  <button type="button">カートに入れる</button>
</article>
```
```css
.adaptive-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid currentColor;
  border-radius: 1rem;
}

.adaptive-card button {
  grid-column: 2;
  grid-row: 1 / span 2;
}

@media (max-width: 600px) {
  .adaptive-card {
    grid-template-columns: 1fr;
  }

  .adaptive-card button {
    grid-column: 1;
    grid-row: auto;
  }
}
```
:::

選択したモードと理由は
`build_<environment>.docara/examples.json` に記録され、`inspect page` で確認できます。

### ページ内に表示できるもの

ページに埋め込んだ例は実際のページと同じように動作し、ドロップダウンやツールチップをドキュメントの上に表示できます。ドキュメントの本文用スタイルは継承せず、必要な Framework コンポーネントは自動で読み込まれます。

ページ内に表示する HTML では、次の要素や属性を使えます。

- `data-docara-*` を除く `data-*` 属性。値の先頭に `javascript:`、`vbscript:`、`data:` の各スキームは使えません。
- `id` は小文字のケバブケースで、ハイフンを 1 つ以上含み、`docara-` で始まらない名前にします。
- `slot` 属性には単純なケバブケースの値を指定します。
- `form` 要素には `action`、`method`、`target`、`enctype`、`name` を指定できません。Docara はそのフォームの送信をキャンセルします。
- Smart 要素 `sf-*` では、固定した Framework 版がそのタグに対して宣言する属性を指定できます。

ページ内に表示する HTML では `on*`、`href`、`src`、`srcdoc`、`style`、
`action`、`formaction`、`form`、`autofocus`、`contenteditable` の属性と、
`script`、`style`、`link`、`iframe`、`a`、`img` など許可リストにない要素は使えません。該当する例はフレーム内で表示します。

ページに埋め込む例の `id` は、ページの他の部分と同じ名前空間に属します。
別の例やサイトの構造要素と重複すると、ビルドは
`MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` で停止します。`id` を変更するか、次の値を指定してください。
`preview=sandbox`.

### フレーム内で使えないもの

使用例のフレームはサイトから分離されています。フレームの文書には独自のアドレスがありません（不透明なオリジン）。そのため、フレーム内では次のようになります。

- `localStorage`、`sessionStorage`、Cookie、IndexedDB はありません。使おうとしても何も保存されないか、エラーになります。
- アドレスを指定した `history.replaceState()` と `history.pushState()` は、`#アンカー` だけでもエラーになります。使用例はページのアドレスを変更しません。
- フォームは `submit` イベントを発生させますが、送信そのものはどこにも届きません。イベントは使用例のスクリプトで処理してください。

使用例の状態は、スクリプトの変数などメモリーに保持してください。ページを再読み込みすると、使用例は最初から始まります。

## 状態

### 画面幅別のプレビュー

ヘッダーのデバイスボタンで全画面表示を開けます。デスクトップは幅 1280 px（画面が狭い場合は使用可能な幅）、タブレットは 768 px、スマートフォンは 390 px です。フレームの実際の幅が変わり、独立したウィンドウと同じ規則が適用されます。ページに埋め込んだ例はこの表示を開いたときにフレームを読み込み、準備ができるまでは元の結果を表示します。終了ボタンまたは Escape で記事に戻ります。

### 長い行の折り返し

コードのタブでは長い行を画面上で折り返せます。元のテキスト、インデント、コピーされる内容は変わりません。設定はブラウザーに保存され、ページ内のすべての例とコードブロックに適用されます。

サイト、セクション、ページ単位で両方のボタンを無効にできます。

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

ブロック単位で無効にする場合は `:::example {fullscreen=false wrap=false}` を指定します。

### 結果のみ

トップページやランディングページでは、コードを見せずに結果だけを表示することがあります。
`sources=false` を指定するとソースコードのタブと折り返しボタンが非表示になります。
読み手には結果だけが表示されます。結果は引き続きブロックのコードから生成され、画面幅別プレビューも利用できます。

:::example {label=結果 sources=false}
```markdown
**完了。** サイトのビルドと検証が完了しました。
```
:::

このブロックのソースコード：

~~~markdown
:::example {label=結果 sources=false}
```markdown
**完了。** サイトのビルドと検証が完了しました。
```
:::
~~~

`sources=false` を指定したページ全体の例では、ファイル一覧を省略できます。`:::example {src="/ja/start/" sources=false}` と書き、次の行に `:::` を置きます。

### ページ幅いっぱいに表示

ランディングページ（`"preset": "landing"`）では `layout=wide` を指定すると、背景の帯と同じように例をウィンドウの端から端まで表示できます。ドキュメントではカラム幅のままです。トップページのデモなどに使います。`sources=false` と組み合わせると結果だけを表示します。
`:::example {layout=wide sources=false}`.

### デスクトップ向けの例

ヘッダー、メニューバー、ページ全体のレイアウトは、大きな画面を前提に設計されることがあります。
`viewport=desktop` を指定すると、設計上のデスクトップ幅である 1280 px のまま表示し、
縮小しません。カラム幅が 512 px を超える場合は水平スクロールでき、影で続きがあることを示し、上部に「1280 · 100% · スクロール」と表示します。より狭いカラムでは利用可能な幅に合わせます。デバイス別の表示では、スクロールせずに選択したデバイス幅に合わせます。

:::example {viewport=desktop label="サイトのバー：デスクトップでメニューをすべて表示"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>製品</span><span>ドキュメント</span><span>料金</span><span>ブログ</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">ログイン</span>
</div>
<p class="m-top-1">画面幅が 768 px 未満になると、メニューがボタンにまとまります。</p>
```
:::

この例は常に隔離フレームで開きます。幅の広いレイアウトを Docara が自動で判定することはないため、明示的に指定してください。

### タブレット用の使用例

`viewport=tablet` はタブレット向けに同じことを行います。使用例は、デバイス別プレビューの「タブレット」と同じ 768 px の幅で表示されます。列の幅が 768 px 未満で 512 px より広い場合、フレームは横にスクロールし、使用例の上に「768 · 100% · スクロール」と表示されます。列の幅が 768 px 以上なら、使用例はスクロールなしで 768 px の幅で表示されます。列の幅が 512 px 未満の場合とデバイス別プレビューでは、デスクトップ用の使用例と同じように動作します。

:::example {viewport=tablet label="カード：タブレットでは写真とテキストが横に並ぶ"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  スマートフォン：写真はテキストの上。
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>写真</strong>
  <span>タブレット：704 px 以上で写真とテキストが横に並ぶ。</span>
</div>
```
:::

この使用例も常に分離されたフレームで表示されます。

### フレーム内のスクロール

通常、使用例のフレームは内容に合わせて高くなります。`scroll=true` と `height` を一緒に指定すると逆になります。フレームは `height` ピクセルの高さを保ち、使用例のページはその高さの画面のようにフレーム内でスクロールします。長いページ、固定ヘッダー、「トップへ戻る」ボタンを見せるときに使います。

:::example {height=320 scroll=true label="長いページ：ヘッダーは上に残る"}
```html
<header class="demo-head">Docara · ガイド</header>
<main>
  <h2>長いページ</h2>
</main>
<button type="button" class="demo-top" hidden>トップへ戻る</button>
```
```css
.demo-head {
  position: sticky;
  top: 0;
  padding: 0.75rem 1rem;
  background: var(--sf-surface-container);
  font-weight: 600;
}

main {
  padding: 0 1rem 1rem;
}

.demo-top {
  position: fixed;
  inset-inline-end: 1rem;
  bottom: 1rem;
}
```
```javascript
const main = document.querySelector('main');
for (let index = 1; index <= 12; index++) {
  const paragraph = document.createElement('p');
  paragraph.textContent = `セクション ${index}。フレーム内でページをスクロールしてください。ヘッダーは上に残ります。`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height` は必須です。指定がないと、ビルドは `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` で停止します。高さはスクロールなしの場合と同じく 32〜4000 px です。読者ごとに記憶された高さは、この使用例には適用されません。
- マウスホイールは、使用例のページがまだスクロールできる間はそのページをスクロールし、その後はドキュメントをスクロールします。
- この使用例は、Markdown の使用例も含めて常に分離されたフレームで開きます。`scroll=true` と `preview=inline` を指定すると、ビルドは `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` で停止します。
- デバイス別プレビューでは、フレームはウィンドウの高さいっぱいに広がり、使用例のページは引き続きフレーム内でスクロールします。`viewport=tablet` と `viewport=desktop` は幅を決め、`scroll=true` と組み合わせられます。`wrap` はソースコードにだけ関係します。
- ページ全体の使用例（`src`）には独自の縮尺があり、`scroll` とは組み合わせられません。ビルドは `MARKDOWN_EXAMPLE_SRC_CONFLICT` で停止します。

### 読み込み

隔離フレームは表示領域の 600 px 手前で読み込みを開始します。非表示のタブにある場合はタブを開いたときに読み込みます。ページ下部の例が初期表示を遅らせることはありません。フレームにはページのテーマ、文字方向、フォント、色のトークンが渡され、ドキュメントの見た目と揃います。

## アクセシビリティ

- 矢印キーでタブを切り替え、Tab でコピー、折り返し、画面幅別プレビューの各ボタンに移動します。
- フレームとタブの名前には `label` が使われます。内容が分かるラベルを指定してください。
- 水平スクロールできるデスクトップ用フレームはキーボードでフォーカスできます。名前は幅が 1280 px で横にスクロールできることを示します。左右の矢印キーでスクロールできます。
- 画面幅別プレビューはダイアログです。閉じるまでフォーカスは内部に留まり、Escape で閉じると元のボタンに戻ります。
- ログは「例のログ」という名前の領域です。矢印キーでタブを切り替えられます。スクリーンリーダーは各行をログ項目として読み上げ、ボタンは展開状態を伝えます。

## パラメーター

<!-- docara:component-parameters:start -->

| パラメーター | 指定できる値 | 既定値 | 説明 |
| --- | --- | --- | --- |
| `id` | 文字列 | — | プロジェクトの `examples/` ディレクトリにある共有例の識別子。 |
| `src` | 文字列 | — | ページ全体を表示するための、ビルド済みのサイト内アドレス。ブロック内に元ファイルをタブとして列挙します。 |
| `label` | 文字列 | `Example` | 例のキャプション。省略するとキャプションは表示されず、フレームの名前は「例」になります。 |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | 表示モード。`auto` は内容に応じて選択し、`inline` はページ内に表示し、`sandbox` はフレーム内に隔離します。 |
| `fullscreen` | `true`, `false` | — | デスクトップ、タブレット、スマートフォンの幅を試すボタン。 |
| `wrap` | `true`, `false` | — | コードの長い行を折り返すボタン。 |
| `sources` | `true`, `false` | `true` | ソースコードのタブ。`false` を指定すると結果のみを表示します。 |
| `layout` | `column`, `wide` | `column` | 例の幅。`column` はカラム幅、`wide` はランディングページでウィンドウの全幅を使います。 |
| `viewport` | `column`, `desktop` | `column` | 想定する画面。`column` は本文カラム、`desktop` は幅 1280 px のデスクトップを表します。後者は水平スクロールでき、幅 512 px 未満のカラムでは使用可能な幅に収まります。 |
| `height` | 整数 | — | 隔離フレームの初期高さを 32～4000 px で指定します。初回読み込み時のレイアウトのずれを防ぎます。結果が表示されると実際の高さに合わせ、以後の訪問用にブラウザーに保存します。 高さの確保はここで指定し、サンプルの `html` や `body` の `min-height` では指定しないでください。フレームの高さは内容に従うため、フレームがそれらをリセットします。 |
| `scroll` | `true`, `false` | `false` | フレーム内のスクロール。`true` を指定すると、フレームは `height` の高さを保ち、使用例のページはその高さの画面のようにフレーム内でスクロールします。`height` がないと、ビルドは `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` で停止します。デバイス別プレビューでは、フレームはウィンドウの高さいっぱいに広がります。 |
| `log` | 文字列 | — | 例のログ。例のルートで捕捉するイベント名を `"click sf-button-press"` のように空白区切りで指定します。 |
| `log_console` | `true`, `false` | `false` | ログの「コンソール」タブに例の `console.log`、`info`、`warn`、`error` を記録します。`log` がなくてもログが有効になります。 |
| `log_open` | `true`, `false` | `true` | 読み込み時のログの開閉状態。`false` は折りたたみ表示です。 |
| `theme_switch` | `true`, `false` | `false` | 例専用のテーマ。`true` を指定すると、セレクターは例のフレーム内のテーマだけを変更します。 |

<!-- docara:component-parameters:end -->

## 関連項目

- [コード](../../code-and-data/code/)
- [ファイルから読み込むコード](../../code-and-data/code-from-file/)
- [サイト、セクション、ページ](/ja/settings/levels-and-inheritance/)で `examples.fullscreen` と `examples.wrap` の継承を確認する
