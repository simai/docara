---
description: 提供文件下载，并在下载前显示文件名、格式、大小和校验和。
---

# 文件下载

下载块提供明确的下载操作，并提前告知读者文件名、格式、大小和可选的校验和。

## 示例

:::example {label="文件下载"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB"}
[下载 Docara 标志](../../../assets/docara-mark.svg)
:::
```
:::

## 标记语法

```markdown
:::download {title="archive.zip" format="ZIP" file_size="4.8 MB"}
[下载压缩包](../../../files/archive.zip)
:::
```

- 块内必须有且仅有一个指向文件的 Markdown 链接。缺少链接时构建会停止。
- 链接文字是按钮标签，应写明操作和文件。
- 所有参数均可省略。省略时只显示下载按钮。

## 用法

### 文件信息

`title`、`format`、`file_size` 和 `checksum` 会显示在按钮旁边。只填写已核实的值。

:::example {label="包含校验和"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB" checksum="SHA-256: 061e…fa90"}
[下载并验证](../../../assets/docara-mark.svg)
:::
```
:::

### 操作

`action=download` 提示保存文件，`action=open` 在浏览器中打开文件，后者适合 PDF 和图片。

:::example {label="在浏览器中打开"}
```markdown
:::download {title="docara-mark.svg" format="SVG" action=open}
[打开 Docara 标志](../../../assets/docara-mark.svg)
:::
```
:::

## 无障碍

- 按钮是链接。按 Tab 移入焦点，按 Enter 激活。
- 屏幕阅读器使用链接文字作为名称。应使用“下载文档压缩包”这类具体描述，而非只写“下载”。
- 文件格式和大小以文字形式显示在按钮旁边，便于读者在点击前了解下载内容。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `title` | 字符串 | — | 显示给读者的文件名。旧参数名 `name` 仍可用，但会产生警告。 |
| `format` | 字符串 | — | 文件格式，例如 `PDF` 或 `ZIP`。 |
| `file_size` | 字符串 | — | 文件大小，例如 `2 MB`。旧参数名 `size` 仍可用，但会产生警告。 |
| `checksum` | 字符串 | — | 验证文件时使用的校验和。 |
| `action` | `download`, `open` | `download` | `download` 下载文件，`open` 在浏览器中打开。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [链接按钮](../../inline/button/)适合只需跳转、无需文件信息的场景
- [插图](../figure/)
- [链接与图片](/zh-hans/authoring/markdown/#链接与图片)
