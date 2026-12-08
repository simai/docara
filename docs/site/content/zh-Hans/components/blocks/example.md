---
description: "将交互式示例与源代码并排展示，预览桌面、平板和手机宽度下的效果，并复制完整的调用示例。"
---

# 交互示例

示例区块将实际效果与对应的源代码放在一起。读者可以切换选项卡，在不同屏幕宽度下试用示例，或复制准确的调用代码。

## 示例

:::example
```markdown
:badge[完成]{variant=main scheme=success size=1/2}
```
:::

## 标记语法

~~~markdown
:::example {label="结果的名称"}
```markdown
:badge[完成]{variant=main scheme=success}
```
:::
~~~

- 在区块中用代码围栏编写示例源代码。可以使用单个 `markdown` 围栏，或者使用 `html` 围栏并按需附加 `css` 和 `javascript`。
- `label` 是示例下方的说明，样式与图注相同，文字较小、颜色柔和，长文本会自动换行。首个选项卡始终称为“示例”（对应 `lang.json` 中的 `examples.example`），为代码选项卡留出空间。省略 `label` 时不显示说明。
- 也可以使用 `id="…"` 引用项目中的共享示例。引用与内嵌源代码只能选用一种。
- 要展示站点中的完整页面及其源文件，请在 `src` 中指定页面地址。详见下文“整页示例”。

## 用法

### HTML、CSS 和 JavaScript

要演示独立的小型界面，可以使用 HTML 并按需添加 CSS 和 JavaScript。示例在独立框架中运行，无法访问外部文档页面。

:::example {label="交互示例"}
```html
<button class="example-button" type="button">点击</button>
<output class="example-result">完成</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = '已完成';
});
```
:::

### 示例日志

可以在示例下方列出触发的事件和控制台输出。读者点击按钮后即可看到示例的反馈，无需打开开发者工具。日志属于示例框架，由框架提供，默认关闭。

:::example {label="链接" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/zh-hans/start/"><span class="sf-button-text-container">指南</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#参数"><span class="sf-button-text-container">参考</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">写邮件</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">无效链接</span></button>
</div>
```
```css
.links { display: flex; flex-wrap: wrap; gap: .75rem; }
```
```javascript
document.querySelector('.links').addEventListener('click', (event) => {
  const button = event.target.closest('[data-href]');
  if (!button) return;
  const href = button.dataset.href;
  docara.example.log('navigate', { href, text: button.textContent.trim() });
  if (href.startsWith('ftp:')) {
    console.warn('浏览器不支持打开 ftp: 链接');
  } else {
    console.log('已取消跳转：', href);
  }
});
```
:::

使用以下示例参数启用日志：

~~~markdown
:::example {label="链接" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('已取消跳转：', href);
```
:::
~~~

- `log` 接受以空格分隔的事件名称，例如 `log="click sf-button-press"`。Docara 在示例根节点上先于示例本身监听事件，因此即使示例阻止了传播，事件也会被记录。每条记录包含时间、事件名称以及 `event.detail` 中最多四个字段，过长的值用省略号截断。对于 `click` 等没有自定义数据的事件，日志显示触发事件的元素及其文字。
- `log_console=true` 添加“控制台”选项卡，显示示例的 `console.log`、`console.info`、`console.warn` 和 `console.error` 输出，以及未处理的错误。警告和错误以颜色区分。单独使用该参数也能启用日志。
- `log_open=false` 使日志在打开时保持折叠。
- 要从示例代码写入自定义记录，可调用 `docara.example.log('submit', { plan: 'pro' })`，传入名称和可选的数据。所有已启用日志的示例都可以使用这个方法。

新记录显示在顶部，选项卡上的计数器显示记录数量，最多保留最近 200 条。垃圾桶按钮清空当前选项卡，箭头按钮折叠日志。隔离框架、内嵌示例和设备宽度预览均支持日志。

内嵌示例同样支持日志，例如默认折叠：

:::example {label="内嵌示例" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">点击</span></button>
```
:::

添加自定义脚本会使示例在隔离框架中运行，因此内嵌示例的“控制台”选项卡显示整页的控制台消息。在设备宽度预览中，内嵌示例会在框架中打开，此时日志只收集示例自身的控制台消息。

事件名称无效、重复或超过 16 个都会导致构建停止，并报告 `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`。若指定 `log_open` 却既未设置 `log` 也未设置 `log_console=true`，则报告 `MARKDOWN_EXAMPLE_LOG_REQUIRED`。日志界面的文字来自 `lang.json` 中的 `examples.log_*`。

### 示例独立主题

默认情况下，示例沿用读者为整个站点选择的主题，示例中的主题切换器不生效。要演示主题切换器，请添加 `theme_switch=true`，这样切换只对示例框架生效：

:::example {label="主题切换器" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">主题仅在此框架内切换。</p>
</div>
```
:::

- 示例始终在隔离框架中打开，并采用页面当前的主题。在读者于示例内选择主题之前，框架会跟随页面主题。
- Framework 的切换器（`sf-button-group theme-switch`、`sf-theme-button` 按钮及 `SF.Loader.setTheme()`）在框架内生效。页面主题和站点设置中的偏好保持不变，示例内的选择只在当前会话有效。重新加载后，示例再次采用页面主题。
- 同时使用 `preview=inline` 和 `theme_switch=true` 会停止构建并报告 `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`，因为内嵌切换器会影响整个站点。无效的参数值会触发 `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`。

### 项目共享示例

如果多页或多个语言版本需要同一个示例，可将示例集中保存在项目根目录的 `examples/` 文件夹中：

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

`index.html` 为必需文件，其余文件按需提供。目录的相对路径即示例标识符：

```markdown
:::example {id="utilities/animation-duration" label="结果"}
:::
```

Docara 只显示已有文件对应的选项卡，并根据 `base_url` 发布所需文件。修改共享示例后应进行完整构建。单页构建会中止，以免其他页面继续使用旧版示例。

将译文放在基础文件旁，例如添加 `index.zh-Hans.html`，并按需添加 `index.zh-Hans.css` 和 `index.zh-Hans.js`。语言代码须与 `docara.json` 中 `locales` 声明的值一致。无论是预览还是代码标签页，Docara 都会按页面语言逐个选择文件；某个文件没有对应的语言版本时，就使用同类型的基础文件。所有语言共用同一个 `id` 和同一个 `assets/` 目录。即使已有译文，也必须提供基础文件 `index.html`。使用未声明的语言代码会触发 `PROJECT_EXAMPLE_FILE_FORBIDDEN`，导致构建停止。

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.zh-Hans.html
      index.css
```

使用相对路径引用 `assets/` 中的文件，例如 `assets/photo.svg`。在隔离框架中，该路径指向已发布的示例目录。对于内嵌示例，Docara 会重写属性中对示例资源的引用，包括智能组件属性的 JSON 值中的路径，因此显示图片无需指定 `preview=sandbox`。普通文字以及未对应示例 `assets/` 文件的路径保持原样。

### 示例中的图片

SIMAI 文档采用以下配图规则（D22），其他站点也可参考。图片由脚本生成，Docara 本身不负责绘图或校验此规则。SIMAI 示例和文档页面使用同一脚本绘制的扁平 SVG，颜色取自锁定的 SIMAI Framework 版本组合中的静态色板（`distr/core/css/core.css` 中以 `--sf-<色相>-<色调>` 命名的变量）。图片可在浅色和深色主题中共用。请避免照片、图库素材、外部图片服务及手工选色。

- **图集。** 地点、商品、无面部特征的人像、文档与屏幕、封面共五组，每组八张。另有一幅色彩习作用于滤镜、模糊和玻璃效果示例。
- **画幅。** 支持 1:1、4:3、3:4、3:2、2:3 和 16:9。主体位于画面中间三分之一的位置，长边为 1200 像素。
- **命名。** 格式为 `<图集>-<序号>-<画幅>.svg`，例如 `place-03-16x9.svg`。带角标的版本（如 `place-03-16x9-label.svg`）标注序号和画幅，仅用于展示次序、比例或裁切效果的示例，如图库、轮播和图片字段。
- **替代文本。** `alt` 使用清单中以当前页面语言书写的简短描述。装饰性封面使用空 `alt`，头像使用人物姓名。

SIMAI 文档站点将脚本、图片和 `manifest.json` 保存在站点的 `assets/illustrations/` 中。Docara 只发布示例自身的目录，因此需要运行 `node assets/illustrations/generate.mjs sync` 将图片复制到各示例的 `assets/` 中。站点检查包含 `sync --check`：副本与原图不同、资源不再使用或示例中存在位图时，检查会失败。更新锁定的 Framework 版本组合后，运行不带参数的 `generate.mjs` 重新绘制图片。

### 整页示例

只有查看完整页面才能看到页眉、菜单、布局区域和章节设置的实际组合效果。单独构建页面，将其地址填入 `src`，并在示例区块中列出页面源文件。每个三级标题 `###` 都生成一个选项卡，其下通过[文件代码区块](../../code-and-data/code-from-file/)读取真实文件：

~~~markdown
::::example {src="/zh-hans/demonstrator-results/region-header/" label="结果"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### 页面 Markdown

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- 外层区块以四个冒号打开，从而允许内部的代码区块以三个冒号关闭。
- `src` 为站点根目录下的路径，不包含域名。不能使用外部地址。
- 区块中只允许三级标题 `###` 与 `:::code` 区块。展示的代码始终来自构建页面所用的文件。
- 在文章中，页面以 1280 像素的桌面宽度渲染，并缩小显示以适应正文栏。点击设备宽度预览按钮，就可以全屏查看桌面、平板或手机实际宽度下的页面。
- `src` 不能与 `id`、`preview`、日志参数（`log`、`log_console`、`log_open`）或 `theme_switch` 合用，展示的页面独立运行。

完整示例见[带操作按钮的页眉](/zh-hans/examples/region-header/)。

### 预览方式

`preview` 决定示例效果的显示位置：

- `auto`：Docara 在构建时决定。Markdown 和无自定义样式或脚本的安全 HTML 直接嵌入页面，其他内容在隔离框架中打开。
- `inline`：直接嵌入页面。若示例需要隔离，构建会中止并显示原因。
- `sandbox`：在隔离框架中显示，适用于需要自定义样式、脚本或独立运行环境的场景。

如果标记使用响应式工具类（`sm:`、`md:`、`lg:`、`cq-md:` 等），`auto` 会选择隔离框架。这些工具类依赖视口宽度；在内嵌示例中，它们感知的是整个文档页面的宽度。

:::example {label="响应式卡片" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>商品卡片</strong>
  <span>在手机上，价格和操作按钮的位置会改变。</span>
  <button type="button">加入购物车</button>
</article>
```
```css
.adaptive-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid currentColor;
  border-radius: 1rem;
}

.adaptive-card button {
  grid-column: 2;
  grid-row: 1 / span 2;
}

@media (max-width: 600px) {
  .adaptive-card {
    grid-template-columns: 1fr;
  }

  .adaptive-card button {
    grid-column: 1;
    grid-row: auto;
  }
}
```
:::

选定的预览方式及其原因会写入 `build_<environment>.docara/examples.json`，也可通过 `inspect page` 查看。

### 可内嵌到页面的内容

内嵌示例的行为与实际页面一致，下拉列表和工具提示会浮在文档上方。文档的正文样式不会影响示例。标记所用的 Framework 组件会自动加载。

内嵌 HTML 支持以下内容：

- 除 `data-docara-*` 以外的 `data-*` 属性；值不能以 `javascript:`、`vbscript:` 或 `data:` 开头。
- 使用 kebab-case 的 `id`，至少有一个连字符，并且不能以 `docara-` 开头。
- `slot` 属性，值为简单的 kebab-case 名称。
- 不含 `action`、`method`、`target`、`enctype` 和 `name` 的 `form` 元素，Docara 会阻止此类表单提交。
- 对于 `sf-*` 智能元素，可以使用锁定的 Framework 版本为该标签声明的属性。

含有 `on*`、`href`、`src`、`srcdoc`、`style`、`action`、`formaction`、`form`、`autofocus` 或 `contenteditable` 属性的示例始终在隔离框架中运行。含有 `script`、`style`、`link`、`iframe`、`a`、`img` 等许可列表之外元素的示例也同样处理。

内嵌示例与整个页面共享 `id` 命名空间。若某个 `id` 与另一个示例或页面外壳中的元素重复，构建会停止并报告 `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE`。请修改 `id` 或设置 `preview=sandbox`。

### 框架中不可用的功能

示例框架与站点相互隔离：它的文档没有自己的地址（不透明来源）。因此在框架中：

- 没有 `localStorage`、`sessionStorage`、Cookie 和 IndexedDB：使用它们不会保存任何内容，或者会报错；
- 带地址的 `history.replaceState()` 和 `history.pushState()` 会报错，即使只有一个 `#锚点`：示例不会改变页面地址；
- 表单会触发 `submit` 事件，但提交本身不会发送到任何地方：请在示例的脚本中处理该事件。

请把示例的状态保存在内存中，例如脚本变量里。页面重新加载后，示例会从头开始。

## 状态

### 在不同设备宽度下预览

点击示例顶部的设备按钮即可全屏预览。桌面宽度为 1280 像素（若屏幕更窄则取屏幕宽度），平板为 768 像素，手机为 390 像素。隔离框架的实际宽度随之改变，因此响应式规则与独立窗口中相同。内嵌示例只在打开预览时加载框架，在加载完成前仍显示原始效果。点击退出按钮或按 Escape 可返回原处。

### 长行折行

在源代码选项卡中，可点击按钮切换长行的自动折行。此设置只改变显示效果，复制的内容保持原样。页面中所有示例和代码区块共用这一偏好，浏览器会记住选择。

可以在站点、章节或页面的设置中关闭这两个按钮：

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

也可为单个区块设置 `:::example {fullscreen=false wrap=false}`。

### 只显示结果

首页或落地页通常只需展示实际效果。设置 `sources=false` 后将隐藏源代码选项卡和折行按钮，仅向读者展示结果。区块内的源代码仍用于生成示例，设备宽度预览按钮也会保留。

:::example {label=结果 sources=false}
```markdown
**完成。** 站点已完成构建并通过检查。
```
:::

此区块的源代码如下：

~~~markdown
:::example {label=结果 sources=false}
```markdown
**完成。** 站点已完成构建并通过检查。
```
:::
~~~

使用 `sources=false` 的整页示例可以省略源文件列表，写入 `:::example {src="/zh-hans/start/" sources=false}` 后，在下一行使用 `:::` 关闭区块即可。

### 占满页面宽度

在落地页（`"preset": "landing"`）中，`layout=wide` 会将示例扩展至窗口两侧，可作为通栏背景。在普通文档页面中，示例仍位于正文栏内。这种方式适合在首页或落地页展示作品，与 `sources=false` 合用可仅显示结果：`:::example {layout=wide sources=false}`。

### 桌面宽度示例

站点页眉、菜单栏和页面布局通常针对宽屏设计。`viewport=desktop` 以实际的 1280 像素宽度显示示例，保持原有比例。在宽于 512 像素的栏中，可横向滚动框架，边缘阴影提示还有内容，上方显示“1280 · 100% · 横向滚动”。在不足 512 像素的栏中（如手机上），示例会适应栏宽。设备预览按所选设备宽度显示，无需横向滚动。

:::example {viewport=desktop label="站点导航栏：桌面端显示完整菜单"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>产品</span><span>文档</span><span>价格</span><span>博客</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">登录</span>
</div>
<p class="m-top-1">当屏幕宽度不足 768 像素时，菜单折叠为一个按钮。</p>
```
:::

桌面宽度示例始终在隔离框架中打开。需要手动指定此模式，Docara 不会自动识别宽屏示例。

### 平板宽度示例

`viewport=tablet` 对平板做同样的处理：示例以 768 px 宽显示，与设备预览中的“平板”选项相同。在窄于 768 px 但宽于 512 px 的栏中，框架可横向滚动，示例上方显示“768 · 100% · 可滚动”。在 768 px 及以上的栏中，示例以 768 px 宽显示，无需滚动。在窄于 512 px 的栏中以及在设备预览中，它的行为与桌面宽度示例相同。

:::example {viewport=tablet label="卡片：在平板上照片与文字并排"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  手机：照片在文字上方。
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>照片</strong>
  <span>平板：从 704 px 起照片与文字并排。</span>
</div>
```
:::

此类示例同样始终使用隔离框架。

### 框架内滚动

示例框架通常随内容增高。`scroll=true` 与 `height` 一起使用时则相反：框架保持正好 `height` 像素高，示例页面在框架内滚动，就像在这个高度的屏幕上一样。可用来展示长页面、固定页眉或“回到顶部”按钮。

:::example {height=320 scroll=true label="长页面：页眉保持在顶部"}
```html
<header class="demo-head">Docara · 指南</header>
<main>
  <h2>长页面</h2>
</main>
<button type="button" class="demo-top" hidden>回到顶部</button>
```
```css
.demo-head {
  position: sticky;
  top: 0;
  padding: 0.75rem 1rem;
  background: var(--sf-surface-container);
  font-weight: 600;
}

main {
  padding: 0 1rem 1rem;
}

.demo-top {
  position: fixed;
  inset-inline-end: 1rem;
  bottom: 1rem;
}
```
```javascript
const main = document.querySelector('main');
for (let index = 1; index <= 12; index++) {
  const paragraph = document.createElement('p');
  paragraph.textContent = `第 ${index} 节。在框架内滚动页面：页眉保持在顶部。`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height` 为必填项：缺少时构建会以 `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` 停止。高度范围与不滚动时相同，为 32 到 4000 px。为读者记住的高度不适用于此类示例。
- 鼠标滚轮会先滚动示例页面，直到它无法继续滚动；之后滚动文档。
- 此类示例始终在隔离框架中打开，Markdown 示例也是如此；`scroll=true` 与 `preview=inline` 同时使用时，构建会以 `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` 停止。
- 在设备预览中，框架占满窗口高度，示例页面仍在框架内滚动。`viewport=tablet` 和 `viewport=desktop` 决定宽度，可以与 `scroll=true` 组合；`wrap` 只影响源代码。
- 整页示例（`src`）有自己的缩放比例，不能与 `scroll` 组合：构建会以 `MARKDOWN_EXAMPLE_SRC_CONFLICT` 停止。

### 加载

隔离框架在距离视口 600 像素时开始加载。隐藏选项卡内的框架等待读者打开选项卡后再加载，因此首屏以外的示例不会拖慢页面的初次加载。框架沿用页面的主题、书写方向、字体和颜色令牌，与周围文档保持一致。

## 无障碍

- 使用方向键切换示例选项卡。按 Tab 将焦点移至复制、折行和设备宽度预览按钮。
- 框架及其选项卡使用 `label` 作为名称，请填写能说明示例内容的标签。
- 可横向滚动的桌面示例框架可以获取焦点，并标记为“宽 1280 像素的示例，可横向滚动”。按左右方向键即可滚动。
- 设备宽度预览是一个对话框。打开后焦点保持在框内，按 Escape 关闭并将焦点返回触发按钮。
- 示例日志是标记为“示例日志”的区域。方向键可切换选项卡，屏幕阅读器按日志条目播报记录，折叠按钮会声明当前是否展开。

## 参数

<!-- docara:component-parameters:start -->

| 参数 | 可选值 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `id` | 字符串 | — | 项目 `examples/` 目录中的共享示例标识符。 |
| `src` | 字符串 | — | 本站已构建页面的地址，用于展示整页示例。可在区块内按选项卡列出页面源文件。 |
| `label` | 字符串 | `Example` | 示例下方的说明。省略时不显示说明，框架名为“示例”。 |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | 结果的显示位置：`auto` 根据内容选择，`inline` 直接嵌入页面，`sandbox` 在隔离窗口中打开。 |
| `fullscreen` | `true`, `false` | — | 控制用于预览桌面、平板和手机宽度的按钮。 |
| `wrap` | `true`, `false` | — | 控制源代码长行折行按钮。 |
| `sources` | `true`, `false` | `true` | 控制源代码选项卡，`false` 表示只显示结果。 |
| `layout` | `column`, `wide` | `column` | 示例宽度：`column` 适应正文栏，`wide` 在落地页上延伸至窗口两侧。 |
| `viewport` | `column`, `desktop` | `column` | 目标视口：`column` 适应正文栏；`desktop` 使用 1280 像素宽的桌面视口，允许横向滚动。在不足 512 像素的栏中，示例适应栏宽。 |
| `height` | 整数 | — | 独立框架加载期间的预留高度，以像素为单位，范围为 32–4000，可避免初次打开时发生布局跳动。示例渲染后，框架会调整为实际高度，站点会为读者记住该高度，供下次打开时使用。 请在这里预留高度，不要给示例的 `html` 或 `body` 设置 `min-height`：框架的高度跟随内容，因此会重置它们。 |
| `scroll` | `true`, `false` | `false` | 框架内滚动：为 `true` 时，框架保持 `height` 的高度，示例页面在框架内滚动，就像在这个高度的屏幕上一样。缺少 `height` 时，构建会以 `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` 停止。在设备预览中，框架占满窗口高度。 |
| `log` | 字符串 | — | 启用示例日志并在根节点监听事件，名称以空格分隔，例如 `"click sf-button-press"`。 |
| `log_console` | `true`, `false` | `false` | 在日志中添加“控制台”选项卡，记录示例的 `console.log`、`info`、`warn` 和 `error`。单独使用也可启用日志。 |
| `log_open` | `true`, `false` | `true` | 日志是否默认展开。`false` 表示默认折叠。 |
| `theme_switch` | `true`, `false` | `false` | 示例是否独立切换主题。设为 `true` 时，切换器只改变框架内的主题。 |

<!-- docara:component-parameters:end -->

## 另请参阅

- [代码](../../code-and-data/code/)
- [引用文件代码](../../code-and-data/code-from-file/)
- [站点、章节与页面](/zh-hans/settings/levels-and-inheritance/)：`examples.fullscreen` 与 `examples.wrap` 的继承规则
