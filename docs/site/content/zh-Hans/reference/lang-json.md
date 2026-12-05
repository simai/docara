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

`php scripts/capture-lang-reference.php` 根据 Docara 代码生成俄语版参考表。下表将英文原文与简体中文示例并列，便于核对翻译及其占位符。

<!-- docara:lang-reference:start -->

### 必填文字

每种语言的 `lang.json` 或其 `fallbacks` 中指定的回退语言都必须提供这些文字，否则构建会以 `MESSAGE_NOT_FOUND` 中止。它们没有内置回退文本。`docara init` 会从启动模板写入英语或俄语文字。

| 键和使用位置 | 英文文本 | 简体中文示例 |
| --- | --- | --- |
| `shell.skip_to_content` — 页面顶部供键盘用户跳至正文的链接 | Skip to content | 跳至正文 |
| `navigation.open` — 手机上打开菜单的按钮 | Open navigation | 打开导航 |
| `navigation.mobile_title` — 手机菜单的标题 | Navigation | 导航 |
| `navigation.primary` — 屏幕阅读器播报的顶部菜单名称 | Primary | 主导航 |
| `navigation.sections` — 左侧分区菜单的名称 | Documentation | 文档 |
| `navigation.title` — 分区列表标题 | Sections | 章节 |
| `navigation.close` — 手机上关闭菜单的按钮 | Close navigation | 关闭导航 |
| `navigation.breadcrumbs` — 屏幕阅读器播报的面包屑导航名称 | Breadcrumbs | 面包屑导航 |
| `navigation.breadcrumbs_expand` — 显示隐藏导航层级的按钮 | Show hidden breadcrumb levels | 显示隐藏的导航层级 |
| `navigation.outline` — 页内目录标题 | Contents | 目录 |
| `navigation.outline_close` — 手机上关闭页内目录的按钮 | Close page outline | 关闭本页目录 |
| `navigation.previous_next` — 上一篇和下一篇链接所在区域的名称 | Page navigation | 页面导航 |
| `navigation.previous` — 指向上一篇的链接 | Previous | 上一页 |
| `navigation.next` — 指向下一篇的链接 | Next | 下一页 |
| `navigation.expand` — 展开菜单分区的按钮标签前缀 | «Expand: » | 展开： |
| `navigation.collapse` — 折叠菜单分区的按钮标签前缀 | «Collapse: » | 收起： |
| `navigation.contains_current` — 追加到包含当前页面的分区名称后的说明 | , contains the current page | ，包含当前页面 |
| `language.label` — 语言切换器的标签 | Language | 语言 |
| `search.open` — 打开搜索的按钮 | Open documentation search | 打开文档搜索 |
| `search.label` — 搜索按钮的标签 | Search | 搜索 |
| `search.title` — 搜索窗口标题 | Search documentation | 搜索文档 |
| `search.close` — 关闭搜索窗口的按钮 | Close search | 关闭搜索 |
| `search.query` — 搜索输入框标签 | Query | 搜索词 |
| `search.placeholder` — 搜索输入框为空时显示的提示 | For example, inheritance | 例如：继承 |
| `search.idle` — 输入关键词前的提示 | Enter at least 2 characters | 请输入至少 2 个字符 |
| `search.loading` — 加载搜索索引期间的提示 | Loading search… | 正在加载搜索… |
| `search.found` — 搜索结果数量；`{count}` 表示数量 | Found: {count} | 找到 {count} 条结果 |
| `search.empty` — 没有搜索结果时的提示 | No results found | 没有找到结果 |
| `search.error` — 搜索加载失败时的提示 | Search is temporarily unavailable. Reload the page and try again. | 搜索暂时不可用。请刷新页面后重试。 |
| `search.navigate` — 在结果间移动的快捷键提示 | navigate | 选择结果 |
| `search.open_result` — 打开选中结果的快捷键提示 | open | 打开 |
| `search.dismiss` — 关闭搜索的快捷键提示 | close | 关闭 |
| `reader.open` — 打开阅读偏好设置面板的按钮 | Open reading settings | 打开阅读设置 |
| `reader.close` — 关闭设置面板的按钮 | Close reading settings | 关闭阅读设置 |
| `reader.theme_title` — 主题设置名称 | Theme | 主题 |
| `reader.theme_description` — 主题设置说明 | Choose a light or dark appearance. | 选择浅色或深色外观。 |
| `reader.theme_system` — 跟随系统主题的选项 | Use system setting | 跟随系统 |
| `reader.theme_light` — 浅色主题选项 | Light | 浅色 |
| `reader.theme_dark` — 深色主题选项 | Dark | 深色 |
| `reader.saved` — 设置保存成功的提示；`{setting}` 为设置名，`{value}` 为设置值 | Saved: {setting} — {value}. | 已保存：{setting} 设为{value}。 |
| `reader.applied_not_saved` — 浏览器未允许保存设置时的提示 | The setting was applied. The browser did not allow the choice to be saved. | 设置已应用，但浏览器不允许保存此选项。 |
| `reader.restored` — 重置设置后的提示 | The site settings have been restored. | 已恢复网站默认设置。 |
| `redirect.title` — 重定向页面的标题 | Page moved | 页面已迁移 |
| `redirect.message` — 重定向页面的正文 | The page address has changed. | 此页面的地址已更改。 |
| `redirect.link` — 重定向页面上指向新地址的链接 | Open the current page | 前往新页面 |

### 可选文字

如果 `lang.json` 中没有对应的文字，Docara 会使用内置文本：俄语区域使用俄文，其他语言区域使用英文。

| 键和使用位置 | 英文文本 | 简体中文示例 |
| --- | --- | --- |
| `code.copy` — 复制代码按钮 | Copy | 复制 |
| `code.copied` — 复制成功的提示 | Copied | 已复制 |
| `code.plain` — 未指定语言时显示的代码块标签 | Code | 代码 |
| `code.wrap` — 启用长代码行自动换行的按钮 | Wrap source lines | 长行自动换行 |
| `code.unwrap` — 关闭长代码行自动换行的按钮 | Keep original source lines | 长行不换行 |
| `code.added` — 屏幕阅读器在新增代码行之前播报的文字 | added | 新增 |
| `code.removed` — 屏幕阅读器在删除代码行之前播报的文字 | removed | 删除 |
| `navigation.repository` — 页眉中的代码仓库图标标签 | Source repository | 源代码仓库 |
| `effects.pause` — 暂停背景效果的按钮 | Pause background animation | 暂停背景动画 |
| `effects.play` — 恢复背景效果的按钮 | Play background animation | 播放背景动画 |
| `effects.skip` — 跳过背景效果的按钮 | Skip the scene | 跳过场景 |
| `examples.example` — 示例标签 | Example | 示例 |
| `examples.viewer` — 打开响应式预览的按钮 | Check responsive preview | 检查响应式布局 |
| `examples.viewer_exit` — 退出响应式预览的按钮 | Exit responsive preview | 退出预览 |
| `examples.viewer_dialog` — 响应式预览对话框的名称 | Responsive example preview | 示例响应式预览 |
| `examples.desktop_scroll` — 桌面预览可横向滚动时的提示 | 1280 · 100 % · scroll | 1280 · 100% · 可滚动 |
| `examples.desktop_scroll_label` — 桌面预览横向滚动区域的无障碍名称 | Example 1280 px wide, scrolls sideways | 宽度为 1280 的示例，可横向滚动 |
| `examples.tablet_scroll` — 平板预览可横向滚动时的提示 | 768 · 100 % · scroll | 768 · 100% · 可滚动 |
| `examples.tablet_scroll_label` — 平板预览横向滚动区域的无障碍名称 | Example 768 px wide, scrolls sideways | 宽度为 768 的示例，可横向滚动 |
| `examples.viewport_group` — 预览窗口尺寸选择区域的名称 | Preview width | 示例宽度 |
| `examples.viewport_desktop` — 桌面预览选项 | Desktop | 桌面设备 |
| `examples.viewport_tablet` — 平板电脑预览选项 | Tablet | 平板电脑 |
| `examples.viewport_mobile` — 手机预览选项 | Mobile | 手机 |
| `examples.log_title` — 示例日志标题 | Example log | 示例日志 |
| `examples.log_events` — 事件日志选项卡 | Events | 事件 |
| `examples.log_console` — 控制台日志选项卡 | Console | 控制台 |
| `examples.log_clear` — 清空日志的按钮 | Clear the log | 清空日志 |
| `examples.log_collapse` — 折叠日志的按钮 | Collapse the log | 收起日志 |
| `examples.log_expand` — 展开日志的按钮 | Expand the log | 展开日志 |
| `examples.log_events_empty` — 事件日志为空时的提示 | The example's events appear here | 示例触发的事件将显示在这里 |
| `examples.log_console_empty` — 控制台日志为空时的提示 | The console is empty | 控制台暂无输出 |
| `reader.font_size_title` — 字号设置名称 | Font size | 字号 |
| `reader.font_size_description` — 字号设置说明 | Changes the size of the whole documentation interface. | 调整整个文档界面的字号。 |
| `reader.font_size_small` — 小字号选项 | Small | 小 |
| `reader.font_size_normal` — 标准字号选项 | Normal | 标准 |
| `reader.font_size_large` — 大字号选项 | Large | 大 |
| `reader.content_width_title` — 内容宽度设置名称 | Page width | 页面宽度 |
| `reader.content_width_description` — 内容宽度设置说明 | Wide uses the full window and does not limit line length. | 宽屏布局占满窗口，不限制行宽。 |
| `reader.content_width_normal` — 标准内容宽度选项 | Normal | 标准 |
| `reader.content_width_wide` — 宽内容选项 | Wide | 宽屏 |
| `reader.density_title` — 显示密度设置名称 | Density | 显示密度 |
| `reader.density_description` — 显示密度设置说明 | Compact makes every element one size smaller, so more fits on the screen. | 紧凑模式会将所有元素缩小一级，使屏幕能容纳更多内容。 |
| `reader.density_normal` — 标准密度选项 | Normal | 标准 |
| `reader.density_compact` — 紧凑密度选项 | Compact | 紧凑 |
| `reader.color_title` — 颜色设置名称 | Colour | 颜色 |
| `reader.color_description` — 颜色设置说明 | The main colour of the site design. | 网站的主题色。 |
| `reader.color_site` — 使用站点颜色的选项 | Site colour | 网站默认颜色 |
| `reader.outline_hide` — 隐藏页内目录的按钮 | Hide page contents | 隐藏本页目录 |
| `reader.outline_show` — 显示页内目录的按钮 | Show page contents | 显示页面目录 |
| `reader.focus_mode` — 进入专注阅读模式的按钮 | Reading mode | 阅读模式 |
| `reader.focus_mode_exit` — 退出专注阅读模式的按钮 | Exit reading mode (Esc) | 退出阅读模式（Esc） |
| `reader.reset_all` — 重置所有阅读设置的按钮 | Reset settings | 重置设置 |
| `reader.panel_title` — 设置面板标题 | Settings | 设置 |
| `navigation.backlinks_heading` — 反向链接块 `:::backlinks` 的标题 | Referenced by | 链接到本页的页面 |
| `navigation.backlinks_empty` — 反向链接块没有链接时显示的文字 | No backlinks yet. | 暂无反向链接。 |

### 构建时输出的文字

可在 `lang.json` 的 `error`、`language`、`blocks`、`atlas`、`examples`、`reference` 和 `set` 等分组中设置相应文本。缺省时，Docara 对俄语站点输出内置俄文，对其他站点输出内置英文。

| 键和使用位置 | 英文文本 | 简体中文示例 |
| --- | --- | --- |
| `error.not_found.title` — 404 错误页标题 | Page not found | 找不到页面 |
| `error.not_found.message` — 404 错误页正文 | There is no page at this address. It may have moved, or the address has a typo. | 此地址没有页面。页面可能已移走，或地址输入有误。 |
| `error.not_found.home` — 404 错误页上指向首页的链接 | Go to the home page | 返回首页 |
| `error.not_found.search` — 404 错误页上的搜索按钮 | Search the documentation | 搜索文档 |
| `language.fallback_notice` — 页面尚未翻译时的提示；`{source}` 是指向原文的链接 | This page is being translated; the original is shown ({source}). | 本页正在翻译，当前显示原文（{source}）。 |
| `examples.preview_title` — 示例结果框的标签 | Example result | 示例效果 |
| `blocks.diagram` — 图表未指定 `title` 时的标签 | Diagram | 图表 |
| `blocks.math` — 公式未指定 `label` 时供屏幕阅读器使用的名称 | Mathematical formula | 数学公式 |
| `blocks.html` — HTML 示例框的名称 | HTML example | HTML 示例 |
| `atlas.empty` — Design Atlas 列表为空时的提示 | The accepted Atlas has no entries for this filter. | 已验收的 Atlas 中没有符合此筛选条件的条目。 |
| `atlas.owner` — Design Atlas 的所有者标签 | Owner | 负责人 |
| `atlas.namespace` — Design Atlas 的命名空间标签 | namespace | 命名空间 |
| `atlas.origin` — Design Atlas 的来源标签 | origin | 来源 |
| `atlas.provider` — Design Atlas 的提供方标签 | provider | 提供方 |
| `atlas.authoring` — Design Atlas 的接入方式标签 | authoring | 编写方式 |
| `atlas.capabilities` — Design Atlas 的功能标签 | Capabilities | 功能 |
| `atlas.container` — Design Atlas 的容器嵌套规则标签 | Container | 容器 |
| `set.version` — 页脚中组件集的名称和发布版本号（`shell.set-passport`） | {title} {version} | {title} {version} |
| `set.build` — 组件集尚无发布版本号时显示的名称和构建短标识 | {title}, build {revision} | {title}，构建版本 {revision} |
| `set.framework_from` — 指定版本下限时组件集所需的 SIMAI Framework 版本 | For SIMAI Framework {version} and later | 适用于 SIMAI Framework {version} 及更高版本 |
| `set.framework` — 其他版本范围下组件集所需的 SIMAI Framework 版本 | For SIMAI Framework {range} | 适用于 SIMAI Framework {range} |
| `set.licence` — 页脚中的组件集许可证 | Licence: {licence} | 许可证：{licence} |
| `set.source` — 页脚中指向组件集源代码的链接 | Source code | 源代码 |
| `set.history` — 页脚中指向版本历史的链接 | Version history | 版本历史 |
| `reference.tag` — 组件参考 `:::component_reference` 中的标签名 | Tag | 标签 |
| `reference.summary` — 组件参考 `:::component_reference` 中的组件用途的标签 | Purpose | 用途 |
| `reference.contract` — 组件参考 `:::component_reference` 中的契约标签，用于显示清单的 ID 和版本 | Contract | 契约 |
| `reference.contract_version` — 组件参考 `:::component_reference` 中的清单的契约及版本；`{id}` 和 `{version}` 为对应的值 | {id}, version {version} | {id}，版本 {version} |
| `reference.lifecycle` — 组件参考 `:::component_reference` 中的组件生命周期标签 | Lifecycle | 生命周期 |
| `reference.lifecycle_experimental` — 组件参考 `:::component_reference` 中的实验性生命周期 `experimental` 的说明 | experimental: the API may change between releases | 实验性：不同版本之间的 API 可能会变化 |
| `reference.lifecycle_stable` — 组件参考 `:::component_reference` 中的稳定生命周期 `stable` 的说明 | stable | 稳定 |
| `reference.section_attributes` — 组件参考 `:::component_reference` 中的属性部分的标题 | Attributes | 属性 |
| `reference.section_events` — 组件参考 `:::component_reference` 中的事件部分的标题 | Events | 事件 |
| `reference.section_methods` — 组件参考 `:::component_reference` 中的方法部分的标题 | Methods | 方法 |
| `reference.section_css` — 组件参考 `:::component_reference` 中的CSS 变量部分的标题 | CSS variables | CSS 变量 |
| `reference.section_accessibility` — 组件参考 `:::component_reference` 中的无障碍部分的标题 | Accessibility | 无障碍 |
| `reference.attribute` — 组件参考 `:::component_reference` 中的属性列的标题 | Attribute | 属性 |
| `reference.values` — 组件参考 `:::component_reference` 中的属性可选值列的标题 | Values | 可用值 |
| `reference.default` — 组件参考 `:::component_reference` 中的默认值列的标题 | Default | 默认值 |
| `reference.description` — 组件参考 `:::component_reference` 中的描述列的标题 | Description | 说明 |
| `reference.required` — 组件参考 `:::component_reference` 中的必填属性标记 | required | 必填 |
| `reference.empty` — 组件参考 `:::component_reference` 中的属性值为空字符串时的显示文字 | empty | 空值 |
| `reference.event` — 组件参考 `:::component_reference` 中的事件列的标题 | Event | 事件 |
| `reference.detail` — 组件参考 `:::component_reference` 中的事件数据列的标题 | Data in detail | detail 中的数据 |
| `reference.former_events` — 组件参考 `:::component_reference` 中的旧事件名称列表前的说明 | Former names, still sent after the current event with the same detail: | 旧事件名称仍然有效。派发当前事件后会以这些旧名称再次派发，detail 保持一致： |
| `reference.method` — 组件参考 `:::component_reference` 中的方法列的标题 | Method | 方法 |
| `reference.returns` — 组件参考 `:::component_reference` 中的方法返回结果列的标题 | Returns | 返回值 |
| `reference.variable` — 组件参考 `:::component_reference` 中的CSS 变量列的标题 | Variable | 变量 |
| `reference.type` — 组件参考 `:::component_reference` 中的CSS 变量类型列的标题 | Type | 类型 |
| `reference.role` — 组件参考 `:::component_reference` 中的角色标签 | Role | 角色 |
| `reference.accessible_name` — 组件参考 `:::component_reference` 中的无障碍名称标签 | Accessible name | 无障碍名称 |
| `reference.name_required` — 组件参考 `:::component_reference` 中的必须提供无障碍名称时的标记 | required | 必填 |
| `reference.name_optional` — 组件参考 `:::component_reference` 中的无障碍名称可选时的标记 | optional | 可选 |
| `reference.keyboard` — 组件参考 `:::component_reference` 中的键盘操作标签 | Keyboard | 键盘操作 |
| `reference.focus` — 组件参考 `:::component_reference` 中的焦点行为标签 | Focus | 焦点 |
| `reference.none` — 组件参考 `:::component_reference` 中的清单未声明对应内容时的提示 | Not declared in the manifest. | 清单中未声明。 |

### 无法覆盖的内置文字

这些文字由 Docara 在构建时生成。除英、俄两种语言外，模式表格标签（`schema.*`）与署名（`branding.credit`）还内置了中文、西班牙语、葡萄牙语、日语、德语、法语、意大利语、韩语和阿拉伯语译文。它们不能通过 `lang.json` 更改：该文件的 `schema` 键已用于标识文件自身的模式，而 Docara 署名行由品牌标识检查管理。

| 键和使用位置 | 英文文本 | 简体中文示例 |
| --- | --- | --- |
| `examples.result_label` — 由 `docara scaffold` 创建的示例中显示的结果标签 | Result | 结果 |
| `schema.field` — 设置参考中字段列的标题 | Field | 字段 |
| `schema.description` — 设置参考中说明列的标题 | What it does | 说明 |
| `schema.default` — 字段说明下的默认值标签 | Default | 默认值 |
| `schema.required` — 必填字段标记 | required | 必填 |
| `schema.details` — 展开字段技术详情的标签 | Technical details | 技术详情 |
| `schema.type` — 字段类型标签 | Type | 类型 |
| `schema.scope` — 配置层级标签 | Level | 层级 |
| `schema.validation` — 验证规则标签 | Validation | 验证规则 |
| `schema.provenance` — 字段在模式中位置的标签 | Schema | 模式定义 |
| `schema.description_missing` — 缺少字段说明时显示的文本 | No description yet. | 暂无说明。 |
| `schema.inherited` — 表示字段值继承自上级 | inherited | 继承 |
| `schema.default_inherited` — 表示优先继承，否则采用内置值；`{value}` 为内置值 | inherited; otherwise {value} | 继承；否则使用 {value} |
| `schema.path` — 字段完整路径的标签 | Path | 路径 |
| `schema.key_region` — 字段路径中的区域名 | region | 区域 |
| `schema.key_locale` — 字段路径中的语言代码 | locale | 语言区域 |
| `schema.key_any` — 字段路径中的任意键 | key | 键 |
| `branding.credit` — Docara 署名行；`{docara}` 为链接 | Made with {docara} | 使用 {docara} 构建 |

### 尚未使用的键

`docara init` 模板会写入 `reader.appearance`、`reader.appearance_description` 和 `reader.help`，但 Docara 3.x 的界面目前不会显示它们。

<!-- docara:lang-reference:end -->

## 另请参阅

- [多语言站点](/zh-hans/authoring/multilingual-site/) — 了解语言区域与回退语言的工作方式。
- [lang.json 错误代码](/zh-hans/reference/errors/site/#lang-json-界面文字)
- [背景效果](/zh-hans/components/layout/effects/) — 暂停按钮的标签。
