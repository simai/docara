---
description: 在操作说明中标记按键和组合键，帮助读者区分键盘输入、正文和代码。
---

# 键盘输入

在操作说明中用按键标记区分键盘按键、正文和代码。

## 示例

:::example {label="按键"}
```markdown
按 :kbd[Esc] 关闭窗口。
```
:::

## 标记语法

```markdown
:kbd[Ctrl]
```

- 在方括号中写入键盘上显示的名称。此处只接受纯文本，不解析 HTML；`<` 和 `>` 按原样显示。
- 空按键 `:kbd[]` 会使构建停止并报告 `CONTENT_COMPONENT_SLOT_REQUIRED`。

## 用法

### 组合键

分别标记每个按键，中间用普通文本 `+` 连接。SIMAI Framework 会把这些按键排成一组，不显示中间的加号。如果按键之间夹有“然后”等词，则保留为独立按键，表示依次按下。

:::example {label="组合键"}
```markdown
按 :kbd[⌘] + :kbd[K] 打开搜索，然后按 :kbd[Enter]。
```
:::

## 无障碍

- SIMAI Framework 使用 `<kbd class="sf-kbd">` 显示按键，单个字符（如 `⌘`、`K`）显示在正方形中。组合键由外层 `<kbd class="sf-kbd--group">` 包裹，标记中的 `+` 保留在 `.sf-kbd-join` 元素内。屏幕阅读器可以将其识别为键盘输入。
- 使用键盘上实际标注的名称或符号，例如 `Esc`、`Enter`、`⌘`。
- 菜单命令、文件名或代码应使用普通文本或反引号，不使用按键标记。

## 参数

<!-- docara:component-parameters:start -->

无参数。

<!-- docara:component-parameters:end -->

添加参数（例如 `:kbd[Esc]{size=1}`）会使构建停止并报告 `CONTENT_COMPONENT_PROP_UNKNOWN`。

## 另请参阅

- [徽标](../badge/)
- [代码](../../code-and-data/code/)
