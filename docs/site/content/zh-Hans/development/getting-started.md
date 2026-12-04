---
description: "参与 Docara 引擎开发：准备本地工作副本、运行测试并构建文档。"
---

# 开始开发 Docara

本指南面向修改 Docara 引擎的维护者。要用 Docara 搭建文档站点，请参阅[快速入门](/zh-hans/start/quick-start/)。

## 准备工作副本

1. 获取仓库并进入仓库根目录。
2. 确认 PHP 版本为 8.2 或更高版本。
3. 安装锁定文件中指定的依赖版本。

```bash
composer install
composer validate --strict --no-check-publish
```

构建检查需要 Node.js 20 或更高版本。工作副本已包含指定版本的 SIMAI Framework，无需另行获取。如果在 `PATH` 中找不到 Node.js，请设置 `DOCARA_NODE_BINARY`。如需使用另一份实现了同一 Recipe 规范的 Framework 发行包，可通过 `DOCARA_SIMAI_UI_ROOT` 指定其位置。无需单独安装站点的 npm 依赖。

## 运行针对性测试

根据所修改的接口约定选择相应模块的测试。例如，要检查可移植 Markdown、组件及静态输出，请运行：

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/PortableSiteBuilderTest.php
```

针对性测试通过后，依次运行完整测试和以下检查：

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
git diff --check
```

## 构建文档

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../docara serve production --host=localhost --port=8000 --no-build
```

通过 HTTP 打开站点，用键盘实际操作修改过的功能。在 1440、768 和 390 像素宽度下分别检查浅色和深色主题。按 `Ctrl+C` 结束预览。

## 提交验收

- 将修复、版本发布、站点发布以及对 Framework 仓库的修改分开处理。
- 在提升生命周期阶段前，补充正常和异常用例的测试。
- 保持规范 JSON 的语义，避免为匹配生成的 HTML 而修改它。
- 在干净的环境中构建两次，确认两次输出一致。
- 提交完整的提交哈希（SHA），并说明结果涵盖的范围。

测试通过只说明受测场景符合预期。生产使用、公开发布以及其他组件的就绪情况仍需分别确认。
