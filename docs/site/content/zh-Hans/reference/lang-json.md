---
description: "content/<locale>/lang.json 中的界面文字，包括搜索、目录、复制、导航和无障碍标签。列出各键及其默认文字。"
tags: [lang-json, 界面文本, 翻译, 界面, i18n]
---

# lang.json 界面文字

各语言区域将重复使用的界面文字集中保存在 `content/<locale>/lang.json`。其中包括搜索、目录、复制按钮、页面导航和屏幕阅读器标签。正文和组件说明应保存在 Markdown 中。

## 创建 `lang.json`

以 `content/zh-Hans/lang.json` 为例：

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "搜索文档"
  },
  "code": {
    "copy": "复制",
    "copied": "已复制"
  }
}
```

根级分组必须来自 `resources/schemas/lang.schema.json` 定义的共用界面词汇：`accessibility`、`atlas`、`blocks`、`code`、`common`、`copy`、`effects`、`error`、`examples`、`language`、`navigation`、`reader`、`redirect`、`reference`、`search`、`shell`、`toc` 和 `transitions`。`examples` 只存放示例界面的标签，例如响应式预览按钮。`blocks` 和 `atlas` 存放 Docara 在构建时输出的内容块和 Design Atlas 列表的标签，`reference` 用于[组件参考](/zh-hans/components/code-and-data/component-reference/)。不能使用 `pages`、`components` 和 `catalog` 分组；页面正文和组件说明属于 Markdown。

## 声明语言区域

在 `docara.json` 中指定内容目录、地址前缀、书写方向和显式回退语言（`fallbacks`）：

```json
{
  "label": "简体中文",
  "direction": "ltr",
  "content_root": "content/zh-Hans",
  "public_prefix": "zh-hans",
  "fallbacks": ["en"]
}
```

上面的对象是 `locales.zh-Hans` 条目的内容。若简体中文 `lang.json` 中缺少某条共用界面文字，Docara 可以从明确指定的 `content/en/lang.json` 中读取。Markdown 页面不会通过这种机制替换。

## 检查网站

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

构建会验证 `lang.json` 模式、BCP 47 标签、语言回退链，以及实际使用的界面文字是否存在。常见错误包括：

- `LOCALE_FALLBACK_NOT_CONFIGURED` — 回退语言未在 `locales` 中声明；
- `LOCALE_FALLBACK_CYCLE` — 语言回退链成环；
- `MESSAGE_NOT_FOUND` — 当前语言和回退语言中均缺少该条共用文字。

Docara 没有独立的语言包、`language_pack` 字段或 `languages/` 目录。

## 界面文字清单

下表列出 Docara 识别的界面文本键。在 `lang.json` 中，请将点分隔的键写成嵌套对象。例如，`search.placeholder` 写为 `{"search": {"placeholder": "..."}}`。Docara 会替换 `{count}` 等占位符，请在翻译时原样保留。

`php scripts/capture-lang-reference.php` 根据 Docara 代码生成俄语版参考表。下表保留英文原文，并列出翻译时需要保留的占位符。

<!-- docara:lang-reference:start -->

### 必填文字

每种语言的 `lang.json` 或其 `fallbacks` 中指定的回退语言都必须提供这些文字，否则构建会以 `MESSAGE_NOT_FOUND` 中止。它们没有内置回退文本。`docara init` 会从启动模板写入英语或俄语文字。

| 键和使用位置 | 英文文本 | 占位符 |
| --- | --- | --- |
| `shell.skip_to_content` — 页面顶部供键盘用户跳至正文的链接 | Skip to content | — |
| `navigation.open` — 手机上打开菜单的按钮 | Open navigation | — |
| `navigation.mobile_title` — 手机菜单的标题 | Navigation | — |
| `navigation.primary` — 屏幕阅读器播报的顶部菜单名称 | Primary | — |
| `navigation.sections` — 左侧分区菜单的名称 | Documentation | — |
| `navigation.title` — 分区列表标题 | Sections | — |
| `navigation.close` — 手机上关闭菜单的按钮 | Close navigation | — |
| `navigation.breadcrumbs` — 屏幕阅读器播报的面包屑导航名称 | Breadcrumbs | — |
| `navigation.breadcrumbs_expand` — 显示隐藏导航层级的按钮 | Show hidden breadcrumb levels | — |
| `navigation.outline` — 页内目录标题 | Contents | — |
| `navigation.outline_close` — 手机上关闭页内目录的按钮 | Close page outline | — |
| `navigation.previous_next` — 上一篇和下一篇链接所在区域的名称 | Page navigation | — |
| `navigation.previous` — 指向上一篇的链接 | Previous | — |
| `navigation.next` — 指向下一篇的链接 | Next | — |
| `navigation.expand` — 展开菜单分区的按钮标签前缀 | «Expand: » | — |
| `navigation.collapse` — 折叠菜单分区的按钮标签前缀 | «Collapse: » | — |
| `navigation.contains_current` — 追加到包含当前页面的分区名称后的说明 | , contains the current page | — |
| `language.label` — 语言切换器的标签 | Language | — |
| `search.open` — 打开搜索的按钮 | Open documentation search | — |
| `search.label` — 搜索按钮的标签 | Search | — |
| `search.title` — 搜索窗口标题 | Search documentation | — |
| `search.close` — 关闭搜索窗口的按钮 | Close search | — |
| `search.query` — 搜索输入框标签 | Query | — |
| `search.placeholder` — 搜索输入框为空时显示的提示 | For example, inheritance | — |
| `search.idle` — 输入关键词前的提示 | Enter at least 2 characters | — |
| `search.loading` — 加载搜索索引期间的提示 | Loading search… | — |
| `search.found` — 搜索结果数量；`{count}` 表示数量 | Found: {count} | `{count}` |
| `search.empty` — 没有搜索结果时的提示 | No results found | — |
| `search.error` — 搜索加载失败时的提示 | Search is temporarily unavailable. Reload the page and try again. | — |
| `search.navigate` — 在结果间移动的快捷键提示 | navigate | — |
| `search.open_result` — 打开选中结果的快捷键提示 | open | — |
| `search.dismiss` — 关闭搜索的快捷键提示 | close | — |
| `reader.open` — 打开阅读偏好设置面板的按钮 | Open reading settings | — |
| `reader.close` — 关闭设置面板的按钮 | Close reading settings | — |
| `reader.theme_title` — 主题设置名称 | Theme | — |
| `reader.theme_description` — 主题设置说明 | Choose a light or dark appearance. | — |
| `reader.theme_system` — 跟随系统主题的选项 | Use system setting | — |
| `reader.theme_light` — 浅色主题选项 | Light | — |
| `reader.theme_dark` — 深色主题选项 | Dark | — |
| `reader.saved` — 设置保存成功的提示；`{setting}` 为设置名，`{value}` 为设置值 | Saved: {setting} — {value}. | `{setting}`、`{value}` |
| `reader.applied_not_saved` — 浏览器未允许保存设置时的提示 | The setting was applied. The browser did not allow the choice to be saved. | — |
| `reader.restored` — 重置设置后的提示 | The site settings have been restored. | — |
| `redirect.title` — 重定向页面的标题 | Page moved | — |
| `redirect.message` — 重定向页面的正文 | The page address has changed. | — |
| `redirect.link` — 重定向页面上指向新地址的链接 | Open the current page | — |

### 可选文字

如果 `lang.json` 中没有对应的文字，Docara 会使用内置文本：俄语区域使用俄文，其他语言区域使用英文。

| 键和使用位置 | 英文文本 | 占位符 |
| --- | --- | --- |
| `code.copy` — 复制代码按钮 | Copy | — |
| `code.copied` — 复制成功的提示 | Copied | — |
| `code.wrap` — 启用长代码行自动换行的按钮 | Wrap source lines | — |
| `code.unwrap` — 关闭长代码行自动换行的按钮 | Keep original source lines | — |
| `code.added` — 屏幕阅读器在新增代码行之前播报的文字 | added | — |
| `code.removed` — 屏幕阅读器在删除代码行之前播报的文字 | removed | — |
| `navigation.repository` — 页眉中的代码仓库图标标签 | Source repository | — |
| `effects.pause` — 暂停背景效果的按钮 | Pause background animation | — |
| `effects.play` — 恢复背景效果的按钮 | Play background animation | — |
| `effects.skip` — 跳过背景效果的按钮 | Skip the scene | — |
| `examples.example` — 示例标签 | Example | — |
| `examples.viewer` — 打开响应式预览的按钮 | Check responsive preview | — |
| `examples.viewer_exit` — 退出响应式预览的按钮 | Exit responsive preview | — |
| `examples.viewer_dialog` — 响应式预览对话框的名称 | Responsive example preview | — |
| `examples.desktop_scroll` — 桌面预览可横向滚动时的提示 | 1280 · 100 % · scroll | — |
| `examples.desktop_scroll_label` — 桌面预览横向滚动区域的无障碍名称 | Example 1280 px wide, scrolls sideways | — |
| `examples.viewport_group` — 预览窗口尺寸选择区域的名称 | Preview width | — |
| `examples.viewport_desktop` — 桌面预览选项 | Desktop | — |
| `examples.viewport_tablet` — 平板电脑预览选项 | Tablet | — |
| `examples.viewport_mobile` — 手机预览选项 | Mobile | — |
| `examples.log_title` — 示例日志标题 | Example log | — |
| `examples.log_events` — 事件日志选项卡 | Events | — |
| `examples.log_console` — 控制台日志选项卡 | Console | — |
| `examples.log_clear` — 清空日志的按钮 | Clear the log | — |
| `examples.log_collapse` — 折叠日志的按钮 | Collapse the log | — |
| `examples.log_expand` — 展开日志的按钮 | Expand the log | — |
| `examples.log_events_empty` — 事件日志为空时的提示 | The example's events appear here | — |
| `examples.log_console_empty` — 控制台日志为空时的提示 | The console is empty | — |
| `reader.font_size_title` — 字号设置名称 | Font size | — |
| `reader.font_size_description` — 字号设置说明 | Changes the size of the whole documentation interface. | — |
| `reader.font_size_small` — 小字号选项 | Small | — |
| `reader.font_size_normal` — 标准字号选项 | Normal | — |
| `reader.font_size_large` — 大字号选项 | Large | — |
| `reader.content_width_title` — 内容宽度设置名称 | Page width | — |
| `reader.content_width_description` — 内容宽度设置说明 | Wide uses the full window and does not limit line length. | — |
| `reader.content_width_normal` — 标准内容宽度选项 | Normal | — |
| `reader.content_width_wide` — 宽内容选项 | Wide | — |
| `reader.density_title` — 显示密度设置名称 | Density | — |
| `reader.density_description` — 显示密度设置说明 | Compact makes every element one size smaller, so more fits on the screen. | — |
| `reader.density_normal` — 标准密度选项 | Normal | — |
| `reader.density_compact` — 紧凑密度选项 | Compact | — |
| `reader.color_title` — 颜色设置名称 | Colour | — |
| `reader.color_description` — 颜色设置说明 | The main colour of the site design. | — |
| `reader.color_site` — 使用站点颜色的选项 | Site colour | — |
| `reader.outline_hide` — 隐藏页内目录的按钮 | Hide page contents | — |
| `reader.outline_show` — 显示页内目录的按钮 | Show page contents | — |
| `reader.focus_mode` — 进入专注阅读模式的按钮 | Reading mode | — |
| `reader.focus_mode_exit` — 退出专注阅读模式的按钮 | Exit reading mode (Esc) | — |
| `reader.reset_all` — 重置所有阅读设置的按钮 | Reset settings | — |
| `reader.panel_title` — 设置面板标题 | Settings | — |
| `navigation.backlinks_heading` — 反向链接块 `:::backlinks` 的标题 | Referenced by | — |
| `navigation.backlinks_empty` — 反向链接块没有链接时显示的文字 | No backlinks yet. | — |

### 构建时输出的文字

在 `lang.json` 中可以通过 `error`、`language`、`blocks`、`atlas` 和 `examples` 等分组设置相应文本。缺省时，Docara 对俄语站点输出内置俄文，对其他站点输出内置英文。

| 键和使用位置 | 英文文本 | 占位符 |
| --- | --- | --- |
| `error.not_found.title` — 404 错误页标题 | Page not found | — |
| `error.not_found.message` — 404 错误页正文 | There is no page at this address. It may have moved, or the address has a typo. | — |
| `error.not_found.home` — 404 错误页上指向首页的链接 | Go to the home page | — |
| `error.not_found.search` — 404 错误页上的搜索按钮 | Search the documentation | — |
| `language.fallback_notice` — 页面尚未翻译时的提示；`{source}` 是指向原文的链接 | This page is being translated; the original is shown ({source}). | `{source}` |
| `examples.preview_title` — 示例结果框的标签 | Example result | — |
| `blocks.diagram` — 图表未指定 `title` 时的标签 | Diagram | — |
| `blocks.math` — 公式未指定 `label` 时供屏幕阅读器使用的名称 | Mathematical formula | — |
| `blocks.html` — HTML 示例框的名称 | HTML example | — |
| `atlas.empty` — Design Atlas 列表为空时的提示 | The accepted Atlas has no entries for this filter. | — |
| `atlas.owner` — Design Atlas 的所有者标签 | Owner | — |
| `atlas.namespace` — Design Atlas 的命名空间标签 | namespace | — |
| `atlas.origin` — Design Atlas 的来源标签 | origin | — |
| `atlas.provider` — Design Atlas 的提供方标签 | provider | — |
| `atlas.authoring` — Design Atlas 的接入方式标签 | authoring | — |
| `atlas.capabilities` — Design Atlas 的功能标签 | Capabilities | — |
| `atlas.container` — Design Atlas 的容器嵌套规则标签 | Container | — |
| `set.version` — 页脚中组件集的名称和发布版本号（`shell.set-passport`） | {title} {version} | `{title}`、`{version}` |
| `set.build` — 组件集尚无发布版本号时显示的名称和构建短标识 | {title}, build {revision} | `{title}`、`{revision}` |
| `set.framework_from` — 指定版本下限时组件集所需的 SIMAI Framework 版本 | For SIMAI Framework {version} and later | `{version}` |
| `set.framework` — 其他版本范围下组件集所需的 SIMAI Framework 版本 | For SIMAI Framework {range} | `{range}` |
| `set.licence` — 页脚中的组件集许可证 | Licence: {licence} | `{licence}` |
| `set.source` — 页脚中指向组件集源代码的链接 | Source code | — |
| `set.history` — 页脚中指向版本历史的链接 | Version history | — |
| `reference.tag` — 组件参考 `:::component_reference` 中的标签名 | Tag | — |
| `reference.summary` — 组件参考 `:::component_reference` 中的组件用途的标签 | Purpose | — |
| `reference.contract` — 组件参考 `:::component_reference` 中的契约标签，用于显示清单的 ID 和版本 | Contract | — |
| `reference.contract_version` — 组件参考 `:::component_reference` 中的清单的契约及版本；`{id}` 和 `{version}` 为对应的值 | {id}, version {version} | `{id}`、`{version}` |
| `reference.lifecycle` — 组件参考 `:::component_reference` 中的组件生命周期标签 | Lifecycle | — |
| `reference.lifecycle_experimental` — 组件参考 `:::component_reference` 中的实验性生命周期 `experimental` 的说明 | experimental: the API may change between releases | — |
| `reference.lifecycle_stable` — 组件参考 `:::component_reference` 中的稳定生命周期 `stable` 的说明 | stable | — |
| `reference.section_attributes` — 组件参考 `:::component_reference` 中的属性部分的标题 | Attributes | — |
| `reference.section_events` — 组件参考 `:::component_reference` 中的事件部分的标题 | Events | — |
| `reference.section_methods` — 组件参考 `:::component_reference` 中的方法部分的标题 | Methods | — |
| `reference.section_css` — 组件参考 `:::component_reference` 中的CSS 变量部分的标题 | CSS variables | — |
| `reference.section_accessibility` — 组件参考 `:::component_reference` 中的无障碍部分的标题 | Accessibility | — |
| `reference.attribute` — 组件参考 `:::component_reference` 中的属性列的标题 | Attribute | — |
| `reference.values` — 组件参考 `:::component_reference` 中的属性可选值列的标题 | Values | — |
| `reference.default` — 组件参考 `:::component_reference` 中的默认值列的标题 | Default | — |
| `reference.description` — 组件参考 `:::component_reference` 中的描述列的标题 | Description | — |
| `reference.required` — 组件参考 `:::component_reference` 中的必填属性标记 | required | — |
| `reference.empty` — 组件参考 `:::component_reference` 中的属性值为空字符串时的显示文字 | empty | — |
| `reference.event` — 组件参考 `:::component_reference` 中的事件列的标题 | Event | — |
| `reference.detail` — 组件参考 `:::component_reference` 中的事件数据列的标题 | Data in detail | — |
| `reference.former_events` — 组件参考 `:::component_reference` 中的旧事件名称列表前的说明 | Former names, still sent after the current event with the same detail: | — |
| `reference.method` — 组件参考 `:::component_reference` 中的方法列的标题 | Method | — |
| `reference.returns` — 组件参考 `:::component_reference` 中的方法返回结果列的标题 | Returns | — |
| `reference.variable` — 组件参考 `:::component_reference` 中的CSS 变量列的标题 | Variable | — |
| `reference.type` — 组件参考 `:::component_reference` 中的CSS 变量类型列的标题 | Type | — |
| `reference.role` — 组件参考 `:::component_reference` 中的角色标签 | Role | — |
| `reference.accessible_name` — 组件参考 `:::component_reference` 中的无障碍名称标签 | Accessible name | — |
| `reference.name_required` — 组件参考 `:::component_reference` 中的必须提供无障碍名称时的标记 | required | — |
| `reference.name_optional` — 组件参考 `:::component_reference` 中的无障碍名称可选时的标记 | optional | — |
| `reference.keyboard` — 组件参考 `:::component_reference` 中的键盘操作标签 | Keyboard | — |
| `reference.focus` — 组件参考 `:::component_reference` 中的焦点行为标签 | Focus | — |
| `reference.none` — 组件参考 `:::component_reference` 中的清单未声明对应内容时的提示 | Not declared in the manifest. | — |

### 无法覆盖的内置文字

Docara 在构建时以英语或俄语写入这些文本。它们不能通过 `lang.json` 更改：该文件的 `schema` 键已用于标识文件自身的模式，而 Docara 署名行由品牌标识检查管理。

| 键和使用位置 | 英文文本 | 占位符 |
| --- | --- | --- |
| `examples.result_label` — 由 `docara scaffold` 创建的示例中显示的结果标签 | Result | — |
| `schema.field` — 设置参考中字段列的标题 | Field | — |
| `schema.description` — 设置参考中说明列的标题 | What it does | — |
| `schema.default` — 字段说明下的默认值标签 | Default | — |
| `schema.required` — 必填字段标记 | required | — |
| `schema.details` — 展开字段技术详情的标签 | Technical details | — |
| `schema.type` — 字段类型标签 | Type | — |
| `schema.scope` — 配置层级标签 | Level | — |
| `schema.validation` — 验证规则标签 | Validation | — |
| `schema.provenance` — 字段在模式中位置的标签 | Schema | — |
| `schema.description_missing` — 缺少字段说明时显示的文本 | No description yet. | — |
| `schema.inherited` — 表示字段值继承自上级 | inherited | — |
| `schema.default_inherited` — 表示优先继承，否则采用内置值；`{value}` 为内置值 | inherited; otherwise {value} | `{value}` |
| `schema.path` — 字段完整路径的标签 | Path | — |
| `schema.key_region` — 字段路径中的区域名 | region | — |
| `schema.key_locale` — 字段路径中的语言代码 | locale | — |
| `schema.key_any` — 字段路径中的任意键 | key | — |
| `branding.credit` — Docara 署名行；`{docara}` 为链接 | Made with {docara} | `{docara}` |

### 尚未使用的键

`docara init` 模板会写入 `reader.appearance`、`reader.appearance_description` 和 `reader.help`，但 Docara 3.x 的界面目前不会显示它们。

<!-- docara:lang-reference:end -->

## 另请参阅

- [多语言站点](/zh-hans/authoring/multilingual-site/) — 了解语言区域与回退语言的工作方式。
- [lang.json 错误代码](/zh-hans/reference/errors/site/#lang-json-界面文字)
- [背景效果](/zh-hans/components/layout/effects/) — 暂停按钮的标签。
