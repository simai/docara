---
description: 比较 init 的 minimal、showcase 和 set 模板，了解它们生成的文件、构建环境要求和安装检查方法。
tags: [init, 模板, 项目骨架]
---

# 模板与构建环境

[快速入门](/zh-hans/start/quick-start/)中的 `init` 命令会从模板创建项目。本页介绍如何选择模板、项目目录中会出现哪些文件，以及如何配置构建环境。

## 选择模板

`init` 有两个主要选项：通过 `--template`（`-t`）选择模板，通过 `--lang`（`-l`）选择模板内容的语言。默认选项为 `--template=minimal --lang=en`，生成一个可用的小型英文站点。在[快速入门的第一步](/zh-hans/start/quick-start/#1-创建项目)首次运行 `init` 时选择模板。已初始化的项目不能再次运行 `init`。

```bash
# 小型英文站点（默认）
php vendor/bin/docara init .

# 相同模板的俄语版本
php vendor/bin/docara init . --lang=ru

# 组件目录、着陆页、多级指南和 Smart 组件示例
php vendor/bin/docara init . --template=showcase --lang=ru

# ID 为 view 的 SIMAI Framework 组件集站点
php vendor/bin/docara init . --template=set --set=view --lang=ru
```

| 模板 | 内容 | 可用语言 |
| --- | --- | --- |
| `minimal` | 首页、页面编写示例（Markdown、代码、表格、`:::example`）和组件示例（alert、button、JSON 组件 `:::ui.button`） | `en`、`ru` |
| `showcase` | 组件目录、着陆页、多级指南和项目 Smart 组件示例 | `ru` |
| `set` | SIMAI Framework 组件集站点，包括概览、接入、组件、演示和变更记录 | `en`、`ru` |

`showcase` 模板仅提供俄语版本。使用 `--template=showcase --lang=en` 会收到错误消息，命令不会写入文件。

## 组件集站点

`set` 模板用于编写 SIMAI Framework 组件集的文档。各组件集站点都有以下五个分区，按表中顺序显示在菜单中：

| 分区 | 页面 | 应替换的内容 |
| --- | --- | --- |
| 概览 | `index.md` | 组件表和许可证 |
| 接入 | `connection.md` | 版本表；接入代码中已包含组件集 ID |
| 组件 | `components/` | 用每个组件的独立页面替换 `first-component.md` 示例 |
| 演示 | `demos/` | 展示用组件搭建的界面 |
| 变更记录 | `changes.md` | 为组件集的每个版本编写一节 |

`--set` 的值为组件集 `set.json` 中的 ID，例如 `view`。模板会将其填入 `data-sf-sets` 接入代码、`SF_BOOT_CONFIG` 配置和标题中。省略 `--set` 时使用 `my-set`。如果 ID 包含大写字母或空格，`init` 会拒绝该 ID，且不会写入文件。此模板在 `docara.authoring.json` 中直接指定分区类型，取代按页面类型划分的四个目录：概览是着陆页，组件和变更记录是参考文档，接入和演示是文章。

如果组件集软件包已在 `simai-framework.lock.json` 中锁定，`footer` 区域中的 `shell.set-passport` 块会在每页底部显示组件集版本。详见[页脚中的组件集版本信息](/zh-hans/settings/layout-and-regions/)。

## 构建环境

Docara 随附锁定版本的 SIMAI Framework 及其 Composition Recipe 运行时。无需另外安装 Framework 或为它设置环境变量。

确保通过 `node` 命令可以运行 Node.js。如果 Node.js 安装在其他位置，请在构建环境中设置 `export DOCARA_NODE_BINARY=/path/to/node`。自动检查和 Docara 更新过程也需要这一设置。

无需构建即可用以下两条命令检查安装。`capabilities` 报告已安装 Docara 的版本及其功能，`doctor` 则检查项目契约的状态。

```bash
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
```

## 更新

运行 `php vendor/bin/docara upgrade` 更新 Docara；运行 `php vendor/bin/docara upgrade --rollback=latest` 可恢复到先前验证过的版本。具体流程和检查项见[更新 Docara](/zh-hans/build/update/)。

## 模板会创建哪些文件

使用 `--lang=ru` 生成的 `minimal` 项目具有以下文件结构：

```text
docara.json
docara.authoring.json
AGENTS.md
composer.json
composer.lock
vendor/
redirects.json
simai-framework.lock.json
assets/
contracts/
.docara/
  engine/
content/
  ru/
    section.json
    lang.json
    index.md
    index.page.json
    writing.md
    writing.page.json
    components.md
    components.page.json
    getting-started/
    how-to/
    reference/
    explanation/
```

使用 `--lang=en` 时，页面内容位于 `content/en/`。生成的站点为单语言站点，页面地址没有语言前缀，例如 `/`、`/writing/` 和 `/components/`。

四个目录对应四类文档：教程、操作指南、参考和说明。每个目录都包含一篇此类型的简短示例，供你替换为自己的内容。`docara.authoring.json` 启用页面类型检查，`AGENTS.md` 向 AI 助手说明同一套规范。详见[页面配置类型](/zh-hans/authoring/page-profiles/)。

## 另请参阅

- [项目文件](/zh-hans/start/project-files/) — 各文件和目录的用途。
- [CLI 命令](/zh-hans/reference/cli/) — `init`、`capabilities` 和 `doctor` 的全部选项。
