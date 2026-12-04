---
description: 使用鼠标或键盘在选项卡之间切换，查看并列的内容。
---

# 选项卡

用选项卡在同一位置展示不同系统的命令、几种安装方式或不同语言的代码。读者可以切换内容，无需离开页面。

## 示例

:::example {label="选项卡"}
````markdown
:::tabs {sync=install default="压缩包"}
### Composer

```bash
composer create-project simai/docara my-docs
```

### 压缩包

下载压缩包，并将其解压到空目录中。

### 结果

构建生成的站点会出现在输出目录中。
:::
````
:::

## 标记语法

```markdown
:::tabs
### 第一个选项卡

第一个选项卡的内容。

### 第二个选项卡

第二个选项卡的内容。
:::
```

- 每个选项卡以 `###` 标题开始，标题即为标签。标签应简短，最好只有一两个词。
- 至少需要两个选项卡，每个选项卡都必须有内容。可以使用普通 Markdown，包括文本、列表、链接和代码。

此块基于 SIMAI Framework 的 Smart 选项卡组件（`sf-tabs`，下划线样式）。各标题成为标签，对应标题下方的内容成为其面板。

## 默认打开的选项卡

默认打开第一个选项卡。要打开其他选项卡，请将 `default` 设为标签文字或名称（标签转为小写，空格和标点替换为连字符）：

```markdown
:::tabs {default=linux}
### macOS

brew install docara

### Linux

apt install docara
:::
```

如果找不到这个名称，构建会停止，报告 `MARKDOWN_TABS_DEFAULT_NOT_FOUND`，并列出当前块的选项卡名称。

## 同步选项卡

用 `sync` 为组命名。同名组同步切换，并在后续页面保留选择。例如在指南开头选择 Linux，后续页面也会显示 Linux。

```markdown
:::tabs {sync=os}
### macOS

brew install docara

### Linux

apt install docara
:::
```

- 名称仅可包含小写拉丁字母、数字和连字符，最多 32 个字符。
- 根据选项卡名称匹配，而非按排列位置匹配。不同组可以包含不同选项，其中同名的选项会一起切换。
- 选择保存在读者浏览器的 `localStorage` 中。如果没有已保存的选择，则打开标记中指定的选项。

## 用法

默认采用下划线样式（`variant=underline`）。`variant=pills` 使用 SIMAI Framework 的圆角切换控件，适合在首页或落地页上选择要显示的交互示例。

选项卡内可包含示例、代码、图片或警告框。此时用四个冒号 `::::tabs` 打开外层块，并用 `::::` 关闭，避免嵌套块的 `:::` 提前结束选项卡。隐藏面板中的示例会在打开时加载。

::::tabs {variant=pills}
### 按钮

:::example {label=按钮}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">保存</span></button>
```
:::

### 文字

:::example {label=文字}
```markdown
**完成。** 站点已构建并通过检查。
```
:::
::::

对应的源码：

~~~markdown
::::tabs {variant=pills}
### 按钮

:::example {label=按钮}
```html
<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1"><span class="sf-button-text-container">保存</span></button>
```
:::

### 文字

:::example {label=文字}
```markdown
**完成。** 站点已构建并通过检查。
```
:::
::::
~~~

## 状态

### 选中的选项卡

页面打开时会选择第一项或 `default` 指定的项。同步组优先采用读者已保存的选择。脚本加载前就会显示选中项的内容，因此应将重要内容放在第一项。

## 无障碍

- 选项卡组成 `tablist`。Tab 将焦点移到当前项，左右方向键切换选项，Home 和 End 跳到第一项或最后一项。
- 每个选项卡与对应面板关联，屏幕阅读器可以播报当前选中了哪一项。
- 禁用浏览器脚本后不显示选项卡控件。各面板依次排列，每段内容前显示它原本的标签。
- 同一流程的步骤不应分散到选项卡中，否则一次只能看到一步。请使用[步骤](../steps/)。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `sync` | 字符串 | — | 同步组名称。同一组同步切换，并在后续页面保留选择。 |
| `default` | 字符串 | — | 初始打开的选项卡。填写标签或名称（转为小写，将标点替换为连字符）。 |
| `variant` | `underline`, `pills` | `underline` | 选项卡外观：下划线或圆角切换控件。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [步骤](../steps/)适合顺序操作
- [代码](../../code-and-data/code/)介绍选项卡中的代码块
- [交互示例](../example/)并排显示结果和源码
