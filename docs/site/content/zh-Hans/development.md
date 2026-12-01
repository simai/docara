# 开发 Docara

[开发者与 AI 智能体工作流程](/zh-hans/development/developer-sdk/#分步操作)介绍完整步骤：查找所需功能、制定计划、预览结果、试运行（`dry-run`，不写入更改）、按计划哈希应用更改，再验证结果。所有步骤都使用 Docara 的同一套内部服务。

本节面向开发 Docara 引擎的人员。普通网站作者无需修改主题，按照[快速入门](/zh-hans/start/quick-start/)准备 PHP、Composer 和 Node.js 20+ 即可构建。

## 指南

- [开始开发](/zh-hans/development/getting-started/)
- [架构](/zh-hans/development/architecture/)
- [界面组装](/zh-hans/development/composition/)：包括项目自定义布局和区块
- [Smart 组件](/zh-hans/development/smart-components/)
- [面向开发者和 AI 智能体的 SDK](/zh-hans/development/developer-sdk/)
- [测试](/zh-hans/development/testing/)
- [开发示例](/zh-hans/development/examples/)

## 如何扩展功能

从最简单的扩展方式开始：普通 Markdown、Docara 类型化组件，最后才是来自锁定版本 SIMAI Framework 的 Smart 组件。如果尚无可执行的接口约定，请登记需求并指明安全的替代方案。更改必须符合模式定义和组件清单，锁定确切修订版本，并通过反例测试和浏览器检查。

每次扩展都应选择能够解决问题的最简单构件。Framework 提供某个 Smart 组件并不意味着必须使用它。

### 1. 先考虑普通 Markdown

如果标题、正文、链接、列表、引用、代码块、图片或小表格已经足够，就使用普通 Markdown。

修改普通 Markdown 支持的功能时，要同步更新解析和输出测试、文档以及测试样例（fixture）。不要为绕过功能限制而开放原始 HTML。

### 2. 添加 Docara 类型化组件

如果某种语义区块反复出现，且 PHP 始终以相同方式渲染它，就适合使用类型化组件，例如 `card`、`steps`、`cta`、`features` 或 `columns`。

1. 在 `resources/component-catalog/typed/` 中添加一份描述文件。
2. 为新渲染器指定并锁定带版本号的标识符。
3. 明确作者可以使用的语法及其限制。
4. 添加测试样例和渲染器测试，覆盖有效调用和对无效调用的拒绝。
5. 为组件添加一个 Markdown 页面，并使用同一个 PageBuilder 验证。

渲染器只能使用经过验证的 SIMAI Framework 实用类和组件，不另建一套设计系统。

### 3. 接入 Smart 组件

如果需要某个特定的 SIMAI Framework 组件及其浏览器交互行为，请按以下步骤接入。

1. 向组件维护者获取清单，其中须列出参数、状态和不可变的修订版本。
2. 在 Framework 锁定文件中固定供应方和源码仓库的修订版本、资源及其 SHA-256。
3. 仅添加收紧清单约束的 Docara 元数据。
4. 检查参数、限制、依赖是否齐全，并测试主题、键盘操作、响应式布局和无障碍功能。
5. 添加独立的 Markdown 页面和测试样例。面向读者的文档正文应保留在页面中，不要移入清单、配置或 `lang.json`。

Docara 元数据不能扩展清单所允许的范围，也不能单独提高组件的就绪状态。完整的接入条件见[SIMAI Framework 组件](/zh-hans/development/smart-components/#新的-simai-framework-组件)。

### 4. 登记需求

如果渲染器、清单、资源或验收尚未就绪，请在 `resources/component-catalog/requirements/` 中添加一条不可执行的需求记录。

记录应包含：

- 负责人；
- 当前不可用的原因；
- 安全的替代方案；
- 可验证的接入条件；
- 符合实际情况的状态：`admission_pending`、`framework_gap` 或 `deferred`。

需求记录用于列出缺失的功能，不会使该功能变得可调用。

### 如何宣布功能就绪

不能直接将需求记录的状态改为 `supported`。

1. 删除需求记录。
2. 在负责该功能的位置添加可执行记录：普通 Markdown 功能集、类型化组件描述，或按锁定版本获准接入的 Smart 组件元数据。
3. 添加渲染器、测试、文档和测试样例。
4. 检查 Markdown 页面、机器可读目录、构建验证结果，以及在浏览器中的表现。
5. 仅声明这项功能的状态。

一条记录就绪并不代表 Docara 已达到发布条件或其他组件也已就绪。
