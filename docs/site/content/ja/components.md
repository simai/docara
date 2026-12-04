# コンポーネント

このカタログには、Docara の各コンポーネントと使用できる構文の解説をまとめています。Markdown、インラインブロック、コンテナ、Framework、プロジェクト独自の拡張の違いは、[コンポーネントの仕組み](/ja/start/component-model/)を参照してください。

## テキストと Markdown

このグループの構文はすべて通常の Markdown です。書き方は [Markdown](/ja/authoring/markdown/) にまとめています。

| 構文 | 用途 |
| --- | --- |
| [見出しと本文](/ja/authoring/markdown/#見出しと本文) | Markdown で記述する見出し、段落、強調 |
| [リンクと画像](/ja/authoring/markdown/#リンクと画像) | ページや外部サイトへのリンク、代替テキスト付きの画像 |
| [リストと引用](/ja/authoring/markdown/#リストと引用) | 箇条書き、番号付きリスト、引用 |
| [チェックリストと定義](/ja/authoring/markdown/#チェックリストと定義) | チェックボックス付きのタスクと用語の定義 |
| [脚注と出典](/ja/authoring/markdown/#脚注と出典) | 番号付きの脚注とページ末尾の出典リスト |
| [表](/ja/authoring/markdown/#表) | 画面幅が狭いときに表の内部を横スクロールできる Markdown の表 |

## コンテンツブロック

メニューの項目：[コンテンツブロック](/ja/components/blocks/)。

| コンポーネント | 用途 |
| --- | --- |
| [アラート](/ja/components/blocks/alert/) | 本文に添える注記、ヒント、警告 |
| [折りたたみブロック](/ja/components/blocks/details/) | 必要なときだけ開ける補足説明 |
| [インタラクティブな例](/ja/components/blocks/example/) | 実行結果とソースコードの並列表示 |
| [ステップ](/ja/components/blocks/steps/) | 複数段階にわたる番号付きの手順 |
| [タブ](/ja/components/blocks/tabs/) | OS 別のコマンドなど、同等の選択肢 |
| [ファイルツリー](/ja/components/blocks/tree/) | プロジェクトのディレクトリとファイルの構成 |
| [バックリンク](/ja/components/blocks/backlinks/) | 現在のページにリンクしているサイト内のページ |

## コードとデータ

メニューの項目：[コードとデータ](/ja/components/code-and-data/)。

| コンポーネント | 用途 |
| --- | --- |
| [コード](/ja/components/code-and-data/code/) | 構文強調、コピー、折り返しを備えたコードブロック |
| [ファイルから読み込むコード](/ja/components/code-and-data/code-from-file/) | 元ファイルの変更に追従するプロジェクトの抜粋 |
| [ダイアグラム](/ja/components/code-and-data/diagram/) | 本文内に保存する Mermaid の図 |
| [ダイアグラムギャラリー](/ja/components/code-and-data/diagram-gallery/) | Mermaid の図 22 種類とそれぞれの表示結果、ソースコード |
| [数式](/ja/components/code-and-data/math/) | TeX で記述する数式 |
| [隔離された HTML](/ja/components/code-and-data/html/) | 独立したフレーム内で表示する、信頼できる HTML |
| [コンポーネントリファレンス](/ja/components/code-and-data/component-reference/) | マニフェストに定義された属性、イベント、メソッド、CSS 変数 |

## レイアウト

メニューの項目：[レイアウト](/ja/components/layout/)。

| コンポーネント | 用途 |
| --- | --- |
| [カード](/ja/components/layout/card/) | 見出しを持つ独立した短いブロック |
| [グリッド](/ja/components/layout/grid/) | スマートフォンで縦並びになるカードの列 |
| [カラムと幅](/ja/components/layout/columns/) | 指定した比率で横並びにするページ領域と、本文カラムより狭いブロック |
| [背景付きの帯](/ja/components/layout/surface/) | ページの一部を全幅の背景でまとめる帯 |
| [ヒーロー](/ja/components/layout/hero/) | 見出し、説明、アクション、画像を置くランディングページの冒頭 |
| [背景エフェクト](/ja/components/layout/effects/) | ヒーローの背景画像の代わりに描画するアニメーション |
| [ランディングページのブロック](/ja/components/layout/landing-blocks/) | 特長カード、成果の表示、カラム、次の操作への誘導 |

## メディア

メニューの項目：[メディア](/ja/components/images-and-files/)。

| コンポーネント | 用途 |
| --- | --- |
| [図とキャプション](/ja/components/images-and-files/figure/) | キャプションと固定の縦横比を持つ画像 |
| [画像付きテキスト](/ja/components/images-and-files/media/) | 画像の横に置く短い説明 |
| [埋め込みコンテンツ](/ja/components/images-and-files/embed/) | 読み手の同意後に読み込む動画、地図、外部ページ |
| [ダウンロード](/ja/components/images-and-files/download/) | 形式、サイズ、チェックサムを表示するダウンロードファイル |
| [ロゴと参加者](/ja/components/images-and-files/logos/) | パートナー、製品、参加者のロゴを並べた列 |

## インライン要素と操作

メニューの項目：[インライン要素と操作](/ja/components/inline/)。

| コンポーネント | 用途 |
| --- | --- |
| [バッジ](/ja/components/inline/badge/) | 本文中に置く短い状態ラベルやバージョン |
| [ボタン風リンク](/ja/components/inline/button/) | ボタンの外観を持つリンク |
| [アイコン](/ja/components/inline/icon/) | 本文の Material Symbols アイコンと全 3,926 件の名前一覧 |
| [キー入力](/ja/components/inline/kbd/) | キーまたはキーの組み合わせ |

## SIMAI Framework

メニューの項目：[SIMAI Framework](/ja/components/simai-framework/)。

| コンポーネント | 用途 |
| --- | --- |
| [SIMAI Framework の ui.* コンポーネント](/ja/components/simai-framework/smart-ui/) | ボタン `ui.button`、アラート `ui.alert` などの Framework 要素とパラメーターの検証 |

各リンク先でレンダリング結果、構文、パラメーター、アクセシビリティ、制限を確認できます。カタログには、実際に使えるコンポーネントと Markdown 構文のページを掲載しています。
