---
description: 用可折叠的文件夹和清晰的层级展示项目目录与文件。
---

# 文件树

文件树展示目录和文件之间的层级，帮助读者找到文件并了解相邻内容。

## 示例

:::example {label="文件树"}
```markdown
:::tree
- content
  - ru
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
:::

## 标记语法

```markdown
:::tree
- 目录
  - 子文件
- 文件
:::
```

- 块内应有一个 Markdown 无序列表。每级嵌套缩进两个空格。
- 含子列表的项目是文件夹，其他项目是文件。名称中可以使用代码，例如 `` `index.md` ``。

此块使用 SIMAI Framework 的树组件（`sf-tree`）。

## 用法

### 折叠文件夹

默认可以折叠文件夹。`interactive=false` 将树显示为静态嵌套列表：所有文件夹都展开，无法点击。每个名称前都有文件或文件夹图标，子级与父文件夹名称起始处对齐。

:::example {label="静态文件树"}
```markdown
:::tree {interactive=false}
- content
  - index.md
- docara.json
:::
```
:::

## 状态

### 展开的文件夹

页面打开时所有文件夹都已展开，即使禁用脚本也能看到完整结构。折叠后会显示关闭的文件夹图标。

## 无障碍

- 文件树具有 `tree` 角色。按 Tab 进入，使用上下方向键在行间移动，右键展开文件夹，左键收起。Home 和 End 分别跳至第一行和最后一行。
- 也可以点击文件夹图标来折叠它。
- 静态树是嵌套列表，不能移入焦点。屏幕阅读器将其作为多层列表读出。
- 文件树用于说明结构。需要提供站内导航链接时，请使用侧边菜单。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `interactive` | `true`, `false` | `true` | 是否可用鼠标或键盘折叠文件夹。设为 `false` 时始终展开。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [项目文件](/zh-hans/start/project-files/)中的 Docara 项目树
- [列表与引用](/zh-hans/authoring/markdown/#列表与引用)
- [代码](../../code-and-data/code/)
