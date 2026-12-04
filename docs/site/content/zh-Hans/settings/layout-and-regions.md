---
description: "配置 docs 和 landing 页面、宽度、间距、滚动条以及 header、sidebar、main、outline 和 footer 五个布局区域。"
tags: [布局, layout, 区域, preset, 着陆页, 宽度]
---

# 布局区域

布局定义页面框架，包括页面类型、网格宽度、滚动条和组成页面的各个区域。配置以 JSON 表示，渲染前会通过模式验证。

## 两种页面类型

同一种内容格式支持两种页面预设（`preset`）：

| 类型 | 适用场景 | 读者看到的内容 |
| --- | --- | --- |
| `docs` | 指南、参考文档、知识库 | 菜单、面包屑导航、本页目录和相邻页面链接 |
| `landing` | 宣传首页或专门的入口页 | 正文，不带文档菜单 |

两种预设共用 Markdown、JSON、Framework 锁定文件和安全规则。在 `docara.json`、`section.json` 或 `<page>.page.json` 中通过 `preset` 设置类型。

## 文档页配置示例

创建 `content/guides/install.md`，然后在同目录中创建 `content/guides/install.page.json`：

```json
{
  "schema": "docara.page.v1",
  "title": "安装",
  "description": "从零开始安装项目。",
  "preset": "docs",
  "layout": { "container": { "max": 6 } },
  "navigation": { "order": 20 },
  "reading": {
    "breadcrumbs": true,
    "toc": true,
    "toc_depth": 3,
    "previous_next": true
  }
}
```

构建网站，检查页面是否出现在菜单中、其所在分支是否展开、面包屑是否指向章节概览，以及本页目录是否包含 H2/H3 标题。

## 着陆页配置示例

创建 `content/landing.md` 及其配套配置文件：

```json
{
  "schema": "docara.page.v1",
  "title": "着陆页",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true },
  "search": { "enabled": false, "indexed": false }
}
```

正文仍以 Markdown 编写，可使用下列着陆页区块组合布局：

- [hero](/zh-hans/components/layout/hero/) 创建全宽首屏；
- [grid](/zh-hans/components/layout/grid/) 和 [card](/zh-hans/components/layout/card/) 将多个功能介绍排成一行，无需专用组件；
- [figure](/zh-hans/components/images-and-files/figure/) 或 [media](/zh-hans/components/images-and-files/media/) 展示产品截图；
- [logos](/zh-hans/components/images-and-files/logos/) 展示参与者或客户；
- 在无标题的 [alert](/zh-hans/components/blocks/alert/) 中加入 [button](/zh-hans/components/inline/button/)，用明确的操作结束页面。

普通标题、文字和代码保留在内层容器中，只有已注册的全宽区块才占满着陆页宽度。作者无需添加负边距、CSS 类或媒体尺寸。

内置的功能介绍、成果展示和行动按钮见[着陆页区块](/zh-hans/components/layout/landing-blocks/)。[打开本文档的首页](/zh-hans/)。

## 验证两种页面

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

通过 HTTP 检查 `/guides/install/` 和 `/landing/`，完成后按 `Ctrl+C`。

## 宽度、间距与滚动条

```json
{"layout":{"key":"docara.docs","container":{"max":7},"scrollbar":{"preset":"overlay"},"content":{"gap":0}}}
```

- `layout.key` 选择已注册的布局，目前可用的是 `docara.docs`。设置中不指定模板、文件或类。
- `layout.container.max` 接受 `1..8` 范围内的整数。Docara 将其映射为 SIMAI Framework 的 `max-container-N` 类。实际宽度取自 Framework 令牌，无需在 Docara 的 CSS 中重复定义。大多数网站适合使用 `7`，更小的值会收窄公共网格，更大的值使其变宽。页眉、文档网格、页脚以及着陆页全宽区块的内层内容均按同一网格对齐。
- `layout.content.gap` 使用 SIMAI Framework 的 `gap-0..gap-8` 刻度设置文章中相邻区块的距离。普通文档使用 `0`，保持正常块级布局，使标题、段落、列表等元素的垂直外边距按 CSS 标准合并，保留各元素本身的间距。`1..8` 适用于有意将区块排列成宽松垂直堆叠的页面，例如着陆页。
- `layout.scrollbar.preset` 配置左侧菜单和本页目录的滚动条。

左侧导航树和本页目录使用锁定版本 SIMAI Framework 的 `sf-scrollbar` 组件。

| 模式 | 行为 |
| --- | --- |
| `overlay` | 默认模式。细滚动条不占网格空间，滚动时出现，悬停时变宽，停止操作片刻后隐藏 |
| `persistent` | 同样的紧凑滚动条始终可见 |
| `standard` | 使用浏览器和操作系统的标准滚动条 |
| `hidden` | 视觉上隐藏滚动条，内容仍可滚动 |

省略 `layout.scrollbar` 时采用 `overlay`。章节可继承此设置，单页可将其覆盖。颜色、宽度、悬停、拖动、隐藏延时、键盘滚动和 `ltr/rtl` 方向均由 Framework 管理，项目 CSS 不覆盖这些行为。

有关明暗模式、模糊和圆角的信息，见[品牌与主题](/zh-hans/settings/branding-and-theme/#明暗模式-密度-模糊和圆角)。

## 五个区域

`docara.docs` 布局包含五个命名区域：

| 区域 | 默认内容 | 必需 |
| --- | --- | :---: |
| `header` | 品牌信息和首页链接 | — |
| `sidebar` | 多级菜单 | — |
| `main` | 当前页面的 Markdown 内容 | ✓ |
| `outline` | 本页目录，链接到 H2–H6 标题 | — |
| `footer` | 空 | — |

`sidebar` 和 `outline` 均渲染为语义化的 `aside` 元素。`outline` 是右侧区域的固定技术名称，在界面中称为“本页目录”。不存在单独名为 `aside` 的区域。

## 启用或停用区域

要在单个页面上关闭左侧菜单和右侧目录，请在该页的配置文件中添加：

```json
{
  "schema": "docara.page.v1",
  "layout": {
    "regions": {
      "sidebar": { "enabled": false },
      "outline": { "enabled": false }
    }
  }
}
```

页面将保留页眉和正文。生成的 HTML 不包含这两个 `aside` 和移动端菜单按钮。[查看交互示例、结果和完整源码](/zh-hans/examples/regions-disabled/)。

可以在以下位置设置：

- `docara.json`：应用于整个网站；
- `section.json`：应用于本章节及其所有后代；
- `<page>.page.json`：仅应用于同目录的对应 Markdown 页面。

优先级更高的层级只更改显式指定的区域。

[开发示例](/zh-hans/development/examples/)可用于比较启用的区域、内置页面外框配置、继承、两种页面类型和 Smart 组件。示例与网站其余页面由同一生成器构建。

## 区域的组成

扩展配置使用与 SIMAI 商业软件包相同的组装顺序：

```text
Page -> Region -> Section -> Block -> Smart
```

例如，默认左侧导航的配置如下：

```json
{
  "layout": {
    "regions": {
      "sidebar": {
        "enabled": true,
        "sections": [
          {
            "id": "docs-navigation",
            "section": "docara.navigation"
          }
        ]
      }
    }
  }
}
```

标准节只包含稳定的实例 ID 和对已注册节的引用。插槽、`shell.smart` 区块、Smart 组件、`maximum_depth` 和数据绑定均在 `resources/sections/docara.navigation.json` 中定义，各页面无需重复配置：

| 区域 | 节 | Smart 组件 | 数据 |
| --- | --- | --- | --- |
| `header` | `docara.header` | `docara.brand` | `docara.branding` |
| `sidebar` | `docara.navigation` | `docara.navigation` | `docara.navigation` |
| `outline` | `docara.outline` | `docara.toc` | `docara.outline` |

节是向区域填充内容的已注册配置。Smart 组件则是具有清单、属性、视图、模板、资源和就绪状态的独立界面元素。因此，`docara.header` 是节名，品牌组件名为 `docara.brand`。同样，`docara.outline` 是节名，目录组件名为 `docara.toc`。

构建会拒绝标准节中不符合规定的组合。

## 自定义区域内容

要自行组合区域内容，请使用已注册的 `docara.shell` 节。它接受稳定的区块 ID、经过验证的 SIMAI Framework 实用类和两类调用：

- `shell.element`：一个安全的语义元素，带文本；`a` 元素还可指定本地 `href`；
- `shell.smart`：已注册的 Smart 组件，属性按其确切清单验证。如果组件读取页面外框的数据，`bind` 只能从类型化的 `BindingRegistry` 中选取，并须符合该区域支持的能力。

最简页脚：

```json
{
  "layout": {
    "regions": {
      "footer": {
        "enabled": true,
        "sections": [
          {
            "id": "site-footer",
            "section": "docara.shell",
            "utilities": ["flex", "flex-col", "gap-1"],
            "blocks": [
              {
                "id": "copyright",
                "block": "shell.element",
                "slot": "content",
                "element": {
                  "tag": "p",
                  "text": "Docara：像维护代码一样维护文档。",
                  "utilities": ["m-0"]
                }
              }
            ]
          }
        ]
      }
    }
  }
}
```

Docara 自动设置内容与栏边缘的间距。左栏正文与菜单项对齐，右栏正文与目录对齐，文字不会压在栏分隔线上。页脚用分隔线隔开，并设有上下内边距。实用类只用于排列区域内的元素。

这份配置不是 HTML 字符串。作者只能选择允许的标签、文字、本地链接和锁定版本 Framework 允许的实用类。配置不接受 PHP、Blade、原始 HTML、事件处理程序、JavaScript URL、style 或 class 字符串、回调以及模板路径。

允许使用的实用类列在 `resources/framework/view-utilities.json` 中，例如 `bg-surface-page` 设置页面背景，`border-bottom-1 border-bottom-solid` 添加底部边框。`surface-0`、`bg-surface-0` 和 `border-bottom` 已从 Framework 移除。Docara 仍接受旧名称，但会输出对应的新类，并在页面计划的 `deprecated_utilities` 中记录替换。新文件请使用 Framework 现有名称。

导航支持 `header`、`tree` 和 `compact` 三种已注册的展示形式。它们都属于 `docara.navigation` 并通过同一 Gateway。兼容节中的区块示例：

```json
{
  "id": "navigation",
  "block": "shell.smart",
  "slot": "content",
  "smart": "docara.navigation",
  "view": "compact",
  "bind": "docara.navigation",
  "props": {"maximum_depth": 4}
}
```

`items`、`label`、`expand_label`、`collapse_label` 和 `contains_current_label` 均由数据绑定提供，不能手工设置。

可运行示例和源码：

- [带品牌标志的页眉](/zh-hans/examples/region-header/)；
- [带额外区块的侧栏](/zh-hans/examples/region-sidebar/)；
- [带目录和提示的侧边区域](/zh-hans/examples/region-aside/)；
- [使用安全元素构建的页脚](/zh-hans/examples/region-footer/)。

### 页脚中的组件集信息

SIMAI View 等组件集的文档网站可在每一页的页脚显示组件集名称、版本、所需的 SIMAI Framework、许可证，以及源码和版本历史链接。`shell.set-passport` 区块在每次构建时读取锁定于 `simai-framework.lock.json` 的组件集说明 `set.json` 和软件包构建记录，自动生成这行信息，并随组件集更新。

```json
{
  "id": "set",
  "block": "shell.set-passport",
  "slot": "content",
  "package": "view",
  "history": "/zh-hans/guide/history/"
}
```

- `package`：该组件集在锁定文件的 `package_projections` 中的名称。软件包必须是包含 `set.json` 的组件集。
- `history`：可选的版本历史页面链接，地址相对于网站根目录。

如果 `set.json` 尚未指定版本号，则显示软件包的短构建标识，例如“SIMAI View，构建 4d70706”。源码链接来自组件集说明中的 GitHub 仓库，是 Docara 自动添加到页脚的唯一外部链接。本区块只用于 `footer` 区域。这行文字由 `lang.json` 中的 `set.*` 键定义（见 [lang.json 参考](/zh-hans/reference/lang-json/)）。

## 标记的生成方式

布局和节引用已注册的安全视图树（View Tree）：

```text
Layout View Tree -> Region
Section View Tree -> Slot -> Block -> Smart
```

视图树存储在 `resources/views/*.json` 中，只允许规定的语义标签、安全属性和 SIMAI Framework 所允许的实用类。未知类或标签、重复的区域或插槽都会导致构建失败。复杂的叶节点只能通过 Docara 内部注册表使用 Blade，作者文件不能传入 Blade 模板路径。

## 必需的区域

`docara.docs` 必须保留 `main`。设置 `layout.regions.main.enabled: false` 会使构建报 `DECLARATIVE_REQUIRED_REGION_DISABLED`。

如果需要完全不同的页面框架，请注册另一套布局，以保留当前布局的接口约定。

## 继承与配置值来源

`sections` 是数组，后一级的数组会完整替换继承值。单独更改 `enabled` 不影响继承的节列表。节和区块的 ID 必须唯一，顺序由数组确定。[三级配置与重置示例](/zh-hans/examples/composition-inheritance/)展示了 `docara.json → section.json → page.page.json` 的最终结果。

可在以下文件中查找生效的设置及其来源文件：

```text
build_<environment>.docara/resolved-page-plans.json
```

检查 `configuration.layout.regions` 和 `provenance` 中对应的指针，例如 `/layout/regions/sidebar/enabled`。

:::ui.alert
{"type":"info","title":"布局区域由数据定义","supporting-text":"编译器接收已解析的布局配置，并据此生成 header、sidebar 和 outline，无需在代码中硬编码选择。"}
:::

各区域兼容的节、插槽和区块见[界面组装](/zh-hans/development/composition/)。未知区域、不兼容的节或区块、不可用的视图树实用类以及不安全的路径都会在渲染前被拒绝。

## 另请参阅

- [布局区域的继承](/zh-hans/settings/levels-and-inheritance/#布局区域)
- [Smart 组件](/zh-hans/development/smart-components/)：页眉、菜单和目录组件的工作方式
- [页眉、菜单和目录的交互示例](/zh-hans/examples/regions-composed/)
