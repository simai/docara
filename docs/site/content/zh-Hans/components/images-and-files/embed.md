---
description: 按读者的操作加载视频、地图或其他外部内容，并在不同屏幕上保持宽高比。
---

# 嵌入内容

嵌入块在固定宽高比的框架中显示视频、地图或其他受信任的内容。只有读者主动加载后，页面才会向外部站点发送请求。

## 示例

:::example {label="嵌入视频"}
```markdown
:::embed {provider=video label="外部演示"}
[打开嵌入内容](https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ)
:::
```
:::

## 标记语法

```markdown
:::embed {provider=map ratio=4/3 label="交互式地图"}
[打开地图](https://www.openstreetmap.org/export/embed.html)
:::
```

- 块内填写一个 Markdown 链接。链接目标是要嵌入的内容，链接文字是加载按钮的标签。
- 构建时会检查目标地址。不符合要求的地址会导致构建停止并报告 `MARKDOWN_EMBED_ORIGIN_FORBIDDEN`。

## 用法

### 提供方

`provider` 决定允许使用哪些地址：

| `provider` | 允许的地址 |
| --- | --- |
| `generic` | 仅限本站地址，使用从根目录开始的路径，例如 `/demo/widget/` |
| `video` | 仅允许以下站点的 `https` 地址：`youtube.com`、`www.youtube.com`、`youtube-nocookie.com`、`www.youtube-nocookie.com` 和 `player.vimeo.com` |
| `map` | 仅允许 `openstreetmap.org` 和 `www.openstreetmap.org` 的 `https` 地址 |
| `external` | 允许任意 `https` 地址，但必须使用 `consent=required` |

:::example {label="地图和外部小部件"}
```markdown
:::embed {provider=map ratio=4/3 label="交互式地图"}
[打开地图](https://www.openstreetmap.org/export/embed.html)
:::

:::embed {provider=external ratio=1/1 label="外部小部件"}
[打开外部小部件](https://example.com/)
:::
```
:::

### 宽高比

`ratio` 设置嵌入框架的宽高比。页面会预留空间，加载内容时不会发生跳动。

## 状态

### 征得同意前

使用 `consent=required` 时，页面先显示加载按钮。点击后才在原处加载框架。

### 立即加载

`consent=none` 在页面打开时立即加载内容，仅允许用于本站地址。视频、地图和外部小部件都必须等待用户操作。

## 无障碍

- 加载前显示一个使用链接文字的按钮，按 Tab 即可移入焦点。
- `label` 为屏幕阅读器提供框架名称。它在页面上不可见，但省略后框架将没有具体名称，因此请始终填写。
- 框架经过隔离，嵌入的站点无法访问文档页面。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `provider` | `generic`, `video`, `map`, `external` | `generic` | 嵌入内容类型：`generic` 为页面，`video` 为视频，`map` 为地图，`external` 为外部服务。 |
| `id` | 字符串 | — | 块的页面锚点，可用 `#id` 引用。可使用拉丁字母、数字、点、连字符和下划线。 |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | 嵌入窗口的宽高比。 |
| `label` | 字符串 | `Embedded content` | 屏幕阅读器使用的内容名称。旧参数名 `title` 仍可用，但会产生警告。 |
| `consent` | `required`, `none` | `required` | `required` 在读者同意后加载内容，`none` 立即加载。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [隔离的 HTML](../../code-and-data/html/)
- [插图](../figure/)
- [安全性](/zh-hans/reference/security-and-errors/)
