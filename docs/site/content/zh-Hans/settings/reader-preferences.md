---
description: "了解页眉设置菜单中的主题、字号、页面宽度、显示密度、阅读模式和目录选项，如何通过 docara.json 配置菜单，以及如何保存读者偏好。"
tags: [读者面板, 阅读设置, 主题, 字号, 阅读模式]
---

# 读者面板

单击页眉右侧的齿轮按钮即可打开“设置”菜单。该菜单由产品 Smart 组件 `docara.preferences` 构建，使用 SIMAI Framework 的 `sf-settings` 组件，在按钮下方浮于页面之上。

默认菜单包含“主题”“字号”“页面宽度”和“显示密度”。如果站点提供可选颜色，“主题”后还会显示“颜色”。每项下方显示当前值，单击可在同一菜单中查看选项，返回箭头带你回到设置列表。选中项会突出显示。选择后立即生效，菜单自动返回并显示新值，无需另行保存。

用键盘激活齿轮按钮后，焦点移到第一项。上下方向键切换设置项，Enter 或空格打开选项。在选项中按 Escape 返回设置列表，在顶层按 Escape 关闭菜单并将焦点移回按钮。再次单击齿轮或单击菜单外部也会关闭菜单。

## 设置的显示方式

`reader_preferences.view` 指定显示方式：

| 值 | 外观 |
| --- | --- |
| `menu` | 齿轮按钮下方的 SIMAI Framework 设置菜单（`sf-settings`）。每项显示当前值，在同一菜单中展开选项。**默认值** |
| `side-panel` | 右侧全高的“设置”面板，背景页面变暗 |

侧栏同样使用 SIMAI Framework 的 `sf-settings`，以面板形式显示。每项设置显示名称和所有选项，选中项带背景色，底部有“重置”按钮。方向键选择当前设置的选项，`Tab` 移到下一项。`sf-modal` 提供弹窗、焦点管理和 `Escape` 关闭功能。

## 主题

可选主题包括：

- **跟随系统**：使用设备的外观设置；
- **浅色**：始终使用浅色主题；
- **深色**：始终使用深色主题。

## 颜色

仅在作者通过 `theme.choices` 提供选项时显示此项（见[供读者选择的颜色](/zh-hans/settings/branding-and-theme/#供读者选择的颜色)）。**网站默认颜色**是作者指定的主色，其余是备选颜色。选择后，浅色和深色主题中的按钮、链接、背景和边框都会随之改变。

## 字号

**小**、**标准**和**大**会调整整个文档界面，包括页眉、左侧菜单、目录、面包屑和正文。16 px 的正文会缩小到 14 px 或增大到 18 px，菜单、间距和控件也会一并调整。

Docara 将根字号设为 87.5% 或 112.5%。SIMAI Framework 使用 `rem` 指定排版尺寸、间距、控件和容器宽度，因此整个界面能像浏览器调整字号时一样按比例缩放。百分比仍遵循读者在浏览器中设置的基础字号。独立框架中的示例在准备阶段也会获得页面的根字号。

## 页面宽度

**标准**使用作者通过 `layout.container.max` 设置的网格宽度。**宽屏**将页眉、文档网格和页脚设为 SIMAI Framework 容器的最宽一级（相当于 `layout.container.max: 8`，即 `112rem`），并取消段落和列表的行宽限制。在大屏或缩小浏览器缩放比例时，宽度仍以该上限为准。如果网站本已设置 `max: 8`，宽屏模式只会改变行宽。

## 显示密度

**标准**使用 SIMAI Framework 的默认尺寸。**紧凑**将按钮、输入框、菜单、表格及其内部间距都缩小一级，让屏幕容纳更多内容，适用于数据密集的页面。

作者通过 `settings.density` 设置默认值（见[品牌与主题](/zh-hans/settings/branding-and-theme/#明暗模式-密度-模糊和圆角)）。

## 目录与阅读模式

面包屑右侧有两个按钮。依次是“阅读模式”和目录按钮，后者靠近其控制的目录栏。

- **隐藏本页目录**（`dock_to_left` 图标）隐藏右侧“目录”栏，让正文占据空出的空间。再次单击可恢复。仅在显示右栏时提供此按钮，窄屏使用正文上方的独立按钮打开目录。
- **阅读模式**仅显示正文，隐藏页眉、左侧菜单、目录和页脚。焦点移到窗口右上角圆形的退出按钮（Framework 的 `radius-rounded`）。也可按 `Escape` 退出，焦点会回到阅读模式按钮。

只有存在目录项的页面才显示目录按钮。没有标题时不显示。404 页面不提供进入阅读模式的按钮，因为此时读者最需要页眉中的搜索功能。如果进入 404 页面时已启用阅读模式，仍会显示退出按钮。

两个按钮均保留固定标签，并使用 `aria-pressed` 表示状态。状态对整个网站生效，导航、重新加载和切换标签页后均保留。

## 默认值

作者通过 `settings.theme` 设置主题，可在 `section.json` 和 `<page>.page.json` 中继承或覆盖（见[品牌与主题](/zh-hans/settings/branding-and-theme/#明暗模式-密度-模糊和圆角)）。读者的本地选择优先。侧栏的“重置”按钮可清除所有个人覆盖值，并恢复当前页面的设置。字号和页面宽度的默认值为“标准”，密度的默认值来自 `settings.density`。

`modal_blur` 和 `ui_radius` 由作者设置，在页面首次显示前生效，读者设置不提供这两项。

## 选择要显示的字段

只能在网站级的 `docara.json` 中配置读者设置的组成：

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "groups": [
      {
        "id": "appearance",
        "fields": ["appearance.theme", "appearance.color", "appearance.font_size", "appearance.content_width", "appearance.density"]
      }
    ]
  }
}
```

省略 `reader_preferences` 时也使用这组默认设置。主题、颜色（设置了 `theme.choices` 时）、字号、页面宽度和显示密度是内置选项。即使网站自行列出字段，这些选项也会显示。显式列出的字段按作者指定的分组和顺序排列，未列出的内置项追加到所属分组末尾。要隐藏内置选项，请将它列入 `hidden_fields`：

```json
{
  "reader_preferences": {
    "enabled": true,
    "view": "menu",
    "hidden_fields": ["appearance.content_width"],
    "groups": [{"id": "appearance", "fields": ["appearance.theme"]}]
  }
}
```

同一字段不能同时出现在分组和 `hidden_fields` 中，否则构建将停止。

`enabled: false` 会完全移除按钮、Smart 组件及其资源。未知字段或分组、重复项、不支持的显示方式或超出模式限制都会导致构建停止。旧配置中已移除的 `appearance.modal_blur` 和 `appearance.ui_radius` 是例外，Docara 会跳过它们。不能在 `section.json` 或页面配置文件中设置此分支，以使全站的读者设置保持一致。

面板支持键盘操作，打开时焦点停留在面板内。按 `Escape` 关闭后焦点回到按钮。面板也遵循减少动态效果的偏好。

新设置通过定义注册表添加。每个定义说明标识符、分组、允许值、控件形式、安全的效果、应用时机和本地化文本键。`docara.json` 只选择要显示的已注册字段，不包含可执行代码。

## 存储与隐私

Docara 在 `localStorage` 中存储一份带版本号的 JSON 文档：

```json
{
  "schema": 1,
  "values": {
    "appearance.theme": "dark",
    "appearance.font_size": "large",
    "appearance.content_width": "wide"
  }
}
```

键名按网站 `base_url` 隔离，格式为 `docara.preferences.<site-hash>.v1`。只保存与作者默认值不同的设置。如果网站不再提供某字段，其值会在下次打开页面时移除。目录和阅读模式按钮的状态保存在单独的 `docara.reading.<site-hash>.v1` 键下。无需账户、服务器、分析服务或 Cookie。

`<head>` 中的脚本在页面首次显示前恢复主题、字号、宽度和按钮状态，避免页面短暂显示错误布局。如果无法持久保存，选择仅在本次加载中生效，菜单会提示读者。其他标签页的更改通过浏览器 `storage` 事件同步。

读者的选择只保存在浏览器中，不修改项目源文件或构建记录，也不会成为项目设置的来源。

## 另请参阅

- [品牌与主题](/zh-hans/settings/branding-and-theme/)：网站默认主题
- [阅读导航](/zh-hans/settings/reading/)：本页目录和面包屑导航
- [reader_preferences 字段](/zh-hans/reference/docara-json/#菜单-阅读与搜索)
