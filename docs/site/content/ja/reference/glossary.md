---
description: "Docara のドキュメントやエラーメッセージで使う lock、manifest、preset、Smart コンポーネント、ビルド記録などの用語を説明します。"
tags: [glossary, terms, lock, manifest, preset]
---

# 用語集

Docara のファイル、設定フィールド、エラーメッセージには英語の用語が使われています。ここではその意味と、詳しい説明を参照できるページをまとめます。ほかの項目は[リファレンス](/ja/reference/)を参照してください。

## プロジェクトと設定

- **テンプレート（template）** — `docara init` がプロジェクトの作成に使うファイル一式。`minimal` と `showcase` があります。[テンプレートと環境](/ja/start/templates/)を参照してください。

- **ページのメタデータ（front matter）** — Markdown ファイルの先頭で `---` の行に挟まれた設定。タイトル、説明、タグなどを指定します。[Markdown](/ja/authoring/markdown/#метаданные-страницы) を参照してください。

- **ページ設定ファイル（sidecar、`<page>.page.json`）** — Markdown ファイルの隣に置く任意の JSON ファイル。同じページだけに適用する設定を記述します。[サイト、セクション、ページ](/ja/settings/levels-and-inheritance/)を参照してください。

- **ページの種類（preset）** — `docs` はメニューと目次のあるドキュメント、`landing` はメニューと目次のないランディングページを表します。[レイアウトの領域](/ja/settings/layout-and-regions/#два-вида-страниц)を参照してください。

- **リセット（`$reset`）** — 継承した設定グループをクリアするキー。[継承とリセットの例](/ja/settings/levels-and-inheritance/#примеры-наследования-и-сброса)を参照してください。

- **スキーマ（schema）** — 設定ファイルが従う JSON Schema。各ファイルの `schema` フィールドで指定します。[JSON スキーマ](/ja/reference/schemas/)を参照してください。

- **ルート（route）と slug** — サイト内のページパス。既定では Markdown ファイルのパスに対応します。ページ設定の `slug` で別のパスを指定できます。[メニューとセクション](/ja/authoring/navigation/)を参照してください。

- **base_url と site_url** — サイトを公開するサーバー上のパスと、サイトの完全な公開 URL。[サイトの URL と検索エンジン](/ja/settings/site-address/)を参照してください。

- **ロケール（locale）** — `ru`、`en`、`fr-CA` などの BCP 47 タグで表すサイトの言語。**フォールバック言語（fallback）** は、対象言語にないインターフェースのラベルの取得元です。[多言語サイト](/ja/authoring/multilingual-site/)を参照してください。

- **ファイルの所有権（ownership）** — `.docara/engine/ownership.json` に記録する、Docara パッケージの管理ファイル（**package-owned**）とプロジェクトの管理ファイル（**project-owned**）の区分。Docara の更新で変更するのはパッケージのファイルのみです。[Docara の更新](/ja/build/update/)を参照してください。

- **リダイレクト（redirect）** — 旧 URL から新しい URL に転送するページ。[リダイレクト](/ja/authoring/redirects/)を参照してください。

## コンポーネントとインターフェース

- **SIMAI Framework** — Docara がサイトを組み立てる際に使う UI コンポーネントのライブラリ。Docara パッケージには特定のバージョンが含まれています。

- **Framework ロック（`simai-framework.lock.json`）** — サイトが使う SIMAI Framework の正確なバージョン、コンポーネントの定義、ファイルハッシュを固定するファイル。[Framework のロックファイル](/ja/reference/framework-lock/)を参照してください。

- **マニフェスト（manifest）** — Smart コンポーネントのパラメーター、状態、テンプレート、アセット、バージョンを機械可読形式で定義したもの。ビルドはこの定義に照らしてコンポーネントの呼び出しを検証します。[Smart コンポーネント](/ja/development/smart-components/)を参照してください。

- **Smart コンポーネント** — `ui.button` や `docara.navigation` など、マニフェストを持つ独立した UI 要素。[ui.* Smart コンポーネント](/ja/components/simai-framework/smart-ui/)を参照してください。

- **型付き Docara コンポーネント（typed）** — `:::card` や `:::steps` など、構文が決まっており、パラメーターを検証する Docara のブロック。**インラインコンポーネント**は、`:badge[...]` のように文中で使います。[コンポーネントの仕組み](/ja/start/component-model/)を参照してください。

- **パラメーターとスロット（props、slots）** — パラメーターは `type=info` など呼び出し時に名前で指定する値、スロットはボタンのテキストなどの子要素を入れる場所です。どちらもビルド時にコンポーネント定義と照合します。

- **名前空間とプロバイダー（namespace、provider）** — 名前空間は `ui.`、`docara.`、プロジェクト名などのコンポーネント名のプレフィックスです。プロバイダーは、そのプレフィックスを持つ全コンポーネントの提供元です。[Smart コンポーネント](/ja/development/smart-components/)を参照してください。

- **レンダラー（renderer）** — Markdown またはコンポーネントの呼び出しを HTML に変換するビルド処理。

- **標準 Markdown（Native Markdown）** — コンポーネントを使わない通常の Markdown。見出し、リスト、リンク、表、コード、脚注を含みます。

- **コンポーネントの状態（lifecycle）** — 利用可能なコンポーネントは `supported`、まだ利用を許可されていないものは `admission_pending`、`framework_gap`、`deferred` のいずれかです。[コンポーネントカタログ](/ja/components/)を参照してください。

- **コンポーネントの利用許可（admission）** — SIMAI Framework のコンポーネントを Docara で利用する前の検証。定義、パラメーター、テンプレート、例を固定バージョンの Framework と照合します。許可前の状態は `admission_pending` です。

- **レイアウト（layout）** — ページの領域とその中身を定める構成。**領域（regions）** には `header`、`sidebar`、`main`、`outline`、`footer` の5つがあります。領域の中に**セクション（section）**を置き、その中に**ブロック（block）**を置きます。[レイアウトの領域](/ja/settings/layout-and-regions/)を参照してください。

- **View Tree** — レイアウトまたはセクションのマークアップを表す検証可能なツリー。任意の HTML の代わりに、許可されたタグ、属性、SIMAI Framework のユーティリティを使います。[インターフェースの構成](/ja/development/composition/)を参照してください。

- **ビュー（view）** — コンポーネントやセクションの表示形式として登録されたテンプレートまたはマークアップツリー。たとえば `docara.navigation` には `header`、`tree`、`compact` があります。[インターフェースの構成](/ja/development/composition/)を参照してください。

- **サイトシェル（shell）** — ヘッダー、メニュー、目次、検索、フッターなど、本文を囲む共通部分。プロジェクトはバインディングを通じてこれらを置き換えられます。[インターフェースの構成](/ja/development/composition/#части-оболочки)を参照してください。

- **データバインディング（binding）** — シェルの Smart コンポーネントにデータを渡す仕組み。例として `docara.navigation` に渡すメニューツリーがあります。

- **Atlas** — プロジェクトで使えるレイアウト、セクション、ブロック、ビュー、バインディングの一覧。`docara atlas` で表示します。[インターフェースの構成](/ja/development/composition/)を参照してください。

- **Hero と Surface** — Hero はランディングページの先頭画面、Surface はページの一部を囲む装飾付きの帯です。**オーバーレイ（overlay）** は、背景画像の上に文字を読みやすくする暗いレイヤーを重ねる仕組みです。[Hero](/ja/components/layout/hero/) と [Surface](/ja/components/layout/surface/) を参照してください。

## ビルドと検証

- **ビルド環境（environment）** — `build` の後に指定する `local` や `production` などの名前。結果は `build_<環境>` に出力します。production は公開中の本番サイト、staging は公開前の確認用コピーです。[サイトのビルド](/ja/build/php-only/)を参照してください。

- **アセット（asset）** — HTML のほかにページが使うスタイル、スクリプト、フォント、画像などのファイル。ビルドは使用するアセットを出力にコピーし、ハッシュを記録します。

- **ランタイム（runtime）** — 閲覧者のブラウザーで動作する SIMAI Framework とコンポーネントの CSS・JavaScript。バージョンは Framework のロックファイルで固定します。

- **リビジョン（revision）** — Git のコミットハッシュで識別するソースコードの特定の状態。Framework のロックファイルは SIMAI Framework のリビジョンを固定します。

- **成果物（artifact）** — 配布やビルドの1段階で得られる出力。Framework が配布するコンポーネントファイル、ページの計画や文書などがあります。

- **正規 URL（canonical）** — 検索エンジンに示すページの代表 URL。Docara は各ページに記録し、`site_url` がある場合は完全な URL にします。[サイトの URL と検索エンジン](/ja/settings/site-address/)を参照してください。

- **ビルド記録（receipt）** — 出力ディレクトリと並ぶ `build_<環境>.docara/` にある管理用ファイル。何をどの入力からビルドしたかを記録します。`verify-static`、`build --page`、`inspect` が読み取ります。

- **解決済みページ計画（resolved page plan）** — 継承を適用した最終的なページ設定と、各値の出典。[JSON スキーマ](/ja/reference/schemas/#план-страницы-после-сборки)を参照してください。

- **値の出典（provenance）** — 各設定値をどのファイルが指定したかを示す記録。[設定値の出典](/ja/settings/levels-and-inheritance/#откуда-пришло-значение)を参照してください。

- **Composition Recipe と Composition Document** — Docara が SIMAI Framework のビルダーに渡すページ定義と、ビルダーが返す完成したページツリー。[アーキテクチャ](/ja/development/architecture/)を参照してください。

- **verify-static** — ビルド済みディレクトリのページ、リンク、アンカー、アセット、検索、ビルド記録を検証するコマンド。[ビルドの検証](/ja/build/verify/)を参照してください。

- **フェイルクローズ（fail closed）** — 不正なデータがあるとき、作成者の意図を推測せずにビルドを停止する原則。[セキュリティ](/ja/reference/security-and-errors/)を参照してください。

- **ハッシュ（SHA-256）** — ファイルの内容から計算する値。ビルドはこれを照合して変更を検出します。

## 開発

- **ドライランとハッシュで指定する適用（hash-bound apply）** — まずコマンドが変更計画と識別子を表示し、次にその計画だけを適用する方式。入力ファイルが変わった場合は適用を拒否します。[開発者と AI エージェント向け SDK](/ja/development/developer-sdk/) を参照してください。

- **プレビュー（preview）** — 検証用に1つのページ、領域、コンポーネントを `.docara-preview/` にビルドしたもの。`verify-static` が拒否するため、公開サイトには含まれません。[インターフェースの構成](/ja/development/composition/#предпросмотр)を参照してください。

- **フィクスチャ（fixture）** — コンポーネントの呼び出しに対して、テストが出力を照合する基準となる例。

- **SDK と MCP** — 開発者と AI エージェント向けコマンド（`inspect`、`schema`、`scaffold`、`validate`、`preview`、`test`、`qa`）と、同じコマンドを MCP プロトコル経由で提供する任意のアダプター。[開発者と AI エージェント向け SDK](/ja/development/developer-sdk/) を参照してください。
