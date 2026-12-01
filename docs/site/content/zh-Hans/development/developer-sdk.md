---
title: 开发者与 AI 代理 SDK
description: 通过 Docara 命令安全地查找、创建、验证和预览项目组件及布局，支持手动操作和 AI 代理。
tags: [development, sdk, smart, design, mcp, ai, safety]
---

# 开发者与 AI 代理 SDK

开发者和 AI 代理可以通过这套命令为项目添加自定义组件或布局，无需修改 Docara 本身。SDK 的检查和预览使用与常规构建相同的注册表和页面构建器，通过 SDK 检查的组件也可以构建到网站中。

## 快速操作

在项目根目录中运行：

```bash
docara capabilities --json
docara doctor
docara list smart
docara inspect smart ui.alert --json
docara schema smart --json

docara scaffold smart project.notice-card --dry-run
docara scaffold --apply=<plan_id>
docara validate smart project.notice-card
docara preview smart --page=/zh-hans/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/zh-hans/project-demos/ --json
```

`capabilities` 应是 AI 代理运行的第一条命令。它列出当前安装版本的 Docara 支持的操作、参数和模式。代理应以这些结果为准，避免套用其他项目或更新版本的规则。

完整的组件创建示例见教程[第一个项目组件](/zh-hans/start/first-component/)。

## 分步说明

命令行、`--json` 输出和可选的 MCP 都使用同一组 Docara 服务，遵循相同的检查规则。

### 1. 查找已有资源

```bash
docara doctor --json
docara list smart --json
docara atlas --json
docara inspect smart project.install-builder --json
docara schema smart --json
```

这些命令只读取数据。结果包含操作、对象、结果代码、维护方、数据来源的文件路径及具体位置，以及处理建议。

### 2. 生成计划并预览

```bash
docara scaffold smart project.notice-card --dry-run
docara preview smart --page=/zh-hans/project-demos/ --selector=ui.dropdown
docara test smart ui.dropdown --page=/zh-hans/project-demos/ --json
```

`--dry-run` 不写入文件。它会显示计划创建的文件路径和内容、当前文件的指纹（哈希值），以及计划编号 `plan_id`。预览使用与构建相同的代码生成页面片段，输出到独立目录，不会发布到网站。

在脚本中使用 `--json` 提取计划编号：

```bash
PLAN_ID="$(docara scaffold smart project.notice-card --dry-run --json | php -r '$r=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR); echo $r["data"]["plan_id"];')"
```

### 3. 应用计划

```bash
docara scaffold --apply="$PLAN_ID" --json
docara validate smart project.notice-card --json
```

执行时只应用试运行生成的计划。写入之前，Docara 会再次核对所有指纹。遇到以下情况时命令会停止，保留原有文件：

- 试运行之后配置或文件已更改；
- 目标文件已经存在，或其名称仅大小写与现有文件不同；
- 路径通过 `..` 或链接指向项目目录以外；
- 写入目标是 Docara 自身文件、锁文件、构建产物或项目外的目录。

### 操作被拒绝时

```text
SDK_WRITE_PATH_UNSAFE
source: .docara-preview
pointer: /operations/preview/output
suggestion: remove the unsafe symlink and repeat dry-run
```

请修正项目源文件中的问题，重新查找并试运行以生成新计划。不要编辑计划、报告或构建记录。代码含义和处理方法见[开发工具错误](/zh-hans/reference/errors/developer/)。

## 可查看的对象

`list`、`inspect` 和 `schema` 支持组件（`smart`）、布局（`layout`）、视图（`view`）、章节（`section`）、内容块（`block`）、提供程序（`provider`）、测试数据（`fixture`）、状态（`state`）和模式（`schema`）。纯文本和 `--json` 以不同方式展示同一份 `docara.operation_result.v1` 结果。每条诊断都有稳定代码、级别、维护方、值的来源、文件位置和建议。

`schema smart --json` 返回 SIMAI Framework 维护的原始 `manifest.json` 模式。Docara 在此基础上应用 `docara.smart_admission.v1` 准入规则，文件格式保持一致。因此可直接用该模式验证脚手架生成的 `manifest.json`。

`inspect smart` 用统一的方式描述 Framework、Docara 和项目组件。组件格式为 `sf.smart_artifact_abi` 版本 `1.0.0`，`provider_adapter` 和 `template_abi` 字段说明提供程序如何接入该组件。旧格式名 `sf5.smart.artifact.v1` 仅作为兼容别名（`storage_compatibility_alias`）保留。

## SDK 的写入范围

`scaffold` 只能在 `smart/` 或 `design/` 中新建文件。它不会覆盖已有组件，也不能写入 `src/`、`resources/`、`content/`、`assets/`、锁文件、构建产物或其他仓库。通过 `..` 跳出目录、符号链接、硬链接、重复的命名空间和已过期的计划都会被拒绝。

组件脚手架遵循 SIMAI Framework 5 智能组件格式。设计脚手架会生成相互关联的布局及其视图、章节及其视图，以及一个内容块。生成的文件可立即通过检查，并可在页面 JSON 设置中选用；后续可在模式允许的范围内继续修改。

## 视觉检查

```bash
docara qa smart ui.dropdown --page=/zh-hans/project-demos/ --dry-run --json
```

命令会生成独立预览和截图计划，涵盖宽屏和窄屏、浅色和深色主题、从左到右和从右到左的书写方向。计划指定具体截图对象：组件、区域或整套布局。

接下来分三步进行：

1. 用浏览器执行器（可选的开发工具）生成参考截图草稿。
2. `docara qa --finalize-reference=<草稿编号>` 检查截图并确认基准；其编号对应页面、场景、截图路径和各图像的指纹。
3. 再用执行器截取当前状态，运行 `docara qa --verify=<计划编号>` 与基准对比。

所有场景都必须有截图，且不能存在无障碍访问错误、浏览器控制台错误、横向滚动或与基准不符的差异。Docara 会根据截图本身重新计算差异，核实报告结果。

对 `test layout` 和 `qa layout` 来说，`--page` 指定的页面必须实际使用该布局。否则命令以 `SDK_TEST_LAYOUT_CONTEXT_MISMATCH` 或 `QA_LAYOUT_CONTEXT_MISMATCH` 停止，不会用相似的页面替代。

## 面向 AI 代理的 MCP

本地 MCP 服务器单独运行：

```bash
php vendor/simai/docara/tools/mcp-docara/server.php
```

它向代理提供同样的操作：`capabilities`、`doctor`、`list`、`inspect`、`schema`、计划、`validate`、`test` 和 `qa`。服务器没有独立的校验或渲染逻辑，默认只读。如需允许代理应用计划，请先自行审查，然后使用 `--allow-writes` 重启服务器。即使启用写入，也只允许在项目目录内应用该确切的 `plan_id`。MCP 仅在开发者的计算机上运行，网站本身无需 MCP。

## 何时进行完整构建

修改现有页面时，可以只构建该页来检查结果。如果添加、重命名或删除页面，或更改共享设置、`lang.json` 或注册表，则应完整构建，使菜单、搜索和构建记录同步更新。
