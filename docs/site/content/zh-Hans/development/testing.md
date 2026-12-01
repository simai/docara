---
description: 交付 Docara 修改前需要运行的测试，以及如何检查构建出的文档。
---

# 测试

交付修改前，先检查受影响的部分，再运行完整检查。

## 网站构建

用以下测试检查 Markdown 解析、菜单、页内目录、组件目录和网站构建：

```bash
vendor/bin/phpunit --do-not-cache-result \
  tests/Unit/PortableConfigurationTest.php \
  tests/Unit/PortableDocumentOutlineBuilderTest.php \
  tests/Unit/PortableMarkdownRendererTest.php \
  tests/Unit/PortableNavigationBuilderTest.php \
  tests/Unit/StaticBuildVerifierTest.php \
  tests/Unit/FrameworkComponentRuntimeTest.php \
  tests/Unit/EffectiveComponentCatalogTest.php \
  tests/Unit/DocumentationContractTest.php \
  tests/Unit/DocumentationExamplesTest.php \
  tests/PortableSiteBuilderTest.php \
  tests/PortableInitCommandTest.php \
  tests/PortableDocumentationSiteTest.php
```

## 整个代码仓库

```bash
vendor/bin/phpunit --do-not-cache-result
vendor/bin/pint --test
composer validate --strict --no-check-publish
git diff --check
```

生成的参考资料分别通过以下脚本的 `--check` 选项核对：

```bash
php scripts/capture-component-source-metadata.php --check
php scripts/capture-component-parameters.php --check
php scripts/capture-lang-reference.php --check
php scripts/capture-diagnostic-code-coverage.php --check
php scripts/capture-icon-names.php --check
```

还要验证 JSON 解析、从空目录新建并构建项目、两次构建的结果一致、源文件和最终页面中的链接，以及依赖中没有 `main` 或 `latest` 等浮动版本。用浏览器分别检查文档页和着陆页在深浅主题、宽屏和窄屏下的外观。

耗时较长的测试套件应逐个运行：部分旧测试共用一个临时目录。

## 文档

```bash
cd docs/site
php ../../docara build production
php ../../docara verify-static build_production
php ../../scripts/verify-page-weight.php build_production --config=page-weight.json
php ../../docara serve production --host=localhost --port=8000 --no-build
```

构建后的文档应满足以下条件：

- 每个作者编写的页面只有一个 H1 标题；
- 每个公开地址恰好对应一个 Markdown 文件，没有源文件就不能生成页面；
- 所有本地链接有效；
- 每条构建记录均含 `main_source=pagebuilder_document_ir`，同一页在完整构建与单页构建中生成的 HTML 一致。

机器可读的组件目录是构建产物，不会生成公开页面。

### 页面大小与加载

`build_production.docara/performance.json` 按页记录立即加载的样式、字体和脚本，以及请求数、体积和最大的共享文件。`verify-static` 会重新计算这些数据，拒绝过期的大小或哈希。`verify-page-weight.php` 规定页面大小阈值，见[页面大小](/zh-hans/build/verify/#页面大小)。应以实际测量结果为项目制定阈值，参考页、着陆页和简单站点需要的资源量各不相同。

### 阅读导航

必须覆盖以下反例：标题深度设为 1 或 7、HTML 中含有重复的 `id`、链接指向不存在的锚点、地址编码有误。用浏览器检查宽屏右侧的目录、平板和手机上可展开的目录、普通链接、清晰可见的焦点环，以及“上一页”和“下一页”按钮。操作时页面不应出现横向滚动。

## 另请参阅

- [开发入门](/zh-hans/development/getting-started/)
- [架构](/zh-hans/development/architecture/)
- [验证构建产物](/zh-hans/build/verify/)
