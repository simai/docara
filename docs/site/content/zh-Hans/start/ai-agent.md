---
description: 如何为 AI 智能体安装 Docara 技能，并让它创建网站、迁移文档、修改页面、检查构建结果和准备发布。
tags: [ai, 智能体, 技能, skill, claude, codex]
---

# 使用 AI 智能体

通过 Docara 技能，AI 智能体可以创建文档项目、编写页面、集成组件、构建并检查网站。智能体直接在你的项目目录中工作，你可以用自然语言交代任务。该技能按 Apache 2.0 许可证开放，只需使用 Docara 本身的工具。

## 安装

技能随 Docara 软件包一起提供：执行 `composer require simai/docara` 后，它位于项目的 `vendor/simai/docara/skills/docara` 目录中。在项目根目录中为它创建符号链接，这样每次执行 `composer update` 时，技能都会随 Docara 一起更新：

```bash
# Claude Code，用于所有项目
mkdir -p ~/.claude/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.claude/skills/docara
# Claude Code，仅用于当前项目
mkdir -p .claude/skills
ln -s ../../vendor/simai/docara/skills/docara .claude/skills/docara
# Codex
mkdir -p ~/.codex/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.codex/skills/docara
```

其他支持 [Agent Skills](https://agentskills.io/specification) 格式的智能体也可以使用这项技能。技能目录的位置请参阅相应智能体的文档。无论是否使用智能体，构建网站都需要 [PHP、Composer 和 Node.js](/zh-hans/start/templates/)。

## 可以交给智能体的任务

项目中有 `docara.json`，或者你在请求中提到 Docara 时，智能体会自行选用这项技能。例如：

- “为我的库创建一个英语和俄语文档网站。”
- “把 `docs/` 目录中的文档迁移到 Docara，并配置菜单。”
- “添加安装说明页，每种操作系统使用一个选项卡。”
- “将 Docara 更新到最新版本，并确认网站可以构建。”
- “构建报错了，请查明原因并修复。”

智能体通过 `docara capabilities --json` 了解项目所安装版本的功能，只使用该版本提供的命令。完成后，它会列出修改内容和执行过的检查。

## 发布

智能体会构建网站、运行 `verify-static` 并提供本地预览地址。生成的网站位于普通目录 `build_production/` 中，可以部署到[任何静态托管服务](/zh-hans/build/publish/)。生产服务器的访问权限、备份和部署授权由你管理；技能本身不会自动部署到生产服务器。

## AGENTS.md 文件

`init` 会在新项目中创建 `AGENTS.md`，其中列出页面规范和检查命令，即使没有安装技能，智能体也可以使用。Docara 技能还提供配置、组件、升级和故障排查方面的指导。

## 另请参阅

- [快速入门](/zh-hans/start/quick-start/) — 不使用智能体时的操作步骤。
- [开发者 SDK](/zh-hans/development/developer-sdk/) — 供智能体使用的 JSON 输出命令和 MCP 服务器。
- [文档质量](/zh-hans/authoring/documentation-quality/) — 如何检查智能体编写的内容。
