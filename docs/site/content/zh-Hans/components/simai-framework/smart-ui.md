---
title: "SIMAI Framework 的 ui.* 组件"
description: "在 Markdown 中使用 SIMAI Framework 的 ui.* 智能组件，包括按钮、通知、徽标、标签、工具提示、头像、进度条、链接卡片和复制按钮，并通过锁文件声明站点支持的组件。"
tags: [smart, ui, framework, sf-button, sf-alert, sf-badge, sf-tag, sf-tooltip, sf-avatar, sf-progress-bar, sf-reference-link, sf-button-copy]
---

# SIMAI Framework 的 ui.* 组件

`ui.*` 智能组件是 SIMAI Framework 提供的现成界面元素，如按钮、通知和输入框。在 Markdown 中使用 `:::ui.name` 块，并以 JSON 传入参数。Docara 在构建时根据组件定义校验参数。浏览器中的组件与其他 SIMAI Framework 产品中的同类组件行为一致。

如何选择普通 Docara 组件或智能组件？

- 普通组件可以直接用 Markdown 编写，例如[通知](/zh-hans/components/blocks/alert/) `:::alert`，适合大多数页面。
- 智能组件使用 Framework 定义的参数，适用于需要实际 Framework 控件的页面，例如带加载状态的按钮或同时包含标题和说明的通知。

## 站点如何启用组件

站点可以调用的智能组件列在 `docara.json` 旁的 `simai-framework.lock.json` 文件的 `manifests` 中。该文件为每个组件锁定提供方、确切版本和组件定义的校验和，还规定静态站点上的使用限制：

```json
{
  "manifests": {
    "ui.button": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "235e049d…"
    },
    "ui.alert": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "056329bb…",
      "consumer_policy": {
        "blocked": [
          {"prop": "closable", "value": true, "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"},
          {"prop": "type", "value": "success", "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"}
        ]
      }
    }
  }
}
```

`docara init` 生成锁文件，升级 Docara 时会保留它。构建时，Docara 将锁定的校验和与随软件提供的组件定义进行比对。如果锁文件中没有所用组件，或组件定义与记录不符，构建会停止。本站和新项目默认启用 `ui.button`、`ui.alert`、`ui.badge`、`ui.tag`、`ui.tooltip`、`ui.avatar`、`ui.progress-bar`、`ui.reference-link` 和 `ui.button-copy`。各字段见 [Framework 锁文件](/zh-hans/reference/framework-lock/)。

## 按钮 ui.button

```markdown
:::ui.button
{"preset":"primary","text":"继续","aria-label":"继续设置"}
:::
```

结果：

:::ui.button
{"preset":"primary","text":"继续","aria-label":"继续设置"}
:::

`preset` 选择预设外观，可取 `primary`、`secondary`、`tonal_on_surface`、`outline`、`outline_on_surface`、`link`、`link_on_surface` 或 `on_surface`。其他参数如下。

| 参数 | 值 |
| --- | --- |
| `text` | 按钮文字，最多 120 个字符 |
| `aria-label` | 屏幕阅读器标签，最多 120 个字符 |
| `size` | `1/3`, `1/2`, `1`, `2` 或 `3` |
| `loading` | 设为 `true` 时显示加载状态 |
| `disabled` | 设为 `true` 时禁用按钮 |
| `native-type` | `button`, `submit` 或 `reset` |

:::ui.button
{"preset":"outline","text":"正在保存","loading":true,"disabled":true,"native-type":"button","aria-label":"正在保存"}
:::

`ui.button` 用于执行界面操作。要跳转到其他页面，请使用[链接按钮](/zh-hans/components/inline/button/) `:button[...]` 或 [CTA 区块](/zh-hans/components/layout/landing-blocks/#cta-操作按钮)。

## 提示框 ui.alert

```markdown
:::ui.alert
{"type":"info","variant":"default","title":"构建时检查参数","supporting-text":"未知参数或无效值会在发布前导致构建停止。","closable":false,"aria-label":"构建时检查参数"}
:::
```

结果：

:::ui.alert
{"type":"info","variant":"default","title":"构建时检查参数","supporting-text":"未知参数或无效值会在发布前导致构建停止。","closable":false,"aria-label":"构建时检查参数"}
:::

| 参数 | 值 |
| --- | --- |
| `type` | `clear`, `info`, `warning` 或 `danger` |
| `variant` | `default`, `flat` 或 `outlined` |
| `title` | 标题，最多 160 个字符 |
| `supporting-text` | 说明文字，最多 500 个字符 |
| `closable` | 仅支持 `false`，静态站点上的通知始终可见 |
| `aria-label` | 屏幕阅读器标签 |

:::ui.alert
{"type":"warning","variant":"outlined","title":"检查目录地址","supporting-text":"请将外部地址固定到具体提交，而不是分支。","closable":false,"aria-label":"检查目录地址"}
:::

本站锁文件禁止 `type=success` 和 `closable=true`，因为静态运行环境无法支持它们。使用这些值将导致构建停止，并报告 `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME`。Docara 自动设置 `id`。

## 徽标 ui.badge

徽标用简短的文字或数字表示状态、类型或数量。

```markdown
:::ui.badge
{"text":"已支付","status":"success"}
:::
```

结果：

:::ui.badge
{"text":"已支付","status":"success"}
:::

| 参数 | 值 |
| --- | --- |
| `text` | 标签文字，最多 80 个字符 |
| `status` | 徽标表示的状态，可取 `info`、`success`、`warning` 或 `error` |
| `appearance` | `tonal`（默认）、`outline` 或 `main`。`main` 仅适用于 `error` 状态的计数徽标 |
| `scheme` | `neutral`, `primary`, `secondary`, `tertiary` 或 `on-surface` |
| `size` | `1/3` (默认), `1/2` 或 `1` |
| `line` | 行高，可取 `1/2`、`1`、`2` 或 `text`，可用于保持表格或正文的行高 |
| `activity` | 任务进度，可取 `running`、`waiting`、`done`、`stopped`、`failed`、`paused` 或 `queued`。徽标自动显示对应图标以及当前页面语言的状态文字 |
| `icon`, `icon-position` | 图标名称及位置，位置可取 `start` 或 `end` |
| `icon-only` | 设为 `true` 时仅显示图标，屏幕阅读器仍可读取文字 |
| `tight` | 设为 `true` 时缩小内边距，适用于空间有限的位置 |
| `aria-label` | 屏幕阅读器标签，最多 120 个字符 |

:::ui.badge
{"text":"PHP 8.4","appearance":"outline","scheme":"on-surface","size":"1/2"}
:::

:::ui.badge
{"activity":"running"}
:::

在一行正文中插入徽标时，使用 Docara 的[行内徽标](/zh-hans/components/inline/badge/) `:badge[...]` 更方便。

## 标签 ui.tag

标签用简短的词语标记内容。`checkbox` 外观用作筛选开关，点击即可选中或取消选中。

```markdown
:::ui.tag
{"text":"组件","kind":"checkbox","count":"12"}
:::
```

结果：

:::ui.tag
{"text":"组件","kind":"checkbox","count":"12"}
:::

| 参数 | 值 |
| --- | --- |
| `text` | 标签文字，最多 80 个字符 |
| `kind` | `default`（默认）为普通标签，`checkbox` 为可切换标签 |
| `status` | `info`, `success`, `warning` 或 `error` |
| `appearance` | `default`, `outline` 或 `ghost` |
| `size` | `1/3`, `1/2` (默认), `1`, `2` 或 `3` |
| `height` | `low`, `default`, `high` 或 `highest` |
| `inline` | 设为 `true` 时，标签与其他元素显示在同一行 |
| `count` | 标签文字后的计数，如 `12` 或 `99+` |
| `disabled` | 设为 `true` 时禁用标签 |
| `aria-label` | 屏幕阅读器标签 |

:::ui.tag
{"text":"PHP 8.4","appearance":"outline"}
:::

本页使用的静态环境没有处理删除或打开菜单操作的代码，因此 Docara 不接受带删除按钮或可打开菜单的标签。

## 工具提示 ui.tooltip

Framework 的提示气泡可以包含简短文字、第二行说明和快捷键。此处单独展示气泡；通常它会出现在关联的元素旁边。

```markdown
:::ui.tooltip
{"text":"复制地址","shortcut":"mod+c","arrow":"top-center"}
:::
```

结果：

:::ui.tooltip
{"text":"复制地址","shortcut":"mod+c","arrow":"top-center"}
:::

| 参数 | 值 |
| --- | --- |
| `text` | 主要文字，最多 160 个字符 |
| `supporting-text` | 第二行说明，最多 300 个字符 |
| `shortcut` | 快捷键，如 `mod+c` 或 `shift+/` |
| `appearance` | `dark` (默认) 或 `light` |
| `arrow` | 箭头位置：`none`（默认）、`top-center`、`bottom-center`、`inline-start`、`inline-end`、`bottom-inline-start` 或 `bottom-inline-end` |

SIMAI Framework 的工具提示采用统一尺寸。传入 `size` 参数会导致构建停止，并报告 `FRAMEWORK_PROP_UNKNOWN`。

:::ui.tooltip
{"text":"草稿","supporting-text":"只有你可以看到此页面。","appearance":"light","arrow":"inline-start"}
:::

## 头像 ui.avatar

头像代表个人或组织，可以显示姓名首字母、图标以及角标。

```markdown
:::ui.avatar
{"heading":"李明","hue":"auto","status":"online"}
:::
```

结果：

:::ui.avatar
{"heading":"李明","hue":"auto","status":"online"}
:::

| 参数 | 值 |
| --- | --- |
| `heading` | 姓名，用于生成首字母及供屏幕阅读器读取的说明 |
| `text` | 自定义头像文字，取代自动生成的首字母，最多 8 个字符 |
| `icon` | 替代首字母的图标，例如机器人或服务图标 |
| `size` | `1/4`, `1/3`, `1/2`, `1` (默认), `2` 或 `3` |
| `shape` | `circle`（默认）适用于个人，`square` 适用于组织、项目或群组 |
| `hue` | 头像文字的颜色，`auto` 按名称决定，也可指定 `red`、`teal`、`indigo` 等颜色 |
| `status` | 角标状态，可取 `online`、`away`、`offline`、`company`、`verified` 或 `none` |
| `badge-count`, `badge-dot` | 头像上的计数或圆点 |
| `line` | 头像与文字并排时的行高，可取 `1/2`、`1` 或 `2` |
| `aria-label` | 屏幕阅读器标签 |

:::ui.avatar
{"heading":"文档团队","shape":"square","hue":"indigo","status":"verified"}
:::

## 进度条 ui.progress-bar

进度条显示任务完成的比例，也可以表示已知容量的使用率，例如已用磁盘空间。

```markdown
:::ui.progress-bar
{"value":40,"label":"加载","text-position":"top"}
:::
```

结果：

:::ui.progress-bar
{"value":40,"label":"加载","text-position":"top"}
:::

| 参数 | 值 |
| --- | --- |
| `value` | 完成百分比，取值为 0 到 100 |
| `label` | 描述正在执行的任务的标签 |
| `value-text` | 供屏幕阅读器读取的自定义进度说明，例如“已处理 8 个文件中的 3 个” |
| `text-position` | 百分比的位置：`none`（默认）隐藏，`top` 显示在上方，`inline-end` 显示在行末 |
| `status` | 留空使用主题主色，也可选 `neutral`、`info`、`success`、`warning` 或 `error` |
| `warning-at`, `error-at` | 警告和错误阈值，以百分比表示。达到阈值时进度条自动切换到相应状态 |
| `indeterminate` | 任务进行中但总量未知，在进度条上显示移动的色块 |
| `paused` | 任务已暂停 |
| `meter` | 表示容量使用率，例如配额或磁盘占用 |
| `inline` | 在行末展示短进度条，例如在表格单元格内使用。与 `meter` 搭配 |
| `size` | `1/3`, `1/2`, `1` (默认), `2` 或 `3` |
| `aria-label` | 屏幕阅读器标签 |

:::ui.progress-bar
{"value":83,"label":"磁盘","meter":true,"warning-at":80,"error-at":95,"text-position":"top"}
:::

:::ui.progress-bar
{"label":"准备","indeterminate":true}
:::

## 链接卡片 ui.reference-link

链接卡片通过标题、简短标注和类型图标指向另一个页面，适合需要突出显示链接的位置。

```markdown
:::ui.reference-link
{"label":"组件模型","href":"/zh-hans/start/component-model/","text":"入门"}
:::
```

结果：

:::ui.reference-link
{"label":"组件模型","href":"/zh-hans/start/component-model/","text":"入门"}
:::

| 参数 | 值 |
| --- | --- |
| `label` | 链接标题 |
| `href` | 指向站内地址（`/…`、`./…`、`#…`）或外部地址（`https://…`） |
| `text` | 标题旁的简短标注，如章节、来源或编号 |
| `appearance` | `card`（默认）显示独立卡片，`inline` 嵌入正文，`plain` 将链接单独显示一行 |
| `icon` | 标题前的图标。未指定时，卡片显示箭头 |
| `target` | `_self`（默认）在当前标签页打开，`_blank` 在新标签页打开 |
| `state` | 目标不可用时的状态：`missing` 表示已删除，`forbidden` 表示没有访问权限。此时无法打开链接 |
| `disabled` | 禁用链接 |
| `size`, `line` | 表单字段的尺寸或行高，可取 `1/2`、`1` 或 `2`，例如用于表格单元格 |
| `aria-label` | 屏幕阅读器标签 |

:::ui.reference-link
{"label":"旧页面","state":"missing"}
:::

## 复制按钮 ui.button-copy

复制按钮可复制指定的值或页面元素的文字。复制成功时会短暂显示对勾，并向屏幕阅读器播报结果。

```markdown
:::ui.button-copy
{"value":"composer require simai/docara","label":"复制命令"}
:::
```

结果：

:::ui.button-copy
{"value":"composer require simai/docara","label":"复制命令"}
:::

| 参数 | 值 |
| --- | --- |
| `value` | 要复制的文字 |
| `target` | 提供页面元素的 `#id`，复制其文字或表单值。与 `value` 二选一 |
| `text` | 可见的按钮文字，省略时仅显示图标 |
| `label` | 向屏幕阅读器说明复制的内容，例如“复制命令”，默认是“复制” |
| `size` | `1/3`, `1/2`, `1` (默认), `2` 或 `3` |
| `appearance` | `ghost`（默认）、`outline`、`tonal` 或 `plain`。`plain` 仅显示图标，无背景 |
| `icon`, `success-icon` | 点击前的图标（`content_copy`）与复制成功后的图标（`check`） |
| `success-text`, `error-text` | 自定义成功和失败提示 |
| `duration` | 结果的显示时长，以毫秒为单位，默认 2000 |

:::ui.button-copy
{"value":"https://docara.io/","text":"复制链接","icon":"link","appearance":"tonal"}
:::

## 其他组件

- Docara 还提供 `ui.input`、`ui.checkbox`、`ui.dropdown` 和 `ui.list-item`（仅支持在 `ui.dropdown` 内使用纯文本项）。站点自定义组件可以使用它们，例如[扩展示例](/zh-hans/examples/extensions/)中的安装命令生成器。锁文件启用相应组件后，才能直接在 Markdown 中调用。
- Docara 的[选项卡](/zh-hans/components/blocks/tabs/)使用 Framework 的 `sf-tabs`，不支持直接调用 `ui.tabs`。当前也不支持 `ui.dataview`，可改用 Docara 的[表格](/zh-hans/authoring/markdown/#表格)。

使用 `php vendor/bin/docara atlas --json` 查看本站可用的组件，使用 `php vendor/bin/docara inspect smart ui.button --json` 查看特定组件的详细信息。关于内部实现和如何编写自定义组件，请参阅 [Docara 智能组件](/zh-hans/development/smart-components/)。

## 错误

无效调用将导致构建停止。以下是常见错误。

| 代码 | 原因 |
| --- | --- |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | 参数不是有效的 JSON |
| `FRAMEWORK_PROP_UNKNOWN` | 组件没有此参数 |
| `FRAMEWORK_PROP_ENUM_INVALID` | 取值不在允许的范围内 |
| `FRAMEWORK_PROP_MANAGED` | 参数由 Docara 自动设置，例如 `id` |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | 锁文件禁止在静态站点使用该值 |

各错误代码的原因和修复方法见[页面错误参考](/zh-hans/reference/errors/content/#组件及其参数)。
