---
description: "Docara 术语表，解释文档和错误消息中的锁文件、清单、预设、Smart 组件、构建记录等术语。"
tags: [术语, 术语表, lock, manifest, preset]
---

# 术语表

Docara 的配置字段、文件和错误消息会使用一些英文术语。本页列出这些术语的含义和相关文档。其他参考资料见[参考文档](/zh-hans/reference/)。

## 项目与设置

- **项目模板（template）**：`docara init` 用来创建项目的一组文件，如 `minimal` 或 `showcase`。见[模板与构建环境](/zh-hans/start/templates/)。

- **页面前置元数据（front matter）**：Markdown 文件开头两行 `---` 之间的内容，可包含标题、描述、标签和其他页面属性。见[Markdown](/zh-hans/authoring/markdown/#页面元数据)。

- **页面配置文件（sidecar，`<page>.page.json`）**：与 Markdown 页面放在一起的可选 JSON 文件，其设置仅对该页生效。见[站点、分区与页面](/zh-hans/settings/levels-and-inheritance/)。

- **页面预设（preset）**：`docs` 适用于有菜单和目录的文档，`landing` 适用于不显示这两者的着陆页。见[布局区域](/zh-hans/settings/layout-and-regions/#两种页面类型)。

- **重置（`$reset`）**：清除某一组继承配置的键。见[继承与重置示例](/zh-hans/settings/levels-and-inheritance/#继承与重置示例)。

- **模式（schema）**：规定配置文件必须满足的 JSON Schema，各文件通过 `schema` 字段指定它。见[JSON 模式](/zh-hans/reference/schemas/)。

- **路由（route）和 slug**：页面在网站中的路径。默认路由与 Markdown 文件路径相对应。可以在页面配置文件中用 `slug` 更改路径。见[菜单与分区](/zh-hans/authoring/navigation/)。

- **base_url 和 site_url**：前者是站点在服务器上的部署路径，后者是站点的完整公开地址。见[站点地址与搜索引擎](/zh-hans/settings/site-address/)。

- **语言区域（locale）**：使用 BCP 47 标签标识的站点语言，例如 `ru`、`en` 和 `fr-CA`。**回退语言（fallback）**用于补充当前语言缺少的界面文字。见[多语言站点](/zh-hans/authoring/multilingual-site/)。

- **文件归属（ownership）**：`.docara/engine/ownership.json` 中的清单，区分软件包管理的文件（**package-owned**）和项目维护的文件（**project-owned**）。升级 Docara 时只更改归软件包管理的文件。见[更新 Docara](/zh-hans/build/update/)。

- **重定向（redirect）**：使用旧地址访问时，将读者引导至新地址的页面。见[重定向](/zh-hans/authoring/redirects/)。

## 组件与界面

- **SIMAI Framework**：Docara 用于构建站点界面的组件库。Docara 软件包内含其锁定版本。

- **Framework 锁文件（`simai-framework.lock.json`）**：记录站点使用的 SIMAI Framework 精确版本、组件描述及文件哈希的文件。见[Framework 锁文件](/zh-hans/reference/framework-lock/)。

- **组件清单（manifest）**：Smart 组件的机器可读描述，包含参数、状态、模板、资源和版本。构建器使用它验证组件调用。见[Smart 组件](/zh-hans/development/smart-components/)。

- **Smart 组件**：拥有独立清单的界面元素，例如 `ui.button` 或 `docara.navigation`。见[ui.* Smart 组件](/zh-hans/components/simai-framework/smart-ui/)。

- **Docara 类型化组件（typed）**：有固定语法并接受参数验证的 Docara 内容块，例如 `:::card` 或 `:::steps`。**行内组件**在一行文本中使用，例如 `:badge[...]`。见[组件的工作原理](/zh-hans/start/component-model/)。

- **参数和插槽（props、slots）**：参数是调用组件时传入的命名值，例如 `type=info`；插槽是放置嵌套内容的位置，例如按钮内的文本。构建器会根据组件说明检查两者。

- **命名空间与提供方（namespace、provider）**：命名空间是组件名的前缀，例如 `ui.`、`docara.` 或项目名；提供方负责使用该前缀的全部组件。见[Smart 组件](/zh-hans/development/smart-components/)。

- **渲染器（renderer）**：将 Markdown 或组件调用转换为 HTML 的构建模块。

- **原生 Markdown**：不使用组件的常规 Markdown，包括标题、列表、链接、表格、代码和脚注。

- **组件状态（lifecycle）**：`supported` 表示可以使用；`admission_pending`、`framework_gap` 或 `deferred` 表示尚未准入。见[组件目录](/zh-hans/components/)。

- **组件准入（admission）**：核对组件描述、参数、模板和示例是否匹配锁定的 SIMAI Framework 版本，以确认该组件是否可在 Docara 中使用。准入前，其状态为 `admission_pending`。

- **布局（layout）**：页面由哪些区域构成以及各个区域显示的内容。**布局区域（regions）**包括 `header`、`sidebar`、`main`、`outline` 和 `footer`。区域包含**分区（section）**，分区包含**内容块（block）**。见[布局区域](/zh-hans/settings/layout-and-regions/)。

- **视图树（View Tree）**：布局或分区的可验证标记树，由允许使用的标签、属性和 SIMAI Framework 工具类构成。见[界面组合](/zh-hans/development/composition/)。

- **视图（view）**：已注册的组件或分区呈现方式，由模板或标记树定义。例如，`docara.navigation` 提供 `header`、`tree` 和 `compact` 视图。见[界面组合](/zh-hans/development/composition/)。

- **站点外壳（shell）**：围绕页面正文的公共界面，包括页眉、菜单、目录、搜索和页脚。项目可以通过绑定替换这些部分。见[界面组合](/zh-hans/development/composition/#外壳部件)。

- **数据绑定（binding）**：站点外壳中 Smart 组件的数据来源，例如提供给 `docara.navigation` 的菜单树。

- **Atlas**：项目中可用的布局、分区、内容块、视图和绑定的目录，可通过 `docara atlas` 查看。见[界面组合](/zh-hans/development/composition/)。

- **Hero 与 Surface**：Hero 是着陆页首屏，Surface 是包裹一部分内容的带样式区域。**遮罩（overlay）**在背景图上叠加一层暗色，使上面的文字清晰可读。见[首屏](/zh-hans/components/layout/hero/)和[Surface](/zh-hans/components/layout/surface/)。

## 构建与验证

- **构建环境（environment）**：`build` 后的名称，例如 `local` 或 `production`。构建结果写入 `build_<environment>`。production 是对外服务的生产站点，staging 是上线前验证用的副本。见[构建网站](/zh-hans/build/php-only/)。

- **资源（asset）**：页面除 HTML 外所需的文件，如样式、脚本、字体和图片。构建器将用到的资源复制到输出目录，并记录其哈希。

- **运行时（runtime）**：在读者浏览器中运行的 SIMAI Framework 和组件 CSS、JavaScript。精确版本由 Framework 锁文件确定。

- **修订版本（revision）**：用提交哈希标识的 Git 源代码版本。Framework 锁文件固定 SIMAI Framework 的修订版本。

- **构件（artifact）**：一次交付或一个构建步骤的产物，例如 Framework 分发的组件文件、页面计划或页面文档。

- **规范地址（canonical）**：供搜索引擎识别页面的首选地址。Docara 会将它写入各页；设置 `site_url` 后会生成完整网址。见[站点地址与搜索引擎](/zh-hans/settings/site-address/)。

- **构建记录（receipt）**：存放在输出目录旁 `build_<environment>.docara/` 中的文件，记录生成了什么以及所用的输入。`verify-static`、`build --page` 和 `inspect` 会读取这些记录。

- **已解析页面计划（resolved page plan）**：页面继承设置后的最终配置及其来源。见[JSON 模式](/zh-hans/reference/schemas/#构建生成的页面计划)。

- **值的来源（provenance）**：记录各项设置最终由哪个文件赋值的信息。见[追溯设置值的来源](/zh-hans/settings/levels-and-inheritance/#查明设置值的来源)。

- **Composition Recipe 与 Composition Document**：前者是 Docara 交给 SIMAI Framework 构建器的页面描述，后者是构建器返回的完整页面树。见[架构](/zh-hans/development/architecture/)。

- **verify-static**：验证构建输出目录中的页面、链接、锚点、资源、搜索和构建记录的命令。见[验证构建](/zh-hans/build/verify/)。

- **遇错关闭（fail closed）**：输入无效时停止构建，不尝试猜测作者的意图。见[安全性](/zh-hans/reference/security-and-errors/)。

- **哈希（SHA-256）**：文件内容的指纹。构建器据此判断文件是否发生变化。

## 开发

- **试运行与按哈希应用（dry-run、hash-bound apply）**：先输出变更计划及其标识符，再应用指定的计划。如果输入文件已改变，则拒绝应用。见[开发者和 AI 智能体 SDK](/zh-hans/development/developer-sdk/)。

- **预览（preview）**：将单个页面、区域或组件构建到 `.docara-preview/` 目录以供检查。预览结果不能作为站点发布，`verify-static` 会拒绝它。见[界面组合](/zh-hans/development/composition/#预览)。

- **测试样例（fixture）**：可验证的组件调用示例，供测试比较输出结果。

- **SDK 与 MCP**：供开发者和 AI 智能体使用的命令（`inspect`、`schema`、`scaffold`、`validate`、`preview`、`test`、`qa`），以及通过 MCP 协议提供相同命令的可选适配器。见[开发者和 AI 智能体 SDK](/zh-hans/development/developer-sdk/)。
  
