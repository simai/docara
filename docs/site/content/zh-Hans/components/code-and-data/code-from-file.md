---
description: 按行号、命名区域或标记行引用项目文件中的代码，使页面上的片段与源码同步。
---

# 引用文件代码

此块无需将代码复制到 Markdown 即可引用项目文件片段。构建时读取文件，因而页面展示的是发布时的源码。

## 示例

:::example {label="引用文件代码"}
```markdown
:::code {src="../../../../snippets/install.php" lines="1-8"}
:::
```
:::

## 标记语法

```markdown
:::code {src="../../../../snippets/install.php" lines="1-8"}
:::
```

- 块内留空。代码来自 `src` 指定的文件，路径相对于当前页面的目录，且不得超出项目根目录。
- 默认根据文件名推断语言和标题，也可用 `lang` 和 `title` 显式指定。
- 用 `lines`、`region` 或成对的 `start_after` 与 `end_before` 选择片段。混用多种方式会导致构建停止，并报告 `MARKDOWN_CODE_OPTIONS_CONFLICT`。
- `highlight`、`numbers`、`focus` 和 `layout` 的用法与[普通代码块](../code/)相同。

## 用法

### 按行号选取

`lines` 可以是单行编号（如 `4`）或范围（如 `4-12`），从 1 开始计数。如果结束行超出文件长度，则只显示到文件末尾。

### 按区域选取

用源文件支持的注释标记区域，例如 `// #region build` 和 `// #endregion build`，也支持 `# region build` 和 `<!-- #region build -->` 等形式。标记行不会出现在文档中。

:::example {label="显示 build 区域和原文件行号"}
```markdown
:::code {src="../../../../snippets/site-builder.php" region=build dedent=true numbers highlight=3}
:::
```
:::

启用 `numbers` 后显示原文件行号，方便定位片段。`highlight` 的行号始终从选中片段的开头计算。`dedent=true` 会移除各行共有的前导缩进。

### 按标记行选取

如果文件没有命名区域，可以用相邻行的文字指定边界。包含 `start_after` 或 `end_before` 指定文本的标记行不会包含在片段内。

:::example {label="两个标记行之间的代码"}
```markdown
:::code {src="../../../../snippets/site-builder.php" start_after="#region read" end_before="#endregion read"}
:::
```
:::

## 状态

### 构建时检查

出现以下情况时，构建会停止：

- 路径是绝对路径或位于项目根目录之外；
- 文件不存在，或实际是目录或符号链接；
- 文件超过 1 MiB，或不是 UTF-8 编码；
- `lines` 范围无效，例如结束行早于开始行，或开始行超出文件末尾；
- 文件中没有找到 `region` 指定的区域，或 `start_after`、`end_before` 指定的文本。

错误代码和解决方法见错误参考中的[引用文件代码](/zh-hans/reference/errors/content/#从文件加载代码)。

## 无障碍

- 和普通代码块一样，该块提供复制、自动换行和更改标记。
- 默认标题是文件名。如果引用的只是文件的一部分，可以提供更具体的标题，例如 `title="install.php 安装逻辑"`。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `src` (必填) | 字符串 | — | 源文件的项目内路径。 |
| `lang` | 字符串 | `text` | 语法高亮使用的语言。 |
| `lines` | 字符串 | — | 文件中的行号范围，例如 `10-24`。 |
| `title` | 字符串 | — | 代码上方的标题，默认显示文件名。 |
| `highlight` | 字符串 | — | 要突出显示的行号或范围，以逗号分隔。 |
| `numbers` | 字符串 | `false` | 是否显示行号，可填 `true` 或第一行的行号。 |
| `focus` | 字符串 | — | 要聚焦的行，其他行将淡化显示。 |
| `layout` | `default`, `terminal` | `default` | `terminal` 将代码块显示为终端窗口。 |
| `region` | 字符串 | — | 在源文件中用 `#region` 和 `#endregion` 注释标记的区域名。 |
| `start_after` | 字符串 | — | 从包含指定文本的标记行之后开始提取。 |
| `end_before` | 字符串 | — | 在包含指定文本的标记行之前结束提取。 |
| `dedent` | `true`, `false` | `false` | 移除片段所有行共有的缩进。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [代码](../code/)
- [交互示例](../../blocks/example/)介绍如何引用项目中的共享示例
- [项目文件](/zh-hans/start/project-files/)
