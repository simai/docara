---
description: 用卡片组织标题和正文，展示简短说明、选项或一组相关链接。
---

# 卡片

卡片将标题及相关内容放在一块独立的背景上。适合简短说明、选项或少量链接。多张卡片可以放进[网格](../grid/)。

## 示例

:::example {label="卡片"}
```markdown
:::card
### 可移植的项目

将 Markdown 和 JSON 与代码放在一起，用 Git 审阅改动。
:::
```
:::

## 标记语法

```markdown
:::card
### 清晰的标题

与标题直接相关的简短内容。
:::
```

- 在卡片开头添加概括内容的标题。
- 在卡片内使用普通 Markdown，不能嵌套 Docara 块（`:::`）。

## 用法

### 外观

`variant=plain` 去除边框、背景和内边距，适合将卡片融入已有背景的全宽区块或网格。

:::example {label="卡片外观"}
```markdown
:::card
### 带样式

包含背景、边框和内边距。
:::

:::card {variant=plain}
### 无样式

只显示内容，不添加独立背景。
:::
```
:::

### 链接卡片

如果标题只含一个链接，整张卡片都可点击。标题默认使用正文颜色且没有下划线。指针移入时，边框突出显示，标题出现下划线。可在标题上方单独放一行图标。

:::example
```markdown
:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [无服务器搜索](/zh-hans/settings/search/)

索引随站点一同构建，搜索在读者的浏览器中运行。
:::
```
:::

## 无障碍

- 卡片是带标题的语义区域（`section`），屏幕阅读器用户可按章节导航。
- 根据卡片在页面中的位置选择标题级别。例如 `##` 章节内的卡片应使用 `###`。
- 链接卡片只有标题一个链接，屏幕阅读器会读出链接名称，而非整张卡片的正文。
- 长文不适合仅为装饰边框而放入卡片。直接排在正文中更便于阅读。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `variant` | `default`, `plain` | `default` | `default` 显示边框和背景，`plain` 不显示。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [网格](../grid/)将多张卡片排成一行
- [全宽区块](../surface/)为一组块添加背景
- [落地页区块](../landing-blocks/)提供优势卡片
