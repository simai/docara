---
description: 代码块支持语言与文件名、语法高亮、行号与行高亮、更改标记、焦点、终端、复制和自动换行。
---

# 代码

Docara 将三反引号围起的内容呈现为代码块。可以放入 HTML、PHP、JSON、终端命令、配置或纯文本。代码不会执行；空格和换行会保留，并提供语法高亮和复制功能。

## 示例

:::example {label="代码块"}
````markdown
```php {title="config/app.php"}
return [
    'name' => 'Docara',
];
```
````
:::

## 标记语法

~~~markdown
```php {title="install.php" highlight=2 numbers}
<?php
echo '完成';
```
~~~

- 在起始反引号后紧接语言名，它决定语法高亮，也显示在块标题中。省略时使用通用标题 `Code`。
- 参数写在语言名后的花括号内，顺序不限。只有名称的参数（例如 `numbers`）表示启用对应选项。
- 行号从块的第一行开始按 1 计数。行号越界或范围倒置时会停止构建并报告 `MARKDOWN_CODE_RANGE_INVALID`。

语法借鉴了常见工具。与 MkDocs Material 类似，参数写在语言名之后，但需要放在花括号内。与 VitePress 一样，可使用 `[!code ++]` 注释标记更改，也可用 `` ```js{1,4-6} `` 的简写高亮行。

此块使用 SIMAI Framework 的代码高亮组件（`sf-highlight`）。

## 用法

### 行高亮与编号

`highlight` 突出显示指定行，`numbers` 显示行号。可以从任意行号开始，例如使用 `numbers=42` 与原文件行号一致。

:::example {label="为高亮行显示行号"}
````markdown
```php {highlight="2-3" numbers}
$site = new Site('docs');
$site->theme('light');
$site->build();
echo '完成';
```
````
:::

### 标记代码更改

在行尾用代码语言本身的注释语法添加标记，例如 `// [!code ++]`、`# [!code --]` 或 `<!-- [!code ++] -->`。Docara 不会在展示的代码中显示标记本身。

| 标记 | 含义 |
| --- | --- |
| `[!code ++]` | 新增行 |
| `[!code --]` | 删除行 |
| `[!code focus]` | 聚焦行 |
| `[!code highlight]` | 高亮行 |

:::example {label="新增行与删除行"}
````markdown
```js
const site = createSite();
site.build(); // [!code --]
await site.build(); // [!code ++]
```
````
:::

要按字面显示标记，可使用两个感叹号，例如 `[!!code ++]` 会显示为 `[!code ++]`。`markdown` 代码块不处理这些标记，以便按原样展示 Markdown 示例。

### 聚焦

`focus` 突出显示指定行，其他行会淡化。将指针移入代码块或使用键盘将焦点移入，即可重新显示所有行。

:::example {label="聚焦一行"}
````markdown
```js {focus=2}
const site = createSite();
site.theme('dark');
site.build();
```
````
:::

### 终端

`layout=terminal` 将代码块显示为终端窗口。以 `$ ` 开头的行视为命令，提示符 `$` 单独显示，不会复制。其他行视为输出。

:::example {label="终端命令与输出"}
````markdown
```bash {layout=terminal}
$ composer require simai/docara
Using version ^3.9 for simai/docara
$ php vendor/bin/docara build
Built 12 page(s) into build_local.
```
````
:::

## 状态

### 长行自动换行

默认情况下长行可以在块内横向滚动，不会撑宽页面。启用长行换行按钮后，长行会在视觉上折行，但不会改变源码、缩进或复制结果。选择会保存在浏览器中，并应用于页面上的全部代码块。

可在站点、章节或页面级别使用 `code.wrap` 关闭换行按钮：

```json
{
  "code": {
    "wrap": false
  }
}
```

### 复制

复制按钮只复制可直接使用的代码：

- 不含行号、加减号及 `[!code …]` 标记；
- 不含已删除的行，因此复制的是更改后的代码；
- 对终端块只复制命令，不含 `$` 提示符或命令输出。

## 无障碍

- 可使用 Tab 将焦点移至复制和换行按钮。键盘操作时会显示焦点框。
- 新增行显示加号和绿色背景，删除行显示减号和红色背景，无需依靠颜色即可识别。屏幕阅读器会在行首播报“新增”或“删除”，可在 `lang.json` 中通过 `code.added` 和 `code.removed` 调整。
- 示例中不可包含密码、令牌或其他密钥。需要读者执行代码时，应另外说明运行环境和预期结果。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `title` | 字符串 | — | 代码上方的标题，例如文件名。省略时显示语言名。 |
| `highlight` | 字符串 | — | 高亮行号或范围，以逗号分隔，例如 `1,4-6`。 |
| `numbers` | 字符串 | `false` | 是否显示行号，可填 `true` 或首行编号。 |
| `focus` | 字符串 | — | 聚焦指定行，其他行淡化。语法与 `highlight` 相同。 |
| `layout` | `default`, `terminal` | `default` | `terminal` 显示终端窗口，命令前带 `$` 提示符。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [引用文件代码](../code-from-file/)可用相同参数展示项目文件片段
- [Markdown 中的代码](/zh-hans/authoring/markdown/#代码)
- [交互示例](../../blocks/example/)
