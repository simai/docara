---
description: 了解智能组件的工作原理、ui.*、docara.* 和项目组件的维护方，以及如何声明、检查和接入组件。
---

# 智能组件

智能组件是可移植的界面元素。构建时会检查其描述（`manifest.json`）、视图、模板、样式和脚本。所有组件都经过同一流程：

```text
Markdown -> typed Document IR -> renderer registry
-> SmartComponentGateway -> DeclarativePageRenderer -> PageBuilder
```

Docara 根据注册信息确定渲染方式。提供程序注册表查出命名空间的维护方后，公共入口 `SmartComponentGateway` 负责检查描述、视图、预设、参数、模板和文件。出现未知或不安全的值时，构建停止。

## 组件的维护方

| 命名空间 | 提供方 | 用途 |
| --- | --- | --- |
| `ui.*` | 固定版本的 SIMAI Framework（`simai-framework.lock.json`） | SIMAI Framework 智能组件 |
| `docara.*` | Docara 软件包（`docara.package`） | Docara 页面外壳与导航 |
| 项目命名空间 | `project.<namespace>` | 某个网站专用的组件 |

`ui.alert`、`ui.button`、`docara.brand`、`docara.navigation`、`docara.toc` 和 `docara.preferences` 共用同一入口。旧名 `docara.header` 和 `docara.outline` 在组件描述中声明为别名，无需在代码中单独处理。

## 项目组件

在 `docara.json` 中声明一个命名空间：

```json
{"smart":{"namespace":"project"}}
```

组件只能放在 `smart/` 目录中。设置和 Markdown 均不能指定 PHP 类、函数或模板路径。

```text
smart/project.notice/
├── manifest.json
├── view/default.json
├── template/default.php
└── assets/notice.css
```

`manifest.json` 遵循 SIMAI Framework 智能组件格式。`docara init --template=showcase --lang=ru` 入门模板附带 `project.notice` 等完整示例；最小模板没有 `smart/` 目录。创建组件的步骤见[第一个项目组件](/zh-hans/start/first-component/)。在 Markdown 中可这样调用：

```markdown
:::project.notice
{"title":"项目组件","text":"通过共享流程构建。"}
:::
```

添加 `project.*` 组件无需修改 Docara 代码。如果名称重复、命名空间不属于项目、目录中有符号链接、路径通过 `..` 越界，或使用了未知的视图、预设、参数、模板或文件，构建都会停止。

### 入门模板中的示例

执行 `docara init --template=showcase` 后可打开 `/ru/project-demos/`。展示模板采用俄语，演示以下两个项目组件：

- `project.install-builder` 根据 `ui.input` 与 `ui.checkbox` 字段生成并复制 Composer 命令。
- `project.product-configurator` 在浏览器内计算演示价格。`ui.dropdown` 列表的选项是 `options` 插槽中的 `ui.list-item` 子组件，类型设为 `type=text`。

两个组件的 `default` 视图使用英语，俄语文案位于 `view/ru.json`。入门页面通过 `"view":"ru"` 调用。

示例不会请求服务器、下单、收款或执行命令。也可使用以下划线命名的别名 `project.install_builder` 和 `project.product_configurator` 调用，首选名称使用连字符。这四个 Framework 组件与其他组件使用相同的注册表和公共入口；在渲染 HTML 之前会根据固定版本验证其描述、模板、文件和浏览器行为。

此处的 `ui.list-item` 仅支持作为 `ui.dropdown` 的文本选项，不支持图标、头像、徽章或独立使用 `ui.list-item`。不能用 `items` 数组、自定义标记或 Framework 组件副本替代选项。

### 视图选择顺序

所有提供程序使用相同的规则：显式指定的 `view` 优先；未指定时由 `preset` 选择视图；两者均无则使用 `default`。这些设置来自组件数据，新增组件或变体无需给 Docara 的代码添加分支。

## 组件模板与文件

模板是普通 PHP 文件。Docara 按 SIMAI Framework 5 智能组件格式传入变量，无需使用专门的模板语言。

| 变量 | 内容 |
| --- | --- |
| `$id` | 节点标识符，字符串 |
| `$smart` | 组件全名 |
| `$manifest` | 已验证的组件描述，数组 |
| `$view` | 选定的视图，数组 |
| `$preset` | 选定的预设或空数组 |
| `$props` | 调用时传入且通过验证的参数，数组 |
| `$childrenHtml` | 子组件生成的 HTML，字符串 |
| `$slot` | 插槽名称或空字符串 |

输出参数时务必转义，例如 `<?= htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>`。`$view` 对象和 `SmartTemplateContext` 仅用于 Docara 软件包内的旧式模板，新模板不使用它们。

项目模板属于受信任的开发者代码。模板路径仅由组件目录、`manifest.json` 中的记录以及视图决定。样式和脚本同样在 `manifest.json` 中列出，经实际文件验证后，与其他构建资源一起加载到页面。

网站的界面文字来自 `content/<language>/lang.json`，页面正文来自 Markdown。组件描述和项目配置不用于存放文档正文。

### 组件格式

组件格式名为 `sf.smart_artifact_abi`，版本为 `1.0.0`，兼容标识符为 `sf-smart-artifact-abi-v1`，由 SIMAI Framework 维护。旧名称 `sf5.smart.artifact.v1` 仅指以前的文件布局。固定修订版 `b3cdff87563ff78e7eddf044048a4b298fc69036` 在 SIMAI Framework 5 和 Docara 中按相同规则传递视图、预设、插槽和水合行为。

`docara schema smart --json` 返回原样的 SIMAI Framework 模式 `smart.manifest.schema.json`；可直接用它验证脚手架的 `manifest.json`。Docara 的附加要求由独立规则集 `docara.smart_admission.v1` 检查，无需其他模式。`inspect smart ... --json` 以统一方式展示 `ui.*`、`docara.*` 和项目组件的格式；`provider_adapter` 和 `template_abi` 字段说明提供程序的接入方式。

## 检查

```bash
docara doctor
docara inspect smart project.notice --json
docara validate smart project.notice
docara build production
docara verify-static build_production
```

新增组件先生成计划：`docara scaffold smart project.name --dry-run`，再运行 `docara scaffold --apply=<plan_id>`。详见[开发者与 AI 代理 SDK](/zh-hans/development/developer-sdk/)。

完整构建和单页构建（`--page`）使用同一构建器。更改页面地址时需完整构建；若只修改现有页面的正文，可单独重建该页。

## 新增 SIMAI Framework 组件

本节面向 Docara 本身的开发者。仅修改 Markdown 解析器、模式或组件目录并不能启用新的 `:::ui.*` 调用；准入取决于精确的 `simai-framework.lock.json` 锁文件。

先确认普通 Markdown 或现成的 Docara 块无法解决问题，见[本章概览](/zh-hans/development/#如何扩展功能)。然后：

1. 按公开的 `sf.smart_artifact_abi` 和 `smart.manifest.schema.json` 添加组件描述，指定参数、渲染方式和不可变的源修订版本。
2. 将描述及提供程序的修订版本和 SHA-256 加入 SIMAI Framework 锁文件。
3. 列出所有必需文件，包括传递依赖。
4. 在 `resources/component-catalog/smart/` 中补充 Docara 使用该组件的具体信息，其范围不能超出组件描述。
5. 为有效和无效参数、约束、依赖和版本固定添加测试。
6. 在浏览器中验证行为、键盘交互、主题、不同屏宽和无障碍访问。
7. 编写一个 Markdown 文档页，并准备独立的测试数据。正文放在页面文件中，不要放入组件描述或 `lang.json`。

描述中声明的每个必需文件，都应纳入资源加载计划或按 Docara 规则说明排除原因。`verify-static` 将每个发布的 Framework 文件与锁文件核对，包括路径、类型、SHA-256 和集合完整性。在清理构建目录之前，系统会校验每个固定文件的内容，并确认文件集合覆盖已准入组件的全部依赖。

Framework 核心和工具类单独发布，路径与源发行目录 `distr` 保持一致，核心可找到自身部件，无需另外通过网络查找。目录中存在文件本身不代表组件已获准使用，还需要已验收的描述和 Docara 规则。Docara 不接入商业版 SIMAI 软件包的服务器处理程序、数据绑定和动作执行功能，机器可读的目录会列出此限制。

### 如何阅读组件目录

`authoring.parameters` 描述作者可填写的内容，与最终模板参数有所区别。`required: false` 表示允许省略该参数。只有 `atlas.example_props` 明确指定值时才有 `default`；否则在显式传参或应用预设前，该参数不存在。`preset` 是独立的可选参数。`validation` 包含字符串和数值的校验规则，`mirrors` 表示会自动填写的关联属性（例如无障碍名称）。`authoring.constraints` 完整保留描述中的 `allowed_combinations` 和 `requires`，避免开发者或 AI 代理组合不兼容的值。

构建要求目录信息与锁文件准入的描述完全一致。多余的记录文件、缺失的描述、不匹配的哈希或浮动的修订号都会中止构建。`docara.component_call.v1` 模式仅验证 `ui.*` 调用的结构，不决定组件准入。

Docara 的记录不能提高组件就绪级别，也不能扩大它的名称、类别或状态范围。受支持组件必须标为 `safe_to_suggest` 和 `safe_to_render`。状态以组件描述中的顺序排列，唯一例外是在 `consumer_policy.excluded_states` 中明确排除的状态。每一项排除都关联到具体的禁用属性和值组合，组合本身也必须通过模式检查。行为说明来自 Docara 规则，不照搬 Framework 中范围更广的说明。

已支持的调用方式、参数和示例见[组件参考](/zh-hans/components/)。

### 登记尚未实现的需求

如果渲染方式或准入资料尚未就绪，在 `resources/component-catalog/requirements/` 中添加不可执行的记录，状态设为 `admission_pending`、`framework_gap` 或 `deferred`。记录中应注明维护方、原因、临时替代方案和准入条件。该记录使差距可见，但不会启用调用。

不要将需求记录直接改为 `supported`。就绪后删除该记录，让能力从其实际来源进入目录：Markdown 类型、Docara 块描述，或锁文件已明确准入的智能组件资料。可用的能力必须有渲染方式、测试、文档和测试数据。构建中的 `_docara/component-catalog.json` 并非 SIMAI Framework 的主注册表，也不代表已可发布。旧 v1 描述模式只存在于软件包内部文件以兼容旧数据，不属于公开模式或第二种格式。
