---
description: "在 outline 区域添加 SIMAI Framework 提示框，在右侧页内目录下方显示重要警告。"
---

# 目录旁的提示

右侧目录下方的警告会在读者滚动页面时保持可见，适合展示阅读时必须留意的规则。

::::example {src="/zh-hans/demonstrator-results/region-aside/" label="效果"}
### page.json

:::code {src="../demonstrator-results/region-aside.page.json" lang=json highlight="11-32"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/region-aside.md" lang=markdown}
:::
::::

点击示例上方的“检查响应式布局”并选择手机。手机布局会隐藏右栏，提示也会随之消失。如果所有读者都必须看到这条警告，请将其放在正文中。

## 工作原理

1. `outline` 是右栏区域。第一部分 `docara.outline` 根据页面标题生成目录。
2. 第二部分包含 SIMAI Framework 的 `ui.alert` 提示框。Docara 会在构建时检查其参数。
3. 提示框跟随网站主题，在深色主题中也会使用深色外观。

:::code {src="../demonstrator-results/region-aside.page.json" lang=json lines="16-30" highlight="5-13" dedent=true}
:::

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `type` | 提示类型：`info`、`success`、`warning`、`danger` 或 `clear` |
| `variant` | 外观：`default` 带填充，`flat` 为扁平样式，`outlined` 带边框 |
| `title` | 标题，最多 160 个字符 |
| `supporting-text` | 正文，最多 500 个字符 |
| `closable` | 是否允许关闭提示 |
| `aria-label` | 供屏幕阅读器使用的提示名称 |

## 另请参阅

- [菜单下方的提示](../region-sidebar/)
- [正文中的提示框](../smart-alert/)
- [SIMAI Framework 组件](/zh-hans/components/simai-framework/smart-ui/)
