---
description: "配置标志、名称、副标题、网站图标和 Docara 署名，以及由主色生成的配色、浅色和深色模式、模糊与圆角。"
tags: [标志, logo, favicon, 品牌, 主题, 颜色, 配色]
---

# 品牌与主题

品牌设置包括标志、显示名称、可选副标题和网站图标。这些资源归项目所有，更新 Docara 时会保留。Smart 组件 `docara.brand` 负责组装页眉，所以配置无需 HTML、模板路径或 CSS 类。主题设置控制网站配色和浅色或深色模式。

## 品牌资源文件

将图片放入根目录下的 `assets` 文件夹：

```text
assets/
  logo.svg
  favicon.ico
```

使用相对路径，禁止 `..`、反斜杠和开头的 `/`。资源必须是普通文件，不能是符号链接。SVG 应设置 `viewBox`，以便在窄屏上缩放。

支持不超过 2 MiB 的 SVG、PNG、JPG、WebP 和 ICO 文件。若使用符号链接、路径指向保留目录或输出目录，或只指定深色标志而没有主标志，构建会在清理旧产物前停止。网站图标支持 SVG、PNG 或 ICO。

## 在 docara.json 中配置

以下是包含品牌设置的最小完整站点配置：

```json
{
  "schema": "docara.site.v1",
  "title": "Acme 文档",
  "preset": "docs",
  "content_root": "content/zh-Hans",
  "framework_lock": "simai-framework.lock.json",
  "default_locale": "zh-Hans",
  "base_url": "/",
  "branding": {
    "title": "Acme",
    "mode": "compact",
    "size": "medium",
    "logo": "assets/logo.svg",
    "favicon": "assets/favicon.ico"
  }
}
```

`branding.title` 是产品名称，也是首页链接的无障碍名称。即使只显示标志，也必须填写。浅色和深色模式共用 `branding.logo`。仅在品牌提供了适用于深色背景的独立文件时，才添加 `logo_dark`。

`branding.mode` 只控制布局：

| 值 | 显示内容 | 适用场景 |
| --- | --- | --- |
| `compact` | 标志与名称并排显示 | 文档网站的推荐模式 |
| `full` | 标志、名称和可选副标题 | 需要副标题传达重要信息 |
| `logo` | 仅标志 | 标志易于辨认，屏幕阅读器仍可读取 `title` |
| `text` | 名称和可选副标题，无标志 | 没有图形标志 |

在 `logo` 模式下，页眉仅显示标志，`title` 仍作为首页链接的无障碍名称。标志通过 `<img>` 显示；深色模式如需不同标志，请使用 `logo_dark` 指定文件。

在手机页眉中，带字的宽标志可能与搜索、语言和设置按钮争用空间。在 `logo` 模式下，可通过 `branding.logo_icon` 指定不带文字的图标，例如正方形品牌标志。在宽度小于 456 px 时，两种主题都会使用该图标。如果没有 `logo_icon`，标志会缩小以避开按钮。宽度小于 360 px 时，仓库链接会移出页眉，为其他按钮留出空间。

`branding.label` 是简短的第二行文字，例如“文档”或“API”，仅在 `full` 和 `text` 模式显示。仅在有信息需要补充时使用。`branding.size` 可设为 `small`、`medium` 或 `large`，按 SIMAI Framework 的尺寸刻度调整整个品牌区域。标志高度分别为 24、32 和 40 px，宽度按原比例缩放。过长的名称会保持单行并以省略号截断，不会挤乱页眉按钮。

仅显示标志的配置示例：

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "mode": "logo",
    "size": "medium"
  }
}
```

`header` 是布局区域。默认情况下，它包含系统章节 `docara.header`，后者调用 Smart 组件 `docara.brand`。组件接收已经验证的 `branding` 对象，作者的 JSON 中无需写入标志的 HTML 或模板路径。

## 语言选择按钮

多语言站点的语言选择按钮位于页眉，在手机上则位于侧栏。`docara.json` 中的 `header.language.trigger` 决定按钮内容：

| 值 | 按钮内容 |
| --- | --- |
| `code` | 语言图标、当前语言代码和箭头。默认值 |
| `icon` | 只显示语言图标，使用与设置按钮相同的正方形外观 |
| `name` | 链接形式的语言图标和当前语言的自称，例如“简体中文”或“English” |

```json
{
  "schema": "docara.site.v1",
  "header": {
    "language": {"trigger": "icon"}
  }
}
```

`code` 和 `icon` 按钮宽度固定，可避免加载时页眉移位；`name` 的宽度由语言名称决定。空间紧张时只有 `code` 会缩减为语言代码，另外两种模式保持原内容。

## 章节品牌

在 `content/api/section.json` 中可为该目录及其子页面设置不同的副标题：

```json
{
  "schema": "docara.section.v1",
  "branding": {
    "label": "API 参考",
    "mode": "full"
  }
}
```

其他字段继承自 `docara.json`。如果需要完全独立的一组设置，请先在对象中指定 `"$reset": true`，再显式填写所有必需字段（见[继承与重置](/zh-hans/settings/levels-and-inheritance/#继承与重置示例)）。

## Docara 署名

对于带左侧菜单的页面，Docara 在菜单底部显示一行简短署名，其中的 Docara 标志高 14 px。署名使用页面语言，英文显示为“Made with”。整行链接到 <https://docara.io/>，在当前标签页打开。屏幕阅读器会读出完整署名（英文为“Made with Docara”），悬浮提示也显示这段文字。

标志以内联 SVG 绘制：灰色方块中有浅色圆环，字母使用该行文字的颜色（`on-surface-variant`）。同一标志可用于浅色和深色主题。指针悬停时，字母的对比度提高，方块变红。

署名固定在菜单面板底部，上方以细线分隔。即使导航很长，菜单也只在署名上方滚动，署名始终可见。在窄屏的“导航”面板中，署名位于文档树下方末尾。着陆页等无左侧菜单的页面不显示署名。

要在整个网站上移除署名，请在 `docara.json` 中设置：

```json
{
  "branding": {"credit": false}
}
```

署名及其上方的分隔线将一并移除。`credit` 默认为 `true`，仅支持在网站级设置。在 `section.json` 或 `*.page.json` 中指定会导致构建报 `BRANDING_CREDIT_SITE_ONLY`。读者设置面板不提供此选项。

## 明暗模式、密度、模糊和圆角

`settings` 分支支持继承，可在 `section.json` 和 `<page>.page.json` 中覆盖。各字段只接受以下值：

```json
{
  "settings": {"theme": "system", "density": "normal", "modal_blur": "none", "ui_radius": "default"}
}
```

- `settings.theme`：`system`、`light` 或 `dark`，指定初次访问时的主题。读者在[读者面板](/zh-hans/settings/reader-preferences/)中的选择优先。
- `settings.density`：`normal`（默认）或 `compact`。紧凑模式将 SIMAI Framework 的按钮、输入框、菜单、表格及其间距缩小一个尺寸等级，适合数据密集型页面。Docara 将 Framework 的 `data-sf-density="compact"` 属性设置在页面根元素上，因此在禁用脚本时也能生效。读者可在[读者面板](/zh-hans/settings/reader-preferences/)中更改密度。
- `settings.modal_blur`：`none`、`small`、`medium` 或 `large`，控制搜索和设置窗口后页面的模糊程度。默认 `none` 保留正常的遮罩变暗效果，不添加模糊。
- `settings.ui_radius`：`default`、`medium` 或 `large`，控制共享 Framework 令牌 `--sf-radius--ui`。`default` 保留 Framework 默认值（`--sf-radius-1/3`），`medium` 对应 `--sf-radius-1/2`，`large` 对应 `--sf-radius-1`。只有一个令牌被更改，各组件仍使用自己的变量，并以该令牌作为后备值。

模糊和圆角仅由作者设置，读者面板不提供这些选项。配置不接受任意 CSS，样式由 Framework 生成。

## 从一个主色生成网站配色

`docara.json` 的 `theme` 键指定网站主色，Docara 据此生成其他颜色：

```json
{
  "theme": {"color": "#0a7d4f"}
}
```

构建时 Docara 将颜色传给 SIMAI Framework 主题生成器 `SF.ThemePalette`，与 `sf-theme-generator` 组件使用相同算法。生成器创建主色、次色、第三色和中性色四套色阶，每套 16 色，共 64 个 `--sf-<palette>-<tone>` 变量，再加上 80 个半透明变体 `--sf-<palette>-<tone>--alfa-<n>`，合计 144 个变量。错误、警告、成功和信息色使用 Framework 固定色调。Framework 从主题色阶生成语义颜色（如 `--sf-primary`、`--sf-surface`、`--sf-outline`），从而在浅色和深色模式下同步更新按钮、链接、背景和边框。示例框架同样继承这些颜色和其他页面令牌。

- `color` 支持 `#rgb` 和 `#rrggbb`，不区分大小写。没有 `choices` 时，此字段为必填项。
- `hue`（0–360）和 `chroma`（0–150）为可选的色相和彩度，对应 `sf-theme-generator` 的“微调”字段。显式设置时优先于从颜色解析出的值。若保存生成器中的选择，请将三个值全部复制到 `theme`：`value` 对应 `color`，另有 `hue` 和 `chroma`。
- 省略 `theme` 时，网站使用 Framework 默认配色，构建产物与未设置主题时逐字节相同。

生成色阶的主色不一定与输入颜色完全相同。生成器取其色相和彩度，然后按规则计算色阶。例如输入 `#0a7d4f` 时，浅色模式的主色（`--sf-primary-40`）为 `#006d44`。

半透明变体用于容器填充、浅色调按钮，以及悬停和选中状态的背景，它们也随所选颜色变化。

主题颜色在整个网站共用，只能在 `docara.json` 中设置。这里的 `theme` 定义配色，`settings.theme` 则选择浅色或深色模式。

构建将主题写入单个文件 `_docara/docara-theme.<sha256>.css`，每页都在首屏样式后加载它。文件链接和验证信息记录在 `resolved-page-plans.json` 的 `build.theme` 中。`docara verify-static` 会检查文件是否与记录一致、是否只包含规定的色阶和半透明变体，以及每个页面是否引用了该文件。

### 供读者选择的颜色

`theme.choices` 会在[读者面板](/zh-hans/settings/reader-preferences/#颜色)中添加“颜色”选项。读者可以选择“网站默认颜色”或其他列出的颜色，选择结果与其他阅读设置一样保存：

```json
{
  "theme": {
    "color": "#005bbe",
    "choices": [
      {"id": "forest", "color": "#2e7d32", "title": {"zh-Hans": "森林", "en": "Forest"}},
      {"id": "brick", "color": "#c62828", "title": {"zh-Hans": "砖红", "en": "Brick"}}
    ]
  }
}
```

- `id` 由小写拉丁字母、数字和连字符组成，必须以字母开头。`site` 为“网站默认颜色”保留。
- `color`、`hue`、`chroma` 与主色设置相同。
- `title` 是菜单中显示的名称，最长 40 个字符；可以是字符串，也可以是按语言指定名称的对象。如果当前页面语言没有名称，使用第一项。
- 可指定 1 至 8 个选项。

未指定基础 `color` 时，“网站默认颜色”使用 Framework 原有配色。构建会用同一生成器预先生成各个选项，并将其写入同一个主题文件中相应的 `:root[data-docara-color="<id>"]` 规则。读者选中的属性值会在首次绘制之前设置到页面根元素上。没有 `choices` 时，菜单中不显示“颜色”。

错误代码：

- `THEME_COLOR_INVALID`：`color` 不是 `#rgb` 或 `#rrggbb`，例如 `"green"` 或 `"#0a7d4"`；
- `THEME_CHOICES_INVALID`：`choices` 为空、超过 8 项、缺少 `id`、`color` 或 `title`，或者 `id` 重复、为 `site` 或格式不合法；
- `THEME_HUE_INVALID`、`THEME_CHROMA_INVALID`：数值超出范围；
- `THEME_FRAMEWORK_UNSUPPORTED`：`simai-framework.lock.json` 锁定的 Framework 版本不含主题生成器。使用 `vendor/simai/docara/stubs/portable/simai-framework.lock.json` 替换锁定文件；
- `PORTABLE_INCREMENTAL_THEME_CHANGED`：更改颜色后进行了单页构建（`build --page`）。其他页面仍引用旧主题，需要完整构建。

## 验证

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

检查页眉、网站图标及浅色和深色主题，完成后按 `Ctrl+C` 停止预览。如果资源不存在或路径超出项目范围，构建应在替换旧产物前停止。

## 另请参阅

- [布局区域](/zh-hans/settings/layout-and-regions/)：页眉如何用作布局区域
- [读者面板](/zh-hans/settings/reader-preferences/)：由读者选择外观模式
- [branding、settings 和 theme 字段](/zh-hans/reference/docara-json/#外观)
