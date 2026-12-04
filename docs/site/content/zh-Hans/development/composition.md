---
description: Docara 界面的装配方式：布局定义区域，章节在区域内放置内容块，智能组件绘制最终元素。
tags: [composition, design, layout, section, block, atlas, preview]
---

# 界面组合

Docara 分三个层级装配界面。布局定义页面区域，章节在区域中安排内容块，智能组件或视图渲染最终元素。各层使用注册表中经过验证的描述进行配置，仍共用同一套模板系统。

## 三个层级

1. **布局**决定页面的几何结构和各区域的名称。
2. **章节**放入兼容区域，并在插槽中排列内容块。
3. **内容块**、智能组件或视图接收已验证的数据，通过共享注册表和 `SmartComponentGateway` 生成最终 HTML。

页面 Markdown 单独解析为内存中的强类型文档（Document IR）。组合层级与 `:::` 围栏的长度无关。

已验证的设置和解析后的 Markdown 会转换为共享的组合配方（Composition Recipe）。SIMAI Framework 的标准构建器据此生成 Composition Document，即完整的页面树。Docara 从树中还原各渲染器的输入并生成 HTML。此流程不会改写作者的源文件。

## 从源文件到页面

各步骤分别由注册文件描述：

| 步骤 | 文件或位置 | 职责 |
| --- | --- | --- |
| 布局 | `resources/layouts/docara.docs.json` | 区域、必需性和容器宽度 |
| 布局树 | `resources/views/layout.docara.docs.json` | 允许的元素和区域位置 |
| 区域 | 布局描述中的 `header`、`sidebar`、`main`、`outline`、`footer` | 提供插入位置，无需按组件 ID 编写代码分支 |
| 章节 | `resources/sections/docara.article.json`、`docara.header.json`、`docara.navigation.json`、`docara.outline.json`、`docara.shell.json` | 可用区域和允许的内容块 |
| 章节树 | `resources/views/section.docara.article.json`、`section.docara.header.json`、`section.docara.shell.json` | 允许的插槽 |
| 内容块 | `resources/blocks/content.document.json`、`content.markdown.json`、`content.smart.json`、`shell.element.json`、`shell.smart.json` | 内容块的数据模式与能力 |
| 智能组件 | 来自 Docara 软件包、SIMAI Framework 或项目 | 参数、视图、预设、插槽、资源和浏览器水合 |
| 视图 | 已注册的视图、预设或模板 | 最终 HTML、资源和来源记录 |
| 共享展示 | `src/PortableSite/SurfacePresentation.php` | Surface、Hero、Showcase 和 Promo 共用的外框 |

普通文档页经过以下步骤：

```text
Markdown 源文件
  -> 强类型 Document IR
  -> 布局 docara.docs
  -> 区域 main
  -> 章节 docara.article
  -> 插槽 content
  -> 内容块 content.document
  -> 自动生成 Composition Recipe
  -> Framework resolveRecipe
  -> Composition Document
  -> Docara 渲染器输入
  -> 如有智能组件叶节点，经 SmartComponentGateway
  -> 已注册的视图
  -> DeclarativePageRenderer：将各区域放入布局视图树
  -> PageBuilder 结果
```

## 兼容性检查

Atlas 为每个容器列出嵌套规则：`allowed_children`、`slots`、`min_children`、`max_children`、`order`、`max_depth` 和 `depth_semantics`。`relative_subtree_root_level_1` 表示每个容器从自身所在的第 1 层开始计数。

注册表在注册前会拒绝标记树（View Tree）中的未知节点类型、标签、属性、工具类、区域或插槽。项目配置只能选取已准入的 ID，不能指定类、回调、PHP 代码或模板路径。

### 共用展示方式时的归属

Surface 是承载作者内容的容器。Hero、Showcase 和 Promo 则是具有独立语义的强类型块，各自的描述决定了维护方、状态、参数和来源。它们使用同一个不可变的 Surface 展示模型装配外框的宽度、容器和背景，不可再嵌套在 Surface 中。整个页面和 `<head>` 仍归应用管理；`DeclarativePageRenderer` 负责将各区域放入布局树。

## 项目 Atlas

Atlas 列出页面可使用的全部布局、章节、内容块、视图、绑定和预设。运行 `docara atlas --json` 可查看结果，其数据仅来自已准入的 `DesignRegistry`、`SmartRegistry` 和 `BindingRegistry`。构建记录会保存 Atlas 指纹。Atlas 是注册表的派生视图，不能直接编辑为数据源。以下为自动生成的当前内容：

:::atlas_index {kind=layout,section,block,view,binding,preset}
:::

## 外壳部件

`docs`、`site` 和 `landing` 三种页面类型共用网站外壳。不同变体仅改变注册的展示方式，渲染流程保持一致。

| 界面部分 | 负责方 | 能力或展示方式 | 项目可否替换 |
| --- | --- | --- | --- |
| 标志与名称 | `docara.brand` 经 `docara.branding` 绑定 | `full`、`compact`、`logo`、`text` | 可通过已准入的品牌能力替换 |
| 页眉菜单 | `docara.navigation` | `header` | 可以 |
| 侧栏章节树 | `docara.navigation` | `tree` | 可以 |
| 移动端紧凑菜单 | `docara.navigation` | `compact` | 可以 |
| 页内目录 | `docara.toc` | `docara.outline` 绑定 | 可以 |
| 搜索 | 已注册的搜索智能组件 | 外壳中的搜索能力 | 可以 |
| 面包屑 | 已注册的智能组件 | 阅读导航 | 可以 |
| “上一页”和“下一页”链接 | 已注册的智能组件 | 阅读导航 | 可以 |
| 阅读设置 | `docara.preferences` | 侧栏面板 | 可以 |
| 页脚 | 软件包或项目智能组件 | 页脚能力 | 可以 |
| 整个文档：`<head>`、规范地址、元数据、资源列表 | `PageBuilder` 与应用 | 应用所有 | 不可以 |

`header`、`tree` 和 `compact` 是同一 `docara.navigation` 的三种视图。`BindingRegistry` 根据能力和提供程序描述选择视图。`SmartComponentGateway`、渲染器、`DeclarativePageRenderer` 和 `PageBuilder` 保持一致。如果未指定 `view`，保留原有默认行为。

项目自定义内容不能替换规范地址、语言元数据、构建记录、搜索和菜单的来源，或任意 `<head>` 片段。这些部分由应用管理，以便 `verify-static` 检查网站，并确保完整构建与单页构建得出相同结果。

## 外壳数据绑定

`shell.smart` 块的 `bind` 字段只能选择已注册的绑定。绑定将页面数据连接到已注册的智能组件，不能指定 PHP 函数或模板路径。内置注册表提供三种绑定：

| ID | 能力 | 智能组件 |
| --- | --- | --- |
| `docara.branding` | `shell.brand` | `docara.brand` |
| `docara.navigation` | `shell.primary-navigation`、`shell.secondary-navigation` | `docara.navigation` |
| `docara.outline` | `shell.outline` | `docara.toc` |

以下命令显示绑定的描述和来源：

```bash
docara list binding
docara inspect binding docara.navigation
docara schema binding
```

布局区域和章节声明与之兼容的能力。渲染之前，构建会拒绝未知绑定、不兼容的能力、传入由绑定管理的参数，以及替换软件包 ID 的尝试。项目 JSON 不能设置类、函数、PHP 文件路径、模板路径或其他任意文件路径。

## 自定义项目布局和内容块

项目可以在 `design/` 目录中添加自己的布局、章节、内容块和安全标记树，无需修改引擎。装配顺序仍然相同：

```text
布局 → 区域 → 章节 → 插槽 → 内容块 → 智能组件或安全元素
```

所有定义由一个 `DesignRegistry` 读取。内置 ID 属于软件包，项目 ID 属于 `docara.json` 中声明的命名空间：

```json
{"smart":{"namespace":"project"}}
```

示例中的项目 ID 必须以 `project.` 开头，不能替换 `docara.*`、`content.*`、`shell.*` 或 `ui.*`。遇到重复条目、符号链接、路径越过根目录或未知定义时，构建会停止。

### 文件

```text
design/
├── layouts/project.docs.json
├── sections/project.article.json
├── blocks/project.document.json
└── views/
    ├── layout.project.docs.json
    └── section.project.article.json
```

布局定义安全标记树、区域、区域默认值和文档的位置：

```json
{
  "schema": "docara.layout.v1",
  "key": "project.docs",
  "default": false,
  "view": "layout.project.docs",
  "configuration": {
    "container": {"max": 7},
    "scrollbar": {"preset": "overlay"},
    "content": {"gap": 0}
  },
  "document": {
    "region": "stage",
    "section": "project.article",
    "slot": "content",
    "block": "project.document"
  },
  "regions": {
    "stage": {
      "required": true,
      "default_enabled": true,
      "default_sections": [],
      "section_types": ["content"]
    }
  },
  "assets": []
}
```

章节声明可使用的区域、插槽和内容块。内容块从已经注册的安全渲染器类型中选择一种。JSON 不接受 PHP、模板路径、函数、任意 HTML 或 CSS。

要选用项目布局，请重置继承的配置分支：

```json
{
  "layout": {
    "$reset": true,
    "key": "project.docs"
  }
}
```

## 在项目中扩展外壳

项目通过允许的 `design/` 或 `smart/` 目录中的数据文件，以及对已准入绑定 ID 的引用来提供外壳部件。无需修改引擎的 `src/`。按以下顺序接入：

1. 在 `docara.json` 中选择命名空间。
2. 通过 `docara scaffold` 创建文件：先使用 `--dry-run`，再持计划哈希运行 `--apply`。
3. 验证描述、模式、命名空间和能力。
4. 用 `docara atlas --json` 核实元素的 `owner=project` 和 `support=project`。
5. 以真实页面为上下文，在独立预览中查看结果。
6. 最后执行完整的网站构建。

以下情况会中止构建：

- 项目 ID 与软件包或 SIMAI Framework 的 ID 冲突；
- 配置尝试覆盖由绑定管理的参数；
- 能力、区域或插槽与已有定义冲突；
- 路径越过根目录、经过符号链接或硬链接、忽略大小写时与其他路径相同，或指向任意文件；
- 外壳扩展尝试修改整个页面或 `<head>`。

入门模板含一个简单的页脚示例。项目的章节和内容块只允许已注册的 `project.footer-links` 进入 `footer` 区域。配置与 Markdown 均不选择 PHP 文件或模板路径。常规的项目智能组件提供程序负责查找组件、视图和资源。

页脚作为外壳部件使用，`project.install-builder` 和 `project.product-configurator` 则作为页面内容。三者通过相同的注册表和 `SmartComponentGateway`。本网站使用的项目元素如下：

:::atlas_index {support=project}
:::

## 预览

预览没有独立渲染器。`PreviewKernel` 调用常规的 `PortableSiteBuilder`，使用相同的 Markdown 解析、`DesignRegistry`、`SmartComponentGateway`、渲染器、资源构建器、`DeclarativePageRenderer` 和 `PageBuilder`，然后从生成的页面中提取所需部分。

### 完整组合

:::internal_preview {size=tall title="区域组合"}
[查看结果](/zh-hans/demonstrator-results/regions-composed/)
:::

### 文档页面类型

:::internal_preview {size=tall title="文档页面类型"}
[查看结果](/zh-hans/demonstrator-results/preset-docs/)
:::

### 着陆页类型

:::internal_preview {size=tall title="着陆页类型"}
[查看结果](/zh-hans/demonstrator-results/preset-landing/)
:::

### 命令

`docara preview smart|region|layout|page` 将所选部分构建到 `.docara-preview/output/<target>/`：

```bash
docara preview page --page=/zh-hans/components/blocks/alert/
docara preview layout --page=/zh-hans/components/blocks/alert/
docara preview region --page=/zh-hans/components/blocks/alert/ --selector=main
docara preview smart --page=/zh-hans/components/blocks/alert/ --selector=ui.alert
```

自动化时可添加 `--json`。使用 `--watch` 可监视所选页面的所有依赖，包括该语言的界面文案，以及实际用到的软件包或项目布局、章节、内容块、智能组件、模板和资源：

```bash
docara preview region --page=/zh-hans/components/blocks/alert/ --selector=main --watch
```

输出目录包含三个文件：

- `artifact.html`：所选的确切片段。
- `index.html`：与常规构建相同的页面，可用浏览器检查。
- `preview.json`：资源、来源、依赖和哈希。

所需的本地 CSS、JS、SIMAI Framework 文件和页面资源一并发布到该目录。请通过 HTTP 打开 `.docara-preview/output/<target>/` 中的 `index.html`。常规构建记录和其他页面不会复制到这里。预览也不会覆盖常规的 `build_*` 目录。

无关项目智能组件的变更不会触发重建。如果实际使用的项目元素或软件包元素内有文件修改、新增或删除，该页面会重建一次。`target_only=true` 标志根据依赖关系和重建结果得出，不会预先设定。

### 预览为何不会进入发布结果

预览结果隔离在 `.docara-preview/`，不算正式构建。其记录包含 `build.purpose=preview`，所以 `verify-static` 会以 `PREVIEW_BUILD_PURPOSE_FORBIDDEN` 拒绝。保护依据来自构建记录本身，无需在旁边添加额外标记。发布时应进行常规完整构建。

## 检查

```bash
php vendor/bin/phpunit --filter 'DesignRegistryTest|ProjectDesignCompositionTest|PreviewKernelTest'
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
```

请勿将项目 ID 写入引擎的 PHP 代码或模式枚举。如果需要新的可执行渲染器或 API，应作为独立的平台扩展开发。

## 另请参阅

- [布局区域](/zh-hans/settings/layout-and-regions/)：网站作者如何设置区域
- [智能组件](/zh-hans/development/smart-components/)：组件描述、提供程序和网关
- [架构](/zh-hans/development/architecture/)：从 Markdown 到 HTML 的构建流程
- [开发者与 AI 代理 SDK](/zh-hans/development/developer-sdk/)：`inspect`、`schema`、`scaffold` 和 `preview` 命令
- [术语表](/zh-hans/reference/glossary/)
- [开发示例](/zh-hans/development/examples/)
