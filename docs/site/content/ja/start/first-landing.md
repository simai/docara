---
description: 空のプロジェクトから、ヒーロー、特長、アクションリンクのあるランディングページを約 15 分で作ります。
tags: [チュートリアル, ランディングページ, ヒーロー, landing]
profile: tutorial
---

# チュートリアル：初めてのランディングページ

架空のメモサービスのランディングページを作ります。見出しとボタンのあるヒーロー、3 つの特長、利用を促すリンクを配置します。所要時間は約 15 分です。

次の 6 ステップで進めます。

1. プロジェクトを作成します。
2. ランディングページの設定を書きます。
3. ヒーローを追加します。
4. 特長を紹介します。
5. 利用を促すリンクで締めくくります。
6. サイトをビルドしてブラウザーで開きます。

[クイックスタート](/ja/start/quick-start/)と同じく、PHP 8.2 以上、Composer、Node.js 20 以上が必要です。

## 1. プロジェクトを作成する

```bash
mkdir notes-site
cd notes-site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=en
```

英語の最小構成のサイトが作成されます。トップページのファイルは次の場所にあります。
`content/en/index.md`.

## 2. ランディングページの設定を書く

ランディングページは通常のページと同じ仕組みを使いつつ、サイドメニューを省き、ブロックをウィンドウ幅いっぱいに表示します。ページの設定ファイルでこの構成を指定します。次のファイルを作成してください。
`content/en/product.page.json`:

```json {title="content/en/product.page.json"}
{
  "schema": "docara.page.v1",
  "title": "メモサービス",
  "description": "メモサービスの特長と利用方法を紹介します。",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true }
}
```

- `"preset": "landing"` はランディングページ用のレイアウトを選びます。
- `"navigation": { "hidden": true }` はページをドキュメントのサイドメニューから外します。ランディングページには通常、メニューではなくリンクから移動します。

## 3. ヒーローを追加する

`content/en/product.md` を作成して、ヒーローを記述します。

```markdown {title="content/en/product.md"}
:::hero {layout=centered padding=2xl}
# 必要なメモがすぐ見つかる

メール、チャット、文書のメモを集め、
作業中の場所で見つけられるようにします。

[無料で始める](/getting-started/first-page/)
:::
```

[ヒーロー](/ja/components/layout/hero/)には `#` 見出しを 1 つ、説明、ボタンになるリンクを置きます。`layout=centered` は中央寄せ、`padding=2xl` は高さを増やします。

## 4. 特長を紹介する

同じファイルに追記します。

```markdown
## サービスの特長

:::features
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **意味で検索。** 正確な言葉を覚えていなくてもメモが見つかります。
- :icon[sync]{size=2 container=square variant=tonal scheme=primary} **同期。** スマートフォンでもパソコンでも同じメモを使えます。
- :icon[lock]{size=2 container=square variant=tonal scheme=primary} **プライバシー。** メモは暗号化して保存します。
:::
```

`features` 内ではリストの各項目がアイコン、太字の見出し、本文からなるカードになります。アイコン名は[アイコン](/ja/components/inline/icon/)のページで確認できます。

## 5. アクションリンクで締めくくる

ファイルの末尾に追記します。

```markdown
## 今日から試す

最初の 30 日間は無料です。クレジットカードは不要です。

:::cta
[アカウントを作成](/getting-started/first-page/)
:::
```

`cta` ブロックにはリンクを 1 つだけ入れます。見出しと説明はブロックの前に通常の本文として置きます。

## 6. ビルドして開く

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`http://127.0.0.1:8000/product/` を開きます。「必要なメモがすぐ見つかる」という見出しとボタンを持つヒーロー、その下に特長カード 3 枚と「アカウントを作成」ボタンが表示されます。ヘッダー右側の歯車メニューでテーマを切り替え、明暗両方でページを確認してください。

プレビューを停止するには `Ctrl+C` を押します。

## うまくいかない場合

| メッセージ | 対処方法 |
| --- | --- |
| `MARKDOWN_CTA_LINK_REQUIRED` | `cta` ブロックにはリンクを 1 つだけ置いてください。見出しと説明はブロックの前に移します。 |
| `MARKDOWN_BLOCK_UNCLOSED` | ブロックの後に `:::` の行がありません。それぞれのブロックが閉じているか確認します。 |
| `MARKDOWN_HERO_H1_REQUIRED`, `MARKDOWN_HERO_STRUCTURE_INVALID` | ヒーロー内の順序が違います。`#` 見出しを 1 つ置き、その後に説明、リンク、画像を並べます。 |

その他のコードは[エラーリファレンス](/ja/reference/errors/content/)を参照してください。

## 次のステップ

- ヒーローに画像を追加するには、[ヒーロー](/ja/components/layout/hero/)の `layout=split` を参照してください。
- 他のブロックは[ランディングページのブロック](/ja/components/layout/landing-blocks/)にあります。
- この[ドキュメントのトップページ](/ja/landing/)のように、ランディングページをサイトのトップに配置することもできます。
