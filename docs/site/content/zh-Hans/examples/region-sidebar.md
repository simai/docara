---
description: "在 page.json 的 sidebar 区域添加第二部分，即可在左侧菜单下方显示简短的提示和链接，无需编写 HTML。"
---

# 菜单下方的提示

左侧菜单下方显示一个小区块，包含提示和相关页面的链接，帮助从搜索结果进入页面的读者找到下一步。

::::example {src="/zh-hans/demonstrator-results/region-sidebar/" label="效果"}
### page.json

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json highlight="11-29"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/region-sidebar.md" lang=markdown}
:::
::::

点击示例上方的“检查响应式布局”并选择手机。菜单会收起，通过页头中的按钮打开；提示也随菜单收起。

## 工作原理

1. `sidebar` 区域包含两个部分。第一部分 `docara.navigation` 显示标准网站菜单。
2. 第二部分 `docara.shell` 是容纳自定义区块的空容器。此处放入两个元素：段落 `p` 和链接 `a`。
3. 通过字段定义元素。Docara 生成 HTML 标记，并阻止插入脚本或外站地址。

:::code {src="../demonstrator-results/region-sidebar.page.json" lang=json lines="11-29" highlight="10,16" dedent=true}
:::

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `tag` | 元素类型：段落 `p`、链接 `a`、`span` 或 `div` |
| `text` | 元素文本，最多 500 个字符 |
| `href` | 链接地址：站内路径或页内锚点（如 `#anchor`） |
| `aria_label` | 供屏幕阅读器使用的链接名称 |
| `utilities` | 控制间距和背景的 SIMAI Framework 类，最多 16 个 |

若要在栏目内所有页面上显示提示，请将 `layout` 移至该栏目的 `section.json`。

## 另请参阅

- [页头、菜单与目录](../regions-composed/)
- [目录旁的提示](../region-aside/)
- [布局区域](/zh-hans/settings/layout-and-regions/)
