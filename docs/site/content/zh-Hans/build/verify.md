---
description: verify-static 读取已构建站点的静态文件，报告违反约定的问题。它不执行项目的 PHP，也不修改输出。
---

# 检查构建

`verify-static` 检查已经生成的可移植静态输出。它直接读取静态文件，不执行项目的 PHP 配置，也不修复文件。凡是无法确认满足约定的情况，检查即告失败。

## 指定目录

```bash
php vendor/bin/docara verify-static build_production
```

## 默认目录

```bash
php vendor/bin/docara verify-static
```

不传参数时，检查 `build_production`。

## 构建记录

验证器从相邻的 `build_production.docara/` 目录读取构建记录。对于 Docara 3.0.0 构建的站点，它也支持当时位于输出目录中的旧位置 `.docara/`。如果已经将站点复制到托管服务器而没有复制记录，请显式指定记录目录：

```bash
php vendor/bin/docara verify-static /var/www/docs --receipts=build_production.docara
```

如果记录存放在外部，待检查目录却仍含 `.docara/`，验证器会报告 `@build-receipts-in-output` 并判定失败。内部构建记录不得进入发布目录。

## 检查项目

- 构建记录中的 `resolved-page-plans.json` 清单；
- 清单声明的页面是否与实际输出一致；
- 本地路由、链接和片段标识符；
- 重复的 HTML ID 和片段编码；
- 随内容发布的资源；
- 搜索索引和锁定版本的搜索运行时；
- 重定向记录、静态重定向页及其目标；
- 实际生效的组件目录，以及为各组件页面提供内容的 Markdown 文件；
- SIMAI Framework 资源的精确映射和共享的 `docara-shell.<sha256>.css` 文件。逐字节核对文件与其 CSS 源码，确认页面按记录顺序引入文件，所用 CSS 恰好构成页面需要的集合，并保留层叠顺序；
- 清单涵盖的输出是否存在缺失或额外项目。

退出码为零表示所检查的目录内部一致。生产部署和公开发布仍需单独批准。

## 推荐流程

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

打开 `http://127.0.0.1:8000`，检查首页、一个嵌套页面、搜索和带片段标识符的链接，然后按 `Ctrl+C`。

使用 `--no-build` 可确保预览的是刚刚通过验证的目录。请通过 HTTP 访问，避免使用 `file://`。

## 检查失败时

1. 暂停发布该目录。
2. 在输出中找到第一条诊断标记或文件名。
3. 修复 Markdown、JSON 源文件或负责该内容的运行时输入。
4. 不要手动修改 `build_production`。
5. 按相同顺序重新构建并验证。

链接和片段的常见标记：

- `@missing-fragment`;
- `@duplicate-html-id`;
- `@unsafe-fragment-encoding`.

[构建检查参考](/zh-hans/reference/errors/verify-static/)列出了所有标记及其原因和修复方法。[错误代码参考](/zh-hans/reference/errors/)列出了构建错误代码。如果仍不清楚原因，请保留命令、退出码、完整输出、确切的源代码版本和待检查目录路径，以便诊断。

## 页面大小

`verify-static` 不限制页面大小。要在发布前发现过大的图片或多余的字体，请对输出目录另外运行：

```bash
php vendor/simai/docara/scripts/verify-page-weight.php build_production --config=page-weight.json
```

脚本统计每个页面的 HTML 及其触发加载的文件，包括样式表及其 `@import`、脚本、预加载资源、网站图标、图片（从 `srcset` 中取最大版本），以及 CSS 字体和背景图。仅当页面具备选择器中的所有类时，才计入相应的 `@font-face` 字体和规则中的 `url()`。对于带 `unicode-range` 的字体，还要求文本中含有该范围内的字符。一个字体家族只计入最接近常规字重（400）的字形，其他字形仅在文字或图标使用时由浏览器加载。同一文件每页只计一次。静态分析无法发现脚本运行后追加加载的文件。对 Docara 文档站而言，这部分约为每页 0.8 MB。

出现以下情况时检查失败：

- 页面超过 `max_page_bytes`（默认 3 MB）；
- 图片超过 `max_image_bytes`（默认 1 MB）；
- 页面既未使用变体图标，也未使用界面外壳子集之外的图标，却加载了完整的 Material Symbols 字体；
- 带 `width` 或 `height` 属性的 `<img>` 使用的位图尺寸超过指定尺寸的 `image_oversize_ratio` 倍（默认 2.5）。

在 JSON 文件中设置大小预算。需要为特定页面单独设置时，使用 `pages`：

```json
{
  "max_page_bytes": 4500000,
  "max_image_bytes": 1300000,
  "pages": {
    "/ru/components/code-and-data/diagram/": {"max_page_bytes": 6900000, "reason": "Mermaid"}
  }
}
```

命令行参数 `--max-page-bytes`、`--max-image-bytes`、`--image-oversize-ratio` 和 `--base-url` 可覆盖文件配置。`--json` 输出机器可读的报告。重定向页不参与此项检查。

## 验证可复现性

检查候选发布版时，从同一份不可变源码树向两个空目录各构建一次，并比较规范化的目录树摘要。可能变动的工作树或旧的、被 Git 忽略的 `build_*` 目录无法提供精确的验证依据。

[为什么构建输出必须具有确定性](/zh-hans/build/php-only/#可复现性)。
