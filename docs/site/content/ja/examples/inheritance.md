---
description: "section.json でセクション全体の共通設定を指定し、特定のページだけ例外を設ける方法。"
---

# セクションの共通設定と個別ページの例外

「API リファレンス」セクションでは、本文を細いカラムで表示し、目次を省きます。幅の広い表を含むページだけは、他の設定を継承したままカラム幅を広げます。

::::example {src="/ja/demonstrator-results/inheritance/page/" label="結果"}
### セクションの section.json

:::code {src="../demonstrator-results/inheritance/section.json" lang=json highlight="4-10"}
:::

### ページの page.json

:::code {src="../demonstrator-results/inheritance/page.page.json" lang=json highlight="5-7"}
:::

### ページの Markdown

:::code {src="../demonstrator-results/inheritance/page.md" lang=markdown}
:::
::::

## 仕組み

1. `section.json` はセクションのディレクトリに置きます。配下のディレクトリを含むすべてのページに設定が適用されます。
2. セクションではカラムを狭くし（`container.max: 4`）、目次と「前へ／次へ」のナビゲーションを無効にします。
3. ページ名に対応する `page.json` では幅だけを変更します。目次とナビゲーションの設定は変更していないため、引き続き非表示です。

適用順序はサイトの `docara.json`、親から子の順に各セクションの `section.json`、最後にページの `page.json` です。各階層では記述した値だけを変更します。

## 変更できる項目

| パラメーター | 変更内容 |
| --- | --- |
| `layout.container.max` | 本文カラムの幅（1～8） |
| `reading.toc` | ページの目次 |
| `reading.previous_next` | 下部に表示する前後のページへのリンク |
| `reading.breadcrumbs` | 見出しの上に表示する現在位置 |

## 関連項目

- [3 階層の設定](../composition-inheritance/)
- [サイト、セクション、ページ](/ja/settings/levels-and-inheritance/)
