/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "2abe37330ca5"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   nameTarget: () => (/* binding */ nameTarget),
/* harmony export */   unlinkNameTip: () => (/* binding */ unlinkNameTip)
/* harmony export */ });
// The name tooltip of the class icon button (owner decision C248,
// 2026-11-16; C160 (1), C224, C48): a .sf-icon-button the page wrote with an
// aria-label and no visible label shows that name as the Framework's tooltip
// by itself, as <sf-button-icon> does -- the same 0.5 s, the neighbours at
// once, keyboard focus at once, a long press on a touch screen, the flip at
// the edge (component.tooltip). It showed nothing: a page wrote fourteen
// lines of sf-tooltip-anchor + data-tooltip, or the browser's title.
//
// Nothing is drawn or fetched before the first hover, keyboard focus or long
// press on such a button, so the first paint is unchanged: then the tooltip
// surface (the tooltip composition, a .sf-tooltip the button names by
// data-tooltip) is made beside the button, the tooltip controller is asked
// for (the Loader's lazy plugin), and the event that woke it is handed over
// once the controller has linked the button.
//
// Left alone: data-tooltip="off" (the page's opt-out) and any data-tooltip of
// the page's own (its own link is stronger); a button with a title, its own
// or a host's around it (the page chose the browser's tooltip, or a component
// wrote its hint there -- the plain theme button, C244; drop the title for
// the Framework's): never a second tooltip; a button
// with visible words; a close button (sf-button-close, C14: it carries no
// name tooltip, as the Smart one does not); a button inside <sf-button-icon>,
// which shows its own; a disabled or hidden one.
const NAME_TIP = 'sf-icon-button-tooltip'; // What draws a glyph, not words: the icon (a ligature is text), the cross,
// an SVG, the loading spinner.

const GLYPHS = '.sf-icon, sf-icon, i, svg, .sf-close, sf-button-close, .sf-icon-button-spinner, [class*="sf-loader"]';
const SKIP_HOSTS = 'sf-button-icon, sf-icon-button, .sf-tooltip-anchor, [aria-hidden="true"], [inert]'; // A title on the button or on a host around it (the theme button writes its
// next-theme hint there, C244) is a tooltip of the page's own: the browser
// would draw it beside ours, so the button is left alone.

function hasTitle(button) {
  for (let node = button; node && node.nodeType === 1; node = node.parentElement) {
    if ((node.getAttribute('title') || '').trim()) return true;
  }

  return false;
} // The surfaces' numbers are counted on the page, not in this file, and under
// a name of their own: every bundle that carries this file has its own copy
// of it (sf-button since C370, the icon buttons), and <sf-button-icon>
// numbers its own tooltips «sf-icon-button-tooltip-N» from 1 too; two
// counters from 1 made a second «sf-icon-button-tooltip-1», and the language
// glyph in the docs header showed the shrunk search's «Поиск ⌘K».


const MADE = Symbol.for('sf.icon-button.name-tooltip.made');

function nextTipId(doc) {
  let id = '';

  do {
    globalThis[MADE] = (globalThis[MADE] || 0) + 1;
    id = `sf-name-tooltip-${globalThis[MADE]}`;
  } while (doc.getElementById(id));

  return id;
}

function tooltipController() {
  return globalThis.SF?.ComponentRegistry?.Tooltip || globalThis.SF?.Loader?.ComponentRegistry?.Tooltip || null;
} // The controller is there: run now; else ask the Loader for it (a lazy
// plugin) and run once it registered -- as <sf-button-icon> does.


function whenTooltipReady(run) {
  if (tooltipController()) {
    run();
    return;
  }

  const loader = globalThis.SF?.Loader;
  loader?.ensurePlugin?.('tooltip');
  if (typeof loader?.ready === 'function') loader.ready('Tooltip', () => run());else globalThis.addEventListener?.('Tooltip:ready', () => run(), {
    once: true
  });
} // Whether the button shows words of its own beside (or instead of) its icon.


function hasVisibleLabel(button) {
  const walker = button.ownerDocument.createTreeWalker(button, NodeFilter.SHOW_TEXT);

  for (let node = walker.nextNode(); node; node = walker.nextNode()) {
    if (!node.data.trim()) continue;
    if (node.parentElement?.closest(GLYPHS)) continue;
    return true;
  }

  return false;
} // What a reader takes from a control's content, roughly: its text, without
// what is hidden from assistive technology (a glyph, a badge's digits) and
// with the visually hidden words that close it (a status, a count's phrase).


function readableName(node) {
  if (node.nodeType === 3) return node.data;
  if (node.nodeType !== 1) return '';
  if (node.getAttribute('aria-hidden') === 'true' || node.hidden || node.localName === 'template') return '';
  if (node.hasAttribute('aria-label')) return ` ${node.getAttribute('aria-label')} `;
  return Array.from(node.childNodes).map(child => readableName(child)).join(' ');
}

function nameOf(button) {
  const own = button.getAttribute('data-sf-shrink-tip') || button.getAttribute('aria-label') || ''; // A marked control with no name of its own (a rail row of sf-menu: an
  // icon, its words out of sight) shows the name read from its content, its
  // status and count words included (group build 21).

  const name = own || (button.matches(MARKED) ? readableName(button) : '');
  return String(name).replace(/\s+/gu, ' ').replace(/\s+([,.;:])/gu, '$1').trim();
} // An sf-button drawn as its glyph by its bar (shrink="icon", data-shrunk;
// owner decision C370): its words are hidden, so it shows its text and keys
// as this tooltip, «Поиск ⌘K» (data-sf-shrink-tip), as an icon button shows
// its name. Whole again, it shows none.


const SHRUNK = 'sf-button[shrink="icon"][data-shrunk="true"] > .sf-button[data-sf-shrink-tip]'; // A control a component draws with no words of its own and marks with
// data-sf-name-tip (a role=button part, not an .sf-icon-button: the phone
// field's country flag, sf-input-country, FS-11) shows its name the same way.
// The value inline-end stands the tooltip beside the control, at its inline
// end, its tail pointing back at it: a vertical rail's rows (sf-menu
// appearance rail, group build 21), as sf-admin-menu's rail tooltips stand
// (arrow inline-start, C320), so the tooltip does not cover the next row.

const MARKED = '[data-sf-name-tip]';
const BESIDE = 'inline-end'; // The button a name tooltip is for, or null.

function nameTarget(node) {
  const marked = node instanceof Element ? node.closest(MARKED) : null;

  if (marked) {
    if (!nameOf(marked) || marked.hasAttribute('data-tooltip') || hasTitle(marked)) return null;
    if (marked.matches(':disabled, [aria-disabled="true"]') || marked.closest('[aria-hidden="true"], [inert]')) return null;
    return marked;
  }

  const shrunk = node instanceof Element ? node.closest(SHRUNK) : null;

  if (shrunk) {
    if (shrunk.hasAttribute('data-tooltip') || hasTitle(shrunk) || shrunk.matches(':disabled, [aria-disabled="true"]')) return null;
    return nameOf(shrunk) ? shrunk : null;
  }

  const button = node instanceof Element ? node.closest('.sf-icon-button') : null;
  if (!button || !nameOf(button)) return null;
  if (!(button.localName === 'button' || button.localName === 'a' && button.hasAttribute('href') || button.getAttribute('role') === 'button')) return null;
  if (button.hasAttribute('data-tooltip') || hasTitle(button)) return null;
  if (button.matches('.sf-button-close, .sf-icon-button--close, :disabled, [aria-disabled="true"]')) return null;
  if (button.parentElement?.closest(SKIP_HOSTS) || button.matches(SKIP_HOSTS)) return null;
  if (hasVisibleLabel(button)) return null;
  return button;
} // A tooltip this file made keeps the button's name: an aria-label changed
// later (a toggle's «Показать» / «Скрыть») is said on the next hover.


function syncMadeTip(button) {
  const id = button?.getAttribute?.('data-tooltip');
  if (!id) return;
  const tip = button.ownerDocument.getElementById(id);
  if (!tip?.classList.contains(NAME_TIP)) return;
  const text = tip.querySelector('.sf-tooltip-text');
  const name = nameOf(button);
  if (text && name && text.textContent !== name) text.textContent = name;
}

function wake(event) {
  const origin = event.target;
  if (origin instanceof Element) syncMadeTip(origin.closest(`.sf-icon-button[data-tooltip], .sf-button[data-sf-shrink-tip][data-tooltip], ${MARKED}[data-tooltip]`));
  if (event.type === 'pointerdown' && event.pointerType !== 'touch') return;
  if (event.type === 'pointerover' && event.pointerType === 'touch') return;
  const button = nameTarget(origin);
  if (!button) return;

  if (event.type === 'focusin') {
    let shown = true;

    try {
      shown = button.matches(':focus-visible');
    } catch {
      shown = true;
    }

    if (!shown) return;
  }

  const doc = button.ownerDocument;
  const tip = doc.createElement('span');
  const beside = button.matches(MARKED) && button.getAttribute('data-sf-name-tip') === BESIDE;
  tip.className = `sf-tooltip sf-tooltip--dark${beside ? ' sf-tooltip--arrow-inline-start' : ''} ${NAME_TIP}`;
  tip.id = button.id ? `${button.id}--tooltip` : nextTipId(doc);
  tip.hidden = true;
  const content = doc.createElement('span');
  content.className = 'sf-tooltip-content';
  const text = doc.createElement('span');
  text.className = 'sf-tooltip-text';
  text.textContent = nameOf(button);
  content.append(text);
  tip.append(content);

  if (beside) {
    const tail = doc.createElement('span');
    tail.className = 'sf-tooltip-tail';
    tail.setAttribute('aria-hidden', 'true');
    tip.append(tail);
  }

  button.after(tip);
  button.setAttribute('data-tooltip', tip.id);
  const kind = event.type;
  const pointerType = event.pointerType;
  let released = false;
  if (kind === 'pointerdown') button.addEventListener('pointerup', () => {
    released = true;
  }, {
    once: true
  });
  whenTooltipReady(() => setTimeout(() => {
    if (button.getAttribute('data-tooltip') !== tip.id) return; // The controller links the button on its own (its observer); the event
    // is handed over only while it still holds.

    if (kind === 'pointerover' && button.matches(':hover')) {
      button.dispatchEvent(new PointerEvent('pointerenter', {
        pointerType
      }));
    } else if (kind === 'focusin' && doc.activeElement === button) {
      button.dispatchEvent(new FocusEvent('focusin'));
    } else if (kind === 'pointerdown' && !released) {
      button.dispatchEvent(new PointerEvent('pointerdown', {
        pointerType
      }));
    }
  }, 0));
} // One listener set per page, shared by every bundle that carries this file.


const BOUND = Symbol.for('sf.icon-button.name-tooltip');

if (typeof document !== 'undefined' && !globalThis[BOUND]) {
  globalThis[BOUND] = true;

  for (const type of ['pointerover', 'focusin', 'pointerdown']) {
    document.addEventListener(type, wake, {
      capture: true,
      passive: true
    });
  }
} // A name tooltip this file made for a button is taken away (an sf-button
// whole again, shrink="icon"): the button no longer names it, and the
// surface goes.


function unlinkNameTip(button) {
  const id = button?.getAttribute?.('data-tooltip');
  if (!id) return;
  const tip = button.ownerDocument.getElementById(id);
  if (!tip?.classList.contains(NAME_TIP)) return;
  button.removeAttribute('data-tooltip');
  tip.remove();
}



/***/ },

/***/ "1373e294ec38"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   BREAKPOINTS: () => (/* binding */ BREAKPOINTS),
/* harmony export */   breakpointMedia: () => (/* binding */ breakpointMedia),
/* harmony export */   breakpointQuery: () => (/* binding */ breakpointQuery),
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__),
/* harmony export */   matchesBreakpoint: () => (/* binding */ matchesBreakpoint)
/* harmony export */ });
// The Framework's breakpoints for scripts (reuse audit 2026-11-02, finding 6).
// The sheets switch at the steps of core/scss/vars/_sf_var__breakpoint.scss;
// a component that also decides in script (sf-contents, sf-site-header,
// sf-search) had copied the steps by hand, word for word, and nine such
// constants (48rem, 60rem, 1023px, 1024) had drifted apart elsewhere, so one
// admin screen switched at two points. The same values here, and
// tests/breakpoint-ladder.contract.test.mjs holds the two files equal.

/** The ladder: each name is the width it starts at, in rem as the sheets write it. */
const BREAKPOINTS = Object.freeze({
  xs: '0rem',
  sm: '32rem',
  // g6, 512px
  md: '44rem',
  // h1, 704px
  lg: '60rem',
  // h5, 960px
  xl: '72rem',
  // h8, 1152px
  xxl: '80rem' // i0, 1280px

}); // The step under a threshold, as the sheets' media-breakpoint-down writes it:
// one pixel less, in rem (_mix__breakpoint.scss breakpoint-max).

const PIXEL_REM = 1 / 16;
/**
 * The media query of a breakpoint: from its width up, or with `below: true`
 * the widths under it -- the two sides the sheets switch on. An unknown name
 * is null, so a typo is not a query that always matches.
 *
 *   breakpointQuery('md')                  (min-width: 44rem)
 *   breakpointQuery('md', {below: true})   (max-width: 43.9375rem)
 */

function breakpointQuery(name, {
  below = false
} = {}) {
  if (!Object.hasOwn(BREAKPOINTS, name)) return null;
  const rem = Number.parseFloat(BREAKPOINTS[name]);
  if (below) return rem > 0 ? `(max-width: ${rem - PIXEL_REM}rem)` : 'not all';
  return `(min-width: ${rem}rem)`;
}
/** The page's MediaQueryList for a breakpoint, to read and to follow; null without matchMedia or for an unknown name. */

function breakpointMedia(name, {
  below = false,
  view = globalThis
} = {}) {
  const query = breakpointQuery(name, {
    below
  });
  return query && typeof view?.matchMedia === 'function' ? view.matchMedia(query) : null;
}
/** Whether the page is at least as wide as the breakpoint now (or under it, with `below`). */

function matchesBreakpoint(name, options = {}) {
  return breakpointMedia(name, options)?.matches === true;
}
const Breakpoints = Object.freeze({
  ladder: BREAKPOINTS,
  query: breakpointQuery,
  media: breakpointMedia,
  matches: matchesBreakpoint
}); // Core publishes the helper; component bundles that carry their own copy reuse
// an already published one instead of replacing it.

if (typeof globalThis !== 'undefined') {
  globalThis.SF = globalThis.SF || {};
  if (!globalThis.SF.breakpoints) globalThis.SF.breakpoints = Breakpoints;
}

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Breakpoints);

/***/ },

/***/ "1412c5875b4d"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   RELATIVE: () => (/* binding */ RELATIVE),
/* harmony export */   densityOf: () => (/* binding */ densityOf),
/* harmony export */   drawing: () => (/* binding */ drawing),
/* harmony export */   followDensity: () => (/* binding */ followDensity),
/* harmony export */   markRelativeSizes: () => (/* binding */ markRelativeSizes),
/* harmony export */   noteAuthored: () => (/* binding */ noteAuthored),
/* harmony export */   sizeOf: () => (/* binding */ sizeOf),
/* harmony export */   sizeStep: () => (/* binding */ sizeStep),
/* harmony export */   sizedBefore: () => (/* binding */ sizedBefore)
/* harmony export */ });
// Density (owner decision C22, 2026-11-09). data-sf-density="compact" on the
// root or on a container moves every component one ladder step down; the CSS
// does it (core/scss/_sf_css__density.scss): each step variable holds the step
// below. An explicit size is a step on the region's ladder (owner decision
// C79, 2026-11-12, changing C22): it comes down with the region, and only
// data-sf-density="normal" takes the normal ladder back.
//
// A size a component's template gives an element it draws (sf-input's clear
// button, a pager's buttons, a submenu) is relative to the component's own
// size; those are still marked data-sf-size-relative once the component has
// drawn. Since C79 the density CSS treats both alike; the mark stays a
// published runtime mark (host-runtime-marks) for hosts that read it.
//
// What a component holds of the page's own (captured slot content, children
// left in place) keeps its size explicit. The store is on the shared global:
// every bundle carries its own copy of this module.
const store = () => {
  const SF = globalThis.SF = globalThis.SF || {};
  const internal = SF.__internal || (SF.__internal = {});
  return internal.density ||= {
    authored: new WeakSet(),
    depth: 0
  };
};

const RELATIVE = 'data-sf-size-relative'; // Page content a component captured to place in its own drawing. Content a
// template hands to a child while it draws is the template's, not the page's.

function noteAuthored(nodes) {
  const state = store();
  if (state.depth > 0) return;

  for (const node of nodes) if (node && typeof node === 'object') state.authored.add(node);
}
function drawing(callback) {
  const state = store();
  state.depth += 1;

  try {
    return callback();
  } finally {
    state.depth -= 1;
  }
} // The sized elements present before a host first draws are the page's.
// A printed first-paint picture is the drawing's, not the page's.

function sizedBefore(host) {
  return new Set(Array.from(host.querySelectorAll?.('[size]') ?? []).filter(element => {
    const picture = element.closest('[data-sf-static]');
    return !picture || !host.contains(picture);
  }));
} // After a host drew: every sized element its drawing holds that is not the
// page's is relative to the host.

function markRelativeSizes(host, before = null) {
  const {
    authored
  } = store();

  for (const element of host.querySelectorAll?.('[size]') ?? []) {
    if (element.hasAttribute(RELATIVE) || before?.has(element)) continue;
    let node = element;
    let page = false;

    while (node && node !== host) {
      if (authored.has(node)) {
        page = true;
        break;
      }

      node = node.parentNode;
    }

    if (!page) element.setAttribute(RELATIVE, '');
  }
} // A popup a component builds itself and places outside its own box (a menu on
// <body>, in an open dialog): sized from the component, so relative, and in
// the component's density, not the density of where it was placed.

function followDensity(element, from) {
  if (!element?.setAttribute) return element;
  if (element.hasAttribute('size')) element.setAttribute(RELATIVE, '');
  const density = densityOf(from);
  if (density) element.setAttribute('data-sf-density', density);else element.removeAttribute('data-sf-density');
  return element;
} // The density an element stands in: the nearest region's (an explicit size
// follows its region since C79); null outside any.

function densityOf(from) {
  for (let node = from; node?.nodeType === 1; node = node.parentElement) {
    if (node.hasAttribute('data-sf-density')) return node.getAttribute('data-sf-density');
  }

  return null;
} // The size step of the control a popup opens from (owner remark 2026-11-15:
// the row menu of a table of size 1 opened at 1/2). A popup a component
// builds outside itself -- a menu on <body> or in the open dialog -- stood on
// the default step whatever opened it. The step is the first size written
// from the opener up: the opener's own (a row's «⋯», the native button an
// sf-button draws), else its component's, else the Smart component that
// holds it (sf-view-table size="1"). A size a template gave a part it draws
// (data-sf-size-relative) follows its host, so the walk goes on past it. It
// ends on the default step (null) at the second custom element without a
// size: the opener's own component may stand on its default, the host
// holding it decides.

function sizeOf(from) {
  let own = true;

  for (let node = from; node?.nodeType === 1; node = node.parentElement) {
    if (node.hasAttribute('size')) {
      if (!node.hasAttribute(RELATIVE)) return node.getAttribute('size');
      continue;
    }

    if (!node.localName.includes('-')) continue;
    if (!own) return null;
    own = false;
  }

  return null;
} // A size step as a number of the ladder ("1/2" is 0.5, "2" is 2); NaN for
// anything else.

function sizeStep(size) {
  const [top, bottom = '1'] = String(size ?? '').trim().split('/');
  const step = Number(top) / Number(bottom);
  return top !== '' && Number.isFinite(step) && step > 0 ? step : Number.NaN;
}

/***/ },

/***/ "4dcf76c21762"
(module, __webpack_exports__, __webpack_require__) {

__webpack_require__.a(module, async (__webpack_handle_async_dependencies__, __webpack_async_result__) => { try {
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   anchorFloating: () => (/* binding */ anchorFloating),
/* harmony export */   floatEngine: () => (/* binding */ floatEngine),
/* harmony export */   supportsCssAnchoring: () => (/* binding */ supportsCssAnchoring)
/* harmony export */ });
/* harmony import */ var _position_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("116963e5e31b");
var __webpack_async_dependencies__ = __webpack_handle_async_dependencies__([_position_js__WEBPACK_IMPORTED_MODULE_0__]);
var __webpack_async_dependencies_result__ = (__webpack_async_dependencies__.then ? (await __webpack_async_dependencies__)() : __webpack_async_dependencies__);
_position_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_async_dependencies_result__[0];
/* harmony import */ var _position_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_position_js__WEBPACK_IMPORTED_MODULE_0__);
// The floating-surface engine of C59 (owner decision 2026-11-11), internal to
// the Framework. It is not on window.SF and not in the public JS API contract
// (dispatcher 2026-11-11: a public engine name is an owner-level API decision,
// taken once the later kinds prove the shape).
//
// Decision C452 (owner, 2026-11-29): every Framework popup -- menus, dropdowns,
// filter windows, tooltips, popovers -- is moved by the browser (CSS anchor
// positioning) or lives inside the scrolling container. The script engine
// (SF.Position, Floating UI) is only a fallback, never switched on for good by
// one stale read, and no per-frame script moves a popup on scroll. Every
// component that anchors a surface does it here, not through
// SF.Position.anchor() directly.
//
// It places a panel by CSS anchor positioning (anchor-name, position-area,
// position-try-fallbacks and @position-try rules) where the browser has it and
// the panel stands in the top layer, and by SF.Position (Floating UI)
// everywhere else: no CSS anchor positioning, a reference that draws no single
// box, a panel outside the top layer. The CSS tactics follow SF.Position's
// middleware: flip to the other side, shift along the edge (an aligned panel
// to the window's edge less the padding), fit the height (the side with more
// room, a panel that misses it by less than the padding taking its whole
// height, R018) and take the reference's width (matchWidth). Only when no
// tactic keeps the panel in the window clear of its trigger -- read once the
// page is at rest -- does the script place it, and the browser takes it back
// at the next rest where a tactic fits again. It builds on SF.Position's
// public API only; position.js itself is not changed here.
//
// While the page scrolls the browser moves the panel and nothing is read:
// during a scroll Chrome reports an anchored panel's box a frame stale (a
// sticky chip row that un-sticks read 2-40 px over the chip, owner remark R42),
// and such a read once switched the script on for the rest of the opening.
// The side, the arrow and onPosition are read again when the scroll ends.
//
// Both engines say the side the panel took in data-sf-side (block-start,
// block-end, inline-start, inline-end) and, asked (arrow: true), where the
// reference's centre is in the panel's box: --sf-position-arrow-x and -y, in
// px, kept arrowPadding from the panel's corners.


const positioning = () => globalThis.SF?.Position || (_position_js__WEBPACK_IMPORTED_MODULE_0___default()); // <html data-sf-position-engine="script"> keeps the script on a page (a
// diagnostic, and the tests' way to drive the fallback).


const ENGINE_ATTRIBUTE = 'data-sf-position-engine'; // Anchor names are document-wide: every bundle that carries this module counts
// on one shared counter, not on a module-scope one of its own.

const COUNTER = Symbol.for('sf.float-anchor.names');

function nextAnchorName() {
  globalThis[COUNTER] = (globalThis[COUNTER] || 0) + 1;
  return `--sf-anchor-${globalThis[COUNTER]}`;
} // The name is given by a rule, not by the reference's inline style: a Smart
// host's \`style\` is its author style, handed to its template root (an inline
// anchor-name never reached the host's box), and its style attribute is
// rewritten on every render. The reference carries the names in
// data-sf-float-anchor; one adopted sheet per document or shadow root holds a
// rule per name, and the panel's @position-try rules, kept on a shared global
// as the counter is.


const ANCHOR_ATTRIBUTE = 'data-sf-float-anchor';
const SHEETS = Symbol.for('sf.float-anchor.sheets');

function anchorSheet(root) {
  if (!root || !('adoptedStyleSheets' in root)) return null;
  const sheets = globalThis[SHEETS] || (globalThis[SHEETS] = new WeakMap());
  let entry = sheets.get(root);

  if (!entry) {
    const view = (root.ownerDocument || root).defaultView || globalThis;
    if (typeof view.CSSStyleSheet !== 'function') return null;
    entry = {
      sheet: new view.CSSStyleSheet(),
      rules: new Map()
    };
    root.adoptedStyleSheets = [...root.adoptedStyleSheets, entry.sheet];
    sheets.set(root, entry);
  }

  return entry;
}

function writeAnchorRules(entry) {
  entry.sheet.replaceSync([...entry.rules.values()].join('\n'));
}

function supportsCssAnchoring() {
  try {
    return typeof CSS !== 'undefined' && CSS.supports('anchor-name: --sf-a') && CSS.supports('position-area: bottom span-right') && CSS.supports('position-try-fallbacks: flip-block') && CSS.supports('justify-self: anchor-center');
  } catch {
    return false;
  }
} // The keyword a fitted height is written with: the room the area leaves, less
// the gap (a margin).

function stretchKeyword() {
  try {
    if (CSS.supports('max-height: stretch')) return 'stretch';
    if (CSS.supports('max-height: -webkit-fill-available')) return '-webkit-fill-available';
  } catch {
    /* no CSS.supports */
  }

  return '';
}

function supportsAnchorSize() {
  try {
    return CSS.supports('width: anchor-size(width)');
  } catch {
    return false;
  }
}

function inTopLayer(element) {
  try {
    return element.matches(':popover-open') || element.matches(':modal');
  } catch {
    return false;
  }
}

const drawsNoBox = element => getComputedStyle(element).display === 'contents'; // The box CSS anchors to: the reference itself, or for a host that draws no
// box of its own (every Smart host is display: contents) the one box it draws
// -- sf-button's <button>. A host that draws several boxes, or none, has no
// single box to anchor to: the script measures their union.


function cssAnchorOf(reference) {
  if (!(reference instanceof Element)) return null;
  if (!drawsNoBox(reference)) return reference;
  const found = [];

  const walk = element => {
    for (const child of element.children) {
      if (drawsNoBox(child)) walk(child);else if (child.getClientRects().length) found.push(child);
      if (found.length > 1) return;
    }
  };

  walk(reference);
  return found.length === 1 ? found[0] : null;
}
/** The engine a panel is placed by: 'css' or 'script'. */


function floatEngine(reference, floating, options = {}) {
  if (floating?.ownerDocument?.documentElement?.getAttribute(ENGINE_ATTRIBUTE) === 'script') return 'script';
  if (!supportsCssAnchoring()) return 'script';
  if (options.fitHeight && !stretchKeyword()) return 'script';
  if (options.matchWidth && !supportsAnchorSize()) return 'script';
  const box = cssAnchorOf(reference);
  if (!box) return 'script';
  if (!anchorSheet(box.getRootNode())) return 'script';
  if (box.getRootNode() !== floating.getRootNode() || !inTopLayer(floating)) return 'script';
  return 'css';
} // Floating UI mirrors start/end alignment for a right-to-left element; the CSS
// area is physical, so the mirrored placement is written out.

function mirroredPlacement(placement, rtl) {
  const [side, align] = placement.split('-');
  if (!rtl || !align || side !== 'top' && side !== 'bottom') return placement;
  return `${side}-${align === 'start' ? 'end' : 'start'}`;
}

const OPPOSITE = {
  top: 'bottom',
  bottom: 'top',
  left: 'right',
  right: 'left'
};
const OTHER_ALIGN = {
  start: 'end',
  end: 'start'
};

function measuredSide(box, panel) {
  if (panel.bottom <= box.top + 1) return 'top';
  if (panel.top >= box.bottom - 1) return 'bottom';
  if (panel.right <= box.left + 1) return 'left';
  return 'right';
} // One way to stand at the anchor, as declarations: the side, the alignment
// (start, end, or none -- centred), shifted (along the edge, to the window's
// edge less the padding) or not, and the height: natural, loose (natural, into
// the far padding: a panel that misses its room by less than the padding takes
// its whole height, R018) or fitted (the room on that side). The area carries
// the gap as a margin and the window's padding as insets; across the side the
// insets are SF.Position's edges (a field nearer the window's edge than the
// padding lets its panel reach that edge too).


function placementDeclarations({
  side,
  align,
  shift = false,
  height = 'natural'
}, metrics) {
  const across = side === 'top' || side === 'bottom';
  const [low, high] = across ? ['left', 'right'] : ['top', 'bottom'];
  const span = shift || !align ? 'span-all' : across ? align === 'start' ? 'span-right' : 'span-left' : align === 'start' ? 'span-bottom' : 'span-top';
  const insets = {
    top: metrics.padding,
    right: metrics.padding,
    bottom: metrics.padding,
    left: metrics.padding
  };
  insets[OPPOSITE[side]] = '0px';
  if (height === 'loose') insets[side] = '0px';
  insets[low] = metrics.edges[low];
  insets[high] = metrics.edges[high];
  if (align && !shift) insets[align === 'start' ? low : high] = '0px';
  const margins = {
    top: '0px',
    right: '0px',
    bottom: '0px',
    left: '0px'
  };
  margins[OPPOSITE[side]] = metrics.gap;
  if (align && !shift && metrics.alignment) margins[align === 'start' ? low : high] = metrics.alignment;
  const declarations = [['position-area', `${side} ${span}`]];

  for (const edge of ['top', 'right', 'bottom', 'left']) declarations.push([edge, insets[edge]], [`margin-${edge}`, margins[edge]]); // Physical words: start and end of self-alignment follow the direction, the
  // area does not (a shifted panel in RTL stood at the wrong edge).


  const self = !align ? 'anchor-center' : !shift ? 'normal' : across ? align === 'start' ? 'right' : 'left' : align === 'start' ? 'end' : 'start';
  declarations.push([across ? 'justify-self' : 'align-self', self], [across ? 'align-self' : 'justify-self', 'normal']);
  if (height === 'fit') declarations.push(['max-height', metrics.stretch]);
  return declarations;
} // The browser tries at most five fallbacks (Chrome 153: a sixth is never
// reached), so the plan decides at rest what does not change while the page
// scrolls -- across the side for a panel above or below (a vertical scroll
// moves it along the side only), the side itself for a panel beside -- and
// leaves the browser only what a scroll can change.
//
// Above or below: the alignment that keeps the panel in the window, else the
// shift (tactic 'shift', SF.Position's order: the preferred alignment, else
// shifted; tactic 'flip', sf-popover's since C59 S1 and a point's: the
// preferred, the other, else shifted). The browser tries the other side, then
// -- fitHeight -- the side with more room loose (R018) and fitted, as
// SF.Position's flip and size choose when neither side fits.
//
// Beside: the side that has the room (else the one with more), and the browser
// tries the other alignment (tactic 'flip') and the shift along the side.


function plan(side, align, settings, geometry) {
  const across = side === 'top' || side === 'bottom';
  const flipped = OPPOSITE[side];
  const {
    box,
    width: panelWidth,
    viewport,
    gap,
    padding,
    edges
  } = geometry;
  const rooms = {
    top: box.top,
    bottom: viewport.height - box.bottom,
    left: box.left,
    right: viewport.width - box.right
  };

  if (across) {
    let cross = {
      align
    };

    if (align && Number.isFinite(panelWidth)) {
      const fits = a => a === 'start' ? box.left + panelWidth <= viewport.width - edges.right + 0.5 : box.right - panelWidth >= edges.left - 0.5;

      if (!fits(align)) {
        if (settings.tactic === 'flip' && fits(OTHER_ALIGN[align])) cross = {
          align: OTHER_ALIGN[align]
        };else if (settings.shift) cross = {
          align,
          shift: true
        };
      }
    }

    const tries = settings.flip ? [{
      side: flipped,
      ...cross
    }] : [];

    if (settings.fitHeight) {
      const more = settings.flip && rooms[flipped] > rooms[side] ? flipped : side;
      tries.push({
        side: more,
        ...cross,
        height: 'loose'
      }, {
        side: more,
        ...cross,
        height: 'fit'
      });
    }

    return {
      base: {
        side,
        ...cross
      },
      tries
    };
  }

  let chosen = side;

  if (settings.flip && Number.isFinite(panelWidth)) {
    const fits = s => rooms[s] >= gap + panelWidth + padding - 0.5;

    if (!fits(side)) chosen = fits(flipped) || rooms[flipped] > rooms[side] ? flipped : side;
  }

  const tries = [];
  if (align && settings.tactic === 'flip') tries.push({
    side: chosen,
    align: OTHER_ALIGN[align]
  });
  if (align && settings.shift) tries.push({
    side: chosen,
    align,
    shift: true
  });
  return {
    base: {
      side: chosen,
      align
    },
    tries,
    room: rooms[chosen]
  };
}

const CSS_WRITTEN = ['position', 'top', 'right', 'bottom', 'left', 'margin', 'max-width', 'max-height', 'position-anchor', 'position-area', 'position-try-fallbacks', 'position-try-order', 'justify-self', 'align-self'];
const ARROW_WRITTEN = ['--sf-position-arrow-x', '--sf-position-arrow-y']; // A scroll that has not ended: no event for this long, or a scrollend.

const SETTLE_MS = 120;
/**
 * Keeps `floating` anchored to `reference`, by CSS where it can and by
 * SF.Position.anchor() where it cannot. options: SF.Position.anchor()'s
 * (side, align, offset, padding, flip, shift, fitHeight, matchWidth,
 * alignmentOffset, topLayer, onPosition) plus arrow, arrowPadding and tactic
 * ('shift', SF.Position's order, or 'flip', sf-popover's). As in
 * SF.Position.anchor(), the panel is lifted into the top layer unless
 * topLayer is false. Returns {update(), stop(), side, engine}.
 */

function anchorFloating(reference, floating, options = {}) {
  const Position = positioning(); // A point -- a reference of no size, where a right-click or a long press
  // was (sf-menu-context, C164 (1)) -- opens as system menus do: the other
  // alignment first, then the other side (SF.Position flips a point on both
  // axes).

  const point = reference instanceof Element && reference.getClientRects().length > 0 && reference.getBoundingClientRect().width === 0 && reference.getBoundingClientRect().height === 0;
  const settings = {
    side: 'block-end',
    align: 'start',
    offset: 'var(--sf-space-1\\/4)',
    padding: 'var(--sf-space-1\\/2)',
    alignmentOffset: 0,
    flip: true,
    shift: true,
    fitHeight: false,
    matchWidth: false,
    topLayer: true,
    arrow: false,
    arrowPadding: 'var(--sf-space-1)',
    tactic: point ? 'flip' : 'shift',
    ...options
  };
  const style = floating.style;
  const written = [...CSS_WRITTEN, ...(settings.matchWidth === 'min' ? ['min-width'] : settings.matchWidth ? ['width'] : [])];
  const saved = [...written, ...ARROW_WRITTEN].map(name => [name, style.getPropertyValue(name), style.getPropertyPriority(name)]);

  const restore = names => {
    for (const [name, value, priority] of saved) {
      if (!names.includes(name)) continue;
      if (value) style.setProperty(name, value, priority);else style.removeProperty(name);
    }
  }; // Lifted before its caps are read and its engine chosen, as SF.Position
  // lifts it: the panel is measured where it is drawn.


  const lower = settings.topLayer ? Position.liftToTopLayer?.(floating) ?? null : null;
  const forced = floating.ownerDocument?.documentElement?.getAttribute(ENGINE_ATTRIBUTE) === 'script';
  const controller = {
    side: settings.side,
    engine: floatEngine(reference, floating, settings),
    stopped: false
  };
  const view = floating.ownerDocument.defaultView;
  const anchorBox = cssAnchorOf(reference);
  let script = null;
  let anchorName = '';
  let lastScroll = -Infinity;
  let written_ = ''; // The panel's natural width and what it was measured for: the anchor's
  // width and inline place, the window, and the panel's own size changes.

  let natural = NaN;
  let measuredFor = '';

  const writeArrow = (box, panel) => {
    if (!settings.arrow) return;
    const inset = Position.resolveLength(settings.arrowPadding, reference.parentElement);

    const clamp = (value, whole) => {
      const edge = Math.min(inset, whole / 2);
      return Math.max(edge, Math.min(whole - edge, value));
    };

    style.setProperty('--sf-position-arrow-x', `${Math.round(clamp(box.left + box.width / 2 - panel.left, panel.width))}px`);
    style.setProperty('--sf-position-arrow-y', `${Math.round(clamp(box.top + box.height / 2 - panel.top, panel.height))}px`);
  }; // The panel's anchor: its name in the anchor box's data-sf-float-anchor and
  // a rule that gives the box that name, beside any it already has. If
  // something takes the attribute away, it is written again before the next
  // paint (a MutationObserver runs in the same task's microtasks).
  // The sheet the name was written in: an anchor taken out of the document
  // (a row removed while its menu closes) has no sheet of its own any more,
  // and its rules are still released from the sheet that holds them.


  let nameSheet = null;

  const holdAnchorName = () => {
    const entry = anchorName ? nameSheet : anchorSheet(anchorBox.getRootNode());
    if (!entry) return;

    if (!anchorName) {
      anchorName = nextAnchorName();
      nameSheet = entry;
      const current = getComputedStyle(anchorBox).getPropertyValue('anchor-name').trim();
      const names = current && current !== 'none' ? current.split(',').map(name => name.trim()).filter(Boolean) : [];
      entry.rules.set(anchorName, `[${ANCHOR_ATTRIBUTE}~="${anchorName}"] { anchor-name: ${[...names, anchorName].join(', ')}; }`);
      writeAnchorRules(entry);
    }

    const held = (anchorBox.getAttribute(ANCHOR_ATTRIBUTE) || '').split(/\s+/u).filter(Boolean);
    if (!held.includes(anchorName)) anchorBox.setAttribute(ANCHOR_ATTRIBUTE, [...held, anchorName].join(' '));
  };

  const releaseAnchorName = () => {
    if (!anchorName) return;
    const entry = nameSheet;
    nameSheet = null;

    if (entry) {
      entry.rules.delete(anchorName);
      entry.rules.delete(`${anchorName}|try`);
      writeAnchorRules(entry);
    }

    const rest = (anchorBox.getAttribute(ANCHOR_ATTRIBUTE) || '').split(/\s+/u).filter(name => name && name !== anchorName);
    if (rest.length) anchorBox.setAttribute(ANCHOR_ATTRIBUTE, rest.join(' '));else anchorBox.removeAttribute(ANCHOR_ATTRIBUTE);
    anchorName = '';
    written_ = '';
    natural = NaN;
  }; // The script: SF.Position.anchor(), which writes data-sf-side itself; the
  // arrow is read after each placement. It is the fallback: the panel was
  // lifted here, so it does not lift it again.


  const startScript = () => {
    controller.engine = 'script';
    script = Position.anchor(reference, floating, { ...settings,
      topLayer: false,
      onPosition: position => {
        controller.side = position.side;
        writeArrow(Position.referenceRect(reference), floating.getBoundingClientRect());
        settings.onPosition?.({ ...position,
          engine: 'script'
        });
      }
    });
  };

  const stopScript = () => {
    script?.stop();
    script = null;
  }; // The author's caps, read before anything is written inline.


  const authored = getComputedStyle(floating);

  const capOf = value => Number.isFinite(parseFloat(value)) && !String(value).trim().endsWith('%') ? parseFloat(value) : Infinity;

  const widthCap = capOf(authored.maxWidth);
  const heightCap = capOf(authored.maxHeight); // The gap and the padding in pixels, for the plan's decisions (each length
  // of a token is a probe that restyles the page: once per window size and
  // density, never per frame).

  let lengths = null;

  const lengthsNow = () => {
    const context = reference.parentElement;
    const density = reference.closest?.('[data-sf-density]')?.getAttribute('data-sf-density') || '';
    const key = `${view.innerWidth}x${view.innerHeight}|${density}`;

    if (!lengths || lengths.key !== key) {
      lengths = {
        key,
        gap: Position.resolveLength(settings.offset, context),
        padding: Position.resolveLength(settings.padding, context)
      };
    }

    return lengths;
  }; // CSS: the browser places it. The area, the tries and the caps are written
  // at an opening, a resize, a size change and the end of a scroll -- never
  // per frame -- and only when they changed.


  const writeCss = (box, measuredWidth, measure = false) => {
    const rtl = getComputedStyle(reference).direction === 'rtl'; // The gap and the window's padding are written as the lengths they were
    // given (var(--sf-space-…) follows a density change at once, with no
    // resize and no reopen); only the caps and the plan need numbers.

    const length = value => typeof value === 'number' ? `${value}px` : String(value || 0);

    const width = document.documentElement.clientWidth;
    const height = document.documentElement.clientHeight;
    const padding = length(settings.padding);
    const numbers = lengthsNow(); // SF.Position's edges: a field nearer the window's edge than the padding
    // lets its panel reach that edge too.

    const nearest = distance => Math.max(0, Math.round(distance));

    const near = distance => `min(${padding}, ${nearest(distance)}px)`;

    const metrics = {
      gap: length(settings.offset),
      padding,
      alignment: settings.alignmentOffset ? length(settings.alignmentOffset) : '',
      stretch: stretchKeyword(),
      edges: {
        left: near(box.left),
        right: near(width - box.right),
        top: padding,
        bottom: padding
      }
    };
    const placement = mirroredPlacement(Position.physicalPlacement(settings.side, settings.align, rtl), rtl);
    const [side, align = ''] = placement.split('-'); // Measuring, the panel stands below its anchor across the whole window
    // (its natural width, as SF.Position measures it: in a narrow area a box
    // of no set width shrinks to fit).

    const {
      base,
      tries,
      room
    } = measure ? {
      base: {
        side: 'bottom',
        align: 'start',
        shift: true
      },
      tries: []
    } : plan(side, align, settings, {
      box,
      width: measuredWidth,
      viewport: {
        width,
        height
      },
      gap: numbers.gap,
      padding: numbers.padding,
      edges: {
        left: Math.min(numbers.padding, nearest(box.left)),
        right: Math.min(numbers.padding, nearest(width - box.right))
      }
    });
    const across = side === 'top' || side === 'bottom'; // Beside its anchor a panel is at most the room on its side (SF.Position's
    // size): the side is chosen at rest, and a vertical scroll does not change it.

    const crossRoom = across ? `${width}px - ${metrics.edges.left} - ${metrics.edges.right}` : Number.isFinite(room) ? `${Math.floor(room - numbers.gap - numbers.padding)}px` : `${width}px - 2 * ${padding}`;
    const maxWidth = Number.isFinite(widthCap) ? `min(${widthCap}px, max(0px, ${crossRoom}))` : `max(0px, ${crossRoom})`; // Beside its row a fitted panel may take the window's height less the
    // padding, and shifts to stay in it (SF.Position's size with shift).

    const maxHeight = settings.fitHeight && !across ? `min(${Number.isFinite(heightCap) ? `${heightCap}px` : '100vh'}, max(0px, ${height}px - 2 * ${padding}))` : '';
    const widthRule = settings.matchWidth ? `min(anchor-size(width), max(0px, ${crossRoom}))` : '';
    const signature = JSON.stringify([base, tries, metrics, maxWidth, maxHeight, widthRule, measure]);
    holdAnchorName();
    const entry = nameSheet;
    if (!entry || signature === written_) return;
    written_ = signature;
    const names = tries.map((_, index) => `${anchorName}-try-${index + 1}`);
    const rules = tries.map((tactic, index) => `@position-try ${names[index]} { ${placementDeclarations(tactic, metrics).map(([name, value]) => `${name}: ${value};`).join(' ')} }`);
    entry.rules.set(`${anchorName}|try`, rules.join('\n'));
    writeAnchorRules(entry);
    style.position = 'fixed';

    for (const [name, value] of placementDeclarations(base, metrics)) style.setProperty(name, value);

    style.setProperty('position-anchor', anchorName);
    style.setProperty('position-try-fallbacks', names.length ? names.join(', ') : 'none');
    style.setProperty('position-try-order', 'normal');
    style.maxWidth = maxWidth;
    if (maxHeight) style.maxHeight = maxHeight;else style.removeProperty('max-height');
    if (settings.matchWidth === 'min') style.minWidth = widthRule;else if (settings.matchWidth) style.width = widthRule;
  }; // Measured, then written: the panel's natural width says whether it keeps
  // its alignment or shifts (or, beside its anchor, which side has the room).
  // Both in one task: no frame shows the measuring. The width is measured
  // again only when what it depends on changed -- not because the page
  // scrolled: a rewrite of an anchored panel while the compositor scrolls
  // draws it a scroll step off its anchor in Chrome (GB23 lag gate: the
  // end of each wheel step re-wrote it, and every popup was 20 px off).


  const placeCss = () => {
    const box = anchorBox.getBoundingClientRect();
    const key = [box.left, box.right, box.height].map(Math.round).concat([document.documentElement.clientWidth, document.documentElement.clientHeight]).join(' ');

    if (!Number.isFinite(natural) || key !== measuredFor) {
      writeCss(box, NaN, true);
      natural = floating.getBoundingClientRect().width;
      measuredFor = key;
    }

    writeCss(box, natural);
  }; // Where the browser put it: the side, the arrow, and whether it stayed in
  // the window clear of its trigger. Read only at rest, where the boxes are
  // the ones drawn.


  const readCss = () => {
    const box = anchorBox.getBoundingClientRect();
    const panel = floating.getBoundingClientRect();
    const width = document.documentElement.clientWidth;
    const height = document.documentElement.clientHeight;
    const out = panel.left < -0.5 || panel.top < -0.5 || panel.right > width + 0.5 || panel.bottom > height + 0.5;
    const visible = box.bottom > 0 && box.top < height && box.right > 0 && box.left < width; // A panel wider than the room on either side of its anchor is slid back
    // into the window by the browser -- over its own trigger, the side read
    // as the wrong one (a 180 px start/end panel at a 120 px trigger in a 390
    // window covered 45 px of it and said inline-end for start: C59 S1
    // acceptance D2).

    const covers = Math.min(panel.right, box.right) - Math.max(panel.left, box.left) > 0.5 && Math.min(panel.bottom, box.bottom) - Math.max(panel.top, box.top) > 0.5;
    return {
      box,
      panel,
      bad: (out || covers) && visible
    };
  };

  const report = ({
    box,
    panel
  }) => {
    const rtl = getComputedStyle(reference).direction === 'rtl';
    const physical = measuredSide(box, panel);
    controller.side = Position.logicalSide(physical, rtl);
    if (floating.dataset.sfSide !== controller.side) floating.dataset.sfSide = controller.side;
    writeArrow(box, panel);
    settings.onPosition?.({
      side: controller.side,
      placement: physical,
      x: panel.left,
      y: panel.top,
      engine: 'css'
    });
  }; // Hands the panel to the script: no tactic keeps it in the window clear of
  // its trigger. Floating UI shifts and narrows it.


  const toScript = () => {
    restore(written);
    releaseAnchorName();
    startScript();
  };

  const scrolling = () => view.performance.now() - lastScroll < SETTLE_MS;

  let confirm = 0; // One placement by CSS, at rest. A bad read is trusted only when a second
  // frame says so too (or, for the first placement of an opening, at once:
  // its boxes were laid out just now).

  const settleCss = (first = false) => {
    // While the page scrolls the browser keeps the panel at its anchor and
    // nothing is read or written: the boxes read then are a frame stale.
    if (scrolling() && !first) return;
    placeCss();
    if (scrolling()) return;
    const read = readCss();

    if (!read.bad) {
      if (confirm) view.cancelAnimationFrame(confirm);
      confirm = 0;
      report(read);
      return;
    }

    if (first) {
      toScript();
      return;
    }

    if (confirm) return;
    confirm = view.requestAnimationFrame(() => {
      confirm = 0;
      if (controller.stopped || controller.engine !== 'css' || scrolling()) return;
      const again = readCss();
      if (again.bad) toScript();else report(again);
    });
  }; // The fallback gives the panel back to the browser at rest where a tactic
  // keeps it in the window again. The two engines are swapped in one task, so
  // no frame shows the panel between them.


  const retryCss = () => {
    if (forced || !script || !anchorBox || floatEngine(reference, floating, settings) !== 'css') return;
    stopScript();
    controller.engine = 'css';
    placeCss();
    const read = readCss();
    if (read.bad) toScript();else report(read);
  };

  const settle = () => {
    // A panel or anchor out of the document has nothing to be placed at.
    if (controller.stopped || !floating.isConnected || !anchorBox?.isConnected) return;
    if (controller.engine === 'css') settleCss();else retryCss();
  }; // What brings a placement: an opening, a resize, a size change of the panel
  // or its anchor, and the end of a scroll anywhere (capture) -- one per
  // frame. A scroll itself only says the page is not at rest.


  let frame = 0;
  let quiet = 0;

  const soon = () => {
    if (frame || controller.stopped) return;
    frame = view.requestAnimationFrame(() => {
      frame = 0;
      settle();
    });
  };

  const onScroll = event => {
    // A scroll inside the panel moves nothing outside it.
    if (event?.target instanceof Node && floating.contains(event.target)) return;
    lastScroll = view.performance.now();
    view.clearTimeout(quiet);
    quiet = view.setTimeout(() => {
      lastScroll = -Infinity;
      soon();
    }, SETTLE_MS);
  };

  const onScrollEnd = event => {
    if (event?.target instanceof Node && floating.contains(event.target)) return;
    view.clearTimeout(quiet);
    lastScroll = -Infinity;
    soon();
  };

  const onResize = () => soon();

  controller.update = () => {
    if (controller.engine === 'css') {
      settleCss();
      return Promise.resolve(null);
    }

    return script ? script.update() : Promise.resolve(null);
  };

  view.addEventListener('scroll', onScroll, {
    capture: true,
    passive: true
  });
  view.addEventListener('scrollend', onScrollEnd, {
    capture: true,
    passive: true
  });
  view.addEventListener('resize', onResize, {
    passive: true
  }); // A size change of the panel (its content) or of its anchor asks for a new
  // measure; the panel's size after a placement that changed nothing is the
  // one written, so it does not ask again.

  let sized = '';
  const sizes = typeof view.ResizeObserver === 'function' ? new view.ResizeObserver(() => {
    const now = [floating.offsetWidth, floating.offsetHeight, anchorBox.offsetWidth, anchorBox.offsetHeight].join(' ');
    if (now === sized) return;
    sized = now;
    natural = NaN;
    if (controller.engine === 'css') soon();
  }) : null;
  sizes?.observe(floating);
  if (anchorBox) sizes?.observe(anchorBox);
  const restyled = anchorBox && typeof view.MutationObserver === 'function' ? new view.MutationObserver(() => {
    if (!controller.stopped && controller.engine === 'css') holdAnchorName();
  }) : null;
  restyled?.observe(anchorBox, {
    attributes: true,
    attributeFilter: [ANCHOR_ATTRIBUTE]
  });

  controller.stop = () => {
    controller.stopped = true;
    view.removeEventListener('scroll', onScroll, {
      capture: true
    });
    view.removeEventListener('scrollend', onScrollEnd, {
      capture: true
    });
    view.removeEventListener('resize', onResize);
    sizes?.disconnect();
    restyled?.disconnect();
    if (frame) view.cancelAnimationFrame(frame);
    if (confirm) view.cancelAnimationFrame(confirm);
    view.clearTimeout(quiet);
    stopScript();
    releaseAnchorName();
    delete floating.dataset.sfSide;
    restore([...written, ...ARROW_WRITTEN]);
    lower?.();
  };

  if (controller.engine === 'css') settleCss(true);else startScript();
  return controller;
}
__webpack_async_result__();
} catch(e) { __webpack_async_result__(e); } });

/***/ },

/***/ "a28baf77341d"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   MENU_ADAPT: () => (/* binding */ MENU_ADAPT),
/* harmony export */   MENU_BRANCHES: () => (/* binding */ MENU_BRANCHES),
/* harmony export */   MENU_CLOSE_GRACE: () => (/* binding */ MENU_CLOSE_GRACE),
/* harmony export */   MENU_DRAWN_BRANCHES: () => (/* binding */ MENU_DRAWN_BRANCHES),
/* harmony export */   MENU_DRAWN_FIRST_LEVELS: () => (/* binding */ MENU_DRAWN_FIRST_LEVELS),
/* harmony export */   MENU_FIRST_LEVELS: () => (/* binding */ MENU_FIRST_LEVELS),
/* harmony export */   MENU_LAYERS: () => (/* binding */ MENU_LAYERS),
/* harmony export */   MENU_PANELS: () => (/* binding */ MENU_PANELS),
/* harmony export */   MENU_REST_DELAY: () => (/* binding */ MENU_REST_DELAY),
/* harmony export */   MENU_RULES: () => (/* binding */ MENU_RULES),
/* harmony export */   MENU_SIDES: () => (/* binding */ MENU_SIDES),
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__),
/* harmony export */   isEditableTarget: () => (/* binding */ isEditableTarget),
/* harmony export */   isMenuShortcut: () => (/* binding */ isMenuShortcut),
/* harmony export */   menuMemoryKey: () => (/* binding */ menuMemoryKey),
/* harmony export */   menuRuleText: () => (/* binding */ menuRuleText),
/* harmony export */   menuShortcutOwner: () => (/* binding */ menuShortcutOwner),
/* harmony export */   menuStep: () => (/* binding */ menuStep),
/* harmony export */   noteMenuResolution: () => (/* binding */ noteMenuResolution),
/* harmony export */   readMenuMemory: () => (/* binding */ readMenuMemory),
/* harmony export */   reflectMenuView: () => (/* binding */ reflectMenuView),
/* harmony export */   registerMenuShortcut: () => (/* binding */ registerMenuShortcut),
/* harmony export */   resolveMenuView: () => (/* binding */ resolveMenuView),
/* harmony export */   sameMenuView: () => (/* binding */ sameMenuView),
/* harmony export */   watchMenuStep: () => (/* binding */ watchMenuStep),
/* harmony export */   watchPointerKind: () => (/* binding */ watchPointerKind),
/* harmony export */   watchRestIntent: () => (/* binding */ watchRestIntent),
/* harmony export */   writeMenuMemory: () => (/* binding */ writeMenuMemory)
/* harmony export */ });
/* harmony import */ var _breakpoints_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("1373e294ec38");
/* harmony import */ var _preferences_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("51250bf01ab0");
// The navigation base (owner decision C436, normative text
// control/smart-architecture/standard/menu-c436.md): one vocabulary for every
// navigation menu of SIMAI Framework -- sf-menu here, sf-admin-menu in the
// admin set over it -- and the parts both draw the same way: how the written
// view resolves into the drawn one (rules R1-R15), the width step it is
// drawn at, the one Cmd/Ctrl+B of the page and its memory, the rest intent
// a mouse opens layers with, and the reflected state probes and sheets read.
//
// The module holds no element. A tag hands in what it was written with and
// what the page is like now, and draws what resolveMenuView answers. A fix to
// a rule, a timing or the shortcut is made here, once, for both tags (C178:
// fix in the lowest owning layer).
//
// Kept on a shared global where it must be one per page (the shortcut's
// registry, the notes already printed): every Smart bundle carries its own
// copy of this module.

 // The vocabulary (section 3). Each tag accepts the values it states.

const MENU_FIRST_LEVELS = Object.freeze(['expanded', 'overlay', 'rail']);
const MENU_PANELS = Object.freeze(['one', 'two']);
const MENU_BRANCHES = Object.freeze(['inline', 'flyout', 'drill']);
const MENU_SIDES = Object.freeze(['start', 'end']);
const MENU_ADAPT = Object.freeze(['auto', 'none']); // What the element can reflect beyond the written values.

const MENU_DRAWN_FIRST_LEVELS = Object.freeze(['expanded', 'overlay', 'rail', 'drawer']);
const MENU_DRAWN_BRANCHES = Object.freeze(['inline', 'flyout', 'drill', 'column', 'row']); // The layers sf-menu-toggle names (section 8).

const MENU_LAYERS = Object.freeze(['overlay', 'drawer', 'flyout', 'panel', 'inline']);
const MENU_RULES = Object.freeze(['R1', 'R2', 'R3', 'R4', 'R5', 'R6', 'R7', 'R8', 'R9', 'R10', 'R11', 'R12', 'R13', 'R14', 'R15']); // Timing (section 7): one rest delay for everything a resting mouse opens,
// and the grace after it leaves the opener and its layer.

const MENU_REST_DELAY = 300;
const MENU_CLOSE_GRACE = Object.freeze({
  overlay: 150,
  flyout: 300,
  panel: 500
}); // What each rule does, for the console line and the docs.

const RULE_TEXT = Object.freeze({
  R1: 'panels="two" is the admin\'s: drawn as panels="one"',
  R2: 'two panels never stand on top: orientation vertical, side start',
  R3: 'two panels: level 2 is the column, branches ignored',
  R4: 'the top row shows words only: first-level expanded',
  R5: 'the top row draws no first-level icons',
  R6: 'the top row: branches and side ignored, its branches are panels under the item',
  R7: 'a rail cannot unfold in place: branches flyout',
  R8: 'flyouts only with the narrow rail: branches inline',
  R9: 'the documentation tree has no icons: first-level expanded',
  R10: 'tablet, adapt auto: expanded is drawn as overlay',
  R11: 'phone: the menu is a drawer',
  R12: 'phone: no room for a side panel, branches drill',
  R13: 'collapse always: a drawer at every width',
  R14: 'touch: the overlay acts as the rail',
  R15: 'a first-level item without an icon shows its first letter in the rail'
});

const pick = (value, values, fallback) => values.includes(value) ? value : fallback;
/**
 * The width step a menu is drawn at, by the viewport (media queries, so the
 * static markup follows it with CSS alone): phone under md (44rem), tablet
 * from md up to xl (72rem), desktop from xl.
 */


function menuStep(view = globalThis) {
  if ((0,_breakpoints_js__WEBPACK_IMPORTED_MODULE_0__.breakpointMedia)('md', {
    below: true,
    view
  })?.matches === true) return 'phone';
  if ((0,_breakpoints_js__WEBPACK_IMPORTED_MODULE_0__.breakpointMedia)('xl', {
    below: true,
    view
  })?.matches === true) return 'tablet';
  return 'desktop';
}
/** Calls back on every change of the step; answers the function that stops. */

function watchMenuStep(callback, view = globalThis) {
  const lists = [(0,_breakpoints_js__WEBPACK_IMPORTED_MODULE_0__.breakpointMedia)('md', {
    below: true,
    view
  }), (0,_breakpoints_js__WEBPACK_IMPORTED_MODULE_0__.breakpointMedia)('xl', {
    below: true,
    view
  })].filter(Boolean);
  let last = menuStep(view);

  const run = () => {
    const next = menuStep(view);
    if (next === last) return;
    last = next;
    callback(next);
  };

  for (const list of lists) list.addEventListener?.('change', run);

  return () => {
    for (const list of lists) list.removeEventListener?.('change', run);
  };
}
/**
 * Resolves what a menu was written with into what it draws (section 4). No
 * combination is an error: every one draws a working menu.
 *
 * written: {tag, firstLevel, panels, branches, side, orientation, adapt,
 *           collapse, appearance, written: {firstLevel, branches, side}}
 *   (the inner written flags say which attributes the author set)
 * env:     {step: phone|tablet|desktop, touch, hosted, collapsed,
 *           rowCollapsed, iconless}
 *   hosted: the menu stands in a layer that hosts it (a site header's panel,
 *           a drawer): it draws its drawer content in place, never a second
 *           drawer (resolved ambiguity 3);
 *   collapsed: Cmd/Ctrl+B (or the pin button) holds it in its other form;
 *   rowCollapsed: a top row that does not fit has become its button;
 *   iconless: a first-level item has no icon.
 *
 * Answers {firstLevel, branches, panels, side, orientation, icons, letters,
 * collapsed, resolved: [rule ids]}.
 */

function resolveMenuView(written = {}, env = {}) {
  const tag = written.tag || 'sf-menu';
  const admin = tag === 'sf-admin-menu';
  const set = written.written || {};
  const step = pick(env.step, ['phone', 'tablet', 'desktop'], 'desktop');
  const resolved = [];

  const hit = id => {
    if (!resolved.includes(id)) resolved.push(id);
  };

  let panels = pick(written.panels, MENU_PANELS, admin ? 'two' : 'one');
  let orientation = pick(written.orientation, ['vertical', 'horizontal'], 'vertical');
  let side = pick(written.side, MENU_SIDES, 'start');
  let firstLevel = pick(written.firstLevel, MENU_FIRST_LEVELS, admin ? 'overlay' : 'expanded');
  let branches = pick(written.branches, MENU_BRANCHES, 'inline');
  const collapse = pick(written.collapse, ['auto', 'always', 'narrow', 'none'], 'auto');
  const adapt = pick(written.adapt, MENU_ADAPT, 'auto');
  const appearance = written.appearance || 'default';
  let icons = true;
  let collapsed = false; // R1: two panels are the admin's.

  if (!admin && panels === 'two') {
    panels = 'one';
    hit('R1');
  } // R2: two panels never on top.


  if (panels === 'two' && orientation === 'horizontal') {
    orientation = 'vertical';
    side = 'start';
    hit('R2');
  }

  const horizontal = orientation === 'horizontal';

  if (horizontal) {
    // R4: the top row shows words only.
    if (firstLevel !== 'expanded') {
      firstLevel = 'expanded';
      hit('R4');
    } // R5: no first-level icons in the row (only when there are icons to drop).


    icons = false;
    if (env.rowIcons) hit('R5'); // R6: branches and side of a row are its panels under the item.

    if (set.branches && branches !== 'inline' || set.side && side !== 'start') hit('R6');
    branches = 'row';
    side = 'start';
  } else if (panels === 'two') {
    // R3: level 2 is the column.
    if (set.branches) hit('R3');
    branches = 'column';
  } // R13: hidden behind a «Меню» button at every width; R11: the phone. A
  // menu a layer hosts draws its content in place (no second drawer), and an
  // explicit collapse none keeps the column on a phone (resolved ambiguity 1).


  let drawer = false;

  if (!env.hosted) {
    if (collapse === 'always') {
      drawer = true;
      hit('R13');
    } else if (step === 'phone' && (horizontal ? env.rowCollapsed === true : collapse !== 'none')) {
      drawer = true;
      hit('R11');
    }
  }

  if (drawer) {
    firstLevel = 'drawer'; // R12: no room for a side panel; two panels go inside.

    if (branches === 'flyout' || branches === 'column') {
      branches = 'drill';
      hit('R12');
    } else if (branches === 'row') {
      branches = 'inline';
    }
  } else if (!horizontal) {
    // R9: the documentation tree keeps its words.
    if (appearance === 'documentation-tree' && firstLevel !== 'expanded') {
      firstLevel = 'expanded';
      hit('R9');
    } // R10: the tablet keeps the content's room (R9 has fixed the tree).


    if (step === 'tablet' && adapt === 'auto' && firstLevel === 'expanded' && !resolved.includes('R9') && appearance !== 'documentation-tree' && !env.hosted) {
      firstLevel = 'overlay';
      hit('R10');
    } // Cmd/Ctrl+B and the pin button: the other form of the view.


    if (env.collapsed && appearance !== 'documentation-tree') {
      collapsed = true;
      firstLevel = firstLevel === 'expanded' ? 'rail' : 'expanded';
    } // R14: no hover on touch.


    if (env.touch && firstLevel === 'overlay') {
      firstLevel = 'rail';
      hit('R14');
    }

    if (branches !== 'column') {
      // R7: a rail cannot unfold in place.
      if (firstLevel === 'rail' && branches !== 'flyout') {
        branches = 'flyout';
        hit('R7');
      } else if (firstLevel !== 'rail' && branches === 'flyout') {
        // R8: flyouts only with the narrow rail.
        branches = 'inline';
        hit('R8');
      } // R12 holds on a phone column kept by collapse none as well.


      if (step === 'phone' && branches === 'flyout') {
        branches = 'drill';
        hit('R12');
      }
    }
  } // R15: the rail stays one width.


  const letters = (firstLevel === 'rail' || firstLevel === 'overlay') && env.iconless === true;
  if (letters) hit('R15');
  return {
    firstLevel,
    branches,
    panels,
    side,
    orientation,
    icons,
    letters,
    collapsed,
    resolved
  };
} // One console.info line per element and rule, once, naming the rule and the
// fallback (section 3.1). The element keeps which it has printed.

const printed = new WeakMap();
function noteMenuResolution(element, ids = [], tag = element?.localName || 'sf-menu') {
  if (!element || !ids.length) return;
  let seen = printed.get(element);

  if (!seen) {
    seen = new Set();
    printed.set(element, seen);
  }

  for (const id of ids) {
    if (seen.has(id)) continue;
    seen.add(id);
    const name = element.id ? `#${element.id}` : '';
    console.info(`${tag}${name}: ${id}, ${RULE_TEXT[id] || 'resolved'} (C436)`);
  }
}
/** The words of a rule, for docs and probes. */

function menuRuleText(id) {
  return RULE_TEXT[id] || '';
}
/**
 * Writes the reflected state on the host (section 3.1) and answers whether
 * anything changed.
 */

function reflectMenuView(element, view) {
  if (!element) return false;
  const values = {
    'data-first-level': view.firstLevel,
    'data-branches': view.branches,
    'data-side': view.side,
    'data-panels': view.panels,
    'data-collapsed': view.collapsed ? 'true' : 'false',
    'data-resolved': (view.resolved || []).join(' ')
  };
  let changed = false;

  for (const [name, value] of Object.entries(values)) {
    if (element.getAttribute(name) === value) continue;
    element.setAttribute(name, value);
    changed = true;
  }

  return changed;
}
/** Whether two views draw the same. */

function sameMenuView(a, b) {
  if (!a || !b) return false;
  return a.firstLevel === b.firstLevel && a.branches === b.branches && a.panels === b.panels && a.side === b.side && a.collapsed === b.collapsed && (a.resolved || []).join(' ') === (b.resolved || []).join(' ');
} // --- Cmd/Ctrl+B, one menu per document (section 6) -----------------------

function shortcutState(doc = globalThis.document) {
  const root = globalThis.SF = globalThis.SF || {};
  if (!(root.__menuShortcuts instanceof Map)) Object.defineProperty(root, '__menuShortcuts', {
    value: new Map(),
    configurable: true
  });

  let state = root.__menuShortcuts.get(doc);

  if (!state) {
    state = {
      menus: new Map(),
      bound: false
    };

    root.__menuShortcuts.set(doc, state);
  }

  return state;
}

const isMac = () => {
  const nav = globalThis.navigator;
  const platform = nav?.userAgentData?.platform || nav?.platform || '';
  return /mac|iphone|ipad/iu.test(platform);
};
/** Whether a key press is the menu shortcut: Cmd+B on macOS (Ctrl+B too), Ctrl+B elsewhere. */


function isMenuShortcut(event) {
  if (!event || event.altKey || event.shiftKey) return false;
  if (String(event.key).toLowerCase() !== 'b' && event.code !== 'KeyB') return false;
  return isMac() ? event.metaKey || event.ctrlKey : event.ctrlKey && !event.metaKey;
}
/** Whether a node takes text: there Cmd/Ctrl+B is bold. */

function isEditableTarget(node) {
  const element = node?.nodeType === 1 ? node : node?.parentElement;
  if (!element) return false;
  if (element.closest?.('input, textarea, select')) return true;
  return Boolean(element.isContentEditable || element.closest?.('[contenteditable]:not([contenteditable="false"])'));
} // Inside a layer that hosts navigation: there the page's menu does not react.

const HOSTING = '[data-sf-drawer-panel], [data-sf-modal-panel], dialog, [role="dialog"], .sf-site-header-panel, [data-sf-menu-drawer]';
/** The one menu of the document that reacts to the shortcut now, or null. */

function menuShortcutOwner(doc = globalThis.document) {
  const {
    menus
  } = shortcutState(doc);
  const candidates = [...menus.entries()].filter(([element, entry]) => element.isConnected && entry.accepts()).sort(([a, one], [b, two]) => {
    if (one.priority !== two.priority) return two.priority - one.priority; // Document order.

    return a.compareDocumentPosition(b) & 4 ? -1 : 1;
  });

  for (const [element] of candidates) {
    if (element.parentElement?.closest?.(HOSTING)) continue;
    return element;
  }

  return null;
}

function bindShortcut(doc, state) {
  if (state.bound) return;
  state.bound = true;
  doc.addEventListener('keydown', event => {
    if (event.defaultPrevented || !isMenuShortcut(event)) return;
    if (isEditableTarget(event.target) || isEditableTarget(doc.activeElement)) return;
    const owner = menuShortcutOwner(doc);
    if (!owner) return;
    const entry = state.menus.get(owner);
    event.preventDefault();
    entry.toggle({
      source: 'user',
      via: 'shortcut'
    });
  });
}
/**
 * Registers a menu for Cmd/Ctrl+B. entry: {priority (sf-admin-menu 1,
 * sf-menu 0), accepts() (a vertical menu now), toggle({source})}. Answers the
 * function that leaves.
 */


function registerMenuShortcut(element, entry = {}) {
  const doc = element?.ownerDocument || globalThis.document;
  if (!element || !doc) return () => {};
  const state = shortcutState(doc);
  state.menus.set(element, {
    priority: 0,
    accepts: () => true,
    toggle: () => {},
    ...entry
  });
  bindShortcut(doc, state);
  return () => {
    if (state.menus.get(element)?.toggle === entry.toggle) state.menus.delete(element);
  };
} // --- Memory (section 6) ----------------------------------------------------

const MEMORY_VERSION = 1;

function preferences() {
  return globalThis.SF?.Preferences || _preferences_js__WEBPACK_IMPORTED_MODULE_1__["default"];
}
/** The key sf-menu keeps a remember name under. Empty name: none. */


function menuMemoryKey(name, tag = 'sf-menu') {
  const clean = String(name ?? '').trim();
  return clean ? `${tag}/${clean}` : '';
}
/**
 * The kept collapsed state for a remember name, or null. A kept value whose
 * `from` is not the written first level is dropped: a product that changes
 * its default is not overridden by an old flip.
 */

function readMenuMemory(name, from, tag = 'sf-menu') {
  const key = menuMemoryKey(name, tag);
  if (!key) return null;
  const value = preferences().read(key);
  if (!value || typeof value !== 'object' || value.v !== MEMORY_VERSION || typeof value.collapsed !== 'boolean') return null;

  if (value.from !== from) {
    preferences().remove(key);
    return null;
  }

  return value.collapsed;
}
function writeMenuMemory(name, collapsed, from, tag = 'sf-menu') {
  const key = menuMemoryKey(name, tag);
  if (!key) return false;
  return preferences().write(key, {
    v: MEMORY_VERSION,
    collapsed: Boolean(collapsed),
    from
  });
} // --- Rest intent (section 7) -------------------------------------------------

/**
 * A mouse resting on an opener: open() after `delay` while it stays inside,
 * close() after `grace` once it has left every root. Touch and pen never open
 * by resting (R14, decided per pointer event). A sweep that leaves before the
 * delay opens nothing.
 *
 * roots(): the elements that count as inside (the opener and its layer).
 * Answers {destroy(), cancel(), opening()}.
 */
// The input in use over an element (C436 R14): a press or a move of a touch
// or a pen is touch, a mouse move or press is a mouse. A touch's own moves
// say nothing new. Answers the stop.

function watchPointerKind(element, change) {
  const listen = event => {
    const touch = event.pointerType === 'touch' || event.pointerType === 'pen';
    if (event.type === 'pointermove' && touch) return;
    change(touch);
  };

  for (const type of ['pointerdown', 'pointermove']) element.addEventListener(type, listen, true);

  return () => {
    for (const type of ['pointerdown', 'pointermove']) element.removeEventListener(type, listen, true);
  };
}
function watchRestIntent({
  roots,
  open,
  close,
  delay = MENU_REST_DELAY,
  grace = MENU_CLOSE_GRACE.overlay,
  isOpen = () => false,
  allowed = () => true
}) {
  let openTimer = 0;
  let closeTimer = 0;

  const inside = node => node instanceof Node && roots().some(root => root?.contains(node));

  const clear = () => {
    clearTimeout(openTimer);
    clearTimeout(closeTimer);
    openTimer = 0;
    closeTimer = 0;
  };

  const over = event => {
    if (event.pointerType !== 'mouse' || !inside(event.target)) return;
    clearTimeout(closeTimer);
    closeTimer = 0;
    if (isOpen() || openTimer || !allowed()) return;
    openTimer = setTimeout(() => {
      openTimer = 0;
      if (allowed()) open();
    }, delay);
  };

  const out = event => {
    if (event.pointerType !== 'mouse') return;
    if (inside(event.relatedTarget)) return;
    if (!inside(event.target)) return;
    clearTimeout(openTimer);
    openTimer = 0;
    if (!isOpen() || closeTimer) return;
    closeTimer = setTimeout(() => {
      closeTimer = 0;
      close();
    }, grace);
  };

  const doc = globalThis.document;
  doc.addEventListener('pointerover', over, true);
  doc.addEventListener('pointerout', out, true);
  return {
    cancel: clear,
    opening: () => Boolean(openTimer),

    destroy() {
      clear();
      doc.removeEventListener('pointerover', over, true);
      doc.removeEventListener('pointerout', out, true);
    }

  };
}
const MenuView = Object.freeze({
  resolve: resolveMenuView,
  step: menuStep,
  rules: MENU_RULES,
  ruleText: menuRuleText,
  restDelay: MENU_REST_DELAY,
  closeGrace: MENU_CLOSE_GRACE,
  shortcutOwner: menuShortcutOwner
}); // Imported by the tags that draw navigation (sf-menu, and sf-admin-menu in
// the admin set); not published on SF: no page calls it.

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (MenuView);

/***/ },

/***/ "2db3a835ac11"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   actionEntry: () => (/* binding */ actionEntry),
/* harmony export */   chooseBeside: () => (/* binding */ chooseBeside),
/* harmony export */   controlOf: () => (/* binding */ controlOf),
/* harmony export */   drawnBox: () => (/* binding */ drawnBox),
/* harmony export */   fitBesideMore: () => (/* binding */ fitBesideMore),
/* harmony export */   fitByPriority: () => (/* binding */ fitByPriority),
/* harmony export */   fitInOrder: () => (/* binding */ fitInOrder),
/* harmony export */   isMainAction: () => (/* binding */ isMainAction),
/* harmony export */   isPressed: () => (/* binding */ isPressed),
/* harmony export */   layoutActionRow: () => (/* binding */ layoutActionRow),
/* harmony export */   layoutHeight: () => (/* binding */ layoutHeight),
/* harmony export */   layoutRowRoom: () => (/* binding */ layoutRowRoom),
/* harmony export */   layoutWidth: () => (/* binding */ layoutWidth),
/* harmony export */   measureShown: () => (/* binding */ measureShown),
/* harmony export */   openRowMenu: () => (/* binding */ openRowMenu),
/* harmony export */   readPriority: () => (/* binding */ readPriority),
/* harmony export */   rowRoom: () => (/* binding */ rowRoom),
/* harmony export */   spanOf: () => (/* binding */ spanOf),
/* harmony export */   spanOfUnits: () => (/* binding */ spanOfUnits),
/* harmony export */   squeezeStep: () => (/* binding */ squeezeStep),
/* harmony export */   standardMenu: () => (/* binding */ standardMenu),
/* harmony export */   textWidth: () => (/* binding */ textWidth),
/* harmony export */   triggerExtra: () => (/* binding */ triggerExtra)
/* harmony export */ });
/* harmony import */ var _density_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("1412c5875b4d");
// One row of items that do not all fit, and a trailing «Ещё (n)» that holds
// the rest (owner decision C54): the items in their order up to the first
// that does not fit, each whole in the row or in «Ещё»; the items that must
// stay (the current one, the pinned ones) stay, the last kept others giving
// way to them; the room is taken with the width «Ещё (n)» will have with its
// own count. Only the arithmetic and the measuring are here -- the element
// keeps its markup, its classes and its menu entries.
//
// Taken out of sf-tabs (fix/tabs-overflow-more, C54 and its returns D1, D2)
// so a second row (sf-contents layout="bar", CT-05) lays out by the same
// rules instead of a copy of them. Every number is a width in CSS pixels,
// fractional; half a pixel is the tolerance, as the tabs measured it.

const TOLERANCE = 0.5; // The items in their order up to the first that does not fit in available:
// their indices, or null when every item fits.

function fitInOrder(widths, gap, available) {
  const kept = [];
  let used = 0;

  for (let at = 0; at < widths.length; at += 1) {
    const next = used + (kept.length ? gap : 0) + widths[at];
    if (next > available + TOLERANCE) break;
    kept.push(at);
    used = next;
  }

  return kept.length === widths.length ? null : kept;
} // The width of some items laid side by side.

function spanOf(widths, gap, indices) {
  return indices.reduce((sum, at, n) => sum + widths[at] + (n ? gap : 0), 0);
} // The row beside «Ещё», in available: the items in order, then the items that
// must stay put back in -- the last kept items that need not stay give way to
// them, and when the must-stay items alone do not fit, they give way too, the
// last first, but never the current one.

function chooseBeside({
  widths,
  gap = 0,
  available,
  must = [],
  current = -1
}) {
  let chosen = fitInOrder(widths, gap, available) ?? widths.map((_, at) => at);
  const missing = must.filter(at => !chosen.includes(at));
  if (!missing.length) return chosen;
  const next = [...chosen, ...missing];

  while (spanOf(widths, gap, next) > available + TOLERANCE) {
    const dropAt = next.slice().reverse().find(at => !must.includes(at)) ?? next.slice().reverse().find(at => at !== current);
    if (dropAt === undefined) break;
    next.splice(next.indexOf(dropAt), 1);
  }

  chosen = next.sort((a, b) => a - b);
  return chosen;
} // The row beside «Ещё (n)»: room is the row's room with the trigger standing
// as it is drawn now; extra(count) is how much wider (or narrower) the
// trigger will be with count in it. Of the rows that fit beside their own
// count, the one with the most items; when no count agrees with its row, the
// row that fits beside the widest. squeezed is the current item when it alone
// is left and still wider than the room (it alone may be shortened), else -1.

function fitBesideMore({
  widths,
  gap = 0,
  room,
  must = [],
  current = -1,
  extra = null
}) {
  let kept = null;

  if (typeof extra === 'function') {
    const besides = [];

    for (let count = 1; count < widths.length && !kept; count += 1) {
      const more = extra(count);
      besides.push(more);
      const chosen = chooseBeside({
        widths,
        gap,
        available: room - more,
        must,
        current
      });
      if (widths.length - chosen.length === count) kept = chosen;
    }

    if (!kept && besides.length) kept = chooseBeside({
      widths,
      gap,
      available: room - Math.max(...besides),
      must,
      current
    });
  }

  kept ??= chooseBeside({
    widths,
    gap,
    available: room,
    must,
    current
  });
  const squeezed = kept.length === 1 && kept[0] === current && spanOf(widths, gap, kept) > room + TOLERANCE ? current : -1;
  return {
    kept,
    squeezed
  };
} // The current tab alone beside «Ещё» and still wider than the row (squeezed
// above): how it gives way (group build 16 returns GB16-1 and GB16-2, DEV's
// answer to question 1, 2026-11-22). It is shortened with an ellipsis while at
// least two letters stay before it; below that a tab with an icon draws its
// icon alone -- the whole glyph and the tab's padding, never a cut glyph or a
// one-letter stub -- and a tab of words keeps two letters and the ellipsis.
// When even that does not stand beside «Ещё (n)», the trigger gives way: it
// draws its glyph alone as a square (its words stay its name, as shrink="icon"
// does, C370). The current tab never goes into «Ещё».
//   tabRoom: the width the tab can have beside the trigger as it will be;
//   textRoom: the label's own width there; twoLetters: the label's width with
//   two letters and the ellipsis; iconOnly: the tab's width with its icon
//   alone, or null for a tab without one; moreGain: how much narrower the
//   trigger is with its glyph alone; compactTextRoom: the label's width
//   beside the trigger drawn as its glyph alone (measured; else textRoom and
//   the gain).
// The label is decided again beside the glyph-alone trigger before the tab
// gives up its words (group build 16 return GB16-5, 2026-11-22): the trigger
// keeps its name out of sight and as a tooltip, the current tab's name is the
// row's content -- an icon beside a bare chevron with 40-96 px empty and the
// whole name fitting there read as a fault. So: two letters or more beside
// «Ещё (n)»; else two letters or more (up to the whole word) beside the
// glyph alone; else the icon alone, the trigger keeping its words while the
// icon stands beside them; a tab of words keeps two letters.
// Answers {icon, compact}: the tab draws its icon alone; the trigger its glyph.

function squeezeStep({
  tabRoom,
  textRoom,
  twoLetters,
  iconOnly = null,
  moreGain = 0,
  compactTextRoom = null
}) {
  if (textRoom + TOLERANCE >= twoLetters) return {
    icon: false,
    compact: false
  };
  const besideGlyph = compactTextRoom ?? textRoom + moreGain;
  if (moreGain > 0 && besideGlyph + TOLERANCE >= twoLetters) return {
    icon: false,
    compact: true
  };
  if (iconOnly !== null) return {
    icon: true,
    compact: tabRoom + TOLERANCE < iconOnly && moreGain > 0
  };
  return {
    icon: false,
    compact: moreGain > 0
  };
} // The content box of a row that clips and has no scrollbar, in fractional
// pixels: clientWidth is a whole pixel, and a row 383.6 px wide read as 383 or
// 384 laid out differently (C54 return).

function rowRoom(list) {
  const style = getComputedStyle(list);
  const edges = ['borderInlineStartWidth', 'borderInlineEndWidth', 'paddingInlineStart', 'paddingInlineEnd'];
  return list.getBoundingClientRect().width - edges.reduce((sum, edge) => sum + (parseFloat(style[edge]) || 0), 0);
} // The width an element is laid out at, in fractional CSS pixels, before any
// transform of it or of an ancestor (its border box). getBoundingClientRect is
// a screen box: inside scale(.7) a 90 px tab reads 63, inside rotate() it reads
// the width of its rotated bounding box, and a row that compares such widths
// with its padding, a text measured in canvas or a ResizeObserver size mixes
// screen and layout pixels (docs hero study 2026-11-19, section 9). The used
// width of the computed style is the layout's own, with its fractions; a box
// without one (an inline box, an element not drawn) gives offsetWidth.

function layoutWidth(element) {
  if (!element) return 0;
  const style = getComputedStyle(element);
  const width = parseFloat(style.width);
  if (!Number.isFinite(width)) return element.offsetWidth || 0;
  if (style.boxSizing === 'border-box') return width;
  return ['paddingLeft', 'paddingRight', 'borderLeftWidth', 'borderRightWidth'].reduce((sum, edge) => sum + (parseFloat(style[edge]) || 0), width);
} // The block size of the same box (layoutWidth's other axis).

function layoutHeight(element) {
  if (!element) return 0;
  const style = getComputedStyle(element);
  const height = parseFloat(style.height);
  if (!Number.isFinite(height)) return element.offsetHeight || 0;
  if (style.boxSizing === 'border-box') return height;
  return ['paddingTop', 'paddingBottom', 'borderTopWidth', 'borderBottomWidth'].reduce((sum, edge) => sum + (parseFloat(style[edge]) || 0), height);
} // rowRoom in layout pixels: the row's content box before any transform, for a
// row whose items are measured with layoutWidth.

function layoutRowRoom(list) {
  const style = getComputedStyle(list);
  const edges = ['borderInlineStartWidth', 'borderInlineEndWidth', 'paddingInlineStart', 'paddingInlineEnd'];
  return layoutWidth(list) - edges.reduce((sum, edge) => sum + (parseFloat(style[edge]) || 0), 0);
} // A text measurer in an element's own face, or null without a canvas: the
// width «Ещё (7)» will have before its button draws it.

let measureCanvas = null;
function textWidth(element) {
  const style = getComputedStyle(element);
  measureCanvas ??= globalThis.document?.createElement('canvas') ?? null;
  const context = measureCanvas?.getContext?.('2d');
  if (!context) return null;
  context.font = style.font;
  if ('letterSpacing' in context) context.letterSpacing = style.letterSpacing === 'normal' ? '0px' : style.letterSpacing;
  return text => context.measureText(text).width;
} // extra(count) for a trigger whose text box shows label(count) now.

function triggerExtra(textBox, label) {
  const measure = textBox ? textWidth(textBox) : null;
  if (!measure) return null;
  const drawn = measure(textBox.textContent.trim());
  return count => measure(label(count)) - drawn;
} // The standard menu «Ещё» opens: sf-menu-context, a relation fetched when
// first used (SF.Loader.ensure with press: a press opens it, so the wait
// goes on while its code is on its way, GB18 L2 / GB19; never thrown), one per owner and field, on the body or in the open dialog. The
// one copy in core (defect TL-8): the sortable inserter and the handle's move
// menu place theirs through it too. null when no sf-menu-context came (no
// Loader, or the relation failed): an element that never upgrades opens
// nothing. setup(menu) runs once on a new menu, for the listeners an owner
// adds beside select.

async function standardMenu(owner, field, select, {
  setup
} = {}) {
  await globalThis.SF?.Loader?.ensure?.(['sf-menu-context'], {
    press: true
  });
  if (owner[field]?.isConnected) return owner[field];
  if (!globalThis.customElements?.get('sf-menu-context')) return null;
  const doc = owner.ownerDocument || globalThis.document;
  const menu = doc.createElement('sf-menu-context');
  menu.setAttribute('popup', '');
  if (select) menu.addEventListener('sf-menu-context-select', event => select(event.detail?.id, event));
  setup?.(menu);
  (owner.closest('dialog[open]') || doc.body).append(menu);
  owner[field] = menu;
  return menu;
} // ─── Rows of actions and tools (owner decision C155, 2026-11-14) ─────────────
// The one row engine of the Framework: the navigation rows above (sf-tabs,
// sf-contents, sf-menu) and the action and tool rows below (sf-header-page's
// actions, sf-input-rich's toolbar, .sf-button-group) share the measuring and
// the rule. What does not fit leaves for «Ещё»: from the end by default, by
// an author's priority where one is given (priority="1" is the most important,
// a bigger number leaves sooner, an item without one before every numbered
// item); the main action, a pressed or current item and priority="pin" never
// leave (C155 (3)). A toolbar's units are its groups: a group leaves whole and
// takes its separator with it (C155 (4)).
// An author's priority as the engine reads it: a whole number from 1, pin, or
// nothing (leaves first, the last first).

function readPriority(value) {
  if (value === null || value === undefined) return {
    rank: Infinity,
    pin: false
  };
  const text = String(value).trim().toLowerCase();
  if (text === 'pin') return {
    rank: 0,
    pin: true
  };
  const number = Number(text);
  return Number.isFinite(number) && text !== '' ? {
    rank: number,
    pin: false
  } : {
    rank: Infinity,
    pin: false
  };
} // The span of some units laid side by side: their widths, the row's gap
// between neighbours and, where two neighbours belong to different groups, a
// separator with the gap on each of its sides.

function spanOfUnits(units, gap, separator, indices) {
  let span = 0;
  indices.forEach((at, n) => {
    if (n) {
      span += gap;
      if (separator && units[indices[n - 1]].group !== units[at].group) span += separator + gap;
    }

    span += units[at].width;
  });
  return span;
} // Which units stay in a row that is room wide. units: [{width, rank, pin,
// group}] in the row's order; more: the width «Ещё» adds when it shows (its
// own width, the gap before it and, in a toolbar, its separator). Answers the
// indices that stay, in order, and the ones that left; every unit stays when
// all fit. The units that leave go by rank, the biggest first, and among equal
// ranks the last first; a pinned unit never leaves, even when the pinned ones
// alone do not fit (the row then clips, as a current tab is squeezed).

function fitByPriority({
  units,
  gap = 0,
  separator = 0,
  room,
  more = 0
}) {
  const all = units.map((_, at) => at);
  const whole = spanOfUnits(units, gap, separator, all);
  if (whole <= room + TOLERANCE) return {
    kept: all,
    out: [],
    span: whole,
    fits: true
  };
  const order = all.filter(at => !units[at].pin).sort((a, b) => units[b].rank - units[a].rank || b - a);
  const kept = all.slice();
  const out = [];

  const used = () => spanOfUnits(units, gap, separator, kept) + (kept.length ? more : more - gap);

  while (order.length && used() > room + TOLERANCE) {
    const at = order.shift();
    kept.splice(kept.indexOf(at), 1);
    out.push(at);
  }

  const span = used();
  return {
    kept,
    out: out.sort((a, b) => a - b),
    span,
    fits: span <= room + TOLERANCE
  };
} // The box an element draws: a Framework host with display: contents (sf-button,
// sf-button-icon) has none of its own, so its first drawn child's.

function drawnBox(element) {
  let box = element;

  while (box && getComputedStyle(box).display === 'contents') box = box.firstElementChild;

  return box ? box.getBoundingClientRect() : {
    width: 0,
    height: 0,
    left: 0,
    right: 0,
    top: 0,
    bottom: 0
  };
} // Every element's drawn width with all of them shown, in one task: the class
// that takes an element out of the row is lifted for the measure and put back
// before anything is painted (the row never draws all its items at once).

function measureShown(elements, outClass) {
  const was = elements.map(element => element.classList.contains(outClass));

  for (const element of elements) element.classList.remove(outClass);

  const widths = elements.map(element => drawnBox(element).width);
  elements.forEach((element, at) => element.classList.toggle(outClass, was[at]));
  return widths;
} // A row of actions or tools laid out by the rule above, in one task.
// row: the flex row; units: [{element, rank, pin, group}]; more: the «Ещё»
// element (inside the row, last); moreSeparator: a separator before it (a
// toolbar's), separators: [{element, after: group}] -- a separator standing
// after a group, shown only between two groups that keep something; outClass:
// the row's own class that takes an element out (display: none); room: the
// room the row has, when it is not the row's own content box (a row sized by
// its content). Answers {out: the indices that left, fits: whether what
// stays fits the room}.

function layoutActionRow({
  row,
  units,
  more,
  moreSeparator = null,
  separators = [],
  outClass,
  room = null
}) {
  const style = getComputedStyle(row);
  const gap = parseFloat(style.columnGap) || 0;
  const elements = units.map(unit => unit.element);
  const extra = [more, moreSeparator, ...separators.map(one => one.element)].filter(Boolean);
  const widths = measureShown([...elements, ...extra], outClass);
  const moreWidth = widths[elements.length];
  const separatorWidth = separators.length || moreSeparator ? Math.max(0, ...widths.slice(elements.length + 1)) : 0;
  const measured = units.map((unit, at) => ({ ...unit,
    width: widths[at]
  }));
  const {
    out,
    fits
  } = fitByPriority({
    units: measured,
    gap,
    separator: separatorWidth,
    room: room ?? rowRoom(row),
    more: moreWidth + gap + (moreSeparator ? separatorWidth + gap : 0)
  });
  const gone = new Set(out);
  elements.forEach((element, at) => element.classList.toggle(outClass, gone.has(at))); // A separator stands after its group only while that group and a group
  // after it both keep something: an emptied group leaves with its separator,
  // and none stands first or last.

  const keeps = group => units.some((unit, at) => unit.group === group && !gone.has(at));

  const groups = [...new Set(units.map(unit => unit.group))];

  for (const {
    element,
    after
  } of separators) {
    const later = groups.slice(groups.indexOf(after) + 1);
    element.classList.toggle(outClass, !(keeps(after) && later.some(keeps)));
  }

  more?.classList.toggle(outClass, !out.length);
  moreSeparator?.classList.toggle(outClass, !out.length || gone.size === units.length);
  return {
    out,
    fits
  };
} // ─── «Ещё» of an action or tool row ──────────────────────────────────────────
// Whether an action is the row's main one: a filled sf-button (no appearance,
// or default) -- one per row (C116, C161 (3)).

function isMainAction(element) {
  if (!element?.matches?.('sf-button, .sf-button')) return false;
  const look = element.getAttribute('appearance') ?? element.getAttribute('variant');
  return look === null || look === '' || look === 'default' || look === 'filled';
} // Whether a toggle in a row is on: a pressed sf-button or icon button, or a
// button saying aria-pressed="true".

function isPressed(element) {
  if (!element) return false;
  const value = element.getAttribute('pressed');
  if (value !== null && value !== 'false') return true;
  return element.getAttribute('aria-pressed') === 'true' || element.querySelector?.(':scope > button[aria-pressed="true"]') != null;
} // The control a row item is pressed through: its own button or link.

function controlOf(element) {
  if (!element) return null;
  if (element.matches('button, a[href]')) return element;
  return element.querySelector(':scope > button, :scope > a[href], button, a[href]') || element;
} // The menu row an action of a row becomes in «Ещё»: its words, its icon, and
// a check when it is a pressed toggle (C155 (6), (7)).

function actionEntry(element, id) {
  const control = controlOf(element);
  const text = (element.getAttribute('text') || element.getAttribute('aria-label') || element.getAttribute('title') || control?.getAttribute('aria-label') || element.textContent || '').trim();
  const icon = element.getAttribute('icon-start') || element.getAttribute('icon') || element.getAttribute('icon-end') || control?.querySelector?.('.sf-icon')?.textContent.trim() || undefined;
  const entry = {
    id: String(id),
    text,
    icon: icon || undefined
  };
  const toggle = element.hasAttribute('pressed') || control?.hasAttribute?.('aria-pressed');

  if (toggle) {
    entry.kind = 'check';
    entry.checked = isPressed(element);
  }

  if (element.hasAttribute('disabled') || control?.disabled || control?.getAttribute?.('aria-disabled') === 'true') entry.disabled = true;
  return entry;
} // The «Ещё» menu of a row: the standard sf-menu-context (standardMenu), named
// «Ещё», on the row's size and density, listing entries; toggled from anchor.

async function openRowMenu(owner, {
  anchor,
  entries,
  select,
  label,
  size = '1'
}) {
  if (!entries.length) return null;
  const menu = await standardMenu(owner, '_sfRowMoreMenu', (id, event) => owner._sfRowMoreSelect?.(id, event));
  if (!menu) return null;
  owner._sfRowMoreSelect = select;
  if (label) menu.setAttribute('aria-label', label);
  menu.setAttribute('size', size);
  (0,_density_js__WEBPACK_IMPORTED_MODULE_0__.followDensity)(menu, owner);
  menu.entries = entries;
  menu.toggleFor(anchor);
  return menu;
}

/***/ },

/***/ "51250bf01ab0"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   PREPAINT_READER: () => (/* binding */ PREPAINT_READER),
/* harmony export */   STORAGE_PREFIX: () => (/* binding */ STORAGE_PREFIX),
/* harmony export */   createPreferences: () => (/* binding */ createPreferences),
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
// SF.Preferences: what a person changes about how a thing looks -- column
// order, widths, sort, density, a menu's column widths -- kept one way for
// every component (owner, 2026-10-14; ui-control
// control/designs/2026-10-14-view-preferences.md).
//
// - A preference is a plain JSON value under a key `<component>/<instance>`,
//   e.g. `sf-table/cms.solutions`. No key, nothing is kept.
// - It is read synchronously, so a component applies it before its first
//   paint: the skeleton is already in the person's order.
// - The browser keeps a copy always (localStorage `sf-pref:<key>`), the cache
//   a first paint can read. A host that keeps preferences for its user
//   (Larena) plugs in with useHost(); its values win over the cache, and every
//   write goes to it as well, debounced per key.
// - A page can preload the host's values: preload({key: value}), or a
//   <script type="application/json" data-sf-preferences> (or id
//   "sf-preferences") in the page, read before the first value is.
//
// The registry lives on globalThis.SF: every bundle carries its own copy of
// this module, and two copies with two caches would disagree.
const PREFIX = 'sf-pref:';
const DELAY = 400;
const KEY = /^[\w.*:-]+(?:\/[\w.*:/-]+)?$/u;

function storage() {
  try {
    return globalThis.localStorage ?? null;
  } catch {
    return null;
  }
}

function validKey(key) {
  return typeof key === 'string' && key.length > 0 && key.length <= 200 && KEY.test(key);
}

function same(a, b) {
  try {
    return JSON.stringify(a) === JSON.stringify(b);
  } catch {
    return false;
  }
}

function plain(value) {
  return value === null || value === undefined ? null : JSON.parse(JSON.stringify(value));
}

function createPreferences() {
  const host = {
    adapter: null,
    values: new Map()
  };
  const listeners = new Map();
  const timers = new Map(); // The page's own block of the host's values, read once, before the first
  // read: a component may connect before this module's start-up ran.

  let inlineRead = false;

  const readInline = () => {
    if (inlineRead) return;
    const node = globalThis.document?.querySelector?.('script[type="application/json"][data-sf-preferences], script#sf-preferences[type="application/json"]');
    if (!node) return;
    inlineRead = true;

    try {
      api.preload(JSON.parse(node.textContent || '{}'));
    } catch {
      /* not JSON: ignored */
    }
  };

  const notify = (key, value) => {
    for (const listener of listeners.get(key) ?? []) {
      try {
        listener(plain(value), key);
      } catch (error) {
        console.error('SF.Preferences listener failed', key, error);
      }
    }
  };

  const readCache = key => {
    const store = storage();
    if (!store) return null;

    try {
      const raw = store.getItem(PREFIX + key);
      return raw === null ? null : JSON.parse(raw);
    } catch {
      return null;
    }
  };

  const writeCache = (key, value) => {
    const store = storage();
    if (!store) return;

    try {
      if (value === null) store.removeItem(PREFIX + key);else store.setItem(PREFIX + key, JSON.stringify(value));
    } catch {// A full or refused storage keeps the value for this page only.
    }
  };

  const saveToHost = key => {
    clearTimeout(timers.get(key));
    timers.delete(key);
    const adapter = host.adapter;
    if (!adapter) return;
    const value = host.values.has(key) ? host.values.get(key) : readCache(key);

    try {
      const answer = value === null ? adapter.remove?.(key) : adapter.save?.(key, plain(value));
      Promise.resolve(answer).catch(error => console.warn('SF.Preferences: the host did not keep', key, error));
    } catch (error) {
      console.warn('SF.Preferences: the host did not keep', key, error);
    }
  };

  const schedule = key => {
    if (!host.adapter) return;
    clearTimeout(timers.get(key));
    timers.set(key, setTimeout(() => saveToHost(key), DELAY));
  };

  const api = {
    // The value for a key: the host's when it gave one, else this browser's.
    read(key) {
      if (!validKey(key)) return null;
      readInline();
      if (host.values.has(key)) return plain(host.values.get(key));
      return plain(readCache(key));
    },

    // Several keys from the most general to the most particular, merged field
    // by field: `sf-table/*` (the person's tables) under `sf-table/<instance>`.
    readMerged(...keys) {
      const merged = {};
      let found = false;

      for (const key of keys.flat()) {
        const value = api.read(key);

        if (value && typeof value === 'object' && !Array.isArray(value)) {
          Object.assign(merged, value);
          found = true;
        }
      }

      return found ? merged : null;
    },

    write(key, value) {
      if (!validKey(key)) return false;
      const next = plain(value); // The value already kept is not written again: a component restoring
      // what the host gave it (sf-resizer's value) sent it back to the host on
      // every load (docs trial 5).

      if (JSON.stringify(api.read(key)) === JSON.stringify(next)) return true;
      if (host.values.has(key)) host.values.set(key, next);
      writeCache(key, next);
      schedule(key);
      return true;
    },

    // «Сбросить вид»: gone from both.
    remove(key) {
      if (!validKey(key)) return false;
      if (host.values.has(key)) host.values.set(key, null);
      writeCache(key, null);
      schedule(key);
      notify(key, null);
      return true;
    },

    subscribe(key, listener) {
      if (!validKey(key) || typeof listener !== 'function') return () => {};
      if (!listeners.has(key)) listeners.set(key, new Set());
      listeners.get(key).add(listener);
      return () => listeners.get(key)?.delete(listener);
    },

    // The host's values for this person. Each that differs from this
    // browser's copy replaces it and is announced, so a component re-applies.
    preload(values) {
      if (!values || typeof values !== 'object') return;

      for (const [key, value] of Object.entries(values)) {
        if (!validKey(key)) continue;
        const next = plain(value);
        const before = api.read(key);
        host.values.set(key, next);
        writeCache(key, next);
        if (!same(before, next)) notify(key, next);
      }
    },

    // {save(key, value), remove(key), load?(keys) → Promise<{key: value}>}.
    useHost(adapter) {
      if (!adapter || typeof adapter.save !== 'function') throw new TypeError('A preferences host saves: {save(key, value)}');
      host.adapter = adapter;
      return api;
    },

    // Asks the host for keys it has not given yet (a component that appears
    // after the page loaded).
    async load(keys) {
      const wanted = [].concat(keys).filter(key => validKey(key) && !host.values.has(key));
      if (!wanted.length || typeof host.adapter?.load !== 'function') return;

      try {
        api.preload(await host.adapter.load(wanted));
      } catch (error) {
        console.warn('SF.Preferences: the host did not answer', wanted, error);
      }
    },

    get hosted() {
      return Boolean(host.adapter);
    },

    // Writes still waiting go now (a page that is leaving).
    flush() {
      for (const key of [...timers.keys()]) saveToHost(key);
    }

  }; // Another tab changed a preference.

  globalThis.addEventListener?.('storage', event => {
    if (!event.key?.startsWith(PREFIX) || event.storageArea !== storage()) return;
    const key = event.key.slice(PREFIX.length);
    if (host.values.has(key)) return;
    let value = null;

    try {
      value = event.newValue === null ? null : JSON.parse(event.newValue);
    } catch {
      value = null;
    }

    notify(key, value);
  });
  globalThis.addEventListener?.('pagehide', () => api.flush());
  readInline();
  return Object.freeze(api);
}

if (typeof globalThis !== 'undefined') {
  globalThis.SF = globalThis.SF || {};
  if (!globalThis.SF.Preferences) globalThis.SF.Preferences = createPreferences();
}

const Preferences = globalThis.SF?.Preferences;
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Preferences);
 // Before the first paint (GB21, Docara K-13, decision C438): the browser's
// copy of a preference is a public format -- localStorage `sf-pref:<key>`,
// the JSON of its value -- so a page reads it in <head>, before the Framework
// has run, and applies it without a copy of its own (the theme-first-paint
// pattern). PREPAINT_READER is the reader to print there, word for word (ES5,
// no module): sfPreference(key) answers the kept value or null. It reads the
// browser's copy only: a host that keeps preferences for its user prints them
// with the page (preload, the data-sf-preferences block).

const STORAGE_PREFIX = PREFIX;
const PREPAINT_READER = "function sfPreference(key){try{return JSON.parse(localStorage.getItem('sf-pref:'+key)||'null')}catch(e){return null}}";

/***/ },

/***/ "64feefebb417"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   THEME_ICONS: () => (/* binding */ THEME_ICONS),
/* harmony export */   cycleItems: () => (/* binding */ cycleItems),
/* harmony export */   cycleState: () => (/* binding */ cycleState),
/* harmony export */   hasCycle: () => (/* binding */ hasCycle),
/* harmony export */   loaderOwnsTheme: () => (/* binding */ loaderOwnsTheme),
/* harmony export */   nextTheme: () => (/* binding */ nextTheme),
/* harmony export */   parseCycle: () => (/* binding */ parseCycle),
/* harmony export */   preloadControlIcons: () => (/* binding */ preloadControlIcons),
/* harmony export */   preloadSwitchIcons: () => (/* binding */ preloadSwitchIcons),
/* harmony export */   pressCycle: () => (/* binding */ pressCycle),
/* harmony export */   switchIconEntries: () => (/* binding */ switchIconEntries),
/* harmony export */   themeCycleFollow: () => (/* binding */ themeCycleFollow),
/* harmony export */   themeCycleValues: () => (/* binding */ themeCycleValues),
/* harmony export */   themePreference: () => (/* binding */ themePreference),
/* harmony export */   visibleTheme: () => (/* binding */ visibleTheme),
/* harmony export */   warnCycleToggle: () => (/* binding */ warnCycleToggle),
/* harmony export */   warnThemeNotOwned: () => (/* binding */ warnThemeNotOwned)
/* harmony export */ });
// One button, several values (docs review R039, owner decision D11d;
// research ui-control control/research/2026-11-08-cycle-button.md).
//
// sf-button and sf-button-icon share this: the `cycle` setting is a list of
// items shaped like sf-segmented's items ({value, label, icon} and an
// optional `pressed`, which draws the item with the pressed look), `value`
// is the current item, and a press moves to the next item and wraps. The
// `theme-cycle` setting draws a ready theme switch over SF.Loader's theme
// (the same contract as sf-segmented's theme-switch: themePreference,
// setTheme, sf-theme-change).
//
// The name and the icon say the current value («Тема: тёмная»), the tooltip
// says the current and the next («Тема: тёмная. Нажмите — как в системе»),
// and a polite live region says the new value after a press. A cycle is a
// plain button: it carries no aria-pressed, so pressed, label-pressed and
// text-pressed are ignored beside it (with one console warning).
const THEME_VALUES = ['system', 'light', 'dark']; // «Как в системе» in a cycle is the half-dark, half-light circle (D11d): a
// monitor alone does not say a theme.

const THEME_ICONS = Object.freeze({
  system: 'contrast',
  light: 'light_mode',
  dark: 'dark_mode'
});

function parseList(source) {
  if (Array.isArray(source)) return source;
  const text = String(source ?? '').trim();
  if (!text) return [];

  if (text.startsWith('[')) {
    try {
      const parsed = JSON.parse(text);
      return Array.isArray(parsed) ? parsed : [];
    } catch {
      return [];
    }
  } // value::label::flags|… as sf-segmented's items take it; a flag icon=<name>
  // names the icon, pressed draws the pressed look.


  return text.split('|').map(entry => {
    const [value, label = value, flags = ''] = entry.split('::');
    const list = flags.split(',').map(flag => flag.trim()).filter(Boolean);
    const icon = list.find(flag => flag.startsWith('icon='));
    return {
      value: value.trim(),
      label: label.trim(),
      icon: icon ? icon.slice(5) : '',
      pressed: list.includes('pressed')
    };
  });
}
/** The cycle's items, normalised: a value each, once, in the given order. */

/** Reads the attribute's JSON or value::label::flags form; a list stays a list. */


function parseCycle(value) {
  return parseList(value);
}
function cycleItems(source) {
  const seen = new Set();
  return parseList(source).map((item, index) => {
    const one = typeof item === 'string' ? {
      value: item,
      label: item
    } : item;
    if (!one || typeof one !== 'object') return null;
    const value = String(one.value ?? one.id ?? index).trim();
    if (!value || seen.has(value)) return null;
    seen.add(value);
    return {
      value,
      label: String(one.label ?? one.text ?? value),
      icon: String(one.icon || ''),
      lang: String(one.lang || '').trim(),
      pressed: Boolean(one.pressed)
    };
  }).filter(Boolean);
}
/** The themes a theme-cycle offers: all three, or the two it names. */

function themeCycleValues(attribute) {
  const named = String(attribute ?? '').trim().toLowerCase().split(/[\s,]+/u).map(word => word === 'auto' ? 'system' : word).filter(word => THEME_VALUES.includes(word));
  const unique = [...new Set(named)]; // Two themes without «as the system» flip the visible theme; anything else
  // (empty, one word, all three) is the full cycle.

  if (unique.length === 2 && !unique.includes('system')) return ['light', 'dark'];
  return THEME_VALUES;
}

const opposite = theme => theme === 'dark' ? 'light' : 'dark';

function loader() {
  return globalThis.SF?.Loader;
}
/**
 * False when the page's host draws the theme itself and started the Loader
 * with `theme: false` (SF_BOOT_CONFIG.theme): the Loader then neither reads
 * nor sets a theme, and its `theme` stays at the value it began with.
 */


function loaderOwnsTheme() {
  return loader()?.themeEnabled !== false;
}
/**
 * The theme drawn now (light or dark), whatever the preference. The Loader's
 * own value counts only while the Loader owns the theme; under a host that
 * owns it (R076: a Docara example frame) the document says what is drawn.
 */

function visibleTheme() {
  const theme = loaderOwnsTheme() ? loader()?.theme : undefined;
  if (theme === 'dark' || theme === 'light') return theme;
  const root = globalThis.document?.documentElement;
  if (root?.classList?.contains('theme-dark')) return 'dark';
  if (root?.classList?.contains('theme-light')) return 'light';
  return globalThis.matchMedia?.('(prefers-color-scheme: dark)')?.matches ? 'dark' : 'light';
}
/** What the person chose: system, light or dark. */

function themePreference() {
  const preference = loader()?.themePreference;
  return THEME_VALUES.includes(preference) ? preference : 'system';
}
/**
 * The owner's order (D11d): first the theme opposite to the visible one,
 * then the other, then «as the system». It needs the value before the
 * current one: from an explicit theme reached from the other explicit theme
 * the next is system; from system, or from a theme the page loaded with, the
 * opposite theme. Two themes: always the opposite of the visible theme.
 */

function nextTheme({
  values,
  current,
  previous
}) {
  if (!values.includes('system')) return opposite(visibleTheme());
  if (current === 'system') return opposite(visibleTheme());
  if (previous && previous !== 'system' && previous === opposite(current)) return 'system';
  return opposite(current);
}
/**
 * The cycle state the template reads: {items, item, next, index, name,
 * tooltip}. `words(key, vars)` gives the element's words; `base` is the
 * button's own name (aria-label, or the text of an sf-button).
 */

function hasCycle(host) {
  if (host.hasAttribute('theme-cycle')) return true;
  const own = host.getProp?.('cycle');
  return Boolean(host.hasAttribute('cycle') || Array.isArray(own) && own.length);
}
function cycleState(host, {
  base = '',
  words
}) {
  if (host.hasAttribute('theme-cycle')) {
    const values = themeCycleValues(host.getAttribute('theme-cycle'));
    const two = !values.includes('system');
    const current = two ? visibleTheme() : themePreference();

    const label = value => words(`theme-${value}`);

    const items = values.map(value => ({
      value,
      label: label(value),
      icon: THEME_ICONS[value],
      lang: '',
      pressed: false
    }));
    const item = items.find(one => one.value === current) ?? items[0];
    const nextValue = nextTheme({
      values,
      current: item.value,
      previous: host.__sfCyclePrevious
    });
    const next = items.find(one => one.value === nextValue) ?? items[0];
    const title = base || words('theme');
    const now = item.value === 'system' ? words('theme-system-now', {
      vars: {
        theme: label(visibleTheme())
      }
    }) : item.label;
    const name = `${title}: ${now}`;
    return {
      theme: true,
      items,
      item,
      next,
      name,
      tooltip: words('cycle-next', {
        vars: {
          name,
          next: next.label
        }
      })
    };
  }

  const items = cycleItems(host.getProp?.('cycle') ?? host.getAttribute('cycle'));
  if (!items.length) return null;
  const at = Math.max(0, items.findIndex(one => one.value === (host.getAttribute('value') ?? '')));
  const item = items[at];
  const next = items[(at + 1) % items.length];
  const name = base ? `${base}: ${item.label}` : item.label;
  return {
    theme: false,
    items,
    item,
    next,
    name,
    tooltip: words('cycle-next', {
      vars: {
        name,
        next: next.label
      }
    })
  };
}
/** A cycle beside a toggle's settings: the toggle's are ignored, said once. */

function warnCycleToggle(host, names) {
  const given = names.filter(name => host.hasAttribute(name));
  if (!given.length || host.__sfCycleWarned) return;
  host.__sfCycleWarned = true;
  globalThis.console?.warn?.(`[SIMAI Framework] ${host.localName}: cycle and theme-cycle are not toggles; ${given.join(', ')} ignored.`);
}
/**
 * A theme cycle whose press cannot move the theme says why, once per
 * element (R076): a host that owns the theme (the Loader started with
 * `theme: false`), or no Loader at all. The button stays where it is and
 * sends no change.
 */

function warnThemeNotOwned(host) {
  if (host.__sfThemeWarned) return;
  host.__sfThemeWarned = true;
  const reason = loader() ? 'the page\'s theme belongs to its host (the Loader runs with theme: false); a host that hands the theme to the Loader makes it work (a Docara example: theme_switch=true)' : 'SF.Loader is absent';
  globalThis.console?.warn?.(`[SIMAI Framework] ${host.localName} theme-cycle: the press changes nothing: ${reason}.`);
}
/**
 * A person's press of a cycle: the next value, the change event and the
 * announcement. Answers true when it moved.
 */

function pressCycle(host, state) {
  if (!state) return false;
  const previous = state.item.value;
  const value = state.next.value; // Said after the drawing that follows: the flag first, as the drawing may
  // come at once.

  const before = host.__sfCyclePrevious;
  host.__sfCycleAnnounce = true;
  host.__sfCyclePrevious = previous;

  if (state.theme) {
    // The Loader moves the page first, so a listener of change finds the
    // page in the theme it chose; a Loader that cannot (absent, or the
    // theme switched off) leaves the cycle where it is.
    host.__sfCycleExpect = value;

    if (loader()?.setTheme?.(value) !== true) {
      warnThemeNotOwned(host);
      host.__sfCycleAnnounce = false;
      host.__sfCyclePrevious = before;
      host.__sfCycleExpect = undefined;
      return false;
    }
  } else {
    host.setAttribute('value', value);
  }

  host.requestComponentUpdate?.('value');
  const item = state.items.find(one => one.value === value) ?? null;
  host.sfEmit('change', {
    previous,
    value,
    item: item ? { ...item
    } : null
  });
  return true;
}
/**
 * sf-theme-change for a theme cycle: a theme set elsewhere (another switch,
 * SF.Loader.setTheme) starts the order afresh from what is shown.
 */

function themeCycleFollow(host) {
  if (!host.hasAttribute('theme-cycle')) return;
  const values = themeCycleValues(host.getAttribute('theme-cycle'));
  const now = values.includes('system') ? themePreference() : visibleTheme();
  if (host.__sfCycleExpect !== now) host.__sfCyclePrevious = undefined;
  host.__sfCycleExpect = undefined;
  host.requestComponentUpdate?.('theme-cycle');
} // The icons a control can switch to, asked for before it switches (R074).
// Only the icon on screen was tracked, so the first press that showed another
// one asked the subset service for a grown font on the click, and the new
// icon stayed blank while the service built it (up to ~30 s when it was busy).
// Asked for when the control is drawn, the names join the page's first icon
// request (held until the Loader is ready); a control added later costs one
// grown font off the click.

/**
 * The icon entries ({icon, filled}) a cycle, a theme cycle or a toggle can
 * show. `icons` are a toggle's own icon names: with `pressed` present they
 * are drawn filled while on, so both forms are asked for. `filled` is the
 * control's own filled setting (every form filled).
 */

function switchIconEntries(host, {
  icons = [],
  filled = false
} = {}) {
  const entries = [];

  const add = (icon, fill) => {
    const name = String(icon || '').trim();
    if (name) entries.push({
      icon: name,
      filled: Boolean(fill || filled)
    });
  };

  if (host.hasAttribute('theme-cycle')) {
    themeCycleValues(host.getAttribute('theme-cycle')).forEach(value => add(THEME_ICONS[value], false));
  } else if (hasCycle(host)) {
    cycleItems(host.getProp?.('cycle') ?? host.getAttribute('cycle')).forEach(item => add(item.icon, item.pressed));
  } else if (host.hasAttribute('pressed')) {
    icons.forEach(icon => {
      add(icon, false);
      add(icon, true);
    });
  }

  const seen = new Set();
  return entries.filter(entry => {
    const key = `${entry.icon}|${entry.filled}`;
    if (seen.has(key)) return false;
    seen.add(key);
    return true;
  });
}
/**
 * Asks the Loader for these icon entries once per distinct list (a render
 * that draws the same items asks nothing). Answers the number of new names.
 */

function preloadControlIcons(host, entries) {
  if (!Array.isArray(entries) || !entries.length) return 0;
  const key = JSON.stringify(entries);
  if (host.__sfPreloadedIcons === key) return 0;
  const preload = loader()?.preloadIcons;
  if (typeof preload !== 'function') return 0;
  host.__sfPreloadedIcons = key;
  return preload.call(loader(), entries) || 0;
}
/** switchIconEntries, asked for. */

function preloadSwitchIcons(host, options = {}) {
  return preloadControlIcons(host, switchIconEntries(host, options));
}

/***/ },

/***/ "3267d93fb0d3"
(module, __webpack_exports__, __webpack_require__) {

__webpack_require__.a(module, async (__webpack_handle_async_dependencies__, __webpack_async_result__) => { try {
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   SfSmartMenu: () => (/* binding */ SfSmartMenu)
/* harmony export */ });
/* harmony import */ var _core_js_smart_base__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("deb1a4d61565");
/* harmony import */ var _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("5b7d7695b41b");
/* harmony import */ var _core_js_instance_path__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__("e92fd2d1a38c");
/* harmony import */ var _core_js_position_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__("116963e5e31b");
/* harmony import */ var _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__("bf0cea966575");
/* harmony import */ var _core_js_breakpoints_js__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__("1373e294ec38");
/* harmony import */ var _core_js_overflow_row_js__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__("2db3a835ac11");
/* harmony import */ var _core_js_deprecations_js__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__("d3818183b14c");
/* harmony import */ var _core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__("4dcf76c21762");
/* harmony import */ var _core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__("18003344cff0");
/* harmony import */ var _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__("a28baf77341d");
/* harmony import */ var _component_icon_buttons_js_name_tooltip_js__WEBPACK_IMPORTED_MODULE_11__ = __webpack_require__("2abe37330ca5");
/* harmony import */ var _js_templates_default__WEBPACK_IMPORTED_MODULE_12__ = __webpack_require__("e29406217b0b");
/* harmony import */ var _helpers_cycle_js__WEBPACK_IMPORTED_MODULE_13__ = __webpack_require__("64feefebb417");
/* harmony import */ var _items_mjs__WEBPACK_IMPORTED_MODULE_14__ = __webpack_require__("7332c9a6d69c");
/* harmony import */ var _scss_index_scss__WEBPACK_IMPORTED_MODULE_15__ = __webpack_require__("831ef45545b2");
/* harmony import */ var _core_js_data_follow_mjs__WEBPACK_IMPORTED_MODULE_16__ = __webpack_require__("5a83de239957");
/* harmony import */ var _data_mjs__WEBPACK_IMPORTED_MODULE_17__ = __webpack_require__("21b4758553cc");
/* harmony import */ var _component_json__WEBPACK_IMPORTED_MODULE_18__ = __webpack_require__("e0fa46ed075f");
/* harmony import */ var _aliases_json__WEBPACK_IMPORTED_MODULE_19__ = __webpack_require__("97168578e30d");
/* harmony import */ var _lang_index_mjs__WEBPACK_IMPORTED_MODULE_20__ = __webpack_require__("6524dc930b5f");
var __webpack_async_dependencies__ = __webpack_handle_async_dependencies__([_core_js_smart_base__WEBPACK_IMPORTED_MODULE_0__, _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__, _core_js_instance_path__WEBPACK_IMPORTED_MODULE_2__, _core_js_position_js__WEBPACK_IMPORTED_MODULE_3__, _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__, _core_js_deprecations_js__WEBPACK_IMPORTED_MODULE_7__, _core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_8__, _core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9__, _js_templates_default__WEBPACK_IMPORTED_MODULE_12__]);
([_core_js_smart_base__WEBPACK_IMPORTED_MODULE_0__, _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__, _core_js_instance_path__WEBPACK_IMPORTED_MODULE_2__, _core_js_position_js__WEBPACK_IMPORTED_MODULE_3__, _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__, _core_js_deprecations_js__WEBPACK_IMPORTED_MODULE_7__, _core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_8__, _core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9__, _js_templates_default__WEBPACK_IMPORTED_MODULE_12__] = __webpack_async_dependencies__.then ? (await __webpack_async_dependencies__)() : __webpack_async_dependencies__);
/* harmony import */ var _core_js_smart_base__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_core_js_smart_base__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _core_js_instance_path__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_core_js_instance_path__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _core_js_position_js__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_core_js_position_js__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var _core_js_deprecations_js__WEBPACK_IMPORTED_MODULE_7___default = /*#__PURE__*/__webpack_require__.n(_core_js_deprecations_js__WEBPACK_IMPORTED_MODULE_7__);
/* harmony import */ var _core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9___default = /*#__PURE__*/__webpack_require__.n(_core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9__);
// sf-menu: site navigation built from data -- a site's sections, a cabinet's
// pages, a documentation tree -- drawn as the class menu (src/component/menu),
// so its styles apply and nothing of them is forked (owner, 2026-10-25). The
// items come from `items` (an array, or the same as JSON) or from a nested
// <ul><li><a> written inside the element.
//
// It is the WAI-ARIA disclosure navigation pattern, not an application menu:
// native links in a named <nav>, a branch's button with aria-expanded and
// aria-controls, the current page marked aria-current="page". Tab walks the
// links and the buttons; Enter and Space are the button's; Escape closes the
// innermost open panel only and gives the focus back to its button.
//
// The element draws the class markup and keeps its state itself: open
// branches, the current page, the panel a row that does not fit becomes. The
// markup carries data-sf-menu-owned, so the class runtime -- loaded beside it
// for the sheet -- leaves it alone and two owners never toggle one branch.











 // The icon buttons' shared name tooltip: a rail row (data-sf-name-tip) shows
// its name beside it on hover, keyboard focus and a long press (group build
// 21). One listener set per page, whatever bundles carry the file.




 // An item spelled the first release's way (key, text, title) is noted on the
// page's deprecation list until the date it leaves (journal record
// sf-menu-item-field-aliases).

(0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.onItemAlias)((from, to) => (0,_core_js_deprecations_js__WEBPACK_IMPORTED_MODULE_7__.noteDeprecated)({
  component: 'sf-menu',
  kind: 'property',
  attribute: 'items',
  from,
  to,
  remove_after: '2027-01-01'
}));





 // Only the words on screen ship in the bundle, English only (owner decision
// C282): Russian and every other language come from a language file. The
// title, settings and events stay in the language files for the Studio and the
// docs (localization study LC-2).
// Prefer the helper Core published; an isolated bundle uses its own copy.

const positioning = () => globalThis.SF?.Position || (_core_js_position_js__WEBPACK_IMPORTED_MODULE_3___default()); // From its component.json (standard simai.smart-component 1.3.8 §3, §4, §8,
// §11): the settings are attributes and properties made by
// core/js/element-manifest.js, the button's word is lang/<locale>.json, the
// actions answer outcomes, and the old event names sf-menu:navigate and
// sf-menu:toggle are dated aliases of sf-menu-navigate and sf-menu-toggle.


const MenuElement = (0,_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__.elementFromManifest)(_component_json__WEBPACK_IMPORTED_MODULE_18__, {
  base: (_core_js_smart_base__WEBPACK_IMPORTED_MODULE_0___default()),
  lang: _lang_index_mjs__WEBPACK_IMPORTED_MODULE_20__.files,
  source: 'ru',
  aliases: _aliases_json__WEBPACK_IMPORTED_MODULE_19__
}); // open('catalog') and open({id: 'catalog'}) both name an item (§4.4).
// How many levels of panels an item opens: 0 for a leaf.

const panelDepth = item => item?.children?.length ? 1 + Math.max(...item.children.map(panelDepth)) : 0;

const itemArgument = value => value && typeof value === 'object' ? value.id : value;

class SfSmartMenu extends MenuElement {
  static get props() {
    return { ...super.props,
      templateName: {
        attribute: 'template',
        default: 'default'
      },
      items: {
        default: []
      },
      loading: {
        type: Boolean,
        default: false
      },
      orientation: {
        default: 'vertical',
        values: _items_mjs__WEBPACK_IMPORTED_MODULE_14__.MENU_ORIENTATIONS
      },
      appearance: {
        default: 'default',
        values: _items_mjs__WEBPACK_IMPORTED_MODULE_14__.MENU_APPEARANCES
      },
      current: {
        default: ''
      },
      currentFromLocation: {
        attribute: 'current-from-location',
        type: Boolean,
        default: false
      },
      collapse: {
        default: 'auto',
        values: _items_mjs__WEBPACK_IMPORTED_MODULE_14__.MENU_COLLAPSE
      },
      overflow: {
        default: 'collapse',
        values: _items_mjs__WEBPACK_IMPORTED_MODULE_14__.MENU_OVERFLOW
      },
      moreLabel: {
        attribute: 'more-label',
        default: ''
      },
      keepCurrent: {
        attribute: 'keep-current',
        type: Boolean,
        default: true
      },
      openOn: {
        attribute: 'open-on',
        default: 'hover',
        values: _items_mjs__WEBPACK_IMPORTED_MODULE_14__.MENU_OPEN_ON
      },
      indicator: {
        default: 'line',
        values: _items_mjs__WEBPACK_IMPORTED_MODULE_14__.MENU_INDICATORS
      },
      label: {
        default: ''
      },
      toggleLabel: {
        attribute: 'toggle-label',
        default: ''
      },
      sticky: {
        type: Boolean,
        default: false
      },
      bordered: {
        type: Boolean,
        default: false
      },
      search: {
        type: Boolean,
        default: false
      },
      searchPlaceholder: {
        attribute: 'search-placeholder',
        default: ''
      },
      rootClass: {
        default: ''
      },
      // The universal menu (owner decision C436, menu-c436.md section 3).
      firstLevel: {
        attribute: 'first-level',
        default: 'expanded',
        values: _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.MENU_FIRST_LEVELS
      },
      panels: {
        default: 'one',
        values: _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.MENU_PANELS
      },
      branches: {
        default: 'inline',
        values: _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.MENU_BRANCHES
      },
      side: {
        default: 'start',
        values: _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.MENU_SIDES
      },
      adapt: {
        default: 'auto',
        values: _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.MENU_ADAPT
      },
      remember: {
        default: ''
      }
    };
  }

  constructor() {
    super(); // undefined: follow the attribute. Set by the property; an attribute
    // written later takes over again.

    this._items = undefined;
    this._childItems = [];
    this._childLabel = ''; // The first read failed with nothing shown (loadFailed): {kind, text}.

    this._failure = null; // What the person or the host opened and closed, by item id, over the
    // open flag each item carries.

    this._openState = new Map();
    this._panelOpen = false; // A row that did not fit, and the width it needed: it comes back as a row
    // only when that width is there again, so it never flickers between both.

    this._autoCollapsed = false;
    this._neededWidth = 0;
    this._mode = '';
    this._domIds = new Map();
    this._anchors = new Map();
    this._holding = false;
    this._escapeTaken = false; // Under the md breakpoint (a phone), for collapse narrow.

    this._narrow = false; // overflow more: the ids of the first-level items that left the row for
    // «Ещё», in their order.

    this._overflowHidden = []; // open-on hover: the timers of the branches the pointer rests on or left.

    this._hoverTimers = new Map(); // A region's template, stamped once per name, so a render keeps its nodes.

    this._regionNodes = new Map(); // search: what the field holds, and the ranges this element lays in the
    // shared sf-menu-match highlight.

    this._query = '';
    this._matchRanges = []; // The universal menu (C436): the width step, the input in use (touch acts
    // on the overlay as the rail, R14), Cmd/Ctrl+B's other form (undefined
    // until the kept preference is read, before the first paint), the open
    // layers and the root a drill went inside.

    this._step = (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.menuStep)();
    this._touch = false;
    this._pinned = undefined;
    this._pinnedFrom = undefined;
    this._overlayOpen = false;
    this._overlayHold = false;
    this._flyoutId = '';
    this._flyRestHold = '';
    this._drillId = '';
    this._view = null;
    this._layoutSource = '';
    this._layers = new Map(); // A value set as a property before the element was defined is an own
    // property that would hide the accessor; it is taken through it.

    if (Object.prototype.hasOwnProperty.call(this, 'items')) {
      const early = this.items;
      delete this.items;
      this._items = (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.normaliseItems)(early);
    }

    this.addEventListener('click', this.onClick);
    this.addEventListener('focusin', this.onFocusChange);
    this.addEventListener('focusout', this.onFocusOut);
    this.addEventListener('keydown', this.onKeydown);
    this.addEventListener('pointerover', this.onPointerOver);
    this.addEventListener('pointerout', this.onPointerOut);
    this.addEventListener('input', this.onSearchInput);
  }

  attributeChangedCallback(name, previous, next) {
    if (name === 'items' && previous !== next) {
      this._items = undefined;
      this._autoCollapsed = false;
    }

    super.attributeChangedCallback(name, previous, next);
  } // A list written inside the element is the menu too: a <ul> (or a <nav>
  // holding one) of <li> with a link and, for a branch, a nested <ul>. Read
  // once, as slots are, and taken out of the light DOM; without the script it
  // stays a working list of links.


  captureSlotTemplates() {
    const first = !this._slotTemplatesCaptured;
    super.captureSlotTemplates();
    if (!first) return; // Static markup is a picture of the menu, not its items (§5.4).

    const children = Array.from(this.children).filter(child => !child.hasAttribute('data-sf-static'));
    const nav = children.find(child => child.localName === 'nav');
    const list = children.find(child => child.localName === 'ul') || nav?.querySelector(':scope > ul');
    if (!list) return;
    this._childItems = (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.normaliseItems)((0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.itemsFromList)(list));
    this._childLabel = nav?.getAttribute('aria-label') || list.getAttribute('aria-label') || '';
    (list.parentElement === nav ? nav : list).remove();
  } // An sf.data source named by data-sf-source (migration plan step D3,
  // core/js/data/follow.mjs): the records reach the menu through
  // its items, read whole and nested by parent; the properties path stays as it was.


  onDataConnected(binding, context) {
    (0,_core_js_data_follow_mjs__WEBPACK_IMPORTED_MODULE_16__.followData)(this, binding, context, _data_mjs__WEBPACK_IMPORTED_MODULE_17__.menuData);
  }

  onConnected() {
    (0,_core_js_data_follow_mjs__WEBPACK_IMPORTED_MODULE_16__.connectDeclared)(this);

    this._onLocation = () => {
      if (this.currentFromLocation) this.requestComponentUpdate('location');
    };

    window.addEventListener('popstate', this._onLocation);
    window.addEventListener('hashchange', this._onLocation); // The phone's width, as the sheets switch on it (core/js/breakpoints).
    // Inside sf-header-site the bar's own width stands for the window's (see
    // readNarrow), so the bar and its row read one width (C104, C181 (2)).

    this._narrowMedia = (0,_core_js_breakpoints_js__WEBPACK_IMPORTED_MODULE_5__.breakpointMedia)('md', {
      below: true
    });
    this._narrow = this.readNarrow();

    this._onNarrow = () => {
      const narrow = this.readNarrow();
      if (narrow === this._narrow) return;
      this._narrow = narrow;
      if (this.collapse === 'narrow') this.requestComponentUpdate('narrow'); // A row's deeper levels open in place below md and to the side above
      // it: the open chain is placed again for the width it now has.
      else if (this.flyouts) this.syncAnchors(); // The default row (collapse auto, overflow collapse) is «Ещё» above md
      // and the «Меню» button below it: crossing md it is measured anew.

      if (this.collapseOnPhone) {
        this._autoCollapsed = false;
        this.requestComponentUpdate('narrow');
      }
    };

    this._narrowMedia?.addEventListener?.('change', this._onNarrow);
    this.watchFrame(); // The words of a row change their width when the font arrives: «Ещё» is
    // measured again then.

    this._onFonts = () => this.measureFit();

    document.fonts?.addEventListener?.('loadingdone', this._onFonts);
    document.fonts?.ready?.then?.(() => this.isConnected && this.measureFit()); // The width step (phone, tablet, desktop) the view resolves at (C436).

    this._step = (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.menuStep)();
    this._stopStep = (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.watchMenuStep)(step => {
      this._step = step;
      this._layoutSource = this._layoutSource || 'adapt';
      this.closeLayers('adapt');
      this.requestComponentUpdate('step');
    }); // Cmd/Ctrl+B: one menu of the document reacts (section 6).

    this._leaveShortcut = (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.registerMenuShortcut)(this, {
      priority: 0,
      accepts: () => !this.horizontal,
      toggle: () => this.toggleCollapsedBy('user')
    }); // The input in use, per pointer event (R14): a touch or a pen makes the
    // overlay act as the rail, a mouse brings the overlay back.

    this._stopPointerKind = (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.watchPointerKind)(this, touch => {
      if (touch === this._touch) return;
      this._touch = touch;

      if (this.writtenView().firstLevel === 'overlay' || this._view?.firstLevel === 'overlay' || this._view?.resolved?.includes('R14')) {
        this._layoutSource = this._layoutSource || 'adapt';
        if (touch) this.setOverlayOpen(false, 'user');
        this.requestComponentUpdate('pointer');
      }
    }); // The overlay opens on a mouse resting 300 ms on the rail and closes
    // 150 ms after it left the rail and the overlay (section 7).

    this._overlayRest = (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.watchRestIntent)({
      roots: () => [this.railList(), this.overlayLayer()].filter(Boolean),
      allowed: () => this._view?.firstLevel === 'overlay' && !this._touch,
      isOpen: () => this._overlayOpen,
      open: () => this.setOverlayOpen(true, 'user'),
      close: () => {
        if (!this.overlayLayer()?.contains(document.activeElement)) this.setOverlayOpen(false, 'user');
      },
      delay: _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.MENU_REST_DELAY,
      grace: _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.MENU_CLOSE_GRACE.overlay
    });
  }

  onDisconnected() {
    super.onDisconnected();
    window.removeEventListener('popstate', this._onLocation);
    window.removeEventListener('hashchange', this._onLocation);
    this._narrowMedia?.removeEventListener?.('change', this._onNarrow);
    this._narrowMedia = null;
    this._frameObserver?.disconnect();
    this._frameObserver = null;
    this._frame = null;
    document.fonts?.removeEventListener?.('loadingdone', this._onFonts);

    for (const timer of this._hoverTimers.values()) clearTimeout(timer);

    this._hoverTimers.clear();

    this._resizeObserver?.disconnect();
    this._resizeObserver = null;
    this._observed = null;

    for (const submenu of [...this._anchors.keys()]) this.releaseAnchor(submenu);

    this.holdSurface(false);
    this._scrollObserver?.disconnect();
    this._scrollObserver = null;
    this._scrollWatched = null;
    this.setMatchRanges([]);
    this._stopStep?.();
    this._leaveShortcut?.();
    this._overlayRest?.destroy();
    this._stopPointerKind?.();

    for (const owner of [...this._layers.keys()]) this.leaveLayer(owner);

    this._overlayOpen = false;
    clearTimeout(this._flyRestTimer);
    clearTimeout(this._flyCloseTimer);
    this._flyRestTimer = 0;
    this._flyCloseTimer = 0;
    this._flyRestHold = '';
    this._flyoutId = '';
    this._panelOpen = false;
  } // The items, from the property or the attribute, else from the markup.


  get items() {
    if (this._items !== undefined) return this._items;
    return (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.normaliseItems)(this.getAttribute('items'));
  }

  set items(next) {
    this._items = (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.normaliseItems)(next);
    this._autoCollapsed = false; // Items given (an empty list too) answer the first read: its loading
    // sign or its failure goes.

    this._failure = null;
    if (this.loading) this.loading = false;
    this.requestComponentUpdate('items');
  }
  /**
   * The menu could not be loaded and shows nothing (1.18.0): in place of the
   * rows, one line of failure, as sf-search shows it (sf-empty-state inline,
   * C120 (3), (5)). kind error: the source is unavailable, «Повторить» asks
   * again (retry); no-access: forbidden; any other refusal: the host's
   * sentence (text), nothing to press. The next items takes it away.
   */


  loadFailed(first = {}, second = undefined) {
    const params = typeof first === 'string' ? {
      kind: first,
      text: second
    } : first ?? {};
    const kind = ['error', 'no-access', 'refused'].includes(params.kind) ? params.kind : 'error';
    const said = typeof params.text === 'string' && params.text.trim() ? params.text.trim() : '';
    this._failure = {
      kind,
      text: said
    };
    if (this.loading) this.loading = false;
    this.requestComponentUpdate('failure');
    return {
      outcome: 'applied'
    };
  } // «Повторить» of the failure line: retry, cancellable; the menu shows its
  // loading line until the host answers with items or load-failed.


  onStateAction(event) {
    event.stopPropagation();
    if (event.detail?.id !== 'retry' || !this._failure) return;
    if (!this.sfEmit('retry', {})) return;
    this._failure = null;
    this.loading = true;
    this.requestComponentUpdate('failure');
  } // A menu with no items is its first read on its way (loading: one line,
  // the spinner and «Загружаю меню»), that read failed (loadFailed: the
  // error line) or simply empty (drawn as before). Null while it has items
  // or is none of the first two.


  blankState(all) {
    if (all.length) return null;
    if (this.loading === true) return {
      loading: true,
      kind: 'processing',
      line: this.sfWord('loading-text')
    };
    const failure = this._failure;
    if (!failure) return null;
    const kind = failure.kind === 'no-access' ? 'no-access' : 'error';
    return {
      loading: false,
      kind,
      // The inline form has no heading: its line is the host's sentence,
      // else the menu's own («Не удалось загрузить меню»), else no access.
      line: failure.text || (kind === 'error' ? this.sfWord('error-text') : ''),
      actions: failure.kind === 'error' ? undefined : []
    };
  }

  get menuItems() {
    const items = this.items;
    return items.length ? items : this._childItems;
  } // A row with overflow more: the items that left the row stand under the
  // trailing «Ещё» branch.


  get moreActive() {
    return (this.overflow === 'more' || this.collapseOnPhone && !this._narrow) && this.flyouts;
  } // The default row (collapse auto, overflow collapse; C30, OV-4): above md
  // the items that do not fit leave for «Ещё» as with overflow more, the ones
  // that fit stay; below md (a phone) the whole row that does not fit becomes
  // the «Меню» button, as before.


  get collapseOnPhone() {
    return this.collapse === 'auto' && this.overflow === 'collapse' && this.horizontal;
  } // The tree the open panels, the current path and the keys walk: the items,
  // or -- in a row with overflow more -- the row's items with the ones that
  // left it under «Ещё».


  get treeItems() {
    const items = this.menuItems;
    if (!this.moreActive) return items;
    const row = (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.withoutGroups)(items);
    const hidden = new Set(this._overflowHidden);
    return [...row.filter(item => !hidden.has(item.id)), this.moreItem(row.filter(item => hidden.has(item.id)))];
  } // «Ещё» -- the more-label words -- or «Меню» when no item stays in the row.


  moreItem(children = []) {
    const none = children.length > 0 && children.length === (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.withoutGroups)(this.menuItems).length;
    const label = none ? this.getAttribute('toggle-label') || this.sfWord('toggle-label') : this.getAttribute('more-label') || this.sfWord('more-label');
    return {
      id: _items_mjs__WEBPACK_IMPORTED_MODULE_14__.MORE_ID,
      label,
      href: '',
      icon: '',
      badge: '',
      status: '',
      current: false,
      disabled: false,
      open: false,
      region: '',
      children
    };
  } // The ids of the first-level items that left the row for «Ещё».


  get overflowHidden() {
    return this.moreActive ? [...this._overflowHidden] : [];
  } // orientation, appearance, collapse, current-from-location and the words are
  // the manifest's accessors (attribute and property).
  // The documentation tree and the rail are columns; the default and
  // the navigation can be a row.


  get horizontal() {
    return this.orientation === 'horizontal' && _items_mjs__WEBPACK_IMPORTED_MODULE_14__.ROW_APPEARANCES.includes(this.appearance);
  } // The menu is a «Меню» button: the drawer (R11, R13), or -- in a layer
  // that hosts it -- the former button over the same links in place.


  get collapsed() {
    if (this.hosted) return this.rowCollapsed;
    return this.drawnView.firstLevel === 'drawer';
  } // Branches open as panels beside the row: a row that is shown as a row.


  get flyouts() {
    return this.horizontal && !this.collapsed;
  } // Groups are drawn with their headings in a column; a row and the
  // rail draw their items in the group's place.


  get groupsDrawn() {
    return !this.flyouts && !this.railDrawn;
  }

  get panelOpen() {
    return this.collapsed && this._panelOpen;
  } // --- The universal menu (owner decision C436, menu-c436.md) -------------
  // A menu a layer hosts -- a site header's bar and its panel, a drawer, a
  // window, any dialog -- draws its content in place: the header's drawer is the one
  // that opens on a phone, never a second one (resolved ambiguity 3).


  get hosted() {
    return Boolean(this.parentElement?.closest?.('.sf-site-header, .sf-site-header-panel, [data-sf-drawer-panel], [data-sf-modal-panel], dialog, [role="dialog"]'));
  } // The former button form (C30): collapse always, narrow under md, or a row
  // that did not fit on a phone. Outside a hosting layer it is the drawer now.


  get rowCollapsed() {
    if (this.collapse === 'always') return true;
    if (this.collapse === 'narrow') return this._narrow;
    return this.collapseOnPhone && this._narrow && this._autoCollapsed;
  } // appearance="rail" without first-level: the dated alias of
  // first-level="rail" until 2027-01-01 (journal
  // value-menu-appearance-rail-to-first-level).


  get legacyRail() {
    return this.appearance === 'rail' && !this.hasAttribute('first-level');
  } // What the menu was written with, in the base's vocabulary.


  writtenView() {
    const legacy = this.legacyRail;

    if (legacy && !this._legacyNoted) {
      this._legacyNoted = true;
      (0,_core_js_deprecations_js__WEBPACK_IMPORTED_MODULE_7__.noteDeprecated)({
        component: 'sf-menu',
        tag: 'sf-menu',
        kind: 'value',
        attribute: 'appearance',
        from: 'rail',
        to: 'first-level="rail"',
        since: '2026-11-28',
        remove_after: '2027-01-01'
      });
    }

    const firstLevel = this.hasAttribute('first-level') ? this.firstLevel : legacy ? 'rail' : 'expanded';
    return {
      tag: 'sf-menu',
      firstLevel,
      panels: this.panels,
      branches: this.branches,
      side: this.side,
      orientation: this.orientation === 'horizontal' && _items_mjs__WEBPACK_IMPORTED_MODULE_14__.ROW_APPEARANCES.includes(this.appearance) ? 'horizontal' : 'vertical',
      adapt: this.adapt,
      collapse: this.collapse,
      appearance: legacy ? 'navigation' : this.appearance,
      written: {
        firstLevel: this.hasAttribute('first-level'),
        branches: this.hasAttribute('branches'),
        side: this.hasAttribute('side')
      }
    };
  } // Cmd/Ctrl+B's other form, read from the kept preference before the first
  // paint (section 6). A kept value of another written first level is dropped.


  pinnedState(from) {
    if (this._pinned === undefined || this._pinnedFrom !== from) {
      this._pinnedFrom = from;
      this._pinned = this.remember ? (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.readMenuMemory)(this.remember, from) === true : false;
    }

    return this._pinned;
  } // The view the menu draws now (section 4), or at another step.


  currentView(step = this._step) {
    const written = this.writtenView();
    const tops = (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.withoutGroups)(this.menuItems);
    return (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.resolveMenuView)(written, {
      step,
      touch: this._touch,
      hosted: this.hosted,
      collapsed: this.pinnedState(written.firstLevel),
      rowCollapsed: this.rowCollapsed,
      rowIcons: written.orientation === 'horizontal' && tops.some(item => item.icon),
      iconless: tops.some(item => !item.icon)
    });
  }

  get drawnView() {
    return this._view || this.currentView();
  } // The rail stands in the flow: the rail view, and the overlay's.


  get railDrawn() {
    const level = this.drawnView.firstLevel;
    return level === 'rail' || level === 'overlay';
  }

  get railFlyouts() {
    return this.drawnView.firstLevel === 'rail' && this.drawnView.branches === 'flyout';
  }

  get drillActive() {
    return this.drawnView.branches === 'drill';
  } // The pin button: a menu that names its first-level view, drawn as a
  // vertical menu in the page (not a drawer, not a hosted column, not the
  // documentation tree).


  get pinShown() {
    const view = this.drawnView;
    return this.hasAttribute('first-level') && !this.horizontal && view.firstLevel !== 'drawer' && !this.hosted && this.appearance !== 'documentation-tree';
  } // The steps the view changes at (R10, R11), printed on the <nav> for the
  // static markup's media rules (section 10).


  adaptSteps(view) {
    if (this.horizontal || this.hosted || view.firstLevel === 'drawer') return [];
    const steps = [];
    const written = this.writtenView();
    if (written.firstLevel === 'expanded' && this.adapt === 'auto' && this.appearance !== 'documentation-tree' && !view.collapsed && this._step !== 'tablet') steps.push('tablet');
    if (this.collapse !== 'none') steps.push('phone');
    return steps;
  } // The glyphs this menu may draw later than its first drawing: the drill's
  // «Назад», the pin button's other form, and the rows a closed layer draws
  // only when it opens -- the phone's drawer, an overlay, a flyout, a panel:
  // every item's icon, the branch and the external-link glyphs. The phone's
  // drawer drew its root icons as their names for 350-450 ms after its first
  // opening when they were asked only then (GB31 return R1).


  laterGlyphs() {
    const glyphs = new Set(['arrow_back']);
    if (this.pinShown) glyphs.add('left_panel_close').add('left_panel_open');

    const walk = items => {
      for (const item of items) {
        if (item.icon) glyphs.add(item.icon);
        if (item.external) glyphs.add('arrow_outward');

        if (item.children?.length) {
          glyphs.add('chevron_right').add('keyboard_arrow_down').add('keyboard_arrow_up');
          walk(item.children);
        }
      }
    };

    walk(this.menuItems);
    return [...glyphs].map(icon => ({
      icon
    }));
  } // What the element draws at the tablet step (R10) in place of its column:
  // the rail of the view resolved for that step, its items without groups,
  // its pin button. Drawn only for the first-paint snapshot (printStandIns);
  // only the static markup's tablet rule shows it (GB22 return R1).


  tabletRail(all, view) {
    const tablet = this.currentView('tablet');
    if (tablet.firstLevel !== 'rail' && tablet.firstLevel !== 'overlay') return null;
    return {
      items: (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.withoutGroups)(all),
      letters: tablet.letters,
      rowIcons: tablet.icons,
      pin: this.pinShown ? {
        pressed: tablet.collapsed,
        expanded: false,
        label: this.sfWord('pin-expand')
      } : null,
      bordered: this.bordered,
      side: tablet.side ?? view.side
    };
  }

  railList() {
    return this.railDrawn ? this.querySelector(':scope > nav > ul.sf-menu[data-sf-menu-rail]') : null;
  }

  overlayLayer() {
    return this.querySelector(':scope > nav > [data-sf-menu-overlay]');
  }

  flyoutLayer(id) {
    return id ? this.querySelector(`:scope > nav > [data-sf-menu-flyout="${CSS.escape(id)}"]`) : null;
  }

  drawerLayer() {
    return this.querySelector(':scope > nav > [data-sf-menu-drawer]');
  } // Cmd/Ctrl+B and the pin button for this element (section 6); the same as
  // toggleCollapsed() with another source.


  toggleCollapsedBy(source) {
    const view = this.currentView();
    if (view.firstLevel === 'drawer') return {
      outcome: 'refused',
      reason: 'drawer'
    };
    if (this.horizontal) return {
      outcome: 'refused',
      reason: 'row'
    };
    if (this.appearance === 'documentation-tree') return {
      outcome: 'refused',
      reason: 'fixed'
    };
    const from = this.writtenView().firstLevel;
    this._pinned = !this.pinnedState(from);
    this._pinnedFrom = from;
    if (this.remember) (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.writeMenuMemory)(this.remember, this._pinned, from);
    this._layoutSource = source;
    this.closeLayers(source); // Drawn in the same frame as the press (section 10): the reflected state
    // now, the rows in the update the press asked for.

    this._view = this.currentView();
    (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.reflectMenuView)(this, this._view);
    this.requestComponentUpdate('collapsed');
    return {
      outcome: 'applied'
    };
  }

  toggleCollapsed() {
    return this.toggleCollapsedBy('method');
  } // sf-menu-toggle for a layer that names no branch (section 8).


  emitLayer(layer, open, source, item = null) {
    this.sfEmit('toggle', {
      id: item ? item.id : null,
      open,
      source,
      item,
      layer
    });
  }

  enterLayer(owner, options) {
    if (!owner) return;

    this._layers.set(owner, options.kind || 'surface');

    (0,_core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9__.openLayer)(owner, options);
  }

  leaveLayer(owner, {
    restoreFocus = false
  } = {}) {
    if (!owner || !this._layers.has(owner)) return false;

    this._layers.delete(owner);

    return (0,_core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9__.closeLayer)(owner, {
      restoreFocus
    });
  } // Every open layer closes: a change of the view starts from closed layers.


  closeLayers(source = 'adapt') {
    if (this._overlayOpen) this.setOverlayOpen(false, source);
    if (this._flyoutId) this.setFlyout('', source);
    if (this._panelOpen && this.drawnView.firstLevel === 'drawer') this.setPanelOpen(false, source);
  } // The overlay (first-level="overlay"): the expanded first level drawn over
  // the content, in the top layer, over the rail's own area (section 10).


  setOverlayOpen(open, source = 'method') {
    const next = Boolean(open) && this.drawnView.firstLevel === 'overlay';
    if (next === this._overlayOpen) return false;
    this._overlayOpen = next;
    this._overlayRest?.cancel();
    this.requestComponentUpdate('overlay');
    this.emitLayer('overlay', next, source);
    return true;
  } // A rail root's flyout (R7): one open at a time; the neighbour switches at once.


  setFlyout(id, source = 'method') {
    const next = id && this.railFlyouts ? String(id) : '';
    if (next === this._flyoutId) return false; // Any decision on the flyout (a press, a key, a method, a rest or a grace
    // that ran) drops the rest and the grace still pending: a flyout a press
    // closed under a resting mouse stays closed (GB31 return R2), as a branch
    // does (setOpen).

    clearTimeout(this._flyRestTimer);
    clearTimeout(this._flyCloseTimer);
    this._flyRestTimer = 0;
    this._flyCloseTimer = 0;
    const before = this._flyoutId ? this.item(this._flyoutId) : null;
    this._flyoutId = next;
    this.requestComponentUpdate('flyout');
    if (before) this.sfEmit('toggle', {
      id: before.id,
      open: false,
      source,
      item: before,
      layer: 'flyout'
    });
    if (next) this.sfEmit('toggle', {
      id: next,
      open: true,
      source,
      item: this.item(next),
      layer: 'flyout'
    });
    return true;
  } // Drill (branches="drill"): going inside a root; «Назад» comes back.


  setDrill(id, source = 'user') {
    const next = id ? String(id) : '';
    if (next === this._drillId) return false;
    const before = this._drillId;
    this._drillId = next;
    this.requestComponentUpdate('drill');
    const item = this.item(next || before);
    if (item) this.sfEmit('toggle', {
      id: item.id,
      open: Boolean(next),
      source,
      item,
      layer: 'inline'
    });
    return true;
  } // The rail rests closed after Escape until the focus has left it.


  focusRailItem(id) {
    const rail = this.railList();
    const target = id && rail?.querySelector(`[data-sf-menu-item="${CSS.escape(id)}"] > .sf-menu-element`) || rail?.querySelector('.sf-menu-element');
    target?.focus();
  } // The layers are placed after each drawing: the overlay over the rail, a
  // flyout beside its root, the drawer at its edge.


  syncLayers() {
    const view = this.drawnView;
    const overlay = this.overlayLayer();

    if (overlay && this._overlayOpen && view.firstLevel === 'overlay') {
      if (!this._layers.has(overlay)) {
        this._overlayLift = (0,_core_js_position_js__WEBPACK_IMPORTED_MODULE_3__.liftToTopLayer)(overlay);
        this.enterLayer(overlay, {
          kind: 'surface',
          root: () => this,
          onEscape: () => this.overlayEscape(),
          onOutsidePress: () => this.setOverlayOpen(false, 'user')
        });

        this._onOverlayPlace = () => this.placeOverlay();

        globalThis.addEventListener('scroll', this._onOverlayPlace, true);
        globalThis.addEventListener('resize', this._onOverlayPlace);
      }

      this.placeOverlay();
    } else {
      this.releaseOverlay();
    } // Flyouts.


    const flyId = this.railFlyouts ? this._flyoutId : '';

    for (const panel of this.querySelectorAll(':scope > nav > [data-sf-menu-flyout]')) {
      const id = panel.dataset.sfMenuFlyout;

      if (id === flyId && !panel.hidden) {
        if (!this._layers.has(panel)) {
          const row = this.railList()?.querySelector(`[data-sf-menu-item="${CSS.escape(id)}"]`);
          if (!row) continue;
          const end = view.side === 'end';
          const anchor = (0,_core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_8__.anchorFloating)(row, panel, {
            side: end ? 'inline-start' : 'inline-end',
            align: 'start',
            offset: 'var(--sf-space-1\\/4)',
            fitHeight: true
          });
          this._flyoutAnchor = anchor;
          this.enterLayer(panel, {
            kind: 'surface',
            root: () => this,
            onEscape: () => this.flyoutEscape(),
            onOutsidePress: () => this.setFlyout('', 'user')
          });
        } else {
          this._flyoutAnchor?.update();
        }
      } else if (this._layers.has(panel)) {
        this.releaseFlyout(panel);
      }
    } // The drawer.


    const drawer = this.drawerLayer();

    if (drawer && this._panelOpen && view.firstLevel === 'drawer') {
      if (!this._layers.has(drawer)) {
        this._drawerLift = (0,_core_js_position_js__WEBPACK_IMPORTED_MODULE_3__.liftToTopLayer)(drawer);
        this._drawerReturn = this.querySelector(':scope > nav > [data-sf-menu-panel-toggle]');
        this.enterLayer(drawer, {
          kind: 'panel',
          locksPage: true,
          trapsFocus: true,
          returnTo: this._drawerReturn,
          root: () => drawer.querySelector('.sf-smart-menu-drawer-panel'),
          focusIn: () => this.focusDrawer(),
          onEscape: () => this.drawerEscape(),
          onTab: event => this.drawerTab(event)
        });

        const settle = () => this.focusDrawer();

        if (typeof globalThis.requestAnimationFrame === 'function') globalThis.requestAnimationFrame(settle);else settle();
      }
    } else {
      this.releaseDrawer();
    }
  }

  placeOverlay() {
    const overlay = this.overlayLayer();
    const rail = this.railList();
    if (!overlay || !rail) return;
    const box = rail.getBoundingClientRect();
    const rtl = getComputedStyle(this.querySelector(':scope > nav') || this).direction === 'rtl';
    const atLeft = this.drawnView.side === 'start' !== rtl;
    const width = overlay.getBoundingClientRect().width;
    const left = atLeft ? box.left : box.right - width;
    const room = Math.max(box.height, document.documentElement.clientHeight - Math.max(box.top, 0));

    const set = (name, value) => {
      if (overlay.style.getPropertyValue(name) !== value) overlay.style.setProperty(name, value);
    };

    set('left', `${Math.round(left)}px`);
    set('top', `${Math.round(box.top)}px`);
    set('min-height', `${Math.round(box.height)}px`);
    set('max-height', `${Math.round(room)}px`);
  }

  releaseOverlay() {
    const overlay = [...this._layers.entries()].find(([owner]) => owner.matches?.('[data-sf-menu-overlay]'))?.[0];

    if (this._onOverlayPlace) {
      globalThis.removeEventListener('scroll', this._onOverlayPlace, true);
      globalThis.removeEventListener('resize', this._onOverlayPlace);
      this._onOverlayPlace = null;
    }

    this._overlayLift?.();
    this._overlayLift = null;
    if (overlay) this.leaveLayer(overlay);
  }

  releaseFlyout(panel) {
    this._flyoutAnchor?.stop();
    this._flyoutAnchor = null;
    this.leaveLayer(panel);
  }

  releaseDrawer() {
    const drawer = [...this._layers.keys()].find(owner => owner.matches?.('[data-sf-menu-drawer]'));
    if (!drawer) return;
    const wasTop = this.leaveLayer(drawer);
    this._drawerLift?.();
    this._drawerLift = null;

    if (this._drawerFocusBack) {
      this._drawerFocusBack = false;
      const button = this.querySelector(':scope > nav > [data-sf-menu-panel-toggle]');
      (0,_core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9__.returnLayerFocus)(wasTop, button?.getClientRects().length ? button : this._drawerReturn, []);
    }
  }

  overlayEscape() {
    if (!this._overlayOpen) return false;
    const focused = document.activeElement?.closest?.('[data-sf-menu-item]')?.dataset.sfMenuItem;
    const root = focused ? ((0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.pathTo)(this.menuItems, focused) || [])[0] || focused : '';
    this._overlayHold = true;
    this.setOverlayOpen(false, 'user');
    this.whenRendered(() => this.focusRailItem(root), {
      next: true
    });
    return true;
  }

  flyoutEscape() {
    if (!this._flyoutId) return false;
    const id = this._flyoutId;
    this.setFlyout('', 'user');
    this.holdRailRest(id);
    this.whenRendered(() => this.focusRailItem(id), {
      next: true
    });
    return true;
  }

  drawerEscape() {
    if (!this._panelOpen) return false;

    if (this._drillId) {
      this.drillBack();
      return true;
    }

    this._drawerFocusBack = true;
    this.setPanelOpen(false, 'user');
    return true;
  }

  drawerTab(event) {
    const panel = this.drawerLayer()?.querySelector('.sf-smart-menu-drawer-panel');
    const items = (0,_core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9__.focusablesIn)(panel);

    if (!items.length) {
      event.preventDefault();
      panel?.focus();
      return;
    }

    const at = items.indexOf(document.activeElement);

    if (event.shiftKey && at <= 0) {
      event.preventDefault();
      items[items.length - 1].focus();
    } else if (!event.shiftKey && at === items.length - 1) {
      event.preventDefault();
      items[0].focus();
    }
  }

  focusDrawer() {
    const panel = this.drawerLayer()?.querySelector('.sf-smart-menu-drawer-panel');
    if (!panel || !this._panelOpen) return;
    if (panel.contains(document.activeElement)) return;
    const current = panel.querySelector('[aria-current="page"]');
    (current || (0,_core_js_layer_stack_js__WEBPACK_IMPORTED_MODULE_9__.focusablesIn)(panel)[0] || panel).focus({
      preventScroll: true
    });
  }

  drillBack() {
    const id = this._drillId;
    if (!id) return false;
    this.setDrill('', 'user');
    this.focusAfterRender(`[data-sf-menu-drill="${CSS.escape(id)}"]`);
    return true;
  } // After each drawing: the reflected state, the rules' console lines and
  // sf-menu-layout for a change that is not the first drawing (section 8).


  syncView() {
    const view = this._view;
    if (!view) return;
    (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.reflectMenuView)(this, view);
    (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.noteMenuResolution)(this, view.resolved, 'sf-menu');
    const before = this._reportedView;
    this._reportedView = view;
    const source = this._layoutSource || 'adapt';
    this._layoutSource = '';
    if (!before || (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.sameMenuView)(before, view)) return;
    this.sfEmit('layout', {
      firstLevel: view.firstLevel,
      branches: view.branches,
      panels: view.panels,
      side: view.side,
      collapsed: view.collapsed,
      resolved: [...view.resolved],
      source
    });
  } // The id of the item that is the current page, or null.


  get currentId() {
    const here = globalThis.location;
    return (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.currentItemId)(this.menuItems, {
      current: this.getProp('current'),
      pathname: here?.pathname || '',
      hash: here?.hash || '',
      base: here?.href || '',
      fromLocation: this.currentFromLocation
    });
  } // The ids of the open branches, outermost first.


  get openIds() {
    this.syncMode();
    return [...(0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.openBranches)(this.treeItems, this._openState, this.currentId, !this.flyouts)];
  }

  isOpen(id) {
    return this.openIds.includes(String(id));
  }

  item(id) {
    return (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.findItem)(this.treeItems, id);
  } // The actions open, close and toggle {id} and close-all (§4.4): each
  // answers an outcome, applied or refused with a reason.


  open(id) {
    return this.setOpen(itemArgument(id), true, 'method');
  }

  close(id) {
    return this.setOpen(itemArgument(id), false, 'method');
  }

  toggle(id) {
    const key = itemArgument(id);
    return this.setOpen(key, !this.isOpen(key), 'method');
  } // Closes every open panel of a row and the panel of a collapsed menu; the
  // groups of a column keep their state.


  closeAll() {
    const flyouts = this.flyouts ? this.closeFlyouts('method') : false;
    const panel = this.setPanelOpen(false, 'method');
    return flyouts || panel ? {
      outcome: 'applied'
    } : {
      outcome: 'refused',
      reason: 'already'
    };
  } // A row's open panels are one chain: opening a branch closes every panel
  // that is not above it, closing one closes the panels inside it. A column's
  // groups open and close each on its own. A disabled branch is not opened or
  // closed by the person. Answers an outcome: applied, or refused with
  // unknown (no such branch), disabled, fixed or already; a rail root opens
  // its flyout instead (C436 R7).


  setOpen(id, open, source = 'method') {
    const item = this.item(id);
    if (!item || !item.children.length) return {
      outcome: 'refused',
      reason: 'unknown'
    }; // A rail root opens its flyout (R7; appearance="rail" opened none before).

    if (this.railFlyouts && this.menuItems.some(top => top.id === item.id)) {
      if (Boolean(open) === (this._flyoutId === item.id)) return {
        outcome: 'refused',
        reason: 'already'
      };
      this.setFlyout(open ? item.id : '', source);
      return {
        outcome: 'applied'
      };
    } // A group that is not collapsible, or a group a row does not draw, stays
    // as it is.


    if (item.group && (!item.collapsible || !this.groupsDrawn)) return {
      outcome: 'refused',
      reason: 'fixed'
    };
    if (item.disabled && source === 'user') return {
      outcome: 'refused',
      reason: 'disabled'
    }; // Any decision on a branch (a press, a key, a method or a rest that ran)
    // drops the rests still pending on it: a branch Escape closed under a
    // resting mouse stays closed until the pointer comes back.

    this.clearHoverTimer(`open\u0000${item.id}`);
    this.clearHoverTimer(`close\u0000${item.id}`);
    const before = new Set(this.openIds);
    if (before.has(item.id) === Boolean(open)) return {
      outcome: 'refused',
      reason: 'already'
    };
    const after = new Set(before);

    if (this.flyouts) {
      const above = new Set((0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.pathTo)(this.treeItems, item.id) || []);

      for (const other of before) if (!above.has(other)) after.delete(other);

      if (open) after.add(item.id);
    } else if (open) {
      after.add(item.id);
    } else {
      after.delete(item.id);
    }

    return this.applyOpen(before, after, source, item.id) ? {
      outcome: 'applied'
    } : {
      outcome: 'refused',
      reason: 'already'
    };
  }

  closeFlyouts(source) {
    const before = new Set(this.openIds);
    if (!before.size) return false;
    return this.applyOpen(before, new Set(), source, null);
  }

  applyOpen(before, after, source, asked) {
    const changed = [];
    (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.walkItems)(this.treeItems, one => {
      if (one.children.length && before.has(one.id) !== after.has(one.id)) changed.push(one);
    });
    if (!changed.length) return false;

    for (const one of changed) this._openState.set(one.id, after.has(one.id));

    this.requestComponentUpdate('open'); // The branch asked for first, then the ones it closed, innermost first.

    const depth = one => ((0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.pathTo)(this.treeItems, one.id) || []).length;

    changed.sort((a, b) => a.id === asked ? -1 : b.id === asked ? 1 : depth(b) - depth(a)); // sf-menu-toggle, then its old name sf-menu:toggle with the same detail
    // (aliases.json, until 2026-12-01).

    const layer = this.flyouts ? 'panel' : 'inline';

    for (const one of changed) {
      this.sfEmit('toggle', {
        id: one.id,
        open: after.has(one.id),
        source,
        item: one,
        layer
      });
    }

    return true;
  } // The panel of a menu shown as a button. Its event names no item: id null.


  setPanelOpen(open, source = 'method') {
    if (!this.collapsed || this._panelOpen === Boolean(open)) return false;
    this._panelOpen = Boolean(open);
    if (!this._panelOpen) this._drillId = '';
    this.requestComponentUpdate('panel');
    this.sfEmit('toggle', {
      id: null,
      open: this._panelOpen,
      source,
      item: null,
      layer: this.drawnView.firstLevel === 'drawer' ? 'drawer' : 'panel'
    });
    return true;
  } // A change between a row, a column and a button starts from closed panels:
  // a panel opened beside a row is not a group to keep open in a column.


  syncMode() {
    const mode = this.collapsed ? 'collapsed' : this.flyouts ? 'row' : 'column';
    if (mode === this._mode) return;

    if (this._mode) {
      this._openState.clear();

      this._panelOpen = false;
      this._drillId = '';
    }

    this._mode = mode;
  } // A stable element id for each item, whatever its own id holds.


  domId(id) {
    if (!this._domIds.has(id)) this._domIds.set(id, this._domIds.size + 1);
    return this._domIds.get(id);
  }

  ownControl(target, selector) {
    const control = target?.closest?.(selector);
    return control && control.closest('sf-menu') === this ? control : null;
  }

  rowItem(control) {
    return this.item(control?.closest('[data-sf-menu-item]')?.dataset.sfMenuItem);
  }

  onClick = event => {
    const pin = this.ownControl(event.target, '[data-sf-menu-pin]');

    if (pin) {
      this.toggleCollapsedBy('user');
      return;
    }

    if (this.ownControl(event.target, '[data-sf-menu-scrim]')) {
      this._drawerFocusBack = true;
      this.setPanelOpen(false, 'user');
      return;
    }

    const back = this.ownControl(event.target, '[data-sf-menu-back]');

    if (back) {
      this.drillBack();
      return;
    }

    const drill = this.ownControl(event.target, '[data-sf-menu-drill]');

    if (drill) {
      const id = drill.dataset.sfMenuDrill;
      this.setDrill(id, 'user');
      this.focusAfterRender('[data-sf-menu-back]');
      return;
    } // A rail root with children: in the rail its flyout; in the overlay the
    // overlay, with the focus on that root's row.


    const railRoot = this.ownControl(event.target, '[data-sf-menu-rail-root]');

    if (railRoot) {
      const id = railRoot.dataset.sfMenuRailRoot;

      if (this.railFlyouts) {
        const closing = this._flyoutId === id;
        this.setFlyout(closing ? '' : id, 'user');
        this.holdRailRest(closing ? id : '');
      } else if (this.drawnView.firstLevel === 'overlay') {
        this._overlayHold = false;
        this.setOverlayOpen(true, 'user');
        this.whenRendered(() => this.focusOverlayItem(id), {
          next: true
        });
      }

      return;
    }

    const panelToggle = this.ownControl(event.target, '[data-sf-menu-panel-toggle]');

    if (panelToggle) {
      this.setPanelOpen(!this._panelOpen, 'user');
      return;
    }

    const toggle = this.ownControl(event.target, '[data-sf-menu-toggle]');

    if (toggle) {
      if (!toggle.disabled) this.setOpen(toggle.dataset.sfMenuToggle, !this.isOpen(toggle.dataset.sfMenuToggle), 'user');
      return;
    }

    const link = this.ownControl(event.target, 'a[data-sf-menu-link]');

    if (link) {
      this.onNavigate(event, link);
      return;
    } // A link of a region's own template is the host's: following it closes
    // the region, as a menu link does.


    const regionLink = this.ownControl(event.target, '.sf-menu-region a[href]');
    if (regionLink && this.flyouts && !event.defaultPrevented) this.closeFlyouts('user');
  }; // open-on hover (C30, the default of a row): a mouse resting on a row's
  // branch opens it after 300 ms (a region after 500 ms); once it has been
  // outside a branch and its panel for 500 ms the branch closes. Touch, a pen
  // and the keyboard go through the branch's chevron, which a press opens
  // and closes.

  hoverOpens(event) {
    return this.openOn === 'hover' && this.flyouts && event.pointerType === 'mouse';
  } // A first-level branch of a row that opens a region rather than a panel.


  flyoutRegion(item) {
    return Boolean(item?.region) && this.flyouts && this.menuItems.some(top => top.id === item.id);
  } // The ids of the items whose rows or panels hold a node, innermost first.


  itemChain(node) {
    const chain = [];

    for (let li = node?.closest?.('[data-sf-menu-item]'); li && this.contains(li); li = li.parentElement?.closest('[data-sf-menu-item]')) {
      chain.push(li.dataset.sfMenuItem);
    }

    return chain;
  }

  hoverTimer(key, delay, run) {
    if (this._hoverTimers.has(key)) return;

    this._hoverTimers.set(key, setTimeout(() => {
      this._hoverTimers.delete(key);

      if (this.isConnected && this.flyouts) run();
    }, delay));
  }

  clearHoverTimer(key) {
    const timer = this._hoverTimers.get(key);

    if (timer === undefined) return;
    clearTimeout(timer);

    this._hoverTimers.delete(key);
  } // A root whose flyout a press or Escape closed while the mouse is on it
  // rests closed until the pointer has left it (GB31 return R2): the mouse
  // that stays, or moves inside the root, does not reopen what was closed.
  // A root the mouse is not on is not held.


  holdRailRest(id) {
    const root = id ? this.railList()?.querySelector(`[data-sf-menu-rail-root="${CSS.escape(id)}"]`) : null;
    this._flyRestHold = root?.matches(':hover') ? id : '';
  } // A rail root's flyout by a resting mouse (C436 sections 5, 7): 300 ms on
  // the root opens it, a neighbour root switches at once while one is open,
  // 300 ms outside the root and its flyout closes it. Touch and a pen never.


  railRest(event, over) {
    if (!this.railFlyouts || event.pointerType !== 'mouse') return false;
    const open = this._flyoutId;

    const inOpen = node => node instanceof Node && open && (this.flyoutLayer(open)?.contains(node) || this.railList()?.querySelector(`[data-sf-menu-rail-root="${CSS.escape(open)}"]`)?.contains(node));

    clearTimeout(this._flyRestTimer);
    this._flyRestTimer = 0;

    if (over) {
      if (inOpen(event.target)) {
        clearTimeout(this._flyCloseTimer);
        this._flyCloseTimer = 0;
        return true;
      }

      const root = event.target?.closest?.('[data-sf-menu-rail-root]');
      if (!root || !this.railList()?.contains(root) || root.disabled) return true;
      const id = root.dataset.sfMenuRailRoot; // A root whose flyout a press or Escape closed under the mouse rests
      // closed until the pointer has left it (GB31 return R2).

      if (!open && id === this._flyRestHold) return true;

      if (open) {
        clearTimeout(this._flyCloseTimer);
        this._flyCloseTimer = 0;
        this.setFlyout(id, 'user');
        return true;
      }

      this._flyRestTimer = setTimeout(() => {
        this._flyRestTimer = 0;
        if (this.isConnected && this.railFlyouts) this.setFlyout(id, 'user');
      }, _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.MENU_REST_DELAY);
      return true;
    }

    if (this._flyRestHold) {
      const held = this.railList()?.querySelector(`[data-sf-menu-rail-root="${CSS.escape(this._flyRestHold)}"]`);
      if (!(event.relatedTarget instanceof Node && held?.contains(event.relatedTarget))) this._flyRestHold = '';
    }

    if (open && !inOpen(event.relatedTarget) && !this._flyCloseTimer) {
      this._flyCloseTimer = setTimeout(() => {
        this._flyCloseTimer = 0;
        const panel = this.flyoutLayer(this._flyoutId);
        if (panel?.contains(document.activeElement)) return;
        this.setFlyout('', 'user');
      }, _core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.MENU_CLOSE_GRACE.flyout);
    }

    return true;
  }

  onPointerOver = event => {
    if (this.railRest(event, true)) return;
    if (!this.hoverOpens(event)) return;
    const chain = new Set(this.itemChain(event.target));

    for (const key of [...this._hoverTimers.keys()]) {
      const [kind, id] = key.split('\u0000');
      if (kind === 'close' && chain.has(id) || kind === 'open' && !chain.has(id)) this.clearHoverTimer(key);
    }

    const [id] = chain;
    const item = id ? this.item(id) : null;
    if (!item?.children.length || item.disabled || this.isOpen(id)) return;
    const delay = this.flyoutRegion(item) ? _items_mjs__WEBPACK_IMPORTED_MODULE_14__.HOVER_REGION_OPEN_DELAY : _items_mjs__WEBPACK_IMPORTED_MODULE_14__.HOVER_OPEN_DELAY;
    this.hoverTimer(`open\u0000${id}`, delay, () => this.setOpen(id, true, 'user'));
  };
  onPointerOut = event => {
    if (this.railRest(event, false)) return;
    if (!this.hoverOpens(event)) return;
    const next = event.relatedTarget instanceof Node && this.contains(event.relatedTarget) ? new Set(this.itemChain(event.relatedTarget)) : new Set();

    for (const key of [...this._hoverTimers.keys()]) {
      const [kind, id] = key.split('\u0000');
      if (kind === 'open' && !next.has(id)) this.clearHoverTimer(key);
    }

    for (const id of this.openIds) {
      if (next.has(id)) continue;
      this.hoverTimer(`close\u0000${id}`, _items_mjs__WEBPACK_IMPORTED_MODULE_14__.HOVER_CLOSE_DELAY, () => {
        if (this.isOpen(id)) this.setOpen(id, false, 'user');
      });
    }
  }; // The arrows of a row (WAI-ARIA disclosure navigation, the optional keys):
  // Left and Right walk the row's first level, Home and End go to its ends,
  // Down and Up open a branch and enter its panel at the first or the last
  // row; in a panel Down and Up walk its rows, Home and End go to its ends,
  // Right opens a side panel and enters it, Left closes the side panel the
  // focus is in and gives the focus back to its branch; in a region Down and
  // Up walk its links and Left and Right its columns. Tab, Enter, Space and
  // Escape are as before. A column has no arrows: it is not a tree widget.

  onKeydown = event => {
    if (this.searchActive && this.searchKey(event)) return;
    if (this.viewKey(event)) return;
    if (!this.flyouts || event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey) return;
    const key = event.key;
    if (!['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(key)) return;
    const li = event.target?.closest?.('[data-sf-menu-item]');
    if (!li || !this.contains(li)) return;
    const region = event.target.closest('.sf-menu-region');
    const handled = region && li.contains(region) ? this.regionKey(region, event.target, key) : li.dataset.sfMenuLevel === '1' ? this.rowKey(li, key) : this.panelKey(li, event.target, key);
    if (handled) event.preventDefault();
  }; // The keys of the C436 views (section 6): a rail root's flyout opens
  // inward and closes outward; a drill goes back by ArrowLeft and Escape.

  viewKey(event) {
    if (event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey) return false;
    const key = event.key;
    const rtl = getComputedStyle(this.querySelector(':scope > nav') || this).direction === 'rtl';
    const inward = rtl ? 'ArrowLeft' : 'ArrowRight';
    const outward = rtl ? 'ArrowRight' : 'ArrowLeft';

    if (this.railFlyouts) {
      const root = event.target?.closest?.('[data-sf-menu-rail-root]');

      if (root && key === inward && this.railList()?.contains(root)) {
        const id = root.dataset.sfMenuRailRoot;
        this.setFlyout(id, 'user');
        this.whenRendered(() => {
          const panel = this.flyoutLayer(id);
          panel?.querySelector('a[href], button:not(:disabled)')?.focus();
        }, {
          next: true
        });
        event.preventDefault();
        return true;
      }

      const panel = event.target?.closest?.('[data-sf-menu-flyout]');

      if (panel && this.contains(panel)) {
        if (key === outward) {
          event.preventDefault();
          this.flyoutEscape();
          return true;
        }

        if (key === 'ArrowDown' || key === 'ArrowUp') {
          const controls = [...panel.querySelectorAll('a[href], button:not(:disabled)')].filter(node => node.getClientRects().length && !node.closest('[hidden]'));
          const at = controls.indexOf(event.target.closest('a[href], button'));

          if (at >= 0) {
            event.preventDefault();
            controls[(at + (key === 'ArrowDown' ? 1 : -1) + controls.length) % controls.length].focus();
            return true;
          }
        }
      }
    }

    if (this._drillId && (key === outward || key === 'Escape' && this.drawnView.firstLevel !== 'drawer')) {
      if (event.target?.closest?.('input, textarea')) return false;
      event.preventDefault();
      if (key === 'Escape') event.stopPropagation();
      this.drillBack();
      return true;
    }

    return false;
  } // The control a row's item is reached by: its link, or its branch button.


  rowControl(li) {
    const row = li?.querySelector(':scope > .sf-menu-element');
    if (!row) return null;
    const control = row.matches('a[href], button') ? row : row.querySelector(':scope > a[href], :scope > button');
    return control && !control.disabled ? control : null;
  } // The items of one list that can be reached, in order.


  reachable(list) {
    return Array.from(list?.children || []).filter(li => li.matches('[data-sf-menu-item]:not([hidden])') && this.rowControl(li));
  } // Opens a branch if it is closed, then gives the focus to the first or the
  // last control of its panel.


  enterBranch(li, last = false) {
    const id = li.dataset.sfMenuItem;

    const focusInside = () => {
      const panel = li.querySelector(':scope > .sf-menu, :scope > .sf-menu-region');
      if (!panel) return;
      const controls = panel.matches('.sf-menu-region') ? this.regionControls(panel) : this.reachable(panel).map(one => this.rowControl(one));
      (last ? controls[controls.length - 1] : controls[0])?.focus();
    };

    if (this.isOpen(id)) {
      focusInside();
      return true;
    }

    const outcome = this.setOpen(id, true, 'user');
    if (outcome.outcome !== 'applied') return false;
    this.whenRendered(focusInside, {
      next: true
    });
    return true;
  }

  rowKey(li, key) {
    const items = this.reachable(li.parentElement);
    const at = items.indexOf(li);
    if (at < 0) return false;

    if (key === 'ArrowLeft' || key === 'ArrowRight') {
      this.rowControl(items[(at + (key === 'ArrowRight' ? 1 : -1) + items.length) % items.length])?.focus();
      return true;
    }

    if (key === 'Home' || key === 'End') {
      this.rowControl(items[key === 'Home' ? 0 : items.length - 1])?.focus();
      return true;
    }

    if (!li.matches('.sf-menu-item--has-submenu')) return false;
    return this.enterBranch(li, key === 'ArrowUp');
  }

  panelKey(li, target, key) {
    const items = this.reachable(li.parentElement);
    const at = items.indexOf(li);
    if (at < 0) return false; // Inside the vertical-to-horizontal sense of the row: the side a panel
    // opens to is the row's inline end, mirrored in RTL.

    const rtl = getComputedStyle(this.querySelector(':scope > nav') || this).direction === 'rtl';
    const inward = rtl ? 'ArrowLeft' : 'ArrowRight';

    if (key === 'ArrowDown' || key === 'ArrowUp') {
      this.rowControl(items[(at + (key === 'ArrowDown' ? 1 : -1) + items.length) % items.length])?.focus();
      return true;
    }

    if (key === 'Home' || key === 'End') {
      this.rowControl(items[key === 'Home' ? 0 : items.length - 1])?.focus();
      return true;
    }

    if (key === inward) {
      if (!li.matches('.sf-menu-item--has-submenu')) return false;
      return this.enterBranch(li);
    } // Outward from a side panel: it closes and its branch takes the focus.


    const owner = li.parentElement?.closest('[data-sf-menu-item]');
    if (!owner || owner.dataset.sfMenuLevel === '1') return false;
    this.setOpen(owner.dataset.sfMenuItem, false, 'user');
    this.focusAfterRender(`[data-sf-menu-item="${CSS.escape(owner.dataset.sfMenuItem)}"] > .sf-menu-element [data-sf-menu-toggle], [data-sf-menu-item="${CSS.escape(owner.dataset.sfMenuItem)}"] > [data-sf-menu-toggle]`);
    return true;
  }

  regionControls(region) {
    return Array.from(region.querySelectorAll('a[href], button:not(:disabled), [tabindex]:not([tabindex="-1"])')).filter(node => node.getClientRects().length > 0);
  }

  regionKey(region, target, key) {
    const controls = this.regionControls(region);
    const at = controls.indexOf(target.closest('a[href], button, [tabindex]'));
    if (at < 0 || !controls.length) return false;

    if (key === 'ArrowDown' || key === 'ArrowUp') {
      controls[(at + (key === 'ArrowDown' ? 1 : -1) + controls.length) % controls.length].focus();
      return true;
    }

    if (key === 'Home' || key === 'End') {
      controls[key === 'Home' ? 0 : controls.length - 1].focus();
      return true;
    } // A column is a child of the region (or of its columns' grid) that holds
    // controls: Left and Right go to the first control of the one beside.


    const columns = Array.from(region.querySelectorAll(':scope > *, :scope > .sf-menu-region-columns > *')).filter(column => !column.matches('.sf-menu-region-columns') && this.regionControls(column).length);
    const column = columns.findIndex(one => one.contains(target));
    if (column < 0) return false;
    const rtl = getComputedStyle(region).direction === 'rtl';
    const step = key === 'ArrowRight' !== rtl ? 1 : -1;
    this.regionControls(columns[(column + step + columns.length) % columns.length])[0]?.focus();
    return true;
  } // A link's own press: a cancellable sf-menu-navigate first (and its old name
  // sf-menu:navigate, one cancel for both), so a host that routes the page
  // itself prevents it and the browser does not go. A press that opens
  // another tab or window is the browser's alone.


  onNavigate(event, link) {
    if (event.defaultPrevented || event.button > 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if ((link.getAttribute('target') || '_self') !== '_self') return;
    const item = this.item(link.dataset.sfMenuLink);
    if (!item) return;
    const allowed = this.sfEmit('navigate', {
      id: item.id,
      href: item.href,
      item
    });
    if (!allowed) event.preventDefault(); // Gone to the page: nothing stays open over it.

    if (this.flyouts) this.closeFlyouts('user');
    if (this.drawnView.firstLevel === 'drawer' && this._panelOpen) this._drawerFocusBack = true;
    this.setPanelOpen(false, 'user');
    this.setOverlayOpen(false, 'user');
    this.setFlyout('', 'user');
  } // The row of an item in the overlay, or its first row.


  focusOverlayItem(id) {
    const overlay = this.overlayLayer();
    if (!overlay) return;
    const li = id ? overlay.querySelector(`[data-sf-menu-item="${CSS.escape(id)}"]`) : null;
    const target = li && this.rowControl(li) || overlay.querySelector('a[href], button:not(:disabled)');
    target?.focus();
  }

  onFocusChange = event => {
    this.syncSurface();
    if (this.drawnView.firstLevel !== 'overlay') return;
    const rail = this.railList();
    if (!rail?.contains(event.target)) return;
    if (this._overlayHold || this._overlayOpen) return; // Keyboard focus only: a mouse press opens it by its own click.

    if (!event.target.matches?.(':focus-visible')) return;
    const id = event.target.closest('[data-sf-menu-item]')?.dataset.sfMenuItem || '';
    this.setOverlayOpen(true, 'user');
    this.whenRendered(() => this.focusOverlayItem(id), {
      next: true
    });
  }; // Focus that leaves the element closes a row's panels (WAI-ARIA disclosure
  // navigation); focus that leaves the page keeps them.

  onFocusOut = event => {
    const next = event.relatedTarget;
    if (next instanceof Node && !this.contains(next) && this.flyouts) this.closeFlyouts('user'); // The overlay closes when the focus leaves it (Tab out of the menu, or
    // back to the rail); the rail stays closed until the focus has left it.

    const overlay = this.overlayLayer();
    const rail = this.railList();

    if (this._overlayOpen && overlay?.contains(event.target) && !(next instanceof Node && overlay.contains(next))) {
      // A press that only moved focus to the overlay's own body keeps it.
      if (!(next === null && overlay.matches(':hover'))) {
        if (next instanceof Node && rail?.contains(next)) this._overlayHold = true;
        this.setOverlayOpen(false, 'user');
      }
    }

    if (rail?.contains(event.target) && !(next instanceof Node && (rail.contains(next) || overlay?.contains(next)))) this._overlayHold = false;
    if (this._flyoutId && !(next instanceof Node && this.contains(next)) && next !== null) this.setFlyout('', 'user');
    queueMicrotask(() => this.syncSurface());
  }; // A row's open panel is a surface over the page; the panel of a button is
  // one while the focus is in it. Either holds the shared open-surface mark,
  // so a drawer or a modal behind it stands back on Escape, and takes Escape
  // only as the innermost open layer.

  syncSurface() {
    const flyoutOpen = this.flyouts && this.openIds.length > 0; // The phone's drawer is a layer of the stack itself (C436): the button's
    // panel mark is not held over it.

    const panel = this.panelOpen && this.drawnView.firstLevel !== 'drawer' && this.contains(document.activeElement);
    this.holdSurface(this.isConnected && (flyoutOpen || panel || this._escapeTaken));
  }

  holdSurface(hold) {
    if (hold === this._holding) return;
    this._holding = hold; // A press outside comes from the layer stack's one listener, while the
    // menu is the top layer (§19.3).

    (0,_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__.holdOpenSurfaceMark)(this, hold, {
      onOutsidePress: this.onOutsidePress
    });

    if (hold) {
      document.addEventListener('keydown', this.onDocumentKeydown, true);
    } else {
      document.removeEventListener('keydown', this.onDocumentKeydown, true);
    }
  } // Escape closes the innermost open panel only -- the deepest open panel of
  // a row, the one the focus is in first, else the panel of the button -- and
  // gives the focus back to the button that opened it.


  onDocumentKeydown = event => {
    if (event.key !== 'Escape' || event.defaultPrevented || !(0,_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__.isTopOpenSurface)(this)) return; // The drawer is a layer of the stack: its Escape steps back out of a
    // drill first, then closes it (C436 section 9).

    if (this.drawnView.firstLevel === 'drawer') return; // The mark stays up until the press has reached every listener: the
    // re-render after closing runs between two of them, and a drawer reading
    // only the mark would otherwise close on the press that closed the panel.

    this._escapeTaken = true;
    setTimeout(() => {
      this._escapeTaken = false;
      this.syncSurface();
    });
    const innermost = this.innermostOpen();

    if (innermost) {
      event.preventDefault();
      event.stopPropagation();
      this.setOpen(innermost.id, false, 'user');
      this.focusAfterRender(`[data-sf-menu-toggle="${CSS.escape(innermost.id)}"]`);
      return;
    }

    if (this.panelOpen) {
      event.preventDefault();
      event.stopPropagation();
      this.setPanelOpen(false, 'user');
      this.focusAfterRender('[data-sf-menu-panel-toggle]');
    }
  }; // Outside the menu: the stack has checked that already.

  onOutsidePress = () => {
    if (this.flyouts) this.closeFlyouts('user');
  };

  innermostOpen() {
    if (!this.flyouts) return null;
    const open = new Set(this.openIds);
    if (!open.size) return null;

    const depth = id => ((0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.pathTo)(this.treeItems, id) || []).length;

    const focused = document.activeElement;
    const ids = [...open].sort((a, b) => depth(b) - depth(a));
    const withFocus = ids.find(id => this.querySelector(`[data-sf-menu-item="${CSS.escape(id)}"]`)?.contains(focused)); // The deepest open panel the focus is in or under, else the deepest.

    const deepest = ids[0];
    const chosen = withFocus && depth(withFocus) >= depth(deepest) ? withFocus : deepest;
    return this.item(chosen);
  }

  focusAfterRender(selector) {
    this.whenRendered(() => this.querySelector(selector)?.focus(), {
      next: true
    });
  }

  focusDelegate() {
    return this.querySelector('[data-sf-menu-panel-toggle], a[href], button:not(:disabled)');
  } // search (C30 amended 2026-11-09, R071 a): a column only -- a row keeps a
  // search button in its header.


  get searchActive() {
    return Boolean(this.search) && !this.flyouts && !this.railDrawn;
  }

  get searchQuery() {
    return this.searchActive ? this._query.trim() : '';
  } // The items the field leaves, or null while it is empty.


  searchResult() {
    const query = this.searchQuery;
    if (!query) return null;
    const all = this.menuItems;
    return (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.filterItems)(this.groupsDrawn ? all : (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.withoutGroups)(all), query);
  }

  searchField() {
    return this.querySelector('[data-sf-menu-search] input');
  }

  onSearchInput = event => {
    const field = event.target;
    if (!this.searchActive || field?.localName !== 'input' || !field.closest?.('[data-sf-menu-search]')) return;
    if (field.value === this._query) return;
    this._query = field.value;
    this.requestComponentUpdate('search');
    const result = this.searchResult();
    this.sfEmit('search', {
      query: this.searchQuery,
      count: result ? result.count : 0
    });
  };

  setQuery(value) {
    const field = this.searchField();
    if (field) field.value = value;
    if (value === this._query) return;
    this._query = value;
    this.requestComponentUpdate('search');
    const result = this.searchResult();
    this.sfEmit('search', {
      query: this.searchQuery,
      count: result ? result.count : 0
    });
  } // The rows a person walks with the arrows from the field: each row's own
  // control -- its link, its branch button, a group's heading button -- not
  // a split row's chevron.


  searchRows() {
    const list = this.querySelector(':scope > nav > ul.sf-menu');
    if (!list || list.hidden) return [];
    return [...list.querySelectorAll('.sf-menu-element:is(a[href], button), .sf-menu-element > a.sf-menu-element-wrap[href], button.sf-menu-group-heading')].filter(control => !control.disabled && !control.closest('[hidden]'));
  } // Down from the field enters the first result, Down and Up walk the
  // results, Up from the first gives the focus back to the field; Escape in
  // the field clears it, in the results goes back to the field.


  searchKey(event) {
    if (event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey) return false;
    const key = event.key;
    if (!['ArrowDown', 'ArrowUp', 'Escape'].includes(key)) return false;
    const field = this.searchField();
    if (!field) return false;
    const inField = event.target === field;

    if (inField) {
      if (key === 'Escape') {
        if (!field.value) return false;
        event.preventDefault();
        event.stopPropagation();
        this.setQuery('');
        return true;
      }

      if (key === 'ArrowDown') {
        const first = this.searchRows()[0];
        if (!first) return false;
        event.preventDefault();
        first.focus();
        return true;
      }

      return false;
    }

    const rows = this.searchRows();
    const at = rows.indexOf(event.target);
    if (at === -1) return false;
    event.preventDefault();

    if (key === 'Escape') {
      event.stopPropagation();
      field.focus();
    } else if (key === 'ArrowDown') {
      rows[Math.min(at + 1, rows.length - 1)].focus();
    } else if (at === 0) {
      field.focus();
    } else {
      rows[at - 1].focus();
    }

    return true;
  } // The words that match, highlighted without touching the markup (the CSS
  // Custom Highlight API): ::highlight(sf-menu-match) draws them with the
  // Framework's mark colour. The highlight is shared by every sf-menu on the
  // page; each keeps its own ranges in it.


  syncSearchHighlight() {
    const query = (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.foldWords)(this.searchQuery).trim();
    const ranges = [];

    if (query) {
      for (const node of this.querySelectorAll(':scope > nav > ul.sf-menu :is(.sf-menu-element-text, .sf-menu-group-label)')) {
        // The words are a text node between the template's markers.
        for (const words of node.childNodes) {
          if (words.nodeType !== 3) continue;
          const folded = (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.foldWords)(words.data);
          let at = folded.indexOf(query);

          while (at !== -1) {
            const range = document.createRange();
            range.setStart(words, at);
            range.setEnd(words, at + query.length);
            ranges.push(range);
            at = folded.indexOf(query, at + query.length);
          }
        }
      }
    }

    this.setMatchRanges(ranges);
  }

  setMatchRanges(ranges) {
    const registry = globalThis.CSS?.highlights;
    const Kind = globalThis.Highlight;
    if (!registry || typeof Kind !== 'function') return;
    let highlight = registry.get('sf-menu-match');

    if (!highlight && ranges.length) {
      highlight = new Kind();
      registry.set('sf-menu-match', highlight);
    }

    if (!highlight) return;

    for (const range of this._matchRanges) highlight.delete(range);

    for (const range of ranges) highlight.add(range);

    this._matchRanges = ranges;
    if (!highlight.size) registry.delete('sf-menu-match');
  } // A box that scrolls says so with sf-menu--scroll -- a box with a border
  // draws the path's line one pixel inside it then, as the border area is
  // clipped (R084) -- and with sf-menu--scrollbar when its scrollbar takes
  // room: a column gives the scrollbar its end padding back (C07). A row's panel scrolls only when it does not fit; else nothing
  // clips the line on its border.


  syncScroll(box, panel = false) {
    if (!box?.isConnected) return;
    if (panel) box.style.overflowY = 'visible';
    const over = box.scrollHeight > box.clientHeight + 1;
    if (panel) box.style.overflowY = over ? 'auto' : 'visible';
    const style = getComputedStyle(box);
    const scrolls = over && (panel || ['auto', 'scroll'].includes(style.overflowY));
    const bar = box.offsetWidth - box.clientWidth - (parseFloat(style.borderLeftWidth) || 0) - (parseFloat(style.borderRightWidth) || 0);
    box.classList.toggle('sf-menu--scroll', scrolls);
    box.classList.toggle('sf-menu--scrollbar', scrolls && bar > 0.5);
  }

  watchColumnScroll() {
    const list = this.flyouts ? null : this.querySelector(':scope > nav > ul.sf-menu');

    if (this._scrollWatched === list) {
      if (list) this.syncScroll(list);
      return;
    }

    this._scrollObserver?.disconnect();
    this._scrollWatched = list;
    if (!list || typeof ResizeObserver === 'undefined') return;
    this._scrollObserver = new ResizeObserver(() => this.syncScroll(list));

    this._scrollObserver.observe(list);

    this.syncScroll(list);
  } // A row's panels are placed by the Framework's geometry, as the class menu
  // places them: the first level below its item, deeper ones to the inline
  // end; both flip and shift inside the viewport instead of overflowing it.
  // Below md (a phone, R179) a row has no room for side panels: the levels
  // under the first panel open in place inside it, as a column's do (C30:
  // the phone's tree, no drill-in), so nothing stands outside the viewport
  // or over its own chain.


  syncAnchors() {
    const wanted = new Set();
    const inPlace = this._narrow;

    if (this.flyouts) {
      for (const id of this.openIds) {
        const row = this.querySelector(`[data-sf-menu-item="${CSS.escape(id)}"]`);
        const submenu = row?.querySelector(':scope > ul.sf-menu, :scope > .sf-menu-region');
        if (!submenu || submenu.hidden) continue;
        const side = row.dataset.sfMenuLevel !== '1' && !submenu.matches('.sf-menu-region');

        if (side && inPlace) {
          if (this._anchors.has(submenu)) this.releaseAnchor(submenu);
          submenu.setAttribute('data-sf-menu-in-place', '');
          delete submenu.dataset.sfSide;
          continue;
        }

        submenu.removeAttribute('data-sf-menu-in-place');
        wanted.add(submenu);

        const current = this._anchors.get(submenu);

        if (current) {
          current.anchor.update();
          this.syncScroll(submenu, true);
          continue;
        }

        const saved = ['min-width', 'overflow-y'].map(name => [name, submenu.style.getPropertyValue(name), submenu.style.getPropertyPriority(name)]);
        submenu.style.overflowY = 'auto';
        let anchor;

        if (submenu.matches('.sf-menu-region')) {
          // A region is as wide as the header the row stands in -- else the
          // row's own nav -- and opens under it.
          const header = this.closest('.sf-site-header, header') || this.querySelector(':scope > nav') || row;
          anchor = (0,_core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_8__.anchorFloating)(header, submenu, {
            side: 'block-end',
            align: 'start',
            offset: 0,
            matchWidth: true,
            fitHeight: true,
            onPosition: () => this.syncScroll(submenu, true)
          });
        } else if (row.dataset.sfMenuLevel === '1') {
          // min-inline-size: 100% would resolve against the viewport once fixed.
          submenu.style.minWidth = `${row.getBoundingClientRect().width}px`; // It stands the gap under the header's edge, not under the row:
          // sf-header-site says how far its edge is below the row
          // (--sf-site-header--edge), so the current section's line on that
          // edge stays in sight while the panel is open (C30, R060).

          anchor = (0,_core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_8__.anchorFloating)(row, submenu, {
            side: 'block-end',
            align: 'start',
            offset: 'calc(var(--sf-site-header--edge, calc(var(--sf-px) * 0)) + var(--sf-space-1\\/4))',
            fitHeight: true,
            onPosition: () => this.syncScroll(submenu, true)
          });
        } else {
          // A side panel stands beside the panel its row is in, not over it:
          // past that panel's own edge (its padding and border) by the gap
          // between panels, its first row level with the row that opened it.
          // Its side is the chain's: the first side level takes the side
          // with room for every level still under it, and the levels under
          // it keep that side, so no level opens back over its own chain
          // (no zig-zag at the window's edge). Only a level that has no room
          // on that side at all turns over. The chevron stays › (R059).
          const panel = row.parentElement;
          submenu.style.minWidth = `${row.getBoundingClientRect().width}px`;
          const outer = panel.getBoundingClientRect();
          const box = row.getBoundingClientRect();
          const own = getComputedStyle(submenu);
          const gap = positioning().resolveLength('var(--sf-space-1\\/4)', this);
          const inherited = panel.dataset.sfSide;
          let side = 'inline-end';

          if (inherited === 'inline-start' || inherited === 'inline-end') {
            side = inherited;
          } else {
            const width = submenu.getBoundingClientRect().width + gap;
            const needed = width * panelDepth(this.item(id));
            const rtl = getComputedStyle(this).direction === 'rtl';
            const right = document.documentElement.clientWidth - outer.right;
            const left = outer.left;
            const [after, before] = rtl ? [left, right] : [right, left];
            side = after >= needed || after >= before ? 'inline-end' : 'inline-start';
          }

          submenu.dataset.sfSide = side;
          anchor = (0,_core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_8__.anchorFloating)(row, submenu, {
            side,
            align: 'start',
            fitHeight: true,
            offset: Math.max(outer.right - box.right, box.left - outer.left) + gap,
            alignmentOffset: -((parseFloat(own.paddingTop) || 0) + (parseFloat(own.borderTopWidth) || 0)),
            // The height it is given is known once placed: a panel cut to
            // the window scrolls, and its path line steps inside (R084).
            onPosition: () => this.syncScroll(submenu, true)
          });
        }

        this._anchors.set(submenu, {
          anchor,
          saved
        });

        this.syncScroll(submenu, true);
      }
    }

    for (const submenu of [...this._anchors.keys()]) if (!wanted.has(submenu)) this.releaseAnchor(submenu);

    if (!inPlace || !this.flyouts) {
      for (const submenu of this.querySelectorAll('ul.sf-menu[data-sf-menu-in-place]')) submenu.removeAttribute('data-sf-menu-in-place');
    }
  }

  releaseAnchor(submenu) {
    const current = this._anchors.get(submenu);

    if (!current) return;
    current.anchor.stop();

    for (const [name, value, priority] of current.saved) {
      if (value) submenu.style.setProperty(name, value, priority);else submenu.style.removeProperty(name);
    }

    this._anchors.delete(submenu);
  } // A row that does not fit the width it is given becomes the button; it is
  // a row again once the width it needed is there.
  // The width the phone's step is read on. A row in sf-header-site reads the
  // bar's own width: the bar collapses on it (a container condition), and a
  // row that read the window instead stayed a wide row of «Ещё» in a bar
  // narrower than the window -- a column, a card, an example frame -- where
  // its «Меню» branch ran over the bar's actions (C104). Elsewhere the window.


  readNarrow() {
    const frame = this.closest?.('.sf-site-header');
    const width = frame?.getBoundingClientRect?.().width;

    if (frame && width > 0) {
      const rem = Number.parseFloat(globalThis.getComputedStyle?.(document.documentElement).fontSize) || 16;
      return width < Number.parseFloat(_core_js_breakpoints_js__WEBPACK_IMPORTED_MODULE_5__.BREAKPOINTS.md) * rem;
    }

    return this._narrowMedia?.matches === true;
  } // The bar the row stands in, watched while it is there: the menu is placed
  // into the bar's nav after the bar draws, so each drawing looks again.


  watchFrame() {
    const frame = this.closest?.('.sf-site-header') || null;
    if (frame === this._frame) return;
    this._frameObserver?.disconnect();
    this._frameObserver = null;
    this._frame = frame;

    if (frame && typeof ResizeObserver !== 'undefined') {
      this._frameObserver = new ResizeObserver(() => this._onNarrow?.());

      this._frameObserver.observe(frame);
    }

    this._onNarrow?.();
  }

  observeWidth() {
    this.watchFrame();
    const nav = this.querySelector(':scope > nav.sf-smart-menu');
    if (!nav || typeof ResizeObserver === 'undefined') return;

    if (this._observed !== nav) {
      this._resizeObserver?.disconnect();
      this._resizeObserver = new ResizeObserver(() => this.measureFit());

      this._resizeObserver.observe(nav);

      this._observed = nav;
    }

    this.measureFit();
  } // The bar the row stands in, when it lays the row out itself: an
  // sf-header-site with collapse auto (C371, C372) measures its own row and
  // gives way in its order -- tools, then this row's items into «Ещё», then
  // the menu button -- so the row's measure goes through it, and it asks the
  // row back with the room it has decided (measureFit({driven: true})). One
  // decision, before the paint, in the observer that saw the width change.


  rowHost() {
    const host = this._frame?.parentElement;
    return host && typeof host.drivesRow === 'function' && host.drivesRow(this) ? host : null;
  }

  measureFit({
    driven = false
  } = {}) {
    const nav = this._observed;
    if (!nav?.isConnected) return;

    if (this.moreActive) {
      const host = driven ? null : this.rowHost();

      if (host) {
        host.fitRow();
        return;
      }

      this.measureOverflow(nav, {
        driven
      });
      return;
    }

    if (this._overflowHidden.length) this.setOverflowHidden([]);

    if (!this.collapseOnPhone || !this._narrow) {
      if (this._autoCollapsed) {
        this._autoCollapsed = false;
        this.requestComponentUpdate('collapse');
      }

      return;
    }

    const width = nav.clientWidth;

    if (!this._autoCollapsed) {
      const list = nav.querySelector(':scope > ul.sf-menu');
      const needed = list ? list.scrollWidth : 0;

      if (needed > width + 1) {
        this._neededWidth = needed;
        this._autoCollapsed = true;
        this.requestComponentUpdate('collapse');
      }
    } else if (width >= this._neededWidth) {
      this._autoCollapsed = false;
      this.requestComponentUpdate('collapse');
    }
  } // The row as it would be drawn whole: each first-level item's width --
  // every item and «Ещё» shown for the measure, in the same task, so nothing
  // is painted -- the gap, the room, the item that must stay (the section
  // that holds the current page, unless keep-current is false) and the
  // width of the whole row with the nav's own edges. null when the row has
  // no list or no «Ещё» yet.


  measureRow(nav) {
    const list = nav?.querySelector(':scope > ul.sf-menu');
    const more = list?.querySelector(':scope > .sf-menu-item--more');
    if (!list || !more) return null;
    const tops = Array.from(list.children).filter(li => li !== more && li.matches('[data-sf-menu-item], [data-sf-menu-placeholder]'));
    const was = [...tops, more].map(li => li.hidden);

    for (const li of [...tops, more]) li.hidden = false; // Layout boxes (layoutWidth): a row under a transformed ancestor (a
    // scaled preview) reads the widths it is laid out at, not its screen's.


    const widths = tops.map(li => (0,_core_js_overflow_row_js__WEBPACK_IMPORTED_MODULE_6__.layoutWidth)(li));
    const moreWidth = (0,_core_js_overflow_row_js__WEBPACK_IMPORTED_MODULE_6__.layoutWidth)(more);
    [...tops, more].forEach((li, at) => {
      li.hidden = was[at];
    });
    const gap = parseFloat(getComputedStyle(list).columnGap) || 0;
    const ids = tops.map(li => li.dataset.sfMenuItem || li.dataset.sfMenuPlaceholder);
    const currentId = this.currentId;
    const above = currentId ? [currentId, ...((0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.pathTo)(this.menuItems, currentId) || [])] : []; // keep-current false: the current section leaves the row in its turn,
    // and «Ещё» holding it says so (its mark and its name).

    const keep = this.keepCurrent === false ? -1 : ids.findIndex(id => above.includes(id)); // The room in fractional pixels (the row engine's rowRoom; clientWidth
    // is a whole pixel, the C54 return), the arithmetic the shared engine's
    // (fitRow, owner decision C155 (1)).

    const room = (0,_core_js_overflow_row_js__WEBPACK_IMPORTED_MODULE_6__.layoutRowRoom)(nav);
    const edges = (0,_core_js_overflow_row_js__WEBPACK_IMPORTED_MODULE_6__.layoutWidth)(nav) - room;
    const whole = widths.reduce((sum, width) => sum + width, 0) + gap * Math.max(0, widths.length - 1) + edges; // The narrowest row that still is a row: the item that stays (the
    // current section, else the first) beside «Ещё», with the nav's edges.
    // Narrower than that, nothing but «Ещё» is left: the bar's menu button
    // is the place then (sf-header-site collapse auto, C371).

    const first = widths.length ? widths[keep >= 0 ? keep : 0] : 0;
    const least = widths.length > 1 ? first + gap + moreWidth + edges : whole;
    return {
      widths,
      moreWidth,
      gap,
      ids,
      keep,
      room,
      whole,
      least
    };
  } // What the row asks of the place it stands in: whole, the width of every
  // item side by side; least, the narrowest row with one item and «Ещё». The
  // bar that lays the row out (rowHost) reads it, in the same task as its
  // own measure. null while the row is not drawn as a row with «Ещё».


  rowNeeds() {
    const nav = this._observed;
    if (!this.moreActive || !nav?.isConnected) return null;
    const row = this.measureRow(nav);
    return row ? {
      whole: row.whole,
      least: row.least
    } : null;
  } // overflow more (priority+, C30, C371): the items that do not fit leave
  // the row from its end; the section that holds the current page stays
  // while it fits beside «Ещё» -- it changes places with the last shown one.
  // sf-menu-overflow says which left, and whether any item is left (fits),
  // each time that changes.


  measureOverflow(nav, {
    driven = false
  } = {}) {
    const row = this.measureRow(nav);
    if (!row) return;
    const {
      widths,
      moreWidth,
      gap,
      ids,
      keep,
      room,
      whole
    } = row; // The width of the whole row, every item shown and no «Ещё», with the
    // nav's own edges: the room the row asks. The nav's width is the room it
    // is given (contain: inline-size), so as content it is nothing; a place
    // that sizes the nav from its content -- sf-header-site's centred nav --
    // reads this instead (--sf-menu--row-size) and gives the row that much
    // while it fits. It does not change with the items that left, so the
    // row's own measure stays the room it is given (Docara, 2026-11-18).

    const rowSize = `${Math.ceil(whole)}px`;
    if (nav.style.getPropertyValue('--sf-menu--row-size') !== rowSize) nav.style.setProperty('--sf-menu--row-size', rowSize);
    const stays = new Set((0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.fitRow)(widths, moreWidth, room, gap, keep));
    this.setOverflowHidden(ids.filter((_, at) => !stays.has(at)), nav.clientWidth, driven);
  }

  setOverflowHidden(hidden, width, driven = false) {
    if (hidden.length === this._overflowHidden.length && hidden.every((id, at) => id === this._overflowHidden[at])) return; // A row in a box that takes its width from its content (a header not yet
    // drawn, a shrink-to-fit cell) gets wider when items leave it and
    // narrower when they come back: going straight back to the set it just
    // left, sooner than a frame or two, is that loop -- the row keeps the
    // set with more items under «Ещё» until its width changes on its own.
    // A row its bar lays out (driven) is given its room by the bar's own
    // decision, never by its content: no loop to guard, and the guard would
    // keep a set the bar has already left.

    const key = hidden.join('\u0000');
    const now = typeof performance === 'undefined' ? Date.now() : performance.now();
    const flip = this._overflowFlip;
    if (!driven && flip && flip.back === key && now - flip.at < 100 && hidden.length < this._overflowHidden.length) return; // The other way round: a set with fewer items under «Ещё» that bounced
    // straight back (the row narrowed once they were shown) does not hold at
    // the width it was measured at; a later measure at that same width (a
    // panel opening re-draws the row) keeps the row as it is, and the open
    // panel stays.

    const loop = this._overflowLoop;
    if (!driven && loop && loop.key === key && width !== undefined && loop.width === width) return;

    if (!driven && flip && flip.back === key && now - flip.at < 100 && hidden.length > this._overflowHidden.length) {
      this._overflowLoop = {
        key: this._overflowHidden.join('\u0000'),
        width: flip.width
      };
    }

    this._overflowFlip = {
      back: this._overflowHidden.join('\u0000'),
      at: now,
      width
    }; // A panel open over the row was placed for the row as it was.

    if (this.flyouts) this.closeFlyouts('method');
    this._overflowHidden = hidden;
    this.requestComponentUpdate('overflow');
    const all = (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.withoutGroups)(this.menuItems).length;
    this.sfEmit('overflow', {
      hidden: [...hidden],
      fits: hidden.length < all || all === 0
    });
  }

  afterRender(callback) {
    if (typeof callback === 'function') return super.afterRender(callback);
    this.syncAnchors();
    this.observeWidth();
    this.syncSurface();
    this.watchColumnScroll();
    this.syncSearchHighlight();
    this.syncLayers();
    this.syncView();
    return undefined;
  }

  templateContext() {
    const props = this.getPropsContext(); // The view first (C436 section 4), reflected before the paint so the
    // sheet draws the same frame the template does.

    const view = this.currentView();
    this._view = view;
    (0,_core_js_menu_view_js__WEBPACK_IMPORTED_MODULE_10__.reflectMenuView)(this, view);
    if (view.firstLevel !== 'overlay') this._overlayOpen = false;
    if (!(view.firstLevel === 'rail' && view.branches === 'flyout')) this._flyoutId = '';
    if (view.branches !== 'drill') this._drillId = '';
    this.syncMode();
    const all = this.menuItems;
    const result = this.searchResult();
    const items = result ? result.items : this.groupsDrawn ? all : (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.withoutGroups)(all);
    const currentId = this.currentId;
    const tree = this.treeItems;
    const moreActive = this.moreActive;
    const selector = this.collapse === 'narrow' && this.collapsed;
    const adapts = this.adaptSteps(view); // The glyphs a later state draws -- the drill's «Назад», the pin
    // button's other form -- are asked of the icon subset with the first
    // drawing, among the page's first icons, so the font holds them when
    // that state is drawn: asked when the row appeared, the glyph came a
    // third of a second after it (GB22 acceptance note N3).

    (0,_helpers_cycle_js__WEBPACK_IMPORTED_MODULE_13__.preloadControlIcons)(this, this.laterGlyphs());
    return this.createTemplateContext({ ...props,
      component: this,
      // The host's path id (§7.1.1, simai/ui-source#41): <path>--list and
      // <path>--menu-<n>, n the item's place in this element's own map.
      id: (0,_core_js_instance_path__WEBPACK_IMPORTED_MODULE_2__.partId)((0,_core_js_instance_path__WEBPACK_IMPORTED_MODULE_2__.instancePath)(this, {
        kind: 'sf-menu'
      })),
      items,
      // While the field holds words, the branches that lead to a match are
      // open and the others closed, whatever the person had opened.
      open: result ? result.open : new Set(this.openIds),
      currentId,
      // The branches above the current page: a closed one draws the bar (C23).
      holding: new Set(currentId ? (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.pathTo)(tree, currentId) || [] : []),
      // overflow more: the first-level items that left the row (drawn there
      // as placeholders) and the «Ещё» branch that holds them.
      hidden: new Set(moreActive ? this._overflowHidden : []),
      moreItem: moreActive ? tree[tree.length - 1] : null,
      moreShown: moreActive && this._overflowHidden.length > 0,
      moreId: _items_mjs__WEBPACK_IMPORTED_MODULE_14__.MORE_ID,
      // «Ещё» holding the current page says so in its name (C371, with
      // keep-current false or a current section too wide to stay).
      holdsCurrentName: label => `${label}, ${this.sfWord('holds-current')}`,
      regionContent: name => this.regionNodes(name),
      // collapse narrow: the button is a selector showing the current item.
      selector,
      selectedItem: selector && currentId ? (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.findItem)(all, currentId) : null,
      statusWord: status => this.sfWord(`status-${status}`),
      // A split row's chevron is named after its section: «Каталог: подразделы».
      subsectionsName: label => `${label}: ${this.sfWord('subsections')}`,
      indicator: this.indicator,
      bordered: this.bordered,
      search: this.searchActive,
      searchPlaceholder: this.getAttribute('search-placeholder') || this.sfWord('search-placeholder'),
      searchEmpty: Boolean(result) && result.items.length === 0,
      searchEmptyWords: this.sfWord('search-empty'),
      // No items yet: the loading line or the failure of the first read.
      blankState: this.blankState(all),
      searchStatus: result ? result.items.length ? this.sfWord('search-found', {
        count: result.count
      }) : this.sfWord('search-empty') : '',
      newTabWords: this.sfWord('new-tab'),
      flyouts: this.flyouts,
      collapsed: this.collapsed,
      panelOpen: this.panelOpen,
      rail: this.railDrawn,
      appearance: this.legacyRail ? 'navigation' : this.appearance,
      legacyRail: this.legacyRail,
      view,
      // The column an overlay or a drawer draws: every item, groups too.
      columnItems: result ? result.items : all,
      hosted: this.hosted,
      overlay: view.firstLevel === 'overlay',
      overlayOpen: this._overlayOpen,
      railFlyouts: view.firstLevel === 'rail' && view.branches === 'flyout',
      nameTips: view.firstLevel === 'rail',
      flyoutId: this._flyoutId,
      drill: view.branches === 'drill',
      drillId: this._drillId,
      drillItem: this._drillId ? (0,_items_mjs__WEBPACK_IMPORTED_MODULE_14__.findItem)(all, this._drillId) : null,
      drawer: view.firstLevel === 'drawer' && !this.hosted,
      rowIcons: view.icons,
      letters: view.letters,
      backWords: this.sfWord('back'),
      pin: this.pinShown ? {
        pressed: view.collapsed,
        expanded: view.firstLevel === 'expanded',
        label: this.sfWord(view.firstLevel === 'expanded' ? 'pin-collapse' : 'pin-expand')
      } : null,
      side: view.side,
      adapts,
      // A column that becomes the overlay rail at the tablet step (R10)
      // prints that rail for the static markup's tablet rule (section 10):
      // the rows and the pin as the element draws them at that step.
      // Printed only: the snapshot's boot asks for it (printStandIns), a live
      // page never does, so the live element's rows are its own alone.
      tablet: adapts.includes('tablet') && globalThis.SF_BOOT_CONFIG?.printStandIns === true ? this.tabletRail(all, view) : null,
      label: this.getAttribute('aria-label') || this.getProp('label') || this._childLabel,
      toggleLabel: this.getAttribute('toggle-label') || this.sfWord('toggle-label'),
      domId: id => this.domId(id),
      rootClass: this.getRootClass()
    });
  } // A region's template (<template slot="region-<name>">), stamped once: the
  // region keeps its nodes from one render to the next.


  regionNodes(name) {
    if (!name) return null;
    if (this._regionNodes.has(name)) return this._regionNodes.get(name);
    const nodes = this._slotTemplates.get(`region-${name}`) || [];
    if (!nodes.length) return null;
    const stamped = nodes.map(node => node.cloneNode(true));

    this._regionNodes.set(name, stamped);

    return stamped;
  }

  template() {
    return (0,_js_templates_default__WEBPACK_IMPORTED_MODULE_12__.renderMenuTemplate)(this.templateContext());
  }

}

SfSmartMenu.define('sf-menu');

__webpack_async_result__();
} catch(e) { __webpack_async_result__(e); } });

/***/ },

/***/ "e29406217b0b"
(module, __webpack_exports__, __webpack_require__) {

__webpack_require__.a(module, async (__webpack_handle_async_dependencies__, __webpack_async_result__) => { try {
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   renderMenuTemplate: () => (/* binding */ renderMenuTemplate)
/* harmony export */ });
/* harmony import */ var lit__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("2a080a730149");
/* harmony import */ var lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("efa66f8927d1");
/* harmony import */ var _items_mjs__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__("7332c9a6d69c");
var __webpack_async_dependencies__ = __webpack_handle_async_dependencies__([lit__WEBPACK_IMPORTED_MODULE_0__, lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__]);
([lit__WEBPACK_IMPORTED_MODULE_0__, lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__] = __webpack_async_dependencies__.then ? (await __webpack_async_dependencies__)() : __webpack_async_dependencies__);
/* harmony import */ var lit__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(lit__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__);




function joinClasses(...tokens) {
  return tokens.flat().filter(Boolean).join(' ');
} // The class menu's level classes: four levels, a deeper one drawn as the
// fourth.


const levelClass = level => `sf-menu-element--level-${Math.min(Math.max(level, 1), _items_mjs__WEBPACK_IMPORTED_MODULE_2__.LEVEL_LIMIT)}`; // The glyph the class runtime writes on a branch: a top-level panel of a row
// opens below it (down, up when open); a deeper panel of a row opens to the
// side and its glyph is always › (inline end; mirrored in RTL only): the
// panel's side follows the room, the glyph never turns (C30, R059); a
// column's branch opens in place (right, down when open).


function branchGlyph(context, level, open) {
  if (context.flyouts && level === 1) return open ? 'keyboard_arrow_up' : 'keyboard_arrow_down';
  if (context.flyouts) return 'chevron_right';
  return open ? 'keyboard_arrow_down' : 'chevron_right';
} // A count is the class counter: a .sf-badge with data-count, which the badges
// runtime caps at 99+, hides at 0 and names after the label. Any other badge
// is a short label in the same place. Each names its look (owner decision C140
// (3)): a count is a quantity, grey tonal, unless the item's status is error --
// then it is the attention count, the one filled look, red; a label is grey
// tonal. Both drew the badge without a look, the dark grey fill. In the rail
// the count sits on the icon as an anchored badge, red, as before.


const ATTENTION = 'sf-badge--main sf-badge--error';
const QUANTITY = 'sf-badge--tonal sf-badge--neutral';

function renderBadge(item) {
  if (!item.badge) return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  const count = (0,_items_mjs__WEBPACK_IMPORTED_MODULE_2__.badgeCount)(item.badge);
  return count !== null ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class=${`sf-badge ${item.status === 'error' ? ATTENTION : QUANTITY}`} data-count=${count}></span>` : (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class="sf-badge sf-badge--tonal sf-badge--neutral sf-badge--tight">${item.badge}</span>`;
} // An item's status: the class dot of its tone at the row's end, before the
// counter, and its word in the link's name («Адрес, внимание»), out of sight.


function renderStatus(context, item) {
  if (!item.status) return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class=${`sf-dot sf-dot--size-1/2 sf-dot--${item.status}`} aria-hidden="true"><span class="sf-dot-item"></span></span><span class="sf-menu-element-status">${context.statusWord(item.status)}</span>`;
} // A link that leaves the site (C30 amended, R071): ↗ at the row's end, and
// in the link's name, out of sight, that it opens in a new tab when it does.


function renderExternal(context, item) {
  if (!item.external) return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<i class="sf-icon sf-menu-element-external" aria-hidden="true">arrow_outward</i>${item.target === '_blank' ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class="sf-menu-element-status">${context.newTabWords}</span>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}`;
} // The icon slot: the item's icon; in a rail a first-level item without one
// shows its first letter, so the rail stays one width (C436 R15). A top row
// draws no first-level icon (R5).


function renderIcon(context, item, level) {
  if (level === 1 && context.flyouts && context.rowIcons === false) return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  if (item.icon) return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<i class="sf-icon sf-menu-element-icon" aria-hidden="true">${item.icon}</i>`;

  if (level === 1 && context.letters && context.railRow) {
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class="sf-menu-element-icon sf-smart-menu-letter" aria-hidden="true">${Array.from(String(item.label || '').trim())[0] || ''}</span>`;
  }

  return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
} // What a row holds, in the class order: an icon, the words, a status dot and a
// counter.


function renderWrapContent(context, item, level = 0) {
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`${renderIcon(context, item, level)}<span class="sf-menu-element-text">${item.label}</span>${renderStatus(context, item)}${renderBadge(item)}${renderExternal(context, item)}`;
} // A link's own target: rel noopener for a new tab.


const targetOf = item => item.target || lit__WEBPACK_IMPORTED_MODULE_0__.nothing;

const relOf = item => item.target === '_blank' ? 'noopener' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing;

const renderWrap = (context, item, level = 0) => (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class="sf-menu-element-wrap">${renderWrapContent(context, item, level)}</span>`; // The branch's disclosure glyph as the class draws it inside a button row: an
// icon-button box hidden from assistive technology, the button being the row.


const renderTrailing = glyph => (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class="sf-icon-button" aria-hidden="true"><span class="sf-icon" aria-hidden="true">${glyph}</span></span>`; // A first-level item a row with overflow more shows in its «Ещё» panel stays
// in the row as a placeholder, hidden: the same row, so its width is measured
// as it would be drawn, without the names and the controls of the real one.


function renderRow(context, item, level, branch, open, submenuId, placeholder = false) {
  const current = context.currentId === item.id;

  const own = value => placeholder ? lit__WEBPACK_IMPORTED_MODULE_0__.nothing : value; // A row with items under it that holds the current page and shows no list
  // -- a closed branch, a rail row -- takes the class menu's bar (C23).
  // In a row every level keeps the mark while its panel is open: the panel
  // is over the page, not the row, and an open path row keeps its medium
  // label and primary › on the select plate (C30, R057).


  const holds = item.children.length > 0 && context.holding.has(item.id) && (!open || context.flyouts);
  const classes = joinClasses('sf-menu-element', levelClass(level), branch ? 'sf-menu-element--has-submenu' : '', open ? 'open' : '', holds ? 'sf-menu-element--holds-current' : '', item.disabled ? 'disabled' : '');
  const linked = Boolean(item.href) && !item.disabled; // A rail row is its icon alone: its name -- with its status and count
  // words -- is the Framework's tooltip beside it on hover, keyboard focus
  // and a long press (C59 timing, as the admin set's rail, C320; group build
  // 21), through the icon buttons' shared name tooltip (data-sf-name-tip).

  const tip = context.nameTips && context.railRow && !placeholder ? context.side === 'end' ? 'inline-start' : 'inline-end' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing;

  if (!branch) {
    // A destination is a link; an unavailable one keeps its place as a link
    // without an address, out of the tab order. A row without an address is
    // words in the row's place.
    if (linked) {
      return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<a class=${classes} href=${item.href} aria-current=${current ? 'page' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
                     target=${targetOf(item)} rel=${relOf(item)}
                     data-sf-menu-link=${own(item.id)} data-sf-name-tip=${tip}>${renderWrap(context, item, level)}</a>`;
    }

    if (item.disabled) return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<a class=${classes} aria-disabled="true">${renderWrap(context, item, level)}</a>`;
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class=${classes} aria-current=${current ? 'page' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing} data-sf-name-tip=${tip}>${renderWrap(context, item, level)}</span>`;
  }

  const glyph = branchGlyph(context, level, open); // A branch that is also a destination: the link and the disclosure button
  // are siblings inside the row, as the class menu documents.

  if (item.href) {
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class=${classes}>
      ${linked ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<a class="sf-menu-element-wrap" href=${item.href} aria-current=${current ? 'page' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
                  target=${targetOf(item)} rel=${relOf(item)}
                  data-sf-menu-link=${own(item.id)}>${renderWrapContent(context, item, level)}</a>` : (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<a class="sf-menu-element-wrap" aria-disabled="true">${renderWrapContent(context, item, level)}</a>`}
      <button class="sf-icon-button" type="button" aria-expanded=${open ? 'true' : 'false'} aria-controls=${own(submenuId)}
              aria-label=${context.subsectionsName(item.label)} ?disabled=${item.disabled}
              data-sf-menu-toggle=${own(item.id)}><span class="sf-icon" aria-hidden="true">${glyph}</span></button>
    </div>`;
  } // «Ещё» holding the current page (keep-current false, or a current
  // section too wide to stay beside it) says so in its name as well as by
  // its mark: «Ещё, содержит текущую страницу» (C371).


  const named = holds && item.id === context.moreId && context.holdsCurrentName ? context.holdsCurrentName(item.label) : lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<button class=${classes} type="button" aria-expanded=${open ? 'true' : 'false'} aria-controls=${own(submenuId)}
                      aria-label=${own(named)}
                      ?disabled=${item.disabled} data-sf-menu-toggle=${own(item.id)}>${renderWrap(context, item, level)}${renderTrailing(glyph)}</button>`;
} // A rail root (first-level rail or overlay, C436): a link, or -- with
// children -- a button that opens its flyout (rail) or the overlay with the
// focus on its row (overlay). The same markup in both, so a touch that turns
// the overlay into the rail (R14) presses the same element.


function renderRailItem(context, item) {
  const branch = item.children.length > 0;
  const ctx = { ...context,
    railRow: true
  }; // The tablet stand-in (renderTabletStandIn) draws the same rows without
  // the hooks the element's code finds its own rows by.

  const own = value => context.standIn ? lit__WEBPACK_IMPORTED_MODULE_0__.nothing : value;

  if (!branch) {
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<li class="sf-menu-item" data-sf-menu-item=${own(item.id)} data-sf-menu-level="1">${renderRow(ctx, item, 1, false, false, '', Boolean(context.standIn))}</li>`;
  }

  const current = context.currentId === item.id;
  const holds = context.holding.has(item.id);
  const open = context.railFlyouts ? context.flyoutId === item.id : context.overlayOpen;
  const controls = context.railFlyouts ? `${context.id}--flyout-${context.domId(item.id)}` : `${context.id}--overlay`;
  const tip = context.nameTips ? context.side === 'end' ? 'inline-start' : 'inline-end' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  const classes = joinClasses('sf-menu-element', 'sf-menu-element--level-1', 'sf-menu-element--has-submenu', open ? 'open' : '', holds && !current ? 'sf-menu-element--holds-current' : '', item.disabled ? 'disabled' : '');
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<li class=${joinClasses('sf-menu-item', 'sf-menu-item--has-submenu', open ? 'open' : '')} data-sf-menu-item=${own(item.id)} data-sf-menu-level="1">
    <button class=${classes} type="button" aria-expanded=${open ? 'true' : 'false'} aria-controls=${own(controls)}
            aria-current=${current ? 'page' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing} ?disabled=${item.disabled}
            data-sf-menu-rail-root=${own(item.id)} data-sf-name-tip=${own(tip)}>${renderWrap(ctx, item, 1)}</button>
  </li>`;
} // A drill root (branches="drill", C436): a button that goes inside the root.


function renderDrillRoot(context, item) {
  const holds = context.holding.has(item.id);
  const classes = joinClasses('sf-menu-element', 'sf-menu-element--level-1', 'sf-menu-element--has-submenu', holds ? 'sf-menu-element--holds-current' : '', item.disabled ? 'disabled' : '');
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<li class="sf-menu-item sf-menu-item--has-submenu" data-sf-menu-item=${item.id} data-sf-menu-level="1">
    <button class=${classes} type="button" ?disabled=${item.disabled} data-sf-menu-drill=${item.id}>${renderWrap(context, item, 1)}${renderTrailing('chevron_right')}</button>
  </li>`;
} // Inside a drilled root: «Назад», the root's own page, then its children.


function renderDrilled(context, root) {
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
    <li class="sf-menu-item" data-sf-menu-back-row>
      <button class="sf-menu-element sf-menu-element--level-1" type="button" data-sf-menu-back>
        <span class="sf-menu-element-wrap"><i class="sf-icon sf-menu-element-icon" aria-hidden="true" data-sf-icon-mirror>arrow_back</i><span class="sf-menu-element-text">${context.backWords}</span></span>
      </button>
    </li>
    ${root.href ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<li class="sf-menu-item" data-sf-menu-item=${root.id} data-sf-menu-level="1">${renderRow(context, { ...root,
    children: []
  }, 1, false, false, '')}</li>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
    ${renderItems({ ...context,
    inDrill: true
  }, root.children, 1)}
  `;
} // A region's own row: a link, or the words of an item without an address, in
// the class row of its place (head, link or small link).


function renderRegionLink(context, item, part) {
  const current = context.currentId === item.id;
  const classes = joinClasses('sf-menu-element', `sf-menu-region-${part}`, item.disabled ? 'disabled' : '');

  if (item.href && !item.disabled) {
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<a class=${classes} href=${item.href} aria-current=${current ? 'page' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
                   data-sf-menu-link=${item.id}>${renderWrap(context, item)}</a>`;
  }

  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class=${classes} aria-disabled=${item.disabled ? 'true' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}>${renderWrap(context, item)}</span>`;
} // The region a row's branch opens without a template of its own: a column per
// child that has children of its own -- its row the column's head, its
// children the links, their children the small links under each -- and the
// children without any in a line under the columns.


function renderRegionColumns(context, item) {
  const columns = item.children.filter(child => child.children.length);
  const loose = item.children.filter(child => !child.children.length);
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
    ${columns.length ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-menu-region-columns">${(0,lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__.repeat)(columns, column => column.id, column => (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
      <div class="sf-menu-region-column">
        ${renderRegionLink(context, column, 'head')}
        <ul class="sf-menu-region-list">${(0,lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__.repeat)(column.children, child => child.id, child => (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
          <li>${renderRegionLink(context, child, 'link')}${child.children.length ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<ul class="sf-menu-region-list sf-menu-region-list--small">${(0,lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__.repeat)(child.children, small => small.id, small => (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<li>${renderRegionLink(context, small, 'small')}</li>`)}</ul>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}</li>`)}
        </ul>
      </div>`)}</div>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
    ${loose.length ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<ul class="sf-menu-region-list sf-menu-region-foot">
      ${(0,lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__.repeat)(loose, child => child.id, child => (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<li>${renderRegionLink(context, child, 'link')}</li>`)}
    </ul>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
  `;
} // A row's first-level branch with a region (a mega menu): a panel as wide as
// the header under it, holding the template the host wrote for it -- any
// markup -- or the item's children as columns.


function renderRegion(context, item, open, submenuId) {
  const content = context.regionContent(item.region);
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class=${joinClasses('sf-menu-region', content ? 'sf-menu-region--template' : '')} id=${submenuId}
                   role="group" aria-label=${item.label} data-sf-menu-region=${item.region} ?hidden=${!open}>
    ${content || renderRegionColumns(context, item)}
  </div>`;
}

function renderItem(context, item, level) {
  const branch = item.children.length > 0;
  if (branch && level === 1 && context.drill && !context.flyouts && !context.inDrill) return renderDrillRoot(context, item); // A first-level item of a row that went to «Ещё»: its placeholder.

  if (level === 1 && context.hidden.has(item.id)) {
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
      <li class=${joinClasses('sf-menu-item', branch ? 'sf-menu-item--has-submenu' : '')} hidden inert
          data-sf-menu-placeholder=${item.id} data-sf-menu-level="1">
        ${renderRow(context, item, level, branch, false, '', true)}
      </li>
    `;
  }

  const open = branch && context.open.has(item.id);
  const submenuId = `${context.id}--menu-${context.domId(item.id)}`;
  const region = branch && context.flyouts && level === 1 && item.region; // The «Ещё» branch draws the items that left the row as rows of its panel:
  // the second level, so their branches open to the side.

  const more = item.id === context.moreId;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
    <li class=${joinClasses('sf-menu-item', branch ? 'sf-menu-item--has-submenu' : '', open ? 'open' : '', region ? 'sf-menu-item--has-region' : '', more ? 'sf-menu-item--more' : '')}
        data-sf-menu-item=${item.id} data-sf-menu-level=${level} ?hidden=${more && !context.moreShown}>
      ${renderRow(context, item, level, more || branch, open, submenuId)}
      ${!branch && !more ? lit__WEBPACK_IMPORTED_MODULE_0__.nothing : region ? renderRegion(context, item, open, submenuId) : (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<ul class="sf-menu" id=${submenuId} ?hidden=${!open}>${renderItems(context, item.children, level + 1)}</ul>`}
    </li>
  `;
} // A group of a column: its heading -- words, or the button that opens and
// closes it when it is collapsible -- over a list of first-level rows that the
// heading names.


function renderGroup(context, item) {
  const open = context.open.has(item.id);
  const listId = `${context.id}--menu-${context.domId(item.id)}`;
  const headingId = `${listId}-heading`;
  const heading = item.collapsible ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<button class="sf-menu-group-heading" type="button" id=${headingId}
                   aria-expanded=${open ? 'true' : 'false'} aria-controls=${listId}
                   ?disabled=${item.disabled} data-sf-menu-toggle=${item.id}>
        <span class="sf-menu-group-label">${item.label}</span>${renderStatus(context, item)}${renderBadge(item)}
        <span class="sf-icon" aria-hidden="true">${open ? 'keyboard_arrow_up' : 'keyboard_arrow_down'}</span>
      </button>` : (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class="sf-menu-group-heading" id=${headingId}>
        <span class="sf-menu-group-label">${item.label}</span>${renderStatus(context, item)}${renderBadge(item)}
      </span>`;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
    <li class=${joinClasses('sf-menu-item', 'sf-menu-item--group', open ? 'open' : '')}
        data-sf-menu-item=${item.id} data-sf-menu-group>
      ${heading}
      <ul class="sf-menu" id=${listId} aria-labelledby=${headingId} ?hidden=${!open}>${renderItems(context, item.children, 1)}</ul>
    </li>
  `;
}

function renderItems(context, items, level) {
  return (0,lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__.repeat)(items, item => item.id, item => item.group ? renderGroup(context, item) : renderItem(context, item, level));
} // The button a row that does not fit becomes: a class menu row (a size 1
// control, as every row), the menu glyph and its words, the disclosure glyph
// at its end.
// A selector (collapse narrow) shows the current item instead -- its icon and
// words -- and is named by the menu and that item: «Разделы: Адрес».
// The phone's stand-in (C436 section 10): the same button in a menu that
// becomes a drawer below md, printed last in the nav, out of the tab order
// and of the accessibility tree, drawn only by the printed markup's phone
// rule, so the printed page shows the button there before the script runs.
// The live element never uses it.


function renderPhoneStandIn(context) {
  if (!context.adapts.includes('phone')) return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<button class="sf-menu-element sf-menu-element--level-1 sf-menu-element--has-submenu sf-smart-menu-toggle" type="button" tabindex="-1" aria-hidden="true" data-sf-menu-phone-toggle>
    <span class="sf-menu-element-wrap"><i class="sf-icon sf-menu-element-icon" aria-hidden="true">menu</i><span class="sf-menu-element-text">${context.toggleLabel}</span></span>
    ${renderTrailing('keyboard_arrow_down')}
  </button>`;
} // The tablet's stand-in (C436 section 10, GB22 return R1): a column that
// becomes the overlay rail at the tablet step prints that rail -- its rows
// and its pin button, drawn by the rail's own renderers from the view
// resolved for that step -- after its pin, without the hooks the element's
// code finds its rows by. It is drawn only when the first-paint snapshot
// asks for printed stand-ins (SF_BOOT_CONFIG.printStandIns), so a live page
// never carries it; in the static markup it is display none but under the
// tablet rule, which shows it in the column's place and hides the column:
// there it is the menu a person reads and tabs through before the script,
// and it is the rail the element draws at that step.


function renderTabletStandIn(context) {
  const tablet = context.tablet;
  if (!tablet) return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  const ctx = { ...context,
    standIn: true,
    rail: true,
    flyouts: false,
    railFlyouts: false,
    overlayOpen: false,
    flyoutId: '',
    nameTips: false,
    letters: tablet.letters,
    rowIcons: tablet.rowIcons,
    pin: tablet.pin,
    side: tablet.side
  };
  const classes = joinClasses('sf-menu', 'sf-menu--rail', 'sf-menu--compact', tablet.bordered ? 'sf-menu--bordered' : '');
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<ul class=${classes} data-sf-menu-tablet>
    ${(0,lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__.repeat)(tablet.items, item => item.id, item => renderRailItem(ctx, item))}
  </ul>${renderPin(ctx)}`;
}

function renderPanelToggle(context) {
  const open = context.panelOpen;
  const selected = context.selector ? context.selectedItem : null;
  const icon = selected ? selected.icon : 'menu';
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<button class=${joinClasses('sf-menu-element', 'sf-menu-element--level-1', 'sf-menu-element--has-submenu', 'sf-smart-menu-toggle', open ? 'open' : '')}
                      type="button" aria-expanded=${open ? 'true' : 'false'} aria-controls=${`${context.id}--list`}
                      aria-label=${selected ? `${context.label || context.toggleLabel}: ${selected.label}` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
                      data-sf-menu-panel-toggle>
    <span class="sf-menu-element-wrap">${icon ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<i class="sf-icon sf-menu-element-icon" aria-hidden="true">${icon}</i>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}<span class="sf-menu-element-text">${selected ? selected.label : context.toggleLabel}</span></span>
    ${renderTrailing(open ? 'keyboard_arrow_up' : 'keyboard_arrow_down')}
  </button>`;
} // A column's search (C30 amended, R071 a): a field over the rows -- the
// Framework's sf-input, filled and rounded, its magnifier over the rows'
// icons (C06) -- and a polite live region that says how many matched. The
// field stands still; the rows under it scroll.


function renderSearch(context) {
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-smart-menu-search">
    <sf-input class="sf-smart-menu-search-field" input-type="search" appearance="filled" radius="rounded" icon-start="search"
              placeholder=${context.searchPlaceholder} aria-label=${context.searchPlaceholder}
              autocomplete="off" data-sf-menu-search></sf-input>
    <span class="sf-menu-element-status" role="status" aria-live="polite" aria-atomic="true">${context.searchStatus}</span>
  </div>`;
} // The class markup inside a named <nav>: ul.sf-menu > li.sf-menu-item > the
// row and the nested ul.sf-menu. The whole of it carries data-sf-menu-owned,
// so the class runtime, loaded beside it for the sheet, leaves it to the
// element.
// The class preset an appearance draws. default is the C30 site menu (owner
// decisions C23, C30): a column or a row of rows with no frame, the current
// page filled in a column and the 2 px line in a header row -- the navigation
// preset. The class menu's framed rows stay a class preset for class markup;
// no kind of sf-menu C30 names draws them, and they marked no current page.


const presentation = appearance => appearance === 'default' ? 'navigation' : appearance; // The rows of a column: the items, or inside a drilled root its rows.


function renderColumnRows(context, items) {
  if (context.drill && context.drillItem) return renderDrilled(context, context.drillItem);
  return renderItems(context, items, 1);
} // The class of the column a view draws (C30 navigation look, the bordered
// frame), without the row's classes.


function columnClasses(context, extra = '') {
  return joinClasses('sf-menu', `sf-menu--${presentation(context.appearance)}`, context.bordered ? 'sf-menu--bordered' : '', extra);
} // The overlay (first-level="overlay", C436): the expanded first level drawn
// over the content in the top layer. Its rows are drawn while it is open.


function renderOverlay(context) {
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-smart-menu-layer sf-smart-menu-overlay" id=${`${context.id}--overlay`} data-sf-menu-overlay
                   data-side=${context.side} ?hidden=${!context.overlayOpen}>
    ${context.overlayOpen ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<ul class=${columnClasses(context)}>${renderColumnRows(context, context.columnItems)}</ul>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
  </div>`;
} // A rail root's flyout (R7): a group named by its root, the root's own page
// first, its children under it (deeper levels in place).


function renderFlyouts(context) {
  return (0,lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__.repeat)(context.items.filter(item => item.children.length), item => item.id, item => {
    const open = context.flyoutId === item.id;
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<ul class=${columnClasses(context, 'sf-smart-menu-layer sf-smart-menu-flyout')} id=${`${context.id}--flyout-${context.domId(item.id)}`}
                    role="group" aria-label=${item.label} data-sf-menu-flyout=${item.id} data-side=${context.side} ?hidden=${!open}>
      ${open ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`${item.href ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<li class="sf-menu-item" data-sf-menu-item=${`${item.id}`} data-sf-menu-level="1">${renderRow(context, { ...item,
      children: []
    }, 1, false, false, '')}</li>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}${renderItems(context, item.children, 1)}` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
    </ul>`;
  });
} // The drawer (R11, R13): a modal layer from the menu's side edge; the first
// level expanded, branches drill or in place. Its rows are drawn while open.


function renderDrawer(context) {
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-smart-menu-drawer" data-sf-menu-drawer data-side=${context.side} ?hidden=${!context.panelOpen}>
    <div class="sf-smart-menu-drawer-scrim" data-sf-menu-scrim></div>
    <div class="sf-smart-menu-drawer-panel" id=${`${context.id}--list`} role="dialog" aria-modal="true" aria-label=${context.label || context.toggleLabel} tabindex="-1" ?hidden=${!context.panelOpen}>
      ${context.panelOpen ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<ul class=${columnClasses(context)}>${renderColumnRows(context, context.columnItems)}</ul>${renderBlankState(context)}` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
    </div>
  </div>`;
} // The pin button (C436 section 6): the same as Cmd/Ctrl+B, aria-pressed while
// the menu stands in its other form. A row of the menu's own look.


function renderPin(context) {
  const pin = context.pin;
  if (!pin) return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  const glyph = pin.expanded ? 'left_panel_close' : 'left_panel_open';
  const standIn = Boolean(context.standIn);
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<ul class=${joinClasses('sf-menu', context.rail ? 'sf-menu--rail' : `sf-menu--${presentation(context.appearance)}`, 'sf-smart-menu-pin')}
                  data-sf-menu-tablet=${standIn ? '' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}>
    <li class="sf-menu-item">
      <button class="sf-menu-element sf-menu-element--level-1" type="button" aria-pressed=${pin.pressed ? 'true' : 'false'} ?data-sf-menu-pin=${!standIn}
              data-sf-name-tip=${context.rail && !standIn ? context.side === 'end' ? 'inline-start' : 'inline-end' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}>
        <span class="sf-menu-element-wrap"><i class="sf-icon sf-menu-element-icon" aria-hidden="true" data-sf-icon-mirror>${glyph}</i><span class="sf-menu-element-text">${pin.label}</span></span>
      </button>
    </li>
  </ul>`;
} // A menu with no items yet (1.18.0): its first read on its way -- one line,
// the spinner and «Загружаю меню» (sf-empty-state processing, inline) -- or
// the failure of that read: the error line with «Повторить», no access, or
// the host's sentence (sf-empty-state inline, as sf-search draws it, C120
// (3), (5)). The inline form is the one a menu holds: one line, no heading.


function renderBlankState(context) {
  const state = context.blankState;
  if (!state) return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-smart-menu-state" aria-busy=${state.loading ? 'true' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}>${state.loading ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<sf-empty-state kind="processing" layout="inline" size="1/2" text=${state.line}></sf-empty-state>` : (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<sf-empty-state kind=${state.kind} layout="inline" size="1/2" text=${state.line || lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
          .actions=${state.actions}
          @sf-empty-state-action=${event => context.component.onStateAction(event)}></sf-empty-state>`}</div>`;
}

function renderMenuTemplate(context) {
  if (context.drawer) {
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
      <nav class=${joinClasses('sf-smart-menu', 'sf-smart-menu--collapsed', 'sf-smart-menu--drawer', context.rootClass)}
           style=${context.rootStyle || lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
           aria-label=${context.label || lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
           data-orientation="vertical"
           data-sf-menu-owned>
        ${renderPanelToggle(context)}
        ${renderDrawer(context)}
      </nav>
    `;
  }

  if (context.rail) {
    const railClasses = joinClasses('sf-menu', 'sf-menu--rail', 'sf-menu--compact', context.bordered ? 'sf-menu--bordered' : '');
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
      <nav class=${joinClasses('sf-smart-menu', 'sf-smart-menu--rail', context.rootClass)}
           style=${context.rootStyle || lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
           aria-label=${context.label || lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
           data-orientation="vertical"
           data-sf-menu-adapts=${context.adapts.join(' ') || lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
           data-sf-menu-owned>
        <ul class=${railClasses} id=${`${context.id}--list`} data-sf-menu-rail>
          ${(0,lit_directives_repeat_js__WEBPACK_IMPORTED_MODULE_1__.repeat)(context.items, item => item.id, item => renderRailItem(context, item))}
        </ul>
        ${renderBlankState(context)}
        ${context.overlay ? renderOverlay(context) : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
        ${context.railFlyouts ? renderFlyouts(context) : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
        ${renderPin(context)}
        ${renderPhoneStandIn(context)}
      </nav>
    `;
  }

  const listClasses = joinClasses('sf-menu', context.flyouts ? 'sf-menu--horizontal' : '', `sf-menu--${presentation(context.appearance)}`, // The row's current section: a line on the header's edge (default) or,
  // with indicator fill, the C23 plate (C30).
  context.flyouts && context.indicator === 'fill' ? 'sf-menu--indicator-fill' : '', // A column with a border of its own: the path's line lies on it (R072 e).
  !context.flyouts && context.bordered ? 'sf-menu--bordered' : '');
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
    <nav class=${joinClasses('sf-smart-menu', context.collapsed ? 'sf-smart-menu--collapsed' : '', context.search ? 'sf-smart-menu--search' : '', context.rootClass)}
         style=${context.rootStyle || lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
         aria-label=${context.label || lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
         data-orientation=${context.flyouts ? 'horizontal' : 'vertical'}
         data-overflow=${context.moreItem ? 'more' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
         data-sf-menu-adapts=${context.adapts.join(' ') || lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
         data-sf-menu-owned>
      ${context.collapsed ? renderPanelToggle(context) : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
      ${context.search ? renderSearch(context) : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
      <ul class=${listClasses} id=${`${context.id}--list`} ?hidden=${context.collapsed && !context.panelOpen || context.searchEmpty}>
        ${context.drill && !context.flyouts ? renderColumnRows(context, context.items) : renderItems(context, context.items, 1)}${context.moreItem ? renderItem(context, context.moreItem, 1) : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
      </ul>
      ${context.search && context.searchEmpty ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<p class="sf-smart-menu-search-empty">${context.searchEmptyWords}</p>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
      ${context.collapsed && !context.panelOpen ? lit__WEBPACK_IMPORTED_MODULE_0__.nothing : renderBlankState(context)}
      ${context.flyouts ? lit__WEBPACK_IMPORTED_MODULE_0__.nothing : renderPin(context)}
      ${context.flyouts || context.collapsed ? lit__WEBPACK_IMPORTED_MODULE_0__.nothing : renderTabletStandIn(context)}
      ${context.collapsed ? lit__WEBPACK_IMPORTED_MODULE_0__.nothing : renderPhoneStandIn(context)}
    </nav>
  `;
}
__webpack_async_result__();
} catch(e) { __webpack_async_result__(e); } });

/***/ },

/***/ "831ef45545b2"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "d3818183b14c"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("deprecations", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("deprecations", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "5b7d7695b41b"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("element-manifest", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("element-manifest", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "e92fd2d1a38c"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("instance-path", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("instance-path", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "18003344cff0"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("layer-stack", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("layer-stack", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "efa66f8927d1"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("lit/directives/repeat.js", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("lit/directives/repeat.js", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "2a080a730149"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("lit", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("lit", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "bf0cea966575"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("open-surface-mark", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("open-surface-mark", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "116963e5e31b"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("position", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("position", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "deb1a4d61565"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("smart-base", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("smart-base", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "5a83de239957"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   connectDeclared: () => (/* binding */ connectDeclared),
/* harmony export */   followData: () => (/* binding */ followData),
/* harmony export */   followFor: () => (/* binding */ followFor),
/* harmony export */   nestByParent: () => (/* binding */ nestByParent)
/* harmony export */ });
// The component side of page-fed lists (migration plan step D3, design
// control/standards/backend-data/migration/d3/DESIGN.md): how sf-list,
// sf-list-feed, sf-pagination, sf-tree, sf-menu and sf-gallery draw an sf.data
// source named by data-sf-source. Imported by those components' bundles; it
// imports nothing, so a page without data-sf-source loads no data chunk:
// connectDeclared() asks for the chunk (through the element's connectData,
// SF.Data) only when the attribute is there.
//
//   onConnected():               connectDeclared(this)
//   onDataConnected(binding, c): followData(this, binding, c, adapter)
//
// An adapter is the component's mapping (its data.mjs, pure): it draws
// through the component's own properties path (setItems, items, setSlot, its
// attributes), so a page that gives properties keeps working unchanged. The
// rules every component shares:
//   - status ready: the adapter draws the records (mapped by items.mjs);
//   - status stale: the last items stay, nothing new is shown;
//   - refused or unavailable with nothing shown: the adapter's failure state
//     (empty(ctx, failure), failure = {kind, text} from ctx.failure()): an
//     error with «Повторить» when the source is unavailable, no access when it
//     is forbidden, the host's sentence for any other refusal; a ready answer
//     with no records is the component's empty state, never a failure;
//   - a request the component makes (Show more, an earlier page, a page
//     change, a branch opened) drives the binding, unless a listener on the
//     page cancelled the event; a continuation that is not applied tells the
//     component it failed (its moreFailed / earlierFailed / error row).
//
// A component that draws no records of its own (sf-pagination) can follow
// the binding of another element instead: data-sf-for="<id>" (design D3,
// "After the build"): followFor() waits for that element's followData and
// follows the same binding -- its state in, its requests out. An element
// with its own data-sf-source keeps its own binding and ignores data-sf-for.
// While a pager follows it, the followed element is paged
// (element.__sfDataPager is the pager): its own continuation does not run
// (ctx.more() does nothing and reports no failure, the adapter draws no more
// of its own), and its first read is the pager's page (the pager adapter's
// lead(): its page-size, its current page by number over an offset source).

/** Connects the element to its data-sf-source once; null when it names none. */
function connectDeclared(element) {
  if (!element?.hasAttribute?.('data-sf-source') || typeof element.connectData !== 'function') return null;
  if (element.__sfDataEntry) return null;
  if (element.__sfDataPending) return element.__sfDataPending;
  const pending = Promise.resolve()
    .then(() => element.connectData())
    .catch(() => ({outcome: 'refused', reason: 'data-unavailable'}))
    .finally(() => {
      if (element.__sfDataPending === pending) element.__sfDataPending = null;
    });
  element.__sfDataPending = pending;
  return pending;
}

const applied = (result) => Boolean(result?.answer && result.answer.answer === 'applied');

/**
 * Follows `binding` for `element` with `adapter`; answers the controller
 * {view, more, older, read, readAt, readAll, stop}. `items` is the helper set the hook
 * receives (SF.Data.items).
 */
function followData(element, binding, {signal = null, items = null} = {}, adapter = {}) {
  const kit = items ?? globalThis.SF?.Data?.items ?? null;
  if (!kit || typeof kit.itemOf !== 'function') throw new Error('data-unsupported');
  let shown = false;
  let stopped = false;
  // What a failed read with nothing shown is (SPEC §3.4): an unavailable
  // source offers to try again, a forbidden one says there is no access, any
  // other refusal is the host's sentence (its message) alone.
  const failure = () => {
    const reason = binding.reason ?? null;
    const text = binding.message ?? null;
    if (binding.status === 'refused') return {kind: reason === 'forbidden' ? 'no-access' : 'refused', reason, text};
    return {kind: 'error', reason: reason ?? 'transport-failed', text};
  };
  const roles = () => kit.rolesOf(binding.schema, binding.view, element.getAttribute?.('data-sf-fields') ?? null);
  const view = () => {
    const map = roles();
    return {
      items: binding.records.map((record) => kit.itemOf(record, map, binding.schema)).filter(Boolean),
      page: kit.pageOf(binding.page),
      older: binding.olderPage ? kit.pageOf(binding.olderPage) : null,
      roles: map,
      status: binding.status,
    };
  };
  const ctx = {element, binding, kit, signal, view, roles, failure, shown: () => shown, paged: () => Boolean(element.__sfDataPager)};
  const draw = () => {
    if (stopped) return;
    if (binding.status === 'ready') {
      shown = true;
      adapter.draw?.(ctx, view());
    } else if (binding.status === 'stale') {
      adapter.stale?.(ctx, view());
    } else if ((binding.status === 'refused' || binding.status === 'unavailable') && !shown) {
      adapter.empty?.(ctx, failure());
    }
  };
  const off = binding.onChange((_binding, reason) => {
    if (reason === 'read') draw();
  });
  // A continuation: its failure is the component's to show.
  const continued = (promise, kind) => Promise.resolve(promise).then((result) => {
    if (stopped) return result;
    if (result && !applied(result) && !result.late) adapter.failed?.(ctx, kind, result);
    if (result === null) adapter.failed?.(ctx, kind, null);
    return result;
  }, (error) => {
    if (!stopped) adapter.failed?.(ctx, kind, null);
    throw error;
  });
  // A paged element's own continuation does not run: the pager reads its
  // pages; nothing failed, so nothing is reported.
  ctx.more = () => (ctx.paged() ? Promise.resolve(null) : continued(binding.more(), 'more'));
  ctx.older = () => continued(binding.older(), 'older');
  ctx.read = (query) => continued(binding.read(query), 'read');
  ctx.readAt = (query) => continued(binding.readAt(query), 'read');
  // «Повторить» of the failure state: the same query once more.
  ctx.retry = () => {
    const pager = element.__sfDataPager;
    if (!pager) return continued(binding.retry(), 'read');
    if (!shown) pager.loading = true;
    return ctx.readAt(binding.query);
  };
  // Draws what is shown again (a pager came or went: the continuation the
  // adapter draws changes); only a ready binding has anything to draw.
  ctx.redraw = () => {
    if (!stopped && binding.status === 'ready') draw();
  };
  // A whole small list (a menu, a tree level): the first page at the
  // source's largest size, then Show more until has_more is false.
  ctx.readAll = async (query = {}) => {
    await binding.describe();
    const size = binding.describeEntry?.max_page_size ?? 50;
    const first = {...query, page: {...(query.page ?? {}), size}};
    let result = await ctx.read(first);
    for (let step = 0; step < 50 && applied(result) && binding.page?.has_more && !stopped; step += 1) {
      result = await ctx.more();
    }
    return result;
  };
  const stop = () => {
    stopped = true;
    off();
    adapter.stop?.(ctx);
    if (element.__sfDataFollow === controller) element.__sfDataFollow = null;
  };
  const controller = {view, more: ctx.more, older: ctx.older, read: ctx.read, readAt: ctx.readAt, readAll: ctx.readAll, retry: ctx.retry, redraw: ctx.redraw, stop, ctx};
  element.__sfDataFollow?.stop?.();
  element.__sfDataFollow = controller;
  // Elements following this one by data-sf-for take the new binding.
  for (const follower of [...(element.__sfDataFollowers ?? [])]) {
    try { follower(controller); } catch { /* a follower's failure is its own */ }
  }
  if (signal && typeof signal.addEventListener === 'function') {
    if (signal.aborted) stop();
    else signal.addEventListener('abort', stop, {once: true});
  }
  // The component's own requests: acted on once the event has reached the
  // page's listeners and none cancelled it.
  for (const [verb, handler] of Object.entries(adapter.events ?? {})) {
    const name = typeof element.sfEventName === 'function' ? element.sfEventName(verb) : `${element.localName}-${verb}`;
    element.addEventListener?.(name, (event) => {
      globalThis.queueMicrotask(() => {
        if (stopped || event.defaultPrevented) return;
        handler(ctx, event.detail ?? {}, event);
      });
    }, signal ? {signal} : undefined);
  }
  adapter.start?.(ctx);
  // The first read of a paged element is the pager's page.
  const firstRead = () => {
    if (stopped) return null;
    if (!ctx.paged()) return adapter.first ? adapter.first(ctx) : ctx.read();
    return Promise.resolve(leadOf(element.__sfDataPager, binding)).then((lead) => {
      if (stopped) return null;
      if (lead) return lead.at ? ctx.readAt(lead.query) : ctx.read(lead.query);
      return adapter.first ? adapter.first(ctx) : ctx.read();
    });
  };
  const waiting = binding.status === 'ready' ? null : pagerComing(element);
  if (binding.status === 'ready') draw();
  else if (waiting) waiting.then(firstRead).catch(() => {});
  else Promise.resolve(firstRead()).catch(() => {});
  return controller;
}

// A pager on the page that names this element (data-sf-for) and does not
// follow it yet -- its element not defined or not connected: the first read
// waits for it (at most PAGER_WAIT ms), so the list reads the pager's page
// once instead of its own first page and then the pager's. Null when none.
const PAGER_WAIT = 1500;
function pagerComing(element) {
  const id = element?.id || element?.getAttribute?.('id');
  const root = element?.getRootNode?.() ?? element?.ownerDocument ?? null;
  if (!id || element.__sfDataPager || typeof root?.querySelectorAll !== 'function') return null;
  const pager = [...root.querySelectorAll('[data-sf-for]')].find((one) => one.getAttribute('data-sf-for') === id
    && one !== element && !one.hasAttribute('data-sf-source') && !one.__sfDataFor);
  if (!pager) return null;
  const defined = globalThis.customElements?.whenDefined?.(pager.localName);
  if (!defined) return null;
  const later = (ms) => new Promise((done) => setTimeout(done, ms));
  return Promise.race([defined.then(() => later(0)), later(PAGER_WAIT)]);
}

// The first query of an element a pager follows: the pager adapter's lead(),
// null when it has none.
function leadOf(pager, binding) {
  const lead = pager?.__sfDataFor?.adapter?.lead;
  return typeof lead === 'function' ? lead(pager, binding) : null;
}

/**
 * Follows the binding of the element named by data-sf-for (an id in the same
 * document or shadow root) with `adapter`, as soon as that element follows
 * one, and again whenever it takes another. Null when the element names no
 * target, or carries its own data-sf-source.
 */
function followFor(element, adapter = {}) {
  const id = element?.getAttribute?.('data-sf-for');
  if (!id || element.hasAttribute?.('data-sf-source')) return null;
  if (element.__sfDataFor) return element.__sfDataFor;
  const signal = element.sfScope ?? null;
  const take = (target) => {
    const ctx = target?.ctx;
    if (!ctx?.binding || (signal && signal.aborted)) return;
    followData(element, ctx.binding, {signal, items: ctx.kit}, adapter);
  };
  const entry = {target: null, stop: null, adapter};
  const attach = () => {
    const root = element.getRootNode?.() ?? element.ownerDocument ?? null;
    const target = root?.getElementById?.(id) ?? element.ownerDocument?.getElementById?.(id) ?? null;
    if (!target || target === element) return false;
    entry.target = target;
    const followers = target.__sfDataFollowers ?? (target.__sfDataFollowers = new Set());
    followers.add(take);
    // The target is paged while the pager follows it: its own continuation
    // stops, and what it shows is drawn again without it.
    target.__sfDataPager = element;
    entry.stop = () => {
      followers.delete(take);
      if (target.__sfDataPager === element) {
        target.__sfDataPager = null;
        target.__sfDataFollow?.redraw?.();
      }
    };
    target.__sfDataFollow?.redraw?.();
    if (target.__sfDataFollow) take(target.__sfDataFollow);
    return true;
  };
  element.__sfDataFor = entry;
  const end = () => {
    entry.stop?.();
    element.__sfDataFollow?.stop?.();
    if (element.__sfDataFor === entry) element.__sfDataFor = null;
  };
  if (signal && typeof signal.addEventListener === 'function') signal.addEventListener('abort', end, {once: true});
  if (!attach()) {
    // The target may stand later in the page: tried again once it is parsed.
    const doc = element.ownerDocument;
    if (doc?.readyState === 'loading') doc.addEventListener('DOMContentLoaded', () => { if (element.__sfDataFor === entry) attach(); }, {once: true});
    else globalThis.queueMicrotask?.(() => { if (element.__sfDataFor === entry && !entry.target) attach(); });
  }
  return entry;
}

/** Items nested by parent: a record whose parent is not in the list is a root. */
function nestByParent(items, of = (item) => ({...item})) {
  const byId = new Map(items.map((item) => [item.id, {item, out: of(item), children: []}]));
  const roots = [];
  for (const node of byId.values()) {
    const parent = node.item.parent;
    const holder = parent != null && parent !== node.item.id ? byId.get(parent) : null;
    if (holder) holder.children.push(node);
    else roots.push(node);
  }
  const build = (node, seen) => {
    if (seen.has(node.item.id)) return node.out;
    seen.add(node.item.id);
    if (node.children.length) node.out.children = node.children.map((child) => build(child, seen));
    return node.out;
  };
  const seen = new Set();
  return roots.map((node) => build(node, seen));
}


/***/ },

/***/ "21b4758553cc"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   menuData: () => (/* binding */ menuData),
/* harmony export */   menuItemOf: () => (/* binding */ menuItemOf),
/* harmony export */   nestByParent: () => (/* reexport safe */ _core_js_data_follow_mjs__WEBPACK_IMPORTED_MODULE_0__.nestByParent)
/* harmony export */ });
/* harmony import */ var _core_js_data_follow_mjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("5a83de239957");
// sf-menu over an sf.data source (migration plan step D3; core/js/data/
// follow.mjs): a menu is small, so it is read whole (every page); a record's
// `parent` nests it under that item. The link role is the item's href (the
// source keeps its own field, url or another: DESIGN.md "href versus url").
// While the menu is on its way it shows its loading line; a first read that
// fails with nothing shown is the menu's failure line (load-failed:
// «Повторить» when the source is unavailable, no access when forbidden, the
// host's sentence for any other refusal), never an empty menu; retry reads
// the whole menu again. Pure: Node tests run it.



/** A menu item from items.mjs's item (no children yet). */
function menuItemOf(item) {
  const entry = {id: item.id, label: item.label ?? ''};
  if (item.href) entry.href = item.href;
  if (item.icon) entry.icon = item.icon;
  if (item.badge !== undefined && item.badge !== '') entry.badge = item.badge;
  return entry;
}



// The failure state of a first read; an element without load-failed (an
// older one) only ends its loading.
function failedFirst(element, failure) {
  if (typeof element.loadFailed === 'function') element.loadFailed(failure);
  else if (element.loading) element.loading = false;
}

const menuData = Object.freeze({
  start({element}) {
    // The menu is on its way: the loading line, not an empty menu.
    if (!(element.items?.length)) element.loading = true;
  },
  first(ctx) {
    return ctx.readAll({});
  },
  // Nothing shown and the read failed: the failure line.
  empty({element}, failure) {
    failedFirst(element, failure);
  },
  draw(ctx, view) {
    // Only a whole menu is drawn: the pages in between are not shown.
    if (ctx.binding.page?.has_more) return;
    ctx.drawn = true;
    ctx.element.items = (0,_core_js_data_follow_mjs__WEBPACK_IMPORTED_MODULE_0__.nestByParent)(view.items, menuItemOf);
  },
  // A page of the menu that did not come: what came is drawn; nothing came
  // and nothing is shown: the failure line.
  failed(ctx, kind) {
    if (ctx.drawn) return;
    const {items} = ctx.view();
    if (kind === 'more' && items.length) {
      ctx.drawn = true;
      ctx.element.items = (0,_core_js_data_follow_mjs__WEBPACK_IMPORTED_MODULE_0__.nestByParent)(items, menuItemOf);
    } else if (!(ctx.element.items?.length)) {
      failedFirst(ctx.element, ctx.failure());
    }
  },
  events: {
    // «Повторить» of the failure line: the whole menu is read again.
    retry(ctx) {
      menuData.first(ctx).catch(() => failedFirst(ctx.element, ctx.failure()));
    },
  },
});


/***/ },

/***/ "7332c9a6d69c"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   HOVER_CLOSE_DELAY: () => (/* binding */ HOVER_CLOSE_DELAY),
/* harmony export */   HOVER_OPEN_DELAY: () => (/* binding */ HOVER_OPEN_DELAY),
/* harmony export */   HOVER_REGION_OPEN_DELAY: () => (/* binding */ HOVER_REGION_OPEN_DELAY),
/* harmony export */   ITEM_FIELD_ALIASES: () => (/* binding */ ITEM_FIELD_ALIASES),
/* harmony export */   LEVEL_LIMIT: () => (/* binding */ LEVEL_LIMIT),
/* harmony export */   MENU_APPEARANCES: () => (/* binding */ MENU_APPEARANCES),
/* harmony export */   MENU_COLLAPSE: () => (/* binding */ MENU_COLLAPSE),
/* harmony export */   MENU_INDICATORS: () => (/* binding */ MENU_INDICATORS),
/* harmony export */   MENU_OPEN_ON: () => (/* binding */ MENU_OPEN_ON),
/* harmony export */   MENU_ORIENTATIONS: () => (/* binding */ MENU_ORIENTATIONS),
/* harmony export */   MENU_OVERFLOW: () => (/* binding */ MENU_OVERFLOW),
/* harmony export */   MENU_STATUSES: () => (/* binding */ MENU_STATUSES),
/* harmony export */   MORE_ID: () => (/* binding */ MORE_ID),
/* harmony export */   ROW_APPEARANCES: () => (/* binding */ ROW_APPEARANCES),
/* harmony export */   badgeCount: () => (/* binding */ badgeCount),
/* harmony export */   currentItemId: () => (/* binding */ currentItemId),
/* harmony export */   filterItems: () => (/* binding */ filterItems),
/* harmony export */   findItem: () => (/* binding */ findItem),
/* harmony export */   fitRow: () => (/* binding */ fitRow),
/* harmony export */   foldWords: () => (/* binding */ foldWords),
/* harmony export */   itemsFromList: () => (/* binding */ itemsFromList),
/* harmony export */   matchesIn: () => (/* binding */ matchesIn),
/* harmony export */   normaliseItem: () => (/* binding */ normaliseItem),
/* harmony export */   normaliseItems: () => (/* binding */ normaliseItems),
/* harmony export */   normalisePath: () => (/* binding */ normalisePath),
/* harmony export */   onItemAlias: () => (/* binding */ onItemAlias),
/* harmony export */   openBranches: () => (/* binding */ openBranches),
/* harmony export */   pathTo: () => (/* binding */ pathTo),
/* harmony export */   walkItems: () => (/* binding */ walkItems),
/* harmony export */   withoutGroups: () => (/* binding */ withoutGroups)
/* harmony export */ });
/* harmony import */ var _core_js_overflow_row_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("2db3a835ac11");
// The parts of sf-menu that are about data, not the page: the shape an item
// takes, from the items a host gives or from the links written in the markup,
// which item is the current page, and which branches lead to it. Kept apart
// from the element so the contract tests can run them in Node, as
// sf-accordion's sections.mjs is.


// The class menu's orientations: a column for a side panel, a row for a page
// header (sf-menu--horizontal, the first level only).
const MENU_ORIENTATIONS = Object.freeze(['vertical', 'horizontal']);
// The class menu's presentations by name: default, the documentation tree
// (sf-menu--documentation-tree), the rail (sf-menu--rail; appearance compact
// and the class sf-menu--compact are its dated aliases until 2027-01-01) and the
// header navigation (sf-menu--navigation). The tree and the rail are columns:
// with them the menu is vertical. The navigation is a row or a column, as
// orientation says, like the default. framed is the former default's framed
// rows (sf-menu--framed), a dated name until 2027-01-01 (owner decision C238:
// the default is the navigation look; the Loader notes the class in
// SF.deprecations, journal class-c238-menu-default-navigation).
const MENU_APPEARANCES = Object.freeze(['default', 'documentation-tree', 'rail', 'navigation', 'framed']);
// The presentations that can stand in a row.
const ROW_APPEARANCES = Object.freeze(['default', 'navigation', 'framed']);
// When a row of links that does not fit becomes a button that opens them as a
// column: when it does not fit, always, or never.
// narrow: a column (or a row) that is shown as that button while the page is
// narrower than the md breakpoint -- a phone -- whose words are then the
// current item's, a compact selector of the sections.
const MENU_COLLAPSE = Object.freeze(['auto', 'always', 'narrow', 'none']);
// What a row of links does when its items do not fit (C30, the values of
// sf-tabs' overflow where they mean the same): more, the items that do not fit
// leave the row for a trailing «Ещё» branch -- priority+ -- and the section
// holding the current page stays; collapse, the whole row becomes the button
// (collapse auto); none, the row stays as it is.
const MENU_OVERFLOW = Object.freeze(['more', 'collapse', 'none']);
// How a row's branch opens: a press (the default, WAI-ARIA and USWDS), or a
// pointer resting on it -- the hover delays of NN/g, 300 ms to open and
// 500 ms outside before it closes -- with the press still working.
const MENU_OPEN_ON = Object.freeze(['click', 'hover']);
const MENU_INDICATORS = Object.freeze(['line', 'fill']);
const HOVER_OPEN_DELAY = 300;
// A region (a mega menu) is a bigger change of the page: it waits longer.
const HOVER_REGION_OPEN_DELAY = 500;
const HOVER_CLOSE_DELAY = 500;
// The id of the trailing «Ещё» branch of a row with overflow more. An item id
// never starts with @ in a host's data by this rule: one that does is
// renamed by its place.
const MORE_ID = '@more';
// The tones of an item's status dot: the class dot's tones (src/component/dot).
const MENU_STATUSES = Object.freeze(['success', 'warning', 'error', 'info', 'neutral']);
// The class menu draws four levels; a deeper one is drawn as the fourth.
const LEVEL_LIMIT = 4;

const text = (value) => (value === null || value === undefined ? '' : String(value));

// One item, as the element draws it, with its children. `label` is text, never
// markup; `badge` is a count (drawn by the class counter: capped at 99+,
// hidden at 0, its phrase ends the link's name) or a short label, and `count`
// the same count by its own name. `status` is a dot of one of the tones.
//
// A first-level item with `group: true` is a group: a heading over its items
// (`children`, or `items` by the shape of a grouped navigation), never a
// destination itself. Its items are first-level rows; a group is open unless
// it says `open: false`, and only a `collapsible` one is opened and closed.
// The first release's spellings of an item's fields -- key for id, text and
// title for label -- are read until 2027-01-01 and never offered: they are
// in no contract, and contracts/changes/journal.json records them
// (sf-menu-item-field-aliases). The element hands in its runtime note, so this
// module stays free of the page and runs in Node.
const ITEM_FIELD_ALIASES = Object.freeze({key: 'id', text: 'label', title: 'label'});
let noteAlias = () => {};
function onItemAlias(note) {
  noteAlias = typeof note === 'function' ? note : () => {};
}

function normaliseItem(item, index = 0, parentId = '', seen = new Set()) {
  if (typeof item === 'string') item = {label: item};
  if (!item || typeof item !== 'object' || Array.isArray(item)) return null;
  if (item.id == null && item.key != null) noteAlias('key', 'id');
  if (item.label == null && item.text != null) noteAlias('text', 'label');
  else if (item.label == null && item.title != null) noteAlias('title', 'label');
  const own = text(item.id ?? item.key).trim().replace(/^@.*$/u, '');
  const id = own || (parentId ? `${parentId}-${index + 1}` : `item-${index + 1}`);
  if (seen.has(id)) return null;
  seen.add(id);
  const group = !parentId && Boolean(item.group);
  const nested = Array.isArray(item.children) ? item.children : group && Array.isArray(item.items) ? item.items : [];
  const children = [];
  nested.forEach((child, at) => {
    const normalised = normaliseItem(child, at, id, seen);
    if (normalised) children.push(normalised);
  });
  const status = text(item.status).trim();
  const normalised = {
    id,
    label: text(item.label ?? item.text ?? item.title),
    href: group ? '' : text(item.href).trim(),
    icon: text(item.icon).trim(),
    badge: text(item.badge ?? item.count).trim(),
    status: MENU_STATUSES.includes(status) ? status : '',
    current: !group && Boolean(item.current),
    disabled: Boolean(item.disabled),
    open: group ? item.open !== false : Boolean(item.open),
    // A row's first-level branch that opens a region (a mega menu) instead of
    // a panel: the name of a <template slot="region-<name>"> written inside
    // the element; without one the region draws the item's children as
    // columns. Elsewhere -- a column, a deeper level, the «Ещё» panel -- it
    // is an ordinary branch.
    region: group ? '' : text(item.region).trim(),
    // A link that leaves the site or opens elsewhere (C30 amended, R071): its
    // target is the link's, and an item with a target of its own (_blank) or
    // external: true draws ↗ after its words.
    target: group ? '' : text(item.target).trim(),
    external: !group && (Boolean(item.external) || (Boolean(text(item.target).trim()) && text(item.target).trim() !== '_self')),
    children,
  };
  if (group) {
    normalised.group = true;
    normalised.collapsible = Boolean(item.collapsible);
  }
  return normalised;
}

// The items from what a host gave: an array, or the same array as JSON in the
// `items` attribute. An item whose id repeats an earlier one, anywhere in the
// tree, is left out with its children, as one id must name one item.
function normaliseItems(items) {
  let list = items;
  if (typeof list === 'string') {
    const raw = list.trim();
    if (!raw) return [];
    try {
      list = JSON.parse(raw);
    } catch {
      return [];
    }
  }
  if (!Array.isArray(list)) return [];
  const seen = new Set();
  const result = [];
  list.forEach((item, index) => {
    const normalised = normaliseItem(item, index, '', seen);
    if (normalised) result.push(normalised);
  });
  return result;
}

// A badge that is a whole number is a count; anything else is a label.
function badgeCount(badge) {
  return /^\d+$/u.test(text(badge).trim()) ? text(badge).trim() : null;
}

// Every item, depth first, with the ids of the branches above it.
function walkItems(items, visit, path = []) {
  for (const item of items) {
    visit(item, path);
    if (item.children.length) walkItems(item.children, visit, [...path, item.id]);
  }
}

function findItem(items, id) {
  let found = null;
  walkItems(items, (item) => {
    if (!found && item.id === String(id)) found = item;
  });
  return found;
}

// The ids of the branches above an item, outermost first; null when no item
// has that id.
function pathTo(items, id) {
  let found = null;
  walkItems(items, (item, path) => {
    if (!found && item.id === String(id)) found = path;
  });
  return found;
}

// A path as the menu compares it: no trailing slash but the root's, and no
// index document name.
function normalisePath(path) {
  let value = text(path).split(/[?#]/u)[0] || '/';
  value = value.replace(/\/index\.html?$/u, '/');
  if (value.length > 1) value = value.replace(/\/+$/u, '');
  return value || '/';
}

// The item that is the current page: the one the element's `current` names,
// else -- when the menu follows the location -- the item whose link leads to
// this path (the first, depth first), else the first item marked current.
// `base` resolves relative links, as the browser would.
function currentItemId(items, {current = '', pathname = '', hash = '', base = '', fromLocation = false} = {}) {
  const named = text(current).trim();
  const namedItem = named ? findItem(items, named) : null;
  if (namedItem && !namedItem.group) return named;
  if (fromLocation && pathname) {
    const here = normalisePath(pathname);
    let found = null;
    walkItems(items, (item) => {
      if (found || !item.href || item.disabled) return;
      let target;
      try {
        target = new globalThis.URL(item.href, base || 'http://localhost/');
      } catch {
        return;
      }
      if (base && new globalThis.URL(base).origin !== target.origin) return;
      // A link to a section of a page (#address) is that section only while
      // the location names it: in-page panels, one hash each.
      if (target.hash && target.hash !== text(hash)) return;
      if (normalisePath(target.pathname) === here) found = item.id;
    });
    if (found) return found;
  }
  let flagged = null;
  walkItems(items, (item) => {
    if (!flagged && item.current) flagged = item.id;
  });
  return flagged;
}

// Which branches are open: what the person or the host set, else what the
// item says -- in a column also the branches above the current page, so it
// can be seen. A row's panels are one chain, so there an item's open flag
// opens the first flagged branch of the row and, inside its panel, the first
// flagged branch of each level (owner remark 2026-11-11: «Каталог» with
// open: true drew no panel); the current page alone opens nothing in a row.
// A group that cannot be collapsed is always open; a row draws no group (its
// items stand in the row), so none is open there.
function openBranches(items, overrides = new Map(), currentId = null, inColumn = true) {
  const reveal = new Set(inColumn && currentId ? pathTo(items, currentId) || [] : []);
  const rowChain = new Set();
  if (!inColumn) {
    for (let level = withoutGroups(items); level.length;) {
      const flagged = level.find((item) => item.open && item.children.length && !item.disabled);
      if (!flagged) break;
      rowChain.add(flagged.id);
      level = flagged.children;
    }
  }
  const open = new Set();
  walkItems(items, (item) => {
    if (!item.children.length) return;
    if (item.group && !item.collapsible) {
      if (inColumn) open.add(item.id);
      return;
    }
    const fallback = inColumn ? Boolean(item.open || reveal.has(item.id)) : rowChain.has(item.id);
    const state = overrides.has(item.id) ? overrides.get(item.id) : fallback;
    if (state) open.add(item.id);
  });
  return open;
}

// A list written in the markup, read as items: each <li> is an item, its
// direct <a> the link (href, aria-current, the label from its words), its
// direct <ul> the children. data-id (or id), data-icon, data-badge,
// data-open, data-disabled, data-status, data-group and data-collapsible
// give the other fields (data-open="false" closes a group at first); a row the class menu has
// already drawn is read too (its .sf-menu-element-icon, .sf-menu-element-text
// and counter). Icon glyphs, counters and what is hidden from assistive
// technology are not words of the label. Works on any DOM-like node with
// children, childNodes and attributes.
const NOT_WORDS = /(?:^|\s)(?:sf-icon|sf-icon-button|sf-badge|sf-badge-anchored-text)(?:\s|$)/u;

function wordsOf(node) {
  if (!node) return '';
  if (node.nodeType === 3) return text(node.textContent);
  if (node.nodeType !== 1) return '';
  if (node.localName === 'ul' || NOT_WORDS.test(text(node.getAttribute?.('class')))
    || node.getAttribute?.('aria-hidden') === 'true') return '';
  return Array.from(node.childNodes || []).map(wordsOf).join(' ');
}

const squeeze = (value) => text(value).replace(/\s+/gu, ' ').trim();

function itemsFromList(list) {
  if (!list) return [];
  const own = (node, name) => Array.from(node.children || []).find((child) => child.localName === name) || null;
  const attr = (node, name) => (node?.getAttribute ? node.getAttribute(name) : null);
  const has = (node, name) => Boolean(node?.hasAttribute?.(name));
  const find = (node, selector) => node?.querySelector?.(selector) || null;
  return Array.from(list.children || [])
    .filter((child) => child.localName === 'li')
    .map((li) => {
      const link = own(li, 'a') || find(li, ':scope > .sf-menu-element > a[href]');
      const row = link || find(li, ':scope > .sf-menu-element') || li;
      const nested = own(li, 'ul');
      const currentAttr = attr(link, 'aria-current');
      const drawnText = find(row, '.sf-menu-element-text');
      const drawnIcon = find(row, '.sf-menu-element-icon');
      const drawnCount = find(row, '.sf-badge[data-count]');
      return {
        id: attr(li, 'data-id') || attr(link, 'data-id') || attr(li, 'id') || undefined,
        label: squeeze(drawnText ? drawnText.textContent : wordsOf(row)),
        href: link ? attr(link, 'href') || '' : '',
        icon: attr(li, 'data-icon') || attr(link, 'data-icon') || squeeze(drawnIcon?.textContent),
        badge: attr(li, 'data-badge') || attr(link, 'data-badge') || attr(drawnCount, 'data-count') || '',
        current: (currentAttr !== null && currentAttr !== 'false') || has(li, 'data-current'),
        disabled: has(li, 'data-disabled') || has(li, 'disabled') || attr(link, 'aria-disabled') === 'true',
        // A group is open unless data-open="false" says otherwise.
        open: has(li, 'data-group')
          ? attr(li, 'data-open') !== 'false'
          : has(li, 'data-open') || Boolean(li.classList?.contains?.('open')),
        group: has(li, 'data-group'),
        region: attr(li, 'data-region') || '',
        target: attr(link, 'target') || '',
        external: has(li, 'data-external') || has(link, 'data-external'),
        collapsible: has(li, 'data-collapsible'),
        status: attr(li, 'data-status') || '',
        children: nested ? itemsFromList(nested) : [],
      };
    });
}

// The items as a row or the rail draws them: a group gives its items
// to the first level, in its place, and draws no heading.
function withoutGroups(items) {
  return items.flatMap((item) => (item.group ? item.children : [item]));
}

// Which first-level items of a row stay in it when the row is `available`
// wide (priority+, C30): every item when all fit; else, from the start, as
// many as fit beside the «Ещё» button, the item at `keep` (the section that
// holds the current page) first of all -- unless it does not fit beside the
// button either. Widths are each item's own, `gap` the row's gap. Answers the
// indexes that stay, in order; none means the button alone, then «Меню».
// Since sf-menu 1.10.0 (owner decision C155 (1)) this is the Framework's one
// row engine (core/js/overflow-row.js), the rule sf-tabs and sf-contents lay
// their rows out by: the items in order up to the first that does not fit,
// the current section put back in while the last others give way to it.
function fitRow(widths, moreWidth, available, gap = 0, keep = -1) {
  if (!(0,_core_js_overflow_row_js__WEBPACK_IMPORTED_MODULE_0__.fitInOrder)(widths, gap, available)) return widths.map((_, index) => index);
  const room = available - moreWidth - (widths.length ? gap : 0);
  // The current section stays only while it fits beside «Ещё» itself; when
  // it does not, the row is the items that fit in order.
  const must = keep >= 0 && keep < widths.length && (0,_core_js_overflow_row_js__WEBPACK_IMPORTED_MODULE_0__.spanOf)(widths, gap, [keep]) <= room + 0.5 ? [keep] : [];
  return (0,_core_js_overflow_row_js__WEBPACK_IMPORTED_MODULE_0__.chooseBeside)({widths, gap, available: room, must, current: -1});
}

// Search in a column (C30 amended 2026-11-09, R071 a). Words are compared
// without case and with ё as е; one character stays one character, so a
// place in the folded words is the same place in the words drawn.
function foldWords(value) {
  let folded = '';
  for (const unit of text(value)) {
    const lower = unit.toLowerCase();
    // c282-allow: input parsing (ё is searched as е)
    folded += lower === 'ё' ? 'е' : lower.length === unit.length ? lower : unit;
  }
  return folded;
}

// Where `query` stands in `words`: [start, end] pairs, none when it does not.
function matchesIn(words, query) {
  const needle = foldWords(query).trim();
  if (!needle) return [];
  const haystack = foldWords(words);
  const found = [];
  let at = haystack.indexOf(needle);
  while (at !== -1) {
    found.push([at, at + needle.length]);
    at = haystack.indexOf(needle, at + needle.length);
  }
  return found;
}

// The items a query keeps: an item whose words match stays with all its
// children, closed unless one of them matches too; an item one of whose
// descendants matches stays, open, with only the branches that lead to a
// match; a group whose heading matches stays whole. Answers {items, open,
// count}: the tree to draw, the ids to draw open (groups and the branches
// leading to a match) and how many words matched.
function filterItems(items, query) {
  const open = new Set();
  let count = 0;
  const keep = (item, whole) => {
    const hit = matchesIn(item.label, query).length > 0;
    if (hit) count += 1;
    if (whole) {
      // Under a matching heading or parent: everything stays; matches below
      // still count and still open their branch.
      const children = item.children.map((child) => keep(child, true));
      if (item.children.some((child, at) => children[at].leads)) open.add(item.id);
      return {item: {...item, children: children.map((entry) => entry.item)}, leads: hit || children.some((entry) => entry.leads)};
    }
    if (hit) {
      const children = item.children.map((child) => keep(child, true));
      if (item.group || children.some((entry) => entry.leads)) open.add(item.id);
      return {item: {...item, children: children.map((entry) => entry.item)}, leads: true};
    }
    const children = item.children.map((child) => keep(child, false)).filter(Boolean);
    if (!children.length) return null;
    open.add(item.id);
    return {item: {...item, children: children.map((entry) => entry.item)}, leads: true};
  };
  const kept = items.map((item) => keep(item, false)).filter(Boolean);
  return {items: kept.map((entry) => entry.item), open, count};
}


/***/ },

/***/ "6524dc930b5f"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__),
/* harmony export */   files: () => (/* binding */ files)
/* harmony export */ });
/* harmony import */ var _en_json__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("33262fd5308c");
// Written by scripts/build-language-packs.mjs from src/core/lang/built-in.json
// (owner decision C282); do not edit. The words this bundle carries: the
// built-in languages' (en); every other language comes from
// a language file (core/lang/<code>.js or its parts).


const files = { en: { runtime: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime } };

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({ en: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime });


/***/ },

/***/ "97168578e30d"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"$comment":"Dated aliases of sf-menu for the shim (core/js/aliases.js, standard §16 item 20). mode: same-detail (the shim sends the new and the old name), split (the old detail from the element\'s adapter), host-attribute (no shim).","component":"sf-menu","since":"2026-10-27","remove_after":"2026-12-01","aliases":[{"from":"sf-menu:navigate","to":"sf-menu-navigate","kind":"event","component":"sf-menu","since":"2026-10-27","remove_after":"2026-12-01","mode":"same-detail","cancelable":true,"section":"§8, §16 item 6, vocabulary §5.1","note":"{id, href, item} is data only; one cancel for both names"},{"from":"sf-menu:toggle","to":"sf-menu-toggle","kind":"event","component":"sf-menu","since":"2026-10-27","remove_after":"2026-12-01","mode":"same-detail","cancelable":false,"section":"§8, §16 item 6","note":"{id, open, source, item} is data only"},{"from":"compact","to":"rail","kind":"value","setting":"appearance","component":"sf-menu","since":"2026-11-13","remove_after":"2027-01-01","section":"§16 item 20","note":"owner decision C134 (control/research/2026-11-13-navigation-density.md D5, Q1): the word compact means density only; the icon rail is appearance rail and draws the class sf-menu--rail (sf-menu--compact is the class\'s dated alias, journal class-menu-compact-to-rail)"}]}');

/***/ },

/***/ "e0fa46ed075f"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"id":"smart.menu","tag":"sf-menu","version":"1.18.0","kind":"leaf","settings":{"items":{"type":"list","default":[],"of":{"id":"id","label":"string","href":{"type":"string","optional":true},"icon":{"type":"icon","optional":true},"badge":{"type":"string","optional":true},"count":{"type":"number","optional":true},"status":{"type":"enum","values":["success","warning","error","info","neutral"],"optional":true},"current":{"type":"boolean","optional":true},"disabled":{"type":"boolean","optional":true},"open":{"type":"boolean","optional":true},"children":{"type":"list","optional":true},"region":{"type":"string","optional":true},"target":{"type":"string","optional":true},"external":{"type":"boolean","optional":true},"group":{"type":"boolean","optional":true},"collapsible":{"type":"boolean","optional":true},"items":{"type":"list","optional":true}}},"loading":{"type":"boolean","default":false},"orientation":{"type":"enum","values":["vertical","horizontal"],"default":"vertical"},"appearance":{"type":"enum","values":["default","documentation-tree","rail","navigation","framed"],"default":"default"},"first-level":{"type":"enum","values":["expanded","overlay","rail"],"default":"expanded"},"panels":{"type":"enum","values":["one","two"],"default":"one"},"branches":{"type":"enum","values":["inline","flyout","drill"],"default":"inline"},"side":{"type":"enum","values":["start","end"],"default":"start"},"adapt":{"type":"enum","values":["auto","none"],"default":"auto"},"remember":{"type":"string","default":""},"current-from-location":{"type":"boolean","default":false},"collapse":{"type":"enum","values":["auto","always","narrow","none"],"default":"auto"},"overflow":{"type":"enum","values":["more","collapse","none"],"default":"collapse"},"more-label":{"type":"string","default-from":"runtime.more-label"},"keep-current":{"type":"boolean","default":true},"open-on":{"type":"enum","values":["click","hover"],"default":"hover"},"indicator":{"type":"enum","values":["line","fill"],"default":"line"},"label":{"type":"string","default":""},"toggle-label":{"type":"string","default-from":"runtime.toggle-label"},"sticky":{"type":"boolean","default":false},"bordered":{"type":"boolean","default":false},"search":{"type":"boolean","default":false},"search-placeholder":{"type":"string","default-from":"runtime.search-placeholder"}},"values":{"current":{"type":"string","default":""}},"events":{"navigate":{"carries":{"id":"id","href":"string","item":"object"},"cancelable":true},"toggle":{"carries":{"id":{"type":"id","nullable":true},"open":"boolean","source":{"type":"enum","values":["user","method","adapt"]},"item":{"type":"object","nullable":true},"layer":{"type":"enum","values":["overlay","drawer","flyout","panel","inline"],"optional":true}}},"retry":{"carries":{},"cancelable":true},"overflow":{"carries":{"hidden":{"type":"list","of":"id"},"fits":{"type":"boolean"}}},"search":{"carries":{"query":"string","count":"number"}},"layout":{"carries":{"firstLevel":{"type":"enum","values":["expanded","overlay","rail","drawer"]},"branches":{"type":"enum","values":["inline","flyout","drill","column","row"]},"panels":{"type":"enum","values":["one","two"]},"side":{"type":"enum","values":["start","end"]},"collapsed":"boolean","resolved":{"type":"list","of":"string"},"source":{"type":"enum","values":["user","adapt","method"]}}}},"actions":{"open":{"with":{"id":"id"}},"close":{"with":{"id":"id"}},"toggle":{"with":{"id":"id"}},"close-all":{},"toggle-collapsed":{},"load-failed":{"with":{"kind":{"type":"enum","values":["error","no-access","refused"]},"text":{"type":"string","nullable":true}}}},"presentation":{"skeleton":{"late":["items"]}},"css-variables":{"--sf-menu-background-color":{"type":"color","state":"default"},"--sf-menu-gap":{"type":"length","state":"default"},"--sf-menu-item-color":{"type":"color","state":"default"},"--sf-menu-item-background-color":{"type":"color","state":"default"},"--sf-menu-item-border-color":{"type":"color","state":"default"},"--sf-menu-item-radius":{"type":"length","state":"default"},"--sf-menu-submenu-background-color":{"type":"color","state":"open"},"--sf-menu-submenu-border-color":{"type":"color","state":"open"},"--sf-menu-submenu-radius":{"type":"length","state":"open"},"--sf-menu-sticky-top":{"type":"length","state":"default"}},"host-states":{"data-first-level":"string","data-branches":"string","data-side":"string","data-panels":"string","data-collapsed":"string","data-resolved":"string"}}');

/***/ },

/***/ "33262fd5308c"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"title":"Menu","runtime":{"toggle-label":"Menu","more-label":"More","holds-current":"holds the current page","status-success":"all good","status-warning":"needs attention","status-error":"error","status-info":"something new","status-neutral":"no data","subsections":"subsections","search-placeholder":"Search","search-found":"Found: {n}","search-empty":"Nothing found","new-tab":"opens in a new tab","back":"Back","error-text":"The menu could not be loaded","loading-text":"Loading the menu","pin-collapse":"Collapse menu","pin-expand":"Pin menu"}}');

/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	const __webpack_module_cache__ = {};
/******/
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		const cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		const module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/
/******/ 		// Execute the module function
/******/ 		if (!(moduleId in __webpack_modules__)) {
/******/ 			delete __webpack_module_cache__[moduleId];
/******/ 			const e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/
/************************************************************************/
/******/ 	/* webpack/runtime/async module */
/******/ 	(() => {
/******/ 		const hasSymbol = typeof Symbol === "function";
/******/ 		const webpackQueues = hasSymbol ? Symbol("webpack queues") : "__webpack_queues__";
/******/ 		const webpackExports = hasSymbol ? Symbol("webpack exports") : "__webpack_exports__";
/******/ 		const webpackError = hasSymbol ? Symbol("webpack error") : "__webpack_error__";
/******/
/******/ 		const resolveQueue = (queue) => {
/******/ 			if(queue?.d < 1) {
/******/ 				queue.d = 1;
/******/ 				queue.forEach((fn) => (fn.r--));
/******/ 				queue.forEach((fn) => (fn.r-- ? fn.r++ : fn()));
/******/ 			}
/******/ 		}
/******/ 		const wrapDeps = (deps) => (deps.map((dep) => {
/******/ 			if(dep !== null && typeof dep === "object") {
/******/
/******/ 				if(dep[webpackQueues]) return dep;
/******/ 				if(dep.then) {
/******/ 					const queue = [];
/******/ 					queue.d = 0;
/******/ 					dep.then((r) => {
/******/ 						obj[webpackExports] = r;
/******/ 						resolveQueue(queue);
/******/ 					}, (e) => {
/******/ 						obj[webpackError] = e;
/******/ 						resolveQueue(queue);
/******/ 					});
/******/ 					const obj = {};
/******/
/******/ 					obj[webpackQueues] = (fn) => (fn(queue));
/******/ 					return obj;
/******/ 				}
/******/ 			}
/******/ 			const ret = {};
/******/ 			ret[webpackQueues] = x => {};
/******/ 			ret[webpackExports] = dep;
/******/ 			return ret;
/******/ 		}));
/******/ 		__webpack_require__.a = (module, body, hasAwait) => {
/******/ 			let queue;
/******/ 			hasAwait && ((queue = []).d = -1);
/******/ 			const depQueues = new Set();
/******/ 			const exports = module.exports;
/******/ 			let currentDeps;
/******/ 			let outerResolve;
/******/ 			let reject;
/******/ 			const promise = new Promise((resolve, rej) => {
/******/ 				reject = rej;
/******/ 				outerResolve = resolve;
/******/ 			});
/******/ 			promise[webpackExports] = exports;
/******/ 			promise[webpackQueues] = (fn) => (queue && fn(queue), depQueues.forEach(fn), promise["catch"](x => {}));
/******/ 			module.exports = promise;
/******/ 			const handle = (deps) => {
/******/ 				currentDeps = wrapDeps(deps);
/******/ 				let fn;
/******/ 				const getResult = () => (currentDeps.map((d) => {
/******/
/******/ 					if(d[webpackError]) throw d[webpackError];
/******/ 					return d[webpackExports];
/******/ 				}))
/******/ 				const promise = new Promise((resolve) => {
/******/ 					fn = () => (resolve(getResult));
/******/ 					fn.r = 0;
/******/ 					const fnQueue = (q) => (q !== queue && !depQueues.has(q) && (depQueues.add(q), q && !q.d && (fn.r++, q.push(fn))));
/******/ 					currentDeps.map((dep) => (dep[webpackQueues](fnQueue)));
/******/ 				});
/******/ 				return fn.r ? promise : getResult();
/******/ 			}
/******/ 			const done = (err) => ((err ? reject(promise[webpackError] = err) : outerResolve(exports)), resolveQueue(queue))
/******/ 			body(handle, done);
/******/ 			queue?.d < 0 && (queue.d = 0);
/******/ 		};
/******/ 	})();
/******/
/******/ 	/* webpack/runtime/compat get default export */
/******/ 	(() => {
/******/ 		// getDefaultExport function for compatibility with non-harmony modules
/******/ 		__webpack_require__.n = (module) => {
/******/ 			const getter = module && module.__esModule ?
/******/ 				() => (module['default']) :
/******/ 				() => (module);
/******/ 			__webpack_require__.d(getter, { a: getter });
/******/ 			return getter;
/******/ 		};
/******/ 	})();
/******/
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter/value functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			if(Array.isArray(definition)) {
/******/ 				var i = 0;
/******/ 				while(i < definition.length) {
/******/ 					var key = definition[i++];
/******/ 					var binding = definition[i++];
/******/ 					if(!__webpack_require__.o(exports, key)) {
/******/ 						if(binding === 0) {
/******/ 							Object.defineProperty(exports, key, { enumerable: true, value: definition[i++] });
/******/ 						} else {
/******/ 							Object.defineProperty(exports, key, { enumerable: true, get: binding });
/******/ 						}
/******/ 					} else if(binding === 0) { i++; }
/******/ 				}
/******/ 			} else {
/******/ 				for(var key in definition) {
/******/ 					if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 						Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 					}
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/
/************************************************************************/
/******/
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module used 'module' so it can't be inlined
/******/ 	let __webpack_exports__ = __webpack_require__("3267d93fb0d3");
/******/
/******/ })()
;