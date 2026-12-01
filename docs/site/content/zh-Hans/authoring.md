# 编写页面

Docara 以项目文件为准。Markdown 保存页面正文和结构，JSON 文件保存网站、章节和页面的设置。构建时，Docara 根据这些文件生成 HTML、搜索索引和用于验证的构建记录。

:::card
## 从 Markdown 开始

先用普通 Markdown 编写正文。需要配置外观和导航时再添加 JSON。只有 Markdown 无法表达所需内容时才使用组件，并从组件文档中复制准确的调用语法。

:::

## 编写流程

1. [用 Markdown 编写页面](/zh-hans/authoring/markdown/)，添加标题、列表、链接、表格、代码和页面元数据。
2. [在菜单中排列页面](/zh-hans/authoring/navigation/)，设置章节、顺序、隐藏页面和顶部导航。
3. 如果需要支持多种语言，请创建[多语言网站](/zh-hans/authoring/multilingual-site/)。
4. 如果更改页面地址，请[声明重定向](/zh-hans/authoring/redirects/)。
5. 可以按需启用[页面配置检查](/zh-hans/authoring/page-profiles/)和[文档时效性检查](/zh-hans/authoring/documentation-tracking/)。
6. 如果 Markdown 无法满足需求，请[查找合适的组件](/zh-hans/components/)。
7. 检查页面是否[对所有读者都可访问](/zh-hans/authoring/accessibility/)。
8. 按照[网站设置](/zh-hans/settings/)调整外观，然后[构建并检查结果](/zh-hans/build/verify/)。

## 不要编辑构建产物

每次构建都会重新生成 `build_*`、`build_*.docara/` 中的构建记录（如 `resolved-page-plans.json`、`redirects.json`）以及 `_docara/component-catalog.json`。如果结果有误，请修改 Markdown 或 JSON 源文件，然后重新构建。

## 文档页与着陆页

文档页（`docs`）和着陆页（`landing`）使用相同的内容格式、SIMAI Framework 版本和安全规则。文档页带有菜单和目录，着陆页则省去这些导航元素，让读者专注于页面内容。详见[布局区域](/zh-hans/settings/layout-and-regions/)。
