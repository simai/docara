---
description: 使用 upgrade 命令更新 Docara，验证候选版本并离线回滚。了解底层 update 命令，以及如何手动从 2.x 迁移到 3.0。
tags: [更新, upgrade, update, 回滚, rollback, 迁移-3]
---

# 更新 Docara

在项目目录中显式运行一条命令，即可执行常规更新。Docara 不会在后台自动更新，构建和预览时也不会访问网络获取更新。

## 常规更新

```bash
git status --short
php vendor/bin/docara upgrade
```

Docara 会自动执行以下操作：

1. 检查项目本地的 Composer 运行时、PHP、文件归属、Framework 锁文件和未完成的事务。
2. 在当前主版本内，选择满足 `composer.json` 约束的最新稳定次版本或补丁版本。
3. 在 `.docara/upgrades/<id>/` 下构建独立的候选版本。
4. 在隔离的项目副本中，使用候选版本运行 `doctor`、`validate project`、引擎同步、生产构建和 `verify-static`。
5. 再次核对所有输入的哈希。
6. 只有检查全部通过后，才替换依赖项、引擎和已验证的构建。

任一步骤失败时，Docara 都会在本地恢复原来的 `composer.lock`、`vendor/`、引擎和最近一次通过验证的构建。Markdown、示例、资源、配置、翻译、Smart 和设计源文件以及 Framework 锁文件均保持原样。

## 检查和精确的更新计划

```bash
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.6.0 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
```

`--to` 只接受精确的稳定版本号 `X.Y.Z`。分支、`dev`、`latest`、版本范围和预发布版均不受支持。目标版本必须属于当前主版本且满足项目的 Composer 约束。`composer.json`、`composer.lock`、引擎、内容、示例、资源、配置、Framework 锁文件或原有已验证构建的任何变动都会使计划失效。

## 离线回滚

```bash
php vendor/bin/docara upgrade --rollback=latest
# 也可以使用 apply 输出中的确切 rollback_id
php vendor/bin/docara upgrade --rollback=<id>
```

应用更新前，Docara 会在本地保留新旧两套依赖项，因此回滚不依赖 Packagist 或其他外部服务。如果应用更新后运行时又被修改，自动回滚会停止，以免覆盖后续工作。

## 新的主版本

`upgrade` 只在当前主版本范围内执行更新。如果在 Docara 2.x 项目中请求其他主版本，例如 `upgrade --to=3.0.0`，命令会返回 `MAJOR_UPGRADE_REQUIRED`。手动迁移步骤见下文[从 2.x 迁移到 3.0](#从-2-x-迁移到-3-0)。

## 缺少文件归属清单的旧项目

Docara 不会自动删除或移动旧引擎。如果项目已有文档但还没有 `.docara/engine`，请先创建项目本地运行时，并显式接管由软件包管理的引擎。此步骤只需执行一次：

```bash
composer require simai/docara:^3.0
php vendor/bin/docara capabilities --json
php vendor/bin/docara update --dry-run --adopt --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --verify --json
php vendor/bin/docara upgrade --check --json
```

执行 `--apply` 前请查看试运行列出的操作。接管只会创建由软件包管理的 `.docara/engine`，保留 Markdown、配置、示例和资源。如果在接管前运行 `upgrade`，Docara 会返回 `UPGRADE_ENGINE_ADOPTION_REQUIRED` 并给出上述步骤。接管后，后续兼容更新都可以使用 `upgrade`。

## 底层命令 `update`

`update` 用于根据可验证的文件归属清单，将已选确切版本的引擎同步到软件包管理的 `.docara/engine`：

```bash
php vendor/bin/docara update --verify --json
php vendor/bin/docara update --dry-run --json
php vendor/bin/docara update --apply --json
php vendor/bin/docara update --rollback=latest
```

不指定操作时，`update` 执行 `--verify`。它不会运行 Composer，也不会更改依赖锁文件。不要手动编辑 `.docara`、`vendor/` 或 `build_production`。`--dry-run` 和 `--apply` 通过不可变的计划哈希关联。

`init --update` 已停用。调用时会返回错误，并提示先运行 `update --verify`，然后执行 `--dry-run`，最后显式执行 `--apply`。

## 从 2.x 迁移到 3.0

Docara 3.0 是新的主版本。请按以下步骤手动迁移 2.x 项目。项目的 Markdown、配置、翻译和资源不需要重写。

### 主要变化

#### 软件包内置 Framework

Docara 3.0 系列内置来自公共仓库 `simai/ui` 的固定 SIMAI Framework 发行版，以及 Composition Recipe 运行时。Core 来自 `distr/`，Smart 来自同一次提交的 `distr/smart/`。对应关系为：3.0.0–3.0.5 使用 `ui-82fc0ba882ba`，3.1.0–3.5.0 使用 `ui-25beeb814ae8`，3.6.0–3.9.1 使用 `ui-32c7a64e4575`，3.10.0–3.11.1 使用 `ui-7153f7a9c092`，3.12.0–3.12.2 使用 `ui-c3015f76bcc2`，3.13.0–3.13.1 使用 `ui-2a671352d67b`，3.14.0–3.14.2 使用 `ui-b4a77681f0a7`，3.14.3 使用 `ui-7fb26d395af2`，3.15.0–3.17.0 使用 `ui-141822273efe`，3.18.0–3.19.0 使用 `ui-dc9fc39aeb26`，3.20.0 使用 `ui-73df5d1b4d4c`，3.21.0–3.22.0 使用 `ui-da57c86bfa12`，后续版本使用 `ui-23a7f858ed53`。构建无须额外的 Framework 副本，可从构建环境和 CI 中移除 `DOCARA_SIMAI_UI_ROOT` 和 `SIMAI_UI_ROOT`。这两个可选变量仅用于改用实现相同 Recipe 规范的其他发行包。

构建机仍需安装 Node.js 20+ 以执行 Recipe 运行时。如果 `node` 不在 `PATH` 中，请设置 `DOCARA_NODE_BINARY`。构建后的站点仍是静态站点。

#### 项目的 Framework 锁文件

- Docara 2.18 附带的 `simai-framework.lock.json` 可以原样用于软件包内置的发行版。
- 如果锁文件指定更旧的 Smart 版本，构建会改用旧的可移植 Smart 副本。若要使用软件包内置的发行版，请用 `vendor/simai/docara/stubs/portable/simai-framework.lock.json` 替换项目锁文件。

#### `sf-admin-menu` 和 `sf-table` 组件

`sf-admin-menu` 和 `sf-table` 已移入 SIMAI 的商业组件包，免费发行版不再提供。请修改使用这些组件的页面。例如，可以用普通 Markdown 表格代替 `sf-table`，详见 [Markdown 表格](/zh-hans/authoring/markdown/#表格)。

#### 新项目与命令行

- `docara init` 支持 `--template=minimal|showcase` 和 `--lang=en|ru`。默认模板是英文 `minimal`，包含首页、页面编写指南和组件页面，使用一种语言及无前缀路由。要生成组件目录，运行 `init . --template=showcase --lang=ru`。详见[快速入门](/zh-hans/start/quick-start/)。
- 不带参数的 `docara` 和未指定类别的 `docara list` 会列出命令，`docara --version` 显示版本。完整列表见 [CLI 参考](/zh-hans/reference/cli/)。

#### 构建输出

- 公共资源统一发布在 `<base_url>_docara/`，不会在 `/ru/_docara/` 等各语言前缀下重复生成。
- Docara 写入页面的内置文案（模式参考表的标题、Atlas 索引文本、默认的 `internal_preview` 标题和模板示例说明）跟随页面语言。没有对应翻译时使用英文。
- 组件目录元数据（`_docara/component-catalog.json` 中各条目的 `metadata`）包含 Docara 版本 `release`，以及指向发布标签的 `source_url` 和 `history_url`。`revision`、`author` 和 `changed_at` 字段已移除，请更新读取这些字段的外部工具。

#### 环境要求

软件包的 `composer.json` 要求 PHP 8.2+ 和 `ctype`、`dom`、`intl`、`json`、`libxml`、`mbstring` 扩展。缺少其中任一扩展时，Composer 会拒绝安装 Docara 3.0。

### 迁移步骤

在项目目录中执行以下步骤。

#### 1. 保存当前状态

```bash
git status --short
```

提交或备份尚未完成的变更，并保存最近一次通过验证的 `build_production`，以便恢复。

#### 2. 安装 Docara 3.0

```bash
composer require simai/docara:^3.0 -W
```

`-W` 允许 Composer 同时更新 Docara 及其依赖项。

#### 3. 同步项目引擎

```bash
php vendor/bin/docara update --verify
php vendor/bin/docara update --dry-run
php vendor/bin/docara update --apply
```

`--verify` 检查文件归属，`--dry-run` 列出确切操作，`--apply` 按计划原子更新软件包管理的 `.docara/engine`。内容、`docara.json`、章节和页面配置都保持原样。如果项目还没有文件归属清单，请使用 `--adopt` 进行试运行，详见[缺少文件归属清单的旧项目](#缺少文件归属清单的旧项目)。

#### 4. 检查 Framework 锁文件

查看 `simai-framework.lock.json` 中的 `runtime.pair_id`：

```bash
php -r 'echo json_decode(file_get_contents("simai-framework.lock.json"), true)["runtime"]["pair_id"], PHP_EOL;'
```

以下值会使用软件包中的发行版构建：`ui-23a7f858ed53`（当前发行版）、`ui-da57c86bfa12`（Docara 3.21.0–3.22.0）、`ui-73df5d1b4d4c`（Docara 3.20.0）、`ui-dc9fc39aeb26`（3.18.0–3.19.0）、`ui-141822273efe`（3.15.0–3.17.0）、`ui-7fb26d395af2`（3.14.3）、`ui-b4a77681f0a7`（3.14.0–3.14.2）、`ui-2a671352d67b`（3.13.0–3.13.1）、`ui-c3015f76bcc2`（3.12.0–3.12.2）、`ui-7153f7a9c092`（3.10.0–3.11.1）、`ui-32c7a64e4575`（3.6.0–3.9.1）、`ui-25beeb814ae8`（3.1.0–3.5.0）、`ui-82fc0ba882ba`（3.0.0–3.0.5），以及 `ui-4f5e5067afeb-smart-7d932ed51408`（Docara 2.18 的锁文件）。如果是其他值，请替换锁文件：

```bash
cp vendor/simai/docara/stubs/portable/simai-framework.lock.json simai-framework.lock.json
```

#### 5. 查找已移除的组件

```bash
grep -rn "sf-admin-menu\|sf-table" content
```

修改查找到的页面。

#### 6. 移除 Framework 环境变量

如果 `DOCARA_SIMAI_UI_ROOT` 和 `SIMAI_UI_ROOT` 仅用于指定构建所需的 Framework 副本，可以将它们从构建环境和 CI 中删除。

#### 7. 构建并验证

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

打开 `http://127.0.0.1:8000`，检查首页、嵌套页面、搜索、主题切换及使用组件的页面。随后按照[部署到托管服务器](/zh-hans/build/hosting/)和[发布与回滚](/zh-hans/build/publish/)中的流程发布该目录。

此后可使用 `php vendor/bin/docara upgrade` 在 3.x 内执行兼容更新。

## 另请参阅

- [发布与回滚](/zh-hans/build/publish/)
- [更新错误代码](/zh-hans/reference/errors/upgrade/)
- [upgrade 命令](/zh-hans/reference/cli/)
