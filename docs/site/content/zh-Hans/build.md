# 构建与发布

构建需要 PHP 和 Node.js 20 或更高版本，无需 Vite、npm 包或其他前端构建工具。构建命令读取 Markdown 和 JSON，检查 Framework 锁定文件，并生成可直接发布的静态目录。Node.js 用于运行 SIMAI Framework 的页面组装代码。

## 安全发布流程

:::steps
1. 生成 `production` 构建产物。
2. 使用 `verify-static` 检查产物。
3. 使用 `serve --no-build` 通过 HTTP 预览同一份产物。
4. 发布前，将检查过的目录复制到预发布环境。
5. 比对摘要并执行冒烟测试，确认通过后再切换流量。
6. 如果出现错误，切回已保存的上一版目录。

:::

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

预览会占用当前终端。按 `Ctrl+C` 退出。请勿通过 `file://` 打开文件。

## 指南

- [构建网站](/zh-hans/build/php-only/)：命令、输出目录和可复现构建
- [本地预览](/zh-hans/build/local-preview/)
- [验证构建](/zh-hans/build/verify/)
- [在 CI 中构建](/zh-hans/build/ci/)：通用 CI 命令，以及通过 GitHub Actions 发布到 GitHub Pages 的现成工作流
- [部署到托管平台](/zh-hans/build/hosting/)
- [发布与回滚](/zh-hans/build/publish/)
- [为门户构建网站](/zh-hans/build/portal/)
- [更新 Docara](/zh-hans/build/update/)：包括从 2.x 升级到 3.0

本地验证通过后，公开发布或部署到生产环境仍需单独授权。
