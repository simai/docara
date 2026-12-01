# 故障排查

根据现象找到对应条目，修正 Markdown 或 JSON 源文件，然后重新构建。不要修改 `build_local` 或 `build_production` 中的文件，下次构建会覆盖它们。

如果构建或命令输出了方括号括起的代码，例如 `[FRONT_MATTER_KEY_UNKNOWN]`，可在[错误代码参考](/zh-hans/reference/errors/)中查找原因和解决方法。

## Composer 找不到 3.x 版本

如果出现 `Root composer.json requires simai/docara ^3.0, found simai/docara[... v2.18.2] but it does not match the constraint`，说明 Composer 只找到了 2.x 分支。Docara 3.x 已在 Packagist 发布，常见原因是 Composer 元数据缓存过期，或者 `composer.json` 中的 `repositories` 条目仍指向旧仓库。如果有这样的条目，请将其删除，然后清除缓存并重新安装：

```bash
composer clear-cache
composer require simai/docara:^3.0
```

## Composer 提示缺少 PHP 扩展

出现 `simai/docara requires ext-intl * -> it is missing from your system` 一类消息，表示 PHP 缺少相应扩展。Docara 使用 `ctype`、`dom`、`intl`、`json`、`libxml` 和 `mbstring`。为 `php -v` 显示的 PHP 版本安装所需扩展，再用 `php -m` 确认。

## `init` 拒绝创建项目

`Initialization requires an empty target directory` 表示目录中已有其他文件。`init` 接受空目录，或运行 `composer require` 后仅包含 `composer.json`、`composer.lock` 和 `vendor/` 的目录。还允许存在 `.git/`、`.gitignore`、`.gitattributes` 和 `.DS_Store`。请在新目录中创建项目，或将其他文件移出。

`Detected an existing Docara project` 表示项目已创建。使用 `docara update` 更新项目辅助文件，使用 `docara upgrade` 升级 Docara 版本（见[更新 Docara](/zh-hans/build/update/)）。

## 构建时找不到 Node.js

`COMPOSITION_RECIPE_RUNTIME_REQUIRED` 表示找不到 `node` 命令。构建需要 Node.js 20 或更高版本来执行 SIMAI Framework 的页面组装代码。请安装 Node.js 或指定其路径：

```bash
export DOCARA_NODE_BINARY=/path/to/node
php vendor/bin/docara build production
```

Node.js 仅用于构建，部署后的静态网站不需要它。

## 构建在验证 JSON 时中断

在错误消息中找到文件名、JSON Pointer 和代码 `SCHEMA_VALIDATION_FAILED`。

1. 检查逗号、引号和值的类型。
2. 对照[模式参考](/zh-hans/reference/schemas/)检查字段。
3. 删除未知字段，不要留作备用。
4. 重新运行 `php vendor/bin/docara build local`。

如果修改了章节设置，请检查最近一级的 `section.json`；如果只修改了一页，请检查对应的 `<page>.page.json`。

`SECTION_DESCRIPTOR_LEGACY_NAME` 表示发现了旧文件名 `_section.json`。将报错的文件重命名为 `section.json`，只保留这个规范名称。其他文件验证错误见[通用错误代码](/zh-hans/reference/errors/#通用错误代码)。

## 页面打开后没有样式

请通过 HTTP 预览页面，避免直接通过 `file://` 打开 HTML：

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

在浏览器开发者工具的 Network 面板中，确认锁定提交对应的 Core CSS 和 JS 及 `_docara/framework` 中的本地文件均加载成功。如果使用 ServBay 或其他服务器，请将文档根目录指向 `build_local` 或 `build_production`，而非项目源码目录。

## 修改后仍显示旧版本

`--no-build` 会直接预览上一次的构建产物。按 `Ctrl+C` 停止预览，然后运行不带该选项的 `serve`：

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

如果 Docara 请求确认清理目标目录，而你拒绝清理，预览就不会启动。这样可以避免将旧构建误当成新结果。

## 嵌套路由或组件返回 404

本地预览请使用 `docara serve`。内置只读路由器支持简洁 URL 和带点的标识符，例如可以访问 `/components/blocks/alert/`。

在外部服务器上启用标准的目录索引，使目录请求返回 `index.html`。不要将 URL 重写到 PHP，也不要将请求转到 Markdown 源文件。

## 组件调用被拒绝

在[组件参考](/zh-hans/components/)中找到准确的标识符：

- 状态为 `supported` 的组件提供可用的调用方式和交互示例；
- 不可用的条目会说明原因、可用的替代方案和接入条件；
- 删除无法识别的属性；
- `FRAMEWORK_PROP_MANAGED` 表示该字段由 Docara 计算；
- 出现 `FRAMEWORK_COMPONENT_UNSUPPORTED` 时，不要通过使用相似的自定义元素来绕过限制。

组件和参数的所有错误代码见[组件及其参数](/zh-hans/reference/errors/content/#组件及其参数)。

受支持组件的准确语法请以自动生成的组件页面为准。旧的手工路由可能已经过时。

## 搜索找不到页面

检查继承后最终生效的设置：

```json
{
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

修改后请重新构建网站。`search.enabled` 控制网站的搜索功能，`search.indexed: false` 则将特定页面排除在索引之外。

## `verify-static` 报告链接损坏

修改 Markdown 源文件中的链接，然后重新执行生产构建：

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

正文链接使用最终路由 `/section/page/`，不要写成 `page.md`。对于带 `#fragment` 的链接，请检查构建后的标题实际使用的 `id`。报告中各个 `@...` 标记的含义见[构建验证](/zh-hans/reference/errors/verify-static/)。

## 页面混用了不同主题的样式

不要在 Markdown 中自行添加 `theme-light` 或 `theme-dark` 类。在阅读设置中选择主题，重置用户偏好并检查 `system` 模式。界面应使用 SIMAI Framework 的设计令牌，避免硬编码颜色。

## 预览端口被占用

按 `Ctrl+C` 停止旧进程，或使用其他端口：

```bash
php vendor/bin/docara serve local --host=localhost --port=8010
```

迁移现有网站时，请参阅单独的[迁移流程](/zh-hans/migration/)。
