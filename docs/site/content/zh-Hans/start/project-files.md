# 项目文件

新项目包含三个根目录 JSON 文件、一个存放页面内容的目录，以及一份由 Docara 记录其所管理文件的清单。

## 项目目录结构

```text
docara.json
redirects.json
simai-framework.lock.json
assets/
  logo.svg
  logo-dark.svg
  favicon.svg
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
content/
  zh-Hans/
    lang.json
    section.json
    index.md
    guides.md
    guides/
      section.json
      install.md
      install.page.json  # 可选，仅配置这一页的组合方式
translations.lock.json  # 可选，记录已确认的翻译状态
.docara/
  engine/
    ownership.json
```

## 站点、分区和页面配置

`docara.json` 定义全站设置，并通过 `redirects_file` 指定重定向文件。`redirects.json` 将旧的站内地址映射到目标页面；如果无需兼容旧地址，可以省略该字段和文件。每个 `section.json` 对所在目录及其子目录生效。只有某一分支需要自己的设置时，才需创建此文件。

可选的 `<page>.page.json` 用于覆盖单个页面的配置。即使没有 `install.page.json`，`install.md` 仍可继承站点和上级分区的设置并参与构建。只有需要为该页更改 URL 路径段、页面样式、导航、布局或其他行为时才需要 JSON 文件。`title`、`description`、`tags`、`draft` 和 `translation_key` 应写在 Markdown 的前置元数据中。

建议采用扁平分区结构：`content/zh-Hans/guides.md` 对应地址 `/zh-hans/guides/`，同级的 `content/zh-Hans/guides/` 存放子页面和 `section.json`。也可以使用 `content/zh-Hans/guides/index.md`，但不可同时使用两种形式，否则构建会报 `PAGE_SOURCE_ROUTE_AMBIGUOUS`。

各层级统一使用 `section.json`，文件名开头没有下划线。如果旧项目仍包含 `_section.json`，请将其重命名。Docara 会以 `SECTION_DESCRIPTOR_LEGACY_NAME` 停止构建，以免配置被意外忽略。

## Docara 生成的文件

`build_local` 和 `build_production` 是构建输出目录。其中的 `_docara` 目录也由构建过程生成。

`.docara/engine` 存放 Docara 软件包管理的文件及其清单 `ownership.json`。更新命令还会在旁边临时保存更新计划和用于回滚的校验包。请勿手动编辑这些文件。

## 项目维护的文件

`content`、`assets`、根目录 JSON 文件和 `composer.lock` 由项目维护。更新 Docara 时，这些文件会保留。

- `examples/` 保存交互示例的源文件。同一示例目录可以供多个页面和语言共用。
- 只有带保护机制的 `translations accept` 命令会修改 `translations.lock.json`。查询状态和构建网站不会覆写它。
- 根目录的 `assets/` 适合存放标志和网站图标；正文插图可以与 Markdown 文件放在一起。品牌资源路径在 `docara.json` 中指定，构建器会先检查这些路径，再清理上次构建的文件。

下一步：[站点、分区和页面设置及其继承关系](/zh-hans/settings/levels-and-inheritance/)。
