---
description: "在 Markdown 中调用 ui.button 并指定文字和样式，即可在正文中显示 SIMAI Framework 按钮。"
---

# 正文中的按钮

在 Markdown 中写入三行即可在正文中显示 SIMAI Framework 样式的按钮，无需编写 HTML。

::::example {src="/zh-hans/demonstrator-results/smart-button/" label="效果"}
### 页面的 Markdown 源码

:::code {src="../demonstrator-results/smart-button.md" lang=markdown highlight="10-12"}
:::
::::

## 工作原理

1. `:::ui.button` 调用 SIMAI Framework 的按钮。
2. `text` 设置按钮文字，`preset` 选择预设样式；其余参数沿用该预设的设置。
3. 此按钮本身不执行跳转。若要链接到另一个页面，请使用 [Docara 链接按钮](/zh-hans/components/inline/button/)。

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `text` | 按钮文字，最多 120 个字符 |
| `preset` | 预设样式：`primary`、`secondary`、`outline`、`link` 及其 `_on_surface` 变体 |
| `size` | 尺寸：`1/3`、`1/2`、`1`、`2` 或 `3` |
| `disabled` | 是否禁用按钮 |
| `aria-label` | 供屏幕阅读器使用的按钮名称 |

## 另请参阅

- [带行动按钮的页头](../region-header/)
- [正文中的提示框](../smart-alert/)
- [SIMAI Framework 组件](/zh-hans/components/simai-framework/smart-ui/)
