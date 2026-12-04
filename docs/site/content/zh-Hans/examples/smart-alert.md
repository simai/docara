---
description: "在 Markdown 中调用 ui.alert 并传入参数，即可在正文中显示醒目的 SIMAI Framework 提示框。"
---

# 正文中的提示框

示例在正文中插入醒目的警告，提醒读者测试模式不会实际扣款。提示框直接用 Markdown 配置，无需编写 HTML。

::::example {src="/zh-hans/demonstrator-results/smart-alert/" label="效果"}
### 页面的 Markdown 源码

:::code {src="../demonstrator-results/smart-alert.md" lang=markdown highlight="10-12"}
:::
::::

## 工作原理

1. `:::ui.alert` 调用 SIMAI Framework 的提示框。
2. 下一行以 JSON 提供参数。Docara 在构建时检查参数；遇到未知参数或无效值时会停止构建。
3. 提示框跟随网站主题。

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `type` | 提示类型：`info`、`success`、`warning`、`danger` 或 `clear` |
| `variant` | 外观：`default`、`flat` 或 `outlined` |
| `title` | 标题，最多 160 个字符 |
| `supporting-text` | 正文，最多 500 个字符 |
| `closable` | 是否允许关闭提示 |
| `aria-label` | 供屏幕阅读器使用的提示名称 |

简单的说明可以使用 Docara 的[提示框区块](/zh-hans/components/blocks/alert/)，无需引入 SIMAI Framework。

## 另请参阅

- [目录旁的提示](../region-aside/)
- [正文中的按钮](../smart-button/)
- [SIMAI Framework 组件](/zh-hans/components/simai-framework/smart-ui/)
