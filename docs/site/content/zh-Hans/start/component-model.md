# 组件的工作原理

编写文档页面时，请从普通 Markdown 开始。某一部分具有独立的语义、参数、状态或组合规则时，再使用组件。所有内容都遵循相同的构建流程：Markdown 和配置 → Recipe → 完整的 Composition Document → HTML。Docara 自动创建 Recipe，SIMAI Framework 的通用构建器负责检查页面结构。

Docara 使用类型化的 `DocumentIr` 读取 Markdown。Composition Document 则描述最终页面，包括页面区域、分区和内容块。有关各构建阶段，请参阅[架构](/zh-hans/development/architecture/)。

## 如何选择

| 任务 | 使用 | 参考 |
| --- | --- | --- |
| 标题、段落、链接、图片、列表、引用、代码或表格 | 普通 Markdown | [Markdown](/zh-hans/authoring/markdown/) |
| 一行文字中的短标签、链接按钮、图标或按键 | Docara 行内组件 | [组件目录](/zh-hans/components/) |
| 表达独立含义的内容块 | Docara 块级组件 | [组件目录](/zh-hans/components/) |
| 对嵌套方式有限制的多个内容块 | Docara 容器 | [Surface](/zh-hans/components/layout/surface/) 和[网格](/zh-hans/components/layout/grid/) |
| SIMAI Framework 中通过验证的现成界面元素 | Framework Smart 组件 | [Framework 组件](/zh-hans/development/smart-components/) |
| 项目专用组件 | 项目 Smart 组件或站点外壳扩展 | [开发者 SDK](/zh-hans/development/developer-sdk/) |

## 普通 Markdown

优先使用普通 Markdown。它支持标题、正文、链接、图片、列表、引用、行内代码、代码块、表格和脚注。页面不允许直接嵌入 HTML，否则构建会停止并报错 `MARKDOWN_RAW_HTML_FORBIDDEN`。所有支持的语法均列在[组件目录](/zh-hans/components/)中，详见 [Markdown 指南](/zh-hans/authoring/markdown/)。

## Docara 行内组件

行内组件不会打断段落：

```markdown
构建状态：:badge[就绪]{variant=main scheme=success size=1/2}。
按 :kbd[⌘ K] 或 :button[打开目录]{href=/zh-hans/components/ variant=link}。
```

可用的组件有 `badge`、`button`、`icon` 和 `kbd`。Docara 会在输出 HTML 前拒绝未知名称、未知参数和不安全的值。

## Docara 块级组件

块级组件在页面文档中独占一个位置：

```markdown
:::alert {type=warning variant=outlined}
#### 注意

发布前请检查参数。
:::
```

Docara 会在类型化组件注册表中查找 `:::` 后的名称。每个组件的参考页列出了可用参数和相关错误。

## 容器与组合

容器只接受其描述中声明的子块和插槽。它会检查 `min_children`、`max_children` 以及嵌套的顺序和深度。`::::` 中的冒号数量用于表示嵌套，不会更改块的类型，也无法绕过检查。

```markdown
::::grid {columns=2 gap=2}
:::card
### 第一步

检查配置。
:::
:::card
### 第二步

构建页面。
:::
::::
```

要让多个内容块共用一个内容区域，可以使用 [Surface](/zh-hans/components/layout/surface/)。Hero、Showcase 和 Promo 已经使用相同的样式，无需额外包裹一层 Surface。

## SIMAI Framework

Docara 只接受来自指定锁定版本、经过维护方批准且已在多个宿主系统中验证的 Smart 组件。输出 HTML 前，Docara 会检查组件描述、视图、预设、插槽、模板、资源和浏览器端的激活过程（hydration）。`supported` 状态仅适用于明确获准的组件；相似的 Framework 组件仍需单独批准。

以下示例将子组件 `ui.list-item` 放入 `ui.dropdown` 的 `options` 插槽。只有站点的 `simai-framework.lock.json` 同时包含这两个组件，才能构建这个组合。本站当前锁定的是 `ui.button`、`ui.alert`、`ui.badge`、`ui.tag`、`ui.tooltip`、`ui.avatar`、`ui.progress-bar`、`ui.reference-link` 和 `ui.button-copy`，因此这里只展示示例源码。

```markdown
::::ui.dropdown {label="套餐"}
:::ui.list-item {slot=options type=text value=team label="团队版"}
:::
::::
```

## 项目组件

项目可以在指定目录中存放自己的内容 Smart 组件和站点外壳扩展。配置必须引用获准的标识符，不能传入回调函数、PHP 类或任意模板、文件路径。试运行（`dry-run`）会记录预期修改和输入文件的哈希值；只有计划和文件均未发生变化，才能应用该计划。

实际操作流程：[inspect → scaffold → validate → preview → test](/zh-hans/development/developer-sdk/)。

## 参数命名

不同组件中用途相同的参数使用相同的名称：

| 参数 | 用途 |
| --- | --- |
| `type` | 语义类型，例如信息、成功、警告或危险 |
| `variant` | 外观，例如填充、描边或无边框 |
| `scheme` | SIMAI Framework 调色板中的颜色 |
| `layout` | 块内各部分的排列方式 |
| `size` | SIMAI Framework 通用尺寸刻度中的大小 |
| `ratio` | 以“宽/高”表示的宽高比，例如 `16/9` |
| `label` | 屏幕阅读器使用的名称，可以不在页面中显示 |
| `title` | 可见标题 |
| `caption` | 题注 |
| `href`、`src` | 链接地址和文件地址 |
| `open` | 块是否默认展开 |
| `sync` | 需要同步切换的一组块 |
| `tone` | 背景色调 |

`caption` 和 `sync` 是为新组件保留的参数名。

## 已弃用的参数名称

组件参数现在采用统一的词汇。旧参数名和旧值仍然有效，页面外观保持一致。构建会继续，并用一行消息报告剩余的旧名称数量。运行 `docara validate page <地址>` 可查看每处使用的行号、旧名称和替换项（错误码 `MARKDOWN_PARAMETER_DEPRECATED`）。最早从下一个次版本起才会移除旧名称。

| 组件 | 原写法 | 新写法 |
| --- | --- | --- |
| [徽标](/zh-hans/components/inline/badge/)、[链接按钮](/zh-hans/components/inline/button/) | `type` | `variant` |
| [折叠块](/zh-hans/components/blocks/details/)、[步骤](/zh-hans/components/blocks/steps/) | `view` | `layout` |
| [Hero](/zh-hans/components/layout/hero/) | `variant` | `layout` |
| [文件下载](/zh-hans/components/images-and-files/download/) | `name`、`size` | `title`、`file_size` |
| [嵌入内容](/zh-hans/components/images-and-files/embed/) | `title` | `label` |
| [带署名的引用](/zh-hans/authoring/markdown/) | `url` | `href` |
| 图片、[插图](/zh-hans/components/images-and-files/figure/)、[媒体](/zh-hans/components/images-and-files/media/)、嵌入内容 | `ratio=16x9` | `ratio=16/9` |
| [标志](/zh-hans/components/images-and-files/logos/) | `tone=normal` | `tone=default` |

插图、媒体和嵌入内容现在接受同样的宽高比：`1/1`、`4/3`、`3/2`、`16/9` 和 `21/9`。

## 哪些错误会中止构建

以下情况会中止构建：组件或参数未知；嵌套块、插槽、数量、顺序或深度无效；缺少结束标记 `:::`；命名空间冲突；哈希不匹配；通过 `..` 或符号链接访问项目目录外的文件；传入可执行或未经许可的路径。这些检查在模板运行前执行，预览模式也执行同样的检查。
