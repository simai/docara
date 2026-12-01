---
description: "Smart コンポーネントの構造、ui.*、docara.*、プロジェクト独自のコンポーネントの提供元、および宣言、検証、組み込みの手順を説明します。"
---

# Smart コンポーネント

Smart コンポーネントは、別のプロジェクトでも利用できるインターフェース部品です。ビルド時に定義（`manifest.json`）、ビュー、テンプレート、スタイル、スクリプトを検証します。すべてのコンポーネントが次の経路を通ります。

```text
Markdown -> typed Document IR -> renderer registry
-> SmartComponentGateway -> DeclarativePageRenderer -> PageBuilder
```

プロバイダーのレジストリが名前空間の所有者を特定し、共通の入口（`SmartComponentGateway`）が定義、ビュー、プリセット、パラメーター、テンプレート、ファイルを検証します。描画方法はコンポーネント名に依存しません。未知の値や安全に使用できない値が見つかると、ビルドは停止します。

## コンポーネントの提供元

| 名前空間 | プロバイダー | 用途 |
| --- | --- | --- |
| `ui.*` | バージョンを固定した SIMAI Framework（`simai-framework.lock.json`） | SIMAI Framework の Smart コンポーネント |
| `docara.*` | Docara パッケージ（`docara.package`） | Docara のページの外枠とナビゲーション |
| プロジェクトの名前空間 | `project.<namespace>` | サイト独自のコンポーネント |

`ui.alert`、`ui.button`、`docara.brand`、`docara.navigation`、`docara.toc`、`docara.preferences` はいずれも共通の入口を通ります。旧名の `docara.header` と `docara.outline` はコンポーネント定義に別名として登録されています。

## プロジェクト独自のコンポーネント

`docara.json` で名前空間をひとつ宣言します。

```json
{"smart":{"namespace":"project"}}
```

コンポーネントは `smart/` 配下に配置します。設定ファイルや Markdown から PHP クラス、関数、テンプレートのパスを直接指定することはできません。

```text
smart/project.notice/
├── manifest.json
├── view/default.json
├── template/default.php
└── assets/notice.css
```

`manifest.json` は SIMAI Framework の Smart コンポーネント形式で記述します。`docara init --template=showcase --lang=en` で生成するプロジェクトには `project.notice` などのサンプルが含まれます。通常のひな型には `smart/` ディレクトリはありません。作成手順は[プロジェクトに初めてコンポーネントを追加する](/ja/start/first-component/)を参照してください。Markdown からは次のように呼び出します。

```markdown
:::project.notice
{"title":"プロジェクト独自のコンポーネント","text":"共通のビルド手順で生成しました。"}
:::
```

`project.*` のコンポーネントを追加する際に Docara 本体を変更する必要はありません。名前が重複する場合、別のプロバイダーの名前空間を使う場合、ディレクトリにシンボリックリンクがある場合、または `..` で外部を参照する場合はビルドが停止します。未知のビュー、プリセット、パラメーター、テンプレート、ファイルを指定した場合も同様です。

### ひな型に含まれるサンプル

`docara init --template=showcase` で作成したロシア語版の `/ru/project-demos/` には、次の 2 つのコンポーネントがあります。日本語の実例は[プロジェクトのデモ](/ja/project-demos/)で確認できます。

- `project.install-builder` は `ui.input` と `ui.checkbox` の入力値から Composer コマンドを組み立て、クリップボードにコピーします。
- `project.product-configurator` はサンプルプランの料金をブラウザーで計算します。`ui.dropdown` の `options` スロットには、`type=text` を指定した子コンポーネント `ui.list-item` を選択肢として配置します。

どちらも `default` ビューは英語です。ロシア語の文言は `view/ru.json` にあり、ロシア語のひな型では `"view":"ru"` を指定します。

どちらのサンプルも、サーバーへの通信、注文、決済、コマンドの実行は行いません。`project.install_builder` と `project.product_configurator` という別名でも呼び出せますが、正式名にはハイフンを使います。ここで使う 4 つの Framework コンポーネントも、他のコンポーネントと同じレジストリと入口を通ります。HTML を出力する前に、定義、テンプレート、ファイル、ブラウザーでの振る舞いが固定バージョンと照合されます。

この用途でサポートする `ui.list-item` は、`ui.dropdown` 内のテキスト選択肢に限られます。アイコン、アバター、バッジ付きの項目や単独の `ui.list-item` は対象外です。選択肢を `items` 配列、独自のマークアップ、Framework コンポーネントのコピーで置き換えることはできません。

### ビューの選択順序

どのプロバイダーでも、明示したビュー（`view`）が優先されます。省略するとプリセット（`preset`）がビューを選びます。どちらもなければ `default` を使います。この選択はコンポーネントのデータで決まるため、コンポーネントやビューを追加しても Docara 本体に条件分岐を加える必要はありません。

## テンプレートとファイル

テンプレートは通常の PHP ファイルです。Docara は SIMAI Framework 5 の Smart コンポーネント形式に従って変数を渡します。独自のテンプレート言語を覚える必要はありません。

| 変数 | 内容 |
| --- | --- |
| `$id` | ノードの識別子（文字列） |
| `$smart` | コンポーネントの完全名 |
| `$manifest` | 検証済みのコンポーネント定義（配列） |
| `$view` | 選択したビュー（配列） |
| `$preset` | 選択したプリセット、または空の配列 |
| `$props` | 呼び出し側から渡された検証済みパラメーター（配列） |
| `$childrenHtml` | 描画済みの子コンポーネントの HTML（文字列） |
| `$slot` | スロット名、または空文字列 |

パラメーターを出力するときは、たとえば `<?= htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>` のようにエスケープしてください。`$view` をオブジェクトとして扱う方式と `SmartTemplateContext` は、Docara パッケージ内の旧テンプレート専用です。

プロジェクトのテンプレートは、開発者が管理する信頼済みのコードとして扱われます。パスはコンポーネントのディレクトリ、`manifest.json`、ビューの記述から決まります。スタイルとスクリプトも `manifest.json` に列挙します。ビルド時に実ファイルと照合され、他のアセットとともに対象ページに組み込まれます。

サイト共通の画面文言は `content/<locale>/lang.json`、各ページの本文は Markdown で管理します。コンポーネントの定義やプロジェクトの設定にドキュメントの本文を置かないでください。

### コンポーネントの形式

形式名は `sf.smart_artifact_abi`、バージョンは `1.0.0`、互換性識別子は `sf-smart-artifact-abi-v1` です。仕様は SIMAI Framework が管理します。旧名 `sf5.smart.artifact.v1` は以前のファイル配置を示す別名です。固定リビジョン `b3cdff87563ff78e7eddf044048a4b298fc69036` では、ビュー、プリセット、スロット、初期表示後に操作を有効にする規則が SIMAI Framework 5 と Docara で共通です。

`docara schema smart --json` は Framework の `smart.manifest.schema.json` をそのまま返します。ひな型の `manifest.json` はこのスキーマで直接検証できます。Docara 独自の受け入れ条件は `docara.smart_admission.v1` のルールで確認します。`inspect smart ... --json` は `ui.*`、`docara.*`、プロジェクトのコンポーネントについて同じ形式の情報を返します。`provider_adapter` と `template_abi` で各プロバイダーの接続方法を確認できます。

## 検証

```bash
docara doctor
docara inspect smart project.notice --json
docara validate smart project.notice
docara build production
docara verify-static build_production
```

新しいコンポーネントは、まず `docara scaffold smart project.name --dry-run` で計画を作り、`docara scaffold --apply=<plan_id>` で適用します。詳細は[開発者と AI エージェント向け SDK](/ja/development/developer-sdk/)を参照してください。

サイト全体のビルドも単一ページのビルド（`--page`）も同じビルダーを使います。ページの URL が変わった場合は全体をビルドします。既存ページの本文だけを変更した場合は、そのページだけを再ビルドできます。

## SIMAI Framework のコンポーネントを追加する

この手順は Docara 本体の開発者向けです。`:::ui.*` の新しい呼び出しを使えるようにするには、正確なリビジョンを指定した `simai-framework.lock.json` による受け入れが必要です。Markdown パーサー、スキーマ、カタログの変更だけでは有効になりません。

まず、通常の Markdown や既存の Docara ブロックで目的を達成できるか、[機能の拡張手順](/ja/development/#機能を拡張するには)に沿って確認します。新しいコンポーネントが必要なら、次の手順に進みます。

1. 公開仕様 `sf.smart_artifact_abi` とスキーマ `smart.manifest.schema.json` に従って、パラメーター、描画方法、固定したソースリビジョンを含む定義を追加します。
2. プロバイダーのリビジョンと SHA-256 を添えて、その定義を SIMAI Framework のロックファイルに追加します。
3. 間接的な依存関係も含め、コンポーネントが必要とするすべてのファイルを列挙します。
4. Docara での使用範囲を `resources/component-catalog/smart/` に追加します。ここで元の定義より広い機能を宣言することはできません。
5. 正常・異常パラメーター、制約、依存関係、バージョン固定を検証するテストを追加します。
6. ブラウザーで動作、キーボード操作、テーマ、画面幅、アクセシビリティを確認します。
7. Markdown の説明ページを 1 つと、独立したテスト用サンプルを追加します。ページの本文は Markdown で管理し、コンポーネント定義や `lang.json` に複製しません。

定義にある必須ファイルはすべて読み込み計画に含めるか、具体的な理由を付けて Docara のルールで除外します。`verify-static` は公開する Framework ファイルのパス、種類、SHA-256、ファイル一式をロックファイルと照合します。ビルド先を空にする前に、固定ファイルの内容と、受け入れたコンポーネントの依存関係一式がそろっていることを検証します。

Framework のコアとユーティリティは、元の `distr` と同じパスを保って個別に公開されます。これによりコアはネットワークに接続せずに必要なファイルを見つけられます。コンポーネントを有効にするには、ファイルの配置に加え、受け入れ済みの定義と Docara のルールが必要です。SIMAI の商用パッケージが提供するサーバー側ハンドラー、データバインディング、アクション実行は対象外です。この制限は機械可読なカタログにも記載されます。

### コンポーネントカタログの読み方

`authoring.parameters` は著者が指定する値を記述します。テンプレートに渡される最終値とは異なります。`required: false` は省略できることを示します。`atlas.example_props` で値が明示されているときに限り `default` が記載されます。それ以外では、明示的に値を渡すかプリセットを適用するまで、そのパラメーターは存在しません。`preset` も独立した任意パラメーターです。`validation` は文字列や数値の検証規則を、`mirrors` はアクセシブルネームなど自動的に値が設定される関連プロパティを示します。`authoring.constraints` は定義の `allowed_combinations` と `requires` をそのまま保持するため、開発者や AI エージェントは使用できない組み合わせを判別できます。

カタログの情報は、ロックファイルで許可された定義と正確に一致する必要があります。余分な情報ファイル、定義の欠落、ハッシュの不一致、参照先が変動するリビジョンがあるとビルドは停止します。スキーマ `docara.component_call.v1` は `ui.*` の呼び出し形式を検証します。コンポーネントの受け入れ可否はロックファイルが決定します。

Docara のカタログ情報でコンポーネントの準備状態を引き上げたり、名前、カテゴリ、状態の範囲を広げたりすることはできません。サポート対象には `safe_to_suggest` と `safe_to_render` の両方が必要です。状態とその順序は定義に合わせます。`consumer_policy.excluded_states` に明記された状態だけを除外でき、各除外にはスキーマで検証できる具体的な禁止プロパティと値の組が必要です。振る舞いの説明には、Framework 全体の仕様からの転載ではなく、Docara で適用するルールを使います。

利用できる呼び出し、パラメーター、実例は[コンポーネントリファレンス](/ja/components/)を参照してください。

### 未対応の要件を記録する

描画方法や受け入れに必要なファイルがまだそろっていない場合は、`resources/component-catalog/requirements/` に実行されない要件を登録します。状態には `admission_pending`、`framework_gap`、`deferred` のいずれかを指定します。管理元、理由、当面の代替手段、受け入れ条件を記録します。これで不足している機能を確認できますが、呼び出しは有効になりません。

要件の状態を直接 `supported` に変更することはできません。準備が整った段階で要件の記録を削除し、Markdown プロファイル、Docara ブロックの定義、またはロックファイルで明示的に許可された Smart コンポーネントの情報に機能を追加します。利用可能な機能には描画方法、テスト、ドキュメント、テスト用サンプルが必要です。ビルドが出力する `_docara/component-catalog.json` は SIMAI Framework の正本ではなく、リリース可能であることを保証するものでもありません。旧バージョンの定義スキーマ v1 は互換性のためにパッケージ内にのみ残っています。公開スキーマや別のコンポーネント形式として使うことはできません。
