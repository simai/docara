---
description: 已发布页面的地址变化时，在 redirects.json 中把旧地址重定向到新地址，无需创建 Markdown 占位页或编写 PHP。
---

# 重定向

如果已发布页面的地址发生变化，可设置重定向，让旧链接继续指向相同内容。在可移植的 Docara 项目中，重定向通过构建配置声明，无需添加 Markdown 占位页或项目 PHP 代码。

## 启用重定向

在网站级配置中指定文件名：

```json
{
  "schema": "docara.site.v1",
  "redirects_file": "redirects.json"
}
```

创建 `redirects.json`：

```json
{
  "schema": "docara.redirects.v1",
  "version": 1,
  "redirects": [
    {
      "from": "guide/old-install",
      "to": "start"
    }
  ]
}
```

`from` 和 `to` 均填写路由路径，首尾不加 `/`。`to` 为空表示当前 `base_url` 的根页。空的 `from` 保留给系统的语言重定向，不能写入自定义文件。构建工具会自动应用 `base_url`。

### 跳转到指定章节

如果旧页面已合并为另一页的一个章节，在 `to` 后加上 `#` 和该标题在地址栏中对应的锚点：

```json
{ "from": "components/tree-item", "to": "components/blocks/tree#élément" }
```

读者会直接到达“Élément”标题。锚点可使用任意语言。构建时会对发布地址中的锚点做百分号编码（此处为 `%C3%A9l%C3%A9ment`），浏览器按原文找到对应的标题。`verify-static` 会检查目标页是否有该 `id` 的元素，若无则检查失败。

使用对称语言路由时，另一个发布步骤会自动创建 `/` → `/<default_locale>/`。如果启用 `legacy_unprefixed_redirects`，它还会为所有原先没有语言前缀的页面创建重定向。这些记录保存在 `build_<environment>.docara/locale-routes.json`，无需在 `redirects.json` 中重复声明。

## 构建产物

在源路由下生成的静态 `index.html` 包括：

- 指向目标页面、不带章节锚点的 `canonical` 链接；
- `robots: noindex`；
- 通过 meta 标签刷新页面的指令；
- 一条指向同一目标、读者可直接点击的普通链接。

`build_<environment>.docara/redirects.json` 还记录规范化源数据的 SHA-256、语言、`documentation_version`、`base_url`、输出和最终 URL，供 `verify-static` 和发布步骤核对。JSON 排版和记录顺序不影响该哈希值。

静态后备页面的 HTTP 状态码取决于托管环境。如果网站迁移出于 SEO 原因需要返回 `301` 或 `308`，应根据同一份已检查的列表生成服务器规则，并单独验收。

## 会中止构建的情况

遇到以下情况时，构建会在清理上次输出之前停止：

- 目标不是已生成的页面；
- 源路由与页面、目录、文件或系统路由冲突；
- 源与目标相同；
- 目标也是另一条重定向的源，形成链或循环；
- 出现外部 URL、查询参数、路径穿越或不安全的编码；
- 章节锚点为空，或含有空格、第二个 `#`；
- 文件越过符号链接或硬链接边界，或不符合模式。

输入数组中的记录顺序不影响结果，构建记录和输出均按规范顺序排列。

## 多语言路由

重定向本身无法证明两个地址的内容相同。不要仅为了避免 404 而跳转到另一种语言。可以保留旧的参考页面，也可以在独立的网站版本中准备同语言页面。

修改后运行：

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

通过 HTTP 访问同一份构建产物中的源地址和一个普通目标地址，检查结果。

## 另请参阅

- [菜单与章节](/zh-hans/authoring/navigation/)：页面地址变化
- [多语言网站](/zh-hans/authoring/multilingual-site/)：无语言前缀地址的重定向
- [重定向错误代码](/zh-hans/reference/errors/site/#重定向)
