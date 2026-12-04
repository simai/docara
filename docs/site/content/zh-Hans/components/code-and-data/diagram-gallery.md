---
description: 在 Docara 中查看 22 种 Mermaid 图表的运行效果和源码，了解每种图表如何用于文档。
tags: [mermaid, 图表, 流程图, flowchart, gantt]
---

# 图表示例集

这里汇集了 Docara 内置的 Mermaid 11.16 可以绘制的图表类型。每项都说明适用场景，并提供实际图表和“Markdown”选项卡中的源码。可以将源码复制到自己的页面并更改标签。

放置图表、设置参数和处理标签限制的方法见[图表](/zh-hans/components/code-and-data/diagram/)。

## 流程与行为

### 流程图

`flowchart` 展示流程的步骤与分支，让人看清先后顺序以及各项决策的去向。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="发布文档页面"}
flowchart LR
  draft[Markdown 草稿] --> build(构建站点)
  build --> check{检查通过？}
  check -->|是| publish[发布]
  check -->|否| fix[修正错误]
  fix --> build
  publish --> reader([读者看到页面])
:::
```
:::

### 时序图

`sequenceDiagram` 展示各方按什么顺序发送请求和响应，适合说明 API。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="通过 API 请求页面列表"}
sequenceDiagram
  autonumber
  participant app as 应用
  participant api as API
  participant db as 数据库
  app->>api: GET /v1/pages?section=components
  api->>api: 验证令牌
  alt 令牌有效
    api->>db: 查询章节页面
    db-->>api: 30 条记录
    api-->>app: 200 OK 及页面列表
  else 令牌已过期
    api-->>app: 401 Unauthorized
  end
:::
```
:::

### 状态图

`stateDiagram-v2` 展示对象可能经历的状态，以及触发状态转换的事件。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="页面生命周期"}
stateDiagram-v2
  state "审核中" as review
  state "过期" as outdated
  [*] --> 草稿
  草稿 --> review: 作者提交
  review --> 草稿: 需要修改
  review --> 已发布: 审核通过
  已发布 --> outdated: 新版本发布
  outdated --> 草稿: 开始更新页面
  outdated --> [*]: 删除页面
:::
```
:::

### 用户旅程

`journey` 展示用户的操作步骤，并用 1 至 5 分表示各步骤的体验。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="读者寻找答案的过程"}
journey
  title 读者寻找答案的过程
  section 搜索
    使用搜索引擎: 3: 读者
    打开页面: 4: 读者
  section 阅读
    查找示例: 5: 读者
    复制源码: 5: 读者
  section 应用
    粘贴到自己的站点: 4: 读者, 作者
    联系支持: 2: 读者, 支持人员
:::
```
:::

## 结构与数据

### 类图

`classDiagram` 展示代码中的类、字段、方法及其关系。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="页面与组件模型"}
classDiagram
  class Section["章节"] {
    +string title
    +pages() list~Page~
  }
  class Page["页面"] {
    +string slug
    +string title
    +render() string
  }
  class Component["组件"] {
    <<interface>>
    +render(attributes) string
  }
  class Diagram["图表"]
  class Example["示例"]
  Section "1" o-- "*" Page : 包含
  Page ..> Component : 使用
  Component <|.. Diagram
  Component <|.. Example
:::
```
:::

### 数据模型

`erDiagram` 展示实体、字段以及实体记录之间的一对一、一对多等关系。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="文档站点数据模型"}
erDiagram
  SITE["站点"] {
    string base_url "站点地址"
    string locale "默认语言"
  }
  SECTION["章节"] {
    string title "菜单名称"
  }
  PAGE["页面"] {
    string slug PK "页面地址"
    string title "标题"
    int order "菜单中的位置"
  }
  TAG["标签"]
  EXAMPLE["示例"]
  SITE ||--|{ SECTION : "划分为"
  SECTION ||--o{ PAGE : "包含"
  PAGE }o--o{ TAG : "添加标签"
  PAGE ||--o{ EXAMPLE : "展示"
:::
```
:::

### 需求

`requirementDiagram` 把需求与实现和验证这些需求的元素关联起来。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="构建需求"}
requirementDiagram
  requirement offline_build {
    id: R1
    text: "支持离线构建"
    risk: medium
    verifymethod: test
  }
  performanceRequirement page_weight {
    id: R2
    text: "页面大小符合预算"
    risk: low
    verifymethod: analysis
  }
  element build_command {
    type: "命令"
    docref: "docara build"
  }
  element weight_check {
    type: "脚本"
    docref: "verify-page-weight.php"
  }
  build_command - satisfies -> offline_build
  weight_check - verifies -> page_weight
:::
```
:::

### 思维导图

`mindmap` 从中心主题向外分支，适合整理章节结构或文档大纲。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="文档结构"}
mindmap
  root((文档))
    快速入门
      安装
      第一个站点
    编写
      Markdown
      组件
      图表
    设置
      docara.json
      导航
    构建
      检查
      发布
:::
```
:::

### 矩形树图

`treemap-beta` 用矩形展示嵌套部分的占比，每项占比越高，所占面积越大。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="按页数展示文档章节"}
treemap-beta
"文档"
    "组件": 31
    "参考": 15
    "指南"
        "快速入门": 6
        "编写": 8
        "构建": 8
        "设置": 8
        "开发": 8
    "示例": 17
    "演示结果": 14
:::
```
:::

### 区块

`block-beta` 在网格中排列区块，适合说明相对位置，而非流程。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="文档页布局"}
block-beta
  columns 3
  header["页眉与搜索"]:3
  nav["章节菜单"] article["正文"] toc["目录"]
  footer["页脚"]:3
:::
```
:::

### 数据包

`packet-beta` 展示二进制数据包或记录由哪些字段和比特组成。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="TCP 首部"}
packet-beta
  title 标题 TCP
  0-15: "源端口"
  16-31: "目标端口"
  32-63: "序列号"
  64-95: "确认号"
  96-99: "长度"
  100-103: "保留"
  104-111: "标志"
  112-127: "窗口"
  128-143: "校验和"
  144-159: "紧急指针"
:::
```
:::

## 架构

### 系统上下文

`C4Context` 展示系统、用户和外部系统，是 C4 模型的第一层。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="文档系统上下文"}
C4Context
  title 文档系统上下文
  Person(author, "作者", "用 Markdown 编写页面")
  Person(reader, "读者", "在站点中寻找答案")
  System(docara, "Docara", "构建静态站点")
  System_Ext(git, "GitHub", "保存源文件")
  System_Ext(hosting, "托管服务", "提供构建后的页面")
  Rel(author, git, "提交修改")
  Rel(git, docara, "触发构建")
  Rel(docara, hosting, "发布 HTML")
  Rel(reader, hosting, "浏览页面")
  UpdateLayoutConfig($c4ShapeInRow="3", $c4BoundaryInRow="1")
:::
```
:::

### 服务架构

`architecture-beta` 使用云、服务器、磁盘和数据库图标绘制服务和分组。包含非拉丁文字的标签请用双引号括起。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="文档站点架构"}
architecture-beta
  group site(cloud)["文档站点"]
  service cdn(internet)["CDN"] in site
  service web(server)["Web 服务器"] in site
  service search(disk)["搜索索引"] in site
  service builds(database)["构建产物存储"] in site
  cdn:R --> L:web
  web:B --> T:search
  web:R --> L:builds
:::
```
:::

## 计划与历史

### 甘特图

`gantt` 在日历中展示任务、期限、依赖和里程碑。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="发布计划"}
gantt
  title 发布计划
  dateFormat YYYY-MM-DD
  axisFormat %d.%m
  section 准备
    页面审查    :done, audit, 2026-10-19, 3d
    图表示例集 :active, gallery, after audit, 4d
  section 检查
    测试与构建   :tests, after gallery, 2d
    验收          :crit, accept, after tests, 1d
  section 发行
    发布       :milestone, release, after accept, 0d
:::
```
:::

### 时间线

`timeline` 按时间顺序列出事件，适合展示版本发布历史。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="Docara 3 发行历史"}
timeline
  title Docara 3 发行历史
  section 10月14日至18日
    3.0 : 内置 Framework
    3.2 : 减小站点体积
  section 10月19日至21日
    3.4 : 支持门户构建
    3.5 : 背景动效
    3.6 : 检查页面大小
  section 10月21日至23日
    3.7 : 404 页面
    3.8 : 错误代码参考
:::
```
:::

### Git 分支

`gitGraph` 展示 Git 分支、提交和合并，例如某项变更的开发过程。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="使用 Git 开发变更"}
gitGraph
  commit id: "3.8.0" tag: "v3.8.0"
  branch feature/gallery
  checkout feature/gallery
  commit id: "图表示例集"
  commit id: "验证 Mermaid"
  checkout main
  commit id: "修复搜索"
  merge feature/gallery id: "合并分支"
  commit id: "3.9.0" tag: "v3.9.0"
:::
```
:::

### 看板

`kanban` 按任务状态分列显示卡片。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="文档任务看板"}
kanban
  todo[待处理]
    t1[设置页面说明]
    t2[英文首页]
  doing[进行中]
    t3[图表示例集]@{ assigned: '作者', priority: 'High' }
  review[审核中]
    t4[新标志]
  done[完成]
    t5[检查页面大小]
:::
```
:::

## 图表与比较

### 饼图

`pie` 展示各部分占整体的比例，适合类别较少且需要比较占比的情况。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="按类型统计文档页面"}
pie showData
  title 按类型统计页面
  "指南" : 38
  "组件" : 31
  "示例" : 31
  "参考" : 15
:::
```
:::

### 坐标图

`xychart-beta` 用柱形和折线比较坐标轴上的数据。例如，可将本站各页大小与 4.5 MB 的总体预算对照。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="页面大小与总体预算"}
xychart-beta
  title "页面大小（MB）"
  x-axis ["站点中位数", "图标", "图表", "示例集"]
  y-axis "兆字节" 0 --> 8
  bar [2.75, 4.51, 6.35, 6.46]
  line [4.5, 4.5, 4.5, 4.5]
:::
```
:::

### 象限图

`quadrantChart` 根据两个维度把项目分入四个象限，适合比较优先级。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="文档任务优先级"}
quadrantChart
  title 任务优先级
  x-axis 投入低 --> 投入高
  y-axis 收益低 --> 收益高
  quadrant-1 纳入计划
  quadrant-2 立即处理
  quadrant-3 顺手处理
  quadrant-4 暂缓
  页面说明: [0.2, 0.8]
  图表示例集: [0.45, 0.7]
  英文版本: [0.85, 0.9]
  新增图标: [0.3, 0.25]
  自研绘图引擎: [0.9, 0.15]
:::
```
:::

### 流量

`sankey-beta` 展示数量如何在不同阶段间流动，带宽代表流量。标签请使用拉丁字母，使用西里尔字母会导致图表无法绘制。 本例中，Markdown 页面（Markdown pages）、页面设置（Page settings）和图片（Images）进入构建阶段（Build），输出 HTML 页面（HTML pages）、搜索索引（Search index）和静态资源（Assets）。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="构建过程中的文件流"}
sankey-beta
Markdown pages,Build,118
Page settings,Build,118
Images,Build,40
Build,HTML pages,118
Build,Search index,118
Build,Assets,40
:::
```
:::

### 雷达图

`radar-beta` 用同一组评分维度比较多个方案。

:::example {label="图表"}
```markdown
:::diagram {engine=mermaid title="文档章节质量"}
radar-beta
  title 章节质量
  axis complete["完整性"], accuracy["准确性"], examples["示例"], navigation["导航"], speed["速度"]
  curve components["组件"]{5, 4, 5, 4, 3}
  curve settings["设置"]{3, 5, 2, 4, 5}
  max 5
  min 0
:::
```
:::

## 另请参阅

- [图表](/zh-hans/components/code-and-data/diagram/)
- [交互示例](/zh-hans/components/blocks/example/)
- [数学公式](/zh-hans/components/code-and-data/math/)
