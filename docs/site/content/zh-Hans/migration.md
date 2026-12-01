# 迁移现有网站

迁移由其他生成器构建的网站时，需要手动创建新目录，移入 Docara 支持的内容，比较结果后再切换线上网站。

如果项目已使用 Docara 2.x 构建，可直接按[从 2.x 升级到 3.0](/zh-hans/build/update/#从-2-x-升级到-3-0)操作，无需新建目录。

## 安全迁移流程

1. 记录原始修订版本、可用的构建产物和公开 URL 列表。
2. 在空目录中运行 `docara init` 创建项目。
3. 迁移 Markdown 和项目资源，并将设置写入 `docara.json`、`section.json` 和 `<page>.page.json`。
4. 在 `redirects.json` 中登记旧的公开 URL。
5. 运行 `build production` 和 `verify-static build_production`。
6. 通过 HTTP 比较内容、路由、搜索、主题和响应式布局。
7. 备份已发布的目录并验证回滚方法。

新网站使用已注册的组件和 SIMAI Framework 生成界面，无需迁移旧代码、模板和前端构建流程。

:::ui.alert
{"type":"info","variant":"default","title":"请手动迁移网站","supporting-text":"init 命令用于创建新项目，不能用来转换现有目录。","closable":false,"aria-label":"在新目录中迁移网站"}

:::
