---
description: 为首屏配置背景动效目录、主题、暂停按钮、减少动态效果和 Content-Security-Policy，并排查错误。
tags: [动画, 动效, effects, 背景]
---

# 背景动效

背景动效是[首屏](/zh-hans/components/layout/hero/)文字下方的动画，例如星空、网格或波浪。它替代背景图片，其他语言版本无需重新绘图。上方文字仍是普通页面文字，可以选择、翻译和搜索。

SIMAI Framework 从 SIMAI 动效目录加载并绘制效果。Docara 负责在首屏中指定动效，并在构建时验证配置。

## 如何启用动效

### 1. 配置目录

在整个站点的 `docara.json` 中配置一次目录：

```json
{
  "effects": {
    "catalogue": "https://cdn.jsdelivr.net/gh/simai/ui-effects@264cb2efc182fd7af6bc273bdcc3006f1588af18/"
  }
}
```

`catalogue` 是目录的地址。请固定到具体提交，不要引用 `@main` 等分支，以免站点动效在未经审核时发生变化。本网站使用上面的目录地址。

另有两个可选字段：

| 字段 | 说明 |
| --- | --- |
| `index` | 目录中动效列表的路径。默认为 `catalogue/index.json`。 |
| `index_sha256` | 列表的 SHA-256 校验和。提供后，浏览器会拒绝运行来自已被更改的列表的动效。 |

### 2. 选择动效

[effects.simai.io](https://effects.simai.io/) 展示目录中的全部动效、外观和设置。可以在该站点调整设置并复制结果。Docara 构建时不下载目录，因此完整列表由动效站点维护。

记下动效 ID。它由小写拉丁字母、数字和连字符组成，例如 `constellation-net` 或 `aurora-curtain`。

### 3. 在首屏中使用动效

:::example {label="星座连线"}
```markdown
:::hero {layout=centered effect=constellation-net}
# 易于阅读的文档

动效在文字下方绘制，不妨碍阅读。
:::
```
:::

本站[首页](/zh-hans/)使用另一种效果：克拉尼图形（`chladni`），并设置较大的 `padding=2xl`。各类首屏布局都可以使用动效，但不能同时使用背景图片。请选择 `effect` 或 `media=background`。

## 参数

| 参数 | 含义 |
| --- | --- |
| `effect` | 目录中的动效 ID（2 至 41 个字符），或目录内对应 `effect.json` 文件的 `https` 地址。 |
| `effect_theme` | 动效主题。默认 `auto` 跟随页面，也可指定 `dark` 或 `light`。 |
| `effect_settings` | 使用单引号包裹的 JSON 对象，例如 `'{"speed": 80}'`。各动效支持的设置见 effects.simai.io。 |
| `effect_data` | 相对于站点目录的 `.json` 文件路径。动效从页面读取其中的数据，例如 `data/registry-graph.json`。 |

```markdown
:::hero {layout=centered effect=aurora-curtain effect_theme=dark effect_settings='{"speed": 80}'}
# 深色首屏

动效始终使用深色版本，文字随之变为浅色。
:::
```

### 动效主题

`effect_theme=auto` 让动效随页面主题切换。`dark` 或 `light` 会固定动效版本，首屏文字也会与其匹配。在动效加载过程中，首屏已经使用所选主题的背景和文字颜色，因此文字立即可读。

如果动效没有所需版本（例如仅支持深色，而页面是浅色），则不显示动效，首屏退回无动效的外观。

### 动效数据

有些动效可视化站点数据，例如 SIMAI Framework 各部分的关系图。此类动效从页面中的 `<script type="application/json">` 读取数据，脚本的 `id` 与动效名相同。将 JSON 文件放入站点目录，并在 `effect_data` 中填写路径：

```markdown
:::hero {layout=stage effect=registry-graph effect_theme=dark effect_data="data/registry-graph.json"}
# Framework 的组成部分及其关系

每个点代表一个组件，每条线表示它在哪里被使用。
:::
```

Docara 检查文件位于站点目录中且包含 JSON，并将其作为 `<script type="application/json" id="registry-graph">` 插到首屏按钮之后。数据的具体格式由动效定义，Docara 不解析其业务含义。使用 `effect.json` 地址时，名称取自动效目录名。文件上限为 1 MiB，每次构建都会重新读取。

## 其他动效

以下是本站目录中的另外三种动效，都支持深色和浅色主题。切换页面主题时，动效随之切换。动效只在屏幕可见区域内播放；浏览器标签页隐藏时完全停止绘制。

:::example {label="光导"}
```markdown
:::hero {layout=compact effect=hex-conduits}
# 光导

光脉冲沿六边形网格移动。
:::
```
:::

:::example {label="字符潮汐"}
```markdown
:::hero {layout=compact effect=glyph-tide effect_settings='{"charset": "binary"}'}
# 字符潮汐

字符组成的波浪。通过 `charset` 设置选择二进制字符，
替代十六进制字符。
:::
```
:::

:::example {label="等高线"}
```markdown
:::hero {layout=compact effect=contour-map}
# 等高线

如同地形图上的等高线。
:::
```
:::

目录中的所有动效及其参数见 [effects.simai.io](https://effects.simai.io/)。

## 全屏舞台

`layout=stage` 将首屏显示为一个动态舞台，高度约为窗口的五分之四，具体为屏幕高度的 82%，最低 576 px，最高 832 px。文字叠在舞台上，舞台本身由动效构成，因此必须指定 `effect`，否则构建会停止。此布局不接受图片。

:::example {label="全屏舞台"}
```markdown
:::hero {layout=stage effect=constellation-net effect_theme=dark}
# 易于阅读的文档
从设计令牌到 Smart 组件皆可按需使用。通过 CDN 引入，无需 npm 或构建步骤。

[五分钟入门](/zh-hans/start/quick-start/)
:::
```
:::

与普通动效首屏相比，舞台有以下特点：

- **可以交互。** 悬停、点击、长按、按 Ctrl 滚动和触摸事件都会传给动效。文字允许事件穿透，只有链接和按钮会拦截点击。
- **文字始终清晰。** 文字所在一侧覆盖与背景同色的渐变遮罩。宽屏上位于左侧（从右到左书写时在右侧），手机上位于顶部。
- **手机上也显示舞台。** 文字位于顶部的遮罩之上。
- **标题更大。** 使用 SIMAI Framework 的展示字号，宽屏为 11，手机为 9。
- **支持键盘跳过舞台。** 首次按 Tab 会出现“跳过舞台”链接，可直接跳到首屏后的区块。标签来自 `lang.json` 的 `effects.skip`。

`effect_theme` 设置舞台主题。例如 `dark` 让舞台在两种页面主题下均保持深色。舞台继承页面语言和书写方向。暂停、减少动态效果时显示静帧，以及离开屏幕后停止播放，行为与其他动效相同。

## 暂停与减少动态效果

动效播放时，首屏右下角出现“暂停背景动画”按钮，从右到左书写时位于左下角。它不会挡住文字或配图，即使在手机上也是如此。再次点击恢复播放。浏览器会为整个站点记住读者的选择。

按钮位于首屏下内边距中。`padding=2xl` 时首屏高度不变；使用 `lg` 或 `xl` 时，带动效的首屏下内边距稍大：窄屏为 52 px，达到 960 px 时为 56 px。

若系统启用了减少动态效果，则只显示一帧静止画面，不显示暂停按钮。

按钮标签来自 `lang.json` 中的 `effects.pause` 和 `effects.play`。Docara 内置俄语和英语文本，其他语言需在[界面字符串参考](/zh-hans/reference/lang-json/)中所述的位置提供译文。

## 窄屏显示

屏幕窄于 704 px 时，普通首屏变为单列，文字占满可用宽度。为避免动效被标题、正文和按钮遮挡，此时使用动效启动前的静态背景，隐藏暂停按钮并暂停动效。屏幕宽于 704 px 时恢复显示。

## 动效未显示的原因

站点本身是静态的，动效由浏览器从目录加载。在以下情况下，首屏会以没有动效的样式显示：

- 浏览器无法下载目录文件，例如读者处于离线状态；
- 动效文件与目录列表中的校验和不符；
- 动效没有适用于所选主题的版本；
- 站点使用了不支持动效的旧版 SIMAI Framework（早于 `ui-08c07b3e938a`）。Docara 已附带兼容版本。

可用浏览器开发者工具检查首屏元素。若 `data-sf-effect-state` 为 `refused` 或 `failed`，查看 `data-sf-effect-reason` 中的原因，例如 `fetch-failed` 或 `integrity`。

## Content-Security-Policy

Docara 不会自行设置 Content-Security-Policy 响应头。如果托管服务添加了该响应头，请允许以下内容：

| 指令 | 需允许的来源 | 用途 |
| --- | --- | --- |
| `connect-src` | 目录地址，例如 `https://cdn.jsdelivr.net` | Framework 下载动效列表和文件并验证校验和 |
| `script-src` | `blob:` | 在浏览器内存中运行已验证的动效文件，无需重复下载 |
| `script-src` | 页面内联脚本（`'unsafe-inline'` 或对应哈希） | 简短的 `<script data-docara-effects>` 脚本将目录地址传给 Framework |

缺少上述权限时，浏览器会阻止动效，首屏仍会正常显示其余内容。

## 构建错误

动效配置无效时，构建会停止。各错误的原因和解决方法见[页面错误](/zh-hans/reference/errors/content/)和[站点配置错误](/zh-hans/reference/errors/site/)。

| 代码 | 出现条件 |
| --- | --- |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect` 既不是动效 ID，也不是 `effect.json` 地址。 |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | 没有指定 `effect` 却指定了 `effect_theme`、`effect_settings` 或 `effect_data`。 |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings` 不是 JSON 对象。 |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | 站点目录中没有找到 `effect_data` 指定的文件。 |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | `effect_data` 文件不是 JSON，或超过 1 MiB。 |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data` 未指向站点目录内的 `.json` 文件，指向符号链接或通过 `..` 访问了目录之外的文件。 |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | 同一个首屏同时使用动效和背景图片。 |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | `effect_theme` 的值不是 `auto`、`dark` 或 `light`。 |
| `EFFECTS_CATALOGUE_REQUIRED` | 页面使用动效，但 `docara.json` 中没有 `effects.catalogue`。 |
| `EFFECTS_OUTSIDE_CATALOGUE` | 动效 URL 位于已配置目录之外。Docara 只允许使用该目录内的动效。 |
| `EFFECTS_CATALOGUE_INVALID` | 目录地址未使用 `https://`、不以 `/` 结尾或包含不允许的字符。 |
| `EFFECTS_INDEX_INVALID`, `EFFECTS_INDEX_SHA256_INVALID` | `index` 未指向 `.json` 文件，或 `index_sha256` 不是 64 位十六进制字符串。 |
