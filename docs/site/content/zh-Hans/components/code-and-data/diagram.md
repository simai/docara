---
description: 将 Mermaid 图表与正文保存在一起，使用内置 Mermaid 在浏览器中绘制流程图、统计图等各种图表。
---

# 图表

将 Mermaid 源码直接写在文章中，浏览器会将其绘制成图形。源文件就是页面本身，因此图表可以和文档一起修改，也可以像普通文字一样参与审阅。

## 示例

:::example {label="流程图"}
```markdown
:::diagram {title="发布文档页面" label="从 Markdown 草稿开始构建。检查通过后发布页面，否则修正错误并重新构建。"}
flowchart LR
  draft[Markdown 草稿] --> build(构建站点)
  build --> check{检查通过？}
  check -->|是| publish[发布]
  check -->|否| fix[修正错误]
  fix --> build
:::
```
:::

## 标记语法

```markdown
:::diagram {title="图表名称"}
flowchart LR
  A[第一步] --> B[第二步]
:::
```

- 块内填写 Mermaid 源码。第一行声明图表类型，例如 `flowchart`、`sequenceDiagram` 或 `gantt`。
- 使用简短的标签，避免文本过长导致图表过宽。
- Docara 允许使用内置 Mermaid 11.16 支持的所有图表类型。

## 用法

### 图表类型

已在浏览器中验证 22 种类型，运行效果见[图表示例集](../diagram-gallery/)。

| 用途 | Mermaid 类型 |
| --- | --- |
| 流程与行为 | `flowchart` 步骤与分支，`sequenceDiagram` 请求与响应，`stateDiagram-v2` 对象状态，`journey` 用户旅程 |
| 结构与数据 | `classDiagram` 类，`erDiagram` 数据模型，`requirementDiagram` 需求，`mindmap` 思维导图，`treemap-beta` 嵌套部分的占比，`block-beta` 网格中的区块，`packet-beta` 数据包字段 |
| 架构 | `C4Context` 系统上下文，`architecture-beta` 服务和分组 |
| 计划与历史 | `gantt` 日历中的任务，`timeline` 时间线，`gitGraph` Git 分支，`kanban` 任务看板 |
| 图表与比较 | `pie` 各部分占比，`xychart-beta` 柱形与折线，`quadrantChart` 根据两个维度划分四个象限，`sankey-beta` 流量，`radar-beta` 多项评分比较 |

以 `-beta` 结尾的是 Mermaid 的实验性类型。后续 Mermaid 版本可能调整其语法。

:::example {label="时序图"}
```markdown
:::diagram {title="API 请求"}
sequenceDiagram
  participant app as 应用
  participant api as API
  participant db as 数据库
  app->>api: GET /v1/pages
  api->>db: 查询页面
  db-->>api: 记录列表
  api-->>app: 200 OK
:::
```
:::

:::example {label="状态图"}
```markdown
:::diagram {title="页面生命周期"}
stateDiagram-v2
  state "审核中" as review
  [*] --> 草稿
  草稿 --> review: 作者提交
  review --> 草稿: 需要修改
  review --> 已发布: 审核通过
  已发布 --> [*]
:::
```
:::

### 非拉丁文字标签

- **`sankey-beta` 不支持西里尔字母标签**，即便加上引号也无法绘制。流量标签请使用拉丁字母。
- **`architecture-beta` 和 `xychart-beta` 的非拉丁文字标签需要双引号**，例如 `service web(server)["网络服务器"]` 和 `x-axis ["首页", "图标"]`。
- **在 `erDiagram` 的实体块内用别名指定本地化名称**，在关系定义中使用拉丁字母标识符：

:::example {label="数据模型"}
```markdown
:::diagram {title="站点数据模型"}
erDiagram
  SECTION["章节"] {
    string title "菜单名称"
  }
  PAGE["页面"] {
    string slug PK "页面地址"
    string title "标题"
  }
  SECTION ||--o{ PAGE : "包含"
:::
```
:::

## 状态

### 图表如何显示

构建将图表源码作为文本写入页面，并引入 Docara 附带的 Mermaid，无需外部 CDN。只有至少一个页面包含图表时，构建产物才包含这个文件；没有图表的页面不会加载它。Mermaid 大约为 3.6 MB，每页只加载一次，不受该页图表数量影响。

### 禁用 JavaScript 或解析失败时

禁用脚本时，读者会看到图表源码。如果 Mermaid 无法解析，同样会保留源码，并在块上设置 `data-docara-render-error="diagram"`。

### 限制

- **图表内的链接和点击处理程序不会生效。** Mermaid 以严格安全模式运行，因此忽略 `click` 和 `href`。请将链接放在图表旁的正文中。
- **不包含 ZenUML。** `zenuml` 图表无法绘制。

## 无障碍

- 图表以图片呈现。屏幕阅读器会读出 `label`，未设置时读出 `title`。用 `label` 简要概括图表所表达的信息，不必描述图形的布局方式。

```markdown
:::diagram {title="构建阶段" label="源文件转换为配方，配方生成组合文档，最终生成 HTML"}
graph LR
  源文件 --> 配方 --> 组合文档 --> HTML
:::
```

- 省略 `title` 会使用通用名称，俄语页面使用本地化名称，其他页面使用 “Diagram”。空的 `label` 会导致构建停止并报告 `MARKDOWN_DIAGRAM_LABEL_EMPTY`。
- 直接在块内编写 Mermaid 源码，不要再包一层 ```` ```mermaid ```` 围栏，否则构建会报告 `MARKDOWN_DIAGRAM_SOURCE_FENCED`。
- 复杂图表应附文字说明，例如概括步骤和主要决策。图片不能代替解释。
- 不要只用颜色表达含义。为节点和箭头添加标签。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `engine` | `mermaid` | `mermaid` | 绘图库，目前支持 Mermaid。 |
| `title` | 字符串 | `Diagram` | 图表标题，也是显示在图表上方的文字及屏幕阅读器名称。 |
| `label` | 字符串 | — | 供屏幕阅读器使用的替代文本，用于说明图表的含义。省略时使用 `title`。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [图表示例集](../diagram-gallery/)
- [交互示例](../../blocks/example/)
- [数学公式](../math/)
- [插图](../../images-and-files/figure/)
