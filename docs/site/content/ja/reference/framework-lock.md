---
description: "simai-framework.lock.json が固定する Core と Smart のリビジョン、マニフェスト、利用側のポリシー、ハッシュ、アセットの配置を説明します。"
---

# Framework のロックファイル

`simai-framework.lock.json`（Framework のロックファイル）は、Core と Smart の正確なリビジョン、レジストリの識別情報、マニフェスト、利用側のポリシー、ハッシュ、アセットの配置を関連付けます。Smart の成果物と書体に加えて、ローカルの Core ランタイムパッケージも固定します。対象は初期化用 JavaScript、必要な webpack チャンクと言語チャンク、Material Symbols、使用を許可したコンポーネントのアセット、Docara が使うユーティリティです。

## ロックファイルを分ける理由

外観設定の JSON はページの見た目を選択するためのもので、新しい Smart コンポーネントの使用を許可することはできません。利用可能なランタイム機能は、ビルド間で検証・比較できる独立した不変の入力で決まります。

`main`、`master`、`latest` など、参照先が変わる指定は使用できません。公開前にローカルに配置した実ファイルを SHA-256 で照合します。ランタイムパッケージのマニフェストは配布物内の各相対パスと、パス順に並べた台帳を固定します。Core が `window.sfPath` を基準に遅延読み込み用チャンクとユーティリティを解決するため、パスは `distr` からの相対パスとして保持します。

## 確認項目

1. ロックファイルのスキーマが `docara.framework_lock.v1` である。
2. 各リビジョンが不変である。
3. 同梱マニフェストとプロバイダーのリビジョンがロックファイルに一致する。
4. アセットの計画には、許可された依存関係と省略できる条件だけが含まれている。
5. ビルドと `verify-static` が同じ入力で成功する。

Docara のビルドに jsDelivr、Google Fonts などの外部アセットホストは必要ありません。Inter、Material Symbols、Core、ユーティリティ、許可された Smart アセットは `_docara/vendor` と `_docara/framework` に配置されます。本文に含まれる外部サイトへのリンクは通常のリンクであり、ランタイムの依存先にはなりません。

コンポーネント名やランタイムファイルが存在するだけでは、そのコンポーネントは利用できません。利用方法を定める完全な契約、マニフェスト、依存関係、ホスト側のレンダラー、アクセシビリティ対応、テスト、利用側のポリシーが必要です。

現在のサイトで使用する構成を正確に特定するには、`simai-framework.lock.json`、`build_<environment>.docara/resolved-page-plans.json`、`_docara/component-catalog.json` を確認してください。コミット、ペア ID、コンポーネント一覧を手書きのリファレンスに転記する必要はありません。生成されたファイルに、そのビルドで実際に使った値が記録されます。

Framework が提供するのは Smart コンポーネントだけではありません。Core の動作を担うコンポーネントも含まれます。たとえば `sf-scrollbar` は `overlay`、`persistent`、`standard`、`hidden` を提供します。Docara は `layout.scrollbar.preset` でモードを選び、スクロールバーの実装自体は複製しません。

## ファイルのフィールド

`docara init` はプロジェクトとともにロックファイルを作成します。ビルド時に固定されたファイルをハッシュで照合するため、通常は手動で編集しません。以下の表で固定対象を確認できます。

### SIMAI Framework のバージョンとビルド

:::schema_reference {schema=framework-lock scope=lock fields=schema,version,runtime,nonclaims}
:::

### ファイルとリソース

:::schema_reference {schema=framework-lock scope=lock fields=runtime_projection,asset_projection,dynamic_asset_projection,package_projections}
:::

### アイコンとフォント

:::schema_reference {schema=framework-lock scope=lock fields=icon_projection,typography_projection}
:::

### コンポーネントの定義

:::schema_reference {schema=framework-lock scope=lock fields=manifests}
:::

## Smart コンポーネントの検証

実際に利用できる機能は `docara atlas --json` と `docara inspect smart <id> --json` で確認します。共通の識別情報は `sf.smart_artifact_abi / 1.0.0 / sf-smart-artifact-abi-v1` です。ストレージ互換用の別名、プロバイダーアダプター、テンプレート ABI は別々に表示されます。

フォーム用として認められているのは `ui.input`、`ui.dropdown`、`ui.checkbox` です。項目を持つドロップダウンは、正確なリビジョンに固定したテキスト専用の `ui.list-item` に依存します。関連するアイコン、アバター、タグのサポートはこの範囲に含まれません。

公開前に各 Smart コンポーネントのスキーマ、配布元、名前空間、テンプレート、アセット、ハイドレーション、ハッシュを検証します。

## ブラウザーストレージの代替手段

固定した Core がブラウザーストレージを使う場合、統合レイヤーは現在のページに限ってメモリー内の代替ストレージを提供できます。この領域に永続性はなく、SIMAI Framework の別実装を作るものでもありません。

## 保証の範囲

Framework のロックファイルが保証するのは、そのビルドで利用側に許可された範囲です。ローカルパッケージにファイルがあっても、任意の Framework コンポーネントをそのまま使用できるわけではありません。エコシステム全体の準備完了、本番利用、一般公開の可否、上流の別のファイルを再配布する権利も保証しません。

## 関連項目

- [JSON スキーマ](/ja/reference/schemas/)
- [Docara の更新](/ja/build/update/)：固定バージョンの変更方法
- [Smart コンポーネント](/ja/development/smart-components/)：ロックファイルによる利用許可
