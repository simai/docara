---
tags: [安装, install, 入门]
---

# 快速入门

从空目录开始，按照下面的步骤创建一个能通过 HTTP 访问的页面。构建需要 PHP 8.2 或更高版本，以及 `ctype`、`dom`、`intl`、`json`、`libxml` 和 `mbstring` 扩展，还需要 Composer 和 Node.js 20 或更高版本。这些工具只需安装在执行构建的计算机或服务器上，生成的网站是静态的。

## 1. 创建项目

在项目目录中安装 Docara 的稳定版软件包。Composer 会从 Packagist 下载它。

```bash
mkdir /path/to/my-docara
cd /path/to/my-docara
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

Composer 将实际安装的版本锁定在 `composer.lock` 中，`vendor/bin/docara` 始终运行当前项目的版本。`init` 接受空目录，也可以在只包含经过校验的 `composer.json`、`composer.lock` 和已安装 `simai/docara` 的 `vendor/` 的目录中运行。已有的 `.git/`、`.gitignore`、`.gitattributes`、`.DS_Store` 和 `AGENTS.md` 会原样保留。

可指定绝对路径或相对于当前目录的路径。省略路径时，`init` 在当前目录运行。其他模板见[模板与构建环境](/zh-hans/start/templates/)。

## 2. 构建生产目录

```bash
php vendor/bin/docara build production
```

生成的网站位于 `build_production`。

## 3. 验证静态输出

```bash
php vendor/bin/docara verify-static build_production
```

命令成功后再继续。验证器检查页面、站内链接及其锚点、资源、搜索、解析后的计划、组件目录和 Framework 投影。

## 4. 通过 HTTP 打开网站

```bash
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

终端出现以下消息后：

```text
Server started on http://127.0.0.1:8000
```

在浏览器中打开 `http://127.0.0.1:8000`。如果 Docara 首页可以打开、导航能够跳转且样式正常加载，说明预览成功。服务器占用当前终端，检查完成后按 `Ctrl+C` 停止。

请通过 HTTP 预览。直接用 `file://` 打开 `build_production/index.html` 无法验证简洁 URL、`base_url`、搜索和资源加载。

## 修改页面

1. 打开 `content/en/index.md`（俄语模板使用 `content/ru/index.md`）。
2. 修改标题或正文。
3. 在完成过一次全量构建后，运行 `php vendor/bin/docara build production --page=/`。
4. 再次运行 `verify-static`。
5. 重启 HTTP 预览，或运行不带 `--no-build` 的 `serve production`，让它在预览前重新构建网站。

普通 Markdown 页面无需配套的 JSON 文件。全站配置位于 `docara.json`；只有目录需要可继承的配置时才添加 `section.json`，只有单个页面需要专门配置时才添加同级的 `<page>.page.json`。模板提供这些文件是为了演示用法。

`--page` 适用于修改已有页面的 Markdown 源文件。添加、重命名或删除 `.md` 文件，或者更改路由、菜单、全局配置或 Framework 锁文件后，请运行全量构建：`php vendor/bin/docara build production`。

模板设置了 `default_locale`、显式的 `locales` 注册表、不带语言前缀的 `locale_routing` 和声明式的 `redirects_file`。添加第二种语言的方法见[多语言站点](/zh-hans/authoring/multilingual-site/)。若需构建另一个版本的文档，请为它创建独立的站点变体和输出目录。

## 哪些文件应纳入 Git

将 `init` 生成的文件提交到仓库，包括 `.docara/engine/`。`docara update` 和 `docara upgrade` 会使用这些文件检查项目。依赖和构建产物应排除在版本控制之外。可以使用以下 `.gitignore`：

```text
/vendor/
/build_*
/.docara-preview/
/.docara-qa/
/.docara/upgrades/
```

生成的站点旁边还有 `build_production.docara/`，其中的构建报告供 `verify-static` 使用。`/build_*` 规则同时排除了这个目录和 `build_*.docara-lock` 锁文件。

## 接下来阅读

- [模板与构建环境](/zh-hans/start/templates/)：了解 `init` 创建了哪些文件，以及如何检查安装。
- [项目文件](/zh-hans/start/project-files/)
- [组件的工作原理](/zh-hans/start/component-model/)
- [教程：制作第一个着陆页](/zh-hans/start/first-landing/)
- [编写页面](/zh-hans/authoring/)
- [配置站点](/zh-hans/settings/)
- [验证构建](/zh-hans/build/verify/)
- [发布与回滚](/zh-hans/build/publish/)
- [网站托管](/zh-hans/build/hosting/)
- [在 CI 中构建](/zh-hans/build/ci/)
