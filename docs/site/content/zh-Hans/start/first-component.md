---
description: 在约 20 分钟内使用 scaffold 创建项目组件，用 SIMAI Framework 类设置样式，并将组件添加到页面中。
tags: [教程, 项目组件, smart, scaffold]
profile: tutorial
---

# 教程：创建第一个项目组件

当现有内容块无法满足需求时，可以创建项目专用组件。本教程将带你制作一张含有标题和正文的公告卡片，用 SIMAI Framework 类为它设置样式，然后把它放到首页。整个过程约需 20 分钟。

教程分为六步：

1. 声明项目组件的命名空间。
2. 为组件骨架生成创建计划。
3. 应用计划。
4. 编写模板。
5. 将组件插入页面。
6. 构建网站并检查结果。

你需要一个按[快速入门](/zh-hans/start/quick-start/)创建的项目，例如运行 `php vendor/bin/docara init . --lang=en` 创建的项目。

## 1. 声明命名空间

所有项目组件都使用统一的名称前缀，以便与内置组件区分。在 `docara.json` 中添加 `smart` 字段：

```json {title="docara.json"}
{
  "smart": { "namespace": "project" }
}
```

保留文件中的其他字段。`ui` 和 `docara` 已由内置组件使用。

## 2. 生成创建计划

```bash
php vendor/bin/docara scaffold smart project.notice-card --dry-run
```

该命令不会写入文件。它会列出将要创建的文件，并在 `plan_id` 字段中返回计划编号：

```text
"plan_id": "3fe97af5…"
```

## 3. 应用计划

传入完整的计划编号：

```bash
php vendor/bin/docara scaffold --apply=<plan_id>
```

命令会创建三个文件：

```text
smart/project.notice-card/
  manifest.json          组件描述：参数、用途和无障碍信息
  view/default.json      默认视图
  template/default.php   输出 HTML 的模板
```

`manifest.json` 中已声明两个必填参数：`title` 和 `text`。检查创建的组件：

```bash
php vendor/bin/docara validate smart project.notice-card
```

输出中的所有检查都应标记为 `PASS`。

## 4. 编写模板

模板通过 `$props` 接收参数并输出 HTML。用以下内容替换 `smart/project.notice-card/template/default.php`：

```php {title="smart/project.notice-card/template/default.php"}
<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = htmlspecialchars((string) ($props['text'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo '<aside data-docara-smart="project.notice-card" class="flex flex-col gap-1/2 p-2 radius-surface border bg-surface-page m-bottom-1">'
    . '<strong>' . $title . '</strong>'
    . '<p class="m-0">' . $text . '</p>'
    . '</aside>';
```

- `htmlspecialchars` 对文本进行转义，防止通过参数注入标记。请保留这一调用。
- `flex`、`p-2`、`radius-surface`、`border` 和 `bg-surface-page` 是 SIMAI Framework 的工具类。Docara 会自动加载样式，并根据浅色或深色主题调整颜色。

## 5. 将组件插入页面

在 `content/en/index.md` 末尾添加：

```markdown
:::project.notice-card
{"title":"新版本","text":"服务已更新，搜索速度更快了。"}
:::
```

在两行 `:::` 之间用 JSON 编写参数。

## 6. 构建并检查

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

打开 `http://127.0.0.1:8000/`，滚动到首页底部。你会看到一个带边框的卡片，其中显示“新版本”标题和正文。按 `Ctrl+C` 停止预览。

接下来验证构建能否发现缺失的参数。从组件调用中移除 `"text"`，再构建一次。构建将停止并显示：

```text
[PORTABLE_SMART_PROPS_INVALID] Portable Smart [project.notice-card] has invalid [props.text.required]. Source [content/en/index.md:38:1].
```

该消息指出了参数名称及其在页面中的行号。将 `"text"` 加回去。

## 故障排查

| 消息 | 处理方法 |
| --- | --- |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | 组件名前缀与 `docara.json` 中的命名空间不一致。检查步骤 1，使用 `project.<名称>`。 |
| `SCAFFOLD_PLAN_ID_INVALID` | `--apply` 收到的编号不完整。请复制完整的 `plan_id`。 |
| `SCAFFOLD_TARGET_EXISTS` | 同名组件已经存在。请换一个名称。 |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | 页面上的组件名拼写有误，`smart/` 中找不到该组件。 |

其他错误码请参阅[开发工具错误](/zh-hans/reference/errors/developer/)和[样式与扩展错误](/zh-hans/reference/errors/extend/)。

## 后续步骤

- [Smart 组件](/zh-hans/development/smart-components/)介绍项目组件的视图、预设以及 `assets/` 中的样式和脚本。
- [开发者和 AI 智能体 SDK](/zh-hans/development/developer-sdk/)介绍从计划到验证的完整流程。
- 如果将组件声明为可嵌入，就可以把它放在[带样式的内容区域](/zh-hans/components/layout/surface/)中。
