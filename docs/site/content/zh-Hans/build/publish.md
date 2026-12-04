---
description: 如何发布通过 verify-static 检查的目录、验证发布包，以及直接回滚到已验收的目录而无需重新构建。
tags: [部署, 发布, 上线, deploy]
---

# 发布与回滚

只发布已通过 `verify-static` 的目录。本流程适用于不同托管环境，请使用基础设施已有的复制和切换命令。

## 准备可验证的发布包

准备好发布包后仍需单独发布。在指定版本的干净工作副本中，运行 `scripts/build-release-package.php` 生成 ZIP，然后用 `scripts/verify-release-package.php` 验证配套的 `release-manifest.json`。对于相同的代码版本、软件版本号和计划使用的标签，两个独立的工作副本应生成逐字节相同的 ZIP、清单和校验和。

清单记录源码版本、归档文件及其每个文件的 SHA-256、锁定的 SIMAI Framework 版本、文件归属和软件物料清单（SBOM）。ZIP 排除 Git、CI、测试、工作报告、本地缓存和凭据。在正式决定发布前，必须保持 `published=false`。

更新前备份项目及其 `composer.lock`。安装已验证的确切 ZIP，依次执行 `update --verify` 和 `update --dry-run`，核对操作后再执行 `update --apply`。文本、资源、`docara.json`、章节和页面配置以及各语言的 `lang.json` 都归项目所有，更新不会覆盖这些文件。遇到错误时，运行 `update --rollback=<id>`，并核对恢复的引擎文件哈希和锁文件。

出现下列情况时停止发布：

- 源码版本或哈希不匹配；
- 文件归属与预期不符或不明确；
- 更新计划已过期或回滚包已损坏；
- 依赖项没有锁定到确切版本；
- 构建中存在失效链接；
- 浏览器检查或安全检查未通过；
- 无法在第二个干净工作副本中重现相同的 ZIP。

## 1. 设置站点地址

构建前，在 `docara.json` 中设置 `base_url`：

```json
{
  "schema": "docara.site.v1",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "base_url": "/docs/"
}
```

部署到域名根目录时使用 `"/"`，部署到子目录时使用 `"/docs/"`。不要在构建后手动修补链接。

## 2. 构建并验证

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

如果命令以非零状态码退出，请停止发布。

## 3. 记录目录指纹

列出已验证目录中的文件及其哈希。例如，在提供 `shasum` 的环境中运行：

```bash
(
  cd build_production
  find . -type f -exec shasum -a 256 {} \; | LC_ALL=C sort
) > build_production.manifest.sha256
shasum -a 256 build_production.manifest.sha256
```

将清单与部署记录一起保存在发布目录之外。请用相同的命令为源目录和预发布目录计算哈希。

## 4. 复制到新的预发布目录

避免就地覆盖正在使用的目录。创建一个以版本号命名的新目录，例如：

```text
releases/2026-07-19T120000Z/
```

仅复制 `build_production` 的内容。通过基础设施的凭据管理机制提供访问凭据，避免将其写入 Docara 源码、命令历史、Markdown 或构建后的站点。

复制后，为预发布目录（staging）生成同样的文件清单，与源目录的清单比较。结果不一致时停止切换。

## 5. 检查主要功能

切换前，通过预发布地址或本地地址映射检查以下项目：

1. 首页返回成功的 HTTP 状态码。
2. 嵌套页面可以通过自己的地址打开。
3. CSS、Framework 资源、标志和网站图标均能加载，没有 404。
4. 搜索能找到一个已知页面。
5. 访问指向标题的 `#…` 链接时，页面滚动到该标题。
6. 浅色、深色和跟随系统的主题均清晰可读。
7. 没有重定向到 `base_url` 之外的路径。

检查的必须是已经通过指纹比对的那一份预发布目录。

## 6. 一次完成切换

如果托管平台支持发布目录，将一个链接切换到新目录即可。否则，请使用平台提供的原子部署功能。保留上一个可用版本，直到切换后的检查全部完成。

立即通过公开地址再次进行简短检查。

## 7. 回滚

如果出现 404、资源丢失、搜索失效、地址前缀错误或其他故障：

1. 停止进一步修改。
2. 将链接恢复到上一个已验证的版本。
3. 再次检查首页、嵌套页面、资源和搜索。
4. 记录失败版本的目录指纹和故障表现。
5. 修复源文件，再次执行构建、验证、复制到预发布目录的流程。

回滚会直接恢复此前验收且未修改的目录，无需重新构建旧版。

## 此流程的适用范围

本地构建、验证和预发布检查不能代替生产站点对安全性、可访问性、许可证、访问权限和变更窗口的具体要求。原有的 Node 和 Yarn 流程也无法证明可移植部署已准备就绪。

## 另请参阅

- [检查构建](/zh-hans/build/verify/)
- [部署到托管服务器](/zh-hans/build/hosting/)
- [更新 Docara](/zh-hans/build/update/)
- [SEO 与 GEO](/zh-hans/settings/seo-and-geo/)：搜索引擎和 AI 助手如何找到已发布的站点。
