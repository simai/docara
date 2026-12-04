---
description: 在每次变更后构建并检查 Docara 站点。本文提供通用 CI 命令，以及通过 GitHub Actions 部署到 GitHub Pages 的完整工作流。
tags: [ci, github-actions, github-pages, 自动构建, 验证]
---

# 在 CI 中构建

自动构建能在错误上线前发现问题。每次变更都从头构建，通过检查后才发布。Docara 遇到错误时会以非零状态码退出，CI 会据此将检查标记为失败。

## 构建服务器要求

- PHP 8.2 或更高版本，并启用 `ctype`、`dom`、`intl`、`json`、`libxml` 和 `mbstring` 扩展；
- Composer;
- Node.js 20 或更高版本。

构建产物全部是静态文件，托管服务器无需安装 PHP 或 Node.js。

## 通用 CI 命令

这些步骤适用于 GitHub Actions、GitLab CI、Jenkins 以及在自己的服务器上运行的脚本。请在包含 `docara.json` 和 `composer.json` 的项目根目录下运行。

```bash
composer install --no-interaction --prefer-dist
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara qa report --env=production --min-score=80
php vendor/simai/docara/scripts/verify-page-weight.php build_production
```

| 步骤 | 作用 |
| --- | --- |
| `composer install` | 安装 `composer.lock` 锁定的 Docara 版本。 |
| `build production` | 构建站点。页面或配置有误时停止。 |
| `verify-static` | 检查输出目录中的链接、文件、搜索和内部数据。 |
| `qa report --min-score=80` | 文档质量评分低于 80 分（满分 100 分）时，检查失败。 |
| `verify-page-weight.php` | 页面或图片超过大小限制时，检查失败。 |

最后两步可选。可以用 `docara.authoring.json` 的 `quality.min_score` 字段保存质量阈值，详见[文档质量](/zh-hans/authoring/documentation-quality/)。通过 `--config=page-weight.json` 指定文件大小限制，详见[页面大小](/zh-hans/build/verify/#页面大小)。

所有步骤通过后，只发布 `build_production` 目录。

## GitHub Actions 与 GitHub Pages

下面的工作流在 `main` 分支发生变更时构建站点，并将其部署到 GitHub Pages。Docara 自己的文档站也采用这一流程。

首次运行前，在 **Settings → Pages → Source** 中选择 **GitHub Actions**，然后保存以下文件 `.github/workflows/docs.yml`：

```yaml {title=".github/workflows/docs.yml"}
name: Documentation

on:
  push:
    branches: [main]
  pull_request:
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: pages
  cancel-in-progress: false

jobs:
  build:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@11d5960a326750d5838078e36cf38b85af677262
      - id: pages
        uses: actions/configure-pages@45bfe0192ca1faeb007ade9deae92b16b8254a0d # v6.0.0
      - uses: shivammathur/setup-php@f3e473d116dcccaddc5834248c87452386958240
        with:
          php-version: "8.3"
          coverage: none
          tools: composer
      - run: composer install --no-interaction --prefer-dist
      - uses: actions/setup-node@49933ea5288caeca8642d1e84afbd3f7d6820020 # v4.4.0
        with:
          node-version: "24"
      - name: Set the site address
        env:
          BASE_PATH: ${{ steps.pages.outputs.base_path }}
          SITE_URL: ${{ steps.pages.outputs.base_url }}
        run: |
          jq --arg base "${BASE_PATH%/}/" --arg site "${SITE_URL%/}/" \
            '.base_url = $base | .site_url = $site' docara.json > docara.json.ci
          mv docara.json.ci docara.json
      - run: php vendor/bin/docara build production
      - run: php vendor/bin/docara verify-static build_production
      - uses: actions/upload-pages-artifact@fc324d3547104276b827a68afc52ff2a11cc49c9 # v5.0.0
        with:
          path: build_production

  deploy:
    if: github.event_name != 'pull_request'
    needs: build
    runs-on: ubuntu-latest
    permissions:
      pages: write
      id-token: write
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    steps:
      - id: deployment
        uses: actions/deploy-pages@368f82528645a54fb793d4d04e342629a3f51346 # v5.0.1
```

需要留意以下设置：

- **站点地址。** GitHub Pages 项目站点的地址是 `https://<owner>.github.io/<repository>/`，其中包含一个子目录。“Set the site address” 步骤从 GitHub 获取地址并写入 `base_url` 和 `site_url`。仓库中的 `docara.json` 仍可保留 `"base_url": "/"` 以便本地开发。使用自定义域名时，GitHub 返回空路径，站点从域名根目录提供服务。详见[站点地址](/zh-hans/settings/site-address/)。
- **拉取请求检查。** `pull_request` 触发构建和检查。`deploy` 的 `if` 条件会跳过部署。
- **固定操作版本。** 示例使用确切的提交来指定操作，避免可变标签随新版本更新而改变工作流。需要升级时手动更新这些提交。

## 检查失败时

Docara 用方括号显示错误代码。请在[错误代码参考](/zh-hans/reference/errors/)中查找原因和修复方法。要在本地重现错误，从 `composer install` 开始执行相同的命令。

常见的 CI 问题：

| 现象 | 原因与解决方法 |
| --- | --- |
| CI 构建失败，本地构建成功 | 本地使用了不同版本的 Docara。将 `composer.lock` 提交到仓库，并运行 `composer install`，避免使用 `composer update`。 |
| 检查通过，但发布后样式丢失、链接指向错误地址 | `base_url` 与实际访问地址不一致。`verify-static` 会根据构建自身的 `base_url` 检查输出。请检查设置站点地址的步骤。 |
| `QUALITY_SCORE_BELOW_MINIMUM` | 质量评分低于阈值。在本地运行 `qa report`，先修复报告列为优先处理的页面。 |

## 另请参阅

- [检查构建](/zh-hans/build/verify/)
- [部署到托管服务器](/zh-hans/build/hosting/)
- [发布与回滚](/zh-hans/build/publish/)
- [站点地址](/zh-hans/settings/site-address/)
