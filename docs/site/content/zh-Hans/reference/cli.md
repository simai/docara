---
description: "Docara 命令参考，包括构建、验证、预览、更新和 SDK 命令。在站点目录中通过 php vendor/bin/docara 运行这些命令。"
---

# CLI 命令

在包含 `docara.json` 和 `simai-framework.lock.json` 的站点目录中，使用项目附带的 `php vendor/bin/docara` 运行命令。不带参数的 `docara` 和未指定对象类型的 `docara list` 都会列出可用命令。`docara --version` 显示已安装的版本。本页省略 Symfony Console 的通用选项，例如 `--help`、`--quiet` 和 `--verbose`。

Developer/AI SDK 命令的 `--json` 参数会返回稳定且可机器读取的操作结果及退出码。

## `init`

```bash
php vendor/bin/docara init [path] [--template=minimal|showcase|set] [--lang=en|ru] [--set=<id>]
```

在空目录中创建项目。如果目录仅包含经过验证的项目本地 `composer.json`、`composer.lock`，以及已安装 `simai/docara` 的 `vendor/`，也可以使用。路径可以是绝对路径或相对路径，默认为当前目录。

- `--template`（`-t`）选择模板：`minimal`（默认，包含首页、页面编写指南和组件页）、`showcase`（组件目录、着陆页、多级指南和项目 Smart 组件示例）或 `set`（SIMAI Framework 组件集站点，含概览、接入、组件、演示和变更记录）。
- `--lang` (`-l`) — 模板内容的语言：`en`（默认）或 `ru`。仅当 `--lang=ru` 时，`showcase` 才可用；与 `--lang=en` 组合将导致错误且不会保存任何内容。
- `--set` — 用于 `--template=set`：来自其 `set.json` 的集合 ID，例如 `view`（默认为 `my-set`）。模板会将其写入连接字符串和标头中。仅允许小写拉丁字母、数字和连字符，且必须以字母开头；其他 ID 将导致错误且不会被写入。
- `--update` (`-u`) — 保护标志：命令将终止并报错，不会执行任何创建操作，且会提示明确的执行顺序：先运行 `update --verify`，然后 `--dry-run`，最后 `--apply`。

## `build`

```text
php vendor/bin/docara build [environment] [--page=/public/url/]
```

默认环境 — `local`，构建结果目录 — `build_<environment>`。发布结果请使用 `build production`。构建是原子化的：若出现错误，前一次构建结果将被保留。

首次全量构建成功后，使用 `--page` 可快速更新一个已有页面：

```bash
php vendor/bin/docara build production --page=/zh-hans/components/inline/badge/
```

Docara 会检查已接受的全量构建记录，在编译其他页面之前选定路由，再使用同一个 PageBuilder 生成所选页面的 HTML。导航和搜索沿用此前的全量构建。添加、删除、重命名页面，或更改菜单、`docara.json` 或 Framework 锁文件后，请省略 `--page` 重新执行全量构建。

如果 `docara.json` 中设置了 `site_url`，构建过程还将生成 `sitemap.xml`、`robots.txt` 和 `llms.txt`，并设置绝对的 `canonical`/`hreflang` 以及 Open Graph 标签；详情请参见 [网站地址与搜索引擎](/zh-hans/settings/site-address/)。

## `verify-static`

```text
php vendor/bin/docara verify-static [directory] [--receipts=DIR]
```

无参数时将检查 `build_production`。构建记录从相邻目录 `<directory>.docara/` 中读取；`--receipts` 可显式指定目录，例如用于已部署到主机的副本。该检查不执行项目 PHP 代码：它读取静态目录、receipts 和 manifest，并输出包含 `html_pages`、`local_references_checked` 以及 `broken` 列表的 JSON。详情请参见[静态结果验证](/zh-hans/build/verify/)部分。

如果站点配置了 `site_url`，验证器还会检查 `sitemap.xml`、`robots.txt` 和 `llms.txt` 的格式，以及所有地址是否位于 `site_url` 下。站点地图中的每个地址都应对应已构建且可索引的页面，每个此类页面也都应列入站点地图。此类错误标记为 `reference: "@discovery-files"`。

## `portal-artifact`

```text
php vendor/bin/docara portal-artifact [environment] --release=TAG --repository=OWNER/NAME --commit=SHA [--product-version=VERSION] [--output=DIR]
```

将门户构建（`docara.json` 包含 `portal` 部分）从 `build_<environment>` 打包为归档文件 `<product>-<version>-portal.tar.gz`，生成对应的 `.sha256` 文件和 `simai.io.portal-artifact` 证明文件。若不指定参数，则默认使用 `build_production`，若不指定 `--output` 参数，则输出文件将保存在 `build_<environment>.portal/` 目录下。在写入前，该命令会逐页验证：语言、标题、描述、`canonical`（在 `site_url` 下）、门户首页链接以及一个框架配对。详情请参见 [门户构建指南](/zh-hans/build/portal/)。

## `serve`

```text
php vendor/bin/docara serve [environment] [--host=localhost] [--port=8000] [--no-build]
```

构建所选环境并启动内置 PHP 服务器。`--host` 设置地址（默认为 `localhost`），`--port`（`-p`）设置端口（默认为 `8000`）。使用 `--no-build` 时，服务器将直接打开已构建并验证过的目录，无需重新构建。服务器将持续运行，直到按下 `Ctrl+C`。

## `capabilities`

```bash
php vendor/bin/docara capabilities [--json]
```

报告已安装的 Docara 版本和精确修订号、`docara.ai_contract` 版本、可实际执行的命令及参数、模式、SDK 对象类型、构建记录、跟踪信息以及更新和回滚功能。这些信息直接来自应用程序和模式注册表；不存在独立维护的 AI 命令清单。使用 `--json` 获取 JSON 输出。

## `doctor`

```bash
php vendor/bin/docara doctor [--json]
```

检查项目的实际契约，包括配置、Smart 组件注册表、设计构件、绑定和模式目录，并报告相应指纹。使用 `--json` 获取 JSON 输出。

## `upgrade`

```bash
php vendor/bin/docara upgrade [path]
php vendor/bin/docara upgrade --check --json
php vendor/bin/docara upgrade --to=3.0.1 --dry-run --json
php vendor/bin/docara upgrade --apply=<plan-sha256> --json
php vendor/bin/docara upgrade --rollback=<id|latest> --json
```

显式启动的 `upgrade` 会在当前 major 版本内选择并验证兼容的稳定 patch/minor 版本，符合 Composer 约束条件。在应用前，候选版本将经过 doctor、验证、引擎同步、生产构建和 `verify-static` 检查。若出错，则触发补偿恢复，恢复原始 lock、依赖项、引擎及已验证的构建。

- `--check` — 检查是否存在兼容的更新；
- `--to` 指定精确的稳定目标版本，格式为 `X.Y.Z`；
- `--dry-run` — 生成并保存一个不可变的验证计划；
- `--apply` — 根据其 SHA-256 应用计划，如果输入未发生变化；
- `--rollback` 按 ID 或 `latest` 回滚已应用的更新，无需联网；
- `--json` — 以 JSON 格式输出结果。

主要版本、移动引用和过时的计划被拒绝；请求其他主要版本返回 `MAJOR_UPGRADE_REQUIRED`。主要版本之间的切换请参见页面 [从 2.x 升级到 3.0](/zh-hans/build/update/#从-2-x-迁移到-3-0)。

## `update`

```bash
php vendor/bin/docara update [path] --verify
php vendor/bin/docara update [path] --dry-run
php vendor/bin/docara update [path] --apply
php vendor/bin/docara update [path] --rollback=<id|latest>
```

同步 package-owned `.docara/engine` 至已安装版本。不带标志时执行 `--verify`；可同时指定一个操作。

- `--verify` 验证所有权并报告变更；
- `--dry-run` 生成 hash-bound 计划并显示具体操作；`--diff` 是其别名；
- `--apply` 仅应用原子替换引擎拥有的状态的未变更计划，并保存回滚；
- `--rollback` 先验证清单与哈希值，再恢复之前的引擎状态；
- `--adopt` 仅可与 dry-run 一起使用，以明确接受项目而不包含所有权 manifest；
- `--json` 会提供稳定且可被机器读取的响应和退出码。

更新操作不会覆盖 `content/**`、`assets/**`、`docara.json`、`section.json`、`.page.json`、语言文件或由项目维护的 `composer.lock`。

## `list`

```bash
php vendor/bin/docara list [kind] [--json]
```

无视图时列出命令。有视图时列出 SDK 注册的实体：`page`、`source`、`smart`、`binding`、`layout`、`view`、`section`、`block`、`provider`、`fixture`、`state` 或 `schema`。`page` 视图显示物理的 Markdown 页面。使用 `--json` 会以 JSON 格式输出结果。

```bash
php vendor/bin/docara list page --json
```

## `inspect`

```bash
php vendor/bin/docara inspect <kind> <id> [--json]
```

显示一个已注册的对象及其所有权和来源信息。类型：`page`、`source`、`smart`、`binding`、`layout`、`view`、`section`、`block`、`provider`、`schema`、`fixture` 或 `state`。使用 `--json` 会以 JSON 格式输出结果。

```bash
php vendor/bin/docara inspect page /zh-hans/start/ --json
php vendor/bin/docara inspect source simai-framework:component.buttons --json
```

## `schema`

```bash
php vendor/bin/docara schema <kind> [--json]
```

显示 SDK 表面的当前 JSON Schema：`smart`、`layout`、`view`、`section`、`block`、`binding`、`authoring`、`documentation-source`、`documentation-tracking`、`capabilities`、`upgrade-plan`、`upgrade-result`、`upgrade-journal` 或文件名 `*.schema.json`。使用 `--json` 会以 JSON 格式输出结果。

## `validate`

```bash
php vendor/bin/docara validate <kind> [id] [--json]
```

使用与构建相同的生产服务验证项目、页面、文档源、Smart或设计构件。类型：`project`、`page`、`source`、`smart`、`layout`、`view`、`section` 或 `block`。使用 `--json` 会以 JSON 格式输出结果。

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /zh-hans/start/ --json
```

可选的 `docara.authoring.json` 为页面指定一个内置的页面配置类型：`landing`、`article`、`tutorial`、`how_to`、`reference` 或 `explanation`。若没有该文件，则不会进行模板检查。检查会报告可量化的结构空缺，并保留带有 `review_required` 状态的语义检查清单；它不会调用 AI，也不会修改 Markdown。文件格式和模板详情请参见页面 [页面模板](/zh-hans/authoring/page-profiles/)。

## `scaffold`

```bash
php vendor/bin/docara scaffold page [<route>] --type=how_to --title="..." [--locale=zh-Hans] [--json]
php vendor/bin/docara scaffold <kind> <id> [--locale=zh-Hans] [--title="..."] \
  [--profile=how_to] [--source=<id>] [--entity=<key>] --dry-run [--json]
php vendor/bin/docara scaffold --apply=<plan-sha256> [--json]
```

生成基于哈希的模板计划，并仅在显式情况下应用。类型：`smart`、`design` 或 `page`；`id` 为 artefact ID 或相对本地化路由的页面路径。在不使用 `--dry-run` 时，命令将立即根据页面类型模板创建页面。若无 `<route>` 路径，则根据页面类型和标题生成路径，例如 `how-to/rotate-the-keys`。参见 [页面配置文件](/zh-hans/authoring/page-profiles/#按类型创建页面)。

- `--locale` — 页面的配置化本地化， 默认为网站的主本地化；
- `--title` — 页面标题；
- `--type` — 页面类型，同 `--profile`；
- `--profile` — 页面内置配置；
- `--template` — 从 `docara.authoring.json` 中的模板：页面按顺序获取其分区，详情请参见 [「页面模板」](/zh-hans/authoring/page-templates/);
- `--source` — 设置了的文档源 ID；
- `--entity` — 源实体的稳定键；
- `--dry-run` — 生成确定性计划以进行验证；
- `--apply` 在重新验证输入后，按 SHA-256 应用指定计划；
- `--json` — 以 JSON 格式输出结果。

```bash
php vendor/bin/docara scaffold page guides/new-page \
  --locale=zh-Hans --title="新页面" --profile=how_to --dry-run --json
php vendor/bin/docara scaffold --apply=<plan-sha256> --json
```

Scaffold 仅适用于缺失的 Markdown。对于现有页面，直接进行编辑，然后运行 `validate`、build 和 `verify-static`。支持源码感知的 scaffold 会从契约中获取标题和可测量的结构，但不会生成未知的 API 或示例：

```bash
php vendor/bin/docara scaffold page /zh-hans/components/new-component/ \
  --source=simai-framework --entity=component.new-component \
  --locale=zh-Hans --profile=reference --dry-run --json
```

## `documentation`

```bash
php vendor/bin/docara documentation status [--source=<id>] [--kind=<kind>] [--status=<status>] [--json]
php vendor/bin/docara documentation accept --source=<id> --key=<key> \
  --route=<route> --example=<case>=<example-id> \
  --review=ai_verified|human_reviewed --dry-run [--json]
php vendor/bin/docara documentation accept --apply=<plan-sha256> [--json]
php vendor/bin/docara documentation linkage [--source=<id>] [--today=<yyyy-mm-dd>] [--json]
```

操作：`status`、`accept` 或 `linkage`。可选的 `documentation_tracking` 可将 Markdown 和通用示例与公开的源项目契约进行匹配。

- `--source` — 设置了的文档源 ID；
- `--kind` — 按实体类型过滤；
- `--status` — 按状态过滤报告；
- `--key` — 源实体的稳定键；
- `--route` — 源语言环境页面的公开路由；对于 `page_sources` 源无需指定，其键本身就是页面地址；
- `--example` — 对应示例场景 `case=example/id`，该参数可重复使用；
- `--review` 指定 `ai_verified`（默认）或 `human_reviewed`；
- `--exclude-reason` — 故意排除实体并提供具体原因；
- `--dry-run` — 生成带哈希绑定的构建计划；
- `--apply` 按 SHA-256 应用指定的计划；
- `--today` — 用于 `linkage`：与旧名称有效期进行比较的日期；
- `--json` — 以 JSON 格式输出结果。

`linkage` 根据标准 `simai.linkage` 对页面与 SIMAI Framework版本进行比对，如果源代码中设置了 `linkage`：识别出描述组件变更的页面（自版本 `since` 起变更），并引用变更日志中的说明。构建过程将相同内容写入 `build_<environment>.docara/framework-linkage.json`，并不会因发现匹配项而中止。

`status`、`validate` 和 build 仅读取输入；构建会生成 `build_<environment>.docara/documentation-status.json`，但不会因编辑状态而中止。例外是 `documentation_tracking.strict_sections`：严格栏目中状态为 `changed` 或 `missing` 的页面会中止构建，`status` 以代码 1 退出。只有在未更改 hash-bound 计划的情况下，才能修改 `documentation.lock.json`。

```bash
php vendor/bin/docara documentation status --source=simai-framework --kind=component --json
php vendor/bin/docara documentation accept \
  --source=simai-framework --key=component.buttons \
  --route=/zh-hans/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
```

## `translations`

```text
php vendor/bin/docara translations status [--locale=en] [--status=stale] [--kind=page|lang] [--check] [--json]
php vendor/bin/docara translations accept --locale=en --key=<key> --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --locale=en [--key=<key> ...] [--prefix=<prefix>] [--status=<status>] [--kind=page|lang] --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

操作：`status` 或 `accept`

- `--locale` — 目标本地化；
- `--status` — 按状态过滤报告；对于 `accept` — 接受该过滤后报告中显示的所有内容；
- `--kind` — `page` 或 `lang` 用于 `lang.json` 键；`status` 不带 `--kind` 会显示两种类型，`accept` 不带 `--kind` 作用于页面（`page`）；
- `--key` — 翻译键；重复以接受键值集；
- `--prefix` — 接受所有以前缀开头的 `unverified` 和 `stale` 键，例如分区 `guide/`;
- `--review` 指定 `ai_verified`（默认）或 `human_reviewed`；
- `--exclude-reason` 有意排除指定的语言区域与键组合；必须明确说明原因；
- `--dry-run` — 生成可验证的构建计划；
- `--apply` — 原子性地应用精确的 SHA-256 计划；
- `--check` — 用于 `status`：当存在阻止发布的问题（重复键、缺少源页面的页面、缺少英语译文的界面文案）时以错误退出；适用于 CI；
- `--json` — 以 JSON 格式输出结果。

一个 `--key` 没有 `--prefix` 和 `--status` 会生成单个键的旧计划（可配合 `--exclude-reason` 使用）。多个键、前缀或状态会生成集合计划：在 `accepted` 中是被接受的 `unverified` 和 `stale` 项，在 `skipped` 中是其他状态的采样项，其状态未发生变更。空采样将导致错误 `TRANSLATION_ACCEPT_SELECTION_EMPTY`。

在 `translation_tracking.mode: "publish-current"` 模式下，构建仅发布最新的翻译，并列出延迟的页面和字符串；参见 [多语言网站](/zh-hans/authoring/multilingual-site/)。

`status` 仅读取源代码和 lock 文件。当启用 `translation_tracking` 时，常规构建还会生成构建记录 `build_<environment>.docara/translation-status.json`；发现的问题将以警告形式输出，不会导致构建失败。`--apply` 仅更新指定的 lock 文件，且仅当所有输入的 hash 与计划一致时才会生效。

## `locale`

```text
php vendor/bin/docara locale add <code> [--default] [--label=<label>] [--direction=ltr|rtl] [--dry-run] [--json]
```

操作：`add`。代码是 BCP 47 语言标签，包含两位或三位字母语言代码：`en`，`de`，`fr-CA`。

- `--default` 将此语言设为默认语言（`default_locale`）；该语言必须已经有可发布的首页 `content/<code>/index.md`；
- `--label` — 语言切换器中的标签；默认为该语言本身的名称；
- `--direction` — `ltr` 或 `rtl`；默认为语言的常规方向；
- `--dry-run` — 显示所有更改但不实际记录；
- `--json` — 以 JSON 格式输出结果。

命令将语言添加到 `docara.json`，创建 `content/<code>/lang.json`，并启用 `translation_tracking`。如果还没有页面，也会创建首页草稿。使用 `--default` 时，命令会让路由使用语言前缀，并在 `redirects.json` 中为先前默认语言的旧地址添加重定向。所有文件会一起写入，任何一步失败则一个也不写。详见[多语言站点](/zh-hans/authoring/multilingual-site/)。

## `atlas`

```bash
php vendor/bin/docara atlas [--json]
```

显示由允许的注册表构建的确定性设计图谱：设计制品、智能组件及其预设和绑定及其视图。`--json` 以 JSON 格式输出结果。

## `preview`

```bash
php vendor/bin/docara preview <target> [--page=/route/] [--selector=<id>] [--json]
php vendor/bin/docara preview <target> --watch [--interval=250] [--max-cycles=0]
```

沿生产流程渲染受限预览。`target`：`smart`、`region`、`layout` 或 `page`。

- `--page` — 公共路由，用于定义生产环境上下文；
- `--selector` — Smart组件的id或用于特定目标的区域名称；
- `--json` — 以 JSON 格式输出结果；
- `--watch` — 使用仅 PHP 工具监控目标的依赖关系；
- `--interval` — 检查间隔（单位：毫秒，默认值为 `250`）；
- `--max-cycles` — 观测循环上限；`0` — 直至中断。

## `test`

```bash
php vendor/bin/docara test <kind> <id> [--page=/route/] [--json]
```

检查并渲染一个声明的 fixture 智能组件或布局通过 PreviewKernel。`kind`：`smart` 或 `layout`。`--page` 指定生产环境上下文的公开路由，`--json` 输出结果为 JSON。

## `qa`

```bash
php vendor/bin/docara qa report [--env=local] [--top=10] [--html] [--min-score=N] [--json]
php vendor/bin/docara qa review-packet [route] [--env=local] [--json]
php vendor/bin/docara qa <smart|region|layout> <id> --page=/route/ --dry-run [--json]
php vendor/bin/docara qa --finalize-reference=<draft> [--json]
php vendor/bin/docara qa --verify=<plan-sha256> [--json]
```

`qa report` 检查构建好的网站 `build_<env>/`，并为文档评分（0 到 100）。它会输出评分、评分分组以及“优先修复”清单，并生成文件 `build_<env>.docara/quality-report.json`。网站必须先由同一命令 `build <env>` 构建完成。

- `--env` — 检查哪个构建， 默认为 `local`；
- `--top` — 在「优先修复」列表中显示的条目数量，默认为 10；
- `--html` — 同时生成 `build_<env>.docara/quality-report.html`；该文件不会对外发布；
- `--min-score` — 严格模式：当评分低于指定数值时，退出码为 1 且返回 `QUALITY_SCORE_BELOW_MINIMUM`。不带参数时使用 `docara.authoring.json` 中的 `quality.min_score` 值。

`qa review-packet` 在 `build_<env>.docara/review-packets/` 中生成单页（带地址）或整个网站（无地址）的语义审核问题，附带页面文本、用户角色和来源信息。Docara 不会对此进行回复：这些问题由人工或 AI 助手完成。详情请参见页面 [「文档质量」](/zh-hans/authoring/documentation-quality/)。

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/bin/docara qa review-packet /zh-hans/start/quick-start/ --env=production
```

`smart`、`region` 和 `layout` 类型计划或检查可选的浏览器、无障碍（a11y）和视觉检查，基于生产路径的独立预览。

- `--page` 指定待检查页面的公开路由；配合 `--dry-run` 使用时必须提供。
- `--dry-run` — 发布预览并生成确定性场景计划。不使用 `--dry-run` 且 `--page` 非空（且未使用 `--verify` 或 `--finalize-reference`）时，命令将返回 `QA_DRY_RUN_REQUIRED`；
- `--finalize-reference` — 检查基准草稿并将其 manifest 绑定到新的不可变计划；
- `--verify` — 根据SHA-256构建计划验证外部QA报告；
- `--json` — 以 JSON 格式输出结果。

## 第一次运行并验证

```bash
mkdir /path/to/site
cd /path/to/site
composer require simai/docara:^3.0
php vendor/bin/docara init . --lang=ru
php vendor/bin/docara capabilities --json
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```
