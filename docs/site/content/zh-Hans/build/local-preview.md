---
description: "使用 serve 命令在自己的计算机上构建和预览站点，并在浏览器中检查页面。"
---

# 本地预览

`serve` 命令先构建指定环境，然后启动 PHP 内置服务器。

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

如果已经构建完成，请添加 `--no-build`：

```bash
php vendor/bin/docara serve local --host=localhost --port=8000 --no-build
```

使用 ServBay 或其他本地 Web 服务器时，将站点根目录指向 `build_local` 或 `build_production` 的内容。不要将根目录指向 Markdown 和 JSON 源文件。

启动后，检查首页、嵌套路由、浅色和深色主题，以及浏览器开发者工具中的 Network 和 Console。

如果页面包含多个 H2/H3 标题，还要检查：

- 桌面视口：目录固定在右侧，面包屑以及“上一页”和“下一页”链接均指向预期页面。
- 视口宽度不超过 1152 px 时，可通过文章上方的原生 details 元素展开目录。
- 视口宽度不超过 704 px 时，“上一页”和“下一页”纵向排列，不出现水平溢出。
- 按 Tab 时焦点清晰可见，按 Enter 可打开链接，访问 `#fragment` 时目标标题出现在视口内。
- 在浅色和深色主题下，三处导航区域的对比度均足够。

## 另请参阅

- [检查构建](/zh-hans/build/verify/)
- [构建站点](/zh-hans/build/php-only/)
- [serve 命令](/zh-hans/reference/cli/)
