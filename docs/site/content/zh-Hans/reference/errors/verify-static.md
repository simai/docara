---
description: "验证命令 verify-static 的标记 — 断开的链接和锚点、重复的 ID、搜索、语言、重定向和构建文件 — 原因及修复方法。"
---

# 构建验证标记

`docara verify-static` 验证已构建的网站，并以 JSON 格式输出报告。每个问题对应 `broken` 列表中的一条记录：

```json
{"page": "ru/start/index.html", "reference": "../guide/#setup", "target": "@missing-fragment:setup"}
```

- `page` — 错误页面或 `@build`，如果错误涉及整个构建；
- `reference` — 从页面或检查标记中引用，以 `@` 开始；
- `target` — 链接、标记或注释指向的目标。

如果记录中没有 `@` 标记，这是一条普通断裂的链接：在构建中不存在地址为 `target` 的文件。请修正原始 Markdown 中的链接，并重新构建网站。有关验证详情，请参见页面 [结果验证](/zh-hans/build/verify/)。

大多数以下标记表示构建目录在 `docara build` 之后或使用了另一版本 Docara 进行了构建。此时，请使用相同版本重新构建网站，并且不要修改 `build_*` 目录中的文件。

## 链接与锚点

这些错误通常可以通过 Markdown 修复。

| 标记 | 原因和处理方法 |
| --- | --- |
| `@missing-fragment` | 链接指向了不存在的锚点 `#...`。锚点名称位于冒号后。**处理方法：** 在构建后的页面中找到标题的正确 `id`，并修正链接。当标题文本变更时，锚点也会相应变化。 |
| `@duplicate-html-id` | 在页面上有两个具有相同 `id` 的元素，通常为两个相同的标题。**处理方法：** 重命名其中一个标题。 |
| `@unsafe-fragment-encoding` | 锚点在链接中编码错误：损坏的 `%XX` 或非 UTF-8。**处理方法：** 以普通文本形式书写锚点或修正编码。 |
| `@unsafe-percent-encoding` | 链接路径中的 `%XX` 百分号编码无效。**处理方法：** 更正链接中的路径。 |
| `@unsafe-decoded-path-segment` | 解码后路径包含 `/`、`\` 或 `..`。**处理方法：** 使用普通路径，避免编码分隔符。 |
| `@outside-root` | 相对链接通过 `../` 越过了站点根目录。**处理方法：** 指定从站点根目录开始的路径，例如 `/section/page/`。 |
| `@outside-deployment-base` | 从根路径 `/...` 的链接超出了 `base_url`。**处理方法：** 检查 `base_url` 或指定网站内的路径。 |
| `@html-fragment-inventory` | 无法解析页面以获取其 `id`。**处理方法：** 重新构建网站。如果错误持续出现，请报告此问题。 |
| `@unreadable` | 构建HTML文件无法读取。**处理方法：** 检查文件权限并重新构建网站。 |

## 构建输出内容

| 标记 | 原因和处理方法 |
| --- | --- |
| `@unsafe-artifact-entry` | 在构建中存在符号链接、硬链接或特殊文件。**处理方法：** 从 `assets/` 及其内容中删除它们，然后重新构建网站。 |
| `@build-receipts-in-output` | 在发布的目录中应存在一个辅助目录 `.docara/`。它应位于构建文件夹旁边，而不是内部。**处理方法：** 重新构建网站，并且不要将 `.docara/` 复制到发布目录中。 |
| `@html-base-element` | 页面中存在 `<base>` 标签。**处理方法：** 删除它：Docara 在没有 `<base>` 的情况下构建链接。 |
| `@page-build-identity` | 页面标签 — 语言、文档版本 — 与构建计划不匹配。**处理方法：** 重新构建整个网站。 |
| `@resolved-page-plans` | 缺少或损坏了已构建页面的计划。**处理方法：** 重新完整构建网站。 |
| `@standalone-examples` | 隔离示例的文件与构建描述不一致。**处理方法：** 重新完整构建网站。 |
| `@discovery-files` | `sitemap.xml`、`robots.txt` 或 `llms.txt` 与预期不符，或 `llms.txt` 中的链接指向的文件不存在。**处理方法：** 重新构建网站。在检查前，请先生成来自 `discovery.llms_links` 文件的文件。 |

## 搜索、语言区域与重定向

| 标记 | 原因和处理方法 |
| --- | --- |
| `@search-artifacts-missing` | 搜索已启用，但 `_docara/` 目录中没有搜索文件。**处理方法：** 重新构建网站。 |
| `@search-artifacts-unexpected` | 搜索已关闭，但搜索文件或对其的链接仍存在。**处理方法：** 在干净的目录中重新构建网站。 |
| `@search-index-contract` | 搜索索引与构建页面不匹配。**处理方法：** 重新构建整个网站。 |
| `@locale-route-contract` | 不同语言间的重定向与 `locale_routing` 设置不匹配。**处理方法：** 重新构建整个网站。 |
| `@redirect-contract` | 重定向页面与 `redirects.json` 不匹配。**处理方法：** 重新构建整个网站。 |

## SIMAI Framework 与组件目录

| 标记 | 原因和处理方法 |
| --- | --- |
| `@framework-asset-projection`, `@framework-shell-asset`, `@vendor-asset-selection` | SIMAI Framework文件在 `_docara/` 中与 `simai-framework.lock.json` 中锁定的版本不一致。**处理方法：** 重新构建网站。请勿手动修改 `_docara/` 目录中的文件。 |
| `@framework-shell-stylesheet`, `@site-theme-stylesheet` | 页面样式或主题在构建后发生更改。**处理方法：** 重新构建网站。 |
| `@framework-preload-order`, `@framework-preload-contract` | SIMAI Framework文件的预加载顺序与预期不符。**处理方法：** 重新构建网站。 |
| `@component-catalog-contract`, `@component-index-contract`, `@public-registry-schema-projections` | 组件目录或方案手册网站与Docara包不一致。**处理方法：** 使用项目中安装的相同版本Docara重新构建网站。 |

## 用错误代码代替标记

| 代码 | 原因和处理方法 |
| --- | --- |
| `PREVIEW_BUILD_PURPOSE_FORBIDDEN` | 正在验证的是预览目录。**处理方法：** 使用 `docara build production` 生成可发布的站点，然后验证 `build_production`。 |
