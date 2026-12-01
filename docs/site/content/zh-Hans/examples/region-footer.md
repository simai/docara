---
description: "在 page.json 中配置 footer 区域，即可在页底显示文字和链接，无需编写 HTML。"
---

# 页脚

示例在页底显示一行公司信息和一个链接。默认情况下页面没有页脚，需要单独启用。

::::example {src="/zh-hans/demonstrator-results/region-footer/" label="效果"}
### page.json

:::code {src="../demonstrator-results/region-footer.page.json" lang=json highlight="7-30"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/region-footer.md" lang=markdown}
:::
::::

在示例预览中滚动到页面底部即可看到页脚。

## 工作原理

1. 默认情况下，所有页面的 `footer` 区域均关闭。设置 `"enabled": true` 可将其启用。
2. 页脚包含一个 `docara.shell` 部分，其中有一个段落和一个链接。
3. Docara 自动添加页脚上方的分隔线和留白，并将页脚文字与菜单项对齐，无需自定义 CSS。

:::code {src="../demonstrator-results/region-footer.page.json" lang=json lines="7-30" highlight="2,7" dedent=true}
:::

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `enabled` | 是否显示页脚 |
| `tag` | 元素类型：`p`、`a`、`span` 或 `div` |
| `text` | 元素文本，最多 500 个字符 |
| `href` | 链接地址：站内路径或页内锚点（如 `#anchor`） |
| `utilities` | 控制间距、背景和布局的 SIMAI Framework 类 |

若要在所有页面上显示页脚，请将 `layout` 移至 `docara.json`。

## 另请参阅

- [菜单下方的提示](../region-sidebar/)
- [三级设置](../composition-inheritance/)
- [布局区域](/zh-hans/settings/layout-and-regions/)
