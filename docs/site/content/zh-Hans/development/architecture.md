---
description: Docara 软件包的组成、构建过程，以及哪些文件是数据的权威来源。
---

# 架构

Docara 的功能集中在 `simai/docara` 软件包中，包括命令行工具、JSON 模式、设置继承、Markdown 转 HTML、与 SIMAI Framework 的集成、新项目模板以及静态构建。

如果某个目录包含符合 `docara.site.v1` 模式的 `docara.json`，它就是一个 Docara 项目。

## 构建步骤

:::steps
1. 加载并检查网站配置、章节配置、页面配置和 Framework 锁文件。
2. 针对每个页面解析继承关系，并记录各设置值的来源。
3. 将 Markdown 和智能组件调用一次性编译为内存中的强类型中间表示 `DocumentIr`。
4. 按已验证的设置准备页面、区域、章节和内容块，将结构转换成 Recipe，交给 SIMAI Framework 的标准构建器生成 Composition Document，再从通过检查的文档中还原 PHP 渲染器需要的输入。
5. 构建路由和规范的站点拓扑。
6. 由同一份拓扑推导出可见菜单、面包屑、上一页和下一页。
7. 使用统一的组件注册表和智能组件的公共入口渲染内容；通过已注册的模板和不可变的视图模型渲染各布局区域。
8. 从 PageBuilder 的结果生成索引、菜单、面包屑、页内目录、相邻页面链接、搜索和机器可读的组件目录。
9. 通过已注册的发布模板装配完整的候选文档，并将其交给 Framework 共享的资源规划器。
10. 利用现有 Loader 注册表确定实际需要的 CSS、JavaScript 和首帧依赖，按此计划重新装配文档，并用最终 HTML 检查计划是否稳定。
11. 写入 HTML、以内容哈希命名的 CSS、各页的 Framework 构建记录、搜索索引和其他计划。
12. 所有步骤成功后，才在一个事务中替换当前的 `build_*`。

:::

## 菜单与页内目录

规范的站点结构包含所有页面，包括隐藏页。生成菜单时会排除隐藏页，但保留其下可见的子分支。面包屑和相邻页面链接也源于这一结构，因此菜单、路径与阅读顺序保持一致。

页内目录从 Markdown 生成的安全 HTML 中提取，处理发生在替换智能组件之前。每个 H1–H6 标题都有唯一的 `id`。`docara.toc` 显示 H2–H6 中不超过 `reading.toc_depth` 深度的标题。配置中的 `outline` 是右侧布局区域的固定名称。

## 数据来源与派生结果

- `resources/component-catalog/native`、`typed`、`smart` 和 `requirements` 保存各维护方提供的组件能力记录。
- Framework 锁文件中的确切版本以及组件描述文件（清单）共同决定可用的智能组件。
- `EffectiveComponentCatalogBuilder` 生成一份可验证的统一目录。
- 组件页面用 Markdown 编写，列表来自 PageBuilder 结果中的元数据，无需单独的页面生成器。
- `_docara/component-catalog.json`、HTML 和诊断记录均为构建产物，不用作另一套数据源。

每个组件的技术记录包含稳定标识符、契约和状态。各语言的页面正文分别存放在单个 Markdown 文件中，重复出现的界面文案则存放在该语言的 `lang.json` 中，例如 `content/zh-Hans/lang.json`。软件包的测试数据和其他语言的文件都不作为本页正文的来源。

## 页面文档

所有页面均经过同一个 PageBuilder 和 SIMAI Framework 共享的 Composition Recipe 构建器。Markdown 首先生成强类型的 `DocumentIr`；整页装配完成后则得到 Composition Document。前者描述读入的 Markdown，后者描述包含区域、章节和内容块的完整页面。布局构建器只接受 PageBuilder 的强类型结果，不能用原始 HTML 或另行生成的页面绕过这一步骤。

数据源是文件。数据库、浏览器内编辑、角色管理和审批不属于 Docara 的功能范围。

`resources/publisher/templates/page.php` 只负责 HTML 文档的最外层模板。页面外壳使用 `resources/publisher/components` 中注册的模板；Docara 智能组件的模板、描述和 CSS/JS 位于 `resources/smart`。`resources/portable` 保存共享的外壳网格和整份文档的交互行为。构建器本身不包含 HTML、CSS 或浏览器端代码。

## 构建环境

构建需要 PHP 8.2 或更高版本、Node.js 20 或更高版本。Docara 软件包自带固定版本的 SIMAI Framework 发行包，包含 Composition Recipe 运行时。Node.js 在整个构建中运行一次共享的 Recipe 解析器；作者无需另建前端项目。最终网站是静态文件，发布时无需 PHP 或 Node.js。

如果 `PATH` 中没有 `node`，可显式指定 Node.js 的路径：

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

可选环境变量 `DOCARA_SIMAI_UI_ROOT`（或 `SIMAI_UI_ROOT`）可让构建使用实现相同 Recipe 规范的其他 Framework 发行包。常规构建无需设置。

构建报告会记录各页的 Recipe 指纹和成品 Document 指纹。如果检查失败，候选构建会停止，上一版结果仍然保留。[两种页面变体](/zh-hans/development/examples/)演示显式 Recipe 如何根据设置选择页眉；普通页面则会自动创建 Recipe。
