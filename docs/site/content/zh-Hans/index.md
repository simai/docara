:::hero {space=6 layout=centered padding=2xl effect=text-flow}
# 用 Markdown 构建文档网站

Docara 将 Markdown 文件构建为静态网站，提供导航菜单、搜索和多语言支持，并在发布前检查链接。网站可以托管在 GitHub Pages 或其他托管平台上。

[开始使用](/zh-Hans/start/quick-start/)

[查看文档](/zh-Hans/start/)
:::

::::grid {space=7 columns=3 gap=4}
:::card
### 像维护代码一样维护文档

```markdown
# 快速入门
安装软件包并创建网站。

1. composer require simai/docara
2. docara init .
```

文档以普通 Markdown 文件的形式与项目一起保存。编辑一个文件即可更新对应页面。GitHub 保存版本历史，你可以通过拉取请求提交修改。
:::

:::card
### 可直接发布的静态网站

:icon[check_circle]{scheme=success} 构建网站\
:icon[check_circle]{scheme=success} 检查链接和搜索功能\
:icon[check_circle]{scheme=success} 发布到 GitHub Pages

网站直接在 GitHub 上构建，可发布到 GitHub Pages 或其他托管平台。
生成的网站只包含静态文件，无需运行应用服务器或数据库，访问速度快。在 GitHub Pages 上还可免费托管。
:::

:::card
### 丰富的内置区块

:badge[步骤]{size=1} :badge[卡片]{size=1} :badge[选项卡]{size=1} :badge[图表]{size=1} :badge[表格]{size=1}
:badge[提示]{size=1} :badge[首屏]{size=1} :badge[分栏]{size=1} :badge[示例]{size=1}

用这些区块组合出参考文档、操作指南或着陆页。
:::
::::

## 工作流程

::::grid {columns=3 gap=4}
:::card
### 1. 编写 Markdown

```markdown
## 安装
在终端中运行：
`composer require simai/docara`
```

每个页面都是 `docs/` 目录下的一个文件。区块也用 Markdown 编写，例如 `:::steps`、`:::tabs` 和 `:::card`。
:::

:::card
### 2. 推送到 GitHub

```bash
git commit -m "添加安装说明"
git push
```

像提交代码一样，运行 `git push` 或提交拉取请求。
:::

:::card
### 3. 网站自动更新

```text
✓ 构建   ✓ 检查   ✓ GitHub Pages
```

GitHub Actions 构建并检查网站，然后将其部署到 GitHub Pages。
如果检查失败，线上网站继续使用原版本。
:::
::::

:::container {width=full space=7}
可直接使用的 GitHub Actions 工作流文件见
[在 CI 中构建](/zh-Hans/build/ci/)。
:::

## 页面区块

下面都是可交互的示例。切换选项卡即可查看生成示例的 Markdown 源码。

:::::tabs
### 步骤

::::example
```markdown
:::steps {current=2}
1. 创建项目。
2. 添加页面。
3. 发布网站。
:::
```
::::

### 卡片

::::example
```markdown
::::grid {columns=3}
:::card
#### Markdown

页面是带标题和列表的纯文本文件。
:::

:::card
#### JSON

用于配置网站、章节和页面。
:::

:::card
#### PHP

一个 Composer 包即可完成构建和检查。
:::
::::
```
::::

### 选项卡

::::example
````markdown
:::tabs
### Composer
```bash
composer require simai/docara:^3.0
```
### 压缩包
下载压缩包并解压到空目录。
### 结果
生成的网站位于构建目录中。
:::
````
::::

### 代码

::::example
`````markdown
````php {title="config/site.php" highlight=3 numbers}
return [
    'name' => 'Docara',
    'locale' => 'zh-Hans',
];
````
`````
::::

### 终端

::::example
`````markdown
````bash {layout=terminal}
composer require simai/docara:^3.0
php vendor/bin/docara init .
php vendor/bin/docara build production
````
`````
::::

### 文件树

::::example
```markdown
:::tree
- content
  - zh-Hans
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
::::

### 图表

::::example
```markdown
:::diagram {title="发布文档页面" label="从 Markdown 草稿构建网站。检查通过后发布页面，否则修复错误并重新构建。"}
flowchart LR
  draft["Markdown 草稿"] --> build("构建网站")
  build --> check{"检查是否通过？"}
  check -->|是| publish["发布"]
  check -->|否| fix["修复错误"]
  fix --> build
:::
```
::::

### 折叠区块

::::example
```markdown
:::details
#### 构建中断怎么办？

Docara 会显示错误代码、出错的文件和修复方法。修改文件后重新构建即可。
:::
```
::::

### 提示

::::example
```markdown
:::alert {type=info}
#### 提示信息

请按正常流程继续操作。
:::
```
::::
:::::

## 面向团队和大型项目

::::grid {space=7 columns=3 gap=2}
:::card
:icon[translate]{size=2 container=square variant=tonal scheme=primary}

#### [多语言](/zh-Hans/authoring/multilingual-site/)

每种语言都有独立目录。Docara 能识别尚未跟上原文更新的译文，也可以配置为只发布最新译文。
:::

:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [无需服务器的搜索](/zh-Hans/settings/search/)

搜索索引随网站一起生成。搜索在读者的浏览器中完成，搜索词不会发送到服务器。
:::

:::card
:icon[dark_mode]{size=2 container=square variant=tonal scheme=primary}

#### [阅读偏好](/zh-Hans/settings/reader-preferences/)

读者可以选择浅色或深色主题，并调整字号和正文宽度。
:::

:::card
:icon[fact_check]{size=2 container=square variant=tonal scheme=primary}

#### [发布前检查](/zh-Hans/build/verify/)

Docara 会在发布前检查链接、文件和搜索功能。发现问题时，网站不会发布。
:::

:::card
:icon[package_2]{size=2 container=square variant=tonal scheme=primary}

#### [通过 Composer 安装](/zh-Hans/build/update/)

`simai/docara` 是一个标准 PHP 包，版本锁定在 `composer.lock` 中。
运行一条命令即可更新。如果更新失败，系统会自动恢复原版本。
:::

:::card
:icon[menu_book]{size=2 container=square variant=tonal scheme=primary}

#### [完整文档](/zh-Hans/start/)

每个区块都有可交互的示例。文档还介绍了所有设置以及构建和发布流程。
:::
::::

## 与 AI 智能体协作

Docara 可以独立使用。如果你使用 Claude Code 或 Codex 编写文档，可以安装 Docara 技能，让智能体了解网站的区块和规则，并通过构建检查修改。

::::grid {columns=3 gap=2}
:::card
:icon[language]{size=2 container=square variant=tonal scheme=primary}

#### 翻译页面

智能体负责翻译，Docara 检查译文是否保留了页面结构，以及原文更新后译文是否仍为最新版本。
:::

:::card
:icon[drive_file_move]{size=2 container=square variant=tonal scheme=primary}

#### 迁移资料

智能体可以将 README、`docs/` 目录中的文件和笔记整理成带有导航和搜索功能的 Docara 页面。
:::

:::card
:icon[edit_note]{size=2 container=square variant=tonal scheme=primary}

#### 根据描述生成页面

告诉智能体“添加一个安装说明页面，每种操作系统使用一个选项卡”，它就能用现有区块组装页面。
:::
::::

:::container {width=full space=7}
[了解如何安装技能](/zh-Hans/start/ai-agent/)。智能体负责构建和检查网站，由你决定何时发布。
:::

## 常见问题

:::details {layout=lines}
### 需要服务器和数据库吗？

不需要。构建产物是 HTML、CSS 和 JavaScript 静态文件。
只有执行构建的环境（本机或 GitHub Actions）需要 PHP 8.2+、Composer 和 Node.js 20+。
:::

:::details {layout=lines}
### 除了文档，还能制作其他页面吗？

可以。同一套区块可用于制作着陆页、产品页或示例集。首页可以使用内置的 `landing` 模板。
:::

:::details {layout=lines}
### 如何更新 Docara？

运行 `php vendor/bin/docara upgrade`。Docara 先在单独目录中用新版本构建并检查网站，成功后才会替换旧版本。发生错误时，原版本仍可使用。
:::

:::details {layout=lines}
### 必须使用 AI 吗？

不需要。编辑文件并运行常规命令即可完成所有操作。AI 智能体技能是可选功能。
:::

:::details {space=7 layout=lines}
### Docara 与 VitePress 和 Docusaurus 有何不同？

Docara 是通过 Composer 安装的 PHP 包，无需用 npm 安装。搜索、发布前链接检查和译文更新检查都是内置功能。
:::

:::surface {width=full tone=muted padding=xl space=0}
## 从一句话或三条命令开始

可以请智能体创建网站，也可以自行安装 Docara。网站既能在本机构建，也能在 GitHub Actions 中构建。

:button[交给智能体]{href=/zh-Hans/start/ai-agent/} :button[快速入门]{href=/zh-Hans/start/quick-start/ variant=outline scheme=on-surface}
:::
