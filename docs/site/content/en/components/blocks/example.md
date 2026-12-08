---
description: "How to show an interactive example: the finished result next to the source code, checks at desktop, tablet and phone widths, copying the call."
---

# Interactive example

The block shows the finished result and its source side by side. The reader
switches tabs, checks the behaviour at different screen widths and copies
the exact call.

## Example

:::example
```markdown
:badge[Done]{variant=main scheme=success size=1/2}
```
:::

## Markup

~~~markdown
:::example {label="Result name"}
```markdown
:badge[Done]{variant=main scheme=success}
```
:::
~~~

- Inside is the example source in a code block: one `markdown` block or an
  `html` block with optional `css` and `javascript`.
- `label` is the caption under the example, as under a picture: small
  muted text that wraps when long. The first tab is always called
  "Example" (the `examples.example` string from `lang.json`), so the code
  tabs stay in view. Without `label` there is no caption.
- Instead of the source you can refer to a shared project example:
  `id="…"`. You cannot mix the two ways.
- To show a whole site page and the files it is built from, give its
  address in `src`. See "Whole-page example" for details.

## Variants

### HTML, CSS and JavaScript

For a small self-contained interface, combine HTML with optional CSS and
JavaScript. Such an example runs in an isolated frame and cannot see the
documentation page.

:::example {label="Interactive example"}
```html
<button class="example-button" type="button">Press</button>
<output class="example-result">Ready</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = 'Done';
});
```
:::

### Example log

An example can show a log under it: the events that happen in the example
and its console. The reader presses the buttons and sees at once what the
example reports, without developer tools. The log is part of the example's
frame, not of its content; by default there is none.

:::example {label="Links" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/en/start/"><span class="sf-button-text-container">Guide</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#parameters"><span class="sf-button-text-container">Reference</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">Write to us</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">Not a link</span></button>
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
    console.warn('The browser does not open the ftp: scheme');
  } else {
    console.log('Navigation cancelled:', href);
  }
});
```
:::

The log is turned on with the example's parameters:

~~~markdown
:::example {label="Links" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('Navigation cancelled:', href);
```
:::
~~~

- `log` lists event names separated by spaces, for example
  `log="click sf-button-press"`. Docara listens for them on the example's
  root before the example does, so the log also gets events the example
  stops. A row shows the time, the event name and short data: up to four
  fields of `event.detail`, long values cut with an ellipsis. For an event
  without data of its own, such as `click`, the row shows the element and
  its text instead.
- `log_console=true` adds the "Console" tab: the example's `console.log`,
  `console.info`, `console.warn` and `console.error` and its uncaught
  errors. Warnings and errors are coloured. This parameter turns the log on
  even without `log`.
- `log_open=false` opens the log collapsed.
- A line of the example's own from its code:
  `docara.example.log('submit', { plan: 'pro' })` — a name and optional
  data. The call is available in the code of any example with a log.

New rows appear at the top, and the counter on a tab shows how many there
are (the last 200 are kept). The trash button clears the open tab, the arrow
collapses the log. The log works in an isolated frame, in an inline example
and in the check at different widths.

An inline example can keep a log too — for example, collapsed until the
reader looks:

:::example {label="Inline example" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">Press</span></button>
```
:::

An inline example runs no scripts of its own: a script moves the example
into an isolated frame. That is why the "Console" tab of an inline example
shows the console of the whole page, not only of the example. In the check
at different widths an inline example opens in a frame, and there the log
gets the console of the example itself.

An invalid or repeated event name, or more than 16 names, stops the build
with `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`; `log_open` without
`log` and `log_console=true` stops it with `MARKDOWN_EXAMPLE_LOG_REQUIRED`.
The log's captions come from `lang.json` (the `examples.log_*` strings).

### The example's own theme

An example is usually shown in the page's theme, and theme switches inside
an example do not work: the reader chooses the theme for the whole site. To
show a theme switch itself, add `theme_switch=true`: the theme then changes
only inside the example's frame:

:::example {label="Theme switch" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">The theme changes only in this frame.</p>
</div>
```
:::

- The example always opens in an isolated frame and starts in the page's
  theme. Until the reader chooses a theme in the example itself, the frame
  follows the page's theme.
- Framework switches (`sf-button-group theme-switch`, `sf-theme-button`
  buttons, `SF.Loader.setTheme()`) work inside the frame. The page's theme
  and the reader's choice in the site settings do not change, and the choice
  made in the example is saved nowhere: after a reload the example is in the
  page's theme again.
- `preview=inline` with `theme_switch=true` stops the build with
  `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`: on the page the switch would change
  the theme of the whole site. An invalid value stops it with
  `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID`.

### Shared example from the project

If an example is needed on several pages or in all languages, keep it once
in the root `examples/` folder:

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

`index.html` is required, the rest as needed. The folder path becomes the
identifier:

```markdown
:::example {id="utilities/animation-duration" label="Result"}
:::
```

Docara shows only the tabs that exist and publishes the needed files with
`base_url` taken into account. After changing a shared example, run a full
build: a targeted build stops so that it does not leave other pages with
the old version.

If the example's text needs a translation, put a language file beside the
base file: `index.en.html`, and if needed `index.en.css` and `index.en.js`.
The language code comes from `locales` in `docara.json`. A page in that
language takes the language file, and where there is none, the base
`index.html`, `index.css` or `index.js`; this applies both to the result and
to the code tabs. The `id` is the same for all languages, and the `assets/`
folder is shared. The base `index.html` is required with language files
too; a file with a language code that is not in `locales` stops the build
with the error `PROJECT_EXAMPLE_FILE_FORBIDDEN`.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.en.html
      index.css
```

Give files from `assets/` as a relative path: `assets/photo.svg`. In a frame
such a path leads to the example's published folder. In an inline example
Docara rewrites the paths to its files in attributes, including inside the
JSON value of a Smart attribute, to the address of that folder, so
`preview=sandbox` is not needed for pictures. Text and paths to files that
are not in the example's `assets/` stay as written.

### Pictures in examples

This is a SIMAI documentation rule (D22). Docara does not check it and does
not draw the pictures, but it works as a model for other sites too. Pictures
in examples and on SIMAI documentation pages are flat SVG drawn by one
script from the static palette of the pinned SIMAI Framework pair
(`--sf-<hue>-<tone>` from `distr/core/css/core.css`). Photos, stock images,
external image services and hand-picked colours are not used. One file
serves both the light and the dark theme.

- **Sets.** Five sets of eight pictures: places, products, people without
  facial features, documents and screens, covers. Separately, one colour
  study for examples with filters, blur and glass.
- **Shapes.** 1:1, 4:3, 3:4, 3:2, 2:3 and 16:9; the subject sits in the
  middle third of the frame; the long side is 1200 px.
- **Names.** `<set>-<nn>-<shape>.svg`, for example `place-03-16x9.svg`. A
  variant with the number and shape in the corner (`place-03-16x9-label.svg`)
  is used only where the example shows order, shape or cropping: a gallery,
  a slider, an image field.
- **Alt text.** `alt` is a short sentence from the manifest in the page
  language. Decorative covers have an empty `alt`; an avatar's `alt` is the
  person's name.

On SIMAI documentation sites the script, the pictures and `manifest.json`
live in the site's `assets/illustrations/`. Docara publishes only the
example's own folder, so `node assets/illustrations/generate.mjs sync`
copies the needed pictures into each example's `assets/`, and
`sync --check` is part of the site checks: it fails if a copy differs, is
no longer used, or an example has a raster picture. After every update of
the pinned Framework pair the pictures are redrawn: `generate.mjs` with no
arguments.

### Whole-page example

The header, menu, layout regions and section settings are visible only on a
whole page. Build such a page separately and show it in an example: give its
address in `src`, and inside the block list the files it is built from. Each
`###` heading becomes a tab, and under it goes a
[code from a file](../../code-and-data/code-from-file/) block that reads the real file:

~~~markdown
::::example {src="/en/demonstrator-results/region-header/" label="Result"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### Page Markdown

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- The outer block opens with four colons so that the nested code blocks
  close with their own three.
- `src` is a path from the site root, without a domain. Foreign addresses
  are not accepted.
- Inside the block go only `###` headings and `:::code` blocks. The code
  always matches the files the page is built from.
- In the article the page is shown as a 1280 px desktop screen, scaled down
  to the column width. The width check button opens it full screen at the
  real width of a desktop, tablet or phone.
- `id`, `preview`, the log (`log`, `log_console`, `log_open`) and
  `theme_switch` do not combine with `src`: the page shown lives a life of
  its own.

A ready sample is [Header with an action button](/en/examples/region-header/).

### Display mode

`preview` picks where the result is shown:

- `auto` — Docara decides at build time: Markdown and safe HTML without its
  own styles and scripts are embedded right into the page, the rest opens in
  an isolated frame;
- `inline` — right in the page. If the example needs isolation, the build
  stops with a clear error;
- `sandbox` — in an isolated frame, when your own styles, scripts or an
  independent environment matter.

With `auto`, markup with responsive utilities (`sm:`, `md:`, `lg:`,
`cq-md:` …) opens in a frame: such utilities depend on the window width,
and an embedded example would see only the page width.

:::example {label="Responsive card" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>Product card</strong>
  <span>The price and the action change places on a phone.</span>
  <button type="button">Add to cart</button>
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

The chosen mode and its reason are recorded in
`build_<environment>.docara/examples.json` and are visible through
`inspect page`.

### What is embedded into the page

An embedded example looks the same as on a real page: dropdowns and
tooltips open over the documentation. The documentation's text styles do
not affect it. The Framework components that the markup uses are loaded
automatically.

Embedded HTML allows:

- `data-*` attributes, except `data-docara-*`; the value cannot start with
  the `javascript:`, `vbscript:` or `data:` schemes;
- an `id` in kebab-case with at least one hyphen, not starting with
  `docara-`;
- a `slot` attribute with a simple kebab-case value;
- a `form` element without `action`, `method`, `target`, `enctype` and
  `name`: Docara cancels the submission of such a form;
- on `sf-*` Smart elements, the attributes that the pinned Framework version
  declares for that tag.

The `on*`, `href`, `src`, `srcdoc`, `style`, `action`, `formaction`, `form`,
`autofocus` and `contenteditable` attributes are never embedded, nor are the
`script`, `style`, `link`, `iframe`, `a`, `img` elements and others outside
the list. Such an example stays in a frame.

The `id` of an embedded example lives in the page's shared namespace. A
clash with another example or a shell element stops the build with the
error `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE`. Rename the `id` or set
`preview=sandbox`.

### What the frame cannot use

The example frame is isolated from the site: its document has no address of
its own (an opaque origin). So inside the frame:

- there is no `localStorage`, `sessionStorage`, cookies or IndexedDB: using
  them saves nothing or throws an error;
- `history.replaceState()` and `history.pushState()` with an address, even
  a bare `#anchor`, throw an error: the example does not change the page
  address;
- forms fire the `submit` event, but the submission itself goes nowhere —
  handle the event in the example's script.

Keep the example's state in memory, for example in script variables. After
the page reloads, the example starts over.

## States

### Checking at different widths

The button with devices in the example header opens it full screen with a
choice of width: desktop is 1280 px or the screen width if it is narrower,
tablet is 768 px, phone is 390 px. The real width of the isolated frame
changes, so responsive rules fire the same way as in a separate window. For
an embedded example the frame loads only when the check opens, and the
regular result is shown until it is ready. The exit button and Escape
return the example to its place.

### Wrapping long lines

On the source tab, a button turns on visual wrapping of long lines. The
source text and copying do not change. The choice is shared by all examples
and code blocks on the page and is saved in the browser.

Both buttons can be turned off for a site, a section or a page:

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

or for one block: `:::example {fullscreen=false wrap=false}`.

### Result only

On a home page or a landing page the code next to an example is usually not
needed. `sources=false` removes the source tabs and the line-wrap button, so
the reader sees only the result. The source stays in the block and the result
is still built from it. The width-check button stays.

:::example {label=Result sources=false}
```markdown
**Done.** The site is built and checked.
```
:::

The source of this block:

~~~markdown
:::example {label=Result sources=false}
```markdown
**Done.** The site is built and checked.
```
:::
~~~

A whole-page example with `sources=false` does not need to list the page's
files: `:::example {src="/en/start/" sources=false}` with `:::` on the next
line.

### Full page width

On a landing page (`"preset": "landing"`), `layout=wide` stretches the
example from edge to edge of the window, like a full-width surface. On a
documentation page the example stays in the text column. Use it for a showcase on a home page or a
landing page; with `sources=false` only the result remains:
`:::example {layout=wide sources=false}`.

### Desktop example

A site header, a menu row or a page layout is made for a wide screen.
`viewport=desktop` shows such an example at its own width, 1280 px, without
scaling it down. In a column wider than 512 px the frame scrolls sideways, a
fade at an edge shows there is more, and the head reads "1280 · 100 % ·
scroll". In a column narrower than 512 px, on a phone, the example takes the
column's width. The device preview shows it without scrolling, at the chosen
device's width.

:::example {viewport=desktop label="Site row: on a desktop the whole menu shows"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>Products</span><span>Documentation</span><span>Pricing</span><span>Blog</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">Sign in</span>
</div>
<p class="m-top-1">Below 768 px the menu folds into one button.</p>
```
:::

Such an example always gets an isolated frame. Docara does not detect wide
examples on its own: mark them yourself.

### Tablet example

`viewport=tablet` does the same for a tablet: the example shows 768 px wide,
like the Tablet choice in the device preview. In a column narrower than
768 px but wider than 512 px, the frame scrolls sideways and the line above
the example reads "768 · 100 % · scroll". In a column of 768 px or more, the
example shows 768 wide without scrolling. In a column narrower than 512 px
and in the device preview it behaves like a desktop example.

:::example {viewport=tablet label="Card: on a tablet the photo sits beside the text"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  Phone: the photo above the text.
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>Photo</strong>
  <span>Tablet: the photo beside the text, from 704 px.</span>
</div>
```
:::

Such an example always gets an isolated frame too.

### Scrolling inside the frame

An example frame normally grows with its content. `scroll=true` together
with `height` works the other way: the frame keeps exactly `height` pixels,
and the example's page scrolls inside it, as on a screen of that height. Use
it to show a long page, a sticky header or a back-to-top button.

:::example {height=320 scroll=true label="Long page: the header stays on top"}
```html
<header class="demo-head">Docara · Guide</header>
<main>
  <h2>A long page</h2>
</main>
<button type="button" class="demo-top" hidden>Back to top</button>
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
  paragraph.textContent = `Section ${index}. Scroll the page inside the frame: the header stays on top.`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height` is required: without it the build stops with
  `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. The height is 32 to 4000 px, as
  without scrolling. A height remembered for the reader does not apply to
  such an example.
- The mouse wheel scrolls the example's page while it can still scroll;
  after that the documentation scrolls.
- The example always opens in an isolated frame, a Markdown example too;
  `preview=inline` with `scroll=true` stops the build with
  `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`.
- In the device preview the frame takes the window's full height, and the
  example's page still scrolls inside. `viewport=tablet` and
  `viewport=desktop` set the width and combine with `scroll=true`; `wrap`
  only concerns the source code.
- A whole-page example (`src`) has its own scale, and `scroll` does not
  combine with it: the build stops with `MARKDOWN_EXAMPLE_SRC_CONFLICT`.

### Loading

An isolated frame loads when it comes close to the screen (within 600 px),
and a frame in a hidden tab waits until the tab is opened. Examples below
the first screen do not slow down the page load. The frame gets the page's
theme, writing direction, fonts and colour tokens, so it looks like the
surrounding documentation.

## Accessibility

- The example tabs switch with the arrow keys; Tab moves focus to the copy,
  wrap and width check buttons.
- The example frame and its tabs are named by the `label` caption: give a clear caption.
- The scrolling frame of a desktop example takes focus and is named
  "Example 1280 px wide, scrolls sideways"; the left and right arrows
  scroll it.
- The width check mode is a dialog: focus stays inside it, Escape closes it
  and returns focus to the button.
- The example log is a region captioned "Example log". Its tabs switch with
  the arrow keys, a screen reader announces its rows as a log, and the
  collapse button tells whether the log is expanded.

## Parameters

<!-- docara:component-parameters:start -->

| Parameter | Values | Default | Sets |
| --- | --- | --- | --- |
| `id` | string | — | The identifier of a shared example from the project's `examples/` folder. |
| `src` | string | — | The address of a built page of this site that the example shows whole; the page's files are listed as tabs inside the block. |
| `label` | string | `Example` | The caption under the example. Without it there is no caption and the frame is called "Example". |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | How to show the result: `auto` chooses by content, `inline` shows it right on the page, `sandbox` in an isolated window. |
| `fullscreen` | `true`, `false` | — | The button for checking at desktop, tablet and phone widths. |
| `wrap` | `true`, `false` | — | The button for wrapping long lines in the source code. |
| `sources` | `true`, `false` | `true` | The source code tabs; `false` shows only the result. |
| `layout` | `column`, `wide` | `column` | The example's width: `column` follows the text column, `wide` spans the window edge to edge on a landing page. |
| `viewport` | `column`, `tablet`, `desktop` | `column` | The screen the example is made for: `column` is the text column, `tablet` a 768-wide tablet, `desktop` a 1280-wide desktop. Such an example keeps its width and scrolls sideways; in a column narrower than 512 it takes the column's width. |
| `height` | integer | — | The example frame's height in pixels (32 to 4000) while the example loads, so the page does not jump on a first visit. Once the example has drawn, the frame takes its real height, and the site remembers it for the reader's next visits. Applies to examples in their own frame. Reserve height here, not with `min-height` on the example's `html` or `body`: the frame clears those, because its height follows its content. |
| `scroll` | `true`, `false` | `false` | Scrolling inside the frame: with `true` the frame keeps the `height` and the example's page scrolls in it, as on a screen of that height. Without `height` the build stops with `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`. In the device preview the frame takes the window's full height. |
| `log` | string | — | The example log: event names separated by spaces that are recorded from the example's root, for example `"click sf-button-press"`. |
| `log_console` | `true`, `false` | `false` | The "Console" tab in the log: the example's `console.log`, `info`, `warn` and `error`. Turns the log on even without `log`. |
| `log_open` | `true`, `false` | `true` | Whether the log opens expanded; `false` opens it collapsed. |
| `theme_switch` | `true`, `false` | `false` | The example's own theme: with `true` a theme switch in the example changes the theme only in its frame, not on the page. |

<!-- docara:component-parameters:end -->

## See also

- [Code](../../code-and-data/code/)
- [Code from a file](../../code-and-data/code-from-file/)
- [Site, section and page](/en/settings/levels-and-inheritance/) — inheritance of `examples.fullscreen` and `examples.wrap`
