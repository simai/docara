---
description: 在正文中突出建议、警告或错误信息，避免读者错过。
---

# 提示框

提示框突出读者不能错过的信息，例如建议、操作结果、警告或错误。

## 示例

:::example {label="提示框"}
```markdown
:::alert {type=info}
#### 提示

继续按正常流程操作。
:::
```
:::

## 标记语法

```markdown
:::alert {type=warning}
#### 简述当前情况

说明发生了什么以及接下来应如何操作。
:::
```

- 第一行可放置 `##` 至 `#####` 标题，简要概括情况。
- 标题下方写明细节或下一步操作。提示框缺少正文会导致构建停止。
- 也可以省略标题，直接写一两行短消息。整页公告常用这种形式。

此组件使用 SIMAI Framework 的提示框（`sf-alert`）。

## 用法

### 类型

`type` 表明消息的含义，同时决定颜色和图标。

:::example {label="提示框类型"}
```markdown
:::alert {type=clear}
#### 说明

此消息无需采取任何操作。
:::

:::alert {type=info}
#### 提示

继续按正常流程操作。
:::

:::alert {type=success}
#### 完成

构建已通过检查。
:::

:::alert {type=warning}
#### 注意

发布前请检查参数。
:::

:::alert {type=danger}
#### 需要修正

配置未通过检查。
:::
```
:::

### 无标题

简短的整页公告，例如文档版本、有效期或重大变更，可以省略标题，放在页首。

:::example {label="无标题提示框"}
```markdown
:::alert {type=warning variant=flat}
此版本已停止接收安全更新。
:::
```
:::

旧版使用单独的 `:::banner` 块。它仍可正常构建，但 `docara validate page` 会建议替换为无标题提示框（`MARKDOWN_PARAMETER_DEPRECATED`）。

### 外观

`variant` 调整视觉强调程度，不改变消息含义。

:::example {label="提示框外观"}
```markdown
:::alert {type=info variant=default}
#### 实心

适合大多数提示。
:::

:::alert {type=info variant=flat}
#### 无阴影

适合无需强调的消息。
:::

:::alert {type=info variant=outlined}
#### 带边框

适合使用较轻的视觉强调。
:::
```
:::

## 无障碍

- 提示框是一个由标题命名的 `status` 区域，屏幕阅读器会单独播报。无标题的 `danger` 提示框是 `alert` 区域，会立即播报。
- 图标和标题也应传达消息类型，避免只依靠颜色。标题可以写为“注意”或“需要修正”。
- 避免连续放置多个提示框，以免读者忽略它们。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `type` | `clear`, `info`, `success`, `warning`, `danger` | `info` | 消息含义：`clear` 为中性消息，`info` 为信息，`success` 为成功，`warning` 为警告，`danger` 为危险或错误。 |
| `variant` | `default`, `flat`, `outlined` | `default` | `default` 使用填充背景，`flat` 不显示阴影，`outlined` 使用边框。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [折叠块](../details/)适合补充说明
- [SIMAI Framework 的 ui.* 组件](../../simai-framework/smart-ui/)中的 `ui.alert`
